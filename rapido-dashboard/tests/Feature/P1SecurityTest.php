<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\CashoutRequest;
use App\Models\Driver;
use App\Models\DriverWallet;
use App\Models\WalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Tests\TestCase;

class P1SecurityTest extends TestCase
{
    use RefreshDatabase;

    protected Driver $driver;
    protected Driver $otherDriver;
    protected BankAccount $bankAccount;
    protected BankAccount $otherBankAccount;

    protected function setUp(): void
    {
        parent::setUp();

        RateLimiter::clear('otp_send_phone:*');
        RateLimiter::clear('otp_send_ip:*');
        RateLimiter::clear('otp_verify_ip:*');
        RateLimiter::clear('otp_verify_fails:*');

        $this->driver = Driver::create([
            'name' => 'Captain Dawit P1',
            'email' => 'dawit_p1@etioprapido.com',
            'phone' => '+251911998877',
            'vehicle_type' => 'Bike',
            'vehicle_model' => 'Yamaha YBR',
            'vehicle_number' => 'ET-AA-9988',
            'license_number' => 'DL-ET-9988',
            'status' => 'active',
            'verification_status' => 'verified',
            'rating' => 4.90,
        ]);

        $this->bankAccount = BankAccount::create([
            'driver_id' => $this->driver->id,
            'bank_name' => 'Commercial Bank of Ethiopia',
            'account_number' => '1000778899001',
            'ifsc_code' => 'CBETETAA',
            'is_primary' => true,
            'is_verified' => true,
        ]);

        $this->otherDriver = Driver::create([
            'name' => 'Captain Yohannes P1',
            'email' => 'yohannes_p1@etioprapido.com',
            'phone' => '+251922887766',
            'vehicle_type' => 'Auto',
            'vehicle_model' => 'Bajaj Maxima',
            'vehicle_number' => 'ET-AA-8877',
            'license_number' => 'DL-ET-8877',
            'status' => 'active',
            'verification_status' => 'verified',
            'rating' => 4.85,
        ]);

        $this->otherBankAccount = BankAccount::create([
            'driver_id' => $this->otherDriver->id,
            'bank_name' => 'Awash Bank',
            'account_number' => '2000887766002',
            'ifsc_code' => 'AWINETAA',
            'is_primary' => true,
            'is_verified' => true,
        ]);
    }

    // =========================================================================
    // 1. P1: OTP RATE LIMITING TESTS
    // =========================================================================

