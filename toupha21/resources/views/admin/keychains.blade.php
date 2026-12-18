@extends('admin.layout')

@section('title', 'Keychains Catalog Manager')
@section('page_title', 'Keychains Catalog Manager (20 Editions)')

@push('styles')
<style>
  /* TOOLBAR HEADER */
  .keychains-toolbar {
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
  .btn-add-keychain {
    background: #16A085;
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
    box-shadow: 0 4px 12px rgba(22, 160, 133, 0.25);
    transition: all 0.2s ease;
  }
  .btn-add-keychain:hover {
    background: #117A65;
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
  .keychains-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
  }
  .keychain-item-card {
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
  .keychain-item-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.06);
  }
  .keychain-item-card.inactive {
    opacity: 0.6;
    border-style: dashed;
  }
  .keychain-thumb-wrap {
    height: 180px;
    background: #F8FAFC;
    overflow: hidden;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    border-bottom: 1px solid #F1F5F9;
  }
  .keychain-thumb-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
  }
  .keychain-item-card:hover .keychain-thumb-wrap img {
    transform: scale(1.04);
  }
  .badge-category-pill {
    position: absolute;
    top: 10px;
    left: 10px;
    background: rgba(15, 23, 42, 0.85);
    backdrop-filter: blur(4px);
    color: #FFFFFF;
    font-size: 10px;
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
    font-size: 10px;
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
    color: #16A085;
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
    background: #E8F8F5;
    border-color: #A3E4D7;
    color: #16A085;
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
    border-color: #16A085;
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
<div class="keychains-toolbar">
  <div class="toolbar-title">
    <h2>Keychains Catalog Manager ({{ $totalCount }} Editions)</h2>
    <p>Manage all 20 factory-direct leather, metal, acrylic, wooden and multi-utility keychains.</p>
  </div>

  <div class="toolbar-actions">
    <form action="{{ route('admin.keychains.index') }}" method="GET" style="margin: 0;">
      @if($selectedCategory !== 'all')
        <input type="hidden" name="category" value="{{ $selectedCategory }}">
      @endif
      <div class="search-box">
        <i data-lucide="search" style="width: 15px; height: 15px; color: #64748B;"></i>
        <input type="text" name="search" placeholder="Search keychains..." value="{{ request('search') }}">
      </div>
    </form>

    <button type="button" class="btn-add-keychain" onclick="openAddKeychainModal()">
      <i data-lucide="plus" style="width: 16px; height: 16px;"></i>
      <span>Add New Keychain</span>
    </button>
  </div>
</div>

<!-- CATEGORY FILTER TABS -->
<div class="category-tabs">
  <a href="{{ route('admin.keychains.index', ['category' => 'all']) }}" class="tab-pill {{ $selectedCategory == 'all' ? 'active' : '' }}">
    <i data-lucide="grid" style="width: 14px; height: 14px;"></i>
    <span>All Keychains</span>
    <span class="tab-badge">{{ $totalCount }}</span>
  </a>

  @foreach($categories as $key => $label)
    <a href="{{ route('admin.keychains.index', ['category' => $key]) }}" class="tab-pill {{ $selectedCategory == $key ? 'active' : '' }}">
      <span>{{ $label }}</span>
      <span class="tab-badge">{{ $counts[$key] ?? 0 }}</span>
    </a>
  @endforeach
</div>

<!-- KEYCHAINS GRID -->
@if($keychains->count() > 0)
  <div class="keychains-grid">
    @foreach($keychains as $keychain)
      <div class="keychain-item-card {{ !$keychain->is_active ? 'inactive' : '' }}">
        <div class="keychain-thumb-wrap">
          <img src="{{ $keychain->image_url }}" alt="{{ $keychain->title }}" onerror="this.src='{{ asset('assets/Leather_Loop_Key Ring.png') }}'">
          <span class="badge-category-pill">{{ $categories[$keychain->category] ?? ucfirst($keychain->category) }}</span>
          @if($keychain->badge)
            <span class="badge-tag-pill">{{ $keychain->badge }}</span>
          @endif
        </div>

        <div class="card-body">
          <div style="font-size: 11px; color: #94A3B8; font-weight: 700; margin-bottom: 3px;">#{{ $keychain->id }} &bull; ORDER {{ $keychain->sort_order }}</div>
          <h3 class="card-title">{{ $keychain->title }}</h3>
          <p class="card-desc">{{ Str::limit($keychain->description, 90) }}</p>

          <div class="card-pricing-row">
            <span class="card-price">{{ $keychain->price ?? 'Factory Rate' }}</span>
            <span style="font-size: 11.5px; color: #64748B;">{{ $categories[$keychain->category] ?? '' }}</span>
          </div>
        </div>

        <div class="card-actions">
          <form action="{{ route('admin.keychains.toggle', $keychain->id) }}" method="POST" style="margin: 0;">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn-toggle-active {{ $keychain->is_active ? 'active' : 'inactive' }}" title="Click to toggle visibility">
              {{ $keychain->is_active ? 'Active' : 'Inactive' }}
            </button>
          </form>

          <div style="display: flex; gap: 6px;">
            <button type="button" class="btn-action-icon btn-edit" title="Edit Keychain" onclick="openEditKeychainModal({{ json_encode($keychain) }})">
              <i data-lucide="edit-2" style="width: 14px; height: 14px;"></i>
            </button>

            <form action="{{ route('admin.keychains.destroy', $keychain->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Are you sure you want to delete \'{{ $keychain->title }}\'?');">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn-action-icon btn-delete" title="Delete Keychain">
                <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
              </button>
            </form>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  @if(method_exists($keychains, 'links'))
    <div style="margin-top: 20px;">
      {{ $keychains->links() }}
    </div>
  @endif
@else
  <div style="text-align: center; padding: 60px 20px; background: #fff; border-radius: 12px; border: 1px solid var(--border-color);">
    <i data-lucide="key" style="width: 48px; height: 48px; color: #CBD5E1; margin-bottom: 12px;"></i>
    <h3 style="font-size: 16px; color: #475569; margin-bottom: 6px;">No Keychains Found</h3>
    <p style="font-size: 13px; color: #94A3B8; margin-bottom: 16px;">Try switching categories or add a new keychain edition.</p>
    <button type="button" class="btn-add-keychain" onclick="openAddKeychainModal()">
      <i data-lucide="plus" style="width: 16px; height: 16px;"></i> Add New Keychain
    </button>
  </div>
@endif

<!-- ADD KEYCHAIN MODAL -->
<div class="modal-overlay" id="addKeychainModal">
  <div class="modal-box">
    <div class="modal-header">
      <div style="display: flex; align-items: center; gap: 8px;">
        <i data-lucide="plus-circle" style="width: 18px; height: 18px; color: #2DD4BF;"></i>
        <h3 style="font-size: 16px; font-weight: 600; margin: 0;">Add New Keychain</h3>
      </div>
      <button type="button" onclick="closeAddKeychainModal()" style="background: transparent; border: none; color: #fff; cursor: pointer;">
        <i data-lucide="x" style="width: 18px; height: 18px;"></i>
      </button>
    </div>

    <form action="{{ route('admin.keychains.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group">
            <label>Keychain Title *</label>
            <input type="text" name="title" required class="form-control" placeholder="e.g. Leather Loop Key Ring">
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
            <label>Badge / Feature Pill</label>
            <input type="text" name="badge" class="form-control" placeholder="e.g. Full-Grain Leather">
          </div>
          <div class="form-group">
            <label>Price Display</label>
            <input type="text" name="price" class="form-control" placeholder="e.g. From ₹99">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Upload Keychain Image</label>
            <input type="file" name="image_file" class="form-control" accept="image/*">
          </div>
          <div class="form-group">
            <label>OR Existing Image Path</label>
            <input type="text" name="image_path" class="form-control" placeholder="assets/Leather_Loop_Key Ring.png">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Link / Redirect URL</label>
            <input type="text" name="link" class="form-control" placeholder="/curated?subcat=Leather%20Keychains">
          </div>
          <div class="form-group">
            <label>Sort Order</label>
            <input type="number" name="sort_order" class="form-control" value="{{ $totalCount + 1 }}">
          </div>
        </div>

        <div class="form-group">
          <label>Short Description</label>
          <textarea name="description" rows="2" class="form-control" placeholder="Classic full-grain leather loop keychain with heavy-duty metal split ring."></textarea>
        </div>

        <div class="form-group" style="margin-bottom: 0;">
          <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
            <input type="checkbox" name="is_active" value="1" checked style="width: 16px; height: 16px;">
            <span>Publish immediately on public website catalog</span>
          </label>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" onclick="closeAddKeychainModal()" style="background: #E2E8F0; color: #334155; border: none; padding: 9px 18px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;">
          Cancel
        </button>
        <button type="submit" style="background: #16A085; color: #fff; border: none; padding: 9px 20px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
          <i data-lucide="check" style="width: 15px; height: 15px;"></i> Save Keychain
        </button>
      </div>
    </form>
  </div>
</div>

<!-- EDIT KEYCHAIN MODAL -->
<div class="modal-overlay" id="editKeychainModal">
  <div class="modal-box">
    <div class="modal-header">
      <div style="display: flex; align-items: center; gap: 8px;">
        <i data-lucide="edit" style="width: 18px; height: 18px; color: #2DD4BF;"></i>
        <h3 style="font-size: 16px; font-weight: 600; margin: 0;" id="editKeychainModalTitle">Edit Keychain</h3>
      </div>
      <button type="button" onclick="closeEditKeychainModal()" style="background: transparent; border: none; color: #fff; cursor: pointer;">
        <i data-lucide="x" style="width: 18px; height: 18px;"></i>
      </button>
    </div>

    <form id="editKeychainForm" method="POST" action="" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group">
            <label>Keychain Title *</label>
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
            <label>Badge / Feature Pill</label>
            <input type="text" name="badge" id="edit_badge" class="form-control">
          </div>
          <div class="form-group">
            <label>Price Display</label>
            <input type="text" name="price" id="edit_price" class="form-control">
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
            <label>Link / Redirect URL</label>
            <input type="text" name="link" id="edit_link" class="form-control">
          </div>
          <div class="form-group">
            <label>Sort Order</label>
            <input type="number" name="sort_order" id="edit_sort_order" class="form-control">
          </div>
        </div>

        <div class="form-group">
          <label>Short Description</label>
          <textarea name="description" id="edit_description" rows="2" class="form-control"></textarea>
        </div>

        <div class="form-group" style="margin-bottom: 0;">
          <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
            <input type="checkbox" name="is_active" id="edit_is_active" value="1" style="width: 16px; height: 16px;">
            <span>Publish on public website catalog</span>
          </label>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" onclick="closeEditKeychainModal()" style="background: #E2E8F0; color: #334155; border: none; padding: 9px 18px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;">
          Cancel
        </button>
        <button type="submit" style="background: #16A085; color: #fff; border: none; padding: 9px 20px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
          <i data-lucide="check" style="width: 15px; height: 15px;"></i> Update Keychain
        </button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
  function openAddKeychainModal() {
    document.getElementById('addKeychainModal').style.display = 'flex';
    if (window.lucide) lucide.createIcons();
  }

  function closeAddKeychainModal() {
    document.getElementById('addKeychainModal').style.display = 'none';
  }

  function openEditKeychainModal(keychain) {
    document.getElementById('editKeychainModalTitle').innerText = `Edit Keychain #${keychain.id} - ${keychain.title}`;
    const baseUrl = "{{ url('admin/keychains') }}";
    document.getElementById('editKeychainForm').action = `${baseUrl}/${keychain.id}`;

    document.getElementById('edit_title').value = keychain.title || '';
    document.getElementById('edit_category').value = keychain.category || 'leather';
    document.getElementById('edit_badge').value = keychain.badge || '';
    document.getElementById('edit_price').value = keychain.price || '';
    document.getElementById('edit_image_path').value = keychain.image || '';
    document.getElementById('edit_link').value = keychain.link || '';
    document.getElementById('edit_sort_order').value = keychain.sort_order || 0;
    document.getElementById('edit_description').value = keychain.description || '';
    document.getElementById('edit_is_active').checked = !!keychain.is_active;

    document.getElementById('editKeychainModal').style.display = 'flex';
    if (window.lucide) lucide.createIcons();
  }

  function closeEditKeychainModal() {
    document.getElementById('editKeychainModal').style.display = 'none';
  }

  window.onclick = function(e) {
    const addModal = document.getElementById('addKeychainModal');
    const editModal = document.getElementById('editKeychainModal');
    if (e.target === addModal) closeAddKeychainModal();
    if (e.target === editModal) closeEditKeychainModal();
  };
</script>
@endpush

@endsection
