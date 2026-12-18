@extends('layouts.app')

@section('title', 'My Profile - ' . $user->name)

@section('css')
<style>
    .profile-hero-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
        position: relative;
        overflow: hidden;
    }
    .profile-hero-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #3b82f6, #6366f1, #8b5cf6, #ec4899);
    }
    .profile-avatar-wrapper {
        position: relative;
        display: inline-block;
    }
    .profile-avatar-wrapper .status-dot {
        position: absolute;
        bottom: 4px;
        right: 4px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background-color: #10b981;
        border: 3px solid #ffffff;
    }
    .profile-code-pill {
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
    .profile-code-pill:hover {
        background: #e2e8f0;
        color: #0f172a;
    }
    .profile-kpi-card {
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        background: #ffffff;
        cursor: pointer;
    }
    .profile-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
    }
    /* ===== Navigation Tabs - High Contrast & Visibility ===== */
    .nav-tabs-profile {
        border-bottom: 2px solid #e2e8f0 !important;
        gap: 6px !important;
        padding-bottom: 8px !important;
    }
    .nav-tabs-profile .nav-link {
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
    .nav-tabs-profile .nav-link i {
        color: #64748b !important;
        font-size: 15px !important;
        transition: color 0.2s ease !important;
    }
    .nav-tabs-profile .nav-link:hover {
        background-color: #e2e8f0 !important;
        color: #0f172a !important;
        border-color: #94a3b8 !important;
    }
    .nav-tabs-profile .nav-link:hover i {
        color: #2563eb !important;
    }

    /* SELECTED / ACTIVE TAB: BOLD WHITE TEXT ON VIBRANT BLUE */
    .nav-tabs-profile .nav-link.active {
        background: #2563eb !important;
        color: #ffffff !important;
        border-color: #2563eb !important;
        font-weight: 700 !important;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.28) !important;
        transform: translateY(-1px) !important;
    }
    .nav-tabs-profile .nav-link.active i {
        color: #ffffff !important;
    }
    .nav-tabs-profile .nav-link.active .badge {
        background-color: rgba(255, 255, 255, 0.25) !important;
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.4) !important;
        font-weight: 700 !important;
    }
    .detail-item {
        padding: 11px 0;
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
    .form-label-custom {
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 6px;
    }
    @media print {
        .no-print { display: none !important; }
        .tab-pane { display: block !important; opacity: 1 !important; }
    }
</style>
@endsection

@php
$user = Auth::user();
$img = asset('assets/images/dummy-user.png');

if ($user->image) {
    if (file_exists(public_path('uploads/employees/' . $user->image))) {
        $img = asset('uploads/employees/' . $user->image);
    } elseif (file_exists(public_path($user->image))) {
        $img = asset($user->image);
    }
}
@endphp

@section('content')

@component('components.breadcrumb')
@slot('li_1') Account @endslot
@slot('title') My Profile &amp; Workspace Dashboard @endslot
@endcomponent

<div class="container-fluid px-0">

    {{-- ================= FEEDBACK ALERTS ================= --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm no-print mb-3" role="alert">
            <i class="ri-checkbox-circle-fill me-2 fs-5 align-middle"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm no-print mb-3" role="alert">
            <i class="ri-error-warning-fill me-2 fs-5 align-middle"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm no-print mb-3" role="alert">
            <div class="fw-bold mb-1"><i class="ri-error-warning-line me-1"></i> Please check the following errors:</div>
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ================= HERO PROFILE CARD ================= --}}
    <div class="profile-hero-card p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            
            {{-- Left Side: Avatar, Name, Role, Quick Contacts --}}
            <div class="d-flex align-items-center gap-3">
                <div class="profile-avatar-wrapper flex-shrink-0">
                    <img src="{{ $img }}"
                         alt="{{ $user->name }}"
                         class="rounded-circle border shadow-sm"
                         width="95" height="95"
                         style="object-fit:cover;">
                    <span class="status-dot" title="Active &amp; Online"></span>
                </div>

                <div>
                    <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                        <h3 class="mb-0 fw-bold text-dark">{{ $user->name }}</h3>
                        <span class="profile-code-pill" id="btnCopyUserCode" title="Click to copy employee code" data-code="{{ $user->employee_code ?: ('USR-'.str_pad($user->id, 5, '0', STR_PAD_LEFT)) }}">
                            <i class="ri-file-copy-line me-1"></i>{{ $user->employee_code ?: ('USR-'.str_pad($user->id, 5, '0', STR_PAD_LEFT)) }}
                        </span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                            <i class="ri-checkbox-circle-line me-1"></i>Active Account
                        </span>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 fw-semibold">
                            <i class="ri-shield-user-line me-1"></i>
                            {{ $user->is_admin == 'ADM' ? 'Super Administrator' : (optional($user->role)->role_name ?? 'Team Member') }}
                        </span>
                        @if($user->department)
                        <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1 fw-semibold">
                            <i class="ri-building-line me-1"></i>{{ $user->department->dept_name }}
                        </span>
                        @endif
                        @if($user->joining_date)
                        <span class="badge bg-light text-muted border px-2 py-1">
                            <i class="ri-calendar-event-line me-1"></i>Joined {{ \Carbon\Carbon::parse($user->joining_date)->format('d M Y') }}
                        </span>
                        @endif
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3 text-muted small">
                        <span><i class="ri-mail-line text-primary me-1"></i>{{ $user->email }}</span>
                        @if($user->mobile_no)
                            <span><i class="ri-phone-line text-success me-1"></i>{{ $user->mobile_no }}</span>
                        @endif
                        @if($user->address)
                            <span><i class="ri-map-pin-line text-danger me-1"></i>{{ $user->address }}</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Right Side: Quick Action Buttons --}}
            <div class="d-flex flex-wrap align-items-center gap-2 no-print">
                <button type="button" class="btn btn-primary btn-sm px-3 fw-semibold shadow-sm" onclick="switchProfileTab('#edit-profile')">
                    <i class="ri-pencil-line me-1"></i> Edit Profile
                </button>

                <button type="button" class="btn btn-outline-secondary btn-sm px-3 fw-semibold" onclick="switchProfileTab('#security')">
                    <i class="ri-lock-password-line me-1"></i> Change Password
                </button>

                <button type="button" class="btn btn-light btn-sm border px-3" onclick="window.print()" title="Print / PDF Profile">
                    <i class="ri-printer-line me-1"></i> Print
                </button>
            </div>

        </div>
    </div>

    {{-- ================= 5 KPI STAT CARDS ================= --}}
    <div class="row g-3 mb-4">
        {{-- 1. Projects --}}
        <div class="col-6 col-md">
            <div class="card profile-kpi-card shadow-sm h-100 p-3" onclick="switchProfileTab('#project')">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold text-uppercase" style="font-size:11px;">Projects</span>
                    <div class="rounded-3 p-2 bg-primary-subtle text-primary fs-4"><i class="ri-folder-shared-line"></i></div>
                </div>
                <h3 class="fw-bold text-dark mb-0">{{ $totalProjectsCount }}</h3>
                <small class="text-muted" style="font-size:11px;">Authored &amp; Assigned</small>
            </div>
        </div>

        {{-- 2. Tasks --}}
        <div class="col-6 col-md">
            <div class="card profile-kpi-card shadow-sm h-100 p-3" onclick="switchProfileTab('#task')">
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
            <div class="card profile-kpi-card shadow-sm h-100 p-3" onclick="switchProfileTab('#ticket')">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold text-uppercase" style="font-size:11px;">Support Tickets</span>
                    <div class="rounded-3 p-2 bg-info-subtle text-info fs-4"><i class="ri-customer-service-2-line"></i></div>
                </div>
                <h3 class="fw-bold text-dark mb-0">{{ $totalTicketsCount }}</h3>
                <small class="text-muted" style="font-size:11px;">
                    <span class="text-success fw-bold">{{ $resolvedTicketsCount }} Solved</span> • 
                    <span class="text-danger fw-bold">{{ $openTicketsCount }} Open</span>
                </small>
            </div>
        </div>

        {{-- 4. Work Logged --}}
        <div class="col-6 col-md">
            <div class="card profile-kpi-card shadow-sm h-100 p-3" onclick="switchProfileTab('#timesheet')">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold text-uppercase" style="font-size:11px;">Logged Time</span>
                    <div class="rounded-3 p-2 bg-success-subtle text-success fs-4"><i class="ri-time-line"></i></div>
                </div>
                <h3 class="fw-bold text-success mb-0">{{ $totalTimesheetHours }} <span class="fs-6 fw-normal">hrs</span></h3>
                <small class="text-muted" style="font-size:11px;">Timesheets tracked</small>
            </div>
        </div>

        {{-- 5. Leads --}}
        <div class="col-6 col-md">
            <div class="card profile-kpi-card shadow-sm h-100 p-3" onclick="switchProfileTab('#lead')">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold text-uppercase" style="font-size:11px;">CRM Leads</span>
                    <div class="rounded-3 p-2 bg-purple bg-opacity-10 text-purple fs-4" style="color:#6f42c1;"><i class="ri-user-star-line"></i></div>
                </div>
                <h3 class="fw-bold text-dark mb-0">{{ $totalLeadsCount }}</h3>
                <small class="text-muted" style="font-size:11px;">Owned / Created</small>
            </div>
        </div>
    </div>

    {{-- ================= NAVIGATION TABS ================= --}}
    <div class="card shadow-sm border-0 mb-4" style="border-radius:14px;">
        <div class="card-header bg-white border-0 pt-3 px-4 pb-0">
            <ul class="nav nav-tabs nav-tabs-profile" id="profileTab" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab">
                        <i class="ri-user-3-line me-1"></i> Overview &amp; Details
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="edit-profile-tab" data-bs-toggle="tab" data-bs-target="#edit-profile" type="button" role="tab">
                        <i class="ri-pencil-line me-1"></i> Edit Profile
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab">
                        <i class="ri-lock-password-line me-1"></i> Security &amp; Password
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="project-tab" data-bs-toggle="tab" data-bs-target="#project" type="button" role="tab">
                        <i class="ri-folder-shared-line me-1"></i> My Projects
                        <span class="badge bg-primary-subtle text-primary ms-1">{{ $totalProjectsCount }}</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="task-tab" data-bs-toggle="tab" data-bs-target="#task" type="button" role="tab">
                        <i class="ri-task-line me-1"></i> My Tasks
                        <span class="badge bg-warning-subtle text-warning-emphasis ms-1">{{ $totalTasksCount }}</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="ticket-tab" data-bs-toggle="tab" data-bs-target="#ticket" type="button" role="tab">
                        <i class="ri-customer-service-2-line me-1"></i> My Tickets
                        <span class="badge bg-info-subtle text-info ms-1">{{ $totalTicketsCount }}</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="timesheet-tab" data-bs-toggle="tab" data-bs-target="#timesheet" type="button" role="tab">
                        <i class="ri-time-line me-1"></i> Timesheets
                        <span class="badge bg-success-subtle text-success ms-1">{{ $totalTimesheetHours }}h</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="lead-tab" data-bs-toggle="tab" data-bs-target="#lead" type="button" role="tab">
                        <i class="ri-user-star-line me-1"></i> Leads
                        <span class="badge bg-secondary-subtle text-dark ms-1">{{ $totalLeadsCount }}</span>
                    </button>
                </li>
            </ul>
        </div>

        <div class="card-body p-4">
            <div class="tab-content" id="profileTabContent">

                {{-- ================= TAB 1: OVERVIEW & DETAILS ================= --}}
                <div class="tab-pane fade show active" id="overview" role="tabpanel">
                    <div class="row g-4">
                        {{-- Left Column: Official Profile Details --}}
                        <div class="col-lg-6 col-12">
                            <div class="card border rounded-3 p-4 h-100 bg-light-subtle">
                                <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom d-flex align-items-center justify-content-between">
                                    <span><i class="ri-profile-line text-primary me-2"></i>Personal &amp; Account Details</span>
                                    <span class="badge bg-light text-muted border">Verified User</span>
                                </h5>

                                <div class="detail-item d-flex justify-content-between align-items-center">
                                    <span class="detail-label"><i class="ri-barcode-line me-1 text-muted"></i> Account / Employee Code</span>
                                    <span class="detail-value text-primary font-monospace">{{ $user->employee_code ?: ('USR-'.str_pad($user->id, 5, '0', STR_PAD_LEFT)) }}</span>
                                </div>

                                <div class="detail-item d-flex justify-content-between align-items-center">
                                    <span class="detail-label"><i class="ri-user-line me-1 text-muted"></i> Full Name</span>
                                    <span class="detail-value">{{ $user->name }}</span>
                                </div>

                                <div class="detail-item d-flex justify-content-between align-items-center">
                                    <span class="detail-label"><i class="ri-mail-line me-1 text-muted"></i> Email Address</span>
                                    <span class="detail-value"><a href="mailto:{{ $user->email }}" class="text-decoration-none">{{ $user->email }}</a></span>
                                </div>

                                <div class="detail-item d-flex justify-content-between align-items-center">
                                    <span class="detail-label"><i class="ri-phone-line me-1 text-muted"></i> Mobile Number</span>
                                    <span class="detail-value">{{ $user->mobile_no ?: 'Not Provided' }}</span>
                                </div>

                                <div class="detail-item d-flex justify-content-between align-items-center">
                                    <span class="detail-label"><i class="ri-women-line me-1 text-muted"></i> Gender</span>
                                    <span class="detail-value">{{ $user->gender ?: 'Not Specified' }}</span>
                                </div>

                                <div class="detail-item d-flex justify-content-between align-items-center">
                                    <span class="detail-label"><i class="ri-shield-user-line me-1 text-muted"></i> User Role</span>
                                    <span class="detail-value">
                                        <span class="badge bg-primary-subtle text-primary border">
                                            {{ $user->is_admin == 'ADM' ? 'Super Administrator' : (optional($user->role)->role_name ?? 'Team Member') }}
                                        </span>
                                    </span>
                                </div>

                                @if($user->department)
                                <div class="detail-item d-flex justify-content-between align-items-center">
                                    <span class="detail-label"><i class="ri-building-line me-1 text-muted"></i> Department</span>
                                    <span class="detail-value"><span class="badge bg-info-subtle text-info border">{{ $user->department->dept_name }}</span></span>
                                </div>
                                @endif

                                <div class="detail-item d-flex justify-content-between align-items-center">
                                    <span class="detail-label"><i class="ri-map-pin-line me-1 text-muted"></i> Address</span>
                                    <span class="detail-value text-end">{{ $user->address ?: 'Not Provided' }}</span>
                                </div>

                                <div class="detail-item d-flex justify-content-between align-items-center">
                                    <span class="detail-label"><i class="ri-time-line me-1 text-muted"></i> Member Since</span>
                                    <span class="detail-value">{{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Right Column: Bio & Productivity Health --}}
                        <div class="col-lg-6 col-12">
                            <div class="card border rounded-3 p-4 mb-4 bg-light-subtle">
                                <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom d-flex align-items-center justify-content-between">
                                    <span><i class="ri-file-text-line text-success me-2"></i>About Me / Bio</span>
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="switchProfileTab('#edit-profile')">
                                        <i class="ri-pencil-line me-1"></i> Edit
                                    </button>
                                </h5>

                                @if(!empty($user->bio))
                                    <div class="text-muted leading-relaxed" style="line-height:1.7; font-size:14px;">
                                        {!! nl2br(e($user->bio)) !!}
                                    </div>
                                @else
                                    <div class="text-center py-4 text-muted">
                                        <i class="ri-chat-voice-line fs-2 text-muted mb-2 d-block"></i>
                                        <p class="mb-0">Tell your team about yourself, your role, and your expertise.</p>
                                        <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="switchProfileTab('#edit-profile')">
                                            <i class="ri-add-line me-1"></i> Add Bio Information
                                        </button>
                                    </div>
                                @endif
                            </div>

                            {{-- Work Health & Delivery Card --}}
                            <div class="card border rounded-3 p-4 bg-light-subtle">
                                <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom">
                                    <i class="ri-pie-chart-2-line text-info me-2"></i>Productivity &amp; Delivery Health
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
                                        <i class="ri-time-line me-1"></i>Total Tracked Working Hours:
                                    </div>
                                    <div class="fw-bold text-success fs-6">{{ $totalTimesheetHours }} Hours</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ================= TAB 2: EDIT PROFILE ================= --}}
                <div class="tab-pane fade" id="edit-profile" role="tabpanel">
                    <div class="row justify-content-center">
                        <div class="col-lg-9 col-12">
                            <div class="card border rounded-3 p-4">
                                <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom">
                                    <i class="ri-edit-2-line text-primary me-2"></i>Update Personal Details &amp; Profile Picture
                                </h5>

                                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="row g-3">
                                        {{-- Profile Picture Uploader with Live Preview --}}
                                        <div class="col-12 mb-2">
                                            <label class="form-label-custom d-block">Profile Picture</label>
                                            <div class="d-flex align-items-center gap-3">
                                                <img id="avatarPreview" src="{{ $img }}" class="rounded-circle border shadow-sm" width="75" height="75" style="object-fit:cover;">
                                                <div>
                                                    <input type="file" name="image" id="avatarInput" class="form-control form-control-sm" accept="image/jpeg,image/png,image/jpg,image/gif">
                                                    <small class="text-muted">Recommended: Square format (JPG/PNG, Max 2MB).</small>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-12">
                                            <label class="form-label-custom">Full Name <span class="text-danger">*</span></label>
                                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                                        </div>

                                        <div class="col-md-6 col-12">
                                            <label class="form-label-custom">Email Address <span class="text-danger">*</span></label>
                                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                                        </div>

                                        <div class="col-md-6 col-12">
                                            <label class="form-label-custom">Mobile Number</label>
                                            <input type="text" name="mobile_no" class="form-control" value="{{ old('mobile_no', $user->mobile_no) }}" placeholder="e.g. 9876543210">
                                        </div>

                                        <div class="col-md-6 col-12">
                                            <label class="form-label-custom">Gender</label>
                                            <select name="gender" class="form-select">
                                                <option value="">Select Gender</option>
                                                <option value="Male" {{ old('gender', $user->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                                <option value="Female" {{ old('gender', $user->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                                <option value="Other" {{ old('gender', $user->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                                            </select>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label-custom">Address / Location</label>
                                            <input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}" placeholder="City, State, Country">
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label-custom">Professional Bio / About Me</label>
                                            <textarea name="bio" rows="4" class="form-control" placeholder="Write a short summary about your background, experience, and responsibilities...">{{ old('bio', $user->bio) }}</textarea>
                                        </div>

                                        <div class="col-12 text-end pt-3 border-top">
                                            <button type="submit" class="btn btn-primary px-4 fw-semibold shadow-sm">
                                                <i class="ri-save-line me-1"></i> Save Changes
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ================= TAB 3: SECURITY & PASSWORD ================= --}}
                <div class="tab-pane fade" id="security" role="tabpanel">
                    <div class="row justify-content-center">
                        <div class="col-lg-7 col-12">
                            <div class="card border rounded-3 p-4">
                                <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom">
                                    <i class="ri-shield-keyhole-line text-warning me-2"></i>Change Password &amp; Account Security
                                </h5>

                                <form action="{{ route('profile.change-password') }}" method="POST">
                                    @csrf

                                    <div class="alert alert-info border-0 rounded-3 mb-3 small">
                                        <i class="ri-information-line me-1"></i>
                                        Ensure your new password contains at least <strong>6 characters</strong> with a mix of letters and numbers for maximum security.
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label-custom">Current Password <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="password" name="current_password" id="current_password" class="form-control" required placeholder="Enter current password">
                                            <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('current_password')">
                                                <i class="ri-eye-line"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label-custom">New Password <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="password" name="new_password" id="new_password" class="form-control" required placeholder="Minimum 6 characters">
                                            <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('new_password')">
                                                <i class="ri-eye-line"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label-custom">Confirm New Password <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control" required placeholder="Re-type new password">
                                            <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('new_password_confirmation')">
                                                <i class="ri-eye-line"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="text-end pt-3 border-top">
                                        <button type="submit" class="btn btn-warning text-dark px-4 fw-semibold shadow-sm">
                                            <i class="ri-lock-2-line me-1"></i> Update Password
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ================= TAB 4: MY PROJECTS ================= --}}
                <div class="tab-pane fade" id="project" role="tabpanel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="fw-bold text-dark mb-1"><i class="ri-folder-shared-line text-primary me-2"></i>My Projects ({{ $totalProjectsCount }})</h5>
                            <small class="text-muted">Projects where you are the author or designated as an active team contributor.</small>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:40px;">#</th>
                                    <th>Project Name</th>
                                    <th>Category / Type</th>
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
                                            No projects associated with your account yet.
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

                {{-- ================= TAB 5: MY TASKS ================= --}}
                <div class="tab-pane fade" id="task" role="tabpanel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="fw-bold text-dark mb-1"><i class="ri-task-line text-warning me-2"></i>My Tasks &amp; Milestones ({{ $totalTasksCount }})</h5>
                            <small class="text-muted">Tasks assigned to you or authored by you.</small>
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
                                @forelse($tasks as $i => $t)
                                    <tr>
                                        <td class="text-center">{{ $tasks->firstItem() + $i }}</td>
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
                                            No tasks assigned to your account.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $tasks->appends(['tab' => 'task'])->links() }}
                    </div>
                </div>

                {{-- ================= TAB 6: MY SUPPORT TICKETS ================= --}}
                <div class="tab-pane fade" id="ticket" role="tabpanel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="fw-bold text-dark mb-1"><i class="ri-customer-service-2-line text-info me-2"></i>My Support Tickets ({{ $totalTicketsCount }})</h5>
                            <small class="text-muted">Support tickets handled by you or raised from your account.</small>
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
                                @forelse($tickets as $i => $t)
                                    <tr>
                                        <td class="text-center">{{ $tickets->firstItem() + $i }}</td>
                                        <td>
                                            <span class="font-monospace fw-semibold small text-primary">#{{ $t->ticket_id ?: ('TKT-'.$t->id) }}</span>
                                        </td>
                                        <td>
                                            <span class="fw-semibold text-dark">{{ $t->subject }}</span>
                                        </td>
                                        <td>
                                            <div class="small fw-semibold text-dark">{{ $t->client_name ?: (optional($t->user)->name ?? 'Client') }}</div>
                                            <div class="small text-muted">{{ $t->email ?: '-' }}</div>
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
                                            No support tickets assigned to or raised by you.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $tickets->appends(['tab' => 'ticket'])->links() }}
                    </div>
                </div>

                {{-- ================= TAB 7: TIMESHEETS ================= --}}
                <div class="tab-pane fade" id="timesheet" role="tabpanel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="fw-bold text-dark mb-1"><i class="ri-time-line text-success me-2"></i>My Work Timesheets</h5>
                            <small class="text-muted">Total logged work hours: <strong class="text-success">{{ $totalTimesheetHours }} Hours</strong></small>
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
                                                <span class="text-muted">{{ $ts->related_to ?: 'General Work' }}</span>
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
                                            No timesheets recorded under your account.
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

                {{-- ================= TAB 8: CRM LEADS ================= --}}
                <div class="tab-pane fade" id="lead" role="tabpanel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="fw-bold text-dark mb-1"><i class="ri-user-star-line text-purple me-2" style="color:#6f42c1;"></i>My CRM Leads ({{ $totalLeadsCount }})</h5>
                            <small class="text-muted">Prospective leads created or managed by your account.</small>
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
                                @forelse($leads as $i => $l)
                                    <tr>
                                        <td class="text-center">{{ $leads->firstItem() + $i }}</td>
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
                                            No CRM leads found under your account.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $leads->appends(['tab' => 'lead'])->links() }}
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

