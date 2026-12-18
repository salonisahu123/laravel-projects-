/* ================= STATUS CHANGE ================= */
$(document).on('click', '.change-status', function () {

    let projectId = $(this).data('project-id');
    let status = $(this).data('status');

    $.ajax({
        url: '/projects/' + projectId + '/update-status',
        type: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
            status: status
        },
        success: function (response) {
            Swal.fire({
                title: 'Success!',
                text: 'Project status changed to ' + status.replace('_', ' '),
                icon: 'success'
            }).then(() => {
                location.reload();
            });
        },
        error: function () {
            alert('Error updating status');
        }
    });
});


/* ================= DATATABLE ================= */
$(document).ready(function () {
    $('#project-table').DataTable({
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
        responsive: true
    });

    document.querySelectorAll('.sa-warning').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel!"
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-form-${id}`).submit();
                }
            });
        });
    });
});


/* ================= LABEL MODULE ================= */
$(document).ready(function () {

    let currentEditLabelId = null;

    function loadLabels() {
        $.get('api/labels', function (response) {
            if (response.status) {
                const labels = response.data.filter(label => label.table_name === 'projects');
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

    $('#openLabelModal').on('click', function () {
        $('#labelForm')[0].reset();
        $('#labelErrors').addClass('d-none').html('');
        currentEditLabelId = null;
        $('#labelSubmitBtn').text('Add Label');
        loadLabels();
    });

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

    $('#labelList').on('click', '.edit-label', function () {
        $('#label_name').val($(this).data('name'));
        $('#color').val($(this).data('color'));
        currentEditLabelId = $(this).data('id');
        $('#labelSubmitBtn').text('Update Label');
    });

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

    $('#addLabelModal').on('shown.bs.modal', function () {
        loadLabels();
    });

    $('#addLabelModal').on('hidden.bs.modal', function () {
        $('#labelForm')[0].reset();
        $('#labelErrors').addClass('d-none').html('');
        $('#labelList').html('');
        currentEditLabelId = null;
        $('#labelSubmitBtn').text('Add Label');
    });

});


/* ================= SUMMERNOTE + PROJECT TYPE ================= */
$(document).ready(function () {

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

    $('#project_type').on('change', function () {
        if ($(this).val() === 'client') {
            $('#client_group').slideDown();
        } else {
            $('#client_group').slideUp();
            $('#client_id').val('');
        }
    }).trigger('change');

    document.querySelectorAll('[data-choices]').forEach(function (el) {
        new Choices(el, {
            removeItemButton: el.hasAttribute('multiple')
        });
    });

});


/* ================= FILE PREVIEW FIX ================= */
document.addEventListener('DOMContentLoaded', function () {

    let fileInput = document.querySelector('input[name="project_file"]');

    if (fileInput) {
        fileInput.addEventListener('change', function (e) {

            let file = e.target.files[0];
            let preview = document.getElementById('filePreview');

            if (!preview) return;

            preview.innerHTML = "";

            if (!file) return;

            let fileType = file.type;

            if (fileType.startsWith('image/')) {

                let reader = new FileReader();

                reader.onload = function (e) {
                    preview.innerHTML = `<img src="${e.target.result}" style="max-width:200px; border-radius:8px;">`;
                };

                reader.readAsDataURL(file);

            }
            else if (fileType === 'application/pdf') {

                preview.innerHTML = `
                    <iframe src="${URL.createObjectURL(file)}" 
                    style="width:100%; height:300px;"></iframe>
                `;

            } else {
                preview.innerHTML = `<p>File selected: ${file.name}</p>`;
            }

        });
    }

});


/* ================= DESCRIPTION MODAL FIX (IMPORTANT) ================= */
$(document).on('click', '.view-description', function () {
    let desc = $(this).data('description');
    $('#descriptionContent').html(desc);
});


/* ================= GRAPH FIX (IMPORTANT PART) ================= */
if (typeof memberChartData !== "undefined") {

    const ctx = document.getElementById('combinedChart');

    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: memberChartData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
}