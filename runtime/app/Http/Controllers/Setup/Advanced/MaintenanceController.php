<?php

namespace App\Http\Controllers\Setup\Advanced;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Employee;
use App\Models\EmployeeSalaryRevision;
use App\Models\EmployeeWorkProfile;
use App\Models\LeaveBalanceHistory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MaintenanceController extends Controller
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
        $business = Business::find($businessId);

        $months = [
            'Jan' => 'Jan', 'Feb' => 'Feb', 'Mar' => 'Mar', 'Apr' => 'Apr',
            'May' => 'May', 'Jun' => 'Jun', 'Jul' => 'Jul', 'Aug' => 'Aug',
            'Sep' => 'Sep', 'Oct' => 'Oct', 'Nov' => 'Nov', 'Dec' => 'Dec'
        ];

        $currentYear = (int) date('Y');
        $years = range($currentYear - 3, $currentYear + 2);
        $currentMonth = date('M');

        return view('admin.setup.advanced.maintenance', compact('business', 'months', 'years', 'currentMonth', 'currentYear'));
    }

    public function recalculateSalary(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $employeeIds = Employee::where('business_id', $businessId)->pluck('id');

        $revisions = EmployeeSalaryRevision::whereIn('employee_id', $employeeIds)->get();
        $updatedCount = 0;

        foreach ($revisions as $rev) {
            $basic = (float) ($rev->basic_salary ?? 0);
            $hra = (float) ($rev->hra ?? 0);
            $allowances = (float) ($rev->allowances ?? 0);
            $gross = $basic + $hra + $allowances;

            $pf = (float) ($rev->pf ?? 0);
            $esi = (float) ($rev->esi ?? 0);
            $pt = (float) ($rev->pt ?? 0);
            $tds = (float) ($rev->tds ?? 0);
            $deductions = $pf + $esi + $pt + $tds;

            $net = max(0, $gross - $deductions);

            $rev->gross_salary = $gross;
            $rev->net_salary = $net;
            $rev->save();
            $updatedCount++;
        }

        // Sync latest salary to employees table
        foreach ($employeeIds as $empId) {
            $latest = EmployeeSalaryRevision::where('employee_id', $empId)
                ->orderBy('effective_from', 'desc')
                ->first();
            if ($latest) {
                Employee::where('id', $empId)->update([
                    'salary' => $latest->gross_salary ?? $latest->net_salary ?? 0
                ]);
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'card' => 'recalc_salary',
                'message' => 'Changes successfully saved'
            ]);
        }

        return redirect()->back()
            ->with('success', 'Changes successfully saved')
            ->with('active_card', 'recalc_salary');
    }

    public function updateWorkProfiles(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $employees = Employee::where('business_id', $businessId)->get();
        $fixedCount = 0;

        foreach ($employees as $emp) {
            $profiles = EmployeeWorkProfile::where('employee_id', $emp->id)
                ->orderBy('is_current', 'desc')
                ->orderBy('created_at', 'desc')
                ->get();

            if ($profiles->isEmpty()) {
                // Create default work profile
                EmployeeWorkProfile::create([
                    'employee_id' => $emp->id,
                    'is_current' => true,
                    'effective_from' => $emp->joining_date ?? now(),
                ]);
                $fixedCount++;
            } else {
                // Ensure only one is_current = true
                $currentFound = false;
                foreach ($profiles as $p) {
                    if ($p->is_current && !$currentFound) {
                        $currentFound = true;
                    } elseif ($p->is_current && $currentFound) {
                        $p->is_current = false;
                        $p->save();
                        $fixedCount++;
                    }
                }
                if (!$currentFound && $profiles->isNotEmpty()) {
                    $profiles->first()->update(['is_current' => true]);
                    $fixedCount++;
                }
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'card' => 'work_profiles',
                'message' => 'Changes successfully saved'
            ]);
        }

        return redirect()->back()
            ->with('success', 'Changes successfully saved')
            ->with('active_card', 'work_profiles');
    }

    public function deleteSalaryRevisions(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $month = $request->input('month', date('M'));
        $year = (int) $request->input('year', date('Y'));
        $excludeJoining = $request->boolean('exclude_joining');

        $empQuery = Employee::where('business_id', $businessId);
        if ($excludeJoining) {
            $monthNum = Carbon::parse("1 {$month} {$year}")->month;
            $empQuery->whereNot(function ($q) use ($monthNum, $year) {
                $q->whereMonth('joining_date', $monthNum)
                  ->whereYear('joining_date', $year);
            });
        }
        $employeeIds = $empQuery->pluck('id');

        $monthNum = Carbon::parse("1 {$month} {$year}")->month;
        $deleted = EmployeeSalaryRevision::whereIn('employee_id', $employeeIds)
            ->whereMonth('effective_from', $monthNum)
            ->whereYear('effective_from', $year)
            ->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'card' => 'salary_revisions',
                'message' => 'Changes successfully saved'
            ]);
        }

        return redirect()->back()
            ->with('success', 'Changes successfully saved')
            ->with('active_card', 'salary_revisions');
    }

    public function deleteWorkProfiles(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $month = $request->input('month', date('M'));
        $year = (int) $request->input('year', date('Y'));
        $excludeJoining = $request->boolean('exclude_joining');

        $empQuery = Employee::where('business_id', $businessId);
        if ($excludeJoining) {
            $monthNum = Carbon::parse("1 {$month} {$year}")->month;
            $empQuery->whereNot(function ($q) use ($monthNum, $year) {
                $q->whereMonth('joining_date', $monthNum)
                  ->whereYear('joining_date', $year);
            });
        }
        $employeeIds = $empQuery->pluck('id');

        $monthNum = Carbon::parse("1 {$month} {$year}")->month;
        // Only delete non-current historical records to avoid breaking active assignments
        $deleted = EmployeeWorkProfile::whereIn('employee_id', $employeeIds)
            ->where('is_current', false)
            ->whereMonth('effective_from', $monthNum)
            ->whereYear('effective_from', $year)
            ->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'card' => 'work_profiles_del',
                'message' => 'Changes successfully saved'
            ]);
        }

        return redirect()->back()
            ->with('success', 'Changes successfully saved')
            ->with('active_card', 'work_profiles_del');
    }

    public function deleteLeaveActivity(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $month = $request->input('month', date('M'));
        $year = (int) $request->input('year', date('Y'));
        $activityTypes = $request->input('activity_types', []);

        if (empty($activityTypes)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please select at least one leave activity type to delete.'
                ], 422);
            }
            return redirect()->back()->with('error', 'Please select at least one leave activity type to delete.');
        }

        $monthNum = Carbon::parse("1 {$month} {$year}")->month;

        $actionMap = [
            'CR' => ['Correction', 'Leave Correction'],
            'LA' => ['Auto-Applied', 'Auto Applied'],
            'GR' => ['Granted', 'Grant'],
            'LP' => ['Lapsed', 'Lapse'],
        ];

        $actionsToMatch = [];
        foreach ($activityTypes as $type) {
            if (isset($actionMap[$type])) {
                $actionsToMatch = array_merge($actionsToMatch, $actionMap[$type]);
            }
        }

        $deleted = LeaveBalanceHistory::where('business_id', $businessId)
            ->whereIn('action', $actionsToMatch)
            ->whereMonth('created_at', $monthNum)
            ->whereYear('created_at', $year)
            ->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'card' => 'leave_activity',
                'message' => 'Changes successfully saved'
            ]);
        }

        return redirect()->back()
            ->with('success', 'Changes successfully saved')
            ->with('active_card', 'leave_activity');
    }
}
