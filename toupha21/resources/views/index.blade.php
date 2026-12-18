@extends('layouts.app')

@section('title', 'Taupha | Premium Luxury Gifting & Curated Hampers')
@section('meta_description', 'Taupha is a premium luxury gifting brand crafting bespoke gourmet hampers, chocolate boxes, and corporate gifts. Custom build your own gift box today.')

@section('content')
<!-- PAGE 1: HOME PAGE -->
<section id="homePage" class="page-section active-page">

  <!-- Hero Slider -->
  <div class="hero-slider">
    <!-- Slide 1: Executive Diaries -->
    <div class="slide active" style="background-image: url('{{ asset('assets/hero_diaries.png') }}');">
      <div class="slide-overlay"></div>
      <div class="slide-content">
        <span class="slide-subtitle">Signature Collection</span>
        <h1 class="slide-title">Executive Diaries &amp; <span>Bespoke Planners</span></h1>
        <p class="slide-desc">Custom leather debossed journals, eco bamboo notebooks, and smart 10,000mAh powerbank organizer diaries personalized with your name &amp; corporate logo.</p>
        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
          <button class="btn-primary" onclick="window.location.href='{{ url('/diaries') }}'">EXPLORE DIARIES</button>
          <button class="btn-gold" onclick="window.location.href='{{ url('/corporate') }}'">BULK ENQUIRY</button>
        </div>
      </div>
    </div>

    <!-- Slide 2: Keychains -->
    <div class="slide" style="background-image: url('{{ asset('assets/hero_keychains.png') }}');">
      <div class="slide-overlay"></div>
      <div class="slide-content">
        <span class="slide-subtitle">Artisanal Craft</span>
        <h1 class="slide-title">Personalized <span>Luxury Keychains</span></h1>
        <p class="slide-desc">Handcrafted full-grain leather loops, heavy brass spinner keyrings, crystal acrylic photo tags, and laser-engraved wooden charms.</p>
        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
          <button class="btn-primary" onclick="window.location.href='{{ url('/keychains') }}'">EXPLORE KEYCHAINS</button>
          <button class="btn-gold" onclick="window.location.href='{{ url('/corporate') }}'">CUSTOM QUOTE</button>
        </div>
      </div>
    </div>

    <!-- Slide 3: Card Holders -->
    <div class="slide" style="background-image: url('{{ asset('assets/hero_card_holders.png') }}');">
      <div class="slide-overlay"></div>
      <div class="slide-content">
        <span class="slide-subtitle">Executive Essential</span>
        <h1 class="slide-title">RFID Pop-Up <span>Card Holders &amp; Wallets</span></h1>
        <p class="slide-desc">Ultra-slim aluminum anti-theft RFID card cases, magnetic genuine leather visiting card wallets, and handcrafted wooden desktop cases.</p>
        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
          <button class="btn-primary" onclick="window.location.href='{{ url('/card-holders') }}'">EXPLORE CARD HOLDERS</button>
          <button class="btn-gold" onclick="window.location.href='{{ url('/corporate') }}'">CORPORATE ORDERS</button>
        </div>
      </div>
    </div>

    <!-- Slide 4: 3-in-1 Executive Combo Sets -->
    <div class="slide" style="background-image: url('{{ asset('assets/hero_3in1_combo.png') }}');">
      <div class="slide-overlay"></div>
      <div class="slide-content">
        <span class="slide-subtitle">The Complete Gift Set</span>
        <h1 class="slide-title">Signature 3-in-1 <span>Executive Combo Sets</span></h1>
        <p class="slide-desc">The ultimate corporate trio: Customized Diary + Metal/Leather Keychain + RFID Card Holder presented in a luxury velvet presentation box.</p>
        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
          <button class="btn-primary" onclick="window.location.href='{{ url('/corporate') }}'">VIEW 3-IN-1 COMBOS</button>
          <button class="btn-gold" onclick="window.location.href='{{ url('/contact') }}'">TALK TO CONCIERGE</button>
        </div>
      </div>
    </div>

    <!-- Dots Navigation -->
    <div class="slider-dots">
      <div class="slider-dot active" onclick="currentSlide(0)"></div>
      <div class="slider-dot" onclick="currentSlide(1)"></div>
      <div class="slider-dot" onclick="currentSlide(2)"></div>
      <div class="slider-dot" onclick="currentSlide(3)"></div>
    </div>
  </div>

  <!-- SECTION 1: THE 3 CORE PILLARS (PRIMARY PRODUCT CATEGORIES) -->
  <div class="section-padding" style="background: var(--bg-white);">
    <div class="container">
      <div style="text-align: center; margin-bottom: 35px;">
        <span class="section-subtitle">Core Specialties</span>
        <h2 class="home-section-title" style="margin-bottom: 8px;">Our 3 Main Signature Products</h2>
        <p style="color: var(--charcoal-muted); font-size: 14.5px; max-width: 650px; margin: 0 auto;">Taupha specializes in high-precision customized Diaries, Keychains, and Card Holders designed for executive gifting, corporate branding, and memorable milestones.</p>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px;">
        @foreach ($pillars as $pillar)
          <div class="fnp-category-card" onclick="window.location.href='{{ url($pillar->link ?: '/diaries') }}'"
            style="background: linear-gradient(180deg, #ffffff, #f7f9fc); border-radius: 12px; border: 1px solid #d4e6f1; padding: 25px 20px; text-align: center; cursor: pointer; transition: all 0.3s ease; box-shadow: var(--shadow-sm); display: flex; flex-direction: column; align-items: center;"
            onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='var(--shadow-md)'"
            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-sm)'">
            <div style="width: 100%; aspect-ratio: 1.1; overflow: hidden; border-radius: 8px; margin-bottom: 15px; position: relative;">
              <img src="{{ $pillar->image_url }}" alt="{{ $pillar->title }}" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;">
              @if ($pillar->badge)
                <span style="position: absolute; top: 10px; left: 10px; background: #2980B9; color: #fff; font-size: 10.5px; font-weight: 700; padding: 4px 10px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px;">{{ $pillar->badge }}</span>
              @endif
            </div>
            <h3 style="font-family: var(--font-serif); font-size: 19px; color: var(--charcoal); margin-bottom: 6px;">{{ $pillar->title }}</h3>
            <p style="font-size: 12.5px; color: var(--charcoal-muted); line-height: 1.5; margin-bottom: 15px;">{{ $pillar->description }}</p>
            <div style="display: flex; align-items: center; gap: 6px; color: #2980B9; font-weight: 600; font-size: 13px; margin-top: auto;">
              <span>{{ $pillar->button_text ?: 'Explore Collection' }}</span>
              <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <!-- SECTION 2: 26 SIGNATURE REAL DIARY MASTERPIECES -->
  <div class="section-padding" style="background: var(--bg-cream); border-top: 1px solid #ebdcb8;">
    <div class="container" style="max-width: 1200px;">
      <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 25px; flex-wrap: wrap; gap: 10px;">
        <div>
          <span class="section-subtitle">100% In-House Factory Catalog</span>
          <h2 class="home-section-title" style="margin-bottom: 0;">26 Signature Real Executive Diary Masterpieces</h2>
        </div>
        <a href="{{ url('/diaries') }}" style="color: var(--primary-red); font-weight: 600; font-size: 14px; text-decoration: none; display: flex; align-items: center; gap: 4px;">
          Explore All 26 Models <i data-lucide="chevron-right" style="width: 16px; height: 16px;"></i>
        </a>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 18px;">
        @foreach ($diaries as $diary)
          <div class="diary-luxury-card" onclick="window.location.href='{{ url($diary->link ?: '/diaries') }}'" style="cursor: pointer;">
            <div class="diary-img-box">
              @if ($diary->badge)
                <span class="diary-badge badge-wood">{{ $diary->badge }}</span>
              @endif
              <img src="{{ $diary->image_url }}" alt="{{ $diary->title }}">
            </div>
            <h4 style="font-size: 14px; font-weight: 600; color: var(--charcoal); margin: 2px 0 4px 0;">{{ $diary->title }}</h4>
            <p style="font-size: 11.5px; color: var(--charcoal-muted); line-height: 1.35; margin-bottom: 8px;">{{ $diary->subtitle ?: $diary->description }}</p>
            @if ($diary->price || $diary->bulk_price)
              <div class="diary-pricing-row">
                <span class="diary-price-retail">{{ $diary->price ?: '' }}</span>
                <span class="diary-price-bulk">{{ $diary->bulk_price ?: '' }}</span>
              </div>
            @endif
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <!-- SECTION 3: FEATURED KEYCHAINS & CARD HOLDERS -->
  <div class="section-padding" style="background: var(--bg-white);">
    <div class="container">
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;" class="split-twin-showcase">

        <!-- Left Twin: Keychains -->
        <div style="background: #f4fbf7; border: 1px solid #d1f2eb; border-radius: 12px; padding: 25px;">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <div>
              <span style="font-size: 11px; text-transform: uppercase; color: #16A085; font-weight: 700; letter-spacing: 1px;">Top Pick</span>
              <h3 style="font-family: var(--font-serif); font-size: 22px; color: var(--charcoal); margin: 2px 0;">Personalized Keychains</h3>
            </div>
            <a href="{{ url('/keychains') }}" style="color: #16A085; font-weight: 600; font-size: 13px; text-decoration: none;">View All &rarr;</a>
          </div>
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            @foreach ($keychainsCards->where('badge', 'Keychains') as $kc)
              <div class="fnp-category-card" onclick="window.location.href='{{ url($kc->link ?: '/keychains') }}'"
                style="background: #fff; border-radius: 8px; border: 1px solid #e0f2ec; padding: 12px; text-align: center; cursor: pointer;">
                <img src="{{ $kc->image_url }}" alt="{{ $kc->title }}" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; margin-bottom: 8px;">
                <h5 style="font-size: 13px; font-weight: 600; margin: 0;">{{ $kc->title }}</h5>
                <span style="font-size: 12px; color: #16A085; font-weight: 700;">{{ $kc->price }}</span>
              </div>
            @endforeach
          </div>
        </div>

        <!-- Right Twin: Card Holders -->
        <div style="background: #fefcf5; border: 1px solid #f9e79f; border-radius: 12px; padding: 25px;">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <div>
              <span style="font-size: 11px; text-transform: uppercase; color: #B7950B; font-weight: 700; letter-spacing: 1px;">Top Pick</span>
              <h3 style="font-family: var(--font-serif); font-size: 22px; color: var(--charcoal); margin: 2px 0;">Luxury Card Holders</h3>
            </div>
            <a href="{{ url('/card-holders') }}" style="color: #B7950B; font-weight: 600; font-size: 13px; text-decoration: none;">View All &rarr;</a>
          </div>
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            @foreach ($keychainsCards->where('badge', 'Card Holders') as $ch)
              <div class="fnp-category-card" onclick="window.location.href='{{ url($ch->link ?: '/card-holders') }}'"
                style="background: #fff; border-radius: 8px; border: 1px solid #faecc1; padding: 12px; text-align: center; cursor: pointer;">
                <img src="{{ $ch->image_url }}" alt="{{ $ch->title }}" style="width: 100%; aspect-ratio: 1; object-fit: contain; border-radius: 4px; margin-bottom: 8px;">
                <h5 style="font-size: 13px; font-weight: 600; margin: 0;">{{ $ch->title }}</h5>
                <span style="font-size: 12px; color: #B7950B; font-weight: 700;">{{ $ch->price }}</span>
              </div>
            @endforeach
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- SECTION 4: SIGNATURE 3-IN-1 EXECUTIVE COMBOS -->
  <div class="section-padding" style="background: #1B2631; color: #fff;">
    <div class="container">
      <div style="text-align: center; margin-bottom: 35px;">
        <span style="color: var(--accent-gold); font-size: 12px; text-transform: uppercase; letter-spacing: 2px; font-weight: 700;">Flagship Corporate Sets</span>
        <h2 style="font-family: var(--font-serif); font-size: 28px; color: #fff; margin: 6px 0 10px 0;">Signature 3-in-1 Executive Combos</h2>
        <p style="color: rgba(255,255,255,0.8); font-size: 14px; max-width: 650px; margin: 0 auto;">Our most requested corporate gifting boxes combining all 3 hero products: Custom Diary + Personalized Keychain + RFID Card Holder in a rigid velvet presentation box.</p>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px;">
        @foreach ($combos as $combo)
          <div style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.15); border-radius: 10px; padding: 20px; text-align: center; display: flex; flex-direction: column; align-items: center;">
            <img src="{{ $combo->image_url }}" alt="{{ $combo->title }}" style="width: 100%; aspect-ratio: 1.1; object-fit: cover; border-radius: 6px; margin-bottom: 12px;">
            <h4 style="color: #fff; font-size: 16px; margin-bottom: 4px;">{{ $combo->title }}</h4>
            <p style="font-size: 12px; color: rgba(255,255,255,0.7); margin-bottom: 12px; line-height: 1.4;">{{ $combo->subtitle ?: $combo->description }}</p>
            <div style="color: var(--accent-gold); font-weight: 700; font-size: 15px; margin-bottom: 12px;">{{ $combo->price }}</div>
            <button class="btn-gold" style="width: 100%; font-size: 12px; padding: 10px;"
              onclick="openCorporateInquiry('{{ addslashes($combo->title) }}', '{{ $combo->image_url }}', '{{ addslashes($combo->description ?: 'Custom quote for ' . $combo->title) }}')">{{ $combo->button_text ?: 'Request Proposal' }}</button>
          </div>
        @endforeach
      </div>
    </div>
  </div>
    </div>
  </div>

  <!-- SECTION 5: OUR PAST WORK & DELIVERED PROJECTS -->
  <div class="section-padding" style="background: var(--bg-white); border-top: 1px solid #ebdcb8;" id="past-work">
    <div class="container">
      <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 25px; flex-wrap: wrap; gap: 10px;">
        <div>
          <span class="section-subtitle">Real Execution</span>
          <h2 class="home-section-title" style="margin-bottom: 0;">Our Past Work &amp; Custom Orders</h2>
        </div>
        <a href="{{ url('/about') }}#past-work" style="color: var(--primary-red); font-weight: 600; font-size: 14px; text-decoration: none; display: flex; align-items: center; gap: 4px;">
          View Full Portfolio <i data-lucide="chevron-right" style="width: 16px; height: 16px;"></i>
        </a>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px;">
        @foreach ($pastWorks as $pw)
          <div style="background: #fff; border: 1px solid #ebdcb8; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <div style="height: 180px; overflow: hidden;">
              <img src="{{ $pw->image_url }}" alt="{{ $pw->title }}" style="width: 100%; height: 100%; object-fit: cover; object-position: center;">
            </div>
            <div style="padding: 16px;">
              <span style="font-size: 10.5px; text-transform: uppercase; color: var(--primary-red); font-weight: 700;">{{ $pw->badge ?: 'Corporate Gift Set' }}</span>
              <h4 style="font-family: var(--font-serif); font-size: 16px; margin: 4px 0;">{{ $pw->title }}</h4>
              <p style="font-size: 12px; color: var(--charcoal-muted); line-height: 1.4;">{{ $pw->subtitle ?: $pw->description }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <!-- SECTION 6: OUR ESTEEMED CLIENTS -->
  <div class="section-padding" style="background: var(--bg-cream); border-top: 1px solid #ebdcb8;" id="clients">
    <div class="container">
      <div style="text-align: center; margin-bottom: 35px;">
        <span class="section-subtitle">Trusted By Industry Leaders</span>
        <h2 class="home-section-title">Our Esteemed Clients</h2>
        <p style="color: var(--charcoal-muted); font-size: 14.5px; max-width: 650px; margin: 0 auto;">Trusted by renowned educational institutions, luxury resorts, professional associations, and corporate enterprises across India.</p>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px;">
        @foreach ($clients as $client)
          <div class="custom-client-card" style="--card-accent: {{ $client->badge ?: '#1E7E34' }}; --icon-bg: rgba(30, 126, 52, 0.08); --icon-color: {{ $client->badge ?: '#1E7E34' }};">
            <div class="client-icon-wrapper">
              <img src="{{ $client->image_url }}" alt="{{ $client->title }}" class="client-logo">
            </div>
            <h4 class="client-name">{{ $client->title }}</h4>
            <span class="client-sub">{{ $client->subtitle }}</span>
            <span class="client-tagline">{{ $client->description }}</span>
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <!-- SECTION 6.5: LIVE INTERACTIVE TESTIMONIALS SLIDER -->
  <div class="section-padding testimonial-section" id="testimonials">
    <div class="container">
      <div style="text-align: center; margin-bottom: 35px;">
        <span class="section-subtitle">Verified Client Experiences</span>
        <h2 class="home-section-title">What Our Partners Say</h2>
        <p style="color: var(--charcoal-muted); font-size: 14.5px; max-width: 650px; margin: 0 auto;">Discover why top educational institutions, hospitality resorts, and corporate enterprises across India trust Taupha for custom gifting.</p>
      </div>

      <div class="testimonial-carousel-container" id="testimonialCarouselContainer">
        <!-- Navigation Buttons -->
        <button class="testimonial-nav-btn testimonial-nav-prev" id="testimonialPrevBtn" aria-label="Previous Testimonial">
          <i data-lucide="chevron-left" style="width: 20px; height: 20px;"></i>
        </button>
        <button class="testimonial-nav-btn testimonial-nav-next" id="testimonialNextBtn" aria-label="Next Testimonial">
          <i data-lucide="chevron-right" style="width: 20px; height: 20px;"></i>
        </button>

        <!-- Slider Track -->
        <div class="testimonial-track-wrapper">
          <div class="testimonial-track" id="testimonialTrack">
            @foreach ($testimonials as $t)
              <div class="testimonial-slide">
                <div class="testimonial-card-premium">
                  <div class="testimonial-card-header">
                    <div class="testimonial-stars">
                      <i data-lucide="star" style="fill: #F1C40F; width: 18px; height: 18px;"></i>
                      <i data-lucide="star" style="fill: #F1C40F; width: 18px; height: 18px;"></i>
                      <i data-lucide="star" style="fill: #F1C40F; width: 18px; height: 18px;"></i>
                      <i data-lucide="star" style="fill: #F1C40F; width: 18px; height: 18px;"></i>
                      <i data-lucide="star" style="fill: #F1C40F; width: 18px; height: 18px;"></i>
                    </div>
                    <span class="testimonial-verified-badge"><i data-lucide="check-circle" style="width: 14px; height: 14px;"></i> Verified Bulk Client</span>
                  </div>
                  <blockquote class="testimonial-body">
                    "{{ $t->description }}"
                  </blockquote>
                  <div class="testimonial-author-row">
                    <div class="testimonial-author-avatar">
                      <img src="{{ $t->image_url }}" alt="{{ $t->title }}">
                    </div>
                    <div class="testimonial-author-details">
                      <span class="testimonial-author-name">{{ $t->subtitle }}</span>
                      <span class="testimonial-author-org">{{ $t->title }}</span>
                      @if ($t->badge)
                        <span class="testimonial-order-tag">{{ $t->badge }}</span>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>

        <div class="testimonial-dots" id="testimonialDots"></div>
      </div>
    </div>
  </div>

  <!-- SECTION 7: ABOUT TAUPHA & PROUD MEMBER -->
  <div class="section-padding" style="background: #fff; border-top: 1px solid #ebdcb8;">
    <div class="container" style="max-width: 1200px;">
      <div style="background: #FFFFFF; border: 1px solid #E8DCBF; border-radius: 20px; padding: 40px; box-shadow: 0 15px 40px rgba(42, 32, 21, 0.08);">
        <div style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 40px; align-items: center;" class="about-hero-split">

          <!-- Left Side: Visual Imagery -->
          <div style="position: relative;">
            <div style="border-radius: 16px; overflow: hidden; box-shadow: 0 12px 30px rgba(0,0,0,0.12); border: 2px solid var(--accent-gold); position: relative; height: 380px; background: #1B2631;">
              <img src="{{ asset('assets/hero_3in1_combo_square.png') }}" alt="Taupha Bespoke Gifting &amp; Craftsmanship" style="width: 100%; height: 100%; object-fit: cover;">

              <div style="position: absolute; top: 16px; left: 16px; background: rgba(26, 26, 26, 0.85); backdrop-filter: blur(8px); color: var(--accent-gold); padding: 6px 14px; border-radius: 20px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; border: 1px solid rgba(201, 160, 80, 0.4); display: flex; align-items: center; gap: 6px;">
                <i data-lucide="sparkles" style="width: 13px; height: 13px;"></i> Bespoke Craftsmanship
              </div>

              <div style="position: absolute; bottom: 16px; left: 16px; right: 16px; background: rgba(255, 255, 255, 0.94); backdrop-filter: blur(8px); padding: 12px 16px; border-radius: 10px; border: 1px solid #ebdcb8; display: flex; align-items: center; gap: 12px;">
                <div style="width: 36px; height: 36px; border-radius: 50%; background: var(--primary-red); color: #fff; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                  <i data-lucide="award" style="width: 18px; height: 18px;"></i>
                </div>
                <div>
                  <strong style="font-size: 13px; color: #1A1A1A; display: block; line-height: 1.2;">Taupha &amp; Momento Customs</strong>
                  <span style="font-size: 11px; color: #64748B;">Specialists in Diaries, Keychains &amp; Card Holders</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Right Side: Philosophy Text -->
          <div>
            <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(201, 160, 80, 0.12); color: var(--accent-gold-dark); padding: 6px 16px; border-radius: 20px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 12px;">
              <i data-lucide="sparkles" style="width: 14px; height: 14px;"></i> The Taupha Philosophy
            </div>

            <h2 style="font-family: var(--font-serif); font-size: 28px; color: #1A1A1A; margin: 0 0 16px 0; line-height: 1.25;">
              "Where Every Gift Tells a Story of Gratitude and Goodwill"
            </h2>

            <p style="font-family: var(--font-serif); font-size: 17.5px; line-height: 1.75; color: #334155; font-style: italic; margin-bottom: 22px;">
              "At Taupha, we're not just in the business of gifting; we're in the business of creating unforgettable moments. Our passion is to turn ordinary occasions into extraordinary memories through thoughtfully curated gifts."
            </p>

            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; padding-top: 15px; border-top: 1px solid #ebdcb8;">
              <div>
                <h4 style="font-family: var(--font-serif); font-size: 19px; font-weight: 700; color: #1A1A1A; margin: 0 0 2px 0;">Jatin Modi</h4>
                <span style="font-size: 12px; color: var(--accent-gold-dark); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Founder &amp; Managing Director</span>
              </div>

              <a href="tel:+918103078011" style="display: inline-flex; align-items: center; gap: 8px; background: rgba(227, 6, 19, 0.08); color: var(--primary-red); padding: 8px 18px; border-radius: 25px; text-decoration: none; font-weight: 700; font-size: 13.5px; border: 1px solid rgba(227, 6, 19, 0.2);">
                <i data-lucide="phone" style="width: 15px; height: 15px;"></i> +91 81030 78011
              </a>
            </div>
          </div>

        </div>

        <!-- Proud Member Bar -->
        <div style="border-top: 1px solid #E8DCBF; padding-top: 28px; margin-top: 35px; text-align: center;">
          <span style="font-size: 13px; text-transform: uppercase; letter-spacing: 2px; font-weight: 800; color: #8C7B5D; display: block; margin-bottom: 20px;">Affiliated &amp; Proud Member</span>

          <div style="display: flex; justify-content: center; align-items: center; gap: 24px; flex-wrap: wrap;">
            <!-- BNI Bhopal -->
            <div style="background: #FFF; border: 2px solid #E74C3C; border-radius: 14px; padding: 14px 28px; display: inline-flex; align-items: center; gap: 16px; box-shadow: 0 6px 20px rgba(231, 76, 60, 0.12); min-width: 250px;">
              <div style="background: linear-gradient(135deg, #E74C3C 0%, #C0392B 100%); color: #FFF; width: 52px; height: 52px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 19px;">BNI</div>
              <div style="text-align: left;">
                <strong style="font-size: 17px; color: #C0392B; display: block; line-height: 1.2; font-weight: 800;">BNI BHOPAL</strong>
                <span style="font-size: 12.5px; color: #64748B; font-weight: 500;">Business Network Intl</span>
              </div>
            </div>

            <!-- Rotary -->
            <div style="background: #FFF; border: 2px solid #0B5CAB; border-radius: 14px; padding: 14px 28px; display: inline-flex; align-items: center; gap: 16px; box-shadow: 0 6px 20px rgba(11, 92, 171, 0.12); min-width: 250px;">
              <div style="background: linear-gradient(135deg, #0B5CAB 0%, #002D62 100%); color: #FFF; width: 52px; height: 52px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2.5px solid #F1C40F;">
                <i data-lucide="cog" style="width: 28px; height: 28px; color: #F1C40F;"></i>
              </div>
              <div style="text-align: left;">
                <strong style="font-size: 17px; color: #0B5CAB; display: block; line-height: 1.2; font-weight: 800;">ROTARY</strong>
                <span style="font-size: 12.5px; color: #64748B; font-weight: 500;">Rotary International</span>
              </div>
            </div>

            <!-- JCI -->
            <div style="background: #FFF; border: 2px solid #0077B5; border-radius: 14px; padding: 14px 28px; display: inline-flex; align-items: center; gap: 16px; box-shadow: 0 6px 20px rgba(0, 119, 181, 0.12); min-width: 250px;">
              <div style="background: linear-gradient(135deg, #0097D8 0%, #0077B5 100%); color: #FFF; width: 52px; height: 52px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 19px;">JCI</div>
              <div style="text-align: left;">
                <strong style="font-size: 17px; color: #0077B5; display: block; line-height: 1.2; font-weight: 800;">JCI</strong>
                <span style="font-size: 12.5px; color: #64748B; font-weight: 500;">Junior Chamber Intl</span>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- SECTION 8: OUR TEAM -->
  <div class="section-padding" style="background: var(--bg-cream); border-top: 1px solid #ebdcb8;">
    <div class="container" style="max-width: 1000px;">
      <div style="text-align: center; margin-bottom: 30px;">
        <span class="section-subtitle">Dedicated Professionals</span>
        <h2 class="home-section-title">Our Team</h2>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px;">
        @foreach ($team as $member)
          <div style="background: #fff; border: 1px solid #ebdcb8; border-radius: 12px; padding: 25px 20px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.04);">
            <div style="width: 100px; height: 100px; border-radius: 50%; overflow: hidden; border: 3px solid {{ $member->badge ?: 'var(--accent-gold)' }}; margin: 0 auto 12px auto;">
              <img src="{{ $member->image_url }}" alt="{{ $member->title }}" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <h4 style="font-family: var(--font-serif); font-size: 18px; color: var(--charcoal-dark); margin-bottom: 2px;">{{ $member->title }}</h4>
            <span style="font-size: 12px; font-weight: 700; color: {{ $member->badge ?: 'var(--accent-gold-dark)' }}; display: block;">{{ $member->subtitle }}</span>
            @if ($member->description)
              <span style="font-size: 11px; color: var(--charcoal-muted); display: block; margin-bottom: 8px;">{{ $member->description }}</span>
            @endif
            @if ($member->price)
              <a href="{{ $member->link ?: 'tel:' . preg_replace('/[^0-9+]/', '', $member->price) }}" style="font-size: 12.5px; font-weight: 700; color: var(--primary-red); text-decoration: none;">
                {{ $member->price }}
              </a>
            @endif
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <!-- SECTION 9: BULK ORDER PROMO BANNER -->
  <div class="section-padding" style="background: #fff; border-top: 1px solid #ebdcb8; border-bottom: 1px solid #ebdcb8;">
    <div class="container">
      <div class="promo-banner-layout" style="direction: rtl;">
        <div class="promo-banner-img">
          <img src="{{ asset('assets/hero_3in1_combo_square.png') }}" alt="Bulk Corporate Diaries, Keychains &amp; Card Holders">
        </div>
        <div class="promo-banner-content" style="direction: ltr;">
          <span style="color: var(--accent-gold); font-size: 12px; text-transform: uppercase; font-weight: 700; letter-spacing: 1px;">Corporate Solutions</span>
          <h2 class="promo-banner-title">Need Customized Diaries, Keychains or Card Holders in Bulk?</h2>
          <p class="promo-banner-desc" style="font-size: 14.5px; color: var(--charcoal-muted); margin-bottom: 20px;">Get specialized corporate volume discounts, co-branded logo stamping, and fast priority production for all your business events and employee gifting.</p>
          <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <button class="btn-primary" onclick="window.location.href='{{ url('/corporate') }}'">Submit Corporate Request</button>
            <button class="btn-gold" onclick="window.location.href='https://wa.me/919340873131'">Contact On WhatsApp</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- SECTION 10: REQUEST PROPOSAL & VISIT OUR BHOPAL STUDIO (FORM SAVES TO DATABASE) -->
  <div class="section-padding" style="background: var(--bg-cream); border-top: 1px solid #ebdcb8;" id="contact-section">
    <div class="container" style="max-width: 1200px;">
      <div style="text-align: center; margin-bottom: 35px;">
        <span class="section-subtitle">Get In Touch</span>
        <h2 class="home-section-title">Request Custom Proposal &amp; Visit Studio</h2>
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

            <!-- Form submitting to Laravel /inquiry endpoint -->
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
                  <input type="text" name="product_name" required value="3-in-1 Executive Combos &amp; Custom Gifts" placeholder="e.g. 3-in-1 Gift Box Set..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none; font-weight: 600;">
                </div>
                <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                  <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Interested Category *</label>
                  <select name="category" required style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; background: #fff; outline: none;">
                    <option value="3-in-1 Executive Combos" selected>3-in-1 Executive Combos (Diary + Keychain + Card Holder)</option>
                    <option value="Executive Diaries &amp; Planners">Executive Diaries &amp; Planners</option>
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
  </div>

</section>
@endsection
