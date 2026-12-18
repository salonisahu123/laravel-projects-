@extends('layouts.app')

@section('title', $project->project_name . ' — More Information')

@section('css')
<style>
    .ws-hero {
        background: linear-gradient(135deg, #1e3a8a 0%, #3730a3 55%, #4f46e5 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #fff;
        box-shadow: 0 10px 25px rgba(30, 58, 138, 0.18);
    }
    .ws-score-box {
        background: rgba(255, 255, 255, 0.14);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 14px;
        padding: 14px 20px;
        min-width: 190px;
        text-align: center;
    }
    .ws-hero .btn {
        border-radius: 8px;
        padding: 7px 14px;
        font-size: 12.5px;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .ws-btn-back {
        background: #ffffff !important;
        color: #1e293b !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }
    .ws-btn-back:hover {
        background: #f8fafc !important;
        color: #1d4ed8 !important;
        border-color: #cbd5e1 !important;
    }
    .ws-kpi-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
        transition: transform 0.15s ease;
    }
    .ws-kpi-card:hover {
        transform: translateY(-2px);
    }
    .ws-icon-circle {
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
    .ws-nav-pills .nav-link {
        border-radius: 10px;
        font-weight: 600;
        color: #334155 !important;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        padding: 10px 18px;
        transition: all 0.2s ease;
    }
    .ws-nav-pills .nav-link:hover:not(.active) {
        background: #e2e8f0 !important;
        color: #0f172a !important;
        border-color: #cbd5e1 !important;
    }
    .ws-nav-pills .nav-link.active {
        background: #2563eb !important;
        color: #ffffff !important;
        border-color: #2563eb !important;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.28);
    }
    .ws-nav-pills .nav-link.active * {
        color: #ffffff !important;
    }
    .plan-card {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        transition: box-shadow 0.2s;
    }
    .plan-card:hover {
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
    }

        /* ===== CONTENT & PUBLISHING CALENDAR STYLES ===== */
    .content-cal-grid {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 8px;
    }
    @media (max-width: 991px) {
        .content-cal-grid {
            min-width: 780px;
        }
        #contentCalMonthView {
            overflow-x: auto;
            padding-bottom: 8px;
        }
    }
    .content-cal-day-cell {
        min-height: 130px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        padding: 6px;
        display: flex;
        flex-direction: column;
        transition: border-color 0.15s, box-shadow 0.15s;
        position: relative;
    }
    .content-cal-day-cell:hover {
        border-color: #94a3b8;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
    }
    .content-cal-day-cell.is-today {
        border: 2px solid #2563eb !important;
        background: #f8fafc !important;
    }
    .content-cal-day-cell.other-month {
        background: #fbfbfb;
        opacity: 0.45;
    }
    .content-cal-day-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 5px;
        padding-bottom: 3px;
        border-bottom: 1px dashed #f1f5f9;
    }
    .content-cal-day-num {
        font-weight: 700;
        font-size: 13px;
        color: #1e293b;
    }
    .content-cal-day-cell.is-today .content-cal-day-num {
        color: #2563eb;
    }
    .content-cal-post-card {
        border-radius: 7px;
        padding: 4px 6px;
        margin-bottom: 5px;
        font-size: 11px;
        font-weight: 500;
        cursor: pointer;
        transition: transform 0.12s, box-shadow 0.12s;
        border-left: 3.5px solid #2563eb;
        background: #ffffff;
        border-top: 1px solid #f1f5f9;
        border-right: 1px solid #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    }
    .content-cal-post-card:hover {
        transform: translateY(-1.5px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }
    .content-cal-post-card.type-reel {
        border-left-color: #8b5cf6 !important;
        background: #faf5ff;
    }
    .content-cal-post-card.type-poster {
        border-left-color: #0284c7 !important;
        background: #f0f9ff;
    }
    .content-cal-post-card.type-video {
        border-left-color: #dc2626 !important;
        background: #fef2f2;
    }
    .content-cal-post-card.type-other {
        border-left-color: #d97706 !important;
        background: #fffbeb;
    }
    .content-cal-add-btn {
        opacity: 0;
        transition: opacity 0.15s;
        border-radius: 4px;
        padding: 0 4px;
        font-size: 10px;
        border: none;
        background: rgba(37,99,235,0.1);
        color: #2563eb;
    }
    .content-cal-day-cell:hover .content-cal-add-btn {
        opacity: 1;
    }
    .cal-chip {
        font-size: 9.5px;
        font-weight: 700;
        border-radius: 4px;
        padding: 1px 5px;
        display: inline-flex;
        align-items: center;
        gap: 2px;
    }

    /* ===== BRAND KIT SWATCHES ===== */
    .color-swatch-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .color-swatch-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08);
    }
    .color-swatch-preview {
        height: 76px;
        width: 100%;
        position: relative;
        display: flex;
        align-items: flex-end;
        justify-content: flex-end;
        padding: 8px;
    }
    .logo-checker-light {
        background-image: linear-gradient(45deg, #f1f5f9 25%, transparent 25%),
            linear-gradient(-45deg, #f1f5f9 25%, transparent 25%),
            linear-gradient(45deg, transparent 75%, #f1f5f9 75%),
            linear-gradient(-45deg, transparent 75%, #f1f5f9 75%);
        background-size: 16px 16px;
        background-position: 0 0, 0 8px, 8px -8px, -8px 0px;
    }

    /* ===== WHATSAPP PROJECT CHAT UI ===== */
    .wa-wrapper {
        display: flex;
        height: 620px;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid #d1d7db;
        background: #fff;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.08);
    }
    .wa-sidebar {
        width: 285px;
        min-width: 260px;
        border-right: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        background: #fff;
    }
    .wa-sidebar-header {
        background: #075E54;
        color: #fff;
        padding: 14px 16px;
        font-weight: 600;
    }
    .wa-sidebar-body {
        flex: 1;
        overflow-y: auto;
        padding: 10px 12px;
    }
    .wa-main {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-width: 0;
        background: #efeae2;
    }
    .wa-chat-header {
        background: #075E54;
        color: #fff;
        padding: 12px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .wa-messages {
        flex: 1;
        overflow-y: auto;
        padding: 18px 22px;
        background-color: #efeae2;
        background-image: radial-gradient(rgba(11, 20, 26, 0.06) 1px, transparent 1px);
        background-size: 20px 20px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .wa-date-pill, .wa-date-divider {
        align-self: center;
        background: rgba(255, 255, 255, 0.95);
        color: #54656f;
        font-size: 11px;
        font-weight: 600;
        padding: 4px 14px;
        border-radius: 12px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
        margin: 8px auto;
        display: inline-block;
        text-align: center;
    }
    .wa-row, .wa-msg-row {
        display: flex;
        flex-direction: column;
        max-width: 76%;
        margin-bottom: 6px;
        width: fit-content;
    }
    .wa-row.mine, .wa-msg-row.mine {
        align-self: flex-end;
        align-items: flex-end;
        margin-left: auto;
    }
    .wa-row.theirs, .wa-msg-row.theirs {
        align-self: flex-start;
        align-items: flex-start;
        margin-right: auto;
    }
    .wa-bubble {
        padding: 8px 12px 6px;
        border-radius: 10px;
        position: relative;
        box-shadow: 0 1px 2px rgba(11, 20, 26, 0.12);
        word-wrap: break-word;
        font-size: 13.5px;
        line-height: 1.45;
        min-width: 130px;
    }
    .wa-row.mine .wa-bubble, .wa-msg-row.mine .wa-bubble {
        background: #d9fdd3 !important;
        border-top-right-radius: 2px !important;
        color: #111b21 !important;
    }
    .wa-row.theirs .wa-bubble, .wa-msg-row.theirs .wa-bubble {
        background: #ffffff !important;
        border-top-left-radius: 2px !important;
        color: #111b21 !important;
    }
    .wa-row.theirs.is-client .wa-bubble, .wa-msg-row.theirs.is-client .wa-bubble {
        border-left: 3px solid #2563eb !important;
        background: #ffffff !important;
    }
    .wa-row.theirs.is-staff .wa-bubble, .wa-msg-row.theirs.is-staff .wa-bubble {
        border-left: 3px solid #059669 !important;
        background: #ffffff !important;
    }
    .wa-sender, .wa-sender-name {
        font-size: 12px;
        font-weight: 700;
        color: #075E54;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .wa-sender.client-sender, .wa-sender-name.client-sender {
        color: #1d4ed8 !important;
    }
    .wa-sender.staff-sender, .wa-sender-name.staff-sender {
        color: #047857 !important;
    }
    .wa-attachment-img {
        max-height: 240px;
        max-width: 300px;
        border-radius: 8px;
        object-fit: cover;
        display: block;
        cursor: pointer;
    }
    .wa-file-card {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 12px;
        background: rgba(0, 0, 0, 0.04);
        border-radius: 8px;
        border: 1px solid rgba(0, 0, 0, 0.08);
    }
    .wa-text {
        white-space: pre-wrap;
        word-break: break-word;
        font-size: 13.5px;
        color: #111b21 !important;
        margin-top: 2px;
        margin-bottom: 2px;
    }
    .wa-deleted-bubble {
        font-style: italic;
        color: #64748b !important;
    }
    .wa-meta {
        font-size: 10.5px;
        color: #667781;
        margin-top: 4px;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 6px;
    }
    .wa-header {
        background: #1e3a8a !important;
        color: #ffffff !important;
        padding: 12px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border-top-left-radius: 14px;
        border-top-right-radius: 14px;
    }
    .wa-header, .wa-header * {
        color: #ffffff;
    }
    .wa-header .badge.bg-warning {
        background-color: #fef08a !important;
        color: #854d0e !important;
        border: 1px solid #fde047 !important;
        font-weight: 600;
    }
    .wa-header .btn-outline-light {
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.6) !important;
        background-color: transparent !important;
        text-decoration: none !important;
        font-weight: 500;
        padding: 5px 12px;
        border-radius: 8px;
    }
    .wa-header .btn-outline-light:hover {
        color: #1e3a8a !important;
        background-color: #ffffff !important;
        border-color: #ffffff !important;
    }
    .wa-composer {
        background: #f0f2f5;
        padding: 10px 14px;
        border-top: 1px solid #d1d7db;
    }
    .wa-send-btn {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #00a884;
        color: #fff;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }
    .wa-send-btn:hover {
        background: #008f72;
    }

    /* ===== DLP / ANTI-SCREENSHOT / ANTI-DOWNLOAD SHIELD ===== */
    .dlp-protected {
        -webkit-user-select: none !important;
        -moz-user-select: none !important;
        -ms-user-select: none !important;
        user-select: none !important;
        -webkit-touch-callout: none !important;
    }
    .dlp-protected img,
    .dlp-protected canvas,
    .dlp-protected video {
        -webkit-user-drag: none !important;
        user-drag: none !important;
    }
    .dlp-blurred {
        filter: blur(22px) !important;
        pointer-events: none !important;
        transition: filter 0.12s ease;
    }
    .secure-viewer-stage {
        position: relative;
        min-height: 68vh;
        max-height: 78vh;
        overflow-y: auto;
        background: #0f172a;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        padding: 20px;
    }
    .secure-watermark-layer {
        position: fixed;
        inset: 0;
        pointer-events: none;
        z-index: 1065;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-around;
        overflow: hidden;
        opacity: 0.14;
    }
    .secure-watermark-text {
        transform: rotate(-28deg);
        font-size: 15px;
        font-weight: 700;
        color: #94a3b8;
        white-space: nowrap;
        padding: 40px 30px;
        user-select: none;
    }
    .wa-msg-actions {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-left: 6px;
        opacity: 1;
    }
    .wa-action-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        padding: 0;
        border-radius: 50%;
        font-size: 13px;
        line-height: 1;
        text-decoration: none !important;
        cursor: pointer;
        border: 1px solid rgba(0, 0, 0, 0.08);
        background: rgba(255, 255, 255, 0.85);
        transition: all 0.15s ease;
    }
    .wa-action-pill.info-pill {
        color: #0284c7 !important;
    }
    .wa-action-pill.info-pill:hover {
        background: #e0f2fe;
        border-color: #38bdf8;
    }
    .wa-action-pill.del-pill {
        color: #dc2626 !important;
    }
    .wa-action-pill.del-pill:hover {
        background: #fee2e2;
        border-color: #f87171;
    }
    .wa-tick-read { color: #53bdeb !important; }
    .wa-tick-delivered { color: #667781 !important; }
    .wa-tick-sent { color: #8696a0 !important; }
    @media print {
        #tab-chat, #secureViewerModal, #waMsgInfoModal {
            display: none !important;
            visibility: hidden !important;
        }
    }
    @media (max-width: 991px) {
        .wa-sidebar { display: none; }
        .wa-wrapper { height: 540px; }
    }
</style>
@endsection

@section('content')
@php
    $category = $project->project_category ?? 'other';
    $showMobileTab = ($category === 'development') && ($project->has_mobile_app || $mobileScreens->count() > 0);
    $activeTab = old('active_tab') ?: (request('tab') ?: session('active_tab'));
    if ($activeTab === 'client-chat') {
        $activeTab = 'client_chat';
    }
    if (!$activeTab) {
        if ($access['isClient']) {
            if ($category === 'digital_marketing' && $access['clientViewDeliverables']) $activeTab = 'deliverables';
            elseif ($category === 'development' && $access['clientViewModules']) $activeTab = $project->is_only_mobile_app ? 'mobile_screens' : 'modules';
            elseif ($access['clientViewDeliverables'] && $category !== 'development') $activeTab = 'deliverables';
            elseif ($access['clientViewBranding']) $activeTab = 'branding';
            elseif ($access['canViewMeetings']) $activeTab = 'meetings';
            elseif ($access['canAccessClientChat']) $activeTab = 'client_chat';
            elseif ($access['clientViewTasks']) $activeTab = 'tasks';
            elseif ($access['clientViewPerformance']) $activeTab = 'team';
            else $activeTab = 'branding';
        } elseif ($category === 'digital_marketing') {
            $activeTab = 'deliverables';
        } elseif ($category === 'development') {
            $activeTab = $project->is_only_mobile_app ? 'mobile_screens' : 'modules';
        } else {
            $activeTab = 'deliverables';
        }
    }
@endphp

@component('components.breadcrumb')
    @slot('li_1') Projects @endslot
    @slot('title') {{ $project->project_name }} — More Information @endslot
@endcomponent

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show">
    <strong>Please fix the following errors:</strong>
    <ul class="mb-0 mt-1">
        @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- ================= HERO BANNER ================= --}}
<div class="ws-hero mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge {{ $project->category_badge_class }} px-3 py-2" style="font-size: 12px;">
                    <i class="ri-price-tag-3-line me-1"></i> {{ $project->category_label }}
                </span>
                @if($category === 'development' && $project->development_type_label)
                <span class="badge bg-info text-dark px-3 py-2" style="font-size: 12px;">
                    <i class="{{ $project->has_mobile_app ? 'ri-smartphone-line' : 'ri-global-line' }} me-1"></i> {{ $project->development_type_label }}
                </span>
                @endif
                <span class="badge bg-light text-dark px-3 py-2" style="font-size: 12px;">
                    {{ ucfirst($project->project_type ?? 'client') }} Project
                </span>
                <span class="badge bg-{{ $project->project_status == 'completed' ? 'success' : ($project->project_status == 'in_progress' ? 'info' : 'warning text-dark') }} px-3 py-2" style="font-size: 12px;">
                    Status: {{ ucfirst(str_replace('_', ' ', $project->project_status ?? 'pending')) }}
                </span>
                @if($performance['is_project_overdue'])
                    <span class="badge bg-danger px-3 py-2" style="font-size: 12px;">
                        <i class="ri-alarm-warning-fill me-1"></i> Deadline Crossed by {{ $performance['project_overdue_days'] }} Days (-{{ $performance['deadline_penalty'] }} pts)
                    </span>
                @endif
            </div>

            <div class="d-flex align-items-center gap-3">
                @if($project->project_logo)
                    <div class="bg-white rounded-3 p-1 shadow-sm d-flex align-items-center justify-content-center" style="width:54px; height:54px; overflow:hidden;">
                        <img src="{{ asset($project->project_logo) }}" alt="Logo" style="max-width:46px; max-height:46px; object-fit:contain;">
                    </div>
                @endif
                <h3 class="text-white fw-bold mb-1">{{ $project->project_name }}</h3>
            </div>

            <div class="d-flex flex-wrap gap-3 text-white-50 small mt-2">
                @if($project->client)
                    <span><i class="ri-user-star-line me-1"></i> Client: <strong class="text-white">{{ $project->client->name }}</strong></span>
                @endif
                <span><i class="ri-calendar-line me-1"></i> Start: <strong class="text-white">{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('d M Y') : '-' }}</strong></span>
                <span><i class="ri-timer-line me-1"></i> Deadline: <strong class="text-white">{{ $project->deadline ? \Carbon\Carbon::parse($project->deadline)->format('d M Y') : '-' }}</strong></span>
                <span><i class="ri-team-line me-1"></i> Team Members: <strong class="text-white">{{ $project->members->count() }}</strong></span>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-3">
            @if($access['clientViewPerformance'])
            <div class="ws-score-box">
                <div class="small text-white-50 text-uppercase fw-semibold">Auto Performance</div>
                <div class="display-6 fw-bold text-white my-1">{{ $performance['overall_score'] }}%</div>
                <span class="badge bg-{{ $performance['badge_color'] }}">{{ $performance['grade'] }}</span>
            </div>
            @endif

            <div class="d-flex flex-column gap-2">
                <a href="{{ route('projects.show', $project->id) }}" class="btn btn-light btn-sm fw-semibold shadow-sm d-inline-flex align-items-center justify-content-center" style="background: #ffffff !important; color: #1e293b !important; border: 1px solid #ffffff !important;">
                    <i class="ri-pie-chart-line me-1 text-primary"></i> Project Overview
                </a>
                @if($access['canManage'])
                <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-warning btn-sm fw-semibold shadow-sm d-inline-flex align-items-center justify-content-center text-white" style="background: #f59e0b !important; border-color: #f59e0b !important;">
                    <i class="ri-pencil-line me-1"></i> Edit Project
                </a>
                @endif
                <a href="{{ route('projects.index') }}" class="btn ws-btn-back btn-sm fw-semibold shadow-sm d-inline-flex align-items-center justify-content-center" style="background: #ffffff !important; color: #1e293b !important; border: 1px solid #e2e8f0 !important;">
                    <i class="ri-arrow-left-line me-1 text-primary"></i> Back to Projects
                </a>
            </div>
        </div>
    </div>
</div>

{{-- ================= AUTO PERFORMANCE KPI CARDS ================= --}}
@if($access['clientViewPerformance'])
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card ws-kpi-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">Completion Progress</div>
                    <h3 class="fw-bold mb-1 mt-1">{{ $performance['completion_score'] }}%</h3>
                    <small class="text-muted">{{ $performance['completed_items'] }} / {{ $performance['total_items'] }} items done</small>
                </div>
                <div class="ws-icon-circle bg-primary-subtle text-primary">
                    <i class="ri-checkbox-circle-line"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card ws-kpi-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">On-Time Delivery Score</div>
                    <h3 class="fw-bold mb-1 mt-1">{{ $performance['on_time_score'] }}%</h3>
                    <small class="text-muted">
                        On-Time: <strong class="text-success">{{ $performance['on_time_items'] }}</strong> •
                        Crossed: <strong class="text-danger">{{ $performance['deadline_crossed_cnt'] }}</strong>
                    </small>
                </div>
                <div class="ws-icon-circle bg-success-subtle text-success">
                    <i class="ri-time-line"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card ws-kpi-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">
                        @if($category === 'development') QA Test Pass Rate @else Quality / Approval Score @endif
                    </div>
                    <h3 class="fw-bold mb-1 mt-1">{{ $performance['quality_score'] }}%</h3>
                    <small class="text-muted">
                        @if($category === 'development')
                            Passed: {{ $performance['dev_stats']['tc_passed'] }} / Failed: {{ $performance['dev_stats']['tc_failed'] }}
                        @else
                            Client Rejections: <strong class="text-danger">{{ $performance['dm_stats']['total_rejections'] }}</strong> • Uploads: {{ $performance['dm_stats']['uploaded_assets'] }}
                        @endif
                    </small>
                </div>
                <div class="ws-icon-circle bg-warning-subtle text-warning">
                    <i class="ri-award-line"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card ws-kpi-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">Linked Tasks Synced</div>
                    <h3 class="fw-bold mb-1 mt-1">{{ $performance['completed_tasks'] }} / {{ $performance['total_tasks'] }}</h3>
                    <small class="text-muted">
                        @if($performance['overdue_pending'] > 0)
                            <span class="text-danger fw-semibold">{{ $performance['overdue_pending'] }} Overdue Pending</span>
                        @else
                            <span class="text-success">No Overdue Pending</span>
                        @endif
                    </small>
                </div>
                <div class="ws-icon-circle bg-info-subtle text-info">
                    <i class="ri-task-line"></i>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- ================= DIGITAL MARKETING TARGET VS ACHIEVEMENT STRIP ================= --}}
@if($category === 'digital_marketing' && $access['clientViewDeliverables'])
<div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0"><i class="ri-bar-chart-2-line text-primary me-1"></i> Overall Target vs Achievement (Digital Marketing)</h6>
            <span class="badge bg-primary-subtle text-primary">Achievement: {{ $performance['dm_stats']['target_achievement_pct'] }}%</span>
        </div>
        <div class="row g-3">
            @php
                $dmCards = [
                    ['label' => 'Videos', 'target' => $performance['dm_stats']['target_videos'], 'achieved' => $performance['dm_stats']['achieved_videos'], 'color' => 'primary', 'icon' => 'ri-video-line'],
                    ['label' => 'Posters', 'target' => $performance['dm_stats']['target_posters'], 'achieved' => $performance['dm_stats']['achieved_posters'], 'color' => 'success', 'icon' => 'ri-image-line'],
                    ['label' => 'Reels', 'target' => $performance['dm_stats']['target_reels'], 'achieved' => $performance['dm_stats']['achieved_reels'], 'color' => 'info', 'icon' => 'ri-movie-2-line'],
                    ['label' => 'Other Creatives', 'target' => $performance['dm_stats']['target_other'], 'achieved' => $performance['dm_stats']['achieved_other'], 'color' => 'secondary', 'icon' => 'ri-file-list-3-line'],
                ];
            @endphp
            @foreach($dmCards as $dc)
                @php $pct = $dc['target'] > 0 ? min(100, round(($dc['achieved'] / $dc['target']) * 100)) : ($dc['achieved'] > 0 ? 100 : 0); @endphp
                <div class="col-md-3">
                    <div class="p-3 bg-light rounded-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold small"><i class="{{ $dc['icon'] }} me-1 text-{{ $dc['color'] }}"></i>{{ $dc['label'] }}</span>
                            <span class="fw-bold small">{{ $dc['achieved'] }} / {{ $dc['target'] }}</span>
                        </div>
                        <div class="progress" style="height: 7px;">
                            <div class="progress-bar bg-{{ $dc['color'] }}" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- ================= DIGITAL MARKETING QUICK ACTIONS & DAILY SMM HUB ================= --}}
@if($category === 'digital_marketing')
<div class="card border-0 shadow-sm mb-4" style="border-radius:14px; background:linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color:white;">
    <div class="card-body p-3 p-md-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge bg-primary px-2.5 py-1 text-uppercase fw-bold" style="letter-spacing:0.5px; font-size:10.5px;">⚡ Quick Actions</span>
                    <span class="text-white-50 small">Digital Marketing Daily Workspace</span>
                </div>
                <h5 class="fw-bold text-white mb-0">Daily SMM &amp; Content Hub</h5>
                <small class="text-white-50">Post banayein, schedule dekhein, aur live hone par daily views/followers update karein.</small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @if($access['canManage'] || $access['isMember'])
                <button class="btn btn-primary btn-sm fw-semibold shadow-sm d-flex align-items-center gap-2 px-3 py-2" data-bs-toggle="modal" data-bs-target="#addDeliverableModal">
                    <i class="ri-add-circle-fill fs-5"></i>
                    <span>+ Naya Post / Creative Add Karein</span>
                </button>
                @endif
                @if($access['canUpload'] && $socialAccounts->count() > 0)
                <button class="btn btn-success btn-sm fw-semibold shadow-sm d-flex align-items-center gap-2 px-3 py-2" data-bs-toggle="modal" data-bs-target="#logSocialPageModal">
                    <i class="ri-line-chart-fill fs-5"></i>
                    <span>📈 Aaj Ke Followers / Reach Log Karein</span>
                </button>
                @endif
                <button class="btn btn-light btn-sm fw-semibold shadow-sm d-flex align-items-center gap-2 px-3 py-2" onclick="document.getElementById('calendar-tab-btn').click();">
                    <i class="ri-calendar-event-fill fs-5 text-primary"></i>
                    <span>📅 Content Calendar</span>
                </button>
            </div>
        </div>
    </div>
</div>
@endif

{{-- ================= WORKSPACE NAVIGATION TABS ================= --}}
<ul class="nav nav-pills ws-nav-pills gap-2 mb-4" id="workspaceTabs" role="tablist">
    @if($category === 'digital_marketing')
        @if($access['clientViewDeliverables'])
        <li class="nav-item">
            <button class="nav-link {{ $activeTab === 'deliverables' ? 'active' : '' }}" id="deliverables-tab-btn" data-bs-toggle="tab" data-bs-target="#tab-deliverables" type="button">
                <i class="ri-artboard-line me-1"></i> 🎬 Posts &amp; Creatives ({{ $deliverables->count() }})
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link {{ $activeTab === 'calendar' ? 'active' : '' }}" id="calendar-tab-btn" data-bs-toggle="tab" data-bs-target="#tab-calendar" type="button">
                <i class="ri-calendar-event-line me-1 text-primary"></i> 📅 Content Calendar ({{ $deliverables->whereNotNull('published_at')->count() }} Live)
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link {{ $activeTab === 'social_analytics' ? 'active' : '' }}" id="social-analytics-tab-btn" data-bs-toggle="tab" data-bs-target="#tab-social-analytics" type="button">
                <i class="ri-line-chart-line me-1 text-primary"></i> 📈 Page Growth &amp; Accounts ({{ $socialAccounts->count() }})
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link {{ $activeTab === 'plans' ? 'active' : '' }}" id="plans-tab-btn" data-bs-toggle="tab" data-bs-target="#tab-plans" type="button">
                <i class="ri-file-list-3-line me-1"></i> 📋 Monthly Blueprint ({{ $dmPlans->count() }})
            </button>
        </li>
        @endif
    @elseif($category === 'development')
        @if($showMobileTab && $access['clientViewModules'])
        <li class="nav-item">
            <button class="nav-link {{ $activeTab === 'mobile_screens' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-mobile-screens" type="button">
                <i class="ri-smartphone-line me-1"></i> Mobile Screens &amp; Required APIs ({{ $mobileScreens->count() }})
            </button>
        </li>
        @endif
        @if($access['clientViewModules'])
        <li class="nav-item">
            <button class="nav-link {{ $activeTab === 'modules' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-modules" type="button">
                <i class="ri-code-box-line me-1"></i> Module-wise Planning ({{ $devModules->count() }})
            </button>
        </li>
        @endif
        @if($access['clientViewTestcases'])
        <li class="nav-item">
            <button class="nav-link {{ $activeTab === 'testcases' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-testcases" type="button">
                <i class="ri-bug-2-line me-1"></i> Module-wise Test Cases ({{ $testCases->count() }})
            </button>
        </li>
        @endif
        @if($access['clientViewGit'])
        <li class="nav-item">
            <button class="nav-link {{ $activeTab === 'git' ? 'active' : '' }}" id="git-tab-btn" data-bs-toggle="tab" data-bs-target="#tab-git" type="button">
                <i class="ri-git-branch-line me-1"></i> Git Repos &amp; Push History ({{ $gitLogs->count() }})
            </button>
        </li>
        @endif
    @else
        @if($access['clientViewDeliverables'])
        <li class="nav-item">
            <button class="nav-link {{ $activeTab === 'deliverables' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-deliverables" type="button">
                <i class="ri-list-check-2 me-1"></i> {{ $category === 'hr' ? 'HR Plans & Deliverables' : 'Project Deliverables & Planning' }} ({{ $deliverables->count() }})
            </button>
        </li>
        @endif
    @endif

    @if($access['clientViewBranding'])
    <li class="nav-item">
        <button class="nav-link {{ $activeTab === 'branding' ? 'active' : '' }}" id="branding-tab-btn" data-bs-toggle="tab" data-bs-target="#tab-branding" type="button">
            <i class="ri-palette-line me-1"></i> Brand Kit &amp; Logo
        </button>
    </li>
    @endif

    @if($access['canViewMeetings'])
    <li class="nav-item">
        <button class="nav-link {{ $activeTab === 'meetings' ? 'active' : '' }}" id="meetings-tab-btn" data-bs-toggle="tab" data-bs-target="#tab-meetings" type="button">
            <i class="ri-calendar-check-line me-1 text-info"></i> Meeting Moments ({{ $projectMeetings->count() }})
        </button>
    </li>
    @endif

    @if($access['canViewCredentials'])
    <li class="nav-item">
        <button class="nav-link {{ $activeTab === 'credentials' ? 'active' : '' }}" id="credentials-tab-btn" data-bs-toggle="tab" data-bs-target="#tab-credentials" type="button">
            <i class="ri-shield-keyhole-line me-1 text-warning"></i> Credentials Vault ({{ $credentials->count() }})
        </button>
    </li>
    @endif

    @if($access['canAccessChat'])
    <li class="nav-item">
        <button class="nav-link {{ $activeTab === 'chat' ? 'active' : '' }}" id="chat-tab-btn" data-bs-toggle="tab" data-bs-target="#tab-chat" type="button" style="position:relative;">
            <i class="ri-whatsapp-line me-1 text-success"></i> Team Chat
            <span class="badge bg-danger ms-1 {{ $unreadChatCount > 0 ? '' : 'd-none' }}" id="waUnreadBadge">{{ $unreadChatCount }}</span>
        </button>
    </li>
    @endif

    @if($access['canAccessClientChat'])
    <li class="nav-item">
        <button class="nav-link {{ $activeTab === 'client_chat' ? 'active' : '' }}" id="client-chat-tab-btn" data-bs-toggle="tab" data-bs-target="#tab-client-chat" type="button" style="position:relative;">
            <i class="ri-customer-service-2-line me-1 text-primary"></i> 🤝 Client Chat
            <span class="badge bg-danger ms-1 {{ $unreadClientChatCount > 0 ? '' : 'd-none' }}" id="waClientUnreadBadge">{{ $unreadClientChatCount }}</span>
        </button>
    </li>
    @endif

    @if($access['clientViewPerformance'])
    <li class="nav-item">
        <button class="nav-link {{ $activeTab === 'team' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-team" type="button">
            <i class="ri-bar-chart-box-line me-1"></i> Team Performance ({{ count($teamPerformance) }})
        </button>
    </li>
    @endif

    @if($access['clientViewTasks'])
    <li class="nav-item">
        <button class="nav-link {{ $activeTab === 'tasks' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-tasks" type="button">
            <i class="ri-task-line me-1"></i> Synced Tasks ({{ $projectTasks->count() }})
        </button>
    </li>
    @endif

    @if($access['canViewHistory'] || $access['canViewCredentialHistory'])
    <li class="nav-item">
        <button class="nav-link {{ $activeTab === 'history' ? 'active' : '' }}" id="history-tab-btn" data-bs-toggle="tab" data-bs-target="#tab-history" type="button">
            <i class="ri-history-line me-1"></i> Project &amp; Password History ({{ ($access['canViewHistory'] ? $memberHistories->count() : 0) + ($access['canViewCredentialHistory'] ? $credentialHistories->count() : 0) }})
        </button>
    </li>
    @endif
</ul>

<div class="tab-content">

    {{-- =====================================================================
         TAB A: DIGITAL MARKETING MONTHLY / WEEKLY PLANS
    ===================================================================== --}}
    @if($category === 'digital_marketing')
    <div class="tab-pane fade {{ $activeTab === 'plans' ? 'show active' : '' }}" id="tab-plans">
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <div>
                    <h5 class="mb-0 fw-bold">Monthly & Weekly Marketing Plans</h5>
                    <small class="text-muted">Define Video, Poster, Reel targets & automatically track achievement from approved deliverables.</small>
                </div>
                @if($access['canManage'])
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addPlanModal">
                    <i class="ri-add-line me-1"></i> Add Monthly / Weekly Plan
                </button>
                @endif
            </div>
            <div class="card-body">
                @forelse($dmPlans as $plan)
                    @php
                        $pDelivs = $plan->deliverables;
                        $aVid = $pDelivs->where('category', 'video')->whereIn('status', ['approved', 'completed'])->count();
                        $aPos = $pDelivs->where('category', 'poster')->whereIn('status', ['approved', 'completed'])->count();
                        $aRee = $pDelivs->where('category', 'reel')->whereIn('status', ['approved', 'completed'])->count();
                        $aOth = $pDelivs->whereNotIn('category', ['video', 'poster', 'reel'])->whereIn('status', ['approved', 'completed'])->count();
                        $tTot = $plan->target_videos + $plan->target_posters + $plan->target_reels + $plan->target_other;
                        $aTot = $aVid + $aPos + $aRee + $aOth;
                        $planPct = $tTot > 0 ? min(100, round(($aTot / $tTot) * 100)) : 0;
                    @endphp
                    <div class="plan-card p-3 mb-3 bg-white">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                            <div>
                                <span class="badge bg-{{ $plan->plan_period_type === 'monthly' ? 'primary' : 'info text-dark' }} me-2 text-uppercase">
                                    {{ $plan->plan_period_type }} Plan
                                </span>
                                <strong class="fs-6">{{ $plan->period_label }}</strong>
                                <div class="text-muted small mt-1">
                                    <i class="ri-calendar-event-line me-1"></i>
                                    {{ \Carbon\Carbon::parse($plan->start_date)->format('d M Y') }} — {{ \Carbon\Carbon::parse($plan->end_date)->format('d M Y') }}
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-success-subtle text-success px-3 py-2">Achieved: {{ $aTot }} / {{ $tTot }} ({{ $planPct }}%)</span>
                                @if($access['canManage'])
                                    <button class="btn btn-sm btn-outline-warning edit-plan-btn"
                                        data-id="{{ $plan->id }}"
                                        data-type="{{ $plan->plan_period_type }}"
                                        data-label="{{ $plan->period_label }}"
                                        data-start="{{ $plan->start_date }}"
                                        data-end="{{ $plan->end_date }}"
                                        data-videos="{{ $plan->target_videos }}"
                                        data-posters="{{ $plan->target_posters }}"
                                        data-reels="{{ $plan->target_reels }}"
                                        data-other="{{ $plan->target_other }}"
                                        data-notes="{{ $plan->notes }}"
                                        data-bs-toggle="modal" data-bs-target="#editPlanModal">
                                        <i class="ri-pencil-line"></i>
                                    </button>
                                    <form action="{{ route('projects.plans.destroy', [$project->id, $plan->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this marketing plan?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="ri-delete-bin-line"></i></button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        <div class="row g-2 text-center">
                            <div class="col-md-3 col-6">
                                <div class="p-2 bg-light rounded">
                                    <div class="small text-muted">Videos</div>
                                    <div class="fw-bold text-primary">{{ $aVid }} / {{ $plan->target_videos }}</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="p-2 bg-light rounded">
                                    <div class="small text-muted">Posters</div>
                                    <div class="fw-bold text-success">{{ $aPos }} / {{ $plan->target_posters }}</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="p-2 bg-light rounded">
                                    <div class="small text-muted">Reels</div>
                                    <div class="fw-bold text-info">{{ $aRee }} / {{ $plan->target_reels }}</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="p-2 bg-light rounded">
                                    <div class="small text-muted">Other</div>
                                    <div class="fw-bold text-secondary">{{ $aOth }} / {{ $plan->target_other }}</div>
                                </div>
                            </div>
                        </div>
                        @if($plan->notes)
                            <div class="mt-2 small text-muted"><i class="ri-sticky-note-line me-1"></i>{{ $plan->notes }}</div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <i class="ri-calendar-todo-line display-5 d-block mb-2"></i>
                        No monthly/weekly plan created yet. Click <strong>"Add Monthly / Weekly Plan"</strong> to set Video & Poster targets!
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    @endif

    {{-- =====================================================================
         TAB B: DELIVERABLES (DIGITAL MARKETING / HR / OTHER)
    ===================================================================== --}}
    @if($category !== 'development')
    <div class="tab-pane fade {{ $activeTab === 'deliverables' ? 'show active' : '' }}" id="tab-deliverables">
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                <div>
                    <h5 class="mb-0 fw-bold">
                        @if($category === 'digital_marketing')
                            🎬 Posts, Reels &amp; Creatives Feed
                        @elseif($category === 'hr')
                            HR Tasks &amp; Deliverables Tracker
                        @else
                            Project Deliverables &amp; Planning Tracker
                        @endif
                    </h5>
                    <small class="text-muted">
                        @if($category === 'digital_marketing')
                            Sabhi posters, reels aur videos ka status, client review aur live post views yahan track karein.
                        @else
                            Assign items to any employee for a specific date (auto-syncs to Tasks), upload creatives, and log client approvals/rejections.
                        @endif
                    </small>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    @if($category === 'digital_marketing')
                    <div class="btn-group btn-group-sm shadow-xs" role="group">
                        <button type="button" class="btn btn-primary active fw-semibold" id="deliverablesViewCardsBtn">
                            <i class="ri-grid-fill me-1"></i> Visual Cards
                        </button>
                        <button type="button" class="btn btn-outline-primary fw-semibold" id="deliverablesViewTableBtn">
                            <i class="ri-table-line me-1"></i> Table View
                        </button>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm fw-semibold shadow-sm" onclick="$('#calendar-tab-btn').tab('show');">
                        <i class="ri-calendar-event-line me-1"></i> 📅 Content Calendar
                    </button>
                    @endif
                    @if($access['canManage'] || $access['isMember'])
                    <button class="btn btn-primary btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#addDeliverableModal">
                        <i class="ri-add-line me-1"></i> Add {{ $category === 'digital_marketing' ? 'Poster / Video / Creative' : ($category === 'hr' ? 'HR Deliverable' : 'Deliverable') }}
                    </button>
                    @endif
                </div>
            </div>
            <div class="card-body">
                @if($category === 'digital_marketing')
                {{-- VISUAL POST CARDS GRID (EASY & INTUITIVE FOR DIGITAL MARKETING) --}}
                <div class="row g-3 mb-3" id="deliverablesCardsView">
                    @forelse($deliverables as $d)
                        @php
                            $isOverdue = !in_array($d->status, ['approved', 'completed']) && $d->deadline && \Carbon\Carbon::parse($d->deadline)->lt(\Carbon\Carbon::today());
                            $catLabel = match($d->category) {
                                'reel'   => ['icon' => 'ri-movie-2-line', 'color' => '#E1306C', 'badge' => 'bg-danger-subtle text-danger', 'name' => 'REEL'],
                                'video'  => ['icon' => 'ri-video-line', 'color' => '#FF0000', 'badge' => 'bg-danger text-white', 'name' => 'VIDEO'],
                                'poster' => ['icon' => 'ri-image-line', 'color' => '#10B981', 'badge' => 'bg-success-subtle text-success', 'name' => 'POSTER'],
                                default  => ['icon' => 'ri-file-list-3-line', 'color' => '#6366F1', 'badge' => 'bg-primary-subtle text-primary', 'name' => strtoupper(str_replace('_', ' ', $d->category))],
                            };
                            $isLive = !empty($d->live_post_url);
                            $hasMetrics = $d->views_count > 0 || $d->likes_count > 0;
                        @endphp
                        <div class="col-xl-4 col-md-6">
                            <div class="card border h-100 shadow-sm" style="border-radius:14px; {{ $d->client_status === 'rejected' ? 'border-left: 4px solid #ef4444 !important;' : ($isLive ? 'border-left: 4px solid #10b981 !important;' : '') }}">
                                <div class="card-body p-3 d-flex flex-column justify-content-between">
                                    <div>
                                        {{-- Top Badge Row --}}
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge {{ $catLabel['badge'] }} px-2 py-1" style="font-size:11px;">
                                                <i class="{{ $catLabel['icon'] }} me-1"></i> {{ $catLabel['name'] }}
                                            </span>

                                            {{-- Status Pill --}}
                                            @if($isLive)
                                                <span class="badge bg-success text-white px-2 py-1" style="font-size:11px;">
                                                    <i class="ri-check-double-line me-1"></i> 🚀 Live Post
                                                </span>
                                            @elseif($d->client_status === 'approved')
                                                <span class="badge bg-info text-white px-2 py-1" style="font-size:11px;">
                                                    <i class="ri-thumb-up-line me-1"></i> Approved
                                                </span>
                                            @elseif($d->client_status === 'rejected')
                                                <span class="badge bg-danger text-white px-2 py-1" style="font-size:11px;">
                                                    <i class="ri-close-circle-line me-1"></i> Rejected
                                                </span>
                                            @elseif($d->status === 'submitted')
                                                <span class="badge bg-warning text-dark px-2 py-1" style="font-size:11px;">
                                                    <i class="ri-time-line me-1"></i> In Review
                                                </span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary px-2 py-1" style="font-size:11px;">
                                                    {{ ucfirst(str_replace('_', ' ', $d->status)) }}
                                                </span>
                                            @endif
                                        </div>

                                        {{-- Creative Title --}}
                                        <h6 class="fw-bold mb-1 text-dark" title="{{ $d->title }}">{{ $d->title }}</h6>
                                        @if($d->description)
                                            <p class="text-muted small mb-2" style="font-size:12px; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">{{ $d->description }}</p>
                                        @endif

                                        {{-- Metadata Strip: Assignee, Schedule Date & Plan --}}
                                        <div class="p-2 bg-light rounded-2 my-2" style="font-size:11.5px;">
                                            <div class="d-flex justify-content-between text-muted mb-1">
                                                <span><i class="ri-user-line me-1"></i> <strong>{{ $d->assignee ? explode(' ', $d->assignee->name)[0] : 'Unassigned' }}</strong></span>
                                                <span>
                                                    <i class="ri-calendar-line me-1"></i>
                                                    {{ $d->published_at ? $d->published_at->format('d M Y') : ($d->deadline ? \Carbon\Carbon::parse($d->deadline)->format('d M Y') : 'No Date') }}
                                                </span>
                                            </div>
                                            @if($d->plan)
                                                <div class="text-truncate text-secondary">
                                                    <i class="ri-bookmark-line me-1 text-primary"></i> {{ $d->plan->period_label }}
                                                </div>
                                            @endif
                                        </div>

                                        {{-- Rejection Box (if rejected) --}}
                                        @if($d->client_status === 'rejected' && $d->rejection_reason)
                                            <div class="p-2 rounded bg-danger-subtle border border-danger-subtle text-danger small mb-2" style="font-size:11.5px;">
                                                <strong><i class="ri-error-warning-line me-1"></i> Client Reason:</strong> {{ $d->rejection_reason }}
                                            </div>
                                        @endif

                                        {{-- Live Post Performance Metrics Box --}}
                                        @if($hasMetrics || $isLive)
                                            <div class="p-2 rounded bg-primary-subtle border border-primary-subtle my-2">
                                                <div class="row g-1 text-center">
                                                    <div class="col-4">
                                                        <div class="text-muted" style="font-size:10px;">Views</div>
                                                        <div class="fw-bold text-primary fs-6">{{ number_format($d->views_count) }}</div>
                                                    </div>
                                                    <div class="col-4 border-start border-primary-subtle">
                                                        <div class="text-muted" style="font-size:10px;">Likes</div>
                                                        <div class="fw-bold text-danger fs-6">{{ number_format($d->likes_count) }}</div>
                                                    </div>
                                                    <div class="col-4 border-start border-primary-subtle">
                                                        <div class="text-muted" style="font-size:10px;">ER Rate</div>
                                                        <div class="fw-bold text-success fs-6">{{ $d->engagement_rate > 0 ? $d->engagement_rate . '%' : '—' }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Actions Row --}}
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-1 pt-2 border-top mt-2">
                                        <div class="d-flex gap-1 flex-wrap">
                                            {{-- 1. If Live: Update Views Button --}}
                                            @if($category === 'digital_marketing' && ($access['canUpload'] || $access['canManage']))
                                            <button class="btn btn-sm btn-info text-white fw-semibold log-insights-btn"
                                                data-id="{{ $d->id }}"
                                                data-title="{{ $d->title }}"
                                                data-url="{{ $d->live_post_url }}"
                                                data-published="{{ $d->published_at ? $d->published_at->format('Y-m-d') : date('Y-m-d') }}"
                                                data-views="{{ $d->views_count }}"
                                                data-likes="{{ $d->likes_count }}"
                                                data-comments="{{ $d->comments_count }}"
                                                data-shares="{{ $d->shares_count }}"
                                                data-reach="{{ $d->reach_count }}"
                                                data-rate="{{ $d->engagement_rate }}"
                                                data-bs-toggle="modal" data-bs-target="#logPostInsightsModal"
                                                style="font-size:11.5px;">
                                                <i class="ri-edit-line me-1"></i> Update Views/Likes
                                            </button>
                                            @endif

                                            {{-- 2. Upload file button if needed --}}
                                            @if($access['canUpload'] && !$isLive)
                                            <button class="btn btn-sm btn-primary upload-deliverable-btn"
                                                data-id="{{ $d->id }}"
                                                data-title="{{ $d->title }}"
                                                data-link="{{ $d->uploaded_link }}"
                                                data-bs-toggle="modal" data-bs-target="#uploadDeliverableModal"
                                                style="font-size:11.5px;">
                                                <i class="ri-upload-2-line me-1"></i> Upload
                                            </button>
                                            @endif

                                            {{-- 3. Live Post link if present --}}
                                            @if($d->live_post_url)
                                                <a href="{{ $d->live_post_url }}" target="_blank" class="btn btn-sm btn-outline-danger" style="font-size:11.5px;" title="Open Published Post">
                                                    <i class="ri-external-link-line me-1"></i> Post ↗
                                                </a>
                                            @elseif($d->uploaded_file)
                                                <a href="{{ asset($d->uploaded_file) }}" target="_blank" class="btn btn-sm btn-outline-primary" style="font-size:11.5px;">
                                                    <i class="ri-eye-line me-1"></i> Preview
                                                </a>
                                            @endif
                                        </div>

                                        {{-- Dropdown for more options (Edit, Delete, Assign, Review) --}}
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light border p-1 px-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="More Options">
                                                <i class="ri-more-2-fill"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="font-size:12px;">
                                                @if($access['canManage'] || $access['isClient'])
                                                <li>
                                                    <a class="dropdown-item text-success review-deliverable-btn" href="javascript:void(0);"
                                                        data-id="{{ $d->id }}" data-title="{{ $d->title }}" data-action="approve" data-bs-toggle="modal" data-bs-target="#reviewDeliverableModal">
                                                        <i class="ri-check-line me-1 text-success"></i> Approve Post
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item text-danger review-deliverable-btn" href="javascript:void(0);"
                                                        data-id="{{ $d->id }}" data-title="{{ $d->title }}" data-action="reject" data-bs-toggle="modal" data-bs-target="#reviewDeliverableModal">
                                                        <i class="ri-close-line me-1 text-danger"></i> Reject with Reason
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider my-1"></li>
                                                @endif
                                                @if($access['canManage'])
                                                <li>
                                                    <a class="dropdown-item assign-deliverable-btn" href="javascript:void(0);"
                                                        data-id="{{ $d->id }}" data-title="{{ $d->title }}" data-assigned="{{ $d->assigned_to }}"
                                                        data-date="{{ $d->assigned_date ?? date('Y-m-d') }}" data-deadline="{{ $d->deadline ?? date('Y-m-d') }}"
                                                        data-bs-toggle="modal" data-bs-target="#assignDeliverableModal">
                                                        <i class="ri-user-add-line me-1"></i> Reassign Member &amp; Date
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item edit-deliverable-btn" href="javascript:void(0);"
                                                        data-id="{{ $d->id }}" data-plan="{{ $d->plan_id }}" data-category="{{ $d->category }}"
                                                        data-title="{{ $d->title }}" data-description="{{ $d->description }}" data-assigned="{{ $d->assigned_to }}"
                                                        data-date="{{ $d->assigned_date }}" data-deadline="{{ $d->deadline }}" data-status="{{ $d->status }}"
                                                        data-bs-toggle="modal" data-bs-target="#editDeliverableModal">
                                                        <i class="ri-pencil-line me-1"></i> Edit Details
                                                    </a>
                                                </li>
                                                <li>
                                                    <form action="{{ route('projects.deliverables.destroy', [$project->id, $d->id]) }}" method="POST" onsubmit="return confirm('Delete this deliverable?');">
                                                        @csrf @method('DELETE')
                                                        <button class="dropdown-item text-danger" type="submit">
                                                            <i class="ri-delete-bin-line me-1"></i> Delete
                                                        </button>
                                                    </form>
                                                </li>
                                                @endif
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5 text-muted">
                            <i class="ri-artboard-line display-5 d-block mb-2 text-primary opacity-50"></i>
                            <h6>No Posts / Creatives Added Yet</h6>
                            <p class="small mb-3">Click "+ Add Poster / Video / Creative" to schedule your first post.</p>
                        </div>
                    @endforelse
                </div>
                @endif

                {{-- SPREADSHEET TABLE VIEW (TOGGLABLE) --}}
                <div class="table-responsive" id="deliverablesTableView" style="{{ $category === 'digital_marketing' ? 'display:none;' : '' }}">
                    <table class="table table-bordered table-hover align-middle" id="deliverablesTable">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Type</th>
                                <th>Title & Plan</th>
                                <th>Assigned Employee & Date</th>
                                <th>Upload / Creative</th>
                                <th>Status & Client Review</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($deliverables as $idx => $d)
                                @php
                                    $isOverdue = !in_array($d->status, ['approved', 'completed']) && $d->deadline && \Carbon\Carbon::parse($d->deadline)->lt(\Carbon\Carbon::today());
                                @endphp
                                <tr class="{{ $d->client_status === 'rejected' ? 'table-danger' : ($isOverdue ? 'table-warning' : '') }}">
                                    <td>{{ $idx + 1 }}</td>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary text-uppercase">{{ str_replace('_', ' ', $d->category) }}</span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $d->title }}</div>
                                        @if($d->plan)
                                            <small class="text-muted"><i class="ri-calendar-line"></i> {{ $planLabel = $d->plan->period_label }}</small>
                                        @endif
                                        @if($d->description)
                                            <div class="small text-muted">{{ \Illuminate\Support\Str::limit($d->description, 70) }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($d->assignee)
                                            <div class="fw-semibold">{{ $d->assignee->name }}</div>
                                            <small class="text-muted">
                                                Date: {{ $d->assigned_date ? \Carbon\Carbon::parse($d->assigned_date)->format('d M Y') : '-' }} |
                                                Due: <strong class="{{ $isOverdue ? 'text-danger' : '' }}">{{ $d->deadline ? \Carbon\Carbon::parse($d->deadline)->format('d M Y') : '-' }}</strong>
                                            </small>
                                            @if($d->task_id)
                                                <div><a href="{{ route('tasks.show', $d->task_id) }}" class="badge bg-info-subtle text-info text-decoration-none mt-1"><i class="ri-link"></i> Task #{{ $d->task_id }} ({{ $d->task->status ?? 'Synced' }})</a></div>
                                            @endif
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary">Unassigned</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($d->uploaded_file)
                                            <a href="{{ asset($d->uploaded_file) }}" target="_blank" class="btn btn-xs btn-outline-primary btn-sm mb-1">
                                                <i class="ri-download-2-line me-1"></i> View Creative
                                            </a>
                                        @endif
                                        @if($d->uploaded_link)
                                            <a href="{{ $d->uploaded_link }}" target="_blank" class="btn btn-xs btn-outline-info btn-sm mb-1">
                                                <i class="ri-external-link-line me-1"></i> Draft Link
                                            </a>
                                        @endif
                                        @if($d->live_post_url)
                                            <a href="{{ $d->live_post_url }}" target="_blank" class="btn btn-xs btn-danger btn-sm mb-1" style="font-size:11px;" title="Open Published Live Post">
                                                <i class="ri-instagram-line me-1"></i> Live Post ↗
                                            </a>
                                        @endif
                                        @if($d->views_count > 0 || $d->likes_count > 0)
                                            <div class="p-1 px-2 rounded bg-light border mt-1" style="font-size:11px;">
                                                <span class="text-dark fw-bold" title="Views / Plays"><i class="ri-eye-line text-primary"></i> {{ number_format($d->views_count) }}</span>
                                                <span class="text-danger ms-1 fw-bold" title="Likes"><i class="ri-heart-line"></i> {{ number_format($d->likes_count) }}</span>
                                                <span class="text-secondary ms-1" title="Comments"><i class="ri-chat-3-line"></i> {{ $d->comments_count }}</span>
                                                @if($d->engagement_rate > 0)
                                                    <span class="badge bg-success-subtle text-success ms-1">{{ $d->engagement_rate }}% ER</span>
                                                @endif
                                            </div>
                                        @endif
                                        @if(!$d->uploaded_file && !$d->uploaded_link && !$d->live_post_url)
                                            <span class="text-muted small">Not uploaded yet</span>
                                        @elseif($d->uploaded_at)
                                            <div class="text-muted" style="font-size:10.5px;">By {{ $d->uploader->name ?? 'Staff' }} • {{ $d->uploaded_at->format('d M, h:i A') }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $stBadge = match($d->status) {
                                                'approved', 'completed' => 'success',
                                                'submitted'             => 'info',
                                                'in_progress'           => 'primary',
                                                'rejected'              => 'danger',
                                                default                 => 'secondary',
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $stBadge }} text-uppercase">{{ str_replace('_', ' ', $d->status) }}</span>
                                        @if($isOverdue)
                                            <span class="badge bg-danger ms-1">Overdue</span>
                                        @endif
                                        @if($d->rejection_count > 0)
                                            <div class="mt-1">
                                                <span class="badge bg-danger-subtle text-danger">
                                                    <i class="ri-close-circle-line"></i> Client Rejected {{ $d->rejection_count }}x
                                                </span>
                                                @if($d->rejection_reason)
                                                    <div class="small text-danger mt-1"><strong>Reason:</strong> {{ $d->rejection_reason }}</div>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            {{-- Graphic Team / Employee Upload Button --}}
                                            @if($access['canUpload'])
                                            <button class="btn btn-sm btn-primary upload-deliverable-btn"
                                                data-id="{{ $d->id }}"
                                                data-title="{{ $d->title }}"
                                                data-link="{{ $d->uploaded_link }}"
                                                data-bs-toggle="modal" data-bs-target="#uploadDeliverableModal"
                                                title="Upload Poster / Video / Creative">
                                                <i class="ri-upload-cloud-2-line"></i> Upload
                                            </button>
                                            @endif

                                            {{-- Daily Post Performance Insights (Views, Likes, Comments, ER) --}}
                                            @if($category === 'digital_marketing' && ($access['canUpload'] || $access['canManage']))
                                            <button class="btn btn-sm btn-info text-white log-insights-btn"
                                                data-id="{{ $d->id }}"
                                                data-title="{{ $d->title }}"
                                                data-url="{{ $d->live_post_url }}"
                                                data-published="{{ $d->published_at ? $d->published_at->format('Y-m-d') : date('Y-m-d') }}"
                                                data-views="{{ $d->views_count }}"
                                                data-likes="{{ $d->likes_count }}"
                                                data-comments="{{ $d->comments_count }}"
                                                data-shares="{{ $d->shares_count }}"
                                                data-reach="{{ $d->reach_count }}"
                                                data-rate="{{ $d->engagement_rate }}"
                                                data-bs-toggle="modal" data-bs-target="#logPostInsightsModal"
                                                title="Daily Views, Likes, Comments, Reach & Engagement Tracking">
                                                <i class="ri-line-chart-line"></i> Metrics
                                            </button>
                                            @endif

                                            {{-- 1-Click Assign Task to Employee for Particular Date --}}
                                            @if($access['canManage'])
                                            <button class="btn btn-sm btn-outline-dark assign-deliverable-btn"
                                                data-id="{{ $d->id }}"
                                                data-title="{{ $d->title }}"
                                                data-assigned="{{ $d->assigned_to }}"
                                                data-date="{{ $d->assigned_date ?? date('Y-m-d') }}"
                                                data-deadline="{{ $d->deadline ?? date('Y-m-d') }}"
                                                data-bs-toggle="modal" data-bs-target="#assignDeliverableModal"
                                                title="Assign / Reassign Task for Specific Date">
                                                <i class="ri-user-add-line"></i> Assign
                                            </button>
                                            @endif

                                            {{-- Client / Manager Approve or Reject --}}
                                            @if($access['canManage'] || $access['isClient'])
                                            <button class="btn btn-sm btn-success review-deliverable-btn"
                                                data-id="{{ $d->id }}"
                                                data-title="{{ $d->title }}"
                                                data-action="approve"
                                                data-bs-toggle="modal" data-bs-target="#reviewDeliverableModal"
                                                title="Approve Deliverable">
                                                <i class="ri-check-line"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger review-deliverable-btn"
                                                data-id="{{ $d->id }}"
                                                data-title="{{ $d->title }}"
                                                data-action="reject"
                                                data-bs-toggle="modal" data-bs-target="#reviewDeliverableModal"
                                                title="Log Client Rejection">
                                                <i class="ri-close-line"></i>
                                            </button>
                                            @endif

                                            {{-- Revision History --}}
                                            @if($d->revisions->count() > 0)
                                            @php
                                                $historyItems = $d->revisions->map(function($r) {
                                                    return [
                                                        'action'  => ucfirst($r->action_type),
                                                        'actor'   => $r->actor->name ?? 'System',
                                                        'remarks' => $r->remarks,
                                                        'file'    => $r->file_path ? asset($r->file_path) : null,
                                                        'link'    => $r->link_url,
                                                        'time'    => $r->created_at ? $r->created_at->format('d M Y, h:i A') : '',
                                                    ];
                                                })->values();
                                            @endphp
                                            <button class="btn btn-sm btn-outline-info history-btn"
                                                data-title="{{ $d->title }}"
                                                data-history='@json($historyItems)'
                                                data-bs-toggle="modal" data-bs-target="#historyModal"
                                                title="View Upload & Rejection History">
                                                <i class="ri-history-line"></i>
                                            </button>
                                            @endif

                                            {{-- Edit & Delete --}}
                                            @if($access['canManage'])
                                            <button class="btn btn-sm btn-warning edit-deliverable-btn"
                                                data-id="{{ $d->id }}"
                                                data-plan="{{ $d->plan_id }}"
                                                data-category="{{ $d->category }}"
                                                data-title="{{ $d->title }}"
                                                data-description="{{ $d->description }}"
                                                data-assigned="{{ $d->assigned_to }}"
                                                data-date="{{ $d->assigned_date }}"
                                                data-deadline="{{ $d->deadline }}"
                                                data-status="{{ $d->status }}"
                                                data-bs-toggle="modal" data-bs-target="#editDeliverableModal"
                                                title="Edit">
                                                <i class="ri-pencil-line"></i>
                                            </button>
                                            <form action="{{ route('projects.deliverables.destroy', [$project->id, $d->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this deliverable?');">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="ri-delete-bin-line"></i></button>
                                            </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        No deliverables added yet. Click <strong>"Add"</strong> above to create Posters, Videos, or Tasks!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- =====================================================================
         TAB B2: DIGITAL MARKETING SOCIAL ACCOUNTS, DAILY PAGE GROWTH & INSIGHTS
    ===================================================================== --}}
    @if($category === 'digital_marketing')
    <div class="tab-pane fade {{ $activeTab === 'social_analytics' ? 'show active' : '' }}" id="tab-social-analytics">
        
        {{-- TOP STATS BANNER --}}
        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius:14px; background:linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border-left:4px solid #2563eb !important;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-muted small fw-semibold text-uppercase">Total Followers</div>
                                <h3 class="fw-bold mb-0 text-primary mt-1">{{ number_format($totalFollowers) }}</h3>
                                <small class="text-success fw-bold">
                                    <i class="ri-arrow-up-circle-fill me-1"></i>{{ $netFollowerGrowth >= 0 ? '+' . number_format($netFollowerGrowth) : number_format($netFollowerGrowth) }} Net Growth
                                </small>
                            </div>
                            <div class="rounded-circle bg-white shadow-sm d-flex align-items-center justify-content-center" style="width:48px; height:48px;">
                                <i class="ri-user-star-line text-primary fs-3"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius:14px; background:linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-left:4px solid #16a34a !important;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-muted small fw-semibold text-uppercase">Total Video / Post Views</div>
                                <h3 class="fw-bold mb-0 text-success mt-1">{{ number_format($totalPostViews) }}</h3>
                                <small class="text-muted">{{ number_format($totalPostReach) }} Total Reach</small>
                            </div>
                            <div class="rounded-circle bg-white shadow-sm d-flex align-items-center justify-content-center" style="width:48px; height:48px;">
                                <i class="ri-eye-line text-success fs-3"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius:14px; background:linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%); border-left:4px solid #e11d48 !important;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-muted small fw-semibold text-uppercase">Total Engagements</div>
                                <h3 class="fw-bold mb-0 text-danger mt-1">{{ number_format($totalPostLikes + $totalPostComments + $totalPostShares) }}</h3>
                                <small class="text-muted">{{ number_format($totalPostLikes) }} likes • {{ number_format($totalPostComments) }} comments</small>
                            </div>
                            <div class="rounded-circle bg-white shadow-sm d-flex align-items-center justify-content-center" style="width:48px; height:48px;">
                                <i class="ri-heart-pulse-line text-danger fs-3"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius:14px; background:linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%); border-left:4px solid #7c3aed !important;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-muted small fw-semibold text-uppercase">Avg Engagement Rate</div>
                                <h3 class="fw-bold mb-0 text-purple mt-1">{{ $avgEngagementRate }}%</h3>
                                <small class="text-muted">{{ $socialAccounts->count() }} Managed Social Accounts</small>
                            </div>
                            <div class="rounded-circle bg-white shadow-sm d-flex align-items-center justify-content-center" style="width:48px; height:48px;">
                                <i class="ri-line-chart-fill text-purple fs-3"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION: VISUAL AUDIENCE GROWTH & REACH TRAJECTORY CHART --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius:14px; overflow:hidden;">
            <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="mb-0 fw-bold d-flex align-items-center">
                        <i class="ri-line-chart-line text-primary me-2 fs-5"></i> Audience Growth &amp; Views Trend
                    </h5>
                    <small class="text-muted">Interactive visual analysis of cumulative audience curve, daily net gains, reach and profile visits.</small>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    {{-- Metric Toggle Buttons --}}
                    <div class="btn-group btn-group-sm shadow-xs" role="group" id="growthMetricToggleGroup">
                        <button type="button" class="btn btn-primary active fw-semibold" id="growthMetricFollowersBtn">
                            <i class="ri-user-follow-line me-1"></i> Followers Curve
                        </button>
                        <button type="button" class="btn btn-outline-primary fw-semibold" id="growthMetricReachBtn">
                            <i class="ri-eye-line me-1"></i> Reach &amp; Profile Visits
                        </button>
                    </div>

                    {{-- Channel Filter Dropdown --}}
                    <div class="d-flex align-items-center">
                        <select class="form-select form-select-sm fw-semibold shadow-xs" id="growthChartChannelFilter" style="min-width:220px; font-size:12px; border-radius:8px;">
                            <option value="all">All Channels Aggregated ({{ number_format($totalFollowers) }})</option>
                            @foreach($socialAccounts as $acc)
                                @php $info = $acc->platform_info; @endphp
                                <option value="{{ $acc->id }}">
                                    {{ $info['label'] }}: {{ $acc->page_name }} ({{ number_format($acc->current_followers) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="card-body p-3 p-md-4">
                @if(!empty($growthChartData['has_data']))
                    {{-- ApexChart Target Container --}}
                    <div id="socialGrowthApexChart" style="min-height: 350px;"></div>

                    {{-- Dynamic Insight Badges Strip --}}
                    <div class="row g-2 mt-3 pt-3 border-top">
                        <div class="col-6 col-md-3">
                            <div class="p-2 px-3 rounded-3 bg-light text-center border">
                                <span class="text-muted text-uppercase d-block" style="font-size:10.5px; letter-spacing:0.5px;">Peak Growth Day</span>
                                <strong class="text-success fs-6" id="growthInsightBestDay">{{ $growthChartData['all']['insights']['best_growth_day'] ?? '—' }}</strong>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-2 px-3 rounded-3 bg-light text-center border">
                                <span class="text-muted text-uppercase d-block" style="font-size:10.5px; letter-spacing:0.5px;">Avg Daily Net Gain</span>
                                <strong class="text-primary fs-6" id="growthInsightAvgGain">{{ $growthChartData['all']['insights']['avg_daily_gain'] ?? '—' }}</strong>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-2 px-3 rounded-3 bg-light text-center border">
                                <span class="text-muted text-uppercase d-block" style="font-size:10.5px; letter-spacing:0.5px;">Peak Reach Spike</span>
                                <strong class="text-warning-emphasis fs-6" id="growthInsightPeakReach">{{ $growthChartData['all']['insights']['peak_reach'] ?? '—' }}</strong>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-2 px-3 rounded-3 bg-light text-center border">
                                <span class="text-muted text-uppercase d-block" style="font-size:10.5px; letter-spacing:0.5px;">Total Net Added ({{ $growthChartData['all']['insights']['days_count'] ?? 0 }} Days)</span>
                                <strong class="text-purple fs-6" id="growthInsightTotalGain">{{ $growthChartData['all']['insights']['total_gain'] ?? '—' }}</strong>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <div class="rounded-circle bg-light d-inline-flex p-3 mb-3">
                            <i class="ri-line-chart-line display-6 text-muted"></i>
                        </div>
                        <h6 class="fw-bold">No Daily Performance Data Available Yet</h6>
                        <p class="text-muted small mb-3">Log daily follower counts and reach using the "+ Log Daily Performance" button to visualize your growth curves here.</p>
                        @if($access['canUpload'] && $socialAccounts->count() > 0)
                        <button class="btn btn-primary btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#logSocialPageModal">
                            <i class="ri-add-line me-1"></i> Log First Day Performance
                        </button>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        {{-- SECTION 1: CONNECTED SOCIAL ACCOUNTS DIRECTORY --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                <div>
                    <h5 class="mb-0 fw-bold"><i class="ri-share-forward-box-line text-primary me-1"></i> Connected Social Media Handles &amp; Pages</h5>
                    <small class="text-muted">Manage all client channels (Instagram, Facebook, YouTube, LinkedIn, X, GMB) with live follower baseline.</small>
                </div>
                <div class="d-flex gap-2">
                    @if($access['canUpload'] && $socialAccounts->count() > 0)
                    <button class="btn btn-outline-success btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#logSocialPageModal">
                        <i class="ri-add-circle-line me-1"></i> Log Daily Page Performance
                    </button>
                    @endif
                    @if($access['canManage'])
                    <button class="btn btn-primary btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#addSocialAccountModal">
                        <i class="ri-add-line me-1"></i> Add Social Page / Handle
                    </button>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @forelse($socialAccounts as $acc)
                        @php
                            $info = $acc->platform_info;
                            $growth = $acc->growth_total;
                        @endphp
                        <div class="col-lg-4 col-md-6">
                            <div class="card border h-100 shadow-sm" style="border-radius:12px; border-top: 4px solid {{ $info['color'] }} !important;">
                                <div class="card-body p-3 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <span class="badge {{ $info['badge'] }} px-2 py-1" style="font-size:11px;">
                                                <i class="{{ $info['icon'] }} me-1"></i> {{ $info['label'] }}
                                            </span>
                                            <div class="d-flex gap-1">
                                                @if($access['canManage'])
                                                <button class="btn btn-sm btn-link text-secondary p-0 edit-social-btn"
                                                    data-id="{{ $acc->id }}"
                                                    data-platform="{{ $acc->platform }}"
                                                    data-name="{{ $acc->page_name }}"
                                                    data-handle="{{ $acc->handle }}"
                                                    data-url="{{ $acc->page_url }}"
                                                    data-assigned="{{ $acc->assigned_to }}"
                                                    data-starting="{{ $acc->starting_followers }}"
                                                    data-current="{{ $acc->current_followers }}"
                                                    data-notes="{{ $acc->notes }}"
                                                    data-bs-toggle="modal" data-bs-target="#editSocialAccountModal"
                                                    title="Edit Account">
                                                    <i class="ri-pencil-line"></i>
                                                </button>
                                                <form action="{{ route('projects.social-accounts.destroy', [$project->id, $acc->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this social account?');">
                                                    @csrf @method('DELETE')
                                                    <input type="hidden" name="active_tab" value="social_analytics">
                                                    <button class="btn btn-sm btn-link text-danger p-0" title="Delete"><i class="ri-delete-bin-line"></i></button>
                                                </form>
                                                @endif
                                            </div>
                                        </div>

                                        <h6 class="fw-bold mb-1 text-truncate" title="{{ $acc->page_name }}">{{ $acc->page_name }}</h6>
                                        @if($acc->handle)
                                            <div class="small text-muted mb-2"><code>{{ $acc->handle }}</code></div>
                                        @endif

                                        <div class="row g-2 text-center my-2 p-2 bg-light rounded">
                                            <div class="col-6">
                                                <div class="text-muted" style="font-size:10.5px;">Starting Base</div>
                                                <div class="fw-semibold text-secondary">{{ number_format($acc->starting_followers) }}</div>
                                            </div>
                                            <div class="col-6 border-start">
                                                <div class="text-muted" style="font-size:10.5px;">Current Followers</div>
                                                <div class="fw-bold text-dark">{{ number_format($acc->current_followers) }}</div>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center small text-muted mt-2">
                                            <span>
                                                <i class="ri-user-follow-line text-success me-1"></i> Net Growth:
                                                <strong class="{{ $growth >= 0 ? 'text-success' : 'text-danger' }}">
                                                    {{ $growth >= 0 ? '+' . number_format($growth) : number_format($growth) }}
                                                </strong>
                                            </span>
                                            @if($acc->manager)
                                                <span title="Assigned SMM"><i class="ri-user-line"></i> {{ explode(' ', $acc->manager->name)[0] }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                                        @if($acc->page_url)
                                            <a href="{{ $acc->page_url }}" target="_blank" class="btn btn-sm btn-outline-dark py-1 px-2" style="font-size:11.5px;">
                                                <i class="ri-external-link-line me-1"></i> Visit Page
                                            </a>
                                        @else
                                            <span class="text-muted small">No URL</span>
                                        @endif
                                        @if($access['canUpload'])
                                        <button class="btn btn-sm btn-success py-1 px-2 quick-log-page-btn"
                                            data-account-id="{{ $acc->id }}"
                                            data-account-name="{{ $acc->page_name }} ({{ $info['label'] }})"
                                            data-current="{{ $acc->current_followers }}"
                                            data-bs-toggle="modal" data-bs-target="#logSocialPageModal"
                                            style="font-size:11.5px;">
                                            <i class="ri-check-line me-1"></i> Log Today
                                        </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5 text-muted">
                            <i class="ri-share-forward-line display-5 d-block mb-2 text-primary opacity-50"></i>
                            <h6>No Social Media Pages Linked Yet</h6>
                            <p class="small mb-3">Add Instagram, Facebook, YouTube or LinkedIn handles for this client to start tracking daily followers & reach.</p>
                            @if($access['canManage'])
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addSocialAccountModal">
                                <i class="ri-add-line me-1"></i> Add First Social Account
                            </button>
                            @endif
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- SECTION 2: TOP-PERFORMING CONTENT LEADERBOARD --}}
        @if($topPerformingPosts->count() > 0)
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0 fw-bold"><i class="ri-fire-fill text-danger me-1"></i> Top-Performing Content Leaderboard</h5>
                    <small class="text-muted">Posters, Reels &amp; Videos with the highest reach, video views and engagement rates.</small>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach($topPerformingPosts as $rank => $pPost)
                    <div class="col-lg-4 col-md-6">
                        <div class="p-3 border rounded-3 h-100 bg-light-subtle d-flex flex-column justify-content-between shadow-xs">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge {{ $rank === 0 ? 'bg-warning text-dark' : 'bg-secondary' }} px-2 py-1">
                                        #{{ $rank + 1 }} {{ $rank === 0 ? 'Top Creative' : 'Leader' }}
                                    </span>
                                    <span class="badge bg-primary-subtle text-primary text-uppercase">{{ str_replace('_', ' ', $pPost->category) }}</span>
                                </div>
                                <h6 class="fw-bold mb-1 text-truncate" title="{{ $pPost->title }}">{{ $pPost->title }}</h6>
                                @if($pPost->assignee)
                                    <small class="text-muted d-block mb-2">Creator: <strong>{{ $pPost->assignee->name }}</strong></small>
                                @endif
                                <div class="row g-1 text-center my-2 p-2 bg-white rounded border">
                                    <div class="col-3">
                                        <div class="text-muted" style="font-size:10px;">Views</div>
                                        <div class="fw-bold text-primary small">{{ number_format($pPost->views_count) }}</div>
                                    </div>
                                    <div class="col-3 border-start">
                                        <div class="text-muted" style="font-size:10px;">Likes</div>
                                        <div class="fw-bold text-danger small">{{ number_format($pPost->likes_count) }}</div>
                                    </div>
                                    <div class="col-3 border-start">
                                        <div class="text-muted" style="font-size:10px;">Comments</div>
                                        <div class="fw-bold text-secondary small">{{ number_format($pPost->comments_count) }}</div>
                                    </div>
                                    <div class="col-3 border-start">
                                        <div class="text-muted" style="font-size:10px;">Rate</div>
                                        <div class="fw-bold text-success small">{{ $pPost->engagement_rate }}%</div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                                @if($pPost->live_post_url)
                                    <a href="{{ $pPost->live_post_url }}" target="_blank" class="small text-danger fw-semibold text-decoration-none">
                                        <i class="ri-instagram-line"></i> View Live Post ↗
                                    </a>
                                @elseif($pPost->uploaded_file)
                                    <a href="{{ asset($pPost->uploaded_file) }}" target="_blank" class="small text-primary fw-semibold text-decoration-none">
                                        <i class="ri-eye-line"></i> View Creative ↗
                                    </a>
                                @else
                                    <span class="text-muted small">Approved</span>
                                @endif
                                @if($access['canUpload'])
                                <button class="btn btn-sm btn-link text-info p-0 log-insights-btn"
                                    data-id="{{ $pPost->id }}"
                                    data-title="{{ $pPost->title }}"
                                    data-url="{{ $pPost->live_post_url }}"
                                    data-published="{{ $pPost->published_at ? $pPost->published_at->format('Y-m-d') : date('Y-m-d') }}"
                                    data-views="{{ $pPost->views_count }}"
                                    data-likes="{{ $pPost->likes_count }}"
                                    data-comments="{{ $pPost->comments_count }}"
                                    data-shares="{{ $pPost->shares_count }}"
                                    data-reach="{{ $pPost->reach_count }}"
                                    data-rate="{{ $pPost->engagement_rate }}"
                                    data-bs-toggle="modal" data-bs-target="#logPostInsightsModal">
                                    <i class="ri-edit-line me-1"></i> Update Metrics
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        {{-- SECTION 3: DAILY SOCIAL PAGE GROWTH & PERFORMANCE LOG TABLE (COLLAPSIBLE FOR CLEAN VIEW) --}}
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3" style="cursor:pointer;" data-bs-toggle="collapse" data-bs-target="#collapseDailyLogsTable" aria-expanded="false" aria-controls="collapseDailyLogsTable">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width:36px; height:36px;">
                        <i class="ri-history-line fs-5"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">Daily Growth &amp; Reach History Log <span class="badge bg-secondary-subtle text-secondary ms-1 fw-normal" style="font-size:11px;">{{ $socialPageLogs->count() }} Entries</span></h6>
                        <small class="text-muted">Click to view or hide full historical spreadsheet of daily follower records.</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    @if($access['canUpload'] && $socialAccounts->count() > 0)
                    <button class="btn btn-success btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#logSocialPageModal" onclick="event.stopPropagation();">
                        <i class="ri-add-line me-1"></i> + Log Today
                    </button>
                    @endif
                    <button class="btn btn-sm btn-outline-secondary fw-semibold" type="button">
                        <i class="ri-arrow-down-s-line me-1"></i> View History Archive
                    </button>
                </div>
            </div>
            <div class="collapse" id="collapseDailyLogsTable">
                <div class="card-body p-0 border-top">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0" id="socialLogsTable">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Social Channel</th>
                                <th>Followers Count</th>
                                <th>Net Change (+/-)</th>
                                <th>Profile Visits</th>
                                <th>Impressions / Reach</th>
                                <th>Posts Published</th>
                                <th>Health Status</th>
                                <th>Logged By</th>
                                @if($access['canManage'])
                                <th>Actions</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($socialPageLogs as $sidx => $log)
                                @php
                                    $pInfo = $log->account ? $log->account->platform_info : ['label' => 'Account', 'badge' => 'bg-secondary', 'icon' => 'ri-global-line'];
                                    $statusBadge = match($log->performance_status) {
                                        'good'        => 'bg-success text-white',
                                        'steady'      => 'bg-primary text-white',
                                        'needs_boost' => 'bg-danger text-white',
                                        default       => 'bg-secondary text-white',
                                    };
                                    $statusLabel = match($log->performance_status) {
                                        'good'        => '🔥 Good Growth',
                                        'steady'      => '⚡ Steady',
                                        'needs_boost' => '⚠️ Needs Boost',
                                        default       => ucfirst($log->performance_status),
                                    };
                                @endphp
                                <tr>
                                    <td>{{ $sidx + 1 }}</td>
                                    <td>
                                        <strong class="text-dark">{{ $log->log_date ? $log->log_date->format('d M Y') : '-' }}</strong>
                                        <div class="text-muted" style="font-size:11px;">{{ $log->log_date ? $log->log_date->format('l') : '' }}</div>
                                    </td>
                                    <td>
                                        @if($log->account)
                                            <span class="badge {{ $pInfo['badge'] }} px-2 py-1" style="font-size:10.5px;">
                                                <i class="{{ $pInfo['icon'] }} me-1"></i> {{ $log->account->page_name }}
                                            </span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <strong class="text-dark">{{ number_format($log->followers_count) }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge {{ $log->net_followers_change >= 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-2 py-1">
                                            {{ $log->net_followers_change >= 0 ? '+' . number_format($log->net_followers_change) : number_format($log->net_followers_change) }}
                                        </span>
                                    </td>
                                    <td>{{ number_format($log->profile_visits) }}</td>
                                    <td>{{ number_format($log->impressions_reach) }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border">{{ $log->posts_count }} post(s)</span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $statusBadge }} px-2 py-1" style="font-size:10.5px;">{{ $statusLabel }}</span>
                                        @if($log->notes)
                                            <div class="small text-muted mt-1" style="font-size:11px;">{{ $log->notes }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $log->logger->name ?? 'Staff' }}</small>
                                    </td>
                                    @if($access['canManage'])
                                    <td>
                                        <form action="{{ route('projects.social-page-logs.destroy', [$project->id, $log->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this daily log?');">
                                            @csrf @method('DELETE')
                                            <input type="hidden" name="active_tab" value="social_analytics">
                                            <button class="btn btn-sm btn-link text-danger p-0" title="Delete Log"><i class="ri-delete-bin-line"></i></button>
                                        </form>
                                    </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $access['canManage'] ? 11 : 10 }}" class="text-center py-4 text-muted">
                                        <i class="ri-calendar-line fs-3 d-block mb-1 opacity-50"></i>
                                        No daily performance logged yet. Click <strong>"+ Log Daily Performance"</strong> to record today's followers &amp; reach!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            </div>
        </div>

    </div>
    @endif

    {{-- =====================================================================
         TAB B3: DIGITAL MARKETING VISUAL PUBLISHING & CONTENT CALENDAR
    ===================================================================== --}}
    @if($category === 'digital_marketing')
    <div class="tab-pane fade {{ $activeTab === 'calendar' ? 'show active' : '' }}" id="tab-calendar">
        
        {{-- TOP STATS BANNER --}}
        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius:14px; background:linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%); border-left:4px solid #10b981 !important;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-muted small fw-semibold text-uppercase">Live Published Posts</div>
                                <h3 class="fw-bold mb-0 text-success mt-1" id="calStatLiveCount">{{ $deliverables->whereNotNull('published_at')->count() }}</h3>
                                <small class="text-muted fw-semibold">Live on Social Media</small>
                            </div>
                            <div class="rounded-circle d-flex align-items-center justify-content-center bg-white shadow-sm" style="width:48px; height:48px; color:#10b981;">
                                <i class="ri-checkbox-circle-line fs-3"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius:14px; background:linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); border-left:4px solid #f59e0b !important;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-muted small fw-semibold text-uppercase">Scheduled / In-Progress</div>
                                <h3 class="fw-bold mb-0 text-warning mt-1" id="calStatScheduledCount">{{ $deliverables->whereNull('published_at')->count() }}</h3>
                                <small class="text-muted fw-semibold">Upcoming in Content Pipeline</small>
                            </div>
                            <div class="rounded-circle d-flex align-items-center justify-content-center bg-white shadow-sm" style="width:48px; height:48px; color:#f59e0b;">
                                <i class="ri-time-line fs-3"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius:14px; background:linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border-left:4px solid #2563eb !important;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-muted small fw-semibold text-uppercase">Total Views Generated</div>
                                <h3 class="fw-bold mb-0 text-primary mt-1">{{ number_format($totalPostViews) }}</h3>
                                <small class="text-primary fw-semibold"><i class="ri-eye-line me-1"></i>Organic &amp; Ad Plays</small>
                            </div>
                            <div class="rounded-circle d-flex align-items-center justify-content-center bg-white shadow-sm" style="width:48px; height:48px; color:#2563eb;">
                                <i class="ri-play-circle-line fs-3"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius:14px; background:linear-gradient(135deg, #faf5ff 0%, #f3e8ff 100%); border-left:4px solid #8b5cf6 !important;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-muted small fw-semibold text-uppercase">Avg Engagement Rate</div>
                                <h3 class="fw-bold mb-0 text-purple mt-1" style="color:#7c3aed;">{{ $avgEngagementRate }}%</h3>
                                <small class="text-muted fw-semibold">Likes + Comments + Shares</small>
                            </div>
                            <div class="rounded-circle d-flex align-items-center justify-content-center bg-white shadow-sm" style="width:48px; height:48px; color:#7c3aed;">
                                <i class="ri-heart-pulse-line fs-3"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MAIN CALENDAR CONTAINER --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
            <div class="card-header bg-white py-3 border-bottom">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    {{-- Month Navigator --}}
                    <div class="d-flex align-items-center gap-2">
                        <div class="btn-group shadow-sm" role="group">
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="calPrevMonthBtn" title="Previous Month">
                                <i class="ri-arrow-left-s-line"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary fw-bold px-3" id="calTodayBtn">
                                Today
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="calNextMonthBtn" title="Next Month">
                                <i class="ri-arrow-right-s-line"></i>
                            </button>
                        </div>
                        <h4 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2 ms-2" id="calMonthTitle">
                            <i class="ri-calendar-line text-primary"></i> <span>November 2026</span>
                        </h4>
                    </div>

                    {{-- Filters & Controls --}}
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        {{-- View Toggle --}}
                        <div class="btn-group btn-group-sm shadow-sm" role="group">
                            <button type="button" class="btn btn-primary active" id="calViewGridBtn">
                                <i class="ri-grid-fill me-1"></i> Month Grid
                            </button>
                            <button type="button" class="btn btn-outline-primary" id="calViewTimelineBtn">
                                <i class="ri-list-check-2 me-1"></i> Timeline Feed
                            </button>
                        </div>

                        {{-- Platform Filter --}}
                        <select class="form-select form-select-sm shadow-sm" id="calPlatformFilter" style="width:auto; font-size:12px;">
                            <option value="all">All Channels</option>
                            <option value="instagram">📸 Instagram</option>
                            <option value="facebook">📘 Facebook</option>
                            <option value="youtube">▶️ YouTube</option>
                            <option value="gmb">📍 Google Business</option>
                            <option value="other">Other Platform</option>
                        </select>

                        {{-- Type Filter --}}
                        <select class="form-select form-select-sm shadow-sm" id="calTypeFilter" style="width:auto; font-size:12px;">
                            <option value="all">🎨 All Types</option>
                            <option value="reel">📱 Reels / Shorts</option>
                            <option value="poster">🖼️ Posters / Banners</option>
                            <option value="video">🎬 Videos</option>
                            <option value="other">📑 Carousels / Other</option>
                        </select>

                        {{-- Status Filter --}}
                        <select class="form-select form-select-sm shadow-sm" id="calStatusFilter" style="width:auto; font-size:12px;">
                            <option value="all">⚡ All Status</option>
                            <option value="live">✅ Published / Live</option>
                            <option value="in_progress">⏳ In Progress / Scheduled</option>
                            <option value="rejected">⚠️ Revisions Needed</option>
                        </select>

                        @if($access['canUpload'] || $access['canManage'])
                        <button class="btn btn-primary btn-sm fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#addDeliverableModal">
                            <i class="ri-add-line me-1"></i> Schedule Post
                        </button>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card-body p-3">
                {{-- Legend Bar --}}
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 p-2 mb-3 bg-light rounded-3" style="font-size:11.5px;">
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <span class="fw-bold text-muted text-uppercase" style="font-size:10.5px;">Post Types:</span>
                        <span class="d-inline-flex align-items-center gap-1"><span class="badge" style="background:#8b5cf6;">📱 Reel</span> Instagram / Shorts</span>
                        <span class="d-inline-flex align-items-center gap-1"><span class="badge" style="background:#0284c7;">🖼️ Poster</span> Static / Carousel</span>
                        <span class="d-inline-flex align-items-center gap-1"><span class="badge" style="background:#dc2626;">🎬 Video</span> YouTube / Story</span>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <span class="fw-bold text-muted text-uppercase" style="font-size:10.5px;">Status:</span>
                        <span class="text-success fw-bold"><i class="ri-checkbox-circle-fill me-1"></i> Live Post (With Metrics)</span>
                        <span class="text-warning fw-bold"><i class="ri-time-fill me-1"></i> Scheduled / In Progress</span>
                        <span class="text-danger fw-bold"><i class="ri-error-warning-fill me-1"></i> Revision Needed</span>
                    </div>
                </div>

                {{-- VIEW 1: MONTHLY GRID VIEW --}}
                <div id="contentCalMonthView">
                    {{-- Calendar Days of Week Header --}}
                    <div class="content-cal-grid mb-1 text-center fw-bold text-muted" style="font-size:12px;">
                        <div class="p-2 bg-light rounded text-danger">SUN</div>
                        <div class="p-2 bg-light rounded">MON</div>
                        <div class="p-2 bg-light rounded">TUE</div>
                        <div class="p-2 bg-light rounded">WED</div>
                        <div class="p-2 bg-light rounded">THU</div>
                        <div class="p-2 bg-light rounded">FRI</div>
                        <div class="p-2 bg-light rounded text-primary">SAT</div>
                    </div>

                    {{-- Dynamic Calendar Grid Cells --}}
                    <div class="content-cal-grid" id="contentCalGridContainer">
                        {{-- Injected dynamically by JavaScript --}}
                    </div>
                </div>

                {{-- VIEW 2: TIMELINE FEED VIEW (Alternative View) --}}
                <div id="contentCalTimelineView" class="d-none">
                    <div id="contentCalTimelineContainer">
                        {{-- Injected dynamically by JavaScript --}}
                    </div>
                </div>
            </div>
        </div>

    </div>
    @endif

    {{-- =====================================================================
         TAB C0: MOBILE APPLICATION SCREENS, FUNCTIONALITIES & REQUIRED APIs
    ===================================================================== --}}
    @if($showMobileTab)
    <div class="tab-pane fade {{ $activeTab === 'mobile_screens' ? 'show active' : '' }}" id="tab-mobile-screens">
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                <div>
                    <h5 class="mb-0 fw-bold"><i class="ri-smartphone-line text-primary me-1"></i> Mobile App Screens, Functionalities & Required APIs</h5>
                    <small class="text-muted">
                        Screens Done: <strong class="text-success">{{ $performance['dev_stats']['completed_screens'] ?? 0 }} / {{ $performance['dev_stats']['total_screens'] ?? 0 }}</strong> •
                        APIs Ready/Integrated: <strong class="text-primary">{{ $performance['dev_stats']['apis_ready'] ?? 0 }} / {{ $performance['dev_stats']['apis_total'] ?? 0 }}</strong> •
                        Assign App UI Developer & Backend API Developer directly (auto-syncs to Tasks!).
                    </small>
                </div>
                @if($access['canManage'] || $access['isMember'])
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addMobileScreenModal">
                    <i class="ri-add-line me-1"></i> Add Mobile Screen & API
                </button>
                @endif
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Code</th>
                                <th>Mobile Screen & Platform</th>
                                <th>Functionality Details</th>
                                <th>Required APIs & Status</th>
                                <th>Assigned Developers (App & API)</th>
                                <th>Screen Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($mobileScreens as $scr)
                                @php
                                    $scrOverdue = $scr->screen_status !== 'completed' && $scr->app_deadline && \Carbon\Carbon::parse($scr->app_deadline)->lt(\Carbon\Carbon::today());
                                    $apiOverdue = !in_array($scr->api_status, ['ready', 'integrated']) && $scr->api_deadline && \Carbon\Carbon::parse($scr->api_deadline)->lt(\Carbon\Carbon::today());
                                    $apiBadge = match($scr->api_status) { 'integrated' => 'success', 'ready' => 'info text-dark', 'in_progress' => 'primary', default => 'secondary' };
                                    $scrBadge = match($scr->screen_status) { 'completed' => 'success', 'testing' => 'info text-dark', 'api_integration' => 'warning text-dark', 'ui_in_progress' => 'primary', default => 'secondary' };
                                    $prioClr = match($scr->priority) { 'critical' => 'danger', 'high' => 'warning text-dark', 'medium' => 'info text-dark', default => 'secondary' };
                                @endphp
                                <tr class="{{ ($scrOverdue || $apiOverdue) ? 'table-warning' : '' }}">
                                    <td>
                                        <span class="fw-bold text-primary">{{ $scr->screen_code }}</span>
                                        <div><span class="badge bg-{{ $prioClr }} text-uppercase mt-1" style="font-size:10px;">{{ $scr->priority }}</span></div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $scr->screen_name }}</div>
                                        <div class="d-flex flex-wrap gap-1 mt-1">
                                            <span class="badge bg-dark-subtle text-dark text-uppercase" style="font-size:10px;">
                                                <i class="ri-smartphone-line"></i> {{ $scr->platform === 'both' ? 'Android & iOS' : strtoupper($scr->platform) }}
                                            </span>
                                            @if($scr->module)
                                                <span class="badge bg-light text-dark border" style="font-size:10px;">{{ $scr->module->module_name }}</span>
                                            @endif
                                        </div>
                                        @if($scr->design_link)
                                            <a href="{{ $scr->design_link }}" target="_blank" class="btn btn-xs btn-outline-info btn-sm mt-1 py-0 px-2" style="font-size:11px;">
                                                <i class="ri-artboard-2-line me-1"></i> Figma / Design
                                            </a>
                                        @endif
                                    </td>
                                    <td style="max-width: 240px;">
                                        <div class="small">{{ $scr->functionality ? nl2br(e(\Illuminate\Support\Str::limit($scr->functionality, 180))) : '—' }}</div>
                                    </td>
                                    <td style="max-width: 260px;">
                                        @if($scr->api_method || $scr->api_endpoint)
                                            <div class="mb-1">
                                                @if($scr->api_method)
                                                    <span class="badge bg-dark me-1" style="font-size:10px;">{{ $scr->api_method }}</span>
                                                @endif
                                                <code class="small text-primary">{{ $scr->api_endpoint }}</code>
                                            </div>
                                        @endif
                                        @if($scr->required_apis)
                                            <div class="small text-muted mb-1" style="white-space: pre-line;">{{ \Illuminate\Support\Str::limit($scr->required_apis, 160) }}</div>
                                        @elseif(!$scr->api_endpoint)
                                            <span class="text-muted small">No API required</span>
                                        @endif
                                        <div>
                                            <span class="badge bg-{{ $apiBadge }} text-uppercase" style="font-size:10px;">API: {{ str_replace('_', ' ', $scr->api_status) }}</span>
                                            @if($apiOverdue) <span class="badge bg-danger" style="font-size:10px;">API Overdue</span> @endif
                                        </div>
                                    </td>
                                    <td style="min-width: 200px;">
                                        <div class="mb-2">
                                            <span class="badge bg-primary-subtle text-primary" style="font-size:10px;">App Dev</span>
                                            @if($scr->appAssignee)
                                                <strong class="small ms-1">{{ $scr->appAssignee->name }}</strong>
                                                <div class="text-muted" style="font-size:11px;">Due: <span class="{{ $scrOverdue ? 'text-danger fw-bold' : '' }}">{{ $scr->app_deadline ? \Carbon\Carbon::parse($scr->app_deadline)->format('d M Y') : '-' }}</span></div>
                                                @if($scr->app_task_id)
                                                    <a href="{{ route('tasks.show', $scr->app_task_id) }}" class="badge bg-info-subtle text-info text-decoration-none"><i class="ri-link"></i> Task #{{ $scr->app_task_id }} ({{ $scr->appTask->status ?? 'Synced' }})</a>
                                                @endif
                                            @else
                                                <span class="text-muted small ms-1">Unassigned</span>
                                            @endif
                                        </div>
                                        <div class="border-top pt-1">
                                            <span class="badge bg-purple text-white" style="font-size:10px;">API Dev</span>
                                            @if($scr->apiAssignee)
                                                <strong class="small ms-1">{{ $scr->apiAssignee->name }}</strong>
                                                <div class="text-muted" style="font-size:11px;">Due: <span class="{{ $apiOverdue ? 'text-danger fw-bold' : '' }}">{{ $scr->api_deadline ? \Carbon\Carbon::parse($scr->api_deadline)->format('d M Y') : '-' }}</span></div>
                                                @if($scr->api_task_id)
                                                    <a href="{{ route('tasks.show', $scr->api_task_id) }}" class="badge bg-info-subtle text-info text-decoration-none"><i class="ri-link"></i> Task #{{ $scr->api_task_id }} ({{ $scr->apiTask->status ?? 'Synced' }})</a>
                                                @endif
                                            @else
                                                <span class="text-muted small ms-1">Unassigned</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $scrBadge }} text-uppercase">{{ str_replace('_', ' ', $scr->screen_status) }}</span>
                                        @if($scrOverdue)
                                            <div class="mt-1"><span class="badge bg-danger" style="font-size:10px;">Overdue</span></div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            @if($access['canManage'])
                                            <button class="btn btn-sm btn-outline-dark assign-screen-btn"
                                                data-id="{{ $scr->id }}"
                                                data-title="{{ $scr->screen_code }} — {{ $scr->screen_name }}"
                                                data-app-dev="{{ $scr->app_assigned_to }}"
                                                data-app-deadline="{{ $scr->app_deadline ?? date('Y-m-d') }}"
                                                data-api-dev="{{ $scr->api_assigned_to }}"
                                                data-api-deadline="{{ $scr->api_deadline ?? date('Y-m-d') }}"
                                                data-bs-toggle="modal" data-bs-target="#assignMobileScreenModal"
                                                title="Assign App Developer / API Developer & Auto-Sync Task">
                                                <i class="ri-user-add-line"></i> Assign
                                            </button>
                                            @endif
                                            @if($access['canManage'] || (int)$scr->app_assigned_to === (int)Auth::id() || (int)$scr->api_assigned_to === (int)Auth::id())
                                            <button class="btn btn-sm btn-warning edit-screen-btn"
                                                data-id="{{ $scr->id }}"
                                                data-module="{{ $scr->module_id }}"
                                                data-name="{{ $scr->screen_name }}"
                                                data-platform="{{ $scr->platform }}"
                                                data-functionality="{{ $scr->functionality }}"
                                                data-design="{{ $scr->design_link }}"
                                                data-method="{{ $scr->api_method }}"
                                                data-endpoint="{{ $scr->api_endpoint }}"
                                                data-apis="{{ $scr->required_apis }}"
                                                data-api-status="{{ $scr->api_status }}"
                                                data-app-dev="{{ $scr->app_assigned_to }}"
                                                data-app-deadline="{{ $scr->app_deadline }}"
                                                data-api-dev="{{ $scr->api_assigned_to }}"
                                                data-api-deadline="{{ $scr->api_deadline }}"
                                                data-screen-status="{{ $scr->screen_status }}"
                                                data-priority="{{ $scr->priority }}"
                                                data-bs-toggle="modal" data-bs-target="#editMobileScreenModal"
                                                title="Edit Mobile Screen & API">
                                                <i class="ri-pencil-line"></i>
                                            </button>
                                            @endif
                                            @if($access['canManage'])
                                            <form action="{{ route('projects.mobilescreens.destroy', [$project->id, $scr->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this mobile screen?');">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger"><i class="ri-delete-bin-line"></i></button>
                                            </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        No mobile screens added yet. Click <strong>"Add Mobile Screen & API"</strong> to plan screens, functionalities, required APIs, and assign developers!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif

    

    

    {{-- =====================================================================
         TAB C: DEVELOPMENT MODULE-WISE PLANNING & FUNCTIONALITIES
    ===================================================================== --}}
    @if($category === 'development')
    <div class="tab-pane fade {{ $activeTab === 'modules' ? 'show active' : '' }}" id="tab-modules">
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                <div>
                    <h5 class="mb-0 fw-bold">Module-wise Project Planning & Functionalities</h5>
                    <small class="text-muted">Plan every module & functionality, assign directly to developers (auto-creates linked Task — no duplicate entry needed!).</small>
                </div>
                @if($access['canManage'] || $access['isMember'])
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModuleModal">
                    <i class="ri-add-line me-1"></i> Add Module / Functionality
                </button>
                @endif
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Module Name</th>
                                <th>Functionality & Details</th>
                                <th>Priority</th>
                                <th>Assigned Developer & Dates</th>
                                <th>Progress & Status</th>
                                <th>Test Cases</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($devModules as $idx => $mod)
                                @php
                                    $modOverdue = $mod->status !== 'completed' && $mod->deadline && \Carbon\Carbon::parse($mod->deadline)->lt(\Carbon\Carbon::today());
                                    $prioColor = match($mod->priority) { 'critical' => 'danger', 'high' => 'warning text-dark', 'medium' => 'info text-dark', default => 'secondary' };
                                    $modStColor = match($mod->status) { 'completed' => 'success', 'testing' => 'info', 'in_progress' => 'primary', 'blocked' => 'danger', default => 'secondary' };
                                @endphp
                                <tr class="{{ $modOverdue ? 'table-warning' : '' }}">
                                    <td>{{ $idx + 1 }}</td>
                                    <td><span class="badge bg-dark-subtle text-dark fw-semibold px-2 py-1">{{ $mod->module_name }}</span></td>
                                    <td>
                                        <div class="fw-semibold">{{ $mod->functionality_title }}</div>
                                        @if($mod->description)
                                            <small class="text-muted">{{ \Illuminate\Support\Str::limit($mod->description, 80) }}</small>
                                        @endif
                                    </td>
                                    <td><span class="badge bg-{{ $prioColor }} text-uppercase">{{ $mod->priority }}</span></td>
                                    <td>
                                        @if($mod->assignee)
                                            <div class="fw-semibold">{{ $mod->assignee->name }}</div>
                                            <small class="text-muted">
                                                {{ $mod->start_date ? \Carbon\Carbon::parse($mod->start_date)->format('d M') : '-' }} →
                                                <strong class="{{ $modOverdue ? 'text-danger' : '' }}">{{ $mod->deadline ? \Carbon\Carbon::parse($mod->deadline)->format('d M Y') : '-' }}</strong>
                                            </small>
                                            @if($mod->task_id)
                                                <div><a href="{{ route('tasks.show', $mod->task_id) }}" class="badge bg-info-subtle text-info text-decoration-none mt-1"><i class="ri-link"></i> Task #{{ $mod->task_id }} ({{ $mod->task->status ?? 'Synced' }})</a></div>
                                            @endif
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary">Unassigned</span>
                                        @endif
                                    </td>
                                    <td style="min-width: 130px;">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="badge bg-{{ $modStColor }} text-uppercase">{{ str_replace('_', ' ', $mod->status) }}</span>
                                            <small class="fw-bold">{{ $mod->progress_percent }}%</small>
                                        </div>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar bg-{{ $modStColor }}" style="width: {{ $mod->progress_percent }}%"></div>
                                        </div>
                                        @if($modOverdue)
                                            <span class="badge bg-danger mt-1" style="font-size:10px;">Deadline Crossed</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $mTcTotal = $mod->testCases->count();
                                            $mTcPass  = $mod->testCases->where('status', 'passed')->count();
                                            $mTcFail  = $mod->testCases->where('status', 'failed')->count();
                                        @endphp
                                        <span class="badge bg-light text-dark border">Total: {{ $mTcTotal }}</span>
                                        @if($mTcPass > 0) <span class="badge bg-success">{{ $mTcPass }} Pass</span> @endif
                                        @if($mTcFail > 0) <span class="badge bg-danger">{{ $mTcFail }} Fail</span> @endif
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            @if($access['canManage'])
                                            <button class="btn btn-sm btn-outline-dark assign-module-btn"
                                                data-id="{{ $mod->id }}"
                                                data-title="{{ $mod->module_name }} — {{ $mod->functionality_title }}"
                                                data-assigned="{{ $mod->assigned_to }}"
                                                data-start="{{ $mod->start_date ?? date('Y-m-d') }}"
                                                data-deadline="{{ $mod->deadline ?? date('Y-m-d') }}"
                                                data-bs-toggle="modal" data-bs-target="#assignModuleModal"
                                                title="Assign Developer & Auto-Sync Task">
                                                <i class="ri-user-add-line"></i> Assign
                                            </button>
                                            @endif
                                            @if($access['canManage'] || (int)$mod->assigned_to === (int)Auth::id())
                                            <button class="btn btn-sm btn-warning edit-module-btn"
                                                data-id="{{ $mod->id }}"
                                                data-module="{{ $mod->module_name }}"
                                                data-title="{{ $mod->functionality_title }}"
                                                data-description="{{ $mod->description }}"
                                                data-priority="{{ $mod->priority }}"
                                                data-assigned="{{ $mod->assigned_to }}"
                                                data-start="{{ $mod->start_date }}"
                                                data-deadline="{{ $mod->deadline }}"
                                                data-status="{{ $mod->status }}"
                                                data-progress="{{ $mod->progress_percent }}"
                                                data-bs-toggle="modal" data-bs-target="#editModuleModal"
                                                title="Edit Functionality">
                                                <i class="ri-pencil-line"></i>
                                            </button>
                                            @endif
                                            @if($access['canManage'])
                                            <form action="{{ route('projects.modules.destroy', [$project->id, $mod->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this module functionality?');">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger"><i class="ri-delete-bin-line"></i></button>
                                            </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        No modules planned yet. Click <strong>"Add Module / Functionality"</strong> to build your development roadmap!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- =====================================================================
         TAB D: DEVELOPMENT MODULE-WISE TEST CASES
    ===================================================================== --}}
    <div class="tab-pane fade {{ $activeTab === 'testcases' ? 'show active' : '' }}" id="tab-testcases">
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                <div>
                    <h5 class="mb-0 fw-bold">Module-wise Test Cases & QA Execution</h5>
                    <small class="text-muted">
                        Total: <strong>{{ $performance['dev_stats']['tc_total'] }}</strong> •
                        Passed: <strong class="text-success">{{ $performance['dev_stats']['tc_passed'] }}</strong> •
                        Failed: <strong class="text-danger">{{ $performance['dev_stats']['tc_failed'] }}</strong> •
                        Pass Rate: <strong class="text-primary">{{ $performance['dev_stats']['tc_pass_rate'] }}%</strong>
                    </small>
                </div>
                @if($access['canManage'] || $access['isMember'])
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addTestCaseModal">
                    <i class="ri-add-line me-1"></i> Add Test Case
                </button>
                @endif
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Code</th>
                                <th>Module</th>
                                <th>Test Case Title & Steps</th>
                                <th>Expected vs Actual Result</th>
                                <th>Status</th>
                                <th>Tested By</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($testCases as $tc)
                                @php
                                    $tcBadge = match($tc->status) { 'passed' => 'success', 'failed' => 'danger', 'blocked' => 'warning text-dark', default => 'secondary' };
                                @endphp
                                <tr class="{{ $tc->status === 'failed' ? 'table-danger' : '' }}">
                                    <td><span class="fw-bold text-primary">{{ $tc->test_case_code }}</span></td>
                                    <td>
                                        @if($tc->module)
                                            <span class="badge bg-dark-subtle text-dark">{{ $tc->module->module_name }}</span>
                                            <div class="small text-muted">{{ $tc->module->functionality_title }}</div>
                                        @else
                                            <span class="text-muted small">General</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $tc->title }}</div>
                                        @if($tc->test_steps)
                                            <small class="text-muted d-block"><strong>Steps:</strong> {{ \Illuminate\Support\Str::limit($tc->test_steps, 90) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($tc->expected_result)
                                            <div class="small"><strong>Expected:</strong> {{ $tc->expected_result }}</div>
                                        @endif
                                        @if($tc->actual_result)
                                            <div class="small text-{{ $tc->status === 'failed' ? 'danger' : 'success' }}"><strong>Actual:</strong> {{ $tc->actual_result }}</div>
                                        @endif
                                        @if($tc->task_id)
                                            <a href="{{ route('tasks.show', $tc->task_id) }}" class="badge bg-danger-subtle text-danger text-decoration-none mt-1"><i class="ri-bug-line"></i> Bug Fix Task #{{ $tc->task_id }}</a>
                                        @endif
                                    </td>
                                    <td><span class="badge bg-{{ $tcBadge }} text-uppercase">{{ $tc->status }}</span></td>
                                    <td>
                                        @if($tc->tester)
                                            <div class="small fw-semibold">{{ $tc->tester->name }}</div>
                                            <small class="text-muted">{{ $tc->tested_at ? $tc->tested_at->format('d M, h:i A') : '' }}</small>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <button class="btn btn-sm btn-warning edit-tc-btn"
                                                data-id="{{ $tc->id }}"
                                                data-module="{{ $tc->module_id }}"
                                                data-title="{{ $tc->title }}"
                                                data-preconditions="{{ $tc->preconditions }}"
                                                data-steps="{{ $tc->test_steps }}"
                                                data-expected="{{ $tc->expected_result }}"
                                                data-actual="{{ $tc->actual_result }}"
                                                data-status="{{ $tc->status }}"
                                                data-bs-toggle="modal" data-bs-target="#editTestCaseModal"
                                                title="Edit / Update Result / Assign Bug Fix">
                                                <i class="ri-pencil-line"></i>
                                            </button>
                                            @if($access['canManage'])
                                            <form action="{{ route('projects.testcases.destroy', [$project->id, $tc->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this test case?');">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger"><i class="ri-delete-bin-line"></i></button>
                                            </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        No test cases created yet. Click <strong>"Add Test Case"</strong> to start module-wise QA!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- =====================================================================
         TAB GIT: DEVELOPMENT GIT REPOSITORY LINKS & CODE PUSH HISTORY
    ===================================================================== --}}
    @php
        $gitExtraRepos = is_array($project->git_extra_repos) ? $project->git_extra_repos : [];
        $canManageGitRepos = !$access['isClient'] && ($access['isAdmin'] || $access['canManage'] || $access['isMember']);
        $canLogGitPush     = !$access['isClient'] && $access['canUpload'];
        $gitRepoTargets    = \App\Models\ProjectGitLog::REPO_TARGETS;
    @endphp
    <div class="tab-pane fade {{ $activeTab === 'git' ? 'show active' : '' }}" id="tab-git">
        {{-- TOP CARD: GIT REPOSITORIES (1 LINK FOR STATIC/WEB/SOFTWARE, 2 LINKS WHEN MOBILE APP INCLUDED) --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
            <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="mb-0 fw-bold">
                        <i class="ri-git-repository-line text-dark me-1"></i> Project Git Repositories
                    </h5>
                    <small class="text-muted">
                        @if($showMobileTab)
                            Website / Backend + Mobile Application project — manage <strong>2 dedicated Git repository links</strong> (plus optional extra repos).
                        @else
                            {{ $project->development_type_label ?: 'Development' }} project — centralized Git repository link for all assigned developers.
                        @endif
                    </small>
                </div>
                @if($canManageGitRepos)
                <button class="btn btn-outline-dark btn-sm" data-bs-toggle="modal" data-bs-target="#editGitReposModal">
                    <i class="ri-git-branch-line me-1"></i> Manage Git Links
                </button>
                @endif
            </div>
            <div class="card-body">
                <div class="row g-3">
                    {{-- Primary Repo (Website / Software / Backend) --}}
                    <div class="{{ $showMobileTab ? 'col-md-6' : 'col-12' }}">
                        <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="badge bg-primary">
                                        <i class="ri-global-line me-1"></i>
                                        {{ $project->is_only_mobile_app ? 'Backend / API Repository (Optional)' : 'Website / Software Git Repository' }}
                                    </span>
                                    <small class="text-muted">Repo #1</small>
                                </div>
                                @if($project->git_repo_url)
                                    @php
                                        $webRepoHref = preg_match('/^https?:\/\//i', $project->git_repo_url) ? $project->git_repo_url : 'https://' . $project->git_repo_url;
                                    @endphp
                                    <code class="d-block text-break text-dark bg-white p-2 rounded border mb-2" style="font-size:12.5px;">{{ $project->git_repo_url }}</code>
                                @else
                                    <div class="text-muted small py-2">No repository link added yet.</div>
                                @endif
                            </div>
                            @if($project->git_repo_url)
                                <div class="d-flex gap-2 mt-1">
                                    <a href="{{ $webRepoHref }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-dark">
                                        <i class="ri-external-link-line me-1"></i> Open Repo
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-secondary copy-git-url-btn" data-url="{{ $project->git_repo_url }}">
                                        <i class="ri-file-copy-line me-1"></i> Copy URL
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Second Repo Slot: Mobile Application Repo (Automatically shown when Mobile App is enabled) --}}
                    @if($showMobileTab)
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="badge bg-info text-dark">
                                        <i class="ri-smartphone-line me-1"></i> Mobile Application Git Repository
                                    </span>
                                    <small class="text-muted">Repo #2</small>
                                </div>
                                @if($project->git_mobile_repo_url)
                                    @php
                                        $mobRepoHref = preg_match('/^https?:\/\//i', $project->git_mobile_repo_url) ? $project->git_mobile_repo_url : 'https://' . $project->git_mobile_repo_url;
                                    @endphp
                                    <code class="d-block text-break text-dark bg-white p-2 rounded border mb-2" style="font-size:12.5px;">{{ $project->git_mobile_repo_url }}</code>
                                @else
                                    <div class="text-muted small py-2">No Mobile App repository link added yet.</div>
                                @endif
                            </div>
                            @if($project->git_mobile_repo_url)
                                <div class="d-flex gap-2 mt-1">
                                    <a href="{{ $mobRepoHref }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-info text-dark fw-semibold">
                                        <i class="ri-external-link-line me-1"></i> Open Mobile Repo
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-secondary copy-git-url-btn" data-url="{{ $project->git_mobile_repo_url }}">
                                        <i class="ri-file-copy-line me-1"></i> Copy URL
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    {{-- Optional Extra Repositories --}}
                    @foreach($gitExtraRepos as $eIdx => $eRepo)
                        @php
                            $exUrl = $eRepo['url'] ?? '';
                            $exHref = preg_match('/^https?:\/\//i', $exUrl) ? $exUrl : 'https://' . $exUrl;
                        @endphp
                        @if($exUrl)
                        <div class="col-md-6">
                            <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="badge bg-secondary">
                                            <i class="ri-git-branch-line me-1"></i> {{ $eRepo['label'] ?? ('Extra Repo #' . ($eIdx + 1)) }}
                                        </span>
                                        <small class="text-muted">Additional Repo</small>
                                    </div>
                                    <code class="d-block text-break text-dark bg-white p-2 rounded border mb-2" style="font-size:12.5px;">{{ $exUrl }}</code>
                                </div>
                                <div class="d-flex gap-2 mt-1">
                                    <a href="{{ $exHref }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-dark">
                                        <i class="ri-external-link-line me-1"></i> Open Repo
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-secondary copy-git-url-btn" data-url="{{ $exUrl }}">
                                        <i class="ri-file-copy-line me-1"></i> Copy URL
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        {{-- BOTTOM CARD: GIT PUSH HISTORY & CODE UPLOAD DETAILS --}}
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="mb-0 fw-bold">
                        <i class="ri-git-commit-line text-primary me-1"></i> Git Push History &amp; Code Update Log
                    </h5>
                    <small class="text-muted">Track exactly who pushed code, when it was pushed, which branch/repo, what changes were pushed, and uploaded release notes/proofs.</small>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <select id="gitRepoFilter" class="form-select form-select-sm" style="width:190px;">
                        <option value="all">All Repositories ({{ $gitLogs->count() }})</option>
                        @foreach($gitRepoTargets as $rKey => $rLabel)
                            <option value="{{ $rKey }}">{{ $rLabel }} ({{ $gitLogs->where('repo_target', $rKey)->count() }})</option>
                        @endforeach
                    </select>
                    <input type="text" id="gitLogSearchInput" class="form-control form-control-sm" style="width:185px;" placeholder="Search branch, commit, dev...">
                    @if($canLogGitPush)
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addGitLogModal">
                        <i class="ri-upload-cloud-2-line me-1"></i> Log Code Push
                    </button>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle" id="gitLogsTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width:45px;">#</th>
                                <th style="width:195px;">Repository &amp; Branch</th>
                                <th style="width:170px;">Pushed By &amp; Date/Time</th>
                                <th style="width:130px;">Commit / PR</th>
                                <th>What Was Pushed (Changes &amp; Files)</th>
                                <th style="width:135px;">Proof / Attachment</th>
                                <th style="width:95px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($gitLogs as $gIdx => $gLog)
                                @php
                                    $canModifyThisLog = !$access['isClient'] && ($access['isAdmin'] || $access['canManage'] || (int)$gLog->pushed_by === (int)Auth::id());
                                    $gSearch = strtolower(
                                        ($gLog->branch_name ?? '') . ' ' .
                                        ($gLog->commit_hash ?? '') . ' ' .
                                        ($gLog->push_title ?? '') . ' ' .
                                        ($gLog->push_details ?? '') . ' ' .
                                        ($gLog->files_changed ?? '') . ' ' .
                                        ($gLog->pusher->name ?? '') . ' ' .
                                        $gLog->repo_target_label
                                    );
                                @endphp
                                <tr class="git-log-row" data-repo="{{ $gLog->repo_target }}" data-search="{{ $gSearch }}">
                                    <td>{{ $gIdx + 1 }}</td>
                                    <td>
                                        <span class="badge {{ $gLog->repo_badge_class }} mb-1">{{ $gLog->repo_target_label }}</span>
                                        <div class="mt-1">
                                            <span class="badge bg-dark-subtle text-dark border">
                                                <i class="ri-git-branch-line me-1"></i>{{ $gLog->branch_name }}
                                            </span>
                                        </div>
                                        @if($gLog->repo_url)
                                            @php $logRepoHref = preg_match('/^https?:\/\//i', $gLog->repo_url) ? $gLog->repo_url : 'https://' . $gLog->repo_url; @endphp
                                            <a href="{{ $logRepoHref }}" target="_blank" rel="noopener noreferrer" class="small text-primary d-block text-truncate mt-1" style="max-width:185px;" title="{{ $gLog->repo_url }}">
                                                <i class="ri-external-link-line"></i> {{ $gLog->repo_url }}
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-semibold small">{{ $gLog->pusher->name ?? ('User #' . $gLog->pushed_by) }}</div>
                                        <div class="text-muted" style="font-size:11px;">{{ optional($gLog->pusher?->role)->role_name ?? 'Developer' }}</div>
                                        <div class="badge bg-light text-dark border mt-1" style="font-size:11px;">
                                            <i class="ri-time-line me-1"></i>{{ $gLog->pushed_at ? $gLog->pushed_at->format('d M Y, h:i A') : '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($gLog->commit_hash)
                                            @if(preg_match('/^https?:\/\//i', $gLog->commit_hash))
                                                <a href="{{ $gLog->commit_hash }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size:11px;">
                                                    <i class="ri-git-pull-request-line"></i> Open Commit/PR
                                                </a>
                                            @else
                                                <code class="bg-light px-2 py-1 rounded border d-inline-block" style="font-size:12px;">{{ $gLog->commit_hash }}</code>
                                            @endif
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark mb-1">{{ $gLog->push_title }}</div>
                                        <div class="small text-secondary" style="white-space:pre-line;">{{ $gLog->push_details }}</div>
                                        @if($gLog->files_changed)
                                            <div class="mt-2 p-2 bg-light rounded border small">
                                                <span class="fw-semibold text-dark d-block mb-1" style="font-size:11px;"><i class="ri-file-code-line me-1"></i>Changed Files / Modules:</span>
                                                <code class="text-dark" style="font-size:11.5px; white-space:pre-line;">{{ $gLog->files_changed }}</code>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($gLog->attachment)
                                            <a href="{{ asset($gLog->attachment) }}" target="_blank" class="btn btn-sm btn-outline-primary w-100">
                                                <i class="ri-attachment-2 me-1"></i> View File
                                            </a>
                                            <div class="text-muted text-truncate mt-1" style="font-size:10.5px; max-width:125px;" title="{{ $gLog->attachment_name }}">
                                                {{ $gLog->attachment_name }}
                                            </div>
                                        @else
                                            <span class="text-muted small">No file</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($canModifyThisLog)
                                        <div class="d-flex gap-1">
                                            <button type="button"
                                                class="btn btn-sm btn-outline-primary py-1 px-2 edit-git-log-btn"
                                                data-id="{{ $gLog->id }}"
                                                data-repo-target="{{ $gLog->repo_target }}"
                                                data-repo-url="{{ $gLog->repo_url }}"
                                                data-branch="{{ $gLog->branch_name }}"
                                                data-commit="{{ $gLog->commit_hash }}"
                                                data-pushed-at="{{ $gLog->pushed_at ? $gLog->pushed_at->format('Y-m-d\TH:i') : date('Y-m-d\TH:i') }}"
                                                data-title="{{ $gLog->push_title }}"
                                                data-details="{{ $gLog->push_details }}"
                                                data-files="{{ $gLog->files_changed }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editGitLogModal"
                                                title="Edit Git Push Record">
                                                <i class="ri-pencil-line"></i>
                                            </button>
                                            <form action="{{ route('projects.git.logs.destroy', [$project->id, $gLog->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this Git push history entry?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2" title="Delete Entry">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </form>
                                        </div>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="ri-git-commit-line fs-2 d-block mb-1 text-primary opacity-75"></i>
                                        No Git pushes logged yet. Click <strong>"Log Code Push"</strong> to record pushed code details, branch, time &amp; screenshots/release notes.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif

    

    

    {{-- =====================================================================
         TAB BRANDING: PROJECT LOGO, MULTIPLE COLOR COMBINATIONS & DESIGN INFO
    ===================================================================== --}}
    @php
        $savedColors = is_array($project->brand_colors) ? $project->brand_colors : [];
        $editorColors = !empty($savedColors) ? $savedColors : [
            ['name' => 'Primary Color', 'hex' => '#1E3A8A', 'usage' => 'Navbar, Primary Buttons, Headings'],
            ['name' => 'Secondary Color', 'hex' => '#10B981', 'usage' => 'Highlights, Secondary Actions'],
            ['name' => 'Accent / Alert Color', 'hex' => '#F59E0B', 'usage' => 'Badges, Callouts'],
        ];
    @endphp
    <div class="tab-pane fade {{ $activeTab === 'branding' ? 'show active' : '' }}" id="tab-branding">
        <div class="row g-4">
            {{-- LEFT: VISUAL BRAND PREVIEW (LIVE LOGOS + COLOR SWATCHES WITH 1-CLICK COPY) --}}
            <div class="col-xl-5">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold"><i class="ri-palette-line text-primary me-1"></i> Official Project Brand Kit</h5>
                        <small class="text-muted">Click any color code to copy exact HEX — zero guesswork for developers &amp; designers!</small>
                    </div>
                    <div class="card-body">
                        {{-- PROJECT LOGOS PREVIEW --}}
                        <h6 class="fw-bold small text-uppercase text-muted mb-2">Project Logos</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <div class="border rounded-3 p-3 text-center logo-checker-light">
                                    <div class="small fw-semibold text-muted mb-2">Main Logo</div>
                                    @if($project->project_logo)
                                        <img src="{{ asset($project->project_logo) }}" alt="Project Logo" class="img-fluid mb-2" style="max-height: 75px; object-fit: contain;">
                                        <div>
                                            <a href="{{ asset($project->project_logo) }}" download class="btn btn-xs btn-sm btn-outline-primary py-0 px-2" style="font-size:11px;">
                                                <i class="ri-download-2-line"></i> Download
                                            </a>
                                        </div>
                                    @else
                                        <div class="py-3 text-muted small">No main logo uploaded</div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="border rounded-3 p-3 text-center bg-dark text-white">
                                    <div class="small fw-semibold text-white-50 mb-2">Dark / Secondary Logo</div>
                                    @if($project->project_logo_dark)
                                        <img src="{{ asset($project->project_logo_dark) }}" alt="Dark Logo" class="img-fluid mb-2" style="max-height: 75px; object-fit: contain;">
                                        <div>
                                            <a href="{{ asset($project->project_logo_dark) }}" download class="btn btn-xs btn-sm btn-outline-light py-0 px-2" style="font-size:11px;">
                                                <i class="ri-download-2-line"></i> Download
                                            </a>
                                        </div>
                                    @else
                                        <div class="py-3 text-white-50 small">No dark/alt logo uploaded</div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- LIVE COLOR PALETTE SWATCHES --}}
                        <h6 class="fw-bold small text-uppercase text-muted mb-2">Color Combinations ({{ count($savedColors) }})</h6>
                        @if(!empty($savedColors))
                            <div class="row g-2 mb-4">
                                @foreach($savedColors as $clr)
                                    @php
                                        $cHex = is_array($clr) ? ($clr['hex'] ?? '#059669') : (is_string($clr) ? $clr : '#059669');
                                        $cName = is_array($clr) ? ($clr['name'] ?? 'Brand Color') : 'Color';
                                        $cUsage = is_array($clr) ? ($clr['usage'] ?? '') : '';
                                    @endphp
                                    <div class="col-6">
                                        <div class="color-swatch-card">
                                            <div class="color-swatch-preview" style="background-color: {{ $cHex }};">
                                                <button type="button" class="btn btn-sm btn-light py-0 px-2 copy-hex-btn shadow-sm"
                                                    data-hex="{{ $cHex }}" style="font-size:11px; font-weight:700;">
                                                    <i class="ri-file-copy-line"></i> {{ $cHex }}
                                                </button>
                                            </div>
                                            <div class="p-2">
                                                <div class="fw-bold small text-dark">{{ $cName }}</div>
                                                @if(!empty($cUsage))
                                                    <div class="text-muted" style="font-size:11px;">{{ $cUsage }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-light border small text-muted mb-4">
                                No color combinations saved yet. Add Primary, Secondary, and custom color codes on the right →
                            </div>
                        @endif

                        {{-- TYPOGRAPHY & GUIDELINES --}}
                        @if($project->brand_fonts)
                            <div class="mb-3">
                                <h6 class="fw-bold small text-uppercase text-muted mb-1">Typography / Fonts</h6>
                                <span class="badge bg-primary-subtle text-primary px-3 py-2 fs-6">{{ $project->brand_fonts }}</span>
                            </div>
                        @endif

                        @if($project->brand_guidelines)
                            <div>
                                <h6 class="fw-bold small text-uppercase text-muted mb-1">Brand / Technical Guidelines</h6>
                                <div class="p-3 bg-light rounded-3 small" style="white-space: pre-line;">{{ $project->brand_guidelines }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- RIGHT: EDIT BRAND KIT (LOGOS + DYNAMIC MULTIPLE COLOR PICKER EDITOR) --}}
            <div class="col-xl-7">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-0 fw-bold">Manage Logo, Colors &amp; Project Design Info</h5>
                            <small class="text-muted">Pick colors visually or type exact HEX codes — add as many color combinations as needed.</small>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($access['canEditBrand'])
                        <form action="{{ route('projects.branding.update', $project->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">Upload Main Project Logo (PNG / SVG / JPG)</label>
                                    <input type="file" name="project_logo" class="form-control form-control-sm" accept="image/*">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">Upload Dark / Icon Logo Variant (Optional)</label>
                                    <input type="file" name="project_logo_dark" class="form-control form-control-sm" accept="image/*">
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-semibold small mb-0">Color Combinations (Primary, Secondary &amp; Custom Colors)</label>
                                <button type="button" class="btn btn-sm btn-outline-primary" id="addColorRowBtn">
                                    <i class="ri-add-line"></i> Add Color
                                </button>
                            </div>

                            <div id="brandColorsContainer" class="d-flex flex-column gap-2 mb-3">
                                @foreach($editorColors as $cRow)
                                <div class="row g-2 align-items-center color-input-row p-2 bg-light rounded-3 border">
                                    <div class="col-md-3">
                                        <input type="text" name="color_names[]" class="form-control form-control-sm" value="{{ $cRow['name'] }}" placeholder="e.g. Primary Color">
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group input-group-sm">
                                            <input type="color" class="form-control form-control-color color-picker-sync" value="{{ strlen($cRow['hex']) === 7 ? $cRow['hex'] : '#1E3A8A' }}" title="Pick Color" style="max-width:44px;">
                                            <input type="text" name="color_hexes[]" class="form-control color-hex-sync fw-semibold text-uppercase" value="{{ $cRow['hex'] }}" placeholder="#1E3A8A">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="color_usages[]" class="form-control form-control-sm" value="{{ $cRow['usage'] ?? '' }}" placeholder="Usage (e.g. Buttons, Header)">
                                    </div>
                                    <div class="col-md-1 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-color-row" title="Remove"><i class="ri-close-line"></i></button>
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Font Family / Typography</label>
                                <input type="text" name="brand_fonts" class="form-control form-control-sm" value="{{ $project->brand_fonts }}" placeholder="e.g., Inter, Poppins, Roboto">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Project Design / Technical Guidelines (Figma, Domain, API Base URL, Notes)</label>
                                <textarea name="brand_guidelines" class="form-control form-control-sm" rows="3" placeholder="Staging URL, Figma link, Button border-radius, Dark mode rules, Coding conventions...">{{ $project->brand_guidelines }}</textarea>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="ri-save-line me-1"></i> Save Project Brand Kit
                                </button>
                            </div>
                        </form>
                        @else
                            <div class="text-muted small">View-only mode. Contact Admin or Project Manager to update branding assets.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- =====================================================================
         TAB CHAT: WHATSAPP-STYLE PROJECT TEAM CHAT (PROTECTED VIEWER + MESSAGE INFO + ADMIN-ONLY DELETE)
    ===================================================================== --}}
    @if($access['canAccessChat'])
    <div class="tab-pane fade {{ $activeTab === 'chat' ? 'show active' : '' }}" id="tab-chat">
        <div class="alert alert-light border d-flex flex-wrap justify-content-between align-items-center py-2 px-3 mb-2 small">
            <div>
                <i class="ri-shield-check-line text-success me-1"></i>
                <strong>Protected Project Chat:</strong> Images, PDFs &amp; Docs open securely inside the software. Downloads, Print &amp; Screenshots are restricted.
                Only <strong>Admin</strong> can remove messages/files.
            </div>
            <span class="badge bg-success-subtle text-success"><i class="ri-eye-2-line me-1"></i> Click ⓘ on any message for Delivered &amp; Read Timings</span>
        </div>

        <div class="wa-wrapper dlp-protected" id="waProtectedArea" oncontextmenu="return false;" ondragstart="return false;">
            {{-- LEFT SIDEBAR: ACTIVE PROJECT MEMBERS & SHARED FILES --}}
            <div class="wa-sidebar">
                <div class="wa-sidebar-header d-flex justify-content-between align-items-center">
                    <span><i class="ri-group-line me-1"></i> Project Team</span>
                    <span class="badge bg-success">{{ $project->members->count() }} Active</span>
                </div>
                <div class="wa-sidebar-body">
                    <div class="small text-muted fw-semibold text-uppercase mb-2" style="font-size:10.5px;">Currently Assigned Members</div>
                    @forelse($project->members as $mem)
                        <div class="d-flex align-items-center gap-2 p-2 rounded-3 mb-1 bg-light">
                            <img src="{{ ($mem->image && file_exists(public_path('uploads/employees/'.$mem->image))) ? asset('uploads/employees/'.$mem->image) : asset('assets/images/dummy-user.png') }}"
                                class="rounded-circle" width="34" height="34" style="object-fit:cover;">
                            <div class="min-w-0 flex-grow-1">
                                <div class="fw-semibold small text-truncate">{{ $mem->name }}</div>
                                <div class="text-muted text-truncate" style="font-size:11px;">{{ optional($mem->role)->role_name ?? 'Employee' }}</div>
                            </div>
                            <span style="width:9px; height:9px; border-radius:50%; background:#25D366;" title="Active Member"></span>
                        </div>
                    @empty
                        <div class="text-muted small py-2">No active members assigned.</div>
                    @endforelse

                    @php
                        $sharedMedia = $chatMessages->filter(fn($cm) => !$cm->deleted_for_everyone && !empty($cm->attachment))->reverse()->take(10);
                    @endphp
                    <hr class="my-3">
                    <div class="small text-muted fw-semibold text-uppercase mb-2" style="font-size:10.5px;">
                        <i class="ri-shield-keyhole-line me-1"></i> Protected Files ({{ $chatMessages->filter(fn($cm) => !$cm->deleted_for_everyone && !empty($cm->attachment))->count() }})
                    </div>
                    <div id="waSharedFilesList">
                        @forelse($sharedMedia as $sm)
                            <button type="button" class="btn btn-light border w-100 text-start d-flex align-items-center gap-2 p-2 rounded-3 mb-1 open-secure-doc"
                                data-msg-id="{{ $sm->id }}" data-name="{{ $sm->attachment_name ?? basename($sm->attachment) }}">
                                <i class="{{ $sm->attachment_type === 'image' ? 'ri-image-line text-primary' : ($sm->attachment_type === 'pdf' ? 'ri-file-pdf-2-line text-danger' : ($sm->attachment_type === 'video' ? 'ri-video-line text-warning' : 'ri-file-word-2-line text-info')) }}"></i>
                                <span class="small text-truncate">{{ $sm->attachment_name ?? basename($sm->attachment) }}</span>
                            </button>
                        @empty
                            <div class="text-muted small">No files shared yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- RIGHT MAIN WHATSAPP CHAT AREA --}}
            <div class="wa-main">
                <div class="wa-chat-header">
                    <div class="d-flex align-items-center gap-2">
                        @if($project->project_logo)
                            <img src="{{ asset($project->project_logo) }}" class="rounded-circle bg-white p-1" width="40" height="40" style="object-fit:contain;">
                        @else
                            <div class="rounded-circle bg-success d-flex align-items-center justify-content-center fw-bold text-white" style="width:40px; height:40px;">
                                {{ strtoupper(substr($project->project_name, 0, 2)) }}
                            </div>
                        @endif
                        <div>
                            <div class="fw-bold">{{ $project->project_name }} — Team Group</div>
                            <div style="font-size:11.5px; opacity:0.85;">
                                Protected Workspace • In-App Viewing Only • No Download / Screenshot
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-success-subtle text-success" style="font-size:11px;">
                            <i class="ri-shield-keyhole-line"></i> DLP Active
                        </span>
                    </div>
                </div>

                <div class="wa-messages" id="waMessagesBox">
                    @php
                        $lastDateLabel = null;
                        $authId = (int)Auth::id();
                    @endphp
                    @forelse($chatMessages as $cm)
                        @php
                            $dLabel = $cm->created_at ? ($cm->created_at->isToday() ? 'Today' : ($cm->created_at->isYesterday() ? 'Yesterday' : $cm->created_at->format('d M Y'))) : '';
                            $isMine = (int)$cm->sender_id === $authId;
                            $senderIsActive = !$cm->sender || $cm->sender->is_admin === 'ADM' || in_array((int)$cm->sender_id, $activeMemberIds, true) || (int)$project->auth_id === (int)$cm->sender_id;

                            // Compute initial WhatsApp tick state
                            $rcpts = $cm->receipts;
                            $tickState = 'sent';
                            if ($rcpts && $rcpts->count() > 0) {
                                $rCnt = $rcpts->whereNotNull('read_at')->count();
                                $dCnt = $rcpts->whereNotNull('delivered_at')->count();
                                if ($rCnt >= $rcpts->count()) $tickState = 'read';
                                elseif ($rCnt > 0 || $dCnt > 0) $tickState = 'delivered';
                            }
                            $isDeletedAll = (bool)$cm->deleted_for_everyone;
                            $hasAtt = !$isDeletedAll && !empty($cm->attachment);
                            $secureFileUrl = $hasAtt ? route('projects.chat.file', [$project->id, $cm->id]) : null;
                            $canDelEveryone = !$isDeletedAll && ($access['isAdmin'] || ($isMine && !$hasAtt));

                            $delLabel = '';
                            if ($isDeletedAll) {
                                $dt = $cm->deleted_at ? $cm->deleted_at->format('d M, h:i A') : '';
                                if ((int)$cm->deleted_by === $authId) {
                                    $delLabel = 'You deleted this message' . ($dt ? " ({$dt})" : '');
                                } elseif ($cm->deletedByUser && $cm->deletedByUser->is_admin === 'ADM') {
                                    $delLabel = "This message was removed by Admin ({$cm->deletedByUser->name})" . ($dt ? " • {$dt}" : '');
                                } else {
                                    $dName = $cm->deletedByUser->name ?? 'Sender';
                                    $delLabel = "This message was deleted by {$dName}" . ($dt ? " • {$dt}" : '');
                                }
                            }
                        @endphp
                        @if($dLabel && $dLabel !== $lastDateLabel)
                            <div class="wa-date-pill">{{ $dLabel }}</div>
                            @php $lastDateLabel = $dLabel; @endphp
                        @endif
                        <div class="wa-row {{ $isMine ? 'mine' : 'theirs' }}" data-msg-id="{{ $cm->id }}">
                            <div class="wa-bubble {{ $isDeletedAll ? 'fst-italic text-muted' : '' }}">
                                @if(!$isMine)
                                    <div class="wa-sender">
                                        <span>{{ $cm->sender->name ?? 'User #' . $cm->sender_id }}</span>
                                        <span class="badge bg-light text-muted border" style="font-size:9.5px; font-weight:500;">{{ optional($cm->sender?->role)->role_name ?? 'Member' }}</span>
                                        @if(!$senderIsActive)
                                            <span class="badge bg-secondary-subtle text-secondary" style="font-size:9.5px;">Previously Assigned</span>
                                        @endif
                                    </div>
                                @endif

                                <div class="wa-bubble-content">
                                @if($isDeletedAll)
                                    <div class="d-flex align-items-center gap-1 text-muted fst-italic small py-1">
                                        <i class="ri-forbid-line"></i>
                                        <span>{{ $delLabel }}</span>
                                    </div>
                                @else
                                    @if($hasAtt)
                                        <div class="mb-2">
                                            @if($cm->attachment_type === 'image')
                                                <div class="open-secure-doc" data-msg-id="{{ $cm->id }}" data-name="{{ $cm->attachment_name }}" style="cursor:pointer; position:relative; display:inline-block;">
                                                    <img src="{{ $secureFileUrl }}" alt="{{ $cm->attachment_name }}" class="rounded-3 img-fluid" style="max-height:220px; max-width:280px; object-fit:cover;" oncontextmenu="return false;" draggable="false">
                                                    <span class="badge bg-dark bg-opacity-75 position-absolute bottom-0 end-0 m-1" style="font-size:10px;"><i class="ri-zoom-in-line"></i> View</span>
                                                </div>
                                            @elseif($cm->attachment_type === 'video')
                                                <div class="open-secure-doc p-2 rounded-3 bg-dark text-white d-flex align-items-center gap-2" data-msg-id="{{ $cm->id }}" data-name="{{ $cm->attachment_name }}" style="cursor:pointer;">
                                                    <i class="ri-play-circle-fill fs-3 text-success"></i>
                                                    <div>
                                                        <div class="small fw-semibold">{{ $cm->attachment_name ?? 'Protected Video' }}</div>
                                                        <div style="font-size:10.5px; opacity:0.8;">Click to play inside viewer (No Download)</div>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="open-secure-doc d-flex align-items-center gap-2 p-2 rounded-3 bg-light border text-dark" data-msg-id="{{ $cm->id }}" data-name="{{ $cm->attachment_name }}" style="cursor:pointer;">
                                                    <i class="{{ $cm->attachment_type === 'pdf' ? 'ri-file-pdf-2-fill text-danger' : 'ri-file-word-2-fill text-primary' }} fs-4"></i>
                                                    <div>
                                                        <div class="small fw-semibold">{{ $cm->attachment_name ?? basename($cm->attachment) }}</div>
                                                        <div class="text-primary" style="font-size:10.5px;"><i class="ri-eye-line"></i> Open inside software (Protected • No Download)</div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @endif

                                    @if($cm->message)
                                        <div style="white-space: pre-wrap;">{{ $cm->message }}</div>
                                    @endif
                                @endif
                                </div>

                                <div class="wa-meta">
                                    <span>{{ $cm->created_at ? $cm->created_at->format('h:i A') : '' }}</span>
                                    @if($isMine && !$isDeletedAll)
                                        <span class="wa-tick-wrap" data-tick-for="{{ $cm->id }}">
                                            @if($tickState === 'read')
                                                <i class="ri-check-double-line wa-tick-read" style="font-size:14px;" title="Read by all"></i>
                                            @elseif($tickState === 'delivered')
                                                <i class="ri-check-double-line wa-tick-delivered" style="font-size:14px;" title="Delivered"></i>
                                            @else
                                                <i class="ri-check-line wa-tick-sent" style="font-size:14px;" title="Sent"></i>
                                            @endif
                                        </span>
                                    @endif
                                    <span class="wa-msg-actions">
                                        @if(!$isDeletedAll)
                                        <button type="button" class="wa-action-pill info-pill open-msg-info" data-msg-id="{{ $cm->id }}" title="Message Info (Delivered & Read Timings)">
                                            <i class="ri-information-line"></i>
                                        </button>
                                        @endif
                                        <button type="button" class="wa-action-pill del-pill delete-chat-msg"
                                            data-msg-id="{{ $cm->id }}"
                                            data-can-everyone="{{ $canDelEveryone ? '1' : '0' }}"
                                            data-has-file="{{ $hasAtt ? '1' : '0' }}"
                                            data-already-deleted="{{ $isDeletedAll ? '1' : '0' }}"
                                            title="Delete Message (Delete for Me / Delete for Everyone)">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center my-auto text-muted" id="waEmptyState">
                            <i class="ri-whatsapp-line display-4 text-success d-block mb-2"></i>
                            <div class="fw-semibold">Start Project Team Discussion</div>
                            <small>Only assigned project members &amp; admins can see this chat. Share messages, images, PDFs &amp; Docs securely inside the software!</small>
                        </div>
                    @endforelse
                </div>

                {{-- WHATSAPP COMPOSER BAR --}}
                <div class="wa-composer">
                    <div id="waFilePreviewChip" class="d-none align-items-center justify-content-between bg-white border rounded-3 px-3 py-1 mb-2 small">
                        <span class="text-truncate"><i class="ri-attachment-2 text-primary me-1"></i><strong id="waFileNameText"></strong></span>
                        <button type="button" class="btn btn-sm p-0 text-danger ms-2" id="waClearFileBtn"><i class="ri-close-circle-fill fs-5"></i></button>
                    </div>
                    <form id="waChatForm" enctype="multipart/form-data" class="d-flex align-items-end gap-2">
                        @csrf
                        <label for="waAttachmentInput" class="btn btn-light border rounded-circle d-flex align-items-center justify-content-center mb-0" style="width:42px; height:42px; cursor:pointer; flex-shrink:0;" title="Attach Image / PDF / Word Doc / Video">
                            <i class="ri-attachment-2 fs-5 text-secondary"></i>
                        </label>
                        <input type="file" name="attachment" id="waAttachmentInput" class="d-none">

                        <textarea name="message" id="waMessageInput" rows="1" class="form-control rounded-pill px-3 py-2"
                            placeholder="Type a message (Enter to send, Shift+Enter for new line)..."
                            style="resize:none; max-height:110px;"></textarea>

                        <button type="submit" class="wa-send-btn" id="waSendBtn" title="Send Message">
                            <i class="ri-send-plane-2-fill"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- IN-APP DOCUMENT / PDF / IMAGE VIEWER MODAL --}}
    <div class="modal fade" id="secureViewerModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius:16px; overflow:hidden; background:#ffffff;">
                <div class="modal-header bg-white border-bottom py-2.5 px-4">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center shadow-sm" style="width:36px; height:36px;">
                            <i class="ri-file-text-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="modal-title mb-0 fw-bold text-dark" id="svTitle">Document Viewer</h6>
                            <small class="text-muted" style="font-size:11.5px;">Click Download to save this file</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 ms-auto">
                        <div id="svPdfControls" class="d-none align-items-center gap-1">
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0" id="svZoomOut"><i class="ri-zoom-out-line"></i></button>
                            <span class="small px-1 text-muted" id="svPageInfo">PDF</span>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0" id="svZoomIn"><i class="ri-zoom-in-line"></i></button>
                        </div>
                        <a id="svWorkspaceDownloadBtn" href="#" class="btn btn-sm btn-primary py-1 px-3 fw-semibold shadow-sm d-inline-flex align-items-center gap-1" download>
                            <i class="ri-download-2-line"></i> Download
                        </a>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                </div>
                <div class="modal-body p-0 position-relative" style="background:#f8fafc;">
                    <div class="secure-viewer-stage" id="svStage" style="background:#f8fafc; min-height:480px; max-height:78vh; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:20px;">
                        <div class="text-muted py-5"><div class="spinner-border spinner-border-sm me-2 text-primary"></div>Loading document...</div>
                    </div>
                    <div class="secure-watermark-layer d-none" id="svWatermarkLayer"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- WHATSAPP-STYLE MESSAGE INFO MODAL (DELIVERED TO + READ BY TIMINGS) --}}
    <div class="modal fade" id="waMsgInfoModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:14px; overflow:hidden;">
                <div class="modal-header text-white py-3" style="background:#075E54;">
                    <h6 class="modal-title fw-bold mb-0"><i class="ri-information-line me-1"></i> Message Info</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="waMsgInfoBody" style="max-height:70vh; overflow-y:auto;">
                    <div class="text-center py-4 text-muted">Loading message delivery &amp; read timings...</div>
                </div>
            </div>
        </div>
    </div>

    {{-- WHATSAPP-STYLE DELETE CHOICE MODAL (DELETE FOR ME / DELETE FOR EVERYONE) --}}
    <div class="modal fade" id="waDeleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content" style="border-radius:14px; overflow:hidden;">
                <div class="modal-header py-2 px-3 bg-light">
                    <h6 class="modal-title fw-bold mb-0"><i class="ri-delete-bin-line text-danger me-1"></i> Delete Message?</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3">
                    <p class="small text-muted mb-3" id="waDeleteHint">Choose how you want to delete this message:</p>
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-danger btn-sm fw-semibold" id="waConfirmDeleteEveryone">
                            <i class="ri-forbid-line me-1"></i> Delete for Everyone
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm fw-semibold" id="waConfirmDeleteMe">
                            <i class="ri-eye-off-line me-1"></i> Delete for Me
                        </button>
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- =====================================================================
         TAB E: TEAM PERFORMANCE ON THIS PROJECT (ACTIVE + FORMER CONTRIBUTORS)
    ===================================================================== --}}
    <div class="tab-pane fade {{ $activeTab === 'team' ? 'show active' : '' }}" id="tab-team">
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Employee Performance Breakdown (Active & Past Contributors)</h5>
                <small class="text-muted">All working & performance of previously assigned employees is preserved permanently even after reassignment.</small>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Employee</th>
                                <th>Assignment Status & Tenure</th>
                                <th>Role / Dept</th>
                                <th>Assigned</th>
                                <th>Completed</th>
                                <th>On-Time</th>
                                <th>Deadline Crossed</th>
                                <th>Rejections</th>
                                <th>Uploads</th>
                                <th>Performance Score</th>
                                <th>Profile</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($teamPerformance as $tp)
                                <tr class="{{ empty($tp['is_active_member']) ? 'table-light' : '' }}">
                                    <td class="fw-semibold">{{ $tp['user']->name }}</td>
                                    <td>
                                        @if(!empty($tp['is_active_member']))
                                            <span class="badge bg-success">Active Member</span>
                                            @if(!empty($tp['assigned_at']))
                                                <div class="text-muted" style="font-size:11px;">Since {{ \Carbon\Carbon::parse($tp['assigned_at'])->format('d M Y') }}</div>
                                            @endif
                                        @else
                                            <span class="badge bg-secondary">Previously Assigned</span>
                                            <div class="text-muted" style="font-size:11px;">
                                                @if(!empty($tp['assigned_at'])){{ \Carbon\Carbon::parse($tp['assigned_at'])->format('d M Y') }} → @endif
                                                {{ !empty($tp['unassigned_at']) ? \Carbon\Carbon::parse($tp['unassigned_at'])->format('d M Y') : 'Removed' }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ optional($tp['user']->role)->role_name ?? 'Employee' }}</small>
                                        <div class="text-muted" style="font-size:11px;">{{ optional($tp['user']->department)->dept_name ?? '' }}</div>
                                    </td>
                                    <td><span class="badge bg-light text-dark border">{{ $tp['assigned'] }}</span></td>
                                    <td><span class="badge bg-success-subtle text-success">{{ $tp['completed'] }}</span></td>
                                    <td><span class="badge bg-primary-subtle text-primary">{{ $tp['on_time'] }}</span></td>
                                    <td>
                                        @if($tp['deadline_crossed'] > 0)
                                            <span class="badge bg-danger">{{ $tp['deadline_crossed'] }} ({{ $tp['late'] }} late / {{ $tp['overdue'] }} overdue)</span>
                                        @else
                                            <span class="badge bg-success-subtle text-success">0</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $tp['rejections'] > 0 ? 'danger-subtle text-danger' : 'light text-dark' }}">{{ $tp['rejections'] }}</span>
                                    </td>
                                    <td>{{ $tp['uploads'] }}</td>
                                    <td style="min-width:150px;">
                                        <div class="d-flex justify-content-between small mb-1">
                                            <strong class="text-{{ $tp['badge_color'] }}">{{ $tp['score'] }}%</strong>
                                            <span class="badge bg-{{ $tp['badge_color'] }}">{{ $tp['grade'] }}</span>
                                        </div>
                                        <div class="progress" style="height:6px;">
                                            <div class="progress-bar bg-{{ $tp['badge_color'] }}" style="width:{{ $tp['score'] }}%"></div>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('employees.show', $tp['user']->id) }}#performance" class="btn btn-sm btn-outline-primary">
                                            <i class="ri-bar-chart-line me-1"></i> Full Report
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center py-4 text-muted">No team members assigned to this project yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- =====================================================================
         TAB F: LINKED TASKS (AUTO-SYNCED)
    ===================================================================== --}}
    <div class="tab-pane fade {{ $activeTab === 'tasks' ? 'show active' : '' }}" id="tab-tasks">
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <div>
                    <h5 class="mb-0 fw-bold">All Tasks Linked to This Project</h5>
                    <small class="text-muted">Updating task status in Task Module or Kanban Board automatically updates this Project Workspace & Performance!</small>
                </div>
                <a href="{{ route('tasks.index') }}" class="btn btn-outline-primary btn-sm">Open Task Module</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Source</th>
                                <th>Assigned To</th>
                                <th>From — Due Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($projectTasks as $t)
                                @php
                                    $tOverdue = !in_array($t->status, ['Complete', 'Closed']) && $t->to_date && \Carbon\Carbon::parse($t->to_date)->lt(\Carbon\Carbon::today());
                                @endphp
                                <tr class="{{ $tOverdue ? 'table-warning' : '' }}">
                                    <td>#{{ $t->id }}</td>
                                    <td class="fw-semibold">{{ $t->title }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border text-uppercase">{{ $t->source_type ? str_replace('_', ' ', $t->source_type) : 'Manual Task' }}</span>
                                    </td>
                                    <td>{{ $t->assignee->name ?? '-' }}</td>
                                    <td>
                                        {{ $t->from_date ? \Carbon\Carbon::parse($t->from_date)->format('d M Y') : '-' }} —
                                        <strong class="{{ $tOverdue ? 'text-danger' : '' }}">{{ $t->to_date ? \Carbon\Carbon::parse($t->to_date)->format('d M Y') : '-' }}</strong>
                                        @if($tOverdue) <span class="badge bg-danger ms-1">Overdue</span> @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ in_array($t->status, ['Complete', 'Closed']) ? 'success' : ($t->status === 'In Progress' ? 'primary' : 'warning text-dark') }}">
                                            {{ $t->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('tasks.show', $t->id) }}" class="btn btn-sm btn-info"><i class="ri-eye-line"></i> View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">No tasks linked yet. Assign any deliverable or module to automatically create tasks!</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- =====================================================================
         TAB CREDENTIALS: CENTRALIZED PROJECT CREDENTIALS VAULT (ENCRYPTED)
    ===================================================================== --}}
    @if($access['canViewCredentials'])
    @php
        $credTypes = \App\Models\ProjectCredential::TYPES;
        $credHistoriesMap = [];
        foreach ($credentials as $credItem) {
            $credHistoriesMap[$credItem->id] = $credItem->histories->map(function ($h) {
                return [
                    'action'       => $h->action,
                    'actor'        => $h->actor->name ?? ('User #' . $h->changed_by),
                    'time'         => $h->created_at ? $h->created_at->format('d M Y, h:i A') : '-',
                    'old_username' => $h->old_username,
                    'new_username' => $h->new_username,
                    'old_password' => $h->plain_old_password,
                    'new_password' => $h->plain_new_password,
                    'old_url'      => $h->old_login_url,
                    'new_url'      => $h->new_login_url,
                    'reason'       => $h->change_reason ?? '-',
                ];
            })->values()->all();
        }
    @endphp
    <div class="tab-pane fade {{ $activeTab === 'credentials' ? 'show active' : '' }}" id="tab-credentials">
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="mb-0 fw-bold">
                        <i class="ri-shield-keyhole-fill text-warning me-1"></i> Centralized Project Credentials Vault
                    </h5>
                    <small class="text-muted">
                        Encrypted storage for Mobile App, Website User/Admin, Software/Server, Instagram &amp; Facebook pages.
                        Visible only to <strong>Admin</strong> &amp; roles with <strong>Project Full Info / Credentials View</strong> permission.
                    </small>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <select id="credTypeFilter" class="form-select form-select-sm" style="width: 210px;">
                        <option value="all">All Categories ({{ $credentials->count() }})</option>
                        @foreach($credTypes as $tKey => $tLabel)
                            <option value="{{ $tKey }}">{{ $tLabel }} ({{ $credentials->where('credential_type', $tKey)->count() }})</option>
                        @endforeach
                    </select>
                    <input type="text" id="credSearchInput" class="form-control form-control-sm" style="width: 190px;" placeholder="Search title / user...">
                    @if($access['canAddCredentials'])
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addCredentialModal">
                        <i class="ri-add-line me-1"></i> Add Credential
                    </button>
                    @endif
                </div>
            </div>

            <div class="card-body">
                @if($credentials->count() > 0)
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @foreach($credTypes as $tKey => $tLabel)
                            @php $cnt = $credentials->where('credential_type', $tKey)->count(); @endphp
                            @if($cnt > 0)
                                <button type="button" class="btn btn-sm btn-light border cred-quick-pill" data-type="{{ $tKey }}">
                                    {{ $tLabel }} <span class="badge bg-primary ms-1">{{ $cnt }}</span>
                                </button>
                            @endif
                        @endforeach
                        <button type="button" class="btn btn-sm btn-outline-secondary cred-quick-pill" data-type="all">
                            Show All
                        </button>
                    </div>
                @endif

                <div class="table-responsive dlp-protected" oncontextmenu="return false;">
                    <table class="table table-bordered table-hover align-middle" id="credentialsTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width:45px;">#</th>
                                <th style="width:165px;">Category</th>
                                <th>Title &amp; Login URL</th>
                                <th>Username / Email / Page ID</th>
                                <th style="min-width:210px;">Password (Encrypted)</th>
                                <th>Notes &amp; Updated</th>
                                <th style="width:140px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($credentials as $idx => $cred)
                                @php $plainPass = $cred->plain_password; @endphp
                                <tr class="cred-row" data-type="{{ $cred->credential_type }}" data-search="{{ strtolower($cred->title . ' ' . ($cred->username ?? '') . ' ' . ($cred->login_url ?? '') . ' ' . ($cred->notes ?? '') . ' ' . $cred->type_label) }}">
                                    <td>{{ $idx + 1 }}</td>
                                    <td>
                                        <span class="badge {{ $cred->type_badge_class }} px-2 py-1">
                                            {{ $cred->type_label }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $cred->title }}</div>
                                        @if($cred->login_url)
                                            @php
                                                $hrefUrl = preg_match('/^https?:\/\//i', $cred->login_url) ? $cred->login_url : 'https://' . $cred->login_url;
                                            @endphp
                                            <a href="{{ $hrefUrl }}" target="_blank" rel="noopener noreferrer" class="small text-primary text-decoration-none d-inline-block text-truncate" style="max-width:230px;" title="{{ $cred->login_url }}">
                                                <i class="ri-external-link-line me-1"></i>{{ $cred->login_url }}
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        @if($cred->username)
                                            <div class="d-flex align-items-center justify-content-between gap-2">
                                                <code class="text-dark fw-semibold" style="font-size:12.5px;">{{ $cred->username }}</code>
                                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1 copy-secret-btn" data-copy="{{ $cred->username }}" title="Copy Username">
                                                    <i class="ri-file-copy-line"></i>
                                                </button>
                                            </div>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center justify-content-between gap-1 bg-light rounded px-2 py-1 border">
                                            <code class="cred-secret-display text-dark fw-semibold" data-secret="{{ $plainPass }}" data-visible="0" style="font-size:12.5px; letter-spacing:1px;">••••••••••••</code>
                                            <div class="d-flex align-items-center gap-1">
                                                <button type="button" class="btn btn-sm btn-link text-primary p-0 px-1 toggle-secret-btn" title="Show / Hide Password">
                                                    <i class="ri-eye-line"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-link text-secondary p-0 px-1 copy-secret-btn" data-copy="{{ $plainPass }}" title="Copy Password">
                                                    <i class="ri-file-copy-line"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($cred->notes)
                                            <div class="small text-dark mb-1" style="max-width:220px; white-space:pre-line;">{{ $cred->notes }}</div>
                                        @endif
                                        <div class="text-muted" style="font-size:11px;">
                                            <i class="ri-user-line"></i> {{ $cred->updater->name ?? $cred->creator->name ?? 'System' }}
                                            • {{ $cred->updated_at ? $cred->updated_at->format('d M Y, h:i A') : '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-1 flex-wrap">
                                            @if($access['canViewCredentialHistory'])
                                            <button type="button"
                                                class="btn btn-sm btn-outline-info py-1 px-2 cred-history-btn"
                                                data-id="{{ $cred->id }}"
                                                data-title="{{ $cred->title }}"
                                                data-type-label="{{ $cred->type_label }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#credHistoryModal"
                                                title="Password Change History ({{ $cred->histories->count() }})">
                                                <i class="ri-history-line"></i>
                                                <span class="badge bg-info text-dark ms-1" style="font-size:10px;">{{ $cred->histories->count() }}</span>
                                            </button>
                                            @endif

                                            @if($access['canEditCredentials'])
                                            <button type="button"
                                                class="btn btn-sm btn-outline-primary py-1 px-2 edit-cred-btn"
                                                data-id="{{ $cred->id }}"
                                                data-type="{{ $cred->credential_type }}"
                                                data-title="{{ $cred->title }}"
                                                data-url="{{ $cred->login_url }}"
                                                data-username="{{ $cred->username }}"
                                                data-notes="{{ $cred->notes }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editCredentialModal"
                                                title="Edit / Update Password">
                                                <i class="ri-pencil-line"></i>
                                            </button>
                                            @endif

                                            @if($access['canDeleteCredentials'])
                                            <form action="{{ route('projects.credentials.destroy', [$project->id, $cred->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove this credential from the active vault? (Audit history will remain preserved in Project History)');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2" title="Delete Credential">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr id="credEmptyRow">
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="ri-shield-keyhole-line fs-2 d-block mb-1 text-warning"></i>
                                        No credentials added for this project yet.
                                        @if($access['canAddCredentials'])
                                            Click <strong>Add Credential</strong> to store Mobile App, Website, Server, Instagram or Facebook logins securely.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif

    

    

    {{-- =====================================================================
         TAB G: PROJECT ASSIGNMENT HISTORY & PASSWORD CHANGE AUDIT HISTORY
    ===================================================================== --}}
    @if($access['canViewHistory'] || $access['canViewCredentialHistory'])
    @php
        $teamPerfByUser = collect($teamPerformance)->keyBy(fn($row) => $row['user']->id);
    @endphp
    <div class="tab-pane fade {{ $activeTab === 'history' ? 'show active' : '' }}" id="tab-history">
        @if($access['canViewHistory'])
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="ri-history-line text-primary me-1"></i> Complete Project Assignment &amp; Reassignment History</h5>
                <small class="text-muted">Full audit log of who was assigned, when they were removed/reassigned, duration worked, and their preserved work &amp; performance on this project.</small>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Employee</th>
                                <th>Status</th>
                                <th>Assigned On / By</th>
                                <th>Unassigned On / By</th>
                                <th>Duration</th>
                                <th>Work Contributed &amp; Score</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($memberHistories as $idx => $hist)
                                @php $uPerf = $teamPerfByUser->get($hist->user_id); @endphp
                                <tr class="{{ $hist->status === 'unassigned' ? 'table-light' : '' }}">
                                    <td>{{ $idx + 1 }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $hist->user->name ?? 'User #' . $hist->user_id }}</div>
                                        <small class="text-muted">{{ optional($hist->user?->role)->role_name ?? 'Employee' }}</small>
                                    </td>
                                    <td>
                                        @if($hist->status === 'active')
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Unassigned (Access Revoked)</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>{{ $hist->assigned_at ? $hist->assigned_at->format('d M Y, h:i A') : '-' }}</div>
                                        <small class="text-muted">By: {{ $hist->assignedByUser->name ?? 'System' }}</small>
                                    </td>
                                    <td>
                                        @if($hist->unassigned_at)
                                            <div class="text-danger">{{ $hist->unassigned_at->format('d M Y, h:i A') }}</div>
                                            <small class="text-muted">By: {{ $hist->unassignedByUser->name ?? 'System' }}</small>
                                        @else
                                            <span class="badge bg-success-subtle text-success">Currently Working</span>
                                        @endif
                                    </td>
                                    <td><span class="badge bg-light text-dark border">{{ $hist->duration_label }}</span></td>
                                    <td>
                                        @if($uPerf)
                                            <div class="small">
                                                Done: <strong>{{ $uPerf['completed'] }}/{{ $uPerf['assigned'] }}</strong> •
                                                Uploads: <strong>{{ $uPerf['uploads'] }}</strong>
                                            </div>
                                            <span class="badge bg-{{ $uPerf['badge_color'] }} mt-1">
                                                Performance: {{ $uPerf['score'] }}% ({{ $uPerf['grade'] }})
                                            </span>
                                        @else
                                            <span class="text-muted small">No items logged</span>
                                        @endif
                                    </td>
                                    <td><small class="text-muted">{{ $hist->remarks ?? '-' }}</small></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">No assignment history recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        @if($access['canViewCredentialHistory'])
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="mb-0 fw-bold">
                        <i class="ri-key-2-line text-warning me-1"></i> Credential &amp; Password Change Audit History
                    </h5>
                    <small class="text-muted">
                        Immutable audit trail of every password creation, rotation, edit, or deletion — including <strong>Old Password vs New Password</strong>, who changed it, and exact date/time.
                    </small>
                </div>
                <span class="badge bg-warning-subtle text-dark border">{{ $credentialHistories->count() }} Audit Records</span>
            </div>
            <div class="card-body">
                <div class="table-responsive dlp-protected" oncontextmenu="return false;">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width:45px;">#</th>
                                <th>Credential &amp; Category</th>
                                <th style="width:100px;">Action</th>
                                <th>Changed By &amp; Time</th>
                                <th>Old → New Username</th>
                                <th style="min-width:250px;">Old Password → New Password</th>
                                <th>Reason / Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($credentialHistories as $hIdx => $cHist)
                                @php
                                    $oldP = $cHist->plain_old_password;
                                    $newP = $cHist->plain_new_password;
                                    $actBadge = $cHist->action === 'created'
                                        ? 'bg-success'
                                        : ($cHist->action === 'deleted' ? 'bg-danger' : 'bg-primary');
                                    $typeText = \App\Models\ProjectCredential::TYPES[$cHist->credential_type ?? 'other'] ?? ucfirst(str_replace('_', ' ', $cHist->credential_type ?? 'other'));
                                @endphp
                                <tr>
                                    <td>{{ $hIdx + 1 }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $cHist->credential_title }}</div>
                                        <span class="badge bg-light text-dark border" style="font-size:10.5px;">{{ $typeText }}</span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $actBadge }} text-uppercase">{{ $cHist->action }}</span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold small">{{ $cHist->actor->name ?? ('User #' . $cHist->changed_by) }}</div>
                                        <small class="text-muted">{{ $cHist->created_at ? $cHist->created_at->format('d M Y, h:i A') : '-' }}</small>
                                    </td>
                                    <td class="small">
                                        @if($cHist->old_username !== $cHist->new_username)
                                            <div class="text-muted">Old: <code>{{ $cHist->old_username ?: '-' }}</code></div>
                                            <div class="text-success">New: <code>{{ $cHist->new_username ?: '-' }}</code></div>
                                        @else
                                            <code>{{ $cHist->new_username ?: ($cHist->old_username ?: '-') }}</code>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column gap-1">
                                            @if($oldP !== '')
                                                <div class="d-flex align-items-center justify-content-between gap-1 bg-danger-subtle rounded px-2 py-1">
                                                    <span class="small text-danger fw-semibold">Old:</span>
                                                    <code class="cred-secret-display text-dark flex-grow-1" data-secret="{{ $oldP }}" data-visible="0" style="font-size:12px;">••••••••</code>
                                                    <button type="button" class="btn btn-sm btn-link text-danger p-0 px-1 toggle-secret-btn" title="Show / Hide Old Password"><i class="ri-eye-line"></i></button>
                                                    <button type="button" class="btn btn-sm btn-link text-secondary p-0 px-1 copy-secret-btn" data-copy="{{ $oldP }}" title="Copy Old Password"><i class="ri-file-copy-line"></i></button>
                                                </div>
                                            @endif
                                            @if($newP !== '')
                                                <div class="d-flex align-items-center justify-content-between gap-1 bg-success-subtle rounded px-2 py-1">
                                                    <span class="small text-success fw-semibold">New:</span>
                                                    <code class="cred-secret-display text-dark flex-grow-1" data-secret="{{ $newP }}" data-visible="0" style="font-size:12px;">••••••••</code>
                                                    <button type="button" class="btn btn-sm btn-link text-success p-0 px-1 toggle-secret-btn" title="Show / Hide New Password"><i class="ri-eye-line"></i></button>
                                                    <button type="button" class="btn btn-sm btn-link text-secondary p-0 px-1 copy-secret-btn" data-copy="{{ $newP }}" title="Copy New Password"><i class="ri-file-copy-line"></i></button>
                                                </div>
                                            @elseif($cHist->action === 'deleted')
                                                <span class="badge bg-danger-subtle text-danger">Deleted from active vault</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td><small class="text-muted">{{ $cHist->change_reason ?? '-' }}</small></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">No credential / password changes recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
    @endif

    {{-- =====================================================================
         TAB MEETINGS: PROJECT MEETING MOMENTS (MOM) — CLIENT VS EMPLOYEE DISCUSSIONS
    ===================================================================== --}}
    @if($access['canViewMeetings'])
    <div class="tab-pane fade {{ $activeTab === 'meetings' ? 'show active' : '' }}" id="tab-meetings">
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="mb-0 fw-bold">
                        <i class="ri-calendar-check-line text-info me-1"></i> Project Meeting Moments (MOM)
                    </h5>
                    <small class="text-muted">
                        @if($access['isClient'])
                            Summary of scheduled Client meetings &amp; discussed Moments (MOM) shared with you.
                        @else
                            Complete log of <strong>Client Discussions</strong> &amp; <strong>Employee-to-Employee Discussions</strong> linked to this project.
                        @endif
                    </small>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    @if(!$access['isClient'])
                    <select id="wsMomTypeFilter" class="form-select form-select-sm" style="width:205px;">
                        <option value="all">All Discussions ({{ $projectMeetings->count() }})</option>
                        <option value="client_discussion">🤝 Client Discussions ({{ $projectMeetings->where('discussion_type', 'client_discussion')->count() }})</option>
                        <option value="employee_discussion">👥 Employee Discussions ({{ $projectMeetings->where('discussion_type', 'employee_discussion')->count() }})</option>
                        <option value="general">General ({{ $projectMeetings->where('discussion_type', 'general')->count() }})</option>
                    </select>
                    @endif
                    @if($access['canManageMeetings'])
                    <a href="{{ route('meetings.create', ['project_id' => $project->id]) }}" class="btn btn-primary btn-sm">
                        <i class="ri-calendar-event-line me-1"></i> Schedule Project Meeting
                    </a>
                    @endif
                </div>
            </div>
            <div class="card-body">
                @forelse($projectMeetings as $pm)
                    <div class="border rounded-3 p-3 mb-3 bg-light-subtle ws-mom-card" data-disc-type="{{ $pm->discussion_type ?? 'general' }}">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <span class="badge {{ $pm->discussion_badge_class }}">
                                        @if($pm->discussion_type === 'client_discussion')
                                            🤝 Client Discussion
                                        @elseif($pm->discussion_type === 'employee_discussion')
                                            👥 Employee-to-Employee Discussion
                                        @else
                                            General Meeting
                                        @endif
                                    </span>
                                    @php
                                        $mst = strtolower($pm->meeting_status ?? 'pending');
                                        $mstCls = $mst === 'completed' ? 'bg-success' : ($mst === 'cancel' ? 'bg-danger' : 'bg-warning text-dark');
                                    @endphp
                                    <span class="badge {{ $mstCls }}">{{ ucfirst(str_replace('_', ' ', $mst)) }}</span>
                                    @if($pm->visible_to_client && !$access['isClient'])
                                        <span class="badge bg-info-subtle text-info border">Client Visible</span>
                                    @endif
                                </div>
                                <h6 class="fw-bold mb-1">{{ $pm->title }}</h6>
                                <div class="small text-muted">
                                    <i class="ri-calendar-line me-1"></i>{{ $pm->event_date ? \Carbon\Carbon::parse($pm->event_date)->format('d M Y') : '-' }}
                                    • <i class="ri-time-line me-1"></i>{{ $pm->start_time ? \Carbon\Carbon::parse($pm->start_time)->format('h:i A') : '' }} - {{ $pm->end_time ? \Carbon\Carbon::parse($pm->end_time)->format('h:i A') : '' }}
                                    @if($pm->location)
                                        • <i class="ri-map-pin-line me-1"></i>{{ $pm->location }}
                                    @endif
                                </div>
                                <div class="small text-muted mt-1">
                                    <i class="ri-group-line me-1"></i><strong>Participants:</strong> {{ $pm->attendees->pluck('name')->implode(', ') ?: 'Not listed' }}
                                </div>
                            </div>

                            @if($access['canManageMeetings'])
                            <button type="button"
                                class="btn btn-sm btn-outline-primary ws-open-mom-btn"
                                data-id="{{ $pm->id }}"
                                data-title="{{ $pm->title }}"
                                data-discussion="{{ $pm->discussion_type ?? 'employee_discussion' }}"
                                data-minutes="{{ $pm->meeting_minutes ?? '' }}"
                                data-actions="{{ $pm->action_items ?? '' }}"
                                data-visible="{{ $pm->visible_to_client ? 1 : 0 }}"
                                data-status="{{ $pm->meeting_status ?? 'pending' }}"
                                data-bs-toggle="modal"
                                data-bs-target="#wsMomModal">
                                <i class="ri-edit-box-line me-1"></i> {{ $pm->meeting_minutes ? 'Edit MOM' : 'Add Meeting Moments' }}
                            </button>
                            @endif
                        </div>

                        @if($pm->meeting_minutes)
                            <div class="bg-white p-3 rounded border mt-2">
                                <div class="small fw-bold text-primary text-uppercase mb-1" style="font-size:11px;">
                                    <i class="ri-file-text-line me-1"></i> What Was Discussed (Meeting Moments)
                                </div>
                                <div class="small text-dark" style="white-space:pre-line;">{{ $pm->meeting_minutes }}</div>

                                @if($pm->action_items)
                                    <div class="mt-3 pt-2 border-top">
                                        <div class="small fw-bold text-success text-uppercase mb-1" style="font-size:11px;">
                                            <i class="ri-checkbox-multiple-line me-1"></i> Action Items &amp; Decisions
                                        </div>
                                        <div class="small text-dark" style="white-space:pre-line;">{{ $pm->action_items }}</div>
                                    </div>
                                @endif

                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2 pt-2 border-top small text-muted">
                                    <span>
                                        Updated by <strong>{{ $pm->minutesAuthor->name ?? $pm->auth->name ?? 'System' }}</strong>
                                        @if($pm->minutes_updated_at) • {{ $pm->minutes_updated_at->format('d M Y, h:i A') }} @endif
                                    </span>
                                    @if($pm->minutes_attachment)
                                        <a href="{{ asset($pm->minutes_attachment) }}" target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2">
                                            <i class="ri-attachment-2 me-1"></i> {{ $pm->minutes_attachment_name ?: 'View MOM File' }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="alert alert-light border small text-muted mb-0 mt-2 py-2">
                                <i class="ri-information-line me-1"></i> Meeting Moments (MOM) have not been recorded yet.
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <i class="ri-calendar-todo-line fs-1 d-block mb-2 opacity-50"></i>
                        <div class="fw-semibold">No project meetings logged yet.</div>
                        @if($access['canManageMeetings'])
                            <small>Schedule a Client or Team meeting from the Calendar and link it to this project to see Meeting Moments here.</small>
                        @endif
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    @endif

    {{-- =====================================================================
         TAB CLIENT CHAT: DEDICATED CLIENT PROJECT CHAT + FORWARD TO TEAM GROUP
    ===================================================================== --}}
    @if($access['canAccessClientChat'])
    <div class="tab-pane fade {{ $activeTab === 'client_chat' ? 'show active' : '' }}" id="tab-client-chat">
        <div class="row g-3">
            @if($access['canManageClientChatMembers'])
            <div class="col-12">
                <div class="card border-0 shadow-sm" style="border-radius:12px;">
                    <div class="card-body py-2 px-3">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 fs-6">
                                    <i class="ri-shield-user-line"></i>
                                </span>
                                <div>
                                    <strong class="text-dark small">Client Chat Staff Access:</strong>
                                    <span class="text-muted small ms-1">
                                        Only Client, Admin &amp; <strong>{{ count($clientChatMemberIds ?? []) }} selected team member(s)</strong> can access this channel.
                                    </span>
                                </div>
                            </div>
                            <div>
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#clientChatAccessBox" aria-expanded="false">
                                    <i class="ri-user-settings-line me-1"></i> Manage Authorized Staff ({{ count($clientChatMemberIds ?? []) }}) <i class="ri-arrow-down-s-line"></i>
                                </button>
                            </div>
                        </div>

                        <div class="collapse mt-3 pt-3 border-top" id="clientChatAccessBox">
                            <form action="{{ route('projects.client-chat-members.update', $project->id) }}" method="POST">
                                @csrf
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-9 col-12">
                                        <label class="form-label small fw-semibold text-secondary mb-1">Select employees allowed to chat with Client:</label>
                                        <select name="client_chat_member_ids[]" class="form-select form-select-sm" multiple style="min-width:240px; max-height:120px;">
                                            @foreach($employees as $empOpt)
                                                <option value="{{ $empOpt->id }}" {{ in_array((int)$empOpt->id, $clientChatMemberIds ?? [], true) ? 'selected' : '' }}>
                                                    {{ $empOpt->name }} ({{ optional($empOpt->role)->role_name ?? 'EMP' }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="form-text" style="font-size:11px;">Hold Ctrl (Windows) or Cmd (Mac) to select multiple team members.</div>
                                    </div>
                                    <div class="col-md-3 col-12 text-md-end">
                                        <button type="submit" class="btn btn-sm btn-primary w-100">
                                            <i class="ri-save-line me-1"></i> Save Access Permissions
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <div class="col-12">
                <div class="wa-wrapper dlp-protected" id="wsClientChatArea" oncontextmenu="return false;" ondragstart="return false;" style="height:600px;">
                    <div class="wa-main w-100">
                        <div class="wa-header" style="background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-white text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm" style="width:38px; height:38px;">
                                    <i class="ri-customer-service-2-fill fs-5"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-white fs-6 mb-0">{{ $project->project_name }} — 🤝 Client Chat</div>
                                    <div style="font-size:11.5px; color:rgba(255,255,255,0.88);">
                                        Client: <strong class="text-white">{{ $project->client->name ?? 'Project Client' }}</strong> • Private Channel (Admin &amp; Authorized Staff Only)
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                @if($access['canForwardClientChat'])
                                <span class="badge bg-warning text-dark px-2 py-1" title="Click ↪ on any message to Forward to Employee Team Group" style="font-size:11px; font-weight:600; cursor:default;">
                                    <i class="ri-share-forward-line me-1"></i> Forward ↪ Enabled
                                </span>
                                @endif
                                <a href="{{ route('project-chats.index', ['project_id' => $project->id, 'channel' => 'client']) }}" class="btn btn-sm btn-outline-light d-inline-flex align-items-center">
                                    <i class="ri-external-link-line me-1"></i> Open in Chat Hub
                                </a>
                            </div>
                        </div>

                        <div class="wa-messages" id="wsClientMessagesBox">
                            <div class="text-center text-muted my-auto py-4 small">Loading Client Chat...</div>
                        </div>

                        <div class="wa-composer" style="background:#f0f2f5; padding:10px 16px; border-top:1px solid #d1d7db; border-bottom-left-radius:14px; border-bottom-right-radius:14px;">
                            <div id="wsClientFileChip" class="px-3 py-1 bg-white border rounded mb-2 d-none align-items-center justify-content-between small">
                                <span class="text-primary fw-semibold text-truncate"><i class="ri-attachment-2 me-1"></i> <span id="wsClientFileName"></span></span>
                                <button type="button" class="btn btn-sm btn-link text-danger p-0" id="wsClientClearFile"><i class="ri-close-circle-fill fs-5"></i></button>
                            </div>
                            <form id="wsClientChatForm" enctype="multipart/form-data" class="d-flex align-items-center gap-2 mb-0">
                                @csrf
                                <input type="hidden" name="channel" value="client">
                                <label for="wsClientAttachInput" class="btn btn-light border rounded-circle d-flex align-items-center justify-content-center mb-0 flex-shrink-0" style="width:42px; height:42px; cursor:pointer;" title="Attach File">
                                    <i class="ri-attachment-2 fs-5 text-secondary"></i>
                                </label>
                                <input type="file" name="attachment" id="wsClientAttachInput" class="d-none" accept=".jpg,.jpeg,.png,.gif,.webp,.svg,.mp4,.mov,.avi,.webm,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.csv,.txt,.zip,.rar,.psd,.ai">
                                <textarea name="message" id="wsClientMessageInput" class="form-control rounded-pill px-3 py-2" rows="1" placeholder="Message {{ $project->client->name ?? 'Client' }} directly... (Enter to send, Shift+Enter for new line)" style="resize:none; max-height:100px; font-size:13.5px;"></textarea>
                                <button type="submit" class="wa-send-btn flex-shrink-0" id="wsClientSendBtn" style="background:#2563eb;" title="Send to Client Chat">
                                    <i class="ri-send-plane-2-fill"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

</div>

{{-- =====================================================================
     MODALS: DIGITAL MARKETING PLANS
===================================================================== --}}
@if($category === 'digital_marketing')
<div class="modal fade" id="addPlanModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('projects.plans.store', $project->id) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add Monthly / Weekly Marketing Plan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-4">
                    <label class="form-label">Plan Type <span class="text-danger">*</span></label>
                    <select name="plan_period_type" class="form-select" required>
                        <option value="monthly">Monthly Plan</option>
                        <option value="weekly">Weekly Plan</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Period Label <span class="text-danger">*</span></label>
                    <input type="text" name="period_label" class="form-control" placeholder="e.g., November 2026 or Week 1 (Nov 1 - Nov 7)" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Start Date <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">End Date <span class="text-danger">*</span></label>
                    <input type="date" name="end_date" class="form-control" value="{{ date('Y-m-t') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Target Videos</label>
                    <input type="number" name="target_videos" class="form-control" min="0" value="0">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Target Posters</label>
                    <input type="number" name="target_posters" class="form-control" min="0" value="0">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Target Reels</label>
                    <input type="number" name="target_reels" class="form-control" min="0" value="0">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Target Other</label>
                    <input type="number" name="target_other" class="form-control" min="0" value="0">
                </div>
                <div class="col-12">
                    <label class="form-label">Campaign Notes / Strategy</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Optional campaign details..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Plan</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="editPlanModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="editPlanForm" method="POST" class="modal-content">
            @csrf @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Marketing Plan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-4">
                    <label class="form-label">Plan Type</label>
                    <select name="plan_period_type" id="ep_type" class="form-select" required>
                        <option value="monthly">Monthly Plan</option>
                        <option value="weekly">Weekly Plan</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Period Label</label>
                    <input type="text" name="period_label" id="ep_label" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" id="ep_start" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" id="ep_end" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Target Videos</label>
                    <input type="number" name="target_videos" id="ep_videos" class="form-control" min="0">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Target Posters</label>
                    <input type="number" name="target_posters" id="ep_posters" class="form-control" min="0">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Target Reels</label>
                    <input type="number" name="target_reels" id="ep_reels" class="form-control" min="0">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Target Other</label>
                    <input type="number" name="target_other" id="ep_other" class="form-control" min="0">
                </div>
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" id="ep_notes" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Plan</button>
            </div>
        </form>
    </div>
</div>

{{-- ADD SOCIAL ACCOUNT MODAL --}}
<div class="modal fade" id="addSocialAccountModal" tabindex="-1" aria-labelledby="addSocialAccountModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('projects.social-accounts.store', $project->id) }}" method="POST" class="modal-content border-0 shadow">
            @csrf
            <input type="hidden" name="active_tab" value="social_analytics">
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title fw-bold" id="addSocialAccountModalLabel">
                    <i class="ri-share-line me-1"></i> Connect / Add Social Media Page
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Social Platform <span class="text-danger">*</span></label>
                    <select name="platform" class="form-select" required>
                        <option value="instagram">Instagram (Reels, Grid &amp; Stories)</option>
                        <option value="facebook">Facebook Page</option>
                        <option value="youtube">YouTube (Channel / Shorts)</option>
                        <option value="linkedin">LinkedIn Company Page</option>
                        <option value="twitter">X (Twitter)</option>
                        <option value="gmb">Google Business Profile (GMB)</option>
                        <option value="pinterest">Pinterest</option>
                        <option value="other">Other Platform</option>
                    </select>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold">Page / Channel Name <span class="text-danger">*</span></label>
                        <input type="text" name="page_name" class="form-control" placeholder="e.g. Rabsa Official" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold">Handle / Username</label>
                        <div class="input-group">
                            <span class="input-group-text">@</span>
                            <input type="text" name="handle" class="form-control" placeholder="rabsa_official">
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Live Page URL</label>
                    <input type="url" name="page_url" class="form-control" placeholder="https://instagram.com/rabsa_official">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold">Assigned SMM / Lead</label>
                        <select name="assigned_to" class="form-select">
                            <option value="">-- Unassigned --</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold">Starting Followers</label>
                        <input type="number" name="starting_followers" class="form-control" min="0" value="0">
                        <small class="text-muted" style="font-size:10.5px;">Baseline at project start</small>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Current Follower / Subscriber Count</label>
                    <input type="number" name="current_followers" class="form-control" min="0" value="0">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Internal Notes / Credentials Memo</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Posting schedule, tone of voice, hashtags, or manager notes..."></textarea>
                </div>
            </div>
            <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary fw-semibold"><i class="ri-check-line me-1"></i> Add Social Page</button>
            </div>
        </form>
    </div>
</div>

{{-- EDIT SOCIAL ACCOUNT MODAL --}}
<div class="modal fade" id="editSocialAccountModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="editSocialAccountForm" method="POST" class="modal-content border-0 shadow">
            @csrf
            @method('PUT')
            <input type="hidden" name="active_tab" value="social_analytics">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title fw-bold">
                    <i class="ri-pencil-line me-1 text-warning"></i> Edit Social Media Account
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Social Platform <span class="text-danger">*</span></label>
                    <select name="platform" id="edit_sa_platform" class="form-select" required>
                        <option value="instagram">Instagram</option>
                        <option value="facebook">Facebook</option>
                        <option value="youtube">YouTube</option>
                        <option value="linkedin">LinkedIn</option>
                        <option value="twitter">X (Twitter)</option>
                        <option value="gmb">Google Business Profile (GMB)</option>
                        <option value="pinterest">Pinterest</option>
                        <option value="other">Other Platform</option>
                    </select>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold">Page / Channel Name <span class="text-danger">*</span></label>
                        <input type="text" name="page_name" id="edit_sa_name" class="form-control" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold">Handle / Username</label>
                        <div class="input-group">
                            <span class="input-group-text">@</span>
                            <input type="text" name="handle" id="edit_sa_handle" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Live Page URL</label>
                    <input type="url" name="page_url" id="edit_sa_url" class="form-control">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold">Assigned SMM / Lead</label>
                        <select name="assigned_to" id="edit_sa_assigned" class="form-select">
                            <option value="">-- Unassigned --</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold">Starting Followers</label>
                        <input type="number" name="starting_followers" id="edit_sa_starting" class="form-control" min="0">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Current Followers</label>
                    <input type="number" name="current_followers" id="edit_sa_current" class="form-control" min="0">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Internal Notes</label>
                    <textarea name="notes" id="edit_sa_notes" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary fw-semibold"><i class="ri-check-line me-1"></i> Update Account</button>
            </div>
        </form>
    </div>
</div>

{{-- LOG DAILY SOCIAL PAGE GROWTH MODAL --}}
<div class="modal fade" id="logSocialPageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('projects.social-page-logs.store', $project->id) }}" method="POST" class="modal-content border-0 shadow">
            @csrf
            <input type="hidden" name="active_tab" value="social_analytics">
            <div class="modal-header bg-success text-white py-3">
                <h5 class="modal-title fw-bold">
                    <i class="ri-line-chart-line me-1"></i> Log Daily Social Page Growth &amp; Performance
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Select Social Account <span class="text-danger">*</span></label>
                    <select name="social_account_id" id="log_spa_account_id" class="form-select" required>
                        @foreach($socialAccounts as $acc)
                            @php $inf = $acc->platform_info; @endphp
                            <option value="{{ $acc->id }}" data-current="{{ $acc->current_followers }}">
                                {{ $acc->page_name }} ({{ $inf['label'] }}) — Current: {{ number_format($acc->current_followers) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold">Date of Record <span class="text-danger">*</span></label>
                        <input type="date" name="log_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold">Followers / Subscribers Count <span class="text-danger">*</span></label>
                        <input type="number" name="followers_count" id="log_spa_followers" class="form-control" min="0" required placeholder="e.g. 15420">
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-sm-4">
                        <label class="form-label fw-semibold">Net Growth (+/-)</label>
                        <input type="number" name="net_followers_change" class="form-control" placeholder="+25 or -3">
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label fw-semibold">Profile Visits</label>
                        <input type="number" name="profile_visits" class="form-control" min="0" value="0">
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label fw-semibold">Impressions/Reach</label>
                        <input type="number" name="impressions_reach" class="form-control" min="0" value="0">
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold">Posts/Reels Published Today</label>
                        <input type="number" name="posts_count" class="form-control" min="0" value="1">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold">Page Health / Status</label>
                        <select name="performance_status" class="form-select">
                            <option value="good">🟢 Good Growth (High Activity)</option>
                            <option value="steady" selected>🟡 Steady (Normal Pace)</option>
                            <option value="needs_boost">🔴 Needs Boost (Low Reach)</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Day Notes / Campaign Insights</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Reel went semi-viral, +120 new followers from giveaway..."></textarea>
                </div>
            </div>
            <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success fw-semibold"><i class="ri-check-line me-1"></i> Save Daily Log</button>
            </div>
        </form>
    </div>
</div>

{{-- LOG POST INSIGHTS MODAL (Views, Likes, Comments, Shares, Reach, ER) --}}
{{-- QUICK CALENDAR POST PREVIEW & METRICS MODAL --}}
<div class="modal fade" id="calendarPostDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white py-3" id="cpd_header_bg" style="background:#1e3a8a;">
                <div class="min-w-0">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge bg-white text-dark fw-bold px-2 py-1" id="cpd_type_badge">REEL</span>
                        <span class="badge bg-light bg-opacity-25 text-white px-2 py-1" id="cpd_platform_badge">Instagram</span>
                        <span class="badge px-2 py-1" id="cpd_status_badge">Published</span>
                    </div>
                    <h5 class="modal-title fw-bold text-truncate text-white mb-0" id="cpd_title">Post Title</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                {{-- Status Alert Box --}}
                <div class="alert mb-3 py-2 px-3 d-flex align-items-center justify-content-between" id="cpd_alert_box">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fs-4" id="cpd_alert_icon"></i>
                        <div>
                            <strong id="cpd_alert_title">Status Title</strong>
                            <div class="small" id="cpd_alert_sub">Status Subtitle</div>
                        </div>
                    </div>
                    <div id="cpd_alert_action"></div>
                </div>

                {{-- Live Post Direct Link Button (if published) --}}
                <div class="d-none mb-3" id="cpd_live_url_box">
                    <a href="#" target="_blank" class="btn btn-outline-primary btn-sm w-100 fw-semibold d-flex align-items-center justify-content-center gap-2 py-2" id="cpd_live_url_link">
                        <i class="ri-external-link-line fs-5"></i> View Live Published Post on Social Media Platform
                    </a>
                </div>

                {{-- Post Details & Meta Grid --}}
                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <div class="card bg-light border-0 p-3 h-100" style="border-radius:10px;">
                            <div class="text-muted small text-uppercase fw-semibold mb-1">Assigned Creator / SMM</div>
                            <div class="fw-bold text-dark fs-6 d-flex align-items-center gap-2" id="cpd_assignee">
                                <i class="ri-user-star-line text-primary"></i> <span>Unassigned</span>
                            </div>
                            <div class="text-muted small mt-2">Marketing Plan: <strong class="text-dark" id="cpd_plan">General</strong></div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="card bg-light border-0 p-3 h-100" style="border-radius:10px;">
                            <div class="text-muted small text-uppercase fw-semibold mb-1">Post Date &amp; Time</div>
                            <div class="fw-bold text-dark fs-6 d-flex align-items-center gap-2" id="cpd_date_time">
                                <i class="ri-calendar-check-line text-success"></i> <span>Date</span>
                            </div>
                            <div class="text-muted small mt-2">Format: <strong class="text-dark text-capitalize" id="cpd_format">Reel</strong></div>
                        </div>
                    </div>
                </div>

                {{-- Post Description / Copy --}}
                <div class="card bg-light border-0 p-3 mb-3" style="border-radius:10px;">
                    <div class="text-muted small text-uppercase fw-semibold mb-1">Creative Description &amp; Campaign Angle</div>
                    <div class="text-secondary small mb-0" id="cpd_description">No description provided.</div>
                </div>

                {{-- Rejection Box (if rejected) --}}
                <div class="alert alert-danger d-none mb-3" id="cpd_rejection_box">
                    <h6 class="alert-heading fw-bold mb-1"><i class="ri-error-warning-line me-1"></i> Client Revision Required</h6>
                    <p class="mb-0 small" id="cpd_rejection_reason">Reason</p>
                </div>

                {{-- Metrics Section (for published posts) --}}
                <div id="cpd_metrics_section" class="d-none">
                    <h6 class="fw-bold text-dark mb-2 d-flex align-items-center justify-content-between">
                        <span><i class="ri-bar-chart-2-line text-info me-1"></i> Post Performance &amp; Insights</span>
                        <span class="badge bg-info text-white" id="cpd_er_badge">0.00% Engagement</span>
                    </h6>
                    <div class="row g-2 text-center">
                        <div class="col-4 col-sm-2">
                            <div class="p-2 border rounded bg-white">
                                <div class="text-muted" style="font-size:10px;">VIEWS / PLAYS</div>
                                <div class="fw-bold fs-6 text-primary" id="cpd_views">0</div>
                            </div>
                        </div>
                        <div class="col-4 col-sm-2">
                            <div class="p-2 border rounded bg-white">
                                <div class="text-muted" style="font-size:10px;">LIKES ❤️</div>
                                <div class="fw-bold fs-6 text-danger" id="cpd_likes">0</div>
                            </div>
                        </div>
                        <div class="col-4 col-sm-2">
                            <div class="p-2 border rounded bg-white">
                                <div class="text-muted" style="font-size:10px;">COMMENTS 💬</div>
                                <div class="fw-bold fs-6 text-dark" id="cpd_comments">0</div>
                            </div>
                        </div>
                        <div class="col-4 col-sm-2">
                            <div class="p-2 border rounded bg-white">
                                <div class="text-muted" style="font-size:10px;"><i class="ri-share-forward-line me-1"></i>SHARES</div>
                                <div class="fw-bold fs-6 text-success" id="cpd_shares">0</div>
                            </div>
                        </div>
                        <div class="col-4 col-sm-2">
                            <div class="p-2 border rounded bg-white">
                                <div class="text-muted" style="font-size:10px;"><i class="ri-global-line me-1"></i>REACH</div>
                                <div class="fw-bold fs-6 text-info" id="cpd_reach">0</div>
                            </div>
                        </div>
                        <div class="col-4 col-sm-2">
                            <div class="p-2 border rounded bg-white">
                                <div class="text-muted" style="font-size:10px;">ER RATE %</div>
                                <div class="fw-bold fs-6 text-purple" style="color:#7c3aed;" id="cpd_er">0%</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light py-2 d-flex justify-content-between">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-info text-white btn-sm fw-semibold" id="cpd_update_metrics_btn">
                        <i class="ri-edit-2-line me-1"></i> Update Post Metrics
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="logPostInsightsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="logPostInsightsForm" method="POST" class="modal-content border-0 shadow">
            @csrf
            <input type="hidden" name="active_tab" id="pi_active_tab" value="deliverables">
            <div class="modal-header bg-info text-white py-3">
                <h5 class="modal-title fw-bold">
                    <i class="ri-pie-chart-2-line me-1"></i> Log Post Insights &amp; Engagement
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-light border py-2 px-3 mb-3 d-flex align-items-center gap-2">
                    <i class="ri-artboard-line text-info fs-4"></i>
                    <div class="min-w-0">
                        <small class="text-muted d-block text-uppercase" style="font-size:10px;">Deliverable Creative</small>
                        <strong class="text-truncate d-block" id="pi_modal_title">Loading...</strong>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Live Published URL (Instagram / Facebook / YouTube link)</label>
                    <input type="url" name="live_post_url" id="pi_live_url" class="form-control" placeholder="https://www.instagram.com/reel/C3...">
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold">Published Date</label>
                        <input type="date" name="published_at" id="pi_published_at" class="form-control" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold">Reach / Impressions</label>
                        <input type="number" name="reach_count" id="pi_reach" class="form-control pi-calc" min="0" value="0">
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-sm-3 col-6">
                        <label class="form-label fw-semibold" style="font-size:12px;">Views / Plays</label>
                        <input type="number" name="views_count" id="pi_views" class="form-control pi-calc" min="0" value="0">
                    </div>
                    <div class="col-sm-3 col-6">
                        <label class="form-label fw-semibold" style="font-size:12px;">Likes ❤️</label>
                        <input type="number" name="likes_count" id="pi_likes" class="form-control pi-calc" min="0" value="0">
                    </div>
                    <div class="col-sm-3 col-6">
                        <label class="form-label fw-semibold" style="font-size:12px;">Comments 💬</label>
                        <input type="number" name="comments_count" id="pi_comments" class="form-control pi-calc" min="0" value="0">
                    </div>
                    <div class="col-sm-3 col-6">
                        <label class="form-label fw-semibold" style="font-size:12px;">Shares 🔄</label>
                        <input type="number" name="shares_count" id="pi_shares" class="form-control pi-calc" min="0" value="0">
                    </div>
                </div>

                <div class="card border-0 bg-light p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-semibold text-dark">Calculated Engagement Rate:</span>
                            <div class="text-muted" style="font-size:10.5px;">Formula: (Likes + Comments + Shares) / Reach * 100</div>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-primary fs-6 px-3 py-2" id="pi_er_badge">0.00%</span>
                            <input type="hidden" name="engagement_rate" id="pi_engagement_rate" value="0">
                        </div>
                    </div>
                </div>

                <div class="mb-0">
                    <label class="form-label fw-semibold">Performance Remarks / Takeaway</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Hook worked really well in first 3 seconds, 45 shares..."></textarea>
                </div>
            </div>
            <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-info text-white fw-semibold"><i class="ri-save-line me-1"></i> Save Post Metrics</button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- =====================================================================
     MODALS: DELIVERABLES (DM / HR / OTHER)
===================================================================== --}}
@if($category !== 'development')
@php
    $delivCategories = $category === 'digital_marketing'
        ? ['poster' => 'Poster', 'video' => 'Video', 'reel' => 'Reel', 'story' => 'Story', 'blog' => 'Blog / Ad Copy', 'other' => 'Other Creative']
        : ($category === 'hr'
            ? ['recruitment' => 'Recruitment / Hiring', 'onboarding' => 'Onboarding', 'payroll' => 'Payroll', 'policy' => 'HR Policy', 'training' => 'Training', 'appraisal' => 'Appraisal / Review', 'general' => 'General HR Task']
            : ['milestone' => 'Milestone', 'document' => 'Document', 'design' => 'Design', 'research' => 'Research', 'general' => 'General Deliverable']);
@endphp

<div class="modal fade" id="addDeliverableModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('projects.deliverables.store', $project->id) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add New Deliverable & Auto-Assign Task</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-4">
                    <label class="form-label">Item Type <span class="text-danger">*</span></label>
                    <select name="category" class="form-select" required>
                        @foreach($delivCategories as $k => $v)
                            <option value="{{ $k }}">{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                @if($category === 'digital_marketing')
                <div class="col-md-8">
                    <label class="form-label">Link to Monthly / Weekly Plan</label>
                    <select name="plan_id" class="form-select">
                        <option value="">-- Optional: Select Plan --</option>
                        @foreach($dmPlans as $pl)
                            <option value="{{ $pl->id }}">{{ ucfirst($pl->plan_period_type) }}: {{ $pl->period_label }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div class="col-md-12">
                    <label class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" placeholder="e.g., Diwali Offer Poster #1 / Product Promo Video" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Description / Brief</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Dimensions, copy text, brand colors, instructions..."></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Assign To Employee (e.g. Graphic Designer)</label>
                    <select name="assigned_to" class="form-select">
                        <option value="">-- Assign Later --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }} {{ $emp->role ? '(' . $emp->role->role_name . ')' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Task Date</label>
                    <input type="date" name="assigned_date" class="form-control" value="{{ date('Y-m-d') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Deadline</label>
                    <input type="date" name="deadline" class="form-control" value="{{ date('Y-m-d') }}">
                </div>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="auto_create_task" value="1" id="autoCreateTaskDeliv" checked>
                        <label class="form-check-label fw-semibold text-primary" for="autoCreateTaskDeliv">
                            Automatically create & sync Task in Employee's Task List (no need to re-type task)
                        </label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Deliverable</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="editDeliverableModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="editDeliverableForm" method="POST" class="modal-content">
            @csrf @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Deliverable</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-4">
                    <label class="form-label">Item Type</label>
                    <select name="category" id="ed_category" class="form-select" required>
                        @foreach($delivCategories as $k => $v)
                            <option value="{{ $k }}">{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                @if($category === 'digital_marketing')
                <div class="col-md-8">
                    <label class="form-label">Linked Plan</label>
                    <select name="plan_id" id="ed_plan" class="form-select">
                        <option value="">-- None --</option>
                        @foreach($dmPlans as $pl)
                            <option value="{{ $pl->id }}">{{ ucfirst($pl->plan_period_type) }}: {{ $pl->period_label }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div class="col-12">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" id="ed_title" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" id="ed_description" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Assign Employee</label>
                    <select name="assigned_to" id="ed_assigned" class="form-select">
                        <option value="">-- Unassigned --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Assigned Date</label>
                    <input type="date" name="assigned_date" id="ed_date" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Deadline</label>
                    <input type="date" name="deadline" id="ed_deadline" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" id="ed_status" class="form-select" required>
                        <option value="pending">Pending</option>
                        <option value="in_progress">In Progress</option>
                        <option value="submitted">Submitted</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Deliverable</button>
            </div>
        </form>
    </div>
</div>

{{-- 1-Click Assign Deliverable Task Modal --}}
<div class="modal fade" id="assignDeliverableModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="assignDeliverableForm" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Assign Deliverable Task to Employee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info py-2 small mb-3" id="ad_title_display"></div>
                <div class="mb-3">
                    <label class="form-label">Select Employee / Graphic Designer <span class="text-danger">*</span></label>
                    <select name="assigned_to" id="ad_assigned_to" class="form-select" required>
                        <option value="">-- Choose Employee --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }} {{ $emp->role ? '(' . $emp->role->role_name . ')' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label">For Particular Date <span class="text-danger">*</span></label>
                        <input type="date" name="assigned_date" id="ad_date" class="form-control" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Deadline <span class="text-danger">*</span></label>
                        <input type="date" name="deadline" id="ad_deadline" class="form-control" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Assign & Sync Task</button>
            </div>
        </form>
    </div>
</div>

{{-- Graphic Team / Employee Upload Creative Modal --}}
<div class="modal fade" id="uploadDeliverableModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="uploadDeliverableForm" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="ri-upload-cloud-2-line text-primary me-1"></i> Upload Creative / Deliverable</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-light border py-2 small mb-3 fw-semibold" id="ud_title_display"></div>
                <div class="mb-3">
                    <label class="form-label">Upload Poster / Video / File (Max 50MB)</label>
                    <input type="file" name="uploaded_file" class="form-control">
                    <small class="text-muted">Supports JPG, PNG, MP4, MOV, PDF, PSD, AI, ZIP, DOCX, XLSX</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Or Paste Google Drive / Canva / Video URL</label>
                    <input type="url" name="uploaded_link" id="ud_link" class="form-control" placeholder="https://drive.google.com/...">
                </div>
                <div class="mb-2">
                    <label class="form-label">Submission Remarks</label>
                    <textarea name="remarks" class="form-control" rows="2" placeholder="Version notes or revision update..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Upload & Submit for Review</button>
            </div>
        </form>
    </div>
</div>

{{-- Client Approve / Reject Modal --}}
<div class="modal fade" id="reviewDeliverableModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="reviewDeliverableForm" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="action" id="rd_action">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="rd_modal_title">Client Review</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-light border py-2 small mb-3 fw-semibold" id="rd_title_display"></div>
                <div class="mb-2">
                    <label class="form-label" id="rd_reason_label">Remarks / Rejection Reason</label>
                    <textarea name="reason" id="rd_reason" class="form-control" rows="3" placeholder="Enter client feedback or exact reason for rejection..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary" id="rd_submit_btn">Confirm</button>
            </div>
        </form>
    </div>
</div>

{{-- Revision & Rejection History Modal --}}
<div class="modal fade" id="historyModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="ri-history-line me-1"></i> Revision & Rejection History — <span id="hist_title"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="hist_body"></div>
        </div>
    </div>
</div>
@endif

{{-- =====================================================================
     MODALS: DEVELOPMENT MODULES, MOBILE SCREENS & TEST CASES
===================================================================== --}}
@if($category === 'development')

{{-- ADD MOBILE SCREEN & REQUIRED API MODAL --}}
<div class="modal fade" id="addMobileScreenModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <form action="{{ route('projects.mobilescreens.store', $project->id) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="ri-smartphone-line text-primary me-1"></i> Add Mobile App Screen, Functionality & Required APIs</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-5">
                    <label class="form-label">Screen Name <span class="text-danger">*</span></label>
                    <input type="text" name="screen_name" class="form-control" placeholder="e.g., Login & OTP Screen, Home Dashboard, Order Checkout" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Platform <span class="text-danger">*</span></label>
                    <select name="platform" class="form-select" required>
                        <option value="both" selected>Android & iOS (Both)</option>
                        <option value="android">Android Only</option>
                        <option value="ios">iOS Only</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Priority</label>
                    <select name="priority" class="form-select" required>
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                        <option value="critical">Critical</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Link Module</label>
                    <select name="module_id" class="form-select">
                        <option value="">-- Optional --</option>
                        @foreach($devModules as $m)
                            <option value="{{ $m->id }}">{{ $m->module_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-8">
                    <label class="form-label">Screen Functionality & Flow</label>
                    <textarea name="functionality" class="form-control" rows="2" placeholder="Describe UI widgets, validations, actions, navigation flow..."></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Figma / UI Design Link</label>
                    <input type="url" name="design_link" class="form-control" placeholder="https://www.figma.com/file/...">
                </div>

                <div class="col-12"><hr class="my-1"><strong class="text-primary small"><i class="ri-plug-line"></i> Required APIs Details</strong></div>

                <div class="col-md-2">
                    <label class="form-label">HTTP Method</label>
                    <select name="api_method" class="form-select">
                        <option value="">-- Select --</option>
                        <option value="GET">GET</option>
                        <option value="POST">POST</option>
                        <option value="PUT">PUT</option>
                        <option value="DELETE">DELETE</option>
                        <option value="MULTIPLE">MULTIPLE</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Primary API Endpoint</label>
                    <input type="text" name="api_endpoint" class="form-control" placeholder="/api/v1/auth/login">
                </div>
                <div class="col-md-3">
                    <label class="form-label">API Status</label>
                    <select name="api_status" class="form-select">
                        <option value="pending">Pending</option>
                        <option value="in_progress">In Progress</option>
                        <option value="ready">Ready</option>
                        <option value="integrated">Integrated</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Screen Status</label>
                    <select name="screen_status" class="form-select">
                        <option value="pending">Pending</option>
                        <option value="ui_in_progress">UI In Progress</option>
                        <option value="api_integration">API Integration</option>
                        <option value="testing">Testing</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">All Required APIs / Request-Response Notes</label>
                    <textarea name="required_apis" class="form-control" rows="2" placeholder="List all APIs needed for this screen (e.g. POST /api/send-otp, POST /api/verify-otp, GET /api/profile)..."></textarea>
                </div>

                <div class="col-12"><hr class="my-1"><strong class="text-success small"><i class="ri-user-add-line"></i> Assign Developers & Auto-Create Tasks</strong></div>

                <div class="col-md-3">
                    <label class="form-label">Mobile App Developer</label>
                    <select name="app_assigned_to" class="form-select">
                        <option value="">-- Assign Later --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }} {{ $emp->role ? '(' . $emp->role->role_name . ')' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">App Screen Deadline</label>
                    <input type="date" name="app_deadline" class="form-control" value="{{ $project->deadline }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Backend / API Developer</label>
                    <select name="api_assigned_to" class="form-select">
                        <option value="">-- Assign Later --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }} {{ $emp->role ? '(' . $emp->role->role_name . ')' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">API Deadline</label>
                    <input type="date" name="api_deadline" class="form-control" value="{{ $project->deadline }}">
                </div>

                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="auto_create_task" value="1" id="autoCreateScreenTask" checked>
                        <label class="form-check-label fw-semibold text-primary" for="autoCreateScreenTask">
                            Automatically create & sync separate Tasks for assigned App Developer and/or API Developer
                        </label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Mobile Screen</button>
            </div>
        </form>
    </div>
</div>

{{-- EDIT MOBILE SCREEN & REQUIRED API MODAL --}}
<div class="modal fade" id="editMobileScreenModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <form id="editMobileScreenForm" method="POST" class="modal-content">
            @csrf @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Mobile Screen & Required APIs</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-5">
                    <label class="form-label">Screen Name</label>
                    <input type="text" name="screen_name" id="es_name" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Platform</label>
                    <select name="platform" id="es_platform" class="form-select" required>
                        <option value="both">Android & iOS (Both)</option>
                        <option value="android">Android Only</option>
                        <option value="ios">iOS Only</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Priority</label>
                    <select name="priority" id="es_priority" class="form-select" required>
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                        <option value="critical">Critical</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Module</label>
                    <select name="module_id" id="es_module" class="form-select">
                        <option value="">-- Optional --</option>
                        @foreach($devModules as $m)
                            <option value="{{ $m->id }}">{{ $m->module_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Functionality</label>
                    <textarea name="functionality" id="es_functionality" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Figma / UI Design Link</label>
                    <input type="url" name="design_link" id="es_design" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label">HTTP Method</label>
                    <select name="api_method" id="es_method" class="form-select">
                        <option value="">-- Select --</option>
                        <option value="GET">GET</option>
                        <option value="POST">POST</option>
                        <option value="PUT">PUT</option>
                        <option value="DELETE">DELETE</option>
                        <option value="MULTIPLE">MULTIPLE</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Primary API Endpoint</label>
                    <input type="text" name="api_endpoint" id="es_endpoint" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">API Status</label>
                    <select name="api_status" id="es_api_status" class="form-select" required>
                        <option value="pending">Pending</option>
                        <option value="in_progress">In Progress</option>
                        <option value="ready">Ready</option>
                        <option value="integrated">Integrated</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Screen Status</label>
                    <select name="screen_status" id="es_screen_status" class="form-select" required>
                        <option value="pending">Pending</option>
                        <option value="ui_in_progress">UI In Progress</option>
                        <option value="api_integration">API Integration</option>
                        <option value="testing">Testing</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Required APIs Details</label>
                    <textarea name="required_apis" id="es_apis" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Mobile App Developer</label>
                    <select name="app_assigned_to" id="es_app_dev" class="form-select">
                        <option value="">-- Unassigned --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">App Deadline</label>
                    <input type="date" name="app_deadline" id="es_app_deadline" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Backend / API Developer</label>
                    <select name="api_assigned_to" id="es_api_dev" class="form-select">
                        <option value="">-- Unassigned --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">API Deadline</label>
                    <input type="date" name="api_deadline" id="es_api_deadline" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Screen & Sync</button>
            </div>
        </form>
    </div>
</div>

{{-- 1-CLICK ASSIGN MOBILE SCREEN / API TASK MODAL --}}
<div class="modal fade" id="assignMobileScreenModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="assignMobileScreenForm" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Assign Mobile Screen / API Task to Developer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info py-2 small mb-3 fw-semibold" id="as_title_display"></div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">What would you like to assign?</label>
                    <select name="assign_scope" id="as_scope" class="form-select" required>
                        <option value="both">Both — Mobile App Screen & Required API</option>
                        <option value="app">Only Mobile App Screen (UI / Integration)</option>
                        <option value="api">Only Required Backend API</option>
                    </select>
                </div>

                <div class="p-3 bg-light rounded mb-3" id="as_app_box">
                    <div class="fw-semibold text-primary small mb-2"><i class="ri-smartphone-line"></i> Mobile App Screen Assignment</div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small">App Developer</label>
                            <select name="app_assigned_to" id="as_app_dev" class="form-select form-select-sm">
                                <option value="">-- Choose Developer --</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Start Date</label>
                            <input type="date" name="app_start_date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Deadline</label>
                            <input type="date" name="app_deadline" id="as_app_deadline" class="form-control form-control-sm">
                        </div>
                    </div>
                </div>

                <div class="p-3 bg-light rounded" id="as_api_box">
                    <div class="fw-semibold small mb-2" style="color:#6f42c1;"><i class="ri-plug-line"></i> Required Backend API Assignment</div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small">Backend / API Developer</label>
                            <select name="api_assigned_to" id="as_api_dev" class="form-select form-select-sm">
                                <option value="">-- Choose Developer --</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Start Date</label>
                            <input type="date" name="api_start_date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Deadline</label>
                            <input type="date" name="api_deadline" id="as_api_deadline" class="form-control form-control-sm">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Assign & Auto-Sync Tasks</button>
            </div>
        </form>
    </div>
</div>
<div class="modal fade" id="addModuleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('projects.modules.store', $project->id) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add Module Functionality</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-5">
                    <label class="form-label">Module Name <span class="text-danger">*</span></label>
                    <input type="text" name="module_name" class="form-control" placeholder="e.g., Auth, Payment Gateway, Admin Panel" required>
                </div>
                <div class="col-md-7">
                    <label class="form-label">Functionality Title <span class="text-danger">*</span></label>
                    <input type="text" name="functionality_title" class="form-control" placeholder="e.g., Razorpay Checkout & Webhook Integration" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Technical Specifications / Description</label>
                    <textarea name="description" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Priority</label>
                    <select name="priority" class="form-select" required>
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                        <option value="critical">Critical</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Assign Developer</label>
                    <select name="assigned_to" class="form-select">
                        <option value="">-- Assign Later --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }} {{ $emp->role ? '(' . $emp->role->role_name . ')' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="pending">Pending</option>
                        <option value="in_progress">In Progress</option>
                        <option value="testing">In Testing</option>
                        <option value="completed">Completed</option>
                        <option value="blocked">Blocked</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ date('Y-m-d') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Deadline</label>
                    <input type="date" name="deadline" class="form-control" value="{{ $project->deadline }}">
                </div>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="auto_create_task" value="1" id="autoCreateTaskMod" checked>
                        <label class="form-check-label fw-semibold text-primary" for="autoCreateTaskMod">
                            Automatically create & sync Task in Developer's Task Module
                        </label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Module</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="editModuleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="editModuleForm" method="POST" class="modal-content">
            @csrf @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Module Functionality</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-5">
                    <label class="form-label">Module Name</label>
                    <input type="text" name="module_name" id="em_module" class="form-control" required>
                </div>
                <div class="col-md-7">
                    <label class="form-label">Functionality Title</label>
                    <input type="text" name="functionality_title" id="em_title" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" id="em_description" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Priority</label>
                    <select name="priority" id="em_priority" class="form-select" required>
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                        <option value="critical">Critical</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Developer</label>
                    <select name="assigned_to" id="em_assigned" class="form-select">
                        <option value="">-- Unassigned --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" id="em_status" class="form-select" required>
                        <option value="pending">Pending</option>
                        <option value="in_progress">In Progress</option>
                        <option value="testing">In Testing</option>
                        <option value="completed">Completed</option>
                        <option value="blocked">Blocked</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Progress %</label>
                    <input type="number" name="progress_percent" id="em_progress" class="form-control" min="0" max="100">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" id="em_start" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Deadline</label>
                    <input type="date" name="deadline" id="em_deadline" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Module</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="assignModuleModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="assignModuleForm" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Assign Module Task to Developer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info py-2 small mb-3" id="am_title_display"></div>
                <div class="mb-3">
                    <label class="form-label">Select Developer <span class="text-danger">*</span></label>
                    <select name="assigned_to" id="am_assigned" class="form-select" required>
                        <option value="">-- Choose Developer --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }} {{ $emp->role ? '(' . $emp->role->role_name . ')' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label">Start Date <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" id="am_start" class="form-control" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Deadline <span class="text-danger">*</span></label>
                        <input type="date" name="deadline" id="am_deadline" class="form-control" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Assign & Sync Task</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="addTestCaseModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('projects.testcases.store', $project->id) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add Module-wise Test Case</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label">Select Module</label>
                    <select name="module_id" class="form-select">
                        <option value="">-- General / All Modules --</option>
                        @foreach($devModules as $m)
                            <option value="{{ $m->id }}">{{ $m->module_name }} — {{ $m->functionality_title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="pending">Pending</option>
                        <option value="passed">Passed</option>
                        <option value="failed">Failed</option>
                        <option value="blocked">Blocked</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Test Case Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" placeholder="e.g., Verify user login with invalid password shows error" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Preconditions</label>
                    <input type="text" name="preconditions" class="form-control" placeholder="e.g., User account exists in DB">
                </div>
                <div class="col-12">
                    <label class="form-label">Test Steps</label>
                    <textarea name="test_steps" class="form-control" rows="2" placeholder="1. Open /login 2. Enter invalid password 3. Click submit"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Expected Result</label>
                    <textarea name="expected_result" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Actual Result</label>
                    <textarea name="actual_result" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Test Case</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="editTestCaseModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="editTestCaseForm" method="POST" class="modal-content">
            @csrf @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Update Test Case / Log Result</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label">Module</label>
                    <select name="module_id" id="etc_module" class="form-select">
                        <option value="">-- General --</option>
                        @foreach($devModules as $m)
                            <option value="{{ $m->id }}">{{ $m->module_name }} — {{ $m->functionality_title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" id="etc_status" class="form-select" required>
                        <option value="pending">Pending</option>
                        <option value="passed">Passed</option>
                        <option value="failed">Failed</option>
                        <option value="blocked">Blocked</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Test Case Title</label>
                    <input type="text" name="title" id="etc_title" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Preconditions</label>
                    <input type="text" name="preconditions" id="etc_preconditions" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label">Test Steps</label>
                    <textarea name="test_steps" id="etc_steps" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Expected Result</label>
                    <textarea name="expected_result" id="etc_expected" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Actual Result</label>
                    <textarea name="actual_result" id="etc_actual" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-12 border-top pt-3" id="bugFixAssignBox" style="display:none;">
                    <div class="text-danger fw-semibold small mb-2"><i class="ri-bug-line"></i> Test Failed — Optional: Auto-Create Bug Fix Task for Developer</div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <select name="bug_assign_to" class="form-select form-select-sm">
                                <option value="">-- Don't create task --</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <input type="date" name="bug_deadline" class="form-control form-control-sm" value="{{ date('Y-m-d', strtotime('+2 days')) }}">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Test Case</button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- =====================================================================
     MODALS: PROJECT CREDENTIALS VAULT (ADD / EDIT / PER-CREDENTIAL HISTORY)
===================================================================== --}}
@if($access['canViewCredentials'])
@php $modalCredTypes = \App\Models\ProjectCredential::TYPES; @endphp

@if($access['canAddCredentials'])
<div class="modal fade" id="addCredentialModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('projects.credentials.store', $project->id) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="ri-shield-keyhole-fill text-warning me-1"></i> Add Project Credential</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Category / Platform <span class="text-danger">*</span></label>
                    <select name="credential_type" class="form-select" required>
                        @foreach($modalCredTypes as $tKey => $tLabel)
                            <option value="{{ $tKey }}">{{ $tLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-7">
                    <label class="form-label fw-semibold">Credential Title / Account Name <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" placeholder="e.g., Main Website Admin Panel, Official Instagram Page, Play Console" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Login URL / Page Link / Server IP</label>
                    <input type="text" name="login_url" class="form-control" placeholder="e.g., https://example.com/admin or https://instagram.com/brandpage">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Username / Email / Phone / Page ID</label>
                    <input type="text" name="username" class="form-control" placeholder="e.g., admin@company.com or @brand_official" autocomplete="off">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Password / API Key / Secret <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" name="password" id="add_cred_password" class="form-control" placeholder="Stored with strong encryption" required autocomplete="new-password">
                        <button type="button" class="btn btn-outline-secondary toggle-input-eye" data-target="#add_cred_password" title="Show/Hide">
                            <i class="ri-eye-line"></i>
                        </button>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Additional Notes (2FA Backup, Recovery Email, Port, Role Info)</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Optional instructions, recovery email, OTP contact person..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="ri-lock-line me-1"></i> Save to Encrypted Vault</button>
            </div>
        </form>
    </div>
</div>
@endif

@if($access['canEditCredentials'])
<div class="modal fade" id="editCredentialModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="editCredentialForm" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="ri-pencil-line text-primary me-1"></i> Edit Credential / Rotate Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-12">
                    <div class="alert alert-info py-2 px-3 small mb-0">
                        <i class="ri-history-line me-1"></i> Every edit &amp; password change is automatically recorded in <strong>Project &amp; Password History</strong> with Old Password vs New Password, your name &amp; timestamp.
                    </div>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Category / Platform <span class="text-danger">*</span></label>
                    <select name="credential_type" id="ec_type" class="form-select" required>
                        @foreach($modalCredTypes as $tKey => $tLabel)
                            <option value="{{ $tKey }}">{{ $tLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-7">
                    <label class="form-label fw-semibold">Credential Title / Account Name <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="ec_title" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Login URL / Page Link / Server IP</label>
                    <input type="text" name="login_url" id="ec_url" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Username / Email / Page ID</label>
                    <input type="text" name="username" id="ec_username" class="form-control" autocomplete="off">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">New Password <small class="text-muted">(Leave blank to keep unchanged)</small></label>
                    <div class="input-group">
                        <input type="password" name="password" id="ec_password" class="form-control" placeholder="Enter new password to rotate" autocomplete="new-password">
                        <button type="button" class="btn btn-outline-secondary toggle-input-eye" data-target="#ec_password" title="Show/Hide">
                            <i class="ri-eye-line"></i>
                        </button>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Reason for Change (Logged in Audit History)</label>
                    <input type="text" name="change_reason" id="ec_reason" class="form-control" placeholder="e.g., Monthly password rotation, Employee reassigned, Client updated login">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Additional Notes</label>
                    <textarea name="notes" id="ec_notes" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="ri-save-line me-1"></i> Update &amp; Log History</button>
            </div>
        </form>
    </div>
</div>
@endif

@if($access['canViewCredentialHistory'])
<div class="modal fade" id="credHistoryModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold mb-0"><i class="ri-key-2-line text-warning me-1"></i> Password Change History</h5>
                    <small class="text-muted" id="ch_subtitle"></small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body dlp-protected" id="ch_body" oncontextmenu="return false;"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endif
@endif

{{-- =====================================================================
     MODALS: DEVELOPMENT GIT REPOSITORY LINKS & CODE PUSH HISTORY
===================================================================== --}}
@if($category === 'development')
@php
    $modalGitExtraRepos = is_array($project->git_extra_repos) ? $project->git_extra_repos : [];
    $modalGitTargets    = \App\Models\ProjectGitLog::REPO_TARGETS;
@endphp

@if(!$access['isClient'] && ($access['isAdmin'] || $access['canManage'] || $access['isMember']))
<div class="modal fade" id="editGitReposModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('projects.git.repos.update', $project->id) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="ri-git-repository-line text-primary me-1"></i> Manage Project Git Repository Links</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">
                        <i class="ri-global-line text-primary me-1"></i>
                        {{ $project->is_only_mobile_app ? 'Backend / API Git Repository URL (Optional)' : 'Website / Software Git Repository URL' }}
                    </label>
                    <input type="text" name="git_repo_url" class="form-control" value="{{ $project->git_repo_url }}" placeholder="https://github.com/org/project-web-repo">
                </div>

                @if($showMobileTab)
                <div class="col-12">
                    <label class="form-label fw-semibold">
                        <i class="ri-smartphone-line text-info me-1"></i> Mobile Application Git Repository URL
                    </label>
                    <input type="text" name="git_mobile_repo_url" class="form-control" value="{{ $project->git_mobile_repo_url }}" placeholder="https://github.com/org/project-mobile-app">
                </div>
                @endif

                <div class="col-12 border-top pt-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-semibold small mb-0">Additional Repositories (Optional — e.g., Admin Panel, iOS, Microservices)</label>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="addExtraRepoRowBtn">
                            <i class="ri-add-line"></i> Add Extra Repo
                        </button>
                    </div>
                    <div id="extraReposContainer" class="d-flex flex-column gap-2">
                        @foreach($modalGitExtraRepos as $ex)
                        <div class="row g-2 align-items-center extra-repo-row">
                            <div class="col-md-4">
                                <input type="text" name="extra_repo_labels[]" class="form-control form-control-sm" value="{{ $ex['label'] ?? '' }}" placeholder="Label (e.g. Admin Panel)">
                            </div>
                            <div class="col-md-7">
                                <input type="text" name="extra_repo_urls[]" class="form-control form-control-sm" value="{{ $ex['url'] ?? '' }}" placeholder="https://github.com/org/repo">
                            </div>
                            <div class="col-md-1 text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-extra-repo-row"><i class="ri-close-line"></i></button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="ri-save-line me-1"></i> Save Git Links</button>
            </div>
        </form>
    </div>
</div>
@endif

@if(!$access['isClient'] && $access['canUpload'])
<div class="modal fade" id="addGitLogModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('projects.git.logs.store', $project->id) }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="ri-upload-cloud-2-line text-primary me-1"></i> Log Code Push / Git Update</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Repository <span class="text-danger">*</span></label>
                    <select name="repo_target" id="add_git_repo_target" class="form-select" required>
                        @foreach($modalGitTargets as $rKey => $rLabel)
                            @if($rKey !== 'mobile' || $showMobileTab)
                                <option value="{{ $rKey }}">{{ $rLabel }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Push Date &amp; Time <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="pushed_at" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Branch Name <span class="text-danger">*</span></label>
                    <input type="text" name="branch_name" class="form-control" value="main" placeholder="e.g., main, develop, feature/login" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Commit Hash / PR Link (Optional)</label>
                    <input type="text" name="commit_hash" class="form-control" placeholder="e.g., a4f9c21 or https://github.com/.../pull/12">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Repository URL (Auto-filled from project Git links)</label>
                    <input type="text" name="repo_url" id="add_git_repo_url" class="form-control" value="{{ $project->git_repo_url }}" placeholder="https://github.com/org/repo">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Push Summary / Title <span class="text-danger">*</span></label>
                    <input type="text" name="push_title" class="form-control" placeholder="e.g., Completed Login API &amp; Mobile OTP Verification" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">What Was Pushed (Detailed Changes / Features / Bug Fixes) <span class="text-danger">*</span></label>
                    <textarea name="push_details" class="form-control" rows="3" placeholder="Explain clearly what code was pushed, tested, or fixed..." required></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Changed Files / Modules / Screens (Optional)</label>
                    <textarea name="files_changed" class="form-control" rows="2" placeholder="e.g., AuthController.php, routes/api.php, lib/screens/login_screen.dart"></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Upload Proof / Screenshot / Release Notes / Diff File (Optional)</label>
                    <input type="file" name="attachment" class="form-control" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.txt,.md,.csv,.zip,.rar">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="ri-git-commit-line me-1"></i> Save Push History</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="editGitLogModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="editGitLogForm" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="ri-pencil-line text-primary me-1"></i> Edit Git Push Record</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Repository <span class="text-danger">*</span></label>
                    <select name="repo_target" id="eg_repo_target" class="form-select" required>
                        @foreach($modalGitTargets as $rKey => $rLabel)
                            <option value="{{ $rKey }}">{{ $rLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Push Date &amp; Time <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="pushed_at" id="eg_pushed_at" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Branch Name <span class="text-danger">*</span></label>
                    <input type="text" name="branch_name" id="eg_branch" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Commit Hash / PR Link</label>
                    <input type="text" name="commit_hash" id="eg_commit" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Repository URL</label>
                    <input type="text" name="repo_url" id="eg_repo_url" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Push Summary / Title <span class="text-danger">*</span></label>
                    <input type="text" name="push_title" id="eg_title" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">What Was Pushed <span class="text-danger">*</span></label>
                    <textarea name="push_details" id="eg_details" class="form-control" rows="3" required></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Changed Files / Modules</label>
                    <textarea name="files_changed" id="eg_files" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Replace / Upload New Proof File (Optional)</label>
                    <input type="file" name="attachment" class="form-control" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.txt,.md,.csv,.zip,.rar">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="ri-save-line me-1"></i> Update Push Record</button>
            </div>
        </form>
    </div>
</div>
@endif
@endif

{{-- =====================================================================
     MODALS: PROJECT MEETING MOMENTS (MOM) & FORWARD CLIENT MESSAGE
===================================================================== --}}
@if($access['canManageMeetings'])
<div class="modal fade" id="wsMomModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="wsMomForm" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header bg-info-subtle">
                <div>
                    <h5 class="modal-title fw-bold mb-0"><i class="ri-file-text-line text-primary me-1"></i> Meeting Moments (MOM)</h5>
                    <small class="text-muted" id="wsMomTitleDisplay"></small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Discussion Type</label>
                    <select name="discussion_type" id="ws_mom_discussion" class="form-select">
                        <option value="client_discussion">🤝 Client Discussion (Client Meeting)</option>
                        <option value="employee_discussion">👥 Employee-to-Employee Discussion</option>
                        <option value="general">General</option>
                    </select>
                </div>
                <div class="col-md-6 d-flex flex-column justify-content-end">
                    <div class="form-check form-switch mb-1">
                        <input class="form-check-input" type="checkbox" name="visible_to_client" value="1" id="ws_mom_visible">
                        <label class="form-check-label small fw-semibold" for="ws_mom_visible">Visible to Client in Project Portal</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="mark_completed" value="1" id="ws_mom_completed" checked>
                        <label class="form-check-label small fw-semibold" for="ws_mom_completed">Mark Meeting as Completed</label>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">What Was Discussed (Meeting Moments) <span class="text-danger">*</span></label>
                    <textarea name="meeting_minutes" id="ws_mom_minutes" class="form-control" rows="5" required></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Action Items &amp; Decisions</label>
                    <textarea name="action_items" id="ws_mom_actions" class="form-control" rows="3"></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Upload MOM Document / Notes (Optional)</label>
                    <input type="file" name="attachment" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.txt,.xls,.xlsx,.zip">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="ri-save-line me-1"></i> Save Meeting Moments</button>
            </div>
        </form>
    </div>
</div>
@endif

@if($access['canForwardClientChat'])
<div class="modal fade" id="wsForwardMsgModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:#1e3a8a; color:#fff;">
                <h5 class="modal-title fw-bold mb-0"><i class="ri-share-forward-line me-1"></i> Forward to Assigned Employee Group</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-2">This Client Chat message will be forwarded into the project's <strong>Team Chat</strong> group for assigned employees.</p>
                <div class="p-2 px-3 bg-light rounded border small mb-3" id="wsForwardPreview"></div>
                <label class="form-label small fw-semibold">Optional Team Note</label>
                <textarea id="wsForwardNote" class="form-control form-control-sm" rows="2" placeholder="Optional instruction for employees..."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary btn-sm" id="wsConfirmForwardBtn">
                    <i class="ri-share-forward-fill me-1"></i> Forward Now
                </button>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
if (typeof pdfjsLib !== 'undefined') {
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
}
$(document).ready(function () {
    const projectId = {{ $project->id }};

    // Edit Plan Modal
    $(document).on('click', '.edit-plan-btn', function () {
        const id = $(this).data('id');
        $('#editPlanForm').attr('action', `/projects/${projectId}/plans/${id}`);
        $('#ep_type').val($(this).data('type'));
        $('#ep_label').val($(this).data('label'));
        $('#ep_start').val($(this).data('start'));
        $('#ep_end').val($(this).data('end'));
        $('#ep_videos').val($(this).data('videos'));
        $('#ep_posters').val($(this).data('posters'));
        $('#ep_reels').val($(this).data('reels'));
        $('#ep_other').val($(this).data('other'));
        $('#ep_notes').val($(this).data('notes'));
    });

    // Edit Deliverable Modal
    $(document).on('click', '.edit-deliverable-btn', function () {
        const id = $(this).data('id');
        $('#editDeliverableForm').attr('action', `/projects/${projectId}/deliverables/${id}`);
        $('#ed_plan').val($(this).data('plan'));
        $('#ed_category').val($(this).data('category'));
        $('#ed_title').val($(this).data('title'));
        $('#ed_description').val($(this).data('description'));
        $('#ed_assigned').val($(this).data('assigned'));
        $('#ed_date').val($(this).data('date'));
        $('#ed_deadline').val($(this).data('deadline'));
        $('#ed_status').val($(this).data('status'));
    });

    // 1-Click Assign Deliverable Modal
    $(document).on('click', '.assign-deliverable-btn', function () {
        const id = $(this).data('id');
        $('#assignDeliverableForm').attr('action', `/projects/${projectId}/deliverables/${id}/assign`);
        $('#ad_title_display').text('Deliverable: ' + $(this).data('title'));
        $('#ad_assigned_to').val($(this).data('assigned'));
        $('#ad_date').val($(this).data('date'));
        $('#ad_deadline').val($(this).data('deadline'));
    });

    // Upload Creative Modal
    $(document).on('click', '.upload-deliverable-btn', function () {
        const id = $(this).data('id');
        $('#uploadDeliverableForm').attr('action', `/projects/${projectId}/deliverables/${id}/upload`);
        $('#ud_title_display').text($(this).data('title'));
        $('#ud_link').val($(this).data('link') || '');
    });

    // Client Review Modal (Approve / Reject)
    $(document).on('click', '.review-deliverable-btn', function () {
        const id = $(this).data('id');
        const action = $(this).data('action');
        $('#reviewDeliverableForm').attr('action', `/projects/${projectId}/deliverables/${id}/review`);
        $('#rd_action').val(action);
        $('#rd_title_display').text($(this).data('title'));
        $('#rd_reason').val('');

        if (action === 'reject') {
            $('#rd_modal_title').text('Log Client Rejection (Revision Required)');
            $('#rd_reason_label').html('Client Rejection Reason <span class="text-danger">*</span>');
            $('#rd_reason').prop('required', true);
            $('#rd_submit_btn').removeClass('btn-success btn-primary').addClass('btn-danger').text('Log Rejection & Send Back');
        } else {
            $('#rd_modal_title').text('Approve Deliverable');
            $('#rd_reason_label').text('Approval Remarks (Optional)');
            $('#rd_reason').prop('required', false);
            $('#rd_submit_btn').removeClass('btn-danger btn-primary').addClass('btn-success').text('Approve & Mark Achieved');
        }
    });

        // =========================================================================
    // VISUAL SOCIAL MEDIA PUBLISHING & CONTENT CALENDAR ENGINE
    // =========================================================================
    const rawCalendarEvents = @json($calendarEvents ?? []);
    let calCurrentDate = new Date(2026, 10, 19); // Defaults to November 2026 (or today)
    let calActiveFilterPlatform = 'all';
    let calActiveFilterType = 'all';
    let calActiveFilterStatus = 'all';

    const monthNames = [
        "January", "February", "March", "April", "May", "June",
        "July", "August", "September", "October", "November", "December"
    ];

    function renderContentCalendar() {
        const year = calCurrentDate.getFullYear();
        const month = calCurrentDate.getMonth();

        // Update Title
        $('#calMonthTitle span').text(`${monthNames[month]} ${year}`);

        // Filter events
        const filtered = rawCalendarEvents.filter(ev => {
            if (calActiveFilterPlatform !== 'all' && ev.platform !== calActiveFilterPlatform) return false;
            if (calActiveFilterType !== 'all' && ev.category !== calActiveFilterType) return false;
            if (calActiveFilterStatus === 'live' && !ev.is_published) return false;
            if (calActiveFilterStatus === 'in_progress' && (ev.is_published || ev.client_status === 'rejected')) return false;
            if (calActiveFilterStatus === 'rejected' && ev.client_status !== 'rejected') return false;
            return true;
        });

        // 1. RENDER MONTH GRID VIEW
        const gridContainer = $('#contentCalGridContainer');
        gridContainer.empty();

        const firstDayIndex = new Date(year, month, 1).getDay(); // 0 for Sun
        const daysInCurrentMonth = new Date(year, month + 1, 0).getDate();
        const prevMonthLastDay = new Date(year, month, 0).getDate();

        // Calculate total grid cells (multiple of 7: 35 or 42)
        const totalCells = (firstDayIndex + daysInCurrentMonth > 35) ? 42 : 35;
        const todayStr = '2026-11-19'; // Current active reference date

        for (let i = 0; i < totalCells; i++) {
            let dayNum = 0;
            let dateStr = '';
            let isOtherMonth = false;

            if (i < firstDayIndex) {
                // Days from previous month
                isOtherMonth = true;
                dayNum = prevMonthLastDay - firstDayIndex + i + 1;
                const prevM = month === 0 ? 11 : month - 1;
                const prevY = month === 0 ? year - 1 : year;
                dateStr = `${prevY}-${String(prevM + 1).padStart(2, '0')}-${String(dayNum).padStart(2, '0')}`;
            } else if (i >= firstDayIndex + daysInCurrentMonth) {
                // Days from next month
                isOtherMonth = true;
                dayNum = i - (firstDayIndex + daysInCurrentMonth) + 1;
                const nextM = month === 11 ? 0 : month + 1;
                const nextY = month === 11 ? year + 1 : year;
                dateStr = `${nextY}-${String(nextM + 1).padStart(2, '0')}-${String(dayNum).padStart(2, '0')}`;
            } else {
                // Days in current month
                dayNum = i - firstDayIndex + 1;
                dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(dayNum).padStart(2, '0')}`;
            }

            const isToday = (dateStr === todayStr);
            const dayEvents = filtered.filter(ev => ev.date === dateStr);

            let cellHtml = `
                <div class="content-cal-day-cell ${isOtherMonth ? 'other-month' : ''} ${isToday ? 'is-today' : ''}" data-date="${dateStr}">
                    <div class="content-cal-day-header">
                        <div class="d-flex align-items-center gap-1">
                            <span class="content-cal-day-num">${dayNum}</span>
                            ${isToday ? '<span class="badge bg-primary text-white" style="font-size:8.5px; padding:1px 4px;">TODAY</span>' : ''}
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            ${dayEvents.length > 0 ? `<span class="badge bg-light text-secondary border" style="font-size:9.5px;">${dayEvents.length}</span>` : ''}
                            <button type="button" class="content-cal-add-btn cal-quick-schedule-btn" data-date="${dateStr}" title="Schedule creative for this date">
                                <i class="ri-add-line"></i>
                            </button>
                        </div>
                    </div>
                    <div class="content-cal-events-list flex-grow-1 overflow-auto" style="max-height:120px;">
            `;

            dayEvents.forEach(ev => {
                let badgeClass = 'type-' + (ev.category || 'poster');
                let platformIcon = 'ri-instagram-line';
                let platformColor = '#e1306c';
                if (ev.platform === 'youtube') { platformIcon = 'ri-youtube-fill'; platformColor = '#ff0000'; }
                else if (ev.platform === 'facebook') { platformIcon = 'ri-facebook-circle-fill'; platformColor = '#1877f2'; }
                else if (ev.platform === 'gmb') { platformIcon = 'ri-google-fill'; platformColor = '#34a853'; }

                let statusBadge = '';
                if (ev.is_published) {
                    statusBadge = `<span class="cal-chip bg-success bg-opacity-10 text-success"><i class="ri-checkbox-circle-fill"></i> Live</span>`;
                } else if (ev.client_status === 'rejected') {
                    statusBadge = `<span class="cal-chip bg-danger bg-opacity-10 text-danger"><i class="ri-error-warning-fill"></i> Revision</span>`;
                } else {
                    statusBadge = `<span class="cal-chip bg-warning bg-opacity-10 text-warning"><i class="ri-time-fill"></i> Scheduled</span>`;
                }

                let metricPill = '';
                if (ev.is_published && ev.views_count > 0) {
                    metricPill = `<span class="cal-chip bg-success text-white mt-1" style="font-size:9px;"><i class="ri-eye-line"></i> ${(ev.views_count >= 1000 ? (ev.views_count/1000).toFixed(1) + 'k' : ev.views_count)} • ${ev.likes_count}❤️</span>`;
                }

                cellHtml += `
                    <div class="content-cal-post-card ${badgeClass} cal-open-post-detail" data-event-id="${ev.id}">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="d-flex align-items-center gap-1">
                                <i class="${platformIcon}" style="color:${platformColor}; font-size:12px;"></i>
                                <strong class="text-uppercase" style="font-size:9.5px;">${ev.category}</strong>
                            </span>
                            ${statusBadge}
                        </div>
                        <div class="text-truncate fw-semibold text-dark" style="font-size:11px;" title="${escapeHtml(ev.title)}">
                            ${escapeHtml(ev.title)}
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            ${metricPill}
                            ${ev.time ? `<span class="text-muted ms-auto" style="font-size:9px;">${ev.time}</span>` : ''}
                        </div>
                    </div>
                `;
            });

            cellHtml += `
                    </div>
                </div>
            `;
            gridContainer.append(cellHtml);
        }

        // 2. RENDER TIMELINE FEED VIEW
        const timelineContainer = $('#contentCalTimelineContainer');
        timelineContainer.empty();

        if (filtered.length === 0) {
            timelineContainer.html(`
                <div class="text-center py-5 text-muted">
                    <i class="ri-calendar-line fs-1 d-block mb-2 text-secondary opacity-50"></i>
                    <p class="mb-0">No posts or deliverables matching the selected filter criteria.</p>
                </div>
            `);
        } else {
            // Sort by date ascending
            const sortedEvents = [...filtered].sort((a,b) => a.date.localeCompare(b.date));
            let currentGroupDate = '';
            let listHtml = '';

            sortedEvents.forEach(ev => {
                if (ev.date !== currentGroupDate) {
                    currentGroupDate = ev.date;
                    const dObj = new Date(currentGroupDate + 'T00:00:00');
                    const prettyDate = dObj.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'short', day: 'numeric' });
                    listHtml += `
                        <div class="d-flex align-items-center gap-2 mt-3 mb-2">
                            <span class="badge bg-primary px-3 py-2 fs-6 rounded-pill">
                                <i class="ri-calendar-check-line me-1"></i> ${prettyDate}
                            </span>
                            <div class="border-top flex-grow-1"></div>
                        </div>
                    `;
                }

                let platformIcon = 'ri-instagram-line';
                let platformColor = '#e1306c';
                if (ev.platform === 'youtube') { platformIcon = 'ri-youtube-fill'; platformColor = '#ff0000'; }
                else if (ev.platform === 'facebook') { platformIcon = 'ri-facebook-circle-fill'; platformColor = '#1877f2'; }
                else if (ev.platform === 'gmb') { platformIcon = 'ri-google-fill'; platformColor = '#34a853'; }

                let statusBadge = ev.is_published
                    ? `<span class="badge bg-success"><i class="ri-checkbox-circle-fill me-1"></i> Published Live</span>`
                    : (ev.client_status === 'rejected'
                        ? `<span class="badge bg-danger"><i class="ri-error-warning-fill me-1"></i> Revision Required</span>`
                        : `<span class="badge bg-warning text-dark"><i class="ri-time-fill me-1"></i> In Progress / Scheduled</span>`);

                listHtml += `
                    <div class="card border shadow-sm mb-2" style="border-radius:12px;">
                        <div class="card-body p-3">
                            <div class="d-flex flex-wrap align-items-start justify-content-between gap-2">
                                <div class="min-w-0">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="badge bg-light text-dark border text-uppercase" style="font-size:10.5px;">
                                            <i class="${platformIcon} me-1" style="color:${platformColor};"></i> ${ev.platform} • ${ev.category}
                                        </span>
                                        ${statusBadge}
                                        ${ev.time ? `<span class="text-muted small"><i class="ri-time-line me-1"></i>${ev.time}</span>` : ''}
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1">${escapeHtml(ev.title)}</h6>
                                    <p class="text-muted small mb-2">${escapeHtml(ev.description || 'No description provided.')}</p>
                                    <div class="d-flex flex-wrap align-items-center gap-3 text-muted small">
                                        <span><i class="ri-user-star-line text-primary me-1"></i> Creator: <strong>${escapeHtml(ev.assignee_name)}</strong></span>
                                        <span><i class="ri-calendar-todo-line text-info me-1"></i> Plan: <strong>${escapeHtml(ev.plan_label)}</strong></span>
                                    </div>
                                </div>
                                <div class="d-flex flex-column align-items-end gap-2 flex-shrink-0">
                                    ${ev.live_post_url ? `
                                        <a href="${escapeHtml(ev.live_post_url)}" target="_blank" class="btn btn-sm btn-outline-primary py-1 px-3">
                                            <i class="ri-external-link-line me-1"></i> Open Post
                                        </a>
                                    ` : ''}
                                    <button class="btn btn-sm btn-light border py-1 px-3 cal-open-post-detail" data-event-id="${ev.id}">
                                        <i class="ri-eye-line me-1"></i> View Details
                                    </button>
                                </div>
                            </div>
                            ${ev.is_published && ev.views_count > 0 ? `
                                <div class="d-flex flex-wrap align-items-center gap-3 mt-3 pt-2 border-top" style="font-size:12px;">
                                    <span class="text-primary fw-bold"><i class="ri-eye-line me-1"></i>${Number(ev.views_count).toLocaleString()} Views</span>
                                    <span class="text-danger fw-bold"><i class="ri-heart-line me-1"></i>${Number(ev.likes_count).toLocaleString()} Likes</span>
                                    <span class="text-dark fw-bold"><i class="ri-chat-3-line me-1"></i>${Number(ev.comments_count).toLocaleString()} Comments</span>
                                    <span class="text-success fw-bold"><i class="ri-share-line me-1"></i>${Number(ev.shares_count).toLocaleString()} Shares</span>
                                    <span class="badge bg-primary ms-auto px-2 py-1">${Number(ev.engagement_rate).toFixed(2)}% ER</span>
                                </div>
                            ` : ''}
                        </div>
                    </div>
                `;
            });
            timelineContainer.html(listHtml);
        }
    }

    // Month Navigation Listeners
    $('#calPrevMonthBtn').on('click', function () {
        calCurrentDate.setMonth(calCurrentDate.getMonth() - 1);
        renderContentCalendar();
    });

    $('#calNextMonthBtn').on('click', function () {
        calCurrentDate.setMonth(calCurrentDate.getMonth() + 1);
        renderContentCalendar();
    });

    $('#calTodayBtn').on('click', function () {
        calCurrentDate = new Date();
        renderContentCalendar();
    });

    // Filter Change Listeners
    $('#calPlatformFilter').on('change', function () {
        calActiveFilterPlatform = $(this).val();
        renderContentCalendar();
    });

    $('#calTypeFilter').on('change', function () {
        calActiveFilterType = $(this).val();
        renderContentCalendar();
    });

    $('#calStatusFilter').on('change', function () {
        calActiveFilterStatus = $(this).val();
        renderContentCalendar();
    });

    // View Toggle Listeners
    $('#calViewGridBtn').on('click', function () {
        $(this).addClass('btn-primary active').removeClass('btn-outline-primary');
        $('#calViewTimelineBtn').removeClass('btn-primary active').addClass('btn-outline-primary');
        $('#contentCalMonthView').removeClass('d-none');
        $('#contentCalTimelineView').addClass('d-none');
    });

    $('#calViewTimelineBtn').on('click', function () {
        $(this).addClass('btn-primary active').removeClass('btn-outline-primary');
        $('#calViewGridBtn').removeClass('btn-primary active').addClass('btn-outline-primary');
        $('#contentCalTimelineView').removeClass('d-none');
        $('#contentCalMonthView').addClass('d-none');
    });

    // Open Post Details Modal Listener
    $(document).on('click', '.cal-open-post-detail', function (e) {
        e.stopPropagation();
        const evId = $(this).data('event-id');
        const ev = rawCalendarEvents.find(x => String(x.id) === String(evId));
        if (!ev) return;

        $('#cpd_title').text(ev.title);
        $('#cpd_type_badge').text(ev.category ? ev.category.toUpperCase() : 'POST');
        $('#cpd_platform_badge').text(ev.platform ? ev.platform.toUpperCase() : 'SOCIAL');
        $('#cpd_assignee span').text(ev.assignee_name || 'Unassigned');
        $('#cpd_plan').text(ev.plan_label || 'General');
        $('#cpd_date_time span').text(ev.date + (ev.time ? ' at ' + ev.time : ''));
        $('#cpd_format').text(ev.category);
        $('#cpd_description').text(ev.description || 'No description provided.');

        // Live Post URL
        if (ev.live_post_url) {
            $('#cpd_live_url_box').removeClass('d-none');
            $('#cpd_live_url_link').attr('href', ev.live_post_url);
        } else {
            $('#cpd_live_url_box').addClass('d-none');
        }

        // Status Alert
        const alertBox = $('#cpd_alert_box');
        const alertIcon = $('#cpd_alert_icon');
        const alertTitle = $('#cpd_alert_title');
        const alertSub = $('#cpd_alert_sub');
        const alertAction = $('#cpd_alert_action');
        alertAction.empty();

        if (ev.is_published) {
            $('#cpd_header_bg').css('background', '#065f46');
            $('#cpd_status_badge').attr('class', 'badge bg-success').text('Live on Social Media');
            alertBox.attr('class', 'alert alert-success mb-3 py-2 px-3 d-flex align-items-center justify-content-between');
            alertIcon.attr('class', 'ri-checkbox-circle-fill text-success fs-4');
            alertTitle.text('Published & Actively Live');
            alertSub.text('This creative was published and has active performance tracking.');
            $('#cpd_metrics_section').removeClass('d-none');
            $('#cpd_views').text(Number(ev.views_count || 0).toLocaleString());
            $('#cpd_likes').text(Number(ev.likes_count || 0).toLocaleString());
            $('#cpd_comments').text(Number(ev.comments_count || 0).toLocaleString());
            $('#cpd_shares').text(Number(ev.shares_count || 0).toLocaleString());
            $('#cpd_reach').text(Number(ev.reach_count || 0).toLocaleString());
            $('#cpd_er').text(Number(ev.engagement_rate || 0).toFixed(2) + '%');
            $('#cpd_er_badge').text(Number(ev.engagement_rate || 0).toFixed(2) + '% Engagement Rate');
        } else if (ev.client_status === 'rejected') {
            $('#cpd_header_bg').css('background', '#991b1b');
            $('#cpd_status_badge').attr('class', 'badge bg-danger').text('Revision Required');
            alertBox.attr('class', 'alert alert-danger mb-3 py-2 px-3 d-flex align-items-center justify-content-between');
            alertIcon.attr('class', 'ri-error-warning-fill text-danger fs-4');
            alertTitle.text('Client Revision Logged');
            alertSub.text('The client or manager has requested changes before publishing.');
            $('#cpd_metrics_section').addClass('d-none');
            $('#cpd_rejection_box').removeClass('d-none');
            $('#cpd_rejection_reason').text(ev.rejection_reason || 'Revision required.');
        } else {
            $('#cpd_header_bg').css('background', '#1e3a8a');
            $('#cpd_status_badge').attr('class', 'badge bg-warning text-dark').text('In Progress / Scheduled');
            alertBox.attr('class', 'alert alert-warning mb-3 py-2 px-3 d-flex align-items-center justify-content-between');
            alertIcon.attr('class', 'ri-time-fill text-warning fs-4');
            alertTitle.text('Scheduled in Pipeline');
            alertSub.text('Currently in progress or awaiting upload / client approval.');
            $('#cpd_metrics_section').addClass('d-none');
            $('#cpd_rejection_box').addClass('d-none');
        }

        // Action button in modal
        $('#cpd_update_metrics_btn').off('click').on('click', function () {
            $('#calendarPostDetailModal').modal('hide');
            // Trigger log insights modal for this post
            $(`.log-insights-btn[data-id="${ev.id}"]`).first().trigger('click');
        });

        $('#calendarPostDetailModal').modal('show');
    });

    // Quick Schedule click on day cell
    $(document).on('click', '.cal-quick-schedule-btn', function (e) {
        e.stopPropagation();
        const dateStr = $(this).data('date');
        $('#add_deliv_assigned_date').val(dateStr);
        $('#add_deliv_deadline').val(dateStr);
        $('#addDeliverableModal').modal('show');
    });

    // Trigger initial render when calendar tab is shown
    $('#calendar-tab-btn').on('shown.bs.tab', function () {
        renderContentCalendar();
    });

    if ($('#tab-calendar').hasClass('active') || window.location.search.includes('tab=calendar')) {
        renderContentCalendar();
    }

    // ==========================================
    // SOCIAL MEDIA ACCOUNTS & ANALYTICS HANDLERS
    // ==========================================

    // Edit Social Account Modal
    $(document).on('click', '.edit-social-btn', function () {
        const id = $(this).data('id');
        $('#editSocialAccountForm').attr('action', `/projects/${projectId}/social-accounts/${id}`);
        $('#edit_sa_platform').val($(this).data('platform'));
        $('#edit_sa_name').val($(this).data('name'));
        $('#edit_sa_handle').val($(this).data('handle'));
        $('#edit_sa_url').val($(this).data('url'));
        $('#edit_sa_assigned').val($(this).data('assigned'));
        $('#edit_sa_starting').val($(this).data('starting'));
        $('#edit_sa_current').val($(this).data('current'));
        $('#edit_sa_notes').val($(this).data('notes'));
    });

    // Quick Log Page Growth Modal
    $(document).on('click', '.quick-log-page-btn', function () {
        const accountId = $(this).data('account-id');
        const current = $(this).data('current');
        if (accountId) {
            $('#log_spa_account_id').val(accountId);
        }
        if (current !== undefined && current !== '') {
            $('#log_spa_followers').val(current);
        }
    });

    // When account changes in Log Page modal, auto-fill current followers
    $('#log_spa_account_id').on('change', function () {
        const selectedOpt = $(this).find('option:selected');
        const cur = selectedOpt.data('current');
        if (cur !== undefined && cur !== '') {
            $('#log_spa_followers').val(cur);
        }
    });

    // Log Post Insights Modal
    $(document).on('click', '.log-insights-btn', function () {
        const id = $(this).data('id');
        const title = $(this).data('title');
        const fromTab = $(this).closest('#tab-social-analytics').length ? 'social_analytics' : 'deliverables';
        $('#pi_active_tab').val(fromTab);
        $('#logPostInsightsForm').attr('action', `/projects/${projectId}/deliverables/${id}/insights`);
        $('#pi_modal_title').text(title || 'Creative Post');
        $('#pi_live_url').val($(this).data('url') || '');
        $('#pi_published_at').val($(this).data('published') || '');
        $('#pi_reach').val($(this).data('reach') || 0);
        $('#pi_views').val($(this).data('views') || 0);
        $('#pi_likes').val($(this).data('likes') || 0);
        $('#pi_comments').val($(this).data('comments') || 0);
        $('#pi_shares').val($(this).data('shares') || 0);
        recalcEngagementRate();
        $('#logPostInsightsModal').modal('show');
    });

    function recalcEngagementRate() {
        const reach = parseFloat($('#pi_reach').val()) || 0;
        const views = parseFloat($('#pi_views').val()) || 0;
        const likes = parseFloat($('#pi_likes').val()) || 0;
        const comments = parseFloat($('#pi_comments').val()) || 0;
        const shares = parseFloat($('#pi_shares').val()) || 0;

        const totalEngagements = likes + comments + shares;
        const denominator = reach > 0 ? reach : (views > 0 ? views : 0);

        let rate = 0;
        if (denominator > 0) {
            rate = (totalEngagements / denominator) * 100;
        }
        const formatted = rate.toFixed(2);
        $('#pi_er_badge').text(formatted + '%');
        $('#pi_engagement_rate').val(formatted);
    }

    $(document).on('input', '.pi-calc', recalcEngagementRate);

    // ==========================================
    // APEXCHARTS VISUAL GROWTH & VIEWS CHART
    // ==========================================
    const growthChartRaw = @json($growthChartData ?? []);
    let growthApexChart = null;
    let currentGrowthMetric = 'followers'; // 'followers' or 'reach'
    let currentGrowthChannel = 'all';     // 'all' or channel ID

    function buildGrowthSeriesAndOptions(metric, channelId) {
        if (!growthChartRaw || !growthChartRaw.has_data || !growthChartRaw.dates || growthChartRaw.dates.length === 0) {
            return null;
        }

        const dataObj = channelId === 'all' 
            ? growthChartRaw.all 
            : (growthChartRaw.accounts && growthChartRaw.accounts[channelId] ? growthChartRaw.accounts[channelId] : growthChartRaw.all);

        let series = [];
        let yaxis = [];
        let colors = [];

        if (metric === 'followers') {
            colors = ['#4f46e5', '#10b981']; // Indigo line/area for cumulative, emerald column for net gain
            series = [
                {
                    name: 'Total Followers Base',
                    type: 'area',
                    data: dataObj.followers || []
                },
                {
                    name: 'Daily Net Added',
                    type: 'column',
                    data: dataObj.net_gain || []
                }
            ];
            yaxis = [
                {
                    seriesName: 'Total Followers Base',
                    title: {
                        text: 'Total Followers Base',
                        style: { color: '#4f46e5', fontWeight: 600, fontSize: '11px' }
                    },
                    labels: {
                        formatter: function (v) {
                            if (v === null || v === undefined) return '0';
                            return Number(v).toLocaleString();
                        },
                        style: { colors: '#64748b' }
                    }
                },
                {
                    opposite: true,
                    seriesName: 'Daily Net Added',
                    title: {
                        text: 'Daily Net Gain (+/-)',
                        style: { color: '#10b981', fontWeight: 600, fontSize: '11px' }
                    },
                    labels: {
                        formatter: function (v) {
                            if (v === null || v === undefined) return '0';
                            return (v > 0 ? '+' : '') + Number(v).toLocaleString();
                        },
                        style: { colors: '#64748b' }
                    }
                }
            ];
        } else {
            colors = ['#f59e0b', '#ec4899']; // Amber line/area for reach, pink column for visits
            series = [
                {
                    name: 'Total Impressions & Reach',
                    type: 'area',
                    data: dataObj.reach || []
                },
                {
                    name: 'Profile / Page Visits',
                    type: 'column',
                    data: dataObj.visits || []
                }
            ];
            yaxis = [
                {
                    seriesName: 'Total Impressions & Reach',
                    title: {
                        text: 'Impressions / Reach',
                        style: { color: '#f59e0b', fontWeight: 600, fontSize: '11px' }
                    },
                    labels: {
                        formatter: function (v) {
                            if (v === null || v === undefined) return '0';
                            return Number(v).toLocaleString();
                        },
                        style: { colors: '#64748b' }
                    }
                },
                {
                    opposite: true,
                    seriesName: 'Profile / Page Visits',
                    title: {
                        text: 'Profile Visits',
                        style: { color: '#ec4899', fontWeight: 600, fontSize: '11px' }
                    },
                    labels: {
                        formatter: function (v) {
                            if (v === null || v === undefined) return '0';
                            return Number(v).toLocaleString();
                        },
                        style: { colors: '#64748b' }
                    }
                }
            ];
        }

        return {
            series: series,
            yaxis: yaxis,
            colors: colors
        };
    }

    function updateGrowthInsightBadges(channelId) {
        if (!growthChartRaw || !growthChartRaw.has_data) return;
        const dataObj = channelId === 'all' 
            ? growthChartRaw.all 
            : (growthChartRaw.accounts && growthChartRaw.accounts[channelId] ? growthChartRaw.accounts[channelId] : growthChartRaw.all);

        if (dataObj && dataObj.insights) {
            $('#growthInsightBestDay').text(dataObj.insights.best_growth_day || '—');
            $('#growthInsightAvgGain').text(dataObj.insights.avg_daily_gain || '—');
            $('#growthInsightPeakReach').text(dataObj.insights.peak_reach || '—');
            $('#growthInsightTotalGain').text(dataObj.insights.total_gain || '—');
        }
    }

    function initSocialGrowthChart() {
        const chartEl = document.getElementById('socialGrowthApexChart');
        if (!chartEl || typeof ApexCharts === 'undefined' || !growthChartRaw || !growthChartRaw.has_data) {
            return;
        }

        if (growthApexChart) {
            growthApexChart.destroy();
            growthApexChart = null;
        }

        const initialConfig = buildGrowthSeriesAndOptions(currentGrowthMetric, currentGrowthChannel);
        if (!initialConfig) return;

        const options = {
            series: initialConfig.series,
            chart: {
                height: 350,
                type: 'line',
                stacked: false,
                toolbar: {
                    show: true,
                    tools: {
                        download: true,
                        selection: false,
                        zoom: true,
                        zoomin: true,
                        zoomout: true,
                        pan: false,
                        reset: true
                    }
                },
                animations: {
                    enabled: true,
                    easing: 'easeinout',
                    speed: 500
                }
            },
            colors: initialConfig.colors,
            stroke: {
                width: [3, 0],
                curve: 'smooth'
            },
            plotOptions: {
                bar: {
                    columnWidth: '26%',
                    borderRadius: 4
                }
            },
            fill: {
                type: ['gradient', 'solid'],
                gradient: {
                    shade: 'light',
                    type: 'vertical',
                    shadeIntensity: 0.3,
                    opacityFrom: 0.35,
                    opacityTo: 0.04,
                    stops: [0, 90, 100]
                }
            },
            markers: {
                size: [4, 0],
                hover: {
                    size: 6
                }
            },
            xaxis: {
                categories: growthChartRaw.dates || [],
                labels: {
                    style: {
                        colors: '#64748b',
                        fontSize: '11.5px',
                        fontWeight: 500
                    }
                },
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: initialConfig.yaxis,
            grid: {
                borderColor: '#f1f5f9',
                strokeDashArray: 4,
                xaxis: { lines: { show: false } },
                yaxis: { lines: { show: true } }
            },
            legend: {
                position: 'top',
                horizontalAlign: 'right',
                floating: false,
                offsetY: -5,
                markers: { radius: 12 }
            },
            tooltip: {
                shared: true,
                intersect: false,
                y: {
                    formatter: function (val, opts) {
                        if (val === null || val === undefined) return '0';
                        return (opts && opts.seriesIndex === 1 && currentGrowthMetric === 'followers' && val > 0 ? '+' : '') 
                            + Number(val).toLocaleString();
                    }
                }
            }
        };

        growthApexChart = new ApexCharts(chartEl, options);
        growthApexChart.render();
        updateGrowthInsightBadges(currentGrowthChannel);
    }

    // Toggle to Followers
    $('#growthMetricFollowersBtn').on('click', function () {
        if (currentGrowthMetric === 'followers') return;
        currentGrowthMetric = 'followers';
        $(this).addClass('btn-primary active').removeClass('btn-outline-primary');
        $('#growthMetricReachBtn').addClass('btn-outline-primary').removeClass('btn-primary active');

        const cfg = buildGrowthSeriesAndOptions(currentGrowthMetric, currentGrowthChannel);
        if (growthApexChart && cfg) {
            growthApexChart.updateOptions({
                colors: cfg.colors,
                yaxis: cfg.yaxis,
                series: cfg.series
            });
        }
    });

    // Toggle to Reach
    $('#growthMetricReachBtn').on('click', function () {
        if (currentGrowthMetric === 'reach') return;
        currentGrowthMetric = 'reach';
        $(this).addClass('btn-primary active').removeClass('btn-outline-primary');
        $('#growthMetricFollowersBtn').addClass('btn-outline-primary').removeClass('btn-primary active');

        const cfg = buildGrowthSeriesAndOptions(currentGrowthMetric, currentGrowthChannel);
        if (growthApexChart && cfg) {
            growthApexChart.updateOptions({
                colors: cfg.colors,
                yaxis: cfg.yaxis,
                series: cfg.series
            });
        }
    });

    // Channel dropdown filter
    $('#growthChartChannelFilter').on('change', function () {
        currentGrowthChannel = $(this).val();
        updateGrowthInsightBadges(currentGrowthChannel);
        const cfg = buildGrowthSeriesAndOptions(currentGrowthMetric, currentGrowthChannel);
        if (growthApexChart && cfg) {
            growthApexChart.updateOptions({
                yaxis: cfg.yaxis,
                series: cfg.series
            });
        }
    });

    // When Social Analytics tab is opened/shown
    $('#social-analytics-tab-btn').on('shown.bs.tab', function () {
        if (!growthApexChart) {
            initSocialGrowthChart();
        } else {
            setTimeout(function () {
                if (growthApexChart) growthApexChart.render();
            }, 100);
        }
    });

    // Initial render if active on page load
    if ($('#tab-social-analytics').hasClass('active') || window.location.search.includes('tab=social_analytics')) {
        setTimeout(initSocialGrowthChart, 250);
    }

    // ==========================================
    // DELIVERABLES / POSTS VIEW TOGGLE (CARDS VS TABLE)
    // ==========================================
    $('#deliverablesViewCardsBtn').on('click', function () {
        $('#deliverablesCardsView').show();
        $('#deliverablesTableView').hide();
        $(this).addClass('btn-primary active').removeClass('btn-outline-primary');
        $('#deliverablesViewTableBtn').addClass('btn-outline-primary').removeClass('btn-primary active');
        try { localStorage.setItem('dm_deliverables_view', 'cards'); } catch (e) {}
    });

    $('#deliverablesViewTableBtn').on('click', function () {
        $('#deliverablesCardsView').hide();
        $('#deliverablesTableView').show();
        $(this).addClass('btn-primary active').removeClass('btn-outline-primary');
        $('#deliverablesViewCardsBtn').addClass('btn-outline-primary').removeClass('btn-primary active');
        try { localStorage.setItem('dm_deliverables_view', 'table'); } catch (e) {}
    });

    try {
        if (localStorage.getItem('dm_deliverables_view') === 'table') {
            $('#deliverablesViewTableBtn').trigger('click');
        }
    } catch (e) {}

    // Revision History Modal
    $(document).on('click', '.history-btn', function () {
        $('#hist_title').text($(this).data('title'));
        const list = $(this).data('history') || [];
        let html = '<div class="list-group">';
        list.forEach(item => {
            let color = item.action === 'Rejected' ? 'danger' : (item.action === 'Approved' ? 'success' : 'primary');
            html += `
                <div class="list-group-item">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-${color}">${item.action}</span>
                        <small class="text-muted">${item.actor} • ${item.time}</small>
                    </div>
                    <p class="mb-1 mt-2 small">${item.remarks || ''}</p>
                    <div class="d-flex gap-2">
                        ${item.file ? `<a href="${item.file}" target="_blank" class="btn btn-xs btn-outline-primary btn-sm">View File</a>` : ''}
                        ${item.link ? `<a href="${item.link}" target="_blank" class="btn btn-xs btn-outline-info btn-sm">Open Link</a>` : ''}
                    </div>
                </div>`;
        });
        html += '</div>';
        $('#hist_body').html(html);
    });

    // Edit Development Module Modal
    $(document).on('click', '.edit-module-btn', function () {
        const id = $(this).data('id');
        $('#editModuleForm').attr('action', `/projects/${projectId}/modules/${id}`);
        $('#em_module').val($(this).data('module'));
        $('#em_title').val($(this).data('title'));
        $('#em_description').val($(this).data('description'));
        $('#em_priority').val($(this).data('priority'));
        $('#em_assigned').val($(this).data('assigned'));
        $('#em_start').val($(this).data('start'));
        $('#em_deadline').val($(this).data('deadline'));
        $('#em_status').val($(this).data('status'));
        $('#em_progress').val($(this).data('progress'));
    });

    // Assign Development Module Modal
    $(document).on('click', '.assign-module-btn', function () {
        const id = $(this).data('id');
        $('#assignModuleForm').attr('action', `/projects/${projectId}/modules/${id}/assign`);
        $('#am_title_display').text($(this).data('title'));
        $('#am_assigned').val($(this).data('assigned'));
        $('#am_start').val($(this).data('start'));
        $('#am_deadline').val($(this).data('deadline'));
    });

    // Edit Test Case Modal
    $(document).on('click', '.edit-tc-btn', function () {
        const id = $(this).data('id');
        $('#editTestCaseForm').attr('action', `/projects/${projectId}/test-cases/${id}`);
        $('#etc_module').val($(this).data('module'));
        $('#etc_title').val($(this).data('title'));
        $('#etc_preconditions').val($(this).data('preconditions'));
        $('#etc_steps').val($(this).data('steps'));
        $('#etc_expected').val($(this).data('expected'));
        $('#etc_actual').val($(this).data('actual'));
        $('#etc_status').val($(this).data('status')).trigger('change');
    });

    $('#etc_status').on('change', function () {
        if ($(this).val() === 'failed') {
            $('#bugFixAssignBox').slideDown();
        } else {
            $('#bugFixAssignBox').slideUp();
        }
    });

    // Edit Mobile Screen Modal
    $(document).on('click', '.edit-screen-btn', function () {
        const id = $(this).data('id');
        $('#editMobileScreenForm').attr('action', `/projects/${projectId}/mobile-screens/${id}`);
        $('#es_module').val($(this).data('module'));
        $('#es_name').val($(this).data('name'));
        $('#es_platform').val($(this).data('platform'));
        $('#es_functionality').val($(this).data('functionality'));
        $('#es_design').val($(this).data('design'));
        $('#es_method').val($(this).data('method'));
        $('#es_endpoint').val($(this).data('endpoint'));
        $('#es_apis').val($(this).data('apis'));
        $('#es_api_status').val($(this).data('api-status'));
        $('#es_app_dev').val($(this).data('app-dev'));
        $('#es_app_deadline').val($(this).data('app-deadline'));
        $('#es_api_dev').val($(this).data('api-dev'));
        $('#es_api_deadline').val($(this).data('api-deadline'));
        $('#es_screen_status').val($(this).data('screen-status'));
        $('#es_priority').val($(this).data('priority'));
    });

    // Assign Mobile Screen / API Modal
    $(document).on('click', '.assign-screen-btn', function () {
        const id = $(this).data('id');
        $('#assignMobileScreenForm').attr('action', `/projects/${projectId}/mobile-screens/${id}/assign`);
        $('#as_title_display').text($(this).data('title'));
        $('#as_app_dev').val($(this).data('app-dev'));
        $('#as_app_deadline').val($(this).data('app-deadline'));
        $('#as_api_dev').val($(this).data('api-dev'));
        $('#as_api_deadline').val($(this).data('api-deadline'));
        $('#as_scope').val('both').trigger('change');
    });

    $('#as_scope').on('change', function () {
        const val = $(this).val();
        $('#as_app_box').toggle(val === 'app' || val === 'both');
        $('#as_api_box').toggle(val === 'api' || val === 'both');
    });

    /* ================================================================
       BRAND KIT: LIVE COLOR PICKER SYNC, DYNAMIC ROWS & 1-CLICK COPY
    ================================================================ */
    $(document).on('input', '.color-picker-sync', function () {
        $(this).closest('.input-group').find('.color-hex-sync').val($(this).val().toUpperCase());
    });

    $(document).on('input', '.color-hex-sync', function () {
        let hex = $(this).val().trim();
        if (/^#[0-9A-Fa-f]{6}$/.test(hex)) {
            $(this).closest('.input-group').find('.color-picker-sync').val(hex);
        }
    });

    $('#addColorRowBtn').on('click', function () {
        const rowHtml = `
            <div class="row g-2 align-items-center color-input-row p-2 bg-light rounded-3 border">
                <div class="col-md-3">
                    <input type="text" name="color_names[]" class="form-control form-control-sm" placeholder="Color Name">
                </div>
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <input type="color" class="form-control form-control-color color-picker-sync" value="#6366F1" style="max-width:44px;">
                        <input type="text" name="color_hexes[]" class="form-control color-hex-sync fw-semibold text-uppercase" value="#6366F1" placeholder="#6366F1">
                    </div>
                </div>
                <div class="col-md-4">
                    <input type="text" name="color_usages[]" class="form-control form-control-sm" placeholder="Usage (e.g. Hover, Footer)">
                </div>
                <div class="col-md-1 text-end">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-color-row" title="Remove"><i class="ri-close-line"></i></button>
                </div>
            </div>`;
        $('#brandColorsContainer').append(rowHtml);
    });

    $(document).on('click', '.remove-color-row', function () {
        if ($('.color-input-row').length > 1) {
            $(this).closest('.color-input-row').remove();
        }
    });

    $(document).on('click', '.copy-hex-btn', function () {
        const hex = $(this).data('hex');
        const btn = $(this);
        navigator.clipboard.writeText(hex).then(() => {
            const orig = btn.html();
            btn.html('<i class="ri-check-line text-success"></i> Copied!');
            setTimeout(() => btn.html(orig), 1400);
        });
    });

    /* ================================================================
       WHATSAPP-STYLE PROJECT TEAM CHAT (REAL-TIME AJAX + LIVE POLLING)
    ================================================================ */
    const waBox = document.getElementById('waMessagesBox');
    let waLastMsgId = 0;
    $('#waMessagesBox .wa-row').each(function () {
        const mid = parseInt($(this).data('msg-id'), 10) || 0;
        if (mid > waLastMsgId) waLastMsgId = mid;
    });

    function scrollWaToBottom() {
        if (waBox) waBox.scrollTop = waBox.scrollHeight;
    }

    function escapeHtml(str) {
        return (str || '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
    }

    function renderTickHtml(status) {
        if (status === 'read') {
            return '<i class="ri-check-double-line wa-tick-read" style="font-size:14px;" title="Read by all"></i>';
        }
        if (status === 'delivered') {
            return '<i class="ri-check-double-line wa-tick-delivered" style="font-size:14px;" title="Delivered"></i>';
        }
        return '<i class="ri-check-line wa-tick-sent" style="font-size:14px;" title="Sent"></i>';
    }

    function markBubbleAsDeleted(msgId, labelText) {
        const row = $(`#waMessagesBox .wa-row[data-msg-id="${msgId}"]`);
        if (!row.length) return;
        row.find('.wa-bubble').addClass('fst-italic text-muted');
        row.find('.wa-bubble-content').html(`<div class="d-flex align-items-center gap-1 text-muted fst-italic small py-1"><i class="ri-forbid-line"></i><span>${escapeHtml(labelText || 'This message was deleted')}</span></div>`);
        row.find('.wa-tick-wrap').remove();
        row.find('.open-msg-info').remove();
        row.find('.delete-chat-msg').attr('data-can-everyone', '0').attr('data-already-deleted', '1');
        $(`#waSharedFilesList .open-secure-doc[data-msg-id="${msgId}"]`).remove();
    }

    function appendWaMessage(msg) {
        if (!waBox || $(`#waMessagesBox .wa-row[data-msg-id="${msg.id}"]`).length > 0) return;
        $('#waEmptyState').remove();

        let bodyHtml = '';
        if (msg.deleted_for_everyone) {
            bodyHtml = `<div class="d-flex align-items-center gap-1 text-muted fst-italic small py-1"><i class="ri-forbid-line"></i><span>${escapeHtml(msg.deleted_label || 'This message was deleted')}</span></div>`;
        } else {
            let attachHtml = '';
            if (msg.attachment) {
                if (msg.attachment_type === 'image') {
                    attachHtml = `<div class="mb-2"><div class="open-secure-doc" data-msg-id="${msg.id}" data-name="${escapeHtml(msg.attachment_name || 'Image')}" style="cursor:pointer; position:relative; display:inline-block;"><img src="${msg.attachment}" class="rounded-3 img-fluid" style="max-height:220px; max-width:280px; object-fit:cover;" oncontextmenu="return false;" draggable="false"><span class="badge bg-dark bg-opacity-75 position-absolute bottom-0 end-0 m-1" style="font-size:10px;"><i class="ri-zoom-in-line"></i> View</span></div></div>`;
                } else if (msg.attachment_type === 'video') {
                    attachHtml = `<div class="mb-2"><div class="open-secure-doc p-2 rounded-3 bg-dark text-white d-flex align-items-center gap-2" data-msg-id="${msg.id}" data-name="${escapeHtml(msg.attachment_name || 'Video')}" style="cursor:pointer;"><i class="ri-play-circle-fill fs-3 text-success"></i><div><div class="small fw-semibold">${escapeHtml(msg.attachment_name || 'Protected Video')}</div><div style="font-size:10.5px; opacity:0.8;">Click to play inside viewer (No Download)</div></div></div></div>`;
                } else {
                    const iconCls = msg.attachment_type === 'pdf' ? 'ri-file-pdf-2-fill text-danger' : 'ri-file-word-2-fill text-primary';
                    attachHtml = `<div class="mb-2"><div class="open-secure-doc d-flex align-items-center gap-2 p-2 rounded-3 bg-light border text-dark" data-msg-id="${msg.id}" data-name="${escapeHtml(msg.attachment_name || 'Document')}" style="cursor:pointer;"><i class="${iconCls} fs-4"></i><div><div class="small fw-semibold">${escapeHtml(msg.attachment_name || 'Document')}</div><div class="text-primary" style="font-size:10.5px;"><i class="ri-eye-line"></i> Open inside software (Protected • No Download)</div></div></div></div>`;
                }
            }
            bodyHtml = attachHtml + (msg.message ? `<div style="white-space: pre-wrap;">${escapeHtml(msg.message)}</div>` : '');
        }

        const senderHtml = msg.is_mine ? '' : `
            <div class="wa-sender">
                <span>${escapeHtml(msg.sender_name)}</span>
                <span class="badge bg-light text-muted border" style="font-size:9.5px; font-weight:500;">${escapeHtml(msg.sender_role)}</span>
                ${!msg.is_active_member ? '<span class="badge bg-secondary-subtle text-secondary" style="font-size:9.5px;">Previously Assigned</span>' : ''}
            </div>`;

        const tickHtml = (msg.is_mine && !msg.deleted_for_everyone) ? `<span class="wa-tick-wrap" data-tick-for="${msg.id}">${renderTickHtml(msg.tick_status || 'sent')}</span>` : '';
        const infoBtnHtml = !msg.deleted_for_everyone ? `<button type="button" class="wa-action-pill info-pill open-msg-info" data-msg-id="${msg.id}" title="Message Info (Delivered & Read Timings)"><i class="ri-information-line"></i></button>` : '';
        const deleteHtml = `<button type="button" class="wa-action-pill del-pill delete-chat-msg" data-msg-id="${msg.id}" data-can-everyone="${msg.can_delete_everyone ? '1' : '0'}" data-has-file="${msg.has_attachment ? '1' : '0'}" data-already-deleted="${msg.deleted_for_everyone ? '1' : '0'}" title="Delete Message (Delete for Me / Delete for Everyone)"><i class="ri-delete-bin-line"></i></button>`;

        const html = `
            <div class="wa-row ${msg.is_mine ? 'mine' : 'theirs'}" data-msg-id="${msg.id}">
                <div class="wa-bubble ${msg.deleted_for_everyone ? 'fst-italic text-muted' : ''}">
                    ${senderHtml}
                    <div class="wa-bubble-content">${bodyHtml}</div>
                    <div class="wa-meta">
                        <span>${escapeHtml(msg.time_label)}</span>
                        ${tickHtml}
                        <span class="wa-msg-actions">
                            ${infoBtnHtml}
                            ${deleteHtml}
                        </span>
                    </div>
                </div>
            </div>`;

        $('#waMessagesBox').append(html);
        if (msg.id > waLastMsgId) waLastMsgId = msg.id;
        scrollWaToBottom();
    }

    function pollWaMessages() {
        if (!$('#tab-chat').hasClass('active')) return;
        $.get(`/projects/${projectId}/chat/messages`, { after_id: waLastMsgId }, function (res) {
            if (res && res.success) {
                if (Array.isArray(res.messages)) {
                    res.messages.forEach(appendWaMessage);
                }
                // Live update WhatsApp delivery / blue read ticks
                if (res.tick_updates) {
                    Object.keys(res.tick_updates).forEach(mid => {
                        $(`.wa-tick-wrap[data-tick-for="${mid}"]`).html(renderTickHtml(res.tick_updates[mid]));
                    });
                }
                // Live update any message deleted for everyone -> show WhatsApp tombstone immediately!
                if (res.deleted_updates) {
                    Object.keys(res.deleted_updates).forEach(mid => {
                        markBubbleAsDeleted(mid, res.deleted_updates[mid]);
                    });
                }
                $('#waUnreadBadge').addClass('d-none').text('0');
            }
        });
    }

    /* ================================================================
       IN-APP PROTECTED DOCUMENT / PDF / IMAGE VIEWER (ZERO DOWNLOAD)
    ================================================================ */
    let currentPdfDoc = null;
    let currentPdfScale = 1.25;
    let currentWatermarkText = '';

    function renderWatermark(text) {
        currentWatermarkText = text || '';
        const layer = $('#svWatermarkLayer');
        let wmHtml = '';
        for (let i = 0; i < 12; i++) {
            wmHtml += `<div class="secure-watermark-text">${escapeHtml(currentWatermarkText)}</div>`;
        }
        layer.html(wmHtml).removeClass('d-none');
    }

    async function renderPdfPages(pdfDoc, scale) {
        const stage = document.getElementById('svStage');
        stage.innerHTML = '';
        $('#svPageInfo').text(`PDF (${pdfDoc.numPages} page${pdfDoc.numPages > 1 ? 's' : ''})`);

        for (let num = 1; num <= pdfDoc.numPages; num++) {
            const page = await pdfDoc.getPage(num);
            const viewport = page.getViewport({ scale: scale });
            const canvas = document.createElement('canvas');
            canvas.width = viewport.width;
            canvas.height = viewport.height;
            canvas.className = 'shadow rounded mb-3 bg-white';
            canvas.style.maxWidth = '100%';
            canvas.oncontextmenu = () => false;

            const ctx = canvas.getContext('2d');
            await page.render({ canvasContext: ctx, viewport: viewport }).promise;

            // Draw subtle permanent diagonal watermark right onto the PDF canvas
            if (currentWatermarkText) {
                ctx.save();
                ctx.translate(canvas.width / 2, canvas.height / 2);
                ctx.rotate(-Math.PI / 6);
                ctx.font = 'bold 20px Inter, sans-serif';
                ctx.fillStyle = 'rgba(100, 116, 139, 0.22)';
                ctx.textAlign = 'center';
                ctx.fillText(currentWatermarkText, 0, 0);
                ctx.restore();
            }

            stage.appendChild(canvas);
        }
    }

    $(document).on('click', '.open-secure-doc', function () {
        const msgId = $(this).data('msg-id');
        const name = $(this).data('name') || 'Protected File';
        currentPdfDoc = null;
        currentPdfScale = 1.25;

        $('#svTitle').text(name || 'Document');
        $('#svPdfControls').addClass('d-none').removeClass('d-flex');
        $('#svStage').html('<div class="text-muted py-5 text-center"><div class="spinner-border spinner-border-sm me-2 text-primary"></div>Loading document preview...</div>');

        const modalEl = document.getElementById('secureViewerModal');
        const bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
        bsModal.show();

        $.get(`/projects/${projectId}/chat/preview/${msgId}`, function (res) {
            if (!res || !res.success) {
                $('#svStage').html('<div class="text-danger py-5">Unable to load file.</div>');
                return;
            }
            $('#svTitle').text(res.name || 'Document');
            const downloadUrl = res.download_url || (res.file_url + (res.file_url.includes('?') ? '&' : '?') + 'download=1');
            $('#svWorkspaceDownloadBtn').attr('href', downloadUrl).attr('download', res.name || 'download').removeClass('d-none');

            if (res.mode === 'image') {
                $('#svStage').html(`<img src="${res.file_url}" class="img-fluid rounded shadow" style="max-height:72vh; object-fit:contain;" oncontextmenu="return false;" draggable="false">`);
            } else if (res.mode === 'video') {
                $('#svStage').html(`<video controls controlsList="nodownload noplaybackrate" disablePictureInPicture oncontextmenu="return false;" class="rounded shadow" style="max-height:72vh; max-width:100%;"><source src="${res.file_url}"></video>`);
            } else if (res.mode === 'pdf') {
                if (typeof pdfjsLib !== 'undefined') {
                    $('#svPdfControls').removeClass('d-none').addClass('d-flex');
                    pdfjsLib.getDocument({ url: res.file_url, withCredentials: true }).promise.then(pdf => {
                        currentPdfDoc = pdf;
                        renderPdfPages(pdf, currentPdfScale);
                    }).catch(() => {
                        $('#svStage').html('<div class="text-warning py-5">Unable to render PDF canvas.</div>');
                    });
                } else {
                    $('#svStage').html(`<iframe src="${res.file_url}#toolbar=0&navpanes=0&scrollbar=1" style="width:100%; height:72vh; border:none; background:#fff;"></iframe>`);
                }
            } else {
                $('#svStage').html(`<div class="bg-white text-dark rounded-3 shadow p-4 w-100" style="max-width:860px; min-height:55vh;">${res.html}</div>`);
            }
        }).fail(function () {
            $('#svStage').html('<div class="text-danger py-5">Access denied or file not found.</div>');
        });
    });

    $('#svZoomIn').on('click', function () {
        if (!currentPdfDoc) return;
        currentPdfScale = Math.min(2.4, currentPdfScale + 0.25);
        renderPdfPages(currentPdfDoc, currentPdfScale);
    });
    $('#svZoomOut').on('click', function () {
        if (!currentPdfDoc) return;
        currentPdfScale = Math.max(0.75, currentPdfScale - 0.25);
        renderPdfPages(currentPdfDoc, currentPdfScale);
    });
    $('#secureViewerModal').on('hidden.bs.modal', function () {
        $('#svWatermarkLayer').addClass('d-none').empty();
        $('#svStage').empty();
        currentPdfDoc = null;
    });

    /* ================================================================
       WHATSAPP-STYLE MESSAGE INFO MODAL (DELIVERED TO & READ BY TIMINGS)
    ================================================================ */
    $(document).on('click', '.open-msg-info', function () {
        const msgId = $(this).data('msg-id');
        $('#waMsgInfoBody').html('<div class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm me-2"></div>Loading timings...</div>');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('waMsgInfoModal')).show();

        $.get(`/projects/${projectId}/chat/messages/${msgId}/info`, function (res) {
            if (!res || !res.success) {
                $('#waMsgInfoBody').html('<div class="text-danger text-center py-3">Failed to load message info.</div>');
                return;
            }

            const renderUserList = (items, emptyText, showReadTime) => {
                if (!items || items.length === 0) {
                    return `<div class="text-muted small py-2">${emptyText}</div>`;
                }
                return items.map(u => `
                    <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <img src="${u.avatar}" class="rounded-circle" width="34" height="34" style="object-fit:cover;">
                            <div>
                                <div class="fw-semibold small">${escapeHtml(u.name)}</div>
                                <div class="text-muted" style="font-size:11px;">${escapeHtml(u.role)}</div>
                            </div>
                        </div>
                        <div class="text-end" style="font-size:11.5px;">
                            ${showReadTime && u.read_at ? `<div class="text-primary fw-semibold"><i class="ri-check-double-line"></i> Read: ${escapeHtml(u.read_at)}</div>` : ''}
                            ${u.delivered_at ? `<div class="text-muted"><i class="ri-check-double-line"></i> Delivered: ${escapeHtml(u.delivered_at)}</div>` : '<div class="text-muted">Not delivered yet</div>'}
                        </div>
                    </div>
                `).join('');
            };

            const html = `
                <div class="p-3 rounded-3 mb-3" style="background:#efeae2;">
                    <div class="p-2 rounded-3 bg-white shadow-sm small">
                        <div class="fw-bold text-success mb-1">${escapeHtml(res.sender_name)} • <span class="text-muted fw-normal">${escapeHtml(res.sent_at)}</span></div>
                        ${res.attachment ? `<div class="text-primary small mb-1"><i class="ri-attachment-2"></i> ${escapeHtml(res.attachment)}</div>` : ''}
                        <div>${escapeHtml(res.message_text || '(File Attachment)')}</div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="fw-bold small text-primary mb-1"><i class="ri-check-double-line wa-tick-read fs-6"></i> Read By (${res.read_by.length})</div>
                    ${renderUserList(res.read_by, 'No one has read this message yet.', true)}
                </div>

                <div class="mb-3">
                    <div class="fw-bold small text-secondary mb-1"><i class="ri-check-double-line wa-tick-delivered fs-6"></i> Delivered To (${res.delivered_to.length})</div>
                    ${renderUserList(res.delivered_to, 'No pending unread deliveries.', false)}
                </div>

                <div>
                    <div class="fw-bold small text-muted mb-1"><i class="ri-check-line wa-tick-sent fs-6"></i> Pending Delivery (${res.pending.length})</div>
                    ${renderUserList(res.pending, 'Delivered to everyone!', false)}
                </div>
            `;
            $('#waMsgInfoBody').html(html);
        }).fail(() => {
            $('#waMsgInfoBody').html('<div class="text-danger text-center py-3">Unable to load message info.</div>');
        });
    });

    /* ================================================================
       WHATSAPP-STYLE DELETE FOR ME / DELETE FOR EVERYONE
    ================================================================ */
    let pendingDeleteMsgId = null;

    $(document).on('click', '.delete-chat-msg', function () {
        pendingDeleteMsgId = $(this).attr('data-msg-id');
        const canEveryone = $(this).attr('data-can-everyone') === '1';
        const hasFile = $(this).attr('data-has-file') === '1';
        const alreadyDeleted = $(this).attr('data-already-deleted') === '1';

        if (canEveryone && !alreadyDeleted) {
            $('#waConfirmDeleteEveryone').removeClass('d-none');
            $('#waDeleteHint').text('Choose whether to remove this message for everyone (shows "deleted" notice) or only for yourself:');
        } else {
            $('#waConfirmDeleteEveryone').addClass('d-none');
            $('#waDeleteHint').text(
                alreadyDeleted
                    ? 'Remove this deleted message notice from your chat view?'
                    : (hasFile
                        ? 'Only Admin can delete shared files/documents for everyone. You can hide it for yourself using "Delete for Me".'
                        : 'You can hide this message from your own view using "Delete for Me".')
            );
        }

        bootstrap.Modal.getOrCreateInstance(document.getElementById('waDeleteModal')).show();
    });

    function executeChatDelete(scope) {
        if (!pendingDeleteMsgId) return;
        const msgId = pendingDeleteMsgId;
        const delModal = bootstrap.Modal.getInstance(document.getElementById('waDeleteModal'));
        if (delModal) delModal.hide();

        $.ajax({
            url: `/projects/${projectId}/chat/messages/${msgId}`,
            type: 'DELETE',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: { scope: scope },
            success: function (res) {
                if (res && res.scope === 'me') {
                    $(`#waMessagesBox .wa-row[data-msg-id="${msgId}"]`).fadeOut(200, function () { $(this).remove(); });
                    $(`#waSharedFilesList .open-secure-doc[data-msg-id="${msgId}"]`).remove();
                } else if (res && res.scope === 'everyone') {
                    markBubbleAsDeleted(msgId, res.deleted_label);
                }
            },
            error: function (xhr) {
                const err = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Unable to delete message.';
                Swal.fire('Restricted', err, 'error');
            }
        });
    }

    $('#waConfirmDeleteEveryone').on('click', function () { executeChatDelete('everyone'); });
    $('#waConfirmDeleteMe').on('click', function () { executeChatDelete('me'); });

    /* ================================================================
       DLP ANTI-SCREENSHOT / ANTI-PRINT / ANTI-SAVE SHIELD
    ================================================================ */
    function isProtectedContextActive() {
        return $('#tab-chat').hasClass('active') || $('#secureViewerModal').hasClass('show');
    }

    function triggerDlpShield(reason) {
        $('#waProtectedArea, #svStage').addClass('dlp-blurred');
        $('#svBlurCurtain').removeClass('d-none');
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText('Restricted content — copying & screenshots disabled.').catch(() => {});
        }
        Swal.fire({
            icon: 'warning',
            title: 'Action Restricted',
            text: reason || 'Screenshots, downloading, copying, and printing are restricted on Project Chat & Documents.',
            timer: 2500,
            showConfirmButton: false
        }).then(() => {
            $('#waProtectedArea, #svStage').removeClass('dlp-blurred');
            $('#svBlurCurtain').addClass('d-none');
        });
    }

    document.addEventListener('keydown', function (e) {
        if (!isProtectedContextActive()) return;
        const key = (e.key || '').toLowerCase();
        const isCtrlOrMeta = e.ctrlKey || e.metaKey;

        // Block PrintScreen, Ctrl+P (Print), Ctrl+S (Save), Ctrl+U (Source), Ctrl+Shift+S / Meta+Shift+S (Snipping)
        if (key === 'printscreen' || e.keyCode === 44) {
            e.preventDefault();
            triggerDlpShield('Screenshots are restricted on Project Chat & Documents.');
        } else if (isCtrlOrMeta && (key === 'p' || key === 's' || key === 'u')) {
            e.preventDefault();
            triggerDlpShield('Saving & Printing protected chat documents is restricted.');
        } else if ((e.metaKey || e.ctrlKey) && e.shiftKey && (key === 's' || key === 'i' || key === 'c')) {
            e.preventDefault();
            triggerDlpShield('Screen capture & developer inspection are restricted here.');
        }
    }, true);

    document.addEventListener('keyup', function (e) {
        if (!isProtectedContextActive()) return;
        if (e.key === 'PrintScreen' || e.keyCode === 44) {
            triggerDlpShield('Screenshots are restricted on Project Chat & Documents.');
        }
    }, true);

    // Anti-Snipping Tool: Automatically blur protected document viewer when window loses focus
    window.addEventListener('blur', function () {
        if ($('#secureViewerModal').hasClass('show')) {
            $('#svStage').addClass('dlp-blurred');
            $('#svBlurCurtain').removeClass('d-none');
        }
    });
    window.addEventListener('focus', function () {
        if ($('#secureViewerModal').hasClass('show')) {
            $('#svStage').removeClass('dlp-blurred');
            $('#svBlurCurtain').addClass('d-none');
        }
    });

    // =========================================================================
    // UNIVERSAL TAB SYNC & PERSISTENCE (Sync active tab to URL query & history)
    // =========================================================================
    $(document).on('shown.bs.tab', '#workspaceTabs button[data-bs-toggle="tab"]', function (e) {
        const targetId = $(e.target).data('bs-target');
        if (targetId) {
            const tabKey = targetId.replace('#tab-', '').replace('#', '');
            try {
                const url = new URL(window.location.href);
                url.searchParams.set('tab', tabKey);
                window.history.replaceState({ tab: tabKey }, '', url.pathname + url.search);
            } catch (err) {}
        }
    });

    // On page load: auto-activate tab if requested via URL hash or search param
    try {
        const urlParams = new URLSearchParams(window.location.search);
        const reqTab = urlParams.get('tab') || window.location.hash.replace('#tab-', '').replace('#', '');
        if (reqTab) {
            const targetBtn = document.querySelector(`#workspaceTabs button[data-bs-target="#tab-${reqTab}"]`)
                           || document.getElementById(`${reqTab}-tab-btn`)
                           || document.getElementById(`tab-${reqTab}-btn`);
            if (targetBtn && !targetBtn.classList.contains('active')) {
                new bootstrap.Tab(targetBtn).show();
            }
        }
    } catch (err) {}

    $('#chat-tab-btn').on('shown.bs.tab', function () {
        scrollWaToBottom();
        pollWaMessages();
    });

    // Hash specific shortcuts
    if (window.location.hash === '#chat') {
        const chatBtn = document.getElementById('chat-tab-btn');
        if (chatBtn) new bootstrap.Tab(chatBtn).show();
    } else if (window.location.hash === '#social_analytics' || window.location.hash === '#tab-social-analytics') {
        const saBtn = document.getElementById('social-analytics-tab-btn');
        if (saBtn) new bootstrap.Tab(saBtn).show();
    }

    // =========================================================================
    // PROJECT MEETING MOMENTS (MOM) FILTER & MODAL
    // =========================================================================
    $('#wsMomTypeFilter').on('change', function () {
        const val = $(this).val() || 'all';
        $('.ws-mom-card').each(function () {
            $(this).toggle(val === 'all' || $(this).data('disc-type') === val);
        });
    });

    $(document).on('click', '.ws-open-mom-btn', function () {
        const id = $(this).data('id');
        $('#wsMomForm').attr('action', `/meetings/${id}/minutes`);
        $('#wsMomTitleDisplay').text($(this).data('title') || '');
        $('#ws_mom_discussion').val($(this).data('discussion') || 'employee_discussion');
        $('#ws_mom_minutes').val($(this).data('minutes') || '');
        $('#ws_mom_actions').val($(this).data('actions') || '');
        $('#ws_mom_visible').prop('checked', Number($(this).data('visible')) === 1);
        $('#ws_mom_completed').prop('checked', $(this).data('status') !== 'completed');
    });

    // =========================================================================
    // WORKSPACE DEDICATED CLIENT CHAT + FORWARD TO EMPLOYEE TEAM GROUP
    // =========================================================================
    @if($access['canAccessClientChat'])
    let wsClientLastId = 0;
    let wsClientIds = new Set();
    let wsClientDateDiv = '';
    let wsClientForwardMsgId = null;
    const canForwardInWs = {{ $access['canForwardClientChat'] ? 'true' : 'false' }};
    const wsClientClientId = {{ (int)($project->client_id ?? 0) }};

    function renderWsClientBubble(m) {
        if (m.deleted_for_everyone) {
            return `<div class="small fst-italic text-muted py-1"><i class="ri-forbid-line me-1"></i>${escapeHtml(m.deleted_label || 'This message was deleted')}</div>
                <div class="wa-meta"><span>${escapeHtml(m.time_label)}</span></div>`;
        }
        const isClient = (m.sender_role === 'Client') || (Number(m.sender_id) === wsClientClientId);
        const senderBadgeCls = isClient ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-success-subtle text-success border border-success-subtle';
        const senderHeaderCls = isClient ? 'client-sender' : 'staff-sender';
        const senderHdr = !m.is_mine
            ? `<div class="wa-sender ${senderHeaderCls}"><span>${escapeHtml(m.sender_name)}</span><span class="badge ${senderBadgeCls}" style="font-size:9.5px; font-weight:600;">${escapeHtml(m.sender_role || (isClient ? 'Client' : 'Employee'))}</span></div>`
            : '';
        let attachHtml = '';
        if (m.attachment_url) {
            if (m.is_image) {
                attachHtml = `<div class="wa-attachment-wrap mb-1"><img src="${m.attachment_url}" class="wa-attachment-img open-secure-doc" data-msg-id="${m.id}" data-name="${escapeHtml(m.attachment_name || 'Protected Image')}" alt="Shared Image" draggable="false"></div>`;
            } else {
                attachHtml = `<div class="wa-file-card open-secure-doc mb-1" data-msg-id="${m.id}" data-name="${escapeHtml(m.attachment_name || 'Protected File')}" style="cursor:pointer;">
                    <i class="ri-file-text-fill text-primary fs-3"></i>
                    <div class="min-w-0 flex-grow-1"><div class="fw-semibold small text-truncate">${escapeHtml(m.attachment_name || 'Document')}</div><div class="text-muted" style="font-size:10.5px;">Click to view securely in-app</div></div>
                </div>`;
            }
        }
        const fwdBtn = (canForwardInWs && m.can_forward)
            ? `<button type="button" class="wa-action-pill ws-client-fwd-btn" data-id="${m.id}" data-preview="${escapeHtml(m.message || m.attachment_name || 'Attachment')}" title="Forward to Employee Team Group" style="color:#2563eb;"><i class="ri-share-forward-line"></i></button>`
            : '';
        const infoBtn = `<button type="button" class="wa-action-pill info-pill open-msg-info" data-msg-id="${m.id}" title="Message Info (Timings)"><i class="ri-information-line"></i></button>`;
        const delBtn = (m.can_delete_everyone || m.can_delete_for_everyone)
            ? `<button type="button" class="wa-action-pill del-pill delete-chat-msg" data-msg-id="${m.id}" data-can-everyone="${m.can_delete_everyone ? '1' : '0'}" data-has-file="${m.has_attachment ? '1' : '0'}" data-already-deleted="${m.deleted_for_everyone ? '1' : '0'}" title="Delete Message"><i class="ri-delete-bin-line"></i></button>`
            : '';
        const textHtml = m.message ? `<div class="wa-text">${escapeHtml(m.message)}</div>` : '';
        return `${senderHdr}${attachHtml}${textHtml}
            <div class="wa-meta">
                <span>${escapeHtml(m.time_label)}</span>
                <span class="wa-msg-actions">
                    ${fwdBtn}
                    ${infoBtn}
                    ${delBtn}
                </span>
            </div>`;
    }

    function appendWsClientMsg(m) {
        if (wsClientIds.has(Number(m.id))) return;
        wsClientIds.add(Number(m.id));
        if (Number(m.id) > wsClientLastId) wsClientLastId = Number(m.id);
        const $box = $('#wsClientMessagesBox');
        $box.find('.ws-cli-empty').remove();
        if (m.date_label && m.date_label !== wsClientDateDiv) {
            wsClientDateDiv = m.date_label;
            $box.append(`<div class="wa-date-divider">${escapeHtml(m.date_label)}</div>`);
        }
        const isClient = (m.sender_role === 'Client') || (Number(m.sender_id) === wsClientClientId);
        const rowCls = m.is_mine ? 'mine' : ('theirs ' + (isClient ? 'is-client' : 'is-staff'));
        $box.append(`<div class="wa-row wa-msg-row ${rowCls}" data-client-msg-id="${m.id}"><div class="wa-bubble ${m.deleted_for_everyone ? 'wa-deleted-bubble fst-italic text-muted' : ''}">${renderWsClientBubble(m)}</div></div>`);
        const el = document.getElementById('wsClientMessagesBox');
        if (el) el.scrollTop = el.scrollHeight;
    }

    function pollWsClientChat(isInitial = false) {
        if (!$('#tab-client-chat').hasClass('active') && !isInitial) return;
        $.get(`/projects/${projectId}/chat/messages`, { after_id: isInitial ? 0 : wsClientLastId, channel: 'client' }, function (res) {
            if (!res || !res.success) return;
            if (isInitial) {
                $('#wsClientMessagesBox').empty();
                if (!res.messages || !res.messages.length) {
                    $('#wsClientMessagesBox').html('<div class="ws-cli-empty text-center text-muted my-auto py-5 small"><i class="ri-customer-service-2-line display-4 d-block mb-2 text-primary opacity-50"></i><div class="fw-semibold fs-6">Start Direct Conversation with Client</div><div class="text-muted mt-1">Messages and protected files sent here are visible to the Client and authorized project team.</div></div>');
                }
            }
            (res.messages || []).forEach(appendWsClientMsg);
            $('#waClientUnreadBadge').addClass('d-none').text('0');
        });
    }

    $('#client-chat-tab-btn').on('shown.bs.tab', function () {
        pollWsClientChat(wsClientIds.size === 0);
    });
    if ($('#tab-client-chat').hasClass('active')) {
        pollWsClientChat(true);
    }
    setInterval(() => pollWsClientChat(false), 5000);

    $('#wsClientAttachInput').on('change', function () {
        if (this.files[0]) {
            $('#wsClientFileName').text(this.files[0].name);
            $('#wsClientFileChip').removeClass('d-none').addClass('d-flex');
        }
    });
    $('#wsClientClearFile').on('click', function () {
        $('#wsClientAttachInput').val('');
        $('#wsClientFileChip').addClass('d-none').removeClass('d-flex');
    });
    $('#wsClientMessageInput').on('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            $('#wsClientChatForm').trigger('submit');
        }
    });
    $('#wsClientChatForm').on('submit', function (e) {
        e.preventDefault();
        const msgVal = $('#wsClientMessageInput').val().trim();
        const hasFile = $('#wsClientAttachInput')[0] && $('#wsClientAttachInput')[0].files.length > 0;
        if (!msgVal && !hasFile) return;
        const fd = new FormData(this);
        $('#wsClientSendBtn').prop('disabled', true);
        $.ajax({
            url: `/projects/${projectId}/chat/send`,
            type: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            success: function (res) {
                if (res && res.success && res.message) {
                    appendWsClientMsg(res.message);
                    $('#wsClientMessageInput').val('');
                    $('#wsClientAttachInput').val('');
                    $('#wsClientFileChip').addClass('d-none').removeClass('d-flex');
                }
            },
            error: function (xhr) {
                Swal.fire('Error', (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to send', 'error');
            },
            complete: function () { $('#wsClientSendBtn').prop('disabled', false); }
        });
    });

    $(document).on('click', '.ws-client-fwd-btn', function (e) {
        e.stopPropagation();
        wsClientForwardMsgId = $(this).data('id');
        $('#wsForwardPreview').text($(this).data('preview') || 'Shared attachment');
        $('#wsForwardNote').val('');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('wsForwardMsgModal')).show();
    });

    $('#wsConfirmForwardBtn').on('click', function () {
        if (!wsClientForwardMsgId) return;
        const $b = $(this).prop('disabled', true);
        $.ajax({
            url: `/projects/${projectId}/chat/messages/${wsClientForwardMsgId}/forward`,
            type: 'POST',
            data: { _token: $('meta[name="csrf-token"]').attr('content'), forward_note: $('#wsForwardNote').val() },
            success: function (res) {
                const inst = bootstrap.Modal.getInstance(document.getElementById('wsForwardMsgModal'));
                if (inst) inst.hide();
                Swal.fire('Forwarded!', (res && res.notice) ? res.notice : 'Forwarded to Team Chat!', 'success');
            },
            error: function (xhr) {
                Swal.fire('Error', (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Unable to forward', 'error');
            },
            complete: function () { $b.prop('disabled', false); }
        });
    });
    @endif

    // =========================================================================
    // DEVELOPMENT GIT REPOSITORY LINKS & CODE PUSH HISTORY
    // =========================================================================
    @if($category === 'development')
    const projectWebRepoUrl = @json($project->git_repo_url ?? '');
    const projectMobileRepoUrl = @json($project->git_mobile_repo_url ?? '');

    $('#add_git_repo_target').on('change', function () {
        const target = $(this).val();
        if (target === 'mobile' && projectMobileRepoUrl) {
            $('#add_git_repo_url').val(projectMobileRepoUrl);
        } else if (target === 'web' && projectWebRepoUrl) {
            $('#add_git_repo_url').val(projectWebRepoUrl);
        }
    });

    function filterGitLogsTable() {
        const repoVal = $('#gitRepoFilter').val() || 'all';
        const q = ($('#gitLogSearchInput').val() || '').trim().toLowerCase();
        $('#gitLogsTable tbody tr.git-log-row').each(function () {
            const rowRepo = $(this).data('repo');
            const rowText = String($(this).data('search') || '');
            const repoMatch = (repoVal === 'all' || rowRepo === repoVal);
            const qMatch = (!q || rowText.indexOf(q) !== -1);
            $(this).toggle(repoMatch && qMatch);
        });
    }
    $('#gitRepoFilter').on('change', filterGitLogsTable);
    $('#gitLogSearchInput').on('input', filterGitLogsTable);

    $(document).on('click', '.copy-git-url-btn', function () {
        const $btn = $(this);
        const val = $btn.data('url') || '';
        if (!val) return;
        const origHtml = $btn.html();
        const done = () => {
            $btn.html('<i class="ri-check-line text-success me-1"></i> Copied!');
            setTimeout(() => $btn.html(origHtml), 1400);
        };
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(val).then(done).catch(done);
        } else {
            const ta = document.createElement('textarea');
            ta.value = val;
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
            done();
        }
    });

    $('#addExtraRepoRowBtn').on('click', function () {
        $('#extraReposContainer').append(`
            <div class="row g-2 align-items-center extra-repo-row">
                <div class="col-md-4">
                    <input type="text" name="extra_repo_labels[]" class="form-control form-control-sm" placeholder="Label (e.g. Admin Panel)">
                </div>
                <div class="col-md-7">
                    <input type="text" name="extra_repo_urls[]" class="form-control form-control-sm" placeholder="https://github.com/org/repo">
                </div>
                <div class="col-md-1 text-end">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-extra-repo-row"><i class="ri-close-line"></i></button>
                </div>
            </div>
        `);
    });
    $(document).on('click', '.remove-extra-repo-row', function () {
        $(this).closest('.extra-repo-row').remove();
    });

    $(document).on('click', '.edit-git-log-btn', function () {
        const id = $(this).data('id');
        $('#editGitLogForm').attr('action', `/projects/${projectId}/git/logs/${id}`);
        $('#eg_repo_target').val($(this).data('repo-target'));
        $('#eg_repo_url').val($(this).data('repo-url') || '');
        $('#eg_branch').val($(this).data('branch') || 'main');
        $('#eg_commit').val($(this).data('commit') || '');
        $('#eg_pushed_at').val($(this).data('pushed-at') || '');
        $('#eg_title').val($(this).data('title') || '');
        $('#eg_details').val($(this).data('details') || '');
        $('#eg_files').val($(this).data('files') || '');
    });
    @endif

    if ($('#tab-chat').length && $('#tab-chat').hasClass('active')) {
        scrollWaToBottom();
        pollWaMessages();
    }

    if ($('#tab-chat').length) {
        setInterval(pollWaMessages, 5000);
    }

    // =========================================================================
    // PROJECT CREDENTIALS VAULT & PASSWORD CHANGE HISTORY
    // =========================================================================
    @if($access['canViewCredentials'] || $access['canViewCredentialHistory'])
    const credHistoriesMap = @json($credHistoriesMap ?? []);

    function filterCredentialsTable() {
        const typeVal = $('#credTypeFilter').val() || 'all';
        const q = ($('#credSearchInput').val() || '').trim().toLowerCase();
        $('#credentialsTable tbody tr.cred-row').each(function () {
            const rowType = $(this).data('type');
            const rowText = String($(this).data('search') || '');
            const typeMatch = (typeVal === 'all' || rowType === typeVal);
            const qMatch = (!q || rowText.indexOf(q) !== -1);
            $(this).toggle(typeMatch && qMatch);
        });
    }

    $('#credTypeFilter').on('change', filterCredentialsTable);
    $('#credSearchInput').on('input', filterCredentialsTable);
    $(document).on('click', '.cred-quick-pill', function () {
        const t = $(this).data('type');
        $('#credTypeFilter').val(t).trigger('change');
    });

    // Show / Hide masked password in table, history tab, or history modal
    $(document).on('click', '.toggle-secret-btn', function () {
        const $btn = $(this);
        let $target = $btn.siblings('.cred-secret-display').first();
        if (!$target.length) {
            $target = $btn.closest('div').parent().find('.cred-secret-display').first();
        }
        if (!$target.length) return;
        const isVisible = String($target.attr('data-visible')) === '1';
        if (isVisible) {
            $target.text('••••••••••••').attr('data-visible', '0');
            $btn.find('i').removeClass('ri-eye-off-line').addClass('ri-eye-line');
        } else {
            $target.text($target.attr('data-secret') || '').attr('data-visible', '1');
            $btn.find('i').removeClass('ri-eye-line').addClass('ri-eye-off-line');
        }
    });

    // Show / Hide password input inside Add/Edit modal
    $(document).on('click', '.toggle-input-eye', function () {
        const $input = $($(this).data('target'));
        if (!$input.length) return;
        const isPass = $input.attr('type') === 'password';
        $input.attr('type', isPass ? 'text' : 'password');
        $(this).find('i').toggleClass('ri-eye-line ri-eye-off-line');
    });

    // 1-Click Copy Username / Password
    $(document).on('click', '.copy-secret-btn', function () {
        const $btn = $(this);
        const val = $btn.attr('data-copy') || '';
        if (!val) return;
        const origHtml = $btn.html();
        const onCopied = () => {
            $btn.html('<i class="ri-check-line text-success"></i>');
            setTimeout(() => $btn.html(origHtml), 1400);
        };
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(val).then(onCopied).catch(onCopied);
        } else {
            const ta = document.createElement('textarea');
            ta.value = val;
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
            onCopied();
        }
    });

    // Populate Edit Credential Modal
    $(document).on('click', '.edit-cred-btn', function () {
        const id = $(this).data('id');
        $('#editCredentialForm').attr('action', `/projects/${projectId}/credentials/${id}`);
        $('#ec_type').val($(this).data('type'));
        $('#ec_title').val($(this).data('title'));
        $('#ec_url').val($(this).data('url') || '');
        $('#ec_username').val($(this).data('username') || '');
        $('#ec_password').val('').attr('type', 'password');
        $('#ec_reason').val('');
        $('#ec_notes').val($(this).data('notes') || '');
    });

    // Populate Per-Credential Password Change History Modal
    $(document).on('click', '.cred-history-btn', function () {
        const id = $(this).data('id');
        const title = $(this).data('title') || '';
        const typeLabel = $(this).data('type-label') || '';
        $('#ch_subtitle').text(typeLabel + ' • ' + title);

        const list = credHistoriesMap[id] || [];
        if (!list.length) {
            $('#ch_body').html('<div class="text-center text-muted py-4">No change history logged for this credential yet.</div>');
            return;
        }

        let html = `
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Action</th>
                            <th>Changed By &amp; Date/Time</th>
                            <th>Old → New Username</th>
                            <th>Old Password</th>
                            <th>New Password</th>
                            <th>Reason</th>
                        </tr>
                    </thead>
                    <tbody>`;

        list.forEach((item, idx) => {
            const badgeCls = item.action === 'created' ? 'bg-success' : (item.action === 'deleted' ? 'bg-danger' : 'bg-primary');
            const oldU = escapeHtml(item.old_username || '-');
            const newU = escapeHtml(item.new_username || '-');
            const userHtml = (item.old_username !== item.new_username)
                ? `<div class="text-muted small">Old: <code>${oldU}</code></div><div class="text-success small">New: <code>${newU}</code></div>`
                : `<code>${newU}</code>`;

            const oldPassAttr = escapeHtml(item.old_password || '');
            const newPassAttr = escapeHtml(item.new_password || '');

            const oldPassHtml = item.old_password
                ? `<div class="d-flex align-items-center justify-content-between gap-1 bg-danger-subtle rounded px-2 py-1">
                        <code class="cred-secret-display text-dark" data-secret="${oldPassAttr}" data-visible="0">••••••••</code>
                        <div class="d-flex gap-1">
                            <button type="button" class="btn btn-sm btn-link text-danger p-0 toggle-secret-btn" title="Show/Hide"><i class="ri-eye-line"></i></button>
                            <button type="button" class="btn btn-sm btn-link text-secondary p-0 copy-secret-btn" data-copy="${oldPassAttr}" title="Copy"><i class="ri-file-copy-line"></i></button>
                        </div>
                   </div>`
                : '<span class="text-muted small">—</span>';

            const newPassHtml = item.new_password
                ? `<div class="d-flex align-items-center justify-content-between gap-1 bg-success-subtle rounded px-2 py-1">
                        <code class="cred-secret-display text-dark" data-secret="${newPassAttr}" data-visible="0">••••••••</code>
                        <div class="d-flex gap-1">
                            <button type="button" class="btn btn-sm btn-link text-success p-0 toggle-secret-btn" title="Show/Hide"><i class="ri-eye-line"></i></button>
                            <button type="button" class="btn btn-sm btn-link text-secondary p-0 copy-secret-btn" data-copy="${newPassAttr}" title="Copy"><i class="ri-file-copy-line"></i></button>
                        </div>
                   </div>`
                : '<span class="text-muted small">—</span>';

            html += `
                <tr>
                    <td>${idx + 1}</td>
                    <td><span class="badge ${badgeCls} text-uppercase">${escapeHtml(item.action)}</span></td>
                    <td>
                        <div class="fw-semibold small">${escapeHtml(item.actor)}</div>
                        <small class="text-muted">${escapeHtml(item.time)}</small>
                    </td>
                    <td>${userHtml}</td>
                    <td>${oldPassHtml}</td>
                    <td>${newPassHtml}</td>
                    <td><small class="text-muted">${escapeHtml(item.reason)}</small></td>
                </tr>`;
        });

        html += '</tbody></table></div>';
        $('#ch_body').html(html);
    });
    @endif

    // Attachment preview chip
    $('#waAttachmentInput').on('change', function () {
        const file = this.files[0];
        if (file) {
            $('#waFileNameText').text(file.name);
            $('#waFilePreviewChip').removeClass('d-none').addClass('d-flex');
        }
    });

    $('#waClearFileBtn').on('click', function () {
        $('#waAttachmentInput').val('');
        $('#waFilePreviewChip').addClass('d-none').removeClass('d-flex');
    });

    // Send on Enter (Shift+Enter for new line)
    $('#waMessageInput').on('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            $('#waChatForm').trigger('submit');
        }
    });

    // AJAX Submit WhatsApp Message + File
    $('#waChatForm').on('submit', function (e) {
        e.preventDefault();
        const msgVal = $('#waMessageInput').val().trim();
        const hasFile = $('#waAttachmentInput')[0] && $('#waAttachmentInput')[0].files.length > 0;
        if (!msgVal && !hasFile) return;

        const formData = new FormData(this);
        $('#waSendBtn').prop('disabled', true);

        $.ajax({
            url: `/projects/${projectId}/chat/send`,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                if (res && res.success && res.message) {
                    appendWaMessage(res.message);
                    $('#waMessageInput').val('');
                    $('#waAttachmentInput').val('');
                    $('#waFilePreviewChip').addClass('d-none').removeClass('d-flex');
                }
            },
            error: function (xhr) {
                const err = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to send message';
                Swal.fire('Error', err, 'error');
            },
            complete: function () {
                $('#waSendBtn').prop('disabled', false);
            }
        });
    });
});
</script>
@endsection
