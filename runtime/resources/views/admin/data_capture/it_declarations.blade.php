@extends('layouts.master')

@section('title') IT Declarations @endsection

@section('content')
<!-- Page Title & Header -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <div>
                <ol class="breadcrumb m-0 mb-1">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Data Capture</a></li>
                    <li class="breadcrumb-item active">IT Declarations</li>
                </ol>
                <h4 class="mb-0 fw-semibold text-dark">Income Tax Declarations</h4>
                <p class="text-muted mb-0 fs-13">Update income tax declarations to calculate TDS on employee salary</p>
            </div>
            <div class="page-title-right mt-2 mt-sm-0">
                @if($selectedEmployee)
                <span class="badge bg-primary-subtle text-primary fs-12 px-3 py-2 border border-primary-subtle">
                    <i class="ri-user-star-line me-1"></i> {{ $selectedEmployee->employee_code }} - {{ $selectedEmployee->first_name }} {{ $selectedEmployee->last_name }}
                </span>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <!-- Top Toolbar / Filter Form -->
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('capture.itdeclarations') }}" id="itFilterForm">
                    <div class="d-flex flex-wrap align-items-center" style="gap: 12px;">
                        <!-- Financial Year Dropdown -->
                        <div class="d-flex align-items-center">
                            <span class="text-primary d-flex align-items-center me-2" title="Financial Year">
                                <i class="ri-calendar-line fs-18"></i>
                            </span>
                            <div style="width: 130px;">
                                <select name="financial_year" id="financial_year" class="form-select form-select-sm fw-bold">
                                    @php
                                        $fyOptions = ['2024-25', '2025-26', '2026-27', '2027-28'];
                                    @endphp
                                    @foreach($fyOptions as $fy)
                                        <option value="{{ $fy }}" {{ $financialYear == $fy ? 'selected' : '' }}>{{ $fy }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- User Icon -->
                        <span class="text-primary d-flex align-items-center ms-1">
                            <i class="ri-user-search-line fs-18"></i>
                        </span>

                        <!-- Employee Select Dropdown -->
                        <div style="min-width: 280px; flex-grow: 1; max-width: 450px;">
                            <select name="employee_id" id="employee_id" class="form-select form-select-sm" data-choices data-choices-search-true>
                                <option value="">Select Employee (Name or Code)</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}" {{ ($selectedEmployee && $selectedEmployee->id == $emp->id) ? 'selected' : '' }}>
                                        {{ $emp->employee_code }} - {{ $emp->first_name }} {{ $emp->last_name }} {{ $emp->currentWorkProfile && $emp->currentWorkProfile->designation ? '('.$emp->currentWorkProfile->designation->name.')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Load Button -->
                        <button type="submit" class="btn btn-secondary btn-sm px-3 shadow-sm d-flex align-items-center">
                            <i class="ri-check-line me-1 fs-15"></i> Load
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if(!$selectedEmployee)
            <div class="card shadow-sm border-0">
                <div class="card-body text-center py-5">
                    <div class="text-muted fs-15">
                        <i class="ri-user-search-line fs-48 text-primary mb-3 d-block"></i>
                        No employee found or selected. Please select an employee from the dropdown above and click <strong>Load</strong>.
                    </div>
                </div>
            </div>
        @else

            <!-- Section 1: Tax Regime Selection -->
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header border-0 bg-light py-2 px-3">
                    <h5 class="card-title mb-0 fs-14 fw-bold text-dark">Tax Regime Selection</h5>
                </div>
                <div class="card-body py-3 px-3">
                    <div class="d-flex align-items-center">
                        <div class="form-check form-switch form-switch-md mb-0">
                            <input class="form-check-input" type="checkbox" id="regimeToggle" {{ $isNewRegime ? 'checked' : '' }} style="cursor: pointer; width: 2.5em; height: 1.3em;">
                            <label class="form-check-label fw-semibold text-dark ms-2 fs-13 pt-1" for="regimeToggle" style="cursor: pointer;">
                                Apply New Tax Regime
                            </label>
                        </div>
                        <span class="ms-3 badge {{ $isNewRegime ? 'bg-success-subtle text-success' : 'bg-info-subtle text-info' }} fs-11" id="regimeBadge">
                            Current: {{ $isNewRegime ? 'New Regime' : 'Old Regime' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Section 2: Deductions & Investments -->
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header border-0 bg-white pt-3 pb-1 px-3">
                    <h5 class="card-title mb-1 fs-15 fw-bold text-dark">Deductions & Investments</h5>
                    <p class="text-muted fs-12 mb-0" style="line-height: 1.4;">
                        Below is the list deductions and investment options available for selected financial year. You can input values in declarations and click 'Save' button next to each item. If the employee has submitted declarations from mobile or web app, you can see the same along-with any attachments.
                    </p>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3" style="width: 58%;">Deduction Name</th>
                                    <th scope="col" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3" style="width: 18%;">Max Limit</th>
                                    <th scope="col" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-end" style="width: 24%;">Declaration</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($deductionItems as $item)
                                    @php
                                        $val = isset($declarations[$item->id]) ? (float)$declarations[$item->id] : 0;
                                        $hasValue = ($val > 0);
                                    @endphp
                                    <tr id="row_item_{{ $item->id }}">
                                        <td class="px-3 py-2">
                                            <span class="fw-medium text-dark fs-13">{{ $item->name }}</span>
                                        </td>
                                        <td class="px-3 py-2">
                                            <span class="text-muted fs-13">
                                                {{ $item->max_limit ? number_format($item->max_limit, 0, '.', '') : 'No Limit' }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-2 text-end">
                                            <div class="d-inline-flex align-items-center justify-content-end" style="gap: 6px;">
                                                <input type="number" step="any" min="0" 
                                                       class="form-control form-control-sm text-end inline-decl-amount" 
                                                       id="decl_{{ $item->id }}" 
                                                       data-item-id="{{ $item->id }}" 
                                                       value="{{ $val > 0 ? $val : 0 }}" 
                                                       style="width: 130px; font-weight: 500;">
                                                
                                                <!-- Save Button -->
                                                <button type="button" 
                                                        class="btn btn-sm btn-success px-2 py-1 inline-save-btn shadow-sm" 
                                                        data-item-id="{{ $item->id }}" 
                                                        title="Save declaration">
                                                    <i class="ri-save-3-line fs-14"></i>
                                                </button>

                                                <!-- Delete Button -->
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-danger px-2 py-1 inline-delete-btn shadow-sm" 
                                                        data-item-id="{{ $item->id }}" 
                                                        title="Delete declaration"
                                                        style="{{ $hasValue ? 'display: inline-flex;' : 'display: none;' }}">
                                                    <i class="ri-delete-bin-line fs-14"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Section 3: Other Declarations -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header border-0 bg-white pt-3 pb-1 px-3">
                    <h5 class="card-title mb-1 fs-15 fw-bold text-dark">Other Declarations</h5>
                    <p class="text-muted fs-12 mb-0" style="line-height: 1.4;">
                        Here are some other declarations that can be made related to employee's tax calculations.
                    </p>
                </div>
                <div class="card-body p-3">
                    @php
                        // Split other items into Left Column (first 4) and Right Column (remaining)
                        $leftItems = $otherItems->slice(0, 4);
                        $rightItems = $otherItems->slice(4);

                        $tooltips = [
                            'Income from Previous Employer' => 'Taxable income earned from previous employment in the current financial year',
                            'TDS by Previous Employer' => 'Tax deducted at source by previous employer',
                            'Income from Current Employer' => 'Gross/taxable salary received from current employment',
                            'TDS by Current Employer' => 'Tax deducted at source by current employer',
                            'Income - House Property' => 'Income or interest loss from self-occupied / let-out house property',
                            'Income - Other Sources' => 'Income from other sources including interest and savings',
                            'Relief u/s 89' => 'Relief under section 89 for arrears or advance salary received',
                            'Actual Rent Paid' => 'Total rent actually paid during the financial year for HRA claim'
                        ];
                    @endphp

                    <div class="row g-4">
                        <!-- Left Column -->
                        <div class="col-lg-6">
                            @foreach($leftItems as $otherItem)
                                @php
                                    $val = isset($declarations[$otherItem->id]) ? (float)$declarations[$otherItem->id] : 0;
                                    $hasVal = ($val > 0);
                                    $tip = $tooltips[$otherItem->name] ?? null;
                                @endphp
                                <div class="d-flex align-items-center justify-content-between mb-3 py-1 border-bottom border-light">
                                    <label class="form-label mb-0 fs-13 fw-medium text-dark d-flex align-items-center" for="decl_{{ $otherItem->id }}">
                                        {{ $otherItem->name }}
                                        @if($tip)
                                            <i class="ri-information-fill text-primary ms-1 fs-15" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $tip }}" style="cursor: pointer;"></i>
                                        @endif
                                    </label>
                                    <div class="d-flex align-items-center" style="gap: 6px;">
                                        <input type="number" step="any" min="0" 
                                               class="form-control form-control-sm text-end inline-decl-amount" 
                                               id="decl_{{ $otherItem->id }}" 
                                               data-item-id="{{ $otherItem->id }}" 
                                               value="{{ $val > 0 ? $val : 0 }}" 
                                               style="width: 140px; font-weight: 500;">
                                        
                                        <!-- Save Button -->
                                        <button type="button" 
                                                class="btn btn-sm btn-success px-2 py-1 inline-save-btn shadow-sm" 
                                                data-item-id="{{ $otherItem->id }}" 
                                                title="Save declaration">
                                            <i class="ri-save-3-line fs-14"></i>
                                        </button>

                                        <!-- Delete Button -->
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-danger px-2 py-1 inline-delete-btn shadow-sm" 
                                                data-item-id="{{ $otherItem->id }}" 
                                                title="Delete declaration"
                                                style="{{ $hasVal ? 'display: inline-flex;' : 'display: none;' }}">
                                            <i class="ri-delete-bin-line fs-14"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Right Column -->
                        <div class="col-lg-6">
                            @foreach($rightItems as $otherItem)
                                @php
                                    $val = isset($declarations[$otherItem->id]) ? (float)$declarations[$otherItem->id] : 0;
                                    $hasVal = ($val > 0);
                                    $tip = $tooltips[$otherItem->name] ?? null;
                                @endphp
                                <div class="d-flex align-items-center justify-content-between mb-3 py-1 border-bottom border-light">
                                    <label class="form-label mb-0 fs-13 fw-medium text-dark d-flex align-items-center" for="decl_{{ $otherItem->id }}">
                                        {{ $otherItem->name }}
                                        @if($tip)
                                            <i class="ri-information-fill text-primary ms-1 fs-15" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $tip }}" style="cursor: pointer;"></i>
                                        @endif
                                    </label>
                                    <div class="d-flex align-items-center" style="gap: 6px;">
                                        <input type="number" step="any" min="0" 
                                               class="form-control form-control-sm text-end inline-decl-amount" 
                                               id="decl_{{ $otherItem->id }}" 
                                               data-item-id="{{ $otherItem->id }}" 
                                               value="{{ $val > 0 ? $val : 0 }}" 
                                               style="width: 140px; font-weight: 500;">
                                        
                                        <!-- Save Button -->
                                        <button type="button" 
                                                class="btn btn-sm btn-success px-2 py-1 inline-save-btn shadow-sm" 
                                                data-item-id="{{ $otherItem->id }}" 
                                                title="Save declaration">
                                            <i class="ri-save-3-line fs-14"></i>
                                        </button>

                                        <!-- Delete Button -->
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-danger px-2 py-1 inline-delete-btn shadow-sm" 
                                                data-item-id="{{ $otherItem->id }}" 
                                                title="Delete declaration"
                                                style="{{ $hasVal ? 'display: inline-flex;' : 'display: none;' }}">
                                            <i class="ri-delete-bin-line fs-14"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

        @endif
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

@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        var selectedEmployeeId = "{{ $selectedEmployee ? $selectedEmployee->id : '' }}";
        var financialYear = "{{ $financialYear }}";
        var pendingDeleteItem = null;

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

        // Save Single Item Declaration
        $(document).on('click', '.inline-save-btn', function(e) {
            e.preventDefault();
            if (!selectedEmployeeId) {
                showToast('Please select an employee first.', 'warning');
                return;
            }

            var btn = $(this);
            var container = btn.parent();
            var itemId = btn.data('item-id');
            var amount = $('#decl_' + itemId).val();
            var originalBtnHtml = btn.html();

            if (amount === '' || isNaN(amount)) {
                showToast('Please enter a valid amount.', 'warning');
                return;
            }

            btn.html('<i class="ri-loader-4-line ri-spin fs-14"></i>').prop('disabled', true);

            $.ajax({
                url: '{{ route('capture.itdeclarations.save_item') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    employee_id: selectedEmployeeId,
                    financial_year: financialYear,
                    it_declaration_item_id: itemId,
                    declared_amount: amount
                },
                success: function(response) {
                    btn.html('<i class="ri-check-line fs-14"></i>').prop('disabled', false);
                    setTimeout(function() {
                        btn.html(originalBtnHtml);
                    }, 1200);

                    // If amount > 0, show the Delete button
                    var delBtn = container.find('.inline-delete-btn');
                    if (parseFloat(amount) > 0) {
                        delBtn.css('display', 'inline-flex').hide().fadeIn(300);
                    } else {
                        delBtn.fadeOut(300, function() {
                            $(this).css('display', 'none');
                        });
                    }

                    showToast('Declaration saved successfully.', 'success');
                },
                error: function(xhr) {
                    btn.html(originalBtnHtml).prop('disabled', false);
                    var errMsg = 'Error saving declaration';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errMsg = xhr.responseJSON.message;
                    }
                    showToast(errMsg, 'error');
                }
            });
        });

        // Trigger Save on pressing Enter inside any amount input
        $(document).on('keypress', '.inline-decl-amount', function(e) {
            if (e.which == 13) {
                e.preventDefault();
                var itemId = $(this).data('item-id');
                var btn = $(this).closest('div').find('.inline-save-btn');
                btn.click();
            }
        });

        // Open Confirm Action Modal on Delete button click
        $(document).on('click', '.inline-delete-btn', function(e) {
            e.preventDefault();
            pendingDeleteItem = {
                itemId: $(this).data('item-id'),
                container: $(this).parent()
            };
            $('#confirmDeleteModal').modal('show');
        });

        // Confirm Delete Button Click inside Modal
        $('#btnConfirmDelete').on('click', function(e) {
            e.preventDefault();
            if (!pendingDeleteItem || !selectedEmployeeId) return;

            var btn = $(this);
            var originalBtnHtml = btn.html();
            btn.html('<i class="ri-loader-4-line ri-spin me-1"></i> Deleting...').prop('disabled', true);

            var itemId = pendingDeleteItem.itemId;
            var container = pendingDeleteItem.container;

            $.ajax({
                url: '{{ route('capture.itdeclarations.delete_item') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    employee_id: selectedEmployeeId,
                    financial_year: financialYear,
                    it_declaration_item_id: itemId
                },
                success: function(response) {
                    btn.html(originalBtnHtml).prop('disabled', false);
                    $('#confirmDeleteModal').modal('hide');

                    // Reset input value to 0
                    $('#decl_' + itemId).val(0);

                    // Hide Delete button
                    container.find('.inline-delete-btn').fadeOut(300, function() {
                        $(this).css('display', 'none');
                    });

                    showToast('Declaration deleted successfully.', 'info');
                    pendingDeleteItem = null;
                },
                error: function(xhr) {
                    btn.html(originalBtnHtml).prop('disabled', false);
                    var errMsg = 'Error deleting declaration';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errMsg = xhr.responseJSON.message;
                    }
                    showToast(errMsg, 'error');
                }
            });
        });

        // Tax Regime Toggle Switch
        $('#regimeToggle').on('change', function() {
            if (!selectedEmployeeId) {
                showToast('Please select an employee first.', 'warning');
                return;
            }

            var isChecked = $(this).is(':checked');
            var badge = $('#regimeBadge');

            $.ajax({
                url: '{{ route('capture.itdeclarations.update_regime') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    employee_id: selectedEmployeeId,
                    is_new_regime: isChecked ? 1 : 0
                },
                success: function(response) {
                    if (isChecked) {
                        badge.removeClass('bg-info-subtle text-info').addClass('bg-success-subtle text-success').text('Current: New Regime');
                    } else {
                        badge.removeClass('bg-success-subtle text-success').addClass('bg-info-subtle text-info').text('Current: Old Regime');
                    }
                    showToast(response.message || 'Tax regime updated successfully.', 'success');
                },
                error: function(xhr) {
                    var errMsg = 'Error updating tax regime';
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
