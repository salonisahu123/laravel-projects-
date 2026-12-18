@extends('layouts.app')

@section('title', 'Personalized Bottles & Tumblers | Taupha Boutique')
@section('meta_description', 'Premium insulated flasks, travel tumblers, corporate mugs & custom bottles personalized with your logo by Taupha.')

@push('styles')
<style>
  @media (max-width: 992px) {
    .fnp-category-grid {
      grid-template-columns: repeat(2, 1fr) !important;
    }
  }
  @media (max-width: 576px) {
    .fnp-category-grid {
      grid-template-columns: 1fr !important;
    }
  }
</style>
@endpush

@section('content')
<!-- Bottles & Tumblers Page Content -->
<!-- HERO BANNER SECTION (Full Width) -->
<section class="collection-hero-fnp" style="padding: 0; background: #EBF5FB;">
  <div class="hero-fnp-grid" style="background-color: #EBF5FB; border-radius: 0; box-shadow: none; height: 320px; min-height: 320px; display: grid; grid-template-columns: 1fr 1fr; align-items: center;">
    <div class="hero-fnp-left" style="background-color: #EBF5FB; height: 100%; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 15px;">
      <img src="https://images.unsplash.com/photo-1602143407151-7111542de6e8?q=80&w=1200&auto=format&fit=crop" alt="Premium Bottles &amp; Tumblers" style="width: 100%; height: 100%; object-fit: contain;">
    </div>
    <div class="hero-fnp-right" style="background-color: #EBF5FB; padding: 30px 40px; display: flex; flex-direction: column; justify-content: center; background-image: url(&quot;data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><path d='M20 0 L22 18 L40 20 L22 22 L20 40 L18 22 L0 20 L18 18 Z' fill='rgba%2831,97,141,0.06%29'/></svg>&quot;); background-repeat: repeat; background-size: 40px 40px;">
      <h1 style="font-family: var(--font-serif); font-size: 32px; color: #1F618D; line-height: 1.15; margin-bottom: 8px; font-weight: 600;">Sleek Hydration<br>for Every Brand</h1>
      <p style="font-family: var(--font-sans); font-size: 13.5px; color: #333; margin-bottom: 18px; line-height: 1.5; font-weight: 500;">Premium insulated flasks, travel tumblers, corporate mugs &amp; custom bottles</p>
      <button class="btn-fnp-enquire" onclick="openCorporateInquiry('Bulk Bottles &amp; Tumblers', 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?q=80&w=1200&auto=format&fit=crop', 'Custom corporate bulk bottles and vacuum tumblers personalized with your logo. Perfect for onboarding, events, and eco-friendly giveaways.')" style="background: #1F618D; color: #fff; font-size: 13px; font-weight: 600; padding: 10px 28px; border-radius: 25px; align-self: flex-start; box-shadow: 0 4px 15px rgba(31, 97, 141, 0.3); border: none; cursor: pointer; transition: all 0.3s ease;">Enquire Now</button>
    </div>
  </div>
</section>

<!-- SECTION 1: INSULATED FLASKS -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Insulated Flasks</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Insulated%20Flasks'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1602143407151-7111542de6e8?q=80&w=300&auto=format&fit=crop" alt="Aero-Flask Smart Tumbler" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Aero-Flask Smart Tumbler</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Insulated%20Flasks'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1602143407151-7111542de6e8?q=80&w=300&auto=format&fit=crop" alt="Titan Matte Black Bottle" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Titan Matte Black Bottle</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Insulated%20Flasks'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1602143407151-7111542de6e8?q=80&w=300&auto=format&fit=crop" alt="Wooden-Texture Insulated Flask" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Wooden-Texture Flask</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Insulated%20Flasks'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1602143407151-7111542de6e8?q=80&w=300&auto=format&fit=crop" alt="Slim Copper Vacuum Bottle" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Slim Copper Vacuum Bottle</h4>
    </div>
  </div>
