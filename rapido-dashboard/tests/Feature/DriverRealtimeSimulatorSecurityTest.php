<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\Driver;
use App\Models\DriverWallet;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DriverRealtimeSimulatorSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected Driver $driver;
    protected string $devSimulatorKey = 'rapido-dev-sim-secret-2026';

    protected function setUp(): void
    {
        parent::setUp();

        $this->driver = Driver::create([
            'name' => 'Captain Tadesse Sim',
            'email' => 'tadesse.sim@etioprapido.com',
            'phone' => '+251911332211',
            'vehicle_type' => 'Bike',
            'vehicle_model' => 'Bajaj Boxer',
            'vehicle_number' => 'ET-AA-3322',
            'license_number' => 'DL-ET-3322',
            'status' => 'active',
            'verification_status' => 'verified',
            'rating' => 4.90,
        ]);
    }

    protected function driverToken(Driver $driver): string
    {
        return auth('driver-api')->login($driver);
    }

    public function test_unauthenticated_request_to_simulator_is_rejected(): void
    {
        $response = $this->postJson('/api/v1/driver/realtime/simulate', [
            'event' => 'ride.incoming',
        ]);

        $response->assertStatus(401);
        $this->assertEquals(0, AppNotification::count());
    }

    public function test_ordinary_authenticated_driver_without_dev_key_is_blocked_with_403(): void
    {
        $token = $this->driverToken($this->driver);

        $initialNotificationCount = AppNotification::count();

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/v1/driver/realtime/simulate', [
                'event' => 'ride.incoming',
            ]);

        $response->assertStatus(403);
        $response->assertJson([
            'success' => false,
        ]);
        $response->assertSee('Ordinary driver accounts cannot invoke event simulations');

        // Verify zero notification or event records were created
        $this->assertEquals($initialNotificationCount, AppNotification::count());
    }

    public function test_driver_with_invalid_dev_key_is_blocked_with_403(): void
    {
        $token = $this->driverToken($this->driver);
        $initialNotificationCount = AppNotification::count();

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}",
            'X-Dev-Simulator-Key' => 'incorrect-simulator-secret',
        ])->postJson('/api/v1/driver/realtime/simulate', [
            'event' => 'ride.incoming',
        ]);

        $response->assertStatus(403);
        $response->assertJson([
            'success' => false,
        ]);
        $this->assertEquals($initialNotificationCount, AppNotification::count());
    }

    public function test_production_environment_strictly_blocks_simulator_even_with_valid_key(): void
    {
        $token = $this->driverToken($this->driver);
        $initialNotificationCount = AppNotification::count();

        // Simulate Production Environment
        $this->app['env'] = 'production';

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}",
            'X-Dev-Simulator-Key' => $this->devSimulatorKey,
        ])->postJson('/api/v1/driver/realtime/simulate', [
            'event' => 'ride.incoming',
        ]);

        $response->assertStatus(403);
        $response->assertJson([
            'success' => false,
            'message' => 'Real-time event simulation is strictly disabled in production environments.',
        ]);

        // Assert strictly zero notification records created
        $this->assertEquals($initialNotificationCount, AppNotification::count());
    }

    public function test_staging_or_other_non_local_testing_environment_blocks_simulator(): void
    {
        $token = $this->driverToken($this->driver);
        $initialNotificationCount = AppNotification::count();

        // Simulate Staging Environment
        $this->app['env'] = 'staging';

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}",
            'X-Dev-Simulator-Key' => $this->devSimulatorKey,
        ])->postJson('/api/v1/driver/realtime/simulate', [
            'event' => 'ride.incoming',
        ]);

        $response->assertStatus(403);
        $response->assertJson([
            'success' => false,
        ]);
        $this->assertEquals($initialNotificationCount, AppNotification::count());
    }

    public function test_authorized_request_in_testing_environment_succeeds_for_ride_incoming(): void
    {
        $token = $this->driverToken($this->driver);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}",
            'X-Dev-Simulator-Key' => $this->devSimulatorKey,
        ])->postJson('/api/v1/driver/realtime/simulate', [
            'event' => 'ride.incoming',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'dispatchedEvent' => 'ride.incoming',
        ]);
        $response->assertJsonStructure([
            'payload' => [
                'event',
                'data' => [
                    'rideId',
                    'rideCode',
                    'customer',
                    'pickupAddress',
                    'dropoffAddress',
                    'estimatedFare',
                    'expiresInSeconds',
                ],
            ],
        ]);

        // Notification created for authorized simulation
        $this->assertGreaterThan(0, AppNotification::where('type', 'ride')->count());
    }

    public function test_authorized_request_succeeds_for_scheduled_departure_alert(): void
    {
        $token = $this->driverToken($this->driver);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}",
            'X-Dev-Simulator-Key' => $this->devSimulatorKey,
        ])->postJson('/api/v1/driver/realtime/simulate', [
            'event' => 'scheduled.departure_alert',
            'minutesUntilPickup' => 35,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'dispatchedEvent' => 'scheduled.departure_alert',
        ]);
    }

    public function test_authorized_request_succeeds_for_scheduled_rescheduled(): void
    {
        $token = $this->driverToken($this->driver);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}",
            'X-Dev-Simulator-Key' => $this->devSimulatorKey,
        ])->postJson('/api/v1/driver/realtime/simulate', [
            'event' => 'scheduled.rescheduled',
            'newPickupTime' => '2026-11-13T16:00:00Z',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'dispatchedEvent' => 'scheduled.rescheduled',
        ]);
    }

    public function test_existing_normal_driver_jwt_api_endpoints_remain_completely_functional(): void
    {
        $token = $this->driverToken($this->driver);

        // Driver Profile
        $profileResponse = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/driver/profile');
        $profileResponse->assertStatus(200);
        $profileResponse->assertJson(['success' => true]);

        // Driver Duty Summary
        $dutyResponse = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/driver/duty/summary');
        $dutyResponse->assertStatus(200);
        $dutyResponse->assertJson(['success' => true]);

        // Driver Wallet Balance
        DriverWallet::create([
            'driver_id' => $this->driver->id,
            'balance' => 1250.00,
            'currency' => 'ETB',
        ]);
        $walletResponse = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/driver/wallet/balance');
        $walletResponse->assertStatus(200);
        $walletResponse->assertJson(['success' => true]);
    }
}

