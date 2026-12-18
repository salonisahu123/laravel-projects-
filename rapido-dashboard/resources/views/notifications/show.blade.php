@extends('layouts.app')

@section('title', 'Notification Details - ' . $notification->title)
@section('page-title', 'Notification Details')

@section('content')
<div class="container-fluid px-0" style="max-width: 900px;">
    <!-- Top Action / Back Button -->
    <div class="mb-3 d-flex align-items-center justify-content-between">
        <a href="{{ route('notifications.index') }}" class="btn btn-light border rounded-pill px-3 py-1 small fw-semibold text-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Notifications
        </a>
        <span class="badge bg-light text-muted border px-3 py-1 rounded-pill">
            <i class="fa-solid fa-hashtag me-1"></i> Notification ID #{{ $notification->id }}
        </span>
    </div>

    <!-- Main Notification Detail Card -->
    <div class="card-custom overflow-hidden mb-4 shadow-sm">
        <!-- Card Header with Icon -->
        <div class="p-4 border-bottom bg-light d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="avatar-circle flex-shrink-0" style="width: 52px; height: 52px; font-size: 1.4rem; background: {{ $notification->icon_bg ?? '#fee2e2' }}; color: {{ $notification->icon_color ?? '#dc2626' }}; border-radius: 14px;">
                    <i class="{{ $notification->icon ?? 'fa-solid fa-bell' }}"></i>
                </div>
                <div>
                    <span class="badge bg-white text-danger border border-danger-subtle px-2 py-1 rounded-pill small fw-semibold mb-1">
                        {{ $categoryLabel ?? ucfirst($notification->type) }}
                    </span>
                    <h4 class="fw-bold text-dark mb-0 lh-sm">{{ $notification->title }}</h4>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill small fw-semibold">
                    <i class="fa-solid fa-circle-check me-1"></i> Read
                </span>
            </div>
        </div>

        <!-- Card Body -->
        <div class="p-4">
            <!-- Metadata Row -->
            <div class="d-flex flex-wrap align-items-center gap-4 text-muted small pb-3 mb-4 border-bottom">
                <div>
                    <i class="fa-regular fa-clock me-1 text-danger"></i>
                    <strong>Received:</strong> {{ $notification->created_at->diffForHumans() }}
                </div>
                <div>
                    <i class="fa-regular fa-calendar-days me-1 text-secondary"></i>
                    <strong>Exact Time:</strong> {{ $notification->created_at->format('d M Y, h:i:s A') }}
                </div>
                @if($notification->read_at)
                    <div>
                        <i class="fa-solid fa-envelope-open-text me-1 text-success"></i>
                        <strong>Read At:</strong> {{ $notification->read_at->format('d M Y, h:i A') }}
                    </div>
                @endif
            </div>

            <!-- Message Box -->
            <div class="mb-4">
                <h6 class="text-uppercase text-secondary fw-bold small mb-2" style="letter-spacing: 0.5px; font-size: 0.75rem;">
                    <i class="fa-solid fa-circle-info me-1 text-danger"></i> Notification Information
                </h6>
                <div class="p-4 rounded-3 bg-light border">
                    <p class="mb-0 text-dark fs-6" style="white-space: pre-wrap; line-height: 1.6;">
                        {{ $notification->message }}
                    </p>
                </div>
            </div>

            <!-- Action Target Card -->
            <div class="p-3 rounded-3 border bg-danger-subtle bg-opacity-25 d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="avatar-circle" style="width: 36px; height: 36px; background: #fff; color: #dc2626; font-size: 1rem;">
                        <i class="{{ $action['icon'] ?? 'fa-solid fa-arrow-up-right-from-square' }}"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-dark small">Related Dashboard Section</div>
                        <small class="text-muted">Take immediate action or view associated records</small>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ $action['url'] }}" class="btn btn-rapido shadow-sm px-4 fw-semibold">
                        <i class="{{ $action['icon'] ?? 'fa-solid fa-arrow-up-right-from-square' }} me-1"></i>
                        {{ $action['label'] }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="p-3 border-top bg-light d-flex justify-content-between align-items-center">
            <a href="{{ route('notifications.index') }}" class="btn btn-outline-secondary btn-sm px-3 fw-semibold">
                <i class="fa-solid fa-list-check me-1"></i> View All Notifications
            </a>

            <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this notification record?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm px-3 fw-semibold">
                    <i class="fa-regular fa-trash-can me-1"></i> Delete Notification
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
