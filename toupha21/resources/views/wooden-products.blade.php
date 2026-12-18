@extends('layouts.app')

@section('title', 'Handcrafted Wooden Products | Taupha Boutique')
@section('meta_description', 'Bespoke wooden organizers, corporate diaries, premium gift boxes & wooden decor by Taupha.')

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
<!-- Wooden Products Page Content -->
<!-- HERO BANNER SECTION (Full Width) -->
<section class="collection-hero-fnp" style="padding: 0; background: #FBEEE6;">
  <div class="hero-fnp-grid" style="background-color: #FBEEE6; border-radius: 0; box-shadow: none; height: 320px; min-height: 320px; display: grid; grid-template-columns: 1fr 1fr; align-items: center;">
    <div class="hero-fnp-left" style="background-color: #FBEEE6; height: 100%; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 15px;">
      <img src="https://images.unsplash.com/photo-1533090161767-e6ffed986c88?q=80&w=1200&auto=format&fit=crop" alt="Handcrafted Wooden Products" style="width: 100%; height: 100%; object-fit: contain;">
    </div>
    <div class="hero-fnp-right" style="background-color: #FBEEE6; padding: 30px 40px; display: flex; flex-direction: column; justify-content: center; background-image: url(&quot;data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><path d='M20 0 L22 18 L40 20 L22 22 L20 40 L18 22 L0 20 L18 18 Z' fill='rgba%28186,74,0,0.06%29'/></svg>&quot;); background-repeat: repeat; background-size: 40px 40px;">
      <h1 style="font-family: var(--font-serif); font-size: 32px; color: #BA4A00; line-height: 1.15; margin-bottom: 8px; font-weight: 600;">Handcrafted Warmth<br>for Your Space</h1>
      <p style="font-family: var(--font-sans); font-size: 13.5px; color: #333; margin-bottom: 18px; line-height: 1.5; font-weight: 500;">Bespoke wooden organizers, corporate diaries, premium gift boxes &amp; wooden decor</p>
      <button class="btn-fnp-enquire" onclick="openCorporateInquiry('Bulk Wooden Products', 'https://images.unsplash.com/photo-1533090161767-e6ffed986c88?q=80&w=1200&auto=format&fit=crop', 'Custom corporate bulk wooden products, organizers, and gift boxes personalized with your logo.')" style="background: #BA4A00; color: #fff; font-size: 13px; font-weight: 600; padding: 10px 28px; border-radius: 25px; align-self: flex-start; box-shadow: 0 4px 15px rgba(186, 74, 0, 0.3); border: none; cursor: pointer; transition: all 0.3s ease;">Enquire Now</button>
    </div>
  </div>
</section>

<!-- SECTION 1: DESKTOP ORGANIZERS -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Desktop Organizers</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wooden%20Organizers'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1517256064527-09c53b2d0bc6?q=80&w=300&auto=format&fit=crop" alt="Engraved Wooden Pen Holder" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Engraved Wooden Pen Holder</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wooden%20Organizers'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1517256064527-09c53b2d0bc6?q=80&w=300&auto=format&fit=crop" alt="Wooden Phone Stand & Dock" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Wooden Phone Stand</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wooden%20Organizers'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1517256064527-09c53b2d0bc6?q=80&w=300&auto=format&fit=crop" alt="Executive Desk Organizer Tray" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Executive Desk Organizer</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wooden%20Organizers'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1517256064527-09c53b2d0bc6?q=80&w=300&auto=format&fit=crop" alt="Wooden Business Card Holder" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Wooden Business Card Holder</h4>
    </div>
  </div>
</section>

<!-- SECTION 2: WOODEN GIFT BOXES & KEEPSAKES -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Wooden Gift Boxes &amp; Keepsakes</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wooden%20Boxes'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=300&auto=format&fit=crop" alt="Premium Pine Wood Gift Box" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Premium Pine Wood Box</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wooden%20Boxes'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=300&auto=format&fit=crop" alt="Engraved Wooden Keepsake Box" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Engraved Wooden Keepsake</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wooden%20Boxes'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=300&auto=format&fit=crop" alt="Wooden Tea Chest Organizer" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Wooden Tea Chest</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wooden%20Boxes'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=300&auto=format&fit=crop" alt="Slide-Top Wooden Box" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Slide-Top Wooden Box</h4>
    </div>
  </div>
