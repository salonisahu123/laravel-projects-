<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\EmployeePolicy;
use App\Models\EmployeeWorkProfile;
use App\Models\BusinessUnit;
use App\Models\Location;
use App\Models\CostCenter;
use App\Models\Department;
use App\Models\ShiftPolicy;
use App\Models\WeekOffPolicy;
use App\Models\OvertimePolicy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class BulkPolicyUploadController extends Controller
{
    /**
     * Display the Bulk Policies update page with filters and employee list.
     */
    public function index(Request $request)
    {
        $businessId = Auth::user()->active_business_id ?? session('active_business_id') ?? 1;

        $query = Employee::where('business_id', $businessId)
            ->with([
                'currentWorkProfile.businessUnit',
                'currentWorkProfile.location',
                'currentWorkProfile.costCenter',
                'currentWorkProfile.department',
                'workProfiles' => function ($q) {
                    $q->orderBy('effective_from', 'desc');
                },
                'policy.shiftPolicy',
                'policy.weekOffPolicy',
                'policy.overtimePolicy',
                'policies' => function ($q) {
                    $q->orderBy('effective_from', 'desc');
                }
            ]);

        // Filter: Business Unit
        if ($request->filled('business_unit_id')) {
            $buId = $request->business_unit_id;
            $query->whereHas('currentWorkProfile', function ($q) use ($buId) {
                $q->where('business_unit_id', $buId);
            });
        }

        // Filter: Location
        if ($request->filled('location_id')) {
            $locId = $request->location_id;
            $query->where(function ($q) use ($locId) {
                $q->whereHas('currentWorkProfile', function ($w) use ($locId) {
                    $w->where('location_id', $locId);
                })->orWhereHas('workProfiles', function ($w) use ($locId) {
                    $w->where('location_id', $locId);
                });
            });
        }

        // Filter: Cost Center
        if ($request->filled('cost_center_id')) {
            $ccId = $request->cost_center_id;
            $query->whereHas('currentWorkProfile', function ($q) use ($ccId) {
                $q->where('cost_center_id', $ccId);
            });
        }

        // Filter: Department
        if ($request->filled('department_id')) {
            $deptId = $request->department_id;
            $query->where(function ($q) use ($deptId) {
                $q->whereHas('currentWorkProfile', function ($w) use ($deptId) {
                    $w->where('department_id', $deptId);
                })->orWhere('department', $deptId);
            });
        }

        // Filter: Employee Search / Search input
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%")
                  ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"]);
            });
        }

        $employees = $query->paginate(15)->appends($request->query());

        // Master records strictly for the active business from Setup module
        $businessUnits   = BusinessUnit::where('business_id', $businessId)->get();
        $locations       = Location::where('business_id', $businessId)->get();
        $costCenters     = CostCenter::where('business_id', $businessId)->get();
        $departments     = Department::where('business_id', $businessId)->get();
        $shiftPolicies   = ShiftPolicy::where('business_id', $businessId)->orderBy('name')->get();
        $weekOffPolicies = WeekOffPolicy::where('business_id', $businessId)->orderBy('name')->get();
        $overtimePolicies = OvertimePolicy::where('business_id', $businessId)->orderBy('policy_name')->get();

        return view('admin.bulk.policies', compact(
            'employees',
            'businessUnits',
            'locations',
            'costCenters',
            'departments',
            'shiftPolicies',
            'weekOffPolicies',
            'overtimePolicies'
        ));
    }

    /**
     * Update shift, week off and overtime policy for an employee on-screen.
     */
    public function update(Request $request)
    {
        $request->validate([
            'employee_id'        => 'required|exists:employees,id',
            'shift_policy_id'    => 'nullable',
            'week_off_policy_id' => 'nullable',
            'overtime_policy_id' => 'nullable',
        ]);

        $businessId = Auth::user()->active_business_id ?? session('active_business_id') ?? 1;

        $employee = Employee::where('id', $request->employee_id)
            ->where('business_id', $businessId)
            ->firstOrFail();

        DB::beginTransaction();
        try {
            // Find latest work profile of the employee
            $workProfile = EmployeeWorkProfile::where('employee_id', $employee->id)
                ->orderBy('effective_from', 'desc')
                ->first();

            $effectiveDate = $workProfile?->effective_from ?? Carbon::now()->startOfMonth()->format('Y-m-d');

            // Find current active policy or latest policy
            $policy = EmployeePolicy::where('employee_id', $employee->id)
                ->where('is_current', true)
                ->first();

            if (!$policy) {
                $policy = EmployeePolicy::where('employee_id', $employee->id)
                    ->orderBy('effective_from', 'desc')
                    ->first();
            }

            $shiftPolicyId   = $request->filled('shift_policy_id') && $request->shift_policy_id != '0' ? $request->shift_policy_id : null;
            $weekOffPolicyId = $request->filled('week_off_policy_id') && $request->week_off_policy_id != '0' ? $request->week_off_policy_id : null;
            $overtimePolicyId = $request->filled('overtime_policy_id') && $request->overtime_policy_id != '0' ? $request->overtime_policy_id : null;

            if ($policy) {
                $updateData = [
                    'is_current' => true,
                    'updated_by' => auth()->id() ?? 1,
                ];

                if ($request->has('shift_policy_id')) {
                    $updateData['shift_policy_id'] = $shiftPolicyId;
                }
                if ($request->has('week_off_policy_id')) {
                    $updateData['week_off_policy_id'] = $weekOffPolicyId;
                }
                if ($request->has('overtime_policy_id')) {
                    $updateData['overtime_policy_id'] = $overtimePolicyId;
                }

                $policy->update($updateData);
            } else {
                $policy = EmployeePolicy::create([
                    'employee_id'        => $employee->id,
                    'business_id'        => $businessId,
                    'effective_from'     => $effectiveDate,
                    'shift_policy_id'    => $shiftPolicyId,
                    'week_off_policy_id' => $weekOffPolicyId,
                    'overtime_policy_id' => $overtimePolicyId,
                    'is_current'         => true,
                    'updated_by'         => auth()->id() ?? 1,
                ]);
            }

            // Update or touch latest work profile record
            if ($workProfile) {
                $workProfile->touch();
            } else {
                $workProfile = EmployeeWorkProfile::create([
                    'employee_id'    => $employee->id,
                    'effective_from' => $effectiveDate,
                    'is_current'     => true,
                ]);
            }

            // Keep EmployeePolicyAssignment in sync if table/model exists
            if (class_exists(\App\Models\EmployeePolicyAssignment::class)) {
                $assignment = \App\Models\EmployeePolicyAssignment::where('employee_id', $employee->id)
                    ->orderBy('effective_from', 'desc')
                    ->first();

                if ($assignment) {
                    $assignData = [];
                    if ($request->has('shift_policy_id')) {
                        $assignData['shift_policy_id'] = $shiftPolicyId;
                    }
                    if ($request->has('week_off_policy_id')) {
                        $assignData['weekoff_policy_id'] = $weekOffPolicyId;
                    }
                    if ($request->has('overtime_policy_id')) {
                        $assignData['overtime_policy_id'] = $overtimePolicyId;
                    }
                    $assignment->update($assignData);
                } else {
                    \App\Models\EmployeePolicyAssignment::create([
                        'employee_id'          => $employee->id,
                        'effective_from'       => $effectiveDate,
                        'shift_policy_id'      => $shiftPolicyId,
                        'weekoff_policy_id'    => $weekOffPolicyId,
                        'overtime_policy_id'   => $overtimePolicyId,
                    ]);
                }
            }

            DB::commit();

            $formattedLastUpdated = $policy->effective_from
                ? Carbon::parse($policy->effective_from)->format('M-Y')
                : Carbon::now()->format('M-Y');

            return response()->json([
                'success' => true,
                'message' => "Policy updated successfully for {$employee->first_name} {$employee->last_name}.",
                'data' => [
                    'employee_id'        => $employee->id,
                    'last_updated'       => $formattedLastUpdated,
                    'shift_policy_id'    => $policy->shift_policy_id,
                    'week_off_policy_id' => $policy->week_off_policy_id,
                    'overtime_policy_id' => $policy->overtime_policy_id,
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Bulk Policy Update Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update policy: ' . $e->getMessage()
            ], 500);
        }
    }
}
