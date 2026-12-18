@extends('layouts.master')
@section('title') Notifications @endsection

@section('content')

<!-- Toast / Alerts -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm d-flex align-items-center mb-3" role="alert" style="border-left: 4px solid #10b981 !important;">
        <i class="ri-checkbox-circle-line fs-18 me-2 text-success"></i>
        <div class="flex-grow-1 fs-13">{{ session('success') }}</div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm d-flex align-items-center mb-3" role="alert" style="border-left: 4px solid #ef4444 !important;">
        <i class="ri-error-warning-line fs-18 me-2 text-danger"></i>
        <div class="flex-grow-1 fs-13">{{ session('error') }}</div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<style>
    .notification-page {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }
    .btn-new-notification {
        background-color: #dc2626;
        color: #ffffff;
        border: none;
        height: 34px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        padding: 0 16px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.2s;
    }
    .btn-new-notification:hover {
        background-color: #b91c1c;
        color: #ffffff;
    }
    .btn-read-help {
        background-color: #00b074;
        color: #ffffff;
        border: none;
        height: 34px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        padding: 0 14px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.2s;
    }
    .btn-read-help:hover {
        background-color: #009663;
        color: #ffffff;
    }
    .table-notifications {
        margin-bottom: 0;
    }
    .table-notifications thead th {
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        padding: 12px 18px;
        background-color: #ffffff;
        border-bottom: 1px solid #e2e8f0;
    }
    .table-notifications tbody td {
        padding: 16px 18px;
        vertical-align: top;
        border-bottom: 1px solid #f1f5f9;
    }
    .date-main {
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .date-sub {
        font-size: 11px;
        color: #64748b;
    }
    .msg-title {
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 4px;
        text-transform: uppercase;
    }
    .msg-body {
        font-size: 12.5px;
        color: #475569;
        line-height: 1.5;
        white-space: pre-line;
    }
    .recipient-text {
        font-size: 12px;
        color: #475569;
        line-height: 1.4;
    }
    .btn-round-delete {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background-color: #d9534f;
        color: #ffffff;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        font-size: 13px;
    }
    .btn-round-delete:hover {
        background-color: #c9302c;
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(217, 83, 79, 0.4);
    }
    .btn-send-now-direct {
        background-color: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
        border-radius: 5px;
        padding: 4px 10px;
        font-size: 11px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.2s;
    }
    .btn-send-now-direct:hover {
        background-color: #059669;
        color: #ffffff;
    }
    .modal-col-title {
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 14px;
    }
    .form-control-custom {
        font-size: 13px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        padding: 7px 12px;
        color: #1e293b;
    }
    .form-control-custom:focus {
        border-color: #00b074;
        box-shadow: 0 0 0 2px rgba(0, 176, 116, 0.15);
        outline: none;
    }
    .emp-checkbox-list {
        max-height: 180px;
        overflow-y: auto;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 8px 12px;
        background: #f8fafc;
    }
    .emp-checkbox-item {
        padding: 5px 0;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .emp-checkbox-item:last-child {
        border-bottom: none;
    }
</style>

<div class="notification-page">

    <!-- Top Header matching screenshot -->
    <div class="d-flex align-items-start justify-content-between mb-3">
        <div>
            <ol class="breadcrumb m-0 mb-1 fs-12">
                <li class="breadcrumb-item text-muted">HR Management</li>
                <li class="breadcrumb-item active text-muted">Notifications</li>
            </ol>
            <h4 class="fw-bold mb-1" style="color: #0f172a; font-size: 20px;">Notifications</h4>
            <p class="text-muted mb-0 fs-13">Send notifications to one or more employees on e-mail or mobile</p>
        </div>
        
        <div class="d-flex gap-2">
            <button type="button" class="btn-new-notification shadow-none" data-bs-toggle="modal" data-bs-target="#newNotificationModal">
                <i class="ri-add-line fs-16"></i> New Notification
            </button>
            <button type="button" class="btn-read-help shadow-none" data-bs-toggle="modal" data-bs-target="#helpModal">
                <i class="ri-question-line fs-15"></i> Read Help
            </button>
        </div>
    </div>

    <!-- Main Card Body matching screenshot -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-notifications align-top">
                    <thead>
                        <tr>
                            <th style="width: 20%;">RELEASE DATE</th>
                            <th style="width: 50%;">MESSAGE</th>
                            <th style="width: 20%;">RECIPIENTS</th>
                            <th style="width: 10%; text-align: right;">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($notifications as $n)
                            @php
                                $details = json_decode($n->sent_to_details, true);
                                $line1 = $details['line1'] ?? ($details['text'] ?? 'All Locations');
                                $line2 = $details['line2'] ?? 'All Departments';
                                $isScheduled = ($n->status === 'scheduled');
                            @endphp
                            <tr>
                                <!-- Release Date Column with Send Now / Scheduled state -->
                                <td>
                                    @if($isScheduled)
                                        <div class="d-flex align-items-center gap-1 mb-1">
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 fs-11 fw-semibold">
                                                <i class="ri-time-line"></i> Scheduled
                                            </span>
                                        </div>
                                        <div class="date-main text-primary">
                                            {{ \Carbon\Carbon::parse($n->send_date)->format('d-M-Y') }}
                                            @if($n->send_time)
                                                <span class="fs-12 text-muted fw-normal">at {{ \Carbon\Carbon::parse($n->send_time)->format('h:i A') }}</span>
                                            @endif
                                        </div>
                                        <div class="date-sub">Created On: {{ $n->created_at->format('d-M-Y') }}</div>
                                    @else
                                        <div class="date-main">
                                            {{ $n->send_date ? \Carbon\Carbon::parse($n->send_date)->format('d-M-Y') : $n->created_at->format('d-M-Y') }}
                                        </div>
                                        <div class="date-sub">Created On: {{ $n->created_at->format('d-M-Y') }}</div>
                                    @endif
                                </td>

                                <!-- Message Column -->
                                <td>
                                    <div class="msg-title">{{ $n->subject }}</div>
                                    <div class="msg-body">{!! nl2br(e($n->message)) !!}</div>
                                    @if($n->attachment_path)
                                        <div class="mt-2">
                                            <a href="{{ asset('storage/' . $n->attachment_path) }}" target="_blank" class="badge bg-light text-primary border py-1 px-2 text-decoration-none">
                                                <i class="ri-attachment-line"></i> View Attachment
                                            </a>
                                        </div>
                                    @endif
                                </td>

                                <!-- Recipients Column -->
                                <td>
                                    <div class="recipient-text fw-medium text-dark">{{ $line1 }}</div>
                                    @if(!empty($line2))
                                        <div class="recipient-text text-muted">{{ $line2 }}</div>
                                    @endif
                                </td>

                                <!-- Actions Column -->
                                <td style="text-align: right;">
                                    <div class="d-flex align-items-center justify-content-end gap-1">
                                        @if($isScheduled)
                                            <!-- Send Now Action for Scheduled Notification -->
                                            <form action="{{ route('hr.notifications.sendNow', $n->id) }}" method="POST" onsubmit="return confirm('Send this scheduled notification immediately to all target employees?');" class="d-inline-block">
                                                @csrf
                                                <button type="submit" class="btn-send-now-direct shadow-none" title="Release & Send Now Immediately">
                                                    <i class="ri-send-plane-fill"></i> Send Now
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Delete Action matching screenshot round button -->
                                        <form action="{{ route('hr.notifications.destroy', $n->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this notification?');" class="d-inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-round-delete shadow-none" title="Delete Notification">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted fst-italic fs-13">
                                    No notifications sent yet. Click "New Notification" to compose one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- ================= SEND NOTIFICATION MODAL ================= -->
<!-- Matching Runtime HRMS Screenshot Exactly -->
<div class="modal fade" id="newNotificationModal" tabindex="-1" aria-labelledby="newNotificationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 760px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 8px;">
            
            <!-- Modal Header -->
            <div class="modal-header border-0 px-4 pt-3 pb-1 d-flex justify-content-between align-items-center">
                <h5 class="modal-title fs-15 fw-bold text-dark" id="newNotificationModalLabel">Send Notification</h5>
                <button type="button" class="btn-close shadow-none fs-12" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('hr.notifications.store') }}" method="POST" enctype="multipart/form-data" id="notificationForm">
                @csrf
                <div class="modal-body px-4 py-2">
                    <div class="row gx-4">
                        
                        <!-- Left Column: Compose Message -->
                        <div class="col-md-6 border-end pe-md-4">
                            <div class="modal-col-title fw-bold text-dark mb-3" style="font-size: 13px;">Compose Message</div>
                            
                            <div class="mb-3">
                                <label class="form-label fs-12 text-secondary mb-1">Subject <span class="text-danger">*</span></label>
                                <input type="text" name="subject" class="form-control form-control-custom shadow-none w-100" required autocomplete="off">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fs-12 text-secondary mb-1">Message <span class="text-danger">*</span></label>
                                <textarea name="message" rows="5" class="form-control form-control-custom shadow-none w-100" required></textarea>
                            </div>

                            <div class="mb-1">
                                <label class="form-label fs-12 text-secondary mb-1">Attachment (Optional)</label>
                                <input type="file" name="attachment" class="form-control form-control-custom shadow-none" accept=".doc,.docx,.xls,.xlsx,.pdf,.jpg,.jpeg,.png">
                            </div>
                            <div class="text-muted fs-11 mt-1" style="line-height: 1.4;">
                                Maximum Size: 5 MB<br>
                                File Types: .doc, .docx, .xls, .xlsx, .pdf, .jpg, .png
                            </div>
                        </div>

                        <!-- Right Column: Select Recipients & Scheduling -->
                        <div class="col-md-6 ps-md-4">
                            <div class="modal-col-title fw-bold text-dark mb-3" style="font-size: 13px;">Select Recipients</div>

                            <!-- Single vs Multiple Radio buttons matching screenshot -->
                            <div class="d-flex align-items-center gap-4 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input shadow-none" type="radio" name="sent_to_type" id="recSingle" value="single">
                                    <label class="form-check-label fs-13 text-dark cursor-pointer" for="recSingle">Single</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input shadow-none" type="radio" name="sent_to_type" id="recMultiple" value="multiple" checked>
                                    <label class="form-check-label fs-13 text-dark cursor-pointer" for="recMultiple">Multiple</label>
                                </div>
                            </div>

                            <!-- Multiple Recipients Box: 4 Stacked Cascading Dropdowns Matching Screenshot -->
                            <div id="multipleRecipientsBox">
                                <!-- Business Unit -->
                                <div class="mb-2">
                                    <label class="form-label fs-12 text-secondary mb-1">Business Unit</label>
                                    <select name="business_unit_id" id="filterBusinessUnit" class="form-select form-control-custom shadow-none">
                                        <option value="">All Business Units</option>
                                        @foreach($businessUnits as $bu)
                                            <option value="{{ $bu->id }}">{{ $bu->unit_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Location -->
                                <div class="mb-2">
                                    <label class="form-label fs-12 text-secondary mb-1">Location</label>
                                    <select name="location_id" id="filterLocation" class="form-select form-control-custom shadow-none">
                                        <option value="">All Locations</option>
                                        @foreach($locations as $loc)
                                            <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Cost Center -->
                                <div class="mb-2">
                                    <label class="form-label fs-12 text-secondary mb-1">Cost Center</label>
                                    <select name="cost_center_id" id="filterCostCenter" class="form-select form-control-custom shadow-none">
                                        <option value="">All Cost Centers</option>
                                        @foreach($costCenters as $cc)
                                            <option value="{{ $cc->id }}">{{ $cc->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Department -->
                                <div class="mb-2">
                                    <label class="form-label fs-12 text-secondary mb-1">Department</label>
                                    <select name="department_id" id="filterDepartment" class="form-select form-control-custom shadow-none">
                                        <option value="">All Departments</option>
                                        @foreach($departments as $dept)
                                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Live Recipient Counter Indicator -->
                                <div class="d-flex align-items-center justify-content-between px-2 py-1 bg-light rounded border mt-2 mb-2" id="liveCounterBox">
                                    <span class="fs-11 text-muted"><i class="ri-user-search-line me-1"></i> Target Audience:</span>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 fs-11 fw-semibold" id="matchingRecipientsBadge">
                                        <span id="matchingRecipientsCount">{{ $employees->count() }}</span> Active Employees
                                    </span>
                                </div>
                            </div>

                            <!-- Single Recipient Box (Shown when Single is selected) -->
                            <div id="singleRecipientBox" style="display: none;" class="mb-3">
                                <label class="form-label fs-12 text-secondary mb-1">Select Employee <span class="text-danger">*</span></label>
                                <select name="employee_id" id="singleEmployeeSelect" class="form-select form-control-custom shadow-none">
                                    <option value="">-- Choose Employee --</option>
                                    @foreach($employees as $emp)
                                        <option value="{{ $emp->id }}">
                                            {{ $emp->first_name }} {{ $emp->last_name }} ({{ $emp->employee_code }}) {{ $emp->department ? '• ' . $emp->department : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="text-muted fs-11 mt-1">Notification will be sent privately to this employee.</div>
                            </div>

                            <!-- Send Timing Options (Send Now vs Send Later) matching screenshot -->
                            <div class="pt-2">
                                <div class="d-flex align-items-center gap-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input shadow-none" type="radio" name="send_type" id="sendNow" value="now">
                                        <label class="form-check-label fs-13 text-dark cursor-pointer" for="sendNow">Send Now</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input shadow-none" type="radio" name="send_type" id="sendLater" value="later" checked>
                                        <label class="form-check-label fs-13 text-dark cursor-pointer" for="sendLater">Send Later</label>
                                    </div>
                                </div>

                                <!-- Schedule Date & Time Row matching screenshot -->
                                <div id="sendLaterBox" class="mt-2">
                                    <div class="row g-2 align-items-center">
                                        <div class="col-6">
                                            <input type="date" name="send_date" id="sendDateInput" class="form-control form-control-custom shadow-none" value="{{ date('Y-m-d') }}">
                                        </div>
                                        <div class="col-3">
                                            <select name="send_hour" id="sendHourSelect" class="form-select form-control-custom shadow-none">
                                                @for($h = 0; $h <= 23; $h++)
                                                    @php $val = sprintf('%02d', $h); @endphp
                                                    <option value="{{ $val }}" {{ $val == '00' ? 'selected' : '' }}>{{ $val }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                        <div class="col-3">
                                            <select name="send_minute" id="sendMinuteSelect" class="form-select form-control-custom shadow-none">
                                                @for($m = 0; $m <= 55; $m += 5)
                                                    @php $val = sprintf('%02d', $m); @endphp
                                                    <option value="{{ $val }}" {{ $val == '00' ? 'selected' : '' }}>{{ $val }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>
                                    <div class="fs-12 mt-2 d-flex align-items-center gap-1" style="color: #64748b;">
                                        <i class="ri-information-line fs-14" style="color: #6f42c1;"></i>
                                        <span>Enter time in 24-Hour IST</span>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

                <!-- Modal Footer matching screenshot -->
                <div class="modal-footer border-0 px-4 pb-4 pt-1 d-flex justify-content-end align-items-center gap-3">
                    <button type="button" class="btn p-0 shadow-none border-0" data-bs-dismiss="modal" style="color: #dc2626; font-size: 13px; font-weight: 500; background: transparent;">Close</button>
                    <button type="submit" class="btn shadow-none" style="background-color: #c93b2b; color: #ffffff; border: none; border-radius: 6px; font-size: 13px; font-weight: 500; padding: 6px 22px;">Send</button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- ================= READ HELP MODAL ================= -->
<div class="modal fade" id="helpModal" tabindex="-1" aria-labelledby="helpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-bottom">
                <h5 class="modal-title fs-15 fw-bold" id="helpModalLabel">
                    <i class="ri-book-open-line text-success me-1"></i> HR Notifications Help Guide
                </h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body fs-13 text-secondary p-4">
                <h6 class="fw-bold text-dark mb-2">What is HR Notifications?</h6>
                <p>HR Notifications allows HR managers and administrators to broadcast announcements, circulars, policy changes, and urgent alerts directly to employees on their registered mobile app and web portal.</p>

                <h6 class="fw-bold text-dark mt-3 mb-2">Delivery Scopes:</h6>
                <ul class="ps-3 mb-3">
                    <li><strong>Single:</strong> Send a direct private notification to a specific employee.</li>
                    <li><strong>Multiple &rarr; Business Unit:</strong> Target employees across an entire business division or workshop.</li>
                    <li><strong>Multiple &rarr; Location:</strong> Target staff working at a specific branch or location (e.g. Indore Workshop, Rau, Dhar, Khargone).</li>
                    <li><strong>Multiple &rarr; Cost Center:</strong> Target employees assigned to a specific cost center.</li>
                    <li><strong>Multiple &rarr; Department:</strong> Target staff in a specific department (e.g. Service, Sales, Accounts, HR).</li>
                </ul>

                <h6 class="fw-bold text-dark mt-3 mb-2">Send Now vs Send Later:</h6>
                <p class="mb-0"><strong>Send Now</strong> delivers instantly to mobile devices. <strong>Send Later</strong> schedules the notification for a future date and time; scheduled items can also be released on-demand anytime using the <em>Send Now</em> action button.</p>
            </div>
            <div class="modal-footer border-top bg-light">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const recSingle = document.getElementById('recSingle');
    const recMultiple = document.getElementById('recMultiple');
    const singleRecipientBox = document.getElementById('singleRecipientBox');
    const multipleRecipientsBox = document.getElementById('multipleRecipientsBox');
    const singleEmployeeSelect = document.getElementById('singleEmployeeSelect');

    const sendNow = document.getElementById('sendNow');
    const sendLater = document.getElementById('sendLater');
    const sendLaterBox = document.getElementById('sendLaterBox');

    const filterBU = document.getElementById('filterBusinessUnit');
    const filterLoc = document.getElementById('filterLocation');
    const filterCC = document.getElementById('filterCostCenter');
    const filterDept = document.getElementById('filterDepartment');
    const counterBadge = document.getElementById('matchingRecipientsCount');

    // 1. Recipient Toggle (Single vs Multiple)
    function updateRecipientType() {
        if (recSingle && recSingle.checked) {
            singleRecipientBox.style.display = 'block';
            multipleRecipientsBox.style.display = 'none';
            if (singleEmployeeSelect) singleEmployeeSelect.required = true;
        } else {
            singleRecipientBox.style.display = 'none';
            multipleRecipientsBox.style.display = 'block';
            if (singleEmployeeSelect) singleEmployeeSelect.required = false;
        }
    }
    if (recSingle) recSingle.addEventListener('change', updateRecipientType);
    if (recMultiple) recMultiple.addEventListener('change', updateRecipientType);

    // 2. Schedule Timing Toggle (Send Now vs Send Later)
    function updateScheduleType() {
        if (sendLater && sendLater.checked) {
            sendLaterBox.style.display = 'block';
        } else {
            sendLaterBox.style.display = 'none';
        }
    }
    if (sendNow) sendNow.addEventListener('change', updateScheduleType);
    if (sendLater) sendLater.addEventListener('change', updateScheduleType);

    // 3. Dynamic Filter Options & Live Recipient Counter via AJAX
    function fetchFilterUpdates(triggeredByBU = false) {
        if (!filterBU || !filterLoc || !filterCC || !filterDept) return;

        const buVal = filterBU.value;
        const locVal = filterLoc.value;
        const ccVal = filterCC.value;
        const deptVal = filterDept.value;

        const params = new URLSearchParams({
            business_unit_id: buVal,
            location_id: locVal,
            cost_center_id: ccVal,
            department_id: deptVal
        });

        if (counterBadge) {
            counterBadge.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" style="width: 10px; height: 10px;"></span>';
        }

        fetch(`{{ route('hr.notifications.filter-options') }}?${params.toString()}`)
            .then(res => res.json())
            .then(data => {
                if (data.status) {
                    // If Business Unit changed, refresh cascading dropdowns
                    if (triggeredByBU) {
                        // Locations
                        const currentLoc = filterLoc.value;
                        filterLoc.innerHTML = '<option value="">All Locations</option>';
                        (data.locations || []).forEach(item => {
                            const opt = document.createElement('option');
                            opt.value = item.id;
                            opt.textContent = item.name;
                            if (item.id == currentLoc) opt.selected = true;
                            filterLoc.appendChild(opt);
                        });

                        // Cost Centers
                        const currentCC = filterCC.value;
                        filterCC.innerHTML = '<option value="">All Cost Centers</option>';
                        (data.cost_centers || []).forEach(item => {
                            const opt = document.createElement('option');
                            opt.value = item.id;
                            opt.textContent = item.name;
                            if (item.id == currentCC) opt.selected = true;
                            filterCC.appendChild(opt);
                        });

                        // Departments
                        const currentDept = filterDept.value;
                        filterDept.innerHTML = '<option value="">All Departments</option>';
                        (data.departments || []).forEach(item => {
                            const opt = document.createElement('option');
                            opt.value = item.id;
                            opt.textContent = item.name;
                            if (item.id == currentDept) opt.selected = true;
                            filterDept.appendChild(opt);
                        });
                    }

                    // Update live matching active recipient count
                    if (counterBadge) {
                        counterBadge.textContent = data.recipient_count;
                    }
                }
            })
            .catch(err => {
                console.error("Filter fetch error:", err);
                if (counterBadge) counterBadge.textContent = '...';
            });
    }

    if (filterBU) filterBU.addEventListener('change', () => fetchFilterUpdates(true));
    if (filterLoc) filterLoc.addEventListener('change', () => fetchFilterUpdates(false));
    if (filterCC) filterCC.addEventListener('change', () => fetchFilterUpdates(false));
    if (filterDept) filterDept.addEventListener('change', () => fetchFilterUpdates(false));

    // Initial count update
    fetchFilterUpdates(false);
});
</script>

@endsection
