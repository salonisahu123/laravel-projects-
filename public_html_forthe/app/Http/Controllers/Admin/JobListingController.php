<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobListing;
use App\Models\JobRecruiter;
use App\Models\JobCategory;
use App\Models\JobRole;
use App\Models\PropertyListing;
use App\Models\PropertyRegistration;
use Illuminate\Http\Request;

class JobListingController extends Controller
{
    private function checkJobAccess(): void
    {
        $user = auth()->user();

        $hasAccess = $user->roles()
            ->wherePivot('status', true)
            ->where('roles.status', true)
            ->where(function ($query) {
                $query->where('roles.slug', 'super-admin')
                ->orWhereIn('roles.slug', [
                    'recruiter',
                    'employer',
                    'hr-manager',
                    'placement-agency',
                    'property-owner',
                    'property-broker',
                    'property-consultant',
                    'hotel-operator',
                    'hotel-developer',
                    'investor',
                ]);
            })
            ->exists();

        abort_unless($hasAccess, 403, 'You are not authorized to manage job listings.');
    }
    
        private function canPostPropertyJob(): bool
    {
        return auth()->user()->roles()
            ->wherePivot('status', true)
            ->where('roles.status', true)
            ->whereIn('roles.slug', [
                'property-owner',
                'property-broker',
                'property-consultant',
                'hotel-operator',
                'hotel-developer',
                'investor',
            ])
            ->exists();
    }

    private function isSuperAdmin(): bool
    {
        return auth()->user()->roles()
            ->wherePivot('status', true)
            ->where('roles.status', true)
            ->where('roles.slug', 'super-admin')
            ->exists();
    }
    
    private function canSelectProperty(): bool
    {
        return auth()->user()->roles()
            ->wherePivot('status', true)
            ->where('roles.status', true)
            ->whereIn('roles.slug', [
                'property-owner',
                'property-broker',
                'property-consultant',
                'hotel-operator',
                'hotel-developer',
                'investor',
            ])
            ->exists();
    }

    private function loggedInRecruiter()
    {
        return JobRecruiter::where('auth_id', auth()->id())->first();
    }

    private function checkRecruiterJobAccess(JobListing $jobListing): void
    {
    if ($this->isSuperAdmin()) {
        return;
    }

    if ($this->canPostPropertyJob()) {
        abort_unless(
            $jobListing->auth_id == auth()->id(),
            403,
            'You are not authorized to access this job.'
        );

        return;
    }

    $loggedInRecruiter = $this->loggedInRecruiter();

    abort_unless(
        $loggedInRecruiter,
        403,
        'Recruiter profile not found.'
    );

    abort_unless(
        $jobListing->job_recruiter_id == $loggedInRecruiter->id,
        403,
        'You are not authorized to access this job.'
    );
}

      public function index()
{
    $this->checkJobAccess();

    $isSuperAdmin = $this->isSuperAdmin();

    $showPropertyColumn =
        $isSuperAdmin
        || $this->canPostPropertyJob();

    $relations = [
        'user',
        'recruiter',
        'property',
        'category',
        'jobRole',
        'appliedJobs',
    ];

    if ($isSuperAdmin) {
        $jobListings = JobListing::with($relations)
            ->latest()
            ->get();
    } elseif ($this->canPostPropertyJob()) {
        $jobListings = JobListing::with($relations)
            ->where('auth_id', auth()->id())
            ->latest()
            ->get();
    } else {
        $loggedInRecruiter = $this->loggedInRecruiter();

        abort_unless(
            $loggedInRecruiter,
            403,
            'Recruiter profile not found.'
        );

        $jobListings = JobListing::with($relations)
            ->where('job_recruiter_id', $loggedInRecruiter->id)
            ->latest()
            ->get();
    }

    return view(
        'admin.job-portal.job-listings.index',
        compact(
            'jobListings',
            'showPropertyColumn',
            'isSuperAdmin'
        )
    );
}

