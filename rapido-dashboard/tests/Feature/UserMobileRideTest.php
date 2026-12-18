<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\Ride;
use App\Models\User;
use App\Models\UserSosAlert;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserMobileRideTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected string $userToken;
    protected Driver $driver;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::create([
            'name' => 'Pooja Verma',
            'email' => 'pooja.verma@etiop.in',
            'phone' => '9826098765',
            'city' => 'Bhopal',
            'wallet_balance' => 500.00,
            'role' => 'user',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $this->userToken = $this->user->createUserToken();
        auth('user-api')->forgetUser();
        auth('driver-api')->forgetUser();

        $this->driver = Driver::create([
            'name' => 'Suresh Verma',
            'email' => 'suresh.driver@etioprapido.com',
            'phone' => '+919876543210',
            'vehicle_type' => 'Car',
            'vehicle_model' => 'Toyota Etios • White',
            'vehicle_number' => 'MP 04 TA 4421',
            'license_number' => 'DL-4421',
            'rating' => 4.85,
            'current_lat' => 23.2350,
            'current_lng' => 77.4320,
            'is_online' => true,
            'status' => 'active',
            'verification_status' => 'verified',
        ]);
    }

    public function test_unauthenticated_requests_are_blocked_on_all_module_3_endpoints(): void
    {
        $endpoints = [
            ['method' => 'get', 'url' => '/api/v1/rides/cancellation-reasons'],
            ['method' => 'post', 'url' => '/api/v1/rides/fare-estimate'],
            ['method' => 'post', 'url' => '/api/v1/promos/validate'],
            ['method' => 'post', 'url' => '/api/v1/rides/book-instant'],
            ['method' => 'post', 'url' => '/api/v1/rides/ETR-TEST/cancel-search'],
            ['method' => 'get', 'url' => '/api/v1/rides/ETR-TEST/active'],
            ['method' => 'get', 'url' => '/api/v1/rides/ETR-TEST/driver-location'],
            ['method' => 'get', 'url' => '/api/v1/rides/ETR-TEST/chat-history'],
            ['method' => 'post', 'url' => '/api/v1/rides/ETR-TEST/chat'],
            ['method' => 'post', 'url' => '/api/v1/safety/sos'],
            ['method' => 'post', 'url' => '/api/v1/rides/ETR-TEST/rate-and-tip'],
            ['method' => 'get', 'url' => '/api/v1/rides/ETR-TEST/invoice-pdf'],
        ];

        foreach ($endpoints as $ep) {
            $method = $ep['method'] . 'Json';
            $response = $this->$method($ep['url']);
            $this->assertEquals(401, $response->status(), "Failed on {$ep['url']} expected 401 but got " . $response->status());
        }
    }

    public function test_fare_estimate_returns_multi_category_fare_breakdown(): void
    {
        $payload = [
            'pickupAddress' => 'MP Nagar Zone-1, Bhopal',
            'dropoffAddress' => 'Arera Colony (10 No.), Bhopal',
            'pickupLat' => 23.2332,
            'pickupLng' => 77.4343,
            'dropLat' => 23.2156,
            'dropLng' => 77.4412,
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/rides/fare-estimate', $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'statusCode' => 200,
            'data' => [
                'distanceKm' => 4.8,
                'durationMins' => 16,
                'categories' => [
                    [
                        'serviceType' => 'bike_taxi',
                        'serviceTitle' => 'Bike Taxi (Solo)',
                        'baseFare' => 25.0,
                        'distanceFare' => 24.0,
                        'taxes' => 2.5,
                        'totalFare' => 51.5,
                        'etaMins' => 2,
                        'hasHelmetBadge' => true,
                    ],
                    [
                        'serviceType' => 'auto',
                        'serviceTitle' => 'Auto Rickshaw',
                        'baseFare' => 35.0,
                        'distanceFare' => 33.6,
                        'taxes' => 3.4,
                        'totalFare' => 72.0,
                        'etaMins' => 3,
                    ],
                    [
                        'serviceType' => 'cab_comfort',
                        'serviceTitle' => 'Cab Comfort AC (4-Wheeler)',
                        'baseFare' => 70.0,
                        'distanceFare' => 57.6,
                        'taxes' => 6.4,
                        'totalFare' => 134.0,
                        'etaMins' => 5,
                        'hasAc' => true,
                    ],
                    [
                        'serviceType' => 'commercial_taxi',
                        'serviceTitle' => 'Commercial Taxi (Yellow Plate)',
                        'baseFare' => 80.0,
                        'distanceFare' => 67.2,
                        'taxes' => 7.4,
                        'totalFare' => 154.6,
                        'etaMins' => 7,
                        'isCommercialPsv' => true,
                    ],
                ],
            ],
        ]);
        $response->assertJsonStructure(['metadata' => ['serverEpochMs']]);
    }

    public function test_fare_estimate_fails_with_invalid_coordinates(): void
    {
        $payload = [
            'pickupAddress' => 'Bhopal',
            'dropoffAddress' => 'Indore',
            'pickupLat' => 999.0, // invalid
            'pickupLng' => 77.4343,
            'dropLat' => 23.2156,
            'dropLng' => 77.4412,
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/rides/fare-estimate', $payload);

        $response->assertStatus(400);
        $response->assertJson([
            'success' => false,
            'statusCode' => 400,
            'error' => 'VALIDATION_FAILED',
        ]);
    }

    public function test_promo_validation_succeeds_for_etiopride(): void
    {
        $payload = [
            'promoCode' => 'ETIOPRIDE',
            'serviceType' => 'cab_comfort',
            'grossFare' => 134.0,
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/promos/validate', $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'statusCode' => 200,
            'data' => [
                'promoCode' => 'ETIOPRIDE',
                'isValid' => true,
                'discountAmount' => 30.0,
                'finalFare' => 104.0,
                'message' => '₹30 discount unlocked on your ride!',
            ],
        ]);
    }

    public function test_promo_validation_fails_for_invalid_code(): void
    {
        $payload = [
            'promoCode' => 'INVALIDCODE123',
            'grossFare' => 134.0,
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/promos/validate', $payload);

        $response->assertStatus(400);
        $response->assertJson([
            'success' => false,
            'statusCode' => 400,
            'error' => 'INVALID_PROMO',
        ]);
    }

    public function test_instant_ride_booking_creates_booking_and_otp(): string
    {
        $payload = [
            'serviceType' => 'cab_comfort',
            'serviceTitle' => 'Cab Comfort AC (4-Wheeler)',
            'pickupAddress' => 'MP Nagar Zone-1, Bhopal',
            'dropoffAddress' => 'Arera Colony (10 No.), Bhopal',
            'pickupLat' => 23.2332,
            'pickupLng' => 77.4343,
            'dropLat' => 23.2156,
            'dropLng' => 77.4412,
            'distanceKm' => 4.8,
            'durationMins' => 16,
            'paymentMode' => 'Cash',
            'promoCode' => 'ETIOPRIDE',
            'totalFare' => 104.0,
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/rides/book-instant', $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'statusCode' => 200,
            'data' => [
                'status' => 'Searching',
                'searchTimeoutSeconds' => 45,
            ],
        ]);

        $bookingId = $response->json('data.bookingId');
        $this->assertNotEmpty($bookingId);
        $this->assertStringStartsWith('ETR-INST-', $bookingId);
        $this->assertEquals(4, strlen($response->json('data.startOtp')));

        $this->assertDatabaseHas('rides', [
            'ride_code' => $bookingId,
            'user_id' => $this->user->id,
            'status' => 'Searching',
        ]);

        return $bookingId;
    }

    public function test_cancel_search_cancels_active_ride(): void
    {
        $ride = Ride::create([
            'ride_code' => 'ETR-INST-9999',
            'user_id' => $this->user->id,
            'pickup_address' => 'MP Nagar',
            'dropoff_address' => 'Arera Colony',
            'status' => 'Searching',
            'fare_amount' => 104.0,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson("/api/v1/rides/{$ride->ride_code}/cancel-search", [
                'reason' => 'Driver search took too long',
            ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'statusCode' => 200,
            'message' => 'Ride search cancelled successfully',
        ]);

        $ride->refresh();
        $this->assertEquals('Cancelled', $ride->status);
        $this->assertEquals('Driver search took too long', $ride->cancellation_reason);
    }

    public function test_active_trip_state_returns_trip_and_driver_telemetry(): void
    {
        $ride = Ride::create([
            'ride_code' => 'ETR-INST-8821',
            'user_id' => $this->user->id,
            'driver_id' => $this->driver->id,
            'service_type' => 'cab_comfort',
            'service_title' => 'Cab Comfort AC (4-Wheeler)',
            'pickup_address' => 'MP Nagar Zone-1, Bhopal',
            'dropoff_address' => 'Arera Colony (10 No.), Bhopal',
            'pickup_lat' => 23.2332,
            'pickupLng' => 77.4343,
            'dropoff_lat' => 23.2156,
            'dropoff_lng' => 77.4412,
            'distance_km' => 4.8,
            'duration_mins' => 16,
            'start_otp' => '7194',
            'fare_amount' => 104.0,
            'payment_method' => 'Cash',
            'status' => 'Confirmed',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson("/api/v1/rides/{$ride->ride_code}/active");

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'statusCode' => 200,
            'data' => [
                'bookingId' => 'ETR-INST-8821',
                'serviceType' => 'cab_comfort',
                'serviceTitle' => 'Cab Comfort AC (4-Wheeler)',
                'pickupAddress' => 'MP Nagar Zone-1, Bhopal',
                'dropoffAddress' => 'Arera Colony (10 No.), Bhopal',
                'startOtp' => '7194',
                'totalFare' => 104.0,
                'paymentMode' => 'Cash',
                'status' => 'Confirmed',
                'driver' => [
                    'name' => 'Suresh Verma',
                    'rating' => 4.85,
                    'vehiclePlate' => 'MP 04 TA 4421',
                    'vehicleModel' => 'Toyota Etios • White',
                    'etaMinutes' => 3,
                ],
            ],
        ]);
    }

    public function test_driver_location_polling_returns_telemetry(): void
    {
        $ride = Ride::create([
            'ride_code' => 'ETR-INST-7711',
            'user_id' => $this->user->id,
            'driver_id' => $this->driver->id,
            'pickup_address' => 'MP Nagar',
            'dropoff_address' => 'Arera Colony',
            'status' => 'Confirmed',
            'fare_amount' => 104.0,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson("/api/v1/rides/{$ride->ride_code}/driver-location");

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'statusCode' => 200,
            'data' => [
                'currentLat' => 23.235,
                'currentLng' => 77.432,
                'heading' => 182.0,
                'etaMinutes' => 2,
                'status' => 'Arriving',
            ],
        ]);
    }

    public function test_chat_send_and_history(): void
    {
        $ride = Ride::create([
            'ride_code' => 'ETR-INST-6622',
            'user_id' => $this->user->id,
            'driver_id' => $this->driver->id,
            'pickup_address' => 'MP Nagar',
            'dropoff_address' => 'Arera Colony',
            'status' => 'Confirmed',
            'fare_amount' => 104.0,
        ]);

        // 1. Send chat message
        $sendResponse = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson("/api/v1/rides/{$ride->ride_code}/chat", [
                'message' => 'I am standing near the main gate.',
                'senderType' => 'rider',
            ]);

        $sendResponse->assertStatus(200);
        $sendResponse->assertJson([
            'success' => true,
            'statusCode' => 200,
        ]);
        $this->assertNotEmpty($sendResponse->json('data.messageId'));
        $this->assertNotEmpty($sendResponse->json('data.timestamp'));

        // 2. Get chat history
        $historyResponse = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson("/api/v1/rides/{$ride->ride_code}/chat-history");

        $historyResponse->assertStatus(200);
        $historyResponse->assertJson([
            'success' => true,
            'statusCode' => 200,
            'data' => [
                [
                    'sender' => 'rider',
                    'text' => 'I am standing near the main gate.',
                ],
            ],
        ]);
    }

    public function test_emergency_sos_telemetry_trigger(): void
    {
        $payload = [
            'bookingId' => 'ETR-INST-8821',
            'currentLat' => 23.2312,
            'currentLng' => 77.4380,
            'dialedNumber' => '112',
            'batteryPercent' => 84,
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/safety/sos', $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'statusCode' => 200,
            'message' => 'Emergency SOS broadcast activated with Etiop 24x7 Safety Command',
        ]);

        $this->assertDatabaseHas('user_sos_alerts', [
            'user_id' => $this->user->id,
            'booking_code' => 'ETR-INST-8821',
            'dialed_number' => '112',
            'battery_percent' => 84,
        ]);
    }

    public function test_rate_driver_submit_tags_and_tip(): void
    {
        $ride = Ride::create([
            'ride_code' => 'ETR-INST-5533',
            'user_id' => $this->user->id,
            'driver_id' => $this->driver->id,
            'pickup_address' => 'MP Nagar',
            'dropoff_address' => 'Arera Colony',
            'status' => 'completed',
            'fare_amount' => 104.0,
        ]);

        $payload = [
            'rating' => 5,
            'feedback' => 'Great driving and clean vehicle',
            'tags' => ['Polite Driver', 'Clean Cab', 'Safe Route'],
            'tipAmount' => 20.0,
            'tipPaymentMode' => 'Wallet',
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson("/api/v1/rides/{$ride->ride_code}/rate-and-tip", $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'statusCode' => 200,
            'message' => 'Rating and tip submitted successfully',
        ]);

        $ride->refresh();
        $this->assertEquals(5, $ride->rider_rating);
        $this->assertEquals('Great driving and clean vehicle', $ride->rider_feedback);
        $this->assertEquals(['Polite Driver', 'Clean Cab', 'Safe Route'], $ride->rider_feedback_tags);
        $this->assertEquals('20.00', $ride->tip_amount);
        $this->assertEquals('Wallet', $ride->tip_payment_mode);
    }

    public function test_download_digital_tax_invoice_pdf(): void
    {
        $ride = Ride::create([
            'ride_code' => 'ETR-INST-8821',
            'user_id' => $this->user->id,
            'driver_id' => $this->driver->id,
            'service_title' => 'Cab Comfort AC (4-Wheeler)',
            'pickup_address' => 'MP Nagar Zone-1, Bhopal',
            'dropoff_address' => 'Arera Colony (10 No.), Bhopal',
            'distance_km' => 4.8,
            'fare_amount' => 104.0,
            'payment_method' => 'Cash',
            'status' => 'completed',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->get("/api/v1/rides/{$ride->ride_code}/invoice-pdf");

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString('inline; filename="Invoice-ETR-INST-8821.pdf"', $response->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF-1.4', $response->getContent());
    }

    public function test_api_ride_cancellation_reasons_returns_list(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/rides/cancellation-reasons');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonCount(5, 'data')
            ->assertJsonFragment([
                'id' => 'driver_delayed',
                'title' => 'Captain is not moving or delayed',
            ])
            ->assertJsonFragment([
                'id' => 'changed_mind',
                'title' => 'Change of plans / No longer needed',
            ]);
    }

    public function test_api_cancel_active_ride_after_captain_assignment(): void
    {
        $ride = Ride::create([
            'ride_code' => 'ETR-INST-7731',
            'user_id' => $this->user->id,
            'driver_id' => $this->driver->id,
            'service_type' => 'commercial_taxi',
            'status' => 'accepted',
            'is_scheduled' => false,
            'pickup_address' => 'MP Nagar Zone-1, Bhopal',
            'dropoff_address' => 'Arera Colony (10 No.), Bhopal',
            'fare_amount' => 150.0,
        ]);

        $payload = [
            'reasonId' => 'driver_delayed',
            'reason' => 'Captain is not moving towards pickup',
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson("/api/v1/rides/{$ride->ride_code}/cancel", $payload);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('message', 'Ride cancelled successfully')
            ->assertJsonPath('data.feeWaived', true);

        $this->assertEquals(0.0, (float) $response->json('data.cancellationFee'));

        $this->assertDatabaseHas('rides', [
            'id' => $ride->id,
            'status' => 'Cancelled',
            'cancellation_reason' => 'Captain is not moving towards pickup',
        ]);
    }

    public function test_api_send_tip_post_trip_successfully(): void
    {
        $this->user->update(['wallet_balance' => 250.00]);

        $ride = Ride::create([
            'ride_code' => 'ETR-INST-9944',
            'user_id' => $this->user->id,
            'driver_id' => $this->driver->id,
            'service_type' => 'commercial_taxi',
            'status' => 'completed',
            'is_scheduled' => false,
            'pickup_address' => 'MP Nagar Zone-1, Bhopal',
            'dropoff_address' => 'Arera Colony (10 No.), Bhopal',
            'fare_amount' => 120.0,
        ]);

        $payload = [
            'tipAmount' => 30.0,
            'paymentMethod' => 'wallet',
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson("/api/v1/rides/{$ride->ride_code}/tip", $payload);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('message', 'Tip sent successfully');

        $this->assertEquals(220.00, (float) $response->json('data.newWalletBalance'));
        $this->assertEquals(220.00, (float) $this->user->fresh()->wallet_balance);
        $this->assertEquals('30.00', $ride->fresh()->tip_amount);
    }

    public function test_api_send_tip_insufficient_wallet_balance_fails(): void
    {
        $this->user->update(['wallet_balance' => 10.00]);

        $ride = Ride::create([
            'ride_code' => 'ETR-INST-9945',
            'user_id' => $this->user->id,
            'driver_id' => $this->driver->id,
            'service_type' => 'commercial_taxi',
            'status' => 'completed',
            'is_scheduled' => false,
            'pickup_address' => 'MP Nagar Zone-1, Bhopal',
            'dropoff_address' => 'Arera Colony (10 No.), Bhopal',
            'fare_amount' => 120.0,
        ]);

        $payload = [
            'tipAmount' => 50.0,
            'paymentMethod' => 'wallet',
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson("/api/v1/rides/{$ride->ride_code}/tip", $payload);

        $response->assertStatus(400)
            ->assertJsonPath('success', false)
            ->assertJsonPath('error', 'INSUFFICIENT_BALANCE');
    }

    public function test_api_rides_available_fleet_returns_city_and_services(): void
    {
        $payload = [
            'pickupLat' => 23.2599,
            'pickupLng' => 77.4126,
            'dropLat' => 23.2332,
            'dropLng' => 77.4343,
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/rides/available-fleet', $payload);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('data.city', 'Bhopal')
            ->assertJsonFragment(['bike_taxi'])
            ->assertJsonFragment(['auto_rickshaw'])
            ->assertJsonFragment(['cab_comfort'])
            ->assertJsonFragment(['commercial_taxi']);

        $this->assertEquals(1.0, (float) $response->json('data.surgeMultiplier'));
    }
}

