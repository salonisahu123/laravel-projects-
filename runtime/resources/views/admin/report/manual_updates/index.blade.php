@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/manual-updates.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<div class="manual-updates-page">

    <div class="breadcrumb-text">
        <a href="{{ route('report') }}" class="breadcrumb-link"><i class="ri-arrow-left-s-line"></i> Reports</a> / 
        <a href="{{ route('report') }}" class="breadcrumb-link">Attendance Reports</a> / 
        <span>Manual Updates</span>
    </div>

    <div class="page-head" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px;">
        <div>
            <h4 class="page-title">Manual Updates</h4>
            <p class="page-subtitle">
                Displays manual changes made to employee attendance during a given period.
            </p>
        </div>
        <div>
            <a href="{{ route('report') }}" class="btn-back-reports">
                <i class="ri-arrow-left-line"></i> Back to Reports
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('manual_updates') }}" id="manualUpdatesForm">
        <input type="hidden" name="month" id="selectedMonth" value="{{ $monthKey }}">

        <div class="filter-area">

            <!-- Filter Row 1 -->
            <div class="filter-grid">
                <div class="filter-box">
                    <label>Location</label>
                    <select name="location_id" onchange="this.form.submit()">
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
                    <select name="cost_center_id" onchange="this.form.submit()">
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
                    <select name="department_id" onchange="this.form.submit()">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Filter Row 2: Month Navigation & Search -->
            <div class="month-row">
                <button type="button" class="month-btn" id="prevMonth" data-month="{{ $prevMonth }}" title="Previous Month">
                    <i class="ri-arrow-left-s-line"></i>
                </button>

                <div class="month-display" id="monthText">{{ $monthDisplay }}</div>

                <button type="button" class="month-btn next" id="nextMonth" data-month="{{ $nextMonth }}" title="Next Month">
                    <i class="ri-arrow-right-s-line"></i>
                </button>

                <div class="search-wrap">
                    <i class="ri-search-line search-icon"></i>
                    <input type="text" name="search" class="search-box" placeholder="Search name or code" value="{{ request('search') }}">
                </div>

                <button type="submit" class="view-btn" title="Apply Search">
                    <i class="ri-search-2-line"></i> View
                </button>

                @if(request()->hasAny(['location_id', 'cost_center_id', 'department_id', 'search']) || (request('month') && request('month') !== now()->format('Y-m')))
                    <a href="{{ route('manual_updates') }}" class="reset-link" title="Reset Filters">
                        <i class="ri-refresh-line"></i> Reset
                    </a>
                @endif
            </div>

            <!-- Filter Row 3: Action Buttons -->
            <div class="action-row">
                <button type="submit" name="action" value="export_excel" class="export-btn excel-btn">
                    <i class="ri-file-excel-2-fill"></i>
                    Export (Excel)
                </button>

                <button type="button" class="export-btn pdf-btn" onclick="window.print()">
                    <i class="ri-file-pdf-2-fill"></i>
                    Export (PDF)
                </button>
            </div>

        </div>
    </form>

    <!-- Results Section -->
    <div class="report-content-area">
        <div class="table-meta-bar">
            <div class="meta-left">
                <span class="badge-count">Total Updates: {{ $paginatedRecords->total() }}</span>
                <span class="meta-period">Period: <strong>{{ $monthDisplay }}</strong></span>
            </div>
            <div class="meta-right text-muted small">
                Showing {{ $paginatedRecords->firstItem() ?? 0 }} - {{ $paginatedRecords->lastItem() ?? 0 }} of {{ $paginatedRecords->total() }} records
            </div>
        </div>

        @if($paginatedRecords->count() > 0)
            <div class="table-responsive manual-table-card">
                <table class="manual-table">
                    <thead>
                        <tr>
                            <th class="col-emp">EMPLOYEE</th>
                            <th class="col-period">PERIOD / DATE</th>
                            <th class="col-updated-on">UPDATED ON</th>
                            <th class="col-updated-by">UPDATED BY</th>
                            <th class="col-changes">CHANGES</th>
                            <th class="col-action">ACTION / TYPE</th>
                            <th class="col-remarks">REMARKS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($paginatedRecords as $row)
                            @php
                                $emp = $row['employee'];
                                $wp = $emp->workProfiles->first() ?? $emp->currentWorkProfile;
                                $dept = $wp && $wp->department ? $wp->department->name : ($emp->department ?: '-');
                                $loc = $wp && $wp->location ? $wp->location->name : '-';
                                $fullName = trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? ''));
                            @endphp
                            <tr>
                                <!-- Employee Info -->
                                <td class="col-emp">
                                    <div class="emp-profile-cell">
                                        <div class="emp-avatar">
                                            {{ strtoupper(substr($emp->first_name ?? 'E', 0, 1)) }}
                                        </div>
                                        <div class="emp-details">
                                            <div class="emp-name">{{ $fullName ?: 'Employee' }}</div>
                                            <div class="emp-sub">
                                                <span class="emp-code">{{ $emp->employee_code ?: 'N/A' }}</span>
                                                @if($dept !== '-')
                                                    <span class="emp-sep">&bull;</span>
                                                    <span class="emp-dept">{{ $dept }}</span>
                                                @endif
                                                @if($loc !== '-')
                                                    <span class="emp-sep">&bull;</span>
                                                    <span class="emp-loc">{{ $loc }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Period / Date -->
                                <td class="col-period">
                                    <span class="period-badge">
                                        <i class="ri-calendar-line"></i> {{ $row['period'] }}
                                    </span>
                                </td>

                                <!-- Updated On -->
                                <td class="col-updated-on">
                                    <div class="timestamp-text">
                                        <i class="ri-time-line"></i> {{ $row['updated_at'] }}
                                    </div>
                                </td>

                                <!-- Updated By -->
                                <td class="col-updated-by">
                                    <span class="user-pill">
                                        <i class="ri-user-settings-line"></i> {{ $row['updated_by'] }}
                                    </span>
                                </td>

                                <!-- Changes Details -->
                                <td class="col-changes">
                                    <div class="changes-list">
                                        @if(!empty($row['changes_details']))
                                            @foreach($row['changes_details'] as $c)
                                                <div class="change-item">
                                                    <span class="change-label">{{ $c['field'] }}:</span>
                                                    @if(isset($c['old']) && $c['old'] !== '-')
                                                        <span class="val-old">{{ $c['old'] }}</span>
                                                        <i class="ri-arrow-right-line change-arrow"></i>
                                                    @endif
                                                    <span class="val-new">{{ $c['new'] }}</span>
                                                </div>
                                            @endforeach
                                        @else
                                            <span class="text-muted">{{ $row['changes_summary'] }}</span>
                                        @endif
                                    </div>
                                </td>

                                <!-- Action / Type -->
                                <td class="col-action">
                                    @php
                                        $type = $row['action_type'] ?? 'Manual Update';
                                        $typeClass = 'type-default';
                                        if (str_contains(strtolower($type), 'punch')) {
                                            $typeClass = 'type-punch';
                                        } elseif (str_contains(strtolower($type), 'adjust')) {
                                            $typeClass = 'type-adjust';
                                        } elseif (str_contains(strtolower($type), 'create')) {
                                            $typeClass = 'type-create';
                                        }
                                    @endphp
                                    <span class="action-tag {{ $typeClass }}">
                                        {{ $type }}
                                    </span>
                                </td>

                                <!-- Remarks -->
                                <td class="col-remarks">
                                    <div class="remarks-box" title="{{ $row['remark'] }}">
                                        {{ $row['remark'] ?: '-' }}
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination Bar -->
            <div class="pagination-footer-wrap">
                <div class="pagination-info">
                    Showing {{ $paginatedRecords->firstItem() }} to {{ $paginatedRecords->lastItem() }} of {{ $paginatedRecords->total() }} updates
                </div>
                <div class="custom-pagination">
                    {{ $paginatedRecords->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="empty-state-card">
                <div class="empty-icon-wrap">
                    <i class="ri-file-search-line"></i>
                </div>
                <h5>No Manual Updates Found</h5>
                <p>No manual attendance adjustments or manual punches were recorded for <strong>{{ $monthDisplay }}</strong> matching your filters.</p>
                <div class="empty-actions">
                    <a href="{{ route('attendance_register') }}" class="btn-create-manual">
                        <i class="ri-calendar-check-line"></i> View Attendance Register
                    </a>
                </div>
            </div>
        @endif
    </div>

</div>

<script src="{{ asset('assets/admin/js/manual-updates.js') }}"></script>

@endsection