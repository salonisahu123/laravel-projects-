//////////////////// Create page ////////////////////////

$(document).ready(function () {

        $('.select2').select2({
            placeholder: 'Select an option',
            allowClear: true,
            width: '100%' 
        });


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

    const statesData = window.statesData || [];

    $('#lead_type').change(function () {
        if ($(this).val() === 'organizational') {
            $('#company_name_group').show();
            $('#company_name').prop('required', true);
        } else {
            $('#company_name_group').hide();
            $('#company_name').prop('required', false);
        }
    }).trigger('change');

    $('#state_select').on('change', function () {
        const selectedState = $(this).val();
        const matchedState = statesData.find(state => state.state === selectedState);
        const districts = matchedState ? matchedState.districts : [];

        $('#district_select').empty().append('<option value="">Select District</option>');
        districts.forEach(function (district) {
            $('#district_select').append(`<option value="${district}">${district}</option>`);
        });
    });

    // old data handle
    if (window.oldState) {
        const matchedState = statesData.find(state => state.state === window.oldState);
        const preDistricts = matchedState ? matchedState.districts : [];

        $('#district_select').empty().append('<option value="">Select District</option>');
        preDistricts.forEach(function (district) {
            const isSelected = district === window.oldDistrict ? 'selected' : '';
            $('#district_select').append(`<option value="${district}" ${isSelected}>${district}</option>`);
        });
    }
});


//////////////////// index page ////////////////////////

    $(document).ready(function() {
        $('#filterSource, #filterStatus, #filterLeadOwner').select2({
            placeholder: "Select an option",
            allowClear: true,
            width: '100%' 
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
    const keywords = ['convert to opportunity', 'convert in to opportunity', 'opportunity'];

    document.body.addEventListener('click', function (e) {
        if (e.target.classList.contains('change-status')) {
            const leadId = e.target.getAttribute('data-lead-id');
            const statusId = e.target.getAttribute('data-status-id');
            const statusName = e.target.getAttribute('data-status-name')?.toLowerCase().trim();

           const isQuotationRelated = keywords.some(keyword =>
    statusName.includes(keyword)
) || statusId === '24';

        if (isQuotationRelated) {
            // Quotation modal
            document.getElementById('modalLeadId').value = leadId;
            document.getElementById('modalStatusId').value = statusId;
            new bootstrap.Modal(document.getElementById('quotationModal')).show();

        } else {
            updateLeadStatus(leadId, statusId);
        }
        }
    });

  function updateLeadStatus(leadId, statusId, file = null, reason = null, date = null) {
    const formData = new FormData();

    formData.append('status_id', statusId);

    if (file) formData.append('quotation_file', file);

    fetch(`/admin/leads/${leadId}/status`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            $('#leads-table').DataTable().ajax.reload(null, false);
            Swal.fire('Success', data.message, 'success');
        } else {
            Swal.fire('Error', data.message || 'Error', 'error');
        }
    })
    .catch(() => {
        Swal.fire('Error', 'Something went wrong!', 'error');
    });
}

    // Handle form submit from modal
    document.getElementById('quotationUploadForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const leadId = document.getElementById('modalLeadId').value;
        const statusId = document.getElementById('modalStatusId').value;
        const file = this.querySelector('input[type="file"]').files[0];

        if (!file) {
            Swal.fire('Error', 'Please select a file.', 'warning');
            return;
        }

        const modal = bootstrap.Modal.getInstance(document.getElementById('quotationModal'));
        modal.hide();

        updateLeadStatus(leadId, statusId, file);
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const followBackModal = document.getElementById('followBackModal');
    const followBackForm = document.getElementById('followBackForm');
    const followBackErrors = document.getElementById('followBackErrors');
    const followDateInput = document.getElementById("follow_date");
    const followTimeInput = document.getElementById("follow_time");

    // When modal is shown
    followBackModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const leadId = button.getAttribute('data-lead-id');
        const leadInput = followBackModal.querySelector('#lead_id');
        if (leadInput) {
            leadInput.value = leadId;
        }

        // Reset errors only (don’t reset form because we need readonly values set)
        followBackErrors.classList.add('d-none');
        followBackErrors.innerHTML = '';

        // Set default date & time
        const now = new Date();
        followDateInput.value = now.toISOString().split("T")[0]; // YYYY-MM-DD
        followTimeInput.value = now.toTimeString().slice(0, 5);  // HH:MM
    });

    // Handle form submission
    followBackForm.addEventListener('submit', function (e) {
        e.preventDefault();

        followBackErrors.classList.add('d-none');
        followBackErrors.innerHTML = '';

        const formData = new FormData(followBackForm);
        const payload = {};
        formData.forEach((value, key) => payload[key] = value);

        fetch('/api/lead-follows', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            },
            body: JSON.stringify(payload),
        })
        .then(async (response) => {
            if (response.ok) {
                return response.json();
            } else if (response.status === 422) {
                const errorJson = await response.json();
                throw { type: 'validation', errors: errorJson.errors || errorJson };
            } else {
                const errText = await response.text();
                throw { type: 'other', message: errText || 'Error storing follow-back.' };
            }
        })
        .then((data) => {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: data.message || 'Follow-back successfully added.',
                confirmButtonColor: '#3085d6',
            });

            // Hide modal
            const modalInstance = bootstrap.Modal.getInstance(followBackModal);
            modalInstance.hide();
        })
        .catch((err) => {
            if (err.type === 'validation') {
                let html = '<ul class="mb-0">';
                for (const field in err.errors) {
                    (Array.isArray(err.errors[field]) ? err.errors[field] : [err.errors[field]])
                        .forEach(msg => html += `<li>${msg}</li>`);
                }
                html += '</ul>';
                followBackErrors.innerHTML = html;
                followBackErrors.classList.remove('d-none');
            } else {
                followBackErrors.innerHTML = `<p>${err.message || 'Something went wrong.'}</p>`;
                followBackErrors.classList.remove('d-none');
            }
        });
    });
});

