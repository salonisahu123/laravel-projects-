<header id="page-topbar">
    <div class="layout-width">
        <div class="navbar-header">
            <div class="d-flex">
                <!-- LOGO -->
                <div class="navbar-brand-box horizontal-logo">
                    <a href="/" class="logo logo-dark">
                        <span class="logo-sm">
                            <img src="<?php echo e(URL::asset('build/images/logo-sm.png')); ?>" alt="" height="22">
                        </span>
                        <span class="logo-lg">
                            <img src="<?php echo e(URL::asset('build/images/logo-dark.png')); ?>" alt="" height="17">
                        </span>
                    </a>

                    <a href="/" class="logo logo-light">
                        <span class="logo-sm">
                            <img src="<?php echo e(URL::asset('build/images/logo-sm.png')); ?>" alt="" height="22">
                        </span>
                        <span class="logo-lg">
                            <img src="<?php echo e(URL::asset('build/images/logo-light.png')); ?>" alt="" height="17">
                        </span>
                    </a>
                </div>

                <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger material-shadow-none" id="topnav-hamburger-icon">
                    <span class="hamburger-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </button>

                <!-- Global Back Button -->
                <button type="button" class="btn btn-sm px-3 fs-16 header-item material-shadow-none" onclick="history.back()" title="Go Back" style="display: flex; align-items: center; gap: 5px; font-size: 14px !important; font-weight: 500; color: #495057;">
                    <i class="ri-arrow-left-line fs-18"></i> <span class="d-none d-sm-block">Back</span>
                </button>

                <!-- Active Business Switcher -->
                <?php if(isset($activeBusiness) && $activeBusiness): ?>
                <div class="dropdown header-item d-flex align-items-center ms-2">
                    <button type="button" class="btn btn-sm px-2 py-1 rounded d-flex align-items-center gap-2 border" 
                            style="background-color: #f0f4ff; border-color: #c7d7fe !important; color: #3538cd; font-weight: 600; font-size: 13px;"
                            id="businessSwitcherDropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Current Active Business">
                        <i class="ri-building-4-fill fs-16 text-primary"></i>
                        <span class="d-inline-block text-truncate" style="max-width: 180px;"><?php echo e($activeBusiness->business_name); ?></span>
                        <i class="ri-arrow-down-s-line fs-14"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-start shadow-lg mt-1 p-0" style="min-width: 260px; border-radius: 8px; border: 1px solid #e2e8f0;">
                        <div class="px-3 py-2 border-bottom bg-light rounded-top">
                            <span class="text-muted text-uppercase fw-semibold" style="font-size: 10px; letter-spacing: 0.5px;">Active Business</span>
                            <div class="fw-bold text-dark fs-14 d-flex align-items-center gap-1 mt-1">
                                <i class="ri-checkbox-circle-fill text-success fs-16"></i>
                                <span class="text-truncate"><?php echo e($activeBusiness->business_name); ?></span>
                            </div>
                        </div>
                        <?php if(isset($accessibleBusinesses) && $accessibleBusinesses->count() > 1): ?>
                        <div class="py-1" style="max-height: 220px; overflow-y: auto;">
                            <div class="px-3 py-1 text-muted fw-semibold" style="font-size: 11px;">Switch to another business:</div>
                            <?php $__currentLoopData = $accessibleBusinesses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('business.switch', $b->id)); ?>" class="dropdown-item d-flex align-items-center justify-content-between px-3 py-2 <?php echo e($b->id == $activeBusiness->id ? 'active fw-bold' : ''); ?>">
                                <span class="text-truncate me-2"><i class="ri-building-line me-1 <?php echo e($b->id == $activeBusiness->id ? 'text-white' : 'text-muted'); ?>"></i> <?php echo e($b->business_name); ?></span>
                                <?php if($b->id == $activeBusiness->id): ?>
                                <i class="ri-check-line text-white fs-16"></i>
                                <?php endif; ?>
                            </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <div class="dropdown-divider m-0"></div>
                        <?php endif; ?>
                        <a href="<?php echo e(route('business.dashboard')); ?>" class="dropdown-item text-center text-primary py-2 fw-medium fs-12">
                            <i class="ri-dashboard-line align-middle me-1"></i> All Businesses Dashboard
                        </a>
                    </div>
                </div>
                <?php endif; ?>

                <!-- App Search-->
                <form class="app-search d-none d-md-block">
                    <div class="position-relative">
                        <input type="text" class="form-control" placeholder="Search..." autocomplete="off" id="search-options" value="">
                        <span class="mdi mdi-magnify search-widget-icon"></span>
                        <span class="mdi mdi-close-circle search-widget-icon search-widget-icon-close d-none" id="search-close-options"></span>
                    </div>
                    <div class="dropdown-menu dropdown-menu-lg" id="search-dropdown">
                        <div data-simplebar style="max-height: 320px;">
                            <!-- item-->
                            <div class="dropdown-header">
                                <h6 class="text-overflow text-muted mb-0 text-uppercase">Recent Searches</h6>
                            </div>

                            <div class="dropdown-item bg-transparent text-wrap">
                                <a href="index" class="btn btn-soft-secondary btn-sm rounded-pill">how to setup <i class="mdi mdi-magnify ms-1"></i></a>
                                <a href="index" class="btn btn-soft-secondary btn-sm rounded-pill">buttons <i class="mdi mdi-magnify ms-1"></i></a>
                            </div>
                            <!-- item-->
                            <div class="dropdown-header mt-2">
                                <h6 class="text-overflow text-muted mb-1 text-uppercase">Pages</h6>
                            </div>

                            <!-- item-->
                            <a href="javascript:void(0);" class="dropdown-item notify-item">
                                <i class="ri-bubble-chart-line align-middle fs-18 text-muted me-2"></i>
                                <span>Analytics Dashboard</span>
                            </a>

                            <!-- item-->
                            <a href="javascript:void(0);" class="dropdown-item notify-item">
                                <i class="ri-lifebuoy-line align-middle fs-18 text-muted me-2"></i>
                                <span>Help Center</span>
                            </a>

                            <!-- item-->
                            <a href="javascript:void(0);" class="dropdown-item notify-item">
                                <i class="ri-user-settings-line align-middle fs-18 text-muted me-2"></i>
                                <span>My account settings</span>
                            </a>

                            <!-- item-->
                            <div class="dropdown-header mt-2">
                                <h6 class="text-overflow text-muted mb-2 text-uppercase">Members</h6>
                            </div>

                            <div class="notification-list">
                                <!-- item -->
                                <a href="javascript:void(0);" class="dropdown-item notify-item py-2">
                                    <div class="d-flex">
                                        <img src="<?php echo e(URL::asset('build/images/users/avatar-2.jpg')); ?>" class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                        <div class="flex-grow-1">
                                            <h6 class="m-0">Angela Bernier</h6>
                                            <span class="fs-11 mb-0 text-muted">Manager</span>
                                        </div>
                                    </div>
                                </a>
                                <!-- item -->
                                <a href="javascript:void(0);" class="dropdown-item notify-item py-2">
                                    <div class="d-flex">
                                        <img src="<?php echo e(URL::asset('build/images/users/avatar-3.jpg')); ?>" class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                        <div class="flex-grow-1">
                                            <h6 class="m-0">David Grasso</h6>
                                            <span class="fs-11 mb-0 text-muted">Web Designer</span>
                                        </div>
                                    </div>
                                </a>
                                <!-- item -->
                                <a href="javascript:void(0);" class="dropdown-item notify-item py-2">
                                    <div class="d-flex">
                                        <img src="<?php echo e(URL::asset('build/images/users/avatar-5.jpg')); ?>" class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                        <div class="flex-grow-1">
                                            <h6 class="m-0">Mike Bunch</h6>
                                            <span class="fs-11 mb-0 text-muted">React Developer</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <div class="text-center pt-3 pb-1">
                            <a href="pages-search-results" class="btn btn-primary btn-sm">View All Results <i class="ri-arrow-right-line ms-1"></i></a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="d-flex align-items-center">

                <div class="dropdown d-md-none topbar-head-dropdown header-item">
                    <button type="button" class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle" id="page-header-search-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="bx bx-search fs-22"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0" aria-labelledby="page-header-search-dropdown">
                        <form class="p-3">
                            <div class="form-group m-0">
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="Search ..." aria-label="Recipient's username">
                                    <button class="btn btn-primary" type="submit"><i class="mdi mdi-magnify"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

               

        
                <div class="ms-1 header-item d-none d-sm-flex">
                    <button type="button" class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle" data-toggle="fullscreen">
                        <i class='bx bx-fullscreen fs-22'></i>
                    </button>
                </div>

                <div class="ms-1 header-item d-none d-sm-flex">
                    <button type="button" class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle light-dark-mode">
                        <i class='bx bx-moon fs-22'></i>
                    </button>
                </div>

                <div class="dropdown topbar-head-dropdown ms-1 header-item" id="notificationDropdown">
                    <button type="button" class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle" id="page-header-notifications-dropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false">
                        <i class='bx bx-bell fs-22'></i>
                        <?php if(isset($notificationsData) && $notificationsData->unread_count > 0): ?>
                            <span class="position-absolute topbar-badge fs-10 translate-middle badge rounded-pill bg-danger" id="notification-unread-badge"><?php echo e($notificationsData->unread_count); ?><span class="visually-hidden">unread messages</span></span>
                        <?php endif; ?>
                    </button>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0" aria-labelledby="page-header-notifications-dropdown">

                        <div class="dropdown-head bg-primary bg-pattern rounded-top">
                            <div class="p-3">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h6 class="m-0 fs-16 fw-semibold text-white"> Notifications </h6>
                                    </div>
                                    <div class="col-auto dropdown-tabs d-flex align-items-center gap-2">
                                        <span class="badge bg-light text-dark fs-12 fw-bold px-2 py-1" id="notification-header-count">
                                            <?php echo e((isset($notificationsData) && $notificationsData->unread_count > 0) ? $notificationsData->unread_count . ' New' : '0 New'); ?>

                                        </span>
                                        <button type="button" class="btn btn-link text-white-50 p-0 fs-11 text-decoration-underline" onclick="markAllNotificationsRead()" title="Mark all as read">Mark read</button>
                                    </div>
                                </div>
                            </div>

                            <div class="px-2 pt-2">
                                <ul class="nav nav-tabs dropdown-tabs nav-tabs-custom" data-dropdown-tabs="true" id="notificationItemsTab" role="tablist">
                                    <li class="nav-item waves-effect waves-light">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#all-noti-tab" role="tab" aria-selected="true">
                                            All (<?php echo e(isset($notificationsData) ? $notificationsData->all_count : 0); ?>)
                                        </a>
                                    </li>
                                    <li class="nav-item waves-effect waves-light">
                                        <a class="nav-link" data-bs-toggle="tab" href="#messages-tab" role="tab" aria-selected="false">
                                            Messages (<?php echo e(isset($notificationsData) ? $notificationsData->messages_count : 0); ?>)
                                        </a>
                                    </li>
                                    <li class="nav-item waves-effect waves-light">
                                        <a class="nav-link" data-bs-toggle="tab" href="#alerts-tab" role="tab" aria-selected="false">
                                            Alerts (<?php echo e(isset($notificationsData) ? $notificationsData->alerts_count : 0); ?>)
                                        </a>
                                    </li>
                                </ul>
                            </div>

                        </div>

                        <style>
                            #notificationDropdown .tab-content {
                                display: block !important;
                            }
                            #notificationDropdown .tab-pane.active {
                                display: block !important;
                            }
                        </style>
                        <div class="tab-content position-relative" id="notificationItemsTabContent" style="display: block !important;">
                            
                            <div class="tab-pane fade show active py-2 ps-2" id="all-noti-tab" role="tabpanel" style="display: block !important;">
                                <div data-simplebar style="max-height: 300px;" class="pe-2" id="all-notifications-list">
                                    <?php if(isset($notificationsData) && $notificationsData->all->count() > 0): ?>
                                        <?php $__currentLoopData = $notificationsData->all; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $noti): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="text-reset notification-item d-block dropdown-item position-relative <?php echo e(!$noti->is_read ? 'unread-item' : ''); ?>" data-id="<?php echo e($noti->id); ?>" style="<?php echo e(!$noti->is_read ? 'background-color: rgba(14, 165, 233, 0.05);' : ''); ?>">
                                                <div class="d-flex">
                                                    <div class="avatar-xs me-3 flex-shrink-0 d-flex align-items-center justify-content-center">
                                                        <span class="rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: rgba(2, 132, 199, 0.12); color: #0284c7; font-size: 17px;">
                                                            <i class="<?php echo e($noti->icon ?? 'ri-chat-3-fill'); ?>"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <a href="<?php echo e(route('notifications.center', ['id' => $noti->db_id ?? $noti->id])); ?>" class="stretched-link text-decoration-none" onclick="markNotificationRead('<?php echo e($noti->id); ?>')">
                                                            <h6 class="mt-0 mb-1 fs-13 <?php echo e(!$noti->is_read ? 'fw-bold text-dark' : 'fw-semibold text-body'); ?>">
                                                                <?php echo e($noti->title); ?>

                                                            </h6>
                                                        </a>
                                                        <div class="fs-12 text-muted">
                                                            <p class="mb-1" style="font-size: 12px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;"><?php echo e(Str::limit($noti->message, 85)); ?></p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> <?php echo e($noti->time_ago); ?></span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input noti-check-input" type="checkbox" value="<?php echo e($noti->id); ?>" id="check_<?php echo e($noti->id); ?>">
                                                            <label class="form-check-label" for="check_<?php echo e($noti->id); ?>"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                        <div class="text-center p-4">
                                            <i class="ri-notification-off-line fs-24 text-muted"></i>
                                            <p class="text-muted mt-2 mb-0 fs-13">No notifications right now.</p>
                                        </div>
                                    <?php endif; ?>

                                    <div class="my-2 px-3 text-center view-all">
                                        <a href="<?php echo e(route('notifications.center')); ?>" class="btn btn-soft-primary btn-sm waves-effect waves-light w-100 fw-semibold">
                                            View All Notification Logs <i class="ri-arrow-right-line align-middle ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="tab-pane fade py-2 ps-2" id="messages-tab" role="tabpanel" aria-labelledby="messages-tab">
                                <div data-simplebar style="max-height: 300px;" class="pe-2">
                                    <?php if(isset($notificationsData) && $notificationsData->messages->count() > 0): ?>
                                        <?php $__currentLoopData = $notificationsData->messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $noti): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="text-reset notification-item d-block dropdown-item position-relative <?php echo e(!$noti->is_read ? 'unread-item' : ''); ?>" data-id="<?php echo e($noti->id); ?>" style="<?php echo e(!$noti->is_read ? 'background-color: rgba(14, 165, 233, 0.05);' : ''); ?>">
                                                <div class="d-flex">
                                                    <div class="avatar-xs me-3 flex-shrink-0 d-flex align-items-center justify-content-center">
                                                        <span class="rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: rgba(2, 132, 199, 0.12); color: #0284c7; font-size: 17px;">
                                                            <i class="<?php echo e($noti->icon ?? 'ri-chat-3-fill'); ?>"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <a href="<?php echo e(route('notifications.center', ['id' => $noti->db_id ?? $noti->id])); ?>" class="stretched-link text-decoration-none" onclick="markNotificationRead('<?php echo e($noti->id); ?>')">
                                                            <h6 class="mt-0 mb-1 fs-13 <?php echo e(!$noti->is_read ? 'fw-bold text-dark' : 'fw-semibold text-body'); ?>">
                                                                <?php echo e($noti->title); ?>

                                                            </h6>
                                                        </a>
                                                        <div class="fs-12 text-muted">
                                                            <p class="mb-1" style="font-size: 12px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;"><?php echo e(Str::limit($noti->message, 85)); ?></p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> <?php echo e($noti->time_ago); ?></span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input noti-check-input" type="checkbox" value="<?php echo e($noti->id); ?>" id="check_msg_<?php echo e($noti->id); ?>">
                                                            <label class="form-check-label" for="check_msg_<?php echo e($noti->id); ?>"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                        <div class="text-center p-4">
                                            <i class="ri-chat-1-line fs-24 text-muted"></i>
                                            <p class="text-muted mt-2 mb-0 fs-13">No message broadcasts.</p>
                                        </div>
                                    <?php endif; ?>

                                    <div class="my-2 px-3 text-center view-all">
                                        <a href="<?php echo e(route('notifications.center', ['type' => 'message'])); ?>" class="btn btn-soft-primary btn-sm waves-effect waves-light w-100 fw-semibold">
                                            View All Broadcasts <i class="ri-arrow-right-line align-middle ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="tab-pane fade py-2 ps-2" id="alerts-tab" role="tabpanel" aria-labelledby="alerts-tab">
                                <div data-simplebar style="max-height: 300px;" class="pe-2">
                                    <?php if(isset($notificationsData) && $notificationsData->alerts->count() > 0): ?>
                                        <?php $__currentLoopData = $notificationsData->alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $noti): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="text-reset notification-item d-block dropdown-item position-relative <?php echo e(!$noti->is_read ? 'unread-item' : ''); ?>" data-id="<?php echo e($noti->id); ?>" style="<?php echo e(!$noti->is_read ? 'background-color: rgba(14, 165, 233, 0.05);' : ''); ?>">
                                                <div class="d-flex">
                                                    <div class="avatar-xs me-3 flex-shrink-0 d-flex align-items-center justify-content-center">
                                                        <span class="rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: rgba(2, 132, 199, 0.12); color: #0284c7; font-size: 17px;">
                                                             <i class="<?php echo e($noti->icon ?? 'ri-chat-3-fill'); ?>"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <a href="<?php echo e(route('notifications.center', ['id' => $noti->db_id ?? $noti->id])); ?>" class="stretched-link text-decoration-none" onclick="markNotificationRead('<?php echo e($noti->id); ?>')">
                                                            <h6 class="mt-0 mb-1 fs-13 <?php echo e(!$noti->is_read ? 'fw-bold text-dark' : 'fw-semibold text-body'); ?>">
                                                                <?php echo e($noti->title); ?>

                                                            </h6>
                                                        </a>
                                                        <div class="fs-12 text-muted">
                                                            <p class="mb-1" style="font-size: 12px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;"><?php echo e(Str::limit($noti->message, 85)); ?></p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> <?php echo e($noti->time_ago); ?></span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input noti-check-input" type="checkbox" value="<?php echo e($noti->id); ?>" id="check_alt_<?php echo e($noti->id); ?>">
                                                            <label class="form-check-label" for="check_alt_<?php echo e($noti->id); ?>"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                        <div class="text-center p-4">
                                            <i class="ri-shield-check-line fs-24 text-muted"></i>
                                            <p class="text-muted mt-2 mb-0 fs-13">No active alerts.</p>
                                        </div>
                                    <?php endif; ?>

                                    <div class="my-2 px-3 text-center view-all">
                                        <a href="<?php echo e(route('notifications.center', ['type' => 'alert'])); ?>" class="btn btn-soft-primary btn-sm waves-effect waves-light w-100 fw-semibold">
                                            View All Alerts <i class="ri-arrow-right-line align-middle ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="notification-actions" id="notification-actions" style="display: none;">
                                <div class="d-flex text-muted justify-content-center p-2 border-top">
                                    Select <div id="select-content" class="text-body fw-semibold px-1">0</div> Result
                                    <button type="button" class="btn btn-link link-danger p-0 ms-3" data-bs-toggle="modal" data-bs-target="#removeNotificationModal">Remove</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                function markNotificationRead(id) {
                    fetch('<?php echo e(route("notifications.markRead")); ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                        },
                        body: JSON.stringify({ id: id })
                    }).catch(e => console.error(e));
                }

                function markAllNotificationsRead() {
                    fetch('<?php echo e(route("notifications.markRead")); ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                        },
                        body: JSON.stringify({})
                    }).then(res => res.json()).then(data => {
                        const badge = document.getElementById('notification-unread-badge');
                        if (badge) badge.remove();
                        const headerCount = document.getElementById('notification-header-count');
                        if (headerCount) headerCount.innerText = '0 New';
                        document.querySelectorAll('.unread-item').forEach(el => {
                            el.classList.remove('unread-item');
                            el.style.backgroundColor = '';
                        });
                    }).catch(e => console.error(e));
                }

                document.addEventListener('DOMContentLoaded', function () {
                    const delBtn = document.getElementById('delete-notification');
                    if (delBtn) {
                        delBtn.addEventListener('click', function () {
                            const checkedBoxes = document.querySelectorAll('.noti-check-input:checked');
                            checkedBoxes.forEach(function (cb) {
                                const id = cb.value;
                                fetch('<?php echo e(route("notifications.remove")); ?>', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                                    },
                                    body: JSON.stringify({ id: id })
                                }).catch(e => console.error(e));
                            });
                        });
                    }
                });
                </script>

                <div class="dropdown ms-sm-3 header-item topbar-user ">
                    <button type="button" class="btn material-shadow-none" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="d-flex align-items-center">
                            <img class="rounded-circle header-profile-user" src="<?php if(Auth::user()->avatar != ''): ?><?php echo e(URL::asset('images/' . Auth::user()->avatar)); ?><?php else: ?><?php echo e(URL::asset('build/images/users/avatar-1.jpg')); ?><?php endif; ?>" alt="Header Avatar">
                            <span class="text-start ms-xl-2">
                                <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text"><?php echo e(Auth::user()->name); ?></span>
                                <span class="d-none d-xl-block ms-1 fs-12 user-name-sub-text">Founder</span>
                            </span>
                        </span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <!-- item-->
                        <h6 class="dropdown-header">Welcome <?php echo e(Auth::user()->name); ?>!</h6>
                        <a class="dropdown-item" href="/setup/preferences"><i class="mdi mdi-cog-outline text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Preferences</span></a>
                        <a class="dropdown-item" href="<?php echo e(route('account.index')); ?>"><i class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span class="align-middle">My Account</span></a>
                        <!-- <a class="dropdown-item" href="apps-tasks-kanban"><i class="mdi mdi-calendar-check-outline text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Taskboard</span></a> -->
                        <!-- <a class="dropdown-item" href="pages-faqs"><i class="mdi mdi-lifebuoy text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Help</span></a> -->
                        <!-- <div class="dropdown-divider"></div> -->
                        <!-- <a class="dropdown-item" href="pages-profile"><i class="mdi mdi-wallet text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Balance : <b>$5971.67</b></span></a> -->
                        <!-- <a class="dropdown-item" href="pages-profile-settings"><span class="badge bg-success-subtle text-success mt-1 float-end">New</span><i class="mdi mdi-cog-outline text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Settings</span></a> -->
                        <!-- <a class="dropdown-item" href="auth-lockscreen-basic"><i class="mdi mdi-lock text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Lock screen</span></a> -->
                        <a class="dropdown-item " href="javascript:void();" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="bx bx-power-off font-size-16 align-middle me-1"></i> <span key="t-logout"><?php echo app('translator')->get('translation.logout'); ?></span></a>
                        <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
                            <?php echo csrf_field(); ?>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- removeNotificationModal -->
<div id="removeNotificationModal" class="modal fade zoomIn" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="NotificationModalbtn-close"></button>
            </div>
            <div class="modal-body">
                <div class="mt-2 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop" colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>
                    <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                        <h4>Are you sure ?</h4>
                        <p class="text-muted mx-4 mb-0">Are you sure you want to remove this Notification ?</p>
                    </div>
                </div>
                <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                    <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn w-sm btn-danger" id="delete-notification">Yes, Delete It!</button>
                </div>
            </div>

        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<?php /**PATH C:\laragon\www\runtime\resources\views/layouts/topbar.blade.php ENDPATH**/ ?>