<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HospitalityExperience;
use App\Models\HotelCategory;
use App\Models\LuxuryLevel;
use App\Models\ProjectSize;
use App\Models\Role;
use App\Models\ServiceGeography;
use App\Models\State;
use App\Models\User;
use App\Models\UserVendorDetail;
use App\Models\VendorCategory;
use App\Models\VendorDocument;
use App\Models\VendorReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class VendorController extends Controller
{
    /**
     * Vendor listing.
     */
    public function index()
    {
        // Ensure all vendor accounts from users table have a linked UserVendorDetail record
        $vendorUsers = User::where(function ($q) {
            $q->where('registration_type', 'vendor')
              ->orWhere('user_slug', 'vendor')
              ->orWhereHas('roles', function ($rq) {
                  $rq->where('roles.slug', 'vendor');
              });
        })->get();

        foreach ($vendorUsers as $vUser) {
            UserVendorDetail::firstOrCreate(
                ['auth_id' => $vUser->id],
                [
                    'vendor_name' => $vUser->name ?? 'Vendor',
                    'email' => $vUser->email,
                    'status' => $vUser->status ? 1 : 0,
                ]
            );
        }

        $query = UserVendorDetail::with([
            'user',
            'category',
            'state',
            'serviceGeography',
            'hospitalityExperience',
            'hotelCategory',
            'projectSize',
            'luxuryLevel',
            'vendorDocument',
            'vendorReview',
        ]);

        $isVendor = $this->isVendorUser();

        if ($isVendor) {
            $query->where('auth_id', auth()->id());
        }

        $vendors = $query
            ->latest()
            ->get();

        return view(
            'admin.vendors.index',
            compact('vendors', 'isVendor')
        );
    }

    /**
     * Vendor create form.
     */
    public function create()
    {
        if ($this->isVendorUser()) {
            abort(403);
        } 
        return view(
            'admin.vendors.create',
            $this->formDropdownData()
        );
    }

    /**
     * Store vendor with login account.
     */
    public function store(Request $request)
    {
        if ($this->isVendorUser()) {
            abort(403);
        }

        $validated = $request->validate(
            $this->validationRules($request),
            $this->validationMessages()
        );

        DB::transaction(function () use ($request, $validated) {
            $vendorRole = Role::where('slug', 'vendor')
                ->where('status', true)
                ->firstOrFail();

            $user = User::create([
                'name' => $validated['company_name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'status' => false,
            ]);

            DB::table('user_roles')->updateOrInsert(
                [
                    'user_id' => $user->id,
                    'role_id' => $vendorRole->id,
                ],
                [
                    'status' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            if ($request->hasFile('profile_image')) {
                $file = $request->file('profile_image');
                $filename = time() . '_' . $file->getClientOriginalName();
                $destinationPath = public_path('admin/uploads/profiles/vendor');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }
                $file->move($destinationPath, $filename);
                $user->profile_image = 'admin/uploads/profiles/vendor/' . $filename;
                $user->save();
            }

            $vendor = UserVendorDetail::create([
                'auth_id' => $user->id,
                'category_id' => $validated['category_id'],
                'company_name' => $validated['company_name'],
                'contact_person' => $validated['contact_person'] ?? null,
                'country_code' => $validated['country_code'] ?? null,
                'mobile_number' => $validated['mobile_number'] ?? null,
                'state_id' => $validated['state_id'],
                'district_id' => $validated['district_id'] ?? null,
                'city' => $validated['city'] ?? null,
                'service_geography_id' =>
                    $validated['service_geography_id'],
                'hospitality_experience_id' =>
                    $validated['hospitality_experience_id'],
                'hotel_category_id' =>
                    $validated['hotel_category_id'] ?? null,
                'project_size_id' =>
                    $validated['project_size_id'] ?? null,
                'luxury_level_id' =>
                    $validated['luxury_level_id'] ?? null,
                'profile_completed' => true,
                'status' => false,
            ]);

            $document = $this->saveVendorDocument(
                $request,
                $vendor,
                null
            );

            if ($document) {
                VendorReview::updateOrCreate(
                    [
                        'vendor_id' => $vendor->id,
                    ],
                    [
                        'auth_id' => $user->id,
                        'vendor_document_id' => $document->id,
                        'category_selected' => true,
                        'excel_form_attached' =>
                            !empty($document->excel_form_file),
                        'portfolio_pdf_attached' =>
                            !empty($document->portfolio_pdf_file),
                        'references_added' =>
                            !empty($document->reference_one)
                            && !empty($document->reference_two)
                            && !empty($document->reference_three),
                        'ethics_declaration' =>
                            $request->boolean('ethics_declaration'),
                        'is_submitted' => true,
                        'submitted_at' => now(),
                        'review_status' => 'submitted',
                        'admin_remark' => null,
                    ]
                );
            }
        });

        return redirect()
            ->route('vendors.index')
            ->with('success', 'Vendor created successfully.');
    }

    /**
     * Vendor details.
     */
       public function show(UserVendorDetail $vendor)
    {
        $this->ensureVendorAccess($vendor);
    
        $vendor->load([
            'user',
            'category',
            'state',
            'serviceGeography',
            'hospitalityExperience',
            'hotelCategory',
            'projectSize',
            'luxuryLevel',
            'vendorDocument',
            'vendorReview',
        ]);
    
        return view('admin.vendors.show', compact('vendor'));
    }

    /**
     * Vendor edit form.
     */
     public function edit(UserVendorDetail $vendor)
    {
        $this->ensureVendorAccess($vendor);
    
        $vendor->load([
            'user',
            'vendorDocument',
            'vendorReview',
        ]);
    
        $districts = [];
        if ($vendor->state_id) {
            $districts = \App\Models\District::where('state_id', $vendor->state_id)->where('status', true)->orderBy('name')->get();
        }

        return view(
            'admin.vendors.edit',
            array_merge(
                $this->formDropdownData(),
                compact('vendor', 'districts')
            )
        );
    }

    /**
     * Update vendor.
     */
     public function update(
    Request $request,
    UserVendorDetail $vendor
) {
    $this->ensureVendorAccess($vendor);

    $vendor->load('vendorDocument');

    $validated = $request->validate(
        $this->validationRules(
            $request,
            $vendor
        ),
        $this->validationMessages()
    );

    DB::transaction(function () use (
        $request,
        $validated,
        $vendor
    ) {
            $user = User::findOrFail($vendor->auth_id);

            $userData = [
                'name' => $validated['company_name'],
                'email' => $validated['email'],
            ];

            if ($request->has('status')) {
                $userData['status'] = $request->boolean('status');
            }

            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make(
                    $validated['password']
                );
            }

            if ($request->hasFile('profile_image')) {
                $file = $request->file('profile_image');
                $filename = time() . '_' . $file->getClientOriginalName();
                $destinationPath = public_path('admin/uploads/profiles/vendor');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }
                $file->move($destinationPath, $filename);
                $userData['profile_image'] = 'admin/uploads/profiles/vendor/' . $filename;
            }

            $user->update($userData);

            $vendorData = [
                'category_id' => $validated['category_id'],
                'company_name' => $validated['company_name'],
                'contact_person' => $validated['contact_person'] ?? null,
                'country_code' => $validated['country_code'] ?? null,
                'mobile_number' => $validated['mobile_number'] ?? null,
                'state_id' => $validated['state_id'],
                'district_id' => $validated['district_id'] ?? null,
                'city' => $validated['city'] ?? null,
                'service_geography_id' =>
                    $validated['service_geography_id'],
                'hospitality_experience_id' =>
                    $validated['hospitality_experience_id'],
                'hotel_category_id' =>
                    $validated['hotel_category_id'] ?? null,
                'project_size_id' =>
                    $validated['project_size_id'] ?? null,
                'luxury_level_id' =>
                    $validated['luxury_level_id'] ?? null,
                'profile_completed' => true,
            ];

            if ($request->has('status')) {
                $vendorData['status'] = $request->boolean('status');
            }

            $vendor->update($vendorData);

            $document = $this->saveVendorDocument(
                $request,
                $vendor,
                $vendor->vendorDocument
            );

            if ($document) {
                $review = VendorReview::firstOrNew([
                    'vendor_id' => $vendor->id,
                ]);

                $review->auth_id = $vendor->auth_id;
                $review->vendor_document_id = $document->id;
                $review->category_selected = true;
                $review->excel_form_attached =
                    !empty($document->excel_form_file);
                $review->portfolio_pdf_attached =
                    !empty($document->portfolio_pdf_file);
                $review->references_added =
                    !empty($document->reference_one)
                    && !empty($document->reference_two)
                    && !empty($document->reference_three);

                if (!$review->exists) {
                    $review->ethics_declaration = false;
                    $review->is_submitted = false;
                    $review->review_status = 'draft';
                }

                $review->save();
            }
        });

        return redirect()
            ->route('vendors.index')
            ->with('success', 'Vendor updated successfully.');
    }

    /**
     * Update admin review.
    /**
     * Update vendor status (Approve or Reject).
     */
    public function updateStatus(Request $request, UserVendorDetail $vendor)
    {
        if ($this->isVendorUser()) {
            abort(403);
        }

        $validated = $request->validate([
            'review_status' => [
                'required',
                Rule::in([
                    'approved',
                    'rejected',
                    'submitted',
                    'under_review',
                ]),
            ],
        ]);

        $reviewStatus = $validated['review_status'];
        $isApproved = ($reviewStatus === 'approved');

        DB::transaction(function () use ($vendor, $reviewStatus, $isApproved) {
            $vendor->update([
                'status' => $isApproved,
            ]);

            if ($vendor->auth_id) {
                User::where('id', $vendor->auth_id)->update([
                    'status' => $isApproved,
                ]);

                DB::table('user_roles')
                    ->where('user_id', $vendor->auth_id)
                    ->update(['status' => $isApproved]);
            }

            VendorDocument::where('vendor_id', $vendor->id)->update([
                'status' => $isApproved,
            ]);

            VendorReview::updateOrCreate(
                ['vendor_id' => $vendor->id],
                [
                    'auth_id' => $vendor->auth_id,
                    'review_status' => $reviewStatus,
                    'is_submitted' => true,
                    'submitted_at' => now(),
                ]
            );
        });

        return back()->with(
            'success',
            $isApproved ? 'Vendor approved successfully.' : 'Vendor status updated successfully.'
        );
    }

    /**
     * Update admin review.
     */
    public function updateReview(
        Request $request,
        UserVendorDetail $vendor
    ) {
        if ($this->isVendorUser()) {
            abort(403);
        } 

        $validated = $request->validate([
            'review_status' => [
                'required',
                Rule::in([
                    'draft',
                    'submitted',
                    'under_review',
                    'approved',
                    'rejected',
                ]),
            ],
            'admin_remark' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $reviewStatus = $validated['review_status'];
        $isApproved = ($reviewStatus === 'approved');
        $isRejected = ($reviewStatus === 'rejected');

        DB::transaction(function () use ($vendor, $validated, $reviewStatus, $isApproved, $isRejected) {
            if ($isApproved || $isRejected) {
                $vendor->update([
                    'status' => $isApproved,
                ]);

                if ($vendor->auth_id) {
                    User::where('id', $vendor->auth_id)->update([
                        'status' => $isApproved,
                    ]);

                    DB::table('user_roles')
                        ->where('user_id', $vendor->auth_id)
                        ->update(['status' => $isApproved]);
                }

                VendorDocument::where('vendor_id', $vendor->id)->update([
                    'status' => $isApproved,
                ]);
            }

            $vendor->load('vendorDocument');
            $document = $vendor->vendorDocument;

            $review = VendorReview::firstOrCreate(
                [
                    'vendor_id' => $vendor->id,
                ],
                [
                    'auth_id' => $vendor->auth_id,
                    'vendor_document_id' => $document?->id,
                    'category_selected' => !empty($vendor->category_id),
                    'excel_form_attached' =>
                        !empty($document?->excel_form_file),
                    'portfolio_pdf_attached' =>
                        !empty($document?->portfolio_pdf_file),
                    'references_added' =>
                        !empty($document?->reference_one)
                        && !empty($document?->reference_two)
                        && !empty($document?->reference_three),
                    'ethics_declaration' => false,
                    'is_submitted' => false,
                    'submitted_at' => null,
                    'review_status' => 'draft',
                ]
            );

            $review->update([
                'review_status' => $reviewStatus,
                'admin_remark' =>
                    $validated['admin_remark'] ?? null,
            ]);
        });

        return back()->with(
            'success',
            'Vendor review updated successfully.'
        );
    }

    /**
     * Enable or disable vendor.
     */
    public function toggleStatus(UserVendorDetail $vendor)
    {
        if ($this->isVendorUser()) {
            abort(403);
        }

        $newStatus = !$vendor->status;

        DB::transaction(function () use (
            $vendor,
            $newStatus
        ) {
            $vendor->update([
                'status' => $newStatus,
            ]);

            if ($vendor->auth_id) {
                User::where('id', $vendor->auth_id)
                    ->update([
                        'status' => $newStatus,
                    ]);
            }

            VendorDocument::where('vendor_id', $vendor->id)
                ->update([
                    'status' => $newStatus,
                ]);
        });

        return back()->with(
            'success',
            $newStatus
                ? 'Vendor activated successfully.'
                : 'Vendor deactivated successfully.'
        );
    }

    /**
     * Delete vendor.
     */
    public function destroy(UserVendorDetail $vendor)
    {
        if ($this->isVendorUser()) {
            abort(403);
        }

        $vendor->load([
            'vendorDocument',
            'vendorReview',
        ]);

        $authId = $vendor->auth_id;
        $folderPath = public_path(
            'admin/uploads/vendors/'
            . $authId
            . '/'
            . $vendor->id
        );

        DB::transaction(function () use (
            $vendor,
            $authId
        ) {
            VendorReview::where(
                'vendor_id',
                $vendor->id
            )->delete();

            VendorDocument::where(
                'vendor_id',
                $vendor->id
            )->delete();

            $vendor->delete();

            $vendorRole = Role::where(
                'slug',
                'vendor'
            )->first();

            if ($vendorRole && $authId) {
                DB::table('user_roles')
                    ->where('user_id', $authId)
                    ->where('role_id', $vendorRole->id)
                    ->delete();
            }

            if ($authId) {
                $otherRoleExists = DB::table('user_roles')
                    ->where('user_id', $authId)
                    ->exists();

                if (!$otherRoleExists) {
                    User::where('id', $authId)->delete();
                }
            }
        });

        if (File::exists($folderPath)) {
            File::deleteDirectory($folderPath);
        }

        return redirect()
            ->route('vendors.index')
            ->with('success', 'Vendor deleted successfully.');
    }

    /**
     * Vendor create/edit dropdown data.
     */
    private function formDropdownData(): array
    {
        return [
            'vendorCategories' => VendorCategory::where(
                'status',
                true
            )->orderBy('name')->get(),

            'states' => State::where(
                'status',
                true
            )->orderBy('name')->get(),

            'serviceGeographies' => ServiceGeography::where(
                'status',
                true
            )->orderBy('name')->get(),

            'hospitalityExperiences' => HospitalityExperience::where(
                'status',
                true
            )->orderBy('name')->get(),

            'hotelCategories' => HotelCategory::where(
                'status',
                true
            )->orderBy('name')->get(),

            'projectSizes' => ProjectSize::where(
                'status',
                true
            )->orderBy('name')->get(),

            'luxuryLevels' => LuxuryLevel::where(
                'status',
                true
            )->orderBy('name')->get(),
        ];
    }

    /**
     * Vendor validation.
     */
  private function validationRules(
    Request $request,
    ?UserVendorDetail $vendor = null
): array {
    $userId = $vendor?->auth_id;

    $existingDocument = $vendor?->vendorDocument;

    return [
        'company_name' => [
            'required',
            'string',
            'max:150',
        ],

        'email' => [
            'required',
            'email',
            'max:255',
            Rule::unique('users', 'email')->ignore($userId),
        ],

        'password' => [
            $vendor ? 'nullable' : 'required',
            'string',
            'min:8',
            'confirmed',
        ],

        'category_id' => [
            'required',
            'integer',
            'exists:vendor_categories,id',
        ],

        'contact_person' => [
            'required',
            'string',
            'max:150',
        ],

        'country_code' => [
            'nullable',
            'string',
            'max:10',
        ],

        'mobile_number' => [
            'required',
            'string',
            'min:7',
            'max:15',
            'regex:/^[0-9]+$/',
        ],

        'profile_image' => [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png',
            'max:2048',
        ],

        'state_id' => [
            'required',
            'integer',
            'exists:states,id',
        ],

        'district_id' => [
            'required',
            'integer',
            'exists:districts,id',
        ],

        'city' => [
            'nullable',
            'string',
            'max:150',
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
            'nullable',
            'integer',
            'exists:hotel_categories,id',
        ],

        'project_size_id' => [
            'nullable',
            'integer',
            'exists:project_sizes,id',
        ],

        'luxury_level_id' => [
            'nullable',
            'integer',
            'exists:luxury_levels,id',
        ],

        'excel_form_file' => [
            !empty($existingDocument?->excel_form_file)
                ? 'nullable'
                : 'required',
            'file',
            'mimes:xlsx,xls,csv',
            'max:10240',
        ],

        'portfolio_pdf_file' => [
            !empty($existingDocument?->portfolio_pdf_file)
                ? 'nullable'
                : 'required',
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

        'status' => [
            'nullable',
            'boolean',
        ],

        'ethics_declaration' => [
            'nullable',
            'boolean',
        ],
    ];
}

    private function validationMessages(): array
    {
        return [
            'mobile_number.regex' => 'The mobile number must contain only numbers.',
            'mobile_number.min' => 'The mobile number must be at least 7 digits.',
            'mobile_number.max' => 'The mobile number must not be greater than 15 digits.',
        ];
    }

    /**
     * Create or update vendor documents.
     */
    private function saveVendorDocument(
        Request $request,
        UserVendorDetail $vendor,
        ?VendorDocument $document = null
    ): ?VendorDocument {
        $hasDocumentData =
            $request->hasFile('excel_form_file')
            || $request->hasFile('portfolio_pdf_file')
            || $request->filled('website_url')
            || $request->filled('linkedin_url')
            || $request->filled('reference_one')
            || $request->filled('reference_two')
            || $request->filled('reference_three')
            || $document;

        if (!$hasDocumentData) {
            return null;
        }

        $folderPath = public_path(
            'admin/uploads/vendors/'
            . $vendor->auth_id
            . '/'
            . $vendor->id
            . '/documents'
        );

        if (!File::exists($folderPath)) {
            File::makeDirectory(
                $folderPath,
                0755,
                true
            );
        }

        $relativeFolder =
            'admin/uploads/vendors/'
            . $vendor->auth_id
            . '/'
            . $vendor->id
            . '/documents/';

        $excelPath = $document?->excel_form_file;
        $portfolioPath = $document?->portfolio_pdf_file;

        if ($request->hasFile('excel_form_file')) {
            $this->deletePublicFile($excelPath);

            $file = $request->file('excel_form_file');

            $fileName = time()
                . '_excel_'
                . uniqid()
                . '.'
                . $file->getClientOriginalExtension();

            $file->move($folderPath, $fileName);

            $excelPath = $relativeFolder . $fileName;
        }

        if ($request->hasFile('portfolio_pdf_file')) {
            $this->deletePublicFile($portfolioPath);

            $file = $request->file('portfolio_pdf_file');

            $fileName = time()
                . '_portfolio_'
                . uniqid()
                . '.'
                . $file->getClientOriginalExtension();

            $file->move($folderPath, $fileName);

            $portfolioPath = $relativeFolder . $fileName;
        }

        return VendorDocument::updateOrCreate(
            [
                'vendor_id' => $vendor->id,
            ],
            [
                'auth_id' => $vendor->auth_id,
                'excel_form_file' => $excelPath,
                'portfolio_pdf_file' => $portfolioPath,
                'website_url' => $request->input(
                    'website_url'
                ),
                'linkedin_url' => $request->input(
                    'linkedin_url'
                ),
                'reference_one' => $request->input(
                    'reference_one'
                ),
                'reference_two' => $request->input(
                    'reference_two'
                ),
                'reference_three' => $request->input(
                    'reference_three'
                ),
                'documents_completed' =>
                    !empty($excelPath)
                    && !empty($portfolioPath),
                'status' => $request->boolean(
                    'status',
                    true
                ),
            ]
        );
    }
    
      private function isVendorUser(): bool
    {
        $user = auth()->user();
    
        if (!$user) {
            return false;
        }
    
        $isSuperAdmin = $user->roles()
            ->where('slug', 'super-admin')
            ->wherePivot('status', true)
            ->exists();
    
        if ($isSuperAdmin) {
            return false;
        }
    
        return $user->roles()
            ->where('slug', 'vendor')
            ->wherePivot('status', true)
            ->exists();
    }
    
    private function ensureVendorAccess(UserVendorDetail $vendor): void
    {
        if (
            $this->isVendorUser()
            && (int) $vendor->auth_id !== (int) auth()->id()
        ) {
            abort(403, 'You are not authorized to access this vendor.');
        }
    }

    /**
     * Delete old uploaded file.
     */
    private function deletePublicFile(?string $path): void
    {
        if (!$path) {
            return;
        }

        $fullPath = public_path($path);

        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}