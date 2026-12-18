@extends('layouts.app')

@section('title', 'Premium Customized Diaries & Planners | Taupha Boutique')
@section('meta_description', 'Customized corporate diaries, leather planners, wooden engraved notebooks, and smart powerbank journals with logo debossing by Taupha.')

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
<!-- HERO BANNER SECTION -->
<section class="collection-hero-fnp" style="padding: 0; background: linear-gradient(135deg, #EBF5FB 0%, #F4F6F7 100%);">
  <div class="hero-fnp-grid" style="background: transparent; border-radius: 0; box-shadow: none; min-height: 340px; display: grid; grid-template-columns: 1fr 1.15fr; align-items: center; max-width: 1200px; margin: 0 auto;">
    <div class="hero-fnp-left" style="height: 100%; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 25px;">
      <img src="{{ asset('assets/NOTEBOOKS IMAGE/diary_heather_grey_wood_clasp.png') }}" alt="Premium Customized Diaries &amp; Planners" style="width: 100%; max-height: 290px; object-fit: contain; filter: drop-shadow(0 10px 25px rgba(0,0,0,0.12));">
    </div>
    <div class="hero-fnp-right" style="padding: 35px 30px; display: flex; flex-direction: column; justify-content: center;">
      <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 8px;">
        <span style="background: #2980B9; color: #fff; font-size: 10.5px; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 700; padding: 3px 10px; border-radius: 20px;">100% Factory Direct</span>
        <span style="background: #1B2631; color: var(--accent-gold); font-size: 10.5px; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 700; padding: 3px 10px; border-radius: 20px;">26 Exclusive Real Models</span>
      </div>
      <h1 style="font-family: var(--font-serif); font-size: 32px; color: #1B2631; line-height: 1.2; margin-bottom: 10px; font-weight: 600;">Executive Diaries &amp;<br>Bespoke Planners</h1>
      <p style="font-family: var(--font-sans); font-size: 13.5px; color: #475569; margin-bottom: 20px; line-height: 1.6; max-width: 540px;">Explore our 26 real factory-crafted diary editions featuring laser-engraved real wood clasps, 24K gold filigree buckles, 24K gold gilded edges, ribbed corduroy with charm pendants, velvety suede pen docks, multi-pocket canvas organizers, and geometric tangram grains.</p>
      
      <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
        <button class="btn-fnp-enquire" onclick="openCorporateInquiry('Bulk Corporate Diaries (All 26 Models)', '{{ asset('assets/NOTEBOOKS IMAGE/diary_heather_grey_wood_clasp.png') }}', 'Request bulk corporate quotation and sample for custom debossed diaries.')" style="background: #2980B9; color: #fff; font-size: 13px; font-weight: 600; padding: 11px 28px; border-radius: 25px; box-shadow: 0 4px 15px rgba(41, 128, 185, 0.35); border: none; cursor: pointer; transition: all 0.3s ease;">Request Bulk Quote &amp; Mockup</button>
        <a href="https://wa.me/919340873131?text=Hi%20Taupha%20Team%2C%20I%20want%20to%20enquire%20about%20your%2026%20real%20custom%20diary%20models%20for%20corporate%20gifting." target="_blank" style="display: inline-flex; align-items: center; gap: 6px; background: #25D366; color: #fff; text-decoration: none; padding: 11px 22px; border-radius: 25px; font-size: 13px; font-weight: 600; box-shadow: 0 4px 12px rgba(37, 211, 102, 0.25);">
          <i class="fa-brands fa-whatsapp" style="font-size: 16px;"></i> WhatsApp Instant Quote
        </a>
      </div>
    </div>
  </div>
</section>

<!-- TRUST BADGES BAR -->
<div style="background: #FFFFFF; border-bottom: 1px solid #E2E8F0; padding: 14px 0;">
  <div class="container" style="max-width: 1200px; display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; text-align: center;">
    <div style="display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 12.5px; font-weight: 600; color: #1E293B;">
      <i data-lucide="check-circle" style="color: #27AE60; width: 16px; height: 16px;"></i> 100% In-House Factory Direct
    </div>
    <div style="display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 12.5px; font-weight: 600; color: #1E293B;">
      <i data-lucide="sparkles" style="color: #D4AC0D; width: 16px; height: 16px;"></i> Gold Foil &amp; Laser Wood Deboss
    </div>
    <div style="display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 12.5px; font-weight: 600; color: #1E293B;">
      <i data-lucide="package" style="color: #2980B9; width: 16px; height: 16px;"></i> Low MOQ: 25 Units
    </div>
    <div style="display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 12.5px; font-weight: 600; color: #1E293B;">
      <i data-lucide="clock" style="color: #8E44AD; width: 16px; height: 16px;"></i> 48-Hour Digital Mockup Preview
    </div>
  </div>
