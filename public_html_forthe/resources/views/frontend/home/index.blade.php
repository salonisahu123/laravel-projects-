@extends('frontend.layouts.app')

@section('title', 'Vendor Registration')

@section('content')
<!-- Google Fonts (Better & Professional Typography) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
/* ==========================================================================
   UNIFIED TYPOGRAPHY (FONT STYLES & BALANCED SIZES - NO COLOR OVERRIDES)
   ========================================================================== */
:root {
    --font-heading: 'Cormorant Garamond', Georgia, serif;
    --font-body: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    --brand-gold: #b58927;
}

/* Base Body Font */
body, .main-content {
    font-family: var(--font-body);
    -webkit-font-smoothing: antialiased;
}

/* 1. Hero / Main Banner Title (Clean & Compact Font Size) */
.hero-title {
    font-family: var(--font-heading) !important;
    font-size: clamp(1.85rem, 3.2vw, 2.65rem) !important;
    font-weight: 700 !important;
    line-height: 1.2 !important;
    letter-spacing: -0.015em !important;
}

.hero-subtitle {
    font-family: var(--font-body) !important;
    font-size: 0.95rem !important; /* 15px */
    font-weight: 400 !important;
    line-height: 1.65 !important;
}

/* 2. All Section Main Headings (H2) - Uniform & Well Proportioned */
.section-title,
.about-heading,
.vision-heading,
.approach-3d-content h2 {
    font-family: var(--font-heading) !important;
    font-size: clamp(1.75rem, 2.6vw, 2.3rem) !important;
    font-weight: 700 !important;
    line-height: 1.25 !important;
    letter-spacing: -0.015em !important;
}

/* 3. All Card & Sub-Headings (H3) - Uniform Size & Style */
.service-title,
.vision-info-card h3,
.planet h3,
.brand-overlay h2 {
    font-family: var(--font-heading) !important;
    font-size: clamp(1.2rem, 1.4vw, 1.35rem) !important;
    font-weight: 700 !important;
    line-height: 1.3 !important;
    letter-spacing: -0.01em !important;
}

/* 4. All Main Section Paragraphs */
.about-paragraph,
.vision-text,
.approach-3d-content p {
    font-family: var(--font-body) !important;
    font-size: 0.95rem !important; /* 15px */
    font-weight: 400 !important;
    line-height: 1.7 !important;
}

/* 5. All Card Body Descriptions */
.service-desc,
.vision-info-card p,
.about-feature-item span,
.about-stat-label {
    font-family: var(--font-body) !important;
    font-size: 0.9rem !important; /* 14.5px */
    font-weight: 400 !important;
    line-height: 1.6 !important;
}

/* 6. All Eyebrow Badges & Section Tags */
.hero-badge span,
.vision-label,
.about-label,
.approach-3d-content > span,
.planet span,
.brand-overlay p {
    font-family: var(--font-body) !important;
    font-size: 0.78rem !important; /* 12.5px */
    font-weight: 700 !important;
    letter-spacing: 0.1em !important;
    text-transform: uppercase !important;
}

/* 7. All Buttons & Action Links */
.btn-hero,
.service-link,
.about-secondary-link,
.approach-3d-content a {
    font-family: var(--font-body) !important;
    font-size: 0.9rem !important; /* 14.5px */
    font-weight: 700 !important;
    letter-spacing: 0.02em !important;
}

