@extends('admin.layouts.app')

@section('title', 'Job Recruiters')

@push('css')
<style>
.recruiter-action-buttons {
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    gap: 6px !important;
    white-space: nowrap !important;
}
.recruiter-action-buttons .btn {
    white-space: nowrap;
}
.recruiter-action-buttons form {
    display: inline-block;
    margin: 0;
}
</style>
@endpush

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Job Recruiters',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Job Portal'],
        ['name' => 'Job Recruiters']
    ]
])

<div class="content-wrapper">

    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">

            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="card-title mb-0">Job Recruiter List</h4>

                        <span class="badge bg-primary px-3 py-2">
                            Total Recruiters: {{ $jobRecruiters->count() }}
                        </span>
                    </div>

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped align-middle"
                               id="jobRecruiterTable">

                            <thead>
                                <tr>
                                    <th width="50">#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Company</th>
                                    <th>Designation</th>
                                    <th>Job Listings</th>
                                    <th>Status</th>
                                    <th width="140" class="text-center">Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($jobRecruiters as $key => $jobRecruiter)

                                    <tr>
                                        <td>{{ $key + 1 }}</td>

                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                @if($jobRecruiter->user && $jobRecruiter->user->profile_image && file_exists(public_path($jobRecruiter->user->profile_image)))
                                                    <img src="{{ asset($jobRecruiter->user->profile_image) }}" alt="Profile Image" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 1px solid #d2ddd9; flex-shrink: 0;">
                                                @else
                                                    <div style="width: 40px; height: 40px; border-radius: 50%; background: #103f35; color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 16px; border: 1px solid #103f35; flex-shrink: 0;">
                                                        {{ strtoupper(substr($jobRecruiter->first_name ?? 'U', 0, 1)) }}
                                                    </div>
                                                @endif
                                                <strong>
                                                    {{ $jobRecruiter->first_name }}
                                                    {{ $jobRecruiter->last_name }}
                                                </strong>
                                            </div>
                                        </td>

                                        <td>
                                            {{ $jobRecruiter->email ?? 'N/A' }}
                                        </td>

                                        <td>
                                            {{ $jobRecruiter->mobile ?? 'N/A' }}
                                        </td>

                                        <td>
                                            {{ $jobRecruiter->company_name ?? 'N/A' }}

                                            @if($jobRecruiter->company_website)
                                                <br>
                                                <a href="{{ $jobRecruiter->company_website }}"
                                                   target="_blank">
                                                    Website
                                                </a>
                                            @endif
                                        </td>

                                        <td>
                                            {{ $jobRecruiter->designation ?? 'N/A' }}
                                        </td>

                                        <td>
                                            <span class="badge bg-info">
                                                {{ $jobRecruiter->job_listings_count }}
                                            </span>
                                        </td>

                                        <td>
                                            @if($jobRecruiter->status)
                                                <span class="badge bg-success">
                                                    Approved
                                                </span>
                                            @else
                                                <span class="badge bg-warning text-dark">
                                                    Pending
                                                </span>
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            <div class="recruiter-action-buttons justify-content-center">

                                                <a href="{{ route('job-portal.job-recruiters.show', $jobRecruiter->id) }}"
                                                   class="btn btn-sm btn-secondary">
                                                    View
                                                </a>

                                                @if($jobRecruiter->status)

                                                    <form action="{{ route('job-portal.job-recruiters.status', $jobRecruiter->id) }}"
                                                          method="POST"
                                                          class="d-inline">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="status" value="0">
                                                        <button type="submit" class="btn btn-sm btn-warning">
                                                            Reject
                                                        </button>
                                                    </form>

                                                @else

                                                    <form action="{{ route('job-portal.job-recruiters.status', $jobRecruiter->id) }}"
                                                          method="POST"
                                                          class="d-inline">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="status" value="1">
                                                        <button type="submit" class="btn btn-sm btn-success">
                                                            Approve
                                                        </button>
                                                    </form>

                                                @endif

                                                <form action="{{ route('job-portal.job-recruiters.destroy', $jobRecruiter->id) }}"
                                                      method="POST"
                                                      class="d-inline delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        Delete
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>

                                @endforeach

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
    $('#jobRecruiterTable').DataTable({
        responsive: true,
        pageLength: 10,
        ordering: true,
        searching: true,
        lengthChange: true,
        autoWidth: false,
    });});
</script>
@endpush