@extends('layouts.app')

@section('title', 'Chats — Unified Projects & Tickets Messaging')

@section('css')
<style>
    /* Lock page wrapper cleanly so Chat Hub fits 100% inside viewport with ZERO outer page scroll */
    .content {
        padding-top: 8px !important;
        padding-bottom: 6px !important;
    }
    .hub-page-topbar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
    }
    .hub-shell {
        display: flex;
        height: calc(100vh - 175px);
        min-height: 360px;
        background: #fff;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 8px 26px rgba(15, 23, 42, 0.08);
        border: 1px solid #dbe4ee;
    }

    /* ===== LEFT SIDEBAR: ASSIGNED PROJECTS & TICKETS LIST ===== */
    .hub-left {
        width: 345px;
        min-width: 300px;
        max-width: 375px;
        height: 100%;
        min-height: 0;
        overflow: hidden;
        border-right: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        background: #ffffff;
    }
    .hub-left-header {
        background: #075E54;
        color: #fff;
        padding: 11px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-shrink: 0;
    }
    .hub-search-box {
        padding: 8px 10px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        flex-shrink: 0;
    }
    .hub-filter-pills .btn {
        font-size: 11px;
        padding: 3px 9px;
        border-radius: 999px;
        font-weight: 600;
    }
    .hub-project-list {
        flex: 1 1 0%;
        min-height: 0;
        overflow-y: auto;
        overscroll-behavior: contain;
    }
    /* Crisp translucent buttons for dark headers (overrides global style.css white btn-outline-light) */
    .hub-header-ghost-btn {
        background: rgba(255, 255, 255, 0.16) !important;
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.45) !important;
        font-weight: 600;
        transition: background 0.15s ease, border-color 0.15s ease;
    }
    .hub-header-ghost-btn:hover,
    .hub-header-ghost-btn:focus {
        background: rgba(255, 255, 255, 0.28) !important;
        color: #ffffff !important;
        border-color: rgba(255, 255, 255, 0.75) !important;
    }
    .hub-header-solid-btn {
        background: #ffffff !important;
        color: #0f172a !important;
        border: 1px solid rgba(255, 255, 255, 0.85) !important;
        font-weight: 600;
    }
    .hub-header-solid-btn:hover {
        background: #f1f5f9 !important;
        color: #0f172a !important;
    }
    .bg-purple {
        background-color: #7c3aed !important;
        color: #ffffff !important;
    }
    .hub-project-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
        transition: background 0.15s ease;
        position: relative;
        border-left: 4px solid transparent;
    }
    .hub-project-item:hover {
        background: #f5f9f7;
    }
    .hub-project-item.active {
        background: #e7f8ef;
        border-left-color: #25D366;
    }
    .hub-project-item.is-client-item.active {
        background: #eff6ff;
        border-left-color: #2563eb;
    }
    .hub-project-item.is-ticket-item.active {
        background: #fffbeb;
        border-left-color: #f59e0b;
    }
    .hub-proj-avatar {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 15px;
        color: #fff;
        background: linear-gradient(135deg, #075E54 0%, #128C7E 100%);
        overflow: hidden;
        border: 2px solid #e2e8f0;
    }
    .hub-proj-avatar.avatar-client {
        background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
    }
    .hub-proj-avatar.avatar-ticket {
        background: linear-gradient(135deg, #b45309 0%, #f59e0b 100%);
    }
    .hub-ticket-recipient-bar {
        background: #fffbeb;
        border-top: 1px solid #fde68a;
        padding: 6px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        font-size: 12px;
        flex-shrink: 0;
    }
    .hub-proj-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        background: #fff;
    }
    .hub-unread-pill {
        background: #25D366;
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        min-width: 21px;
        height: 21px;
        padding: 0 6px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* ===== RIGHT PANE: WHATSAPP PROJECT & TICKET CHAT AREA ===== */
    .hub-right {
        flex: 1 1 0%;
        height: 100%;
        min-height: 0;
        min-width: 0;
        overflow: hidden;
        position: relative;
        display: flex;
        flex-direction: column;
        background-color: #efeae2;
        background-image: radial-gradient(rgba(11, 20, 26, 0.05) 1px, transparent 0);
        background-size: 20px 20px;
    }
    .wa-chat-header {
        background: #075E54;
        color: #fff;
        padding: 9px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }
    .wa-messages-body {
        flex: 1 1 0%;
        min-height: 0;
        overflow-y: auto;
        overscroll-behavior: contain;
        padding: 14px 18px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .wa-scroll-bottom-btn {
        position: absolute;
        right: 20px;
        bottom: 76px;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #ffffff;
        color: #075E54;
        border: 1px solid #d1d7db;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.18);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        cursor: pointer;
        z-index: 20;
        transition: transform 0.15s ease, background 0.15s ease;
    }
    .wa-scroll-bottom-btn:hover {
        background: #f0fdf4;
        transform: translateY(-1px);
    }
    .wa-scroll-bottom-btn .wa-new-dot {
        position: absolute;
        top: -2px;
        right: -2px;
        width: 11px;
        height: 11px;
        border-radius: 50%;
        background: #25D366;
        border: 2px solid #fff;
    }
    .wa-date-divider {
        align-self: center;
        background: rgba(255, 255, 255, 0.92);
        color: #54656f;
        font-size: 11.5px;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 8px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
        margin: 8px 0;
    }
    .wa-msg-row {
        display: flex;
        flex-direction: column;
        max-width: 74%;
    }
    .wa-msg-row.mine {
        align-self: flex-end;
        align-items: flex-end;
    }
    .wa-msg-row.theirs {
        align-self: flex-start;
        align-items: flex-start;
    }
    .wa-bubble {
        padding: 8px 12px 6px;
        border-radius: 10px;
        box-shadow: 0 1px 2px rgba(11, 20, 26, 0.13);
        position: relative;
        word-break: break-word;
        min-width: 145px;
    }
    .wa-msg-row.mine .wa-bubble {
        background: #d9fdd3;
        border-top-right-radius: 2px;
    }
    .wa-msg-row.theirs .wa-bubble {
        background: #ffffff;
        border-top-left-radius: 2px;
    }
    .wa-bubble.wa-deleted-bubble {
        background: #f1f5f9 !important;
        border: 1px dashed #cbd5e1;
        color: #64748b;
    }
    .wa-sender-name {
        font-size: 12px;
        font-weight: 700;
        color: #075E54;
        margin-bottom: 3px;
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .wa-text {
        font-size: 13.8px;
        color: #111b21;
        white-space: pre-wrap;
        line-height: 1.45;
    }
    .wa-meta {
        font-size: 10.5px;
        color: #667781;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 4px;
        margin-top: 4px;
    }
    .wa-attachment-img {
        max-width: 260px;
        max-height: 220px;
        border-radius: 8px;
        object-fit: cover;
        display: block;
        margin-bottom: 5px;
        cursor: pointer;
        border: 1px solid rgba(0,0,0,0.08);
    }
    .wa-file-card {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 11px;
        background: rgba(0, 0, 0, 0.045);
        border-radius: 8px;
        text-decoration: none;
        color: #111b21;
        margin-bottom: 5px;
        cursor: pointer;
        border: 1px solid rgba(0,0,0,0.06);
        transition: background 0.15s;
    }
    .wa-file-card:hover {
        background: rgba(0, 0, 0, 0.085);
    }
    .wa-composer {
        background: #f0f2f5;
        padding: 8px 12px;
        border-top: 1px solid #d1d7db;
        display: flex;
        align-items: flex-end;
        gap: 8px;
        flex-shrink: 0;
    }
    .wa-composer textarea {
        resize: none;
        border-radius: 20px;
        padding: 8px 14px;
        border: 1px solid #d1d7db;
        max-height: 96px;
        font-size: 13.8px;
        line-height: 1.35;
    }
    .wa-send-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #25D366;
        color: #fff;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
        transition: background 0.15s;
    }
    .wa-send-btn:hover {
        background: #128C7E;
    }

    /* ===== ICON-ONLY BUBBLE ACTION BUTTONS ===== */
    .wa-msg-actions {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-left: 6px;
        opacity: 0.78;
        transition: opacity 0.15s ease;
    }
    .wa-bubble:hover .wa-msg-actions {
        opacity: 1;
    }
    .wa-action-btn {
        border: none;
        background: transparent;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13.5px;
        color: #54656f;
        cursor: pointer;
        transition: background 0.15s, color 0.15s;
    }
    .wa-action-btn:hover {
        background: rgba(11, 20, 26, 0.09);
        color: #075E54;
    }
    .wa-action-btn.wa-del-btn:hover {
        background: rgba(220, 38, 38, 0.12);
        color: #dc2626;
    }

    /* ===== DLP / ANTI-SCREENSHOT / ANTI-DOWNLOAD PROTECTION ===== */
    .dlp-protected {
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
        -webkit-touch-callout: none;
    }
    .dlp-protected img, .dlp-protected canvas {
        -webkit-user-drag: none;
        user-drag: none;
    }
    .dlp-blurred {
        filter: blur(22px) !important;
        transition: filter 0.12s ease;
    }
    .sv-stage {
        position: relative;
        min-height: 480px;
        max-height: 76vh;
        overflow: auto;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 18px;
    }
    .sv-watermark-layer {
        position: fixed;
        inset: 0;
        pointer-events: none;
        z-index: 30;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-around;
        overflow: hidden;
        opacity: 0.16;
    }
    .sv-watermark-item {
        transform: rotate(-28deg);
        color: #fff;
        font-weight: 700;
        font-size: 14px;
        white-space: nowrap;
        padding: 36px 28px;
        text-shadow: 0 1px 2px rgba(0,0,0,0.45);
    }
    @media print {
        .dlp-protected, #secureViewerModal, .hub-shell {
            display: none !important;
            visibility: hidden !important;
        }
    }
    @media (max-width: 991px) {
        .hub-shell {
            height: calc(100vh - 130px);
        }
        .hub-left {
            width: 100%;
            max-width: 100%;
        }
        .hub-shell.mobile-chat-open .hub-left {
            display: none;
        }
        .hub-shell:not(.mobile-chat-open) .hub-right {
            display: none;
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-2 px-md-3">
    <div class="hub-page-topbar">
        <div class="d-flex align-items-center flex-wrap gap-2">
            <h5 class="fw-bold mb-0 d-flex align-items-center gap-1">
                <i class="ri-whatsapp-fill text-success"></i> Chats
            </h5>
            <span class="badge bg-success-subtle text-success border" style="font-size:11px; font-weight:600;">
                {{ $isClient ? 'Client Project Chats' : 'Projects & Tickets Unified Inbox' }}
            </span>
        </div>
        <div class="d-none d-md-flex align-items-center gap-2">
            <span class="badge bg-light text-dark border px-2 py-1" style="font-size:11px;">
                <i class="ri-shield-check-line text-success me-1"></i> Live Unread Sync • Auto-Scroll Active
            </span>
        </div>
    </div>

    {{-- ================= WHATSAPP-STYLE FORWARDING HEADER BANNER ================= --}}
    <div id="waForwardHeaderBanner" class="alert d-none align-items-center justify-content-between p-2.5 px-3 mb-2 rounded-3 shadow-sm border-0" style="background:#075e54; color:#fff;">
        <div class="d-flex align-items-center gap-3 text-truncate">
            <div class="rounded-circle bg-white text-success d-flex align-items-center justify-content-center shadow-sm me-2" style="width:32px; height:32px; flex-shrink:0;">
                <i class="ri-share-forward-fill fs-5" style="color:#075e54;"></i>
            </div>
            <div class="text-truncate">
                <span class="fw-bold" style="font-size:13px;">Forwarding Document: <span id="waForwardDocName" class="text-warning"></span></span>
                <span class="ms-2 opacity-75 small d-none d-md-inline">— Select any conversation on the left to send!</span>
            </div>
        </div>
        <button type="button" class="btn btn-sm btn-outline-light py-0.5 px-2.5 fw-semibold" id="btnCancelForwarding" style="font-size:12px; border-radius:6px; flex-shrink:0;">
            <i class="ri-close-line me-1"></i>Cancel
        </button>
    </div>

    <div class="hub-shell {{ !empty($initialChatKey) ? 'mobile-chat-open' : '' }}" id="hubShell">
        {{-- ================= LEFT PANEL: ALL PROJECTS & TICKETS CHATS LIST ================= --}}
        <div class="hub-left">
            <div class="hub-left-header">
                <div>
                    <div class="fw-bold d-flex align-items-center gap-2" style="font-size:15px;">
                        <span>{{ $isClient ? 'My Project Chats' : 'All Chats' }}</span>
                        <span class="badge rounded-pill {{ $totalUnread > 0 ? 'bg-success' : 'bg-light text-dark' }}" id="hubTotalUnread" style="font-size:11px;">
                            {{ $totalUnread }} unread
                        </span>
                    </div>
                    <div style="font-size:11px; opacity:0.85;" id="hubTotalChannelsCount">{{ count($chatProjects) }} Active Conversation(s)</div>
                </div>
                <button type="button" class="btn btn-sm hub-header-ghost-btn rounded-circle d-inline-flex align-items-center justify-content-center" id="hubRefreshListBtn" title="Refresh Chats" style="width:32px; height:32px; padding:0;">
                    <i class="ri-refresh-line"></i>
                </button>
            </div>

            <div class="hub-search-box">
                <div class="input-group input-group-sm mb-2">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="ri-search-line"></i></span>
                    <input type="text" id="hubSearchInput" class="form-control border-start-0" placeholder="{{ $isClient ? 'Search projects...' : 'Search projects, tickets (#TKT), messages...' }}">
                </div>
                <div class="hub-filter-pills d-flex flex-wrap gap-1">
                    <button type="button" class="btn btn-success active hub-filter-btn" data-filter="all">All</button>
                    <button type="button" class="btn btn-outline-secondary hub-filter-btn" data-filter="unread">
                        Unread <span id="hubFilterUnreadCount">({{ $totalUnread }})</span>
                    </button>
                    @if(!$isClient)
                    <button type="button" class="btn btn-outline-secondary hub-filter-btn" data-filter="projects">📁 Projects</button>
                    <button type="button" class="btn btn-outline-secondary hub-filter-btn" data-filter="tickets">
                        🎫 Tickets <span id="hubFilterTicketUnread" class="badge bg-warning text-dark ms-1 d-none" style="font-size:9.5px;">0</span>
                    </button>
                    <button type="button" class="btn btn-outline-secondary hub-filter-btn" data-filter="client">🤝 Client</button>
                    @endif
                </div>
            </div>

            <div class="hub-project-list" id="hubProjectList">
                @forelse($chatProjects as $proj)
                    @php
                        $srcType = $proj['source_type'] ?? 'project';
                        $isTicketRow = $srcType === 'ticket';
                        $isClientRow = !$isTicketRow && ($proj['channel'] ?? '') === 'client';
                        $rowTypeCls = $isTicketRow ? 'is-ticket-item' : ($isClientRow ? 'is-client-item' : '');
                        $avatarCls = $isTicketRow ? 'avatar-ticket' : ($isClientRow ? 'avatar-client' : '');
                    @endphp
                    <div class="hub-project-item {{ $rowTypeCls }} {{ ($proj['chat_key'] ?? '') === $initialChatKey ? 'active' : '' }}"
                         data-chat-key="{{ $proj['chat_key'] }}"
                         data-source-type="{{ $srcType }}"
                         data-project-id="{{ $proj['id'] }}"
                         data-channel="{{ $proj['channel'] }}"
                         data-name="{{ strtolower($proj['project_name']) }}"
                         data-unread="{{ $proj['unread_count'] }}">
                        <div class="hub-proj-avatar {{ $avatarCls }}">
                            @if($isTicketRow)
                                <i class="ri-ticket-2-fill fs-5"></i>
                            @elseif($proj['logo_url'])
                                <img src="{{ $proj['logo_url'] }}" alt="{{ $proj['project_name'] }}">
                            @else
                                {{ $proj['initials'] }}
                            @endif
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex justify-content-between align-items-center gap-1">
                                <div class="fw-bold text-dark text-truncate" style="font-size:13.8px;">
                                    {{ $proj['project_name'] }}
                                </div>
                                <small class="flex-shrink-0 {{ $proj['unread_count'] > 0 ? 'text-success fw-bold' : 'text-muted' }}" style="font-size:11px;">
                                    {{ $proj['last_time_label'] }}
                                </small>
                            </div>
                            <div class="d-flex justify-content-between align-items-center gap-2 mt-1">
                                <div class="text-truncate {{ $proj['unread_count'] > 0 ? 'text-dark fw-semibold' : 'text-muted' }}" style="font-size:12px;">
                                    {{ $proj['last_message_preview'] }}
                                </div>
                                @if($proj['unread_count'] > 0)
                                    <span class="hub-unread-pill">{{ $proj['unread_count'] > 99 ? '99+' : $proj['unread_count'] }}</span>
                                @endif
                            </div>
                            <div class="d-flex align-items-center gap-1 mt-1 flex-wrap" style="font-size:10.5px;">
                                @if($isTicketRow)
                                    <span class="badge text-white" style="background:#d97706; font-size:9.5px;">🎫 Ticket • #{{ $proj['ticket_code'] }}</span>
                                    @if(!empty($proj['linked_project_name']))
                                        <span class="badge bg-light text-dark border" style="font-size:9.5px;">📁 {{ $proj['linked_project_name'] }}</span>
                                    @endif
                                    @if(in_array($proj['priority'] ?? '', ['HIGH', 'URGENT']))
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size:9px;">{{ $proj['priority'] }}</span>
                                    @endif
                                @elseif($isClientRow)
                                    <span class="badge bg-primary text-white" style="font-size:9.5px;">🤝 Project • Client Chat</span>
                                    <span class="badge {{ $proj['category_badge_class'] }}" style="font-size:9.5px;">{{ $proj['category_label'] }}</span>
                                @else
                                    <span class="badge bg-success-subtle text-success border" style="font-size:9.5px;">📁 Project • Team Group</span>
                                    <span class="badge {{ $proj['category_badge_class'] }}" style="font-size:9.5px;">{{ $proj['category_label'] }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 px-3 text-muted">
                        <i class="ri-chat-off-line fs-1 d-block mb-2 opacity-50"></i>
                        <div class="fw-semibold">No Active Chats</div>
                        <small>Once you are assigned to a project or ticket, its conversation will automatically appear here.</small>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- ================= RIGHT PANEL: ACTIVE PROJECT / TICKET CHAT AREA ================= --}}
        <div class="hub-right dlp-protected" id="hubChatPane" oncontextmenu="return false;" ondragstart="return false;">
            @if(count($chatProjects) > 0)
                <div class="wa-chat-header">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <button type="button" class="btn btn-sm hub-header-ghost-btn d-lg-none" id="hubMobileBackBtn" title="Back to Chats">
                            <i class="ri-arrow-left-line"></i>
                        </button>
                        <div class="hub-proj-avatar" id="activeProjAvatar" style="width:38px; height:38px; font-size:13.5px; border-color:rgba(255,255,255,0.4);">
                            --
                        </div>
                        <div class="min-w-0">
                            <div class="fw-bold text-truncate" id="activeProjTitle" style="font-size:14.5px;">Select a Chat</div>
                            <div class="text-truncate" id="activeProjSubtitle" style="font-size:11px; opacity:0.88;">Click any project or ticket on the left to chat</div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        <button type="button" class="btn btn-sm hub-header-solid-btn" id="hubOpenInfoBtn" data-bs-toggle="modal" data-bs-target="#hubProjectInfoModal" title="Participants & Shared Files">
                            <i class="ri-group-line me-1"></i><span class="d-none d-sm-inline">Team &amp; Files</span>
                        </button>
                        <a href="#" id="activeProjWorkspaceLink" class="btn btn-sm hub-header-solid-btn" title="Open Full Project Workspace">
                            <i class="ri-folder-open-line me-1 text-primary"></i><span id="activeWorkspaceLinkText">Workspace</span>
                        </a>
                    </div>
                </div>

                <div class="wa-messages-body" id="hubMessagesBody">
                    <div class="text-center text-muted my-auto py-5">
                        <i class="ri-whatsapp-line fs-1 text-success d-block mb-2"></i>
                        <div class="fw-semibold">Loading conversation...</div>
                    </div>
                </div>

                {{-- Floating WhatsApp Scroll-to-Bottom Button (shown when reading older messages) --}}
                <button type="button" id="waScrollBottomBtn" class="wa-scroll-bottom-btn d-none" title="Scroll to latest messages">
                    <i class="ri-arrow-down-s-line"></i>
                    <span class="wa-new-dot d-none" id="waScrollNewDot"></span>
                </button>

                {{-- Ticket Internal Recipient Selector Bar (Shown ONLY for Ticket Chats) --}}
                <div id="ticketRecipientBar" class="hub-ticket-recipient-bar d-none">
                    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width:420px;">
                        <span class="fw-semibold text-dark text-nowrap"><i class="ri-at-line text-warning"></i> Reply To:</span>
                        <select id="ticketRecipientSelect" class="form-select form-select-sm py-1" style="font-size:12px;">
                            <option value="">👥 All Assigned Ticket Team &amp; Admins</option>
                        </select>
                    </div>
                    <span class="text-muted" style="font-size:11px;">
                        <i class="ri-lock-line text-warning me-1"></i>Internal Staff Chat • Synced live with Ticket Page
                    </span>
                </div>

                {{-- File preview chip --}}
                <div id="waFilePreviewChip" class="px-3 py-1 bg-white border-top d-none align-items-center justify-content-between small">
                    <span class="text-primary fw-semibold"><i class="ri-attachment-2 me-1"></i> <span id="waFileNameText"></span></span>
                    <button type="button" class="btn btn-sm btn-link text-danger p-0" id="waClearFileBtn"><i class="ri-close-circle-fill fs-5"></i></button>
                </div>

                {{-- WhatsApp Document Share Attachment Bar (Vault Document Forwarding) --}}
                <div id="waDocumentShareBar" class="px-3 py-2 border-top border-bottom d-none align-items-center justify-content-between shadow-sm" style="background:#f0fdf4; border-color:#bbf7d0 !important;">
                    <div class="d-flex align-items-center gap-3 min-w-0">
                        <div class="rounded-circle text-white d-flex align-items-center justify-content-center shadow-sm me-2" style="width:36px; height:36px; flex-shrink:0; background-color:#075e54;">
                            <i class="ri-file-shield-2-fill fs-5"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="fw-bold text-dark text-truncate small" id="shareDocTitle">Document Title</div>
                            <small class="text-muted text-truncate d-block" style="font-size:11px;" id="shareDocMeta">Ready to send to this conversation</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-shrink-0 ms-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2 fw-semibold" id="btnCancelDocShare" style="font-size:12px;">Cancel</button>
                        <button type="button" class="btn btn-sm text-white py-1 px-3 fw-bold d-flex align-items-center gap-1 shadow-sm" id="btnSendDocToActiveChat" style="background-color:#075e54; border-color:#075e54;">
                            <i class="ri-send-plane-fill"></i> Send Document
                        </button>
                    </div>
                </div>

                <form id="waChatForm" class="wa-composer" enctype="multipart/form-data">
                    @csrf
                    <label for="waAttachmentInput" class="btn btn-light rounded-circle border d-flex align-items-center justify-content-center" style="width:42px; height:42px; cursor:pointer; flex-shrink:0;" title="Attach Image / PDF / Doc">
                        <i class="ri-attachment-2 fs-5 text-secondary"></i>
                    </label>
                    <input type="file" name="attachment" id="waAttachmentInput" class="d-none" accept=".jpg,.jpeg,.png,.gif,.webp,.svg,.mp4,.mov,.avi,.webm,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.csv,.txt,.zip,.rar,.psd,.ai">

                    <button type="button" class="btn btn-light rounded-circle border d-flex align-items-center justify-content-center" id="btnOpenVaultPicker" style="width:42px; height:42px; cursor:pointer; flex-shrink:0;" title="Share Client / Employee Document from Vault">
                        <i class="ri-folder-user-line fs-5 text-primary"></i>
                    </button>

                    <textarea name="message" id="waMessageInput" class="form-control" rows="1" placeholder="Type a message... (Enter to send)"></textarea>

                    <button type="submit" class="wa-send-btn" id="waSendBtn" title="Send Message">
                        <i class="ri-send-plane-2-fill"></i>
                    </button>
                </form>
            @else
                <div class="d-flex flex-column align-items-center justify-content-center h-100 text-center p-4">
                    <div class="bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center mb-3" style="width:82px; height:82px;">
                        <i class="ri-whatsapp-fill text-success" style="font-size:44px;"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Welcome to Chats</h5>
                    <p class="text-muted small mb-0" style="max-width:420px;">
                        You have no active project or ticket conversations yet. Once you are assigned to a project or ticket, its WhatsApp-style conversation will appear here automatically.
                    </p>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- ================= MODAL: PROJECT TEAM MEMBERS & SHARED FILES ================= --}}
<div class="modal fade" id="hubProjectInfoModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header" style="background:#075E54; color:#fff;">
                <div>
                    <h5 class="modal-title fw-bold mb-0"><i class="ri-group-line me-1"></i> <span id="infoModalProjName">Project Info</span></h5>
                    <small style="opacity:0.85;">Active Team Members &amp; Shared Files (Protected)</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body dlp-protected" oncontextmenu="return false;">
                <h6 class="fw-bold text-uppercase small text-muted mb-2">Currently Assigned Members</h6>
                <div id="infoModalMembersList" class="d-flex flex-column gap-2 mb-4"></div>

                <h6 class="fw-bold text-uppercase small text-muted mb-2">Shared Files in This Chat</h6>
                <div id="infoModalFilesList" class="d-flex flex-column gap-2"></div>
            </div>
        </div>
    </div>
</div>

{{-- ================= MODAL: IN-APP DOCUMENT / IMAGE / PDF VIEWER ================= --}}
<div class="modal fade" id="secureViewerModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px; overflow:hidden; background:#ffffff;">
            <div class="modal-header bg-white border-bottom py-2.5 px-4">
                <div class="d-flex align-items-center gap-2.5 min-w-0">
                    <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center shadow-sm" style="width:38px; height:38px; flex-shrink:0;">
                        <i class="ri-file-text-fill fs-5" id="svFileIcon"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="fw-bold text-dark text-truncate" id="svFileName" style="font-size:15px;">Document Viewer</div>
                        <div class="small text-muted" id="svFileMeta" style="font-size:11.5px;">Click Download to save this file</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 ms-auto">
                    <a id="svDownloadBtn" href="#" class="btn btn-sm btn-primary py-1 px-3 fw-semibold shadow-sm d-inline-flex align-items-center gap-1" download>
                        <i class="ri-download-2-line"></i> Download
                    </a>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            <div class="modal-body p-0 position-relative" style="background:#f8fafc;">
                <div id="svStage" class="sv-stage"></div>
            </div>
        </div>
    </div>
</div>

{{-- ================= MODAL: WHATSAPP MESSAGE INFO (DELIVERED & READ TIMINGS) ================= --}}
<div class="modal fade" id="msgInfoModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header" style="background:#075E54; color:#fff;">
                <h5 class="modal-title fw-bold mb-0"><i class="ri-information-line me-1"></i> Message Info</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="msgInfoBody">
                <div class="text-center py-4 text-muted">Loading timings...</div>
            </div>
        </div>
    </div>
</div>

{{-- ================= MODAL: FORWARD CLIENT MESSAGE TO EMPLOYEE TEAM GROUP ================= --}}
<div class="modal fade" id="forwardMsgModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:#1e3a8a; color:#fff;">
                <h5 class="modal-title fw-bold mb-0"><i class="ri-share-forward-line me-1"></i> Forward to Employee Team Group</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-2">
                    Forward this <strong>Client Chat</strong> message directly into this project's <strong>Assigned Employee Team Group</strong> so developers/designers can act on it without seeing the private Client Chat.
                </p>
                <div class="p-2 px-3 bg-light rounded border small mb-3" id="forwardMsgPreview"></div>
                <label class="form-label small fw-semibold">Optional Internal Note for Team</label>
                <textarea id="forwardNoteInput" class="form-control form-control-sm" rows="2" placeholder="e.g., Team, please prioritize this client feedback today..."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary btn-sm" id="confirmForwardBtn">
                    <i class="ri-share-forward-fill me-1"></i> Forward to Team Group
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ================= MODAL: DELETE MESSAGE (DELETE FOR ME / DELETE FOR EVERYONE) ================= --}}
<div class="modal fade" id="deleteMsgModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title fw-bold mb-0"><i class="ri-delete-bin-line text-danger me-1"></i> Delete message?</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-3" id="deleteMsgHint">Choose how you want to remove this message.</p>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-danger btn-sm d-none" id="btnDeleteForEveryone">
                        <i class="ri-delete-bin-2-line me-1"></i> Delete for Everyone
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-sm" id="btnDeleteForMe">
                        <i class="ri-eye-off-line me-1"></i> Delete for Me
                    </button>
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- ================= MODAL: CLIENT DOCUMENTS VAULT PICKER ================= --}}
<div class="modal fade" id="modalVaultPicker" tabindex="-1" aria-labelledby="modalVaultPickerLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px; overflow:hidden;">
            <div class="modal-header bg-primary text-white py-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-white text-primary d-flex align-items-center justify-content-center shadow-sm" style="width:36px; height:36px;">
                        <i class="ri-folder-user-fill fs-4"></i>
                    </div>
                    <div>
                        <h6 class="modal-title fw-bold text-white mb-0" id="modalVaultPickerLabel">Select Document from Vault</h6>
                        <small class="text-white-50" style="font-size:11.5px;">Choose any client or employee document to share into this chat</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <div class="input-group mb-3 shadow-sm bg-white rounded-3">
                    <span class="input-group-text bg-white border-end-0 text-muted ps-3">
                        <i class="ri-search-line"></i>
                    </span>
                    <input type="text" id="vaultSearchInput" class="form-control border-start-0 py-2" placeholder="Search by document title, client name, or document type...">
                </div>

                <div id="vaultLoadingSpinner" class="text-center py-4 d-none">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="text-muted small mt-2">Loading documents from vault...</div>
                </div>

                <div id="vaultEmptyState" class="text-center py-4 d-none">
                    <i class="ri-file-search-line display-4 text-muted d-block mb-2 opacity-50"></i>
                    <h6 class="text-dark fw-bold mb-1">No Documents Found</h6>
                    <small class="text-muted">No client documents match your search query.</small>
                </div>

                <div id="vaultTableWrapper" class="table-responsive bg-white rounded-3 border" style="max-height:360px; overflow-y:auto;">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th>Document</th>
                                <th>Client</th>
                                <th>Category</th>
                                <th>Uploaded</th>
                                <th class="text-end" style="width:130px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="vaultTableBody">
                            <!-- Injected dynamically via JS -->
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <label class="form-label small fw-bold text-dark">
                        <i class="ri-edit-line text-primary me-1"></i> Optional Note to send with document:
                    </label>
                    <input type="text" id="vaultPickerNote" class="form-control form-control-sm" placeholder="e.g. Please check this client document...">
                </div>
            </div>
            <div class="modal-footer bg-white px-4 py-2.5 border-top">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
