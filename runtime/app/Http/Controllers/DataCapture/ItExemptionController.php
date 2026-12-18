<?php

namespace App\Http\Controllers\DataCapture;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusinessUnit;
use App\Models\Location;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeItExemption;

class ItExemptionController extends Controller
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

        $financialYear = $request->input('financial_year', '2026-27');
        $computationFrom = 'SEP-2026';

        $query = Employee::with(['currentWorkProfile.designation', 'currentWorkProfile.department'])
            ->where('business_id', $businessId)
            ->where(function($q) {
                $q->where('status', 'Active')->orWhereNull('status');
            });

        if ($request->filled('business_unit_id')) {
            $query->whereHas('workProfiles', function ($q) use ($request) {
                $q->where('business_unit_id', $request->business_unit_id);
            });
        }

        if ($request->filled('location_id')) {
            $query->whereHas('workProfiles', function ($q) use ($request) {
                $q->where('location_id', $request->location_id);
            });
        }

        if ($request->filled('department_id')) {
            $dept = Department::find($request->department_id);
            $deptName = $dept ? $dept->name : null;
            $query->where(function ($q) use ($request, $deptName) {
                $q->whereHas('workProfiles', function ($wq) use ($request) {
                    $wq->where('department_id', $request->department_id);
                });
                if ($deptName) {
                    $q->orWhere('department', $deptName);
                }
            });
        }

        if ($request->filled('employee_search')) {
            $term = trim($request->employee_search);
            $query->where(function ($q) use ($term) {
                $q->where('first_name', 'like', "%{$term}%")
                  ->orWhere('last_name', 'like', "%{$term}%")
                  ->orWhere('employee_code', 'like', "%{$term}%")
                  ->orWhere('designation', 'like', "%{$term}%")
                  ->orWhere('department', 'like', "%{$term}%");
            });
        }

        $query->orderByRaw('LENGTH(employee_code) ASC, employee_code ASC');

        $perPage = (int) $request->input('per_page', 15);
        if ($perPage < 5 || $perPage > 100) {
            $perPage = 15;
        }

        $employees = $query->paginate($perPage)->withQueryString();

        $employeeIds = $employees->pluck('id');
        $exemptions = EmployeeItExemption::whereIn('employee_id', $employeeIds)
            ->where('financial_year', $financialYear)
            ->get()
            ->keyBy('employee_id');

        foreach ($employees as $employee) {
            $exemption = $exemptions->get($employee->id);
            $employee->additional_exemptions = $exemption ? (float)$exemption->additional_exemptions : 0;
            $employee->has_exemption = ($exemption && (float)$exemption->additional_exemptions > 0);

            // Fetch monthly salary / latest revision gross
            $rev = $employee->salaryRevisions()->latest('effective_from')->first();
            $monthlySalary = 0;
            if ($rev && (float)$rev->gross_salary > 0) {
                $monthlySalary = (float)$rev->gross_salary;
            } elseif ((float)$employee->salary > 0) {
                $monthlySalary = (float)$employee->salary;
            }

            // Annual Gross
            $employee->gross_salary = $monthlySalary * 12;
            $employee->calculated_exemptions = 0.00;
            $employee->net_salary = max(0, $employee->gross_salary - $employee->calculated_exemptions - $employee->additional_exemptions);
        }

        return view('admin.data_capture.it_exemptions', compact(
            'businessUnits',
            'locations',
            'departments',
            'employees',
            'financialYear',
            'computationFrom'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'financial_year' => 'required|string',
            'additional_exemptions' => 'required|numeric|min:0'
        ]);

        try {
            $amount = (float) $request->additional_exemptions;

            $exemption = EmployeeItExemption::updateOrCreate(
                [
                    'employee_id' => $request->employee_id,
                    'financial_year' => $request->financial_year,
                ],
                [
                    'additional_exemptions' => $amount
                ]
            );

            // Compute new net salary
            $employee = Employee::find($request->employee_id);
            $rev = $employee->salaryRevisions()->latest('effective_from')->first();
            $monthlySalary = 0;
            if ($rev && (float)$rev->gross_salary > 0) {
                $monthlySalary = (float)$rev->gross_salary;
            } elseif ((float)$employee->salary > 0) {
                $monthlySalary = (float)$employee->salary;
            }
            $grossSalary = $monthlySalary * 12;
            $netSalary = max(0, $grossSalary - $amount);

            return response()->json([
                'success' => true,
                'message' => 'Exemption saved successfully',
                'data' => $exemption,
                'net_salary_formatted' => number_format($netSalary, 2)
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error saving data: ' . $e->getMessage()], 500);
        }
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'financial_year' => 'required|string',
        ]);

        try {
            EmployeeItExemption::where([
                'employee_id' => $request->employee_id,
                'financial_year' => $request->financial_year,
            ])->delete();

            // Compute reset net salary
            $employee = Employee::find($request->employee_id);
            $rev = $employee->salaryRevisions()->latest('effective_from')->first();
            $monthlySalary = 0;
            if ($rev && (float)$rev->gross_salary > 0) {
                $monthlySalary = (float)$rev->gross_salary;
            } elseif ((float)$employee->salary > 0) {
                $monthlySalary = (float)$employee->salary;
            }
            $grossSalary = $monthlySalary * 12;

            return response()->json([
                'success' => true,
                'message' => 'Exemption deleted successfully',
                'net_salary_formatted' => number_format($grossSalary, 2)
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error deleting data: ' . $e->getMessage()], 500);
        }
    }
}
