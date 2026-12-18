$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// ================= DELETE MEETING =================
$(document).on('click', '.sa-warning', function () {
    var id = $(this).data('id');
    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, delete it!",
        cancelButtonText: "No, cancel!"
    }).then((result) => {
        if (result.isConfirmed) {
            $('#delete-form-' + id).submit();
        }
    });
});

// ================= SHARED MEETING MOMENTS (MOM) MODAL LOADER =================
function openMomModal(meetingId) {
    if (!meetingId) return;
    $('#momForm').attr('action', '/meetings/' + meetingId + '/minutes');
    $('#momModalSubtitle').text('Loading meeting details...');
    $('#momMetaBar').html('<span class="text-muted">Loading...</span>');
    $('#momAttachExistingBox').hide().empty();

    $.get('/meetings/' + meetingId + '/minutes', function (res) {
        if (!res || !res.success || !res.meeting) {
            Swal.fire('Error', 'Unable to load meeting moments.', 'error');
            return;
        }
        const m = res.meeting;
        const canEdit = !!res.can_edit;

        $('#momModalSubtitle').text(m.title + (m.project_name ? (' • Project: ' + m.project_name) : ''));
        $('#momMetaBar').html(`
            <span><strong>Date:</strong> ${m.event_date} (${m.time_range})</span>
            <span><strong>Status:</strong> <span class="badge bg-info text-dark">${String(m.status || 'pending').toUpperCase()}</span></span>
            <span><strong>Attendees:</strong> ${m.attendees || '-'}</span>
            ${m.minutes_updated_by ? `<span><strong>Last Updated:</strong> ${m.minutes_updated_by} (${m.minutes_updated_at || ''})</span>` : ''}
        `);

        $('#mom_discussion_type').val(m.discussion_type || 'general').prop('disabled', !canEdit);
        $('#mom_visible_client').prop('checked', !!m.visible_to_client).prop('disabled', !canEdit);
        $('#mom_mark_completed').prop('checked', m.status !== 'completed').prop('disabled', !canEdit);
        $('#mom_minutes').val(m.meeting_minutes || '').prop('readonly', !canEdit);
        $('#mom_actions').val(m.action_items || '').prop('readonly', !canEdit);

        if (m.minutes_attachment_url) {
            $('#momAttachExistingBox').show().html(`
                <div class="p-2 px-3 bg-light rounded border d-flex justify-content-between align-items-center small">
                    <span><i class="ri-attachment-2 text-primary me-1"></i> <strong>Attached MOM File:</strong> ${m.minutes_attachment_name || 'Document'}</span>
                    <a href="${m.minutes_attachment_url}" target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2">View File</a>
                </div>
            `);
        }

        if (canEdit) {
            $('#momAttachInputBox').show();
            $('#momSaveBtn').show();
        } else {
            $('#momAttachInputBox').hide();
            $('#momSaveBtn').hide();
        }

        bootstrap.Modal.getOrCreateInstance(document.getElementById('momModal')).show();
    }).fail(function (xhr) {
        const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Not authorized to view meeting moments.';
        Swal.fire('Restricted', msg, 'warning');
    });
}

$(document).on('click', '.open-mom-btn', function () {
    openMomModal($(this).data('id'));
});

$(document).on('submit', '#momForm', function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    const url = $(this).attr('action');
    $('#momSaveBtn').prop('disabled', true);

    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function (res) {
            const inst = bootstrap.Modal.getInstance(document.getElementById('momModal'));
            if (inst) inst.hide();
            Swal.fire('Saved!', (res && res.message) ? res.message : 'Meeting Moments saved successfully!', 'success');
            if ($('#event-table').length && $.fn.DataTable.isDataTable('#event-table')) {
                $('#event-table').DataTable().ajax.reload(null, false);
            }
            if (typeof window._reloadMeetingCalendar === 'function') {
                window._reloadMeetingCalendar();
            }
        },
        error: function (xhr) {
            const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to save Meeting Moments.';
            Swal.fire('Error', msg, 'error');
        },
        complete: function () {
            $('#momSaveBtn').prop('disabled', false);
        }
    });
});

