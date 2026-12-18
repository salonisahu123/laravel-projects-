<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Portal') - Etiop Rapido</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --rapido-red: #dc2626;
            --rapido-red-dark: #b91c1c;
            --rapido-red-light: #fef2f2;
            --rapido-red-subtle: #fee2e2;
            --rapido-dark: #0f172a;
            --rapido-sidebar-bg: #ffffff;
            --rapido-sidebar-hover: #fef2f2;
            --rapido-border: #e2e8f0;
            --rapido-bg: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--rapido-bg);
            color: #1e293b;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar Styling (Red & White Modern Theme) */
        #sidebar-wrapper {
            width: 260px;
            min-height: 100vh;
            background: var(--rapido-sidebar-bg);
            transition: all 0.3s ease;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            border-right: 1px solid var(--rapido-border);
            box-shadow: 2px 0 12px rgba(0, 0, 0, 0.03);
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--rapido-border);
            text-decoration: none;
            background: #ffffff;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 55%, #b91c1c 100%);
            color: #ffffff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 800;
            box-shadow: 0 8px 18px -4px rgba(220, 38, 38, 0.42);
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        .brand-text {
            color: var(--rapido-dark);
            font-size: 1.22rem;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.5px;
        }

        .brand-text span {
            color: var(--rapido-red);
        }

        .brand-text small {
            display: block;
            font-size: 0.68rem;
            color: #94a3b8;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .sidebar-nav {
            padding: 1.25rem 0.85rem;
            flex: 1;
            overflow-y: auto;
        }

        .nav-section-title {
            font-size: 0.72rem;
            font-weight: 700;
            color: #94a3b8;
            padding: 0.75rem 0.75rem 0.35rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0.55rem 0.75rem;
            color: #475569;
            text-decoration: none;
            border-radius: 11px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 4px;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-icon-box {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: #f1f5f9;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-link i {
            width: 18px;
            font-size: 0.95rem;
            text-align: center;
            color: inherit;
            transition: all 0.2s ease;
        }

        .sidebar-link:hover {
            color: var(--rapido-red);
            background: #fff5f5;
        }

        .sidebar-link:hover .nav-icon-box {
            background: #fee2e2;
            color: var(--rapido-red);
        }

        .sidebar-link.active {
            color: #ffffff;
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            font-weight: 700;
            box-shadow: 0 6px 16px -4px rgba(220, 38, 38, 0.42);
        }

        .sidebar-link.active .nav-icon-box {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.2);
        }

        .sidebar-link.active i {
            color: #ffffff;
        }

        .sidebar-badge {
            font-size: 0.68rem;
            font-weight: 700;
            padding: 0.22rem 0.55rem;
            border-radius: 9999px;
            margin-left: auto;
            line-height: 1.1;
            transition: all 0.2s ease;
        }

        .sidebar-badge.badge-sky {
            background: #e0f2fe;
            color: #0369a1;
        }

        .sidebar-badge.badge-amber {
            background: #fef3c7;
            color: #b45309;
        }

        .sidebar-badge.badge-indigo {
            background: #e0e7ff;
            color: #4338ca;
        }

        .sidebar-link.active .sidebar-badge {
            background: rgba(255, 255, 255, 0.24) !important;
            color: #ffffff !important;
        }

        /* Global Professional Icon Containers & Alignment */
        .rapido-svg-icon {
            display: inline-block;
            vertical-align: middle;
        }

        .page-header-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
        }

        .btn.btn-link {
            justify-content: flex-start;
        }

        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--rapido-border);
            background: #fafafa;
        }

        #wrapper {
            width: 100%;
            min-height: 100vh;
            display: flex;
        }

        /* Page Content Wrapper - Full width coverage */
        #page-content-wrapper {
            margin-left: 260px;
            width: calc(100% - 260px);
            max-width: calc(100% - 260px);
            min-width: 0;
            flex: 1 1 auto;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        /* Top Navbar */
        .top-navbar {
            background: #ffffff;
            border-bottom: 1px solid var(--rapido-border);
            padding: 0.85rem 2rem;
            position: sticky;
            top: 0;
            z-index: 999;
            width: 100%;
        }

        main {
            width: 100%;
            padding: 1.75rem 2rem !important;
        }

        /* Red & White Buttons */
        .btn-rapido {
            background: var(--rapido-red);
            color: #ffffff;
            font-weight: 700;
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            transition: all 0.2s ease;
        }

        .btn-rapido:hover {
            background: var(--rapido-red-dark);
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(220, 38, 38, 0.35);
        }

        .btn-outline-rapido {
            background: transparent;
            color: var(--rapido-red);
            border: 1.5px solid var(--rapido-red);
            font-weight: 600;
            border-radius: 8px;
            padding: 0.45rem 0.95rem;
            transition: all 0.2s ease;
        }

        .btn-outline-rapido:hover {
            background: var(--rapido-red);
            color: #ffffff;
        }

        .badge-active {
            background: #dcfce7;
            color: #15803d;
            font-weight: 600;
            padding: 0.35rem 0.65rem;
            border-radius: 9999px;
            font-size: 0.78rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .badge-inactive {
            background: #fee2e2;
            color: #b91c1c;
            font-weight: 600;
            padding: 0.35rem 0.65rem;
            border-radius: 9999px;
            font-size: 0.78rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .badge-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }

        .badge-active .badge-dot {
            background: #22c55e;
        }

        .badge-inactive .badge-dot {
            background: #ef4444;
        }

        /* Cards */
        .card-custom {
            background: #ffffff;
            border: 1px solid var(--rapido-border);
            border-radius: 14px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.04);
            transition: all 0.2s ease;
        }

        .card-custom:hover {
            box-shadow: 0 6px 12px -2px rgba(0, 0, 0, 0.06);
        }

        .avatar-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--rapido-red-subtle);
            color: var(--rapido-red);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.95rem;
        }

        .avatar-circle-lg {
            width: 72px;
            height: 72px;
            font-size: 1.75rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--rapido-red);
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15);
        }

        .pagination .page-item.active .page-link {
            background-color: var(--rapido-red);
            border-color: var(--rapido-red);
            color: #ffffff;
        }

        .pagination .page-link {
            color: var(--rapido-dark);
        }

        @media (max-width: 991.98px) {
            #sidebar-wrapper {
                margin-left: -260px;
            }
            #sidebar-wrapper.toggled {
                margin-left: 0;
            }
            #page-content-wrapper {
                margin-left: 0;
                width: 100%;
                max-width: 100%;
            }
        }

        /* Modern Professional Notification Center Styles */
        .notif-dropdown-menu {
            width: 440px;
            max-width: calc(100vw - 24px);
            border: none !important;
            border-radius: 18px !important;
            box-shadow: 0 22px 50px -12px rgba(15, 23, 42, 0.24), 0 0 0 1px rgba(15, 23, 42, 0.06) !important;
            overflow: hidden;
        }
        .notif-scroll {
            max-height: 380px;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }
        .notif-scroll::-webkit-scrollbar {
            width: 5px;
        }
        .notif-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .notif-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        .notif-scroll::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        .notif-tabs-bar {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 8px 12px;
            display: flex;
            gap: 5px;
            overflow-x: auto;
            scrollbar-width: none;
        }
        .notif-tabs-bar::-webkit-scrollbar {
            display: none;
        }
        .notif-tab {
            font-size: 0.73rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 9999px;
            border: 1px solid transparent;
            background: transparent;
            color: #64748b;
            transition: all 0.15s ease;
            white-space: nowrap;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .notif-tab:hover {
            background: #e2e8f0;
            color: #0f172a;
        }
        .notif-tab.active {
            background: #dc2626;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(220, 38, 38, 0.3);
        }
        .notif-tab.active .badge {
            background: rgba(255, 255, 255, 0.25) !important;
            color: #ffffff !important;
        }
        .notif-item {
            padding: 0.85rem 1rem !important;
            transition: all 0.15s ease-in-out;
            position: relative;
            border-bottom: 1px solid #f1f5f9;
        }
        .notif-item:hover {
            background-color: #f8fafc !important;
        }
        .notif-item.unread {
            background-color: #fffafa;
        }
        .notif-item.unread::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3.5px;
            background: #dc2626;
            border-radius: 0 2px 2px 0;
        }
        .notif-avatar {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 0.95rem;
            box-shadow: inset 0 0 0 1px rgba(15, 23, 42, 0.05);
        }
        .notif-open-title {
            display: block !important;
            width: 100%;
            text-align: left !important;
            justify-content: flex-start !important;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            line-height: 1.3;
        }
        .notif-item:hover .notif-actions {
            opacity: 1;
            pointer-events: auto;
        }
        .notif-actions {
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.15s ease;
        }
        .notif-bell-btn {
            transition: all 0.2s ease;
        }
        .notif-bell-btn:hover {
            background-color: #fee2e2 !important;
            color: #dc2626 !important;
        }
        .notif-bell-btn.has-unread svg,
        .notif-bell-btn.has-unread i {
            animation: bellRing 3.5s ease infinite;
            transform-origin: top center;
        }
        .badge-pulse {
            animation: pulseDot 2s infinite;
        }
        @keyframes bellRing {
            0%, 50%, 100% { transform: rotate(0); }
            10%, 30% { transform: rotate(14deg); }
            20%, 40% { transform: rotate(-14deg); }
        }
        @keyframes pulseDot {
            0% { transform: translate(50%, -50%) scale(1); box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.7); }
            70% { transform: translate(50%, -50%) scale(1.08); box-shadow: 0 0 0 7px rgba(220, 38, 38, 0); }
            100% { transform: translate(50%, -50%) scale(1); box-shadow: 0 0 0 0 rgba(220, 38, 38, 0); }
        }
        .template-chip {
            font-size: 0.75rem;
            cursor: pointer;
            transition: all 0.15s ease;
            user-select: none;
        }
        .template-chip:hover {
            background: #fee2e2 !important;
            border-color: #dc2626 !important;
            color: #dc2626 !important;
        }
    </style>
    @yield('styles')
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <aside id="sidebar-wrapper">
            <a href="{{ route('dashboard') }}" class="sidebar-brand">
                <div class="brand-icon">
                    <x-icon name="brand-bike" size="23" stroke-width="2" />
                </div>
                <div class="brand-text">
                    Etiop <span>Rapido</span>
                    <small>Admin Portal</small>
                </div>
            </a>

            <div class="sidebar-nav">
                <div class="nav-section-title">Main Menu</div>
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="nav-icon-box">
                        <x-icon name="dashboard" size="17" />
                    </span>
                    <span>Dashboard</span>
                </a>

                <div class="nav-section-title">Fleet &amp; Users</div>
                <a href="{{ route('rides.index') }}" class="sidebar-link {{ request()->routeIs('rides.*') ? 'active' : '' }}">
                    <span class="nav-icon-box">
                        <x-icon name="rides" size="17" />
                    </span>
                    <span>Ride Bookings</span>
                </a>

                <a href="{{ route('parcels.index') }}" class="sidebar-link {{ request()->routeIs('parcels.*') ? 'active' : '' }}">
                    <span class="nav-icon-box">
                        <x-icon name="parcels" size="17" />
                    </span>
                    <span>Parcel Deliveries</span>
                    @php
                        $activeParcelsSidebar = \App\Models\Parcel::whereIn('status', ['order_created', 'in_transit'])->count();
                    @endphp
                    @if($activeParcelsSidebar > 0)
                        <span class="sidebar-badge badge-sky">{{ $activeParcelsSidebar }}</span>
                    @endif
                </a>

                <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <span class="nav-icon-box">
                        <x-icon name="users" size="17" />
                    </span>
                    <span>Users Module</span>
                </a>

                <a href="{{ route('drivers.index') }}" class="sidebar-link {{ (request()->routeIs('drivers.*') && !request()->routeIs('drivers.kyc-approvals')) ? 'active' : '' }}">
                    <span class="nav-icon-box">
                        <x-icon name="drivers" size="17" />
                    </span>
                    <span>Drivers Module</span>
                </a>

                <a href="{{ route('drivers.kyc-approvals') }}" class="sidebar-link {{ request()->routeIs('drivers.kyc-approvals') ? 'active' : '' }}">
                    <span class="nav-icon-box">
                        <x-icon name="kyc" size="17" />
                    </span>
                    <span>KYC Approvals</span>
                    @php
                        $pendingKycSidebar = \App\Models\Driver::whereIn('verification_status', ['pending', 'under_review'])->count();
                    @endphp
                    @if($pendingKycSidebar > 0)
                        <span class="sidebar-badge badge-amber">{{ $pendingKycSidebar }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.bank-accounts.index') }}" class="sidebar-link {{ request()->routeIs('admin.bank-accounts.*') ? 'active' : '' }}">
                    <span class="nav-icon-box">
                        <x-icon name="bank" size="17" />
                    </span>
                    <span>Bank Accounts KYC</span>
                    @php
                        $pendingBankSidebar = \App\Models\BankAccount::where('status', 'pending')->count();
                    @endphp
                    @if($pendingBankSidebar > 0)
                        <span class="sidebar-badge badge-indigo">{{ $pendingBankSidebar }}</span>
                    @endif
                </a>

                <div class="nav-section-title">Account</div>
                <a href="{{ route('profile') }}" class="sidebar-link {{ request()->routeIs('profile') ? 'active' : '' }}">
                    <span class="nav-icon-box">
                        <x-icon name="profile" size="17" />
                    </span>
                    <span>My Profile</span>
                </a>

                <a href="{{ route('password.change') }}" class="sidebar-link {{ request()->routeIs('password.change') ? 'active' : '' }}">
                    <span class="nav-icon-box">
                        <x-icon name="password" size="17" />
                    </span>
                    <span>Change Password</span>
                </a>
            </div>

            <div class="sidebar-footer">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <div class="avatar-circle" style="width: 34px; height: 34px; font-size: 0.85rem; background: var(--rapido-red-subtle); color: var(--rapido-red);">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <div class="small text-truncate" style="max-width: 130px;">
                            <div class="fw-bold text-dark text-truncate">{{ auth()->user()->name ?? 'Admin' }}</div>
                            <div class="text-muted small" style="font-size: 0.72rem;">{{ auth()->user()->role ?? 'Admin' }}</div>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-light border text-danger rounded-2 p-1 px-2" title="Logout">
                            <x-icon name="logout" size="16" />
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <!-- Top Navbar -->
            <header class="top-navbar d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-light d-lg-none border" id="sidebar-toggle">
                        <x-icon name="menu" size="18" />
                    </button>
                    <div>
                        <h5 class="mb-0 fw-bold text-dark">@yield('page-title', 'Overview')</h5>
                        <small class="text-muted d-none d-sm-inline">Etiop Rapido Ride-Hailing Operations System</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 rounded-pill d-none d-md-inline-flex align-items-center gap-2 fw-semibold">
                        <span class="rounded-circle bg-danger d-inline-block" style="width: 8px; height: 8px;"></span> Addis Ababa Live
                    </span>

                    <!-- Modern Professional Notification Center -->
                    <div class="dropdown" id="notificationDropdownContainer">
                        <button class="btn btn-light border rounded-circle d-flex align-items-center justify-content-center p-0 position-relative shadow-sm notif-bell-btn {{ ($unreadCount ?? 0) > 0 ? 'has-unread' : '' }}" 
                                style="width: 40px; height: 40px;" 
                                type="button" 
                                id="notificationBellBtn" 
                                data-bs-toggle="dropdown" 
                                data-bs-auto-close="outside"
                                title="Notifications & Fleet Alerts">
                            <x-icon name="bell" size="18" class="{{ ($unreadCount ?? 0) > 0 ? 'text-danger' : 'text-dark' }}" />
                            <span id="notif-badge-pill" 
                                  class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger shadow-sm badge-pulse {{ ($unreadCount ?? 0) > 0 ? '' : 'd-none' }}" 
                                  style="font-size: 0.68rem; padding: 0.35em 0.55em;">
                                {{ $unreadCount ?? 0 }}
                            </span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end shadow-lg notif-dropdown-menu p-0 mt-2">
                            <!-- Dropdown Header -->
                            <div class="p-3 bg-white border-bottom d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="fw-bold text-dark fs-6 d-inline-flex align-items-center gap-2">
                                        <x-icon name="bell" size="16" class="text-danger" />
                                        <span>Notifications</span>
                                    </div>
                                    <span id="notif-header-badge" class="badge bg-danger-subtle text-danger rounded-pill px-2 py-1 fw-bold small {{ ($unreadCount ?? 0) > 0 ? '' : 'd-none' }}">
                                        <span id="notif-count-text">{{ $unreadCount ?? 0 }}</span> Unread
                                    </span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" id="notifSoundToggle" class="btn btn-sm btn-light border p-1 rounded-circle text-muted" title="Toggle Notification Chime" style="width: 28px; height: 28px;">
                                        <i class="fa-solid fa-volume-high" id="soundIcon" style="font-size: 0.72rem;"></i>
                                    </button>
                                    <button type="button" 
                                            id="markAllReadBtn" 
                                            class="btn btn-sm btn-link text-decoration-none text-muted p-0 small fw-semibold" 
                                            style="font-size: 0.76rem;"
                                            title="Mark all as read">
                                        <i class="fa-solid fa-check-double text-danger"></i> Mark all read
                                    </button>
                                </div>
                            </div>

                            <!-- Interactive Filter Tabs -->
                            <div class="notif-tabs-bar" id="notifTabsBar">
                                <button type="button" class="notif-tab active" data-filter="all">
                                    All <span class="badge bg-secondary-subtle text-dark" id="tab-count-all" style="font-size: 0.65rem;">{{ $totalNotificationsCount ?? count($recentNotifications ?? []) }}</span>
                                </button>
                                <button type="button" class="notif-tab" data-filter="unread">
                                    Unread <span class="badge bg-danger text-white" id="tab-count-unread" style="font-size: 0.65rem;">{{ $unreadCount ?? 0 }}</span>
                                </button>
                                <button type="button" class="notif-tab" data-filter="ride">Trips</button>
                                <button type="button" class="notif-tab" data-filter="parcel">Parcels</button>
                                <button type="button" class="notif-tab" data-filter="driver">Captains</button>
                                <button type="button" class="notif-tab" data-filter="broadcast">Alerts</button>
                            </div>

                            <!-- Scrollable Notifications List with Sleek Slim Scrollbar -->
                            <div class="notif-scroll list-group list-group-flush" id="notificationList">
                                @forelse($recentNotifications ?? [] as $notif)
                                    <div class="list-group-item notif-item {{ !$notif->is_read ? 'unread' : '' }}" 
                                         id="notif-item-{{ $notif->id }}"
                                         data-notif-id="{{ $notif->id }}"
                                         data-id="{{ $notif->id }}"
                                         data-type="{{ $notif->type }}"
                                         data-read="{{ $notif->is_read ? '1' : '0' }}"
                                         style="cursor: pointer;"
                                         onclick="if(!event.target.closest('.notif-actions, button, a, form')) openNotificationDetail({{ $notif->id }})">
                                        <div class="d-flex align-items-start gap-3 w-100">
                                            <div class="notif-avatar" style="background: {{ $notif->icon_bg ?? '#fee2e2' }}; color: {{ $notif->icon_color ?? '#dc2626' }};">
                                                <i class="{{ $notif->icon ?? 'fa-solid fa-bell' }}"></i>
                                            </div>
                                            <div class="flex-grow-1" style="min-width: 0;">
                                                <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                                    <div class="d-flex align-items-center gap-2 flex-grow-1" style="min-width: 0;">
                                                        <button type="button" class="btn btn-link p-0 text-decoration-none fw-bold text-dark small notif-open-btn notif-open-title" onclick="openNotificationDetail({{ $notif->id }})" title="{{ $notif->title }}">
                                                            {{ $notif->title }}
                                                        </button>
                                                        @if($notif->type === 'ride')
                                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-1 py-0 flex-shrink-0" style="font-size: 0.62rem;">Trip</span>
                                                        @elseif($notif->type === 'parcel')
                                                            <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-1 py-0 flex-shrink-0" style="font-size: 0.62rem;">Parcel</span>
                                                        @elseif($notif->type === 'driver')
                                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-1 py-0 flex-shrink-0" style="font-size: 0.62rem;">KYC</span>
                                                        @elseif($notif->type === 'user')
                                                            <span class="badge border px-1 py-0 flex-shrink-0" style="font-size: 0.62rem; background: #ede9fe; color: #6d28d9;">Rider</span>
                                                        @elseif($notif->type === 'broadcast')
                                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-1 py-0 flex-shrink-0" style="font-size: 0.62rem;">Alert</span>
                                                        @elseif($notif->type === 'payment')
                                                            <span class="badge bg-warning-subtle text-warning-emphasis border px-1 py-0 flex-shrink-0" style="font-size: 0.62rem;">ETB</span>
                                                        @elseif($notif->type === 'warning')
                                                            <span class="badge bg-warning-subtle text-warning-emphasis border px-1 py-0 flex-shrink-0" style="font-size: 0.62rem;">Notice</span>
                                                        @endif
                                                    </div>
                                                    <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                                        @if(!$notif->is_read)
                                                            <span class="badge-dot-live bg-danger rounded-circle" style="width: 8px; height: 8px; display: inline-block;" title="Unread"></span>
                                                        @endif
                                                        <div class="notif-actions d-flex align-items-center gap-1">
                                                            @if(!$notif->is_read)
                                                                <button type="button" class="btn btn-sm btn-light border p-0 mark-single-read-btn text-success" data-id="{{ $notif->id }}" title="Mark read" style="width: 22px; height: 22px; line-height: 1;">
                                                                    <i class="fa-solid fa-check" style="font-size: 0.7rem;"></i>
                                                                </button>
                                                            @endif
                                                            <button type="button" class="btn btn-sm btn-light border p-0 dismiss-single-btn text-muted" data-id="{{ $notif->id }}" title="Dismiss" style="width: 22px; height: 22px; line-height: 1;">
                                                                <i class="fa-solid fa-xmark" style="font-size: 0.7rem;"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p class="text-secondary small mb-1 lh-sm text-truncate" style="font-size: 0.78rem; cursor: pointer;" title="{{ $notif->message }}" onclick="openNotificationDetail({{ $notif->id }})">
                                                    {{ $notif->message }}
                                                </p>
                                                <div class="d-flex align-items-center justify-content-between pt-1 text-muted" style="font-size: 0.71rem;">
                                                    <span class="d-inline-flex align-items-center gap-1"><x-icon name="clock" size="12" /> {{ $notif->created_at->diffForHumans() }}</span>
                                                    <button type="button" class="btn btn-link p-0 text-danger fw-semibold text-decoration-none notif-open-btn" onclick="openNotificationDetail({{ $notif->id }})" title="View Details" style="font-size: 0.73rem;">
                                                        Open <x-icon name="arrow-right" size="12" />
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-4 px-3 text-muted" id="emptyNotifPlaceholder">
                                        <i class="fa-regular fa-bell-slash fs-3 text-secondary mb-2"></i>
                                        <div class="fw-semibold text-dark small">No notifications right now</div>
                                        <small class="text-muted">You're all caught up with your fleet!</small>
                                    </div>
                                @endforelse
                            </div>

                            <!-- Dropdown Footer -->
                            <div class="p-2 border-top bg-light d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-outline-danger flex-grow-1 rounded-3 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#pushBroadcastModal">
                                    <x-icon name="send" size="14" /> Push Broadcast
                                </button>
                                <a href="{{ route('notifications.index') }}" class="btn btn-sm btn-light border flex-grow-1 rounded-3 py-2 text-dark fw-semibold text-center">
                                    <x-icon name="bell" size="14" /> View All (<span id="footer-total-count">{{ $totalNotificationsCount ?? count($recentNotifications ?? []) }}</span>)
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="dropdown">
                        <button class="btn btn-light border rounded-pill d-flex align-items-center gap-2 py-1 px-3 dropdown-toggle shadow-sm" type="button" data-bs-toggle="dropdown">
                            <div class="avatar-circle" style="width: 28px; height: 28px; font-size: 0.75rem; background: var(--rapido-red); color: #ffffff;">
                                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                            </div>
                            <span class="fw-semibold small d-none d-md-inline text-dark">{{ auth()->user()->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
                            <li class="px-3 py-2 border-bottom">
                                <div class="fw-bold small text-dark">{{ auth()->user()->name }}</div>
                                <div class="text-muted small">{{ auth()->user()->email }}</div>
                            </li>
                            <li>
                                <a class="dropdown-item py-2 small d-flex align-items-center gap-2" href="{{ route('profile') }}">
                                    <x-icon name="profile" size="15" class="text-danger" /> Edit Profile
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2 small d-flex align-items-center gap-2" href="{{ route('password.change') }}">
                                    <x-icon name="password" size="15" class="text-danger" /> Change Password
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger small fw-semibold d-flex align-items-center gap-2">
                                        <x-icon name="logout" size="15" /> Log Out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <!-- Alerts / Toast Messages -->
            <main class="p-4 flex-grow-1">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
                        <i class="fa-solid fa-circle-check fs-5 me-2 text-success"></i>
                        <div>{{ session('success') }}</div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
                        <i class="fa-solid fa-circle-xmark fs-5 me-2 text-danger"></i>
                        <div>{{ session('error') }}</div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                        <div class="fw-bold mb-1"><i class="fa-solid fa-circle-exclamation me-2"></i>Please resolve the following errors:</div>
                        <ul class="mb-0 ps-3 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-white border-top py-3 px-4 text-center text-muted small mt-auto">
                &copy; {{ date('Y') }} <strong>Etiop Rapido</strong>. All rights reserved. Addis Ababa, Ethiopia.
            </footer>
        </div>
    </div>

    <!-- Push Broadcast Modal -->
    <div class="modal fade" id="pushBroadcastModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header border-bottom py-3">
                    <h6 class="modal-title fw-bold text-dark"><i class="fa-solid fa-paper-plane text-danger me-2"></i>Send Push Broadcast</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="pushBroadcastForm" action="{{ route('notifications.broadcast') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <!-- Quick Templates -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase mb-2" style="font-size: 0.68rem; letter-spacing: 0.5px;">Quick Templates (Click to fill)</label>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-light text-dark border template-chip py-1 px-2 rounded-pill" data-title="High Demand Surge in Bole & Kazanchis!" data-msg="Captain demand is peaking in Bole & Kazanchis. Head towards central zones for 1.3x surge rates." data-audience="drivers">
                                    <i class="fa-solid fa-fire text-danger me-1"></i> High Demand
                                </span>
                                <span class="badge bg-light text-dark border template-chip py-1 px-2 rounded-pill" data-title="Weather Alert: Heavy Rain in Addis" data-msg="Heavy rain reported across Addis Ababa. Please drive safely with low speed. 15% rain bonus applied." data-audience="all">
                                    <i class="fa-solid fa-cloud-showers-heavy text-primary me-1"></i> Rain Surge
                                </span>
                                <span class="badge bg-light text-dark border template-chip py-1 px-2 rounded-pill" data-title="Driver Document Verification Notice" data-msg="Please ensure your Addis Ababa driving license and Vehicle Bolo are updated to maintain active status." data-audience="drivers">
                                    <i class="fa-solid fa-circle-check text-success me-1"></i> Document KYC
                                </span>
                                <span class="badge bg-light text-dark border template-chip py-1 px-2 rounded-pill" data-title="Weekend Rider 20% Discount" data-msg="Enjoy 20% off all city trips across Addis Ababa this weekend using Telebirr or CBE Birr!" data-audience="users">
                                    <i class="fa-solid fa-gift text-warning me-1"></i> Rider Promo
                                </span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Target Audience</label>
                            <select class="form-select" name="audience" id="broadcastAudience" required>
                                <option value="all">All Fleet & Customers (Addis Ababa)</option>
                                <option value="drivers">Active Captains / Drivers Only</option>
                                <option value="users">Registered Customers Only</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Notification Title</label>
                            <input type="text" class="form-control" name="title" id="broadcastTitle" placeholder="e.g. High Demand in Bole & Kazanchis!" required maxlength="255">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Message Content</label>
                            <textarea class="form-control" name="message" id="broadcastMessage" rows="3" placeholder="Enter message to broadcast to drivers / passengers..." required maxlength="1000"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-top py-2 px-4 bg-light rounded-bottom-4 d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="broadcastSubmitBtn" class="btn btn-rapido">
                            <i class="fa-solid fa-paper-plane me-1"></i> <span id="broadcastBtnText">Send Broadcast</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Notification Details Modal (Industry-Standard Modal for Viewing Notification Info) -->
    <div class="modal fade" id="notificationDetailModal" tabindex="-1" aria-labelledby="notificationDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <div class="modal-header py-3 px-4 border-bottom bg-light">
                    <div class="d-flex align-items-center gap-2">
                        <div id="notifModalAvatar" class="avatar-circle flex-shrink-0" style="width: 38px; height: 38px; font-size: 1rem; background: #fee2e2; color: #dc2626; border-radius: 10px;">
                            <i id="notifModalIcon" class="fa-solid fa-bell"></i>
                        </div>
                        <div>
                            <h6 class="modal-title fw-bold text-dark mb-0" id="notificationDetailModalLabel">Notification Details</h6>
                            <span id="notifModalCategory" class="badge bg-white text-secondary border px-2 py-0" style="font-size: 0.68rem;">Trip Update</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <!-- Loading Spinner -->
                    <div id="notifModalLoading" class="text-center py-4">
                        <div class="spinner-border text-danger spinner-border-sm me-2" role="status"></div>
                        <span class="text-muted small">Loading notification details...</span>
                    </div>

                    <!-- Details Content -->
                    <div id="notifModalContent" style="display: none;">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                            <h5 class="fw-bold text-dark mb-0 lh-sm" id="notifModalTitle">Notification Title</h5>
                            <span id="notifModalStatusBadge" class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 flex-shrink-0" style="font-size: 0.72rem;">Read</span>
                        </div>

                        <div class="d-flex align-items-center gap-3 text-muted small mb-3 pb-2 border-bottom" style="font-size: 0.78rem;">
                            <span><i class="fa-regular fa-clock me-1 text-secondary"></i><span id="notifModalTimeAgo">Just now</span></span>
                            <span><i class="fa-regular fa-calendar me-1 text-secondary"></i><span id="notifModalDateTime">--</span></span>
                        </div>

                        <div class="p-3 rounded-3 bg-light border mb-3">
                            <label class="form-label fw-bold text-uppercase text-secondary mb-1" style="font-size: 0.68rem; letter-spacing: 0.5px;">Message Details</label>
                            <p class="mb-0 text-dark" id="notifModalMessage" style="font-size: 0.92rem; white-space: pre-wrap; word-break: break-word;">
                                Message text goes here.
                            </p>
                        </div>

                        <div class="p-2 rounded-2 bg-light-subtle border small d-flex align-items-center justify-content-between text-muted" style="font-size: 0.75rem;">
                            <span><i class="fa-solid fa-hashtag me-1"></i> ID: <strong id="notifModalId" class="text-dark">--</strong></span>
                            <span><i class="fa-solid fa-shield-halved me-1 text-success"></i> Addis Ababa Operations Portal</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top py-2 px-4 bg-light d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-3 px-3 fw-semibold" data-bs-dismiss="modal">
                        <i class="fa-solid fa-xmark me-1"></i> Close
                    </button>
                    <a href="#" id="notifModalActionBtn" class="btn btn-danger btn-sm rounded-3 px-3 fw-semibold text-white shadow-sm">
                        <i id="notifModalActionIcon" class="fa-solid fa-arrow-up-right-from-square me-1"></i>
                        <span id="notifModalActionText">Go to Section</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Live Toast Alert Container (Top-Right Floating) -->
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1090; margin-top: 60px;">
        <div id="liveAppToast" class="toast align-items-center text-bg-dark border-0 shadow-lg rounded-4" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex align-items-center">
                <div class="toast-body d-flex align-items-center gap-3 py-3 px-3">
                    <div class="avatar-circle flex-shrink-0" id="toastIconCircle" style="width: 32px; height: 32px; background: #dc2626; color: #fff; font-size: 0.85rem;">
                        <i class="fa-solid fa-bell"></i>
                    </div>
                    <div>
                        <div class="fw-bold small text-white" id="toastTitle">Notification</div>
                        <div class="text-white-50 small" id="toastMessage">Action completed successfully.</div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white me-3 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar Toggle
        document.getElementById('sidebar-toggle')?.addEventListener('click', function() {
            document.getElementById('sidebar-wrapper').classList.toggle('toggled');
        });

        // Web Audio API Synthesized Chime (Soft 2-Tone Elegant Chime)
        function playNotifChime() {
            if (localStorage.getItem('notif_sound_muted') === 'true') return;
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;
                const ctx = new AudioCtx();
                const now = ctx.currentTime;

                const osc = ctx.createOscillator();
                const gain = ctx.createGain();

                osc.type = 'sine';
                osc.frequency.setValueAtTime(880, now); // A5
                osc.frequency.exponentialRampToValueAtTime(1320, now + 0.12); // E6

                gain.gain.setValueAtTime(0.12, now);
                gain.gain.exponentialRampToValueAtTime(0.001, now + 0.35);

                osc.connect(gain);
                gain.connect(ctx.destination);

                osc.start(now);
                osc.stop(now + 0.35);
            } catch (err) {
                // AudioContext autoplay restrictions handled silently
            }
        }

        // Toast & HTML Escape Helpers
        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function showLiveToast(title, message, iconClass = 'fa-bell', iconBg = '#dc2626') {
            const toastEl = document.getElementById('liveAppToast');
            if (!toastEl) return;
            document.getElementById('toastTitle').textContent = title;
            document.getElementById('toastMessage').textContent = message;
            const iconCircle = document.getElementById('toastIconCircle');
            iconCircle.style.background = iconBg;
            iconCircle.innerHTML = `<i class="fa-solid ${iconClass}"></i>`;
            const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
            toast.show();
        }

        // Notifications Management (AJAX, Filter Tabs, Audio Chime)
        document.addEventListener('DOMContentLoaded', function() {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

            // Sound Toggle Persistence
            const soundToggleBtn = document.getElementById('notifSoundToggle');
            const soundIcon = document.getElementById('soundIcon');
            const isMuted = localStorage.getItem('notif_sound_muted') === 'true';

            function updateSoundUI(muted) {
                if (!soundIcon) return;
                if (muted) {
                    soundIcon.className = 'fa-solid fa-volume-xmark text-danger';
                    if (soundToggleBtn) soundToggleBtn.title = 'Notification Sound: Muted (Click to Unmute)';
                } else {
                    soundIcon.className = 'fa-solid fa-volume-high text-muted';
                    if (soundToggleBtn) soundToggleBtn.title = 'Notification Sound: Active (Click to Mute)';
                }
            }
            updateSoundUI(isMuted);

            soundToggleBtn?.addEventListener('click', function(e) {
                e.stopPropagation();
                const currentlyMuted = localStorage.getItem('notif_sound_muted') === 'true';
                const newMuted = !currentlyMuted;
                localStorage.setItem('notif_sound_muted', newMuted ? 'true' : 'false');
                updateSoundUI(newMuted);
                if (!newMuted) {
                    playNotifChime();
                    showLiveToast('Sound Enabled', 'Notification chime will play on fleet alerts.', 'fa-volume-high', '#16a34a');
                } else {
                    showLiveToast('Sound Muted', 'Notification chime is muted.', 'fa-volume-xmark', '#64748b');
                }
            });

            // Update Badge Counts across UI
            function updateBadgeCount(count) {
                const badgePill = document.getElementById('notif-badge-pill');
                const headerBadge = document.getElementById('notif-header-badge');
                const countText = document.getElementById('notif-count-text');
                const bellBtn = document.getElementById('notificationBellBtn');
                const tabUnreadCount = document.getElementById('tab-count-unread');
                const pageUnreadCount = document.getElementById('notif-page-unread-count');
                const sidebarBadges = document.querySelectorAll('.notif-sidebar-badge');

                if (count > 0) {
                    if (badgePill) {
                        badgePill.textContent = count;
                        badgePill.classList.remove('d-none');
                    }
                    if (headerBadge) {
                        headerBadge.classList.remove('d-none');
                    }
                    if (countText) countText.textContent = count;
                    if (tabUnreadCount) tabUnreadCount.textContent = count;
                    if (pageUnreadCount) pageUnreadCount.textContent = count;
                    if (bellBtn) {
                        bellBtn.classList.add('has-unread');
                        const icon = bellBtn.querySelector('svg, i');
                        if (icon) {
                            icon.classList.remove('text-dark');
                            icon.classList.add('text-danger');
                        }
                    }
                    sidebarBadges.forEach(b => {
                        b.textContent = count;
                        b.classList.remove('d-none');
                    });
                } else {
                    if (badgePill) badgePill.classList.add('d-none');
                    if (headerBadge) headerBadge.classList.add('d-none');
                    if (tabUnreadCount) tabUnreadCount.textContent = '0';
                    if (pageUnreadCount) pageUnreadCount.textContent = '0';
                    if (bellBtn) {
                        bellBtn.classList.remove('has-unread');
                        const icon = bellBtn.querySelector('svg, i');
                        if (icon) {
                            icon.classList.remove('text-danger');
                            icon.classList.add('text-dark');
                        }
                    }
                    sidebarBadges.forEach(b => b.classList.add('d-none'));
                }
            }

            // Interactive Filter Tabs (All / Unread / Trips / Captains / Alerts)
            const tabButtons = document.querySelectorAll('.notif-tab');
            tabButtons.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    tabButtons.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    const filter = this.getAttribute('data-filter');
                    const items = document.querySelectorAll('#notificationList .notif-item');
                    let visibleCount = 0;

                    items.forEach(item => {
                        const type = item.getAttribute('data-type');
                        const isRead = item.getAttribute('data-read') === '1';

                        let matches = false;
                        if (filter === 'all') matches = true;
                        else if (filter === 'unread') matches = !isRead;
                        else if (filter === 'ride') matches = (type === 'ride');
                        else if (filter === 'parcel') matches = (type === 'parcel');
                        else if (filter === 'driver') matches = (type === 'driver');
                        else if (filter === 'broadcast') matches = (type === 'broadcast');

                        if (matches) {
                            item.style.display = 'block';
                            visibleCount++;
                        } else {
                            item.style.display = 'none';
                        }
                    });

                    // Manage empty placeholder
                    let emptyMsg = document.getElementById('notif-filter-empty');
                    if (visibleCount === 0) {
                        if (!emptyMsg) {
                            emptyMsg = document.createElement('div');
                            emptyMsg.id = 'notif-filter-empty';
                            emptyMsg.className = 'text-center py-4 px-3 text-muted';
                            emptyMsg.innerHTML = '<i class="fa-regular fa-bell-slash fs-4 text-secondary mb-2 d-block"></i><div class="fw-semibold text-dark small">No notifications in this category</div><small class="text-muted">You are all caught up!</small>';
                            document.getElementById('notificationList')?.appendChild(emptyMsg);
                        }
                        emptyMsg.style.display = 'block';
                    } else if (emptyMsg) {
                        emptyMsg.style.display = 'none';
                    }
                });
            });

            // Mark All as Read
            document.getElementById('markAllReadBtn')?.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                fetch('{{ route("notifications.mark-all-read") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        document.querySelectorAll('.notif-item').forEach(item => {
                            item.classList.remove('unread');
                            item.setAttribute('data-read', '1');
                            const dot = item.querySelector('.badge-dot-live');
                            if (dot) dot.remove();
                            const markBtn = item.querySelector('.mark-single-read-btn');
                            if (markBtn) markBtn.remove();
                        });
                        updateBadgeCount(0);
                        showLiveToast('All Caught Up!', 'All notifications marked as read.', 'fa-check-double', '#16a34a');
                    }
                })
                .catch(err => console.error('Error marking all as read:', err));
            });

            // Mark Single Notification as Read
            document.addEventListener('click', function(e) {
                const markBtn = e.target.closest('.mark-single-read-btn');
                if (markBtn) {
                    e.preventDefault();
                    e.stopPropagation();
                    const notifId = markBtn.getAttribute('data-id');
                    const notifItem = document.getElementById(`notif-item-${notifId}`);

                    fetch(`/notifications/${notifId}/read`, {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            if (notifItem) {
                                notifItem.classList.remove('unread');
                                notifItem.setAttribute('data-read', '1');
                                const dot = notifItem.querySelector('.badge-dot-live');
                                if (dot) dot.remove();
                                markBtn.remove();
                            }
                            updateBadgeCount(data.unread_count);
                        }
                    });
                }
            });

            // Dismiss / Delete Single Notification
            document.addEventListener('click', function(e) {
                const dismissBtn = e.target.closest('.dismiss-single-btn');
                if (dismissBtn) {
                    e.preventDefault();
                    e.stopPropagation();
                    const notifId = dismissBtn.getAttribute('data-id');
                    const notifItem = document.getElementById(`notif-item-${notifId}`);

                    fetch(`/notifications/${notifId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            if (notifItem) {
                                notifItem.style.transition = 'all 0.25s ease';
                                notifItem.style.opacity = '0';
                                notifItem.style.transform = 'translateX(20px)';
                                setTimeout(() => {
                                    notifItem.remove();
                                    const remaining = document.querySelectorAll('#notificationList .notif-item').length;
                                    const allCount = document.getElementById('tab-count-all');
                                    const footerCount = document.getElementById('footer-total-count');
                                    if (allCount && Number(allCount.textContent) > 0) {
                                        allCount.textContent = Math.max(remaining, Number(allCount.textContent) - 1);
                                    }
                                    if (footerCount && Number(footerCount.textContent) > 0) {
                                        footerCount.textContent = Math.max(remaining, Number(footerCount.textContent) - 1);
                                    }
                                }, 250);
                            }
                            updateBadgeCount(data.unread_count);
                        }
                    });
                }
            });

            // Global function to open industry-standard Notification Detail Modal
            window.openNotificationDetail = function(id) {
                // Smoothly close notification dropdown if open
                const notifDropdownToggle = document.getElementById('notificationBellBtn');
                if (notifDropdownToggle) {
                    const dropdownInstance = bootstrap.Dropdown.getInstance(notifDropdownToggle);
                    if (dropdownInstance) dropdownInstance.hide();
                }

                const modalEl = document.getElementById('notificationDetailModal');
                if (!modalEl) {
                    window.location.href = `/notifications/${id}`;
                    return;
                }

                const bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
                bsModal.show();

                const loadingEl = document.getElementById('notifModalLoading');
                const contentEl = document.getElementById('notifModalContent');
                const titleEl = document.getElementById('notifModalTitle');
                const messageEl = document.getElementById('notifModalMessage');
                const timeAgoEl = document.getElementById('notifModalTimeAgo');
                const dateTimeEl = document.getElementById('notifModalDateTime');
                const categoryEl = document.getElementById('notifModalCategory');
                const idEl = document.getElementById('notifModalId');
                const avatarEl = document.getElementById('notifModalAvatar');
                const iconEl = document.getElementById('notifModalIcon');
                const statusBadgeEl = document.getElementById('notifModalStatusBadge');
                const actionBtn = document.getElementById('notifModalActionBtn');
                const actionIcon = document.getElementById('notifModalActionIcon');
                const actionText = document.getElementById('notifModalActionText');

                loadingEl.style.display = 'block';
                contentEl.style.display = 'none';

                fetch(`/notifications/${id}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    }
                })
                .then(r => {
                    if (!r.ok) throw new Error('HTTP error ' + r.status);
                    return r.json();
                })
                .then(data => {
                    loadingEl.style.display = 'none';
                    contentEl.style.display = 'block';

                    if (data.success && data.notification) {
                        const n = data.notification;
                        titleEl.textContent = n.title;
                        messageEl.textContent = n.message;
                        timeAgoEl.textContent = n.time_ago;
                        dateTimeEl.textContent = n.created_at_formatted;
                        categoryEl.textContent = n.category_label || (n.type ? n.type.toUpperCase() : 'ALERT');
                        idEl.textContent = '#' + n.id;

                        if (avatarEl) {
                            avatarEl.style.background = n.icon_bg || '#fee2e2';
                            avatarEl.style.color = n.icon_color || '#dc2626';
                        }
                        if (iconEl) {
                            iconEl.className = n.icon || 'fa-solid fa-bell';
                        }

                        if (statusBadgeEl) {
                            statusBadgeEl.className = 'badge bg-success-subtle text-success border border-success-subtle px-2 py-1 flex-shrink-0';
                            statusBadgeEl.innerHTML = '<i class="fa-solid fa-check-double me-1"></i> Read';
                        }

                        if (actionBtn && n.action_url) {
                            actionBtn.href = n.action_url;
                            actionBtn.style.display = 'inline-flex';
                            if (actionText) actionText.textContent = n.action_label || 'Go to Section';
                            if (actionIcon) actionIcon.className = (n.action_icon || 'fa-solid fa-arrow-up-right-from-square') + ' me-1';
                        } else if (actionBtn) {
                            actionBtn.style.display = 'none';
                        }

                        // Update both dropdown items and /notifications page rows immediately
                        document.querySelectorAll(`[data-notif-id="${n.id}"]`).forEach(el => {
                            el.classList.remove('unread', 'bg-danger-subtle', 'bg-opacity-25');
                            el.setAttribute('data-read', '1');
                            el.querySelectorAll('.badge-dot-live, .notif-new-badge, .mark-single-read-btn, .notif-row-read-form').forEach(node => node.remove());
                        });

                        // Update unread count badge everywhere
                        if (typeof data.unread_count !== 'undefined') {
                            updateBadgeCount(data.unread_count);
                        }
                    }
                })
                .catch(err => {
                    loadingEl.style.display = 'none';
                    contentEl.style.display = 'block';
                    titleEl.textContent = 'Notification Details';
                    messageEl.textContent = 'Could not load details right now. Please try again.';
                    console.error('Error fetching notification detail:', err);
                });
            };

            // Clicking Unread Notification Link auto-marks as read
            document.addEventListener('click', function(e) {
                const link = e.target.closest('.notif-link');
                if (link) {
                    const notifId = link.getAttribute('data-id');
                    const notifItem = document.getElementById(`notif-item-${notifId}`);
                    if (notifItem && notifItem.classList.contains('unread')) {
                        fetch(`/notifications/${notifId}/read`, {
                            method: 'PATCH',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        });
                    }
                }
            });

            // Quick Template Chips Click Handler
            document.querySelectorAll('.template-chip').forEach(chip => {
                chip.addEventListener('click', function() {
                    const title = this.getAttribute('data-title');
                    const msg = this.getAttribute('data-msg');
                    const audience = this.getAttribute('data-audience');

                    const titleInput = document.getElementById('broadcastTitle');
                    const msgInput = document.getElementById('broadcastMessage');
                    const audienceInput = document.getElementById('broadcastAudience');

                    if (titleInput) titleInput.value = title;
                    if (msgInput) msgInput.value = msg;
                    if (audienceInput) audienceInput.value = audience;

                    // Brief highlight feedback
                    this.classList.add('bg-danger', 'text-white');
                    setTimeout(() => {
                        this.classList.remove('bg-danger', 'text-white');
                    }, 400);
                });
            });

            // Push Broadcast AJAX Submission
            document.getElementById('pushBroadcastForm')?.addEventListener('submit', function(e) {
                e.preventDefault();
                const form = this;
                const submitBtn = document.getElementById('broadcastSubmitBtn');
                const btnText = document.getElementById('broadcastBtnText');
                const originalText = btnText.innerHTML;

                submitBtn.disabled = true;
                btnText.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Broadcasting...';

                const formData = new FormData(form);

                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(r => r.json())
                .then(data => {
                    submitBtn.disabled = false;
                    btnText.innerHTML = originalText;

                    if (data.success) {
                        const modal = bootstrap.Modal.getInstance(document.getElementById('pushBroadcastModal'));
                        if (modal) modal.hide();
                        form.reset();

                        // Prepend newly created broadcast notification to list
                        const notifList = document.getElementById('notificationList');
                        const emptyPlaceholder = document.getElementById('emptyNotifPlaceholder');
                        if (emptyPlaceholder) emptyPlaceholder.remove();

                        const notif = data.notification;
                        const safeTitle = escapeHtml(notif.title);
                        const safeMessage = escapeHtml(notif.message);
                        const safeTimeAgo = escapeHtml(notif.time_ago);
                        const safeIcon = escapeHtml(notif.icon || 'fa-solid fa-bullhorn');
                        const newHtml = `
                            <div class="list-group-item notif-item unread" id="notif-item-${notif.id}" data-notif-id="${notif.id}" data-id="${notif.id}" data-type="broadcast" data-read="0" style="cursor: pointer;" onclick="if(!event.target.closest('.notif-actions, button, a, form')) openNotificationDetail(${notif.id})">
                                <div class="d-flex align-items-start gap-3 w-100">
                                    <div class="notif-avatar" style="background: ${escapeHtml(notif.icon_bg)}; color: ${escapeHtml(notif.icon_color)};">
                                        <i class="${safeIcon}"></i>
                                    </div>
                                    <div class="flex-grow-1" style="min-width: 0;">
                                        <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                            <div class="d-flex align-items-center gap-2 flex-grow-1" style="min-width: 0;">
                                                <button type="button" class="btn btn-link p-0 text-decoration-none fw-bold text-dark small notif-open-btn notif-open-title" onclick="openNotificationDetail(${notif.id})" title="${safeTitle}">
                                                    ${safeTitle}
                                                </button>
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-1 py-0 flex-shrink-0" style="font-size: 0.62rem;">Alert</span>
                                            </div>
                                            <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                                <span class="badge-dot-live bg-danger rounded-circle" style="width: 8px; height: 8px; display: inline-block;" title="Unread"></span>
                                                <div class="notif-actions d-flex align-items-center gap-1">
                                                    <button type="button" class="btn btn-sm btn-light border p-0 mark-single-read-btn text-success" data-id="${notif.id}" title="Mark read" style="width: 22px; height: 22px; line-height: 1;">
                                                        <i class="fa-solid fa-check" style="font-size: 0.7rem;"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-light border p-0 dismiss-single-btn text-muted" data-id="${notif.id}" title="Dismiss" style="width: 22px; height: 22px; line-height: 1;">
                                                        <i class="fa-solid fa-xmark" style="font-size: 0.7rem;"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <p class="text-secondary small mb-1 lh-sm text-truncate" style="font-size: 0.78rem;" title="${safeMessage}">
                                            ${safeMessage}
                                        </p>
                                        <div class="d-flex align-items-center justify-content-between pt-1 text-muted" style="font-size: 0.71rem;">
                                            <span><i class="fa-regular fa-clock me-1"></i>${safeTimeAgo}</span>
                                            <button type="button" class="btn btn-link p-0 text-danger fw-semibold text-decoration-none notif-open-btn" onclick="openNotificationDetail(${notif.id})" title="View Details" style="font-size: 0.73rem;">
                                                Open <i class="fa-solid fa-arrow-right ms-1" style="font-size: 0.65rem;"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        if (notifList) {
                            notifList.insertAdjacentHTML('afterbegin', newHtml);
                        }

                        // Update tabs count
                        const allCount = document.getElementById('tab-count-all');
                        const footerCount = document.getElementById('footer-total-count');
                        if (typeof data.total_count !== 'undefined') {
                            if (allCount) allCount.textContent = data.total_count;
                            if (footerCount) footerCount.textContent = data.total_count;
                        }

                        updateBadgeCount(data.unread_count);
                        playNotifChime();
                        showLiveToast('Broadcast Sent!', data.message, 'fa-bullhorn', '#db2777');
                    }
                })
                .catch(err => {
                    submitBtn.disabled = false;
                    btnText.innerHTML = originalText;
                    console.error('Error broadcasting notification:', err);
                    alert('Failed to send broadcast. Please try again.');
                });
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
