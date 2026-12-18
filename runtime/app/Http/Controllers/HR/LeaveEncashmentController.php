<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\LeaveType;
use App\Models\LeaveBalance;
use App\Models\LeaveBalanceHistory;
use App\Models\LeaveEncashment;
use App\Models\Location;
use App\Models\Department;
use App\Models\CostCenter;
use App\Models\BusinessUnit;
use App\Models\SalaryComponent;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LeaveEncashmentController extends Controller
{
    public function index(Request $request)
    {
        $businessId = session('active_business_id', auth()->user()->active_business_id ?? 7);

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
        $balanceMonth = (int) $request->input('balance_month', $month);
        $balanceYear = (int) $request->input('balance_year', $year);

        $selectedLeaveTypeId = $request->input('leave_type_id', $leaveTypes->first()->id ?? null);
        $locationId = $request->input('location_id');
        $costCenterId = $request->input('cost_center_id');
        $departmentId = $request->input('department_id');
        $employeeSearch = $request->input('employee_search');
        $balanceAbove = (float) $request->input('balance_above', 0);
        $components = (array) $request->input('components', ['basic']); // default basic selected

        $employees = collect();
        $eligibleCount = 0;
        $totalPayable = 0;

        // Auto-generate if not explicitly passed, or when action == 'generate'
        $shouldGenerate = $request->has('action') ? ($request->action == 'generate') : true;

        if ($shouldGenerate && $selectedLeaveTypeId) {
            $query = Employee::with([
                'currentWorkProfile.designation',
                'currentWorkProfile.department',
                'currentWorkProfile.location',
                'currentWorkProfile.costCenter',
                'leaveBalances' => function ($q) use ($selectedLeaveTypeId) {
                    $q->where('leave_type_id', $selectedLeaveTypeId);
                }
            ])
            ->where('business_id', $businessId)
            ->where(function ($q) {
                $q->where('status', 'Active')->orWhereNull('status');
            });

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

            $allCandidates = $query->get();

            // Fetch any existing processed encashments for this period and leave type
            $existingEncashments = LeaveEncashment::where('business_id', $businessId)
                ->where('leave_type_id', $selectedLeaveTypeId)
                ->where('period_month', $month)
                ->where('period_year', $year)
                ->get()
                ->keyBy('employee_id');

            foreach ($allCandidates as $emp) {
                $balanceRecord = $emp->leaveBalances->first();
                $balance = $balanceRecord ? (float) $balanceRecord->balance : 0;

                // Check if already processed
                $processedRecord = $existingEncashments->get($emp->id);

                if ($processedRecord) {
                    $emp->is_processed = true;
                    $emp->leave_balance = (float) $processedRecord->leave_balance;
                    $emp->daily_salary = (float) $processedRecord->daily_salary;
                    $emp->max_encashment = (float) $processedRecord->encashment_days;
                    $emp->encashment_amount = (float) $processedRecord->encashment_amount;
                    $employees->push($emp);
                    $eligibleCount++;
                    $totalPayable += $emp->encashment_amount;
                } elseif ($balance > $balanceAbove) {
                    // Calculate Daily Salary from employee monthly salary or basic salary
                    $monthlySalary = (float) ($emp->salary > 0 ? $emp->salary : 24000);
                    
                    // Component multiplier
                    $compMultiplier = 1.0;
                    if (in_array('basic', $components) && in_array('hra', $components)) {
                        $compMultiplier = 1.0; // 100% of gross
                    } elseif (in_array('basic', $components)) {
                        $compMultiplier = 0.60; // 60% Basic
                    } elseif (in_array('hra', $components)) {
                        $compMultiplier = 0.40; // 40% HRA
                    }

                    $dailySalary = round(($monthlySalary * $compMultiplier) / 30, 2);
                    $eligibleDays = max(0, $balance - $balanceAbove);
                    $encashmentAmount = round($eligibleDays * $dailySalary, 2);

                    $emp->is_processed = false;
                    $emp->leave_balance = $balance;
                    $emp->daily_salary = $dailySalary;
                    $emp->max_encashment = $eligibleDays;
                    $emp->encashment_amount = $encashmentAmount;

                    $employees->push($emp);
                    $eligibleCount++;
                    $totalPayable += $encashmentAmount;
                }
            }
        }

        // Fetch recent encashment history for History modal
        $historyList = LeaveEncashment::with(['employee', 'leaveType'])
            ->where('business_id', $businessId)
            ->orderBy('id', 'desc')
            ->limit(50)
            ->get();

        $hasProcessed = LeaveEncashment::where('business_id', $businessId)
            ->where('period_month', $month)
            ->where('period_year', $year)
            ->where('leave_type_id', $selectedLeaveTypeId)
            ->exists();

        return view('admin.hr.leave_encashment.index', compact(
            'employees',
            'locations',
            'costCenters',
            'departments',
            'leaveTypes',
            'month',
            'year',
            'balanceMonth',
            'balanceYear',
            'selectedLeaveTypeId',
            'locationId',
            'costCenterId',
            'departmentId',
            'employeeSearch',
            'balanceAbove',
            'components',
            'eligibleCount',
            'totalPayable',
            'historyList',
            'hasProcessed'
        ));
    }

    public function process(Request $request)
    {
        $request->validate([
            'encashments' => 'required|array',
            'encashments.*.employee_id' => 'required|exists:employees,id',
            'encashments.*.days' => 'required|numeric|min:0.5',
            'leave_type_id' => 'required|exists:leave_types,id',
            'month' => 'required|numeric',
            'year' => 'required|numeric'
        ]);

        $businessId = session('active_business_id', auth()->user()->active_business_id ?? 7);
        $recordDate = Carbon::create($request->year, $request->month, 1)->endOfMonth();

        try {
            DB::beginTransaction();

            $processedCount = 0;
            $totalAmount = 0;

            foreach ($request->encashments as $data) {
                $emp = Employee::findOrFail($data['employee_id']);
                $targetUserId = $emp->user_id ?: $emp->id;
                $days = (float) $data['days'];
                $dailySalary = isset($data['daily_salary']) ? (float)$data['daily_salary'] : round(($emp->salary > 0 ? $emp->salary : 24000) / 30, 2);
                $amount = round($days * $dailySalary, 2);

                $balance = LeaveBalance::where([
                    'employee_id' => $targetUserId,
                    'leave_type_id' => $request->leave_type_id,
                    'business_id' => $businessId
                ])->first();

                $currentBalance = $balance ? (float) $balance->balance : 0;

                // Deduct from leave balance
                if ($balance && $balance->balance >= $days) {
                    $balance->balance -= $days;
                    $balance->save();
                }

                // Log debit history
                LeaveBalanceHistory::create([
                    'business_id' => $businessId,
                    'employee_id' => $targetUserId,
                    'leave_type_id' => $request->leave_type_id,
                    'action' => 'debit',
                    'days' => $days,
                    'reason' => 'Leave Encashment (' . Carbon::create($request->year, $request->month, 1)->format('M-Y') . ')',
                    'created_at' => $recordDate,
                    'updated_at' => $recordDate,
                ]);

                // Store or update in leave_encashments
                LeaveEncashment::updateOrCreate(
                    [
                        'business_id' => $businessId,
                        'employee_id' => $emp->id,
                        'leave_type_id' => $request->leave_type_id,
                        'period_month' => $request->month,
                        'period_year' => $request->year,
                    ],
                    [
                        'user_id' => $targetUserId,
                        'leave_balance' => $currentBalance,
                        'daily_salary' => $dailySalary,
                        'encashment_days' => $days,
                        'encashment_amount' => $amount,
                        'status' => 'Processed',
                        'processed_by' => auth()->id()
                    ]
                );

                $processedCount++;
                $totalAmount += $amount;
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'success' => true,
                'message' => "Successfully processed leave encashment for {$processedCount} employees (Total: ₹" . number_format($totalAmount, 2) . "). Added to payroll!"
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'success' => false,
                'message' => 'Error processing encashment: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'month' => 'required|numeric',
            'year' => 'required|numeric'
        ]);

        $businessId = session('active_business_id', auth()->user()->active_business_id ?? 7);

        try {
            DB::beginTransaction();

            $encashments = LeaveEncashment::where('business_id', $businessId)
                ->where('leave_type_id', $request->leave_type_id)
                ->where('period_month', $request->month)
                ->where('period_year', $request->year)
                ->get();

            if ($encashments->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'success' => false,
                    'message' => 'No processed encashments found to delete for this period.'
                ], 404);
            }

            $restoredCount = 0;
            foreach ($encashments as $enc) {
                $targetUserId = $enc->user_id;

                // Re-credit the deducted balance
                $balance = LeaveBalance::where([
                    'employee_id' => $targetUserId,
                    'leave_type_id' => $enc->leave_type_id,
                    'business_id' => $businessId
                ])->first();

                if ($balance) {
                    $balance->balance += (float) $enc->encashment_days;
                    $balance->save();
                }

                // Log reversal in history
                LeaveBalanceHistory::create([
                    'business_id' => $businessId,
                    'employee_id' => $targetUserId,
                    'leave_type_id' => $enc->leave_type_id,
                    'action' => 'credit',
                    'days' => (float) $enc->encashment_days,
                    'reason' => 'Leave Encashment Reversal (' . Carbon::create($request->year, $request->month, 1)->format('M-Y') . ')',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $enc->delete();
                $restoredCount++;
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'success' => true,
                'message' => "Encashment deleted and leave balances restored for {$restoredCount} employees."
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'success' => false,
                'message' => 'Error deleting encashment: ' . $e->getMessage()
            ], 500);
        }
    }

    public function export(Request $request)
    {
        $businessId = session('active_business_id', auth()->user()->active_business_id ?? 7);
        $month = (int) $request->input('month', 9);
        $year = (int) $request->input('year', 2026);
        $selectedLeaveTypeId = $request->input('leave_type_id');
        $leaveType = LeaveType::find($selectedLeaveTypeId);
        $leaveTypeName = $leaveType ? $leaveType->name : 'Leave';

        $query = Employee::with([
            'currentWorkProfile.designation',
            'currentWorkProfile.department',
            'currentWorkProfile.location',
            'leaveBalances' => function ($q) use ($selectedLeaveTypeId) {
                if ($selectedLeaveTypeId) $q->where('leave_type_id', $selectedLeaveTypeId);
            }
        ])
        ->where('business_id', $businessId)
        ->where(function ($q) {
            $q->where('status', 'Active')->orWhereNull('status');
        })
        ->orderByRaw('LENGTH(employee_code) ASC, employee_code ASC');

        $employees = $query->get();

        $fileName = "Leave_Encashment_" . strtoupper(Carbon::create($year, $month, 1)->format('M_Y')) . ".csv";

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
                'SN',
                'Employee Code',
                'Employee Name',
                'Designation',
                'Department',
                'Location',
                'Leave Type',
                'Period',
                'Leave Balance',
                'Daily Salary',
                'Encashment Days',
                'Encashment Amount'
            ]);

            $sn = 1;
            foreach ($employees as $emp) {
                $balance = (float) ($emp->leaveBalances->first()->balance ?? 0);
                if ($balance <= 0) continue;

                $monthlySalary = (float) ($emp->salary > 0 ? $emp->salary : 24000);
                $dailySalary = round($monthlySalary / 30, 2);
                $days = $balance;
                $amount = round($days * $dailySalary, 2);

                fputcsv($file, [
                    $sn++,
                    $emp->employee_code,
                    trim($emp->first_name . ' ' . $emp->last_name),
                    $emp->currentWorkProfile && $emp->currentWorkProfile->designation ? $emp->currentWorkProfile->designation->name : ($emp->designation ?: 'N/A'),
                    $emp->currentWorkProfile && $emp->currentWorkProfile->department ? $emp->currentWorkProfile->department->name : ($emp->department ?: 'N/A'),
                    $emp->currentWorkProfile && $emp->currentWorkProfile->location ? $emp->currentWorkProfile->location->name : 'N/A',
                    $leaveTypeName,
                    Carbon::create($year, $month, 1)->format('M-Y'),
                    $balance,
                    $dailySalary,
                    $days,
                    $amount
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
