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
        <span>Score Summary</span>
    </div>

    <div class="perf-header">
        <div>
            <h4 class="perf-title">
                <i class="ri-dashboard-3-line"></i> Score Summary
            </h4>
            <p class="perf-subtitle">
                Summary of Scores for all goals across Key Result Areas (KRAs), target achievements, and weighted percentages.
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
                <h5>Goal Evaluations</h5>
                <div class="stat-value">{{ $totalGoalEvaluations }}</div>
            </div>
            <div class="perf-stat-icon icon-blue">
                <i class="ri-checkbox-circle-line"></i>
            </div>
        </div>

        <div class="perf-stat-card">
            <div class="perf-stat-info">
                <h5>Average Goal Score</h5>
                <div class="stat-value">{{ $avgGoalScore }}%</div>
            </div>
            <div class="perf-stat-icon icon-green">
                <i class="ri-line-chart-line"></i>
            </div>
        </div>

        <div class="perf-stat-card">
            <div class="perf-stat-info">
                <h5>Exceeded Targets</h5>
                <div class="stat-value">{{ $exceededCount }}</div>
            </div>
            <div class="perf-stat-icon icon-purple">
                <i class="ri-trophy-line"></i>
            </div>
        </div>

        <div class="perf-stat-card">
            <div class="perf-stat-info">
                <h5>Top Goal Category</h5>
                <div class="stat-value" style="font-size: 16px; font-weight: 700; color: #1e293b; margin-top: 4px;">{{ $topCategory }}</div>
            </div>
            <div class="perf-stat-icon icon-amber">
                <i class="ri-award-line"></i>
            </div>
        </div>
    </div>

    <!-- Filters Form -->
    <div class="perf-card">
        <form method="GET" action="{{ route('score_summary') }}" id="scoreFilterForm">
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
                    <label>Category</label>
                    <select name="category">
                        <option value="All">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                                {{ $cat }}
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
                    <label>Achievement Level</label>
                    <select name="achievement_level">
                        <option value="All">All Levels</option>
                        <option value="Exceeded Target" {{ request('achievement_level') == 'Exceeded Target' ? 'selected' : '' }}>Exceeded Target</option>
                        <option value="Achieved Target" {{ request('achievement_level') == 'Achieved Target' ? 'selected' : '' }}>Achieved Target</option>
                        <option value="Partially Achieved" {{ request('achievement_level') == 'Partially Achieved' ? 'selected' : '' }}>Partially Achieved</option>
                        <option value="Below Target" {{ request('achievement_level') == 'Below Target' ? 'selected' : '' }}>Below Target</option>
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

                <a href="{{ route('score_summary') }}" class="btn-perf-reset">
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
                <i class="ri-list-check text-primary"></i> Goal Scores ({{ $goalScores->total() }})
            </div>
            <div>
                <span class="badge bg-light text-muted border px-2 py-1" style="font-size: 12px;">
                    Page {{ $goalScores->currentPage() }} of {{ $goalScores->lastPage() }}
                </span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="perf-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Department</th>
                        <th>Goal / KPI Title</th>
                        <th>Category</th>
                        <th style="text-align: center;">Weight</th>
                        <th>Target</th>
                        <th>Achieved</th>
                        <th style="text-align: center;">Score</th>
                        <th style="text-align: center;">Weighted Score</th>
                        <th>Achievement Level</th>
                        <th>Supervisor Feedback</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($goalScores as $gs)
                        @php
                            $emp = $gs->employee;
                            $dept = $emp->currentWorkProfile->department->name ?? 'General';
                            $initials = strtoupper(substr($emp->first_name ?? 'E', 0, 1) . substr($emp->last_name ?? 'M', 0, 1));
                            
                            $lvlClass = 'status-completed';
                            if ($gs->achievement_level === 'Exceeded Target') {
                                $lvlClass = 'band-outstanding';
                            } elseif ($gs->achievement_level === 'Achieved Target') {
                                $lvlClass = 'band-exceeds';
                            } elseif ($gs->achievement_level === 'Partially Achieved') {
                                $lvlClass = 'band-meets';
                            } else {
                                $lvlClass = 'band-needs-improvement';
                            }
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
                                <span style="font-weight: 600; color: #334155;">{{ $dept }}</span>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #0f172a; max-width: 240px;">
                                    {{ $gs->goal_title }}
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1" style="font-weight: 500;">
                                    {{ $gs->category }}
                                </span>
                            </td>
                            <td style="text-align: center; font-weight: 600; font-family: monospace;">
                                {{ $gs->weightage }}%
                            </td>
                            <td>
                                <span style="font-size: 12px; color: #64748b;">{{ $gs->target ?? '-' }}</span>
                            </td>
                            <td>
                                <span style="font-size: 12.5px; font-weight: 600; color: #047857;">{{ $gs->achieved ?? '-' }}</span>
                            </td>
                            <td style="text-align: center;">
                                <span style="font-weight: 700; font-size: 13.5px; color: #1e293b;">
                                    {{ number_format($gs->score, 1) }}
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <span style="font-weight: 700; font-size: 13.5px; color: #133C5A;">
                                    {{ number_format($gs->weighted_score, 2) }}%
                                </span>
                            </td>
                            <td>
                                <span class="badge-band {{ $lvlClass }}">
                                    {{ $gs->achievement_level }}
                                </span>
                            </td>
                            <td>
                                <span style="font-size: 12px; color: #475569; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; max-width: 220px;" title="{{ $gs->reviewer_feedback }}">
                                    {{ $gs->reviewer_feedback ?? '-' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center py-5">
                                <div style="color: #94a3b8; font-size: 14px;">
                                    <i class="ri-inbox-line" style="font-size: 40px; display: block; margin-bottom: 8px;"></i>
                                    No goal score records found matching the selected filters.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($goalScores->hasPages())
            <div class="p-3 border-top d-flex justify-content-between align-items-center">
                <div style="font-size: 13px; color: #64748b;">
                    Showing {{ $goalScores->firstItem() }} to {{ $goalScores->lastItem() }} of {{ $goalScores->total() }} results
                </div>
                <div>
                    {{ $goalScores->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>

</div>

@endsection
