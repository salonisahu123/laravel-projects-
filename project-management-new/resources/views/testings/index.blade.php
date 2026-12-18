@extends('layouts.app')

@section('title', 'Software Testing & QA Management')

@section('css')
<style>
.qa-stat-card {
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    padding: 16px 18px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    transition: all 0.2s ease;
    height: 100%;
}
.qa-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
}
.qa-stat-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}
.qa-filter-bar {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 16px 18px;
    margin-bottom: 20px;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
}
.table thead th {
    font-size: 11.5px;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: #475569 !important;
    background: #f8fafc !important;
}
.qa-method-pill {
    font-size: 11px;
    font-weight: 600;
    padding: 3px 8px;
    border-radius: 6px;
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #dbeafe;
    display: inline-flex;
    align-items: center;
}
.qa-code-badge {
    font-family: monospace;
    font-weight: 700;
    font-size: 12px;
    color: #0f172a;
    background: #f1f5f9;
    padding: 2px 6px;
    border-radius: 4px;
    border: 1px solid #cbd5e1;
}
/* QA Action Suite & Micro-Interactions */
.qa-action-group {
    display: inline-flex;
    align-items: center;
    justify-content: flex-end;
    gap: 6px;
    flex-wrap: nowrap;
}
.qa-btn-run,
.qa-btn-run:hover,
.qa-btn-run:focus,
.qa-btn-run:active {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    height: 31px;
    padding: 0 12px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.3px;
    color: #ffffff !important;
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    border: none;
    border-radius: 7px;
    white-space: nowrap !important;
    text-decoration: none !important;
    box-shadow: 0 2px 6px rgba(16, 185, 129, 0.28);
    transition: all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
    cursor: pointer;
    line-height: 1;
    flex-shrink: 0;
    outline: none !important;
}
.qa-btn-run * {
    pointer-events: none;
    text-decoration: none !important;
}
.qa-btn-run i {
    font-size: 14px;
    line-height: 1;
    display: inline-block;
    transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.qa-btn-run:hover {
    background: linear-gradient(135deg, #059669 0%, #047857 100%) !important;
    color: #ffffff !important;
    transform: translateY(-2px);
    box-shadow: 0 5px 14px rgba(16, 185, 129, 0.42) !important;
    text-decoration: none !important;
}
.qa-btn-run:hover i {
    transform: scale(1.18);
}
.qa-btn-run:active {
    transform: translateY(0) scale(0.97) !important;
    box-shadow: 0 1px 3px rgba(16, 185, 129, 0.2) !important;
}
.qa-action-icon-btn,
.qa-action-icon-btn:hover,
.qa-action-icon-btn:focus,
.qa-action-icon-btn:active {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 31px;
    height: 31px;
    padding: 0;
    border-radius: 7px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    color: #64748b;
    font-size: 14px;
    transition: all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
    text-decoration: none !important;
    cursor: pointer;
    line-height: 1;
    flex-shrink: 0;
    outline: none !important;
}
.qa-action-icon-btn * {
    text-decoration: none !important;
}
.qa-action-icon-btn i {
    line-height: 1;
    display: inline-block;
    transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1), color 0.15s ease;
    text-decoration: none !important;
}
/* Dedicated Modern Micro-Interactions on Hover */
.qa-action-icon-btn.btn-view:hover {
    background: #eff6ff !important;
    color: #2563eb !important;
    border-color: #93c5fd !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.18) !important;
    text-decoration: none !important;
}
.qa-action-icon-btn.btn-view:hover i {
    transform: scale(1.22);
    color: #2563eb !important;
}
.qa-action-icon-btn.btn-edit:hover {
    background: #fffbeb !important;
    color: #d97706 !important;
    border-color: #fcd34d !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.20) !important;
    text-decoration: none !important;
}
.qa-action-icon-btn.btn-edit:hover i {
    transform: scale(1.22) rotate(-12deg);
    color: #d97706 !important;
}
.qa-action-icon-btn.btn-delete:hover {
    background: #fef2f2 !important;
    color: #ef4444 !important;
    border-color: #fca5a5 !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.20) !important;
    text-decoration: none !important;
}
.qa-action-icon-btn.btn-delete:hover i {
    transform: scale(1.22);
    color: #ef4444 !important;
}
.qa-action-icon-btn:active {
    transform: translateY(0) scale(0.96) !important;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08) !important;
}
/* Suppress underline on all interactive table actions */
.table a,
.table a:hover,
.table a:focus {
    text-decoration: none !important;
}

