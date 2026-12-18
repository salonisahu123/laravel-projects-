<?php
namespace App\Http\Controllers\Setup\Attendance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Shift;
use App\Models\ShiftPolicy;
use Carbon\Carbon;

class ShiftController extends Controller
{
    protected function getActiveBusinessId()
    {
        return session('current_business_id') 
            ?? session('active_business_id') 
            ?? (Auth::check() ? (Auth::user()->active_business_id ?? Auth::user()->business_id) : 7);
    }

    public function index()
    {
        $businessId = $this->getActiveBusinessId();
        $shifts = Shift::where('business_id', $businessId)
            ->orderBy('id', 'asc')
            ->get();

        return view(
            'admin.setup.attandance.work-shift.index',
            compact('shifts')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'code'=>'required',
            'name'=>'required',
            'start_time'=>'required'
        ]);

        $businessId = $this->getActiveBusinessId();
        $start = Carbon::parse($request->start_time);

        $end = $start->copy()
            ->addHours($request->duration_hours)
            ->addMinutes($request->duration_minutes);

        Shift::create([

            'user_id'=>Auth::id(),
            'business_id'=>$businessId,

            'code'=>$request->code,
            'name'=>$request->name,

            'start_time'=>$request->start_time,

            'duration_hours'=>$request->duration_hours,
            'duration_minutes'=>$request->duration_minutes,

            'end_time'=>$end->format('H:i:s'),

            'payable_hours'=>$request->payable_hours,
            'payable_minutes'=>$request->payable_minutes,

            'shift_type' => $request->shift_type ?? 'General',
            'break_time_minutes' => $request->break_time_minutes ?? 0,
            'grace_time_minutes' => $request->grace_time_minutes ?? 0,
            'min_working_hours' => $request->min_working_hours ?? 0,
            'max_working_hours' => $request->max_working_hours ?? 0,
            'color' => $request->color ?? '#556ee6',
            'status' => $request->status ?? 'active',

            'is_default'=>$request->has('is_default')
        ]);

