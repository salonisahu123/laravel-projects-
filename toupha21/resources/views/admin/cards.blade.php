@extends('admin.layout')

@section('title', 'Home Page Cards Manager')
@section('page_title', 'Home Page Dynamic Cards')

@push('styles')
<style>
  /* TOOLBAR HEADER */
  .cards-toolbar {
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
  .btn-add-card {
    background: var(--primary-red);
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
    box-shadow: 0 4px 12px rgba(227, 6, 19, 0.25);
    transition: all 0.2s ease;
  }
  .btn-add-card:hover {
    background: var(--primary-red-hover);
    transform: translateY(-1px);
  }

  /* SECTION TABS PILLS */
  .section-tabs {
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
    background: #1E293B;
    border-color: #1E293B;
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
  .cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
    gap: 20px;
  }
  .item-card {
    background: #FFFFFF;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: transform 0.2s, box-shadow 0.2s;
    position: relative;
  }
  .item-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.06);
  }
  .item-card.inactive {
    opacity: 0.6;
    border-style: dashed;
  }
  .card-thumb-wrap {
    height: 160px;
    background: #F8FAFC;
    overflow: hidden;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    border-bottom: 1px solid #F1F5F9;
  }
  .card-thumb-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
  .badge-section-pill {
    position: absolute;
    top: 10px;
    left: 10px;
    background: rgba(15, 23, 42, 0.85);
    backdrop-filter: blur(4px);
    color: #FFFFFF;
    font-size: 10.5px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 6px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .badge-tag-pill {
    position: absolute;
    top: 10px;
    right: 10px;
    background: var(--accent-gold);
    color: #1E293B;
    font-size: 10.5px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 6px;
  }
  .card-body {
    padding: 16px;
    flex: 1;
    display: flex;
    flex-direction: column;
  }
  .card-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--charcoal);
    margin-bottom: 4px;
    line-height: 1.3;
  }
  .card-subtitle {
    font-size: 12px;
    color: #64748B;
    margin-bottom: 8px;
    line-height: 1.35;
  }
  .card-pricing-row {
    margin-top: auto;
    padding-top: 10px;
    border-top: 1px solid #F1F5F9;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .card-price {
    font-size: 14px;
    font-weight: 800;
    color: var(--primary-red);
  }
  .card-bulk {
    font-size: 11.5px;
    color: #16A34A;
    font-weight: 600;
  }
  .card-footer {
    padding: 12px 16px;
    background: #F8FAFC;
    border-top: 1px solid var(--border-color);
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .card-actions {
    display: flex;
    gap: 6px;
  }
  .btn-icon {
    width: 32px;
    height: 32px;
    border-radius: 6px;
    border: 1px solid #CBD5E1;
    background: #FFFFFF;
    color: #475569;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
  }
  .btn-icon:hover {
    background: #E2E8F0;
    color: #1E293B;
  }
  .btn-icon.delete:hover {
    background: #FEE2E2;
    border-color: #F87171;
    color: #DC2626;
  }
  .btn-toggle {
    font-size: 11px;
    font-weight: 700;
    padding: 4px 8px;
    border-radius: 12px;
    border: none;
    cursor: pointer;
  }
  .toggle-active {
    background: #DCFCE7;
    color: #15803D;
  }
  .toggle-inactive {
    background: #F1F5F9;
    color: #64748B;
  }

  /* MODAL */
  .modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(15, 23, 42, 0.65);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 999;
    backdrop-filter: blur(4px);
  }
  .modal-box {
    background: #FFFFFF;
    width: 90%;
    max-width: 620px;
    border-radius: 16px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.25);
    overflow: hidden;
  }
  .modal-header {
    background: #1E293B;
    color: #FFFFFF;
    padding: 16px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .modal-body {
    padding: 22px;
    max-height: 75vh;
    overflow-y: auto;
  }
  .modal-footer {
    padding: 14px 20px;
    border-top: 1px solid #E2E8F0;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 10px;
    background: #F8FAFC;
  }

  .form-group {
    margin-bottom: 14px;
  }
  .form-group label {
    display: block;
    font-size: 12.5px;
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
    background: #fff;
    box-sizing: border-box;
  }
  .form-control:focus {
    border-color: var(--primary-red);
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
<div class="cards-toolbar">
  <div class="toolbar-title">
    <h2>Home Page Cards Directory ({{ $totalCount }} Cards Active)</h2>
    <p>Add, edit, change images, and update prices for all home page sections. Any change updates live instantly.</p>
  </div>
  <div class="toolbar-actions">
    <button type="button" class="btn-add-card" onclick="openAddModal()">
      <i data-lucide="plus-circle" style="width: 16px; height: 16px;"></i> Add New Card
    </button>
  </div>
</div>

<!-- SECTION TABS -->
<div class="section-tabs">
  <a href="{{ route('admin.cards', ['section' => 'all']) }}" class="tab-pill {{ $selectedSection === 'all' ? 'active' : '' }}">
    <span>All Sections</span>
    <span class="tab-badge">{{ $totalCount }}</span>
  </a>
  @foreach ($sections as $secKey => $secLabel)
    <a href="{{ route('admin.cards', ['section' => $secKey]) }}" class="tab-pill {{ $selectedSection === $secKey ? 'active' : '' }}">
      <span>{{ $secLabel }}</span>
      <span class="tab-badge">{{ $counts[$secKey] ?? 0 }}</span>
    </a>
  @endforeach
</div>

<!-- CARDS GRID -->
@if ($cards->count() > 0)
  <div class="cards-grid">
    @foreach ($cards as $card)
      <div class="item-card {{ !$card->is_active ? 'inactive' : '' }}">
        <div class="card-thumb-wrap" style="{{ $card->section === 'team' ? 'background: #FAF5EB; padding: 15px;' : '' }}">
          @if ($card->section === 'team')
            <img src="{{ $card->image_url }}" alt="{{ $card->title }}" style="width: 110px; height: 110px; border-radius: 50%; object-fit: cover; border: 3px solid {{ $card->badge ?: 'var(--accent-gold)' }};">
          @else
            <img src="{{ $card->image_url }}" alt="{{ $card->title }}">
          @endif
          <span class="badge-section-pill">{{ $card->section }}</span>
          @if ($card->badge && $card->section !== 'team')
            <span class="badge-tag-pill">{{ $card->badge }}</span>
          @endif
        </div>

        <div class="card-body">
          <h3 class="card-title">{{ $card->title }}</h3>
          @if ($card->subtitle)
            <p class="card-subtitle" style="{{ $card->section === 'team' ? 'color: var(--accent-gold-dark); font-weight: 700;' : '' }}">{{ $card->subtitle }}</p>
          @endif

          @if ($card->description && $card->section !== 'diary')
            <p style="font-size: 11.5px; color: #475569; margin-bottom: 8px; line-height: 1.35; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
              {{ $card->description }}
            </p>
          @endif

          @if ($card->price || $card->bulk_price)
            <div class="card-pricing-row">
              <span class="card-price" style="{{ $card->section === 'team' ? 'font-size: 12.5px; color: #2563EB;' : '' }}">{{ $card->price ?: '-' }}</span>
              <span class="card-bulk">{{ $card->bulk_price ?: '' }}</span>
            </div>
          @endif
        </div>

        <div class="card-footer">
          <form action="{{ route('admin.cards.toggle', $card->id) }}" method="POST" style="margin: 0;">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn-toggle {{ $card->is_active ? 'toggle-active' : 'toggle-inactive' }}" title="Click to toggle visibility">
              {{ $card->is_active ? '● Active' : '○ Hidden' }}
            </button>
          </form>

          <div class="card-actions">
            <button type="button" class="btn-icon" title="Edit Card" onclick="openEditModal({{ json_encode($card) }})">
              <i data-lucide="edit-2" style="width: 14px; height: 14px;"></i>
            </button>
            <form action="{{ route('admin.cards.destroy', $card->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Are you sure you want to delete card &quot;{{ $card->title }}&quot;?');">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn-icon delete" title="Delete Card">
                <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
              </button>
            </form>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <div style="margin-top: 25px;">
    {{ $cards->links() }}
  </div>
@else
  <div style="text-align: center; padding: 60px 20px; background: #fff; border-radius: 12px; border: 1px solid var(--border-color);">
    <i data-lucide="layout-grid" style="width: 44px; height: 44px; color: #94A3B8; margin-bottom: 10px;"></i>
    <h3 style="color: #475569; font-size: 16px;">No cards found in this section</h3>
    <p style="color: #94A3B8; font-size: 13px; margin-bottom: 16px;">Click the button below to add your first card to this section.</p>
    <button type="button" class="btn-add-card" onclick="openAddModal()">
      <i data-lucide="plus-circle" style="width: 16px; height: 16px;"></i> Add Card Now
    </button>
  </div>
@endif

<!-- ADD CARD MODAL -->
<div class="modal-overlay" id="addCardModal">
  <div class="modal-box">
    <div class="modal-header">
      <h3 style="font-size: 16px; font-weight: 700;">Add New Home Page Card</h3>
      <button type="button" onclick="closeAddModal()" style="background: transparent; border: none; color: #fff; cursor: pointer;">
        <i data-lucide="x" style="width: 18px; height: 18px;"></i>
      </button>
    </div>
    <form action="{{ route('admin.cards.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="modal-body">
        <div class="form-group">
          <label>Target Home Section *</label>
          <select name="section" class="form-control" required id="addSectionSelect">
            @foreach ($sections as $k => $lbl)
              <option value="{{ $k }}" {{ $selectedSection === $k ? 'selected' : '' }}>{{ $lbl }}</option>
            @endforeach
          </select>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Card Title / Client Name *</label>
            <input type="text" name="title" class="form-control" placeholder="e.g. Vintage Leather Journal" required>
          </div>
          <div class="form-group">
            <label>Subtitle / Subtext</label>
            <input type="text" name="subtitle" class="form-control" placeholder="e.g. Debossed with 24K gold foil">
          </div>
        </div>

        <div class="form-group">
          <label>Description / Client Quote</label>
          <textarea name="description" class="form-control" rows="2" placeholder="Detailed product description, client testimonial or specs..."></textarea>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Badge / Tag Pill</label>
            <input type="text" name="badge" class="form-control" placeholder="e.g. 🪵 Oak Wood, Bestseller">
          </div>
          <div class="form-group">
            <label>Retail Price</label>
            <input type="text" name="price" class="form-control" placeholder="e.g. ₹499, From ₹799">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Bulk Price</label>
            <input type="text" name="bulk_price" class="form-control" placeholder="e.g. Bulk: ₹349">
          </div>
          <div class="form-group">
            <label>Link / Button URL</label>
            <input type="text" name="link" class="form-control" placeholder="e.g. /diaries, /corporate">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Button Text</label>
            <input type="text" name="button_text" class="form-control" placeholder="e.g. Request Proposal">
          </div>
          <div class="form-group">
            <label>Sort Order</label>
            <input type="number" name="sort_order" class="form-control" value="0">
          </div>
        </div>

        <div class="form-group">
          <label>Upload Image (from computer)</label>
          <input type="file" name="image_file" class="form-control" accept="image/*">
        </div>

        <div class="form-group">
          <label>OR Image Asset Path / URL</label>
          <input type="text" name="image_url" class="form-control" placeholder="e.g. assets/hero_diaries_square.png">
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 8px;">
          <input type="checkbox" name="is_active" id="addIsActive" value="1" checked style="width: 16px; height: 16px;">
          <label for="addIsActive" style="margin: 0; cursor: pointer;">Immediately publish &amp; make visible on Home Page</label>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" onclick="closeAddModal()" style="background: #E2E8F0; color: #334155; border: none; padding: 9px 16px; border-radius: 6px; font-weight: 600; cursor: pointer;">Cancel</button>
        <button type="submit" class="btn-add-card" style="box-shadow: none;">Save Card to Database</button>
      </div>
    </form>
  </div>
</div>

<!-- EDIT CARD MODAL -->
<div class="modal-overlay" id="editCardModal">
  <div class="modal-box">
    <div class="modal-header">
      <h3 style="font-size: 16px; font-weight: 700;">Edit Card</h3>
      <button type="button" onclick="closeEditModal()" style="background: transparent; border: none; color: #fff; cursor: pointer;">
        <i data-lucide="x" style="width: 18px; height: 18px;"></i>
      </button>
    </div>
    <form id="editCardForm" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="modal-body">
        <div class="form-group">
          <label>Target Home Section *</label>
          <select name="section" class="form-control" required id="editSection">
            @foreach ($sections as $k => $lbl)
              <option value="{{ $k }}">{{ $lbl }}</option>
            @endforeach
          </select>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Card Title / Client Name *</label>
            <input type="text" name="title" class="form-control" id="editTitle" required>
          </div>
          <div class="form-group">
            <label>Subtitle / Subtext</label>
            <input type="text" name="subtitle" class="form-control" id="editSubtitle">
          </div>
        </div>

        <div class="form-group">
          <label>Description / Client Quote</label>
          <textarea name="description" class="form-control" rows="2" id="editDescription"></textarea>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Badge / Tag Pill</label>
            <input type="text" name="badge" class="form-control" id="editBadge">
          </div>
          <div class="form-group">
            <label>Retail Price</label>
            <input type="text" name="price" class="form-control" id="editPrice">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Bulk Price</label>
            <input type="text" name="bulk_price" class="form-control" id="editBulkPrice">
          </div>
          <div class="form-group">
            <label>Link / Button URL</label>
            <input type="text" name="link" class="form-control" id="editLink">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Button Text</label>
            <input type="text" name="button_text" class="form-control" id="editButtonText">
          </div>
          <div class="form-group">
            <label>Sort Order</label>
            <input type="number" name="sort_order" class="form-control" id="editSortOrder">
          </div>
        </div>

        <div class="form-group">
          <label>Replace Image (Upload new file)</label>
          <input type="file" name="image_file" class="form-control" accept="image/*">
        </div>

        <div class="form-group">
          <label>Current Image Path / Asset URL</label>
          <input type="text" name="image_url" class="form-control" id="editImageUrl">
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 8px;">
          <input type="checkbox" name="is_active" id="editIsActive" value="1" style="width: 16px; height: 16px;">
          <label for="editIsActive" style="margin: 0; cursor: pointer;">Visible on Home Page</label>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" onclick="closeEditModal()" style="background: #E2E8F0; color: #334155; border: none; padding: 9px 16px; border-radius: 6px; font-weight: 600; cursor: pointer;">Cancel</button>
        <button type="submit" class="btn-add-card" style="box-shadow: none;">Update Card</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
  function openAddModal() {
    document.getElementById('addCardModal').style.display = 'flex';
  }
  function closeAddModal() {
    document.getElementById('addCardModal').style.display = 'none';
  }

  function openEditModal(card) {
    document.getElementById('editCardForm').action = "{{ url('/admin/cards') }}/" + card.id;
    document.getElementById('editSection').value = card.section;
    document.getElementById('editTitle').value = card.title || '';
    document.getElementById('editSubtitle').value = card.subtitle || '';
    document.getElementById('editDescription').value = card.description || '';
    document.getElementById('editBadge').value = card.badge || '';
    document.getElementById('editPrice').value = card.price || '';
    document.getElementById('editBulkPrice').value = card.bulk_price || '';
    document.getElementById('editLink').value = card.link || '';
    document.getElementById('editButtonText').value = card.button_text || '';
    document.getElementById('editSortOrder').value = card.sort_order || 0;
    document.getElementById('editImageUrl').value = card.image || '';
    document.getElementById('editIsActive').checked = !!card.is_active;

    document.getElementById('editCardModal').style.display = 'flex';
  }
  function closeEditModal() {
    document.getElementById('editCardModal').style.display = 'none';
  }

  window.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal-overlay')) {
      closeAddModal();
      closeEditModal();
    }
  });
</script>
@endpush

@endsection