</section>

<!-- SECTION 2: TRAVEL TUMBLERS & MUGS -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Travel Tumblers &amp; Mugs</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Travel%20Tumblers'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?q=80&w=300&auto=format&fit=crop" alt="Stainless Steel Travel Mug" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Stainless Steel Travel Mug</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Travel%20Tumblers'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?q=80&w=300&auto=format&fit=crop" alt="Ceramic Coffee Mug" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Ceramic Coffee Mug</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Travel%20Tumblers'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?q=80&w=300&auto=format&fit=crop" alt="Double-walled Glass Tumbler" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Double-walled Glass Tumbler</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Travel%20Tumblers'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?q=80&w=300&auto=format&fit=crop" alt="Eco Bamboo Fiber Mug" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Eco Bamboo Fiber Mug</h4>
    </div>
  </div>
</section>

<!-- SECTION 3: OFFICE & SPORTS BOTTLES -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Office &amp; Sports Bottles</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Office%20Bottles'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1602143407151-7111542de6e8?q=80&w=300&auto=format&fit=crop" alt="Active Sports Flask" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Active Sports Flask</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Office%20Bottles'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1602143407151-7111542de6e8?q=80&w=300&auto=format&fit=crop" alt="Borosilicate Glass Bottle" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Borosilicate Glass Bottle</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Office%20Bottles'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1602143407151-7111542de6e8?q=80&w=300&auto=format&fit=crop" alt="Infuser Water Bottle" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Infuser Water Bottle</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Office%20Bottles'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1602143407151-7111542de6e8?q=80&w=300&auto=format&fit=crop" alt="Aluminium Promotional Bottle" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Aluminium Sipper Bottle</h4>
    </div>
  </div>
</section>

<!-- SECTION 4: CORPORATE GIFT SETS -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Corporate Gift Sets</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Gift%20Sets'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=300&auto=format&fit=crop" alt="Flask and Pen Gift Set" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Flask and Pen Gift Set</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Gift%20Sets'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=300&auto=format&fit=crop" alt="Mug and Diary Gift Hamper" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Mug and Diary Gift Hamper</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Gift%20Sets'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=300&auto=format&fit=crop" alt="Tea Infuser Gift Box" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Tea Infuser Gift Box</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Gift%20Sets'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=300&auto=format&fit=crop" alt="Elite Executive Bottle Set" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Elite Executive Bottle Set</h4>
    </div>
  </div>
</section>

<!-- SECTION 5: SPECIAL CUSTOMIZED DRINKWARE -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px; margin-bottom: 40px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Special Customized Drinkware</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 20px;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Customized%20Drinkware'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1602143407151-7111542de6e8?q=80&w=300&auto=format&fit=crop" alt="Temperature Display Mug" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Temperature Display Mug</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Customized%20Drinkware'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1602143407151-7111542de6e8?q=80&w=300&auto=format&fit=crop" alt="Color Changing Magic Mug" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Color Changing Magic Mug</h4>
    </div>
    <div class="fnp-category-card" onclick="openCorporateInquiry('Custom Laser Engraved Tumbler', 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?q=80&w=300&auto=format&fit=crop', 'Premium stainless steel insulated tumbler custom laser engraved with your name or corporate logo. Permanent scratch-proof finish.')" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1602143407151-7111542de6e8?q=80&w=300&auto=format&fit=crop" alt="Custom Laser Engraved Tumbler" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Laser Engraved Tumbler</h4>
    </div>
    <div class="fnp-category-card" onclick="openCorporateInquiry('Custom Printed Sipper Bottle', 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?q=80&w=300&auto=format&fit=crop', 'Premium leak-proof metal sipper bottle customized with full color prints and brand graphics for events.')" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1602143407151-7111542de6e8?q=80&w=300&auto=format&fit=crop" alt="Custom Printed Sipper Bottle" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Custom Printed Sipper</h4>
    </div>
  </div>
</section>
@endsection
