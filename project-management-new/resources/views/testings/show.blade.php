@extends('layouts.app')

@section('title', 'Test Case ' . $testCase->test_case_code . ' — Details')

@section('content')
<div class="content py-3">

    {{-- Breadcrumb & Actions --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('testings.index') }}" class="btn btn-light btn-sm border rounded-circle d-flex align-items-center justify-content-center" style="width:34px; height:34px;">
                    <i class="ri-arrow-left-line"></i>
                </a>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-primary font-monospace fs-6">{{ $testCase->test_case_code }}</span>
                        <h4 class="mb-0 fw-bold text-dark">{{ $testCase->title }}</h4>
                    </div>
                    <small class="text-muted">
                        Project: <strong>{{ $testCase->project?->project_name ?? 'N/A' }}</strong> &bull;
                        Module: <strong>{{ $testCase->module?->module_name ?? 'General' }}</strong>
                    </small>
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('testings.edit', $testCase->id) }}" class="btn btn-outline-warning btn-sm">
                <i class="ri-pencil-line me-1"></i> Edit Test Case
            </a>
            <a href="{{ route('testings.report', ['project_id' => $testCase->project_id]) }}" class="btn btn-outline-primary btn-sm">
                <i class="ri-file-chart-line me-1"></i> Module QA Report
            </a>
            <a href="{{ route('testings.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="ri-list-check me-1"></i> All Test Cases
            </a>
        </div>
    </div>

    <div class="row g-4">
        {{-- Left Column: Test Specifications & Steps --}}
        <div class="col-lg-8">
            {{-- Test Spec Card --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                        <i class="ri-file-list-3-line text-primary"></i> Test Case Specifications
                    </h5>
                </div>
                <div class="card-body p-4">
                    {{-- Badges Bar --}}
                    <div class="d-flex flex-wrap gap-2 mb-4 pb-3 border-bottom">
                        <span class="badge bg-primary px-3 py-2 rounded-pill font-monospace">
                            <i class="ri-barcode-line me-1"></i> {{ $testCase->test_case_code }}
                        </span>
                        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                            <i class="ri-folder-2-line me-1"></i> {{ $testCase->project?->project_name ?? 'N/A' }}
                        </span>
                        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                            <i class="ri-function-line me-1"></i> {{ $testCase->module?->module_name ?? 'General Module' }}
                        </span>
                        <span class="badge bg-info-subtle text-info px-3 py-2 rounded-pill">
                            <i class="ri-test-tube-line me-1"></i> {{ $testCase->testing_type_label }}
                        </span>
                        <span class="badge {{ $testCase->priority_badge_class }} px-3 py-2 rounded-pill">
                            Priority: {{ ucfirst($testCase->priority ?? 'medium') }}
                        </span>
                        <span class="badge {{ $testCase->severity_badge_class }} px-3 py-2 rounded-pill">
                            Severity: {{ ucfirst($testCase->severity ?? 'medium') }}
                        </span>
                    </div>

                    {{-- Preconditions --}}
                    <div class="mb-4">
                        <h6 class="fw-bold text-dark mb-2">
                            <i class="ri-shield-check-line text-primary me-1"></i> Pre-conditions / Test Setup
                        </h6>
                        <div class="p-3 bg-light rounded-3 text-dark small" style="white-space: pre-line;">
                            {{ $testCase->preconditions ?: 'No special pre-conditions specified for this scenario.' }}
                        </div>
                    </div>

                    {{-- Test Steps --}}
                    <div class="mb-4">
                        <h6 class="fw-bold text-dark mb-2">
                            <i class="ri-list-ordered text-primary me-1"></i> Test Steps to Execute
                        </h6>
                        <div class="p-3 bg-light rounded-3 font-monospace small text-dark" style="white-space: pre-line; line-height: 1.6;">
                            {{ $testCase->test_steps ?: 'No structured test steps recorded.' }}
                        </div>
                    </div>

                    {{-- Expected Result --}}
                    <div class="mb-0">
                        <h6 class="fw-bold text-dark mb-2">
                            <i class="ri-checkbox-circle-line text-success me-1"></i> Expected Result / Acceptance Criteria
                        </h6>
                        <div class="p-3 bg-success-subtle border border-success-subtle rounded-3 text-dark small" style="white-space: pre-line; line-height: 1.6;">
                            {{ $testCase->expected_result ?: 'No expected result defined.' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Execution & Defect Result Card --}}
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                        <i class="ri-history-line text-primary"></i> Latest Execution Result &amp; Defect Log
                    </h5>
                    <span class="badge {{ $testCase->status_badge_class }} fs-6 px-3 py-1">
                        {{ ucfirst($testCase->status) }}
                    </span>
                </div>
                <div class="card-body p-4">
                    {{-- Actual Result --}}
                    <div class="mb-4">
                        <h6 class="fw-bold text-dark mb-2">Actual Result / Observation:</h6>
                        <div class="p-3 bg-light rounded-3 text-dark small" style="white-space: pre-line;">
                            {{ $testCase->actual_result ?: 'Test has not been executed yet or actual result not recorded.' }}
                        </div>
                    </div>

                    {{-- Defect Details if Failed --}}
                    @if($testCase->status === 'failed' || $testCase->defect_notes)
                        <div class="p-3 bg-danger-subtle border border-danger-subtle rounded-3 mb-4">
                            <h6 class="fw-bold text-danger mb-2">
                                <i class="ri-error-warning-line me-1"></i> Defect / Bug Findings:
                            </h6>
                            <div class="small text-dark mb-3" style="white-space: pre-line;">
                                {{ $testCase->defect_notes ?: 'No detailed defect notes provided.' }}
                            </div>

                            @if($testCase->attachment)
                                <div class="mt-2">
                                    <span class="fw-bold small d-block mb-1 text-dark">Attachment / Proof:</span>
                                    <a href="{{ asset($testCase->attachment) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                        <i class="ri-attachment-line me-1"></i> View / Download Bug File
                                    </a>
                                </div>
                            @endif

                            @if($testCase->task)
                                <div class="mt-3 pt-3 border-top border-danger-subtle">
                                    <span class="fw-bold small d-block mb-1 text-dark">Linked Developer Bug Fix Task:</span>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-danger">Task #{{ $testCase->task->id }}</span>
                                        <span class="fw-semibold text-dark small">{{ $testCase->task->title }}</span>
                                        <span class="badge bg-light text-dark border">{{ $testCase->task->status }}</span>
                                        <small class="text-muted">Assigned: {{ $testCase->task->employee?->name ?? 'Unassigned' }}</small>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- Execution Meta Info --}}
                    <div class="row g-2 pt-3 border-top text-muted small">
                        <div class="col-md-6">
                            <strong>Executed By:</strong> {{ $testCase->tester?->name ?? 'Not Run Yet' }}
                        </div>
                        <div class="col-md-6 text-md-end">
                            <strong>Execution Timestamp:</strong> {{ $testCase->tested_at ? $testCase->tested_at->format('d M Y, h:i A') : 'Pending' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: QA Assignment, Schedule & Fast Run Form --}}
        <div class="col-lg-4">
            {{-- Assignment Card --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold text-dark mb-0">
                        <i class="ri-user-star-line text-primary me-1"></i> QA Assignment
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center shadow-sm" style="width:46px; height:46px; font-size:18px;">
                            {{ $testCase->assignee ? strtoupper(substr($testCase->assignee->name, 0, 1)) : '?' }}
                        </div>
                        <div>
                            <span class="fw-bold text-dark d-block">{{ $testCase->assignee?->name ?? 'Unassigned' }}</span>
                            <small class="text-muted">{{ $testCase->assignee?->email ?? 'Assign QA engineer to execute this test' }}</small>
                        </div>
                    </div>

                    <div class="border-top pt-3 mt-3">
                        <div class="d-flex justify-content-between align-items-center mb-2 small">
                            <span class="text-muted">Target Deadline:</span>
                            <span class="fw-bold text-dark">{{ $testCase->deadline ? $testCase->deadline->format('d M Y') : 'No deadline' }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2 small">
                            <span class="text-muted">Created By:</span>
                            <span class="fw-bold text-dark">{{ $testCase->creator?->name ?? 'Admin' }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center small">
                            <span class="text-muted">Created Date:</span>
                            <span class="text-dark">{{ $testCase->created_at->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Quick Execute / Re-Test Card --}}
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-primary text-white py-3">
                    <h6 class="fw-bold mb-0 text-white">
                        <i class="ri-play-circle-fill me-1"></i> Execute Test Case Now
                    </h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('testings.execute', $testCase->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark">Execution Result</label>
                            <select name="status" class="form-select fw-bold" required onchange="document.getElementById('sideDefectBox').style.display = (this.value === 'failed') ? 'block' : 'none';">
                                <option value="passed" {{ $testCase->status === 'passed' ? 'selected' : '' }} class="text-success fw-bold">✓ Passed (Working)</option>
                                <option value="failed" {{ $testCase->status === 'failed' ? 'selected' : '' }} class="text-danger fw-bold">✗ Failed / Bug Found</option>
                                <option value="blocked" {{ $testCase->status === 'blocked' ? 'selected' : '' }} class="text-warning fw-bold">⚠ Blocked</option>
                                <option value="retest" {{ $testCase->status === 'retest' ? 'selected' : '' }} class="text-primary fw-bold">↻ Retest Required</option>
                                <option value="in_progress" {{ $testCase->status === 'in_progress' ? 'selected' : '' }}>⏳ In Progress</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark">Actual Observation</label>
                            <textarea name="actual_result" rows="2" class="form-control form-control-sm" placeholder="What happened during this run?">{{ $testCase->actual_result }}</textarea>
                        </div>

                        <div id="sideDefectBox" class="mb-3" style="display: {{ $testCase->status === 'failed' ? 'block' : 'none' }};">
                            <label class="form-label small fw-bold text-danger">Defect Description</label>
                            <textarea name="defect_notes" rows="2" class="form-control form-control-sm" placeholder="Error logs / bug notes...">{{ $testCase->defect_notes }}</textarea>

                            <label class="form-label small fw-bold text-dark mt-2">Bug Screenshot</label>
                            <input type="file" name="attachment" class="form-control form-control-sm">

                            @if(!$testCase->task_id)
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" name="create_bug_task" value="1" id="sideBugTaskCheck">
                                    <label class="form-check-label small" for="sideBugTaskCheck">Auto-create developer task</label>
                                </div>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm">
                            <i class="ri-check-line me-1"></i> Record Test Result
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