if (typeof pdfjsLib !== 'undefined') {
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
}

$(document).ready(function () {
    let projectsData = @json($chatProjects);
    let activeChatKey = @json($initialChatKey ?? '');
    let activeSourceType = 'project';
    let activeProjectId = 0;
    let activeChannel = 'team';
    const currentAuthId = @json((int)($authUser->id ?? 0));
    let lastMsgId = 0;
    let renderedMsgIds = new Set();
    let lastDateDivider = '';
    let activeSharedFiles = [];
    let currentFilter = 'all';
    let isLoadingMessages = false;
    let pendingDeleteMsgId = null;
    let pendingForwardMsgId = null;
    let lastPopulatedTicketKey = '';
    let pendingShareDoc = null;

    function escapeHtml(str) {
        return String(str || '').replace(/[&<>"']/g, function (m) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[m];
        });
    }

    function getChatByKey(key) {
        return projectsData.find(p => String(p.chat_key) === String(key)) || null;
    }

    function renderShareDocUi() {
        if (!pendingShareDoc) {
            $('#waForwardHeaderBanner').addClass('d-none').removeClass('d-flex');
            $('#waDocumentShareBar').addClass('d-none').removeClass('d-flex');
            return;
        }

        // 1. Show Top Forwarding Banner
        $('#waForwardHeaderBanner').removeClass('d-none').addClass('d-flex');
        $('#waForwardDocName').text((pendingShareDoc.title || 'Document') + (pendingShareDoc.fileName ? ' (' + pendingShareDoc.fileName + ')' : ''));

        // 2. Share Bar above chat composer
        if (activeProjectId > 0) {
            const currChat = getChatByKey(activeChatKey);
            const chatName = currChat ? (currChat.project_name || currChat.name || 'Current Chat') : 'Current Chat';
            const isTicket = activeSourceType === 'ticket';

            $('#waDocumentShareBar').removeClass('d-none').addClass('d-flex');
            $('#shareDocTitle').text((pendingShareDoc.title || 'Document') + (pendingShareDoc.type ? ' • ' + pendingShareDoc.type : ''));

            if (isTicket) {
                $('#shareDocMeta').html('<span class="text-warning fw-semibold"><i class="ri-alert-line"></i> Please click a Project chat on the left (Ticket chats do not support vault sharing)</span>');
                $('#btnSendDocToActiveChat').prop('disabled', true);
            } else {
                const chanLabel = activeChannel === 'client' ? 'Client Chat' : 'Team Chat';
                $('#shareDocMeta').html(`<span class="text-success fw-semibold"><i class="ri-check-line"></i> Ready to send to:</span> <strong>${escapeHtml(chatName)}</strong> <span class="badge bg-secondary-subtle text-dark border ms-1">${escapeHtml(chanLabel)}</span>`);
                $('#btnSendDocToActiveChat').prop('disabled', false);
            }
        } else {
            $('#waDocumentShareBar').addClass('d-none').removeClass('d-flex');
        }
    }

    function cancelDocShare() {
        pendingShareDoc = null;
        try {
            sessionStorage.removeItem('pending_share_doc');
        } catch(e) {}
        if (window.history && window.history.replaceState) {
            const url = new URL(window.location.href);
            if (url.searchParams.has('share_doc_id')) {
                url.searchParams.delete('share_doc_id');
                window.history.replaceState({}, '', url.toString());
            }
        }
        renderShareDocUi();
    }

    function sendPendingShareDoc(optionalNote) {
        if (!pendingShareDoc) return;
        if (!activeProjectId || activeSourceType === 'ticket') {
            Swal.fire('Select Project Chat', 'Please select a Project Team or Client chat from the left panel to share this document.', 'info');
            return;
        }

        const docId = pendingShareDoc.id;
        const channelToSend = activeChannel === 'client' ? 'client' : 'team';
        const noteToSend = optionalNote !== undefined ? optionalNote : ($('#waMessageInput').val().trim() || '');

        const $sendBtn = $('#btnSendDocToActiveChat');
        $sendBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Sending...');

        $.ajax({
            url: `/clients/documents/${docId}/share-to-chat`,
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                project_id: activeProjectId,
                channel: channelToSend,
                note: noteToSend
            },
            success: function (res) {
                $sendBtn.prop('disabled', false).html('<i class="ri-send-plane-fill"></i> Send Document');
                $('#waMessageInput').val('');
                const docTitle = pendingShareDoc.title;
                cancelDocShare();
                fetchActiveProjectMessages(true);
                pollProjectsSummary();
                Swal.fire({
                    icon: 'success',
                    title: 'Document Sent!',
                    text: res.message || `Document '${docTitle}' shared to chat successfully!`,
                    timer: 2500,
                    showConfirmButton: false
                });
            },
            error: function (xhr) {
                $sendBtn.prop('disabled', false).html('<i class="ri-send-plane-fill"></i> Send Document');
                const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to share document.';
                Swal.fire('Error', msg, 'error');
            }
        });
    }

    function sortProjectsByRecent() {
        projectsData.sort((a, b) => {
            const aHas = a.has_messages ? 1 : 0;
            const bHas = b.has_messages ? 1 : 0;
            if (aHas !== bHas) return bHas - aHas;
            const aTs = Number(a.last_activity_ts || 0);
            const bTs = Number(b.last_activity_ts || 0);
            if (aTs !== bTs) return bTs - aTs;
            const aMsgId = Number(a.last_message_id || 0);
            const bMsgId = Number(b.last_message_id || 0);
            if (aMsgId !== bMsgId) return bMsgId - aMsgId;
            return Number(b.id) - Number(a.id);
        });
    }

    function bumpProjectToTop(chatKey, msg) {
        const proj = getChatByKey(chatKey);
        if (!proj || !msg) return;
        const senderFirst = msg.is_mine
            ? 'You'
            : String(msg.sender_name || 'Team').trim().split(/\s+/)[0];
        const toTag = msg.recipient_name
            ? (' → @' + String(msg.recipient_name).trim().split(/\s+/)[0])
            : '';
        let preview = senderFirst + toTag + ': Attachment';
        if (msg.deleted_for_everyone) {
            preview = '🚫 Message deleted';
        } else if (msg.message) {
            const clean = String(msg.message).replace(/\s+/g, ' ').trim();
            preview = (msg.forwarded_from_channel === 'client' ? '↪ ' : '') + senderFirst + toTag + ': ' + (clean.length > 46 ? clean.substring(0, 46) + '...' : clean);
        } else if (msg.attachment_name) {
            const fname = String(msg.attachment_name);
            preview = senderFirst + toTag + ': 📎 ' + (fname.length > 38 ? fname.substring(0, 38) + '...' : fname);
        }

        proj.has_messages = true;
        proj.last_message_id = Math.max(Number(proj.last_message_id || 0), Number(msg.id || 0));
        proj.last_activity_ts = Math.floor(Date.now() / 1000);
        proj.last_time_label = msg.time_label || 'Just now';
        proj.last_message_preview = preview;

        sortProjectsByRecent();
        renderProjectList();
    }

    function fitChatShellToViewport() {
        const shell = document.getElementById('hubShell');
        if (!shell) return;
        const rect = shell.getBoundingClientRect();
        const footerEl = document.querySelector('footer, .footer');
        const footerH = footerEl ? footerEl.getBoundingClientRect().height : 44;
        const available = Math.floor(window.innerHeight - rect.top - footerH - 12);
        const clamped = Math.max(360, available);
        shell.style.height = clamped + 'px';
        shell.style.maxHeight = clamped + 'px';
    }

    function isUserNearBottom(threshold = 95) {
        const el = document.getElementById('hubMessagesBody');
        if (!el) return true;
        return (el.scrollHeight - el.scrollTop - el.clientHeight) <= threshold;
    }

    function updateScrollBottomButton() {
        const $btn = $('#waScrollBottomBtn');
        if (!$btn.length) return;
        if (isUserNearBottom(110)) {
            $btn.addClass('d-none');
            $('#waScrollNewDot').addClass('d-none');
        } else {
            $btn.removeClass('d-none');
        }
    }

    function scrollChatToBottom(smooth = false) {
        const el = document.getElementById('hubMessagesBody');
        if (!el) return;
        const doScroll = function () {
            if (smooth && typeof el.scrollTo === 'function') {
                el.scrollTo({ top: el.scrollHeight, behavior: 'smooth' });
            } else {
                el.scrollTop = el.scrollHeight;
            }
            updateScrollBottomButton();
        };
        doScroll();
        requestAnimationFrame(doScroll);
        setTimeout(doScroll, 80);
    }

    $('#hubMessagesBody').on('scroll', updateScrollBottomButton);

    $('#waScrollBottomBtn').on('click', function () {
        $('#waScrollNewDot').addClass('d-none');
        scrollChatToBottom(true);
    });

    fitChatShellToViewport();
    $(window).on('resize orientationchange', fitChatShellToViewport);
    setTimeout(fitChatShellToViewport, 200);

    function buildTickHtml(tickStatus) {
        if (tickStatus === 'read') {
            return '<span class="wa-tick" title="Read"><i class="ri-check-double-line" style="color:#53bdeb; font-size:14px;"></i></span>';
        }
        if (tickStatus === 'delivered') {
            return '<span class="wa-tick" title="Delivered"><i class="ri-check-double-line" style="color:#667781; font-size:14px;"></i></span>';
        }
        return '<span class="wa-tick" title="Sent"><i class="ri-check-line" style="color:#667781; font-size:14px;"></i></span>';
    }

    function buildBubbleInnerHtml(msg) {
        const isTicketMsg = (msg.source_type === 'ticket') || (activeSourceType === 'ticket');

        if (msg.deleted_for_everyone) {
            return `
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div class="small fst-italic text-muted">
                        <i class="ri-forbid-line me-1"></i>${escapeHtml(msg.deleted_label || 'This message was deleted')}
                    </div>
                </div>
                <div class="wa-meta">
                    <span>${escapeHtml(msg.time_label)}</span>
                    <span class="wa-msg-actions">
                        <button type="button" class="wa-action-btn wa-del-btn" data-id="${msg.id}" data-can-everyone="0" data-has-file="0" title="Remove from my view">
                            <i class="ri-delete-bin-line"></i>
                        </button>
                    </span>
                </div>`;
        }

        const recipientPill = (isTicketMsg && msg.recipient_name)
            ? `<span class="badge bg-warning-subtle text-dark border border-warning-subtle" style="font-size:9.5px;">@${escapeHtml(msg.recipient_name)}</span>`
            : '';

        let senderHeader = '';
        if (!msg.is_mine) {
            senderHeader = `<div class="wa-sender-name">
                <span>${escapeHtml(msg.sender_name)}</span>
                <span class="badge bg-light text-dark border" style="font-size:9.5px;">${escapeHtml(msg.sender_role)}</span>
                ${recipientPill}
                ${msg.is_former_member ? '<span class="badge bg-secondary" style="font-size:9.5px;">Unassigned</span>' : ''}
            </div>`;
        } else if (recipientPill) {
            senderHeader = `<div class="wa-sender-name justify-content-end">
                <span class="text-muted fw-normal" style="font-size:10.5px;">Sent to</span>
                ${recipientPill}
            </div>`;
        }

        let attachHtml = '';
        if (msg.attachment_url) {
            if (isTicketMsg) {
                if (msg.is_image) {
                    attachHtml = `<img src="${escapeHtml(msg.attachment_url)}" class="wa-attachment-img open-ticket-img-viewer" data-url="${escapeHtml(msg.attachment_url)}" data-name="${escapeHtml(msg.attachment_name || 'Ticket Image')}" alt="Ticket Attachment" draggable="false">`;
                } else {
                    const iconCls = msg.attachment_ext === 'pdf'
                        ? 'ri-file-pdf-2-fill text-danger'
                        : (['doc', 'docx'].includes(msg.attachment_ext) ? 'ri-file-word-2-fill text-primary' : 'ri-file-text-fill text-secondary');
                    attachHtml = `
                        <a href="${escapeHtml(msg.attachment_download_url || msg.attachment_url)}" target="_blank" class="wa-file-card">
                            <i class="${iconCls} fs-4"></i>
                            <div class="min-w-0 flex-grow-1">
                                <div class="fw-semibold small text-truncate" style="max-width:200px;">${escapeHtml(msg.attachment_name || 'Attachment')}</div>
                                <div class="text-muted" style="font-size:10.5px;">Ticket attachment • Click to open</div>
                            </div>
                            <i class="ri-download-2-line text-warning"></i>
                        </a>`;
                }
            } else {
                if (msg.is_image) {
                    attachHtml = `<img src="${msg.attachment_url}" class="wa-attachment-img open-secure-viewer" data-msg-id="${msg.id}" alt="Shared Image" draggable="false">`;
                } else {
                    const iconCls = msg.attachment_ext === 'pdf'
                        ? 'ri-file-pdf-2-fill text-danger'
                        : (['doc', 'docx'].includes(msg.attachment_ext) ? 'ri-file-word-2-fill text-primary' : 'ri-file-text-fill text-secondary');
                    attachHtml = `
                        <div class="wa-file-card open-secure-viewer" data-msg-id="${msg.id}">
                            <i class="${iconCls} fs-4"></i>
                            <div class="min-w-0 flex-grow-1">
                                <div class="fw-semibold small text-truncate" style="max-width:200px;">${escapeHtml(msg.attachment_name || 'Document')}</div>
                                <div class="text-muted" style="font-size:10.5px;">Click to view securely in-app</div>
                            </div>
                            <i class="ri-eye-line text-success"></i>
                        </div>`;
                }
            }
        }

        const forwardedTag = msg.forwarded_from_channel === 'client'
            ? `<div class="small fst-italic text-primary mb-1" style="font-size:11px; border-left:3px solid #2563eb; padding-left:6px; background:rgba(37,99,235,0.07); border-radius:4px;">
                    <i class="ri-share-forward-fill me-1"></i>Forwarded from Client Chat ${msg.forwarded_original_sender ? '(by ' + escapeHtml(msg.forwarded_original_sender) + ')' : ''}
               </div>`
            : '';

        const textHtml = msg.message ? `<div class="wa-text">${escapeHtml(msg.message)}</div>` : '';
        const tickHtml = msg.is_mine ? buildTickHtml(msg.tick_status) : '';
        const activeChatObj = getChatByKey(activeChatKey);

        let actionsHtml = '';
        if (!isTicketMsg) {
            const forwardBtnHtml = (msg.can_forward && activeChatObj && activeChatObj.can_forward)
                ? `<button type="button" class="wa-action-btn wa-forward-btn" data-id="${msg.id}" data-preview="${escapeHtml(msg.message || msg.attachment_name || 'Shared attachment')}" title="Forward to Employee Team Group">
                        <i class="ri-share-forward-line text-primary"></i>
                   </button>`
                : '';
            actionsHtml = `
                <span class="wa-msg-actions">
                    ${forwardBtnHtml}
                    <button type="button" class="wa-action-btn wa-info-btn" data-id="${msg.id}" title="Message Info (Delivered &amp; Read Timings)">
                        <i class="ri-information-line"></i>
                    </button>
                    <button type="button" class="wa-action-btn wa-del-btn" data-id="${msg.id}" data-can-everyone="${msg.can_delete_for_everyone ? 1 : 0}" data-has-file="${msg.attachment_url ? 1 : 0}" title="Delete Message">
                        <i class="ri-delete-bin-line"></i>
                    </button>
                </span>`;
        }

        return `
            ${senderHeader}
            ${forwardedTag}
            ${attachHtml}
            ${textHtml}
            <div class="wa-meta">
                <span>${escapeHtml(msg.time_label)}</span>
                ${tickHtml}
                ${actionsHtml}
            </div>`;
    }

    function appendChatMessage(msg, shouldScroll = true) {
        if (renderedMsgIds.has(Number(msg.id))) return;
        renderedMsgIds.add(Number(msg.id));
        if (Number(msg.id) > lastMsgId) lastMsgId = Number(msg.id);

        if (msg.attachment_url && !msg.deleted_for_everyone) {
            activeSharedFiles.push(msg);
        }

        const $body = $('#hubMessagesBody');
        $body.find('.hub-empty-msg-state').remove();

        if (msg.date_label && msg.date_label !== lastDateDivider) {
            lastDateDivider = msg.date_label;
            $body.append(`<div class="wa-date-divider">${escapeHtml(msg.date_label)}</div>`);
        }

        const rowCls = msg.is_mine ? 'mine' : 'theirs';
        const delCls = msg.deleted_for_everyone ? 'wa-deleted-bubble' : '';
        const rowHtml = `
            <div class="wa-msg-row ${rowCls}" data-msg-id="${msg.id}">
                <div class="wa-bubble ${delCls}">
                    ${buildBubbleInnerHtml(msg)}
                </div>
            </div>`;
        $body.append(rowHtml);

        if (shouldScroll) {
            scrollChatToBottom();
        }
    }

    function renderProjectList() {
        sortProjectsByRecent();
        const q = ($('#hubSearchInput').val() || '').trim().toLowerCase();
        const $list = $('#hubProjectList');
        let totalUnread = 0;
        let ticketUnread = 0;

        projectsData.forEach(p => {
            const u = Number(p.unread_count || 0);
            totalUnread += u;
            if ((p.source_type || 'project') === 'ticket') {
                ticketUnread += u;
            }
        });

        $('#hubTotalUnread')
            .text(totalUnread + ' unread')
            .toggleClass('bg-success', totalUnread > 0)
            .toggleClass('bg-light text-dark', totalUnread === 0);
        $('#hubFilterUnreadCount').text('(' + totalUnread + ')');
        $('#hubTotalChannelsCount').text(projectsData.length + ' Active Conversation(s)');

        const $tktUnreadPill = $('#hubFilterTicketUnread');
        if ($tktUnreadPill.length) {
            if (ticketUnread > 0) {
                $tktUnreadPill.text(ticketUnread > 99 ? '99+' : ticketUnread).removeClass('d-none');
            } else {
                $tktUnreadPill.text('0').addClass('d-none');
            }
        }

        // Keep global sidebar unread badge in instant sync too
        if (typeof window.updateSidebarChatBadge === 'function') {
            window.updateSidebarChatBadge(totalUnread);
        } else {
            const sidebarBadge = document.getElementById('sidebarChatUnreadBadge');
            if (sidebarBadge) {
                if (totalUnread > 0) {
                    sidebarBadge.textContent = totalUnread > 99 ? '99+' : String(totalUnread);
                    sidebarBadge.classList.remove('d-none');
                } else {
                    sidebarBadge.textContent = '0';
                    sidebarBadge.classList.add('d-none');
                }
            }
        }

        const filtered = projectsData.filter(p => {
            const src = p.source_type || 'project';
            const haystack = [
                p.project_name,
                p.ticket_code,
                p.linked_project_name,
                p.client_name,
                p.channel_label,
                p.last_message_preview
            ].filter(Boolean).join(' ').toLowerCase();

            const nameMatch = !q || haystack.indexOf(q) !== -1;
            let filterMatch = true;
            if (currentFilter === 'unread') filterMatch = Number(p.unread_count || 0) > 0;
            else if (currentFilter === 'projects') filterMatch = src === 'project';
            else if (currentFilter === 'tickets') filterMatch = src === 'ticket';
            else if (currentFilter === 'client') filterMatch = src === 'project' && p.channel === 'client';
            return nameMatch && filterMatch;
        });

        if (!filtered.length) {
            $list.html(`<div class="text-center py-5 px-3 text-muted small">
                <i class="ri-search-eye-line fs-3 d-block mb-1 opacity-50"></i>
                No matching chats found.
            </div>`);
            return;
        }

        let html = '';
        filtered.forEach(proj => {
            const src = proj.source_type || 'project';
            const isTicket = src === 'ticket';
            const isClientCh = !isTicket && proj.channel === 'client';
            const isActive = String(proj.chat_key) === String(activeChatKey);
            const unread = Number(proj.unread_count || 0);
            const rowTypeCls = isTicket ? 'is-ticket-item' : (isClientCh ? 'is-client-item' : '');
            const avatarCls = isTicket ? 'avatar-ticket' : (isClientCh ? 'avatar-client' : '');

            let avatarInner = '';
            if (isTicket) {
                avatarInner = '<i class="ri-ticket-2-fill fs-5"></i>';
            } else if (proj.logo_url) {
                avatarInner = `<img src="${escapeHtml(proj.logo_url)}" alt="${escapeHtml(proj.project_name)}">`;
            } else {
                avatarInner = escapeHtml(proj.initials || 'P');
            }

            let badgesHtml = '';
            if (isTicket) {
                badgesHtml += `<span class="badge text-white" style="background:#d97706; font-size:9.5px;">🎫 Ticket • #${escapeHtml(proj.ticket_code || proj.id)}</span>`;
                if (proj.linked_project_name) {
                    badgesHtml += `<span class="badge bg-light text-dark border" style="font-size:9.5px;">📁 ${escapeHtml(proj.linked_project_name)}</span>`;
                }
                if (proj.priority === 'HIGH' || proj.priority === 'URGENT') {
                    badgesHtml += `<span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size:9px;">${escapeHtml(proj.priority)}</span>`;
                }
            } else if (isClientCh) {
                badgesHtml += '<span class="badge bg-primary text-white" style="font-size:9.5px;">🤝 Project • Client Chat</span>';
                badgesHtml += `<span class="badge ${escapeHtml(proj.category_badge_class || 'bg-secondary')}" style="font-size:9.5px;">${escapeHtml(proj.category_label || '')}</span>`;
            } else {
                badgesHtml += '<span class="badge bg-success-subtle text-success border" style="font-size:9.5px;">📁 Project • Team Group</span>';
                badgesHtml += `<span class="badge ${escapeHtml(proj.category_badge_class || 'bg-secondary')}" style="font-size:9.5px;">${escapeHtml(proj.category_label || '')}</span>`;
            }

            html += `
                <div class="hub-project-item ${rowTypeCls} ${isActive ? 'active' : ''}" data-chat-key="${escapeHtml(proj.chat_key)}" data-source-type="${src}" data-project-id="${proj.id}" data-channel="${escapeHtml(proj.channel)}">
                    <div class="hub-proj-avatar ${avatarCls}">${avatarInner}</div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="d-flex justify-content-between align-items-center gap-1">
                            <div class="fw-bold text-dark text-truncate" style="font-size:13.8px;">${escapeHtml(proj.project_name)}</div>
                            <small class="flex-shrink-0 ${unread > 0 ? 'text-success fw-bold' : 'text-muted'}" style="font-size:11px;">${escapeHtml(proj.last_time_label || '')}</small>
                        </div>
                        <div class="d-flex justify-content-between align-items-center gap-2 mt-1">
                            <div class="text-truncate ${unread > 0 ? 'text-dark fw-semibold' : 'text-muted'}" style="font-size:12px;">
                                ${escapeHtml(proj.last_message_preview || '')}
                            </div>
                            ${unread > 0 ? `<span class="hub-unread-pill">${unread > 99 ? '99+' : unread}</span>` : ''}
                        </div>
                        <div class="d-flex align-items-center gap-1 mt-1 flex-wrap" style="font-size:10.5px;">
                            ${badgesHtml}
                        </div>
                    </div>
                </div>`;
        });

        $list.html(html);
    }

    function populateTicketRecipients(proj) {
        const $sel = $('#ticketRecipientSelect');
        if (!$sel.length) return;
        const prevVal = (lastPopulatedTicketKey === String(proj.chat_key)) ? $sel.val() : '';
        lastPopulatedTicketKey = String(proj.chat_key);

        let opts = '<option value="">👥 All Assigned Ticket Team &amp; Admins</option>';
        (proj.members || []).forEach(m => {
            if (Number(m.id) === currentAuthId) return;
            opts += `<option value="${m.id}">@${escapeHtml(m.name)} (${escapeHtml(m.role || 'Staff')})</option>`;
        });
        $sel.html(opts);
        if (prevVal && $sel.find(`option[value="${prevVal}"]`).length) {
            $sel.val(prevVal);
        }
    }

    function updateActiveHeader(proj) {
        if (!proj) return;
        const isTicket = (proj.source_type || 'project') === 'ticket';
        const isClientCh = !isTicket && proj.channel === 'client';

        const $avatar = $('#activeProjAvatar');
        $avatar.removeClass('avatar-ticket avatar-client');

        if (isTicket) {
            $avatar.addClass('avatar-ticket').html('<i class="ri-ticket-2-fill fs-5"></i>');
            $('#activeProjTitle').text(`🎫 #${proj.ticket_code || proj.id} — ${proj.project_name}`);
            $('.wa-chat-header').css('background', '#9a3412');
            const metaBits = [];
            if (proj.linked_project_name) metaBits.push('📁 ' + proj.linked_project_name);
            if (proj.priority) metaBits.push('Priority: ' + proj.priority);
            if (proj.ticket_status) metaBits.push('Status: ' + proj.ticket_status);
            metaBits.push((proj.members_count || 0) + ' staff member(s)');
            $('#activeProjSubtitle').text(metaBits.join(' • '));
            $('#waMessageInput').attr('placeholder', 'Reply to this ticket internal team chat... (Enter to send)');
            $('#activeWorkspaceLinkText').text('Open Ticket');
            $('#activeProjWorkspaceLink').attr('href', proj.workspace_url || `/ticket/${proj.id}`).attr('title', 'Open Full Ticket Details');
            $('#ticketRecipientBar').removeClass('d-none');
            populateTicketRecipients(proj);
        } else {
            const avatarHtml = proj.logo_url
                ? `<img src="${escapeHtml(proj.logo_url)}" alt="${escapeHtml(proj.project_name)}">`
                : escapeHtml(proj.initials || 'P');
            if (isClientCh) $avatar.addClass('avatar-client');
            $avatar.html(avatarHtml);
            $('#activeProjTitle').text(proj.project_name + (isClientCh ? ' — 🤝 Project Client Chat' : ' — 📁 Project Team Group'));
            $('.wa-chat-header').css('background', isClientCh ? '#1e3a8a' : '#075E54');
            if (isClientCh) {
                $('#activeProjSubtitle').text('Client: ' + (proj.client_name || 'Client') + ' • Admin & Client-Chat Authorized Staff Only');
                $('#waMessageInput').attr('placeholder', 'Message Client directly... (Authorized staff can forward messages to Team Group)');
            } else {
                const memberNames = (proj.members || []).slice(0, 4).map(m => m.name.split(' ')[0]).join(', ');
                const extra = (proj.members || []).length > 4 ? ` +${proj.members.length - 4} more` : '';
                $('#activeProjSubtitle').text((proj.members_count || 0) + ' active member(s)' + (memberNames ? ' • ' + memberNames + extra : ''));
                $('#waMessageInput').attr('placeholder', 'Type a message to this project team... (Enter to send)');
            }
            $('#activeWorkspaceLinkText').text('Workspace');
            $('#activeProjWorkspaceLink').attr('href', proj.workspace_url || `/projects/${proj.id}/workspace`).attr('title', 'Open Full Project Workspace');
            $('#ticketRecipientBar').addClass('d-none');
        }
    }

    function selectChatChannel(chatKey) {
        const proj = getChatByKey(chatKey);
        if (!proj) return;

        activeChatKey = String(proj.chat_key);
        activeSourceType = (proj.source_type || 'project') === 'ticket' ? 'ticket' : 'project';
        activeProjectId = Number(proj.id);
        activeChannel = activeSourceType === 'ticket' ? 'ticket_internal' : (proj.channel === 'client' ? 'client' : 'team');
        lastMsgId = 0;
        renderedMsgIds = new Set();
        lastDateDivider = '';
        activeSharedFiles = [];

        proj.unread_count = 0;
        renderProjectList();
        updateActiveHeader(proj);
        renderShareDocUi();

        if (window.history && window.history.replaceState) {
            const url = new URL(window.location.href);
            if (activeSourceType === 'ticket') {
                url.searchParams.delete('project_id');
                url.searchParams.delete('channel');
                url.searchParams.set('ticket_id', activeProjectId);
            } else {
                url.searchParams.delete('ticket_id');
                url.searchParams.set('project_id', activeProjectId);
                url.searchParams.set('channel', activeChannel);
            }
            window.history.replaceState({}, '', url.toString());
        }

        $('#hubShell').addClass('mobile-chat-open');
        $('#hubMessagesBody').html(`
            <div class="text-center text-muted my-auto py-5">
                <div class="spinner-border text-success spinner-border-sm mb-2"></div>
                <div class="small">Loading <strong>${escapeHtml(proj.channel_label)}</strong> — <strong>${escapeHtml(proj.project_name)}</strong>...</div>
            </div>
        `);

        fetchActiveProjectMessages(true);
    }

    function fetchActiveProjectMessages(isInitialLoad = false) {
        if (!activeProjectId || isLoadingMessages) return;
        isLoadingMessages = true;

        const targetKey = activeChatKey;
        const targetSource = activeSourceType;
        const targetPid = activeProjectId;
        const targetChannel = activeChannel;
        const afterParam = isInitialLoad ? 0 : lastMsgId;

        const fetchUrl = targetSource === 'ticket'
            ? `/chats/tickets/${targetPid}/messages`
            : `/projects/${targetPid}/chat/messages`;
        const fetchParams = targetSource === 'ticket'
            ? { after_id: afterParam }
            : { after_id: afterParam, channel: targetChannel };

        $.get(fetchUrl, fetchParams, function (res) {
            if (String(targetKey) !== String(activeChatKey)) return;
            if (!res || !res.success) return;

            if (isInitialLoad) {
                $('#hubMessagesBody').empty();
                if (!res.messages || !res.messages.length) {
                    const emptyTitle = targetSource === 'ticket'
                        ? 'No internal ticket messages yet'
                        : `No messages in this ${targetChannel === 'client' ? 'Client Chat' : 'Team Group'} yet`;
                    const emptyHint = targetSource === 'ticket'
                        ? 'Send a quick update or reply below — it syncs live with the Ticket page and notifies the assigned team.'
                        : 'Start the conversation below — authorized participants will be notified immediately.';
                    $('#hubMessagesBody').html(`
                        <div class="hub-empty-msg-state text-center text-muted my-auto py-5">
                            <i class="${targetSource === 'ticket' ? 'ri-ticket-2-line text-warning' : 'ri-chat-smile-2-line text-success'} fs-1 d-block mb-2 opacity-75"></i>
                            <div class="fw-semibold">${emptyTitle}</div>
                            <small>${emptyHint}</small>
                        </div>
                    `);
                }
            }

            if (res.messages && res.messages.length) {
                const wasNearBottom = isInitialLoad || isUserNearBottom(120);
                res.messages.forEach(m => appendChatMessage(m, false));

                const newestMsg = res.messages[res.messages.length - 1];
                if (wasNearBottom || (newestMsg && newestMsg.is_mine)) {
                    scrollChatToBottom(!isInitialLoad);
                    $('#hubMessagesBody img').off('load.autoscroll').one('load.autoscroll', function () {
                        scrollChatToBottom(false);
                    });
                } else {
                    $('#waScrollBottomBtn').removeClass('d-none');
                    $('#waScrollNewDot').removeClass('d-none');
                }

                if (!isInitialLoad) {
                    bumpProjectToTop(targetKey, newestMsg);
                }
            } else if (isInitialLoad) {
                scrollChatToBottom(false);
            }

            if (res.tick_updates) {
                Object.keys(res.tick_updates).forEach(mid => {
                    const $row = $(`.wa-msg-row[data-msg-id="${mid}"]`);
                    if ($row.length) {
                        $row.find('.wa-tick').replaceWith(buildTickHtml(res.tick_updates[mid]));
                    }
                });
            }

            if (res.deleted_updates) {
                Object.keys(res.deleted_updates).forEach(mid => {
                    const $row = $(`.wa-msg-row[data-msg-id="${mid}"]`);
                    if ($row.length && !$row.find('.wa-bubble').hasClass('wa-deleted-bubble')) {
                        const timeTxt = $row.find('.wa-meta > span').first().text() || '';
                        $row.find('.wa-bubble')
                            .addClass('wa-deleted-bubble')
                            .html(buildBubbleInnerHtml({
                                id: mid,
                                deleted_for_everyone: true,
                                deleted_label: res.deleted_updates[mid],
                                time_label: timeTxt,
                            }));
                    }
                });
            }

            const p = getChatByKey(targetKey);
            if (p && Number(p.unread_count) > 0) {
                p.unread_count = 0;
                renderProjectList();
            }
            if (typeof loadNotifications === 'function') {
                loadNotifications();
            }
        }).always(function () {
            isLoadingMessages = false;
        });
    }

    function pollProjectsSummary() {
        $.get("{{ route('project-chats.summary') }}", function (res) {
            if (!res || !res.success || !Array.isArray(res.projects)) return;
            projectsData = res.projects;
            const curr = getChatByKey(activeChatKey);
            if (curr) {
                curr.unread_count = 0;
                updateActiveHeader(curr);
            }
            renderProjectList();
        });
    }

    // Left panel interactions
    $(document).on('click', '.hub-project-item', function () {
        const key = $(this).data('chat-key');
        if (key) selectChatChannel(key);
    });

    $('#hubMobileBackBtn').on('click', function () {
        $('#hubShell').removeClass('mobile-chat-open');
    });

    $('#hubSearchInput').on('input', renderProjectList);

    $('.hub-filter-btn').on('click', function () {
        currentFilter = $(this).data('filter') || 'all';
        $('.hub-filter-btn').removeClass('btn-success active').addClass('btn-outline-secondary');
        $(this).removeClass('btn-outline-secondary').addClass('btn-success active');
        renderProjectList();
    });

    $('#hubRefreshListBtn').on('click', function () {
        pollProjectsSummary();
        fetchActiveProjectMessages(false);
    });

    // Team & Shared Files Modal (supports both Projects and Tickets)
    $('#hubProjectInfoModal').on('show.bs.modal', function () {
        const proj = getChatByKey(activeChatKey);
        if (!proj) return;
        const isTicket = (proj.source_type || 'project') === 'ticket';
        $('#infoModalProjName').text(isTicket ? (`🎫 #${proj.ticket_code || proj.id} — ${proj.project_name}`) : proj.project_name);

        let memHtml = '';
        if (proj.members && proj.members.length) {
            proj.members.forEach(m => {
                memHtml += `
                    <div class="d-flex align-items-center gap-2 p-2 rounded-3 bg-light border">
                        <img src="${escapeHtml(m.avatar)}" class="rounded-circle" width="36" height="36" style="object-fit:cover;">
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold small text-truncate">${escapeHtml(m.name)}</div>
                            <div class="text-muted text-truncate" style="font-size:11px;">${escapeHtml(m.role)}</div>
                        </div>
                        <span class="badge bg-success-subtle text-success">Active</span>
                    </div>`;
            });
        } else {
            memHtml = '<div class="text-muted small">No active members assigned.</div>';
        }
        $('#infoModalMembersList').html(memHtml);

        let filesHtml = '';
        if (activeSharedFiles.length) {
            activeSharedFiles.slice().reverse().forEach(f => {
                if (isTicket) {
                    filesHtml += `
                        <a href="${escapeHtml(f.attachment_download_url || f.attachment_url)}" target="_blank" class="d-flex align-items-center justify-content-between gap-2 p-2 rounded-3 bg-light border text-decoration-none text-dark">
                            <div class="min-w-0">
                                <div class="fw-semibold small text-truncate">${escapeHtml(f.attachment_name || 'Shared File')}</div>
                                <div class="text-muted" style="font-size:11px;">${escapeHtml(f.sender_name)} • ${escapeHtml(f.date_label)} ${escapeHtml(f.time_label)}</div>
                            </div>
                            <span class="badge bg-warning-subtle text-dark"><i class="ri-download-2-line"></i> Open</span>
                        </a>`;
                } else {
                    filesHtml += `
                        <div class="d-flex align-items-center justify-content-between gap-2 p-2 rounded-3 bg-light border open-secure-viewer" data-msg-id="${f.id}" style="cursor:pointer;">
                            <div class="min-w-0">
                                <div class="fw-semibold small text-truncate">${escapeHtml(f.attachment_name || 'Shared File')}</div>
                                <div class="text-muted" style="font-size:11px;">${escapeHtml(f.sender_name)} • ${escapeHtml(f.date_label)} ${escapeHtml(f.time_label)}</div>
                            </div>
                            <span class="badge bg-success-subtle text-success"><i class="ri-eye-line"></i> View</span>
                        </div>`;
                }
            });
        } else {
            filesHtml = `<div class="text-muted small">No files shared in this ${isTicket ? 'ticket' : 'project'} chat yet.</div>`;
        }
        $('#infoModalFilesList').html(filesHtml);
    });

    // Attachment chip
    $('#waAttachmentInput').on('change', function () {
        const file = this.files[0];
        if (file) {
            $('#waFileNameText').text(file.name);
            $('#waFilePreviewChip').removeClass('d-none').addClass('d-flex');
        }
    });

    $('#waClearFileBtn').on('click', function () {
        $('#waAttachmentInput').val('');
        $('#waFilePreviewChip').addClass('d-none').removeClass('d-flex');
    });

    // Auto-grow composer textarea cleanly up to 96px
    $('#waMessageInput').on('input', function () {
        this.style.height = 'auto';
        this.style.height = Math.min(this.scrollHeight, 96) + 'px';
    });

    // Enter to send
    $('#waMessageInput').on('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            $('#waChatForm').trigger('submit');
        }
    });

    // Send Message AJAX (Project Team / Client Chat / Ticket Internal Chat)
    $('#waChatForm').on('submit', function (e) {
        e.preventDefault();
        if (!activeProjectId) return;

        // If forwarding document and no local file attached, share the vault document
        if (pendingShareDoc && (!($('#waAttachmentInput')[0] && $('#waAttachmentInput')[0].files.length > 0))) {
            const msgVal = $('#waMessageInput').val().trim();
            sendPendingShareDoc(msgVal);
            return;
        }

        const msgVal = $('#waMessageInput').val().trim();
        const hasFile = $('#waAttachmentInput')[0] && $('#waAttachmentInput')[0].files.length > 0;
        if (!msgVal && !hasFile) return;

        const formData = new FormData(this);
        let sendUrl = `/projects/${activeProjectId}/chat/send`;
        if (activeSourceType === 'ticket') {
            sendUrl = `/chats/tickets/${activeProjectId}/send`;
            const recId = $('#ticketRecipientSelect').val();
            if (recId) formData.append('recipient_id', recId);
        } else {
            formData.append('channel', activeChannel);
        }

        $('#waSendBtn').prop('disabled', true);

        $.ajax({
            url: sendUrl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                if (res && res.success && res.message) {
                    appendChatMessage(res.message, false);
                    scrollChatToBottom(true);
                    bumpProjectToTop(activeChatKey, res.message);
                    const $input = $('#waMessageInput');
                    $input.val('').css('height', 'auto').trigger('focus');
                    $('#waAttachmentInput').val('');
                    $('#waFilePreviewChip').addClass('d-none').removeClass('d-flex');
                    pollProjectsSummary();
                }
            },
            error: function (xhr) {
                const err = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to send message';
                Swal.fire('Error', err, 'error');
            },
            complete: function () {
                $('#waSendBtn').prop('disabled', false);
            }
        });
    });

    // Ticket Image quick preview inside viewer modal
    $(document).on('click', '.open-ticket-img-viewer', function () {
        const imgUrl = $(this).data('url');
        const imgName = $(this).data('name') || 'Ticket Image';
        if (!imgUrl) return;
        $('#svFileName').text(imgName);
        $('#svWatermark').empty();
        $('#svStage').html(`<img src="${escapeHtml(imgUrl)}" style="max-width:100%; max-height:70vh; border-radius:8px; box-shadow:0 8px 24px rgba(0,0,0,0.4);" draggable="false">`);
        bootstrap.Modal.getOrCreateInstance(document.getElementById('secureViewerModal')).show();
    });

    // Message Info Modal (ⓘ)
    $(document).on('click', '.wa-info-btn', function (e) {
        e.stopPropagation();
        const msgId = $(this).data('id');
        if (!activeProjectId || !msgId) return;

        $('#msgInfoBody').html('<div class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-success me-2"></div>Loading delivery &amp; read timings...</div>');
        const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('msgInfoModal'));
        modal.show();

        $.get(`/projects/${activeProjectId}/chat/messages/${msgId}/info`, function (res) {
            if (!res || !res.success) {
                $('#msgInfoBody').html('<div class="alert alert-danger small mb-0">Unable to load message info.</div>');
                return;
            }
            const renderSection = (title, iconHtml, rows, emptyTxt, mode) => {
                let block = `<div class="mb-3"><div class="fw-bold small mb-2 d-flex align-items-center gap-1">${iconHtml} ${title} (${rows.length})</div>`;
                if (!rows.length) {
                    block += `<div class="text-muted small ps-2">${emptyTxt}</div>`;
                } else {
                    rows.forEach(r => {
                        let timeHtml = '';
                        if (mode === 'read') {
                            timeHtml = `<div class="text-primary fw-semibold" style="font-size:11px;">Read: ${escapeHtml(r.read_at || '-')}</div>`
                                + (r.delivered_at ? `<div class="text-muted" style="font-size:10.5px;">Delivered: ${escapeHtml(r.delivered_at)}</div>` : '');
                        } else if (mode === 'delivered') {
                            timeHtml = `<div class="text-secondary fw-semibold" style="font-size:11px;">Delivered: ${escapeHtml(r.delivered_at || '-')}</div>`;
                        } else {
                            timeHtml = `<span class="badge bg-warning-subtle text-dark" style="font-size:10px;">Pending</span>`;
                        }
                        block += `
                            <div class="d-flex justify-content-between align-items-center py-2 px-2 border-bottom small gap-2">
                                <div class="d-flex align-items-center gap-2 min-w-0">
                                    <img src="${escapeHtml(r.avatar || '')}" class="rounded-circle" width="32" height="32" style="object-fit:cover;">
                                    <div class="min-w-0">
                                        <div class="fw-semibold text-truncate">${escapeHtml(r.name)}</div>
                                        <div class="text-muted text-truncate" style="font-size:11px;">${escapeHtml(r.role || '')}</div>
                                    </div>
                                </div>
                                <div class="text-end flex-shrink-0">${timeHtml}</div>
                            </div>`;
                    });
                }
                return block + '</div>';
            };

            let html = `
                <div class="bg-light rounded-3 p-2 px-3 mb-3 border small">
                    <div class="fw-semibold text-dark">${escapeHtml(res.sender_name || '')}</div>
                    <div class="text-muted" style="font-size:11.5px;">Sent: ${escapeHtml(res.sent_at || '')}</div>
                    ${res.attachment ? `<div class="mt-1 text-primary"><i class="ri-attachment-2"></i> ${escapeHtml(res.attachment)}</div>` : ''}
                    ${res.message_text ? `<div class="mt-1 text-dark">${escapeHtml(res.message_text)}</div>` : ''}
                </div>`;
            html += renderSection('Read By', '<i class="ri-check-double-line" style="color:#53bdeb;"></i>', res.read_by || [], 'No one has read this yet.', 'read');
            html += renderSection('Delivered To', '<i class="ri-check-double-line text-secondary"></i>', res.delivered_to || [], 'No pending delivered-only receipts.', 'delivered');
            html += renderSection('Pending Delivery', '<i class="ri-time-line text-warning"></i>', res.pending || [], 'Delivered to everyone.', 'pending');

            $('#msgInfoBody').html(html);
        }).fail(function () {
            $('#msgInfoBody').html('<div class="alert alert-danger small mb-0">Unable to load message info.</div>');
        });
    });

    // Delete Message Modal (🗑️)
    $(document).on('click', '.wa-del-btn', function (e) {
        e.stopPropagation();
        pendingDeleteMsgId = $(this).data('id');
        const canEveryone = Number($(this).data('can-everyone')) === 1;
        const hasFile = Number($(this).data('has-file')) === 1;

        if (canEveryone) {
            $('#btnDeleteForEveryone').removeClass('d-none');
            $('#deleteMsgHint').text('You can remove this message for everyone (shows a deleted notice) or only hide it for yourself.');
        } else {
            $('#btnDeleteForEveryone').addClass('d-none');
            $('#deleteMsgHint').text(
                hasFile
                    ? 'Only Admin can permanently remove shared files for everyone. You can hide it for yourself.'
                    : 'Only the sender or Admin can delete for everyone. You can hide this message for yourself.'
            );
        }

        bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteMsgModal')).show();
    });

    function executeDeleteMessage(scope) {
        if (!activeProjectId || !pendingDeleteMsgId) return;
        const msgId = pendingDeleteMsgId;

        $.ajax({
            url: `/projects/${activeProjectId}/chat/messages/${msgId}?scope=${scope}`,
            type: 'DELETE',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function (res) {
                const modalEl = document.getElementById('deleteMsgModal');
                const modalInst = bootstrap.Modal.getInstance(modalEl);
                if (modalInst) modalInst.hide();

                const $row = $(`.wa-msg-row[data-msg-id="${msgId}"]`);
                if (scope === 'me') {
                    $row.fadeOut(180, function () { $(this).remove(); });
                } else if (res && res.success) {
                    const timeTxt = $row.find('.wa-meta > span').first().text() || '';
                    $row.find('.wa-bubble')
                        .addClass('wa-deleted-bubble')
                        .html(buildBubbleInnerHtml({
                            id: msgId,
                            deleted_for_everyone: true,
                            deleted_label: res.deleted_label || 'This message was deleted',
                            time_label: timeTxt,
                        }));
                }
                pollProjectsSummary();
            },
            error: function (xhr) {
                const err = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Unable to delete message';
                Swal.fire('Not Allowed', err, 'warning');
            }
        });
    }

    $('#btnDeleteForMe').on('click', function () { executeDeleteMessage('me'); });
    $('#btnDeleteForEveryone').on('click', function () { executeDeleteMessage('everyone'); });

    // In-App Document / Image / PDF Viewer
    $(document).on('click', '.open-secure-viewer', function () {
        const msgId = $(this).data('msg-id');
        if (!activeProjectId || !msgId) return;

        // Close info modal if open
        const infoInst = bootstrap.Modal.getInstance(document.getElementById('hubProjectInfoModal'));
        if (infoInst) infoInst.hide();

        $('#svFileName').text('Loading document...');
        $('#svFileMeta').text('Fetching file...');
        $('#svFileIcon').attr('class', 'ri-loader-4-line fs-5 text-primary spinner-border spinner-border-sm');
        $('#svDownloadBtn').addClass('d-none');
        $('#svStage').html('<div class="text-muted my-auto py-5 text-center"><div class="spinner-border text-primary me-2"></div><div class="small mt-2">Loading document preview...</div></div>');

        const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('secureViewerModal'));
        modal.show();

        $.get(`/projects/${activeProjectId}/chat/preview/${msgId}`, function (res) {
            if (!res || !res.success) {
                $('#svStage').html('<div class="alert alert-danger m-3">Unable to preview this file.</div>');
                return;
            }
            $('#svFileName').text(res.name || 'Document');
            const downloadUrl = res.download_url || (res.file_url + (res.file_url.includes('?') ? '&' : '?') + 'download=1');
            $('#svDownloadBtn').attr('href', downloadUrl).attr('download', res.name || 'download').removeClass('d-none');

            if (res.mode === 'image') {
                $('#svFileIcon').attr('class', 'ri-image-fill fs-5 text-primary');
                $('#svFileMeta').text('Image Preview • Click Download to save');
                $('#svStage').html(`
                    <div class="text-center w-100 p-2">
                        <img src="${res.file_url}" class="img-fluid rounded-3 shadow-sm" style="max-height:74vh; max-width:100%; object-fit:contain; border:1px solid #e2e8f0; background:#fff;" alt="${escapeHtml(res.name)}">
                    </div>
                `);
            } else if (res.mode === 'pdf') {
                $('#svFileIcon').attr('class', 'ri-file-pdf-fill fs-5 text-danger');
                $('#svFileMeta').text('PDF Document • Click Download to save');
                $('#svStage').html(`
                    <iframe src="${res.file_url}" style="width:100%; height:74vh; border:none; border-radius:10px; background:#fff;" class="shadow-sm"></iframe>
                `);
            } else if (res.mode === 'video') {
                $('#svFileIcon').attr('class', 'ri-video-fill fs-5 text-info');
                $('#svFileMeta').text('Video Preview • Click Download to save');
                $('#svStage').html(`
                    <video src="${res.file_url}" controls class="rounded-3 shadow-sm" style="max-width:100%; max-height:74vh;"></video>
                `);
            } else if (res.mode === 'html') {
                $('#svFileIcon').attr('class', 'ri-file-word-fill fs-5 text-primary');
                $('#svFileMeta').text('Document Text • Click Download to save');
                $('#svStage').html(`
                    <div class="bg-white text-dark p-4 rounded-3 w-100 shadow-sm border" style="max-width:900px; font-size:14px; line-height:1.6;">
                        ${res.html || ''}
                    </div>
                `);
            } else {
                $('#svFileIcon').attr('class', 'ri-file-text-fill fs-5 text-secondary');
                $('#svFileMeta').text('Attached File • Click Download to save');
                $('#svStage').html(`
                    <div class="bg-white text-dark p-4 rounded-3 text-center shadow-sm border" style="max-width:480px;">
                        <i class="ri-file-text-line display-4 text-primary d-block mb-2"></i>
                        <h6 class="fw-bold mb-1">${escapeHtml(res.name || 'File')}</h6>
                        <p class="small text-muted mb-3">Click the button below to download and open this file.</p>
                        <a href="${downloadUrl}" download="${escapeHtml(res.name || 'file')}" class="btn btn-primary px-4 shadow-sm">
                            <i class="ri-download-2-line me-1"></i> Download File
                        </a>
                    </div>
                `);
            }
        }).fail(function () {
            $('#svStage').html('<div class="alert alert-danger m-3">Access denied or file not found.</div>');
        });
    });

    // Forward Client Chat Message -> Employee Team Group
    $(document).on('click', '.wa-forward-btn', function (e) {
        e.stopPropagation();
        pendingForwardMsgId = $(this).data('id');
        $('#forwardMsgPreview').text($(this).data('preview') || 'Shared message / file');
        $('#forwardNoteInput').val('');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('forwardMsgModal')).show();
    });

    $('#confirmForwardBtn').on('click', function () {
        if (!activeProjectId || !pendingForwardMsgId) return;
        const $btn = $(this);
        $btn.prop('disabled', true);
        $.ajax({
            url: `/projects/${activeProjectId}/chat/messages/${pendingForwardMsgId}/forward`,
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                forward_note: $('#forwardNoteInput').val()
            },
            success: function (res) {
                const inst = bootstrap.Modal.getInstance(document.getElementById('forwardMsgModal'));
                if (inst) inst.hide();
                Swal.fire('Forwarded!', (res && res.notice) ? res.notice : 'Forwarded to Employee Team Group!', 'success');
                pollProjectsSummary();
            },
            error: function (xhr) {
                const err = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Unable to forward message';
                Swal.fire('Not Allowed', err, 'warning');
            },
            complete: function () {
                $btn.prop('disabled', false);
            }
        });
    });

    // ==============================================================
    // 📁 VAULT DOCUMENT PICKER FOR CHAT COMPOSER
    // ==============================================================
    let cachedVaultDocuments = [];

    function renderVaultDocuments(docs) {
        const tbody = $('#vaultTableBody');
        tbody.empty();

        if (!docs || docs.length === 0) {
            $('#vaultEmptyState').removeClass('d-none');
            $('#vaultTableWrapper').addClass('d-none');
            return;
        }

        $('#vaultEmptyState').addClass('d-none');
        $('#vaultTableWrapper').removeClass('d-none');

        docs.forEach(doc => {
            const tr = `
                <tr>
                    <td>
                        <div class="fw-semibold text-dark">
                            <i class="${escapeHtml(doc.icon_class)} me-1 fs-6"></i>
                            ${escapeHtml(doc.title)}
                        </div>
                        <small class="text-muted" style="font-size:11px;">${escapeHtml(doc.file_name)} (${escapeHtml(doc.file_size)})</small>
                    </td>
                    <td>
                        <div class="fw-semibold text-dark">${escapeHtml(doc.client_name)}</div>
                        ${doc.client_mobile ? `<small class="text-muted">${escapeHtml(doc.client_mobile)}</small>` : ''}
                    </td>
                    <td>
                        <span class="badge ${escapeHtml(doc.badge_class)}">${escapeHtml(doc.type_label)}</span>
                    </td>
                    <td>
                        <span class="text-muted" style="font-size:11px;">${escapeHtml(doc.uploaded_date)}</span>
                    </td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-primary py-0.5 px-2 btn-send-vault-doc shadow-none"
                                data-id="${doc.id}" data-title="${escapeHtml(doc.title)}" title="Send this document into chat">
                            <i class="ri-send-plane-fill me-1"></i> Send
                        </button>
                    </td>
                </tr>
            `;
            tbody.append(tr);
        });
    }

    $('#btnOpenVaultPicker').on('click', function () {
        if (!activeProjectId) {
            Swal.fire('No Active Chat', 'Please select an active conversation first to share a document.', 'info');
            return;
        }

        $('#vaultPickerNote').val('');
        $('#vaultSearchInput').val('');
        $('#vaultLoadingSpinner').removeClass('d-none');
        $('#vaultEmptyState').addClass('d-none');
        $('#vaultTableWrapper').addClass('d-none');

        const modalEl = document.getElementById('modalVaultPicker');
        if (modalEl) {
            const inst = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
            inst.show();
        }

        $.get('/clients/documents/all-json', function (res) {
            $('#vaultLoadingSpinner').addClass('d-none');
            cachedVaultDocuments = (res && res.documents) ? res.documents : [];
            renderVaultDocuments(cachedVaultDocuments);
        }).fail(function () {
            $('#vaultLoadingSpinner').addClass('d-none');
            Swal.fire('Error', 'Unable to load client documents vault.', 'error');
        });
    });

    $('#vaultSearchInput').on('input', function () {
        const query = ($(this).val() || '').toLowerCase().trim();
        if (!query) {
            renderVaultDocuments(cachedVaultDocuments);
            return;
        }

        const filtered = cachedVaultDocuments.filter(d => {
            const title = (d.title || '').toLowerCase();
            const client = (d.client_name || '').toLowerCase();
            const type = (d.type_label || '').toLowerCase();
            const fname = (d.file_name || '').toLowerCase();
            return title.includes(query) || client.includes(query) || type.includes(query) || fname.includes(query);
        });

        renderVaultDocuments(filtered);
    });

    $(document).on('click', '.btn-send-vault-doc', function () {
        const docId = $(this).data('id');
        const docTitle = $(this).data('title');
        const $btn = $(this);

        if (!activeProjectId) {
            Swal.fire('No Active Chat', 'Please select an active conversation first.', 'warning');
            return;
        }

        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

        const channelToSend = activeChannel === 'client' ? 'client' : 'team';
        const noteToSend = $('#vaultPickerNote').val() || '';

        $.ajax({
            url: `/clients/documents/${docId}/share-to-chat`,
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                project_id: activeProjectId,
                channel: channelToSend,
                note: noteToSend
            },
            success: function (res) {
                const modalEl = document.getElementById('modalVaultPicker');
                if (modalEl) {
                    const inst = bootstrap.Modal.getInstance(modalEl);
                    if (inst) inst.hide();
                }
                Swal.fire({
                    icon: 'success',
                    title: 'Document Sent!',
                    text: res.message || 'Document shared to chat successfully!',
                    timer: 2000,
                    showConfirmButton: false
                });
                fetchActiveProjectMessages(false);
                pollProjectsSummary();
            },
            error: function (xhr) {
                const err = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Unable to share document';
                Swal.fire('Error', err, 'error');
            },
            complete: function () {
                $btn.prop('disabled', false).html('<i class="ri-send-plane-fill me-1"></i> Send');
            }
        });
    });

    // Pending share doc initialization (from Server $shareDoc or sessionStorage)
    @if(!empty($shareDoc))
        pendingShareDoc = {
            id: {{ $shareDoc->id }},
            title: {!! json_encode($shareDoc->document_title) !!},
            type: {!! json_encode($shareDoc->formatted_type) !!},
            fileName: {!! json_encode($shareDoc->original_name) !!},
            fileSize: {!! json_encode($shareDoc->formatted_file_size) !!},
            clientName: {!! json_encode(optional($shareDoc->client)->name ?? '') !!}
        };
        try {
            sessionStorage.setItem('pending_share_doc', JSON.stringify(pendingShareDoc));
        } catch(e) {}
    @else
        try {
            const storedDoc = sessionStorage.getItem('pending_share_doc');
            if (storedDoc) {
                pendingShareDoc = JSON.parse(storedDoc);
            }
        } catch(e) {}
    @endif

    $(document).on('click', '#btnCancelForwarding, #btnCancelDocShare', function () {
        cancelDocShare();
    });

    $(document).on('click', '#btnSendDocToActiveChat', function () {
        sendPendingShareDoc();
    });

    // Initial boot & live polling
    if (activeChatKey) {
        selectChatChannel(activeChatKey);
    } else {
        renderShareDocUi();
    }

    setInterval(function () {
        if (activeProjectId > 0) {
            fetchActiveProjectMessages(false);
        }
    }, 5000);

    setInterval(pollProjectsSummary, 5000);
});
</script>
@endsection
