@extends('layouts.app')
@section('title') Task List @endsection

@section('css')


<style>
  
     .avatar-group {
        display: flex;
        align-items: center;
    }
    .avatar-group .avatar {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #fff;
        margin-left: -10px;
        transition: transform 0.2s, z-index 0.2s;
        position: relative;
        z-index: 1;
    }
    .avatar-group .avatar:hover {
        transform: scale(1.2);
        z-index: 10;
        cursor: pointer;
    }
</style>
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Task @endslot
    @slot('title') Task List @endslot
@endcomponent



<div class="row">

    <!-- Pending -->
    <div class="col-xxl-3 col-sm-6">
        <div class="card card-animate">
            <div class="card-body">
                <p class="fw-medium text-muted mb-0">Pending</p>
                <h2 class="mt-3 fw-semibold">{{ $pendingcount }}</h2>
                <span class="badge bg-warning-subtle text-warning">Pending Tasks</span>
            </div>
        </div>
    </div>

    <!-- In Progress -->
    <div class="col-xxl-3 col-sm-6">
        <div class="card card-animate">
            <div class="card-body">
                <p class="fw-medium text-muted mb-0">In Progress</p>
                <h2 class="mt-3 fw-semibold">{{ $inprogresscount }}</h2>
                <span class="badge bg-primary-subtle text-primary">Working</span>
            </div>
        </div>
    </div>

    <!-- Hold -->
    <div class="col-xxl-3 col-sm-6">
        <div class="card card-animate">
            <div class="card-body">
                <p class="fw-medium text-muted mb-0">Hold</p>
                <h2 class="mt-3 fw-semibold">{{ $holdcount }}</h2>
                <span class="badge bg-dark-subtle text-dark">Paused</span>
            </div>
        </div>
    </div>

    <!-- Completed -->
    <div class="col-xxl-3 col-sm-6">
        <div class="card card-animate">
            <div class="card-body">
                <p class="fw-medium text-muted mb-0">Completed</p>
                <h2 class="mt-3 fw-semibold">{{ $completecount }}</h2>
                <span class="badge bg-success-subtle text-success">Done</span>
            </div>
        </div>
    </div>

</div>



 @php
$permission = DB::table('permissions')->where('role_id',Auth::user()->role_id)->first();

@endphp

<div class="row">
    <div class="col-xl-12">
        <div class="card">
          <div class="card-header">
    <div class="row w-100 align-items-center">
        <div class="col-md-1">
            <h5 class="card-title mb-0">All Tasks</h5>
        </div>
            @if( Auth::user()->is_admin == 'ADM')

        <div class="col-md-2">
            <select id="employeeFilter" class="form-select select2">
                <option value="">All Employees</option>
                @foreach($employees as $employee)
                    <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                @endforeach
            </select>

        </div>
                    @endif

        
        <div class="col-md-2">
    <select id="statusFilter" class="form-select select2">
        <option value="">All Status</option>
        <option value="Pending">Pending</option>
        <option value="In Progress">In Progress</option>
        <option value="Hold">Hold</option>
        <option value="Complete">Complete</option>
        <option value="Closed">Closed</option>
    </select>
</div>
        <div class="col-md-2">

        </div > 

        @if(Auth::user()->is_admin != 'ADM')
            <div class="col-md-2">

        </div > 
        @endif
       

        <div class="col-md-5 text-end">
                        <a href="{{ route('kanban_board') }}" class="btn btn-primary">All Task</a>

            <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#addLabelModal" id="openLabelModal">Add Label</button>
           @if(   Auth::user()->is_admin == 'ADM' || $permission->task_add == 2)
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">Add Task</a>
            @endif
        </div>
    </div>
</div>
              

            <div class="card-body">
                <div class="table-responsive">

<div class="table-responsive">
    <table class="table table-bordered table-striped align-middle nowrap" id="project-table" style="width:100%">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Start/Action</th>
                <th>Actions</th>
                <th>Title</th>
                <!--<th>Total Time</th>-->
                <th>Project</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Created By</th>
                <th>Collaborator</th>
                <th>Description</th>
                <th>Labels</th>
                <th>Status</th>
                <th>Related To</th>
                <th>File</th>
                

            </tr>
        </thead>
        <tbody id="taskTableBody"></tbody>
    </table>
