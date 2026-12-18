@extends('layouts.app')

@section('title', 'Celebrity Hampers | Taupha Premium Gifts')
@section('meta_description', 'Luxury curated trunks designed by celebrity designers, gourmet chocolate hampers, and VIP corporate gifts by Taupha.')

@section('content')
<!-- FNP SPLIT HERO BANNER SECTION WITH THEMATIC BACKGROUNDS & PATTERNS -->
<section class="collection-hero-fnp">
  <div class="container">
    <div class="hero-fnp-grid" style="background-color: #F9EBEA;">
      <div class="hero-fnp-left" style="background-color: #F9EBEA;">
        <img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=1200&auto=format&fit=crop" alt="Designer Celebrity Collections">
      </div>
      <div class="hero-fnp-right" style="background-color: #F9EBEA;">
        <h1>Designer Celebrity Collections</h1>
        <p>Luxury curated trunks designed by Masaba Gupta, Anamika Khanna, and more.</p>
        <button class="btn-fnp-enquire" onclick="document.getElementById('catalogProductsGrid').scrollIntoView({behavior: 'smooth'})">Enquire Now</button>
      </div>
    </div>
  </div>
</section>

<!-- PROMOTIONAL CURATED SUB-CATEGORIES SECTION -->
<section class="container">
  <h2 class="fnp-section-title">Celebrity Hampers Corporate Gifts</h2>
  
  <div class="fnp-category-grid">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Chocolate'" style="cursor: pointer;">
      <img src="https://images.unsplash.com/photo-1549007994-cb92cafea59b?q=80&w=300&auto=format&fit=crop" alt="Chocolate">
      <h4>Chocolate</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Snacks'" style="cursor: pointer;">
      <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?q=80&w=300&auto=format&fit=crop" alt="Snacks">
      <h4>Snacks</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Sweets'" style="cursor: pointer;">
      <img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=300&auto=format&fit=crop" alt="Sweets">
      <h4>Sweets</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Dry%20Cake'" style="cursor: pointer;">
      <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?q=80&w=300&auto=format&fit=crop" alt="Dry Cake">
      <h4>Dry Cake</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Beverages'" style="cursor: pointer;">
      <img src="https://images.unsplash.com/photo-1511381939415-e44015466834?q=80&w=300&auto=format&fit=crop" alt="Beverages">
      <h4>Beverages</h4>
    </div>
  </div>
</section>

<!-- DYNAMIC PRODUCTS CATALOG SECTION -->
<section class="section-padding" style="background: #faf8f5; border-top: 1px solid #ebdcb8; margin-top: 30px;">
  <div class="container">
    <div class="products-grid" id="catalogProductsGrid">
      <!-- Populated via Javascript -->
    </div>
  </div>
</section>
@endsection
