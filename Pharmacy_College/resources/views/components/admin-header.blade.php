@php
    $user = Auth::user();
    $words = preg_split('/\s+/', trim(preg_replace('/^(Dr\.|Mr\.|Mrs\.|Ms\.|Prof\.)\s+/i', '', $user->name)));
    $initials = strtoupper(substr($words[0] ?? 'P', 0, 1) . substr($words[1] ?? '', 0, 1));

    \App\Services\NotificationService::syncSystemAlerts();
    $notifications = \App\Models\CollegeNotification::latest('id')->take(20)->get();
    $unreadCount = \App\Models\CollegeNotification::unread()->count();
    $unreadItems = $notifications->whereNull('read_at');

    $allCount = $unreadItems->count();
    $taskCount = $unreadItems->where('type', 'task')->count();
    $labCount = $unreadItems->where('type', 'lab')->count();
    $enquiryCount = $unreadItems->whereIn('type', ['enquiry', 'contact'])->count();
    $ticketCount = $unreadItems->where('type', 'ticket')->count();
@endphp

<div class="topbar">
   <nav class="navbar navbar-expand-lg navbar-light">
      <div class="full d-flex align-items-center justify-content-between">
         <div class="d-flex align-items-center">
            <button type="button" id="sidebarCollapse" class="sidebar_toggle" aria-label="Toggle Sidebar">
               <i class="fa-solid fa-bars"></i>
            </button>
            <div class="ml-3 d-none d-md-flex align-items-center" style="gap:10px;">
               <span style="color:#fff; font-weight:700; font-size:16px; font-family:'Outfit',sans-serif;">SR Group of Institutions — College of Pharmacy</span>
               <span class="badge" style="background:rgba(240,187,11,0.16); color:#f0bb0b; border:1px solid rgba(240,187,11,0.45); font-size:12px !important; font-weight:600; padding:5px 11px !important; border-radius:999px;">
                  <i class="fa-solid fa-shield-halved mr-1"></i>PCI Approved &bull; AKTU &amp; BTE UP
               </span>
            </div>
         </div>

         <div class="right_topbar">
            <div class="icon_info d-flex align-items-center">
               {{-- Working Database-Backed Notification Center --}}
               <ul class="notif-ul">
                  <li class="dropdown notif-dropdown">
                     <a class="notif-bell-btn" data-toggle="dropdown" data-display="static" href="#" aria-label="Notifications" aria-expanded="false">
                        <i class="fa-solid fa-bell"></i>
                        <span id="notifBadgeCount" class="notif-count-badge {{ $unreadCount > 0 ? '' : 'd-none' }}">
                           {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                        </span>
                     </a>

                     <div class="dropdown-menu dropdown-menu-right notif-popover" onclick="event.stopPropagation();">
                        {{-- Popover Header --}}
                        <div class="notif-pop-header">
                           <div>
                              <h6>Notification Center</h6>
                              <small id="notifHeaderSubtitle">{{ $unreadCount }} unread alert(s)</small>
                           </div>
                           <button type="button" id="notifMarkAllBtn" class="notif-mark-all-btn">
                              <i class="fa-solid fa-check-double mr-1"></i> Mark all read
                           </button>
                        </div>

                        {{-- Category Filter Tabs --}}
                        <div class="notif-tabs" role="tablist">
                           <button type="button" class="notif-tab active" data-notif-filter="all">All<span class="notif-tab-cnt {{ $allCount > 0 ? '' : 'd-none' }}" data-cnt="all"> ({{ $allCount }})</span></button>
                           <button type="button" class="notif-tab" data-notif-filter="task">Tasks<span class="notif-tab-cnt {{ $taskCount > 0 ? '' : 'd-none' }}" data-cnt="task"> ({{ $taskCount }})</span></button>
                           <button type="button" class="notif-tab" data-notif-filter="lab">Labs<span class="notif-tab-cnt {{ $labCount > 0 ? '' : 'd-none' }}" data-cnt="lab"> ({{ $labCount }})</span></button>
                           <button type="button" class="notif-tab" data-notif-filter="enquiry">Leads<span class="notif-tab-cnt {{ $enquiryCount > 0 ? '' : 'd-none' }}" data-cnt="enquiry"> ({{ $enquiryCount }})</span></button>
                           <button type="button" class="notif-tab" data-notif-filter="ticket">Tickets<span class="notif-tab-cnt {{ $ticketCount > 0 ? '' : 'd-none' }}" data-cnt="ticket"> ({{ $ticketCount }})</span></button>
                        </div>

                        {{-- Notification Feed --}}
                        <div class="notif-feed" id="notifFeedContainer">
                           @forelse($notifications as $n)
                              @php
                                 $filterType = $n->type === 'contact' ? 'enquiry' : $n->type;
                                 $iconMap = [
                                    'task' => ['fa-clock', 'notif-icon-red'],
                                    'lab' => ['fa-flask-vial', 'notif-icon-gold'],
                                    'enquiry' => ['fa-user-plus', 'notif-icon-blue'],
                                    'contact' => ['fa-envelope', 'notif-icon-blue'],
                                    'ticket' => ['fa-headset', 'notif-icon-navy'],
                                    'notice' => ['fa-bullhorn', 'notif-icon-blue'],
                                 ];
                                 [$iconClass, $iconBg] = $iconMap[$n->type] ?? ['fa-bell', 'notif-icon-blue'];
                                 $sevClass = match($n->severity) {
                                    'danger' => 'notif-sev-red',
                                    'warning' => 'notif-sev-gold',
                                    'primary' => 'notif-sev-blue',
                                    default => 'notif-sev-navy',
                                 };
                              @endphp
                              <div class="notif-item {{ $n->read_at === null ? 'is-unread' : '' }}" data-notif-id="{{ $n->id }}" data-notif-type="{{ $filterType }}">
                                 <a href="{{ $n->url }}" class="notif-item-link" data-notif-id="{{ $n->id }}">
                                    <span class="notif-item-icon {{ $iconBg }}"><i class="fa-solid {{ $iconClass }}"></i></span>
                                    <span class="notif-item-body">
                                       <span class="notif-item-title">
                                          @if($n->read_at === null)<span class="notif-unread-dot"></span>@endif
                                          {{ $n->title }}
                                       </span>
                                       <span class="notif-item-sub">{{ $n->message }}</span>
                                    </span>
                                 </a>
                                 <div class="notif-item-actions">
                                    <span class="notif-sev {{ $sevClass }}">{{ $n->severity_label }}</span>
                                    @if($n->read_at === null)
                                       <button type="button" class="notif-single-read-btn" data-notif-id="{{ $n->id }}" title="Mark as read">
                                          <i class="fa-solid fa-check"></i>
                                       </button>
                                    @endif
                                 </div>
                              </div>
                           @empty
                              <div class="notif-empty">
                                 <i class="fa-solid fa-circle-check text-success"></i>
                                 <p class="mb-0">All caught up! No notifications.</p>
                              </div>
                           @endforelse
                        </div>

                        {{-- Popover Footer --}}
                        <div class="notif-pop-footer">
                           <button type="button" id="notifClearReadBtn" class="notif-clear-btn">
                              <i class="fa-solid fa-broom mr-1"></i> Clear read
                           </button>
                           <a href="{{ route('admin.pending-tasks') }}">Pending Board <i class="fa-solid fa-arrow-right ml-1"></i></a>
                        </div>
                     </div>
                  </li>
               </ul>

               {{-- User Profile Pill --}}
               <ul class="user_profile_dd">
                  <li>
                     <a class="dropdown-toggle profile-pill-trigger" href="javascript:void(0)" data-toggle="dropdown" aria-expanded="false">
                        <span class="avatar-circle avatar-circle-sm">{{ $initials }}</span>
                        <span class="name_user">{{ $user->name }}</span>
                        <i class="fa-solid fa-chevron-down profile-caret" aria-hidden="true"></i>
                     </a>
                     <div class="dropdown-menu dropdown-menu-right profile-dropdown-menu">
                        <a class="dropdown-item" href="{{ route('dashboard') }}">
                           <i class="fa-solid fa-chart-pie mr-2 text-primary"></i> Executive Dashboard
                        </a>
                        <a class="dropdown-item" href="{{ route('admin.pending-tasks') }}">
                           <i class="fa-solid fa-list-check mr-2 text-warning"></i> Pending Tasks Board
                        </a>
                        <a class="dropdown-item" href="javascript:void(0)" onclick="document.getElementById('headerLogoutForm').submit();">
                           <i class="fa-solid fa-right-from-bracket mr-2 text-danger"></i> Log Out
                        </a>
                        <form id="headerLogoutForm" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                     </div>
                  </li>
               </ul>
            </div>
         </div>
      </div>
   </nav>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
   const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
   const badgeEl = document.getElementById('notifBadgeCount');
   const subEl = document.getElementById('notifHeaderSubtitle');
   const feedEl = document.getElementById('notifFeedContainer');
   let currentFilter = 'all';

   function updateBadge(count) {
      if (badgeEl) {
         if (count > 0) {
            badgeEl.textContent = count > 9 ? '9+' : String(count);
            badgeEl.classList.remove('d-none');
         } else {
            badgeEl.classList.add('d-none');
         }
      }
      if (subEl) {
         subEl.textContent = count + ' unread alert(s)';
      }
   }

   function applyTabFilter() {
      let visibleCount = 0;
      document.querySelectorAll('.notif-item').forEach(function (row) {
         const match = (currentFilter === 'all' || row.getAttribute('data-notif-type') === currentFilter);
         row.classList.toggle('notif-hidden', !match);
         if (match) visibleCount++;
      });

      let emptyFilterMsg = document.getElementById('notifFilterEmptyMsg');
      if (visibleCount === 0 && feedEl) {
         if (!emptyFilterMsg) {
            emptyFilterMsg = document.createElement('div');
            emptyFilterMsg.id = 'notifFilterEmptyMsg';
            emptyFilterMsg.className = 'notif-empty';
            emptyFilterMsg.innerHTML = '<i class="fa-solid fa-circle-check text-success"></i><p class="mb-0">No notifications in this category.</p>';
            feedEl.appendChild(emptyFilterMsg);
         }
         emptyFilterMsg.style.display = 'block';
      } else if (emptyFilterMsg) {
         emptyFilterMsg.style.display = 'none';
      }
   }

   function renderTabCountMap(counts) {
      Object.keys(counts).forEach(function (k) {
         const span = document.querySelector('[data-cnt="' + k + '"]');
         if (!span) return;
         const val = Number(counts[k] || 0);
         if (val > 0) {
            span.textContent = ' (' + val + ')';
            span.classList.remove('d-none');
         } else {
            span.textContent = '';
            span.classList.add('d-none');
         }
      });
   }

   function refreshTabCounts() {
      const rows = Array.from(document.querySelectorAll('.notif-item.is-unread'));
      const counts = {
         all: rows.length,
         task: rows.filter(r => r.getAttribute('data-notif-type') === 'task').length,
         lab: rows.filter(r => r.getAttribute('data-notif-type') === 'lab').length,
         enquiry: rows.filter(r => ['enquiry', 'contact'].includes(r.getAttribute('data-notif-type'))).length,
         ticket: rows.filter(r => r.getAttribute('data-notif-type') === 'ticket').length,
      };
      renderTabCountMap(counts);
   }

   document.querySelectorAll('.notif-tab').forEach(function (tab) {
      tab.addEventListener('click', function (e) {
         e.preventDefault();
         e.stopPropagation();
         document.querySelectorAll('.notif-tab').forEach(t => t.classList.remove('active'));
         tab.classList.add('active');
         currentFilter = tab.getAttribute('data-notif-filter');
         applyTabFilter();
      });
   });

   async function markSingleRead(id, rowEl) {
      const res = await fetch('/admin/notifications/' + id + '/read', {
         method: 'POST',
         headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
      });
      if (res.ok) {
         const data = await res.json();
         updateBadge(data.unread_count);
         if (rowEl) {
            rowEl.classList.remove('is-unread');
            rowEl.querySelector('.notif-unread-dot')?.remove();
            rowEl.querySelector('.notif-single-read-btn')?.remove();
            refreshTabCounts();
         }
      }
   }

   if (feedEl) {
      feedEl.addEventListener('click', async function (e) {
         const readBtn = e.target.closest('.notif-single-read-btn');
         if (readBtn) {
            e.preventDefault();
            e.stopPropagation();
            const id = readBtn.getAttribute('data-notif-id');
            await markSingleRead(id, readBtn.closest('.notif-item'));
            return;
         }

         const link = e.target.closest('.notif-item-link');
         if (link) {
            const row = link.closest('.notif-item');
            if (row && row.classList.contains('is-unread')) {
               e.preventDefault();
               const id = link.getAttribute('data-notif-id');
               await markSingleRead(id, row);
               window.location.href = link.getAttribute('href');
            }
         }
      });
   }

   const markAllBtn = document.getElementById('notifMarkAllBtn');
   if (markAllBtn) {
      markAllBtn.addEventListener('click', async function (e) {
         e.preventDefault();
         e.stopPropagation();
         const res = await fetch('/admin/notifications/read-all', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
         });
         if (res.ok) {
            updateBadge(0);
            document.querySelectorAll('.notif-item').forEach(function (row) {
               row.classList.remove('is-unread');
               row.querySelector('.notif-unread-dot')?.remove();
               row.querySelector('.notif-single-read-btn')?.remove();
            });
            refreshTabCounts();
         }
      });
   }

   const clearReadBtn = document.getElementById('notifClearReadBtn');
   if (clearReadBtn) {
      clearReadBtn.addEventListener('click', async function (e) {
         e.preventDefault();
         e.stopPropagation();
         const res = await fetch('/admin/notifications/clear-read', {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
         });
         if (res.ok) {
            const data = await res.json();
            updateBadge(data.unread_count);
            document.querySelectorAll('.notif-item:not(.is-unread)').forEach(r => r.remove());
            refreshTabCounts();
            applyTabFilter();
         }
      });
   }

   // Poll every 30s for new real-time alerts
   setInterval(async function () {
      try {
         const res = await fetch('/admin/notifications', { headers: { 'Accept': 'application/json' } });
         if (res.ok) {
            const data = await res.json();
            updateBadge(data.unread_count);
            if (data.counts) {
               renderTabCountMap({
                  all: data.counts.all,
                  task: data.counts.task,
                  lab: data.counts.lab,
                  enquiry: data.counts.enquiry,
                  ticket: data.counts.ticket,
               });
            }
         }
      } catch (err) {}
   }, 30000);
});
</script>
