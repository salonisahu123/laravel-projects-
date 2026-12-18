<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"> -->
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('build/libs/swiper/swiper-bundle.min.css') }}">
    <link href="{{ URL::asset('build/libs/jsvectormap/css/jsvectormap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dragula/3.7.3/dragula.min.css">
    
    <style>

    .notification-wrapper{
        position: relative;
        margin-right: 20px;
    }
    
    .notification-bell{
        position: relative;
        cursor: pointer;
        font-size: 24px;
    }
    
    .notification-count{
        position: absolute;
        top: -8px;
        right: -8px;
        background: red;
        color: #fff;
        border-radius: 50%;
        font-size: 11px;
        min-width: 18px;
        height: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .notification-dropdown{
        position: absolute;
        top: 35px;
        right: 0;
        width: 320px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        display: none;
        z-index: 9999;
        max-height: 400px;
        overflow-y: auto;
    }
    
    .notification-header{
        padding: 15px;
        font-weight: 600;
        border-bottom: 1px solid #eee;
    }
    
    .notification-item{
        padding: 12px 15px;
        border-bottom: 1px solid #f1f1f1;
        cursor: pointer;
    }
    
    .notification-item:hover{
        background: #f9f9f9;
    }

    .notification-title{
        font-weight: 600;
        font-size: 14px;
    }
    
    .notification-message{
        font-size: 13px;
        color: #666;
        margin-top: 5px;
    }
    
    .notification-empty{
        padding: 20px;
        text-align: center;
        color: #888;
    }
    
    .notification-item.unread{
    background: #eef6ff;
    font-weight: 600;
    position: relative;
    }
    
    .notification-item.read{
        background: #fff;
        font-weight: 400;
        opacity: 0.75;
    }
    
    .notification-item .dot{
        position: absolute;
        right: 10px;
        top: 18px;
        width: 8px;
        height: 8px;
        background: green;
        border-radius: 50%;
    }

    /* Global safety guard: prevent oversized Tailwind pagination SVGs in Bootstrap 5 */
    nav[role="navigation"] svg,
    .pagination svg {
        width: 1rem !important;
        height: 1rem !important;
        max-width: 1rem !important;
        max-height: 1rem !important;
    }

    /* Live WhatsApp-style Unread Count Badge on Sidebar "Chats" across ALL pages */
    .sidebar-chat-badge {
        margin-left: auto;
        font-style: normal;
        background: #25D366;
        color: #ffffff !important;
        font-size: 11px;
        font-weight: 700;
        line-height: 1;
        min-width: 21px;
        height: 21px;
        padding: 0 6px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 0 0 2px rgba(37, 211, 102, 0.25);
        flex-shrink: 0;
    }
    .sidebar-chat-badge.d-none {
        display: none !important;
    }
    .sidebar.closed .menu li a .sidebar-chat-badge:not(.d-none) {
        display: inline-flex !important;
        position: absolute;
        top: 3px;
        right: 6px;
        min-width: 18px;
        height: 18px;
        font-size: 10px;
        padding: 0 4px;
    }

    /* =========================================================================
       GLOBAL CONTRAST & HOVER TEXT VISIBILITY ENHANCEMENTS (ALL PAGES)
       ========================================================================= */
    body {
        color: #1e293b;
    }

    /* Crisp, readable headings */
    h1, h2, h3, h4, h5, h6 {
        color: #0f172a;
    }

    /* Muted text high-contrast fix */
    .text-muted, .text-secondary {
        color: #475569 !important;
    }
    small, .small {
        color: inherit;
    }
    small.text-muted, .small.text-muted {
        color: #475569 !important;
    }

    /* Form labels & Inputs */
    label, .form-label {
        color: #0f172a !important;
        font-weight: 600;
    }
    .form-control, .form-select {
        color: #0f172a !important;
        font-weight: 500;
    }
    .form-control:focus, .form-select:focus {
        color: #0f172a !important;
        border-color: #2563eb !important;
    }

    /* =========================================================================
       FIXED HEADER & FIXED SIDEBAR TOP WITH INVISIBLE SMOOTH SCROLLING
       ========================================================================= */
    /* Header stays permanently fixed at top while page content scrolls */
    .header {
        position: sticky !important;
        top: 0 !important;
        z-index: 1020 !important;
        background: #ffffff !important;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04) !important;
    }

    /* Toggle Button Styling (Styled cleanly to match design) */
    .toggle-btn {
        font-size: 20px !important;
        cursor: pointer !important;
        color: #1d4ed8 !important;
        background-color: #eff6ff !important;
        border: 1px solid #dbeafe !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 38px !important;
        height: 38px !important;
        min-width: 38px !important;
        border-radius: 10px !important;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
        user-select: none !important;
        box-shadow: 0 1px 2px rgba(37, 99, 235, 0.06) !important;
        padding: 0 !important;
        margin-right: 10px !important;
        flex-shrink: 0 !important;
    }
    .toggle-btn:hover {
        background-color: #dbeafe !important;
        border-color: #bfdbfe !important;
        color: #1e40af !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 4px 8px rgba(37, 99, 235, 0.16) !important;
    }
    .toggle-btn:active {
        transform: scale(0.94) !important;
        box-shadow: none !important;
    }
    .toggle-btn i {
        pointer-events: none !important;
        display: block !important;
        line-height: 1 !important;
        font-weight: 700 !important;
    }

    /* Profile menu high z-index inside sticky header */
    .profile-menu {
        z-index: 1050 !important;
    }

    /* Sidebar full height flex column (Logo & Dashboards fixed, items below scrolling) */
    .sidebar {
        display: flex !important;
        flex-direction: column !important;
        height: 100vh !important;
        max-height: 100vh !important;
        overflow: hidden !important;
        padding: 10px 10px 0 10px !important;
        -ms-overflow-style: none !important;
        scrollbar-width: none !important;
        z-index: 1030 !important;
        transition: width 0.3s ease, margin 0.3s ease !important;
    }
    .sidebar::-webkit-scrollbar {
        display: none !important;
        width: 0 !important;
        height: 0 !important;
        background: transparent !important;
    }

    .main {
        transition: margin-left 0.3s ease !important;
    }

    .footer {
        transition: left 0.3s ease, width 0.3s ease !important;
    }

    /* Sidebar Logo styling in open state */
    .sidebar .logo {
        display: flex !important;
        align-items: center !important;
        justify-content: flex-start !important;
        padding: 6px 8px !important;
        min-height: 52px !important;
        max-height: 56px !important;
        overflow: hidden !important;
        transition: all 0.3s ease !important;
    }
    .sidebar:not(.closed) .logo-img {
        display: flex !important;
        max-height: 38px !important;
        max-width: 170px !important;
        width: auto !important;
        height: auto !important;
        object-fit: contain !important;
    }
    .sidebar:not(.closed) .logo-icon {
        display: none !important;
    }

    /* Fixed Top Section of Sidebar (Logo + Active Scope + Main : Dashboards) */
    .sidebar-header-fixed {
        flex-shrink: 0 !important;
        width: 100% !important;
        background: #ffffff !important;
        z-index: 5 !important;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 6px;
        margin-bottom: 4px;
    }

    /* Scrollable Lower Section (Starts after Dashboards) */
    .sidebar-menu-scrollable {
        flex: 1 1 0% !important;
        min-height: 0 !important;
        width: 100% !important;
        overflow-y: auto !important;
        overflow-x: hidden !important;
        -ms-overflow-style: none !important;  /* IE and Edge */
        scrollbar-width: none !important;     /* Firefox */
    }
    .sidebar-menu-scrollable::-webkit-scrollbar {
        display: none !important;             /* Chrome, Safari, Edge, Opera */
        width: 0 !important;
        height: 0 !important;
        background: transparent !important;
    }

    /* =========================================================================
       RESPONSIVE SIDEBAR, BACKDROP & LAYOUT ACROSS ALL WINDOW SIZES
       ========================================================================= */

    /* Desktop Breakpoint (>= 992px): Fixed 240px sidebar with 80px collapsed state */
    @media (min-width: 992px) {
        .sidebar {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            bottom: 0 !important;
            width: 240px !important;
            z-index: 1030 !important;
        }
        .main {
            margin-left: 240px !important;
            width: calc(100% - 240px) !important;
            min-height: 100vh;
        }
        .footer {
            left: 240px !important;
            width: calc(100% - 240px) !important;
        }

        /* Closed / Collapsed State on Desktop */
        .sidebar.closed {
            width: 80px !important;
            padding: 10px 6px 0 6px !important;
        }
        .sidebar.closed + * + .main,
        .sidebar.closed ~ .main {
            margin-left: 80px !important;
            width: calc(100% - 80px) !important;
        }
        .sidebar.closed + * + .main .footer,
        .sidebar.closed ~ .main .footer {
            left: 80px !important;
            width: calc(100% - 80px) !important;
        }

        .sidebar-backdrop {
            display: none !important;
        }
        .sidebar-mobile-close {
            display: none !important;
        }
    }

    /* Mobile & Tablet Breakpoint (< 992px): Off-canvas sliding drawer */
    @media (max-width: 991.98px) {
        .sidebar {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            bottom: 0 !important;
            width: 270px !important;
            max-width: 82vw !important;
            transform: translateX(-105%) !important;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            z-index: 1060 !important;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.25) !important;
            background: #ffffff !important;
        }
        .sidebar.mobile-open {
            transform: translateX(0) !important;
        }

        .main {
            margin-left: 0 !important;
            width: 100% !important;
            min-width: 0 !important;
        }
        .footer {
            left: 0 !important;
            width: 100% !important;
            margin-left: 0 !important;
            position: relative !important;
            text-align: center !important;
            padding: 14px 10px !important;
        }

        .sidebar-backdrop {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            background: rgba(15, 23, 42, 0.5) !important;
            backdrop-filter: blur(2px) !important;
            -webkit-backdrop-filter: blur(2px) !important;
            z-index: 1055 !important;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease !important;
        }
        .sidebar-backdrop.show {
            opacity: 1 !important;
            visibility: visible !important;
        }

        body.sidebar-mobile-active {
            overflow: hidden !important;
        }
    }

    /* Small Mobile (< 576px): Compact Header, Modals, Cards */
    @media (max-width: 575.98px) {
        .header {
            padding: 8px 12px !important;
            min-height: 56px !important;
        }
        .header .left-section {
            gap: 6px !important;
        }
        .header .welcome h2 {
            font-size: 14px !important;
            max-width: 130px !important;
        }
        .top-right {
            gap: 6px !important;
        }
        .company-switcher-btn {
            padding: 4px 8px !important;
            height: 32px !important;
        }
        .company-switcher-btn .switcher-text {
            display: none !important;
        }
        .company-switcher-btn .switcher-badge {
            font-size: 9px !important;
            padding: 2px 4px !important;
        }
        .notification-wrapper {
            margin-right: 6px !important;
        }
        .notification-bell {
            font-size: 20px !important;
        }
        .header-profile-img {
            width: 32px !important;
            height: 32px !important;
        }
        .content {
            padding: 12px 10px !important;
        }
        .modal-dialog {
            margin: 10px auto !important;
            max-width: 96% !important;
        }
    }

    /* Universal Table & DataTable Horizontal Scroll Responsiveness */
    .table-responsive,
    .dataTables_wrapper {
        width: 100% !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
    }
    .dataTables_wrapper .row {
        align-items: center;
        margin-left: 0 !important;
        margin-right: 0 !important;
    }
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 8px !important;
    }
    @media (max-width: 767.98px) {
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            text-align: center !important;
            display: flex !important;
            justify-content: center !important;
            width: 100% !important;
            margin: 4px 0 !important;
        }
        .dataTables_wrapper .dataTables_filter input {
            width: 100% !important;
            max-width: 250px !important;
        }
    }

    /* Horizontally scrollable tabs & pills across all pages */
    .nav-tabs,
    .nav-pills,
    .ws-nav-pills,
    .custom-ticket-nav {
        display: flex !important;
        flex-wrap: nowrap !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
        scrollbar-width: none !important;
        padding-bottom: 4px !important;
    }
    .nav-tabs::-webkit-scrollbar,
    .nav-pills::-webkit-scrollbar,
    .ws-nav-pills::-webkit-scrollbar,
    .custom-ticket-nav::-webkit-scrollbar {
        display: none !important;
    }
    .nav-tabs .nav-link,
    .nav-pills .nav-link,
    .ws-nav-pills .nav-link,
    .custom-ticket-nav .nav-link {
        white-space: nowrap !important;
        flex-shrink: 0 !important;
    }

    /* Sidebar Logo styling in closed (collapsed) state */
    .sidebar.closed .logo {
        padding: 6px 0 !important;
        justify-content: center !important;
        align-items: center !important;
        text-align: center !important;
        width: 100% !important;
    }
    .sidebar.closed .logo-img {
        display: none !important;
    }
    .sidebar.closed .logo-icon,
    .sidebar.closed .logo-icon-img,
    .sidebar.closed .logo img.logo-icon,
    .sidebar.closed .logo img.logo-icon-img,
    .sidebar.closed .logo img {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 36px !important;
        max-width: 36px !important;
        min-width: 36px !important;
        height: 36px !important;
        max-height: 36px !important;
        min-height: 36px !important;
        margin: 0 auto !important;
        object-fit: contain !important;
        border-radius: 8px !important;
    }

    /* Active scope badge in closed state */
    .sidebar.closed .sidebar-active-scope-badge {
        padding: 6px 4px !important;
        margin: 4px 2px !important;
        border-radius: 6px !important;
    }
    .sidebar.closed .sidebar-active-scope-badge i {
        font-size: 15px !important;
        margin: 0 !important;
    }
    .sidebar.closed .sidebar-active-scope-badge strong {
        font-size: 9px !important;
        max-width: 58px !important;
        margin: 0 auto !important;
    }
    .sidebar.closed .sidebar-active-scope-badge .badge {
        display: none !important;
    }

    /* Menu text and icons in closed state */
    .sidebar.closed .menu span {
        display: none !important;
    }
    .sidebar.closed .menu li a {
        justify-content: center !important;
        padding: 10px 0 !important;
        gap: 0 !important;
        text-align: center !important;
    }
    .sidebar.closed .menu li a i {
        font-size: 20px !important;
        margin: 0 !important;
    }
    .sidebar.closed .menu li a .ri-arrow-down-s-line,
    .sidebar.closed .menu li a .ri-arrow-right-s-line {
        display: none !important;
    }
    .sidebar.closed .submenu {
        display: none !important;
    }
    .sidebar.closed .menu-title {
        padding: 8px 0 !important;
        margin: 6px 8px !important;
        border-top: 1px solid #e2e8f0 !important;
        text-align: center !important;
    }
    .sidebar.closed .menu-title span {
        display: none !important;
    }

    /* Sidebar Section Divider Titles */
    .sidebar .menu-title {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #94a3b8;
        padding: 14px 18px 4px 18px;
        list-style: none;
        user-select: none;
    }
    .sidebar.closed .menu-title {
        padding: 8px 0;
        margin: 4px 10px;
        border-top: 1px solid #e2e8f0;
    }
    .sidebar.closed .menu-title span {
        display: none !important;
    }

    /* Sidebar Navigation Links, Spacing & Icons */
    .sidebar .menu li:not(.menu-title) {
        margin-bottom: 5px !important;
    }
    .sidebar .menu li.menu-title {
        margin-top: 10px !important;
        margin-bottom: 4px !important;
    }
    .sidebar .menu li a {
        color: #334155 !important;
        font-weight: 500;
        border-radius: 8px !important;
    }
    .sidebar .menu li a i {
        color: #64748b !important;
    }
    .sidebar .menu li a:hover,
    .sidebar .menu li.active > a {
        background: #1e40af !important;
        color: #ffffff !important;
        font-weight: 600;
    }
    .sidebar .menu li a:hover *,
    .sidebar .menu li.active > a * {
        color: #ffffff !important;
    }
    .sidebar .submenu li a {
        color: #475569 !important;
    }
    .sidebar .submenu li a:hover {
        background: #eff6ff !important;
        color: #1d4ed8 !important;
        font-weight: 600;
    }
    .sidebar .submenu li a:hover * {
        color: #1d4ed8 !important;
    }

    /* Submenu & Dropdown visibility in sidebar */
    .sidebar .submenu {
        padding-left: 20px !important;
        list-style: none !important;
        display: none !important;
        transition: all 0.2s ease !important;
    }
    .sidebar .submenu.show,
    .sidebar li.open > .submenu,
    .sidebar li.active.open > .submenu {
        display: block !important;
        visibility: visible !important;
    }
    .sidebar.closed .submenu,
    .sidebar.closed .submenu.show,
    .sidebar.closed li.open > .submenu {
        display: none !important;
    }
    .sidebar .nav-link .ri-arrow-down-s-line,
    .sidebar .nav-link .transition-arrow,
    .sidebar .nav-link .arrow {
        transition: transform 0.25s ease !important;
    }
    .sidebar .nav-link[aria-expanded="true"] .ri-arrow-down-s-line,
    .sidebar .nav-link:not(.collapsed) .ri-arrow-down-s-line,
    .sidebar .nav-link[aria-expanded="true"] .transition-arrow,
    .sidebar .nav-link:not(.collapsed) .transition-arrow,
    .sidebar .nav-link[aria-expanded="true"] .arrow,
    .sidebar .nav-link:not(.collapsed) .arrow,
    .sidebar li.open > a .arrow,
    .sidebar li.open > a .ri-arrow-down-s-line,
    .sidebar li.open > a .transition-arrow {
        transform: rotate(180deg) !important;
    }

    /* Button Visibility on Normal & Hover */
    .btn-secondary {
        background-color: #64748b !important;
        color: #ffffff !important;
        border-color: #64748b !important;
    }
    .btn-secondary:hover,
    .btn-secondary:focus {
        background-color: #475569 !important;
        border-color: #475569 !important;
        color: #ffffff !important;
    }

    .btn-light {
        background-color: #f1f5f9 !important;
        color: #0f172a !important;
        border: 1px solid #cbd5e1 !important;
    }
    .btn-light:hover,
    .btn-light:focus {
        background-color: #e2e8f0 !important;
        color: #0f172a !important;
        border-color: #94a3b8 !important;
    }

    /* ========================================================= */
    /* MULTI-TENANT COMPANY SWITCHER BUTTON & DROPDOWN FIX       */
    /* ========================================================= */
    #tenantSwitcherBtn,
    .company-switcher-btn {
        background-color: #ffffff !important;
        color: #1e3a8a !important;
        border: 1.5px solid #2563eb !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        transition: all 0.2s ease-in-out;
    }
    #tenantSwitcherBtn .switcher-icon,
    .company-switcher-btn .switcher-icon {
        color: #2563eb !important;
        transition: color 0.2s ease;
    }
    #tenantSwitcherBtn .switcher-text,
    .company-switcher-btn .switcher-text {
        color: #1e293b !important;
        font-weight: 600;
        transition: color 0.2s ease;
    }
    #tenantSwitcherBtn .switcher-badge,
    .company-switcher-btn .switcher-badge {
        background-color: #2563eb !important;
        color: #ffffff !important;
        font-size: 10px;
        transition: all 0.2s ease;
    }

    /* On Hover & Active State: Solid Rich Blue Background with Crisp White Text */
    #tenantSwitcherBtn:hover,
    #tenantSwitcherBtn:focus,
    #tenantSwitcherBtn[aria-expanded="true"],
    .company-switcher-btn:hover,
    .company-switcher-btn:focus,
    .company-switcher-btn[aria-expanded="true"] {
        background: #1d4ed8 !important;
        border-color: #1e40af !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(29, 78, 216, 0.25) !important;
    }
    #tenantSwitcherBtn:hover .switcher-text,
    #tenantSwitcherBtn:focus .switcher-text,
    #tenantSwitcherBtn[aria-expanded="true"] .switcher-text,
    .company-switcher-btn:hover .switcher-text,
    .company-switcher-btn:focus .switcher-text,
    .company-switcher-btn[aria-expanded="true"] .switcher-text,
    #tenantSwitcherBtn:hover .switcher-icon,
    #tenantSwitcherBtn:focus .switcher-icon,
    #tenantSwitcherBtn[aria-expanded="true"] .switcher-icon,
    .company-switcher-btn:hover .switcher-icon,
    .company-switcher-btn:focus .switcher-icon,
    .company-switcher-btn[aria-expanded="true"] .switcher-icon {
        color: #ffffff !important;
    }
    #tenantSwitcherBtn:hover .switcher-badge,
    #tenantSwitcherBtn:focus .switcher-badge,
    #tenantSwitcherBtn[aria-expanded="true"] .switcher-badge,
    .company-switcher-btn:hover .switcher-badge,
    .company-switcher-btn:focus .switcher-badge,
    .company-switcher-btn[aria-expanded="true"] .switcher-badge {
        background-color: #ffffff !important;
        color: #1d4ed8 !important;
    }

    /* Dropdown Items Inside Switcher */
    .company-switcher-menu {
        min-width: 280px;
        border-radius: 12px !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.15) !important;
        background: #ffffff !important;
        padding: 8px !important;
    }
    .company-switcher-item {
        color: #1e293b !important;
        padding: 8px 12px !important;
        border-radius: 8px !important;
        transition: all 0.15s ease;
        border: none;
        background: transparent;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        text-align: left;
    }
    .company-switcher-item:hover,
    .company-switcher-item:focus {
        background-color: #eff6ff !important;
        color: #1d4ed8 !important;
    }
    .company-switcher-item:hover *,
    .company-switcher-item:focus * {
        color: #1d4ed8 !important;
    }
    .company-switcher-item.active {
        background-color: #2563eb !important;
        color: #ffffff !important;
    }
    .company-switcher-item.active * {
        color: #ffffff !important;
    }
    .company-switcher-item .code-badge {
        font-size: 10px;
        padding: 2px 6px;
        border-radius: 4px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #475569;
    }
    .company-switcher-item:hover .code-badge {
        background: #dbeafe !important;
        color: #1d4ed8 !important;
        border-color: #bfdbfe !important;
    }
    .company-switcher-item.active .code-badge {
        background: rgba(255, 255, 255, 0.2) !important;
        color: #ffffff !important;
        border-color: rgba(255, 255, 255, 0.3) !important;
    }

    /* Outline Buttons on Hover & Active (Ensures background matches text color) */
    .btn-outline-primary:hover, .btn-outline-primary:active, .btn-outline-primary.active {
        background-color: #2563eb !important;
        border-color: #2563eb !important;
        color: #ffffff !important;
    }
    .btn-outline-primary:hover *, .btn-outline-primary:active *, .btn-outline-primary.active * {
        color: #ffffff !important;
    }
    .btn-outline-primary:focus:not(:hover):not(:active) {
        background-color: #ffffff !important;
        color: #2563eb !important;
        border-color: #2563eb !important;
    }
    .btn-outline-primary:focus:not(:hover):not(:active) * {
        color: #2563eb !important;
    }

    .btn-outline-secondary:hover, .btn-outline-secondary:active, .btn-outline-secondary.active {
        background-color: #64748b !important;
        border-color: #64748b !important;
        color: #ffffff !important;
    }
    .btn-outline-secondary:hover *, .btn-outline-secondary:active *, .btn-outline-secondary.active * {
        color: #ffffff !important;
    }
    .btn-outline-secondary:focus:not(:hover):not(:active) {
        background-color: #ffffff !important;
        color: #475569 !important;
        border-color: #94a3b8 !important;
    }
    .btn-outline-secondary:focus:not(:hover):not(:active) * {
        color: #475569 !important;
    }

    .btn-outline-success:hover, .btn-outline-success:active, .btn-outline-success.active {
        background-color: #16a34a !important;
        border-color: #16a34a !important;
        color: #ffffff !important;
    }
    .btn-outline-success:hover *, .btn-outline-success:active *, .btn-outline-success.active * {
        color: #ffffff !important;
    }
    .btn-outline-success:focus:not(:hover):not(:active) {
        background-color: #ffffff !important;
        color: #16a34a !important;
        border-color: #16a34a !important;
    }
    .btn-outline-success:focus:not(:hover):not(:active) * {
        color: #16a34a !important;
    }

    .btn-outline-danger:hover, .btn-outline-danger:active, .btn-outline-danger.active {
        background-color: #dc2626 !important;
        border-color: #dc2626 !important;
        color: #ffffff !important;
    }
    .btn-outline-danger:hover *, .btn-outline-danger:active *, .btn-outline-danger.active * {
        color: #ffffff !important;
    }
    .btn-outline-danger:focus:not(:hover):not(:active) {
        background-color: #ffffff !important;
        color: #dc2626 !important;
        border-color: #dc2626 !important;
    }
    .btn-outline-danger:focus:not(:hover):not(:active) * {
        color: #dc2626 !important;
    }

    .btn-outline-info:hover, .btn-outline-info:active, .btn-outline-info.active {
        background-color: #0284c7 !important;
        border-color: #0284c7 !important;
        color: #ffffff !important;
    }
    .btn-outline-info:hover *, .btn-outline-info:active *, .btn-outline-info.active * {
        color: #ffffff !important;
    }
    .btn-outline-info:focus:not(:hover):not(:active) {
        background-color: #ffffff !important;
        color: #0284c7 !important;
        border-color: #0284c7 !important;
    }
    .btn-outline-info:focus:not(:hover):not(:active) * {
        color: #0284c7 !important;
    }

    .btn-outline-dark:hover, .btn-outline-dark:active, .btn-outline-dark.active {
        background-color: #0f172a !important;
        border-color: #0f172a !important;
        color: #ffffff !important;
    }
    .btn-outline-dark:hover *, .btn-outline-dark:active *, .btn-outline-dark.active * {
        color: #ffffff !important;
    }
    .btn-outline-dark:focus:not(:hover):not(:active) {
        background-color: #ffffff !important;
        color: #0f172a !important;
        border-color: #0f172a !important;
    }
    .btn-outline-dark:focus:not(:hover):not(:active) * {
        color: #0f172a !important;
    }

    .btn-outline-warning:hover, .btn-outline-warning:focus, .btn-outline-warning.active,
    .btn-outline-warning:hover *, .btn-outline-warning:focus *, .btn-outline-warning.active * {
        color: #0f172a !important;
    }

    /* Solid Buttons on Hover */
    .btn-primary:hover *, .btn-primary:focus *, .btn-primary:active *,
    .btn-success:hover *, .btn-success:focus *, .btn-success:active *,
    .btn-danger:hover *, .btn-danger:focus *, .btn-danger:active *,
    .btn-dark:hover *, .btn-dark:focus *, .btn-dark:active * {
        color: #ffffff !important;
    }

    /* Dropdown Menus on Hover */
    .dropdown-menu {
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
    }
    .dropdown-item {
        color: #1e293b !important;
        font-weight: 500;
        padding: 8px 16px;
        transition: all 0.15s ease;
    }
    .dropdown-item:hover,
    .dropdown-item:focus {
        background-color: #2563eb !important;
        color: #ffffff !important;
    }
    .dropdown-item:hover *,
    .dropdown-item:focus * {
        color: #ffffff !important;
    }
    .dropdown-item.text-danger:hover,
    .dropdown-item.text-danger:focus {
        background-color: #dc2626 !important;
        color: #ffffff !important;
    }
    .dropdown-item.text-danger:hover *,
    .dropdown-item.text-danger:focus * {
        color: #ffffff !important;
    }

    /* Tables & Hover State */
    .table {
        color: #1e293b;
    }
    .table > :not(caption) > * > * {
        color: #1e293b;
    }
    .table thead th {
        color: #0f172a !important;
        font-weight: 700 !important;
        background-color: #f8fafc !important;
        border-bottom: 2px solid #e2e8f0 !important;
    }
    .table-hover tbody tr:hover,
    .table-hover tbody tr:hover > td,
    .table-hover tbody tr:hover > th {
        background-color: #f1f5f9 !important;
        color: #0f172a !important;
    }
    .table-hover tbody tr:hover a:not(.btn):not(.badge) {
        color: #1d4ed8 !important;
        text-decoration: underline;
    }

    /* Navigation Tabs & Pills (All Pages) */
    .nav-link {
        transition: all 0.2s ease;
    }
    .nav-link:hover:not(.active) {
        color: #0f172a !important;
    }
    .nav-pills .nav-link,
    .ws-nav-pills .nav-link,
    .custom-ticket-nav .nav-link {
        color: #334155 !important;
        background: #f1f5f9;
        font-weight: 600;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
    }
    .nav-pills .nav-link:hover:not(.active),
    .ws-nav-pills .nav-link:hover:not(.active),
    .custom-ticket-nav .nav-link:hover:not(.active) {
        background: #e2e8f0 !important;
        color: #0f172a !important;
        border-color: #cbd5e1 !important;
    }
    .nav-pills .nav-link.active,
    .ws-nav-pills .nav-link.active,
    .custom-ticket-nav .nav-link.active {
        background: #2563eb !important;
        color: #ffffff !important;
        border-color: #2563eb !important;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    }
    .nav-pills .nav-link.active *,
    .ws-nav-pills .nav-link.active *,
    .custom-ticket-nav .nav-link.active * {
        color: #ffffff !important;
    }
    .nav-tabs .nav-link {
        color: #475569 !important;
        font-weight: 600;
    }
    .nav-tabs .nav-link:hover:not(.active) {
        color: #1d4ed8 !important;
        background-color: #f8fafc;
        border-color: #e2e8f0 #e2e8f0 #f8fafc;
    }
    .nav-tabs .nav-link.active {
        color: #1d4ed8 !important;
        font-weight: 700;
        background-color: #ffffff !important;
        border-color: #dee2e6 #dee2e6 #ffffff !important;
    }

    /* DataTables Controls & Text Visibility */
    .dataTables_wrapper .dataTables_filter input,
    .dataTables_wrapper .dataTables_length select {
        color: #0f172a !important;
        font-weight: 500;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 4px 8px;
    }
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_length label,
    .dataTables_wrapper .dataTables_filter label {
        color: #334155 !important;
        font-weight: 500;
    }
    table.dataTable thead th:hover {
        color: #1d4ed8 !important;
    }

    /* Pagination */
    .pagination .page-link {
        color: #334155 !important;
        font-weight: 600;
    }
    .pagination .page-link:hover {
        background-color: #2563eb !important;
        color: #ffffff !important;
        border-color: #2563eb !important;
    }
    .pagination .page-item.active .page-link {
        background-color: #2563eb !important;
        border-color: #2563eb !important;
        color: #ffffff !important;
    }

    /* Badges */
    .badge {
        font-weight: 600;
    }
    .badge.bg-light,
    .badge.bg-light-subtle {
        color: #0f172a !important;
        background-color: #f1f5f9 !important;
        border: 1px solid #cbd5e1;
    }
    .badge.bg-primary-subtle {
        color: #1e40af !important;
        background-color: #dbeafe !important;
    }
    .badge.bg-success-subtle {
        color: #166534 !important;
        background-color: #dcfce7 !important;
    }
    .badge.bg-danger-subtle {
        color: #991b1b !important;
        background-color: #fee2e2 !important;
    }
    .badge.bg-warning-subtle {
        color: #92400e !important;
        background-color: #fef3c7 !important;
    }
    .badge.bg-info-subtle {
        color: #075985 !important;
        background-color: #e0f2fe !important;
    }
    .badge.bg-secondary-subtle {
        color: #334155 !important;
        background-color: #f1f5f9 !important;
    }

    /* Breadcrumbs */
    .breadcrumb a {
        color: #2563eb !important;
        font-weight: 600;
    }
    .breadcrumb a:hover {
        color: #1d4ed8 !important;
        text-decoration: underline !important;
    }
    .breadcrumb span:last-child,
    .breadcrumb-item.active {
        color: #0f172a !important;
        font-weight: 700;
    }

    /* Global Select2 Styling */
    .select2-container--default .select2-selection--single {
        height: 38px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        background-color: #ffffff !important;
        display: flex !important;
        align-items: center !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px !important;
        color: #0f172a !important;
        font-weight: 500 !important;
        font-size: 13px !important;
        padding-left: 12px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px !important;
        right: 8px !important;
    }
    /* Fix Select2 Clear Button: Place cleanly on the right before the arrow, NOT floating on the left */
    .select2-container--default .select2-selection--single .select2-selection__clear {
        position: absolute !important;
        right: 28px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        float: none !important;
        margin: 0 !important;
        width: 18px !important;
        height: 18px !important;
        line-height: 16px !important;
        text-align: center !important;
        border-radius: 50% !important;
        background-color: #f1f5f9 !important;
        color: #64748b !important;
        font-size: 13px !important;
        font-weight: bold !important;
        cursor: pointer !important;
        z-index: 2 !important;
        transition: all 0.2s ease !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__clear:hover {
        background-color: #fee2e2 !important;
        color: #ef4444 !important;
    }
    .select2-container--default.select2-container--focus .select2-selection--single,
    .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15) !important;
    }
    /* Select2 Multiple Choice Tags Styling */
    .select2-container--default .select2-selection--multiple {
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        min-height: 40px !important;
        padding: 3px 6px !important;
    }
    .select2-container--default.select2-container--focus .select2-selection--multiple,
    .select2-container--default.select2-container--open .select2-selection--multiple {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15) !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        background-color: #eff6ff !important;
        border: 1px solid #bfdbfe !important;
        color: #1e40af !important;
        border-radius: 6px !important;
        font-size: 12.5px !important;
        font-weight: 500 !important;
        padding: 3px 10px 3px 8px !important;
        margin: 3px 4px 3px 0 !important;
        line-height: normal !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        position: static !important;
        border: none !important;
        background: transparent !important;
        color: #3b82f6 !important;
        font-size: 15px !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        padding: 0 !important;
        margin: 0 !important;
        cursor: pointer !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        transition: color 0.15s ease !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
        color: #dc2626 !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__display {
        padding: 0 !important;
        color: #1e40af !important;
    }
    .select2-dropdown {
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.05) !important;
        overflow: hidden !important;
        z-index: 1065 !important;
    }
    .select2-dropdown .select2-search--dropdown,
    .select2-search--dropdown,
    .select2-search--dropdown.select2-search--hide {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        padding: 8px !important;
        background: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }
    .select2-dropdown .select2-search--dropdown .select2-search__field,
    .select2-search--dropdown .select2-search__field {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        width: 100% !important;
        box-sizing: border-box !important;
        height: 36px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        padding: 6px 12px 6px 36px !important;
        font-size: 13px !important;
        color: #0f172a !important;
        outline: none !important;
        background-color: #ffffff !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' width='16' height='16' fill='%2364748b'%3E%3Cpath d='M18.031 16.617l4.283 4.282-1.414 1.414-4.282-4.283A8.96 8.96 0 0 1 11 20c-4.968 0-9-4.032-9-9s4.032-9 9-9 9 4.032 9 9a8.96 8.96 0 0 1-1.969 5.617zm-2.006-.742A6.977 6.977 0 0 0 18 11c0-3.868-3.133-7-7-7-3.868 0-7 3.132-7 7 0 3.867 3.132 7 7 7a6.977 6.977 0 0 0 4.875-1.975l.15-.15z'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: 10px center !important;
        background-size: 16px 16px !important;
    }
    .select2-search--dropdown .select2-search__field::placeholder,
    .select2-search__field::placeholder,
    .select2-search--dropdown .select2-search__field::-webkit-input-placeholder,
    .select2-search__field::-webkit-input-placeholder,
    .select2-search--dropdown .select2-search__field::-moz-placeholder,
    .select2-search__field::-moz-placeholder,
    .select2-search--dropdown .select2-search__field:-ms-input-placeholder,
    .select2-search__field:-ms-input-placeholder {
        color: #64748b !important;
        -webkit-text-fill-color: #64748b !important;
        font-weight: 400 !important;
        font-size: 13px !important;
        opacity: 1 !important;
    }
    .select2-results__option--highlighted.select2-results__option--selectable {
        background-color: #3b82f6 !important;
        color: #ffffff !important;
    }

