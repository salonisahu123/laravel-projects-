<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobCategory;
use App\Models\JobRole;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class JobRoleController extends Controller
{
    private function checkJobRoleAccess(): void
    {
        $user = auth()->user();

        $hasAccess = $user->roles()
            ->wherePivot('status', true)
            ->where('roles.status', true)
            ->where(function ($query) {
                $query->where('roles.slug', 'super-admin')
                    ->orWhereHas('roleCategory', function ($categoryQuery) {
                        $categoryQuery->where('slug', 'human-talent')
                            ->where('status', true);
                    });
            })
            ->exists();

        abort_unless(
            $hasAccess,
            403,
            'You are not authorized to manage job roles.'
        );
    }

    public function index(Request $request)
    {
        $this->checkJobRoleAccess();

        $jobRoles = JobRole::with('category')
            ->latest()
            ->get();

        $jobCategories = JobCategory::where('status', true)
            ->orderBy('name')
            ->get();

        $editJobRole = null;

        if ($request->filled('edit')) {
            $editJobRole = JobRole::find($request->edit);

            if (!$editJobRole) {
                return redirect()
                    ->route('job-portal.job-roles.index')
                    ->with('error', 'Job role not found.');
            }
        }

        return view('admin.job-portal.job-roles.index', compact(
            'jobRoles',
            'jobCategories',
            'editJobRole'
        ));
    }

    public function store(Request $request)
    {
        $this->checkJobRoleAccess();

        $request->validate([
            'job_category_id' => [
                'required',
                'exists:job_categories,id',
            ],
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('job_roles', 'name')
                    ->where(function ($query) use ($request) {
                        return $query->where(
                            'job_category_id',
                            $request->job_category_id
                        );
                    }),
            ],
            'status' => [
                'required',
                'boolean',
            ],
        ]);

        JobRole::create([
            'job_category_id' => $request->job_category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => $request->status,
        ]);

        return redirect()
            ->route('job-portal.job-roles.index')
            ->with('success', 'Job role added successfully.');
    }

    public function update(Request $request, JobRole $jobRole)
    {
        $this->checkJobRoleAccess();

        $request->validate([
            'job_category_id' => [
                'required',
                'exists:job_categories,id',
            ],
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('job_roles', 'name')
                    ->ignore($jobRole->id)
                    ->where(function ($query) use ($request) {
                        return $query->where(
                            'job_category_id',
                            $request->job_category_id
                        );
                    }),
            ],
            'status' => [
                'required',
                'boolean',
            ],
        ]);

        $jobRole->update([
            'job_category_id' => $request->job_category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => $request->status,
        ]);

        return redirect()
            ->route('job-portal.job-roles.index')
            ->with('success', 'Job role updated successfully.');
    }

    public function toggleStatus(JobRole $jobRole)
    {
        $this->checkJobRoleAccess();

        $jobRole->update([
            'status' => !$jobRole->status,
        ]);

        return back()
            ->with('success', 'Job role status updated successfully.');
    }

    public function destroy(JobRole $jobRole)
    {
        $this->checkJobRoleAccess();

        if ($jobRole->jobListings()->exists()) {
            return back()->with(
                'error',
                'This job role cannot be deleted because job listings are assigned to it.'
            );
        }

        $jobRole->delete();

        return back()
            ->with('success', 'Job role deleted successfully.');
    }
}