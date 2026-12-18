@extends('layouts.master')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/admin/css/attendance-register.css') }}?v={{ time() }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<div class="attendance-register-page">

    <!-- BREADCRUMB -->
    <div class="breadcrumb-text">
        <a href="{{ url('/reports') }}" class="text-decoration-none text-muted"><i class="ri-arrow-left-s-line"></i> Reports</a> / Attendance Reports / Attendance Register
    </div>

    <!-- TOP HEADER -->
    <div class="top-head d-flex justify-content-between align-items-center">
        <div>
            <h4 class="page-title">Attendance Register</h4>
            <p class="page-subtitle">
                Download details of attendance during a given date range with optional information like time punches, strikes and time summary.
            </p>
        </div>
        <div>
            <a href="{{ route('report') }}" class="btn-back-reports me-2"><i class="ri-arrow-left-line"></i> Back to Reports</a>
            <a href="{{ route('attendance_register') }}" class="btn-reset-filters">
                <i class="ri-refresh-line"></i> Reset Filters
            </a>
        </div>
    </div>

    <!-- FILTER & OPTIONS FORM -->
    <form method="GET" action="{{ route('attendance_register') }}" id="attendanceFilterForm">
        <div class="filter-card">
            <!-- ROW 1: Location, Cost Center, Department -->
            <div class="filter-row-1">
                <div class="filter-col">
                    <label>Location</label>
                    <select name="location_id" class="form-select filter-select">
                        <option value="">All Locations</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-col">
                    <label>Cost Center</label>
                    <select name="cost_center_id" class="form-select filter-select">
                        <option value="">All Cost Centers</option>
                        @foreach($costCenters as $cc)
                            <option value="{{ $cc->id }}" {{ request('cost_center_id') == $cc->id ? 'selected' : '' }}>{{ $cc->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-col">
                    <label>Department</label>
                    <select name="department_id" class="form-select filter-select">
                        <option value="">All Departments</option>
                        @foreach($departments as $dep)
                            <option value="{{ $dep->id }}" {{ request('department_id') == $dep->id ? 'selected' : '' }}>{{ $dep->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- ROW 2: From Date, To Date, Employee, Action Buttons -->
            <div class="filter-row-2">
                <div class="filter-col date-col-item">
                    <label>From</label>
                    <div class="date-input-wrap">
                        <input type="text" name="from_date" id="from_date_picker" class="date-input single-date-picker" 
                               value="{{ \Carbon\Carbon::parse($fromDate)->format('d-m-Y') }}" placeholder="DD-MM-YYYY">
                        <i class="ri-calendar-line date-icon-right"></i>
                    </div>
                </div>

                <div class="filter-col date-col-item">
                    <label>To</label>
                    <div class="date-input-wrap">
                        <input type="text" name="to_date" id="to_date_picker" class="date-input single-date-picker" 
                               value="{{ \Carbon\Carbon::parse($toDate)->format('d-m-Y') }}" placeholder="DD-MM-YYYY">
                        <i class="ri-calendar-line date-icon-right"></i>
                    </div>
                </div>

                <div class="filter-col emp-col">
                    <label>Employee</label>
                    <select name="employee_id" class="form-select select2-employee" style="width:100%">
                        <option value="">Search employee</option>
                        @foreach($employeesList as $emp)
                            <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>
                                {{ $emp->first_name }} {{ $emp->last_name }} ({{ $emp->employee_code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="action-buttons-wrap">
                    <button type="submit" name="action" value="view" class="btn-action btn-view">
                        <i class="ri-eye-line"></i> View
                    </button>
                    <button type="submit" name="action" value="download" class="btn-action btn-download">
                        <i class="ri-download-2-line"></i> Download
                    </button>
                </div>
            </div>
        </div>

        <!-- REPORT OPTIONS -->
        <div class="report-options-card">
            <h5 class="options-title">Report Options</h5>

            <div class="options-content">
                <div class="radio-group">
                    <label class="radio-label">
                        <input type="radio" name="record_status" value="all" {{ request('record_status', 'all') == 'all' ? 'checked' : '' }} onchange="document.getElementById('attendanceFilterForm').submit()">
                        <span>All Records</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="record_status" value="active" {{ request('record_status') == 'active' ? 'checked' : '' }} onchange="document.getElementById('attendanceFilterForm').submit()">
                        <span>Active Records</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="record_status" value="inactive" {{ request('record_status') == 'inactive' ? 'checked' : '' }} onchange="document.getElementById('attendanceFilterForm').submit()">
                        <span>Inactive Records</span>
                    </label>
                </div>

                <div class="switch-group">
                    <label class="switch-label">
                        <input type="checkbox" name="show_punches" value="1" {{ $showPunches ? 'checked' : '' }} onchange="document.getElementById('attendanceFilterForm').submit()">
                        <span class="slider"></span>
                        <span class="switch-text">Show Time Punches</span>
                    </label>

                    <label class="switch-label">
                        <input type="checkbox" name="show_strikes" value="1" {{ $showStrikes ? 'checked' : '' }} onchange="document.getElementById('attendanceFilterForm').submit()">
                        <span class="slider"></span>
                        <span class="switch-text">Show Strikes</span>
                    </label>

                    <label class="switch-label">
                        <input type="checkbox" name="show_summary" value="1" {{ $showSummary ? 'checked' : '' }} onchange="document.getElementById('attendanceFilterForm').submit()">
                        <span class="slider"></span>
                        <span class="switch-text">Show Time Summary</span>
                    </label>
                </div>
            </div>
        </div>
    </form>

    <!-- LEGENDS -->
    <div class="legends-row">
        <span><b>EC</b> - Early Coming</span> |
        <span><b>LC</b> - Late Coming</span> |
        <span><b>LL</b> - Late Lunch</span> |
        <span><b>EG</b> - Early Going</span> |
        <span><b>LG</b> - Late Going</span>
    </div>

    <!-- REPORT RESULT CONTAINER -->
    <div class="report-result-card">
        @if(empty($reportData) || count($reportData) === 0)
            <div class="empty-state">
                <i class="ri-file-list-3-line empty-icon"></i>
                <h6>No Attendance Records Found</h6>
                <p>Please select a different location, department, or date range and click <b>View</b>.</p>
            </div>
        @else
            <div class="table-container">
                <table class="table attendance-report-table">
                    <thead>
                        <tr>
                            <th class="sticky-col col-sn text-center">SN</th>
                            <th class="sticky-col col-emp text-start">EMPLOYEE</th>
                            <th class="sticky-col col-loc text-start">LOCATION</th>
                            <th class="sticky-col col-dept text-start">DEPARTMENT</th>
                            <th class="sticky-col col-desig text-start">DESIGNATION</th>

                            @foreach($dates as $date)
                                @php
                                    $carbonDate = \Carbon\Carbon::parse($date);
                                    $isSunday = $carbonDate->isSunday();
                                    $dateFormatted = strtoupper($carbonDate->format('d-M-Y'));
                                    $dayOfWeek = strtoupper($carbonDate->format('D'));
                                @endphp
                                <th class="text-center date-header {{ $isSunday ? 'col-sunday' : '' }}">
                                    <div class="date-top">{{ $dateFormatted }}</div>
                                    <div class="date-day">{{ $dayOfWeek }}</div>
                                </th>
                            @endforeach

                            @if($showSummary)
                                <th class="text-center summary-header">PRESENTS</th>
                                <th class="text-center summary-header">ABSENTS</th>
                                <th class="text-center summary-header">WEEK OFFS</th>
                                <th class="text-center summary-header">HOLIDAYS</th>
                                <th class="text-center summary-header">COMP OFF</th>
                                <th class="text-center summary-header">CASUAL LEAVE</th>
                                <th class="text-center summary-header">UNPAID LEAVE</th>
                                <th class="text-center summary-header">TOUR / TRAINING</th>
                                <th class="text-center summary-header">PAID DAYS</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reportData as $index => $row)
                            @php
                                $emp = $row['employee'];
                                $empName = trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? ''));
                                $empCode = $emp->employee_code ?? '-';
                                $empLoc = $emp->workProfiles->first()?->location?->name ?? '-';
                                $empDep = $emp->workProfiles->first()?->department?->name ?? ($emp->department ?? '-');
                                $empDes = $emp->workProfiles->first()?->designation?->name ?? ($emp->designation ?? '-');
                                $sn = isset($paginatedEmployees) && $paginatedEmployees ? ($paginatedEmployees->firstItem() + $index) : ($index + 1);
                            @endphp
                            <tr>
                                <td class="sticky-col col-sn text-center">{{ $sn }}</td>
                                <td class="sticky-col col-emp">
                                    <div class="emp-name">{{ $empName }}</div>
                                    <div class="emp-code">{{ $empCode }}</div>
                                </td>
                                <td class="sticky-col col-loc">{{ $empLoc }}</td>
                                <td class="sticky-col col-dept">{{ $empDep }}</td>
                                <td class="sticky-col col-desig">{{ $empDes }}</td>

                                @foreach($dates as $date)
                                    @php
                                        $carbonDate = \Carbon\Carbon::parse($date);
                                        $isSunday = $carbonDate->isSunday();
                                        $dayData = $row['attendance'][$date] ?? null;
                                        $status = $dayData['status'] ?? 'A';
                                        $isLate = $dayData['is_late'] ?? false;
                                        $punches = $dayData['punches'] ?? [];
                                        $hasStrike = $dayData['has_strike'] ?? false;

                                        $badgeClass = 'badge-absent';
                                        if ($status === 'P') $badgeClass = 'badge-present';
                                        elseif ($status === 'W') $badgeClass = 'badge-wo';
                                        elseif ($status === 'CL') $badgeClass = 'badge-cl';
                                        elseif ($status === 'T') $badgeClass = 'badge-tour';
                                        elseif ($status === 'P/A') $badgeClass = 'badge-half';
                                        elseif ($status === 'H') $badgeClass = 'badge-holiday';
                                        elseif ($status === 'CO') $badgeClass = 'badge-compoff';
                                        elseif ($status === 'UL') $badgeClass = 'badge-unpaid';
                                    @endphp
                                    <td class="text-center cell-day {{ $isSunday ? 'cell-sunday' : '' }}">
                                        <span class="status-badge {{ $badgeClass }}">{{ $status }}</span>

                                        @if($isLate)
                                            <div class="late-tag">LC</div>
                                        @endif

                                        @if($showPunches && count($punches) > 0)
                                            <div class="punches-wrap">
                                                @foreach($punches as $punch)
                                                    <span class="punch-time">{{ $punch }}</span>
                                                @endforeach
                                            </div>
                                        @endif

                                        @if($showStrikes && $hasStrike)
                                            <div class="strike-badge">STRIKE</div>
                                        @endif
                                    </td>
                                @endforeach

                                @if($showSummary)
                                    <td class="text-center summary-cell">{{ number_format($row['summary']['present'], 1) }}</td>
                                    <td class="text-center summary-cell">{{ number_format($row['summary']['absent'], 1) }}</td>
                                    <td class="text-center summary-cell">{{ number_format($row['summary']['week_off'], 1) }}</td>
                                    <td class="text-center summary-cell">{{ number_format($row['summary']['holiday'], 1) }}</td>
                                    <td class="text-center summary-cell">{{ $row['summary']['comp_off'] }}</td>
                                    <td class="text-center summary-cell">{{ $row['summary']['casual_leave'] }}</td>
                                    <td class="text-center summary-cell">{{ $row['summary']['unpaid_leave'] }}</td>
                                    <td class="text-center summary-cell">{{ $row['summary']['tour_training'] }}</td>
                                    <td class="text-center summary-cell fw-bold">{{ number_format($row['summary']['paid_days'], 2) }}</td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if(isset($paginatedEmployees) && $paginatedEmployees && $paginatedEmployees->hasPages())
                <div class="pagination-footer">
                    <div class="page-info">
                        Showing <b>{{ $paginatedEmployees->firstItem() }}</b> to <b>{{ $paginatedEmployees->lastItem() }}</b> of <b>{{ $paginatedEmployees->total() }}</b> employees
                    </div>
                    <div>
                        {{ $paginatedEmployees->links() }}
                    </div>
                </div>
            @endif
        @endif
    </div>

</div>

@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    $(document).ready(function() {
        $('.select2-employee').select2({
            placeholder: "Search employee",
            allowClear: true
        });

        // Initialize single Flatpickr pickers for From & To
        flatpickr("#from_date_picker", {
            dateFormat: "d-m-Y",
            allowInput: true
        });

        flatpickr("#to_date_picker", {
            dateFormat: "d-m-Y",
            allowInput: true
        });
    });
</script>
@endsection