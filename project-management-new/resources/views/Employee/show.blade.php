@extends('layouts.app')

@section('title', 'Employee Profile - ' . $employee->name)

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/employee.css') }}">
<style>
    .emp-profile-hero {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
        position: relative;
        overflow: hidden;
    }
    .emp-profile-hero::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #3b82f6, #6366f1, #8b5cf6, #ec4899);
    }
    .emp-avatar-wrapper {
        position: relative;
        display: inline-block;
    }
    .emp-avatar-wrapper .status-dot {
        position: absolute;
        bottom: 4px;
        right: 4px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background-color: #10b981;
        border: 3px solid #ffffff;
    }
    .emp-code-pill {
        font-family: monospace;
        font-size: 12px;
        padding: 4px 10px;
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .emp-code-pill:hover {
        background: #e2e8f0;
        color: #0f172a;
    }
    .emp-kpi-card {
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        background: #ffffff;
        cursor: pointer;
    }
    .emp-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
    }
    /* ===== Navigation Tabs - High Contrast & Visibility ===== */
    .nav-tabs-custom {
        border-bottom: 2px solid #e2e8f0 !important;
        gap: 6px !important;
        padding-bottom: 8px !important;
    }
    .nav-tabs-custom .nav-link {
        border: 1px solid #cbd5e1 !important;
        background-color: #f8fafc !important;
        color: #334155 !important;
        font-weight: 600 !important;
        padding: 9px 16px !important;
        border-radius: 8px !important;
        transition: all 0.25s ease !important;
        font-size: 13.5px !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        text-decoration: none !important;
    }
    .nav-tabs-custom .nav-link i {
        color: #64748b !important;
        font-size: 15px !important;
        transition: color 0.2s ease !important;
    }
    .nav-tabs-custom .nav-link:hover {
        background-color: #e2e8f0 !important;
        color: #0f172a !important;
        border-color: #94a3b8 !important;
    }
    .nav-tabs-custom .nav-link:hover i {
        color: #2563eb !important;
    }

    /* SELECTED / ACTIVE TAB: BOLD WHITE TEXT ON VIBRANT BLUE */
    .nav-tabs-custom .nav-link.active {
        background: #2563eb !important;
        color: #ffffff !important;
        border-color: #2563eb !important;
        font-weight: 700 !important;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.28) !important;
        transform: translateY(-1px) !important;
    }
    .nav-tabs-custom .nav-link.active i {
        color: #ffffff !important;
    }
    .nav-tabs-custom .nav-link.active .badge {
        background-color: rgba(255, 255, 255, 0.25) !important;
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.4) !important;
        font-weight: 700 !important;
    }
    .detail-item {
        padding: 10px 0;
        border-bottom: 1px dashed #e2e8f0;
    }
    .detail-item:last-child {
        border-bottom: none;
    }
    .detail-label {
        font-size: 13px;
        color: #64748b;
        font-weight: 500;
    }
    .detail-value {
        font-size: 14px;
        color: #1e293b;
        font-weight: 600;
    }
    @media print {
        .no-print { display: none !important; }
        .tab-pane { display: block !important; opacity: 1 !important; }
    }
</style>
@endsection

@php
$permission = DB::table('permissions')->where('role_id', Auth::user()->role_id)->first();
@endphp

@section('content')

@component('components.breadcrumb')
@slot('li_1') <a href="{{ route('employees.index') }}">Employees</a> @endslot
@slot('title') {{ $employee->name }} — Profile &amp; Workload @endslot
@endcomponent

