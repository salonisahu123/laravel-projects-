<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\Driver;
use App\Models\InsuranceClaim;
use App\Models\Parcel;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserMobileSafetyInsuranceTest extends TestCase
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
            'name' => 'Kavita Sharma',
            'email' => 'kavita.sharma@example.com',
            'phone' => '+91 98765 12345',
            'city' => 'Bhopal',
            'wallet_balance' => 500.00,
            'role' => 'user',
            'status' => 'active',
            'password' => Hash::make('secret123'),
        ]);

        $this->userToken = $this->user->createUserToken();

        auth('user-api')->forgetUser();
        auth('driver-api')->forgetUser();
    }

    public function test_unauthenticated_requests_are_blocked_on_module_8(): void
    {
        $endpoints = [
            ['method' => 'post', 'url' => '/api/v1/safety/share-trip', 'payload' => []],
            ['method' => 'post', 'url' => '/api/v1/insurance/claims', 'payload' => []],
            ['method' => 'get', 'url' => '/api/v1/insurance/claims/CLM-9999', 'payload' => []],
        ];

        foreach ($endpoints as $ep) {
            $response = $ep['method'] === 'post'
                ? $this->postJson($ep['url'], $ep['payload'])
                : $this->getJson($ep['url']);

            $response->assertStatus(401);
        }
    }

    public function test_driver_token_cannot_access_module_8_endpoints(): void
    {
        $driver = Driver::create([
            'name' => 'Kailash Meena',
            'phone' => '+919826334455',
            'email' => 'kailash.meena@etiop.in',
            'city' => 'Bhopal',
            'vehicle_type' => 'Bike',
            'vehicle_number' => 'MP 04 CJ 7711',
            'vehicle_model' => 'TVS Apache',
            'license_number' => 'DL-7711',
            'verification_status' => 'verified',
            'status' => 'active',
            'is_online' => true,
        ]);

        $driverToken = auth('driver-api')->login($driver);
        auth('driver-api')->forgetUser();
        auth('user-api')->forgetUser();

        $response = $this->withHeader('Authorization', "Bearer {$driverToken}")
            ->postJson('/api/v1/insurance/claims', [
                'orderId' => 'PKG-12345',
                'claimType' => 'Damage',
                'claimedAmount' => 1000,
                'incidentDescription' => 'Test',
            ]);

        $response->assertStatus(401);

        auth()->shouldUse('user-api');
        auth('driver-api')->forgetUser();
        auth('user-api')->forgetUser();
    }

    public function test_api_48_share_trip_success(): void
    {
        $ride = Ride::create([
            'user_id' => $this->user->id,
            'ride_code' => 'RD-20261116-8899',
            'pickup_address' => 'DB City Mall, Bhopal',
            'dropoff_address' => 'Bhopal Junction Railway Station',
            'pickup_lat' => 23.2332,
            'pickup_lng' => 77.4344,
            'drop_lat' => 23.2680,
            'drop_lng' => 77.4120,
            'fare_amount' => 120.00,
            'distance_km' => 6.5,
            'duration_min' => 18,
            'status' => 'In Progress',
            'payment_status' => 'pending',
            'payment_method' => 'cash',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/safety/share-trip', [
                'bookingId' => $ride->ride_code,
                'contactPhones' => [
                    '+91 98260 11223',
                    '+91 98260 44556',
                ],
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('message', 'Live telemetry tracking SMS sent to trusted contacts');

        $this->assertDatabaseHas('app_notifications', [
            'type' => 'safety',
            'title' => "TRIP SHARED: {$ride->ride_code}",
        ]);
    }

    public function test_api_48_share_trip_validation_error(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/safety/share-trip', []);

        $response->assertStatus(400)
            ->assertJsonPath('success', false)
            ->assertJsonPath('statusCode', 400)
            ->assertJsonPath('error', 'VALIDATION_FAILED');
    }

    public function test_api_49_file_claim_creates_insurance_claim(): void
    {
        $parcel = Parcel::create([
            'consignment_code' => 'PKG-20261116-4433',
            'user_id' => $this->user->id,
            'pickup_address' => 'MP Nagar Zone 1, Bhopal',
            'dropoff_address' => 'Arera Colony, Bhopal',
            'pickup_lat' => 23.2312,
            'pickup_lng' => 77.4323,
            'delivery_lat' => 23.2100,
            'delivery_lng' => 77.4200,
            'distance_km' => 4.2,
            'sender_name' => 'Kavita Sharma',
            'sender_phone' => '+91 98765 12345',
            'receiver_name' => 'Rahul Verma',
            'receiver_phone' => '+91 98765 54321',
            'package_type' => 'Electronics',
            'weight_kg' => 1.5,
            'status' => 'Delivered',
            'price_quote' => 150.00,
            'pickup_otp' => '4455',
            'delivery_otp' => '6677',
        ]);

        $payload = [
            'orderId' => $parcel->consignment_code,
            'claimType' => 'Damage',
            'claimedAmount' => 2500.00,
            'incidentDescription' => 'The electronic equipment display was broken upon receipt.',
            'photoUrls' => [
                'https://cdn.etiop.in/claims/parcel_4433_1.jpg',
                'https://cdn.etiop.in/claims/parcel_4433_2.jpg',
            ],
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/insurance/claims', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 201)
            ->assertJsonPath('message', 'Transit protection claim filed successfully')
            ->assertJsonPath('data.status', 'Under Review')
            ->assertJsonPath('data.expectedReviewHours', 24);

        $this->assertEquals(5000.0, (float) $response->json('data.maxCoverageAmount'));

        $claimId = $response->json('data.claimId');
        $this->assertNotNull($claimId);
        $this->assertStringStartsWith('CLM-', $claimId);

        $this->assertDatabaseHas('insurance_claims', [
            'claim_code' => $claimId,
            'user_id' => $this->user->id,
            'order_id' => $parcel->consignment_code,
            'claimed_amount' => 2500.00,
            'status' => 'Under Review',
        ]);
    }

    public function test_api_49_file_claim_fails_when_amount_exceeds_max_coverage(): void
    {
        $payload = [
            'orderId' => 'PKG-99999',
            'claimType' => 'Lost in Transit',
            'claimedAmount' => 6500.00, // Exceeds ₹5,000 maximum
            'incidentDescription' => 'Full carton lost.',
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/insurance/claims', $payload);

        $response->assertStatus(400)
            ->assertJsonPath('success', false)
            ->assertJsonPath('statusCode', 400)
            ->assertJsonPath('error', 'VALIDATION_FAILED');
    }

    public function test_api_50_check_claim_status_returns_claim_details(): void
    {
        $claim = InsuranceClaim::create([
            'claim_code' => 'CLM-7842',
            'user_id' => $this->user->id,
            'order_id' => 'PKG-20261116-4433',
            'claim_type' => 'Damage',
            'claimed_amount' => 3500.00,
            'approved_amount' => 3500.00,
            'incident_description' => 'Damaged during delivery',
            'status' => 'Approved',
            'expected_review_hours' => 24,
            'max_coverage_amount' => 5000.00,
            'reimbursement_mode' => 'Wallet Credit',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson("/api/v1/insurance/claims/{$claim->claim_code}");

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('statusCode', 200)
            ->assertJsonPath('data.claimId', 'CLM-7842')
            ->assertJsonPath('data.orderId', 'PKG-20261116-4433')
            ->assertJsonPath('data.status', 'Approved')
            ->assertJsonPath('data.reimbursementMode', 'Wallet Credit');

        $this->assertEquals(3500.0, (float) $response->json('data.approvedAmount'));
    }

    public function test_api_50_check_non_existent_claim_returns_404(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/insurance/claims/CLM-0000');

        $response->assertStatus(404)
            ->assertJsonPath('success', false)
            ->assertJsonPath('statusCode', 404)
            ->assertJsonPath('error', 'CLAIM_NOT_FOUND');
    }

    public function test_api_50_user_cannot_view_another_users_claim(): void
    {
        $otherUser = User::create([
            'name' => 'Suresh Raina',
            'email' => 'suresh.raina@example.com',
            'phone' => '+91 98765 99999',
            'city' => 'Indore',
            'wallet_balance' => 100.00,
            'role' => 'user',
            'status' => 'active',
            'password' => Hash::make('secret123'),
        ]);

        $otherClaim = InsuranceClaim::create([
            'claim_code' => 'CLM-9911',
            'user_id' => $otherUser->id,
            'order_id' => 'PKG-9911',
            'claim_type' => 'Damage',
            'claimed_amount' => 1200.00,
            'incident_description' => 'Scratched surface during delivery',
            'status' => 'Under Review',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson("/api/v1/insurance/claims/{$otherClaim->claim_code}");

        $response->assertStatus(404)
            ->assertJsonPath('success', false)
            ->assertJsonPath('error', 'CLAIM_NOT_FOUND');
    }
}
