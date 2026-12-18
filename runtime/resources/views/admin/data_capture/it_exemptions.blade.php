@extends('layouts.master')

@section('title') Income Tax Exemptions @endsection

@section('content')
<!-- Page Title & Header -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <div>
                <ol class="breadcrumb m-0 mb-1">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Data Capture</a></li>
                    <li class="breadcrumb-item active">Deduction - TDS</li>
                </ol>
                <h4 class="mb-0 fw-semibold text-dark">Income Tax Exemptions</h4>
                <p class="text-muted mb-0 fs-13">Capture amount of exempted allowances to avoid tax calculation on same.</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow-sm border-0">
            <div class="card-body p-3">
                <!-- Filters Form -->
                <form method="GET" action="{{ route('capture.itexemptions') }}" id="itExemptionFilterForm">
                    <!-- Row 1: Dropdown Filters -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label text-muted fs-12 fw-medium mb-1">Business Unit</label>
                            <select name="business_unit_id" class="form-select form-select-sm" onchange="document.getElementById('itExemptionFilterForm').submit()">
                                <option value="">All Business Units</option>
                                @foreach($businessUnits as $bu)
                                    <option value="{{ $bu->id }}" {{ request('business_unit_id') == $bu->id ? 'selected' : '' }}>{{ $bu->name ?? $bu->unit_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted fs-12 fw-medium mb-1">Location</label>
                            <select name="location_id" class="form-select form-select-sm" onchange="document.getElementById('itExemptionFilterForm').submit()">
                                <option value="">All Locations</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted fs-12 fw-medium mb-1">Department</label>
                            <select name="department_id" class="form-select form-select-sm" onchange="document.getElementById('itExemptionFilterForm').submit()">
                                <option value="">All Departments</option>
                                @foreach($departments as $dep)
                                    <option value="{{ $dep->id }}" {{ request('department_id') == $dep->id ? 'selected' : '' }}>{{ $dep->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Row 2: Control Toolbar -->
                    <div class="d-flex flex-wrap align-items-center mb-3 p-2 bg-light rounded border" style="gap: 10px;">
                        <span class="text-primary d-flex align-items-center" title="Financial Year Selector">
                            <i class="ri-calendar-line fs-18"></i>
                        </span>

                        <div style="width: 130px;">
                            <select name="financial_year" id="financial_year" class="form-select form-select-sm fw-bold" onchange="document.getElementById('itExemptionFilterForm').submit()">
                                @php
                                    $fyOptions = ['2024-25', '2025-26', '2026-27', '2027-28'];
                                @endphp
                                @foreach($fyOptions as $fy)
                                    <option value="{{ $fy }}" {{ $financialYear == $fy ? 'selected' : '' }}>{{ $fy }}</option>
                                @endforeach
                            </select>
                        </div>

                        <span class="text-primary d-flex align-items-center ms-2" title="Search Employee">
                            <i class="ri-user-search-line fs-18"></i>
                        </span>

                        <div style="width: 280px;">
                            <input type="text" name="employee_search" class="form-control form-control-sm" 
                                   placeholder="Search Employee Name" value="{{ request('employee_search') }}">
                        </div>

                        <button type="submit" class="btn btn-secondary btn-sm px-3 ms-1 d-flex align-items-center shadow-sm">
                            <i class="ri-check-line me-1 fs-15"></i> Load
                        </button>
                    </div>
                </form>

                <!-- Data Table -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" style="width: 50px;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3">SN</th>
                                <th scope="col" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3">EMPLOYEE NAME</th>
                                <th scope="col" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3">POSITION</th>
                                <th scope="col" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-end">GROSS SALARY</th>
                                <th scope="col" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-end">CALCULATED EXEMPTIONS</th>
                                <th scope="col" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-end" style="width: 220px;">ADDITIONAL EXEMPTIONS</th>
                                <th scope="col" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-end">NET SALARY</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($employees as $index => $employee)
                                @php
                                    $sn = ($employees->currentPage() - 1) * $employees->perPage() + $index + 1;
                                    $hasVal = ($employee->additional_exemptions > 0);
                                @endphp
                                <tr id="emp_row_{{ $employee->id }}">
                                    <td class="px-3 py-2 text-muted fw-semibold">{{ $sn }}</td>
                                    <td class="px-3 py-2">
                                        <div class="fw-bold text-dark fs-13 text-uppercase">
                                            {{ $employee->first_name }} {{ $employee->last_name }}
                                        </div>
                                        <div class="text-muted fs-12">{{ $employee->employee_code }}</div>
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="fw-semibold text-dark fs-12 text-uppercase">
                                            {{ $employee->currentWorkProfile && $employee->currentWorkProfile->designation ? $employee->currentWorkProfile->designation->name : ($employee->designation ?: 'N/A') }}
                                        </div>
                                        <div class="text-muted fs-12">
                                            {{ $employee->currentWorkProfile && $employee->currentWorkProfile->department ? $employee->currentWorkProfile->department->name : ($employee->department ?: 'N/A') }}
                                        </div>
                                    </td>
                                    <td class="px-3 py-2 text-end text-dark fw-medium fs-13">
                                        {{ number_format($employee->gross_salary, 2) }}
                                    </td>
                                    <td class="px-3 py-2 text-end text-dark fw-medium fs-13">
                                        {{ number_format($employee->calculated_exemptions, 2) }}
                                    </td>
                                    <td class="px-3 py-2 text-end">
                                        <div class="d-inline-flex align-items-center justify-content-end" style="gap: 6px;">
                                            <input type="number" step="any" min="0" 
                                                   class="form-control form-control-sm text-end inline-exemption-amount" 
                                                   id="exemption_{{ $employee->id }}" 
                                                   data-emp-id="{{ $employee->id }}" 
                                                   value="{{ $employee->additional_exemptions > 0 ? $employee->additional_exemptions : 0 }}" 
                                                   style="width: 120px; font-weight: 500;">
                                            
                                            <!-- Save Button -->
                                            <button type="button" 
                                                    class="btn btn-sm btn-success px-2 py-1 inline-save-btn shadow-sm" 
                                                    data-emp-id="{{ $employee->id }}" 
                                                    title="Save exemption">
                                                <i class="ri-save-3-line fs-14"></i>
                                            </button>

                                            <!-- Delete Button -->
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-danger px-2 py-1 inline-delete-btn shadow-sm" 
                                                    data-emp-id="{{ $employee->id }}" 
                                                    title="Delete exemption"
                                                    style="{{ $hasVal ? 'display: inline-flex;' : 'display: none;' }}">
                                                <i class="ri-delete-bin-line fs-14"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2 text-end fw-bold text-dark fs-13" id="net_salary_{{ $employee->id }}">
                                        {{ number_format($employee->net_salary, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="ri-inbox-line fs-24 d-block mb-1"></i> No employees found matching the selected filters.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Footer with Computation info & Pagination -->
                <div class="d-flex flex-wrap align-items-center justify-content-between pt-3 pb-1 border-top mt-2">
                    <div class="text-muted fs-12">
                        Computation from: <strong class="text-dark">{{ $computationFrom }}</strong>
                    </div>
                    <div>
                        @if($employees->hasPages())
                            <div class="d-flex align-items-center" style="gap: 8px;">
                                <span class="text-muted fs-12 me-2">Page {{ $employees->currentPage() }} of {{ $employees->lastPage() }}</span>
                                @if($employees->onFirstPage())
                                    <span class="btn btn-sm btn-light disabled">Previous</span>
                                @else
                                    <a href="{{ $employees->previousPageUrl() }}" class="btn btn-sm btn-light border">Previous</a>
                                @endif

                                @if($employees->hasMorePages())
                                    <a href="{{ $employees->nextPageUrl() }}" class="btn btn-sm btn-danger shadow-sm" style="background-color: #ea5455; border-color: #ea5455;">Next</a>
                                @else
                                    <span class="btn btn-sm btn-light disabled">Next</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Confirm Action Delete Modal (Matching Peach Header Theme) -->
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
                        <i class="ri-question-mark fs-20"></i>
                    </div>
                    <div class="fs-14 fw-medium text-dark" style="line-height: 1.4;">
                        Are you sure you want to remove this exemption?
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

@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        var pendingDeleteEmpId = null;
        var pendingDeleteContainer = null;
        var financialYear = $('#financial_year').val();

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

        // Save Additional Exemption
        $(document).on('click', '.inline-save-btn', function(e) {
            e.preventDefault();
            var btn = $(this);
            var container = btn.parent();
            var empId = btn.data('emp-id');
            var amount = $('#exemption_' + empId).val();
            var finYear = $('#financial_year').val();
            var originalBtnHtml = btn.html();

            if (amount === '' || isNaN(amount)) {
                showToast('Please enter a valid amount.', 'warning');
                return;
            }

            btn.html('<i class="ri-loader-4-line ri-spin fs-14"></i>').prop('disabled', true);

            $.ajax({
                url: '{{ route('capture.itexemptions.store') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    employee_id: empId,
                    financial_year: finYear,
                    additional_exemptions: amount
                },
                success: function(response) {
                    btn.html('<i class="ri-check-line fs-14"></i>').prop('disabled', false);
                    setTimeout(function() {
                        btn.html(originalBtnHtml);
                    }, 1200);

                    // Update Net Salary
                    if (response.net_salary_formatted) {
                        $('#net_salary_' + empId).text(response.net_salary_formatted);
                    }

                    // Show Delete button if amount > 0
                    var delBtn = container.find('.inline-delete-btn');
                    if (parseFloat(amount) > 0) {
                        delBtn.css('display', 'inline-flex').hide().fadeIn(300);
                    } else {
                        delBtn.fadeOut(300, function() {
                            $(this).css('display', 'none');
                        });
                    }

                    showToast('Exemption saved successfully.', 'success');
                },
                error: function(xhr) {
                    btn.html(originalBtnHtml).prop('disabled', false);
                    var errMsg = 'Error saving exemption';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errMsg = xhr.responseJSON.message;
                    }
                    showToast(errMsg, 'error');
                }
            });
        });

        // Trigger Save on pressing Enter
        $(document).on('keypress', '.inline-exemption-amount', function(e) {
            if (e.which == 13) {
                e.preventDefault();
                var btn = $(this).closest('div').find('.inline-save-btn');
                btn.click();
            }
        });

        // Open Confirm Action Modal on Delete button click
        $(document).on('click', '.inline-delete-btn', function(e) {
            e.preventDefault();
            pendingDeleteEmpId = $(this).data('emp-id');
            pendingDeleteContainer = $(this).parent();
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
            var container = pendingDeleteContainer;
            var finYear = $('#financial_year').val();

            $.ajax({
                url: '{{ route('capture.itexemptions.destroy') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    employee_id: empId,
                    financial_year: finYear
                },
                success: function(response) {
                    btn.html(originalBtnHtml).prop('disabled', false);
                    $('#confirmDeleteModal').modal('hide');

                    // Reset input value to 0
                    $('#exemption_' + empId).val(0);

                    // Update Net Salary
                    if (response.net_salary_formatted) {
                        $('#net_salary_' + empId).text(response.net_salary_formatted);
                    }

                    // Hide Delete button
                    if (container) {
                        container.find('.inline-delete-btn').fadeOut(300, function() {
                            $(this).css('display', 'none');
                        });
                    }

                    showToast('Exemption deleted successfully.', 'info');
                    pendingDeleteEmpId = null;
                    pendingDeleteContainer = null;
                },
                error: function(xhr) {
                    btn.html(originalBtnHtml).prop('disabled', false);
                    var errMsg = 'Error deleting exemption';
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