/*==========================================
MISSION / VISION MOBILE FIX
==========================================*/
@media (max-width:768px){

    .vision-banner-section{
        padding:30px 10px;
    }

    .vision-banner-wrapper{
        width:100%;
        padding:0;
        margin:0 auto;
    }

    .vision-image-container{
        position:relative;
        width:100%;
        min-height:980px;
        height:auto !important;
        overflow:hidden;
        border-radius:20px;
    }

    .vision-premium-image{
        position:absolute;
        inset:0;
        width:100%;
        height:100%;
        object-fit:cover;
    }

    .vision-gradient-overlay{
        position:absolute;
        inset:0;
    }

    .vision-content{
        position:relative !important;
        top:auto !important;
        left:auto !important;
        bottom:auto !important;
        transform:none !important;
        width:100%;
        padding:35px 10px;
        margin-left:22px;
        z-index:2;
        text-align:center;
    }

    .vision-label{
        display:inline-flex;
        margin:auto;
    }

    .vision-heading{
        font-size:26px !important;
        line-height:1.3;
        text-align:center;
    }

    .vision-text{
        font-size:15px !important;
        line-height:1.7;
        text-align:center;
        margin:18px auto 30px;
        max-width:100%;
    }

    .vision-card-wrapper{
        display:flex;
        flex-direction:column;
        align-items:center;
        justify-content:center;
        gap:18px;
        width:100%;
    }

    .vision-info-card{
        width:calc(100% - 20px);
        margin:0 auto;
        padding:22px;
        border-radius:18px;
        text-align:center;
    }

    .vision-icon{
        margin:0 auto 15px;
    }

    .vision-info-card h3{
        font-size:20px !important;
        margin-bottom:10px;
    }

    .vision-info-card p{
        font-size:14px !important;
        line-height:1.7;
    }

    .vision-caption{
        left:50%;
        bottom:18px;
        transform:translateX(-50%);
        width:100%;
        text-align:center;
        font-size:13px;
    }

}
/* --------------------------------------------------------------------------
   Our Core Services Section - Pure White Base, Clean & Refined
-------------------------------------------------------------------------- */
.services-section{
    padding:4rem 1rem;
    background:#ffffff;
    width:100%;
}

.section-header{
    display:flex;
    align-items:center;
    justify-content:center;
    margin-bottom:2.5rem;
}

.services-section .section-title{
    font-family:'Cormorant Garamond', serif;
    font-size:clamp(1.9rem, 2.7vw, 2.5rem);
    font-weight:700;
    color:#17352d;
    text-align:center;
    margin:0;
    letter-spacing:-.02em;
}

.services-grid{
    display:grid;
    grid-template-columns:repeat(4, 1fr);
    gap:1.4rem;
    align-items:stretch;
    width:100%;
}

.service-card{
    background:#ffffff;
    border:1px solid #e8e2d5;
    border-radius:18px;
    padding:2.2rem 1.8rem;
    display:flex;
    flex-direction:column;
    align-items:flex-start;
    height:100%;
    min-height:250px;
    position:relative;
    cursor:pointer;
    box-shadow:0 4px 18px rgba(0, 0, 0, .04);
    transition:all .3s ease;
}

.service-title{
    font-family:'Cormorant Garamond', serif;
    font-size:1.45rem;
    font-weight:700;
    color:#17352d;
    margin:0 0 .85rem;
    line-height:1.25;
}

.service-desc{
    font-family:'Plus Jakarta Sans', sans-serif;
    font-size:14.5px;
    font-weight:400;
    color:#5a6660;
    line-height:1.65;
    margin:0 0 1.8rem;
}

.service-link{
    font-family:'Plus Jakarta Sans', sans-serif;
    font-size:13.5px;
    font-weight:600;
    color:#c4973f;
    margin-top:auto;
    align-self:flex-start;
    display:inline-block;
    text-decoration:none;
    letter-spacing:.02em;
    transition:all .25s ease;
}

.service-card:hover{
    transform:translateY(-6px);
    border-color:#c4973f;
    box-shadow:0 16px 36px rgba(23, 53, 45, .08);
}

.service-card:hover .service-link{
    color:#17352d;
    text-decoration:underline;
}

/* Responsive */
@media screen and (max-width:1200px){
    .services-grid{
        grid-template-columns:repeat(3, 1fr);
    }
}

@media screen and (max-width:991px){
    .services-section{
        padding:4rem 2rem;
    }

    .services-grid{
        grid-template-columns:repeat(2, 1fr);
    }
}