    public function test_normal_otp_request_succeeds(): void
    {
        $response = $this->postJson('/api/v1/driver/auth/send-otp', [
            'phoneNumber' => '+251911998877',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        $this->assertNotNull(Cache::get('driver_otp_+251911998877'));
    }

    public function test_repeated_otp_requests_for_same_phone_exceeding_limit_returns_429(): void
    {
        $phone = '+251911998877';

        // 5 allowed requests per 10 minutes
        for ($i = 1; $i <= 5; $i++) {
            $res = $this->postJson('/api/v1/driver/auth/send-otp', ['phoneNumber' => $phone]);
            $res->assertStatus(200);
        }

        // 6th request must be throttled with HTTP 429
        $throttled = $this->postJson('/api/v1/driver/auth/send-otp', ['phoneNumber' => $phone]);
        $throttled->assertStatus(429);
        $throttled->assertJson([
            'success' => false,
            'message' => 'Too many OTP requests for this phone number. Please wait before retrying.',
        ]);
        $this->assertNotNull($throttled->json('retryAfterSeconds'));
        $this->assertNotEmpty($throttled->headers->get('Retry-After'));
    }

    public function test_attacker_cannot_bypass_phone_limit_by_changing_ip(): void
    {
        $phone = '+251911998877';

        // Simulate 5 requests from 5 distinct IP addresses
        for ($i = 1; $i <= 5; $i++) {
            $res = $this->withServerVariables(['REMOTE_ADDR' => "192.168.1.{$i}"])
                ->postJson('/api/v1/driver/auth/send-otp', ['phoneNumber' => $phone]);
            $res->assertStatus(200);
        }

        // 6th request from yet another IP (192.168.1.99) MUST still be blocked by phone limit
        $blocked = $this->withServerVariables(['REMOTE_ADDR' => '192.168.1.99'])
            ->postJson('/api/v1/driver/auth/send-otp', ['phoneNumber' => $phone]);

        $blocked->assertStatus(429);
        $blocked->assertJson([
            'success' => false,
            'message' => 'Too many OTP requests for this phone number. Please wait before retrying.',
        ]);
    }

    public function test_ip_based_rate_limiting_blocks_mass_phone_requests_from_same_ip(): void
    {
        $ip = '203.0.113.42';

        // 15 requests allowed per IP
        for ($i = 10; $i <= 24; $i++) {
            $res = $this->withServerVariables(['REMOTE_ADDR' => $ip])
                ->postJson('/api/v1/driver/auth/send-otp', ['phoneNumber' => "+2519110000{$i}"]);
            $res->assertStatus(200);
        }

        // 16th request from same IP must be blocked by IP limiter
        $blocked = $this->withServerVariables(['REMOTE_ADDR' => $ip])
            ->postJson('/api/v1/driver/auth/send-otp', ['phoneNumber' => '+251911000099']);

        $blocked->assertStatus(429);
        $blocked->assertJson([
            'success' => false,
            'message' => 'Too many OTP requests from this network. Please wait before retrying.',
        ]);
    }

    // =========================================================================
    // 2. P1: OTP BRUTE-FORCE PROTECTION TESTS
    // =========================================================================

    public function test_failed_otp_verification_increments_attempts_and_returns_remaining(): void
    {
        $phone = '+251911998877';
        $this->postJson('/api/v1/driver/auth/send-otp', ['phoneNumber' => $phone]);

        $response = $this->postJson('/api/v1/driver/auth/verify-otp', [
            'phoneNumber' => $phone,
            'otp' => '000000',
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
            'remainingAttempts' => 4,
        ]);
    }

    public function test_brute_force_lockout_after_max_failed_attempts(): void
    {
        $phone = '+251911998877';
        $this->postJson('/api/v1/driver/auth/send-otp', ['phoneNumber' => $phone]);
        $realOtp = Cache::get('driver_otp_' . $phone);

        // Submit 4 incorrect attempts
        for ($i = 1; $i <= 4; $i++) {
            $res = $this->postJson('/api/v1/driver/auth/verify-otp', [
                'phoneNumber' => $phone,
                'otp' => '11111' . $i,
            ]);
            $res->assertStatus(422);
        }

        // 5th incorrect attempt triggers lockout (HTTP 429)
        $lockedResponse = $this->postJson('/api/v1/driver/auth/verify-otp', [
            'phoneNumber' => $phone,
            'otp' => '999999',
        ]);
        $lockedResponse->assertStatus(429);
        $lockedResponse->assertJson([
            'success' => false,
            'message' => 'Too many failed verification attempts. Verification is temporarily locked for security.',
        ]);

        // While locked, even the REAL OTP must be rejected with 429
        $lockedRealOtp = $this->postJson('/api/v1/driver/auth/verify-otp', [
            'phoneNumber' => $phone,
            'otp' => $realOtp,
        ]);
        $lockedRealOtp->assertStatus(429);
    }

    public function test_successful_otp_verification_clears_failed_attempt_counter(): void
    {
        $phone = '+251911998877';
        $this->postJson('/api/v1/driver/auth/send-otp', ['phoneNumber' => $phone]);
        $realOtp = Cache::get('driver_otp_' . $phone);

        // Submit 2 bad attempts
        $this->postJson('/api/v1/driver/auth/verify-otp', ['phoneNumber' => $phone, 'otp' => '121212']);
        $this->postJson('/api/v1/driver/auth/verify-otp', ['phoneNumber' => $phone, 'otp' => '343434']);

        // Now submit correct OTP
        $success = $this->postJson('/api/v1/driver/auth/verify-otp', [
            'phoneNumber' => $phone,
            'otp' => $realOtp,
        ]);
        $success->assertStatus(200);

        // Confirm rate limiter counter for this phone is cleared
        $phoneHash = hash('sha256', $phone);
        $this->assertEquals(0, RateLimiter::attempts('otp_verify_fails:' . $phoneHash));
    }

    public function test_missing_or_expired_otp_cannot_bypass_failed_attempt_tracking(): void
    {
        $phone = '+251911998877';
        Cache::forget('driver_otp_' . $phone); // No OTP cached

        // Submit 5 attempts without generating OTP
        for ($i = 1; $i <= 4; $i++) {
            $res = $this->postJson('/api/v1/driver/auth/verify-otp', [
                'phoneNumber' => $phone,
                'otp' => '123456',
            ]);
            $res->assertStatus(422);
        }

        // 5th attempt must be locked out
        $locked = $this->postJson('/api/v1/driver/auth/verify-otp', [
            'phoneNumber' => $phone,
            'otp' => '123456',
        ]);
        $locked->assertStatus(429);
    }

    // =========================================================================
    // 3. P1: CASHOUT IDEMPOTENCY TESTS
    // =========================================================================

    public function test_cashout_requires_valid_idempotency_key_header(): void
    {
        $wallet = DriverWallet::create([
            'driver_id' => $this->driver->id,
            'balance' => 1000.00,
            'currency' => 'ETB',
            'is_locked' => false,
        ]);

        // Request without Idempotency-Key header must return 422
        $response = $this->actingAs($this->driver, 'driver-api')
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 100.00,
                'bankAccountId' => $this->bankAccount->id,
            ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
            'message' => 'A valid Idempotency-Key header is required for cashout requests (between 8 and 128 characters).',
        ]);
        $this->assertEquals(1000.00, (float) $wallet->fresh()->balance);
    }

