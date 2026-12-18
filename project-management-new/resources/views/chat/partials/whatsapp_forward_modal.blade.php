{{-- ================= WHATSAPP FORWARD MODAL (EXACT WHATSAPP DESIGN) ================= --}}
<style>
.wa-forward-modal-wrapper .modal-content {
    border-radius: 16px;
    border: none;
    box-shadow: 0 16px 48px rgba(0, 0, 0, 0.22);
    overflow: hidden;
    background: #ffffff;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
}
.wa-forward-header {
    height: 56px;
    padding: 0 16px;
    border-bottom: 1px solid #f0f2f5;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.wa-forward-close-btn {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: none;
    background: transparent;
    color: #54656f;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background-color 0.15s;
}
.wa-forward-close-btn:hover {
    background-color: #f0f2f5;
}
.wa-forward-search-wrap {
    padding: 8px 16px 6px 16px;
    background: #ffffff;
}
.wa-forward-search-box {
    background: #f0f2f5;
    border-radius: 20px;
    padding: 6px 14px;
    display: flex;
    align-items: center;
    border: 1.5px solid transparent;
    transition: all 0.2s;
}
.wa-forward-search-box.has-focus {
    border-color: #00a884;
    background: #ffffff;
    box-shadow: 0 0 0 2px rgba(0, 168, 132, 0.15);
}
.wa-forward-search-input {
    border: none;
    background: transparent;
    outline: none;
    width: 100%;
    font-size: 13.5px;
    color: #111b21;
    margin-left: 8px;
}
.wa-forward-section-title {
    font-size: 12.5px;
    font-weight: 600;
    color: #667781;
    padding: 8px 16px 4px 16px;
    background: #ffffff;
    margin-bottom: 0;
}
.wa-forward-chats-scroll {
    max-height: 330px;
    min-height: 200px;
    overflow-y: auto;
    padding-bottom: 6px;
}
.wa-forward-chats-scroll::-webkit-scrollbar {
    width: 5px;
}
.wa-forward-chats-scroll::-webkit-scrollbar-thumb {
    background-color: rgba(0, 0, 0, 0.15);
    border-radius: 4px;
}
.wa-forward-item {
    display: flex;
    align-items: center;
    padding: 9px 16px;
    cursor: pointer;
    user-select: none;
    transition: background-color 0.12s;
}
.wa-forward-item:hover {
    background-color: #f5f6f6;
}
.wa-forward-item.is-checked {
    background-color: #eef7f4;
}
.wa-custom-checkbox {
    width: 20px;
    height: 20px;
    border: 2px solid #8696a0;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
    flex-shrink: 0;
    background: #ffffff;
    transition: all 0.15s;
}
.wa-forward-item.is-checked .wa-custom-checkbox {
    background-color: #00a884;
    border-color: #00a884;
    color: #ffffff;
}
.wa-custom-checkbox i {
    font-size: 13px;
    font-weight: 700;
    display: none;
}
.wa-forward-item.is-checked .wa-custom-checkbox i {
    display: block;
}
.wa-avatar-circle {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 14px;
    margin-right: 12px;
    flex-shrink: 0;
    color: #ffffff;
    background-color: #128c7e;
    overflow: hidden;
}
.wa-avatar-client {
    background-color: #1e3a8a !important;
}
.wa-avatar-circle img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.wa-item-info {
    flex: 1;
    min-width: 0;
}
.wa-item-title {
    font-size: 14.5px;
    font-weight: 600;
    color: #111b21;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.wa-item-subtitle {
    font-size: 12px;
    color: #667781;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.wa-forward-footer {
    background: #f0f2f5;
    border-top: 1px solid #e9edef;
    padding: 10px 16px 12px 16px;
}
.wa-forward-thumb {
    width: 44px;
    height: 44px;
    border-radius: 8px;
    border: 1px solid #d1d7db;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
}
.wa-forward-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.wa-forward-send-btn {
    width: 46px;
    height: 46px;
    border-radius: 50%;
    background-color: #00a884;
    border: none;
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(0, 168, 132, 0.4);
    transition: transform 0.15s, background-color 0.15s, opacity 0.2s;
    opacity: 0.5;
    flex-shrink: 0;
}
.wa-forward-send-btn.is-active {
    opacity: 1;
    cursor: pointer;
}
.wa-forward-send-btn.is-active:hover {
    background-color: #008f6f;
    transform: scale(1.05);
}
.wa-forward-send-btn:disabled {
    cursor: not-allowed;
    opacity: 0.5;
}
</style>

