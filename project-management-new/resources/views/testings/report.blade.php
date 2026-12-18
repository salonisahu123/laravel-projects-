@extends('layouts.app')

@section('title', 'Module-Wise QA & Testing Report — ' . ($selectedProject?->project_name ?? 'Projects'))

@section('css')
<style>
.report-hero-card {
    background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 55%, #3b82f6 100%);
    border-radius: 18px;
    padding: 26px 30px;
    color: #ffffff;
    box-shadow: 0 10px 25px rgba(37, 99, 235, 0.20);
    position: relative;
    overflow: hidden;
}
.report-hero-card::after {
    content: '';
    position: absolute;
    right: -20px;
    top: -20px;
    width: 220px;
    height: 220px;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.16) 0%, rgba(255, 255, 255, 0) 70%);
    border-radius: 50%;
    pointer-events: none;
}
.report-stat-box {
    background: rgba(255, 255, 255, 0.14);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 14px;
    padding: 14px 18px;
    text-align: center;
    transition: transform 0.2s ease, background 0.2s ease;
}
.report-stat-box:hover {
    background: rgba(255, 255, 255, 0.22);
    transform: translateY(-2px);
}
.report-stat-box .val {
    font-size: 26px;
    font-weight: 800;
    line-height: 1.1;
    color: #ffffff;
}
.report-stat-box .lbl {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: rgba(255, 255, 255, 0.85);
    margin-top: 4px;
    font-weight: 600;
}
.module-progress-stacked {
    height: 10px;
    border-radius: 6px;
    overflow: hidden;
    background: #e2e8f0;
    display: flex;
}
.qa-card-themed {
    border: 1px solid #edf1f7 !important;
    border-radius: 16px !important;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04) !important;
}
.qa-table thead th {
    font-size: 11.5px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #475569 !important;
    background: #f8fafc !important;
    font-weight: 700;
    border-bottom: 1px solid #edf1f7 !important;
}
.table a,
.table a:hover,
.table a:focus,
.btn,
.btn:hover {
    text-decoration: none !important;
}
.qa-table tbody a.btn {
    transition: all 0.2s ease;
}
.qa-table tbody a.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(37, 99, 235, 0.18);
}
.qa-table tbody a.btn:hover i {
    transform: scale(1.18);
    display: inline-block;
}
@media print {
    .header, .sidebar, .sidebar-backdrop, .footer, .btn, .qa-no-print {
        display: none !important;
    }
    .main {
        margin-left: 0 !important;
        width: 100% !important;
        padding: 0 !important;
    }
    .content {
        padding: 0 !important;
        background: #ffffff !important;
    }
    .report-hero-card {
        background: #1e3a8a !important;
        color: #ffffff !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .card {
        border: 1px solid #cbd5e1 !important;
        box-shadow: none !important;
        page-break-inside: avoid;
    }
}
</style>
@endsection

