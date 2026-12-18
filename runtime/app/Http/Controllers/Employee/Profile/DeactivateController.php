<?php

namespace App\Http\Controllers\Employee\Profile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;

class DeactivateController extends Controller
{
    public function index(Request $request)
    {
        $employee = Employee::with(['assets', 'workProfiles'])->findOrFail($request->id);
        
        $assetsHold = $employee->assets()->count();
        $reportingEmployees = \App\Models\EmployeeWorkProfile::where('reporting_manager_id', $request->id)->count();
        $pendingApprovals = 0; // Mocked pending approvals
        $exitReasons = \App\Models\ExitReason::all();

        return view('admin.employee.profile.deactivate', compact('employee', 'assetsHold', 'reportingEmployees', 'pendingApprovals', 'exitReasons'));
    }

    public function deactivate(Request $request)
    {
        $employee = Employee::findOrFail($request->id);
        
        $employee->status = 'inactive';
        $employee->exit_date = $request->input('exit_date', now());
        $employee->save();

        return redirect()->route('business.employee')->with('success', 'Employee has been deactivated successfully.');
    }
}
