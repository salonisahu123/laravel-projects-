<!-- partial:partials/_navbar.html -->

@php
    use App\Models\Notification;
    use App\Models\User;

    $authUser = auth()->user();

    $unreadNotifications = collect();
    $readNotifications = collect();
    $unreadCount = 0;

    if ($authUser) {

        if ($authUser->role_id == 1) {

            $notificationUserIds = User::pluck('id')->toArray();

        } else {

            $childUserIds = User::where('user_id', $authUser->id)
                ->pluck('id')
                ->toArray();

            $notificationUserIds = array_unique(array_merge(
                [$authUser->id],
                $childUserIds
            ));
        }

       $unreadNotifications = Notification::with('user')
        ->whereIn('user_id', $notificationUserIds)
        ->where('is_read', 0)
        ->latest()
        ->get();

        $readNotifications = Notification::with('user')
            ->whereIn('user_id', $notificationUserIds)
            ->where('is_read', 1)
            ->latest()
            ->take(20)
            ->get();

        $unreadCount = $unreadNotifications->count();
    }
@endphp
    
    
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row" style="background-color: #fff !important;">
      <div class="navbar-brand-wrapper d-flex justify-content-center">
        <div class="navbar-brand-inner-wrapper d-flex justify-content-between align-items-center w-100">
          <a class="navbar-brand brand-logo" href="{{ route('admin.dashboard') }}"><img src="{{ asset('admin/assets/images/heal-international-logo.png') }}" alt="logo"/></a>
          <a class="navbar-brand brand-logo-mini" href="{{ route('admin.dashboard') }}"><img src="{{ asset('admin/assets/images/logo-mini.svg') }}" alt="logo"/></a>
          <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize" style="color:#333 !important;">
            <span class="typcn typcn-th-menu"></span>
          </button>
        </div>
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        
        <ul class="navbar-nav navbar-nav-right">
            
    @if(
    \App\Helpers\PermissionHelper::hasPermission('Notifications', 'view_all') ||
    \App\Helpers\PermissionHelper::hasPermission('Notifications', 'view_own')
     )