</div>

<!-- SECTION 1: THE 26 REAL FACTORY DIRECT DIARY MASTERPIECES -->
<section class="container" style="max-width: 1200px; margin: 40px auto 30px auto; padding: 0 15px;">
  <div style="text-align: center; margin-bottom: 25px;">
    <span style="color: #2980B9; font-size: 12px; text-transform: uppercase; letter-spacing: 2px; font-weight: 700;">Factory Direct Manufacturing Catalog</span>
    <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 30px; margin: 6px 0 10px 0; color: var(--charcoal); font-weight: 600;">26 Signature Real Diary Masterpieces</h2>
    <p style="text-align: center; font-size: 14px; color: #64748B; max-width: 750px; margin: 0 auto;">Each diary is precision-manufactured with premium 80 GSM bleed-resistant paper, Smyth-sewn lay-flat binding, custom branding plates, and signature closures.</p>
  </div>

  <!-- FILTER TABS -->
  <div class="diary-filter-nav">
    <button class="diary-filter-btn active" onclick="filterDiaryGrid('all', this)"><i data-lucide="grid" style="width: 14px; height: 14px;"></i> All Masterpieces ({{ $diaries->count() }})</button>
    <button class="diary-filter-btn" onclick="filterDiaryGrid('wood', this)"><i data-lucide="tree-pine" style="width: 14px; height: 14px;"></i> Wood Clasp Canvas ({{ $diaries->where('category', 'wood')->count() }})</button>
    <button class="diary-filter-btn" onclick="filterDiaryGrid('suede', this)"><i data-lucide="pen-tool" style="width: 14px; height: 14px;"></i> Suede Pen Dock ({{ $diaries->where('category', 'suede')->count() }})</button>
    <button class="diary-filter-btn" onclick="filterDiaryGrid('gold', this)"><i data-lucide="lock" style="width: 14px; height: 14px;"></i> 24K Gold &amp; Gilded ({{ $diaries->where('category', 'gold')->count() }})</button>
    <button class="diary-filter-btn" onclick="filterDiaryGrid('corduroy', this)"><i data-lucide="sparkles" style="width: 14px; height: 14px;"></i> Corduroy Charm ({{ $diaries->where('category', 'corduroy')->count() }})</button>
    <button class="diary-filter-btn" onclick="filterDiaryGrid('geometric', this)"><i data-lucide="layers" style="width: 14px; height: 14px;"></i> Geometric &amp; Origami ({{ $diaries->where('category', 'geometric')->count() }})</button>
    <button class="diary-filter-btn" onclick="filterDiaryGrid('executive', this)"><i data-lucide="briefcase" style="width: 14px; height: 14px;"></i> Executive &amp; Minimal ({{ $diaries->where('category', 'executive')->count() }})</button>
    <button class="diary-filter-btn" onclick="filterDiaryGrid('utility', this)"><i data-lucide="layout" style="width: 14px; height: 14px;"></i> Multi-Pocket &amp; Utility ({{ $diaries->where('category', 'utility')->count() }})</button>
  </div>

  <!-- DYNAMIC PRODUCT LUXURY GRID -->
  <div class="diary-masterpiece-grid" id="diaryGridContainer">
    @forelse($diaries as $diary)
      <div class="diary-luxury-card" data-category="{{ $diary->category }}">
        <div class="diary-img-box">
          @if($diary->badge)
            <span class="diary-badge badge-{{ $diary->category }}">{{ $diary->badge }}</span>
          @endif
          <img src="{{ $diary->image_url }}" alt="{{ $diary->title }}" onerror="this.src='{{ asset('assets/NOTEBOOKS IMAGE/diary_heather_grey_wood_clasp.png') }}'">
        </div>
        <h4 style="font-family: var(--font-serif); font-size: 15px; font-weight: 600; color: #1E293B; margin-bottom: 4px; line-height: 1.3;">{{ $diary->title }}</h4>
        <p style="font-size: 11.5px; color: #64748B; margin-bottom: 8px; line-height: 1.4;">{{ $diary->description }}</p>
        
        @if(!empty($diary->specs_array))
          <div class="diary-specs-list">
            @foreach($diary->specs_array as $spec)
              <span class="diary-spec-tag">{{ $spec }}</span>
            @endforeach
          </div>
        @endif

        <div class="diary-pricing-row">
          <div>
            @if($diary->retail_price)
              <span class="diary-price-retail">₹{{ str_replace('₹', '', $diary->retail_price) }}</span>
            @endif
            @if($diary->original_price)
              <span style="font-size: 11px; text-decoration: line-through; color: #94A3B8; margin-left: 4px;">₹{{ str_replace('₹', '', $diary->original_price) }}</span>
            @endif
          </div>
          @if($diary->bulk_price)
            <span class="diary-price-bulk">Bulk: ₹{{ str_replace(['Bulk: ', '₹'], '', $diary->bulk_price) }}</span>
          @endif
        </div>

        <div class="diary-action-btn-group">
          @php
            $diaryWa = "❖ *NEW INQUIRY - TAUPHA BOUTIQUE*\n"
              . "*Product / Project Details:* " . $diary->title . " (Model #" . $diary->id . ")\n"
              . "*Category:* Executive Diaries & Planners\n"
              . "*Price Slab:* " . ($diary->retail_price ?? 'Corporate Bulk') . "\n"
              . "*Requirement Details:* Hello Taupha Team, I am interested in this diary model. Please share bulk pricing, debossing options, and digital mockup.";
          @endphp
          <button class="diary-btn-enquire" onclick="openCorporateInquiry('{{ addslashes($diary->title) }}', '{{ $diary->image_url }}', '{{ addslashes($diary->inquiry_text ?: ($diary->description ?? '')) }}')">Get Quote</button>
          <a href="https://wa.me/919340873131?text={{ urlencode($diaryWa) }}" target="_blank" class="diary-btn-whatsapp"><i class="fa-brands fa-whatsapp"></i> Chat</a>
        </div>
      </div>
    @empty
      <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px;">
        <i data-lucide="book-x" style="width: 44px; height: 44px; color: #CBD5E1; margin-bottom: 12px;"></i>
        <h3 style="font-size: 16px; color: #475569; margin-bottom: 6px;">No Diaries Found</h3>
        <p style="color: #64748B; font-size: 13.5px;">Please check back soon or contact us directly for custom editions.</p>
      </div>
    @endforelse
  </div>
