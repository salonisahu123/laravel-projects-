@extends('layouts.app')

@section('title', 'Project Details')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/project.css') }}">
<style>


.profile-wrapper {
    background: linear-gradient(135deg, #4e73df, #224abe);
    border-radius: 15px;
    padding: 25px;
    color: #fff;
}
.bg-purple { background-color: #6f42c1 !important; }


</style>
@endsection

@section('content')

@component('components.breadcrumb')
    @slot('li_1') Projects @endslot       
    @slot('title') Project Data @endslot
@endcomponent



@php
$permission = DB::table('permissions')->where('role_id',Auth::user()->role_id)->first();


@endphp

<div class="pt-4 mb-4 profile-wrapper">
    <div class="row g-4 align-items-center">
        <div class="col">
            <div class="p-2">
                <h3 class="text-white mb-1">{{ $project->project_name }}</h3>
                <p class="text-white-50">{{ ucfirst($project->project_type) }}</p>
                <div class="hstack gap-2 text-white-50">
                    <div><i class="ri-calendar-line me-1"></i> Start: {{ \Carbon\Carbon::parse($project->start_date)->format('d M Y') }}</div>
                    <div><i class="ri-timer-line me-1"></i> Deadline: {{ \Carbon\Carbon::parse($project->deadline)->format('d M Y') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <!-- Left: Tabs -->
            <ul class="nav nav-tabs" id="projectTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-dark {{ !request()->has('task_page') ? 'active' : '' }}"
    id="overview-tab"
    data-bs-toggle="tab"
    data-bs-target="#overview"
    type="button"
    role="tab">
    Overview
</button>
                </li>
                <li class="nav-item" role="presentation">
     <button class="nav-link text-dark {{ request()->has('task_page') ? 'active' : '' }}"
    id="tasks-tab"
    data-bs-toggle="tab"
    data-bs-target="#tasks"
    type="button"
    role="tab">
    Tasks
</button>
                </li>
            </ul>

            <!-- Right: Buttons -->
            <div class="d-flex gap-2">
                <a href="{{ route('projects.workspace', $project->id) }}" class="btn btn-primary fw-semibold">
                    <i class="ri-layout-grid-line me-1"></i> More Information ({{ $project->category_label }})
                </a>
                <a href="{{ route('projects.index') }}" class="btn btn-secondary">
                    <i class="ri-arrow-go-back-line"></i> Back
                </a>
                @if(Auth::user()->is_admin == 'ADM' || ($permission && $permission->project_edit == 2))
                <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-success">
                    <i class="ri-edit-box-line"></i> Edit Project
                </a>
                @endif
            </div>
        </div>

        <div class="tab-content" id="projectTabContent">
            <!-- Overview Tab -->
            <div class="tab-pane fade {{ !request()->has('task_page') ? 'show active' : '' }}"
    id="overview"
    role="tabpanel">

                <div class="row">
                    <!-- Left Column -->
                    <div class="col-xl-4">

                        <!-- PROJECT INFO -->
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Project Info</h5>

                                <table class="table table-borderless mb-0">
                                    <tr>
                                        <th>Name</th>
                                        <td>{{ $project->project_name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Type</th>
                                        <td>{{ ucfirst($project->project_type) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Category</th>
                                        <td><span class="badge {{ $project->category_badge_class }}">{{ $project->category_label }}</span></td>
                                    </tr>
                                    @if(isset($performance))
                                    <tr>
                                        <th>Auto Performance</th>
                                        <td>
                                            <span class="badge bg-{{ $performance['badge_color'] }}">{{ $performance['overall_score'] }}% ({{ $performance['grade'] }})</span>
                                            @if($performance['is_project_overdue'])
                                                <div class="text-danger small mt-1"><i class="ri-alarm-warning-line"></i> Overdue by {{ $performance['project_overdue_days'] }} days</div>
                                            @endif
                                        </td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <th>Client</th>
                                        <td>{{ $project->client->name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Assigned By</th>
                                        <td>{{ $project->auth->name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Label</th>
                                        <td>
                                            @if($project->label)
                                            <span class="badge" style="background-color: {{ $project->label->color }}; color:#fff;">
                                                {{ $project->label->label_name }}
                                            </span>
                                            @else
                                            -
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <!-- STATUS -->
                        @if(Auth::user()->is_admin == 'ADM' || $permission->project_status_change == 2)
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Status</h5>

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-{{ $project->project_status == 'completed' ? 'success' : ($project->project_status == 'pending' ? 'secondary' : 'warning') }}">
                                        {{ ucfirst(str_replace('_', ' ', $project->project_status)) }}
                                    </span>

                                    <div class="dropdown">
                                        <a class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Change</a>
                                        <ul class="dropdown-menu">
                                            @foreach(['pending', 'in_progress', 'completed', 'on_hold', 'cancelled'] as $status)
                                            <li>
                                                <a href="#" class="dropdown-item change-status"
                                                    data-project-id="{{ $project->id }}"
                                                    data-status="{{ $status }}">
                                                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                                                </a>
                                            </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>

                            </div>
                        </div>
                        @endif

                        <!-- DATES -->
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Dates</h5>
                                <span class="badge bg-success mb-2">
                                    <i class="ri-calendar-line me-1"></i> {{ \Carbon\Carbon::parse($project->start_date)->format('d M Y') }}
                                </span><br>
                                <span class="badge bg-danger">
                                    <i class="ri-timer-line me-1"></i> {{ \Carbon\Carbon::parse($project->deadline)->format('d M Y') }}
                                </span>
                            </div>
                        </div>

                        <!-- MEMBERS (NOW BELOW PROJECT INFO) -->
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title mb-3">👥 Members</h5>

                                @forelse($project->members as $member)
                                <div class="d-flex align-items-center py-2 border-bottom">

                                    <img src="{{ $member->image ? asset('uploads/employees/' . $member->image) : asset('build/images/users/avatar-1.jpg') }}"
                                        class="rounded-circle me-3" width="35" height="35">

                                    <div>
                                        <div class="fw-semibold">{{ $member->name }}</div>
                                        <small class="text-muted">{{ $member->role->name ?? 'Employee' }}</small>
                                    </div>

                                </div>
                                @empty
                                <p class="text-muted">No members assigned.</p>
                                @endforelse

                            </div>
                        </div>

                    </div>

                    <!-- Right Column -->
                    <div class="col-xl-8">
                        <!-- Description -->
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Description</h5>
                                <p>{!! $project->description ?? 'No description available.' !!}</p>
                            </div>
                        </div>

                        <!-- GRAPH -->
                        <div class="card mt-3">
                            <div class="card-body">
                                <h5>Task Status Overview by Members</h5>
                                <canvas id="combinedChart"></canvas>
                            </div>
                        </div>
                        
                        @section('script')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const ctx = document.getElementById('combinedChart');

    if (!ctx) return;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($memberNames),
            datasets: @json($datasets)
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // DESCRIPTION MODAL FIX
    document.querySelectorAll('.view-description').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('descriptionContent').innerHTML =
                this.getAttribute('data-description');
        });
    });

});
</script>

<script src="{{ asset('assets/js/project.js') }}"></script>
@endsection

                        <!-- ================= PROGRESS ================= -->
                        <!-- ================= PROGRESS ================= -->
                        <div class="card mt-3">
                            <div class="card-body">

                                <div class="d-flex justify-content-between mb-2">
                                    <h6 class="mb-0">Project Progress</h6>
                                    <small>{{ $completedTasks }} / {{ $totalTasks }}</small>
                                </div>

                                <div class="progress" style="height: 18px;">

                                    <!-- Completed -->
                                    <div class="progress-bar bg-success"
                                        style="width: {{ $completedPercent }}%">
                                        {{ $completedPercent }}%
                                    </div>

                                    <!-- Pending / In Progress -->
                                    <div class="progress-bar bg-warning text-dark"
                                        style="width: {{ $pendingPercent }}%">
                                        {{ $pendingPercent }}%
                                    </div>

                                </div>

                                <!-- 🔥 DOT LEGEND WITH PERCENTAGE -->
                                <div class="d-flex gap-4 mt-3 flex-wrap">

                                    <!-- Completed -->
                                    <div class="d-flex align-items-center">
                                        <span class="dot bg-success"></span>
                                        <small class="ms-2">
                                            Completed ({{ $completedPercent }}%)
                                        </small>
                                    </div>

                                    <!-- Pending / In Progress -->
                                    <div class="d-flex align-items-center">
                                        <span class="dot bg-warning"></span>
                                        <small class="ms-2">
                                            Pending / In Progress ({{ $pendingPercent }}%)
                                        </small>
                                    </div>

                                </div>

                            </div>
                        </div>

                        <style>
                            .dot {
                                width: 10px;
                                height: 10px;
                                border-radius: 50%;
                                display: inline-block;
                            }
                        </style>

                         
                        <!-- ================= STATS ================= -->
                        <div class="row mt-3 g-3">

                            <!-- Missed Deadline -->
                            <div class="col-md-2 d-flex">
                                <div class="card flex-fill text-center p-3 shadow-sm border-0 rounded-4">

                                    <div class="icon-box bg-danger-subtle text-danger mx-auto mb-2">
                                        <i class="ri-close-circle-line"></i>
                                    </div>

                                    <small class="fw-semibold d-block">Missed</small>
                                    <small class="text-muted">Deadline</small>

                                    <h5 class="text-danger mt-1 mb-0">{{ $overdueCount }}</h5>
                                </div>
                            </div>

                            <!-- On Time -->
                            <div class="col-md-2 d-flex">
                                <div class="card flex-fill text-center p-3 shadow-sm border-0 rounded-4">

                                    <div class="icon-box bg-success-subtle text-success mx-auto mb-2">
                                        <i class="ri-checkbox-circle-line"></i>
                                    </div>

                                    <small class="fw-semibold d-block">On Time</small>
                                    <small class="text-muted">Completed</small>

                                    <h5 class="text-success mt-1 mb-0">{{ $onTime }}</h5>
                                </div>
                            </div>

                            <!-- Completed Late -->
                            <div class="col-md-2 d-flex">
                                <div class="card flex-fill text-center p-3 shadow-sm border-0 rounded-4">

                                    <div class="icon-box bg-warning-subtle text-warning mx-auto mb-2">
                                        <i class="ri-time-line"></i>
                                    </div>

                                    <small class="fw-semibold d-block">Completed</small>
                                    <small class="text-muted">Late</small>

                                    <h5 class="text-warning mt-1 mb-0">{{ $lateCompleted }}</h5>
                                </div>
                            </div>

                            <!-- Pending (Past Deadline) -->
                            <div class="col-md-2 d-flex">
                                <div class="card flex-fill text-center p-3 shadow-sm border-0 rounded-4">

                                    <div class="icon-box bg-danger-subtle text-danger mx-auto mb-2">
                                        <i class="ri-forbid-line"></i>
                                    </div>

                                    <small class="fw-semibold d-block">Pending</small>
                                    <small class="text-muted">(Past Deadline)</small>

                                    <h5 class="text-danger mt-1 mb-0">{{ $pendingLate }}</h5>
                                </div>
                            </div>

                            <!-- Created After Deadline -->
                            <div class="col-md-2 d-flex">
                                <div class="card flex-fill text-center p-3 shadow-sm border-0 rounded-4">

                                    <div class="icon-box bg-secondary-subtle text-secondary mx-auto mb-2">
                                        <i class="ri-add-circle-line"></i>
                                    </div>

                                    <small class="fw-semibold d-block">Created</small>
                                    <small class="text-muted">After Deadline</small>

                                    <h5 class="text-secondary mt-1 mb-0">{{ $postDeadlineTasks }}</h5>
                                </div>
                            </div>

                        </div>

                        <div class="card mt-4 shadow-sm border-0">
                            <div class="card-body">

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">Task Breakdown</h5>
                                    <small class="text-muted">Employee-wise status distribution</small>
                                </div>

                                <div class="table-responsive">
                                    <table class="table align-middle text-center table-hover">

                                        <thead class="table-light">
                                            <tr>
                                                <th class="text-start">👤 Employee</th>

                                               @foreach(['Pending','To do','In Progress','Review','Hold','Complete','Closed'] as $status)
    <th>
        <span class="badge bg-{{ strtolower($project->project_status ?? 'pending') == strtolower($status) ? 'primary' : 'light text-dark border' }}">
            {{ $status }}
        </span>
    </th>
@endforeach
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach($memberNames as $index => $member)
                                            <tr>

                                                <!-- Employee Name -->
                                                <td class="text-start fw-semibold">
                                                    <i class="ri-user-3-line text-primary me-1"></i>
                                                    {{ $member }}
                                                </td>

                                                <!-- Status Counts -->
                                                @foreach($datasets as $data)
                                                @php $count = $data['data'][$index]; @endphp

                                                <td>
                                                    @if($count > 0)
                                                    <span class="badge bg-primary-subtle text-primary px-2 py-1">
                                                        {{ $count }}
                                                    </span>
                                                    @else
                                                    <span class="text-muted">—</span>
                                                    @endif
                                                </td>
                                                @endforeach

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

            <!-- Tasks Tab -->
            <div class="tab-pane fade {{ request()->has('task_page') ? 'show active' : '' }}"
    id="tasks"
    role="tabpanel">
                <div class="card">
                    <div class="card-body">
                        <h5>
                            
                            Project Tasks
                            <span class="badge bg-danger ms-2">
                                Deadline: {{ \Carbon\Carbon::parse($project->deadline)->format('d M Y') }}
                            </span>
                        </h5>

                        @if($tasks->count())
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">

                                <!-- ================= HEADER ================= -->
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Assigned To</th>
                                        <th>Status</th>
                                        <th>Progress</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Completed</th>
                                        <th>Time Spent</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>

                                <!-- ================= BODY ================= -->
                                <tbody>
                                    @foreach($tasks as $index => $task)
                                    <tr>

                                        <!-- Serial -->
                                        <td>
                                            {{ ($tasks->currentPage() - 1) * $tasks->perPage() + $loop->iteration }}
                                        </td>

                                        <!-- Title -->
                                        <td>{{ $task->title }}</td>

                                        <!-- Assigned -->
                                        <td>{{ $task->assignee->name ?? 'N/A' }}</td>

                                        <!-- STATUS -->
                                        @php
                                        $statusColor = match($task->status) {
                                        'Pending', 'To do' => 'secondary',
                                        'In Progress' => 'primary',
                                        'Review' => 'info',
                                        'Hold' => 'dark',
                                        'Complete' => 'success',
                                        'Closed' => 'danger',
                                        default => 'light'
                                        };
                                        @endphp

                                        <td>
                                            <span class="badge bg-{{ $statusColor }}">
                                                {{ $task->status }}
                                            </span>
                                        </td>

                                        
                                        <!-- PROGRESS -->
                                                                                @php
                                    $projectDeadline = \Carbon\Carbon::parse($project->deadline ?? now());
                                    
                                    $statusLabel = '-';
                                    $progressColor = 'secondary';
                                    
                                    /* 1. Created after deadline */
                                    if ($task->created_at && \Carbon\Carbon::parse($task->created_at)->toDateString() > $projectDeadline->toDateString()) {
                                    
                                        $statusLabel = 'After Deadline';
                                        $progressColor = 'dark';
                                    
                                    /* 2. Completed / Closed task */
                                    } elseif (in_array($task->status, ['Complete', 'Closed'])) {
                                    
                                        $completedDate = $task->completed_at
                                            ? \Carbon\Carbon::parse($task->completed_at)
                                            : \Carbon\Carbon::parse($task->to_date ?? now());
                                    
                                        if ($completedDate->toDateString() > $projectDeadline->toDateString()) {
                                            $statusLabel = 'Late Completed';
                                            $progressColor = 'warning';
                                        } else {
                                            $statusLabel = 'On Time';
                                            $progressColor = 'success';
                                        }
                                    
                                    /* 3. Overdue */
                                    } elseif (
                                        !in_array($task->status, ['Complete', 'Closed']) &&
                                        $task->to_date &&
                                        \Carbon\Carbon::parse($task->to_date)->lt(now())
                                    ) {
                                        $statusLabel = 'Overdue';
                                        $progressColor = 'danger';
                                    
                                    /* 4. Pending / default */
                                    } else {
                                        $statusLabel = 'Pending';
                                        $progressColor = 'secondary';
                                    }
                                    @endphp
                                            
                                            <td>
                                                <span class="badge bg-{{ $progressColor }}">
                                                    {{ $statusLabel }}
                                                </span>
                                            </td>

                                        <!-- START DATE -->
                                        <td>
                                            {{ \Carbon\Carbon::parse($task->from_date)->format('d M Y') }}
                                        </td>

                                        <!-- END DATE -->
                                        <td>
                                            {{ \Carbon\Carbon::parse($task->to_date)->format('d M Y') }}
                                        </td>

                                        <!-- COMPLETED DATE -->
                                        <td>
                                            {{ $task->completed_at 
                                            ? \Carbon\Carbon::parse($task->completed_at)->format('d M Y') 
                                            : '-' }}
                                        </td>

                                        <!-- TIME -->
                                        <td>
                                            {{ $task->time_formatted ?? '0h 0m' }}
                                        </td>

                                        <!-- DESCRIPTION -->
                                        <td>
                                            <button class="btn btn-sm btn-info view-description text-white"
                                                data-description="{{ $task->description ?? 'No description available.' }}"
                                                data-bs-toggle="modal" data-bs-target="#descriptionModal">
                                                <i class="ri-eye-line"></i>
                                            </button>
                                        </td>

                                    </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>

                        <!-- PAGINATION -->
                        <div class="d-flex justify-content-end mt-3">
                            {{ $tasks->appends(['task_page' => 1])->links('pagination::bootstrap-5') }}
                        </div>

                        @else
                        <p class="text-muted">No tasks found for this project.</p>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<!-- Description Modal -->
<div class="modal fade" id="descriptionModal" tabindex="-1" aria-labelledby="descriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Task Description</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="descriptionContent" class="mb-0"></p>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script src="{{ asset('assets/js/project.js') }}"></script>
@endsection