<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssetCategory;
use App\Models\AssetListing;
use App\Models\AssetListingType;
use App\Models\AssetRegistration;
use App\Models\AssetSubcategory;
use App\Models\AssetType;
use App\Models\District;
use App\Models\Label;
use App\Models\State;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class AssetListingController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Access
    |--------------------------------------------------------------------------
    */

    private function checkAssetAccess(): void
    {
        $user = auth()->user();

        abort_unless(
            $user,
            401,
            'Unauthenticated.'
        );

        $hasAccess = $user->roles()
            ->wherePivot('status', true)
            ->where('roles.status', true)
            ->where(function ($query) {
                $query
                    ->where('roles.slug', 'super-admin')
                    ->orWhereHas(
                        'roleCategory',
                        function ($categoryQuery) {
                            $categoryQuery
                                ->where(
                                    'slug',
                                    'hotel-assets'
                                )
                                ->where(
                                    'status',
                                    true
                                );
                        }
                    );
            })
            ->exists();

        abort_unless(
            $hasAccess,
            403,
            'You are not authorized to manage asset listings.'
        );
    }

    private function isSuperAdmin(): bool
    {
        return auth()->user()
            ->roles()
            ->wherePivot('status', true)
            ->where('roles.status', true)
            ->where('roles.slug', 'super-admin')
            ->exists();
    }

    private function checkListingAccess(
        AssetListing $assetListing
    ): void {
        if ($this->isSuperAdmin()) {
            return;
        }

        abort_unless(
            (int) $assetListing->auth_id ===
            (int) auth()->id(),
            403,
            'You are not authorized to manage this asset listing.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Index
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $this->checkAssetAccess();

        $assetListings = AssetListing::with([
            'user',
            'listingType',
            'category',
            'subcategory',
            'assetType',
            'seller',
            'stateRelation',
            'district',
            'labels',
            'detail',
        ])
            ->when(
                !$this->isSuperAdmin(),
                function ($query) {
                    $query->where(
                        'auth_id',
                        auth()->id()
                    );
                }
            )
            ->latest()
            ->get();

        return view(
            'admin.hotel-assets.asset-listings.index',
            compact('assetListings')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Create
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $this->checkAssetAccess();

        $formData = $this->getFormData();

        return view(
            'admin.hotel-assets.asset-listings.create',
            $formData
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Store
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $this->checkAssetAccess();

        $validated = $this->validateAsset(
            $request
        );

        DB::transaction(
            function () use (
                $request,
                $validated
            ) {
                $imagePath = $this->uploadImage(
                    $request
                );

                $state = State::find(
                    $validated['state_id']
                );

                $assetListing = AssetListing::create([
                    'auth_id' =>
                        auth()->id(),

                    'asset_listing_type_id' =>
                        $validated['asset_listing_type_id'],

                    'asset_category_id' =>
                        $validated['asset_category_id'],

                    'asset_subcategory_id' =>
                        $validated['asset_subcategory_id'],

                    'asset_type_id' =>
                        $validated['asset_type_id'],

                    'asset_seller_id' =>
                        null,

                    'asset_title' =>
                        $validated['asset_title'],

                    'brand' =>
                        $validated['brand'],

                    'model' =>
                        $validated['model'],

                    'year_purchased' =>
                        $validated['year_purchased'],

                    'asset_level' =>
                        $validated['asset_level'],

                    'condition' =>
                        $validated['condition'],

                    'quantity' =>
                        null,

                    'quantity_available' =>
                        $validated['quantity_available'],

                    'price' =>
                        $this->cleanPrice(
                            $validated['price']
                        ),

                    'price_tag' =>
                        $validated['price_tag'],

                    'sale_unit_type' =>
                        $validated['sale_unit_type'],

                    'under_amc' =>
                        (bool) $validated['under_amc'],

                    'warranty_available' =>
                        (bool) $validated['warranty_available'],

                    'is_document_verified' =>
                        (bool) $validated['is_document_verified'],

                    'is_inspection_verified' =>
                        (bool) $validated['is_inspection_verified'],

                    'state_id' =>
                        $validated['state_id'],

                    'district_id' =>
                        $validated['district_id'],

                    'city' =>
                        $validated['city'],

                    'state' =>
                        $state?->name,

                    'pincode' =>
                        $validated['pincode'] ?? null,

                    'image' =>
                        $imagePath,

                    'description' =>
                        $validated['seller_notes'] ?? null,

                    'status' =>
                        true,
                ]);

                $assetListing
                    ->labels()
                    ->sync(
                        array_filter(
                            $validated['label_ids'] ?? []
                        )
                    );

                $assetListing
                    ->detail()
                    ->create([
                        'inspection_allowed' =>
                            $validated['inspection_allowed'],

                        'photos_available' =>
                            (bool) $validated['photos_available'],

                        'video_available' =>
                            (bool) $validated['video_available'],

                        'packing_available' =>
                            (bool) $validated['packing_available'],

                        'transport_support' =>
                            $validated['transport_support'],

                        'immediate_availability' =>
                            (bool) $validated['immediate_availability'],

                        'reason_for_sale' =>
                            $validated['reason_for_sale'],

                        'ideal_buyer' =>
                            $validated['ideal_buyer'] ?? null,

                        'contact_name' =>
                            $validated['contact_name'],

                        'contact_company' =>
                            $validated['contact_company'] ?? null,

                        'contact_mobile' =>
                            $validated['contact_mobile'],

                        'contact_email' =>
                            $validated['contact_email'],

                        'seller_notes' =>
                            $validated['seller_notes'] ?? null,
                    ]);
            }
        );

        return redirect()
            ->route(
                'hotel-assets.asset-listings.index'
            )
            ->with(
                'success',
                'Asset listing added successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Show
    |--------------------------------------------------------------------------
    */

    public function show(
        AssetListing $assetListing
    ) {
        $this->checkAssetAccess();

        $this->checkListingAccess(
            $assetListing
        );

        $assetListing->load([
            'user',
            'listingType',
            'category',
            'subcategory',
            'assetType',
            'seller',
            'stateRelation',
            'district',
            'labels',
            'detail',
            
            'enquiries' => function ($query) {
                $query->latest();
            },
        ]);

        return view(
            'admin.hotel-assets.asset-listings.show',
            compact('assetListing')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Edit
    |--------------------------------------------------------------------------
    */

    public function edit(
        AssetListing $assetListing
    ) {
        $this->checkAssetAccess();

        $this->checkListingAccess(
            $assetListing
        );

        $assetListing->load([
            'listingType',
            'category',
            'subcategory',
            'assetType',
            'stateRelation',
            'district',
            'labels',
            'detail',
        ]);

        $formData = $this->getFormData(
            $assetListing
        );

        $formData['assetListing'] =
            $assetListing;

        return view(
            'admin.hotel-assets.asset-listings.edit',
            $formData
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        AssetListing $assetListing
    ) {
        $this->checkAssetAccess();

        $this->checkListingAccess(
            $assetListing
        );

        $validated = $this->validateAsset(
            $request
        );

        DB::transaction(
            function () use (
                $request,
                $validated,
                $assetListing
            ) {
                $imagePath =
                    $assetListing->image;

                if ($request->hasFile('image')) {
                    $newImagePath =
                        $this->uploadImage(
                            $request
                        );

                    if ($newImagePath) {
                        $this->deleteImage(
                            $assetListing->image
                        );

                        $imagePath =
                            $newImagePath;
                    }
                }

                $state = State::find(
                    $validated['state_id']
                );

                $assetListing->update([
                    'asset_listing_type_id' =>
                        $validated['asset_listing_type_id'],

                    'asset_category_id' =>
                        $validated['asset_category_id'],

                    'asset_subcategory_id' =>
                        $validated['asset_subcategory_id'],

                    'asset_type_id' =>
                        $validated['asset_type_id'],

                    'asset_title' =>
                        $validated['asset_title'],

                    'brand' =>
                        $validated['brand'],

                    'model' =>
                        $validated['model'],

                    'year_purchased' =>
                        $validated['year_purchased'],

                    'asset_level' =>
                        $validated['asset_level'],

                    'condition' =>
                        $validated['condition'],

                    'quantity_available' =>
                        $validated['quantity_available'],

                    'price' =>
                        $this->cleanPrice(
                            $validated['price']
                        ),

                    'price_tag' =>
                        $validated['price_tag'],

                    'sale_unit_type' =>
                        $validated['sale_unit_type'],

                    'under_amc' =>
                        (bool) $validated['under_amc'],

                    'warranty_available' =>
                        (bool) $validated['warranty_available'],

                    'is_document_verified' =>
                        (bool) $validated['is_document_verified'],

                    'is_inspection_verified' =>
                        (bool) $validated['is_inspection_verified'],

                    'state_id' =>
                        $validated['state_id'],

                    'district_id' =>
                        $validated['district_id'],

                    'city' =>
                        $validated['city'],

                    'pincode' =>
                        $validated['pincode'] ?? null,

                    'state' =>
                        $state?->name,

                    'image' =>
                        $imagePath,

                    'description' =>
                        $validated['seller_notes'] ?? null,
                ]);

                $assetListing
                    ->labels()
                    ->sync(
                        array_filter(
                            $validated['label_ids'] ?? []
                        )
                    );

                $assetListing
                    ->detail()
                    ->updateOrCreate(
                        [
                            'asset_listing_id' =>
                                $assetListing->id,
                        ],
                        [
                            'inspection_allowed' =>
                                $validated['inspection_allowed'],

                            'photos_available' =>
                                (bool) $validated['photos_available'],

                            'video_available' =>
                                (bool) $validated['video_available'],

                            'packing_available' =>
                                (bool) $validated['packing_available'],

                            'transport_support' =>
                                $validated['transport_support'],

                            'immediate_availability' =>
                                (bool) $validated['immediate_availability'],

                            'reason_for_sale' =>
                                $validated['reason_for_sale'],

                            'ideal_buyer' =>
                                $validated['ideal_buyer'] ?? null,

                            'contact_name' =>
                                $validated['contact_name'],

                            'contact_company' =>
                                $validated['contact_company'] ?? null,

                            'contact_mobile' =>
                                $validated['contact_mobile'],

                            'contact_email' =>
                                $validated['contact_email'],

                            'seller_notes' =>
                                $validated['seller_notes'] ?? null,
                        ]
                    );
            }
        );

        return redirect()
            ->route(
                'hotel-assets.asset-listings.index'
            )
            ->with(
                'success',
                'Asset listing updated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Status
    |--------------------------------------------------------------------------
    */

    public function updateStatus(
        Request $request,
        AssetListing $assetListing
    ) {
        $this->checkAssetAccess();

        $this->checkListingAccess(
            $assetListing
        );

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['0', '1', '2']),
            ],
        ]);

        $assetListing->update([
            'status' =>
                (int) $validated['status'],
        ]);

        return back()->with(
            'success',
            'Asset listing status updated successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Districts
    |--------------------------------------------------------------------------
    */

    public function getDistricts(
        State $state
    ) {
        $this->checkAssetAccess();

        $districts = District::where(
            'state_id',
            $state->id
        )
            ->orderBy('name')
            ->get([
                'id',
                'name',
            ]);

        return response()->json([
            'status' => true,
            'districts' => $districts,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Delete
    |--------------------------------------------------------------------------
    */

    public function destroy(
        AssetListing $assetListing
    ) {
        $this->checkAssetAccess();

        $this->checkListingAccess(
            $assetListing
        );

        DB::transaction(
            function () use (
                $assetListing
            ) {
                $imagePath =
                    $assetListing->image;

                $assetListing
                    ->labels()
                    ->detach();

                $assetListing
                    ->detail()
                    ->delete();

                $assetListing->delete();

                $this->deleteImage(
                    $imagePath
                );
            }
        );

        return back()->with(
            'success',
            'Asset listing deleted successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Form Data
    |--------------------------------------------------------------------------
    */

    private function getFormData(
        ?AssetListing $assetListing = null
    ): array {
        $assetListingTypes =
            AssetListingType::where(
                'status',
                true
            )
                ->orderBy('name')
                ->get();

        $assetCategories =
            AssetCategory::where(
                'status',
                true
            )
                ->withCount([
                    'subcategories' =>
                        function ($query) {
                            $query->where(
                                'status',
                                true
                            );
                        },
                ])
                ->orderBy('name')
                ->get();

        $assetSubcategories =
            AssetSubcategory::where(
                'status',
                true
            )
                ->orderBy('name')
                ->get();

        $assetTypes =
            AssetType::where(
                'status',
                true
            )
                ->orderBy('name')
                ->get();

        $assetLabels =
            Label::where(
                'status',
                true
            )
                ->whereIn(
                    'applies_to',
                    [
                        'asset',
                        'both',
                    ]
                )
                ->orderBy('name')
                ->get();

        $states = State::orderBy(
            'name'
        )->get();

        $selectedStateId = old(
            'state_id',
            $assetListing?->state_id
        );

        $districts = collect();

        if ($selectedStateId) {
            $districts =
                District::where(
                    'state_id',
                    $selectedStateId
                )
                    ->orderBy('name')
                    ->get();
        }
        
        $registrationAuthId = $assetListing?->auth_id
        ?? auth()->id();
    
        $assetRegistration = AssetRegistration::where(
            'auth_id',
            $registrationAuthId
        )
        ->where('status', true)
        ->latest()
        ->first();

        return compact(
            'assetListingTypes',
            'assetCategories',
            'assetSubcategories',
            'assetTypes',
            'assetLabels',
            'states',
            'districts',
            'assetRegistration',
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    private function validateAsset(
        Request $request
    ): array {
        return $request->validate([
            'asset_listing_type_id' => [
                'required',
                'integer',
                Rule::exists(
                    'asset_listing_types',
                    'id'
                )->where(
                    fn (Builder $query) =>
                    $query->where(
                        'status',
                        true
                    )
                ),
            ],

            'asset_category_id' => [
                'required',
                'integer',
                Rule::exists(
                    'asset_categories',
                    'id'
                )->where(
                    fn (Builder $query) =>
                    $query->where(
                        'status',
                        true
                    )
                ),
            ],

            'asset_subcategory_id' => [
                'required',
                'integer',
                Rule::exists(
                    'asset_subcategories',
                    'id'
                )->where(
                    fn (Builder $query) =>
                    $query
                        ->where(
                            'asset_category_id',
                            $request->asset_category_id
                        )
                        ->where(
                            'status',
                            true
                        )
                ),
            ],

            'asset_type_id' => [
                'required',
                'integer',
                Rule::exists(
                    'asset_types',
                    'id'
                )->where(
                    fn (Builder $query) =>
                    $query->where(
                        'status',
                        true
                    )
                ),
            ],

            'label_ids' => [
                'nullable',
                'array',
            ],

            'label_ids.*' => [
                'nullable',
                'integer',
                Rule::exists(
                    'labels',
                    'id'
                )->where(
                    fn (Builder $query) =>
                    $query
                        ->where(
                            'status',
                            true
                        )
                        ->whereIn(
                            'applies_to',
                            [
                                'asset',
                                'both',
                            ]
                        )
                ),
            ],

            'asset_title' => [
                'required',
                'string',
                'max:200',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'brand' => [
                'required',
                'string',
                'max:150',
            ],

            'model' => [
                'required',
                'string',
                'max:150',
            ],

            'year_purchased' => [
                'required',
                'integer',
                'min:1900',
                'max:' . now()->year,
            ],

            'asset_level' => [
                'required',
                'string',
                Rule::in([
                    'Luxury',
                    'Upper Upscale',
                    'Upscale',
                    'Upper Midscale',
                    'Midscale',
                    'Economy',
                    'Premium',
                    'Commercial',
                    'Industrial',
                    'Other',
                ]),
            ],

            'condition' => [
                'required',
                'string',
                Rule::in([
                    'New',
                    'Excellent',
                    'Good',
                    'Average',
                    'Needs Repair',
                ]),
            ],

            'quantity_available' => [
                'required',
                'string',
                'max:150',
            ],

            'state_id' => [
                'required',
                'integer',
                'exists:states,id',
            ],

            'district_id' => [
                'required',
                'integer',
                Rule::exists(
                    'districts',
                    'id'
                )->where(
                    fn (Builder $query) =>
                    $query->where(
                        'state_id',
                        $request->state_id
                    )
                ),
            ],

            'city' => [
                'required',
                'string',
                'max:150',
            ],

            'price' => [
                'required',
                'string',
                'max:100',
            ],

            'price_tag' => [
                'required',
                'string',
                Rule::in([
                    'Fixed',
                    'Negotiable',
                    'On Request',
                    'Per Unit',
                    'Bulk Price',
                ]),
            ],

            'sale_unit_type' => [
                'required',
                'string',
                Rule::in([
                    'Per Unit',
                    'Full Set',
                    'Whole Lot',
                    'Bulk Lot',
                    'Package',
                ]),
            ],

            'pincode' => [
                'nullable',
                'string',
                'max:10',
            ],

            'under_amc' => [
                'required',
                'boolean',
            ],

            'warranty_available' => [
                'required',
                'boolean',
            ],

            'is_document_verified' => [
                'required',
                'boolean',
            ],

            'is_inspection_verified' => [
                'required',
                'boolean',
            ],

            'inspection_allowed' => [
                'required',
                'string',
                Rule::in([
                    'Yes — On Site',
                    'Yes — By Appointment',
                    'Virtual Only',
                    'No',
                ]),
            ],

            'photos_available' => [
                'required',
                'boolean',
            ],

            'video_available' => [
                'required',
                'boolean',
            ],

            'packing_available' => [
                'required',
                'boolean',
            ],

            'transport_support' => [
                'required',
                'string',
                Rule::in([
                    'Can Arrange',
                    'Buyer Arranges',
                    'Shared Support',
                    'No',
                ]),
            ],

            'immediate_availability' => [
                'required',
                'boolean',
            ],

            'reason_for_sale' => [
                'required',
                'string',
                Rule::in([
                    'Renovation',
                    'Upgrade',
                    'Hotel Closure',
                    'Excess Inventory',
                    'Relocation',
                    'Distressed Asset',
                    'Other',
                ]),
            ],

            'ideal_buyer' => [
                'nullable',
                'string',
                'max:255',
            ],

            'contact_name' => [
                'required',
                'string',
                'max:150',
            ],

            'contact_company' => [
                'nullable',
                'string',
                'max:200',
            ],

            'contact_mobile' => [
                'required',
                'string',
                'max:25',
            ],

            'contact_email' => [
                'required',
                'email',
                'max:200',
            ],

            'seller_notes' => [
                'nullable',
                'string',
                'max:3000',
            ],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Price
    |--------------------------------------------------------------------------
    */

    private function cleanPrice(
        string $price
    ): string {
        $priceTrimmed = trim($price);
        if (in_array($priceTrimmed, ['under_2', '2_10', '10_25', '25_plus', 'on_request', '< ₹2 L', '₹2-10 L', '₹10-25 L', '₹25 L +', 'On request', 'Under ₹2 Lakh', '₹2 Lakh - ₹10 Lakh', '₹10 Lakh - ₹25 Lakh', 'Above ₹25 Lakh', 'On Request'], true)) {
            return $priceTrimmed;
        }

        $cleanPrice = preg_replace(
            '/[^0-9.]/',
            '',
            $price
        );

        return $cleanPrice !== ''
            ? $cleanPrice
            : '0';
    }

    /*
    |--------------------------------------------------------------------------
    | Image
    |--------------------------------------------------------------------------
    */

    private function uploadImage(
        Request $request
    ): ?string {
        if (!$request->hasFile('image')) {
            return null;
        }

        $directory = public_path(
            'admin/uploads/asset-listings'
        );

        if (!File::exists($directory)) {
            File::makeDirectory(
                $directory,
                0755,
                true
            );
        }

        $file = $request->file('image');

        $filename =
            time()
            . '_'
            . uniqid()
            . '.'
            . strtolower(
                $file->getClientOriginalExtension()
            );

        $file->move(
            $directory,
            $filename
        );

        return
            'admin/uploads/asset-listings/'
            . $filename;
    }

    private function deleteImage(
        ?string $imagePath
    ): void {
        if (!$imagePath) {
            return;
        }

        $fullPath = public_path(
            ltrim(
                $imagePath,
                '/'
            )
        );

        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}