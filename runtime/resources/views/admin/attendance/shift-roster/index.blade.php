@extends('layouts.master')

@section('title')
Shift Roster
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('/assets/admin/css/business.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
<style>
    .roster-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.25rem;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .roster-header .breadcrumb-section {
        font-size: 12px;
        color: #74788d;
        display: flex;
        align-items: center;
        gap: 4px;
        margin-bottom: 4px;
    }
    .roster-header h4 {
        margin: 0;
        font-size: 1.15rem;
        font-weight: 700;
        color: #333;
    }
    .roster-header .sub-desc {
        margin: 0;
        font-size: 12.5px;
        color: #74788d;
    }
    .btn-options-custom {
        background-color: #c84545;
        border-color: #c84545;
        color: #ffffff;
        font-weight: 500;
        border-radius: 4px;
        padding: 6px 14px;
        font-size: 13px;
    }
    .btn-options-custom:hover, .btn-options-custom:focus {
        background-color: #b03a3a;
        border-color: #b03a3a;
        color: #ffffff;
    }
    .btn-help-custom {
        background-color: #00a65a;
        border-color: #00a65a;
        color: #ffffff;
        font-weight: 500;
        border-radius: 4px;
        padding: 6px 14px;
        font-size: 13px;
        text-decoration: none;
    }
    .btn-help-custom:hover, .btn-help-custom:focus {
        background-color: #008d4c;
        border-color: #008d4c;
        color: #ffffff;
    }
    .filters-card {
        background: #ffffff;
        border: 1px solid #e9ecef;
        border-radius: 6px;
        padding: 1rem 1.25rem;
        margin-bottom: 1.25rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }
    .filters-card .filter-label {
        font-size: 11.5px;
        font-weight: 600;
        color: #495057;
        margin-bottom: 4px;
        display: block;
    }
    .week-nav-bar {
        background-color: #5a6268;
        color: #ffffff;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        gap: 6px;
        font-size: 13px;
    }
    .week-nav-btn {
        background: transparent;
        border: none;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 2px 6px;
        border-radius: 3px;
        cursor: pointer;
        text-decoration: none;
        font-size: 14px;
        line-height: 1;
    }
    .week-nav-btn:hover {
        background-color: rgba(255, 255, 255, 0.25);
        color: #ffffff;
    }
    .week-nav-text {
        font-weight: 600;
        font-size: 13px;
        letter-spacing: 0.2px;
        padding: 0 4px;
        white-space: nowrap;
    }
    .btn-view-custom {
        background-color: #545b62;
        border-color: #545b62;
        color: #ffffff;
        font-weight: 500;
        border-radius: 4px;
        padding: 6px 16px;
        font-size: 13px;
    }
    .btn-view-custom:hover {
        background-color: #495057;
        border-color: #495057;
        color: #ffffff;
    }
    .roster-table {
        margin-bottom: 0;
        border-collapse: collapse;
        width: 100%;
    }
    .roster-table th {
        background-color: #f8f9fa;
        color: #495057;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        padding: 10px 8px;
        border: 1px solid #e9ecef;
        text-align: center;
        vertical-align: middle;
    }
    .roster-table td {
        padding: 8px 6px;
        border: 1px solid #e9ecef;
        vertical-align: middle;
        text-align: center;
        background-color: #ffffff;
    }
    .col-sn {
        width: 45px;
        min-width: 45px;
        text-align: center;
        color: #74788d;
        font-weight: 600;
    }
    .col-emp {
        min-width: 190px;
        max-width: 230px;
        text-align: left !important;
        position: sticky;
        left: 0;
        background-color: #ffffff !important;
        z-index: 1;
        box-shadow: 2px 0 5px rgba(0,0,0,0.02);
    }
    .col-day {
        min-width: 150px;
        max-width: 175px;
    }
    .col-action {
        width: 45px;
        min-width: 45px;
        text-align: center;
    }
    .shift-pill {
        width: 100%;
        border: 1px solid #ced4da;
        border-radius: 6px;
        padding: 5px 8px;
        font-size: 11px;
        font-weight: 500;
        color: #333333;
        background-color: #ffffff;
        cursor: pointer;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        transition: border-color 0.15s, box-shadow 0.15s, background-color 0.2s;
        text-align: left;
    }
    .shift-pill:focus {
        outline: none;
        border-color: #0082CD;
        box-shadow: 0 0 0 2px rgba(0, 130, 205, 0.2);
    }
    .shift-pill.saved-flash {
        border-color: #28a745 !important;
        background-color: #e8f8ed !important;
    }
    .btn-clear-emp {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: none;
        background-color: #6c757d;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        cursor: pointer;
        transition: background-color 0.15s, transform 0.1s;
    }
    .btn-clear-emp:hover {
        background-color: #dc3545;
        transform: scale(1.1);
        color: #ffffff;
    }
    .toast-roster {
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: #198754;
        color: #fff;
        padding: 10px 18px;
        border-radius: 6px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        font-size: 13px;
        font-weight: 500;
        display: none;
        z-index: 9999;
    }
</style>
@endsection

@section('content')

<!-- Header -->
<div class="roster-header">
    <div>
        <div class="breadcrumb-section">
            <span>Attendance</span>
            <i class="ri-arrow-right-s-line"></i>
            <span>Shift Roster</span>
        </div>
        <h4>Shift Roster</h4>
        <p class="sub-desc">Prepare shift roster for employees working in flexible shifts</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <div class="dropdown">
            <button class="btn btn-options-custom dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                Options
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                <li>
                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#autoGenerateModal">
                        <i class="ri-calendar-event-line align-bottom me-2 text-primary"></i> Auto Generate Roster
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="{{ route('attendance.shift-roster.download-template') }}">
                        <i class="ri-download-2-line align-bottom me-2 text-muted"></i> Download Template
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#uploadRosterModal">
                        <i class="ri-upload-2-line align-bottom me-2 text-muted"></i> Upload Excel
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('attendance.shift-roster.export-roster', request()->all()) }}">
                        <i class="ri-file-download-line align-bottom me-2 text-muted"></i> Export Roster
                    </a>
                </li>
            </ul>
        </div>
        <button class="btn btn-help-custom" type="button" data-bs-toggle="modal" data-bs-target="#helpModal">
            <i class="ri-question-line me-1"></i> Read Help
        </button>
    </div>