// ================= CHANGE MEETING STATUS (AUTO-PROMPTS FOR MOM ON COMPLETED!) =================
$(document).on('click', '.change-status', function () {
    var id = $(this).data('id');
    var status = $(this).data('status');

    Swal.fire({
        title: "Change status to " + status.replace('_', ' ') + "?",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Yes",
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/meetings/update-status/' + id,
                type: 'POST',
                data: { status: status },
                success: function (response) {
                    if ($('#event-table').length && $.fn.DataTable.isDataTable('#event-table')) {
                        $('#event-table').DataTable().ajax.reload(null, false);
                    }
                    if (response && response.prompt_mom) {
                        Swal.fire({
                            title: "Meeting Completed!",
                            text: "Would you like to add Meeting Moments (MOM) now?",
                            icon: "success",
                            showCancelButton: true,
                            confirmButtonText: "Add Meeting Moments (MOM)",
                            cancelButtonText: "Later"
                        }).then((momRes) => {
                            if (momRes.isConfirmed) {
                                openMomModal(id);
                            }
                        });
                    } else {
                        Swal.fire("Success", response.message, "success");
                    }
                },
                error: function () {
                    Swal.fire("Error", "Status could not be updated.", "error");
                }
            });
        }
    });
});

// ================= INTERACTIVE FULLCALENDAR =================
document.addEventListener('DOMContentLoaded', function () {
    const calEl = document.getElementById('calendar');
    if (!calEl) return;

    const cfg = window.MEETING_CONFIG || { canManageCalendar: true, preselectProject: 0 };
    let userChoices = null;
    let projectsLoaded = false;

    function loadProjectsDropdown(selectedProjectId = '') {
        if (projectsLoaded) {
            $('#meeting-project').val(selectedProjectId ? String(selectedProjectId) : '');
            return;
        }
        $.get('/meetings-projects-list', function (projects) {
            if (Array.isArray(projects) && projects.length) {
                let opts = '<option value="">-- Not linked to a project --</option>';
                projects.forEach(p => {
                    const cli = p.client ? ` (Client: ${p.client.name})` : '';
                    opts += `<option value="${p.id}">${p.project_name}${cli}</option>`;
                });
                $('#meeting-project').html(opts);
            }
            $('#meeting-project').val(selectedProjectId ? String(selectedProjectId) : '');
            projectsLoaded = true;
        });
    }
    if ($('#meeting-project option').length > 1) {
        projectsLoaded = true;
    } else {
        loadProjectsDropdown(cfg.preselectProject || '');
    }

    function populateUsersDropdown(selectedIds = []) {
        $.get('/users/list', function (data) {
            let options = '';
            (data || []).forEach(group => {
                options += `<optgroup label="${group.label}">`;
                (group.users || []).forEach(user => {
                    options += `<option value="${user.id}">${user.name}</option>`;
                });
                options += `</optgroup>`;
            });

            if (userChoices) {
                userChoices.destroy();
                userChoices = null;
            }
            $('#meeting-users').html(options);
            userChoices = new Choices('#meeting-users', { removeItemButton: true });

            if (selectedIds.length) {
                setTimeout(() => {
                    if (userChoices && typeof userChoices.setChoiceByValue === 'function') {
                        userChoices.setChoiceByValue(selectedIds.map(String));
                    }
                }, 120);
            }
        });
    }

    const calendar = new FullCalendar.Calendar(calEl, {
        selectable: !!cfg.canManageCalendar,
        editable: false,
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
        },
        events: '/meetings-data',

        dateClick: function (info) {
            if (!cfg.canManageCalendar) return;
            resetForm(info.dateStr);
        },

        eventClick: function (info) {
            let e = info.event;
            let p = e.extendedProps || {};

            $('#modal-title').html('<i class="ri-calendar-event-line me-1"></i> Edit / View Meeting');
            $('#eventid').val(e.id);
            $('#event-title').val(e.title);
            $('#event-start-date').val(e.startStr.split('T')[0]);
            $('#timepicker1').val(p.start_time || '');
            $('#timepicker2').val(p.end_time || '');
            $('#event-location').val(p.location || '');
            $('#event-description').val(p.description || '');
            $('#event-category').val(p.type || 'primary');
            $('#event-type').val(p.category_type || 'meeting');
            $('#category_type').val(p.category_type || 'meeting');
            $('#discussion-type').val(p.discussion_type || 'employee_discussion');
            $('#reminder-minutes').val(p.reminder_minutes || 15);
            $('#meeting-visible-client').prop('checked', !!p.visible_to_client);
            $('#meeting-status').val(p.meeting_status || 'pending');
            $('#lead-email').val(p.client_email || '');

            loadProjectsDropdown(p.project_id || '');

            if (p.category_type === 'event') {
                $('#user-select-lead, #lead-email-field, #user-select-group, #user-select-status').addClass('d-none');
            } else {
                $('#user-select-group, #user-select-status').removeClass('d-none');
                if (p.category_type === 'lead_meeting') {
                    $('#user-select-lead, #lead-email-field').removeClass('d-none');
                    $.get('/lead/list', function (leads) {
                        let leadOptions = '<option value="">Select Lead</option>';
                        (leads || []).forEach(lead => {
                            leadOptions += `<option value="${lead.id}">${lead.name || lead.company_name || ('Lead #' + lead.id)}</option>`;
                        });
                        $('#meeting-lead').html(leadOptions).val(p.lead_id || '');
                    });
                } else {
                    $('#user-select-lead, #lead-email-field').addClass('d-none');
                }
                const selectedAttendees = (p.attendees || []).map(u => String(u.id));
                populateUsersDropdown(selectedAttendees);
            }

            $('#btn-open-calendar-mom').removeClass('d-none').data('meeting-id', e.id);
            $('#btn-delete-event').toggleClass('d-none', !cfg.canManageCalendar);
            $('#event-modal').modal('show');
        }
    });

    calendar.render();

    window._reloadMeetingCalendar = function () {
        calendar.refetchEvents();
        loadUpcomingEvents();
    };

    function resetForm(date = '') {
        $('#form-event')[0].reset();
        $('#modal-title').html('<i class="ri-calendar-event-line me-1"></i> Schedule New Event / Meeting');
        $('#eventid').val('');
        $('#event-start-date').val(date || new Date().toISOString().split('T')[0]);
        $('#event-type').val(cfg.preselectProject ? 'project_meeting' : 'meeting').trigger('change');
        $('#event-category').val('primary');
        $('#reminder-minutes').val('15');
        $('#meeting-status').val('pending');
        $('#btn-open-calendar-mom').addClass('d-none');
        $('#btn-delete-event').addClass('d-none');
        loadProjectsDropdown(cfg.preselectProject || '');
        $('#event-modal').modal('show');
    }

    $('#btn-new-event').on('click', function () {
        resetForm();
    });

    $('#btn-open-calendar-mom').on('click', function () {
        const mid = $(this).data('meeting-id') || $('#eventid').val();
        $('#event-modal').modal('hide');
        setTimeout(() => openMomModal(mid), 250);
    });

    function updateAutoMailPreview(autoSelectParticipants = false) {
        const $opt = $('#meeting-project option:selected');
        const projId = $('#meeting-project').val();
        const discType = $('#discussion-type').val() || 'employee_discussion';
        const clientId = String($opt.data('client-id') || '').trim();
        const clientName = String($opt.data('client-name') || '').trim();
        const memberIdsRaw = String($opt.data('member-ids') || '').trim();
        const memberNames = String($opt.data('member-names') || '').trim();
        const memberIds = memberIdsRaw ? memberIdsRaw.split(',').filter(Boolean) : [];

        let parts = ['<strong>Admin</strong>', '<strong>Creator (You)</strong>'];
        let autoIdsToSelect = [];

        if (projId) {
            if (discType === 'client_discussion') {
                if (clientName) {
                    parts.push(`<strong>Project Client (${clientName})</strong>`);
                } else {
                    parts.push('<strong>Project Client</strong>');
                }
                if (clientId) autoIdsToSelect.push(clientId);
            } else if (discType === 'employee_discussion') {
                if (memberIds.length) {
                    parts.push(`<strong>Assigned Project Employees (${memberIds.length}: ${memberNames})</strong>`);
                    autoIdsToSelect = memberIds.slice();
                } else {
                    parts.push('<strong>Selected Multiple Employees</strong>');
                }
            }
        } else {
            if (discType === 'client_discussion') {
                parts.push('<strong>Selected Client / Participants</strong>');
            } else {
                parts.push('<strong>Selected Multiple Employees</strong>');
            }
        }

        parts.push('Any Extra Selected Participants');
        $('#autoMailPreviewBox').html(
            '<i class="ri-mail-send-line text-primary me-1"></i><strong>Auto Email &amp; Reminder Recipients:</strong> ' + parts.join(' + ')
        );

        if (autoSelectParticipants && autoIdsToSelect.length && userChoices && typeof userChoices.setChoiceByValue === 'function') {
            try {
                userChoices.removeActiveItems();
                userChoices.setChoiceByValue(autoIdsToSelect);
            } catch (e) {}
        }
    }

    $('#discussion-type').on('change', function () {
        if ($(this).val() === 'client_discussion') {
            $('#meeting-visible-client').prop('checked', true);
        } else {
            $('#meeting-visible-client').prop('checked', false);
        }
        updateAutoMailPreview(!$('#eventid').val());
    });

    $('#meeting-project').on('change', function () {
        updateAutoMailPreview(!$('#eventid').val());
    });

    $('#event-type').on('change', function () {
        let type = $(this).val();
        $('#category_type').val(type);

        if (type === 'meeting' || type === 'project_meeting' || type === 'lead_meeting') {
            $('#label-title').html('Meeting Agenda / Title <span class="text-danger">*</span>');
            $('#label-date').html('Meeting Date <span class="text-danger">*</span>');
            $('#user-select-group, #user-select-status').removeClass('d-none');

            if (type === 'lead_meeting') {
                $('#user-select-lead, #lead-email-field').removeClass('d-none');
                $.get('/lead/list', function (leads) {
                    let leadOptions = '<option value="">Select Lead</option>';
                    (leads || []).forEach(lead => {
                        leadOptions += `<option value="${lead.id}">${lead.name || lead.company_name || ('Lead #' + lead.id)}</option>`;
                    });
                    $('#meeting-lead').html(leadOptions);
                });
            } else {
                $('#user-select-lead, #lead-email-field').addClass('d-none');
                $('#meeting-lead').html('');
            }
            populateUsersDropdown([]);
        } else {
            $('#label-title').html('Event Name <span class="text-danger">*</span>');
            $('#label-date').html('Event Date <span class="text-danger">*</span>');
            $('#user-select-group, #user-select-status, #user-select-lead, #lead-email-field').addClass('d-none');
        }
    });

    function loadUpcomingEvents() {
        $.get('/meetings-data', function (data) {
            let now = new Date();
            let upcomingHtml = '';
            let missedCancelHtml = '';

            (data || []).forEach(event => {
                let p = event.extendedProps || {};
                let startTime = new Date(event.start);
                let status = (p.meeting_status || 'pending').toLowerCase();
                let categoryType = (p.category_type || 'meeting').toLowerCase();
                let alertColor = p.type || 'primary';
                let isPast = new Date(event.end) < now;
                let attendeesList = (p.attendees || []).map(a => a.name).join(', ') || 'None';
                let projTag = p.project_name ? `<div class="small text-primary fw-semibold mt-1"><i class="ri-folder-line"></i> ${p.project_name}</div>` : '';
                let discTag = p.discussion_type === 'client_discussion'
                    ? '<span class="badge bg-info text-dark" style="font-size:10px;">🤝 Client Discussion</span>'
                    : (p.discussion_type === 'employee_discussion' ? '<span class="badge bg-primary" style="font-size:10px;">👥 Team Discussion</span>' : '');

                const cardHtml = `
                    <div class="alert bg-${alertColor}-subtle border p-2 mb-2 small">
                        <div class="d-flex justify-content-between align-items-start gap-1">
                            <strong>${event.title}</strong>
                            ${discTag}
                        </div>
                        ${projTag}
                        <div class="text-muted mt-1" style="font-size:11px;">
                            <i class="ri-calendar-line"></i> ${startTime.toLocaleDateString()} • ${p.start_time || ''} - ${p.end_time || ''}
                        </div>
                        <div class="text-muted" style="font-size:11px;"><i class="ri-group-line"></i> ${attendeesList}</div>
                        <div class="mt-2 d-flex justify-content-between align-items-center">
                            <span class="badge bg-light text-dark border" style="font-size:10px;">${status.toUpperCase()}</span>
                            <button type="button" class="btn btn-xs btn-sm btn-outline-primary py-0 px-2 open-mom-btn" data-id="${event.id}" style="font-size:11px;">
                                <i class="ri-file-text-line"></i> ${p.has_minutes ? 'MOM ✓' : 'MOM'}
                            </button>
                        </div>
                    </div>`;

                if (categoryType === 'event') {
                    if (!isPast) upcomingHtml += cardHtml;
                } else {
                    if (status === 'completed') return;
                    if (status === 'cancel' || (status === 'pending' && isPast)) {
                        missedCancelHtml += cardHtml;
                    } else {
                        upcomingHtml += cardHtml;
                    }
                }
            });

            $('#upcoming-event-list').html(upcomingHtml || '<div class="alert alert-light border small text-muted">No upcoming events or meetings.</div>');
            $('#missing-cancel-event-list').html(missedCancelHtml || '<div class="alert alert-light border small text-muted">No missed or cancelled meetings.</div>');
        });
    }

    loadUpcomingEvents();

    // Auto-open schedule modal if navigated with ?project_id=X
    if (cfg.preselectProject && cfg.canManageCalendar) {
        setTimeout(() => resetForm(), 300);
    }

    $('#form-event').on('submit', function (e) {
        e.preventDefault();
        let id = $('#eventid').val();
        let method = id ? 'PUT' : 'POST';
        let url = id ? `/meetings/${id}` : '/meetings';

        $.ajax({
            url: url,
            method: method,
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                title: $('#event-title').val(),
                category_type: $('#event-type').val() || 'meeting',
                discussion_type: $('#discussion-type').val() || 'employee_discussion',
                type: $('#event-category').val() || 'primary',
                event_date: $('#event-start-date').val(),
                start_time: $('#timepicker1').val(),
                end_time: $('#timepicker2').val(),
                reminder_minutes: $('#reminder-minutes').val() || 15,
                location: $('#event-location').val(),
                description: $('#event-description').val(),
                users: $('#meeting-users').val() || [],
                status: $('#meeting-status').val() || 'pending',
                project_id: $('#meeting-project').val() || null,
                visible_to_client: $('#meeting-visible-client').is(':checked') ? 1 : 0,
                lead_id: $('#meeting-lead').val() || null,
                client_email: $('#lead-email').val() || null,
            },
            success: function (res) {
                $('#event-modal').modal('hide');
                calendar.refetchEvents();
                loadUpcomingEvents();
                const cnt = (res && Array.isArray(res.emailed_to)) ? res.emailed_to.length : 0;
                const infoMsg = cnt > 0
                    ? `Meeting saved! Schedule notifications & emails sent to ${cnt} recipient(s) (Admin, Creator & Participants).`
                    : 'Meeting saved & schedule notifications sent to participants.';
                Swal.fire('Scheduled!', infoMsg, 'success');
            },
            error: function (xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Please check all required fields.';
                Swal.fire('Error', msg, 'error');
            }
        });
    });

    $('#btn-delete-event').on('click', function () {
        let id = $('#eventid').val();
        if (!id) return;
        Swal.fire({
            title: 'Delete this meeting?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete'
        }).then((r) => {
            if (r.isConfirmed) {
                $.ajax({
                    url: `/meetings/${id}`,
                    method: 'DELETE',
                    success: function () {
                        $('#event-modal').modal('hide');
                        calendar.refetchEvents();
                        loadUpcomingEvents();
                    }
                });
            }
        });
    });
});
