@extends('layouts.app')
@section('title') Project List @endsection

@section('css')
<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
<link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" rel="stylesheet" />
<link href="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" />
<link href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css" rel="stylesheet" />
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
    @slot('li_1') Projects @endslot
    @slot('title') Project List @endslot
@endcomponent



<div class="row">
   
    <!--end col-->
    <div class="col-xxl-3 col-sm-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="fw-medium text-muted mb-0">Pending Tasks</p>
                        <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value" data-target="{{ $pendingcount }}">{{ $pendingcount }}</span></h2>
                        <p class="mb-0 text-muted"><span class="badge bg-light text-danger mb-0">
                                <i class="ri-arrow-down-line align-middle"></i>{{ $pendingcount }}
                    </div>
                    <div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-warning-subtle text-warning rounded-circle fs-4">
                                <i class="mdi mdi-timer-sand"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div><!-- end card body -->
        </div>
    </div>
    <!--end col-->
    <div class="col-xxl-3 col-sm-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="fw-medium text-muted mb-0">Completed Tasks</p>
                        <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value" data-target="{{ $completecount }}">{{ $completecount }}</span></h2>
                        <p class="mb-0 text-muted"><span class="badge bg-light text-danger mb-0">
                                <i class="ri-arrow-down-line align-middle"></i> {{ $completecount }}
                    </div>
                    <div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-success-subtle text-success rounded-circle fs-4">
                                <i class="ri-checkbox-circle-line"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div><!-- end card body -->
        </div>
    </div>
    <!--end col-->
    <div class="col-xxl-3 col-sm-6">
    <div class="card card-animate">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="fw-medium text-muted mb-0">Review Tasks</p>
                    <h2 class="mt-4 ff-secondary fw-semibold">
                        <span class="counter-value" data-target="{{ $reviewcount }}">{{ $reviewcount }}</span>
                    </h2>
                    <p class="mb-0 text-muted">
                        <span class="badge bg-light text-success mb-0">
                            <i class="ri-arrow-up-line align-middle"></i> {{ $reviewcount }}
                        </span>
                    </p>
                </div>
                <div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-danger-subtle text-danger rounded-circle fs-4">
                            <i class="ri-task-line"></i> {{-- Changed icon from delete to task --}}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-xxl-3 col-sm-6">
    <div class="card card-animate">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="fw-medium text-muted mb-0">To Do Tasks</p>
                    <h2 class="mt-4 ff-secondary fw-semibold">
                        <span class="counter-value" data-target="{{ $todocount }}">{{ $todocount }}</span>
                    </h2>
                    <p class="mb-0 text-muted">
                        <span class="badge bg-light text-success mb-0">
                            <i class="ri-arrow-up-line align-middle"></i> {{ $todocount }}
                        </span>
                    </p>
                </div>
                <div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-primary-subtle text-primary rounded-circle fs-4">
                            <i class="ri-checkbox-circle-line"></i> {{-- Icon for To Do --}}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <!--end col-->
</div>



<div class="row">
    <div class="col-xl-12">
        <div class="card">
          <div class="card-header">
    <div class="row w-100 align-items-center">
        <div class="col-md-1">
            <h5 class="card-title mb-0">All Tasks</h5>
        </div>

        <div class="col-md-2">
            <select id="employeeFilter" class="form-select select2">
                <option value="">All Employees</option>
                @foreach($employees as $employee)
                    <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <select id="statusFilter" class="form-select select2">
                <option value="">All Status</option>
                <option value="Pending">Pending</option>
                <option value="Complete">Complete</option>
                <option value="Review">Review</option>
                <option value="To do">To do</option>
            </select>
        </div>
        <div class="col-md-2">

        </div > 
       

        <div class="col-md-5 text-end">
                        <a href="{{ route('kanban_board') }}" class="btn btn-primary">All Task</a>

            <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#addLabelModal" id="openLabelModal">Add Label</button>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">Add Task</a>
        </div>
    </div>
</div>
               </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered dt-responsive nowrap table-striped align-middle" id="project-table" style="width:100%">
                        <thead class="table-light">
                             <tr>
            <th>#</th>
            <th>Actions</th>
            <th>Title</th>
            <th>Related To</th>
            <th>Project</th>
            <th>Collaborator</th>
            <th>Start Date</th>
            <th>End Date</th>
              <th>Description</th>

            <th>Labels</th>
            <th>Status</th>
        </tr>
                        </thead>
                       <tbody id="taskTableBody">
        @foreach($tasks as $index => $task)
       
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>
                                <a href="{{ route('task.show', $task->id) }}" class="btn btn-sm btn-info"> <i class="ri-eye-line"></i></a>

                <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-warning">   <i class="ri-pencil-line"></i></a>
                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="d-inline mt-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger mt-2">
                         <i class="ri-delete-bin-line"></i>
                    </button>
                </form>
            </td>
            <td>{{ $task->title }}</td>
            <td>{{ $task->related_to }}</td>
            <td>{{ $task->project->project_name ?? '_' }}</td>
          



          
           <td>
