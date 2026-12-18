<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Location;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class InfrastructureController extends Controller
{
    public function locations(): View
    {
        $locations = Location::latest()->get();

        return view('admin.locations.index', compact('locations'));
    }

    public function storeLocation(Request $request): RedirectResponse
    {
        $data = $this->validateLocation($request);
        $data['user_id'] = Auth::id();
        Location::create($data);

        return back()->with('success', 'Location / Lab added successfully.');
    }

    public function updateLocation(Request $request, Location $location): RedirectResponse
    {
        $location->update($this->validateLocation($request, $location->id));

        return back()->with('success', "{$location->name} updated successfully.");
    }

    public function destroyLocation(Location $location): RedirectResponse
    {
        $location->delete();

        return back()->with('success', 'Location deleted.');
    }

    public function departments(): View
    {
        $departments = Department::with('location')->latest()->get();
        $locations = Location::orderBy('name')->get();

        return view('admin.departments.index', compact('departments', 'locations'));
    }

    public function storeDepartment(Request $request): RedirectResponse
    {
        $data = $this->validateDepartment($request);
        $data['user_id'] = Auth::id();
        Department::create($data);

        return back()->with('success', 'Department added successfully.');
    }

    public function updateDepartment(Request $request, Department $department): RedirectResponse
    {
        $department->update($this->validateDepartment($request));

        return back()->with('success', "{$department->dept_name} updated successfully.");
    }

    public function destroyDepartment(Department $department): RedirectResponse
    {
        $department->delete();

        return back()->with('success', 'Department deleted.');
    }

    public function faculty(): View
    {
        $employees = Employee::with(['department', 'location', 'role'])->latest()->get();
        $departments = Department::orderBy('dept_name')->get();
        $locations = Location::orderBy('name')->get();
        $roles = Role::orderBy('name')->get();

        return view('admin.faculty.index', compact('employees', 'departments', 'locations', 'roles'));
    }

    public function storeFaculty(Request $request): RedirectResponse
    {
        $data = $this->validateFaculty($request);
        $data['experience_years'] = $data['experience_years'] ?? 0;
        $data = $this->withFacultyPhoto($request, $data);
        Employee::create($data);

        return back()->with('success', 'Faculty / Staff member added successfully.');
    }

    public function updateFaculty(Request $request, Employee $employee): RedirectResponse
    {
        $data = $this->validateFaculty($request, $employee->id);
        $data['experience_years'] = $data['experience_years'] ?? 0;
        $data = $this->withFacultyPhoto($request, $data);
        $employee->update($data);

        return back()->with('success', "{$employee->name} updated successfully.");
    }

    public function destroyFaculty(Employee $employee): RedirectResponse
    {
        $employee->delete();

        return back()->with('success', 'Faculty record removed.');
    }

    private function validateLocation(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', Rule::unique('locations', 'code')->ignore($ignoreId)],
            'location_type' => ['required', 'in:campus_block,laboratory,library,classroom,office'],
            'capacity' => ['nullable', 'integer', 'min:1'],
        ]);
    }

    private function validateDepartment(Request $request): array
    {
        return $request->validate([
            'dept_name' => ['required', 'string', 'max:255'],
            'dept_code' => ['nullable', 'string', 'max:50'],
            'location_id' => ['nullable', 'exists:locations,id'],
        ]);
    }

    private function validateFaculty(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'employee_code' => ['required', 'string', 'max:50', Rule::unique('employees', 'employee_code')->ignore($ignoreId)],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:25'],
            'staff_type' => ['required', 'in:teaching,non_teaching,lab_staff,admin'],
            'designation' => ['required', 'string', 'max:150'],
            'qualification' => ['nullable', 'string', 'max:150'],
            'specialization' => ['nullable', 'string', 'max:150'],
            'department_id' => ['required', 'exists:departments,id'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'role_id' => ['nullable', 'exists:roles,id'],
            'pci_faculty_id' => ['nullable', 'string', 'max:100'],
            'experience_years' => ['nullable', 'integer', 'min:0'],
            'publications' => ['nullable', 'integer', 'min:0'],
            'patents' => ['nullable', 'integer', 'min:0'],
            'bio' => ['nullable', 'string', 'max:10000'],
            'is_active' => ['nullable', 'boolean'],
            'photo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:5120'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function withFacultyPhoto(Request $request, array $data): array
    {
        unset($data['photo_file']);

        if (! $request->hasFile('photo_file')) {
            return $data;
        }

        $photo = $request->file('photo_file');

        if (! $photo instanceof UploadedFile) {
            throw new RuntimeException('The uploaded faculty photo could not be read.');
        }

        $directory = public_path('uploads/faculty');

        if (! is_dir($directory) && ! mkdir($directory, 0755, true) && ! is_dir($directory)) {
            throw new RuntimeException('Unable to create the faculty photo upload directory.');
        }

        $fileName = $photo->hashName();
        $photo->move($directory, $fileName);
        $data['photo'] = "uploads/faculty/{$fileName}";

        return $data;
    }

    public function roles(Request $request): View
    {
        $roles = Role::with('permissions')
            ->withCount(['users', 'employees'])
            ->orderBy('id')
            ->get();

        $permissions = Permission::orderBy('module')->orderBy('action')->get()->groupBy('module');
        $totalPermissions = $permissions->flatten()->count();
        $activeSlug = $request->query('role', optional($roles->first())->slug);
        $activeRole = $roles->firstWhere('slug', $activeSlug) ?? $roles->first();

        return view('admin.roles.index', compact('roles', 'permissions', 'totalPermissions', 'activeRole'));
    }

    public function storeRole(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'clone_from_role_id' => ['nullable', 'integer', 'exists:roles,id'],
        ]);

        $baseSlug = Str::slug($data['name']) ?: 'custom-role';
        $slug = $baseSlug;
        $counter = 2;
        while (Role::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $role = Role::create([
            'name' => $data['name'],
            'slug' => $slug,
        ]);

        if (! empty($data['clone_from_role_id'])) {
            $sourceRole = Role::with('permissions')->find($data['clone_from_role_id']);
            if ($sourceRole) {
                $role->permissions()->sync($sourceRole->permissions->pluck('id')->all());
            }
        }

        return redirect()
            ->route('admin.roles.index', ['role' => $role->slug])
            ->with('success', "Role \"{$role->name}\" created successfully.");
    }

    public function updateRole(Request $request, Role $role): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
        ]);

        $updates = ['name' => $data['name']];
        if ($role->slug !== 'super-admin') {
            $baseSlug = Str::slug($data['name']) ?: $role->slug;
            $slug = $baseSlug;
            $counter = 2;
            while (Role::where('slug', $slug)->where('id', '!=', $role->id)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $updates['slug'] = $slug;
        }

        $role->update($updates);

        return redirect()
            ->route('admin.roles.index', ['role' => $role->slug])
            ->with('success', "Role renamed to \"{$role->name}\".");
    }

    public function destroyRole(Role $role): RedirectResponse
    {
        if ($role->slug === 'super-admin') {
            return back()->with('error', 'Primary Super Admin role is system-protected and cannot be deleted.');
        }

        if ($role->users()->exists() || $role->employees()->exists()) {
            return back()->with('error', "Cannot delete \"{$role->name}\" while users or staff members are assigned to it.");
        }

        $role->permissions()->detach();
        $role->delete();

        return redirect()
            ->route('admin.roles.index')
            ->with('success', "Role \"{$role->name}\" deleted.");
    }

    public function syncRolePermissions(Request $request, Role $role): RedirectResponse
    {
        $data = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $permIds = $data['permissions'] ?? [];
        $role->permissions()->sync($permIds);

        return redirect()
            ->route('admin.roles.index', ['role' => $role->slug])
            ->with('success', "Permissions updated for {$role->name} (".count($permIds).' active rules).');
    }
}