@media screen and (max-width:600px){
    .services-section{
        padding:3.5rem 1.2rem;
    }

    .section-header{
        gap:.8rem;
        margin-bottom:2.2rem;
    }

    .header-line{
        max-width:55px;
    }

    .services-grid{
        grid-template-columns:1fr;
    }

    .service-card{
        min-height:auto;
        padding:1.8rem 1.4rem;
    }
}

/* ==========================================================================
   ABOUT SHOWCASE SECTION (DESKTOP & GLOBAL LUXURY ADVISORY STYLES)
   ========================================================================== */
.about-showcase-section {
    padding: 5rem 1.5rem !important;
    background: #fbf9f5 !important;
    position: relative;
    overflow: hidden;
}

.about-showcase-wrapper {
    display: grid !important;
    grid-template-columns: 1.05fr 0.95fr !important;
    gap: 4rem !important;
    align-items: center !important;
    max-width: 1280px;
    margin: 0 auto;
}

.about-showcase-image-col {
    display: flex;
    flex-direction: column;
}

.about-image-container {
    position: relative;
    width: 100%;
    height: 480px !important;
    overflow: hidden;
    border-radius: 28px !important;
    padding: 10px;
    background: linear-gradient(135deg, rgba(190,143,32,.75), rgba(8,45,35,.95));
    box-shadow: 0 24px 60px rgba(11, 51, 40, 0.16) !important;
}

.about-premium-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    border-radius: 20px;
    transition: transform .8s ease;
}

.about-image-container:hover .about-premium-image {
    transform: scale(1.04);
}

.about-floating-badge {
    position: absolute;
    left: 28px;
    bottom: 28px;
    z-index: 5;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 22px;
    border-radius: 16px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(12px);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.22);
}

.about-floating-badge .badge-number {
    font-size: 24px !important;
    line-height: 1;
    font-weight: 800;
    color: #0b3328;
}

.about-floating-badge .badge-text {
    font-size: 12.5px;
    font-weight: 700;
    line-height: 1.35;
    color: #263d35;
}

.image-bottom-stats {
    margin-top: 24px !important;
    width: 100%;
    display: grid !important;
    grid-template-columns: repeat(4, 1fr) !important;
    gap: 14px !important;
}

.about-stat-card {
    background: #ffffff !important;
    padding: 18px 12px !important;
    border-radius: 16px !important;
    border: 1px solid rgba(199, 154, 46, 0.18) !important;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.03) !important;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    transition: all 0.3s ease;
}

.about-stat-card:hover {
    transform: translateY(-3px);
    border-color: rgba(199, 154, 46, 0.45);
    box-shadow: 0 8px 24px rgba(11, 51, 40, 0.08);
}

.about-stat-number {
    font-size: 22px !important;
    font-weight: 800 !important;
    color: #0b3328 !important;
    margin-bottom: 2px !important;
    letter-spacing: -0.02em;
}

.about-stat-label {
    font-size: 11px !important;
    font-weight: 600 !important;
    color: #5d6f67 !important;
    line-height: 1.3 !important;
}

