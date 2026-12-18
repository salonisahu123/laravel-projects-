<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\PropertyInterest;
use App\Models\RiBudgetRange;
use App\Models\RiFundingStatus;
use App\Models\RiHospitalityExperience;
use App\Models\RiHotelType;
use App\Models\RiKeysRange;
use App\Models\RiLookingFor;
use App\Models\RiOpportunityCluster;
use App\Models\RiRoleType;
use App\Models\RiSeriousnessLevel;
use App\Models\RiTimeline;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterInterestController extends Controller
{
    /**
     * Display the Register Interest page with dynamic master dropdown data.
     */
    public function index()
    {
        $states = State::where('status', true)->orderBy('name')->get();
        $roleTypes = RiRoleType::where('status', true)->orderBy('title')->get();
        $lookingFors = RiLookingFor::where('status', true)->orderBy('title')->get();
        $opportunityClusters = RiOpportunityCluster::where('status', true)->orderBy('title')->get();
        $hotelTypes = RiHotelType::where('status', true)->orderBy('title')->get();
        $keysRanges = RiKeysRange::where('status', true)->get();
        $budgetRanges = RiBudgetRange::where('status', true)->get();
        $hospitalityExperiences = RiHospitalityExperience::where('status', true)->orderBy('title')->get();
        $timelines = RiTimeline::where('status', true)->get();
        $fundingStatuses = RiFundingStatus::where('status', true)->get();
        $seriousnessLevels = RiSeriousnessLevel::where('status', true)->get();

        return view('frontend.property.partials.register-interest.index', compact(
            'states',
            'roleTypes',
            'lookingFors',
            'opportunityClusters',
            'hotelTypes',
            'keysRanges',
            'budgetRanges',
            'hospitalityExperiences',
            'timelines',
            'fundingStatuses',
            'seriousnessLevels'
        ));
    }

    /**
     * AJAX endpoint to load active districts for a specific state.
     */
    public function getDistricts(State $state)
    {
        $districts = District::where('state_id', $state->id)
            ->where('status', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json([
            'status' => true,
            'districts' => $districts,
        ]);
    }

    /**
     * Store the submitted property interest form with 10-digit mobile validation.
     */
    public function store(Request $request)
    {
        $request->validate([
            // Step 1: Who you are
            'name' => 'required|string|min:2|max:150',
            'company_name' => 'nullable|string|max:200',
            'role_type' => 'required|exists:ri_role_types,id',
            'mobile' => ['required', 'regex:/^[0-9]{10}$/'],
            'email' => 'required|email|max:150',

            // Step 2: What you're looking for
            'looking_for' => 'required|array|min:1',
            'opportunity_cluster' => 'required|array|min:1',
            'preferred_state_id' => 'required|exists:states,id',
            'preferred_district_id' => 'required|exists:districts,id',
            'city' => 'nullable|string|max:150',
            'hotel_type' => 'nullable|array',
            'keys_range' => 'nullable|array',
            'budget_range' => 'nullable|array',

            // Step 3: Readiness
            'hospitality_experience' => 'required|exists:ri_hospitality_experiences,id',
            'hotels_owned' => 'nullable|string|max:255',
            'timeline' => 'required|exists:ri_timelines,id',
            'funding_status' => 'required|exists:ri_funding_statuses,id',
            'nda_willingness' => 'nullable|string|max:50',
            'advisor_support' => 'nullable|string|max:50',
            'seriousness_level' => 'required|exists:ri_seriousness_levels,id',
            'notes' => 'nullable|string|max:3000',
        ], [
            'name.min' => 'Name must be at least 2 characters long.',
            'mobile.regex' => 'Please enter a valid 10-digit mobile number.',
            'email.email' => 'Please enter a valid email address.',
            'looking_for.required' => 'Please select at least one option for Looking for.',
            'opportunity_cluster.required' => 'Please select at least one option for Opportunity cluster.',
            'preferred_state_id.required' => 'Please select a preferred state.',
            'preferred_district_id.required' => 'Please select a preferred district.',
        ]);

        $stringify = function ($val) {
            if (is_array($val)) {
                return implode(', ', array_filter($val));
            }
            return $val !== null ? (string) $val : null;
        };

        $data = [
            'name' => $request->name,
            'company_name' => $request->company_name,
            'role_type' => $stringify($request->role_type),
            'mobile' => $request->mobile,
            'email' => $request->email,
            'city' => $request->city,
            'state_id' => $request->preferred_state_id ? (int) $request->preferred_state_id : null,
            'looking_for' => $stringify($request->looking_for),
            'opportunity_cluster' => $stringify($request->opportunity_cluster),
            'preferred_state_id' => $request->preferred_state_id ? (int) $request->preferred_state_id : null,
            'preferred_district_id' => $request->preferred_district_id ? (int) $request->preferred_district_id : null,
            'hotel_type' => $stringify($request->hotel_type),
            'keys_range' => $stringify($request->keys_range),
            'deal_model_interest' => null,
            'budget_range' => $stringify($request->budget_range),
            'hospitality_experience' => $stringify($request->hospitality_experience),
            'hotels_owned' => $request->hotels_owned,
            'timeline' => $stringify($request->timeline),
            'funding_status' => $stringify($request->funding_status),
            'nda_willingness' => $request->nda_willingness,
            'advisor_support' => $request->advisor_support,
            'seriousness_level' => $stringify($request->seriousness_level),
            'notes' => $request->notes,
            'auth_id' => Auth::check() ? Auth::id() : null,
            'review_status' => 'new',
            'status' => true,
        ];

        PropertyInterest::create($data);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => true,
                'message' => 'Your interest has been registered successfully! We will contact you when a matching opportunity arises.',
            ]);
        }

        return redirect()
            ->route('register-interest')
            ->with('success', 'Your interest has been registered successfully! We will contact you when a matching opportunity arises.');
    }
}
