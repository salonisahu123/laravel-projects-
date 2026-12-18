@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/daily-attendance.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<div class="daily-attendance-page">

    <!-- BREADCRUMB -->
    <div class="breadcrumb-text">
        <a href="{{ url('/reports') }}" class="text-decoration-none text-muted"><i class="ri-arrow-left-s-line"></i> Reports</a> / Attendance Reports / Daily Attendance
    </div>

    <!-- PAGE HEADER -->
    <div class="page-head">
        <div>
            <h4 class="page-title">Daily Attendance</h4>
        <p class="page-subtitle">
            View daily attendance with punch in/out details
        </p>
        </div>
        <div>
            <a href="{{ route('report') }}" class="btn-back-reports">
                <i class="ri-arrow-left-line"></i> Back to Reports
            </a>
        </div>
    </div>

    <!-- FILTER AREA -->
    <form method="GET" action="{{ route('daily_attendance') }}" id="dailyAttendanceForm">
        <input type="hidden" name="action" id="actionInput" value="">

        <div class="filter-card">
            <!-- ROW 1: Business Unit, Location, Cost Center, Department -->
            <div class="filter-grid-row-1">
                <div class="filter-box">
                    <label>Business Unit</label>
                    <select name="business_unit_id" class="form-select">
                        <option value="">All Business Units</option>
                        @foreach($businessUnits as $bu)
                            <option value="{{ $bu->id }}" {{ request('business_unit_id') == $bu->id ? 'selected' : '' }}>
                                {{ $bu->unit_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-box">
                    <label>Location</label>
                    <select name="location_id" class="form-select">
                        <option value="">All Locations</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-box">
                    <label>Cost Center</label>
                    <select name="cost_center_id" class="form-select">
                        <option value="">All Cost Centers</option>
                        @foreach($costCenters as $cc)
                            <option value="{{ $cc->id }}" {{ request('cost_center_id') == $cc->id ? 'selected' : '' }}>
                                {{ $cc->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-box">
                    <label>Department</label>
                    <select name="department_id" class="form-select">
                        <option value="">All Departments</option>
                        @foreach($departments as $dep)
                            <option value="{{ $dep->id }}" {{ request('department_id') == $dep->id ? 'selected' : '' }}>
                                {{ $dep->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- ROW 2: From, To, Employee -->
            <div class="filter-grid-row-2">
                <div class="filter-box date-box">
                    <label>From</label>
                    <input type="date" name="from_date" class="form-control" value="{{ $fromDate }}">
                </div>

                <div class="filter-box date-box">
                    <label>To</label>
                    <input type="date" name="to_date" class="form-control" value="{{ $toDate }}">
                </div>

                <div class="filter-box employee-search-box">
                    <label>Employee</label>
                    <input type="text" name="employee" class="form-control" placeholder="Filter by Employee" value="{{ request('employee') }}">
                </div>
            </div>

            <!-- ROW 3: Action Buttons -->
            <div class="action-row">
                <button type="submit" class="btn-action">
                    <i class="ri-table-line"></i> View
                </button>

                <button type="button" class="btn-action btn-download" id="downloadBtn">
                    <i class="ri-file-text-line"></i> Download
                </button>
            </div>
        </div>
    </form>

    <!-- PUNCH LEGEND BAR -->
    <div class="punch-legend-card">
        <div class="punch-legend-title">Punch Legend:</div>
        <div class="punch-legend-items">
            <span class="legend-badge badge-remote"><i class="ri-map-pin-user-line"></i> Remote</span>
            <span class="legend-badge badge-selfie"><i class="ri-camera-lens-line"></i> Selfie</span>
            <span class="legend-badge badge-web-chat"><i class="ri-global-line"></i> Web/Chat</span>
            <span class="legend-badge badge-qr-scan"><i class="ri-qr-code-line"></i> QR Scan</span>
            <span class="legend-badge badge-lens"><i class="ri-focus-3-line"></i> Runtime Lens</span>
            <span class="legend-badge badge-bio-fetch"><i class="ri-fingerprint-line"></i> Biometric Fetch</span>
            <span class="legend-badge badge-bio-sync"><i class="ri-refresh-line"></i> Biometric Sync</span>
            <span class="legend-badge badge-manual"><i class="ri-edit-line"></i> Manual</span>
            <span class="legend-badge badge-excel-import"><i class="ri-file-excel-line"></i> Excel Import</span>
            <span class="legend-badge badge-missed"><i class="ri-error-warning-line"></i> Missed</span>
            <span class="legend-badge badge-time-relax"><i class="ri-time-line"></i> Time Relax.</span>
            <span class="legend-badge badge-travel"><i class="ri-car-line"></i> Travel</span>
            <span class="legend-badge badge-api"><i class="ri-code-s-slash-line"></i> API</span>
        </div>
    </div>

    <!-- REPORT TABLE CARD -->
    <div class="report-table-card">
        <div class="table-responsive">
            <table class="report-table">
                <thead>
                    <tr>
                        <th style="width: 140px;">DATE</th>
                        <th style="width: 220px;">EMPLOYEE</th>
                        <th style="width: 160px;">SHIFT</th>
                        <th style="width: 130px;" class="text-center">STATUS</th>
                        <th style="width: 170px;">FIRST IN</th>
                        <th style="width: 170px;">LAST OUT</th>
                        <th style="width: 110px;" class="text-center">WORK TIME</th>
                        <th>PUNCH LOGS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reportData as $row)
                        @php
                            $emp = $row['employee'];
                            $empName = trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? ''));
                            $empCode = $emp->employee_code ?? '-';
                            $wp = $emp->workProfiles->first() ?? $emp->currentWorkProfile;
                            $dept = $wp && $wp->department ? $wp->department->name : '-';
                        @endphp
                        <tr>
                            <td class="date-col">
                                {{ $row['date'] }}
                            </td>
                            <td>
                                <div class="emp-name-main">{{ $empName }}</div>
                                <div class="emp-dept-sub">{{ $dept }} ({{ $empCode }})</div>
                            </td>
                            <td>
                                <div class="shift-info">{{ $row['shift'] }}</div>
                            </td>
                            <td class="text-center">
                                <span class="status-badge {{ $row['status_class'] }}">{{ $row['status'] }}</span>
                                @if($row['late_by'] !== '-')
                                    <span class="late-tag" title="Late Arrival">L {{ $row['late_by'] }}</span>
                                @endif
                            </td>
                            <td>
                                @if($row['first_in_time'] !== '-')
                                    <div class="time-val">{{ $row['first_in_time'] }}</div>
                                    @if($row['first_in_type'])
                                        <span class="legend-badge {{ $row['first_in_type']['class'] }} mt-1">
                                            <i class="{{ $row['first_in_type']['icon'] }}"></i> {{ $row['first_in_type']['name'] }}
                                        </span>
                                    @endif
                                    @if(!empty($row['first_in_location']))
                                        <div class="punch-loc-sub" title="{{ $row['first_in_location'] }}">
                                            <i class="ri-map-pin-line"></i> {{ $row['first_in_location'] }}
                                        </div>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($row['last_out_time'] !== '-')
                                    <div class="time-val">{{ $row['last_out_time'] }}</div>
                                    @if($row['last_out_type'])
                                        <span class="legend-badge {{ $row['last_out_type']['class'] }} mt-1">
                                            <i class="{{ $row['last_out_type']['icon'] }}"></i> {{ $row['last_out_type']['name'] }}
                                        </span>
                                    @endif
                                    @if(!empty($row['last_out_location']))
                                        <div class="punch-loc-sub" title="{{ $row['last_out_location'] }}">
                                            <i class="ri-map-pin-line"></i> {{ $row['last_out_location'] }}
                                        </div>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="work-time-val">{{ $row['total_work_time'] }}</span>
                            </td>
                            <td>
                                @if(!empty($row['punch_logs']) && count($row['punch_logs']) > 0)
                                    <div class="d-flex flex-wrap align-items-center">
                                        @foreach($row['punch_logs'] as $p)
                                            @if($p['in_time'])
                                                <span class="punch-log-item" title="Punch In{{ $p['in_location'] ? ' at ' . $p['in_location'] : '' }}">
                                                    <i class="ri-arrow-right-circle-line text-success"></i> {{ $p['in_time'] }}
                                                    @if($p['in_type'])
                                                        <span class="legend-badge {{ $p['in_type']['class'] }}" style="padding: 1px 5px; font-size: 10px;">{{ $p['in_type']['name'] }}</span>
                                                    @endif
                                                </span>
                                            @endif
                                            @if($p['out_time'])
                                                <span class="punch-log-item" title="Punch Out{{ $p['out_location'] ? ' at ' . $p['out_location'] : '' }}">
                                                    <i class="ri-arrow-left-circle-line text-danger"></i> {{ $p['out_time'] }}
                                                    @if($p['out_type'])
                                                        <span class="legend-badge {{ $p['out_type']['class'] }}" style="padding: 1px 5px; font-size: 10px;">{{ $p['out_type']['name'] }}</span>
                                                    @endif
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-message text-center p-5 text-muted">
                                <i class="ri-calendar-check-line fs-2 mb-2 d-block text-secondary"></i>
                                No attendance records found for the selected criteria and date range.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(isset($paginatedEmployees) && $paginatedEmployees->hasPages())
            <div class="pagination-footer">
                <div class="page-info">
                    Showing <b>{{ $paginatedEmployees->firstItem() }}</b> to <b>{{ $paginatedEmployees->lastItem() }}</b> of <b>{{ $paginatedEmployees->total() }}</b> records
                </div>
                <div class="pagination-links-wrap">
                    {{ $paginatedEmployees->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>

</div>

@endsection

@section('script')
<script src="{{ asset('assets/admin/js/daily-attendance.js') }}"></script>
@endsection
