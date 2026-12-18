<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class UserMobileAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('user_otp_send_*');
        RateLimiter::clear('user_otp_fails_*');
    }

    public function test_send_otp_success_with_valid_phone(): void
    {
        $response = $this->postJson('/api/v1/auth/send-otp', [
            'phoneNumber' => '9876543210',
            'countryCode' => '+91',
            'appSignature' => 'ETIOP_SMS_HASH_STRING',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'statusCode' => 200,
            'data' => [
                'isRegistered' => false,
                'resendAvailableAfterSeconds' => 60,
                'expiresInSeconds' => 300,
            ],
        ]);
        $response->assertJsonStructure([
            'data' => ['sessionId', 'isRegistered', 'resendAvailableAfterSeconds', 'expiresInSeconds'],
            'metadata' => ['serverEpochMs'],
        ]);
    }

    public function test_send_otp_fails_with_invalid_phone_number(): void
    {
        $response = $this->postJson('/api/v1/auth/send-otp', [
            'phoneNumber' => '123',
        ]);

        $response->assertStatus(400);
        $response->assertJson([
            'success' => false,
            'statusCode' => 400,
            'error' => 'VALIDATION_FAILED',
        ]);
        $response->assertJsonStructure(['details']);
    }

    public function test_verify_otp_success_for_existing_registered_user(): void
    {
        $user = User::create([
            'name' => 'Pooja Verma',
            'phone' => '9876543210',
            'email' => 'pooja.verma@example.com',
            'city' => 'Indore',
            'role' => 'user',
            'status' => 'active',
            'wallet_balance' => 420.50,
            'password' => Hash::make('password123'),
        ]);

        $sendResponse = $this->postJson('/api/v1/auth/send-otp', [
            'phoneNumber' => '9876543210',
        ]);
        $sendResponse->assertStatus(200);
        $sessionId = $sendResponse->json('data.sessionId');
        $debugOtp = $sendResponse->json('data.debugOtp');

        $this->assertNotEmpty($debugOtp);

        $verifyResponse = $this->postJson('/api/v1/auth/verify-otp', [
            'phoneNumber' => '9876543210',
            'otp' => $debugOtp,
            'sessionId' => $sessionId,
            'fcmToken' => 'sample_fcm_token_device_abc',
        ]);

        $verifyResponse->assertStatus(200);
        $verifyResponse->assertJson([
            'success' => true,
            'statusCode' => 200,
            'data' => [
                'user' => [
                    'id' => "usr_{$user->id}",
                    'name' => 'Pooja Verma',
                    'city' => 'Indore',
                    'walletBalance' => 420.50,
                ],
            ],
        ]);
        $verifyResponse->assertJsonStructure([
            'data' => [
                'accessToken',
                'refreshToken',
                'user' => ['id', 'name', 'phone', 'email', 'city', 'walletBalance'],
            ],
            'metadata' => ['serverEpochMs'],
        ]);

        $user->refresh();
        $this->assertEquals('sample_fcm_token_device_abc', $user->fcm_token);
    }

    public function test_verify_otp_rejects_incorrect_otp(): void
    {
        $sendResponse = $this->postJson('/api/v1/auth/send-otp', [
            'phoneNumber' => '9876543210',
        ]);
        $sessionId = $sendResponse->json('data.sessionId');

        $verifyResponse = $this->postJson('/api/v1/auth/verify-otp', [
            'phoneNumber' => '9876543210',
            'otp' => '0000',
            'sessionId' => $sessionId,
        ]);

        $verifyResponse->assertStatus(400);
        $verifyResponse->assertJson([
            'success' => false,
            'statusCode' => 400,
            'error' => 'INVALID_OTP',
        ]);
    }

    public function test_verify_otp_for_new_phone_prompts_registration(): void
    {
        $sendResponse = $this->postJson('/api/v1/auth/send-otp', [
            'phoneNumber' => '9988776655',
        ]);
        $sessionId = $sendResponse->json('data.sessionId');
        $debugOtp = $sendResponse->json('data.debugOtp');

        $verifyResponse = $this->postJson('/api/v1/auth/verify-otp', [
            'phoneNumber' => '9988776655',
            'otp' => $debugOtp,
            'sessionId' => $sessionId,
        ]);

        $verifyResponse->assertStatus(200);
        $verifyResponse->assertJson([
            'success' => true,
            'data' => [
                'isRegistered' => false,
                'registrationRequired' => true,
            ],
        ]);
    }

    public function test_register_new_user_account_successfully(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Pooja Verma',
            'phone' => '9826098765',
            'email' => 'pooja.verma@example.com',
            'city' => 'Indore',
            'fcmToken' => 'fcm_token_device_abc',
            'agreedToTerms' => true,
        ]);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'statusCode' => 201,
            'data' => [
                'user' => [
                    'name' => 'Pooja Verma',
                    'phone' => '9826098765',
                    'city' => 'Indore',
                    'walletBalance' => 0.00,
                ],
            ],
        ]);
        $response->assertJsonStructure([
            'data' => [
                'accessToken',
                'refreshToken',
                'user' => ['id', 'name', 'phone', 'city', 'walletBalance'],
            ],
        ]);

        $this->assertDatabaseHas('users', [
            'name' => 'Pooja Verma',
            'phone' => '9826098765',
            'city' => 'Indore',
            'role' => 'user',
        ]);
    }

    public function test_refresh_token_succeeds(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'testuser@etiop.in',
            'phone' => '9112233445',
            'city' => 'Bhopal',
            'role' => 'user',
            'password' => Hash::make('password123'),
        ]);

        $refreshToken = 'ref_test_random_string_12345';
        Cache::put("user_refresh_{$refreshToken}", $user->id, now()->addDays(30));

        $response = $this->postJson('/api/v1/auth/refresh-token', [
            'refreshToken' => $refreshToken,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        $response->assertJsonStructure([
            'data' => ['accessToken', 'refreshToken'],
        ]);
    }

    public function test_logout_revokes_token_and_clears_fcm(): void
    {
        $user = User::create([
            'name' => 'Active User',
            'email' => 'activeuser@etiop.in',
            'phone' => '9334455667',
            'city' => 'Bhopal',
            'fcm_token' => 'active_fcm_token',
            'role' => 'user',
            'password' => Hash::make('password123'),
        ]);

        $token = $user->createUserToken();

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/v1/auth/logout', [
                'fcmToken' => 'active_fcm_token',
            ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Logged out successfully',
        ]);

        $user->refresh();
        $this->assertNull($user->fcm_token);
    }

    public function test_delete_account_schedules_permanent_deletion(): void
    {
        $user = User::create([
            'name' => 'Delete Me',
            'email' => 'deleteme@etiop.in',
            'phone' => '9445566778',
            'city' => 'Indore',
            'role' => 'user',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $token = $user->createUserToken();

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson('/api/v1/users/me');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'User account scheduled for permanent deletion',
        ]);

        $user->refresh();
        $this->assertEquals('inactive', $user->status);
        $this->assertNotNull($user->scheduled_deletion_at);
    }

    public function test_user_jwt_guard_isolation_with_driver_api(): void
    {
        $user = User::create([
            'name' => 'Isolated User',
            'email' => 'isolated@etiop.in',
            'phone' => '9556677889',
            'city' => 'Bhopal',
            'role' => 'user',
            'password' => Hash::make('password123'),
        ]);
        $userToken = $user->createUserToken();

        $driver = Driver::create([
            'name' => 'Isolated Driver',
            'email' => 'driver.isolated@etioprapido.com',
            'phone' => '+251911999888',
            'vehicle_type' => 'Bike',
            'vehicle_model' => 'Boxer',
            'vehicle_number' => 'ET-AA-1122',
            'license_number' => 'DL-1122',
            'status' => 'active',
            'verification_status' => 'verified',
        ]);
        $driverToken = auth('driver-api')->login($driver);
        auth('driver-api')->forgetUser();
        auth('user-api')->forgetUser();

        // 1. User JWT cannot access Driver API protected routes
        $driverRouteResponse = $this->withHeader('Authorization', "Bearer {$userToken}")
            ->getJson('/api/v1/driver/profile');
        $driverRouteResponse->assertStatus(401);

        auth('driver-api')->forgetUser();
        auth('user-api')->forgetUser();

        // 2. Driver JWT cannot access User API protected routes
        $userRouteResponse = $this->withHeader('Authorization', "Bearer {$driverToken}")
            ->deleteJson('/api/v1/users/me');
        $userRouteResponse->assertStatus(401);
    }
}