$(document).ready(function () {

    let currentEditLabelId = null;

    // Load labels from server
    function loadLabels() {
        $.get('api/labels', function (response) {
            if (response.status) {
                const labels = response.data.filter(label => label.table_name === 'leads');
                let labelHTML = '';
                labels.forEach(label => {
                    labelHTML += `
                        <span class="badge d-flex align-items-center gap-2 text-white px-2 py-1"
                              style="background-color:${label.color}; border-radius: 0.5rem;">
                            <span>${label.label_name}</span>
                            <i class="fas fa-edit edit-label" style="cursor:pointer;" 
                               data-id="${label.id}" 
                               data-name="${label.label_name}" 
                               data-color="${label.color}">
                            </i>
                            <i class="fas fa-trash delete-label" style="cursor:pointer;" 
                               data-id="${label.id}">
                            </i>
                        </span>
                    `;
                });
                $('#labelList').html(labelHTML);
            }
        });
    }

    // When modal is opened
    $('#openLabelModal').on('click', function () {
        $('#labelForm')[0].reset();
        $('#labelErrors').addClass('d-none').html('');
        currentEditLabelId = null;
        $('#labelSubmitBtn').text('Add Label');
        loadLabels();
    });

    // Add or update label
    $('#labelForm').on('submit', function (e) {
        e.preventDefault();
        const formData = $(this).serialize();
        const method = currentEditLabelId ? 'PUT' : 'POST';
        const url = currentEditLabelId ? `api/labels/${currentEditLabelId}` : 'api/labels';

        $.ajax({
            url: url,
            type: method,
            data: formData,
            success: function (response) {
                if (response.status) {
                    loadLabels();
                    $('#labelForm')[0].reset();
                    $('#labelErrors').addClass('d-none').html('');
                    currentEditLabelId = null;
                    $('#labelSubmitBtn').text('Add Label');
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    let errorHTML = '<ul>';
                    Object.keys(errors).forEach(function (key) {
                        errorHTML += `<li>${errors[key][0]}</li>`;
                    });
                    errorHTML += '</ul>';
                    $('#labelErrors').removeClass('d-none').html(errorHTML);
                }
            }
        });
    });

    // Edit button click
    $('#labelList').on('click', '.edit-label', function () {
        const labelId = $(this).data('id');
        const labelName = $(this).data('name');
        const labelColor = $(this).data('color');

        $('#label_name').val(labelName);
        $('#color').val(labelColor);
        currentEditLabelId = labelId;
        $('#labelSubmitBtn').text('Update Label');
    });

    // Delete button click
    $('#labelList').on('click', '.delete-label', function () {
        const labelId = $(this).data('id');
        if (confirm('Are you sure you want to delete this label?')) {
            $.ajax({
                url: `api/labels/${labelId}`,
                type: 'DELETE',
                data: { _token: $('input[name="_token"]').val() },
                success: function (response) {
                    if (response.status) {
                        loadLabels();
                        $('#labelForm')[0].reset();
                        currentEditLabelId = null;
                        $('#labelSubmitBtn').text('Add Label');
                    }
                }
            });
        }
    });

    // On modal show
    $('#addLabelModal').on('shown.bs.modal', function () {
        loadLabels();
    });

    // On modal close
    $('#addLabelModal').on('hidden.bs.modal', function () {
        $('#labelForm')[0].reset();
        $('#labelErrors').addClass('d-none').html('');
        $('#labelList').html('');
        currentEditLabelId = null;
        $('#labelSubmitBtn').text('Add Label');
    });

});

