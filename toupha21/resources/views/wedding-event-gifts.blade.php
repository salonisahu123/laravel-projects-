@extends('layouts.app')

@section('title', 'Exquisite Wedding & Event Gifts | Taupha Boutique')
@section('meta_description', 'Handcrafted wedding shagun boxes, premium return gifts, bridesmaid gift sets & festive hampers by Taupha.')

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
<!-- Wedding & Events Page Content -->
<!-- HERO BANNER SECTION (Full Width) -->
<section class="collection-hero-fnp" style="padding: 0; background: #FDEDEC;">
  <div class="hero-fnp-grid" style="background-color: #FDEDEC; border-radius: 0; box-shadow: none; height: 320px; min-height: 320px; display: grid; grid-template-columns: 1fr 1fr; align-items: center;">
    <div class="hero-fnp-left" style="background-color: #FDEDEC; height: 100%; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 15px;">
      <img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=1200&auto=format&fit=crop" alt="Premium Wedding Gifts" style="width: 100%; height: 100%; object-fit: contain;">
    </div>
    <div class="hero-fnp-right" style="background-color: #FDEDEC; padding: 30px 40px; display: flex; flex-direction: column; justify-content: center; background-image: url(&quot;data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><path d='M20 0 L22 18 L40 20 L22 22 L20 40 L18 22 L0 20 L18 18 Z' fill='rgba%28176,58,46,0.06%29'/></svg>&quot;); background-repeat: repeat; background-size: 40px 40px;">
      <h1 style="font-family: var(--font-serif); font-size: 32px; color: #B03A2E; line-height: 1.15; margin-bottom: 8px; font-weight: 600;">Exquisite Celebrations<br>Crafted For Memories</h1>
      <p style="font-family: var(--font-sans); font-size: 13.5px; color: #333; margin-bottom: 18px; line-height: 1.5; font-weight: 500;">Handcrafted wedding shagun boxes, premium return gifts, bridesmaid gift sets &amp; festive hampers</p>
      <button class="btn-fnp-enquire" onclick="openCorporateInquiry('Bulk Wedding & Event Gifts', 'https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=1200&auto=format&fit=crop', 'Custom premium bulk wedding return gifts, customized shagun boxes and event hampers.')" style="background: #B03A2E; color: #fff; font-size: 13px; font-weight: 600; padding: 10px 28px; border-radius: 25px; align-self: flex-start; box-shadow: 0 4px 15px rgba(176, 58, 46, 0.3); border: none; cursor: pointer; transition: all 0.3s ease;">Enquire Now</button>
    </div>
  </div>
</section>

<!-- SECTION 1: WEDDING SHAGUN BOXES -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Wedding Shagun Boxes</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wedding%20Boxes'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=300&auto=format&fit=crop" alt="Velvet Shagun Coin Box" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Velvet Shagun Coin Box</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wedding%20Boxes'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=300&auto=format&fit=crop" alt="Gold-foil Greeting Box" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Gold-foil Greeting Box</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wedding%20Boxes'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=300&auto=format&fit=crop" alt="Brocade Dry Fruit Potli Box" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Brocade Dry Fruit Potli</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wedding%20Boxes'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=300&auto=format&fit=crop" alt="Handcrafted Lacquer Sweet Box" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Lacquer Sweet Box</h4>
    </div>
  </div>
</section>

<!-- SECTION 2: RETURN GIFTS & FAVORS -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Return Gifts &amp; Favors</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Return%20Gifts'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Customized Brass Diya Stand" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Custom Brass Diya Stand</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Return%20Gifts'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Meenakari Platter Gift Set" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Meenakari Platter Set</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Return%20Gifts'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Marble Ganesh Idol Plate" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Marble Ganesh Plate</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Return%20Gifts'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=300&auto=format&fit=crop" alt="Silver-Plated Bowl Set" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Silver-Plated Bowl Set</h4>
    </div>
  </div>
</section>

<!-- SECTION 3: BRIDESMAID & GROOM SETS -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Bridesmaid &amp; Groom Sets</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wedding%20Hampers'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1515377905703-c4788e51af15?q=80&w=300&auto=format&fit=crop" alt="Satin Robe & Pouch Gift Box" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Satin Robe &amp; Pouch Box</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wedding%20Hampers'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1515377905703-c4788e51af15?q=80&w=300&auto=format&fit=crop" alt="Groom Grooming Kit Box" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Groom Grooming Kit</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wedding%20Hampers'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1515377905703-c4788e51af15?q=80&w=300&auto=format&fit=crop" alt="Rose Quartz Spa Hamper" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Rose Quartz Spa Hamper</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wedding%20Hampers'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1515377905703-c4788e51af15?q=80&w=300&auto=format&fit=crop" alt="Custom Embroidered Tote Set" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Embroidered Tote Set</h4>
    </div>
  </div>
</section>

<!-- SECTION 4: FESTIVE & POOJA ACCESSORIES -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Festive &amp; Pooja Accessories</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Festive%20Gifts'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=300&auto=format&fit=crop" alt="Designer Toran & Diya Set" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Designer Toran &amp; Diya</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Festive%20Gifts'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=300&auto=format&fit=crop" alt="Pooja Thali Gift Set" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Pooja Thali Set</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Festive%20Gifts'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=300&auto=format&fit=crop" alt="Saffron & Honey Premium Pack" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Saffron &amp; Honey Combo</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Festive%20Gifts'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=300&auto=format&fit=crop" alt="Incense & Wax Candle Combo" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Incense &amp; Candle Set</h4>
    </div>
  </div>
</section>

<!-- SECTION 5: BESPOKE LUXURY WEDDING HAMPERS -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Bespoke Luxury Wedding Hampers</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 20px;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Bespoke%20Hampers'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=300&auto=format&fit=crop" alt="Royal Ivory Decor Tray Box" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Royal Ivory Decor Tray</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Bespoke%20Hampers'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=300&auto=format&fit=crop" alt="Sweet Truffle Celebration Chest" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Sweet Celebration Chest</h4>
    </div>
    <div class="fnp-category-card" onclick="openCorporateInquiry('Majestic Gold Lattice Gift Hamper', 'https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=300&auto=format&fit=crop', 'Exquisite metal gold lattice basket hamper with velvet handles, carrying rich chocolates, dates, saffron and brass items.')" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=300&auto=format&fit=crop" alt="Majestic Gold Lattice Gift Hamper" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Majestic Gold Lattice Hamper</h4>
    </div>
    <div class="fnp-category-card" onclick="openCorporateInquiry('Custom Monogrammed Wooden Box', 'https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=300&auto=format&fit=crop', 'Solid pine wood presentation hamper box custom monogrammed and engraved with bride & groom initials, holding premium return gifts.')" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=300&auto=format&fit=crop" alt="Custom Monogrammed Wooden Box" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Monogrammed Wedding Box</h4>
    </div>
  </div>
</section>
@endsection
