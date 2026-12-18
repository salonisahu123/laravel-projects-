<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserMobileHomeTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected string $userToken;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::create([
            'name' => 'Test User',
            'email' => 'testuser@etiop.in',
            'phone' => '9876543210',
            'city' => 'Bhopal',
            'role' => 'user',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $this->userToken = $this->user->createUserToken();
        auth('user-api')->forgetUser();
        auth('driver-api')->forgetUser();
    }

    public function test_unauthenticated_requests_are_blocked_on_all_module_2_endpoints(): void
    {
        $endpoints = [
            '/api/v1/cities/available',
            '/api/v1/telemetry/city-fleet',
            '/api/v1/routes/popular',
            '/api/v1/locations/autocomplete?query=Arera',
            '/api/v1/locations/reverse-geocode?lat=23.2332&lng=77.4343',
        ];

        foreach ($endpoints as $url) {
            $response = $this->getJson($url);
            $this->assertEquals(401, $response->status(), "Failed on {$url} with status: " . $response->status() . " and body: " . $response->content());
        }
    }

    public function test_driver_token_cannot_access_module_2_endpoints(): void
    {
        $driver = Driver::create([
            'name' => 'Driver Captain',
            'email' => 'driver.captain@etioprapido.com',
            'phone' => '+251911999777',
            'vehicle_type' => 'Bike',
            'vehicle_model' => 'Boxer',
            'vehicle_number' => 'ET-AA-7777',
            'license_number' => 'DL-7777',
            'status' => 'active',
            'verification_status' => 'verified',
        ]);

        $driverToken = auth('driver-api')->login($driver);
        auth('driver-api')->forgetUser();
        auth('user-api')->forgetUser();

        $response = $this->withHeader('Authorization', "Bearer {$driverToken}")
            ->getJson('/api/v1/cities/available');

        $response->assertStatus(401);
    }

    public function test_available_cities_returns_correct_operational_cities(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/cities/available');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'statusCode' => 200,
            'data' => [
                [
                    'city' => 'Bhopal',
                    'state' => 'MP',
                    'isLive' => true,
                    'defaultLat' => 23.2332,
                    'defaultLng' => 77.4343,
                ],
                [
                    'city' => 'Indore',
                    'state' => 'MP',
                    'isLive' => true,
                    'defaultLat' => 22.7196,
                    'defaultLng' => 75.8577,
                ],
                [
                    'city' => 'Ujjain',
                    'state' => 'MP',
                    'isLive' => true,
                    'defaultLat' => 23.1765,
                    'defaultLng' => 75.7885,
                ],
                [
                    'city' => 'Dewas',
                    'state' => 'MP',
                    'isLive' => true,
                    'defaultLat' => 22.9676,
                    'defaultLng' => 76.0534,
                ],
            ],
        ]);

        $response->assertJsonStructure([
            'success',
            'statusCode',
            'data' => [
                '*' => ['city', 'state', 'isLive', 'defaultLat', 'defaultLng'],
            ],
            'metadata' => ['serverEpochMs'],
        ]);
    }

    public function test_telemetry_city_fleet_returns_bhopal_default_counts(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/telemetry/city-fleet?city=Bhopal');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'statusCode' => 200,
            'data' => [
                'city' => 'Bhopal',
                'activeBikeTaxis' => 142,
                'activeAutos' => 89,
                'activeCabs' => 64,
                'activeCouriers' => 51,
                'avgPickupTimeMinutes' => 3,
            ],
        ]);
        $response->assertJsonStructure([
            'metadata' => ['serverEpochMs'],
        ]);
    }

    public function test_telemetry_city_fleet_dynamic_online_drivers(): void
    {
        Driver::create([
            'name' => 'Active Bike Driver',
            'email' => 'online.driver@etioprapido.com',
            'phone' => '+251911999111',
            'city' => 'Indore',
            'vehicle_type' => 'bike_taxi',
            'vehicle_model' => 'Splendor',
            'vehicle_number' => 'MP-09-AB-1234',
            'license_number' => 'DL-9999',
            'is_online' => true,
            'status' => 'active',
            'verification_status' => 'verified',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/telemetry/city-fleet?city=Indore');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'statusCode' => 200,
            'data' => [
                'city' => 'Indore',
                'activeBikeTaxis' => 186, // 185 baseline + 1 live
                'activeAutos' => 110,
                'activeCabs' => 92,
                'activeCouriers' => 68,
                'avgPickupTimeMinutes' => 4,
            ],
        ]);
    }

    public function test_popular_routes_returns_bhopal_routes_by_default(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/routes/popular');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'statusCode' => 200,
            'data' => [
                [
                    'routeId' => 'rte_mp_arera',
                    'from' => 'MP Nagar Zone-1',
                    'to' => 'Arera Colony (E-7)',
                    'distanceKm' => 3.5,
                    'durationMins' => 12,
                    'startingFare' => 40.0,
                ],
                [
                    'routeId' => 'rte_nm_kolar',
                    'from' => 'New Market',
                    'to' => 'Kolar Road',
                    'distanceKm' => 7.8,
                    'durationMins' => 20,
                    'startingFare' => 50.0,
                ],
            ],
        ]);
        $response->assertJsonStructure([
            'metadata' => ['serverEpochMs'],
        ]);
    }

    public function test_popular_routes_returns_indore_routes_when_requested(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/routes/popular?city=Indore');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'statusCode' => 200,
            'data' => [
                [
                    'routeId' => 'rte_ind_pal_vn',
                    'from' => 'Old Palasia',
                    'to' => 'Vijay Nagar (C21 Mall)',
                    'distanceKm' => 6.2,
                    'durationMins' => 18,
                    'startingFare' => 50.0,
                ],
            ],
        ]);
    }

    public function test_locations_autocomplete_fails_without_query(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/locations/autocomplete');

        $response->assertStatus(400);
        $response->assertJson([
            'success' => false,
            'statusCode' => 400,
            'error' => 'VALIDATION_FAILED',
        ]);
        $response->assertJsonStructure(['details']);
    }

    public function test_locations_autocomplete_returns_matching_places(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/locations/autocomplete?query=Arera&city=Bhopal&lat=23.2332&lng=77.4343');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'statusCode' => 200,
            'data' => [
                [
                    'placeId' => 'plc_arera_e7',
                    'mainText' => 'Arera Colony',
                    'secondaryText' => 'Sector E-7, Bhopal, Madhya Pradesh',
                    'latitude' => 23.2156,
                    'longitude' => 77.4412,
                ],
            ],
        ]);
        $response->assertJsonStructure([
            'metadata' => ['serverEpochMs'],
        ]);
    }

    public function test_locations_autocomplete_generates_dynamic_result_for_custom_query(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/locations/autocomplete?query=CustomLocation123&city=Bhopal&lat=23.2500&lng=77.4200');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'statusCode' => 200,
            'data' => [
                [
                    'mainText' => 'CustomLocation123',
                    'latitude' => 23.25,
                    'longitude' => 77.42,
                ],
            ],
        ]);
        $this->assertStringStartsWith('plc_', $response->json('data.0.placeId'));
    }

    public function test_reverse_geocode_fails_without_coordinates(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/locations/reverse-geocode');

        $response->assertStatus(400);
        $response->assertJson([
            'success' => false,
            'statusCode' => 400,
            'error' => 'VALIDATION_FAILED',
        ]);
    }

    public function test_reverse_geocode_fails_with_invalid_coordinates(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/locations/reverse-geocode?lat=120&lng=200');

        $response->assertStatus(400);
        $response->assertJson([
            'success' => false,
            'statusCode' => 400,
            'error' => 'VALIDATION_FAILED',
        ]);
    }

    public function test_reverse_geocode_returns_exact_readable_address(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/locations/reverse-geocode?lat=23.2332&lng=77.4343');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'statusCode' => 200,
            'data' => [
                'formattedAddress' => 'MP Nagar Zone-1, Bhopal, Madhya Pradesh 462011',
                'shortAddress' => 'MP Nagar Zone-1, Bhopal',
                'city' => 'Bhopal',
            ],
        ]);
        $response->assertJsonStructure([
            'metadata' => ['serverEpochMs'],
        ]);
    }

    public function test_reverse_geocode_returns_arera_colony_for_coordinates_11b(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/locations/reverse-geocode?lat=23.2156&lng=77.4412');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'statusCode' => 200,
            'data' => [
                'formattedAddress' => 'Arera Colony, Bhopal, Madhya Pradesh 462016',
                'shortAddress' => 'Arera Colony, Bhopal',
                'city' => 'Bhopal',
            ],
        ]);
        $response->assertJsonStructure([
            'metadata' => ['serverEpochMs'],
        ]);
    }

    public function test_api_app_config_returns_remote_config_without_auth(): void
    {
        $response = $this->getJson('/api/v1/app/config');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('data.minAppVersion', '2.0.0')
            ->assertJsonPath('data.latestAppVersion', '2.4.0')
            ->assertJsonPath('data.forceUpdate', false)
            ->assertJsonPath('data.maintenanceMode', false)
            ->assertJsonPath('data.supportPhone', '+918000000000')
            ->assertJsonPath('data.whatsappSupport', '+919876543210')
            ->assertJsonPath('data.privacyPolicyUrl', 'https://etiopraftar.acttconnect.com/privacy')
            ->assertJsonPath('data.termsUrl', 'https://etiopraftar.acttconnect.com/terms');

        $aliasResponse = $this->getJson('/api/v1/config');
        $aliasResponse->assertStatus(200)
            ->assertJsonPath('success', true);
    }

    public function test_locations_autocomplete_includes_flutter_parcel_flow_fields(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/locations/autocomplete?query=Arera&lat=&lng=');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.0.primaryText', 'Arera Colony')
            ->assertJsonPath('data.0.title', 'Arera Colony')
            ->assertJsonPath('data.0.address', 'Sector E-7, Bhopal, Madhya Pradesh')
            ->assertJsonPath('data.0.details', 'Sector E-7, Bhopal, Madhya Pradesh')
            ->assertJsonPath('data.0.lat', 23.2156)
            ->assertJsonPath('data.0.lng', 77.4412);
    }

    public function test_reverse_geocode_includes_address_and_city_fields(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/locations/reverse-geocode?latitude=23.2332&longitude=77.4343');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.formattedAddress', 'MP Nagar Zone-1, Bhopal, Madhya Pradesh 462011')
            ->assertJsonPath('data.address', 'MP Nagar Zone-1, Bhopal, Madhya Pradesh 462011')
            ->assertJsonPath('data.city', 'Bhopal');
    }
}