<div class="container-fluid px-0">

    {{-- ================= FEEDBACK ALERTS ================= --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm no-print" role="alert">
            <i class="ri-checkbox-circle-fill me-2 fs-5 align-middle"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ================= HERO PROFILE CARD ================= --}}
    <div class="emp-profile-hero p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            
            {{-- Left Side: Avatar, Name, Role, Contact --}}
            <div class="d-flex align-items-center gap-3">
                <div class="emp-avatar-wrapper flex-shrink-0">
                    @if($employee->image)
                        <img src="{{ asset('uploads/employees/' . $employee->image) }}"
                             alt="{{ $employee->name }}"
                             class="rounded-circle border shadow-sm"
                             width="95" height="95"
                             style="object-fit:cover;">
                    @else
                        <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold border shadow-sm"
                             style="width:95px; height:95px; font-size:34px;">
                            {{ strtoupper(substr($employee->name, 0, 1)) }}
                        </div>
                    @endif
                    <span class="status-dot" title="Active Account"></span>
                </div>

                <div>
                    <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                        <h3 class="mb-0 fw-bold text-dark">{{ $employee->name }}</h3>
                        <span class="emp-code-pill" id="btnCopyEmpCode" title="Click to copy employee code" data-code="{{ $employee->employee_code ?: ('EMP-'.str_pad($employee->id, 5, '0', STR_PAD_LEFT)) }}">
                            <i class="ri-file-copy-line me-1"></i>{{ $employee->employee_code ?: ('EMP-'.str_pad($employee->id, 5, '0', STR_PAD_LEFT)) }}
                        </span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                            <i class="ri-checkbox-circle-line me-1"></i>Active Member
                        </span>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 fw-semibold">
                            <i class="ri-shield-user-line me-1"></i>{{ optional($employee->role)->role_name ?? 'Employee' }}
                        </span>
                        <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1 fw-semibold">
                            <i class="ri-building-line me-1"></i>{{ optional($employee->department)->dept_name ?? 'General Department' }}
                        </span>
                        @if($employee->joining_date)
                            <span class="badge bg-light text-muted border px-2 py-1">
                                <i class="ri-calendar-event-line me-1"></i>Joined {{ \Carbon\Carbon::parse($employee->joining_date)->format('d M Y') }} ({{ \Carbon\Carbon::parse($employee->joining_date)->diffForHumans(null, true) }})
                            </span>
                        @endif
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3 text-muted small">
                        <span><i class="ri-mail-line text-primary me-1"></i>{{ $employee->email }}</span>
                        @if($employee->mobile_no)
                            <span><i class="ri-phone-line text-success me-1"></i>{{ $employee->mobile_no }}</span>
                        @endif
                        @if($employee->address)
                            <span><i class="ri-map-pin-line text-danger me-1"></i>{{ $employee->address }}</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Right Side: Quick Actions & Performance Badge --}}
            <div class="d-flex flex-column align-items-end gap-2 no-print">
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary btn-sm px-3 shadow-sm">
                        <i class="ri-arrow-left-line me-1"></i> Back to Employees
                    </a>

                    @if(hasPermission('employee_edit'))
                    <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-warning btn-sm text-dark px-3 fw-semibold shadow-sm">
                        <i class="ri-pencil-line me-1"></i> Edit Profile
                    </a>
                    @endif

                    <button type="button" class="btn btn-light btn-sm border px-3" onclick="window.print()" title="Print / PDF Profile">
                        <i class="ri-printer-line me-1"></i> Print
                    </button>
                </div>

                @if(isset($employeePerformance))
                <div class="d-flex align-items-center gap-2 mt-2 bg-light p-2 rounded-3 border">
                    <div class="text-end">
                        <div class="small text-muted fw-semibold" style="font-size:11px;">OVERALL RATING</div>
                        <div class="fs-5 fw-bold text-{{ $employeePerformance['badge_color'] }} mb-0">
                            {{ $employeePerformance['overall_score'] }}%
                            <span class="badge bg-{{ $employeePerformance['badge_color'] }} ms-1" style="font-size:11px;">{{ $employeePerformance['grade'] }}</span>
                        </div>
                    </div>
                    <div class="vr mx-2"></div>
                    <div class="text-start">
                        <div class="small text-muted fw-semibold" style="font-size:11px;">ON-TIME DELIVERY</div>
                        <div class="fs-6 fw-bold text-success mb-0">{{ $employeePerformance['on_time_score'] }}%</div>
                    </div>
                </div>
                @endif
            </div>

        </div>
    </div>

    {{-- ================= 5 KPI STAT CARDS ================= --}}
    <div class="row g-3 mb-4">
        {{-- 1. Projects --}}
        <div class="col-6 col-md">
            <div class="card emp-kpi-card shadow-sm h-100 p-3" onclick="switchTab('#project')">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold text-uppercase" style="font-size:11px;">Projects</span>
                    <div class="rounded-3 p-2 bg-primary-subtle text-primary fs-4"><i class="ri-folder-shared-line"></i></div>
                </div>
                <h3 class="fw-bold text-dark mb-0">{{ $totalProjectsCount }}</h3>
                <small class="text-muted" style="font-size:11px;">Assigned &amp; Authored</small>
            </div>
        </div>

        {{-- 2. Tasks --}}
        <div class="col-6 col-md">
            <div class="card emp-kpi-card shadow-sm h-100 p-3" onclick="switchTab('#task')">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold text-uppercase" style="font-size:11px;">Assigned Tasks</span>
                    <div class="rounded-3 p-2 bg-warning-subtle text-warning fs-4"><i class="ri-task-line"></i></div>
                </div>
                <h3 class="fw-bold text-dark mb-0">{{ $totalTasksCount }}</h3>
                <small class="text-muted" style="font-size:11px;">
                    <span class="text-success fw-bold">{{ $completedTasksCount }} Done</span> • 
                    <span class="text-warning-emphasis fw-bold">{{ $pendingTasksCount }} Open</span>
                </small>
            </div>
        </div>

        {{-- 3. Tickets --}}
        <div class="col-6 col-md">
            <div class="card emp-kpi-card shadow-sm h-100 p-3" onclick="switchTab('#ticket')">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold text-uppercase" style="font-size:11px;">Support Tickets</span>
                    <div class="rounded-3 p-2 bg-info-subtle text-info fs-4"><i class="ri-customer-service-2-line"></i></div>
                </div>
                <h3 class="fw-bold text-dark mb-0">{{ $totalTicketsCount }}</h3>
                <small class="text-muted" style="font-size:11px;">
                    <span class="text-success fw-bold">{{ $resolvedTicketsCount }} Resolved</span> • 
                    <span class="text-danger fw-bold">{{ $openTicketsCount }} Open</span>
                </small>
            </div>
        </div>

        {{-- 4. Timesheets --}}
        <div class="col-6 col-md">
            <div class="card emp-kpi-card shadow-sm h-100 p-3" onclick="switchTab('#timesheet')">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold text-uppercase" style="font-size:11px;">Work Logged</span>
                    <div class="rounded-3 p-2 bg-success-subtle text-success fs-4"><i class="ri-time-line"></i></div>
                </div>
                <h3 class="fw-bold text-success mb-0">{{ $totalTimesheetHours }} <span class="fs-6 fw-normal">hrs</span></h3>
                <small class="text-muted" style="font-size:11px;">Timesheets tracked</small>
            </div>
        </div>

        {{-- 5. Leads --}}
        <div class="col-6 col-md">
            <div class="card emp-kpi-card shadow-sm h-100 p-3" onclick="switchTab('#lead')">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold text-uppercase" style="font-size:11px;">CRM Leads</span>
                    <div class="rounded-3 p-2 bg-purple bg-opacity-10 text-purple fs-4" style="color:#6f42c1;"><i class="ri-user-star-line"></i></div>
                </div>
                <h3 class="fw-bold text-dark mb-0">{{ $totalLeadsCount }}</h3>
                <small class="text-muted" style="font-size:11px;">Assigned / Managed</small>
            </div>
        </div>

        {{-- 6. Activities --}}
        <div class="col-6 col-md">
            <div class="card emp-kpi-card shadow-sm h-100 p-3" onclick="switchTab('#activity')">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold text-uppercase" style="font-size:11px;">Activity Logs</span>
                    <div class="rounded-3 p-2 fs-4" style="background:#e0e7ff; color:#4338ca;"><i class="ri-history-line"></i></div>
                </div>
                <h3 class="fw-bold text-dark mb-0" id="topKpiActivityCount">{{ $totalActivitiesCount }}</h3>
                <small class="text-muted" style="font-size:11px;">Total actions logged</small>
            </div>
        </div>
    </div>

    {{-- ================= NAVIGATION TABS ================= --}}
    <div class="card shadow-sm border-0 mb-4" style="border-radius:14px;">
        <div class="card-header bg-white border-0 pt-3 px-4 pb-0">
            <ul class="nav nav-tabs nav-tabs-custom" id="empTab" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab">
                        <i class="ri-user-3-line me-1"></i> Overview &amp; Profile
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="project-tab" data-bs-toggle="tab" data-bs-target="#project" type="button" role="tab">
                        <i class="ri-folder-shared-line me-1"></i> Assigned Projects
                        <span class="badge bg-primary-subtle text-primary ms-1">{{ $totalProjectsCount }}</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="task-tab" data-bs-toggle="tab" data-bs-target="#task" type="button" role="tab">
                        <i class="ri-task-line me-1"></i> Tasks &amp; Sprints
                        <span class="badge bg-warning-subtle text-warning-emphasis ms-1">{{ $totalTasksCount }}</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="ticket-tab" data-bs-toggle="tab" data-bs-target="#ticket" type="button" role="tab">
                        <i class="ri-customer-service-2-line me-1"></i> Support Tickets
                        <span class="badge bg-info-subtle text-info ms-1">{{ $totalTicketsCount }}</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="timesheet-tab" data-bs-toggle="tab" data-bs-target="#timesheet" type="button" role="tab">
                        <i class="ri-time-line me-1"></i> Work Timesheets
                        <span class="badge bg-success-subtle text-success ms-1">{{ $totalTimesheetHours }}h</span>
                    </button>
                </li>
                @if(isset($employeePerformance))
                <li class="nav-item">
                    <button class="nav-link" id="performance-tab-btn" data-bs-toggle="tab" data-bs-target="#performance" type="button" role="tab">
                        <i class="ri-bar-chart-grouped-line me-1"></i> Performance &amp; KPI
                        <span class="badge bg-{{ $employeePerformance['badge_color'] }} ms-1">{{ $employeePerformance['overall_score'] }}%</span>
                    </button>
                </li>
                @endif
                <li class="nav-item">
                    <button class="nav-link" id="lead-tab" data-bs-toggle="tab" data-bs-target="#lead" type="button" role="tab">
                        <i class="ri-user-star-line me-1"></i> CRM Leads
                        <span class="badge bg-secondary-subtle text-dark ms-1">{{ $totalLeadsCount }}</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="activity-tab" data-bs-toggle="tab" data-bs-target="#activity" type="button" role="tab">
                        <i class="ri-history-line me-1"></i> Activity Timeline
                        <span class="badge ms-1" style="background:#e0e7ff; color:#4338ca;" id="tabActivityCountBadge">{{ $totalActivitiesCount }}</span>
                    </button>
                </li>
            </ul>
        </div>

        <div class="card-body p-4">
            <div class="tab-content" id="empTabContent">

                {{-- ================= TAB 1: OVERVIEW & PROFILE ================= --}}
                <div class="tab-pane fade show active" id="overview" role="tabpanel">
                    <div class="row g-4">
                        {{-- Left Column: Complete Official Details --}}
                        <div class="col-lg-6 col-12">
                            <div class="card border rounded-3 p-4 h-100 bg-light-subtle">
                                <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom d-flex align-items-center justify-content-between">
                                    <span><i class="ri-profile-line text-primary me-2"></i>Official &amp; Personal Info</span>
                                    <span class="badge bg-light text-muted border">Verified Record</span>
                                </h5>

                                <div class="detail-item d-flex justify-content-between align-items-center">
                                    <span class="detail-label"><i class="ri-barcode-line me-1 text-muted"></i> Employee Code</span>
                                    <span class="detail-value text-primary font-monospace">{{ $employee->employee_code ?: ('EMP-'.str_pad($employee->id, 5, '0', STR_PAD_LEFT)) }}</span>
                                </div>

                                <div class="detail-item d-flex justify-content-between align-items-center">
                                    <span class="detail-label"><i class="ri-user-line me-1 text-muted"></i> Full Name</span>
                                    <span class="detail-value">{{ $employee->name }}</span>
                                </div>

                                <div class="detail-item d-flex justify-content-between align-items-center">
                                    <span class="detail-label"><i class="ri-mail-line me-1 text-muted"></i> Official Email</span>
                                    <span class="detail-value"><a href="mailto:{{ $employee->email }}" class="text-decoration-none">{{ $employee->email }}</a></span>
                                </div>

                                <div class="detail-item d-flex justify-content-between align-items-center">
                                    <span class="detail-label"><i class="ri-phone-line me-1 text-muted"></i> Mobile Number</span>
                                    <span class="detail-value">{{ $employee->mobile_no ?: 'Not Provided' }}</span>
                                </div>

                                <div class="detail-item d-flex justify-content-between align-items-center">
                                    <span class="detail-label"><i class="ri-women-line me-1 text-muted"></i> Gender</span>
                                    <span class="detail-value">{{ $employee->gender ?: 'Not Specified' }}</span>
                                </div>

                                <div class="detail-item d-flex justify-content-between align-items-center">
                                    <span class="detail-label"><i class="ri-building-line me-1 text-muted"></i> Department</span>
                                    <span class="detail-value"><span class="badge bg-info-subtle text-info border">{{ optional($employee->department)->dept_name ?? '-' }}</span></span>
                                </div>

                                <div class="detail-item d-flex justify-content-between align-items-center">
                                    <span class="detail-label"><i class="ri-shield-user-line me-1 text-muted"></i> Designation / Role</span>
                                    <span class="detail-value"><span class="badge bg-secondary-subtle text-dark border">{{ optional($employee->role)->role_name ?? 'Employee' }}</span></span>
                                </div>

                                <div class="detail-item d-flex justify-content-between align-items-center">
                                    <span class="detail-label"><i class="ri-calendar-line me-1 text-muted"></i> Joining Date</span>
                                    <span class="detail-value">
                                        {{ $employee->joining_date ? \Carbon\Carbon::parse($employee->joining_date)->format('d F Y') : 'Not Set' }}
                                        @if($employee->joining_date)
                                            <span class="text-muted small">({{ \Carbon\Carbon::parse($employee->joining_date)->diffForHumans(null, true) }})</span>
                                        @endif
                                    </span>
                                </div>

                                <div class="detail-item d-flex justify-content-between align-items-center">
                                    <span class="detail-label"><i class="ri-map-pin-line me-1 text-muted"></i> Residential Address</span>
                                    <span class="detail-value text-end">{{ $employee->address ?: 'Not Set' }}</span>
                                </div>

                                <div class="detail-item d-flex justify-content-between align-items-center">
                                    <span class="detail-label"><i class="ri-time-line me-1 text-muted"></i> Account Created</span>
                                    <span class="detail-value">{{ $employee->created_at ? $employee->created_at->format('d M Y, h:i A') : '-' }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Right Column: Bio & Professional Summary --}}
                        <div class="col-lg-6 col-12">
                            <div class="card border rounded-3 p-4 mb-4 bg-light-subtle">
                                <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom">
                                    <i class="ri-file-text-line text-success me-2"></i>Professional Summary &amp; Bio
                                </h5>

                                @if(!empty($employee->bio))
                                    <div class="text-muted leading-relaxed" style="line-height:1.7; font-size:14px;">
                                        {!! nl2br(e($employee->bio)) !!}
                                    </div>
                                @else
                                    <div class="text-center py-4 text-muted">
                                        <i class="ri-information-line fs-2 text-muted mb-2 d-block"></i>
                                        <p class="mb-0">No professional bio or background summary provided yet.</p>
                                        @if(hasPermission('employee_edit'))
                                            <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-sm btn-outline-primary mt-2">
                                                <i class="ri-pencil-line me-1"></i> Add Bio Information
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            {{-- Workload Status & Performance Health Card --}}
                            <div class="card border rounded-3 p-4 bg-light-subtle">
                                <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom">
                                    <i class="ri-pie-chart-2-line text-info me-2"></i>Workload &amp; Task Health
                                </h5>

                                <div class="mb-3">
                                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                                        <span>Task Completion Rate</span>
                                        <span class="text-primary">
                                            @php
                                                $taskRate = $totalTasksCount > 0 ? round(($completedTasksCount / $totalTasksCount) * 100) : 0;
                                            @endphp
                                            {{ $taskRate }}% ({{ $completedTasksCount }}/{{ $totalTasksCount }})
                                        </span>
                                    </div>
                                    <div class="progress" style="height:8px;">
                                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $taskRate }}%"></div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                                        <span>Support Ticket Resolution Rate</span>
                                        <span class="text-success">
                                            @php
                                                $ticketRate = $totalTicketsCount > 0 ? round(($resolvedTicketsCount / $totalTicketsCount) * 100) : 100;
                                            @endphp
                                            {{ $ticketRate }}% ({{ $resolvedTicketsCount }}/{{ $totalTicketsCount }})
                                        </span>
                                    </div>
                                    <div class="progress" style="height:8px;">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $ticketRate }}%"></div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                                    <div class="small text-muted">
                                        <i class="ri-time-line me-1"></i>Total Tracked Timesheet Hours:
                                    </div>
                                    <div class="fw-bold text-dark fs-6">{{ $totalTimesheetHours }} Hours</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ================= TAB 2: ASSIGNED PROJECTS ================= --}}
                <div class="tab-pane fade" id="project" role="tabpanel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="fw-bold text-dark mb-1"><i class="ri-folder-shared-line text-primary me-2"></i>Assigned &amp; Authored Projects ({{ $totalProjectsCount }})</h5>
                            <small class="text-muted">Projects where this employee is designated as an active member, contributor, or lead author.</small>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:40px;">#</th>
                                    <th>Project Name</th>
                                    <th>Category</th>
                                    <th>Client</th>
                                    <th>Start Date</th>
                                    <th>Deadline</th>
                                    <th>Status</th>
                                    <th class="text-center" style="width:130px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($projects as $i => $p)
                                    <tr>
                                        <td class="text-center">{{ $projects->firstItem() + $i }}</td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $p->project_name }}</div>
                                            @if($p->description)
                                                <small class="text-muted d-block text-truncate" style="max-width:280px;">{{ strip_tags($p->description) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary-subtle text-dark border">
                                                {{ ucfirst($p->project_type ?? 'Standard') }}
                                            </span>
                                        </td>
                                        <td>{{ optional($p->client)->name ?? '-' }}</td>
                                        <td>{{ $p->start_date ? \Carbon\Carbon::parse($p->start_date)->format('d M Y') : '-' }}</td>
                                        <td>
                                            @if($p->deadline)
                                                @php
                                                    $isOverdue = \Carbon\Carbon::parse($p->deadline)->isPast() && !in_array(strtolower($p->project_status), ['completed', 'finished']);
                                                @endphp
                                                <span class="{{ $isOverdue ? 'text-danger fw-bold' : '' }}">
                                                    {{ \Carbon\Carbon::parse($p->deadline)->format('d M Y') }}
                                                </span>
                                                @if($isOverdue)
                                                    <span class="badge bg-danger ms-1" style="font-size:10px;">Overdue</span>
                                                @endif
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ in_array(strtolower($p->project_status), ['completed', 'finished']) ? 'success' : 'primary-subtle text-primary border' }}">
                                                {{ ucfirst($p->project_status ?? 'Active') }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            @if(Route::has('projects.workspace'))
                                                <a href="{{ route('projects.workspace', $p->id) }}" class="btn btn-sm btn-primary px-2" title="Open Project Workspace">
                                                    <i class="ri-dashboard-line me-1"></i> Workspace
                                                </a>
                                            @elseif(Route::has('projects.show'))
                                                <a href="{{ route('projects.show', $p->id) }}" class="btn btn-sm btn-info text-white px-2">
                                                    <i class="ri-eye-line me-1"></i> View
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">
                                            <i class="ri-folder-open-line fs-1 d-block mb-2 text-muted"></i>
                                            No projects currently assigned to this employee.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $projects->appends(['tab' => 'project'])->links() }}
                    </div>
                </div>

                {{-- ================= TAB 3: TASKS & SPRINTS ================= --}}
                <div class="tab-pane fade" id="task" role="tabpanel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="fw-bold text-dark mb-1"><i class="ri-task-line text-warning me-2"></i>Assigned Tasks &amp; Milestones ({{ $totalTasksCount }})</h5>
                            <small class="text-muted">Task deliveries assigned directly to this employee.</small>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:40px;">#</th>
                                    <th>Task Title</th>
                                    <th>Project</th>
                                    <th>Priority / Label</th>
                                    <th>Start Date</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($task as $i => $t)
                                    <tr>
                                        <td class="text-center">{{ $task->firstItem() + $i }}</td>
                                        <td>
                                            <span class="fw-semibold text-dark">{{ $t->title }}</span>
                                        </td>
                                        <td>
                                            @if($t->project)
                                                <span class="badge bg-light text-dark border">{{ $t->project->project_name }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary-subtle text-dark border">
                                                {{ optional($t->label)->label_name ?? 'Standard' }}
                                            </span>
                                        </td>
                                        <td>{{ $t->from_date ? \Carbon\Carbon::parse($t->from_date)->format('d M Y') : '-' }}</td>
                                        <td>
                                            @if($t->to_date)
                                                @php
                                                    $isTaskOverdue = \Carbon\Carbon::parse($t->to_date)->isPast() && !in_array(strtolower($t->status), ['completed', 'done']);
                                                @endphp
                                                <span class="{{ $isTaskOverdue ? 'text-danger fw-bold' : '' }}">
                                                    {{ \Carbon\Carbon::parse($t->to_date)->format('d M Y') }}
                                                </span>
                                                @if($isTaskOverdue)
                                                    <span class="badge bg-danger ms-1" style="font-size:10px;">Overdue</span>
                                                @endif
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ in_array(strtolower($t->status), ['completed', 'done']) ? 'success' : (in_array(strtolower($t->status), ['in-progress', 'in_progress']) ? 'primary' : 'warning text-dark') }}">
                                                {{ ucfirst($t->status) }}
                                            </span>
                                        </td>
                                        <td style="max-width:250px;">
                                            <span class="small text-muted text-truncate d-block">
                                                {!! \Illuminate\Support\Str::limit(strip_tags($t->description), 60) !!}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">
                                            <i class="ri-checkbox-circle-line fs-1 d-block mb-2 text-muted"></i>
                                            No tasks currently assigned to this employee.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $task->appends(['tab' => 'task'])->links() }}
                    </div>
                </div>

                {{-- ================= TAB 4: SUPPORT TICKETS ================= --}}
                <div class="tab-pane fade" id="ticket" role="tabpanel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="fw-bold text-dark mb-1"><i class="ri-customer-service-2-line text-info me-2"></i>Handled Support Tickets ({{ $totalTicketsCount }})</h5>
                            <small class="text-muted">Client technical queries and support issues assigned to or handled by this employee.</small>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:40px;">#</th>
                                    <th>Ticket Code</th>
                                    <th>Subject</th>
                                    <th>Client / Raised By</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Created Date</th>
                                    <th class="text-center" style="width:100px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ticket as $i => $t)
                                    <tr>
                                        <td class="text-center">{{ $ticket->firstItem() + $i }}</td>
                                        <td>
                                            <span class="font-monospace fw-semibold small text-primary">#{{ $t->ticket_id ?: ('TKT-'.$t->id) }}</span>
                                        </td>
                                        <td>
                                            <span class="fw-semibold text-dark">{{ $t->subject }}</span>
                                        </td>
                                        <td>
                                            <div class="small fw-semibold text-dark">{{ $t->client_name ?: (optional($t->user)->name ?? 'Client') }}</div>
                                            @if(Auth::check() && (Auth::user()->is_admin == 'ADM' || $isAdminOrManager))
                                                <div class="small text-muted">{{ $t->email ?: '-' }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $prioColor = 'secondary';
                                                $prio = strtolower($t->priority ?? 'normal');
                                                if (in_array($prio, ['critical', 'urgent'])) $prioColor = 'danger';
                                                elseif ($prio === 'high') $prioColor = 'warning text-dark';
                                                elseif ($prio === 'normal' || $prio === 'medium') $prioColor = 'info';
                                                else $prioColor = 'success';
                                            @endphp
                                            <span class="badge bg-{{ $prioColor }}">{{ ucfirst($t->priority ?? 'Normal') }}</span>
                                        </td>
                                        <td>
                                            @php
                                                $stColor = 'secondary';
                                                $st = strtolower($t->status ?? 'open');
                                                if (in_array($st, ['closed', 'resolved'])) $stColor = 'success';
                                                elseif (in_array($st, ['in-progress', 'in_progress', 'active'])) $stColor = 'primary';
                                                elseif (in_array($st, ['hold', 'on-hold'])) $stColor = 'warning text-dark';
                                                else $stColor = 'danger';
                                            @endphp
                                            <span class="badge bg-{{ $stColor }}">{{ ucfirst($t->status ?? 'Open') }}</span>
                                        </td>
                                        <td class="small text-muted">{{ $t->created_at ? $t->created_at->format('d M Y, h:i A') : '-' }}</td>
                                        <td class="text-center">
                                            @if(Route::has('ticket.show'))
                                                <a href="{{ route('ticket.show', $t->id) }}" class="btn btn-sm btn-info text-white px-2" title="Open Full Ticket Thread">
                                                    <i class="ri-eye-line me-1"></i> View
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">
                                            <i class="ri-ticket-line fs-1 d-block mb-2 text-muted"></i>
                                            No support tickets assigned to this employee.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $ticket->appends(['tab' => 'ticket'])->links() }}
                    </div>
                </div>

                {{-- ================= TAB 5: WORK TIMESHEETS ================= --}}
                <div class="tab-pane fade" id="timesheet" role="tabpanel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="fw-bold text-dark mb-1"><i class="ri-time-line text-success me-2"></i>Work Timesheets &amp; Tracked Hours</h5>
                            <small class="text-muted">Total recorded working time: <strong class="text-success">{{ $totalTimesheetHours }} Hours</strong></small>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:40px;">#</th>
                                    <th>Date</th>
                                    <th>Task / Item</th>
                                    <th>Project</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th class="text-center">Total Hours</th>
                                    <th>Description / Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($timesheets as $i => $ts)
                                    <tr>
                                        <td class="text-center">{{ $timesheets->firstItem() + $i }}</td>
                                        <td>
                                            <span class="fw-semibold text-dark">
                                                {{ $ts->date ? \Carbon\Carbon::parse($ts->date)->format('d M Y') : ($ts->created_at ? $ts->created_at->format('d M Y') : '-') }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($ts->task)
                                                <span class="fw-semibold text-dark">{{ $ts->task->title }}</span>
                                            @else
                                                <span class="text-muted">{{ $ts->related_to ?: 'General Activity' }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($ts->task && $ts->task->project)
                                                <span class="badge bg-light text-dark border">{{ $ts->task->project->project_name }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>{{ $ts->start_time ?: '-' }}</td>
                                        <td>{{ $ts->end_time ?: '-' }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-success-subtle text-success border px-2 py-1 fw-bold">
                                                {{ $ts->total_time_each ?: '0' }} hrs
                                            </span>
                                        </td>
                                        <td class="small text-muted" style="max-width:280px;">
                                            {{ $ts->description ?: '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">
                                            <i class="ri-history-line fs-1 d-block mb-2 text-muted"></i>
                                            No timesheet records logged yet by this employee.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $timesheets->appends(['tab' => 'timesheet'])->links() }}
                    </div>
                </div>

                {{-- ================= TAB 6: PERFORMANCE & KPI ================= --}}
                @if(isset($employeePerformance))
                <div class="tab-pane fade" id="performance" role="tabpanel">
                    <div class="row g-3 mb-4">
                        <div class="col-md-3 col-6">
                            <div class="card border rounded-3 p-3 text-center bg-light">
                                <div class="small text-muted fw-semibold">Task Completion Rate</div>
                                <h3 class="fw-bold text-primary mb-0 mt-1">{{ $employeePerformance['completion_score'] }}%</h3>
                                <small class="text-muted">{{ $employeePerformance['total_completed'] }}/{{ $employeePerformance['total_assigned'] }} items</small>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card border rounded-3 p-3 text-center bg-light">
                                <div class="small text-muted fw-semibold">On-Time Delivery Rate</div>
                                <h3 class="fw-bold text-success mb-0 mt-1">{{ $employeePerformance['on_time_score'] }}%</h3>
                                <small class="text-muted">On-Time: {{ $employeePerformance['on_time_count'] }} • Late: {{ $employeePerformance['deadline_crossed_count'] }}</small>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card border rounded-3 p-3 text-center bg-light">
                                <div class="small text-muted fw-semibold">Quality &amp; Rejections</div>
                                <h3 class="fw-bold text-info mb-0 mt-1">{{ $employeePerformance['quality_score'] }}%</h3>
                                <small class="text-muted">Client Rejections: {{ $employeePerformance['total_rejections'] }}</small>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card border rounded-3 p-3 text-center bg-light">
                                <div class="small text-muted fw-semibold">Uploaded Deliverables</div>
                                <h3 class="fw-bold text-dark mb-0 mt-1">{{ $employeePerformance['total_uploads'] }}</h3>
                                <small class="text-muted">Assigned Projects: {{ $employeePerformance['total_projects'] }}</small>
                            </div>
                        </div>
                    </div>

                    <div class="card border rounded-3 p-4">
                        <h5 class="mb-3 fw-bold text-dark"><i class="ri-history-line text-primary me-2"></i>Assigned &amp; Previously Worked Projects — Performance &amp; History</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Project</th>
                                        <th>Category</th>
                                        <th>Assignment Status &amp; Tenure</th>
                                        <th>Project Deadline</th>
                                        <th>Completed / Assigned</th>
                                        <th>On-Time</th>
                                        <th>Deadline Crossed</th>
                                        <th>Rejections</th>
                                        <th>Uploads</th>
                                        <th>Project Score</th>
                                        <th>Workspace</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($employeePerformance['projects'] as $pp)
                                        <tr class="{{ $pp['is_project_overdue'] && !empty($pp['is_active_member']) ? 'table-danger' : (empty($pp['is_active_member']) ? 'table-light' : '') }}">
                                            <td class="fw-semibold">{{ $pp['project']->project_name }}</td>
                                            <td><span class="badge {{ $pp['project']->category_badge_class }}">{{ $pp['project']->category_label }}</span></td>
                                            <td>
                                                @if(!empty($pp['is_active_member']))
                                                    <span class="badge bg-success">Active</span>
                                                    @if(!empty($pp['assigned_at']))
                                                        <div class="text-muted" style="font-size:11px;">Since {{ \Carbon\Carbon::parse($pp['assigned_at'])->format('d M Y') }} ({{ $pp['duration_label'] }})</div>
                                                    @endif
                                                @else
                                                    <span class="badge bg-secondary">Previously Assigned</span>
                                                    <div class="text-muted" style="font-size:11px;">
                                                        {{ !empty($pp['assigned_at']) ? \Carbon\Carbon::parse($pp['assigned_at'])->format('d M Y') : '' }}
                                                        → {{ !empty($pp['unassigned_at']) ? \Carbon\Carbon::parse($pp['unassigned_at'])->format('d M Y') : 'Removed' }}
                                                        ({{ $pp['duration_label'] }})
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                {{ $pp['project']->deadline ? \Carbon\Carbon::parse($pp['project']->deadline)->format('d M Y') : '-' }}
                                                @if($pp['is_project_overdue'])
                                                    <div><span class="badge bg-danger">Overdue {{ $pp['project_overdue_days'] }}d</span></div>
                                                @endif
                                            </td>
                                            <td><strong>{{ $pp['completed'] }}</strong> / {{ $pp['assigned'] }}</td>
                                            <td><span class="badge bg-success-subtle text-success">{{ $pp['on_time'] }}</span></td>
                                            <td>
                                                @if($pp['deadline_crossed'] > 0)
                                                    <span class="badge bg-danger">{{ $pp['deadline_crossed'] }}</span>
                                                @else
                                                    <span class="badge bg-success-subtle text-success">0</span>
                                                @endif
                                            </td>
                                            <td>{{ $pp['rejections'] }}</td>
                                            <td>{{ $pp['uploads'] }}</td>
                                            <td style="min-width:140px;">
                                                <div class="d-flex justify-content-between small mb-1">
                                                    <strong class="text-{{ $pp['badge_color'] }}">{{ $pp['score'] }}%</strong>
                                                    <span class="badge bg-{{ $pp['badge_color'] }}">{{ $pp['grade'] }}</span>
                                                </div>
                                                <div class="progress" style="height:6px;">
                                                    <div class="progress-bar bg-{{ $pp['badge_color'] }}" style="width:{{ $pp['score'] }}%"></div>
                                                </div>
                                            </td>
                                            <td>
                                                @if(!empty($pp['is_active_member']) || ($isAdminOrManager ?? false))
                                                    <a href="{{ route('projects.workspace', $pp['project']->id) }}" class="btn btn-sm btn-primary">More Info</a>
                                                @else
                                                    <span class="badge bg-light text-muted border"><i class="ri-lock-line"></i> Unassigned</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="11" class="text-center text-muted py-3">No project history found for this employee yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif

                {{-- ================= TAB 7: CRM LEADS ================= --}}
                <div class="tab-pane fade" id="lead" role="tabpanel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="fw-bold text-dark mb-1"><i class="ri-user-star-line text-purple me-2" style="color:#6f42c1;"></i>Assigned CRM Leads ({{ $totalLeadsCount }})</h5>
                            <small class="text-muted">Prospective client accounts assigned to or generated by this employee.</small>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:40px;">#</th>
                                    <th>Company Name</th>
                                    <th>Contact Name</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Source</th>
                                    <th>Label</th>
                                    <th>City / Country</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lead as $i => $l)
                                    <tr>
                                        <td class="text-center">{{ $lead->firstItem() + $i }}</td>
                                        <td class="fw-semibold text-dark">{{ $l->company_name ?: '-' }}</td>
                                        <td>{{ $l->name ?: '-' }}</td>
                                        <td>{{ $l->phone ?: '-' }}</td>
                                        <td>
                                            <span class="badge bg-primary-subtle text-primary border">
                                                {{ optional($l->status)->status_name ?? '-' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                {{ optional($l->source)->source_name ?? '-' }}
                                            </span>
                                        </td>
                                        <td>{{ optional($l->label)->label_name ?? '-' }}</td>
                                        <td class="small text-muted">{{ $l->city ? ($l->city . ($l->country ? ', ' . $l->country : '')) : ($l->country ?: '-') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">
                                            <i class="ri-user-unfollow-line fs-1 d-block mb-2 text-muted"></i>
                                            No CRM leads found for this employee.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $lead->appends(['tab' => 'lead'])->links() }}
                    </div>
                </div>

                {{-- ================= TAB 8: ACTIVITY TIMELINE (DAY / WEEK / MONTH / YEAR) ================= --}}
                <div class="tab-pane fade" id="activity" role="tabpanel">
                    {{-- Tab Header --}}
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 pb-3 border-bottom">
                        <div>
                            <h5 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                                <i class="ri-history-line text-primary"></i> Employee Activity &amp; Work Audit Trail
                            </h5>
                            <p class="text-muted small mb-0">
                                Real-time software activity log for <strong>{{ $employee->name }}</strong>. Filter and monitor actions Day-wise, Week-wise, Month-wise or Year-wise.
                            </p>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <a id="btnExportActivityCsv" href="{{ route('employees.activities.export', $employee->id) }}?period=day&date={{ now()->format('Y-m-d') }}" class="btn btn-outline-success btn-sm fw-semibold shadow-xs">
                                <i class="ri-file-excel-2-line me-1"></i> Export Log (CSV)
                            </a>
                            <button type="button" class="btn btn-light btn-sm border shadow-xs" onclick="resetActivityFilters()" title="Reset Filters to Today">
                                <i class="ri-refresh-line me-1"></i> Reset
                            </button>
                        </div>
                    </div>

                    {{-- Activity Filter Toolbar Card --}}
                    <div class="card border-0 shadow-sm mb-4" style="background: #f8fafc; border: 1px solid #e2e8f0 !important; border-radius: 12px;">
                        <div class="card-body p-3">
                            <form id="activityFilterForm" onsubmit="event.preventDefault(); applyActivityFilters();">
                                <input type="hidden" id="actFilterPeriod" name="period" value="day">

                                {{-- Row 1: Period Selection Pills --}}
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <span class="small fw-bold text-secondary text-uppercase" style="font-size: 11.5px; letter-spacing: 0.5px;">
                                            <i class="ri-filter-3-line me-1"></i> View Period:
                                        </span>
                                        <div class="btn-group btn-group-sm" role="group" id="activityPeriodPills">
                                            <button type="button" class="btn btn-primary fw-semibold px-3 act-period-btn active" data-period="day" onclick="changePeriodMode('day')">
                                                <i class="ri-calendar-line me-1"></i> Day
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary fw-semibold px-3 act-period-btn" data-period="week" onclick="changePeriodMode('week')">
                                                <i class="ri-calendar-2-line me-1"></i> Week
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary fw-semibold px-3 act-period-btn" data-period="month" onclick="changePeriodMode('month')">
                                                <i class="ri-calendar-todo-line me-1"></i> Month
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary fw-semibold px-3 act-period-btn" data-period="year" onclick="changePeriodMode('year')">
                                                <i class="ri-calendar-event-line me-1"></i> Year
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary fw-semibold px-3 act-period-btn" data-period="all" onclick="changePeriodMode('all')">
                                                <i class="ri-time-line me-1"></i> All Time
                                            </button>
                                        </div>
                                    </div>

                                    <div class="small text-muted" id="activityPeriodDisplayLabel">
                                        <span class="badge bg-white text-dark border px-2 py-1 fw-medium" id="currentPeriodLabelBadge">
                                            {{ $activityStats['period_label'] ?? 'Day: ' . now()->format('d M Y') }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Row 2: Dynamic Date Controls & Sub-Filters --}}
                                <div class="row g-2 align-items-end">
                                    {{-- Dynamic Date Input Container --}}
                                    <div class="col-12 col-md-4">
                                        {{-- 1. Day Mode Input --}}
                                        <div class="period-input-group" id="group-period-day">
                                            <label class="form-label small fw-semibold text-secondary mb-1" style="font-size: 11.5px;">Select Day</label>
                                            <div class="input-group input-group-sm">
                                                <input type="date" id="actFilterDate" class="form-control" value="{{ now()->format('Y-m-d') }}" onchange="applyActivityFilters()">
                                                <button type="button" class="btn btn-outline-secondary" onclick="setQuickDate('today')">Today</button>
                                                <button type="button" class="btn btn-outline-secondary" onclick="setQuickDate('yesterday')">Yesterday</button>
                                            </div>
                                        </div>

                                        {{-- 2. Week Mode Input --}}
                                        <div class="period-input-group d-none" id="group-period-week">
                                            <label class="form-label small fw-semibold text-secondary mb-1" style="font-size: 11.5px;">Select Week</label>
                                            <div class="input-group input-group-sm">
                                                <input type="week" id="actFilterWeek" class="form-control" value="{{ now()->format('Y-\WW') }}" onchange="applyActivityFilters()">
                                                <button type="button" class="btn btn-outline-secondary" onclick="setQuickWeek('this_week')">This Week</button>
                                                <button type="button" class="btn btn-outline-secondary" onclick="setQuickWeek('last_week')">Last Week</button>
                                            </div>
                                        </div>

                                        {{-- 3. Month Mode Input --}}
                                        <div class="period-input-group d-none" id="group-period-month">
                                            <label class="form-label small fw-semibold text-secondary mb-1" style="font-size: 11.5px;">Select Month</label>
                                            <div class="input-group input-group-sm">
                                                <input type="month" id="actFilterMonth" class="form-control" value="{{ now()->format('Y-m') }}" onchange="applyActivityFilters()">
                                                <button type="button" class="btn btn-outline-secondary" onclick="setQuickMonth('this_month')">This Month</button>
                                                <button type="button" class="btn btn-outline-secondary" onclick="setQuickMonth('last_month')">Last Month</button>
                                            </div>
                                        </div>

                                        {{-- 4. Year Mode Input --}}
                                        <div class="period-input-group d-none" id="group-period-year">
                                            <label class="form-label small fw-semibold text-secondary mb-1" style="font-size: 11.5px;">Select Year</label>
                                            <select id="actFilterYear" class="form-select form-select-sm" onchange="applyActivityFilters()">
                                                @php
                                                    $curYear = (int)now()->year;
                                                @endphp
                                                @for($y = $curYear; $y >= $curYear - 5; $y--)
                                                    <option value="{{ $y }}" {{ $y == $curYear ? 'selected' : '' }}>{{ $y }}</option>
                                                @endfor
                                            </select>
                                        </div>

                                        {{-- 5. All Mode Notice --}}
                                        <div class="period-input-group d-none" id="group-period-all">
                                            <label class="form-label small fw-semibold text-secondary mb-1" style="font-size: 11.5px;">All History</label>
                                            <input type="text" class="form-control form-control-sm text-muted bg-white" value="Complete historical log" readonly>
                                        </div>
                                    </div>

                                    {{-- Module Filter --}}
                                    <div class="col-6 col-md-2">
                                        <label class="form-label small fw-semibold text-secondary mb-1" style="font-size: 11.5px;">Module</label>
                                        <select id="actFilterModule" class="form-select form-select-sm" onchange="applyActivityFilters()">
                                            <option value="all">All Modules</option>
                                            <option value="tasks">Tasks &amp; Sprints</option>
                                            <option value="projects">Projects</option>
                                            <option value="timesheets">Timesheets</option>
                                            <option value="tickets">Support Tickets</option>
                                            <option value="leads">CRM Leads</option>
                                            <option value="meetings">Meetings</option>
                                            <option value="clients">Clients</option>
                                            <option value="departments">Departments</option>
                                            <option value="companies">Companies</option>
                                        </select>
                                    </div>

                                    {{-- Action Type Filter --}}
                                    <div class="col-6 col-md-2">
                                        <label class="form-label small fw-semibold text-secondary mb-1" style="font-size: 11.5px;">Action Type</label>
                                        <select id="actFilterOperation" class="form-select form-select-sm" onchange="applyActivityFilters()">
                                            <option value="all">All Actions</option>
                                            <option value="status">Status Changes</option>
                                            <option value="create">Creates (New)</option>
                                            <option value="update">Edits &amp; Updates</option>
                                            <option value="delete">Deletions</option>
                                            <option value="assign">Assignments</option>
                                        </select>
                                    </div>

                                    {{-- Search Input --}}
                                    <div class="col-12 col-md-3">
                                        <label class="form-label small fw-semibold text-secondary mb-1" style="font-size: 11.5px;">Search Keywords</label>
                                        <div class="input-group input-group-sm">
                                            <input type="text" id="actFilterSearch" class="form-control" placeholder="Search remark, note..." onkeydown="if(event.key==='Enter') applyActivityFilters();">
                                            <button class="btn btn-primary" type="button" onclick="applyActivityFilters()" title="Search">
                                                <i class="ri-search-line"></i>
                                            </button>
                                        </div>
                                    </div>

                                    {{-- Reset Button --}}
                                    <div class="col-12 col-md-1">
                                        <button type="button" class="btn btn-light btn-sm border w-100" onclick="resetActivityFilters()" title="Reset All Filters">
                                            <i class="ri-refresh-line"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Dynamic Period KPI Stat Cards --}}
                    <div class="row g-3 mb-4">
                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-white rounded-3 border shadow-xs">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <span class="text-muted small fw-semibold text-uppercase" style="font-size: 11px;">Actions in Period</span>
                                    <i class="ri-flashlight-line text-primary fs-5"></i>
                                </div>
                                <h3 class="fw-bold text-dark mb-0" id="actStatTotal">{{ $activityStats['total'] ?? 0 }}</h3>
                                <small class="text-muted" style="font-size: 11px;">Filtered actions</small>
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-white rounded-3 border shadow-xs">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <span class="text-muted small fw-semibold text-uppercase" style="font-size: 11px;">Task Operations</span>
                                    <i class="ri-task-line text-warning fs-5"></i>
                                </div>
                                <h3 class="fw-bold text-warning-emphasis mb-0" id="actStatTasks">{{ $activityStats['task_ops'] ?? 0 }}</h3>
                                <small class="text-muted" style="font-size: 11px;">Task actions</small>
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-white rounded-3 border shadow-xs">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <span class="text-muted small fw-semibold text-uppercase" style="font-size: 11px;">Status Transitions</span>
                                    <i class="ri-arrow-left-right-line text-success fs-5"></i>
                                </div>
                                <h3 class="fw-bold text-success mb-0" id="actStatStatus">{{ $activityStats['status_changes'] ?? 0 }}</h3>
                                <small class="text-muted" style="font-size: 11px;">Status updates</small>
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-white rounded-3 border shadow-xs">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <span class="text-muted small fw-semibold text-uppercase" style="font-size: 11px;">Timesheets &amp; Other</span>
                                    <i class="ri-pie-chart-line text-info fs-5"></i>
                                </div>
                                <h3 class="fw-bold text-info mb-0" id="actStatOthers">{{ ($activityStats['timesheets'] ?? 0) + ($activityStats['others'] ?? 0) }}</h3>
                                <small class="text-muted" style="font-size: 11px;">Timesheets, projects &amp; more</small>
                            </div>
                        </div>
                    </div>

                    {{-- Activity Timeline Container --}}
                    <div class="position-relative">
                        <div id="activityLoadingSpinner" class="d-none position-absolute top-0 start-0 w-100 h-100 bg-white bg-opacity-75 d-flex align-items-center justify-content-center" style="z-index: 10; min-height: 200px;">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading activities...</span>
                            </div>
                        </div>

                        <div id="activityTimelineContainer">
                            @include('Employee.partials.activity_timeline', ['activities' => $activities, 'employee' => $employee])
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

@endsection

@section('script')
<script>
function switchTab(selector) {
    const btn = document.querySelector(`[data-bs-target="${selector}"]`);
    if (btn) {
        new bootstrap.Tab(btn).show();
        window.location.hash = selector;
    }
}

// Activity Filters JavaScript
function changePeriodMode(mode) {
    const periodInput = document.getElementById('actFilterPeriod');
    if (!periodInput) return;
    periodInput.value = mode;

    // Toggle active pill button
    const pills = document.querySelectorAll('#activityPeriodPills .act-period-btn');
    pills.forEach(btn => {
        if (btn.getAttribute('data-period') === mode) {
            btn.classList.remove('btn-outline-secondary');
            btn.classList.add('btn-primary', 'active');
        } else {
            btn.classList.remove('btn-primary', 'active');
            btn.classList.add('btn-outline-secondary');
        }
    });

    // Toggle dynamic input groups
    const groups = ['day', 'week', 'month', 'year', 'all'];
    groups.forEach(g => {
        const el = document.getElementById('group-period-' + g);
        if (el) {
            if (g === mode) {
                el.classList.remove('d-none');
            } else {
                el.classList.add('d-none');
            }
        }
    });

    applyActivityFilters();
}

function setQuickDate(type) {
    const dateInput = document.getElementById('actFilterDate');
    const d = new Date();
    if (type === 'yesterday') {
        d.setDate(d.getDate() - 1);
    }
    const year = d.getFullYear();
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    dateInput.value = `${year}-${month}-${day}`;
    applyActivityFilters();
}

function setQuickWeek(type) {
    const weekInput = document.getElementById('actFilterWeek');
    const d = new Date();
    if (type === 'last_week') {
        d.setDate(d.getDate() - 7);
    }
    const target = new Date(d.valueOf());
    const dayNr = (d.getDay() + 6) % 7;
    target.setDate(target.getDate() - dayNr + 3);
    const firstThursday = target.valueOf();
    target.setMonth(0, 1);
    if (target.getDay() !== 4) {
        target.setMonth(0, 1 + ((4 - target.getDay()) + 7) % 7);
    }
    const weekNo = 1 + Math.ceil((firstThursday - target) / 604800000);
    const year = d.getFullYear();
    weekInput.value = `${year}-W${String(weekNo).padStart(2, '0')}`;
    applyActivityFilters();
}

function setQuickMonth(type) {
    const monthInput = document.getElementById('actFilterMonth');
    const d = new Date();
    if (type === 'last_month') {
        d.setMonth(d.getMonth() - 1);
    }
    const year = d.getFullYear();
    const month = String(d.getMonth() + 1).padStart(2, '0');
    monthInput.value = `${year}-${month}`;
    applyActivityFilters();
}

function resetActivityFilters() {
    const searchInput = document.getElementById('actFilterSearch');
    if (searchInput) searchInput.value = '';
    const moduleSelect = document.getElementById('actFilterModule');
    if (moduleSelect) moduleSelect.value = 'all';
    const opSelect = document.getElementById('actFilterOperation');
    if (opSelect) opSelect.value = 'all';

    const d = new Date();
    const year = d.getFullYear();
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    const dateInput = document.getElementById('actFilterDate');
    if (dateInput) dateInput.value = `${year}-${month}-${day}`;

    changePeriodMode('day');
}

function applyActivityFilters(targetUrl = null) {
    const spinner = document.getElementById('activityLoadingSpinner');
    if (spinner) spinner.classList.remove('d-none');

    const period = document.getElementById('actFilterPeriod').value;
    const moduleVal = document.getElementById('actFilterModule').value;
    const opVal = document.getElementById('actFilterOperation').value;
    const searchVal = document.getElementById('actFilterSearch').value;

    const params = new URLSearchParams();
    params.set('period', period);
    if (moduleVal !== 'all') params.set('module', moduleVal);
    if (opVal !== 'all') params.set('operation', opVal);
    if (searchVal.trim() !== '') params.set('search', searchVal.trim());

    if (period === 'day') {
        params.set('date', document.getElementById('actFilterDate').value);
    } else if (period === 'week') {
        params.set('week', document.getElementById('actFilterWeek').value);
    } else if (period === 'month') {
        params.set('month', document.getElementById('actFilterMonth').value);
    } else if (period === 'year') {
        params.set('year', document.getElementById('actFilterYear').value);
    }

    // Update Export CSV button href
    const exportBtn = document.getElementById('btnExportActivityCsv');
    if (exportBtn) {
        const baseUrl = "{{ route('employees.activities.export', $employee->id) }}";
        exportBtn.href = `${baseUrl}?${params.toString()}`;
    }

    let fetchUrl = targetUrl;
    if (!fetchUrl) {
        fetchUrl = "{{ route('employees.activities', $employee->id) }}?" + params.toString();
    }

    fetch(fetchUrl, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (spinner) spinner.classList.add('d-none');
        if (data.status) {
            const container = document.getElementById('activityTimelineContainer');
            if (container) container.innerHTML = data.html;

            // Update Stats
            if (data.stats) {
                if (document.getElementById('actStatTotal')) document.getElementById('actStatTotal').textContent = data.stats.total;
                if (document.getElementById('actStatTasks')) document.getElementById('actStatTasks').textContent = data.stats.task_ops;
                if (document.getElementById('actStatStatus')) document.getElementById('actStatStatus').textContent = data.stats.status_changes;
                if (document.getElementById('actStatOthers')) document.getElementById('actStatOthers').textContent = (data.stats.timesheets || 0) + (data.stats.others || 0);
                if (document.getElementById('currentPeriodLabelBadge')) document.getElementById('currentPeriodLabelBadge').textContent = data.stats.period_label;
            }

            // Bind click handlers to newly loaded pagination links
            bindActivityPagination();
        }
    })
    .catch(err => {
        if (spinner) spinner.classList.add('d-none');
        console.error('Error fetching activities:', err);
    });
}

function bindActivityPagination() {
    const container = document.getElementById('activityTimelineContainer');
    if (!container) return;

    const links = container.querySelectorAll('.activity-pagination a');
    links.forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            if (href) {
                applyActivityFilters(href);
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', function () {
    // 1. Copy Employee Code Helper
    const copyBtn = document.getElementById('btnCopyEmpCode');
    if (copyBtn) {
        copyBtn.addEventListener('click', function () {
            const code = this.getAttribute('data-code');
            if (navigator.clipboard) {
                navigator.clipboard.writeText(code).then(() => {
                    const originalHtml = copyBtn.innerHTML;
                    copyBtn.innerHTML = '<i class="ri-check-line text-success me-1"></i>Copied!';
                    setTimeout(() => { copyBtn.innerHTML = originalHtml; }, 2000);
                });
            }
        });
    }

    // 2. URL Hash & Pagination Auto-tab activator
    const params = new URLSearchParams(window.location.search);
    let targetTab = null;

    if (window.location.hash) {
        targetTab = window.location.hash;
    } else if (params.has('tab')) {
        targetTab = '#' + params.get('tab');
    } else if (params.has('project_page')) {
        targetTab = '#project';
    } else if (params.has('task_page')) {
        targetTab = '#task';
    } else if (params.has('ticket_page')) {
        targetTab = '#ticket';
    } else if (params.has('timesheet_page')) {
        targetTab = '#timesheet';
    } else if (params.has('lead_page')) {
        targetTab = '#lead';
    } else if (params.has('activity_page')) {
        targetTab = '#activity';
    }

    if (targetTab) {
        const btn = document.querySelector(`[data-bs-target="${targetTab}"]`);
        if (btn) {
            new bootstrap.Tab(btn).show();
        }
    }

    // Keep URL hash updated when switching tabs
    const tabButtons = document.querySelectorAll('#empTab button[data-bs-toggle="tab"]');
    tabButtons.forEach(btn => {
        btn.addEventListener('shown.bs.tab', function (e) {
            const target = e.target.getAttribute('data-bs-target');
            if (history.replaceState) {
                history.replaceState(null, null, target);
            } else {
                window.location.hash = target;
            }
        });
    });

    // 3. Bind Initial Activity Pagination
    bindActivityPagination();
});
</script>
@endsection
