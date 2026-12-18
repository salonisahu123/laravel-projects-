<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Inquiry;
use App\Models\User;

class InquiryTest extends TestCase
{
    /**
     * Test inquiry submission saves location and product details.
     */
    public function test_inquiry_can_be_submitted_successfully(): void
    {
        $response = $this->post('/inquiry', [
            'name'         => 'Test Customer',
            'phone'        => '9876543210',
            'email'        => 'test@example.com',
            'location'     => 'Bhopal',
            'company_name' => 'Taupha Partner Corp',
            'category'     => 'Executive Diaries',
            'product_name' => 'Royale Starlight Black Shimmer Diary',
            'quantity'     => '100-250',
            'budget'       => '250-500',
            'message'      => 'Need customized company logo embossed.',
        ], ['Accept' => 'application/json']);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('inquiries', [
            'email'    => 'test@example.com',
            'location' => 'Bhopal',
        ]);

        // Cleanup
        Inquiry::where('email', 'test@example.com')->delete();
    }

    /**
     * Test admin dashboard is protected by auth.
     */
    public function test_admin_dashboard_requires_authentication(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/admin/login');
    }

    /**
     * Test authenticated admin can view dashboard.
     */
    public function test_authenticated_admin_can_view_dashboard(): void
    {
        $user = User::first() ?? User::factory()->create();

        $response = $this->actingAs($user)->get('/admin/dashboard');
        $response->assertStatus(200);
    }

    /**
     * Test export downloads an actual Excel (.xlsx) file.
     */
    public function test_admin_can_export_leads_as_excel_file(): void
    {
        $user = User::first() ?? User::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.inquiries.export'));
        $response->assertStatus(200);

        $response->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->assertStringContainsString('.xlsx', $response->headers->get('Content-Disposition'));
    }
}

