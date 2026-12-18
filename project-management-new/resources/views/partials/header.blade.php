<div class="header">

    <div class="left-section">
        <div class="toggle-btn" id="sidebarToggleBtn" role="button" tabindex="0" title="Toggle Sidebar">
            <i class="ri-menu-line"></i>
        </div>

        <div class="welcome">
            <h2 class="text-truncate mb-0" style="max-width: 220px;">Welcome {{ Auth::user()->name }}!</h2>
            <p class="d-none d-sm-block mb-0">Today is {{ date('l, d M Y') }}</p>
        </div>
    </div>

    <div class="top-right d-flex align-items-center">

        {{-- ================= MULTI-TENANT COMPANY SWITCHER FOR SUPER ADMIN ================= --}}
        @if(Auth::user()->is_admin === 'ADM')
            @php
                $activeCompany = \App\Services\TenantManager::getActiveCompany();
                $allCompanies = \App\Services\TenantManager::getAllCompanies();
            @endphp
            <div class="company-switcher-wrapper me-3">
                <div class="dropdown">
                    <button class="btn btn-sm company-switcher-btn dropdown-toggle d-flex align-items-center gap-2 fw-semibold px-3 py-1 rounded-pill" type="button" id="tenantSwitcherBtn" data-bs-toggle="dropdown" aria-expanded="false" style="height:36px;">
                        <i class="ri-building-line switcher-icon fs-5"></i>
                        <span class="switcher-text d-none d-md-inline text-truncate" style="max-width:180px;">
                            {{ $activeCompany ? $activeCompany->name : 'All Companies (Global)' }}
                        </span>
                        @if($activeCompany)
                            <span class="badge switcher-badge rounded-pill">{{ $activeCompany->company_code }}</span>
                        @else
                            <span class="badge bg-secondary text-white rounded-pill" style="font-size:10px;">Master View</span>
                        @endif
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end company-switcher-menu shadow border-0" aria-labelledby="tenantSwitcherBtn">
                        <li class="dropdown-header text-uppercase text-muted fw-bold px-2 py-1" style="font-size:11px;">
                            <i class="ri-exchange-line me-1"></i> Switch Active Company
                        </li>
                        <li>
                            <form action="{{ route('tenant.switch') }}" method="POST">
                                @csrf
                                <input type="hidden" name="company_id" value="all">
                                <button type="submit" class="company-switcher-item {{ !$activeCompany ? 'active' : '' }}">
                                    <span><i class="ri-global-line me-2"></i> All Companies (Global View)</span>
                                    @if(!$activeCompany)<i class="ri-check-line"></i>@endif
                                </button>
                            </form>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <div style="max-height: 260px; overflow-y: auto;">
                            @foreach($allCompanies as $comp)
                                <li>
                                    <form action="{{ route('tenant.switch') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="company_id" value="{{ $comp->id }}">
                                        <button type="submit" class="company-switcher-item {{ $activeCompany && $activeCompany->id === $comp->id ? 'active' : '' }}">
                                            <div class="d-flex align-items-center gap-2 text-truncate">
                                                <i class="ri-building-2-line text-primary"></i>
                                                <span class="text-truncate" style="max-width:160px;">{{ $comp->name }}</span>
                                            </div>
                                            <span class="code-badge">
                                                {{ $comp->company_code }}
                                            </span>
                                        </button>
                                    </form>
                                </li>
                            @endforeach
                        </div>
                    </ul>
                </div>
            </div>
        @elseif(Auth::user()->is_admin === 'COM')
            <div class="me-3 d-none d-md-flex align-items-center gap-2 px-3 py-1 bg-primary-subtle text-primary border border-primary-subtle rounded-pill fw-semibold small" style="height:34px;">
                <i class="ri-building-line"></i>
                <span>{{ Auth::user()->name }}</span>
                <span class="badge bg-primary text-white" style="font-size:10px;">{{ Auth::user()->company_code }}</span>
            </div>
        @endif

        <!-- Notification Bell -->
    <div class="notification-wrapper">
    
        <div class="notification-bell" onclick="toggleNotificationDropdown()">
            <i class="ri-notification-3-line"></i>
    
            <span class="notification-count" id="notificationCount" style="display:none;">0</span>
        </div>
    
        <div class="notification-dropdown" id="notificationDropdown">
    
            <div class="notification-header d-flex justify-content-between align-items-center gap-1">
                <span>Notifications</span>
                <div class="d-flex align-items-center gap-1">
                    <button type="button" id="markAllReadBtn" onclick="markAllNotificationsRead()"
                        style="display:none; font-size:11px; padding:2px 8px; border-radius:12px; border:1px solid #198754; background:#e9f7ef; color:#198754; cursor:pointer; font-weight:600;">
                        ✓ Mark all read
                    </button>
                    <button type="button" id="enableDesktopNotifBtn" onclick="requestDesktopNotif()"
                        style="display:none; font-size:11px; padding:2px 8px; border-radius:12px; border:1px solid #0d6efd; background:#eef6ff; color:#0d6efd; cursor:pointer;">
                        🔔 Enable Alerts
                    </button>
                </div>
            </div>
    
            <div id="notificationList">
    
                <div class="notification-empty">
                    No notifications
                </div>
    
            </div>
    
        </div>
    
    </div>
        
        <div class="profile profile-dropdown-wrapper" onclick="toggleProfileDropdown()">

  @php
