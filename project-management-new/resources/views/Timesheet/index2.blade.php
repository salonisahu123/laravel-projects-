@extends('layouts.app')

@section('title', 'Employee Timesheet & Work Activity Management')

@section('css')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet" />
<style>
    /* Navigation Tabs */
    .timesheet-nav-tabs {
        border-bottom: none !important;
        gap: 8px;
        padding: 5px;
        background: #f1f5f9;
        border-radius: 12px;
        display: flex;
        flex-wrap: wrap;
    }
    .timesheet-nav-tabs .nav-item {
        margin-bottom: 0 !important;
    }
    .timesheet-nav-tabs .nav-link {
        font-weight: 600 !important;
        font-size: 13.5px !important;
        color: #475569 !important;
        background: transparent !important;
        border: 1px solid transparent !important;
        border-radius: 8px !important;
        padding: 8px 18px !important;
        transition: all 0.2s ease !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        box-shadow: none !important;
        cursor: pointer;
    }
    .timesheet-nav-tabs .nav-link i {
        font-size: 17px !important;
        line-height: 1;
        color: inherit !important;
    }
    .timesheet-nav-tabs .nav-link:hover:not(.active) {
        color: #0f172a !important;
        background: #e2e8f0 !important;
        border-color: #cbd5e1 !important;
    }
    .timesheet-nav-tabs .nav-link.active {
        color: #ffffff !important;
        background: #2563eb !important;
        border-color: #2563eb !important;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.28) !important;
    }
    .timesheet-nav-tabs .nav-link.active,
    .timesheet-nav-tabs .nav-link.active *,
    .timesheet-nav-tabs .nav-link.active i {
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
    }

    /* Day Timeline Styles */
    .timeline-container {
        position: relative;
        padding-left: 32px;
    }
    .timeline-container::before {
        content: '';
        position: absolute;
        top: 24px;
        bottom: 24px;
        left: 15px;
        width: 2px;
        background: #e2e8f0;
    }
    .timeline-item {
        position: relative;
        margin-bottom: 24px;
    }
    .timeline-item:last-child {
        margin-bottom: 0;
    }
    .timeline-node {
        position: absolute;
        left: -32px;
        top: 14px;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #fff;
        border: 2px solid #3b82f6;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #3b82f6;
        box-shadow: 0 0 0 4px #eff6ff;
        z-index: 2;
    }
    .timeline-node-activity {
        border-color: #8b5cf6;
        color: #8b5cf6;
        box-shadow: 0 0 0 4px #f5f3ff;
    }
    .timeline-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        transition: all 0.2s ease;
    }
    .timeline-card:hover {
        box-shadow: 0 6px 16px -2px rgba(0,0,0,0.08);
        border-color: #cbd5e1;
    }

    /* Metric Badges */
    .duration-badge {
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11.5px;
    }
    .time-slot-badge {
        background-color: #f8fafc;
        color: #334155;
        border: 1px solid #e2e8f0;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
    }
    .stat-hero-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }
    .action-btn-sm {
        width: 30px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #64748b;
        transition: all 0.15s ease;
    }
    .action-btn-sm:hover {
        background: #fee2e2;
        color: #ef4444;
        border-color: #fca5a5;
    }
    .project-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11.5px;
        font-weight: 600;
        background: #f1f5f9;
        color: #334155;
    }

    /* Modern Select2 Searchable Dropdown Styling */
    .select2-container--default .select2-selection--single {
        height: 34px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        background-color: #ffffff !important;
        display: flex !important;
        align-items: center !important;
        padding-left: 6px !important;
        transition: all 0.15s ease-in-out;
    }
    .select2-container--default .select2-selection--single:focus,
    .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15) !important;
        outline: none !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #1e293b !important;
        font-weight: 500 !important;
        font-size: 13px !important;
        line-height: 32px !important;
        padding-left: 4px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 32px !important;
        right: 8px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow b {
        border-color: #64748b transparent transparent transparent !important;
    }
    .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
        border-color: transparent transparent #2563eb transparent !important;
    }
    .select2-dropdown {
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.05) !important;
        overflow: hidden !important;
        z-index: 1065 !important;
    }
    /* Always show search dropdown box in Select2 */
    .select2-dropdown .select2-search--dropdown,
    .select2-search--dropdown,
    .select2-search--dropdown.select2-search--hide {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        padding: 8px !important;
        background: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }
    .select2-dropdown .select2-search--dropdown .select2-search__field,
    .select2-search--dropdown .select2-search__field {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        width: 100% !important;
        box-sizing: border-box !important;
        height: 36px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        padding: 6px 12px 6px 34px !important;
        font-size: 13px !important;
        color: #0f172a !important;
        outline: none !important;
        background-color: #ffffff !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' width='16' height='16' fill='%2364748b'%3E%3Cpath d='M18.031 16.617l4.283 4.282-1.414 1.414-4.282-4.283A8.96 8.96 0 0 1 11 20c-4.968 0-9-4.032-9-9s4.032-9 9-9 9 4.032 9 9a8.96 8.96 0 0 1-1.969 5.617zm-2.006-.742A6.977 6.977 0 0 0 18 11c0-3.868-3.133-7-7-7-3.868 0-7 3.132-7 7 0 3.867 3.132 7 7 7a6.977 6.977 0 0 0 4.875-1.975l.15-.15z'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: 10px center !important;
        background-size: 15px 15px !important;
    }
    .select2-search--dropdown .select2-search__field::placeholder,
    .select2-search__field::placeholder,
    .select2-search--dropdown .select2-search__field::-webkit-input-placeholder,
    .select2-search__field::-webkit-input-placeholder,
    .select2-search--dropdown .select2-search__field::-moz-placeholder,
    .select2-search__field::-moz-placeholder,
    .select2-search--dropdown .select2-search__field:-ms-input-placeholder,
    .select2-search__field:-ms-input-placeholder {
        color: #64748b !important;
        -webkit-text-fill-color: #64748b !important;
        font-weight: 400 !important;
        font-size: 13px !important;
        opacity: 1 !important;
    }
    .select2-search--dropdown .select2-search__field:focus {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15) !important;
    }
    .select2-results__option {
        padding: 6px 12px !important;
        font-size: 13px !important;
        color: #334155 !important;
        font-weight: 500 !important;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #2563eb !important;
        color: #ffffff !important;
    }
    .select2-container--default .select2-results__option[aria-selected="true"] {
        background-color: #eff6ff !important;
        color: #1d4ed8 !important;
        font-weight: 600 !important;
    }
