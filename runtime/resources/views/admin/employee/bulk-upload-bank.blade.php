@extends('layouts.master')

@section('title')
    Bank Details
@endsection

@section('content')

<!-- Simple Title Header -->
<div class="d-flex flex-column mb-4">
    <div class="text-muted fs-12 mb-2">
        <a href="#" class="text-muted text-decoration-none">Bulk Updates</a> <span class="mx-1">/</span> Bank Details
    </div>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-1 text-dark" style="font-size: 16px;">Bank Details</h5>
            <p class="text-muted fs-13 mb-0">Update multiple employee bank details.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-danger btn-sm" style="background-color: #d25359; border-color: #d25359;"><i class="ri-play-circle-line me-1"></i> Video Help</button>
            <button class="btn btn-success btn-sm" style="background-color: #12b76a; border-color: #12b76a;"><i class="ri-file-text-line me-1"></i> Read Help</button>
        </div>
    </div>
</div>

<!-- Filters -->
<form method="GET" action="{{ route('bulk-upload-bank') }}" class="mb-4">
    <div class="row gx-2 gy-2">
        <div class="col-md-2">
            <label class="form-label fs-12 text-muted mb-1">Business Unit</label>
            <select class="form-select form-select-sm" disabled>
                <option>All Business Units</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label fs-12 text-muted mb-1">Locations</label>
            <select class="form-select form-select-sm" name="location_id" onchange="this.form.submit()">
                <option value="">All Locations</option>
                @foreach($locations as $loc)
                    <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label fs-12 text-muted mb-1">Departments</label>
            <select class="form-select form-select-sm" name="department_id" onchange="this.form.submit()">
                <option value="">All Departments</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-md-4 d-flex gap-2">
            <div style="flex-grow: 1;">
                <select name="employee_id" class="form-select form-select-sm select2" data-placeholder="Search Employee">
                    <option value=""></option>
                    @foreach($allEmployees as $emp)
                        <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>
                            {{ $emp->first_name }} {{ $emp->last_name }} ({{ $emp->employee_code }})
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-secondary btn-sm px-3" style="background-color: #7987a1; border-color: #7987a1;"><i class="ri-search-line me-1"></i> View</button>
        </div>
    </div>
</form>

<!-- Table Card -->
<div class="card shadow-none border rounded-3 mb-2">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-borderless table-nowrap table-hover mb-0 align-middle fs-13">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 50px;" class="text-muted fw-semibold">SN</th>
                        <th class="text-muted fw-semibold" style="width: 250px;">EMPLOYEE</th>
                        <th class="text-muted fw-semibold" style="width: 250px;">BANK NAME</th>
                        <th class="text-muted fw-semibold" style="width: 200px;">IFSC CODE</th>
                        <th class="text-muted fw-semibold" style="width: 250px;">ACCOUNT NO.</th>
                        <th class="text-muted fw-semibold text-center" style="width: 100px;">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $index => $emp)
                    <tr id="row-{{ $emp->id }}">
                        <td>{{ $employees->firstItem() + $index }}</td>
                        <td>
                            <div class="fw-bold text-dark text-uppercase">{{ $emp->first_name }} {{ $emp->last_name }}</div>
                            <div class="text-muted fs-12">{{ $emp->employee_code }}</div>
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm" 
                                id="bank_name_{{ $emp->id }}" 
                                value="{{ $emp->identity->bank_name ?? '' }}" 
                                placeholder="BANK NAME"
                                style="border-radius: 4px;">
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm" 
                                id="ifsc_{{ $emp->id }}" 
                                value="{{ $emp->identity->ifsc ?? '' }}" 
                                placeholder="IFSC CODE"
                                style="border-radius: 4px;">
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm" 
                                id="account_number_{{ $emp->id }}" 
                                value="{{ $emp->identity->account_number ?? '' }}" 
                                placeholder="ACCOUNT NO."
                                style="border-radius: 4px;">
                        </td>
                        <td class="text-center">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <button class="btn btn-sm btn-primary btn-save p-1 d-inline-flex align-items-center justify-content-center" data-id="{{ $emp->id }}" style="width: 24px; height: 24px; border-radius: 4px; padding: 0;" title="Save Details">
                                    <i class="ri-save-3-line fs-14"></i>
                                </button>
                                @if(isset($emp->identity) && $emp->identity->is_bank_verified)
                                    <div class="badge bg-success rounded-circle p-1 d-inline-flex align-items-center justify-content-center cursor-pointer btn-verify" data-id="{{ $emp->id }}" data-verified="1" style="width: 24px; height: 24px; cursor: pointer;" title="Verified (Click to unverify)">
                                        <i class="ri-shield-check-fill fs-14"></i>
                                    </div>
                                @else
                                    <div class="badge bg-secondary rounded-circle p-1 d-inline-flex align-items-center justify-content-center cursor-pointer btn-verify" data-id="{{ $emp->id }}" data-verified="0" style="width: 24px; height: 24px; cursor: pointer;" title="Not Verified (Click to mark verified)">
                                        <i class="ri-shield-fill fs-14"></i>
                                    </div>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No employees found matching the criteria.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination and Note -->
