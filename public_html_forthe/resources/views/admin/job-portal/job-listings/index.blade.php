@extends('admin.layouts.app')

@section('title', 'Job Listings')

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Job Listings',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Job Portal'],
        ['name' => 'Job Listings']
    ]
])

<div class="content-wrapper">

    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">

            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="card-title mb-0">Job Listing List</h4>

                        <div class="d-flex align-items-center gap-2">

                            <a href="{{ route('job-portal.job-listings.create') }}"
                               class="btn btn-sm text-white px-3 py-2"
                               style="background:#1a3d26; border-radius:4px; font-weight:700;">
                                + Add Job
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped align-middle"
                               id="jobListingTable">

                            <thead style="background:#676846; color:#fff;">
                                <tr>
                                    <th width="70">#</th>
                                    <th>Job Title</th>
                                    <th>Company</th>
                                    <th>Category</th>
                                    <th>Role</th>
                                    @if($showPropertyColumn)
                                    <th>Property</th>
                                    @endif
                                    <th>Location</th>
                                    <th>Job Type</th>
                                    <th>Salary</th>
                                    <th>Experience</th>
                                    <th>Deadline</th>
                                    <th>Applications</th>
                                    <th width="100">Status</th>
                                    <th width="220">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($jobListings as $key => $jobListing)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>

                                        <td>
                                            <strong>{{ $jobListing->job_title }}</strong>

                                        </td>

                                        <td>
                                            {{ $jobListing->company_name ?? 'N/A' }}

                                            @if($jobListing->recruiter)
                                                <br>
                                                <small class="text-muted">
                                                    Recruiter:
                                                    {{ $jobListing->recruiter->first_name ?? '' }}
                                                    {{ $jobListing->recruiter->last_name ?? '' }}

                                                    @if(empty($jobListing->recruiter->first_name) && empty($jobListing->recruiter->last_name))
                                                        Recruiter #{{ $jobListing->recruiter->id }}
                                                    @endif
                                                </small>
                                            @endif
                                        </td>

                                        <td>
                                            {{ $jobListing->category?->name ?? $jobListing->job_category ?? 'N/A' }}
                                        </td>
                                        
                                        <td>
                                            {{ $jobListing->jobRole->name ?? 'N/A' }}
                                        </td>
                                        
                                        @if($showPropertyColumn)
                                                    <td>
                                                        {{ $jobListing->property?->property_title ?? 'N/A' }}
                                                    </td>
                                        @endif

                                        <td>
                                            {{ $jobListing->location ?? 'N/A' }}
                                        </td>

                                        <td>
                                            {{ $jobListing->job_type ?? 'N/A' }}
                                        </td>

                                        <td>
                                            {{ $jobListing->salary_range ?? 'N/A' }}
                                        </td>

                                        <td>
                                            {{ $jobListing->experience_required ?? 'N/A' }}
                                        </td>

                                        <td>
                                            @if($jobListing->application_deadline)
                                                {{ \Carbon\Carbon::parse($jobListing->application_deadline)->format('d M Y') }}
                                            @else
                                                N/A
                                            @endif
                                        </td>

                                        <td>
                                            <span class="badge bg-info">
                                                {{ $jobListing->appliedJobs?->count() ?? 0 }}
                                            </span>
                                        </td>

                                        @php
                                            $statusStr = strtolower((string) $jobListing->status);
                                            $isApproved = in_array($statusStr, ['1', 'approved'], true) || $jobListing->status === true;
                                            $isRejected = in_array($statusStr, ['2', 'rejected'], true);
                                        @endphp

                                        <td>
                                            @if($isApproved)
                                                <span class="badge px-3 py-2"
                                                      style="background: #e6f5ed !important; color: #07804d !important; font-weight: 700; border-radius: 10px; font-size: 13px;">
                                                    Approved
                                                </span>
                                            @elseif($isRejected)
                                                <span class="badge px-3 py-2"
                                                      style="background: #fdecec !important; color: #c43d3d !important; font-weight: 700; border-radius: 10px; font-size: 13px;">
                                                    Rejected
                                                </span>
                                            @else
                                                <span class="badge px-3 py-2"
                                                      style="background: #fff8e6 !important; color: #9c6c00 !important; font-weight: 700; border-radius: 10px; font-size: 13px;">
                                                    Pending
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center gap-1 flex-nowrap" style="white-space: nowrap;">

                                                <a href="{{ route('job-portal.job-listings.show', $jobListing->id) }}"
                                                   class="btn btn-sm border-0 fw-bold px-3 py-1 text-secondary"
                                                   style="background: #f0f0f0; border-radius: 8px; font-size: 12px;">
                                                    View
                                                </a>

                                                <a href="{{ route('job-portal.job-listings.edit', $jobListing->id) }}"
                                                   class="btn btn-sm border-0 fw-bold px-3 py-1"
                                                   style="background: #e8f4fd; color: #0b69a3; border-radius: 8px; font-size: 12px;">
                                                    Edit
                                                </a>

                                                @if($isSuperAdmin)
                                                    @if(!$isApproved)
                                                        <form action="{{ route('job-portal.job-listings.status', $jobListing->id) }}"
                                                              method="POST"
                                                              class="d-inline">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="status" value="approved">
                                                            <button type="submit"
                                                                    class="btn btn-sm border-0 fw-bold px-3 py-1"
                                                                    style="background: #e7f6ee; color: #07804d; border-radius: 8px; font-size: 12px;">
                                                                Approve
                                                            </button>
                                                        </form>
                                                    @endif

                                                    @if(!$isRejected)
                                                        <form action="{{ route('job-portal.job-listings.status', $jobListing->id) }}"
                                                              method="POST"
                                                              class="d-inline">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="status" value="rejected">
                                                            <button type="submit"
                                                                    class="btn btn-sm border-0 fw-bold px-3 py-1"
                                                                    style="background: #fdecec; color: #c43d3d; border-radius: 8px; font-size: 12px;">
                                                                Reject
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endif

                                                <form action="{{ route('job-portal.job-listings.destroy', $jobListing->id) }}"
                                                      method="POST"
                                                      class="d-inline delete-form">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-sm border-0 fw-bold px-3 py-1"
                                                            style="background: #fdecec; color: #c43d3d; border-radius: 8px; font-size: 12px;">
                                                        Delete
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                @endforelse
                            </tbody>

                        </table>

                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#jobListingTable').DataTable({
        responsive: true,
        pageLength: 10,
        ordering: true,
        searching: true,
        lengthChange: true,
        autoWidth: false,
    });
});
</script>
@endpush