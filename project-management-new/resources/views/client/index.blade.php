@extends('layouts.app')

@section('title', 'Client Data & Operations')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/client.css') }}">
<style>
    .client-stat-card {
        border-radius: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: 1px solid #e2e8f0;
    }
    .client-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
    }
    .badge-attention-high {
        background-color: #fee2e2 !important;
        color: #b91c1c !important;
        border: 1px solid #fca5a5 !important;
        font-weight: 700;
        animation: pulse-border 2s infinite;
    }
    .badge-attention-mod {
        background-color: #fef3c7 !important;
        color: #b45309 !important;
        border: 1px solid #fde68a !important;
        font-weight: 600;
    }
    .badge-attention-healthy {
        background-color: #dcfce7 !important;
        color: #15803d !important;
        border: 1px solid #bbf7d0 !important;
        font-weight: 500;
    }
    @keyframes pulse-border {
        0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); }
        70% { box-shadow: 0 0 0 4px rgba(239, 68, 68, 0); }
        100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
    }

    /* ===== Filter Toolbar Section Styling ===== */
    .filter-toolbar-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }
    .filter-toolbar-box .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
    }

    /* Select2 Alignment & Visibility Inside Filter */
    .filter-toolbar-box .select2-container--default .select2-selection--single {
        height: 40px !important;
        border: 1.5px solid #cbd5e1 !important;
        border-radius: 8px !important;
        background-color: #ffffff !important;
        transition: all 0.2s ease !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
    }
    .filter-toolbar-box .select2-container--default .select2-selection--single:hover {
        border-color: #94a3b8 !important;
    }
    .filter-toolbar-box .select2-container--default.select2-container--focus .select2-selection--single,
    .filter-toolbar-box .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15) !important;
    }
    .filter-toolbar-box .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 38px !important;
        color: #0f172a !important;
        font-weight: 500 !important;
        font-size: 13px !important;
        padding-left: 12px !important;
    }
    .filter-toolbar-box .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #64748b !important;
        font-weight: 400 !important;
    }
    .filter-toolbar-box .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px !important;
        right: 8px !important;
    }

    /* Filter Action Buttons */
    .btn-filter-apply {
        background: #2563eb !important;
        color: #ffffff !important;
        border: 1.5px solid #2563eb !important;
        font-weight: 600 !important;
        font-size: 13px !important;
        height: 40px !important;
        padding: 0 14px !important;
        border-radius: 8px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        box-shadow: 0 2px 4px rgba(37, 99, 235, 0.2) !important;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
        cursor: pointer !important;
        white-space: nowrap !important;
        text-decoration: none !important;
    }
    .btn-filter-apply:hover {
        background: #1d4ed8 !important;
        border-color: #1d4ed8 !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35) !important;
        transform: translateY(-1.5px) !important;
    }
    .btn-filter-apply:active {
        transform: translateY(0) !important;
        box-shadow: 0 1px 3px rgba(37, 99, 235, 0.2) !important;
    }

    .btn-filter-reset {
        background: #ffffff !important;
        color: #dc2626 !important;
        border: 1.5px solid #fca5a5 !important;
        font-weight: 600 !important;
        font-size: 13px !important;
        height: 40px !important;
        padding: 0 14px !important;
        border-radius: 8px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05) !important;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
        cursor: pointer !important;
        white-space: nowrap !important;
        text-decoration: none !important;
    }
    .btn-filter-reset i {
        color: #dc2626 !important;
        font-size: 15px !important;
        transition: transform 0.4s ease, color 0.2s ease !important;
    }
    .btn-filter-reset:hover {
        background: #dc2626 !important;
        color: #ffffff !important;
        border-color: #dc2626 !important;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25) !important;
        transform: translateY(-1.5px) !important;
    }
    .btn-filter-reset:hover i {
        color: #ffffff !important;
        transform: rotate(180deg) !important;
    }
    .btn-filter-reset:active {
        transform: translateY(0) !important;
        box-shadow: 0 1px 3px rgba(220, 38, 38, 0.2) !important;
    }
</style>
@endsection

@section('content')

@component('components.breadcrumb')
    @slot('li_1') Clients @endslot
    @slot('title') Client Operations &amp; Attention Analysis @endslot
@endcomponent

@php
$permission = DB::table('permissions')
    ->where('role_id', Auth::user()->role_id)
    ->first();

$clientList = $clients->unique('id');
@endphp

