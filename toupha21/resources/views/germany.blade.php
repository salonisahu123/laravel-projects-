@extends('layouts.app')

@section('title', 'Send Corporate Gifts to Germany | Taupha Corporate Gifts')
@section('meta_description', 'Premium dry fruit platters, luxury caskets, and corporate gifts shipped securely with custom clearance to Germany by Taupha.')

@section('content')
<!-- Send Corporate Gifts to Germany Page Content -->
<!-- FNP SPLIT HERO BANNER SECTION WITH THEMATIC BACKGROUNDS & PATTERNS -->
<section class="collection-hero-fnp">
  <div class="container">
    <div class="hero-fnp-grid" style="background-color: #FFF8EF;">
      <div class="hero-fnp-left" style="background-color: #FFF8EF;">
        <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?q=80&w=1200&auto=format&fit=crop" alt="Send Corporate Gifts to Germany">
      </div>
      <div class="hero-fnp-right" style="background-color: #FFF8EF;">
        <h1>Delivering Warm Greetings to Germany</h1>
        <p>Premium dry fruit platters, luxury caskets, and corporate gifts shipped securely with custom clearance.</p>
        <button class="btn-fnp-enquire" onclick="document.getElementById('catalogProductsGrid').scrollIntoView({behavior: 'smooth'})">Enquire Now</button>
      </div>
    </div>
  </div>
</section>

<!-- PROMOTIONAL CURATED SUB-CATEGORIES SECTION -->
<section class="container">
  <h2 class="fnp-section-title">Send Corporate Gifts to Germany</h2>
  
  <div class="fnp-category-grid">
    <div class="fnp-category-card" onclick="filterBySubcategory('Chocolate')" style="cursor: pointer;">
      <img src="https://images.unsplash.com/photo-1549007994-cb92cafea59b?q=80&w=300&auto=format&fit=crop" alt="Chocolate">
      <h4>Chocolate</h4>
    </div>
    <div class="fnp-category-card" onclick="filterBySubcategory('Snacks')" style="cursor: pointer;">
      <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?q=80&w=300&auto=format&fit=crop" alt="Snacks">
      <h4>Snacks</h4>
    </div>
    <div class="fnp-category-card" onclick="filterBySubcategory('Sweets')" style="cursor: pointer;">
      <img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=300&auto=format&fit=crop" alt="Sweets">
      <h4>Sweets</h4>
    </div>
    <div class="fnp-category-card" onclick="filterBySubcategory('Dry Cake')" style="cursor: pointer;">
      <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?q=80&w=300&auto=format&fit=crop" alt="Dry Cake">
      <h4>Dry Cake</h4>
    </div>
    <div class="fnp-category-card" onclick="filterBySubcategory('Beverages')" style="cursor: pointer;">
      <img src="https://images.unsplash.com/photo-1511381939415-e44015466834?q=80&w=300&auto=format&fit=crop" alt="Beverages">
      <h4>Beverages</h4>
    </div>
  </div>
</section>

<!-- PROMOTIONAL HOME DECOR SUB-CATEGORIES SECTION -->
<section class="container">
  <h2 class="fnp-section-title">Home Furnishing &amp; Decor</h2>
  
  <div class="fnp-category-grid">
    <div class="fnp-category-card" onclick="filterBySubcategory('Home Fragrances')" style="cursor: pointer;">
      <img src="https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?q=80&w=300&auto=format&fit=crop" alt="Home Fragrances">
      <h4>Home Fragrances</h4>
    </div>
    <div class="fnp-category-card" onclick="filterBySubcategory('Candles &amp; Diya')" style="cursor: pointer;">
      <img src="https://images.unsplash.com/photo-1605647540924-852290f6b0d5?q=80&w=300&auto=format&fit=crop" alt="Candles &amp; Diya">
      <h4>Candles &amp; Diya</h4>
    </div>
    <div class="fnp-category-card" onclick="filterBySubcategory('Photo frames')" style="cursor: pointer;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Photo frames">
      <h4>Photo frames</h4>
    </div>
    <div class="fnp-category-card" onclick="filterBySubcategory('Bedsheets &amp; Duvet')" style="cursor: pointer;">
      <img src="https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?q=80&w=300&auto=format&fit=crop" alt="Bedsheets &amp; Duvet">
      <h4>Bedsheets &amp; Duvet</h4>
    </div>
    <div class="fnp-category-card" onclick="filterBySubcategory('Towels &amp; Cushions')" style="cursor: pointer;">
      <img src="https://images.unsplash.com/photo-1540518614846-7eded433c457?q=80&w=300&auto=format&fit=crop" alt="Towels &amp; Cushions">
      <h4>Towels &amp; Cushions</h4>
    </div>
    <div class="fnp-category-card" onclick="filterBySubcategory('Under INR 500')" style="cursor: pointer;">
      <img src="https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=300&auto=format&fit=crop" alt="Under INR 500">
      <h4>Under INR 500</h4>
    </div>
  </div>
