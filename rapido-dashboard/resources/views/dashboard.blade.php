@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Overview Dashboard')

@section('content')
<style>
    .ops-hero {
        background: linear-gradient(125deg, #991b1b 0%, #dc2626 52%, #b91c1c 100%);
        color: #ffffff;
        border-radius: 16px;
        position: relative;
        z-index: 30;
        box-shadow: 0 14px 32px -8px rgba(220, 38, 38, 0.35);
    }
    .ops-hero-glow {
        position: absolute;
        inset: 0;
        border-radius: 16px;
        overflow: hidden;
        pointer-events: none;
        z-index: 0;
    }
    .ops-hero-glow::after {
        content: "";
        position: absolute;
        top: -45%;
        right: -8%;
        width: 340px;
        height: 340px;
        background: radial-gradient(circle, rgba(255,255,255,0.16) 0%, rgba(255,255,255,0) 70%);
    }
    .btn-reports-hero {
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.35);
        font-weight: 600;
    }
    .btn-reports-hero:hover, .btn-reports-hero.show {
        background: #ffffff;
        color: #0f172a;
        border-color: #ffffff;
    }
    .ops-pulse-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
        background: #22c55e;
        box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
        animation: opsPulse 1.8s infinite;
    }
    .ops-pulse-dot.danger {
        background: #ef4444;
        box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7);
        animation: opsPulseDanger 1.5s infinite;
    }
    @keyframes opsPulse {
        0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.65); }
        70% { box-shadow: 0 0 0 8px rgba(34, 197, 94, 0); }
        100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
    }
    @keyframes opsPulseDanger {
        0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.65); }
        70% { box-shadow: 0 0 0 8px rgba(239, 68, 68, 0); }
        100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
    }
    .hero-kpi-pill {
        background: rgba(255, 255, 255, 0.14);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        padding: 0.45rem 0.85rem;
        font-size: 0.8rem;
    }
    .kpi-card-pro {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 1.15rem 1.25rem;
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }
    .kpi-card-pro:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px -6px rgba(15, 23, 42, 0.09);
        border-color: #cbd5e1;
    }
    .kpi-value {
        font-size: 1.65rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        font-variant-numeric: tabular-nums;
        color: #0f172a;
        line-height: 1.15;
    }
    .kpi-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .ops-action-tile {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.9rem 1.1rem;
        transition: all 0.18s ease;
    }
    .ops-action-tile:hover {
        border-color: #94a3b8;
        box-shadow: 0 6px 16px -4px rgba(15, 23, 42, 0.07);
    }
    .card-surface {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }
    .nav-pills-ops .nav-link {
        color: #64748b;
        font-weight: 600;
        font-size: 0.82rem;
        padding: 0.4rem 0.85rem;
        border-radius: 8px;
    }
    .nav-pills-ops .nav-link.active {
        background-color: #dc2626;
        color: #ffffff;
    }
    .route-track {
        position: relative;
        padding-left: 16px;
    }
    .route-track::before {
        content: "";
        position: absolute;
        left: 4px;
        top: 8px;
        bottom: 8px;
        width: 1.5px;
        background: #cbd5e1;
    }
    .route-dot-start, .route-dot-end {
        position: absolute;
        left: 0;
        width: 9px;
        height: 9px;
        border-radius: 50%;
    }
    .route-dot-start {
        top: 5px;
        background: #16a34a;
        border: 2px solid #dcfce7;
    }
    .route-dot-end {
        bottom: 5px;
        background: #dc2626;
        border: 2px solid #fee2e2;
    }
    .chart-mode-btn.active {
        background-color: #0f172a !important;
        color: #ffffff !important;
        border-color: #0f172a !important;
    }
    .tabular-nums {
        font-variant-numeric: tabular-nums;
    }
</style>