</section>

<!-- SECTION 2: 6 SIGNATURE MATERIAL FINISHES SPOTLIGHT -->
<section class="container" style="max-width: 1200px; margin: 40px auto; padding: 0 15px;">
  <div style="background: linear-gradient(135deg, #1B2631 0%, #2C3E50 100%); border-radius: 16px; padding: 35px 30px; color: #FFFFFF;">
    <div style="text-align: center; margin-bottom: 30px;">
      <span style="color: var(--accent-gold); font-size: 11px; text-transform: uppercase; letter-spacing: 2px; font-weight: 700;">Material Craftsmanship</span>
      <h3 style="font-family: var(--font-serif); font-size: 26px; color: #FFFFFF; margin: 6px 0;">Signature Factory Cover Finishes</h3>
      <p style="font-size: 13.5px; color: #CBD5E1; max-width: 650px; margin: 0 auto;">Select from distinct tactile cover textures engineered for executive feel, fountain-pen friendliness, and brand prestige.</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px;">
      <div style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.12); border-radius: 10px; padding: 20px;">
        <div style="font-size: 24px; margin-bottom: 10px;">🪵</div>
        <h4 style="font-family: var(--font-serif); font-size: 17px; color: var(--accent-gold); margin-bottom: 6px;">Laser Wood Clasp Canvas</h4>
        <p style="font-size: 12px; color: #CBD5E1; line-height: 1.5; margin: 0;">Heavy woven linen &amp; denim canvas with natural oak and teak wood buckles for crisp laser logo engraving.</p>
      </div>

      <div style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.12); border-radius: 10px; padding: 20px;">
        <div style="font-size: 24px; margin-bottom: 10px;">✨</div>
        <h4 style="font-family: var(--font-serif); font-size: 17px; color: var(--accent-gold); margin-bottom: 6px;">24K Gold Clasp &amp; Gilded Edges</h4>
        <p style="font-size: 12px; color: #CBD5E1; line-height: 1.5; margin: 0;">Plush velvet with gold snap locks and obsidian journals featuring 24K gold foil gilded page edges.</p>
      </div>

      <div style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.12); border-radius: 10px; padding: 20px;">
        <div style="font-size: 24px; margin-bottom: 10px;">✒️</div>
        <h4 style="font-family: var(--font-serif); font-size: 17px; color: var(--accent-gold); margin-bottom: 6px;">Recessed Pen Dock Suede</h4>
        <p style="font-size: 12px; color: #CBD5E1; line-height: 1.5; margin: 0;">Velvety soft nubuck suede with a side CNC-molded pen slot groove that neatly docks executive pens.</p>
      </div>

      <div style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.12); border-radius: 10px; padding: 20px;">
        <div style="font-size: 24px; margin-bottom: 10px;">🧵</div>
        <h4 style="font-family: var(--font-serif); font-size: 17px; color: var(--accent-gold); margin-bottom: 6px;">Ribbed Corduroy &amp; Charm</h4>
        <p style="font-size: 12px; color: #CBD5E1; line-height: 1.5; margin: 0;">Fine-ribbed corduroy fabric hardcover with dual-texture borders and custom metal pendant bookmarks.</p>
      </div>

      <div style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.12); border-radius: 10px; padding: 20px;">
        <div style="font-size: 24px; margin-bottom: 10px;">📐</div>
        <h4 style="font-family: var(--font-serif); font-size: 17px; color: var(--accent-gold); margin-bottom: 6px;">Geometric Diagonal Grain</h4>
        <p style="font-size: 12px; color: #CBD5E1; line-height: 1.5; margin: 0;">Terracotta sienna and matte obsidian dual-texture finishes with precision-embossed diagonal line patterns.</p>
      </div>

      <div style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.12); border-radius: 10px; padding: 20px;">
        <div style="font-size: 24px; margin-bottom: 10px;">💼</div>
        <h4 style="font-family: var(--font-serif); font-size: 17px; color: var(--accent-gold); margin-bottom: 6px;">Dual-Tone &amp; Shimmer PU</h4>
        <p style="font-size: 12px; color: #CBD5E1; line-height: 1.5; margin: 0;">Stitched frame dual-tone leatherette and starlight shimmer textures equipped with magnetic button straps and card sleeves.</p>
      </div>
    </div>
  </div>
