@extends('admin.layouts.app')


@push('css')
<link rel="stylesheet" href="{{ asset('admin/assets/css/dashboard.css') }}">
@endpush

@section('content')

@php
use App\Helpers\PermissionHelper;
@endphp

@include('admin.partials.breadcrumb', [
'title' => 'Dashboard',
'breadcrumb' => [
['name' => 'Dashboard']
]
])

<div class="content-wrapper">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">
                Welcome back, {{ $authUser->name ?? 'Admin' }}
            </h4>
        </div>
    </div>

    <!--////////////////////////// Filter /////////////////////////////////-->
    <div class="row mt-4 mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm" style="border-radius:14px;">
                <div class="card-body">

                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
                        <div>
                            <h5 class="fw-bold mb-1">Dashboard Filters</h5>
                            <small class="text-muted">Filter dashboard charts and summary</small>
                        </div>

                        <form method="GET" action="{{ route('admin.dashboard') }}" class="d-flex flex-wrap gap-2 w-100 w-sm-auto justify-content-start justify-content-sm-end">

                            <select name="project_type" class="form-control form-control-sm" style="min-width:120px;flex:1 1 120px;max-width:160px;">
                                <option value="">All Types</option>
                                <option value="CTE" {{ request('project_type') == 'CTE' ? 'selected' : '' }}>CTE</option>
                                <option value="CTO" {{ request('project_type') == 'CTO' ? 'selected' : '' }}>CTO</option>
                                <option value="EC" {{ request('project_type') == 'EC' ? 'selected' : '' }}>EC</option>
                            </select>

                            <select name="stage_id" class="form-control form-control-sm" style="min-width:130px;flex:1 1 130px;max-width:160px;">
                                <option value="">All Stages</option>
                                @for($i = 1; $i <= 9; $i++)
                                    <option value="{{ $i }}" {{ request('stage_id') == $i ? 'selected' : '' }}>
                                    Stage {{ $i }}
                                    </option>
                                    @endfor
                            </select>

                            <input type="date"
                                name="filter_date"
                                value="{{ request('filter_date') }}"
                                class="form-control form-control-sm"
                                style="min-width:150px;flex:1 1 150px;max-width:170px;">

                            <select name="filter_by"
                                class="form-control form-control-sm"
                                style="min-width:110px;flex:1 1 110px;max-width:130px;">
                                <option value="day" {{ request('filter_by', 'day') === 'day' ? 'selected' : '' }}>
                                    Day
                                </option>

                                <option value="month" {{ request('filter_by') === 'month' ? 'selected' : '' }}>
                                    Month
                                </option>

                                <option value="year" {{ request('filter_by') === 'year' ? 'selected' : '' }}>
                                    Year
                                </option>
                            </select>


                            <button type="submit" class="btn btn-success btn-sm filter-btn btn-icon-text">
                                <i class="fa fa-filter btn-icon-prepend"></i> Filter
                            </button>

                            <button type="button"
                                onclick="window.location='{{ route('admin.dashboard') }}'"
                                class="btn btn-dark btn-sm filter-btn">
                                Reset
                            </button>

                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!--/////////////////////// Cards //////////////////////////////-->

    <div class="row g-3 dashboard-card-row row-cols-2 row-cols-md-3 row-cols-xl-4">

        {{-- Total Projects --}}

        @if(
        PermissionHelper::hasPermission('Projects', 'view_all') ||
        PermissionHelper::hasPermission('Projects', 'view_own')
        )
        <div class="col">
            <a href="{{ route('admin.projects.index') }}"
                class="text-decoration-none text-dark">

                <div class="card border-0 shadow-sm dashboard-stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6>Total Projects</h6>
                                <h3>{{ $dashboard['totalProjects'] ?? 0 }}</h3>
                            </div>

                            <div class="dashboard-card-icon bg-soft-primary">
                                <i class="fa fa-folder"></i>
                            </div>
                        </div>

                        @if(
                        PermissionHelper::hasPermission('Projects', 'view_all') ||
                        PermissionHelper::hasPermission('Projects', 'view_own')
                        )
                        <div class="dashboard-card-action">
                            <a href="{{ route('admin.projects.index') }}">
                                View All Projects
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </a>
        </div>
        @endif

        {{-- Total Active Projects --}}
        @if(
        PermissionHelper::hasPermission('Projects', 'view_all') ||
        PermissionHelper::hasPermission('Projects', 'view_own')
        )

        <div class="col">
            {{-- Total Active Projects --}}

            <a href="{{ route('admin.projects.index', [
            'project_type' => '',
            'stage_id' => '',
            'staff_id' => '',
            'status' => 'in_progress'
        ]) }}" class="text-decoration-none text-dark">
                <div class="card border-0 shadow-sm dashboard-stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6>Total Active Projects</h6>
                                <h3>{{ $dashboard['totalActiveProjects'] ?? 0 }}</h3>
                            </div>

                            <div class="dashboard-card-icon bg-soft-primary">
                                <i class="fa fa-folder-open"></i>
                            </div>
                        </div>

                        @if(PermissionHelper::hasPermission('Projects', 'add'))
                        <div class="dashboard-card-action">
                            <a href="{{ route('admin.projects.create') }}">
                                + Create Project
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </a>
        </div>
        @endif

        {{-- Delayed Cases --}}
        @if(
        PermissionHelper::hasPermission('Projects', 'view_all') ||
        PermissionHelper::hasPermission('Projects', 'view_own')
        )
        <div class="col">
            <a href="{{ route('admin.projects.index', [
        'project_type' => '',
        'stage_id' => '',
        'staff_id' => '',
        'status' => 'overdue'
    ]) }}" class="text-decoration-none text-dark">
                <div class="card border-0 shadow-sm dashboard-stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6>Delayed Projects</h6>
                                <h3 class="text-danger">{{ $dashboard['delayedCases'] ?? 0 }}</h3>
                            </div>

                            <div class="dashboard-card-icon bg-soft-danger">
                                <i class="fa fa-triangle-exclamation"></i>
                            </div>
                        </div>

                        <div class="dashboard-card-action">
                            <a href="{{ route('admin.projects.index', [
                        'project_type' => '',
                        'stage_id' => '',
                        'staff_id' => '',
                        'status' => 'overdue'
                    ]) }}">
                                View Delayed
                            </a>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @endif

        {{-- Total Staffs --}}
        @if(
        PermissionHelper::hasPermission('Staff Management', 'view_all') ||
        PermissionHelper::hasPermission('Staff Management', 'view_own')
        )
        <div class="col">
            <a href="{{ route('admin.staff.index') }}" class="text-decoration-none text-dark">
                <div class="card border-0 shadow-sm dashboard-stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6>Total Staff</h6>
                                <h3>{{ $dashboard['userCount'] ?? 0 }}</h3>
                            </div>

                            <div class="dashboard-card-icon bg-soft-success">
                                <i class="fa fa-users"></i>
                            </div>
                        </div>

                        @if(PermissionHelper::hasPermission('Staff Management', 'add'))
                        <div class="dashboard-card-action">
                            <a href="{{ route('admin.staff.create') }}">
                                + Create Staff
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </a>
        </div>
        @endif

        {{-- Clients --}}
        @if(
        PermissionHelper::hasPermission('Client Management', 'view_all') ||
        PermissionHelper::hasPermission('Client Management', 'view_own')
        )
        <div class="col">
            <a href="{{ route('admin.clients.index') }}" class="text-decoration-none text-dark">
                <div class="card border-0 shadow-sm dashboard-stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6>Total Clients</h6>
                                <h3>{{ $dashboard['clientCount'] ?? 0 }}</h3>
                            </div>

                            <div class="dashboard-card-icon bg-soft-danger">
                                <i class="fa fa-user-tie"></i>
                            </div>
                        </div>

                        @if(PermissionHelper::hasPermission('Client Management', 'add'))
                        <div class="dashboard-card-action">
                            <a href="{{ route('admin.clients.create') }}">
                                + Create Client
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </a>
        </div>
        @endif

        {{-- Pending Verification --}}
        <div class="col">
            <a href="{{ route('admin.documents.index', ['status' => 'uploaded']) }}" class="text-decoration-none text-dark">
                <div class="card border-0 shadow-sm dashboard-stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6>Pending Doc Verification</h6>
                                <h3>{{ $dashboard['pendingDocuments'] ?? 0 }}</h3>
                            </div>

                            <div class="dashboard-card-icon bg-soft-warning">
                                <i class="fa fa-file-circle-check"></i>
                            </div>
                        </div>

                        @if(PermissionHelper::hasPermission('Document Management', 'verify_documents'))
                        <div class="dashboard-card-action">
                            <a href="{{ route('admin.documents.index', ['status' => 'uploaded']) }}">
                                Verify Documents
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </a>
        </div>

        {{-- Total Tasks --}}
        @if(
        PermissionHelper::hasPermission('Task Management', 'view_all') ||
        PermissionHelper::hasPermission('Task Management', 'view_own')
        )
        <div class="col">
            <a href="{{ route('admin.tasks.index') }}"
                class="text-decoration-none text-dark">

                <div class="card border-0 shadow-sm dashboard-stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6>Total Tasks</h6>
                                <h3>{{ $dashboard['totalTasks'] ?? 0 }}</h3>
                            </div>

                            <div class="dashboard-card-icon bg-soft-info">
                                <i class="fa fa-list-check"></i>
                            </div>
                        </div>

                        @if(
                        PermissionHelper::hasPermission('Task Management', 'view_all') ||
                        PermissionHelper::hasPermission('Task Management', 'view_own')
                        )
                        <div class="dashboard-card-action">
                            <a href="{{ route('admin.tasks.index') }}">
                                View All Tasks
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </a>
        </div>
        @endif

        {{-- Pending Tasks --}}
        @if(
        PermissionHelper::hasPermission('Task Management', 'view_all') ||
        PermissionHelper::hasPermission('Task Management', 'view_own')
        )
        <div class="col">
            <a href="{{ route('admin.tasks.index', ['status' => 'pending']) }}" class="text-decoration-none text-dark">
                <div class="card border-0 shadow-sm dashboard-stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6>Pending Tasks</h6>
                                <h3 class="text-warning">{{ $dashboard['pendingTasks'] ?? 0 }}</h3>
                            </div>

                            <div class="dashboard-card-icon bg-soft-info">
                                <i class="fa fa-list-check"></i>
                            </div>
                        </div>

                        @if(PermissionHelper::hasPermission('Task Management', 'add'))
                        <div class="dashboard-card-action">
                            <a href="{{ route('admin.tasks.create') }}">
                                + Create Task
                            </a>
                        </div>
                        @else
                        <div class="dashboard-card-action">
                            <a href="{{ route('admin.tasks.index', ['status' => 'pending']) }}">
                                Open Tasks
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </a>
        </div>
        @endif

        {{-- Completed Tasks --}}
        @if(
        PermissionHelper::hasPermission('Task Management', 'view_all') ||
        PermissionHelper::hasPermission('Task Management', 'view_own')
        )
        <div class="col">
            <a href="{{ route('admin.tasks.index', ['status' => 'completed']) }}" class="text-decoration-none text-dark">
                <div class="card border-0 shadow-sm dashboard-stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6>Completed Tasks</h6>
                                <h3 class="text-success">{{ $dashboard['completedTasks'] ?? 0 }}</h3>
                            </div>

                            <div class="dashboard-card-icon bg-soft-success">
                                <i class="fa fa-circle-check"></i>
                            </div>
                        </div>

                        <div class="dashboard-card-action">
                            <a href="{{ route('admin.tasks.index', ['status' => 'completed']) }}">
                                View Completed
                            </a>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @endif

    </div>

    <!--////////////////////Project stage Chart ///////////////////////////-->


    @php
    $stageNames = [
    1 => 'Client Onboarded',
    2 => 'Document Collection',
    3 => 'Verification',
    4 => 'Application Drafting',
    5 => 'Submitted to Portal',
    6 => 'Under Review',
    7 => 'Query Raised',
    8 => 'Compliance Submitted',
    9 => 'Approved / Rejected',
    ];

    $stageLabels = [];
    $stageValues = [];

    foreach(($dashboard['projectsByStage'] ?? []) as $stageId => $total) {
    $stageLabels[] = $stageNames[$stageId] ?? 'Stage ' . $stageId;
    $stageValues[] = $total;
    }
    @endphp

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <h5 class="mb-3">Projects by Stage</h5>

                    @if(count($stageValues))
                    <div style="height:350px;">
                        <canvas id="projectsByStageChart"></canvas>
                    </div>
                    @else
                    <div class="text-center py-5 text-muted">
                        No stage data found
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>


    <!--/////////////////////////// Project type chart /////////////////////////////////////////-->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <h5 class="mb-3">Projects By Type</h5>

                    @if(count($typeValues))
                    <div style="height:350px;">
                        <canvas id="projectsByTypeChart"></canvas>
                    </div>
                    @else
                    <div class="text-center py-5 text-muted">
                        No project type data found
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    @if(PermissionHelper::hasPermission('Audit Logs', 'view_all'))

    <div class="card border-0 shadow-sm mt-4 recent-activity-card">
        <div class="card-body p-0">

            <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1">Recent Activities</h5>
                    <small class="text-muted">
                        Latest actions performed in the system
                    </small>
                </div>

                <a href="{{ route('admin.audit-logs.index') }}"
                    class="btn btn-success btn-sm px-3">
                    View All
                </a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0 recent-activity-table">

                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Action</th>
                            <th>Details</th>
                            <th>Date & Time</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($recentActivities as $activity)

                        @php
                        $newValue = is_array($activity->new_value)
                        ? $activity->new_value
                        : (json_decode($activity->new_value, true) ?? []);

                        $oldValue = is_array($activity->old_value)
                        ? $activity->old_value
                        : (json_decode($activity->old_value, true) ?? []);

                        $details = [];

                        if (!empty($newValue['staff_name'])) {
                        $details[] = [
                        'label' => 'Staff',
                        'value' => $newValue['staff_name']
                        ];
                        }

                        if (!empty($newValue['client_name'])) {
                        $details[] = [
                        'label' => 'Client',
                        'value' => $newValue['client_name']
                        ];
                        }

                        if (!empty($newValue['project_name'])) {
                        $details[] = [
                        'label' => 'Project',
                        'value' => $newValue['project_name']
                        ];
                        }

                        if (
                        !empty($newValue['name']) &&
                        empty($newValue['staff_name']) &&
                        empty($newValue['client_name'])
                        ) {
                        $details[] = [
                        'label' => 'Name',
                        'value' => $newValue['name']
                        ];
                        }

                        if (!empty($newValue['email'])) {
                        $details[] = [
                        'label' => 'Email',
                        'value' => $newValue['email']
                        ];
                        }

                        if (!empty($newValue['mobile'])) {
                        $details[] = [
                        'label' => 'Mobile',
                        'value' => $newValue['mobile']
                        ];
                        }

                        if (!empty($newValue['role'])) {
                        $details[] = [
                        'label' => 'Role',
                        'value' => $newValue['role']
                        ];
                        }

                        if (!empty($newValue['stage_name'])) {
                        $details[] = [
                        'label' => 'Stage',
                        'value' => $newValue['stage_name']
                        ];
                        }
                        @endphp

                        <tr>
                            <td>
                                <div class="activity-user">
                                    <div class="activity-user-icon">
                                        <i class="fa fa-user"></i>
                                    </div>

                                    <div>
                                        <div class="fw-bold">
                                            {{ $activity->user->name ?? '-' }}
                                        </div>

                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="activity-action">
                                    {{ ucfirst(str_replace('_', ' ', $activity->action)) }}
                                </div>
                            </td>

                            <td class="activity-details">

                                @if($activity->action === 'client_status_changed')

                                @php
                                $oldStatus = !empty($oldValue['is_active']) ? 'Active' : 'Inactive';
                                $newStatus = !empty($newValue['is_active']) ? 'Active' : 'Inactive';
                                @endphp

                                <div class="activity-detail-line">
                                    Status changed from
                                    <strong>{{ $oldStatus }}</strong>
                                    to
                                    <strong>{{ $newStatus }}</strong>
                                </div>

                                @elseif(count($details))

                                @foreach($details as $detail)
                                <div class="activity-detail-line">
                                    <strong>{{ $detail['label'] }}:</strong>
                                    {{ $detail['value'] }}
                                </div>
                                @endforeach

                                @else
                                <span class="text-muted small">
                                    No additional details
                                </span>
                                @endif

                            </td>

                            <td>
                                <div class="activity-date">
                                    <i class="fa fa-clock me-1"></i>
                                    {{ $activity->created_at->format('d M Y') }}
                                </div>

                                <small class="text-muted">
                                    {{ $activity->created_at->format('h:i A') }}
                                </small>
                            </td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="4" class="text-center activity-empty">
                                <i class="fa fa-clock me-1"></i>
                                No recent activities found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>
    @endif

    <!--/////////////////////////////// Task list //////////////////////////////////////////////-->
    @if(
    PermissionHelper::hasPermission('Task Management', 'view_all') ||
    PermissionHelper::hasPermission('Task Management', 'view_own')
    )
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm" style="border-radius:14px;">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h5 class="fw-bold mb-1">Recent Tasks</h5>
                            <small class="text-muted">
                                Latest assigned and pending activities
                            </small>
                        </div>

                        <a href="{{ route('admin.tasks.index') }}"
                            class="btn btn-success btn-sm px-3">
                            View All
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">

                            <thead>
                                <tr>
                                    <th>Task</th>
                                    <th>Project</th>
                                    <th>Due Date</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($taskList as $task)

                                <tr>

                                    <td>
                                        <div class="fw-semibold">
                                            {{ $task->title }}
                                        </div>

                                        @if($task->description)
                                        <small class="text-muted">
                                            {{ \Illuminate\Support\Str::limit($task->description, 60) }}
                                        </small>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $task->project->project_name ?? '-' }}
                                    </td>

                                    <td>
                                        @if($task->due_date)
                                        {{ \Carbon\Carbon::parse($task->due_date)->format('d M Y') }}
                                        @else
                                        -
                                        @endif
                                    </td>

                                    <td>

                                        @if($task->priority == 'high')
                                        <span class="badge bg-danger" style="display:inline-block;width:90px;text-align:center;">High</span>

                                        @elseif($task->priority == 'medium')
                                        <span class="badge bg-secondary text-white" style="display:inline-block;width:90px;text-align:center;">Medium</span>

                                        @else
                                        <span class="badge bg-info text-white" style="display:inline-block;width:90px;text-align:center;">Low</span>
                                        @endif

                                    </td>

                                    <td>

                                        @if($task->status == 'completed')
                                        <span class="badge bg-success" style="display:inline-block;width:90px;text-align:center;">Completed</span>

                                        @elseif($task->status == 'pending')
                                        <span class="badge bg-warning" style="display:inline-block;width:90px;text-align:center;">Pending</span>

                                        @elseif($task->status == 'in_progress')
                                        <span class="badge bg-primary" style="display:inline-block;width:90px;text-align:center;">In Progress</span>

                                        @else
                                        <span class="badge bg-dark" style="display:inline-block;width:90px;text-align:center;">
                                            {{ ucfirst($task->status) }}
                                        </span>
                                        @endif

                                    </td>

                                </tr>

                                @empty

                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        No tasks found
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
    @endif


</div>

@endsection

@push('scripts')

<script src="{{ asset('admin/assets/js/dashboard-index.js') }}?v={{ time() }}"></script>

<script>
    window.projectStageLabels = @json($stageLabels ?? []);
    window.projectStageValues = @json($stageValues ?? []);
</script>

<script>
    window.projectTypeLabels = @json($typeLabels ?? []);
    window.projectTypeValues = @json($typeValues ?? []);
</script>

<script>
    window.typeProjects = @json($typeProjects ?? []);
    window.stageProjects = @json($stageProjects ?? []);
</script>

<script src="{{ asset('admin/assets/js/dashboard-index.js') }}"></script>

@endpush