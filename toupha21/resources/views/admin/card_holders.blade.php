@extends('admin.layout')

@section('title', 'Card Holders Catalog Manager')
@section('page_title', 'Card Holders Catalog Manager (12 Models)')

@push('styles')
<style>
  /* TOOLBAR HEADER */
  .cardholders-toolbar {
    background: #FFFFFF;
    border: 1px solid var(--border-color);
    border-radius: 14px;
    padding: 18px 24px;
    margin-bottom: 20px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.03);
  }
  .toolbar-title h2 {
    font-size: 18px;
    font-weight: 700;
    color: var(--charcoal);
  }
  .toolbar-title p {
    font-size: 12.5px;
    color: #64748B;
  }
  .toolbar-actions {
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .btn-add-item {
    background: #B7950B;
    color: #FFFFFF;
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 12px rgba(183, 149, 11, 0.25);
    transition: all 0.2s ease;
  }
  .btn-add-item:hover {
    background: #9A7D0A;
    transform: translateY(-1px);
  }

  /* SECTION TABS PILLS */
  .category-tabs {
    display: flex;
    gap: 8px;
    overflow-x: auto;
    padding-bottom: 8px;
    margin-bottom: 22px;
  }
  .tab-pill {
    padding: 8px 14px;
    border-radius: 20px;
    background: #FFFFFF;
    border: 1px solid var(--border-color);
    color: #475569;
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s;
  }
  .tab-pill:hover {
    border-color: #94A3B8;
    color: #1E293B;
  }
  .tab-pill.active {
    background: #B7950B;
    border-color: #B7950B;
    color: #FFFFFF;
  }
  .tab-badge {
    background: rgba(0,0,0,0.08);
    padding: 2px 6px;
    border-radius: 10px;
    font-size: 11px;
    font-weight: 700;
  }
  .tab-pill.active .tab-badge {
    background: rgba(255,255,255,0.25);
    color: #FFFFFF;
  }

  /* CARDS GRID */
  .cardholders-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
  }
  .cardholder-item-card {
    background: #FFFFFF;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 2px 6px rgba(0,0,0,0.02);
    transition: all 0.25s ease;
    position: relative;
  }
  .cardholder-item-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.06);
  }
  .cardholder-item-card.is-inactive {
    opacity: 0.6;
    border-style: dashed;
  }
  .card-media {
    position: relative;
    width: 100%;
    aspect-ratio: 1;
    background: #FEF9E7;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .card-media img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 12px;
    transition: transform 0.3s;
  }
  .cardholder-item-card:hover .card-media img {
    transform: scale(1.05);
  }
  .card-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background: rgba(183, 149, 11, 0.9);
    color: #FFFFFF;
    font-size: 10.5px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 4px;
    letter-spacing: 0.3px;
    backdrop-filter: blur(4px);
  }
  .card-content {
    padding: 14px 16px;
    flex: 1;
    display: flex;
    flex-direction: column;
  }
  .card-category-tag {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    color: #B7950B;
    margin-bottom: 4px;
    letter-spacing: 0.5px;
  }
  .card-title {
    font-size: 14.5px;
    font-weight: 700;
    color: var(--charcoal);
    margin-bottom: 6px;
    line-height: 1.3;
  }
  .card-description {
    font-size: 12px;
    color: #64748B;
    line-height: 1.4;
    margin-bottom: 8px;
  }
  .specs-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
    margin-bottom: 10px;
  }
  .spec-chip {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 4px;
    font-size: 10.5px;
    color: #475569;
    padding: 2px 6px;
  }
  .card-meta-row {
    margin-top: auto;
    padding-top: 10px;
    border-top: 1px solid #F1F5F9;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .card-price-retail {
    font-size: 13.5px;
    font-weight: 800;
    color: #B7950B;
  }
  .card-price-bulk {
    font-size: 11.5px;
    font-weight: 600;
    color: #64748B;
  }
  .card-actions {
    padding: 12px 16px;
    background: #F8FAFC;
    border-top: 1px solid #F1F5F9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
  }
  .btn-action-icon {
    width: 32px;
    height: 32px;
    border-radius: 6px;
    border: 1px solid #CBD5E1;
    background: #FFFFFF;
    color: #475569;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
  }
  .btn-action-icon:hover {
    background: #F1F5F9;
    color: var(--charcoal);
  }
  .btn-action-icon.btn-edit:hover {
    background: #FEF9E7;
    border-color: #F9E79F;
    color: #B7950B;
  }
  .btn-action-icon.btn-delete:hover {
    background: #FEF2F2;
    border-color: #FCA5A5;
    color: #DC2626;
  }
  .btn-toggle-active {
    font-size: 11px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 12px;
    border: none;
    cursor: pointer;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .btn-toggle-active.active {
    background: #DCFCE7;
    color: #15803D;
  }
  .btn-toggle-active.inactive {
    background: #FEE2E2;
    color: #991B1B;
  }

  /* SEARCH INPUT */
  .search-box {
    display: flex;
    align-items: center;
    background: #FFFFFF;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    padding: 6px 12px;
    gap: 8px;
    width: 240px;
  }
  .search-box input {
    border: none;
    background: transparent;
    outline: none;
    font-size: 13px;
    color: #1E293B;
  }

  /* MODAL */
  .modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(15, 23, 42, 0.6);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    padding: 20px;
    backdrop-filter: blur(4px);
  }
  .modal-box {
    background: #FFFFFF;
    width: 100%;
    max-width: 600px;
    border-radius: 14px;
    box-shadow: 0 20px 45px rgba(0,0,0,0.25);
    overflow: hidden;
  }
  .modal-header {
    background: #1E293B;
    color: #FFFFFF;
    padding: 16px 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .modal-body {
    padding: 20px 22px;
    max-height: 72vh;
    overflow-y: auto;
  }
  .modal-footer {
    padding: 14px 22px;
    background: #F8FAFC;
    border-top: 1px solid var(--border-color);
    display: flex;
    justify-content: flex-end;
    gap: 10px;
  }
  .form-group {
    margin-bottom: 14px;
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
    background: #FFFFFF;
    color: #1E293B;
    transition: border-color 0.2s;
  }
  .form-control:focus {
    border-color: #B7950B;
  }
  .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
  }