/* Right Content Column */
.about-showcase-content-col {
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.about-eyebrow-wrap {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 14px;
}

.about-pill-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 14px;
    border-radius: 50px;
    background: #f4ede0;
    color: #8c671b;
    border: 1px solid rgba(199, 154, 46, 0.3);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.about-pill-badge i {
    color: #b88618;
    font-size: 10.5px;
}

.about-sub-pill {
    font-size: 11px;
    font-weight: 600;
    color: #6a7c74;
    letter-spacing: 0.06em;
    text-transform: uppercase;
}

.about-heading {
    margin: 0 0 14px !important;
    font-family: var(--font-heading) !important;
    font-size: clamp(2.1rem, 3.2vw, 2.85rem) !important;
    line-height: 1.15 !important;
    color: #092f26 !important;
    font-weight: 700 !important;
    letter-spacing: -0.015em;
}

.about-heading-accent {
    color: #b58927;
    font-style: italic;
    font-weight: 600;
}

.about-paragraph {
    margin: 0 0 22px !important;
    font-family: var(--font-body) !important;
    font-size: 15px !important;
    line-height: 1.65 !important;
    color: #4b5d56 !important;
    text-align: left !important;
    max-width: 580px;
}

/* 3 Pillars Grid */
.about-pillars-grid {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 26px;
}

.about-pillar-card {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 14px 18px;
    background: #ffffff;
    border: 1px solid rgba(199, 154, 46, 0.2);
    border-radius: 16px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.about-pillar-card:hover {
    transform: translateX(6px);
    border-color: rgba(199, 154, 46, 0.45);
    box-shadow: 0 8px 24px rgba(11, 51, 40, 0.08);
}

.pillar-icon-box {
    width: 42px;
    height: 42px;
    min-width: 42px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #0b3328 0%, #174a3c 100%);
    color: #e5c06b;
    font-size: 16px;
    box-shadow: 0 4px 12px rgba(11, 51, 40, 0.16);
}

.pillar-body {
    flex: 1;
}

.pillar-top-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 3px;
}

.pillar-title {
    margin: 0;
    font-family: var(--font-heading);
    font-size: 18px !important;
    font-weight: 700 !important;
    color: #092f26;
    letter-spacing: -0.01em;
}

.pillar-tag {
    display: inline-block;
    padding: 2.5px 9px;
    border-radius: 20px;
    background: #f7f3ea;
    color: #8c671b;
    border: 1px solid rgba(199, 154, 46, 0.25);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    white-space: nowrap;
}

.pillar-tag.gold {
    background: #11382e;
    color: #f1cf7c;
    border-color: rgba(241, 207, 124, 0.3);
}

.pillar-desc {
    margin: 0;
    font-family: var(--font-body);
    font-size: 13px !important;
    line-height: 1.45 !important;
    color: #63736d;
}

/* Actions Row */
.about-actions-row {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
}

.btn-about-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 13px 26px;
    border-radius: 12px;
    background: linear-gradient(135deg, #c4973f 0%, #a87928 100%);
    color: #ffffff !important;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 6px 20px rgba(196, 151, 63, 0.3);
    transition: all 0.25s ease;
}

.btn-about-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 26px rgba(196, 151, 63, 0.4);
    color: #ffffff !important;
}

.btn-about-primary i {
    font-size: 11px;
    transition: transform 0.2s ease;
}

.btn-about-primary:hover i {
    transform: translateX(3px);
}

.btn-about-secondary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    border-radius: 12px;
    background: transparent;
    color: #17352d !important;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    border: 1px solid rgba(23, 53, 45, 0.25);
    transition: all 0.25s ease;
}

.btn-about-secondary:hover {
    background: #17352d;
    color: #ffffff !important;
    border-color: #17352d;
}