$(document).ready(function () {
        let table = $('#leads-table').DataTable({
    processing: true,
    serverSide: true,
    dom: 'Bfrtip', 
    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ],
            ajax: {
                url: window.leadsIndexUrl,
                data: function (d) {
                    d.source_id = $('#filterSource').val();
                    d.status_id = $('#filterStatus').val();
                    d.lead_owner_id  = $('#filterLeadOwner').val();
                }
                
            },
     columns: [
    { data: 'id', name: 'id' },
    { data: 'actions', name: 'actions', orderable: false, searchable: false },
    { data: 'name', name: 'name' },
    { data: 'company_name', name: 'company_name' },
    { data: 'source_name', name: 'source_name' },
   {
    data: 'created_at',
    name: 'created_at',
    render: function (data, type, row) {
        if (!data) return '';
        const date = new Date(data);

        // Format day, month, year
        const day = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const year = date.getFullYear();

        // Format hours and minutes
        let hours = date.getHours();
        const minutes = String(date.getMinutes()).padStart(2, '0');
        const ampm = hours >= 12 ? 'PM' : 'AM';
        hours = hours % 12 || 12; // Convert to 12-hour format

        return `${day}-${month}-${year} ${hours}:${minutes} ${ampm}`;
    }
}
,
    { data: 'status_name', name: 'status_name' },
    { data: 'lead_owner_name', name: 'name' },
    { data: 'label_name', name: 'label_name' },
]

        });

        $('#filterSource, #filterStatus, #filterLeadOwner').change(function () {
            table.draw();
        });

        // SweetAlert for delete
        $(document).on('click', '.sa-warning', function (e) {
            e.preventDefault();
            let form = $(this).closest('form');

            Swal.fire({
                title: "Are you sure?",
                text: "This action cannot be undone.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel"
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    ////////////////// Leads Converteds ////////////////////
     $(document).ready(function () {
            $('#conversion-table').DataTable({
                dom: 'Bfrtip',
                buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
                responsive: true
            });

            $('.sa-warning').on('click', function () {
                var id = $(this).data('id');
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won’t be able to revert this!",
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
        });

 ////////////////////////// Source -> index ////////////////////////

function editSource(id, name) {
    const form = document.getElementById('source-form');
    document.getElementById('form-title').textContent = 'Edit Source';
    document.getElementById('source-title').value = name;
    document.getElementById('source-id').value = id;
    document.getElementById('form-method').value = 'PUT';
    form.action = `lead-sources/${id}`;
    document.getElementById('form-submit').textContent = 'Update Source';
    document.getElementById('cancel-edit').classList.remove('d-none');
}

function resetForm() {
    const form = document.getElementById('source-form');
    document.getElementById('form-title').textContent = 'Add New Source';
    document.getElementById('source-title').value = '';
    document.getElementById('source-id').value = '';
    document.getElementById('form-method').value = 'POST';
    form.action = window.storeSourceUrl; 
    document.getElementById('form-submit').textContent = 'Add Source';
    document.getElementById('cancel-edit').classList.add('d-none');
}

document.addEventListener('DOMContentLoaded', function () {

    // ✅ Success message
    if (window.successMessage) {
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: window.successMessage,
            confirmButtonText: 'OK'
        });
    }

    // ✅ Delete confirmation
    document.querySelectorAll('.sa-warning').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            const form = this.closest('form');

            Swal.fire({
                title: 'Are you sure?',
                text: "This will delete the lead source permanently.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

});

///////////////////////////// Status->index ////////////////////////
///////////////////////////// Status -> index ////////////////////////

function editStatus(id, name) {
    const form = document.getElementById('status-form');
    document.getElementById('form-title').textContent = 'Edit Lead Status';
    document.getElementById('status-title').value = name;
    document.getElementById('status-id').value = id;
    document.getElementById('form-method').value = 'PUT';
    form.action = `lead-statuses/${id}`;
    document.getElementById('form-submit').textContent = 'Update Status';
    document.getElementById('cancel-edit').classList.remove('d-none');
}

function resetForm() {
    const form = document.getElementById('status-form');
    document.getElementById('form-title').textContent = 'Add New Lead Status';
    document.getElementById('status-title').value = '';
    document.getElementById('status-id').value = '';
    document.getElementById('form-method').value = 'POST';
    form.action = window.storeStatusUrl; // ✅ fix
    document.getElementById('form-submit').textContent = 'Add Status';
    document.getElementById('cancel-edit').classList.add('d-none');
}

document.addEventListener('DOMContentLoaded', function () {

    // ✅ Success alert
    if (window.successMessage) {
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: window.successMessage,
            confirmButtonText: 'OK'
        });
    }

    // ✅ Delete confirmation
    document.querySelectorAll('.sa-warning').forEach(function (button) {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            const form = this.closest('form');

            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel"
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                } else {
                    Swal.fire("Cancelled", "Your data is safe :)", "info");
                }
            });
        });
    });

});

function loadOverview() {
    $.ajax({
        url: '/lead/overview',
        type: 'GET',
        success: function (response) {
            $('#overview-tab').html(response);
        }
    });
}

