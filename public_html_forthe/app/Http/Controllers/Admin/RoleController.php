<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\RoleCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RoleController extends Controller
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
            'You are not authorized to manage roles.'
        );
    }

    private function preventSuperAdminChange(Role $role): void
    {
        abort_if(
            $role->slug === 'super-admin',
            403,
            'Super Admin role cannot be modified.'
        );
    }

    public function index(Request $request)
    {
        $this->checkSuperAdmin();

        $roles = Role::with('roleCategory')
            ->where('slug', '!=', 'super-admin')
            ->orderBy('id', 'desc')
            ->get();

        $roleCategories = RoleCategory::where('status', true)
            ->orderBy('name')
            ->get();

        $editRole = null;

        if ($request->filled('edit')) {
            $editRole = Role::where('slug', '!=', 'super-admin')
                ->findOrFail($request->edit);
        }

        return view('admin.roles.index', compact(
            'roles',
            'roleCategories',
            'editRole'
        ));
    }

    public function store(Request $request)
    {
        $this->checkSuperAdmin();

        $request->validate([
            'role_category_id' => ['required', 'exists:role_categories,id'],
            'name' => ['required', 'string', 'max:100', 'unique:roles,name'],
            'status' => ['required', 'boolean'],
        ]);

        if (Str::slug($request->name) === 'super-admin') {
            return back()
                ->withInput()
                ->withErrors([
                    'name' => 'Super Admin role cannot be created from this form.',
                ]);
        }

        Role::create([
            'role_category_id' => $request->role_category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => $request->status,
        ]);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role added successfully.');
    }

    public function update(Request $request, Role $role)
    {
        $this->checkSuperAdmin();
        $this->preventSuperAdminChange($role);

        $request->validate([
            'role_category_id' => ['required', 'exists:role_categories,id'],
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:roles,name,' . $role->id,
            ],
            'status' => ['required', 'boolean'],
        ]);

        if (Str::slug($request->name) === 'super-admin') {
            return back()
                ->withInput()
                ->withErrors([
                    'name' => 'Super Admin role cannot be used.',
                ]);
        }

        $role->update([
            'role_category_id' => $request->role_category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => $request->status,
        ]);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role updated successfully.');
    }

    public function toggleStatus(Role $role)
    {
        $this->checkSuperAdmin();
        $this->preventSuperAdminChange($role);

        $role->update([
            'status' => !$role->status,
        ]);

        return back()->with('success', 'Role status updated successfully.');
    }

    public function destroy(Role $role)
    {
        $this->checkSuperAdmin();
        $this->preventSuperAdminChange($role);

        if ($role->userRoles()->exists()) {
            return back()->with(
                'error',
                'This role cannot be deleted because it is assigned to one or more users.'
            );
        }

        $role->delete();

        return back()->with('success', 'Role deleted successfully.');
    }
}