    public function test_first_cashout_with_valid_key_succeeds(): void
    {
        $wallet = DriverWallet::create([
            'driver_id' => $this->driver->id,
            'balance' => 2000.00,
            'currency' => 'ETB',
            'is_locked' => false,
        ]);

        $key = 'idem_key_' . Str::random(16);

        $response = $this->actingAs($this->driver, 'driver-api')
            ->withHeader('Idempotency-Key', $key)
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 500.00,
                'bankAccountId' => $this->bankAccount->id,
            ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        $this->assertEquals(1500.00, (float) $wallet->fresh()->balance);

        $cashout = CashoutRequest::where('idempotency_key', $key)->first();
        $this->assertNotNull($cashout);
        $this->assertEquals($this->driver->id, $cashout->driver_id);
        $this->assertEquals(500.00, (float) $cashout->amount);
    }

    public function test_same_key_and_same_payload_replays_without_duplicate_deduction(): void
    {
        $wallet = DriverWallet::create([
            'driver_id' => $this->driver->id,
            'balance' => 3000.00,
            'currency' => 'ETB',
            'is_locked' => false,
        ]);

        $key = 'idem_replay_' . Str::random(16);

        // First call
        $first = $this->actingAs($this->driver, 'driver-api')
            ->withHeader('Idempotency-Key', $key)
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 600.00,
                'bankAccountId' => $this->bankAccount->id,
            ]);
        $first->assertStatus(200);
        $transferId = $first->json('data.transferId');

        $this->assertEquals(2400.00, (float) $wallet->fresh()->balance);
        $this->assertEquals(1, WalletTransaction::count());
        $this->assertEquals(1, CashoutRequest::count());

        // Second call with EXACT SAME key and payload
        $second = $this->actingAs($this->driver, 'driver-api')
            ->withHeader('Idempotency-Key', $key)
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 600.00,
                'bankAccountId' => $this->bankAccount->id,
            ]);

        $second->assertStatus(200);
        $second->assertJson([
            'success' => true,
            'idempotentReplay' => true,
        ]);
        $this->assertEquals($transferId, $second->json('data.transferId'));

        // ZERO extra deductions
        $this->assertEquals(2400.00, (float) $wallet->fresh()->balance, 'Balance must remain 2400 after idempotent retry');
        $this->assertEquals(1, WalletTransaction::count(), 'Zero new transactions may be created on retry');
        $this->assertEquals(1, CashoutRequest::count(), 'Zero new cashout records may be created on retry');
    }

    public function test_same_key_with_different_payload_is_rejected_with_409_conflict(): void
    {
        $wallet = DriverWallet::create([
            'driver_id' => $this->driver->id,
            'balance' => 3000.00,
            'currency' => 'ETB',
            'is_locked' => false,
        ]);

        $key = 'idem_conflict_' . Str::random(16);

        // First call with amount 400.00
        $first = $this->actingAs($this->driver, 'driver-api')
            ->withHeader('Idempotency-Key', $key)
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 400.00,
                'bankAccountId' => $this->bankAccount->id,
            ]);
        $first->assertStatus(200);

        // Second call with SAME key but DIFFERENT amount 800.00
        $second = $this->actingAs($this->driver, 'driver-api')
            ->withHeader('Idempotency-Key', $key)
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 800.00,
                'bankAccountId' => $this->bankAccount->id,
            ]);

        $second->assertStatus(409);
        $second->assertJson([
            'success' => false,
            'message' => 'Idempotency conflict: this idempotency key was previously used with different parameters (amount or bank account).',
        ]);

        // Balance must remain 2600.00
        $this->assertEquals(2600.00, (float) $wallet->fresh()->balance);
    }

    public function test_different_drivers_can_use_independent_keys(): void
    {
        $wallet1 = DriverWallet::create([
            'driver_id' => $this->driver->id,
            'balance' => 1000.00,
            'currency' => 'ETB',
            'is_locked' => false,
        ]);

        $wallet2 = DriverWallet::create([
            'driver_id' => $this->otherDriver->id,
            'balance' => 1000.00,
            'currency' => 'ETB',
            'is_locked' => false,
        ]);

        $sharedKey = 'shared_key_name_12345';

        // Driver 1 uses sharedKey
        $res1 = $this->actingAs($this->driver, 'driver-api')
            ->withHeader('Idempotency-Key', $sharedKey)
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 200.00,
                'bankAccountId' => $this->bankAccount->id,
            ]);
        $res1->assertStatus(200);
        $this->assertEquals(800.00, (float) $wallet1->fresh()->balance);

        // Driver 2 uses SAME sharedKey with their own bank account (independent scoping)
        $res2 = $this->actingAs($this->otherDriver, 'driver-api')
            ->withHeader('Idempotency-Key', $sharedKey)
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 300.00,
                'bankAccountId' => $this->otherBankAccount->id,
            ]);
        $res2->assertStatus(200);
        $this->assertEquals(700.00, (float) $wallet2->fresh()->balance);
    }

    public function test_failed_cashout_can_be_retried_after_sufficient_balance(): void
    {
        $wallet = DriverWallet::create([
            'driver_id' => $this->driver->id,
            'balance' => 100.00,
            'currency' => 'ETB',
            'is_locked' => false,
        ]);

        $key = 'idem_retry_after_fail_' . Str::random(16);

        // Attempt cashout of 500 with only 100 balance -> fails 422
        $fail = $this->actingAs($this->driver, 'driver-api')
            ->withHeader('Idempotency-Key', $key)
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 500.00,
                'bankAccountId' => $this->bankAccount->id,
            ]);
        $fail->assertStatus(422);

        // No record was committed
        $this->assertEquals(0, CashoutRequest::where('idempotency_key', $key)->count());

        // Wallet is topped up with earnings
        $wallet->update(['balance' => 1000.00]);

        // Retry with same key succeeds
        $success = $this->actingAs($this->driver, 'driver-api')
            ->withHeader('Idempotency-Key', $key)
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 500.00,
                'bankAccountId' => $this->bankAccount->id,
            ]);
        $success->assertStatus(200);
        $this->assertEquals(500.00, (float) $wallet->fresh()->balance);
    }

    public function test_new_bank_accounts_default_to_unverified(): void
    {
        $response = $this->actingAs($this->driver, 'driver-api')
            ->postJson('/api/v1/driver/wallet/bank-accounts', [
                'bankName' => 'Dashen Bank',
                'accountNumber' => '9900112233445',
                'ifscCode' => 'DASHETAA',
            ]);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'data' => [
                'bankName' => 'Dashen Bank',
                'isVerified' => false,
            ],
        ]);

        $account = BankAccount::where('account_number', '9900112233445')->first();
        $this->assertNotNull($account);
        $this->assertFalse($account->is_verified, 'New bank accounts must default to is_verified = false');
    }

    public function test_unverified_new_bank_account_cannot_be_used_for_cashout(): void
    {
        $wallet = DriverWallet::create([
            'driver_id' => $this->driver->id,
            'balance' => 2000.00,
            'currency' => 'ETB',
            'is_locked' => false,
        ]);

        // Link a new bank account via API (starts unverified)
        $linkRes = $this->actingAs($this->driver, 'driver-api')
            ->postJson('/api/v1/driver/wallet/bank-accounts', [
                'bankName' => 'Zemen Bank',
                'accountNumber' => '8800112233445',
                'ifscCode' => 'ZEMNETAA',
            ]);
        $linkRes->assertStatus(201);
        $newAccountId = $linkRes->json('data.id');

        // Cashout to this new unverified account must be rejected with 422
        $cashoutRes = $this->actingAs($this->driver, 'driver-api')
            ->withHeader('Idempotency-Key', 'idem_unverified_' . Str::random(12))
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 400.00,
                'bankAccountId' => $newAccountId,
            ]);

        $cashoutRes->assertStatus(422);
        $cashoutRes->assertJson([
            'success' => false,
            'message' => 'Selected bank account is unverified. Please verify your bank account before requesting cashout.',
        ]);

        // Balance remains unchanged and zero transactions created
        $this->assertEquals(2000.00, (float) $wallet->fresh()->balance);
        $this->assertEquals(0, WalletTransaction::where('driver_id', $this->driver->id)->count());
        $this->assertEquals(0, CashoutRequest::where('driver_id', $this->driver->id)->count());
    }

    public function test_verified_accounts_belonging_to_driver_can_be_used_for_cashout(): void
    {
        $wallet = DriverWallet::create([
            'driver_id' => $this->driver->id,
            'balance' => 1500.00,
            'currency' => 'ETB',
            'is_locked' => false,
        ]);

        $response = $this->actingAs($this->driver, 'driver-api')
            ->withHeader('Idempotency-Key', 'idem_verified_' . Str::random(12))
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 300.00,
                'bankAccountId' => $this->bankAccount->id, // Verified account
            ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        $this->assertEquals(1200.00, (float) $wallet->fresh()->balance);
        $this->assertEquals(1, CashoutRequest::where('driver_id', $this->driver->id)->count());
    }

    public function test_concurrent_duplicate_idempotency_api_requests(): void
    {
        $wallet = DriverWallet::create([
            'driver_id' => $this->driver->id,
            'balance' => 2000.00,
            'currency' => 'ETB',
            'is_locked' => false,
        ]);

        $key = 'idem_concurrent_api_' . Str::random(16);

        // First Request
        $res1 = $this->actingAs($this->driver, 'driver-api')
            ->withHeader('Idempotency-Key', $key)
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 500.00,
                'bankAccountId' => $this->bankAccount->id,
            ]);

        $res1->assertStatus(200);
        $res1->assertJson(['success' => true]);
        $transferId = $res1->json('data.transferId');

        // Second Request with SAME key, SAME amount, SAME bank account
        $res2 = $this->actingAs($this->driver, 'driver-api')
            ->withHeader('Idempotency-Key', $key)
            ->postJson('/api/v1/driver/wallet/cashout', [
                'amount' => 500.00,
                'bankAccountId' => $this->bankAccount->id,
            ]);

        // Second request MUST return HTTP 200 with idempotentReplay flag (never an unhandled 500)
        $res2->assertStatus(200);
        $res2->assertJson([
            'success' => true,
            'idempotentReplay' => true,
        ]);
        $this->assertEquals($transferId, $res2->json('data.transferId'));

        // Balance must be deducted ONLY ONCE (2000 - 500 = 1500)
        $this->assertEquals(1500.00, (float) $wallet->fresh()->balance);
        $this->assertEquals(1, CashoutRequest::where('driver_id', $this->driver->id)->count());
        $this->assertEquals(1, WalletTransaction::where('driver_id', $this->driver->id)->count());
    }
}

