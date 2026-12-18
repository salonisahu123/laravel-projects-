@extends('admin.layouts.app')

@section('title', 'View Job Recruiter')

@push('css')
<style>
    .recruiter-view-card {
        border: 1px solid #e7dfd2;
        border-radius: 15px;
        overflow: hidden;
        background: #ffffff;
    }

    .recruiter-view-card > .card-header {
        padding: 20px 25px;
        border-bottom: 1px solid #e9e2d7;
        background: #fffdf9;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .recruiter-view-card > .card-header h4 {
        margin: 0 0 4px;
        color: #173f38;
        font-size: 20px;
        font-weight: 700;
    }

    .recruiter-view-card > .card-header p {
        margin: 0;
        color: #777168;
        font-size: 13px;
    }

    .recruiter-view-card > .card-body {
        padding: 25px;
    }

    .view-section-card {
        padding: 22px 25px;
        margin-bottom: 24px;
        border: 1px solid #e6dfd4;
        border-radius: 14px;
        background: #fffefa;
    }

    .view-section-card:last-child {
        margin-bottom: 0;
    }

    .view-section-heading {
        padding-bottom: 12px;
        margin-bottom: 20px;
        border-bottom: 1px solid #ebe4da;
    }

    .view-section-heading h5 {
        margin: 0 0 4px;
        color: #173f38;
        font-size: 17px;
        font-weight: 700;
    }

    .view-section-heading p {
        margin: 0;
        color: #7a746b;
        font-size: 13px;
    }

    .detail-item-label {
        display: block;
        margin-bottom: 6px;
        color: #817b72;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .detail-item-value {
        color: #173f38;
        font-size: 14.5px;
        font-weight: 600;
        line-height: 1.5;
        word-break: break-word;
    }

    .status-badge-custom {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 16px;
        font-size: 12px;
        font-weight: 700;
    }
    .status-approved {
        background: #dcfce7;
        color: #166534;
    }
    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }
</style>
@endpush

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'View Job Recruiter',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Job Portal'],
        ['name' => 'Job Recruiters', 'url' => route('job-portal.job-recruiters.index')],
        ['name' => 'View Recruiter']
    ]
])

