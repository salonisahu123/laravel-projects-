<?php

namespace App\Http\Controllers\Admin;
use App\Helpers\PermissionHelper;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\Task;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    /*
    |-------------------------
    | LIST STAFF
    |-------------------------
    */
    public function index(Request $request)
{
    if (
        !PermissionHelper::hasPermission('Staff Management', 'view_all')
        &&
        !PermissionHelper::hasPermission('Staff Management', 'view_own')
    ) {
        return PermissionHelper::deny();
    }

    $query = User::with('role')
        ->whereHas('role', function ($q) {
            $q->whereIn('slug', ['admin-staff', 'consultant-staff']);
        });

    if ($request->filled('role')) {
        $query->where('role_id', $request->role);
    }

    if ($request->filled('status')) {
        $query->where('is_active', $request->status);
    }
    
    if ($request->filled('staff_ids')) {
    $staffIds = array_filter(explode(',', $request->staff_ids));

    $query->whereIn('id', $staffIds);
   }

    if (PermissionHelper::hasPermission('Staff Management', 'view_all')) {
        $staff = $query->latest()->get();
    } else {
        $staff = $query->where('id', auth()->id())->latest()->get();
    }

    $roles = Role::whereIn('slug', ['admin-staff', 'consultant-staff'])->get();

    return view('admin.staff.index', compact('staff', 'roles'));
}

    /*
    |-------------------------
    | CREATE FORM
    |-------------------------
    */
    public function create()
    {
        if (!PermissionHelper::hasPermission('Staff Management', 'add')) {
            return PermissionHelper::deny();
        }

        $roles = Role::whereNotIn('slug', ['super-admin', 'client']) ->latest() ->get();

        return view('admin.staff.create', compact('roles'));
    }

    /*
    |-------------------------
    | STORE STAFF
    |-------------------------
    */
    public function store(Request $request)
    {
        if (!PermissionHelper::hasPermission('Staff Management', 'add')) {
            return PermissionHelper::deny();
        }

        $request->validate([
            'role_id' => 'required|exists:roles,id',
            'name'    => 'required',
            'email'   => 'required|email|unique:users,email',
            'mobile'  => 'required|unique:users,mobile',
            'password' => 'required|min:6|confirmed',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // IMAGE UPLOAD
        $imagePath = null;

        if ($request->hasFile('image')) {

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('admin/uploads/users'), $filename);

            $imagePath = 'admin/uploads/users/' . $filename;
        }

        $user = User::create([
            'user_id'      => Auth::id(),
            'role_id'      => $request->role_id,
            'name'         => $request->name,
            'email'        => $request->email,
            'mobile'       => $request->mobile,
            'password_hash' => Hash::make($request->password),
            'image'        => $imagePath,
            'is_active'    => $request->is_active ?? 1,
        ]);

        // Audit Log
      AuditLog::create([
        'user_id'     => Auth::id(),
        'project_id'  => null,
        'action'      => 'staff_created',
        'entity_type' => 'staff',
        'entity_id'   => $user->id,
    
        'old_value' => null,
    
        'new_value' => [
            'role_id' => $user->role_id,
            'name' => $user->name,
            'email' => $user->email,
            'mobile' => $user->mobile,
            'image' => $user->image,
            'is_active' => $user->is_active,
        ],
    
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

        return redirect()->route('admin.staff.index')
            ->with('success', 'Staff created successfully');
    }

    /*
    |-------------------------
    | SHOW STAFF
    |-------------------------
    */
  public function show($id)
{
    if (
        !PermissionHelper::hasPermission('Staff Management', 'view_all') &&
        !PermissionHelper::hasPermission('Staff Management', 'view_own')
    ) {
        return PermissionHelper::deny();
    }

    $staff = User::with('role')->findOrFail($id);
    
    if (
    PermissionHelper::hasPermission('Staff Management', 'view_own') &&
    !PermissionHelper::hasPermission('Staff Management', 'view_all')
    ) {
        if ($staff->id != auth()->id()) {
            return PermissionHelper::deny();
        }
    }

    $assignedProjects = $staff->assignedProjects();

    $assignedProjectsCount = $assignedProjects->count();

    $assignedClientCount = $assignedProjects
        ->pluck('client_id')
        ->filter()
        ->unique()
        ->count();

    $pendingTaskCount = Task::where('assigned_to_user_id', $staff->id)
    ->where('status', 'pending')
    ->count();

    $completedTaskCount = Task::where('assigned_to_user_id', $staff->id)
        ->where('status', 'completed')
        ->count();

   $recentActivities = AuditLog::with('user')
    ->where(function ($q) use ($staff) {

        $q->where(function ($staffQ) use ($staff) {
            $staffQ->where('entity_type', 'staff')
                   ->where('entity_id', $staff->id);
        });

        $q->orWhere('user_id', $staff->id);

    })
    ->latest()
    ->take(10)
    ->get();

    return view('admin.staff.show', compact(
        'staff',
        'assignedProjects',
        'assignedProjectsCount',
        'assignedClientCount',
        'pendingTaskCount',
        'completedTaskCount',
        'recentActivities'
    ));
}

    /*
    |-------------------------
    | EDIT STAFF
    |-------------------------
    */
    public function edit($id)
    {
        if (!PermissionHelper::hasPermission('Staff Management', 'edit')) {
            return PermissionHelper::deny();
        }

        $staff = User::findOrFail($id);
        
        if (
     PermissionHelper::hasPermission('Staff Management', 'view_own') &&
    !PermissionHelper::hasPermission('Staff Management', 'view_all')
    ) {
        if ($staff->id != auth()->id()) {
            return PermissionHelper::deny();
        }
    }

        $roles = Role::whereNotIn('slug', ['super-admin', 'client']) ->get();

        return view('admin.staff.edit', compact('staff', 'roles'));
    }

    /*
    |-------------------------
    | UPDATE STAFF
    |-------------------------
    */
    public function update(Request $request, $id)
    {
        if (!PermissionHelper::hasPermission('Staff Management', 'edit')) {
            return PermissionHelper::deny();
        }

        $staff = User::findOrFail($id);
        
        if (
    PermissionHelper::hasPermission('Staff Management', 'view_own') &&
    !PermissionHelper::hasPermission('Staff Management', 'view_all')
    ) {
        if ($staff->id != auth()->id()) {
            return PermissionHelper::deny();
        }
    }
        
        $oldValue = [
        'role_id' => $staff->role_id,
        'name' => $staff->name,
        'email' => $staff->email,
        'mobile' => $staff->mobile,
        'image' => $staff->image,
        'is_active' => $staff->is_active,
    ];

        $request->validate([
            'role_id' => 'required|exists:roles,id',
            'name'    => 'required',
            'email'   => 'required|email|unique:users,email,' . $id,
            'mobile'  => 'required|unique:users,mobile,' . $id,
            'image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // IMAGE UPDATE
        if ($request->hasFile('image')) {

            // delete old image
            if ($staff->image && file_exists(public_path($staff->image))) {
                unlink(public_path($staff->image));
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('admin/uploads/users'), $filename);

            $staff->image = 'admin/uploads/users/' . $filename;
        }

        $staff->update([
            'role_id' => $request->role_id,
            'name'    => $request->name,
            'email'   => $request->email,
            'mobile'  => $request->mobile,
            'is_active' => $request->is_active ?? 1,
        ]);

        AuditLog::create([
        'user_id'     => Auth::id(),
        'project_id'  => null,
        'action'      => 'staff_updated',
        'entity_type' => 'staff',
        'entity_id'   => $staff->id,
    
        'old_value' => $oldValue,
    
        'new_value' => [
            'role_id' => $staff->role_id,
            'name' => $staff->name,
            'email' => $staff->email,
            'mobile' => $staff->mobile,
            'image' => $staff->image,
            'is_active' => $staff->is_active,
        ],
    
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

        return redirect()->route('admin.staff.index')
            ->with('success', 'Staff updated successfully');
    }

    /*
    |-------------------------
    | DELETE STAFF
    |-------------------------
    */
    public function destroy($id)
    {
        if (!PermissionHelper::hasPermission('Staff Management', 'delete')) {
            return PermissionHelper::deny();
        }

        $staff = User::findOrFail($id);
        
        if (
        PermissionHelper::hasPermission('Staff Management', 'view_own') &&
        !PermissionHelper::hasPermission('Staff Management', 'view_all')
        ) {
            if ($staff->id != auth()->id()) {
                return PermissionHelper::deny();
            }
        }
        
        $oldValue = [
        'role_id' => $staff->role_id,
        'name' => $staff->name,
        'email' => $staff->email,
        'mobile' => $staff->mobile,
        'image' => $staff->image,
        'is_active' => $staff->is_active,
    ];

        // delete image
        if ($staff->image && file_exists(public_path($staff->image))) {
            unlink(public_path($staff->image));
        }

      AuditLog::create([
        'user_id'     => Auth::id(),
        'project_id'  => null,
        'action'      => 'staff_deleted',
        'entity_type' => 'staff',
        'entity_id'   => $staff->id,
    
        'old_value' => $oldValue,
    
        'new_value' => null,
    
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

        $staff->delete();

        return redirect()->back()
            ->with('success', 'Staff deleted successfully');
    }
    
    public function toggleStatus($id)
{
    if (!PermissionHelper::hasPermission('Staff Management', 'edit')) {
        return PermissionHelper::deny();
    }

    $staff = User::findOrFail($id);
    
    if (
    PermissionHelper::hasPermission('Staff Management', 'view_own') &&
    !PermissionHelper::hasPermission('Staff Management', 'view_all')
    ) {
        if ($staff->id != auth()->id()) {
            return PermissionHelper::deny();
        }
    }
    $oldStatus = $staff->is_active;

    $staff->is_active = !$staff->is_active;

    $staff->save();

    AuditLog::create([
    'user_id'     => Auth::id(),
    'project_id'  => null,
    'action'      => 'staff_status_changed',
    'entity_type' => 'staff',
    'entity_id'   => $staff->id,

    'old_value' => [
        'is_active' => $oldStatus,
    ],

    'new_value' => [
        'is_active' => $staff->is_active,
    ],

    'ip_address' => request()->ip(),
    'user_agent' => request()->userAgent(),
]);

    return back()->with('success', 'Staff status updated successfully');
}
}
