<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@etioprapido.com',
            'phone' => '+251 91 123 4567',
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make('admin123'),
        ]);
    }

    public function test_login_page_is_accessible(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Rapido');
    }

    public function test_admin_can_login_successfully(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@etioprapido.com',
            'password' => 'admin123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_inactive_user_cannot_login(): void
    {
        $inactiveUser = User::create([
            'name' => 'Inactive User',
            'email' => 'inactive@example.com',
            'role' => 'user',
            'status' => 'inactive',
            'password' => Hash::make('password'),
        ]);

        $response = $this->post('/login', [
            'email' => 'inactive@example.com',
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_admin_can_view_dashboard(): void
    {
        $response = $this->actingAs($this->admin)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Overview Dashboard');
    }

    public function test_admin_can_create_user(): void
    {
        $response = $this->actingAs($this->admin)->post('/users', [
            'name' => 'Test Rider',
            'email' => 'rider@example.com',
            'phone' => '+251 91 999 8888',
            'role' => 'user',
            'status' => 'active',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect('/users');
        $this->assertDatabaseHas('users', ['email' => 'rider@example.com']);
    }

    public function test_admin_can_toggle_user_status(): void
    {
        $user = User::create([
            'name' => 'Toggle User',
            'email' => 'toggle@example.com',
            'role' => 'user',
            'status' => 'active',
            'password' => Hash::make('password'),
        ]);

        $response = $this->actingAs($this->admin)->patch("/users/{$user->id}/status");
        $response->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $user->id, 'status' => 'inactive']);
    }

    public function test_admin_can_create_and_manage_driver(): void
    {
        // Create driver
        $response = $this->actingAs($this->admin)->post('/drivers', [
            'name' => 'Test Captain',
            'email' => 'captain@example.com',
            'phone' => '+251 92 888 7777',
            'vehicle_type' => 'Bike',
            'vehicle_model' => 'Boxer 150',
            'vehicle_number' => 'ET-AA-2-99887',
            'license_number' => 'DL-99887',
            'status' => 'active',
            'verification_status' => 'verified',
            'rating' => 4.95,
            'address' => 'Bole, Addis Ababa',
        ]);

        $response->assertRedirect('/drivers');
        $this->assertDatabaseHas('drivers', ['email' => 'captain@example.com']);

        $driver = Driver::where('email', 'captain@example.com')->first();

        // Update verification status
        $this->actingAs($this->admin)->patch("/drivers/{$driver->id}/verification", [
            'verification_status' => 'pending',
        ]);
        $this->assertDatabaseHas('drivers', ['id' => $driver->id, 'verification_status' => 'pending']);

        // Toggle status
        $this->actingAs($this->admin)->patch("/drivers/{$driver->id}/status");
        $this->assertDatabaseHas('drivers', ['id' => $driver->id, 'status' => 'inactive']);

        // Delete driver
        $this->actingAs($this->admin)->delete("/drivers/{$driver->id}");
        $this->assertDatabaseMissing('drivers', ['id' => $driver->id]);
    }

    public function test_admin_can_create_and_manage_ride(): void
    {
        $user = User::create([
            'name' => 'Booking Passenger',
            'email' => 'passenger@example.com',
            'role' => 'user',
            'status' => 'active',
            'password' => Hash::make('password'),
        ]);

        $driver = Driver::create([
            'name' => 'Booking Driver',
            'email' => 'driverbooking@example.com',
            'phone' => '+251 92 000 1111',
            'vehicle_type' => 'Bike',
            'vehicle_number' => 'ET-AA-2-11111',
            'license_number' => 'DL-11111',
            'status' => 'active',
            'verification_status' => 'verified',
        ]);

        // Create ride
        $response = $this->actingAs($this->admin)->post('/rides', [
            'user_id' => $user->id,
            'driver_id' => $driver->id,
            'pickup_address' => 'Bole Medhanialem',
            'dropoff_address' => 'Kazanchis Total',
            'vehicle_type' => 'Bike',
            'distance_km' => 5.2,
            'fare_amount' => 150.00,
            'status' => 'in_progress',
            'payment_method' => 'Telebirr',
            'payment_status' => 'pending',
        ]);

        $response->assertRedirect('/rides');
        $this->assertDatabaseHas('rides', ['pickup_address' => 'Bole Medhanialem']);

        $ride = Ride::where('pickup_address', 'Bole Medhanialem')->first();

        // Mark completed
        $this->actingAs($this->admin)->patch("/rides/{$ride->id}/status", [
            'status' => 'completed',
        ]);
        $this->assertDatabaseHas('rides', ['id' => $ride->id, 'status' => 'completed', 'payment_status' => 'paid']);
    }

    public function test_csv_exports_are_functional(): void
    {
        $userResponse = $this->actingAs($this->admin)->get('/users/export/csv');
        $userResponse->assertStatus(200);
        $userResponse->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $driverResponse = $this->actingAs($this->admin)->get('/drivers/export/csv');
        $driverResponse->assertStatus(200);
        $driverResponse->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $rideResponse = $this->actingAs($this->admin)->get('/rides/export/csv');
        $rideResponse->assertStatus(200);
        $rideResponse->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $excelReportResponse = $this->actingAs($this->admin)->get('/reports/work-report/excel');
        $excelReportResponse->assertStatus(200);
        $excelReportResponse->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $csvReportResponse = $this->actingAs($this->admin)->get('/reports/work-report/csv');
        $csvReportResponse->assertStatus(200);
        $csvReportResponse->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    public function test_admin_can_change_password(): void
    {
        $response = $this->actingAs($this->admin)->put('/change-password', [
            'current_password' => 'admin123',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertTrue(Hash::check('newpassword123', $this->admin->fresh()->password));
    }

    public function test_all_application_views_and_routes_render_without_error(): void
    {
        $rider = User::create([
            'name' => 'View Test Rider',
            'email' => 'viewrider@example.com',
            'phone' => '+251 91 111 2233',
            'role' => 'user',
            'status' => 'active',
            'password' => Hash::make('password'),
        ]);

        $captain = Driver::create([
            'name' => 'View Test Captain',
            'email' => 'viewcaptain@example.com',
            'phone' => '+251 92 333 4455',
            'vehicle_type' => 'Bike',
            'vehicle_number' => 'ET-AA-2-12345',
            'license_number' => 'DL-12345',
            'status' => 'active',
            'verification_status' => 'verified',
        ]);

        $trip = Ride::create([
            'ride_code' => 'RAP-VIEW99',
            'user_id' => $rider->id,
            'driver_id' => $captain->id,
            'pickup_address' => 'Bole Medhanealem',
            'dropoff_address' => 'Kazanchis',
            'vehicle_type' => 'Bike',
            'distance_km' => 4.5,
            'fare_amount' => 120.00,
            'status' => 'completed',
            'payment_method' => 'Telebirr',
            'payment_status' => 'paid',
        ]);

        // 1. Guest Routes (before logging in)
        $this->get('/')->assertStatus(200);
        $this->get('/login')->assertStatus(200);

        // 2. Authenticated Routes (after logging in)
        $this->actingAs($this->admin)->get('/')->assertStatus(200);
        $this->actingAs($this->admin)->get('/dashboard')->assertStatus(200);
        $this->actingAs($this->admin)->get('/profile')->assertStatus(200);
        $this->actingAs($this->admin)->get('/change-password')->assertStatus(200);
        $this->actingAs($this->admin)->post('/logout')->assertRedirect('/');

        // 4. Users Module Views
        $this->actingAs($this->admin)->get('/users')->assertStatus(200);
        $this->actingAs($this->admin)->get('/users/create')->assertStatus(200);
        $this->actingAs($this->admin)->get("/users/{$rider->id}")->assertStatus(200);
        $this->actingAs($this->admin)->get("/users/{$rider->id}/edit")->assertStatus(200);

        // 5. Drivers Module Views
        $this->actingAs($this->admin)->get('/drivers')->assertStatus(200);
        $this->actingAs($this->admin)->get('/drivers/create')->assertStatus(200);
        $this->actingAs($this->admin)->get("/drivers/{$captain->id}")->assertStatus(200);
        $this->actingAs($this->admin)->get("/drivers/{$captain->id}/edit")->assertStatus(200);

        // 6. Rides Module Views
        $this->actingAs($this->admin)->get('/rides')->assertStatus(200);
        $this->actingAs($this->admin)->get('/rides/create')->assertStatus(200);
        $this->actingAs($this->admin)->get("/rides/{$trip->id}")->assertStatus(200);

        // 7. Full System Reports
        $this->actingAs($this->admin)->get('/reports/download/excel')->assertStatus(200);
        $this->actingAs($this->admin)->get('/reports/download/csv')->assertStatus(200);

        // 8. Notifications Center View
        $this->actingAs($this->admin)->get('/notifications')->assertStatus(200);
    }

    public function test_notifications_workflow_and_ajax_endpoints(): void
    {
        $notif = \App\Models\AppNotification::create([
            'type' => 'ride',
            'title' => 'Test Notification',
            'message' => 'Testing notifications workflow.',
            'is_read' => false,
        ]);

        // JSON list fetch
        $jsonResponse = $this->actingAs($this->admin)->getJson('/notifications');
        $jsonResponse->assertStatus(200);
        $jsonResponse->assertJsonStructure(['unread_count', 'notifications']);

        // Mark single as read
        $markResponse = $this->actingAs($this->admin)->patchJson("/notifications/{$notif->id}/read");
        $markResponse->assertStatus(200);
        $markResponse->assertJson(['success' => true]);
        $this->assertTrue($notif->fresh()->is_read);

        // Mark all as read
        $markAllResponse = $this->actingAs($this->admin)->postJson('/notifications/mark-all-read');
        $markAllResponse->assertStatus(200);
        $markAllResponse->assertJson(['success' => true, 'unread_count' => 0]);

        // Send Push Broadcast
        $broadcastResponse = $this->actingAs($this->admin)->postJson('/notifications/broadcast', [
            'audience' => 'all',
            'title' => 'Test Fleet Alert',
            'message' => 'Heavy rain in Bole area, proceed with caution.',
        ]);
        $broadcastResponse->assertStatus(200);
        $broadcastResponse->assertJson(['success' => true]);
        $this->assertDatabaseHas('app_notifications', [
            'type' => 'broadcast',
            'title' => '📢 Test Fleet Alert',
        ]);
    }
}
