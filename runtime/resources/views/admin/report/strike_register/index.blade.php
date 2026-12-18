@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/strike-register.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div class="strike-register-page">

    <!-- BREADCRUMB -->
    <div class="breadcrumb-text">
        <a href="{{ url('/reports') }}" class="text-decoration-none text-muted"><i class="ri-arrow-left-s-line"></i> Reports</a> / Attendance Reports / Strikes Register
    </div>

    <!-- PAGE HEADER -->
    <div class="page-head">
        <div>
            <h4 class="page-title">Strike Register</h4>
        <p class="page-subtitle">
            Shows strikes by dates and optionally also displays deduction, if any, applied on strikes.
        </p>
        </div>
        <div>
            <a href="{{ route('report') }}" class="btn-back-reports">
                <i class="ri-arrow-left-line"></i> Back to Reports
            </a>
        </div>
    </div>

    <!-- FILTER AREA -->
    <form method="GET" action="{{ route('strike_register') }}" id="strikeFilterForm">
        <div class="filter-card">
            <!-- ROW 1: Location, Department, Cost Center, Deduction -->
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

                <div class="filter-box deduction-box">
                    <label>Deduction</label>
                    <select name="deduction" class="form-select">
                        <option value="">- Select -</option>
                        <option value="all" {{ request('deduction') == 'all' ? 'selected' : '' }}>All</option>
                        <option value="with_deductions" {{ request('deduction') == 'with_deductions' ? 'selected' : '' }}>Deductions Only</option>
                        <option value="no_deductions" {{ request('deduction') == 'no_deductions' ? 'selected' : '' }}>No Deductions</option>
                        <option value="Fixed" {{ request('deduction') == 'Fixed' ? 'selected' : '' }}>Fixed</option>
                        <option value="Half Day" {{ request('deduction') == 'Half Day' ? 'selected' : '' }}>Half Day</option>
                        <option value="Full Day" {{ request('deduction') == 'Full Day' ? 'selected' : '' }}>Full Day</option>
                        <option value="Per Day" {{ request('deduction') == 'Per Day' ? 'selected' : '' }}>Per Day</option>
                        <option value="Per Hour" {{ request('deduction') == 'Per Hour' ? 'selected' : '' }}>Per Hour</option>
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
                        <th style="width: 220px;">SHIFT</th>
                        <th style="width: 180px;">STRIKE</th>
                        <th style="width: 110px;" class="text-center">STRIKE COUNT</th>
                        <th style="width: 130px;" class="text-end">BASE AMOUNT</th>
                        <th style="width: 160px;">DEDUCTION (TYPE)</th>
                        <th style="width: 130px;" class="text-end">DEDUCTION</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reportData as $empData)
                        @php
                            $emp = $empData['employee'];
                            $empName = trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? ''));
                            $empCode = $emp->employee_code ?? '-';
                            $strikes = $empData['strikes'] ?? [];
                        @endphp
                        <!-- EMPLOYEE HEADER ROW -->
                        <tr class="emp-header-row">
                            <td colspan="7">
                                <span class="emp-group-title">{{ $empName }} ({{ $empCode }})</span>
                            </td>
                        </tr>

                        @if(empty($strikes))
                            <tr class="no-hits-row">
                                <td colspan="7" class="no-hits-text">
                                    No strikes recorded
                                </td>
                            </tr>
                        @else
                            @foreach($strikes as $strk)
                                <tr class="strike-row">
                                    <td class="date-cell">{{ $strk['date'] }}</td>
                                    <td class="shift-cell">
                                        <div class="shift-time">{{ explode("\n", $strk['shift'])[0] ?? '' }}</div>
                                        <div class="shift-name">{{ explode("\n", $strk['shift'])[1] ?? 'Morning Shift' }}</div>
                                    </td>
                                    <td class="strike-cell">
                                        <span class="strike-badge badge-{{ strtolower($strk['strike_color']) }}">
                                            {{ $strk['strike_name'] }}
                                        </span>
                                    </td>
                                    <td class="strike-count-cell text-center">{{ $strk['strike_count'] }}</td>
                                    <td class="base-amount-cell text-end">{{ $strk['base_amount'] }}</td>
                                    <td class="deduction-type-cell">{{ $strk['deduction_type'] }}</td>
                                    <td class="text-end">
                                        <span class="{{ $strk['deduction_amount'] === '0.00' ? 'deduction-zero' : 'deduction-cell' }}">
                                            {{ $strk['deduction_amount'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    @empty
                        <tr>
                            <td colspan="7" class="empty-message text-center p-4">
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
<script src="{{ asset('assets/admin/js/strike-register.js') }}"></script>
@endsection