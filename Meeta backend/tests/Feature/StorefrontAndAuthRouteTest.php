<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class StorefrontAndAuthRouteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'vendor', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);
    }

    public function test_storefront_pages_respond_with_200(): void
    {
        $this->get('/')->assertOk();
        $this->get('/home')->assertOk();
        $this->get('/categories')->assertOk();
        $this->get('/cart')->assertOk();
        $this->get('/checkout')->assertOk();
        $this->get('/wishlist')->assertOk();
        $this->get('/shop')->assertOk();
    }

    public function test_admin_and_vendor_views_respond_with_200(): void
    {
        $this->get('/admin/dashboard')->assertOk();
        $this->get('/admin/products/pending')->assertOk();
        $this->get('/admin/vendors')->assertOk();
        $this->get('/vendor/dashboard')->assertOk();
        $this->get('/vendor/products')->assertOk();
    }

    public function test_auth_api_login_flow(): void
    {
        $user = User::create([
            'first_name' => 'Customer',
            'last_name' => 'User',
            'email' => 'customer@test.com',
            'password' => 'secret123',
            'status' => 'active',
        ]);
        $user->assignRole('customer');

        // Wrong password fails
        $failRes = $this->postJson('/api/login', [
            'email' => 'customer@test.com',
            'password' => 'wrongpass',
        ]);
        $failRes->assertStatus(401);

        // Correct password succeeds and returns token
        $successRes = $this->postJson('/api/login', [
            'email' => 'customer@test.com',
            'password' => 'secret123',
        ]);
        $successRes->assertOk();
        $this->assertNotEmpty($successRes->json('token'));
        $this->assertEquals('customer', $successRes->json('user.role'));
    }
}