</div>
    @php 
        $rawCollab = $task->collaborator;
        $collaboratorIds = is_array($rawCollab) ? $rawCollab : (is_string($rawCollab) ? (json_decode($rawCollab, true) ?: []) : []);
        $collaborators = [];

        foreach ($collaboratorIds ?? [] as $id) {
            $user = \App\Models\User::find(trim($id));
            if ($user) {
                $collaborators[] = $user;
            }
        }
    @endphp

    @if (count($collaborators))
                <div class="avatar-group">

        @foreach ($collaborators as $user)
           
        <img src="{{ asset('uploads/employees/' . $user->image) }}" 
             alt="{{ $user->name }}" 
             title="{{ $user->name }}"
             class="avatar">
  
        @endforeach
        </div>

    @else
        -
    @endif
</td>

            <td>{{ \Carbon\Carbon::parse($task->startdate)->format('d/m/Y') }}</td>
            <td>{{ \Carbon\Carbon::parse($task->enddate)->format('d/m/Y') }}</td>
  
<td>
    <a href="#" data-bs-toggle="modal" data-bs-target="#descriptionModal" class="text-decoration-none">
        <i class="ri-eye-line ms-2 text-primary fs-6" title="View Full Description"></i>
    </a>
</td>
       
            <td>
                @php $lbl = \App\Models\Label::find($task->label_id); @endphp
                @if($lbl)
                    <span class="badge" style="background-color: {{ $lbl->color }}">{{ $lbl->label_name }}</span>
                @endif
            </td>
            <td>
                <span class="badge bg-{{ $task->status == 'Pending' ? 'warning' : ($task->status == 'Completed' ? 'success' : 'info') }}">
                    {{ ucfirst($task->status) }}
                </span>
            </td>
        </tr>
        @endforeach
    </tbody>
                    </table>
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
        <div id="fullDescription">{!! $task->description !!}</div>
      </div>
    </div>
  </div>
</div>
<!-- Add Label Modal -->
<div class="modal fade" id="addLabelModal" tabindex="-1" aria-labelledby="addLabelModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="labelForm">
      @csrf
      <input type="hidden" name="table_name" value="tasks">
      <input type="hidden" name="owner_id" value="{{ Auth::id() }}">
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
            <div id="labelList" class="d-flex flex-wrap gap-2"></div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Add Label</button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script>
  $(document).on('click', '.change-status', function () {
    let projectId = $(this).data('project-id');
    let status = $(this).data('status');

    $.ajax({
      url: '/projects/' + projectId + '/update-status',
      type: 'POST',
      data: {
        _token: '{{ csrf_token() }}',
        status: status
      },
      success: function (response) {
        
            Swal.fire({
                title: 'Success!',
               text: 'Project status changed to ' + status.replace('_', ' '),
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
  location.reload(); // optional: remove if you update status in-place
});
// or update the status text dynamically
      },
      error: function (xhr) {
        alert('Error updating status');
      }
    });
  });
</script>
<script>
    $(document).ready(function () {
        $('#project-table').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
            responsive: true
        });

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
</script>
<script>
$(document).ready(function () {
    function loadLabels() {
        $.get('api/labels', function(response) {
            if (response.status) {
                const labels = response.data.filter(label => label.table_name === 'projects');
                let labelHTML = '';
                labels.forEach(label => {
                    labelHTML += `<span class="badge" style="background-color:${label.color};">${label.label_name}</span>`;
                });
                $('#labelList').html(labelHTML);
            }
        });
    }

    // Open modal and fetch labels
    $('#openLabelModal').on('click', function () {
        $('#labelForm')[0].reset();
        $('#labelErrors').addClass('d-none').html('');
        loadLabels();
    });

    // Submit label form
    $('#labelForm').on('submit', function (e) {
        e.preventDefault();
        const formData = $(this).serialize();

        $.ajax({
            url: 'api/labels',
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.status) {
                    loadLabels();
                    $('#labelForm')[0].reset();
                    $('#labelErrors').addClass('d-none').html('');
                }
            },
            error: function(xhr) {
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

    // Optional: Re-fetch labels when modal is shown
    $('#addLabelModal').on('shown.bs.modal', function () {
        loadLabels();
    });

    // Optional: Clear errors and form on close
    $('#addLabelModal').on('hidden.bs.modal', function () {
        $('#labelForm')[0].reset();
        $('#labelErrors').addClass('d-none').html('');
        $('#labelList').html('');
    });
});
</script>
@endsection
