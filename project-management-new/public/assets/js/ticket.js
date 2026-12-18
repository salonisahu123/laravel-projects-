// ================= GLOBAL INITIALIZATIONS =================
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// Initialize Select2 (for all elements with .select2 class)
$('.select2').select2();


// ================= DOCUMENT READY (COMMON INIT) =================
$(document).ready(function () {

    // ---------------- SUMMERNOTE EDITOR ----------------
    $('#description').summernote({
        height: 200,
        toolbar: [
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['font', ['fontsize']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['link']],
            ['view', ['fullscreen', 'codeview']]
        ]
    });

    // ---------------- DATA TABLE (EMPLOYEE TABLE) ----------------
    $('#employee-table').DataTable();

    // ---------------- SELECT2 (EMPLOYEE FILTER DROPDOWN) ----------------
    $('#employeeFilter').select2({
        placeholder: "Select Employee",
        allowClear: true
    });

});


// ================= SWEETALERT DELETE CONFIRMATION =================
document.querySelectorAll('.sa-warning').forEach(button => {
    button.addEventListener('click', function () {
        const employeeId = this.getAttribute('data-id');

        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "No, cancel!"
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`delete-form-${employeeId}`).submit();
            }
        });
    });
});


// ================= VIEW DESCRIPTION MODAL =================
$(document).on('click', '.view-description', function () {
    let description = $(this).data('description');
    $('#fullDescription').text(description);
});


// ================= TICKET STATUS HANDLING =================
let selectedTicketId = null;

// Handle status button click
$(document).on('click', '.change-status', function () {

    let status = $(this).data('status');
    let id = $(this).data('id');

    // CLOSE
    if (status === 'closed') {
        $('#modalTicketId').val(id);
        $('#closeReplyModal').modal('show');
        return;
    }

    // REOPEN
    if (status === 'reopened') {
        $('#reopenTicketId').val(id);
        $('#reopenModal').modal('show');
        return;
    }

    // Ask with Email Notification Checkbox
    confirmStatusChangeWithEmail(id, status);
});

