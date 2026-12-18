@extends('admin.layouts.app')

@section('title', 'Projects')

@push('css')
<link rel="stylesheet" href="{{ asset('admin/assets/css/project.css') }}">
@endpush

@php
    use App\Helpers\PermissionHelper;
@endphp

@if(
    PermissionHelper::hasPermission('Projects', 'view_all') ||
    PermissionHelper::hasPermission('Projects', 'view_own')
)

@section('content')

@include('admin.partials.breadcrumb', [
'title' => 'Projects',
'breadcrumb' => [
['name' => 'Dashboard', 'url' => route('admin.dashboard')],
['name' => 'Projects']
]
])

<div class="content-wrapper">

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <div class="d-flex justify-content-between mb-3">

                <h5 class="mb-0">Project List</h5>
                 
                @if(PermissionHelper::hasPermission('Projects', 'add'))
                <a href="{{ route('admin.projects.create') }}" class="btn btn-success btn-sm">
                    + Add Project
                </a>
                 @endif

            </div>
            
            <form method="GET" action="{{ route('admin.projects.index') }}" id="filterForm">

<div class="row mb-3">

    {{-- Project Type --}}
    <div class="col-md-2">
        <select name="project_type" class="form-control">
            <option value="">Project Type</option>
            <option value="CTE" {{ request('project_type') == 'CTE' ? 'selected' : '' }}>CTE</option>
            <option value="CTO" {{ request('project_type') == 'CTO' ? 'selected' : '' }}>CTO</option>
            <option value="EC" {{ request('project_type') == 'EC' ? 'selected' : '' }}>EC</option>
        </select>
    </div>

    {{-- Stage --}}
    <div class="col-md-2">
        <select name="stage_id" class="form-control">
            <option value="">Stage</option>
            @foreach($stages as $stage)
                <option value="{{ $stage->id }}"
                    {{ request('stage_id') == $stage->id ? 'selected' : '' }}>
                    {{ $stage->stage_name }}
                </option>
            @endforeach
        </select>
    </div>

  @if(PermissionHelper::hasPermission('Projects', 'view_all'))
    {{-- Assigned Staff --}}
    <div class="col-md-3">
        <select name="staff_id" class="form-control">
            <option value="">Assigned Staff</option>

            @foreach($staffs as $staff)
                <option value="{{ $staff->id }}"
                    {{ request('staff_id') == $staff->id ? 'selected' : '' }}>
                    {{ $staff->name }}
                </option>
            @endforeach

        </select>
    </div>
    @endif
    
    {{-- Status --}}
    <div class="col-md-2">
        <select name="status" class="form-control">
            <option value="">Status</option>
    
            <option value="pending"
                {{ request('status') == 'pending' ? 'selected' : '' }}>
                Pending
            </option>
    
            <option value="in_progress"
                {{ request('status') == 'in_progress' ? 'selected' : '' }}>
                In Progress
            </option>
    
            <option value="hold"
                {{ request('status') == 'hold' ? 'selected' : '' }}>
                Hold
            </option>
    
            <option value="overdue"
                {{ request('status') == 'overdue' ? 'selected' : '' }}>
                Overdue
            </option>
    
            <option value="completed"
                {{ request('status') == 'completed' ? 'selected' : '' }}>
                Completed
            </option>

            <option value="rejected"
                {{ request('status') == 'rejected' ? 'selected' : '' }}>
                Rejected
            </option>
    
            <option value="cancelled"
                {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                Cancelled
            </option>
    
        </select>
    </div>
    
    <div class="col-md-2">
        <a href="{{ route('admin.projects.index') }}"
           class="btn btn-dark w-100"
           style="height:38px; line-height:24px;">
            Reset
        </a>
    </div>
    </div>
    
    </form>

            <div class="table-responsive">
                
                <table class="table table-bordered table-hover align-middle" id="projectTable">

                    <thead class="table-light">

                        <tr>
                            <th>#</th>
                            <th>Project Name</th>
                            <th>Project Type</th>
                            <th>Client Name</th>
                            <th>Company Name</th>
                            <th>Current stage</th>
                            <th>Assigned Staff</th>
                            <th>Expected Completion Date</th>
                            <th>Created Date</th>
                            <th>Last Updated</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($projects as $key => $project)

                        <tr>

            @php
                $isProjectLocked = in_array($project->status, ['completed', 'rejected']);
            @endphp

    {{-- # --}}
    <td>{{ $key + 1 }}</td>

    {{-- Project Name --}}
    <td>{{ $project->project_name }}</td>
    
    {{-- Project Type --}}
    <td>
        @if($project->project_type === 'EC')
            <span class="badge badge-info">EC</span>
        @elseif($project->project_type === 'CTE')
            <span class="badge badge-primary">CTE</span>
        @elseif($project->project_type === 'CTO')
            <span class="badge badge-warning text-white">CTO</span>
        @else
            <span class="badge badge-secondary">
                {{ $project->project_type ?? '-' }}
            </span>
        @endif
    </td>
    
        {{-- Client Name --}}
<td>
    <div class="d-flex align-items-center gap-2">

        @if(!empty($project->client?->image))
            <a href="{{ route('admin.clients.show', $project->client->id) }}">
                <img 
                    src="{{ asset($project->client->image) }}"
                    class="staff-avatar"
                    style="width:35px;height:35px;border-radius:50%;object-fit:cover;"
                    title="{{ $project->client->name }}"
                >
            </a>
        @else
    <a href="{{ route('admin.clients.show', $project->client->id) }}">
        <img
            src="{{ asset('admin/assets/images/samples/dummy-user.jpg') }}"
            class="staff-avatar"
            style="width:35px;height:35px;border-radius:50%;object-fit:cover;"
            title="{{ $project->client->name }}">
    </a>
    @endif

    </div>
</td>
 
    
       {{-- Company --}}
    <td>
        {{ $project->company->name ?? 'N/A' }}
    </td>
    
     {{-- Stage --}}
    <td>
        @php
            $stageId = $project->stage_id;
            $stageName = $project->stageRelation->stage_name ?? '-';
        @endphp
    
        <span class="badge stage-badge stage-{{ $stageId }}">
            {{ $stageName }}
        </span>
    </td>
    
      {{-- Assigned Staff --}}
    
      <td>

    @if(!empty($project->assigned_staff_ids))

        @php
            $staffIds = $project->assigned_staff_ids;

            if (is_string($staffIds)) {
                $staffIds = json_decode($staffIds, true);
            }

            if (!is_array($staffIds)) {
                $staffIds = [];
            }

            $assignedStaffUsers = \App\Models\User::whereIn('id', $staffIds)->get();

            $visibleStaffs = $assignedStaffUsers->take(3);

            $remaining = max($assignedStaffUsers->count() - 3, 0);
        @endphp

        <div class="staff-avatar-group">

            @foreach($visibleStaffs as $staff)

                @if($staff->image)

                    <a href="{{ route('admin.staff.show', $staff->id) }}">
                        <img
                            src="{{ asset($staff->image) }}"
                            class="staff-avatar"
                            title="{{ $staff->name }}">
                    </a>

              @else
                <a href="{{ route('admin.staff.show', $staff->id) }}">
                    <img
                        src="{{ asset('admin/assets/images/samples/dummy-user.jpg') }}"
                        class="staff-avatar"
                        title="{{ $staff->name }}">
                </a>
             @endif

            @endforeach

            @if($remaining > 0)
                <span class="staff-more">
                    +{{ $remaining }}
                </span>
            @endif

        </div>
    
       @else
        <a href="{{ route('admin.staff.show', $staff->id) }}">
            <img
                src="{{ asset('admin/assets/images/samples/dummy-user.jpg') }}"
                class="staff-avatar"
                title="{{ $staff->name }}">
        </a>
      @endif
    
    </td>



    {{-- Completion Date --}}
    <td>
        {{ \Carbon\Carbon::parse($project->expected_completion_date)->format('d M Y') }}
    </td>
    
      <td>
    {{ \Carbon\Carbon::parse($project->created_at)->format('d M Y H:i') }}
</td>

   {{-- Last Updated --}}
    <td>
        {{ $project->updated_at->format('d M Y H:i') }}
    </td>


    {{-- Status --}}
    <td>
     @php
$isOverdue =
    !in_array($project->status, ['completed', 'cancelled']) &&
    $project->expected_completion_date &&
    \Carbon\Carbon::parse($project->expected_completion_date)->lt(today());
@endphp
    
    @if($isOverdue)
        <span class="status-badge status-overdue">Overdue</span>
    @else
        <span class="status-badge status-{{ $project->status }}">
            {{ ucwords(str_replace('_', ' ', $project->status)) }}
        </span>
    @endif
    </td>
    
  

 
    {{-- Actions --}}
    <td class="text-nowrap">

    @if(
        PermissionHelper::hasPermission('Projects', 'view_all') ||
        PermissionHelper::hasPermission('Projects', 'view_own')
    )
        <a href="{{ route('admin.projects.show', $project->id) }}"
           class="btn btn-info btn-sm py-0 px-2">
            View
        </a>
    @endif

    @if(
    PermissionHelper::hasPermission('Projects', 'edit') &&
    !$isProjectLocked
    )
        <a href="{{ route('admin.projects.edit', $project->id) }}"
           class="btn btn-primary btn-sm py-0 px-2">
            Edit
        </a>
    @endif

    @if(
        PermissionHelper::hasPermission('Projects', 'assign_project') &&
        !$isProjectLocked
    )
    <button type="button"
            class="btn btn-warning btn-sm py-0 px-2"
            data-bs-toggle="modal"
            data-bs-target="#reassignStaffModal{{ $project->id }}">
        Reassign
    </button>
@endif

@php
$isOverdue =
    !in_array($project->status, ['completed', 'cancelled']) &&
    $project->expected_completion_date &&
    \Carbon\Carbon::parse($project->expected_completion_date)->lt(today());
@endphp

@if($isOverdue)

    <span class="btn btn-danger btn-sm py-0 px-2 d-inline-flex align-items-center justify-content-center text-nowrap"
          style="height:31px; min-width:106px;">
        Overdue
    </span>

        @elseif(
            PermissionHelper::hasPermission('Projects', 'change_status') &&
            !$isProjectLocked
        )

    <form action="{{ route('admin.projects.change-status', $project->id) }}"
          method="POST"
          class="d-inline">
        @csrf

        <select name="status"
                class="form-control form-control-sm d-inline w-auto project-status-select">
            <option value="pending" {{ $project->status == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="in_progress" {{ $project->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
            <option value="hold" {{ $project->status == 'hold' ? 'selected' : '' }}>Hold</option>
            <option value="completed" {{ $project->status == 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="cancelled" {{ $project->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
    </form>

@else

    <span class="badge
        @if($project->status == 'completed') badge-success
        @elseif($project->status == 'rejected') badge-danger
        @elseif($project->status == 'pending') badge-warning
        @elseif($project->status == 'in_progress') badge-info
        @elseif($project->status == 'hold') badge-secondary
        @elseif($project->status == 'cancelled') badge-dark
        @else badge-primary
        @endif
        py-2 px-3">
        {{ ucwords(str_replace('_', ' ', $project->status)) }}
    </span>

@endif

@if(
    PermissionHelper::hasPermission('Projects', 'delete') &&
    !$isProjectLocked
)
   <form action="{{ route('admin.projects.delete', $project->id) }}"
                                                        method="POST"
                                                        class="d-inline delete-form">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="button"
                                                                class="btn btn-danger btn-sm delete-btn">
                                                           Delete
                                                        </button>

                                                    </form>
                                                    @endif

</td>

</tr>

<div class="modal fade" id="reassignStaffModal{{ $project->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.projects.reassignStaff', $project->id) }}">
            @csrf

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Reassign Staff</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <label class="form-label fw-bold">Select Staff</label>

                    <select name="staff_ids[]" class="form-control" multiple required>
                        @php
    $assignedIdsForModal = $project->assigned_staff_ids ?? [];

    if (!is_array($assignedIdsForModal)) {
        $assignedIdsForModal = [];
    }
@endphp

@foreach($staffs as $staff)
    <option value="{{ $staff->id }}"
        {{ in_array($staff->id, $assignedIdsForModal) ? 'selected' : '' }}>
        {{ $staff->name }}
    </option>
@endforeach
                    </select>

                    <small class="text-muted">
                        Selected staff will replace old assigned staff.
                    </small>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-dark">
                        Save
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

@if(PermissionHelper::hasPermission('Projects', 'change_stage'))
<div class="modal fade" id="changeStageModal{{ $project->id }}" tabindex="-1">
    <div class="modal-dialog">

        <form method="POST" action="{{ route('admin.projects.saveStageUpdate') }}">
            @csrf

            <input type="hidden" name="project_id" value="{{ $project->id }}">

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Change Project Stage</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <label class="form-label fw-bold">Current Stage</label>
                    <input type="text"
                           class="form-control mb-3"
                           value="{{ $project->stageRelation->stage_name ?? '-' }}"
                           readonly>

                    <label class="form-label fw-bold">Select New Stage</label>
                    <select name="stage_id" class="form-control" required>
                        <option value="">Select Stage</option>

                        @foreach($stages as $stage)
                            <option value="{{ $stage->id }}"
                                {{ $project->stage_id == $stage->id ? 'selected' : '' }}>
                                {{ $stage->stage_name }}
                            </option>
                        @endforeach
                    </select>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-dark">
                        Update Stage
                    </button>
                </div>

            </div>

        </form>

    </div>
</div>
@endif

                        @empty

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@else

<div class="content-wrapper">
    <div class="alert alert-danger">
        <h5 class="mb-1">
            <i class="fa fa-ban"></i> Access Denied
        </h5>
        You do not have permission to view projects.
    </div>
</div>

@endif

@endsection

@push('scripts')
<script>
    $(document).ready(function() {

    $('#projectTable').DataTable({
    responsive: true,
    pageLength: 10,
    ordering: true,
    searching: true,
    lengthChange: true,
    autoWidth: false,
    });

    });

    $(document).on('click', '.delete-btn', function() {

        let form = $(this).closest('form');

        Swal.fire({
            title: "Are you sure?",
            text: "This record will be deleted!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it",
            cancelButtonText: "Cancel"
        }).then((result) => {

            if (result.isConfirmed) {
                form.submit();
            }

        });

    });
    
      $(document).ready(function () {

        // Force form submit debug
        $('#filterForm').on('submit', function(e) {
            console.log('FILTER FORM SUBMIT:', $(this).serialize());
        });

    });
    
    $(document).ready(function () {

    // Auto submit on input change
    $('#filterForm input, #filterForm select').on('change', function () {
        $('#filterForm').submit();
    });
    
   

});
</script>

<script>
$(document).on('focus', '.project-status-select', function () {
    $(this).data('old-value', $(this).val());
});

$(document).on('change', '.project-status-select', function () {
    let select = $(this);
    let form = select.closest('form');
    let oldValue = select.data('old-value');
    let newValue = select.val();

    Swal.fire({
        title: 'Are you sure?',
        text: 'Project status will be changed to ' + newValue.replace('_', ' ') + '.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Update',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        } else {
            select.val(oldValue);
        }
    });
});
</script>


@endpush