/* Responsive */
@media (max-width: 991px) {
    .about-showcase-wrapper {
        grid-template-columns: 1fr !important;
        gap: 2.5rem !important;
    }
    .about-image-container {
        height: 380px !important;
    }
    .image-bottom-stats {
        grid-template-columns: repeat(2, 1fr) !important;
    }
}
</style>

    <!-- 3. Main Content Wrapper -->
    <main class="main-content" id="home">
        
        <!-- Hero Section -->
        <section class="hero-section">
            <!-- Background Video Overlay -->
            <div class="hero-video-wrapper">
                <video autoplay muted loop playsinline class="hero-video" poster="./assets/images/hero.png">
                    <source src="https://cdn.prod.website-files.com/645050d78e5760b7792173fa/6643939e5d1bada95144780f_4da790e0-transcode.mp4" type="video/mp4">
                    <!-- Fallback image -->
                    <img src="./assets/images/hotel_1.png" alt="Hospitality Resort Pool Background">
                </video>
                <div class="hero-overlay"></div>
            </div>

            <!-- Hero Content -->
            <div class="hero-container">
                <div class="hero-content-card">
                    <div class="hero-badge">
                        <span>★ 360° HOSPITALITY ECOSYSTEM</span>
                    </div>
                    <h1 class="hero-title">Everything For The Hotelier,<br><span class="highlight-gold">Simplified.</span></h1>
                    <p class="hero-subtitle">From verified properties and government subsidies to vendor planning, brand strategy, and talent — your complete hospitality growth platform.</p>
                    
                    <div class="hero-buttons">
                        <a href="{{ route('frontend.property.marketplace') }}" class="btn btn-hero btn-hero-primary">
                            Explore Properties
                            <svg class="btn-arrow" viewBox="0 0 26 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17.1629 1.48701L22.9689 6.30001L-3.1472e-07 6.30001L-2.53526e-07 7.70001L22.9689 7.70001L17.1629 12.513L18.1499 13.5L25.6499 7.00001L18.1499 0.500014L17.1629 1.48701Z" fill="currentColor"/>
                            </svg>
                        </a>
                        <a href="{{ route('subsidyy') }}" class="btn btn-hero btn-hero-secondary">Subsidy & Policy</a>
                    </div>
                </div>

                <!-- Bouncing scroll down arrow -->
                <div class="hero-scroll-indicator">
                    <span class="scroll-text">Explore</span>
                    <svg class="scroll-arrow" viewBox="0 0 12 51" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10.3869 44.1182L10.2103 43.9416L10.0335 44.1181L6.66516 47.482V2V1.75H6.41516H5.41516H5.16516V2V47.482L1.79682 44.1181L1.62004 43.9416L1.44338 44.1182L0.738384 44.8232L0.561608 45L0.738384 45.1768L5.73838 50.1768L5.91516 50.3536L6.09194 50.1768L11.0919 45.1768L11.2687 45L11.0919 44.8232L10.3869 44.1182Z" fill="currentColor" stroke="currentColor" stroke-width="0.5"/>
                    </svg>
                </div>
            </div>
        </section>

       <!-- Our Core Services Section -->
    <section class="services-section" id="services">
    <div class="container-large">

        <!-- Centered Heading -->
        <div class="section-header">
            <h2 class="section-title">Our Core Services</h2>
        </div>

        <div class="services-grid">

            <!-- Project Viability -->
            <div class="service-card">
                <h3 class="service-title">Project Viability</h3>
                <p class="service-desc">
                    Comprehensive financial analysis and revenue projections.
                </p>
                <a href="{{ route('viabilities') }}" class="service-link">
                    Learn More
                </a>
            </div>

            <!-- Subsidy & Policy -->
            <div class="service-card">
                <h3 class="service-title">Subsidy & Policy</h3>
                <p class="service-desc">
                    MP Tourism Policy 2026 benefits, eligibility and documentation.
                </p>
                <a href="{{ route('subsidyy') }}" class="service-link">
                    Learn More
                </a>
            </div>

            <!-- Vendor Planning -->
            <div class="service-card">
                <h3 class="service-title">Vendor Planning</h3>
                <p class="service-desc">
                    End-to-end planning from concept to approval and subsidy filing.
                </p>
                <a href="{{ route('projectplaning.vendor-planing') }}" class="service-link">
                    Learn More
                </a>
            </div>

            <!-- Brand & Insights -->
            <div class="service-card">
                <h3 class="service-title">Brand & Insights</h3>
                <p class="service-desc">
                    Market insights, trends, and demand intelligence for smart decisions.
                </p>
                <a href="{{ route('brand') }}" class="service-link">
                    Learn More
                </a>
            </div>

        </div>
    </div>
</section>


        <!-- approch  -->
<section class="approach-3d-unique">
  <div class="approach-3d-container">

    <div class="approach-3d-content">
      <span>OUR PROCESS</span>

      <h2>Our Approach</h2>

      <p>
        Our four focused approach helps businesses grow through
        policies, partnerships, assets and professional talent.
      </p>

      <a href="#">
        OUR STRATEGIES <b>→</b>
      </a>
    </div>


    <div class="approach-stage">

      <div class="scene-3d">

        <div class="floor-grid"></div>


