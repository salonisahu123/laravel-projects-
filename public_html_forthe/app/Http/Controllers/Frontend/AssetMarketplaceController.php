<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AssetCategory;
use App\Models\AssetListing;
use App\Models\AssetListingType;
use App\Models\State;
use App\Models\AssetRegistration;
use App\Models\AssetSubcategory;
use App\Models\AssetType;
use App\Models\District;
use App\Models\Label;
use Illuminate\Http\Request;

class AssetMarketplaceController extends Controller
{
    /**
     * Display active asset listings on frontend.
     */
    public function index(Request $request)
    {
        
        $assetListingTypes = AssetListingType::query()
        ->where('status', true)
        ->orderBy('sort_order')
        ->orderBy('name')
        ->get();
        
        /*
        |--------------------------------------------------------------------------
        | Active asset categories
        |--------------------------------------------------------------------------
        */

        $assetCategories = AssetCategory::query()
    ->withCount([
        'subcategories' => function ($query) {
            $query->where('status', true);
        },
    ])
    ->where('status', true)
    ->orderBy('name')
    ->get();

        /*
        |--------------------------------------------------------------------------
        | Active official states
        |--------------------------------------------------------------------------
        */

        $states = State::query()
            ->where('status', true)
            ->whereNotNull('lgd_code')
            ->orderBy('name')
            ->get();
        $assetSubcategories = AssetSubcategory::query()
    ->where('status', true)
    ->orderBy('name')
    ->get();

$assetTypes = AssetType::query()
    ->where('status', true)
    ->orderBy('name')
    ->get();

$assetLabels = Label::query()
    ->where('status', true)
    ->whereIn('applies_to', ['asset', 'both'])
    ->orderBy('name')
    ->get();

$assetRegistration = null;
$districts = collect();

$isAssetRoleEligible = false;

if (auth()->check()) {
    $assetRegistration = AssetRegistration::query()
    ->where('auth_id', auth()->id())
    ->where('status', true)
    ->latest()
    ->first();
        
    $isAssetRoleEligible = !empty($assetRegistration);

    $selectedStateId = old(
        'state_id',
        $assetRegistration?->state_id
    );

    if ($selectedStateId) {
        $districts = District::query()
            ->where('state_id', $selectedStateId)
            ->where('status', true)
            ->orderBy('name')
            ->get();
    }
}

        /*
        |--------------------------------------------------------------------------
        | Active asset listings
        |--------------------------------------------------------------------------
        */

        $assetListings = AssetListing::query()
            ->with([
                'listingType',
                'category',
                'subcategory',
                'assetType',
                'detail',
                'labels',
                'district',
                'stateRelation',
            ])
            ->where('status', true)

            /*
            |--------------------------------------------------------------------------
            | Search
            |--------------------------------------------------------------------------
            */

            ->when(
                $request->filled('search'),
                function ($query) use ($request) {
                    $search = trim(
                        $request->input('search')
                    );

                    $query->where(
                        function ($subQuery) use ($search) {
                            $subQuery
                                ->where(
                                    'asset_title',
                                    'like',
                                    '%' . $search . '%'
                                )
                                ->orWhere(
                                    'brand',
                                    'like',
                                    '%' . $search . '%'
                                )
                                ->orWhere(
                                    'model',
                                    'like',
                                    '%' . $search . '%'
                                )
                                ->orWhere(
                                    'condition',
                                    'like',
                                    '%' . $search . '%'
                                )
                                ->orWhere(
                                    'city',
                                    'like',
                                    '%' . $search . '%'
                                )
                                ->orWhere(
                                    'state',
                                    'like',
                                    '%' . $search . '%'
                                )
                                ->orWhere(
                                    'description',
                                    'like',
                                    '%' . $search . '%'
                                )
                                ->orWhere(
                                    'price_tag',
                                    'like',
                                    '%' . $search . '%'
                                )
                                ->orWhere(
                                    'quantity_available',
                                    'like',
                                    '%' . $search . '%'
                                )
                                ->orWhereHas(
                                    'category',
                                    function ($categoryQuery) use ($search) {
                                        $categoryQuery->where(
                                            'name',
                                            'like',
                                            '%' . $search . '%'
                                        );
                                    }
                                )
                                ->orWhereHas(
                                    'subcategory',
                                    function ($subcategoryQuery) use ($search) {
                                        $subcategoryQuery->where(
                                            'name',
                                            'like',
                                            '%' . $search . '%'
                                        );
                                    }
                                )
                                ->orWhereHas(
                                    'assetType',
                                    function ($typeQuery) use ($search) {
                                        $typeQuery->where(
                                            'name',
                                            'like',
                                            '%' . $search . '%'
                                        );
                                    }
                                )
                                ->orWhereHas(
                                    'district',
                                    function ($districtQuery) use ($search) {
                                        $districtQuery->where(
                                            'name',
                                            'like',
                                            '%' . $search . '%'
                                        );
                                    }
                                )
                                ->orWhereHas(
                                    'stateRelation',
                                    function ($stateQuery) use ($search) {
                                        $stateQuery->where(
                                            'name',
                                            'like',
                                            '%' . $search . '%'
                                        );
                                    }
                                )
                                ->orWhereHas(
                                    'detail',
                                    function ($detailQuery) use ($search) {
                                        $detailQuery
                                            ->where(
                                                'reason_for_sale',
                                                'like',
                                                '%' . $search . '%'
                                            )
                                            ->orWhere(
                                                'ideal_buyer',
                                                'like',
                                                '%' . $search . '%'
                                            )
                                            ->orWhere(
                                                'seller_notes',
                                                'like',
                                                '%' . $search . '%'
                                            );
                                    }
                                );
                        }
                    );
                }
            )

            /*
            |--------------------------------------------------------------------------
            | Category filter
            |--------------------------------------------------------------------------
            */

            ->when(
                $request->filled('asset_category_id'),
                function ($query) use ($request) {
                    $query->where(
                        'asset_category_id',
                        $request->input('asset_category_id')
                    );
                }
            )

            /*
            |--------------------------------------------------------------------------
            | State filter
            |--------------------------------------------------------------------------
            */

            ->when(
                $request->filled('state_id'),
                function ($query) use ($request) {
                    $query->where(
                        'state_id',
                        $request->input('state_id')
                    );
                }
            )
            
            /*
|--------------------------------------------------------------------------
| District filter
|--------------------------------------------------------------------------
*/

->when(
    $request->filled('district_id'),
    function ($query) use ($request) {
        $query->where(
            'district_id',
            $request->input('district_id')
        );
    }
)

/*
|--------------------------------------------------------------------------
| Condition filter
|--------------------------------------------------------------------------
*/

->when(
    $request->filled('condition'),
    function ($query) use ($request) {

        $condition = $request->input('condition');

        if ($condition !== 'Any') {
            $query->where('condition', $condition);
        }
    }
)

/*
|--------------------------------------------------------------------------
| Price filter
|--------------------------------------------------------------------------
*/

->when(
    $request->filled('price_range'),
    function ($query) use ($request) {

        $priceRange = $request->input('price_range');

        if ($priceRange === 'under_2') {
            $query->where(function ($subQuery) {
                $subQuery
                    ->whereIn('price', ['under_2', '< ₹2 L', 'Under ₹2 Lakh'])
                    ->orWhere(function ($numQuery) {
                        $numQuery
                            ->whereRaw("price REGEXP '^[0-9.]+$'")
                            ->whereRaw("CAST(price AS DECIMAL(15,2)) > 0")
                            ->whereRaw("CAST(price AS DECIMAL(15,2)) < 200000");
                    });
            });
        }

        elseif ($priceRange === '2_10') {
            $query->where(function ($subQuery) {
                $subQuery
                    ->whereIn('price', ['2_10', '₹2-10 L', '₹2 Lakh - ₹10 Lakh'])
                    ->orWhere(function ($numQuery) {
                        $numQuery
                            ->whereRaw("price REGEXP '^[0-9.]+$'")
                            ->whereRaw("CAST(price AS DECIMAL(15,2)) >= 200000")
                            ->whereRaw("CAST(price AS DECIMAL(15,2)) <= 1000000");
                    });
            });
        }

        elseif ($priceRange === '10_25') {
            $query->where(function ($subQuery) {
                $subQuery
                    ->whereIn('price', ['10_25', '₹10-25 L', '₹10 Lakh - ₹25 Lakh'])
                    ->orWhere(function ($numQuery) {
                        $numQuery
                            ->whereRaw("price REGEXP '^[0-9.]+$'")
                            ->whereRaw("CAST(price AS DECIMAL(15,2)) > 1000000")
                            ->whereRaw("CAST(price AS DECIMAL(15,2)) <= 2500000");
                    });
            });
        }

        elseif ($priceRange === '25_plus') {
            $query->where(function ($subQuery) {
                $subQuery
                    ->whereIn('price', ['25_plus', '₹25 L +', 'Above ₹25 Lakh'])
                    ->orWhere(function ($numQuery) {
                        $numQuery
                            ->whereRaw("price REGEXP '^[0-9.]+$'")
                            ->whereRaw("CAST(price AS DECIMAL(15,2)) > 2500000");
                    });
            });
        }

        elseif ($priceRange === 'on_request') {
            $query->where(function ($subQuery) {
                $subQuery
                    ->whereNull('price')
                    ->orWhere('price', '')
                    ->orWhere('price', '0')
                    ->orWhereIn('price', ['on_request', 'On request', 'On Request']);
            });
        }
    }
)

/*
|--------------------------------------------------------------------------
| Asset Age filter (Based on Year Purchased)
|--------------------------------------------------------------------------
*/

->when(
    $request->filled('asset_age'),
    function ($query) use ($request) {

        $age = $request->input('asset_age');
        $currentYear = (int) date('Y'); // e.g. 2026

        if ($age === 'under_2') {

            // Less than 2 years old (Age = 0 or 1 yr; e.g. 2025, 2026 when current year is 2026)
            $query->where(
                'year_purchased',
                '>=',
                $currentYear - 1
            );

        }

        elseif ($age === '2_5') {

            // 2 to 5 years old (Age = 2, 3, 4, 5 yrs; e.g. 2021, 2022, 2023, 2024)
            $query->where(
                'year_purchased',
                '>=',
                $currentYear - 5
            )
            ->where(
                'year_purchased',
                '<=',
                $currentYear - 2
            );

        }

        elseif ($age === '5_8') {

            // 5 to 8 years old (Age = 6, 7, 8 yrs; e.g. 2018, 2019, 2020)
            $query->where(
                'year_purchased',
                '>=',
                $currentYear - 8
            )
            ->where(
                'year_purchased',
                '<',
                $currentYear - 5
            );

        }

        elseif ($age === '8_plus') {

            // 8+ years old (Age > 8 yrs; e.g. 2017 or earlier)
            $query->where(
                'year_purchased',
                '<',
                $currentYear - 8
            );

        }
    }
)

/*
|--------------------------------------------------------------------------
| Show filter
|--------------------------------------------------------------------------
*/

->when(
    $request->filled('show_filter'),
    function ($query) use ($request) {

        $showFilter = $request->input('show_filter');

        if ($showFilter === 'verified') {

            // Verified Only -> Documents Verified = 1
            $query->where('is_document_verified', 1);

        }

        elseif ($showFilter === 'inspection') {

            // Inspection Available -> Inspection Verified = 1
            $query->where('is_inspection_verified', 1);

        }

        elseif ($showFilter === 'bulk') {

            // Bulk / Packages -> ONLY when Sale Unit Type is 'Bulk Lot' or 'Package'
            $query->where(function ($subQuery) {
                $subQuery
                    ->whereIn('sale_unit_type', ['Bulk Lot', 'Package', 'bulk_lot', 'package'])
                    ->orWhereRaw("LOWER(TRIM(sale_unit_type)) IN ('bulk lot', 'package')");
            });

        }
    }
)
            ->latest()
            ->paginate(9)
            ->withQueryString();
            
            if ($request->header('X-Asset-Filter') === '1') {

            $cardsHtml = view(
                'frontend.assets.partials.asset-list',
                compact('assetListings')
            )->render();
        
            return response()->json([
                'html' => $cardsHtml,
                'count' => $assetListings->total(),
                'pagination' => $assetListings->links()->render(),
            ]);
        }

        return view(
            'frontend.assets.index',
           compact(
            'assetListings',
            'assetListingTypes',
            'assetCategories',
            'assetSubcategories',
            'assetTypes',
            'assetLabels',
            'states',
            'districts',
            'assetRegistration',
            'isAssetRoleEligible'
        )
        );
    }

