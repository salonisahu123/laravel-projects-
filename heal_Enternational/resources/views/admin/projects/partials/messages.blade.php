
<div class="tab-pane fade" id="messages">
    <div class="card shadow-sm border-0 chat-main-card">

        {{-- Header --}}
        <div class="card-header bg-white border-bottom chat-header-section">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="chat-project-avatar">
                        {{ strtoupper(substr($project->project_name ?? 'P', 0, 1)) }}
                    </div>

                    <div>
                        <h5 class="mb-0 fw-bold text-dark">
                            {{ $project->project_name ?? 'Project Conversation' }}
                        </h5>

                        <div class="chat-subtitle">
                            Heal International | Staff & Client Messages
                        </div>
                    </div>
                </div>

                <span class="chat-message-count">
                    {{ $project->messages->count() }} Messages
                </span>
            </div>
        </div>

        {{-- Chat Body --}}
        <div class="chat-body-area" id="chatBodyArea">

            @php
                $lastDate = null;
                $messages = $project->messages->sortBy('created_at');
            @endphp

            @forelse($messages as $message)

                @php
                    $messageDate = $message->created_at
                        ? $message->created_at->format('Y-m-d')
                        : null;

                    $isSystem = $message->message_type === 'system';

                    $isMine = !$isSystem &&
                        $message->sender_user_id == auth()->id();

                    $isClient = !$isSystem &&
                        $message->sender_user_id == $project->client_id;

                    if ($isMine) {
                        $senderName = 'You';
                    } elseif ($isClient) {
                        $senderName = $message->sender->name ?? 'Client';
                    } else {
                        $senderName = $message->sender->name ?? 'Staff';
                    }

                    $systemText = strtolower($message->message_text ?? '');

                    $systemClass = 'system-info';
                    $systemIcon = 'fa-circle-info';

                    if (
                        str_contains($systemText, 'rejected') ||
                        str_contains($systemText, 'rejection')
                    ) {
                        $systemClass = 'system-danger';
                        $systemIcon = 'fa-circle-xmark';

                    } elseif (
                        str_contains($systemText, 'query') ||
                        str_contains($systemText, 'urgent')
                    ) {
                        $systemClass = 'system-warning';
                        $systemIcon = 'fa-triangle-exclamation';

                    } elseif (
                        str_contains($systemText, 'verified') ||
                        str_contains($systemText, 'approved') ||
                        str_contains($systemText, 'submitted successfully')
                    ) {
                        $systemClass = 'system-success';
                        $systemIcon = 'fa-circle-check';

                    } elseif (
                        str_contains($systemText, 'application') ||
                        str_contains($systemText, 'portal') ||
                        str_contains($systemText, 'status')
                    ) {
                        $systemClass = 'system-info';
                        $systemIcon = 'fa-globe';
                    }
                @endphp

                {{-- Date Divider --}}
                @if($lastDate !== $messageDate)
                    <div class="chat-date-divider">
                        <span>
                            @if($message->created_at && $message->created_at->isToday())
                                Today
                            @elseif($message->created_at && $message->created_at->isYesterday())
                                Yesterday
                            @else
                                {{ $message->created_at ? $message->created_at->format('d M Y') : '' }}
                            @endif
                        </span>
                    </div>

                    @php
                        $lastDate = $messageDate;
                    @endphp
                @endif

                {{-- System Notification --}}
                @if($isSystem)
                    <div class="system-message-row">
                        <div class="system-notification-card {{ $systemClass }}">
                            <div class="system-notification-icon">
                                <i class="fas {{ $systemIcon }}"></i>
                            </div>

                            <div class="system-notification-content">
                                <div class="system-notification-text">
                                    {{ $message->message_text }}
                                </div>

                                <div class="system-notification-time">
                                    {{ $message->created_at ? $message->created_at->format('h:i A') : '' }}
                                </div>
                            </div>
                        </div>
                    </div>

                {{-- Normal Message --}}
                @else
                    <div class="chat-row {{ $isMine ? 'mine' : 'theirs' }}">
                        <div class="chat-bubble {{ $isMine ? 'mine-bubble' : 'their-bubble' }}">

                            <div class="chat-sender-name">
                                {{ $senderName }}
                            </div>

                            @if(!empty($message->message_text))
                                <div class="chat-message-text">
                                    {{ $message->message_text }}
                                </div>
                            @endif

                            {{-- Attachment --}}
                            @if($message->attachment_url)
                                @php
                                    $fileName = $message->attachment_name ?? 'Attached File';
                                    $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                                    $isImage = in_array($extension, [
                                        'jpg', 'jpeg', 'png', 'webp', 'gif'
                                    ]);
                                @endphp

                                <div class="chat-attachment-box">

                                    {{-- Image --}}
                                    @if($isImage)
                                        <a href="{{ asset($message->attachment_url) }}"
                                           target="_blank"
                                           class="chat-image-link">

                                            <img src="{{ asset($message->attachment_url) }}"
                                                 alt="{{ $fileName }}"
                                                 class="chat-attachment-image">
                                        </a>

                                        <div class="attachment-file-label text-truncate">
                                            <i class="fas fa-image me-1"></i>
                                            {{ $fileName }}
                                        </div>

                                    {{-- PDF / Document --}}
                                    @else
                                        <a href="{{ asset($message->attachment_url) }}"
                                           target="_blank"
                                           class="file-attachment-card text-decoration-none">

                                            <div class="file-attachment-icon">
                                                <i class="fas fa-file-pdf"></i>
                                            </div>

                                            <div class="file-attachment-content">
                                                <div class="file-attachment-name text-truncate">
                                                    {{ $fileName }}
                                                </div>

                                                <small class="file-attachment-subtext">
                                                    Click to open document
                                                </small>
                                            </div>

                                            <div class="file-attachment-arrow">
                                                <i class="fas fa-arrow-up-right-from-square"></i>
                                            </div>
                                        </a>
                                    @endif
                                </div>
                            @endif

                            <div class="chat-bubble-meta">
                                <span class="chat-time">
                                    {{ $message->created_at ? $message->created_at->format('h:i A') : '' }}
                                </span>

                                @if($isMine)
                                    <span class="chat-tick">
                                        <i class="fas fa-check-double"></i>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

            @empty
                <div class="empty-chat-box">
                    <i class="fas fa-comments mb-2"></i>
                    <div>No conversation found for this project.</div>
                </div>
            @endforelse
        </div>

        {{-- Footer --}}
        @if(!$isProjectLocked)
            <div class="card-footer chat-footer-section">
                <form method="POST"
                      action="{{ route('admin.projects.messages.store') }}"
                      enctype="multipart/form-data"
                      id="chatMessageForm">

                    @csrf

                    <input type="hidden" name="project_id" value="{{ $project->id }}">

                    <div class="d-flex align-items-center gap-2">
                        <div class="chat-input-shell flex-grow-1">

                            <input type="text"
                                   name="message_text"
                                   id="chatMessageInput"
                                   class="form-control border-0 chat-input-field"
                                   placeholder="Type your message..."
                                   autocomplete="off"
                                   required>

                            <span id="selectedFileName"
                                  class="selected-file-chip d-none"></span>

                            <label class="chat-attach-btn" title="Attach PDF or image">
                                <i class="fas fa-paperclip"></i>

                                <input type="file"
                                       name="attachment"
                                       id="chatAttachmentInput"
                                       class="d-none"
                                       accept=".pdf,.jpg,.jpeg,.png,.webp"
                                       onchange="updateSelectedFile(this)">
                            </label>
                        </div>

                        <button type="submit" class="chat-send-btn">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
            </div>
        @else
            <div class="card-footer text-center bg-light text-muted py-3">
                <i class="fas fa-lock me-1"></i>
                Project is locked. Messages are read-only.
            </div>
        @endif
    </div>
