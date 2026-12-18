<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AppliedJob;
use App\Models\JobListing;
use App\Models\JobSeeker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobApplicationController extends Controller
{
    public function store(Request $request, JobListing $jobListing)
    {
        // Check authentication across both guards
        $user = Auth::guard('job_seeker')->user() ?? Auth::user();

        if (!$user) {
            return redirect()
                ->route('job-seeker.login')
                ->with('error', 'Please login as a Job Seeker to apply for this job.');
        }

        // Check if user is a Job Seeker
        $isJobSeekerGuard = Auth::guard('job_seeker')->check();

        $isJobSeekerRole = $user->roles()
            ->where('roles.slug', 'job-seeker')
            ->wherePivot('status', 1)
            ->where('roles.status', 1)
            ->exists();

        $jobSeeker = JobSeeker::where('auth_id', $user->id)->first();

        $isJobSeeker = $isJobSeekerGuard || $isJobSeekerRole || $jobSeeker;

        if (!$isJobSeeker) {
            return back()
                ->with('error', 'Only registered Job Seekers can apply for jobs.');
        }

        // If job seeker record doesn't exist yet, create basic record
        if (!$jobSeeker) {
            $jobSeeker = JobSeeker::create([
                'auth_id' => $user->id,
                'first_name' => $user->name ?? 'Candidate',
                'last_name' => '',
                'email' => $user->email,
                'status' => 1,
            ]);
        }

        $alreadyApplied = AppliedJob::where('job_listing_id', $jobListing->id)
            ->where('auth_id', $user->id)
            ->exists();

        if ($alreadyApplied) {
            return back()
                ->with('error', 'You have already applied for this job.');
        }

        $request->validate([
            'cover_letter' => ['nullable', 'string', 'max:5000'],
        ]);

        $applicantName = trim(($jobSeeker->first_name ?? '') . ' ' . ($jobSeeker->last_name ?? ''));
        if (empty($applicantName)) {
            $applicantName = $user->name ?? 'Candidate';
        }

        AppliedJob::create([
            'job_listing_id' => $jobListing->id,
            'job_seeker_id' => $jobSeeker->id,
            'auth_id' => $user->id,
            'applicant_name' => $applicantName,
            'applicant_email' => $jobSeeker->email ?? $user->email,
            'applicant_mobile' => $jobSeeker->mobile,
            'resume_file' => $jobSeeker->resume_file,
            'cover_letter' => $request->input('cover_letter'),
            'status' => 'applied',
        ]);

        return back()
            ->with('success', 'Job applied successfully.');
    }
}