</section>

<!-- SECTION 3: THE ANATOMY OF A TAUPHA DIARY -->
<section class="container" style="max-width: 1200px; margin: 40px auto; padding: 0 15px;">
  <div style="text-align: center; margin-bottom: 30px;">
    <span style="color: var(--accent-gold-dark); font-size: 12px; text-transform: uppercase; letter-spacing: 2px; font-weight: 700;">Precision Engineering</span>
    <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 26px; margin: 5px 0 10px 0; color: var(--charcoal); font-weight: 600;">The Anatomy of a Taupha Factory Diary</h2>
    <p style="font-size: 13.5px; color: #64748B; max-width: 650px; margin: 0 auto;">Every detail is engineered for durability, smooth fountain pen writing, and executive branding.</p>
  </div>

  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px;">
    <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 10px; padding: 22px; display: flex; gap: 14px; align-items: flex-start;">
      <div style="background: #EBF5FB; color: #2980B9; width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
        <i data-lucide="file-text" style="width: 20px; height: 20px;"></i>
      </div>
      <div>
        <h4 style="font-size: 15px; font-weight: 600; color: #1E293B; margin-bottom: 4px;">80 GSM Acid-Free Cream Paper</h4>
        <p style="font-size: 12px; color: #64748B; line-height: 1.5; margin: 0;">192 ruled pages with natural eye-friendly tone. Zero ink bleed, feathering, or ghosting with rollerball &amp; fountain pens.</p>
      </div>
    </div>

    <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 10px; padding: 22px; display: flex; gap: 14px; align-items: flex-start;">
      <div style="background: #FEF9E7; color: #D4AC0D; width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
        <i data-lucide="book-open" style="width: 20px; height: 20px;"></i>
      </div>
      <div>
        <h4 style="font-size: 15px; font-weight: 600; color: #1E293B; margin-bottom: 4px;">180° Lay-Flat Thread Binding</h4>
        <p style="font-size: 12px; color: #64748B; line-height: 1.5; margin: 0;">Precision Smyth-sewn book blocks allow the diary to open completely flat on any desk for effortless left &amp; right page writing.</p>
      </div>
    </div>

    <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 10px; padding: 22px; display: flex; gap: 14px; align-items: flex-start;">
      <div style="background: #EAFAF1; color: #27AE60; width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
        <i data-lucide="stamp" style="width: 20px; height: 20px;"></i>
      </div>
      <div>
        <h4 style="font-size: 15px; font-weight: 600; color: #1E293B; margin-bottom: 4px;">Precision Branding &amp; Inserts</h4>
        <p style="font-size: 12px; color: #64748B; line-height: 1.5; margin: 0;">Custom blind debossing, 24K gold/silver foil stamping, laser wood engraving, and customized multi-page corporate color inserts.</p>
      </div>
    </div>

    <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 10px; padding: 22px; display: flex; gap: 14px; align-items: flex-start;">
      <div style="background: #F4ECF7; color: #8E44AD; width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
        <i data-lucide="bookmark" style="width: 20px; height: 20px;"></i>
      </div>
      <div>
        <h4 style="font-size: 15px; font-weight: 600; color: #1E293B; margin-bottom: 4px;">Ribbon Marker &amp; Pockets</h4>
        <p style="font-size: 12px; color: #64748B; line-height: 1.5; margin: 0;">Matching color satin ribbon placeholder and expandable back pocket for cards, receipts, and loose notes.</p>
      </div>
    </div>
  </div>