/* Top QA Header Action Buttons - Modernized with Crisp Icons & Proper Spacing */
.qa-top-btn-group {
    display: flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    gap: 12px !important;
}

.qa-top-btn-report,
.qa-top-btn-module,
.qa-top-btn-create {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    padding: 8px 18px !important;
    font-size: 13.5px !important;
    font-weight: 600 !important;
    border-radius: 8px !important;
    text-decoration: none !important;
    line-height: 1.4 !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
}

.qa-top-btn-report i,
.qa-top-btn-module i,
.qa-top-btn-create i {
    font-size: 18px !important;
    line-height: 1 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    margin-right: 6px !important;
    flex-shrink: 0 !important;
}

.qa-top-btn-report {
    background-color: #ffffff !important;
    color: #2563eb !important;
    border: 1.5px solid #2563eb !important;
    box-shadow: 0 1px 3px rgba(37, 99, 235, 0.08) !important;
}
.qa-top-btn-report * {
    color: inherit !important;
}
.qa-top-btn-report:hover,
.qa-top-btn-report:active {
    background-color: #2563eb !important;
    color: #ffffff !important;
    border-color: #2563eb !important;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25) !important;
}
.qa-top-btn-report:hover *,
.qa-top-btn-report:active * {
    color: #ffffff !important;
}
.qa-top-btn-report:focus:not(:hover):not(:active) {
    background-color: #ffffff !important;
    color: #2563eb !important;
    border-color: #2563eb !important;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.25) !important;
}
.qa-top-btn-report:focus:not(:hover):not(:active) * {
    color: #2563eb !important;
}

.qa-top-btn-module {
    background-color: #ffffff !important;
    color: #334155 !important;
    border: 1.5px solid #cbd5e1 !important;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05) !important;
}
.qa-top-btn-module * {
    color: inherit !important;
}
.qa-top-btn-module i {
    color: #2563eb !important;
}
.qa-top-btn-module:hover,
.qa-top-btn-module:active {
    background-color: #f8fafc !important;
    color: #0f172a !important;
    border-color: #94a3b8 !important;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08) !important;
}
.qa-top-btn-module:hover *,
.qa-top-btn-module:active * {
    color: #0f172a !important;
}
.qa-top-btn-module:focus:not(:hover):not(:active) {
    background-color: #ffffff !important;
    color: #334155 !important;
    border-color: #64748b !important;
    box-shadow: 0 0 0 3px rgba(100, 116, 139, 0.2) !important;
}
.qa-top-btn-module:focus:not(:hover):not(:active) * {
    color: #334155 !important;
}

.qa-top-btn-create {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
    color: #ffffff !important;
    border: 1.5px solid #2563eb !important;
    box-shadow: 0 3px 10px rgba(37, 99, 235, 0.3) !important;
}
.qa-top-btn-create * {
    color: #ffffff !important;
}
.qa-top-btn-create:hover,
.qa-top-btn-create:active {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
    color: #ffffff !important;
    border-color: #1d4ed8 !important;
    box-shadow: 0 5px 14px rgba(37, 99, 235, 0.4) !important;
}
.qa-top-btn-create:hover *,
.qa-top-btn-create:active * {
    color: #ffffff !important;
}
.qa-top-btn-create:focus:not(:hover):not(:active) {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
    color: #ffffff !important;
    border-color: #1d4ed8 !important;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.35) !important;
}
.qa-top-btn-create:focus:not(:hover):not(:active) * {
    color: #ffffff !important;
}
</style>
@endsection

