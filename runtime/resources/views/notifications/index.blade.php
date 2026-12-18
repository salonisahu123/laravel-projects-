@extends('layouts.master')

@section('title', 'Notification Center')

@section('content')

<style>
/* Notification Center Styling - Reference: Runtime HRMS with Blue PingHR Theme */
.notif-center-wrapper {
    padding: 10px 0 30px 0;
}

.notif-breadcrumb {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.notif-breadcrumb a {
    color: #64748b;
    text-decoration: none;
    transition: color 0.15s;
}
.notif-breadcrumb a:hover {
    color: #162d50;
}

.notif-header-title {
    font-size: 20px;
    font-weight: 700;
    color: #162d50;
    margin-bottom: 4px;
}

.notif-header-subtitle {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 20px;
}

/* Filter Bar */
.notif-filter-bar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 18px;
    padding-bottom: 14px;
    border-bottom: 1px solid #e2e8f0;
}

.notif-tabs {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.notif-tab-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    font-size: 13px;
    font-weight: 500;
    border-radius: 20px;
    color: #475569;
    background: #f1f5f9;
    border: 1px solid transparent;
    text-decoration: none;
    transition: all 0.2s ease;
}

.notif-tab-btn:hover {
    background: #e2e8f0;
    color: #1e293b;
}

.notif-tab-btn.active {
    background: #162d50;
    color: #ffffff;
    font-weight: 600;
}

.notif-tab-btn .badge {
    font-size: 11px;
    padding: 2px 7px;
    border-radius: 10px;
}

.notif-tab-btn.active .badge {
    background: rgba(255, 255, 255, 0.25) !important;
    color: #ffffff !important;
}

/* Left Notification Cards List */
.notif-list-container {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.notif-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 14px;
    border-radius: 7px;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.18s ease;
    border: 1px solid #e9ecef;
    background: #ffffff;
    position: relative;
}

/* Warm peach background for unread items as seen in Runtime HRMS screenshot reference */
.notif-card.unread {
    background-color: #fff6ed;
    border-color: #fed7aa;
}

.notif-card:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
}

.notif-card.active-item {
    border: 2px solid #0284c7 !important;
    background-color: #f0f9ff !important;
    box-shadow: 0 4px 12px rgba(2, 132, 199, 0.15) !important;
}

.notif-card-left {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    flex: 1;
}

.notif-card-icon {
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: #0284c7;
    font-size: 17px;
}

.notif-card-title {
    font-size: 13px;
    color: #1e293b;
    font-weight: 500;
    margin: 0;
    line-height: 1.35;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.notif-card.unread .notif-card-title {
    font-weight: 600;
    color: #0f172a;
}

.notif-card-time {
    font-size: 11.5px;
    font-weight: 500;
    color: #64748b;
    white-space: nowrap;
    margin-left: 12px;
    flex-shrink: 0;
}

/* Right Detail Preview Box */
.notif-preview-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    min-height: 480px;
    position: sticky;
    top: 85px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
    display: flex;
    flex-direction: column;
}

.notif-empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 60px 20px;
    height: 100%;
    min-height: 460px;
    text-align: center;
}

.notif-empty-icon {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    background-color: #f1f5f9;
    color: #94a3b8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    margin-bottom: 12px;
}

.notif-empty-text {
    font-size: 14px;
    font-weight: 500;
    color: #64748b;
    margin: 0;
}

/* Detail Active Content */
.notif-detail-content {
    padding: 24px;
    display: flex;
    flex-direction: column;
    height: 100%;
}

.notif-detail-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    padding-bottom: 16px;
    margin-bottom: 16px;
    border-bottom: 1px solid #f1f5f9;
}

.notif-detail-title {
    font-size: 17px;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.4;
    margin-bottom: 6px;
}

.notif-detail-meta {
    font-size: 12px;
    color: #64748b;
    display: flex;
    align-items: center;
    gap: 8px;
}

.notif-employee-banner {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    border-radius: 8px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    margin-bottom: 18px;
}

.notif-emp-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #0284c7;
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 14px;
    flex-shrink: 0;
}

.notif-emp-name {
    font-size: 13.5px;
    font-weight: 600;
    color: #0f172a;
    margin: 0;
}

.notif-emp-dept {
    font-size: 12px;
    color: #64748b;
    margin: 0;
}

.notif-message-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 16px;
    font-size: 13.5px;
    color: #334155;
    line-height: 1.6;
    margin-bottom: 20px;
    flex-grow: 1;
}

.notif-detail-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding-top: 16px;
    border-top: 1px solid #f1f5f9;
}