   public function create()
{
    $this->checkJobAccess();

    $isSuperAdmin = $this->isSuperAdmin();
    $canSelectProperty = $this->canPostPropertyJob();

    $jobRecruiters = $isSuperAdmin
        ? JobRecruiter::where('status', true)
            ->orderBy('id', 'desc')
            ->get()
        : collect();

    $jobCategories = JobCategory::where('status', true)
        ->orderBy('name')
        ->get();

    $jobRoles = JobRole::where('status', true)
        ->orderBy('name')
        ->get();

    if ($isSuperAdmin) {
        $properties = PropertyListing::where('status', true)
            ->orderBy('property_title')
            ->get();
    } elseif ($canSelectProperty) {
        $properties = PropertyListing::where('auth_id', auth()->id())
            ->where('status', true)
            ->orderBy('property_title')
            ->get();
    } else {
        $properties = collect();
    }

    $propertyCompanies = PropertyRegistration::whereIn(
        'auth_id',
        $properties->pluck('auth_id')->filter()->unique()
    )->pluck('company_name', 'auth_id');

    $companyName = null;

    if (!$isSuperAdmin) {
        if ($canSelectProperty) {
            $companyName = PropertyRegistration::where('auth_id', auth()->id())
                ->value('company_name');
        } else {
            $companyName = JobRecruiter::where('auth_id', auth()->id())
                ->value('company_name');
        }
    }

    return view('admin.job-portal.job-listings.create', compact(
        'jobRecruiters',
        'jobCategories',
        'jobRoles',
        'properties',
        'propertyCompanies',
        'companyName',
        'isSuperAdmin',
        'canSelectProperty'
    ));
}

       public function store(Request $request)
    {
        $this->checkJobAccess();
    
        $isSuperAdmin = $this->isSuperAdmin();
        $isPropertyJobPoster = $this->canPostPropertyJob();
    
        $request->validate([
            'job_recruiter_id' => ['nullable', 'exists:job_recruiters,id'],
            'job_category_id' => ['nullable', 'exists:job_categories,id'],
            'property_listing_id' => [
                $isPropertyJobPoster && !$isSuperAdmin ? 'required' : 'nullable',
                'exists:property_listings,id',
            ],
            'job_role_id' => ['nullable', 'exists:job_roles,id'],
            'job_title' => ['required', 'string', 'max:200'],
            'company_name' => ['nullable', 'string', 'max:200'],
            'location' => ['nullable', 'string', 'max:150'],
            'job_type' => ['nullable', 'string', 'max:100'],
            'salary_range' => ['nullable', 'string', 'max:150'],
            'experience_required' => ['nullable', 'string', 'max:150'],
            'skills' => ['nullable', 'string'],
            'application_deadline' => ['nullable', 'date'],
            'job_description' => ['nullable', 'string'],
            'status' => ['required', 'boolean'],
        ]);
    
        if ($isSuperAdmin) {
            $jobRecruiterId = $request->job_recruiter_id;
        } elseif ($isPropertyJobPoster) {
            $jobRecruiterId = null;
        } else {
            $loggedInRecruiter = $this->loggedInRecruiter();
    
            abort_unless(
                $loggedInRecruiter,
                403,
                'Recruiter profile not found.'
            );
    
            $jobRecruiterId = $loggedInRecruiter->id;
        }
    
        if (
            $isPropertyJobPoster
            && !$isSuperAdmin
            && $request->filled('property_listing_id')
        ) {
            $propertyBelongsToUser = PropertyListing::where(
                'id',
                $request->property_listing_id
            )
                ->where('auth_id', auth()->id())
                ->where('status', true)
                ->exists();
    
            abort_unless(
                $propertyBelongsToUser,
                403,
                'You are not authorized to post a job for this property.'
            );
        }
    
        if ($isSuperAdmin) {
            $propertyListingId = $request->property_listing_id;
        } elseif ($isPropertyJobPoster) {
            $propertyListingId = $request->property_listing_id;
        } else {
            $propertyListingId = null;
        }
        
        $companyName = null;

        if ($isSuperAdmin) {
            if ($propertyListingId) {
                $property = PropertyListing::find($propertyListingId);
        
                $companyName = PropertyRegistration::where('auth_id', $property?->auth_id)
                    ->value('company_name');
            } elseif ($jobRecruiterId) {
                $companyName = JobRecruiter::where('id', $jobRecruiterId)
                    ->value('company_name');
            }
        } elseif ($isPropertyJobPoster) {
            $companyName = PropertyRegistration::where('auth_id', auth()->id())
                ->value('company_name');
        } else {
            $companyName = JobRecruiter::where('auth_id', auth()->id())
                ->value('company_name');
        }

        $initialStatus = $isSuperAdmin ? 'approved' : 'pending';
    
        JobListing::create([
            'auth_id' => auth()->id(),
            'job_recruiter_id' => $jobRecruiterId,
            'property_listing_id' => $propertyListingId,
            'job_category_id' => $request->job_category_id,
            'job_role_id' => $request->job_role_id,
            'job_title' => $request->job_title,
            'company_name' => $companyName,
            'location' => $request->location,
            'job_type' => $request->job_type,
            'salary_range' => $request->salary_range,
            'experience_required' => $request->experience_required,
            'skills' => $request->skills,
            'application_deadline' => $request->application_deadline,
            'job_description' => $request->job_description,
            'status' => $initialStatus,
        ]);
    
        $msg = $isSuperAdmin
            ? 'Job listing added and approved successfully.'
            : 'Job listing added successfully and is pending admin approval.';

        return redirect()
            ->route('job-portal.job-listings.index')
            ->with('success', $msg);
    }

