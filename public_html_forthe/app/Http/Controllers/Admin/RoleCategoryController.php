<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoleCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RoleCategoryController extends Controller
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
            'You are not authorized to manage role categories.'
        );
    }

    public function index(Request $request)
    {
        $this->checkSuperAdmin();

        $roleCategories = RoleCategory::orderBy('id', 'desc')->get();

        $editRoleCategory = null;

        if ($request->filled('edit')) {
            $editRoleCategory = RoleCategory::findOrFail($request->edit);
        }

        return view('admin.role-categories.index', compact(
            'roleCategories',
            'editRoleCategory'
        ));
    }

    public function store(Request $request)
    {
        $this->checkSuperAdmin();

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:role_categories,name',
            ],
            'status' => ['required', 'boolean'],
        ]);

        RoleCategory::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => $request->status,
        ]);

        return redirect()
            ->route('role-categories.index')
            ->with('success', 'Role category added successfully.');
    }

    public function update(Request $request, RoleCategory $roleCategory)
    {
        $this->checkSuperAdmin();

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:role_categories,name,' . $roleCategory->id,
            ],
            'status' => ['required', 'boolean'],
        ]);

        $roleCategory->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => $request->status,
        ]);

        return redirect()
            ->route('role-categories.index')
            ->with('success', 'Role category updated successfully.');
    }

    public function toggleStatus(RoleCategory $roleCategory)
    {
        $this->checkSuperAdmin();

        $roleCategory->update([
            'status' => !$roleCategory->status,
        ]);

        return back()->with('success', 'Role category status updated successfully.');
    }

    public function destroy(RoleCategory $roleCategory)
    {
        $this->checkSuperAdmin();

        if ($roleCategory->roles()->exists()) {
            return back()->with(
                'error',
                'This role category cannot be deleted because roles are assigned to it.'
            );
        }

        $roleCategory->delete();

        return back()->with('success', 'Role category deleted successfully.');
    }
}