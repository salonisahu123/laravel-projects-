<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\PropertyCategory;
use App\Models\PropertyListing;
use App\Models\PropertyTheme;
use App\Models\Label;
use App\Models\District;
use App\Models\State;
use App\Models\PropertyDealModel;
use App\Models\PropertyRegistration;
use Illuminate\Http\Request;

class PropertyMarketplaceController extends Controller
{
    /**
     * Display active properties on frontend marketplace.
     */
    public function index(Request $request)
    {
        $propertyCategories = PropertyCategory::query()
            ->where('status', true)
            ->orderBy('name')
            ->get();

        $states = State::query()
            ->where('status', true)
            ->whereNotNull('lgd_code')
            ->orderBy('name')
            ->get();
            
            
            
       $propertyThemes = PropertyTheme::query()
            ->where('status', true)
            ->orderBy('name')
            ->get();
            
            $propertyDealModels = PropertyDealModel::query()
            ->active()
            ->ordered()
            ->get();
            
            $propertyLabels = Label::where('applies_to', 'property')
            ->where('status', true)
            ->orderBy('name')
            ->get();

        $propertyListings = PropertyListing::query()
            ->with([
                'category',
                'theme',
                'stateRelation',
                'district',
                'features',
                'labels',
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
                    $search = trim($request->input('search'));

                    $query->where(function ($subQuery) use ($search) {
                        $subQuery
                            ->where(
                                'property_title',
                                'like',
                                '%' . $search . '%'
                            )
                            ->orWhere(
                                'listing_type',
                                'like',
                                '%' . $search . '%'
                            )
                            ->orWhere(
                                'city',
                                'like',
                                '%' . $search . '%'
                            )
                            ->orWhere(
                                'description',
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
                                'theme',
                                function ($themeQuery) use ($search) {
                                    $themeQuery->where(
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
                            );
                    });
                }
            )

            /*
            |--------------------------------------------------------------------------
            | Category filter
            |--------------------------------------------------------------------------
            */

            ->when(
                $request->filled('property_category_id'),
                function ($query) use ($request) {
                    $query->where(
                        'property_category_id',
                        $request->input('property_category_id')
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
            | Deal Model filter
            |--------------------------------------------------------------------------
            */
            
            ->when(
                $request->filled('deal_model'),
                function ($query) use ($request) {
                    $query->where(
                        'deal_model',
                        $request->input('deal_model')
                    );
                }
            )
            
            /*
            |--------------------------------------------------------------------------
            | Budget filter
            |--------------------------------------------------------------------------
            */
            
            ->when(
                $request->filled('budget'),
                function ($query) use ($request) {
            
                    $query->where(
                        'indicative_deal_band',
                        $request->input('budget')
                    );
            
                }
            )
            
            /*
            |--------------------------------------------------------------------------
            | Size filter
            |--------------------------------------------------------------------------
            */
            
            ->when(
                $request->filled('size'),
                function ($query) use ($request) {
            
                    $size = $request->input('size');
            
                    if ($size === 'up_to_20') {
            
                        $query->whereRaw("
                            CAST(
                                REGEXP_SUBSTR(keys_or_land_area, '[0-9]+')
                                AS UNSIGNED
                            ) <= 20
                        ");
            
                    } elseif ($size === '21_50') {
            
                        $query->whereRaw("
                            CAST(
                                REGEXP_SUBSTR(keys_or_land_area, '[0-9]+')
                                AS UNSIGNED
                            ) BETWEEN 21 AND 50
                        ");
            
                    } elseif ($size === '51_100') {
            
                        $query->whereRaw("
                            CAST(
                                REGEXP_SUBSTR(keys_or_land_area, '[0-9]+')
                                AS UNSIGNED
                            ) BETWEEN 51 AND 100
                        ");
            
                    } elseif ($size === '100_plus') {
            
                        $query->whereRaw("
                            CAST(
                                REGEXP_SUBSTR(keys_or_land_area, '[0-9]+')
                                AS UNSIGNED
                            ) > 100
                        ");
            
                    } elseif ($size === 'land_asset') {
            
                        $query->where(function ($subQuery) {
            
                            $subQuery
                                ->where('keys_or_land_area', 'like', '%land%')
                                ->orWhere('keys_or_land_area', 'like', '%asset%')
                                ->orWhere('keys_or_land_area', 'like', '%acre%');
            
                        });
            
                    }
                }
            )
            
            /*
            |--------------------------------------------------------------------------
            | Theme filter
            |--------------------------------------------------------------------------
            */
            
            ->when(
                $request->filled('theme'),
                function ($query) use ($request) {
            
                    $theme = $request->input('theme');
            
                    if ($theme !== 'All') {
                        $query->whereHas(
                            'theme',
                            function ($themeQuery) use ($theme) {
                                $themeQuery->where('name', $theme);
                            }
                        );
                    }
                }
            )
            
            /*
            |--------------------------------------------------------------------------
            | Verification filter
            |--------------------------------------------------------------------------
            */
            
            ->when(
                $request->filled('verification'),
                function ($query) use ($request) {
            
                    $verification = $request->input('verification');
            
                    if ($verification === 'Owner+') {
                        $query->where('is_owner_verified', true);
                    }
            
                    if ($verification === 'Documents+') {
                        $query->where('is_document_verified', true);
                    }
            
                    if ($verification === 'Insight Verified') {
                        $query->where('is_insight_verified', true);
                    }
                }
            )

            /*
            |--------------------------------------------------------------------------
            | Confidentiality filter
            |--------------------------------------------------------------------------
            */
            
            ->when(
                $request->filled('confidentiality'),
                function ($query) use ($request) {
            
                    $confidentiality = $request->input('confidentiality');
            
                    if ($confidentiality === 'Public') {
                        $query->where(function ($subQuery) {
                            $subQuery
                                ->where('confidentiality_level', 'L1 — Public')
                                ->orWhere('confidentiality_level', 'like', '%L1%')
                                ->orWhere('confidentiality_level', 'like', '%public%')
                                ->orWhere('public_preview_allowed', true);
                        });
                    }

                    elseif ($confidentiality === 'Off-market') {
                        $query->where(function ($subQuery) {
                            $subQuery
                                ->whereIn('confidentiality_level', [
                                    'L2 — Verified Buyer',
                                    'L3 — NDA Required',
                                    'Off-market',
                                ])
                                ->orWhere('confidentiality_level', 'like', '%L2%')
                                ->orWhere('confidentiality_level', 'like', '%L3%')
                                ->orWhere('confidentiality_level', 'like', '%off-market%')
                                ->orWhere('confidentiality_level', 'like', '%confidential%')
                                ->orWhere('is_nda_required', true)
                                ->orWhere('public_preview_allowed', false);
                        });
                    }
                }
            )
            
            

            ->latest()
            ->paginate(9)
            ->withQueryString();
            
            $propertyRegistration = null;

if (auth()->check()) {
    $propertyRegistration = PropertyRegistration::where(
        'auth_id',
        auth()->id()
    )
        ->latest()
        ->first();

    if (!$propertyRegistration) {
        $assetReg = \App\Models\AssetRegistration::where(
            'auth_id',
            auth()->id()
        )
            ->latest()
            ->first();

        if ($assetReg) {
            $propertyRegistration = (object) [
                'state_id' => $assetReg->state_id,
                'district_id' => $assetReg->district_id,
                'city' => $assetReg->city,
            ];
        }
    }
}

$districts = collect();

if ($propertyRegistration?->state_id) {
    $districts = District::query()
        ->where('state_id', $propertyRegistration->state_id)
        ->where('status', true)
        ->orderBy('name')
        ->get();
}
            
$listingRole = null;
$isPropertyRoleEligible = false;

if (auth()->check()) {
    $user = auth()->user();

    $isSuperAdmin = $user->roles()
        ->where('roles.status', true)
        ->where('roles.slug', 'super-admin')
        ->exists();

    $propReg = PropertyRegistration::where('auth_id', $user->id)
        ->latest()
        ->first();

    if ($isSuperAdmin) {
        $isPropertyRoleEligible = true;
        $listingRole = 'Owner';
    } elseif ($propReg) {
        $isPropertyRoleEligible = true;
        $listingRole = match ($propReg->registration_type ?? '') {
            'property_owner' => 'Owner',
            'property_buyer' => 'Buyer',
            'property_broker' => 'Broker',
            'property_consultant' => 'Consultant',
            'hotel_operator' => 'Operator',
            'hotel_developer' => 'Developer',
            'investor' => 'Investor',
            'landowner' => 'Landowner',
            default => 'Owner',
        };
    } else {
        $isPropertyRoleEligible = false;
    }
}

if ($request->ajax()) {

    $cardsHtml = view(
        'frontend.property.partials.opportunity-list',
        compact('propertyListings')
    )->render();

    return response()->json([
        'html' => $cardsHtml,
        'count' => $propertyListings->total(),
        'pagination' => $propertyListings->links()->render(),
    ]);   
}

            return view(
                'frontend.property.index',
                compact(
                    'propertyListings',
                    'propertyCategories',
                    'states',
                    'listingRole',
                    'isPropertyRoleEligible',
                    'propertyThemes',
                    'propertyDealModels',
                    'propertyLabels',
                    'propertyRegistration',
                    'districts',
                )
            );
    }
    
    public function getDistricts($state)
{
    $districts = District::query()
        ->where('state_id', $state)
        ->where('status', true)
        ->orderBy('name')
        ->get([
            'id',
            'name',
        ]);

    return response()->json([
        'success' => true,
        'districts' => $districts,
    ]);
}
}