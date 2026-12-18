@extends('layouts.master')

@section('title')
    Ex-Employees
@endsection

@section('css')
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<style>
    .btn-burgundy {
        background-color: #8B2830 !important;
        border-color: #8B2830 !important;
        color: #ffffff !important;
    }
    .btn-burgundy:hover {
        background-color: #752027 !important;
        border-color: #752027 !important;
        color: #ffffff !important;
    }
</style>
@endsection

@section('content')

<div class="helpdesk-header mb-4">
    <div class="breadcrumb-section">
        <span>Employees</span>
        <i class="ri-arrow-right-s-line"></i>
        <a href="{{ route('separation.dashboard') }}">Separation & Offboarding</a>
        <i class="ri-arrow-right-s-line"></i>
        <span>Ex-Employees</span>
    </div>

    <div class="header-content d-flex justify-content-between align-items-center">
        <div class="header-left">
            <h4>Ex-Employees</h4>
            <p class="text-muted mb-0">View all finalized exits and perform re-joining or post-exit actions.</p>
        </div>
        <div class="header-right d-flex gap-2">
            <a href="{{ route('separation.dashboard') }}" class="btn btn-outline-secondary btn-sm">
                <i class="ri-dashboard-line me-1"></i> Dashboard
            </a>
            <a href="{{ route('separation.pending') }}" class="btn btn-outline-primary btn-sm">
                <i class="ri-time-line me-1"></i> Pending Exits
            </a>
            <a href="{{ route('separation.create') }}" class="btn btn-burgundy btn-sm">
                <i class="ri-add-line me-1"></i> Add New Exit
            </a>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="ri-checkbox-circle-line me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="ri-error-warning-line me-2"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('separation.ex-employees') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Exit Date From</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Exit Date To</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Exit Reason</label>
                <input type="text" name="exit_reason" class="form-control" placeholder="Search reason..." value="{{ request('exit_reason') }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-burgundy w-100">
                    <i class="ri-filter-line me-1"></i> Filter Ex-Employees
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="exEmployeesTable">
                <thead class="table-light text-uppercase small" style="font-size: 11.5px;">
                    <tr>
                        <th class="ps-3">Employee</th>
                        <th>DOJ</th>
                        <th>DOR</th>
                        <th>DOE (Exit)</th>
                        <th>Notice Period</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th class="text-center pe-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($exEmployees as $exit)
                    @php
                        $plannedNotice = 30;
                        $actualNotice = $exit->resignation_date ? \Carbon\Carbon::parse($exit->resignation_date)->diffInDays($exit->exit_date) : 0;
                        $emp = $exit->employee;
                        $wp = $emp?->currentWorkProfile;
                    @endphp
                    <tr>
                        <td class="ps-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-danger-subtle text-danger fw-bold d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; font-size: 12px;">
                                    {{ strtoupper(substr($emp->first_name ?? 'E', 0, 1) . substr($emp->last_name ?? 'X', 0, 1)) }}
                                </div>
                                <div>
                                    <strong class="text-dark">{{ $emp->first_name ?? 'N/A' }} {{ $emp->last_name ?? '' }}</strong><br>
                                    <small class="text-muted">{{ $emp->employee_code ?? '---' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $emp->joining_date ? $emp->joining_date->format('d M, Y') : 'N/A' }}</td>
                        <td>{{ $exit->resignation_date ? $exit->resignation_date->format('d M, Y') : 'N/A' }}</td>
                        <td><span class="text-danger fw-semibold">{{ $exit->exit_date ? $exit->exit_date->format('d M, Y') : 'N/A' }}</span></td>
                        <td>{{ $actualNotice }} / {{ $plannedNotice }} Days</td>
                        <td><span class="badge bg-light text-dark border">{{ $exit->exit_reason ?: 'Resigned' }}</span></td>
                        <td><span class="badge bg-secondary-subtle text-secondary">Ex-Employee</span></td>
                        <td class="text-center pe-3">
                            <div class="d-flex justify-content-center align-items-center gap-1">
                                <!-- Rejoin Employee Button -->
                                <button type="button" 
                                        class="btn btn-sm btn-success btn-rejoin-modal px-2 py-1"
                                        data-id="{{ $exit->id }}"
                                        data-emp-id="{{ $emp->id }}"
                                        data-name="{{ $emp->first_name }} {{ $emp->last_name }}"
                                        data-code="{{ $emp->employee_code }}"
                                        data-salary="{{ $emp->salary ?? '' }}"
                                        data-desig-id="{{ $wp?->designation_id ?? '' }}"
                                        data-dept-id="{{ $wp?->department_id ?? '' }}"
                                        data-loc-id="{{ $wp?->location_id ?? '' }}"
                                        data-cost-id="{{ $wp?->cost_center_id ?? '' }}"
                                        title="Rejoin Employee">
                                    <i class="ri-user-add-line me-1"></i> Rejoin
                                </button>

                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light btn-icon" type="button" data-bs-toggle="dropdown">
                                        <i class="ri-more-2-fill"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                        <li>
                                            <a class="dropdown-item text-primary" href="{{ route('separation.download-fnf', $exit->id) }}">
                                                <i class="ri-file-download-line me-2"></i> Download F&F
                                            </a>
                                        </li>
                                        <li>
                                            <form action="{{ route('separation.reprocess', $exit->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="dropdown-item">
                                                    <i class="ri-refresh-line me-2"></i> Move to Pending
                                                </button>
                                            </form>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('separation.destroy', $exit->id) }}" method="POST" class="form-confirm" data-message="Delete this separation record permanently?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="ri-delete-bin-line me-2"></i> Delete Record
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted small">
                            No ex-employee records found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- REJOIN EMPLOYEE MODAL -->
