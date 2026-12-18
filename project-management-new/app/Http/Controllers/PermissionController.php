<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Activity;
use App\Services\TenantManager;

class PermissionController extends Controller
{
    /* ================= INDEX ================= */
    public function index(Request $request)
    {
        $authUser = Auth::user();
        $activeCompanyId = TenantManager::getActiveCompanyId();
        $isGlobal = TenantManager::isGlobalView();
        $filterCompanyId = $request->query('company_id', $activeCompanyId);

        // Hide Super Admin role permissions from UI matrix (Super Admin inherently has all system permissions)
        $query = Permission::with(['role', 'company'])
            ->where('role_id', '!=', 9)
            ->whereHas('role', function($q) {
                $q->where('id', '!=', 9)
                  ->whereRaw("LOWER(role_name) NOT IN ('super admin', 'superadmin')");
            })
            ->latest();

        if ($authUser->is_admin == 'ADM') {
            if ($filterCompanyId && $filterCompanyId !== 'all') {
                $query->where(function($q) use ($filterCompanyId) {
                    $q->where('company_id', $filterCompanyId)->orWhereNull('company_id');
                });
            }
            $permissions = $query->get();
        } elseif ($authUser->is_admin == 'COM') {
            $permissions = $query->where(function($q) use ($authUser) {
                $q->where('company_id', $authUser->id)->orWhereNull('company_id');
            })->get();
        } else {
            $targetCompanyId = $authUser->company_id ?: 102;
            $userPermission = Permission::where('role_id', $authUser->role_id)
                ->where(function ($q) use ($targetCompanyId) {
                    $q->whereNull('company_id')->orWhere('company_id', $targetCompanyId);
                })
                ->first();

            if ($userPermission && $userPermission->all_permission_view == 2) {
                $permissions = $query->where(function($q) use ($targetCompanyId) {
                    $q->where('company_id', $targetCompanyId)->orWhereNull('company_id');
                })->get();
            } elseif ($userPermission && $userPermission->permission_show == 2) {
                $permissions = $query->where('role_id', $authUser->role_id)->get();
            } else {
                $permissions = collect();
            }
        }

        $companies = ($authUser->is_admin == 'ADM')
            ? \App\Models\User::where('is_admin', 'COM')->orderBy('name')->get()
            : collect();

        return view('permission.index', compact('permissions', 'companies', 'filterCompanyId'));
    }