        public function show(JobListing $jobListing)
    {
        $this->checkJobAccess();
        $this->checkRecruiterJobAccess($jobListing);
    
        $showPropertyField =
            $this->isSuperAdmin()
            || $this->canPostPropertyJob();
    
        $jobListing->load([
            'user',
            'recruiter',
            'property',
            'category',
            'jobRole',
            'appliedJobs' => function ($query) {
                $query->with(['jobSeeker', 'user'])->latest();
            },
        ]);
    
        return view(
            'admin.job-portal.job-listings.show',
            compact(
                'jobListing',
                'showPropertyField'
            )
        );
    }

        public function edit(JobListing $jobListing)
{
    $this->checkJobAccess();
    $this->checkRecruiterJobAccess($jobListing);

    $isSuperAdmin = $this->isSuperAdmin();
    $canSelectProperty = $this->canPostPropertyJob();

    $jobRecruiters = $isSuperAdmin
        ? JobRecruiter::where('status', true)
            ->orderBy('id', 'desc')
            ->get()
        : collect();

    $jobCategories = JobCategory::where('status', true)
        ->orderBy('name')
        ->get();

    $jobRoles = JobRole::where('status', true)
        ->orderBy('name')
        ->get();

    if ($isSuperAdmin) {
        $properties = PropertyListing::where('status', true)
            ->orderBy('property_title')
            ->get();
    } elseif ($canSelectProperty) {
        $properties = PropertyListing::where('auth_id', auth()->id())
            ->where('status', true)
            ->orderBy('property_title')
            ->get();
    } else {
        $properties = collect();
    }
    
    $propertyCompanies = PropertyRegistration::whereIn(
    'auth_id',
    $properties->pluck('auth_id')->filter()->unique()
)->pluck('company_name', 'auth_id');

    return view('admin.job-portal.job-listings.edit', compact(
        'jobListing',
        'jobRecruiters',
        'jobCategories',
        'jobRoles',
        'properties',
        'isSuperAdmin',
        'canSelectProperty'
    ));
}

