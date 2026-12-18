@extends('layouts.app')

@section('title')
Lead Details — {{ $lead->name }}
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/lead.css') }}">
<style>
.lead-card {
    background: #ffffff;
    border-radius: 14px;
    border: 1px solid #eef2f6;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    transition: box-shadow 0.2s ease;
}
.lead-hero-container {
    display: flex;
    align-items: center;
    gap: 20px;
}
.lead-hero-avatar {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    color: #ffffff;
    font-size: 26px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 14px rgba(30, 64, 175, 0.25);
    flex-shrink: 0;
}
.lead-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    font-size: 11.5px;
    font-weight: 500;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    color: #334155;
    text-decoration: none;
    transition: all 0.15s ease;
}
.lead-chip:hover {
    background: #eff6ff;
    color: #1e40af;
    border-color: #bfdbfe;
}
.lead-chip-whatsapp {
    background: #dcfce7;
    color: #15803d;
    border-color: #bbf7d0;
}
.lead-chip-whatsapp:hover {
    background: #bbf7d0;
    color: #166534;
}
.lead-tab-nav {
    border-bottom: 2px solid #eef2f6;
    gap: 10px;
    padding-bottom: 4px;
}
.lead-tab-nav .nav-link {
    color: #64748b;
    font-weight: 600;
    font-size: 13.5px;
    padding: 9px 18px;
    border-radius: 20px;
    border: 1px solid transparent;
    transition: all 0.2s ease;
    background: #f8fafc;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.lead-tab-nav .nav-link:hover {
    color: #1e40af;
    background: #eff6ff;
}
.lead-tab-nav .nav-link.active {
    background: #1e40af !important;
    color: #ffffff !important;
    box-shadow: 0 3px 10px rgba(30, 64, 175, 0.25);
}
.lead-tab-nav .nav-link.active * {
    color: #ffffff !important;
}
.lead-info-tile {
    padding: 14px 18px;
    background: #f8fafc;
    border-radius: 10px;
    border: 1px solid #f1f5f9;
    height: 100%;
}
.lead-info-label {
    font-size: 11px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.lead-info-value {
    font-size: 14px;
    font-weight: 600;
    color: #1e293b;
    word-break: break-word;
}
.lead-description-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 18px 20px;
    color: #1e293b;
    font-size: 14px;
    line-height: 1.65;
}
.lead-description-box p:last-child {
    margin-bottom: 0;
}
.lead-description-box img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
}
.acitivity-timeline-modern {
    position: relative;
    padding-left: 28px;
}
.acitivity-timeline-modern::before {
    content: '';
    position: absolute;
    top: 6px;
    bottom: 6px;
    left: 11px;
    width: 2px;
    background: #e2e8f0;
}
.timeline-entry {
    position: relative;
    margin-bottom: 20px;
}
.timeline-dot {
    position: absolute;
    left: -28px;
    top: 4px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: #ffffff;
    border: 2px solid #3b82f6;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    color: #3b82f6;
    z-index: 2;
}
</style>
@endsection

@section('content')

