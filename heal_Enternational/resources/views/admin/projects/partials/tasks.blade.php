<div class="tab-pane fade" id="tasks">

@php
    $isProjectLocked = in_array($project->status, ['completed', 'rejected']);
@endphp

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Project Tasks</h5>
                <small class="text-muted">Tasks related to this project</small>
            </div>

            @if(
                \App\Helpers\PermissionHelper::hasPermission('Task Management', 'add') &&
                !$isProjectLocked
            )
                <a href="{{ route('admin.tasks.create') }}"
                   class="btn btn-dark btn-sm">
                    <i class="fa fa-plus"></i> Add Task
                </a>
            @endif
        </div>

        <div class="card-body">

            @if(isset($projectTasks) && $projectTasks->count())

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">

                        <thead class="bg-light">
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Assigned To</th>
                                <th>Due Date</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th width="160">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($projectTasks as $key => $task)
                                <tr>
                                    <td>{{ $key + 1 }}</td>

                                    <td>{{ $task->title }}</td>

                                    <td>{{ $task->assignedTo->name ?? '-' }}</td>

                                    <td>
                                        {{ $task->due_date
                                            ? \Carbon\Carbon::parse($task->due_date)->format('d M Y')
                                            : '-' }}
                                    </td>

                                    <td>
                                        @if($task->priority == 'urgent')
                                            <span class="badge badge-danger">Urgent</span>
                                        @elseif($task->priority == 'high')
                                            <span class="badge badge-warning">High</span>
                                        @elseif($task->priority == 'medium')
                                            <span class="badge badge-info">Medium</span>
                                        @else
                                            <span class="badge badge-secondary">Low</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($task->status == 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif($task->status == 'in_progress')
                                            <span class="badge badge-info">In Progress</span>
                                        @elseif($task->status == 'completed')
                                            <span class="badge badge-success">Completed</span>
                                        @else
                                            <span class="badge badge-danger">Cancelled</span>
                                        @endif
                                    </td>

                                    <td class="text-nowrap">
                                        @if(
                                        \App\Helpers\PermissionHelper::hasPermission('Task Management', 'view_all') ||
                                        \App\Helpers\PermissionHelper::hasPermission('Task Management', 'view_own')
                                        )
                                        <a href="{{ route('admin.tasks.show', $task->id) }}"
                                           class="btn btn-info btn-sm">
                                            View
                                        </a>
                                        @endif

                                        @if(
                                            \App\Helpers\PermissionHelper::hasPermission('Task Management', 'edit') &&
                                            !$isProjectLocked
                                        )
                                            <a href="{{ route('admin.tasks.edit', $task->id) }}"
                                               class="btn btn-primary btn-sm">
                                                Edit
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            @else

                <div class="text-center py-5">
                    <i class="fa fa-list-check fa-3x text-muted mb-3"></i>

                    <h5 class="text-muted">
                        No tasks found for this project
                    </h5>

                    <small class="text-muted">
                        Project related tasks will appear here.
                    </small>
                </div>

            @endif

        </div>

    </div>

</div>