</section>

<!-- NEW KITCHENWARE & APPLIANCES SUB-CATEGORIES SECTION -->
<section class="container">
  <h2 class="fnp-section-title">Kitchenware &amp; Appliances</h2>
  
  <div class="fnp-category-grid">
    <div class="fnp-category-card" onclick="filterBySubcategory('Drinkware &amp; Tiffins')" style="cursor: pointer;">
      <img src="https://images.unsplash.com/photo-1602143407151-7111542de6e8?q=80&w=300&auto=format&fit=crop" alt="Drinkware &amp; Tiffins">
      <h4>Drinkware &amp; Tiffins</h4>
    </div>
    <div class="fnp-category-card" onclick="filterBySubcategory('Barware')" style="cursor: pointer;">
      <img src="https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?q=80&w=300&auto=format&fit=crop" alt="Barware">
      <h4>Barware</h4>
    </div>
    <div class="fnp-category-card" onclick="filterBySubcategory('Crockery')" style="cursor: pointer;">
      <img src="https://images.unsplash.com/photo-1610701596007-11502861dcfa?q=80&w=300&auto=format&fit=crop" alt="Crockery">
      <h4>Crockery</h4>
    </div>
    <div class="fnp-category-card" onclick="filterBySubcategory('Coffee Mugs')" style="cursor: pointer;">
      <img src="https://images.unsplash.com/photo-1574158622643-69d34d72650a?q=80&w=300&auto=format&fit=crop" alt="Coffee Mugs">
      <h4>Coffee Mugs</h4>
    </div>
    <div class="fnp-category-card" onclick="filterBySubcategory('Appliances')" style="cursor: pointer;">
      <img src="https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?q=80&w=300&auto=format&fit=crop" alt="Appliances">
      <h4>Appliances</h4>
    </div>
  </div>
</section>

<!-- FNP SPLIT DRY FRUITS & BUDGET SECTION -->
<section class="container" style="margin-top: 50px;">
  <h2 class="fnp-section-title">Dry Fruits</h2>
  
  <div class="fnp-dryfruits-split">
    <div class="fnp-dryfruits-left">
      <img src="https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=600&auto=format&fit=crop" alt="Dry Fruits Showcase">
    </div>
    <div class="fnp-dryfruits-right" style="background-color: #FFF8EF;">
      <div class="fnp-budget-row" onclick="filterBySubcategory('Dry Fruits')" style="cursor: pointer;">
        <i data-lucide="gift" class="gift-icon"></i>
        <span>Under INR 500</span>
        <i data-lucide="chevron-right" class="chevron-icon"></i>
      </div>
      <div class="fnp-budget-row" onclick="filterBySubcategory('Dry Fruits')" style="cursor: pointer;">
        <i data-lucide="gift" class="gift-icon"></i>
        <span>Under INR 1000</span>
        <i data-lucide="chevron-right" class="chevron-icon"></i>
      </div>
      <div class="fnp-budget-row" onclick="filterBySubcategory('Dry Fruits')" style="cursor: pointer;">
        <i data-lucide="gift" class="gift-icon"></i>
        <span>Under INR 2000</span>
        <i data-lucide="chevron-right" class="chevron-icon"></i>
      </div>
      <div class="fnp-budget-row" onclick="filterBySubcategory('Dry Fruits')" style="cursor: pointer;">
        <i data-lucide="gift" class="gift-icon"></i>
        <span>Individual Pack</span>
        <i data-lucide="chevron-right" class="chevron-icon"></i>
      </div>
    </div>
  </div>
</section>

<!-- DYNAMIC PRODUCTS CATALOG SECTION -->
<section class="section-padding" style="background: #faf8f5; border-top: 1px solid #ebdcb8; margin-top: 30px;">
  <div class="container">
    <div class="catalog-header" style="border-bottom: 1px solid #ebdcb8; padding-bottom: 20px; margin-bottom: 30px;">
      <h2 style="font-family: var(--font-serif); font-size: 24px; color: var(--charcoal); margin: 0;">Bespoke Handcrafted Curation Catalog</h2>
    </div>
    <div class="products-grid" id="catalogProductsGrid">
      <!-- Populated via Javascript -->
    </div>
  </div>
</section>
@endsection
