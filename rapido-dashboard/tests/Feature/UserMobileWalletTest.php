<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\User;
use App\Models\UserWalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserMobileWalletTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected string $userToken;

    protected function setUp(): void
    {
        parent::setUp();

        auth()->shouldUse('user-api');
        auth('user-api')->forgetUser();
        auth('driver-api')->forgetUser();

        $this->user = User::create([
            'name' => 'Pooja Verma',
            'email' => 'pooja.verma@example.com',
            'phone' => '+91 98765 43210',
            'city' => 'Indore',
            'wallet_balance' => 421.00,
            'role' => 'user',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $this->userToken = $this->user->createUserToken();

        auth('user-api')->forgetUser();
        auth('driver-api')->forgetUser();
    }

    public function test_unauthenticated_requests_are_blocked_on_wallet_endpoints(): void
    {
        $endpoints = [
            ['method' => 'post', 'url' => '/api/v1/wallet/topup/initiate'],
            ['method' => 'post', 'url' => '/api/v1/wallet/topup/verify'],
            ['method' => 'get', 'url' => '/api/v1/wallet/transactions'],
        ];

        foreach ($endpoints as $ep) {
            $response = $this->json($ep['method'], $ep['url']);
            $response->assertStatus(401);
        }
    }

    public function test_driver_token_cannot_access_user_wallet_endpoints(): void
    {
        $driver = Driver::create([
            'name' => 'Amit Patidar',
            'phone' => '+919826112345',
            'email' => 'amit.driver@etiop.in',
            'city' => 'Bhopal',
            'vehicle_type' => 'Bike',
            'vehicle_number' => 'MP 04 CJ 9811',
            'vehicle_model' => 'Hero Splendor',
            'license_number' => 'DL-9811',
            'verification_status' => 'verified',
            'status' => 'active',
            'is_online' => true,
        ]);

        $driverToken = auth('driver-api')->login($driver);
        auth('driver-api')->forgetUser();
        auth('user-api')->forgetUser();

        $response = $this->withHeader('Authorization', "Bearer {$driverToken}")
            ->getJson('/api/v1/wallet/transactions');

        $response->assertStatus(401);

        auth()->shouldUse('user-api');
        auth('driver-api')->forgetUser();
        auth('user-api')->forgetUser();
    }

    public function test_api_43_initiate_wallet_topup_creates_gateway_order(): void
    {
        $payload = [
            'amount' => 200.0,
            'gateway' => 'RAZORPAY',
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/wallet/topup/initiate', $payload);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('data.amountInPaisa', 20000)
            ->assertJsonPath('data.currency', 'INR')
            ->assertJsonStructure([
                'success',
                'statusCode',
                'data' => [
                    'orderId',
                    'keyId',
                    'amountInPaisa',
                    'currency',
                ],
                'metadata' => ['serverEpochMs'],
            ]);

        $orderId = $response->json('data.orderId');
        $this->assertStringStartsWith('order_rzp_', $orderId);

        $this->assertDatabaseHas('user_wallet_transactions', [
            'user_id' => $this->user->id,
            'gateway_order_id' => $orderId,
            'amount' => 200.0,
            'status' => 'pending',
        ]);
    }

    public function test_api_43_initiate_wallet_topup_fails_with_invalid_amount(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/wallet/topup/initiate', [
                'amount' => 0, // invalid (min 1)
            ]);

        $response->assertStatus(400)
            ->assertJsonPath('success', false)
            ->assertJsonPath('error', 'VALIDATION_FAILED');
    }

    public function test_api_44_verify_wallet_topup_credits_balance(): void
    {
        // First initiate a top-up
        $initiateRes = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/wallet/topup/initiate', ['amount' => 200.0]);

        $orderId = $initiateRes->json('data.orderId');

        $verifyPayload = [
            'orderId' => $orderId,
            'paymentId' => 'pay_rzp_88412',
            'signature' => 'sig_abc123',
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/wallet/topup/verify', $verifyPayload);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonStructure([
                'success',
                'statusCode',
                'data' => [
                    'newWalletBalance',
                ],
                'metadata' => ['serverEpochMs'],
            ]);

        // 421.0 + 200.0 = 621.0
        $this->assertEquals(621.0, (float) $response->json('data.newWalletBalance'));
        $this->assertStringContainsString('200 added to Etiop Wallet successfully', $response->json('message'));

        $this->user->refresh();
        $this->assertEquals(621.00, (float) $this->user->wallet_balance);
    }

    public function test_api_44_verify_wallet_topup_fails_without_credentials(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/wallet/topup/verify', [
                'orderId' => 'order_123',
                // missing paymentId and signature
            ]);

        $response->assertStatus(400)
            ->assertJsonPath('success', false)
            ->assertJsonPath('error', 'VALIDATION_FAILED');
    }

    public function test_api_45_get_wallet_transactions_returns_passbook(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/wallet/transactions?page=1&limit=20');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonStructure([
                'success',
                'statusCode',
                'data' => [
                    '*' => ['id', 'type', 'amount', 'title', 'timestamp'],
                ],
                'metadata' => ['serverEpochMs'],
            ]);

        $data = $response->json('data');
        $this->assertGreaterThanOrEqual(2, count($data));
        $this->assertContains($data[0]['type'], ['CREDIT', 'DEBIT']);
        $this->assertGreaterThan(0, $data[0]['amount']);
    }
}
