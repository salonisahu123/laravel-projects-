@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/performance-reports.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<div class="perf-page">

    <!-- Breadcrumb & Top bar -->
    <div class="perf-breadcrumb">
        <a href="{{ url('/report') }}"><i class="ri-home-4-line"></i> Reports</a>
        <span>/</span>
        <a href="{{ url('/report#performance') }}">Performance</a>
        <span>/</span>
        <span>Summary</span>
    </div>

    <div class="perf-header">
        <div>
            <h4 class="perf-title">
                <i class="ri-file-chart-line"></i> Performance Summary
            </h4>
            <p class="perf-subtitle">
                Comprehensive performance appraisal summary for employees with goal achievements, ratings, and recommendations.
            </p>
        </div>

        <div>
            <a href="{{ route('report') }}" class="btn-back-reports"><i class="ri-arrow-left-line"></i> Back to Reports</a>
        </div>
    </div>

    <!-- KPI Stats Cards -->
    <div class="perf-stats-grid">
        <div class="perf-stat-card">
            <div class="perf-stat-info">
                <h5>Evaluated Employees</h5>
                <div class="stat-value">{{ $totalEvaluated }}</div>
            </div>
            <div class="perf-stat-icon icon-blue">
                <i class="ri-team-line"></i>
            </div>
        </div>

        <div class="perf-stat-card">
            <div class="perf-stat-info">
                <h5>Average Score</h5>
                <div class="stat-value">{{ $avgScore }}%</div>
            </div>
            <div class="perf-stat-icon icon-green">
                <i class="ri-percent-line"></i>
            </div>
        </div>

        <div class="perf-stat-card">
            <div class="perf-stat-info">
                <h5>Top Performers (A/A+)</h5>
                <div class="stat-value">{{ $topPerformers }}</div>
            </div>
            <div class="perf-stat-icon icon-purple">
                <i class="ri-medal-line"></i>
            </div>
        </div>

        <div class="perf-stat-card">
            <div class="perf-stat-info">
                <h5>In Review / Pending</h5>
                <div class="stat-value">{{ $pendingReviews }}</div>
            </div>
            <div class="perf-stat-icon icon-amber">
                <i class="ri-time-line"></i>
            </div>
        </div>
    </div>

    <!-- Filters Form -->
    <div class="perf-card">
        <form method="GET" action="{{ route('performance_summary') }}" id="perfFilterForm">
            <div class="perf-filter-grid">
                <div class="perf-field">
                    <label>Appraisal Period</label>
                    <select name="period_id" onchange="this.form.submit()">
                        <option value="All">All Periods</option>
                        @foreach($periods as $p)
                            <option value="{{ $p->id }}" {{ $selectedPeriodId == $p->id ? 'selected' : '' }}>
                                {{ $p->period_name }} ({{ $p->financial_year }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="perf-field">
                    <label>Location</label>
                    <select name="location_id">
                        <option value="All">All Locations</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="perf-field">
                    <label>Department</label>
                    <select name="department_id">
                        <option value="All">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="perf-field">
                    <label>Rating Band</label>
                    <select name="rating_band">
                        <option value="All">All Rating Bands</option>
                        <option value="A+" {{ request('rating_band') == 'A+' ? 'selected' : '' }}>A+ - Outstanding (>= 90%)</option>
                        <option value="A " {{ request('rating_band') == 'A ' ? 'selected' : '' }}>A - Exceeds Expectations (80-89%)</option>
                        <option value="B" {{ request('rating_band') == 'B' ? 'selected' : '' }}>B - Meets Expectations (70-79%)</option>
                        <option value="C" {{ request('rating_band') == 'C' ? 'selected' : '' }}>C - Needs Improvement (< 70%)</option>
                    </select>
                </div>

                <div class="perf-field">
                    <label>Status</label>
                    <select name="status">
                        <option value="All">All Statuses</option>
                        <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                        <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                        <option value="In Review" {{ request('status') == 'In Review' ? 'selected' : '' }}>In Review</option>
                    </select>
                </div>

                <div class="perf-field">
                    <label>Search Employee</label>
                    <input type="text" name="employee_search" placeholder="Name or Code..." value="{{ request('employee_search') }}">
                </div>
            </div>

            <div class="perf-actions">
                <button type="submit" class="btn-perf-primary">
                    <i class="ri-filter-3-line"></i> Apply Filters
                </button>

                <a href="{{ route('performance_summary') }}" class="btn-perf-reset">
                    <i class="ri-refresh-line"></i> Reset
                </a>

                <button type="submit" name="export" value="excel" class="btn-perf-excel ms-auto">
                    <i class="ri-file-excel-2-line"></i> Export to Excel
                </button>
            </div>
        </form>
    </div>

    <!-- Data Table Card -->
    <div class="perf-table-card">
        <div class="perf-table-header">
            <div class="perf-table-title">
                <i class="ri-user-star-line text-primary"></i> Employee Evaluations ({{ $reviews->count() }})
            </div>
            <div>
                <span class="badge bg-light text-muted border px-2 py-1" style="font-size: 12px;">
                    Showing {{ $reviews->count() }} of {{ $totalEvaluated }} records
                </span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="perf-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Department & Designation</th>
                        <th>Period</th>
                        <th>Goals</th>
                        <th>Self Rating</th>
                        <th>Manager Rating</th>
                        <th>Final Score</th>
                        <th>Rating Band</th>
                        <th>Increment / Recommendation</th>
                        <th>Status</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $rev)
                        @php
                            $emp = $rev->employee;
                            $dept = $emp->currentWorkProfile->department->name ?? 'General';
                            $desig = $emp->currentWorkProfile->designation->name ?? 'Executive';
                            $loc = $emp->currentWorkProfile->location->name ?? '';
                            $initials = strtoupper(substr($emp->first_name ?? 'E', 0, 1) . substr($emp->last_name ?? 'M', 0, 1));
                            
                            $bandClass = 'band-meets';
                            if (str_starts_with($rev->rating_band ?? '', 'A+')) {
                                $bandClass = 'band-outstanding';
                            } elseif (str_starts_with($rev->rating_band ?? '', 'A')) {
                                $bandClass = 'band-exceeds';
                            } elseif (str_starts_with($rev->rating_band ?? '', 'C')) {
                                $bandClass = 'band-needs-improvement';
                            }

                            $fillClass = $rev->final_score >= 85 ? 'fill-high' : ($rev->final_score >= 70 ? 'fill-med' : 'fill-low');
                        @endphp
                        <tr>
                            <td>
                                <div class="emp-pill">
                                    <div class="emp-avatar">{{ $initials }}</div>
                                    <div class="emp-details">
                                        <div class="emp-name">{{ $emp->first_name }} {{ $emp->last_name }}</div>
                                        <div class="emp-code">{{ $emp->employee_code }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #1e293b;">{{ $dept }}</div>
                                <div style="font-size: 11.5px; color: #64748b;">{{ $desig }} @if($loc) • {{ $loc }} @endif</div>
                            </td>
                            <td>
                                <span style="font-size: 12px; font-weight: 500; color: #475569;">
                                    {{ $rev->appraisalPeriod->period_name ?? 'FY 2025-26' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary" style="font-weight: 600; font-size: 12px;">
                                    {{ $rev->goalScores->count() }} Goals
                                </span>
                            </td>
                            <td>
                                <span style="font-weight: 600; color: #334155;">
                                    <i class="ri-star-fill text-warning" style="font-size: 12px;"></i> {{ number_format($rev->self_rating, 1) }} / 5
                                </span>
                            </td>
                            <td>
                                <span style="font-weight: 600; color: #1e293b;">
                                    <i class="ri-star-fill text-primary" style="font-size: 12px;"></i> {{ number_format($rev->manager_rating, 1) }} / 5
                                </span>
                            </td>
                            <td>
                                <div class="score-box">
                                    <span class="score-num">{{ number_format($rev->final_score, 1) }}%</span>
                                    <div class="progress-bar-wrap" title="{{ $rev->final_score }}%">
                                        <div class="progress-bar-fill {{ $fillClass }}" style="width: {{ min(100, $rev->final_score) }}%;"></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge-band {{ $bandClass }}">
                                    {{ $rev->rating_band }}
                                </span>
                            </td>
                            <td>
                                <span style="font-size: 12px; color: #0f766e; font-weight: 500; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; max-width: 200px;" title="{{ $rev->recommendation }}">
                                    {{ $rev->recommendation ?? '-' }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $st = strtolower($rev->status);
                                    $stClass = str_contains($st, 'approved') ? 'status-approved' : (str_contains($st, 'complete') ? 'status-completed' : 'status-in-review');
                                @endphp
                                <span class="badge-status {{ $stClass }}">
                                    {{ $rev->status }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="showGoalModal({{ json_encode($rev) }}, {{ json_encode($rev->goalScores) }}, {{ json_encode($emp) }})" style="border-radius: 6px; font-size: 12px; padding: 4px 10px; font-weight: 500;">
                                    <i class="ri-eye-line"></i> View Goals
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center py-5">
                                <div style="color: #94a3b8; font-size: 14px;">
                                    <i class="ri-inbox-line" style="font-size: 40px; display: block; margin-bottom: 8px;"></i>
                                    No performance records found matching the selected filters.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Goals Breakdown Modal -->
<div class="modal fade" id="goalBreakdownModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 14px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
            <div class="modal-header" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; border-radius: 14px 14px 0 0; padding: 16px 20px;">
                <div>
                    <h5 class="modal-title" id="modalEmpName" style="font-size: 16px; font-weight: 700; color: #0f172a; margin: 0;">Employee Goals Breakdown</h5>
                    <div id="modalEmpCode" style="font-size: 12px; color: #64748b;"></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding: 20px;">
                <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded-3">
                    <div>
                        <div style="font-size: 12px; color: #64748b;">Final Evaluation Score</div>
                        <div id="modalFinalScore" style="font-size: 22px; font-weight: 700; color: #133C5A;"></div>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: #64748b;">Rating Band</div>
                        <div id="modalRatingBand" style="font-size: 14px; font-weight: 700;"></div>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: #64748b;">Review Date</div>
                        <div id="modalReviewDate" style="font-size: 14px; font-weight: 600; color: #334155;"></div>
                    </div>
                </div>

                <h6 style="font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 12px;">Assigned Goals & Scores</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle" style="font-size: 12.5px;">
                        <thead class="table-light">
                            <tr>
                                <th>Goal / KPI Title</th>
                                <th>Category</th>
                                <th style="width: 80px;">Weightage</th>
                                <th>Target vs Achieved</th>
                                <th style="width: 70px;">Score</th>
                                <th style="width: 90px;">Weighted</th>
                                <th>Supervisor Feedback</th>
                            </tr>
                        </thead>
                        <tbody id="modalGoalsBody">
                        </tbody>
                    </table>
                </div>

                <div class="mt-3 p-3 border rounded-3 bg-white">
                    <div style="font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 4px;">Management Remarks & Recommendation:</div>
                    <div id="modalRemarks" style="font-size: 13px; color: #1e293b; font-style: italic;"></div>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #e2e8f0; padding: 12px 20px;">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" style="border-radius: 6px;">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
function showGoalModal(rev, goals, emp) {
    document.getElementById('modalEmpName').innerText = (emp.first_name || '') + ' ' + (emp.last_name || '') + ' - Performance Goals';
    document.getElementById('modalEmpCode').innerText = 'Employee Code: ' + (emp.employee_code || 'N/A');
    document.getElementById('modalFinalScore').innerText = Number(rev.final_score).toFixed(1) + '%';
    document.getElementById('modalRatingBand').innerText = rev.rating_band || 'N/A';
    document.getElementById('modalReviewDate').innerText = rev.review_date ? new Date(rev.review_date).toLocaleDateString() : 'N/A';
    document.getElementById('modalRemarks').innerText = rev.remarks ? ('"' + rev.remarks + '" - Recommendation: ' + (rev.recommendation || 'None')) : (rev.recommendation || 'Standard increment.');

    let tbody = document.getElementById('modalGoalsBody');
    tbody.innerHTML = '';

    if (!goals || goals.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted">No goal records found.</td></tr>';
    } else {
        goals.forEach(function(g) {
            let tr = document.createElement('tr');
            tr.innerHTML = `
                <td style="font-weight: 600;">${g.goal_title}</td>
                <td><span class="badge bg-light text-dark border">${g.category || 'General'}</span></td>
                <td class="text-center font-monospace">${g.weightage}%</td>
                <td>
                    <div style="font-size: 11.5px; color: #64748b;">Target: ${g.target || '-'}</div>
                    <div style="font-weight: 600; color: #047857;">Achieved: ${g.achieved || '-'}</div>
                </td>
                <td class="text-center font-monospace" style="font-weight: 700;">${Number(g.score).toFixed(1)}</td>
                <td class="text-center font-monospace text-primary" style="font-weight: 700;">${Number(g.weighted_score).toFixed(2)}%</td>
                <td style="font-size: 11.5px; color: #475569;">${g.reviewer_feedback || '-'}</td>
            `;
            tbody.appendChild(tr);
        });
    }

    let modal = new bootstrap.Modal(document.getElementById('goalBreakdownModal'));
    modal.show();
}
</script>

@endsection
