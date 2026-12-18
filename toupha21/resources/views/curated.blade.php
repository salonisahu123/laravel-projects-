@extends('layouts.app')

@section('title', 'Our Curated Hampers | Taupha Luxury Gifting')
@section('meta_description', 'Explore our curated luxury hampers, personalized diaries, bespoke keychains, and executive card holders.')

@section('content')
<!-- Curated Hampers Catalog Page Content -->
<main>
  <section class="section-padding">
    <div class="container">
      <div class="catalog-header">
        <div>
          <span class="section-subtitle">Exquisite Creations</span>
          <h2 class="section-title" style="margin-bottom: 0;">Our Curated Hampers</h2>
        </div>
        <!-- Sorting dropdown -->
        <div class="catalog-sort">
          <select id="priceSortSelect">
            <option value="default">Sort: Recommended</option>
            <option value="low-high">Price: Low to High</option>
            <option value="high-low">Price: High to Low</option>
          </select>
        </div>
      </div>

      <!-- Filter tabs -->
      <div class="catalog-filter-bar" style="border-bottom: 1px solid #ebdcb8; padding-bottom: 20px; margin-bottom: 30px;">
        <div class="catalog-tabs" id="catalogCategoryTabs">
          <button class="tab-btn active" data-category="All">All 3 Signature Products</button>
          <button class="tab-btn" data-category="Diaries">Diaries &amp; Planners</button>
          <button class="tab-btn" data-category="Keychains">Keychains</button>
          <button class="tab-btn" data-category="Card Holders">Card Holders</button>
          <button class="tab-btn" data-category="3-in-1 Combos">3-in-1 Combo Sets</button>
        </div>
      </div>

      <!-- Hampers catalog grid -->
      <div class="products-grid" id="catalogProductsGrid" style="margin-top: 40px;">
        <!-- Populated via Javascript -->
      </div>
    </div>
  </section>
</main>
@endsection