</style>
@endpush

@section('content')

<!-- TOOLBAR -->
<div class="cardholders-toolbar">
  <div class="toolbar-title">
    <h2>Card Holders Catalog Manager ({{ $totalCount }} Models)</h2>
    <p>Manage all factory-direct stainless steel, cutout frames, arched flap and RFID card cases.</p>
  </div>

  <div class="toolbar-actions">
    <form action="{{ route('admin.card-holders.index') }}" method="GET" style="margin: 0;">
      @if($selectedCategory !== 'all')
        <input type="hidden" name="category" value="{{ $selectedCategory }}">
      @endif
      <div class="search-box">
        <i data-lucide="search" style="width: 15px; height: 15px; color: #64748B;"></i>
        <input type="text" name="search" placeholder="Search card holders..." value="{{ request('search') }}">
      </div>
    </form>

    <button type="button" class="btn-add-item" onclick="openAddModal()">
      <i data-lucide="plus" style="width: 16px; height: 16px;"></i>
      <span>Add Card Holder</span>
    </button>
  </div>
</div>

<!-- CATEGORY TABS -->
<div class="category-tabs">
  <a href="{{ route('admin.card-holders.index', ['category' => 'all', 'search' => request('search')]) }}" 
     class="tab-pill {{ $selectedCategory === 'all' ? 'active' : '' }}">
    <i data-lucide="grid" style="width: 14px; height: 14px;"></i>
    <span>All Models</span>
    <span class="tab-badge">{{ $totalCount }}</span>
  </a>

  @foreach($categories as $catKey => $catLabel)
    <a href="{{ route('admin.card-holders.index', ['category' => $catKey, 'search' => request('search')]) }}" 
       class="tab-pill {{ $selectedCategory === $catKey ? 'active' : '' }}">
      <span>{{ $catLabel }}</span>
      <span class="tab-badge">{{ $counts[$catKey] ?? 0 }}</span>
    </a>
  @endforeach
