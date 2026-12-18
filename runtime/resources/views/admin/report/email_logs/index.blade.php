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
        <span>E-Mail Logs</span>
    </div>

    <div class="perf-header">
        <div>
            <h4 class="perf-title">
                <i class="ri-mail-send-line"></i> E-Mail Logs
            </h4>
            <p class="perf-subtitle">
                Record of transactional emails, salary slips, Form 16, and system notices sent to employees.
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
                <h5>Total Outbound Emails</h5>
                <div class="stat-value">{{ number_format($totalSent) }}</div>
            </div>
            <div class="perf-stat-icon icon-blue">
                <i class="ri-mail-open-line"></i>
            </div>
        </div>

        <div class="perf-stat-card">
            <div class="perf-stat-info">
                <h5>Delivery Rate</h5>
                <div class="stat-value">{{ $deliveryRate }}%</div>
            </div>
            <div class="perf-stat-icon icon-green">
                <i class="ri-checkbox-circle-line"></i>
            </div>
        </div>

        <div class="perf-stat-card">
            <div class="perf-stat-info">
                <h5>Opened / Read</h5>
                <div class="stat-value">{{ number_format($openedCount) }}</div>
            </div>
            <div class="perf-stat-icon icon-purple">
                <i class="ri-mail-check-line"></i>
            </div>
        </div>

        <div class="perf-stat-card">
            <div class="perf-stat-info">
                <h5>Bounced / Failed</h5>
                <div class="stat-value">{{ number_format($failedCount) }}</div>
            </div>
            <div class="perf-stat-icon icon-amber">
                <i class="ri-error-warning-line"></i>
            </div>
        </div>
    </div>

    <!-- Filters Form -->
    <div class="perf-card">
        <form method="GET" action="{{ route('email_logs') }}" id="emailFilterForm">
            <div class="perf-filter-grid">
                <div class="perf-field">
                    <label>Category / Purpose</label>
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
                    <label>Delivery Status</label>
                    <select name="status">
                        <option value="All">All Statuses</option>
                        <option value="Delivered" {{ request('status') == 'Delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="Opened" {{ request('status') == 'Opened' ? 'selected' : '' }}>Opened</option>
                        <option value="Sent" {{ request('status') == 'Sent' ? 'selected' : '' }}>Sent</option>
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
                    <label>Search Recipient / Subject</label>
                    <input type="text" name="search" placeholder="Search by Email Address, Name, or Subject..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="perf-actions">
                <button type="submit" class="btn-perf-primary">
                    <i class="ri-filter-3-line"></i> Apply Filters
                </button>

                <a href="{{ route('email_logs') }}" class="btn-perf-reset">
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
                <i class="ri-mail-line text-primary"></i> Outbound Email Log Entries ({{ $logs->total() }})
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
                        <th>Sent Timestamp</th>
                        <th>Recipient</th>
                        <th>Email Subject</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Sent By</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        @php
                            $st = strtolower($log->status);
                            $badgeClass = 'status-completed';
                            if ($st === 'delivered') {
                                $badgeClass = 'band-exceeds';
                            } elseif ($st === 'opened') {
                                $badgeClass = 'band-outstanding';
                            } elseif ($st === 'failed') {
                                $badgeClass = 'band-needs-improvement';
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
                                <div style="font-weight: 600; color: #0f172a;">{{ $log->recipient_name ?? '-' }}</div>
                                <div style="font-size: 12px; color: #64748b; font-family: monospace;">
                                    <i class="ri-mail-line text-muted"></i> {{ $log->recipient_email }}
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #1e293b; max-width: 280px;">
                                    {{ $log->subject }}
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1" style="font-weight: 500;">
                                    {{ $log->template_category }}
                                </span>
                            </td>
                            <td>
                                <span class="badge-band {{ $badgeClass }}">
                                    @if($st === 'opened')
                                        <i class="ri-mail-check-line"></i> Opened
                                    @elseif($st === 'delivered')
                                        <i class="ri-checkbox-circle-line"></i> Delivered
                                    @elseif($st === 'failed')
                                        <i class="ri-close-circle-line"></i> Failed
                                    @else
                                        <i class="ri-send-plane-line"></i> Sent
                                    @endif
                                </span>
                            </td>
                            <td>
                                <span style="font-size: 12px; color: #475569;">
                                    {{ $log->sent_by }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="showEmailPreview({{ json_encode($log) }})" style="border-radius: 6px; font-size: 11.5px; padding: 3px 8px;">
                                    <i class="ri-eye-line"></i> View
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div style="color: #94a3b8; font-size: 14px;">
                                    <i class="ri-inbox-line" style="font-size: 40px; display: block; margin-bottom: 8px;"></i>
                                    No email logs found matching the selected filters.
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

<!-- Email Preview Modal -->
<div class="modal fade" id="emailPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 14px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
            <div class="modal-header" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; border-radius: 14px 14px 0 0; padding: 16px 20px;">
                <div>
                    <h5 class="modal-title" id="modalEmailSubject" style="font-size: 16px; font-weight: 700; color: #0f172a; margin: 0;">E-Mail Message Details</h5>
                    <div id="modalEmailMeta" style="font-size: 12px; color: #64748b;"></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding: 20px;">
                <div class="p-3 bg-light rounded-3 mb-3" style="font-size: 13px; line-height: 1.6;">
                    <div><strong>To:</strong> <span id="modalEmailTo" class="font-monospace"></span></div>
                    <div><strong>Category:</strong> <span id="modalEmailCat"></span></div>
                    <div><strong>Sent Timestamp:</strong> <span id="modalEmailTime"></span></div>
                    <div><strong>Delivery Gateway:</strong> <span id="modalEmailResponse" class="font-monospace text-success"></span></div>
                </div>

                <label style="font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px; display: block;">Message Body Preview:</label>
                <div id="modalEmailBody" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; font-size: 13.5px; color: #1e293b; min-height: 100px; line-height: 1.6;">
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #e2e8f0; padding: 12px 20px;">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" style="border-radius: 6px;">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
function showEmailPreview(log) {
    document.getElementById('modalEmailSubject').innerText = log.subject;
    document.getElementById('modalEmailMeta').innerText = 'Log #' + log.id + ' | Sender: ' + (log.sent_by || 'System');
    document.getElementById('modalEmailTo').innerText = (log.recipient_name ? (log.recipient_name + ' <' + log.recipient_email + '>') : log.recipient_email);
    document.getElementById('modalEmailCat').innerText = log.template_category || 'General';
    document.getElementById('modalEmailTime').innerText = log.sent_at ? new Date(log.sent_at).toLocaleString() : 'N/A';
    document.getElementById('modalEmailResponse').innerText = log.response_details || '250 2.0.0 OK';
    document.getElementById('modalEmailBody').innerText = log.body_preview || 'No preview body stored for this message.';

    let modal = new bootstrap.Modal(document.getElementById('emailPreviewModal'));
    modal.show();
}
</script>

@endsection
