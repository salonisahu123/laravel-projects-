<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index($company)
    {
        $user = auth()->user();
        $roleToEdit = null;

        // --- SUPER ADMIN ---
        if (strtolower($user->is_admin) === 'admin') {

            $roles = Role::with('user')->orderBy('id', 'DESC')->get();
            $users = User::orderBy('id', 'DESC')->get();
        }

        // --- ROLE ADMIN ---
        elseif (strtolower($user->role_id) === 'admin') {

            $usersList = User::where('id', $user->id)->pluck('id');

            $roles = Role::with('user')
                ->whereIn('user_id', $usersList)
                ->orderBy('id', 'DESC')
                ->get();

            $users = User::whereIn('id', $usersList)->get();
        }

        // --- NORMAL USER ---
        else {
            $roles = Role::with('user')
                ->where('user_id', $user->id)
                ->get();

            $users = User::where('id', $user->id)->get();
        }

        return view('admin-settings.roles.index', compact('roles', 'users', 'roleToEdit', 'company'));
    }



    public function store(Request $request, $company)
    {
        $request->validate([
            'role_name' => 'required|string|max:255',
            'user_id'   => 'required|exists:users,id',
        ]);

        Role::create($request->only('role_name', 'user_id'));

        return redirect()->route('roles.index', ['company' => $company])
                         ->with('success', 'Role created successfully!');
    }



    public function edit($company, $id)
    {
        $roleToEdit = Role::findOrFail($id);
        $roles = Role::with('user')->get();
        $users = User::all();

        return view('admin-settings.roles.index', compact('roles', 'users', 'roleToEdit', 'company'));
    }



    public function update(Request $request, $company, $id)
    {
        $request->validate([
            'role_name' => 'required|string|max:255',
            'user_id'   => 'required|exists:users,id',
        ]);

        $role = Role::findOrFail($id);
        $role->update($request->only('role_name', 'user_id'));

        return redirect()->route('roles.index', ['company' => $company])
                         ->with('success', 'Role updated successfully!');
    }



   public function destroy($company, $id)
{
    $role = Role::findOrFail($id);

    // Check if any user is using this role
    $userExists = User::where('role_id', $id)->exists();

    if ($userExists) {
        return redirect()->route('roles.index', ['company' => $company])
            ->with('error', 'This role is assigned to a user. Please change the user’s role before deleting it.');
    }

    // Check if permissions are assigned to this role
    $permissionExists = \App\Models\Permission::where('role_id', $id)->exists();
    if ($permissionExists) {
        return redirect()->route('roles.index', ['company' => $company])
            ->with('error', 'This role has permissions assigned to it. Please remove the permissions before deleting it.');
    }

    // Safe to delete
    $role->delete();

    return redirect()->route('roles.index', ['company' => $company])
        ->with('success', 'Role deleted successfully!');
}

}
