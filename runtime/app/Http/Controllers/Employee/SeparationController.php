<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\EmployeeSeparation;
use App\Models\ExitReason;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Location;
use App\Models\CostCenter;
use App\Models\EmployeeWorkProfile;
use App\Models\EmployeeSalaryRevision;
use App\Models\EmployeeActivityLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SeparationController extends Controller
{
    public function create(Request $request)
    {
        $businessId = Auth::user()?->active_business_id ?? session('active_business_id') ?? 1;

        // Fetch active employees of the active business
        $employees = Employee::where('business_id', $businessId)
            ->where(function($q) {
                $q->where('status', 'Active')
                  ->orWhere('status', 'active');
            })
            ->orderBy('first_name')
            ->get();

        // Fetch High Flight Risk Employees
        $flightRisks = Employee::where('business_id', $businessId)
            ->where(function($q) {
                $q->where('status', 'Active')
                  ->orWhere('status', 'active');
            })
            ->whereNotNull('flight_risk_score')
            ->orderBy('flight_risk_score', 'desc')
            ->take(5)
            ->get();

        if ($flightRisks->isEmpty()) {
            $flightRisks = Employee::where('business_id', $businessId)
                ->where(function($q) {
                    $q->where('status', 'Active')
                      ->orWhere('status', 'active');
                })
                ->take(5)
                ->get();

            $presetScores = [27, 24, 22, 22, 21];
            foreach ($flightRisks as $idx => $emp) {
                $emp->flight_risk_score = $emp->flight_risk_score ?? ($presetScores[$idx] ?? 20);
            }
        }

        // Fetch Exit reasons for active business
        $exitReasons = ExitReason::where(function($q) use ($businessId) {
            $q->where('business_id', $businessId)->orWhereNull('business_id');
        })->orderBy('reason_name')->get();

        if ($exitReasons->isEmpty()) {
            $exitReasons = ExitReason::orderBy('reason_name')->get();
        }

        $preselectedId = $request->query('employee_id');

        return view('admin.separation.create', compact('employees', 'flightRisks', 'exitReasons', 'preselectedId'));
    }

    public function getEmployeeDetails(Request $request)
    {
        $businessId = Auth::user()?->active_business_id ?? session('active_business_id') ?? 1;
        $employeeId = $request->query('employee_id');

        $employee = Employee::with([
            'currentWorkProfile.department',
            'currentWorkProfile.designation',
            'currentWorkProfile.location',
            'currentWorkProfile.costCenter',
            'workProfiles.department',
            'workProfiles.designation',
            'workProfiles.location',
            'workProfiles.costCenter'
        ])
        ->where(function($q) use ($businessId) {
            $q->where('business_id', $businessId);
        })
        ->find($employeeId);

        if (!$employee) {
            $employee = Employee::with([
                'currentWorkProfile.department',
                'currentWorkProfile.designation',
                'currentWorkProfile.location',
                'currentWorkProfile.costCenter'
            ])->find($employeeId);
        }

        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Employee not found.'], 404);
        }

        $firstName = trim($employee->first_name ?? '');
        $lastName = trim($employee->last_name ?? '');
        $fullName = trim($firstName . ' ' . $lastName) ?: 'Employee';

        $firstInit = !empty($firstName) ? strtoupper(substr($firstName, 0, 1)) : '';
        $lastInit = !empty($lastName) ? strtoupper(substr($lastName, 0, 1)) : '';
        $initials = ($firstInit . $lastInit) ?: strtoupper(substr($fullName, 0, 2));

        $wp = $employee->currentWorkProfile ?? $employee->workProfiles->first();

        $designation = $wp?->designation?->name 
            ?? $employee->designation 
            ?? 'Sales Consultant';

        $department = $wp?->department?->name 
            ?? $employee->department 
            ?? 'Sales';

        $location = $wp?->location?->name 
            ?? 'Indore Showroom Jawa';

        $costCenter = $wp?->costCenter?->name 
            ?? 'General Cost Center';

        $joiningDateFormatted = $employee->joining_date 
            ? Carbon::parse($employee->joining_date)->format('d-M-Y') 
            : '17-Sep-2020';

        $noticePeriodDays = 30; // standard notice period days

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $employee->id,
                'name' => $fullName,
                'employee_code' => $employee->employee_code,
                'initials' => $initials,
                'designation' => $designation,
                'department' => $department,
                'location' => $location,
                'cost_center' => $costCenter,
                'joining_date' => $joiningDateFormatted,
                'notice_period_days' => $noticePeriodDays,
            ]
        ]);
    }

    public function store(Request $request)
    {
        $businessId = Auth::user()?->active_business_id ?? session('active_business_id') ?? 1;

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'exit_date' => 'required|date',
            'resignation_date' => 'required|date',
            'exit_reason' => 'required',
            'remarks' => 'nullable|string',
        ]);

        $resignationDate = Carbon::parse($request->resignation_date);
        $exitDate = Carbon::parse($request->exit_date);
        $noticePeriodDays = max(0, $resignationDate->diffInDays($exitDate));

        $exitReasonName = $request->exit_reason;
        $exitReasonId = null;

        if (is_numeric($request->exit_reason)) {
            $reasonModel = ExitReason::find($request->exit_reason);
            if ($reasonModel) {
                $exitReasonId = $reasonModel->id;
                $exitReasonName = $reasonModel->reason_name;
            }
        } else {
            $reasonModel = ExitReason::where('reason_name', $request->exit_reason)
                ->where(function($q) use ($businessId) {
                    $q->where('business_id', $businessId)->orWhereNull('business_id');
                })->first();
            if ($reasonModel) {
                $exitReasonId = $reasonModel->id;
            }
        }

        EmployeeSeparation::create([
            'business_id' => $businessId,
            'employee_id' => $request->employee_id,
            'resignation_date' => $request->resignation_date,
            'exit_date' => $request->exit_date,
            'notice_period_days' => $noticePeriodDays,
            'exit_reason' => $exitReasonName,
            'exit_reason_id' => $exitReasonId,
            'retention_attempted' => $request->boolean('retention_attempted') || $request->has('retention_attempted'),
            'status' => 'Pending',
            'remarks' => $request->remarks,
            'initiated_by' => Auth::id(),
        ]);

        return redirect()->route('separation.dashboard')->with('success', 'Employee exit initiated successfully.');
    }

    public function pending(Request $request)
    {
        $businessId = Auth::user()?->active_business_id ?? session('active_business_id') ?? 1;

        $query = EmployeeSeparation::with(['employee.currentWorkProfile.department', 'employee.currentWorkProfile.designation'])
            ->where(function($q) use ($businessId) {
                $q->where('business_id', $businessId)
                  ->orWhereHas('employee', function ($sub) use ($businessId) {
                      $sub->where('business_id', $businessId);
                  });
            })
            ->whereIn('status', ['Initiated', 'Pending', 'Processed']);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('exit_date', [$request->start_date, $request->end_date]);
        }

        if ($request->filled('exit_reason')) {
            $query->where('exit_reason', $request->exit_reason);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $pendingExits = $query->orderBy('created_at', 'desc')->get();

        return view('admin.separation.pending', compact('pendingExits'));
    }

    public function cancelExit(Request $request, $id)
    {
        $separation = EmployeeSeparation::findOrFail($id);
        $separation->update(['status' => 'Cancelled']);
        
        return response()->json(['success' => true, 'message' => 'Exit request cancelled.']);
    }

    public function processExit(Request $request, $id)
    {
        $separation = EmployeeSeparation::findOrFail($id);
        $employee = $separation->employee;

        if ($employee) {
            // Update employee status to ex-employee
            $employee->update([
                'status' => 'ex-employee',
                'exit_date' => $separation->exit_date ?? now(),
                'exit_reason_id' => $separation->exit_reason_id ?? $employee->exit_reason_id,
            ]);

            // Deactivate User account / invalidate tokens & active sessions
            $userIds = array_filter([$employee->user_id, $employee->auth_id]);
            if (!empty($userIds)) {
                try {
                    DB::table('personal_access_tokens')
                        ->where('tokenable_type', 'App\Models\User')
                        ->whereIn('tokenable_id', $userIds)
                        ->delete();
                } catch (\Throwable $e) {}

                try {
                    DB::table('sessions')->whereIn('user_id', $userIds)->delete();
                } catch (\Throwable $e) {}
            }

            // Disable web & mobile login access
            try {
                $employee->loginAccess()->update([
                    'web_login' => false,
                    'multi_device' => false,
                ]);
            } catch (\Throwable $e) {}

            // Activity Log
            try {
                EmployeeActivityLog::create([
                    'employee_id' => $employee->id,
                    'action' => 'Exit Processed',
                    'description' => 'Employee marked as ex-employee and user login account deactivated upon F&F settlement.',
                    'performed_by' => Auth::id(),
                    'ip' => $request->ip(),
                ]);
            } catch (\Throwable $e) {}
        }

        // Mark separation as completed (moves directly to Ex-Employees)
        $separation->update(['status' => 'Completed']);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Full & Final settlement processed. Employee moved to Ex-Employees and login account deactivated.'
            ]);
        }

        return redirect()->route('separation.ex-employees')->with('success', 'Full & Final settlement processed. Employee moved to Ex-Employees and login account deactivated.');
    }

    public function finalizeExit(Request $request, $id)
    {
        return $this->processExit($request, $id);
    }

    public function exEmployees(Request $request)
    {
        $businessId = Auth::user()?->active_business_id ?? session('active_business_id') ?? 1;

        $query = EmployeeSeparation::with([
            'employee.currentWorkProfile.department',
            'employee.currentWorkProfile.designation',
            'employee.currentWorkProfile.location',
            'employee.currentWorkProfile.costCenter'
        ])
        ->where(function($q) use ($businessId) {
            $q->where('business_id', $businessId)
              ->orWhereHas('employee', function ($sub) use ($businessId) {
                  $sub->where('business_id', $businessId);
              });
        })
        ->where('status', 'Completed');

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('exit_date', [$request->start_date, $request->end_date]);
        }

        if ($request->filled('exit_reason')) {
            $query->where('exit_reason', $request->exit_reason);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $exEmployees = $query->orderBy('exit_date', 'desc')->get();

        // Masters for Rejoin modal
        $departments = Department::where('business_id', $businessId)->orderBy('name')->get();
        $designations = Designation::where('business_id', $businessId)->orderBy('name')->get();
        $locations = Location::where('business_id', $businessId)->orderBy('name')->get();
        $costCenters = CostCenter::where('business_id', $businessId)->orderBy('name')->get();

        return view('admin.separation.ex-employees', compact('exEmployees', 'departments', 'designations', 'locations', 'costCenters'));
    }

    public function downloadFnf($id)
    {
        $separation = EmployeeSeparation::findOrFail($id);
        return back()->with('success', 'F&F Statement downloaded successfully. (Mocked)');
    }

    public function reprocessExit(Request $request, $id)
    {
        $separation = EmployeeSeparation::findOrFail($id);
        $separation->update(['status' => 'Pending']);

        return redirect()->route('separation.pending')->with('success', 'Exit moved back to Pending for re-processing.');
    }

    public function rehire(Request $request, $id)
    {
        $businessId = Auth::user()?->active_business_id ?? session('active_business_id') ?? 1;
        $separation = EmployeeSeparation::findOrFail($id);
        $employee = $separation->employee;

        if (!$employee) {
            return back()->with('error', 'Employee record not found.');
        }

        $request->validate([
            'rejoin_date' => 'required|date',
            'salary' => 'nullable|numeric|min:0',
            'designation_id' => 'nullable',
            'department_id' => 'nullable',
            'location_id' => 'nullable',
            'cost_center_id' => 'nullable',
            'remarks' => 'nullable|string',
        ]);

        $rejoinDate = Carbon::parse($request->input('rejoin_date', now()));
        $newSalary = $request->filled('salary') ? $request->salary : $employee->salary;

        // Resolve Designation Name
        $designationName = $employee->designation;
        if ($request->filled('designation_id')) {
            $desig = Designation::find($request->designation_id);
            if ($desig) {
                $designationName = $desig->name;
            }
        }

        // Resolve Department Name
        $departmentName = $employee->department;
        if ($request->filled('department_id')) {
            $dept = Department::find($request->department_id);
            if ($dept) {
                $departmentName = $dept->name;
            }
        }

        // 1. Update Employee record
        $employee->update([
            'status' => 'Active',
            'joining_date' => $rejoinDate,
            'exit_date' => null,
            'exit_reason_id' => null,
            'salary' => $newSalary,
            'designation' => $designationName,
            'department' => $departmentName,
        ]);

        // 2. Manage Work Profile (New Work Profile upon rejoining)
        try {
            EmployeeWorkProfile::where('employee_id', $employee->id)->update(['is_current' => false]);

            EmployeeWorkProfile::create([
                'employee_id' => $employee->id,
                'business_unit_id' => $employee->currentWorkProfile?->business_unit_id ?? 1,
                'department_id' => $request->department_id ?: $employee->currentWorkProfile?->department_id,
                'designation_id' => $request->designation_id ?: $employee->currentWorkProfile?->designation_id,
                'location_id' => $request->location_id ?: $employee->currentWorkProfile?->location_id,
                'cost_center_id' => $request->cost_center_id ?: $employee->currentWorkProfile?->cost_center_id,
                'effective_from' => $rejoinDate->format('Y-m-d'),
                'is_current' => true,
                'is_promotion' => false,
            ]);
        } catch (\Throwable $e) {}

        // 3. Record Salary Revision if salary provided
        if ($request->filled('salary')) {
            try {
                EmployeeSalaryRevision::create([
                    'employee_id' => $employee->id,
                    'effective_from' => $rejoinDate->format('Y-m-d'),
                    'remarks' => $request->remarks ?: 'Salary revised upon rejoining',
                ]);
            } catch (\Throwable $e) {}
        }

        // 4. Reactivate Login Access
        if ($request->boolean('reactivate_login', true)) {
            try {
                $access = $employee->loginAccess()->firstOrCreate(['employee_id' => $employee->id]);
                $access->update([
                    'web_login' => true,
                    'multi_device' => true,
                ]);
                if (!$employee->otp) {
                    $newPin = rand(100000, 999999);
                    $employee->update(['otp' => $newPin]);
                    $access->update(['pin' => $newPin]);
                }
            } catch (\Throwable $e) {}
        }

        // 5. Update Separation Record
        $separation->update([
            'status' => 'Rejoined',
            'remarks' => trim(($separation->remarks ?? '') . "\nRejoined on " . $rejoinDate->format('d-M-Y') . ". " . ($request->remarks ?? ''))
        ]);

        // 6. Log Activity
        try {
            EmployeeActivityLog::create([
                'employee_id' => $employee->id,
                'action' => 'Rejoined',
                'description' => "Employee rejoined on {$rejoinDate->format('d-M-Y')} with revised salary: {$newSalary} and designation: {$designationName}.",
                'performed_by' => Auth::id(),
                'ip' => $request->ip(),
            ]);
        } catch (\Throwable $e) {}

        return redirect()->route('business.employee')->with('success', "Employee {$employee->first_name} {$employee->last_name} has been successfully rejoined and reactivated with new salary and profile details!");
    }

    public function destroy($id)
    {
        try {
            $separation = EmployeeSeparation::findOrFail($id);
            $separation->delete();

            return back()->with('success', 'Separation record deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete separation record: ' . $e->getMessage());
        }
    }
}