</div>


                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="descriptionModal" tabindex="-1" aria-labelledby="descriptionModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="descriptionModalLabel">Description</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="fullDescription"></div> {{-- Will be set via JS --}}
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="addLabelModal" tabindex="-1" aria-labelledby="addLabelModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="labelForm">
      @csrf
      <input type="hidden" name="table_name" value="tasks">
      <input type="hidden" name="company_id" value="{{ Auth::id() }}">
      <input type="hidden" id="label_id" name="label_id"> <!-- used for edit -->
      
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addLabelModalLabel">Add Label</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <div id="labelErrors" class="alert alert-danger d-none"></div>

          <div class="mb-3">
            <label for="label_name" class="form-label">Label Name</label>
            <input type="text" name="label_name" class="form-control" id="label_name">
          </div>

          <div class="mb-3">
            <label for="color" class="form-label">Color</label>
            <input type="color" name="color" class="form-control form-control-color" id="color" value="#563d7c" title="Choose label color">
          </div>

          <div class="mb-3">
            <label class="form-label">Existing Labels</label>
            <div id="labelList" class="d-flex flex-wrap gap-2">
              <!-- Labels will be appended here via JS -->
             
              <div class="badge d-flex align-items-center" style="background-color:#28a745;">
                  <i class="ri-pencil-line text-white me-1 edit-label" data-id="1"></i>
                  <i class="ri-delete-bin-line text-white delete-label" data-id="1"></i>
              </div>
           
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="labelSubmitBtn">Add Label</button>
        </div>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="remarkModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5>Enter Remark</h5>
      </div>
      <div class="modal-body">
        <textarea id="remarkText" class="form-control" placeholder="Enter remark"></textarea>
        <input type="hidden" id="remarkTaskId">
        <input type="hidden" id="remarkStatus">
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" id="saveRemarkBtn">Submit</button>
      </div>
    </div>
  </div>
</div>

<!--///////////////// model /////////////////-->
<div class="modal fade" id="fileModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Task Files</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div id="fileModalContent" class="d-flex flex-wrap gap-3"></div>
      </div>

    </div>
  </div>
</div>
@endsection

@section('script')

<script>
    $(document).on('click', '.view-files', function () {

    let files = $(this).data('files');
    let container = $('#fileModalContent');

    container.html('');

    if (!files) return;

    let fileArray = files.split(',');

    fileArray.forEach(function(file) {

        file = file.trim();

        let url = '/' + file; // important fix
        let ext = file.split('.').pop().toLowerCase();

        if (['jpg','jpeg','png','gif','webp'].includes(ext)) {

            container.append(`
                <a href="${url}" target="_blank">
                    <img src="${url}" style="width:120px;height:120px;object-fit:cover;border-radius:8px;">
                </a>
            `);

        } else if (ext === 'pdf') {

            container.append(`
                <a href="${url}" target="_blank" class="btn btn-danger btn-sm m-1">
                    PDF File
                </a>
            `);

        } else {

            container.append(`
                <a href="${url}" target="_blank" class="btn btn-primary btn-sm m-1">
                    Download File
                </a>
            `);
        }
    });
});
</script>

 <script>
    $(document).on('click', '.view-description', function () {
        let htmlContent = $(this).data('description');
$('#fullDescription').html(htmlContent); 
    });
</script>
  <script>
    $(document).ready(function() {
        $('#employeeFilter').select2({
            placeholder: "Select Employee",
            allowClear: true
        });
    });
     $(document).ready(function() {
        $('#statusFilter').select2({
            placeholder: "Select Status",
            allowClear: true
        });
    });
</script>

<script>
$(document).ready(function () {
    function fetchTasks(page = 1) {
        const employee_id = $('#employeeFilter').val();
        const status = $('#statusFilter').val();

        $.ajax({
            url: "{{ route('tasks.fetch') }}",
            type: "GET",
            data: {
                page: page,
                employee_id: employee_id,
                status: status
            },
            success: function (res) {
                console.log('res' , res);
                $('#taskTableBody').html(res.tbody);
                $('#paginationLinks').html(res.pagination);
            }
        });
    }

    // Filters change
    $('#employeeFilter, #statusFilter').on('change', function () {
        fetchTasks();
    });

    // Pagination click
    $(document).on('click', '#paginationLinks .pagination a', function (e) {
        e.preventDefault();
        const page = $(this).attr('href').split('page=')[1];
        fetchTasks(page);
    });
});
</script>



<meta name="csrf-token" content="{{ csrf_token() }}">