    /**
     * Display package deals subpage.
     */
    public function packageDeals(Request $request)
    {
        $assetListingTypes = AssetListingType::where('status', true)->orderBy('sort_order')->orderBy('name')->get();
        $assetCategories = AssetCategory::where('status', true)->orderBy('name')->get();
        $assetSubcategories = AssetSubcategory::where('status', true)->orderBy('name')->get();
        $assetTypes = AssetType::where('status', true)->orderBy('name')->get();
        $assetLabels = Label::where('status', true)->whereIn('applies_to', ['asset', 'both'])->orderBy('name')->get();
        $states = State::where('status', true)->orderBy('name')->get();
        $districts = collect();

        $assetListings = AssetListing::with([
                'listingType', 'category', 'subcategory', 'assetType', 'detail', 'labels', 'district', 'stateRelation'
            ])
            ->where('status', true)
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('frontend.assets.package-deals', compact(
            'assetListings',
            'assetListingTypes',
            'assetCategories',
            'assetSubcategories',
            'assetTypes',
            'assetLabels',
            'states',
            'districts'
        ));
    }

    /**
     * Display project matcher page.
     */
    public function projectMatcher()
    {
        $assetListings = AssetListing::with([
            'listingType',
            'category',
            'subcategory',
            'assetType',
            'detail',
            'labels',
            'district',
            'stateRelation'
        ])
        ->where('status', true)
        ->latest()
        ->paginate(9);

        return view('frontend.assets.partials.project-matcher.index', compact('assetListings'));
    }

    /**
     * Display verification & inspection page.
     */
    public function verificationInspection()
    {
        return view('frontend.assets.partials.verification-inspection.index');
    }
}