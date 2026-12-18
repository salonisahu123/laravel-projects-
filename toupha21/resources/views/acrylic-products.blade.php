@extends('layouts.app')

@section('title', 'Premium Acrylic Products | Taupha Boutique')
@section('meta_description', 'Custom acrylic organizers, crystal trophies, plaques, display stands & bespoke acrylic corporate gifting designs by Taupha.')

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
<!-- Acrylic Products Page Content -->
<!-- HERO BANNER SECTION (Full Width) -->
<section class="collection-hero-fnp" style="padding: 0; background: #F5EEF8;">
  <div class="hero-fnp-grid" style="background-color: #F5EEF8; border-radius: 0; box-shadow: none; height: 320px; min-height: 320px; display: grid; grid-template-columns: 1fr 1fr; align-items: center;">
    <div class="hero-fnp-left" style="background-color: #F5EEF8; height: 100%; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 15px;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=1200&auto=format&fit=crop" alt="Premium Acrylic Products" style="width: 100%; height: 100%; object-fit: contain;">
    </div>
    <div class="hero-fnp-right" style="background-color: #F5EEF8; padding: 30px 40px; display: flex; flex-direction: column; justify-content: center; background-image: url(&quot;data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><path d='M20 0 L22 18 L40 20 L22 22 L20 40 L18 22 L0 20 L18 18 Z' fill='rgba%28142,68,173,0.06%29'/></svg>&quot;); background-repeat: repeat; background-size: 40px 40px;">
      <h1 style="font-family: var(--font-serif); font-size: 32px; color: #8E44AD; line-height: 1.15; margin-bottom: 8px; font-weight: 600;">Crystal-Clear Artistry<br>for Every Desk</h1>
      <p style="font-family: var(--font-sans); font-size: 13.5px; color: #333; margin-bottom: 18px; line-height: 1.5; font-weight: 500;">Custom acrylic organizers, trophies, plaques, display stands &amp; bespoke designs</p>
      <button class="btn-fnp-enquire" onclick="openCorporateInquiry('Bulk Acrylic Products', 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=1200&auto=format&fit=crop', 'Custom corporate bulk acrylic products, crystal trophies, and desktop organizers personalized with your logo.')" style="background: #8E44AD; color: #fff; font-size: 13px; font-weight: 600; padding: 10px 28px; border-radius: 25px; align-self: flex-start; box-shadow: 0 4px 15px rgba(142, 68, 173, 0.3); border: none; cursor: pointer; transition: all 0.3s ease;">Enquire Now</button>
    </div>
  </div>
</section>

<!-- SECTION 1: DESKTOP ORGANIZERS -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Desktop Organizers</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Acrylic%20Organizers'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Crystal-Clear Acrylic Desktop Organizer" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Crystal-Clear Organizer</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Acrylic%20Organizers'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Divided Pen &amp; Notepad Holder" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Divided Pen &amp; Memo Holder</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Acrylic%20Organizers'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Premium File Divider &amp; Document Tray" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">File &amp; Document Tray</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Acrylic%20Organizers'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Stackable Acrylic Storage Box" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Stackable Storage Box</h4>
    </div>
  </div>
</section>

<!-- SECTION 2: TROPHIES & RECOGNITION AWARDS -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Trophies &amp; Recognition Awards</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Acrylic%20Trophies'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Golden Lattice Acrylic Trophy" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Golden Lattice Trophy</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Acrylic%20Trophies'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Clear Star Recognition Plaque" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Clear Star Plaque</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Acrylic%20Trophies'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Custom Logo Corporate Award" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Custom Logo Corporate Award</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Acrylic%20Trophies'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Abstract Modern Acrylic Trophy" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Abstract Modern Trophy</h4>
    </div>
  </div>
</section>

<!-- SECTION 3: SIGNAGE & DISPLAY BLOCKS -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Signage &amp; Display Blocks</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Acrylic%20Display'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Desk Name Plates &amp; Holders" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Desk Name Plates</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Acrylic%20Display'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Clear Acrylic Photo Frames" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Clear Acrylic Photo Frames</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Acrylic%20Display'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Menu &amp; Signage Display Stand" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Menu &amp; Signage Stand</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Acrylic%20Display'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Countertop Brochure Stand" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Countertop Brochure Stand</h4>
    </div>
  </div>
</section>

<!-- SECTION 4: PREMIUM CORPORATE GIFTS -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Premium Corporate Gifts</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Acrylic%20Gifts'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Calendar &amp; Memo Stand Combo" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Calendar &amp; Memo Stand</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Acrylic%20Gifts'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Custom Branded Coaster Set" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Custom Coaster Set</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Acrylic%20Gifts'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="LED Lighted Acrylic Display" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">LED Lighted Acrylic Display</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Acrylic%20Gifts'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Paperweight &amp; Clock Cube" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Paperweight &amp; Clock Cube</h4>
    </div>
  </div>
</section>

<!-- SECTION 5: SPECIAL CUSTOMIZED ACRYLICS -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px; margin-bottom: 40px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Special Customized Acrylics</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 20px;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Customized%20Acrylic'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Laser Cut Custom Shape Board" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Laser Cut Custom Shape</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Customized%20Acrylic'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Color Tinted Acrylic Showcase" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Color Tinted Showcase</h4>
    </div>
    <div class="fnp-category-card" onclick="openCorporateInquiry('Premium Wedding Welcome Sign', 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop', 'Elegant transparent or frosted acrylic wedding welcome board with gold foil calligraphy customization.')" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Premium Wedding Welcome Sign" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Wedding Welcome Sign</h4>
    </div>
    <div class="fnp-category-card" onclick="openCorporateInquiry('Wall Mounted Acrylic Display', 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop', 'Heavy-duty clear wall-mounted document holder, photo print panel, or certificate display frame with stainless steel spacers.')" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Wall Mounted Acrylic Display" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Wall Mounted Display</h4>
    </div>
  </div>
</section>
@endsection
