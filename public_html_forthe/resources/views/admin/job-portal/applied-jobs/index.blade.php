@extends('admin.layouts.app')

@section('title', 'Applied Jobs')

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Applied Jobs',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Job Portal'],
        ['name' => 'Applied Jobs']
    ]
])

<div class="content-wrapper">

    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">

            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="card-title mb-0">Applied Job List</h4>

                        <span class="badge px-3 py-2"
                              style="background:#1a3d26; color:#fff; border-radius:4px;">
                            Total Applications: {{ $appliedJobs->count() }}
                        </span>
                    </div>

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped align-middle"
                               id="appliedJobTable">

                            <thead style="background:#676846; color:#fff;">
                                <tr>
                                    <th width="70">#</th>
                                    <th>Job Title</th>
                                    <th>Company</th>
                                    <th>Applicant Name</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th width="120">Status</th>
                                    <th>Applied Date</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($appliedJobs as $key => $appliedJob)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>

                                        <td>
                                            <strong>
                                                {{ $appliedJob->jobListing?->job_title ?? 'N/A' }}
                                            </strong>
                                        </td>

                                        <td>
                                            {{ $appliedJob->jobListing?->company_name ?? 'N/A' }}
                                        </td>

                                        <td>
                                            {{ $appliedJob->applicant_name ?? $appliedJob->jobSeeker?->name ?? $appliedJob->user?->name ?? 'N/A' }}
                                        </td>

                                        <td>
                                            {{ $appliedJob->applicant_email ?? $appliedJob->user?->email ?? 'N/A' }}
                                        </td>

                                        <td>
                                            {{ $appliedJob->applicant_mobile ?? 'N/A' }}
                                        </td>

                                        <td>
                                            @php
                                                $status = $appliedJob->status ?? 'applied';
                                            @endphp

                                            @if($status == 'applied')
                                                <span class="badge bg-primary">Applied</span>
                                            @elseif($status == 'shortlisted')
                                                <span class="badge bg-success">Shortlisted</span>
                                            @elseif($status == 'rejected')
                                                <span class="badge bg-danger">Rejected</span>
                                            @elseif($status == 'selected')
                                                <span class="badge bg-info">Selected</span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    {{ ucfirst($status) }}
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            {{ $appliedJob->created_at?->format('d M Y') ?? 'N/A' }}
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
    $('#appliedJobTable').DataTable({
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