</style>
@endsection

@section('content')

@php
    $currentDateObj = \Carbon\Carbon::parse($selectedDate);
    $isToday = $currentDateObj->isToday();
@endphp

<!-- HEADER & CONTROLS BAR -->
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 bg-white rounded-3 shadow-sm border">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-primary-subtle text-primary fs-3 d-flex align-items-center justify-content-center flex-shrink-0 border border-primary-subtle" style="width:50px; height:50px;">
                    <i class="ri-time-line"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h4 class="mb-0 fw-bold text-dark">Employee Timesheet &amp; Work Activity Hub</h4>
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1" style="font-size:11px;">
                            <i class="ri-flashlight-line me-0.5"></i> Activity Auto-Sync Active
                        </span>
                    </div>
                    <p class="text-muted small mb-0 mt-1">
                        Auto-tracks tasks &amp; system working activity, provides daily time investment analysis, and supports manual offline work logs.
                    </p>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                @if($canAdd)
                    <button type="button" class="btn btn-outline-primary btn-sm px-3.5 py-2 rounded-pill d-flex align-items-center gap-1.5 fw-semibold shadow-2xs" id="btnAutoSyncDayActivities" title="Synchronize task working sessions into timesheet">
                        <i class="ri-flashlight-line fs-5 text-warning"></i> Auto-Sync Task Activities
                    </button>
                    <button type="button" class="btn btn-primary btn-sm px-3.5 py-2 rounded-pill d-flex align-items-center gap-1.5 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddTimesheet">
                        <i class="ri-add-line fs-5"></i> Log Manual Work
                    </button>
                @endif
                <a href="{{ route('timesheet.index') }}" class="btn btn-outline-secondary btn-sm px-3 py-2 rounded-pill d-flex align-items-center gap-1.5 fw-medium">
                    <i class="ri-refresh-line"></i> Refresh
                </a>
            </div>
        </div>
    </div>
</div>

