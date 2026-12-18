@extends('admin.layout')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Taupha Admin')

@push('styles')
<style>
  /* HERO BANNER CARD (MATCHING REFERENCE) */
  .control-hero-card {
    background: #FFFFFF;
    border: 1px solid var(--border-color);
    border-radius: 16px;
    padding: 24px 28px;
    margin-bottom: 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 1px 3px rgba(0,0,0,0.02);
  }
  .hero-tag {
    font-size: 10.5px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #10B981;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 6px;
  }
  .hero-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #10B981;
  }
  .control-hero-card h1 {
    font-size: 26px;
    font-weight: 800;
    color: var(--charcoal);
    line-height: 1.2;
    margin-bottom: 4px;
    letter-spacing: -0.3px;
  }
  .control-hero-card p {
    font-size: 13px;
    color: #64748B;
    margin: 0;
  }
  .hero-date-widget {
    background: #FFFBEB;
    border: 1px solid #FEF3C7;
    border-radius: 12px;
    padding: 10px 18px;
    text-align: right;
    min-width: 140px;
  }
  .date-label {
    font-size: 9.5px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #92400E;
    font-weight: 700;
  }
  .date-value {
    font-size: 13.5px;
    font-weight: 700;
    color: var(--charcoal);
    display: flex;
    align-items: center;
    gap: 6px;
    justify-content: flex-end;
    margin-top: 2px;
  }

  /* STAT CARDS GRID - 2 ROWS (MATCHING REFERENCE) */
  .stat-grid-row-1 {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 18px;
  }
  .stat-grid-row-2 {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 24px;
  }
  .metric-card {
    background: #FFFFFF;
    border: 1px solid var(--border-color);
    border-radius: 14px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    transition: transform 0.2s, box-shadow 0.2s;
  }
  .metric-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
  }
  .metric-icon-box {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .metric-info {
    display: flex;
    flex-direction: column;
  }
  .metric-label {
    font-size: 11px;
    font-weight: 600;
    color: #64748B;
    margin-bottom: 2px;
  }
  .metric-number {
    font-size: 24px;
    font-weight: 800;
    color: var(--charcoal);
    line-height: 1.1;
  }
  .metric-sub {
    font-size: 11px;
    color: #94A3B8;
    margin-top: 2px;
  }

  /* SIGNATURE DARK STAT CARD (MATCHING REFERENCE CARD 6) */
  .metric-card-dark {
    background: #0F172A;
    border: 1px solid #1E293B;
    color: #FFFFFF;
  }
  .metric-card-dark:hover {
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.4);
  }
  .metric-card-dark .metric-label {
    color: #94A3B8;
  }
  .metric-card-dark .metric-number {
    color: #FFFFFF;
  }
  .metric-card-dark .metric-sub {
    color: #64748B;
  }

  /* MIDDLE SECTION: 2 COLUMNS (65% / 35%) */
  .middle-split-row {
    display: grid;
    grid-template-columns: 1.8fr 1fr;
    gap: 20px;
    margin-bottom: 24px;
  }
  .panel-white {
    background: #FFFFFF;
    border: 1px solid var(--border-color);
    border-radius: 16px;
    padding: 22px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.02);
  }
  .panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 16px;
    padding-bottom: 12px;
    border-bottom: 1px solid #F1F5F9;
  }
  .panel-title-block span {
    font-size: 10.5px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #10B981;
    font-weight: 800;
  }
  .panel-title-block h3 {
    font-size: 16.5px;
    font-weight: 700;
    color: var(--charcoal);
    margin-top: 2px;
  }
  .view-all-link {
    font-size: 12px;
    font-weight: 600;
    color: #64748B;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: color 0.2s;
  }
  .view-all-link:hover {
    color: #0F172A;
  }

  /* CUSTOMER ACTIVITY ENQUIRIES LIST */
  .activity-list {
    display: flex;
    flex-direction: column;
  }
  .activity-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 13px 4px;
    border-bottom: 1px solid #F8FAFC;
    transition: background 0.15s;
  }
  .activity-item:last-child {
    border-bottom: none;
  }
  .activity-left {
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .activity-icon {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    background: #DCFCE7;
    color: #16A34A;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .activity-user strong {
    font-size: 13.5px;
    font-weight: 700;
    color: var(--charcoal);
    display: block;
    line-height: 1.2;
  }
  .activity-user span {
    font-size: 11.5px;
    color: #64748B;
  }
  .activity-right {
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .activity-date {
    font-size: 11.5px;
    color: #94A3B8;
  }
  .badge-manual {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    background: #F1F5F9;
    color: #475569;
    padding: 4px 9px;
    border-radius: 6px;
  }
  .badge-new {
    background: #FEF2F2;
    color: #DC2626;
  }
  .badge-contacted {
    background: #EFF6FF;
    color: #2563EB;
  }
  .badge-quoted {
    background: #FEF9C3;
    color: #CA8A04;
  }
  .badge-closed {
    background: #ECFDF5;
    color: #16A34A;
  }

  /* WORKSPACE QUICK ACCESS (DARK PANEL LIKE REFERENCE) */
  .workspace-panel {
    background: #0F172A;
    border: 1px solid #1E293B;
    border-radius: 16px;
    padding: 22px;
    color: #FFFFFF;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }
  .workspace-header span {
    font-size: 10.5px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #D4AC0D;
    font-weight: 800;
  }
  .workspace-header h3 {
    font-size: 17px;
    font-weight: 700;
    color: #FFFFFF;
    margin: 2px 0 16px 0;
  }
  .workspace-links {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }
  .workspace-link-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 12px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.02);
    border: 1px solid rgba(255, 255, 255, 0.05);
    color: #CBD5E1;
    text-decoration: none;
    transition: all 0.2s;
  }
  .workspace-link-item:hover {
    background: rgba(255, 255, 255, 0.07);
    color: #FFFFFF;
    border-color: rgba(212, 172, 13, 0.3);
  }
  .ws-left {
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .ws-icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: rgba(212, 172, 13, 0.12);
    color: #D4AC0D;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .ws-text strong {
    font-size: 12.5px;
    font-weight: 600;
    display: block;
    line-height: 1.2;
  }
  .ws-text span {
    font-size: 10.5px;
    color: #64748B;
  }
  .ws-arrow {
    font-size: 15px;
    color: #64748B;
  }

  /* WORKSPACE FOOTER STATUS */
  .workspace-status {
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 10px;
    padding: 11px 14px;
    margin-top: 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .ws-status-left {
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .ws-status-left strong {
    font-size: 11.5px;
    color: #FFFFFF;
    display: block;
    line-height: 1.2;
  }
  .ws-status-left span {
    font-size: 10px;
    color: #64748B;
  }
  .status-dot-active {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #10B981;
    box-shadow: 0 0 8px #10B981;
  }

  /* RECENT INQUIRIES TABLE SECTION (MATCHING RECRUITMENT ROW) */
  .table-responsive {
    overflow-x: auto;
  }
  .leads-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12.5px;
  }
  .leads-table th {
    text-align: left;
    padding: 10px 14px;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #64748B;
    border-bottom: 1px solid #E2E8F0;
    font-weight: 700;
  }
  .leads-table td {
    padding: 14px;
    border-bottom: 1px solid #F1F5F9;
    color: #334155;
    vertical-align: middle;
  }
  .leads-table tr:hover td {
    background: #F8FAFC;
  }

  /* SYSTEM OVERVIEW BOTTOM BANNER */
  .system-overview-banner {
    background: #0F172A;
    border: 1px solid #1E293B;
    border-radius: 14px;
    padding: 18px 24px;
    color: #FFFFFF;
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 24px;
  }
  .sys-label {
    font-size: 10.5px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #D4AC0D;
    font-weight: 800;
    margin-bottom: 2px;
  }
  .sys-title {
    font-size: 15px;
    font-weight: 700;
    color: #FFFFFF;
    margin-bottom: 2px;
  }
  .sys-sub {
    font-size: 12px;
    color: #94A3B8;
  }

  /* MODAL */
  .modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 1000;
  }
  .modal-box {
    background: #FFFFFF;
    border-radius: 14px;
    width: 90%;
    max-width: 520px;
    box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2);
    overflow: hidden;
  }
  .modal-header {
    background: #0F172A;
    color: #FFFFFF;
    padding: 16px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .modal-body {
    padding: 20px;
    max-height: 70vh;
    overflow-y: auto;
  }
  .modal-footer {
    padding: 14px 20px;
    background: #F8FAFC;
    border-top: 1px solid #E2E8F0;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
  }

  @media (max-width: 1024px) {
    .stat-grid-row-1, .stat-grid-row-2 {
      grid-template-columns: repeat(2, 1fr);
    }
    .middle-split-row {
      grid-template-columns: 1fr;
    }
  }
  @media (max-width: 640px) {
    .stat-grid-row-1, .stat-grid-row-2 {
      grid-template-columns: 1fr;
    }
    .control-hero-card {
      flex-direction: column;
      align-items: flex-start;
      gap: 14px;
    }
    .hero-date-widget {
      text-align: left;
    }
    .date-value {
      justify-content: flex-start;
    }
  }
</style>
@endpush

@section('content')

<!-- 1. HERO BANNER CARD (MATCHING REFERENCE) -->
<div class="control-hero-card">
  <div>
    <div class="hero-tag">
      <span class="hero-dot"></span> ADMIN CONTROL CENTER
    </div>
    <h1>Dashboard</h1>
    <p>Welcome back, {{ Auth::user()->name ?? 'admin' }}. Here's what's happening across your website.</p>
  </div>
  <div class="hero-date-widget">
    <div class="date-label">TODAY</div>
    <div class="date-value">
      <i data-lucide="calendar" style="width: 14px; height: 14px; color: #D4AC0D;"></i>
      {{ date('d M Y') }}
    </div>
  </div>
</div>

<!-- 2. STAT CARDS ROW 1 (4 CARDS) -->
<div class="stat-grid-row-1">
  <!-- Card 1: Categories -->
  <div class="metric-card">
    <div class="metric-icon-box" style="background: #E0F2FE; color: #0284C7;">
      <i data-lucide="layers" style="width: 22px; height: 22px;"></i>
    </div>
    <div class="metric-info">
      <span class="metric-label">Categories</span>
      <span class="metric-number">{{ $stats['categoriesCount'] ?? 4 }}</span>
      <span class="metric-sub">Content sections</span>
    </div>
  </div>

  <!-- Card 2: Gallery Items (Diaries Masterpieces) -->
  <div class="metric-card">
    <div class="metric-icon-box" style="background: #F3E8FF; color: #9333EA;">
      <i data-lucide="book-open" style="width: 22px; height: 22px;"></i>
    </div>
    <div class="metric-info">
      <span class="metric-label">Diaries Catalog</span>
      <span class="metric-number">{{ $stats['diariesCount'] ?? 26 }}</span>
      <span class="metric-sub">Visual master models</span>
    </div>
  </div>

  <!-- Card 3: Product Enquiries -->
  <div class="metric-card">
    <div class="metric-icon-box" style="background: #DCFCE7; color: #16A34A;">
      <i data-lucide="shopping-bag" style="width: 22px; height: 22px;"></i>
    </div>
    <div class="metric-info">
      <span class="metric-label">Product Enquiries</span>
      <span class="metric-number">{{ $stats['total'] }}</span>
      <span class="metric-sub">Customer intent</span>
    </div>
  </div>

  <!-- Card 4: Contact Enquiries -->
  <div class="metric-card">
    <div class="metric-icon-box" style="background: #EFF6FF; color: #2563EB;">
      <i data-lucide="mail" style="width: 22px; height: 22px;"></i>
    </div>
    <div class="metric-info">
      <span class="metric-label">Contact Enquiries</span>
      <span class="metric-number">{{ max(1, $stats['today']) }}</span>
      <span class="metric-sub">Website messages</span>
    </div>
  </div>
</div>

<!-- 2. STAT CARDS ROW 2 (3 CARDS INCLUDING SIGNATURE DARK CARD) -->
<div class="stat-grid-row-2">
  <!-- Card 5: Custom Keychains -->
  <div class="metric-card">
    <div class="metric-icon-box" style="background: #FFEDD5; color: #EA580C;">
      <i data-lucide="key" style="width: 22px; height: 22px;"></i>
    </div>
    <div class="metric-info">
      <span class="metric-label">Custom Keychains</span>
      <span class="metric-number">{{ $stats['keychainsCount'] ?? 20 }}</span>
      <span class="metric-sub">Factory editions</span>
    </div>
  </div>

  <!-- Card 6: SIGNATURE DARK HIGHLIGHTED CARD (MATCHING REFERENCE) -->
  <div class="metric-card metric-card-dark">
    <div class="metric-icon-box" style="background: rgba(239, 68, 68, 0.15); color: #EF4444;">
      <i data-lucide="credit-card" style="width: 22px; height: 22px;"></i>
    </div>
    <div class="metric-info">
      <span class="metric-label">RFID Card Holders</span>
      <span class="metric-number">{{ $stats['cardHoldersCount'] ?? 12 }}</span>
      <span class="metric-sub">RFID &amp; Leather editions</span>
    </div>
  </div>

  <!-- Card 7: Clients & 3-in-1 Combos -->
  <div class="metric-card">
    <div class="metric-icon-box" style="background: #EEF2FF; color: #4F46E5;">
      <i data-lucide="package" style="width: 22px; height: 22px;"></i>
    </div>
    <div class="metric-info">
      <span class="metric-label">3-in-1 Combos &amp; Clients</span>
      <span class="metric-number">{{ $stats['combosCount'] ?? 4 }}</span>
      <span class="metric-sub">Enterprise network</span>
    </div>
  </div>
</div>

<!-- 3. MIDDLE SECTION: 2 COLUMNS (CUSTOMER ACTIVITY 65% / WORKSPACE 35%) -->
<div class="middle-split-row">
  <!-- LEFT: CUSTOMER ACTIVITY - PRODUCT ENQUIRIES -->
  <div class="panel-white">
    <div class="panel-header">
      <div class="panel-title-block">
        <span>CUSTOMER ACTIVITY</span>
        <h3>Product Enquiries</h3>
      </div>
      <a href="{{ route('admin.inquiries') }}" class="view-all-link">
        View all &rarr;
      </a>
    </div>

    <div class="activity-list">
      @forelse ($recentInquiries as $inq)
        @php
          $cleanPhone = preg_replace('/[^0-9]/', '', $inq->phone);
          if (strlen($cleanPhone) == 10) {
            $cleanPhone = '91' . $cleanPhone;
          }
          $waMsg = urlencode("Hello {$inq->name}, regarding your requirement for " . ($inq->category ?? 'corporate gifting') . " on Taupha Boutique, our team is ready to assist you.");
        @endphp
        <div class="activity-item">
          <div class="activity-left">
            <div class="activity-icon">
              <i data-lucide="package" style="width: 17px; height: 17px;"></i>
            </div>
            <div class="activity-user">
              <strong>{{ $inq->name }}</strong>
              <span>{{ $inq->category ?: ($inq->product_name ?: 'General Gifting') }} &bull; {{ $inq->company_name ?: 'Individual' }}</span>
            </div>
          </div>
          <div class="activity-right">
            <span class="activity-date">{{ $inq->created_at ? $inq->created_at->format('d M Y') : date('d M Y') }}</span>
            <span class="badge-manual badge-{{ $inq->status }}">{{ ucfirst($inq->status) }}</span>
            <a href="https://wa.me/{{ $cleanPhone }}?text={{ $waMsg }}" target="_blank" title="WhatsApp Connect" style="color: #25D366; display: flex; align-items: center; padding: 4px;">
              <i class="fa-brands fa-whatsapp" style="font-size: 15px;"></i>
            </a>
          </div>
        </div>
      @empty
        <div style="text-align: center; padding: 30px; color: #94A3B8;">
          <i data-lucide="inbox" style="width: 32px; height: 32px; margin-bottom: 6px;"></i>
          <p>No recent product enquiries logged.</p>
        </div>
      @endforelse
    </div>
  </div>

  <!-- RIGHT: WORKSPACE QUICK ACCESS (DARK CARD MATCHING REFERENCE) -->
  <div class="workspace-panel">
    <div>
      <div class="workspace-header">
        <span>WORKSPACE</span>
        <h3>Quick Access</h3>
      </div>

      <div class="workspace-links">
        <a href="{{ route('admin.cards', ['section' => 'combo']) }}" class="workspace-link-item">
          <div class="ws-left">
            <div class="ws-icon">
              <i data-lucide="package" style="width: 15px; height: 15px;"></i>
            </div>
            <div class="ws-text">
              <strong>3-in-1 Combos</strong>
              <span>Executive Hampers</span>
            </div>
          </div>
          <span class="ws-arrow">&rsaquo;</span>
        </a>

        <a href="{{ route('admin.diaries.index') }}" class="workspace-link-item">
          <div class="ws-left">
            <div class="ws-icon">
              <i data-lucide="book-open" style="width: 15px; height: 15px;"></i>
            </div>
            <div class="ws-text">
              <strong>Diaries Catalog</strong>
              <span>26 Master models</span>
            </div>
          </div>
          <span class="ws-arrow">&rsaquo;</span>
        </a>

        <a href="{{ route('admin.keychains.index') }}" class="workspace-link-item">
          <div class="ws-left">
            <div class="ws-icon">
              <i data-lucide="key" style="width: 15px; height: 15px;"></i>
            </div>
            <div class="ws-text">
              <strong>Keychains Manager</strong>
              <span>20 Factory models</span>
            </div>
          </div>
          <span class="ws-arrow">&rsaquo;</span>
        </a>

        <a href="{{ route('admin.card-holders.index') }}" class="workspace-link-item">
          <div class="ws-left">
            <div class="ws-icon">
              <i data-lucide="credit-card" style="width: 15px; height: 15px;"></i>
            </div>
            <div class="ws-text">
              <strong>Card Holders</strong>
              <span>12 RFID models</span>
            </div>
          </div>
          <span class="ws-arrow">&rsaquo;</span>
        </a>

        <a href="{{ route('admin.inquiries') }}" class="workspace-link-item">
          <div class="ws-left">
            <div class="ws-icon">
              <i data-lucide="inbox" style="width: 15px; height: 15px;"></i>
            </div>
            <div class="ws-text">
              <strong>Customer Leads CRM</strong>
              <span>Process proposals</span>
            </div>
          </div>
          <span class="ws-arrow">&rsaquo;</span>
        </a>
      </div>
    </div>

    <!-- BOTTOM SECURE STATUS -->
    <div class="workspace-status">
      <div class="ws-status-left">
        <i data-lucide="shield-check" style="width: 16px; height: 16px; color: #10B981;"></i>
        <div>
          <strong>Secure workspace</strong>
          <span>Administrators active now</span>
        </div>
      </div>
      <div class="status-dot-active"></div>
    </div>
  </div>
</div>

<!-- 4. RECENT INQUIRIES TABLE (MATCHING RECRUITMENT ROW IN REFERENCE) -->
<div class="panel-white">
  <div class="panel-header">
    <div class="panel-title-block">
      <span>LEAD MANAGEMENT</span>
      <h3>Recent Customer Inquiries</h3>
    </div>
    <a href="{{ route('admin.inquiries') }}" class="view-all-link">
      View all &rarr;
    </a>
  </div>

  @if ($recentInquiries->count() > 0)
    <div class="table-responsive">
      <table class="leads-table">
        <thead>
          <tr>
            <th>Applicant / Client</th>
            <th>Contact / Email</th>
            <th>Requirement / Category</th>
            <th>Status</th>
            <th>Date</th>
            <th style="text-align: right;">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($recentInquiries as $inq)
            @php
              $cleanPhone = preg_replace('/[^0-9]/', '', $inq->phone);
              if (strlen($cleanPhone) == 10) {
                $cleanPhone = '91' . $cleanPhone;
              }
              $waMsg = urlencode("Hello {$inq->name}, regarding your inquiry for " . ($inq->category ?? 'corporate gifting') . " on Taupha Boutique, we are reaching out to help.");
            @endphp
            <tr>
              <td>
                <strong style="color: var(--charcoal); display: block;">{{ $inq->name }}</strong>
                <span style="font-size: 11px; color: #64748B;">{{ $inq->company_name ?: 'Direct Client' }}</span>
              </td>
              <td>
                <div style="font-weight: 500; color: #334155;">{{ $inq->phone }}</div>
                <span style="font-size: 11px; color: #94A3B8;">{{ $inq->email ?: 'No email specified' }}</span>
              </td>
              <td>
                <div style="font-weight: 600; color: var(--charcoal);">{{ $inq->product_name ?: ($inq->category ?: 'Executive Diaries & Hampers') }}</div>
                @if ($inq->product_name && $inq->category)
                  <div style="font-size: 11px; color: #2563EB;">{{ $inq->category }}</div>
                @endif
                <span style="font-size: 11px; color: #64748B;">Qty: {{ $inq->quantity ?: '50-100' }} &bull; Budget: {{ $inq->budget ?: 'Standard' }}</span>
              </td>
              <td>
                <span class="badge-manual badge-{{ $inq->status }}">{{ ucfirst($inq->status) }}</span>
              </td>
              <td style="color: #64748B; font-size: 12px;">
                {{ $inq->created_at ? $inq->created_at->format('d M Y') : date('d M Y') }}
              </td>
              <td style="text-align: right;">
                <div style="display: inline-flex; align-items: center; gap: 8px;">
                  <button type="button" onclick="showLeadDetails({{ json_encode($inq) }})" style="background: #F1F5F9; border: 1px solid #CBD5E1; color: #475569; width: 30px; height: 30px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; justify-content: center;" title="View Details">
                    <i data-lucide="eye" style="width: 14px; height: 14px;"></i>
                  </button>
                  <a href="https://wa.me/{{ $cleanPhone }}?text={{ $waMsg }}" target="_blank" style="background: #ECFDF5; border: 1px solid #A7F3D0; color: #16A34A; width: 30px; height: 30px; border-radius: 6px; display: flex; align-items: center; justify-content: center; text-decoration: none;" title="WhatsApp">
                    <i class="fa-brands fa-whatsapp"></i>
                  </a>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @else
    <div style="text-align: center; padding: 40px; color: #94A3B8;">
      <i data-lucide="inbox" style="width: 36px; height: 36px; margin-bottom: 8px;"></i>
      <p>No inquiries found. Client submissions from the website will appear here.</p>
    </div>
  @endif
</div>

<!-- 5. BOTTOM SYSTEM OVERVIEW BANNER (MATCHING REFERENCE) -->
<div class="system-overview-banner">
  <div>
    <div class="sys-label">SYSTEM OVERVIEW</div>
    <div class="sys-title">Everything under control.</div>
    <div class="sys-sub">Taupha Boutique Admin CRM is live. All catalogs, lead endpoints, and databases are operational.</div>
  </div>
  <div>
    <i data-lucide="bar-chart-2" style="width: 28px; height: 28px; color: #D4AC0D;"></i>
  </div>
</div>

<!-- INQUIRY DETAILS MODAL -->
<div class="modal-overlay" id="dashboardModal">
  <div class="modal-box">
    <div class="modal-header">
      <h3 style="font-size: 15px; font-weight: 700;" id="dModalTitle">Inquiry Details</h3>
      <button onclick="closeDashboardModal()" style="background: transparent; border: none; color: #fff; cursor: pointer;">
        <i data-lucide="x" style="width: 18px; height: 18px;"></i>
      </button>
    </div>
    <div class="modal-body" id="dModalContent"></div>
    <div class="modal-footer">
      <a href="#" id="dModalWaBtn" target="_blank" style="background: #25D366; color: #fff; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
        <i class="fa-brands fa-whatsapp"></i> WhatsApp
      </a>
      <button onclick="closeDashboardModal()" style="background: #E2E8F0; color: #1E293B; border: none; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;">
        Close
      </button>
    </div>
  </div>
</div>

@push('scripts')
<script>
  function showLeadDetails(inq) {
    document.getElementById('dModalTitle').innerText = 'Inquiry from ' + inq.name;
    let html = `
      <div style="display: flex; flex-direction: column; gap: 12px; font-size: 13px;">
        <div><strong style="color: #64748B;">Client Name:</strong> <span style="color: #0F172A; font-weight: 600;">${inq.name}</span></div>
        <div><strong style="color: #64748B;">Company:</strong> <span style="color: #0F172A;">${inq.company_name || 'Individual'}</span></div>
        <div><strong style="color: #64748B;">Mobile / WhatsApp:</strong> <span style="color: #0F172A;">${inq.phone}</span></div>
        <div><strong style="color: #64748B;">Product / Project:</strong> <span style="color: #2563EB; font-weight: 600;">${inq.product_name || inq.category || 'General Inquiry'}</span></div>
        <div><strong style="color: #64748B;">Category:</strong> <span style="color: #0F172A;">${inq.category || 'N/A'}</span></div>
        <div><strong style="color: #64748B;">Estimated Quantity:</strong> <span style="color: #0F172A;">${inq.quantity || 'N/A'}</span></div>
        <div><strong style="color: #64748B;">Budget per Unit:</strong> <span style="color: #0F172A;">${inq.budget || 'Custom'}</span></div>
        <div><strong style="color: #64748B;">Status:</strong> <span class="badge-manual badge-${inq.status}">${inq.status.toUpperCase()}</span></div>
        <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 12px; margin-top: 6px;">
          <strong style="color: #475569; display: block; margin-bottom: 4px;">Requirements & Details:</strong>
          <p style="margin: 0; color: #1E293B; white-space: pre-line; line-height: 1.4;">${inq.message || 'No additional message provided.'}</p>
        </div>
      </div>
    `;
    document.getElementById('dModalContent').innerHTML = html;

    let cleanPhone = (inq.phone || '').replace(/[^0-9]/g, '');
    if (cleanPhone.length === 10) cleanPhone = '91' + cleanPhone;
    let waMsg = encodeURIComponent("Hello " + inq.name + ", thank you for contacting Taupha Boutique! Regarding your requirement for " + (inq.product_name || inq.category || 'corporate gifting') + ", our team is ready to assist you.");
    document.getElementById('dModalWaBtn').href = 'https://wa.me/' + cleanPhone + '?text=' + waMsg;

    document.getElementById('dashboardModal').style.display = 'flex';
  }

  function closeDashboardModal() {
    document.getElementById('dashboardModal').style.display = 'none';
  }
</script>
@endpush

@endsection