<div class="main-sphere">
 
  <span>  For The Hotelier</span>

</div>


        <div class="orbit-path path-one"></div>
        <div class="orbit-path path-two"></div>
        <div class="orbit-path path-three"></div>


        <!-- 1 -->
        <div class="planet p1">

          <span>01</span>

          <h3>
            Subsidy <br>
            & Policies
          </h3>

        </div>


        <!-- 2 -->
        <div class="planet p2">

          <span>02</span>

          <h3>
            Vendor <br>
            Planing
          </h3>

        </div>


        <!-- 3 -->
        <div class="planet p3">

          <span>03</span>

          <h3>
            Hotel  Property <br>
            & Assets
          </h3>

        </div>


        <!-- 4 -->
        <div class="planet p4">

          <span>04</span>

          <h3>
            Human <br>
            Talent
          </h3>

        </div>


      </div>

    </div>


  </div>
</section>
        <!-- About Us Section -->
  
<section class="about-showcase-section" id="about-showcase">
    <div class="about-bg-glow"></div>

    <div class="container-large">
        <div class="about-showcase-wrapper">

            <div class="about-showcase-image-col">
                <div class="about-image-container">
                    <img src="https://static.vecteezy.com/system/resources/thumbnails/007/287/715/small/umbrella-with-bed-pool-around-swimming-pool-with-ocean-sea-background-photo.jpg" alt="Luxury Heritage Hotel Palace" class="about-premium-image" loading="lazy">

                    <div class="about-floating-badge">
                        <span class="badge-number">15+</span>
                        <span class="badge-text">Years of Hospitality Excellence</span>
                    </div>
                </div>

                <div class="image-bottom-stats">
                    <div class="about-stat-card">
                        <span class="about-stat-number">500+</span>
                        <span class="about-stat-label">Projects Reviewed</span>
                    </div>

                    <div class="about-stat-card">
                        <span class="about-stat-number">₹800 Cr+</span>
                        <span class="about-stat-label">Investment Evaluated</span>
                    </div>

                    <div class="about-stat-card">
                        <span class="about-stat-number">20+</span>
                        <span class="about-stat-label">Hospitality Categories</span>
                    </div>

                    <div class="about-stat-card">
                        <span class="about-stat-number">95%</span>
                        <span class="about-stat-label">Client Satisfaction</span>
                    </div>
                </div>
            </div>

            <div class="about-showcase-content-col">
                <div class="about-eyebrow-wrap">
                    <span class="about-pill-badge">
                        <i class="fa-solid fa-hotel"></i>
                        <span>About For The Hotelier</span>
                    </span>
                    <span class="about-sub-pill">Strategic Advisory</span>
                </div>

                <h2 class="about-heading">
                    Empowering Hospitality Investments <span class="about-heading-accent">Through Intelligence</span>
                </h2>

                <p class="about-paragraph">
                    Strategic advisory, feasibility analytics, and tourism subsidy execution — built specifically for hotel owners, operators, and institutional investors.
                </p>

                <div class="about-pillars-grid">
                    <!-- Pillar 1 -->
                    <div class="about-pillar-card">
                        <div class="pillar-icon-box">
                            <i class="fa-solid fa-chart-pie"></i>
                        </div>
                        <div class="pillar-body">
                            <div class="pillar-top-row">
                                <h4 class="pillar-title">Feasibility & CapEx Advisory</h4>
                                <span class="pillar-tag">Data-Backed</span>
                            </div>
                            <p class="pillar-desc">Bankable ADR, occupancy benchmarks, and 10-year cash flow projections before breaking ground.</p>
                        </div>
                    </div>

                    <!-- Pillar 2 -->
                    <div class="about-pillar-card">
                        <div class="pillar-icon-box">
                            <i class="fa-solid fa-landmark-dome"></i>
                        </div>
                        <div class="pillar-body">
                            <div class="pillar-top-row">
                                <h4 class="pillar-title">Tourism Policy & Subsidies</h4>
                                <span class="pillar-tag gold">Up to 25% Capex</span>
                            </div>
                            <p class="pillar-desc">End-to-end guidance for state tourism incentives, statutory clearances, and subsidy disbursement.</p>
                        </div>
                    </div>

                    <!-- Pillar 3 -->
                    <div class="about-pillar-card">
                        <div class="pillar-icon-box">
                            <i class="fa-solid fa-handshake-simple"></i>
                        </div>
                        <div class="pillar-body">
                            <div class="pillar-top-row">
                                <h4 class="pillar-title">Verified Hospitality Marketplace</h4>
                                <span class="pillar-tag">Pre-Vetted</span>
                            </div>
                            <p class="pillar-desc">Direct access to vetted hotel assets, prime tourism land parcels, and operating partnerships.</p>
                        </div>
                    </div>
                </div>

                <div class="about-actions-row">
                    <a href="{{ route('frontend.property.marketplace') }}" class="btn-about-primary">
                        <span>Explore Opportunities</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="{{ route('about') }}" class="btn-about-secondary">
                        <span>Learn More About Us</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

     <!-- Mission Vision Premium Section -->
