<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\Parcel;
use App\Models\Ride;
use App\Models\User;
use App\Services\FcmNotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Mockery;
use Tests\TestCase;

class MissingEndpointsAndParcelDispatchTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected string $userToken;
    protected Driver $bikeDriver;
    protected string $bikeDriverToken;
    protected Driver $autoDriver;
    protected string $autoDriverToken;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::create([
            'name' => 'Pooja Verma',
            'email' => 'pooja.test@etiop.in',
            'phone' => '9876543210',
            'city' => 'Bhopal',
            'role' => 'user',
            'status' => 'active',
            'fcm_token' => 'user_fcm_token_98765',
            'password' => Hash::make('secret123'),
        ]);
        $this->userToken = $this->user->createUserToken();

        $this->bikeDriver = Driver::create([
            'name' => 'Ramesh Bike',
            'phone' => '+919800011122',
            'email' => 'ramesh.bike@etiop.in',
            'city' => 'Bhopal',
            'vehicle_type' => 'Bike',
            'vehicle_number' => 'MP 04 BK 1122',
            'vehicle_model' => 'Hero Splendor',
            'license_number' => 'DL-BIKE-1122',
            'verification_status' => 'verified',
            'status' => 'active',
            'is_online' => true,
            'current_lat' => 23.2340,
            'current_lng' => 77.4350,
            'fcm_token' => 'fcm_bike_driver_token',
        ]);
        $this->bikeDriverToken = auth('driver-api')->fromUser($this->bikeDriver);

        $this->autoDriver = Driver::create([
            'name' => 'Suresh Auto',
            'phone' => '+919800033344',
            'email' => 'suresh.auto@etiop.in',
            'city' => 'Bhopal',
            'vehicle_type' => 'Auto',
            'vehicle_number' => 'MP 04 AU 3344',
            'vehicle_model' => 'Bajaj RE Cargo',
            'license_number' => 'DL-AUTO-3344',
            'verification_status' => 'verified',
            'status' => 'active',
            'is_online' => true,
            'current_lat' => 23.2310,
            'current_lng' => 77.4320,
            'fcm_token' => 'fcm_auto_driver_token',
        ]);
        $this->autoDriverToken = auth('driver-api')->fromUser($this->autoDriver);

        auth('user-api')->forgetUser();
        auth('driver-api')->forgetUser();
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_user_nearby_drivers_endpoint_works(): void
    {
        $res = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/user/nearby-drivers?lat=23.2332&lng=77.4343');

        $res->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'drivers' => [
                        '*' => ['id', 'name', 'vehicleType', 'lat', 'lng', 'etaMinutes'],
                    ],
                    'count',
                ],
            ]);

        $this->assertGreaterThanOrEqual(2, $res->json('data.count'));
    }

    public function test_driver_location_endpoint_updates_coordinates(): void
    {
        $res = $this->withHeader('Authorization', "Bearer {$this->bikeDriverToken}")
            ->postJson('/api/v1/driver/location', [
                'lat' => 23.2410,
                'lng' => 77.4450,
                'heading' => 135,
            ]);

        $res->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.lat', 23.241)
            ->assertJsonPath('data.lng', 77.445);

        $this->bikeDriver->refresh();
        $this->assertEquals(23.2410, (float) $this->bikeDriver->current_lat);
        $this->assertEquals(77.4450, (float) $this->bikeDriver->current_lng);
    }

    public function test_driver_trips_endpoints_resolve_by_booking_code_and_numeric_id(): void
    {
        $ride = Ride::create([
            'ride_code' => 'ETR-1954',
            'user_id' => $this->user->id,
            'driver_id' => $this->bikeDriver->id,
            'pickup_address' => 'MP Nagar Zone-1',
            'dropoff_address' => 'Arera Colony E-7',
            'vehicle_type' => 'Bike',
            'distance_km' => 3.2,
            'fare_amount' => 75.00,
            'status' => 'accepted',
            'payment_method' => 'Cash',
            'payment_status' => 'pending',
            'start_otp' => '4321',
        ]);

        // Show by ETR-1954
        $this->withHeader('Authorization', "Bearer {$this->bikeDriverToken}")
            ->getJson('/api/v1/driver/trips/ETR-1954')
            ->assertStatus(200)
            ->assertJsonPath('data.id', $ride->id)
            ->assertJsonPath('data.bookingId', 'ETR-1954');

        // Status update by ETR-1954
        $this->withHeader('Authorization', "Bearer {$this->bikeDriverToken}")
            ->patchJson('/api/v1/driver/trips/ETR-1954/status', ['status' => 'In Progress'])
            ->assertStatus(200)
            ->assertJsonPath('data.id', $ride->id)
            ->assertJsonPath('data.bookingId', 'ETR-1954');

        // Collect Cash by ETR-1954
        $this->withHeader('Authorization', "Bearer {$this->bikeDriverToken}")
            ->postJson('/api/v1/driver/trips/ETR-1954/collect-cash', [
                'cashCollected' => 75.00,
                'isFullAmountReceived' => true,
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.id', $ride->id)
            ->assertJsonPath('data.bookingId', 'ETR-1954')
            ->assertJsonPath('data.isPaid', true);

        // Rate Rider by ETR-1954
        $this->withHeader('Authorization', "Bearer {$this->bikeDriverToken}")
            ->postJson('/api/v1/driver/trips/ETR-1954/rate-rider', ['rating' => 5])
            ->assertStatus(200)
            ->assertJsonPath('data.id', $ride->id)
            ->assertJsonPath('data.bookingId', 'ETR-1954');

        // Invoice by ETR-1954
        $this->withHeader('Authorization', "Bearer {$this->bikeDriverToken}")
            ->getJson('/api/v1/driver/trips/ETR-1954/invoice')
            ->assertStatus(200)
            ->assertJsonPath('data.id', $ride->id)
            ->assertJsonPath('data.bookingId', 'ETR-1954');

        // Missing booking returns clean 404 JSON
        $this->withHeader('Authorization', "Bearer {$this->bikeDriverToken}")
            ->getJson('/api/v1/driver/trips/ETR-999999')
            ->assertStatus(404)
            ->assertJsonPath('success', false);
    }

    public function test_parcel_booking_dispatches_to_matching_drivers_and_works_in_driver_endpoints(): void
    {
        $fcmMock = Mockery::mock(FcmNotificationService::class);
        $fcmMock->shouldReceive('sendParcelIncomingOffer')
            ->once()
            ->withArgs(function (string $token, array $params) {
                return $token === 'fcm_bike_driver_token'
                    && ! empty($params['bookingId'])
                    && ! empty($params['pickupOtp'])
                    && ! empty($params['deliveryOtp']);
            })
            ->andReturn(['success' => true]);
        $fcmMock->shouldReceive('sendUserAlert')->andReturn(['success' => true]);
        $this->app->instance(FcmNotificationService::class, $fcmMock);

        // 1. User books 2_wheeler parcel
        $bookRes = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/parcels/book-order', [
                'pickupAddress' => 'MP Nagar Zone-1, Bhopal',
                'dropoffAddress' => 'Arera Colony E-7, Bhopal',
                'pickupLat' => 23.2332,
                'pickupLng' => 77.4343,
                'dropLat' => 23.2156,
                'dropLng' => 77.4412,
                'senderName' => 'Pooja Verma',
                'senderPhone' => '9876543210',
                'receiverName' => 'Rahul Saxena',
                'receiverPhone' => '9123456789',
                'packageCategory' => 'doc',
                'weight' => '2 kg',
                'vehicleType' => '2_wheeler',
                'orderType' => 'parcel',
                'isParcel' => true,
                'serviceType' => 'parcel',
                'paymentMethod' => 'Cash',
                'totalFare' => 55.0,
            ]);

        $bookRes->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.isParcel', true);

        $parcelCode = $bookRes->json('data.bookingId');
        $parcelId = $bookRes->json('data.id');
        $pickupOtp = $bookRes->json('data.pickupOtp');
        $deliveryOtp = $bookRes->json('data.deliveryOtp');

        // 2. Bike Driver sees pending parcel in active & my-deliveries?tab=active
        auth()->shouldUse('driver-api');
        auth('user-api')->forgetUser();
        auth('driver-api')->forgetUser();
        auth('driver-api')->setToken($this->bikeDriverToken);

        $activeRes = $this->withHeader('Authorization', "Bearer {$this->bikeDriverToken}")
            ->getJson('/api/v1/driver/trips/active');
        $activeRes->assertStatus(200)
            ->assertJsonPath('hasActiveTrip', true)
            ->assertJsonPath('isParcel', true)
            ->assertJsonPath('data.bookingId', $parcelCode);

        $deliveriesRes = $this->withHeader('Authorization', "Bearer {$this->bikeDriverToken}")
            ->getJson('/api/v1/driver/trips/my-deliveries?tab=active');
        $deliveriesRes->assertStatus(200)
            ->assertJsonPath('data.0.bookingId', $parcelCode)
            ->assertJsonPath('data.0.isParcel', true);

        // 3. Driver accepts parcel via /driver/trips/{ETP-xxxx}/accept
        $this->withHeader('Authorization', "Bearer {$this->bikeDriverToken}")
            ->postJson("/api/v1/driver/trips/{$parcelCode}/accept")
            ->assertStatus(200)
            ->assertJsonPath('data.bookingId', $parcelCode)
            ->assertJsonPath('data.isParcel', true);

        // 4. Driver updates parcel status via /driver/trips/{numericId}/status
        $this->withHeader('Authorization', "Bearer {$this->bikeDriverToken}")
            ->patchJson("/api/v1/driver/trips/{$parcelId}/status", ['status' => 'Arrived'])
            ->assertStatus(200)
            ->assertJsonPath('data.id', $parcelId)
            ->assertJsonPath('data.bookingId', $parcelCode)
            ->assertJsonPath('data.isParcel', true);

        // 5. Driver verifies pickup & delivery via ETP-xxxx and numeric id
        $this->withHeader('Authorization', "Bearer {$this->bikeDriverToken}")
            ->postJson("/api/v1/driver/parcels/{$parcelCode}/verify-pickup", ['otp' => $pickupOtp])
            ->assertStatus(200)
            ->assertJsonPath('data.status', 'in_transit');

        $this->withHeader('Authorization', "Bearer {$this->bikeDriverToken}")
            ->postJson("/api/v1/driver/parcels/{$parcelId}/verify-delivery", ['otp' => $deliveryOtp])
            ->assertStatus(200)
            ->assertJsonPath('data.status', 'delivered');

        $this->assertDatabaseHas('parcels', [
            'id' => $parcelId,
            'consignment_code' => $parcelCode,
            'driver_id' => $this->bikeDriver->id,
            'status' => 'delivered',
        ]);
    }

    public function test_3_wheeler_cargo_parcel_dispatches_strictly_to_auto_driver(): void
    {
        $fcmMock = Mockery::mock(FcmNotificationService::class);
        $fcmMock->shouldReceive('sendParcelIncomingOffer')
            ->once()
            ->withArgs(function (string $token, array $params) {
                return $token === 'fcm_auto_driver_token'
                    && $params['vehicleType'] === '3_wheeler_cargo';
            })
            ->andReturn(['success' => true]);
        $this->app->instance(FcmNotificationService::class, $fcmMock);

        $res = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/parcels/book-order', [
                'pickupAddress' => 'Bhopal Junction',
                'dropoffAddress' => 'MP Nagar Zone-2',
                'receiverName' => 'Mohan',
                'receiverPhone' => '9876500001',
                'vehicleType' => '3_wheeler_cargo',
                'orderType' => 'parcel',
                'isParcel' => true,
                'serviceType' => 'parcel',
                'totalFare' => 140.0,
            ]);

        $res->assertStatus(201);
        $parcelCode = $res->json('data.bookingId');

        auth()->shouldUse('driver-api');
        auth('user-api')->forgetUser();
        auth('driver-api')->forgetUser();
        auth('driver-api')->setToken($this->autoDriverToken);

        // Auto driver sees 3_wheeler_cargo parcel in my-deliveries?tab=active
        $this->withHeader('Authorization', "Bearer {$this->autoDriverToken}")
            ->getJson('/api/v1/driver/trips/my-deliveries?tab=active')
            ->assertStatus(200)
            ->assertJsonPath('data.0.bookingId', $parcelCode)
            ->assertJsonPath('data.0.isParcel', true);

        // Bike driver should NOT see 3_wheeler_cargo parcel in my-deliveries?tab=active
        auth('driver-api')->forgetUser();
        auth('driver-api')->setToken($this->bikeDriverToken);

        $bikeList = $this->withHeader('Authorization', "Bearer {$this->bikeDriverToken}")
            ->getJson('/api/v1/driver/trips/my-deliveries?tab=active')
            ->assertStatus(200)
            ->json('data');

        $this->assertFalse(collect($bikeList)->contains('bookingId', $parcelCode));
    }
}
