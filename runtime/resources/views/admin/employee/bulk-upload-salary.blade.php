@extends('layouts.master')
@section('title') Bulk Upload Salary @endsection

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Employee @endslot
    @slot('title') Bulk Upload Salary @endslot
@endcomponent

<div class="row mb-3">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('bulk-upload-salary') }}" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Location</label>
                        <select name="location_id" class="form-select select2">
                            <option value="">All Locations</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Department</label>
                        <select name="department_id" class="form-select select2">
                            <option value="">All Departments</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Employee</label>
                        <select name="employee_id" class="form-select select2">
                            <option value="">All Employees</option>
                            @foreach($allEmployees as $emp)
                                <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->first_name }} {{ $emp->last_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header border-0">
        <h5 class="card-title mb-0">Salary Details</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle table-nowrap mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" style="width: 50px;">SN</th>
                        <th scope="col">EMPLOYEE</th>
                        <th scope="col">TOTAL SALARY (CTC)</th>
                        <th scope="col">BASIC (50%)</th>
                        <th scope="col">HRA (20%)</th>
                        <th scope="col">CTC / ALW (30%)</th>
                        <th scope="col" style="width: 100px;">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $index => $emp)
                    @php
                        $latestRevision = $emp->salaryRevisions->first();
                        $currentCtc = $latestRevision ? $latestRevision->ctc : '';
                        $currentBasic = $latestRevision ? $latestRevision->basic_salary : '';
                        $currentHra = $latestRevision ? $latestRevision->hra : '';
                        $currentAllowances = $latestRevision ? $latestRevision->allowances : '';
                    @endphp
                    <tr>
                        <td>{{ $employees->firstItem() + $index }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    @if($emp->profile_image)
                                        <img src="{{ asset('storage/' . $emp->profile_image) }}" alt="" class="avatar-xs rounded-circle" />
                                    @else
                                        <div class="avatar-xs rounded-circle bg-primary bg-soft text-primary d-flex align-items-center justify-content-center">
                                            {{ substr($emp->first_name, 0, 1) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-grow-1 ms-2">
                                    <h6 class="mb-0 fs-13">{{ $emp->first_name }} {{ $emp->last_name }}</h6>
                                    <p class="text-muted mb-0 fs-12">{{ $emp->employee_code }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <input type="number" step="0.01" class="form-control form-control-sm ctc-input" id="ctc_{{ $emp->id }}" value="{{ $currentCtc }}" data-id="{{ $emp->id }}" placeholder="Enter Total Salary">
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm bg-light" id="basic_{{ $emp->id }}" value="{{ $currentBasic }}" readonly>
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm bg-light" id="hra_{{ $emp->id }}" value="{{ $currentHra }}" readonly>
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm bg-light" id="allowances_{{ $emp->id }}" value="{{ $currentAllowances }}" readonly>
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-primary btn-icon btn-save" data-id="{{ $emp->id }}" title="Save">
                                <i class="ri-save-3-line fs-14"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No employees found matching the criteria.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mt-3">
    <div class="text-muted fs-12">
        <i class="ri-information-line me-1"></i> Enter Total Salary to auto-calculate Basic (50%), HRA (20%), and other components (30%). Click save to update.
    </div>
    <div>
        {{ $employees->appends(request()->query())->links('pagination::bootstrap-4') }}
    </div>
</div>

@endsection

@section('script')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const getCsrfToken = () => {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '{{ csrf_token() }}';
    };

    // Auto calculate on input
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('ctc-input')) {
            const empId = e.target.getAttribute('data-id');
            const ctcValue = parseFloat(e.target.value) || 0;
            
            const basic = (ctcValue * 0.50).toFixed(2);
            const hra = (ctcValue * 0.20).toFixed(2);
            const allowances = (ctcValue * 0.30).toFixed(2);
            
            document.getElementById('basic_' + empId).value = basic;
            document.getElementById('hra_' + empId).value = hra;
            document.getElementById('allowances_' + empId).value = allowances;
        }
    });

    // Save Data
    document.addEventListener('click', function(e) {
        const btnSave = e.target.closest('.btn-save');
        if (btnSave) {
            e.preventDefault();
            const empId = btnSave.getAttribute('data-id');
            const ctcInput = document.getElementById('ctc_' + empId);
            const ctcValue = ctcInput ? ctcInput.value : '';
            
            btnSave.style.opacity = '0.5';
            btnSave.disabled = true;

            fetch('{{ route("bulk-upload-salary.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    employee_id: empId,
                    ctc: ctcValue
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
                btnSave.style.opacity = '1';
                btnSave.disabled = false;

                if (status >= 400 || (body && body.success === false)) {
                    throw new Error(body.message || 'Error saving data. Please try again.');
                }
                
                // Highlight input to show success
                if (ctcInput) {
                    ctcInput.style.border = '1px solid #12b76a';
                    setTimeout(() => {
                        ctcInput.style.border = '';
                    }, 2000);
                }
                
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
                btnSave.style.opacity = '1';
                btnSave.disabled = false;
                
                if (ctcInput) {
                    ctcInput.style.border = '1px solid #d25359';
                }
                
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
    });

    if (typeof window !== 'undefined' && window.jQuery && window.jQuery.fn.select2) {
        window.jQuery('.select2').select2({
            allowClear: true
        });
    }
});
</script>
@endsection
