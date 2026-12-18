<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\Parcel;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserMobileOrdersRecoveryTest extends TestCase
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
            'city' => 'Bhopal',
            'wallet_balance' => 421.00,
            'role' => 'user',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $this->userToken = $this->user->createUserToken();

        auth('user-api')->forgetUser();
        auth('driver-api')->forgetUser();
    }

    public function test_unauthenticated_requests_are_blocked_on_module_7(): void
    {
        $endpoints = [
            '/api/v1/users/active-bookings',
            '/api/v1/orders/history',
        ];

        foreach ($endpoints as $url) {
            $response = $this->getJson($url);
            $response->assertStatus(401);
        }
    }

    public function test_driver_token_cannot_access_module_7_endpoints(): void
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
            ->getJson('/api/v1/users/active-bookings');

        $response->assertStatus(401);

        auth()->shouldUse('user-api');
        auth('driver-api')->forgetUser();
        auth('user-api')->forgetUser();
    }

    public function test_api_46_active_bookings_returns_cold_start_structure(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/users/active-bookings');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonStructure([
                'success',
                'statusCode',
                'data' => [
                    'hasActiveRide',
                    'activeRide',
                    'hasActiveParcel',
                    'activeParcel',
                ],
                'metadata' => ['serverEpochMs'],
            ]);
    }

    public function test_api_46_active_bookings_recovers_live_ride_and_parcel_sessions(): void
    {
        // Create an active in-progress ride
        $ride = Ride::create([
            'ride_code' => 'ETR-INST-8821',
            'user_id' => $this->user->id,
            'pickup_address' => 'MP Nagar Zone-1',
            'dropoff_address' => 'Arera Colony (10 No.)',
            'fare_amount' => 104.00,
            'status' => 'InProgress',
        ]);

        // Create an active parcel order
        $parcel = Parcel::create([
            'consignment_code' => 'ETP-9842',
            'user_id' => $this->user->id,
            'sender_name' => 'Pooja Verma',
            'sender_phone' => '9876543210',
            'receiver_name' => 'Rahul Saxena',
            'receiver_phone' => '9123456789',
            'pickup_address' => 'MP Nagar',
            'dropoff_address' => 'Arera Colony',
            'price_quote' => 65.00,
            'pickup_otp' => '5124',
            'delivery_otp' => '8391',
            'status' => 'In Transit',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/users/active-bookings');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.hasActiveRide', true)
            ->assertJsonPath('data.activeRide.bookingId', 'ETR-INST-8821')
            ->assertJsonPath('data.activeRide.status', 'InProgress')
            ->assertJsonPath('data.hasActiveParcel', true)
            ->assertJsonPath('data.activeParcel.bookingId', 'ETP-9842')
            ->assertJsonPath('data.activeParcel.status', 'In Transit');
    }

    public function test_api_47_orders_history_returns_tabbed_rides_and_parcels(): void
    {
        // Create a scheduled ride
        Ride::create([
            'ride_code' => 'ETR-SCHED-01',
            'user_id' => $this->user->id,
            'service_title' => 'Commercial Taxi',
            'pickup_address' => 'Arera Colony',
            'dropoff_address' => 'Bhopal Junction',
            'fare_amount' => 318.10,
            'status' => 'Scheduled',
        ]);

        // Create a delivered parcel
        Parcel::create([
            'consignment_code' => 'ETP-9842',
            'user_id' => $this->user->id,
            'sender_name' => 'Pooja Verma',
            'sender_phone' => '9876543210',
            'receiver_name' => 'Rahul Saxena',
            'receiver_phone' => '9123456789',
            'package_category' => 'Documents',
            'pickup_address' => 'MP Nagar',
            'dropoff_address' => 'Arera Colony',
            'price_quote' => 65.00,
            'pickup_otp' => '5124',
            'delivery_otp' => '8391',
            'status' => 'Delivered',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/orders/history?type=all&status=all&page=1&limit=20');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonStructure([
                'success',
                'statusCode',
                'data' => [
                    'rides' => [
                        '*' => ['bookingId', 'serviceTitle', 'pickupAddress', 'dropoffAddress', 'totalFare', 'status'],
                    ],
                    'parcels' => [
                        '*' => ['bookingId', 'packageCategory', 'pickupAddress', 'dropoffAddress', 'price', 'status'],
                    ],
                ],
                'metadata' => ['serverEpochMs'],
            ]);

        $this->assertEquals('ETR-SCHED-01', $response->json('data.rides.0.bookingId'));
        $this->assertEquals('ETP-9842', $response->json('data.parcels.0.bookingId'));
    }

    public function test_api_47_orders_history_filters_by_rides_type(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/orders/history?type=rides&status=all');

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertNotEmpty($response->json('data.rides'));
        $this->assertEmpty($response->json('data.parcels'));
    }

    public function test_api_47_orders_history_filters_by_parcels_type(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/orders/history?type=parcels&status=all');

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertEmpty($response->json('data.rides'));
        $this->assertNotEmpty($response->json('data.parcels'));
    }
}
