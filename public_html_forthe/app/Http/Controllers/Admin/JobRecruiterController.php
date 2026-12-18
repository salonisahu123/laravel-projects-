<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobRecruiter;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JobRecruiterController extends Controller
{
    public function index()
    {
        $jobRecruiters = JobRecruiter::with('user')
            ->withCount('jobListings')
            ->latest()
            ->get();

        return view('admin.job-portal.job-recruiters.index', compact('jobRecruiters'));
    }

    public function show(JobRecruiter $jobRecruiter)
    {
        $jobRecruiter->load(['user', 'jobListings' => function ($q) {
            $q->latest();
        }]);

        return view('admin.job-portal.job-recruiters.show', compact('jobRecruiter'));
    }

    public function updateStatus(Request $request, JobRecruiter $jobRecruiter)
    {
        $validated = $request->validate([
            'status' => ['required', 'boolean'],
        ]);

        $status = (bool) $validated['status'];

        $jobRecruiter->update([
            'status' => $status,
        ]);

        if ($jobRecruiter->auth_id) {
            User::where('id', $jobRecruiter->auth_id)->update([
                'status' => $status,
            ]);

            DB::table('user_roles')
                ->where('user_id', $jobRecruiter->auth_id)
                ->update([
                    'status' => $status,
                    'updated_at' => now(),
                ]);
        }

        $msg = $status ? 'Job Recruiter approved successfully.' : 'Job Recruiter status set to inactive/rejected.';

        return back()->with('success', $msg);
    }

    public function destroy(JobRecruiter $jobRecruiter)
    {
        if ($jobRecruiter->auth_id) {
            User::where('id', $jobRecruiter->auth_id)->delete();
        }

        $jobRecruiter->delete();

        return back()->with('success', 'Job Recruiter deleted successfully.');
    }
}