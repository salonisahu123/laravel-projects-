@extends('layouts.master')

@section('title') Leave Types @endsection

@section('content')
<!-- Page Title & Header -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <div>
                <ol class="breadcrumb m-0 mb-1">
                    <li class="breadcrumb-item"><a href="javascript:void(0);" class="text-primary">Setup</a></li>
                    <li class="breadcrumb-item">Leave & Attendance</li>
                    <li class="breadcrumb-item active">Leave Types</li>
                </ol>
                <h4 class="mb-0 fw-semibold text-dark">Leave Types</h4>
                <p class="text-muted mb-0 fs-13">Add or edit attendance and leave types and define rules for auto-earn and auto-lapse.</p>
            </div>
            <div class="page-title-right mt-2 mt-sm-0">
                <button type="button" class="btn btn-primary btn-sm px-3 shadow-sm d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addLeaveTypeModal">
                    <i class="ri-add-line me-1 fs-14"></i> Add New
                </button>
                <form action="{{ route('leave-types.recalculate') }}" method="POST" class="d-inline-block ms-1">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm px-3 shadow-sm d-inline-flex align-items-center" id="btnRecalculate">
                        <i class="ri-refresh-line me-1 fs-14"></i> Recalculate
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-3" role="alert">
        <i class="ri-check-double-line me-2 fs-15 align-middle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-3" role="alert">
        <i class="ri-error-warning-line me-2 fs-15 align-middle"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    <div class="col-lg-12">
        <!-- Leave Types Table Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="leaveTypesTable">
                        <thead class="bg-light">
                            <tr>
                                <th scope="col" style="width: 25%;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3">LEAVE NAME</th>
                                <th scope="col" style="width: 12%;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-center">ALIAS</th>
                                <th scope="col" style="width: 10%;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-center">COLOR</th>
                                <th scope="col" style="width: 13%;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-center">PAID LEAVE</th>
                                <th scope="col" style="width: 13%;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-center">TRACK BALANCE</th>
                                <th scope="col" style="width: 12%;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-center">PRORATION</th>
                                <th scope="col" style="width: 15%;" class="text-muted fs-11 text-uppercase fw-semibold py-2 px-3 text-end pe-3">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($leaveTypes as $type)
                                <tr>
                                    <!-- Leave Name with Drag Handle -->
                                    <td class="px-3 py-2">
                                        <div class="d-flex align-items-center">
                                            <i class="ri-more-2-line text-muted me-2 fs-15" style="cursor: grab;" title="Reorder Priority"></i>
                                            <div>
                                                <span class="fw-semibold text-dark fs-13">{{ $type->name }}</span>
                                                @if($type->description)
                                                    <div class="text-muted fs-11">{{ Str::limit($type->description, 45) }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Alias -->
                                    <td class="px-3 py-2 text-center fs-12 fw-bold text-dark">
                                        {{ $type->short_name }}
                                    </td>

                                    <!-- Color Circle Dot -->
                                    <td class="px-3 py-2 text-center">
                                        <span class="d-inline-block rounded-circle shadow-sm" 
                                              style="width: 15px; height: 15px; background-color: {{ $type->color ?: '#162d50' }}; vertical-align: middle;" 
                                              title="{{ $type->color }}">
                                        </span>
                                    </td>

                                    <!-- Paid Leave Status Icon -->
                                    <td class="px-3 py-2 text-center">
                                        @if($type->is_paid_leave)
                                            <i class="ri-checkbox-circle-fill text-success fs-18" title="Paid Leave"></i>
                                        @else
                                            <i class="ri-close-circle-fill text-danger fs-18" title="Unpaid Leave"></i>
                                        @endif
                                    </td>

                                    <!-- Track Balance Status Icon -->
                                    <td class="px-3 py-2 text-center">
                                        @if($type->track_balance)
                                            <i class="ri-checkbox-circle-fill text-success fs-18" title="Track Balance Enabled"></i>
                                        @else
                                            <i class="ri-close-circle-fill text-danger fs-18" title="Track Balance Disabled"></i>
                                        @endif
                                    </td>

                                    <!-- Proration Rule Badge -->
                                    <td class="px-3 py-2 text-center">
                                        @if($type->probation_rule == 'allow')
                                            <span class="badge rounded-pill px-3 py-1 bg-success-subtle text-success fs-11 fw-semibold">
                                                Allow
                                            </span>
                                        @else
                                            <span class="badge rounded-pill px-3 py-1 bg-danger-subtle text-danger fs-11 fw-semibold">
                                                Disallow
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Actions: Edit, Policy, Delete -->
                                    <td class="px-3 py-2 text-end pe-3">
                                        <div class="d-inline-flex align-items-center justify-content-end" style="gap: 5px;">
                                            <!-- Edit Button -->
                                            <button type="button" class="btn btn-sm btn-outline-primary px-2 py-1 edit-btn" 
                                                    data-id="{{ $type->id }}" title="Edit Leave Type">
                                                <i class="ri-pencil-line me-1"></i> Edit
                                            </button>

                                            <!-- Policy Button -->
                                            <a href="{{ route('leave-policies.index') }}" class="btn btn-sm btn-outline-secondary px-2 py-1" 
                                               title="Configure Leave Policy">
                                                <i class="ri-file-list-3-line me-1"></i> Policy
                                            </a>

                                            <!-- Delete Button -->
                                            <form action="{{ route('leave-types.destroy', $type->id) }}" method="POST" class="d-inline-block delete-form mb-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-outline-danger px-2 py-1 btn-delete" 
                                                        data-name="{{ $type->name }}" title="Delete Leave Type">
                                                    <i class="ri-delete-bin-line me-1"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-5">
                                        <i class="ri-calendar-event-line fs-28 d-block mb-2 text-primary"></i>
                                        No leave types configured yet. Click '+ Add New' to create one.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- About Leave Policies Info Card (Matching Screenshot) -->
        <div class="card shadow-sm border-0 mb-4 bg-primary-subtle border-start border-primary border-3">
            <div class="card-body p-3">
                <h6 class="fs-13 fw-bold text-dark mb-2 d-flex align-items-center">
                    <i class="ri-information-line me-2 text-primary fs-16"></i> About Leave Policies
                </h6>
                <ul class="text-muted fs-12 mb-0 ps-3" style="line-height: 1.8;">
                    <li>If Leave Lapse and Leave Grant both are enabled, leaves are first lapsed and then granted.</li>
                    <li>Auto Apply, if enabled, runs at very end (after lapse and grant). It may consume left-over balance after current month grant.</li>
                    <li>If Leave Lapse is required only for certain months, keep '999' in other months to avoid lapse.</li>
                    <li>If your payroll periods are not calendar months, the end date of period will be considered to determine the month. For e.g. if your payroll period is 15th Jan to 14th Feb, system will consider it as Feb (end date).</li>
                    <li>If you have enabled Auto-apply on multiple leaves, and want to control the order of application, change the leave order using the move handle at start of each row. Leave auto-application will be in the order the leaves appear here.</li>
                </ul>
            </div>
        </div>

        <!-- Frequently Asked Questions Accordion (Matching Screenshot) -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fs-14 fw-bold text-dark mb-0 d-flex align-items-center">
                    <i class="ri-lightbulb-fill text-warning me-2 fs-18"></i> Frequently Asked Questions
                </h6>
            </div>
            <div class="card-body p-3">
                <div class="accordion accordion-flush" id="leaveFaqAccordion">
                    <!-- FAQ 1 -->
                    <div class="accordion-item border-0 mb-2">
                        <h2 class="accordion-header" id="faqHeading1">
                            <button class="accordion-button collapsed py-2 px-3 bg-light rounded text-dark fs-13 fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse1">
                                Is it possible to create multiple leave types?
                            </button>
                        </h2>
                        <div id="faqCollapse1" class="accordion-collapse collapse" data-bs-parent="#leaveFaqAccordion">
                            <div class="accordion-body text-muted fs-12 px-3 py-2">
                                Yes. You can create as many leave types as required by your business policies, such as Casual Leave, Sick Leave, Earned Leave, Comp Off, Tour/Training, and Maternity Leave.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="accordion-item border-0 mb-2">
                        <h2 class="accordion-header" id="faqHeading2">
                            <button class="accordion-button collapsed py-2 px-3 bg-light rounded text-dark fs-13 fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse2">
                                How do I define whether a leave type is paid or unpaid?
                            </button>
                        </h2>
                        <div id="faqCollapse2" class="accordion-collapse collapse" data-bs-parent="#leaveFaqAccordion">
                            <div class="accordion-body text-muted fs-12 px-3 py-2">
                                Toggle the "Paid Leave" switch when creating or editing a leave type. Unpaid leaves automatically deduct employee salary during payroll generation.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="accordion-item border-0 mb-2">
                        <h2 class="accordion-header" id="faqHeading3">
                            <button class="accordion-button collapsed py-2 px-3 bg-light rounded text-dark fs-13 fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse3">
                                Are all leave types available for employees to apply?
                            </button>
                        </h2>
                        <div id="faqCollapse3" class="accordion-collapse collapse" data-bs-parent="#leaveFaqAccordion">
                            <div class="accordion-body text-muted fs-12 px-3 py-2">
                                Yes, unless restricted by "Allow Leave Requests" switch or restricted via policy rules for specific designations or departments.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="accordion-item border-0 mb-2">
                        <h2 class="accordion-header" id="faqHeading4">
                            <button class="accordion-button collapsed py-2 px-3 bg-light rounded text-dark fs-13 fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse4">
                                Can employees submit leave requests in advance?
                            </button>
                        </h2>
                        <div id="faqCollapse4" class="accordion-collapse collapse" data-bs-parent="#leaveFaqAccordion">
                            <div class="accordion-body text-muted fs-12 px-3 py-2">
                                Yes, by configuring the "Advance Leave Days" field in the leave type settings (e.g. up to 30 days in advance).
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 5 -->
                    <div class="accordion-item border-0 mb-2">
                        <h2 class="accordion-header" id="faqHeading5">
                            <button class="accordion-button collapsed py-2 px-3 bg-light rounded text-dark fs-13 fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse5">
                                Can different leave types have customized approval workflows?
                            </button>
                        </h2>
                        <div id="faqCollapse5" class="accordion-collapse collapse" data-bs-parent="#leaveFaqAccordion">
                            <div class="accordion-body text-muted fs-12 px-3 py-2">
                                Yes, you can bind multi-level approval hierarchies to specific leave types under Setup &gt; Workflows.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 6 -->
                    <div class="accordion-item border-0 mb-2">
                        <h2 class="accordion-header" id="faqHeading6">
                            <button class="accordion-button collapsed py-2 px-3 bg-light rounded text-dark fs-13 fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse6">
                                Can we set specific leave types to be available only after an employee completes their probation period?
                            </button>
                        </h2>
                        <div id="faqCollapse6" class="accordion-collapse collapse" data-bs-parent="#leaveFaqAccordion">
                            <div class="accordion-body text-muted fs-12 px-3 py-2">
                                Yes. Under "Probation Rule / Proration", select "Disallow". Employees whose confirmation date is pending will not be eligible to apply.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 7 -->
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header" id="faqHeading7">
                            <button class="accordion-button collapsed py-2 px-3 bg-light rounded text-dark fs-13 fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse7">
                                Can we set a monthly leave limit, such as allowing employees to take only one or two leave per month?
                            </button>
                        </h2>
                        <div id="faqCollapse7" class="accordion-collapse collapse" data-bs-parent="#leaveFaqAccordion">
                            <div class="accordion-body text-muted fs-12 px-3 py-2">
                                Yes. In the "Monthly Leave Limit" field, specify the maximum number of days (e.g. 2). Enter 0 for unlimited requests within total balance.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Add/Edit Leave Type Modal -->
<div class="modal fade" id="addLeaveTypeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header py-3 px-4 bg-light border-bottom">
                <h5 class="modal-title fs-15 fw-bold text-dark mb-0 d-flex align-items-center" id="modalTitle">
                    <i class="ri-add-circle-line text-primary me-2 fs-18"></i> Add Leave Type
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('leave-types.store') }}" method="POST" id="leaveTypeForm">
                @csrf
                <div id="methodContainer"></div>
                
                <div class="modal-body p-4 bg-white">
                    <div class="row g-4">
                        <!-- Left Column: Basic Details & Policy Switches -->
                        <div class="col-md-6 pe-md-3 border-end">
                            <h6 class="fs-13 fw-bold text-dark mb-3 pb-1 border-bottom">Basic Details</h6>
                            
                            <div class="mb-3">
                                <label class="form-label text-muted fs-12 fw-medium mb-1">Leave Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="name" id="name" required placeholder="e.g. Comp Off">
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-md-7">
                                    <label class="form-label text-muted fs-12 fw-medium mb-1">Short Name / Alias <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm" name="short_name" id="short_name" required placeholder="e.g. CO">
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label text-muted fs-12 fw-medium mb-1">Color Code</label>
                                    <input type="color" class="form-control form-control-color form-control-sm w-100" name="color" id="color" value="#f97316">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted fs-12 fw-medium mb-1">Description</label>
                                <textarea class="form-control form-control-sm" name="description" id="description" rows="2" placeholder="Optional policy notes"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted fs-12 fw-medium mb-2 d-block">Status <span class="text-danger">*</span></label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="status_active" value="active" checked required>
                                    <label class="form-check-label fs-12 text-dark" for="status_active">Active</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="status_inactive" value="inactive" required>
                                    <label class="form-check-label fs-12 text-dark" for="status_inactive">Inactive</label>
                                </div>
                            </div>

                            <h6 class="fs-13 fw-bold text-dark mb-3 pb-1 border-bottom">Policy Options</h6>

                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" id="is_paid_leave" name="is_paid_leave" value="1" checked>
                                <label class="form-check-label fs-12 text-dark fw-medium" for="is_paid_leave">Paid Leave</label>
                            </div>

                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" id="maintain_leave_balance" name="maintain_leave_balance" value="1" checked>
                                <label class="form-check-label fs-12 text-dark fw-medium" for="maintain_leave_balance">Maintain Leave Balance</label>
                            </div>

                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" id="track_balance" name="track_balance" value="1" checked>
                                <label class="form-check-label fs-12 text-dark fw-medium" for="track_balance">Track Balance</label>
                            </div>

                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" id="allow_leave_requests" name="allow_leave_requests" value="1" checked>
                                <label class="form-check-label fs-12 text-dark fw-medium" for="allow_leave_requests">Allow Leave Requests</label>
                            </div>

                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" id="allow_future_requests" name="allow_future_requests" value="1" checked>
                                <label class="form-check-label fs-12 text-dark fw-medium" for="allow_future_requests">Allow Future Requests</label>
                            </div>
                        </div>

                        <!-- Right Column: Limits & Proration Rules -->
                        <div class="col-md-6 ps-md-3">
                            <h6 class="fs-13 fw-bold text-dark mb-3 pb-1 border-bottom">Limits & Proration Rules</h6>
                            
                            <div class="mb-3">
                                <label class="form-label text-muted fs-12 fw-medium mb-1">Probation / Proration Rule</label>
                                <select class="form-select form-select-sm" name="probation_rule" id="probation_rule" required>
                                    <option value="allow">Allow during probation</option>
                                    <option value="disallow">Disallow during probation</option>
                                </select>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label text-muted fs-12 fw-medium mb-1">Advance Days</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control" name="advance_leave_days" id="advance_leave_days" value="15" min="0">
                                        <span class="input-group-text fs-11">Days</span>
                                    </div>
                                    <div class="form-text fs-11">Max days in advance.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted fs-12 fw-medium mb-1">Past Days</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control" name="past_request_days" id="past_request_days" value="7" min="0">
                                        <span class="input-group-text fs-11">Days</span>
                                    </div>
                                    <div class="form-text fs-11">Max days in past.</div>
                                </div>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label text-muted fs-12 fw-medium mb-1">Monthly Limit</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control" name="monthly_limit" id="monthly_limit" value="2" min="0">
                                        <span class="input-group-text fs-11">Days</span>
                                    </div>
                                    <div class="form-text fs-11">0 = Unlimited.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted fs-12 fw-medium mb-1">Request Limit</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control" name="request_limit" id="request_limit" value="3" min="0">
                                        <span class="input-group-text fs-11">Days</span>
                                    </div>
                                    <div class="form-text fs-11">Per single request.</div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                
                <div class="modal-footer border-top bg-light py-2 px-4 justify-content-end" style="gap: 8px;">
                    <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary px-4 fw-medium shadow-sm">
                        <i class="ri-save-3-line me-1"></i> Save Leave Type
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        // Edit Leave Type AJAX
        $('.edit-btn').on('click', function () {
            let id = $(this).data('id');
            let url = `{{ url('business/setup/attendance/leave-types') }}/${id}/edit`;
            
            $.get(url, function (data) {
                $('#modalTitle').html('<i class="ri-pencil-line text-primary me-2 fs-18"></i> Edit Leave Type');
                let formUrl = `{{ url('business/setup/attendance/leave-types') }}/${id}`;
                $('#leaveTypeForm').attr('action', formUrl);
                $('#methodContainer').html('<input type="hidden" name="_method" value="PUT">');

                $('#name').val(data.name);
                $('#short_name').val(data.short_name);
                $('#color').val(data.color || '#f97316');
                $('#description').val(data.description);
                $('input[name="status"][value="' + data.status + '"]').prop('checked', true);

                $('#is_paid_leave').prop('checked', Boolean(data.is_paid_leave));
                $('#maintain_leave_balance').prop('checked', Boolean(data.maintain_leave_balance));
                $('#track_balance').prop('checked', Boolean(data.track_balance));
                $('#allow_leave_requests').prop('checked', Boolean(data.allow_leave_requests));
                $('#allow_future_requests').prop('checked', Boolean(data.allow_future_requests));

                $('#probation_rule').val(data.probation_rule || 'allow');
                $('#advance_leave_days').val(data.advance_leave_days || 0);
                $('#past_request_days').val(data.past_request_days || 0);
                $('#monthly_limit').val(data.monthly_limit || 0);
                $('#request_limit').val(data.request_limit || 0);

                $('#addLeaveTypeModal').modal('show');
            });
        });

        // Reset Modal on Close
        $('#addLeaveTypeModal').on('hidden.bs.modal', function () {
            $('#modalTitle').html('<i class="ri-add-circle-line text-primary me-2 fs-18"></i> Add Leave Type');
            $('#leaveTypeForm').attr('action', '{{ route('leave-types.store') }}');
            $('#methodContainer').empty();
            $('#leaveTypeForm')[0].reset();
            $('#color').val('#f97316');
            $('input[name="status"][value="active"]').prop('checked', true);
            $('#is_paid_leave, #maintain_leave_balance, #track_balance, #allow_leave_requests, #allow_future_requests').prop('checked', true);
            $('#probation_rule').val('allow');
        });

        // Confirm Delete using SweetAlert2
        $('.btn-delete').on('click', function(e) {
            e.preventDefault();
            let form = $(this).closest('form');
            let name = $(this).data('name');

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Delete Leave Type?',
                    text: 'Are you sure you want to delete "' + name + '"? This action cannot be undone.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, Delete'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            } else {
                if (confirm('Are you sure you want to delete "' + name + '"?')) {
                    form.submit();
                }
            }
        });
    });
</script>
@endsection
