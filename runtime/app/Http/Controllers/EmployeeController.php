<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Business;
use App\Models\UserBusinessSession;
use Illuminate\Support\Facades\Auth;

class EmployeeController extends Controller
{
    // Dashboard Page
    public function index(Request $request)
    {
        $businessId = Auth::user()->active_business_id;
        if (!$businessId) {
            $business = \App\Models\Business::where('user_id', Auth::id())->first();
            if ($business) {
                $businessId = $business->id;
                Auth::user()->update(['active_business_id' => $businessId]);
            }
        }
        $query = \App\Models\Employee::with(['workProfiles' => function($q) {
            $q->where('is_current', true)->with('designation', 'department', 'location', 'costCenter');
        }]);
        if ($businessId) {
            $query->where('business_id', $businessId);
        }

        // Check if there is an active/inactive filter
        if ($request->has('filter_applied')) {
            $showActive = $request->has('show_active');
            $showInactive = $request->has('show_inactive');
        } else {
            $showActive = true;
            $showInactive = false;
        }

        if ($showActive && $showInactive) {
            // Show all, no status filter needed
        } elseif ($showActive) {
            $query->where(function($q) {
                $q->where('status', '!=', 'inactive')->orWhereNull('status');
            });
        } elseif ($showInactive) {
            $query->where('status', 'inactive');
        } else {
            // Both toggled off, show none
            $query->whereRaw('1 = 0');
        }

        // Search Filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        // Dropdown Filters
        $hasWorkProfileFilters = $request->filled('business_unit_id') || $request->filled('location_id') || $request->filled('cost_center_id') || $request->filled('department_id') || $request->filled('designation_id');
        
        if ($hasWorkProfileFilters) {
            $query->whereHas('workProfiles', function($q) use ($request) {
                $q->where('is_current', true);
                if ($request->filled('business_unit_id')) {
                    $q->where('business_unit_id', $request->business_unit_id);
                }
                if ($request->filled('location_id')) {
                    $q->where('location_id', $request->location_id);
                }
                if ($request->filled('cost_center_id')) {
                    $q->where('cost_center_id', $request->cost_center_id);
                }
                if ($request->filled('department_id')) {
                    $q->where('department_id', $request->department_id);
                }
                if ($request->filled('designation_id')) {
                    $q->where('designation_id', $request->designation_id);
                }
            });
        }

        $employees = $query->get();

        // Dropdowns for UI
        $departments = \App\Models\Department::where('business_id', $businessId)->get();
        $designations = \App\Models\Designation::where('business_id', $businessId)->get();
        $locations = \App\Models\Location::where('business_id', $businessId)->get();
        $costCenters = \App\Models\CostCenter::where('business_id', $businessId)->get();
        $businessUnits = \App\Models\BusinessUnit::where('business_id', $businessId)->get();

        return view('admin.employee.index', compact('employees', 'departments', 'designations', 'locations', 'costCenters', 'businessUnits'));
    }

    // Add Main Page
  
    public function toggleStatus($id)
    {
        $employee = \App\Models\Employee::findOrFail($id);
        if ($employee->status === 'inactive') {
            $employee->status = 'active';
            $employee->exit_date = null;
            if (!$employee->otp) {
                $employee->otp = rand(100000, 999999);
                $access = $employee->loginAccess()->firstOrCreate(['employee_id' => $employee->id]);
                $access->pin = $employee->otp;
                $access->save();
            }

        } else {
            $employee->status = 'inactive';
            $employee->exit_date = now();
        }
        $employee->save();
        
        return redirect()->back()->with('success', 'Employee status updated successfully.');
    }

    public function downloadStatement($id)
    {
        // This is a placeholder for downloading an employee statement pdf.
        // It should normally return a PDF stream or download.
        $employee = \App\Models\Employee::findOrFail($id);
        
        return response("Employee statement for {$employee->first_name} {$employee->last_name} (Code: {$employee->employee_code})", 200, [
            'Content-Type' => 'text/plain',
            'Content-Disposition' => 'attachment; filename="Statement_'.$employee->employee_code.'.txt"',
        ]);
    }

