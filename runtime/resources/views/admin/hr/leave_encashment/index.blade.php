@extends('layouts.master')

@section('title') Leave Encashment @endsection

@section('content')
<!-- Page Title & Header -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <div>
                <ol class="breadcrumb m-0 mb-1">
                    <li class="breadcrumb-item"><a href="javascript:void(0);" class="text-primary">Payroll</a></li>
                    <li class="breadcrumb-item active">Leave Encashment</li>
                </ol>
                <h4 class="mb-0 fw-semibold text-dark">Leave Encashment</h4>
                <p class="text-muted mb-0 fs-13">Calculate leave encashment and add to current period payroll</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <!-- Filter & Calculation Card -->
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('attendance.encashment') }}" id="encashmentFilterForm">
                    <input type="hidden" name="action" value="generate">

                    <!-- Row 1: Location, Cost Center, Department -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label text-muted fs-12 fw-medium mb-1">Location</label>
                            <select name="location_id" class="form-select form-select-sm" onchange="document.getElementById('encashmentFilterForm').submit()">
                                <option value="">All Locations</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}" {{ $locationId == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted fs-12 fw-medium mb-1">Cost Center</label>
                            <select name="cost_center_id" class="form-select form-select-sm" onchange="document.getElementById('encashmentFilterForm').submit()">
                                <option value="">All Cost Centers</option>
                                @foreach($costCenters as $cc)
                                    <option value="{{ $cc->id }}" {{ $costCenterId == $cc->id ? 'selected' : '' }}>{{ $cc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted fs-12 fw-medium mb-1">Department</label>
                            <select name="department_id" class="form-select form-select-sm" onchange="document.getElementById('encashmentFilterForm').submit()">
                                <option value="">All Departments</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ $departmentId == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Row 2: Payment Period, Select Leave, Employee Search -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label text-muted fs-12 fw-medium mb-1">Payment Period</label>
                            <div class="input-group input-group-sm">
                                <button class="btn btn-outline-primary" type="button" onclick="changePeriod(-1)" title="Previous Month">
                                    <i class="ri-arrow-left-s-line"></i>
                                </button>
                                <input type="text" class="form-control text-center bg-white fw-bold text-primary" readonly 
                                       value="{{ strtoupper(\Carbon\Carbon::create($year, $month, 1)->format('M-Y')) }}">
                                <input type="hidden" name="month" id="filter_month" value="{{ $month }}">
                                <input type="hidden" name="year" id="filter_year" value="{{ $year }}">
                                <button class="btn btn-outline-primary" type="button" onclick="changePeriod(1)" title="Next Month">
                                    <i class="ri-arrow-right-s-line"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-muted fs-12 fw-medium mb-1">Select Leave <span class="text-danger">*</span></label>
                            <select name="leave_type_id" id="leave_type_id" class="form-select form-select-sm fw-medium" onchange="document.getElementById('encashmentFilterForm').submit()">
                                <option value="">- Select -</option>
                                @foreach($leaveTypes as $lt)
                                    <option value="{{ $lt->id }}" {{ $selectedLeaveTypeId == $lt->id ? 'selected' : '' }}>
                                        {{ $lt->short_name ? $lt->short_name . ' - ' : '' }}{{ $lt->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-muted fs-12 fw-medium mb-1">Employee</label>
                            <div class="input-group input-group-sm">
                                <input type="text" name="employee_search" class="form-control form-control-sm" 
                                       placeholder="All Employees" value="{{ $employeeSearch }}">
                                <button class="btn btn-primary" type="submit">
                                    <i class="ri-search-line"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: Select Components, Balance As On, Balance Above -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label text-muted fs-12 fw-medium mb-1">
                                Select Components 
                                <i class="ri-information-fill text-muted ms-1 fs-13" data-bs-toggle="tooltip" title="Components included in employee daily rate calculation"></i>
                            </label>
                            <div class="p-2 bg-light rounded border border-light-subtle d-flex flex-wrap align-items-center" style="gap: 16px;">
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="components[]" value="basic" id="comp_basic" 
                                           {{ in_array('basic', $components) ? 'checked' : '' }} onchange="document.getElementById('encashmentFilterForm').submit()">
                                    <label class="form-check-label fs-12 text-dark fw-medium" for="comp_basic">Basic Salary</label>
                                </div>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="components[]" value="hra" id="comp_hra" 
                                           {{ in_array('hra', $components) ? 'checked' : '' }} onchange="document.getElementById('encashmentFilterForm').submit()">
                                    <label class="form-check-label fs-12 text-dark fw-medium" for="comp_hra">House Rent Allowance</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-muted fs-12 fw-medium mb-1">
                                Balance As On 
                                <i class="ri-information-fill text-muted ms-1 fs-13" data-bs-toggle="tooltip" title="Reference date for calculating eligible leave balances"></i>
                            </label>
                            <div class="input-group input-group-sm">
                                <button class="btn btn-outline-primary" type="button" onclick="changeBalancePeriod(-1)">
                                    <i class="ri-arrow-left-s-line"></i>
                                </button>
                                <input type="text" class="form-control text-center bg-white fw-bold text-primary" readonly 
                                       value="{{ strtoupper(\Carbon\Carbon::create($balanceYear, $balanceMonth, 1)->format('M-Y')) }}">
                                <input type="hidden" name="balance_month" id="filter_balance_month" value="{{ $balanceMonth }}">
                                <input type="hidden" name="balance_year" id="filter_balance_year" value="{{ $balanceYear }}">
                                <button class="btn btn-outline-primary" type="button" onclick="changeBalancePeriod(1)">
                                    <i class="ri-arrow-right-s-line"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-muted fs-12 fw-medium mb-1">
                                Balance Above 
                                <i class="ri-information-fill text-muted ms-1 fs-13" data-bs-toggle="tooltip" title="Minimum balance threshold; only balance exceeding this amount is encashable"></i>
                            </label>
                            <input type="number" step="0.5" min="0" class="form-control form-control-sm text-center fw-medium" 
                                   name="balance_above" id="balance_above" value="{{ $balanceAbove }}" onchange="document.getElementById('encashmentFilterForm').submit()">
                        </div>
                    </div>

                    <!-- Row 4: Action Buttons Toolbar -->
                    <div class="d-flex flex-wrap align-items-center justify-content-between pt-2 border-top">
                        <div>
                            <button type="submit" class="btn btn-primary btn-sm px-3 shadow-sm d-inline-flex align-items-center">
                                <i class="ri-settings-4-line me-1 fs-14"></i> Generate Summary
                            </button>
                        </div>
                        <div class="d-flex align-items-center" style="gap: 8px;">
                            <button type="button" class="btn btn-secondary btn-sm px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#encashmentHistoryModal">
                                <i class="ri-history-line me-1 fs-14"></i> History
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-sm px-3 shadow-sm" id="btnTriggerDelete" title="Remove processed encashment for this period">
                                <i class="ri-delete-bin-line me-1 fs-14"></i> Delete
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Encashment Summary Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-light py-2 px-3 border-bottom d-flex flex-wrap align-items-center justify-content-between">
                <h5 class="card-title fs-14 fw-bold text-dark mb-0 d-flex align-items-center">
                    <i class="ri-money-dollar-circle-line text-primary me-2 fs-16"></i> Encashment Summary
                </h5>
                <div class="d-flex align-items-center" style="gap: 16px;">
                    <span class="fs-12 text-muted fw-medium">
                        Eligible Employees: 
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1 fs-12 fw-bold ms-1" id="badge_eligible_count">
                            {{ $eligibleCount }}
                        </span>
                    </span>
                    <span class="fs-12 text-muted fw-medium">
                        Total Payable: 
                        <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 fs-12 fw-bold ms-1">
                            ₹<span id="badge_total_payable">{{ number_format($totalPayable, 2) }}</span>
                        </span>
                    </span>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th scope="col" style="width: 5%;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-center">SN</th>
                                <th scope="col" style="width: 12%;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3">E-CODE</th>
                                <th scope="col" style="width: 25%;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3">EMPLOYEE NAME</th>
                                <th scope="col" style="width: 13%;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-center">LEAVE BALANCE</th>
                                <th scope="col" style="width: 13%;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-center">DAILY SALARY</th>
                                <th scope="col" style="width: 15%;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-center">ENCASHMENT DAYS</th>
                                <th scope="col" style="width: 17%;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-end pe-4">ENCASHMENT AMOUNT</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($employees as $index => $emp)
                                <tr id="encash_row_{{ $emp->id }}">
                                    <!-- Serial Number -->
                                    <td class="px-3 py-2 text-center text-muted fs-12">
                                        {{ $index + 1 }}
                                    </td>

                                    <!-- Employee Code -->
                                    <td class="px-3 py-2 text-muted fs-12 fw-semibold">
                                        {{ $emp->employee_code }}
                                    </td>

                                    <!-- Employee Name & Designation -->
                                    <td class="px-3 py-2">
                                        <div class="fw-bold text-dark fs-13 text-uppercase">
                                            {{ $emp->first_name }} {{ $emp->last_name }}
                                        </div>
                                        <div class="text-muted fs-11">
                                            {{ $emp->currentWorkProfile && $emp->currentWorkProfile->designation ? $emp->currentWorkProfile->designation->name : ($emp->designation ?: 'N/A') }}
                                            @if($emp->currentWorkProfile && $emp->currentWorkProfile->location)
                                                &bull; {{ $emp->currentWorkProfile->location->name }}
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Leave Balance -->
                                    <td class="px-3 py-2 text-center fs-13 fw-semibold text-dark">
                                        {{ (float) $emp->leave_balance }}
                                    </td>

                                    <!-- Daily Salary -->
                                    <td class="px-3 py-2 text-center fs-13 text-dark fw-medium">
                                        ₹{{ number_format($emp->daily_salary, 2) }}
                                    </td>

                                    <!-- Encashment Days Input -->
                                    <td class="px-3 py-2 text-center">
                                        <input type="number" step="0.5" min="0" max="{{ (float)$emp->leave_balance }}" 
                                               class="form-control form-control-sm text-center fw-bold encash-days-input" 
                                               style="width: 80px; margin: 0 auto;" 
                                               data-emp-id="{{ $emp->id }}" 
                                               data-daily-salary="{{ $emp->daily_salary }}" 
                                               data-max-balance="{{ $emp->leave_balance }}" 
                                               value="{{ (float) $emp->max_encashment }}">
                                    </td>

                                    <!-- Encashment Amount -->
                                    <td class="px-3 py-2 text-end pe-4 fs-13 fw-bold text-dark" id="amount_{{ $emp->id }}">
                                        ₹{{ number_format($emp->encashment_amount, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-5">
                                        <i class="ri-user-search-line fs-28 d-block mb-2 text-primary"></i>
                                        No eligible employees found for this period and leave type. Select criteria and click 'Generate Summary'.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Footer with Action Buttons -->
                @if(count($employees) > 0)
                    <div class="d-flex flex-wrap align-items-center justify-content-between p-3 border-top bg-light-subtle">
                        <div class="d-flex align-items-center" style="gap: 10px;">
                            <button type="button" class="btn btn-success btn-sm px-4 shadow-sm fw-medium d-inline-flex align-items-center" id="btnProcessEncashment" onclick="processEncashment()">
                                <i class="ri-check-line me-1 fs-15"></i> Process
                            </button>
                            <a href="{{ route('attendance.encashment.export', request()->all()) }}" class="btn btn-secondary btn-sm px-3 shadow-sm d-inline-flex align-items-center">
                                <i class="ri-download-2-line me-1 fs-15"></i> Download
                            </a>
                        </div>
                        <div class="text-muted fs-12 fst-italic">
                            Processed encashments will deduct eligible leave balances and be credited to payroll.
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>

<!-- History Modal -->
<div class="modal fade" id="encashmentHistoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header py-3 px-4 bg-light border-bottom">
                <h5 class="modal-title fs-15 fw-bold text-dark mb-0 d-flex align-items-center">
                    <i class="ri-history-line text-primary me-2 fs-18"></i> Leave Encashment History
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
                                <th class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-center">Period</th>
                                <th class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-center">Days</th>
                                <th class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-end pe-3">Amount</th>
                                <th class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($historyList ?? [] as $hist)
                                <tr>
                                    <td class="px-3 py-2 fs-12 text-muted">
                                        {{ \Carbon\Carbon::parse($hist->created_at)->format('d-M-Y') }}
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="fw-semibold text-dark fs-12">
                                            {{ $hist->employee ? $hist->employee->first_name . ' ' . $hist->employee->last_name : 'Employee #' . $hist->employee_id }}
                                        </div>
                                        <div class="text-muted fs-11">
                                            {{ $hist->employee ? $hist->employee->employee_code : '' }}
                                        </div>
                                    </td>
                                    <td class="px-3 py-2 fs-12">
                                        <span class="badge bg-light text-primary border">
                                            {{ $hist->leaveType ? $hist->leaveType->name : 'N/A' }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 text-center fs-12 text-muted">
                                        {{ strtoupper(\Carbon\Carbon::create($hist->period_year, $hist->period_month, 1)->format('M-Y')) }}
                                    </td>
                                    <td class="px-3 py-2 text-center fs-12 fw-bold text-primary">
                                        {{ (float)$hist->encashment_days }}
                                    </td>
                                    <td class="px-3 py-2 text-end pe-3 fs-12 fw-bold text-success">
                                        ₹{{ number_format($hist->encashment_amount, 2) }}
                                    </td>
                                    <td class="px-3 py-2 text-center">
                                        <span class="badge bg-success-subtle text-success fs-11">
                                            <i class="ri-checkbox-circle-line me-1"></i> {{ $hist->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4 fs-13">
                                        <i class="ri-inbox-line fs-24 d-block mb-1 text-primary"></i> No leave encashment records found.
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

<!-- Confirm Delete Modal -->
<div class="modal fade" id="confirmDeleteEncashModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header py-3 px-4 bg-light border-bottom">
                <h5 class="modal-title fs-15 fw-bold text-dark mb-0 d-flex align-items-center">
                    <i class="ri-error-warning-line text-warning me-2 fs-18"></i> Confirm Delete
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4 px-4 bg-white">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-danger-subtle text-danger d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 44px; height: 44px;">
                        <i class="ri-delete-bin-line fs-22"></i>
                    </div>
                    <div class="fs-14 fw-medium text-dark" style="line-height: 1.5;">
                        Are you sure you want to delete processed leave encashment for this period? Deducted leave balances will be restored to employees.
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top bg-light py-2 px-4 justify-content-end" style="gap: 8px;">
                <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-sm btn-danger px-4 fw-medium shadow-sm" id="btnConfirmDeleteEncash">Delete & Restore</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function changePeriod(step) {
        let m = parseInt(document.getElementById('filter_month').value, 10);
        let y = parseInt(document.getElementById('filter_year').value, 10);
        
        m += step;
        if (m > 12) { m = 1; y += 1; }
        if (m < 1) { m = 12; y -= 1; }
        
        document.getElementById('filter_month').value = m;
        document.getElementById('filter_year').value = y;
        document.getElementById('encashmentFilterForm').submit();
    }

    function changeBalancePeriod(step) {
        let m = parseInt(document.getElementById('filter_balance_month').value, 10);
        let y = parseInt(document.getElementById('filter_balance_year').value, 10);
        
        m += step;
        if (m > 12) { m = 1; y += 1; }
        if (m < 1) { m = 12; y -= 1; }
        
        document.getElementById('filter_balance_month').value = m;
        document.getElementById('filter_balance_year').value = y;
        document.getElementById('encashmentFilterForm').submit();
    }

    // Helper to format currency
    function formatCurrency(val) {
        return parseFloat(val).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    // Recalculate totals dynamically
    function recalculateTotals() {
        let total = 0;
        let count = 0;

        $('.encash-days-input').each(function() {
            let days = parseFloat($(this).val()) || 0;
            let dailySalary = parseFloat($(this).data('daily-salary')) || 0;
            let empId = $(this).data('emp-id');

            let amount = days * dailySalary;
            $('#amount_' + empId).text('₹' + formatCurrency(amount));

            if (days > 0) {
                total += amount;
                count++;
            }
        });

        $('#badge_total_payable').text(formatCurrency(total));
    }

    // Toast Notification using SweetAlert2
    function showToast(message, iconType) {
        if (typeof Swal !== 'undefined') {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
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

    // Process Leave Encashment AJAX
    function processEncashment() {
        let encashments = [];
        $('.encash-days-input').each(function() {
            let days = parseFloat($(this).val()) || 0;
            let empId = $(this).data('emp-id');
            let dailySalary = parseFloat($(this).data('daily-salary')) || 0;

            if (days > 0) {
                encashments.push({
                    employee_id: empId,
                    days: days,
                    daily_salary: dailySalary
                });
            }
        });

        if (encashments.length === 0) {
            showToast('No eligible encashment days to process.', 'warning');
            return;
        }

        let leaveTypeId = $('#leave_type_id').val();
        let month = $('#filter_month').val();
        let year = $('#filter_year').val();

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Process Leave Encashment?',
                text: 'Process leave encashment for ' + encashments.length + ' employee(s)? This will deduct leave balances and credit payroll.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#162d50',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Process Now'
            }).then((result) => {
                if (result.isConfirmed) {
                    executeProcessAjax(encashments, leaveTypeId, month, year);
                }
            });
        } else {
            if (confirm('Process leave encashment for ' + encashments.length + ' employee(s)?')) {
                executeProcessAjax(encashments, leaveTypeId, month, year);
            }
        }
    }

    function executeProcessAjax(encashments, leaveTypeId, month, year) {
        let btn = $('#btnProcessEncashment');
        let originalText = btn.html();
        btn.html('<i class="ri-loader-4-line ri-spin me-1"></i> Processing...').prop('disabled', true);

        $.ajax({
            url: '{{ route('attendance.encashment.process') }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                encashments: encashments,
                leave_type_id: leaveTypeId,
                month: month,
                year: year
            },
            success: function(response) {
                btn.html(originalText).prop('disabled', false);
                showToast(response.message || 'Encashment processed successfully!', 'success');
                setTimeout(function() {
                    location.reload();
                }, 1500);
            },
            error: function(xhr) {
                btn.html(originalText).prop('disabled', false);
                let errMsg = 'Error processing encashment';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errMsg = xhr.responseJSON.message;
                }
                showToast(errMsg, 'error');
            }
        });
    }

    $(document).ready(function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Live calculation on encashment input
        $(document).on('input', '.encash-days-input', function() {
            let max = parseFloat($(this).attr('max')) || 0;
            let val = parseFloat($(this).val()) || 0;

            if (val > max) {
                $(this).val(max);
                showToast('Days cannot exceed available leave balance (' + max + ')', 'warning');
            }
            recalculateTotals();
        });

        // Trigger Delete Modal
        $('#btnTriggerDelete').on('click', function(e) {
            e.preventDefault();
            $('#confirmDeleteEncashModal').modal('show');
        });

        // Confirm Delete AJAX
        $('#btnConfirmDeleteEncash').on('click', function(e) {
            e.preventDefault();
            let btn = $(this);
            let originalText = btn.html();
            btn.html('<i class="ri-loader-4-line ri-spin me-1"></i> Deleting...').prop('disabled', true);

            let leaveTypeId = $('#leave_type_id').val();
            let month = $('#filter_month').val();
            let year = $('#filter_year').val();

            $.ajax({
                url: '{{ route('attendance.encashment.destroy') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    leave_type_id: leaveTypeId,
                    month: month,
                    year: year
                },
                success: function(response) {
                    btn.html(originalText).prop('disabled', false);
                    $('#confirmDeleteEncashModal').modal('hide');
                    showToast(response.message || 'Encashment deleted and balances restored.', 'info');
                    setTimeout(function() {
                        location.reload();
                    }, 1400);
                },
                error: function(xhr) {
                    btn.html(originalText).prop('disabled', false);
                    let errMsg = 'Error deleting encashment';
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
