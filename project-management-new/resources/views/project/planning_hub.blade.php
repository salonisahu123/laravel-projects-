@extends('layouts.app')

@section('title', 'Weekly & Monthly Project Planning Hub')

@section('css')
<style>
    .plan-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 58%, #3730a3 100%);
        border-radius: 18px;
        padding: 20px 24px;
        color: #fff;
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.16);
        margin-bottom: 20px;
    }
    .plan-pill-btn {
        border-radius: 999px !important;
        font-size: 12.5px;
        font-weight: 600;
        padding: 6px 14px;
        border: 1px solid rgba(255, 255, 255, 0.32) !important;
        background: rgba(255, 255, 255, 0.12) !important;
        color: #ffffff !important;
        transition: all 0.15s ease;
    }
    .plan-pill-btn:hover {
        background: rgba(255, 255, 255, 0.24) !important;
        color: #ffffff !important;
    }
    .plan-pill-btn.active {
        background: #ffffff !important;
        color: #1e3a8a !important;
        border-color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
    }
    .plan-cat-btn {
        border-radius: 10px !important;
        font-size: 12.5px;
        font-weight: 600;
        padding: 6px 13px;
        border: 1px solid rgba(255, 255, 255, 0.30) !important;
        background: rgba(255, 255, 255, 0.10) !important;
        color: #ffffff !important;
        transition: all 0.15s ease;
    }
    .plan-cat-btn:hover {
        background: rgba(255, 255, 255, 0.22) !important;
        color: #ffffff !important;
    }
    .plan-cat-btn.active {
        background: #facc15 !important;
        color: #111827 !important;
        border-color: #facc15 !important;
        font-weight: 700 !important;
    }
    .plan-kpi-card {
        background: #fff;
        border-radius: 15px;
        border: 1px solid #e6ecf5;
        padding: 16px 18px;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.04);
        height: 100%;
    }
    .plan-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .plan-tabs .nav-link {
        border-radius: 10px;
        font-weight: 600;
        color: #334155;
        background: #e2e8f0;
        padding: 9px 16px;
        border: none;
    }
    .plan-tabs .nav-link.active {
        background: #1e3a8a;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(30, 58, 138, 0.25);
    }
    .plan-tabs .nav-link.tab-warn.active {
        background: #dc2626;
        color: #ffffff;
    }
    .proj-plan-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        overflow: hidden;
        margin-bottom: 16px;
    }
    .proj-plan-header {
        background: #f8fafc;
        padding: 14px 18px;
        border-bottom: 1px solid #e2e8f0;
    }
    .bg-purple {
        background-color: #6f42c1 !important;
    }
</style>
@endsection

@section('content')
@php
    $monthsList = [
        1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
        5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
        9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December',
    ];
    $initF = $initialData['filters'];
@endphp