</div>

@if(session('success'))
  <div class="alert alert-success">
    <i data-lucide="check-circle" style="width: 18px; height: 18px;"></i>
    <span>{{ session('success') }}</span>
  </div>
@endif

@if(isset($errors) && $errors->any())
  <div class="alert alert-error">
    <i data-lucide="alert-circle" style="width: 18px; height: 18px;"></i>
    <span>{{ $errors->first() }}</span>
  </div>
@endif

<!-- CARDS GRID -->
@if($cardHolders->count() > 0)
  <div class="cardholders-grid">
    @foreach($cardHolders as $item)
      <div class="cardholder-item-card {{ !$item->is_active ? 'is-inactive' : '' }}" id="card-{{ $item->id }}">
        <div class="card-media">
          @if($item->badge)
            <span class="card-badge">{{ $item->badge }}</span>
          @endif
          <img src="{{ $item->image_url }}" alt="{{ $item->title }}" onerror="this.src='{{ asset('assets/Card Hoder Desgin/cardholder_wave_black_steel.png') }}'">
        </div>

        <div class="card-content">
          <div class="card-category-tag">{{ $categories[$item->category] ?? ucfirst($item->category) }}</div>
          <h4 class="card-title">{{ $item->title }}</h4>
          <p class="card-description">{{ Str::limit($item->description, 85) }}</p>

          @if(!empty($item->specs_array))
            <div class="specs-chips">
              @foreach($item->specs_array as $spec)
                <span class="spec-chip">{{ $spec }}</span>
              @endforeach
            </div>
          @endif

          <div class="card-meta-row">
            <div>
              @if($item->retail_price)
                <span class="card-price-retail">{{ $item->retail_price }}</span>
              @endif
              @if($item->bulk_price)
                <span class="card-price-bulk" style="margin-left: 6px;">{{ $item->bulk_price }}</span>
              @endif
            </div>
            <span style="font-size: 11px; color: #94A3B8;">#{{ $item->sort_order }}</span>
          </div>
        </div>

        <div class="card-actions">
          <button type="button" 
                  class="btn-toggle-active {{ $item->is_active ? 'active' : 'inactive' }}"
                  onclick="toggleActiveStatus({{ $item->id }}, this)">
            {{ $item->is_active ? 'Active' : 'Hidden' }}
          </button>

          <div style="display: flex; gap: 6px;">
            <button type="button" 
                    class="btn-action-icon btn-edit" 
                    title="Edit Card Holder"
                    onclick='openEditModal(@json($item))'>
              <i data-lucide="edit-2" style="width: 14px; height: 14px;"></i>
            </button>

            <form action="{{ route('admin.card-holders.destroy', $item->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Are you sure you want to delete \'{{ $item->title }}\'?');">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn-action-icon btn-delete" title="Delete Card Holder">
                <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
              </button>
            </form>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  @if(method_exists($cardHolders, 'links'))
    <div style="margin-top: 20px;">
      {{ $cardHolders->links() }}
    </div>
  @endif
@else
  <div style="text-align: center; padding: 60px 20px; background: #fff; border-radius: 12px; border: 1px solid var(--border-color);">
    <i data-lucide="credit-card" style="width: 48px; height: 48px; color: #CBD5E1; margin-bottom: 12px;"></i>
    <h3 style="font-size: 16px; color: #475569; margin-bottom: 6px;">No Card Holders Found</h3>
    <p style="font-size: 13px; color: #94A3B8; margin-bottom: 16px;">Try switching categories or add a new card holder model.</p>
    <button type="button" class="btn-add-item" onclick="openAddModal()">
      <i data-lucide="plus" style="width: 16px; height: 16px;"></i> Add New Model
    </button>
  </div>