    public function update(Request $request, JobListing $jobListing)
    {
    $this->checkJobAccess();
    $this->checkRecruiterJobAccess($jobListing);

    $isSuperAdmin = $this->isSuperAdmin();
    $isPropertyJobPoster = $this->canPostPropertyJob();

    $request->validate([
        'job_recruiter_id' => ['nullable', 'exists:job_recruiters,id'],
        'job_category_id' => ['nullable', 'exists:job_categories,id'],
        'property_listing_id' => [
            $isPropertyJobPoster && !$isSuperAdmin ? 'required' : 'nullable',
            'exists:property_listings,id',
        ],
        'job_role_id' => ['nullable', 'exists:job_roles,id'],
        'job_title' => ['required', 'string', 'max:200'],
        'company_name' => ['nullable', 'string', 'max:200'],
        'location' => ['nullable', 'string', 'max:150'],
        'job_type' => ['nullable', 'string', 'max:100'],
        'salary_range' => ['nullable', 'string', 'max:150'],
        'experience_required' => ['nullable', 'string', 'max:150'],
        'skills' => ['nullable', 'string'],
        'application_deadline' => ['nullable', 'date'],
        'job_description' => ['nullable', 'string'],
    ]);

    if ($isSuperAdmin) {
        $jobRecruiterId = $request->job_recruiter_id;
    } elseif ($isPropertyJobPoster) {
        $jobRecruiterId = null;
    } else {
        $loggedInRecruiter = $this->loggedInRecruiter();

        abort_unless(
            $loggedInRecruiter,
            403,
            'Recruiter profile not found.'
        );

        $jobRecruiterId = $loggedInRecruiter->id;
    }

    if (
        $isPropertyJobPoster
        && !$isSuperAdmin
        && $request->filled('property_listing_id')
    ) {
        $propertyBelongsToUser = PropertyListing::where(
            'id',
            $request->property_listing_id
        )
            ->where('auth_id', auth()->id())
            ->where('status', true)
            ->exists();

        abort_unless(
            $propertyBelongsToUser,
            403,
            'You are not authorized to use this property.'
        );
    }

    $propertyListingId = ($isSuperAdmin || $isPropertyJobPoster)
        ? $request->property_listing_id
        : null;

    $jobListing->update([
        'job_recruiter_id' => $jobRecruiterId,
        'property_listing_id' => $propertyListingId,
        'job_category_id' => $request->job_category_id,
        'job_role_id' => $request->job_role_id,
        'job_title' => $request->job_title,
        'company_name' => $request->company_name,
        'location' => $request->location,
        'job_type' => $request->job_type,
        'salary_range' => $request->salary_range,
        'experience_required' => $request->experience_required,
        'skills' => $request->skills,
        'application_deadline' => $request->application_deadline,
        'job_description' => $request->job_description,
    ]);

    return redirect()
        ->route('job-portal.job-listings.index')
        ->with('success', 'Job listing updated successfully.');
}

    public function updateStatus(Request $request, JobListing $jobListing)
    {
        $this->checkJobAccess();

        abort_unless($this->isSuperAdmin(), 403, 'Only Super Admin can update job status.');

        $validated = $request->validate([
            'status' => ['required', \Illuminate\Validation\Rule::in(['0', '1', '2', 0, 1, 2, 'pending', 'approved', 'rejected'])],
        ]);

        $val = (string) $validated['status'];
        $statusValue = match ($val) {
            '1', 'approved' => 'approved',
            '2', 'rejected' => 'rejected',
            default => 'pending',
        };

        $jobListing->update([
            'status' => $statusValue,
        ]);

        return redirect()
            ->route('job-portal.job-listings.index')
            ->with('success', 'Job listing status updated successfully.');
    }

    public function destroy(JobListing $jobListing)
    {
        $this->checkJobAccess();
        $this->checkRecruiterJobAccess($jobListing);

        $jobListing->delete();

        return back()->with('success', 'Job listing deleted successfully.');
    }
}