function loadActivity() {
    $.ajax({
        url: '/lead/activity',
        type: 'GET',
        success: function (response) {
            $('#activity-tab').html(response);
        }
    });
}

function loadFollowUps() {
    $.ajax({
        url: '/lead/followups',
        type: 'GET',
        success: function (response) {
            $('#follows-tab').html(response);
        }
    });
}

$('a[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {

    let tab = $(e.target).attr('href');

    if (tab === '#overview-tab') {
        loadOverview();
    }

    if (tab === '#activity-tab') {
        loadActivity();
    }

    if (tab === '#follows-tab') {
        loadFollowUps();
    }

});

$(document).ready(function () {

    // ===============================
    // ✅ Restore last active tab
    // ===============================
    function restoreTab() {
        let activeTab = localStorage.getItem('activeLeadTab');

        if (activeTab) {
            let tabElement = document.querySelector('a[href="' + activeTab + '"]');

            if (tabElement) {
                let tab = new bootstrap.Tab(tabElement);
                tab.show();
            }
        }
    }

    // Run on page load
    restoreTab();

    // ===============================
    // ✅ Save active tab
    // ===============================
    document.querySelectorAll('a[data-bs-toggle="tab"]').forEach(function (tab) {
        tab.addEventListener('shown.bs.tab', function (e) {
            let tabId = e.target.getAttribute('href');
            localStorage.setItem('activeLeadTab', tabId);
        });
    });

    // ===============================
    // ✅ SAFE ELEMENT HANDLING (IMPORTANT)
    // ===============================
    if (document.getElementById('myDiv')) {
        document.getElementById('myDiv').innerHTML = '';
    }

    if (document.querySelector('.btn')) {
        document.querySelector('.btn').addEventListener('click', function () {
            console.log('safe click');
        });
    }

});


/////////////////////////// Lead converted -> Show /////////////////////////////////////////
document.addEventListener("DOMContentLoaded", function () {
    const taskForm = document.querySelector('#addTaskForm');
    const leadId = "{{ $leadConverted->lead_id }}";
    const assignTo = "{{ $leadConverted->lead->owner_id }}";
    const viewAllBtn = document.getElementById('viewAllTasksBtn');
    const viewAllWrapper = document.getElementById('viewAllTasksWrapper');
    const toggleAllBtn = document.getElementById('toggleAllTasksBtn');
    let allTaskCards = [];

    loadLeadTasks(leadId, assignTo);

    taskForm?.addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(taskForm);

        taskForm.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        taskForm.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

        fetch("{{ route('apitask.store') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(async res => {
            const data = await res.json();

            if (res.ok) {
                const modalElement = document.getElementById('addTaskModal');
                const bsModal = bootstrap.Modal.getInstance(modalElement);
                bsModal?.hide();
                document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                document.body.classList.remove('modal-open');
                document.body.style = '';
                taskForm.reset();
                loadLeadTasks(leadId, assignTo);
            } else {
                if (data.errors) {
                    for (const [fieldName, messages] of Object.entries(data.errors)) {
                        const field = taskForm.querySelector(`[name="${fieldName}"]`);
                        if (field) {
                            field.classList.add('is-invalid');
                            const feedback = document.createElement('div');
                            feedback.className = 'invalid-feedback';
                            feedback.innerText = messages[0];
                            field.parentNode.appendChild(feedback);
                        }
                    }
                } else {
                    alert(data.message || 'Something went wrong.');
                }
            }
        })
        .catch(err => {
            alert('Unexpected error occurred.');
            console.error('Fatal error:', err);
        });
    });

    function loadLeadTasks(leadId, assignTo) {
        fetch(`/api/fetch-tasks?lead_id=${leadId}&assign_to=${assignTo}`)
            .then(res => res.json())
            .then(res => {
                const container = document.querySelector('#taskContainer');
                container.innerHTML = '';
                allTaskCards = [];

                if (res.success && res.data.length) {
                    res.data.forEach((task, index) => {
                        const card = createTaskCard(task);
                        container.appendChild(card);
                        allTaskCards.push(card);
                    });

                    // show only first 2 by default
                    if (res.data.length > 2) {
                        viewAllWrapper.classList.remove('d-none');
                        allTaskCards.slice(2).forEach(card => card.style.display = 'none');
                    } else {
                        viewAllWrapper.classList.add('d-none');
                    }

                } else {
                    container.innerHTML = '<p class="text-muted">No tasks found.</p>';
                    viewAllWrapper.classList.add('d-none');
                }
            })
            .catch(err => {
                console.error("Task fetch error:", err);
            });
    }

    viewAllBtn?.addEventListener('click', () => {
        allTaskCards.forEach(card => card.style.display = 'block');
        viewAllWrapper.classList.add('d-none');
    });

    toggleAllBtn?.addEventListener('click', () => {
        const expanding = toggleAllBtn.textContent === 'Expand All';
        allTaskCards.forEach(card => {
            const collapse = card.querySelector('.collapse');
            const icon = card.querySelector('.toggle-icon');
            const instance = bootstrap.Collapse.getOrCreateInstance(collapse);
            expanding ? instance.show() : instance.hide();
            icon.textContent = expanding ? '−' : '+';
        });
        toggleAllBtn.textContent = expanding ? 'Collapse All' : 'Expand All';
    });

    function createTaskCard(task) {
        const collapseId = `task-${task.id}`;
        const badgeColor = {
            'Pending': 'warning',
            'In Progress': 'primary',
            'Completed': 'success'
        };
        const card = document.createElement('div');
        card.className = "position-relative mb-4 ps-4";

        card.innerHTML = `
            <div class="timeline-icon text-info">
                <i class="ri-task-line fs-5"></i>
            </div>
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0">${task.title}</h6>
                        <small class="text-muted">${task.from_date} - ${task.to_date}</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-sm toggle-task" type="button"
                            style="background: transparent; border: none;" data-target="${collapseId}">
                            <span class="toggle-icon">+</span>
                        </button>
                    </div>
                </div>
                <div class="collapse" id="${collapseId}">
                    <div class="card-body">
                        <p><strong>Status:</strong> <span class="badge bg-${badgeColor[task.status] || 'secondary'}">${task.status}</span></p>
                        <p><strong>Assigned To:</strong> ${task.assignee?.name ?? 'N/A'}</p>
                        <p><strong>Label:</strong> ${task.label?.label_name ?? 'N/A'}</p>
                        <p><strong>Description:</strong> ${task.description}</p>
                    </div>
                </div>
            </div>
        `;

        const toggleBtn = card.querySelector('.toggle-task');
        const collapse = card.querySelector('.collapse');
        const icon = card.querySelector('.toggle-icon');

        toggleBtn.addEventListener('click', () => {
            const instance = bootstrap.Collapse.getOrCreateInstance(collapse);
            instance.toggle();
        });

        collapse.addEventListener('shown.bs.collapse', () => icon.textContent = '−');
        collapse.addEventListener('hidden.bs.collapse', () => icon.textContent = '+');

        return card;
    }
});