</section>

<!-- SECTION 4: CORPORATE TIERED WHOLESALE PRICING SLABS -->
<section class="container" style="max-width: 1200px; margin: 40px auto; padding: 0 15px;">
  <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.03);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
      <div>
        <h3 style="font-family: var(--font-serif); font-size: 22px; color: #1E293B; margin-bottom: 4px;">Corporate Wholesale Pricing Slabs</h3>
        <p style="font-size: 13px; color: #64748B; margin: 0;">Transparent factory direct rates based on order volume. Includes company logo branding.</p>
      </div>
      <button class="btn-corporate-capsule" onclick="openCorporateInquiry('Bulk Corporate Slab Order', '{{ asset('assets/NOTEBOOKS IMAGE/diary_heather_grey_wood_clasp.png') }}', 'Inquiring for bulk tiered order with custom debossing.')" style="margin: 0;">Request Custom Slab Quote</button>
    </div>

    <div style="overflow-x: auto;">
      <table style="width: 100%; border-collapse: collapse; font-size: 13px; text-align: left;">
        <thead>
          <tr style="background: #F8FAFC; border-bottom: 2px solid #E2E8F0; color: #475569;">
            <th style="padding: 12px 16px;">Order Quantity</th>
            <th style="padding: 12px 16px;">Canvas Wood Clasp</th>
            <th style="padding: 12px 16px;">Velvet Gold Lock</th>
            <th style="padding: 12px 16px;">Suede Pen Dock</th>
            <th style="padding: 12px 16px;">Executive Leatherette</th>
            <th style="padding: 12px 16px;">Branding Included</th>
          </tr>
        </thead>
        <tbody>
          <tr style="border-bottom: 1px solid #F1F5F9;">
            <td style="padding: 12px 16px; font-weight: 600; color: #1E293B;">25 - 50 Units</td>
            <td style="padding: 12px 16px; color: #2980B9; font-weight: 700;">₹380</td>
            <td style="padding: 12px 16px; color: #D4AC0D; font-weight: 700;">₹420</td>
            <td style="padding: 12px 16px; color: #27AE60; font-weight: 700;">₹395</td>
            <td style="padding: 12px 16px; color: #8E44AD; font-weight: 700;">₹320</td>
            <td style="padding: 12px 16px; color: #64748B;">1-Position Blind Deboss</td>
          </tr>
          <tr style="border-bottom: 1px solid #F1F5F9; background: #FAFBFD;">
            <td style="padding: 12px 16px; font-weight: 600; color: #1E293B;">51 - 200 Units</td>
            <td style="padding: 12px 16px; color: #2980B9; font-weight: 700;">₹349</td>
            <td style="padding: 12px 16px; color: #D4AC0D; font-weight: 700;">₹390</td>
            <td style="padding: 12px 16px; color: #27AE60; font-weight: 700;">₹360</td>
            <td style="padding: 12px 16px; color: #8E44AD; font-weight: 700;">₹280</td>
            <td style="padding: 12px 16px; color: #64748B;">Gold Foil / Laser Etch</td>
          </tr>
          <tr style="border-bottom: 1px solid #F1F5F9;">
            <td style="padding: 12px 16px; font-weight: 600; color: #1E293B;">201 - 500 Units</td>
            <td style="padding: 12px 16px; color: #2980B9; font-weight: 700;">₹315</td>
            <td style="padding: 12px 16px; color: #D4AC0D; font-weight: 700;">₹355</td>
            <td style="padding: 12px 16px; color: #27AE60; font-weight: 700;">₹325</td>
            <td style="padding: 12px 16px; color: #8E44AD; font-weight: 700;">₹250</td>
            <td style="padding: 12px 16px; color: #64748B;">Logo + 2 Color Insert Pages</td>
          </tr>
          <tr style="background: #F0FDF4;">
            <td style="padding: 12px 16px; font-weight: 700; color: #059669;">500+ Units (Enterprise)</td>
            <td style="padding: 12px 16px; color: #059669; font-weight: 700;">₹285</td>
            <td style="padding: 12px 16px; color: #059669; font-weight: 700;">₹320</td>
            <td style="padding: 12px 16px; color: #059669; font-weight: 700;">₹295</td>
            <td style="padding: 12px 16px; color: #059669; font-weight: 700;">₹220</td>
            <td style="padding: 12px 16px; color: #059669; font-weight: 600;">Custom Gift Box + Inserts</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- SECTION 5: 3-IN-1 EXECUTIVE COMBOS -->
