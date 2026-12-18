@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/time-rules-register.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div class="time-rules-page">

    <!-- BREADCRUMB -->
    <div class="breadcrumb-text">
        <a href="{{ url('/reports') }}" class="text-decoration-none text-muted"><i class="ri-arrow-left-s-line"></i> Reports</a> / Attendance Reports / Time Rules Register
    </div>

    <!-- PAGE HEADER -->
    <div class="page-head">
        <div>
            <h4 class="page-title">Time Rules Register</h4>
        <p class="page-subtitle">
            Shows the applicability of time rules and their effect on attendance.
        </p>
        </div>
        <div>
            <a href="{{ route('report') }}" class="btn-back-reports">
                <i class="ri-arrow-left-line"></i> Back to Reports
            </a>
        </div>
    </div>

    <!-- FILTER AREA -->
    <form method="GET" action="{{ route('time_rules_register') }}" id="timeRulesFilterForm">
        <div class="filter-card">
            <!-- ROW 1: Location, Department, Cost Center -->
            <div class="filter-grid">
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
            </div>

            <!-- ROW 2: Month Navigation, Employee, Action Buttons -->
            <div class="report-action-row">
                <div class="month-nav-group">
                    <button type="button" class="month-nav-btn" id="prevMonth" title="Previous Month">
                        <i class="ri-arrow-left-s-line"></i>
                    </button>

                    <div class="month-display" id="monthText">{{ $monthText }}</div>
                    <input type="hidden" name="month" id="monthInput" value="{{ $monthDate->format('Y-m') }}">

                    <button type="button" class="month-nav-btn" id="nextMonth" title="Next Month">
                        <i class="ri-arrow-right-s-line"></i>
                    </button>
                </div>

                <div class="employee-select-wrap">
                    <select name="employee_id" class="form-select select2-employee" style="width: 100%;">
                        <option value="">All Employees</option>
                        @foreach($employeesList as $emp)
                            <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>
                                {{ $emp->first_name }} {{ $emp->last_name }} ({{ $emp->employee_code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="btn-group-actions">
                    <button type="submit" name="action" value="view" class="btn-action view-btn">
                        <i class="ri-grid-fill"></i> View
                    </button>

                    <button type="submit" name="action" value="export_excel" class="btn-action export-btn">
                        <i class="ri-file-excel-2-line"></i> Export (EXCEL)
                    </button>

                    <button type="button" class="btn-action export-btn" onclick="window.print()">
                        <i class="ri-file-pdf-2-line"></i> Export (PDF)
                    </button>
                </div>
            </div>
        </div>
    </form>

    <!-- REPORT TABLE CARD -->
    <div class="report-table-card">
        <div class="table-responsive">
            <table class="report-table">
                <thead>
                    <tr>
                        <th style="width: 140px;">DATE</th>
                        <th style="width: 180px;">SHIFT TIMING</th>
                        <th style="width: 180px;">ACTUAL TIMING</th>
                        <th style="width: 100px;">RULE #</th>
                        <th style="width: 80px;" class="text-center">HIT #</th>
                        <th>DESCRIPTION</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reportData as $empData)
                        @php
                            $emp = $empData['employee'];
                            $empName = trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? ''));
                            $empCode = $emp->employee_code ?? '-';
                            $hits = $empData['hits'] ?? [];
                        @endphp
                        <!-- EMPLOYEE HEADER ROW -->
                        <tr class="emp-header-row">
                            <td colspan="6">
                                <span class="emp-group-title">{{ $empName }} ({{ $empCode }})</span>
                            </td>
                        </tr>

                        @if(empty($hits))
                            <tr class="no-hits-row">
                                <td colspan="6" class="no-hits-text">
                                    No hits
                                </td>
                            </tr>
                        @else
                            @foreach($hits as $hit)
                                <tr class="hit-row">
                                    <td class="date-cell">{{ $hit['date'] }}</td>
                                    <td class="shift-cell">
                                        <div class="shift-time">{{ explode("\n", $hit['shift'])[0] ?? '' }}</div>
                                        <div class="shift-name">{{ explode("\n", $hit['shift'])[1] ?? 'Morning Shift' }}</div>
                                    </td>
                                    <td class="actual-cell">{{ $hit['actual'] }}</td>
                                    <td class="rule-cell">{{ $hit['rule_id'] }}</td>
                                    <td class="hit-num-cell text-center">{{ $hit['hit'] }}</td>
                                    <td class="desc-cell">{{ $hit['desc'] }}</td>
                                </tr>
                            @endforeach
                        @endif
                    @empty
                        <tr>
                            <td colspan="6" class="empty-message text-center p-4">
                                No employees found for the selected criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(isset($paginatedEmployees) && $paginatedEmployees->hasPages())
            <div class="pagination-footer">
                <div class="page-info">
                    Showing <b>{{ $paginatedEmployees->firstItem() }}</b> to <b>{{ $paginatedEmployees->lastItem() }}</b> of <b>{{ $paginatedEmployees->total() }}</b> employees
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    $('.select2-employee').select2({
        placeholder: "All Employees",
        allowClear: true
    });

    const monthText = document.getElementById("monthText");
    const monthInput = document.getElementById("monthInput");
    const prevMonth = document.getElementById("prevMonth");
    const nextMonth = document.getElementById("nextMonth");
    const form = document.getElementById("timeRulesFilterForm");

    // Parse initial month from monthInput (e.g. "2026-09")
    const parts = monthInput.value.split("-");
    let currentYear = parseInt(parts[0], 10);
    let currentMonth = parseInt(parts[1], 10) - 1; // 0-indexed

    function updateMonthDisplay() {
        const d = new Date(currentYear, currentMonth, 1);
        const monthShort = d.toLocaleString("en-US", { month: "short" }).toUpperCase();
        monthText.textContent = `${monthShort}-${currentYear}`;
        
        const mStr = String(currentMonth + 1).padStart(2, '0');
        monthInput.value = `${currentYear}-${mStr}`;
    }

    prevMonth.addEventListener("click", function () {
        currentMonth--;
        if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
        }
        updateMonthDisplay();
        form.submit();
    });

    nextMonth.addEventListener("click", function () {
        currentMonth++;
        if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
        }
        updateMonthDisplay();
        form.submit();
    });
});
</script>
@endsection