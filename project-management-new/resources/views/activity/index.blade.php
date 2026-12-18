@extends('layouts.app')

@section('title', 'Activity Logs & DB Space Manager')

@section('css')
<style>
    .activity-badge-create { background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
    .activity-badge-update { background-color: #e0f2fe; color: #075985; border: 1px solid #bae6fd; }
    .activity-badge-delete { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    .activity-badge-status { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .activity-badge-assign { background-color: #ede9fe; color: #5b21b6; border: 1px solid #ddd6fe; }
    .activity-badge-default { background-color: #f3f4f6; color: #374151; border: 1px solid #e5e7eb; }

    .action-icon-btn {
        width: 30px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        border: 1px solid #e5e7eb;
        background: #fff;
        color: #64748b;
        transition: all 0.15s ease;
    }
    .action-icon-btn:hover {
        background: #fee2e2;
        color: #ef4444;
        border-color: #fca5a5;
    }
    .stat-card-gradient {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border: 1px solid #e2e8f0;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .stat-card-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
    }
    .space-preview-box {
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 8px;
    }
</style>
@endsection

@section('content')

<!-- HEADER & CONTROLS BAR -->
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 bg-white rounded-3 shadow-sm border">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-primary-subtle text-primary fs-3 d-flex align-items-center justify-content-center flex-shrink-0 border border-primary-subtle" style="width:50px; height:50px;">
                    <i class="ri-history-line"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h4 class="mb-0 fw-bold text-dark">Activity Logs & Audit Trail</h4>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2.5 py-1" style="font-size:11px;">
                            {{ number_format($totalLogsCount) }} Total Recorded
                        </span>
                    </div>
                    <p class="text-muted small mb-0 mt-1">
                        Track system activities, logins, module changes, and manage database storage space.
                    </p>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                @if($canDelete)
                    <button type="button" class="btn btn-danger btn-sm px-3 py-2 rounded-pill d-flex align-items-center gap-1.5 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalDBSpaceManager">
                        <i class="ri-delete-bin-line fs-5"></i> DB Space Manager & Purge
                    </button>
                @endif
                <a href="{{ route('activities.index') }}" class="btn btn-outline-secondary btn-sm px-3 py-2 rounded-pill d-flex align-items-center gap-1.5 fw-medium">
                    <i class="ri-refresh-line"></i> Refresh
                </a>
            </div>
        </div>
    </div>
</div>

<!-- STATS CARDS -->
<div class="row g-3 mb-3">
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card stat-card-gradient h-100 rounded-3 shadow-sm">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size:11px; letter-spacing:0.5px;">Scope Total Logs</div>
                    <h3 class="fw-bold text-dark mb-0 mt-1">{{ number_format($totalLogsCount) }}</h3>
                    <span class="text-muted small" style="font-size:11px;">Activity records in scope</span>
                </div>
                <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width:46px; height:46px;">
                    <i class="ri-file-list-3-line fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card stat-card-gradient h-100 rounded-3 shadow-sm">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size:11px; letter-spacing:0.5px;">This Month</div>
                    <h3 class="fw-bold text-info mb-0 mt-1">{{ number_format($monthLogsCount) }}</h3>
                    <span class="text-muted small" style="font-size:11px;">Since {{ now()->startOfMonth()->format('d M') }}</span>
                </div>
                <div class="rounded-circle bg-info-subtle text-info d-flex align-items-center justify-content-center" style="width:46px; height:46px;">
                    <i class="ri-calendar-event-line fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card stat-card-gradient h-100 rounded-3 shadow-sm">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size:11px; letter-spacing:0.5px;">Today's Operations</div>
                    <h3 class="fw-bold text-success mb-0 mt-1">{{ number_format($todayLogsCount) }}</h3>
                    <span class="text-muted small" style="font-size:11px;">Executed today</span>
                </div>
                <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width:46px; height:46px;">
                    <i class="ri-flashlight-line fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card stat-card-gradient h-100 rounded-3 shadow-sm">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size:11px; letter-spacing:0.5px;">Estimated DB Space</div>
                    <h3 class="fw-bold text-warning mb-0 mt-1">{{ $estStorageFormatted }}</h3>
                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle" style="font-size:10px;">
                        @if($canDelete) Space Cleanup Active @else Read Only @endif
                    </span>
                </div>
                <div class="rounded-circle bg-warning-subtle text-warning d-flex align-items-center justify-content-center" style="width:46px; height:46px;">
                    <i class="ri-database-2-line fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FILTER CARD -->
<div class="card border rounded-3 shadow-sm mb-3">
    <div class="card-header bg-white py-2.5 px-3 border-bottom d-flex align-items-center justify-content-between">
        <span class="fw-semibold text-dark small">
            <i class="ri-filter-3-line me-1 text-primary"></i> Filter &amp; Search Activity Logs
        </span>
        @if(request()->hasAny(['company_id', 'auth_id', 'operation', 'table_name', 'search', 'from_date', 'to_date']))
            <a href="{{ route('activities.index') }}" class="text-danger small text-decoration-none">
                <i class="ri-close-circle-line me-0.5"></i> Clear All Filters
            </a>
        @endif
    </div>
    <div class="card-body p-3">
        <form method="GET" action="{{ route('activities.index') }}" id="filterForm">
            <div class="row g-2.5 align-items-end">
                @if($isSuperAdmin)
                    <div class="col-12 col-md-3">
                        <label class="form-label text-muted small fw-semibold mb-1">Company Workspace</label>
                        <select name="company_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="all" {{ (!$filterCompanyId || $filterCompanyId === 'all') ? 'selected' : '' }}>
                                All Companies (Global View)
                            </option>
                            <option value="legacy_system" {{ $filterCompanyId === 'legacy_system' ? 'selected' : '' }}>
                                ⚙️ Legacy / System Logs (No Company)
                            </option>
                            @foreach($companies as $comp)
                                <option value="{{ $comp->id }}" {{ (string)$filterCompanyId === (string)$comp->id ? 'selected' : '' }}>
                                    {{ $comp->name }} ({{ $comp->company_code ?? 'COM' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <div class="col-12 col-md-3">
                        <label class="form-label text-muted small fw-semibold mb-1">Company Scope</label>
                        <div class="form-control form-control-sm bg-light text-muted d-flex align-items-center justify-content-between">
                            <span class="fw-semibold text-dark text-truncate">{{ Auth::user()->name }}</span>
                            <span class="badge bg-secondary-subtle text-secondary" style="font-size:10px;">Your Company</span>
                        </div>
                    </div>
                @endif

                <div class="col-12 col-md-2">
                    <label class="form-label text-muted small fw-semibold mb-1">Employee / User</label>
                    <select name="auth_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Users</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ (string)$filterAuthId === (string)$user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-2">
                    <label class="form-label text-muted small fw-semibold mb-1">Operation</label>
                    <select name="operation" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Operations</option>
                        @foreach($distinctOperations as $op)
                            <option value="{{ $op }}" {{ $filterOperation === $op ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $op)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-2">
                    <label class="form-label text-muted small fw-semibold mb-1">Module / Table</label>
                    <select name="table_name" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Modules</option>
                        @foreach($distinctTables as $tbl)
                            <option value="{{ $tbl }}" {{ $filterTable === $tbl ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $tbl)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-1.5" style="flex: 1 1 120px;">
                    <label class="form-label text-muted small fw-semibold mb-1">From Date</label>
                    <input type="date" name="from_date" value="{{ $fromDate }}" class="form-control form-control-sm">
                </div>

                <div class="col-6 col-md-1.5" style="flex: 1 1 120px;">
                    <label class="form-label text-muted small fw-semibold mb-1">To Date</label>
                    <input type="date" name="to_date" value="{{ $toDate }}" class="form-control form-control-sm">
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label text-muted small fw-semibold mb-1">Keyword Search</label>
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Search description, user...">
                        <button class="btn btn-primary" type="submit">
                            <i class="ri-search-line"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- BATCH ACTION BAR (Hidden by default, shown when checkboxes checked) -->
@if($canDelete)
<div id="bulkActionBar" class="alert alert-info py-2 px-3 border-info-subtle rounded-3 mb-3 d-none align-items-center justify-content-between shadow-sm">
    <div class="d-flex align-items-center gap-2">
        <i class="ri-checkbox-multiple-line fs-5 text-info"></i>
        <span class="small fw-semibold text-dark"><span id="selectedCountBadge">0</span> activity logs selected on this page.</span>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-outline-secondary btn-sm py-1 px-2.5" id="btnClearSelection">
            Clear
        </button>
        <button type="button" class="btn btn-danger btn-sm py-1 px-3 d-flex align-items-center gap-1" id="btnDeleteSelected">
            <i class="ri-delete-bin-line"></i> Delete Selected
        </button>
    </div>
</div>
@endif

<!-- ACTIVITY LOGS DATA TABLE -->
<div class="card border rounded-3 shadow-sm">
    <div class="card-header bg-white py-3 px-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark">Activity Log Records</h6>
            <span class="badge bg-light text-muted border" style="font-size:11px;">
                Showing {{ $activities->firstItem() ?? 0 }} - {{ $activities->lastItem() ?? 0 }} of {{ number_format($activities->total()) }}
            </span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <form method="GET" action="{{ route('activities.index') }}" class="d-flex align-items-center gap-1.5 m-0">
                @foreach(request()->except('per_page', 'page') as $k => $v)
                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                @endforeach
                <label class="text-muted small mb-0 text-nowrap">Per page:</label>
                <select name="per_page" class="form-select form-select-sm" style="width:75px;" onchange="this.form.submit()">
                    <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                    <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                </select>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
            <thead class="table-light text-muted small text-uppercase" style="font-size: 11px; letter-spacing: 0.4px;">
                <tr>
                    @if($canDelete)
                    <th style="width: 40px;" class="text-center">
                        <input type="checkbox" class="form-check-input" id="checkAllLogs">
                    </th>
                    @endif
                    <th style="width: 80px;">ID</th>
                    <th style="width: 170px;">Date &amp; Time</th>
                    @if($isSuperAdmin)
                    <th style="width: 150px;">Company</th>
                    @endif
                    <th style="width: 180px;">Performed By</th>
                    <th style="width: 120px;">Operation</th>
                    <th style="width: 130px;">Module</th>
                    <th>Activity Description</th>
                    @if($canDelete)
                    <th style="width: 70px;" class="text-center">Action</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($activities as $act)
                <tr id="row-activity-{{ $act->id }}">
                    @if($canDelete)
                    <td class="text-center">
                        <input type="checkbox" class="form-check-input row-log-check" value="{{ $act->id }}">
                    </td>
                    @endif

                    <td class="text-muted fw-semibold" style="font-size:12px;">#{{ $act->id }}</td>

                    <td>
                        <div class="fw-semibold text-dark">{{ $act->created_at ? $act->created_at->format('d M Y, h:i A') : 'N/A' }}</div>
                        <div class="text-muted small" style="font-size: 11px;">
                            {{ $act->created_at ? $act->created_at->diffForHumans() : '' }}
                        </div>
                    </td>

                    @if($isSuperAdmin)
                    <td>
                        @if($act->company)
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                                {{ $act->company->name }}
                            </span>
                        @else
                            <span class="badge bg-light text-muted border px-2 py-1">
                                System / Global
                            </span>
                        @endif
                    </td>
                    @endif

                    <td>
                        @if($act->user)
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-secondary-subtle text-secondary fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width:28px; height:28px; font-size:11px;">
                                    {{ strtoupper(substr($act->user->name, 0, 1)) }}
                                </div>
                                <div class="text-truncate" style="max-width: 140px;">
                                    <div class="fw-semibold text-dark text-truncate">{{ $act->user->name }}</div>
                                    <div class="text-muted small text-truncate" style="font-size: 10.5px;">{{ $act->user->email }}</div>
                                </div>
                            </div>
                        @else
                            <span class="text-muted fst-italic">User #{{ $act->auth_id ?? 'N/A' }}</span>
                        @endif
                    </td>

                    <td>
                        @php
                            $op = strtolower($act->operation);
                            $badgeClass = match(true) {
                                str_contains($op, 'create') || str_contains($op, 'add') => 'activity-badge-create',
                                str_contains($op, 'delete') || str_contains($op, 'purge') || str_contains($op, 'remove') => 'activity-badge-delete',
                                str_contains($op, 'status') => 'activity-badge-status',
                                str_contains($op, 'assign') => 'activity-badge-assign',
                                str_contains($op, 'update') || str_contains($op, 'edit') => 'activity-badge-update',
                                default => 'activity-badge-default',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }} px-2 py-1 text-uppercase" style="font-size: 10px; font-weight: 600;">
                            {{ str_replace('_', ' ', $act->operation ?? 'Action') }}
                        </span>
                    </td>

                    <td>
                        <span class="badge bg-light text-dark border px-2 py-1">
                            <i class="ri-folder-line me-1 text-muted"></i>
                            {{ ucfirst(str_replace('_', ' ', $act->table_name ?? 'System')) }}
                        </span>
                    </td>

                    <td>
                        <div class="text-dark fw-medium" style="max-width: 480px; word-break: break-word;">
                            {{ $act->description ?? 'No description provided' }}
                        </div>
                        @if($act->remark)
                            <div class="text-muted small mt-0.5" style="font-size: 11px;">
                                <i class="ri-information-line me-0.5"></i> {{ $act->remark }}
                            </div>
                        @endif
                    </td>

                    @if($canDelete)
                    <td class="text-center">
                        <button type="button" class="action-icon-btn btn-delete-single" data-id="{{ $act->id }}" title="Delete this log record">
                            <i class="ri-delete-bin-line"></i>
                        </button>
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="{{ 6 + ($isSuperAdmin ? 1 : 0) + ($canDelete ? 2 : 0) }}" class="text-center py-5">
                        <div class="py-4">
                            <i class="ri-history-line text-muted" style="font-size: 48px;"></i>
                            <h6 class="text-dark fw-semibold mt-2 mb-1">No Activity Logs Found</h6>
                            <p class="text-muted small mb-0">No activity records match your current filters or search query.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($activities->hasPages())
    <div class="card-footer bg-white border-top py-2.5 px-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="small text-muted">
            Page {{ $activities->currentPage() }} of {{ $activities->lastPage() }}
        </div>
        <div>
            {{ $activities->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @endif
</div>

<!-- ============================================================== -->
<!-- DB SPACE MANAGER & PURGE MODAL                                 -->
<!-- ============================================================== -->
@if($canDelete)
<div class="modal fade" id="modalDBSpaceManager" tabindex="-1" aria-labelledby="modalDBSpaceManagerLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white py-3 px-4">
                <div class="d-flex align-items-center gap-2.5">
                    <div class="rounded-circle bg-white text-danger d-flex align-items-center justify-content-center" style="width:36px; height:36px;">
                        <i class="ri-database-2-line fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="modalDBSpaceManagerLabel">DB Space Manager - Activity Log Cleanup</h5>
                        <p class="small mb-0 text-white-50">Purge historical activity logs to reclaim database storage &amp; boost performance</p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                <div class="alert alert-warning py-2.5 px-3 border-warning-subtle rounded-3 mb-3 d-flex align-items-start gap-2.5">
                    <i class="ri-alert-line fs-4 text-warning flex-shrink-0 mt-0.5"></i>
                    <div class="small">
                        <strong>Important Data Notice:</strong> Purging will permanently delete matching activity logs from the database. This action frees up disk space immediately and cannot be undone.
                    </div>
                </div>

                <form id="formPurgeLogs">
                    @csrf
                    <div class="row g-3">
                        <!-- Company Scope Selection -->
                        @if($isSuperAdmin)
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">
                                Target Company Scope <span class="text-danger">*</span>
                            </label>
                            <select name="company_id" id="purge_company_id" class="form-select form-select-sm" required>
                                <option value="all">🌍 All Companies (Entire System Cleanup)</option>
                                <option value="legacy_system">⚙️ Legacy / System Logs (No Company Attached)</option>
                                @foreach($companies as $comp)
                                    <option value="{{ $comp->id }}">{{ $comp->name }} ({{ $comp->company_code ?? 'COM' }})</option>
                                @endforeach
                            </select>
                            <div class="form-text text-muted" style="font-size:11px;">Super Admin can target specific company or entire database.</div>
                        </div>
                        @else
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Target Company Scope</label>
                            <input type="text" class="form-control form-control-sm bg-light" value="{{ Auth::user()->name }} (Your Company Only)" readonly>
                            <input type="hidden" name="company_id" id="purge_company_id" value="{{ Auth::user()->id }}">
                            <div class="form-text text-muted" style="font-size:11px;">You can only purge activity logs belonging to your company.</div>
                        </div>
                        @endif

                        <!-- User / Employee Scope Selection -->
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Target Employee (Optional)</label>
                            <select name="auth_id" id="purge_auth_id" class="form-select form-select-sm">
                                <option value="all">All Employees / Users in Scope</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                @endforeach
                            </select>
                            <div class="form-text text-muted" style="font-size:11px;">Optionally limit cleanup to a specific employee's logs.</div>
                        </div>

                        <!-- Timeframe Selection -->
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">
                                Cleanup Timeframe <span class="text-danger">*</span>
                            </label>
                            <select name="timeframe" id="purge_timeframe" class="form-select form-select-sm" required>
                                <option value="30_days" selected>📅 Older than 30 Days (Recommended Monthly Clean)</option>
                                <option value="7_days">⚡ Older than 7 Days (Weekly Deep Clean)</option>
                                <option value="90_days">🗄️ Older than 90 Days (Quarterly Clean)</option>
                                <option value="custom">📆 Custom Date Range</option>
                                <option value="all">⚠️ All Historical Logs (Delete all matching)</option>
                            </select>
                        </div>

                        <!-- Module Filter (Optional) -->
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Target Module (Optional)</label>
                            <select name="table_name" id="purge_table_name" class="form-select form-select-sm">
                                <option value="all">All Modules / Tables</option>
                                @foreach($distinctTables as $tbl)
                                    <option value="{{ $tbl }}">{{ ucfirst(str_replace('_', ' ', $tbl)) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Custom Date Range (Hidden by default, shown if timeframe === 'custom') -->
                        <div class="col-12 d-none" id="customDateRangeBox">
                            <div class="row g-2 p-2.5 bg-light rounded-3 border">
                                <div class="col-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">From Date</label>
                                    <input type="date" name="from_date" id="purge_from_date" class="form-control form-control-sm">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-semibold text-muted mb-1">To Date</label>
                                    <input type="date" name="to_date" id="purge_to_date" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>

                        <!-- LIVE IMPACT CALCULATION PREVIEW -->
                        <div class="col-12">
                            <div class="space-preview-box p-3">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="small fw-bold text-dark">
                                        <i class="ri-pie-chart-line me-1 text-primary"></i> Estimated Storage Cleanup Impact:
                                    </span>
                                    <button type="button" class="btn btn-sm btn-outline-primary py-0.5 px-2" id="btnRecalculateImpact" style="font-size:11px;">
                                        <i class="ri-refresh-line me-1"></i> Recalculate
                                    </button>
                                </div>

                                <div class="row g-2 text-center">
                                    <div class="col-6">
                                        <div class="p-2 bg-white rounded border">
                                            <div class="text-muted small" style="font-size:11px;">Matching Logs to Delete</div>
                                            <div class="fs-5 fw-bold text-danger" id="previewCountBadge">Calculating...</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-2 bg-white rounded border">
                                            <div class="text-muted small" style="font-size:11px;">Estimated DB Space Freed</div>
                                            <div class="fs-5 fw-bold text-success" id="previewSpaceBadge">Calculating...</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Confirmation Checkbox -->
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="confirmPurgeCheck">
                                <label class="form-check-label small text-dark fw-medium" for="confirmPurgeCheck">
                                    I confirm that I want to permanently delete these activity logs to optimize database space.
                                </label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer bg-light py-2.5 px-4 d-flex align-items-center justify-content-between">
                <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger btn-sm px-4 fw-semibold d-flex align-items-center gap-1.5" id="btnExecutePurge" disabled>
                    <i class="ri-delete-bin-line"></i> Purge &amp; Free DB Space
                </button>
            </div>
        </div>
    </div>
</div>
@endif

@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    /* ============================================================== */
    /* 1. SELECTION & BULK DELETE                                      */
    /* ============================================================== */
    const checkAll = document.getElementById('checkAllLogs');
    const rowChecks = document.querySelectorAll('.row-log-check');
    const bulkActionBar = document.getElementById('bulkActionBar');
    const selectedCountBadge = document.getElementById('selectedCountBadge');
    const btnClearSelection = document.getElementById('btnClearSelection');
    const btnDeleteSelected = document.getElementById('btnDeleteSelected');

    function updateBulkBar() {
        const checked = document.querySelectorAll('.row-log-check:checked');
        if (checked.length > 0) {
            bulkActionBar?.classList.remove('d-none');
            bulkActionBar?.classList.add('d-flex');
            if (selectedCountBadge) selectedCountBadge.textContent = checked.length;
        } else {
            bulkActionBar?.classList.add('d-none');
            bulkActionBar?.classList.remove('d-flex');
        }
    }

    if (checkAll) {
        checkAll.addEventListener('change', function () {
            rowChecks.forEach(cb => cb.checked = checkAll.checked);
            updateBulkBar();
        });
    }

    rowChecks.forEach(cb => {
        cb.addEventListener('change', function () {
            if (!this.checked && checkAll) checkAll.checked = false;
            if (document.querySelectorAll('.row-log-check:checked').length === rowChecks.length && checkAll) {
                checkAll.checked = true;
            }
            updateBulkBar();
        });
    });

    btnClearSelection?.addEventListener('click', function () {
        if (checkAll) checkAll.checked = false;
        rowChecks.forEach(cb => cb.checked = false);
        updateBulkBar();
    });

    /* Bulk Delete Action */
    btnDeleteSelected?.addEventListener('click', function () {
        const checked = Array.from(document.querySelectorAll('.row-log-check:checked')).map(cb => parseInt(cb.value));
        if (checked.length === 0) return;

        if (!confirm(`Are you sure you want to permanently delete the ${checked.length} selected activity logs?`)) {
            return;
        }

        btnDeleteSelected.disabled = true;
        btnDeleteSelected.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Deleting...';

        fetch("{{ route('activities.bulk-destroy') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ ids: checked })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(data.message || 'Selected activity logs deleted successfully.');
                window.location.reload();
            } else {
                alert(data.message || 'Failed to delete selected activity logs.');
                btnDeleteSelected.disabled = false;
                btnDeleteSelected.innerHTML = '<i class="ri-delete-bin-line"></i> Delete Selected';
            }
        })
        .catch(err => {
            console.error(err);
            alert('An unexpected error occurred while deleting.');
            btnDeleteSelected.disabled = false;
            btnDeleteSelected.innerHTML = '<i class="ri-delete-bin-line"></i> Delete Selected';
        });
    });

    /* ============================================================== */
    /* 2. SINGLE ROW DELETE                                           */
    /* ============================================================== */
    document.querySelectorAll('.btn-delete-single').forEach(btn => {
        btn.addEventListener('click', function () {
            const logId = this.getAttribute('data-id');
            if (!confirm(`Are you sure you want to delete activity log #${logId}?`)) return;

            const row = document.getElementById(`row-activity-${logId}`);
            if (row) row.style.opacity = '0.4';

            fetch(`/activity-logs/${logId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (row) {
                        row.remove();
                    }
                } else {
                    alert(data.message || 'Failed to delete activity log.');
                    if (row) row.style.opacity = '1';
                }
            })
            .catch(err => {
                console.error(err);
                alert('An unexpected error occurred while deleting.');
                if (row) row.style.opacity = '1';
            });
        });
    });

    /* ============================================================== */
    /* 3. DB SPACE MANAGER PURGE MODAL & LIVE PREVIEW                 */
    /* ============================================================== */
    const purgeTimeframe = document.getElementById('purge_timeframe');
    const customDateRangeBox = document.getElementById('customDateRangeBox');
    const confirmPurgeCheck = document.getElementById('confirmPurgeCheck');
    const btnExecutePurge = document.getElementById('btnExecutePurge');
    const btnRecalculateImpact = document.getElementById('btnRecalculateImpact');
    const previewCountBadge = document.getElementById('previewCountBadge');
    const previewSpaceBadge = document.getElementById('previewSpaceBadge');

    function toggleCustomDate() {
        if (purgeTimeframe?.value === 'custom') {
            customDateRangeBox?.classList.remove('d-none');
        } else {
            customDateRangeBox?.classList.add('d-none');
        }
    }

    purgeTimeframe?.addEventListener('change', function () {
        toggleCustomDate();
        loadPurgePreview();
    });

    confirmPurgeCheck?.addEventListener('change', function () {
        if (btnExecutePurge) btnExecutePurge.disabled = !this.checked;
    });

    document.getElementById('purge_company_id')?.addEventListener('change', loadPurgePreview);
    document.getElementById('purge_auth_id')?.addEventListener('change', loadPurgePreview);
    document.getElementById('purge_table_name')?.addEventListener('change', loadPurgePreview);
    document.getElementById('purge_from_date')?.addEventListener('change', loadPurgePreview);
    document.getElementById('purge_to_date')?.addEventListener('change', loadPurgePreview);
    btnRecalculateImpact?.addEventListener('click', loadPurgePreview);

    function loadPurgePreview() {
        if (!previewCountBadge) return;
        previewCountBadge.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
        if (previewSpaceBadge) previewSpaceBadge.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

        const payload = {
            company_id: document.getElementById('purge_company_id')?.value || 'all',
            auth_id: document.getElementById('purge_auth_id')?.value || 'all',
            table_name: document.getElementById('purge_table_name')?.value || 'all',
            timeframe: document.getElementById('purge_timeframe')?.value || '30_days',
            from_date: document.getElementById('purge_from_date')?.value || '',
            to_date: document.getElementById('purge_to_date')?.value || ''
        };

        fetch("{{ route('activities.purge-preview') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                previewCountBadge.textContent = `${data.count_formatted} logs`;
                if (previewSpaceBadge) previewSpaceBadge.textContent = data.est_size;
            } else {
                previewCountBadge.textContent = '0 logs';
                if (previewSpaceBadge) previewSpaceBadge.textContent = '0 B';
            }
        })
        .catch(err => {
            console.error(err);
            previewCountBadge.textContent = 'Error';
            if (previewSpaceBadge) previewSpaceBadge.textContent = 'Error';
        });
    }

    // Load preview when modal opens
    const modalDBSpaceManager = document.getElementById('modalDBSpaceManager');
    if (modalDBSpaceManager) {
        modalDBSpaceManager.addEventListener('shown.bs.modal', function () {
            toggleCustomDate();
            loadPurgePreview();
        });
    }

    /* Execute Purge */
    btnExecutePurge?.addEventListener('click', function () {
        if (!confirmPurgeCheck?.checked) return;

        if (!confirm("FINAL CONFIRMATION:\nAre you absolutely sure you want to purge the selected activity logs from the database?\nThis action cannot be undone.")) {
            return;
        }

        btnExecutePurge.disabled = true;
        btnExecutePurge.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Purging Database...';

        const payload = {
            company_id: document.getElementById('purge_company_id')?.value || 'all',
            auth_id: document.getElementById('purge_auth_id')?.value || 'all',
            table_name: document.getElementById('purge_table_name')?.value || 'all',
            timeframe: document.getElementById('purge_timeframe')?.value || '30_days',
            from_date: document.getElementById('purge_from_date')?.value || '',
            to_date: document.getElementById('purge_to_date')?.value || ''
        };

        fetch("{{ route('activities.purge') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(data.message || 'Database space reclaimed successfully!');
                window.location.reload();
            } else {
                alert(data.message || 'Failed to purge activity logs.');
                btnExecutePurge.disabled = false;
                btnExecutePurge.innerHTML = '<i class="ri-delete-bin-line"></i> Purge & Free DB Space';
            }
        })
        .catch(err => {
            console.error(err);
            alert('An unexpected error occurred during database cleanup.');
            btnExecutePurge.disabled = false;
            btnExecutePurge.innerHTML = '<i class="ri-delete-bin-line"></i> Purge & Free DB Space';
        });
    });
});
</script>
@endsection