<section class="vision-banner-section" id="vision-banner">

    <div class="vision-banner-wrapper">

        <div class="vision-image-container">

            <img src="https://images8.alphacoders.com/362/362810.jpg"
            alt="Luxury Hotel"
            class="vision-premium-image"
            loading="lazy">


            <div class="vision-gradient-overlay"></div>


            <div class="vision-content">

                <span class="vision-label">
                    OUR PURPOSE
                </span>

                <h2 class="vision-heading">
                    Driven by Our Values,<br>
                    Inspired by Our Vision
                </h2>

                <p class="vision-text">
                    Building a smarter hospitality ecosystem through
                    innovation, trust, and sustainable growth.
                </p>


                <div class="vision-card-wrapper">

                    <div class="vision-info-card">

                        <div class="vision-icon">
                            ✦
                        </div>

                        <h3>Our Mission</h3>

                        <p>
                            To empower hospitality investors with
                            expert guidance, market intelligence and
                            reliable solutions.
                        </p>

                    </div>


                    <div class="vision-info-card">

                        <div class="vision-icon">
                            ✦
                        </div>

                        <h3>Our Vision</h3>

                        <p>
                            To become India's most trusted hospitality
                            advisory ecosystem for future growth.
                        </p>

                    </div>


                </div>

            </div>


            <span class="vision-caption">
                Premium Hospitality Experience
            </span>


        </div>

    </div>

</section>

    </main>

    <!-- 4. Fullscreen Search Overlay -->
    <div class="search-overlay" id="searchOverlay" aria-modal="true" role="dialog">
        <!-- Close Button -->
        <button class="search-close" id="searchClose" aria-label="Close Search">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>

        <div class="search-modal-container">
            <!-- Header inside modal (Brand logo) -->
            <div class="search-modal-header">
                <div class="brand-logo">
                    <span class="logo-title"><span class="logo-subtitle-span">  For 
                   The Hotelier</span></span>
                    <div class="logo-divider"></div>
                    <span class="logo-tagline">Hospitality Investment Advisory<br>MP Tourism Policy 2025</span>
                </div>
            </div>

            <!-- Search Form Content -->
            <div class="search-modal-content">
                <form class="search-form" id="searchForm" onsubmit="event.preventDefault();">
                    <div class="search-input-wrapper">
                        <input type="search" class="search-input" id="searchInput" placeholder="Search   For 
                   The Hotelier..." autocomplete="off" required>
                        <svg class="search-input-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/>
                            <path d="M20 20L16 16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <p class="search-placeholder-msg">Search functionality will be available soon.</p>
                </form>
            </div>
        </div>
    </div>