/* Pagination container matching Runtime HRMS screenshot layout */
.notif-pagination-wrapper {
    margin-top: 16px;
    display: flex;
    justify-content: center;
}

.notif-pagination-wrapper .pagination {
    margin: 0;
    gap: 4px;
}

.notif-pagination-wrapper .page-item .page-link {
    border-radius: 6px;
    color: #475569;
    border: 1px solid #e2e8f0;
    font-size: 13px;
    padding: 5px 11px;
    min-width: 34px;
    text-align: center;
}

.notif-pagination-wrapper .page-item.active .page-link {
    background-color: #0284c7;
    border-color: #0284c7;
    color: #ffffff;
    font-weight: 600;
}

.notif-pagination-wrapper .page-item.disabled .page-link {
    color: #cbd5e1;
    background-color: #f8fafc;
}
</style>

<div class="notif-center-wrapper">

    <!-- Top Breadcrumb -->
    <div class="notif-breadcrumb">
        <a href="{{ route('root') }}">Home</a>
        <span>/</span>
        <span>Notification Center</span>
    </div>

    <!-- Header Section -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-1">
        <div>
            <h1 class="notif-header-title">Notification Center</h1>
            <p class="notif-header-subtitle">Keep track of updates and activities. Notifications are retained for 90-days only.</p>
        </div>
        <div class="d-flex gap-2 align-items-center mb-3">
            <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3" onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href = '{{ route('root') }}'; }">
                <i class="ri-arrow-left-line me-1"></i> Back
            </button>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="notif-filter-bar">
        <div class="notif-tabs">
            <a href="{{ route('notifications.center', ['type' => 'all']) }}" class="notif-tab-btn {{ $filterType === 'all' ? 'active' : '' }}">
                All <span class="badge bg-secondary-subtle text-secondary">{{ $totalCount }}</span>
            </a>
            <a href="{{ route('notifications.center', ['type' => 'unread']) }}" class="notif-tab-btn {{ $filterType === 'unread' ? 'active' : '' }}">
                Unread <span class="badge bg-warning-subtle text-warning">{{ $unreadCount }}</span>
            </a>
            <a href="{{ route('notifications.center', ['type' => 'alert']) }}" class="notif-tab-btn {{ $filterType === 'alert' ? 'active' : '' }}">
                Requests & Alerts <span class="badge bg-info-subtle text-info">{{ $alertsCount }}</span>
            </a>
            <a href="{{ route('notifications.center', ['type' => 'message']) }}" class="notif-tab-btn {{ $filterType === 'message' ? 'active' : '' }}">
                Broadcasts <span class="badge bg-primary-subtle text-primary">{{ $messagesCount }}</span>
            </a>
        </div>

        <form method="GET" action="{{ route('notifications.center') }}" class="d-flex align-items-center gap-2">
            @if($filterType !== 'all')
                <input type="hidden" name="type" value="{{ $filterType }}">
            @endif
            <div class="input-group input-group-sm" style="width: 240px;">
                <input type="text" name="search" class="form-control" placeholder="Search notification..." value="{{ request('search') }}">
                <button class="btn btn-light border" type="submit">
                    <i class="ri-search-line"></i>
                </button>
            </div>
            @if(request('search'))
                <a href="{{ route('notifications.center', ['type' => $filterType]) }}" class="btn btn-sm btn-link text-muted p-0 ms-1" title="Clear Search">
                    <i class="ri-close-circle-line fs-16"></i>
                </a>
            @endif
        </form>
    </div>

    <!-- Split-view Grid: Left List + Right Detail Preview -->
    <div class="row g-4">
        
        <!-- LEFT COLUMN: Notification Cards List -->
        <div class="col-lg-5 col-md-6 col-12">
            <div class="notif-list-container" id="notif-list-container">
                @if($notifications->count() > 0)
                    @foreach($notifications as $noti)
                        <div class="notif-card {{ !$noti->is_read ? 'unread' : '' }} {{ ($selectedNotification && $selectedNotification->id == $noti->id) ? 'active-item' : '' }}" 
                             id="notif-item-{{ $noti->id }}"
                             data-id="{{ $noti->id }}"
                             onclick="selectNotification('{{ $noti->id }}')">
                            
                            <div class="notif-card-left">
                                <div class="notif-card-icon">
                                    <i class="{{ $noti->icon ?? 'ri-chat-3-fill' }}"></i>
                                </div>
                                <div class="notif-card-title" title="{{ $noti->title }}">
                                    {{ $noti->title }}
                                </div>
                            </div>

                            <div class="notif-card-time">
                                {{ $noti->time_ago }}
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-5 bg-white rounded-3 border">
                        <i class="ri-notification-off-line fs-32 text-muted mb-2 d-block"></i>
                        <h6 class="fs-14 text-dark fw-semibold mb-1">No notifications found</h6>
                        <p class="fs-12 text-muted mb-0">No active notification records match the current filter.</p>
                    </div>
                @endif
            </div>

            <!-- Pagination -->
            @if($notifications->hasPages())
                <div class="notif-pagination-wrapper">
                    {{ $notifications->links('pagination::bootstrap-4') }}
                </div>
            @endif
        </div>

        <!-- RIGHT COLUMN: Preview / Detail Area -->
        <div class="col-lg-7 col-md-6 col-12">
            <div class="notif-preview-box">
                
                <!-- Initial Empty State (Exactly as in Runtime HRMS Screenshot) -->
                <div id="notif-empty-state" class="notif-empty-state" style="{{ $selectedNotification ? 'display: none;' : '' }}">
                    <div class="notif-empty-icon">
                        <i class="ri-notification-3-line"></i>
                    </div>
                    <p class="notif-empty-text">Select an item to view here</p>
                </div>

                <!-- Active Notification Detail Card -->
                <div id="notif-detail-pane" class="notif-detail-content" style="{{ $selectedNotification ? '' : 'display: none;' }}">
                    
                    <div class="notif-detail-header">
                        <div>
                            <span id="detail-badge-type" class="badge bg-primary-subtle text-primary fs-11 px-2.5 py-1 rounded-pill mb-2">
                                <i class="ri-chat-3-fill me-1"></i> Missed Punch / Leave
                            </span>
                            <h2 id="detail-title" class="notif-detail-title">
                                {{ $selectedNotification ? $selectedNotification->title : '' }}
                            </h2>
                            <div class="notif-detail-meta">
                                <span><i class="ri-time-line"></i> <span id="detail-time-ago">{{ $selectedNotification ? $selectedNotification->time_ago : '' }}</span></span>
                                <span>•</span>
                                <span><i class="ri-calendar-line"></i> <span id="detail-date">{{ $selectedNotification ? Carbon\Carbon::parse($selectedNotification->created_at)->format('d-M-Y h:i A') : '' }}</span></span>
                            </div>
                        </div>
                        <span id="detail-read-status" class="badge bg-light text-muted border fs-11 px-2 py-1 rounded-pill">
                            {{ ($selectedNotification && $selectedNotification->is_read) ? 'Read' : 'Unread' }}
                        </span>
                    </div>

                    <!-- Employee Details Card if detected -->
                    <div id="detail-emp-banner" class="notif-employee-banner" style="display: none;">
                        <div class="notif-emp-avatar" id="detail-emp-avatar">
                            EM
                        </div>
                        <div>
                            <p class="notif-emp-name" id="detail-emp-name">Employee</p>
                            <p class="notif-emp-dept" id="detail-emp-sub">Workforce Staff</p>
                        </div>
                    </div>

                    <!-- Message Body -->
                    <div class="notif-message-box">
                        <p id="detail-message" class="mb-0">
                            {{ $selectedNotification ? $selectedNotification->message : '' }}
                        </p>
                    </div>

                    <!-- Bottom Action Buttons -->
                    <div class="notif-detail-actions">
                        <div class="d-flex gap-2">
                            <button type="button" id="detail-toggle-read-btn" class="btn btn-outline-primary btn-sm px-3 rounded-2" onclick="toggleReadStatus()">
                                <i class="ri-check-line me-1"></i> <span id="toggle-read-label">Mark as Unread</span>
                            </button>
                        </div>
                        <button type="button" class="btn btn-soft-danger btn-sm px-3 rounded-2" onclick="deleteCurrentNotification()">
                            <i class="ri-delete-bin-line me-1"></i> Delete
                        </button>
                    </div>

                </div>

            </div>
        </div>

    </div>

