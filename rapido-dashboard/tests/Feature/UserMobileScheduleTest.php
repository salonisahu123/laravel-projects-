<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserMobileScheduleTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected string $userToken;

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
    }

    public function test_unauthenticated_requests_are_blocked_on_module_4_schedule_endpoints(): void
    {
        $endpoints = [
            ['method' => 'post', 'url' => '/api/v1/rides/schedule-reservation'],
            ['method' => 'get', 'url' => '/api/v1/rides/scheduled-list'],
            ['method' => 'patch', 'url' => '/api/v1/rides/ETR-SCHED-01/reschedule'],
            ['method' => 'post', 'url' => '/api/v1/rides/ETR-SCHED-01/cancel'],
        ];

        foreach ($endpoints as $ep) {
            $method = $ep['method'];
            $response = $this->json($method, $ep['url']);
            $response->assertStatus(401);
        }
    }

    public function test_api_24_create_advance_scheduled_booking(): void
    {
        $payload = [
            'serviceType' => 'commercial_taxi',
            'serviceTitle' => 'Commercial Taxi (Yellow Plate)',
            'pickupAddress' => 'Arera Colony (E-7), Bhopal',
            'dropoffAddress' => 'Bhopal Junction Railway Station, Platform 1',
            'pickupLat' => 23.2156,
            'pickupLng' => 77.4412,
            'dropLat' => 23.2682,
            'dropLng' => 77.4124,
            'scheduledDateTime' => '2026-11-15T08:30:00Z',
            'scheduledDateLabel' => 'Tomorrow',
            'scheduledTimeSlot' => '08:30 AM',
            'advanceGuarantee' => true,
            'paymentMode' => 'Cash',
            'totalFare' => 318.10,
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/rides/schedule-reservation', $payload);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'statusCode' => 201,
            'data' => [
                'status' => 'Scheduled',
                'advanceGuarantee' => true,
                'driverDispatchMinutesBefore' => 30,
            ],
        ]);

        $bookingId = $response->json('data.bookingId');
        $this->assertNotEmpty($bookingId);
        $this->assertStringStartsWith('ETR-SCHED-', $bookingId);

        $this->assertDatabaseHas('rides', [
            'ride_code' => $bookingId,
            'user_id' => $this->user->id,
            'status' => 'Scheduled',
            'is_scheduled' => true,
            'scheduled_date_label' => 'Tomorrow',
            'scheduled_time_slot' => '08:30 AM',
        ]);
    }

    public function test_api_25_get_scheduled_reservations_queue_list(): void
    {
        // Seed a scheduled ride
        $ride = Ride::create([
            'ride_code' => 'ETR-SCHED-01',
            'user_id' => $this->user->id,
            'service_type' => 'commercial_taxi',
            'service_title' => 'Commercial Taxi (Yellow Plate)',
            'pickup_address' => 'Arera Colony (E-7), Bhopal',
            'pickup_lat' => 23.2156,
            'pickup_lng' => 77.4412,
            'dropoff_address' => 'Bhopal Junction Railway Station, Platform 1',
            'dropoff_lat' => 23.2682,
            'dropoff_lng' => 77.4124,
            'distance_km' => 7.8,
            'duration_mins' => 22,
            'fare_amount' => 318.10,
            'start_otp' => '7194',
            'status' => 'Scheduled',
            'is_scheduled' => true,
            'scheduled_at' => now()->addDay(),
            'scheduled_date_label' => 'Tomorrow',
            'scheduled_time_slot' => '08:30 AM',
            'advance_guarantee' => true,
            'driver_dispatch_minutes_before' => 30,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->getJson('/api/v1/rides/scheduled-list');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'statusCode' => 200,
            'data' => [
                [
                    'bookingId' => 'ETR-SCHED-01',
                    'serviceType' => 'commercial_taxi',
                    'serviceTitle' => 'Commercial Taxi (Yellow Plate)',
                    'pickupAddress' => 'Arera Colony (E-7), Bhopal',
                    'dropoffAddress' => 'Bhopal Junction Railway Station, Platform 1',
                    'scheduledDateLabel' => 'Tomorrow',
                    'scheduledTimeSlot' => '08:30 AM',
                    'startOtp' => '7194',
                    'totalFare' => 318.10,
                    'status' => 'Scheduled',
                    'advanceGuarantee' => true,
                ],
            ],
        ]);
    }

    public function test_api_26_reschedule_pickup_date_and_time(): void
    {
        $ride = Ride::create([
            'ride_code' => 'ETR-SCHED-01',
            'user_id' => $this->user->id,
            'service_type' => 'commercial_taxi',
            'pickup_address' => 'Arera Colony (E-7), Bhopal',
            'dropoff_address' => 'Bhopal Junction',
            'fare_amount' => 318.10,
            'status' => 'Scheduled',
            'is_scheduled' => true,
            'scheduled_at' => now()->addDay(),
            'scheduled_date_label' => 'Tomorrow',
            'scheduled_time_slot' => '08:30 AM',
        ]);

        $payload = [
            'newScheduledDateTime' => '2026-11-16T09:30:00Z',
            'newScheduledDateLabel' => 'Day After',
            'newScheduledTimeSlot' => '09:30 AM',
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->patchJson('/api/v1/rides/ETR-SCHED-01/reschedule', $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'statusCode' => 200,
            'data' => [
                'bookingId' => 'ETR-SCHED-01',
                'status' => 'Scheduled',
                'scheduledTimeSlot' => '09:30 AM',
            ],
            'message' => 'Trip successfully rescheduled to 09:30 AM',
        ]);

        $this->assertDatabaseHas('rides', [
            'id' => $ride->id,
            'scheduled_date_label' => 'Day After',
            'scheduled_time_slot' => '09:30 AM',
        ]);
    }

    public function test_api_27_cancel_scheduled_reservation(): void
    {
        $ride = Ride::create([
            'ride_code' => 'ETR-SCHED-01',
            'user_id' => $this->user->id,
            'service_type' => 'commercial_taxi',
            'pickup_address' => 'Arera Colony (E-7), Bhopal',
            'dropoff_address' => 'Bhopal Junction',
            'fare_amount' => 318.10,
            'status' => 'Scheduled',
            'is_scheduled' => true,
            'scheduled_at' => now()->addDay(),
            'scheduled_date_label' => 'Tomorrow',
            'scheduled_time_slot' => '08:30 AM',
        ]);

        $payload = [
            'reason' => 'Change of plans',
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->userToken}")
            ->postJson('/api/v1/rides/ETR-SCHED-01/cancel', $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'statusCode' => 200,
            'message' => 'Scheduled booking cancelled without penalty',
        ]);

        $this->assertDatabaseHas('rides', [
            'id' => $ride->id,
            'status' => 'Cancelled',
            'cancellation_reason' => 'Change of plans',
        ]);
    }
}