<div class="d-flex justify-content-between align-items-center mt-3">
    <div class="text-danger fs-12">
        <i class="ri-information-line me-1"></i> Click the save icon to update details. Click the shield icon to toggle verification status.
    </div>
    <div>
        {{ $employees->appends(request()->query())->links('pagination::bootstrap-4') }}
    </div>
</div>

@endsection

@section('script')
<!-- Include Select2 CSS and JS if not already in master -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Extract CSRF token
    const getCsrfToken = () => {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '{{ csrf_token() }}';
    };

    function saveData(empId, isVerified, element) {
        const bankNameInput = document.getElementById('bank_name_' + empId);
        const ifscInput = document.getElementById('ifsc_' + empId);
        const accountNoInput = document.getElementById('account_number_' + empId);

        const bankName = bankNameInput ? bankNameInput.value : '';
        const ifsc = ifscInput ? ifscInput.value : '';
        const accountNo = accountNoInput ? accountNoInput.value : '';
        
        element.style.opacity = '0.5';
        element.disabled = true;

        fetch('{{ route("bulk-upload-bank.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken(),
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                employee_id: empId,
                bank_name: bankName,
                ifsc: ifsc,
                account_number: accountNo,
                is_verified: isVerified ? true : false
            })
        })
        .then(response => {
            const contentType = response.headers.get("content-type");
            if (contentType && contentType.indexOf("application/json") !== -1) {
                return response.json().then(data => ({ status: response.status, body: data }));
            } else {
                throw new Error('Server returned an invalid response. Your session might have expired.');
            }
        })
        .then(({ status, body }) => {
            element.style.opacity = '1';
            element.disabled = false;

            if (status >= 400 || (body && body.success === false)) {
                throw new Error(body.message || 'Error saving data. Please try again.');
            }
            
            // Update UI
            const verifyBtns = document.querySelectorAll('.btn-verify[data-id="' + empId + '"]');
            verifyBtns.forEach(badge => {
                if (body.is_verified) {
                    badge.classList.remove('bg-secondary');
                    badge.classList.add('bg-success');
                    badge.innerHTML = '<i class="ri-shield-check-fill fs-14"></i>';
                    badge.setAttribute('data-verified', '1');
                } else {
                    badge.classList.remove('bg-success');
                    badge.classList.add('bg-secondary');
                    badge.innerHTML = '<i class="ri-shield-fill fs-14"></i>';
                    badge.setAttribute('data-verified', '0');
                }
            });

            // Highlight inputs to show success
            [bankNameInput, ifscInput, accountNoInput].forEach(inp => {
                if (inp) inp.style.border = '1px solid #12b76a';
            });
            setTimeout(() => {
                [bankNameInput, ifscInput, accountNoInput].forEach(inp => {
                    if (inp) inp.style.border = '';
                });
            }, 2000);
            
            if (typeof window.Swal !== 'undefined') {
                window.Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Saved successfully',
                    showConfirmButton: false,
                    timer: 2000
                });
            } else {
                alert('Saved successfully!');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            element.style.opacity = '1';
            element.disabled = false;
            
            [bankNameInput, ifscInput, accountNoInput].forEach(inp => {
                if (inp) inp.style.border = '1px solid #d25359';
            });
            
            if (typeof window.Swal !== 'undefined') {
                window.Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: error.message || 'Failed to save',
                    showConfirmButton: false,
                    timer: 3000
                });
            } else {
                alert('Failed to save: ' + (error.message || 'Unknown error'));
            }
        });
    }

    // Event Delegation for Save and Verify buttons
    document.addEventListener('click', function(e) {
        const btnSave = e.target.closest('.btn-save');
        const btnVerify = e.target.closest('.btn-verify');

        if (btnSave) {
            e.preventDefault();
            const empId = btnSave.getAttribute('data-id');
            const verifyBtn = document.querySelector('.btn-verify[data-id="' + empId + '"]');
            const currentVerified = verifyBtn ? (verifyBtn.getAttribute('data-verified') === '1') : false;
            
            saveData(empId, currentVerified, btnSave);
        } else if (btnVerify) {
            e.preventDefault();
            const empId = btnVerify.getAttribute('data-id');
            const currentVerified = btnVerify.getAttribute('data-verified') === '1';
            
            saveData(empId, !currentVerified, btnVerify);
        }
    });

    // Initialize Select2 if jQuery and Select2 exist
    if (typeof window !== 'undefined' && window.jQuery && window.jQuery.fn.select2) {
        window.jQuery('.select2').select2({
            allowClear: true
        });
    }
});
</script>
@endsection
