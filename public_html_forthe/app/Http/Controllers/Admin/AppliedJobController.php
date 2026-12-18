<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppliedJob;

class AppliedJobController extends Controller
{
    private function checkAppliedJobAccess(): void
    {
        $user = auth()->user();

        $hasAccess = $user->roles()
            ->wherePivot('status', true)
            ->where('roles.status', true)
            ->where(function ($query) {
                $query->where('roles.slug', 'super-admin')
                    ->orWhere('roles.slug', 'job-seeker')
                    ->orWhere('roles.slug', 'recruiter')
                    ->orWhere('roles.slug', 'employer')
                    ->orWhere('roles.slug', 'hr-manager')
                    ->orWhere('roles.slug', 'placement-agency')
                    ->orWhereHas('roleCategory', function ($categoryQuery) {
                        $categoryQuery->where('slug', 'human-talent')
                            ->where('status', true);
                    });
            })
            ->exists();

        abort_unless(
            $hasAccess,
            403,
            'You are not authorized to view applied jobs.'
        );
    }

    private function isSuperAdmin(): bool
    {
        return auth()->user()->roles()
            ->wherePivot('status', true)
            ->where('roles.status', true)
            ->where('roles.slug', 'super-admin')
            ->exists();
    }

    private function isJobSeeker(): bool
    {
        return auth()->user()->roles()
            ->wherePivot('status', true)
            ->where('roles.status', true)
            ->where('roles.slug', 'job-seeker')
            ->exists();
    }

    private function isRecruiter(): bool
    {
        return auth()->user()->roles()
            ->wherePivot('status', true)
            ->where('roles.status', true)
            ->whereIn('roles.slug', [
                'recruiter',
                'employer',
                'hr-manager',
                'placement-agency',
            ])
            ->exists();
    }

    public function index()
    {
        $this->checkAppliedJobAccess();

        $query = AppliedJob::with([
            'jobListing',
            'jobListing.recruiter',
            'jobSeeker',
            'user',
        ])->latest();

        /*
        |--------------------------------------------------------------------------
        | Super Admin
        |--------------------------------------------------------------------------
        | Super admin ko all applied jobs dikhenge.
        */
        if ($this->isSuperAdmin()) {
            $appliedJobs = $query->get();

            return view('admin.job-portal.applied-jobs.index', compact('appliedJobs'));
        }

        /*
        |--------------------------------------------------------------------------
        | Job Seeker
        |--------------------------------------------------------------------------
        | Job seeker ko sirf uske khud ke applied jobs dikhenge.
        */
        if ($this->isJobSeeker()) {
            $appliedJobs = $query
                ->where('auth_id', auth()->id())
                ->get();

            return view('admin.job-portal.applied-jobs.index', compact('appliedJobs'));
        }

        /*
        |--------------------------------------------------------------------------
        | Recruiter
        |--------------------------------------------------------------------------
        | Recruiter ko sirf uski jobs par aaye applications dikhenge.
        | Abhi recruiter registration connect baad me hoga, isliye auth_id based jobs bhi include hain.
        */
        if ($this->isRecruiter()) {
            $appliedJobs = $query
                ->whereHas('jobListing', function ($jobQuery) {
                    $jobQuery->where('auth_id', auth()->id());
                })
                ->get();

            return view('admin.job-portal.applied-jobs.index', compact('appliedJobs'));
        }

        $appliedJobs = collect();

        return view('admin.job-portal.applied-jobs.index', compact('appliedJobs'));
    }
}