////////////////////////////////////////////////
document.addEventListener("DOMContentLoaded", function () {
    const callForm = document.getElementById('addCallForm');
    const leadConvertedId = "{{ $leadConverted->id }}";
    const authId = "{{ auth()->id() }}";
    const viewAllBtn = document.getElementById('viewAllBtn');
    const viewAllWrapper = document.getElementById('viewAllWrapper');
    const toggleAllBtn = document.getElementById('toggleAllBtn');
    const container = document.getElementById('CallContainer');
    let allCards = [];

    loadCallDetails();

    // 🔁 Load Call Details
    function loadCallDetails() {
        fetch(callApiUrl + '?lead_converted_id=' + leadConvertedId)
            .then(res => res.json())
            .then(data => {
                container.innerHTML = '';
                allCards = [];

                if (data.success && data.data.length) {
                    data.data.forEach((call, index) => {
                        const card = createCallCard(call);
                        container.appendChild(card);
                        allCards.push(card);
                    });

                    if (data.data.length > 2) {
                        viewAllWrapper.classList.remove('d-none');
                        allCards.slice(2).forEach(card => card.style.display = 'none');
                    } else {
                        viewAllWrapper.classList.add('d-none');
                    }
                } else {
                    container.innerHTML = '<p class="text-muted">No calls found.</p>';
                    viewAllWrapper.classList.add('d-none');
                }
            })
            .catch(err => console.error("Load Error:", err));
    }

    // ➕ Submit Form (Store/Update)
    callForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(callForm);
        formData.append('lead_converted_id', leadConvertedId);
        formData.append('auth_id', authId);

        const callId = callForm.querySelector('[name="call_id"]').value;
        const isEdit = !!callId;
        const url = isEdit
            ? "{{ route('api.call-details.update', ':id') }}".replace(':id', callId)
            : "{{ route('api.call-details.store') }}";
        const method = 'POST';
        if (isEdit) formData.append('_method', 'PUT');

        fetch(url, {
            method,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const modal = bootstrap.Modal.getInstance(document.getElementById('addCallModal'));
                modal.hide();
                document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                document.body.classList.remove('modal-open');
                document.body.style = '';
                callForm.reset();
                callForm.querySelector('[name="call_id"]').value = '';
                loadCallDetails();
            } else {
                Swal.fire('Validation Error', data.message || 'Failed to save call.', 'warning');
            }
        })
        .catch(err => {
            console.error(err);
            Swal.fire('Error', 'Something went wrong.', 'error');
        });
    });

    // 🔽 View All
    viewAllBtn.addEventListener('click', () => {
        allCards.forEach(card => card.style.display = 'block');
        viewAllWrapper.classList.add('d-none');
    });

    // ⬇️ Expand/Collapse All
    toggleAllBtn.addEventListener('click', () => {
        const expanding = toggleAllBtn.textContent === 'Expand All';
        allCards.forEach(card => {
            const collapse = card.querySelector('.collapse');
            const icon = card.querySelector('.toggle-icon');
            const instance = bootstrap.Collapse.getOrCreateInstance(collapse);
            expanding ? instance.show() : instance.hide();
            icon.textContent = expanding ? '-' : '+';
        });
        toggleAllBtn.textContent = expanding ? 'Collapse All' : 'Expand All';
    });

    // 🧱 Create Call Card
    function createCallCard(call) {
        const collapseId = `call-${call.id}`;
        const card = document.createElement('div');
        card.className = "position-relative mb-4 ps-4";

        card.innerHTML = `
            <div class="timeline-icon text-primary">
                <i class="ri-phone-line fs-5"></i>
            </div>
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0">${call.subject}</h6>
                        <small class="text-muted">${call.date}</small>
                    </div>
                    <div class="d-flex align-items-center">
                        <button class="btn btn-sm edit-btn" style="background: transparent; border: none;"
                            data-id="${call.id}"
                            data-subject="${call.subject}"
                            data-description="${call.description}"
                            data-date="${call.date}"
                            data-time="${call.time}">
                            ✏️
                        </button>
                        <button class="btn btn-sm delete-btn" style="background: transparent; border: none;" data-id="${call.id}">🗑️</button>
                        <button class="btn btn-sm toggle-btn" type="button" style="background: transparent; border: none;">
                            <span class="toggle-icon">+</span>
                        </button>
                    </div>
                </div>
                <div class="collapse" id="${collapseId}">
                    <div class="card-body">
                        <p class="mb-2"><strong>Description:</strong> ${call.description}</p>
                        <span class="badge bg-secondary me-2"><i class="ri-calendar-line me-1"></i>${call.date}</span>
                        <span class="badge bg-info text-dark"><i class="ri-time-line me-1"></i>${call.time}</span>
                    </div>
                </div>
            </div>
        `;

        // ⏬ Collapse Toggle
        const toggleBtn = card.querySelector('.toggle-btn');
        const icon = card.querySelector('.toggle-icon');
        const collapse = card.querySelector('.collapse');
        toggleBtn.addEventListener('click', () => {
            const instance = bootstrap.Collapse.getOrCreateInstance(collapse);
            instance.toggle();
        });
        collapse.addEventListener('shown.bs.collapse', () => icon.textContent = '-');
        collapse.addEventListener('hidden.bs.collapse', () => icon.textContent = '+');

        // ✏️ Edit
        card.querySelector('.edit-btn').addEventListener('click', function () {
            callForm.querySelector('[name="call_id"]').value = this.dataset.id;
            callForm.querySelector('[name="subject"]').value = this.dataset.subject;
            callForm.querySelector('[name="description"]').value = this.dataset.description;
            callForm.querySelector('[name="date"]').value = this.dataset.date;
            callForm.querySelector('[name="time"]').value = this.dataset.time;
            new bootstrap.Modal(document.getElementById('addCallModal')).show();
        });

        // 🗑️ Delete with SweetAlert
        card.querySelector('.delete-btn').addEventListener('click', function () {
            const callId = this.dataset.id;
            Swal.fire({
                title: 'Are you sure?',
                text: 'This call will be permanently deleted!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch("{{ route('api.call-details.destroy', ':id') }}".replace(':id', callId), {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            loadCallDetails();
                            Swal.fire('Deleted!', 'Call has been deleted.', 'success');
                        } else {
                            Swal.fire('Failed!', 'Unable to delete the call.', 'error');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        Swal.fire('Error!', 'Something went wrong.', 'error');
                    });
                }
            });
        });

        return card;
    }
});
////////////////////////////////////////////////////////////////////
document.addEventListener("DOMContentLoaded", function () {
    const noteForm = document.getElementById('addNoteForm');
    const leadConvertedId = "{{ $leadConverted->id }}";
    const authId = "{{ auth()->id() }}";
    const viewAllBtn = document.getElementById('noteViewAllBtn');
    const viewAllWrapper = document.getElementById('noteViewAllWrapper');
   const toggleAllBtn = document.getElementById('toggleAllNotesBtn');

    const container = document.getElementById('NoteContainer');
    const noteModalEl = document.getElementById('addNoteModal');
    let allCards = [];

    let noteModal = null;
    if (typeof bootstrap !== 'undefined' && noteModalEl) {
        noteModal = new bootstrap.Modal(noteModalEl);
    }

    loadNotes();

    function loadNotes() {
        fetch(`/api/opportunity-notes?lead_converted_id=${leadConvertedId}`)
            .then(res => res.json())
            .then(data => {
                console.log(data);
                container.innerHTML = '';
                allCards = [];

                if (data.success && data.data.length) {
                    data.data.forEach(note => {
                        const card = createNoteCard(note);
                        container.appendChild(card);
                        allCards.push(card);
                    });

                    if (data.data.length > 2) {
                        viewAllWrapper.classList.remove('d-none');
                        allCards.slice(2).forEach(card => card.style.display = 'none');
                    } else {
                        viewAllWrapper.classList.add('d-none');
                    }

                } else {
                    container.innerHTML = '<p class="text-muted">No notes found.</p>';
                    viewAllWrapper.classList.add('d-none');
                }
            })
            .catch(err => {
                console.error("Load Error:", err);
                container.innerHTML = '<p class="text-danger">Failed to load notes.</p>';
            });
    }

    // ➕ Store or Update Note
    noteForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(noteForm);
        formData.append('lead_converted_id', leadConvertedId);
        formData.append('auth_id', authId);

        const noteId = noteForm.querySelector('[name="note_id"]').value;
        const isEdit = !!noteId;
        const url = isEdit
            ? `/api/opportunity-notes/update/${noteId}`
            : `/api/opportunity-notes/store`;

        if (isEdit) {
            formData.append('_method', 'PUT');
        }

        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    noteModal.hide();
                    noteForm.reset();
                    noteForm.querySelector('[name="note_id"]').value = '';
                    loadNotes();
                } else {
                    Swal.fire('Validation Error', data.message || 'Failed to save note.', 'warning');
                }
            })
            .catch(err => {
                console.error(err);
                Swal.fire('Error', 'Something went wrong.', 'error');
            });
    });

    // 👁 Show All
    viewAllBtn?.addEventListener('click', () => {
        allCards.forEach(card => card.style.display = 'block');
        viewAllWrapper.classList.add('d-none');
    });

    // 🔁 Expand/Collapse All
    toggleAllBtn?.addEventListener('click', () => {
        const expanding = toggleAllBtn.textContent === 'Expand All';
        allCards.forEach(card => {
            const collapse = card.querySelector('.collapse');
            const icon = card.querySelector('.toggle-icon');
            const instance = bootstrap.Collapse.getOrCreateInstance(collapse);
            expanding ? instance.show() : instance.hide();
            icon.textContent = expanding ? '-' : '+';
        });
        toggleAllBtn.textContent = expanding ? 'Collapse All' : 'Expand All';
    });

    // 🧱 Create Card
    function createNoteCard(note) {
        const collapseId = `note-${note.id}`;
        const card = document.createElement('div');
        card.className = "position-relative mb-4 ps-4";

        card.innerHTML = `
            <div class="timeline-icon text-info">
                <i class="ri-sticky-note-line fs-5"></i>
            </div>
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0">Note #${note.id}</h6>
                        <small class="text-muted">${note.created_at}</small>
                    </div>
                    <div class="d-flex align-items-center">
                        <button class="btn btn-sm edit-btn" style="background: transparent; border: none;" 
                            data-id="${note.id}" data-note="${note.note}">
                            ✏️
                        </button>
                        <button class="btn btn-sm delete-btn" style="background: transparent; border: none;" data-id="${note.id}">
                            🗑️
                        </button>
                        <button class="btn btn-sm toggle-btn" type="button" style="background: transparent; border: none;">
                            <span class="toggle-icon">+</span>
                        </button>
                    </div>
                </div>
                <div class="collapse" id="${collapseId}">
                    <div class="card-body">
                        <p class="mb-2"><strong>Note:</strong> ${note.note}</p>
                    </div>
                </div>
            </div>
        `;

        // Toggle Collapse
        const toggleBtn = card.querySelector('.toggle-btn');
        const icon = card.querySelector('.toggle-icon');
        const collapse = card.querySelector('.collapse');
        toggleBtn.addEventListener('click', () => {
            const instance = bootstrap.Collapse.getOrCreateInstance(collapse);
            instance.toggle();
        });
        collapse.addEventListener('shown.bs.collapse', () => icon.textContent = '-');
        collapse.addEventListener('hidden.bs.collapse', () => icon.textContent = '+');

        // Edit
        card.querySelector('.edit-btn').addEventListener('click', function () {
            noteForm.querySelector('[name="note_id"]').value = this.dataset.id;
            noteForm.querySelector('[name="note"]').value = this.dataset.note;
            noteModal.show();
        });

        // Delete
        card.querySelector('.delete-btn').addEventListener('click', function () {
            const noteId = this.dataset.id;
            Swal.fire({
                title: 'Are you sure?',
                text: 'This note will be permanently deleted!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/api/opportunity-notes/destroy/${noteId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                loadNotes();
                                Swal.fire('Deleted!', 'Note has been deleted.', 'success');
                            } else {
                                Swal.fire('Failed!', 'Unable to delete the note.', 'error');
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            Swal.fire('Error!', 'Something went wrong.', 'error');
                        });
                }
            });
        });

        return card;
    }
});

