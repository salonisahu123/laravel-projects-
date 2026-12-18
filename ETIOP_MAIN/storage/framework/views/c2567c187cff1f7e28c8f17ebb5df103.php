<!-- ========== App Menu ========== -->
<?php 
if (Auth::user()->is_admin === 'staff' || Auth::user()->is_admin === 'shopowner') {
    $permission = DB::table('rolepermissions')
        ->where('role_id', Auth::user()->role_id)
        ->first();

    if ($permission) {
        $permissions = (array) $permission;
    } else {
        $permissions = [];
        $modules = [
            'staff_add','staff_edit','staff_update','staff_delete','staff_viewown','staff_viewall','staff_change_status',
            'user_add','user_edit','user_update','user_delete','user_viewown','user_viewall','user_change_status',
            'role_add','role_edit','role_delete','role_viewown','role_viewall',
            'rolepermission_add','rolepermission_edit','rolepermission_delete','rolepermission_viewown','rolepermission_viewall',
            'shop_add','shop_edit','shop_delete','shop_viewown','shop_viewall','shop_change_status',
            'banner_add','banner_edit','banner_delete','banner_viewown','banner_viewall',
            'dashboard_viewown','dashboard_viewall',
            'category_viewall','category_viewown','category_add','category_edit','category_delete',
            'owners_viewall','owners_viewown','owners_add','owners_edit','owners_delete',
            'requirement_view','requirement_delete','support_view',
            'subcategory_viewall','subcategory_viewown','subcategory_add','subcategory_edit','subcategory_delete',
            'support_delete'
        ];
        foreach ($modules as $module) {
            $permissions["{$module}"] = 1;
        }
    }
} else if (Auth::user()->is_admin === 'admin') {
    $permissions = [];
    $modules = [
        'staff_add','staff_edit','staff_update','staff_delete','staff_viewown','staff_viewall','staff_change_status',
        'user_add','user_edit','user_update','user_delete','user_viewown','user_viewall','user_change_status',
        'role_add','role_edit','role_delete','role_viewown','role_viewall',
        'rolepermission_add','rolepermission_edit','rolepermission_delete','rolepermission_viewown','rolepermission_viewall',
        'shop_add','shop_edit','shop_delete','shop_viewown','shop_viewall','shop_change_status',
        'banner_add','banner_edit','banner_delete','banner_viewown','banner_viewall',
        'dashboard_viewown','dashboard_viewall',
        'category_viewall','category_viewown','category_add','category_edit','category_delete',
        'owners_viewall','owners_viewown','owners_add','owners_edit','owners_delete',
        'requirement_view','requirement_delete',
        'support_view',
        'subcategory_viewall','subcategory_viewown','subcategory_add','subcategory_edit','subcategory_delete',
        'support_delete'
    ];
    foreach ($modules as $module) {
        $permissions["{$module}"] = 2;
    }
} else {
    $permissions = [];
    $modules = [
        'staff_add','staff_edit','staff_update','staff_delete','staff_viewown','staff_viewall','staff_change_status',
        'user_add','user_edit','user_update','user_delete','user_viewown','user_viewall','user_change_status',
        'role_add','role_edit','role_delete','role_viewown','role_viewall',
        'rolepermission_add','rolepermission_edit','rolepermission_delete','rolepermission_viewown','rolepermission_viewall',
        'shop_add','shop_edit','shop_delete','shop_viewown','shop_viewall','shop_change_status',
        'banner_add','banner_edit','banner_delete','banner_viewown','banner_viewall',
        'dashboard_viewown','dashboard_viewall',
        'category_viewall','category_viewown','category_add','category_edit','category_delete',
        'owners_viewall','owners_viewown','owners_add','owners_edit','owners_delete',
        'requirement_view','requirement_delete','support_view',
        'subcategory_viewall','subcategory_viewown','subcategory_add','subcategory_edit','subcategory_delete',
        'support_delete'
    ];
    foreach ($modules as $module) {
        $permissions["{$module}"] = 1;
    }
}
?>

