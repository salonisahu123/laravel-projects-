<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-layout="vertical" data-topbar="light" data-sidebar="light"
    data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable" data-theme="default"
    data-theme-colors="default">

<head>
    <meta charset="utf-8" />
    <title>@yield('title') | SOMYA HRMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ URL::asset('build/images/logo-dark.png') }}">
    @include('layouts.head-css')
    
    <style>
        body {
            background-color: #f3f4f6;
        }
        
        /* Custom Business Sidebar */
        .business-sidebar {
            width: 260px;
            background: #fff;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1001;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
            overflow-y: auto;
        }
        
        .business-logo {
            padding: 20px;
            display: block;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .business-logo img {
            height: 24px;
        }
        
        .business-nav {
            padding: 20px 0;
        }
        
        .business-nav-title {
            padding: 10px 20px;
            font-size: 11px;
            font-weight: 700;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .business-nav-item {
            display: block;
            padding: 10px 20px;
            color: #374151;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .business-nav-item:hover, .business-nav-item.active {
            background: #f3f4f6;
            color: #2563eb;
        }
        
        .business-nav-item i {
            margin-right: 10px;
            font-size: 16px;
            vertical-align: middle;
            color: #9ca3af;
        }
        
        .business-nav-item:hover i, .business-nav-item.active i {
            color: #2563eb;
        }

        /* Partner Badge */
        .partner-badge {
            background: #10b981;
            color: white;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 10px;
            margin-left: 5px;
            font-weight: 600;
        }

        /* Active highlight for nav */
        .business-nav-item.active {
            border-left: 3px solid #2563eb;
            background: #f9fafb;
        }

        /* Topbar & Content */
        .business-topbar {
            position: fixed;
            top: 0;
            right: 0;
            left: 260px;
            height: 70px;
            background: #fff;
            z-index: 1000;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
        }
        
        .business-content {
            margin-left: 260px;
            margin-top: 70px;
            padding: 24px;
            min-height: calc(100vh - 70px);
        }

        /* Profile Dropdown in Topbar */
        .profile-user {
            display: flex;
            align-items: center;
            cursor: pointer;
        }
        
        .profile-user img {
            height: 32px;
            width: 32px;
            border-radius: 50%;
            margin-right: 10px;
        }

        .profile-details {
            text-align: right;
            margin-right: 10px;
        }

        .profile-name {
            font-size: 14px;
            font-weight: 600;
            color: #111827;
            margin: 0;
        }
        
        .profile-email {
            font-size: 12px;
            color: #6b7280;
            margin: 0;
        }
    </style>
    @yield('css')
</head>

<body>
    
    <!-- Sidebar -->
    <div class="business-sidebar">
        <a href="{{ route('business.dashboard') }}" class="business-logo">
            <!-- You can replace with actual runtime logo -->
            <img src="{{ URL::asset('build/images/logo-dark.png') }}" alt="SOMYA HRMS">
        </a>
        
        <div class="business-nav">
            
            <div class="business-nav-title">BUSINESSES</div>
            <a href="{{ route('business.dashboard') }}" class="business-nav-item {{ request()->routeIs('business.dashboard') ? 'active' : '' }}">
                <i class="ri-list-check"></i> List of Business
            </a>
            <a href="{{ route('business.add') }}" class="business-nav-item {{ request()->routeIs('business.add') ? 'active' : '' }}">
                <i class="ri-add-circle-line"></i> Add New Business
            </a>

            @if(Auth::user()->hasRole('Super Admin') || Auth::user()->hasRole('Admin') || Auth::user()->can('manage_users_and_roles_users') || Auth::user()->can('manage_users_and_roles_roles'))
            <div class="business-nav-title mt-3">USER MANAGEMENT</div>
            @if(Auth::user()->hasRole('Super Admin') || Auth::user()->hasRole('Admin') || Auth::user()->can('manage_users_and_roles_users'))
            <a href="{{ route('users.index') }}" class="business-nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="ri-user-settings-line"></i> Users
            </a>
            @endif
            
            @if(Auth::user()->hasRole('Super Admin') || Auth::user()->hasRole('Admin') || Auth::user()->can('manage_users_and_roles_roles'))
            <a href="{{ route('roles.index') }}" class="business-nav-item {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                <i class="ri-shield-keyhole-line"></i> Roles & Permissions
            </a>
            @endif
            @endif

            <div class="business-nav-title mt-3">ACCOUNT</div>
            <a href="{{ route('account.index') }}" class="business-nav-item {{ request()->routeIs('account.index') ? 'active' : '' }}">
                <i class="ri-user-settings-line"></i> My Account
            </a>
            <a href="#" class="business-nav-item mt-2" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="ri-logout-box-r-line"></i> Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
            
        </div>
    </div>

    <!-- Topbar -->
    <div class="business-topbar">
        <div style="display: flex; align-items: center; gap: 15px;">
            <button type="button" onclick="history.back()" style="background: none; border: none; cursor: pointer; display: flex; align-items: center; gap: 5px; font-size: 14px; font-weight: 500; color: #4b5563;">
                <i class="ri-arrow-left-line" style="font-size: 18px;"></i> Back
            </button>
            <!-- Breadcrumbs or left topbar items can go here -->
            @yield('topbar-left')
        </div>
        
        <div class="dropdown">
            <div class="profile-user" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="profile-details">
                    <p class="profile-name">{{ Auth::user()->name }}</p>
                    <p class="profile-email">{{ Auth::user()->email }}</p>
                </div>
                <img src="@if (Auth::user()->avatar != ''){{ URL::asset('images/' . Auth::user()->avatar) }}@else{{ URL::asset('build/images/users/avatar-1.jpg') }}@endif" alt="User">
            </div>
            
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('business.dashboard') }}">List of Business</a></li>
                <li><a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="business-content">
        @yield('content')
    </div>

    <!-- Scripts -->
    @include('layouts.vendor-scripts')
    @yield('script')
</body>
</html>