@section('content')
<div class="content py-3">

    {{-- Top Bar & Actions --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 qa-no-print">
        <div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('testings.index', ['project_id' => $selectedProjectId]) }}" class="btn btn-light btn-sm border rounded-circle d-flex align-items-center justify-content-center" style="width:34px; height:34px;">
                    <i class="ri-arrow-left-line"></i>
                </a>
                <div>
                    <h4 class="mb-0 fw-bold text-dark">Project Module-Wise QA &amp; Testing Report</h4>
                    <small class="text-muted">Comprehensive test execution coverage, module pass/fail rates, defect tracking &amp; sign-off report</small>
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" onclick="window.print()" class="btn btn-outline-primary btn-sm fw-semibold shadow-sm d-flex align-items-center gap-1">
                <i class="ri-printer-line"></i>
                <span>Print / Export PDF</span>
            </button>
            <a href="{{ route('testings.create', ['project_id' => $selectedProjectId]) }}" class="btn btn-primary btn-sm fw-semibold shadow-sm d-flex align-items-center gap-1">
                <i class="ri-add-circle-line"></i>
                <span>New Test Case</span>
            </a>
            <a href="{{ route('testings.index', ['project_id' => $selectedProjectId]) }}" class="btn btn-outline-secondary btn-sm fw-semibold d-flex align-items-center gap-1">
                <i class="ri-list-check"></i>
                <span>View All Cases</span>
            </a>
        </div>
    </div>

    {{-- Project Selector Bar --}}
    <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 qa-no-print qa-card-themed">
        <form method="GET" action="{{ route('testings.report') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <label class="form-label small fw-bold text-dark mb-1">Select Project for Module QA Report:</label>
                <select name="project_id" class="form-select form-select-sm fw-bold" onchange="this.form.submit()">
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}" {{ $selectedProjectId == $p->id ? 'selected' : '' }}>
                            {{ $p->project_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-7 text-md-end pt-md-3">
                <span class="text-muted small">Switching project generates real-time module-wise pass/fail metrics and defect summaries.</span>
            </div>
        </form>
    </div>

    @if($selectedProject)
        {{-- Executive Summary Hero Card --}}
        <div class="report-hero-card mb-4">
            <div class="row align-items-center g-4 position-relative" style="z-index: 1;">
                <div class="col-lg-5">
                    <span class="badge px-3 py-1 rounded-pill mb-2 font-monospace" style="background: rgba(255, 255, 255, 0.22); color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.35);">
                        <i class="ri-shield-star-line me-1"></i> PROJECT QA REPORT
                    </span>
                    <h3 class="fw-bold mb-1 text-white">{{ $selectedProject->project_name }}</h3>
                    <p class="mb-2 text-white-50 small">
                        Client: <strong class="text-white">{{ $selectedProject->client?->name ?? 'Internal / Enterprise' }}</strong> &bull;
                        Generated on: <strong class="text-white">{{ date('d M Y, h:i A') }}</strong>
                    </p>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-white text-primary px-3 py-2 fs-6 rounded-pill shadow-sm fw-bold">
                            <i class="ri-shield-check-line text-success me-1"></i> {{ $overallPassRate }}% Pass Rate
                        </span>
                        <span class="small text-white-50">
                            @if($overallPassRate >= 95)
                                Production Ready (Stable)
                            @elseif($overallPassRate >= 80)
                                Release Candidate (Good)
                            @else
                                Active QA Required (Bugs Found)
                            @endif
                        </span>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="row g-2">
                        <div class="col-sm-3 col-6">
                            <div class="report-stat-box">
                                <div class="val text-white">{{ $modulesReport->count() }}</div>
                                <div class="lbl">Total Modules</div>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="report-stat-box">
                                <div class="val text-white">{{ $totalCases }}</div>
                                <div class="lbl">Test Cases</div>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="report-stat-box">
                                <div class="val text-white" style="color: #86efac !important;">{{ $passedCases }}</div>
                                <div class="lbl">Passed</div>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="report-stat-box">
                                <div class="val text-white" style="color: #fca5a5 !important;">{{ $failedCases }}</div>
                                <div class="lbl">Failed / Bugs</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION 1: MODULE-WISE BREAKDOWN TABLE --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden qa-card-themed">
            <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="card-title fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                        <i class="ri-folder-chart-line text-primary"></i> 1. Module-by-Module QA &amp; Testing Breakdown
                    </h5>
                    <small class="text-muted">Test cases count, pass rate progress, and stability health for every module in {{ $selectedProject->project_name }}</small>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 qa-table">
                        <thead>
                            <tr>
                                <th>Module Name &amp; Scope</th>
                                <th>Module Lead</th>
                                <th class="text-center" style="width: 90px;">Total</th>
                                <th class="text-center text-success" style="width: 80px;">Pass</th>
                                <th class="text-center text-danger" style="width: 80px;">Fail</th>
                                <th class="text-center text-warning" style="width: 80px;">Blocked</th>
                                <th style="width: 190px;">Pass Rate %</th>
                                <th class="text-center" style="width: 140px;">Health Status</th>
                                <th class="text-end qa-no-print" style="width: 100px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($modulesReport as $mod)
                                <tr>
                                    {{-- Module Name --}}
                                    <td>
                                        <div class="fw-bold text-dark">
                                            <i class="ri-function-line text-primary me-1"></i> {{ $mod['name'] }}
                                        </div>
                                        @if($mod['title'])
                                            <small class="text-muted d-block text-truncate" style="max-width: 250px;">
                                                {{ $mod['title'] }}
                                            </small>
                                        @endif
                                    </td>

                                    {{-- Lead --}}
                                    <td>
                                        <small class="fw-semibold text-dark">{{ $mod['lead'] }}</small>
                                    </td>

                                    {{-- Total --}}
                                    <td class="text-center fw-bold">{{ $mod['total'] }}</td>

                                    {{-- Pass --}}
                                    <td class="text-center fw-bold text-success">{{ $mod['passed'] }}</td>

                                    {{-- Fail --}}
                                    <td class="text-center fw-bold text-danger">{{ $mod['failed'] }}</td>

                                    {{-- Blocked --}}
                                    <td class="text-center fw-bold text-warning">{{ $mod['blocked'] }}</td>

                                    {{-- Pass Rate Progress Bar --}}
                                    <td>
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="small fw-bold text-dark">{{ $mod['pass_rate'] }}%</span>
                                            <small class="text-muted">{{ $mod['passed'] }}/{{ $mod['total'] }}</small>
                                        </div>
                                        <div class="module-progress-stacked">
                                            @if($mod['total'] > 0)
                                                <div style="width: {{ ($mod['passed'] / $mod['total']) * 100 }}%; background: #16a34a;" title="{{ $mod['passed'] }} Passed"></div>
                                                <div style="width: {{ ($mod['failed'] / $mod['total']) * 100 }}%; background: #dc2626;" title="{{ $mod['failed'] }} Failed"></div>
                                                <div style="width: {{ ($mod['blocked'] / $mod['total']) * 100 }}%; background: #ca8a04;" title="{{ $mod['blocked'] }} Blocked"></div>
                                                <div style="width: {{ ($mod['pending'] / $mod['total']) * 100 }}%; background: #94a3b8;" title="{{ $mod['pending'] }} Pending"></div>
                                            @else
                                                <div style="width: 100%; background: #e2e8f0;"></div>
                                            @endif
                                        </div>
                                    </td>

                                    {{-- Health Status --}}
                                    <td class="text-center">
                                        <span class="badge bg-{{ $mod['status_color'] }}-subtle text-{{ $mod['status_color'] }} border border-{{ $mod['status_color'] }}-subtle px-2 py-1">
                                            {{ $mod['status'] }}
                                        </span>
                                    </td>

                                    {{-- Actions --}}
                                    <td class="text-end qa-no-print">
                                        <a href="{{ route('testings.index', ['project_id' => $selectedProject->id, 'module_id' => $mod['id']]) }}" class="btn btn-sm btn-outline-primary" title="Filter test cases for this module">
                                            <i class="ri-filter-3-line"></i> View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">
                                        No modules found for this project. Use <strong>Add Module</strong> to create development modules.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- SECTION 2: DEFECTS & BUGS REPORT --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden qa-card-themed">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h5 class="card-title fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                    <i class="ri-bug-line text-danger"></i> 2. Defect &amp; Bug Findings Report ({{ $defectCases->count() }})
                </h5>
                @if($defectCases->count() > 0)
                    <span class="badge bg-danger px-3 py-2 rounded-pill">{{ $defectCases->count() }} Open Issues</span>
                @else
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill fw-bold">
                        <i class="ri-checkbox-circle-line me-1"></i> 0 Open Issues
                    </span>
                @endif
            </div>

            <div class="card-body p-0">
                @if($defectCases->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 qa-table">
                            <thead>
                                <tr>
                                    <th style="width: 100px;">Case ID</th>
                                    <th>Module</th>
                                    <th>Defect / Scenario Title</th>
                                    <th>Expected vs Actual Result</th>
                                    <th>Severity</th>
                                    <th>Reported By</th>
                                    <th>Linked Bug Task</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($defectCases as $bug)
                                    <tr>
                                        <td>
                                            <a href="{{ route('testings.show', $bug->id) }}" class="font-monospace fw-bold text-danger text-decoration-none">
                                                {{ $bug->test_case_code }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">{{ $bug->module?->module_name ?? 'General' }}</span>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $bug->title }}</div>
                                            @if($bug->defect_notes)
                                                <small class="text-danger d-block mt-1">
                                                    <i class="ri-error-warning-line me-1"></i> {{ $bug->defect_notes }}
                                                </small>
                                            @endif
                                        </td>
                                        <td>
                                            <small class="d-block text-success"><strong>Exp:</strong> {{ Str::limit($bug->expected_result ?? 'N/A', 60) }}</small>
                                            <small class="d-block text-danger"><strong>Act:</strong> {{ Str::limit($bug->actual_result ?? 'N/A', 60) }}</small>
                                        </td>
                                        <td>
                                            <span class="badge {{ $bug->severity_badge_class }}">
                                                {{ ucfirst($bug->severity ?? $bug->defect_severity ?? 'Major') }}
                                            </span>
                                        </td>
                                        <td>
                                            <small class="fw-semibold text-dark">{{ $bug->tester?->name ?? 'QA Tester' }}</small>
                                            <small class="d-block text-muted" style="font-size:10px;">{{ optional($bug->tested_at)->format('d M') }}</small>
                                        </td>
                                        <td>
                                            @if($bug->task)
                                                <span class="badge bg-primary-subtle text-primary">
                                                    Task #{{ $bug->task->id }} ({{ $bug->task->status }})
                                                </span>
                                            @else
                                                <span class="text-muted small">No Task Linked</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-4 text-center text-success">
                        <i class="ri-checkbox-circle-line fs-1 d-block mb-2"></i>
                        <h6 class="fw-bold mb-1">Zero Open Bugs / Defects!</h6>
                        <small class="text-muted">All executed test cases for this project have passed cleanly.</small>
                    </div>
                @endif
            </div>
        </div>

        {{-- SECTION 3 & 4: TESTING METHODS & TESTER BREAKDOWN --}}
        <div class="row g-4">
            {{-- Testing Methods --}}
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden qa-card-themed">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="fw-bold text-dark mb-0">
                            <i class="ri-test-tube-line text-primary me-1"></i> 3. Testing Methods Breakdown
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table align-middle mb-0 qa-table">
                            <thead>
                                <tr>
                                    <th>Method / Type</th>
                                    <th class="text-center">Cases</th>
                                    <th class="text-center text-success">Passed</th>
                                    <th class="text-center text-danger">Failed</th>
                                    <th class="text-end">Pass Rate</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($typeBreakdown as $typeLabel => $tData)
                                    <tr>
                                        <td class="fw-semibold text-dark">{{ $typeLabel }}</td>
                                        <td class="text-center">{{ $tData['total'] }}</td>
                                        <td class="text-center text-success fw-bold">{{ $tData['passed'] }}</td>
                                        <td class="text-center text-danger fw-bold">{{ $tData['failed'] }}</td>
                                        <td class="text-end">
                                            <span class="badge {{ $tData['rate'] >= 80 ? 'bg-success' : 'bg-warning text-dark' }}">
                                                {{ $tData['rate'] }}%
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-3">No test cases executed yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- QA Tester Performance --}}
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden qa-card-themed">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="fw-bold text-dark mb-0">
                            <i class="ri-user-star-line text-primary me-1"></i> 4. QA Tester Performance
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table align-middle mb-0 qa-table">
                            <thead>
                                <tr>
                                    <th>Tester Name</th>
                                    <th class="text-center">Tests Executed</th>
                                    <th class="text-center text-success">Verified Passed</th>
                                    <th class="text-center text-danger">Bugs Identified</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($testerStats as $ts)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center" style="width:28px; height:28px; font-size:12px;">
                                                    {{ strtoupper(substr($ts['name'], 0, 1)) }}
                                                </div>
                                                <span class="fw-semibold text-dark">{{ $ts['name'] }}</span>
                                            </div>
                                        </td>
                                        <td class="text-center fw-bold">{{ $ts['total'] }}</td>
                                        <td class="text-center text-success fw-bold">{{ $ts['passed'] }}</td>
                                        <td class="text-center text-danger fw-bold">{{ $ts['failed'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">No tester executions logged yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    @else
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
            <h5 class="fw-bold text-dark">No Project Selected</h5>
            <p class="text-muted">Please select an active project above to view its module-wise testing report.</p>
        </div>
    @endif

</div>
@endsection