/////////////////////////////////////////////////////////
document.addEventListener('DOMContentLoaded', function () {
  const currentStatus = "{{ strtolower($leadConverted->status) }}";
  const radios = document.querySelectorAll('.arrow-radio');

  const negotiationOutcome = document.getElementById('negotiationOutcome');
  const closedOutcome = document.getElementById('closedOutcome');

  const statusStages = ['pending', 'negotiation', 'closed'];
  const isWon = currentStatus === 'won';
  const isLost = currentStatus === 'lost';

  function updateStageStyles(selectedStatus) {
    const selectedIndex = statusStages.indexOf(selectedStatus);
    radios.forEach((radio, index) => {
      const value = radio.value.toLowerCase();
      radio.classList.remove('done', 'checked', 'next', 'current', 'closed-lost');
      radio.setAttribute('data-label', value.charAt(0).toUpperCase() + value.slice(1));
      radio.setAttribute('data-value', value);

      if (value === 'closed') {
        if (isWon || selectedStatus === 'won') {
          radio.classList.add('done');
          radio.setAttribute('data-label', 'Closed (Won)');
        } else if (isLost || selectedStatus === 'lost') {
          radio.classList.add('closed-lost');
          radio.setAttribute('data-label', 'Closed (Lost)');
        } else if (selectedIndex === index) {
          radio.classList.add('current');
        } else if (selectedIndex > index) {
          radio.classList.add('done');
        } else {
          radio.classList.add('next');
        }
      } else {
        if (isWon || isLost) {
          if (index < statusStages.indexOf('closed')) {
            radio.classList.add('done');
          }
        } else if (selectedIndex > index) {
          radio.classList.add('done');
        } else if (selectedIndex === index) {
          radio.classList.add('current');
        } else {
          radio.classList.add('next');
        }
      }
    });
  }

  radios.forEach(radio => {
    radio.addEventListener('change', function () {
      const selected = this.value.toLowerCase();
      if (selected === 'negotiation') {
        new bootstrap.Modal(document.getElementById('negotiationModal')).show();
      } else if (selected === 'closed') {
        new bootstrap.Modal(document.getElementById('closedModal')).show();
      } else {
        sendStatusChange(selected);
        updateStageStyles(selected);
      }
    });
  });

  negotiationOutcome.addEventListener('change', function () {
    const outcome = this.value;
    bootstrap.Modal.getInstance(document.getElementById('negotiationModal')).hide();
    if (outcome === 'won') {
      new bootstrap.Modal(document.getElementById('convertClientModal')).show();
    } else if (outcome === 'lost') {
      new bootstrap.Modal(document.getElementById('lostReasonModal')).show();
    }
  });

  closedOutcome.addEventListener('change', function () {
    const outcome = this.value;
    bootstrap.Modal.getInstance(document.getElementById('closedModal')).hide();
    if (outcome === 'won') {
      new bootstrap.Modal(document.getElementById('convertClientModal')).show();
    } else if (outcome === 'lost') {
      new bootstrap.Modal(document.getElementById('lostReasonModal')).show();
    }
  });

  document.getElementById('confirmConvert').addEventListener('click', function () {
    bootstrap.Modal.getInstance(document.getElementById('convertClientModal')).hide();
    new bootstrap.Modal(document.getElementById('clientCredentialsModal')).show();
  });

  document.getElementById('noConvert').addEventListener('click', function () {
    sendStatusChange('won', { make_client: false });
  });

  document.getElementById('submitCredentials').addEventListener('click', function () {
    const email = document.getElementById('clientEmail').value.trim();
    const password = document.getElementById('clientPassword').value.trim();
    if (!email || !password) {
      alert('Please enter both email and password.');
      return;
    }
    bootstrap.Modal.getInstance(document.getElementById('clientCredentialsModal')).hide();
    sendStatusChange('won', { make_client: true, email, password });
  });

  document.getElementById('submitLostReason').addEventListener('click', function () {
    const reason = document.getElementById('lostReasonInput').value.trim();
    if (!reason) {
      alert('Please enter a reason.');
      return;
    }
    bootstrap.Modal.getInstance(document.getElementById('lostReasonModal')).hide();
    sendStatusChange('lost', { reason });
  });

 function sendStatusChange(status, additionalData = {}) {
    const payload = { status, ...additionalData };
    fetch(`/api/opportunity-status-change/{{ $leadConverted->id }}`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        alert('Status updated successfully!');
        location.reload();
      } else {
        alert(data.message || 'Failed to update status.');
      }
    })
    .catch(err => {
      console.error(err);
      alert('Request failed.');
    });
  }

  updateStageStyles(currentStatus);
});