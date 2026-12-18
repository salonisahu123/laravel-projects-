@extends('layouts.app')

@section('title', 'Luxury Customized Card Holders & Wallets | Taupha Boutique')
@section('meta_description', 'Customized metal RFID card holders, executive leather visiting card cases, wooden engraved business card holders by Taupha. Personalized logo branding.')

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
    <section class="collection-hero-fnp" style="padding: 0; background: #FEF9E7;">
      <div class="hero-fnp-grid" style="background-color: #FEF9E7; border-radius: 0; box-shadow: none; height: 320px; min-height: 320px; display: grid; grid-template-columns: 1fr 1fr; align-items: center;">
        <div class="hero-fnp-left" style="background-color: #FEF9E7; height: 100%; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 15px;">
          <img src="{{ asset('assets/Card Hoder Desgin/cardholder_wave_black_steel.png') }}" alt="Luxury Customized Card Holders & Executive Visiting Card Cases" style="width: 100%; max-height: 290px; object-fit: contain; filter: drop-shadow(0 10px 25px rgba(0,0,0,0.12));">
        </div>
        <div class="hero-fnp-right" style="background-color: #FEF9E7; padding: 30px 40px; display: flex; flex-direction: column; justify-content: center; background-image: url(&quot;data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><path d='M20 0 L22 18 L40 20 L22 22 L20 40 L18 22 L0 20 L18 18 Z' fill='rgba%28183,149,11,0.06%29'/></svg>&quot;); background-repeat: repeat; background-size: 40px 40px;">
          <span style="font-size: 11.5px; text-transform: uppercase; letter-spacing: 2px; color: #B7950B; font-weight: 700; margin-bottom: 6px;">Authentic Factory Collection</span>
          <h1 style="font-family: var(--font-serif); font-size: 32px; color: #B7950B; line-height: 1.15; margin-bottom: 8px; font-weight: 600;">Luxury Business Card Holders &amp;<br>Executive Wallets</h1>
          <p style="font-family: var(--font-sans); font-size: 13.5px; color: #333; margin-bottom: 18px; line-height: 1.5; font-weight: 500;">Brushed stainless steel shells with ergonomic wave notches, architectural geometric cutout frames, and fine-grain vegan leather personalized with precision laser engraving.</p>
          <button class="btn-fnp-enquire" onclick="openCorporateInquiry('Bulk Corporate Card Holders', '{{ asset('assets/Card Hoder Desgin/cardholder_wave_black_steel.png') }}', 'Request bulk corporate quotation and sample for custom laser-engraved card holders.')" style="background: #B7950B; color: #fff; font-size: 13px; font-weight: 600; padding: 11px 28px; border-radius: 25px; align-self: flex-start; box-shadow: 0 4px 15px rgba(183, 149, 11, 0.35); border: none; cursor: pointer; transition: all 0.3s ease;">Request Bulk Quote &amp; Sample</button>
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
          <i data-lucide="sparkles" style="color: #D4AC0D; width: 16px; height: 16px;"></i> Precision Laser Logo Engraving
        </div>
        <div style="display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 12.5px; font-weight: 600; color: #1E293B;">
          <i data-lucide="shield-check" style="color: #0D9488; width: 16px; height: 16px;"></i> RFID Anti-Theft Signal Shielding
        </div>
        <div style="display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 12.5px; font-weight: 600; color: #1E293B;">
          <i data-lucide="clock" style="color: #8E44AD; width: 16px; height: 16px;"></i> 48-Hour Digital Mockup Preview
        </div>
      </div>
    </div>

    <!-- INTERACTIVE CATEGORY FILTER TABS -->
    <section class="container" style="max-width: 1240px; margin: 30px auto 10px auto; padding: 0 15px;">
      <div class="cardholder-filter-nav">
        <button class="cardholder-filter-btn active" onclick="filterCardHolderGrid('all', this)"><i data-lucide="grid" style="width: 14px; height: 14px;"></i> All Card Holders ({{ $cardHolders->count() }})</button>
        <button class="cardholder-filter-btn" onclick="filterCardHolderGrid('steel', this)"><i data-lucide="shield" style="width: 14px; height: 14px;"></i> Stainless Steel &amp; Leather ({{ $cardHolders->where('category', 'steel')->count() }})</button>
        <button class="cardholder-filter-btn" onclick="filterCardHolderGrid('cutout', this)"><i data-lucide="layers" style="width: 14px; height: 14px;"></i> Geometric Cutout Frames ({{ $cardHolders->where('category', 'cutout')->count() }})</button>
        <button class="cardholder-filter-btn" onclick="filterCardHolderGrid('arched', this)"><i data-lucide="sparkles" style="width: 14px; height: 14px;"></i> Arched Flap &amp; Metallic Strip ({{ $cardHolders->where('category', 'arched')->count() }})</button>
        <button class="cardholder-filter-btn" onclick="filterCardHolderGrid('rfid', this)"><i data-lucide="cpu" style="width: 14px; height: 14px;"></i> RFID Pop-Up &amp; Wallets ({{ $cardHolders->where('category', 'rfid')->count() }})</button>
        <button class="cardholder-filter-btn" onclick="window.location.href='{{ url('/wooden-products') }}'"><i data-lucide="tree-pine" style="width: 14px; height: 14px;"></i> Handcrafted Wood</button>
        <button class="cardholder-filter-btn" onclick="document.getElementById('combos-section').scrollIntoView({behavior: 'smooth'})"><i data-lucide="package" style="width: 14px; height: 14px;"></i> 3-in-1 Combos</button>
      </div>
    </section>

    <!-- SECTION 1: MASTER FACTORY COLLECTION -->
    <section class="container" style="max-width: 1240px; margin: 0 auto; padding: 15px 15px 40px 15px;">
      <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 25px; flex-wrap: wrap; gap: 10px;">
        <div>
          <span style="font-size: 11.5px; text-transform: uppercase; color: #B7950B; font-weight: 700; letter-spacing: 1.5px;">Factory Direct Manufacturing Catalog</span>
          <h2 style="font-family: var(--font-serif); font-size: 28px; color: var(--charcoal); margin: 3px 0 0 0; font-weight: 600;">Executive Business Card Cases &amp; Wallets</h2>
        </div>
        <span style="font-size: 13px; color: var(--charcoal-muted); font-weight: 500;">Showing {{ $cardHolders->count() }} Handcrafted Real Models &bull; MOQ: 1 pc / Bulk: 50+ pcs</span>
      </div>

      <div class="cardholder-masterpiece-grid" id="cardHolderGridContainer">
        @forelse($cardHolders as $card)
          <div class="diary-luxury-card" data-category="{{ $card->category }}">
            <div class="diary-img-box">
              @if($card->badge)
                <span class="diary-badge {{ $card->badge_class }}">{{ $card->badge }}</span>
              @endif
              <img src="{{ $card->image_url }}" alt="{{ $card->title }}" onerror="this.src='{{ asset('assets/Card Hoder Desgin/cardholder_wave_black_steel.png') }}'">
            </div>
            <h4 style="font-family: var(--font-serif); font-size: 15px; font-weight: 600; color: #1E293B; margin-bottom: 4px; line-height: 1.3;">{{ $card->title }}</h4>
            <p style="font-size: 11.5px; color: #64748B; margin-bottom: 8px; line-height: 1.4;">{{ $card->description }}</p>

            @if(!empty($card->specs_array))
              <div class="diary-specs-list">
                @foreach($card->specs_array as $spec)
                  <span class="diary-spec-tag">{{ $spec }}</span>
                @endforeach
              </div>
            @endif

            <div class="diary-pricing-row">
              <div>
                @if($card->retail_price)
                  <span class="diary-price-retail">₹{{ str_replace('₹', '', $card->retail_price) }}</span>
                @endif
              </div>
              @if($card->bulk_price)
                <span class="diary-price-bulk">Bulk: ₹{{ str_replace(['Bulk: ', '₹'], '', $card->bulk_price) }}</span>
              @endif
            </div>

            <div class="diary-action-btn-group">
              @php
                $cardWa = "❖ *NEW INQUIRY - TAUPHA BOUTIQUE*\n"
                  . "*Product / Project Details:* " . $card->title . " (Card Holder #" . $card->id . ")\n"
                  . "*Category:* RFID Card Holders & Wallets\n"
                  . "*Price Slab:* " . ($card->retail_price ?? 'Corporate Bulk') . "\n"
                  . "*Requirement Details:* Hello Taupha Team, I am interested in this product. Please share quotation, digital mockup, and bulk pricing.";
              @endphp
              <button class="diary-btn-enquire" onclick="openCorporateInquiry('{{ addslashes($card->title) }}', '{{ $card->image_url }}', '{{ addslashes($card->inquiry_text ?: ($card->description ?? '')) }}')">Get Quote</button>
              <a class="diary-btn-whatsapp" href="https://wa.me/919340873131?text={{ urlencode($cardWa) }}" target="_blank"><i class="fa-brands fa-whatsapp"></i> Chat</a>
            </div>
          </div>
        @empty
          <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px;">
            <i data-lucide="credit-card" style="width: 44px; height: 44px; color: #CBD5E1; margin-bottom: 12px;"></i>
            <h3 style="font-size: 16px; color: #475569; margin-bottom: 6px;">No Card Holders Found</h3>
            <p style="color: #64748B; font-size: 13.5px;">Please check back soon or contact us directly for custom orders.</p>
          </div>
        @endforelse
      </div>
    </section>

    <!-- SECTION 2: SIGNATURE 3-IN-1 EXECUTIVE COMBOS (DIARY + KEYCHAIN + CARD HOLDER) -->
    <section id="combos-section" class="container" style="max-width: 1240px; margin: 0 auto; padding: 10px 15px 40px 15px;">
      <div style="background: linear-gradient(135deg, #1B2631, #2C3E50); border: 1px solid var(--accent-gold); border-radius: 16px; padding: 35px 30px; color: #fff;">
        <div style="text-align: center; margin-bottom: 30px;">
          <span style="color: var(--accent-gold); font-size: 12px; text-transform: uppercase; letter-spacing: 2px; font-weight: 700;">Signature Sets</span>
          <h2 style="font-family: var(--font-serif); font-size: 28px; color: #fff; margin-top: 5px;">3-in-1 Executive Combo Gift Box Sets</h2>
          <p style="color: #D1D5DB; font-size: 14px; max-width: 700px; margin: 0 auto;">Pair your customized Card Holder with an Executive Diary &amp; Metal/Leather Keychain in a presentation box with velvet lining and company branding.</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px;">
          @if(isset($combos) && $combos->count() > 0)
            @foreach($combos as $combo)
              <div style="background: #fff; border-radius: 12px; overflow: hidden; display: flex; flex-direction: column; box-shadow: 0 4px 15px rgba(0,0,0,0.15); transition: transform 0.3s ease;">
                <div style="height: 180px; overflow: hidden;">
                  <img src="{{ $combo->image_url }}" alt="{{ $combo->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="padding: 18px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; color: var(--charcoal);">
                  <div>
                    <h4 style="font-family: var(--font-serif); font-size: 16px; font-weight: 600; margin-bottom: 6px; color: var(--charcoal-dark);">{{ $combo->title }}</h4>
                    <p style="font-size: 12px; color: var(--charcoal-muted); line-height: 1.4; margin-bottom: 12px;">{{ $combo->description ?: 'Premium customized 3-piece gift set with custom branding.' }}</p>
                  </div>
                  <div>
                    @if($combo->price)
                      <span style="font-size: 15px; font-weight: 700; color: var(--primary-red); display: block; margin-bottom: 10px;">{{ $combo->price }}</span>
                    @endif
                    <button onclick="openCorporateInquiry('{{ addslashes($combo->title) }}', '{{ $combo->image_url }}', '{{ addslashes($combo->description ?: 'Custom quote for ' . $combo->title) }}')" class="btn-gold" style="width: 100%; font-size: 12px; padding: 9px; border-radius: 6px; cursor: pointer;">Request Custom Quote</button>
                  </div>
                </div>
              </div>
            @endforeach
          @endif
        </div>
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

        <!-- 2-COLUMN SPLIT: FORM (LEFT) + GOOGLE MAP & STUDIO LOCATION (RIGHT) -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; align-items: stretch;" class="contact-split-grid">
          
          <!-- Column 1: Compact, Sleek Proposal & Inquiry Form -->
          <div style="background: var(--bg-white); border: 1px solid #ebdcb8; padding: 32px 28px; border-radius: 16px; box-shadow: var(--shadow-premium); display: flex; flex-direction: column; justify-content: space-between;">
            <div>
              <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; color: var(--primary-red); font-weight: 700;">Direct Message</span>
              </div>
              <h3 style="font-family: var(--font-serif); font-size: 22px; color: var(--charcoal); margin: 0 0 8px 0; font-weight: 600;">Request Custom Proposal</h3>
              <p style="font-size: 13px; color: var(--charcoal-muted); margin-bottom: 20px; line-height: 1.4;">Submit your requirements below and our team will get back to you with free 3D digital mockups &amp; custom pricing within 2 hours.</p>

              <form class="corporate-form" onsubmit="event.preventDefault(); handleProposalSubmit(this);" style="display: flex; flex-direction: column; gap: 14px;">
                @csrf
                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                  <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Your Name *</label>
                    <input type="text" name="name" required placeholder="Enter full name..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary-red)'" onblur="this.style.borderColor='#ebdcb8'">
                  </div>
                  <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Mobile / WhatsApp *</label>
                    <input type="tel" name="phone" required placeholder="10-digit number..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary-red)'" onblur="this.style.borderColor='#ebdcb8'">
                  </div>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                  <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Product / Project Details *</label>
                    <input type="text" name="product_name" required value="RFID Card Holders & Wallets" placeholder="e.g. Pop-up RFID Card Protector..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none; font-weight: 600; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary-red)'" onblur="this.style.borderColor='#ebdcb8'">
                  </div>
                  <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Interested Category *</label>
                    <select name="category" required style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; background: #fff; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary-red)'" onblur="this.style.borderColor='#ebdcb8'">
                      <option value="RFID Card Holders" selected>RFID Card Holders &amp; Wallets</option>
                      <option value="3-in-1 Executive Combos">3-in-1 Executive Combos (Diary + Keychain + Card Holder)</option>
                      <option value="Executive Diaries & Planners">Executive Diaries &amp; Planners</option>
                      <option value="Personalized Keychains">Personalized Keychains &amp; Keyrings</option>
                      <option value="Bulk Corporate Custom Order">Bulk Corporate Custom Order</option>
                    </select>
                  </div>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                  <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Email Address</label>
                    <input type="email" name="email" placeholder="name@company.com..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary-red)'" onblur="this.style.borderColor='#ebdcb8'">
                  </div>
                  <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">City / Location</label>
                    <input type="text" name="location" placeholder="e.g. Bhopal, Indore, Delhi..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary-red)'" onblur="this.style.borderColor='#ebdcb8'">
                  </div>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                  <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Company / Organization</label>
                    <input type="text" name="company_name" placeholder="Company or school name..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary-red)'" onblur="this.style.borderColor='#ebdcb8'">
                  </div>
                  <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Estimated Quantity</label>
                    <input type="text" name="quantity" placeholder="e.g. 50 pcs, 100 pcs, 500+..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary-red)'" onblur="this.style.borderColor='#ebdcb8'">
                  </div>
                </div>

                <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                  <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Your Message / Custom Request *</label>
                  <textarea name="message" required placeholder="Specify quantity, customization/logo details, or delivery deadline..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; height: 95px; resize: vertical; font-family: inherit; font-size: 13px; line-height: 1.5; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary-red)'" onblur="this.style.borderColor='#ebdcb8'"></textarea>
                </div>

                <button type="submit" class="btn-primary" style="width: 100%; padding: 13px; font-size: 14.5px; font-weight: 700; display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 5px; cursor: pointer; border-radius: 8px; box-shadow: 0 4px 15px rgba(227,6,19,0.25);">
                  <i data-lucide="send" style="width: 16px; height: 16px;"></i> Send Message
                </button>
              </form>
            </div>
          </div>

          <!-- Column 2: Interactive Google Map & Studio Office Details -->
          <div style="background: var(--bg-white); border: 1px solid #ebdcb8; padding: 28px; border-radius: 16px; box-shadow: var(--shadow-premium); display: flex; flex-direction: column; justify-content: space-between;">
            <div>
              <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; color: var(--accent-gold-dark); font-weight: 700;">Factory &amp; Experience Studio</span>
              </div>
              <h3 style="font-family: var(--font-serif); font-size: 22px; color: var(--charcoal); margin: 0 0 8px 0; font-weight: 600;">Visit Taupha in Bhopal</h3>
              <p style="font-size: 13px; color: var(--charcoal-muted); margin-bottom: 16px; line-height: 1.4;">Experience our material swatches, live laser engraving samples, and sample 3-in-1 combo gift boxes in person.</p>
              
              <!-- Responsive Embedded Google Map -->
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

              <!-- Location & Store Hours Information -->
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

            <!-- Action Buttons: Google Maps Navigation & WhatsApp -->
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