// Status change confirmation popup with Client Email Notification checkbox
function confirmStatusChangeWithEmail(ticketId, status) {
    let readableStatus = status.replace('_', ' ').toUpperCase();
    
    Swal.fire({
        title: `Change Status to ${readableStatus}?`,
        html: `
            <div class="text-start mt-3">
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="swal_notify_client" checked style="cursor:pointer; width: 40px; height: 20px;">
                    <label class="form-check-label fw-bold text-primary ms-2" for="swal_notify_client" style="cursor:pointer; font-size: 14px;">
                        📧 Send Status Update Email to Client?
                    </label>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold text-muted">Client Update Note / Remark (Optional):</label>
                    <textarea id="swal_client_remark" class="form-control" rows="3" placeholder="Enter resolution details or remarks to include in the client notification email..."></textarea>
                </div>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Update Status',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#2563eb',
        focusConfirm: false,
        preConfirm: () => {
            return {
                notify_client: document.getElementById('swal_notify_client').checked ? 1 : 0,
                client_remark: document.getElementById('swal_client_remark').value
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            updateTicketStatus(ticketId, status, result.value.notify_client, result.value.client_remark);
        }
    });
}

// Reopen form submit
$('#reopenForm').submit(function(e){
    e.preventDefault();

    let id = $('#reopenTicketId').val();
    let reason = $('#reopenReason').val();
    let notify = $('#reopenNotifyClient').is(':checked') ? 1 : 0;

    $.ajax({
        url: `/ticket/update-status/${id}`,
        type: 'POST',
        data: {
            status: 'reopened',
            reopen_reason: reason,
            notify_client: notify,
            client_remark: reason
        },
        success: function(){
            $('#reopenModal').modal('hide');

            Swal.fire('Success', notify ? 'Ticket Reopened & Client Notified via Email' : 'Ticket Reopened', 'success')
            .then(()=>location.reload());
        }
    });
});


// Handle close ticket form submission (with reason)
$('#closeReplyForm').submit(function (e) {
    e.preventDefault();

    const reply = $('#closeReplyText').val();
    const ticketId = $('#modalTicketId').val();
    const notify = $('#closeNotifyClient').is(':checked') ? 1 : 0;

    $.ajax({
        url: `/ticket/update-status/${ticketId}`,
        type: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            status: 'closed',
            close_reply: reply,
            notify_client: notify,
            client_remark: reply
        },
        success: function () {
            $('#closeReplyModal').modal('hide');

            Swal.fire({
                icon: 'success',
                title: 'Closed',
                text: notify ? 'Ticket closed and client notified via email.' : 'Ticket successfully closed.'
            }).then(() => location.reload());
        },
        error: function (xhr) {
            const err = (xhr.responseJSON && xhr.responseJSON.error) 
                ? xhr.responseJSON.error 
                : ((xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Could not update the ticket.');
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: err
            });
        }
    });
});


// ================= STATUS UPDATE FUNCTION =================
function updateTicketStatus(ticketId, status, notify = 0, remark = '') {
    $.ajax({
        url: `/ticket/update-status/${ticketId}`,
        type: 'POST',
        data: {
            status: status,
            notify_client: notify,
            client_remark: remark
        },
        success: function () {
            Swal.fire({
                icon: 'success',
                title: 'Updated',
                text: notify ? 'Ticket status updated and email sent to client!' : 'Ticket status updated successfully.'
            }).then(() => location.reload());
        },
        error: function () {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to update ticket.'
            });
        }
    });
}

// open modal me ticket id set
$(document).on('click', '.open-assign-modal', function () {

    let ticket_id = $(this).data('id');
    let creator_id = $(this).data('creator');
    let dept_id = $(this).data('dept');
    let project_id = $(this).data('project');
    let assigned_ids = $(this).data('assigned');

    $('#ticket_id').val(ticket_id);
    $('#ticket_id').attr('data-creator', creator_id); 
    $('#ticket_id').attr('data-project', project_id);
    $('#ticket_id').attr('data-assigned', assigned_ids || '');

    // Show modal immediately
    $('#assignmentModal').modal('show');

    // Show loading state in staff select
    $('#staff_id').empty().append('<option disabled>Loading engineers...</option>');

    // load departments
    $.ajax({
        url: "/get-departments",
        type: "GET",
        success: function(depts){
            $('#department_id').html('');

            let selectedDeptId = null;

            if (Array.isArray(depts) && depts.length > 0) {
                depts.forEach(function(dept){
                    let isSelected = (dept_id && dept.id == dept_id);
                    if (isSelected) {
                        selectedDeptId = dept.id;
                    }
                    $('#department_id').append(`
                        <option value="${dept.id}" ${isSelected ? 'selected' : ''}>
                            ${dept.dept_name}
                        </option>
                    `);
                });

                // If ticket has no department set yet, default to first department
                if (!selectedDeptId) {
                    selectedDeptId = depts[0].id;
                    $('#department_id').val(selectedDeptId);
                }
            }

            // Load assign data for the selected department
            loadAssignData(selectedDeptId, project_id);
        },
        error: function(err){
            console.log('DEPT ERROR:', err);
            loadAssignData(dept_id, project_id);
        }
    });
});


function loadAssignData(dept_id, project_id) {
    let creator_id = $('#ticket_id').attr('data-creator');

    // Show loading placeholder
    $('#staff_id').empty().append('<option disabled>Loading engineers...</option>');

    $.ajax({
        url: "/get-assign-data",
        type: "GET",
        data: {
            department_id: dept_id,
            project_id: project_id,
            auth_id: creator_id
        },
        success: function (res) {
            // RESET
            $('#projectBox').hide();
            $('#clientBox').hide();
            $('#staffBox').show();

            $('#project_name').val('');
            $('#client_name').val('');
            $('#staff_id').empty();

            if (res.type == 'client') {
                $('#projectBox').show();
                $('#clientBox').show();
                $('#staffBox').hide();

                $('#project_name').val(res.project_name);
                $('#client_name').val(res.client ? res.client.name : '');
            } 
            else {
                if (res.users && res.users.length > 0) {
                    $.each(res.users, function (key, user) {
                        let deptSuffix = user.dept_name ? ` [${user.dept_name}]` : '';
                        let ticketBadge = ` (${user.ticket_count ?? 0} active)`;
                        $('#staff_id').append(`
                            <option value="${user.id}">
                                ${user.name}${deptSuffix}${ticketBadge}
                            </option>
                        `);
                    });
                }

                // If reassigning, restore preselected engineers
                let preselectedStr = ($('#ticket_id').attr('data-assigned') || '').toString();
                if (preselectedStr.length > 0) {
                    let preselected = preselectedStr.split(',').map(s => s.trim()).filter(Boolean);
                    if (preselected.length > 0) {
                        $('#staff_id').val(preselected);
                    }
                }

                // Initialize or refresh Select2 for Group Selection
                if ($.fn.select2) {
                    $('#staff_id').select2({
                        placeholder: "Choose one or more engineers (Group)...",
                        allowClear: true,
                        dropdownParent: $('#assignmentModal'),
                        width: '100%'
                    });
                    $('#staff_id').trigger('change');
                }
            }
        },
        error: function (err) {
            console.log('ASSIGN DATA ERROR:', err);
            $('#staff_id').empty();
            if ($.fn.select2) {
                $('#staff_id').select2({
                    placeholder: "Choose one or more engineers (Group)...",
                    allowClear: true,
                    dropdownParent: $('#assignmentModal'),
                    width: '100%'
                });
                $('#staff_id').trigger('change');
            }
        }
    });
}

function selectAllStaffInDept() {
    $('#staff_id > option').prop('selected', true);
    $('#staff_id').trigger('change');
}

function clearAllStaffInDept() {
    $('#staff_id > option').prop('selected', false);
    $('#staff_id').trigger('change');
}

$('#department_id').on('change', function () {
    let dept_id = $(this).val();
    let project_id = $('#ticket_id').attr('data-project');
    loadAssignData(dept_id, project_id);
});


function assignTicket() {
    let type = $('#reasonBox').is(':visible') ? 'reassign' : 'assign';

    let staff = $('#staff_id').val();
    let deptId = $('#department_id').val();
    let priority = $('#priority').val();
    let reason = $('#assign_reason').val();

    if (!staff || (Array.isArray(staff) && staff.length === 0)) {
        Swal.fire('Error', 'Please select at least one employee / engineer for the group', 'error');
        return;
    }

    if (type === 'reassign') {
        if (!priority) {
            Swal.fire('Error', 'Please select priority', 'error');
            return;
        }

        if (!reason) {
            Swal.fire('Error', 'Please enter reassign reason', 'error');
            return;
        }
    }

    let staffIds = Array.isArray(staff) ? staff : [staff];
    let leadStaffId = staffIds[0];

    $.ajax({
        url: '/ticket/assignment',
        type: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            ticket_id: $('#ticket_id').val(),
            department_id: deptId,
            staff_ids: staffIds,
            staff_id: leadStaffId,
            priority: priority,
            reason: reason
        },
        success: function () {
            Swal.fire(
                'Success!',
                type === 'reassign'
                    ? 'Ticket reassigned successfully'
                    : 'Ticket assigned successfully to group',
                'success'
            ).then(() => location.reload());
        },
        error: function (xhr) {
            let msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Something went wrong';
            Swal.fire('Error!', msg, 'error');
        }
    });
}


// ================= ROLE TABLE WITH FILTER + EXPORT =================
document.addEventListener('DOMContentLoaded', function () {

    const table = $('#role-table').DataTable({
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
        responsive: true,
        order: [[0, 'desc']]
    });

    // Custom filter: filter by employee ID
    $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
        const selectedId = $('#employeeFilter').val();

        if (!selectedId) return true;

        const rowNode = table.row(dataIndex).node();
        return $(rowNode).data('employee-id') == selectedId;
    });

    // Apply filter on dropdown change
    $('#employeeFilter').on('change', function () {
        table.draw();
    });

});


// ================= LIVE TIMER VISIBILITY =================
document.addEventListener("DOMContentLoaded", function () {
    let timer = document.getElementById("liveTimer");
    if (timer) {
        timer.style.visibility = "visible";
    }
});


// ================= DYNAMIC USER FETCH BASED ON TICKET TYPE =================
const ticketTypeEl = document.getElementById('ticket_type');
if (ticketTypeEl) {
    ticketTypeEl.addEventListener('change', function () {
        let type = this.value;
        let assignSelect = document.getElementById('assign_to');
        if (!assignSelect) return;

        assignSelect.innerHTML = '<option value="">Loading...</option>';

        if (!type) {
            assignSelect.innerHTML = '<option value="">Select User</option>';
            return;
        }

        fetch('/get-users/' + type)
            .then(response => response.json())
            .then(users => {
                let options = '<option value="">Select User</option>';
                users.forEach(user => {
                    options += `<option value="${user.id}">
                        ${user.name}
                    </option>`;
                });
                assignSelect.innerHTML = options;
            })
            .catch(error => {
                console.error("Fetch Error:", error);
            });
    });
}
