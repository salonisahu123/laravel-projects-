@extends('admin.layouts.app')

@section('title', 'View Job Listing')

@push('css')
<link rel="stylesheet"
      href="{{ asset('admin/assets/css/property-listing-show.css') }}?v={{ time() }}">
@endpush

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'View Job Listing',
    'breadcrumb' => [
        [
            'name' => 'Dashboard',
            'url' => route('dashboard')
        ],
        [
            'name' => 'Job Listings',
            'url' => route('job-portal.job-listings.index')
        ],
        [
            'name' => 'View Job Listing'
        ]
    ]
])

@php
    $categoryName = $jobListing->category?->name
        ?? $jobListing->job_category
        ?? 'Hospitality Job';

    $recruiterName = trim(
        ($jobListing->recruiter?->first_name ?? '') . ' ' .
        ($jobListing->recruiter?->last_name ?? '')
    );

    $recruiterDisplay = $recruiterName
        ?: ($jobListing->recruiter?->company_name
            ?? $jobListing->recruiter?->email
            ?? 'N/A');

    $companyName = $jobListing->company_name
        ?: $jobListing->recruiter?->company_name
        ?: 'N/A';

    $deadlineText = null;
    if ($jobListing->application_deadline) {
        $deadlineText = \Carbon\Carbon::parse($jobListing->application_deadline)->format('d M Y');
    }

    $skills = collect(preg_split('/[,|\n]+/', (string) $jobListing->skills))
        ->map(fn ($skill) => trim($skill))
        ->filter()
        ->values();

    $applicantCount = $jobListing->appliedJobs?->count() ?? 0;

    $statusStr = strtolower((string) $jobListing->status);
    $isApproved = in_array($statusStr, ['1', 'approved'], true) || $jobListing->status === true;
    $isRejected = in_array($statusStr, ['2', 'rejected'], true);
@endphp

