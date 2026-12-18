@extends('layouts.app')

@section('title', 'Edit Test Case — ' . $testCase->test_case_code)

@section('content')
<div class="content py-3">

    {{-- Breadcrumb --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('testings.index') }}" class="btn btn-light btn-sm border rounded-circle d-flex align-items-center justify-content-center" style="width:34px; height:34px;">
                    <i class="ri-arrow-left-line"></i>
                </a>
                <div>
                    <h4 class="mb-0 fw-bold text-dark">Edit QA Test Case</h4>
                    <small class="text-muted">Editing [{{ $testCase->test_case_code }}] &bull; {{ $testCase->project?->project_name }}</small>
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('testings.show', $testCase->id) }}" class="btn btn-outline-primary btn-sm">
                <i class="ri-eye-line me-1"></i> View Details
            </a>
            <a href="{{ route('testings.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="ri-list-check me-1"></i> Back to Test Cases
            </a>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12">
            <form action="{{ route('testings.update', $testCase->id) }}" method="POST" enctype="multipart/form-data" class="card border-0 shadow-sm rounded-4 overflow-hidden">
                @csrf
                @method('PUT')

                {{-- SECTION 1: PROJECT & MODULE CONTEXT --}}
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold text-primary mb-0 d-flex align-items-center gap-2">
                        <i class="ri-folder-settings-line"></i> 1. Project &amp; Module Context
                    </h6>
                </div>
                <div class="card-body p-4 border-bottom">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label fw-bold text-dark">Target Project <span class="text-danger">*</span></label>
                            <select name="project_id" id="projectSelect" class="form-select" required onchange="loadProjectModules(this.value)">
                                @foreach($projects as $p)
                                    <option value="{{ $p->id }}" {{ old('project_id', $testCase->project_id) == $p->id ? 'selected' : '' }}>
                                        {{ $p->project_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold text-dark">Project Module</label>
                            <select name="module_id" id="moduleSelect" class="form-select">
                                <option value="">-- General / Core System --</option>
                                @foreach($modules as $m)
                                    <option value="{{ $m->id }}" {{ old('module_id', $testCase->module_id) == $m->id ? 'selected' : '' }}>
                                        {{ $m->module_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark">Test Case ID / Code <span class="text-danger">*</span></label>
                            <input type="text" name="test_case_code" class="form-control font-monospace" value="{{ old('test_case_code', $testCase->test_case_code) }}" required>
                        </div>
                    </div>
                </div>

                {{-- SECTION 2: TEST SPECIFICATION & METHOD --}}
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold text-primary mb-0 d-flex align-items-center gap-2">
                        <i class="ri-test-tube-line"></i> 2. Test Specification &amp; Method
                    </h6>
                </div>
                <div class="card-body p-4 border-bottom">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold text-dark">Test Title / Scenario <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control form-control-lg" value="{{ old('title', $testCase->title) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold text-dark">Testing Method / Type <span class="text-danger">*</span></label>
                            <select name="testing_type" class="form-select" required>
                                @foreach($testingTypes as $key => $label)
                                    <option value="{{ $key }}" {{ old('testing_type', $testCase->testing_type) == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-bold text-dark">Execution</label>
                            <select name="execution_type" class="form-select">
                                <option value="manual" {{ old('execution_type', $testCase->execution_type) == 'manual' ? 'selected' : '' }}>Manual</option>
                                <option value="automated" {{ old('execution_type', $testCase->execution_type) == 'automated' ? 'selected' : '' }}>Automated</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark">Priority</label>
                            <select name="priority" class="form-select">
                                @foreach($priorities as $key => $label)
                                    <option value="{{ $key }}" {{ old('priority', $testCase->priority) == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark">Severity</label>
                            <select name="severity" class="form-select">
                                @foreach($severities as $key => $label)
                                    <option value="{{ $key }}" {{ old('severity', $testCase->severity) == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                {{-- SECTION 3: QA ASSIGNMENT & DEADLINE --}}
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold text-primary mb-0 d-flex align-items-center gap-2">
                        <i class="ri-user-follow-line"></i> 3. QA Assignment &amp; Deadline
                    </h6>
                </div>
                <div class="card-body p-4 border-bottom">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark">Assign To (QA / Tester / Employee)</label>
                            <select name="assigned_to" class="form-select">
                                <option value="">-- Select QA Engineer / Tester --</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}" {{ old('assigned_to', $testCase->assigned_to) == $emp->id ? 'selected' : '' }}>
                                        {{ $emp->name }} ({{ $emp->role->role_name ?? 'Employee' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark">Target Deadline / Due Date</label>
                            <input type="date" name="deadline" class="form-control" value="{{ old('deadline', optional($testCase->deadline)->format('Y-m-d')) }}">
                        </div>
                    </div>
                </div>

                {{-- SECTION 4: STEP-BY-STEP TEST PROCEDURE --}}
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold text-primary mb-0 d-flex align-items-center gap-2">
                        <i class="ri-file-list-2-line"></i> 4. Step-by-Step Test Procedure
                    </h6>
                </div>
                <div class="card-body p-4 border-bottom">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold text-dark">Pre-conditions / Test Setup</label>
                            <textarea name="preconditions" rows="2" class="form-control">{{ old('preconditions', $testCase->preconditions) }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark">Test Steps</label>
                            <textarea name="test_steps" rows="4" class="form-control font-monospace small">{{ old('test_steps', $testCase->test_steps) }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark">Expected Result</label>
                            <textarea name="expected_result" rows="4" class="form-control font-monospace small">{{ old('expected_result', $testCase->expected_result) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- SECTION 5: EXECUTION RESULT & DEFECT TRACKING --}}
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold text-primary mb-0 d-flex align-items-center gap-2">
                        <i class="ri-checkbox-circle-line"></i> 5. Execution Result &amp; Defect Tracking
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-dark">Execution Status</label>
                            <select name="status" class="form-select fw-bold" onchange="toggleEditDefect(this.value)">
                                <option value="pending" {{ old('status', $testCase->status) == 'pending' ? 'selected' : '' }}>⏳ Pending / Untested</option>
                                <option value="in_progress" {{ old('status', $testCase->status) == 'in_progress' ? 'selected' : '' }}>🔄 In Progress</option>
                                <option value="passed" {{ old('status', $testCase->status) == 'passed' ? 'selected' : '' }} class="text-success fw-bold">✓ Passed (Verified Working)</option>
                                <option value="failed" {{ old('status', $testCase->status) == 'failed' ? 'selected' : '' }} class="text-danger fw-bold">✗ Failed / Bug Found</option>
                                <option value="blocked" {{ old('status', $testCase->status) == 'blocked' ? 'selected' : '' }} class="text-warning fw-bold">⚠ Blocked</option>
                                <option value="retest" {{ old('status', $testCase->status) == 'retest' ? 'selected' : '' }} class="text-primary fw-bold">↻ Retest Required</option>
                            </select>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label fw-bold text-dark">Actual Result / Observation</label>
                            <input type="text" name="actual_result" class="form-control" value="{{ old('actual_result', $testCase->actual_result) }}">
                        </div>

                        <div id="editDefectBox" class="col-12" style="display: {{ old('status', $testCase->status) == 'failed' ? 'block' : 'none' }};">
                            <div class="p-3 bg-danger-subtle border border-danger-subtle rounded-3">
                                <h6 class="fw-bold text-danger mb-2"><i class="ri-bug-line me-1"></i> Defect / Bug Details</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-dark">Defect Notes / Error Logs</label>
                                        <textarea name="defect_notes" rows="2" class="form-control form-control-sm">{{ old('defect_notes', $testCase->defect_notes) }}</textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-dark">Attachment</label>
                                        <input type="file" name="attachment" class="form-control form-control-sm">
                                        @if($testCase->attachment)
                                            <small class="d-block mt-1">Current: <a href="{{ asset($testCase->attachment) }}" target="_blank" class="fw-bold">View Attachment</a></small>
                                        @endif
                                    </div>
                                    @if(!$testCase->task_id)
                                        <div class="col-md-12">
                                            <div class="form-check form-switch mt-1">
                                                <input class="form-check-input" type="checkbox" name="create_bug_task" value="1" id="createBugTaskCheck">
                                                <label class="form-check-label fw-semibold small" for="createBugTaskCheck">Auto-create linked Task in Project for Developer to fix this bug</label>
                                            </div>
                                        </div>
                                    @else
                                        <div class="col-md-12">
                                            <span class="badge bg-info text-dark">Linked Bug Fix Task #{{ $testCase->task_id }} already created</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Action Footer --}}
                <div class="card-footer bg-light border-top p-3 d-flex justify-content-between align-items-center">
                    <a href="{{ route('testings.index') }}" class="btn btn-outline-secondary">
                        <i class="ri-close-line me-1"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm">
                        <i class="ri-save-line me-1"></i> Update Test Case
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@section('script')
<script>
function toggleEditDefect(status) {
    const box = document.getElementById('editDefectBox');
    if (box) {
        box.style.display = (status === 'failed') ? 'block' : 'none';
    }
}

function loadProjectModules(projectId) {
    const moduleSelect = document.getElementById('moduleSelect');
    if (!projectId) {
        moduleSelect.innerHTML = '<option value="">-- General / Core System --</option>';
        return;
    }

    fetch(`/testings/api/modules/${projectId}`)
        .then(res => res.json())
        .then(modules => {
            let options = '<option value="">-- General / Core System --</option>';
            modules.forEach(m => {
                options += `<option value="${m.id}">${m.module_name}</option>`;
            });
            moduleSelect.innerHTML = options;
        })
        .catch(err => console.error("Error loading modules", err));
}
</script>
@endsection
