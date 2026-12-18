
@php
    use App\Helpers\PermissionHelper;
    $isProjectLocked = in_array($project->status, ['completed', 'rejected']);
    $canGenerateForm = PermissionHelper::hasPermission('Forms', 'generate_form');
    $canAssignTask = PermissionHelper::hasPermission('Task Management', 'add');

    $isEcProject = strtoupper(trim($project->project_type ?? '')) === 'EC';
    $isInfrastructureProject = $isEcProject && ($project->ec_project_classification ?? '') === 'infrastructure';
    $isDraftingStage = (int) $project->stage_id >= 4;

    $formOneCount = isset($forms)
        ? $forms->where('form_type', 'form_1')->count()
        : 0;

    $formOneACount = isset($forms)
        ? $forms->where('form_type', 'form_1a')->count()
        : 0;
@endphp

<div class="tab-pane fade" id="forms">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">

            <div>
                <h5 class="mb-0">Project Forms</h5>

                <small class="text-muted">
                  
Portal form data preparation and internal review for this project.

                </small>
            </div>

            @if($isEcProject && $canGenerateForm && !$isProjectLocked)

                @if($isDraftingStage)
                    <button type="button"
                            class="btn btn-dark btn-sm"
                            id="generate-form-btn">
                        <i class="fa fa-plus"></i>
                        Prepare Portal Form Draft
                    </button>
                @else
                    <button type="button"
                            class="btn btn-secondary btn-sm"
                            disabled>
                        <i class="fa fa-lock"></i>
                        Available From Stage 4
                    </button>
                @endif

            @endif

        </div>

        <div class="card-body">

            {{-- CTE / CTO --}}
            @if(!$isEcProject)

                <div class="text-center py-5">
                    <i class="fa fa-folder-open fa-3x text-muted mb-3"></i>

                    <h6 class="text-muted mb-2">
                        Forms Not Applicable
                    </h6>

                    <p class="text-muted mb-0">
                        Form 1 and Form 1A are applicable only for
                        <strong>EC projects</strong>.
                    </p>

                    <p class="text-muted mb-3">
                        For {{ $project->project_type ?? 'this' }} project, please manage required files
                        from the <strong>Documents</strong> tab.
                    </p>

                    <a href="#documents"
                       class="btn btn-outline-dark btn-sm"
                       data-bs-toggle="tab">
                        <i class="fa fa-folder-open"></i>
                        Go To Documents
                    </a>
                </div>

            @else

                {{-- EC FORM AVAILABILITY --}}
                <div class="row mb-4">

                    <div class="col-md-6 mb-3">
                        <div class="border rounded p-3 h-100">

                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1">
                                        <i class="fa fa-file-alt text-primary"></i>
                                        Form 1
                                    </h6>

                                    <small class="text-muted">
                                        Developer scope, project details and supporting documents.
                                    </small>
                                </div>

                                <span class="badge badge-primary">
                                    {{ $formOneCount }} Generated
                                </span>
                            </div>

                            <hr>

                            <small class="text-success d-block">
                                Applicable for this EC project.
                            </small>

                        </div>
                    </div>

<div class="col-md-6 mb-3">
    <div class="border rounded p-3 h-100 {{ !$isInfrastructureProject ? 'bg-light' : '' }}">

        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h6 class="mb-1">
                    <i class="fa fa-building text-success"></i>
                    Form 1A
                </h6>

                <small class="text-muted">
                    Detailed infrastructure development and architect-related EC information.
                </small>
            </div>

            @if($isInfrastructureProject)
                <span class="badge badge-success">
                    {{ $formOneACount }} Generated
                </span>
            @else
                <span class="badge badge-secondary">
                    Infrastructure Only
                </span>
            @endif
        </div>

        <hr>

        @if($isInfrastructureProject)
            <small class="text-success d-block">
                Applicable for this EC Infrastructure Development project.
            </small>
        @else
            <small class="text-muted d-block">
                Form 1A is applicable only for EC Infrastructure Development projects.
            </small>
        @endif

    </div>