<section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px 40px 15px;">
  <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 30px 0 10px 0; color: var(--charcoal); font-weight: 500;">Signature 3-in-1 Executive Combos</h2>
  <p style="text-align: center; font-size: 13px; color: var(--charcoal-muted); margin-bottom: 20px;">The Perfect Corporate Gifting Trio: Customized Diary + Metal/Leather Keychain + RFID Card Holder in Luxury Box</p>
  <div class="fnp-category-grid">
    @if(isset($combos) && $combos->count() > 0)
      @foreach($combos as $combo)
        <div class="fnp-category-card" onclick="openCorporateInquiry('{{ addslashes($combo->title) }}', '{{ $combo->image_url }}', '{{ addslashes($combo->description ?? '') }}')" style="background: #fff; border-radius: 8px; border: 1px solid #ebdcb8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center; box-shadow: var(--shadow-sm);">
          <img src="{{ $combo->image_url }}" alt="{{ $combo->title }}" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
          <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">{{ $combo->title }}</h4>
          <span style="font-size: 12px; color: var(--primary-red); font-weight: 700; margin-top: 4px;">{{ $combo->price ? 'From ' . $combo->price : 'Corporate Combo' }}</span>
        </div>
      @endforeach
    @else
      <div class="fnp-category-card" onclick="openCorporateInquiry('Royale Black Executive 3-Piece Gift Set (Diary + Keychain + Card Holder)', '{{ asset('assets/Royale_Black_3-Piece_Gift_Set.png') }}', 'A premier corporate box set with matte black diary, metallic keychain, leather card holder, and metal ballpoint pen.')" style="background: #fff; border-radius: 8px; border: 1px solid #ebdcb8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center; box-shadow: var(--shadow-sm);">
        <img src="{{ asset('assets/Royale_Black_3-Piece_Gift_Set.png') }}" alt="Royale Black 3-Piece Gift Set" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
        <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Royale Black 3-in-1 Combo</h4>
        <span style="font-size: 12px; color: var(--primary-red); font-weight: 700; margin-top: 4px;">From ₹799 / Set</span>
      </div>
      <div class="fnp-category-card" onclick="openCorporateInquiry('Eco-Bamboo 3-in-1 Wooden Trio (Bamboo Diary + Wood Keychain + Wooden Card Case)', '{{ asset('assets/Eco-Bamboo_3-in-1_Wooden_Trio.png') }}', 'Sustainable corporate gift box containing a bamboo diary, engraved wooden keychain, and bamboo business card case.')" style="background: #fff; border-radius: 8px; border: 1px solid #ebdcb8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center; box-shadow: var(--shadow-sm);">
        <img src="{{ asset('assets/Eco-Bamboo_3-in-1_Wooden_Trio.png') }}" alt="Eco-Bamboo 3-in-1 Wooden Trio" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
        <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Eco-Bamboo 3-Piece Set</h4>
        <span style="font-size: 12px; color: var(--primary-red); font-weight: 700; margin-top: 4px;">From ₹899 / Set</span>
      </div>
      <div class="fnp-category-card" onclick="openCorporateInquiry('Vintage Tan Leather 3-in-1 Gift Hamper', '{{ asset('assets/Vintage_Tan_Leather_3-in-1_Gift_Hamper.png') }}', 'Luxurious tan leatherette diary paired with matching full-grain leather loop keychain and magnetic visiting card holder.')" style="background: #fff; border-radius: 8px; border: 1px solid #ebdcb8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center; box-shadow: var(--shadow-sm);">
        <img src="{{ asset('assets/Vintage_Tan_Leather_3-in-1_Gift_Hamper.png') }}" alt="Vintage Tan Leather 3-in-1 Gift Hamper" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
        <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Vintage Tan Leather Trio</h4>
        <span style="font-size: 12px; color: var(--primary-red); font-weight: 700; margin-top: 4px;">From ₹999 / Set</span>
      </div>
      <div class="fnp-category-card" onclick="openCorporateInquiry('Gold & Blue Executive Welcome Onboarding Kit', '{{ asset('assets/Gold_&_Blue_Executive_Welcome_Onboarding_Kit.png') }}', 'Complete employee joining kit with hardbound navy blue diary, gold accent metal keychain, RFID card protector, and custom welcome card.')" style="background: #fff; border-radius: 8px; border: 1px solid #ebdcb8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center; box-shadow: var(--shadow-sm);">
        <img src="{{ asset('assets/Gold_&_Blue_Executive_Welcome_Onboarding_Kit.png') }}" alt="Gold &amp; Blue Welcome Kit" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
        <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">Employee Onboarding Kit</h4>
        <span style="font-size: 12px; color: var(--primary-red); font-weight: 700; margin-top: 4px;">From ₹1,199 / Kit</span>
      </div>
    @endif
  </div>
