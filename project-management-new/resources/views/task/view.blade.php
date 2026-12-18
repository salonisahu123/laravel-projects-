@extends('layouts.app')

@section('title', 'Task #' . $task->id . ' — ' . $task->title)

@section('css')
<style>
.task-card {
    background: #ffffff;
    border-radius: 14px;
    border: 1px solid #eef2f6;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    transition: box-shadow 0.2s ease;
}
.task-hero-container {
    display: flex;
    align-items: center;
    gap: 20px;
}
.task-hero-avatar {
    width: 68px;
    height: 68px;
    border-radius: 16px;
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    color: #ffffff;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 14px rgba(30, 64, 175, 0.25);
    flex-shrink: 0;
}
.task-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    font-size: 12px;
    font-weight: 500;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    color: #334155;
    text-decoration: none;
    transition: all 0.15s ease;
}
.task-chip:hover {
    background: #eff6ff;
    color: #1e40af;
    border-color: #bfdbfe;
}
.task-info-tile {
    padding: 12px 16px;
    background: #f8fafc;
    border-radius: 10px;
    border: 1px solid #f1f5f9;
}
.task-info-label {
    font-size: 11px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 4px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.task-info-value {
    font-size: 13.5px;
    font-weight: 600;
    color: #1e293b;
    word-break: break-word;
}
.task-description-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 20px;
    color: #1e293b;
    font-size: 14.5px;
    line-height: 1.7;
    min-height: 120px;
}
.task-description-box p:last-child {
    margin-bottom: 0;
}
.task-description-box img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
}
.timer-display-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 24px 20px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.timer-circle-icon {
    width: 76px;
    height: 76px;
    margin: 0 auto 16px;
    border-radius: 50%;
    background: #eff6ff;
    border: 2px solid #bfdbfe;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #1e40af;
    font-size: 32px;
    box-shadow: 0 4px 12px rgba(30, 64, 175, 0.1);
}
.acitivity-timeline-modern {
    position: relative;
    padding-left: 28px;
}
.acitivity-timeline-modern::before {
    content: '';
    position: absolute;
    top: 6px;
    bottom: 6px;
    left: 11px;
    width: 2px;
    background: #e2e8f0;
}
.timeline-entry {
    position: relative;
    margin-bottom: 20px;
}
.timeline-entry:last-child {
    margin-bottom: 0;
}
.timeline-dot {
    position: absolute;
    left: -28px;
    top: 4px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: #ffffff;
    border: 2px solid #3b82f6;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    color: #3b82f6;
    z-index: 2;
}
</style>
@endsection

@section('content')

@php
    use App\Models\User;

    // Status Styling
    $status = $task->status ?? 'Pending';
    $statusMap = [
        'Complete' => [
            'badge' => 'bg-success-subtle text-success border-success-subtle',
            'icon' => 'ri-checkbox-circle-fill',
            'label' => 'Complete'
        ],
        'In Progress' => [
            'badge' => 'bg-primary-subtle text-primary border-primary-subtle',
            'icon' => 'ri-play-circle-fill',
            'label' => 'In Progress'
        ],
        'Hold' => [
            'badge' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
            'icon' => 'ri-pause-circle-fill',
            'label' => 'On Hold'
        ],
        'Review' => [
            'badge' => 'bg-info-subtle text-info border-info-subtle',
            'icon' => 'ri-eye-fill',
            'label' => 'In Review'
        ],
        'Pending' => [
            'badge' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
            'icon' => 'ri-time-line',
            'label' => 'Pending'
        ],
        'Closed' => [
            'badge' => 'bg-danger-subtle text-danger border-danger-subtle',
            'icon' => 'ri-close-circle-fill',
            'label' => 'Closed'
        ],
    ];
    $currentStatus = $statusMap[$status] ?? [
        'badge' => 'bg-secondary-subtle text-secondary border-secondary-subtle',
        'icon' => 'ri-record-circle-line',
        'label' => $status
    ];

    // Label / Priority Styling
    $labelName = $task->label->label_name ?? 'Normal';
    $labelLower = strtolower($labelName);
    if (str_contains($labelLower, 'high') || str_contains($labelLower, 'urgent')) {
        $labelBadge = 'bg-danger-subtle text-danger border-danger-subtle';
        $labelIcon = 'ri-flag-fill';
    } elseif (str_contains($labelLower, 'medium')) {
        $labelBadge = 'bg-warning-subtle text-warning-emphasis border-warning-subtle';
        $labelIcon = 'ri-flag-line';
    } else {
        $labelBadge = 'bg-info-subtle text-info border-info-subtle';
        $labelIcon = 'ri-flag-line';
    }

    // Collaborators list safe decoding
    $rawCollab = $task->collaborator;
    $collaboratorIds = is_array($rawCollab) ? $rawCollab : (is_string($rawCollab) ? (json_decode($rawCollab, true) ?: []) : []);
    $collaborators = !empty($collaboratorIds) ? User::whereIn('id', $collaboratorIds)->get() : collect();

    // Overdue Check
    $isOverdue = false;
    if ($task->to_date && !in_array($task->status, ['Complete', 'Closed'])) {
        $isOverdue = \Carbon\Carbon::parse($task->to_date)->endOfDay()->isPast();
    }
