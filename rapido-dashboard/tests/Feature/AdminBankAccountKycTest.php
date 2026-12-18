<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\CashoutRequest;
use App\Models\Driver;
use App\Models\DriverWallet;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminBankAccountKycTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $regularUser;
    protected Driver $driver;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Controller',
            'email' => 'admin.kyc@etioprapido.com',
            'phone' => '+251 91 123 9999',
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $this->regularUser = User::create([
            'name' => 'Regular Operator',
            'email' => 'operator@etioprapido.com',
            'phone' => '+251 91 123 8888',
            'role' => 'user',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $this->driver = Driver::create([
            'name' => 'Captain Abebe',
            'email' => 'abebe.driver@etioprapido.com',
            'phone' => '+251911445566',
            'vehicle_type' => 'Bike',
            'vehicle_model' => 'Bajaj Boxer',
            'vehicle_number' => 'ET-AA-4455',
            'license_number' => 'DL-ET-4455',
            'status' => 'active',
            'verification_status' => 'verified',
            'rating' => 4.85,
        ]);
    }

    protected function driverToken(Driver $driver): string
    {
        return auth('driver-api')->login($driver);
    }

    public function test_unauthenticated_user_cannot_access_bank_account_kyc_dashboard(): void
    {
        $response = $this->get('/bank-accounts/kyc');
        $response->assertRedirect('/login');
    }

    public function test_driver_jwt_token_cannot_access_admin_bank_kyc_routes(): void
    {
        $token = $this->driverToken($this->driver);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}",
            'Accept' => 'text/html',
        ])->get('/bank-accounts/kyc');

        // Web route requires session auth; Driver JWT on web route should redirect to login
        $response->assertRedirect('/login');
    }

    public function test_non_admin_authenticated_user_cannot_access_or_action_bank_accounts(): void
    {
        $account = BankAccount::create([
            'driver_id' => $this->driver->id,
            'bank_name' => 'Dashen Bank',
            'account_number' => '5566778899001',
            'ifsc_code' => 'DASHETAA',
            'is_verified' => false,
            'status' => 'pending',
        ]);

        // Attempt index
        $response = $this->actingAs($this->regularUser)->get('/bank-accounts/kyc');
        $response->assertStatus(403);

        // Attempt approve
        $approveResponse = $this->actingAs($this->regularUser)
            ->patch("/bank-accounts/kyc/{$account->id}/approve");
        $approveResponse->assertStatus(403);

        // Attempt reject
        $rejectResponse = $this->actingAs($this->regularUser)
            ->patch("/bank-accounts/kyc/{$account->id}/reject", [
                'rejection_reason' => 'Unauthorized rejection attempt',
            ]);
        $rejectResponse->assertStatus(403);
    }

    public function test_admin_can_view_bank_accounts_list_with_filters(): void
    {
        $pending = BankAccount::create([
            'driver_id' => $this->driver->id,
            'bank_name' => 'Commercial Bank of Ethiopia',
            'account_number' => '1000111122223',
            'ifsc_code' => 'CBETETAA',
            'is_verified' => false,
            'status' => 'pending',
        ]);

        $verified = BankAccount::create([
            'driver_id' => $this->driver->id,
            'bank_name' => 'Awash Bank',
            'account_number' => '2000333344445',
            'ifsc_code' => 'AWINETAA',
            'is_verified' => true,
            'status' => 'verified',
        ]);

        $rejected = BankAccount::create([
            'driver_id' => $this->driver->id,
            'bank_name' => 'Bank of Abyssinia',
            'account_number' => '3000555566667',
            'ifsc_code' => 'ABYSETAA',
            'is_verified' => false,
            'status' => 'rejected',
            'rejection_reason' => 'Account name mismatch',
        ]);

        // Test All filter
        $response = $this->actingAs($this->admin)->get('/bank-accounts/kyc');
        $response->assertStatus(200);
        $response->assertSee('Bank Account KYC Approvals Desk');
        $response->assertSee('••••••••2223');
        $response->assertSee('••••••••4445');
        $response->assertSee('••••••••6667');

        // Test Pending filter
        $pendingResponse = $this->actingAs($this->admin)->get('/bank-accounts/kyc?status=pending');
        $pendingResponse->assertStatus(200);
        $pendingResponse->assertSee('Commercial Bank of Ethiopia');
        $pendingResponse->assertDontSee('Awash Bank');

        // Test JSON response format
        $jsonResponse = $this->actingAs($this->admin)->getJson('/bank-accounts/kyc');
        $jsonResponse->assertStatus(200);
        $jsonResponse->assertJsonStructure([
            'success',
            'data',
            'counts' => ['totalCount', 'pendingCount', 'verifiedCount', 'rejectedCount'],
        ]);
    }

    public function test_admin_can_view_bank_account_show_page(): void
    {
        $account = BankAccount::create([
            'driver_id' => $this->driver->id,
            'bank_name' => 'Commercial Bank of Ethiopia',
            'account_number' => '1000998877665',
            'ifsc_code' => 'CBETETAA',
            'is_verified' => false,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->get("/bank-accounts/kyc/{$account->id}");
        $response->assertStatus(200);
        $response->assertSee('Commercial Bank of Ethiopia');
        $response->assertSee('••••••••7665');
    }

    public function test_admin_can_approve_pending_bank_account(): void
    {
        $account = BankAccount::create([
            'driver_id' => $this->driver->id,
            'bank_name' => 'Commercial Bank of Ethiopia',
            'account_number' => '1000998877665',
            'ifsc_code' => 'CBETETAA',
            'is_verified' => false,
            'status' => 'pending',
        ]);

        $this->assertFalse($account->isVerified());

        $response = $this->actingAs($this->admin)
            ->patch("/bank-accounts/kyc/{$account->id}/approve");

        $response->assertRedirect();

        $account->refresh();
        $this->assertTrue($account->is_verified);
        $this->assertEquals('verified', $account->status);
        $this->assertTrue($account->isVerified());
        $this->assertEquals($this->admin->id, $account->actioned_by);
        $this->assertNotNull($account->actioned_at);
        $this->assertNull($account->rejection_reason);
    }

    public function test_admin_can_reject_bank_account_with_mandatory_reason(): void
    {
        $account = BankAccount::create([
            'driver_id' => $this->driver->id,
            'bank_name' => 'Commercial Bank of Ethiopia',
            'account_number' => '1000998877665',
            'ifsc_code' => 'CBETETAA',
            'is_verified' => false,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)
            ->patch("/bank-accounts/kyc/{$account->id}/reject", [
                'rejection_reason' => 'Bank document name does not match government ID',
            ]);

        $response->assertRedirect();

        $account->refresh();
        $this->assertFalse($account->is_verified);
        $this->assertEquals('rejected', $account->status);
        $this->assertTrue($account->isRejected());
        $this->assertEquals('Bank document name does not match government ID', $account->rejection_reason);
        $this->assertEquals($this->admin->id, $account->actioned_by);
        $this->assertNotNull($account->actioned_at);
    }

    public function test_rejection_without_reason_is_blocked_by_validation(): void
    {
        $account = BankAccount::create([
            'driver_id' => $this->driver->id,
            'bank_name' => 'Commercial Bank of Ethiopia',
            'account_number' => '1000998877665',
            'ifsc_code' => 'CBETETAA',
            'is_verified' => false,
            'status' => 'pending',
        ]);

        // Submit empty rejection reason
        $response = $this->actingAs($this->admin)
            ->patch("/bank-accounts/kyc/{$account->id}/reject", [
                'rejection_reason' => '',
            ]);

        $response->assertSessionHasErrors(['rejection_reason']);

        $account->refresh();
        $this->assertEquals('pending', $account->status);
        $this->assertNull($account->actioned_by);
    }

    public function test_rejected_bank_account_cannot_be_used_for_cashout(): void
    {
        // Give driver a wallet with balance
        DriverWallet::create([
            'driver_id' => $this->driver->id,
            'balance' => 2000.00,
            'currency' => 'ETB',
        ]);

        $rejectedAccount = BankAccount::create([
            'driver_id' => $this->driver->id,
            'bank_name' => 'Commercial Bank of Ethiopia',
            'account_number' => '1000998877665',
            'ifsc_code' => 'CBETETAA',
            'is_primary' => true,
            'is_verified' => false,
            'status' => 'rejected',
            'rejection_reason' => 'Passbook photo unreadable',
            'actioned_by' => $this->admin->id,
            'actioned_at' => now(),
        ]);

        $token = $this->driverToken($this->driver);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}",
            'Accept' => 'application/json',
            'Idempotency-Key' => (string) Str::uuid(),
        ])->postJson('/api/v1/driver/wallet/cashout', [
            'amount' => 500.00,
            'bankAccountId' => $rejectedAccount->id,
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
        ]);
        $response->assertSee('Passbook photo unreadable');

        // Wallet balance must remain untouched
        $this->assertEquals(2000.00, (float) $this->driver->wallet()->value('balance'));
        $this->assertEquals(0, CashoutRequest::count());
    }

    public function test_approved_bank_account_can_be_used_for_cashout(): void
    {
        DriverWallet::create([
            'driver_id' => $this->driver->id,
            'balance' => 2000.00,
            'currency' => 'ETB',
        ]);

        $account = BankAccount::create([
            'driver_id' => $this->driver->id,
            'bank_name' => 'Commercial Bank of Ethiopia',
            'account_number' => '1000998877665',
            'ifsc_code' => 'CBETETAA',
            'is_primary' => true,
            'is_verified' => true,
            'status' => 'verified',
            'actioned_by' => $this->admin->id,
            'actioned_at' => now(),
        ]);

        $token = $this->driverToken($this->driver);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}",
            'Accept' => 'application/json',
            'Idempotency-Key' => (string) Str::uuid(),
        ])->postJson('/api/v1/driver/wallet/cashout', [
            'amount' => 500.00,
            'bankAccountId' => $account->id,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        // Balance should be deducted
        $this->assertEquals(1500.00, (float) $this->driver->wallet()->value('balance'));
        $this->assertEquals(1, CashoutRequest::count());
    }

    public function test_legacy_verified_bank_accounts_remain_verified(): void
    {
        $legacyAccount = BankAccount::create([
            'driver_id' => $this->driver->id,
            'bank_name' => 'Commercial Bank of Ethiopia (CBE)',
            'account_number' => '1000293847291',
            'ifsc_code' => 'CBETETAA',
            'is_primary' => true,
            'is_verified' => true,
            'status' => 'verified',
        ]);

        $this->assertTrue($legacyAccount->isVerified());
        $this->assertFalse($legacyAccount->isRejected());
        $this->assertFalse($legacyAccount->isPending());
        $this->assertEquals('••••••••7291', $legacyAccount->masked_account_number);
    }
}