</section>

<!-- SECTION 3: KITCHENWARE & SERVEWARE -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Kitchenware &amp; Serveware</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wooden%20Kitchenware'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1533090161767-e6ffed986c88?q=80&w=300&auto=format&fit=crop" alt="Engraved Wooden Chopping Board" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Engraved Chopping Board</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wooden%20Kitchenware'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1533090161767-e6ffed986c88?q=80&w=300&auto=format&fit=crop" alt="Handcrafted Acacia Wood Platter" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Acacia Wood Platter</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wooden%20Kitchenware'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1533090161767-e6ffed986c88?q=80&w=300&auto=format&fit=crop" alt="Wooden Coaster Set of 4" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Wooden Coaster Set</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wooden%20Kitchenware'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1533090161767-e6ffed986c88?q=80&w=300&auto=format&fit=crop" alt="Wooden Salad Bowls & Servers" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Wooden Salad Bowls</h4>
    </div>
  </div>
</section>

<!-- SECTION 4: DIARIES & OFFICE GIFT SETS -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Diaries &amp; Office Gift Sets</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wooden%20Diaries'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=300&auto=format&fit=crop" alt="Wooden Bamboo Notebook & Pen" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Bamboo Notebook &amp; Pen</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wooden%20Diaries'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=300&auto=format&fit=crop" alt="Engraved Birchwood Diary" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Engraved Birchwood Diary</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wooden%20Diaries'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=300&auto=format&fit=crop" alt="Rosewood Clock & Pen Set" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Rosewood Clock &amp; Pen Set</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Wooden%20Diaries'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=300&auto=format&fit=crop" alt="Executive Wooden Folder" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Executive Wooden Folder</h4>
    </div>
  </div>
</section>

<!-- SECTION 5: SPECIAL HANDCRAFTED WOODEN DECOR -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Special Wooden Decor</h2>
  <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 20px;">
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Customized%20Wooden'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1517256064527-09c53b2d0bc6?q=80&w=300&auto=format&fit=crop" alt="Hand-carved Wooden Ganesha Idol" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Hand-carved Ganesha</h4>
    </div>
    <div class="fnp-category-card" onclick="window.location.href='{{ url('/curated') }}?subcat=Customized%20Wooden'" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1517256064527-09c53b2d0bc6?q=80&w=300&auto=format&fit=crop" alt="Wooden Desktop Calendar Block" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Desktop Calendar Block</h4>
    </div>
    <div class="fnp-category-card" onclick="openCorporateInquiry('Custom Laser Engraved Photo Plaque', 'https://images.unsplash.com/photo-1517256064527-09c53b2d0bc6?q=80&w=300&auto=format&fit=crop', 'Premium birchwood photo plaque custom laser engraved with high definition portrait photo and custom wishes.')" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1517256064527-09c53b2d0bc6?q=80&w=300&auto=format&fit=crop" alt="Custom Laser Engraved Photo Plaque" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Laser Engraved Photo Plaque</h4>
    </div>
    <div class="fnp-category-card" onclick="openCorporateInquiry('Handcrafted Antique Tea Box', 'https://images.unsplash.com/photo-1517256064527-09c53b2d0bc6?q=80&w=300&auto=format&fit=crop', 'Exquisite rosewood storage casket with 6 velvet compartments to store premium tea bags or dry fruits.')" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
      <img src="https://images.unsplash.com/photo-1517256064527-09c53b2d0bc6?q=80&w=300&auto=format&fit=crop" alt="Handcrafted Antique Tea Box" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
      <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Antique Tea Box</h4>
    </div>
  </div>
</section>
@endsection