$user = Auth::user();

$img = asset('assets/images/dummy-user.png'); 

if ($user->image) {

    switch ($user->is_admin) {

        case 'ADM':
            $path = 'uploads/employees/' . $user->image;
            break;

        case 'COM':
            $path = 'uploads/company/' . $user->image;
            break;

        case 'EMP':
            $path = 'uploads/employees/' . $user->image;
            break;

        case 'CLI':
            $path = 'uploads/client/' . $user->image;
            break;

        default:
            $path = null;
            break;
    }

    // check file exist
    if ($path && file_exists(public_path($path))) {
        $img = asset($path);
    }
}
@endphp

<img src="{{ $img }}" alt="profile-img" class="header-profile-img">
            <div class="d-none d-md-block">
                <div class="profile-name">
                    {{ Auth::user()->name }}
                </div>
                <div class="profile-role">
                   {{ Auth::user()->role->role_name ?? 'User' }}
                </div>
            </div>

            <!-- Dropdown -->
            <div class="profile-menu" id="profileDropdown">
                <ul>
                    <li><a href="{{ route('profile') }}"><i class="ri-user-3-line me-2 text-primary"></i> My Profile</a></li>
                    @php
                        $userCanSeeCompanies = Auth::user()->is_admin === 'ADM';
                        if (!$userCanSeeCompanies) {
                            $userHdrPerm = DB::table('permissions')->where('role_id', Auth::user()->role_id)->first();
                            $userCanSeeCompanies = $userHdrPerm && ($userHdrPerm->company_show == 2 || $userHdrPerm->all_company_view == 2);
                        }
                    @endphp
                    @if($userCanSeeCompanies)
                        <li><a href="{{ route('companies.index') }}"><i class="ri-building-line me-2 text-info"></i> My Companies</a></li>
                    @elseif(Auth::user()->is_admin === 'COM')
                        <li><a href="{{ route('companies.edit', Auth::user()->id) }}"><i class="ri-building-line me-2 text-info"></i> My Company Profile</a></li>
                    @endif
                    <li><a href="{{ route('change_password.form') }}"><i class="ri-lock-password-line me-2 text-warning"></i> Change Password</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" id="globalLogoutForm">
                            @csrf
                            <input type="hidden" name="fcm_token" id="logoutFcmTokenInput" value="">
                            <button type="submit"><i class="ri-logout-box-r-line me-2 text-danger"></i> Logout</button>
                        </form>
                    </li>
                </ul>
            </div>

        </div>
    </div>

