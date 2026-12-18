<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin Dashboard') | Taupha Boutique</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/lucide@latest/dist/umd/lucide.js"></script>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    :root {
      --primary-accent: #D4AC0D;
      --primary-accent-hover: #B7950B;
      --sidebar-bg: #0F172A;
      --sidebar-hover: rgba(255, 255, 255, 0.05);
      --sidebar-active: rgba(212, 172, 13, 0.12);
      --body-bg: #F8FAFC;
      --border-color: #E2E8F0;
      --charcoal: #0F172A;
    }
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
      background: var(--body-bg);
      color: #334155;
      display: flex;
      min-height: 100vh;
    }

    /* SIDEBAR */
    .admin-sidebar {
      width: 250px;
      background: var(--sidebar-bg);
      color: #fff;
      display: flex;
      flex-direction: column;
      position: fixed;
      top: 0;
      bottom: 0;
      left: 0;
      z-index: 100;
      box-shadow: 2px 0 10px rgba(0,0,0,0.1);
    }
    .sidebar-brand {
      padding: 22px 20px;
      display: flex;
      align-items: center;
      gap: 12px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    }
    .brand-logo-badge {
      width: 36px;
      height: 36px;
      border-radius: 9px;
      background: #D4AC0D;
      color: #0F172A;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      font-size: 19px;
      box-shadow: 0 4px 10px rgba(212, 172, 13, 0.3);
      flex-shrink: 0;
    }
    .brand-text-col h3 {
      font-size: 14px;
      font-weight: 800;
      letter-spacing: 1.2px;
      color: #FFFFFF;
      line-height: 1.2;
    }
    .brand-text-col span {
      font-size: 9.5px;
      text-transform: uppercase;
      letter-spacing: 2px;
      color: #D4AC0D;
      font-weight: 700;
    }

    .sidebar-nav {
      padding: 16px 0;
      flex: 1;
      overflow-y: auto;
    }
    .nav-label {
      font-size: 10px;
      text-transform: uppercase;
      letter-spacing: 1.5px;
      color: #64748B;
      padding: 14px 22px 6px 22px;
      font-weight: 700;
    }
    .sidebar-nav a {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px 18px;
      margin: 2px 10px;
      border-radius: 8px;
      color: #94A3B8;
      text-decoration: none;
      font-size: 13px;
      font-weight: 500;
      transition: all 0.2s ease;
    }
    .sidebar-nav a .nav-link-left {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .sidebar-nav a i {
      width: 17px;
      height: 17px;
      color: #94A3B8;
      transition: color 0.2s;
    }
    .sidebar-nav a:hover {
      color: #FFFFFF;
      background: var(--sidebar-hover);
    }
    .sidebar-nav a:hover i {
      color: #FFFFFF;
    }
    .sidebar-nav a.active {
      color: #F59E0B;
      background: var(--sidebar-active);
      font-weight: 600;
    }
    .sidebar-nav a.active i {
      color: #F59E0B;
    }
    .nav-chevron {
      font-size: 15px;
      color: #64748B;
      font-weight: 700;
      line-height: 1;
    }

    /* SIDEBAR FOOTER (Secure Admin Card like reference) */
    .sidebar-footer {
      padding: 14px 16px;
      border-top: 1px solid rgba(255, 255, 255, 0.06);
    }
    .secure-admin-card {
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid rgba(255, 255, 255, 0.08);
      border-radius: 10px;
      padding: 10px 12px;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .secure-admin-icon {
      width: 28px;
      height: 28px;
      border-radius: 7px;
      background: rgba(212, 172, 13, 0.15);
      color: #D4AC0D;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .secure-admin-text strong {
      display: block;
      font-size: 11.5px;
      font-weight: 700;
      color: #FFFFFF;
      line-height: 1.2;
    }
    .secure-admin-text span {
      font-size: 10px;
      color: #64748B;
    }

    /* MAIN CONTENT */
    .admin-main {
      margin-left: 250px;
      flex: 1;
      display: flex;
      flex-direction: column;
      min-width: 0;
    }
    .admin-topbar {
      background: #FFFFFF;
      height: 65px;
      border-bottom: 1px solid var(--border-color);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 30px;
      position: sticky;
      top: 0;
      z-index: 90;
    }
    .topbar-left {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .topbar-badge-icon {
      width: 28px;
      height: 28px;
      border-radius: 7px;
      background: #FEF3C7;
      color: #D4AC0D;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .topbar-title-text h2 {
      font-size: 15px;
      font-weight: 700;
      color: var(--charcoal);
      line-height: 1.2;
    }
    .topbar-title-text p {
      font-size: 11px;
      color: #64748B;
    }

    .topbar-actions {
      display: flex;
      align-items: center;
      gap: 16px;
    }
    .topbar-user-badge {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .user-avatar-badge {
      width: 32px;
      height: 32px;
      border-radius: 8px;
      background: #D4AC0D;
      color: #0F172A;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      font-size: 13.5px;
      box-shadow: 0 2px 6px rgba(212, 172, 13, 0.25);
    }
    .user-details-col {
      display: flex;
      flex-direction: column;
      text-align: right;
    }
    .user-details-col span {
      font-size: 9.5px;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: #64748B;
      font-weight: 700;
    }
    .user-details-col strong {
      font-size: 12.5px;
      color: var(--charcoal);
      font-weight: 600;
    }
    .btn-topbar-logout {
      background: #FFFFFF;
      border: 1px solid #CBD5E1;
      color: #475569;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 7px 14px;
      border-radius: 8px;
      transition: all 0.2s;
    }
    .btn-topbar-logout:hover {
      background: #F1F5F9;
      color: #0F172A;
      border-color: #94A3B8;
    }

    .admin-container {
      padding: 24px 30px;
      flex: 1;
    }

    /* ALERTS */
    .alert {
      padding: 12px 18px;
      border-radius: 10px;
      margin-bottom: 20px;
      font-size: 13.5px;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .alert-success {
      background: #ECFDF5;
      color: #065F46;
      border: 1px solid #A7F3D0;
    }
    .alert-error {
      background: #FEF2F2;
      color: #991B1B;
      border: 1px solid #FECACA;
    }

    @media (max-width: 768px) {
      .admin-sidebar {
        width: 70px;
      }
      .brand-text-col, .nav-label, .sidebar-nav a span, .nav-chevron, .secure-admin-text, .user-details-col {
        display: none;
      }
      .sidebar-brand {
        justify-content: center;
        padding: 18px 10px;
      }
      .sidebar-nav a {
        justify-content: center;
        padding: 12px 0;
        margin: 4px 6px;
      }
      .admin-main {
        margin-left: 70px;
      }
      .admin-container {
        padding: 16px;
      }
    }
  </style>
  @stack('styles')
</head>
<body>

  <!-- ADMIN SIDEBAR -->
  <aside class="admin-sidebar">
    <div class="sidebar-brand">
      <div class="brand-logo-badge">T</div>
      <div class="brand-text-col">
        <h3>TAUPHA</h3>
        <span>ADMIN PANEL</span>
      </div>
    </div>

    <div class="sidebar-nav">
      <!-- MAIN GROUP -->
      <div class="nav-label">Main</div>
      <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <div class="nav-link-left">
          <i data-lucide="layout-dashboard"></i>
          <span>Dashboard</span>
        </div>
        <span class="nav-chevron">&rsaquo;</span>
      </a>

      <!-- CONTENT & CATALOG GROUP -->
      <div class="nav-label">Content &amp; Catalog</div>
      <a href="{{ route('admin.diaries.index') }}" class="{{ request()->routeIs('admin.diaries*') ? 'active' : '' }}">
        <div class="nav-link-left">
          <i data-lucide="book-open"></i>
          <span>Diaries Catalog</span>
        </div>
        <span class="nav-chevron">&rsaquo;</span>
      </a>
      <a href="{{ route('admin.keychains.index') }}" class="{{ request()->routeIs('admin.keychains*') ? 'active' : '' }}">
        <div class="nav-link-left">
          <i data-lucide="key"></i>
          <span>Keychains Manager</span>
        </div>
        <span class="nav-chevron">&rsaquo;</span>
      </a>
      <a href="{{ route('admin.card-holders.index') }}" class="{{ request()->routeIs('admin.card-holders*') ? 'active' : '' }}">
        <div class="nav-link-left">
          <i data-lucide="credit-card"></i>
          <span>Card Holders</span>
        </div>
        <span class="nav-chevron">&rsaquo;</span>
      </a>
      <a href="{{ route('admin.cards', ['section' => 'combo']) }}" class="{{ request()->routeIs('admin.cards*') && request('section') === 'combo' ? 'active' : '' }}">
        <div class="nav-link-left">
          <i data-lucide="package"></i>
          <span>3-in-1 Combos</span>
        </div>
        <span class="nav-chevron">&rsaquo;</span>
      </a>

      <!-- ENQUIRIES GROUP -->
      <div class="nav-label">Enquiries &amp; Leads</div>
      <a href="{{ route('admin.inquiries') }}" class="{{ request()->routeIs('admin.inquiries*') ? 'active' : '' }}">
        <div class="nav-link-left">
          <i data-lucide="inbox"></i>
          <span>Customer Leads CRM</span>
        </div>
        <span class="nav-chevron">&rsaquo;</span>
      </a>
      <a href="{{ route('admin.inquiries.export') }}">
        <div class="nav-link-left">
          <i data-lucide="file-spreadsheet"></i>
          <span>Export Leads Excel</span>
        </div>
        <span class="nav-chevron">&rsaquo;</span>
      </a>

      <!-- STOREFRONT -->
      <div class="nav-label">Storefront</div>
      <a href="{{ url('/') }}" target="_blank">
        <div class="nav-link-left">
          <i data-lucide="external-link"></i>
          <span>View Live Website</span>
        </div>
        <span class="nav-chevron">&rsaquo;</span>
      </a>
    </div>

    <!-- SECURE ADMIN BADGE AT BOTTOM -->
    <div class="sidebar-footer">
      <div class="secure-admin-card">
        <div class="secure-admin-icon">
          <i data-lucide="shield-check" style="width: 16px; height: 16px;"></i>
        </div>
        <div class="secure-admin-text">
          <strong>Secure Admin</strong>
          <span>Taupha Boutique</span>
        </div>
      </div>
    </div>
  </aside>

  <!-- MAIN AREA -->
  <div class="admin-main">
    <header class="admin-topbar">
      <div class="topbar-left">
        <div class="topbar-badge-icon">
          <i data-lucide="layout-dashboard" style="width: 16px; height: 16px;"></i>
        </div>
        <div class="topbar-title-text">
          <h2>@yield('page_title', 'Dashboard')</h2>
          <p>@yield('page_subtitle', 'Taupha Admin')</p>
        </div>
      </div>

      <div class="topbar-actions">
        <div class="topbar-user-badge">
          <div class="user-avatar-badge">
            {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
          </div>
          <div class="user-details-col">
            <span>ADMINISTRATOR</span>
            <strong>{{ Auth::user()->name ?? 'admin' }}</strong>
          </div>
        </div>

        <form action="{{ route('admin.logout') }}" method="POST" style="margin: 0;">
          @csrf
          <button type="submit" class="btn-topbar-logout">
            <i data-lucide="log-out" style="width: 14px; height: 14px;"></i> Logout
          </button>
        </form>
      </div>
    </header>

    <main class="admin-container">
      @if (session('success'))
        <div class="alert alert-success">
          <i data-lucide="check-circle" style="width: 16px; height: 16px;"></i>
          {{ session('success') }}
        </div>
      @endif

      @if (session('error'))
        <div class="alert alert-error">
          <i data-lucide="alert-circle" style="width: 16px; height: 16px;"></i>
          {{ session('error') }}
        </div>
      @endif

      @yield('content')
    </main>
  </div>

  <script>
    if (window.lucide) {
      lucide.createIcons();
    }
  </script>
  @stack('scripts')
</body>
</html>
