@extends('admin.layouts.app')

@section('title', 'Task Management')

@php
use App\Helpers\PermissionHelper;
@endphp

@if(
    PermissionHelper::hasPermission('Task Management', 'view_all') ||
    PermissionHelper::hasPermission('Task Management', 'view_own')
)

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Task Management',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['name' => 'Tasks']
    ]
])

<div class="content-wrapper">

    <div class="row">

        <div class="col-lg-12 grid-margin stretch-card">

            <div class="card">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <h4 class="card-title mb-0">
                            Task List
                        </h4>

                        @if(PermissionHelper::hasPermission('Task Management', 'add'))
                            <a href="{{ route('admin.tasks.create') }}" class="btn btn-success">
                                <i class="fa fa-plus"></i> Add Task
                            </a>
                        @endif

                    </div>

                    <form method="GET" action="{{ route('admin.tasks.index') }}" id="taskFilterForm">

                        <div class="row mb-3">

                            <div class="col-md-3">
                                <select name="status" id="statusFilter" class="form-control">
                                    <option value="">All Status</option>

                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>

                                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>
                                        In Progress
                                    </option>

                                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                                        Completed
                                    </option>

                                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                                        Cancelled
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <select name="priority" id="priorityFilter" class="form-control">
                                    <option value="">All Priority</option>

                                    <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>
                                        Low
                                    </option>

                                    <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>
                                        Medium
                                    </option>

                                    <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>
                                        High
                                    </option>

                                    <option value="urgent" {{ request('priority') == 'urgent' ? 'selected' : '' }}>
                                        Urgent
                                    </option>
                                </select>
                            </div>
                            
                            <div class="col-md-2">
                                <a href="{{ route('admin.tasks.index') }}"
                                   class="btn btn-dark w-100"
                                   style="height:38px; line-height:24px;">
                                    Reset
                                </a>
                            </div>

                        </div>

                    </form>

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped" id="taskTable">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Project</th>
                                    <th>Title</th>
                                    <th>Assigned To</th>
                                    <th>Assigned By</th>
                                    <th>Due Date</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($tasks as $key => $task)

                                    <tr>

                                    @php
                                    $isProjectLocked = in_array(
                                        $task->project->status ?? null,
                                        ['completed', 'rejected']
                                    );
                                @endphp

                                        <td>{{ $key + 1 }}</td>

                                        <td>
                                            {{ $task->project->project_name ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $task->title }}
                                        </td>

                                     <td>
                                            @php
                                                $staff = $task->assignedTo;
                                            @endphp
                                        
                                            @if($staff)
                                                <a href="{{ route('admin.staff.show', $staff->id) }}"
                                                   title="{{ $staff->name }}">
                                                    <img src="{{ $staff->image
                                                            ? asset($staff->image)
                                                            : asset('admin/assets/images/samples/dummy-user.jpg') }}"
                                                         alt="{{ $staff->name }}"
                                                         style="width:35px;height:35px;border-radius:50%;object-fit:cover;">
                                                </a>
                                            @else
                                                <span class="text-muted">Unassigned</span>
                                            @endif
                                        </td>

                                        <td>
                                            {{ $task->assignedBy->name ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $task->due_date
                                                ? \Carbon\Carbon::parse($task->due_date)->format('d M Y')
                                                : '-' }}
                                        </td>

                                        <td>
                                            @if($task->priority == 'urgent')
                                                <span class="badge badge-danger" style="display:inline-block;width:90px;text-align:center;">Urgent</span>
                                            @elseif($task->priority == 'high')
                                                <span class="badge badge-warning" style="display:inline-block;width:90px;text-align:center;">High</span>
                                            @elseif($task->priority == 'medium')
                                                <span class="badge badge-info" style="display:inline-block;width:90px;text-align:center;">Medium</span>
                                            @else
                                                <span class="badge badge-secondary" style="display:inline-block;width:90px;text-align:center;">Low</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if($task->status == 'pending')
                                                <span class="badge badge-warning" style="display:inline-block;width:90px;text-align:center;">Pending</span>
                                            @elseif($task->status == 'in_progress')
                                                <span class="badge badge-info" style="display:inline-block;width:90px;text-align:center;">In Progress</span>
                                            @elseif($task->status == 'completed')
                                                <span class="badge badge-success" style="display:inline-block;width:90px;text-align:center;">Completed</span>
                                            @else
                                                <span class="badge badge-danger" style="display:inline-block;width:90px;text-align:center;">Cancelled</span>
                                            @endif
                                        </td>

                                        <td>
                                            {{ $task->created_at
                                                ? $task->created_at->format('d M Y')
                                                : '-' }}
                                        </td>

                                        <td class="d-flex gap-2">

                                            <a href="{{ route('admin.tasks.show', $task->id) }}"
                                               class="btn btn-info btn-sm">
                                                View
                                            </a>

                                           @if(
                                                PermissionHelper::hasPermission('Task Management', 'edit') &&
                                                !$isProjectLocked &&
                                                !in_array($task->status, ['completed', 'cancelled'])
                                            )
                                                <a href="{{ route('admin.tasks.edit', $task->id) }}"
                                                   class="btn btn-primary btn-sm">
                                                    Edit
                                                </a>
                                            @endif

                                            @if(
                                                PermissionHelper::hasPermission('Task Management', 'delete') &&
                                                !$isProjectLocked
                                            )
                                                <form action="{{ route('admin.tasks.delete', $task->id) }}"
                                                      method="POST"
                                                      class="delete-form">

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

                                @empty
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@else

<div class="content-wrapper">
    <div class="alert alert-danger">
        <h5><i class="fa fa-ban"></i> Access Denied</h5>
        You do not have permission to view task management.
    </div>
</div>

@endif

@endsection

@push('scripts')

<script>

$('#statusFilter, #priorityFilter').on('change', function () {
    $('#taskFilterForm').submit();
});

$(document).ready(function () {

    $('#taskTable').DataTable({
        responsive: true,
        pageLength: 10,
        ordering: true,
        searching: true,
        lengthChange: true,
        autoWidth: false,
    });

    $(document).on('click', '.delete-btn', function () {

        let form = $(this).closest('form');

        Swal.fire({
            title: "Are you sure?",
            text: "This task will be deleted!",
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

});
</script>

@endpush