@endif

<!-- ADD MODAL -->
<div class="modal-overlay" id="addModal">
  <div class="modal-box">
    <div class="modal-header">
      <div style="display: flex; align-items: center; gap: 8px;">
        <i data-lucide="plus-circle" style="width: 18px; height: 18px; color: #F9E79F;"></i>
        <h3 style="font-size: 16px; font-weight: 600; margin: 0;">Add New Card Holder</h3>
      </div>
      <button type="button" onclick="closeAddModal()" style="background: transparent; border: none; color: #fff; cursor: pointer;">
        <i data-lucide="x" style="width: 18px; height: 18px;"></i>
      </button>
    </div>

    <form action="{{ route('admin.card-holders.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group">
            <label>Title *</label>
            <input type="text" name="title" required class="form-control" placeholder="e.g. Wave Noir Steel & Leather">
          </div>
          <div class="form-group">
            <label>Category *</label>
            <select name="category" required class="form-control">
              @foreach($categories as $key => $lbl)
                <option value="{{ $key }}" {{ $selectedCategory === $key ? 'selected' : '' }}>{{ $lbl }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Badge (Optional)</label>
            <input type="text" name="badge" class="form-control" placeholder="e.g. 🌊 S-Curve Notch">
          </div>
          <div class="form-group">
            <label>Sort Order</label>
            <input type="number" name="sort_order" class="form-control" value="0">
          </div>
        </div>

        <div class="form-group">
          <label>Upload Image File (Recommended)</label>
          <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <div class="form-group">
          <label>Or Image Path / External URL</label>
          <input type="text" name="image_url" class="form-control" placeholder="assets/Card Hoder Desgin/... or https://...">
        </div>

        <div class="form-group">
          <label>Description</label>
          <textarea name="description" class="form-control" rows="2" placeholder="Brief model description..."></textarea>
        </div>

        <div class="form-group">
          <label>Specs Chips (Comma separated)</label>
          <input type="text" name="specs" class="form-control" placeholder="e.g. Brushed Steel Shell, S-Curve Thumb Slide, 15-20 Cards">
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Retail Price</label>
            <input type="text" name="retail_price" class="form-control" placeholder="e.g. ₹249">
          </div>
          <div class="form-group">
            <label>Bulk Price</label>
            <input type="text" name="bulk_price" class="form-control" placeholder="e.g. Bulk: ₹159">
          </div>
        </div>

        <div class="form-group">
          <label>Corporate Inquiry Description</label>
          <textarea name="inquiry_text" class="form-control" rows="2" placeholder="Text for corporate quote modal..."></textarea>
        </div>

        <div class="form-group">
          <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
            <input type="checkbox" name="is_active" value="1" checked>
            <span>Active &amp; Visible on Website</span>
          </label>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" onclick="closeAddModal()" style="padding: 8px 16px; border: 1px solid #CBD5E1; background: #fff; border-radius: 8px; cursor: pointer; font-size: 13px;">Cancel</button>
        <button type="submit" class="btn-add-item">Save Model</button>
      </div>
    </form>
  </div>
</div>

<!-- EDIT MODAL -->
<div class="modal-overlay" id="editModal">
  <div class="modal-box">
    <div class="modal-header">
      <div style="display: flex; align-items: center; gap: 8px;">
        <i data-lucide="edit-3" style="width: 18px; height: 18px; color: #F9E79F;"></i>
        <h3 style="font-size: 16px; font-weight: 600; margin: 0;">Edit Card Holder</h3>
      </div>
      <button type="button" onclick="closeEditModal()" style="background: transparent; border: none; color: #fff; cursor: pointer;">
        <i data-lucide="x" style="width: 18px; height: 18px;"></i>
      </button>
    </div>

    <form id="editForm" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group">
            <label>Title *</label>
            <input type="text" name="title" id="edit_title" required class="form-control">
          </div>
          <div class="form-group">
            <label>Category *</label>
            <select name="category" id="edit_category" required class="form-control">
              @foreach($categories as $key => $lbl)
                <option value="{{ $key }}">{{ $lbl }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Badge (Optional)</label>
            <input type="text" name="badge" id="edit_badge" class="form-control">
          </div>
          <div class="form-group">
            <label>Sort Order</label>
            <input type="number" name="sort_order" id="edit_sort_order" class="form-control">
          </div>
        </div>

        <div class="form-group">
          <label>Replace Image (Leave blank to keep current)</label>
          <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <div class="form-group">
          <label>Or Image Path / External URL</label>
          <input type="text" name="image_url" id="edit_image_url" class="form-control">
        </div>

        <div class="form-group">
          <label>Description</label>
          <textarea name="description" id="edit_description" class="form-control" rows="2"></textarea>
        </div>

        <div class="form-group">
          <label>Specs Chips (Comma separated)</label>
          <input type="text" name="specs" id="edit_specs" class="form-control">
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Retail Price</label>
            <input type="text" name="retail_price" id="edit_retail_price" class="form-control">
          </div>
          <div class="form-group">
            <label>Bulk Price</label>
            <input type="text" name="bulk_price" id="edit_bulk_price" class="form-control">
          </div>
        </div>

        <div class="form-group">
          <label>Corporate Inquiry Description</label>
          <textarea name="inquiry_text" id="edit_inquiry_text" class="form-control" rows="2"></textarea>
        </div>

        <div class="form-group">
          <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
            <input type="checkbox" name="is_active" id="edit_is_active" value="1">
            <span>Active &amp; Visible on Website</span>
          </label>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" onclick="closeEditModal()" style="padding: 8px 16px; border: 1px solid #CBD5E1; background: #fff; border-radius: 8px; cursor: pointer; font-size: 13px;">Cancel</button>
        <button type="submit" class="btn-add-item">Update Model</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
  function openAddModal() {
    document.getElementById('addModal').style.display = 'flex';
  }
  function closeAddModal() {
    document.getElementById('addModal').style.display = 'none';
  }

  function openEditModal(item) {
    const form = document.getElementById('editForm');
    form.action = `/admin/card-holders/${item.id}`;

    document.getElementById('edit_title').value = item.title || '';
    document.getElementById('edit_category').value = item.category || 'steel';
    document.getElementById('edit_badge').value = item.badge || '';
    document.getElementById('edit_sort_order').value = item.sort_order || 0;
    document.getElementById('edit_image_url').value = item.image || '';
    document.getElementById('edit_description').value = item.description || '';
    document.getElementById('edit_specs').value = item.specs || '';
    document.getElementById('edit_retail_price').value = item.retail_price || '';
    document.getElementById('edit_bulk_price').value = item.bulk_price || '';
    document.getElementById('edit_inquiry_text').value = item.inquiry_text || '';
    document.getElementById('edit_is_active').checked = !!item.is_active;

    document.getElementById('editModal').style.display = 'flex';
  }
  function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
  }

  function toggleActiveStatus(id, btn) {
    fetch(`/admin/card-holders/${id}/toggle`, {
      method: 'PATCH',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Accept': 'application/json',
      }
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        const card = document.getElementById(`card-${id}`);
        if (data.is_active) {
          btn.textContent = 'Active';
          btn.className = 'btn-toggle-active active';
          card.classList.remove('is-inactive');
        } else {
          btn.textContent = 'Hidden';
          btn.className = 'btn-toggle-active inactive';
          card.classList.add('is-inactive');
        }
      }
    })
    .catch(err => console.error(err));
  }
</script>
@endpush

@endsection
