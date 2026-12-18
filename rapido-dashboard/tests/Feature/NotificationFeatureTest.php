<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\Driver;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class NotificationFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@etioprapido.com',
            'phone' => '+251911234567',
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make('admin123'),
        ]);
    }

    public function test_guest_cannot_view_notification_details(): void
    {
        $notification = AppNotification::create([
            'type' => 'ride',
            'title' => 'TRIP RESCHEDULED: RAP-8GQ4TV',
            'message' => 'Pickup timing updated.',
            'link' => '/driver/scheduled',
            'is_read' => false,
        ]);

        $response = $this->get("/notifications/{$notification->id}");
        $response->assertRedirect('/login');
    }

    public function test_notification_details_json_returns_information_and_marks_as_read(): void
    {
        $notification = AppNotification::create([
            'type' => 'ride',
            'title' => 'TRIP RESCHEDULED: RAP-8GQ4TV',
            'message' => 'Pickup timing updated to 2026-11-13T16:00:00Z.',
            'link' => '/driver/scheduled',
            'is_read' => false,
        ]);

        $response = $this->actingAs($this->admin)->getJson("/notifications/{$notification->id}");

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'notification' => [
                'id' => $notification->id,
                'title' => 'TRIP RESCHEDULED: RAP-8GQ4TV',
                'message' => 'Pickup timing updated to 2026-11-13T16:00:00Z.',
                'is_read' => true,
                'action_label' => 'View Ride Bookings',
            ],
        ]);

        $this->assertDatabaseHas('app_notifications', [
            'id' => $notification->id,
            'is_read' => true,
        ]);
    }

    public function test_notification_details_page_renders_view(): void
    {
        $notification = AppNotification::create([
            'type' => 'ride',
            'title' => 'INCOMING RIDE: RAP-8GQ4TV',
            'message' => 'New ride from karond to mp nagar.',
            'link' => '/driver/trips/9',
            'is_read' => false,
        ]);

        $response = $this->actingAs($this->admin)->get("/notifications/{$notification->id}");

        $response->assertStatus(200);
        $response->assertSee('Notification Details');
        $response->assertSee('INCOMING RIDE: RAP-8GQ4TV');
        $response->assertSee('New ride from karond to mp nagar.');
    }

    public function test_mobile_deep_links_redirect_gracefully_without_404(): void
    {
        $resScheduled = $this->actingAs($this->admin)->get('/driver/scheduled');
        $resScheduled->assertRedirect('/rides');

        $resTrips = $this->actingAs($this->admin)->get('/driver/trips/9');
        $resTrips->assertRedirect('/rides');
    }

    public function test_cashout_notification_action_resolves_to_bank_accounts(): void
    {
        $notification = AppNotification::create([
            'type' => 'system',
            'title' => 'New Cashout Request: TRF-16B17259',
            'message' => 'Captain Concurrent API Driver requested instant cashout of 500.00 ETB.',
            'link' => 'http://127.0.0.1:8000/drivers/14',
            'is_read' => false,
        ]);

        $response = $this->actingAs($this->admin)->getJson("/notifications/{$notification->id}");

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'notification' => [
                'action_url' => route('admin.bank-accounts.index'),
                'action_label' => 'View Bank Accounts & Payouts',
            ],
        ]);
    }

    public function test_driver_notification_with_existing_driver_resolves_to_driver_profile(): void
    {
        $driver = Driver::create([
            'name' => 'Captain Rohit Verma',
            'email' => 'driver_rohit@etioprapido.com',
            'phone' => '+251924445566',
            'license_number' => 'DL-TEST-99',
            'vehicle_number' => 'ET-12345',
            'vehicle_type' => 'bike',
            'status' => 'active',
            'verification_status' => 'approved',
        ]);

        $notification = AppNotification::create([
            'type' => 'warning',
            'title' => 'ACCOUNT DELETION REQUEST: Captain Rohit Verma',
            'message' => 'Captain Rohit Verma has requested account deletion.',
            'link' => "http://localhost:8000/drivers/{$driver->id}",
            'is_read' => false,
        ]);

        $response = $this->actingAs($this->admin)->getJson("/notifications/{$notification->id}");

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'notification' => [
                'action_url' => route('drivers.show', $driver->id),
                'action_label' => "View Captain Profile #{$driver->id}",
            ],
        ]);
    }
}