<div class="content-wrapper">

    <!-- Top Action Bar -->
    <div class="d-flex align-items-center justify-content-between mb-3">
        <a href="{{ route('job-portal.job-recruiters.index') }}" class="btn btn-sm btn-secondary" style="border-radius:8px;">
            <i class="fas fa-arrow-left me-1"></i> Back to Listing
        </a>

        <div class="d-flex align-items-center gap-2">

            @if($jobRecruiter->status)
                <form action="{{ route('job-portal.job-recruiters.status', $jobRecruiter->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="0">
                    <button type="submit" class="btn btn-sm btn-warning" style="border-radius:8px;">
                        Reject / Inactivate
                    </button>
                </form>
            @else
                <form action="{{ route('job-portal.job-recruiters.status', $jobRecruiter->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="1">
                    <button type="submit" class="btn btn-sm btn-success" style="border-radius:8px;">
                        Approve Recruiter
                    </button>
                </form>
            @endif

            <form action="{{ route('job-portal.job-recruiters.destroy', $jobRecruiter->id) }}" method="POST" id="deleteShowForm" class="d-inline delete-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger" style="border-radius:8px;">
                    <i class="fas fa-trash me-1"></i> Delete Recruiter
                </button>
            </form>

        </div>
    </div>

    <!-- Main View Card -->
    <div class="card recruiter-view-card shadow-sm">
        <div class="card-header">
            <div>
                <h4><i class="fas fa-user-tie me-2" style="color:#173f38;"></i> {{ $jobRecruiter->first_name }} {{ $jobRecruiter->last_name }}</h4>
                <p>Registered on {{ $jobRecruiter->created_at ? $jobRecruiter->created_at->format('d M Y, h:i A') : 'N/A' }}</p>
            </div>
            <div>
                @if($jobRecruiter->status)
                    <span class="status-badge-custom status-approved">Approved</span>
                @else
                    <span class="status-badge-custom status-pending">Pending Approval</span>
                @endif
            </div>
        </div>

        <div class="card-body">

            <!-- SECTION 1: RECRUITER CONTACT DETAILS -->
            <div class="view-section-card">
                <div class="view-section-heading">
                    <h5><i class="fas fa-id-card me-2" style="color:#173f38;"></i> Recruiter Contact Details</h5>
                    <p>Personal and contact details of the registered job recruiter.</p>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <span class="detail-item-label">Profile Image</span>
                        <div class="detail-item-value mt-2">
                            @if($jobRecruiter->user && $jobRecruiter->user->profile_image && file_exists(public_path($jobRecruiter->user->profile_image)))
                                <img src="{{ asset($jobRecruiter->user->profile_image) }}" alt="Profile Image" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 1px solid #d2ddd9;">
                            @else
                                <div style="width: 50px; height: 50px; border-radius: 50%; background: #103f35; color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 20px; border: 1px solid #103f35; text-align: center;">
                                    {{ strtoupper(substr($jobRecruiter->first_name ?? 'U', 0, 1)) }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-4">
                        <span class="detail-item-label">Full Name</span>
                        <div class="detail-item-value mt-2">{{ $jobRecruiter->first_name }} {{ $jobRecruiter->last_name }}</div>
                    </div>

                    <div class="col-md-4">
                        <span class="detail-item-label">Mobile / WhatsApp</span>
                        <div class="detail-item-value">
                            @if($jobRecruiter->mobile)
                                <a href="tel:{{ $jobRecruiter->mobile }}" class="text-decoration-none" style="color:#173f38;">
                                    <i class="fas fa-phone me-1"></i> {{ $jobRecruiter->mobile }}
                                </a>
                            @else
                                N/A
                            @endif
                        </div>
                    </div>

                    <div class="col-md-4">
                        <span class="detail-item-label">Email Address</span>
                        <div class="detail-item-value">
                            @if($jobRecruiter->email)
                                <a href="mailto:{{ $jobRecruiter->email }}" class="text-decoration-none" style="color:#173f38;">
                                    <i class="fas fa-envelope me-1"></i> {{ $jobRecruiter->email }}
                                </a>
                            @else
                                N/A
                            @endif
                        </div>
                    </div>

                    <div class="col-md-4">
                        <span class="detail-item-label">Designation</span>
                        <div class="detail-item-value">{{ $jobRecruiter->designation ?: 'N/A' }}</div>
                    </div>

                    <div class="col-md-4">
                        <span class="detail-item-label">Associated User ID</span>
                        <div class="detail-item-value">
                            @if($jobRecruiter->user)
                                User #{{ $jobRecruiter->user->id }} ({{ $jobRecruiter->user->email }})
                            @else
                                No User Record
                            @endif
                        </div>
                    </div>

                    <div class="col-md-4">
                        <span class="detail-item-label">Account Status</span>
                        <div class="detail-item-value">
                            @if($jobRecruiter->status)
                                <span class="badge bg-success px-2 py-1">Active / Approved</span>
                            @else
                                <span class="badge bg-warning text-dark px-2 py-1">Pending Admin Approval</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: COMPANY INFORMATION -->
            <div class="view-section-card">
                <div class="view-section-heading">
                    <h5><i class="fas fa-building me-2" style="color:#173f38;"></i> Company Details</h5>
                    <p>Information about the employer / hiring organization.</p>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <span class="detail-item-label">Company Name</span>
                        <div class="detail-item-value">{{ $jobRecruiter->company_name ?: 'N/A' }}</div>
                    </div>

                    <div class="col-md-6">
                        <span class="detail-item-label">Company Website</span>
                        <div class="detail-item-value">
                            @if($jobRecruiter->company_website)
                                <a href="{{ $jobRecruiter->company_website }}" target="_blank" class="text-decoration-none" style="color:#173f38;">
                                    <i class="fas fa-globe me-1"></i> {{ $jobRecruiter->company_website }}
                                </a>
                            @else
                                N/A
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: POSTED JOB LISTINGS -->
            <div class="view-section-card">
                <div class="view-section-heading d-flex align-items-center justify-content-between">
                    <div>
                        <h5><i class="fas fa-briefcase me-2" style="color:#173f38;"></i> Posted Job Listings</h5>
                        <p>All job posts submitted by this recruiter.</p>
                    </div>
                    <span class="badge bg-primary px-3 py-2">
                        Total Jobs: {{ $jobRecruiter->jobListings->count() }}
                    </span>
                </div>

                @if($jobRecruiter->jobListings->count() > 0)
                    <div class="table-responsive mt-3">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>#</th>
                                    <th>Job Title</th>
                                    <th>City / Location</th>
                                    <th>Posted Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($jobRecruiter->jobListings as $idx => $job)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td class="fw-bold">{{ $job->title ?? $job->job_title ?? 'N/A' }}</td>
                                        <td>{{ $job->city ?? $job->location ?? 'N/A' }}</td>
                                        <td>{{ $job->created_at ? $job->created_at->format('d M Y') : 'N/A' }}</td>
                                        <td>
                                            @if($job->status)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-secondary">Inactive</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">No job listings posted by this recruiter yet.</p>
                @endif
            </div>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
$(document).ready(function () {
});
</script>
@endpush