</style>
    
    @yield('css')

</head>

<body>

<div class="wrapper">

    @include('partials.sidebar')

    <!-- Mobile Sidebar Backdrop Overlay -->
    <div class="sidebar-backdrop d-lg-none" id="sidebarBackdrop"></div>

    <div class="main">
        @include('partials.header')

        <div class="content">
            @yield('content')
        </div>

        @include('partials.footer')
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script> -->

<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.colVis.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/dragula/3.7.3/dragula.min.js"></script>
<!--<script src="{{ asset('assets/js/app.js') }}"></script>-->
<script src="{{ URL::asset('build/libs/swiper/swiper-bundle.min.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/profile.init.js') }}"></script>
<!-- <script src="{{ URL::asset('build/js/app-old.js') }}"></script> -->
<script src="{{ URL::asset('build/libs/apexcharts/apexcharts.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/jsvectormap/js/jsvectormap.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/jsvectormap/maps/world-merc.js') }}"></script>
<!-- <script src="{{ URL::asset('build/js/pages/dashboard-ecommerce.init.js') }}"></script> -->
<script src="{{ URL::asset('build/libs/fullcalendar/index.global.min.js') }}"></script>
<!-- <script src="{{ URL::asset('build/js/pages/calendar.init.js') }}"></script> -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.lordicon.com/lordicon.js"></script>