</section>

<!-- 2-COLUMN FORM + GOOGLE MAP (REQUEST CUSTOM PROPOSAL & VISIT BHOPAL STUDIO) -->
<section class="section-padding" style="background: var(--bg-cream); border-top: 1px solid #ebdcb8;" id="contact-section">
  <div class="container" style="max-width: 1200px;">
    <div style="text-align: center; margin-bottom: 35px;">
      <span class="section-subtitle">Get In Touch</span>
      <h2 class="home-section-title" style="font-family: var(--font-serif); font-size: 30px; color: var(--charcoal-dark); margin-top: 5px;">Request Custom Proposal &amp; Visit Studio</h2>
      <p style="color: var(--charcoal-muted); font-size: 14.5px; max-width: 650px; margin: 0 auto;">Need personalized Diaries, Keychains, Card Holders or 3-in-1 Executive Combo Sets? Request a tailored quote below or visit our experience studio in Bhopal.</p>
    </div>

    @if(session('success'))
      <div style="background: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 14px 20px; border-radius: 8px; margin-bottom: 25px; text-align: center; font-weight: 600;">
        {{ session('success') }}
      </div>
    @endif

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; align-items: stretch;" class="contact-split-grid">
      
      <!-- Column 1: Proposal Form Connected to Database -->
      <div style="background: var(--bg-white); border: 1px solid #ebdcb8; padding: 32px 28px; border-radius: 16px; box-shadow: var(--shadow-premium); display: flex; flex-direction: column; justify-content: space-between;">
        <div>
          <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
            <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; color: var(--primary-red); font-weight: 700;">Direct Message</span>
          </div>
          <h3 style="font-family: var(--font-serif); font-size: 22px; color: var(--charcoal); margin: 0 0 8px 0; font-weight: 600;">Request Custom Proposal</h3>
          <p style="font-size: 13px; color: var(--charcoal-muted); margin-bottom: 20px; line-height: 1.4;">Submit your requirements below and our team will get back to you with free 3D digital mockups &amp; custom pricing within 2 hours.</p>

          <form class="corporate-form" action="{{ url('/inquiry') }}" method="POST" onsubmit="event.preventDefault(); handleProposalSubmit(this);" style="display: flex; flex-direction: column; gap: 14px;">
            @csrf
            <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
              <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Your Name *</label>
                <input type="text" name="name" required placeholder="Enter full name..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none;">
              </div>
              <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Mobile / WhatsApp *</label>
                <input type="tel" name="phone" required placeholder="10-digit number..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none;">
              </div>
            </div>

            <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
              <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Product / Project Details *</label>
                <input type="text" name="product_name" required value="Executive Diaries & Planners" placeholder="e.g. Leather Executive Diary..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none; font-weight: 600;">
              </div>
              <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Interested Category *</label>
                <select name="category" required style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; background: #fff; outline: none;">
                  <option value="Executive Diaries &amp; Planners" selected>Executive Diaries &amp; Planners</option>
                  <option value="3-in-1 Executive Combos">3-in-1 Executive Combos (Diary + Keychain + Card Holder)</option>
                  <option value="Personalized Keychains">Personalized Keychains &amp; Keyrings</option>
                  <option value="RFID Card Holders">RFID Card Holders &amp; Wallets</option>
                  <option value="Bulk Corporate Custom Order">Bulk Corporate Custom Order</option>
                </select>
              </div>
            </div>

            <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
              <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Email Address</label>
                <input type="email" name="email" placeholder="name@company.com..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none;">
              </div>
              <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">City / Location</label>
                <input type="text" name="location" placeholder="e.g. Bhopal, Indore, Delhi..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none;">
              </div>
            </div>

            <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
              <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Company / Organization</label>
                <input type="text" name="company_name" placeholder="Company or school name..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none;">
              </div>
              <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Estimated Quantity</label>
                <input type="text" name="quantity" placeholder="e.g. 50 pcs, 100 pcs, 500+..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none;">
              </div>
            </div>

            <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
              <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Your Message / Custom Request *</label>
              <textarea name="message" required placeholder="Specify quantity, customization/logo details, or delivery deadline..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; height: 95px; resize: vertical; font-family: inherit; font-size: 13px; line-height: 1.5; outline: none;"></textarea>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; padding: 13px; font-size: 14.5px; font-weight: 700; display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 5px; cursor: pointer; border-radius: 8px; box-shadow: 0 4px 15px rgba(227,6,19,0.25);">
              <i data-lucide="send" style="width: 16px; height: 16px;"></i> Send Message
            </button>
          </form>
        </div>
      </div>

      <!-- Column 2: Embedded Google Map & Studio Office Details -->
      <div style="background: var(--bg-white); border: 1px solid #ebdcb8; padding: 28px; border-radius: 16px; box-shadow: var(--shadow-premium); display: flex; flex-direction: column; justify-content: space-between;">
        <div>
          <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
            <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; color: var(--accent-gold-dark); font-weight: 700;">Factory &amp; Experience Studio</span>
          </div>
          <h3 style="font-family: var(--font-serif); font-size: 22px; color: var(--charcoal); margin: 0 0 8px 0; font-weight: 600;">Visit Taupha in Bhopal</h3>
          <p style="font-size: 13px; color: var(--charcoal-muted); margin-bottom: 16px; line-height: 1.4;">Experience our material swatches, live laser engraving samples, and sample 3-in-1 combo gift boxes in person.</p>
          
          <div style="width: 100%; height: 210px; border-radius: 12px; overflow: hidden; border: 1.5px solid #ebdcb8; box-shadow: 0 3px 12px rgba(0,0,0,0.06); margin-bottom: 18px; position: relative;">
            <iframe 
              title="Taupha Bhopal Location Map"
              src="https://maps.google.com/maps?q=DK-4%2C%20215%20Danish%20Kunj%2C%20Kolar%20Road%2C%20Bhopal%20462042&t=&z=15&ie=UTF8&iwloc=&output=embed" 
              width="100%" 
              height="100%" 
              style="border:0; display: block;" 
              allowfullscreen="" 
              loading="lazy" 
              referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          </div>

          <div style="display: flex; flex-direction: column; gap: 10px; background: var(--bg-cream); padding: 14px 16px; border-radius: 10px; border: 1px solid #ebdcb8;">
            <div style="display: flex; align-items: flex-start; gap: 10px;">
              <div style="width: 28px; height: 28px; border-radius: 50%; background: rgba(227,6,19,0.1); color: var(--primary-red); display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 2px;">
                <i data-lucide="map-pin" style="width: 15px; height: 15px;"></i>
              </div>
              <div>
                <strong style="font-size: 13px; color: var(--charcoal-dark); display: block;">Workshop &amp; Studio Address:</strong>
                <span style="font-size: 12.5px; color: #555; line-height: 1.35;">DK-4, 215 Danish Kunj, Kolar Road, Bhopal - 462042 (M.P.), India</span>
              </div>
            </div>

            <div style="display: flex; align-items: flex-start; gap: 10px;">
              <div style="width: 28px; height: 28px; border-radius: 50%; background: rgba(197,155,39,0.1); color: #b45309; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 2px;">
                <i data-lucide="clock" style="width: 15px; height: 15px;"></i>
              </div>
              <div>
                <strong style="font-size: 13px; color: var(--charcoal-dark); display: block;">Working Hours:</strong>
                <span style="font-size: 12.5px; color: #555;">Monday – Saturday: 10:00 AM – 8:00 PM (IST)</span>
              </div>
            </div>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 16px;">
          <a href="https://maps.google.com/?q=DK-4,+215+Danish+Kunj,+Kolar+Road,+Bhopal+-+462042" target="_blank" class="btn-gold" style="padding: 11px; font-size: 12.5px; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 6px; border-radius: 8px; text-align: center;">
            <i data-lucide="navigation" style="width: 14px; height: 14px;"></i> Open in Maps
          </a>
          <a href="https://wa.me/919340873131" target="_blank" style="background: #25D366; color: #fff; padding: 11px; font-size: 12.5px; font-weight: 700; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 6px; border-radius: 8px; text-align: center; box-shadow: 0 4px 12px rgba(37,211,102,0.25);">
            <i class="fa-brands fa-whatsapp" style="font-size: 15px;"></i> WhatsApp
          </a>
        </div>
      </div>

    </div>
  </div>
</section>
@endsection