<div class="modal fade" id="rejoinModal" tabindex="-1" aria-labelledby="rejoinModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="rejoinModalLabel">
                        <i class="ri-user-shared-line text-success me-1"></i> Rejoin / Rehire Employee
                    </h5>
                    <p class="text-muted small mb-0">Reactivate this employee with updated joining date, revised salary, and position details.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="rejoinForm" method="POST" action="">
                @csrf
                <div class="modal-body p-4">
                    <!-- Employee Summary Card -->
                    <div class="alert alert-light border d-flex align-items-center gap-3 p-3 mb-4">
                        <div class="rounded-circle bg-success-subtle text-success fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 45px; height: 45px; font-size: 16px;">
                            <i class="ri-user-follow-line"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold text-dark" id="modalEmpName">-</h6>
                            <span class="text-muted small">Employee Code: <span id="modalEmpCode" class="fw-semibold">---</span></span>
                            <span class="mx-2 text-muted">&bull;</span>
                            <span class="text-muted small">Previous Salary: <span id="modalOldSalary" class="fw-semibold text-dark">---</span></span>
                        </div>
                    </div>

                    <div class="row g-3">
                        <!-- Rejoining Date -->
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">
                                New Joining / Rejoin Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="rejoin_date" id="rejoinDateInput" class="form-control" value="{{ date('Y-m-d') }}" required>
                            <small class="text-muted" style="font-size: 11px;">Official date from which employment resumes.</small>
                        </div>

                        <!-- New Salary -->
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">
                                New Salary (CTC / Monthly) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold">₹</span>
                                <input type="number" step="0.01" min="0" name="salary" id="rejoinSalaryInput" class="form-control" placeholder="Enter revised salary..." required>
                            </div>
                            <small class="text-muted" style="font-size: 11px;">Updated salary will create a new salary record.</small>
                        </div>

                        <!-- Designation -->
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">New Designation</label>
                            <select name="designation_id" id="rejoinDesigSelect" class="form-select">
                                <option value="">-- Keep Current / Select --</option>
                                @foreach($designations as $desig)
                                    <option value="{{ $desig->id }}">{{ $desig->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Department -->
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">New Department</label>
                            <select name="department_id" id="rejoinDeptSelect" class="form-select">
                                <option value="">-- Keep Current / Select --</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Location -->
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">New Location</label>
                            <select name="location_id" id="rejoinLocSelect" class="form-select">
                                <option value="">-- Keep Current / Select --</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Cost Center -->
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">New Cost Center</label>
                            <select name="cost_center_id" id="rejoinCostSelect" class="form-select">
                                <option value="">-- Keep Current / Select --</option>
                                @foreach($costCenters as $cost)
                                    <option value="{{ $cost->id }}">{{ $cost->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Reactivate Login Access Switch -->
                        <div class="col-12 pt-2">
                            <div class="form-check form-switch ps-0 d-flex align-items-center gap-2">
                                <input class="form-check-input ms-0 me-2" type="checkbox" role="switch" name="reactivate_login" value="1" id="reactivateLoginSwitch" checked>
                                <label class="form-check-label fw-semibold text-dark small" for="reactivateLoginSwitch">
                                    Reactivate Login Access (Enables web & mobile portal access for this employee)
                                </label>
                            </div>
                        </div>

                        <!-- Remarks -->
                        <div class="col-12">
                            <label class="form-label small fw-semibold text-secondary">Rejoining Remarks / Terms</label>
                            <textarea name="remarks" class="form-control" rows="2" placeholder="Notes regarding revised terms, rehire approval, new responsibilities..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success px-4 btn-sm fw-medium">
                        <i class="ri-check-line me-1"></i> Confirm & Rejoin Employee
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        $('#exEmployeesTable').DataTable({
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search ex-employees..."
            },
            order: [[3, 'desc']] // Sort by Exit Date descending
        });

        const rehireBaseUrl = "{{ url('business/employee/separation') }}";

        // Open Rejoin Modal
        $(document).on('click', '.btn-rejoin-modal', function() {
            const exitId = $(this).data('id');
            const name = $(this).data('name') || 'Employee';
            const code = $(this).data('code') || '---';
            const salary = $(this).data('salary') || '';
            const desigId = $(this).data('desig-id') || '';
            const deptId = $(this).data('dept-id') || '';
            const locId = $(this).data('loc-id') || '';
            const costId = $(this).data('cost-id') || '';

            // Populate Modal
            $('#modalEmpName').text(name);
            $('#modalEmpCode').text(code);
            $('#modalOldSalary').text(salary ? '₹' + Number(salary).toLocaleString() : 'Not Set');
            $('#rejoinSalaryInput').val(salary);
            $('#rejoinDesigSelect').val(desigId);
            $('#rejoinDeptSelect').val(deptId);
            $('#rejoinLocSelect').val(locId);
            $('#rejoinCostSelect').val(costId);

            // Set Form Action
            $('#rejoinForm').attr('action', `${rehireBaseUrl}/${exitId}/rehire`);

            // Show Modal
            const rejoinModal = new bootstrap.Modal(document.getElementById('rejoinModal'));
            rejoinModal.show();
        });

        $('.form-confirm').on('submit', function(e) {
            e.preventDefault();
            const form = this;
            const message = $(this).data('message');
            
            Swal.fire({
                title: 'Are you sure?',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, proceed'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endsection