{{-- ================= FEEDBACK ALERTS ================= --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="ri-checkbox-circle-fill me-2 fs-5 align-middle"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <i class="ri-error-warning-fill me-2 fs-5 align-middle"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(isset($errors) && $errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- ================= HIGH ATTENTION CLIENT REMINDER BANNER FOR ADMIN & MANAGERS ================= --}}
@if(($highAttentionCount ?? 0) > 0)
<div class="alert alert-warning border border-warning-subtle shadow-sm rounded-3 p-3 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="rounded-circle bg-warning bg-opacity-25 text-warning-emphasis d-flex align-items-center justify-content-center flex-shrink-0" style="width:46px; height:46px;">
            <i class="ri-alarm-warning-fill fs-3 text-warning"></i>
        </div>
        <div>
            <h6 class="mb-1 fw-bold text-dark">
                ⚠️ Manager Attention Alert: {{ $highAttentionCount }} Client(s) Require Priority Focus
            </h6>
            <div class="text-muted small">
                These clients currently have multiple open tickets, frequent issue submissions, or unresolved critical/urgent queries. Immediate manager review is advised to prevent client churn and ensure SLA compliance.
            </div>
        </div>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-sm btn-warning text-dark fw-bold px-3 py-2 shadow-sm" id="btnFilterHighAttention">
            <i class="ri-filter-3-line me-1"></i> Filter High Attention ({{ $highAttentionCount }})
        </button>
        <a href="{{ route('clients.export', ['attention' => 'high']) }}" class="btn btn-sm btn-outline-dark fw-semibold px-3 py-2" title="Export High Attention Clients to CSV">
            <i class="ri-download-2-line me-1"></i> Export High Priority
        </a>
    </div>
</div>
@endif

{{-- ================= STATS & ATTENTION SUMMARY CARDS ================= --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card client-stat-card shadow-sm h-100 mb-0">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size:11px;">Total Clients</div>
                    <h3 class="mb-0 fw-bold text-dark mt-1">{{ $totalClientsCount ?? $clientList->count() }}</h3>
                    <small class="text-muted" style="font-size:11px;">Active client accounts</small>
                </div>
                <div class="rounded-3 p-2 bg-primary-subtle text-primary fs-3">
                    <i class="ri-user-star-line"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card client-stat-card shadow-sm h-100 mb-0 border-danger border-opacity-25 bg-danger bg-opacity-10 cursor-pointer" id="cardFilterHigh" style="cursor:pointer;" title="Click to filter high attention clients">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-danger small fw-bold text-uppercase" style="font-size:11px;">High Attention</div>
                    <h3 class="mb-0 fw-bold text-danger mt-1">{{ $highAttentionCount ?? 0 }}</h3>
                    <small class="text-danger" style="font-size:11px;">⚠️ Needs manager follow-up</small>
                </div>
                <div class="rounded-3 p-2 bg-danger text-white fs-3">
                    <i class="ri-alarm-warning-line"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card client-stat-card shadow-sm h-100 mb-0 border-warning border-opacity-25 bg-warning bg-opacity-10 cursor-pointer" id="cardFilterModerate" style="cursor:pointer;" title="Click to filter moderate watchlist clients">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-warning-emphasis small fw-bold text-uppercase" style="font-size:11px;">Moderate Watchlist</div>
                    <h3 class="mb-0 fw-bold text-warning-emphasis mt-1">{{ $moderateCount ?? 0 }}</h3>
                    <small class="text-muted" style="font-size:11px;">1-2 active tickets</small>
                </div>
                <div class="rounded-3 p-2 bg-warning text-dark fs-3">
                    <i class="ri-time-line"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card client-stat-card shadow-sm h-100 mb-0">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size:11px;">Active Open Tickets</div>
                    <h3 class="mb-0 fw-bold text-dark mt-1">{{ $totalOpenTicketsCount ?? 0 }}</h3>
                    <small class="text-muted" style="font-size:11px;">Critical: <strong class="text-danger">{{ $criticalTicketsCount ?? 0 }}</strong></small>
                </div>
                <div class="rounded-3 p-2 bg-info-subtle text-info fs-3">
                    <i class="ri-ticket-2-line"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-12">
        <div class="card shadow-sm border-0" style="border-radius:14px;">

            <!-- HEADER WITH ACTIONS -->
            <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom">
                <div>
                    <h5 class="card-title mb-0 fw-bold text-dark"><i class="ri-team-line text-primary me-2"></i>Client Directory &amp; Health Analysis</h5>
                    <small class="text-muted">Manage client records, bulk import spreadsheets, and monitor support risk levels.</small>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    {{-- 📥 BULK IMPORT BUTTON --}}
                    @if(Auth::user()->is_admin == 'ADM' || ($permission && $permission->client_add == 2))
                    <button type="button" class="btn btn-outline-primary btn-sm px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#bulkImportModal">
                        <i class="ri-upload-cloud-2-line me-1"></i> Bulk Import (CSV)
                    </button>
                    @endif

                    {{-- 📤 EXPORT EXCEL / CSV BUTTON --}}
                    <div class="btn-group">
                        <a href="{{ route('clients.export') }}" class="btn btn-success btn-sm px-3 fw-semibold shadow-sm" id="btnExportAll" title="Download all clients in Excel/CSV">
                            <i class="ri-file-excel-2-line me-1"></i> Export Excel (CSV)
                        </a>
                        <button type="button" class="btn btn-success btn-sm dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="visually-hidden">Toggle Dropdown</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li><a class="dropdown-item" href="{{ route('clients.export') }}"><i class="ri-file-list-3-line me-2 text-primary"></i> Export All Clients</a></li>
                            <li><a class="dropdown-item" href="{{ route('clients.export', ['attention' => 'high']) }}"><i class="ri-alarm-warning-line me-2 text-danger"></i> Export High Attention Only</a></li>
                            <li><a class="dropdown-item" href="{{ route('clients.export', ['attention' => 'moderate']) }}"><i class="ri-alert-line me-2 text-warning"></i> Export Moderate Watchlist</a></li>
                            <li><a class="dropdown-item" href="{{ route('clients.export', ['attention' => 'healthy']) }}"><i class="ri-check-line me-2 text-success"></i> Export Healthy Clients</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('clients.sample-import') }}"><i class="ri-download-2-line me-2 text-secondary"></i> Download Import Sample Template</a></li>
                        </ul>
                    </div>

                    {{-- ➕ ADD CLIENT BUTTON --}}
                    @if(Auth::user()->is_admin == 'ADM' || ($permission && $permission->client_add == 2))
                        <a href="{{ route('clients.create') }}" class="btn btn-primary btn-sm px-3 fw-semibold shadow-sm">
                            <i class="ri-add-line me-1"></i> Add Client
                        </a>
                    @endif
                </div>
            </div>

            <div class="card-body">

                <!-- FILTERS TOOLBAR -->
                <div class="filter-toolbar-box mb-4 p-3 row g-3 align-items-end">
                    <div class="col-lg-5 col-md-6 col-12">
                        <label class="form-label"><i class="ri-user-search-line text-primary me-1"></i> Search by Client Name:</label>
                        <select id="ClientFilter" class="form-select select2">
                            <option value="">All Clients</option>
                            @foreach($clientList as $client)
                                <option value="{{ $client->name }}">
                                    {{ $client->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12">
                        <label class="form-label"><i class="ri-filter-3-line text-warning me-1"></i> Attention &amp; Support Status:</label>
                        <select id="AttentionFilter" class="form-select" style="height:40px; border:1.5px solid #cbd5e1; border-radius:8px; font-size:13px; font-weight:500;">
                            <option value="">All Attention Levels</option>
                            <option value="High Attention">🔴 High Attention (Needs Manager Focus)</option>
                            <option value="Watchlist">🟡 Moderate Watchlist</option>
                            <option value="Healthy">🟢 Healthy (Zero Open Tickets)</option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-12 col-12">
                        <label class="form-label d-none d-lg-flex"><i class="ri-equalizer-line text-secondary me-1"></i> Actions:</label>
                        <div class="d-flex align-items-center gap-2 w-100">
                            <button type="button" class="btn-filter-apply flex-fill" id="btnApplyClientFilter" title="Apply Filters">
                                <i class="ri-filter-3-line"></i> Filter
                            </button>
                            <button type="button" class="btn-filter-reset flex-fill" id="btnResetFilters" title="Clear all filters">
                                <i class="ri-refresh-line"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>

                <!-- TABLE -->
                <div class="table-responsive">
                    <table class="table table-bordered dt-responsive nowrap table-hover align-middle"
                           id="client-table" style="width:100%">

                        <thead class="table-light">
                            <tr>
                                <th style="width:40px;">#</th>
                                <th style="width:90px;">Action</th>
                                <th>Client / Company</th>
                                <th>Contact Information</th>
                                <th class="text-center" style="width:80px;">Projects</th>
                                <th>Ticket Volume</th>
                                <th>Attention Assessment</th>
                                <th>Location / Address</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($clientList as $index => $client)
                                @php
                                    $attLvl = $client->attention_level ?? 'healthy';
                                    $openCount = (int)($client->open_tickets_count ?? 0);
                                    $totalCount = (int)($client->total_tickets_count ?? 0);
                                    $critCount = (int)($client->critical_open_tickets_count ?? 0);
                                @endphp
                                <tr>
                                    <!-- INDEX -->
                                    <td>{{ $index + 1 }}</td>

                                    <!-- ACTION -->
                                    <td>
                                        <div class="d-flex align-items-center gap-1">
                                            <a href="{{ route('clients.show', $client->id) }}"
                                               class="btn btn-sm btn-info py-1 px-2" title="View Client & Ticket History">
                                                <i class="ri-eye-line"></i>
                                            </a>

                                            {{-- 🔥 EDIT PERMISSION --}}
                                            @if(Auth::user()->is_admin == 'ADM' || ($permission && $permission->client_edit == 2))
                                                <a href="{{ route('clients.edit', $client->id) }}"
                                                   class="btn btn-sm btn-warning py-1 px-2" title="Edit Client Details">
                                                    <i class="ri-pencil-line"></i>
                                                </a>
                                            @endif

                                            {{-- 🔥 DELETE PERMISSION --}}
                                            @if(Auth::user()->is_admin == 'ADM' || ($permission && $permission->client_delete == 2))
                                                <form id="delete-form-{{ $client->id }}"
                                                      action="{{ route('clients.destroy', $client->id) }}"
                                                      method="POST"
                                                      style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="button"
                                                            class="btn btn-sm btn-danger sa-warning py-1 px-2"
                                                            data-id="{{ $client->id }}" title="Delete Client">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- CLIENT NAME & AVATAR -->
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if($client->image && file_exists(public_path('uploads/client/' . $client->image)))
                                                <img src="{{ asset('uploads/client/' . $client->image) }}"
                                                     width="38" height="38"
                                                     class="rounded-circle shadow-sm" style="object-fit:cover;">
                                            @else
                                                <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center" style="width:38px; height:38px;">
                                                    {{ strtoupper(substr($client->name, 0, 2)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <a href="{{ route('clients.show', $client->id) }}" class="fw-bold text-dark text-decoration-none">
                                                    {{ $client->name }}
                                                </a>
                                                <div class="text-muted" style="font-size:11px;">
                                                    ID: #{{ $client->id }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- CONTACT INFO -->
                                    <td>
                                        <div class="small fw-semibold text-dark"><i class="ri-mail-line text-muted me-1"></i>{{ $client->email }}</div>
                                        <div class="text-muted small"><i class="ri-phone-line text-muted me-1"></i>{{ $client->mobile_no }}</div>
                                    </td>

                                    <!-- PROJECTS COUNT -->
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border px-2 py-1">
                                            <i class="ri-folder-line me-1 text-primary"></i>{{ $client->projects_count ?? 0 }}
                                        </span>
                                    </td>

                                    <!-- TICKETS VOLUME -->
                                    <td>
                                        <div class="d-flex align-items-center gap-1">
                                            <span class="badge bg-secondary-subtle text-secondary border" title="Total tickets logged">
                                                {{ $totalCount }} Total
                                            </span>
                                            @if($openCount > 0)
                                                <span class="badge bg-danger" title="{{ $openCount }} active unresolved tickets">
                                                    {{ $openCount }} Open
                                                </span>
                                            @else
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                    0 Open
                                                </span>
                                            @endif

                                            @if($critCount > 0)
                                                <span class="badge bg-warning text-dark border" title="{{ $critCount }} critical priority ticket(s)">
                                                    🚨 {{ $critCount }} Critical
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- ATTENTION ASSESSMENT -->
                                    <td>
                                        @if($attLvl === 'high')
                                            <span class="badge badge-attention-high px-2 py-1">
                                                <i class="ri-alarm-warning-fill me-1"></i> High Attention
                                            </span>
                                        @elseif($attLvl === 'moderate')
                                            <span class="badge badge-attention-mod px-2 py-1">
                                                <i class="ri-alert-line me-1"></i> Watchlist
                                            </span>
                                        @else
                                            <span class="badge badge-attention-healthy px-2 py-1">
                                                <i class="ri-check-line me-1"></i> Healthy
                                            </span>
                                        @endif
                                    </td>

                                    <!-- ADDRESS -->
                                    <td>
                                        <span class="small text-muted">{{ $client->address ?: '-' }}</span>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-5">
                                        <i class="ri-user-unfollow-line display-5 d-block mb-2 opacity-50"></i>
                                        No client records found.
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

{{-- ================= BULK IMPORT MODAL ================= --}}
<div class="modal fade" id="bulkImportModal" tabindex="-1" aria-labelledby="bulkImportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px;">
            <div class="modal-header bg-primary text-white" style="border-top-left-radius:16px; border-top-right-radius:16px;">
                <h5 class="modal-title fw-bold" id="bulkImportModalLabel">
                    <i class="ri-upload-cloud-2-line me-2"></i> Bulk Import Clients (CSV)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('clients.import') }}" method="POST" enctype="multipart/form-data" id="bulkImportForm">
                @csrf
                <div class="modal-body p-4">
                    <!-- Step 1: Download Sample -->
                    <div class="p-3 bg-light rounded-3 border mb-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <strong class="d-block text-dark small"><i class="ri-file-download-line text-primary me-1"></i> Step 1: Download Sample Format</strong>
                                <span class="text-muted" style="font-size:11.5px;">Use our template columns: Name, Email, Mobile No, Address, Bio, Password.</span>
                            </div>
                            <a href="{{ route('clients.sample-import') }}" class="btn btn-sm btn-outline-primary fw-semibold flex-shrink-0">
                                <i class="ri-download-line me-1"></i> Sample CSV
                            </a>
                        </div>
                    </div>

                    <!-- Step 2: Upload CSV File -->
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small"><i class="ri-attachment-2 text-primary me-1"></i> Step 2: Select CSV File <span class="text-danger">*</span></label>
                        <input type="file" name="import_file" id="import_file" class="form-control" accept=".csv,.txt" required>
                        <div class="form-text" style="font-size:11px;">Supported format: Standard CSV file (max 10MB).</div>
                    </div>

                    <!-- Step 3: Duplicate Policy -->
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small"><i class="ri-shield-check-line text-primary me-1"></i> Duplicate Email Handling:</label>
                        <select name="duplicate_action" class="form-select form-select-sm">
                            <option value="skip" selected>Skip Existing (Ignore if email already exists)</option>
                            <option value="update">Update Existing (Overwrite name, phone &amp; address with new CSV data)</option>
                        </select>
                    </div>

                    <!-- Default Password -->
                    <div class="mb-2">
                        <label class="form-label fw-semibold text-secondary small">Default Password for Newly Created Clients:</label>
                        <input type="text" name="default_password" class="form-control form-control-sm" value="Client@123" placeholder="Client@123">
                        <div class="form-text" style="font-size:11px;">Clients can use this password to log into the client portal unless specified in CSV.</div>
                    </div>
                </div>

                <div class="modal-footer bg-light px-4 py-3" style="border-bottom-left-radius:16px; border-bottom-right-radius:16px;">
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4 fw-bold shadow-sm" id="btnSubmitImport">
                        <i class="ri-upload-2-line me-1"></i> Start Import Process
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================= MODAL: VIEW & DOWNLOAD CLIENT / EMPLOYEE DOCUMENTS ================= --}}
<div class="modal fade" id="modalViewClientDocs" tabindex="-1" aria-labelledby="modalViewClientDocsLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px;">
            <div class="modal-header bg-light py-3 border-bottom" style="border-top-left-radius:16px; border-top-right-radius:16px;">
                <div>
                    <h5 class="modal-title fw-bold text-dark mb-0" id="modalViewClientDocsLabel">
                        <i class="ri-file-text-line text-primary me-2"></i>
                        <span id="viewDocsClientName">Client</span> Documents Vault
                    </h5>
                    <small class="text-muted">Agreements, contracts, employee/staff verification docs, KYC &amp; project onboarding files</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-sm btn-primary py-1 px-3 fw-semibold" id="btnOpenUploadFromView">
                        <i class="ri-upload-2-line me-1"></i> Upload Document
                    </button>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            <div class="modal-body p-4">
                <div id="docsLoadingSpinner" class="text-center py-4">
                    <div class="spinner-border text-primary" role="status"></div>
                    <div class="text-muted small mt-2">Loading documents...</div>
                </div>

                <div id="docsEmptyState" class="text-center py-4 d-none">
                    <div class="rounded-circle bg-light d-inline-flex p-3 text-muted mb-2">
                        <i class="ri-folder-open-line fs-2"></i>
                    </div>
                    <h6 class="text-dark fw-semibold mb-1">No Documents Uploaded Yet</h6>
                    <p class="text-muted small mb-3">You can upload client contracts, employee/staff verification proofs, KYC, or service agreements.</p>
                    <button type="button" class="btn btn-sm btn-primary px-3 fw-semibold" id="btnUploadFirstDoc">
                        <i class="ri-upload-2-line me-1"></i> Upload First Document
                    </button>
                </div>

                <div class="table-responsive d-none" id="docsTableWrapper">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Document Title</th>
                                <th>Category / Type</th>
                                <th>File Details</th>
                                <th>Uploaded Date</th>
                                <th class="text-end" style="width:140px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="docsTableBody">
                            {{-- Populated dynamically via AJAX --}}
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="modal-footer bg-light py-2 px-3" style="border-bottom-left-radius:16px; border-bottom-right-radius:16px;">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

{{-- ================= MODAL: QUICK UPLOAD CLIENT / EMPLOYEE DOCUMENT ================= --}}
<div class="modal fade" id="modalQuickUploadDoc" tabindex="-1" aria-labelledby="modalQuickUploadDocLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px;">
            <div class="modal-header bg-primary text-white" style="border-top-left-radius:16px; border-top-right-radius:16px;">
                <div>
                    <h5 class="modal-title fw-bold text-white mb-0" id="modalQuickUploadDocLabel">
                        <i class="ri-upload-cloud-2-line me-2"></i> Upload Document
                    </h5>
                    <small class="text-white-50">Upload for: <strong id="quickUploadClientName" class="text-white">Client</strong></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="quickUploadDocForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="quickUploadClientId" name="client_id">

                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Document Title <span class="text-danger">*</span></label>
                        <input type="text" name="document_title" id="uploadDocTitle" class="form-control" placeholder="e.g. Employee ID Proof, Service Agreement, GST..." required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Document Type / Category <span class="text-danger">*</span></label>
                        <select name="document_type" id="uploadDocType" class="form-select" required>
                            <option value="employee_doc" selected>👤 Employee / Staff Document</option>
                            <option value="agreement">📄 Service Agreement</option>
                            <option value="contract">📜 Contract / SOW</option>
                            <option value="kyc">🪪 KYC / ID Proof</option>
                            <option value="gst">🏢 GST / Company Registration</option>
                            <option value="proposal">💼 Proposal / Quotation</option>
                            <option value="general">📁 General Attachment</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Select File <span class="text-danger">*</span></label>
                        <input type="file" name="document" id="uploadDocFile" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg,.zip" required>
                        <div class="form-text" style="font-size:11px;">Supported: PDF, Word, Excel, JPG, PNG, Zip (up to 25MB).</div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold text-dark">Notes (Optional)</label>
                        <textarea name="notes" id="uploadDocNotes" class="form-control" rows="2" placeholder="Brief notes or description about this document..."></textarea>
                    </div>

                    <div id="quickUploadErrorAlert" class="alert alert-danger py-2 px-3 small d-none mt-2"></div>
                </div>

                <div class="modal-footer bg-light px-4 py-3" style="border-bottom-left-radius:16px; border-bottom-right-radius:16px;">
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4 fw-bold shadow-sm" id="btnSubmitDocUpload">
                        <i class="ri-check-line me-1"></i> Upload Document
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('script')
<script>
    $(document).ready(function () {

    // ==============================
    // Select2 Filter
    // ==============================
    $('#ClientFilter').select2({
        placeholder: "Select Client Name",
        allowClear: true,
        width: '100%'
    });

    let table;

    // ==============================
    // DataTable INIT
    // ==============================
    function initTable() {
        if ($.fn.DataTable.isDataTable('#client-table')) {
            $('#client-table').DataTable().destroy();
        }

        table = $('#client-table').DataTable({
            dom:
                '<"row mb-3"<"col-md-6"B><"col-md-6 text-end"f>>' +
                'rt' +
                '<"row mt-3"<"col-md-6"l><"col-md-6 text-end"p>>',

            buttons: [
                { extend: 'copy', className: 'btn btn-sm btn-primary' },
                { extend: 'csv', className: 'btn btn-sm btn-success', text: '<i class="ri-file-text-line"></i> CSV' },
                { extend: 'excel', className: 'btn btn-sm btn-info', text: '<i class="ri-file-excel-line"></i> Excel' },
                { extend: 'pdf', className: 'btn btn-sm btn-danger', text: '<i class="ri-file-pdf-line"></i> PDF' },
                { extend: 'print', className: 'btn btn-sm btn-dark' }
            ],
            responsive: true,
            pageLength: 25,
            order: [[6, 'asc'], [0, 'asc']] // Show High Attention first
        });
    }

    // ==============================
    // FILTER: CLIENT NAME
    // ==============================
    $('#ClientFilter').on('change', function () {
        let value = $(this).val();
        if (!value) {
            table.column(2).search('').draw();
        } else {
            table.column(2).search(value).draw();
        }
    });

    // ==============================
    // FILTER: ATTENTION LEVEL
    // ==============================
    $('#AttentionFilter').on('change', function () {
        let val = $(this).val();
        if (!val) {
            table.column(6).search('').draw();
        } else {
            table.column(6).search(val).draw();
        }
    });

    // ==============================
    // ACTION: QUICK FILTER HIGH ATTENTION
    // ==============================
    $('#btnFilterHighAttention, #cardFilterHigh').on('click', function () {
        $('#AttentionFilter').val('High Attention').trigger('change');
    });

    // ==============================
    // ACTION: QUICK FILTER MODERATE WATCHLIST
    // ==============================
    $('#cardFilterModerate').on('click', function () {
        $('#AttentionFilter').val('Watchlist').trigger('change');
    });

    // ==============================
    // ACTION: APPLY / RESET FILTERS
    // ==============================
    $('#btnApplyClientFilter').on('click', function () {
        if (table) {
            table.draw();
        }
    });

    $('#btnResetFilters').on('click', function () {
        $('#ClientFilter').val('').trigger('change');
        $('#AttentionFilter').val('').trigger('change');
        table.search('').columns().search('').draw();
    });

    // ==============================================================
    // 📁 CLIENT & EMPLOYEE DOCUMENTS VAULT & UPLOAD HANDLERS
    // ==============================================================
    const modalViewDocsEl = document.getElementById('modalViewClientDocs');
    const modalViewDocs = modalViewDocsEl ? new bootstrap.Modal(modalViewDocsEl) : null;
    const modalUploadDocEl = document.getElementById('modalQuickUploadDoc');
    const modalUploadDoc = modalUploadDocEl ? new bootstrap.Modal(modalUploadDocEl) : null;

    let currentActiveClientId = null;
    let currentActiveClientName = '';

    // 1. OPEN VIEW DOCUMENTS MODAL
    $(document).on('click', '.btn-view-client-docs', function () {
        const clientId = $(this).data('id');
        const clientName = $(this).data('name') || 'Client';
        currentActiveClientId = clientId;
        currentActiveClientName = clientName;

        $('#viewDocsClientName').text(clientName);
        $('#docsLoadingSpinner').removeClass('d-none');
        $('#docsEmptyState').addClass('d-none');
        $('#docsTableWrapper').addClass('d-none');
        $('#docsTableBody').empty();

        modalViewDocs?.show();

        fetch(`/clients/${clientId}/documents/list`)
            .then(res => res.json())
            .then(data => {
                $('#docsLoadingSpinner').addClass('d-none');
                if (data.documents && data.documents.length > 0) {
                    let rows = '';
                    data.documents.forEach(doc => {
                        rows += `
                            <tr id="doc-modal-row-${doc.id}">
                                <td>
                                    <div class="fw-semibold text-dark">
                                        <i class="${doc.icon_class} me-1 fs-6"></i>
                                        ${doc.title}
                                    </div>
                                    ${doc.notes ? `<small class="text-muted d-block" style="font-size:11px;">${doc.notes}</small>` : ''}
                                </td>
                                <td>
                                    <span class="badge ${doc.badge_class}">${doc.type_label}</span>
                                </td>
                                <td>
                                    <div class="text-truncate text-secondary" style="max-width:180px; font-size:11.5px;" title="${doc.file_name}">${doc.file_name}</div>
                                    <small class="text-muted" style="font-size:10.5px;">${doc.file_size || ''}</small>
                                </td>
                                <td>
                                    <span class="text-muted" style="font-size:11.5px;">${doc.uploaded_date}</span>
                                </td>
                                <td class="text-end">
                                    <a href="${doc.file_url}" target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2" title="View / Download">
                                        <i class="ri-download-2-line"></i>
                                    </a>
                                    @if(Auth::user()->is_admin == 'ADM' || ($permission && $permission->client_edit == 2))
                                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 btn-ajax-delete-doc" data-id="${doc.id}" title="Delete Document">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        `;
                    });
                    $('#docsTableBody').html(rows);
                    $('#docsTableWrapper').removeClass('d-none');
                } else {
                    $('#docsEmptyState').removeClass('d-none');
                }
            })
            .catch(err => {
                console.error(err);
                $('#docsLoadingSpinner').addClass('d-none');
                $('#docsEmptyState').removeClass('d-none');
            });
    });

    // 2. OPEN QUICK UPLOAD MODAL
    function openQuickUpload(clientId, clientName) {
        currentActiveClientId = clientId;
        currentActiveClientName = clientName;
        $('#quickUploadClientId').val(clientId);
        $('#quickUploadClientName').text(clientName);
        $('#uploadDocTitle').val('');
        $('#uploadDocFile').val('');
        $('#uploadDocNotes').val('');
        $('#quickUploadErrorAlert').addClass('d-none').text('');
        $('#btnSubmitDocUpload').prop('disabled', false).html('<i class="ri-check-line me-1"></i> Upload Document');
        
        modalViewDocs?.hide();
        setTimeout(() => modalUploadDoc?.show(), 350);
    }

    $(document).on('click', '.btn-quick-upload-doc', function () {
        const id = $(this).data('id');
        const name = $(this).data('name') || 'Client';
        openQuickUpload(id, name);
    });

    $('#btnOpenUploadFromView, #btnUploadFirstDoc').on('click', function () {
        if (currentActiveClientId) {
            openQuickUpload(currentActiveClientId, currentActiveClientName);
        }
    });

    // 3. SUBMIT QUICK UPLOAD FORM VIA AJAX
    $('#quickUploadDocForm').on('submit', function (e) {
        e.preventDefault();
        const clientId = $('#quickUploadClientId').val();
        if (!clientId) return;

        const formData = new FormData(this);
        const submitBtn = $('#btnSubmitDocUpload');
        submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Uploading...');
        $('#quickUploadErrorAlert').addClass('d-none').text('');

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        fetch(`/clients/${clientId}/documents`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            submitBtn.prop('disabled', false).html('<i class="ri-check-line me-1"></i> Upload Document');
            if (data.success) {
                modalUploadDoc?.hide();
                if (window.Swal) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Document Uploaded!',
                        text: data.message || 'The document has been securely stored.',
                        timer: 1800,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    alert(data.message || 'Document uploaded successfully!');
                    window.location.reload();
                }
            } else {
                $('#quickUploadErrorAlert').removeClass('d-none').text(data.message || 'Failed to upload document.');
            }
        })
        .catch(err => {
            console.error(err);
            submitBtn.prop('disabled', false).html('<i class="ri-check-line me-1"></i> Upload Document');
            $('#quickUploadErrorAlert').removeClass('d-none').text('An error occurred during upload. Please check file format and size (max 25MB).');
        });
    });

    // 4. AJAX DELETE DOCUMENT FROM MODAL
    $(document).on('click', '.btn-ajax-delete-doc', function () {
        const docId = $(this).data('id');
        if (!confirm('Are you sure you want to delete this document?')) return;

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        fetch(`/clients/documents/${docId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const row = document.getElementById(`doc-modal-row-${docId}`);
                if (row) row.remove();
                if ($('#docsTableBody tr').length === 0) {
                    $('#docsTableWrapper').addClass('d-none');
                    $('#docsEmptyState').removeClass('d-none');
                }
            } else {
                alert(data.message || 'Failed to delete document.');
            }
        })
        .catch(err => {
            console.error(err);
            alert('An error occurred while deleting the document.');
        });
    });

    // ==============================
    // SUBMIT IMPORT LOADING STATE
    // ==============================
    $('#bulkImportForm').on('submit', function () {
        $('#btnSubmitImport').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Importing Clients...');
    });

    // ==============================
    // DELETE CONFIRMATION
    // ==============================
    $(document).on('click', '.sa-warning', function () {
        let id = $(this).data('id');
        Swal.fire({
            title: "Delete Client?",
            text: "This client record will be removed from the system.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            confirmButtonText: "Yes, delete client"
        }).then((result) => {
            if (result.isConfirmed) {
                $('#delete-form-' + id).submit();
            }
        });
    });

    initTable();
});
</script>
@endsection
