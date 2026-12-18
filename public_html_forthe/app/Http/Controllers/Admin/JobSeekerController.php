<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobSeeker;

class JobSeekerController extends Controller
{
    public function index()
    {
        $jobSeekers = JobSeeker::with('user')
            ->latest()
            ->get();

        return view('admin.job-portal.job-seekers.index', compact('jobSeekers'));
    }
}