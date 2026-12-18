<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\DriverWallet;
use App\Models\Ride;
use App\Models\User;
use App\Services\TripStateMachine;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserTripMatchingAndFsmTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected string $userToken;
    protected Driver $driver;
    protected DriverWallet $driverWallet;

    protected function setUp(): void
    {
        parent::setUp();

        auth()->shouldUse('user-api');
        auth('user-api')->forgetUser();
        auth('driver-api')->forgetUser();

        $this->user = User::create([
            'name' => 'Rahul Sharma',
            'email' => 'rahul.sharma@example.com',
            'phone' => '+919876501234',
            'city' => 'Bhopal',
            'wallet_balance' => 1000.00,
            'role' => 'user',
            'status' => 'active',
            'password' => Hash::make('secret123'),
        ]);

        $this->userToken = $this->user->createUserToken();

        $this->driver = Driver::create([
            'name' => 'Akash Yadav',
            'phone' => '+919810482918',
            'email' => 'akash.yadav@etiop.in',
            'city' => 'Bhopal',
            'vehicle_type' => 'Auto',
            'vehicle_number' => 'MP 04 RA 8841',
            'vehicle_model' => 'Bajaj Compact 4S',
            'license_number' => 'MP-04-2021-998841',
            'verification_status' => 'verified',
            'status' => 'active',
            'is_online' => true,
            'current_lat' => 23.2201,
            'current_lng' => 77.4312,
            'current_bearing' => 182.5,
            'current_speed' => 28.4,
            'fcm_token' => 'driver_fcm_token_akash',
        ]);

        $this->driverWallet = DriverWallet::create([
            'driver_id' => $this->driver->id,
            'balance' => 500.00,
            'currency' => 'INR',
            'is_locked' => false,
        ]);
    }

    protected function userHeaders(): array
    {
        return [
            'Authorization' => 'Bearer ' . $this->userToken,
            'Accept' => 'application/json',
        ];
    }

    // =========================================================================
    // PART D: 1. FARE ESTIMATE & VEHICLE MATRIX
    // =========================================================================

    public function test_1_fare_estimate_and_vehicle_matrix(): void
    {
        $payload = [
            'pickup' => ['lat' => 23.2185, 'lng' => 77.4328],
            'dropoff' => ['lat' => 23.2325, 'lng' => 77.4352],
        ];

        $response = $this->withHeaders($this->userHeaders())->postJson('/api/v1/user/trips/estimate-fare', $payload);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonStructure([
                'distance_km',
                'duration_minutes',
                'surge_multiplier',
                'tiers' => [
                    '*' => [
                        'service_type',
                        'name',
                        'eta_minutes',
                        'fare',
                        'base_fare',
                        'surge_multiplier',
                    ],
                ],
            ]);

        $tiers = collect($response->json('tiers'));
        $this->assertContains('BIKE', $tiers->pluck('service_type')->all());
        $this->assertContains('AUTO', $tiers->pluck('service_type')->all());
        $this->assertContains('SEDAN', $tiers->pluck('service_type')->all());
        $this->assertContains('CARGO', $tiers->pluck('service_type')->all());
    }

    // =========================================================================
    // PART D: 2. CREATE BOOKING
    // =========================================================================

    public function test_2_create_booking(): void
    {
        $payload = [
            'service_type' => 'AUTO',
            'pickup' => [
                'lat' => 23.2185,
                'lng' => 77.4328,
                'address' => 'Arera Colony, E-Sector, Bhopal',
            ],
            'dropoff' => [
                'lat' => 23.2325,
                'lng' => 77.4352,
                'address' => 'MP Nagar Zone 1, Bhopal',
            ],
            'payment_method' => 'CASH',
        ];

        $response = $this->withHeaders($this->userHeaders())->postJson('/api/v1/user/trips/book', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'status' => 'SEARCHING_DRIVERS',
                'fsm_state' => TripStateMachine::STATE_PENDING_OFFER,
            ])
            ->assertJsonStructure([
                'trip_id',
                'start_otp',
                'fare',
            ]);

        $tripId = $response->json('trip_id');
        $ride = Ride::where('ride_code', $tripId)->first();
        $this->assertNotNull($ride);
        $this->assertSame(TripStateMachine::STATE_PENDING_OFFER, $ride->fsm_state);
        $this->assertSame('AUTO', $ride->service_type);
    }

    // =========================================================================
    // PART D: 3. LIVE TRACKING & START OTP
    // =========================================================================

    public function test_3_live_tracking_and_start_otp(): void
    {
        $ride = Ride::create([
            'ride_code' => 'ETR-TRIP-8841',
            'user_id' => $this->user->id,
            'driver_id' => $this->driver->id,
            'pickup_address' => 'Arera Colony, E-Sector, Bhopal',
            'pickup_lat' => 23.2185,
            'pickup_lng' => 77.4328,
            'dropoff_address' => 'MP Nagar Zone 1, Bhopal',
            'dropoff_lat' => 23.2325,
            'dropoff_lng' => 77.4352,
            'fare_amount' => 85.00,
            'vehicle_type' => 'Auto',
            'service_type' => 'AUTO',
            'status' => 'accepted',
            'fsm_state' => TripStateMachine::STATE_ACCEPTED,
            'start_otp' => '7194',
        ]);

        $response = $this->withHeaders($this->userHeaders())->getJson("/api/v1/user/trips/{$ride->ride_code}/live-tracking");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'trip_id' => 'ETR-TRIP-8841',
                'status' => TripStateMachine::STATE_ACCEPTED,
                'start_ride_otp' => '7194',
                'driver' => [
                    'name' => 'Akash Yadav',
                    'phone' => '+919810482918',
                    'coordinates' => [
                        'latitude' => 23.2201,
                        'longitude' => 77.4312,
                    ],
                    'bearing' => 182.5,
                    'vehicle' => [
                        'number' => 'MP 04 RA 8841',
                    ],
                ],
            ]);
    }

    // =========================================================================
    // PART D: 4. PASSENGER CANCEL RIDE
    // =========================================================================

    public function test_4_passenger_cancel_ride_before_two_minutes(): void
    {
        $ride = Ride::create([
            'ride_code' => 'ETR-TRIP-8842',
            'user_id' => $this->user->id,
            'driver_id' => $this->driver->id,
            'pickup_address' => 'Arera Colony, Bhopal',
            'dropoff_address' => 'MP Nagar, Bhopal',
            'fare_amount' => 85.00,
            'status' => 'accepted',
            'fsm_state' => TripStateMachine::STATE_ACCEPTED,
            'accepted_at' => now()->subMinute(), // 1 minute ago (< 2 mins)
        ]);

        $response = $this->withHeaders($this->userHeaders())->postJson("/api/v1/user/trips/{$ride->ride_code}/cancel", [
            'reason' => 'DRIVER_NOT_MOVING',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status' => 'CANCELLED_BY_USER',
                'fee_applied' => false,
            ]);

        $ride->refresh();
        $this->assertSame(TripStateMachine::STATE_CANCELLED_BY_USER, $ride->fsm_state);
        $this->assertEquals(0.00, (float) $ride->cancellation_fee_credited);
    }

    public function test_4b_passenger_cancel_ride_after_two_minutes_applies_fee(): void
    {
        $ride = Ride::create([
            'ride_code' => 'ETR-TRIP-8843',
            'user_id' => $this->user->id,
            'driver_id' => $this->driver->id,
            'pickup_address' => 'Arera Colony, Bhopal',
            'dropoff_address' => 'MP Nagar, Bhopal',
            'fare_amount' => 85.00,
            'status' => 'accepted',
            'fsm_state' => TripStateMachine::STATE_ACCEPTED,
            'accepted_at' => now()->subMinutes(3), // 3 minutes ago (> 2 mins)
        ]);

        $initialWallet = (float) $this->driverWallet->fresh()->balance;

        $response = $this->withHeaders($this->userHeaders())->postJson("/api/v1/user/trips/{$ride->ride_code}/cancel", [
            'reason' => 'CHANGED_MIND',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status' => 'CANCELLED_BY_USER',
                'cancellation_fee' => 25.00,
                'fee_applied' => true,
            ]);

        $ride->refresh();
        $this->assertEquals(25.00, (float) $ride->cancellation_fee_credited);
        $this->assertEquals($initialWallet + 25.00, (float) $this->driverWallet->fresh()->balance);
    }

    // =========================================================================
    // PART D: 5. RATE & TIP DRIVER
    // =========================================================================

    public function test_5_rate_and_tip_driver(): void
    {
        $ride = Ride::create([
            'ride_code' => 'ETR-TRIP-8844',
            'user_id' => $this->user->id,
            'driver_id' => $this->driver->id,
            'pickup_address' => 'Arera Colony, Bhopal',
            'dropoff_address' => 'MP Nagar, Bhopal',
            'fare_amount' => 85.00,
            'status' => 'completed',
            'fsm_state' => TripStateMachine::STATE_COMPLETED,
        ]);

        $initialWallet = (float) $this->driverWallet->fresh()->balance;

        $response = $this->withHeaders($this->userHeaders())->postJson("/api/v1/user/trips/{$ride->ride_code}/rate-and-tip", [
            'rating' => 5,
            'tip_amount' => 20.00,
            'review' => 'Smooth ride!',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'trip_id' => 'ETR-TRIP-8844',
                'rating' => 5,
                'tip_amount' => 20.00,
                'review' => 'Smooth ride!',
            ]);

        $ride->refresh();
        $this->assertSame(5, (int) $ride->rider_rating);
        $this->assertEquals(20.00, (float) $ride->tip_amount);
        $this->assertSame('Smooth ride!', $ride->rider_feedback);
        $this->assertEquals($initialWallet + 20.00, (float) $this->driverWallet->fresh()->balance);
    }

    // =========================================================================
    // PART E: 10-STATE TRIP FINITE STATE MACHINE (FSM) ENGINE TESTS
    // =========================================================================

    public function test_fsm_complete_lifecycle_happy_path(): void
    {
        $ride = Ride::create([
            'ride_code' => 'ETR-FSM-0001',
            'user_id' => $this->user->id,
            'pickup_address' => 'Arera Colony',
            'dropoff_address' => 'MP Nagar',
            'fare_amount' => 85.00,
            'status' => 'pending',
            'fsm_state' => TripStateMachine::STATE_PENDING_OFFER,
        ]);

        // State 1 -> State 2: ACCEPTED
        $this->assertTrue(TripStateMachine::canTransition($ride, TripStateMachine::STATE_ACCEPTED));
        TripStateMachine::transition($ride, TripStateMachine::STATE_ACCEPTED, ['driver_id' => $this->driver->id]);
        $this->assertSame(TripStateMachine::STATE_ACCEPTED, $ride->fsm_state);
        $this->assertNotNull($ride->accepted_at);

        // State 2 -> State 3: ARRIVED_PICKUP
        $this->assertTrue(TripStateMachine::canTransition($ride, TripStateMachine::STATE_ARRIVED_PICKUP));
        TripStateMachine::transition($ride, TripStateMachine::STATE_ARRIVED_PICKUP, [
            'latitude' => 23.2185,
            'longitude' => 77.4328,
        ]);
        $this->assertSame(TripStateMachine::STATE_ARRIVED_PICKUP, $ride->fsm_state);
        $this->assertNotNull($ride->arrived_at);

        // State 3 -> State 4: IN_PROGRESS (OTP Verified)
        $this->assertTrue(TripStateMachine::canTransition($ride, TripStateMachine::STATE_IN_PROGRESS));
        TripStateMachine::transition($ride, TripStateMachine::STATE_IN_PROGRESS);
        $this->assertSame(TripStateMachine::STATE_IN_PROGRESS, $ride->fsm_state);
        $this->assertNotNull($ride->started_at);

        // State 4 -> State 5: ARRIVED_DROPOFF
        $this->assertTrue(TripStateMachine::canTransition($ride, TripStateMachine::STATE_ARRIVED_DROPOFF));
        TripStateMachine::transition($ride, TripStateMachine::STATE_ARRIVED_DROPOFF);
        $this->assertSame(TripStateMachine::STATE_ARRIVED_DROPOFF, $ride->fsm_state);
        $this->assertNotNull($ride->arrived_dropoff_at);

        // State 5 -> State 6: PAYMENT_PENDING
        $this->assertTrue(TripStateMachine::canTransition($ride, TripStateMachine::STATE_PAYMENT_PENDING));
        TripStateMachine::transition($ride, TripStateMachine::STATE_PAYMENT_PENDING);
        $this->assertSame(TripStateMachine::STATE_PAYMENT_PENDING, $ride->fsm_state);

        // State 6 -> State 7: COMPLETED
        $this->assertTrue(TripStateMachine::canTransition($ride, TripStateMachine::STATE_COMPLETED));
        TripStateMachine::transition($ride, TripStateMachine::STATE_COMPLETED, ['cash_collected' => 85.00]);
        $this->assertSame(TripStateMachine::STATE_COMPLETED, $ride->fsm_state);
        $this->assertSame('paid', $ride->payment_status);
        $this->assertNotNull($ride->completed_at);
    }

    public function test_fsm_driver_cancelled_at_pickup(): void
    {
        $ride = Ride::create([
            'ride_code' => 'ETR-FSM-0002',
            'user_id' => $this->user->id,
            'driver_id' => $this->driver->id,
            'pickup_address' => 'Arera Colony',
            'dropoff_address' => 'MP Nagar',
            'status' => 'arrived',
            'fsm_state' => TripStateMachine::STATE_ARRIVED_PICKUP,
        ]);

        // State 3 -> State 9: CANCELLED_BY_DRIVER
        $this->assertTrue(TripStateMachine::canTransition($ride, TripStateMachine::STATE_CANCELLED_BY_DRIVER));
        TripStateMachine::transition($ride, TripStateMachine::STATE_CANCELLED_BY_DRIVER, ['reason' => 'RIDER_NO_SHOW_5_MINS']);

        $this->assertSame(TripStateMachine::STATE_CANCELLED_BY_DRIVER, $ride->fsm_state);
        $this->assertNotNull($ride->cancelled_at);
        $this->assertSame('RIDER_NO_SHOW_5_MINS', $ride->cancellation_reason);
    }

    public function test_fsm_expired_when_no_driver_accepts(): void
    {
        $ride = Ride::create([
            'ride_code' => 'ETR-FSM-0003',
            'user_id' => $this->user->id,
            'pickup_address' => 'Arera Colony',
            'dropoff_address' => 'MP Nagar',
            'status' => 'pending',
            'fsm_state' => TripStateMachine::STATE_PENDING_OFFER,
        ]);

        // State 1 -> State 10: EXPIRED
        $this->assertTrue(TripStateMachine::canTransition($ride, TripStateMachine::STATE_EXPIRED));
        TripStateMachine::transition($ride, TripStateMachine::STATE_EXPIRED);

        $this->assertSame(TripStateMachine::STATE_EXPIRED, $ride->fsm_state);
        $this->assertNotNull($ride->cancelled_at);
    }

    public function test_fsm_rejects_illegal_transition(): void
    {
        $this->expectException(DomainException::class);

        $ride = Ride::create([
            'ride_code' => 'ETR-FSM-0004',
            'user_id' => $this->user->id,
            'pickup_address' => 'Arera Colony',
            'dropoff_address' => 'MP Nagar',
            'status' => 'completed',
            'fsm_state' => TripStateMachine::STATE_COMPLETED,
        ]);

        // Terminal COMPLETED state cannot transition to ACCEPTED or any other state
        TripStateMachine::transition($ride, TripStateMachine::STATE_ACCEPTED);
    }
}
