<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BulkUpdateController extends Controller
{
    public function biometric(Request $request)
    {
        $business_id = \Illuminate\Support\Facades\Auth::user()->active_business_id;

        $query = \App\Models\Employee::with(['profile', 'currentWorkProfile.location', 'currentWorkProfile.department', 'currentWorkProfile.designation'])
            ->where('business_id', $business_id);

        if ($request->filled('location_id')) {
            $query->whereHas('currentWorkProfile', function($q) use ($request) {
                $q->where('location_id', $request->location_id);
            });
        }
        if ($request->filled('department_id')) {
            $query->whereHas('currentWorkProfile', function($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }
        if ($request->filled('employee_name')) {
            $query->where(function ($q) use ($request) {
                $q->where('first_name', 'like', '%' . $request->employee_name . '%')
                  ->orWhere('last_name', 'like', '%' . $request->employee_name . '%')
                  ->orWhere('employee_code', 'like', '%' . $request->employee_name . '%');
            });
        }
        if ($request->filled('biometric_code')) {
            $query->whereHas('profile', function($q) use ($request) {
                $q->where('biometric_code', 'like', '%' . $request->biometric_code . '%');
            });
        }

        $employees = $query->paginate(10);
        
        $locations = \App\Models\Location::where('business_id', $business_id)->get();
        $departments = \App\Models\Department::where('business_id', $business_id)->get();

        return view('admin.bulk.biometric', compact('employees', 'locations', 'departments'));
    }

    public function updateBiometric(Request $request)
    {
        $business_id = \Illuminate\Support\Facades\Auth::user()->active_business_id;

        $request->validate([
            'biometric_codes' => 'required|array',
            'biometric_codes.*' => [
                'nullable',
                'distinct',
                function ($attribute, $value, $fail) use ($business_id) {
                    if (empty($value)) return;
                    
                    $employee_id = explode('.', $attribute)[1];
                    
                    $exists = \App\Models\EmployeeProfile::where('biometric_code', $value)
                        ->where('employee_id', '!=', $employee_id)
                        ->whereHas('employee', function($q) use ($business_id) {
                            $q->where('business_id', $business_id);
                        })
                        ->exists();
                        
                    if ($exists) {
                        $fail("The biometric code {$value} is already in use by another employee.");
                    }
                }
            ]
        ], [
            'biometric_codes.*.distinct' => 'You have entered duplicate biometric codes.'
        ]);

        foreach ($request->biometric_codes as $employee_id => $code) {
            $employee = \App\Models\Employee::where('id', $employee_id)->where('business_id', $business_id)->first();
            if ($employee) {
                $profile = \App\Models\EmployeeProfile::firstOrCreate(['employee_id' => $employee->id]);
                $profile->biometric_code = $code;
                $profile->save();
            }
        }

        return redirect()->back()->with('success', 'Biometric codes updated successfully.');
    }

    public function options()
    {
        $business_id = \Illuminate\Support\Facades\Auth::user()->active_business_id;

        $businessUnits = \App\Models\BusinessUnit::where('business_id', $business_id)->get();
        $locations = \App\Models\Location::where('business_id', $business_id)->get();
        $costCenters = \App\Models\CostCenter::where('business_id', $business_id)->get();
        $departments = \App\Models\Department::where('business_id', $business_id)->get();
        $designations = \App\Models\Designation::where('business_id', $business_id)->get();

        $weekOffPolicies = \App\Models\WeekOffPolicy::where('business_id', $business_id)->get();
        $overtimePolicies = \App\Models\OvertimePolicy::where('business_id', $business_id)->get();
        $leavePolicies = \App\Models\LeavePolicy::where('business_id', $business_id)->get();
        $timeRules = \App\Models\TimeRule::where('business_id', $business_id)->get();
        
        return view('admin.bulk.options', compact(
            'businessUnits', 'locations', 'costCenters', 'departments', 'designations',
            'weekOffPolicies', 'overtimePolicies', 'leavePolicies', 'timeRules'
        ));
    }

    public function getEmployeeCount(Request $request)
    {
        $business_id = \Illuminate\Support\Facades\Auth::user()->active_business_id;

        $query = \App\Models\Employee::where('business_id', $business_id)->where('status', 'Active');

        $selectAll = filter_var($request->select_all, FILTER_VALIDATE_BOOLEAN);
        
        if ($selectAll) {
            // Select all employees of the business
            $count = $query->count();
        } else {
            // Check if at least one filter is applied
            if (empty($request->business_units) && empty($request->locations) && empty($request->cost_centers) && empty($request->departments) && empty($request->designations)) {
                $count = 0;
            } else {
                $query->whereHas('currentWorkProfile', function ($q) use ($request) {
                    if (!empty($request->business_units)) {
                        $q->whereIn('business_unit_id', $request->business_units);
                    }
                    if (!empty($request->locations)) {
                        $q->whereIn('location_id', $request->locations);
                    }
                    if (!empty($request->cost_centers)) {
                        $q->whereIn('cost_center_id', $request->cost_centers);
                    }
                    if (!empty($request->departments)) {
                        $q->whereIn('department_id', $request->departments);
                    }
                    if (!empty($request->designations)) {
                        $q->whereIn('designation_id', $request->designations);
                    }
                });
                $count = $query->count();
            }
        }

        return response()->json(['count' => $count]);
    }

    public function updateOptions(Request $request)
    {
        $business_id = \Illuminate\Support\Facades\Auth::user()->active_business_id;

        // Get matching employees
        $query = \App\Models\Employee::where('business_id', $business_id)->where('status', 'Active');

        $selectAll = filter_var($request->filters['select_all'] ?? false, FILTER_VALIDATE_BOOLEAN);
        
        if ($selectAll) {
            $employees = $query->get();
        } else {
            if (empty($request->filters['business_units']) && empty($request->filters['locations']) && empty($request->filters['cost_centers']) && empty($request->filters['departments']) && empty($request->filters['designations'])) {
                $employees = collect(); // empty collection
            } else {
                $query->whereHas('currentWorkProfile', function ($q) use ($request) {
                    if (!empty($request->filters['business_units'])) {
                        $q->whereIn('business_unit_id', $request->filters['business_units']);
                    }
                    if (!empty($request->filters['locations'])) {
                        $q->whereIn('location_id', $request->filters['locations']);
                    }
                    if (!empty($request->filters['cost_centers'])) {
                        $q->whereIn('cost_center_id', $request->filters['cost_centers']);
                    }
                    if (!empty($request->filters['departments'])) {
                        $q->whereIn('department_id', $request->filters['departments']);
                    }
                    if (!empty($request->filters['designations'])) {
                        $q->whereIn('designation_id', $request->filters['designations']);
                    }
                });
                $employees = $query->get();
            }
        }

        if ($employees->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'No employees selected.']);
        }

        // Apply setting
        $setting = $request->setting; // e.g. 'weekoff_policy'
        $value = $request->value; // e.g. policy id or 'Turn ON'/'Turn OFF'

        foreach ($employees as $emp) {
            // Find current policy
            $policy = \App\Models\EmployeePolicy::where('employee_id', $emp->id)->where('is_current', true)->first();
            
            if (!$policy) {
                // If they have no policy, create a base one
                $policy = \App\Models\EmployeePolicy::create([
                    'employee_id' => $emp->id,
                    'business_id' => $business_id,
                    'effective_from' => date('Y-m-d'),
                    'is_current' => true,
                    'updated_by' => auth()->id() ?? 1,
                ]);
            }

            if ($setting === 'weekoff_policy') {
                $policy->update(['week_off_policy_id' => $value]);
            } elseif ($setting === 'overtime_policy') {
                $policy->update(['overtime_policy_id' => $value === 'na' ? null : $value]);
            } elseif ($setting === 'leave_policies') {
                $policy->leavePolicies()->sync($value ?? []);
            } elseif ($setting === 'time_rules') {
                $policy->timeRules()->sync($value ?? []);
            }

            // Community Feed
            if ($setting === 'Make Community Admin') {
                \App\Models\EmployeeLoginAccess::updateOrCreate(['employee_id' => $emp->id], ['make_wall_admin' => $value === 'ON']);
            } elseif ($setting === 'Allow Posting') {
                \App\Models\EmployeeLoginAccess::updateOrCreate(['employee_id' => $emp->id], ['allow_wall_posting' => $value === 'ON']);
            } elseif ($setting === 'Allow Commenting') {
                \App\Models\EmployeeLoginAccess::updateOrCreate(['employee_id' => $emp->id], ['allow_wall_comments' => $value === 'ON']);
            }
            
            // Workman Options
            if ($setting === 'PIN Never Expires') {
                \App\Models\EmployeeLoginAccess::updateOrCreate(['employee_id' => $emp->id], ['pin_never_expires' => $value === 'ON']);
            } elseif ($setting === 'Allow Multi-Device Logins') {
                \App\Models\EmployeeLoginAccess::updateOrCreate(['employee_id' => $emp->id], ['multi_device' => $value === 'ON']);
            }

            // Attendance & Punches
            if ($setting === 'Enable Selfie Punch') {
                \App\Models\EmployeePermission::updateOrCreate(['employee_id' => $emp->id], ['selfie_at_all_locations' => $value === 'ON']);
            } elseif ($setting === 'Enable Missed Punch') {
                \App\Models\EmployeePermission::updateOrCreate(['employee_id' => $emp->id], ['missed_punch' => $value === 'ON']);
            } elseif ($setting === 'Enable Web/Chat Punch') {
                \App\Models\EmployeePermission::updateOrCreate(['employee_id' => $emp->id], ['web_chat_punch' => $value === 'ON']);
            } elseif ($setting === 'Enable Time Relaxation') {
                \App\Models\EmployeePermission::updateOrCreate(['employee_id' => $emp->id], ['time_relaxation' => $value === 'ON']);
            } elseif ($setting === 'Scan at all locations') {
                \App\Models\EmployeePermission::updateOrCreate(['employee_id' => $emp->id], ['scan_at_all_locations' => $value === 'ON']);
            } elseif ($setting === 'Ignore Time Strikes') {
                \App\Models\EmployeePermission::updateOrCreate(['employee_id' => $emp->id], ['ignore_time_strikes' => $value === 'ON']);
            } elseif ($setting === 'Missed Punch Limit') {
                \App\Models\EmployeePermission::updateOrCreate(['employee_id' => $emp->id], ['missed_punch_limit' => $value]);
            } elseif ($setting === 'Strike Exemption Limit') {
                \App\Models\EmployeePermission::updateOrCreate(['employee_id' => $emp->id], ['strike_exemption_limit' => $value]);
            }

            // Salary Options mapping
            $salaryOptionsMappings = [
                'DO NOT Deduct ESI' => 'esi_do_not_deduct',
                'Deduct ESI Above Ceiling' => 'esi_above_ceiling',
                'DO NOT Deduct PF' => 'pf_do_not_deduct',
                'DO NOT Deduct Pension (PF)' => 'pf_no_pension',
                'Deduct PF Above Ceiling(Employee)' => 'pf_above_ceiling_employee',
                'Deduct PF Above Ceiling(Employer)' => 'pf_above_ceiling_employer',
                'Deduct PF on Gross Salary' => 'pf_on_gross',
                'Deduct PF Extra Contribution' => 'pf_extra',
                'DO NOT Deduct Professional Tax' => 'pt_do_not_deduct',
                'Professional Tax State' => 'pt_state',
                'DO NOT Deduct Income Tax (TDS)' => 'tds_do_not_deduct',
                'Income Tax Regime' => 'it_regime',
                'DO NOT Deduct LWF' => 'lwf_do_not_deduct',
                'LWF State' => 'lwf_state',
            ];

            if (array_key_exists($setting, $salaryOptionsMappings)) {
                $optionKey = $salaryOptionsMappings[$setting];
                
                // Get the latest salary revision
                $latestRevision = \App\Models\EmployeeSalaryRevision::where('employee_id', $emp->id)
                    ->orderBy('effective_from', 'desc')
                    ->first();
                
                if ($latestRevision) {
                    $options = is_array($latestRevision->salary_options) ? $latestRevision->salary_options : [];
                    if ($value === 'ON' || $value === 'OFF') {
                        $options[$optionKey] = ($value === 'ON') ? "1" : "0";
                    } else {
                        // For select / inputs like pt_state, it_regime
                        $options[$optionKey] = $value;
                    }
                    $latestRevision->update(['salary_options' => $options]);
                }
            }
        }

        return response()->json(['success' => true, 'message' => 'Options applied successfully to ' . $employees->count() . ' employees.']);
    }
}
