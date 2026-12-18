@extends('layouts.app')

@section('title', 'Dashboard — Live Performance & Analytics')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">
<style>
.wrapper {
    padding: 0px !important;
}
.content {
    padding: 20px;
    width: 100%;
    overflow-x: hidden;
    background: #f5f7fb;
    min-height: 100vh;
}

/* =========================
   TOP SUMMARY STAT CARDS
========================= */
.cards {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 22px;
}
.stat-card {
    background: #ffffff;
    border-radius: 18px;
    padding: 18px 20px;
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
    border: 1px solid #edf1f7;
    transition: all .25s ease;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
}
.stat-card::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, #2563eb, #7c3aed);
}
.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 26px rgba(15, 23, 42, 0.09);
}
.stat-card .icon-box {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 23px;
    flex-shrink: 0;
    box-shadow: 0 8px 18px rgba(0, 0, 0, 0.12);
}
.stat-card h3 {
    font-size: 26px;
    font-weight: 800;
    color: #111827;
    margin: 0;
    line-height: 1.15;
}
.stat-card p {
    margin: 3px 0 4px;
    color: #6b7280;
    font-size: 13px;
    font-weight: 600;
}
.stat-card small a {
    text-decoration: none;
    color: #2563eb;
    font-weight: 700;
    font-size: 12px;
}
.employee .icon-box { background: linear-gradient(135deg, #2563eb, #60a5fa); }
.client .icon-box { background: linear-gradient(135deg, #10b981, #34d399); }
.ticket .icon-box { background: linear-gradient(135deg, #f59e0b, #fbbf24); }
.lead .icon-box { background: linear-gradient(135deg, #8b5cf6, #a78bfa); }
.project .icon-box { background: linear-gradient(135deg, #ef4444, #fb7185); }
.task .icon-box { background: linear-gradient(135deg, #06b6d4, #67e8f9); }
.event .icon-box { background: linear-gradient(135deg, #ec4899, #f472b6); }
.department .icon-box { background: linear-gradient(135deg, #14b8a6, #2dd4bf); }

/* =========================
   ANALYTICS CONTROL BAR & PANELS
========================= */
.analytics-bar {
    background: linear-gradient(135deg, #1e293b 0%, #312e81 60%, #4338ca 100%);
    border-radius: 18px;
    padding: 18px 22px;
    color: #fff;
    box-shadow: 0 10px 26px rgba(30, 41, 59, 0.16);
    margin-bottom: 20px;
}
.analytics-pill-group .btn {
    border-radius: 999px !important;
    font-size: 12.5px;
    font-weight: 600;
    padding: 6px 14px;
    border: 1px solid rgba(255, 255, 255, 0.30) !important;
    color: #ffffff !important;
    background: rgba(255, 255, 255, 0.12) !important;
    transition: all 0.18s ease;
}
.analytics-pill-group .btn:hover {
    background: rgba(255, 255, 255, 0.24) !important;
    color: #ffffff !important;
}
.analytics-pill-group .btn.active {
    background: #ffffff !important;
    color: #1e3a8a !important;
    border-color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
}
.domain-pill-group .an-cat-btn {
    border-radius: 10px !important;
    font-size: 12.5px;
    font-weight: 600;
    padding: 7px 14px;
    border: 1px solid rgba(255, 255, 255, 0.32) !important;
    background: rgba(255, 255, 255, 0.12) !important;
    color: #ffffff !important;
    transition: all 0.18s ease;
}
.domain-pill-group .an-cat-btn:hover {
    background: rgba(255, 255, 255, 0.25) !important;
    color: #ffffff !important;
    border-color: rgba(255, 255, 255, 0.55) !important;
}
.domain-pill-group .an-cat-btn.active {
    background: #ffffff !important;
    color: #1e3a8a !important;
    border-color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
}
.an-refresh-btn {
    border-radius: 8px !important;
    border: 1px solid rgba(255, 255, 255, 0.35) !important;
    background: rgba(255, 255, 255, 0.14) !important;
    color: #ffffff !important;
    padding: 5px 10px;
}
.an-refresh-btn:hover {
    background: #ffffff !important;
    color: #1e3a8a !important;
}
.an-report-btn {
    background: #facc15 !important;
    color: #111827 !important;
    border: 1px solid #facc15 !important;
    border-radius: 10px !important;
    font-weight: 700 !important;
    padding: 7px 14px;
}
.an-report-btn:hover {
    background: #fde047 !important;
    color: #111827 !important;
}
.an-panel {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid #e6ecf5;
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
}
.an-kpi {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid #e6ecf5;
    padding: 18px 20px;
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.04);
    height: 100%;
}
.an-kpi-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}
.bg-purple {
    background-color: #6f42c1 !important;
}
.chart-box-lg {
    position: relative;
    height: 310px;
    width: 100%;
}
.chart-box-sm {
    position: relative;
    height: 225px;
    width: 100%;
}

@media (max-width: 1200px) {
    .cards { grid-template-columns: repeat(3, 1fr); }
}
@media (max-width: 992px) {
    .cards { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 576px) {
    .cards { grid-template-columns: 1fr; }
    .content { padding: 14px; }
}
</style>
@endsection

@section('content')
<div class="content">
@php
    $authUser = Auth::user();
    $isEmp    = $authUser->is_admin === 'EMP';
    $isClient = $authUser->is_admin === 'CLI';
    $monthsList = [
        1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
        5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
        9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December',
    ];
    $dashActiveCompany = \App\Services\TenantManager::getActiveCompany();
@endphp

{{-- ================= ACTIVE COMPANY / TENANT WORKSPACE BANNER ================= --}}
@if(Auth::user()->is_admin === 'ADM')
    <div class="alert {{ $dashActiveCompany ? 'alert-primary border-primary' : 'alert-secondary border-secondary' }} d-flex align-items-center justify-content-between p-3 mb-4 rounded-4 shadow-sm" style="background: {{ $dashActiveCompany ? '#eff6ff' : '#f8fafc' }};">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width:42px; height:42px; background: {{ $dashActiveCompany ? '#2563eb' : '#64748b' }}; font-size:20px; flex-shrink:0;">
                <i class="{{ $dashActiveCompany ? 'ri-building-line' : 'ri-global-line' }}"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-uppercase fw-bold text-muted" style="font-size:11px; letter-spacing:0.5px;">Active Workspace Scope:</span>
                    @if($dashActiveCompany)
                        <span class="badge bg-primary text-white px-2 py-1">{{ $dashActiveCompany->company_code }}</span>
                    @else
                        <span class="badge bg-secondary text-white px-2 py-1">Global Master</span>
                    @endif
                </div>
                <h5 class="mb-0 fw-bold {{ $dashActiveCompany ? 'text-primary' : 'text-dark' }}">
                    {{ $dashActiveCompany ? $dashActiveCompany->name : 'All Companies (Global Aggregate View)' }}
                </h5>
                <small class="text-muted">
                    {{ $dashActiveCompany ? 'Showing dashboard metrics, performance, and workloads strictly for ' . $dashActiveCompany->name . '.' : 'Showing aggregated metrics across all registered companies in the system.' }}
                </small>
            </div>
        </div>
        <div class="d-none d-md-flex align-items-center gap-2">
            <span class="text-muted small">Switch scope:</span>
            <button type="button" onclick="document.getElementById('tenantSwitcherBtn')?.click()" class="badge bg-white text-primary border border-primary px-3 py-2 rounded-pill shadow-sm text-decoration-none" style="cursor:pointer;" title="Click to open company switcher">
                <i class="ri-arrow-up-line me-1"></i> Top Header Switcher
            </button>
        </div>
    </div>
@elseif(Auth::user()->is_admin === 'COM')
    <div class="alert alert-primary border-primary d-flex align-items-center gap-3 p-3 mb-4 rounded-4 shadow-sm" style="background: #eff6ff;">
        <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width:42px; height:42px; background: #2563eb; font-size:20px; flex-shrink:0;">
            <i class="ri-building-line"></i>
        </div>
        <div>
            <div class="d-flex align-items-center gap-2">
                <span class="text-uppercase fw-bold text-muted" style="font-size:11px; letter-spacing:0.5px;">Company Portal:</span>
                <span class="badge bg-primary text-white px-2 py-1">{{ Auth::user()->company_code }}</span>
            </div>
            <h5 class="mb-0 fw-bold text-primary">{{ Auth::user()->name }}</h5>
            <small class="text-muted">Welcome to your company workspace. Showing live data, employees, projects, and activities.</small>
        </div>
    </div>
@endif

{{-- ================= TOP QUICK COUNTERS ================= --}}
<div class="cards">
    @if(!$isClient && \App\Services\CompanyModuleService::hasModule('tickets'))
    <div class="stat-card ticket">
        <div>
            <p>Tickets</p>
            <h3>{{ $totalTicket }}</h3>
            <small><a href="{{ route('ticket.index') }}">View all →</a></small>
        </div>
        <div class="icon-box"><i class="ri-customer-service-2-line"></i></div>
    </div>
    @endif

    @if(\App\Services\CompanyModuleService::hasModule('projects'))
    <div class="stat-card project">
        <div>
            <p>Projects</p>
            <h3>{{ $totalProject }}</h3>
            <small><a href="{{ route('projects.index') }}">View all →</a></small>
        </div>
        <div class="icon-box"><i class="ri-folder-line"></i></div>
    </div>
    @endif

    @if(\App\Services\CompanyModuleService::hasModule('tasks'))
    <div class="stat-card task">
        <div>
            <p>Tasks</p>
            <h3>{{ $totalTask }}</h3>
            <small><a href="{{ route('tasks.index') }}">View all →</a></small>
        </div>
        <div class="icon-box"><i class="ri-checkbox-circle-line"></i></div>
    </div>
    @endif

    @if(!$isClient && \App\Services\CompanyModuleService::hasModule('meetings'))
    <div class="stat-card event">
        <div>
            <p>Event &amp; Meetings</p>
            <h3>{{ $totalMeeting }}</h3>
            <small><a href="{{ route('meetings.index') }}">View all →</a></small>
        </div>
        <div class="icon-box"><i class="ri-calendar-event-line"></i></div>
    </div>
    @endif

    @if(!$isEmp && !$isClient)
        @if(\App\Services\CompanyModuleService::hasModule('employees'))
        <div class="stat-card employee">
            <div>
                <p>Employees</p>
                <h3>{{ $totalEmployee }}</h3>
                <small><a href="{{ route('employees.index') }}">View all →</a></small>
            </div>
            <div class="icon-box"><i class="ri-user-settings-line"></i></div>
        </div>
        @endif

        @if(\App\Services\CompanyModuleService::hasModule('clients'))
        <div class="stat-card client">
            <div>
                <p>Clients</p>
                <h3>{{ $totalClient }}</h3>
                <small><a href="{{ route('clients.index') }}">View all →</a></small>
            </div>
            <div class="icon-box"><i class="ri-briefcase-4-line"></i></div>
        </div>
        @endif

        @if(\App\Services\CompanyModuleService::hasModule('leads'))
        <div class="stat-card lead">
            <div>
                <p>Leads</p>
                <h3>{{ $totalLeads }}</h3>
                <small><a href="{{ route('leads.index') }}">View all →</a></small>
            </div>
            <div class="icon-box"><i class="ri-user-search-line"></i></div>
        </div>
        @endif

        @if(\App\Services\CompanyModuleService::hasModule('departments'))
        <div class="stat-card department">
            <div>
                <p>Departments</p>
                <h3>{{ $totalDepartment }}</h3>
                <small><a href="{{ route('departments.index') }}">View all →</a></small>
            </div>
            <div class="icon-box"><i class="ri-node-tree"></i></div>
        </div>
        @endif
    @endif
</div>

{{-- ================= DYNAMIC ANALYTICS CONTROL BAR ================= --}}
<div class="analytics-bar">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="d-flex align-items-center gap-2">
                <i class="ri-bar-chart-grouped-fill fs-4 text-warning"></i>
                <h5 class="mb-0 fw-bold text-white">Live Performance &amp; Project Progress Analytics</h5>
                <span class="badge bg-warning text-dark" id="anPeriodBadge">{{ $initialAnalytics['filters']['period_label'] }}</span>
                <span class="spinner-border spinner-border-sm text-light d-none" id="anLoadingSpinner"></span>
            </div>
            <small class="text-white-50">
                Switch between <strong>Weekly / Monthly / Yearly</strong> performance and filter individually by <strong>Digital Marketing</strong> or <strong>Development</strong>.
            </small>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            {{-- Period Selector Pills --}}
            <div class="btn-group analytics-pill-group gap-1" role="group">
                <button type="button" class="btn an-period-btn {{ $initPeriod === 'weekly' ? 'active' : '' }}" data-period="weekly">Weekly</button>
                <button type="button" class="btn an-period-btn {{ $initPeriod === 'monthly' ? 'active' : '' }}" data-period="monthly">Monthly</button>
                <button type="button" class="btn an-period-btn {{ $initPeriod === 'yearly' ? 'active' : '' }}" data-period="yearly">Yearly</button>
            </div>

            {{-- Dynamic Date Pickers --}}
            <input type="week" id="anWeekPicker" class="form-control form-control-sm {{ $initPeriod === 'weekly' ? '' : 'd-none' }}" value="{{ $initWeek }}" style="width:155px;">

            <select id="anMonthPicker" class="form-select form-select-sm {{ $initPeriod === 'monthly' ? '' : 'd-none' }}" style="width:130px;">
                @foreach($monthsList as $mNum => $mName)
                    <option value="{{ $mNum }}" {{ (int)$initMonth === $mNum ? 'selected' : '' }}>{{ $mName }}</option>
                @endforeach
            </select>

            <select id="anYearPicker" class="form-select form-select-sm {{ $initPeriod === 'weekly' ? 'd-none' : '' }}" style="width:92px;">
                @foreach($availableYears as $yr)
                    <option value="{{ $yr }}" {{ (int)$initYear === (int)$yr ? 'selected' : '' }}>{{ $yr }}</option>
                @endforeach
            </select>

            <button type="button" id="anRefreshBtn" class="btn btn-sm an-refresh-btn" title="Refresh Live Analytics">
                <i class="ri-refresh-line"></i>
            </button>
        </div>
    </div>

    {{-- Domain Category Switcher --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3 pt-3" style="border-top: 1px solid rgba(255,255,255,0.16);">
        <div class="d-flex flex-wrap gap-2 domain-pill-group">
            <button type="button" class="btn btn-sm an-cat-btn {{ $initCategory === 'all' ? 'active' : '' }}" data-category="all">
                <i class="ri-apps-line me-1"></i> All Projects
            </button>
            <button type="button" class="btn btn-sm an-cat-btn {{ $initCategory === 'digital_marketing' ? 'active' : '' }}" data-category="digital_marketing">
                <i class="ri-megaphone-line me-1"></i> Digital Marketing Progress
            </button>
            <button type="button" class="btn btn-sm an-cat-btn {{ $initCategory === 'development' ? 'active' : '' }}" data-category="development">
                <i class="ri-code-s-slash-line me-1"></i> Development Progress
            </button>
            <button type="button" class="btn btn-sm an-cat-btn {{ $initCategory === 'hr' ? 'active' : '' }}" data-category="hr">
                <i class="ri-user-settings-line me-1"></i> HR
            </button>
            <button type="button" class="btn btn-sm an-cat-btn {{ $initCategory === 'other' ? 'active' : '' }}" data-category="other">
                <i class="ri-folder-3-line me-1"></i> Other
            </button>
        </div>
        @if(!$isClient)
        <a href="{{ route('performance.index') }}" class="btn btn-sm an-report-btn">
            <i class="ri-trophy-line me-1"></i> Full Performance Report
        </a>
        @endif
    </div>
</div>

{{-- ================= 4 DYNAMIC PERIOD KPI CARDS ================= --}}
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="an-kpi">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-semibold">Avg Performance Score</div>
                    <h3 class="fw-bold mb-1 mt-1" id="kpiAvgScore">0%</h3>
                    <span class="badge bg-primary" id="kpiAvgGrade">-</span>
                </div>
                <div class="an-kpi-icon bg-primary-subtle text-primary"><i class="ri-award-line"></i></div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="an-kpi">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-semibold">Period Completion Rate</div>
                    <h3 class="fw-bold mb-1 mt-1" id="kpiCompletionPct">0%</h3>
                    <small class="text-muted" id="kpiCompletionRatio">0 / 0 items done</small>
                </div>
                <div class="an-kpi-icon bg-success-subtle text-success"><i class="ri-checkbox-circle-line"></i></div>
            </div>
            <div class="progress mt-2" style="height:6px;">
                <div class="progress-bar bg-success" id="kpiCompletionBar" style="width:0%;"></div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="an-kpi">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-semibold">On-Time Delivery</div>
                    <h3 class="fw-bold mb-1 mt-1" id="kpiOnTimePct">0%</h3>
                    <small class="text-danger fw-semibold" id="kpiOverdueText">0 overdue items</small>
                </div>
                <div class="an-kpi-icon bg-info-subtle text-info"><i class="ri-timer-flash-line"></i></div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="an-kpi">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-semibold">Projects &amp; Activity</div>
                    <h3 class="fw-bold mb-1 mt-1" id="kpiProjectsCount">0</h3>
                    <small class="text-muted" id="kpiProjectsSub">0 completed • 0 overdue</small>
                </div>
                <div class="an-kpi-icon bg-warning-subtle text-warning"><i class="ri-pulse-line"></i></div>
            </div>
        </div>
    </div>
</div>

{{-- ================= MAIN TREND & STATUS ANALYTICS CHARTS ================= --}}
<div class="row g-3 mb-4">
    <div class="col-xl-8">
        <div class="an-panel p-3 p-md-4 h-100">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <div>
                    <h6 class="fw-bold mb-0"><i class="ri-line-chart-line text-primary me-1"></i> <span id="trendChartTitle">Monthly Performance &amp; Completion Trend</span></h6>
                    <small class="text-muted">Assigned vs Completed workload with live Performance % overlay</small>
                </div>
                <span class="badge bg-light text-dark border" id="trendGitBadge">Git Pushes: 0</span>
            </div>
            <div class="chart-box-lg">
                <canvas id="mainTrendChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="an-panel p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <h6 class="fw-bold mb-0"><i class="ri-pie-chart-2-line text-success me-1"></i> Project Health &amp; Domain Split</h6>
                <small class="text-muted">Status distribution &amp; DM vs Development score comparison</small>
                <div class="chart-box-sm mt-2">
                    <canvas id="statusDoughnutChart"></canvas>
                </div>
            </div>

            <div class="border-top pt-3 mt-3" id="domainCompareBox">
                <div class="small fw-bold text-uppercase text-muted mb-2" style="font-size:11px;">Domain Avg Score Comparison</div>
                <div class="mb-2">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="fw-semibold"><i class="ri-megaphone-line text-primary me-1"></i> Digital Marketing (<span id="cmpDmCount">0</span>)</span>
                        <strong id="cmpDmScore">0%</strong>
                    </div>
                    <div class="progress" style="height:7px;">
                        <div class="progress-bar bg-purple" id="cmpDmBar" style="width:0%;"></div>
                    </div>
                </div>
                <div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="fw-semibold"><i class="ri-code-box-line text-info me-1"></i> Development (<span id="cmpDevCount">0</span>)</span>
                        <strong id="cmpDevScore">0%</strong>
                    </div>
                    <div class="progress" style="height:7px;">
                        <div class="progress-bar bg-primary" id="cmpDevBar" style="width:0%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ================= INDIVIDUAL DIGITAL MARKETING & DEVELOPMENT PROGRESS PANELS ================= --}}
<div class="row g-3 mb-4" id="domainDeepDiveRow">
    {{-- DIGITAL MARKETING PROGRESS PANEL --}}
    <div class="col-xl-6" id="dmAnalyticsCol">
        <div class="an-panel p-3 p-md-4 h-100">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <div>
                    <h6 class="fw-bold mb-0">
                        <span class="badge bg-purple me-1"><i class="ri-megaphone-fill"></i></span>
                        Digital Marketing Progress Analytics
                    </h6>
                    <small class="text-muted">Videos, Posters &amp; Reels targets vs approved achievement + Client Rejections</small>
                </div>
                <span class="badge bg-purple text-white px-3 py-2" id="dmAvgBadge">Avg: 0%</span>
            </div>

            <div class="row g-2 mb-3 text-center">
                <div class="col-3">
                    <div class="p-2 rounded-3 bg-light border">
                        <div class="fw-bold fs-5 text-dark" id="dmKpiDeliv">0</div>
                        <div class="text-muted" style="font-size:11px;">Period Items</div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="p-2 rounded-3 bg-success-subtle border">
                        <div class="fw-bold fs-5 text-success" id="dmKpiApproved">0</div>
                        <div class="text-muted" style="font-size:11px;">Approved</div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="p-2 rounded-3 bg-warning-subtle border">
                        <div class="fw-bold fs-5 text-warning" id="dmKpiReview">0</div>
                        <div class="text-muted" style="font-size:11px;">In Review</div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="p-2 rounded-3 bg-danger-subtle border">
                        <div class="fw-bold fs-5 text-danger" id="dmKpiRej">0</div>
                        <div class="text-muted" style="font-size:11px;">Rejections</div>
                    </div>
                </div>
            </div>

            <div class="chart-box-sm mb-3">
                <canvas id="dmTargetChart"></canvas>
            </div>

            <div class="table-responsive" style="max-height:240px; overflow-y:auto;">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>DM Project</th>
                            <th>Achieved / Target</th>
                            <th>Rejections</th>
                            <th>Score</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="dmProjectsTableBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- DEVELOPMENT PROGRESS PANEL --}}
    <div class="col-xl-6" id="devAnalyticsCol">
        <div class="an-panel p-3 p-md-4 h-100">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <div>
                    <h6 class="fw-bold mb-0">
                        <span class="badge bg-primary me-1"><i class="ri-code-s-slash-line"></i></span>
                        Development Progress Analytics
                    </h6>
                    <small class="text-muted">Modules, Mobile App Screens, APIs, QA Test Cases &amp; Git Push velocity</small>
                </div>
                <span class="badge bg-primary text-white px-3 py-2" id="devAvgBadge">Avg: 0%</span>
            </div>

            <div class="row g-2 mb-3 text-center">
                <div class="col-3">
                    <div class="p-2 rounded-3 bg-light border">
                        <div class="fw-bold fs-6 text-primary" id="devKpiModules">0/0</div>
                        <div class="text-muted" style="font-size:11px;">Modules</div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="p-2 rounded-3 bg-info-subtle border">
                        <div class="fw-bold fs-6 text-dark" id="devKpiScreens">0/0</div>
                        <div class="text-muted" style="font-size:11px;">App Screens</div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="p-2 rounded-3 bg-success-subtle border">
                        <div class="fw-bold fs-6 text-success" id="devKpiQa">0/0</div>
                        <div class="text-muted" style="font-size:11px;">QA Passed</div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="p-2 rounded-3 bg-dark text-white border">
                        <div class="fw-bold fs-6" id="devKpiGit">0</div>
                        <div style="font-size:11px; opacity:0.85;">Git Pushes</div>
                    </div>
                </div>
            </div>

            <div class="chart-box-sm mb-3">
                <canvas id="devProgressChart"></canvas>
            </div>

            <div class="table-responsive" style="max-height:240px; overflow-y:auto;">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Dev Project &amp; Scope</th>
                            <th>Modules / Screens</th>
                            <th>QA / Git</th>
                            <th>Score</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="devProjectsTableBody"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ================= LIVE PROJECT PROGRESS TRACKER & EMPLOYEE PERFORMANCE ================= --}}
<div class="row g-3">
    <div class="{{ $isClient ? 'col-12' : 'col-xl-7' }}">
        <div class="an-panel p-3 p-md-4 h-100">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <div>
                    <h6 class="fw-bold mb-0"><i class="ri-rocket-2-line text-danger me-1"></i> Live Project-wise Progress Tracker</h6>
                    <small class="text-muted">Click any project to jump straight into its Workspace or Team Chat</small>
                </div>
                <input type="text" id="dashProjectSearch" class="form-control form-control-sm" style="width:200px;" placeholder="Search project...">
            </div>

            <div class="table-responsive" style="max-height:360px; overflow-y:auto;">
                <table class="table table-bordered table-hover align-middle mb-0" id="dashProjectsTable">
                    <thead class="table-light">
                        <tr>
                            <th>Project &amp; Domain</th>
                            <th style="min-width:140px;">Completion</th>
                            <th>Deadline</th>
                            <th>Score</th>
                            <th style="width:95px;">Quick Open</th>
                        </tr>
                    </thead>
                    <tbody id="dashProjectsBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    @if(!$isClient)
    <div class="col-xl-5">
        <div class="an-panel p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold mb-0"><i class="ri-medal-line text-warning me-1"></i> Employee Performance Leaderboard</h6>
                    <small class="text-muted">Auto-scored on completion, on-time delivery &amp; quality</small>
                </div>
                <a href="{{ route('performance.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>

            <div id="dashTopEmployeesList" class="d-flex flex-column gap-2" style="max-height:360px; overflow-y:auto;"></div>
        </div>
    </div>
    @endif
</div>

</div>
@endsection

@section('script')
<!-- <script src="{{ asset('assets/js/dashboard.js') }}"></script> -->
<script>
$(document).ready(function () {
    let currentState = {
        period: @json($initPeriod),
        category: @json($initCategory),
        year: {{ (int)$initYear }},
        month: {{ (int)$initMonth }},
        week: @json($initWeek),
    };

    const initialPayload = @json($initialAnalytics);
    const isClientUser = {{ $isClient ? 'true' : 'false' }};

    let mainTrendChart = null;
    let statusDoughnutChart = null;
    let dmTargetChart = null;
    let devProgressChart = null;

    function esc(str) {
        return String(str || '').replace(/[&<>"']/g, function (m) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[m];
        });
    }

    function syncPickerVisibility() {
        if (currentState.period === 'weekly') {
            $('#anWeekPicker').removeClass('d-none');
            $('#anMonthPicker').addClass('d-none');
            $('#anYearPicker').addClass('d-none');
        } else if (currentState.period === 'monthly') {
            $('#anWeekPicker').addClass('d-none');
            $('#anMonthPicker').removeClass('d-none');
            $('#anYearPicker').removeClass('d-none');
        } else {
            $('#anWeekPicker').addClass('d-none');
            $('#anMonthPicker').addClass('d-none');
            $('#anYearPicker').removeClass('d-none');
        }
    }

    function renderAnalytics(d) {
        if (!d) return;

        // 1. Header badge & Period KPIs
        $('#anPeriodBadge').text(d.filters.period_label || '');
        const pTitle = d.filters.period === 'yearly' ? 'Yearly (Month-by-Month)' : (d.filters.period === 'weekly' ? 'Weekly (Day-by-Day)' : 'Monthly (Week-by-Week)');
        const catTitle = d.filters.category === 'all' ? 'All Projects' : (d.filters.category === 'digital_marketing' ? 'Digital Marketing' : (d.filters.category === 'development' ? 'Development' : d.filters.category.toUpperCase()));
        $('#trendChartTitle').text(`${pTitle} Performance — ${catTitle}`);
        $('#trendGitBadge').text(`Git Pushes (${d.filters.period_label}): ${d.kpis.period_git_pushes}`);

        $('#kpiAvgScore').text((d.kpis.avg_performance_score || 0) + '%');
        $('#kpiAvgGrade').attr('class', 'badge bg-' + (d.kpis.avg_badge || 'primary')).text(d.kpis.avg_grade || '-');

        $('#kpiCompletionPct').text((d.kpis.period_completion_pct || 0) + '%');
        $('#kpiCompletionRatio').text(`${d.kpis.period_completed || 0} / ${d.kpis.period_assigned || 0} items completed`);
        $('#kpiCompletionBar').css('width', Math.min(100, d.kpis.period_completion_pct || 0) + '%');

        $('#kpiOnTimePct').text((d.kpis.period_on_time_pct || 0) + '%');
        $('#kpiOverdueText').text(`${d.kpis.period_overdue || 0} overdue item(s)`);

        $('#kpiProjectsCount').text(d.kpis.total_projects || 0);
        $('#kpiProjectsSub').text(`${d.kpis.completed_projects || 0} completed • ${d.kpis.overdue_projects || 0} overdue`);

        // 2. Domain comparison bars
        const dmSum = (d.category_summary && d.category_summary.digital_marketing) ? d.category_summary.digital_marketing : { count: 0, avg_score: 0 };
        const devSum = (d.category_summary && d.category_summary.development) ? d.category_summary.development : { count: 0, avg_score: 0 };
        $('#cmpDmCount').text(dmSum.count);
        $('#cmpDmScore').text(dmSum.avg_score + '%');
        $('#cmpDmBar').css('width', Math.min(100, dmSum.avg_score) + '%');
        $('#cmpDevCount').text(devSum.count);
        $('#cmpDevScore').text(devSum.avg_score + '%');
        $('#cmpDevBar').css('width', Math.min(100, devSum.avg_score) + '%');

        // 3. Main Trend Chart (Assigned vs Completed Bars + Performance % Line)
        const trendDatasets = [
            {
                type: 'bar',
                label: 'Assigned / Planned',
                data: d.trend.assigned || [],
                backgroundColor: 'rgba(99, 102, 241, 0.32)',
                borderColor: '#6366f1',
                borderWidth: 1.5,
                borderRadius: 6,
                yAxisID: 'y',
            },
            {
                type: 'bar',
                label: 'Completed / Approved',
                data: d.trend.completed || [],
                backgroundColor: 'rgba(16, 185, 129, 0.78)',
                borderColor: '#059669',
                borderWidth: 1.5,
                borderRadius: 6,
                yAxisID: 'y',
            },
            {
                type: 'line',
                label: 'Performance %',
                data: d.trend.perf_pct || [],
                borderColor: '#f59e0b',
                backgroundColor: 'rgba(245, 158, 11, 0.12)',
                borderWidth: 3,
                tension: 0.35,
                fill: true,
                pointRadius: 4,
                yAxisID: 'y1',
            }
        ];

        if (d.filters.category === 'development') {
            trendDatasets.push({
                type: 'line',
                label: 'Git Pushes',
                data: d.trend.git_pushes || [],
                borderColor: '#0f172a',
                borderDash: [5, 4],
                borderWidth: 2,
                tension: 0.3,
                pointRadius: 3,
                yAxisID: 'y',
            });
        }

        if (mainTrendChart) mainTrendChart.destroy();
        mainTrendChart = new Chart(document.getElementById('mainTrendChart'), {
            data: {
                labels: d.trend.labels || [],
                datasets: trendDatasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 8 } }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 }, title: { display: true, text: 'Items / Pushes' } },
                    y1: { beginAtZero: true, max: 100, position: 'right', grid: { drawOnChartArea: false }, title: { display: true, text: 'Performance (%)' } }
                }
            }
        });

        // 4. Status Doughnut Chart
        const sb = d.status_breakdown || {};
        if (statusDoughnutChart) statusDoughnutChart.destroy();
        statusDoughnutChart = new Chart(document.getElementById('statusDoughnutChart'), {
            type: 'doughnut',
            data: {
                labels: ['Completed', 'In Progress', 'Pending', 'On Hold', 'Overdue'],
                datasets: [{
                    data: [sb.completed || 0, sb.in_progress || 0, sb.pending || 0, sb.on_hold || 0, sb.overdue || 0],
                    backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#64748b', '#ef4444'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '64%',
                plugins: {
                    legend: { position: 'right', labels: { boxWidth: 10, font: { size: 11 } } }
                }
            }
        });

        // 5. Individual Domain Panels Visibility (All = side-by-side; DM = full width DM; Dev = full width Dev)
        if (d.filters.category === 'digital_marketing') {
            $('#domainDeepDiveRow').show();
            $('#dmAnalyticsCol').show().removeClass('col-xl-6').addClass('col-12');
            $('#devAnalyticsCol').hide();
        } else if (d.filters.category === 'development') {
            $('#domainDeepDiveRow').show();
            $('#devAnalyticsCol').show().removeClass('col-xl-6').addClass('col-12');
            $('#dmAnalyticsCol').hide();
        } else if (d.filters.category === 'all') {
            $('#domainDeepDiveRow').show();
            $('#dmAnalyticsCol').show().removeClass('col-12').addClass('col-xl-6');
            $('#devAnalyticsCol').show().removeClass('col-12').addClass('col-xl-6');
        } else {
            $('#domainDeepDiveRow').hide();
        }

        // 6. Render Digital Marketing Deep Dive
        const dm = d.dm_metrics || {};
        $('#dmAvgBadge').text(`Avg: ${dm.avg_score || 0}% (${dm.projects_count || 0} projects)`);
        $('#dmKpiDeliv').text(dm.period_deliverables || 0);
        $('#dmKpiApproved').text(dm.period_approved || 0);
        $('#dmKpiReview').text(dm.period_review || 0);
        $('#dmKpiRej').text(dm.period_rejections || 0);

        if (dmTargetChart) dmTargetChart.destroy();
        if (d.filters.category === 'all' || d.filters.category === 'digital_marketing') {
            dmTargetChart = new Chart(document.getElementById('dmTargetChart'), {
                type: 'bar',
                data: {
                    labels: ['Videos', 'Posters', 'Reels', 'Other'],
                    datasets: [
                        {
                            label: 'Target (Plans)',
                            data: [
                                (dm.targets && dm.targets.videos) || 0,
                                (dm.targets && dm.targets.posters) || 0,
                                (dm.targets && dm.targets.reels) || 0,
                                (dm.targets && dm.targets.other) || 0
                            ],
                            backgroundColor: 'rgba(111, 66, 193, 0.28)',
                            borderColor: '#6f42c1',
                            borderWidth: 1.5,
                            borderRadius: 6
                        },
                        {
                            label: 'Achieved (Approved)',
                            data: [
                                (dm.achieved && dm.achieved.videos) || 0,
                                (dm.achieved && dm.achieved.posters) || 0,
                                (dm.achieved && dm.achieved.reels) || 0,
                                (dm.achieved && dm.achieved.other) || 0
                            ],
                            backgroundColor: 'rgba(16, 185, 129, 0.82)',
                            borderColor: '#059669',
                            borderWidth: 1.5,
                            borderRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'top', labels: { boxWidth: 10 } } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });
        }

        let dmRows = '';
        if (dm.projects && dm.projects.length) {
            dm.projects.forEach(p => {
                dmRows += `
                    <tr>
                        <td>
                            <div class="fw-semibold small">${esc(p.project_name)}</div>
                            <div class="text-muted" style="font-size:11px;">${esc(p.client_name)}</div>
                        </td>
                        <td class="small">
                            <strong>${p.achieved}</strong> / ${p.target_total || p.total_deliv}
                            <div class="progress mt-1" style="height:5px;">
                                <div class="progress-bar bg-purple" style="width:${Math.min(100, p.completion)}%;"></div>
                            </div>
                        </td>
                        <td><span class="badge ${p.rejections > 0 ? 'bg-danger-subtle text-danger' : 'bg-light text-muted'}">${p.rejections}</span></td>
                        <td><span class="badge bg-${esc(p.badge_color)}">${p.overall_score}%</span></td>
                        <td class="text-end"><a href="${esc(p.workspace_url)}" class="btn btn-sm btn-outline-primary py-0 px-2" title="Open Workspace"><i class="ri-arrow-right-line"></i></a></td>
                    </tr>`;
            });
        } else {
            dmRows = '<tr><td colspan="5" class="text-center text-muted py-3 small">No Digital Marketing projects found.</td></tr>';
        }
        $('#dmProjectsTableBody').html(dmRows);

        // 7. Render Development Deep Dive
        const dv = d.dev_metrics || {};
        $('#devAvgBadge').text(`Avg: ${dv.avg_score || 0}% (${dv.projects_count || 0} projects)`);
        $('#devKpiModules').text(`${dv.modules_done || 0}/${dv.modules_total || 0}`);
        $('#devKpiScreens').text(`${dv.screens_done || 0}/${dv.screens_total || 0}`);
        $('#devKpiQa').text(`${dv.qa_passed || 0}/${dv.qa_total || 0}`);
        $('#devKpiGit').text(dv.git_pushes_period || 0);

        if (devProgressChart) devProgressChart.destroy();
        if (d.filters.category === 'all' || d.filters.category === 'development') {
            devProgressChart = new Chart(document.getElementById('devProgressChart'), {
                type: 'bar',
                data: {
                    labels: ['Modules', 'Mobile Screens', 'Required APIs', 'QA Test Cases'],
                    datasets: [
                        {
                            label: 'Total Planned',
                            data: [dv.modules_total || 0, dv.screens_total || 0, dv.apis_total || 0, dv.qa_total || 0],
                            backgroundColor: 'rgba(59, 130, 246, 0.25)',
                            borderColor: '#2563eb',
                            borderWidth: 1.5,
                            borderRadius: 6
                        },
                        {
                            label: 'Completed / Passed',
                            data: [dv.modules_done || 0, dv.screens_done || 0, dv.apis_done || 0, dv.qa_passed || 0],
                            backgroundColor: 'rgba(16, 185, 129, 0.85)',
                            borderColor: '#059669',
                            borderWidth: 1.5,
                            borderRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'top', labels: { boxWidth: 10 } } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });
        }

        let devRows = '';
        if (dv.projects && dv.projects.length) {
            dv.projects.forEach(p => {
                devRows += `
                    <tr>
                        <td>
                            <div class="fw-semibold small">${esc(p.project_name)}</div>
                            <span class="badge bg-info-subtle text-dark" style="font-size:10px;">${esc(p.scope_label)}</span>
                        </td>
                        <td class="small">
                            <div>Mod: <strong>${p.modules_done}/${p.modules_total}</strong></div>
                            ${p.has_mobile ? `<div class="text-muted" style="font-size:11px;">Scr: <strong>${p.screens_done}/${p.screens_total}</strong></div>` : ''}
                        </td>
                        <td class="small">
                            <span class="badge bg-success-subtle text-success">QA ${p.qa_passed}/${p.qa_total}</span>
                            <span class="badge bg-dark ms-1"><i class="ri-git-commit-line"></i> ${p.git_pushes}</span>
                        </td>
                        <td><span class="badge bg-${esc(p.badge_color)}">${p.overall_score}%</span></td>
                        <td class="text-end"><a href="${esc(p.workspace_url)}" class="btn btn-sm btn-outline-primary py-0 px-2" title="Open Workspace"><i class="ri-arrow-right-line"></i></a></td>
                    </tr>`;
            });
        } else {
            devRows = '<tr><td colspan="5" class="text-center text-muted py-3 small">No Development projects found.</td></tr>';
        }
        $('#devProjectsTableBody').html(devRows);

        // 8. Live Project-wise Progress Table
        let pHtml = '';
        const pList = d.projects_progress || [];
        if (pList.length) {
            pList.forEach(p => {
                const deadHtml = p.is_overdue
                    ? `<span class="badge bg-danger">Overdue ${p.overdue_days}d</span><div class="text-muted" style="font-size:10.5px;">${esc(p.deadline)}</div>`
                    : `<span class="small text-dark">${esc(p.deadline)}</span>`;
                const chatBtn = !isClientUser
                    ? `<a href="${esc(p.chat_url)}" class="btn btn-sm btn-outline-success py-0 px-2" title="Open Project Chat"><i class="ri-whatsapp-line"></i></a>`
                    : '';
                pHtml += `
                    <tr class="dash-proj-row" data-search="${esc((p.project_name + ' ' + p.category_label + ' ' + p.client_name).toLowerCase())}">
                        <td>
                            <div class="fw-semibold small">${esc(p.project_name)}</div>
                            <div class="d-flex gap-1 flex-wrap mt-1">
                                <span class="badge ${esc(p.category_badge_class)}" style="font-size:10px;">${esc(p.category_label)}</span>
                                <span class="badge bg-light text-dark border" style="font-size:10px;">${esc(p.project_status)}</span>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex justify-content-between small">
                                <span>${p.completed_items}/${p.total_items}</span>
                                <strong>${p.completion_score}%</strong>
                            </div>
                            <div class="progress mt-1" style="height:6px;">
                                <div class="progress-bar bg-${esc(p.badge_color)}" style="width:${Math.min(100, p.completion_score)}%;"></div>
                            </div>
                        </td>
                        <td>${deadHtml}</td>
                        <td>
                            <span class="badge bg-${esc(p.badge_color)}">${p.overall_score}%</span>
                            <div class="text-muted" style="font-size:10.5px;">${esc(p.grade)}</div>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="${esc(p.workspace_url)}" class="btn btn-sm btn-outline-primary py-0 px-2" title="Open Project Workspace"><i class="ri-folder-open-line"></i></a>
                                ${chatBtn}
                            </div>
                        </td>
                    </tr>`;
            });
        } else {
            pHtml = '<tr><td colspan="5" class="text-center py-4 text-muted small">No projects found in this category.</td></tr>';
        }
        $('#dashProjectsBody').html(pHtml);

        // 9. Top Employees Leaderboard
        if (!isClientUser) {
            let eHtml = '';
            const emps = d.top_employees || [];
            if (emps.length) {
                emps.forEach((e, idx) => {
                    const rankBadge = idx === 0 ? 'bg-warning text-dark' : (idx === 1 ? 'bg-secondary text-white' : (idx === 2 ? 'bg-info text-dark' : 'bg-light text-dark border'));
                    eHtml += `
                        <a href="${esc(e.profile_url)}" class="text-decoration-none text-dark d-flex align-items-center justify-content-between p-2 px-3 rounded-3 border bg-light-subtle hover-shadow">
                            <div class="d-flex align-items-center gap-2 min-w-0">
                                <span class="badge ${rankBadge} rounded-pill">#${idx + 1}</span>
                                <div class="min-w-0">
                                    <div class="fw-semibold small text-truncate">${esc(e.name)}</div>
                                    <div class="text-muted text-truncate" style="font-size:11px;">${esc(e.role)} • Done ${e.completed}/${e.assigned} • On-Time ${e.on_time_pct}%</div>
                                </div>
                            </div>
                            <div class="text-end flex-shrink-0 ms-2">
                                <span class="badge bg-${esc(e.badge_color)}">${e.score}%</span>
                                <div class="text-muted" style="font-size:10px;">${esc(e.grade)}</div>
                            </div>
                        </a>`;
                });
            } else {
                eHtml = '<div class="text-center text-muted py-4 small">No employee performance data available yet.</div>';
            }
            $('#dashTopEmployeesList').html(eHtml);
        }
    }

    function fetchLiveAnalytics() {
        $('#anLoadingSpinner').removeClass('d-none');
        $.get("{{ route('dashboard.analytics') }}", currentState, function (res) {
            if (res && res.success && res.data) {
                renderAnalytics(res.data);
            }
        }).always(function () {
            $('#anLoadingSpinner').addClass('d-none');
        });
    }

    // Period switcher (Weekly / Monthly / Yearly)
    $('.an-period-btn').on('click', function () {
        currentState.period = $(this).data('period');
        $('.an-period-btn').removeClass('active');
        $(this).addClass('active');
        syncPickerVisibility();
        fetchLiveAnalytics();
    });

    // Category switcher (All / Digital Marketing / Development / HR / Other)
    $('.an-cat-btn').on('click', function () {
        currentState.category = $(this).data('category');
        $('.an-cat-btn').removeClass('active');
        $(this).addClass('active');
        fetchLiveAnalytics();
    });

    $('#anYearPicker').on('change', function () {
        currentState.year = Number($(this).val());
        fetchLiveAnalytics();
    });
    $('#anMonthPicker').on('change', function () {
        currentState.month = Number($(this).val());
        fetchLiveAnalytics();
    });
    $('#anWeekPicker').on('change', function () {
        currentState.week = $(this).val();
        fetchLiveAnalytics();
    });
    $('#anRefreshBtn').on('click', fetchLiveAnalytics);

    // Search inside Live Project Progress table
    $('#dashProjectSearch').on('input', function () {
        const q = ($(this).val() || '').trim().toLowerCase();
        $('#dashProjectsTable tbody tr.dash-proj-row').each(function () {
            const hay = String($(this).data('search') || '');
            $(this).toggle(!q || hay.indexOf(q) !== -1);
        });
    });

    // Boot immediately with server-preloaded analytics (0ms blank wait!)
    syncPickerVisibility();
    renderAnalytics(initialPayload);
});
</script>
@endsection
