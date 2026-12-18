@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/performance-reports.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<div class="perf-page">

    <!-- Breadcrumb & Top bar -->
    <div class="perf-breadcrumb">
        <a href="{{ url('/report') }}"><i class="ri-home-4-line"></i> Reports</a>
        <span>/</span>
        <a href="{{ url('/report#other') }}">Other Reports</a>
        <span>/</span>
        <span>Activity Logs</span>
    </div>

    <div class="perf-header">
        <div>
            <h4 class="perf-title">
                <i class="ri-file-list-3-line"></i> Activity Logs
            </h4>
            <p class="perf-subtitle">
                Audit trail of actions, record modifications, and profile changes performed across the system.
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
                <h5>Total Logged Activities</h5>
                <div class="stat-value">{{ number_format($totalActivities) }}</div>
            </div>
            <div class="perf-stat-icon icon-blue">
                <i class="ri-history-line"></i>
            </div>
        </div>

        <div class="perf-stat-card">
            <div class="perf-stat-info">
                <h5>Today's Activities</h5>
                <div class="stat-value">{{ number_format($todayActivities) }}</div>
            </div>
            <div class="perf-stat-icon icon-green">
                <i class="ri-calendar-check-line"></i>
            </div>
        </div>

        <div class="perf-stat-card">
            <div class="perf-stat-info">
                <h5>Employees Tracked</h5>
                <div class="stat-value">{{ number_format($distinctEmployees) }}</div>
            </div>
            <div class="perf-stat-icon icon-purple">
                <i class="ri-user-settings-line"></i>
            </div>
        </div>

        <div class="perf-stat-card">
            <div class="perf-stat-info">
                <h5>Action Categories</h5>
                <div class="stat-value">{{ $actionTypes->count() }}</div>
            </div>
            <div class="perf-stat-icon icon-amber">
                <i class="ri-apps-line"></i>
            </div>
        </div>
    </div>

    <!-- Filters Form -->
    <div class="perf-card">
        <form method="GET" action="{{ route('activity_logs') }}" id="actFilterForm">
            <div class="perf-filter-grid">
                <div class="perf-field">
                    <label>Action Type</label>
                    <select name="action">
                        <option value="All">All Action Types</option>
                        @foreach($actionTypes as $act)
                            <option value="{{ $act }}" {{ request('action') == $act ? 'selected' : '' }}>
                                {{ $act }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="perf-field">
                    <label>From Date</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}">
                </div>

                <div class="perf-field">
                    <label>To Date</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}">
                </div>

                <div class="perf-field" style="grid-column: span 2;">
                    <label>Search Query</label>
                    <input type="text" name="search" placeholder="Search by Employee, Description, IP, or Performed By..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="perf-actions">
                <button type="submit" class="btn-perf-primary">
                    <i class="ri-filter-3-line"></i> Apply Filters
                </button>

                <a href="{{ route('activity_logs') }}" class="btn-perf-reset">
                    <i class="ri-refresh-line"></i> Reset
                </a>

                <button type="submit" name="export" value="excel" class="btn-perf-excel ms-auto">
                    <i class="ri-file-excel-2-line"></i> Export to Excel
                </button>
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class="perf-table-card">
        <div class="perf-table-header">
            <div class="perf-table-title">
                <i class="ri-time-line text-primary"></i> Activity Log Records ({{ $logs->total() }})
            </div>
            <div>
                <span class="badge bg-light text-muted border px-2 py-1" style="font-size: 12px;">
                    Page {{ $logs->currentPage() }} of {{ $logs->lastPage() }}
                </span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="perf-table">
                <thead>
                    <tr>
                        <th style="width: 70px;">ID</th>
                        <th>Timestamp</th>
                        <th>Employee</th>
                        <th>Department</th>
                        <th>Action</th>
                        <th>Description</th>
                        <th>IP Address</th>
                        <th style="text-align: right;">Data Snapshot</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        @php
                            $emp = $log->employee;
                            $dept = $emp->currentWorkProfile->department->name ?? '-';
                            $initials = $emp ? strtoupper(substr($emp->first_name ?? 'E', 0, 1) . substr($emp->last_name ?? 'M', 0, 1)) : 'SY';
                        @endphp
                        <tr>
                            <td class="font-monospace text-muted">#{{ $log->id }}</td>
                            <td>
                                <div style="font-weight: 600; color: #1e293b;">
                                    {{ \Carbon\Carbon::parse($log->created_at)->format('d-M-Y') }}
                                </div>
                                <div style="font-size: 11.5px; color: #64748b; font-family: monospace;">
                                    {{ \Carbon\Carbon::parse($log->created_at)->format('H:i:s A') }}
                                </div>
                            </td>
                            <td>
                                @if($emp)
                                    <div class="emp-pill">
                                        <div class="emp-avatar">{{ $initials }}</div>
                                        <div class="emp-details">
                                            <div class="emp-name">{{ $emp->first_name }} {{ $emp->last_name }}</div>
                                            <div class="emp-code">{{ $emp->employee_code }}</div>
                                        </div>
                                    </div>
                                @else
                                    <span class="badge bg-light text-muted border">System / General</span>
                                @endif
                            </td>
                            <td>
                                <span style="font-size: 12px; color: #475569;">{{ $dept }}</span>
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary border px-2 py-1" style="font-weight: 600; font-size: 11.5px;">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td>
                                <span style="font-size: 12.5px; color: #334155; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; max-width: 280px;" title="{{ $log->description }}">
                                    {{ $log->description }}
                                </span>
                            </td>
                            <td>
                                <span class="font-monospace" style="font-size: 12px; color: #64748b;">
                                    {{ $log->ip ?? '127.0.0.1' }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="showSnapshotModal({{ json_encode($log) }})" style="border-radius: 6px; font-size: 11.5px; padding: 3px 8px;">
                                    <i class="ri-code-line"></i> View Data
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div style="color: #94a3b8; font-size: 14px;">
                                    <i class="ri-inbox-line" style="font-size: 40px; display: block; margin-bottom: 8px;"></i>
                                    No activity logs found matching the selected filters.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="p-3 border-top d-flex justify-content-between align-items-center">
                <div style="font-size: 13px; color: #64748b;">
                    Showing {{ $logs->firstItem() }} to {{ $logs->lastItem() }} of {{ $logs->total() }} results
                </div>
                <div>
                    {{ $logs->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>

</div>

<!-- Data Snapshot Modal -->
<div class="modal fade" id="snapshotModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 14px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
            <div class="modal-header" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; border-radius: 14px 14px 0 0; padding: 16px 20px;">
                <div>
                    <h5 class="modal-title" id="snapshotModalTitle" style="font-size: 16px; font-weight: 700; color: #0f172a; margin: 0;">Activity Data Snapshot</h5>
                    <div id="snapshotModalSubtitle" style="font-size: 12px; color: #64748b;"></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding: 20px;">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label style="font-size: 12px; font-weight: 700; color: #e11d48; margin-bottom: 4px; display: block;">Old Data (Before)</label>
                        <pre id="oldDataPre" style="background: #fff1f2; border: 1px solid #fecdd3; border-radius: 8px; padding: 12px; font-size: 12px; color: #9f1239; max-height: 250px; overflow-y: auto; white-space: pre-wrap; font-family: monospace;"></pre>
                    </div>
                    <div class="col-md-6">
                        <label style="font-size: 12px; font-weight: 700; color: #059669; margin-bottom: 4px; display: block;">New Data (After)</label>
                        <pre id="newDataPre" style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 12px; font-size: 12px; color: #166534; max-height: 250px; overflow-y: auto; white-space: pre-wrap; font-family: monospace;"></pre>
                    </div>
                </div>
                <div class="mt-3 p-3 bg-light rounded-3" style="font-size: 12px; color: #475569;">
                    <strong>Description:</strong> <span id="modalDesc"></span>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #e2e8f0; padding: 12px 20px;">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" style="border-radius: 6px;">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
function showSnapshotModal(log) {
    document.getElementById('snapshotModalTitle').innerText = 'Activity #' + log.id + ' - ' + (log.action || 'Audit');
    document.getElementById('snapshotModalSubtitle').innerText = 'Timestamp: ' + (log.created_at || 'N/A') + ' | IP: ' + (log.ip || '127.0.0.1');
    document.getElementById('modalDesc').innerText = log.description || 'No description provided';

    let oldStr = log.old_data;
    try {
        let parsed = JSON.parse(oldStr);
        oldStr = JSON.stringify(parsed, null, 2);
    } catch (e) {}
    document.getElementById('oldDataPre').innerText = oldStr || 'None';

    let newStr = log.new_data;
    try {
        let parsed = JSON.parse(newStr);
        newStr = JSON.stringify(parsed, null, 2);
    } catch (e) {}
    document.getElementById('newDataPre').innerText = newStr || 'None';

    let modal = new bootstrap.Modal(document.getElementById('snapshotModal'));
    modal.show();
}
</script>

@endsection
