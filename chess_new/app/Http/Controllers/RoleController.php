<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use App\Models\Permission;
use Illuminate\Http\Request;


class RoleController extends Controller
{
    // public function index()
    // {
    //     $roles = Role::latest()->get();

    //     return view('admin.roles.index', compact('roles'));
    // }
    public function index()
{
    // Admin sees all roles
    if (Auth::user()->user_type == 'admin') {

        $roles = Role::latest()->get();
    }

    // Staff permissions
    else {

        $roleId = Auth::user()->staffDetail->role_id;

        $permission = Permission::where('role_id', $roleId)->first();

        // Staff can view all roles
        if ($permission && $permission->role_view_all == 1) {

            $roles = Role::latest()->get();
        }

        // Staff can view only roles created by them
        elseif ($permission && $permission->role_view == 1) {

            $roles = Role::where('auth_id', Auth::id())
                ->latest()
                ->get();
        }

        // No permission
        else {

            $roles = collect();
        }
    }

    return view('admin.roles.index', compact('roles'));
}

    public function store(Request $request)
    {
        
        $request->validate([
            'name' => 'required|unique:roles,name'
        ]);

        $role = Role::create([
            'name' => $request->name,
             'auth_id' => Auth::id()
        ]);

        // Auto create permission record
        Permission::create([
            'role_id' => $role->id
            
        ]);

        return back()->with(
            'success',
            'Role added successfully.'
        );
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'name' => 'required|unique:roles,name,' . $role->id
        ]);

        $role->update([
            'name' => $request->name
        ]);

        return back()->with(
            'success',
            'Role updated successfully.'
        );
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);

        $role->delete();

        return back()->with(
            'success',
            'Role deleted successfully.'
        );
    }

    /**
     * Permission Screen
     */
    public function permissions($roleId)
    {
        $role = Role::findOrFail($roleId);

        $permission = Permission::firstOrCreate([
            'role_id' => $roleId
        ]);

        return view(
            'admin.roles.permission',
            compact('role', 'permission')
        );
    }

    /**
     * Update Permissions
     */
     public function updatePermissions(Request $request, $roleId)
{
    $permission = Permission::where(
        'role_id',
        $roleId
    )->firstOrFail();

    $permission->update([

        // Student
        'student_add' => $request->has('student_add'),
        'student_edit' => $request->has('student_edit'),
        'student_delete' => $request->has('student_delete'),
        'student_view' => $request->has('student_view'),
        'student_view_all' => $request->has('student_view_all'),
        'student_change_status' => $request->has('student_change_status'),

        // Coach
        'coach_add' => $request->has('coach_add'),
        'coach_edit' => $request->has('coach_edit'),
        'coach_delete' => $request->has('coach_delete'),
        'coach_view' => $request->has('coach_view'),
        'coach_view_all' => $request->has('coach_view_all'),
        'coach_change_status' => $request->has('coach_change_status'),

        // Batch
        'batch_add' => $request->has('batch_add'),
        'batch_edit' => $request->has('batch_edit'),
        'batch_delete' => $request->has('batch_delete'),
        'batch_view' => $request->has('batch_view'),
        'batch_view_all' => $request->has('batch_view_all'),
    

        'coach_schedule_view' => $request->has('coach_schedule_view'),
        'coach_schedule_view_all' => $request->has('coach_schedule_view_all'),
        // Request Class
        'request_class_view' => $request->has('request_class_view'),
        'request_class_view_all' => $request->has('request_class_view_all'),
        'request_class_update_status' => $request->has('request_class_update_status'),
        'request_class_delete' => $request->has('request_class_delete'),

        // Completed Class
        'completed_class_view' => $request->has('completed_class_view'),
        'completed_class_view_all' => $request->has('completed_class_view_all'),
        'completed_class_delete' => $request->has('completed_class_delete'),

        // Class Recordings
        'class_view' => $request->has('class_view'),
        'class_view_all' => $request->has('class_view_all'),
        'class_delete' => $request->has('class_delete'),

        // Student Enquiry
        'enquiry_view' => $request->has('enquiry_view'),
        'enquiry_view_all' => $request->has('enquiry_view_all'),
        'enquiry_delete' => $request->has('enquiry_delete'),

        // Manage Fees
        'fee_add' => $request->has('fee_add'),
        'fee_edit' => $request->has('fee_edit'),
        'fee_delete' => $request->has('fee_delete'),
        'fee_view' => $request->has('fee_view'),
        'fee_view_all' => $request->has('fee_view_all'),

        // Assignment
        'assignment_add' => $request->has('assignment_add'),
        'assignment_view' => $request->has('assignment_view'),
        'assignment_view_all' => $request->has('assignment_view_all'),
        'assignment_delete' => $request->has('assignment_delete'),

        // Roles
        'role_add' => $request->has('role_add'),
        'role_edit' => $request->has('role_edit'),
        'role_delete' => $request->has('role_delete'),
        'role_view' => $request->has('role_view'),
        'role_view_all' => $request->has('role_view_all'),

        // Staff
        'staff_add' => $request->has('staff_add'),
        'staff_edit' => $request->has('staff_edit'),
        'staff_delete' => $request->has('staff_delete'),
        'staff_view' => $request->has('staff_view'),
        'staff_view_all' => $request->has('staff_view_all'),

        // Attendance
        'attendance_add' => $request->has('attendance_add'),
        'attendance_edit' => $request->has('attendance_edit'),
        'attendance_delete' => $request->has('attendance_delete'),
        'attendance_view' => $request->has('attendance_view'),
        'attendance_view_all' => $request->has('attendance_view_all'),

        // Monthly Class Logs
        'monthly_class_logs_add' => $request->has('monthly_class_logs_add'),
        'monthly_class_logs_edit' => $request->has('monthly_class_logs_edit'),
        'monthly_class_logs_delete' => $request->has('monthly_class_logs_delete'),
        'monthly_class_logs_view' => $request->has('monthly_class_logs_view'),
        'monthly_class_logs_view_all' => $request->has('monthly_class_logs_view_all'),

        // Auto Recordings
        'auto_recordings_add' => $request->has('auto_recordings_add'),
        'auto_recordings_edit' => $request->has('auto_recordings_edit'),
        'auto_recordings_delete' => $request->has('auto_recordings_delete'),
        'auto_recordings_view' => $request->has('auto_recordings_view'),
        'auto_recordings_view_all' => $request->has('auto_recordings_view_all'),

        // Syllabus
        'syllabus_add' => $request->has('syllabus_add'),
        'syllabus_edit' => $request->has('syllabus_edit'),
        'syllabus_delete' => $request->has('syllabus_delete'),
        'syllabus_view' => $request->has('syllabus_view'),
        'syllabus_view_all' => $request->has('syllabus_view_all'),

        // PGN Library
        'pgn_library_add' => $request->has('pgn_library_add'),
        'pgn_library_edit' => $request->has('pgn_library_edit'),
        'pgn_library_delete' => $request->has('pgn_library_delete'),
        'pgn_library_view' => $request->has('pgn_library_view'),
        'pgn_library_view_all' => $request->has('pgn_library_view_all'),

    ]);

    return back()->with(
        'success',
        'Permissions updated successfully.'
    );
}