<div class="container-fluid px-0">
    <!-- 1. Executive Operations Command Banner -->
    <div class="ops-hero p-4 mb-4">
        <div class="ops-hero-glow"></div>
        <div class="row align-items-center g-3 position-relative" style="z-index: 2;">
            <div class="col-xl-7">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge bg-white text-danger fw-bold px-3 py-1 rounded-pill shadow-sm d-inline-flex align-items-center gap-2">
                        <span class="ops-pulse-dot"></span> Etiop Rapido Command Center
                    </span>
                    <span class="badge bg-dark bg-opacity-25 text-white fw-semibold px-2 py-1 rounded-pill d-inline-flex align-items-center gap-1" style="font-size: 0.72rem;">
                        <x-icon name="clock" size="13" /> {{ now()->format('d M Y, h:i A') }}
                    </span>
                </div>
                <h2 class="fw-bold mb-1">Hello, {{ auth()->user()->name }}!</h2>
                <p class="text-white text-opacity-75 mb-3 small">Real-time fleet telemetry, ride &amp; parcel dispatch control tower, KYC compliance, and financial settlement overview.</p>

                <!-- Live Telemetry Strip -->
                <div class="d-flex flex-wrap gap-2">
                    <div class="hero-kpi-pill d-flex align-items-center gap-2">
                        <span class="ops-pulse-dot"></span>
                        <span class="text-white text-opacity-75">Online Fleet:</span>
                        <strong class="tabular-nums">{{ $onlineDrivers }} / {{ $totalDrivers }}</strong>
                    </div>
                    <div class="hero-kpi-pill d-flex align-items-center gap-2">
                        <x-icon name="zap" size="14" class="text-warning" />
                        <span class="text-white text-opacity-75">Active Dispatches:</span>
                        <strong class="tabular-nums">{{ $activeDispatchCount }}</strong>
                    </div>
                    <div class="hero-kpi-pill d-flex align-items-center gap-2">
                        <x-icon name="calendar" size="14" class="text-white" />
                        <span class="text-white text-opacity-75">Today:</span>
                        <strong class="tabular-nums">{{ $todayBookings }} Orders • {{ number_format($todayRevenue, 0) }} ETB</strong>
                    </div>
                </div>
            </div>

            <div class="col-xl-5 text-xl-end">
                <div class="d-flex flex-wrap justify-content-xl-end gap-2">
                    <a href="{{ route('rides.create') }}" class="btn btn-light text-danger fw-bold shadow-sm px-3">
                        <x-icon name="send" size="15" /> New Booking
                    </a>
                    <button type="button" class="btn btn-dark bg-opacity-50 border border-white border-opacity-25 text-white fw-semibold shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#pushBroadcastModal">
                        <x-icon name="megaphone" size="15" /> Push Alert
                    </button>
                    <div class="btn-group">
                        <button type="button" class="btn btn-reports-hero dropdown-toggle shadow-sm px-3" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                            <x-icon name="file-spreadsheet" size="15" /> Master Reports
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border border-light-subtle small mt-2" style="z-index: 1080; min-width: 245px;">
                            <li>
                                <a class="dropdown-item py-2 fw-semibold text-danger" href="{{ route('reports.excel') }}">
                                    <i class="fa-solid fa-table text-danger me-2"></i> Full System Audit (.xls)
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-1 fw-semibold text-dark" href="{{ route('reports.csv') }}">
                                    <i class="fa-solid fa-file-csv text-primary me-2"></i> Full System Data (.csv)
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li class="dropdown-header text-uppercase text-muted" style="font-size: 0.7rem;">Individual Module Exports</li>
                            <li>
                                <a class="dropdown-item py-1" href="{{ route('rides.export') }}">
                                    <i class="fa-solid fa-route text-danger me-2"></i> Export Rides &amp; Trips CSV
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-1" href="{{ route('parcels.export') }}">
                                    <i class="fa-solid fa-box text-info me-2"></i> Export Parcel Orders CSV
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-1" href="{{ route('drivers.export') }}">
                                    <i class="fa-solid fa-id-card text-danger me-2"></i> Export Captains / Fleet CSV
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-1" href="{{ route('users.export') }}">
                                    <i class="fa-solid fa-users text-danger me-2"></i> Export Customers / Users CSV
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Tier-1 Executive KPI Row -->
    <div class="row g-3 mb-4">
        <!-- Gross Settled Revenue -->
        <div class="col-xl-3 col-sm-6">
            <div class="kpi-card-pro h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem; letter-spacing: 0.05em;">Completed Revenue</span>
                        <div class="kpi-value mt-1">{{ number_format($grossRevenue, 2) }} <small class="fs-6 text-danger fw-bold">ETB</small></div>
                    </div>
                    <div class="kpi-icon-box border border-danger-subtle" style="background: #fef2f2; color: #dc2626;">
                        <x-icon name="wallet" size="20" />
                    </div>
                </div>
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top small">
                    <span class="text-muted">Rides: <strong class="text-dark">{{ number_format($totalRevenue, 0) }}</strong> • Parcels: <strong class="text-dark">{{ number_format($parcelRevenue, 0) }}</strong></span>
                    <span class="badge bg-success-subtle text-success fw-semibold">{{ $completedRides }} Settled</span>
                </div>
            </div>
        </div>

        <!-- Total Rides & Conversion -->
        <div class="col-xl-3 col-sm-6">
            <div class="kpi-card-pro h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <span class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem; letter-spacing: 0.05em;">Total Trips Booked</span>
                        <div class="kpi-value mt-1">{{ $totalRides }}</div>
                    </div>
                    <div class="kpi-icon-box border border-info-subtle" style="background: #e0f2fe; color: #0284c7;">
                        <x-icon name="rides" size="20" />
                    </div>
                </div>
                <div class="progress mb-2" style="height: 5px; background: #f1f5f9;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ min(100, $completionRate) }}%"></div>
                </div>
                <div class="d-flex align-items-center justify-content-between small">
                    <div class="d-flex gap-1">
                        <span class="badge bg-primary-subtle text-primary">{{ $inProgressRides }} Live</span>
                        <span class="badge bg-warning-subtle text-warning-emphasis">{{ $pendingRides }} Search</span>
                    </div>
                    <span class="text-muted fw-semibold">{{ $completionRate }}% Done</span>
                </div>
            </div>
        </div>

        <!-- Parcel & Courier Operations -->
        <div class="col-xl-3 col-sm-6">
            <div class="kpi-card-pro h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem; letter-spacing: 0.05em;">Parcel Deliveries</span>
                        <div class="kpi-value mt-1">{{ $parcelsCount }}</div>
                    </div>
                    <div class="kpi-icon-box border border-primary-subtle" style="background: #eff6ff; color: #2563eb;">
                        <x-icon name="package-open" size="20" />
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top small">
                    <div class="d-flex gap-1">
                        <span class="badge bg-info-subtle text-info-emphasis">{{ $parcelStatusCounts['active'] }} Active</span>
                        <span class="badge bg-success-subtle text-success">{{ $parcelStatusCounts['delivered'] }} Delivered</span>
                    </div>
                    <a href="{{ route('parcels.index') }}" class="text-danger fw-bold text-decoration-none">Manage &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Fleet & Customer Network -->
        <div class="col-xl-3 col-sm-6">
            <div class="kpi-card-pro h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem; letter-spacing: 0.05em;">Captains &amp; Passengers</span>
                        <div class="kpi-value mt-1">{{ $totalDrivers }} <span class="fs-6 text-muted fw-semibold">/ {{ $totalUsers }}</span></div>
                    </div>
                    <div class="kpi-icon-box border border-success-subtle" style="background: #f0fdf4; color: #16a34a;">
                        <x-icon name="users" size="20" />
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top small">
                    <span class="badge bg-success-subtle text-success fw-semibold">{{ $verifiedDrivers }} Verified</span>
                    <span class="badge bg-light text-dark border">{{ $activeUsers }} Active Riders</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Compliance, Payouts & Safety Control Strip -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-sm-6">
            <a href="{{ route('drivers.kyc-approvals') }}" class="text-decoration-none d-block h-100">
                <div class="ops-action-tile h-100 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <div class="kpi-icon-box border border-warning-subtle" style="width: 40px; height: 40px; background: #fef3c7; color: #d97706;">
                            <x-icon name="kyc" size="18" />
                        </div>
                        <div>
                            <div class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem;">Captain KYC Queue</div>
                            <div class="fw-bold text-dark fs-5 tabular-nums">{{ $pendingKycCount }} Pending</div>
                        </div>
                    </div>
                    <span class="btn btn-sm btn-light border text-warning-emphasis fw-semibold">Review</span>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-sm-6">
            <a href="{{ route('admin.bank-accounts.index') }}" class="text-decoration-none d-block h-100">
                <div class="ops-action-tile h-100 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <div class="kpi-icon-box border border-primary-subtle" style="width: 40px; height: 40px; background: #e0e7ff; color: #4338ca;">
                            <x-icon name="bank" size="18" />
                        </div>
                        <div>
                            <div class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem;">Bank Account KYC</div>
                            <div class="fw-bold text-dark fs-5 tabular-nums">{{ $pendingBankKycCount }} Pending</div>
                        </div>
                    </div>
                    <span class="btn btn-sm btn-light border text-primary fw-semibold">Verify</span>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="ops-action-tile h-100 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="kpi-icon-box border border-success-subtle" style="width: 40px; height: 40px; background: #dcfce7; color: #15803d;">
                        <x-icon name="payout" size="18" />
                    </div>
                    <div>
                        <div class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem;">Pending Cashouts</div>
                        <div class="fw-bold text-dark fs-5 tabular-nums">{{ $cashoutsCount }} <small class="fs-6 text-muted fw-normal">({{ number_format($pendingCashoutAmount, 0) }} ETB)</small></div>
                    </div>
                </div>
                <span class="badge bg-success-subtle text-success">CBE / UPI</span>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="ops-action-tile h-100 d-flex align-items-center justify-content-between {{ $sosAlertsCount > 0 ? 'border-danger bg-danger bg-opacity-10' : '' }}">
                <div class="d-flex align-items-center gap-3">
                    <div class="kpi-icon-box border border-danger-subtle" style="width: 40px; height: 40px; background: #fee2e2; color: #dc2626;">
                        <x-icon name="sos" size="18" />
                    </div>
                    <div>
                        <div class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem;">Emergency SOS</div>
                        <div class="fw-bold text-dark fs-5 tabular-nums d-flex align-items-center gap-2">
                            {{ $sosAlertsCount }} Active
                            @if($sosAlertsCount > 0)
                                <span class="ops-pulse-dot danger"></span>
                            @endif
                        </div>
                    </div>
                </div>
                <a href="#sosMonitorCard" class="btn btn-sm {{ $sosAlertsCount > 0 ? 'btn-danger' : 'btn-light border text-muted' }} fw-semibold">Monitor</a>
            </div>
        </div>
    </div>

    <!-- 4. Interactive Analytics Row (Revenue & Orders Chart + Fleet Composition) -->
    <div class="row g-4 mb-4">
        <div class="col-xl-8">
            <div class="card-surface p-3 p-md-4 h-100">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                            <x-icon name="chart" size="17" class="text-danger" />
                            <span>7-Day Revenue &amp; Dispatch Analytics</span>
                        </h6>
                        <small class="text-muted">Daily settled revenue (ETB) vs ride &amp; parcel booking volume</small>
                    </div>
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-secondary chart-mode-btn active" data-mode="combined">Combined</button>
                        <button type="button" class="btn btn-outline-secondary chart-mode-btn" data-mode="revenue">Revenue Only</button>
                        <button type="button" class="btn btn-outline-secondary chart-mode-btn" data-mode="orders">Orders Only</button>
                    </div>
                </div>
                <div style="position: relative; height: 280px;">
                    <canvas id="revenueVolumeChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card-surface p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                            <x-icon name="car" size="17" class="text-danger" />
                            <span>Fleet Composition</span>
                        </h6>
                        <small class="text-muted">Registered vs live online captains</small>
                    </div>
                    <span class="badge bg-light text-dark border fw-bold">{{ $totalDrivers }} Total</span>
                </div>

                <div style="position: relative; height: 155px;" class="my-2">
                    <canvas id="fleetDonutChart"></canvas>
                </div>

                @php
                    $fleetTotalSafe = max(1, array_sum($vehicleCounts));
                    $fleetMeta = [
                        'Bike' => ['label' => 'Rapido Bikes', 'icon' => 'fa-motorcycle', 'color' => '#dc2626', 'bg' => '#fef2f2'],
                        'Auto' => ['label' => 'Bajaj / Autos', 'icon' => 'fa-truck-pickup', 'color' => '#0284c7', 'bg' => '#e0f2fe'],
                        'Car' => ['label' => 'Private Cars', 'icon' => 'fa-car', 'color' => '#2563eb', 'bg' => '#eff6ff'],
                        'Taxi' => ['label' => 'City Taxis', 'icon' => 'fa-taxi', 'color' => '#16a34a', 'bg' => '#f0fdf4'],
                    ];
                @endphp

                <div class="d-flex flex-column gap-2 mt-2">
                    @foreach($fleetMeta as $type => $meta)
                        @php
                            $count = $vehicleCounts[$type] ?? 0;
                            $online = $vehicleOnlineCounts[$type] ?? 0;
                            $pct = round(($count / $fleetTotalSafe) * 100);
                        @endphp
                        <div>
                            <div class="d-flex justify-content-between align-items-center small mb-1">
                                <span class="fw-semibold text-dark">
                                    <i class="fa-solid {{ $meta['icon'] }} me-1" style="color: {{ $meta['color'] }};"></i>{{ $meta['label'] }}
                                </span>
                                <span class="tabular-nums">
                                    <span class="badge bg-success-subtle text-success me-1" style="font-size: 0.68rem;">{{ $online }} live</span>
                                    <strong class="text-dark">{{ $count }}</strong>
                                </span>
                            </div>
                            <div class="progress" style="height: 4px; background: #f1f5f9;">
                                <div class="progress-bar" style="width: {{ $pct }}%; background-color: {{ $meta['color'] }};"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- 5. Live Operations Dispatch Feed (Tabbed) + Compliance/SOS Sidebar -->
    <div class="row g-4 mb-4">
        <div class="col-xl-8">
            <div class="card-surface overflow-hidden h-100">
                <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2 bg-white">
                    <ul class="nav nav-pills nav-pills-ops" id="dispatchTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active d-inline-flex align-items-center gap-1" id="rides-tab" data-bs-toggle="pill" data-bs-target="#rides-pane" type="button" role="tab">
                                <x-icon name="rides" size="15" /> Recent Rides ({{ $totalRides }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link d-inline-flex align-items-center gap-1" id="parcels-tab" data-bs-toggle="pill" data-bs-target="#parcels-pane" type="button" role="tab">
                                <x-icon name="parcels" size="15" /> Recent Parcel Consignments ({{ $parcelsCount }})
                            </button>
                        </li>
                    </ul>
                    <div class="d-flex align-items-center gap-2">
                        <div class="input-group input-group-sm" style="width: 205px;">
                            <span class="input-group-text bg-light border-end-0"><x-icon name="search" size="14" class="text-muted" /></span>
                            <input type="text" id="dispatchSearchInput" class="form-control border-start-0 bg-light" placeholder="Filter ID, name, route...">
                        </div>
                        <a href="{{ route('rides.index') }}" id="dispatchViewAllLink" class="btn btn-sm btn-light border fw-semibold">View All</a>
                    </div>
                </div>

                <div class="tab-content">
                    <!-- Rides Tab -->
                    <div class="tab-pane fade show active" id="rides-pane" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="recentRidesTable">
                                <thead class="table-light small text-uppercase text-secondary">
                                    <tr>
                                        <th class="ps-4">Trip #</th>
                                        <th>Passenger</th>
                                        <th>Captain / Vehicle</th>
                                        <th>Route</th>
                                        <th>Fare</th>
                                        <th>Status</th>
                                        <th class="text-end pe-4">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="small">
                                    @forelse($recentRides as $ride)
                                        @php
                                            $rs = strtolower((string) $ride->status);
                                            $rideBadgeClass = match ($rs) {
                                                'completed' => 'bg-success-subtle text-success border border-success-subtle',
                                                'in_progress', 'inprogress' => 'bg-primary text-white',
                                                'confirmed', 'accepted', 'arrived' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
                                                'searching', 'pending' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                                                'scheduled' => 'bg-secondary-subtle text-secondary-emphasis border',
                                                default => 'bg-danger-subtle text-danger border border-danger-subtle',
                                            };
                                            $rideLabel = match ($rs) {
                                                'in_progress', 'inprogress' => 'In Progress',
                                                'searching' => 'Searching',
                                                default => ucfirst($ride->status),
                                            };
                                        @endphp
                                        <tr class="dispatch-row">
                                            <td class="ps-4">
                                                <span class="badge bg-light text-dark font-monospace fw-bold border px-2 py-1">{{ $ride->ride_code }}</span>
                                                <div class="text-muted mt-1" style="font-size: 0.7rem;">{{ $ride->created_at?->diffForHumans() }}</div>
                                            </td>
                                            <td>
                                                <div class="fw-semibold text-dark">{{ $ride->user->name ?? 'Unknown' }}</div>
                                                <div class="text-muted" style="font-size: 0.75rem;">{{ $ride->user->phone ?? '—' }}</div>
                                            </td>
                                            <td>
                                                @if($ride->driver)
                                                    <div class="fw-semibold text-dark">{{ $ride->driver->name }}</div>
                                                    <div class="text-muted" style="font-size: 0.75rem;">{{ $ride->vehicle_type }} • {{ $ride->driver->vehicle_number }}</div>
                                                @else
                                                    <span class="badge bg-warning-subtle text-warning-emphasis">Awaiting Captain</span>
                                                @endif
                                            </td>
                                            <td style="max-width: 230px;">
                                                <div class="route-track">
                                                    <span class="route-dot-start"></span>
                                                    <div class="text-truncate fw-medium text-dark" title="{{ $ride->pickup_address }}">{{ $ride->pickup_address }}</div>
                                                    <span class="route-dot-end"></span>
                                                    <div class="text-truncate text-muted mt-1" title="{{ $ride->dropoff_address }}">{{ $ride->dropoff_address }}</div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="fw-bold text-dark tabular-nums">{{ number_format($ride->fare_amount, 2) }} ETB</div>
                                                <div class="text-muted" style="font-size: 0.73rem;">{{ $ride->distance_km }} km • {{ strtoupper($ride->payment_method ?? 'CASH') }}</div>
                                            </td>
                                            <td>
                                                <span class="badge rounded-pill px-2 py-1 fw-semibold {{ $rideBadgeClass }}">{{ $rideLabel }}</span>
                                            </td>
                                            <td class="text-end pe-4">
                                                <a href="{{ route('rides.show', $ride) }}" class="btn btn-sm btn-light border py-1 px-2" title="View Trip Details">
                                                    <x-icon name="eye" size="15" class="text-muted" />
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-5 text-muted">No rides booked yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Parcels Tab -->
                    <div class="tab-pane fade" id="parcels-pane" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="recentParcelsTable">
                                <thead class="table-light small text-uppercase text-secondary">
                                    <tr>
                                        <th class="ps-4">Consignment #</th>
                                        <th>Sender &amp; Receiver</th>
                                        <th>Courier / Vehicle</th>
                                        <th>Route</th>
                                        <th>Fare</th>
                                        <th>Status</th>
                                        <th class="text-end pe-4">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="small">
                                    @forelse($recentParcels as $parcel)
                                        @php
                                            $ps = strtolower((string) $parcel->status);
                                            $parcelBadgeClass = match ($ps) {
                                                'delivered' => 'bg-success-subtle text-success border border-success-subtle',
                                                'in_transit', 'in transit' => 'bg-primary text-white',
                                                'booking confirmed', 'order_created' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
                                                default => 'bg-danger-subtle text-danger border border-danger-subtle',
                                            };
                                            $parcelLabel = match ($ps) {
                                                'in_transit', 'in transit' => 'In Transit',
                                                'order_created' => 'Order Created',
                                                default => ucwords($parcel->status),
                                            };
                                        @endphp
                                        <tr class="dispatch-row">
                                            <td class="ps-4">
                                                <span class="badge bg-light text-dark font-monospace fw-bold border px-2 py-1">{{ $parcel->consignment_code }}</span>
                                                <div class="text-muted mt-1" style="font-size: 0.7rem;">{{ $parcel->package_category }} • {{ $parcel->weight_kg }} kg</div>
                                            </td>
                                            <td>
                                                <div class="fw-semibold text-dark">{{ $parcel->sender_name }}</div>
                                                <div class="text-muted" style="font-size: 0.75rem;">To: {{ $parcel->receiver_name }} ({{ $parcel->receiver_phone }})</div>
                                            </td>
                                            <td>
                                                @if($parcel->driver)
                                                    <div class="fw-semibold text-dark">{{ $parcel->driver->name }}</div>
                                                    <div class="text-muted" style="font-size: 0.75rem;">{{ $parcel->vehicle_type }} • {{ $parcel->driver->vehicle_number }}</div>
                                                @else
                                                    <span class="badge bg-warning-subtle text-warning-emphasis">Awaiting Courier</span>
                                                @endif
                                            </td>
                                            <td style="max-width: 230px;">
                                                <div class="route-track">
                                                    <span class="route-dot-start"></span>
                                                    <div class="text-truncate fw-medium text-dark" title="{{ $parcel->pickup_address }}">{{ $parcel->pickup_address }}</div>
                                                    <span class="route-dot-end"></span>
                                                    <div class="text-truncate text-muted mt-1" title="{{ $parcel->dropoff_address }}">{{ $parcel->dropoff_address }}</div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="fw-bold text-dark tabular-nums">{{ number_format($parcel->price_quote, 2) }} ETB</div>
                                                <div class="text-muted" style="font-size: 0.73rem;">{{ strtoupper($parcel->payment_mode ?? 'CASH') }}</div>
                                            </td>
                                            <td>
                                                <span class="badge rounded-pill px-2 py-1 fw-semibold {{ $parcelBadgeClass }}">{{ $parcelLabel }}</span>
                                            </td>
                                            <td class="text-end pe-4">
                                                <a href="{{ route('parcels.show', $parcel) }}" class="btn btn-sm btn-light border py-1 px-2" title="View Consignment Details">
                                                    <x-icon name="eye" size="15" class="text-muted" />
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-5 text-muted">No parcel consignments booked yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Sidebar: Pending KYC Queue + Live SOS Monitor -->
        <div class="col-xl-4 d-flex flex-column gap-4">
            <!-- Pending KYC Verification Queue -->
            <div class="card-surface overflow-hidden">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                    <div class="fw-bold text-dark small text-uppercase d-flex align-items-center gap-2">
                        <x-icon name="kyc" size="16" class="text-warning" />
                        <span>Pending Captain KYC</span>
                    </div>
                    <a href="{{ route('drivers.kyc-approvals') }}" class="text-danger small fw-bold text-decoration-none">Open Queue &rarr;</a>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($pendingKycDrivers as $kycDriver)
                        <div class="list-group-item px-3 py-2 d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 text-truncate">
                                @include('drivers.partials.avatar', [
                                    'driver' => $kycDriver,
                                    'size' => 34,
                                    'fontSize' => '0.8rem',
                                    'bg' => '#fef3c7',
                                    'color' => '#b45309',
                                    'fallbackToSelfie' => true,
                                ])
                                <div class="text-truncate">
                                    <div class="fw-semibold text-dark small text-truncate">{{ $kycDriver->name }}</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">{{ $kycDriver->vehicle_type }} • {{ $kycDriver->phone }}</div>
                                </div>
                            </div>
                            <a href="{{ route('drivers.show', $kycDriver) }}" class="btn btn-sm btn-outline-danger py-0 px-2 fw-semibold flex-shrink-0" style="font-size: 0.75rem;">
                                Verify
                            </a>
                        </div>
                    @empty
                        <div class="p-4 text-center text-muted small">
                            <i class="fa-solid fa-circle-check text-success fs-4 mb-2 d-block"></i>
                            All captain KYC documents are verified.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Live Emergency SOS Monitor -->
            <div class="card-surface overflow-hidden flex-grow-1" id="sosMonitorCard">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                    <div class="fw-bold text-dark small text-uppercase d-flex align-items-center gap-2">
                        <x-icon name="alert-triangle" size="16" class="text-danger" />
                        <span>Emergency SOS Feed</span>
                    </div>
                    <span class="badge {{ $sosAlertsCount > 0 ? 'bg-danger text-white' : 'bg-success-subtle text-success' }}">
                        {{ $sosAlertsCount > 0 ? "{$sosAlertsCount} Active" : 'All Clear' }}
                    </span>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($recentSosAlerts as $sos)
                        <div class="list-group-item px-3 py-2 d-flex align-items-start justify-content-between gap-2">
                            <div>
                                <div class="fw-semibold text-dark small">
                                    {{ $sos->driver->name ?? 'Captain #' . $sos->driver_id }}
                                    <span class="badge {{ $sos->status === 'triggered' ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }} ms-1" style="font-size: 0.65rem;">
                                        {{ ucfirst($sos->status) }}
                                    </span>
                                </div>
                                <div class="text-muted" style="font-size: 0.72rem;">
                                    <i class="fa-solid fa-location-crosshairs text-danger me-1"></i>{{ $sos->latitude }}, {{ $sos->longitude }}
                                    • {{ $sos->created_at?->diffForHumans() }}
                                </div>
                            </div>
                            @if($sos->driver)
                                <a href="{{ route('drivers.show', $sos->driver) }}" class="btn btn-sm btn-light border py-0 px-2" style="font-size: 0.74rem;">Inspect</a>
                            @endif
                        </div>
                    @empty
                        <div class="p-4 text-center text-muted small">
                            <i class="fa-solid fa-shield-heart text-success fs-4 mb-2 d-block"></i>
                            No SOS safety incidents logged.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- 6. Bottom Directory Row: Captains & Registered Passengers -->
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card-surface h-100 overflow-hidden">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                    <div class="fw-bold text-dark d-flex align-items-center gap-2">
                        <x-icon name="drivers" size="17" class="text-danger" />
                        <span>Recent Captains / Drivers</span>
                    </div>
                    <a href="{{ route('drivers.index') }}" class="btn btn-sm btn-light border small fw-semibold">
                        View All ({{ $totalDrivers }})
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-uppercase text-secondary">
                            <tr>
                                <th class="ps-3">Captain</th>
                                <th>Vehicle</th>
                                <th>Plate #</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th class="text-end pe-3">Action</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @forelse($recentDrivers as $driver)
                                <tr>
                                    <td class="ps-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="position-relative">
                                                @include('drivers.partials.avatar', [
                                                    'driver' => $driver,
                                                    'size' => 34,
                                                    'fontSize' => '0.8rem',
                                                    'fallbackToSelfie' => true,
                                                ])
                                                @if($driver->is_online)
                                                    <span class="position-absolute bottom-0 end-0 bg-success border border-white rounded-circle" style="width: 9px; height: 9px;" title="Online"></span>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark">{{ $driver->name }}</div>
                                                <div class="text-muted" style="font-size: 0.74rem;">{{ $driver->phone }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            @if(str_contains(strtolower($driver->vehicle_type ?? ''), 'bike')) <i class="fa-solid fa-motorcycle text-danger me-1"></i>
                                            @elseif(str_contains(strtolower($driver->vehicle_type ?? ''), 'auto')) <i class="fa-solid fa-truck-pickup text-info me-1"></i>
                                            @elseif(str_contains(strtolower($driver->vehicle_type ?? ''), 'taxi')) <i class="fa-solid fa-taxi text-success me-1"></i>
                                            @else <i class="fa-solid fa-car text-primary me-1"></i>
                                            @endif
                                            {{ $driver->vehicle_type }}
                                        </span>
                                    </td>
                                    <td><span class="font-monospace fw-semibold">{{ $driver->vehicle_number }}</span></td>
                                    <td class="tabular-nums">
                                        <span class="text-warning"><i class="fa-solid fa-star"></i></span>
                                        <span class="fw-semibold">{{ number_format((float) ($driver->rating ?? 4.8), 1) }}</span>
                                    </td>
                                    <td>
                                        @if($driver->status === 'active')
                                            <span class="badge-active"><span class="badge-dot"></span> Active</span>
                                        @else
                                            <span class="badge-inactive"><span class="badge-dot"></span> Inactive</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-3">
                                        <a href="{{ route('drivers.show', $driver) }}" class="btn btn-sm btn-light border py-1 px-2" title="View Details">
                                            <x-icon name="eye" size="15" class="text-muted" />
                                        </a>
                                        <a href="{{ route('drivers.edit', $driver) }}" class="btn btn-sm btn-light border py-1 px-2 text-danger" title="Edit">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No drivers registered yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-surface h-100 overflow-hidden">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                    <div class="fw-bold text-dark">
                        <i class="fa-solid fa-users text-danger me-2"></i>Recent Customers
                    </div>
                    <a href="{{ route('users.index') }}" class="btn btn-sm btn-light border small fw-semibold">
                        View All ({{ $totalUsers }})
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-uppercase text-secondary">
                            <tr>
                                <th class="ps-3">Customer</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th class="text-end pe-3">Action</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @forelse($recentUsers as $user)
                                <tr>
                                    <td class="ps-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar-circle" style="width: 34px; height: 34px; font-size: 0.8rem; background: #fee2e2; color: #dc2626;">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark">{{ $user->name }}</div>
                                                <div class="text-muted" style="font-size: 0.74rem;">{{ $user->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="text-muted">{{ $user->phone ?? '—' }}</span></td>
                                    <td>
                                        @if($user->status === 'active')
                                            <span class="badge-active"><span class="badge-dot"></span> Active</span>
                                        @else
                                            <span class="badge-inactive"><span class="badge-dot"></span> Inactive</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-3">
                                        <a href="{{ route('users.show', $user) }}" class="btn btn-sm btn-light border py-1 px-2" title="View">
                                            <i class="fa-regular fa-eye text-muted"></i>
                                        </a>
                                        <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-light border py-1 px-2 text-danger" title="Edit">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">No users registered yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const labels = @json($chartLabels);
    const revenueData = @json($chartRevenue);
    const tripsData = @json($chartTrips);
    const parcelsData = @json($chartParcels);
    const vehicleCounts = @json(array_values($vehicleCounts));

    // 1. 7-Day Revenue & Dispatch Volume Dual-Axis Chart
    const revCtx = document.getElementById('revenueVolumeChart');
    let revenueChart = null;
    if (revCtx && typeof Chart !== 'undefined') {
        const gradient = revCtx.getContext('2d').createLinearGradient(0, 0, 0, 260);
        gradient.addColorStop(0, 'rgba(220, 38, 38, 0.25)');
        gradient.addColorStop(1, 'rgba(220, 38, 38, 0.0)');

        revenueChart = new Chart(revCtx, {
            data: {
                labels: labels,
                datasets: [
                    {
                        type: 'line',
                        label: 'Revenue (ETB)',
                        data: revenueData,
                        yAxisID: 'yRevenue',
                        borderColor: '#dc2626',
                        backgroundColor: gradient,
                        borderWidth: 2.5,
                        tension: 0.35,
                        fill: true,
                        pointRadius: 3.5,
                        pointBackgroundColor: '#dc2626'
                    },
                    {
                        type: 'bar',
                        label: 'Rides',
                        data: tripsData,
                        yAxisID: 'yOrders',
                        backgroundColor: 'rgba(15, 23, 42, 0.82)',
                        borderRadius: 6,
                        barPercentage: 0.45
                    },
                    {
                        type: 'bar',
                        label: 'Parcels',
                        data: parcelsData,
                        yAxisID: 'yOrders',
                        backgroundColor: 'rgba(2, 132, 199, 0.75)',
                        borderRadius: 6,
                        barPercentage: 0.45
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: {
                        position: 'top',
                        align: 'end',
                        labels: { boxWidth: 10, usePointStyle: true, font: { size: 11, weight: '600' } }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 11 } } },
                    yRevenue: {
                        type: 'linear',
                        position: 'left',
                        beginAtZero: true,
                        grid: { color: '#f1f5f9' },
                        ticks: { font: { size: 11 } }
                    },
                    yOrders: {
                        type: 'linear',
                        position: 'right',
                        beginAtZero: true,
                        grid: { drawOnChartArea: false },
                        ticks: { precision: 0, font: { size: 11 } }
                    }
                }
            }
        });

        // Toggle chart mode (Combined / Revenue Only / Orders Only)
        document.querySelectorAll('.chart-mode-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.chart-mode-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                const mode = this.getAttribute('data-mode');
                revenueChart.data.datasets[0].hidden = (mode === 'orders');
                revenueChart.data.datasets[1].hidden = (mode === 'revenue');
                revenueChart.data.datasets[2].hidden = (mode === 'revenue');
                revenueChart.update();
            });
        });
    }

    // 2. Fleet Composition Donut Chart
    const fleetCtx = document.getElementById('fleetDonutChart');
    if (fleetCtx && typeof Chart !== 'undefined') {
        const totalSum = vehicleCounts.reduce((a, b) => a + b, 0);
        new Chart(fleetCtx, {
            type: 'doughnut',
            data: {
                labels: ['Bikes', 'Autos', 'Cars', 'Taxis'],
                datasets: [{
                    data: totalSum > 0 ? vehicleCounts : [1, 1, 1, 1],
                    backgroundColor: ['#dc2626', '#0284c7', '#2563eb', '#16a34a'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }

    // 3. Dispatch Table Live Filter + Tab "View All" Route Switch
    const searchInput = document.getElementById('dispatchSearchInput');
    const viewAllLink = document.getElementById('dispatchViewAllLink');
    const ridesRoute = @json(route('rides.index'));
    const parcelsRoute = @json(route('parcels.index'));

    document.getElementById('rides-tab')?.addEventListener('shown.bs.tab', () => {
        if (viewAllLink) viewAllLink.href = ridesRoute;
    });
    document.getElementById('parcels-tab')?.addEventListener('shown.bs.tab', () => {
        if (viewAllLink) viewAllLink.href = parcelsRoute;
    });

    searchInput?.addEventListener('input', function () {
        const needle = this.value.trim().toLowerCase();
        document.querySelectorAll('.dispatch-row').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(needle) ? '' : 'none';
        });
    });
});
</script>
@endsection