<style>
/* ============================================================== */
/* ETIOP HIGH-END PROFESSIONAL SIDEBAR STYLING                    */
/* ============================================================== */
:root {
    --etiop-maroon: #851425;
    --etiop-maroon-dark: #6e0f1e;
    --etiop-maroon-subtle: rgba(133, 20, 37, 0.08);
    --etiop-maroon-glow: rgba(133, 20, 37, 0.16);
    --sidebar-text: #495057;
    --sidebar-hover-text: #851425;
    --sidebar-icon-color: #7987a1;
}

/* Sidebar Body & Container */
.app-menu.navbar-menu {
    background: #ffffff !important;
    border-right: 1px solid #eef0f3 !important;
    box-shadow: 2px 0 15px rgba(0, 0, 0, 0.02) !important;
}

/* Brand Logo Box */
.app-menu.navbar-menu .navbar-brand-box {
    background: #851425 !important;
    height: 70px !important;
    text-align: center !important;
    padding: 0 !important;
    margin: 0 !important;
    overflow: hidden !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.12) !important;
}

/* Ensure only one logo anchor is rendered */
.app-menu.navbar-menu .navbar-brand-box a.logo.logo-dark {
    display: none !important;
}

.app-menu.navbar-menu .navbar-brand-box a.logo.logo-light {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    height: 70px !important;
    text-decoration: none !important;
    line-height: 1 !important;
}

/* Default / Expanded Sidebar view */
.app-menu.navbar-menu .navbar-brand-box .logo-sm {
    display: none !important;
}

.app-menu.navbar-menu .navbar-brand-box .logo-lg {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    height: 70px !important;
}

.app-menu.navbar-menu .navbar-brand-box .etiop-brand-lg {
    font-family: 'Poppins', 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 26px !important;
    font-weight: 800 !important;
    letter-spacing: 5px !important;
    color: #ffffff !important;
    text-transform: uppercase !important;
    display: inline-block !important;
    line-height: 1 !important;
    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3) !important;
    transition: all 0.25s ease !important;
}

.app-menu.navbar-menu .navbar-brand-box a.logo:hover .etiop-brand-lg {
    letter-spacing: 6px !important;
    transform: scale(1.02);
}

