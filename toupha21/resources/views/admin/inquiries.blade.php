@extends('admin.layout')

@section('title', 'Customer Inquiries & Leads')
@section('page_title', 'Customer Inquiries & Leads CRM')

@push('styles')
<style>
  /* KPI STATS CARDS */
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 16px;
    margin-bottom: 25px;
  }
  .stat-card {
    background: #FFFFFF;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 18px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
  }
  .stat-info h3 {
    font-size: 26px;
    font-weight: 700;
    color: var(--charcoal);
    line-height: 1;
    margin-bottom: 4px;
  }
  .stat-info p {
    font-size: 12px;
    font-weight: 600;
    color: #64748B;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .stat-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .icon-total { background: #EEF2F6; color: #475569; }
  .icon-new { background: #FEF2F2; color: #DC2626; }
  .icon-contacted { background: #EFF6FF; color: #2563EB; }
  .icon-quoted { background: #FEF9C3; color: #CA8A04; }
  .icon-closed { background: #ECFDF5; color: #16A34A; }

  /* FILTER TOOLBAR */
  .filter-card {
    background: #FFFFFF;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 16px 20px;
    margin-bottom: 20px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
  }
  .filter-form {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
    flex: 1;
  }
  .search-input {
    padding: 9px 14px;
    border: 1px solid #CBD5E1;
    border-radius: 8px;
    font-size: 13px;
    min-width: 240px;
    outline: none;
  }
  .search-input:focus {
    border-color: var(--primary-red);
  }
  .filter-select {
    padding: 9px 12px;
    border: 1px solid #CBD5E1;
    border-radius: 8px;
    font-size: 13px;
    outline: none;
    background: #fff;
  }
  .btn-filter {
    background: #1E293B;
    color: #fff;
    padding: 9px 16px;
    border: none;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .btn-filter:hover {
    background: #334155;
  }
  .btn-export {
    background: #10B981;
    color: #fff;
    padding: 9px 16px;
    border: none;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }
  .btn-export:hover {
    background: #059669;
  }

  /* LEADS TABLE */
  .table-card {
    background: #FFFFFF;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
  }
  .leads-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
    text-align: left;
  }
  .leads-table th {
    background: #F8FAFC;
    color: #475569;
    font-weight: 700;
    padding: 14px 18px;
    border-bottom: 2px solid var(--border-color);
    text-transform: uppercase;
    font-size: 11px;
    letter-spacing: 0.5px;
  }
  .leads-table td {
    padding: 14px 18px;
    border-bottom: 1px solid var(--border-color);
    vertical-align: middle;
  }
  .leads-table tr:hover {
    background: #F8FAFC;
  }
  .client-name {
    font-weight: 700;
    color: var(--charcoal);
    font-size: 13.5px;
  }
  .client-company {
    font-size: 12px;
    color: #64748B;
  }
  .whatsapp-link {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #15803D;
    background: #DCFCE7;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s;
  }
  .whatsapp-link:hover {
    background: #BBF7D0;
  }
  .status-badge {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: inline-block;
  }
  .status-new { background: #FEE2E2; color: #991B1B; }
  .status-contacted { background: #DBEAFE; color: #1E40AF; }
  .status-quoted { background: #FEF3C7; color: #92400E; }
  .status-closed { background: #D1FAE5; color: #065F46; }

  .status-select {
    padding: 5px 8px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    border: 1px solid #CBD5E1;
    cursor: pointer;
  }

  .btn-action-icon {
    background: #F1F5F9;
    border: 1px solid #CBD5E1;
    border-radius: 6px;
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #475569;
    cursor: pointer;
    transition: all 0.2s;
  }
  .btn-action-icon:hover {
    background: #E2E8F0;
    color: #1E293B;
  }
  .btn-delete:hover {
    background: #FEE2E2;
    color: #DC2626;
    border-color: #FECACA;
  }

  /* MODAL */
  .modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    padding: 20px;
  }
  .modal-box {
    background: #fff;
    width: 100%;
    max-width: 550px;
    border-radius: 12px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    overflow: hidden;
  }
  .modal-header {
    background: #1E293B;
    color: #fff;
    padding: 16px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .modal-body {
    padding: 22px;
    font-size: 13.5px;
    line-height: 1.6;
  }
  .modal-footer {
    padding: 14px 20px;
    background: #F8FAFC;
    border-top: 1px solid var(--border-color);
    text-align: right;
  }

  /* MODAL FORM CONTROLS */
  .form-group {
    margin-bottom: 14px;
    text-align: left;
  }
  .form-group label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: #334155;
    margin-bottom: 5px;
  }
  .form-control {
    width: 100%;
    padding: 9px 12px;
    border: 1px solid #CBD5E1;
    border-radius: 8px;
    font-size: 13px;
    outline: none;
    box-sizing: border-box;
    background: #fff;
    color: #1E293B;
    transition: border-color 0.2s;
  }
  .form-control:focus {
    border-color: #2563EB;
  }
  .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
  }
</style>
@endpush

@section('content')

<!-- KPI STATS CARDS -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-info">
      <h3>{{ $stats['total'] }}</h3>
      <p>Total Leads</p>
    </div>
    <div class="stat-icon icon-total">
      <i data-lucide="inbox" style="width: 22px; height: 22px;"></i>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-info">
      <h3>{{ $stats['new'] }}</h3>
      <p>New / Fresh</p>
    </div>
    <div class="stat-icon icon-new">
      <i data-lucide="sparkles" style="width: 22px; height: 22px;"></i>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-info">
      <h3>{{ $stats['contacted'] }}</h3>
      <p>Contacted</p>
    </div>
    <div class="stat-icon icon-contacted">
      <i data-lucide="phone-call" style="width: 22px; height: 22px;"></i>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-info">
      <h3>{{ $stats['quoted'] }}</h3>
      <p>Quote Sent</p>
    </div>
    <div class="stat-icon icon-quoted">
      <i data-lucide="file-check" style="width: 22px; height: 22px;"></i>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-info">
      <h3>{{ $stats['closed'] }}</h3>
      <p>Closed Won</p>
    </div>
    <div class="stat-icon icon-closed">
      <i data-lucide="check-circle" style="width: 22px; height: 22px;"></i>
    </div>
  </div>
</div>

<!-- FILTER & SEARCH BAR -->
<div class="filter-card">
  <form action="{{ route('admin.dashboard') }}" method="GET" class="filter-form">
    <input type="text" name="search" class="search-input" placeholder="Search by name, phone, company..." value="{{ request('search') }}">

    <select name="status" class="filter-select">
      <option value="">All Statuses</option>
      <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>New</option>
      <option value="contacted" {{ request('status') == 'contacted' ? 'selected' : '' }}>Contacted</option>
      <option value="quoted" {{ request('status') == 'quoted' ? 'selected' : '' }}>Quote Sent</option>
      <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
    </select>

    <select name="category" class="filter-select">
      <option value="">All Categories</option>
      <option value="Diaries" {{ request('category') == 'Diaries' ? 'selected' : '' }}>Diaries &amp; Planners</option>
      <option value="Keychains" {{ request('category') == 'Keychains' ? 'selected' : '' }}>Keychains</option>
      <option value="Card Holders" {{ request('category') == 'Card Holders' ? 'selected' : '' }}>Card Holders</option>
      <option value="Combos" {{ request('category') == 'Combos' ? 'selected' : '' }}>3-in-1 Corporate Combos</option>
    </select>

    <button type="submit" class="btn-filter">
      <i data-lucide="search" style="width: 14px; height: 14px;"></i> Filter
    </button>

    @if (request()->hasAny(['search', 'status', 'category']))
      <a href="{{ route('admin.dashboard') }}" style="color: #64748B; font-size: 13px; text-decoration: none; margin-left: 5px;">
        Reset Filters
      </a>
    @endif
  </form>

  <div>
    <a href="{{ route('admin.inquiries.export') }}" class="btn-export" title="Export leads to Microsoft Excel (.xlsx)">
      <i class="fa-solid fa-file-excel" style="font-size: 15px;"></i> Export to Excel (.xlsx)
    </a>
  </div>
</div>

<!-- LEADS TABLE -->
<div class="table-card">
  @if ($inquiries->count() > 0)
    <div style="overflow-x: auto;">
      <table class="leads-table">
        <thead>
          <tr>
            <th>Date</th>
            <th>Customer &amp; Company</th>
            <th>Contact</th>
            <th>Category / Requirement</th>
            <th>Quantity / Budget</th>
            <th>Status</th>
            <th style="text-align: right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($inquiries as $inquiry)
            @php
              // Clean phone number for WhatsApp link
              $cleanPhone = preg_replace('/[^0-9]/', '', $inquiry->phone);
              if (strlen($cleanPhone) == 10) {
                $cleanPhone = '91' . $cleanPhone;
              }
              $waMsg = urlencode("Hello {$inquiry->name}, thank you for contacting Taupha Boutique regarding your inquiry for {$inquiry->category}. How may we assist you?");
            @endphp
            <tr>
              <!-- Date -->
              <td style="color: #64748B; white-space: nowrap;">
                <div style="font-weight: 600; color: #1E293B;">{{ $inquiry->created_at->format('d M Y') }}</div>
                <div style="font-size: 11px;">{{ $inquiry->created_at->format('h:i A') }}</div>
              </td>

              <!-- Customer & Company -->
              <td>
                <div class="client-name">{{ $inquiry->name }}</div>
                @if ($inquiry->company_name)
                  <div class="client-company"><i data-lucide="building" style="width: 11px; height: 11px; display: inline;"></i> {{ $inquiry->company_name }}</div>
                @endif
                @if ($inquiry->location)
                  <div style="font-size: 11.5px; color: #0284C7; font-weight: 500;"><i data-lucide="map-pin" style="width: 11px; height: 11px; display: inline;"></i> {{ $inquiry->location }}</div>
                @endif
                @if ($inquiry->email)
                  <div style="font-size: 11.5px; color: #64748B;">{{ $inquiry->email }}</div>
                @endif
              </td>

              <!-- Contact with WhatsApp -->
              <td>
                <a href="https://wa.me/{{ $cleanPhone }}?text={{ $waMsg }}" target="_blank" class="whatsapp-link" title="Open direct WhatsApp chat">
                  <i class="fa-brands fa-whatsapp" style="font-size: 14px;"></i> {{ $inquiry->phone }}
                </a>
              </td>

              <!-- Category / Requirement -->
              <td>
                <strong style="color: #0F172A;">{{ $inquiry->category ?? 'General Inquiry' }}</strong>
                @if ($inquiry->product_name)
                  <div style="font-size: 12px; color: #2563EB;">{{ $inquiry->product_name }}</div>
                @endif
                @if ($inquiry->message)
                  <div style="font-size: 11.5px; color: #64748B; max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    "{{ $inquiry->message }}"
                  </div>
                @endif
              </td>

              <!-- Quantity / Budget -->
              <td style="white-space: nowrap;">
                <div><span style="color: #64748B; font-size: 11px;">Qty:</span> <strong>{{ $inquiry->quantity ?? 'N/A' }}</strong></div>
                @if ($inquiry->budget)
                  <div style="font-size: 12px; color: #D4AC0D; font-weight: 600;">{{ $inquiry->budget }}</div>
                @endif
              </td>

              <!-- Status Dropdown -->
              <td>
                <form action="{{ route('admin.inquiries.status', $inquiry->id) }}" method="POST">
                  @csrf
                  @method('PATCH')
                  <select name="status" class="status-select" onchange="this.form.submit()" style="
                    @if($inquiry->status == 'new') background: #FEE2E2; color: #991B1B; font-weight: 700;
                    @elseif($inquiry->status == 'contacted') background: #DBEAFE; color: #1E40AF; font-weight: 700;
                    @elseif($inquiry->status == 'quoted') background: #FEF3C7; color: #92400E; font-weight: 700;
                    @else background: #D1FAE5; color: #065F46; font-weight: 700;
                    @endif
                  ">
                    <option value="new" {{ $inquiry->status == 'new' ? 'selected' : '' }}>New</option>
                    <option value="contacted" {{ $inquiry->status == 'contacted' ? 'selected' : '' }}>Contacted</option>
                    <option value="quoted" {{ $inquiry->status == 'quoted' ? 'selected' : '' }}>Quoted</option>
                    <option value="closed" {{ $inquiry->status == 'closed' ? 'selected' : '' }}>Closed</option>
                  </select>
                </form>
              </td>

              <!-- Actions -->
              <td style="text-align: right; white-space: nowrap;">
                <button type="button" class="btn-action-icon" title="View Full Message" onclick="showLeadDetails({{ json_encode($inquiry) }})">
                  <i data-lucide="eye" style="width: 15px; height: 15px;"></i>
                </button>

                <button type="button" class="btn-action-icon" title="Edit Lead" onclick="openEditLeadModal({{ json_encode($inquiry) }})" style="margin-left: 4px; color: #2563EB;">
                  <i data-lucide="edit-2" style="width: 15px; height: 15px;"></i>
                </button>

                <form action="{{ route('admin.inquiries.destroy', $inquiry->id) }}" method="POST" style="display: inline-block; margin-left: 4px;" onsubmit="return confirm('Are you sure you want to delete inquiry #{{ $inquiry->id }}?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-action-icon btn-delete" title="Delete Inquiry">
                    <i data-lucide="trash-2" style="width: 15px; height: 15px;"></i>
                  </button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <!-- PAGINATION -->
    <div style="padding: 16px 20px; border-top: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
      <div style="font-size: 12.5px; color: #64748B;">
        Showing {{ $inquiries->firstItem() }} to {{ $inquiries->lastItem() }} of {{ $inquiries->total() }} leads
      </div>
      <div>
        {{ $inquiries->links() }}
      </div>
    </div>
  @else
    <div style="text-align: center; padding: 60px 20px;">
      <i data-lucide="inbox" style="width: 48px; height: 48px; color: #CBD5E1; margin-bottom: 12px;"></i>
      <h3 style="font-size: 16px; color: #475569; margin-bottom: 6px;">No Customer Leads Found</h3>
      <p style="font-size: 13px; color: #94A3B8;">When clients submit inquiries through the website forms, they will show up here automatically.</p>
    </div>
  @endif
</div>

<!-- LEAD DETAILS MODAL -->
<div class="modal-overlay" id="leadDetailsModal">
  <div class="modal-box">
    <div class="modal-header">
      <h3 style="font-size: 16px; font-weight: 600;" id="modalTitle">Inquiry Details</h3>
      <button onclick="closeLeadDetails()" style="background: transparent; border: none; color: #fff; cursor: pointer;">
        <i data-lucide="x" style="width: 18px; height: 18px;"></i>
      </button>
    </div>
    <div class="modal-body" id="modalContent"></div>
    <div class="modal-footer" style="display: flex; justify-content: flex-end; align-items: center; gap: 8px;">
      <a href="#" id="modalWaBtn" target="_blank" class="whatsapp-link" style="padding: 8px 16px; font-size: 13px; text-decoration: none;">
        <i class="fa-brands fa-whatsapp"></i> WhatsApp
      </a>
      <button type="button" onclick="openEditLeadFromView()" style="background: #2563EB; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
        <i data-lucide="edit-2" style="width: 14px; height: 14px;"></i> Edit
      </button>
      <button type="button" onclick="closeLeadDetails()" style="background: #E2E8F0; color: #1E293B; border: none; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;">
        Close
      </button>
    </div>
  </div>
</div>

<!-- EDIT LEAD MODAL -->
<div class="modal-overlay" id="editLeadModal" style="display: none;">
  <div class="modal-box" style="max-width: 620px;">
    <div class="modal-header" style="background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);">
      <div style="display: flex; align-items: center; gap: 8px;">
        <i data-lucide="edit" style="width: 18px; height: 18px; color: #38BDF8;"></i>
        <h3 style="font-size: 16px; font-weight: 600; margin: 0;" id="editModalTitle">Edit Lead</h3>
      </div>
      <button type="button" onclick="closeEditLeadModal()" style="background: transparent; border: none; color: #fff; cursor: pointer;">
        <i data-lucide="x" style="width: 18px; height: 18px;"></i>
      </button>
    </div>
    
    <form id="editLeadForm" method="POST" action="">
      @csrf
      @method('PUT')
      <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
        
        <div class="form-row">
          <div class="form-group">
            <label>Customer Name *</label>
            <input type="text" name="name" id="edit_name" required class="form-control" placeholder="e.g. Rahul Sharma">
          </div>
          <div class="form-group">
            <label>Company / Organization</label>
            <input type="text" name="company_name" id="edit_company_name" class="form-control" placeholder="e.g. Acme Tech Pvt Ltd">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Phone / WhatsApp *</label>
            <input type="text" name="phone" id="edit_phone" required class="form-control" placeholder="e.g. 9876543210">
          </div>
          <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" id="edit_email" class="form-control" placeholder="e.g. client@company.com">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Location / City</label>
            <input type="text" name="location" id="edit_location" class="form-control" placeholder="e.g. Bhopal, Indore, Delhi">
          </div>
          <div class="form-group">
            <label>Category</label>
            <input type="text" name="category" id="edit_category" class="form-control" placeholder="e.g. Executive Diaries & Planners">
          </div>
        </div>

        <div class="form-group">
          <label>Product Name</label>
          <input type="text" name="product_name" id="edit_product_name" class="form-control" placeholder="e.g. Nordic Heather Grey Canvas Diary">
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Quantity</label>
            <input type="text" name="quantity" id="edit_quantity" class="form-control" placeholder="e.g. 150 Units">
          </div>
          <div class="form-group">
            <label>Budget Slab</label>
            <input type="text" name="budget" id="edit_budget" class="form-control" placeholder="e.g. ₹350 - ₹600">
          </div>
        </div>

        <div class="form-group">
          <label>CRM Status *</label>
          <select name="status" id="edit_status" required class="form-control" style="font-weight: 600;">
            <option value="new">🔴 New / Fresh Lead</option>
            <option value="contacted">🔵 Contacted / Follow-up</option>
            <option value="quoted">🟡 Quote Sent / Negotiation</option>
            <option value="closed">🟢 Closed / Won</option>
          </select>
        </div>

        <div class="form-group" style="margin-bottom: 0;">
          <label>Client Requirement / Message</label>
          <textarea name="message" id="edit_message" rows="3" class="form-control" placeholder="Special requirements, logo branding, deadline notes..." style="resize: vertical;"></textarea>
        </div>

      </div>
      <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 8px;">
        <button type="button" onclick="closeEditLeadModal()" style="background: #E2E8F0; color: #334155; border: none; padding: 9px 18px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;">
          Cancel
        </button>
        <button type="submit" style="background: #2563EB; color: #fff; border: none; padding: 9px 20px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 6px rgba(37,99,235,0.3);">
          <i data-lucide="check" style="width: 15px; height: 15px;"></i> Save Changes
        </button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
  let currentViewingInquiry = null;

  function showLeadDetails(inquiry) {
    currentViewingInquiry = inquiry;
    document.getElementById('modalTitle').innerText = 'Inquiry #' + inquiry.id + ' - ' + inquiry.name;
    
    let cleanPhone = inquiry.phone ? inquiry.phone.replace(/[^0-9]/g, '') : '';
    if (cleanPhone.length === 10) cleanPhone = '91' + cleanPhone;
    let waUrl = `https://wa.me/${cleanPhone}?text=` + encodeURIComponent(`Hello ${inquiry.name}, thank you for contacting Taupha Boutique regarding your inquiry for ${inquiry.product_name || inquiry.category || 'corporate gifting'}.`);
    document.getElementById('modalWaBtn').href = waUrl;

    let html = `
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px; background: #F8FAFC; padding: 14px; border-radius: 8px;">
        <div><strong>Name:</strong> ${inquiry.name || 'N/A'}</div>
        <div><strong>Company:</strong> ${inquiry.company_name || 'Individual'}</div>
        <div><strong>Phone:</strong> ${inquiry.phone || 'N/A'}</div>
        <div><strong>Email:</strong> ${inquiry.email || 'N/A'}</div>
        <div><strong>Location:</strong> ${inquiry.location || 'N/A'}</div>
        <div><strong>Category:</strong> ${inquiry.category || 'N/A'}</div>
        <div><strong>Product:</strong> ${inquiry.product_name || 'N/A'}</div>
        <div><strong>Quantity:</strong> ${inquiry.quantity || 'N/A'}</div>
        <div><strong>Budget:</strong> ${inquiry.budget || 'N/A'}</div>
        <div><strong>Status:</strong> <span class="status-badge status-${inquiry.status}">${(inquiry.status || 'new').toUpperCase()}</span></div>
        <div><strong>Received:</strong> ${new Date(inquiry.created_at).toLocaleString()}</div>
      </div>
      <div style="margin-top: 10px;">
        <strong style="display: block; margin-bottom: 6px; color: #1E293B;">Client Requirement &amp; Message:</strong>
        <div style="background: #FFF; border: 1px solid #E2E8F0; padding: 12px; border-radius: 6px; font-size: 13px; color: #334155; white-space: pre-wrap;">${inquiry.message || 'No additional message provided.'}</div>
      </div>
    `;

    document.getElementById('modalContent').innerHTML = html;
    document.getElementById('leadDetailsModal').style.display = 'flex';
    if (window.lucide) {
      lucide.createIcons();
    }
  }

  function closeLeadDetails() {
    document.getElementById('leadDetailsModal').style.display = 'none';
  }

  function openEditLeadFromView() {
    if (currentViewingInquiry) {
      closeLeadDetails();
      openEditLeadModal(currentViewingInquiry);
    }
  }

  function openEditLeadModal(inquiry) {
    document.getElementById('editModalTitle').innerText = `Edit Lead #${inquiry.id} - ${inquiry.name}`;
    
    // Set form action dynamically:
    const baseUrl = "{{ url('admin/inquiries') }}";
    document.getElementById('editLeadForm').action = `${baseUrl}/${inquiry.id}`;
    
    // Populate form values
    document.getElementById('edit_name').value = inquiry.name || '';
    document.getElementById('edit_company_name').value = inquiry.company_name || '';
    document.getElementById('edit_phone').value = inquiry.phone || '';
    document.getElementById('edit_email').value = inquiry.email || '';
    document.getElementById('edit_location').value = inquiry.location || '';
    document.getElementById('edit_category').value = inquiry.category || '';
    document.getElementById('edit_product_name').value = inquiry.product_name || '';
    document.getElementById('edit_quantity').value = inquiry.quantity || '';
    document.getElementById('edit_budget').value = inquiry.budget || '';
    document.getElementById('edit_status').value = inquiry.status || 'new';
    document.getElementById('edit_message').value = inquiry.message || '';

    const modal = document.getElementById('editLeadModal');
    modal.style.display = 'flex';
    if (window.lucide) {
      lucide.createIcons();
    }
  }

  function closeEditLeadModal() {
    document.getElementById('editLeadModal').style.display = 'none';
  }

  window.onclick = function(e) {
    const detailsModal = document.getElementById('leadDetailsModal');
    const editModal = document.getElementById('editLeadModal');
    if (e.target === detailsModal) {
      closeLeadDetails();
    }
    if (e.target === editModal) {
      closeEditLeadModal();
    }
  };
</script>
@endpush

@endsection
