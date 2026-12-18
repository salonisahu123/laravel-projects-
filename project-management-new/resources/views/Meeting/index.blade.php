@extends('layouts.app')
@section('title') Event / Meeting List & Moments @endsection

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Events/Meetings @endslot
    @slot('title') Event / Meeting List &amp; Moments (MOM) @endslot
@endcomponent

<div class="row">
    <div class="col-xl-12">
        <div class="card border-0 shadow-sm" style="border-radius:14px;">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                <div>
                    <h5 class="card-title mb-0 fw-bold"><i class="ri-calendar-event-line text-primary me-1"></i> Event / Meeting Schedule &amp; Moments (MOM)</h5>
                    <small class="text-muted">Manage scheduled meetings, automatic reminders, Client vs Employee discussions &amp; post-meeting MOM records.</small>
                </div>
                <div class="d-flex gap-2">
                    @if($canManageCalendar)
                     <a href="{{ route('meetings.create') }}" class="btn btn-primary btn-sm">
                         <i class="ri-calendar-todo-line me-1"></i> Open Calendar &amp; Schedule
                     </a>
                    @endif
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered dt-responsive nowrap table-striped align-middle" id="event-table" style="width:100%">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Action</th>
                                <th>Title</th>
                                <th>Project</th>
                                <th>Discussion Type</th>
                                <th>Category</th>
                                <th>Date</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Attendees</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ================= MEETING MOMENTS (MOM) MODAL ================= --}}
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
                    <textarea name="meeting_minutes" id="mom_minutes" class="form-control" rows="5" placeholder="Record key discussion points, client requirements, feedback or internal decisions..." required></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Action Items &amp; Next Steps</label>
                    <textarea name="action_items" id="mom_actions" class="form-control" rows="3" placeholder="Who will do what next &amp; target dates..."></textarea>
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
@include('Meeting.partials.script')
<script src="{{ asset('assets/js/meeting.js') }}"></script>
@endsection
