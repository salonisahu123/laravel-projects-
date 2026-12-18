<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AssetBuyInterest;
use App\Models\District;
use App\Models\LtbBudgetRange;
use App\Models\LtbCategoryFamily;
use App\Models\LtbCondition;
use App\Models\LtbKeysRange;
use App\Models\LtbProjectType;
use App\Models\LtbTimeline;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LookingToBuyController extends Controller
{
    /**
     * Display Looking to Buy form with dynamic master dropdown data.
     */
    public function index()
    {
        $categoryFamilies = LtbCategoryFamily::where('status', true)->orderBy('name')->get();
        $conditions = LtbCondition::where('status', true)->orderBy('name')->get();
        $projectTypes = LtbProjectType::where('status', true)->orderBy('name')->get();
        $keysRanges = LtbKeysRange::where('status', true)->get();
        $states = State::where('status', true)->orderBy('name')->get();
        $budgetRanges = LtbBudgetRange::where('status', true)->get();
        $timelines = LtbTimeline::where('status', true)->get();

        return view('frontend.assets.partials.looking-to-buy.index', compact(
            'categoryFamilies',
            'conditions',
            'projectTypes',
            'keysRanges',
            'states',
            'budgetRanges',
            'timelines'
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
     * Store the submitted buying interest form.
     */
    public function store(Request $request)
    {
        $request->validate([
            // Step 1: What you need
            'category_family' => 'required|array|min:1',
            'specific_item' => 'nullable|string|max:255',
            'condition' => 'required|array|min:1',

            // Step 2: Your project & location
            'project_type' => 'required',
            'keys' => 'required',
            'state_id' => 'required|exists:states,id',
            'district_id' => 'required|exists:districts,id',
            'city' => 'nullable|string|max:150',

            // Step 3: Budget, contact & alerts
            'budget' => 'required',
            'timeline' => 'required',
            'transport' => 'nullable|string|max:50',
            'alert' => 'nullable|string|max:100',
            'name' => 'required|string|min:2|max:150',
            'mobile' => ['required', 'regex:/^[0-9]{10}$/'],
            'email' => 'required|email|max:150',
        ], [
            'category_family.required' => 'Please select at least one Category family.',
            'condition.required' => 'Please select at least one Preferred condition.',
            'project_type.required' => 'Please select a Project Type.',
            'keys.required' => 'Please select Size (Keys).',
            'state_id.required' => 'Please select a State.',
            'district_id.required' => 'Please select a District.',
            'budget.required' => 'Please select a Budget Range.',
            'timeline.required' => 'Please select a Timeline.',
            'name.required' => 'Please enter your name.',
            'name.min' => 'Name must be at least 2 characters long.',
            'mobile.required' => 'Please enter your mobile number.',
            'mobile.regex' => 'Please enter a valid 10-digit mobile number.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
        ]);

        $stringify = function ($val) {
            if (is_array($val)) {
                return implode(', ', array_filter($val));
            }
            return $val !== null ? (string) $val : null;
        };

        $data = [
            'auth_id' => Auth::check() ? Auth::id() : null,
            'category_family' => $stringify($request->category_family),
            'specific_item' => $request->specific_item,
            'condition' => $stringify($request->condition),
            'project_type' => $stringify($request->project_type),
            'keys' => $stringify($request->keys),
            'state_id' => $request->state_id ? (int) $request->state_id : null,
            'district_id' => $request->district_id ? (int) $request->district_id : null,
            'city' => $request->city,
            'budget' => $stringify($request->budget),
            'timeline' => $stringify($request->timeline),
            'transport' => $request->transport,
            'alert' => $request->alert,
            'name' => $request->name,
            'mobile' => $request->mobile,
            'email' => $request->email,
            'review_status' => 'new',
            'status' => true,
        ];

        AssetBuyInterest::create($data);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => true,
                'message' => 'Your buying request has been submitted successfully! Our team will contact you with matching assets.',
            ]);
        }

        return redirect()
            ->route('looking-to-buy')
            ->with('success', 'Your buying request has been submitted successfully! Our team will contact you with matching assets.');
    }
}