@endphp

<div class="container-fluid px-2 px-md-3">

    {{-- Breadcrumb Navigation --}}
    <div class="row mb-3">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 bg-transparent p-0" style="font-size:12.5px;">
                    <li class="breadcrumb-item"><a href="{{ route('tasks.index') }}" class="text-muted text-decoration-none">Tasks</a></li>
                    <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">#{{ $task->id }} - {{ Str::limit($task->title, 40) }}</li>
                </ol>
            </nav>
        </div>
    </div>

    {{-- ================= HERO HEADER CARD ================= --}}
    <div class="task-card p-4 mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">

            {{-- Task Info (Left) --}}
            <div class="task-hero-container min-w-0">
                <div class="task-hero-avatar">
                    <span style="font-size: 11px; font-weight: 600; opacity: 0.85; letter-spacing: 0.5px;">TASK</span>
                    <span style="font-size: 19px; font-weight: 700; line-height: 1.1;">#{{ $task->id }}</span>
                </div>
                <div class="min-w-0">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <h4 class="mb-0 fw-bold text-dark text-truncate">{{ $task->title }}</h4>
                        <span class="badge {{ $currentStatus['badge'] }} border px-2 py-1 fw-semibold d-inline-flex align-items-center gap-1" style="font-size:11.5px;">
                            <i class="{{ $currentStatus['icon'] }}"></i> {{ $currentStatus['label'] }}
                        </span>
                        <span class="badge {{ $labelBadge }} border px-2 py-1" style="font-size:11px;">
                            <i class="{{ $labelIcon }} me-1"></i>{{ $labelName }}
                        </span>
                        <span class="badge bg-light text-secondary border px-2 py-1" style="font-size:11px;">
                            <i class="ri-stack-line me-1"></i>{{ $task->related_to ?? 'Project' }}
                        </span>
                    </div>

                    {{-- Quick Metadata Chips --}}
                    <div class="d-flex flex-wrap align-items-center gap-2 pt-1">
                        @if($task->project)
                            <a href="{{ route('projects.show', $task->project->id) }}" class="task-chip" title="View Associated Project">
                                <i class="ri-folder-3-fill text-primary"></i>
                                <span class="fw-semibold">{{ $task->project->project_name }}</span>
                                <i class="ri-external-link-line ms-1 text-muted" style="font-size:11px;"></i>
                            </a>
                            @if(Route::has('projects.workspace'))
                                <a href="{{ route('projects.workspace', $task->project->id) }}" class="task-chip" title="Open Project Workspace">
                                    <i class="ri-layout-grid-line text-info"></i>
                                    <span>Workspace</span>
                                </a>
                            @endif
                        @endif

                        @if($task->from_date || $task->to_date)
                            <span class="task-chip">
                                <i class="ri-calendar-line text-secondary"></i>
                                <span>{{ $task->from_date ? \Carbon\Carbon::parse($task->from_date)->format('d M, Y') : 'Start N/A' }} &mdash; {{ $task->to_date ? \Carbon\Carbon::parse($task->to_date)->format('d M, Y') : 'Due N/A' }}</span>
                                @if($isOverdue)
                                    <span class="badge bg-danger text-white ms-1 px-1 py-0.5 rounded" style="font-size:10px;">Overdue</span>
                                @endif
                            </span>
                        @endif

                        @if($task->assignee)
                            <span class="task-chip">
                                <i class="ri-user-received-2-line text-success"></i>
                                <span>{{ $task->assignee->name }}</span>
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Action Buttons (Right) --}}
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary px-3 py-2 rounded-pill shadow-sm bg-white d-inline-flex align-items-center gap-2 fw-semibold" style="font-size:13px;">
                    <i class="ri-arrow-left-line"></i> Back to Tasks
                </a>

                <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-primary px-3 py-2 rounded-pill shadow-sm d-inline-flex align-items-center gap-2 fw-semibold" style="font-size:13px;">
                    <i class="ri-edit-line"></i> Edit Task
                </a>
            </div>

        </div>
    </div>

    {{-- ================= MAIN CONTENT GRID ================= --}}
    <div class="row g-4">

        {{-- LEFT COLUMN: Time Tracking & Task Details --}}
        <div class="col-xl-4 col-xxl-4">

            {{-- 1. Time Tracking Card --}}
            <div class="task-card p-4 mb-4">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <h6 class="mb-0 fw-bold text-dark text-uppercase d-flex align-items-center gap-2" style="font-size:12.5px; letter-spacing:0.5px;">
                        <i class="ri-timer-line text-primary fs-5"></i> Time Tracking
                    </h6>
                    @if($task->status == 'In Progress' && $task->started_at)
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill fw-semibold d-inline-flex align-items-center gap-1" style="font-size:11px;">
                            <span class="spinner-grow spinner-grow-sm text-success" style="width:7px; height:7px;" role="status"></span> Active
                        </span>
                    @elseif($task->status == 'Complete')
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill fw-semibold" style="font-size:11px;">
                            <i class="ri-check-double-line me-1"></i> Logged
                        </span>
                    @elseif($task->status == 'Hold')
                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1 rounded-pill fw-semibold" style="font-size:11px;">
                            <i class="ri-pause-line me-1"></i> Paused
                        </span>
                    @else
                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1 rounded-pill fw-semibold" style="font-size:11px;">
                            <i class="ri-time-line me-1"></i> Idle
                        </span>
                    @endif
                </div>

                <div class="timer-display-box">
                    <div class="timer-circle-icon">
                        <i class="ri-time-line"></i>
                    </div>

                    <h2 class="fw-bold text-dark mb-1 tracking-tight" id="liveTimer" style="font-size:28px;">
                        {{ $task->total_time_formatted }}
                    </h2>

                    <p class="text-muted small mb-0 fw-medium">
                        Total Recorded Working Duration
                    </p>
                </div>
            </div>

            {{-- 2. Task Information Card --}}
            <div class="task-card p-4 mb-4">
                <h6 class="mb-3 pb-2 border-bottom fw-bold text-dark text-uppercase d-flex align-items-center gap-2" style="font-size:12.5px; letter-spacing:0.5px;">
                    <i class="ri-information-line text-primary fs-5"></i> Task Information
                </h6>

                <div class="d-flex flex-column gap-3">

                    {{-- Assigned To --}}
                    <div class="task-info-tile">
                        <div class="task-info-label">
                            <i class="ri-user-received-2-line text-primary"></i> Assigned To
                        </div>
                        <div class="task-info-value mt-2">
                            @if($task->assignee)
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px; font-size: 12px;">
                                        {{ strtoupper(substr($task->assignee->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark fs-14">{{ $task->assignee->name }}</div>
                                        <div class="text-muted" style="font-size: 11px;">{{ $task->assignee->email ?? 'Team Member' }}</div>
                                    </div>
                                </div>
                            @else
                                <span class="text-muted small">Unassigned</span>
                            @endif
                        </div>
                    </div>

                    {{-- Collaborators --}}
                    <div class="task-info-tile">
                        <div class="task-info-label">
                            <i class="ri-team-line text-info"></i> Collaborators
                        </div>
                        <div class="task-info-value mt-2">
                            @if($collaborators->count())
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($collaborators as $collab)
                                        <div class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-pill bg-white border shadow-sm">
                                            <div class="rounded-circle bg-info-subtle text-info fw-bold d-flex align-items-center justify-content-center" style="width: 22px; height: 22px; font-size: 10px;">
                                                {{ strtoupper(substr($collab->name, 0, 2)) }}
                                            </div>
                                            <span class="small fw-semibold text-dark">{{ $collab->name }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted small">No collaborators added</span>
                            @endif
                        </div>
                    </div>

                    {{-- Project --}}
                    <div class="task-info-tile">
                        <div class="task-info-label">
                            <i class="ri-folder-3-line text-warning"></i> Project
                        </div>
                        <div class="task-info-value">
                            @if($task->project)
                                <a href="{{ route('projects.show', $task->project->id) }}" class="text-primary text-decoration-none fw-semibold d-inline-flex align-items-center gap-1">
                                    {{ $task->project->project_name }} <i class="ri-external-link-line fs-12"></i>
                                </a>
                            @else
                                <span class="text-muted">Not Linked to Project</span>
                            @endif
                        </div>
                    </div>

                    {{-- Related Scope & Label --}}
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="task-info-tile h-100">
                                <div class="task-info-label">
                                    <i class="ri-flag-line text-danger"></i> Priority
                                </div>
                                <div class="task-info-value">
                                    <span class="badge {{ $labelBadge }} border px-2 py-1" style="font-size:11.5px;">
                                        <i class="{{ $labelIcon }} me-1"></i>{{ $labelName }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="task-info-tile h-100">
                                <div class="task-info-label">
                                    <i class="ri-checkbox-circle-line text-success"></i> Status
                                </div>
                                <div class="task-info-value">
                                    <span class="badge {{ $currentStatus['badge'] }} border px-2 py-1" style="font-size:11.5px;">
                                        <i class="{{ $currentStatus['icon'] }} me-1"></i>{{ $currentStatus['label'] }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Dates --}}
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="task-info-tile h-100">
                                <div class="task-info-label">
                                    <i class="ri-calendar-check-line text-primary"></i> Start Date
                                </div>
                                <div class="task-info-value fs-13">
                                    {{ $task->from_date ? \Carbon\Carbon::parse($task->from_date)->format('d M, Y') : '-' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="task-info-tile h-100">
                                <div class="task-info-label">
                                    <i class="ri-calendar-event-line text-danger"></i> Due Date
                                </div>
                                <div class="task-info-value fs-13 {{ $isOverdue ? 'text-danger' : '' }}">
                                    {{ $task->to_date ? \Carbon\Carbon::parse($task->to_date)->format('d M, Y') : '-' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Created By & Creation Date --}}
                    <div class="task-info-tile">
                        <div class="task-info-label">
                            <i class="ri-user-add-line text-secondary"></i> Created By
                        </div>
                        <div class="task-info-value fs-13 text-secondary d-flex align-items-center justify-content-between">
                            <span>{{ $task->auth->name ?? 'System' }}</span>
                            <small class="text-muted">{{ $task->created_at ? $task->created_at->format('d M, Y h:i A') : '-' }}</small>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        {{-- RIGHT COLUMN: Description, Remarks, Files & Timeline --}}
        <div class="col-xl-8 col-xxl-8">

            {{-- 1. Summary & Description Card --}}
            <div class="task-card p-4 mb-4">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <h6 class="mb-0 fw-bold text-dark text-uppercase d-flex align-items-center gap-2" style="font-size:12.5px; letter-spacing:0.5px;">
                        <i class="ri-file-text-line text-primary fs-5"></i> Description & Details
                    </h6>
                    <span class="text-muted small">Rich Content</span>
                </div>

                <div class="task-description-box">
                    @if(!empty(trim(strip_tags($task->description))))
                        {!! $task->description !!}
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="ri-file-text-line text-secondary opacity-50" style="font-size: 38px;"></i>
                            <p class="mt-2 mb-0 fw-medium">No description provided for this task.</p>
                        </div>
                    @endif
                </div>

                {{-- Task Remarks Section (If any) --}}
                @if($task->complete_remark || $task->hold_remark || $task->reassign_remark)
                    <div class="mt-4 pt-3 border-top">
                        <h6 class="fw-bold text-dark text-uppercase mb-3" style="font-size:12px; letter-spacing:0.5px;">Remarks & Notes</h6>
                        <div class="d-flex flex-column gap-2">
                            @if($task->complete_remark)
                                <div class="p-3 rounded-3 border border-success-subtle bg-success-subtle text-dark">
                                    <div class="d-flex align-items-center gap-2 fw-semibold text-success mb-1 small">
                                        <i class="ri-checkbox-circle-fill"></i> Completion Remark:
                                    </div>
                                    <div class="small ps-3">{{ $task->complete_remark }}</div>
                                </div>
                            @endif

                            @if($task->hold_remark)
                                <div class="p-3 rounded-3 border border-warning-subtle bg-warning-subtle text-dark">
                                    <div class="d-flex align-items-center gap-2 fw-semibold text-warning-emphasis mb-1 small">
                                        <i class="ri-pause-circle-fill"></i> Hold Remark:
                                    </div>
                                    <div class="small ps-3">{{ $task->hold_remark }}</div>
                                </div>
                            @endif

                            @if($task->reassign_remark)
                                <div class="p-3 rounded-3 border border-info-subtle bg-info-subtle text-dark">
                                    <div class="d-flex align-items-center gap-2 fw-semibold text-info-emphasis mb-1 small">
                                        <i class="ri-user-shared-line"></i> Reassignment Remark:
                                    </div>
                                    <div class="small ps-3">{{ $task->reassign_remark }}</div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            {{-- 2. Attached Files (If any) --}}
            @if($task->file)
                @php
                    $files = array_filter(explode(',', $task->file));
                @endphp
                @if(count($files))
                    <div class="task-card p-4 mb-4">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                            <h6 class="mb-0 fw-bold text-dark text-uppercase d-flex align-items-center gap-2" style="font-size:12.5px; letter-spacing:0.5px;">
                                <i class="ri-attachment-2 text-primary fs-5"></i> Attached Files ({{ count($files) }})
                            </h6>
                        </div>

                        <div class="row g-3">
                            @foreach($files as $fileItem)
                                @php
                                    $fileUrl = asset($fileItem);
                                    $fileName = basename($fileItem);
                                    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                    $isImg = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                @endphp
                                <div class="col-md-6">
                                    <div class="p-3 rounded-3 border bg-light d-flex align-items-center justify-content-between gap-2">
                                        <div class="d-flex align-items-center gap-2 min-w-0">
                                            <div class="p-2 rounded bg-white border text-primary flex-shrink-0">
                                                @if($isImg)
                                                    <i class="ri-image-line fs-4"></i>
                                                @elseif($ext == 'pdf')
                                                    <i class="ri-file-pdf-line fs-4 text-danger"></i>
                                                @else
                                                    <i class="ri-file-text-line fs-4 text-info"></i>
                                                @endif
                                            </div>
                                            <div class="min-w-0">
                                                <div class="fw-semibold text-dark text-truncate small" title="{{ $fileName }}">
                                                    {{ $fileName }}
                                                </div>
                                                <small class="text-muted text-uppercase">{{ $ext }} file</small>
                                            </div>
                                        </div>
                                        <div class="d-flex gap-1 flex-shrink-0">
                                            <a href="{{ $fileUrl }}" target="_blank" class="btn btn-sm btn-white border px-2 py-1 rounded" title="Preview File">
                                                <i class="ri-eye-line text-muted"></i>
                                            </a>
                                            <a href="{{ $fileUrl }}" download class="btn btn-sm btn-primary px-2 py-1 rounded" title="Download File">
                                                <i class="ri-download-2-line"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif

            {{-- 3. Activity Timeline Card --}}
            <div class="task-card p-4">
                <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                    <h6 class="mb-0 fw-bold text-dark text-uppercase d-flex align-items-center gap-2" style="font-size:12.5px; letter-spacing:0.5px;">
                        <i class="ri-history-line text-primary fs-5"></i> Activity Timeline
                    </h6>
                    <span class="badge bg-light text-secondary border px-2 py-1 small fw-semibold">
                        {{ $activities->count() }} Events
                    </span>
                </div>

                @if($activities->count())
                    <div class="acitivity-timeline-modern">
                        @foreach($activities as $activity)
                            @php
                                $opText = strtolower($activity->operation ?? '');
                                $descText = strtolower($activity->description ?? '');

                                if (str_contains($descText, 'hold') || str_contains($opText, 'hold')) {
                                    $dotBorder = '#f59e0b';
                                    $dotIcon = 'ri-pause-circle-line';
                                    $opBadge = 'bg-warning-subtle text-warning-emphasis border-warning-subtle';
                                } elseif (str_contains($descText, 'complete') || str_contains($opText, 'complete')) {
                                    $dotBorder = '#10b981';
                                    $dotIcon = 'ri-checkbox-circle-line';
                                    $opBadge = 'bg-success-subtle text-success border-success-subtle';
                                } elseif (str_contains($descText, 'in progress') || str_contains($opText, 'start')) {
                                    $dotBorder = '#3b82f6';
                                    $dotIcon = 'ri-play-circle-line';
                                    $opBadge = 'bg-primary-subtle text-primary border-primary-subtle';
                                } elseif ($opText == 'create') {
                                    $dotBorder = '#6366f1';
                                    $dotIcon = 'ri-add-circle-line';
                                    $opBadge = 'bg-primary-subtle text-primary border-primary-subtle';
                                } else {
                                    $dotBorder = '#64748b';
                                    $dotIcon = 'ri-record-circle-line';
                                    $opBadge = 'bg-secondary-subtle text-secondary border-secondary-subtle';
                                }
                            @endphp

                            <div class="timeline-entry">
                                <div class="timeline-dot" style="border-color: {{ $dotBorder }}; color: {{ $dotBorder }};">
                                    <i class="{{ $dotIcon }}"></i>
                                </div>
                                <div class="p-3 rounded-3 border bg-white shadow-sm ms-2">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge {{ $opBadge }} border px-2 py-0.5 fw-semibold" style="font-size:11px;">
                                                {{ strtoupper(str_replace('_', ' ', $activity->operation)) }}
                                            </span>
                                        </div>
                                        <small class="text-muted d-flex align-items-center gap-1" style="font-size:11.5px;">
                                            <i class="ri-time-line"></i>
                                            {{ \Carbon\Carbon::parse($activity->created_at)->format('d M, Y h:i A') }}
                                            ({{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }})
                                        </small>
                                    </div>

                                    <div class="text-dark small mt-2" style="line-height: 1.5;">
                                        {{ $activity->description }}
                                    </div>

                                    @if($activity->remark)
                                        <div class="mt-2 pt-2 border-top">
                                            <span class="badge bg-light text-dark border px-2 py-1 small fw-normal">
                                                <i class="ri-chat-1-line text-muted me-1"></i><strong>Remark:</strong> {{ $activity->remark }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="ri-history-line text-secondary opacity-50" style="font-size: 42px;"></i>
                        <p class="mt-2 mb-0 fw-medium">No activity recorded yet for this task.</p>
                        <small class="text-muted">Changes in status or progress will appear in this timeline.</small>
                    </div>
                @endif
            </div>

        </div>

    </div>

</div>

@endsection

@section('script')
<script>
document.addEventListener("DOMContentLoaded", function () {
    let startTime = "{{ $task->started_at }}";
    let dbTotalTime = {{ (int) ($task->total_time ?? 0) }};
    let taskStatus = "{{ $task->status }}";

    if (startTime && taskStatus === "In Progress") {
        let parsedStart = new Date(startTime).getTime();

        if (!isNaN(parsedStart)) {
            setInterval(function () {
                let now = new Date().getTime();
                let liveSeconds = Math.max(0, Math.floor((now - parsedStart) / 1000));
                let total = dbTotalTime + liveSeconds;

                let hours = Math.floor(total / 3600);
                let minutes = Math.floor((total % 3600) / 60);

                let timerElem = document.getElementById("liveTimer");
                if (timerElem) {
                    timerElem.innerText = hours + " hrs " + minutes + " min";
                }
            }, 1000);
        }
    }
});
</script>
@endsection
