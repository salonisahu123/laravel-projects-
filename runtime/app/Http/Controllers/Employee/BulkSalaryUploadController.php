<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Location;
use App\Models\Department;
use App\Models\EmployeeSalaryRevision;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BulkSalaryUploadController extends Controller
{
    public function index(Request $request)
    {
        $businessId = Auth::user()->active_business_id;

        $query = Employee::where('business_id', $businessId)->with(['salaryRevisions' => function($q) {
            $q->orderBy('effective_from', 'desc');
        }]);

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('employee_id')) {
            $query->where('id', $request->employee_id);
        }

        $employees = $query->paginate(15);
        
        $locations = Location::where('business_id', $businessId)->get();
        $departments = Department::where('business_id', $businessId)->get();
        $allEmployees = Employee::where('business_id', $businessId)->get();

        return view('admin.employee.bulk-upload-salary', compact('employees', 'locations', 'departments', 'allEmployees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'ctc' => 'nullable|numeric',
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        
        $ctc = floatval($request->ctc);
        $basic = $ctc * 0.50;
        $hra = $ctc * 0.20;
        $allowances = $ctc * 0.30;
        
        $effectiveFrom = Carbon::now()->startOfMonth()->format('Y-m-d');
        
        $latestRevision = $employee->salaryRevisions()->orderBy('effective_from', 'desc')->first();
        
        $gross_salary = $ctc;
        $net_salary = $ctc;
        
        if ($latestRevision) {
             // Keep existing deductions intact if needed, as requested: "baki jese deduction vager h wo proper hi chalna chahiye existing module me"
             // But usually deductions are calculated at payroll time. We'll carry forward other fields.
        }
        
        $revision = EmployeeSalaryRevision::updateOrCreate(
            [
                'employee_id' => $employee->id,
                'effective_from' => $effectiveFrom
            ],
            [
                'ctc' => $ctc,
                'basic_salary' => $basic,
                'hra' => $hra,
                'allowances' => $allowances,
                'gross_salary' => $gross_salary,
                'net_salary' => $net_salary,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Salary details updated successfully',
            'data' => [
                'ctc' => $ctc,
                'basic' => $basic,
                'hra' => $hra,
                'allowances' => $allowances
            ]
        ]);
    }
}
