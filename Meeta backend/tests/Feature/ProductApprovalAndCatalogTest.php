<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProductApprovalAndCatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'vendor', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);
    }

    private function createFixture(): array
    {
        $admin = User::create([
            'first_name' => 'Admin', 'last_name' => 'Meeta',
            'email' => 'admin@meeta.in', 'password' => 'password', 'status' => 'active',
        ]);
        $admin->assignRole('admin');

        $vendorUser = User::create([
            'first_name' => 'Vendor', 'last_name' => 'Test',
            'email' => 'vendor@meeta.in', 'password' => 'password', 'status' => 'active',
        ]);
        $vendorUser->assignRole('vendor');

        $vendor = Vendor::create([
            'user_id' => $vendorUser->id, 'store_name' => 'Test Artisan Store',
            'store_slug' => 'test-artisan-store', 'business_name' => 'Artisan Craft Ltd',
            'status' => 'approved',
        ]);

        $category = Category::create([
            'name' => 'Pottery & Ceramics', 'slug' => 'pottery-ceramics', 'is_active' => true,
        ]);

        $brand = Brand::create([
            'name' => 'Heritage Crafts', 'slug' => 'heritage-crafts', 'status' => 'active',
        ]);

        return [$admin, $vendorUser, $vendor, $category, $brand];
    }

    public function test_customer_can_only_see_active_approved_products(): void
    {
        [$admin, $vendorUser, $vendor, $category, $brand] = $this->createFixture();

        // 1. Active Approved Product
        $activeProduct = Product::create([
            'vendor_id' => $vendor->id, 'category_id' => $category->id, 'brand_id' => $brand->id,
            'name' => 'Blue Pottery Jug', 'slug' => 'blue-pottery-jug', 'status' => 'active',
            'approved_at' => now(), 'approved_by' => $admin->id,
        ]);
        $var1 = ProductVariant::create([
            'product_id' => $activeProduct->id, 'sku' => 'BP-JUG-01', 'name' => 'Standard',
            'price' => 1200, 'is_active' => true,
        ]);
        Inventory::create(['product_variant_id' => $var1->id, 'quantity' => 10, 'minimum_stock' => 2]);
        ProductImage::create([
            'product_id' => $activeProduct->id, 'image_url' => '/images/catalog/test.webp',
            'is_primary' => true, 'sort_order' => 1,
        ]);

        // 2. Pending Product (not yet approved)
        $pendingProduct = Product::create([
            'vendor_id' => $vendor->id, 'category_id' => $category->id, 'brand_id' => $brand->id,
            'name' => 'Terracotta Pot', 'slug' => 'terracotta-pot', 'status' => 'pending',
        ]);
        $var2 = ProductVariant::create([
            'product_id' => $pendingProduct->id, 'sku' => 'TP-POT-01', 'name' => 'Standard',
            'price' => 800, 'is_active' => true,
        ]);
        Inventory::create(['product_variant_id' => $var2->id, 'quantity' => 10, 'minimum_stock' => 2]);
        ProductImage::create([
            'product_id' => $pendingProduct->id, 'image_url' => '/images/catalog/test2.webp',
            'is_primary' => true, 'sort_order' => 1,
        ]);

        // API Catalog check
        $res = $this->getJson('/api/customer/products');
        $res->assertOk();
        $slugs = collect($res->json('data.items'))->pluck('slug')->all();

        $this->assertContains('blue-pottery-jug', $slugs);
        $this->assertNotContains('terracotta-pot', $slugs);
    }

    public function test_admin_can_approve_pending_product(): void
    {
        [$admin, $vendorUser, $vendor, $category, $brand] = $this->createFixture();

        $product = Product::create([
            'vendor_id' => $vendor->id, 'category_id' => $category->id, 'brand_id' => $brand->id,
            'name' => 'Brass Pooja Thali', 'slug' => 'brass-pooja-thali', 'status' => 'pending',
        ]);
        $var = ProductVariant::create([
            'product_id' => $product->id, 'sku' => 'BPT-01', 'name' => 'Brass',
            'price' => 1500, 'is_active' => true,
        ]);
        Inventory::create(['product_variant_id' => $var->id, 'quantity' => 15, 'minimum_stock' => 3]);
        ProductImage::create([
            'product_id' => $product->id, 'image_url' => '/images/catalog/brass.webp',
            'is_primary' => true, 'sort_order' => 1,
        ]);

        Sanctum::actingAs($admin);

        // Check pending list
        $pendingRes = $this->getJson('/api/admin/products/pending');
        $pendingRes->assertOk();
        $this->assertTrue(collect($pendingRes->json('data'))->contains('slug', 'brass-pooja-thali'));

        // Approve it
        $approveRes = $this->postJson("/api/admin/products/{$product->id}/approve");
        $approveRes->assertOk();

        // Product should now be active
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'status' => 'active',
            'approved_by' => $admin->id,
        ]);
    }

    public function test_vendor_can_submit_product_for_approval(): void
    {
        [$admin, $vendorUser, $vendor, $category, $brand] = $this->createFixture();

        $product = Product::create([
            'vendor_id' => $vendor->id, 'category_id' => $category->id, 'brand_id' => $brand->id,
            'name' => 'Handmade Scarf', 'slug' => 'handmade-scarf', 'status' => 'draft',
        ]);
        $var = ProductVariant::create([
            'product_id' => $product->id, 'sku' => 'HS-01', 'name' => 'Red',
            'price' => 999, 'is_active' => true,
        ]);
        Inventory::create(['product_variant_id' => $var->id, 'quantity' => 20, 'minimum_stock' => 2]);
        ProductImage::create([
            'product_id' => $product->id, 'image_url' => '/images/catalog/scarf.webp',
            'is_primary' => true, 'sort_order' => 1,
        ]);

        Sanctum::actingAs($vendorUser);

        $submitRes = $this->postJson("/api/vendor/products/{$product->id}/submit");
        $submitRes->assertOk();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'status' => 'pending',
        ]);
    }
}
