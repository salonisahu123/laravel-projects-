@extends('admin.layouts.app')

@section('title', 'View Task')

@php
    use App\Helpers\PermissionHelper;
@endphp

@if(
    PermissionHelper::hasPermission('Task Management', 'view_all') ||
    PermissionHelper::hasPermission('Task Management', 'view_own')
)

@push('css')
<style>
    .task-detail-card {
        border-radius: 16px;
        overflow: hidden;
    }

    .task-header-banner {
        background: linear-gradient(135deg, #53a92c, #2e7d18);
        min-height: 150px;
        color: #fff;
    }

    .task-summary-box {
        border: 1px solid #edf0f3;
        border-radius: 12px;
        height: 100%;
        transition: .2s ease;
    }

    .task-summary-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 18px rgba(0, 0, 0, .08);
    }

    .task-summary-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .task-icon-danger {
        background: #ffe8ea;
        color: #dc3545;
    }

    .task-icon-warning {
        background: #fff4dc;
        color: #f0a400;
    }

    .task-icon-info {
        background: #e6f6fb;
        color: #17a2b8;
    }

    .detail-card {
        border: 1px solid #edf0f3;
        border-radius: 12px;
    }

    .detail-item {
        border-bottom: 1px solid #edf0f3;
        padding: 14px 0;
    }

    .detail-item:last-child {
        border-bottom: 0;
    }

    .detail-label {
        color: #6c757d;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .detail-value {
        color: #26323f;
        font-weight: 600;
        word-break: break-word;
    }

    .task-description-box {
        min-height: 125px;
        background: #f8fafc;
        border: 1px solid #e8edf2;
        border-radius: 10px;
        padding: 16px;
        color: #475569;
        white-space: pre-line;
    }

    .task-tabs {
        border-bottom: 1px solid #e9edf2;
        gap: 8px;
    }

    .task-tabs .nav-link {
        border: 0;
        color: #6c757d;
        font-weight: 600;
        padding: 11px 16px;
        border-radius: 8px 8px 0 0;
    }

    .task-tabs .nav-link:hover {
        color: #53a92c;
    }

    .task-tabs .nav-link.active {
        color: #53a92c;
        background: #f2faee;
        border-bottom: 3px solid #53a92c;
    }
</style>
@endpush

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'View Task',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['name' => 'Tasks', 'url' => route('admin.tasks.index')],
        ['name' => 'View Task']
    ]
])

<div class="content-wrapper">

    <div class="card border-0 shadow-sm task-detail-card">

        {{-- Header --}}
        <div class="task-header-banner p-4 p-md-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3">

                <div>
                    <div class="small text-white-50 mb-2">
                        <i class="fa fa-list-check me-1"></i> TASK DETAILS
                    </div>

                    <h3 class="mb-2 text-white">
                        {{ $task->title }}
                    </h3>

                    <div class="text-white-50">
                        Created on {{ $task->created_at ? $task->created_at->format('d M Y, h:i A') : '-' }}
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('admin.tasks.index') }}" class="btn btn-light btn-sm">
                        <i class="fa fa-arrow-left me-1"></i> Back
                    </a>

                    @if(PermissionHelper::hasPermission('Task Management', 'edit'))
                        <a href="{{ route('admin.tasks.edit', $task->id) }}"
                           class="btn btn-dark btn-sm">
                            <i class="fa fa-edit me-1"></i> Edit Task
                        </a>
                    @endif
                </div>

            </div>
        </div>

        <div class="card-body p-4 p-md-5">

            {{-- Summary --}}
            <div class="row g-3 mb-5">

                <div class="col-md-4">
                    <div class="card task-summary-box">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="task-summary-icon task-icon-danger">
                                <i class="fa fa-flag"></i>
                            </div>

                            <div>
                                <small class="text-muted">Priority</small>
                                <div class="mt-1">
                                    @if($task->priority == 'urgent')
                                        <span class="badge badge-danger">Urgent</span>
                                    @elseif($task->priority == 'high')
                                        <span class="badge badge-warning">High</span>
                                    @elseif($task->priority == 'medium')
                                        <span class="badge badge-info">Medium</span>
                                    @else
                                        <span class="badge badge-secondary">Low</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card task-summary-box">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="task-summary-icon task-icon-warning">
                                <i class="fa fa-hourglass-half"></i>
                            </div>

                            <div>
                                <small class="text-muted">Current Status</small>
                                <div class="mt-1">
                                    @if($task->status == 'pending')
                                        <span class="badge badge-warning">Pending</span>
                                    @elseif($task->status == 'in_progress')
                                        <span class="badge badge-info">In Progress</span>
                                    @elseif($task->status == 'completed')
                                        <span class="badge badge-success">Completed</span>
                                    @else
                                        <span class="badge badge-danger">Cancelled</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card task-summary-box">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="task-summary-icon task-icon-info">
                                <i class="fa fa-calendar"></i>
                            </div>

                            <div>
                                <small class="text-muted">Due Date</small>
                                <h5 class="mb-0 mt-1">
                                    {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('d M Y') : '-' }}
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            @if(PermissionHelper::hasPermission('Task Management', 'change_status'))

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">

            @if($task->status == 'pending')
                <div>
                    <h6 class="mb-1 text-dark">
                        <i class="fa fa-clock text-warning me-1"></i>
                        Task Not Started
                    </h6>
                    <small class="text-muted">
                        Start this task when you begin working on it.
                    </small>
                </div>

                <form action="{{ route('admin.tasks.changeStatus', $task->id) }}"
                      method="POST">
                    @csrf
                    <button type="submit" class="btn btn-info">
                        <i class="fa fa-play me-1"></i> Start Task
                    </button>
                </form>

            @elseif($task->status == 'in_progress')
                <div>
                    <h6 class="mb-1 text-dark">
                        <i class="fa fa-spinner text-primary me-1"></i>
                        Task In Progress
                    </h6>
                    <small class="text-muted">
                        Mark this task completed only after all work is finished.
                    </small>
                </div>

                <form action="{{ route('admin.tasks.changeStatus', $task->id) }}"
                      method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-check me-1"></i> Mark Task as Completed
                    </button>
                </form>

            @elseif($task->status == 'completed')
                <div>
                    <h6 class="mb-1 text-success">
                        <i class="fa fa-check-circle me-1"></i>
                        Task Completed
                    </h6>
                    <small class="text-muted">
                        This task has been completed successfully.
                    </small>
                </div>

                <span class="badge badge-success px-3 py-2">
                    Completed
                </span>
            @endif

        </div>
    </div>