@php
    $cleanAddress = implode(', ', array_filter([$lead->address, $lead->city, $lead->district, $lead->state, $lead->country]));
    $initials = strtoupper(mb_substr($lead->name, 0, 2));

    // Status Styling
    $statusName = $lead->status->status_name ?? 'N/A';
    $statusLower = strtolower($statusName);
    if (str_contains($statusLower, 'hot')) {
        $statusBadge = 'bg-danger-subtle text-danger border-danger-subtle';
        $statusIcon = 'ri-fire-fill';
    } elseif (str_contains($statusLower, 'warm')) {
        $statusBadge = 'bg-warning-subtle text-warning-emphasis border-warning-subtle';
        $statusIcon = 'ri-temp-hot-line';
    } elseif (str_contains($statusLower, 'cold')) {
        $statusBadge = 'bg-info-subtle text-info border-info-subtle';
        $statusIcon = 'ri-snowflake-line';
    } elseif (str_contains($statusLower, 'convert') || str_contains($statusLower, 'won')) {
        $statusBadge = 'bg-success-subtle text-success border-success-subtle';
        $statusIcon = 'ri-checkbox-circle-fill';
    } else {
        $statusBadge = 'bg-primary-subtle text-primary border-primary-subtle';
        $statusIcon = 'ri-focus-3-line';
    }

    // Label / Priority Styling
    $labelName = $lead->label->label_name ?? 'N/A';
    $labelLower = strtolower($labelName);
    if (str_contains($labelLower, 'high')) {
        $labelBadge = 'bg-danger-subtle text-danger border-danger-subtle';
    } elseif (str_contains($labelLower, 'medium')) {
        $labelBadge = 'bg-warning-subtle text-warning-emphasis border-warning-subtle';
    } else {
        $labelBadge = 'bg-secondary-subtle text-secondary border-secondary-subtle';
    }

    // Source Styling
    $sourceName = $lead->source->source_name ?? 'N/A';
    $sourceLower = strtolower($sourceName);
    if (str_contains($sourceLower, 'facebook')) {
        $sourceIcon = 'ri-facebook-circle-fill text-primary';
    } elseif (str_contains($sourceLower, 'google')) {
        $sourceIcon = 'ri-google-fill text-danger';
    } elseif (str_contains($sourceLower, 'instagram')) {
        $sourceIcon = 'ri-instagram-line text-danger';
    } elseif (str_contains($sourceLower, 'linkedin')) {
        $sourceIcon = 'ri-linkedin-box-fill text-primary';
    } elseif (str_contains($sourceLower, 'referral')) {
        $sourceIcon = 'ri-user-shared-line text-success';
    } else {
        $sourceIcon = 'ri-share-forward-line text-secondary';
    }
@endphp

