@extends('layouts.master')

@section('title')
    Initiate Exit
@endsection

@section('css')
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    :root {
        --rt-burgundy: #8B2830;
        --rt-burgundy-hover: #752027;
        --rt-teal: #00A884;
        --rt-teal-hover: #009373;
        --rt-card-border: #e9ecef;
        --rt-bg-soft: #f8f9fa;
    }

    .initiate-exit-container {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }

    .card-custom {
        background: #ffffff;
        border: 1px solid var(--rt-card-border);
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    }

    .btn-burgundy {
        background-color: var(--rt-burgundy) !important;
        border-color: var(--rt-burgundy) !important;
        color: #ffffff !important;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    .btn-burgundy:hover, .btn-burgundy:focus {
        background-color: var(--rt-burgundy-hover) !important;
        border-color: var(--rt-burgundy-hover) !important;
        color: #ffffff !important;
    }

    .btn-teal {
        background-color: var(--rt-teal) !important;
        border-color: var(--rt-teal) !important;
        color: #ffffff !important;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    .btn-teal:hover, .btn-teal:focus {
        background-color: var(--rt-teal-hover) !important;
        border-color: var(--rt-teal-hover) !important;
        color: #ffffff !important;
    }

    .section-icon-box {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        background: #f1f3f9;
        color: #4a5568;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .high-risk-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px 5px 6px;
        background-color: #f1f3f5;
        border: 1px solid #dee2e6;
        border-radius: 20px;
        font-size: 12.5px;
        color: #495057;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .high-risk-pill:hover {
        background-color: #e9ecef;
        border-color: #ced4da;
        color: var(--rt-burgundy);
        transform: translateY(-1px);
    }
    .high-risk-pill.active {
        border-color: var(--rt-burgundy);
        background-color: #fdf2f2;
        color: var(--rt-burgundy);
    }
    .high-risk-badge {
        background-color: #5c6b73;
        color: #ffffff;
        font-size: 11px;
        padding: 2px 7px;
        border-radius: 12px;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    .timeline-notice-box {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 12px 16px;
    }

    .snapshot-avatar {
        width: 84px;
        height: 84px;
        border-radius: 50%;
        background-color: #c7e2ee;
        color: #1a446c;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        font-weight: 700;
        margin: 0 auto;
        box-shadow: 0 2px 6px rgba(0,0,0,0.06);
    }

    .snapshot-grid {
        background-color: #ffffff;
        border: 1px solid #edf2f7;
        border-radius: 6px;
    }
    .snapshot-item {
        padding: 12px 14px;
        border-bottom: 1px solid #edf2f7;
    }
    .snapshot-item:last-child {
        border-bottom: none;
    }
    .snapshot-label {
        font-size: 11px;
        text-transform: uppercase;
        color: #8c98a4;
        font-weight: 700;
        letter-spacing: 0.5px;
        margin-bottom: 2px;
    }
    .snapshot-val {
        font-size: 13.5px;
        font-weight: 600;
        color: #2d3748;
    }

    .select2-container--bootstrap-5 .select2-selection {
        border-color: #ced4da;
        border-radius: 6px;
        min-height: 38px;
    }
    .link-exit-reasons {
        color: var(--rt-burgundy);
        text-decoration: underline;
        font-size: 12px;
        font-weight: 500;
    }
    .link-exit-reasons:hover {
        color: var(--rt-burgundy-hover);
    }

    .form-switch .form-check-input {
        width: 2.4em;
        height: 1.25em;
        cursor: pointer;
    }
    .form-switch .form-check-input:checked {
        background-color: var(--rt-burgundy);
        border-color: var(--rt-burgundy);
    }
</style>
@endsection

@section('content')
<div class="container-fluid initiate-exit-container py-3">

    <!-- Top Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1 fw-bold text-dark">Initiate Exit</h4>
            <p class="text-muted mb-0 small">Initiate new employee exit</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('separation.dashboard') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center">
                <i class="ri-arrow-left-line me-1"></i> Back to Dashboard
            </a>
            <button type="button" class="btn btn-teal btn-sm d-flex align-items-center px-3" data-bs-toggle="modal" data-bs-target="#helpModal">
                <i class="ri-question-line me-1"></i> Read Help
            </button>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="ri-checkbox-circle-line me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="ri-error-warning-line me-2"></i> Please correct the errors below.
        <ul class="mb-0 mt-1 small">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- SECTION 1: Select Employee & High Risk Candidates -->
    <div class="row g-3 mb-4">
        <!-- Select Employee Box -->
        <div class="col-lg-6">
            <div class="card card-custom h-100 p-3">
                <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="section-icon-box flex-shrink-0">
                        <i class="ri-user-search-line"></i>
                    </div>
                    <div>
                        <h6 class="mb-1 fw-bold text-dark">Select employee</h6>
                        <p class="text-muted small mb-0">Search an active employee and load the current profile before initiating exit.</p>
                    </div>
                </div>

                <div class="mt-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Employee name or code</label>
                    <div class="input-group">
                        <select id="employeeSelect" class="form-select select2" style="width: 75%;">
                            <option value="">Select Employee...</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" 
                                    data-name="{{ $emp->first_name }} {{ $emp->last_name }}"
                                    data-code="{{ $emp->employee_code }}"
                                    {{ (isset($preselectedId) && $preselectedId == $emp->id) ? 'selected' : '' }}>
                                    {{ $emp->first_name }} {{ $emp->last_name }} ({{ $emp->employee_code }})
                                </option>
                            @endforeach
                        </select>
                        <button type="button" id="btnLoadDetails" class="btn btn-burgundy flex-shrink-0 px-3">
                            <i class="ri-search-line me-1"></i> Load Details
                        </button>
                    </div>
                    <small class="text-muted d-block mt-2" style="font-size: 11.5px;">
                        Start typing, choose the employee from suggestions, then load details.
                    </small>
                </div>
            </div>
        </div>

        <!-- High Risk Candidates Box -->
        <div class="col-lg-6">
            <div class="card card-custom h-100 p-3">
                <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="section-icon-box flex-shrink-0">
                        <i class="ri-fire-line text-danger"></i>
                    </div>
                    <div>
                        <h6 class="mb-1 fw-bold text-dark">High-risk candidates</h6>
                        <p class="text-muted small mb-0">Quick access to employees who may need early retention discussions.</p>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 pt-1" id="highRiskContainer">
                    @forelse($flightRisks as $fr)
                        @php
                            $score = $fr->flight_risk_score ?? 25;
                            $displayName = strtoupper($fr->first_name . ' ' . $fr->last_name);
                        @endphp
                        <a href="javascript:void(0);" 
                           class="high-risk-pill" 
                           data-id="{{ $fr->id }}"
                           data-name="{{ $fr->first_name }} {{ $fr->last_name }}"
                           data-code="{{ $fr->employee_code }}"
                           title="Click to select {{ $displayName }}">
                            <span class="high-risk-badge">{{ $score }}%</span>
                            <span>{{ $displayName }} ({{ $fr->employee_code }})</span>
                        </a>
                    @empty
                        <span class="text-muted small py-2">No high-risk active employees detected for this business.</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION 2: Exit Information & Employee Snapshot -->
    <div class="row g-3">
        <!-- Exit Information Form -->
        <div class="col-lg-7">
            <div class="card card-custom p-4 h-100">
                <div class="d-flex align-items-start gap-3 mb-4">
                    <div class="section-icon-box flex-shrink-0">
                        <i class="ri-file-text-line"></i>
                    </div>
                    <div>
                        <h6 class="mb-1 fw-bold text-dark">Exit information</h6>
                        <p class="text-muted small mb-0">Capture the resignation timeline, exit reason, and retention notes.</p>
                    </div>
                </div>

                <form action="{{ route('separation.store') }}" method="POST" id="exitForm">
                    @csrf
                    <input type="hidden" name="employee_id" id="hiddenEmployeeId" value="{{ $preselectedId ?? '' }}">

                    <!-- Row 1: Dates -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">
                                Resignation Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                   name="resignation_date" 
                                   id="resignationDate" 
                                   class="form-control" 
                                   value="{{ date('Y-m-d') }}" 
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">
                                Last Working Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                   name="exit_date" 
                                   id="exitDate" 
                                   class="form-control" 
                                   value="{{ date('Y-m-d', strtotime('+30 days')) }}" 
                                   required>
                        </div>
                    </div>

                    <!-- Row 2: Notice Period Box -->
                    <div class="timeline-notice-box mb-3">
                        <div class="row align-items-center">
                            <div class="col-sm-4 border-end">
                                <div class="text-muted small text-uppercase fw-bold" style="font-size: 10.5px; letter-spacing: 0.5px;">
                                    NOTICE PERIOD
                                </div>
                                <div class="fw-bold text-dark mt-1" id="displayNoticePeriod">
                                    30 days
                                </div>
                            </div>
                            <div class="col-sm-8 ps-sm-3 mt-2 mt-sm-0">
                                <div class="text-muted small text-uppercase fw-bold" style="font-size: 10.5px; letter-spacing: 0.5px;">
                                    TIMELINE SUMMARY
                                </div>
                                <div class="small text-secondary mt-1" id="timelineSummaryText">
                                    30 day(s) between resignation and last working date <span class="fw-bold text-dark">aligned with the planned notice period</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: Reason of Exit -->
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">
                            Reason of Exit <span class="text-danger">*</span>
                        </label>
                        <select name="exit_reason" id="exitReasonSelect" class="form-select" required>
                            <option value="">-- Select --</option>
                            @foreach($exitReasons as $reason)
                                <option value="{{ $reason->id }}">{{ $reason->reason_name }}</option>
                            @endforeach
                        </select>
                        <div class="mt-1">
                            <a href="{{ route('exit-reasons.index') }}" target="_blank" class="link-exit-reasons">
                                Click here to view or edit exit reasons.
                            </a>
                        </div>
                    </div>

                    <!-- Row 4: Remarks -->
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Remarks</label>
                        <textarea name="remarks" 
                                  id="remarksInput" 
                                  rows="3" 
                                  class="form-control" 
                                  placeholder="Add any context or notes relevant to this exit."></textarea>
                    </div>

                    <!-- Row 5: Trying to Retain Toggle -->
                    <div class="mb-4 pt-1">
                        <div class="form-check form-switch d-flex align-items-center gap-2 ps-0">
                            <input class="form-check-input ms-0 me-2" 
                                   type="checkbox" 
                                   role="switch" 
                                   name="retention_attempted" 
                                   value="1" 
                                   id="tryingToRetain">
                            <label class="form-check-label fw-semibold text-dark small" for="tryingToRetain">
                                Trying to Retain
                                <i class="ri-information-line text-muted ms-1" 
                                   data-bs-toggle="tooltip" 
                                   title="Enable this option if the organization is attempting to retain the employee."></i>
                            </label>
                        </div>
                    </div>

                    <!-- Row 6: Submit Button -->
                    <div>
                        <button type="submit" id="btnInitiateExit" class="btn btn-burgundy px-4 py-2" disabled>
                            <i class="ri-logout-box-r-line me-1"></i> Initiate Exit
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Employee Snapshot Card -->
        <div class="col-lg-5">
            <div class="card card-custom p-4 h-100">
                <div class="d-flex align-items-start gap-3 mb-4">
                    <div class="section-icon-box flex-shrink-0">
                        <i class="ri-profile-line"></i>
                    </div>
                    <div>
                        <h6 class="mb-1 fw-bold text-dark">Employee snapshot</h6>
                        <p class="text-muted small mb-0">Quick reference information for the employee being exited.</p>
                    </div>
                </div>

                <div id="snapshotContent" class="py-2">
                    <!-- Avatar, Name & Code -->
                    <div class="text-center mb-4">
                        <div class="snapshot-avatar" id="snapAvatar">
                            AY
                        </div>
                        <h5 class="fw-bold text-dark mt-3 mb-0" id="snapName">Select an Employee</h5>
                        <div class="text-muted small text-uppercase mt-1" id="snapCode">---</div>
                    </div>

                    <!-- Details Grid -->
                    <div class="snapshot-grid">
                        <div class="row g-0">
                            <div class="col-6 snapshot-item border-end">
                                <div class="snapshot-label">JOINED</div>
                                <div class="snapshot-val" id="snapJoined">-</div>
                            </div>
                            <div class="col-6 snapshot-item">
                                <div class="snapshot-label">DESIGNATION</div>
                                <div class="snapshot-val text-uppercase" id="snapDesignation">-</div>
                            </div>
                        </div>
                        <div class="row g-0">
                            <div class="col-6 snapshot-item border-end">
                                <div class="snapshot-label">DEPARTMENT</div>
                                <div class="snapshot-val" id="snapDepartment">-</div>
                            </div>
                            <div class="col-6 snapshot-item">
                                <div class="snapshot-label">LOCATION</div>
                                <div class="snapshot-val text-uppercase" id="snapLocation">-</div>
                            </div>
                        </div>
                        <div class="snapshot-item">
                            <div class="snapshot-label">COST CENTER</div>
                            <div class="snapshot-val" id="snapCostCenter">-</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Help Modal -->
<div class="modal fade" id="helpModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="ri-information-line me-1 text-teal"></i> Initiate Exit Help</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body small">
                <h6 class="fw-bold">How to Initiate an Exit:</h6>
                <ol class="ps-3">
                    <li>Search or select an active employee using their name or code.</li>
                    <li>Click <strong>Load Details</strong> (or pick directly from High-Risk Candidates) to load their official profile.</li>
                    <li>Specify the <strong>Resignation Date</strong> and <strong>Last Working Date</strong>. The system will calculate notice period alignment.</li>
                    <li>Choose an <strong>Exit Reason</strong> configured under setup.</li>
                    <li>Indicate whether retention discussions are currently underway.</li>
                    <li>Click <strong>Initiate Exit</strong> to record the separation request.</li>
                </ol>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize Tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Initialize Select2
        if ($.fn.select2) {
            $('#employeeSelect').select2({
                placeholder: "Search employee by name or code...",
                allowClear: true,
                width: 'resolve'
            });
        }

        let plannedNoticePeriod = 30;

        function updateTimelineCalculation() {
            const resDateVal = $('#resignationDate').val();
            const exitDateVal = $('#exitDate').val();

            if (!resDateVal || !exitDateVal) return;

            const resDate = new Date(resDateVal);
            const exitDate = new Date(exitDateVal);
            const diffTime = exitDate - resDate;
            const diffDays = Math.round(diffTime / (1000 * 60 * 60 * 24));

            $('#displayNoticePeriod').text(plannedNoticePeriod + ' days');

            if (diffDays < 0) {
                $('#timelineSummaryText').html(
                    '<span class="text-danger fw-semibold">Last working date cannot be earlier than resignation date.</span>'
                );
            } else if (diffDays === plannedNoticePeriod) {
                $('#timelineSummaryText').html(
                    diffDays + ' day(s) between resignation and last working date <span class="fw-bold text-dark">aligned with the planned notice period</span>'
                );
            } else if (diffDays > plannedNoticePeriod) {
                const extraDays = diffDays - plannedNoticePeriod;
                $('#timelineSummaryText').html(
                    diffDays + ' day(s) between resignation and last working date (<span class="text-success fw-bold">+' + extraDays + ' days extended</span> beyond standard ' + plannedNoticePeriod + ' days)'
                );
            } else {
                const shortDays = plannedNoticePeriod - diffDays;
                $('#timelineSummaryText').html(
                    diffDays + ' day(s) between resignation and last working date (<span class="text-warning fw-bold">-' + shortDays + ' days shortfall</span> from standard ' + plannedNoticePeriod + ' days)'
                );
            }
        }

        $('#resignationDate, #exitDate').on('change', function() {
            updateTimelineCalculation();
        });

        function loadEmployeeDetails(employeeId) {
            if (!employeeId) return;

            const btn = $('#btnLoadDetails');
            const originalHtml = btn.html();
            btn.html('<i class="ri-loader-4-line ri-spin"></i> Loading...').prop('disabled', true);

            $.ajax({
                url: "{{ route('separation.employee-details') }}",
                type: "GET",
                data: { employee_id: employeeId },
                dataType: "json",
                success: function(response) {
                    if (response.success && response.data) {
                        const data = response.data;

                        // Fill Form Hidden ID
                        $('#hiddenEmployeeId').val(data.id);

                        // Fill Snapshot
                        $('#snapAvatar').text(data.initials || 'EM');
                        $('#snapName').text(data.name || '-');
                        $('#snapCode').text(data.employee_code || '-');
                        $('#snapJoined').text(data.joining_date || '-');
                        $('#snapDesignation').text(data.designation || '-');
                        $('#snapDepartment').text(data.department || '-');
                        $('#snapLocation').text(data.location || '-');
                        $('#snapCostCenter').text(data.cost_center || 'General Cost Center');

                        // Notice Period
                        plannedNoticePeriod = data.notice_period_days || 30;
                        updateTimelineCalculation();

                        // Enable Submit Button
                        $('#btnInitiateExit').prop('disabled', false);

                        // Highlight High Risk Pill if matched
                        $('.high-risk-pill').removeClass('active');
                        $('.high-risk-pill[data-id="' + data.id + '"]').addClass('active');
                    }
                },
                error: function(xhr) {
                    alert('Could not load details for the selected employee.');
                },
                complete: function() {
                    btn.html(originalHtml).prop('disabled', false);
                }
            });
        }

        // On Click Load Details button
        $('#btnLoadDetails').on('click', function() {
            const employeeId = $('#employeeSelect').val();
            if (!employeeId) {
                alert('Please select an employee first.');
                return;
            }
            loadEmployeeDetails(employeeId);
        });

        // On Employee Select change
        $('#employeeSelect').on('change', function() {
            const employeeId = $(this).val();
            if (employeeId) {
                loadEmployeeDetails(employeeId);
            }
        });

        // Click on High-Risk Pill
        $(document).on('click', '.high-risk-pill', function() {
            const empId = $(this).data('id');
            $('#employeeSelect').val(empId).trigger('change');
            loadEmployeeDetails(empId);
        });

        // Auto-load if employee preselected
        @if(!empty($preselectedId))
            loadEmployeeDetails("{{ $preselectedId }}");
        @elseif($employees->isNotEmpty())
            // Pre-select first employee if desired or keep ready
            const firstEmpId = "{{ $employees->first()->id }}";
            $('#employeeSelect').val(firstEmpId).trigger('change');
            loadEmployeeDetails(firstEmpId);
        @endif

        // Trigger initial calculation
        updateTimelineCalculation();
    });
</script>
@endsection