</div>

                </div>

                {{-- STAGE MESSAGE --}}
                @if(!$isDraftingStage)

                    <div class="alert alert-warning">
                        <i class="fa fa-info-circle"></i>

                        Forms can be generated from
                        <strong>Stage 4 — Application Drafting</strong>.

                        Current stage:
                        <strong>{{ $project->stageRelation->stage_name ?? '-' }}</strong>
                    </div>

                @endif

                {{-- FORMS TABLE --}}
                @if(isset($forms) && $forms->count())

                    <div class="table-responsive">

                        <table class="table table-bordered align-middle mb-0">

                            <thead class="bg-light">
                                <tr>
                                    <th width="5%">#</th>
                                    <th>Form Type</th>
                                    <th>Version</th>
                                    <th>Generated By</th>
                                    <th>Generated Date</th>
                                    <th>Review Task</th>
                                    <th width="260">Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($forms as $key => $form)

                                  @php
                                      $reviewTask = $projectTasks
                                        ->where('project_id', $project->id)
                                        ->where('task_type', 'final_review')
                                        ->where('form_data_id', $form->id)
                                        ->first();
                                    @endphp

                                    <tr>
                                        <td>{{ $key + 1 }}</td>

                                        <td>
                                            @if($form->form_type === 'form_1')
                                                <span class="badge badge-primary">
                                                    FORM 1
                                                </span>
                                            @else
                                                <span class="badge badge-success">
                                                    FORM 1A
                                                </span>
                                            @endif
                                        </td>

                                        <td>V{{ $form->version ?? 1 }}</td>

                                        <td>{{ $form->generatedBy->name ?? 'System' }}</td>

                                        <td>
                                            {{ $form->generated_at
                                                ? \Carbon\Carbon::parse($form->generated_at)->format('d M Y h:i A')
                                                : '-' }}
                                        </td>

                                        <td>
                                            @if(!$reviewTask)
                                                <span class="badge badge-secondary">
                                                    Not Assigned
                                                </span>
                                            @elseif($reviewTask->status === 'pending')
                                                <span class="badge badge-warning">
                                                    Review Pending
                                                </span>
                                            @elseif($reviewTask->status === 'in_progress')
                                                <span class="badge badge-info">
                                                    Review In Progress
                                                </span>
                                            @elseif($reviewTask->status === 'completed')
                                                <span class="badge badge-success">
                                                    Review Completed
                                                </span>
                                            @else
                                                <span class="badge badge-dark">
                                                    {{ ucfirst($reviewTask->status) }}
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="d-flex gap-2 flex-wrap">

                                                @if(
                                                    PermissionHelper::hasPermission('Forms', 'view_all') ||
                                                    PermissionHelper::hasPermission('Forms', 'view_own')
                                                )
                                                    <a href="{{ route('admin.projects.forms.view', $form->id) }}"
                                                       class="btn btn-sm btn-info">
                                                        
                                                        Preview
                                                    </a>
                                                @endif

                                                @if(
                                                    PermissionHelper::hasPermission('Forms', 'edit_form') &&
                                                    !$isProjectLocked
                                                )
                                                    <a href="{{ route('admin.projects.forms.edit', $form->id) }}"
                                                       class="btn btn-sm btn-warning">
                                                        
                                                        Edit
                                                    </a>
                                                @endif

                                                @if(PermissionHelper::hasPermission('Forms', 'download_form'))
                                                    <a href="{{ route('admin.projects.forms.pdf', $form->id) }}"
                                                       target="_blank"
                                                       class="btn btn-sm btn-success">
                                                        <i class="fa fa-file-pdf"></i>
                                                        PDF
                                                    </a>
                                                @endif

                                                @if($canAssignTask && !$isProjectLocked)

                                            @if(!$reviewTask)
                                                <button type="button"
                                                        class="btn btn-sm btn-dark assignReviewTaskBtn"
                                                        data-form-id="{{ $form->id }}"
                                                        data-form-type="{{ strtoupper(str_replace('_', ' ', $form->form_type)) }}"
                                                        data-project-id="{{ $project->id }}">
                                                    Review Task
                                                </button>

                                            @elseif($reviewTask->status === 'completed')
                                                <button type="button"
                                                        class="btn btn-sm btn-success"
                                                        disabled>
                                                    <i class="fa fa-check"></i> Review Completed
                                                </button>

                                            @else
                                                <a href="{{ route('admin.tasks.edit', $reviewTask->id) }}"
                                                class="btn btn-sm btn-primary">
                                                    <i class="fa fa-edit"></i> Edit Review Task
                                                </a>
                                            @endif

                                        @endif

                                            </div>
                                        </td>
                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="text-center py-5">

                        <i class="fa fa-file-alt fa-3x text-muted mb-3"></i>

                        <h6 class="text-muted mb-2">
                            No Forms Generated
                        </h6>

                        @if($isDraftingStage)
                            <small class="text-muted">
                                
                                Prepare Form 1 draft for portal submission.
                                
                                @if($isInfrastructureProject)
                                    Form 1A is also applicable for this Infrastructure Development project.
                                @endif

                            </small>
                        @else
                            <small class="text-muted">
                                Form generation will be available at Stage 4 — Application Drafting.
                            </small>
                        @endif

                    </div>

                @endif

            @endif

        </div>

    </div>

