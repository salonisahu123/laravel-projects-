<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\EmployeeIdentity;
use App\Models\Location;
use App\Models\Department;
use Illuminate\Support\Facades\Auth;

class BulkBankUploadController extends Controller
{
    public function index(Request $request)
    {
        $businessId = Auth::user()->active_business_id;

        $query = Employee::where('business_id', $businessId)->with('identity');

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
        
        // Fetch all employees for the searchable dropdown
        $allEmployees = Employee::where('business_id', $businessId)
            ->where('status', 'Active')
            ->select('id', 'first_name', 'last_name', 'employee_code')
            ->orderBy('first_name')
            ->get();

        return view('admin.employee.bulk-upload-bank', compact('employees', 'locations', 'departments', 'allEmployees'));
    }

    public function downloadTemplate()
    {
        // No longer used, but kept to prevent route errors
        return redirect()->back();
    }

    public function store(Request $request)
    {
        // We will use this route for AJAX inline updates
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'bank_name' => 'nullable|string',
            'ifsc' => 'nullable|string',
            'account_number' => 'nullable|string',
            'is_verified' => 'required|boolean'
        ]);

        $employeeId = $request->employee_id;

        // Ensure employee belongs to active business
        $employee = Employee::where('id', $employeeId)
            ->where('business_id', Auth::user()->active_business_id)
            ->firstOrFail();

        $identity = EmployeeIdentity::firstOrNew(['employee_id' => $employee->id]);
        
        $identity->bank_name = $request->bank_name;
        $identity->ifsc = $request->ifsc;
        $identity->account_number = $request->account_number;
        $identity->is_bank_verified = $request->is_verified;
        $identity->save();

        return response()->json([
            'success' => true, 
            'message' => 'Updated successfully',
            'is_verified' => $identity->is_bank_verified
        ]);
    }
}

