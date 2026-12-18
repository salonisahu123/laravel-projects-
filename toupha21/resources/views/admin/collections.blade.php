@extends('admin.layout')

@section('title', 'Product Collections Directory')
@section('page_title', '27 Product Collections Directory')

@push('styles')
<style>
  /* DIRECTORY HEADER */
  .directory-header {
    background: #FFFFFF;
    border: 1px solid var(--border-color);
    border-radius: 14px;
    padding: 20px 24px;
    margin-bottom: 25px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
  }
  .header-info h2 {
    font-size: 18px;
    font-weight: 700;
    color: var(--charcoal);
    margin-bottom: 4px;
  }
  .header-info p {
    font-size: 13px;
    color: #64748B;
  }
  .search-wrap {
    display: flex;
    align-items: center;
    position: relative;
    min-width: 280px;
  }
  .search-input {
    width: 100%;
    padding: 10px 14px 10px 38px;
    border: 1px solid #CBD5E1;
    border-radius: 8px;
    font-size: 13px;
    outline: none;
    transition: border-color 0.2s;
  }
  .search-input:focus {
    border-color: var(--primary-red);
  }
  .search-icon {
    position: absolute;
    left: 12px;
    color: #94A3B8;
    pointer-events: none;
  }

  /* COLLECTIONS GRID */
  .collections-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 18px;
  }
  .collection-card {
    background: #FFFFFF;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.2s ease;
    position: relative;
  }
  .collection-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.06);
    border-color: #CBD5E1;
  }
  .card-top {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin-bottom: 14px;
  }
  .cat-icon-box {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary-red);
    flex-shrink: 0;
  }
  .cat-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--charcoal);
    line-height: 1.3;
    margin-bottom: 4px;
  }
  .cat-tag {
    display: inline-block;
    padding: 2px 8px;
    background: #EFF6FF;
    color: #2563EB;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
  }
  .card-meta {
    margin-top: 10px;
    padding-top: 12px;
    border-top: 1px solid #F1F5F9;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .price-guide {
    font-size: 12.5px;
    font-weight: 700;
    color: #D4AC0D;
  }
  .btn-preview {
    background: #F1F5F9;
    color: #334155;
    padding: 6px 12px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.2s;
  }
  .btn-preview:hover {
    background: var(--primary-red);
    color: #FFFFFF;
  }

  .no-results {
    grid-column: 1 / -1;
    text-align: center;
    padding: 50px 20px;
    color: #94A3B8;
  }
</style>
@endpush

@section('content')

<!-- DIRECTORY HEADER -->
<div class="directory-header">
  <div class="header-info">
    <h2>All 27 Active Gifting Collections &amp; Catalogs</h2>
    <p>Browse, preview live client storefronts, and inspect catalog pricing slabs.</p>
  </div>
  <div class="search-wrap">
    <i data-lucide="search" class="search-icon" style="width: 16px; height: 16px;"></i>
    <input type="text" id="collectionSearch" class="search-input" placeholder="Search collection or tag..." onkeyup="filterCollections()">
  </div>
</div>

<!-- COLLECTIONS GRID -->
<div class="collections-grid" id="collectionsGrid">
  @foreach ($collections as $col)
    <div class="collection-card" data-name="{{ strtolower($col['name']) }}" data-type="{{ strtolower($col['type']) }}">
      <div class="card-top">
        <div class="cat-icon-box">
          <i data-lucide="{{ $col['icon'] }}" style="width: 22px; height: 22px;"></i>
        </div>
        <div>
          <h3 class="cat-title">{{ $col['name'] }}</h3>
          <span class="cat-tag">{{ $col['type'] }}</span>
        </div>
      </div>
      <div class="card-meta">
        <div class="price-guide">{{ $col['price'] }}</div>
        <div style="display: flex; gap: 6px; align-items: center;">
          @if($col['route'] === '/diaries')
            <a href="{{ route('admin.diaries.index') }}" class="btn-preview" style="background: #2563EB; color: #fff;">
              <i data-lucide="settings" style="width: 12px; height: 12px;"></i>
              <span>Manage</span>
            </a>
          @elseif($col['route'] === '/keychains')
            <a href="{{ route('admin.keychains.index') }}" class="btn-preview" style="background: #16A085; color: #fff;">
              <i data-lucide="settings" style="width: 12px; height: 12px;"></i>
              <span>Manage</span>
            </a>
          @elseif($col['route'] === '/card-holders')
            <a href="{{ route('admin.card-holders.index') }}" class="btn-preview" style="background: #B7950B; color: #fff;">
              <i data-lucide="settings" style="width: 12px; height: 12px;"></i>
              <span>Manage</span>
            </a>
          @endif
          <a href="{{ url($col['route']) }}" target="_blank" class="btn-preview">
            <span>Live Store</span>
            <i data-lucide="external-link" style="width: 12px; height: 12px;"></i>
          </a>
        </div>
      </div>
    </div>
  @endforeach
</div>

<div id="noResults" class="no-results" style="display: none;">
  <i data-lucide="folder-search" style="width: 42px; height: 42px; margin-bottom: 10px;"></i>
  <p style="font-size: 14px;">No matching collections found.</p>
</div>

@push('scripts')
<script>
  function filterCollections() {
    const input = document.getElementById('collectionSearch').value.toLowerCase();
    const cards = document.querySelectorAll('.collection-card');
    let visibleCount = 0;

    cards.forEach(card => {
      const name = card.getAttribute('data-name');
      const type = card.getAttribute('data-type');
      if (name.includes(input) || type.includes(input)) {
        card.style.display = 'flex';
        visibleCount++;
      } else {
        card.style.display = 'none';
      }
    });

    const noResults = document.getElementById('noResults');
    if (visibleCount === 0) {
      noResults.style.display = 'block';
    } else {
      noResults.style.display = 'none';
    }
  }
</script>
@endpush

@endsection
