@extends('layouts.app')

@section('title')
    Calendar &amp; Meeting Scheduler
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Events &amp; Meetings @endslot
    @slot('title') Interactive Calendar &amp; Meeting Scheduler @endslot
@endcomponent

<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="row">
    <div class="col-xl-3">
        <div class="card card-h-100 border-0 shadow-sm" style="max-height: 100vh; overflow-y: auto; border-radius: 14px;">
            <div class="card-body">
                @if($canManageCalendar)
                <button class="btn btn-primary w-100 mb-2" id="btn-new-event">
                    <i class="ri-add-line me-1"></i> Schedule Meeting / Event
                </button>
                @endif
                <a href="{{ route('meetings.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                    <i class="ri-list-check-2 me-1"></i> View All Meetings &amp; MOM List
                </a>
            </div>

            <div class="px-3">
                <h6 class="mb-1 fw-bold">Upcoming Events &amp; Meetings</h6>
                <p class="text-muted small mb-2">Automatic reminders fire before start time</p>
                <div class="pe-2 me-n1 mb-3" style="max-height: 300px; overflow-y: auto;">
                    <div id="upcoming-event-list"></div>
                </div>
            </div>

            <div class="px-3">
                <h6 class="mb-1 text-danger fw-bold">Cancelled / Overdue Meetings</h6>
                <p class="text-muted small mb-2">Missed or cancelled items</p>
                <div class="pe-2 me-n1 mb-3" style="max-height: 260px; overflow-y: auto;">
                    <div id="missing-cancel-event-list"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-9">
        <div class="card card-h-100 border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-body">
                <div id="calendar"></div>
            </div>
        </div>
    </div>
</div>

{{-- ================= SCHEDULE / EDIT MEETING MODAL ================= --}}
<div class="modal fade" id="event-modal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0">
            <div class="modal-header p-3 bg-info-subtle">
                <h5 class="modal-title fw-bold" id="modal-title"><i class="ri-calendar-event-line me-1"></i> Schedule Event / Meeting</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body p-4">
                <form id="form-event" novalidate>
                    <input type="hidden" id="eventid" name="eventid" />
                    <input type="hidden" id="category_type" name="category_type" />

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Category Type <span class="text-danger">*</span></label>
                            <select class="form-select" id="event-type" required>
                                <option value="">Select type</option>
                                <option value="project_meeting">Project Meeting</option>
                                <option value="meeting">General Meeting</option>
                                <option value="lead_meeting">Lead Meeting</option>
                                <option value="event">Company Event</option>
                            </select>
                        </div>

                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Discussion Type</label>
                            <select class="form-select" id="discussion-type">
                                <option value="employee_discussion">👥 Employee-to-Employee / Team Discussion</option>
                                <option value="client_discussion">🤝 Client Discussion (Client Meeting)</option>
                                <option value="general">General / Event</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Color Tag</label>
                            <select class="form-select" id="event-category" required>
                                <option value="primary">Purple</option>
                                <option value="success">Green</option>
                                <option value="info">Blue</option>
                                <option value="warning">Yellow</option>
                                <option value="dark">Dark</option>
                            </select>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label fw-semibold" id="label-title">Meeting Agenda / Title <span class="text-danger">*</span></label>
                            <input class="form-control" type="text" id="event-title" placeholder="e.g., Weekly Client Review / Sprint Planning" required />
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Auto Reminder</label>
                            <select class="form-select" id="reminder-minutes">
                                <option value="15">15 Minutes Before</option>
                                <option value="30">30 Minutes Before</option>
                                <option value="60">1 Hour Before</option>
                                <option value="1440">1 Day Before</option>
                            </select>
                        </div>

                        <div class="col-md-6" id="project-select-group">
                            <label class="form-label fw-semibold">Link to Project (Shows MOM in Project)</label>
                            <select id="meeting-project" class="form-select">
                                <option value="">-- Not linked to a project --</option>
                                @foreach($accessibleProjects as $projOpt)
                                    <option value="{{ $projOpt->id }}"
                                        data-client-id="{{ $projOpt->client_id ?? '' }}"
                                        data-client-name="{{ $projOpt->client->name ?? '' }}"
                                        data-member-ids="{{ $projOpt->members->pluck('id')->implode(',') }}"
                                        data-member-names="{{ $projOpt->members->pluck('name')->implode(', ') }}"
                                        {{ (int)$preselectProject === (int)$projOpt->id ? 'selected' : '' }}>
                                        {{ $projOpt->project_name }}@if($projOpt->client) (Client: {{ $projOpt->client->name }})@endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 d-flex align-items-end pb-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="meeting-visible-client">
                                <label class="form-check-label small fw-semibold" for="meeting-visible-client">
                                    Visible to Client (for Client Discussions)
                                </label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold" id="label-date">Date <span class="text-danger">*</span></label>
                            <input type="date" id="event-start-date" class="form-control" required />
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Start Time <span class="text-danger">*</span></label>
                            <input type="time" id="timepicker1" class="form-control" required />
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">End Time <span class="text-danger">*</span></label>
                            <input type="time" id="timepicker2" class="form-control" required />
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Location / Meeting Link (Meet / Zoom)</label>
                            <input type="text" id="event-location" class="form-control" placeholder="Conference Room / Google Meet URL" />
                        </div>

                        <div class="col-md-6 d-none" id="user-select-status">
                            <label class="form-label fw-semibold">Status</label>
                            <select id="meeting-status" class="form-select">
                                <option value="pending">Pending</option>
                                <option value="completed">Completed</option>
                                <option value="on_hold">On Hold</option>
                                <option value="cancel">Cancel</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Agenda / Notes</label>
                            <textarea id="event-description" class="form-control" rows="2"></textarea>
                        </div>

                        <div class="col-12 d-none" id="user-select-group">
                            <label class="form-label fw-semibold">Participants (Select Multiple Employees / Clients)</label>
                            <select id="meeting-users" class="form-control" multiple></select>
                            <div class="alert alert-light border py-2 px-3 mt-2 mb-0 small text-muted" id="autoMailPreviewBox">
                                <i class="ri-mail-send-line text-primary me-1"></i>
                                <strong>Auto Email &amp; Reminder Recipients:</strong> Admin + Creator (You) + Selected Participants
                            </div>
                        </div>

                        <div class="col-md-6 d-none" id="user-select-lead">
                            <label class="form-label fw-semibold">Lead</label>
                            <select id="meeting-lead" class="form-select"></select>
                        </div>

                        <div class="col-md-6 d-none" id="lead-email-field">
                            <label class="form-label fw-semibold">Client Email</label>
                            <input type="email" id="lead-email" class="form-control" placeholder="Enter client email">
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 pt-3 border-top">
                        <div>
                            <button type="button" class="btn btn-outline-primary btn-sm d-none" id="btn-open-calendar-mom">
                                <i class="ri-file-text-line me-1"></i> Manage Meeting Moments (MOM)
                            </button>
                        </div>
                        <div class="hstack gap-2">
                            <button type="button" class="btn btn-soft-danger d-none" id="btn-delete-event">Delete</button>
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            @if($canManageCalendar)
                            <button type="submit" class="btn btn-success" id="btn-save-event"><i class="ri-save-line me-1"></i> Save Schedule</button>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ================= MEETING MOMENTS (MOM) MODAL (SHARED ON CALENDAR) ================= --}}
