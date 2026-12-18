<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Helpers\PermissionHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PermissionController extends Controller
{
 
  public function index($company)
{
    $user = auth()->user();
    $companySlug = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));

    // -----------------------------------------
    // 1️⃣ SUPER ADMIN → SEE EVERYTHING
    // -----------------------------------------
    if (strtolower($user->is_admin) === 'admin') {
        $roles = Role::with('user')->latest()->get();
        $users = User::latest()->get();
        $permissions = Permission::with(['role', 'user'])->latest()->get();
        return view('admin-settings.permissions.index', compact('permissions', 'roles', 'users', 'company'));
    }

    // -----------------------------------------
    // 2️⃣ BLOOD BANK ADMIN → SAME BANK ONLY
    // -----------------------------------------
    if (strtolower($user->is_admin) === 'blood_bank' &&
        strtolower($user->role_id) === 'admin') 
    {
        $roles = Role::with('user')->get()->filter(fn($r) =>
            strtolower(preg_replace('/\s+/', '', $r->user->blood_bank_name ?? '')) === $companySlug
        );

        $users = User::whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$companySlug])->get();

        $permissions = Permission::whereIn('user_id', $users->pluck('id'))->get();

        return view('admin-settings.permissions.index', compact('permissions', 'roles', 'users', 'company'));
    }

    // -----------------------------------------
    // 3️⃣ STAFF WITHOUT PERMISSION ENTRY → NO ACCESS
    // -----------------------------------------
    if (strtolower($user->is_admin) === 'staff' && !$user->permission) {
        return view('admin-settings.permissions.index', [
            'permissions' => collect(),
            'roles' => collect(),
            'users' => collect(),
            'company' => $company,
        ]);
    }

    // -----------------------------------------
    // 4️⃣ STAFF → ROLE PERMISSIONS
    // -----------------------------------------

    // view_all
    if (PermissionHelper::check('role_permission_view_all')) {
        $roles = Role::with('user')->get();
        $users = User::all();
        $permissions = Permission::all();
        return view('admin-settings.permissions.index', compact('permissions', 'roles', 'users', 'company'));
    }

    // view_bank
    if (PermissionHelper::check('role_permission_view_bank')) {
        $roles = Role::with('user')->get()->filter(fn($r) =>
            strtolower(preg_replace('/\s+/', '', $r->user->blood_bank_name ?? '')) === $companySlug
        );
        $users = User::whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$companySlug])->get();
        $permissions = Permission::whereIn('user_id', $users->pluck('id'))->get();

        return view('admin-settings.permissions.index', compact('permissions', 'roles', 'users', 'company'));
    }

    // view_own
    if (PermissionHelper::check('role_permission_view_own')) {
        $roles = Role::where('user_id', $user->id)->get();
        $users = User::where('id', $user->id)->get();
        $permissions = Permission::where('user_id', $user->id)->get();

        return view('admin-settings.permissions.index', compact('permissions', 'roles', 'users', 'company'));
    }

    // Default → deny all
    return view('admin-settings.permissions.index', [
        'permissions' => collect(),
        'roles' => collect(),
        'users' => collect(),
        'company' => $company,
    ]);
}


//  public function create($company)
// {
   

//     $usedRoleIds = Permission::pluck('role_id');
//     $roles = Role::whereNotIn('id', $usedRoleIds)->get();
//     $users = User::all();

//     return view('admin-settings.permissions.create', compact('roles', 'users', 'company'));
// }

// public function create($company)
// {
//     $user = auth()->user();

//     $isSuperAdmin = strtolower($user->is_admin) === 'admin';
//     $isRoleAdmin  = strtolower($user->role_id) === 'admin';

//     // Already-used roles
//     $usedRoleIds = Permission::pluck('role_id')->toArray();

//     /**
//      * --------------------------------------
//      * SUPER ADMIN → ALL ROLES
//      * --------------------------------------
//      */
//     if ($isSuperAdmin) {
//         $roles = Role::whereNotIn('id', $usedRoleIds)->get();
//     }

//     /**
//      * --------------------------------------
//      * ROLE ADMIN → EXCEPT SUPER ROLES
//      * --------------------------------------
//      */
//     elseif ($isRoleAdmin) {
//         $roles = Role::whereNotIn('id', $usedRoleIds)
//             ->where('role_name', '!=', 'Super Admin') // safety
//             ->get();
//     }

//     /**
//      * --------------------------------------
//      * STAFF → NO ACCESS
//      * --------------------------------------
//      */
//     else {
//         $roles = collect(); // block role creation
//     }

//     // Optional: users list (keep as-is or restrict if needed)
//     $users = User::all();

//     return view(
//         'admin-settings.permissions.create',
//         compact('roles', 'users', 'company')
//     );
// }

