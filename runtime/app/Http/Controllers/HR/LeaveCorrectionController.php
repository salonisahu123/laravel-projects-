<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusinessUnit;
use App\Models\Location;
use App\Models\Department;
use App\Models\CostCenter;
use App\Models\Employee;
use App\Models\LeaveType;
use App\Models\LeaveBalance;
use App\Models\LeaveBalanceHistory;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LeaveCorrectionController extends Controller
{
    public function index(Request $request)
    {
        $businessId = session('active_business_id', auth()->user()->active_business_id ?? 7);

        $businessUnits = BusinessUnit::where('business_id', $businessId)->get();
        if ($businessUnits->isEmpty()) {
            $businessUnits = BusinessUnit::all();
        }

        $locations = Location::where('business_id', $businessId)->get();
        if ($locations->isEmpty()) {
            $locations = Location::all();
        }

        $costCenters = CostCenter::where('business_id', $businessId)->get();
        if ($costCenters->isEmpty()) {
            $costCenters = CostCenter::all();
        }

        $departments = Department::where('business_id', $businessId)->get();
        if ($departments->isEmpty()) {
            $departments = Department::all();
        }

        $leaveTypes = LeaveType::where('business_id', $businessId)->get();
        if ($leaveTypes->isEmpty()) {
            $leaveTypes = LeaveType::all();
        }

        $month = (int) $request->input('month', 9);
        $year = (int) $request->input('year', 2026);
        $selectedLeaveTypeId = $request->input('leave_type_id', $leaveTypes->first()->id ?? null);
        
        $businessUnitId = $request->input('business_unit_id');
        $locationId = $request->input('location_id');
        $costCenterId = $request->input('cost_center_id');
        $departmentId = $request->input('department_id');
        $employeeSearch = $request->input('employee_search');

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $query = Employee::with([
            'currentWorkProfile.designation', 
            'currentWorkProfile.department', 
            'currentWorkProfile.location',
            'currentWorkProfile.businessUnit',
            'leaveBalances' => function ($q) use ($selectedLeaveTypeId) {
                $q->where('leave_type_id', $selectedLeaveTypeId);
            }, 
            'leaveBalanceHistories' => function ($q) use ($selectedLeaveTypeId, $startDate, $endDate) {
                $q->where('leave_type_id', $selectedLeaveTypeId)
                  ->whereBetween('created_at', [$startDate, $endDate]);
            }
        ])
        ->where('business_id', $businessId)
        ->where(function ($q) {
            $q->where('status', 'Active')->orWhereNull('status');
        });

        if ($businessUnitId) {
            $query->whereHas('workProfiles', function ($q) use ($businessUnitId) {
                $q->where('business_unit_id', $businessUnitId);
            });
        }

        if ($locationId) {
            $query->whereHas('workProfiles', function ($q) use ($locationId) {
                $q->where('location_id', $locationId);
            });
        }

        if ($costCenterId) {
            $query->whereHas('workProfiles', function ($q) use ($costCenterId) {
                $q->where('cost_center_id', $costCenterId);
            });
        }

        if ($departmentId) {
            $dept = Department::find($departmentId);
            $deptName = $dept ? $dept->name : null;
            $query->where(function ($q) use ($departmentId, $deptName) {
                $q->whereHas('workProfiles', function ($wq) use ($departmentId) {
                    $wq->where('department_id', $departmentId);
                });
                if ($deptName) {
                    $q->orWhere('department', $deptName);
                }
            });
        }

        if ($employeeSearch) {
            $term = trim($employeeSearch);
            $query->where(function ($q) use ($term) {
                $q->where('first_name', 'like', "%{$term}%")
                  ->orWhere('last_name', 'like', "%{$term}%")
                  ->orWhere('employee_code', 'like', "%{$term}%")
                  ->orWhere('designation', 'like', "%{$term}%");
            });
        }

        $query->orderByRaw('LENGTH(employee_code) ASC, employee_code ASC');

        $employees = $query->paginate(15)->withQueryString();

        foreach ($employees as $emp) {
            $currentBalance = (float) ($emp->leaveBalances->first()->balance ?? 0);

            $activity = 0;
            $correction = 0;

            foreach ($emp->leaveBalanceHistories as $history) {
                if ($history->action == 'correction') {
                    $correction += (float)$history->days;
                } elseif ($history->action == 'credit') {
                    $activity += (float)$history->days;
                } elseif ($history->action == 'debit') {
                    $activity -= (float)$history->days;
                }
            }

            $emp->activity = $activity;
            $emp->correction_amount = $correction;
            $emp->has_correction = ($correction != 0);

            // Real opening = current balance - activity - correction
            $emp->opening_balance = max(0, $currentBalance - $activity - $correction);
            $emp->closing_balance = $emp->opening_balance + $emp->activity + $emp->correction_amount;
        }

        $recentLogs = LeaveBalanceHistory::with(['employee', 'leaveType'])
            ->where('business_id', $businessId)
            ->where('action', 'correction')
            ->orderBy('id', 'desc')
            ->limit(30)
            ->get();

        $allEmployees = Employee::where('business_id', $businessId)
            ->where(function ($q) {
                $q->where('status', 'Active')->orWhereNull('status');
            })
            ->orderBy('first_name')
            ->get();

        return view('admin.hr.leave_correction.index', compact(
            'employees',
            'allEmployees',
            'recentLogs',
            'businessUnits',
            'locations',
            'costCenters',
            'departments',
            'leaveTypes',
            'month',
            'year',
            'selectedLeaveTypeId',
            'businessUnitId',
            'locationId',
            'costCenterId',
            'departmentId',
            'employeeSearch',
            'startDate'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'correction_days' => 'required|numeric',
            'month' => 'required|numeric',
            'year' => 'required|numeric'
        ]);

        $businessId = session('active_business_id', auth()->user()->active_business_id ?? 7);
        $correctionDays = (float) $request->correction_days;
        $recordDate = Carbon::create($request->year, $request->month, 1)->startOfDay();
        $startDate = $recordDate->copy()->startOfMonth();
        $endDate = $recordDate->copy()->endOfMonth();

        $emp = Employee::findOrFail($request->employee_id);
        $targetUserId = $emp->user_id ?: $emp->id;

        try {
            DB::beginTransaction();

            $balance = LeaveBalance::firstOrCreate(
                [
                    'employee_id' => $targetUserId,
                    'leave_type_id' => $request->leave_type_id,
                    'business_id' => $businessId
                ],
                ['balance' => 0]
            );

            // Find existing correction for this month if any
            $existingCorrectionHistory = LeaveBalanceHistory::where('employee_id', $targetUserId)
                ->where('leave_type_id', $request->leave_type_id)
                ->where('action', 'correction')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->first();

            $prevCorrection = $existingCorrectionHistory ? (float) $existingCorrectionHistory->days : 0;
            $diff = $correctionDays - $prevCorrection;

            // Update balance with difference
            $balance->balance += $diff;
            $balance->save();

            if ($existingCorrectionHistory) {
                if ($correctionDays == 0) {
                    $existingCorrectionHistory->delete();
                } else {
                    $existingCorrectionHistory->update([
                        'days' => $correctionDays,
                        'reason' => 'Manual Correction'
                    ]);
                }
            } elseif ($correctionDays != 0) {
                LeaveBalanceHistory::create([
                    'business_id' => $businessId,
                    'employee_id' => $targetUserId,
                    'leave_type_id' => $request->leave_type_id,
                    'action' => 'correction',
                    'days' => $correctionDays,
                    'reason' => 'Manual Correction',
                    'created_at' => $recordDate,
                    'updated_at' => $recordDate,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'status' => true,
                'message' => 'Leave correction applied successfully.',
                'closing_balance' => (float) $balance->balance
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'status' => false, 'message' => 'Error saving correction: ' . $e->getMessage()], 500);
        }
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'month' => 'required|numeric',
            'year' => 'required|numeric'
        ]);

        $businessId = session('active_business_id', auth()->user()->active_business_id ?? 7);
        $recordDate = Carbon::create($request->year, $request->month, 1)->startOfDay();
        $startDate = $recordDate->copy()->startOfMonth();
        $endDate = $recordDate->copy()->endOfMonth();

        $emp = Employee::findOrFail($request->employee_id);
        $targetUserId = $emp->user_id ?: $emp->id;

        try {
            DB::beginTransaction();

            $balance = LeaveBalance::where([
                'employee_id' => $targetUserId,
                'leave_type_id' => $request->leave_type_id,
                'business_id' => $businessId
            ])->first();

            $history = LeaveBalanceHistory::where('employee_id', $targetUserId)
                ->where('leave_type_id', $request->leave_type_id)
                ->where('action', 'correction')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->first();

            if ($history) {
                if ($balance) {
                    $balance->balance -= (float) $history->days;
                    $balance->save();
                }
                $history->delete();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'status' => true,
                'message' => 'Leave correction removed successfully.',
                'closing_balance' => $balance ? (float) $balance->balance : 0
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'status' => false, 'message' => 'Error removing correction: ' . $e->getMessage()], 500);
        }
    }

    public function export(Request $request)
    {
        $businessId = session('active_business_id', auth()->user()->active_business_id ?? 7);
        $month = (int) $request->input('month', 9);
        $year = (int) $request->input('year', 2026);
        $selectedLeaveTypeId = $request->input('leave_type_id');
        $leaveType = LeaveType::find($selectedLeaveTypeId);
        $leaveTypeName = $leaveType ? $leaveType->name : 'All Leaves';

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $employees = Employee::with([
            'currentWorkProfile.designation', 
            'currentWorkProfile.department', 
            'currentWorkProfile.location',
            'leaveBalances' => function ($q) use ($selectedLeaveTypeId) {
                if ($selectedLeaveTypeId) $q->where('leave_type_id', $selectedLeaveTypeId);
            }, 
            'leaveBalanceHistories' => function ($q) use ($selectedLeaveTypeId, $startDate, $endDate) {
                if ($selectedLeaveTypeId) $q->where('leave_type_id', $selectedLeaveTypeId);
                $q->whereBetween('created_at', [$startDate, $endDate]);
            }
        ])
        ->where('business_id', $businessId)
        ->where(function ($q) {
            $q->where('status', 'Active')->orWhereNull('status');
        })
        ->orderByRaw('LENGTH(employee_code) ASC, employee_code ASC')
        ->get();

        $fileName = "Leave_Correction_" . strtoupper(Carbon::create($year, $month, 1)->format('M_Y')) . ".csv";

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function () use ($employees, $leaveTypeName, $month, $year) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'Employee Code',
                'Employee Name',
                'Designation',
                'Department',
                'Location',
                'Leave Type',
                'Period',
                'Opening Balance',
                'Activity',
                'Correction',
                'Closing Balance'
            ]);

            foreach ($employees as $emp) {
                $currentBalance = (float) ($emp->leaveBalances->first()->balance ?? 0);
                $activity = 0;
                $correction = 0;

                foreach ($emp->leaveBalanceHistories as $history) {
                    if ($history->action == 'correction') {
                        $correction += (float)$history->days;
                    } elseif ($history->action == 'credit') {
                        $activity += (float)$history->days;
                    } elseif ($history->action == 'debit') {
                        $activity -= (float)$history->days;
                    }
                }

                $opening = max(0, $currentBalance - $activity - $correction);
                $closing = $opening + $activity + $correction;

                fputcsv($file, [
                    $emp->employee_code,
                    trim($emp->first_name . ' ' . $emp->last_name),
                    $emp->currentWorkProfile && $emp->currentWorkProfile->designation ? $emp->currentWorkProfile->designation->name : ($emp->designation ?: 'N/A'),
                    $emp->currentWorkProfile && $emp->currentWorkProfile->department ? $emp->currentWorkProfile->department->name : ($emp->department ?: 'N/A'),
                    $emp->currentWorkProfile && $emp->currentWorkProfile->location ? $emp->currentWorkProfile->location->name : 'N/A',
                    $leaveTypeName,
                    Carbon::create($year, $month, 1)->format('M-Y'),
                    $opening,
                    $activity,
                    $correction,
                    $closing
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function transferBalance(Request $request)
    {
        $request->validate([
            'from_leave_type_id' => 'required|exists:leave_types,id',
            'to_leave_type_id' => 'required|exists:leave_types,id|different:from_leave_type_id',
            'days' => 'required|numeric|min:0.5',
            'employee_id' => 'nullable'
        ]);

        $businessId = session('active_business_id', auth()->user()->active_business_id ?? 7);
        $fromType = LeaveType::findOrFail($request->from_leave_type_id);
        $toType = LeaveType::findOrFail($request->to_leave_type_id);
        $days = (float) $request->days;
        $now = now();

        try {
            DB::beginTransaction();

            $query = Employee::where('business_id', $businessId);
            if ($request->employee_id && $request->employee_id != 'all') {
                $query->where('id', $request->employee_id);
            }
            $employees = $query->get();

            $transferredCount = 0;
            foreach ($employees as $emp) {
                $targetUserId = $emp->user_id ?: $emp->id;

                $fromBalance = LeaveBalance::firstOrCreate(
                    ['employee_id' => $targetUserId, 'leave_type_id' => $fromType->id, 'business_id' => $businessId],
                    ['balance' => 0]
                );

                if ($fromBalance->balance < $days && $request->employee_id != 'all') {
                    return response()->json([
                        'success' => false,
                        'message' => "Employee {$emp->employee_code} has only {$fromBalance->balance} days in {$fromType->name}."
                    ], 422);
                }

                $transferAmount = min($fromBalance->balance, $days);
                if ($transferAmount <= 0) continue;

                $fromBalance->balance -= $transferAmount;
                $fromBalance->save();

                $toBalance = LeaveBalance::firstOrCreate(
                    ['employee_id' => $targetUserId, 'leave_type_id' => $toType->id, 'business_id' => $businessId],
                    ['balance' => 0]
                );
                $toBalance->balance += $transferAmount;
                $toBalance->save();

                LeaveBalanceHistory::create([
                    'business_id' => $businessId,
                    'employee_id' => $targetUserId,
                    'leave_type_id' => $fromType->id,
                    'action' => 'correction',
                    'days' => -$transferAmount,
                    'reason' => "Transferred to {$toType->name}",
                    'created_at' => $now,
                    'updated_at' => $now
                ]);

                LeaveBalanceHistory::create([
                    'business_id' => $businessId,
                    'employee_id' => $targetUserId,
                    'leave_type_id' => $toType->id,
                    'action' => 'correction',
                    'days' => $transferAmount,
                    'reason' => "Transferred from {$fromType->name}",
                    'created_at' => $now,
                    'updated_at' => $now
                ]);

                $transferredCount++;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Successfully transferred {$days} days from {$fromType->name} to {$toType->name} for {$transferredCount} employee(s)."
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Transfer failed: ' . $e->getMessage()], 500);
        }
    }
}