//     public function updatePermissions(Request $request, $roleId)
//     {
//         $permission = Permission::where(
//             'role_id',
//             $roleId
//         )->firstOrFail();

//         $permission->update([

//             'student_add' => $request->has('student_add'),
//             'student_edit' => $request->has('student_edit'),
//             'student_delete' => $request->has('student_delete'),
//             'student_view' => $request->has('student_view'),
//             'student_change_status' => $request->has('student_change_status'),

//             'coach_add' => $request->has('coach_add'),
//             'coach_edit' => $request->has('coach_edit'),
//             'coach_delete' => $request->has('coach_delete'),
//             'coach_view' => $request->has('coach_view'),

//             'batch_add' => $request->has('batch_add'),
//             'batch_edit' => $request->has('batch_edit'),
//             'batch_delete' => $request->has('batch_delete'),
//             'batch_view' => $request->has('batch_view'),

//             'request_class_view' => $request->has('request_class_view'),
//             'request_class_update_status' => $request->has('request_class_update_status'),
//             'request_class_delete' => $request->has('request_class_delete'),

//             'class_view' => $request->has('class_view'),
//             'class_delete' => $request->has('class_delete'),

//             'enquiry_view' => $request->has('enquiry_view'),
//             'enquiry_delete' => $request->has('enquiry_delete'),

//             'fee_add' => $request->has('fee_add'),
//             'fee_edit' => $request->has('fee_edit'),
//             'fee_delete' => $request->has('fee_delete'),
//             'fee_view' => $request->has('fee_view'),

//             'assignment_add' => $request->has('assignment_add'),
//             'assignment_view' => $request->has('assignment_view'),
//             'assignment_delete' => $request->has('assignment_delete'),

//             'role_add' => $request->has('role_add'),
//             'role_edit' => $request->has('role_edit'),
//             'role_delete' => $request->has('role_delete'),
//             'role_view' => $request->has('role_view'),
//             'completed_class_view' => $request->has('completed_class_view'),
// 'completed_class_delete' => $request->has('completed_class_delete'),

//         ]);

//         return back()->with(
//             'success',
//             'Permissions updated successfully.'
//         );
//     }
}

