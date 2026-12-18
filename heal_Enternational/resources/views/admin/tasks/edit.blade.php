@extends('admin.layouts.app')

@section('title', 'Edit Task')

@php
use App\Helpers\PermissionHelper;
@endphp

@if(PermissionHelper::hasPermission('Task Management', 'edit'))

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Edit Task',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['name' => 'Tasks', 'url' => route('admin.tasks.index')],
        ['name' => 'Edit Task']
    ]
])

<div class="content-wrapper">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Edit Task</h5>

            <a href="{{ route('admin.tasks.index') }}" class="btn btn-dark btn-sm">
                Back
            </a>
        </div>

        <form action="{{ route('admin.tasks.update', $task->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Please fix the errors below.</strong>
                    </div>
                @endif

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Project <span class="text-danger">*</span></label>

                        <select name="project_id"
                            id="project_id"
                            class="form-control @error('project_id') is-invalid @enderror">
                            <option value="">Select Project</option>

                            @foreach($projects as $project)
                                <option value="{{ $project->id }}"
                                    {{ old('project_id', $task->project_id) == $project->id ? 'selected' : '' }}>
                                    {{ $project->project_name }}
                                </option>
                            @endforeach
                        </select>

                        @error('project_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Assign To <span class="text-danger">*</span></label>

                       <select name="assigned_to_user_id"
                            id="assigned_to_user_id"
                            class="form-control @error('assigned_to_user_id') is-invalid @enderror">

                                <option value="">Select Staff</option>
                            </select>

                        @error('assigned_to_user_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="fw-bold">Task Title <span class="text-danger">*</span></label>

                        <input type="text"
                               name="title"
                               value="{{ old('title', $task->title) }}"
                               class="form-control @error('title') is-invalid @enderror">

                        @error('title')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="fw-bold">Description</label>

                        <textarea name="description"
                                  rows="4"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $task->description) }}</textarea>

                        @error('description')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="fw-bold">Due Date</label>

                        <input type="date"
                               name="due_date"
                               value="{{ old('due_date', $task->due_date) }}"
                               class="form-control @error('due_date') is-invalid @enderror">

                        @error('due_date')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="fw-bold">Priority <span class="text-danger">*</span></label>

                        <select name="priority"
                                class="form-control @error('priority') is-invalid @enderror">
                            <option value="low" {{ old('priority', $task->priority) == 'low' ? 'selected' : '' }}>
                                Low
                            </option>

                            <option value="medium" {{ old('priority', $task->priority) == 'medium' ? 'selected' : '' }}>
                                Medium
                            </option>

                            <option value="high" {{ old('priority', $task->priority) == 'high' ? 'selected' : '' }}>
                                High
                            </option>

                            <option value="urgent" {{ old('priority', $task->priority) == 'urgent' ? 'selected' : '' }}>
                                Urgent
                            </option>
                        </select>

                        @error('priority')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="fw-bold">Status <span class="text-danger">*</span></label>

                        <select name="status"
                                class="form-control @error('status') is-invalid @enderror">
                            <option value="pending" {{ old('status', $task->status) == 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="in_progress" {{ old('status', $task->status) == 'in_progress' ? 'selected' : '' }}>
                                In Progress
                            </option>

                            <option value="completed" {{ old('status', $task->status) == 'completed' ? 'selected' : '' }}>
                                Completed
                            </option>

                            <option value="cancelled" {{ old('status', $task->status) == 'cancelled' ? 'selected' : '' }}>
                                Cancelled
                            </option>
                        </select>

                        @error('status')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

            </div>

            <div class="card-footer bg-white text-end">
                <button type="submit" class="btn btn-dark">
                    <i class="fa fa-save"></i> Update Task
                </button>
            </div>

        </form>

    </div>

</div>

@endsection

@else

@section('content')
<div class="content-wrapper">
    <div class="alert alert-danger">
        <h5><i class="fa fa-ban"></i> Access Denied</h5>
        You do not have permission to edit tasks.
    </div>
</div>
@endsection

@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const projectStaffs = @json($projectStaffs);
    const projectSelect = document.getElementById('project_id');
    const staffSelect = document.getElementById('assigned_to_user_id');

    const selectedProjectId = "{{ old('project_id', $task->project_id) }}";
    const selectedStaffId = "{{ old('assigned_to_user_id', $task->assigned_to_user_id) }}";

    function loadAssignedStaff(projectId, selectedStaffId = '') {
        staffSelect.innerHTML = '';

        if (!projectId) {
            staffSelect.innerHTML = '<option value="">Select Project First</option>';
            return;
        }

        const staffs = projectStaffs[projectId] || [];

        if (!staffs.length) {
            staffSelect.innerHTML = '<option value="">No Staff Assigned To This Project</option>';
            return;
        }

        staffSelect.innerHTML = '<option value="">Select Staff</option>';

        staffs.forEach(function (staff) {
            const option = document.createElement('option');

            option.value = staff.id;
            option.textContent = staff.name;

            if (String(staff.id) === String(selectedStaffId)) {
                option.selected = true;
            }

            staffSelect.appendChild(option);
        });
    }

    projectSelect.addEventListener('change', function () {
        loadAssignedStaff(this.value);
    });

    loadAssignedStaff(selectedProjectId, selectedStaffId);
});
</script>
@endpush