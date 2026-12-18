@extends('layouts.app')

@section('title', 'Corporate Gifting &amp; 3-in-1 Combo Sets | Taupha')

@section('content')
<!-- HERO BANNER SECTION (Full Width) -->
    <section class="collection-hero-fnp" style="padding: 0; background: #1B2631;">
      <div class="hero-fnp-grid" style="background-color: #1B2631; border-radius: 0; box-shadow: none; height: 320px; min-height: 320px; display: grid; grid-template-columns: 1fr 1fr; align-items: center;">
        <div class="hero-fnp-left" style="background-color: #1B2631; height: 100%; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 15px;">
          <img src="{{ asset('assets/past_work_corporates.png') }}" alt="Corporate Gifting Kits" style="width: 100%; height: 100%; object-fit: contain;">
        </div>
        <div class="hero-fnp-right" style="background-color: #1B2631; padding: 30px 40px; display: flex; flex-direction: column; justify-content: center; color: #fff;">
          <span style="color: var(--accent-gold); font-size: 12px; text-transform: uppercase; letter-spacing: 2px; font-weight: 700; margin-bottom: 5px;">Taupha Corporate Services</span>
          <h1 style="font-family: var(--font-serif); font-size: 32px; color: #fff; line-height: 1.15; margin-bottom: 8px; font-weight: 600;">Executive Gifting &amp;<br>Corporate Onboarding</h1>
          <p style="font-family: var(--font-sans); font-size: 13.5px; color: #D1D5DB; margin-bottom: 18px; line-height: 1.5;">Bespoke Diaries, Laser-Engraved Keychains, RFID Card Holders &amp; 3-in-1 Executive Combo Sets tailored with your brand identity.</p>
          <button class="btn-primary" onclick="openCorporateInquiry('Corporate Bulk Inquiry', '{{ asset('assets/past_work_corporate.png') }}', 'Bulk customized corporate kits for Diaries, Keychains, Card Holders, and 3-in-1 Combo sets.')" style="background: var(--primary-red); color: #fff; font-size: 13px; font-weight: 600; padding: 10px 28px; border-radius: 25px; align-self: flex-start; border: none; cursor: pointer; transition: all 0.3s ease;">Request Bulk Quote</button>
        </div>
      </div>
    </section>

    <!-- CORE PILLARS: 3 SIGNATURE EXECUTIVE PRODUCTS -->
    <section class="container" style="max-width: 1200px; margin: 35px auto 10px auto; padding: 0 15px;">
      <div style="text-align: center; margin-bottom: 25px;">
        <span style="font-size: 12px; text-transform: uppercase; letter-spacing: 2px; color: var(--accent-gold-dark); font-weight: 700;">Our 3 Main Product Categories</span>
        <h2 style="font-family: var(--font-serif); font-size: 28px; color: var(--charcoal-dark); margin-top: 5px;">The 3 Core Executive Gifting Pillars</h2>
        <p style="color: var(--charcoal-muted); font-size: 14px; max-width: 700px; margin: 0 auto;">Precision laser-engraved, debossed, and UV-printed corporate essentials manufactured with superior craftsmanship.</p>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin-bottom: 35px;">
        @foreach($pillars->where('link', '!=', '/corporate')->take(3) as $pillar)
          <div style="background: #fff; border: 1px solid #ebdcb8; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: transform 0.3s ease; display: flex; flex-direction: column;">
            <div style="height: 180px; overflow: hidden; position: relative;">
              <img src="{{ $pillar->image_url }}" alt="{{ $pillar->title }}" style="width: 100%; height: 100%; object-fit: cover;">
              <span style="position: absolute; top: 12px; left: 12px; background: {{ $loop->iteration == 1 ? '#2980B9' : ($loop->iteration == 2 ? '#16A085' : '#B7950B') }}; color: #fff; font-size: 10px; font-weight: 700; padding: 4px 8px; border-radius: 4px; text-transform: uppercase;">Core Pillar {{ $loop->iteration }}</span>
            </div>
            <div style="padding: 20px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
              <div>
                <h3 style="font-family: var(--font-serif); font-size: 18px; margin-bottom: 8px; color: var(--charcoal-dark);">{{ $pillar->title }}</h3>
                <p style="font-size: 12.5px; color: var(--charcoal-muted); line-height: 1.5; margin-bottom: 15px;">{{ $pillar->description }}</p>
              </div>
              <div style="display: flex; gap: 8px;">
                <a href="{{ url($pillar->link ?: '/diaries') }}" class="btn-primary" style="flex: 1; text-align: center; padding: 9px; font-size: 12px;">Explore {{ $pillar->title }}</a>
                <button onclick="openCorporateInquiry('{{ addslashes($pillar->title) }} Bulk Order', '{{ $pillar->image_url }}', '{{ addslashes($pillar->description ?: 'Bulk corporate order for ' . $pillar->title) }}')" class="btn-gold" style="padding: 9px 12px; font-size: 12px;">Enquire</button>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </section>

    <!-- SECTION 2: 3-IN-1 EXECUTIVE COMBOS & CORPORATE GIFT BOX SETS -->
    <section class="container" id="combos" style="max-width: 1200px; margin: 0 auto 30px auto; padding: 0 15px;">
      <div style="background: linear-gradient(135deg, #1B2631, #2C3E50); border: 1px solid var(--accent-gold); border-radius: 16px; padding: 35px 30px; color: #fff;">
        <div style="text-align: center; margin-bottom: 30px;">
          <span style="color: var(--accent-gold); font-size: 12px; text-transform: uppercase; letter-spacing: 2px; font-weight: 700;">Signature Sets</span>
          <h2 style="font-family: var(--font-serif); font-size: 28px; color: #fff; margin-top: 5px;">3-in-1 Executive Combo Gift Box Sets</h2>
          <p style="color: #D1D5DB; font-size: 14px; max-width: 700px; margin: 0 auto;">Combining Diary + Keychain + Card Holder (or Flask &amp; Pen) packaged in a custom velvet-lined presentation box with corporate branding.</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px;">
          @foreach($combos as $combo)
            <div style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.15); border-radius: 10px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between;">
              <div>
                <div style="height: 160px; overflow: hidden; border-radius: 6px; margin-bottom: 12px;">
                  <img src="{{ $combo->image_url }}" alt="{{ $combo->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                @if($combo->badge)
                  <span style="background: var(--accent-gold-dark); color: #fff; font-size: 10px; font-weight: 700; padding: 3px 8px; border-radius: 4px; text-transform: uppercase;">{{ $combo->badge }}</span>
                @endif
                <h4 style="color: #fff; font-size: 16px; margin: 6px 0 4px 0;">{{ $combo->title }}</h4>
                <p style="font-size: 12px; color: #D1D5DB; line-height: 1.4; margin-bottom: 12px;">{{ $combo->subtitle ?: $combo->description }}</p>
                @if($combo->price)
                  <div style="color: var(--accent-gold); font-weight: 700; font-size: 13.5px; margin-bottom: 10px;">{{ $combo->price }}</div>
                @endif
              </div>
              <button onclick="openCorporateInquiry('{{ addslashes($combo->title) }}', '{{ $combo->image_url }}', '{{ addslashes($combo->description ?: 'Custom quote for ' . $combo->title) }}')" class="btn-gold" style="width: 100%; font-size: 12px; padding: 9px;">Request Custom Quote</button>
            </div>
          @endforeach
        </div>
      </div>
    </section>

    <!-- SECTION 2.5: 26 REAL FACTORY DIRECT EXECUTIVE DIARIES FOR BULK ORDERS -->
    <section class="container" style="max-width: 1200px; margin: 0 auto 40px auto; padding: 0 15px;">
      <div style="text-align: center; margin-bottom: 25px;">
        <span style="font-size: 12px; text-transform: uppercase; letter-spacing: 2px; color: #2980B9; font-weight: 700;">Factory Direct Manufacturing Catalog</span>
        <h2 style="font-family: var(--font-serif); font-size: 28px; color: var(--charcoal-dark); margin-top: 5px;">26 Signature Real Executive Diary Models</h2>
        <p style="color: var(--charcoal-muted); font-size: 14px; max-width: 700px; margin: 0 auto;">Select from our 26 real factory direct diary editions for bulk corporate orders with laser-engraved wood clasps, 24K gold buckles, gilded edges, and customized company inserts.</p>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 18px;">
        @forelse($diaries as $diary)
          <div class="diary-luxury-card" style="border: 1px solid #E2E8F0;">
            <div class="diary-img-box">
              @if($diary->badge)
                <span class="diary-badge badge-{{ $diary->category }}">{{ $diary->badge }}</span>
              @endif
              <img src="{{ $diary->image_url }}" alt="{{ $diary->title }}" onerror="this.src='{{ asset('assets/NOTEBOOKS IMAGE/diary_heather_grey_wood_clasp.png') }}'">
            </div>
            <h4 style="font-size: 14px; font-weight: 600; color: var(--charcoal); margin: 2px 0 4px 0;">{{ $diary->title }}</h4>
            <span style="font-size: 11.5px; color: #64748B; margin-bottom: 8px;">{{ Str::limit($diary->description, 35) }}</span>
            <div class="diary-pricing-row">
              @if($diary->retail_price)
                <span class="diary-price-retail">{{ $diary->retail_price }}</span>
              @endif
              @if($diary->bulk_price)
                <span class="diary-price-bulk">{{ $diary->bulk_price }}</span>
              @endif
            </div>
            <button onclick="openCorporateInquiry('{{ addslashes($diary->title) }}', '{{ $diary->image_url }}', '{{ addslashes($diary->inquiry_text ?: ($diary->description ?? '')) }}')" class="btn-primary" style="width: 100%; font-size: 11.5px; padding: 7px; margin-top: 8px;">Enquire Bulk</button>
          </div>
        @empty
          <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #64748B;">No diaries found.</div>
        @endforelse
      </div>
    </section>

    <!-- SECTION 2.6: CORPORATE EXECUTIVE CARD HOLDERS (FACTORY COLLECTION) -->
    <section class="container" style="max-width: 1240px; margin: 0 auto 35px auto; padding: 0 15px;">
      <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 20px; border-bottom: 2px solid #FEF9E7; padding-bottom: 10px;">
        <div>
          <span style="font-size: 11.5px; text-transform: uppercase; color: #B7950B; font-weight: 700; letter-spacing: 1.5px;">Core Pillar 3 &bull; Direct B2B Supply</span>
          <h2 style="font-family: var(--font-serif); font-size: 26px; color: var(--charcoal); margin: 2px 0 0 0; font-weight: 600;">Executive Business Card Cases (Factory Collection)</h2>
        </div>
        <a href="{{ url('/card-holders') }}" style="font-size: 13px; font-weight: 600; color: #B7950B; text-decoration: none;">View Collection &rarr;</a>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(215px, 1fr)); gap: 16px;">
        @forelse($cardHolders as $ch)
          <div class="diary-luxury-card">
            <div class="diary-img-box">
              @if($ch->badge)
                <span class="diary-badge {{ $ch->badge_class }}">{{ $ch->badge }}</span>
              @endif
              <img src="{{ $ch->image_url }}" alt="{{ $ch->title }}" onerror="this.src='{{ asset('assets/Card Hoder Desgin/cardholder_wave_black_steel.png') }}'">
            </div>
            <h4 style="font-size: 14px; font-weight: 600; color: var(--charcoal); margin: 2px 0 4px 0;">{{ $ch->title }}</h4>
            <span style="font-size: 11.5px; color: #64748B; margin-bottom: 8px;">{{ Str::limit($ch->description, 35) }}</span>
            <div class="diary-pricing-row">
              @if($ch->retail_price)
                <span class="diary-price-retail">{{ $ch->retail_price }}</span>
              @endif
              @if($ch->bulk_price)
                <span class="diary-price-bulk">{{ $ch->bulk_price }}</span>
              @endif
            </div>
            <button onclick="openCorporateInquiry('{{ addslashes($ch->title) }}', '{{ $ch->image_url }}', '{{ addslashes($ch->inquiry_text ?: ($ch->description ?? '')) }}')" class="btn-primary" style="width: 100%; font-size: 11.5px; padding: 7px; margin-top: 8px;">Enquire Bulk</button>
          </div>
        @empty
          <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #64748B;">No card holders found.</div>
        @endforelse
      </div>
    </section>

    <!-- SECTION 3: OUR ESTEEMED CLIENTS -->
    <section class="container" style="max-width: 1200px; margin: 0 auto 35px auto; padding: 0 15px;">
      <div style="text-align: center; margin-bottom: 25px;">
        <span style="font-size: 12px; text-transform: uppercase; letter-spacing: 2px; color: var(--accent-gold-dark); font-weight: 700;">Trusted By Prestigious Institutions</span>
        <h2 style="font-family: var(--font-serif); font-size: 28px; color: var(--charcoal-dark); margin-top: 5px;">Our Corporate &amp; Institutional Clients</h2>
        <p style="color: var(--charcoal-muted); font-size: 14px; max-width: 650px; margin: 0 auto;">Delivering excellence to India's top academic institutions, corporate conglomerates, and resorts.</p>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px; margin-bottom: 25px;">
        @forelse($clients as $client)
          <div class="custom-client-card" style="--card-accent: {{ $client->badge ?: '#1E7E34' }}; --icon-bg: rgba(30, 126, 52, 0.08); --icon-color: {{ $client->badge ?: '#1E7E34' }};">
            <div class="client-icon-wrapper">
              <img src="{{ $client->image_url }}" alt="{{ $client->title }}" class="client-logo">
            </div>
            <h4 class="client-name">{{ $client->title }}</h4>
            <span class="client-sub">{{ $client->subtitle }}</span>
            <span class="client-tagline">{{ $client->description }}</span>
          </div>
        @empty
          <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #64748B;">No clients found.</div>
        @endforelse
      </div>
    </section>

    <!-- SECTION 4: CORPORATE INQUIRY FORM & BHOPAL WORKSHOP MAP -->
    <section class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px 40px 15px;">
      <div style="text-align: center; margin-bottom: 30px;">
        <span style="font-size: 12px; text-transform: uppercase; letter-spacing: 2px; color: var(--primary-red); font-weight: 700;">Direct Quotation</span>
        <h2 style="font-family: var(--font-serif); font-size: 28px; color: var(--charcoal-dark); margin-top: 5px;">Request a Custom Corporate Quotation</h2>
        <p style="color: var(--charcoal-muted); font-size: 14px; max-width: 650px; margin: 0 auto;">Get digital mockups, logo branding proposals, and bulk wholesale rates within 2 hours or visit our studio.</p>
      </div>

      <!-- 2-COLUMN SPLIT: FORM (LEFT) + GOOGLE MAP & STUDIO LOCATION (RIGHT) -->
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; align-items: stretch;" class="contact-split-grid">
        
        <!-- Column 1: Corporate Proposal Request Form -->
        <div style="background: #fff; border: 1px solid #ebdcb8; border-radius: 16px; padding: 32px 28px; box-shadow: 0 6px 20px rgba(0,0,0,0.06); display: flex; flex-direction: column; justify-content: space-between;">
          <div>
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
              <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; color: var(--primary-red); font-weight: 700;">Bulk RFP Form</span>
            </div>
            <h3 style="font-family: var(--font-serif); font-size: 22px; color: var(--charcoal-dark); margin: 0 0 8px 0; font-weight: 600;">Custom Corporate Order</h3>
            <p style="font-size: 13px; color: var(--charcoal-muted); margin-bottom: 20px; line-height: 1.4;">Fill in your details below for bulk wholesale pricing, custom logo embossing, and custom packaging.</p>

            <form class="corporate-form" id="corporateBulkForm" onsubmit="event.preventDefault(); handleProposalSubmit(this);" style="display: flex; flex-direction: column; gap: 14px;">
                @csrf
              <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                  <label for="cName" style="font-weight: 600; font-size: 12px; color: var(--charcoal);">Your Name *</label>
                  <input type="text" id="cName" name="name" required placeholder="Enter full name..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit;">
                </div>
                <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                  <label for="cPhone" style="font-weight: 600; font-size: 12px; color: var(--charcoal);">Mobile / WhatsApp *</label>
                  <input type="tel" id="cPhone" name="phone" required placeholder="10-digit number..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit;">
                </div>
              </div>

              <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                  <label for="cProductDetail" style="font-weight: 600; font-size: 12px; color: var(--charcoal);">Product / Project Details *</label>
                  <input type="text" id="cProductDetail" name="product_name" required value="3-in-1 Executive Corporate Combos" placeholder="e.g. 3-in-1 Combo Box Sets..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; font-weight: 600;">
                </div>
                <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                  <label for="cProduct" style="font-weight: 600; font-size: 12px; color: var(--charcoal);">Product Category *</label>
                  <select id="cProduct" name="category" required style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; background: #fff;">
                    <option value="3-in-1 Executive Combo Sets" selected>3-in-1 Executive Corporate Combos</option>
                    <option value="Executive Diaries & Planners">Executive Diaries &amp; Planners</option>
                    <option value="Personalized Keychains">Personalized Keychains &amp; Keyrings</option>
                    <option value="RFID Card Holders & Wallets">RFID Card Holders &amp; Wallets</option>
                    <option value="Multiple Products Batch">Multiple Products Combined Batch</option>
                  </select>
                </div>
              </div>

              <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                  <label for="cEmail" style="font-weight: 600; font-size: 12px; color: var(--charcoal);">Official Email</label>
                  <input type="email" id="cEmail" name="email" placeholder="yourname@company.com" style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit;">
                </div>
                <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                  <label for="cLocation" style="font-weight: 600; font-size: 12px; color: var(--charcoal);">City / Location</label>
                  <input type="text" id="cLocation" name="location" placeholder="e.g. Bhopal, Indore, Delhi..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit;">
                </div>
              </div>

              <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                  <label for="cCompany" style="font-weight: 600; font-size: 12px; color: var(--charcoal);">Company / Organization *</label>
                  <input type="text" id="cCompany" name="company_name" required placeholder="e.g. DPS Bhopal, Tech Corp..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit;">
                </div>
                <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                  <label for="cQty" style="font-weight: 600; font-size: 12px; color: var(--charcoal);">Expected Quantity *</label>
                  <select id="cQty" name="quantity" required style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; background: #fff;">
                    <option value="25-50 Units">25 - 50 Units</option>
                    <option value="50-100 Units">50 - 100 Units</option>
                    <option value="100-500 Units" selected>100 - 500 Units</option>
                    <option value="500-1000 Units">500 - 1000 Units</option>
                    <option value="1000+ Units">1000+ Units (Institutional Bulk)</option>
                  </select>
                </div>
              </div>

              <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                <label for="cMsg" style="font-weight: 600; font-size: 12px; color: var(--charcoal);">Custom Requirements (Logos, dates)</label>
                <textarea id="cMsg" name="message" style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; height: 85px; resize: vertical; font-family: inherit; font-size: 13px; line-height: 1.5;" placeholder="Describe your branding requirements or specific items needed..."></textarea>
              </div>

              <button type="submit" class="btn-primary" style="width: 100%; padding: 13px; font-size: 14.5px; font-weight: 700; display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 5px; cursor: pointer; border-radius: 8px; box-shadow: 0 4px 15px rgba(227,6,19,0.25);">
                <i data-lucide="send" style="width: 16px; height: 16px;"></i> Submit Proposal Request
              </button>
            </form>
          </div>
        </div>

        <!-- Column 2: Interactive Google Map & Studio Office Details -->
        <div style="background: #fff; border: 1px solid #ebdcb8; padding: 28px; border-radius: 16px; box-shadow: 0 6px 20px rgba(0,0,0,0.06); display: flex; flex-direction: column; justify-content: space-between;">
          <div>
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
              <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; color: var(--accent-gold-dark); font-weight: 700;">Corporate Office &amp; Workshop</span>
            </div>
            <h3 style="font-family: var(--font-serif); font-size: 22px; color: var(--charcoal); margin: 0 0 8px 0; font-weight: 600;">Visit Taupha in Bhopal</h3>
            <p style="font-size: 13px; color: var(--charcoal-muted); margin-bottom: 16px; line-height: 1.4;">Inspect finished corporate sample kits, diary leather swatches, and laser-engraved metal finishes directly at our workshop.</p>
            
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
    </section>
@endsection
