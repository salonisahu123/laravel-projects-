<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AssetListing;
use App\Models\AssetListingType;
use App\Models\AssetRegistration;
use App\Models\District;
use App\Models\Label;
use App\Models\State;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Throwable;

class FrontendAssetListingController extends Controller
{
    /**
     * Show sell asset form.
     */
    public function create(Request $request)
    {
        $assetListingTypes = AssetListingType::where('status', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $assetCategories = \App\Models\AssetCategory::where('status', true)
            ->orderBy('name')
            ->get();

        $assetSubcategories = \App\Models\AssetSubcategory::where('status', true)
            ->orderBy('name')
            ->get();

        $assetTypes = \App\Models\AssetType::where('status', true)
            ->orderBy('name')
            ->get();

        $assetLabels = Label::where('status', true)
            ->whereIn('applies_to', ['asset', 'both'])
            ->orderBy('name')
            ->get();

        $states = State::where('status', true)
            ->orderBy('name')
            ->get();

        $selectedAssetListingTypeId = old('asset_listing_type_id', $request->query('listing_type_id'));
        $selectedAssetCategoryId = old('asset_category_id', $request->query('category_id'));

        $assetRegistration = null;
        $districts = collect();
        $isAssetRoleEligible = false;

        if (auth()->check()) {
            $user = auth()->user();
            $isSuperAdmin = $user->roles()
                ->where('roles.status', true)
                ->where('roles.slug', 'super-admin')
                ->exists();

            $assetRegistration = AssetRegistration::where('auth_id', auth()->id())
                ->latest()
                ->first();

            $isAssetRoleEligible = $isSuperAdmin || !empty($assetRegistration);

            if ($assetRegistration?->state_id) {
                $districts = District::where('state_id', $assetRegistration->state_id)
                    ->where('status', true)
                    ->orderBy('name')
                    ->get();
            }
        }

        return view('frontend.assets.sell-asset', compact(
            'assetListingTypes',
            'assetCategories',
            'assetSubcategories',
            'assetTypes',
            'assetLabels',
            'states',
            'districts',
            'selectedAssetListingTypeId',
            'selectedAssetCategoryId',
            'assetRegistration',
            'isAssetRoleEligible'
        ));
    }

    /**
     * Store a new frontend asset listing.
     */
    public function store(Request $request)
    {

        /*
        |--------------------------------------------------------------------------
        | User must be logged in
        |--------------------------------------------------------------------------
        */

        abort_unless(
            auth()->check(),
            401,
            'Please login to submit an asset listing.'
        );

        /*
        |--------------------------------------------------------------------------
        | Approved asset registration required
        |--------------------------------------------------------------------------
        */

        $isSuperAdmin = auth()->user()
            ->roles()
            ->wherePivot('status', true)
            ->where('roles.status', true)
            ->where('roles.slug', 'super-admin')
            ->exists();

        $assetRegistration = AssetRegistration::query()
            ->where('auth_id', auth()->id())
            ->where('status', true)
            ->latest()
            ->first();

        if (!$assetRegistration && !$isSuperAdmin) {
            return redirect()
                ->route('frontend.asset.marketplace')
                ->with(
                    'error',
                    'Please complete your asset registration before submitting a listing.'
                );
        }

        if ($assetRegistration && !$isSuperAdmin) {
            $request->merge([
                'state_id' => $assetRegistration->state_id,
                'district_id' => $assetRegistration->district_id,
                'city' => $assetRegistration->city,
                'contact_name' => $assetRegistration->name,
                'contact_company' => $assetRegistration->company_name,
                'contact_mobile' => $assetRegistration->mobile,
                'contact_email' => $assetRegistration->email,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Laravel validation
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'asset_listing_type_id' => [
                'required',
                'integer',
                Rule::exists('asset_listing_types', 'id')
                    ->where(
                        fn (Builder $query) =>
                            $query->where('status', true)
                    ),
            ],

            'asset_category_id' => [
                'required',
                'integer',
                Rule::exists('asset_categories', 'id')
                    ->where(
                        fn (Builder $query) =>
                            $query->where('status', true)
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
                            ->where('status', true)
                ),
            ],

            'asset_type_id' => [
                'required',
                'integer',
                Rule::exists('asset_types', 'id')
                    ->where(
                        fn (Builder $query) =>
                            $query->where('status', true)
                    ),
            ],

            'label_ids' => [
                'nullable',
                'array',
            ],

            'label_ids.*' => [
                'nullable',
                'integer',
                Rule::exists('labels', 'id')
                    ->where(
                        fn (Builder $query) =>
                            $query
                                ->where('status', true)
                                ->whereIn(
                                    'applies_to',
                                    ['asset', 'both']
                                )
                    ),
            ],

            'asset_title' => [
                'required',
                'string',
                'max:200',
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

            'state_id' => [
                'required',
                'integer',
                Rule::exists('states', 'id')
                    ->where(
                        fn (Builder $query) =>
                            $query->where('status', true)
                    ),
            ],

            'district_id' => [
                'required',
                'integer',
                Rule::exists('districts', 'id')
                    ->where(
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

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'inspection_allowed' => [
                'required',
                'string',
                'max:100',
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
                'max:100',
            ],

            'immediate_availability' => [
                'required',
                'boolean',
            ],

            'reason_for_sale' => [
                'required',
                'string',
                'max:150',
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
                'max:150',
            ],

            'seller_notes' => [
                'nullable',
                'string',
                'max:3000',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Force readonly registration data server-side
        |--------------------------------------------------------------------------
        */

        $validated['state_id'] =
            $assetRegistration->state_id;

        $validated['district_id'] =
            $assetRegistration->district_id;

        $validated['city'] =
            $assetRegistration->city;

        $validated['contact_name'] =
            $assetRegistration->name;

        $validated['contact_company'] =
            $assetRegistration->company_name;

        $validated['contact_mobile'] =
            $assetRegistration->mobile;

        $validated['contact_email'] =
            $assetRegistration->email;

        try {
            DB::transaction(function () use (
                $request,
                $validated
            ) {
                $imagePath = $this->uploadImage($request);

                $state = State::find(
                    $validated['state_id']
                );

                $assetListing = AssetListing::create([
                    'auth_id' => auth()->id(),

                    'asset_listing_type_id' =>
                        $validated['asset_listing_type_id'],

                    'asset_category_id' =>
                        $validated['asset_category_id'],

                    'asset_subcategory_id' =>
                        $validated['asset_subcategory_id'],

                    'asset_type_id' =>
                        $validated['asset_type_id'],

                    'asset_seller_id' => null,

                    'asset_title' =>
                        trim($validated['asset_title']),

                    'brand' =>
                        trim($validated['brand']),

                    'model' =>
                        trim($validated['model']),

                    'year_purchased' =>
                        $validated['year_purchased'],

                    'asset_level' =>
                        $validated['asset_level'],

                    'condition' =>
                        $validated['condition'],

                    'quantity' => null,

                    'quantity_available' =>
                        $validated['quantity_available'],

                    'price' =>
                        $validated['price'],

                    'price_tag' =>
                        $validated['price_tag'],
                        
                        'sale_unit_type' =>
    $validated['sale_unit_type'],

                    'state_id' =>
                        $validated['state_id'],

                    'district_id' =>
                        $validated['district_id'],

                    'state' =>
                        $state?->name,

                    'city' =>
                        $validated['city'],

                    'pincode' =>
                        $validated['pincode'] ?? null,

                    'under_amc' =>
                        (bool) $validated['under_amc'],

                    'warranty_available' =>
                        (bool) $validated['warranty_available'],
                        
                        'is_document_verified' => false,
'is_inspection_verified' => false,

                    'image' =>
                        $imagePath,

                    'description' =>
                        $validated['seller_notes'] ?? null,

                    // Default Pending status until approved by admin
                    'status' => false,
                ]);

                $labelIds = collect(
                    $validated['label_ids'] ?? []
                )
                    ->filter()
                    ->unique()
                    ->values()
                    ->all();

                $assetListing->labels()->sync(
                    $labelIds
                );

                $assetListing->detail()->create([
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
            });
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Asset listing could not be submitted. Please try again.'
                );
        }

        return redirect()
            ->route('frontend.asset.marketplace')
            ->with(
                'success',
                'Asset listing submitted successfully. It is currently under review and will appear on the marketplace once approved by admin.'
            );
    }

    /**
     * Upload asset image.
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

        $filename = time()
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

        return 'admin/uploads/asset-listings/'
            . $filename;
    }
}