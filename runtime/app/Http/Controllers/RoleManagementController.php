<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:manage_users_and_roles_roles');
    }

    public function index()
    {
        $roles = Role::with('permissions')->get();
        return view('admin.user_management.roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::all()->groupBy(function($permission) {
            $parts = explode('_', $permission->name);
            if (count($parts) >= 2) {
                if(in_array($parts[0], ['view', 'manage'])) {
                    return ucfirst($parts[1]); // e.g., 'Dashboards', 'Attendance'
                }
            }
            return 'Other';
        });

        return view('admin.user_management.roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
            'permissions' => 'array'
        ]);

        $role = Role::create(['name' => $request->name]);
        if($request->permissions){
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('roles.index')->with('success', 'Role created successfully.');
    }

    public function edit(Role $role)
    {
        if($role->name === 'Admin') {
            return redirect()->route('roles.index')->with('error', 'Cannot edit Admin role.');
        }

        $permissions = Permission::all()->groupBy(function($permission) {
            $parts = explode('_', $permission->name);
            if (count($parts) >= 2) {
                if(in_array($parts[0], ['view', 'manage'])) {
                    return ucfirst($parts[1]); // e.g., 'Dashboards', 'Attendance'
                }
            }
            return 'Other';
        });

        $rolePermissions = $role->permissions->pluck('name')->toArray();
        return view('admin.user_management.roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    public function update(Request $request, Role $role)
    {
        if($role->name === 'Admin') {
            return redirect()->route('roles.index')->with('error', 'Cannot edit Admin role.');
        }

        $request->validate([
            'name' => 'required|unique:roles,name,'.$role->id,
            'permissions' => 'array'
        ]);

        $role->update(['name' => $request->name]);
        $role->syncPermissions($request->permissions ?? []);

        return redirect()->route('roles.index')->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role)
    {
        if (in_array($role->name, ['Admin', 'Super Admin'])) {
            return redirect()->back()->with('error', 'Cannot delete core system role.');
        }

        $userCount = $role->users()->count();
        if ($userCount > 0) {
            return redirect()->back()->with('error', "Cannot delete role '{$role->name}' because it is currently assigned to {$userCount} user(s). Please unassign the role first.");
        }

        try {
            $role->syncPermissions([]);
            $role->delete();
            return redirect()->route('roles.index')->with('success', "Role '{$role->name}' deleted successfully.");
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', 'Cannot delete role because related records depend on it.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete role: ' . $e->getMessage());
        }
    }
}