</div>

<style>
    .chat-main-card {
        height: 650px;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        border-radius: 14px;
        background: #f7f8fa;
    }

    .chat-header-section {
        padding: 18px 20px;
    }

    .chat-project-avatar {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: #16a34a;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        font-weight: 700;
    }

    .chat-subtitle {
        font-size: 14px;
        color: #6b7280;
        margin-top: 2px;
    }

    .chat-message-count {
        background: #f3f4f6;
        color: #374151;
        padding: 8px 14px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
        border: 1px solid #e5e7eb;
    }

   .chat-body-area {
    flex: 1;
    overflow-y: auto;
    padding: 16px;
    background: #efeae2;
    background-image: radial-gradient(#d9d4cb 1px, transparent 1px), radial-gradient(#d9d4cb 1px, #efeae2 1px);
    background-size: 24px 24px;
    background-position: 0 0, 12px 12px;
}

    .chat-date-divider {
        text-align: center;
        margin: 6px 0 14px;
    }

    .chat-date-divider span {
        display: inline-block;
        background: #d8edf9;
        color: #4b5563;
        font-size: 12px;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 8px;
        box-shadow: 0 1px 2px rgba(0,0,0,.08);
    }

    .chat-row {
        display: flex;
        width: 100%;
        margin-bottom: 10px;
    }

    .chat-row.mine {
        justify-content: flex-end;
    }

    .chat-row.theirs {
        justify-content: flex-start;
    }

    .chat-bubble {
        max-width: 64%;
        min-width: 130px;
        border-radius: 10px;
        padding: 7px 10px 4px;
        box-shadow: 0 1px 3px rgba(0,0,0,.12);
        position: relative;
        overflow: hidden;
        word-break: break-word;
    }

    .mine-bubble {
        background: #d9fdd3;
        border-top-right-radius: 3px;
    }

    .their-bubble {
        background: #ffffff;
        border-top-left-radius: 3px;
    }

    .chat-sender-name {
        font-size: 12px;
        color: #70757e;
        font-weight: 400;
        margin-bottom: 1px;
        line-height: 1.15;
    }

    .chat-message-text {
        font-family: Arial, sans-serif;
        font-size: 14px;
        font-weight: 400;
        color: #111827;
        line-height: 1.3;
        margin: 0;
        white-space: pre-line;
    }

    .chat-bubble-meta {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 3px;
        margin-top: 2px;
    }

    .chat-time {
        font-size: 10px;
        color: #8e8e93;
        line-height: 1;
    }

    .chat-tick {
        font-size: 13px;
        color: #53bdeb;
        display: inline-flex;
        align-items: center;
    }

    /* Attachment */
    .chat-attachment-box {
        margin-top: 7px;
        padding-top: 7px;
        border-top: 1px solid rgba(0,0,0,.08);
        width: 100%;
        overflow: hidden;
    }

    .chat-image-link {
        display: block;
        width: 100%;
        max-width: 280px;
        overflow: hidden;
        border-radius: 8px;
    }

    .chat-attachment-image {
        display: block !important;
        width: 100% !important;
        max-width: 280px !important;
        height: auto !important;
        max-height: 220px !important;
        object-fit: cover !important;
        border-radius: 8px !important;
        margin: 0 !important;
    }

    .attachment-file-label {
        max-width: 280px;
        font-size: 11px;
        color: #4b5563;
        margin-top: 6px;
    }

    .file-attachment-card {
        width: 100%;
        max-width: 320px;
        display: flex;
        align-items: center;
        gap: 10px;
        background: rgba(255,255,255,.72);
        border-radius: 9px;
        padding: 9px;
        color: #111827;
        overflow: hidden;
    }

    .their-bubble .file-attachment-card {
        background: #f3f4f6;
    }

    .file-attachment-icon {
        width: 36px;
        height: 36px;
        min-width: 36px;
        border-radius: 8px;
        background: #fee2e2;
        color: #dc2626;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
    }

    .file-attachment-content {
        flex: 1;
        min-width: 0;
    }

    .file-attachment-name {
        font-size: 12px;
        font-weight: 600;
        color: #111827;
    }

    .file-attachment-subtext {
        color: #6b7280;
        font-size: 10px;
    }

    .file-attachment-arrow {
        color: #6b7280;
        font-size: 12px;
    }

    /* System Notification */
    .system-message-row {
        display: flex;
        justify-content: center;
        margin: 12px 0;
    }

    .system-notification-card {
        width: min(720px, 84%);
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 10px 14px;
        border-radius: 12px;
        border: 1px solid transparent;
        box-shadow: 0 2px 5px rgba(0,0,0,.08);
    }

    .system-notification-icon {
        width: 28px;
        height: 28px;
        min-width: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        margin-top: 1px;
    }

    .system-notification-content {
        flex: 1;
        min-width: 0;
    }

    .system-notification-text {
        font-size: 13px;
        font-weight: 500;
        line-height: 1.42;
    }

    .system-notification-time {
        margin-top: 4px;
        font-size: 10px;
        opacity: .75;
    }

    .system-info {
        background: #eaf4ff;
        border-color: #cce4ff;
        color: #155e9a;
    }

    .system-info .system-notification-icon {
        background: #d3eaff;
        color: #1671ba;
    }

    .system-success {
        background: #eaf8ef;
        border-color: #ccefd8;
        color: #17663a;
    }

    .system-success .system-notification-icon {
        background: #d5f1df;
        color: #169547;
    }

    .system-warning {
        background: #fff7df;
        border-color: #f7df9a;
        color: #7a5700;
    }

    .system-warning .system-notification-icon {
        background: #ffebad;
        color: #b57a00;
    }

    .system-danger {
        background: #fff0f0;
        border-color: #f5cccc;
        color: #9b2525;
    }

    .system-danger .system-notification-icon {
        background: #ffdada;
        color: #d53b3b;
    }

    .chat-footer-section {
        background: #eef0f2;
        border-top: 1px solid #dde1e5;
        padding: 12px 16px;
    }

    .chat-input-shell {
        background: #fff;
        border-radius: 24px;
        min-height: 46px;
        display: flex;
        align-items: center;
        padding: 6px 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,.08);
        gap: 8px;
    }

    .chat-input-field {
        box-shadow: none !important;
        background: transparent !important;
        font-size: 14px;
        padding-left: 0;
    }

    .selected-file-chip {
        background: #e5e7eb;
        color: #374151;
        border-radius: 999px;
        font-size: 11px;
        padding: 4px 8px;
        max-width: 180px;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .chat-attach-btn {
        margin-left: auto;
        color: #6b7280;
        cursor: pointer;
        font-size: 18px;
        display: flex;
        align-items: center;
    }

    .chat-attach-btn:hover {
        color: #16a34a;
    }

    .chat-send-btn {
        width: 46px;
        height: 46px;
        border: 0;
        border-radius: 50%;
        background: #16a34a;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 6px rgba(22,163,74,.25);
    }

    .chat-send-btn:hover {
        background: #15803d;
        color: #fff;
    }

    .empty-chat-box {
        min-height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        color: #6b7280;
        font-size: 14px;
    }

    .empty-chat-box i {
        font-size: 30px;
        color: #9ca3af;
    }

    @media (max-width: 768px) {
        .chat-main-card {
            height: 560px;
        }

        .chat-bubble {
            max-width: 86%;
        }

        .system-notification-card {
            width: 94%;
        }

        .chat-attachment-image {
            max-width: 220px !important;
            max-height: 180px !important;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const chatBody = document.getElementById('chatBodyArea');

        if (chatBody) {
            chatBody.scrollTop = chatBody.scrollHeight;
        }
    });

    function updateSelectedFile(input) {
        const fileChip = document.getElementById('selectedFileName');
        const messageInput = document.getElementById('chatMessageInput');

        if (input.files && input.files.length > 0) {
            fileChip.textContent = input.files[0].name;
            fileChip.classList.remove('d-none');
            messageInput.removeAttribute('required');
        } else {
            fileChip.textContent = '';
            fileChip.classList.add('d-none');
            messageInput.setAttribute('required', 'required');
        }
    }
</script>