        return back()->with(
            'success',
            'Shift Created Successfully.'
        );
    }

    public function update(Request $request,$id)
    {
        $shift = Shift::findOrFail($id);

        $start = Carbon::parse($request->start_time);

        $end = $start->copy()
            ->addHours($request->duration_hours)
            ->addMinutes($request->duration_minutes);

        $shift->update([

            'code'=>$request->code,
            'name'=>$request->name,

            'start_time'=>$request->start_time,

            'duration_hours'=>$request->duration_hours,
            'duration_minutes'=>$request->duration_minutes,

            'end_time'=>$end->format('H:i:s'),

            'payable_hours'=>$request->payable_hours,
            'payable_minutes'=>$request->payable_minutes,

            'shift_type' => $request->shift_type ?? 'General',
            'break_time_minutes' => $request->break_time_minutes ?? 0,
            'grace_time_minutes' => $request->grace_time_minutes ?? 0,
            'min_working_hours' => $request->min_working_hours ?? 0,
            'max_working_hours' => $request->max_working_hours ?? 0,
            'color' => $request->color ?? '#556ee6',
            'status' => $request->status ?? 'active',

            'is_default'=>$request->has('is_default')
        ]);

        return back()->with(
            'success',
            'Shift Updated Successfully.'
        );
    }

    public function destroy($id)
    {
        try {
            $businessId = $this->getActiveBusinessId();
            $shift = Shift::where('business_id', $businessId)->findOrFail($id);

            // Check if shift is assigned in any shift policies
            $isUsedInPolicy = ShiftPolicy::where('business_id', $businessId)
                ->where(function($q) use ($shift) {
                    $q->where('default_shift_id', $shift->id)
                      ->orWhere('monday_shift_id', $shift->id)
                      ->orWhere('tuesday_shift_id', $shift->id)
                      ->orWhere('wednesday_shift_id', $shift->id)
                      ->orWhere('thursday_shift_id', $shift->id)
                      ->orWhere('friday_shift_id', $shift->id)
                      ->orWhere('saturday_shift_id', $shift->id)
                      ->orWhere('sunday_shift_id', $shift->id);
                })->count();

            if ($isUsedInPolicy > 0) {
                return back()->with('error', "Cannot delete shift '{$shift->shift_name}' because it is configured in {$isUsedInPolicy} shift policy(ies).");
            }

            $shift->delete();

            return back()->with('success', 'Shift Deleted Successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Cannot delete shift because attendance records or policies depend on it.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete shift: ' . $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Shift Policies
    |--------------------------------------------------------------------------
    */

    public function policyIndex(Request $request, $id = null)
    {
        $businessId = Auth::user()->active_business_id;

        $policies = ShiftPolicy::where('business_id', $businessId)
            ->with(['defaultShift', 'mondayShift', 'tuesdayShift', 'wednesdayShift', 'thursdayShift', 'fridayShift', 'saturdayShift', 'sundayShift'])
            ->latest()
            ->get();

        $shifts = Shift::where('business_id', $businessId)->get();

        $editPolicy = null;
        if ($id) {
            $editPolicy = ShiftPolicy::where('business_id', $businessId)
                ->findOrFail($id);
        }

        return view('admin.setup.attandance.shift-policy.index', compact('policies', 'shifts', 'editPolicy'));
    }

    public function policyStore(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
        ]);

        ShiftPolicy::create([
            'user_id' => Auth::id(),
            'business_id' => Auth::user()->active_business_id,
            'name' => $request->name,
            'description' => $request->description,
            'is_default' => $request->has('is_default'),
            'default_shift_id' => $request->default_shift_id,
            'monday_shift_id' => $request->monday_shift_id,
            'tuesday_shift_id' => $request->tuesday_shift_id,
            'wednesday_shift_id' => $request->wednesday_shift_id,
            'thursday_shift_id' => $request->thursday_shift_id,
            'friday_shift_id' => $request->friday_shift_id,
            'saturday_shift_id' => $request->saturday_shift_id,
            'sunday_shift_id' => $request->sunday_shift_id,
        ]);

        return redirect()->route('shift-policies.index')
            ->with('success', 'Shift Policy Created Successfully.');
    }

    public function policyUpdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:255',
        ]);

        $policy = ShiftPolicy::where('business_id', Auth::user()->active_business_id)
            ->findOrFail($id);

        $policy->update([
            'name' => $request->name,
            'description' => $request->description,
            'is_default' => $request->has('is_default'),
            'default_shift_id' => $request->default_shift_id,
            'monday_shift_id' => $request->monday_shift_id,
            'tuesday_shift_id' => $request->tuesday_shift_id,
            'wednesday_shift_id' => $request->wednesday_shift_id,
            'thursday_shift_id' => $request->thursday_shift_id,
            'friday_shift_id' => $request->friday_shift_id,
            'saturday_shift_id' => $request->saturday_shift_id,
            'sunday_shift_id' => $request->sunday_shift_id,
        ]);

        return redirect()->route('shift-policies.index')
            ->with('success', 'Shift Policy Updated Successfully.');
    }

    public function policyDestroy($id)
    {
        try {
            $policy = ShiftPolicy::where('business_id', Auth::user()->active_business_id)
                ->findOrFail($id);

            // Check if assigned in employee_policies
            $linkedCount = \App\Models\EmployeePolicy::where('shift_policy_id', $policy->id)->count();
            if ($linkedCount > 0) {
                return redirect()->route('shift-policies.index')
                    ->with('error', "Cannot delete policy '{$policy->name}' because it is assigned to {$linkedCount} employee policy record(s).");
            }

            $policy->delete();

            return redirect()->route('shift-policies.index')
                ->with('success', 'Shift Policy Deleted Successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('shift-policies.index')
                ->with('error', 'Cannot delete this Shift Policy because employee records depend on it.');
        } catch (\Exception $e) {
            return redirect()->route('shift-policies.index')
                ->with('error', 'Failed to delete Shift Policy: ' . $e->getMessage());
        }
    }
}