<!-- Hospitality Investment Slider -->
<section class="brand-slider-section">

    <button class="brand-arrow brand-prev">‹</button>

    <div class="brand-slider-wrap">

        <div class="brand-slider-track" id="brandSliderTrack">


            <!-- slide 1 -->
            <div class="brand-slide">

                <img 
                src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=900&q=80"
                alt="Luxury Hotel Investment">

                <div class="brand-overlay">

                    <h2>HOTEL</h2>

                    <p>
                        INVESTMENT ADVISORY
                    </p>

                </div>

            </div>



            <!-- slide 2 -->
            <div class="brand-slide">

                <img 
                src="https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?auto=format&fit=crop&w=900&q=80"
                alt="Hospitality Project">

                <div class="brand-overlay script-logo">

                    <h2>
                        Hospitality
                    </h2>

                    <p>
                        PROJECT PLANNING
                    </p>

                </div>

            </div>




            <!-- slide 3 -->
            <div class="brand-slide">

                <img 
                src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=900&q=80"
                alt="Premium Resort">

                <div class="brand-overlay">

                    <div class="brand-icon">
                        ✦
                    </div>

                    <h2>
                        RESORT
                    </h2>

                    <p>
                        MARKET INSIGHTS
                    </p>

                </div>

            </div>





            <!-- slide 4 -->
            <div class="brand-slide">

                <img 
                src="https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=900&q=80"
                alt="Luxury Property">

                <div class="brand-overlay">

                    <h2>
                        PROPERTY
                    </h2>

                    <p>
                        VERIFIED DEALS
                    </p>

                </div>

            </div>





            <!-- slide 5 -->
            <div class="brand-slide">

                <img 
                src="https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=900&q=80"
                alt="Hotel Growth">

                <div class="brand-overlay">

                    <h2>
                        GROWTH
                    </h2>

                    <p>
                        SMART DECISIONS
                    </p>

                </div>

            </div>


        </div>

    </div>


    <button class="brand-arrow brand-next">›</button>

</section>
     <!-- slider end  -->
     
     <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>

<script>
lottie.loadAnimation({
  container: document.getElementById('approachLottie'),
  renderer: 'svg',
  loop: false,
  autoplay: true,
  path: 'https://cdn.prod.website-files.com/645050d78e5760b7792173fa/653195b33be0526fd5afc199_Comp-strats.json'
});
</script>
    <!-- Main Javascript File -->
    <script type="module" src="/js/script.js"></script>
    <script>
const track = document.getElementById("brandSliderTrack");
const nextBtn = document.querySelector(".brand-next");
const prevBtn = document.querySelector(".brand-prev");

let index = 0;

function getSlideWidth(){
    const slide = document.querySelector(".brand-slide");
    const gap = 48;
    return slide.offsetWidth + gap;
}

nextBtn.addEventListener("click", function(){
    const slides = document.querySelectorAll(".brand-slide");
    const visibleSlides = Math.floor(document.querySelector(".brand-slider-wrap").offsetWidth / slides[0].offsetWidth);
    const maxIndex = slides.length - visibleSlides;

    if(index < maxIndex){
        index++;
    }else{
        index = 0;
    }

    track.style.transform = `translateX(-${index * getSlideWidth()}px)`;
});

prevBtn.addEventListener("click", function(){
    const slides = document.querySelectorAll(".brand-slide");
    const visibleSlides = Math.floor(document.querySelector(".brand-slider-wrap").offsetWidth / slides[0].offsetWidth);
    const maxIndex = slides.length - visibleSlides;

    if(index > 0){
        index--;
    }else{
        index = maxIndex;
    }

    track.style.transform = `translateX(-${index * getSlideWidth()}px)`;
});
    </script>
    <script>

window.addEventListener("scroll", function(){

    const header = document.querySelector(".site-header");

    if(window.scrollY > 60){

        header.classList.add("header-fixed");

    }else{

        header.classList.remove("header-fixed");

    }

});

</script>
@endsection