@endif

            {{-- Tabs --}}
            <ul class="nav nav-tabs task-tabs mb-4" id="taskDetailTabs">

                <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#taskInfo">
                        <i class="fa fa-clipboard me-1"></i> Task Information
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#projectDetails">
                        <i class="fa fa-folder-open me-1"></i> Project Details
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#staffDetails">
                        <i class="fa fa-user-tie me-1"></i> Assigned Staff
                    </a>
                </li>

            </ul>

            <div class="tab-content">

                {{-- Task Information --}}
                <div class="tab-pane fade show active" id="taskInfo">

                    <div class="card detail-card">
                        <div class="card-body p-4">

                            <div class="detail-item pt-0">
                                <div class="detail-label">Task Title</div>
                                <div class="detail-value">{{ $task->title ?? '-' }}</div>
                            </div>

                            <div class="detail-item pb-0">
                                <div class="detail-label">Description</div>
                                <div class="task-description-box">
                                    {{ $task->description ?? 'No description available.' }}
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                {{-- Project Details --}}
               <div class="tab-pane fade" id="projectDetails">

    <div class="card detail-card">
        <div class="card-body p-4">

            @php
                $project = $task->project;

                $staffIds = $project?->assigned_staff_ids ?? [];

                if (is_string($staffIds)) {
                    $staffIds = json_decode($staffIds, true);
                }

                if (!is_array($staffIds)) {
                    $staffIds = [];
                }

                $assignedStaffs = \App\Models\User::whereIn('id', $staffIds)->get();
            @endphp

            <div class="row">

                <div class="col-md-6">

                    <div class="detail-item">
                        <div class="detail-label">Project Name</div>
                        <div class="detail-value">
                            @if($project)
                                <a href="{{ route('admin.projects.show', $project->id) }}"
                                   class="text-success text-decoration-none">
                                    {{ $project->project_name }}
                                </a>
                            @else
                                -
                            @endif
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Project Type</div>
                        <div class="detail-value">
                            @if($project?->project_type === 'EC')
                                <span class="badge badge-info">EC</span>
                            @elseif($project?->project_type === 'CTE')
                                <span class="badge badge-primary">CTE</span>
                            @elseif($project?->project_type === 'CTO')
                                <span class="badge badge-warning text-white">CTO</span>
                            @else
                                <span class="badge badge-secondary">-</span>
                            @endif
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Project Status</div>
                        <div class="detail-value">
                            {{ $project
                                ? ucwords(str_replace('_', ' ', $project->status))
                                : '-' }}
                        </div>
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="detail-item">
                        <div class="detail-label">Current Stage</div>
                        <div class="detail-value">
                            {{ $project?->stageRelation?->stage_name ?? '-' }}
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Assigned Staff</div>
                        <div class="detail-value">
                            @forelse($assignedStaffs as $staff)
                                <a href="{{ route('admin.staff.show', $staff->id) }}"
                                   class="text-success text-decoration-none"
                                   title="{{ $staff->name }}">
                                    {{ $staff->name }}
                                </a>{{ !$loop->last ? ', ' : '' }}
                            @empty
                                -
                            @endforelse
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Expected Completion Date</div>
                        <div class="detail-value">
                            {{ $project?->expected_completion_date
                                ? \Carbon\Carbon::parse($project->expected_completion_date)->format('d M Y')
                                : '-' }}
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>

