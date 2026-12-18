@extends('layouts.master')
@section('title') Bulk Updates > Salary Deductions @endsection

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb & Header -->
    <div class="row mb-2">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fs-12 mb-1">
                        <span>Bulk Updates</span> / <span class="text-dark">Salary Deductions</span>
                    </div>
                    <h4 class="mb-1 text-dark fw-bold">Salary Deductions</h4>
                    <p class="text-muted fs-13 mb-0">Update fixed salary deductions for multiple employees on screen or using excel template.</p>
                </div>

                <div class="page-title-right d-flex align-items-center gap-2 mt-2 mt-sm-0">
                    <!-- Options Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-danger dropdown-toggle d-flex align-items-center" type="button" id="optionsDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="background-color: #c33838; border-color: #c33838;">
                            <span class="me-1">Options</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="optionsDropdown">
                            <li>
                                <a class="dropdown-item d-flex align-items-center py-2" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#downloadModal">
                                    <i class="ri-download-2-line me-2 text-danger fs-16"></i> Download
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center py-2" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#uploadModal">
                                    <i class="ri-upload-2-line me-2 text-danger fs-16"></i> Upload
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Read Help Button -->
                    <button type="button" class="btn btn-success d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#helpModal" style="background-color: #198754; border-color: #198754;">
                        <i class="ri-book-read-line me-1"></i> Read Help
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="ri-check-double-line me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="ri-error-warning-line me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="ri-alert-line me-1"></i> {{ session('warning') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('import_errors'))
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <strong>Import Warnings:</strong>
        <ul class="mb-0 mt-1 ps-3">
            @foreach(session('import_errors') as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Filters Card -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('bulk.deductions') }}" id="filterForm">
                <!-- Top Filters Row -->
                <div class="row g-2 mb-2">
                    <div class="col-md-3">
                        <label class="form-label text-muted fs-12 mb-1">Business Unit</label>
                        <select name="business_unit_id" class="form-select form-select-sm select2-filter">
                            <option value="">All Business Units</option>
                            @foreach($businessUnits as $bu)
                                <option value="{{ $bu->id }}" {{ request('business_unit_id') == $bu->id ? 'selected' : '' }}>{{ $bu->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted fs-12 mb-1">Location</label>
                        <select name="location_id" class="form-select form-select-sm select2-filter">
                            <option value="">All Locations</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted fs-12 mb-1">Cost Center</label>
                        <select name="cost_center_id" class="form-select form-select-sm select2-filter">
                            <option value="">All Cost Centers</option>
                            @foreach($costCenters as $cc)
                                <option value="{{ $cc->id }}" {{ request('cost_center_id') == $cc->id ? 'selected' : '' }}>{{ $cc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted fs-12 mb-1">Department</label>
                        <select name="department_id" class="form-select form-select-sm select2-filter">
                            <option value="">All Departments</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Bottom Filter & View Button Row -->
                <div class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <select name="employee_id" class="form-select form-select-sm select2-filter">
                            <option value="">All Employees</option>
                            @foreach($allEmployees as $emp)
                                <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>
                                    {{ $emp->first_name }} {{ $emp->last_name }} ({{ $emp->employee_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-sm text-white px-3 d-flex align-items-center" style="background-color: #556270; border-color: #556270;">
                            <i class="ri-search-line me-1"></i> View
                        </button>
                    </div>
                    @if(request()->anyFilled(['business_unit_id', 'location_id', 'cost_center_id', 'department_id', 'employee_id', 'search']))
                    <div class="col-auto">
                        <a href="{{ route('bulk.deductions') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    </div>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Employees Deduction Table Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="deductionsTable">
                    <thead class="table-light">
                        <tr class="text-muted fs-12 text-uppercase">
                            <th scope="col" style="width: 50px;" class="ps-3">SN</th>
                            <th scope="col" style="min-width: 200px;">EMPLOYEE</th>
                            <th scope="col" style="min-width: 180px;">POSITION</th>
                            @forelse($fixedDeductions as $ded)
                                <th scope="col" style="min-width: 140px;">{{ strtoupper($ded->name) }}</th>
                            @empty
                                <th scope="col" style="min-width: 140px;">DEDUCTION</th>
                            @endforelse
                            <th scope="col" style="min-width: 130px;">LAST UPDATED</th>
                            <th scope="col" style="width: 70px;" class="text-center pe-3">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $index => $emp)
                        @php
                            $workProfile = $emp->currentWorkProfile;
                            $designation = $workProfile?->designation?->name ?? 'N/A';
                            $department = $workProfile?->department?->name ?? 'N/A';

                            // Find the most recent update among deductions or salary revisions
                            $latestDeductionUpdate = $emp->salaryDeductions->sortByDesc('updated_at')->first()?->updated_at;
                            $latestRevisionDate = $emp->salaryRevisions->first()?->effective_from;
                            $displayDate = $latestDeductionUpdate
                                ? \Carbon\Carbon::parse($latestDeductionUpdate)->format('M-Y')
                                : ($latestRevisionDate ? \Carbon\Carbon::parse($latestRevisionDate)->format('M-Y') : '-');
                        @endphp
                        <tr id="emp_row_{{ $emp->id }}">
                            <td class="ps-3 text-muted">{{ $employees->firstItem() + $index }}</td>
                            <td>
                                <div class="fw-bold text-dark fs-13">{{ strtoupper($emp->first_name . ' ' . $emp->last_name) }}</div>
                                <div class="text-muted fs-12">{{ $emp->employee_code }}</div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark fs-13">{{ strtoupper($designation) }}</div>
                                <div class="text-muted fs-12">{{ $department }}</div>
                            </td>
                            @forelse($fixedDeductions as $ded)
                                @php
                                    $empDeduction = $emp->salaryDeductions->firstWhere('salary_deduction_id', $ded->id);
                                    $amount = $empDeduction ? number_format($empDeduction->amount, 2, '.', '') : '0.00';
                                @endphp
                                <td>
                                    <input type="number" step="0.01" min="0" 
                                           class="form-control form-control-sm deduction-input" 
                                           data-emp-id="{{ $emp->id }}" 
                                           data-deduction-id="{{ $ded->id }}" 
                                           value="{{ $amount }}" 
                                           placeholder="0.00" 
                                           style="max-width: 130px;">
                                </td>
                            @empty
                                <td>
                                    <input type="number" step="0.01" min="0" 
                                           class="form-control form-control-sm deduction-input" 
                                           data-emp-id="{{ $emp->id }}" 
                                           data-deduction-id="0" 
                                           value="0.00" 
                                           placeholder="0.00" 
                                           style="max-width: 130px;">
                                </td>
                            @endforelse
                            <td>
                                <span class="badge bg-light text-dark border fs-12 px-2 py-1 last-updated-text" id="last_updated_{{ $emp->id }}">
                                    {{ $displayDate }}
                                </span>
                            </td>
                            <td class="text-center pe-3">
                                <button type="button" class="btn btn-sm btn-outline-primary btn-save-deduction rounded-circle" 
                                        data-emp-id="{{ $emp->id }}" 
                                        data-emp-name="{{ $emp->first_name }} {{ $emp->last_name }}" 
                                        title="Save Deduction">
                                    <i class="ri-save-3-line fs-14"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ 4 + max(count($fixedDeductions), 1) }}" class="text-center py-5 text-muted">
                                <i class="ri-file-search-line fs-36 d-block mb-2 text-secondary"></i>
                                <span>No employees found matching the selected filter criteria.</span>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($employees->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            <div class="d-flex justify-content-center">
                {{ $employees->links('pagination::bootstrap-4') }}
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Modal 1: Download Data Modal -->
<div class="modal fade" id="downloadModal" tabindex="-1" aria-labelledby="downloadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="downloadModalLabel">Download Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('bulk.deductions.download') }}" method="GET">
                <div class="modal-body pt-3">
                    <!-- Data As On -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-4 col-form-label text-muted fs-13">Data As On <span class="text-danger">*</span></label>
                        <div class="col-sm-8">
                            <div class="row g-2">
                                <div class="col-6">
                                    <select name="data_month" class="form-select form-select-sm" required>
                                        @foreach(['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'] as $m)
                                            <option value="{{ $m }}" {{ strtoupper(date('M')) == $m ? 'selected' : '' }}>{{ $m }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6">
                                    <select name="data_year" class="form-select form-select-sm" required>
                                        @for($y = (int)date('Y') - 2; $y <= (int)date('Y') + 3; $y++)
                                            <option value="{{ $y }}" {{ (int)date('Y') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Location -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-4 col-form-label text-muted fs-13">Location</label>
                        <div class="col-sm-8">
                            <select name="location_id" class="form-select form-select-sm">
                                <option value="">All Locations</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Cost Center -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-4 col-form-label text-muted fs-13">Cost Center</label>
                        <div class="col-sm-8">
                            <select name="cost_center_id" class="form-select form-select-sm">
                                <option value="">All Cost Centers</option>
                                @foreach($costCenters as $cc)
                                    <option value="{{ $cc->id }}">{{ $cc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Department -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-4 col-form-label text-muted fs-13">Department</label>
                        <div class="col-sm-8">
                            <select name="department_id" class="form-select form-select-sm">
                                <option value="">All Departments</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-link text-danger text-decoration-none" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn text-white px-3 d-flex align-items-center" style="background-color: #c33838; border-color: #c33838;">
                        <i class="ri-download-2-line me-1"></i> Download
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal 2: Upload Data Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="uploadModalLabel">Upload Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('bulk.deductions.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body pt-3">
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-4 col-form-label text-muted fs-13">Select File <span class="text-danger">*</span></label>
                        <div class="col-sm-8">
                            <input type="file" name="file" class="form-control form-control-sm" accept=".xlsx,.xls,.csv" required>
                            <small class="text-muted fs-11">Accepted formats: .xlsx, .xls, .csv (Max 10MB)</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-link text-danger text-decoration-none" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn text-white px-3 d-flex align-items-center" style="background-color: #c33838; border-color: #c33838;">
                        <i class="ri-upload-2-line me-1"></i> Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal 3: Read Help Modal -->
<div class="modal fade" id="helpModal" tabindex="-1" aria-labelledby="helpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-dark" id="helpModalLabel">
                    <i class="ri-information-line text-success me-1"></i> Salary Deductions (Bulk Updates) Guide
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 fs-14 text-dark">
                <h6 class="fw-bold text-primary mb-2">Introduction</h6>
                <p>The Salary Deductions (Bulk Updates) page enables HR administrators to manage fixed salary deduction components for multiple employees from a single interface. This feature is designed to simplify recurring deduction management by allowing bulk updates without accessing individual employee records.</p>
                <p class="text-muted"><em>All updates made on this page are applied in real time and reflected directly in the employee salary records.</em></p>

                <hr class="my-3">

                <h6 class="fw-bold text-primary mb-2">Purpose of This Feature</h6>
                <p>This page is used to manage fixed deductions, such as any amount consistently deducted from an employee’s salary every month. Once a fixed deduction component is created in the system, it becomes available on this page for bulk updates.</p>
                <ul class="mb-3 ps-3">
                    <li>View employees eligible for fixed salary deductions</li>
                    <li>Update deduction amounts for multiple employees at once</li>
                    <li>Upload deduction values using an Excel template</li>
                    <li>Ensure accuracy and consistency in monthly payroll deductions</li>
                </ul>

                <hr class="my-3">

                <h6 class="fw-bold text-primary mb-2">Filtering Employees</h6>
                <p>At the top of the page, employees can be filtered based on:</p>
                <ul class="mb-3 ps-3">
                    <li><strong>Business Unit</strong></li>
                    <li><strong>Location</strong></li>
                    <li><strong>Cost Center</strong></li>
                    <li><strong>Department</strong></li>
                </ul>
                <p>After applying the required filters, click <strong>View</strong> to display the list of employees for whom deductions can be updated.</p>

                <hr class="my-3">

                <h6 class="fw-bold text-primary mb-2">Methods to Update Salary Deductions</h6>

                <div class="card border mb-3">
                    <div class="card-body">
                        <h6 class="fw-bold text-dark"><i class="ri-edit-line text-info me-1"></i> Method 1: On-Screen Deduction Update</h6>
                        <p class="text-muted mb-2">This method allows direct entry of deduction amounts on the screen.</p>
                        <ol class="mb-0 ps-3">
                            <li>Enter the fixed deduction amount in the Deduction field for each employee.</li>
                            <li>Click the <strong>save icon</strong> (<i class="ri-save-3-line text-primary"></i>) to store the changes.</li>
                            <li>The updated deduction amount is immediately reflected in the employee’s salary details.</li>
                        </ol>
                        <small class="text-muted d-block mt-2"><em>* Suitable for quick updates or limited employee groups.</em></small>
                    </div>
                </div>

                <div class="card border mb-3">
                    <div class="card-body">
                        <h6 class="fw-bold text-dark"><i class="ri-file-excel-2-line text-success me-1"></i> Method 2: Excel-Based Deduction Upload</h6>
                        <p class="text-muted mb-2">For large-scale updates, deductions can be managed using an Excel template.</p>
                        <ol class="mb-0 ps-3">
                            <li>Click <strong>Options</strong> at the top-right corner of the page.</li>
                            <li>Select <strong>Download</strong> to download the Excel template.</li>
                            <li>Update the fixed deduction amounts in the template.</li>
                            <li>Return to the same page, click <strong>Options</strong>, and select <strong>Upload</strong>.</li>
                            <li>Upload the updated Excel file to apply changes in bulk.</li>
                        </ol>
                        <small class="text-muted d-block mt-2"><em>* Once uploaded successfully, all deduction values are updated in real time across employee salary records.</em></small>
                    </div>
                </div>

                <hr class="my-3">

                <h6 class="fw-bold text-primary mb-2">Key Benefits</h6>
                <ul class="mb-0 ps-3">
                    <li>Centralized management of fixed salary deductions</li>
                    <li>Eliminates the need to update individual employee records</li>
                    <li>Supports both manual and Excel-based bulk updates</li>
                    <li>Ensures real-time synchronization with payroll data</li>
                    <li>Reduces errors in recurring monthly deductions</li>
                </ul>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const getCsrfToken = () => {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '{{ csrf_token() }}';
    };

    // On-Screen Save Deduction Handler (Method 1)
    document.querySelectorAll('.btn-save-deduction').forEach(function (button) {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            const empId = this.getAttribute('data-emp-id');
            const empName = this.getAttribute('data-emp-name') || 'Employee';
            const row = document.getElementById('emp_row_' + empId);

            if (!row) return;

            // Gather all deduction inputs for this employee
            const deductionInputs = row.querySelectorAll('.deduction-input');
            const deductions = {};

            deductionInputs.forEach(input => {
                const deductionId = input.getAttribute('data-deduction-id');
                deductions[deductionId] = input.value;
            });

            // UI feedback: disable button
            button.disabled = true;
            const originalIcon = button.innerHTML;
            button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span>';

            fetch('{{ route("bulk.deductions.update") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    employee_id: empId,
                    deductions: deductions
                })
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => { throw err; });
                }
                return response.json();
            })
            .then(data => {
                button.disabled = false;
                button.innerHTML = originalIcon;

                if (data.success) {
                    // Update Last Updated badge text
                    const lastUpdatedBadge = document.getElementById('last_updated_' + empId);
                    if (lastUpdatedBadge && data.last_updated) {
                        lastUpdatedBadge.textContent = data.last_updated;
                    }

                    // Green glow effect on inputs
                    deductionInputs.forEach(input => {
                        input.style.borderColor = '#12b76a';
                        input.style.boxShadow = '0 0 0 0.2rem rgba(18, 183, 106, 0.25)';
                        setTimeout(() => {
                            input.style.borderColor = '';
                            input.style.boxShadow = '';
                        }, 2000);
                    });

                    // Toast notification
                    if (typeof window.Swal !== 'undefined') {
                        window.Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: data.message || 'Saved successfully',
                            showConfirmButton: false,
                            timer: 2500
                        });
                    }
                } else {
                    throw new Error(data.message || 'Error saving deduction');
                }
            })
            .catch(error => {
                button.disabled = false;
                button.innerHTML = originalIcon;

                // Red border effect on inputs
                deductionInputs.forEach(input => {
                    input.style.borderColor = '#d25359';
                });

                const errMsg = error.message || (error.errors ? Object.values(error.errors).flat().join(', ') : 'Unknown error');
                if (typeof window.Swal !== 'undefined') {
                    window.Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'error',
                        title: errMsg,
                        showConfirmButton: false,
                        timer: 3500
                    });
                } else {
                    alert('Error: ' + errMsg);
                }
            });
        });
    });
});
</script>
@endsection