<script>
// toastr.options = {
//     closeButton: true,
//     progressBar: true,
//     positionClass: "toast-top-right",
//     timeOut: "3000"
// };

// @if(session('success'))
//     toastr.success("{{ session('success') }}");
// @endif

@if(session('success'))
Swal.fire({
    title: 'Success!',
    text: "{{ session('success') }}",
    icon: 'success'
});
@endif

// =========================================================================
// GLOBAL SIDEBAR TOGGLE HANDLER (Available across ALL pages)
// =========================================================================
let isSidebarToggling = false;
window.toggleSidebar = function() {
    // Throttle guard: prevents double execution on same click
    if (isSidebarToggling) return;
    isSidebarToggling = true;
    setTimeout(function() { isSidebarToggling = false; }, 250);

    const sidebar = document.getElementById("sidebar");
    const backdrop = document.getElementById("sidebarBackdrop");
    if (!sidebar) {
        console.warn("Sidebar #sidebar element not found");
        return;
    }

    const isMobile = window.innerWidth < 992;
    if (isMobile) {
        const isOpen = sidebar.classList.toggle("mobile-open");
        if (backdrop) {
            backdrop.classList.toggle("show", isOpen);
        }
        document.body.classList.toggle("sidebar-mobile-active", isOpen);
    } else {
        sidebar.classList.toggle("closed");
        const isClosed = sidebar.classList.contains("closed");

        try {
            localStorage.setItem("pm_sidebar_closed", isClosed ? "1" : "0");
        } catch (e) {}
    }
};