</div>

<!-- Filters Card -->
<div class="filters-card">
    <form method="GET" action="{{ route('attendance.shift-roster') }}" id="rosterFilterForm">
        <!-- Hidden start_date to maintain week navigation with filters -->
        <input type="hidden" name="start_date" id="inputStartDate" value="{{ $startDate->format('Y-m-d') }}">

        <!-- Row 1: Units, Locations, Cost Centers, Departments -->
        <div class="row g-3 mb-3">
            <div class="col-md-3 col-sm-6">
                <label class="filter-label" for="filter_unit">Business Unit</label>
                <select name="business_unit_id" id="filter_unit" class="form-select form-select-sm">
                    <option value="">All Units</option>
                    @foreach($businessUnits as $unit)
                        <option value="{{ $unit->id }}" {{ request('business_unit_id') == $unit->id ? 'selected' : '' }}>
                            {{ $unit->unit_name ?? $unit->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 col-sm-6">
                <label class="filter-label" for="filter_location">Location</label>
                <select name="location_id" id="filter_location" class="form-select form-select-sm">
                    <option value="">All Locations</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>
                            {{ $loc->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 col-sm-6">
                <label class="filter-label" for="filter_cost_center">Cost Center</label>
                <select name="cost_center_id" id="filter_cost_center" class="form-select form-select-sm">
                    <option value="">All Cost Centers</option>
                    @foreach($costCenters as $cc)
                        <option value="{{ $cc->id }}" {{ request('cost_center_id') == $cc->id ? 'selected' : '' }}>
                            {{ $cc->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 col-sm-6">
                <label class="filter-label" for="filter_department">Department</label>
                <select name="department_id" id="filter_department" class="form-select form-select-sm">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Row 2: Week Selector + Employee Search + View Button -->
        <div class="row g-2 align-items-center">
            <div class="col-auto">
                <div class="week-nav-bar">
                    <button type="button" class="week-nav-btn" data-bs-toggle="modal" data-bs-target="#jumpDateModal" title="Jump to Date">
                        <i class="ri-information-line"></i>
                    </button>
                    <a href="{{ route('attendance.shift-roster', array_merge(request()->all(), ['start_date' => $prevWeekStart])) }}" class="week-nav-btn" title="Previous 7 Days">
                        <i class="ri-arrow-left-s-line"></i>
                    </a>
                    <span class="week-nav-text" id="weekRangeDisplay">{{ $weekLabel }}</span>
                    <a href="{{ route('attendance.shift-roster', array_merge(request()->all(), ['start_date' => $nextWeekStart])) }}" class="week-nav-btn" title="Next 7 Days">
                        <i class="ri-arrow-right-s-line"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <input type="text" name="search" id="searchEmployee" class="form-control form-control-sm" placeholder="All Employees" value="{{ request('search') }}">
            </div>

            <div class="col-auto">
                <button type="submit" class="btn btn-view-custom">
                    <i class="ri-search-line me-1"></i> View
                </button>
                @if(request()->anyFilled(['business_unit_id', 'location_id', 'cost_center_id', 'department_id', 'search']))
                    <a href="{{ route('attendance.shift-roster', ['start_date' => $startDate->format('Y-m-d')]) }}" class="btn btn-sm btn-light ms-1 text-muted">
                        Reset
                    </a>
                @endif
            </div>
        </div>
    </form>
</div>

<!-- Table Card (7 Days View) -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive" style="max-height: 680px; overflow-y: auto;">
            <table class="table roster-table">
                <thead class="sticky-top" style="z-index: 2;">
                    <tr>
                        <th class="col-sn">SN</th>
                        <th class="col-emp">EMPLOYEE</th>
                        @foreach($weekDays as $day)
                            <th class="col-day">
                                {{ $day['formatted'] }}
                            </th>
                        @endforeach
                        <th class="col-action"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $index => $emp)
                        <tr id="emp-row-{{ $emp->id }}">
                            <td class="col-sn">
                                {{ $employees->firstItem() + $index }}
                            </td>
                            <td class="col-emp">
                                <div class="fw-bold text-dark text-uppercase fs-12 mb-0">
                                    {{ $emp->first_name }} {{ $emp->last_name }}
                                </div>
                                <div class="text-muted fs-11">
                                    {{ $emp->employee_code ?? $emp->emp_id ?? 'ID: ' . $emp->id }}
                                </div>
                            </td>
                            @foreach($weekDays as $day)
                                @php 
                                    $dateStr = $day['date'];
                                    $assignedShiftId = $rosterData[$emp->id][$dateStr] ?? '';
                                @endphp
                                <td class="col-day">
                                    <select class="shift-pill" data-emp="{{ $emp->id }}" data-date="{{ $dateStr }}">
                                        <option value="">-</option>
                                        @foreach($shifts as $shift)
                                            @php
                                                $startTime = $shift->start_time ? \Carbon\Carbon::parse($shift->start_time)->format('h:i A') : '';
                                                $endTime = $shift->end_time ? \Carbon\Carbon::parse($shift->end_time)->format('h:i A') : '';
                                                $shiftLabel = $shift->name . ($startTime ? ' - ' . $startTime . ' to ' . $endTime : '');
                                            @endphp
                                            <option value="{{ $shift->id }}" {{ $assignedShiftId == $shift->id ? 'selected' : '' }} title="{{ $shiftLabel }}">
                                                {{ $shiftLabel }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                            @endforeach
                            <td class="col-action">
                                <button type="button" class="btn-clear-emp" data-emp-id="{{ $emp->id }}" data-emp-name="{{ $emp->first_name }} {{ $emp->last_name }}" title="Clear week roster">
                                    <i class="ri-close-line"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted">
                                <i class="ri-user-unfollow-line fs-24 mb-2 d-block"></i>
                                No active employees found matching the filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($employees->hasPages())
            <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="text-muted small">
                    Showing {{ $employees->firstItem() }} to {{ $employees->lastItem() }} of {{ $employees->total() }} employees
                </div>
                <div>
                    {{ $employees->links() }}
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Toast Feedback -->
<div id="rosterToast" class="toast-roster">
    <i class="ri-check-line me-1"></i> <span id="toastMsg">Shift updated successfully</span>
</div>

<!-- Jump Date Modal -->
<div class="modal fade" id="jumpDateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-light py-2">
                <h6 class="modal-title fs-13 fw-bold">Select Start Date</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3">
                <label for="jumpDateInput" class="form-label fs-12 mb-1">Week starting on:</label>
                <input type="date" id="jumpDateInput" class="form-control form-control-sm" value="{{ $startDate->format('Y-m-d') }}">
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-sm btn-primary" id="btnApplyJumpDate">Go to Week</button>
            </div>
        </div>
    </div>
</div>

<!-- Auto Generate Modal -->
<div class="modal fade" id="autoGenerateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-light p-3">
                <h5 class="modal-title fs-14 fw-bold">Auto Generate Shift Roster</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted fs-12 mb-3">
                    Auto-assign default shifts across employees for the selected period.
                </p>
                <div class="mb-3">
                    <label class="form-label fs-12 fw-semibold">Generate For:</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="auto_scope" id="scopeWeek" value="week" checked>
                        <label class="form-check-label fs-12" for="scopeWeek">
                            Current 7 Days ({{ $weekLabel }})
                        </label>
                    </div>
                    <div class="form-check mt-1">
                        <input class="form-check-input" type="radio" name="auto_scope" id="scopeMonth" value="month">
                        <label class="form-check-label fs-12" for="scopeMonth">
                            Entire Month of {{ $startDate->format('F Y') }}
                        </label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary btn-sm" id="btnConfirmAutoGenerate">
                    <i class="ri-flashlight-line me-1"></i> Generate
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Upload Excel Modal -->
<div class="modal fade" id="uploadRosterModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-light p-3">
                <h5 class="modal-title fs-14 fw-bold">Upload Shift Roster</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('attendance.shift-roster.upload-excel') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="excelFile" class="form-label fs-12 fw-semibold">Select Excel File (.xlsx, .xls)</label>
                        <input type="file" class="form-control form-control-sm" name="file" id="excelFile" accept=".xlsx, .xls" required>
                        <small class="text-muted mt-1 d-block fs-11">Please use the template downloaded from Options.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btn-sm">Upload & Process</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Help Modal -->
<div class="modal fade" id="helpModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-light p-3">
                <h5 class="modal-title fs-14 fw-bold"><i class="ri-question-line text-success me-1"></i> Shift Roster Help</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body fs-12 text-muted">
                <p><strong>7-Day Weekly View:</strong> Easily prepare shift assignments 7 days at a time. Use ‹ and › arrows to navigate across weeks.</p>
                <p><strong>Instant Auto-Save:</strong> When you select any shift from a dropdown, it saves automatically to the database in real-time.</p>
                <p><strong>Clear Week:</strong> Click the grey <i class="ri-close-line"></i> button on the right of any employee to clear all assigned shifts for that week.</p>
                <p><strong>Filters:</strong> Filter employees by Business Unit, Location, Cost Center, Department, or search by Name / Code.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Confirm Reset Modal -->
<div class="modal fade" id="confirmResetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 460px;">
        <div class="modal-content border-0 shadow" style="border-radius: 8px; overflow: hidden; background-color: #fffdf9;">
            <!-- Warm Sand / Peach Header -->
            <div class="modal-header border-0 py-3 px-4" style="background-color: #f7caa1;">
                <h5 class="modal-title fw-bold text-dark fs-15 m-0" style="letter-spacing: -0.2px;">Confirm Reset</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 11px;"></button>
            </div>
            
            <div class="modal-body px-4 pt-4 pb-3" style="background-color: #fffdf9;">
                <div class="d-flex align-items-start gap-3">
                    <div style="width: 26px; height: 26px; min-width: 26px; border-radius: 50%; background-color: #212529; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 700; margin-top: 1px;">
                        ?
                    </div>
                    <div class="text-dark fs-14" style="line-height: 1.45; font-weight: 400; color: #212529;">
                        Are you sure you want to reset custom roster for this employee and week?
                    </div>
                </div>

                <hr style="border-color: #f0ebe2; margin: 26px 0 16px 0; opacity: 1;">

                <div class="d-flex justify-content-end align-items-center gap-3">
                    <button type="button" class="btn btn-link text-decoration-none p-0 fs-14 fw-medium" data-bs-dismiss="modal" style="color: #6c757d !important;">
                        Cancel
                    </button>
                    <button type="button" class="btn fw-semibold fs-14 px-4 py-1" id="btnDoReset" style="background-color: #f7caa1; border: none; color: #212529; border-radius: 6px;">
                        Reset
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        var toastTimer = null;
        function showToast(msg, isError) {
            var toast = $('#rosterToast');
            $('#toastMsg').text(msg);
            if (isError) {
                toast.css('background-color', '#dc3545');
            } else {
                toast.css('background-color', '#198754');
            }
            toast.fadeIn(200);
            if (toastTimer) clearTimeout(toastTimer);
            toastTimer = setTimeout(function() {
                toast.fadeOut(300);
            }, 2500);
        }

        // Instant Single Shift Update on Dropdown Change
        $(document).on('change', '.shift-pill', function() {
            var selectEl = $(this);
            var empId = selectEl.data('emp');
            var date = selectEl.data('date');
            var shiftId = selectEl.val();

            $.ajax({
                url: '{{ route("attendance.shift-roster.update-single") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    employee_id: empId,
                    roster_date: date,
                    shift_id: shiftId
                },
                success: function(res) {
                    selectEl.addClass('saved-flash');
                    setTimeout(function() {
                        selectEl.removeClass('saved-flash');
                    }, 1200);
                    showToast('Shift updated successfully');
                },
                error: function(xhr) {
                    showToast('Failed to update shift', true);
                }
            });
        });

        // Open Confirm Reset Modal when Close (X) is clicked
        var currentResetEmpId = null;
        var currentResetEmpName = '';

        $(document).on('click', '.btn-clear-emp', function() {
            currentResetEmpId = $(this).data('emp-id');
            currentResetEmpName = $(this).data('emp-name');
            $('#confirmResetModal').modal('show');
        });

        // Perform Reset inside Modal
        $('#btnDoReset').click(function() {
            if (!currentResetEmpId) return;

            var btn = $(this);
            var origText = btn.html();
            btn.prop('disabled', true).html('<i class="ri-loader-line ri-spin"></i> Resetting...');

            var startDate = '{{ $startDate->format("Y-m-d") }}';
            var endDate = '{{ $endDate->format("Y-m-d") }}';

            $.ajax({
                url: '{{ route("attendance.shift-roster.clear-week") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    employee_id: currentResetEmpId,
                    start_date: startDate,
                    end_date: endDate
                },
                success: function(res) {
                    btn.prop('disabled', false).html(origText);
                    $('#confirmResetModal').modal('hide');
                    $('#emp-row-' + currentResetEmpId).find('.shift-pill').val('').addClass('saved-flash');
                    setTimeout(function() {
                        $('#emp-row-' + currentResetEmpId).find('.shift-pill').removeClass('saved-flash');
                    }, 1200);
                    showToast('Roster reset for ' + (currentResetEmpName || 'employee'));
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html(origText);
                    $('#confirmResetModal').modal('hide');
                    showToast('Error resetting roster', true);
                }
            });
        });

        // Jump to custom date
        $('#btnApplyJumpDate').click(function() {
            var selectedDate = $('#jumpDateInput').val();
            if (selectedDate) {
                $('#inputStartDate').val(selectedDate);
                $('#rosterFilterForm').submit();
            }
        });

        // Auto Generate Confirm
        $('#btnConfirmAutoGenerate').click(function() {
            var btn = $(this);
            var scope = $('input[name="auto_scope"]:checked').val();
            btn.prop('disabled', true).html('<i class="ri-loader-line ri-spin"></i> Generating...');

            $.ajax({
                url: '{{ route("attendance.shift-roster.auto-generate") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    start_date: '{{ $startDate->format("Y-m-d") }}',
                    scope: scope
                },
                success: function(res) {
                    showToast('Roster generated successfully');
                    location.reload();
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="ri-flashlight-line me-1"></i> Generate');
                    showToast('Error generating roster', true);
                }
            });
        });
    });
</script>
@endsection