    /* ================= CREATE ================= */
    public function create(Request $request)
    {
        $authUser = Auth::user();

        $userPermission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id ?: 102);
            })
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($userPermission && $userPermission->permission_add == 2))) {
            abort(403, 'Unauthorized');
        }

        $activeCompanyId = TenantManager::getActiveCompanyId();
        $targetCompanyId = $request->query('company_id', $activeCompanyId);

        $companies = ($authUser->is_admin == 'ADM')
            ? \App\Models\User::where('is_admin', 'COM')->orderBy('name')->get()
            : collect();

        $selectedRoleId = $request->query('role_id');

        $rolesQuery = Role::query()
            ->where('id', '!=', 9)
            ->whereRaw("LOWER(role_name) NOT IN ('super admin', 'superadmin')");
        if ($authUser->is_admin == 'COM') {
            $myCompanyId = $authUser->id;
            $rolesQuery->where(function($q) use ($myCompanyId) {
                $q->where('company_id', $myCompanyId)->orWhereNull('company_id');
            });
        } elseif ($targetCompanyId && $targetCompanyId !== 'all') {
            $rolesQuery->where(function($q) use ($targetCompanyId) {
                $q->where('company_id', $targetCompanyId)->orWhereNull('company_id');
            });
        }
        $roles = $rolesQuery->orderBy('role_name')->get();

        $effectiveCompanyId = ($targetCompanyId && $targetCompanyId !== 'all')
            ? (int)$targetCompanyId
            : ($authUser->is_admin == 'COM' ? (int)$authUser->id : null);
        $companyModules = $effectiveCompanyId ? \App\Services\CompanyModuleService::getCompanyModules($effectiveCompanyId) : null;

        return view('permission.create', compact('roles', 'companies', 'targetCompanyId', 'selectedRoleId', 'companyModules'));
    }

    /* ================= STORE ================= */
    public function store(Request $request)
    {
        $authUser = Auth::user();

        $userPermission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id ?: 102);
            })
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($userPermission && $userPermission->permission_add == 2))) {
            abort(403, 'Unauthorized');
        }

        if ((int)$request->role_id === 9) {
            return back()->with('error', 'Super Admin role permissions are hardcoded at the system level and cannot be modified.');
        }

        $role = Role::findOrFail($request->role_id);
        $targetCompanyId = $role->company_id ?: ($request->filled('company_id') && $request->company_id !== 'global' ? (int)$request->company_id : null);

        $data = $request->all();
        $data['auth_id'] = Auth::id();
        $data['company_id'] = $targetCompanyId;

        $permissionModel = new Permission();
        $fillable = $permissionModel->getFillable();

        foreach ($fillable as $field) {
            if (!in_array($field, ['auth_id', 'role_id', 'company_id'])) {
                $data[$field] = $request->has($field) ? 2 : 1;
            }
        }

        $permission = Permission::updateOrCreate(
            ['role_id' => $role->id],
            $data
        );

        Activity::create([
            'company_id' => $targetCompanyId ?: 102,
            'auth_id' => Auth::id(),
            'table_name' => 'permissions',
            'table_id' => $permission->id,
            'operation' => 'create',
            'description' => 'Created permission for role: ' . $role->role_name . ($targetCompanyId ? " (Company ID: {$targetCompanyId})" : " (Global)"),
        ]);

        return redirect()->route('permissions.index', ['company_id' => $targetCompanyId])
            ->with('success', "Permissions for role '{$role->role_name}' created successfully!");
    }

    /* ================= EDIT ================= */
    public function edit($id)
    {
        $authUser = Auth::user();

        $userPermission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id ?: 102);
            })
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($userPermission && $userPermission->permission_edit == 2))) {
            abort(403, 'Unauthorized');
        }

        $permission = Permission::with(['role', 'company'])->findOrFail($id);

        if ((int)$permission->role_id === 9 || ($permission->role && in_array(strtolower(trim($permission->role->role_name)), ['super admin', 'superadmin'], true))) {
            return redirect()->route('permissions.index')->with('info', 'Super Admin inherently possesses universal access across all modules.');
        }

        $role = $permission->role;
        $targetCompanyId = $permission->company_id ?: ($role?->company_id ?: null);
        $companyModules = $targetCompanyId ? \App\Services\CompanyModuleService::getCompanyModules($targetCompanyId) : null;

        $rolesQuery = Role::query()
            ->where('id', '!=', 9)
            ->whereRaw("LOWER(role_name) NOT IN ('super admin', 'superadmin')");
        if ($targetCompanyId) {
            $rolesQuery->where('company_id', $targetCompanyId)->orWhereNull('company_id');
        }
        $roles = $rolesQuery->get();

        return view('permission.edit', compact('permission', 'roles', 'companyModules'));
    }

    /* ================= SHOW ================= */
    public function show($id)
    {
        $authUser = Auth::user();

        $userPermission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id ?: 102);
            })
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($userPermission && $userPermission->permission_show == 2))) {
            abort(403, 'Unauthorized');
        }

        $permission = Permission::with(['role', 'company'])->findOrFail($id);

        return view('permission.show', compact('permission'));
    }

    /* ================= UPDATE ================= */
    public function update(Request $request, $id)
    {
        $authUser = Auth::user();

        $userPermission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id ?: 102);
            })
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($userPermission && $userPermission->permission_edit == 2))) {
            abort(403, 'Unauthorized');
        }

        $permission = Permission::findOrFail($id);

        if ((int)$permission->role_id === 9) {
            return redirect()->route('permissions.index')->with('info', 'Super Admin inherently possesses universal access across all modules.');
        }

        $companyId = $permission->company_id ?: (TenantManager::getActiveCompanyId() ?: 102);

        $input = $request->all();
        $fields = (new Permission)->getFillable();

        foreach ($fields as $field) {
            if (!in_array($field, ['auth_id', 'role_id', 'company_id'])) {
                $input[$field] = $request->has($field) ? 2 : 1;
            }
        }

        $permission->update($input);

        Activity::create([
            'company_id' => $companyId,
            'auth_id' => Auth::id(),
            'table_name' => 'permissions',
            'table_id' => $permission->id,
            'operation' => 'update',
            'description' => 'Updated permission for role ID: ' . $permission->role_id,
        ]);

        return redirect()->route('permissions.index')
            ->with('success', 'Permission updated successfully!');
    }

    /* ================= DELETE ================= */
    public function destroy($id)
    {
        $authUser = Auth::user();

        $userPermission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id ?: 102);
            })
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($userPermission && $userPermission->permission_delete == 2))) {
            abort(403, 'Unauthorized');
        }

        $permission = Permission::findOrFail($id);

        if ((int)$permission->role_id === 9) {
            return redirect()->route('permissions.index')->with('info', 'Super Admin inherently possesses universal access across all modules.');
        }

        $companyId = $permission->company_id ?: (TenantManager::getActiveCompanyId() ?: 102);
        $roleId = $permission->role_id;

        $permission->delete();

        Activity::create([
            'company_id' => $companyId,
            'auth_id' => Auth::id(),
            'table_name' => 'permissions',
            'table_id' => $id,
            'operation' => 'delete',
            'description' => 'Deleted permission for role ID: ' . $roleId,
        ]);

        return redirect()->route('permissions.index')
            ->with('success', 'Permission deleted successfully!');
    }
}