<!-- VIEW NAVIGATION TABS -->
<div class="card border rounded-3 shadow-sm mb-3">
    <div class="card-header bg-white p-2.5 border-bottom">
        <ul class="nav nav-tabs timesheet-nav-tabs" id="timesheetTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="timeline-tab" data-bs-toggle="tab" data-bs-target="#timeline-view" type="button" role="tab" aria-controls="timeline-view" aria-selected="true">
                    <i class="ri-history-line fs-5"></i> Daily Breakdown (Day Timeline &amp; Analysis)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="table-tab" data-bs-toggle="tab" data-bs-target="#table-view" type="button" role="tab" aria-controls="table-view" aria-selected="false">
                    <i class="ri-table-line fs-5"></i> All Timesheet Logs (Data Table)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="calendar-tab" data-bs-toggle="tab" data-bs-target="#calendar-view" type="button" role="tab" aria-controls="calendar-view" aria-selected="false">
                    <i class="ri-calendar-event-line fs-5"></i> Monthly Calendar View
                </button>
            </li>
        </ul>
    </div>

    <div class="tab-content" id="timesheetTabContent">

        <!-- ============================================================== -->
        <!-- TAB 1: DAILY WORK BREAKDOWN & TIMELINE VIEW                    -->
        <!-- ============================================================== -->
        <div class="tab-pane fade show active p-3" id="timeline-view" role="tabpanel" aria-labelledby="timeline-tab">

            <!-- MANAGER / ADMIN SELECTOR & DATE NAVIGATOR TOOLBAR -->
            <div class="card border bg-light rounded-3 p-3 mb-3">
                <form method="GET" action="{{ route('timesheet.index') }}" id="timelineFilterForm">
                    <div class="row g-2.5 align-items-center justify-content-between">
                        
                        <!-- Employee Selector -->
                        <div class="col-12 col-md-5">
                            <label class="form-label text-muted small fw-semibold mb-1">
                                <i class="ri-user-search-line me-1 text-primary"></i> Select Employee to Review Work &amp; Timing:
                            </label>
                            @if($canViewAll)
                                <select name="auth_id" id="timeline_employee_select" class="form-select form-select-sm fw-medium shadow-none" style="font-size: 13px;">
                                    @foreach($employees as $emp)
                                        <option value="{{ $emp->id }}" {{ (string)$selectedEmployee->id === (string)$emp->id ? 'selected' : '' }}>
                                            {{ $emp->name }} ({{ $emp->employee_code ?? 'EMP' }}) - {{ $emp->bio ?? 'Team Member' }}
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <div class="form-control form-control-sm bg-white text-dark fw-semibold d-flex align-items-center justify-content-between">
                                    <span><i class="ri-user-line me-1 text-primary"></i> {{ $selectedEmployee->name }}</span>
                                    <span class="badge bg-secondary-subtle text-secondary" style="font-size: 10px;">Your Timesheet</span>
                                </div>
                            @endif
                        </div>

                        <!-- Date Navigator -->
                        <div class="col-12 col-md-7">
                            <label class="form-label text-muted small fw-semibold mb-1">
                                <i class="ri-calendar-line me-1 text-primary"></i> Work Date Navigation:
                            </label>
                            <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                <a href="{{ route('timesheet.index', ['auth_id' => $selectedEmployee->id, 'date' => $prevDate]) }}" class="btn btn-outline-secondary btn-sm px-2.5" title="Previous Day">
                                    <i class="ri-arrow-left-s-line"></i> Prev Day
                                </a>

                                <input type="date" name="date" id="timeline_date_input" value="{{ $selectedDate }}" class="form-control form-control-sm text-center fw-semibold text-primary" style="max-width: 155px;" onchange="this.form.submit()">

                                <a href="{{ route('timesheet.index', ['auth_id' => $selectedEmployee->id, 'date' => $nextDate]) }}" class="btn btn-outline-secondary btn-sm px-2.5" title="Next Day">
                                    Next Day <i class="ri-arrow-right-s-line"></i>
                                </a>

                                <a href="{{ route('timesheet.index', ['auth_id' => $selectedEmployee->id, 'date' => date('Y-m-d')]) }}" class="btn btn-outline-primary btn-sm px-2.5 fw-medium {{ $isToday ? 'active' : '' }}">
                                    Today
                                </a>

                                <span class="badge bg-white text-dark border px-2.5 py-1.5 ms-auto fw-semibold" style="font-size: 12px;">
                                    <i class="ri-calendar-check-line text-success me-1"></i> {{ $currentDateObj->format('l, d F Y') }}
                                </span>
                            </div>
                        </div>

                    </div>
                </form>
            </div>

            <!-- EMPLOYEE WORKDAY SUMMARY BANNER -->
            <div class="card stat-hero-card p-3 mb-3 shadow-sm">
                <div class="row g-3 align-items-center">
                    
                    <!-- Left: Employee Info -->
                    <div class="col-12 col-lg-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm" style="width: 52px; height: 52px; font-size: 20px;">
                                {{ strtoupper(substr($selectedEmployee->name, 0, 1)) }}
                            </div>
                            <div class="text-truncate">
                                <h5 class="fw-bold text-dark mb-0 text-truncate">{{ $selectedEmployee->name }}</h5>
                                <div class="text-muted small text-truncate">{{ $selectedEmployee->email }}</div>
                                <div class="d-flex align-items-center gap-1.5 mt-1">
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 10px;">
                                        {{ $selectedEmployee->bio ?? 'Team Member' }}
                                    </span>
                                    <span class="badge bg-light text-muted border" style="font-size: 10px;">
                                        {{ $selectedEmployee->employee_code ?? 'EMP' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Middle: Day Total & Workday Progress -->
                    <div class="col-12 col-sm-6 col-lg-4 border-start-lg border-end-lg px-lg-3">
                        <div class="d-flex align-items-baseline justify-content-between mb-1">
                            <span class="text-muted small fw-semibold text-uppercase" style="font-size: 11px;">Total Logged Work:</span>
                            <span class="fs-4 fw-bold text-primary">{{ $dayTotalFormatted }}</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-{{ $dayProgressPercent >= 100 ? 'success' : 'primary' }}" role="progressbar" style="width: {{ $dayProgressPercent }}%;" aria-valuenow="{{ $dayProgressPercent }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between text-muted small mt-1" style="font-size: 11px;">
                            <span>Target: 8h 00m Standard Day</span>
                            <span class="fw-semibold text-{{ $dayProgressPercent >= 100 ? 'success' : 'dark' }}">
                                {{ $dayProgressPercent }}% Completed
                            </span>
                        </div>
                    </div>

                    <!-- Right: Work Span & Task Count -->
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-muted small fw-semibold text-uppercase" style="font-size: 11px;">Working Time Span:</div>
                                <div class="fw-bold text-dark mt-0.5" style="font-size: 14px;">
                                    <i class="ri-time-line text-info me-1"></i> {{ $workingSpan }}
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="text-muted small fw-semibold text-uppercase" style="font-size: 11px;">System Tasks &amp; Actions:</div>
                                <div class="fs-4 fw-bold text-dark mt-0.5">
                                    {{ count($dayLogs) + count($dayActivities) }} <span class="text-muted fw-normal" style="font-size: 12px;">items</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- ============================================================== -->
            <!-- TIME INVESTMENT ANALYSIS BREAKDOWN (WHERE TIME WAS INVESTED)   -->
            <!-- ============================================================== -->
            <div class="card border rounded-3 shadow-sm mb-4">
                <div class="card-header bg-white py-2.5 px-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="ri-pie-chart-2-line text-primary fs-5"></i>
                        <h6 class="mb-0 fw-bold text-dark">
                            Daily Time Investment Analysis (Where was time invested on {{ $currentDateObj->format('d M') }}?)
                        </h6>
                    </div>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-0.5" style="font-size: 11px;">
                        {{ $dayTotalFormatted }} Total Tracked
                    </span>
                </div>

                <div class="card-body p-3">
                    <div class="row g-3">
                        
                        <!-- Left: Project Time Distribution -->
                        <div class="col-12 col-lg-7 border-end-lg">
                            <span class="text-muted small fw-bold text-uppercase d-block mb-2" style="font-size: 11px; letter-spacing: 0.5px;">
                                Project-Wise Time Distribution:
                            </span>

                            @if(!empty($projectAnalysis))
                                <!-- Stacked Visual Progress Bar -->
                                <div class="progress mb-2.5" style="height: 12px; border-radius: 6px;">
                                    @foreach($projectAnalysis as $pa)
                                        <div class="progress-bar" role="progressbar" style="width: {{ $pa['percent'] }}%; background-color: {{ $pa['color'] }};" title="{{ $pa['name'] }}: {{ $pa['formatted'] }} ({{ $pa['percent'] }}%)"></div>
                                    @endforeach
                                </div>

                                <!-- Legend Pills -->
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    @foreach($projectAnalysis as $pa)
                                        <div class="project-pill border">
                                            <span class="rounded-circle d-inline-block" style="width: 8px; height: 8px; background-color: {{ $pa['color'] }};"></span>
                                            <span class="text-truncate" style="max-width: 140px;">{{ $pa['name'] }}</span>
                                            <span class="badge bg-white text-dark border ms-1" style="font-size: 10px;">{{ $pa['formatted'] }} ({{ $pa['percent'] }}%)</span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-muted small fst-italic py-2">
                                    <i class="ri-information-line me-1"></i> No project-associated timesheet logs recorded for this day yet.
                                </div>
                            @endif
                        </div>

                        <!-- Right: Category Breakdown -->
                        <div class="col-12 col-lg-5">
                            <span class="text-muted small fw-bold text-uppercase d-block mb-2" style="font-size: 11px; letter-spacing: 0.5px;">
                                Work Category Breakdown:
                            </span>
                            <div class="row g-2">
                                @forelse($categoryAnalysis as $cat)
                                    <div class="col-6">
                                        <div class="p-2 rounded-2 bg-light border">
                                            <div class="text-muted small text-truncate" style="font-size: 10.5px;">{{ $cat['name'] }}</div>
                                            <div class="d-flex align-items-baseline justify-content-between mt-0.5">
                                                <span class="fw-bold text-dark" style="font-size: 13px;">{{ $cat['formatted'] }}</span>
                                                <span class="badge bg-secondary-subtle text-secondary" style="font-size: 9.5px;">{{ $cat['percent'] }}%</span>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-muted small fst-italic">
                                        No category breakdown data available for this date.
                                    </div>
                                @endforelse
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- ============================================================== -->
            <!-- CHRONOLOGICAL UNIFIED DAY TIMELINE (TASK & ACTIVITY BREAKDOWN) -->
            <!-- ============================================================== -->
            <div class="card border rounded-3 shadow-sm">
                <div class="card-header bg-white py-3 px-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="ri-route-line text-primary fs-5"></i>
                        <h6 class="mb-0 fw-bold text-dark">
                            Unified Daily Work Activity &amp; Task Timeline
                        </h6>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-light text-muted border px-2.5 py-1" style="font-size: 11px;">
                            {{ $currentDateObj->format('d M Y') }} &bull; {{ count($unifiedTimeline) }} Work Items Recorded
                        </span>
                    </div>
                </div>

                <div class="card-body p-4">
                    @if(count($unifiedTimeline) > 0)
                        <div class="timeline-container">
                            @foreach($unifiedTimeline as $item)
                                @php
                                    $isTimesheet = ($item['type'] === 'timesheet');
                                    $isAutoTask = ($item['source'] === 'auto_task');
                                    $isActivity = ($item['type'] === 'activity');

                                    // Format duration chip
                                    $durationPretty = null;
                                    if ($item['duration']) {
                                        $parts = explode(':', $item['duration']);
                                        $h = (int)($parts[0] ?? 0);
                                        $m = (int)($parts[1] ?? 0);
                                        $durationPretty = ($h > 0 || $m > 0) ? (($h > 0 ? "{$h}h " : "") . ($m > 0 ? "{$m}m" : "")) : $item['duration'];
                                    }
                                @endphp

                                <div class="timeline-item" id="{{ $isTimesheet ? 'timeline-row-'.$item['id'] : 'activity-row-'.$item['id'] }}">
                                    <!-- Timeline Node Circle -->
                                    <div class="timeline-node {{ $isActivity ? 'timeline-node-activity' : '' }}">
                                        @if($isAutoTask)
                                            <i class="ri-flashlight-line"></i>
                                        @elseif($isTimesheet)
                                            <i class="ri-time-line"></i>
                                        @else
                                            <i class="ri-pulse-line"></i>
                                        @endif
                                    </div>

                                    <!-- Timeline Card -->
                                    <div class="timeline-card p-3">
                                        <!-- Top Row: Time Slot & Duration Chips -->
                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom pb-2 mb-2.5">
                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                
                                                <!-- Time badge -->
                                                <span class="time-slot-badge">
                                                    <i class="ri-time-line me-1 text-primary"></i>
                                                    @if($item['end_time'])
                                                        {{ $item['start_time'] }} &mdash; {{ $item['end_time'] }}
                                                    @else
                                                        {{ $item['start_time'] }} (Action Time)
                                                    @endif
                                                </span>

                                                <!-- Duration badge if timesheet -->
                                                @if($durationPretty)
                                                    <span class="duration-badge">
                                                        <i class="ri-hourglass-2-line me-0.5"></i> {{ trim($durationPretty) }} Invested
                                                    </span>
                                                @endif

                                                <!-- Source Pill -->
                                                @if($isAutoTask)
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" style="font-size: 10.5px;">
                                                        <i class="ri-flashlight-line me-0.5"></i> Auto-Tracked Task Session
                                                    </span>
                                                @elseif($isTimesheet)
                                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1" style="font-size: 10.5px;">
                                                        <i class="ri-edit-line me-0.5"></i> Manual Work Log
                                                    </span>
                                                @else
                                                    <span class="badge bg-purple-subtle text-purple border px-2 py-1" style="background:#f5f3ff; color:#7c3aed; border-color:#ddd6fe; font-size: 10.5px;">
                                                        <i class="ri-pulse-line me-0.5"></i> Software Activity Event
                                                    </span>
                                                @endif

                                                <span class="badge bg-light text-dark border px-2 py-1 text-capitalize" style="font-size: 10.5px;">
                                                    {{ $item['status'] }}
                                                </span>
                                            </div>

                                            @if($isTimesheet)
                                                <div class="d-flex align-items-center gap-1">
                                                    <button type="button" class="action-btn-sm btn-delete-timesheet" data-id="{{ $item['id'] }}" title="Delete this work log">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Middle Row: Project & Task Title -->
                                        <div class="mb-2">
                                            @if($item['project'])
                                                <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-0.5 mb-1.5" style="font-size: 11px;">
                                                    <i class="ri-folder-line me-1"></i> Project: {{ $item['project'] }}
                                                </span>
                                            @endif
                                            
                                            <h5 class="fw-bold text-dark mb-1">
                                                {{ $item['title'] }}
                                            </h5>
                                        </div>

                                        <!-- Work Accomplished / Description -->
                                        <div class="p-2.5 bg-light rounded-3 text-secondary" style="font-size: 13.5px; line-height: 1.6; word-break: break-word;">
                                            {!! nl2br(e($item['description'] ?? 'Work details logged')) !!}
                                        </div>

                                        <!-- Attachment / Deliverable Proof -->
                                        @if($item['document'])
                                            <div class="mt-2.5 d-flex align-items-center gap-2">
                                                <span class="text-muted small fw-medium" style="font-size: 11.5px;">Deliverable / Proof:</span>
                                                <a href="{{ asset('uploads/timesheets/' . $item['document']) }}" target="_blank" class="btn btn-sm btn-white border px-2.5 py-1 text-primary text-decoration-none d-inline-flex align-items-center gap-1 shadow-2xs" style="font-size: 12px;">
                                                    <i class="ri-file-download-line text-danger"></i> {{ $item['document'] }}
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <!-- EMPTY STATE -->
                        <div class="text-center py-5">
                            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                                <i class="ri-time-line text-muted" style="font-size: 36px;"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-1">No Timesheet or Activities on this Date</h5>
                            <p class="text-muted small mb-3" style="max-width: 420px; margin: 0 auto;">
                                {{ $selectedEmployee->name }} has not recorded any work time on <strong>{{ $currentDateObj->format('l, d F Y') }}</strong>.
                            </p>
                            @if($canAdd)
                                <button type="button" class="btn btn-primary btn-sm px-3 py-2 rounded-pill fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddTimesheet">
                                    <i class="ri-add-line me-1"></i> Log Manual Work for this Date
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

        </div>

        <!-- ============================================================== -->
        <!-- TAB 2: DETAILED DATA TABLE VIEW (ALL LOGS & EXPORT)            -->
        <!-- ============================================================== -->
        <div class="tab-pane fade p-3" id="table-view" role="tabpanel" aria-labelledby="table-tab">
            
            <!-- Table Filter Toolbar -->
            <div class="card border rounded-3 p-3 mb-3 bg-light">
                <div class="row g-2.5 align-items-end">
                    @if($canViewAll)
                    <div class="col-12 col-md-3">
                        <label class="form-label text-muted small fw-semibold mb-1">
                            <i class="ri-user-search-line me-1 text-primary"></i> Filter Employee
                        </label>
                        <select id="tbl_filter_employee" class="form-select form-select-sm">
                            <option value="all">All Employees (Search...)</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->name }} ({{ $emp->employee_code ?? 'EMP' }})</option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    <div class="col-12 col-md-3">
                        <label class="form-label text-muted small fw-semibold mb-1">
                            <i class="ri-folder-line me-1 text-primary"></i> Filter Project
                        </label>
                        <select id="tbl_filter_project" class="form-select form-select-sm">
                            <option value="all">All Projects (Search...)</option>
                            @foreach($projects as $prj)
                                <option value="{{ $prj->id }}">{{ $prj->project_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-6 col-md-2">
                        <label class="form-label text-muted small fw-semibold mb-1">From Date</label>
                        <input type="date" id="tbl_filter_from_date" class="form-control form-control-sm">
                    </div>

                    <div class="col-6 col-md-2">
                        <label class="form-label text-muted small fw-semibold mb-1">To Date</label>
                        <input type="date" id="tbl_filter_to_date" class="form-control form-control-sm">
                    </div>

                    <div class="col-12 col-md-2 d-flex gap-1.5">
                        <button type="button" class="btn btn-primary btn-sm flex-fill" id="btnFilterTable">
                            <i class="ri-filter-3-line me-1"></i> Filter
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="btnResetTableFilter">
                            Reset
                        </button>
                    </div>
                </div>
            </div>

            <!-- Data Table Card -->
            <div class="card border rounded-3 shadow-sm">
                <div class="card-body p-3">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 w-100" id="timesheet-main-table" style="font-size: 13px;">
                            <thead class="table-light text-muted small text-uppercase" style="font-size: 11px; letter-spacing: 0.4px;">
                                <tr>
                                    <th style="width: 40px;">#</th>
                                    <th style="width: 170px;">Employee</th>
                                    <th style="width: 120px;">Date</th>
                                    <th style="width: 180px;">Project &amp; Task</th>
                                    <th>Work Activity Description</th>
                                    <th style="width: 100px;">Start Time</th>
                                    <th style="width: 100px;">End Time</th>
                                    <th style="width: 110px;">Duration</th>
                                    <th style="width: 80px;">Proof</th>
                                    <th style="width: 60px;" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <!-- ============================================================== -->
        <!-- TAB 3: MONTHLY CALENDAR VIEW                                  -->
        <!-- ============================================================== -->
        <div class="tab-pane fade p-3" id="calendar-view" role="tabpanel" aria-labelledby="calendar-tab">
            <div class="card border rounded-3 shadow-sm p-3">
                <div id="calendar"></div>
            </div>
        </div>

    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL: ADD / LOG WORK TIMESHEET (MANUAL WORK ENTRY)             -->
<!-- ============================================================== -->
@if($canAdd)
<div class="modal fade" id="modalAddTimesheet" tabindex="-1" aria-labelledby="modalAddTimesheetLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white py-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <i class="ri-time-line fs-5"></i>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="modalAddTimesheetLabel">Log Manual Work / Add Timesheet</h5>
                        <p class="small mb-0 text-white-50">Record external meetings, offline research, tasks, or time invested</p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formAddTimesheet" method="POST" action="{{ route('timesheet.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <!-- Employee selection -->
                        @if($canViewAll)
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Employee <span class="text-danger">*</span></label>
                            <select name="auth_id" id="modal_employee_id" class="form-select form-select-sm" required>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}" {{ (string)$selectedEmployee->id === (string)$emp->id ? 'selected' : '' }}>
                                        {{ $emp->name }} ({{ $emp->employee_code ?? 'EMP' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @else
                        <input type="hidden" name="auth_id" id="modal_employee_id" value="{{ Auth::id() }}">
                        @endif

                        <!-- Date -->
                        <div class="col-12 col-md-{{ $canViewAll ? '6' : '12' }}">
                            <label class="form-label small fw-semibold text-dark">Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control form-control-sm" value="{{ $selectedDate }}" required>
                        </div>

                        <!-- Project Association (Only assigned projects) -->
                        <div class="col-12 col-md-6">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <label class="form-label small fw-semibold text-dark mb-0">Project <span class="text-danger">*</span></label>
                                <span class="badge bg-primary-subtle text-primary" style="font-size: 10px;" id="project_scope_badge">Assigned to Employee</span>
                            </div>
                            <select name="project_id" id="modal_project_id" class="form-select form-select-sm">
                                <option value="">Select Assigned Project</option>
                                <option value="none">🌐 General / Non-Project Work</option>
                                @foreach($projects as $prj)
                                    <option value="{{ $prj->id }}">{{ $prj->project_name }}</option>
                                @endforeach
                            </select>
                            <div class="form-text text-muted" style="font-size: 11px;">Showing only projects assigned to this employee.</div>
                        </div>

                        <!-- Task Selection (Only tasks belonging to selected project and employee) -->
                        <div class="col-12 col-md-6">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <label class="form-label small fw-semibold text-dark mb-0">Task / Activity Title <span class="text-danger">*</span></label>
                                <span class="badge bg-light text-muted border" style="font-size: 10px;" id="task_count_badge">{{ count($tasks) }} tasks</span>
                            </div>
                            <select name="task_id" id="modal_task_id" class="form-select form-select-sm">
                                <option value="">Select Task</option>
                                <option value="custom">+ Enter Custom Task Title...</option>
                                @foreach($tasks as $t)
                                    <option value="{{ $t->id }}">{{ $t->title }}</option>
                                @endforeach
                            </select>
                            <input type="hidden" name="related_to" value="Task">
                        </div>

                        <!-- Custom Task Title Input (Shown when "Enter Custom Task Title" is selected) -->
                        <div class="col-12 d-none" id="customTaskTitleWrapper">
                            <div class="p-2.5 bg-light rounded-3 border">
                                <label class="form-label small fw-semibold text-dark mb-1">
                                    <i class="ri-edit-2-line text-primary me-1"></i> Custom Task Title / Scenario <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="custom_task_title" id="modal_custom_task_title" class="form-control form-control-sm" placeholder="e.g. Client Zoom Meeting, Research & Planning, Offline Debugging...">
                                <div class="form-text text-muted" style="font-size: 11px;">A task will be created under the selected project and linked to this employee.</div>
                            </div>
                        </div>

                        <!-- Start Time & End Time -->
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">Start Time <span class="text-danger">*</span></label>
                            <input type="time" name="start_time" id="modal_start_time" class="form-control form-control-sm" required value="09:30">
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">End Time <span class="text-danger">*</span></label>
                            <input type="time" name="end_time" id="modal_end_time" class="form-control form-control-sm" required value="18:00">
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">Calculated Duration</label>
                            <div class="form-control form-control-sm bg-light fw-bold text-primary d-flex align-items-center justify-content-between" id="modal_duration_preview">
                                <span><i class="ri-time-line me-1"></i> 8h 30m</span>
                                <span class="badge bg-primary-subtle text-primary" style="font-size: 10px;">Auto</span>
                            </div>
                            <input type="hidden" name="total_time_each" id="modal_total_time_each" value="08:30:00">
                        </div>

                        <!-- Description -->
                        <div class="col-12">
                            <label class="form-label small fw-semibold text-dark">Work Accomplished / Description <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control form-control-sm" rows="3" placeholder="Explain tasks performed, tickets addressed, offline research, meetings, or client discussions..." required></textarea>
                        </div>

                        <!-- Document Upload -->
                        <div class="col-12 col-md-8">
                            <label class="form-label small fw-semibold text-dark">Proof of Work / Document (Optional)</label>
                            <input type="file" name="document" class="form-control form-control-sm" accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg">
                            <div class="form-text text-muted" style="font-size: 11px;">Upload report, PDF, or work screenshot (PDF, Doc, Image up to 10MB)</div>
                        </div>

                        <!-- Status -->
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">Status</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="Completed" selected>Completed</option>
                                <option value="In_progress">In Progress</option>
                                <option value="Pending">Pending Review</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light py-2.5 px-4 d-flex align-items-center justify-content-between">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4 fw-semibold" id="btnSaveTimesheet">
                        <i class="ri-check-line me-1"></i> Save Work Log
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<!-- ============================================================== -->
<!-- MODAL: VIEW FULL DESCRIPTION                                  -->
<!-- ============================================================== -->
<div class="modal fade" id="modalViewDescription" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light py-2.5 px-3 border-bottom">
                <h6 class="modal-title fw-bold text-dark mb-0" id="descModalTitle">
                    <i class="ri-file-text-line me-1 text-primary"></i> Work Activity Details
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" style="line-height: 1.7; font-size: 14px;">
                <div id="descModalBody" class="p-3 bg-light rounded-3 text-secondary" style="white-space: pre-wrap; word-break: break-word;"></div>
            </div>
            <div class="modal-footer bg-light py-2 px-3">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    /* ============================================================== */
    /* 1. AUTO-SYNC DAY ACTIVITIES TO TIMESHEET                       */
    /* ============================================================== */
    const btnAutoSync = document.getElementById('btnAutoSyncDayActivities');
    btnAutoSync?.addEventListener('click', function () {
        const empId = document.getElementById('timeline_employee_select')?.value || "{{ $selectedEmployee->id }}";
        const dateVal = document.getElementById('timeline_date_input')?.value || "{{ $selectedDate }}";

        btnAutoSync.disabled = true;
        btnAutoSync.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Synchronizing...';

        fetch("{{ route('timesheet.auto-sync') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                auth_id: empId,
                date: dateVal
            })
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message || 'Tasks and activities synchronized successfully!');
            window.location.reload();
        })
        .catch(err => {
            console.error(err);
            alert('Failed to auto-sync activities.');
            btnAutoSync.disabled = false;
            btnAutoSync.innerHTML = '<i class="ri-refresh-line fs-5"></i> ⚡ Auto-Sync Task Activities';
        });
    });

    /* ============================================================== */
    /* 2. DURATION AUTO-CALCULATION IN ADD MODAL                      */
    /* ============================================================== */
    const startTimeInput = document.getElementById('modal_start_time');
    const endTimeInput = document.getElementById('modal_end_time');
    const durationPreview = document.getElementById('modal_duration_preview');
    const totalTimeHidden = document.getElementById('modal_total_time_each');

    function calculateModalDuration() {
        if (!startTimeInput || !endTimeInput) return;
        const startVal = startTimeInput.value;
        const endVal = endTimeInput.value;

        if (startVal && endVal) {
            const [sH, sM] = startVal.split(':').map(Number);
            const [eH, eM] = endVal.split(':').map(Number);

            let startMinutes = (sH * 60) + sM;
            let endMinutes = (eH * 60) + eM;

            if (endMinutes >= startMinutes) {
                const diffMin = endMinutes - startMinutes;
                const hours = Math.floor(diffMin / 60);
                const mins = diffMin % 60;

                const formattedTimeStr = `${String(hours).padStart(2, '0')}:${String(mins).padStart(2, '0')}:00`;
                if (totalTimeHidden) totalTimeHidden.value = formattedTimeStr;
                if (durationPreview) {
                    durationPreview.innerHTML = `<span><i class="ri-time-line me-1"></i> ${hours}h ${mins}m</span><span class="badge bg-primary-subtle text-primary" style="font-size: 10px;">Calculated</span>`;
                }
            } else {
                if (durationPreview) {
                    durationPreview.innerHTML = `<span class="text-danger"><i class="ri-error-warning-line me-1"></i> End must be after start</span>`;
                }
            }
        }
    }

    startTimeInput?.addEventListener('change', calculateModalDuration);
    endTimeInput?.addEventListener('change', calculateModalDuration);
    calculateModalDuration();

    /* ============================================================== */
    /* DYNAMIC PROJECT & TASK SCOPING BY EMPLOYEE                     */
    /* ============================================================== */
    const modalEmployeeSelect = document.getElementById('modal_employee_id');
    const modalProjectSelect = document.getElementById('modal_project_id');
    const modalTaskSelect = document.getElementById('modal_task_id');
    const customTaskWrapper = document.getElementById('customTaskTitleWrapper');
    const customTaskInput = document.getElementById('modal_custom_task_title');
    const taskCountBadge = document.getElementById('task_count_badge');

    // When Employee changes: reload projects assigned ONLY to this employee
    modalEmployeeSelect?.addEventListener('change', function () {
        const empId = this.value;
        if (!empId) return;

        modalProjectSelect.innerHTML = '<option value="">Loading assigned projects...</option>';
        modalTaskSelect.innerHTML = '<option value="">Loading tasks...</option>';

        fetch(`/timesheet/api/employee-projects/${empId}`)
            .then(res => res.json())
            .then(data => {
                let html = '<option value="">Select Assigned Project</option>';
                html += '<option value="none">🌐 General / Non-Project Work</option>';
                if (data.projects && data.projects.length > 0) {
                    data.projects.forEach(p => {
                        html += `<option value="${p.id}">${p.project_name}</option>`;
                    });
                }
                modalProjectSelect.innerHTML = html;
                loadEmployeeTasks(empId, '');
            })
            .catch(err => {
                console.error(err);
                modalProjectSelect.innerHTML = '<option value="">Select Assigned Project</option><option value="none">🌐 General Work</option>';
            });
    });

    // When Project changes: reload tasks belonging to this project AND this employee
    modalProjectSelect?.addEventListener('change', function () {
        const empId = modalEmployeeSelect?.value || "{{ $selectedEmployee->id }}";
        const projId = this.value;
        loadEmployeeTasks(empId, projId);
    });

    function loadEmployeeTasks(empId, projId) {
        if (!modalTaskSelect) return;
        modalTaskSelect.innerHTML = '<option value="">Loading tasks...</option>';
        if (taskCountBadge) taskCountBadge.textContent = 'loading...';

        const url = `/timesheet/api/employee-tasks/${empId}?project_id=${encodeURIComponent(projId || '')}`;
        fetch(url)
            .then(res => res.json())
            .then(data => {
                let html = '<option value="">Select Task</option>';
                html += '<option value="custom">+ Enter Custom Task Title...</option>';

                if (data.tasks && data.tasks.length > 0) {
                    data.tasks.forEach(t => {
                        html += `<option value="${t.id}">${t.title}</option>`;
                    });
                    if (taskCountBadge) taskCountBadge.textContent = `${data.tasks.length} tasks`;
                    customTaskWrapper?.classList.add('d-none');
                } else {
                    if (taskCountBadge) taskCountBadge.textContent = '0 tasks';
                    html = '<option value="custom" selected>+ Enter Custom Task Title (No pre-existing tasks)</option>';
                    customTaskWrapper?.classList.remove('d-none');
                }
                modalTaskSelect.innerHTML = html;
            })
            .catch(err => {
                console.error(err);
                modalTaskSelect.innerHTML = '<option value="custom">+ Enter Custom Task Title...</option>';
                customTaskWrapper?.classList.remove('d-none');
            });
    }

    // When Task changes: toggle custom task input
    modalTaskSelect?.addEventListener('change', function () {
        if (this.value === 'custom') {
            customTaskWrapper?.classList.remove('d-none');
            customTaskInput?.focus();
        } else {
            customTaskWrapper?.classList.add('d-none');
        }
    });

    /* ============================================================== */
    /* 3. DATATABLES INITIALIZATION (TAB 2)                           */
    /* ============================================================== */
    let table = $('#timesheet-main-table').DataTable({
        processing: true,
        serverSide: true,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search all timesheet logs..."
        },
        ajax: {
            url: "{{ route('gettimesheetdata') }}",
            data: function (d) {
                d.auth_id = $('#tbl_filter_employee').val();
                d.project_id = $('#tbl_filter_project').val();
                d.from_date = $('#tbl_filter_from_date').val();
                d.to_date = $('#tbl_filter_to_date').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'username', name: 'user.name' },
            { data: 'date', name: 'date' },
            { data: 'task_title', name: 'task.title' },
            { data: 'description', name: 'description' },
            { data: 'start_time', name: 'start_time' },
            { data: 'end_time', name: 'end_time' },
            { data: 'total_time_each', name: 'total_time_each' },
            { data: 'document', name: 'document', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[2, 'desc']]
    });

    /* ============================================================== */
    /* SELECT2 SEARCH FIELD PLACEHOLDER & VISIBILITY ENGINE           */
    /* ============================================================== */
    function applySelect2Placeholder(targetEl) {
        const containers = document.querySelectorAll('.select2-container--open');
        containers.forEach(function (container) {
            const searchBox = container.querySelector('.select2-search--dropdown');
            if (searchBox) {
                searchBox.classList.remove('select2-search--hide');
                searchBox.style.setProperty('display', 'block', 'important');
                searchBox.style.setProperty('visibility', 'visible', 'important');
            }
            const searchField = container.querySelector('.select2-search__field');
            if (searchField) {
                searchField.style.setProperty('display', 'block', 'important');
                searchField.style.setProperty('visibility', 'visible', 'important');
                
                const targetId = targetEl ? (targetEl.id || $(targetEl).attr('id') || '') : '';
                let placeholderText = 'enter employ name and code';
                if (targetId === 'tbl_filter_project' || targetId === 'modal_project_id') {
                    placeholderText = 'Search project name...';
                } else if (targetId === 'modal_task_id') {
                    placeholderText = 'Search task title...';
                }
                
                searchField.setAttribute('placeholder', placeholderText);
                searchField.placeholder = placeholderText;
                searchField.setAttribute('aria-label', placeholderText);
            }
        });
    }

    // 1. Listen for open event on document with multiple timing retries
    $(document).on('select2:open', function (e) {
        [0, 10, 30, 70, 150, 300].forEach(function (ms) {
            setTimeout(function () {
                applySelect2Placeholder(e.target);
            }, ms);
        });
    });

    // 2. Direct event on any focus, click, input in select2 search field
    $(document).on('focus focusin click input keydown', '.select2-search__field', function () {
        if (!this.getAttribute('placeholder') || this.getAttribute('placeholder') === '') {
            applySelect2Placeholder(null);
        }
    });

    // 3. MutationObserver watching for select2 dropdown insertion in DOM
    const select2PlaceholderObserver = new MutationObserver(function () {
        const openContainers = document.querySelectorAll('.select2-container--open');
        if (openContainers.length > 0) {
            applySelect2Placeholder(null);
        }
    });
    select2PlaceholderObserver.observe(document.body, { childList: true, subtree: true });

    // Initialize Searchable Select2 for Filter Dropdowns
    if (window.jQuery && $.fn.select2) {
        // Tab 1: Timeline Employee Select
        $('#timeline_employee_select').select2({
            placeholder: "Search Employee Name or Code...",
            minimumResultsForSearch: 0,
            width: '100%'
        }).on('select2:open', function () {
            applySelect2Placeholder(this);
            setTimeout(() => applySelect2Placeholder(this), 20);
            setTimeout(() => applySelect2Placeholder(this), 80);
        }).on('select2:select', function () {
            $('#timelineFilterForm').submit();
        });

        // Tab 2: Table Employee Filter
        $('#tbl_filter_employee').select2({
            placeholder: "All Employees (Search...)",
            minimumResultsForSearch: 0,
            width: '100%'
        }).on('select2:open', function () {
            applySelect2Placeholder(this);
            setTimeout(() => applySelect2Placeholder(this), 20);
            setTimeout(() => applySelect2Placeholder(this), 80);
        }).on('change', function () {
            table.ajax.reload();
        });

        // Tab 2: Table Project Filter
        $('#tbl_filter_project').select2({
            placeholder: "All Projects (Search...)",
            minimumResultsForSearch: 0,
            width: '100%'
        }).on('select2:open', function () {
            applySelect2Placeholder(this);
            setTimeout(() => applySelect2Placeholder(this), 20);
            setTimeout(() => applySelect2Placeholder(this), 80);
        }).on('change', function () {
            table.ajax.reload();
        });

        // Modal Select2 initialization when opened
        $('#modalAddTimesheet').on('shown.bs.modal', function () {
            $('#modal_employee_id').select2({
                dropdownParent: $('#modalAddTimesheet'),
                placeholder: "Search / Select Employee",
                minimumResultsForSearch: 0,
                width: '100%'
            }).on('select2:open', function () {
                applySelect2Placeholder(this);
                setTimeout(() => applySelect2Placeholder(this), 20);
                setTimeout(() => applySelect2Placeholder(this), 80);
            });
            $('#modal_project_id').select2({
                dropdownParent: $('#modalAddTimesheet'),
                placeholder: "Select Assigned Project",
                minimumResultsForSearch: 0,
                width: '100%'
            }).on('select2:open', function () {
                applySelect2Placeholder(this);
                setTimeout(() => applySelect2Placeholder(this), 20);
                setTimeout(() => applySelect2Placeholder(this), 80);
            });
        });

        // When modal employee changes via Select2, fire change event to reload projects
        $('#modal_employee_id').on('select2:select change', function () {
            const evt = new Event('change');
            modalEmployeeSelect?.dispatchEvent(evt);
        });
    }

    $('#btnFilterTable').on('click', function () {
        table.ajax.reload();
    });

    $('#btnResetTableFilter').on('click', function () {
        $('#tbl_filter_employee').val('all').trigger('change');
        $('#tbl_filter_project').val('all').trigger('change');
        $('#tbl_filter_from_date').val('');
        $('#tbl_filter_to_date').val('');
        table.ajax.reload();
    });

    // Handle view description click
    $(document).on('click', '.view-description', function () {
        const title = $(this).data('title') || 'Work Activity Details';
        const description = $(this).data('description') || 'No description available.';
        $('#descModalTitle').html(`<i class="ri-file-text-line me-1 text-primary"></i> ${title}`);
        $('#descModalBody').html(description);
        const modal = new bootstrap.Modal(document.getElementById('modalViewDescription'));
        modal.show();
    });

    /* ============================================================== */
    /* 4. DELETE TIMESHEET ENTRY                                      */
    /* ============================================================== */
    $(document).on('click', '.btn-delete-timesheet', function () {
        const id = $(this).data('id');
        if (!confirm('Are you sure you want to delete this timesheet entry?')) return;

        fetch(`/timesheet/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const timelineRow = document.getElementById(`timeline-row-${id}`);
                if (timelineRow) {
                    timelineRow.remove();
                }
                table.ajax.reload(null, false);
            } else {
                alert(data.message || 'Failed to delete timesheet.');
            }
        })
        .catch(err => {
            console.error(err);
            alert('An unexpected error occurred.');
        });
    });

    /* ============================================================== */
    /* 5. FULLCALENDAR INITIALIZATION (TAB 3)                         */
    /* ============================================================== */
    let calendarEl = document.getElementById('calendar');
    let calendar = null;

    $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        if (e.target.id === 'calendar-tab') {
            if (!calendar && calendarEl) {
                calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay'
                    },
                    events: "{{ route('timefetch-events') }}",
                    dateClick: function (info) {
                        window.location.href = `{{ route('timesheet.index') }}?auth_id={{ $selectedEmployee->id }}&date=${info.dateStr}`;
                    },
                    eventClick: function (info) {
                        const eventDate = info.event.startStr.split('T')[0];
                        window.location.href = `{{ route('timesheet.index') }}?auth_id={{ $selectedEmployee->id }}&date=${eventDate}`;
                    }
                });
                calendar.render();
            } else if (calendar) {
                calendar.updateSize();
            }
        } else if (e.target.id === 'table-tab') {
            if (window.jQuery && $.fn.select2) {
                $('#tbl_filter_employee').select2({ width: '100%' });
                $('#tbl_filter_project').select2({ width: '100%' });
            }
            table.columns.adjust().draw();
        }
    });
});
</script>
@endsection
