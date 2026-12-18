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
        <span>Notification Logs</span>
    </div>

    <div class="perf-header">
        <div>
            <h4 class="perf-title">
                <i class="ri-notification-3-line"></i> Notification Logs
            </h4>
            <p class="perf-subtitle">
                Record of push alerts, mobile notifications, in-app bulletins, and broadcast messages sent by the system.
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
                <h5>Total Broadcasts</h5>
                <div class="stat-value">{{ number_format($totalBroadcasts) }}</div>
            </div>
            <div class="perf-stat-icon icon-blue">
                <i class="ri-broadcast-line"></i>
            </div>
        </div>

        <div class="perf-stat-card">
            <div class="perf-stat-info">
                <h5>Employees Reached</h5>
                <div class="stat-value">{{ number_format($totalRecipients) }}</div>
            </div>
            <div class="perf-stat-icon icon-green">
                <i class="ri-group-line"></i>
            </div>
        </div>

        <div class="perf-stat-card">
            <div class="perf-stat-info">
                <h5>Delivery Rate</h5>
                <div class="stat-value">{{ $deliveryRate }}%</div>
            </div>
            <div class="perf-stat-icon icon-purple">
                <i class="ri-shield-check-line"></i>
            </div>
        </div>

        <div class="perf-stat-card">
            <div class="perf-stat-info">
                <h5>Primary Channel</h5>
                <div class="stat-value" style="font-size: 16px; font-weight: 700; color: #1e293b; margin-top: 4px;">{{ $topChannel }}</div>
            </div>
            <div class="perf-stat-icon icon-amber">
                <i class="ri-smartphone-line"></i>
            </div>
        </div>
    </div>

    <!-- Filters Form -->
    <div class="perf-card">
        <form method="GET" action="{{ route('notification_logs') }}" id="notifFilterForm">
            <div class="perf-filter-grid">
                <div class="perf-field">
                    <label>Broadcast Channel</label>
                    <select name="channel">
                        <option value="All">All Channels</option>
                        @foreach($channels as $ch)
                            <option value="{{ $ch }}" {{ request('channel') == $ch ? 'selected' : '' }}>
                                {{ $ch }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="perf-field">
                    <label>Delivery Status</label>
                    <select name="status">
                        <option value="All">All Statuses</option>
                        <option value="Delivered" {{ request('status') == 'Delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="Sent" {{ request('status') == 'Sent' ? 'selected' : '' }}>Sent</option>
                        <option value="Scheduled" {{ request('status') == 'Scheduled' ? 'selected' : '' }}>Scheduled</option>
                        <option value="Failed" {{ request('status') == 'Failed' ? 'selected' : '' }}>Failed</option>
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
                    <label>Search Title / Message / Audience</label>
                    <input type="text" name="search" placeholder="Search notification content..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="perf-actions">
                <button type="submit" class="btn-perf-primary">
                    <i class="ri-filter-3-line"></i> Apply Filters
                </button>

                <a href="{{ route('notification_logs') }}" class="btn-perf-reset">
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
                <i class="ri-bell-line text-primary"></i> Notification Log Records ({{ $logs->total() }})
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
                        <th>Notification Title</th>
                        <th>Message Content</th>
                        <th>Channel</th>
                        <th>Target Audience</th>
                        <th style="text-align: center;">Recipients</th>
                        <th>Status</th>
                        <th>Sent By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        @php
                            $st = strtolower($log->status);
                            $badgeClass = $st === 'delivered' ? 'band-exceeds' : ($st === 'failed' ? 'band-needs-improvement' : 'band-meets');
                            
                            $chIcon = 'ri-smartphone-line';
                            if (str_contains(strtolower($log->channel), 'sms')) {
                                $chIcon = 'ri-message-2-line';
                            } elseif (str_contains(strtolower($log->channel), 'whatsapp')) {
                                $chIcon = 'ri-whatsapp-line text-success';
                            } elseif (str_contains(strtolower($log->channel), 'in-app')) {
                                $chIcon = 'ri-computer-line';
                            }
                        @endphp
                        <tr>
                            <td class="font-monospace text-muted">#{{ $log->id }}</td>
                            <td>
                                <div style="font-weight: 600; color: #1e293b;">
                                    {{ \Carbon\Carbon::parse($log->sent_at)->format('d-M-Y') }}
                                </div>
                                <div style="font-size: 11.5px; color: #64748b; font-family: monospace;">
                                    {{ \Carbon\Carbon::parse($log->sent_at)->format('H:i:s A') }}
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #0f172a; max-width: 220px;">
                                    {{ $log->title }}
                                </div>
                            </td>
                            <td>
                                <span style="font-size: 12.5px; color: #334155; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; max-width: 300px;" title="{{ $log->message }}">
                                    {{ $log->message }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1" style="font-weight: 500;">
                                    <i class="{{ $chIcon }}"></i> {{ $log->channel }}
                                </span>
                            </td>
                            <td>
                                <span style="font-size: 12px; color: #475569; font-weight: 500;">
                                    {{ $log->target_audience }}
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <span class="badge bg-secondary-subtle text-secondary" style="font-weight: 700; font-size: 12px;">
                                    {{ $log->recipient_count }}
                                </span>
                            </td>
                            <td>
                                <span class="badge-band {{ $badgeClass }}">
                                    <i class="ri-checkbox-circle-line"></i> {{ $log->status }}
                                </span>
                            </td>
                            <td>
                                <span style="font-size: 12px; color: #475569;">
                                    {{ $log->sent_by }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <div style="color: #94a3b8; font-size: 14px;">
                                    <i class="ri-inbox-line" style="font-size: 40px; display: block; margin-bottom: 8px;"></i>
                                    No notification logs found matching the selected filters.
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

@endsection
