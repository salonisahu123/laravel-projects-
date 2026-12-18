<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\PropertyCategory;
use App\Models\PropertyRegistration;
use App\Models\Role;
use App\Models\State;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\PropertyConsultant;

class PropertyRegistrationController extends Controller
{
    /**
     * Show public property registration form.
     */
    public function index()
    {
        $propertyCategories = PropertyCategory::where('status', true)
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
            'frontend.property-registration.index',
            compact(
                'propertyCategories',
                'states',
                'districts'
            )
        );
    }

/**
 * Store every public registration as a new row.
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
                'property_owner',
                'property_buyer',
                'property_broker',
                'property_consultant',
                'hotel_operator',
                'hotel_developer',
                'investor',
            ]),
        ],

        'property_category_id' => [
            'nullable',
            'integer',
            Rule::exists('property_categories', 'id')
                ->where(
                    fn ($query) => $query->where('status', true)
                ),
        ],

        'property_name' => [
            'nullable',
            'string',
            'max:200',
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

        'message' => [
            'nullable',
            'string',
            'max:3000',
        ],
    ]);

    $roleSlugMap = [
        'property_owner' => 'property-owner',
        'property_buyer' => 'property-buyer',
        'property_broker' => 'property-broker',
        'property_consultant' => 'property-consultant',
        'hotel_operator' => 'hotel-operator',
        'hotel_developer' => 'hotel-developer',
        'investor' => 'investor',
    ];

    DB::transaction(function () use (
        $validated,
        $roleSlugMap
    ) {
        /*
         * Create login user.
         */
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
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
            'status' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        /*
         * Save property registration.
         */
        PropertyRegistration::create([
            'auth_id' => $user->id,

            'name' => $validated['name'],
            'email' => $validated['email'],
            'mobile' => $validated['mobile'],

            'company_name' =>
                $validated['company_name'] ?? null,

            'registration_type' =>
                $validated['registration_type'],

            'property_category_id' =>
                $validated['property_category_id'] ?? null,

            'property_name' =>
                $validated['property_name'] ?? null,

            'state_id' => $validated['state_id'],
            'district_id' => $validated['district_id'],

            'city' =>
                $validated['city'] ?? null,

            'message' =>
                $validated['message'] ?? null,

            'review_status' => 'new',
            'status' => false,
        ]);

        /*
         * Create consultant profile only when
         * registration type is Property Consultant.
         */
        if (
            $validated['registration_type']
            === 'property_consultant'
        ) {
            $nameParts = preg_split(
                '/\s+/',
                trim($validated['name']),
                2
            );

            PropertyConsultant::create([
                'auth_id' => $user->id,

                'first_name' =>
                    $nameParts[0] ?? $validated['name'],

                'last_name' =>
                    $nameParts[1] ?? null,

                'email' => $validated['email'],
                'mobile' => $validated['mobile'],

                'company_name' =>
                    $validated['company_name'] ?? null,

                'specialization' => null,

                'city' =>
                    $validated['city'] ?? null,

                'state' =>
                    State::find($validated['state_id'])?->name,

                'status' => false,
            ]);
        }
    });

    return redirect()
        ->route('frontend.property.registration')
        ->with(
            'success',
            'Registration submitted successfully. You can login after admin approval.'
        );
}

    /**
     * Load dependent districts by selected state.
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