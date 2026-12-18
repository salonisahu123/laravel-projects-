@extends('admin.layouts.app')

@section('title', 'Add Task')

@php
    use App\Helpers\PermissionHelper;
@endphp

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Add Task',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['name' => 'Tasks', 'url' => route('admin.tasks.index')],
        ['name' => 'Add Task']
    ]
])

@if(PermissionHelper::hasPermission('Task Management', 'add'))

<div class="content-wrapper">

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <form action="{{ route('admin.tasks.store') }}" method="POST">
                @csrf

                <div class="row">

                    {{-- PROJECT --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            Project <span class="text-danger">*</span>
                        </label>

                        <select name="project_id"
                            id="project_id"
                            class="form-control @error('project_id') is-invalid @enderror">

                            <option value="">Select Project</option>

                            @foreach($projects as $project)
                                <option value="{{ $project->id }}"
                                    {{ old('project_id') == $project->id ? 'selected' : '' }}>
                                    {{ $project->project_name }}
                                </option>
                            @endforeach
                        </select>

                        @error('project_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- ASSIGN STAFF --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            Assign To <span class="text-danger">*</span>
                        </label>

                       <select name="assigned_to_user_id"
                            id="assigned_to_user_id"
                            class="form-control @error('assigned_to_user_id') is-invalid @enderror">

                            <option value="">Select Project First</option>
                        </select>

                        @error('assigned_to_user_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- TASK TITLE --}}
                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-bold">
                            Task Title <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                            name="title"
                            value="{{ old('title') }}"
                            placeholder="Enter task title"
                            class="form-control @error('title') is-invalid @enderror">

                        @error('title')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- DESCRIPTION --}}
                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-bold">Description</label>

                        <textarea name="description"
                            rows="4"
                            placeholder="Enter task description"
                            class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>

                        @error('description')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- DUE DATE --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Due Date</label>

                        <input type="date"
                            name="due_date"
                            value="{{ old('due_date') }}"
                            class="form-control @error('due_date') is-invalid @enderror">

                        @error('due_date')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- PRIORITY --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">
                            Priority <span class="text-danger">*</span>
                        </label>

                        <select name="priority"
                            class="form-control @error('priority') is-invalid @enderror">

                            <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>
                                Low
                            </option>

                            <option value="medium" {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>
                                Medium
                            </option>

                            <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>
                                High
                            </option>

                            <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>
                                Urgent
                            </option>
                        </select>

                        @error('priority')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- STATUS --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">
                            Status <span class="text-danger">*</span>
                        </label>

                        <select name="status"
                            class="form-control @error('status') is-invalid @enderror">

                            <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>
                                In Progress
                            </option>

                            <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>
                                Completed
                            </option>

                            <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>
                                Cancelled
                            </option>
                        </select>

                        @error('status')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <div class="text-end">

                    <a href="{{ route('admin.tasks.index') }}" class="btn btn-light border">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-dark">
                        Save Task
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@else

<div class="content-wrapper">
    <div class="alert alert-danger">
        <h5 class="mb-1">
            <i class="fa fa-ban"></i> Access Denied
        </h5>
        You do not have permission to add tasks.
    </div>
</div>

@endif

@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const projectStaffs = @json($projectStaffs);
    const projectSelect = document.getElementById('project_id');
    const staffSelect = document.getElementById('assigned_to_user_id');

    const oldProjectId = "{{ old('project_id') }}";
    const oldStaffId = "{{ old('assigned_to_user_id') }}";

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

    if (oldProjectId) {
        loadAssignedStaff(oldProjectId, oldStaffId);
    }
});
</script>
@endpush