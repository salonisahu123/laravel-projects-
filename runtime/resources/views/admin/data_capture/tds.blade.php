@extends('layouts.master')

@section('title') Income Tax (TDS) @endsection

@section('content')
<!-- Page Title & Header -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <div>
                <ol class="breadcrumb m-0 mb-1">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Data Capture</a></li>
                    <li class="breadcrumb-item active">Income Tax (TDS)</li>
                </ol>
                <h4 class="mb-0 fw-semibold">Income Tax (TDS)</h4>
                <p class="text-muted mb-0 fs-13">Capture TDS deduction manually, if you have already computed tax liability offline.</p>
            </div>
            <div class="page-title-right mt-2 mt-sm-0">
                <button type="button" class="btn btn-primary btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#copyPreviousModal">
                    <i class="mdi mdi-content-copy me-1"></i> Copy from Previous Period
                </button>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show py-2 px-3 shadow-sm" role="alert">
                <i class="mdi mdi-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show py-2 px-3 shadow-sm" role="alert">
                <i class="mdi mdi-alert-circle me-1"></i> {{ session('error') }}
                <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-body p-3">
                <!-- Filters Form -->
                <form method="GET" action="{{ route('capture.tds') }}" id="tdsFilterForm">
                    <!-- Row 1: Dropdown Filters -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label text-muted fs-12 fw-medium mb-1">Business Unit</label>
                            <select name="business_unit_id" class="form-select form-select-sm" onchange="document.getElementById('tdsFilterForm').submit()">
                                <option value="">All Business Units</option>
                                @foreach($businessUnits as $bu)
                                    <option value="{{ $bu->id }}" {{ request('business_unit_id') == $bu->id ? 'selected' : '' }}>{{ $bu->unit_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted fs-12 fw-medium mb-1">Location</label>
                            <select name="location_id" class="form-select form-select-sm" onchange="document.getElementById('tdsFilterForm').submit()">
                                <option value="">All Locations</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted fs-12 fw-medium mb-1">Department</label>
                            <select name="department_id" class="form-select form-select-sm" onchange="document.getElementById('tdsFilterForm').submit()">
                                <option value="">All Departments</option>
                                @foreach($departments as $dep)
                                    <option value="{{ $dep->id }}" {{ request('department_id') == $dep->id ? 'selected' : '' }}>{{ $dep->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Row 2: Control Toolbar -->
                    <div class="d-flex flex-wrap align-items-center mb-3 p-2 bg-light rounded border" style="gap: 10px;">
                        <span class="text-primary d-flex align-items-center" title="Payroll Month Selector">
                            <i class="mdi mdi-calendar-month fs-18"></i>
                        </span>

                        <div class="input-group input-group-sm" style="width: 175px;">
                            <input type="month" name="payroll_month" id="payroll_month" class="form-control form-control-sm fw-bold" 
                                   value="{{ $payrollMonth }}" onchange="document.getElementById('tdsFilterForm').submit()">
                        </div>

                        <span class="text-primary d-flex align-items-center ms-2" title="Search by Name or Code">
                            <i class="mdi mdi-magnify fs-18"></i>
                        </span>

                        <div class="input-group input-group-sm" style="width: 260px;">
                            <input type="text" name="employee_search" class="form-control form-control-sm" 
                                   placeholder="Search Employee Name" value="{{ request('employee_search') }}">
                        </div>

                        <button type="submit" class="btn btn-secondary btn-sm px-3 ms-1">
                            <i class="mdi mdi-refresh me-1"></i> Load
                        </button>
                    </div>
                </form>

                <!-- Data Table -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle table-nowrap mb-0 border">
                        <thead class="table-light text-muted">
                            <tr class="fs-12 fw-semibold text-uppercase">
                                <th style="width: 60px;" class="text-center">SN</th>
                                <th style="width: 280px;">EMPLOYEE NAME</th>
                                <th style="width: 260px;">POSITION</th>
                                <th style="width: 160px;">
                                    STATUS 
                                    <i class="mdi mdi-information-outline text-primary ms-1" style="font-size: 13px;" title="TDS Deduction Status"></i>
                                </th>
                                <th style="width: 220px;" class="text-end pe-3">AMOUNT</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($employees as $index => $employee)
                            <tr data-emp-id="{{ $employee->id }}">
                                <td class="text-center text-muted fw-medium fs-13">
                                    {{ $employees->firstItem() ? ($employees->firstItem() + $index) : ($index + 1) }}
                                </td>
                                <td>
                                    <div class="fw-bold text-uppercase text-dark fs-13">
                                        {{ $employee->first_name }} {{ $employee->last_name }}
                                    </div>
                                    <div class="text-muted fs-12">
                                        {{ $employee->employee_code }}
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-uppercase text-dark fs-13">
                                        {{ $employee->designation ?? $employee->currentWorkProfile?->designation?->name ?? '-' }}
                                    </div>
                                    <div class="text-muted fs-12">
                                        {{ $employee->department ?? $employee->currentWorkProfile?->department?->name ?? '-' }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success fs-12">
                                        <i class="mdi mdi-circle-medium align-middle me-1"></i> Enabled
                                    </span>
                                </td>
                                <td class="text-end pe-3">
                                    <div class="d-inline-flex align-items-center justify-content-end">
                                        <!-- Amount input -->
                                        <input type="number" 
                                               class="form-control form-control-sm text-end inline-amount" 
                                               id="amount_{{ $employee->id }}" 
                                               value="{{ (int)$employee->current_tds_amount }}" 
                                               step="1" 
                                               min="0"
                                               style="width: 85px; height: 32px; font-weight: 500;">

                                        <!-- Save Button (Teal / Emerald Circle) -->
                                        <button type="button" 
                                                class="btn btn-sm rounded-circle text-white d-flex align-items-center justify-content-center ms-2 inline-save-btn shadow-none flex-shrink-0" 
                                                data-emp-id="{{ $employee->id }}" 
                                                title="Save TDS"
                                                style="background-color: #00b494; border-color: #00b494; width: 32px; height: 32px; min-width: 32px; padding: 0;">
                                            <i class="mdi mdi-content-save fs-16"></i>
                                        </button>

                                        <!-- Delete Button (Pink-Red Circle) -->
                                        <button type="button" 
                                                class="btn btn-sm rounded-circle text-white align-items-center justify-content-center ms-2 inline-delete-btn shadow-none flex-shrink-0" 
                                                data-emp-id="{{ $employee->id }}" 
                                                data-emp-name="{{ $employee->first_name }} {{ $employee->last_name }}"
                                                title="Remove Declaration"
                                                style="background-color: #e84d68; border-color: #e84d68; width: 32px; height: 32px; min-width: 32px; padding: 0; display: {{ (!empty($employee->has_tds_capture)) ? 'inline-flex' : 'none' }};">
                                            <i class="mdi mdi-trash-can-outline fs-16"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted fs-13">
                                    <i class="mdi mdi-account-search fs-24 d-block mb-1 text-muted"></i>
                                    No employees found for the selected criteria.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Bottom Bar: Theme Callout Alert & Pagination -->
                <div class="d-flex flex-wrap align-items-center justify-content-between mt-3 pt-2" style="gap: 15px;">
                    <!-- Info Alert Styled to Theme -->
                    <div class="alert alert-primary-subtle text-primary border-0 p-2 px-3 d-flex align-items-center mb-0" style="border-radius: 6px; max-width: 650px;">
                        <i class="mdi mdi-information fs-20 text-primary me-2"></i>
                        <div class="fs-12 text-dark" style="line-height: 1.4;">
                            <div>Capturing TDS here will skip system computed income tax calculation for selected employee(s).</div>
                            <div class="mt-1">
                                Global Income Tax Setting: <strong class="text-primary">{{ $isGlobalTdsEnabled ? 'Enabled' : 'Disabled' }}</strong>
                                <i class="mdi mdi-information-outline text-primary ms-1" style="font-size: 13px;" title="Global TDS Deduction Status"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Theme Pagination -->
                    @if(isset($employees) && method_exists($employees, 'hasPages') && $employees->hasPages())
                    <div class="d-flex align-items-center ms-auto">
                        <span class="me-3 text-muted fs-13">
                            Page {{ $employees->currentPage() }} of {{ $employees->lastPage() }}
                        </span>
                        <div class="btn-group btn-group-sm">
                            @if($employees->onFirstPage())
                                <button type="button" class="btn btn-outline-primary btn-sm" disabled>Previous</button>
                            @else
                                <a href="{{ $employees->previousPageUrl() }}" class="btn btn-primary btn-sm">Previous</a>
                            @endif

                            @if($employees->hasMorePages())
                                <a href="{{ $employees->nextPageUrl() }}" class="btn btn-primary btn-sm ms-1">Next</a>
                            @else
                                <button type="button" class="btn btn-outline-primary btn-sm ms-1" disabled>Next</button>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Confirm Action Delete Modal (Matching Screenshot) -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 8px; overflow: hidden;">
            <div class="modal-header py-2 px-3 border-0" style="background-color: #fed7aa;">
                <h5 class="modal-title fs-15 fw-bold text-dark mb-0">Confirm Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 11px;"></button>
            </div>
            <div class="modal-body py-4 px-4 bg-white">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 38px; height: 38px;">
                        <i class="mdi mdi-help fs-20"></i>
                    </div>
                    <div class="fs-14 fw-medium text-dark" style="line-height: 1.4;">
                        Are you sure you want to remove this declaration?
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-white pt-0 pb-3 pe-4 justify-content-end" style="gap: 8px;">
                <button type="button" class="btn btn-link text-secondary text-decoration-none px-3" data-bs-dismiss="modal" style="font-size: 13px;">Cancel</button>
                <button type="button" class="btn btn-sm px-4 fw-semibold text-dark shadow-sm" id="btnConfirmDelete" style="background-color: #f7ca88; border-color: #f7ca88; font-size: 13px; border-radius: 4px;">Delete</button>
            </div>
        </div>
    </div>
</div>

<!-- Copy from Previous Period Modal -->
<div class="modal fade" id="copyPreviousModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('capture.tds.copy_previous') }}" method="POST">
            @csrf
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom pb-2">
                    <h5 class="modal-title fs-15 fw-bold text-primary">
                        <i class="mdi mdi-content-copy me-1"></i> Copy TDS from Previous Period
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <input type="hidden" name="payroll_month" value="{{ $payrollMonth }}">
                    <input type="hidden" name="copy_from_month" id="copy_from_month" value="{{ date('Y-m', strtotime($payrollMonth . '-01 -1 month')) }}">
                    @if(isset($employees))
                        @foreach($employees as $emp)
                            <input type="hidden" name="employee_ids[]" value="{{ $emp->id }}">
                        @endforeach
                    @endif
                    
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-4 col-form-label fs-13 text-muted">Copy From</label>
                        <div class="col-sm-8 d-flex align-items-center">
                            <button type="button" class="btn btn-sm btn-light border" id="btn-prev-month">
                                <i class="mdi mdi-chevron-left"></i>
                            </button>
                            <span class="mx-3 fw-bold fs-13 text-primary" id="display_from_month"></span>
                            <button type="button" class="btn btn-sm btn-light border" id="btn-next-month">
                                <i class="mdi mdi-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="row align-items-center">
                        <label class="col-sm-4 col-form-label fs-13 text-muted">Copy To</label>
                        <div class="col-sm-8">
                            <span class="fw-bold fs-13 text-uppercase text-dark">{{ strtoupper(date('M - Y', strtotime($payrollMonth . '-01'))) }}</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top pt-2">
                    <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btn-sm px-3 shadow-sm" {{ (!isset($employees) || count($employees) == 0) ? 'disabled' : '' }}>
                        <i class="mdi mdi-content-copy me-1"></i> Copy
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        var pendingDeleteEmpId = null;
        var pendingDeleteRow = null;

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

        // AJAX Save TDS Amount
        $('.inline-save-btn').on('click', function(e) {
            e.preventDefault();
            
            var btn = $(this);
            var row = btn.closest('tr');
            var empId = btn.data('emp-id');
            var amount = $('#amount_' + empId).val();
            var payrollMonth = $('#payroll_month').val();
            
            var originalBtnHtml = btn.html();
            
            if(amount === '') {
                showToast('Please enter an amount.', 'warning');
                return;
            }

            btn.html('<i class="mdi mdi-loading mdi-spin fs-14"></i>').prop('disabled', true);

            $.ajax({
                url: '{{ route('capture.tds.store') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    employee_id: empId,
                    payroll_month: payrollMonth,
                    amount: amount
                },
                success: function(response) {
                    btn.html('<i class="mdi mdi-check fs-16"></i>').prop('disabled', false);
                    setTimeout(function() {
                        btn.html(originalBtnHtml);
                    }, 1200);

                    // Show Delete button in this row
                    var delBtn = row.find('.inline-delete-btn');
                    if (delBtn.css('display') === 'none') {
                        delBtn.css('display', 'inline-flex').hide().fadeIn(300);
                    }
                    
                    showToast('TDS declaration saved successfully.', 'success');
                },
                error: function(xhr) {
                    btn.html(originalBtnHtml).prop('disabled', false);
                    var errMsg = 'Error saving data';
                    if(xhr.responseJSON && xhr.responseJSON.message) {
                        errMsg = xhr.responseJSON.message;
                    }
                    showToast(errMsg, 'error');
                }
            });
        });

        // Trigger save on pressing Enter inside amount input
        $(document).on('keypress', '.inline-amount', function(e) {
            if(e.which == 13) {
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
            btn.html('<i class="mdi mdi-loading mdi-spin me-1"></i> Deleting...').prop('disabled', true);

            var payrollMonth = $('#payroll_month').val();

            $.ajax({
                url: '{{ route('capture.tds.destroy') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    employee_id: pendingDeleteEmpId,
                    payroll_month: payrollMonth
                },
                success: function(response) {
                    btn.html(originalBtnHtml).prop('disabled', false);
                    $('#confirmDeleteModal').modal('hide');

                    if (pendingDeleteRow) {
                        // Hide Delete button
                        pendingDeleteRow.find('.inline-delete-btn').fadeOut(300, function() {
                            $(this).css('display', 'none');
                        });
                        // Reset amount to 0
                        $('#amount_' + pendingDeleteEmpId).val(0);
                    }

                    showToast('Declaration removed successfully.', 'info');
                    pendingDeleteEmpId = null;
                    pendingDeleteRow = null;
                },
                error: function(xhr) {
                    btn.html(originalBtnHtml).prop('disabled', false);
                    var errMsg = 'Error removing declaration';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errMsg = xhr.responseJSON.message;
                    }
                    showToast(errMsg, 'error');
                }
            });
        });

        // Modal Copy From Month logic
        var fromMonthInput = $('#copy_from_month');
        var displayFromMonth = $('#display_from_month');
        var targetMonth = '{{ $payrollMonth }}';
        
        function formatMonthDisplay(ymString) {
            if (!ymString) return '';
            var parts = ymString.split('-');
            var year = parts[0];
            var month = parseInt(parts[1], 10) - 1;
            var date = new Date(year, month, 1);
            var monthName = date.toLocaleString('default', { month: 'short' }).toUpperCase();
            return monthName + ' - ' + year;
        }

        function addMonths(ymString, increment) {
            var parts = ymString.split('-');
            var year = parseInt(parts[0], 10);
            var month = parseInt(parts[1], 10) - 1;
            var date = new Date(year, month + increment, 1);
            var newYear = date.getFullYear();
            var newMonth = date.getMonth() + 1;
            return newYear + '-' + (newMonth < 10 ? '0' : '') + newMonth;
        }
        
        function updateDisplay() {
            var val = fromMonthInput.val();
            displayFromMonth.text(formatMonthDisplay(val));
            
            if (val >= targetMonth) {
                $('#btn-next-month').prop('disabled', true);
            } else {
                $('#btn-next-month').prop('disabled', false);
            }
        }

        $('#btn-prev-month').on('click', function() {
            var current = fromMonthInput.val();
            var newMonth = addMonths(current, -1);
            fromMonthInput.val(newMonth);
            updateDisplay();
        });

        $('#btn-next-month').on('click', function() {
            var current = fromMonthInput.val();
            if (current < targetMonth) {
                var newMonth = addMonths(current, 1);
                fromMonthInput.val(newMonth);
                updateDisplay();
            }
        });

        updateDisplay();
    });
</script>
@endsection