</div>

<!-- JavaScript for Interactivity -->
<script>
let currentNotificationId = '{{ $selectedNotification ? $selectedNotification->id : "" }}';

function selectNotification(id) {
    currentNotificationId = id;

    // Highlight active card on left
    document.querySelectorAll('.notif-card').forEach(el => el.classList.remove('active-item'));
    const activeEl = document.getElementById('notif-item-' + id);
    if (activeEl) {
        activeEl.classList.add('active-item');
        // Once clicked, remove unread styling visually
        activeEl.classList.remove('unread');
    }

    // Show loading or transition in detail pane
    fetch('{{ url("/notifications/detail") }}/' + id, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            const noti = data.notification;

            // Hide empty state, show detail
            document.getElementById('notif-empty-state').style.display = 'none';
            document.getElementById('notif-detail-pane').style.display = 'flex';

            // Populate fields
            document.getElementById('detail-title').innerText = noti.title;
            document.getElementById('detail-message').innerText = noti.message;
            document.getElementById('detail-time-ago').innerText = noti.time_ago;
            document.getElementById('detail-date').innerText = noti.created_at_formatted;

            // Badges
            const typeBadge = document.getElementById('detail-badge-type');
            if (noti.type === 'message') {
                typeBadge.className = 'badge bg-info-subtle text-info fs-11 px-2.5 py-1 rounded-pill mb-2';
                typeBadge.innerHTML = '<i class="ri-broadcast-line me-1"></i> Broadcast Bulletin';
            } else {
                typeBadge.className = 'badge bg-primary-subtle text-primary fs-11 px-2.5 py-1 rounded-pill mb-2';
                typeBadge.innerHTML = '<i class="ri-chat-3-fill me-1"></i> Request Alert';
            }

            const readStatus = document.getElementById('detail-read-status');
            readStatus.innerText = noti.is_read ? 'Read' : 'Unread';
            readStatus.className = noti.is_read ? 'badge bg-success-subtle text-success border-0 fs-11 px-2 py-1 rounded-pill' : 'badge bg-warning-subtle text-warning border-0 fs-11 px-2 py-1 rounded-pill';

            document.getElementById('toggle-read-label').innerText = noti.is_read ? 'Mark as Unread' : 'Mark as Read';

            // Employee Banner
            const empBanner = document.getElementById('detail-emp-banner');
            if (noti.employee_name) {
                empBanner.style.display = 'flex';
                document.getElementById('detail-emp-name').innerText = noti.employee_name;
                
                // Get initials
                const parts = noti.employee_name.trim().split(' ');
                let initials = parts[0] ? parts[0][0] : 'E';
                if (parts.length > 1) {
                    initials += parts[parts.length - 1][0];
                }
                document.getElementById('detail-emp-avatar').innerText = initials.toUpperCase();
                document.getElementById('detail-emp-sub').innerText = 'Employee Request • ' + noti.type.toUpperCase();
            } else {
                empBanner.style.display = 'none';
            }

            // Also update topbar badge count if available
            const topbarBadge = document.querySelector('.topbar-badge');
            if (topbarBadge) {
                let count = parseInt(topbarBadge.innerText) || 0;
                if (count > 0) {
                    topbarBadge.innerText = Math.max(0, count - 1);
                }
            }
        }
    })
    .catch(err => {
        console.error('Error loading notification detail:', err);
    });
}