    public function destroy($id)
    {
        $employee = \App\Models\Employee::findOrFail($id);
        $name = $employee->first_name . ' ' . $employee->last_name;
        $userId = $employee->user_id;

        // Prevent deleting own employee profile
        if ($userId && $userId === auth()->id()) {
            return redirect()->back()->with('error', 'You cannot delete your own employee profile.');
        }

        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($employee, $userId) {
                // 1. Clean up child relations safely without constraint errors
                try { \App\Models\EmployeeWorkProfile::where('employee_id', $employee->id)->delete(); } catch (\Exception $e) {}
                try { \App\Models\EmployeeProfile::where('employee_id', $employee->id)->delete(); } catch (\Exception $e) {}
                try { \App\Models\EmployeeAddress::where('employee_id', $employee->id)->delete(); } catch (\Exception $e) {}
                try { \App\Models\EmployeeDocument::where('employee_id', $employee->id)->delete(); } catch (\Exception $e) {}
                try { \App\Models\EmployeeAsset::where('employee_id', $employee->id)->delete(); } catch (\Exception $e) {}
                try { \App\Models\EmployeeFamilyMember::where('employee_id', $employee->id)->delete(); } catch (\Exception $e) {}
                try { \App\Models\EmployeeBgCheck::where('employee_id', $employee->id)->delete(); } catch (\Exception $e) {}
                try { \App\Models\EmployeeLoginAccess::where('employee_id', $employee->id)->delete(); } catch (\Exception $e) {}
                try { \App\Models\EmployeeActivityLog::where('employee_id', $employee->id)->delete(); } catch (\Exception $e) {}
                try { \App\Models\EmployeeSalaryRevision::where('employee_id', $employee->id)->delete(); } catch (\Exception $e) {}
                try { \App\Models\EmployeeSalaryDeduction::where('employee_id', $employee->id)->delete(); } catch (\Exception $e) {}
                try { \App\Models\EmployeeSeparation::where('employee_id', $employee->id)->delete(); } catch (\Exception $e) {}
                try { \App\Models\OnboardingForm::where('employee_id', $employee->id)->delete(); } catch (\Exception $e) {}
                try { \App\Models\AppNotification::where('employee_id', $employee->id)->delete(); } catch (\Exception $e) {}
                try { \App\Models\LeaveRequest::where('employee_id', $employee->id)->orWhere('employee_id', $userId)->delete(); } catch (\Exception $e) {}
                try { \App\Models\MissingPunchRequest::where('employee_id', $employee->id)->orWhere('employee_id', $userId)->delete(); } catch (\Exception $e) {}
                try { \App\Models\WorkflowRequest::where('employee_id', $employee->id)->orWhere('user_id', $userId)->delete(); } catch (\Exception $e) {}
                try { \App\Models\EmployeeLetter::where('employee_id', $employee->id)->delete(); } catch (\Exception $e) {}

                // 2. Delete the employee record first so user foreign key releases
                $employee->delete();

                // 3. Only delete dedicated user if not an admin/owner and not shared
                if ($userId && $userId != auth()->id() && $userId > 1) {
                    $otherEmps = \App\Models\Employee::where('user_id', $userId)->count();
                    if ($otherEmps === 0) {
                        $user = \App\Models\User::find($userId);
                        if ($user && (!isset($user->role) || !in_array(strtolower($user->role), ['admin', 'superadmin', 'owner']))) {
                            try { $user->tokens()->delete(); } catch (\Exception $e) {}
                            $user->delete();
                        }
                    }
                }
            });

            return redirect()->back()->with('success', "Employee {$name} deleted successfully.");
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', "Cannot delete employee {$name} because related transactional records are locked in database.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', "Failed to delete employee: " . $e->getMessage());
        }
    }
}