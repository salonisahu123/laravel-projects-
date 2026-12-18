@extends('layouts.app')

@section('title', 'Notifications Center')
@section('page-title', 'Notifications Center')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Banner -->
    <div class="card-custom p-4 mb-4" style="background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); color: #fff; border: none; box-shadow: 0 10px 25px -5px rgba(220, 38, 38, 0.3);">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-white text-danger fw-bold px-3 py-1 rounded-pill mb-2 shadow-sm d-inline-flex align-items-center gap-1">
                    <x-icon name="bell" size="14" /> Live Activity Feed
                </span>
                <h2 class="fw-bold mb-1">Notifications &amp; Fleet Broadcasts</h2>
                <p class="text-white-50 mb-0">Track real-time trip dispatches, driver approvals, passenger signups, and push alerts across Addis Ababa.</p>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-light text-danger fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#pushBroadcastModal">
                    <x-icon name="send" size="15" /> Send Push Broadcast
                </button>
                <form action="{{ route('notifications.mark-all-read') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light fw-semibold shadow-sm">
                        <x-icon name="check-circle" size="15" /> Mark All as Read
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Notifications List Card -->
    <div class="card-custom overflow-hidden mb-4">
        <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3 bg-light">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('notifications.index') }}" class="btn btn-sm {{ !request('filter') ? 'btn-danger text-white' : 'btn-light border text-dark' }} rounded-pill px-3 fw-semibold">
                    All ({{ $totalCount ?? $notifications->total() }})
                </a>
                <a href="{{ route('notifications.index', ['filter' => 'unread']) }}" class="btn btn-sm {{ request('filter') === 'unread' ? 'btn-danger text-white' : 'btn-light border text-dark' }} rounded-pill px-3 fw-semibold">
                    Unread (<span id="notif-page-unread-count">{{ $unreadCount }}</span>)
                </a>
                <a href="{{ route('notifications.index', ['filter' => 'ride']) }}" class="btn btn-sm {{ request('filter') === 'ride' ? 'btn-danger text-white' : 'btn-light border text-dark' }} rounded-pill px-3 fw-semibold">
                    Trips
                </a>
                <a href="{{ route('notifications.index', ['filter' => 'parcel']) }}" class="btn btn-sm {{ request('filter') === 'parcel' ? 'btn-danger text-white' : 'btn-light border text-dark' }} rounded-pill px-3 fw-semibold">
                    Parcels
                </a>
                <a href="{{ route('notifications.index', ['filter' => 'driver']) }}" class="btn btn-sm {{ request('filter') === 'driver' ? 'btn-danger text-white' : 'btn-light border text-dark' }} rounded-pill px-3 fw-semibold">
                    Captains / KYC
                </a>
                <a href="{{ route('notifications.index', ['filter' => 'payment']) }}" class="btn btn-sm {{ request('filter') === 'payment' ? 'btn-danger text-white' : 'btn-light border text-dark' }} rounded-pill px-3 fw-semibold">
                    Payouts
                </a>
                <a href="{{ route('notifications.index', ['filter' => 'broadcast']) }}" class="btn btn-sm {{ request('filter') === 'broadcast' ? 'btn-danger text-white' : 'btn-light border text-dark' }} rounded-pill px-3 fw-semibold">
                    Broadcasts
                </a>
            </div>

            @if($notifications->count() > 0)
                <form action="{{ route('notifications.clear-all') }}" method="POST" onsubmit="return confirm('Are you sure you want to clear all notifications?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-secondary border-0 text-muted">
                        <i class="fa-regular fa-trash-can me-1"></i> Clear All History
                    </button>
                </form>
            @endif
        </div>

        <div class="list-group list-group-flush">
            @forelse($notifications as $notif)
                <div class="list-group-item p-3 d-flex align-items-start justify-content-between gap-3 {{ !$notif->is_read ? 'bg-danger-subtle bg-opacity-25' : '' }} border-bottom notif-page-row"
                     data-notif-id="{{ $notif->id }}"
                     style="cursor: pointer;"
                     onclick="if(!event.target.closest('button, a, form')) openNotificationDetail({{ $notif->id }})">
                    <div class="d-flex align-items-start gap-3 flex-grow-1">
                        <div class="avatar-circle flex-shrink-0" style="background: {{ $notif->icon_bg }}; color: {{ $notif->icon_color }}; width: 42px; height: 42px; font-size: 1.1rem; border-radius: 12px;">
                            <i class="{{ $notif->icon }}"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn btn-link p-0 text-start text-dark fw-bold mb-1 text-decoration-none" onclick="openNotificationDetail({{ $notif->id }})" title="View Notification Details">
                                    <h6 class="fw-bold mb-0 text-dark d-inline">{{ $notif->title }}</h6>
                                </button>
                                @if(!$notif->is_read)
                                    <span class="badge bg-danger rounded-pill px-2 py-0 notif-new-badge" style="font-size: 0.65rem;">NEW</span>
                                @endif
                                <span class="badge bg-light text-secondary border small">{{ ucfirst($notif->type) }}</span>
                            </div>
                            <p class="text-secondary small mb-1" onclick="openNotificationDetail({{ $notif->id }})" style="cursor: pointer;">{{ $notif->message }}</p>
                            <div class="d-flex align-items-center gap-3 small text-muted">
                                <span><i class="fa-regular fa-clock me-1"></i>{{ $notif->created_at->diffForHumans() }} ({{ $notif->created_at->format('d M, h:i A') }})</span>
                                <button type="button" class="btn btn-link p-0 text-danger fw-semibold text-decoration-none" onclick="openNotificationDetail({{ $notif->id }})" title="View Information">
                                    View Info <i class="fa-solid fa-circle-info ms-1" style="font-size: 0.75rem;"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        @if(!$notif->is_read)
                            <form action="{{ route('notifications.read', $notif->id) }}" method="POST" class="notif-row-read-form">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-light border py-1 px-2 text-success" title="Mark as Read">
                                    <i class="fa-solid fa-check"></i>
                                </button>
                            </form>
                        @endif
                        <form action="{{ route('notifications.destroy', $notif->id) }}" method="POST" onsubmit="return confirm('Delete this notification?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-light border py-1 px-2 text-muted" title="Delete">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-5 text-muted">
                    <div class="avatar-circle mx-auto mb-3" style="width: 64px; height: 64px; font-size: 1.8rem; background: #fee2e2; color: #dc2626;">
                        <i class="fa-regular fa-bell-slash"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-1">All Caught Up!</h5>
                    <p class="text-muted small mb-0">No notifications found in this view.</p>
                </div>
            @endforelse
        </div>

        @if($notifications->hasPages())
            <div class="p-3 border-top bg-light">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
