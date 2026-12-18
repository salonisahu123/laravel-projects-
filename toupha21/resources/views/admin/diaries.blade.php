@extends('admin.layout')

@section('title', 'Diaries Catalog Manager')
@section('page_title', 'Diaries Catalog Manager (26 Masterpieces)')

@push('styles')
<style>
  /* TOOLBAR HEADER */
  .diaries-toolbar {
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
  .btn-add-diary {
    background: #2563EB;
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
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    transition: all 0.2s ease;
  }
  .btn-add-diary:hover {
    background: #1D4ED8;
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
  .diaries-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
  }
  .diary-item-card {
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
  .diary-item-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.06);
  }
  .diary-item-card.inactive {
    opacity: 0.6;
    border-style: dashed;
  }
  .diary-thumb-wrap {
    height: 180px;
    background: #F8FAFC;
    overflow: hidden;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    border-bottom: 1px solid #F1F5F9;
  }
  .diary-thumb-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
  }
  .diary-item-card:hover .diary-thumb-wrap img {
    transform: scale(1.04);
  }
  .badge-category-pill {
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
  .card-desc {
    font-size: 12px;
    color: #64748B;
    margin-bottom: 8px;
    line-height: 1.4;
  }
  .diary-specs-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
    margin-bottom: 12px;
  }
  .spec-chip {
    background: #F1F5F9;
    color: #475569;
    font-size: 10px;
    padding: 2px 7px;
    border-radius: 4px;
    font-weight: 600;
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
    color: #2563EB;
  }
  .card-bulk {
    font-size: 11.5px;
    color: #16A34A;
    font-weight: 700;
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
    background: #EFF6FF;
    border-color: #93C5FD;
    color: #2563EB;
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
    background: #F8FAFC;
    border: 1px solid #CBD5E1;
    border-radius: 8px;
    padding: 6px 12px;
    gap: 8px;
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
    max-width: 650px;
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

<!-- TOOLBAR -->
<div class="diaries-toolbar">
  <div class="toolbar-title">
    <h2>Diaries Catalog Manager ({{ $totalCount }} Editions)</h2>
    <p>Manage all 26 real factory-crafted diary editions, pricing, specifications, and categories.</p>
  </div>

  <div class="toolbar-actions">
    <form action="{{ route('admin.diaries.index') }}" method="GET" style="margin: 0;">
      @if($selectedCategory !== 'all')
        <input type="hidden" name="category" value="{{ $selectedCategory }}">
      @endif
      <div class="search-box">
        <i data-lucide="search" style="width: 15px; height: 15px; color: #64748B;"></i>
        <input type="text" name="search" placeholder="Search diaries..." value="{{ request('search') }}">
      </div>
    </form>

    <button type="button" class="btn-add-diary" onclick="openAddDiaryModal()">
      <i data-lucide="plus" style="width: 16px; height: 16px;"></i>
      <span>Add New Diary</span>
    </button>
  </div>
</div>

<!-- CATEGORY FILTER TABS -->
<div class="category-tabs">
  <a href="{{ route('admin.diaries.index', ['category' => 'all']) }}" class="tab-pill {{ $selectedCategory == 'all' ? 'active' : '' }}">
    <i data-lucide="grid" style="width: 14px; height: 14px;"></i>
    <span>All Masterpieces</span>
    <span class="tab-badge">{{ $totalCount }}</span>
  </a>

  @foreach($categories as $key => $label)
    <a href="{{ route('admin.diaries.index', ['category' => $key]) }}" class="tab-pill {{ $selectedCategory == $key ? 'active' : '' }}">
      <span>{{ $label }}</span>
      <span class="tab-badge">{{ $counts[$key] ?? 0 }}</span>
    </a>
  @endforeach
</div>

<!-- DIARIES GRID -->
@if($diaries->count() > 0)
  <div class="diaries-grid">
    @foreach($diaries as $diary)
      <div class="diary-item-card {{ !$diary->is_active ? 'inactive' : '' }}">
        <div class="diary-thumb-wrap">
          <img src="{{ $diary->image_url }}" alt="{{ $diary->title }}" onerror="this.src='{{ asset('assets/NOTEBOOKS IMAGE/diary_heather_grey_wood_clasp.png') }}'">
          <span class="badge-category-pill">{{ $categories[$diary->category] ?? ucfirst($diary->category) }}</span>
          @if($diary->badge)
            <span class="badge-tag-pill">{{ $diary->badge }}</span>
          @endif
        </div>

        <div class="card-body">
          <div style="font-size: 11px; color: #94A3B8; font-weight: 700; margin-bottom: 3px;">#{{ $diary->id }} &bull; ORDER {{ $diary->sort_order }}</div>
          <h3 class="card-title">{{ $diary->title }}</h3>
          <p class="card-desc">{{ Str::limit($diary->description, 90) }}</p>

          @if(!empty($diary->specs_array))
            <div class="diary-specs-tags">
              @foreach($diary->specs_array as $spec)
                <span class="spec-chip">{{ $spec }}</span>
              @endforeach
            </div>
          @endif

          <div class="card-pricing-row">
            <div>
              <span class="card-price">₹{{ $diary->retail_price ?? 'N/A' }}</span>
              @if($diary->original_price)
                <span style="font-size: 11px; text-decoration: line-through; color: #94A3B8; margin-left: 4px;">₹{{ $diary->original_price }}</span>
              @endif
            </div>
            @if($diary->bulk_price)
              <span class="card-bulk">Bulk: ₹{{ str_replace(['Bulk: ', '₹'], '', $diary->bulk_price) }}</span>
            @endif
          </div>
        </div>

        <div class="card-actions">
          <form action="{{ route('admin.diaries.toggle', $diary->id) }}" method="POST" style="margin: 0;">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn-toggle-active {{ $diary->is_active ? 'active' : 'inactive' }}" title="Click to toggle visibility">
              {{ $diary->is_active ? 'Active' : 'Inactive' }}
            </button>
          </form>

          <div style="display: flex; gap: 6px;">
            <button type="button" class="btn-action-icon btn-edit" title="Edit Diary" onclick="openEditDiaryModal({{ json_encode($diary) }})">
              <i data-lucide="edit-2" style="width: 14px; height: 14px;"></i>
            </button>

            <form action="{{ route('admin.diaries.destroy', $diary->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Are you sure you want to delete \'{{ $diary->title }}\'?');">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn-action-icon btn-delete" title="Delete Diary">
                <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
              </button>
            </form>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <div style="margin-top: 20px;">
    {{ $diaries->links() }}
  </div>
@else
  <div style="text-align: center; padding: 60px 20px; background: #fff; border-radius: 12px; border: 1px solid var(--border-color);">
    <i data-lucide="book-x" style="width: 48px; height: 48px; color: #CBD5E1; margin-bottom: 12px;"></i>
    <h3 style="font-size: 16px; color: #475569; margin-bottom: 6px;">No Diaries Found in this Category</h3>
    <p style="font-size: 13px; color: #94A3B8; margin-bottom: 16px;">Try switching categories or add a new diary edition.</p>
    <button type="button" class="btn-add-diary" onclick="openAddDiaryModal()">
      <i data-lucide="plus" style="width: 16px; height: 16px;"></i> Add New Diary
    </button>
  </div>
@endif

<!-- ADD DIARY MODAL -->
<div class="modal-overlay" id="addDiaryModal">
  <div class="modal-box">
    <div class="modal-header">
      <div style="display: flex; align-items: center; gap: 8px;">
        <i data-lucide="plus-circle" style="width: 18px; height: 18px; color: #38BDF8;"></i>
        <h3 style="font-size: 16px; font-weight: 600; margin: 0;">Add New Diary Edition</h3>
      </div>
      <button type="button" onclick="closeAddDiaryModal()" style="background: transparent; border: none; color: #fff; cursor: pointer;">
        <i data-lucide="x" style="width: 18px; height: 18px;"></i>
      </button>
    </div>

    <form action="{{ route('admin.diaries.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group">
            <label>Diary Title *</label>
            <input type="text" name="title" required class="form-control" placeholder="e.g. Nordic Heather Grey Canvas">
          </div>
          <div class="form-group">
            <label>Category *</label>
            <select name="category" required class="form-control" style="font-weight: 600;">
              @foreach($categories as $key => $label)
                <option value="{{ $key }}" {{ $selectedCategory == $key ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Badge / Ribbon Text</label>
            <input type="text" name="badge" class="form-control" placeholder="e.g. 🪵 Oak Wood Clasp">
          </div>
          <div class="form-group">
            <label>Sort Order</label>
            <input type="number" name="sort_order" class="form-control" value="{{ $totalCount + 1 }}">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Upload Diary Image</label>
            <input type="file" name="image_file" class="form-control" accept="image/*">
          </div>
          <div class="form-group">
            <label>OR Existing Image Path</label>
            <input type="text" name="image_path" class="form-control" placeholder="assets/NOTEBOOKS IMAGE/diary_....png">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Retail Price (₹)</label>
            <input type="text" name="retail_price" class="form-control" placeholder="499">
          </div>
          <div class="form-group">
            <label>Original Strikethrough Price (₹)</label>
            <input type="text" name="original_price" class="form-control" placeholder="650">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Bulk Price (₹)</label>
            <input type="text" name="bulk_price" class="form-control" placeholder="349">
          </div>
          <div class="form-group">
            <label>Specification Tags (comma separated)</label>
            <input type="text" name="specs" class="form-control" placeholder="192 Pages (80 GSM), Laser Wood Engraving, Satin Ribbon">
          </div>
        </div>

        <div class="form-group">
          <label>Short Description</label>
          <textarea name="description" rows="2" class="form-control" placeholder="Linen woven cover with laser-engraved real oak wood magnetic snap."></textarea>
        </div>

        <div class="form-group">
          <label>Inquiry Message Requirement Template</label>
          <textarea name="inquiry_text" rows="2" class="form-control" placeholder="Template requirement message for corporate quote popup..."></textarea>
        </div>

        <div class="form-group" style="margin-bottom: 0;">
          <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
            <input type="checkbox" name="is_active" value="1" checked style="width: 16px; height: 16px;">
            <span>Publish immediately on public website catalog</span>
          </label>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" onclick="closeAddDiaryModal()" style="background: #E2E8F0; color: #334155; border: none; padding: 9px 18px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;">
          Cancel
        </button>
        <button type="submit" style="background: #2563EB; color: #fff; border: none; padding: 9px 20px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
          <i data-lucide="check" style="width: 15px; height: 15px;"></i> Save Diary
        </button>
      </div>
    </form>
  </div>
</div>

<!-- EDIT DIARY MODAL -->
<div class="modal-overlay" id="editDiaryModal">
  <div class="modal-box">
    <div class="modal-header">
      <div style="display: flex; align-items: center; gap: 8px;">
        <i data-lucide="edit" style="width: 18px; height: 18px; color: #38BDF8;"></i>
        <h3 style="font-size: 16px; font-weight: 600; margin: 0;" id="editDiaryModalTitle">Edit Diary</h3>
      </div>
      <button type="button" onclick="closeEditDiaryModal()" style="background: transparent; border: none; color: #fff; cursor: pointer;">
        <i data-lucide="x" style="width: 18px; height: 18px;"></i>
      </button>
    </div>

    <form id="editDiaryForm" method="POST" action="" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group">
            <label>Diary Title *</label>
            <input type="text" name="title" id="edit_title" required class="form-control">
          </div>
          <div class="form-group">
            <label>Category *</label>
            <select name="category" id="edit_category" required class="form-control" style="font-weight: 600;">
              @foreach($categories as $key => $label)
                <option value="{{ $key }}">{{ $label }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Badge / Ribbon Text</label>
            <input type="text" name="badge" id="edit_badge" class="form-control">
          </div>
          <div class="form-group">
            <label>Sort Order</label>
            <input type="number" name="sort_order" id="edit_sort_order" class="form-control">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Change Image (Upload)</label>
            <input type="file" name="image_file" class="form-control" accept="image/*">
          </div>
          <div class="form-group">
            <label>OR Existing Image Path</label>
            <input type="text" name="image_path" id="edit_image_path" class="form-control">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Retail Price (₹)</label>
            <input type="text" name="retail_price" id="edit_retail_price" class="form-control">
          </div>
          <div class="form-group">
            <label>Original Strikethrough Price (₹)</label>
            <input type="text" name="original_price" id="edit_original_price" class="form-control">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Bulk Price (₹)</label>
            <input type="text" name="bulk_price" id="edit_bulk_price" class="form-control">
          </div>
          <div class="form-group">
            <label>Specification Tags (comma separated)</label>
            <input type="text" name="specs" id="edit_specs" class="form-control">
          </div>
        </div>

        <div class="form-group">
          <label>Short Description</label>
          <textarea name="description" id="edit_description" rows="2" class="form-control"></textarea>
        </div>

        <div class="form-group">
          <label>Inquiry Message Requirement Template</label>
          <textarea name="inquiry_text" id="edit_inquiry_text" rows="2" class="form-control"></textarea>
        </div>

        <div class="form-group" style="margin-bottom: 0;">
          <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
            <input type="checkbox" name="is_active" id="edit_is_active" value="1" style="width: 16px; height: 16px;">
            <span>Publish on public website catalog</span>
          </label>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" onclick="closeEditDiaryModal()" style="background: #E2E8F0; color: #334155; border: none; padding: 9px 18px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;">
          Cancel
        </button>
        <button type="submit" style="background: #2563EB; color: #fff; border: none; padding: 9px 20px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
          <i data-lucide="check" style="width: 15px; height: 15px;"></i> Update Diary
        </button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
  function openAddDiaryModal() {
    document.getElementById('addDiaryModal').style.display = 'flex';
    if (window.lucide) {
      lucide.createIcons();
    }
  }

  function closeAddDiaryModal() {
    document.getElementById('addDiaryModal').style.display = 'none';
  }

  function openEditDiaryModal(diary) {
    document.getElementById('editDiaryModalTitle').innerText = `Edit Diary #${diary.id} - ${diary.title}`;
    const baseUrl = "{{ url('admin/diaries') }}";
    document.getElementById('editDiaryForm').action = `${baseUrl}/${diary.id}`;

    document.getElementById('edit_title').value = diary.title || '';
    document.getElementById('edit_category').value = diary.category || 'executive';
    document.getElementById('edit_badge').value = diary.badge || '';
    document.getElementById('edit_sort_order').value = diary.sort_order || 0;
    document.getElementById('edit_image_path').value = diary.image || '';
    document.getElementById('edit_retail_price').value = diary.retail_price ? diary.retail_price.replace('₹', '') : '';
    document.getElementById('edit_original_price').value = diary.original_price ? diary.original_price.replace('₹', '') : '';
    document.getElementById('edit_bulk_price').value = diary.bulk_price ? diary.bulk_price.replace(/Bulk: |₹/g, '') : '';
    document.getElementById('edit_description').value = diary.description || '';
    document.getElementById('edit_inquiry_text').value = diary.inquiry_text || '';
    document.getElementById('edit_is_active').checked = !!diary.is_active;

    // Specs array to comma-separated
    let specsVal = '';
    if (diary.specs) {
      try {
        let parsed = typeof diary.specs === 'string' ? JSON.parse(diary.specs) : diary.specs;
        if (Array.isArray(parsed)) {
          specsVal = parsed.join(', ');
        } else {
          specsVal = diary.specs;
        }
      } catch (e) {
        specsVal = diary.specs;
      }
    }
    document.getElementById('edit_specs').value = specsVal;

    document.getElementById('editDiaryModal').style.display = 'flex';
    if (window.lucide) {
      lucide.createIcons();
    }
  }

  function closeEditDiaryModal() {
    document.getElementById('editDiaryModal').style.display = 'none';
  }

  window.onclick = function(e) {
    const addModal = document.getElementById('addDiaryModal');
    const editModal = document.getElementById('editDiaryModal');
    if (e.target === addModal) closeAddDiaryModal();
    if (e.target === editModal) closeEditDiaryModal();
  };
</script>
@endpush

@endsection
