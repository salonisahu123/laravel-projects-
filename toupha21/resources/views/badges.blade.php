@extends('layouts.app')

@section('title', 'Premium Customized Badges & Pins | Taupha Boutique')
@section('meta_description', 'Custom metallic name badges, button pins, magnetic badges, lapel pins and executive event IDs personalized with your corporate logo.')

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
<!-- Badges Page Content -->
<!-- HERO BANNER SECTION (Full Width) -->
<section class="collection-hero-fnp" style="padding: 0; background: #EAECEE;">
  <div class="hero-fnp-grid" style="background-color: #EAECEE; border-radius: 0; box-shadow: none; height: 320px; min-height: 320px; display: grid; grid-template-columns: 1fr 1fr; align-items: center;">
    <div class="hero-fnp-left" style="background-color: #EAECEE; height: 100%; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 15px;">
      <img src="https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=1200&auto=format&fit=crop" alt="Premium Badges &amp; Pins" style="width: 100%; height: 100%; object-fit: contain;">
    </div>
    <div class="hero-fnp-right" style="background-color: #EAECEE; padding: 30px 40px; display: flex; flex-direction: column; justify-content: center; background-image: url(&quot;data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><path d='M20 0 L22 18 L40 20 L22 22 L20 40 L18 22 L0 20 L18 18 Z' fill='rgba%2844,62,80,0.06%29'/></svg>&quot;); background-repeat: repeat; background-size: 40px 40px;">
      <h1 style="font-family: var(--font-serif); font-size: 32px; color: #2C3E50; line-height: 1.15; margin-bottom: 8px; font-weight: 600;">Distinguished Identity<br>for Your Team</h1>
      <p style="font-family: var(--font-sans); font-size: 13.5px; color: #333; margin-bottom: 18px; line-height: 1.5; font-weight: 500;">Premium metallic name badges, custom button pins, magnetic badges &amp; lapel pins</p>
      <button class="btn-fnp-enquire" onclick="openCorporateInquiry('Bulk Corporate Badges', 'https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=1200&auto=format&fit=crop', 'Custom corporate bulk badges, magnetic name tags and lapel pins personalized with your logo.')" style="background: #2C3E50; color: #fff; font-size: 13px; font-weight: 600; padding: 10px 28px; border-radius: 25px; align-self: flex-start; box-shadow: 0 4px 15px rgba(44, 62, 80, 0.3); border: none; cursor: pointer; transition: all 0.3s ease;">Enquire Now</button>
    </div>
  </div>
</section>

<!-- SECTION 1: CORPORATE NAME BADGES -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Corporate Name Badges</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Corporate%20Badges'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=300&auto=format&fit=crop" alt="Magnetic Brushed Gold Name Badge" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Brushed Gold Magnetic Badge</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Corporate%20Badges'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=300&auto=format&fit=crop" alt="Brushed Silver Pin Name Badge" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Brushed Silver Pin Badge</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Corporate%20Badges'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=300&auto=format&fit=crop" alt="Engraved Wooden Name Badge" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Engraved Wooden Badge</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Corporate%20Badges'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=300&auto=format&fit=crop" alt="Clear Acrylic Name Badge" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Clear Acrylic Badge</h4>
    </div>
  </div>
</section>

<!-- SECTION 2: CUSTOM BUTTON BADGES -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Custom Button Badges</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Button%20Badges'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=300&auto=format&fit=crop" alt="Glossy Custom Button Pin" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Glossy Button Pin</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Button%20Badges'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=300&auto=format&fit=crop" alt="Matte Finish Corporate Button Badge" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Matte Button Badge</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Button%20Badges'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=300&auto=format&fit=crop" alt="Promotional Bulk Button Pins" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Promotional Button Pins</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Button%20Badges'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=300&auto=format&fit=crop" alt="Holographic Special Event Pin" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Holographic Event Pin</h4>
    </div>
  </div>
</section>

<!-- SECTION 3: PREMIUM LAPEL PINS -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Premium Lapel Pins</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Lapel%20Pins'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=300&auto=format&fit=crop" alt="Custom Die-struck Enamel Lapel Pin" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Enamel Lapel Pin</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Lapel%20Pins'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=300&auto=format&fit=crop" alt="Gold-plated Corporate Logo Pin" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Gold-plated Logo Pin</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Lapel%20Pins'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=300&auto=format&fit=crop" alt="3D Molded Brass Lapel Pin" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">3D Molded Brass Pin</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Lapel%20Pins'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=300&auto=format&fit=crop" alt="Silver Star Achievement Pin" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Silver Star Achievement Pin</h4>
    </div>
  </div>
</section>

<!-- SECTION 4: EVENT & EXHIBITION BADGES -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Event &amp; Exhibition Badges</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Event%20Badges'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=300&auto=format&fit=crop" alt="Large Plastic ID Badge Holder" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Plastic ID Badge Holder</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Event%20Badges'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=300&auto=format&fit=crop" alt="Eco-friendly Cardboard Badge" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Eco Cardboard Badge</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Event%20Badges'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=300&auto=format&fit=crop" alt="VIP Gold Foil Event Pass" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">VIP Gold Foil Event Pass</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Event%20Badges'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=300&auto=format&fit=crop" alt="Printed Lanyard with Holder Set" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Lanyard &amp; Holder Set</h4>
    </div>
  </div>
</section>

<!-- SECTION 5: SPECIAL CUSTOMIZED BADGES -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px; margin-bottom: 40px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Special Customized Badges</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 20px;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Customized%20Badges'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=300&auto=format&fit=crop" alt="Color Tinted Acrylic Button" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Color Acrylic Button Badge</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Customized%20Badges'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=300&auto=format&fit=crop" alt="Custom Die-Cut Shape Badge" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Custom Die-Cut Badge</h4>
    </div>
    <div class="fnp-category-card" onclick="openCorporateInquiry('Custom Logo Corporate Bulk Badge Set', 'https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=300&auto=format&fit=crop', 'Premium corporate employee identity package. Contains customized magnetic name badge and matching metal lapel pins.')" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=300&auto=format&fit=crop" alt="Custom Logo Corporate Bulk Badge Set" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Corporate Badge Set</h4>
    </div>
    <div class="fnp-category-card" onclick="openCorporateInquiry('Premium Leather Badge Sleeve', 'https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=300&auto=format&fit=crop', 'Luxury full-grain leather ID card holder and badge sleeve with secure slots and neck lanyard.')" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=300&auto=format&fit=crop" alt="Premium Leather Badge Sleeve" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Leather Badge Sleeve</h4>
    </div>
  </div>
</section>
@endsection
