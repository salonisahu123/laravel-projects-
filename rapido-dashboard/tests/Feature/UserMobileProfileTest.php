<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\User;
use App\Models\UserSavedAddress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UserMobileProfileTest extends TestCase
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
            'emergency_contact_name' => 'Father',
            'emergency_contact_phone' => '+91 98260 11223',
            'role' => 'user',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $this->userToken = $this->user->createUserToken();

        auth('user-api')->forgetUser();
        auth('driver-api')->forgetUser();
    }

    public function test_unauthenticated_requests_are_blocked_on_module_6_profile_endpoints(): void
    {
        $endpoints = [
            ['method' => 'get', 'url' => '/api/v1/users/me'],
            ['method' => 'put', 'url' => '/api/v1/users/me'],
            ['method' => 'post', 'url' => '/api/v1/users/avatar'],
            ['method' => 'get', 'url' => '/api/v1/users/saved-addresses'],
            ['method' => 'post', 'url' => '/api/v1/users/saved-addresses'],
            ['method' => 'delete', 'url' => '/api/v1/users/saved-addresses/addr_01'],
            ['method' => 'post', 'url' => '/api/v1/users/fcm-token'],
            ['method' => 'get', 'url' => '/api/v1/users/emergency-contacts'],
            ['method' => 'post', 'url' => '/api/v1/users/emergency-contacts'],
            ['method' => 'delete', 'url' => '/api/v1/users/emergency-contacts/emg_1'],
        ];

        foreach ($endpoints as $ep) {
            $response = $this->json($ep['method'], $ep['url']);
            $response->assertStatus(401);
        }
    }

    public function test_driver_token_cannot_access_user_profile_endpoints(): void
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
            ->getJson('/api/v1/users/me');

        $response->assertStatus(401);

        auth()->shouldUse('user-api');
        auth('driver-api')->forgetUser();
        auth('user-api')->forgetUser();
    }

    public function test_api_37_get_user_profile_returns_details_and_wallet(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/users/me');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('data.id', 'usr_' . $this->user->id)
            ->assertJsonPath('data.name', 'Pooja Verma')
            ->assertJsonPath('data.email', 'pooja.verma@example.com')
            ->assertJsonPath('data.phone', '+91 98765 43210')
            ->assertJsonPath('data.city', 'Indore')
            ->assertJsonPath('data.emergencyContact.name', 'Father')
            ->assertJsonPath('data.emergencyContact.phone', '+91 98260 11223')
            ->assertJsonStructure([
                'success',
                'statusCode',
                'data' => [
                    'id',
                    'name',
                    'phone',
                    'email',
                    'city',
                    'avatarUrl',
                    'walletBalance',
                    'totalTrips',
                    'emergencyContact' => ['name', 'phone'],
                ],
                'metadata' => ['serverEpochMs'],
            ]);

        $this->assertEquals(421.0, (float) $response->json('data.walletBalance'));
    }

    public function test_api_38_update_user_profile_success(): void
    {
        $payload = [
            'name' => 'Pooja V. Sharma',
            'email' => 'pooja.sharma@example.com',
            'emergencyContactPhone' => '+91 98260 99999',
            'emergencyContactName' => 'Brother',
            'city' => 'Bhopal',
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->putJson('/api/v1/users/me', $payload);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('message', 'Profile updated successfully');

        $this->user->refresh();
        $this->assertEquals('Pooja V. Sharma', $this->user->name);
        $this->assertEquals('pooja.sharma@example.com', $this->user->email);
        $this->assertEquals('+91 98260 99999', $this->user->emergency_contact_phone);
        $this->assertEquals('Brother', $this->user->emergency_contact_name);
        $this->assertEquals('Bhopal', $this->user->city);
    }

    public function test_api_38_update_user_profile_fails_with_invalid_email(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->putJson('/api/v1/users/me', [
                'email' => 'not-an-email-address',
            ]);

        $response->assertStatus(400)
            ->assertJsonPath('success', false)
            ->assertJsonPath('error', 'VALIDATION_FAILED');
    }

    public function test_api_39_upload_avatar_success(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('avatar.png', 200, 200);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->post('/api/v1/users/avatar', [
                'image' => $file,
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonStructure([
                'success',
                'statusCode',
                'data' => [
                    'avatarUrl',
                ],
                'metadata' => ['serverEpochMs'],
            ]);

        $this->assertNotEmpty($response->json('data.avatarUrl'));
    }

    public function test_api_39_upload_avatar_fails_without_file(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/users/avatar', []);

        $response->assertStatus(400)
            ->assertJsonPath('success', false)
            ->assertJsonPath('error', 'VALIDATION_FAILED');
    }

    public function test_api_40_get_saved_addresses_returns_list(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/users/saved-addresses');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonStructure([
                'success',
                'statusCode',
                'data' => [
                    '*' => ['id', 'title', 'tag', 'address'],
                ],
                'metadata' => ['serverEpochMs'],
            ]);

        $data = $response->json('data');
        $this->assertGreaterThanOrEqual(2, count($data));
        $this->assertEquals('Home', $data[0]['title']);
        $this->assertEquals('Office', $data[1]['title']);
    }

    public function test_api_41_add_saved_address_creates_new_address(): void
    {
        $payload = [
            'title' => 'Gym & Fitness Hub',
            'tag' => 'Other',
            'address' => 'Gold Gym, E-3 Arera Colony, Bhopal',
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/users/saved-addresses', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 201)
            ->assertJsonPath('data.title', 'Gym & Fitness Hub')
            ->assertJsonPath('data.tag', 'Other')
            ->assertJsonPath('data.address', 'Gold Gym, E-3 Arera Colony, Bhopal')
            ->assertJsonStructure([
                'success',
                'statusCode',
                'data' => ['id', 'title', 'tag', 'address'],
                'metadata' => ['serverEpochMs'],
            ]);

        $id = $response->json('data.id');
        $this->assertStringStartsWith('addr_', $id);

        $this->assertDatabaseHas('user_saved_addresses', [
            'user_id' => $this->user->id,
            'address_code' => $id,
            'title' => 'Gym & Fitness Hub',
        ]);
    }

    public function test_api_41_add_saved_address_fails_without_required_fields(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/users/saved-addresses', [
                'tag' => 'Work',
                // missing title and address
            ]);

        $response->assertStatus(400)
            ->assertJsonPath('success', false)
            ->assertJsonPath('error', 'VALIDATION_FAILED');
    }

    public function test_api_42_delete_saved_address_success(): void
    {
        $addr = UserSavedAddress::create([
            'user_id' => $this->user->id,
            'address_code' => 'addr_99',
            'title' => 'Temporary Point',
            'tag' => 'Other',
            'address' => 'Bhopal Bypass Road',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->deleteJson("/api/v1/users/saved-addresses/{$addr->address_code}");

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('message', 'Address removed successfully');

        $this->assertDatabaseMissing('user_saved_addresses', [
            'id' => $addr->id,
        ]);
    }

    public function test_api_42_delete_non_existent_saved_address_returns_404(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->deleteJson('/api/v1/users/saved-addresses/non_existent_code');

        $response->assertStatus(404)
            ->assertJsonPath('success', false)
            ->assertJsonPath('error', 'ADDRESS_NOT_FOUND');
    }

    public function test_user_can_sync_fcm_token_successfully(): void
    {
        $payload = [
            'fcmToken' => 'eX_91abCd...firebase_token',
            'deviceType' => 'android',
            'deviceModel' => 'Pixel 7 / Samsung SM-G998B',
            'appVersion' => '2.4.0',
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/users/fcm-token', $payload);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('message', 'FCM device token synced successfully');

        $this->user->refresh();
        $this->assertEquals('eX_91abCd...firebase_token', $this->user->fcm_token);
        $this->assertEquals('android', $this->user->device_type);
        $this->assertEquals('Pixel 7 / Samsung SM-G998B', $this->user->device_model);
        $this->assertEquals('2.4.0', $this->user->app_version);
    }

    public function test_user_fcm_token_sync_requires_fcm_token(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/users/fcm-token', [
                'deviceType' => 'android',
            ]);

        $response->assertStatus(400)
            ->assertJsonPath('success', false)
            ->assertJsonPath('error', 'VALIDATION_FAILED');
    }

    public function test_api_emergency_contacts_crud_operations(): void
    {
        // 1. Add emergency contact
        $payload = [
            'name' => 'Rohan Sharma',
            'phone' => '+919876500000',
            'relationship' => 'Brother',
        ];

        $postRes = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/users/emergency-contacts', $payload);

        $postRes->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 201)
            ->assertJsonPath('data.name', 'Rohan Sharma')
            ->assertJsonPath('data.phone', '+919876500000')
            ->assertJsonPath('data.relationship', 'Brother');

        $contactId = $postRes->json('data.id');

        // 2. Get emergency contacts list
        $getRes = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/users/emergency-contacts');

        $getRes->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Rohan Sharma')
            ->assertJsonPath('data.0.phone', '+919876500000');

        // 3. Delete emergency contact
        $delRes = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->deleteJson("/api/v1/users/emergency-contacts/{$contactId}");

        $delRes->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('message', 'Emergency contact deleted successfully');

        // 4. Delete non-existent contact returns 404
        $delRes404 = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->deleteJson("/api/v1/users/emergency-contacts/{$contactId}");

        $delRes404->assertStatus(404)
            ->assertJsonPath('success', false)
            ->assertJsonPath('error', 'CONTACT_NOT_FOUND');
    }
}
