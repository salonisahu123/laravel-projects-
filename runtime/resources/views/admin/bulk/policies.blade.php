@extends('layouts.master')
@section('title') Bulk Updates > Policies @endsection

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb & Header -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fs-12 mb-1">
                        <span>Bulk Updates</span> / <span class="text-dark">Policies</span>
                    </div>
                    <h4 class="mb-1 text-dark fw-bold">Policies</h4>
                    <p class="text-muted fs-13 mb-0">Update shift, week off and overtime policies for multiple employees.</p>
                </div>

                <div class="page-title-right d-flex align-items-center gap-2 mt-2 mt-sm-0">
                    <div class="d-flex align-items-center text-muted fs-12 me-2">
                        <i class="ri-error-warning-fill text-danger me-1 fs-14"></i>
                        <span>For excel download/upload, visit <a href="{{ route('bulk.profile') }}" class="text-danger fw-medium text-decoration-underline">Work Profile</a> page</span>
                    </div>

                    <!-- Read Help Button -->
                    <button type="button" class="btn btn-success d-flex align-items-center px-3" data-bs-toggle="modal" data-bs-target="#helpModal" style="background-color: #059669; border-color: #059669;">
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

    <!-- Filters Card -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('bulk.policies') }}" id="filterForm">
                <!-- Top Filters Row -->
                <div class="row g-2 mb-2">
                    <div class="col-md-3">
                        <label class="form-label text-muted fs-12 mb-1">Business Unit</label>
                        <select name="business_unit_id" class="form-select form-select-sm">
                            <option value="">All Business Units</option>
                            @foreach($businessUnits as $bu)
                                <option value="{{ $bu->id }}" {{ request('business_unit_id') == $bu->id ? 'selected' : '' }}>
                                    {{ $bu->unit_name ?: $bu->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted fs-12 mb-1">Location</label>
                        <select name="location_id" class="form-select form-select-sm">
                            <option value="">All Locations</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>
                                    {{ $loc->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted fs-12 mb-1">Cost Center</label>
                        <select name="cost_center_id" class="form-select form-select-sm">
                            <option value="">All Cost Centers</option>
                            @foreach($costCenters as $cc)
                                <option value="{{ $cc->id }}" {{ request('cost_center_id') == $cc->id ? 'selected' : '' }}>
                                    {{ $cc->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted fs-12 mb-1">Department</label>
                        <select name="department_id" class="form-select form-select-sm">
                            <option value="">All Departments</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Bottom Filter Controls Row -->
                <div class="d-flex flex-wrap align-items-center gap-2 pt-2 border-top">
                    <div style="min-width: 260px;">
                        <input type="text" name="search" class="form-control form-control-sm" 
                               placeholder="All Employees" value="{{ request('search') }}">
                    </div>
                    <button type="submit" class="btn btn-sm text-white px-3 d-flex align-items-center" style="background-color: #566479; border-color: #566479;">
                        <i class="ri-eye-line me-1"></i> View
                    </button>
                    @if(request()->anyFilled(['business_unit_id', 'location_id', 'cost_center_id', 'department_id', 'search']))
                        <a href="{{ route('bulk.policies') }}" class="btn btn-sm btn-link text-muted text-decoration-none ms-1">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Table Section Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive" style="min-height: 400px;">
                <table class="table table-hover align-middle mb-0" id="policiesTable">
                    <thead style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                        <tr>
                            <th class="ps-3 text-muted fs-11 text-uppercase fw-semibold" style="width: 50px;">SN</th>
                            <th class="text-muted fs-11 text-uppercase fw-semibold" style="min-width: 220px;">EMPLOYEE NAME</th>
                            <th class="text-muted fs-11 text-uppercase fw-semibold" style="width: 140px;">LAST UPDATED</th>
                            <th class="text-muted fs-11 text-uppercase fw-semibold" style="min-width: 200px;">SHIFT POLICY</th>
                            <th class="text-muted fs-11 text-uppercase fw-semibold" style="min-width: 200px;">WEEKOFF POLICY</th>
                            <th class="text-muted fs-11 text-uppercase fw-semibold pe-3" style="min-width: 200px;">OVERTIME POLICY</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $index => $emp)
                        @php
                            $policy = $emp->policy ?? $emp->policies->first();
                            $workProfile = $emp->currentWorkProfile ?? $emp->workProfiles->first();

                            $effDate = '-';
                            if ($policy && $policy->effective_from) {
                                $effDate = \Carbon\Carbon::parse($policy->effective_from)->format('M-Y');
                            } elseif ($workProfile && $workProfile->effective_from) {
                                $effDate = \Carbon\Carbon::parse($workProfile->effective_from)->format('M-Y');
                            }

                            // Avatar initials
                            $firstName = trim($emp->first_name ?? '');
                            $lastName = trim($emp->last_name ?? '');
                            $initials = strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));
                            if (empty($initials)) {
                                $initials = 'EM';
                            }

                            // Balanced pastel colors
                            $colors = ['#e0f2fe', '#fef3c7', '#dcfce7', '#f3e8ff', '#ffe4e6', '#ccfbf1'];
                            $textColors = ['#0369a1', '#b45309', '#15803d', '#7e22ce', '#be123c', '#0f766e'];
                            $colorIndex = ($emp->id % count($colors));
                            $bgColor = $colors[$colorIndex];
                            $textColor = $textColors[$colorIndex];
                        @endphp
                        <tr id="emp_row_{{ $emp->id }}">
                            <td class="ps-3 text-muted fs-12">{{ $employees->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-sm rounded-circle d-flex align-items-center justify-content-center fw-bold fs-12 flex-shrink-0" 
                                         style="width: 36px; height: 36px; background-color: {{ $bgColor }}; color: {{ $textColor }};">
                                        {{ $initials }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark fs-13 line-clamp-1">
                                            {{ strtoupper($emp->first_name . ' ' . $emp->last_name) }}
                                        </div>
                                        <div class="text-muted fs-11">{{ $emp->employee_code }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-dark fs-12 fw-medium last-updated-text" id="last_updated_{{ $emp->id }}">
                                    {{ $effDate }}
                                </span>
                            </td>
                            <td>
                                <div class="position-relative">
                                    <select class="form-select form-select-sm policy-select shift-policy-select" 
                                            data-emp-id="{{ $emp->id }}" 
                                            data-field="shift_policy_id"
                                            data-emp-name="{{ $emp->first_name }} {{ $emp->last_name }}">
                                        <option value="">- Select -</option>
                                        @foreach($shiftPolicies as $sp)
                                            <option value="{{ $sp->id }}" {{ ($policy?->shift_policy_id == $sp->id) ? 'selected' : '' }}>
                                                {{ $sp->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="spinner-border spinner-border-sm text-primary position-absolute top-50 end-0 translate-middle-y me-4 d-none row-spinner" role="status"></span>
                                </div>
                            </td>
                            <td>
                                <div class="position-relative">
                                    <select class="form-select form-select-sm policy-select weekoff-policy-select" 
                                            data-emp-id="{{ $emp->id }}" 
                                            data-field="week_off_policy_id"
                                            data-emp-name="{{ $emp->first_name }} {{ $emp->last_name }}">
                                        <option value="">- Select -</option>
                                        @foreach($weekOffPolicies as $wop)
                                            <option value="{{ $wop->id }}" {{ ($policy?->week_off_policy_id == $wop->id) ? 'selected' : '' }}>
                                                {{ $wop->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="spinner-border spinner-border-sm text-primary position-absolute top-50 end-0 translate-middle-y me-4 d-none row-spinner" role="status"></span>
                                </div>
                            </td>
                            <td class="pe-3">
                                <div class="position-relative">
                                    <select class="form-select form-select-sm policy-select overtime-policy-select" 
                                            data-emp-id="{{ $emp->id }}" 
                                            data-field="overtime_policy_id"
                                            data-emp-name="{{ $emp->first_name }} {{ $emp->last_name }}">
                                        <option value="">Not Applicable</option>
                                        @foreach($overtimePolicies as $otp)
                                            <option value="{{ $otp->id }}" {{ ($policy?->overtime_policy_id == $otp->id) ? 'selected' : '' }}>
                                                {{ $otp->policy_name ?: $otp->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="spinner-border spinner-border-sm text-primary position-absolute top-50 end-0 translate-middle-y me-4 d-none row-spinner" role="status"></span>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="ri-user-search-line fs-36 d-block mb-2 text-secondary"></i>
                                <span>No employees found matching the selected filter criteria.</span>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Table Footer: Note & Pagination -->
            <div class="d-flex flex-wrap align-items-center justify-content-between p-3 border-top gap-2 bg-white">
                <div class="d-flex align-items-center text-muted fs-12">
                    <span class="badge rounded-circle bg-danger text-white me-2 d-inline-flex align-items-center justify-content-center" style="width: 16px; height: 16px; font-size: 10px;">!</span>
                    <span>Updating from this page will update the latest work profile record of employees.</span>
                </div>
                <div>
                    {{ $employees->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Help Modal -->
<div class="modal fade" id="helpModal" tabindex="-1" aria-labelledby="helpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center" id="helpModalLabel">
                    <i class="ri-information-line text-success me-2"></i> Policies (Bulk Updates) Guide
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body fs-13 text-muted p-4">
                <h6 class="fw-bold text-dark mb-2">Overview</h6>
                <p>The <strong>Bulk Updates &gt; Policies</strong> module enables HR administrators to swiftly view and configure Shift Policies, Week-Off Policies, and Overtime Policies for employees across all business units and locations.</p>

                <h6 class="fw-bold text-dark mb-2 mt-3">Dynamic Policies & Setup Alignment</h6>
                <p>All policies shown in the dropdowns are loaded dynamically from the <strong>Setup</strong> module and strictly filtered for your current active business:</p>
                <ul class="ps-3 mb-3">
                    <li><strong>Shift Policy:</strong> Defined under <em>Setup &gt; Attendance &gt; Shift Policies</em>.</li>
                    <li><strong>Week-Off Policy:</strong> Defined under <em>Setup &gt; Attendance &gt; Week Off Policies</em>.</li>
                    <li><strong>Overtime Policy:</strong> Defined under <em>Setup &gt; Salary &gt; Overtime Policies</em>.</li>
                </ul>

                <h6 class="fw-bold text-dark mb-2 mt-3">Instant Auto-Save</h6>
                <p class="mb-2">Changing any dropdown option automatically triggers an AJAX update. The employee's policy record and latest work profile will immediately be saved without needing to submit a full page form.</p>

                <div class="alert alert-warning mb-0 mt-3">
                    <strong>Important:</strong> Updates made from this page update the current policy revision and touch the employee's latest work profile. For Excel template upload or download, please visit the <strong>Work Profile</strong> page.
                </div>
            </div>
            <div class="modal-footer border-top-0">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Floating Toast Container -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1080;">
    <div id="policyToast" class="toast align-items-center text-white bg-success border-0 shadow" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center">
                <i class="ri-checkbox-circle-fill me-2 fs-16"></i>
                <span id="policyToastMessage">Policy updated successfully!</span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const policySelects = document.querySelectorAll('.policy-select');
    const toastEl = document.getElementById('policyToast');
    const toastMsg = document.getElementById('policyToastMessage');
    let bsToast = null;
    if (toastEl && typeof bootstrap !== 'undefined' && bootstrap.Toast) {
        bsToast = new bootstrap.Toast(toastEl, { delay: 2500 });
    }

    function showNotification(message, isSuccess = true) {
        if (typeof window.Swal !== 'undefined') {
            window.Swal.fire({
                toast: true,
                position: 'top-end',
                icon: isSuccess ? 'success' : 'error',
                title: message,
                showConfirmButton: false,
                timer: 2500
            });
        } else if (bsToast) {
            toastEl.className = 'toast align-items-center text-white border-0 shadow ' + (isSuccess ? 'bg-success' : 'bg-danger');
            toastMsg.textContent = message;
            bsToast.show();
        }
    }

    policySelects.forEach(select => {
        select.addEventListener('change', function () {
            const empId = this.getAttribute('data-emp-id');
            const empName = this.getAttribute('data-emp-name') || 'Employee';
            const row = document.getElementById('emp_row_' + empId);
            if (!row) return;

            const shiftPolicyId = row.querySelector('.shift-policy-select')?.value || null;
            const weekOffPolicyId = row.querySelector('.weekoff-policy-select')?.value || null;
            const overtimePolicyId = row.querySelector('.overtime-policy-select')?.value || null;

            const spinner = this.parentElement.querySelector('.row-spinner');
            if (spinner) spinner.classList.remove('d-none');

            this.disabled = true;

            fetch("{{ route('bulk.policies.update') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Accept": "application/json"
                },
                body: JSON.stringify({
                    employee_id: empId,
                    shift_policy_id: shiftPolicyId,
                    week_off_policy_id: weekOffPolicyId,
                    overtime_policy_id: overtimePolicyId
                })
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => { throw err; });
                }
                return response.json();
            })
            .then(data => {
                this.disabled = false;
                if (spinner) spinner.classList.add('d-none');

                if (data.success) {
                    // Update Last Updated date text
                    const dateEl = document.getElementById('last_updated_' + empId);
                    if (dateEl && data.data && data.data.last_updated) {
                        dateEl.textContent = data.data.last_updated;
                    }

                    // Green glow highlight on changed select
                    this.style.borderColor = '#10b981';
                    this.style.boxShadow = '0 0 0 0.2rem rgba(16, 185, 129, 0.25)';
                    setTimeout(() => {
                        this.style.borderColor = '';
                        this.style.boxShadow = '';
                    }, 1800);

                    showNotification(data.message || `Policy updated for ${empName}`, true);
                } else {
                    throw new Error(data.message || 'Failed to update policy');
                }
            })
            .catch(error => {
                this.disabled = false;
                if (spinner) spinner.classList.add('d-none');

                this.style.borderColor = '#ef4444';
                const errMsg = error.message || (error.errors ? Object.values(error.errors).flat().join(', ') : 'An unexpected error occurred');
                showNotification(errMsg, false);
            });
        });
    });
});
</script>
@endsection
