<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PermissionController extends Controller
{
    private function checkSuperAdmin(): void
    {
        $isSuperAdmin = auth()->user()
            ->roles()
            ->where('slug', 'super-admin')
            ->wherePivot('status', true)
            ->where('roles.status', true)
            ->exists();

        abort_unless(
            $isSuperAdmin,
            403,
            'You are not authorized to manage permissions.'
        );
    }

    private function preventSuperAdminPermissionChange(Role $role): void
    {
        abort_if(
            $role->slug === 'super-admin',
            403,
            'Super Admin permissions cannot be changed.'
        );
    }

    /**
     * Show all roles and their assigned permission count.
     */
    public function index()
    {
        $this->checkSuperAdmin();

        $roles = Role::with('roleCategory')
            ->withCount([
                'permissions as active_permissions_count' => function ($query) {
                    $query->where('permissions.status', true)
                        ->where('role_permissions.status', true);
                },
            ])
            ->where('slug', '!=', 'super-admin')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.permissions.index', compact('roles'));
    }

    /**
     * Show permission assignment form.
     */
    public function create()
    {
        $this->checkSuperAdmin();

        $roles = Role::with('roleCategory')
            ->where('slug', '!=', 'super-admin')
            ->where('status', true)
            ->orderBy('name')
            ->get();

        $permissions = Permission::with('roleCategory')
            ->where('status', true)
            ->orderBy('role_category_id')
            ->orderBy('name')
            ->get();

        return view('admin.permissions.create', compact(
            'roles',
            'permissions'
        ));
    }

    /**
     * Save selected permissions for a role.
     */
    public function store(Request $request)
    {
        $this->checkSuperAdmin();

        $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
            'permission_ids' => ['nullable', 'array'],
            'permission_ids.*' => ['exists:permissions,id'],
        ]);

        $role = Role::findOrFail($request->role_id);

        $this->preventSuperAdminPermissionChange($role);

        $permissionIds = $request->permission_ids ?? [];

        DB::transaction(function () use ($role, $permissionIds) {
            $role->permissions()->syncWithPivotValues(
                $permissionIds,
                ['status' => true]
            );
        });

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permissions assigned successfully.');
    }

    /**
     * Show permission edit form for one role.
     */
    public function edit(Role $role)
    {
        $this->checkSuperAdmin();
        $this->preventSuperAdminPermissionChange($role);

        $roles = Role::with('roleCategory')
            ->where('slug', '!=', 'super-admin')
            ->where('status', true)
            ->orderBy('name')
            ->get();

        $permissions = Permission::with('roleCategory')
            ->where('status', true)
            ->orderBy('role_category_id')
            ->orderBy('name')
            ->get();

        $assignedPermissionIds = $role->permissions()
            ->wherePivot('status', true)
            ->pluck('permissions.id')
            ->toArray();

        return view('admin.permissions.edit', compact(
            'role',
            'roles',
            'permissions',
            'assignedPermissionIds'
        ));
    }

    /**
     * Update permissions for a role.
     */
    public function update(Request $request, Role $role)
    {
        $this->checkSuperAdmin();
        $this->preventSuperAdminPermissionChange($role);

        $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
            'permission_ids' => ['nullable', 'array'],
            'permission_ids.*' => ['exists:permissions,id'],
        ]);

        $selectedRole = Role::findOrFail($request->role_id);

        $this->preventSuperAdminPermissionChange($selectedRole);

        $permissionIds = $request->permission_ids ?? [];

        DB::transaction(function () use ($role, $selectedRole, $permissionIds) {
            /*
            | If the selected role changes from the edit form,
            | remove permissions from the old role.
            */
            if ($role->id !== $selectedRole->id) {
                $role->permissions()->detach();
            }

            $selectedRole->permissions()->syncWithPivotValues(
                $permissionIds,
                ['status' => true]
            );
        });

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permissions updated successfully.');
    }

    /**
     * View role permissions.
     */
    public function show(Role $role)
    {
        $this->checkSuperAdmin();
        $this->preventSuperAdminPermissionChange($role);

        $role->load('roleCategory');

        $permissions = Permission::where('status', true)
            ->orderBy('slug')
            ->get();

        $assignedPermissionIds = $role->permissions()
            ->where('permissions.status', true)
            ->wherePivot('status', true)
            ->pluck('permissions.id')
            ->toArray();

        return view('admin.permissions.show', compact(
            'role',
            'permissions',
            'assignedPermissionIds'
        ));
    }

    /**
     * Remove all permissions assigned to a role.
     */
    public function destroy(Role $role)
    {
        $this->checkSuperAdmin();
        $this->preventSuperAdminPermissionChange($role);

        $role->permissions()->detach();

        return back()->with(
            'success',
            'All permissions removed from this role successfully.'
        );
    }
}