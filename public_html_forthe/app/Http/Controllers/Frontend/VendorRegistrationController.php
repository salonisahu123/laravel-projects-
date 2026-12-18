<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\HospitalityExperience;
use App\Models\HotelCategory;
use App\Models\LuxuryLevel;
use App\Models\ProjectSize;
use App\Models\ServiceGeography;
use App\Models\State;
use App\Models\UserVendorDetail;
use App\Models\VendorCategory;
use App\Models\VendorDocument;
use App\Models\VendorReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class VendorRegistrationController extends Controller
{
    /**
     * Show vendor registration form.
     */
    public function index()
    {
        $vendorCategories = VendorCategory::where('status', true)
            ->orderBy('name')
            ->get();

        $states = State::where('status', true)
            ->orderBy('name')
            ->get();

        $serviceGeographies = ServiceGeography::where('status', true)
            ->orderBy('name')
            ->get();

        $hospitalityExperiences = HospitalityExperience::where('status', true)
            ->orderBy('name')
            ->get();

        $hotelCategories = HotelCategory::where('status', true)
            ->orderBy('name')
            ->get();

        $projectSizes = ProjectSize::where('status', true)
            ->orderBy('name')
            ->get();

        $luxuryLevels = LuxuryLevel::where('status', true)
            ->orderBy('name')
            ->get();

        return view(
            'frontend.vendor-registration.index',
            compact(
                'vendorCategories',
                'states',
                'serviceGeographies',
                'hospitalityExperiences',
                'hotelCategories',
                'projectSizes',
                'luxuryLevels'
            )
        );
    }

    /**
     * Step 1 Validation: Check profile fields without saving to DB.
     */
    public function validateStepOne(Request $request)
    {
        $validated = $request->validate([
            'category_id' => [
                'required',
                'integer',
                'exists:vendor_categories,id',
            ],
            'company_name' => [
                'required',
                'string',
                'max:150',
            ],
            'email' => [
                'required',
                'email',
                'max:150',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'string',
                'min:6',
                'confirmed',
            ],
            'state_id' => [
                'required',
                'integer',
                'exists:states,id',
            ],
            'service_geography_id' => [
                'required',
                'integer',
                'exists:service_geographies,id',
            ],
            'hospitality_experience_id' => [
                'required',
                'integer',
                'exists:hospitality_experiences,id',
            ],
            'hotel_category_id' => [
                'required',
                'integer',
                'exists:hotel_categories,id',
            ],
            'project_size_id' => [
                'required',
                'integer',
                'exists:project_sizes,id',
            ],
            'luxury_level_id' => [
                'required',
                'integer',
                'exists:luxury_levels,id',
            ],
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Profile details are valid.',
        ]);
    }

    public function saveProfile(Request $request)
    {
        return $this->validateStepOne($request);
    }

    public function saveDocuments(Request $request)
    {
        $validated = $request->validate([
            'excel_form_file' => [
                'required',
                'file',
                'mimes:xlsx,xls,csv',
                'max:10240',
            ],
            'portfolio_pdf_file' => [
                'required',
                'file',
                'mimes:pdf',
                'max:10240',
            ],
            'website_url' => [
                'nullable',
                'url',
                'max:255',
            ],
            'linkedin_url' => [
                'nullable',
                'url',
                'max:255',
            ],
            'reference_one' => [
                'required',
                'string',
                'max:2000',
            ],
            'reference_two' => [
                'required',
                'string',
                'max:2000',
            ],
            'reference_three' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Document details are valid.',
        ]);
    }

    /**
     * Step 3: Complete submission of ALL 3 steps in a single transaction.
     */
    public function submitReview(Request $request)
    {
        $validated = $request->validate([
            // Step 1 Profile
            'category_id' => ['required', 'integer', 'exists:vendor_categories,id'],
            'company_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'state_id' => ['required', 'integer', 'exists:states,id'],
            'service_geography_id' => ['required', 'integer', 'exists:service_geographies,id'],
            'hospitality_experience_id' => ['required', 'integer', 'exists:hospitality_experiences,id'],
            'hotel_category_id' => ['required', 'integer', 'exists:hotel_categories,id'],
            'project_size_id' => ['required', 'integer', 'exists:project_sizes,id'],
            'luxury_level_id' => ['required', 'integer', 'exists:luxury_levels,id'],

            // Step 2 Documents & References
            'excel_form_file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
            'portfolio_pdf_file' => ['required', 'file', 'mimes:pdf', 'max:10240'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'reference_one' => ['required', 'string', 'max:2000'],
            'reference_two' => ['required', 'string', 'max:2000'],
            'reference_three' => ['required', 'string', 'max:2000'],

            // Step 3 Ethics Declaration
            'ethics_declaration' => ['required', 'accepted'],
        ], [
            'ethics_declaration.accepted' => 'Please accept the ethics declaration before submitting.',
        ]);

        try {
            $result = DB::transaction(function () use ($request, $validated) {
                /* 1. Create vendor user account */
                $user = User::create([
                    'name' => $validated['company_name'],
                    'email' => strtolower(trim($validated['email'])),
                    'password' => Hash::make($validated['password']),
                    'status' => false,
                ]);

                /* 2. Assign Vendor role */
                $vendorRole = Role::where('slug', 'vendor')
                    ->where('status', true)
                    ->first();

                if ($vendorRole) {
                    DB::table('user_roles')->insert([
                        'user_id' => $user->id,
                        'role_id' => $vendorRole->id,
                        'status' => false,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                /* 3. Create vendor profile details */
                $vendorDetail = UserVendorDetail::create([
                    'auth_id' => $user->id,
                    'category_id' => $validated['category_id'],
                    'company_name' => $validated['company_name'],
                    'state_id' => $validated['state_id'],
                    'service_geography_id' => $validated['service_geography_id'],
                    'hospitality_experience_id' => $validated['hospitality_experience_id'],
                    'hotel_category_id' => $validated['hotel_category_id'] ?? null,
                    'project_size_id' => $validated['project_size_id'] ?? null,
                    'luxury_level_id' => $validated['luxury_level_id'] ?? null,
                    'profile_completed' => true,
                    'status' => false,
                ]);

                /* 4. Upload files & create vendor documents */
                $folderPath = public_path('admin/uploads/vendors/' . $user->id . '/' . $vendorDetail->id . '/documents');

                if (!File::exists($folderPath)) {
                    File::makeDirectory($folderPath, 0755, true);
                }

                $excelFile = $request->file('excel_form_file');
                $excelFileName = time() . '_excel_' . uniqid() . '.' . $excelFile->getClientOriginalExtension();
                $excelFile->move($folderPath, $excelFileName);

                $portfolioFile = $request->file('portfolio_pdf_file');
                $portfolioFileName = time() . '_portfolio_' . uniqid() . '.' . $portfolioFile->getClientOriginalExtension();
                $portfolioFile->move($folderPath, $portfolioFileName);

                $relativeFolder = 'admin/uploads/vendors/' . $user->id . '/' . $vendorDetail->id . '/documents/';

                $vendorDocument = VendorDocument::create([
                    'auth_id' => $user->id,
                    'vendor_id' => $vendorDetail->id,
                    'excel_form_file' => $relativeFolder . $excelFileName,
                    'portfolio_pdf_file' => $relativeFolder . $portfolioFileName,
                    'website_url' => $validated['website_url'] ?? null,
                    'linkedin_url' => $validated['linkedin_url'] ?? null,
                    'reference_one' => $validated['reference_one'],
                    'reference_two' => $validated['reference_two'],
                    'reference_three' => $validated['reference_three'],
                    'documents_completed' => true,
                    'status' => false,
                ]);

                /* 5. Create vendor review */
                $vendorReview = VendorReview::create([
                    'auth_id' => $user->id,
                    'vendor_id' => $vendorDetail->id,
                    'vendor_document_id' => $vendorDocument->id,
                    'category_selected' => true,
                    'excel_form_attached' => true,
                    'portfolio_pdf_attached' => true,
                    'references_added' => true,
                    'ethics_declaration' => $request->boolean('ethics_declaration'),
                    'is_submitted' => true,
                    'submitted_at' => now(),
                    'review_status' => 'submitted',
                    'admin_remark' => null,
                ]);

                return [
                    'vendorDetail' => $vendorDetail,
                    'vendorReview' => $vendorReview,
                ];
            });

            return response()->json([
                'status' => true,
                'message' => 'Vendor onboarding submitted successfully.',
                'data' => [
                    'vendor_id' => $result['vendorDetail']->id,
                    'vendor_review_id' => $result['vendorReview']->id,
                    'review_status' => $result['vendorReview']->review_status,
                ],
            ]);
        } catch (\Throwable $exception) {
            report($exception);

            return response()->json([
                'status' => false,
                'message' => 'Vendor onboarding could not be submitted. Please try again.',
            ], 500);
        }
    }
}