</div>

{{-- EC GENERATE FORM MODAL --}}
@if($isEcProject && $canGenerateForm)

<div class="modal fade"
     id="generateFormModal"
     tabindex="-1"
     aria-labelledby="generateFormModalLabel"
     aria-hidden="true">

    <div class="modal-dialog">

        <form action="{{ route('admin.projects.forms.generate', $project->id) }}"
              method="POST">

            @csrf

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="generateFormModalLabel">
                        Prepare EC Portal Form Draft
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                    </button>
                </div>

                <div class="modal-body">

                    <div class="alert alert-light border small">
                        
                        <strong>Project Type:</strong> EC
                        <br>
                        
                        @if($isInfrastructureProject)
                            Form 1 and Form 1A are available for this Infrastructure Development project.
                        @else
                            Form 1 is available for this EC project.
                        @endif
                       

                    </div>

                    <div class="form-group mb-3">
                        <label class="fw-bold">
                            Form Type <span class="text-danger">*</span>
                        </label>

                        <select name="form_type"
                                class="form-control"
                                required>
                            
                                <option value="">Select Form Type</option>
                                <option value="form_1">Form 1</option>
                                
                                @if($isInfrastructureProject)
                                    <option value="form_1a">Form 1A</option>
                                @endif


                        </select>
                    </div>

                    <div class="form-group">
                        <label class="fw-bold">Notes</label>

                        <textarea name="notes"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Optional notes"></textarea>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit"
                            class="btn btn-dark">
                        <i class="fa fa-file"></i>
                        
                        Save Portal Draft

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endif

{{-- EC FORM REVIEW TASK MODAL --}}
@if($isEcProject && $canAssignTask)

<div class="modal fade"
     id="assignReviewTaskModal"
     tabindex="-1"
     aria-labelledby="assignReviewTaskModalLabel"
     aria-hidden="true">

    <div class="modal-dialog">

        <form action="{{ route('admin.tasks.store') }}"
              method="POST">

            @csrf

            <input type="hidden" name="project_id" value="{{ $project->id }}">
            <input type="hidden" name="status" value="pending">
            <input type="hidden" name="task_type" value="final_review">
            <input type="hidden" name="form_data_id" id="review_form_data_id">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title" id="assignReviewTaskModalLabel">
                        Assign Form Review Task
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="form-group mb-3">
                        <label class="fw-bold">
                            Assign To <span class="text-danger">*</span>
                        </label>

                        <select name="assigned_to_user_id"
                                class="form-control"
                                required>
                            <option value="">Select Staff</option>

                            @foreach($assignedStaffs as $staff)
                                <option value="{{ $staff->id }}">
                                    {{ $staff->name }} - {{ $staff->role->role ?? '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label class="fw-bold">
                            Task Title <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="title"
                               class="form-control"
                               placeholder="Enter task title"
                               required>
                    </div>

                    <div class="form-group mb-3">
                        <label class="fw-bold">Description</label>

                        <textarea name="description"
                                  rows="4"
                                  class="form-control"
                                  placeholder="Enter form review instructions"></textarea>
                    </div>

                    <div class="form-group">
                        <label class="fw-bold">Due Date</label>

                        <input type="date"
                               name="due_date"
                               class="form-control">
                    </div>

                    <div class="form-group mt-3">
                        <label class="fw-bold">Priority</label>

                        <select name="priority" class="form-control">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high" selected>High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit"
                            class="btn btn-dark">
                        Assign Task
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endif

@push('scripts')
<script>
$(document).on('click', '#generate-form-btn', function () {
    let modalElement = document.getElementById('generateFormModal');

    if (window.bootstrap && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(modalElement).show();
    } else {
        $('#generateFormModal').modal('show');
    }
});

$(document).on('click', '.assignReviewTaskBtn', function () {
    let formId = $(this).data('form-id');

    $('#review_form_data_id').val(formId);

    let modalElement = document.getElementById('assignReviewTaskModal');

    if (window.bootstrap && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(modalElement).show();
    } else {
        $('#assignReviewTaskModal').modal('show');
    }
});
</script>
@endpush