<div class="container-fluid px-2 px-md-3">
    {{-- ================= HERO CONTROL BAR ================= --}}
    <div class="plan-hero">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <i class="ri-calendar-check-fill fs-4 text-warning"></i>
                    <h4 class="mb-0 fw-bold text-white">Weekly &amp; Monthly Project Planning Hub</h4>
                    <span class="badge bg-warning text-dark fw-semibold" id="planPeriodBadge">{{ $initF['period_label'] }}</span>
                    <span class="spinner-border spinner-border-sm text-light d-none" id="planSpinner"></span>
                </div>
                <small class="text-white-50">
                    Instantly inspect what is planned for <strong>This Week / Last Week / This Month / Last Month</strong> across Digital Marketing &amp; Development, spot <strong>Unplanned Projects</strong>, and compare previous period performance.
                </small>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('projects.index') }}" class="btn btn-sm plan-pill-btn">
                    <i class="ri-arrow-left-line me-1"></i> Projects List
                </a>
                <a href="{{ route('dashboard') }}" class="btn btn-sm plan-pill-btn">
                    <i class="ri-bar-chart-grouped-line me-1"></i> Analytics Dashboard
                </a>
            </div>
        </div>

        {{-- Row 1: Quick Period Presets + Custom Pickers --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3 pt-3" style="border-top: 1px solid rgba(255,255,255,0.16);">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" class="btn btn-sm plan-pill-btn mode-btn {{ $initF['mode'] === 'this_week' ? 'active' : '' }}" data-mode="this_week">
                    <i class="ri-calendar-event-line me-1"></i> This Week
                </button>
                <button type="button" class="btn btn-sm plan-pill-btn mode-btn {{ $initF['mode'] === 'last_week' ? 'active' : '' }}" data-mode="last_week">
                    Last Week
                </button>
                <button type="button" class="btn btn-sm plan-pill-btn mode-btn {{ $initF['mode'] === 'this_month' ? 'active' : '' }}" data-mode="this_month">
                    <i class="ri-calendar-2-line me-1"></i> This Month
                </button>
                <button type="button" class="btn btn-sm plan-pill-btn mode-btn {{ $initF['mode'] === 'last_month' ? 'active' : '' }}" data-mode="last_month">
                    Last Month
                </button>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="input-group input-group-sm" style="width:195px;">
                    <span class="input-group-text bg-white text-dark fw-semibold">Week</span>
                    <input type="week" id="customWeekPicker" class="form-control" value="{{ $initF['iso_week'] }}">
                </div>
                <div class="input-group input-group-sm" style="width:225px;">
                    <select id="customMonthPicker" class="form-select">
                        @foreach($monthsList as $mNum => $mName)
                            <option value="{{ $mNum }}" {{ (int)$initF['month'] === $mNum ? 'selected' : '' }}>{{ $mName }}</option>
                        @endforeach
                    </select>
                    <select id="customYearPicker" class="form-select" style="max-width:85px;">
                        @foreach($availableYears as $yr)
                            <option value="{{ $yr }}" {{ (int)$initF['year'] === (int)$yr ? 'selected' : '' }}>{{ $yr }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Row 2: Domain Category Filter + Search + Completed Switch --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3">
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-sm plan-cat-btn {{ $initF['category'] === 'all' ? 'active' : '' }}" data-category="all">All Projects</button>
                <button type="button" class="btn btn-sm plan-cat-btn {{ $initF['category'] === 'digital_marketing' ? 'active' : '' }}" data-category="digital_marketing">
                    <i class="ri-megaphone-line me-1"></i> Digital Marketing
                </button>
                <button type="button" class="btn btn-sm plan-cat-btn {{ $initF['category'] === 'development' ? 'active' : '' }}" data-category="development">
                    <i class="ri-code-s-slash-line me-1"></i> Development
                </button>
                <button type="button" class="btn btn-sm plan-cat-btn {{ $initF['category'] === 'hr' ? 'active' : '' }}" data-category="hr">HR</button>
                <button type="button" class="btn btn-sm plan-cat-btn {{ $initF['category'] === 'other' ? 'active' : '' }}" data-category="other">Other</button>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-3">
                <div class="form-check form-switch mb-0">
                    <input class="form-check-input" type="checkbox" id="includeCompletedToggle" {{ !empty($initF['include_completed']) ? 'checked' : '' }}>
                    <label class="form-check-label small text-white" for="includeCompletedToggle">Include Completed Projects</label>
                </div>
                <input type="text" id="planSearchInput" class="form-control form-control-sm" style="width:210px;" placeholder="Search project / client / dev...">
            </div>
        </div>
    </div>

    {{-- ================= 4 EXECUTIVE SUMMARY KPI CARDS ================= --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="plan-kpi-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-semibold">Planned Projects</div>
                        <h3 class="fw-bold text-success mb-1 mt-1" id="kpiPlanned">0 / 0</h3>
                        <small class="text-muted" id="kpiPlannedPct">0% projects have active plan</small>
                    </div>
                    <div class="plan-kpi-icon bg-success-subtle text-success"><i class="ri-checkbox-multiple-line"></i></div>
                </div>
                <div class="progress mt-2" style="height:6px;">
                    <div class="progress-bar bg-success" id="kpiPlannedBar" style="width:0%;"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="plan-kpi-card border-danger-subtle" style="cursor:pointer;" id="jumpUnplannedCard" title="Click to inspect Unplanned Projects">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-danger small fw-bold">⚠️ Unplanned (No Plan!)</div>
                        <h3 class="fw-bold text-danger mb-1 mt-1" id="kpiUnplanned">0</h3>
                        <small class="text-muted">Active projects missing plan for this period</small>
                    </div>
                    <div class="plan-kpi-icon bg-danger-subtle text-danger"><i class="ri-alert-line"></i></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="plan-kpi-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-semibold">Current Period Work</div>
                        <h3 class="fw-bold text-primary mb-1 mt-1" id="kpiCurExecPct">0%</h3>
                        <small class="text-muted" id="kpiCurRatio">0 / 0 done • 0 overdue</small>
                    </div>
                    <div class="plan-kpi-icon bg-primary-subtle text-primary"><i class="ri-task-line"></i></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="plan-kpi-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-semibold" id="kpiPrevLabel">Last Week Performance</div>
                        <h3 class="fw-bold text-dark mb-1 mt-1" id="kpiPrevExecPct">0%</h3>
                        <span class="badge bg-light text-dark border" id="kpiDeltaBadge">0% vs previous</span>
                    </div>
                    <div class="plan-kpi-icon bg-warning-subtle text-warning"><i class="ri-line-chart-line"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= 3 MAIN VIEW TABS ================= --}}
    <ul class="nav nav-pills plan-tabs gap-2 mb-3" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" id="tab-planned-btn" data-bs-toggle="tab" data-bs-target="#pane-planned" type="button">
                <i class="ri-calendar-check-line me-1"></i> Planned Projects &amp; Work (<span id="tabPlannedCount">0</span>)
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link tab-warn" id="tab-unplanned-btn" data-bs-toggle="tab" data-bs-target="#pane-unplanned" type="button">
                <i class="ri-error-warning-line me-1"></i> Unplanned / No Planning (<span id="tabUnplannedCount">0</span>)
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="tab-compare-btn" data-bs-toggle="tab" data-bs-target="#pane-compare" type="button">
                <i class="ri-scales-3-line me-1"></i> Current vs Previous Performance (<span id="tabCompareCount">0</span>)
            </button>
        </li>
    </ul>

    <div class="tab-content">
        {{-- TAB 1: PLANNED PROJECTS & WORK BREAKDOWN --}}
        <div class="tab-pane fade show active" id="pane-planned">
            <div id="plannedProjectsContainer"></div>
        </div>

        {{-- TAB 2: UNPLANNED PROJECTS (MISSING PLANNING ALERT) --}}
        <div class="tab-pane fade" id="pane-unplanned">
            <div class="card border-0 shadow-sm" style="border-radius:14px;">
                <div class="card-header bg-danger-subtle py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h6 class="mb-0 fw-bold text-danger">
                            <i class="ri-alarm-warning-fill me-1"></i> Projects With NO Planning in <span id="unplannedPeriodText"></span>
                        </h6>
                        <small class="text-dark">These active projects have zero targets, zero deliverables, zero modules/screens, and zero tasks scheduled in this period.</small>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:45px;">#</th>
                                    <th>Project &amp; Category</th>
                                    <th>Client</th>
                                    <th>Assigned Team</th>
                                    <th>Project Deadline</th>
                                    <th>Previous Period Perf</th>
                                    <th>Overall Score</th>
                                    <th style="width:170px;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="unplannedTableBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB 3: CURRENT VS PREVIOUS PERIOD COMPARISON --}}
        <div class="tab-pane fade" id="pane-compare">
            <div class="card border-0 shadow-sm" style="border-radius:14px;">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="ri-bar-chart-2-line text-primary me-1"></i> Period-over-Period Performance Comparison</h6>
                    <small class="text-muted">Comparing <strong id="cmpCurLabel">Current</strong> vs <strong id="cmpPrevLabel">Previous</strong> execution across projects</small>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Project &amp; Domain</th>
                                    <th id="cmpThPrev">Previous Period</th>
                                    <th id="cmpThCur">Current Period</th>
                                    <th>Change (Trend)</th>
                                    <th>Overall Score</th>
                                    <th>Workspace</th>
                                </tr>
                            </thead>
                            <tbody id="compareTableBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$(document).ready(function () {
    let hubState = {
        mode: @json($initF['mode']),
        category: @json($initF['category']),
        week: @json($initF['iso_week']),
        month: {{ (int)$initF['month'] }},
        year: {{ (int)$initF['year'] }},
        include_completed: {{ !empty($initF['include_completed']) ? 1 : 0 }}
    };

    let latestPayload = @json($initialData);

    function esc(str) {
        return String(str || '').replace(/[&<>"']/g, function (m) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[m];
        });
    }

    function matchesSearch(p) {
        const q = ($('#planSearchInput').val() || '').trim().toLowerCase();
        if (!q) return true;
        const hay = [p.project_name, p.category_label, p.client_name, p.member_names, p.dev_scope_label].join(' ').toLowerCase();
        return hay.indexOf(q) !== -1;
    }

    function renderHub(d) {
        if (!d) return;
        latestPayload = d;
        const s = d.summary || {};
        const f = d.filters || {};

        $('#planPeriodBadge').text(f.period_label || '');
        $('#unplannedPeriodText').text(f.period_label || '');
        $('#kpiPrevLabel').text((f.prev_label || 'Previous') + ' Performance');
        $('#cmpCurLabel').text(f.period_label || 'Current');
        $('#cmpPrevLabel').text(f.prev_label || 'Previous');
        $('#cmpThPrev').text(f.prev_label || 'Previous');
        $('#cmpThCur').text(f.period_label || 'Current');

        // KPIs
        $('#kpiPlanned').text(`${s.planned_count || 0} / ${s.total_projects || 0}`);
        $('#kpiPlannedPct').text(`${s.planned_pct || 0}% projects have active planning`);
        $('#kpiPlannedBar').css('width', Math.min(100, s.planned_pct || 0) + '%');
        $('#kpiUnplanned').text(s.unplanned_count || 0);
        $('#kpiCurExecPct').text((s.cur_exec_pct || 0) + '%');
        $('#kpiCurRatio').text(`${s.cur_completed || 0} / ${s.cur_total_items || 0} done • ${s.cur_overdue || 0} overdue`);
        $('#kpiPrevExecPct').text((s.prev_exec_pct || 0) + '%');

        const delta = Number(s.exec_delta_pct || 0);
        const deltaCls = delta > 0 ? 'bg-success text-white' : (delta < 0 ? 'bg-danger text-white' : 'bg-secondary text-white');
        const deltaTxt = (delta > 0 ? '↑ +' : (delta < 0 ? '↓ ' : '→ ')) + delta + '% vs ' + (f.prev_label || 'previous');
        $('#kpiDeltaBadge').attr('class', 'badge ' + deltaCls).text(deltaTxt);

        const planned = (d.planned_projects || []).filter(matchesSearch);
        const unplanned = (d.unplanned_projects || []).filter(matchesSearch);
        const compare = (d.comparison_rows || []).filter(matchesSearch);

        $('#tabPlannedCount').text(planned.length);
        $('#tabUnplannedCount').text(unplanned.length);
        $('#tabCompareCount').text(compare.length);

        // 1. Render Planned Projects Cards
        if (!planned.length) {
            $('#plannedProjectsContainer').html(`
                <div class="card border-0 shadow-sm p-5 text-center text-muted" style="border-radius:14px;">
                    <i class="ri-calendar-close-line fs-1 text-warning d-block mb-2"></i>
                    <h6 class="fw-bold text-dark">No Planned Work Found for ${esc(f.period_label)}</h6>
                    <p class="small mb-2">Check the <strong>Unplanned Projects (${unplanned.length})</strong> tab to see active projects that still need weekly/monthly planning.</p>
                </div>
            `);
        } else {
            let cardsHtml = '';
            planned.forEach(p => {
                const c = p.current || {};
                const pr = p.previous || {};
                const dm = c.dm_targets || {};

                let dmStrip = '';
                if (p.category === 'digital_marketing' && (dm.plans_count > 0 || dm.target_videos + dm.target_posters + dm.target_reels + dm.target_other > 0)) {
                    dmStrip = `
                        <div class="d-flex flex-wrap gap-2 px-3 py-2 bg-light border-bottom small">
                            <span class="fw-bold text-purple"><i class="ri-bullseye-line me-1"></i>Targets (${esc((dm.plan_labels || []).join(', ') || 'Plan')}):</span>
                            <span class="badge bg-primary-subtle text-primary border">Videos: ${dm.achieved_videos}/${dm.target_videos}</span>
                            <span class="badge bg-success-subtle text-success border">Posters: ${dm.achieved_posters}/${dm.target_posters}</span>
                            <span class="badge bg-info-subtle text-dark border">Reels: ${dm.achieved_reels}/${dm.target_reels}</span>
                            ${dm.target_other > 0 ? `<span class="badge bg-secondary-subtle text-dark border">Other: ${dm.achieved_other}/${dm.target_other}</span>` : ''}
                        </div>`;
                }

                let devStrip = '';
                if (p.category === 'development') {
                    devStrip = `
                        <div class="d-flex flex-wrap gap-2 px-3 py-2 bg-light border-bottom small">
                            <span class="fw-bold text-primary"><i class="ri-code-box-line me-1"></i>Dev Activity (${esc(p.dev_scope_label || 'Development')}):</span>
                            <span class="badge bg-dark"><i class="ri-git-commit-line me-1"></i>Git Pushes: ${c.git_pushes || 0}</span>
                            <span class="badge bg-success-subtle text-success border">QA Passed: ${c.qa_passed || 0}/${c.qa_total || 0}</span>
                        </div>`;
                }

                let itemsRows = '';
                if (c.items && c.items.length) {
                    c.items.forEach(it => {
                        const stCls = it.is_done ? 'bg-success' : (it.is_late ? 'bg-danger' : 'bg-warning text-dark');
                        itemsRows += `
                            <tr>
                                <td style="width:165px;"><span class="badge ${esc(it.kind_cls)}" style="font-size:10.5px;">${esc(it.kind)}</span></td>
                                <td class="fw-semibold small">${esc(it.title)}</td>
                                <td class="small text-muted" style="width:155px;"><i class="ri-user-line me-1"></i>${esc(it.assignee)}</td>
                                <td class="small" style="width:95px;">${esc(it.due)}</td>
                                <td style="width:115px;"><span class="badge ${stCls}">${esc(it.status)}</span></td>
                            </tr>`;
                    });
                } else {
                    itemsRows = '<tr><td colspan="5" class="text-muted small text-center py-2">Monthly/Weekly Target Plan is active — individual deliverables/tasks not added yet.</td></tr>';
                }

                const prevBadge = pr.has_planning
                    ? `<span class="badge bg-light text-dark border" title="${esc(f.prev_label)}">${esc(f.prev_label.split('(')[0].trim())}: ${pr.completion_pct}% (${pr.completed}/${pr.total_items})</span>`
                    : `<span class="badge bg-light text-muted border">${esc(f.prev_label.split('(')[0].trim())}: No Plan</span>`;

                cardsHtml += `
                    <div class="proj-plan-card">
                        <div class="proj-plan-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <h6 class="fw-bold mb-0">${esc(p.project_name)}</h6>
                                    <span class="badge ${esc(p.category_badge_class)}">${esc(p.category_label)}</span>
                                    <span class="badge bg-light text-dark border">${esc(p.client_name)}</span>
                                    ${p.is_project_overdue ? `<span class="badge bg-danger">Deadline Crossed ${p.project_overdue_days}d</span>` : ''}
                                </div>
                                <div class="small text-muted mt-1">
                                    <i class="ri-team-line me-1"></i>${esc(p.member_names)} • Deadline: <strong>${esc(p.deadline)}</strong>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                ${prevBadge}
                                <span class="badge bg-${c.completion_pct >= 75 ? 'success' : (c.completion_pct >= 40 ? 'primary' : 'warning text-dark')} px-2 py-2">
                                    This Period: ${c.completed}/${c.total_items} (${c.completion_pct}%)
                                </span>
                                <a href="${esc(p.workspace_url)}" class="btn btn-sm btn-primary"><i class="ri-folder-open-line me-1"></i> Workspace</a>
                                <a href="${esc(p.chat_url)}" class="btn btn-sm btn-outline-success" title="Open Project Chat"><i class="ri-whatsapp-line"></i></a>
                            </div>
                        </div>
                        ${dmStrip}
                        ${devStrip}
                        <div class="p-3">
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Type</th>
                                            <th>Planned Work / Deliverable / Module</th>
                                            <th>Assigned To</th>
                                            <th>Due Date</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>${itemsRows}</tbody>
                                </table>
                            </div>
                        </div>
                    </div>`;
            });
            $('#plannedProjectsContainer').html(cardsHtml);
        }

        // 2. Render Unplanned Projects Table
        let unpHtml = '';
        if (!unplanned.length) {
            unpHtml = '<tr><td colspan="8" class="text-center py-4 text-success fw-semibold"><i class="ri-checkbox-circle-fill me-1"></i> Awesome! Every active project has planning in this period.</td></tr>';
        } else {
            unplanned.forEach((p, idx) => {
                const pr = p.previous || {};
                const deadHtml = p.is_project_overdue
                    ? `<span class="badge bg-danger">Overdue ${p.project_overdue_days}d</span><div class="small text-muted">${esc(p.deadline)}</div>`
                    : `<span class="small">${esc(p.deadline)}</span>`;
                const prevHtml = pr.has_planning
                    ? `<span class="badge bg-info-subtle text-dark border">${pr.completion_pct}% (${pr.completed}/${pr.total_items})</span>`
                    : `<span class="badge bg-danger-subtle text-danger">No Plan Earlier Too</span>`;

                unpHtml += `
                    <tr>
                        <td>${idx + 1}</td>
                        <td>
                            <div class="fw-bold small">${esc(p.project_name)}</div>
                            <span class="badge ${esc(p.category_badge_class)}" style="font-size:10px;">${esc(p.category_label)}</span>
                            ${p.dev_scope_label ? `<span class="badge bg-info-subtle text-dark ms-1" style="font-size:10px;">${esc(p.dev_scope_label)}</span>` : ''}
                        </td>
                        <td class="small">${esc(p.client_name)}</td>
                        <td class="small text-muted" style="max-width:180px;">${esc(p.member_names)}</td>
                        <td>${deadHtml}</td>
                        <td>${prevHtml}</td>
                        <td><span class="badge bg-${esc(p.overall_badge)}">${p.overall_score}%</span></td>
                        <td>
                            <a href="${esc(p.workspace_url)}" class="btn btn-sm btn-danger w-100">
                                <i class="ri-add-circle-line me-1"></i> Create Plan
                            </a>
                        </td>
                    </tr>`;
            });
        }
        $('#unplannedTableBody').html(unpHtml);

        // 3. Render Current vs Previous Period Comparison Table
        let cmpHtml = '';
        if (!compare.length) {
            cmpHtml = '<tr><td colspan="6" class="text-center py-4 text-muted small">No planned data in either current or previous period.</td></tr>';
        } else {
            compare.forEach(p => {
                const c = p.current || {};
                const pr = p.previous || {};
                const dVal = Number(p.delta_pct || 0);
                const dBadge = dVal > 0
                    ? `<span class="badge bg-success">↑ +${dVal}%</span>`
                    : (dVal < 0 ? `<span class="badge bg-danger">↓ ${dVal}%</span>` : '<span class="badge bg-secondary">→ 0%</span>');

                cmpHtml += `
                    <tr>
                        <td>
                            <div class="fw-bold small">${esc(p.project_name)}</div>
                            <span class="badge ${esc(p.category_badge_class)}" style="font-size:10px;">${esc(p.category_label)}</span>
                        </td>
                        <td class="small">
                            ${pr.has_planning
                                ? `<strong>${pr.completion_pct}%</strong> (${pr.completed}/${pr.total_items})<div class="text-muted" style="font-size:11px;">On-Time: ${pr.on_time_pct}%</div>`
                                : '<span class="text-muted">No Plan</span>'}
                        </td>
                        <td class="small">
                            ${c.has_planning
                                ? `<strong>${c.completion_pct}%</strong> (${c.completed}/${c.total_items})<div class="text-muted" style="font-size:11px;">On-Time: ${c.on_time_pct}% • Overdue: ${c.overdue}</div>`
                                : '<span class="badge bg-danger-subtle text-danger">No Plan</span>'}
                        </td>
                        <td>${dBadge}</td>
                        <td><span class="badge bg-${esc(p.overall_badge)}">${p.overall_score}% (${esc(p.overall_grade)})</span></td>
                        <td><a href="${esc(p.workspace_url)}" class="btn btn-sm btn-outline-primary py-0 px-2">Open</a></td>
                    </tr>`;
            });
        }
        $('#compareTableBody').html(cmpHtml);
    }

    function fetchHubData() {
        $('#planSpinner').removeClass('d-none');
        $.get("{{ route('projects.planning.data') }}", hubState, function (res) {
            if (res && res.success && res.data) {
                renderHub(res.data);
            }
        }).always(function () {
            $('#planSpinner').addClass('d-none');
        });
    }

    $('.mode-btn').on('click', function () {
        hubState.mode = $(this).data('mode');
        $('.mode-btn').removeClass('active');
        $(this).addClass('active');
        fetchHubData();
    });

    $('#customWeekPicker').on('change', function () {
        hubState.mode = 'custom_week';
        hubState.week = $(this).val();
        $('.mode-btn').removeClass('active');
        fetchHubData();
    });

    $('#customMonthPicker, #customYearPicker').on('change', function () {
        hubState.mode = 'custom_month';
        hubState.month = Number($('#customMonthPicker').val());
        hubState.year = Number($('#customYearPicker').val());
        $('.mode-btn').removeClass('active');
        fetchHubData();
    });

    $('.plan-cat-btn').on('click', function () {
        hubState.category = $(this).data('category');
        $('.plan-cat-btn').removeClass('active');
        $(this).addClass('active');
        fetchHubData();
    });

    $('#includeCompletedToggle').on('change', function () {
        hubState.include_completed = $(this).is(':checked') ? 1 : 0;
        fetchHubData();
    });

    $('#planSearchInput').on('input', function () {
        renderHub(latestPayload);
    });

    $('#jumpUnplannedCard').on('click', function () {
        const btn = document.getElementById('tab-unplanned-btn');
        if (btn) new bootstrap.Tab(btn).show();
    });

    // Boot immediately with server-preloaded data
    renderHub(latestPayload);
});
</script>
@endsection