@endsection

@section('script')
<script>
function switchProfileTab(selector) {
    const btn = document.querySelector(`[data-bs-target="${selector}"]`);
    if (btn) {
        new bootstrap.Tab(btn).show();
        window.location.hash = selector;
    }
}

function togglePasswordVisibility(inputId) {
    const input = document.getElementById(inputId);
    if (!input) return;
    if (input.type === 'password') {
        input.type = 'text';
    } else {
        input.type = 'password';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    // 1. Copy User Code Helper
    const copyBtn = document.getElementById('btnCopyUserCode');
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

    // 2. Avatar live preview
    const avatarInput = document.getElementById('avatarInput');
    const avatarPreview = document.getElementById('avatarPreview');
    if (avatarInput && avatarPreview) {
        avatarInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (evt) {
                    avatarPreview.src = evt.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // 3. Tab Auto-activator (URL Hash or Pagination Query)
    const params = new URLSearchParams(window.location.search);
    let targetTab = null;

    @if(session('active_tab'))
        targetTab = '#{{ session('active_tab') }}';
    @elseif(isset($errors) && $errors->hasAny(['current_password', 'new_password', 'new_password_confirmation']))
        targetTab = '#security';
    @endif

    if (!targetTab) {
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
        }
    }

    if (targetTab) {
        const btn = document.querySelector(`[data-bs-target="${targetTab}"]`);
        if (btn) {
            new bootstrap.Tab(btn).show();
        }
    }

    // Update URL hash on tab click
    const tabButtons = document.querySelectorAll('#profileTab button[data-bs-toggle="tab"]');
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
});
</script>
@endsection
