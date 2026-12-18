@extends('layouts.app')

@section('title') Ticket #{{ $ticket->ticket_id }} - ACT T CONNECT @endsection

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/ticket.css') }}">
<style>
    /* Profile & Ticket Banner */
    .ticket-top-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 60%, #2563eb 100%);
        border-radius: 14px;
        padding: 26px 30px;
        color: #ffffff;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.15);
    }
    .ticket-top-banner::after {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 220px;
        height: 220px;
        background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .ticket-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.3px;
        text-transform: uppercase;
    }
    .badge-priority-high { background: #fee2e2; color: #991b1b; }
    .badge-priority-average { background: #fef3c7; color: #92400e; }
    .badge-priority-low { background: #e0f2fe; color: #0369a1; }

    .badge-status-pending { background: #fef3c7; color: #92400e; }
    .badge-status-assigned { background: #e0e7ff; color: #3730a3; }
    .badge-status-in_progress { background: #dbeafe; color: #1e40af; }
    .badge-status-resolved { background: #dcfce7; color: #166534; }
    .badge-status-closed { background: #f1f5f9; color: #475569; }
    .badge-status-reopened { background: #fee2e2; color: #991b1b; }

    /* Custom Navigation Tabs */
    .custom-ticket-nav .nav-link {
        font-weight: 600;
        font-size: 14px;
        color: #64748b;
        padding: 10px 20px;
        border-radius: 8px;
        transition: all 0.2s;
        border: 1px solid transparent;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .custom-ticket-nav .nav-link.active {
        background-color: #2563eb !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    }
    .custom-ticket-nav .nav-link:hover:not(.active) {
        background-color: #f1f5f9;
        color: #1e293b;
    }

    /* Email Format View */
    .email-thread-container {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }
    .email-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        overflow: hidden;
        transition: all 0.2s;
    }
    .email-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 4px 14px rgba(0,0,0,0.06);
    }
    .email-card-header {
        padding: 16px 20px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    .email-card-body {
        padding: 20px 24px;
        font-size: 14.5px;
        line-height: 1.6;
        color: #334155;
    }
    .email-badge-client {
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
    }
    .email-badge-staff {
        background: #f0fdf4;
        color: #15803d;
        border: 1px solid #bbf7d0;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
    }

    /* ============================================================== */
    /* AUTHENTIC WHATSAPP DESKTOP & WEB VIEW STYLING                  */
    /* ============================================================== */
    .wa-main-wrapper {
        background: #ffffff;
        border: 1px solid #d1d7db;
        border-radius: 12px;
        overflow: hidden;
        display: flex;
        height: 640px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }
    
    /* Left Sidebar */
    .wa-sidebar {
        width: 360px;
        min-width: 310px;
        max-width: 380px;
        background: #ffffff;
        border-right: 1px solid #e9edef;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .wa-sidebar-header {
        padding: 12px 16px;
        background: #f0f2f5;
        border-bottom: 1px solid #e9edef;
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 60px;
    }
    .wa-sidebar-title {
        font-size: 19px;
        font-weight: 700;
        color: #111b21;
        margin: 0;
        letter-spacing: -0.3px;
    }
    .wa-search-section {
        padding: 8px 12px 6px;
        background: #ffffff;
    }
    .wa-search-box {
        background: #f0f2f5;
        border-radius: 8px;
        display: flex;
        align-items: center;
        padding: 6px 12px;
        gap: 10px;
    }
    .wa-search-box i {
        color: #54656f;
        font-size: 15px;
    }
    .wa-search-box input {
        border: none;
        background: transparent;
        font-size: 13.5px;
        color: #111b21;
        outline: none;
        width: 100%;
    }
    .wa-search-box input::placeholder {
        color: #8696a0;
        font-size: 13px;
    }
    .wa-filter-chips {
        display: flex;
        gap: 6px;
        padding: 4px 12px 10px;
        background: #ffffff;
        border-bottom: 1px solid #f0f2f5;
    }
    .wa-chip {
        border: none;
        background: #f0f2f5;
        color: #54656f;
        padding: 4px 12px;
        border-radius: 16px;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .wa-chip:hover {
        background: #e9edef;
        color: #111b21;
    }
    .wa-chip.active {
        background: #d9fdd3;
        color: #008069;
        font-weight: 700;
    }
    
    /* Contact List */
    .wa-contacts-container {
        flex: 1;
        overflow-y: auto;
        background: #ffffff;
    }
    .wa-contact-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 14px;
        cursor: pointer;
        border-bottom: 1px solid #f5f6f6;
        transition: background-color 0.15s ease;
        text-decoration: none !important;
        color: inherit;
        position: relative;
    }
    .wa-contact-item:hover {
        background-color: #f5f6f6;
    }
    .wa-contact-item.active {
        background-color: #f0f2f5;
        border-left: 4px solid #00a884;
    }
    
    /* STRICT AVATAR SIZING: PREVENTS ANY IMAGE BLOWOUT */
    .wa-contact-avatar {
        width: 46px !important;
        height: 46px !important;
        min-width: 46px !important;
        max-width: 46px !important;
        min-height: 46px !important;
        max-height: 46px !important;
        border-radius: 50% !important;
        overflow: hidden !important;
        position: relative !important;
        flex-shrink: 0 !important;
        background-color: #dfe5e7;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }
    .wa-contact-avatar img {
        width: 46px !important;
        height: 46px !important;
        min-width: 46px !important;
        max-width: 46px !important;
        min-height: 46px !important;
        max-height: 46px !important;
        border-radius: 50% !important;
        object-fit: cover !important;
        display: block !important;
    }
    .wa-avatar-team {
        background: linear-gradient(135deg, #00a884 0%, #075e54 100%) !important;
        color: #ffffff;
        font-size: 20px;
    }
    .wa-avatar-initials {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        font-weight: 700;
        color: #ffffff;
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
    }
    .wa-online-indicator {
        position: absolute;
        bottom: 1px;
        right: 1px;
        width: 11px;
        height: 11px;
        background: #22c55e;
        border: 2px solid #ffffff;
        border-radius: 50%;
    }
    
    .wa-contact-body {
        flex: 1;
        min-width: 0;
    }
    .wa-contact-row1 {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        margin-bottom: 2px;
    }
    .wa-contact-name {
        font-size: 14.5px;
        font-weight: 600;
        color: #111b21;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .wa-contact-time {
        font-size: 11px;
        color: #667781;
        flex-shrink: 0;
        margin-left: 6px;
    }
    .wa-contact-row2 {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .wa-contact-snippet {
        font-size: 12.5px;
        color: #667781;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: flex;
        align-items: center;
        gap: 4px;
        max-width: 200px;
    }
    .wa-unread-badge {
        background: #25d366;
        color: #ffffff;
        font-size: 10.5px;
        font-weight: 700;
        min-width: 19px;
        height: 19px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 5px;
        box-shadow: 0 1px 2px rgba(37, 211, 102, 0.3);
    }
    
    /* Right Chat Canvas Area */
    .wa-chat-area {
        flex: 1;
        display: flex;
        flex-direction: column;
        background: #efeae2;
        height: 100%;
        position: relative;
    }
    .wa-chat-header {
        height: 60px;
        padding: 10px 18px;
        background: #f0f2f5;
        border-bottom: 1px solid #d1d7db;
        display: flex;
        align-items: center;
        justify-content: space-between;
        z-index: 2;
    }
    .wa-chat-header-user {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .wa-chat-header-name {
        font-size: 15.5px;
        font-weight: 600;
        color: #111b21;
        margin: 0;
        line-height: 1.2;
    }
    .wa-chat-header-status {
        font-size: 11.5px;
        color: #667781;
        margin: 0;
    }
    .wa-chat-header-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .wa-header-icon-btn {
        color: #54656f;
        font-size: 18px;
        background: transparent;
        border: none;
        padding: 6px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.15s ease;
    }
    .wa-header-icon-btn:hover {
        background: #e9edef;
        color: #111b21;
    }
    
    /* Chat Messages Box */
    .wa-chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 18px 24px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        background-color: #efeae2;
        background-image: radial-gradient(#d1d7db 1.2px, transparent 1.2px);
        background-size: 20px 20px;
    }
    
    .wa-encryption-pill {
        background: #ffeecd;
        color: #54656f;
        font-size: 11.5px;
        padding: 6px 14px;
        border-radius: 8px;
        text-align: center;
        max-width: 80%;
        margin: 4px auto 10px;
        box-shadow: 0 1px 1px rgba(11, 20, 26, 0.08);
        line-height: 1.4;
    }
    .wa-date-divider {
        background: #ffffff;
        color: #54656f;
        font-size: 11px;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 6px;
        text-align: center;
        margin: 4px auto 10px;
        box-shadow: 0 1px 1px rgba(11, 20, 26, 0.1);
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    
    /* Message Bubbles */
    .wa-bubble-row {
        display: flex;
        width: 100%;
        margin-bottom: 4px;
    }
    .wa-bubble-row.outgoing {
        justify-content: flex-end;
    }
    .wa-bubble-row.incoming {
        justify-content: flex-start;
    }
    
    .wa-bubble {
        max-width: 72%;
        min-width: 140px;
        padding: 6px 10px 6px 12px;
        font-size: 14.2px;
        line-height: 1.45;
        position: relative;
        word-break: break-word;
        box-shadow: 0 1px 0.5px rgba(11, 20, 26, 0.13);
    }
    .wa-bubble-row.outgoing .wa-bubble {
        background-color: #d9fdd3;
        color: #111b21;
        border-radius: 7.5px 7.5px 0 7.5px;
    }
    .wa-bubble-row.incoming .wa-bubble {
        background-color: #ffffff;
        color: #111b21;
        border-radius: 7.5px 7.5px 7.5px 0;
    }
    
    .wa-sender-heading {
        font-size: 12.5px;
        font-weight: 700;
        color: #128c7e;
        margin-bottom: 3px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .wa-recipient-tag {
        font-size: 10px;
        font-weight: 600;
        padding: 1px 6px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: 2px;
    }
    .wa-bubble-text {
        white-space: pre-line;
        margin-bottom: 2px;
    }
    
    /* Meta & Read Ticks */
    .wa-bubble-meta {
        font-size: 11px;
        color: #667781;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 4px;
        margin-top: 3px;
        float: right;
        margin-left: 12px;
    }
    .wa-tick-blue {
        color: #53bdeb !important;
        font-size: 15px;
        font-weight: 900;
        letter-spacing: -2px;
        margin-left: 2px;
    }
    .wa-tick-grey {
        color: #8696a0 !important;
        font-size: 15px;
        font-weight: 900;
        letter-spacing: -2px;
        margin-left: 2px;
    }
    
    /* ============================================================== */
    /* IMAGE & FILE ATTACHMENTS (WHATSAPP STYLE WITH DIRECT DOWNLOAD)  */
    /* ============================================================== */
    .wa-media-image-box {
        border-radius: 6px;
        overflow: hidden;
        margin: 4px 0 6px;
        position: relative;
        background: #111b21;
        min-width: 200px;
        max-width: 330px;
    }
    .wa-media-image-box img {
        width: 100%;
        max-height: 260px;
        object-fit: cover;
        display: block;
        cursor: pointer;
        transition: opacity 0.2s ease;
    }
    .wa-media-image-box:hover img {
        opacity: 0.94;
    }
    .wa-media-image-actions {
        position: absolute;
        bottom: 8px;
        right: 8px;
        display: flex;
        flex-wrap: nowrap;
        gap: 6px;
        z-index: 2;
    }
    .wa-img-btn {
        background: rgba(11, 20, 26, 0.78);
        color: #ffffff !important;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 11.5px;
        font-weight: 600;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        backdrop-filter: blur(4px);
        border: none;
        cursor: pointer;
        transition: all 0.15s ease;
        box-shadow: 0 2px 6px rgba(0,0,0,0.3);
        white-space: nowrap !important;
    }
    .wa-img-btn:hover {
        background: #00a884;
        color: #ffffff !important;
        transform: translateY(-1px);
    }
    
    /* Document / File Card */
    .wa-media-doc-box {
        background: rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(0, 0, 0, 0.08);
        border-radius: 8px;
        padding: 10px 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 4px 0 6px;
        min-width: 250px;
        max-width: 350px;
    }
    .wa-media-doc-icon {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.06);
    }
    .wa-media-doc-info {
        flex: 1;
        min-width: 0;
    }
    .wa-media-doc-title {
        font-size: 13.5px;
        font-weight: 600;
        color: #111b21;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .wa-media-doc-sub {
        font-size: 11px;
        color: #667781;
        margin-top: 1px;
    }
    .wa-media-doc-dl {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #ffffff;
        border: 1px solid #d1d7db;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #111b21;
        font-size: 18px;
        flex-shrink: 0;
        text-decoration: none !important;
        transition: all 0.15s ease;
        box-shadow: 0 1px 2px rgba(0,0,0,0.06);
    }
    .wa-media-doc-dl:hover {
        background: #00a884;
        border-color: #00a884;
        color: #ffffff;
        transform: scale(1.08);
    }
    
    /* WhatsApp Input Bar */
    .wa-input-container {
        background: #f0f2f5;
        padding: 10px 16px;
        border-top: 1px solid #d1d7db;
        display: flex;
        flex-direction: column;
        gap: 6px;
        z-index: 2;
    }
    .wa-file-preview-strip {
        background: #e9edef;
        border-radius: 20px;
        padding: 4px 12px;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        align-self: flex-start;
        color: #111b21;
    }
    .wa-input-bar {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .wa-icon-action-btn {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: #54656f;
        cursor: pointer;
        background: transparent;
        border: none;
        transition: background 0.15s ease;
        flex-shrink: 0;
    }
    .wa-icon-action-btn:hover {
        background: #e9edef;
        color: #111b21;
    }
    .wa-recipient-select {
        border-radius: 20px;
        font-size: 12.5px;
        padding: 7px 12px;
        border: 1px solid #d1d7db;
        background-color: #ffffff;
        color: #111b21;
        font-weight: 500;
        max-width: 175px;
        outline: none;
    }
    .wa-recipient-select:focus {
        border-color: #00a884;
    }
    .wa-text-input {
        flex: 1;
        background: #ffffff;
        border: none;
        border-radius: 24px;
        padding: 10px 18px;
        font-size: 14.5px;
        color: #111b21;
        outline: none;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }
    .wa-text-input:focus {
        box-shadow: 0 0 0 2px #00a884;
    }
    .wa-send-btn {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background-color: #00a884;
        border: none;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        cursor: pointer;
        flex-shrink: 0;
        transition: all 0.2s ease;
        box-shadow: 0 2px 6px rgba(0, 168, 132, 0.35);
    }
    .wa-send-btn:hover {
        background-color: #069475;
        transform: scale(1.05);
    }

    /* Activity Timeline */
    .timeline-item {
        position: relative;
        padding-left: 36px;
        padding-bottom: 24px;
    }
    .timeline-item::before {
        content: '';
        position: absolute;
        left: 14px;
        top: 26px;
        bottom: 0;
        width: 2px;
        background-color: #e2e8f0;
    }
    .timeline-item:last-child::before {
        display: none;
    }
    .timeline-icon-box {
        position: absolute;
        left: 0;
        top: 2px;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        color: #ffffff;
    }
</style>
@endsection

@section('content')

<!-- Flash Messages -->
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="ri-check-line me-1"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(isset($errors) && $errors->any())
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>Error:</strong>
    <ul class="mb-0 mt-1">
        @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<!-- Top Ticket Overview Banner -->
<div class="ticket-top-banner">
    <div class="row align-items-center g-3">
        <div class="col-lg-7">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge bg-white text-dark fw-bold px-2 py-1">
                    #{{ $ticket->ticket_id }}
                </span>
                <span class="ticket-badge-pill badge-priority-{{ strtolower($ticket->priority ?? 'average') }}">
                    Priority: {{ ucfirst($ticket->priority ?? 'Normal') }}
                </span>
                <span class="ticket-badge-pill badge-status-{{ strtolower(str_replace(' ', '_', $ticket->status)) }}">
                    Status: {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                </span>
            </div>
            <h3 class="fw-bold text-white mb-2">{{ $ticket->subject }}</h3>
            <div class="d-flex flex-wrap align-items-center gap-3 text-white-50 small">
                <div>
                    <i class="ri-user-line text-white"></i> 
                    Client: <strong class="text-white">{{ $ticket->client_name ?? ($ticket->user?->name ?? 'Valued Client') }}</strong>
                </div>
                @if($ticket->canUserViewClient())
                <div>
                    <i class="ri-mail-line text-white"></i> 
                    Email: <a href="mailto:{{ $ticket->email }}" class="text-white text-decoration-underline">{{ $ticket->email }}</a>
                </div>
                <div>
                    <i class="ri-phone-line text-white"></i> 
                    Phone: <span class="text-white">{{ $ticket->mobile_no ?? 'N/A' }}</span>
                </div>
                @endif
                <div>
                    <i class="ri-folder-line text-white"></i> 
                    Project: 
                    @if($ticket->project)
                        <a href="{{ route('projects.workspace', $ticket->project->id) }}" class="badge bg-white text-primary text-decoration-none ms-1 px-2 py-1 fw-semibold" title="Open Project Workspace">
                            <i class="ri-folder-open-line me-1"></i>{{ $ticket->project->project_name }} <i class="ri-external-link-line ms-1" style="font-size:10px;"></i>
                        </a>
                    @else
                        <span class="text-white">{{ $ticket->project_name ?? 'General' }}</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5 text-lg-end">
            <div class="bg-white bg-opacity-10 p-3 rounded-3 d-inline-block text-start text-lg-end mb-2">
                <div class="small text-white-50">Assigned Team / Engineers</div>
                <div class="fw-bold text-white fs-15 mb-2">
                    <i class="ri-shield-user-line text-warning me-1"></i>
                    @php $assignedGroup = $ticket->assigned_staff_members; @endphp
                    @if($assignedGroup->isNotEmpty())
                        {{ $assignedGroup->pluck('name')->implode(', ') }}
                        @if($assignedGroup->count() > 1)
                            <span class="badge bg-light text-dark ms-1" style="font-size: 11px;">Group of {{ $assignedGroup->count() }}</span>
                        @endif
                    @else
                        {{ $ticket->staff?->name ?? 'Unassigned' }}
                    @endif
                </div>
                @if($ticket->status == 'in_progress' && $ticket->started_at)
                    <div class="badge bg-success px-3 py-2 fs-13">
                        <i class="ri-timer-line me-1"></i> Live: <span id="liveTimer">{{ $ticket->total_time_formatted }}</span>
                    </div>
                @else
                    <div class="badge bg-dark bg-opacity-50 px-3 py-1 small">
                        Spent Time: {{ $ticket->total_time_formatted ?? '0m' }}
                    </div>
                @endif
            </div>

            <!-- Action Buttons for Quick Status & Assign -->
            <div class="d-flex flex-wrap justify-content-lg-end gap-2 mt-2">
                <button type="button" class="btn btn-warning btn-sm fw-bold open-assign-modal" 
                    data-id="{{ $ticket->id }}" 
                    data-creator="{{ $ticket->auth_id }}" 
                    data-dept="{{ $ticket->department_id }}" 
                    data-project="{{ $ticket->project_id }}"
                    data-assigned="{{ implode(',', $ticket->assigned_user_ids ?? []) }}">
                    <i class="ri-user-shared-line me-1"></i> Assign / Reassign
                </button>

                @if(strtolower($ticket->status) !== 'in_progress' && strtolower($ticket->status) !== 'closed')
                <button type="button" class="btn btn-info btn-sm text-white fw-bold change-status" 
                    data-id="{{ $ticket->id }}" 
                    data-status="in_progress">
                    <i class="ri-play-line me-1"></i> In Progress
                </button>
                @endif

                @if(strtolower($ticket->status) !== 'resolved' && strtolower($ticket->status) !== 'closed')
                <button type="button" class="btn btn-success btn-sm fw-bold change-status" 
                    data-id="{{ $ticket->id }}" 
                    data-status="resolved">
                    <i class="ri-check-double-line me-1"></i> Resolve
                </button>
                @endif

                @if(strtolower($ticket->status) !== 'closed')
                <button type="button" class="btn btn-dark btn-sm fw-bold change-status" 
                    data-id="{{ $ticket->id }}" 
                    data-status="closed">
                    <i class="ri-close-circle-line me-1"></i> Close
                </button>
                @else
                <button type="button" class="btn btn-danger btn-sm fw-bold change-status" 
                    data-id="{{ $ticket->id }}" 
                    data-status="reopened">
                    <i class="ri-restart-line me-1"></i> Reopen
                </button>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Navigation Tabs -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <ul class="nav custom-ticket-nav gap-2" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" data-bs-toggle="tab" href="#ticket-overview" role="tab">
                <i class="ri-dashboard-line"></i> Overview &amp; Specifications
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#ticket-email-thread" role="tab">
                <i class="ri-mail-send-line"></i> Client Correspondence
                <span class="badge bg-danger rounded-pill">{{ $emailFeedbacks->count() }}</span>
            </a>
        </li>

        {{-- STRICT: Internal Team Collaboration tab is ONLY visible to Admins and Employees (NEVER to Clients) --}}
        @if(Auth::check() && Auth::user()->is_admin != 'CLI')
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#ticket-whatsapp-chat" role="tab" style="color: #0f766e;">
                <i class="ri-discuss-line"></i> Internal Team Collaboration
                <span class="badge bg-success rounded-pill">{{ $internalFeedbacks->count() }}</span>
            </a>
        </li>
        @endif

        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#ticket-activity-log" role="tab">
                <i class="ri-history-line"></i> Activity Audit Trail
                <span class="badge bg-secondary rounded-pill">{{ $activity->count() }}</span>
            </a>
        </li>
    </ul>

    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('ticket.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="ri-arrow-left-line me-1"></i> Back to Tickets
        </a>
    </div>
</div>

<!-- Tab Contents -->
<div class="tab-content">

    <!-- ============================================================== -->
    <!-- TAB 1: OVERVIEW & SPECS -->
    <!-- ============================================================== -->
    <div class="tab-pane fade show active" id="ticket-overview" role="tabpanel">
        <div class="row g-4">
            <div class="col-lg-8">
                <!-- Description Card -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 fw-bold text-dark">
                            <i class="ri-file-text-line text-primary me-2"></i> Query Description
                        </h5>
                        <span class="text-muted small">Submitted on {{ $ticket->created_at ? $ticket->created_at->format('d M, Y h:i A') : 'N/A' }}</span>
                    </div>
                    <div class="card-body">
                        <div class="p-3 bg-light rounded-3 text-dark mb-3" style="font-size: 15px; line-height: 1.7; white-space: pre-line;">
                            {{ $ticket->description }}
                        </div>

                        @if($ticket->file)
                        <div class="p-3 bg-white border rounded-3 d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-2">
                                <i class="ri-attachment-line text-primary fs-4"></i>
                                <div>
                                    <div class="fw-bold text-dark small">Attachment uploaded by client:</div>
                                    <div class="text-muted" style="font-size: 12px;">{{ $ticket->file }}</div>
                                </div>
                            </div>
                            <a href="{{ asset('uploads/tickets/' . $ticket->file) }}" target="_blank" class="btn btn-sm btn-primary">
                                <i class="ri-download-2-line me-1"></i> View / Download
                            </a>
                        </div>
                        @endif
                    </div>
                </div>

                @if($ticket->close_reply)
                <div class="alert alert-success shadow-sm border-0 rounded-3 p-3 mb-4">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="ri-checkbox-circle-line fs-5"></i>
                        <h6 class="fw-bold mb-0">Ticket Closure Note:</h6>
                    </div>
                    <p class="mb-0 small" style="white-space: pre-line;">{{ $ticket->close_reply }}</p>
                </div>
                @endif

                @if($ticket->reopen_reason)
                <div class="alert alert-danger shadow-sm border-0 rounded-3 p-3">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="ri-error-warning-line fs-5"></i>
                        <h6 class="fw-bold mb-0">Ticket Re-open Reason:</h6>
                    </div>
                    <p class="mb-0 small">{{ $ticket->reopen_reason }}</p>
                </div>
                @endif
            </div>

            <div class="col-lg-4">
                <!-- Ticket Metadata Card -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 fw-bold text-dark">
                            <i class="ri-information-line text-primary me-2"></i> Ticket Details
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-borderless mb-0">
                            <tbody>
                                <tr class="border-bottom">
                                    <th class="ps-3 py-2 text-muted fw-normal" style="width: 45%;">Ticket ID:</th>
                                    <td class="pe-3 py-2 fw-bold text-primary">#{{ $ticket->ticket_id }}</td>
                                </tr>
                                <tr class="border-bottom">
                                    <th class="ps-3 py-2 text-muted fw-normal">Current Status:</th>
                                    <td class="pe-3 py-2">
                                        <span class="badge bg-primary-subtle text-primary fw-bold">
                                            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr class="border-bottom">
                                    <th class="ps-3 py-2 text-muted fw-normal">Priority:</th>
                                    <td class="pe-3 py-2">
                                        <span class="badge {{ $ticket->priority == 'High' ? 'bg-danger' : ($ticket->priority == 'Low' ? 'bg-info' : 'bg-warning') }}">
                                            {{ $ticket->priority ?? 'Average' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr class="border-bottom">
                                    <th class="ps-3 py-2 text-muted fw-normal">Project:</th>
                                    <td class="pe-3 py-2 fw-bold text-dark">{{ $ticket->project_name ?? ($ticket->project?->project_name ?? 'General') }}</td>
                                </tr>
                                <tr class="border-bottom">
                                    <th class="ps-3 py-2 text-muted fw-normal">Assigned Engineers:</th>
                                    <td class="pe-3 py-2 fw-bold text-dark">
                                        @if($assignedGroup->isNotEmpty())
                                            {{ $assignedGroup->pluck('name')->implode(', ') }}
                                        @else
                                            {{ $ticket->staff?->name ?? 'Unassigned' }}
                                        @endif
                                    </td>
                                </tr>
                                <tr class="border-bottom">
                                    <th class="ps-3 py-2 text-muted fw-normal">Created At:</th>
                                    <td class="pe-3 py-2 text-dark">{{ $ticket->created_at ? $ticket->created_at->format('d M Y, h:i A') : 'N/A' }}</td>
                                </tr>
                                @if($ticket->started_at)
                                <tr class="border-bottom">
                                    <th class="ps-3 py-2 text-muted fw-normal">Work Started:</th>
                                    <td class="pe-3 py-2 text-dark">{{ \Carbon\Carbon::parse($ticket->started_at)->format('d M Y, h:i A') }}</td>
                                </tr>
                                @endif
                                @if($ticket->resolved_at)
                                <tr class="border-bottom">
                                    <th class="ps-3 py-2 text-muted fw-normal">Resolved At:</th>
                                    <td class="pe-3 py-2 text-success fw-bold">{{ \Carbon\Carbon::parse($ticket->resolved_at)->format('d M Y, h:i A') }}</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Client Contact Information -->
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h6 class="card-title mb-0 fw-bold text-dark">
                            <i class="ri-contacts-line text-primary me-2"></i> Client Information
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3 {{ $ticket->canUserViewClient() ? 'mb-3' : 'mb-0' }}">
                            <div class="avatar-sm flex-shrink-0">
                                <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-16 fw-bold">
                                    {{ strtoupper(substr($ticket->client_name ?? ($ticket->user?->name ?? 'C'), 0, 1)) }}
                                </div>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $ticket->client_name ?? ($ticket->user?->name ?? 'Valued Client') }}</h6>
                                <small class="text-muted">Client Account</small>
                            </div>
                        </div>

                        @if($ticket->canUserViewClient())
                        <div class="small mb-2">
                            <i class="ri-mail-line text-muted me-1"></i>
                            <a href="mailto:{{ $ticket->email }}" class="text-primary fw-medium">{{ $ticket->email }}</a>
                        </div>
                        <div class="small">
                            <i class="ri-phone-line text-muted me-1"></i>
                            <span class="text-dark fw-medium">{{ $ticket->mobile_no ?? 'No phone provided' }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- TAB 2: CLIENT CORRESPONDENCE (EMAIL FORMAT VIEW) -->
    <!-- ============================================================== -->
    <div class="tab-pane fade" id="ticket-email-thread" role="tabpanel">
        <div class="row g-4">
            <div class="col-lg-8">
                <!-- Info Header -->
                <div class="p-3 bg-white border rounded-3 mb-3 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="fw-bold mb-1 text-dark">
                            <i class="ri-mail-check-line text-primary me-1"></i> Official Client Email Thread
                        </h6>
                        <small class="text-muted">
                            Mail gateway: <strong>tech@acttconnect.com</strong> &bull; Client: <strong>{{ $ticket->canUserViewClient() ? $ticket->email : ($ticket->client_name ?? ($ticket->user?->name ?? 'Valued Client')) }}</strong>
                        </small>
                    </div>
                    <span class="badge bg-primary-subtle text-primary">Live Email Sync</span>
                </div>

                <div class="email-thread-container">
                    <!-- 1. Initial Email Message (The Ticket creation) -->
                    <div class="email-card">
                        <div class="email-card-header">
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-xs">
                                    <div class="avatar-title bg-primary text-white rounded-circle fs-12 fw-bold">
                                        {{ strtoupper(substr($ticket->client_name ?? ($ticket->user?->name ?? 'C'), 0, 1)) }}
                                    </div>
                                </div>
                                <div>
                                    <strong class="text-dark">{{ $ticket->client_name ?? ($ticket->user?->name ?? 'Client') }}</strong> 
                                    @if($ticket->canUserViewClient())
                                        <span class="text-muted small">&lt;{{ $ticket->email }}&gt;</span>
                                    @endif
                                    <span class="email-badge-client ms-1">Client Query</span>
                                </div>
                            </div>
                            <div class="text-muted small">
                                <i class="ri-time-line me-1"></i>
                                {{ $ticket->created_at ? $ticket->created_at->format('d M Y, h:i A') : 'N/A' }}
                            </div>
                        </div>
                        <div class="email-card-body">
                            <div class="fw-bold mb-2 text-dark">Subject: {{ $ticket->subject }}</div>
                            <div style="white-space: pre-line;">{{ $ticket->description }}</div>

                            @if($ticket->file)
                            <div class="mt-3 pt-3 border-top">
                                <div class="small fw-bold text-muted mb-1"><i class="ri-attachment-2 me-1"></i>Attached Document:</div>
                                <a href="{{ asset('uploads/tickets/' . $ticket->file) }}" target="_blank" class="btn btn-sm btn-light border py-1 px-3 text-primary">
                                    <i class="ri-file-download-line me-1"></i> {{ $ticket->file }}
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- 2. Subsequent Email Messages in the Thread -->
                    @forelse($emailFeedbacks as $fb)
                    @php
                        $isStaff = ($fb->sender_type === 'staff') || ($fb->auth_id != null);
                        $senderDisplay = $fb->sender_name ?? ($fb->auth?->name ?? ($isStaff ? 'ACT T CONNECT Support' : ($ticket->client_name ?? ($ticket->user?->name ?? 'Client'))));
                        $senderMail = $isStaff ? 'tech@acttconnect.com' : ($ticket->canUserViewClient() ? $ticket->email : null);
                    @endphp
                    <div class="email-card {{ $isStaff ? 'border-primary border-opacity-25' : '' }}">
                        <div class="email-card-header {{ $isStaff ? 'bg-primary-subtle bg-opacity-20' : '' }}">
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-xs">
                                    <div class="avatar-title {{ $isStaff ? 'bg-success text-white' : 'bg-primary text-white' }} rounded-circle fs-12 fw-bold">
                                        {{ strtoupper(substr($senderDisplay, 0, 1)) }}
                                    </div>
                                </div>
                                <div>
                                    <strong class="text-dark">{{ $senderDisplay }}</strong>
                                    @if($senderMail)
                                        <span class="text-muted small">&lt;{{ $senderMail }}&gt;</span>
                                    @endif
                                    @if($isStaff)
                                        <span class="email-badge-staff ms-1">Support Desk</span>
                                    @else
                                        <span class="email-badge-client ms-1">Client Reply</span>
                                    @endif
                                </div>
                            </div>
                            <div class="text-muted small">
                                <i class="ri-time-line me-1"></i>
                                {{ $fb->created_at ? $fb->created_at->format('d M Y, h:i A') : 'N/A' }}
                            </div>
                        </div>
                        <div class="email-card-body">
                            <div style="white-space: pre-line;">{!! nl2br(e($fb->feedback)) !!}</div>

                            @if($fb->attachment)
                            <div class="mt-3 pt-3 border-top">
                                <div class="small fw-bold text-muted mb-1"><i class="ri-attachment-2 me-1"></i>Attachment:</div>
                                <a href="{{ asset('uploads/tickets/' . $fb->attachment) }}" target="_blank" class="btn btn-sm btn-light border py-1 px-3 text-primary">
                                    <i class="ri-download-2-line me-1"></i> {{ $fb->attachment }}
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="p-4 text-center bg-white border rounded-3 text-muted">
                        <i class="ri-mail-line fs-2 text-muted mb-2 d-block"></i>
                        No external email replies sent yet. Use the composer below to respond directly to the client via email.
                    </div>
                    @endforelse
                </div>

                <!-- Email Composer (Revert to Client) -->
                @if($ticket->closed_by == NULL)
                @if($ticket->canUserReplyToClient())
                <div class="card border-0 shadow-sm rounded-3 mt-4">
                    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <i class="ri-mail-send-fill text-primary fs-5"></i>
                            <h6 class="fw-bold mb-0 text-dark">Send Email Reply to Client</h6>
                        </div>
                        <small class="text-muted">Sends via <strong>tech@acttconnect.com</strong></small>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('tickets.storeFeedback', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="channel" value="email">

                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small text-muted">From:</label>
                                    <input type="text" class="form-control form-control-sm bg-light" value="ACT T CONNECT Tech Support &lt;tech@acttconnect.com&gt;" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-muted">To:</label>
                                    <input type="text" class="form-control form-control-sm bg-light" value="{{ $ticket->client_name ?? ($ticket->user?->name ?? 'Client') }}{{ $ticket->canUserViewClient() ? ' <' . $ticket->email . '>' : '' }}" readonly>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold">Subject Line:</label>
                                <input type="text" name="subject" class="form-control form-control-sm" value="Re: [Ticket #{{ $ticket->ticket_id }}] {{ $ticket->subject }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold">Email Message to Client <span class="text-danger">*</span></label>
                                <textarea name="feedback" rows="5" class="form-control" placeholder="Type your professional response to the client here..." required></textarea>
                            </div>

                            <div class="row align-items-center g-3">
                                <div class="col-md-7">
                                    <label class="form-label small fw-bold mb-1">Attach File / Patch / Log (Optional):</label>
                                    <input type="file" name="attachment" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.zip">
                                </div>
                                <div class="col-md-5 text-md-end pt-md-3">
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="ri-send-plane-fill me-1"></i> Send Email to Client
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                @else
                <div class="alert alert-light border rounded-3 mt-4 p-4 text-center">
                    <i class="ri-shield-keyhole-line text-warning fs-1 mb-2 d-block"></i>
                    <h6 class="fw-bold text-dark mb-1">Client Correspondence Restricted</h6>
                    <p class="text-muted small mb-0">Direct email communication with the client is restricted to Administrators and Assigned Staff for this ticket. Please collaborate with colleagues using the Internal Team Collaboration tab.</p>
                </div>
                @endif
                @endif
            </div>

            <div class="col-lg-4">
                @if(Auth::user()->is_admin == 'CLI')
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white mb-3">
                    <h6 class="fw-bold text-dark mb-2"><i class="ri-customer-service-2-line text-primary me-1"></i> Technical Support Desk</h6>
                    <ul class="small text-muted ps-3 mb-0" style="line-height: 1.8;">
                        <li>Our technical engineers are dedicated to resolving your queries.</li>
                        <li>All updates are synced directly to your registered email.</li>
                        <li>You can reply directly to our engineering desk from this portal.</li>
                    </ul>
                </div>
                @else
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white mb-3">
                    <h6 class="fw-bold text-dark mb-2"><i class="ri-shield-check-line text-success me-1"></i> Client Communication Guidelines</h6>
                    <ul class="small text-muted ps-3 mb-0" style="line-height: 1.8;">
                        <li>All messages posted in this tab are <strong>emailed directly to the client</strong> from <code>tech@acttconnect.com</code>.</li>
                        <li>The client can view these messages directly in their email inbox and on their private tracking link.</li>
                        <li>Any email reply sent by the client to <code>tech@acttconnect.com</code> automatically syncs into this thread.</li>
                        <li>For private notes among staff only, use the <strong>Internal Team Collaboration</strong> tab.</li>
                    </ul>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ============================================================== --}}
    {{-- TAB 3: INTERNAL TEAM CHAT (AUTHENTIC WHATSAPP DESKTOP VIEW)      --}}
    {{-- ============================================================== --}}
    @if(Auth::check() && Auth::user()->is_admin != 'CLI')
    <div class="tab-pane fade" id="ticket-whatsapp-chat" role="tabpanel">
        <div class="wa-main-wrapper">
            
            <!-- Left Sidebar: WhatsApp Chats List -->
            <div class="wa-sidebar">
                <!-- Sidebar Header -->
                <div class="wa-sidebar-header">
                    <div>
                        <h5 class="wa-sidebar-title">Team Discussions</h5>
                        <small class="text-muted" style="font-size: 11px;">Assigned &bull; Admins &bull; Managers</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-white text-dark border shadow-xs" style="font-size: 11px;">
                            {{ count($employees) }} Members
                        </span>
                        <button type="button" class="wa-header-icon-btn" title="Reset / Show All" onclick="resetChatFilter()">
                            <i class="ri-refresh-line"></i>
                        </button>
                    </div>
                </div>

                <!-- Search Input -->
                <div class="wa-search-section">
                    <div class="wa-search-box">
                        <i class="ri-search-line"></i>
                        <input type="text" id="waChatSearch" placeholder="Search team member..." autocomplete="off">
                    </div>
                </div>

                <!-- Filter Chips -->
                <div class="wa-filter-chips">
                    <button type="button" class="wa-chip active" data-filter="all" onclick="filterColleagueCategory('all', this)">All ({{ count($employees) }})</button>
                    <button type="button" class="wa-chip" data-filter="assigned" onclick="filterColleagueCategory('assigned', this)">Assigned ({{ count($ticket->assigned_user_ids) }})</button>
                    <button type="button" class="wa-chip" data-filter="admin" onclick="filterColleagueCategory('admin', this)">Admins</button>
                    <button type="button" class="wa-chip" data-filter="unread" onclick="filterColleagueCategory('unread', this)">Unread</button>
                </div>

                <!-- Contact List Container -->
                <div class="wa-contacts-container" id="waContactsList">
                    
                    <!-- 1. Broadcast / Entire Assigned Team Channel -->
                    <div class="wa-contact-item active" id="waTeamContactItem" onclick="selectRecipient('', 'Assigned Team Channel', 'team', this)" data-type="all">
                        <div class="wa-contact-avatar wa-avatar-team">
                            <i class="ri-group-fill"></i>
                        </div>
                        <div class="wa-contact-body">
                            <div class="wa-contact-row1">
                                <span class="wa-contact-name"><i class="ri-team-line text-success me-1"></i> Assigned Team Channel</span>
                                <span class="wa-contact-time text-success fw-bold">Group</span>
                            </div>
                            <div class="wa-contact-row2">
                                <span class="wa-contact-snippet">
                                    <i class="ri-broadcast-line text-success"></i> Collaborative team discussion
                                </span>
                                <span class="badge bg-success-subtle text-success" style="font-size: 9.5px;">Default</span>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Individual Assigned Colleagues -->
                    @forelse($employees as $emp)
                    @php
                        $empChats = $internalFeedbacks->filter(function($f) use ($emp) {
                            return ($f->auth_id == $emp->id && ($f->recipient_id == auth()->id() || empty($f->recipient_id)))
                                || ($f->auth_id == auth()->id() && $f->recipient_id == $emp->id);
                        });
                        $lastMsg = $empChats->last();
                        $unreadFromEmp = $internalFeedbacks->where('auth_id', $emp->id)->where('is_read', false)->filter(function($f) {
                            return $f->recipient_id == auth()->id() || empty($f->recipient_id);
                        })->count();
                        $isAssigned = in_array($emp->id, $ticket->assigned_user_ids);
                        $isAdmin = ($emp->is_admin == 'ADM');
                        $isViewAll = isset($viewAllEmpIds) && in_array($emp->id, $viewAllEmpIds);
                        $hasEmpImage = $emp->image && file_exists(public_path('uploads/employees/' . $emp->image));
                        $initials = strtoupper(substr($emp->name, 0, 1));
                    @endphp
                    <div class="wa-contact-item" 
                        id="waEmpItem_{{ $emp->id }}" 
                        data-id="{{ $emp->id }}"
                        data-name="{{ strtolower($emp->name) }}"
                        data-email="{{ Auth::user()->is_admin == 'ADM' ? strtolower($emp->email) : '' }}"
                        data-assigned="{{ $isAssigned ? '1' : '0' }}"
                        data-admin="{{ $isAdmin ? '1' : '0' }}"
                        data-viewall="{{ $isViewAll ? '1' : '0' }}"
                        data-unread="{{ $unreadFromEmp }}"
                        onclick="selectRecipient('{{ $emp->id }}', '{{ addslashes($emp->name) }}', 'emp_{{ $emp->id }}', this)">
                        
                        <!-- Avatar (STRICT FIXED 46px) -->
                        <div class="wa-contact-avatar" id="waAvatarWrap_{{ $emp->id }}">
                            @if($hasEmpImage)
                                <img src="{{ asset('uploads/employees/' . $emp->image) }}" alt="{{ $emp->name }}">
                            @else
                                <div class="wa-avatar-initials">
                                    {{ $initials }}
                                </div>
                            @endif
                            <span class="wa-online-indicator"></span>
                        </div>

                        <!-- Info -->
                        <div class="wa-contact-body">
                            <div class="wa-contact-row1">
                                <span class="wa-contact-name">
                                    {{ $emp->name }}
                                    @if($emp->id == auth()->id())
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle ms-1" style="font-size: 8.5px; padding: 2px 5px;">You</span>
                                    @endif
                                    @if($isAssigned)
                                        <span class="badge bg-warning-subtle text-dark border border-warning-subtle ms-1" style="font-size: 8.5px; padding: 2px 5px;">Assigned</span>
                                    @endif
                                    @if($isAdmin)
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-1" style="font-size: 8.5px; padding: 2px 5px;">Admin</span>
                                    @elseif($isViewAll && !$isAssigned)
                                        <span class="badge bg-info-subtle text-info border border-info-subtle ms-1" style="font-size: 8.5px; padding: 2px 5px;">All Access</span>
                                    @endif
                                </span>
                                <span class="wa-contact-time">
                                    @if($lastMsg && $lastMsg->created_at)
                                        {{ $lastMsg->created_at->format('h:i A') }}
                                    @endif
                                </span>
                            </div>
                            <div class="wa-contact-row2">
                                <span class="wa-contact-snippet" title="{{ $lastMsg ? $lastMsg->feedback : $emp->email }}">
                                    @if($lastMsg)
                                        @if($lastMsg->auth_id == auth()->id())
                                            <span class="{{ $lastMsg->is_read ? 'wa-tick-blue' : 'wa-tick-grey' }}" style="font-size: 13px;">&#10003;&#10003;</span>
                                        @endif
                                        @if($lastMsg->attachment)
                                            <i class="ri-attachment-2 me-1"></i>
                                        @endif
                                        {{ Str::limit($lastMsg->feedback, 24) }}
                                    @else
                                        @if(Auth::user()->is_admin == 'ADM')
                                            <span class="text-muted small">{{ $emp->email }}</span>
                                        @else
                                            <span class="text-muted small" style="font-size: 11px;">
                                                @if($isAssigned) Assigned Engineer
                                                @elseif($isAdmin) Administrator
                                                @elseif($isViewAll) All Access
                                                @else Staff
                                                @endif
                                            </span>
                                        @endif
                                    @endif
                                </span>

                                @if($unreadFromEmp > 0)
                                    <span class="wa-unread-badge">{{ $unreadFromEmp }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="p-3 text-center text-muted">
                        <i class="ri-user-add-line fs-2 d-block mb-1 text-primary"></i>
                        <strong class="text-dark d-block mb-1" style="font-size: 13px;">No Staff Assigned Yet</strong>
                        <p class="small text-muted mb-2" style="font-size: 11px;">Assign a group of engineers to this ticket to collaborate internally.</p>
                        <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 open-assign-modal"
                            data-id="{{ $ticket->id }}" 
                            data-creator="{{ $ticket->auth_id }}" 
                            data-dept="{{ $ticket->department_id }}" 
                            data-project="{{ $ticket->project_id }}"
                            data-assigned="{{ implode(',', $ticket->assigned_user_ids ?? []) }}">
                            <i class="ri-user-shared-line me-1"></i> Assign Group
                        </button>
                    </div>
                    @endforelse

                </div>
            </div>

            <!-- Right: WhatsApp Chat Canvas -->
            <div class="wa-chat-area">
                
                <!-- Chat Top Header -->
                <div class="wa-chat-header">
                    <div class="wa-chat-header-user">
                        <div class="wa-contact-avatar wa-avatar-team" id="waActiveHeaderAvatar" style="width: 40px !important; height: 40px !important; min-width: 40px !important; min-height: 40px !important;">
                            <i class="ri-group-fill" style="font-size: 18px;"></i>
                        </div>
                        <div>
                            <h6 class="wa-chat-header-name" id="waActiveHeaderName">Assigned Team Channel</h6>
                            <p class="wa-chat-header-status" id="waActiveHeaderStatus">
                                Internal Collaboration &bull; Messages visible to assigned team ({{ count($employees) }} staff)
                            </p>
                        </div>
                    </div>
                    
                    <div class="wa-chat-header-actions">
                        <button type="button" class="btn btn-sm btn-light border py-1 px-3 d-flex align-items-center gap-1 rounded-pill" onclick="resetChatFilter()" title="Show All Ticket Messages" style="font-size: 12px; font-weight: 500;">
                            <i class="ri-chat-history-line text-success"></i> All Messages
                        </button>
                        <button type="button" class="wa-header-icon-btn" title="Search in discussion" onclick="toggleMsgSearch()">
                            <i class="ri-search-line"></i>
                        </button>
                        <button type="button" class="wa-header-icon-btn" title="Internal Voice Call (Coming Soon)">
                            <i class="ri-phone-line"></i>
                        </button>
                        <button type="button" class="wa-header-icon-btn" title="Video Meeting (Coming Soon)">
                            <i class="ri-vidicon-line"></i>
                        </button>
                    </div>
                </div>

                <!-- In-Chat Search Bar (Hidden by default) -->
                <div id="waInChatSearchBox" class="p-2 bg-light border-bottom d-none">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0"><i class="ri-search-line text-muted"></i></span>
                        <input type="text" id="waInChatSearchInput" class="form-control border-start-0" placeholder="Search message text...">
                        <button type="button" class="btn btn-outline-secondary" onclick="toggleMsgSearch()"><i class="ri-close-line"></i></button>
                    </div>
                </div>

                <!-- Chat Messages Scroll Canvas -->
                <div class="wa-chat-messages" id="whatsappChatBox">
                    
                    <!-- Encryption Banner -->
                    <div class="wa-encryption-pill">
                        <i class="ri-lock-2-fill text-warning me-1"></i> Messages &amp; shared media are strictly private between ACT T CONNECT staff. Client ({{ $ticket->canUserViewClient() ? $ticket->email : ($ticket->client_name ?? 'Client') }}) cannot read or access this chat.
                    </div>

                    <!-- Date Divider -->
                    <div class="wa-date-divider">
                        {{ $ticket->created_at ? $ticket->created_at->format('d M, Y') : 'Today' }}
                    </div>

                    <!-- Filter Active Notice (Hidden by default) -->
                    <div id="waFilterNoticeBar" class="alert alert-info py-1 px-3 small d-none d-flex justify-content-between align-items-center mb-2" style="border-radius: 8px;">
                        <span><i class="ri-filter-3-line me-1"></i> Showing conversation with <strong id="waFilterEmpName">Colleague</strong></span>
                        <button type="button" class="btn btn-link btn-sm text-decoration-none p-0 fw-bold" onclick="resetChatFilter()">Show All</button>
                    </div>

                    <!-- Messages Loop -->
                    @forelse($internalFeedbacks as $chat)
                    @php
                        $isMe = $chat->auth_id == auth()->id();
                        $authorName = $chat->auth?->name ?? ($chat->sender_name ?? 'Colleague');
                        $recipientName = $chat->recipient?->name;
                        $ext = $chat->attachment ? strtolower(pathinfo($chat->attachment, PATHINFO_EXTENSION)) : null;
                        $isImg = $ext && in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']);
                        $attachmentAsset = $chat->attachment ? asset('uploads/tickets/' . $chat->attachment) : null;
                        $downloadRoute = $chat->attachment ? route('tickets.downloadAttachment', $chat->attachment) : null;
                    @endphp
                    <div class="wa-bubble-row {{ $isMe ? 'outgoing' : 'incoming' }}" 
                        data-sender="{{ $chat->auth_id }}" 
                        data-recipient="{{ $chat->recipient_id ?? '' }}"
                        data-msg-text="{{ strtolower($chat->feedback) }}"
                        data-msg-id="{{ $chat->id }}">
                        
                        <div class="wa-bubble">
                            <!-- Sender & Recipient Tag -->
                            <div class="wa-sender-heading">
                                @if(!$isMe)
                                    <span>{{ $authorName }}</span>
                                @else
                                    <span class="text-success small fw-bold">You</span>
                                @endif

                                @if($chat->recipient)
                                    <span class="wa-recipient-tag {{ $isMe ? 'bg-success text-white' : 'bg-primary-subtle text-primary' }}">
                                        <i class="ri-at-line"></i> {{ $chat->recipient->name }}
                                    </span>
                                @else
                                    <span class="wa-recipient-tag bg-light text-muted border">
                                        @All Staff
                                    </span>
                                @endif
                            </div>

                            <!-- Image Attachment Preview with Direct Download & Zoom -->
                            @if($isImg)
                            <div class="wa-media-image-box">
                                <img src="{{ $attachmentAsset }}" alt="{{ $chat->attachment }}" onclick="openWaLightbox('{{ $attachmentAsset }}', '{{ $chat->attachment }}')">
                                <div class="wa-media-image-actions">
                                    <a href="{{ $downloadRoute }}" download="{{ $chat->attachment }}" class="wa-img-btn" title="Download Image" onclick="event.stopPropagation();">
                                        <i class="ri-download-2-line"></i> Download
                                    </a>
                                    <button type="button" class="wa-img-btn" title="Preview Fullscreen" onclick="openWaLightbox('{{ $attachmentAsset }}', '{{ $chat->attachment }}'); event.stopPropagation();">
                                        <i class="ri-zoom-in-line"></i> Preview
                                    </button>
                                </div>
                            </div>
                            @elseif($chat->attachment)
                            <!-- Document / File Box with Download Button -->
                            <div class="wa-media-doc-box">
                                <div class="wa-media-doc-icon">
                                    @if($ext == 'pdf')
                                        <i class="ri-file-pdf-fill text-danger"></i>
                                    @elseif(in_array($ext, ['doc', 'docx']))
                                        <i class="ri-file-word-fill text-primary"></i>
                                    @elseif(in_array($ext, ['xls', 'xlsx', 'csv']))
                                        <i class="ri-file-excel-fill text-success"></i>
                                    @elseif(in_array($ext, ['zip', 'rar', '7z']))
                                        <i class="ri-file-zip-fill text-warning"></i>
                                    @else
                                        <i class="ri-file-text-fill text-secondary"></i>
                                    @endif
                                </div>
                                <div class="wa-media-doc-info">
                                    <div class="wa-media-doc-title" title="{{ $chat->attachment }}">{{ $chat->attachment }}</div>
                                    <div class="wa-media-doc-sub text-uppercase">{{ $ext }} DOCUMENT &bull; CLICK TO DOWNLOAD</div>
                                </div>
                                <a href="{{ $downloadRoute }}" download="{{ $chat->attachment }}" class="wa-media-doc-dl" title="Download {{ $chat->attachment }}">
                                    <i class="ri-download-2-line"></i>
                                </a>
                            </div>
                            @endif

                            <!-- Message Text Body -->
                            @if(!empty($chat->feedback))
                            <div class="wa-bubble-text">{!! nl2br(e($chat->feedback)) !!}</div>
                            @endif

                            <!-- Timestamp & Read Double Ticks -->
                            <div class="wa-bubble-meta">
                                <span>{{ $chat->created_at ? $chat->created_at->format('h:i A') : '' }}</span>
                                @if($isMe)
                                    @if($chat->is_read)
                                        @php
                                            $readTimeFormatted = $chat->read_at ? ($chat->read_at instanceof \Carbon\Carbon ? $chat->read_at->format('d M, h:i A') : \Carbon\Carbon::parse($chat->read_at)->format('d M, h:i A')) : 'Read';
                                        @endphp
                                        <span class="wa-tick-blue" title="Read on {{ $readTimeFormatted }}">&#10003;&#10003;</span>
                                    @else
                                        <span class="wa-tick-grey" title="Delivered (Unread)">&#10003;&#10003;</span>
                                    @endif
                                @endif
                            </div>
                        </div>

                    </div>
                    @empty
                    <div class="text-center my-auto text-muted p-4">
                        <i class="ri-chat-smile-2-line fs-1 text-muted d-block mb-2"></i>
                        No internal team messages yet.<br>Select a colleague or broadcast to the entire team below.
                    </div>
                    @endforelse

                </div>

                <!-- Chat Input Container -->
                @if($ticket->closed_by == NULL)
                <div class="wa-input-container">
                    
                    <!-- Selected File Preview Strip (Shows before sending) -->
                    <div id="waSelectedFileStrip" class="wa-file-preview-strip d-none">
                        <i class="ri-attachment-2 text-success"></i>
                        <span id="waSelectedFileName" class="fw-bold"></span>
                        <button type="button" class="btn-close ms-2" onclick="clearSelectedWaFile()" style="font-size: 8px;" title="Remove file"></button>
                    </div>

                    <!-- Input Form -->
                    <form action="{{ route('tickets.storeFeedback', $ticket->id) }}" method="POST" enctype="multipart/form-data" class="wa-input-bar">
                        @csrf
                        <input type="hidden" name="channel" value="internal">

                        <!-- Recipient Dropdown (Pill) -->
                        <select name="recipient_id" id="chatRecipientSelect" class="wa-recipient-select" onchange="syncRecipientFromDropdown(this)">
                            <option value="">👥 Assigned Team Channel</option>
                            @foreach($employees as $emp)
                                @if($emp->id != auth()->id())
                                <option value="{{ $emp->id }}">
                                    👤 {{ $emp->name }}
                                    @if(in_array($emp->id, $ticket->assigned_user_ids)) (Assigned)
                                    @elseif($emp->is_admin == 'ADM') (Admin)
                                    @elseif(isset($viewAllEmpIds) && in_array($emp->id, $viewAllEmpIds)) (All Access)
                                    @endif
                                </option>
                                @endif
                            @endforeach
                        </select>

                        <!-- Attachment Button (Paperclip) -->
                        <label for="waAttachmentInput" class="wa-icon-action-btn mb-0" title="Attach Image, Document, or Zip">
                            <i class="ri-attachment-line"></i>
                            <input type="file" id="waAttachmentInput" name="attachment" class="d-none" 
                                accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.zip,.rar" 
                                onchange="handleWaFileSelected(this)">
                        </label>

                        <!-- Message Text Input -->
                        <input type="text" name="feedback" id="waTextInput" class="wa-text-input" placeholder="Type internal message to team..." required autocomplete="off">

                        <!-- Send Button (Circular Green) -->
                        <button type="submit" class="wa-send-btn" title="Send (Enter)">
                            <i class="ri-send-plane-2-fill"></i>
                        </button>
                    </form>
                </div>
                @endif

            </div>

        </div>
    </div>
    @endif

    <!-- ============================================================== -->
    <!-- TAB 4: COMPLETE ACTIVITY LOG & AUDIT TIMELINE -->
    <!-- ============================================================== -->
    <div class="tab-pane fade" id="ticket-activity-log" role="tabpanel">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="ri-history-line text-primary fs-5"></i>
                    <h6 class="fw-bold mb-0 text-dark">Comprehensive Ticket Activity Audit Trail</h6>
                </div>
                <span class="badge bg-light text-muted border px-2 py-1">{{ $activity->count() }} Total Events</span>
            </div>
            <div class="card-body p-4">
                <div class="timeline-container">
                    @forelse($activity as $log)
                    @php
                        $iconClass = match($log->operation) {
                            'create'        => 'ri-add-line bg-success',
                            'assign'        => 'ri-user-shared-line bg-primary',
                            'status_change' => 'ri-swap-line bg-warning',
                            'email_reply'   => 'ri-mail-send-line bg-info',
                            'client_reply'  => 'ri-reply-line bg-purple',
                            'internal_chat' => 'ri-whatsapp-line bg-success',
                            'feedback'      => 'ri-chat-3-line bg-secondary',
                            'delete'        => 'ri-delete-bin-line bg-danger',
                            default         => 'ri-information-line bg-secondary',
                        };
                    @endphp
                    <div class="timeline-item">
                        <div class="timeline-icon-box {{ explode(' ', $iconClass)[1] ?? 'bg-primary' }}">
                            <i class="{{ explode(' ', $iconClass)[0] ?? 'ri-check-line' }}"></i>
                        </div>
                        <div class="ms-2">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <strong class="text-dark">{{ $log->owner?->name ?? ($log->auth_id ? 'Staff User' : 'Client / System') }}</strong>
                                <span class="badge bg-light text-dark border small" style="font-size: 10px;">
                                    {{ strtoupper($log->operation ?? 'EVENT') }}
                                </span>
                                <span class="text-muted small ms-auto">
                                    {{ $log->created_at ? $log->created_at->format('d M Y, h:i:s A') : '' }}
                                    ({{ $log->created_at ? $log->created_at->diffForHumans() : '' }})
                                </span>
                            </div>
                            <p class="mb-0 text-muted small" style="font-size: 13.5px;">
                                {{ $log->description }}
                            </p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">
                        <i class="ri-file-list-3-line fs-2 text-muted mb-2 d-block"></i>
                        No activity records found for this ticket.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>

<!-- //////////////// Close Ticket Modal /////////////////////////// -->
<div class="modal fade" id="closeReplyModal">
  <div class="modal-dialog">
    <form id="closeReplyForm">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Close Ticket</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="modalTicketId" value="{{ $ticket->id }}">
          <label class="form-label small fw-bold">Closure Reason / Resolution Summary <span class="text-danger">*</span></label>
          <textarea id="closeReplyText" class="form-control" rows="3" placeholder="Enter closure reason / resolution summary..." required></textarea>
          <div class="form-check form-switch mt-3">
            <input class="form-check-input" type="checkbox" id="closeNotifyClient" checked style="cursor:pointer;">
            <label class="form-check-label small fw-bold text-primary" for="closeNotifyClient" style="cursor:pointer;">📧 Send Email Notification to Client?</label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary fw-bold">Close Ticket</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- //////////////// Reopen Ticket Modal /////////////////////////// -->
<div class="modal fade" id="reopenModal">
  <div class="modal-dialog">
    <form id="reopenForm">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Reopen Ticket</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="reopenTicketId" value="{{ $ticket->id }}">
          <label class="form-label small fw-bold">Reopen Reason <span class="text-danger">*</span></label>
          <textarea id="reopenReason" class="form-control" rows="3" placeholder="Enter reopen reason / remarks..." required></textarea>
          <div class="form-check form-switch mt-3">
            <input class="form-check-input" type="checkbox" id="reopenNotifyClient" checked style="cursor:pointer;">
            <label class="form-check-label small fw-bold text-primary" for="reopenNotifyClient" style="cursor:pointer;">📧 Send Email Notification to Client?</label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-danger fw-bold">Reopen Ticket</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- //////////////// Assign / Reassign Modal /////////////////////////// -->
<div class="modal fade" id="assignmentModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Assign / Reassign Ticket</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="ticket_id" value="{{ $ticket->id }}">

        {{-- DEPARTMENT --}}
        <div class="mb-3">
            <label class="form-label small fw-bold">Department</label>
            <select id="department_id" class="form-control form-select"></select>
        </div>

        {{-- PROJECT --}}
        <div id="projectBox" class="mb-3" style="display:none;">
            <label class="form-label small fw-bold">Project</label>
            <input type="text" id="project_name" class="form-control" readonly>
        </div>

        {{-- CLIENT --}}
        <div id="clientBox" class="mb-3" style="display:none;">
            <label class="form-label small fw-bold">Client</label>
            <input type="text" id="client_name" class="form-control" readonly>
        </div>

        {{-- EMPLOYEE GROUP --}}
        <div id="staffBox" class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label small fw-bold mb-0">Assign To Engineers / Group <span class="text-danger">*</span></label>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-bold" onclick="selectAllStaffInDept()" style="font-size: 11px;">
                        Select All
                    </button>
                    <span class="text-muted small">&bull;</span>
                    <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none text-muted" onclick="clearAllStaffInDept()" style="font-size: 11px;">
                        Clear
                    </button>
                </div>
            </div>
            <select id="staff_id" class="form-control form-select select2" multiple="multiple" style="width: 100%;" data-placeholder="Choose one or more engineers (Group)..."></select>
            <div class="form-text text-muted" style="font-size: 11px;">
                💡 You can select multiple staff members to assign this ticket as a collaborative group. All selected engineers will receive assignment notification emails and access to internal chat.
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary fw-bold" onclick="assignTicket()">Save Assignment</button>
      </div>
    </div>
  </div>
</div>

<!-- //////////////// WhatsApp Image Fullscreen Lightbox Modal /////////////////////////// -->
<div class="modal fade" id="waImageLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark bg-opacity-90 border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="modal-header border-0 py-2 px-3 d-flex justify-content-between align-items-center">
                <span id="waModalImgTitle" class="text-white small fw-bold text-truncate" style="max-width: 70%;">Attachment Preview</span>
                <div class="d-flex align-items-center gap-2">
                    <a id="waModalDownloadBtn" href="#" download="" class="btn btn-sm btn-success rounded-pill px-3 py-1 fw-bold">
                        <i class="ri-download-2-line me-1"></i> Download
                    </a>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
            </div>
            <div class="modal-body p-2 text-center" style="max-height: 80vh; overflow: auto;">
                <img id="waModalImg" src="" alt="Preview" class="img-fluid rounded-3" style="max-height: 75vh; object-fit: contain; box-shadow: 0 4px 20px rgba(0,0,0,0.5);">
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script src="{{ asset('assets/js/ticket.js') }}"></script>
<script>
    // Auto scroll WhatsApp chat box to bottom on page load
    document.addEventListener('DOMContentLoaded', function () {
        scrollWaToBottom();
    });

    function scrollWaToBottom() {
        const chatBox = document.getElementById('whatsappChatBox');
        if (chatBox) {
            chatBox.scrollTop = chatBox.scrollHeight;
        }
    }

    // Select Recipient / Filter Chat Thread
    function selectRecipient(empId, empName, avatarKey, element) {
        // 1. Sync dropdown in form
        const select = document.getElementById('chatRecipientSelect');
        if (select) {
            select.value = empId;
        }

        // 2. Update Header Title & Status
        const titleEl = document.getElementById('waActiveHeaderName');
        const statusEl = document.getElementById('waActiveHeaderStatus');
        const avatarEl = document.getElementById('waActiveHeaderAvatar');
        const filterBar = document.getElementById('waFilterNoticeBar');
        const filterName = document.getElementById('waFilterEmpName');

        if (empId === '') {
            // Broadcast / Entire Assigned Team Channel
            if (titleEl) titleEl.innerText = 'Assigned Team Channel';
            if (statusEl) statusEl.innerText = 'Internal Collaboration • Messages visible to assigned team ({{ count($employees) }} staff)';
            if (avatarEl) {
                avatarEl.className = 'wa-contact-avatar wa-avatar-team';
                avatarEl.innerHTML = '<i class="ri-group-fill" style="font-size: 18px;"></i>';
            }
            if (filterBar) filterBar.classList.add('d-none');
        } else {
            // Specific Colleague
            if (titleEl) titleEl.innerText = empName;
            if (statusEl) statusEl.innerText = `Direct discussion with ${empName} • Click 'All Messages' to reset`;
            if (filterName) filterName.innerText = empName;
            if (filterBar) filterBar.classList.remove('d-none');

            // Clone colleague avatar into header
            const sourceAvatar = document.getElementById(`waAvatarWrap_${empId}`);
            if (sourceAvatar && avatarEl) {
                avatarEl.className = 'wa-contact-avatar';
                avatarEl.innerHTML = sourceAvatar.innerHTML;
            }
        }

        // 3. Highlight selected in contact list
        document.querySelectorAll('.wa-contact-item').forEach(el => el.classList.remove('active'));
        if (element) {
            element.classList.add('active');
        }

        // 4. Filter Conversation Messages
        const currentUserId = "{{ auth()->id() }}";
        const messageRows = document.querySelectorAll('#whatsappChatBox .wa-bubble-row');

        messageRows.forEach(row => {
            const sender = row.getAttribute('data-sender');
            const recipient = row.getAttribute('data-recipient') || '';

            if (empId === '') {
                // Show all messages
                row.style.display = 'flex';
            } else {
                // Show messages between me and this employee, or broadcast messages
                const isFromEmp = (sender == empId);
                const isToEmp = (sender == currentUserId && recipient == empId);
                const isBroadcast = (recipient === '');

                if (isFromEmp || isToEmp || isBroadcast) {
                    row.style.display = 'flex';
                } else {
                    row.style.display = 'none';
                }
            }
        });

        // 5. Scroll down
        setTimeout(scrollWaToBottom, 50);
    }

    // Reset Chat to Entire Team (All Messages)
    function resetChatFilter() {
        const teamItem = document.getElementById('waTeamContactItem');
        selectRecipient('', 'Assigned Team Channel', 'team', teamItem);
        const allChip = document.querySelector('.wa-filter-chips .wa-chip[data-filter="all"]');
        if (allChip) filterColleagueCategory('all', allChip);
        const searchInput = document.getElementById('waChatSearch');
        if (searchInput) {
            searchInput.value = '';
            searchInput.dispatchEvent(new Event('input'));
        }
    }

    // Sync from dropdown change
    function syncRecipientFromDropdown(select) {
        const empId = select.value;
        if (empId === '') {
            resetChatFilter();
        } else {
            const empItem = document.getElementById(`waEmpItem_${empId}`);
            const empName = select.options[select.selectedIndex].text.replace(/^[^\w]+/, '').trim();
            selectRecipient(empId, empName, `emp_${empId}`, empItem);
        }
    }

    // Filter Colleague Category (All / Unread / Assigned / Admin)
    function filterColleagueCategory(category, chip) {
        document.querySelectorAll('.wa-filter-chips .wa-chip').forEach(el => el.classList.remove('active'));
        if (chip) chip.classList.add('active');

        const items = document.querySelectorAll('#waContactsList .wa-contact-item');
        items.forEach(item => {
            if (item.id === 'waTeamContactItem') {
                item.style.display = 'flex';
                return;
            }

            if (category === 'all') {
                item.style.display = 'flex';
            } else if (category === 'unread') {
                const unread = parseInt(item.getAttribute('data-unread') || '0', 10);
                item.style.display = unread > 0 ? 'flex' : 'none';
            } else if (category === 'assigned') {
                const assigned = item.getAttribute('data-assigned');
                item.style.display = assigned === '1' ? 'flex' : 'none';
            } else if (category === 'admin') {
                const admin = item.getAttribute('data-admin');
                item.style.display = admin === '1' ? 'flex' : 'none';
            }
        });
    }

    // Search Colleague List
    document.getElementById('waChatSearch')?.addEventListener('input', function() {
        const q = this.value.toLowerCase().trim();
        const items = document.querySelectorAll('#waContactsList .wa-contact-item');

        items.forEach(item => {
            if (item.id === 'waTeamContactItem') {
                item.style.display = q === '' ? 'flex' : 'none';
                return;
            }
            const name = item.getAttribute('data-name') || '';
            const email = item.getAttribute('data-email') || '';
            if (q === '' || name.includes(q) || email.includes(q)) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
    });

    // In-chat search toggle
    function toggleMsgSearch() {
        const box = document.getElementById('waInChatSearchBox');
        if (box) {
            box.classList.toggle('d-none');
            const input = document.getElementById('waInChatSearchInput');
            if (!box.classList.contains('d-none') && input) {
                input.focus();
            } else if (input) {
                input.value = '';
                filterChatMessages('');
            }
        }
    }

    document.getElementById('waInChatSearchInput')?.addEventListener('input', function() {
        filterChatMessages(this.value.toLowerCase().trim());
    });

    function filterChatMessages(q) {
        const rows = document.querySelectorAll('#whatsappChatBox .wa-bubble-row');
        rows.forEach(row => {
            if (!q) {
                row.style.display = 'flex';
            } else {
                const text = row.getAttribute('data-msg-text') || '';
                row.style.display = text.includes(q) ? 'flex' : 'none';
            }
        });
    }

    // Handle Selected File Preview
    function handleWaFileSelected(input) {
        if (input.files && input.files[0]) {
            const fileName = input.files[0].name;
            const strip = document.getElementById('waSelectedFileStrip');
            const nameEl = document.getElementById('waSelectedFileName');
            if (strip && nameEl) {
                nameEl.innerText = fileName;
                strip.classList.remove('d-none');
            }
        }
    }

    function clearSelectedWaFile() {
        const input = document.getElementById('waAttachmentInput');
        if (input) input.value = '';
        const strip = document.getElementById('waSelectedFileStrip');
        if (strip) strip.classList.add('d-none');
    }

    // Open Lightbox for Images
    function openWaLightbox(imgUrl, fileName) {
        const modalImg = document.getElementById('waModalImg');
        const dlBtn = document.getElementById('waModalDownloadBtn');
        const titleEl = document.getElementById('waModalImgTitle');

        if (modalImg) modalImg.src = imgUrl;
        if (dlBtn) {
            dlBtn.href = imgUrl;
            dlBtn.download = fileName;
        }
        if (titleEl) titleEl.innerText = fileName || 'Attachment Image';

        const modal = new bootstrap.Modal(document.getElementById('waImageLightboxModal'));
        modal.show();
    }
</script>
@endsection
