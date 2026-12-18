<?php

namespace Tests\Feature;

use App\Models\Driver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class DriverApiFoundationTest extends TestCase
{
    use RefreshDatabase;

    protected Driver $driver;

    protected function setUp(): void
    {
        parent::setUp();

        $this->driver = Driver::create([
            'name' => 'Captain Dawit',
            'email' => 'dawit@etioprapido.com',
            'phone' => '+919876543210',
            'vehicle_type' => 'Bike',
            'vehicle_model' => 'TVS Apache RTR',
            'vehicle_number' => 'ET-AA-2-10492',
            'license_number' => 'DL-ET-98214',
            'status' => 'active',
            'verification_status' => 'verified',
            'rating' => 4.90,
        ]);
    }

    public function test_api_health_endpoint_returns_success(): void
    {
        $response = $this->getJson('/api/v1/health');
        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'healthy',
            'service' => 'Etiop Captain Mobile API',
        ]);
    }

    public function test_send_otp_dispatches_otp_successfully(): void
    {
        $response = $this->postJson('/api/v1/driver/auth/send-otp', [
            'phoneNumber' => '+919876543210',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        $response->assertJsonStructure([
            'data' => ['phoneNumber', 'resendTimeoutSeconds'],
        ]);
    }

    public function test_verify_otp_returns_jwt_bearer_token(): void
    {
        $phone = '+919876543210';

        // 1. Request/generate an OTP through the real OTP flow
        $sendResponse = $this->postJson('/api/v1/driver/auth/send-otp', [
            'phoneNumber' => $phone,
        ]);
        $sendResponse->assertStatus(200);

        // 2. Retrieve server-generated OTP using test-only cache retrieval
        $otp = Cache::get('driver_otp_' . $phone);
        $this->assertNotNull($otp, 'OTP must exist in cache');

        // 3. Verify using that OTP
        $response = $this->postJson('/api/v1/driver/auth/verify-otp', [
            'phoneNumber' => $phone,
            'otp' => $otp,
            'fcmToken' => 'sample_fcm_token_123',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        $response->assertJsonStructure([
            'data' => [
                'tokenType',
                'accessToken',
                'expiresIn',
                'captain' => ['id', 'name', 'phone', 'verificationStatus'],
            ],
        ]);

        $accessToken = $response->json('data.accessToken');
        $this->assertNotEmpty($accessToken);

        // 4. Assert the JWT can access a protected Driver API route
        $profileResponse = $this->withHeader('Authorization', 'Bearer ' . $accessToken)
            ->getJson('/api/v1/driver/profile');
        $profileResponse->assertStatus(200);
        $profileResponse->assertJson(['success' => true]);

        // 5. Assert the OTP cannot be reused
        $reuseResponse = $this->postJson('/api/v1/driver/auth/verify-otp', [
            'phoneNumber' => $phone,
            'otp' => $otp,
        ]);
        $reuseResponse->assertStatus(422);
    }

    public function test_protected_routes_reject_unauthenticated_requests(): void
    {
        $response = $this->getJson('/api/v1/driver/profile');
        $response->assertStatus(401);
    }

    public function test_protected_route_accepts_valid_jwt_token(): void
    {
        $token = auth('driver-api')->login($this->driver);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/driver/profile');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'data' => [
                'id' => $this->driver->id,
                'name' => $this->driver->name,
                'rating' => 4.9,
            ],
        ]);
    }

    public function test_driver_duty_toggle_and_summary(): void
    {
        $token = auth('driver-api')->login($this->driver);

        $toggleResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/driver/duty/toggle', [
                'isOnline' => true,
                'activeVehicleId' => 'veh_bike_1',
            ]);

        $toggleResponse->assertStatus(200);
        $toggleResponse->assertJson([
            'success' => true,
            'data' => ['isOnline' => true],
        ]);

        $summaryResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/driver/duty/summary');

        $summaryResponse->assertStatus(200);
        $summaryResponse->assertJsonStructure([
            'data' => ['todayEarnings', 'completedOrders', 'onlineDutyHours'],
        ]);
    }

    public function test_hotzones_and_wallet_endpoints(): void
    {
        $token = auth('driver-api')->login($this->driver);

        $hotzones = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/driver/hotzones/surge-zones');

        $hotzones->assertStatus(200);
        $hotzones->assertJsonStructure(['data' => ['zones']]);

        $wallet = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/driver/wallet/balance');

        $wallet->assertStatus(200);
        $wallet->assertJsonStructure(['data' => ['walletBalance', 'currency']]);
    }
}

