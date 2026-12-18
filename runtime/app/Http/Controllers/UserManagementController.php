<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:manage_users_and_roles_users');
    }

    public function index()
    {
        $users = User::with('roles')
            ->whereDoesntHave('roles', function($q) {
                $q->where('name', 'Super Admin');
            })
            ->where(function($q) {
                // Show users who don't have an employee profile (e.g. system admins)
                // OR users who have an employee profile WITH web_login = 1
                $q->doesntHave('employee')
                  ->orWhereHas('employee.loginAccess', function($q2) {
                      $q2->where('web_login', 1);
                  });
            })
            ->get();
            
        return view('admin.user_management.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        $businesses = \App\Models\Business::all();
        return view('admin.user_management.users.create', compact('roles', 'businesses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'roles' => 'array'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'avatar' => '',
        ]);

        if($request->roles){
            $user->assignRole($request->roles);
        }

        if($request->businesses){
            $user->accessibleBusinesses()->sync($request->businesses);
        }

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        if ($user->hasRole('Super Admin')) {
            abort(403, 'You cannot edit a Super Admin.');
        }

        $roles = Role::all();
        $businesses = \App\Models\Business::all();
        $userRoles = $user->roles->pluck('name')->toArray();
        $userBusinesses = $user->accessibleBusinesses->pluck('id')->toArray();
        return view('admin.user_management.users.edit', compact('user', 'roles', 'userRoles', 'businesses', 'userBusinesses'));
    }

    public function update(Request $request, User $user)
    {
        if ($user->hasRole('Super Admin')) {
            abort(403, 'You cannot update a Super Admin.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'password' => 'nullable|string|min:8',
            'roles' => 'array'
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        if($request->password) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        $user->syncRoles($request->roles ?? []);
        $user->accessibleBusinesses()->sync($request->businesses ?? []);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->hasRole('Super Admin') || $user->id === 1) {
            return redirect()->back()->with('error', 'You cannot delete the primary Super Admin.');
        }

        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'You cannot delete your own account.');
        }

        try {
            // Clean up related sessions and tokens safely
            try { $user->tokens()->delete(); } catch (\Exception $e) {}
            try { \App\Models\UserBusinessSession::where('user_id', $user->id)->delete(); } catch (\Exception $e) {}

            // Detach roles and accessible businesses
            try { $user->roles()->detach(); } catch (\Exception $e) {}
            try { $user->accessibleBusinesses()->detach(); } catch (\Exception $e) {}

            $user->delete();
            return redirect()->route('users.index')->with('success', "User '{$user->name}' deleted successfully.");
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', 'Cannot delete this user because they are associated with existing records (e.g. employee profile, transactions, or audit logs).');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete user: ' . $e->getMessage());
        }
    }
}