<li class="nav-item dropdown me-3">
    <a class="nav-link count-indicator dropdown-toggle d-flex justify-content-center align-items-center position-relative" 
       id="notificationDropdown" 
       href="#" 
       data-bs-toggle="dropdown"
       aria-expanded="false"
       style="padding: 0.5rem;">
        <i class="typcn typcn-bell mx-0 fs-4 text-dark"></i>
        @if(isset($unreadCount) && $unreadCount > 0)
            <span class="badge bg-danger position-absolute d-flex align-items-center justify-content-center" 
                  id="globalBellBadge" 
                  style="top: 2px; right: -4px; min-width: 18px; height: 18px; border-radius: 10px; font-size: 10px; font-weight: bold; padding: 0 4px; border: 2px solid #ffffff; line-height: 1;">
                {{ $unreadCount }}
            </span>
        @endif
    </a>
    
    <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list shadow border-0 custom-notification-dropdown" 
         aria-labelledby="notificationDropdown" 
         style="width: 360px; max-height: 450px; overflow: hidden; border-radius: 8px; padding: 0;">
        
        <div class="bg-light border-bottom">
            <div class="p-3 d-flex justify-content-between align-items-center">
                <span class="font-weight-bold mb-0" style="font-size: 14px; color: #1a1a1a;">Notifications</span>
                <span class="badge bg-success text-white rounded-pill px-2 py-1" id="headerUnreadCount" style="font-size: 11px;">
                    @if(isset($unreadCount)){{ $unreadCount }}@else 0 @endif New
                </span>
            </div>
            
            <ul class="nav nav-tabs nav-fill border-0" id="notificationTab" role="tablist" style="font-size: 13px;">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active font-weight-bold text-success border-0 py-2 w-100 position-relative" 
                            id="unread-tab" data-bs-toggle="tab" data-bs-target="#unread-pane" type="button" role="tab" style="background: transparent;">
                        Unread
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link font-weight-bold text-secondary border-0 py-2 w-100" 
                            id="read-tab" data-bs-toggle="tab" data-bs-target="#read-pane" type="button" role="tab" style="background: transparent;">
                        History
                    </button>
                </li>
            </ul>
        </div>

        <div class="tab-content" id="notificationTabContent" style="max-height: 340px; overflow-y: auto; overflow-x: hidden;">
            
            <div class="tab-pane fade show active" id="unread-pane" role="tabpanel" aria-labelledby="unread-tab">
                <div class="preview-list-wrapper" id="unread-list-container" style="width: 100%;">
                    @if(isset($unreadNotifications) && $unreadNotifications->count() > 0)
                        @foreach($unreadNotifications as $noti)
                            @php
                                $iconClass = 'typcn-info-large'; $badgeBg = 'bg-warning';
                                if($noti->type === 'message') { $iconClass = 'typcn-messages'; $badgeBg = 'bg-primary'; }
                                elseif($noti->type === 'document_missing' || $noti->type === 'document_rejected') { $iconClass = 'typcn-document-delete'; $badgeBg = 'bg-danger'; }
                            @endphp

                            <div class="dropdown-item preview-item d-flex align-items-center border-bottom py-3 position-relative notification-item-row" 
                               data-id="{{ $noti->id }}"
                               data-unread="true"
                               data-icon-class="{{ $iconClass }}"
                               data-badge-bg="{{ $badgeBg }}"
                               style="gap: 12px; transition: all 0.25s ease; cursor: pointer; width: 100%; box-sizing: border-box; background-color: #f4fdf1;">
                                
                                <div class="preview-thumbnail flex-shrink-0" style="width: 36px; height: 36px;">
                                    <div class="preview-icon {{ $badgeBg }} d-flex align-items-center justify-content-center rounded-circle w-100 h-100">
                                        <i class="typcn {{ $iconClass }} text-white d-flex align-items-center justify-content-center" style="font-size: 18px; width: 100%; height: 100%; line-height: 1; margin:0; padding:0;"></i>
                                    </div>
                                </div>

                                <div class="preview-item-content flex-grow-1" style="min-width: 0; padding-right: 25px; word-wrap: break-word; white-space: normal;">
                                    <h6 class="preview-subject font-weight-bold mb-1 notification-title-text" style="font-size: 13px; line-height: 1.35; color: #1a1a1a;">
                                        {{ $noti->title }}
                                    </h6>
                                    
                                   <small style="display:block;font-size:11px;color:#999;font-weight:400;margin-bottom:7px;">
                                    For :
                                    @if($noti->user_id == auth()->id())
                                        You
                                    @else
                                        {{ $noti->user->name ?? 'User' }}
                                    @endif
                                </small>
                                    <p class="font-weight-normal mb-1 notification-body-text" style="font-size: 11.5px; line-height: 1.4; color: #4a4a4a;">
                                        {{ $noti->body }}
                                    </p>
                                    <small class="text-muted d-flex align-items-center font-weight-light mt-1" style="font-size: 10px; gap: 4px;">
                                        <i class="typcn typcn-watch" style="font-size: 12px;"></i>{{ $noti->created_at->diffForHumans() }}
                                    </small>
                                </div>

                                <div class="status-dot-container flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 20px; height: 20px; margin-left: auto;">
                                    <span class="active-indicator-dot bg-success rounded-circle" style="width: 8px; height: 8px; display: block;"></span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-5 text-muted empty-state-notice">
                            <i class="typcn typcn-bell mx-0 d-block mb-2 text-black-50" style="font-size: 32px;"></i>
                            <span style="font-size: 13px;">No unread messages!</span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="tab-pane fade" id="read-pane" role="tabpanel" aria-labelledby="read-tab">
                <div class="preview-list-wrapper" id="read-list-container" style="width: 100%;">
                    @if(isset($readNotifications) && $readNotifications->count() > 0)
                        @foreach($readNotifications as $noti)
                            @php
                                $iconClass = 'typcn-info-large'; $badgeBg = 'bg-warning';
                                if($noti->type === 'message') { $iconClass = 'typcn-messages'; $badgeBg = 'bg-primary'; }
                                elseif($noti->type === 'document_missing' || $noti->type === 'document_rejected') { $iconClass = 'typcn-document-delete'; $badgeBg = 'bg-danger'; }
                            @endphp

                            <div class="dropdown-item preview-item d-flex align-items-center border-bottom py-3 position-relative" 
                               style="gap: 12px; width: 100%; box-sizing: border-box; background-color: #ffffff;">
                                
                                <div class="preview-thumbnail flex-shrink-0" style="width: 36px; height: 36px;">
                                    <div class="preview-icon {{ $badgeBg }} d-flex align-items-center justify-content-center rounded-circle w-100 h-100" style="opacity: 0.7;">
                                        <i class="typcn {{ $iconClass }} text-white d-flex align-items-center justify-content-center" style="font-size: 18px; width: 100%; height: 100%; line-height: 1; margin:0; padding:0;"></i>
                                    </div>
                                </div>

                                <div class="preview-item-content flex-grow-1" style="min-width: 0; padding-right: 25px; word-wrap: break-word; white-space: normal;">
                                    <h6 class="preview-subject font-weight-bold mb-1" style="font-size: 13px; line-height: 1.35; color: #8c8c8c;">
                                        {{ $noti->title }}
                                    </h6>
                                    
                                   <small style="display:block;font-size:11px;color:#999;font-weight:400;margin-bottom:7px;">
                                    For :
                                    @if($noti->user_id == auth()->id())
                                        You
                                    @else
                                        {{ $noti->user->name ?? 'User' }}
                                    @endif
                                </small>
                                    <p class="font-weight-normal mb-1" style="font-size: 11.5px; line-height: 1.4; color: #9e9e9e;">
                                        {{ $noti->body }}
                                    </p>
                                    <small class="text-muted d-flex align-items-center font-weight-light mt-1" style="font-size: 10px; gap: 4px;">
                                        <i class="typcn typcn-watch" style="font-size: 12px;"></i>{{ $noti->created_at->diffForHumans() }}
                                    </small>
                                </div>

                                <div class="status-dot-container flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 20px; height: 20px; margin-left: auto;">
                                    <span class="rounded-circle" style="width: 8px; height: 8px; display: block; background-color: #dcdcdc;"></span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-5 text-muted empty-state-notice">
                            <i class="typcn typcn-folder mx-0 d-block mb-2 text-black-50" style="font-size: 32px;"></i>
                            <span style="font-size: 13px;">History is empty.</span>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</li>
@endif

        </ul>

      <ul class="navbar-nav me-lg-2">
    <li class="nav-item nav-profile dropdown">

        <a class="nav-link d-flex align-items-center gap-2"
           href="#"
           data-bs-toggle="dropdown"
           id="profileDropdown">

            <i class="typcn typcn-user text-dark fs-4"></i>

            <span class="nav-profile-name">
                {{ Auth::user()->name }}
            </span>

            {{-- dropdown icon --}}
            <i class="fa-solid fa-chevron-down" style="font-size:12px; opacity:0.7;"></i>

        </a>

        <div class="dropdown-menu dropdown-menu-right navbar-dropdown"
             aria-labelledby="profileDropdown">

            <a class="dropdown-item" href="{{ route('admin.profile') }}">
                <i class="typcn typcn-user" style="color:#53a92c;"></i>
                My profile
            </a>
            
            <a class="dropdown-item" href="{{ route('admin.logout') }}">
                <i class="typcn typcn-eject" style="color:#53a92c;"></i>
                Logout
            </a>

        </div>
    </li>
</ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <span class="typcn typcn-th-menu"></span>
        </button>
      </div>
    </nav>
     <!-- partial:partials/_navbar.html end -->
     
     