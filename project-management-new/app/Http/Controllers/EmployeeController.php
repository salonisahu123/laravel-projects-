<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\Task;
use App\Models\Department;
use App\Models\Ticket;
use App\Models\Timesheet;
use App\Models\Permission;
use Illuminate\Http\Request;
use App\Models\Role; 
use App\Models\User;
use App\Models\Activity;
use Carbon\Carbon;
use App\Services\PerformanceService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    /**
     * Preload and enrich employee models with active tasks, projects, tickets and logged hours.
     */
    private function enrichEmployeesWithWorkStats($employees)
    {
        if ($employees->isEmpty()) {
            return $employees;
        }

        $allMemberships = DB::table('project_members')->select('project_id', 'member_id')->get()->groupBy('member_id');
        $allCreatedProjects = Project::select('id', 'auth_id')->get()->groupBy('auth_id');
        $allTasks = Task::select('id', 'assign_to', 'status')->get()->groupBy('assign_to');
        $allTickets = Ticket::select('id', 'staff_id', 'assigned_staff_ids', 'status')->get();
        $allTimesheets = Timesheet::select('id', 'auth_id', 'total_time_each')->get()->groupBy('auth_id');

        return $employees->map(function ($emp) use ($allMemberships, $allCreatedProjects, $allTasks, $allTickets, $allTimesheets) {
            $mProjects = $allMemberships->get($emp->id, collect())->pluck('project_id')->all();
            $cProjects = $allCreatedProjects->get($emp->id, collect())->pluck('id')->all();
            $projCount = count(array_unique(array_merge($mProjects, $cProjects)));

            $empTasks = $allTasks->get($emp->id, collect());
            $totalTasks = $empTasks->count();
            $openTasks = $empTasks->whereNotIn('status', ['completed', 'done'])->count();

            $empTickets = $allTickets->filter(function ($t) use ($emp) {
                if ((int)$t->staff_id === (int)$emp->id) return true;
                $staffIds = is_array($t->assigned_staff_ids) ? $t->assigned_staff_ids : json_decode((string)$t->assigned_staff_ids, true);
                if (is_array($staffIds) && in_array((int)$emp->id, array_map('intval', $staffIds), true)) return true;
                return false;
            });

            $empTimesheets = $allTimesheets->get($emp->id, collect());
            $totalHours = 0;
            foreach ($empTimesheets as $ts) {
                $val = trim((string)$ts->total_time_each);
                if (is_numeric($val)) {
                    $totalHours += (float)$val;
                } elseif (preg_match('/^(\d+):(\d+)$/', $val, $matches)) {
                    $totalHours += (int)$matches[1] + ((int)$matches[2] / 60);
                }
            }

            $emp->projects_count = $projCount;
            $emp->tasks_count = $totalTasks;
            $emp->open_tasks_count = $openTasks;
            $emp->tickets_count = $empTickets->count();
            $emp->timesheet_hours = round($totalHours, 1);
            return $emp;
        });
    }

    // ==========================================
    // INDEX
    // ==========================================
    public function index()
    {
        $authUser = Auth::user();
        $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
        $isGlobal = \App\Services\TenantManager::isGlobalView();

        $permission = Permission::where('role_id', $authUser->role_id)->first();

        if ($authUser->is_admin == 'ADM' && $isGlobal) {
            $roles = Role::where('id', '!=', 9)
                ->whereRaw("LOWER(role_name) NOT IN ('super admin', 'superadmin')")
                ->latest()
                ->get();
            $departments = Department::latest()->get();
            $employeesQuery = User::where('is_admin', 'EMP');
        } else {
            $targetCompanyId = $activeCompanyId ?: 102;
            $roles = Role::where('id', '!=', 9)
                ->whereRaw("LOWER(role_name) NOT IN ('super admin', 'superadmin')")
                ->where(function($q) use ($targetCompanyId) {
                    $q->where('company_id', $targetCompanyId)->orWhereNull('company_id');
                })
                ->latest()
                ->get();
            $departments = Department::where('company_id', $targetCompanyId)->latest()->get();

            $employeesQuery = User::where('is_admin', 'EMP')->where('company_id', $targetCompanyId);
        }

        if ($authUser->is_admin == 'ADM' || ($permission && ($permission->all_employee_view == 2 || $permission->employee_view == 2))) {
            $rawEmployees = $employeesQuery->with(['role', 'department'])->latest()->get();
        } else {
            $rawEmployees = collect();
        }

        $employees = $this->enrichEmployeesWithWorkStats($rawEmployees);

        $totalEmployees = $employees->count();
        $totalDepartments = $departments->count();
        $totalActiveTasks = $employees->sum('open_tasks_count');
        $totalLoggedHours = round($employees->sum('timesheet_hours'), 1);

        return view('Employee.index', compact(
            'employees',
            'roles',
            'departments',
            'permission',
            'totalEmployees',
            'totalDepartments',
            'totalActiveTasks',
            'totalLoggedHours'
        ));
    }

    // ==========================================
    // SAMPLE IMPORT CSV DOWNLOAD
    // ==========================================
    public function sampleImport()
    {
        $authUser = Auth::user();
        $permission = Permission::where('role_id', $authUser->role_id)->first();
        if (!($authUser->is_admin == 'ADM' || ($permission && $permission->employee_add == 2))) {
            abort(403, 'Unauthorized');
        }

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="employee_bulk_import_sample.csv"',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $columns = ['Name', 'Email', 'Mobile No', 'Role', 'Department', 'Joining Date (YYYY-MM-DD)', 'Gender', 'Address', 'Password (Optional)', 'Bio'];

        $sampleRows = [
            ['Abhishek Yadav', 'abhishek.yadav@acttconnect.com', '9876543210', 'Developer', 'Development', '2026-02-01', 'Male', 'Civil Lines, Jhansi', 'Emp@123', 'Full Stack Web Developer'],
            ['Rishika Shukla', 'rishika.smm@acttconnect.com', '8887924470', 'Digital Marketing', 'Marketing', '2026-01-15', 'Female', 'Sector 10, Jhansi', 'Emp@123', 'Lead Social Media Specialist'],
            ['Aditi Parnami', 'aditi.design@acttconnect.com', '9170281114', 'UI/UX Designer', 'Designing', '2026-03-10', 'Female', 'Noida Sector 62', 'Emp@123', 'UI/UX & Creative Brand Designer'],
        ];

        $callback = function () use ($columns, $sampleRows) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM
            fputcsv($file, $columns);
            foreach ($sampleRows as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ==========================================
    // BULK IMPORT EMPLOYEES
    // ==========================================
    public function import(Request $request)
    {
        $authUser = Auth::user();
        $permission = Permission::where('role_id', $authUser->role_id)->first();
        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->employee_add == 2))) {
            return back()->with('error', 'You do not have permission to import employees.');
        }

        $request->validate([
            'import_file'       => 'required|file|mimes:csv,txt|max:10240',
            'duplicate_action'  => 'required|in:skip,update',
            'default_password'  => 'nullable|string|min:6',
        ]);

        $file = $request->file('import_file');
        $duplicateAction = $request->input('duplicate_action', 'skip');
        $fallbackPassword = $request->input('default_password') ?: 'Emp@123';
        $companyId = \App\Services\TenantManager::getActiveCompanyId() ?: 102;

        $handle = fopen($file->getRealPath(), 'r');
        if (!$handle) {
            return redirect()->route('employees.index')->with('error', 'Could not open uploaded file.');
        }

        $bom = fread($handle, 3);
        if ($bom !== "\xEF\xBB\xBF") {
            rewind($handle);
        }

        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            return redirect()->route('employees.index')->with('error', 'The uploaded CSV file is empty.');
        }

        $headerMap = [];
        foreach ($header as $i => $col) {
            $norm = strtolower(trim(preg_replace('/[^a-zA-Z0-9]/', '', (string)$col)));
            $headerMap[$norm] = $i;
        }

        $roles = Role::where('company_id', $companyId)->get();
        $departments = Department::where('company_id', $companyId)->get();

        $company = User::find($companyId);
        $companyPrefix = strtoupper(substr($company->name ?? 'CMP', 0, 3));

        $imported = 0;
        $updated = 0;
        $skipped = 0;
        $rowNum = 1;

        while (($data = fgetcsv($handle)) !== false) {
            $rowNum++;
            if (empty(array_filter($data))) continue;

            $getVal = function ($aliases) use ($data, $headerMap) {
                foreach ($aliases as $a) {
                    if (isset($headerMap[$a]) && isset($data[$headerMap[$a]])) {
                        $v = trim((string)$data[$headerMap[$a]]);
                        if ($v !== '') return $v;
                    }
                }
                return null;
            };

            $name = $getVal(['name', 'employeename', 'fullname']);
            $email = $getVal(['email', 'employeeemail', 'emailaddress']);
            $mobile = $getVal(['mobileno', 'mobile', 'phone', 'contact']);
            $roleName = $getVal(['role', 'rolename', 'designation']);
            $deptName = $getVal(['department', 'deptname', 'dept']);
            $joiningDate = $getVal(['joiningdate', 'joining', 'doj']);
            $gender = $getVal(['gender', 'sex']);
            $address = $getVal(['address', 'location', 'city']);
            $pwd = $getVal(['password']) ?: $fallbackPassword;
            $bio = $getVal(['bio', 'about', 'notes']);

            if (!$name || !$email) {
                $skipped++;
                continue;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $skipped++;
                continue;
            }

            $cleanMobile = preg_replace('/[^0-9]/', '', (string)$mobile);
            if (strlen($cleanMobile) > 10) $cleanMobile = substr($cleanMobile, -10);
            if (strlen($cleanMobile) < 10) $cleanMobile = str_pad($cleanMobile, 10, '0', STR_PAD_RIGHT);

            // Match role
            $roleId = null;
            if ($roleName) {
                $matchedRole = $roles->first(fn($r) => strtolower(trim($r->role_name)) === strtolower($roleName));
                if ($matchedRole) $roleId = $matchedRole->id;
            }
            if (!$roleId && $roles->isNotEmpty()) {
                $defaultRole = $roles->first(fn($r) => strtolower($r->role_name) === 'employee') ?: $roles->first();
                $roleId = $defaultRole?->id;
            }

            // Match department
            $deptId = null;
            if ($deptName) {
                $matchedDept = $departments->first(fn($d) => strtolower(trim($d->dept_name)) === strtolower($deptName));
                if ($matchedDept) $deptId = $matchedDept->id;
            }

            // Clean joining date
            $parsedDate = null;
            if ($joiningDate) {
                try {
                    $parsedDate = \Carbon\Carbon::parse($joiningDate)->format('Y-m-d');
                } catch (\Throwable $e) {
                    $parsedDate = now()->format('Y-m-d');
                }
            } else {
                $parsedDate = now()->format('Y-m-d');
            }

            $existingUser = User::where('email', $email)->first();

            if ($existingUser) {
                if ($duplicateAction === 'update') {
                    $existingUser->name = $name;
                    if ($cleanMobile) $existingUser->mobile_no = $cleanMobile;
                    if ($roleId) $existingUser->role_id = $roleId;
                    if ($deptId) $existingUser->department_id = $deptId;
                    if ($parsedDate) $existingUser->joining_date = $parsedDate;
                    if ($gender) $existingUser->gender = ucfirst(strtolower($gender));
                    if ($address) $existingUser->address = $address;
                    if ($bio) $existingUser->bio = $bio;
                    if (!empty($pwd) && $pwd !== $fallbackPassword) {
                        $existingUser->password = Hash::make($pwd);
                        $existingUser->password_word = $pwd;
                    }
                    $existingUser->save();
                    $updated++;
                } else {
                    $skipped++;
                }
            } else {
                $newUser = new User();
                $newUser->name = $name;
                $newUser->email = $email;
                $newUser->mobile_no = $cleanMobile;
                $newUser->role_id = $roleId;
                $newUser->department_id = $deptId;
                $newUser->joining_date = $parsedDate;
                $newUser->gender = $gender ? ucfirst(strtolower($gender)) : null;
                $newUser->address = $address;
                $newUser->bio = $bio;
                $newUser->company_id = $companyId;
                $newUser->is_admin = 'EMP';
                $newUser->password = Hash::make($pwd);
                $newUser->password_word = $pwd;

                $roleObj = Role::find($roleId);
                $rolePrefix = strtoupper(substr($roleObj->role_name ?? 'EMP', 0, 3));
                do {
                    $uniqueNumber = rand(10000, 99999);
                    $code = 'EMP-' . $companyPrefix . '-' . $uniqueNumber . '-' . $rolePrefix;
                } while (User::where('employee_code', $code)->exists());
                $newUser->employee_code = $code;

                $newUser->save();
                $imported++;
            }
        }

        fclose($handle);

        Activity::create([
            'company_id'  => $companyId,
            'auth_id'     => $authUser->id,
            'table_name'  => 'employees',
            'table_id'    => $authUser->id,
            'operation'   => 'import',
            'description' => "Bulk imported employees: {$imported} added, {$updated} updated, {$skipped} skipped.",
        ]);

        $msg = "Bulk import completed! {$imported} employees added, {$updated} updated, {$skipped} skipped.";
        return redirect()->route('employees.index')->with('success', $msg);
    }

    // ==========================================
    // EXPORT EMPLOYEES TO EXCEL / CSV
    // ==========================================
    public function export(Request $request)
    {
        $authUser = Auth::user();
        $targetCompanyId = \App\Services\TenantManager::getActiveCompanyId() ?: 102;
        $isGlobal = \App\Services\TenantManager::isGlobalView();

        $permission = Permission::where('role_id', $authUser->role_id)->first();
        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && ($permission->all_employee_view == 2 || $permission->employee_view == 2)))) {
            abort(403, 'Unauthorized to export employees');
        }

        $employeesQuery = User::where('is_admin', 'EMP')->with(['role', 'department']);
        if (!($authUser->is_admin == 'ADM' && $isGlobal)) {
            $employeesQuery->where('company_id', $targetCompanyId);
        }

        if ($request->filled('department_id')) {
            $employeesQuery->where('department_id', $request->department_id);
        }
        if ($request->filled('role_id')) {
            $employeesQuery->where('role_id', $request->role_id);
        }

        $rawEmployees = $employeesQuery->latest()->get();
        $employees = $this->enrichEmployeesWithWorkStats($rawEmployees);

        $fileName = 'employees_directory_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $columns = [
            'Employee Code',
            'Full Name',
            'Email',
            'Mobile No',
            'Role',
            'Department',
            'Gender',
            'Joining Date',
            'Assigned Projects',
            'Total Tasks',
            'Open Tasks',
            'Assigned Tickets',
            'Timesheet Hours',
            'Address',
            'Status',
            'Created Date'
        ];

        $callback = function () use ($columns, $employees) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM for Excel
            fputcsv($file, $columns);

            foreach ($employees as $e) {
                fputcsv($file, [
                    $e->employee_code ?: ('EMP-' . $e->id),
                    $e->name,
                    $e->email,
                    $e->mobile_no,
                    optional($e->role)->role_name ?: 'Employee',
                    optional($e->department)->dept_name ?: '-',
                    $e->gender ?: '-',
                    $e->joining_date ? \Carbon\Carbon::parse($e->joining_date)->format('Y-m-d') : '-',
                    $e->projects_count ?? 0,
                    $e->tasks_count ?? 0,
                    $e->open_tasks_count ?? 0,
                    $e->tickets_count ?? 0,
                    $e->timesheet_hours ?? 0,
                    $e->address ?: '-',
                    $e->status ?: 'Active',
                    $e->created_at ? $e->created_at->format('Y-m-d') : '-',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ==========================================
    // CREATE
    // ==========================================
    public function create()
    {
        $authUser = Auth::user();
        $targetCompanyId = \App\Services\TenantManager::getActiveCompanyId() ?: 102;

        $permission = Permission::where('role_id', $authUser->role_id)->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->employee_add == 2))) {
            return back()->with('error', 'You do not have permission to add employee');
        }

        $roles = Role::where('id', '!=', 9)
            ->whereRaw("LOWER(role_name) NOT IN ('super admin', 'superadmin')")
            ->where(function($q) use ($targetCompanyId) {
                $q->where('company_id', $targetCompanyId)->orWhereNull('company_id');
            })
            ->get();
        $departments = Department::where('company_id', $targetCompanyId)->get();

        return view('Employee.create', compact('roles', 'departments'));
    }

    // ==========================================
    // STORE
    // ==========================================
    public function store(Request $request)
    {
        $authUser = Auth::user();
        $permission = Permission::where('role_id', $authUser->role_id)->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->employee_add == 2))) {
            return back()->with('error', 'You do not have permission');
        }

        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:users,email',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $companyId = \App\Services\TenantManager::getActiveCompanyId() ?: 102;

        $user = new User();

        $user->name = $request->name;
        $user->email = $request->email;
        $user->mobile_no = $request->mobile_no;
        $user->role_id = $request->role_id;
        $user->department_id = $request->department_id;
        $user->joining_date = $request->joining_date;

        $user->bio = $request->bio;
        $user->address = $request->address;

        $user->is_admin = 'EMP';
        $user->company_id = $companyId;

        $user->password = Hash::make($request->password);
        $user->password_word = $request->password;

        $company = User::find($companyId);

        $companyName = $company->name ?? 'CMP';
        $companyPrefix = strtoupper(substr($companyName, 0, 3));

        $role = Role::find($request->role_id);
        $rolePrefix = strtoupper(substr($role->role_name ?? 'EMP', 0, 3));

        do {
            $uniqueNumber = rand(10000, 99999);
            $code = 'EMP-' . $companyPrefix . '-' . $uniqueNumber . '-' . $rolePrefix;
        } while (User::where('employee_code', $code)->exists());

        $user->employee_code = $code;
        
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/employees'), $filename);
            $user->image = $filename;
        }

        $user->save();

        Activity::create([
            'company_id' => $companyId,
            'auth_id'    => $authUser->id,
            'table_name' => 'employees',
            'table_id'   => $user->id,
            'operation'  => 'create',
            'description'=> 'Created employee: '.$user->name,
        ]);

        return redirect()->route('employees.index')->with('success', 'Employee added successfully');
    }

    // ==========================================
    // EDIT
    // ==========================================
    public function edit($id)
    {
        $authUser = Auth::user();
        $targetCompanyId = \App\Services\TenantManager::getActiveCompanyId() ?: 102;
        $isGlobal = \App\Services\TenantManager::isGlobalView();

        $permission = Permission::where('role_id', $authUser->role_id)->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->employee_edit == 2))) {
            return back()->with('error', 'No permission');
        }

        $empQuery = User::where('id', $id)->where('is_admin', 'EMP');
        if (!($authUser->is_admin == 'ADM' && $isGlobal)) {
            $empQuery->where('company_id', $targetCompanyId);
        }
        $employee = $empQuery->firstOrFail();

        $roles = Role::where('id', '!=', 9)
            ->whereRaw("LOWER(role_name) NOT IN ('super admin', 'superadmin')")
            ->where(function($q) use ($targetCompanyId) {
                $q->where('company_id', $targetCompanyId)->orWhereNull('company_id');
            })
            ->get();
        $departments = Department::where('company_id', $targetCompanyId)->get();

        return view('Employee.edit', compact('employee', 'roles', 'departments'));
    }

    public function update(Request $request, $id)
    {
        $authUser = Auth::user();
        $targetCompanyId = \App\Services\TenantManager::getActiveCompanyId() ?: 102;
        $isGlobal = \App\Services\TenantManager::isGlobalView();

        $permission = Permission::where('role_id', $authUser->role_id)->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->employee_edit == 2))) {
            return back()->with('error', 'No permission');
        }

        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $empQuery = User::where('id', $id)->where('is_admin', 'EMP');
        if (!($authUser->is_admin == 'ADM' && $isGlobal)) {
            $empQuery->where('company_id', $targetCompanyId);
        }
        $user = $empQuery->firstOrFail();

        $user->name = $request->name;
        $user->email = $request->email;
        $user->mobile_no = $request->mobile_no;
        $user->role_id = $request->role_id;
        $user->department_id = $request->department_id;
        $user->joining_date = $request->joining_date;

        $user->bio = $request->bio;
        $user->address = $request->address;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
            $user->password_word = $request->password;
        }

        if ($request->hasFile('image')) {
            if ($user->image) {
                $oldPath = public_path('uploads/employees/' . $user->image);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/employees'), $filename);

            $user->image = $filename;
        }

        $user->save();

        Activity::create([
            'company_id' => $user->company_id ?: $targetCompanyId,
            'auth_id'    => $authUser->id,
            'table_name' => 'employees',
            'table_id'   => $user->id,
            'operation'  => 'update',
            'description'=> 'Updated employee: '.$user->name,
        ]);

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully');
    }

    // ==========================================
    // DELETE
    // ==========================================
    public function destroy($id)
    {
        $authUser = Auth::user();
        $targetCompanyId = \App\Services\TenantManager::getActiveCompanyId() ?: 102;
        $isGlobal = \App\Services\TenantManager::isGlobalView();

        $permission = Permission::where('role_id', $authUser->role_id)->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->employee_delete == 2))) {
            return back()->with('error', 'No permission');
        }

        $empQuery = User::where('id', $id)->where('is_admin', 'EMP');
        if (!($authUser->is_admin == 'ADM' && $isGlobal)) {
            $empQuery->where('company_id', $targetCompanyId);
        }
        $employee = $empQuery->firstOrFail();

        $employee->delete();

        Activity::create([
            'company_id' => $employee->company_id ?: $targetCompanyId,
            'auth_id'    => $authUser->id,
            'table_name' => 'employees',
            'table_id'   => $id,
            'operation'  => 'delete',
            'description'=> 'Deleted employee: '.$employee->name,
        ]);

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully');
    }

    // ==========================================
    // SHOW (EMPLOYEE PROFILE + ALL RELATED INFORMATION)
    // ==========================================
    public function show($id)
    {
        $authUser = Auth::user();
        $permission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id);
            })
            ->first();

        $employee = User::with(['role', 'department'])->findOrFail($id);

        $canView = $authUser->is_admin == 'ADM'
            || (int)$authUser->id === (int)$id
            || ($authUser->is_admin == 'COM' && (int)$employee->company_id === (int)$authUser->id)
            || ($permission && ($permission->all_employee_view == 2 || $permission->employee_view == 2));

        if (!$canView) {
            abort(403, 'Unauthorized');
        }

        $task = Task::with(['project', 'assignee', 'label'])
            ->where('assign_to', $employee->id)
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'task_page');

        $ticket = Ticket::with(['user', 'project'])
            ->where(function ($q) use ($employee) {
                $q->where('staff_id', $employee->id)
                  ->orWhere('auth_id', $employee->id)
                  ->orWhereJsonContains('assigned_staff_ids', (int)$employee->id);
            })
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'ticket_page');

        $lead = Lead::with(['status', 'source', 'label'])
            ->where('auth_id', $employee->id)
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'lead_page');

        $isAdminOrManager = $authUser->is_admin == 'ADM'
            || ($permission && ($permission->all_project_view == 2 || $permission->all_employee_view == 2));

        $projects = Project::with(['client', 'label'])
            ->where(function ($q) use ($employee) {
                $q->where('auth_id', $employee->id)
                  ->orWhereHas('members', fn($m) => $m->where('users.id', $employee->id));
            })
            ->orderByDesc('updated_at')
            ->paginate(10, ['*'], 'project_page');

        // Timesheets logged by this employee
        $timesheets = Timesheet::with(['task.project'])
            ->where('auth_id', $employee->id)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'timesheet_page');

        // Total Counts & Work Metrics
        $totalProjectsCount = Project::where(function ($q) use ($employee) {
            $q->where('auth_id', $employee->id)
              ->orWhereHas('members', fn($m) => $m->where('users.id', $employee->id));
        })->count();

        $allTasksQuery = Task::where('assign_to', $employee->id);
        $totalTasksCount = (clone $allTasksQuery)->count();
        $completedTasksCount = (clone $allTasksQuery)->whereIn('status', ['completed', 'done'])->count();
        $pendingTasksCount = (clone $allTasksQuery)->whereNotIn('status', ['completed', 'done'])->count();

        $allTicketsQuery = Ticket::where(function ($q) use ($employee) {
            $q->where('staff_id', $employee->id)
              ->orWhere('auth_id', $employee->id)
              ->orWhereJsonContains('assigned_staff_ids', (int)$employee->id);
        });
        $totalTicketsCount = (clone $allTicketsQuery)->count();
        $resolvedTicketsCount = (clone $allTicketsQuery)->whereIn('status', ['closed', 'resolved'])->count();
        $openTicketsCount = (clone $allTicketsQuery)->whereNotIn('status', ['closed', 'resolved'])->count();

        $allTimesheetsList = Timesheet::where('auth_id', $employee->id)->get();
        $totalTimesheetHours = 0;
        foreach ($allTimesheetsList as $ts) {
            $val = trim((string)$ts->total_time_each);
            if (is_numeric($val)) {
                $totalTimesheetHours += (float)$val;
            } elseif (preg_match('/^(\d+):(\d+)$/', $val, $m)) {
                $totalTimesheetHours += (int)$m[1] + ((int)$m[2] / 60);
            }
        }
        $totalTimesheetHours = round($totalTimesheetHours, 1);

        $totalLeadsCount = Lead::where('auth_id', $employee->id)->count();

        // Activities Data & Stats for Employee Activity Tab
        $totalActivitiesCount = Activity::where('auth_id', $employee->id)->count();
        $activitiesData = $this->buildActivitiesData($employee->id, request());
        $activities = $activitiesData['activities'];
        $activityStats = $activitiesData['stats'];
        $activityPeriod = $activitiesData['period'];

        $employeePerformance = PerformanceService::calculateEmployeePerformance($employee);

        return view('Employee.show', compact(
            'employee',
            'task',
            'ticket',
            'lead',
            'projects',
            'timesheets',
            'totalProjectsCount',
            'totalTasksCount',
            'completedTasksCount',
            'pendingTasksCount',
            'totalTicketsCount',
            'resolvedTicketsCount',
            'openTicketsCount',
            'totalTimesheetHours',
            'totalLeadsCount',
            'totalActivitiesCount',
            'activities',
            'activityStats',
            'activityPeriod',
            'employeePerformance',
            'isAdminOrManager'
        ));
    }

    /**
     * Get base filtered activity query for an employee based on request parameters.
     */
    private function getFilteredActivitiesQuery($employeeId, Request $request)
    {
        $period = $request->input('period', 'day'); // day, week, month, year, all
        $module = $request->input('module');
        $operation = $request->input('operation');
        $search = trim((string)$request->input('search', ''));

        $query = Activity::where('auth_id', $employeeId);
        $periodLabel = '';

        if ($period === 'day') {
            $date = $request->input('date', Carbon::today()->format('Y-m-d'));
            try {
                $cDate = Carbon::parse($date);
            } catch (\Exception $e) {
                $cDate = Carbon::today();
            }
            $query->whereDate('created_at', $cDate->format('Y-m-d'));
            $periodLabel = 'Day: ' . $cDate->format('d M Y');
        } elseif ($period === 'week') {
            $weekInput = $request->input('week');
            if ($weekInput && preg_match('/^(\d{4})-W(\d{2})$/', $weekInput, $matches)) {
                $year = (int)$matches[1];
                $week = (int)$matches[2];
                $cDate = Carbon::now()->setISODate($year, $week)->startOfWeek();
            } elseif ($request->filled('date')) {
                $cDate = Carbon::parse($request->input('date'))->startOfWeek();
            } else {
                $cDate = Carbon::now()->startOfWeek();
            }
            $start = $cDate->copy()->startOfWeek();
            $end = $cDate->copy()->endOfWeek();
            $query->whereBetween('created_at', [$start, $end]);
            $periodLabel = 'Week: ' . $start->format('d M') . ' - ' . $end->format('d M Y');
        } elseif ($period === 'month') {
            $monthInput = $request->input('month');
            if ($monthInput && preg_match('/^(\d{4})-(\d{2})$/', $monthInput, $matches)) {
                $year = (int)$matches[1];
                $month = (int)$matches[2];
            } else {
                $year = (int)$request->input('year', Carbon::now()->year);
                $month = (int)$request->input('month_num', Carbon::now()->month);
            }
            $query->whereYear('created_at', $year)->whereMonth('created_at', $month);
            $periodLabel = 'Month: ' . Carbon::createFromDate($year, $month, 1)->format('F Y');
        } elseif ($period === 'year') {
            $year = (int)$request->input('year', Carbon::now()->year);
            $query->whereYear('created_at', $year);
            $periodLabel = 'Year: ' . $year;
        } elseif ($period === 'all') {
            $periodLabel = 'All Time';
        }

        // Module filter
        if (!empty($module) && $module !== 'all') {
            if ($module === 'leads') {
                $query->whereIn('table_name', ['leads', 'lead_follows']);
            } else {
                $query->where('table_name', $module);
            }
        }

        // Operation filter
        if (!empty($operation) && $operation !== 'all') {
            if ($operation === 'status') {
                $query->where(function ($q) {
                    $q->where('operation', 'status_update')
                      ->orWhere('operation', 'like', '%status%');
                });
            } else {
                $query->where('operation', $operation);
            }
        }

        // Text search
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('remark', 'like', "%{$search}%")
                  ->orWhere('table_name', 'like', "%{$search}%")
                  ->orWhere('operation', 'like', "%{$search}%");
            });
        }

        return [$query, $periodLabel, $period];
    }

    /**
     * Build filtered activities query, pagination and statistics for an employee.
     */
    private function buildActivitiesData($employeeId, Request $request)
    {
        list($query, $periodLabel, $period) = $this->getFilteredActivitiesQuery($employeeId, $request);

        $statsQuery = clone $query;
        $totalInPeriod = (clone $statsQuery)->count();
        $taskOps = (clone $statsQuery)->where('table_name', 'tasks')->count();
        $statusChanges = (clone $statsQuery)->where(function ($q) {
            $q->where('operation', 'status_update')
              ->orWhere('operation', 'like', '%status%');
        })->count();
        $timesheetOps = (clone $statsQuery)->where('table_name', 'timesheets')->count();
        $otherOps = max(0, $totalInPeriod - ($taskOps + $timesheetOps));

        $stats = [
            'total'          => $totalInPeriod,
            'task_ops'       => $taskOps,
            'status_changes' => $statusChanges,
            'timesheets'     => $timesheetOps,
            'others'         => $otherOps,
            'period_label'   => $periodLabel,
        ];

        $activities = $query->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(25, ['*'], 'activity_page');

        return [
            'activities'   => $activities,
            'stats'        => $stats,
            'period'       => $period,
            'period_label' => $periodLabel,
        ];
    }

    /**
     * AJAX endpoint to fetch filtered activities timeline and stats.
     */
    public function getActivities(Request $request, $id)
    {
        $employee = User::findOrFail($id);

        $activitiesData = $this->buildActivitiesData($employee->id, $request);
        $activities = $activitiesData['activities'];
        $activityStats = $activitiesData['stats'];

        $html = view('Employee.partials.activity_timeline', compact('activities', 'employee'))->render();

        return response()->json([
            'status'     => true,
            'html'       => $html,
            'stats'      => $activityStats,
            'pagination' => [
                'current_page' => $activities->currentPage(),
                'last_page'    => $activities->lastPage(),
                'total'        => $activities->total(),
            ]
        ]);
    }

    /**
     * Export filtered activities to CSV.
     */
    public function exportActivities(Request $request, $id)
    {
        $employee = User::findOrFail($id);

        list($query, $periodLabel, $period) = $this->getFilteredActivitiesQuery($employee->id, $request);

        $activities = $query->orderByDesc('created_at')->orderByDesc('id')->get();

        $fileName = 'activity_log_' . str_replace(' ', '_', strtolower($employee->name)) . '_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $columns = ['ID', 'Date & Time', 'Module', 'Action Type', 'Description', 'Remark'];

        $callback = function () use ($columns, $activities) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM
            fputcsv($file, $columns);

            foreach ($activities as $act) {
                fputcsv($file, [
                    $act->id,
                    $act->created_at ? $act->created_at->format('Y-m-d H:i:s') : '-',
                    strtoupper($act->table_name ?: 'General'),
                    ucfirst(str_replace('_', ' ', $act->operation ?: 'Action')),
                    $act->description ?: '-',
                    $act->remark ?: '-',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