@section('content')
<div class="content py-3">

    {{-- Breadcrumb & Action Bar --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2">
                <div class="rounded-3 bg-primary text-white d-flex align-items-center justify-content-center shadow-sm" style="width:36px; height:36px; font-size:18px;">
                    <i class="ri-bug-2-line"></i>
                </div>
                <div>
                    <h4 class="mb-0 fw-bold text-dark">IT Software Testing &amp; QA Hub</h4>
                    <small class="text-muted">Manage Project Module-Wise Test Cases, QA Assignments, Bug Tracking &amp; Reports</small>
                </div>
            </div>
        </div>

        <div class="qa-top-btn-group">
            <a href="{{ route('testings.report', ['project_id' => request('project_id')]) }}" class="qa-top-btn-report">
                <i class="ri-file-chart-line fs-5 me-2"></i>
                <span>Module-wise QA Report</span>
            </a>
            <button type="button" class="qa-top-btn-module" data-bs-toggle="modal" data-bs-target="#quickAddModuleModal">
                <i class="ri-folder-add-line fs-5 me-2"></i>
                <span>Add Module</span>
            </button>
            <a href="{{ route('testings.create', ['project_id' => request('project_id')]) }}" class="qa-top-btn-create">
                <i class="ri-add-circle-line fs-5 me-2"></i>
                <span>New Test Case</span>
            </a>
        </div>
    </div>

    {{-- Executive Testing KPI Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="qa-stat-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted fw-bold small text-uppercase">Total Test Cases</span>
                    <h3 class="mb-0 fw-bold text-dark mt-1">{{ number_format($totalCount) }}</h3>
                    <small class="text-muted">Covering {{ $projects->count() }} active project(s)</small>
                </div>
                <div class="qa-stat-icon bg-primary-subtle text-primary">
                    <i class="ri-file-list-3-line"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="qa-stat-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted fw-bold small text-uppercase">Passed Rate</span>
                    <div class="d-flex align-items-baseline gap-2 mt-1">
                        <h3 class="mb-0 fw-bold text-success">{{ $passRate }}%</h3>
                        <span class="badge bg-success-subtle text-success">{{ $passedCount }} Passed</span>
                    </div>
                    <small class="text-muted">Verified &amp; working as expected</small>
                </div>
                <div class="qa-stat-icon bg-success-subtle text-success">
                    <i class="ri-checkbox-circle-line"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="qa-stat-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted fw-bold small text-uppercase">Bugs / Failed</span>
                    <div class="d-flex align-items-baseline gap-2 mt-1">
                        <h3 class="mb-0 fw-bold text-danger">{{ $failedCount }}</h3>
                        @if($criticalBugs > 0)
                            <span class="badge bg-danger text-white">{{ $criticalBugs }} Critical</span>
                        @endif
                    </div>
                    <small class="text-muted">Action &amp; dev bug fix required</small>
                </div>
                <div class="qa-stat-icon bg-danger-subtle text-danger">
                    <i class="ri-error-warning-line"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="qa-stat-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted fw-bold small text-uppercase">Pending / In QA</span>
                    <div class="d-flex align-items-baseline gap-2 mt-1">
                        <h3 class="mb-0 fw-bold text-warning">{{ $pendingCount }}</h3>
                        <span class="badge bg-warning-subtle text-warning">{{ $blockedCount }} Blocked</span>
                    </div>
                    <small class="text-muted">Assigned for execution</small>
                </div>
                <div class="qa-stat-icon bg-warning-subtle text-warning">
                    <i class="ri-time-line"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Interactive Filter Bar --}}
    <form method="GET" action="{{ route('testings.index') }}" class="qa-filter-bar">
        <div class="row g-2 align-items-center">
            <div class="col-lg-3 col-md-6">
                <label class="form-label small fw-bold text-muted mb-1">Project</label>
                <select name="project_id" id="filterProjectId" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- All Projects ({{ $projects->count() }}) --</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}" {{ request('project_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->project_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-2 col-md-6">
                <label class="form-label small fw-bold text-muted mb-1">Module</label>
                <select name="module_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- All Modules --</option>
                    @foreach($filterModules as $m)
                        <option value="{{ $m->id }}" {{ request('module_id') == $m->id ? 'selected' : '' }}>
                            {{ $m->module_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-2 col-md-4">
                <label class="form-label small fw-bold text-muted mb-1">Testing Method</label>
                <select name="testing_type" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- All Methods --</option>
                    @foreach($testingTypes as $key => $label)
                        <option value="{{ $key }}" {{ request('testing_type') == $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-2 col-md-4">
                <label class="form-label small fw-bold text-muted mb-1">Status</label>
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- All Statuses --</option>
                    @foreach($statuses as $key => $label)
                        <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-2 col-md-4">
                <label class="form-label small fw-bold text-muted mb-1">Assigned QA</label>
                <select name="assigned_to" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- All QA Testers --</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ request('assigned_to') == $emp->id ? 'selected' : '' }}>
                            {{ $emp->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-1 col-md-12 d-flex align-items-end">
                <div class="w-100 mt-2 mt-md-0">
                    <a href="{{ route('testings.index') }}" class="btn btn-light btn-sm w-100 border text-muted" title="Reset Filters">
                        <i class="ri-refresh-line"></i> Reset
                    </a>
                </div>
            </div>
        </div>

        <div class="row g-2 mt-2">
            <div class="col-md-12">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="ri-search-line"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search test cases by title, code (e.g. TC-001), steps, or preconditions..." value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">Search</button>
                </div>
            </div>
        </div>
    </form>

    {{-- Main Test Cases Table Card --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="card-title mb-0 fw-bold text-dark">
                    Test Cases List
                    <span class="badge bg-primary-subtle text-primary ms-1">{{ $testCases->total() }}</span>
                </h5>
                <small class="text-muted">Showing test execution status, modules, assigned engineers, and pass/fail results</small>
            </div>

            @if(request('project_id'))
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-primary px-3 py-2 rounded-pill">
                        <i class="ri-folder-2-line me-1"></i> Active: {{ $projects->firstWhere('id', request('project_id'))?->project_name }}
                    </span>
                    <a href="{{ route('testings.report', ['project_id' => request('project_id')]) }}" class="btn btn-sm btn-outline-success">
                        <i class="ri-pie-chart-2-line me-1"></i> View Project Report
                    </a>
                </div>
            @endif
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 110px;">Case ID</th>
                            <th>Test Title / Scenario</th>
                            <th>Project &amp; Module</th>
                            <th>Method &amp; Type</th>
                            <th>Priority</th>
                            <th>Assigned QA</th>
                            <th>Status</th>
                            <th>Execution</th>
                            <th class="text-end text-nowrap" style="width: 185px; min-width: 185px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($testCases as $tc)
                            <tr>
                                {{-- Code --}}
                                <td>
                                    <a href="{{ route('testings.show', $tc->id) }}" class="qa-code-badge text-decoration-none">
                                        {{ $tc->test_case_code }}
                                    </a>
                                </td>

                                {{-- Title --}}
                                <td>
                                    <div class="fw-bold text-dark">
                                        <a href="{{ route('testings.show', $tc->id) }}" class="text-dark text-decoration-none">
                                            {{ $tc->title }}
                                        </a>
                                    </div>
                                    @if($tc->preconditions)
                                        <small class="text-muted d-block text-truncate" style="max-width: 280px;" title="{{ $tc->preconditions }}">
                                            <i class="ri-information-line me-1"></i> Pre: {{ $tc->preconditions }}
                                        </small>
                                    @endif
                                </td>

                                {{-- Project & Module --}}
                                <td>
                                    <div class="fw-semibold text-primary small text-truncate" style="max-width: 160px;" title="{{ $tc->project?->project_name }}">
                                        <i class="ri-folder-line me-1"></i> {{ $tc->project?->project_name ?? 'N/A' }}
                                    </div>
                                    <div class="text-muted small mt-1">
                                        <i class="ri-function-line me-1"></i>
                                        <span class="badge bg-light text-dark border">{{ $tc->module?->module_name ?? 'General Module' }}</span>
                                    </div>
                                </td>

                                {{-- Testing Method --}}
                                <td>
                                    <span class="qa-method-pill">
                                        {{ $tc->testing_type_label }}
                                    </span>
                                    <small class="d-block text-muted text-capitalize mt-1" style="font-size:10px;">
                                        {{ $tc->execution_type ?? 'manual' }}
                                    </small>
                                </td>

                                {{-- Priority --}}
                                <td>
                                    <span class="badge {{ $tc->priority_badge_class }}">
                                        {{ ucfirst($tc->priority ?? 'medium') }}
                                    </span>
                                </td>

                                {{-- Assigned QA --}}
                                <td>
                                    @if($tc->assignee)
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center" style="width:26px; height:26px; font-size:11px;">
                                                {{ strtoupper(substr($tc->assignee->name, 0, 1)) }}
                                            </div>
                                            <span class="small fw-semibold text-dark text-truncate" style="max-width: 110px;">{{ $tc->assignee->name }}</span>
                                        </div>
                                    @else
                                        <span class="text-muted small fst-italic">Unassigned</span>
                                    @endif
                                    @if($tc->deadline)
                                        <small class="text-muted d-block mt-1" style="font-size:10px;">Due: {{ $tc->deadline->format('d M') }}</small>
                                    @endif
                                </td>

                                {{-- Status --}}
                                <td>
                                    <span class="badge {{ $tc->status_badge_class }} px-2 py-1">
                                        {{ ucfirst($tc->status) }}
                                    </span>
                                </td>

                                {{-- Execution info --}}
                                <td>
                                    @if($tc->tested_at)
                                        <small class="d-block text-muted fw-semibold" style="font-size:11px;">
                                            <i class="ri-user-follow-line text-success me-1"></i> {{ $tc->tester?->name ?? 'QA' }}
                                        </small>
                                        <small class="text-muted" style="font-size:10px;">
                                            {{ $tc->tested_at->diffForHumans() }}
                                        </small>
                                    @else
                                        <span class="badge bg-light text-muted border">Not Run</span>
                                    @endif
                                </td>

                                {{-- Actions --}}
                                <td class="text-end text-nowrap" style="min-width: 185px;">
                                    <div class="qa-action-group">
                                        {{-- Quick Run / Execute Modal Trigger --}}
                                        <button type="button" class="qa-btn-run execute-modal-btn"
                                            title="Run / Execute Test Case"
                                            data-bs-toggle="modal"
                                            data-bs-target="#executeTestModal"
                                            data-id="{{ $tc->id }}"
                                            data-code="{{ $tc->test_case_code }}"
                                            data-title="{{ $tc->title }}"
                                            data-steps="{{ $tc->test_steps }}"
                                            data-expected="{{ $tc->expected_result }}"
                                            data-status="{{ $tc->status }}"
                                            data-actual="{{ $tc->actual_result }}"
                                            data-defect="{{ $tc->defect_notes }}">
                                            <i class="ri-play-circle-fill"></i>
                                            <span>Run</span>
                                        </button>

                                        {{-- View --}}
                                        <a href="{{ route('testings.show', $tc->id) }}" class="qa-action-icon-btn btn-view" title="View Details">
                                            <i class="ri-eye-line text-primary"></i>
                                        </a>

                                        {{-- Edit --}}
                                        <a href="{{ route('testings.edit', $tc->id) }}" class="qa-action-icon-btn btn-edit" title="Edit Test Case">
                                            <i class="ri-pencil-line text-warning"></i>
                                        </a>

                                        {{-- Delete --}}
                                        <form action="{{ route('testings.destroy', $tc->id) }}" method="POST" class="d-inline m-0 p-0" onsubmit="return confirm('Delete Test Case {{ $tc->test_case_code }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="qa-action-icon-btn btn-delete text-danger" title="Delete">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <div class="py-4">
                                        <div class="rounded-circle bg-light d-inline-flex p-3 mb-3 text-muted">
                                            <i class="ri-test-tube-line fs-1"></i>
                                        </div>
                                        <h6 class="fw-bold text-dark">No Test Cases Found</h6>
                                        <p class="text-muted small mb-3">No QA test cases match your active filters or project selection.</p>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('testings.create', ['project_id' => request('project_id')]) }}" class="btn btn-primary btn-sm">
                                                <i class="ri-add-line me-1"></i> Create First Test Case
                                            </a>
                                            <a href="{{ route('testings.index') }}" class="btn btn-outline-secondary btn-sm">Clear Filters</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($testCases->hasPages())
                <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <small class="text-muted">Showing {{ $testCases->firstItem() }} to {{ $testCases->lastItem() }} of {{ $testCases->total() }} test cases</small>
                    {{ $testCases->links() }}
                </div>
            @endif
        </div>
    </div>

</div>

{{-- =========================================================================
     MODAL 1: QUICK TEST EXECUTION MODAL (Run / Record Test Result)
     ========================================================================= --}}
<div class="modal fade" id="executeTestModal" tabindex="-1" aria-labelledby="executeTestModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="executeTestForm" action="" method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow rounded-4">
            @csrf
            <div class="modal-header bg-light border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-primary fs-6" id="execModalCode">TC-001</span>
                    <h5 class="modal-title fw-bold text-dark mb-0" id="execModalTitle">Execute Test Case</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                {{-- Test Case Specs Info Box --}}
                <div class="alert alert-light border p-3 rounded-3 mb-3">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <span class="small fw-bold text-muted text-uppercase d-block">Test Steps:</span>
                            <div id="execModalSteps" class="small text-dark mt-1" style="white-space: pre-line; max-height: 120px; overflow-y: auto;">-</div>
                        </div>
                        <div class="col-md-6 border-start ps-3">
                            <span class="small fw-bold text-muted text-uppercase d-block">Expected Result:</span>
                            <div id="execModalExpected" class="small text-dark mt-1" style="white-space: pre-line; max-height: 120px; overflow-y: auto;">-</div>
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    {{-- Execution Status --}}
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-dark">Execution Result / Status <span class="text-danger">*</span></label>
                        <select name="status" id="execModalStatus" class="form-select fw-bold" required onchange="toggleDefectFields(this.value)">
                            <option value="passed" class="text-success fw-bold">✓ Passed (Working As Expected)</option>
                            <option value="failed" class="text-danger fw-bold">✗ Failed / Bug Found</option>
                            <option value="blocked" class="text-warning fw-bold">⚠ Blocked (Env / Dependency Issue)</option>
                            <option value="retest" class="text-primary fw-bold">↻ Retest Required</option>
                            <option value="in_progress" class="text-info fw-bold">⏳ In Progress</option>
                        </select>
                    </div>

                    {{-- Actual Result --}}
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-dark">Actual Result / Observation</label>
                        <input type="text" name="actual_result" id="execModalActual" class="form-control" placeholder="What actually happened during testing?">
                    </div>

                    {{-- Defect Fields (Active on Failed) --}}
                    <div id="defectFieldsBox" class="col-12" style="display: none;">
                        <div class="p-3 bg-danger-subtle border border-danger-subtle rounded-3">
                            <h6 class="fw-bold text-danger mb-2"><i class="ri-bug-line me-1"></i> Defect / Bug Report</h6>
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-dark">Bug Severity</label>
                                    <select name="defect_severity" class="form-select form-select-sm">
                                        <option value="critical">Critical (Crash / Data Loss)</option>
                                        <option value="blocker">Blocker (Feature Untestable)</option>
                                        <option value="major" selected>Major (Functionality Broken)</option>
                                        <option value="minor">Minor (UI / Glitch)</option>
                                        <option value="trivial">Trivial</option>
                                    </select>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label small fw-bold text-dark">Defect Notes / Steps to Reproduce</label>
                                    <textarea name="defect_notes" id="execModalDefect" rows="2" class="form-control form-control-sm" placeholder="Provide error message, stack trace, or reproduction steps..."></textarea>
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label class="form-label small fw-bold text-dark">Screenshot / Log Attachment</label>
                                    <input type="file" name="attachment" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label class="form-label small fw-bold text-dark">Auto-Create Bug Task</label>
                                    <div class="form-check form-switch mt-1">
                                        <input class="form-check-input" type="checkbox" name="create_bug_task" value="1" id="execCreateBugTask">
                                        <label class="form-check-label small" for="execCreateBugTask">Create linked task for developer</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light border-top">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm fw-semibold">
                    <i class="ri-check-line me-1"></i> Save Test Execution
                </button>
            </div>
        </form>
    </div>
</div>

{{-- =========================================================================
     MODAL 2: QUICK ADD PROJECT MODULE MODAL
     ========================================================================= --}}
<div class="modal fade" id="quickAddModuleModal" tabindex="-1" aria-labelledby="quickAddModuleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('testings.api.modules.store') }}" method="POST" class="modal-content border-0 shadow rounded-4">
            @csrf
            <div class="modal-header bg-light border-bottom">
                <h5 class="modal-title fw-bold text-dark mb-0">
                    <i class="ri-folder-add-line text-primary me-1"></i> Add Project Module
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-bold text-dark">Project <span class="text-danger">*</span></label>
                    <select name="project_id" class="form-select" required>
                        <option value="">-- Select Project --</option>
                        @foreach($projects as $p)
                            <option value="{{ $p->id }}" {{ request('project_id') == $p->id ? 'selected' : '' }}>
                                {{ $p->project_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold text-dark">Module Name <span class="text-danger">*</span></label>
                    <input type="text" name="module_name" class="form-control" placeholder="e.g. Authentication, Billing & Payments, Cart, Reports" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold text-dark">Functionality Title / Scope</label>
                    <input type="text" name="functionality_title" class="form-control" placeholder="Brief functionality description">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold text-dark">Module Priority</label>
                    <select name="priority" class="form-select">
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                        <option value="critical">Critical</option>
                        <option value="low">Low</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer bg-light border-top">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm fw-semibold">
                    <i class="ri-check-line me-1"></i> Create Module
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('script')
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Populate Quick Execute Modal
    const executeButtons = document.querySelectorAll('.execute-modal-btn');
    const form = document.getElementById('executeTestForm');

    executeButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const code = this.getAttribute('data-code');
            const title = this.getAttribute('data-title');
            const steps = this.getAttribute('data-steps') || 'None specified';
            const expected = this.getAttribute('data-expected') || 'None specified';
            const status = this.getAttribute('data-status') || 'passed';
            const actual = this.getAttribute('data-actual') || '';
            const defect = this.getAttribute('data-defect') || '';

            form.action = `/testings/${id}/execute`;
            document.getElementById('execModalCode').textContent = code;
            document.getElementById('execModalTitle').textContent = title;
            document.getElementById('execModalSteps').textContent = steps;
            document.getElementById('execModalExpected').textContent = expected;
            document.getElementById('execModalStatus').value = status;
            document.getElementById('execModalActual').value = actual;
            document.getElementById('execModalDefect').value = defect;

            toggleDefectFields(status);
        });
    });
});

function toggleDefectFields(status) {
    const box = document.getElementById('defectFieldsBox');
    if (box) {
        box.style.display = (status === 'failed') ? 'block' : 'none';
    }
}
</script>
@endsection
