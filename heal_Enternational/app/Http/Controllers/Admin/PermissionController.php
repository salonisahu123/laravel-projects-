<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Helpers\PermissionHelper;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class PermissionController extends Controller
{

    public function index()
    {
        if (
            !PermissionHelper::hasPermission('Permissions', 'view_all')
            &&
            !PermissionHelper::hasPermission('Permissions', 'view_own')
        ) {
            return PermissionHelper::deny();
        }

        if (PermissionHelper::hasPermission('Permissions', 'view_all')) {

            $roleIds = Permission::distinct()->pluck('role_id');
        } else {

            $roleIds = Permission::where('user_id', auth()->id())
                ->distinct()
                ->pluck('role_id');
        }

        $roles = Role::whereIn('id', $roleIds)
            ->latest()
            ->get();

        return view('admin.permissions.index', compact('roles'));
    }


    public function create()
    {
        if (!PermissionHelper::hasPermission('Permissions', 'add')) {
            return PermissionHelper::deny();
        }

        $usedRoleIds = Permission::distinct()->pluck('role_id')->toArray();

        $roles = Role::where('slug', '!=', 'super-admin')
            ->whereNotIn('id', $usedRoleIds)
            ->latest()
            ->get();

        return view('admin.permissions.create', compact('roles'));
    }


    public function store(Request $request)
    {
        if (!PermissionHelper::hasPermission('Permissions', 'add')) {
            return PermissionHelper::deny();
        }

        $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        $userId = auth()->id();
        $roleId = $request->role_id;

        foreach ($request->permissions ?? [] as $perm) {

            if (
                !isset($perm['module_name']) ||
                !isset($perm['permissions'])
            ) {
                continue;
            }

            Permission::updateOrCreate(
                [
                    'role_id'     => $roleId,
                    'user_id'     => $userId,
                    'module_name' => $perm['module_name'],
                ],
                [
                    'permissions' => $perm['permissions'],
                ]
            );
        }

     AuditLog::create([
        'user_id'     => Auth::id(),
        'project_id'  => null,
        'action'      => 'permissions_created',
        'entity_type' => 'permission',
        'entity_id'   => $roleId,
    
        'old_value' => null,
    
        'new_value' => [
            'role_id' => $roleId,
            'permissions' => $request->permissions ?? [],
        ],
    
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permissions saved successfully');
    }


    public function edit($id)
    {
        if (!PermissionHelper::hasPermission('Permissions', 'edit')) {
            return PermissionHelper::deny();
        }

        $role = Role::findOrFail($id);
        
        if ($role->slug === 'super-admin') {
         return PermissionHelper::deny();
        }

        $roles = Role::where('slug', '!=', 'super-admin')->get();

        $permissions = Permission::where('role_id', $id)->get();

        $rolePermissions = [];

        foreach ($permissions as $p) {

            $rolePermissions[$p->module_name] = $p->permissions ?? [];
        }

        return view('admin.permissions.edit', compact(
            'role',
            'roles',
            'rolePermissions'
        ));
    }


    public function update(Request $request, $id)
    {
        if (!PermissionHelper::hasPermission('Permissions', 'edit')) {
            return PermissionHelper::deny();
        }

        $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);
        
        $role = Role::findOrFail($id);

        if ($role->slug === 'super-admin') {
            return PermissionHelper::deny();
        }

        $oldRoleId = $id;
        $newRoleId = $request->role_id;
        
        $oldPermissions = Permission::where('role_id', $id)
        ->get()
        ->map(function ($p) {
            return [
                'module_name' => $p->module_name,
                'permissions' => $p->permissions,
            ];
        })
        ->toArray();

        $submittedModules = [];

        foreach ($request->permissions ?? [] as $perm) {

            if (!isset($perm['module_name'])) {
                continue;
            }

            $module = $perm['module_name'];

            $submittedModules[] = $module;

            // selected permissions
            $selectedPermissions = $perm['permissions'] ?? [];

            // IF ANY PERMISSION SELECTED
            if (!empty($selectedPermissions)) {

                Permission::updateOrCreate(
                    [
                        'role_id'     => $newRoleId,
                        'user_id'     => auth()->id(),
                        'module_name' => $module,
                    ],
                    [
                        'permissions' => $selectedPermissions,
                    ]
                );
            } else {

                // DELETE MODULE IF NOTHING SELECTED
                Permission::where('role_id', $newRoleId)
                    ->where('module_name', $module)
                    ->delete();
            }
        }

        // DELETE REMOVED MODULES
        Permission::where('role_id', $newRoleId)
            ->whereNotIn('module_name', $submittedModules)
            ->delete();

        // REMOVE OLD ROLE DATA IF ROLE CHANGED
        if ($oldRoleId != $newRoleId) {

            Permission::where('role_id', $oldRoleId)->delete();
        }

     AuditLog::create([
        'user_id'     => Auth::id(),
        'project_id'  => null,
        'action'      => 'permissions_updated',
        'entity_type' => 'permission',
        'entity_id'   => $newRoleId,
    
        'old_value' => [
            'role_id' => $oldRoleId,
            'permissions' => $oldPermissions,
        ],
    
        'new_value' => [
            'role_id' => $newRoleId,
            'permissions' => $request->permissions ?? [],
        ],
    
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permissions updated successfully');
    }


    public function show($id)
    {
        if (
            !PermissionHelper::hasPermission('Permissions', 'view_all')
            &&
            !PermissionHelper::hasPermission('Permissions', 'view_own')
        ) {
            return PermissionHelper::deny();
        }

        $role = Role::findOrFail($id);
        
        if ($role->slug === 'super-admin') {
            return PermissionHelper::deny();
        }
        
        if (
        PermissionHelper::hasPermission('Permissions', 'view_own') &&
        !PermissionHelper::hasPermission('Permissions', 'view_all')
        ) {
            $permissions = Permission::where('user_id', auth()->id())
                ->where('role_id', $id)
                ->exists();
        
            if (!$permissions) {
                return PermissionHelper::deny();
            }
        }

        $permissions = Permission::where('role_id', $id)->get();

        $rolePermissions = [];

        foreach ($permissions as $p) {

            $rolePermissions[$p->module_name] = $p->permissions ?? [];
        }

        return view('admin.permissions.show', compact(
            'role',
            'rolePermissions'
        ));
    }


    public function delete($id)
    {
        if (!PermissionHelper::hasPermission('Permissions', 'delete')) {
            return PermissionHelper::deny();
        }

        $permissions = Permission::where('role_id', $id)->get();
        
        $role = Role::findOrFail($id);

        if ($role->slug === 'super-admin') {
            return PermissionHelper::deny();
        }
        
        $oldPermissions = $permissions->map(function ($p) {
        return [
            'module_name' => $p->module_name,
            'permissions' => $p->permissions,
        ];
    })->toArray();

      AuditLog::create([
        'user_id'     => Auth::id(),
        'project_id'  => null,
        'action'      => 'permissions_deleted',
        'entity_type' => 'permission',
        'entity_id'   => $id,
    
        'old_value' => [
            'role_id' => $id,
            'permissions' => $oldPermissions,
        ],
    
        'new_value' => null,
    
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

        // Delete permissions
        Permission::where('role_id', $id)->delete();

        return redirect()->back()
            ->with('success', 'Permissions deleted successfully');
    }
}
