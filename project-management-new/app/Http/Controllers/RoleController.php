<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller
{
    // ================= INDEX =================
    public function index(Request $request)
    {
        $authUser = Auth::user();
        $editRole = null;

        $permission = \DB::table('permissions')
            ->where('role_id', $authUser->role_id)
            ->first();

        $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
        $isGlobal = \App\Services\TenantManager::isGlobalView();

        // Selected filter company from query or session
        $filterCompanyId = $request->query('company_id', $activeCompanyId);

        // Hide Super Admin from UI listing (Super Admin inherently has all system permissions)
        $query = Role::with('company')
            ->where('id', '!=', 9)
            ->whereRaw("LOWER(role_name) NOT IN ('super admin', 'superadmin')");

        // 🔥 SUPER ADMIN
        if ($authUser->is_admin == 'ADM') {
            if ($filterCompanyId && $filterCompanyId !== 'all') {
                $query->where(function($q) use ($filterCompanyId) {
                    $q->where('company_id', $filterCompanyId)->orWhereNull('company_id');
                });
            }
            $query->latest();
        }
        // 🔥 COMPANY ADMIN
        elseif ($authUser->is_admin == 'COM') {
            $myCompanyId = $authUser->id;
            $query->where(function($q) use ($myCompanyId) {
                $q->where('company_id', $myCompanyId)->orWhereNull('company_id');
            })->latest();
        }
        // 🔥 EMPLOYEES WITH PERMISSION
        elseif ($permission && ($permission->all_role_view == 2 || $permission->role_show == 2)) {
            $targetCompanyId = $authUser->company_id ?: 102;
            $query->where(function($q) use ($targetCompanyId) {
                $q->where('company_id', $targetCompanyId)->orWhereNull('company_id');
            })->latest();
        }
        // ❌ NO ACCESS
        else {
            $query->whereRaw('1=0');
        }

        $roles = $query->get();

        if ($request->has('edit')) {
            $editRole = Role::findOrFail($request->edit);
        }

        $companies = ($authUser->is_admin == 'ADM')
            ? \App\Models\User::where('is_admin', 'COM')->orderBy('name')->get()
            : collect();

        return view('role.index', compact('roles', 'editRole', 'companies', 'filterCompanyId'));
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $authUser = Auth::user();

        // 🔥 PERMISSION CHECK
        $permission = \DB::table('permissions')
            ->where('role_id', $authUser->role_id)
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->role_add == 2))) {
            return back()->with('error', 'No permission to create role');
        }

        $request->validate([
            'role_name' => 'required|string|max:255',
        ]);

        if (in_array(strtolower(trim($request->role_name)), ['super admin', 'superadmin'], true)) {
            return back()->with('error', 'Super Admin is a reserved system role and cannot be created.');
        }

        if ($authUser->is_admin == 'ADM') {
            $companyId = $request->filled('company_id') && $request->company_id !== 'global'
                ? (int)$request->company_id
                : null;
            $roleType = ($companyId === null) ? 'global' : 'custom';
        } else {
            $companyId = $authUser->is_admin == 'COM' ? $authUser->id : ($authUser->company_id ?: 102);
            $roleType = 'custom';
        }

        $exists = Role::where('role_name', $request->role_name)
            ->where(function ($q) use ($companyId) {
                if ($companyId === null) {
                    $q->whereNull('company_id');
                } else {
                    $q->where('company_id', $companyId);
                }
            })
            ->exists();

        if ($exists) {
            return back()->with('error', 'A role with this name already exists in this scope.');
        }

        $role = Role::create([
            'role_name'  => $request->role_name,
            'role_type'  => $roleType,
            'company_id' => $companyId,
            'auth_id'    => $authUser->id,
        ]);

        // Auto-seed a baseline permission record so users assigned to this role never hit 403 No permission on /dashboard
        try {
            $permModel = new \App\Models\Permission();
            $templateRole = Role::where('id', '!=', $role->id)
                ->whereRaw('LOWER(role_name) = ?', [strtolower(trim($role->role_name))])
                ->first();
            $templatePerm = $templateRole
                ? \App\Models\Permission::where('role_id', $templateRole->id)->first()
                : null;

            if ($templatePerm) {
                $permData = collect($templatePerm->getAttributes())->except(['id', 'created_at', 'updated_at'])->toArray();
                $permData['role_id'] = $role->id;
                $permData['company_id'] = $companyId;
                $permData['auth_id'] = $authUser->id;
                $permData['dash_show'] = 2;
                \DB::table('permissions')->insert(array_merge($permData, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            } else {
                \DB::table('permissions')->insert([
                    'auth_id'    => $authUser->id,
                    'company_id' => $companyId,
                    'role_id'    => $role->id,
                    'dash_show'  => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            \Log::warning('Auto permission seeding failed for role ' . $role->id . ': ' . $e->getMessage());
        }

        Activity::create([
            'company_id' => $companyId ?: 102,
            'auth_id'    => $authUser->id,
            'table_name' => 'roles',
            'table_id'   => $role->id,
            'operation'  => 'create',
            'description'=> 'Created role: ' . $role->role_name . ($companyId ? " (Company ID: {$companyId})" : ' (Global)'),
        ]);

        return redirect()->route('roles.index', ['company_id' => $companyId])
            ->with('success', "Role '{$role->role_name}' created successfully!");
    }

    // ================= UPDATE =================
    public function update(Request $request, $id)
    {

        $authUser = Auth::user();

        // 🔥 PERMISSION ADDED
        $permission = \DB::table('permissions')
            ->where('role_id', $authUser->role_id)
            ->first();

        if (!($authUser->is_admin == 'ADM' || ($permission && $permission->role_edit == 2))) {
            return back()->with('error', 'No permission');
        }

        $role = Role::findOrFail($id);

        if ((int)$role->id === 9 || in_array(strtolower(trim($role->role_name)), ['super admin', 'superadmin'], true)) {
            return back()->with('error', 'Super Admin is a protected system role and cannot be deleted.');
        }

        $request->validate([
            'role_name' => 'required|string|max:255',
        ]);

        if (in_array(strtolower(trim($request->role_name)), ['super admin', 'superadmin'], true)) {
            return back()->with('error', 'Super Admin is a reserved system role and cannot be created.');
        }
        
        // ✅ GLOBAL ROLE LOCK
        if ($role->role_type == 'global' && $authUser->is_admin != 'ADM') {
            return back()->with('error', 'Only Super Admin can edit global roles');
        }

        // if ($role->company_id === null && $authUser->is_admin != 'ADM') {
        //     return back()->with('error', 'Only Super Admin can edit this role');
        // }

        $userCompanyId = $authUser->is_admin == 'COM' ? $authUser->id : $authUser->company_id;
        if ($authUser->is_admin != 'ADM' && $role->company_id !== null && (int)$userCompanyId !== (int)$role->company_id) {
            return back()->with('error', 'Unauthorized');
        }

        $exists = Role::where('role_name', $request->role_name)
            ->where('company_id', $role->company_id)
            ->where('id', '!=', $id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Role already exists');
        }

        $updateData = ['role_name' => $request->role_name];
        if ($authUser->is_admin == 'ADM' && $request->has('company_id')) {
            $comp = ($request->company_id !== 'global' && $request->filled('company_id')) ? (int)$request->company_id : null;
            $updateData['company_id'] = $comp;
            $updateData['role_type'] = ($comp === null) ? 'global' : 'custom';
        }

        $role->update($updateData);

        Activity::create([
            'company_id' => $role->company_id ?: ($userCompanyId ?: 102),
            'auth_id'    => $authUser->id,
            'table_name' => 'roles',
            'table_id'   => $role->id,
            'operation'  => 'update',
            'description'=> 'Updated role: ' . $role->role_name,
        ]);

        return redirect()->route('roles.index')
            ->with('success', 'Role updated successfully');
    }

    // ================= DELETE =================
    public function destroy($id)
    {
        $authUser = Auth::user();

        // 🔥 PERMISSION ADDED
        $permission = \DB::table('permissions')
            ->where('role_id', $authUser->role_id)
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->role_delete == 2))) {
            return back()->with('error', 'No permission');
        }

        $role = Role::findOrFail($id);

        if ((int)$role->id === 9 || in_array(strtolower(trim($role->role_name)), ['super admin', 'superadmin'], true)) {
            return back()->with('error', 'Super Admin is a protected system role and cannot be deleted.');
        }
        
        // ✅ GLOBAL ROLE LOCK
        if ($role->role_type == 'global' && $authUser->is_admin != 'ADM') {
            return back()->with('error', 'Only Super Admin can delete global roles');
        }

        $userCompanyId = $authUser->is_admin == 'COM' ? $authUser->id : $authUser->company_id;
        if ($authUser->is_admin != 'ADM' && $role->company_id !== null && (int)$userCompanyId !== (int)$role->company_id) {
            return back()->with('error', 'Unauthorized');
        }

        $role->delete();

        Activity::create([
            'company_id' => $role->company_id ?: ($userCompanyId ?: 102),
            'auth_id'    => $authUser->id,
            'table_name' => 'roles',
            'table_id'   => $role->id,
            'operation'  => 'delete',
            'description'=> 'Deleted role: ' . $role->role_name,
        ]);

        return redirect()->route('roles.index')
            ->with('success', 'Role deleted successfully');
    }
}