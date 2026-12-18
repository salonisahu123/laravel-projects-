<?php

namespace App\Http\Controllers\DataCapture;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusinessUnit;
use App\Models\Location;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeTdsCapture;
use App\Models\IncomeTaxSetting;
use Illuminate\Support\Facades\DB;

class TdsController extends Controller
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

        $departments = Department::where('business_id', $businessId)->get();
        if ($departments->isEmpty()) {
            $departments = Department::all();
        }

        $incomeTaxSetting = IncomeTaxSetting::where('business_id', $businessId)->first();
        $isGlobalTdsEnabled = $incomeTaxSetting ? (bool)$incomeTaxSetting->enable_tds_deduction : true;

        $payrollMonth = $request->input('payroll_month', '2026-10');

        $query = Employee::with(['currentWorkProfile.designation', 'currentWorkProfile.department'])
            ->where('business_id', $businessId)
            ->where(function($q) {
                $q->where('status', 'Active')->orWhereNull('status');
            });

        if ($request->filled('business_unit_id')) {
            $buId = $request->business_unit_id;
            $query->whereHas('workProfiles', function($q) use ($buId) {
                $q->where('business_unit_id', $buId);
            });
        }

        if ($request->filled('location_id')) {
            $locId = $request->location_id;
            $query->whereHas('workProfiles', function($q) use ($locId) {
                $q->where('location_id', $locId);
            });
        }

        if ($request->filled('department_id')) {
            $dept = Department::find($request->department_id);
            $deptName = $dept ? $dept->name : null;
            $query->where(function($q) use ($request, $deptName) {
                $q->whereHas('workProfiles', function($wq) use ($request) {
                    $wq->where('department_id', $request->department_id);
                });
                if ($deptName) {
                    $q->orWhere('department', $deptName);
                }
            });
        }

        if ($request->filled('employee_search')) {
            $term = trim($request->employee_search);
            $query->where(function($q) use ($term) {
                $q->where('first_name', 'like', "%{$term}%")
                  ->orWhere('last_name', 'like', "%{$term}%")
                  ->orWhere('employee_code', 'like', "%{$term}%")
                  ->orWhere('designation', 'like', "%{$term}%")
                  ->orWhere('department', 'like', "%{$term}%");
            });
        }

        // Order logically
        $query->orderByRaw('LENGTH(employee_code) ASC, employee_code ASC');

        $perPage = (int) $request->input('per_page', 15);
        if ($perPage < 5 || $perPage > 100) {
            $perPage = 15;
        }

        $employees = $query->paginate($perPage)->withQueryString();

        // Load TDS amounts for this page
        $employeeIds = $employees->pluck('id');
        $tdsCaptures = EmployeeTdsCapture::whereIn('employee_id', $employeeIds)
            ->where('payroll_month', $payrollMonth)
            ->get()
            ->keyBy('employee_id');

        foreach ($employees as $employee) {
            $tds = $tdsCaptures->get($employee->id);
            $employee->current_tds_amount = $tds ? (float)$tds->amount : 0;
            $employee->has_tds_capture = ($tds !== null);
        }

        return view('admin.data_capture.tds', compact(
            'businessUnits', 'locations', 'departments', 'employees', 'isGlobalTdsEnabled', 'payrollMonth'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'payroll_month' => 'required|string',
            'amount' => 'required|numeric|min:0',
        ]);

        try {
            $tds = EmployeeTdsCapture::updateOrCreate(
                [
                    'employee_id' => $request->employee_id,
                    'payroll_month' => $request->payroll_month,
                ],
                [
                    'amount' => $request->amount
                ]
            );

            return response()->json([
                'success' => true, 
                'message' => 'TDS saved successfully', 
                'data' => $tds
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Error saving data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'payroll_month' => 'required|string',
        ]);

        try {
            EmployeeTdsCapture::where('employee_id', $request->employee_id)
                ->where('payroll_month', $request->payroll_month)
                ->delete();

            return response()->json([
                'success' => true,
                'message' => 'Declaration removed successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting declaration: ' . $e->getMessage()
            ], 500);
        }
    }

    public function copyPrevious(Request $request)
    {
        $request->validate([
            'payroll_month' => 'required|string',
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'exists:employees,id'
        ]);

        try {
            $currentMonth = $request->payroll_month;
            $previousMonth = $request->input('copy_from_month', date('Y-m', strtotime($currentMonth . '-01 -1 month')));
            
            DB::beginTransaction();

            $copiedCount = 0;

            foreach ($request->employee_ids as $empId) {
                $prevTds = EmployeeTdsCapture::where('employee_id', $empId)
                    ->where('payroll_month', $previousMonth)
                    ->first();

                if ($prevTds && $prevTds->amount > 0) {
                    EmployeeTdsCapture::updateOrCreate(
                        [
                            'employee_id' => $empId,
                            'payroll_month' => $currentMonth,
                        ],
                        [
                            'amount' => $prevTds->amount
                        ]
                    );
                    $copiedCount++;
                }
            }

            DB::commit();

            return redirect()->back()->with('success', "Copied previous period TDS for {$copiedCount} employees.");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error copying TDS: ' . $e->getMessage());
        }
    }
}
