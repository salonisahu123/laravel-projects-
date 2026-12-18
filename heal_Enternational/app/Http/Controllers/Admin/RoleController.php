<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\PermissionHelper;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\Role;
use App\Models\AuditLog;

class RoleController extends Controller
{
    public function index(Request $request)
    {

        if (
            !PermissionHelper::hasPermission('Roles', 'view_all')
            &&
            !PermissionHelper::hasPermission('Roles', 'view_own')
        ) {
            return PermissionHelper::deny();
        }

        $query = Role::where('slug', '!=', 'super-admin');

        if (PermissionHelper::hasPermission('Roles', 'view_all')) {

            $roles = $query->latest()->get();
        } else {

            $roles = $query
                ->where('user_id', auth()->id())
                ->latest()
                ->get();
        }

        $editRole = null;

        if ($request->edit) {
        $editRole = Role::where('slug', '!=', 'super-admin')
            ->findOrFail($request->edit);
    
        if (
            PermissionHelper::hasPermission('Roles', 'view_own') &&
            !PermissionHelper::hasPermission('Roles', 'view_all') &&
            $editRole->user_id != auth()->id()
        ) {
            return PermissionHelper::deny();
        }
    }

        return view('admin.roles.index', compact('roles', 'editRole'));
    }

    public function store(Request $request)
    {

        if (!PermissionHelper::hasPermission('Roles', 'add')) {
            return PermissionHelper::deny();
        }

        $request->validate([
            'role' => 'required|unique:roles,role|max:50',
        ], [
            'role.required' => 'Role name is required.',
            'role.unique' => 'This role already exists.',
        ]);

        $role = Role::create([
            'user_id' => Auth::id(),
            'role' => $request->role,
            'slug' => Str::slug($request->role),
        ]);

      // AUDIT LOGS
      AuditLog::create([
        'user_id'     => Auth::id(),
        'project_id'  => null,
        'action'      => 'role_created',
        'entity_type' => 'role',
        'entity_id'   => $role->id,
    
        'old_value' => null,
    
        'new_value' => [
            'role' => $role->role,
            'slug' => $role->slug,
        ],
    
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role added successfully');
    }

    public function update(Request $request, $id)
    {
        if (!PermissionHelper::hasPermission('Roles', 'edit')) {
            return PermissionHelper::deny();
        }

        $request->validate([
            'role' => 'required|unique:roles,role,' . $id . '|max:50',
        ], [
            'role.required' => 'Role name is required.',
            'role.unique' => 'This role already exists.',
        ]);

        $role = Role::findOrFail($id);
        
        if ($role->slug === 'super-admin') {
        return PermissionHelper::deny();
        }
        
        if (
            PermissionHelper::hasPermission('Roles', 'view_own') &&
            !PermissionHelper::hasPermission('Roles', 'view_all') &&
            $role->user_id != auth()->id()
        ) {
            return PermissionHelper::deny();
        }

        $oldValue = [
            'role' => $role->role,
            'slug' => $role->slug,
        ];

        $role->update([
            'role' => $request->role,
            'slug' => Str::slug($request->role),
        ]);

       AuditLog::create([
        'user_id'     => Auth::id(),
        'project_id'  => null,
        'action'      => 'role_updated',
        'entity_type' => 'role',
        'entity_id'   => $role->id,
    
        'old_value' => $oldValue,
    
        'new_value' => [
            'role' => $role->role,
            'slug' => $role->slug,
        ],
    
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);
    
        return redirect()->route('admin.roles.index')
            ->with('success', 'Role updated successfully');
    }

    public function delete($id)
    {
        if (!PermissionHelper::hasPermission('Roles', 'delete')) {
            return PermissionHelper::deny();
        }

        $role = Role::findOrFail($id);
        
        if ($role->slug === 'super-admin') {
        return PermissionHelper::deny();
        }
        
        if (
            PermissionHelper::hasPermission('Roles', 'view_own') &&
            !PermissionHelper::hasPermission('Roles', 'view_all') &&
            $role->user_id != auth()->id()
        ) {
            return PermissionHelper::deny();
        }

        $oldValue = [
            'role' => $role->role,
            'slug' => $role->slug,
        ];
        
        AuditLog::create([
        'user_id'     => Auth::id(),
        'project_id'  => null,
        'action'      => 'role_deleted',
        'entity_type' => 'role',
        'entity_id'   => $role->id,
    
        'old_value' => $oldValue,
        'new_value' => null,
    
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

        $role->delete();

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role deleted successfully');
    }
}