<script>
$(document).on('change', '.change-status', function () {
    const $sel   = $(this);
    const url    = $sel.data('url');
    const status = $sel.val();

    $sel.prop('disabled', true); // disable select while updating

    $.post({
        url,
        data: {
            status,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success() {
            Swal.fire({
                title: 'Success!',
                text: 'Status Updated',
                icon: 'success',
                confirmButtonText: 'OK'
            });

            $('#project-table').DataTable().table.ajax.reload(null, false);
            
        },
        error(xhr) {
            toastr.error(xhr.responseJSON?.message || 'Something went wrong');
        },
        complete() {
            $sel.prop('disabled', false); // re-enable after success/failure
        }
    });
});

</script>



<script>
    $(document).ready(function () {
    const table = $('#project-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('tasks.fetch') }}",
            data: function (d) {
                d.employee_id = $('#employeeFilter').val();
                d.status = $('#statusFilter').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'action_btn', name: 'action_btn', orderable: false, searchable: false },
            { data: 'actions', name: 'actions', orderable: false, searchable: false },
            { data: 'title', name: 'title' },
            { data: 'project', name: 'project.project_name' },
           { data: 'startdate', name: 'from_date' },
{ data: 'enddate', name: 'to_date' },
            { data: 'created_by', name: 'auth.name' },
            { data: 'collaborators', name: 'collaborators', orderable: false, searchable: false },
            { data: 'description', name: 'description', orderable: false, searchable: false },
            { data: 'label', name: 'label', orderable: false, searchable: false },
            { data: 'status', name: 'status' },
            { data: 'related_to', name: 'related_to' },
            { data: 'file', name: 'file', orderable: false, searchable: false },
            

        ],
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
        responsive: true
    });

    $('#employeeFilter, #statusFilter').change(function () {
        table.ajax.reload();
    });
});


$(document).on('click', '.start-task', function () {
    updateStatus($(this).data('id'), 'In Progress');
});

$(document).on('click', '.hold-task', function () {
    $('#remarkTaskId').val($(this).data('id'));
    $('#remarkStatus').val('Hold'); 
    $('#remarkText').val('');
    $('#remarkModal').modal('show');
});

$(document).on('click', '.resume-task', function () {
    updateStatus($(this).data('id'), 'In Progress');
});

$(document).on('click', '.close-task', function () {
    updateStatus($(this).data('id'), 'Closed');
});

// Complete + Reassign → remark modal
$(document).on('click', '.complete-task', function () {
    $('#remarkTaskId').val($(this).data('id'));
    $('#remarkStatus').val('Complete');
    $('#remarkText').val('');
    $('#remarkModal').modal('show');
});

$(document).on('click', '.reassign-task', function () {
    $('#remarkTaskId').val($(this).data('id'));
    $('#remarkStatus').val('Reassign');
    $('#remarkText').val('');
    $('#remarkModal').modal('show');
});

function updateStatus(id, status) {
    $.post({
        url: '/task/update-status/' + id,
        data: {
            status: status,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function (res) {
            console.log(res);
            $('#project-table').DataTable().ajax.reload();
        },
        error: function (xhr) {
            console.log('ERROR:', xhr.responseText);
            alert(xhr.responseJSON?.message);
        }
    });
}

$('#saveRemarkBtn').click(function () {
    let id = $('#remarkTaskId').val();
    let status = $('#remarkStatus').val();
    let remark = $('#remarkText').val();

    if (!remark) {
        alert('Remark required');
        return;
    }

    $.post('/task/update-status/' + id, {
        status: status,
        remark: remark,
        _token: $('meta[name="csrf-token"]').attr('content')
    }, function () {
        $('#remarkModal').modal('hide');
        $('#project-table').DataTable().ajax.reload();
    });
});
</script>

<script>
    $(document).ready(function () {
      

        @if(session('success'))
        Swal.fire({
            title: 'Success!',
            text: '{{ session('success') }}',
            icon: 'success',
            confirmButtonText: 'OK'
        });
        @endif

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

$(document).ready(function () {

    let currentEditLabelId = null; // To keep track of editing

    function loadLabels() {
        $.get('api/labels', function (response) {
            if (response.status) {
                const labels = response.data.filter(label => label.table_name === 'tasks');
                let labelHTML = '';
                labels.forEach(label => {
                    labelHTML += `
                        <span class="badge d-flex align-items-center gap-1 text-white" style="background-color:${label.color};">
                            <span>${label.label_name}</span>
                            <i class="ri-pencil-line edit-label" style="cursor:pointer;" data-id="${label.id}" data-name="${label.label_name}" data-color="${label.color}"></i>
                            <i class="ri-delete-bin-line delete-label" style="cursor:pointer;" data-id="${label.id}"></i>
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

    // Submit (Add or Update)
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

    // Edit handler (using delegated event)
    $('#labelList').on('click', '.edit-label', function () {
        const labelId = $(this).data('id');
        const labelName = $(this).data('name');
        const labelColor = $(this).data('color');

        $('#label_name').val(labelName);
        $('#color').val(labelColor);
        currentEditLabelId = labelId;
        $('#labelSubmitBtn').text('Update Label');
    });

    // Delete handler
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

</script>
@endsection