<div class="modal fade wa-forward-modal-wrapper" id="modalWhatsAppForward" tabindex="-1" aria-labelledby="modalWhatsAppForwardLabel" aria-hidden="true" style="z-index: 1065;">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px; margin: 1.5rem auto;">
        <div class="modal-content">
            
            <!-- WhatsApp Forward Header -->
            <div class="wa-forward-header">
                <div class="d-flex align-items-center gap-3">
                    <button type="button" class="wa-forward-close-btn" data-bs-dismiss="modal" aria-label="Close">
                        <i class="ri-close-line fs-4"></i>
                    </button>
                    <h6 class="mb-0 fw-semibold" style="font-size: 16px; color: #111b21;" id="modalWhatsAppForwardLabel">
                        Forward message to
                    </h6>
                </div>
            </div>

            <!-- WhatsApp Search Bar -->
            <div class="wa-forward-search-wrap">
                <div class="wa-forward-search-box" id="waForwardSearchBox">
                    <i class="ri-search-line" style="color: #8696a0; font-size: 15px;"></i>
                    <input type="text" id="waForwardSearchInput" class="wa-forward-search-input" placeholder="Search name, number or @username" autocomplete="off">
                    <button type="button" id="waForwardClearSearch" class="btn p-0 border-0 shadow-none d-none text-muted" style="line-height:1;">
                        <i class="ri-close-circle-fill" style="font-size: 15px;"></i>
                    </button>
                </div>
            </div>

            <!-- Recent Chats Heading -->
            <div class="wa-forward-section-title">
                Recent chats
            </div>

            <!-- Scrollable Chats List -->
            <div id="waForwardChatsList" class="wa-forward-chats-scroll">
                @if(isset($clientProjects) && count($clientProjects) > 0)
                    @foreach($clientProjects as $cp)
                        @php
                            $initials = strtoupper(mb_substr($cp->project_name, 0, 2));
                        @endphp
                        <div class="wa-forward-item" data-key="{{ $cp->id }}_team" data-pid="{{ $cp->id }}" data-channel="team" data-name="{{ $cp->project_name }} (Team)">
                            <div class="wa-custom-checkbox">
                                <i class="ri-check-line"></i>
                            </div>
                            <div class="wa-avatar-circle">
                                {{ $initials }}
                            </div>
                            <div class="wa-item-info">
                                <div class="wa-item-title">{{ $cp->project_name }}</div>
                                <div class="wa-item-subtitle">👥 Project Team Group • Client Linked</div>
                            </div>
                        </div>
                        <div class="wa-forward-item" data-key="{{ $cp->id }}_client" data-pid="{{ $cp->id }}" data-channel="client" data-name="{{ $cp->project_name }} (Client)">
                            <div class="wa-custom-checkbox">
                                <i class="ri-check-line"></i>
                            </div>
                            <div class="wa-avatar-circle wa-avatar-client">
                                <i class="ri-shake-hands-line"></i>
                            </div>
                            <div class="wa-item-info">
                                <div class="wa-item-title">{{ $cp->project_name }}</div>
                                <div class="wa-item-subtitle">🤝 Client Chat Group</div>
                            </div>
                        </div>
                    @endforeach
                @endif

                @if(isset($allProjects) && count($allProjects) > 0)
                    @foreach($allProjects as $ap)
                        @if(!isset($clientProjects) || !$clientProjects->contains('id', $ap->id))
                            @php
                                $initials = strtoupper(mb_substr($ap->project_name, 0, 2));
                            @endphp
                            <div class="wa-forward-item" data-key="{{ $ap->id }}_team" data-pid="{{ $ap->id }}" data-channel="team" data-name="{{ $ap->project_name }}">
                                <div class="wa-custom-checkbox">
                                    <i class="ri-check-line"></i>
                                </div>
                                <div class="wa-avatar-circle">
                                    {{ $initials }}
                                </div>
                                <div class="wa-item-info">
                                    <div class="wa-item-title">{{ $ap->project_name }}</div>
                                    <div class="wa-item-subtitle">👥 Project Team Group</div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>

            <!-- WhatsApp Sticky Footer -->
            <div class="wa-forward-footer">
                <!-- Row 1: Document thumbnail + Add a message input -->
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div id="waForwardDocThumb" class="wa-forward-thumb">
                        <i class="ri-file-text-fill fs-4 text-primary" id="waForwardDocIcon"></i>
                    </div>
                    <div class="flex-grow-1">
                        <input type="text" id="waForwardMessageNote" class="form-control shadow-none" placeholder="Add a message..." style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13.5px; padding: 8px 12px;">
                    </div>
                </div>

                <!-- Row 2: Selected names summary + Iconic Round Green Send Button -->
                <div class="d-flex align-items-center justify-content-between pt-1">
                    <div class="min-w-0 pe-2" style="flex: 1;">
                        <div id="waForwardSelectedNames" class="text-truncate fw-medium" style="font-size: 13px; color: #3b4a54;">
                            Select chats to forward
                        </div>
                    </div>
                    <button type="button" id="btnSubmitWhatsAppForward" class="wa-forward-send-btn" disabled title="Send">
                        <i class="ri-send-plane-2-fill fs-5" style="margin-left: 2px;"></i>
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
(function() {
    let currentForwardDoc = null;
    let selectedChatKeys = new Set();
    let selectedChatNames = [];

    // Search focus toggle styling
    const searchInput = document.getElementById('waForwardSearchInput');
    const searchBox = document.getElementById('waForwardSearchBox');
    const clearSearchBtn = document.getElementById('waForwardClearSearch');

    if (searchInput && searchBox) {
        searchInput.addEventListener('focus', () => searchBox.classList.add('has-focus'));
        searchInput.addEventListener('blur', () => searchBox.classList.remove('has-focus'));
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            if (clearSearchBtn) clearSearchBtn.classList.toggle('d-none', !query);
            
            document.querySelectorAll('#waForwardChatsList .wa-forward-item').forEach(item => {
                const name = (item.getAttribute('data-name') || '').toLowerCase();
                item.style.display = name.includes(query) ? 'flex' : 'none';
            });
        });
    }

    if (clearSearchBtn && searchInput) {
        clearSearchBtn.addEventListener('click', function() {
            searchInput.value = '';
            searchInput.dispatchEvent(new Event('input'));
            searchInput.focus();
        });
    }

    // Toggle chat selection on click
    document.addEventListener('click', function(e) {
        const item = e.target.closest('.wa-forward-item');
        if (!item) return;

        const key = item.getAttribute('data-key');
        const name = item.getAttribute('data-name');
        if (!key) return;

        if (selectedChatKeys.has(key)) {
            selectedChatKeys.delete(key);
            item.classList.remove('is-checked');
            selectedChatNames = selectedChatNames.filter(n => n.key !== key);
        } else {
            selectedChatKeys.add(key);
            item.classList.add('is-checked');
            selectedChatNames.push({ key: key, name: name });
        }

        updateForwardFooter();
    });

    function updateForwardFooter() {
        const sendBtn = document.getElementById('btnSubmitWhatsAppForward');
        const summaryEl = document.getElementById('waForwardSelectedNames');

        if (selectedChatKeys.size === 0) {
            if (summaryEl) summaryEl.textContent = 'Select chats to forward';
            if (sendBtn) {
                sendBtn.disabled = true;
                sendBtn.classList.remove('is-active');
            }
        } else {
            const namesText = selectedChatNames.map(n => n.name).join(', ');
            if (summaryEl) summaryEl.textContent = namesText;
            if (sendBtn) {
                sendBtn.disabled = false;
                sendBtn.classList.add('is-active');
            }
        }
    }

    // Global method to open this modal
    window.openWhatsAppForwardModal = function(docData) {
        currentForwardDoc = docData;
        selectedChatKeys.clear();
        selectedChatNames = [];
        updateForwardFooter();

        // Clear search & reset list
        if (searchInput) searchInput.value = '';
        if (clearSearchBtn) clearSearchBtn.classList.add('d-none');
        document.querySelectorAll('#waForwardChatsList .wa-forward-item').forEach(item => {
            item.classList.remove('is-checked');
            item.style.display = 'flex';
        });

        // Reset note
        const noteInput = document.getElementById('waForwardMessageNote');
        if (noteInput) noteInput.value = '';

        // Update Document Thumbnail
        const thumbEl = document.getElementById('waForwardDocThumb');
        const title = docData.title || 'Document';
        const ext = (docData.ext || '').toLowerCase().replace('.', '');
        const imageExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];

        if (thumbEl) {
            if (imageExts.includes(ext) && docData.url) {
                thumbEl.innerHTML = `<img src="${docData.url}" alt="${title}">`;
            } else if (ext === 'pdf') {
                thumbEl.innerHTML = `<i class="ri-file-pdf-fill fs-4 text-danger"></i>`;
            } else if (['doc', 'docx'].includes(ext)) {
                thumbEl.innerHTML = `<i class="ri-file-word-fill fs-4 text-primary"></i>`;
            } else {
                thumbEl.innerHTML = `<i class="ri-file-text-fill fs-4 text-secondary"></i>`;
            }
        }

        const modalEl = document.getElementById('modalWhatsAppForward');
        if (modalEl) {
            const inst = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
            inst.show();
        }
    };

    // Send Button Action
    const submitBtn = document.getElementById('btnSubmitWhatsAppForward');
    if (submitBtn) {
        submitBtn.addEventListener('click', function() {
            if (!currentForwardDoc || selectedChatKeys.size === 0) return;

            const targets = Array.from(selectedChatKeys);
            const note = document.getElementById('waForwardMessageNote')?.value || '';
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || document.querySelector('input[name="_token"]')?.value;

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm text-white"></span>';

            fetch(`/clients/documents/${currentForwardDoc.id}/share-to-chat`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    targets: targets,
                    note: note
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    submitBtn.innerHTML = '<i class="ri-check-line fs-5"></i>';
                    
                    // Close modal and redirect directly to Chat module in same tab!
                    const modalEl = document.getElementById('modalWhatsAppForward');
                    if (modalEl) {
                        const inst = bootstrap.Modal.getInstance(modalEl);
                        if (inst) inst.hide();
                    }
                    
                    window.location.href = data.chat_url || '/project-chats';
                } else {
                    alert(data.message || 'Failed to forward document.');
                    submitBtn.disabled = false;
                    submitBtn.classList.add('is-active');
                    submitBtn.innerHTML = '<i class="ri-send-plane-2-fill fs-5" style="margin-left: 2px;"></i>';
                }
            })
            .catch(err => {
                console.error(err);
                alert('An error occurred while forwarding the document.');
                submitBtn.disabled = false;
                submitBtn.classList.add('is-active');
                submitBtn.innerHTML = '<i class="ri-send-plane-2-fill fs-5" style="margin-left: 2px;"></i>';
            });
        });
    }
})();
</script>
