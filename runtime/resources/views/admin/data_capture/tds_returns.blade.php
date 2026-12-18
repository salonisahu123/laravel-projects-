@extends('layouts.master')

@section('title') TDS Returns @endsection

@section('content')
<!-- Page Title & Header -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <div>
                <ol class="breadcrumb m-0 mb-1">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Data Capture</a></li>
                    <li class="breadcrumb-item active">TDS Returns</li>
                </ol>
                <h4 class="mb-0 fw-semibold text-dark">TDS Returns</h4>
                <p class="text-muted mb-0 fs-13">Capture quarterly TDS return details. This information is used to generate FORM-16 at year end.</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <!-- Top Toolbar / Financial Year Selector -->
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('capture.tdsreturns') }}" id="tdsReturnFilterForm">
                    <div>
                        <label class="form-label text-muted fs-12 fw-medium mb-1">Financial Year</label>
                        <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
                            <div class="input-group input-group-sm" style="width: 220px;">
                                <span class="input-group-text bg-light text-primary">
                                    <i class="ri-calendar-line fs-16"></i>
                                </span>
                                <select name="financial_year" id="financial_year" class="form-select form-select-sm fw-bold">
                                    @php
                                        $fyOptions = ['2024-25', '2025-26', '2026-27', '2027-28'];
                                    @endphp
                                    @foreach($fyOptions as $fy)
                                        <option value="{{ $fy }}" {{ $financialYear == $fy ? 'selected' : '' }}>{{ $fy }}</option>
                                    @endforeach
                                </select>
                                <button type="button" class="btn btn-sm btn-light border" onclick="document.getElementById('tdsReturnFilterForm').submit()" title="Refresh">
                                    <i class="ri-refresh-line"></i>
                                </button>
                            </div>

                            <button type="submit" class="btn btn-secondary btn-sm px-3 shadow-sm d-flex align-items-center">
                                <i class="ri-check-line me-1 fs-15"></i> Load
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Data Table -->
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" style="width: 25%;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3">QUARTER</th>
                                <th scope="col" style="width: 75%;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3">RECEIPT NUMBER</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($returns as $return)
                                @php
                                    $hasReceipt = !empty($return->receipt_number);
                                @endphp
                                <tr id="row_return_{{ $return->id }}">
                                    <td class="px-3 py-3">
                                        <span class="fw-bold text-dark fs-14">{{ $return->quarter }}</span>
                                    </td>
                                    <td class="px-3 py-3">
                                        <div class="d-flex align-items-center" style="gap: 8px; max-width: 480px;">
                                            <input type="text" class="form-control form-control-sm inline-input" 
                                                   id="receipt_{{ $return->id }}" 
                                                   data-id="{{ $return->id }}"
                                                   placeholder="Enter Token / Provisional Receipt Number" 
                                                   value="{{ $return->receipt_number }}" 
                                                   maxlength="100"
                                                   style="font-weight: 500;">
                                            
                                            <!-- Save Button -->
                                            <button type="button" 
                                                    class="btn btn-sm btn-success px-2 py-1 inline-save-btn shadow-sm" 
                                                    data-id="{{ $return->id }}" 
                                                    title="Save receipt number">
                                                <i class="ri-save-3-line fs-14"></i>
                                            </button>

                                            <!-- Delete Button -->
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-danger px-2 py-1 inline-delete-btn shadow-sm" 
                                                    data-id="{{ $return->id }}" 
                                                    title="Delete receipt number"
                                                    style="{{ $hasReceipt ? 'display: inline-flex;' : 'display: none;' }}">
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
                        Are you sure you want to remove this return receipt entry?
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
        var pendingDeleteId = null;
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

        // AJAX Save TDS Return Receipt
        $(document).on('click', '.inline-save-btn', function(e) {
            e.preventDefault();
            
            var btn = $(this);
            var id = btn.data('id');
            var row = btn.closest('tr');
            var receipt = $('#receipt_' + id).val();
            
            var originalBtnHtml = btn.html();
            btn.html('<i class="ri-loader-4-line ri-spin fs-14"></i>').prop('disabled', true);

            $.ajax({
                url: '{{ route('capture.tdsreturns.store') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id,
                    receipt_number: receipt
                },
                success: function(response) {
                    btn.html('<i class="ri-check-line fs-14"></i>').prop('disabled', false);
                    setTimeout(function() {
                        btn.html(originalBtnHtml);
                    }, 1200);

                    // Show Delete button if receipt has value
                    var delBtn = row.find('.inline-delete-btn');
                    if (receipt && receipt.trim() !== '') {
                        delBtn.css('display', 'inline-flex').hide().fadeIn(300);
                    } else {
                        delBtn.fadeOut(300, function() {
                            $(this).css('display', 'none');
                        });
                    }
                    
                    showToast('TDS return receipt saved successfully.', 'success');
                },
                error: function(xhr) {
                    btn.html(originalBtnHtml).prop('disabled', false);
                    var errMsg = 'Error saving receipt data';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errMsg = xhr.responseJSON.message;
                    }
                    showToast(errMsg, 'error');
                }
            });
        });

        // Trigger Save on pressing Enter inside input
        $(document).on('keypress', '.inline-input', function(e) {
            if (e.which == 13) {
                e.preventDefault();
                var btn = $(this).closest('tr').find('.inline-save-btn');
                btn.click();
            }
        });

        // Open Confirm Action Modal on Delete button click
        $(document).on('click', '.inline-delete-btn', function(e) {
            e.preventDefault();
            pendingDeleteId = $(this).data('id');
            pendingDeleteRow = $(this).closest('tr');
            $('#confirmDeleteModal').modal('show');
        });

        // Confirm Delete Button Click inside Modal
        $('#btnConfirmDelete').on('click', function(e) {
            e.preventDefault();
            if (!pendingDeleteId) return;

            var btn = $(this);
            var originalBtnHtml = btn.html();
            btn.html('<i class="ri-loader-4-line ri-spin me-1"></i> Deleting...').prop('disabled', true);

            var id = pendingDeleteId;
            var row = pendingDeleteRow;

            $.ajax({
                url: '{{ route('capture.tdsreturns.destroy') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id
                },
                success: function(response) {
                    btn.html(originalBtnHtml).prop('disabled', false);
                    $('#confirmDeleteModal').modal('hide');

                    // Reset input value to empty
                    $('#receipt_' + id).val('');

                    // Hide Delete button
                    if (row) {
                        row.find('.inline-delete-btn').fadeOut(300, function() {
                            $(this).css('display', 'none');
                        });
                    }

                    showToast('TDS return receipt removed successfully.', 'info');
                    pendingDeleteId = null;
                    pendingDeleteRow = null;
                },
                error: function(xhr) {
                    btn.html(originalBtnHtml).prop('disabled', false);
                    var errMsg = 'Error deleting receipt data';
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