</div>
<script>
function toggleProfileDropdown() {
    const dropdown = document.getElementById("profileDropdown");
    if (!dropdown) return;

    dropdown.style.display =
        dropdown.style.display === "block" ? "none" : "block";
}

document.addEventListener("click", function (e) {
    const wrapper = document.querySelector(".profile-dropdown-wrapper");
    const dropdown = document.getElementById("profileDropdown");

    if (!wrapper || !dropdown) return;

    if (!wrapper.contains(e.target)) {
        dropdown.style.display = "none";
    }
});
</script>

<script>

function toggleNotificationDropdown() {

    const dropdown = document.getElementById("notificationDropdown");

    dropdown.style.display =
        dropdown.style.display === "block" ? "none" : "block";
}


/* =========================
   Generate Notifications
========================= */

async function generateNotifications() {

    try {

        const resp = await fetch("{{ route('notifications.generate') }}", {
            credentials: 'same-origin',
            cache: 'no-store',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        if (!resp.ok || resp.redirected) return;

        loadNotifications();

    } catch (error) {

        console.log(error);

    }
}


/* =========================
   Load Notifications
========================= */

async function loadNotifications() {

    try {

        const response = await fetch("{{ route('notifications.list') }}", {
            credentials: 'same-origin',
            cache: 'no-store',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        if (response.status === 401 || response.redirected || !response.ok) {
            return;
        }

        const contentType = response.headers.get('content-type') || '';
        if (!contentType.includes('application/json')) {
            return;
        }

        const data = await response.json();

        const notificationList =
            document.getElementById("notificationList");

        const notificationCount =
            document.getElementById("notificationCount");
        const markAllBtn = document.getElementById("markAllReadBtn");

        const unreadNum = parseInt(data.unread_count || 0, 10);
        notificationCount.innerText = unreadNum > 99 ? '99+' : String(unreadNum);

        if (unreadNum <= 0) {
            notificationCount.style.display = "none";
            if (markAllBtn) markAllBtn.style.display = "none";
        } else {
            notificationCount.style.display = "flex";
            if (markAllBtn) markAllBtn.style.display = "inline-block";
        }

        if (data.notifications.length === 0) {

            notificationList.innerHTML = `
                <div class="notification-empty">
                    No notifications
                </div>
            `;

            return;
        }

      let html = '';

        data.notifications.forEach(notification => {
        
            let unreadClass = notification.is_read == 0 ? 'unread' : 'read';
            let targetUrl = (notification.source && notification.source.startsWith('/')) ? notification.source : '';
            let safeMsg = (notification.message || '').replace(/\n/g, "<br>");
        
            html += `
                <div class="notification-item ${unreadClass}"
                     onclick="markAsRead(${notification.id}, '${targetUrl.replace(/'/g, "\\'")}')">
        
    <div class="notification-title">
    ${notification.title}
    </div>
    
    <div class="notification-message">
        ${safeMsg}
    </div>

${notification.reminder_level ? `
    <div style="
        font-size:12px;
        color:#0d6efd;
        margin-top:4px;
        font-weight:600;">
        Reminder ${notification.reminder_level} ( ${notification.reminder_level == 1 ? '15 min' : notification.reminder_level == 2 ? '10 min' : '5 min'} )
    </div>
` : ''}
        
                    ${notification.is_read == 0 ? `<span class="dot"></span>` : ''}
                </div>
            `;
        });

        notificationList.innerHTML = html;

        // Detect ALL newly arrived unread notifications for real-time System Popup + OS Desktop Notification
        if (data.notifications.length > 0) {
            if (window._lastSeenNotifId === undefined) {
                window._lastSeenNotifId = data.notifications[0].id;
            } else {
                const freshList = data.notifications
                    .filter(n => Number(n.id) > Number(window._lastSeenNotifId) && Number(n.is_read) === 0)
                    .reverse();
                if (freshList.length > 0) {
                    window._lastSeenNotifId = Math.max(...freshList.map(n => Number(n.id)));
                    freshList.forEach(n => showSystemNotifPopup(n));
                    if (typeof window.refreshSidebarChatUnread === 'function') {
                        window.refreshSidebarChatUnread();
                    }
                }
            }
        }

    } catch (error) {

        console.log(error);

    }
}

function playNotifBeep() {
    try {
        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        if (!AudioCtx) return;
        const ctx = new AudioCtx();
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.type = 'sine';
        osc.frequency.setValueAtTime(880, ctx.currentTime);
        gain.gain.setValueAtTime(0.06, ctx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.22);
        osc.connect(gain);
        gain.connect(ctx.destination);
        osc.start();
        osc.stop(ctx.currentTime + 0.22);
    } catch (e) {}
}

function requestDesktopNotif() {
    if ('Notification' in window) {
        Notification.requestPermission().then(perm => {
            const btn = document.getElementById('enableDesktopNotifBtn');
            if (btn && perm !== 'default') btn.style.display = 'none';
            if (perm === 'granted' && typeof window.initFirebasePush === 'function') {
                window.initFirebasePush();
            }
        });
    }
}

function showSystemNotifPopup(notif) {
    window._shownNotifKeys = window._shownNotifKeys || new Set();
    const dedupeKey = notif.id ? ('id_' + notif.id) : ('msg_' + (notif.title || '') + '_' + (notif.message || ''));
    if (window._shownNotifKeys.has(dedupeKey)) return;
    window._shownNotifKeys.add(dedupeKey);
    if (window._shownNotifKeys.size > 100) window._shownNotifKeys.clear();

    const targetUrl = (notif.source && notif.source.startsWith('/')) ? notif.source : '';
    playNotifBeep();

    // 1. OS / Browser Desktop Notification (works even when tab is minimized!)
    if ('Notification' in window && Notification.permission === 'granted') {
        try {
            const sysN = new Notification(notif.title || 'ACT T CONNECT Notification', {
                body: notif.message || 'New notification',
                icon: "{{ asset('assets/images/icons/icon.jpeg') }}",
                tag: dedupeKey,
            });
            sysN.onclick = function () {
                window.focus();
                if (notif.id) {
                    markAsRead(notif.id, targetUrl);
                } else if (targetUrl) {
                    window.location.href = targetUrl;
                }
            };
        } catch (e) {}
    }

    // 2. Floating In-App WhatsApp-style System Toast
    let container = document.getElementById('liveNotifToastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'liveNotifToastContainer';
        container.style.cssText = 'position:fixed; bottom:24px; right:24px; z-index:10050; display:flex; flex-direction:column; gap:10px; max-width:340px;';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.style.cssText = 'background:#075E54; color:#fff; padding:14px 16px; border-radius:12px; box-shadow:0 10px 28px rgba(0,0,0,0.22); cursor:pointer; border-left:4px solid #25D366;';
    toast.innerHTML = `
        <div style="font-weight:700; font-size:13px; margin-bottom:4px;">${notif.title || 'Notification'}</div>
        <div style="font-size:12px; opacity:0.92;">${(notif.message || '').substring(0, 140)}</div>
        ${targetUrl ? '<div style="font-size:11px; color:#a7f3d0; margin-top:6px;">Click to open →</div>' : ''}
    `;
    toast.onclick = function () {
        toast.remove();
        if (notif.id) {
            markAsRead(notif.id, targetUrl);
        } else if (targetUrl) {
            window.location.href = targetUrl;
        }
    };
    container.appendChild(toast);
    setTimeout(() => { if (toast.parentNode) toast.remove(); }, 7500);
}


/* =========================
   Mark As Read
========================= */

async function markAsRead(id, redirectUrl = '') {

    try {

        const resp = await fetch(`/notifications/read/${id}`, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN':
                    document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });

        if (resp.ok) {
            const res = await resp.json();
            const badge = document.getElementById("notificationCount");
            const markAllBtn = document.getElementById("markAllReadBtn");
            const rem = parseInt((res && res.unread_count !== undefined) ? res.unread_count : 0, 10);
            if (badge) {
                badge.innerText = rem > 99 ? '99+' : String(rem);
                badge.style.display = rem <= 0 ? 'none' : 'flex';
            }
            if (markAllBtn) {
                markAllBtn.style.display = rem <= 0 ? 'none' : 'inline-block';
            }
        }

        if (redirectUrl) {
            window.location.href = redirectUrl;
            return;
        }

        loadNotifications();

    } catch (error) {

        console.log(error);

    }
}

async function markAllNotificationsRead() {
    try {
        const resp = await fetch("{{ route('notifications.readAll') }}", {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN':
                    document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        if (resp.ok) {
            const badge = document.getElementById("notificationCount");
            const markAllBtn = document.getElementById("markAllReadBtn");
            if (badge) {
                badge.innerText = '0';
                badge.style.display = 'none';
            }
            if (markAllBtn) {
                markAllBtn.style.display = 'none';
            }
            loadNotifications();
        }
    } catch (error) {
        console.log(error);
    }
}


/* =========================
   Auto Load, Live Real-Time Poll, Firebase FCM & Persistent Session Keep-Alive
========================= */

document.addEventListener("DOMContentLoaded", function () {

    if ('Notification' in window && Notification.permission === 'default') {
        const btn = document.getElementById('enableDesktopNotifBtn');
        if (btn) btn.style.display = 'inline-block';
    }

    generateNotifications();
    // Ultra-responsive 4-second live notification poll
    setInterval(loadNotifications, 4000);

    // Silent Session Keep-Alive + CSRF Token auto-refresh every 10 minutes (prevents auto-logout & 419 errors)
    async function sessionKeepAlive() {
        try {
            const resp = await fetch("{{ route('session.keepAlive') }}", {
                credentials: 'same-origin',
                cache: 'no-store',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (!resp.ok || resp.redirected) return;
            const res = await resp.json();
            if (res && res.csrf_token) {
                const meta = document.querySelector('meta[name="csrf-token"]');
                if (meta) meta.setAttribute('content', res.csrf_token);
                document.querySelectorAll('input[name="_token"]').forEach(el => { el.value = res.csrf_token; });
                if (window.jQuery && jQuery.ajaxSetup) {
                    jQuery.ajaxSetup({ headers: { 'X-CSRF-TOKEN': res.csrf_token } });
                }
            }
        } catch (e) {}
    }
    setInterval(sessionKeepAlive, 10 * 60 * 1000);

    @php
        $hdrPerm = DB::table('permissions')->where('role_id', Auth::user()->role_id)->first();
        $showHdrChatPoll = Auth::user()->is_admin == 'ADM'
            || Auth::user()->is_admin == 'EMP'
            || (Auth::user()->is_admin == 'CLI' && $hdrPerm && $hdrPerm->project_client_chat_access == 2);
    @endphp
    @if($showHdrChatPoll)
    window.updateSidebarChatBadge = function (total) {
        const badge = document.getElementById('sidebarChatUnreadBadge');
        const link = document.getElementById('sidebarChatsLink');
        const n = Math.max(0, parseInt(total || 0, 10) || 0);
        if (badge) {
            if (n > 0) {
                badge.textContent = n > 99 ? '99+' : String(n);
                badge.classList.remove('d-none');
                badge.setAttribute('aria-label', n + ' unread messages');
            } else {
                badge.textContent = '0';
                badge.classList.add('d-none');
                badge.setAttribute('aria-label', '0 unread messages');
            }
        }
        if (link) {
            link.setAttribute('title', n > 0 ? (n + ' unread chat message(s)') : 'Chats');
        }
    };

    window.refreshSidebarChatUnread = async function () {
        try {
            const resp = await fetch("{{ route('project-chats.unreadCount') }}", {
                credentials: 'same-origin',
                cache: 'no-store',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (!resp.ok || resp.redirected) return;
            const res = await resp.json();
            if (!res || !res.success) return;
            window.updateSidebarChatBadge(res.total_unread || 0);
        } catch (e) {}
    };

    window.refreshSidebarChatUnread();
    setInterval(window.refreshSidebarChatUnread, 4000);
    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) window.refreshSidebarChatUnread();
    });
    window.addEventListener('focus', function () {
        window.refreshSidebarChatUnread();
    });
    @endif

    // Restore cached FCM token into Logout hidden field if available
    const savedTok = localStorage.getItem('actt_fcm_token');
    const logoutTokInput = document.getElementById('logoutFcmTokenInput');
    if (savedTok && logoutTokInput) {
        logoutTokInput.value = savedTok;
    }

    const logoutForm = document.getElementById('globalLogoutForm');
    if (logoutForm) {
        logoutForm.addEventListener('submit', function () {
            localStorage.removeItem('actt_fcm_token');
        });
    }

});
</script>

{{-- Firebase Cloud Messaging Real-Time Push Client (project-management-90c49) --}}
<script src="https://www.gstatic.com/firebasejs/10.14.1/firebase-app-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/10.14.1/firebase-messaging-compat.js"></script>
<script>
(function () {
    const fbConfig = {
        apiKey: @json(config('firebase.api_key')),
        authDomain: @json(config('firebase.auth_domain')),
        projectId: @json(config('firebase.project_id')),
        storageBucket: @json(config('firebase.storage_bucket')),
        messagingSenderId: @json(config('firebase.messaging_sender_id')),
        appId: @json(config('firebase.app_id'))
    };
    const vapidKey = @json(config('firebase.vapid_key', ''));

    window.initFirebasePush = async function () {
        if (typeof firebase === 'undefined' || !('serviceWorker' in navigator) || !('Notification' in window)) {
            return;
        }
        try {
            if (!firebase.apps.length) {
                firebase.initializeApp(fbConfig);
            }
            const swReg = await navigator.serviceWorker.register('/firebase-messaging-sw.js');
            if (!firebase.messaging.isSupported || !firebase.messaging.isSupported()) {
                return;
            }
            const messaging = firebase.messaging();

            // Foreground real-time FCM push handler
            messaging.onMessage(function (payload) {
                const n = payload.notification || {};
                const d = payload.data || {};
                showSystemNotifPopup({
                    id: null,
                    title: n.title || d.title || 'ACT T CONNECT Notification',
                    message: n.body || d.body || '',
                    source: d.source || '/dashboard'
                });
                loadNotifications();
                if (typeof window.refreshSidebarChatUnread === 'function') {
                    window.refreshSidebarChatUnread();
                }
            });

            // Register device push token when permission granted & VAPID key configured
            if (Notification.permission === 'granted' && vapidKey) {
                const token = await messaging.getToken({
                    vapidKey: vapidKey,
                    serviceWorkerRegistration: swReg
                });
                if (token) {
                    localStorage.setItem('actt_fcm_token', token);
                    const logoutTokInput = document.getElementById('logoutFcmTokenInput');
                    if (logoutTokInput) logoutTokInput.value = token;

                    await fetch("{{ route('notifications.fcm.register') }}", {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            token: token,
                            device_info: navigator.userAgent.substring(0, 180)
                        })
                    });
                }
            }
        } catch (e) {
            // Live polling + OS Desktop Notification fallback continues working seamlessly
        }
    };

    document.addEventListener('DOMContentLoaded', function () {
        window.initFirebasePush();
    });
})();
</script>
<script>


/* =========================
   Close Dropdown Outside
========================= */

document.addEventListener("click", function (e) {

    const wrapper =
        document.querySelector(".notification-wrapper");

    const dropdown =
        document.getElementById("notificationDropdown");

    if (!wrapper.contains(e.target)) {

        dropdown.style.display = "none";
    }

});

</script>