</div>

                {{-- Assigned Staff --}}
                <div class="tab-pane fade" id="staffDetails">

                    <div class="card detail-card">
                        <div class="card-body p-4">

                            <div class="row">

                                {{-- Assigned To --}}
                                <div class="col-md-6">

                                    <div class="d-flex align-items-center gap-3 pb-3 border-bottom">

                                        @if($task->assignedTo && $task->assignedTo->image)
                                            <img src="{{ asset($task->assignedTo->image) }}"
                                                 alt="{{ $task->assignedTo->name }}"
                                                 style="width:60px;height:60px;border-radius:50%;object-fit:cover;">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center"
                                                 style="width:60px;height:60px;border-radius:50%;background:#e9ecef;color:#6c757d;">
                                                <i class="fa fa-user fa-lg"></i>
                                            </div>
                                        @endif

                                        <div>
                                            <div class="detail-label">Assigned To</div>

                                            <div class="detail-value">
                                                @if($task->assignedTo)
                                                    <a href="{{ route('admin.staff.show', $task->assignedTo->id) }}"
                                                       class="text-success text-decoration-none">
                                                        {{ $task->assignedTo->name }}
                                                    </a>
                                                @else
                                                    -
                                                @endif
                                            </div>

                                            <small class="text-muted">
                                                {{ $task->assignedTo->role->role ?? '-' }}
                                            </small>
                                        </div>

                                    </div>

                                    <div class="detail-item">
                                        <div class="detail-label">Email Address</div>
                                        <div class="detail-value">
                                            {{ $task->assignedTo->email ?? '-' }}
                                        </div>
                                    </div>

                                    <div class="detail-item">
                                        <div class="detail-label">Mobile Number</div>
                                        <div class="detail-value">
                                            {{ $task->assignedTo->mobile ?? '-' }}
                                        </div>
                                    </div>

                                    <div class="detail-item">
                                        <div class="detail-label">Account Status</div>
                                        <div class="detail-value">
                                            @if($task->assignedTo)
                                                <span class="badge {{ $task->assignedTo->is_active ? 'badge-success' : 'badge-danger' }}">
                                                    {{ $task->assignedTo->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            @else
                                                -
                                            @endif
                                        </div>
                                    </div>

                                </div>

                                {{-- Assigned By --}}
                                <div class="col-md-6">

                                    <div class="d-flex align-items-center gap-3 pb-3 border-bottom">

                                        @if($task->assignedBy && $task->assignedBy->image)
                                            <img src="{{ asset($task->assignedBy->image) }}"
                                                 alt="{{ $task->assignedBy->name }}"
                                                 style="width:60px;height:60px;border-radius:50%;object-fit:cover;">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center"
                                                 style="width:60px;height:60px;border-radius:50%;background:#e9ecef;color:#6c757d;">
                                                <i class="fa fa-user-tie fa-lg"></i>
                                            </div>
                                        @endif

                                        <div>
                                            <div class="detail-label">Assigned By</div>

                                            <div class="detail-value">
                                                @if($task->assignedBy)
                                                    @if($task->assignedBy->role_id == 1)
                                                        {{ $task->assignedBy->name }}
                                                    @else
                                                        <a href="{{ route('admin.staff.show', $task->assignedBy->id) }}"
                                                           class="text-success text-decoration-none">
                                                            {{ $task->assignedBy->name }}
                                                        </a>
                                                    @endif
                                                @else
                                                    -
                                                @endif
                                            </div>

                                            <small class="text-muted">
                                                {{ $task->assignedBy->role->role ?? '-' }}
                                            </small>
                                        </div>

                                    </div>

                                    <div class="detail-item">
                                        <div class="detail-label">Email Address</div>
                                        <div class="detail-value">
                                            {{ $task->assignedBy->email ?? '-' }}
                                        </div>
                                    </div>

                                    <div class="detail-item">
                                        <div class="detail-label">Mobile Number</div>
                                        <div class="detail-value">
                                            {{ $task->assignedBy->mobile ?? '-' }}
                                        </div>
                                    </div>

                                    <div class="detail-item">
                                        <div class="detail-label">Account Status</div>
                                        <div class="detail-value">
                                            @if($task->assignedBy)
                                                <span class="badge {{ $task->assignedBy->is_active ? 'badge-success' : 'badge-danger' }}">
                                                    {{ $task->assignedBy->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            @else
                                                -
                                            @endif
                                        </div>
                                    </div>

                                </div>

                            </div>

                        </div>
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
    $('#taskDetailTabs a').on('click', function (e) {
        e.preventDefault();
        $(this).tab('show');
    });
});
</script>
@endpush

@else

@section('content')
<div class="content-wrapper">
    <div class="alert alert-danger">
        <h5><i class="fa fa-ban"></i> Access Denied</h5>
        You do not have permission to view tasks.
    </div>
</div>
@endsection

@endif