<div class="container-fluid px-2 px-md-3">

    {{-- ================= HERO HEADER CARD ================= --}}
    <div class="lead-card p-4 mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            
            {{-- Lead Info (Left) --}}
            <div class="lead-hero-container min-w-0">
                <div class="lead-hero-avatar">
                    {{ $initials }}
                </div>
                <div class="min-w-0">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <h4 class="mb-0 fw-bold text-dark text-truncate">{{ $lead->name }}</h4>
                        <span class="badge {{ $statusBadge }} border px-2 py-1 fw-semibold d-inline-flex align-items-center gap-1" style="font-size:11.5px;">
                            <i class="{{ $statusIcon }}"></i> {{ $statusName }}
                        </span>
                        @if(!empty($lead->label))
                            <span class="badge {{ $labelBadge }} border px-2 py-1" style="font-size:11px;">
                                <i class="ri-flag-fill me-1"></i>{{ $labelName }}
                            </span>
                        @endif
                        <span class="badge bg-light text-secondary border px-2 py-1 text-capitalize" style="font-size:11px;">
                            <i class="ri-user-line me-1"></i>{{ $lead->lead_type ?? 'Lead' }}
                        </span>
                    </div>

                    <p class="text-muted mb-2 small fw-medium d-flex align-items-center gap-1">
                        <i class="ri-building-line text-secondary"></i>
                        <span>{{ $lead->company_name ?: 'Individual Client (No Company)' }}</span>
                    </p>

                    {{-- Contact & Location Chips --}}
                    <div class="d-flex flex-wrap align-items-center gap-2 pt-1">
                        @if(!empty($lead->phone))
                            <a href="tel:{{ $lead->phone }}" class="lead-chip" title="Call Lead">
                                <i class="ri-phone-fill text-success"></i>
                                <span>{{ $lead->phone }}</span>
                            </a>
                            @php
                                $cleanMobile = preg_replace('/[^0-9]/', '', $lead->phone);
                            @endphp
                            <a href="https://wa.me/{{ $cleanMobile }}" target="_blank" class="lead-chip lead-chip-whatsapp" title="Send WhatsApp Message">
                                <i class="ri-whatsapp-line"></i>
                                <span>WhatsApp</span>
                            </a>
                        @endif

                        @if(!empty($cleanAddress))
                            <span class="lead-chip text-truncate" style="max-width:350px;" title="{{ $cleanAddress }}">
                                <i class="ri-map-pin-2-fill text-danger"></i>
                                <span class="text-truncate">{{ $cleanAddress }}</span>
                            </span>
                        @endif

                        @if(!empty($lead->website) && $lead->website !== 'N/A')
                            <a href="{{ Str::startsWith($lead->website, 'http') ? $lead->website : 'https://' . $lead->website }}" target="_blank" class="lead-chip" title="Open Website">
                                <i class="ri-global-line text-primary"></i>
                                <span>{{ parse_url($lead->website, PHP_URL_HOST) ?: $lead->website }}</span>
                                <i class="ri-external-link-line ms-1 text-muted" style="font-size:10px;"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Action Buttons (Right) --}}
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="{{ route('admin-leads.index') }}" class="btn btn-outline-secondary px-3 py-2 rounded-pill shadow-sm bg-white d-inline-flex align-items-center gap-2 fw-semibold" style="font-size:13px;">
                    <i class="ri-arrow-left-line"></i> Back to Leads
                </a>

                @if(Auth::user()->is_admin == 'ADM' || Auth::user()->is_admin == 'COM' || (isset($permission) && $permission->lead_edit == 2) || (int)$lead->lead_owner_id === (int)Auth::id())
                    <a href="{{ route('admin-leads.edit', $lead->id) }}" class="btn btn-primary px-3 py-2 rounded-pill shadow-sm d-inline-flex align-items-center gap-2 fw-semibold" style="font-size:13px;">
                        <i class="ri-edit-line"></i> Edit Lead
                    </a>
                @endif
            </div>

        </div>
    </div>

    {{-- ================= TABS NAVIGATION ================= --}}
    <div class="mb-4">
        <ul class="nav lead-tab-nav" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#overview-tab">
                    <i class="ri-dashboard-line"></i> Overview
                </a>
            </li>

            @if($lead->leadowner)
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#owner-tab">
                    <i class="ri-user-star-line"></i> Owner Details
                </a>
            </li>
            @endif

            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#follows-tab">
                    <i class="ri-calendar-check-line"></i> Follow up
                    <span class="badge rounded-pill bg-primary text-white ms-1" style="font-size:10px;">{{ $lead->follows->count() }}</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#meeting-tab">
                    <i class="ri-calendar-event-line"></i> All Meeting
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#activity-tab">
                    <i class="ri-history-line"></i> Activities
                    <span class="badge rounded-pill bg-secondary text-white ms-1" style="font-size:10px;">{{ $activity->count() }}</span>
                </a>
            </li>
        </ul>
    </div>

    {{-- ================= TAB CONTENT PANELS ================= --}}
    <div class="tab-content text-dark">

        {{-- ================= TAB 1: OVERVIEW ================= --}}
        <div class="tab-pane fade show active" id="overview-tab">
            <div class="row g-4">
                
                {{-- Left Column (Main Info & Description) --}}
                <div class="col-lg-8">
                    
                    {{-- Lead Information Grid Card --}}
                    <div class="lead-card p-4 mb-4">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                            <h5 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2" style="font-size:15px;">
                                <i class="ri-information-line text-primary fs-5"></i> Lead Information
                            </h5>
                            <span class="badge bg-light text-muted border font-monospace" style="font-size:11px;">#LEAD-{{ str_pad($lead->id, 4, '0', STR_PAD_LEFT) }}</span>
                        </div>

                        <div class="row g-3">
                            <div class="col-sm-6 col-md-4">
                                <div class="lead-info-tile">
                                    <span class="lead-info-label"><i class="ri-user-line text-primary"></i> Lead Type</span>
                                    <div class="lead-info-value text-capitalize">{{ $lead->lead_type ?: 'Individual' }}</div>
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="lead-info-tile">
                                    <span class="lead-info-label"><i class="ri-focus-3-line text-danger"></i> Lead Status</span>
                                    <div class="lead-info-value">
                                        <span class="badge {{ $statusBadge }} border px-2 py-1">
                                            <i class="{{ $statusIcon }} me-1"></i>{{ $statusName }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="lead-info-tile">
                                    <span class="lead-info-label"><i class="ri-share-forward-line text-info"></i> Source</span>
                                    <div class="lead-info-value d-flex align-items-center gap-2">
                                        <i class="{{ $sourceIcon }}"></i> {{ $sourceName }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="lead-info-tile">
                                    <span class="lead-info-label"><i class="ri-price-tag-3-line text-warning"></i> Label / Priority</span>
                                    <div class="lead-info-value">
                                        @if(!empty($lead->label))
                                            <span class="badge {{ $labelBadge }} border px-2 py-1">
                                                <i class="ri-flag-fill me-1"></i>{{ $labelName }}
                                            </span>
                                        @else
                                            <span class="text-muted fw-normal">Not Set</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="lead-info-tile">
                                    <span class="lead-info-label"><i class="ri-phone-line text-success"></i> Phone Number</span>
                                    <div class="lead-info-value">
                                        @if(!empty($lead->phone))
                                            <a href="tel:{{ $lead->phone }}" class="text-decoration-none text-dark fw-bold">
                                                {{ $lead->phone }}
                                            </a>
                                        @else
                                            <span class="text-muted fw-normal">N/A</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="lead-info-tile">
                                    <span class="lead-info-label"><i class="ri-global-line text-primary"></i> Website</span>
                                    <div class="lead-info-value text-truncate">
                                        @if(!empty($lead->website) && $lead->website !== 'N/A')
                                            <a href="{{ Str::startsWith($lead->website, 'http') ? $lead->website : 'https://' . $lead->website }}" target="_blank" class="text-primary text-decoration-none">
                                                {{ $lead->website }} <i class="ri-external-link-line fs-6"></i>
                                            </a>
                                        @else
                                            <span class="text-muted fw-normal">N/A</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="lead-info-tile">
                                    <span class="lead-info-label"><i class="ri-map-pin-2-line text-danger"></i> Complete Address</span>
                                    <div class="lead-info-value fw-normal">
                                        {{ $cleanAddress ?: 'No address specified for this lead.' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Description / Notes Card --}}
                    <div class="lead-card p-4">
                        <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom d-flex align-items-center gap-2" style="font-size:15px;">
                            <i class="ri-file-text-line text-primary fs-5"></i> Lead Description &amp; Notes
                        </h5>
                        @if(!empty($lead->description))
                            <div class="lead-description-box">
                                {!! $lead->description !!}
                            </div>
                        @else
                            <div class="text-muted py-4 text-center small">
                                <i class="ri-file-info-line fs-2 d-block mb-1 text-secondary opacity-50"></i>
                                No detailed description was provided for this lead.
                            </div>
                        @endif
                    </div>

                </div>

                {{-- Right Column (Owner Snapshot & Summary) --}}
                <div class="col-lg-4">
                    
                    {{-- Assigned Owner Card --}}
                    @if($lead->leadowner)
                        <div class="lead-card p-4 mb-4">
                            <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom d-flex align-items-center gap-2" style="font-size:15px;">
                                <i class="ri-shield-user-line text-primary fs-5"></i> Assigned Lead Owner
                            </h5>
                            
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center shadow-sm fw-bold fs-5" style="width:48px; height:48px; flex-shrink:0;">
                                    {{ strtoupper(mb_substr($lead->leadowner->name, 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <h6 class="mb-0 fw-bold text-dark text-truncate">{{ $lead->leadowner->name }}</h6>
                                    <span class="badge bg-info-subtle text-info border border-info-subtle font-monospace mt-1" style="font-size:10px;">
                                        {{ optional($lead->leadowner->role)->role_name ?: 'Staff Member' }}
                                    </span>
                                </div>
                            </div>

                            <ul class="list-unstyled mb-0 small text-muted d-flex flex-column gap-2">
                                <li class="d-flex align-items-center gap-2">
                                    <i class="ri-mail-line text-secondary fs-6"></i>
                                    <span class="text-truncate">{{ $lead->leadowner->email }}</span>
                                </li>
                                @if(!empty($lead->leadowner->phone) || !empty($lead->leadowner->mobile_no))
                                    <li class="d-flex align-items-center gap-2">
                                        <i class="ri-phone-line text-secondary fs-6"></i>
                                        <span>{{ $lead->leadowner->phone ?? $lead->leadowner->mobile_no }}</span>
                                    </li>
                                @endif
                                <li class="d-flex align-items-center gap-2">
                                    <i class="ri-calendar-line text-secondary fs-6"></i>
                                    <span>Joined: {{ $lead->leadowner->created_at ? $lead->leadowner->created_at->format('d M Y') : 'N/A' }}</span>
                                </li>
                            </ul>
                        </div>
                    @else
                        <div class="lead-card p-4 mb-4 text-center">
                            <div class="rounded-circle bg-light text-muted d-inline-flex align-items-center justify-content-center mb-2" style="width:52px; height:52px;">
                                <i class="ri-user-unfollow-line fs-3"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">Unassigned Lead</h6>
                            <p class="text-muted small mb-0">No team member has been assigned as owner for this lead yet.</p>
                        </div>
                    @endif

                    {{-- Lead Timeline Snapshot --}}
                    <div class="lead-card p-4">
                        <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom d-flex align-items-center gap-2" style="font-size:15px;">
                            <i class="ri-time-line text-primary fs-5"></i> Timeline Snapshot
                        </h5>

                        <div class="d-flex flex-column gap-2 small">
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <span class="text-muted d-flex align-items-center gap-2"><i class="ri-add-circle-line text-primary"></i> Created On</span>
                                <span class="fw-semibold text-dark">{{ $lead->created_at ? $lead->created_at->format('d M Y, h:i A') : 'N/A' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <span class="text-muted d-flex align-items-center gap-2"><i class="ri-refresh-line text-warning"></i> Last Activity</span>
                                <span class="fw-semibold text-dark">{{ $lead->updated_at ? $lead->updated_at->diffForHumans() : 'N/A' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <span class="text-muted d-flex align-items-center gap-2"><i class="ri-calendar-check-line text-success"></i> Total Follow-ups</span>
                                <span class="badge bg-primary rounded-pill px-3 py-1">{{ $lead->follows->count() }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-2">
                                <span class="text-muted d-flex align-items-center gap-2"><i class="ri-history-line text-info"></i> Logged Activities</span>
                                <span class="badge bg-secondary rounded-pill px-3 py-1">{{ $activity->count() }}</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- ================= TAB 2: OWNER DETAILS ================= --}}
        @if($lead->leadowner)
        <div class="tab-pane fade" id="owner-tab">
            <div class="lead-card p-4">
                <div class="d-flex align-items-center gap-3 pb-3 mb-4 border-bottom">
                    <div class="lead-hero-avatar">
                        {{ strtoupper(mb_substr($lead->leadowner->name, 0, 2)) }}
                    </div>
                    <div>
                        <h5 class="mb-1 fw-bold text-dark">{{ $lead->leadowner->name }}</h5>
                        <p class="text-muted mb-0 small">
                            {{ optional($lead->leadowner->role)->role_name ?: 'Staff Member' }}
                            @if(!empty($lead->leadowner->employee_code))
                                • <span class="font-monospace text-primary fw-semibold">{{ $lead->leadowner->employee_code }}</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="lead-info-tile">
                            <span class="lead-info-label"><i class="ri-mail-line text-primary"></i> Email Address</span>
                            <div class="lead-info-value"><a href="mailto:{{ $lead->leadowner->email }}" class="text-decoration-none text-dark">{{ $lead->leadowner->email }}</a></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="lead-info-tile">
                            <span class="lead-info-label"><i class="ri-phone-line text-success"></i> Phone Number</span>
                            <div class="lead-info-value">{{ $lead->leadowner->phone ?? $lead->leadowner->mobile_no ?? 'N/A' }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="lead-info-tile">
                            <span class="lead-info-label"><i class="ri-calendar-line text-info"></i> Account Joined</span>
                            <div class="lead-info-value">{{ $lead->leadowner->created_at ? $lead->leadowner->created_at->format('d M Y') : 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- ================= TAB 3: FOLLOW UPS ================= --}}
        <div class="tab-pane fade" id="follows-tab">
            <div class="lead-card p-4">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <h5 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2" style="font-size:15px;">
                        <i class="ri-calendar-check-line text-primary fs-5"></i> Scheduled Follow-ups
                    </h5>
                    <span class="badge bg-primary rounded-pill px-3 py-1">{{ $lead->follows->count() }} Follow-up(s)</span>
                </div>

                @if($lead->follows->count() > 0)
                    <div class="d-flex flex-column gap-3">
                        @foreach($lead->follows as $follow)
                            <div class="p-3 rounded-3 border bg-light d-flex align-items-start justify-content-between gap-3">
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1 fw-semibold">
                                            <i class="ri-calendar-line me-1"></i>{{ $follow->scheduled_at ? $follow->scheduled_at->format('d M Y, h:i A') : 'Scheduled' }}
                                        </span>
                                    </div>
                                    <p class="mb-0 text-dark small" style="line-height:1.5;">
                                        {{ $follow->description }}
                                    </p>
                                </div>
                                <span class="badge bg-white text-muted border px-2 py-1 small text-nowrap">
                                    {{ $follow->created_at ? $follow->created_at->diffForHumans() : '' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <div class="rounded-circle bg-light text-secondary d-inline-flex align-items-center justify-content-center mb-2" style="width:56px; height:56px;">
                            <i class="ri-calendar-check-line fs-2 opacity-50"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">No Follow-ups Logged</h6>
                        <p class="small text-muted mb-0">No follow-up reminders or schedules have been set for this lead.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- ================= TAB 4: ALL MEETINGS ================= --}}
        <div class="tab-pane fade" id="meeting-tab">
            <div class="lead-card p-4">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <h5 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2" style="font-size:15px;">
                        <i class="ri-calendar-event-line text-primary fs-5"></i> Scheduled Meetings
                    </h5>
                </div>

                @if(isset($meetings) && count($meetings) > 0)
                    <div class="d-flex flex-column gap-3">
                        @foreach($meetings as $meeting)
                            <div class="p-3 rounded-3 border bg-light d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle bg-white text-primary p-2 border shadow-sm">
                                        <i class="ri-calendar-event-fill fs-5"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold text-dark">{{ $meeting->title }}</h6>
                                        <small class="text-muted">{{ $meeting->description ?? 'Meeting Session' }}</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <div class="rounded-circle bg-light text-secondary d-inline-flex align-items-center justify-content-center mb-2" style="width:56px; height:56px;">
                            <i class="ri-calendar-event-line fs-2 opacity-50"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">No Meetings Scheduled</h6>
                        <p class="small text-muted mb-0">No calendar meetings have been organized with this lead yet.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- ================= TAB 5: ACTIVITIES ================= --}}
        <div class="tab-pane fade" id="activity-tab">
            <div class="lead-card p-4">
                <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                    <h5 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2" style="font-size:15px;">
                        <i class="ri-history-line text-primary fs-5"></i> Lead Activity Audit Log
                    </h5>
                    <span class="badge bg-secondary-subtle text-secondary border font-monospace" style="font-size:11px;">
                        {{ $activity->count() }} Event(s)
                    </span>
                </div>

                @if($activity->count() > 0)
                    <div class="acitivity-timeline-modern">
                        @foreach($activity as $log)
                            <div class="timeline-entry">
                                <div class="timeline-dot">
                                    <i class="ri-check-line"></i>
                                </div>
                                <div class="p-3 rounded-3 border bg-light shadow-sm">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="fw-bold text-dark small">{{ $log->user->name ?? 'System' }}</span>
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle text-capitalize" style="font-size:10px;">
                                                {{ $log->operation }}
                                            </span>
                                        </div>
                                        <small class="text-muted" style="font-size:11px;">
                                            <i class="ri-time-line me-1"></i>{{ $log->created_at ? $log->created_at->diffForHumans() : '' }}
                                            ({{ $log->created_at ? $log->created_at->format('d M Y, h:i A') : '' }})
                                        </small>
                                    </div>
                                    <p class="mb-0 text-dark small" style="line-height:1.5;">
                                        {{ $log->description }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <div class="rounded-circle bg-light text-secondary d-inline-flex align-items-center justify-content-center mb-2" style="width:56px; height:56px;">
                            <i class="ri-history-line fs-2 opacity-50"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">No Activity Logged</h6>
                        <p class="small text-muted mb-0">No audit activity recorded for this lead yet.</p>
                    </div>
                @endif
            </div>
        </div>

    </div>

</div>

@endsection

@section('script')
<script src="{{ asset('assets/js/lead.js') }}"></script>
@endsection
