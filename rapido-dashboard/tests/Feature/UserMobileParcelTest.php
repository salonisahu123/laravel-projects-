<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\Parcel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserMobileParcelTest extends TestCase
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
            'email' => 'pooja.verma@etiop.in',
            'phone' => '9876543210',
            'city' => 'Bhopal',
            'wallet_balance' => 500.00,
            'role' => 'user',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $this->userToken = $this->user->createUserToken();

        $this->driver = Driver::create([
            'name' => 'Amit Patidar',
            'phone' => '+919826112345',
            'email' => 'amit.patidar@etiop.in',
            'city' => 'Bhopal',
            'vehicle_type' => 'Bike',
            'vehicle_number' => 'MP 04 CJ 9811',
            'vehicle_model' => 'Hero Splendor',
            'license_number' => 'DL-9811',
            'verification_status' => 'verified',
            'status' => 'active',
            'is_online' => true,
            'rating' => 4.91,
            'current_lat' => 23.2240,
            'current_lng' => 77.4380,
        ]);

        auth('user-api')->forgetUser();
        auth('driver-api')->forgetUser();
    }

    public function test_unauthenticated_requests_are_blocked_on_module_5_endpoints(): void
    {
        $endpoints = [
            ['method' => 'post', 'url' => '/api/v1/parcels/route-matrix'],
            ['method' => 'get', 'url' => '/api/v1/parcels/config-matrix'],
            ['method' => 'post', 'url' => '/api/v1/parcels/book-order'],
            ['method' => 'post', 'url' => '/api/v1/parcels/ETP-9842/cancel'],
            ['method' => 'get', 'url' => '/api/v1/parcels/ETP-9842/track'],
            ['method' => 'post', 'url' => '/api/v1/parcels/ETP-9842/generate-share-link'],
            ['method' => 'get', 'url' => '/api/v1/parcels/ETP-9842/pod-slip'],
            ['method' => 'get', 'url' => '/api/v1/parcels/ETP-9842/invoice-pdf'],
            ['method' => 'post', 'url' => '/api/v1/parcels/ETP-9842/rate'],
        ];

        foreach ($endpoints as $ep) {
            $response = $this->json($ep['method'], $ep['url']);
            $response->assertStatus(401);
        }
    }

    public function test_driver_token_cannot_access_user_parcel_endpoints(): void
    {
        $driverToken = auth('driver-api')->login($this->driver);
        auth('driver-api')->forgetUser();
        auth('user-api')->forgetUser();

        $response = $this->withHeader('Authorization', "Bearer {$driverToken}")
            ->getJson('/api/v1/parcels/config-matrix');

        $response->assertStatus(401);

        auth()->shouldUse('user-api');
        auth('driver-api')->forgetUser();
        auth('user-api')->forgetUser();
    }

    public function test_api_28_route_matrix_computes_distance_duration_and_polyline(): void
    {
        $payload = [
            'pickupLat' => 23.2332,
            'pickupLng' => 77.4343,
            'dropLat' => 23.2156,
            'dropLng' => 77.4412,
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/parcels/route-matrix', $payload);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonStructure([
                'success',
                'statusCode',
                'data' => [
                    'distanceKm',
                    'durationMins',
                    'polylineEncoded',
                ],
                'metadata' => ['serverEpochMs'],
            ]);

        $data = $response->json('data');
        $this->assertGreaterThan(0, $data['distanceKm']);
        $this->assertGreaterThan(0, $data['durationMins']);
        $this->assertNotEmpty($data['polylineEncoded']);
    }

    public function test_api_28_route_matrix_fails_with_invalid_coordinates(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/parcels/route-matrix', [
                'pickupLat' => 999.0, // invalid latitude
                'pickupLng' => 77.4343,
                'dropLat' => 23.2156,
                'dropLng' => 77.4412,
            ]);

        $response->assertStatus(400)
            ->assertJsonPath('success', false)
            ->assertJsonPath('error', 'VALIDATION_FAILED');
    }

    public function test_api_29_config_matrix_returns_categories_and_vehicles(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/parcels/config-matrix');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonStructure([
                'success',
                'statusCode',
                'data' => [
                    'categories' => [
                        '*' => ['id', 'title'],
                    ],
                    'vehicles' => [
                        '*' => ['type', 'title', 'maxWeightKg', 'baseFare', 'perKmRate'],
                    ],
                ],
                'metadata' => ['serverEpochMs'],
            ]);

        $categories = $response->json('data.categories');
        $this->assertCount(4, $categories);
        $this->assertEquals('Documents & Books', $categories[0]['title']);

        $vehicles = $response->json('data.vehicles');
        $this->assertCount(2, $vehicles);
        $this->assertEquals('2_wheeler', $vehicles[0]['type']);
        $this->assertEquals(35.0, $vehicles[0]['baseFare']);
    }

    public function test_api_30_book_order_creates_parcel_with_dual_otp(): void
    {
        $payload = [
            'pickupAddress' => 'Flat 302, Sagar Landmark, MP Nagar, Bhopal',
            'dropoffAddress' => 'Plot 14, E-7 Arera Colony, Bhopal',
            'packageCategory' => 'Documents',
            'weight' => '1-5 kg',
            'vehicleType' => '2_wheeler',
            'senderName' => 'Pooja Verma',
            'senderPhone' => '9876543210',
            'receiverName' => 'Rahul Saxena',
            'receiverPhone' => '9123456789',
            'price' => 65.0,
            'packageNotes' => 'Please do not bend the envelope.',
            'insuranceOpted' => true,
            'paymentMode' => 'Cash',
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/parcels/book-order', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 201)
            ->assertJsonPath('data.status', 'Booking Confirmed')
            ->assertJsonStructure([
                'success',
                'statusCode',
                'data' => [
                    'bookingId',
                    'status',
                    'pickupOtp',
                    'deliveryOtp',
                    'price',
                    'createdAt',
                ],
                'metadata' => ['serverEpochMs'],
            ]);

        $this->assertEquals(65.0, (float) $response->json('data.price'));

        $bookingId = $response->json('data.bookingId');
        $this->assertStringStartsWith('ETP-', $bookingId);
        $this->assertNotEmpty($response->json('data.pickupOtp'));
        $this->assertNotEmpty($response->json('data.deliveryOtp'));

        // Verify database persistence
        $this->assertDatabaseHas('parcels', [
            'consignment_code' => $bookingId,
            'user_id' => $this->user->id,
            'receiver_name' => 'Rahul Saxena',
            'status' => 'Booking Confirmed',
        ]);
    }

    public function test_api_30_book_order_fails_without_required_fields(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/parcels/book-order', [
                'pickupAddress' => 'MP Nagar',
                // missing dropoffAddress, receiverName, receiverPhone
            ]);

        $response->assertStatus(400)
            ->assertJsonPath('success', false)
            ->assertJsonPath('error', 'VALIDATION_FAILED');
    }

    public function test_api_31_cancel_active_parcel_order(): void
    {
        $parcel = Parcel::create([
            'consignment_code' => 'ETP-9842',
            'user_id' => $this->user->id,
            'driver_id' => $this->driver->id,
            'sender_name' => 'Pooja Verma',
            'sender_phone' => '9876543210',
            'receiver_name' => 'Rahul Saxena',
            'receiver_phone' => '9123456789',
            'package_category' => 'Documents',
            'weight_kg' => 2.0,
            'pickup_address' => 'MP Nagar',
            'dropoff_address' => 'Arera Colony',
            'price_quote' => 65.0,
            'pickup_otp' => '5124',
            'delivery_otp' => '8391',
            'status' => 'Booking Confirmed',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson("/api/v1/parcels/{$parcel->consignment_code}/cancel", [
                'reason' => 'Receiver rescheduled delivery requirement',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('message', 'Parcel order cancelled successfully');

        $parcel->refresh();
        $this->assertEquals('Cancelled', $parcel->status);
        $this->assertEquals('Receiver rescheduled delivery requirement', $parcel->cancellation_reason);
    }

    public function test_api_31_cancel_delivered_parcel_fails(): void
    {
        $parcel = Parcel::create([
            'consignment_code' => 'ETP-8888',
            'user_id' => $this->user->id,
            'sender_name' => 'Pooja Verma',
            'sender_phone' => '9876543210',
            'receiver_name' => 'Rahul Saxena',
            'receiver_phone' => '9123456789',
            'pickup_address' => 'MP Nagar',
            'dropoff_address' => 'Arera Colony',
            'price_quote' => 65.0,
            'pickup_otp' => '1111',
            'delivery_otp' => '2222',
            'status' => 'delivered',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson("/api/v1/parcels/{$parcel->consignment_code}/cancel", [
                'reason' => 'Cancelled too late',
            ]);

        $response->assertStatus(400)
            ->assertJsonPath('success', false)
            ->assertJsonPath('error', 'INVALID_PARCEL_STATE');
    }

    public function test_api_32_track_parcel_returns_courier_telemetry(): void
    {
        $parcel = Parcel::create([
            'consignment_code' => 'ETP-9842',
            'user_id' => $this->user->id,
            'driver_id' => $this->driver->id,
            'sender_name' => 'Pooja Verma',
            'sender_phone' => '9876543210',
            'receiver_name' => 'Rahul Saxena',
            'receiver_phone' => '9123456789',
            'pickup_address' => 'Flat 302, Sagar Landmark, MP Nagar',
            'dropoff_address' => 'Plot 14, E-7 Arera Colony',
            'price_quote' => 65.0,
            'pickup_otp' => '5124',
            'delivery_otp' => '8391',
            'status' => 'In Transit',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson("/api/v1/parcels/{$parcel->consignment_code}/track");

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('data.bookingId', 'ETP-9842')
            ->assertJsonPath('data.status', 'In Transit')
            ->assertJsonPath('data.pickupOtp', '5124')
            ->assertJsonPath('data.deliveryOtp', '8391')
            ->assertJsonPath('data.courier.name', 'Amit Patidar')
            ->assertJsonPath('data.courier.vehiclePlate', 'MP 04 CJ 9811')
            ->assertJsonPath('data.etaMinutes', 8);
    }

    public function test_api_33_generate_shareable_public_web_tracking_url(): void
    {
        $parcel = Parcel::create([
            'consignment_code' => 'ETP-9842',
            'user_id' => $this->user->id,
            'sender_name' => 'Pooja Verma',
            'sender_phone' => '9876543210',
            'receiver_name' => 'Rahul Saxena',
            'receiver_phone' => '9123456789',
            'pickup_address' => 'MP Nagar',
            'dropoff_address' => 'Arera Colony',
            'price_quote' => 65.0,
            'pickup_otp' => '5124',
            'delivery_otp' => '8391',
            'status' => 'In Transit',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson("/api/v1/parcels/{$parcel->consignment_code}/generate-share-link");

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('data.shareUrl', 'https://track.etiop.com/p/ETP-9842');
    }

    public function test_api_34_pod_slip_returns_proof_of_delivery(): void
    {
        $parcel = Parcel::create([
            'consignment_code' => 'ETP-9842',
            'user_id' => $this->user->id,
            'sender_name' => 'Pooja Verma',
            'sender_phone' => '9876543210',
            'receiver_name' => 'Rahul Saxena',
            'receiver_phone' => '9123456789',
            'pickup_address' => 'MP Nagar',
            'dropoff_address' => 'Arera Colony',
            'price_quote' => 65.0,
            'pickup_otp' => '5124',
            'delivery_otp' => '8391',
            'status' => 'Delivered',
            'delivered_at' => now(),
            'pod_slip_url' => 'https://cdn.etiop.com/pod/ETP-9842.pdf',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson("/api/v1/parcels/{$parcel->consignment_code}/pod-slip");

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('data.bookingId', 'ETP-9842')
            ->assertJsonPath('data.receiverName', 'Rahul Saxena')
            ->assertJsonPath('data.verifiedWithDropOtp', true)
            ->assertJsonPath('data.podSlipUrl', 'https://cdn.etiop.com/pod/ETP-9842.pdf');
    }

    public function test_api_35_invoice_pdf_streams_binary_pdf(): void
    {
        $parcel = Parcel::create([
            'consignment_code' => 'ETP-9842',
            'user_id' => $this->user->id,
            'sender_name' => 'Pooja Verma',
            'sender_phone' => '9876543210',
            'receiver_name' => 'Rahul Saxena',
            'receiver_phone' => '9123456789',
            'pickup_address' => 'MP Nagar',
            'dropoff_address' => 'Arera Colony',
            'price_quote' => 65.0,
            'pickup_otp' => '5124',
            'delivery_otp' => '8391',
            'status' => 'Delivered',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->get("/api/v1/parcels/{$parcel->consignment_code}/invoice-pdf");

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString('filename="parcel-invoice-ETP-9842.pdf"', $response->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF-1.4', $response->getContent());
    }

    public function test_api_36_rate_courier_and_delivery_experience(): void
    {
        $parcel = Parcel::create([
            'consignment_code' => 'ETP-9842',
            'user_id' => $this->user->id,
            'sender_name' => 'Pooja Verma',
            'sender_phone' => '9876543210',
            'receiver_name' => 'Rahul Saxena',
            'receiver_phone' => '9123456789',
            'pickup_address' => 'MP Nagar',
            'dropoff_address' => 'Arera Colony',
            'price_quote' => 65.0,
            'pickup_otp' => '5124',
            'delivery_otp' => '8391',
            'status' => 'Delivered',
        ]);

        $payload = [
            'rating' => 5,
            'feedback' => 'Super fast delivery and careful handling',
            'courierId' => 'cr_102',
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson("/api/v1/parcels/{$parcel->consignment_code}/rate", $payload);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('message', 'Courier feedback submitted successfully');

        $parcel->refresh();
        $this->assertEquals(5, $parcel->courier_rating);
        $this->assertEquals('Super fast delivery and careful handling', $parcel->courier_feedback);
    }

    public function test_api_36_rate_courier_validates_rating_out_of_range(): void
    {
        $parcel = Parcel::create([
            'consignment_code' => 'ETP-9842',
            'user_id' => $this->user->id,
            'sender_name' => 'Pooja Verma',
            'sender_phone' => '9876543210',
            'receiver_name' => 'Rahul Saxena',
            'receiver_phone' => '9123456789',
            'pickup_address' => 'MP Nagar',
            'dropoff_address' => 'Arera Colony',
            'price_quote' => 65.0,
            'pickup_otp' => '5124',
            'delivery_otp' => '8391',
            'status' => 'Delivered',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson("/api/v1/parcels/{$parcel->consignment_code}/rate", [
                'rating' => 6, // invalid (max 5)
            ]);

        $response->assertStatus(400)
            ->assertJsonPath('success', false)
            ->assertJsonPath('error', 'VALIDATION_FAILED');
    }

    public function test_api_parcels_available_fleet_returns_vehicles(): void
    {
        $payload = [
            'pickupLat' => 23.2332,
            'pickupLng' => 77.4343,
            'dropLat' => 23.2156,
            'dropLng' => 77.4412,
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/parcels/available-fleet', $payload);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('data.city', 'Bhopal')
            ->assertJsonCount(3, 'data.vehicles')
            ->assertJsonPath('data.vehicles.0.id', 'Bike')
            ->assertJsonPath('data.vehicles.1.id', 'Scooter')
            ->assertJsonPath('data.vehicles.2.id', 'Auto');

        $this->assertEquals(40.0, (float) $response->json('data.vehicles.0.price'));
        $this->assertEquals(65.0, (float) $response->json('data.vehicles.1.price'));
        $this->assertEquals(120.0, (float) $response->json('data.vehicles.2.price'));
        $this->assertEquals('Bike', $response->json('data.vehicles.0.type'));
        $this->assertEquals(40.0, (float) $response->json('data.vehicles.0.baseFare'));
        $this->assertNotEmpty($response->json('data.vehicles.0.eta'));
        $this->assertNotEmpty($response->json('data.vehicles.0.description'));
    }

    public function test_api_28_route_matrix_returns_duration_minutes_and_accepts_dropoff_alias(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/parcels/route-matrix', [
                'pickupLat' => 23.2332,
                'pickupLng' => 77.4343,
                'dropoffLat' => 23.2156,
                'dropoffLng' => 77.4412,
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.distanceKm', 2.8)
            ->assertJsonPath('data.durationMins', 11)
            ->assertJsonPath('data.durationMinutes', 11);
    }

    public function test_api_29_config_matrix_includes_category_names_and_weight_details(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/parcels/config-matrix');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'data' => [
                    'categories' => [
                        '*' => ['id', 'title', 'name', 'maxWeightKg', 'weightLabel', 'supportedWeights'],
                    ],
                ],
            ]);
    }

    public function test_api_30_book_order_accepts_flutter_fleet_vehicle_and_aliases_returning_total_fare(): void
    {
        $payload = [
            'pickupAddress' => 'MP Nagar Zone-1, Bhopal',
            'dropAddress' => 'Arera Colony E-7, Bhopal',
            'pickupLat' => 23.2332,
            'pickupLng' => 77.4343,
            'dropLat' => 23.2156,
            'dropLng' => 77.4412,
            'senderName' => 'Pooja Verma',
            'senderPhone' => 9876543210,
            'receiverName' => 'Rahul Saxena',
            'receiverPhone' => 9123456789,
            'packageCategory' => 'doc',
            'weight' => '2 kg',
            'vehicleType' => 'Bike',
            'paymentMethod' => 'Cash',
            'totalFare' => 45.0,
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/parcels/book-order', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', 'Booking Confirmed')
            ->assertJsonPath('data.vehicleType', 'Bike')
            ->assertJsonPath('data.paymentMethod', 'Cash');

        $this->assertEquals(45.0, (float) $response->json('data.totalFare'));
        $this->assertStringStartsWith('ETP-', $response->json('data.bookingId'));
        $this->assertNotEmpty($response->json('data.pickupOtp'));
        $this->assertNotEmpty($response->json('data.deliveryOtp'));

        $this->assertDatabaseHas('parcels', [
            'consignment_code' => $response->json('data.bookingId'),
            'vehicle_type' => 'Bike',
            'payment_mode' => 'Cash',
        ]);
    }
}