function toggleReadStatus() {
    if (!currentNotificationId) return;

    fetch('{{ route("notifications.toggleRead") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ id: currentNotificationId })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            const card = document.getElementById('notif-item-' + currentNotificationId);
            const readStatus = document.getElementById('detail-read-status');
            const toggleLabel = document.getElementById('toggle-read-label');

            if (data.is_read) {
                if (card) card.classList.remove('unread');
                readStatus.innerText = 'Read';
                readStatus.className = 'badge bg-success-subtle text-success border-0 fs-11 px-2 py-1 rounded-pill';
                toggleLabel.innerText = 'Mark as Unread';
            } else {
                if (card) card.classList.add('unread');
                readStatus.innerText = 'Unread';
                readStatus.className = 'badge bg-warning-subtle text-warning border-0 fs-11 px-2 py-1 rounded-pill';
                toggleLabel.innerText = 'Mark as Read';
            }
        }
    });
}

function deleteCurrentNotification() {
    if (!currentNotificationId) return;

    if (!confirm('Are you sure you want to delete this notification?')) {
        return;
    }

    fetch('{{ url("/notifications") }}/' + currentNotificationId, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            // Remove card from list
            const card = document.getElementById('notif-item-' + currentNotificationId);
            if (card) {
                card.remove();
            }
            // Return right pane to empty state
            document.getElementById('notif-detail-pane').style.display = 'none';
            document.getElementById('notif-empty-state').style.display = 'flex';
            currentNotificationId = '';
        }
    });
}

function markAllNotificationsRead() {
    fetch('{{ route("notifications.markAllRead") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        // Remove unread highlight on all visible cards
        document.querySelectorAll('.notif-card.unread').forEach(el => el.classList.remove('unread'));
        // Reload page to refresh all counts cleanly
        window.location.reload();
    })
    .catch(() => {
        window.location.reload();
    });
}

// Auto-select first item if on desktop and an id was passed or if desired
document.addEventListener('DOMContentLoaded', function() {
    @if($selectedNotification)
        selectNotification('{{ $selectedNotification->id }}');
    @endif
});
</script>

@endsection
