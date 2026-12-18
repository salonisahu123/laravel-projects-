<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JobCategoryController extends Controller
{
    private function checkJobCategoryAccess(): void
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
            'You are not authorized to manage job categories.'
        );
    }

    public function index(Request $request)
    {
        $this->checkJobCategoryAccess();

        $jobCategories = JobCategory::orderBy('id', 'desc')->get();

        $editJobCategory = null;

        if ($request->filled('edit')) {
            $editJobCategory = JobCategory::where('id', $request->edit)->first();

            if (!$editJobCategory) {
                return redirect()
                    ->route('job-portal.job-categories.index')
                    ->with('error', 'Job category not found.');
            }
        }

        return view('admin.job-portal.job-categories.index', compact(
            'jobCategories',
            'editJobCategory'
        ));
    }

    public function store(Request $request)
    {
        $this->checkJobCategoryAccess();

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                'unique:job_categories,name',
            ],
            'status' => ['required', 'boolean'],
        ]);

        JobCategory::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => $request->status,
        ]);

        return redirect()
            ->route('job-portal.job-categories.index')
            ->with('success', 'Job category added successfully.');
    }

    public function update(Request $request, JobCategory $jobCategory)
    {
        $this->checkJobCategoryAccess();

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                'unique:job_categories,name,' . $jobCategory->id,
            ],
            'status' => ['required', 'boolean'],
        ]);

        $jobCategory->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => $request->status,
        ]);

        return redirect()
            ->route('job-portal.job-categories.index')
            ->with('success', 'Job category updated successfully.');
    }

    public function toggleStatus(JobCategory $jobCategory)
    {
        $this->checkJobCategoryAccess();

        $jobCategory->update([
            'status' => !$jobCategory->status,
        ]);

        return back()->with('success', 'Job category status updated successfully.');
    }

    public function destroy(JobCategory $jobCategory)
    {
        $this->checkJobCategoryAccess();

       if (
        $jobCategory->jobListings()->exists()
        || $jobCategory->jobRole()->exists()
        ) {
            return back()->with(
                'error',
                'This job category cannot be deleted because job roles or job listings are assigned to it.'
            );
        }

        $jobCategory->delete();

        return back()->with('success', 'Job category deleted successfully.');
    }
}