public function create($company)
{
    $user = auth()->user();

    $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

    /* =====================================================
     | Permissions
     ===================================================== */
    $canViewAll  = PermissionHelper::check('role_permission_view_all')
                    || strtolower($user->is_admin) === 'admin';

    $canViewBank = PermissionHelper::check('role_permission_view_bank')
                    || strtolower($user->role_id) === 'admin';

    $canViewOwn  = PermissionHelper::check('role_permission_view_own');

    /* =====================================================
     | Base Query
     ===================================================== */
    $query = Role::query()
        ->whereNotExists(function ($q) {
            $q->select(DB::raw(1))
              ->from('permissions')
              ->whereColumn('permissions.role_id', 'roles.id');
        })
        ->join('users', 'users.id', '=', 'roles.user_id')
        ->select('roles.*');

    /* =====================================================
     | Apply Permissions
     ===================================================== */
    if ($canViewAll) {

        // no restriction

    } elseif ($canViewBank) {

        $query->whereRaw(
            "LOWER(REPLACE(users.blood_bank_name,' ','')) = ?",
            [$userBank]
        )
        ->where('roles.role_name', '!=', 'Super Admin');

    } elseif ($canViewOwn) {

        $roles = collect();
        $users = User::all();

        return view('admin-settings.permissions.create', compact('roles', 'users', 'company'));
    } else {
        abort(403);
    }

    $roles = $query->orderBy('roles.role_name')->get();
    $users = User::all();

    return view('admin-settings.permissions.create', compact('roles', 'users', 'company'));
}



public function store(Request $request, $company)
{
    // Validate that role_id exists
    $request->validate([
        'role_id' => 'required|exists:roles,id',
    ]);

    // Prepare data for saving
    $data = $request->all();

    // Auto-assign user + company
    $data['user_id'] = Auth::id();
    $data['company'] = $company;

    // Create permission record
    Permission::create($data);

    return redirect()->route('permissions.index', ['company' => $company])
        ->with('success', 'Permissions assigned successfully.');
}


// public function edit($company, Permission $permission)
// {
//     $user = auth()->user();

//     $companySlug = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));
//     $recordCompany = strtolower(preg_replace('/\s+/', '', $permission->user->blood_bank_name));

//     // SUPER ADMIN
//     if (strtolower($user->is_admin) === 'admin' ||) {
//         return view('admin-settings.permissions.edit', [
//             'permission' => $permission,
//             'roles' => Role::all(),
//             'users' => User::all(),
//             'company' => $company
//         ]);
//     }

//     // EDIT_ALL
//     if (PermissionHelper::check('role_permission_edit')) {
//         return view('admin-settings.permissions.edit', compact('permission', 'company'));
//     }

    
   

//     abort(403);
// }

public function edit($company, Permission $permission)
{
    $user = auth()->user();

    $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));
    $recordBank = strtolower(preg_replace('/\s+/', '', $permission->user->blood_bank_name ?? ''));

    $isSuperAdmin = strtolower($user->is_admin) === 'admin';
    $isRoleAdmin  = strtolower($user->role_id) === 'admin';

    /**
     * --------------------------------------
     * 1️⃣ SUPER ADMIN → FULL ACCESS
     * --------------------------------------
     */
    if ($isSuperAdmin) {
        return view('admin-settings.permissions.edit', [
            'permission' => $permission,
            'roles'      => Role::all(),
            'users'      => User::all(),
            'company'    => $company
        ]);
    }

    /**
     * --------------------------------------
     * 2️⃣ ROLE ADMIN → SAME BANK ONLY
     * --------------------------------------
     */
    if ($isRoleAdmin && $userBank === $recordBank) {
        return view('admin-settings.permissions.edit', [
            'permission' => $permission,
            'roles'      => Role::where('role_name', '!=', 'Super Admin')->get(),
            'users'      => User::whereRaw(
                "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                [$userBank]
            )->get(),
            'company'    => $company
        ]);
    }

    /**
     * --------------------------------------
     * 3️⃣ STAFF → NEED EDIT PERMISSION
     * --------------------------------------
     */
    if (
        PermissionHelper::check('role_permission_edit') &&
        $userBank === $recordBank
    ) {
        return view('admin-settings.permissions.edit', [
            'permission' => $permission,
            'company'    => $company
        ]);
    }

    /**
     * --------------------------------------
     * ❌ NO ACCESS
     * --------------------------------------
     */
    abort(403, 'Unauthorized');
}


     public function show($company, $id)
    {
        $permission = Permission::findOrFail($id);
        $roles = Role::all();
        $users = User::all();

        return view('admin-settings.permissions.show', compact('permission', 'roles', 'users', 'company'));
    }

    public function update(Request $request, $company, $id)
{
    $permission = Permission::findOrFail($id);

    $data = $request->all();

    // Loop through all permission fields and set missing ones to 0
    foreach ($permission->getFillable() as $field) {
        if (!in_array($field, ['id', 'role_id', 'user_id', 'company'])) {
            $data[$field] = $request->has($field) ? 1 : 0;
        }
    }

    $permission->update($data);

    return redirect()->route('permissions.index', $company)
        ->with('success', 'Permissions updated successfully.');
}


   public function destroy($company, $id)
{
    if (!PermissionHelper::check('role_permission_delete')) {
        abort(403);
    }

    Permission::findOrFail($id)->delete();

    return back()->with('success', 'Permission deleted successfully.');
}

}
