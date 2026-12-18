@extends('layouts.app')

@section('title', 'About Us | Taupha &amp; Momento Customs')

@push('styles')
<style>
.about-hero {
      background: linear-gradient(135deg, #1A1A1A 0%, #2A2015 100%);
      color: #fff;
      padding: 60px 20px;
      text-align: center;
      position: relative;
    }

    .about-hero-title {
      font-family: var(--font-serif);
      font-size: 38px;
      color: var(--accent-gold);
      margin-bottom: 12px;
    }

    .about-hero-desc {
      font-size: 16px;
      color: #D1D5DB;
      max-width: 750px;
      margin: 0 auto;
      line-height: 1.6;
    }

    .quote-paper-card {
      background: #fff;
      border: 1px solid #ebdcb8;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
      padding: 40px 35px;
      position: relative;
      background-image: radial-gradient(#e5e7eb 1px, transparent 1px);
      background-size: 20px 20px;
    }

    .quote-text {
      font-family: var(--font-serif);
      font-size: 20px;
      line-height: 1.8;
      color: #2D3748;
      font-style: italic;
      margin-bottom: 25px;
      text-align: center;
    }

    .proud-member-bar {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 25px;
      flex-wrap: wrap;
      margin-top: 30px;
      padding-top: 25px;
      border-top: 2px dashed #ebdcb8;
    }

    .member-badge-pill {
      background: #2b3a55;
      color: #fff;
      padding: 6px 18px;
      border-radius: 20px;
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 1px;
      text-transform: uppercase;
    }

    .member-logo-chip {
      background: #fff;
      border: 1px solid #d1d5db;
      border-radius: 8px;
      padding: 8px 16px;
      font-weight: 700;
      font-size: 14px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
    }

    .team-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 25px;
      margin-top: 35px;
    }

    .team-card {
      background: #fff;
      border: 1px solid #ebdcb8;
      border-radius: 16px;
      padding: 30px 20px;
      text-align: center;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
      transition: all 0.3s ease;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .team-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
      border-color: var(--accent-gold);
    }

    .team-avatar {
      width: 140px;
      height: 140px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid var(--accent-gold);
      margin-bottom: 18px;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
    }

    .client-logo-card {
      background: #fff;
      border: 1px solid #ebdcb8;
      border-radius: 12px;
      padding: 20px 15px;
      text-align: center;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.04);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 120px;
      transition: all 0.3s ease;
    }

    .client-logo-card:hover {
      transform: translateY(-4px);
      border-color: var(--primary-red);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }

    .past-work-card {
      background: #fff;
      border: 1px solid #ebdcb8;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
      transition: all 0.3s ease;
    }

    .past-work-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
    }
</style>
@endpush

@section('content')
<!-- About Hero Banner -->
<section class="about-hero">
  <div class="container">
    <span style="color: var(--accent-gold-light); font-size: 13px; text-transform: uppercase; letter-spacing: 2px; font-weight: 700;">Welcome to Taupha</span>
    <h1 class="about-hero-title">About Us</h1>
    <p class="about-hero-desc">Taupha &amp; Momento Customs — Where every gift tells a story of gratitude, appreciation, and goodwill.</p>
  </div>
</section>

