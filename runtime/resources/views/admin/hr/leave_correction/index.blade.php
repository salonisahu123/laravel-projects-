@extends('layouts.master')

@section('title') Leave Correction @endsection

@section('content')
<!-- Page Title & Header -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <div>
                <ol class="breadcrumb m-0 mb-1">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Attendance</a></li>
                    <li class="breadcrumb-item active">Leave Correction</li>
                </ol>
                <h4 class="mb-0 fw-semibold text-dark">Leave Correction</h4>
                <p class="text-muted mb-0 fs-13">Make corrections in leave balances</p>
            </div>
            <div class="page-title-right mt-2 mt-sm-0">
                <div class="btn-group">
                    <button type="button" class="btn btn-primary btn-sm dropdown-toggle shadow-sm" data-bs-toggle="dropdown" aria-expanded="false">
                        Options
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2">
                        <li>
                            <a class="dropdown-item py-2 d-flex align-items-center fs-13" href="{{ route('attendance.correction.export', request()->all()) }}">
                                <i class="ri-download-2-line me-2 text-primary fs-16"></i> Download
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2 d-flex align-items-center fs-13" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#uploadCorrectionModal">
                                <i class="ri-upload-2-line me-2 text-primary fs-16"></i> Upload
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2 d-flex align-items-center fs-13" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#transferBalanceModal">
                                <i class="ri-arrow-left-right-line me-2 text-primary fs-16"></i> Transfer Balance
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('attendance.correction') }}" id="leaveCorrectionFilterForm">
                    <!-- Row 1: Dropdown Filters -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="form-label text-muted fs-12 fw-medium mb-1">Business Unit</label>
                            <select name="business_unit_id" class="form-select form-select-sm" onchange="document.getElementById('leaveCorrectionFilterForm').submit()">
                                <option value="">All Units</option>
                                @foreach($businessUnits as $bu)
                                    <option value="{{ $bu->id }}" {{ $businessUnitId == $bu->id ? 'selected' : '' }}>{{ $bu->name ?? $bu->unit_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted fs-12 fw-medium mb-1">Location</label>
                            <select name="location_id" class="form-select form-select-sm" onchange="document.getElementById('leaveCorrectionFilterForm').submit()">
                                <option value="">All Locations</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}" {{ $locationId == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted fs-12 fw-medium mb-1">Cost Center</label>
                            <select name="cost_center_id" class="form-select form-select-sm" onchange="document.getElementById('leaveCorrectionFilterForm').submit()">
                                <option value="">All Cost Centers</option>
                                @foreach($costCenters as $cc)
                                    <option value="{{ $cc->id }}" {{ $costCenterId == $cc->id ? 'selected' : '' }}>{{ $cc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted fs-12 fw-medium mb-1">Department</label>
                            <select name="department_id" class="form-select form-select-sm" onchange="document.getElementById('leaveCorrectionFilterForm').submit()">
                                <option value="">All Departments</option>
                                @foreach($departments as $dep)
                                    <option value="{{ $dep->id }}" {{ $departmentId == $dep->id ? 'selected' : '' }}>{{ $dep->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Row 2: Control Toolbar -->
                    <div class="d-flex flex-wrap align-items-center p-2 bg-light rounded border border-light-subtle" style="gap: 10px;">
                        <!-- Month Picker -->
                        <div class="input-group input-group-sm" style="width: 185px;">
                            <button class="btn btn-outline-primary" type="button" onclick="changeMonth(-1)" title="Previous Month">
                                <i class="ri-arrow-left-s-line"></i>
                            </button>
                            <input type="text" class="form-control text-center bg-white fw-bold text-primary" readonly 
                                   value="{{ strtoupper(\Carbon\Carbon::create($year, $month, 1)->format('M-Y')) }}">
                            <input type="hidden" name="month" id="filter_month" value="{{ $month }}">
                            <input type="hidden" name="year" id="filter_year" value="{{ $year }}">
                            <button class="btn btn-outline-primary" type="button" onclick="changeMonth(1)" title="Next Month">
                                <i class="ri-arrow-right-s-line"></i>
                            </button>
                        </div>

                        <!-- User / Refresh Icon -->
                        <button type="button" class="btn btn-sm btn-light border text-primary" onclick="document.getElementById('leaveCorrectionFilterForm').submit()" title="Refresh">
                            <i class="ri-refresh-line fs-14"></i>
                        </button>

                        <!-- Leave Type Selector -->
                        <div style="min-width: 200px;">
                            <select name="leave_type_id" id="leave_type_id" class="form-select form-select-sm fw-medium" onchange="document.getElementById('leaveCorrectionFilterForm').submit()">
                                @foreach($leaveTypes as $lt)
                                    <option value="{{ $lt->id }}" {{ $selectedLeaveTypeId == $lt->id ? 'selected' : '' }}>
                                        {{ $lt->short_name ? $lt->short_name . ' - ' : '' }}{{ $lt->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Employee Search -->
                        <div style="width: 250px;">
                            <input type="text" name="employee_search" class="form-control form-control-sm" 
                                   placeholder="Search by name / code..." value="{{ $employeeSearch }}">
                        </div>

                        <!-- View Button -->
                        <button type="submit" class="btn btn-primary btn-sm px-3 shadow-sm d-flex align-items-center">
                            <i class="ri-search-line me-1 fs-14"></i> View
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Past changes log link (Only Click here is link, rest is static text) -->
        <div class="text-end mb-2 fs-12">
            <a href="javascript:void(0);" class="text-primary fw-medium text-decoration-none" onclick="showPastLogsModal()">
                Click here <i class="ri-external-link-line"></i>
            </a>
            <span class="text-muted">to view logs of past changes</span>
        </div>

        <!-- Table Card -->
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th scope="col" style="width: 22%;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3">EMPLOYEE</th>
                                <th scope="col" style="width: 20%;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3">JOINING DATE</th>
                                <th scope="col" style="width: 22%;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3">POSITION</th>
                                <th scope="col" style="width: 9%;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-center">OPENING</th>
                                <th scope="col" style="width: 9%;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-center">
                                    ACTIVITY <i class="ri-information-fill text-muted ms-1 fs-13" data-bs-toggle="tooltip" title="Leaves credited or debited during this period"></i>
                                </th>
                                <th scope="col" style="width: 9%;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-center">CORRECTION</th>
                                <th scope="col" style="width: 9%;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-center">CLOSING</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($employees as $emp)
                                @php
                                    $joiningDate = $emp->joining_date ?? $emp->date_of_joining;
                                    $confirmDate = $emp->confirmation_date ?? $emp->confirmed_at;
                                    $isConfirmed = $emp->is_confirmed || ($confirmDate && \Carbon\Carbon::parse($confirmDate)->lte(now()));
                                @endphp
                                <tr id="row_emp_{{ $emp->id }}">
                                    <!-- Employee Code & Name -->
                                    <td class="px-3 py-2">
                                        <div class="text-muted fs-11 fw-medium">{{ $emp->employee_code }}</div>
                                        <div class="fw-bold text-dark fs-13 text-uppercase">{{ $emp->first_name }} {{ $emp->last_name }}</div>
                                    </td>

                                    <!-- Joining & Confirmation Dates -->
                                    <td class="px-3 py-2">
                                        <div class="d-flex align-items-center mb-1 fs-12 text-muted">
                                            <i class="ri-calendar-line me-1 fs-14 text-primary" title="Date of Joining"></i>
                                            <span>{{ $joiningDate ? strtoupper(\Carbon\Carbon::parse($joiningDate)->format('d-M-Y')) : 'N/A' }}</span>
                                        </div>
                                        <div class="d-flex align-items-center fs-12 text-muted">
                                            <i class="ri-calendar-check-line me-1 fs-14 text-secondary" title="Date of Confirmation"></i>
                                            <span>{{ $confirmDate ? strtoupper(\Carbon\Carbon::parse($confirmDate)->format('d-M-Y')) : 'N/A' }}</span>
                                            @if($isConfirmed)
                                                <i class="ri-checkbox-circle-fill text-success ms-1 fs-14" title="Confirmed"></i>
                                            @else
                                                <i class="ri-hourglass-2-line text-warning ms-1 fs-14" title="Confirmation Pending"></i>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Position & Location -->
                                    <td class="px-3 py-2">
                                        <div class="d-flex align-items-center mb-1 fs-12 fw-semibold text-dark text-uppercase">
                                            <i class="ri-shield-user-line me-1 fs-14 text-primary" title="Designation"></i>
                                            <span>{{ $emp->currentWorkProfile && $emp->currentWorkProfile->designation ? $emp->currentWorkProfile->designation->name : ($emp->designation ?: 'N/A') }}</span>
                                        </div>
                                        <div class="d-flex align-items-center fs-12 text-muted text-uppercase">
                                            <i class="ri-map-pin-line me-1 fs-14 text-secondary" title="Location"></i>
                                            <span>{{ $emp->currentWorkProfile && $emp->currentWorkProfile->location ? $emp->currentWorkProfile->location->name : 'N/A' }}</span>
                                        </div>
                                    </td>

                                    <!-- Opening Balance -->
                                    <td class="px-3 py-2 text-center fs-13 text-dark fw-medium" id="opening_{{ $emp->id }}">
                                        {{ (float)$emp->opening_balance }}
                                    </td>

                                    <!-- Activity -->
                                    <td class="px-3 py-2 text-center fs-13 text-dark fw-medium" id="activity_{{ $emp->id }}">
                                        {{ (float)$emp->activity }}
                                    </td>

                                    <!-- Correction Input -->
                                    <td class="px-3 py-2 text-center">
                                        <input type="number" step="0.5" 
                                               class="form-control form-control-sm text-center inline-correction-input" 
                                               id="correction_{{ $emp->id }}" 
                                               data-emp-id="{{ $emp->id }}" 
                                               value="{{ (float)$emp->correction_amount }}" 
                                               style="width: 70px; margin: 0 auto; font-weight: 600;">
                                    </td>

                                    <!-- Closing Balance & Inline Actions -->
                                    <td class="px-3 py-2 text-center">
                                        <div class="d-inline-flex align-items-center justify-content-center" style="gap: 6px;">
                                            <span class="fs-13 fw-bold text-dark" id="closing_{{ $emp->id }}" style="min-width: 25px;">
                                                {{ (float)$emp->closing_balance }}
                                            </span>

                                            <!-- Save Button -->
                                            <button type="button" 
                                                    class="btn btn-sm btn-primary px-2 py-1 inline-save-btn shadow-sm" 
                                                    data-emp-id="{{ $emp->id }}" 
                                                    title="Save correction">
                                                <i class="ri-save-3-line fs-14"></i>
                                            </button>

                                            <!-- Delete Button -->
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-danger px-2 py-1 inline-delete-btn shadow-sm" 
                                                    data-emp-id="{{ $emp->id }}" 
                                                    title="Remove correction"
                                                    style="{{ $emp->has_correction ? 'display: inline-flex;' : 'display: none;' }}">
                                                <i class="ri-delete-bin-line fs-14"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="ri-user-search-line fs-24 d-block mb-1 text-primary"></i> No employees found matching the filter criteria.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Footer with Note & Pagination -->
                <div class="d-flex flex-wrap align-items-center justify-content-between p-3 border-top bg-light-subtle">
                    <div class="text-muted fs-12 fst-italic">
                        Note: Corrections are added at the beginning of the period.
                    </div>
                    <div>
                        @if($employees->hasPages())
                            <div class="d-flex align-items-center" style="gap: 8px;">
                                <span class="text-muted fs-12 me-2">Page {{ $employees->currentPage() }} of {{ $employees->lastPage() }}</span>
                                @if($employees->onFirstPage())
                                    <span class="btn btn-sm btn-light border text-muted disabled">Previous</span>
                                @else
                                    <a href="{{ $employees->previousPageUrl() }}" class="btn btn-sm btn-outline-primary">Previous</a>
                                @endif

                                @if($employees->hasMorePages())
                                    <a href="{{ $employees->nextPageUrl() }}" class="btn btn-sm btn-primary shadow-sm">Next</a>
                                @else
                                    <span class="btn btn-sm btn-light border text-muted disabled">Next</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>

        <!-- Legend -->
        <div class="d-flex flex-wrap align-items-center mb-4 p-2 bg-light rounded border border-light-subtle fs-12 text-muted" style="gap: 16px;">
            <span><i class="ri-checkbox-blank-fill me-1 text-primary"></i> Date of Joining</span>
            <span><i class="ri-checkbox-blank-fill me-1 text-secondary"></i> Date of Confirmation</span>
            <span><i class="ri-checkbox-circle-fill text-success me-1"></i> Confirmed</span>
            <span><i class="ri-hourglass-2-line text-warning me-1"></i> Confirmation Pending</span>
            <span><i class="ri-shield-user-line text-primary me-1"></i> Designation</span>
            <span><i class="ri-map-pin-line text-secondary me-1"></i> Location</span>
        </div>

    </div>
</div>

<!-- Confirm Action Delete Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header py-3 px-4 bg-light border-bottom">
                <h5 class="modal-title fs-15 fw-bold text-dark mb-0 d-flex align-items-center">
                    <i class="ri-error-warning-line text-warning me-2 fs-18"></i> Confirm Action
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4 px-4 bg-white">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-danger-subtle text-danger d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 44px; height: 44px;">
                        <i class="ri-delete-bin-line fs-22"></i>
                    </div>
                    <div class="fs-14 fw-medium text-dark" style="line-height: 1.5;">
                        Are you sure you want to remove this leave correction?
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top bg-light py-2 px-4 justify-content-end" style="gap: 8px;">
                <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-sm btn-danger px-4 fw-medium shadow-sm" id="btnConfirmDelete">Delete</button>
            </div>
        </div>
    </div>
</div>

<!-- Upload Leave Correction Modal -->
<div class="modal fade" id="uploadCorrectionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header py-3 px-4 bg-light border-bottom">
                <h5 class="modal-title fs-15 fw-bold text-dark mb-0 d-flex align-items-center">
                    <i class="ri-upload-2-line text-primary me-2 fs-18"></i> Upload Leave Corrections
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4 px-4 bg-white">
                <div class="mb-3">
                    <label class="form-label text-muted fs-12 fw-medium mb-1">Select File (Excel / CSV)</label>
                    <input type="file" class="form-control" id="correctionUploadFile" accept=".csv, .xlsx, .xls">
                    <div class="form-text fs-11 text-muted">Upload formatted CSV with Employee Code and Correction Days.</div>
                </div>
                <div class="p-3 bg-light rounded border border-light-subtle mb-2">
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="fs-12 text-muted"><i class="ri-file-excel-2-line me-1 text-success"></i> Download standard template</span>
                        <a href="{{ route('attendance.correction.export', request()->all()) }}" class="btn btn-sm btn-outline-primary fs-11 px-2 py-1">
                            <i class="ri-download-line me-1"></i> Sample Template
                        </a>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top bg-light py-2 px-4 justify-content-end" style="gap: 8px;">
                <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-sm btn-primary px-4 fw-medium shadow-sm" onclick="handleCorrectionUpload()">Upload File</button>
            </div>
        </div>
    </div>
</div>

<!-- Transfer Balance Modal -->
<div class="modal fade" id="transferBalanceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header py-3 px-4 bg-light border-bottom">
                <h5 class="modal-title fs-15 fw-bold text-dark mb-0 d-flex align-items-center">
                    <i class="ri-arrow-left-right-line text-primary me-2 fs-18"></i> Transfer Leave Balance
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="transferBalanceForm">
                <div class="modal-body py-4 px-4 bg-white">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted fs-12 fw-medium mb-1">Transfer From <span class="text-danger">*</span></label>
                            <select name="from_leave_type_id" id="transfer_from_leave" class="form-select form-select-sm" required>
                                @foreach($leaveTypes as $lt)
                                    <option value="{{ $lt->id }}">{{ $lt->short_name ? $lt->short_name . ' - ' : '' }}{{ $lt->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted fs-12 fw-medium mb-1">Transfer To <span class="text-danger">*</span></label>
                            <select name="to_leave_type_id" id="transfer_to_leave" class="form-select form-select-sm" required>
                                @foreach($leaveTypes as $idx => $lt)
                                    <option value="{{ $lt->id }}" {{ $idx == 1 ? 'selected' : '' }}>{{ $lt->short_name ? $lt->short_name . ' - ' : '' }}{{ $lt->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted fs-12 fw-medium mb-1">Apply To Employee <span class="text-danger">*</span></label>
                        <select name="employee_id" id="transfer_employee_id" class="form-select form-select-sm" required>
                            <option value="all">All Eligible Employees</option>
                            @foreach($allEmployees ?? [] as $allEmp)
                                <option value="{{ $allEmp->id }}">{{ $allEmp->employee_code }} - {{ $allEmp->first_name }} {{ $allEmp->last_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label text-muted fs-12 fw-medium mb-1">Days to Transfer <span class="text-danger">*</span></label>
                        <input type="number" step="0.5" min="0.5" name="days" id="transfer_days" class="form-control form-control-sm" value="1" required>
                        <div class="form-text fs-11 text-muted">Days will be deducted from source leave and credited to destination leave.</div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light py-2 px-4 justify-content-end" style="gap: 8px;">
                    <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary px-4 fw-medium shadow-sm" id="btnSubmitTransfer">Transfer Balance</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Past Correction Logs Modal -->
<div class="modal fade" id="pastLogsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header py-3 px-4 bg-light border-bottom">
                <h5 class="modal-title fs-15 fw-bold text-dark mb-0 d-flex align-items-center">
                    <i class="ri-history-line text-primary me-2 fs-18"></i> Leave Correction Logs
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-white">
                <div class="table-responsive" style="max-height: 420px;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light sticky-top">
                            <tr>
                                <th class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3">Date</th>
                                <th class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3">Employee</th>
                                <th class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3">Leave Type</th>
                                <th class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-center">Correction</th>
                                <th class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3">Reason</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentLogs ?? [] as $log)
                                <tr>
                                    <td class="px-3 py-2 fs-12 text-muted">
                                        {{ \Carbon\Carbon::parse($log->created_at)->format('d-M-Y H:i') }}
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="fw-semibold text-dark fs-12">
                                            {{ $log->employee ? $log->employee->name : ('Employee #' . $log->employee_id) }}
                                        </div>
                                    </td>
                                    <td class="px-3 py-2 fs-12">
                                        <span class="badge bg-light text-primary border">
                                            {{ $log->leaveType ? $log->leaveType->name : 'N/A' }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 text-center fs-12 fw-bold {{ (float)$log->days >= 0 ? 'text-success' : 'text-danger' }}">
                                        {{ (float)$log->days > 0 ? '+' : '' }}{{ (float)$log->days }}
                                    </td>
                                    <td class="px-3 py-2 fs-12 text-muted">
                                        {{ $log->reason ?: 'Manual Correction' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4 fs-13">
                                        <i class="ri-inbox-line fs-24 d-block mb-1 text-primary"></i> No past leave correction logs recorded yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function changeMonth(step) {
        let m = parseInt(document.getElementById('filter_month').value, 10);
        let y = parseInt(document.getElementById('filter_year').value, 10);
        
        m += step;
        if (m > 12) { m = 1; y += 1; }
        if (m < 1) { m = 12; y -= 1; }
        
        document.getElementById('filter_month').value = m;
        document.getElementById('filter_year').value = y;
        document.getElementById('leaveCorrectionFilterForm').submit();
    }

    function showPastLogsModal() {
        $('#pastLogsModal').modal('show');
    }

    function handleCorrectionUpload() {
        var fileInput = document.getElementById('correctionUploadFile');
        if (!fileInput.files.length) {
            showToast('Please select a CSV or Excel file to upload.', 'error');
            return;
        }
        showToast('File uploaded successfully! Processing corrections...', 'success');
        $('#uploadCorrectionModal').modal('hide');
    }

    $(document).ready(function() {
        var pendingDeleteEmpId = null;
        var pendingDeleteRow = null;

        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Toast notification helper using SweetAlert2
        function showToast(message, iconType) {
            if (typeof Swal !== 'undefined') {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2600,
                    timerProgressBar: true
                });
                Toast.fire({
                    icon: iconType || 'success',
                    title: message
                });
            } else {
                alert(message);
            }
        }

        // Live calculation of Closing balance when typing correction
        $(document).on('input', '.inline-correction-input', function() {
            var empId = $(this).data('emp-id');
            var opening = parseFloat($('#opening_' + empId).text()) || 0;
            var activity = parseFloat($('#activity_' + empId).text()) || 0;
            var corrVal = parseFloat($(this).val()) || 0;

            var newClosing = opening + activity + corrVal;
            $('#closing_' + empId).text(newClosing);
        });

        // AJAX Save Leave Correction
        $(document).on('click', '.inline-save-btn', function(e) {
            e.preventDefault();
            
            var btn = $(this);
            var empId = btn.data('emp-id');
            var row = btn.closest('tr');
            var corrVal = $('#correction_' + empId).val();
            var month = $('#filter_month').val();
            var year = $('#filter_year').val();
            var leaveTypeId = $('#leave_type_id').val();
            
            var originalBtnHtml = btn.html();
            btn.html('<i class="ri-loader-4-line ri-spin fs-14"></i>').prop('disabled', true);

            $.ajax({
                url: '{{ route('attendance.correction.store') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    employee_id: empId,
                    leave_type_id: leaveTypeId,
                    correction_days: corrVal,
                    month: month,
                    year: year
                },
                success: function(response) {
                    btn.html('<i class="ri-check-line fs-14"></i>').prop('disabled', false);
                    setTimeout(function() {
                        btn.html(originalBtnHtml);
                    }, 1200);

                    if (response.closing_balance !== undefined) {
                        $('#closing_' + empId).text(response.closing_balance);
                    }

                    // Show Delete button if correction != 0
                    var delBtn = row.find('.inline-delete-btn');
                    if (parseFloat(corrVal) !== 0) {
                        delBtn.css('display', 'inline-flex').hide().fadeIn(300);
                    } else {
                        delBtn.fadeOut(300, function() {
                            $(this).css('display', 'none');
                        });
                    }
                    
                    showToast(response.message || 'Leave correction applied successfully.', 'success');
                },
                error: function(xhr) {
                    btn.html(originalBtnHtml).prop('disabled', false);
                    var errMsg = 'Error saving correction';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errMsg = xhr.responseJSON.message;
                    }
                    showToast(errMsg, 'error');
                }
            });
        });

        // Trigger Save on pressing Enter inside input
        $(document).on('keypress', '.inline-correction-input', function(e) {
            if (e.which == 13) {
                e.preventDefault();
                var btn = $(this).closest('tr').find('.inline-save-btn');
                btn.click();
            }
        });

        // Open Confirm Action Modal on Delete button click
        $(document).on('click', '.inline-delete-btn', function(e) {
            e.preventDefault();
            pendingDeleteEmpId = $(this).data('emp-id');
            pendingDeleteRow = $(this).closest('tr');
            $('#confirmDeleteModal').modal('show');
        });

        // Confirm Delete Button Click inside Modal
        $('#btnConfirmDelete').on('click', function(e) {
            e.preventDefault();
            if (!pendingDeleteEmpId) return;

            var btn = $(this);
            var originalBtnHtml = btn.html();
            btn.html('<i class="ri-loader-4-line ri-spin me-1"></i> Deleting...').prop('disabled', true);

            var empId = pendingDeleteEmpId;
            var row = pendingDeleteRow;
            var month = $('#filter_month').val();
            var year = $('#filter_year').val();
            var leaveTypeId = $('#leave_type_id').val();

            $.ajax({
                url: '{{ route('attendance.correction.destroy') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    employee_id: empId,
                    leave_type_id: leaveTypeId,
                    month: month,
                    year: year
                },
                success: function(response) {
                    btn.html(originalBtnHtml).prop('disabled', false);
                    $('#confirmDeleteModal').modal('hide');

                    // Reset input value to 0
                    $('#correction_' + empId).val(0);

                    // Update closing balance
                    var opening = parseFloat($('#opening_' + empId).text()) || 0;
                    var activity = parseFloat($('#activity_' + empId).text()) || 0;
                    $('#closing_' + empId).text(opening + activity);

                    // Hide Delete button
                    if (row) {
                        row.find('.inline-delete-btn').fadeOut(300, function() {
                            $(this).css('display', 'none');
                        });
                    }

                    showToast(response.message || 'Leave correction removed successfully.', 'info');
                    pendingDeleteEmpId = null;
                    pendingDeleteRow = null;
                },
                error: function(xhr) {
                    btn.html(originalBtnHtml).prop('disabled', false);
                    var errMsg = 'Error removing correction';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errMsg = xhr.responseJSON.message;
                    }
                    showToast(errMsg, 'error');
                }
            });
        });

        // Submit Transfer Balance AJAX Form
        $('#transferBalanceForm').on('submit', function(e) {
            e.preventDefault();
            var btn = $('#btnSubmitTransfer');
            var originalText = btn.html();
            btn.html('<i class="ri-loader-4-line ri-spin me-1"></i> Processing...').prop('disabled', true);

            $.ajax({
                url: '{{ route('attendance.correction.transfer') }}',
                type: 'POST',
                data: $(this).serialize() + '&_token={{ csrf_token() }}',
                success: function(response) {
                    btn.html(originalText).prop('disabled', false);
                    $('#transferBalanceModal').modal('hide');
                    showToast(response.message || 'Balance transferred successfully.', 'success');
                    setTimeout(function() {
                        location.reload();
                    }, 1200);
                },
                error: function(xhr) {
                    btn.html(originalText).prop('disabled', false);
                    var errMsg = 'Transfer failed';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errMsg = xhr.responseJSON.message;
                    }
                    showToast(errMsg, 'error');
                }
            });
        });
    });
</script>
@endsection
