@extends('layouts.app')

@section('title', 'Premium Customized Keychains | Taupha Boutique')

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
<!-- HERO BANNER SECTION (Full Width) -->
    <section class="collection-hero-fnp" style="padding: 0; background: #EAFAF1;">
      <div class="hero-fnp-grid" style="background-color: #EAFAF1; border-radius: 0; box-shadow: none; height: 320px; min-height: 320px; display: grid; grid-template-columns: 1fr 1fr; align-items: center;">
        <div class="hero-fnp-left" style="background-color: #EAFAF1; height: 100%; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 15px;">
          <img src="{{ asset('assets/hero_keychains_square.png') }}" alt="Premium Keychains" style="width: 100%; height: 100%; object-fit: contain;">
        </div>
        <div class="hero-fnp-right" style="background-color: #EAFAF1; padding: 30px 40px; display: flex; flex-direction: column; justify-content: center; background-image: url(&quot;data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><path d='M20 0 L22 18 L40 20 L22 22 L20 40 L18 22 L0 20 L18 18 Z' fill='rgba%2822,160,133,0.06%29'/></svg>&quot;); background-repeat: repeat; background-size: 40px 40px;">
          <h1 style="font-family: var(--font-serif); font-size: 32px; color: #16A085; line-height: 1.15; margin-bottom: 8px; font-weight: 600;">Charming Accents<br>for Every Brand</h1>
          <p style="font-family: var(--font-sans); font-size: 13.5px; color: #333; margin-bottom: 18px; line-height: 1.5; font-weight: 500;">Premium metallic keychains, leather key rings, acrylic charms &amp; custom wooden tags</p>
          <button class="btn-fnp-enquire" onclick="openCorporateInquiry('Bulk Keychains', 'https://images.unsplash.com/photo-1582139329536-e7284fece509?q=80&w=1200&auto=format&fit=crop', 'Custom corporate bulk keychains and leather key rings personalized with your logo.')" style="background: #16A085; color: #fff; font-size: 13px; font-weight: 600; padding: 10px 28px; border-radius: 25px; align-self: flex-start; box-shadow: 0 4px 15px rgba(22, 160, 133, 0.3); border: none; cursor: pointer; transition: all 0.3s ease;">Enquire Now</button>
        </div>
      </div>
    </section>

    <!-- SECTION 1: PREMIUM LEATHER KEYCHAINS -->
    <section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
      <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Premium Leather Keychains</h2>
      <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
        @forelse($keychains->where('category', 'leather') as $item)
          <div class="fnp-category-card" onclick="{{ !empty($item->link) ? "window.location.href='" . (str_starts_with($item->link, 'http') ? $item->link : url($item->link)) . "'" : "openCorporateInquiry('" . addslashes($item->title) . "', '" . $item->image_url . "', '" . addslashes($item->inquiry_text ?: ($item->description ?? '')) . "')" }}" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" onerror="this.src='{{ asset('assets/Leather_Loop_Key Ring.png') }}'" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
            <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">{{ $item->title }}</h4>
          </div>
        @empty
          <div style="grid-column: 1 / -1; text-align: center; padding: 20px; color: #64748B;">No leather keychains available.</div>
        @endforelse
      </div>
    </section>

    <!-- SECTION 2: METAL & ALLOY KEYCHAINS -->
    <section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
      <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Metal &amp; Alloy Keychains</h2>
      <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
        @forelse($keychains->where('category', 'metal') as $item)
          <div class="fnp-category-card" onclick="{{ !empty($item->link) ? "window.location.href='" . (str_starts_with($item->link, 'http') ? $item->link : url($item->link)) . "'" : "openCorporateInquiry('" . addslashes($item->title) . "', '" . $item->image_url . "', '" . addslashes($item->inquiry_text ?: ($item->description ?? '')) . "')" }}" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" onerror="this.src='{{ asset('assets/Metal keyChains Images/Polished_Chrome_Keychain.png') }}'" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
            <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">{{ $item->title }}</h4>
          </div>
        @empty
          <div style="grid-column: 1 / -1; text-align: center; padding: 20px; color: #64748B;">No metal keychains available.</div>
        @endforelse
      </div>
    </section>

    <!-- SECTION 3: ACRYLIC & EPOXY KEYCHAINS -->
    <section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
      <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Acrylic &amp; Epoxy Keychains</h2>
      <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
        @forelse($keychains->where('category', 'acrylic') as $item)
          <div class="fnp-category-card" onclick="{{ !empty($item->link) ? "window.location.href='" . (str_starts_with($item->link, 'http') ? $item->link : url($item->link)) . "'" : "openCorporateInquiry('" . addslashes($item->title) . "', '" . $item->image_url . "', '" . addslashes($item->inquiry_text ?: ($item->description ?? '')) . "')" }}" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" onerror="this.src='{{ asset('assets/Metal keyChains Images/Acrylic_Logo_Charm.png') }}'" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
            <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">{{ $item->title }}</h4>
          </div>
        @empty
          <div style="grid-column: 1 / -1; text-align: center; padding: 20px; color: #64748B;">No acrylic keychains available.</div>
        @endforelse
      </div>
    </section>

    <!-- SECTION 4: WOODEN & ECO-FRIENDLY KEYCHAINS -->
    <section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
      <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Wooden &amp; Eco-friendly Keychains</h2>
      <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 0;">
        @forelse($keychains->where('category', 'wooden') as $item)
          <div class="fnp-category-card" onclick="{{ !empty($item->link) ? "window.location.href='" . (str_starts_with($item->link, 'http') ? $item->link : url($item->link)) . "'" : "openCorporateInquiry('" . addslashes($item->title) . "', '" . $item->image_url . "', '" . addslashes($item->inquiry_text ?: ($item->description ?? '')) . "')" }}" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" onerror="this.src='{{ asset('assets/Metal keyChains Images/Laser_Cut_Bamboo.png') }}'" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
            <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">{{ $item->title }}</h4>
          </div>
        @empty
          <div style="grid-column: 1 / -1; text-align: center; padding: 20px; color: #64748B;">No wooden keychains available.</div>
        @endforelse
      </div>
    </section>

    <!-- SECTION 5: MULTI-UTILITY & SPECIAL GIFT SETS -->
    <section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
      <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 20px 0 10px 0; color: var(--charcoal); font-weight: 500;">Multi-Utility Keychains</h2>
      <div class="fnp-category-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; justify-content: center; margin-bottom: 20px;">
        @forelse($keychains->where('category', 'utility') as $item)
          <div class="fnp-category-card" onclick="{{ !empty($item->link) ? "window.location.href='" . (str_starts_with($item->link, 'http') ? $item->link : url($item->link)) . "'" : "openCorporateInquiry('" . addslashes($item->title) . "', '" . $item->image_url . "', '" . addslashes($item->inquiry_text ?: ($item->description ?? '')) . "')" }}" style="background: #fff; border-radius: 8px; border: 1px solid #f0edf8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center;">
            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" onerror="this.src='{{ asset('assets/Bottle_Opener_Keychain.png') }}'" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
            <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">{{ $item->title }}</h4>
          </div>
        @empty
          <div style="grid-column: 1 / -1; text-align: center; padding: 20px; color: #64748B;">No utility keychains available.</div>
        @endforelse
      </div>
    </section>

    <!-- SECTION 6: 3-IN-1 EXECUTIVE COMBOS (DIARY + KEYCHAIN + CARD HOLDER) -->
    <section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px 40px 15px;">
      <h2 class="fnp-section-title" style="font-family: var(--font-serif); font-size: 24px; text-align: center; margin: 30px 0 10px 0; color: var(--charcoal); font-weight: 500;">Signature 3-in-1 Executive Combos</h2>
      <p style="text-align: center; font-size: 13px; color: var(--charcoal-muted); margin-bottom: 20px;">Pair Your Personalized Keychain with a Matching Executive Diary &amp; RFID Card Holder in a Presentation Gift Box</p>
      <div class="fnp-category-grid">
        @if(isset($combos) && $combos->count() > 0)
          @foreach($combos as $combo)
            <div class="fnp-category-card" onclick="openCorporateInquiry('{{ addslashes($combo->title) }}', '{{ $combo->image_url }}', '{{ addslashes($combo->description ?: $combo->title) }}')" style="background: #fff; border-radius: 8px; border: 1px solid #ebdcb8; text-align: center; padding: 15px; cursor: pointer; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center; box-shadow: var(--shadow-sm);">
              <img src="{{ $combo->image_url }}" alt="{{ $combo->title }}" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 12px;">
              <h4 style="font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; color: var(--charcoal);">{{ $combo->title }}</h4>
              @if($combo->price)
                <span style="font-size: 12px; color: var(--primary-red); font-weight: 700; margin-top: 4px;">{{ $combo->price }}</span>
              @endif
            </div>
          @endforeach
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
                    <input type="text" name="product_name" required value="Personalized Keychains & Keyrings" placeholder="e.g. Laser Engraved Metal Keychains..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none; font-weight: 600; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary-red)'" onblur="this.style.borderColor='#ebdcb8'">
                  </div>
                  <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Interested Category *</label>
                    <select name="category" required style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; background: #fff; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary-red)'" onblur="this.style.borderColor='#ebdcb8'">
                      <option value="Personalized Keychains" selected>Personalized Keychains &amp; Keyrings</option>
                      <option value="3-in-1 Executive Combos">3-in-1 Executive Combos (Diary + Keychain + Card Holder)</option>
                      <option value="Executive Diaries & Planners">Executive Diaries &amp; Planners</option>
                      <option value="RFID Card Holders">RFID Card Holders &amp; Wallets</option>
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
