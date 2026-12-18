<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Activity;
use App\Models\Permission;
use Illuminate\Support\Facades\Auth;

class DepartmentController extends Controller
{
    // ==========================================
    // LIST (ADM + ALL VIEW + OWN VIEW)
    // ==========================================
   public function index(Request $request)
{
    $user = Auth::user();
    $editDepartment = null;

    $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
    $isGlobal = \App\Services\TenantManager::isGlobalView();
    $targetCompanyId = $activeCompanyId ?: 102;

    $permission = Permission::where('role_id', $user->role_id)
        ->where(function ($q) use ($user, $targetCompanyId) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $targetCompanyId);
        })
        ->first();

    // ================= ADMIN FULL GLOBAL ACCESS =================
    if ($user->is_admin == 'ADM' && $isGlobal) {

        $departments = Department::latest()->get();

    }

    // ================= ALL DEPARTMENT VIEW / COMPANY ACCESS =================
    elseif ($user->is_admin == 'ADM' || $user->is_admin == 'COM' || ($permission && $permission->all_department_view == 2)) {

        $departments = Department::where(function($q) use ($targetCompanyId) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $targetCompanyId);
            })
            ->latest()
            ->get();

    }

    // ================= OWN DATA ONLY =================
    elseif ($permission && $permission->department_show == 2) {

        $departments = Department::where('auth_id', $user->id)
            ->where(function($q) use ($targetCompanyId) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $targetCompanyId);
            })
            ->latest()
            ->get();

    } else {
        $departments = collect();
    }

    if ($request->has('edit')) {

        $query = Department::where('id', $request->edit);

        if (!($user->is_admin == 'ADM' && $isGlobal)) {
            $query->where(function($q) use ($targetCompanyId) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $targetCompanyId);
            });
        }

        $editDepartment = $query->firstOrFail();
    }

    return view('department.index', compact('departments', 'editDepartment'));
}

    // ==========================================
    // STORE (ADD PERMISSION)
    // ==========================================
    public function store(Request $request)
{
    $user = Auth::user();

    $permission = Permission::where('role_id', $user->role_id)
        ->where(function ($q) use ($user) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $user->company_id);
        })
        ->first();

    if (!($user->is_admin == 'ADM' || $user->is_admin == 'COM' || ($permission && $permission->department_add == 2))) {
        return back()->with('error', 'No permission to add department');
    }

    $request->validate([
        'dept_name' => 'required|string|max:255',
        'dept_code' => 'nullable|string|max:50',
    ]);

    $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
    $targetCompanyId = $activeCompanyId ?: 102;

    // ✅ AUTO GENERATE UNIQUE CODE
    $lastDept = Department::where('company_id', $targetCompanyId)->latest()->first();
    $nextId = $lastDept ? $lastDept->id + 1 : 1;
    $deptCode = 'DEPT' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

    $department = Department::create([
        'dept_name'  => $request->dept_name,
        'dept_code'  => $deptCode,
        'company_id' => $targetCompanyId,
        'auth_id'    => $user->id,
    ]);

    Activity::create([
        'company_id' => $targetCompanyId,
        'auth_id'    => $user->id,
        'table_name' => 'departments',
        'table_id'   => $department->id,
        'operation'  => 'create',
        'description'=> 'Created department: '.$department->dept_name,
    ]);

    return redirect()->route('departments.index')
        ->with('success', 'Department added successfully.');
}

    // ==========================================
    // UPDATE (EDIT PERMISSION)
    // ==========================================
  public function update(Request $request, $id)
{
    $user = Auth::user();

    $department = Department::findOrFail($id);

    $permission = Permission::where('role_id', $user->role_id)
        ->where(function ($q) use ($user, $department) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $department->company_id);
        })
        ->first();

    $isOwnerCompany = $user->is_admin == 'COM' && (int)$department->company_id === (int)$user->id;
    if (!($user->is_admin == 'ADM' || $isOwnerCompany || ($permission && $permission->department_edit == 2))) {
        return back()->with('error', 'No permission to update department');
    }

    $request->validate([
        'dept_name' => 'required|string|max:255',
        'dept_code' => 'nullable|string|max:50',
    ]);

    $deptCode = $department->dept_code;
    if (empty($deptCode)) {
        $lastDept = Department::where('company_id', $department->company_id)->latest()->first();
        $nextId = $lastDept ? $lastDept->id + 1 : 1;
        $deptCode = 'DEPT' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
    }

    // ================= UPDATE =================
    $department->update([
        'dept_name' => $request->dept_name,
        'dept_code' => $deptCode,
    ]);

    Activity::create([
        'company_id' => $department->company_id ?: 102,
        'auth_id'    => $user->id,
        'table_name' => 'departments',
        'table_id'   => $department->id,
        'operation'  => 'update',
        'description'=> 'Updated department: '.$department->dept_name,
    ]);

    return redirect()->route('departments.index')
        ->with('success', 'Department updated successfully.');
}

    // ==========================================
    // DELETE (DELETE PERMISSION)
    // ==========================================
public function destroy($id)
{
    $user = Auth::user();

    $department = Department::findOrFail($id);

    $permission = Permission::where('role_id', $user->role_id)
        ->where(function ($q) use ($user, $department) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $department->company_id);
        })
        ->first();

    $isOwnerCompany = $user->is_admin == 'COM' && (int)$department->company_id === (int)$user->id;
    if (!($user->is_admin == 'ADM' || $isOwnerCompany || ($permission && $permission->department_delete == 2))) {
        return back()->with('error', 'No permission to delete department');
    }

    $department->delete();

    Activity::create([
        'company_id' => $department->company_id ?: 102,
        'auth_id'    => $user->id,
        'table_name' => 'departments',
        'table_id'   => $id,
        'operation'  => 'delete',
        'description'=> 'Deleted department: '.$department->dept_name,
    ]);

    return redirect()->route('departments.index')
        ->with('success', 'Department deleted successfully.');
}
}