<!-- SECTION 1: ABOUT US QUOTE & BRAND STORY (WIDE 1200PX 2-COLUMN LUXURY LAYOUT) -->
<section class="section-padding" style="padding-top: 50px;">
      <div class="container" style="max-width: 1200px;">

        <div
          style="background: #FFFFFF; border: 1px solid #E8DCBF; border-radius: 20px; padding: 40px; box-shadow: 0 15px 40px rgba(42, 32, 21, 0.08);">

          <div style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 40px; align-items: center;"
            class="about-hero-split">

            <!-- Left Side: Visual Imagery & Craftsmanship Card -->
            <div style="position: relative;">
              <div
                style="border-radius: 16px; overflow: hidden; box-shadow: 0 12px 30px rgba(0,0,0,0.12); border: 2px solid var(--accent-gold); position: relative; height: 380px; background: #1B2631;">
                <img src="{{ asset('assets/hero_3in1_combo_square.png') }}" alt="Taupha Bespoke Gifting & Craftsmanship"
                  style="width: 100%; height: 100%; object-fit: cover;">

                <!-- Top floating badge -->
                <div
                  style="position: absolute; top: 16px; left: 16px; background: rgba(26, 26, 26, 0.85); backdrop-filter: blur(8px); color: var(--accent-gold); padding: 6px 14px; border-radius: 20px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; border: 1px solid rgba(201, 160, 80, 0.4); display: flex; align-items: center; gap: 6px;">
                  <i data-lucide="sparkles" style="width: 13px; height: 13px;"></i> Bespoke Craftsmanship
                </div>

                <!-- Bottom overlay badge -->
                <div
                  style="position: absolute; bottom: 16px; left: 16px; right: 16px; background: rgba(255, 255, 255, 0.94); backdrop-filter: blur(8px); padding: 12px 16px; border-radius: 10px; border: 1px solid #ebdcb8; display: flex; align-items: center; gap: 12px;">
                  <div
                    style="width: 36px; height: 36px; border-radius: 50%; background: var(--primary-red); color: #fff; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i data-lucide="award" style="width: 18px; height: 18px;"></i>
                  </div>
                  <div>
                    <strong style="font-size: 13px; color: #1A1A1A; display: block; line-height: 1.2;">Taupha &amp;
                      Momento Customs</strong>
                    <span style="font-size: 11px; color: #64748B;">Specialists in Diaries, Keychains &amp; Card
                      Holders</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Right Side: Philosophy Text & Founder Signature -->
            <div>
              <div
                style="display: inline-flex; align-items: center; gap: 8px; background: rgba(201, 160, 80, 0.12); color: var(--accent-gold-dark); padding: 6px 16px; border-radius: 20px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 12px;">
                <i data-lucide="sparkles" style="width: 14px; height: 14px;"></i> The Taupha Philosophy
              </div>

              <h2
                style="font-family: var(--font-serif); font-size: 28px; color: #1A1A1A; margin: 0 0 16px 0; line-height: 1.25;">
                "Where Every Gift Tells a Story of Gratitude and Goodwill"</h2>

              <p
                style="font-family: var(--font-serif); font-size: 17.5px; line-height: 1.75; color: #334155; font-style: italic; margin-bottom: 22px; position: relative;">
                "At Taupha, we're not just in the business of gifting; we're in the business of creating unforgettable
                moments. Our passion is to turn ordinary occasions into extraordinary memories through thoughtfully
                curated gifts. With a touch of elegance and a dash of creativity, we craft each present to convey your
                appreciation, celebrate your partnerships, and strengthen your connections."
              </p>

              <!-- Founder Credit & Contact -->
              <div
                style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; padding-top: 15px; border-top: 1px solid #ebdcb8;">
                <div>
                  <h4
                    style="font-family: var(--font-serif); font-size: 19px; font-weight: 700; color: #1A1A1A; margin: 0 0 2px 0;">
                    Jatin Modi</h4>
                  <span
                    style="font-size: 12px; color: var(--accent-gold-dark); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Founder
                    &amp; Managing Director</span>
                </div>

                <a href="tel:+918103078011"
                  style="display: inline-flex; align-items: center; gap: 8px; background: rgba(227, 6, 19, 0.08); color: var(--primary-red); padding: 8px 18px; border-radius: 25px; text-decoration: none; font-weight: 700; font-size: 13.5px; border: 1px solid rgba(227, 6, 19, 0.2); transition: all 0.3s ease;">
                  <i data-lucide="phone" style="width: 15px; height: 15px;"></i> +91 81030 78011
                </a>
              </div>
            </div>

          </div>

          <!-- Bottom Full-Width Affiliated & Proud Member Bar -->
          <div style="border-top: 1px solid #E8DCBF; padding-top: 28px; margin-top: 35px; text-align: center;">
            <span
              style="font-size: 13px; text-transform: uppercase; letter-spacing: 2px; font-weight: 800; color: #8C7B5D; display: block; margin-bottom: 20px;">Affiliated
              &amp; Proud Member</span>

            <div style="display: flex; justify-content: center; align-items: center; gap: 24px; flex-wrap: wrap;">
              <!-- BNI Bhopal Badge -->
              <div
                style="background: #FFF; border: 2px solid #E74C3C; border-radius: 14px; padding: 14px 28px; display: inline-flex; align-items: center; gap: 16px; box-shadow: 0 6px 20px rgba(231, 76, 60, 0.12); min-width: 250px; transition: transform 0.2s, box-shadow 0.2s;"
                onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 25px rgba(231, 76, 60, 0.2)';"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 6px 20px rgba(231, 76, 60, 0.12)';">
                <div
                  style="background: linear-gradient(135deg, #E74C3C 0%, #C0392B 100%); color: #FFF; width: 52px; height: 52px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 19px; letter-spacing: 0.5px; box-shadow: 0 4px 10px rgba(231, 76, 60, 0.3); flex-shrink: 0;">
                  BNI</div>
                <div style="text-align: left;">
                  <strong style="font-size: 17px; color: #C0392B; display: block; line-height: 1.2; font-weight: 800; letter-spacing: 0.5px;">BNI
                    BHOPAL</strong>
                  <span style="font-size: 12.5px; color: #64748B; font-weight: 500;">Business Network Intl</span>
                </div>
              </div>

              <!-- Rotary Badge -->
              <div
                style="background: #FFF; border: 2px solid #0B5CAB; border-radius: 14px; padding: 14px 28px; display: inline-flex; align-items: center; gap: 16px; box-shadow: 0 6px 20px rgba(11, 92, 171, 0.12); min-width: 250px; transition: transform 0.2s, box-shadow 0.2s;"
                onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 25px rgba(11, 92, 171, 0.2)';"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 6px 20px rgba(11, 92, 171, 0.12)';">
                <div
                  style="background: linear-gradient(135deg, #0B5CAB 0%, #002D62 100%); color: #FFF; width: 52px; height: 52px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(11, 92, 171, 0.3); border: 2.5px solid #F1C40F; flex-shrink: 0;">
                  <i data-lucide="cog" style="width: 28px; height: 28px; color: #F1C40F;"></i>
                </div>
                <div style="text-align: left;">
                  <strong style="font-size: 17px; color: #0B5CAB; display: block; line-height: 1.2; font-weight: 800; letter-spacing: 0.5px;">ROTARY</strong>
                  <span style="font-size: 12.5px; color: #64748B; font-weight: 500;">Rotary International</span>
                </div>
              </div>

              <!-- JCI Badge -->
              <div
                style="background: #FFF; border: 2px solid #0077B5; border-radius: 14px; padding: 14px 28px; display: inline-flex; align-items: center; gap: 16px; box-shadow: 0 6px 20px rgba(0, 119, 181, 0.12); min-width: 250px; transition: transform 0.2s, box-shadow 0.2s;"
                onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 25px rgba(0, 119, 181, 0.2)';"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 6px 20px rgba(0, 119, 181, 0.12)';">
                <div
                  style="background: linear-gradient(135deg, #0097D8 0%, #0077B5 100%); color: #FFF; width: 52px; height: 52px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 19px; letter-spacing: 0.5px; box-shadow: 0 4px 10px rgba(0, 119, 181, 0.3); flex-shrink: 0;">
                  JCI</div>
                <div style="text-align: left;">
                  <strong style="font-size: 17px; color: #0077B5; display: block; line-height: 1.2; font-weight: 800; letter-spacing: 0.5px;">JCI</strong>
                  <span style="font-size: 12.5px; color: #64748B; font-weight: 500;">Junior Chamber Intl</span>
                </div>
              </div>
            </div>
          </div>

        </div>

        <!-- 4 Core Pillars of Excellence -->
        <div
          style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-top: 40px;">
          <div
            style="background: #FFF; border: 1px solid #ebdcb8; border-radius: 12px; padding: 20px 16px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.03);">
            <i data-lucide="gem" style="width: 24px; height: 24px; color: var(--accent-gold); margin-bottom: 10px;"></i>
            <h4 style="font-size: 14px; font-weight: 700; color: #1A1A1A; margin-bottom: 4px;">Precision Craftsmanship
            </h4>
            <p style="font-size: 12px; color: #64748B; margin: 0; line-height: 1.4;">Debossing, laser engraving &amp;
              metallic foil finishing.</p>
          </div>
          <div
            style="background: #FFF; border: 1px solid #ebdcb8; border-radius: 12px; padding: 20px 16px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.03);">
            <i data-lucide="package-check" style="width: 24px; height: 24px; color: #27AE60; margin-bottom: 10px;"></i>
            <h4 style="font-size: 14px; font-weight: 700; color: #1A1A1A; margin-bottom: 4px;">Luxury Presentation</h4>
            <p style="font-size: 12px; color: #64748B; margin: 0; line-height: 1.4;">Rigid velvet-lined box sets
              designed to make a statement.</p>
          </div>
          <div
            style="background: #FFF; border: 1px solid #ebdcb8; border-radius: 12px; padding: 20px 16px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.03);">
            <i data-lucide="clock" style="width: 24px; height: 24px; color: #2980B9; margin-bottom: 10px;"></i>
            <h4 style="font-size: 14px; font-weight: 700; color: #1A1A1A; margin-bottom: 4px;">Swift Production</h4>
            <p style="font-size: 12px; color: #64748B; margin: 0; line-height: 1.4;">Express batch processing for urgent
              corporate deadlines.</p>
          </div>
          <div
            style="background: #FFF; border: 1px solid #ebdcb8; border-radius: 12px; padding: 20px 16px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.03);">
            <i data-lucide="shield-check"
              style="width: 24px; height: 24px; color: var(--primary-red); margin-bottom: 10px;"></i>
            <h4 style="font-size: 14px; font-weight: 700; color: #1A1A1A; margin-bottom: 4px;">Pan-India Delivery</h4>
            <p style="font-size: 12px; color: #64748B; margin: 0; line-height: 1.4;">Safe and tracked delivery to
              offices &amp; campuses nationwide.</p>
          </div>
        </div>

      </div>
    </section>

    <!-- SECTION 2: OUR TEAM -->
    <section class="section-padding"
      style="background: #fff; border-top: 1px solid #ebdcb8; border-bottom: 1px solid #ebdcb8;" id="team">
      <div class="container" style="max-width: 1100px;">
        <div style="text-align: center; margin-bottom: 35px;">
          <span class="section-subtitle">Leadership &amp; Execution</span>
          <h2 style="font-family: var(--font-serif); font-size: 32px; color: var(--charcoal-dark); margin-top: 5px;">Our
            Team</h2>
          <p style="color: var(--charcoal-muted); font-size: 14.5px; max-width: 600px; margin: 0 auto;">Meet the
            dedicated minds behind Taupha &amp; Momento Customs powering every order to perfection.</p>
        </div>

        <div class="team-grid">
          @foreach ($team as $member)
            <div class="team-card" style="border-top: 4px solid {{ $member->badge ?: 'var(--accent-gold)' }};">
              <div
                style="width: 140px; height: 140px; border-radius: 50%; overflow: hidden; border: 4px solid {{ $member->badge ?: 'var(--accent-gold)' }}; margin-bottom: 18px; box-shadow: 0 6px 15px rgba(0,0,0,0.1); position: relative;">
                <img src="{{ $member->image_url }}" alt="{{ $member->title }}"
                  style="width: 100%; height: 100%; object-fit: cover;">
              </div>
              <h3
                style="font-family: var(--font-serif); font-size: 22px; color: var(--charcoal-dark); margin-bottom: 4px;">
                {{ $member->title }}</h3>
              <span style="font-size: 13px; font-weight: 700; color: {{ $member->badge ?: 'var(--accent-gold-dark)' }}; margin-bottom: 2px;">{{ $member->subtitle }}</span>
              @if ($member->description)
                <span style="font-size: 12px; color: var(--charcoal-muted); margin-bottom: 15px;">{{ $member->description }}</span>
              @endif

              @if ($member->price)
                <a href="{{ $member->link ?: 'tel:' . preg_replace('/[^0-9+]/', '', $member->price) }}"
                  style="display: inline-flex; align-items: center; gap: 6px; color: var(--primary-red); font-weight: 700; font-size: 14px; text-decoration: none; background: rgba(227, 6, 19, 0.06); padding: 8px 18px; border-radius: 20px; transition: background 0.2s;">
                  <i data-lucide="phone" style="width: 14px; height: 14px;"></i> {{ $member->price }}
                </a>
              @endif
            </div>
          @endforeach
        </div>

      </div>
    </section>

    <!-- SECTION 3: OUR CLIENTS -->
    <section class="section-padding" id="clients">
      <div class="container" style="max-width: 1150px;">
        <div style="text-align: center; margin-bottom: 35px;">
          <span class="section-subtitle">Trusted Partnerships</span>
          <h2 style="font-family: var(--font-serif); font-size: 32px; color: var(--charcoal-dark); margin-top: 5px;">Our
            Clients</h2>
          <p style="color: var(--charcoal-muted); font-size: 14.5px; max-width: 650px; margin: 0 auto;">We manufacture
            and deliver bespoke corporate gifting and merchandise for top institutions, universities, and enterprises
            across India.</p>
        </div>

        <div
          style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px; margin-bottom: 35px;">

          <!-- Client 1: DPS Rau Indore -->
          <div class="custom-client-card"
            style="--card-accent: #1E7E34; --icon-bg: rgba(30, 126, 52, 0.08); --icon-color: #1E7E34;">
            <div class="client-icon-wrapper">
              <img src="{{ asset('assets/Logo/dps-rau-indore.webp') }}" alt="Delhi Public School Rau Indore Logo" class="client-logo">
            </div>

            <h4 class="client-name">Delhi Public School</h4>
            <span class="client-sub">Rau Indore</span>
            <span class="client-tagline">Premier Educational Institution</span>
          </div>

          <!-- Client 2: DPS Bhopal -->
          <div class="custom-client-card"
            style="--card-accent: #155724; --icon-bg: rgba(21, 87, 36, 0.08); --icon-color: #155724;">
            <div class="client-icon-wrapper">
              <img src="{{ asset('assets/Logo/dps-rau-indore.webp') }}" alt="Delhi Public School Rau Indore Logo" class="client-logo">
            </div>
            <h4 class="client-name">Delhi Public School</h4>
            <span class="client-sub">Bhopal</span>
            <span class="client-tagline">Academic &amp; Event Gifting</span>
          </div>

          <!-- Client 3: Celebrations Resort -->
          <div class="custom-client-card"
            style="--card-accent: #2C7A7B; --icon-bg: rgba(44, 122, 123, 0.08); --icon-color: #2C7A7B;">
            <div class="client-icon-wrapper">
              <img src="{{ asset('assets/Logo/celebration_logo.png') }}" alt="Delhi Public School Rau Indore Logo" class="client-logo">
            </div>
            <h4 class="client-name">Celebrations Resort</h4>
            <span class="client-sub">Luxury Hospitality</span>
            <span class="client-tagline">VIP Welcome Kits &amp; Hampers</span>
          </div>

          <!-- Client 4: ITPI -->
          <div class="custom-client-card"
            style="--card-accent: #742A2A; --icon-bg: rgba(116, 42, 42, 0.08); --icon-color: #742A2A;">
            <div class="client-icon-wrapper">
              <img src="{{ asset('assets/Logo/ITP_India_Logo.jpeg') }}" alt="Delhi Public School Rau Indore Logo" class="client-logo">
            </div>
            <h4 class="client-name">Institute of Town Planners India</h4>
            <span class="client-sub">ITPI 1951</span>
            <span class="client-tagline">National Professional Body</span>
          </div>

          <!-- Client 5: Jagran Lakecity University -->
          <div class="custom-client-card"
            style="--card-accent: #0984E3; --icon-bg: rgba(9, 132, 227, 0.08); --icon-color: #0984E3;">
            <div class="client-icon-wrapper">
              <img src="{{ asset('assets/Logo/Jagran_Lakecity_University_logo.png') }}" alt="Delhi Public School Rau Indore Logo"
                class="client-logo">
            </div>
            <h4 class="client-name">Jagran Lakecity University</h4>
            <span class="client-sub">Higher Education</span>
            <span class="client-tagline">"Igniting minds; changing lives"</span>
          </div>

          <!-- Client 6: Liv365 Community -->
          <div class="custom-client-card"
            style="--card-accent: #E74C3C; --icon-bg: rgba(231, 76, 60, 0.08); --icon-color: #E74C3C;">
            <div class="client-icon-wrapper">
              <img src="{{ asset('assets/Logo/Liv365_Community_logo.png') }}" alt="Delhi Public School Rau Indore Logo"
                class="client-logo">
            </div>
            <h4 class="client-name">Liv365 Community</h4>
            <span class="client-sub">Transforming Lives</span>
            <span class="client-tagline">Community Merchandise &amp; Kits</span>
          </div>

          <!-- Client 7: Global Infra Solutions -->
          <div class="custom-client-card"
            style="--card-accent: #00B894; --icon-bg: rgba(0, 184, 148, 0.08); --icon-color: #00B894;">
            <div class="client-icon-wrapper">
              <img src="{{ asset('assets/Logo/Global_Infra_Solutions_logo.jpg') }}" alt="Delhi Public School Rau Indore Logo"
                class="client-logo">
            </div>
            <h4 class="client-name">Global Infra Solutions</h4>
            <span class="client-sub">Infrastructure &amp; Energy</span>
            <span class="client-tagline">Corporate Executive Sets</span>
          </div>

          <!-- Client 8: Shrewsbury International School -->
          <div class="custom-client-card"
            style="--card-accent: #2D3436; --icon-bg: rgba(45, 52, 54, 0.08); --icon-color: #2D3436;">
            <div class="client-icon-wrapper">
              <img src="{{ asset('assets/Logo/Shrewsbury_International_School_logo.png') }}" alt="Delhi Public School Rau Indore Logo"
                class="client-logo">
            </div>
            <h4 class="client-name">Shrewsbury International School</h4>
            <span class="client-sub">India Campus</span>
            <span class="client-tagline">Custom Debossed Diaries &amp; Accessories</span>
          </div>
        </div>

        <!-- Trust Statistics Strip -->
        <div
          style="background: #FAF8F5; border: 1px solid #ebdcb8; border-radius: 14px; padding: 25px 20px; text-align: center; margin-top: 25px;">
          <div style="display: flex; justify-content: space-around; align-items: center; flex-wrap: wrap; gap: 20px;">
            <div>
              <span
                style="font-family: var(--font-serif); font-size: 28px; font-weight: 700; color: var(--primary-red); display: block;">10,000+</span>
              <span style="font-size: 12px; color: #64748B; font-weight: 600;">Custom Gifts Manufactured</span>
            </div>
            <div style="width: 1px; height: 35px; background: #E2E8F0;" class="hide-mobile"></div>
            <div>
              <span
                style="font-family: var(--font-serif); font-size: 28px; font-weight: 700; color: var(--accent-gold-dark); display: block;">50+</span>
              <span style="font-size: 12px; color: #64748B; font-weight: 600;">Institutions &amp; Enterprises</span>
            </div>
            <div style="width: 1px; height: 35px; background: #E2E8F0;" class="hide-mobile"></div>
            <div>
              <span
                style="font-family: var(--font-serif); font-size: 28px; font-weight: 700; color: #27AE60; display: block;">100%</span>
              <span style="font-size: 12px; color: #64748B; font-weight: 600;">On-Time Delivery Guarantee</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 4: OUR PAST WORK -->
    <section class="section-padding"
      style="background: #fff; border-top: 1px solid #ebdcb8; border-bottom: 1px solid #ebdcb8;" id="past-work">
      <div class="container" style="max-width: 1150px;">
        <div style="text-align: center; margin-bottom: 35px;">
          <span class="section-subtitle">Real Execution</span>
          <h2 style="font-family: var(--font-serif); font-size: 32px; color: var(--charcoal-dark); margin-top: 5px;">Our
            Past Work</h2>
          <p style="color: var(--charcoal-muted); font-size: 14.5px; max-width: 700px; margin: 0 auto;">A showcase of
            customized corporate gift box sets, debossed school diaries, personalized merchandise, and artisan gift
            baskets delivered by Taupha.</p>
        </div>

        <div
          style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px; margin-bottom: 35px;">

          <!-- Project 1: DPS Bhopal Corporate Box -->
          <div class="past-work-card">
            <div style="height: 200px; overflow: hidden; background: #1a1a1a;">
              <img src="{{ asset('assets/customized-corporate-gift-set-notebook-keychain-wallet.png') }}"
                alt="Customised Corporate Gift Box SET DPS bhopal"
                style="width: 100%; height: 100%; object-fit: cover; object-position: right top;">
            </div>
            <div style="padding: 20px;">
              <span
                style="font-size: 11px; text-transform: uppercase; color: var(--primary-red); font-weight: 700; letter-spacing: 0.5px;">Corporate
                Gift Box SET</span>
              <h4 style="font-family: var(--font-serif); font-size: 17px; color: var(--charcoal-dark); margin: 6px 0;">
                DPS Bhopal Executive Kit</h4>
              <p style="font-size: 12.5px; color: var(--charcoal-muted); line-height: 1.5; margin-bottom: 12px;">
                Customized presentation box containing matte black insulated bottle, laser engraved keychain, metal pen
                &amp; diary.</p>
              <span style="font-size: 12px; font-weight: 600; color: var(--accent-gold-dark);">Client: Delhi Public
                School, Bhopal</span>
            </div>
          </div>

          <!-- Project 2: Shrewsbury International School Diaries -->
          <div class="past-work-card">
            <div style="height: 200px; overflow: hidden; background: #f5f5f5;">
              <img src="{{ asset('assets/hero_3in1_combo_square.png') }}" alt="Shrewsbury International School India Diaries"
                style="width: 100%; height: 100%; object-fit: cover; object-position: center bottom;">
            </div>
            <div style="padding: 20px;">
              <span
                style="font-size: 11px; text-transform: uppercase; color: #2980B9; font-weight: 700; letter-spacing: 0.5px;">Customized
                School Diaries</span>
              <h4 style="font-family: var(--font-serif); font-size: 17px; color: var(--charcoal-dark); margin: 6px 0;">
                Shrewsbury International School</h4>
              <p style="font-size: 12.5px; color: var(--charcoal-muted); line-height: 1.5; margin-bottom: 12px;">Bulk
                custom leatherette bound diaries with gold embossed school seal and ribbon bookmarks.</p>
              <span style="font-size: 12px; font-weight: 600; color: var(--accent-gold-dark);">Client: Shrewsbury
                International School</span>
            </div>
          </div>

          <!-- Project 3: ITPI RFID Card Holders -->
          <div class="past-work-card">
            <div style="height: 200px; overflow: hidden; background: #f8f9fa;">
              <img src="{{ asset('assets/Card Hoder Desgin/cardholder_wave_black_steel.png') }}" alt="ITPI RFID Card Holders"
                style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div style="padding: 20px;">
              <span
                style="font-size: 11px; text-transform: uppercase; color: #16a085; font-weight: 700; letter-spacing: 0.5px;">RFID Card Holders</span>
              <h4 style="font-family: var(--font-serif); font-size: 17px; color: var(--charcoal-dark); margin: 6px 0;">
                ITPI 1951 Executive Card Cases</h4>
              <p style="font-size: 12.5px; color: var(--charcoal-muted); line-height: 1.5; margin-bottom: 12px;">
                Laser-etched stainless steel &amp; leather card wallets crafted for institutional conferences.
              </p>
              <span style="font-size: 12px; font-weight: 600; color: var(--accent-gold-dark);">Client: Institute of Town Planners India</span>
            </div>
          </div>

          <!-- Project 5: Premium Keychain -->
          <div class="past-work-card">
            <div style="height: 200px; overflow: hidden; background: #fdf2f4;">
              <img src="{{ asset('assets/Premium_Gift_Box_Keychain_Set.png') }}" alt="Premium Keychain"
                style="width: 100%; height: 100%; object-fit: cover; object-position: center top;">
            </div>
            <div style="padding: 20px;">
              <span
                style="font-size: 11px; text-transform: uppercase; color: #d63031; font-weight: 700; letter-spacing: 0.5px;">
                Premium Keychain
              </span>

              <h4 style="font-family: var(--font-serif); font-size: 17px; color: var(--charcoal-dark); margin: 6px 0;">
                Personalized Luxury Keychain
              </h4>

              <p style="font-size: 12.5px; color: var(--charcoal-muted); line-height: 1.5; margin-bottom: 12px;">
                Premium metal keychain customized with corporate branding, polished finishing, and durable hardware for
                everyday use.
              </p>

              <span style="font-size: 12px; font-weight: 600; color: var(--accent-gold-dark);">
                Corporate Gifting
              </span>
            </div>
          </div>

          <!-- Project 6: Premium Wallet -->
          <div class="past-work-card">
            <div style="height: 200px; overflow: hidden; background: #fff8f0;">
              <img src="{{ asset('assets/RFID_Card_Holders.png') }}" alt="Premium Wallet"
                style="width: 100%; height: 100%; object-fit: cover; object-position: center bottom;">
            </div>
            <div style="padding: 20px;">
              <span
                style="font-size: 11px; text-transform: uppercase; color: #e67e22; font-weight: 700; letter-spacing: 0.5px;">
                Executive Wallet
              </span>

              <h4 style="font-family: var(--font-serif); font-size: 17px; color: var(--charcoal-dark); margin: 6px 0;">
                Premium Leather Wallet
              </h4>

              <p style="font-size: 12.5px; color: var(--charcoal-muted); line-height: 1.5; margin-bottom: 12px;">
                Elegant executive wallet designed with premium leatherette, practical card storage, and a refined finish
                for corporate gifting.
              </p>

              <span style="font-size: 12px; font-weight: 600; color: var(--accent-gold-dark);">
                Executive Corporate Gifting
              </span>
            </div>
          </div>

        </div>

        <!-- Full Original Presentation Sheets -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 30px;"
          class="past-work-sheets-grid">
          <div style="background: #FAF8F5; border: 1px solid #ebdcb8; border-radius: 12px; padding: 15px;">
            <img src="{{ asset('assets/past_work_corporates.png') }}" alt="Past Corporate Work"
              style="width: 100%; height: auto; border-radius: 8px;">
          </div>
          <div style="background: #FAF8F5; border: 1px solid #ebdcb8; border-radius: 12px; padding: 15px;">
            <img src="{{ asset('assets/past_work.png') }}" alt="Past Gift Baskets"
              style="width: 100%; height: auto; border-radius: 8px;">
          </div>
        </div>

      </div>
    </section>

    <!-- SECTION 5: CTA FOR OUR 3 CORE PRODUCTS -->
    <section class="section-padding"
      style="background: linear-gradient(135deg, #2A2015 0%, #1A1A1A 100%); color: #fff; text-align: center;">
      <div class="container" style="max-width: 800px;">
        <span
          style="color: var(--accent-gold); font-size: 12px; text-transform: uppercase; letter-spacing: 2px; font-weight: 700;">Start
          Your Custom Project</span>
        <h2 style="font-family: var(--font-serif); font-size: 32px; color: #fff; margin: 10px 0 15px 0;">Explore Our 3
          Core Signature Products</h2>
        <p style="color: #D1D5DB; font-size: 15px; line-height: 1.6; margin-bottom: 30px;">Choose from Executive Diaries
          &amp; Planners, Custom Engraved Keychains, RFID Card Holders, or all three combined in our 3-in-1 Executive
          Corporate Combo Sets.</p>
        <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
          <a href="{{ url('/diaries') }}" class="btn-primary" style="padding: 12px 24px;">Executive Diaries</a>
          <a href="{{ url('/keychains') }}" class="btn-primary" style="padding: 12px 24px;">Luxury Keychains</a>
          <a href="{{ url('/card-holders') }}" class="btn-primary" style="padding: 12px 24px;">RFID Card Holders</a>
          <a href="{{ url('/corporate') }}" class="btn-gold" style="padding: 12px 24px;">3-in-1 Corporate Sets</a>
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
                    <input type="text" name="product_name" required value="Custom Corporate Gifting &amp; Hampers" placeholder="e.g. 3-in-1 Combo Box Sets..." style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; outline: none; font-weight: 600; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary-red)'" onblur="this.style.borderColor='#ebdcb8'">
                  </div>
                  <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-weight: 600; font-size: 12.5px; color: var(--charcoal);">Interested Category *</label>
                    <select name="category" required style="width: 100%; padding: 11px 14px; border: 1px solid #ebdcb8; border-radius: 8px; font-size: 13.5px; font-family: inherit; background: #fff; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--primary-red)'" onblur="this.style.borderColor='#ebdcb8'">
                      <option value="3-in-1 Executive Combos">3-in-1 Executive Combos (Diary + Keychain + Card Holder)</option>
                      <option value="Executive Diaries & Planners">Executive Diaries &amp; Planners</option>
                      <option value="Personalized Keychains">Personalized Keychains &amp; Keyrings</option>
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
