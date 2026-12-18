<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\BankAccount;
use App\Models\CashoutRequest;
use App\Models\Driver;
use App\Models\DriverWallet;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class P0SecurityFixesTest extends TestCase
{
    use RefreshDatabase;

    protected Driver $driver;
    protected Driver $otherDriver;

    protected function setUp(): void
    {
        parent::setUp();

        $this->driver = Driver::create([
            'name' => 'Captain Abebe',
            'email' => 'abebe@etioprapido.com',
            'phone' => '+251911223344',
            'vehicle_type' => 'Bike',
            'vehicle_model' => 'TVS Apache',
            'vehicle_number' => 'ET-AA-1001',
            'license_number' => 'DL-ET-1001',
            'status' => 'active',
            'verification_status' => 'verified',
            'rating' => 4.95,
        ]);

        $this->otherDriver = Driver::create([
            'name' => 'Captain Chala',
            'email' => 'chala@etioprapido.com',
            'phone' => '+251922334455',
            'vehicle_type' => 'Auto',
            'vehicle_model' => 'Bajaj RE',
            'vehicle_number' => 'ET-AA-2002',
            'license_number' => 'DL-ET-2002',
            'status' => 'active',
            'verification_status' => 'verified',
            'rating' => 4.80,
        ]);
    }

    // =========================================================================
    // 1. P0 FIX: OTP BACKDOOR TESTS
    // =========================================================================

    public function test_valid_otp_successfully_authenticates(): void
    {
        $sendResponse = $this->postJson('/api/v1/driver/auth/send-otp', [
            'phoneNumber' => '+251911223344',
        ]);

        $sendResponse->assertStatus(200);
        $otp = Cache::get('driver_otp_+251911223344');
        $this->assertNotNull($otp, 'OTP should be stored in Cache');
        $this->assertEquals(6, strlen($otp), 'OTP must be 6 digits');

        $verifyResponse = $this->postJson('/api/v1/driver/auth/verify-otp', [
            'phoneNumber' => '+251911223344',
            'otp' => $otp,
        ]);

        $verifyResponse->assertStatus(200);
        $verifyResponse->assertJson(['success' => true]);
        $verifyResponse->assertJsonStructure([
            'data' => ['accessToken', 'tokenType', 'captain'],
        ]);
    }

    public function test_invalid_otp_is_rejected(): void
    {
        $this->postJson('/api/v1/driver/auth/send-otp', [
            'phoneNumber' => '+251911223344',
        ]);

        $response = $this->postJson('/api/v1/driver/auth/verify-otp', [
            'phoneNumber' => '+251911223344',
            'otp' => '000000',
        ]);

        $response->assertStatus(422);
        $response->assertJson(['success' => false]);
    }

    public function test_missing_or_expired_otp_is_rejected(): void
    {
        Cache::forget('driver_otp_+251911223344');

        $response = $this->postJson('/api/v1/driver/auth/verify-otp', [
            'phoneNumber' => '+251911223344',
            'otp' => '123456',
        ]);

        $response->assertStatus(422);
        $response->assertJson(['success' => false]);
    }

    public function test_otp_cannot_be_reused_after_successful_verification(): void
    {
        $this->postJson('/api/v1/driver/auth/send-otp', [
            'phoneNumber' => '+251911223344',
        ]);
        $otp = Cache::get('driver_otp_+251911223344');

        // First verification succeeds
        $firstVerify = $this->postJson('/api/v1/driver/auth/verify-otp', [
            'phoneNumber' => '+251911223344',
            'otp' => $otp,
        ]);
        $firstVerify->assertStatus(200);

        // Immediate replay of same OTP must fail with 422
        $replayVerify = $this->postJson('/api/v1/driver/auth/verify-otp', [
            'phoneNumber' => '+251911223344',
            'otp' => $otp,
        ]);
        $replayVerify->assertStatus(422);
    }

    public function test_hardcoded_7194_otp_is_rejected_without_cache(): void
    {
        Cache::forget('driver_otp_+251911223344');

        $response = $this->postJson('/api/v1/driver/auth/verify-otp', [
            'phoneNumber' => '+251911223344',
            'otp' => '7194',
        ]);

        $response->assertStatus(422);
        $response->assertJson(['success' => false]);
    }

    // =========================================================================
    // 2. P0 FIX: SECURE WALLET STATEMENT TESTS
    // =========================================================================

    public function test_unauthenticated_request_to_print_statement_is_rejected(): void
    {
        $response = $this->getJson('/api/v1/driver/wallet/statement/print');
        $response->assertStatus(401);
    }

    public function test_authenticated_driver_can_access_own_statement(): void
    {
        $response = $this->actingAs($this->driver, 'driver-api')
            ->get('/api/v1/driver/wallet/statement/print');

        $response->assertStatus(200);
        $response->assertSeeText('Captain Earnings Statement');
        $response->assertSeeText($this->driver->name);
    }

    public function test_driver_cannot_access_another_drivers_statement_via_query_param(): void
    {
        // Authenticated as driver, but attempting to supply otherDriver's id
        $response = $this->actingAs($this->driver, 'driver-api')
            ->getJson('/api/v1/driver/wallet/statement/print?driver_id=' . $this->otherDriver->id);

        $response->assertStatus(403);
        $response->assertJson(['success' => false]);
    }

    // =========================================================================
    // 3. P0 FIX: REMOVE DEBUG WALLET AUTO-TOPUP TESTS
    // =========================================================================

    public function test_cashout_insufficient_balance_rejected_with_debug_false(): void
    {
        Config::set('app.debug', false);

        $wallet = DriverWallet::create([
            'driver_id' => $this->driver->id,
            'balance' => 100.00,
            'currency' => 'ETB',
            'is_locked' => false,
        ]);

        $bankAccount = BankAccount::create([
            'driver_id' => $this->driver->id,
            'bank_name' => 'Commercial Bank of Ethiopia',
            'account_number' => '1000123456789',
            'ifsc_code' => 'CBETETAA',
            'is_primary' => true,
        ]);

        $response = $this->actingAs($this->driver, 'driver-api')
            ->withHeader('Idempotency-Key', 'idem_' . uniqid())
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 500.00,
                'bankAccountId' => $bankAccount->id,
            ]);

        $response->assertStatus(422);
        $response->assertJson(['success' => false]);
        $this->assertEquals(100.00, (float) $wallet->fresh()->balance);
    }

    public function test_cashout_insufficient_balance_rejected_with_debug_true(): void
    {
        // Even with APP_DEBUG=true, wallet balance MUST NOT be automatically topped up
        Config::set('app.debug', true);

        $wallet = DriverWallet::create([
            'driver_id' => $this->driver->id,
            'balance' => 150.00,
            'currency' => 'ETB',
            'is_locked' => false,
        ]);

        $bankAccount = BankAccount::create([
            'driver_id' => $this->driver->id,
            'bank_name' => 'Commercial Bank of Ethiopia',
            'account_number' => '1000123456789',
            'ifsc_code' => 'CBETETAA',
            'is_primary' => true,
        ]);

        $response = $this->actingAs($this->driver, 'driver-api')
            ->withHeader('Idempotency-Key', 'idem_' . uniqid())
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 500.00,
                'bankAccountId' => $bankAccount->id,
            ]);

        $response->assertStatus(422);
        $response->assertJson(['success' => false]);
        // Balance MUST remain strictly unchanged
        $this->assertEquals(150.00, (float) $wallet->fresh()->balance);
    }

    public function test_wallet_balance_cannot_become_negative(): void
    {
        $wallet = DriverWallet::create([
            'driver_id' => $this->driver->id,
            'balance' => 50.00,
            'currency' => 'ETB',
            'is_locked' => false,
        ]);

        $bankAccount = BankAccount::create([
            'driver_id' => $this->driver->id,
            'bank_name' => 'Bank of Abyssinia',
            'account_number' => '2000123456789',
            'ifsc_code' => 'ABYSETAA',
            'is_primary' => true,
        ]);

        $response = $this->actingAs($this->driver, 'driver-api')
            ->withHeader('Idempotency-Key', 'idem_' . uniqid())
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 100.00,
                'bankAccountId' => $bankAccount->id,
            ]);

        $response->assertStatus(422);
        $this->assertGreaterThanOrEqual(0, (float) $wallet->fresh()->balance);
    }

    public function test_negative_or_zero_cashout_amount_rejected(): void
    {
        $response = $this->actingAs($this->driver, 'driver-api')
            ->withHeader('Idempotency-Key', 'idem_' . uniqid())
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 0,
            ]);

        $response->assertStatus(422);

        $negativeResponse = $this->actingAs($this->driver, 'driver-api')
            ->withHeader('Idempotency-Key', 'idem_' . uniqid())
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => -100,
            ]);

        $negativeResponse->assertStatus(422);
    }

    // =========================================================================
    // 4. P0 FIX: REMOVE FAKE BANK ACCOUNT CREATION TESTS
    // =========================================================================

    public function test_cashout_rejected_if_driver_has_no_linked_bank_account(): void
    {
        $this->driver->bankAccounts()->delete();

        DriverWallet::create([
            'driver_id' => $this->driver->id,
            'balance' => 1000.00,
            'currency' => 'ETB',
            'is_locked' => false,
        ]);

        $response = $this->actingAs($this->driver, 'driver-api')
            ->withHeader('Idempotency-Key', 'idem_' . uniqid())
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 200.00,
            ]);

        $response->assertStatus(422);
        $response->assertJson(['success' => false]);
        // Confirm no bank account was silently created in database
        $this->assertEquals(0, BankAccount::where('driver_id', $this->driver->id)->count());
    }

    public function test_get_bank_accounts_returns_empty_when_no_accounts_linked(): void
    {
        $this->driver->bankAccounts()->delete();

        $response = $this->actingAs($this->driver, 'driver-api')
            ->getJson('/api/v1/driver/wallet/bank-accounts');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'data' => [],
        ]);
        $this->assertCount(0, $response->json('data'));
        // Confirm no bank account was seeded
        $this->assertEquals(0, BankAccount::where('driver_id', $this->driver->id)->count());
    }

    public function test_cashout_rejected_if_using_another_drivers_bank_account(): void
    {
        DriverWallet::create([
            'driver_id' => $this->driver->id,
            'balance' => 1000.00,
            'currency' => 'ETB',
            'is_locked' => false,
        ]);

        $foreignBank = BankAccount::create([
            'driver_id' => $this->otherDriver->id,
            'bank_name' => 'Awash Bank',
            'account_number' => '3000987654321',
            'ifsc_code' => 'AWINETAA',
            'is_primary' => true,
        ]);

        $response = $this->actingAs($this->driver, 'driver-api')
            ->withHeader('Idempotency-Key', 'idem_' . uniqid())
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 200.00,
                'bankAccountId' => $foreignBank->id,
            ]);

        $response->assertStatus(422);
        $response->assertJson(['success' => false]);
    }

    public function test_cashout_fails_with_unverified_bank_account(): void
    {
        $wallet = DriverWallet::create([
            'driver_id' => $this->driver->id,
            'balance' => 1000.00,
            'currency' => 'ETB',
            'is_locked' => false,
        ]);

        $unverifiedBank = BankAccount::create([
            'driver_id' => $this->driver->id,
            'bank_name' => 'Hibret Bank',
            'account_number' => '5000998877665',
            'ifsc_code' => 'HIBRETAA',
            'is_primary' => true,
            'is_verified' => false,
        ]);

        $response = $this->actingAs($this->driver, 'driver-api')
            ->withHeader('Idempotency-Key', 'idem_' . uniqid())
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 200.00,
                'bankAccountId' => $unverifiedBank->id,
            ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
        ]);

        // Balance remains unchanged and zero transactions created
        $this->assertEquals(1000.00, (float) $wallet->fresh()->balance);
        $this->assertEquals(0, WalletTransaction::count());
        $this->assertEquals(0, CashoutRequest::count());
    }

    // =========================================================================
    // 5. P0 FIX: ATOMIC CASHOUT & RECORD CREATION TESTS
    // =========================================================================

    public function test_successful_cashout_deducts_balance_and_creates_records(): void
    {
        $wallet = DriverWallet::create([
            'driver_id' => $this->driver->id,
            'balance' => 1000.00,
            'currency' => 'ETB',
            'is_locked' => false,
        ]);

        $bank = BankAccount::create([
            'driver_id' => $this->driver->id,
            'bank_name' => 'Dashen Bank',
            'account_number' => '4000112233445',
            'ifsc_code' => 'DASHETAA',
            'is_primary' => true,
            'is_verified' => true,
        ]);

        $initialTxCount = WalletTransaction::count();
        $initialCashoutCount = CashoutRequest::count();

        $response = $this->actingAs($this->driver, 'driver-api')
            ->withHeader('Idempotency-Key', 'idem_' . uniqid())
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 300.00,
                'bankAccountId' => $bank->id,
            ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Balance must be accurately deducted
        $this->assertEquals(700.00, (float) $wallet->fresh()->balance);

        // Transaction record must be created
        $this->assertEquals($initialTxCount + 1, WalletTransaction::count());
        $tx = WalletTransaction::latest('id')->first();
        $this->assertEquals($this->driver->id, $tx->driver_id);
        $this->assertEquals('debit', $tx->type);
        $this->assertEquals(300.00, (float) $tx->amount);
        $this->assertEquals(700.00, (float) $tx->balance_after);

        // Cashout request record must be created
        $this->assertEquals($initialCashoutCount + 1, CashoutRequest::count());
        $cashout = CashoutRequest::latest('id')->first();
        $this->assertEquals($this->driver->id, $cashout->driver_id);
        $this->assertEquals(300.00, (float) $cashout->amount);
        $this->assertEquals('processed', $cashout->status);
    }

    public function test_cashout_rolls_back_when_wallet_transaction_creation_fails(): void
    {
        $wallet = DriverWallet::create([
            'driver_id' => $this->driver->id,
            'balance' => 1000.00,
            'currency' => 'ETB',
            'is_locked' => false,
        ]);

        $bank = BankAccount::create([
            'driver_id' => $this->driver->id,
            'bank_name' => 'Dashen Bank',
            'account_number' => '4000112233445',
            'ifsc_code' => 'DASHETAA',
            'is_primary' => true,
            'is_verified' => true,
        ]);

        $initialNotificationCount = AppNotification::count();

        // Inject controlled failure into WalletTransaction creation
        WalletTransaction::creating(function () {
            throw new \Exception('Simulated WalletTransaction database write failure');
        });

        $response = $this->actingAs($this->driver, 'driver-api')
            ->withHeader('Idempotency-Key', 'idem_' . uniqid())
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 300.00,
                'bankAccountId' => $bank->id,
            ]);

        $response->assertStatus(500);
        $response->assertJson([
            'success' => false,
            'message' => 'Cashout processing failed. No funds were deducted.',
        ]);

        // Verify full database rollback
        $this->assertEquals(1000.00, (float) $wallet->fresh()->balance, 'Wallet balance must remain unchanged');
        $this->assertEquals(0, WalletTransaction::count(), 'No partial wallet transaction may remain');
        $this->assertEquals(0, CashoutRequest::count(), 'No partial cashout request may remain');
        $this->assertEquals($initialNotificationCount, AppNotification::count(), 'No notification may be dispatched on failure');
    }

    public function test_cashout_rolls_back_when_cashout_request_creation_fails(): void
    {
        $wallet = DriverWallet::create([
            'driver_id' => $this->driver->id,
            'balance' => 1000.00,
            'currency' => 'ETB',
            'is_locked' => false,
        ]);

        $bank = BankAccount::create([
            'driver_id' => $this->driver->id,
            'bank_name' => 'Dashen Bank',
            'account_number' => '4000112233445',
            'ifsc_code' => 'DASHETAA',
            'is_primary' => true,
            'is_verified' => true,
        ]);

        $initialNotificationCount = AppNotification::count();

        // Inject controlled failure into CashoutRequest creation (after wallet deduction and wallet txn)
        CashoutRequest::creating(function () {
            throw new \Exception('Simulated CashoutRequest database write failure');
        });

        $response = $this->actingAs($this->driver, 'driver-api')
            ->withHeader('Idempotency-Key', 'idem_' . uniqid())
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 300.00,
                'bankAccountId' => $bank->id,
            ]);

        $response->assertStatus(500);
        $response->assertJson([
            'success' => false,
            'message' => 'Cashout processing failed. No funds were deducted.',
        ]);

        // Verify full database rollback across all tables
        $this->assertEquals(1000.00, (float) $wallet->fresh()->balance, 'Wallet balance must be restored to 1000');
        $this->assertEquals(0, WalletTransaction::count(), 'Created WalletTransaction must be completely rolled back');
        $this->assertEquals(0, CashoutRequest::count(), 'No CashoutRequest may remain');
        $this->assertEquals($initialNotificationCount, AppNotification::count(), 'No notification may be dispatched on rollback');
    }

    // =========================================================================
    // 6. ADMIN STATEMENT AUTHORIZATION TESTS
    // =========================================================================

    public function test_admin_statement_rejects_unauthenticated_user(): void
    {
        $response = $this->get('/drivers/' . $this->driver->id . '/statement');
        $response->assertRedirect('/login');
    }

    public function test_admin_statement_accessible_by_authorized_admin(): void
    {
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin_statement@etioprapido.com',
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->actingAs($admin)
            ->get('/drivers/' . $this->driver->id . '/statement');

        $response->assertStatus(200);
        $response->assertSeeText('Captain Earnings Statement');
        $response->assertSeeText($this->driver->name);
    }

    public function test_admin_statement_rejects_authenticated_non_admin_user(): void
    {
        $regularUser = User::create([
            'name' => 'Regular Rider',
            'email' => 'rider_statement@etioprapido.com',
            'role' => 'user',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->actingAs($regularUser)
            ->get('/drivers/' . $this->driver->id . '/statement');

        $response->assertStatus(403);
    }

    public function test_admin_statement_rejects_driver_jwt_token_without_admin_session(): void
    {
        $token = auth('driver-api')->login($this->driver);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->get('/drivers/' . $this->driver->id . '/statement');

        // Driver JWT does NOT authenticate Admin web session
        $response->assertRedirect('/login');
    }
}

