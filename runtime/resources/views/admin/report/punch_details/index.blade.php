@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/punch-details.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<div class="punch-details-page">

    <!-- BREADCRUMB -->
    <div class="breadcrumb-text">
        <a href="{{ url('/reports') }}" class="text-decoration-none text-muted"><i class="ri-arrow-left-s-line"></i> Reports</a> / Attendance Reports / Punch Details
    </div>

    <!-- PAGE HEADER -->
    <div class="page-head">
        <div>
            <h4 class="page-title">Punch Details</h4>
        <p class="page-subtitle">
            View details of punches with address and location information
        </p>
        </div>
        <div>
            <a href="{{ route('report') }}" class="btn-back-reports">
                <i class="ri-arrow-left-line"></i> Back to Reports
            </a>
        </div>
    </div>

    <!-- FILTER AREA -->
    <form method="GET" action="{{ route('punch_details') }}" id="punchDetailsForm">
        <input type="hidden" name="action" id="actionInput" value="">

        <div class="filter-card">
            <!-- ROW 1: Location, Cost Center, Department -->
            <div class="filter-grid-row-1">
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

            <!-- ROW 2: From, To, Employee, Hide Empty Records -->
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
                    <input type="text" name="employee" class="form-control" placeholder="Search Employee" value="{{ request('employee') }}">
                </div>

                <div class="filter-box toggle-box">
                    <label class="switch-label">
                        <span class="switch">
                            <input type="checkbox" name="hide_empty_records" value="1" {{ $hideEmptyRecords ? 'checked' : '' }}>
                            <span class="slider"></span>
                        </span>
                        Hide Empty Records
                    </label>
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

    <!-- REPORT TABLE CARD -->
    <div class="report-table-card">
        <div class="table-responsive">
            <table class="report-table">
                <thead>
                    <tr>
                        <th style="width: 280px;">EMPLOYEE NAME</th>
                        <th style="width: 280px;">DATE &amp; TIME</th>
                        <th>LOCATION</th>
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
                            <td>
                                <div class="emp-name-main">{{ $empName }}</div>
                                <div class="emp-code-sub">{{ $dept }} ({{ $empCode }})</div>
                            </td>
                            <td>
                                @if($row['has_punch'])
                                    <div class="d-flex align-items-center flex-wrap">
                                        <span class="punch-direction-badge {{ $row['direction'] === 'IN' ? 'badge-in' : 'badge-out' }}">
                                            {{ $row['direction'] }}
                                        </span>
                                        <span class="datetime-text">{{ $row['datetime'] }}</span>
                                        @if($row['source_info'])
                                            <span class="punch-source-badge {{ $row['source_info']['class'] }}">
                                                <i class="{{ $row['source_info']['icon'] }}"></i> {{ $row['source'] }}
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($row['has_punch'])
                                    @if($row['latitude'] && $row['longitude'])
                                        <a href="https://www.google.com/maps?q={{ $row['latitude'] }},{{ $row['longitude'] }}" target="_blank" class="loc-link" title="Open in Google Maps">
                                            <i class="ri-map-pin-line"></i> {{ $row['location'] }}
                                        </a>
                                    @else
                                        <span class="loc-text">{{ $row['location'] }}</span>
                                    @endif

                                    @if(!empty($row['device_ip']))
                                        <div class="device-sub"><i class="ri-computer-line"></i> {{ $row['device_ip'] }}</div>
                                    @endif
                                @else
                                    <span class="text-muted">No punches recorded</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-message text-center p-5 text-muted">
                                <i class="ri-map-pin-time-line fs-2 mb-2 d-block text-secondary"></i>
                                No punch records found for the selected criteria and date range.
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
<script src="{{ asset('assets/admin/js/punch-details.js') }}"></script>
@endsection