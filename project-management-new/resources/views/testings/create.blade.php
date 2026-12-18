@extends('layouts.app')

@section('title', 'Create Test Case — Software Testing')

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
                    <h4 class="mb-0 fw-bold text-dark">Create New QA Test Case</h4>
                    <small class="text-muted">Define structured test scenario, module link, testing method, and assign to QA tester</small>
                </div>
            </div>
        </div>

        <div>
            <a href="{{ route('testings.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="ri-list-check me-1"></i> Back to Test Cases
            </a>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12">
            <form action="{{ route('testings.store') }}" method="POST" enctype="multipart/form-data" class="card border-0 shadow-sm rounded-4 overflow-hidden">
                @csrf

                {{-- SECTION 1: PROJECT & MODULE CONTEXT --}}
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold text-primary mb-0 d-flex align-items-center gap-2">
                        <i class="ri-folder-settings-line"></i> 1. Project &amp; Module Context
                    </h6>
                </div>
                <div class="card-body p-4 border-bottom">
                    <div class="row g-3">
                        {{-- Project --}}
                        <div class="col-md-5">
                            <label class="form-label fw-bold text-dark">
                                Target Project <span class="text-danger">*</span>
                            </label>
                            <select name="project_id" id="projectSelect" class="form-select @error('project_id') is-invalid @enderror" required onchange="loadProjectModules(this.value)">
                                <option value="">-- Select Project --</option>
                                @foreach($projects as $p)
                                    <option value="{{ $p->id }}" {{ (old('project_id', $selectedProjectId) == $p->id) ? 'selected' : '' }}>
                                        {{ $p->project_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('project_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Module --}}
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-dark d-flex justify-content-between align-items-center">
                                <span>Project Module</span>
                                <a href="javascript:void(0);" onclick="openQuickModuleModal()" class="small text-primary text-decoration-none fw-semibold">
                                    <i class="ri-add-line me-1"></i>Add New Module
                                </a>
                            </label>
                            <select name="module_id" id="moduleSelect" class="form-select @error('module_id') is-invalid @enderror">
                                <option value="">-- General / Core System --</option>
                                @foreach($modules as $m)
                                    <option value="{{ $m->id }}" {{ old('module_id') == $m->id ? 'selected' : '' }}>
                                        {{ $m->module_name }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted d-block mt-1">Select the particular module under test</small>
                            @error('module_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Test Case Code --}}
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark">Test Case ID / Code</label>
                            <input type="text" name="test_case_code" id="testCaseCode" class="form-control font-monospace @error('test_case_code') is-invalid @enderror" value="{{ old('test_case_code', $suggestedCode) }}" placeholder="e.g. TC-001">
                            <small class="text-muted">Auto-suggested identifier</small>
                            @error('test_case_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
                        {{-- Title / Test Scenario --}}
                        <div class="col-md-12">
                            <label class="form-label fw-bold text-dark">
                                Test Case Title / Scenario <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="title" class="form-control form-control-lg @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="e.g. Verify user cannot login with expired password or invalid OTP" required>
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Testing Method / Type --}}
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-dark">
                                Testing Method / Type <span class="text-danger">*</span>
                            </label>
                            <select name="testing_type" class="form-select @error('testing_type') is-invalid @enderror" required>
                                @foreach($testingTypes as $key => $label)
                                    <option value="{{ $key }}" {{ old('testing_type', 'functional') == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('testing_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Execution Type --}}
                        <div class="col-md-2">
                            <label class="form-label fw-bold text-dark">Execution</label>
                            <select name="execution_type" class="form-select">
                                <option value="manual" {{ old('execution_type') == 'manual' ? 'selected' : '' }}>Manual</option>
                                <option value="automated" {{ old('execution_type') == 'automated' ? 'selected' : '' }}>Automated</option>
                            </select>
                        </div>

                        {{-- Priority --}}
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark">Priority</label>
                            <select name="priority" class="form-select">
                                @foreach($priorities as $key => $label)
                                    <option value="{{ $key }}" {{ old('priority', 'medium') == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Severity --}}
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark">Severity</label>
                            <select name="severity" class="form-select">
                                @foreach($severities as $key => $label)
                                    <option value="{{ $key }}" {{ old('severity', 'medium') == $key ? 'selected' : '' }}>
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
                            <select name="assigned_to" class="form-select @error('assigned_to') is-invalid @enderror">
                                <option value="">-- Select QA Engineer / Tester --</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}" {{ old('assigned_to') == $emp->id ? 'selected' : '' }}>
                                        {{ $emp->name }} ({{ $emp->role->role_name ?? 'Employee' }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">The assigned engineer will execute and report test results</small>
                            @error('assigned_to') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark">Target Deadline / Due Date</label>
                            <input type="date" name="deadline" class="form-control" value="{{ old('deadline') }}">
                            <small class="text-muted">Optional expected completion date</small>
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
                        {{-- Pre-conditions --}}
                        <div class="col-md-12">
                            <label class="form-label fw-bold text-dark">Pre-conditions / Test Setup</label>
                            <textarea name="preconditions" rows="2" class="form-control" placeholder="e.g. 1. User must be logged in as Company Admin. 2. Project must have at least 2 active modules.">{{ old('preconditions') }}</textarea>
                        </div>

                        {{-- Test Steps --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark">Test Steps to Reproduce / Execute</label>
                            <textarea name="test_steps" rows="4" class="form-control font-monospace small" placeholder="Step 1: Open login URL&#10;Step 2: Enter username and invalid password&#10;Step 3: Click on Login button">{{ old('test_steps') }}</textarea>
                        </div>

                        {{-- Expected Result --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark">Expected Result / Acceptance Criteria</label>
                            <textarea name="expected_result" rows="4" class="form-control font-monospace small" placeholder="Expected behavior:&#10;- Error toast 'Invalid Credentials' should be shown&#10;- Form should not submit&#10;- Rate limit counter should increment">{{ old('expected_result') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- SECTION 5: INITIAL STATUS & EXECUTION --}}
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold text-primary mb-0 d-flex align-items-center gap-2">
                        <i class="ri-checkbox-circle-line"></i> 5. Initial Status &amp; Execution (Optional)
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-dark">Current Test Status</label>
                            <select name="status" id="createStatusSelect" class="form-select fw-bold" onchange="toggleCreateDefect(this.value)">
                                <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>⏳ Pending / Untested (Assign for later)</option>
                                <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>🔄 In Progress</option>
                                <option value="passed" {{ old('status') == 'passed' ? 'selected' : '' }} class="text-success fw-bold">✓ Passed (Verified Working)</option>
                                <option value="failed" {{ old('status') == 'failed' ? 'selected' : '' }} class="text-danger fw-bold">✗ Failed / Bug Found</option>
                                <option value="blocked" {{ old('status') == 'blocked' ? 'selected' : '' }} class="text-warning fw-bold">⚠ Blocked</option>
                            </select>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label fw-bold text-dark">Actual Result / Observation (if tested)</label>
                            <input type="text" name="actual_result" class="form-control" value="{{ old('actual_result') }}" placeholder="What actually happened during testing?">
                        </div>

                        {{-- Defect Box (shown if status is failed) --}}
                        <div id="createDefectBox" class="col-12" style="display: {{ old('status') == 'failed' ? 'block' : 'none' }};">
                            <div class="p-3 bg-danger-subtle border border-danger-subtle rounded-3">
                                <h6 class="fw-bold text-danger mb-2"><i class="ri-bug-line me-1"></i> Defect / Bug Details</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-dark">Defect Notes / Error Logs</label>
                                        <textarea name="defect_notes" rows="2" class="form-control form-control-sm" placeholder="Provide error description, stack trace, etc.">{{ old('defect_notes') }}</textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-dark">Screenshot / File Attachment</label>
                                        <input type="file" name="attachment" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-check form-switch mt-1">
                                            <input class="form-check-input" type="checkbox" name="create_bug_task" value="1" id="createBugTaskCheck" {{ old('create_bug_task') ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold small" for="createBugTaskCheck">Auto-create linked Task in Project for Developer to fix this bug</label>
                                        </div>
                                    </div>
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
                        <i class="ri-save-line me-1"></i> Save Test Case &amp; Assignment
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

{{-- Quick Add Module Modal --}}
<div class="modal fade" id="quickAddModuleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-light border-bottom">
                <h5 class="modal-title fw-bold text-dark mb-0">
                    <i class="ri-folder-add-line text-primary me-1"></i> Quick Add Project Module
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-bold text-dark">Module Name <span class="text-danger">*</span></label>
                    <input type="text" id="quickModuleName" class="form-control" placeholder="e.g. Authentication, Billing, Cart, Reports" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold text-dark">Functionality Title / Scope</label>
                    <input type="text" id="quickModuleScope" class="form-control" placeholder="Brief functionality description">
                </div>
            </div>
            <div class="modal-footer bg-light border-top">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary btn-sm fw-semibold" onclick="submitQuickModule()">
                    <i class="ri-check-line me-1"></i> Create &amp; Select Module
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
function toggleCreateDefect(status) {
    const box = document.getElementById('createDefectBox');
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

function openQuickModuleModal() {
    const projId = document.getElementById('projectSelect').value;
    if (!projId) {
        alert("Please select a project first!");
        document.getElementById('projectSelect').focus();
        return;
    }
    const modal = new bootstrap.Modal(document.getElementById('quickAddModuleModal'));
    modal.show();
}

function submitQuickModule() {
    const projId = document.getElementById('projectSelect').value;
    const name = document.getElementById('quickModuleName').value.trim();
    const scope = document.getElementById('quickModuleScope').value.trim();

    if (!name) {
        alert("Please enter module name");
        return;
    }

    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

    fetch('/testings/api/modules/store', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrf,
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            project_id: projId,
            module_name: name,
            functionality_title: scope
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success && data.module) {
            const select = document.getElementById('moduleSelect');
            const opt = document.createElement('option');
            opt.value = data.module.id;
            opt.textContent = data.module.module_name;
            opt.selected = true;
            select.appendChild(opt);

            // Close modal
            const modalEl = document.getElementById('quickAddModuleModal');
            const modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();

            document.getElementById('quickModuleName').value = '';
            document.getElementById('quickModuleScope').value = '';
        } else {
            alert("Error creating module: " + (data.message || 'Validation error'));
        }
    })
    .catch(err => {
        console.error(err);
        alert("Failed to create module");
    });
}
</script>
@endsection
