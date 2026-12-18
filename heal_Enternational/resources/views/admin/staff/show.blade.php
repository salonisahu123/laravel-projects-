
@extends('admin.layouts.app')

@section('title', 'Staff Details')

@php
    use App\Helpers\PermissionHelper;
@endphp

@if(
    PermissionHelper::hasPermission('Staff Management', 'view_all') ||
    PermissionHelper::hasPermission('Staff Management', 'view_own')
)

@push('css')
<style>
    .staff-profile-card {
        border-radius: 16px;
        overflow: hidden;
    }

    .staff-cover {
        height: 125px;
        background: linear-gradient(135deg, #53a92c, #2f7e1a);
    }

    .staff-avatar-wrap {
        margin-top: -62px;
    }

    .staff-avatar {
        width: 124px;
        height: 124px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid #fff;
        background: #f3f4f6;
        box-shadow: 0 8px 18px rgba(0, 0, 0, .14);
    }

    .staff-avatar-placeholder {
        width: 124px;
        height: 124px;
        border-radius: 50%;
        background: #e9ecef;
        border: 5px solid #fff;
        box-shadow: 0 8px 18px rgba(0, 0, 0, .14);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        color: #6c757d;
    }

    .staff-stat-card {
        border: 1px solid #edf0f3;
        border-radius: 12px;
        transition: .2s ease;
        height: 100%;
    }

    .staff-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 18px rgba(0, 0, 0, .07);
    }

    .staff-stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .stat-primary { background: #e8f1ff; color: #2878e3; }
    .stat-success { background: #e6f7ed; color: #28a745; }
    .stat-warning { background: #fff4dd; color: #f39c12; }
    .stat-info { background: #e5f6fb; color: #17a2b8; }

    .staff-info-item {
        border-bottom: 1px solid #edf0f3;
        padding: 14px 0;
    }

    .staff-info-item:last-child {
        border-bottom: 0;
    }

    .staff-info-label {
        color: #6c757d;
        font-size: 13px;
        margin-bottom: 3px;
    }

    .staff-info-value {
        font-weight: 600;
        color: #1f2937;
        word-break: break-word;
    }

    .staff-tabs .nav-link {
        color: #6c757d;
        font-weight: 600;
        border: 0;
        border-bottom: 3px solid transparent;
        padding: 14px 18px;
    }

    .staff-tabs .nav-link.active {
        color: #53a92c;
        background: transparent;
        border-bottom-color: #53a92c;
    }

    .project-type-badge {
        min-width: 48px;
        text-align: center;
    }
</style>
@endpush

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Staff Details',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['name' => 'Staff', 'url' => route('admin.staff.index')],
        ['name' => 'Staff Details']
    ]
])

<div class="content-wrapper">

    <div class="card border-0 shadow-sm staff-profile-card">

        <div class="staff-cover"></div>

        <div class="card-body px-4 px-md-5 pb-4">

            {{-- Profile Header --}}
            <div class="row align-items-center">

                <div class="col-md-auto text-center text-md-start">
                    <div class="staff-avatar-wrap">
                        @if($staff->image)
                            <img src="{{ asset($staff->image) }}"
                                alt="{{ $staff->name }}"
                                class="staff-avatar">
                        @else
                            <div class="staff-avatar-placeholder">
                                <i class="fa fa-user"></i>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-md mt-3 mt-md-0">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3">

                        <div>
                            <h3 class="mb-1 fw-bold">{{ $staff->name }}</h3>

                            <div class="text-muted mb-2">
                                <i class="fa fa-briefcase me-1"></i>
                                {{ $staff->role->role ?? '-' }}
                            </div>

                            @if($staff->is_active)
                                <span class="badge badge-success px-3 py-2">
                                    <i class="fa fa-check-circle me-1"></i> Active
                                </span>
                            @else
                                <span class="badge badge-danger px-3 py-2">
                                    <i class="fa fa-times-circle me-1"></i> Inactive
                                </span>
                            @endif
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.staff.index') }}" class="btn btn-dark btn-sm">
                                <i class="fa fa-arrow-left me-1"></i> Back
                            </a>

                            @if(PermissionHelper::hasPermission('Staff Management', 'edit'))
                                <a href="{{ route('admin.staff.edit', $staff->id) }}"
                                    class="btn btn-primary btn-sm">
                                    <i class="fa fa-edit me-1"></i> Edit Staff
                                </a>
                            @endif
                        </div>

                    </div>
                </div>

            </div>

            <hr class="my-4">

            {{-- Tabs --}}
            <ul class="nav staff-tabs mb-4" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active"
                        data-bs-toggle="tab"
                        href="#basic">
                        <i class="fa fa-user me-2"></i>Basic Details
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                        data-bs-toggle="tab"
                        href="#work">
                        <i class="fa fa-briefcase me-2"></i>Work Details
                    </a>
                </li>
            </ul>

            <div class="tab-content">

                {{-- Basic Details --}}
                <div class="tab-pane fade show active" id="basic">

                    <div class="row">

                    {{-- Basic Details --}}
<div class="tab-pane fade show active" id="basic">

    <div class="row">
        <div class="col-12">

            <div class="staff-info-item">
                <div class="staff-info-label">Full Name</div>
                <div class="staff-info-value">{{ $staff->name ?? '-' }}</div>
            </div>

            <div class="staff-info-item">
                <div class="staff-info-label">Email Address</div>
                <div class="staff-info-value">{{ $staff->email ?? '-' }}</div>
            </div>

            <div class="staff-info-item">
                <div class="staff-info-label">Mobile Number</div>
                <div class="staff-info-value">{{ $staff->mobile ?? '-' }}</div>
            </div>

            <div class="staff-info-item">
                <div class="staff-info-label">Role</div>
                <div class="staff-info-value">{{ $staff->role->role ?? '-' }}</div>
            </div>

            <div class="staff-info-item">
                <div class="staff-info-label">Account Status</div>
                <div class="staff-info-value">
                    @if($staff->is_active)
                        <span class="badge badge-success">Active</span>
                    @else
                        <span class="badge badge-danger">Inactive</span>
                    @endif
                </div>
            </div>

            <div class="staff-info-item">
                <div class="staff-info-label">Last Login</div>
                <div class="staff-info-value">
                    {{ $staff->last_login_at ? $staff->last_login_at->format('d M Y, h:i A') : '-' }}
                </div>
            </div>

        </div>
    </div>

</div>

                    </div>

                </div>

                {{-- Work Details --}}
                <div class="tab-pane fade" id="work">

                    <div class="row g-3 mb-4">

                       <div class="col-md-6 col-xl-3">
                            <a href="{{ route('admin.projects.index', ['staff_id' => $staff->id]) }}"
                               class="text-decoration-none text-dark">
                        
                                <div class="card staff-stat-card">
                                    <div class="card-body d-flex align-items-center gap-3">
                                        <div class="staff-stat-icon stat-primary">
                                            <i class="fa fa-folder-open"></i>
                                        </div>
                        
                                        <div>
                                            <small class="text-muted">Assigned Projects</small>
                                            <h4 class="mb-0 fw-bold">{{ $assignedProjectsCount }}</h4>
                                        </div>
                                    </div>
                                </div>
                        
                            </a>
                        </div>

                        {{-- Assigned Clients --}}
                        <div class="col-md-6 col-xl-3">
                            <a href="{{ route('admin.clients.index', ['staff_id' => $staff->id]) }}"
                               class="text-decoration-none text-dark">
                        
                                <div class="card staff-stat-card">
                                    <div class="card-body d-flex align-items-center gap-3">
                                        <div class="staff-stat-icon stat-success">
                                            <i class="fa fa-users"></i>
                                        </div>
                        
                                        <div>
                                            <small class="text-muted">Assigned Clients</small>
                                            <h4 class="mb-0 fw-bold">{{ $assignedClientCount }}</h4>
                                        </div>
                                    </div>
                                </div>
                        
                            </a>
                        </div>
                        
                        {{-- Pending Tasks --}}
                        <div class="col-md-6 col-xl-3">
                            <a href="{{ route('admin.tasks.index', [
                                'staff_id' => $staff->id,
                                'status' => 'pending'
                            ]) }}" class="text-decoration-none text-dark">
                        
                                <div class="card staff-stat-card">
                                    <div class="card-body d-flex align-items-center gap-3">
                                        <div class="staff-stat-icon stat-warning">
                                            <i class="fa fa-hourglass-half"></i>
                                        </div>
                        
                                        <div>
                                            <small class="text-muted">Pending Tasks</small>
                                            <h4 class="mb-0 fw-bold">{{ $pendingTaskCount }}</h4>
                                        </div>
                                    </div>
                                </div>
                        
                            </a>
                        </div>
                        
                        {{-- Completed Tasks --}}
                        <div class="col-md-6 col-xl-3">
                            <a href="{{ route('admin.tasks.index', [
                                'staff_id' => $staff->id,
                                'status' => 'completed'
                            ]) }}" class="text-decoration-none text-dark">
                        
                                <div class="card staff-stat-card">
                                    <div class="card-body d-flex align-items-center gap-3">
                                        <div class="staff-stat-icon stat-info">
                                            <i class="fa fa-check-circle"></i>
                                        </div>
                        
                                        <div>
                                            <small class="text-muted">Completed Tasks</small>
                                            <h4 class="mb-0 fw-bold">{{ $completedTaskCount }}</h4>
                                        </div>
                                    </div>
                                </div>
                        
                            </a>
                        </div>

                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="mb-1 fw-bold">Assigned Projects</h5>
                            <small class="text-muted">Projects currently assigned to this staff member.</small>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Project Name</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Expected Completion</th>
                                    <th>Created</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($assignedProjects as $key => $project)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>

                                      <td class="fw-semibold">
                                        <a href="{{ route('admin.projects.show', $project->id) }}"
                                        class="text-dark"
                                        style="text-decoration:underline;">
                                            {{ $project->project_name }}
                                            <i class="fa fa-arrow-up-right-from-square ms-1" style="font-size:11px;"></i>
                                        </a>
                                    </td>

                                        <td>
                                        @if($project->project_type === 'EC')
                                            <span class="badge badge-info project-type-badge">EC</span>
                                        @elseif($project->project_type === 'CTE')
                                            <span class="badge badge-primary project-type-badge">CTE</span>
                                        @elseif($project->project_type === 'CTO')
                                            <span class="badge badge-warning text-white project-type-badge">CTO</span>
                                        @else
                                            <span class="badge badge-secondary project-type-badge">
                                                {{ $project->project_type ?? '-' }}
                                            </span>
                                        @endif
                                    </td>

                                        <td>
                                            @if($project->status === 'completed')
                                                <span class="badge badge-success">Completed</span>
                                            @elseif($project->status === 'overdue')
                                                <span class="badge badge-danger">Overdue</span>
                                            @elseif($project->status === 'in_progress')
                                                <span class="badge badge-primary">In Progress</span>
                                            @elseif($project->status === 'pending')
                                                <span class="badge badge-warning">Pending</span>
                                            @else
                                                <span class="badge badge-secondary">
                                                    {{ ucwords(str_replace('_', ' ', $project->status)) }}
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            {{ $project->expected_completion_date
                                                ? \Carbon\Carbon::parse($project->expected_completion_date)->format('d M Y')
                                                : '-' }}
                                        </td>

                                        <td>
                                            {{ $project->created_at
                                                ? $project->created_at->format('d M Y')
                                                : '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            <i class="fa fa-folder-open me-1"></i>
                                            No assigned projects found.
                                        </td>
                                    </tr>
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

@else

<div class="content-wrapper">
    <div class="alert alert-danger">
        <h5 class="mb-1">
            <i class="fa fa-ban"></i> Access Denied
        </h5>
        You do not have permission to view staff details.
    </div>
</div>

@endif