<div class="modal fade" id="momModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="momForm" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header bg-primary-subtle">
                <div>
                    <h5 class="modal-title fw-bold mb-0"><i class="ri-file-text-line text-primary me-1"></i> Meeting Moments (MOM)</h5>
                    <small class="text-muted" id="momModalSubtitle"></small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-12">
                    <div class="p-2 px-3 bg-light rounded border small d-flex flex-wrap gap-3" id="momMetaBar"></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Discussion Type</label>
                    <select name="discussion_type" id="mom_discussion_type" class="form-select">
                        <option value="client_discussion">🤝 Client Discussion (Client-to-Client / Client Meeting)</option>
                        <option value="employee_discussion">👥 Employee Discussion (Employee-to-Employee / Team)</option>
                        <option value="general">General / Company Event</option>
                    </select>
                </div>
                <div class="col-md-6 d-flex flex-column justify-content-end">
                    <div class="form-check form-switch mb-1">
                        <input class="form-check-input" type="checkbox" name="visible_to_client" value="1" id="mom_visible_client">
                        <label class="form-check-label small fw-semibold" for="mom_visible_client">Visible to Client in Project Portal</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="mark_completed" value="1" id="mom_mark_completed" checked>
                        <label class="form-check-label small fw-semibold" for="mom_mark_completed">Mark Meeting as Completed</label>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Meeting Moments — What Was Discussed <span class="text-danger">*</span></label>
                    <textarea name="meeting_minutes" id="mom_minutes" class="form-control" rows="5" placeholder="Record what was discussed..." required></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Action Items &amp; Next Steps</label>
                    <textarea name="action_items" id="mom_actions" class="form-control" rows="3" placeholder="Next action items &amp; owners..."></textarea>
                </div>
                <div class="col-12" id="momAttachExistingBox" style="display:none;"></div>
                <div class="col-12" id="momAttachInputBox">
                    <label class="form-label fw-semibold">Attach MOM Document / Notes / Screenshot (Optional)</label>
                    <input type="file" name="attachment" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.txt,.xls,.xlsx,.zip">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary" id="momSaveBtn"><i class="ri-save-line me-1"></i> Save Meeting Moments</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('script')
<script>
window.MEETING_CONFIG = {
    canManageCalendar: {{ $canManageCalendar ? 'true' : 'false' }},
    canViewMinutes: {{ $canViewMinutes ? 'true' : 'false' }},
    canManageMinutes: {{ $canManageMinutes ? 'true' : 'false' }},
    preselectProject: {{ (int)$preselectProject }}
};
</script>
<script src="{{ asset('assets/js/meeting.js') }}"></script>
@endsection