<div class="content-wrapper property-show-wrapper">

    <div class="card property-show-card">

        {{-- Page Header --}}
        <div class="property-show-header">

            <div>

                <h4 class="property-show-header-title">
                    Job Listing Details
                </h4>

                <p class="property-show-header-text">
                    Complete job post, recruiter, location, salary and applicant information.
                </p>

            </div>

            <div class="property-show-actions">

                <a href="{{ route('job-portal.job-listings.edit', $jobListing->id) }}"
                   class="btn btn-primary property-action-btn">

                    <i class="fa fa-edit me-1"></i>
                    Edit

                </a>

                <a href="{{ route('job-portal.job-listings.index') }}"
                   class="btn btn-light border property-action-btn">

                    <i class="fa fa-arrow-left me-1"></i>
                    Back

                </a>

            </div>

        </div>

        <div class="property-show-body">

            {{-- Main Summary Section --}}
            <div class="property-section">

                <div class="row align-items-start">

                    <div class="col-lg-12">

                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                            <div>
                                <h2 class="property-summary-title mb-1">
                                    {{ $jobListing->job_title }}
                                </h2>

                                <div class="property-summary-subtitle mb-3">
                                    {{ $categoryName }}
                                    @if($jobListing->jobRole)
                                        · {{ $jobListing->jobRole->name }}
                                    @endif
                                    @if($jobListing->job_type)
                                        · {{ $jobListing->job_type }}
                                    @endif
                                </div>
                            </div>

                            <div>
                                <form action="{{ route('job-portal.job-listings.status', $jobListing->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <select name="status"
                                            onchange="this.form.submit()"
                                            class="form-select border-0 fw-bold rounded-pill text-center py-2 px-3 {{ $isApproved ? 'bg-success text-white' : ($isRejected ? 'bg-danger text-white' : 'bg-warning text-dark') }}"
                                            style="cursor: pointer; min-width: 140px;">
                                        <option value="0" {{ !$isApproved && !$isRejected ? 'selected' : '' }}>⏳ Pending Approval</option>
                                        <option value="1" {{ $isApproved ? 'selected' : '' }}>✅ Approved</option>
                                        <option value="2" {{ $isRejected ? 'selected' : '' }}>❌ Rejected</option>
                                    </select>
                                </form>
                            </div>
                        </div>

                        <div class="row">

                            <div class="col-md-6 col-lg-3 mb-3">

                                <div class="property-detail-box">

                                    <span class="property-detail-label">
                                        Review Status
                                    </span>

                                    @if($isApproved)

                                        <span class="property-badge badge-success">
                                            <i class="fa fa-check-circle"></i>
                                            Approved / Active
                                        </span>

                                    @elseif($isRejected)

                                        <span class="property-badge badge-danger">
                                            <i class="fa fa-times-circle"></i>
                                            Rejected
                                        </span>

                                    @else

                                        <span class="property-badge badge-warning">
                                            <i class="fa fa-clock"></i>
                                            Pending Approval
                                        </span>

                                    @endif

                                </div>

                            </div>

                            <div class="col-md-6 col-lg-3 mb-3">

                                <div class="property-detail-box">

                                    <span class="property-detail-label">
                                        Salary Range
                                    </span>

                                    <div class="property-price-value" style="font-size: 18px;">
                                        {{ $jobListing->salary_range ?? 'Not Disclosed' }}
                                    </div>

                                </div>

                            </div>

                            <div class="col-md-6 col-lg-3 mb-3">

                                <div class="property-detail-box">

                                    <span class="property-detail-label">
                                        Job Type
                                    </span>

                                    <div class="property-detail-value">
                                        {{ $jobListing->job_type ?? 'N/A' }}
                                    </div>

                                </div>

                            </div>

                            <div class="col-md-6 col-lg-3 mb-3">

                                <div class="property-detail-box">

                                    <span class="property-detail-label">
                                        Experience Required
                                    </span>

                                    <div class="property-detail-value">
                                        {{ $jobListing->experience_required ?? 'N/A' }}
                                    </div>

                                </div>

                            </div>

                            <div class="col-md-6 col-lg-3 mb-3">

                                <div class="property-detail-box">

                                    <span class="property-detail-label">
                                        Job Category
                                    </span>

                                    <div class="property-detail-value">
                                        {{ $categoryName }}
                                    </div>

                                </div>

                            </div>

                            <div class="col-md-6 col-lg-3 mb-3">

                                <div class="property-detail-box">

                                    <span class="property-detail-label">
                                        Job Role
                                    </span>

                                    <div class="property-detail-value">
                                        {{ $jobListing->jobRole?->name ?? 'N/A' }}
                                    </div>

                                </div>

                            </div>

                            <div class="col-md-6 col-lg-3 mb-3">

                                <div class="property-detail-box">

                                    <span class="property-detail-label">
                                        Location
                                    </span>

                                    <div class="property-detail-value">
                                        {{ $jobListing->location ?? 'N/A' }}
                                    </div>

                                </div>

                            </div>

                            <div class="col-md-6 col-lg-3 mb-3">

                                <div class="property-detail-box">

                                    <span class="property-detail-label">
                                        Application Deadline
                                    </span>

                                    <div class="property-detail-value">
                                        {{ $deadlineText ?? 'N/A' }}
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Recruiter & Organization Information --}}
            <div class="property-section">

                <div class="property-section-heading">
                    <h5>Recruiter & Organization Details</h5>
                    <p>Information about the recruiter, company, and property listing.</p>
                </div>

                <div class="row">

                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="property-detail-box">
                            <span class="property-detail-label">Company Name</span>
                            <div class="property-detail-value">
                                {{ $companyName }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="property-detail-box">
                            <span class="property-detail-label">Recruiter Name</span>
                            <div class="property-detail-value">
                                {{ $recruiterDisplay }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="property-detail-box">
                            <span class="property-detail-label">Recruiter Email</span>
                            <div class="property-detail-value">
                                {{ $jobListing->recruiter?->email ?? 'N/A' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="property-detail-box">
                            <span class="property-detail-label">Recruiter Mobile</span>
                            <div class="property-detail-value">
                                {{ $jobListing->recruiter?->mobile ?? 'N/A' }}
                            </div>
                        </div>
                    </div>

                    @if($showPropertyField && $jobListing->property)
                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="property-detail-box">
                            <span class="property-detail-label">Associated Property</span>
                            <div class="property-detail-value">
                                {{ $jobListing->property->property_title }}
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="property-detail-box">
                            <span class="property-detail-label">Total Applicants</span>
                            <div class="property-detail-value">
                                <span class="property-badge badge-neutral">
                                    {{ $applicantCount }} Applications
                                </span>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            {{-- Required Skills --}}
            <div class="property-section">

                <div class="property-section-heading">
                    <h5>Key Skills & Requirements</h5>
                    <p>Required skills and qualifications specified for this role.</p>
                </div>

                @if($skills->isNotEmpty())
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($skills as $skill)
                            <span class="property-badge badge-neutral" style="font-size: 13px; padding: 6px 14px;">
                                <i class="fa fa-check text-success me-1"></i>
                                {{ $skill }}
                            </span>
                        @endforeach
                    </div>
                @else
                    <span class="text-muted">No specific skills listed.</span>
                @endif

            </div>

            {{-- Job Description --}}
            <div class="property-section">

                <div class="property-section-heading">
                    <h5>Job Description</h5>
                    <p>Detailed job responsibilities, candidate requirements and specifications.</p>
                </div>

                <div class="property-detail-box" style="line-height: 1.8; color: #222; background: #faf8f5;">
                    {!! nl2br(e($jobListing->job_description ?? 'No job description provided.')) !!}
                </div>

            </div>

            {{-- Audit & Creation Details --}}
            <div class="property-section">

                <div class="property-section-heading">
                    <h5>Audit & Creation Details</h5>
                    <p>System audit information, creator, and creation dates.</p>
                </div>

                <div class="row">

                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="property-detail-box">
                            <span class="property-detail-label">Posted By User</span>
                            <div class="property-detail-value">
                                {{ $jobListing->user?->name ?? 'System Admin' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="property-detail-box">
                            <span class="property-detail-label">Created At</span>
                            <div class="property-detail-value">
                                {{ $jobListing->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="property-detail-box">
                            <span class="property-detail-label">Last Updated</span>
                            <div class="property-detail-value">
                                {{ $jobListing->updated_at?->format('d M Y, h:i A') ?? 'N/A' }}
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            {{-- Job Applications Table Section --}}
            <div class="property-section mt-4">

                <div class="property-section-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold text-dark mb-1">
                            <i class="fa-solid fa-users text-success me-2"></i>Job Applicants ({{ $jobListing->appliedJobs?->count() ?? 0 }})
                        </h5>
                        <p class="mb-0 text-muted fs-6">Recent candidate applications submitted for this job listing.</p>
                    </div>

                    <a href="{{ route('job-portal.applied-jobs.index') }}"
                       class="btn btn-sm btn-primary px-3 py-2 fw-bold"
                       style="border-radius: 8px;">
                        <i class="fa-solid fa-list me-1"></i> View All Applications
                    </a>
                </div>

                @if($jobListing->appliedJobs && $jobListing->appliedJobs->count() > 0)

                    <div class="table-responsive mt-3">

                        <table class="table table-bordered table-striped align-middle mb-0" style="font-size: 13px;">

                            <thead class="table-light">

                                <tr>
                                    <th width="45">#</th>
                                    <th>Applicant Name</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Applied Date</th>
                                    <th>Resume</th>
                                    <th>Status</th>
                                </tr>

                            </thead>

                            <tbody>

                                @foreach($jobListing->appliedJobs->take(5) as $index => $application)

                                    @php
                                        $applicantName = $application->applicant_name
                                            ?: trim(($application->jobSeeker?->first_name ?? '') . ' ' . ($application->jobSeeker?->last_name ?? ''));

                                        $applicantName = $applicantName ?: ($application->user?->name ?? 'Candidate #' . $application->id);

                                        $applicantEmail = $application->applicant_email
                                            ?: $application->jobSeeker?->email
                                            ?: $application->user?->email
                                            ?: 'N/A';

                                        $applicantMobile = $application->applicant_mobile
                                            ?: $application->jobSeeker?->mobile
                                            ?: 'N/A';
                                    @endphp

                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td class="fw-bold text-dark">
                                            {{ $applicantName }}
                                        </td>

                                        <td>{{ $applicantEmail }}</td>

                                        <td>{{ $applicantMobile }}</td>

                                        <td>
                                            {{ $application->created_at ? $application->created_at->format('d M Y, h:i A') : 'N/A' }}
                                        </td>

                                        <td>
                                            @if($application->resume_file)
                                                <a href="{{ asset($application->resume_file) }}"
                                                   target="_blank"
                                                   class="btn btn-xs btn-outline-success px-2 py-1"
                                                   style="font-size: 11px; border-radius: 6px;">
                                                    <i class="fa-solid fa-file-pdf me-1"></i> Resume
                                                </a>
                                            @else
                                                <span class="text-muted">No Resume</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if(strtolower((string)$application->status) === 'shortlisted' || (string)$application->status === '1')
                                                <span class="badge bg-success">Shortlisted</span>
                                            @elseif(strtolower((string)$application->status) === 'rejected' || (string)$application->status === '2')
                                                <span class="badge bg-danger">Rejected</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @endif
                                        </td>
                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="p-4 text-center text-muted bg-light rounded-3 mt-3">
                        <i class="fa-solid fa-user-slash fs-3 mb-2 text-secondary d-block"></i>
                        No applications received yet for this job listing.
                    </div>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection