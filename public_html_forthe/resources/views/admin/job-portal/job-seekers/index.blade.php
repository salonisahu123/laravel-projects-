@extends('admin.layouts.app')

@section('title', 'Job Seekers')

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Job Seekers',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Job Portal'],
        ['name' => 'Job Seekers']
    ]
])

<div class="content-wrapper">

    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">

            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="card-title mb-0">Job Seeker List</h4>

                        <span class="badge bg-primary px-3 py-2">
                            Total Job Seekers: {{ $jobSeekers->count() }}
                        </span>
                    </div>

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped align-middle"
                               id="jobSeekerTable">

                            <thead>
                                <tr>
                                    <th width="70">#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Designation</th>
                                    <th>Experience</th>
                                    <th>Preferred Location</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($jobSeekers as $key => $jobSeeker)

                                    <tr>
                                        <td>{{ $key + 1 }}</td>

                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                @if($jobSeeker->profile_image && file_exists(public_path($jobSeeker->profile_image)))
                                                    <img src="{{ asset($jobSeeker->profile_image) }}" alt="Profile Image" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 1px solid #d2ddd9; flex-shrink: 0;">
                                                @else
                                                    <div style="width: 40px; height: 40px; border-radius: 50%; background: #103f35; color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 16px; border: 1px solid #103f35; flex-shrink: 0;">
                                                        {{ strtoupper(substr($jobSeeker->first_name ?? 'U', 0, 1)) }}
                                                    </div>
                                                @endif
                                                <div>
                                                    <strong>
                                                        {{ $jobSeeker->first_name }}
                                                        {{ $jobSeeker->last_name }}
                                                    </strong>

                                                  
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            {{ $jobSeeker->email ?? 'N/A' }}
                                        </td>

                                        <td>
                                            {{ $jobSeeker->mobile ?? 'N/A' }}
                                        </td>

                                        <td>
                                            {{ $jobSeeker->current_designation ?? 'N/A' }}
                                        </td>

                                        <td>
                                            {{ $jobSeeker->experience ?? 'N/A' }}
                                        </td>

                                        <td>
                                            {{ $jobSeeker->preferred_location ?? 'N/A' }}
                                        </td>

                                        <td>
                                            @if($jobSeeker->status)
                                                <span class="badge bg-success">
                                                    Active
                                                </span>
                                            @else
                                                <span class="badge bg-danger">
                                                    Inactive
                                                </span>
                                            @endif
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
    $('#jobSeekerTable').DataTable({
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