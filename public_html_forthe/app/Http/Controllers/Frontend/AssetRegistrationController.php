<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AssetCategory;
use App\Models\AssetRegistration;
use App\Models\AssetSubcategory;
use App\Models\AssetType;
use App\Models\District;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Role;
use App\Models\User;
use App\Models\AssetSeller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AssetRegistrationController extends Controller
{
    /**
     * Show public asset registration form.
     */
    public function index()
    {
        $assetCategories = AssetCategory::where('status', true)
            ->orderBy('name')
            ->get();

        $assetSubcategories = AssetSubcategory::where('status', true)
            ->orderBy('name')
            ->get();

        $assetTypes = AssetType::where('status', true)
            ->orderBy('name')
            ->get();

        $states = State::where('status', true)
            ->orderBy('name')
            ->get();

        $districts = collect();

        if (old('state_id')) {
            $districts = District::where('state_id', old('state_id'))
                ->orderBy('name')
                ->get();
        }

        return view(
            'frontend.asset-registration.index',
            compact(
                'assetCategories',
                'assetSubcategories',
                'assetTypes',
                'states',
                'districts'
            )
        );
    }

      /**
     * Save every registration as a new row.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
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
    
            'mobile' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    $digitsOnly = preg_replace('/\D/', '', $value);
                    if (strlen($digitsOnly) < 7) {
                        $fail('Please enter a valid mobile number.');
                    }
                    if (strlen($digitsOnly) > 15) {
                        $fail('Mobile number is too long.');
                    }
                },
            ],
    
            'company_name' => [
                'nullable',
                'string',
                'max:200',
            ],
    
            'registration_type' => [
                'required',
                Rule::in([
                    'asset_seller',
                    'asset_buyer',
                    'asset_dealer',
                    'asset_consultant',
                    'hotel_owner',
                    'hotel_operator',
                ]),
            ],
    
            'asset_category_id' => [
                'nullable',
                'integer',
                Rule::exists('asset_categories', 'id')
                    ->where(
                        fn ($query) => $query->where('status', true)
                    ),
            ],
    
            'asset_subcategory_id' => [
                'nullable',
                'integer',
                Rule::exists('asset_subcategories', 'id')
                    ->where(
                        fn ($query) => $query
                            ->where(
                                'asset_category_id',
                                $request->asset_category_id
                            )
                            ->where('status', true)
                    ),
            ],
    
            'asset_type_id' => [
                'nullable',
                'integer',
                Rule::exists('asset_types', 'id')
                    ->where(
                        fn ($query) => $query->where('status', true)
                    ),
            ],
    
            'state_id' => [
                'required',
                'integer',
                Rule::exists('states', 'id')
                    ->where(
                        fn ($query) => $query->where('status', true)
                    ),
            ],
    
            'district_id' => [
                'required',
                'integer',
                Rule::exists('districts', 'id')
                    ->where(
                        fn ($query) => $query->where(
                            'state_id',
                            $request->state_id
                        )
                    ),
            ],
    
            'city' => [
                'nullable',
                'string',
                'max:150',
            ],
    
            'asset_name' => [
                'nullable',
                'string',
                'max:200',
            ],
    
            'quantity_requirement' => [
                'nullable',
                'string',
                'max:150',
            ],
    
            'message' => [
                'nullable',
                'string',
                'max:3000',
            ],
        ]);
    
        $roleSlugMap = [
            'asset_seller' => 'asset-seller',
            'asset_buyer' => 'asset-buyer',
            'asset_dealer' => 'asset-dealer',
            'asset_consultant' => 'procurement-consultant',
            'hotel_owner' => 'property-owner',
            'hotel_operator' => 'hotel-operator',
        ];
    
        DB::transaction(function () use (
            $validated,
            $roleSlugMap
        ) {
            /*
             * Create login account.
             */
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make(
                    $validated['password']
                ),
                'status' => false,
            ]);
    
            /*
             * Find selected role.
             */
            $roleSlug = $roleSlugMap[
                $validated['registration_type']
            ];
    
            $role = Role::where('slug', $roleSlug)
                ->where('status', true)
                ->firstOrFail();
    
            /*
             * Assign role to user.
             */
            DB::table('user_roles')->insert([
                'user_id' => $user->id,
                'role_id' => $role->id,
                'status' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
    
            /*
             * Save asset registration.
             */
            AssetRegistration::create([
                'auth_id' => $user->id,
    
                'name' => $validated['name'],
                'email' => $validated['email'],
                'mobile' => $validated['mobile'],
    
                'company_name' =>
                    $validated['company_name'] ?? null,
    
                'registration_type' =>
                    $validated['registration_type'],
    
                'asset_category_id' =>
                    $validated['asset_category_id'] ?? null,
    
                'asset_subcategory_id' =>
                    $validated['asset_subcategory_id'] ?? null,
    
                'asset_type_id' =>
                    $validated['asset_type_id'] ?? null,
    
                'state_id' => $validated['state_id'],
                'district_id' => $validated['district_id'],
    
                'city' =>
                    $validated['city'] ?? null,
    
                'asset_name' =>
                    $validated['asset_name'] ?? null,
    
                'quantity_requirement' =>
                    $validated['quantity_requirement'] ?? null,
    
                'message' =>
                    $validated['message'] ?? null,
    
                'review_status' => 'new',
                'status' => false,
            ]);
            
            if ($validated['registration_type'] === 'asset_seller') {
    $assetCategory = AssetCategory::find(
        $validated['asset_category_id'] ?? null
    );

    $state = State::find(
        $validated['state_id']
    );

    $nameParts = explode(
        ' ',
        trim($validated['name']),
        2
    );

    AssetSeller::updateOrCreate(
        [
            'auth_id' => $user->id,
        ],
        [
            'first_name' =>
                $nameParts[0] ?? $validated['name'],

            'last_name' =>
                $nameParts[1] ?? null,

            'email' =>
                $validated['email'],

            'mobile' =>
                $validated['mobile'],

            'company_name' =>
                $validated['company_name'] ?? null,

            'asset_category' =>
                $assetCategory?->name,

            'city' =>
                $validated['city'] ?? null,

            'state' =>
                $state?->name,

            'status' => false,
        ]
    );
}
        });
    
        return redirect()
            ->route('frontend.asset.registration')
            ->with(
                'success',
                'Registration submitted successfully. You can login after admin approval.'
            );
    }

    /**
     * Load dependent districts.
     */
    public function getDistricts(State $state)
    {
        $districts = District::where('state_id', $state->id)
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
}