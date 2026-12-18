<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DriverDocumentViewTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@etioprapido.com',
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make('admin123'),
        ]);
    }

    public function test_admin_can_view_uploaded_kyc_documents_inline_without_403(): void
    {
        Storage::fake('public');

        $aadharPath = UploadedFile::fake()->image('aadhar.jpg')->store('documents/kyc/aadhar', 'public');
        $licensePath = UploadedFile::fake()->image('license.jpg')->store('documents/kyc/license', 'public');
        $rcPath = UploadedFile::fake()->image('rc.jpg')->store('documents/kyc/rc', 'public');
        $selfiePath = UploadedFile::fake()->image('selfie.jpg')->store('documents/kyc/selfie', 'public');

        $driver = Driver::create([
            'name' => 'Test Captain',
            'email' => 'testdoc@etiop.in',
            'phone' => '+251911223344',
            'vehicle_type' => 'Bike',
            'vehicle_number' => 'ET-AA-4-33115',
            'license_number' => 'DL-ET-38596',
            'status' => 'active',
            'verification_status' => 'verified',
            'aadhar_card' => $aadharPath,
            'driving_license' => $licensePath,
            'vehicle_rc' => $rcPath,
            'driver_selfie' => $selfiePath,
        ]);

        // Unauthenticated requests should be redirected to login
        $this->get(route('drivers.document', [$driver, 'aadhar']))
            ->assertRedirect('/login');

        // Edit and Show pages should render the new route links and centered transparent lightbox modal
        $this->actingAs($this->admin)
            ->get(route('drivers.edit', $driver))
            ->assertStatus(200)
            ->assertSee(route('drivers.document', [$driver, 'aadhar']))
            ->assertSee(route('drivers.document', [$driver, 'selfie']))
            ->assertSee('kycDocPreviewModal')
            ->assertSee('js-doc-preview');

        $this->actingAs($this->admin)
            ->get(route('drivers.show', $driver))
            ->assertStatus(200)
            ->assertSee(route('drivers.document', [$driver, 'aadhar']))
            ->assertSee('kycDocPreviewModal')
            ->assertSee('js-doc-preview');

        // All 4 document types should return 200 inline
        foreach (['aadhar', 'license', 'rc', 'selfie'] as $type) {
            $res = $this->actingAs($this->admin)
                ->get(route('drivers.document', [$driver, $type]));
            $res->assertStatus(200);
        }

        // Storage fallback route should also serve files without 403
        $this->get('/storage/' . $aadharPath)
            ->assertStatus(200);

        // Missing or invalid type returns 404
        $this->actingAs($this->admin)
            ->get(route('drivers.document', [$driver, 'unknown']))
            ->assertStatus(404);
    }
}