/* Collapsed Sidebar (mini icon mode) */
[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-brand-box .logo-lg {
    display: none !important;
}

[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-brand-box .logo-sm {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    height: 70px !important;
}

[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-brand-box .etiop-brand-sm {
    font-family: 'Poppins', 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 26px !important;
    font-weight: 800 !important;
    color: #ffffff !important;
    text-transform: uppercase !important;
    display: inline-block !important;
    line-height: 1 !important;
    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3) !important;
}

/* Mobile Drawer */
@media (max-width: 767.98px) {
    .app-menu.navbar-menu .navbar-brand-box .logo-lg {
        display: flex !important;
    }
    .app-menu.navbar-menu .navbar-brand-box .logo-sm {
        display: none !important;
    }
}

/* ============================================================== */
/* 1. EXPANDED SIDEBAR STYLES (Default / Desktop)                  */
/* ============================================================== */
html:not([data-sidebar-size="sm"]) .app-menu.navbar-menu .navbar-nav .menu-title {
    padding: 16px 20px 6px !important;
    font-size: 0.82rem !important;
    letter-spacing: 0.08em !important;
    text-transform: uppercase !important;
    color: #9aa5b1 !important;
    font-weight: 700 !important;
}

html:not([data-sidebar-size="sm"]) .app-menu.navbar-menu .navbar-nav .menu-title i {
    font-size: 11px !important;
    vertical-align: middle;
}

html:not([data-sidebar-size="sm"]) .app-menu.navbar-menu .navbar-nav .nav-link {
    font-size: 0.96rem !important;
    font-weight: 500 !important;
    color: var(--sidebar-text) !important;
    padding: 0.62rem 1.15rem !important;
    margin: 2px 12px !important;
    border-radius: 8px !important;
    display: flex !important;
    align-items: center !important;
    transition: all 0.22s ease-in-out !important;
    position: relative;
}

html:not([data-sidebar-size="sm"]) .app-menu.navbar-menu .navbar-nav .nav-link i.etiop-icon {
    font-size: 1.28rem !important;
    line-height: 1 !important;
    width: 26px !important;
    min-width: 26px !important;
    margin-right: 11px !important;
    color: var(--sidebar-icon-color) !important;
    transition: all 0.22s ease-in-out !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
}

html:not([data-sidebar-size="sm"]) .app-menu.navbar-menu .navbar-nav .nav-link:hover {
    color: var(--sidebar-hover-text) !important;
    background-color: var(--etiop-maroon-subtle) !important;
}

html:not([data-sidebar-size="sm"]) .app-menu.navbar-menu .navbar-nav .nav-link:hover i.etiop-icon {
    color: var(--etiop-maroon) !important;
    transform: translateX(2px) scale(1.08);
}

html:not([data-sidebar-size="sm"]) .app-menu.navbar-menu .navbar-nav .nav-link.active,
html:not([data-sidebar-size="sm"]) .app-menu.navbar-menu .navbar-nav .nav-item.active > .nav-link {
    color: var(--etiop-maroon) !important;
    background-color: var(--etiop-maroon-subtle) !important;
    font-weight: 600 !important;
}

html:not([data-sidebar-size="sm"]) .app-menu.navbar-menu .navbar-nav .nav-link.active i.etiop-icon,
html:not([data-sidebar-size="sm"]) .app-menu.navbar-menu .navbar-nav .nav-item.active > .nav-link i.etiop-icon {
    color: var(--etiop-maroon) !important;
}

html:not([data-sidebar-size="sm"]) .app-menu.navbar-menu .navbar-nav .nav-link[data-bs-toggle="collapse"]::after {
    font-family: 'remixicon' !important;
    content: "\ea6e" !important; /* ri-arrow-right-s-line */
    display: block !important;
    position: static !important;
    right: auto !important;
    margin-left: auto !important;
    padding-left: 8px !important;
    flex-shrink: 0 !important;
    font-size: 15px !important;
    color: #a0aec0 !important;
    transition: transform 0.2s ease, color 0.2s ease !important;
}

html:not([data-sidebar-size="sm"]) .app-menu.navbar-menu .navbar-nav .nav-link[data-bs-toggle="collapse"][aria-expanded="true"]::after,
html:not([data-sidebar-size="sm"]) .app-menu.navbar-menu .navbar-nav .nav-link[data-bs-toggle="collapse"]:not(.collapsed)::after {
    transform: rotate(90deg) !important;
    color: var(--etiop-maroon) !important;
}

html:not([data-sidebar-size="sm"]) .app-menu.navbar-menu .navbar-nav .menu-dropdown {
    background: transparent !important;
    padding-left: 6px !important;
}

html:not([data-sidebar-size="sm"]) .app-menu.navbar-menu .navbar-nav .menu-dropdown .nav-link {
    font-size: 0.91rem !important;
    padding: 0.45rem 1rem 0.45rem 2.85rem !important;
    margin: 1px 12px !important;
    color: #64748b !important;
    font-weight: 400 !important;
    border-radius: 6px !important;
}

html:not([data-sidebar-size="sm"]) .app-menu.navbar-menu .navbar-nav .menu-dropdown .nav-link::before {
    content: "" !important;
    width: 6px !important;
    height: 6px !important;
    border-radius: 50% !important;
    background-color: #cbd5e1 !important;
    position: absolute !important;
    left: 2rem !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    transition: all 0.2s ease !important;
}

html:not([data-sidebar-size="sm"]) .app-menu.navbar-menu .navbar-nav .menu-dropdown .nav-link:hover {
    color: var(--etiop-maroon) !important;
    background-color: rgba(133, 20, 37, 0.05) !important;
}

html:not([data-sidebar-size="sm"]) .app-menu.navbar-menu .navbar-nav .menu-dropdown .nav-link:hover::before {
    background-color: var(--etiop-maroon) !important;
    transform: translateY(-50%) scale(1.4) !important;
}

html:not([data-sidebar-size="sm"]) .app-menu.navbar-menu .navbar-nav .menu-dropdown .nav-link.active {
    color: var(--etiop-maroon) !important;
    font-weight: 600 !important;
}

html:not([data-sidebar-size="sm"]) .app-menu.navbar-menu .navbar-nav .menu-dropdown .nav-link.active::before {
    background-color: var(--etiop-maroon) !important;
}

/* ============================================================== */
/* 2. COLLAPSED MINI-SIDEBAR STYLES ([data-sidebar-size="sm"])     */
/* ============================================================== */
[data-sidebar-size="sm"] .app-menu.navbar-menu {
    width: 70px !important;
}

[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .menu-title {
    text-align: center !important;
    padding: 12px 0 4px !important;
    font-size: 0.9rem !important;
}

[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .menu-title span {
    display: none !important;
}

[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .menu-title i {
    display: inline-block !important;
    color: #cbd5e1 !important;
}

[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item {
    position: relative !important;
}

[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-link {
    margin: 2px 0 !important;
    padding: 0.72rem 0 !important;
    border-radius: 0 !important;
    justify-content: center !important;
    text-align: center !important;
    display: flex !important;
    align-items: center !important;
    color: var(--sidebar-icon-color) !important;
    transition: none !important;
}

[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-link i.etiop-icon {
    font-size: 1.35rem !important;
    margin: 0 !important;
    width: 70px !important;
    min-width: 70px !important;
    line-height: 1 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    color: var(--sidebar-icon-color) !important;
}

/* Hide chevron arrow, text and badge in standard collapsed icon state */
[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-link::after,
[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-link span,
[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .badge {
    display: none !important;
}

/* --- Floating Popout beside icon on Hover or Click in Mini Mode --- */
[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item:hover > a.menu-link,
[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item.flyout-open > a.menu-link {
    position: relative !important;
    width: 280px !important;
    background: #ffffff !important;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08) !important;
    border: 1px solid #e2e8f0 !important;
    border-left: none !important;
    border-radius: 0 6px 0 0 !important;
    z-index: 1061 !important;
    justify-content: flex-start !important;
}

[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item:hover > a.menu-link i.etiop-icon,
[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item.flyout-open > a.menu-link i.etiop-icon {
    color: var(--etiop-maroon) !important;
}

[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item:hover > a.menu-link span,
[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item.flyout-open > a.menu-link span {
    display: inline-block !important;
    font-size: 0.85rem !important;
    font-weight: 700 !important;
    letter-spacing: 0.04em !important;
    text-transform: uppercase !important;
    color: var(--etiop-maroon) !important;
    padding-left: 8px !important;
}

[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item:hover > a.menu-link:only-child,
[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item.flyout-open > a.menu-link:only-child {
    border-radius: 0 6px 6px 0 !important;
    border-bottom: 1px solid #e2e8f0 !important;
}

/* --- Floating Submenu Dropdown attached seamlessly beneath the header --- */
[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item:hover > .menu-dropdown,
[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item.flyout-open > .menu-dropdown {
    display: block !important;
    position: absolute !important;
    left: 70px !important;
    top: 100% !important;
    width: 210px !important;
    background: #ffffff !important;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.14) !important;
    border: 1px solid #e2e8f0 !important;
    border-top: none !important;
    border-radius: 0 0 8px 8px !important;
    z-index: 1060 !important;
    padding: 6px 0 !important;
    height: auto !important;
}

[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item:hover > .menu-dropdown .nav-sm,
[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item.flyout-open > .menu-dropdown .nav-sm {
    padding: 0 !important;
    margin: 0 !important;
    list-style: none !important;
}

[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item:hover > .menu-dropdown .nav-link,
[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item.flyout-open > .menu-dropdown .nav-link {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
    padding: 0.5rem 1.15rem !important;
    margin: 1px 8px !important;
    border-radius: 5px !important;
    font-size: 0.835rem !important;
    font-weight: 500 !important;
    color: #475569 !important;
    background: transparent !important;
    text-align: left !important;
    transition: all 0.15s ease !important;
}

[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item:hover > .menu-dropdown .nav-link::before,
[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item.flyout-open > .menu-dropdown .nav-link::before {
    content: "" !important;
    display: inline-block !important;
    width: 5px !important;
    height: 5px !important;
    border-radius: 50% !important;
    background: #cbd5e1 !important;
    margin-right: 10px !important;
    position: static !important;
    transform: none !important;
}

[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item:hover > .menu-dropdown .nav-link:hover,
[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item.flyout-open > .menu-dropdown .nav-link:hover {
    color: var(--etiop-maroon) !important;
    background: var(--etiop-maroon-subtle) !important;
}

[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item:hover > .menu-dropdown .nav-link:hover::before,
[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item.flyout-open > .menu-dropdown .nav-link:hover::before {
    background: var(--etiop-maroon) !important;
}

[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item:hover > .menu-dropdown .nav-link.active,
[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item.flyout-open > .menu-dropdown .nav-link.active {
    color: var(--etiop-maroon) !important;
    font-weight: 600 !important;
}

[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item:hover > .menu-dropdown .nav-link.active::before,
[data-sidebar-size="sm"] .app-menu.navbar-menu .navbar-nav .nav-item.flyout-open > .menu-dropdown .nav-link.active::before {
    background: var(--etiop-maroon) !important;
}

/* Special Badge for Pricing & Registration */
.badge-sidebar-pill {
    font-size: 10px;
    padding: 2px 7px;
    border-radius: 10px;
    font-weight: 600;
    margin-left: auto;
}
</style>

<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Single Brand Logo Link -->
        <a href="<?php echo e(route('root')); ?>" class="logo logo-light">
            <span class="logo-sm">
                <span class="etiop-brand-sm">E</span>
            </span>
            <span class="logo-lg">
                <span class="etiop-brand-lg">ETIOP</span>
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">
            <div id="two-column-menu"></div>
            
            <ul class="navbar-nav" id="navbar-nav">

                <!-- 1. DASHBOARD SECTION -->
                <li class="menu-title"><span>Overview</span></li>

                <?php if((isset($permissions)) && (($permissions['dashboard_viewown'] == 2) || ($permissions['dashboard_viewall'] == 2))): ?>
                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo e(request()->routeIs('root') || request()->routeIs('index') || request()->is('index') ? 'active' : ''); ?>" href="<?php echo e(route('root')); ?>">
                        <i class="ri-dashboard-2-line etiop-icon"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <?php endif; ?>
            
                <!-- 2. CORE CATALOG & ROLES -->
                <li class="menu-title"><i class="ri-more-fill"></i> <span>Catalog & Roles</span></li>
                
                <?php if((isset($permissions)) && (($permissions['category_viewown'] == 2) || ($permissions['category_add'] == 2) || 
                    ($permissions['category_viewall'] == 2) || ($permissions['category_edit'] == 2) || ($permissions['category_delete'] == 2))): ?>
                <li class="nav-item">
                    <a href="#sidebarCategories" class="nav-link menu-link <?php echo e(request()->routeIs('categories.*') ? 'active' : 'collapsed'); ?>" data-bs-toggle="collapse" role="button"
                       aria-expanded="<?php echo e(request()->routeIs('categories.*') ? 'true' : 'false'); ?>" aria-controls="sidebarCategories">
                        <i class="ri-apps-2-line etiop-icon"></i>
                        <span>Categories</span>
                    </a>
                    <div class="collapse menu-dropdown <?php echo e(request()->routeIs('categories.*') ? 'show' : ''); ?>" id="sidebarCategories" data-bs-parent="#navbar-nav">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="<?php echo e(route('categories.index')); ?>" class="nav-link <?php echo e(request()->routeIs('categories.*') ? 'active' : ''); ?>">All Categories</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <?php endif; ?>

                <?php if((isset($permissions)) && (($permissions['subcategory_viewown'] == 2) || ($permissions['subcategory_add'] == 2) || 
                    ($permissions['subcategory_viewall'] == 2) || ($permissions['subcategory_edit'] == 2) || ($permissions['subcategory_delete'] == 2))): ?>
                <li class="nav-item">
                    <a href="#sidebarSubCategories" class="nav-link menu-link <?php echo e(request()->routeIs('subcategories.*') ? 'active' : 'collapsed'); ?>" data-bs-toggle="collapse" role="button"
                       aria-expanded="<?php echo e(request()->routeIs('subcategories.*') ? 'true' : 'false'); ?>" aria-controls="sidebarSubCategories">
                        <i class="ri-node-tree etiop-icon"></i>
                        <span>Sub-category</span>
                    </a>
                    <div class="collapse menu-dropdown <?php echo e(request()->routeIs('subcategories.*') ? 'show' : ''); ?>" id="sidebarSubCategories" data-bs-parent="#navbar-nav">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="<?php echo e(route('subcategories.index')); ?>" class="nav-link <?php echo e(request()->routeIs('subcategories.*') ? 'active' : ''); ?>">All Sub-categories</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <?php endif; ?>

                <?php if((isset($permissions)) && (($permissions['role_viewown'] == 2) || 
                    ($permissions['role_viewall'] == 2) || ($permissions['role_edit'] == 2) || ($permissions['role_delete'] == 2) 
                    || ($permissions['rolepermission_viewown'] == 2) || 
                    ($permissions['rolepermission_viewall'] == 2) || ($permissions['rolepermission_edit'] == 2) || ($permissions['rolepermission_delete'] == 2))): ?>
                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo e(request()->routeIs('roles.*') || request()->routeIs('rolepermissions.*') ? 'active' : 'collapsed'); ?>" href="#sidebarRoles" data-bs-toggle="collapse" role="button"
                       aria-expanded="<?php echo e(request()->routeIs('roles.*') || request()->routeIs('rolepermissions.*') ? 'true' : 'false'); ?>" aria-controls="sidebarRoles">
                        <i class="ri-shield-keyhole-line etiop-icon"></i>
                        <span>All Roles</span>
                    </a>
                    <div class="collapse menu-dropdown <?php echo e(request()->routeIs('roles.*') || request()->routeIs('rolepermissions.*') ? 'show' : ''); ?>" id="sidebarRoles" data-bs-parent="#navbar-nav">
                        <ul class="nav nav-sm flex-column">
                            <?php if((isset($permissions)) && (($permissions['role_viewown'] == 2) || 
                                ($permissions['role_viewall'] == 2) || ($permissions['role_edit'] == 2) || ($permissions['role_delete'] == 2))): ?>
                            <li class="nav-item">
                                <a href="<?php echo e(route('roles.index')); ?>" class="nav-link <?php echo e(request()->routeIs('roles.*') ? 'active' : ''); ?>">All Roles</a>
                            </li>
                            <?php endif; ?>
                            <?php if((isset($permissions)) && (($permissions['rolepermission_viewown'] == 2) || 
                                ($permissions['rolepermission_viewall'] == 2) || ($permissions['rolepermission_edit'] == 2) || ($permissions['rolepermission_delete'] == 2))): ?>
                            <li class="nav-item">
                                <a href="<?php echo e(route('rolepermissions.index')); ?>" class="nav-link <?php echo e(request()->routeIs('rolepermissions.*') ? 'active' : ''); ?>">Role Permissions</a>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </li>
                <?php endif; ?>

                <!-- 3. USERS & STAFF -->
                <li class="menu-title"><i class="ri-more-fill"></i> <span>People</span></li>

                <?php if((isset($permissions)) && (($permissions['user_viewown'] == 2) || 
                    ($permissions['user_viewall'] == 2) || ($permissions['user_edit'] == 2) || ($permissions['user_delete'] == 2) 
                    || ($permissions['user_change_status'] == 2))): ?>
                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo e(request()->routeIs('userall.*') || request()->routeIs('ban-user') ? 'active' : 'collapsed'); ?>" href="#sidebarUsers" data-bs-toggle="collapse" role="button"
                       aria-expanded="<?php echo e(request()->routeIs('userall.*') || request()->routeIs('ban-user') ? 'true' : 'false'); ?>" aria-controls="sidebarUsers">
                        <i class="ri-user-settings-line etiop-icon"></i>
                        <span>Users Management</span>
                    </a>
                    <div class="collapse menu-dropdown <?php echo e(request()->routeIs('userall.*') || request()->routeIs('ban-user') ? 'show' : ''); ?>" id="sidebarUsers" data-bs-parent="#navbar-nav">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="<?php echo e(route('userall.index')); ?>" class="nav-link <?php echo e(request()->routeIs('userall.*') ? 'active' : ''); ?>">All Users</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo e(route('ban-user')); ?>" class="nav-link <?php echo e(request()->routeIs('ban-user') ? 'active' : ''); ?>">Banned Users</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <?php endif; ?>

                <?php if((isset($permissions)) && (($permissions['staff_viewown'] == 2) || 
                    ($permissions['staff_viewall'] == 2) || ($permissions['staff_edit'] == 2) || ($permissions['staff_delete'] == 2) 
                    || ($permissions['staff_change_status'] == 2))): ?>
                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo e(request()->routeIs('staff.*') ? 'active' : 'collapsed'); ?>" href="#sidebarStaff" data-bs-toggle="collapse" role="button"
                       aria-expanded="<?php echo e(request()->routeIs('staff.*') ? 'true' : 'false'); ?>" aria-controls="sidebarStaff">
                        <i class="ri-team-line etiop-icon"></i>
                        <span>Staff</span>
                    </a>
                    <div class="collapse menu-dropdown <?php echo e(request()->routeIs('staff.*') ? 'show' : ''); ?>" id="sidebarStaff" data-bs-parent="#navbar-nav">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="<?php echo e(route('staff.index')); ?>" class="nav-link <?php echo e(request()->routeIs('staff.*') ? 'active' : ''); ?>">All Staff</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <?php endif; ?>

                <?php if((isset($permissions)) && (($permissions['owners_viewown'] == 2) || 
                    ($permissions['owners_viewall'] == 2) || ($permissions['owners_edit'] == 2) || ($permissions['owners_delete'] == 2))): ?>
                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo e(request()->routeIs('shopowner*') ? 'active' : 'collapsed'); ?>" href="#sidebarOwner" data-bs-toggle="collapse" role="button"
                       aria-expanded="<?php echo e(request()->routeIs('shopowner*') ? 'true' : 'false'); ?>" aria-controls="sidebarOwner">
                        <i class="ri-user-star-line etiop-icon"></i>
                        <span>Business Owner</span>
                    </a>
                    <div class="collapse menu-dropdown <?php echo e(request()->routeIs('shopowner*') ? 'show' : ''); ?>" id="sidebarOwner" data-bs-parent="#navbar-nav">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="<?php echo e(route('shopownerindex')); ?>" class="nav-link <?php echo e(request()->routeIs('shopowner*') ? 'active' : ''); ?>">All Owners</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <?php endif; ?>

                <!-- 4. BUSINESS & ENGAGEMENT -->
                <li class="menu-title"><i class="ri-more-fill"></i> <span>Business & Media</span></li>

                <?php if((isset($permissions)) && (($permissions['banner_viewown'] == 2) || ($permissions['banner_add'] == 2) ||
                    ($permissions['banner_viewall'] == 2) || ($permissions['banner_edit'] == 2) || ($permissions['banner_delete'] == 2))): ?>
                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo e(request()->routeIs('banner.*') || request()->routeIs('location-banner.*') ? 'active' : 'collapsed'); ?>" href="#sidebarBanners" data-bs-toggle="collapse" role="button"
                       aria-expanded="<?php echo e(request()->routeIs('banner.*') || request()->routeIs('location-banner.*') ? 'true' : 'false'); ?>" aria-controls="sidebarBanners">
                        <i class="ri-image-2-line etiop-icon"></i>
                        <span>Banners</span>
                    </a>
                    <div class="collapse menu-dropdown <?php echo e(request()->routeIs('banner.*') || request()->routeIs('location-banner.*') ? 'show' : ''); ?>" id="sidebarBanners" data-bs-parent="#navbar-nav">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="<?php echo e(route('banner.index')); ?>" class="nav-link <?php echo e(request()->routeIs('banner.*') ? 'active' : ''); ?>">All Banners</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo e(route('location-banner.index')); ?>" class="nav-link <?php echo e(request()->routeIs('location-banner.*') ? 'active' : ''); ?>">Location Banners</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <?php endif; ?>

                <?php if((isset($permissions)) && (($permissions['shop_viewown'] == 2) || 
                    ($permissions['shop_viewall'] == 2) || ($permissions['shop_edit'] == 2) || ($permissions['shop_delete'] == 2) 
                    || ($permissions['shop_change_status'] == 2))): ?>
                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo e(request()->routeIs('shop.*') ? 'active' : 'collapsed'); ?>" href="#sidebarShops" data-bs-toggle="collapse" role="button"
                       aria-expanded="<?php echo e(request()->routeIs('shop.*') ? 'true' : 'false'); ?>" aria-controls="sidebarShops">
                        <i class="ri-store-2-line etiop-icon"></i>
                        <span>Business Management</span>
                    </a>
                    <div class="collapse menu-dropdown <?php echo e(request()->routeIs('shop.*') ? 'show' : ''); ?>" id="sidebarShops" data-bs-parent="#navbar-nav">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="<?php echo e(route('shop.index')); ?>" class="nav-link <?php echo e(request()->routeIs('shop.*') ? 'active' : ''); ?>">All Businesses</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <?php endif; ?>

                <?php if((isset($permissions)) && (($permissions['requirement_view'] == 2) || ($permissions['requirement_delete'] == 2))): ?>
                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo e(request()->routeIs('requirement.*') ? 'active' : 'collapsed'); ?>" href="#sidebarRequirements" data-bs-toggle="collapse" role="button"
                       aria-expanded="<?php echo e(request()->routeIs('requirement.*') ? 'true' : 'false'); ?>" aria-controls="sidebarRequirements">
                        <i class="ri-file-list-3-line etiop-icon"></i>
                        <span>Requirement</span>
                    </a>
                    <div class="collapse menu-dropdown <?php echo e(request()->routeIs('requirement.*') ? 'show' : ''); ?>" id="sidebarRequirements" data-bs-parent="#navbar-nav">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="<?php echo e(route('requirement.index')); ?>" class="nav-link <?php echo e(request()->routeIs('requirement.*') ? 'active' : ''); ?>">All Requirements</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <?php endif; ?>

                <?php if((isset($permissions)) && (($permissions['support_view'] == 2) || ($permissions['support_delete'] == 2))): ?>
                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo e(request()->routeIs('get-enquiry') || request()->routeIs('enquiry.*') ? 'active' : 'collapsed'); ?>" href="#sidebarEnquiries" data-bs-toggle="collapse" role="button"
                       aria-expanded="<?php echo e(request()->routeIs('get-enquiry') || request()->routeIs('enquiry.*') ? 'true' : 'false'); ?>" aria-controls="sidebarEnquiries">
                        <i class="ri-customer-service-2-line etiop-icon"></i>
                        <span>Support Enquiry</span>
                    </a>
                    <div class="collapse menu-dropdown <?php echo e(request()->routeIs('get-enquiry') || request()->routeIs('enquiry.*') ? 'show' : ''); ?>" id="sidebarEnquiries" data-bs-parent="#navbar-nav">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="<?php echo e(route('get-enquiry')); ?>" class="nav-link <?php echo e(request()->routeIs('get-enquiry') || request()->routeIs('enquiry.*') ? 'active' : ''); ?>">All Enquiries</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <?php endif; ?>

                <!-- 5. FINANCE & SETTINGS -->
                <?php if(Auth::user()->is_admin === 'admin'): ?>
                <li class="menu-title"><i class="ri-more-fill"></i> <span>Finance & Configuration</span></li>

                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo e(request()->is('payment-view*') ? 'active' : 'collapsed'); ?>" href="#paymentView" data-bs-toggle="collapse" role="button"
                       aria-expanded="<?php echo e(request()->is('payment-view*') ? 'true' : 'false'); ?>" aria-controls="paymentView">
                        <i class="ri-bank-card-line etiop-icon"></i>
                        <span>View Payments</span>
                    </a>
                    <div class="collapse menu-dropdown <?php echo e(request()->is('payment-view*') ? 'show' : ''); ?>" id="paymentView" data-bs-parent="#navbar-nav">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="<?php echo e(url('payment-view')); ?>" class="nav-link <?php echo e(request()->is('payment-view*') ? 'active' : ''); ?>">All Payments</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo e(request()->routeIs('notifications.*') ? 'active' : ''); ?>" href="<?php echo e(route('notifications.form')); ?>">
                        <i class="ri-notification-3-line etiop-icon"></i>
                        <span>Notifications</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo e(request()->routeIs('admin.pricing.settings*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.pricing.settings')); ?>">
                        <i class="ri-price-tag-3-line etiop-icon"></i>
                        <span>Pricing & Registration</span>
                        <span class="badge bg-danger-subtle text-danger badge-sidebar-pill">New</span>
                    </a>
                </li>
                <?php endif; ?>

            </ul>
        </div>
    </div>
    <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->
<div class="vertical-overlay"></div>
<?php /**PATH C:\laragon\www\ETIOP_MAIN\resources\views/layouts/sidebar.blade.php ENDPATH**/ ?>