document.addEventListener("DOMContentLoaded", function() {
    // Restore sidebar state from localStorage across all pages (desktop only)
    try {
        if (window.innerWidth >= 992 && localStorage.getItem("pm_sidebar_closed") === "1") {
            const sidebar = document.getElementById("sidebar");
            if (sidebar) sidebar.classList.add("closed");
        }
    } catch (e) {}

    // Unified delegated click listener on document for maximum reliability
    document.addEventListener("click", function(e) {
        const toggleBtn = e.target.closest("#sidebarToggleBtn, .toggle-btn");
        if (toggleBtn) {
            e.preventDefault();
            e.stopPropagation();
            window.toggleSidebar();
        }
    });

    // Close mobile sidebar on backdrop click
    const backdrop = document.getElementById("sidebarBackdrop");
    if (backdrop) {
        backdrop.addEventListener("click", function() {
            const sidebar = document.getElementById("sidebar");
            if (sidebar) sidebar.classList.remove("mobile-open");
            backdrop.classList.remove("show");
            document.body.classList.remove("sidebar-mobile-active");
        });
    }

    // Auto-close mobile sidebar when clicking any regular sidebar navigation link
    document.addEventListener("click", function(e) {
        if (window.innerWidth < 992) {
            const link = e.target.closest('.sidebar .menu li a:not(.sidebar-dropdown-toggle)');
            if (link) {
                const sidebar = document.getElementById("sidebar");
                const backdrop = document.getElementById("sidebarBackdrop");
                if (sidebar) sidebar.classList.remove("mobile-open");
                if (backdrop) backdrop.classList.remove("show");
                document.body.classList.remove("sidebar-mobile-active");
            }
        }
    });

    // Handle window resize: clean up mobile drawer state if resized to desktop
    window.addEventListener("resize", function() {
        if (window.innerWidth >= 992) {
            const sidebar = document.getElementById("sidebar");
            const backdrop = document.getElementById("sidebarBackdrop");
            if (sidebar) sidebar.classList.remove("mobile-open");
            if (backdrop) backdrop.classList.remove("show");
            document.body.classList.remove("sidebar-mobile-active");
        }
    });

    // Sidebar Submenu Dropdown Toggle (Leads, etc.) - rock solid
    document.addEventListener("click", function(e) {
        const toggle = e.target.closest('.sidebar-dropdown-toggle');
        if (toggle) {
            e.preventDefault();
            e.stopPropagation();

            const parentLi = toggle.closest('li');
            const targetSelector = toggle.getAttribute('data-target') || '#leadsMenu';
            const targetMenu = document.querySelector(targetSelector);
            const sidebar = document.getElementById('sidebar');

            // If sidebar is collapsed on desktop, clicking dropdown expands it first
            if (sidebar && sidebar.classList.contains('closed')) {
                sidebar.classList.remove('closed');
                try { localStorage.setItem("pm_sidebar_closed", "0"); } catch(err) {}
            }

            if (parentLi && targetMenu) {
                const isOpen = parentLi.classList.contains('open') || targetMenu.classList.contains('show');
                if (isOpen) {
                    parentLi.classList.remove('open');
                    targetMenu.classList.remove('show');
                    toggle.classList.add('collapsed');
                    toggle.setAttribute('aria-expanded', 'false');
                } else {
                    parentLi.classList.add('open');
                    targetMenu.classList.add('show');
                    toggle.classList.remove('collapsed');
                    toggle.setAttribute('aria-expanded', 'true');
                }
            }
        }
    });

    // Company Switcher Dropdown Robust Toggle
    document.addEventListener("click", function(e) {
        const btn = e.target.closest('#tenantSwitcherBtn, .company-switcher-btn');
        if (btn) {
            const dropdownWrapper = btn.closest('.dropdown');
            if (dropdownWrapper) {
                const menu = dropdownWrapper.querySelector('.company-switcher-menu, .dropdown-menu');
                if (menu) {
                    // Check if Bootstrap is loaded
                    if (typeof bootstrap !== 'undefined' && bootstrap.Dropdown) {
                        const bsDropdown = bootstrap.Dropdown.getOrCreateInstance(btn);
                        // Bootstrap manages the toggle
                    } else {
                        // Fallback manual toggle
                        e.preventDefault();
                        const isOpen = menu.classList.contains('show');
                        if (isOpen) {
                            menu.classList.remove('show');
                            btn.classList.remove('show');
                            btn.setAttribute('aria-expanded', 'false');
                        } else {
                            menu.classList.add('show');
                            btn.classList.add('show');
                            btn.setAttribute('aria-expanded', 'true');
                        }
                    }
                }
            }
        } else if (!e.target.closest('.company-switcher-wrapper')) {
            const openMenus = document.querySelectorAll('.company-switcher-menu.show');
            openMenus.forEach(function(m) {
                m.classList.remove('show');
                const pBtn = m.closest('.dropdown')?.querySelector('.dropdown-toggle');
                if (pBtn) {
                    pBtn.classList.remove('show');
                    pBtn.setAttribute('aria-expanded', 'false');
                }
            });
        }
    });

    // Forward mouse wheel scrolling from fixed sidebar header to scrollable menu
    const fixedHeader = document.querySelector(".sidebar-header-fixed");
    const scrollableMenu = document.getElementById("sidebarMenuScrollable");
    if (fixedHeader && scrollableMenu) {
        fixedHeader.addEventListener("wheel", function(e) {
            scrollableMenu.scrollTop += e.deltaY;
        }, { passive: true });
    }

    // Auto-scroll scrollable menu to make active item visible if needed
    if (scrollableMenu) {
        const activeItem = scrollableMenu.querySelector("li.active, li.nav-item.active");
        if (activeItem) {
            const topPos = activeItem.offsetTop;
            if (topPos > scrollableMenu.clientHeight - 80) {
                scrollableMenu.scrollTop = topPos - 100;
            }
        }
    }
    // Real-time Single Device Session Monitor & Silent Keep-Alive (every 20s)
    (function() {
        let isLoggingOut = false;
        let sessionHeartbeat = setInterval(function() {
            if (isLoggingOut) return;
            fetch("{{ route('session.keepAlive') }}", {
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    "Accept": "application/json"
                }
            })
            .then(function(res) {
                if (res.status === 401) {
                    return res.json().catch(function() { return { logged_out_by_other_device: true }; });
                }
                return res.json().catch(function() { return {}; });
            })
            .then(function(data) {
                if (data && data.logged_out_by_other_device) {
                    isLoggingOut = true;
                    clearInterval(sessionHeartbeat);
                    if (window.Swal) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Session Terminated',
                            text: 'Aapka account kisi doosre system ya browser par login hua hai. Is system se logout kiya ja raha hai.',
                            confirmButtonText: 'OK',
                            allowOutsideClick: false
                        }).then(function() {
                            window.location.href = "{{ route('login') }}";
                        });
                    } else {
                        alert('Aapka account kisi doosre system ya browser par login hua hai. Is system se logout kiya ja raha hai.');
                        window.location.href = "{{ route('login') }}";
                    }
                }
            })
            .catch(function(err) {});
        }, 20000);
    })();
});
</script>
 @yield('script')
</body>
</html>