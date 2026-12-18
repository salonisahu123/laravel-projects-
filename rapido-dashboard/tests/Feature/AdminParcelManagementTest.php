<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\Parcel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminParcelManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Driver $driver;
    protected Parcel $parcel;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@etioprapido.com',
            'phone' => '+251 91 123 4567',
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make('admin123'),
        ]);

        $this->driver = Driver::create([
            'name' => 'Tewodros Kassahun',
            'email' => 'tewodros@etioprapido.com',
            'phone' => '+251 91 987 6543',
            'vehicle_type' => 'Bike',
            'vehicle_number' => 'ET-02-1234',
            'vehicle_model' => 'TVS Apache RTR',
            'license_number' => 'DL-ET-9876',
            'status' => 'active',
            'verification_status' => 'verified',
        ]);

        $this->parcel = Parcel::create([
            'consignment_code' => 'ETP-TEST-01',
            'sender_name' => 'Abebe Bikila',
            'sender_phone' => '+251 91 234 5678',
            'receiver_name' => 'Tigist Assefa',
            'receiver_phone' => '+251 91 888 1234',
            'package_category' => 'Documents & Books',
            'vehicle_type' => 'Bike',
            'weight_kg' => 1.5,
            'pickup_address' => 'Bole Medhanialem, Addis Ababa',
            'dropoff_address' => 'Piazza Post Office, Addis Ababa',
            'price_quote' => 65.00,
            'payment_mode' => 'Telebirr',
            'payment_status' => 'paid',
            'pickup_otp' => '4192',
            'delivery_otp' => '7821',
            'status' => 'in_transit',
            'driver_id' => $this->driver->id,
        ]);
    }

    public function test_guests_cannot_access_parcel_management(): void
    {
        $response = $this->get('/parcels');
        $response->assertRedirect('/login');

        $response = $this->get("/parcels/{$this->parcel->id}");
        $response->assertRedirect('/login');
    }

    public function test_admin_can_view_parcels_index_page(): void
    {
        $response = $this->actingAs($this->admin)->get('/parcels');

        $response->assertStatus(200);
        $response->assertSee('Parcel Deliveries');
        $response->assertSee('ETP-TEST-01');
        $response->assertSee('Abebe Bikila');
        $response->assertSee('Tigist Assefa');
        $response->assertSee('In Transit');
    }

    public function test_admin_can_search_and_filter_parcels(): void
    {
        $response = $this->actingAs($this->admin)->get('/parcels?search=Abebe');
        $response->assertStatus(200);
        $response->assertSee('ETP-TEST-01');

        $response = $this->actingAs($this->admin)->get('/parcels?status=delivered');
        $response->assertStatus(200);
        $response->assertDontSee('ETP-TEST-01');
    }

    public function test_admin_can_view_parcel_details(): void
    {
        $response = $this->actingAs($this->admin)->get("/parcels/{$this->parcel->id}");

        $response->assertStatus(200);
        $response->assertSee('Consignment #ETP-TEST-01');
        $response->assertSee('Dual-OTP Security');
        $response->assertSee('4192');
        $response->assertSee('7821');
        $response->assertSee('Tewodros Kassahun');
    }

    public function test_admin_can_update_parcel_status(): void
    {
        $response = $this->actingAs($this->admin)->patch("/parcels/{$this->parcel->id}/status", [
            'status' => 'delivered',
            'driver_id' => $this->driver->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('parcels', [
            'id' => $this->parcel->id,
            'status' => 'delivered',
            'payment_status' => 'paid',
        ]);
    }

    public function test_admin_can_view_create_parcel_page(): void
    {
        $response = $this->actingAs($this->admin)->get('/parcels/create');

        $response->assertStatus(200);
        $response->assertSee('Dispatch / Book Parcel Consignment');
    }

    public function test_admin_can_store_new_parcel_consignment(): void
    {
        $payload = [
            'sender_name' => 'Kenenisa Bekele',
            'sender_phone' => '+251 91 111 2222',
            'receiver_name' => 'Meseret Defar',
            'receiver_phone' => '+251 91 333 4444',
            'package_category' => 'Documents & Books',
            'vehicle_type' => 'Bike',
            'weight_kg' => 2.0,
            'pickup_address' => 'Bole Medhanialem, Addis Ababa',
            'dropoff_address' => 'Piazza Post Office, Addis Ababa',
            'price_quote' => 75.0,
            'payment_mode' => 'Telebirr',
            'payment_status' => 'paid',
            'status' => 'order_created',
        ];

        $response = $this->actingAs($this->admin)->post('/parcels', $payload);

        $response->assertRedirect('/parcels');
        $this->assertDatabaseHas('parcels', [
            'sender_name' => 'Kenenisa Bekele',
            'receiver_name' => 'Meseret Defar',
            'price_quote' => 75.0,
        ]);
    }

    public function test_admin_can_delete_parcel_consignment(): void
    {
        $response = $this->actingAs($this->admin)->delete("/parcels/{$this->parcel->id}");

        $response->assertRedirect('/parcels');
        $this->assertDatabaseMissing('parcels', [
            'id' => $this->parcel->id,
        ]);
    }

    public function test_admin_can_export_parcels_csv(): void
    {
        $response = $this->actingAs($this->admin)->get('/parcels/export/csv');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    public function test_dashboard_displays_parcel_deliveries_metric_and_recent_table(): void
    {
        $response = $this->actingAs($this->admin)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Parcel Deliveries');
        $response->assertSee('Recent Parcel Consignments');
        $response->assertSee('ETP-TEST-01');
    }
}
