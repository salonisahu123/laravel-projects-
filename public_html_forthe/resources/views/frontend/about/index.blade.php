@extends('frontend.layouts.app')

@section('title', 'About Us | INSIGHT by HARSH - Hospitality Investment Advisory')

@push('css')
<!-- Google Fonts & Font Awesome 6 (Exact Match to subsidyy.blade.php & Screenshot 1) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,600;1,700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
@endpush

@section('content')

<style>
/* =========================================================
   1. GLOBAL LUXURY THEME TOKENS & TYPOGRAPHY SYSTEM
   (Strictly matching subsidyy.blade.php & Screenshot 1)
========================================================= */
:root {
  --font-heading: 'Cormorant Garamond', Georgia, serif;
  --font-body: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;

  --forest-dark: #062319;
  --forest: #0b4d3b;
  --forest-light: #12845a;
  --forest-pale: #eaf3ec;
  --forest-soft: #f2f7f4;
  
  --gold-dark: #8a5b12;
  --gold: #d4af37;
  --gold-light: #f4d67b;
  --gold-pale: #fcf6ea;
  --gold-border: #e8d7ae;
  
  --ink: #19221d;
  --ink-soft: #4a5750;
  --ink-faint: #798780;
  
  --bg-page: #f5f7f5;
  --card-bg: #ffffff;
  --border-light: #e2e8e4;
  
  --shadow-sm: 0 4px 12px rgba(6, 35, 25, 0.04);
  --shadow-md: 0 8px 24px rgba(6, 35, 25, 0.06);
  --shadow-lg: 0 16px 36px rgba(6, 35, 25, 0.10);
  
  --radius-sm: 8px;
  --radius-md: 14px;
  --radius-lg: 20px;
  --radius-full: 999px;
  
  --transition: all 0.25s cubic-bezier(0.25, 0.8, 0.25, 1);
}

*, *::before, *::after {
  box-sizing: border-box;
}

html {
  scroll-behavior: smooth;
  overflow-x: hidden;
}

body {
  font-family: var(--font-body) !important;
  background-color: var(--bg-page);
  color: var(--ink);
  line-height: 1.55;
  margin: 0;
  padding: 0;
  -webkit-font-smoothing: antialiased;
}

a {
  text-decoration: none;
  color: inherit;
}

.about-page-wrapper {
  width: 100%;
  overflow-x: hidden;
}

.container,
.main-container {
  width: min(1360px, 94%);
  margin: 0 auto;
  position: relative;
  box-sizing: border-box;
}

/* =========================================================
   2. HERO ROOT & LUXURY ABOUT BANNER (NO TABS)
========================================================= */
.policy-hero-root {
  position: relative;
  width: 100%;
  max-width: 100%;
  padding-top: 88px;
  padding-bottom: 50px;
  background: #061912;
  overflow: hidden;
  isolation: isolate;
  border-bottom: 1px solid rgba(212, 175, 55, 0.2);
}

.hero-bg {
  position: absolute;
  inset: 0;
  background: linear-gradient(
      105deg,
      rgba(5, 26, 19, 0.95) 0%,
      rgba(7, 45, 33, 0.88) 42%,
      rgba(8, 55, 40, 0.65) 70%,
      rgba(10, 62, 46, 0.30) 100%
    ),
    url("https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1600&q=80")
      center center/cover no-repeat;
  z-index: -3;
}

.hero-glow-1 {
  position: absolute;
  width: 340px;
  height: 340px;
  left: -80px;
  top: 0%;
  background: #008755;
  filter: blur(120px);
  opacity: 0.25;
  border-radius: 50%;
  pointer-events: none;
  z-index: -2;
}

.hero-glow-2 {
  position: absolute;
  width: 300px;
  height: 300px;
  right: -50px;
  bottom: 0%;
  background: #d4a737;
  filter: blur(120px);
  opacity: 0.22;
  border-radius: 50%;
  pointer-events: none;
  z-index: -2;
}

.policy-hero-content {
  padding: 10px 0 10px 0;
  width: 100%;
}

.policy-hero-wrapper {
  display: grid;
  grid-template-columns: 1.25fr 0.75fr;
  gap: 36px;
  align-items: center;
}

.policy-tags {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
  margin-bottom: 14px;
}

.policy-tags span {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 5px 13px;
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(212, 175, 55, 0.35);
  border-radius: 20px;
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 700;
  color: #f7e4b2;
  text-transform: uppercase;
  letter-spacing: 0.04em;
}

.policy-tags span i {
  color: var(--gold);
}

.policy-left h1 {
  font-family: var(--font-heading) !important;
  font-size: clamp(2.1rem, 3.6vw, 3.1rem) !important;
  line-height: 1.15 !important;
  font-weight: 700 !important;
  color: #ffffff !important;
  margin: 0 0 10px 0;
  letter-spacing: -0.015em;
}

.policy-left h1 span {
  color: var(--gold-light);
  font-style: italic;
  display: inline;
}

.hero-gold-line {
  width: 140px;
  height: 2.5px;
  border-radius: 10px;
  margin: 0 0 14px 0;
  background: linear-gradient(90deg, #c99637, #f7de97, transparent);
}

.policy-left p {
  font-family: var(--font-body) !important;
  font-size: 0.95rem !important; /* 15px */
  line-height: 1.68 !important;
  color: rgba(255, 255, 255, 0.88) !important;
  margin-bottom: 22px;
  max-width: 640px;
}

.policy-buttons {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
  margin-bottom: 26px;
}

.btn-policy {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 10px 22px;
  background: linear-gradient(135deg, #d4a64b, #f5d787);
  color: #121f18 !important;
  font-family: var(--font-body) !important;
  font-size: 13px !important;
  font-weight: 700 !important;
  border-radius: var(--radius-full);
  transition: var(--transition);
  box-shadow: 0 4px 14px rgba(212, 166, 75, 0.35);
  cursor: pointer;
  border: none;
  text-decoration: none;
}

.btn-policy:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(212, 166, 75, 0.5);
  color: #061912 !important;
}

.btn-policy-outline {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 9px 20px;
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.25);
  color: #ffffff !important;
  font-family: var(--font-body) !important;
  font-size: 13px !important;
  font-weight: 600 !important;
  border-radius: var(--radius-full);
  backdrop-filter: blur(8px);
  transition: var(--transition);
  cursor: pointer;
  text-decoration: none;
}

.btn-policy-outline:hover {
  background: rgba(255, 255, 255, 0.16);
  border-color: var(--gold);
  color: var(--gold-light) !important;
  transform: translateY(-2px);
}

.policy-features {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 12px;
}

.policy-features .feature {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 14px;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.10);
  border-radius: var(--radius-sm);
  backdrop-filter: blur(8px);
}

.policy-features .feature i {
  font-size: 16px;
  color: var(--gold);
}

.policy-features .feature h4 {
  margin: 0 0 2px 0;
  font-family: var(--font-body) !important;
  font-size: 12px !important;
  font-weight: 700 !important;
  color: #ffffff !important;
}

.policy-features .feature span {
  font-family: var(--font-body) !important;
  font-size: 11px !important;
  color: rgba(255, 255, 255, 0.75) !important;
}

/* Right Visual Banner with Floating Glass Cards */
.policy-right {
  position: relative;
}

.policy-image-wrap {
  position: relative;
  border-radius: var(--radius-md);
  overflow: hidden;
  box-shadow: 0 16px 40px rgba(0, 0, 0, 0.45);
  border: 1.5px solid rgba(212, 175, 55, 0.35);
  height: 250px;
}

.policy-image-wrap img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  transition: transform 0.6s ease;
}

.policy-image-wrap:hover img {
  transform: scale(1.05);
}

.float-card {
  position: absolute;
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 8px 14px;
  background: rgba(6, 25, 18, 0.90);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border: 1px solid rgba(212, 175, 55, 0.45);
  border-radius: var(--radius-sm);
  color: #ffffff;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
}

.float-card.one {
  top: 14px;
  left: 14px;
}

.float-card.two {
  bottom: 14px;
  right: 14px;
}

.float-card .icon {
  width: 32px;
  height: 32px;
  border-radius: 8px;
  background: rgba(212, 175, 55, 0.25);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 13px;
  color: var(--gold-light);
}

.float-card h3 {
  margin: 0;
  font-family: var(--font-body) !important;
  font-size: 12px !important;
  font-weight: 700 !important;
  color: #ffffff;
}

.float-card p {
  margin: 0;
  font-family: var(--font-body) !important;
  font-size: 10.5px !important;
  color: var(--gold-light) !important;
}

/* =========================================================
   3. SECTION 2: PREMIUM ABOUT SECTION (ABOUT INSIGHT BY HARSH)
========================================================= */
.premium-about {
  position: relative;
  padding: 70px 0;
  overflow: hidden;
  background: linear-gradient(180deg, #f8fafc, #eef2f7);
}

.about-bg {
  position: absolute;
  inset: 0;
  pointer-events: none;
}

.about-bg::before {
  content: "";
  position: absolute;
  width: 450px;
  height: 450px;
  border-radius: 50%;
  background: rgba(212, 175, 55, 0.08);
  top: -120px;
  left: -120px;
  filter: blur(90px);
}

.about-bg::after {
  content: "";
  position: absolute;
  width: 420px;
  height: 420px;
  border-radius: 50%;
  background: rgba(6, 32, 23, 0.05);
  right: -100px;
  bottom: -100px;
  filter: blur(90px);
}

.about-grid {
  display: grid;
  grid-template-columns: 1fr 1.15fr;
  gap: 55px;
  align-items: center;
}

.about-left {
  position: relative;
}

.image-wrapper {
  position: relative;
  overflow: hidden;
  border-radius: 28px;
  box-shadow: 0 25px 60px rgba(6, 35, 25, 0.12);
  border: 1.5px solid rgba(212, 175, 55, 0.25);
}

.image-wrapper img {
  width: 100%;
  height: 520px;
  object-fit: cover;
  display: block;
  transition: transform 0.8s ease;
}

.image-wrapper:hover img {
  transform: scale(1.04);
}

.image-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(to top, rgba(6, 25, 18, 0.55), rgba(6, 25, 18, 0.05));
}

/* Floating Metric Badges on About Image */
.about-floating-card {
  position: absolute;
  padding: 12px 18px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.92);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  border: 1px solid rgba(212, 175, 55, 0.35);
  box-shadow: 0 16px 35px rgba(6, 35, 25, 0.12);
  display: flex;
  align-items: center;
  gap: 14px;
  transition: var(--transition);
  z-index: 2;
}

.about-floating-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 20px 45px rgba(6, 35, 25, 0.18);
}

.about-card-1 {
  top: 24px;
  left: -20px;
}

.about-card-2 {
  right: -20px;
  top: 50%;
  transform: translateY(-50%);
}

.about-card-2:hover {
  transform: translateY(calc(-50% - 5px));
}

.about-card-3 {
  bottom: 24px;
  left: 20px;
}

.about-icon-box {
  width: 46px;
  height: 46px;
  min-width: 46px;
  border-radius: 12px;
  display: flex;
  justify-content: center;
  align-items: center;
  background: linear-gradient(135deg, #FFD76A, #D4AF37);
  color: #062017;
  font-size: 18px;
  box-shadow: 0 8px 20px rgba(212, 175, 55, 0.35);
}

.about-floating-card h3 {
  font-family: var(--font-heading) !important;
  font-size: 22px !important;
  font-weight: 700 !important;
  color: #062017 !important;
  margin: 0 0 2px;
  line-height: 1.1;
}

.about-floating-card p {
  margin: 0;
  font-family: var(--font-body) !important;
  color: var(--ink-soft) !important;
  font-size: 11.5px !important;
  font-weight: 600 !important;
}

/* About Right Content */
.about-right {
  position: relative;
}

.section-badge-tag {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 6px 16px;
  border-radius: 50px;
  background: #fff6dd;
  border: 1px solid rgba(212, 175, 55, 0.4);
  color: #996c00;
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 800;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  margin-bottom: 12px;
}

.section-badge-tag::before {
  content: "";
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: #D4AF37;
}

.about-right h2 {
  font-family: var(--font-heading) !important;
  font-size: clamp(1.85rem, 2.8vw, 2.45rem) !important;
  font-weight: 700 !important;
  line-height: 1.2 !important;
  color: #062017 !important;
  margin: 0 0 12px 0;
  letter-spacing: -0.015em;
}

.about-right h2 span {
  background: linear-gradient(135deg, #0b4d3b, #12845a);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  font-style: italic;
}

.about-gold-line {
  width: 90px;
  height: 2.5px;
  border-radius: 10px;
  margin: 0 0 16px 0;
  background: linear-gradient(90deg, #c99637, #f7de97, transparent);
}

.about-right p.lead-desc {
  font-family: var(--font-body) !important;
  font-size: 14.5px !important;
  line-height: 1.7 !important;
  color: var(--ink-soft) !important;
  margin-bottom: 24px;
}

/* Feature Grid inside About Section */
.feature-list-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 14px;
  margin-bottom: 28px;
}

.about-feature-item {
  position: relative;
  display: flex;
  align-items: flex-start;
  gap: 12px;
  padding: 16px;
  background: #ffffff;
  border-radius: var(--radius-md);
  border: 1px solid rgba(6, 35, 25, 0.08);
  overflow: hidden;
  transition: var(--transition);
  box-shadow: 0 6px 18px rgba(6, 35, 25, 0.04);
}

.about-feature-item::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 3.5px;
  height: 100%;
  background: linear-gradient(180deg, #FFD76A, #D4AF37);
}

.about-feature-item:hover {
  transform: translateY(-4px);
  border-color: rgba(212, 175, 55, 0.4);
  box-shadow: 0 12px 28px rgba(6, 35, 25, 0.08);
}

.about-feature-icon {
  width: 42px;
  height: 42px;
  min-width: 42px;
  border-radius: 10px;
  display: flex;
  justify-content: center;
  align-items: center;
  background: linear-gradient(135deg, #FFD76A, #D4AF37);
  color: #062017;
  font-size: 16px;
  box-shadow: 0 6px 16px rgba(212, 175, 55, 0.3);
  transition: var(--transition);
}

.about-feature-item:hover .about-feature-icon {
  transform: scale(1.08);
}

.about-feature-item h4 {
  margin: 0 0 4px;
  font-family: var(--font-body) !important;
  font-size: 14px !important;
  color: #062017 !important;
  font-weight: 700 !important;
}

.about-feature-item span {
  font-family: var(--font-body) !important;
  color: var(--ink-soft) !important;
  line-height: 1.5 !important;
  font-size: 12px !important;
  display: block;
}

.about-buttons {
  display: flex;
  align-items: center;
  gap: 12px;
}

.btn-forest {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 10px 22px;
  background: linear-gradient(135deg, #062319, #0b4d3b);
  color: #ffffff !important;
  font-family: var(--font-body) !important;
  font-size: 13px !important;
  font-weight: 700 !important;
  border-radius: var(--radius-full);
  transition: var(--transition);
  box-shadow: 0 4px 14px rgba(6, 35, 25, 0.25);
  text-decoration: none;
}

.btn-forest:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 22px rgba(6, 35, 25, 0.35);
  background: linear-gradient(135deg, #0b4d3b, #12845a);
}

/* =========================================================
   4. SECTION 3: WHY CHOOSE US (WHY CHOOSE INSIGHT BY HARSH)
========================================================= */
.why-us-section {
  position: relative;
  padding: 65px 0;
  background: linear-gradient(180deg, #ffffff, #f7f9fc);
  overflow: hidden;
  border-top: 1px solid var(--border-light);
  border-bottom: 1px solid var(--border-light);
}

.why-bg-shape {
  position: absolute;
  border-radius: 50%;
  filter: blur(100px);
  z-index: 0;
  pointer-events: none;
}

.shape-one {
  width: 380px;
  height: 380px;
  background: rgba(212, 175, 55, 0.08);
  top: -100px;
  left: -100px;
}

.shape-two {
  width: 420px;
  height: 420px;
  background: rgba(6, 32, 23, 0.04);
  right: -120px;
  bottom: -120px;
}

.section-heading-center {
  position: relative;
  z-index: 2;
  max-width: 820px;
  margin: 0 auto 45px;
  text-align: center;
}

.section-heading-center h2 {
  font-family: var(--font-heading) !important;
  font-size: clamp(1.85rem, 2.8vw, 2.45rem) !important;
  line-height: 1.2 !important;
  color: #062017 !important;
  margin: 0 0 10px;
  font-weight: 700 !important;
  letter-spacing: -0.015em;
}

.section-heading-center h2 span {
  background: linear-gradient(135deg, #0b4d3b, #12845a);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  font-style: italic;
}

.center-gold-line {
  width: 100px;
  height: 2.5px;
  border-radius: 10px;
  margin: 0 auto 14px;
  background: linear-gradient(90deg, transparent, #c99637, #f7de97, transparent);
}

.section-heading-center p {
  font-family: var(--font-body) !important;
  max-width: 740px;
  margin: 0 auto;
  font-size: 14.5px !important;
  line-height: 1.7 !important;
  color: var(--ink-soft) !important;
}

.why-grid-container {
  position: relative;
  z-index: 2;
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 24px;
}

.why-card {
  position: relative;
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  border: 1px solid rgba(6, 35, 25, 0.09);
  border-radius: var(--radius-lg);
  padding: 30px 28px;
  overflow: hidden;
  transition: var(--transition);
  box-shadow: var(--shadow-sm);
}

.why-card::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 0;
  height: 100%;
  background: linear-gradient(135deg, #FFD76A, #D4AF37);
  opacity: 0.08;
  transition: 0.4s ease;
}

.why-card:hover::before {
  width: 100%;
}

.why-card:hover {
  transform: translateY(-6px);
  border-color: rgba(212, 175, 55, 0.45);
  box-shadow: 0 18px 40px rgba(6, 35, 25, 0.09);
}

.why-card-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  position: relative;
  z-index: 2;
}

.why-card-top span.watermark-number {
  font-family: var(--font-heading) !important;
  font-size: 38px;
  font-weight: 700;
  color: rgba(212, 175, 55, 0.35);
  line-height: 1;
}

.why-icon {
  width: 58px;
  height: 58px;
  border-radius: 16px;
  background: linear-gradient(135deg, #FFD76A, #D4AF37);
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 22px;
  color: #062017;
  box-shadow: 0 10px 24px rgba(212, 175, 55, 0.35);
  transition: var(--transition);
}

.why-card:hover .why-icon {
  transform: rotate(6deg) scale(1.06);
}

.why-card h3 {
  position: relative;
  z-index: 2;
  font-family: var(--font-heading) !important;
  font-size: 22px !important;
  color: #062017 !important;
  margin: 0 0 10px;
  font-weight: 700 !important;
}

.why-card p {
  position: relative;
  z-index: 2;
  font-family: var(--font-body) !important;
  color: var(--ink-soft) !important;
  font-size: 13.5px !important;
  line-height: 1.65 !important;
  margin: 0 0 20px;
}

.why-card a.learn-more-link {
  position: relative;
  z-index: 2;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  color: #0b4d3b;
  font-family: var(--font-body) !important;
  font-size: 13px !important;
  font-weight: 700 !important;
  text-decoration: none;
  transition: var(--transition);
}

.why-card a.learn-more-link i {
  transition: transform 0.3s ease;
  font-size: 12px;
}

.why-card:hover a.learn-more-link {
  color: #996c00;
}

.why-card:hover a.learn-more-link i {
  transform: translateX(6px);
}

/* =========================================================
   5. SECTION 4: OUR PREMIUM SERVICES (DARK LUXURY SECTION)
========================================================= */
.services-section {
  position: relative;
  padding: 70px 0;
  background: linear-gradient(180deg, #061b15 0%, #0d2a20 100%);
  overflow: hidden;
}

.services-section::before {
  content: "";
  position: absolute;
  width: 480px;
  height: 480px;
  background: rgba(212, 175, 55, 0.08);
  border-radius: 50%;
  top: -180px;
  right: -180px;
  filter: blur(110px);
  pointer-events: none;
}

.services-section::after {
  content: "";
  position: absolute;
  width: 420px;
  height: 420px;
  background: rgba(255, 255, 255, 0.03);
  border-radius: 50%;
  bottom: -150px;
  left: -150px;
  filter: blur(100px);
  pointer-events: none;
}

.services-section .section-heading-center h2 {
  color: #ffffff !important;
}

.services-section .section-heading-center h2 span {
  background: linear-gradient(135deg, #FFD76A, #D4AF37);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.services-section .section-heading-center p {
  color: #b9c5bf !important;
}

.services-badge-dark {
  display: inline-block;
  padding: 6px 16px;
  background: rgba(212, 175, 55, 0.12);
  border: 1px solid rgba(212, 175, 55, 0.35);
  color: #FFD76A;
  border-radius: 50px;
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 800;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  margin-bottom: 12px;
}

.services-grid-container {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
  position: relative;
  z-index: 2;
}

.service-card {
  position: relative;
  padding: 32px 26px;
  border-radius: var(--radius-lg);
  overflow: hidden;
  background: rgba(255, 255, 255, 0.05);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  border: 1px solid rgba(255, 255, 255, 0.09);
  transition: var(--transition);
}

.service-card::before {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, rgba(212, 175, 55, 0.14), transparent);
  opacity: 0;
  transition: var(--transition);
}

.service-card:hover {
  transform: translateY(-8px);
  border-color: rgba(212, 175, 55, 0.45);
  box-shadow: 0 24px 50px rgba(0, 0, 0, 0.35);
}

.service-card:hover::before {
  opacity: 1;
}

.service-icon {
  width: 58px;
  height: 58px;
  border-radius: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #FFD76A, #D4AF37);
  color: #062017;
  font-size: 22px;
  margin-bottom: 20px;
  box-shadow: 0 10px 24px rgba(212, 175, 55, 0.30);
  transition: var(--transition);
  position: relative;
  z-index: 2;
}

.service-card:hover .service-icon {
  transform: rotate(8deg) scale(1.06);
}

.service-card h3 {
  color: #ffffff !important;
  font-family: var(--font-heading) !important;
  font-size: 22px !important;
  font-weight: 700 !important;
  margin: 0 0 10px;
  position: relative;
  z-index: 2;
}

.service-card p {
  color: #c4cec9 !important;
  font-family: var(--font-body) !important;
  font-size: 13.5px !important;
  line-height: 1.65 !important;
  margin: 0 0 22px;
  position: relative;
  z-index: 2;
}

.service-card a.service-explore-link {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  color: #FFD76A;
  text-decoration: none;
  font-family: var(--font-body) !important;
  font-size: 13px !important;
  font-weight: 700 !important;
  transition: var(--transition);
  position: relative;
  z-index: 2;
}

.service-card a.service-explore-link i {
  transition: transform 0.3s ease;
  font-size: 12px;
}

.service-card:hover a.service-explore-link i {
  transform: translateX(6px);
}

/* =========================================================
   6. RESPONSIVE MEDIA QUERIES
========================================================= */
@media (max-width: 1100px) {
  .services-grid-container {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 991px) {
  .policy-hero-wrapper {
    grid-template-columns: 1fr;
    gap: 28px;
    text-align: center;
  }
  
  .policy-tags,
  .policy-buttons {
    justify-content: center;
  }
  
  .hero-gold-line {
    margin: 0 auto 14px;
  }
  
  .policy-left p {
    margin-left: auto;
    margin-right: auto;
  }
  
  .policy-features {
    grid-template-columns: 1fr;
  }
  
  .about-grid {
    grid-template-columns: 1fr;
    gap: 40px;
  }
  
  .about-right {
    text-align: center;
  }
  
  .about-gold-line {
    margin: 0 auto 16px;
  }
  
  .about-buttons {
    justify-content: center;
  }
  
  .why-grid-container {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 768px) {
  .policy-hero-root {
    padding-top: 60px;
    padding-bottom: 35px;
  }
  
  .policy-left h1 {
    font-size: 26px !important;
  }
  
  .policy-image-wrap {
    height: 200px;
  }
  
  .feature-list-grid {
    grid-template-columns: 1fr;
  }
  
  .services-grid-container {
    grid-template-columns: 1fr;
  }
  
  .image-wrapper img {
    height: 380px;
  }
  
  .about-floating-card {
    position: relative;
    left: 0 !important;
    right: 0 !important;
    top: 0 !important;
    bottom: 0 !important;
    transform: none !important;
    margin: 10px 0;
  }
}
</style>

<div class="about-page-wrapper">

    <!-- =========================================================
         SECTION 1: HERO BANNER (TAILORED FOR ABOUT US - NO TABS)
    ========================================================= -->
    <section class="policy-hero-root" id="aboutHero">
        <div class="hero-bg"></div>
        <div class="hero-glow-1"></div>
        <div class="hero-glow-2"></div>

        <!-- Hero Content Area -->
        <div class="policy-hero-content">
            <div class="container">
                <div class="policy-hero-wrapper">
                    <!-- Hero Left Column -->
                    <div class="policy-left">
                        <div class="policy-tags">
                            <span><i class="fa-solid fa-hotel"></i> About INSIGHT by HARSH</span>
                            <span><i class="fa-solid fa-shield-halved"></i> Institutional Advisory</span>
                            <span><i class="fa-solid fa-chart-line"></i> CA-Backed Intelligence</span>
                        </div>

                        <h1>
                            Where <span>Hospitality</span><br>
                            Investments Meet <span>Intelligence.</span>
                        </h1>

                        <div class="hero-gold-line"></div>

                        <p>
                            We combine Chartered Accountancy expertise, hospitality domain authority, and deep market relationships to empower hotel owners, investors, and developers across India with high-yield advisory.
                        </p>

                        <div class="policy-buttons">
                            <a href="{{ Route::has('frontend.property.index') ? route('frontend.property.index') : (Route::has('property.index') ? route('property.index') : '#') }}" class="btn-policy">
                                <i class="fa-solid fa-compass"></i> Explore Marketplace
                            </a>
                            <a href="#aboutDetails" class="btn-policy-outline">
                                <i class="fa-solid fa-user-tie"></i> Talk to Advisor
                            </a>
                        </div>

                        <div class="policy-features">
                            <div class="feature">
                                <i class="fa-solid fa-hotel"></i>
                                <div>
                                    <h4>₹1,000Cr+ Portfolio</h4>
                                    <span>Verified Hospitality Assets</span>
                                </div>
                            </div>
                            <div class="feature">
                                <i class="fa-solid fa-chart-line"></i>
                                <div>
                                    <h4>Institutional Advisory</h4>
                                    <span>Feasibility & Financial Audit</span>
                                </div>
                            </div>
                            <div class="feature">
                                <i class="fa-solid fa-landmark"></i>
                                <div>
                                    <h4>Tourism Policy</h4>
                                    <span>Subsidy & Approvals</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hero Right Column (Luxury Visual with Floating Badges) -->
                    <div class="policy-right">
                        <div class="policy-image-wrap">
                            <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=900&q=80" alt="Luxury Hospitality Resort">
                            <div class="float-card one">
                                <div class="icon">
                                    <i class="fa-solid fa-hotel"></i>
                                </div>
                                <div>
                                    <h3>Luxury Resort Opportunity</h3>
                                    <p>Madhya Pradesh & Goa</p>
                                </div>
                            </div>
                            <div class="float-card two">
                                <div class="icon">
                                    <i class="fa-solid fa-indian-rupee-sign"></i>
                                </div>
                                <div>
                                    <h3>₹1000Cr+ Deals</h3>
                                    <p>Verified Valuation</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
         SECTION 2: ABOUT INSIGHT BY HARSH
    ========================================================= -->
    <section class="premium-about" id="aboutDetails">
        <div class="about-bg"></div>
        <div class="container">
            <div class="about-grid">
                <!-- Left Visual Image & Floating Statistic Cards -->
                <div class="about-left">
                    <div class="image-wrapper">
                        <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1200&q=90" alt="Luxury Hotel Advisory">
                        <div class="image-overlay"></div>
                    </div>

                    <!-- Card 1 -->
                    <div class="about-floating-card about-card-1">
                        <div class="about-icon-box">
                            <i class="fa-solid fa-hotel"></i>
                        </div>
                        <div>
                            <h3>250+</h3>
                            <p>Hospitality Assets</p>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="about-floating-card about-card-2">
                        <div class="about-icon-box">
                            <i class="fa-solid fa-indian-rupee-sign"></i>
                        </div>
                        <div>
                            <h3>₹1000Cr+</h3>
                            <p>Investment Value</p>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="about-floating-card about-card-3">
                        <div class="about-icon-box">
                            <i class="fa-solid fa-ranking-star"></i>
                        </div>
                        <div>
                            <h3>100%</h3>
                            <p>Verified Deals</p>
                        </div>
                    </div>
                </div>

                <!-- Right Content & Feature Boxes -->
                <div class="about-right">
                    <span class="section-badge-tag">ABOUT INSIGHT BY HARSH</span>

                    <h2>
                        India's Most Trusted <span>Hospitality Investment</span> Advisory Platform
                    </h2>

                    <div class="about-gold-line"></div>

                    <p class="lead-desc">
                        We connect investors, hotel owners, developers, brands and hospitality professionals through one intelligent ecosystem offering verified investment opportunities, financial advisory, tourism policy consulting and strategic partnerships.
                    </p>

                    <div class="feature-list-grid">
                        <div class="about-feature-item">
                            <div class="about-feature-icon">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                            <div>
                                <h4>Verified Assets</h4>
                                <span>Hotels, Resorts, Projects & Tourism Land.</span>
                            </div>
                        </div>

                        <div class="about-feature-item">
                            <div class="about-feature-icon">
                                <i class="fa-solid fa-chart-line"></i>
                            </div>
                            <div>
                                <h4>Investment Advisory</h4>
                                <span>Hospitality Planning & Financial Strategy.</span>
                            </div>
                        </div>

                        <div class="about-feature-item">
                            <div class="about-feature-icon">
                                <i class="fa-solid fa-building"></i>
                            </div>
                            <div>
                                <h4>Luxury Brand Tie-ups</h4>
                                <span>Hotel Management & Franchise Deals.</span>
                            </div>
                        </div>

                        <div class="about-feature-item">
                            <div class="about-feature-icon">
                                <i class="fa-solid fa-landmark"></i>
                            </div>
                            <div>
                                <h4>Tourism Policy Support</h4>
                                <span>Government Subsidy & Compliance.</span>
                            </div>
                        </div>
                    </div>

                    <div class="about-buttons">
                        <a href="{{ Route::has('frontend.property.index') ? route('frontend.property.index') : (Route::has('property.index') ? route('property.index') : '#') }}" class="btn-forest">
                            <i class="fa-solid fa-arrow-trend-up"></i> Explore Marketplace
                        </a>
                        <a href="#premiumServices" class="btn-policy">
                            <i class="fa-solid fa-handshake"></i> Our Services
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
         SECTION 3: WHY CHOOSE US
    ========================================================= -->
    <section class="why-us-section" id="whyChooseUs">
        <div class="why-bg-shape shape-one"></div>
        <div class="why-bg-shape shape-two"></div>

        <div class="container">
            <div class="section-heading-center">
                <span class="section-badge-tag">WHY CHOOSE INSIGHT BY HARSH</span>
                <h2>The Most Trusted <span>Hospitality Investment</span> Advisory Platform</h2>
                <div class="center-gold-line"></div>
                <p>
                    We combine Chartered Accountancy expertise, hospitality industry knowledge and investment intelligence to deliver premium advisory solutions for hotels, resorts, commercial assets and tourism projects.
                </p>
            </div>

            <div class="why-grid-container">
                <!-- Card 01 -->
                <div class="why-card">
                    <div class="why-card-top">
                        <div class="why-icon">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        <span class="watermark-number">01</span>
                    </div>
                    <h3>Investment Intelligence</h3>
                    <p>
                        Accurate feasibility studies, ROI analysis, valuation and investment planning for premium hospitality assets with institutional rigor.
                    </p>
                    <a href="{{ Route::has('frontend.property.index') ? route('frontend.property.index') : (Route::has('property.index') ? route('property.index') : '#') }}" class="learn-more-link">
                        Learn More <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Card 02 -->
                <div class="why-card">
                    <div class="why-card-top">
                        <div class="why-icon">
                            <i class="fa-solid fa-building"></i>
                        </div>
                        <span class="watermark-number">02</span>
                    </div>
                    <h3>Luxury Hotel Advisory</h3>
                    <p>
                        Hotel acquisitions, leasing, management contracts, luxury brand partnerships and operator selection tailored to high-yield outcomes.
                    </p>
                    <a href="{{ Route::has('frontend.brand.index') ? route('frontend.brand.index') : (Route::has('brand.index') ? route('brand.index') : '#') }}" class="learn-more-link">
                        Learn More <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Card 03 -->
                <div class="why-card">
                    <div class="why-card-top">
                        <div class="why-icon">
                            <i class="fa-solid fa-landmark"></i>
                        </div>
                        <span class="watermark-number">03</span>
                    </div>
                    <h3>Tourism Policy Experts</h3>
                    <p>
                        Government subsidies (15%–20%), regulatory approvals, registrations, state tourism incentives and pre-filing compliance audit support.
                    </p>
                    <a href="{{ Route::has('frontend.subsidyy') ? route('frontend.subsidyy') : (Route::has('subsidyy') ? route('subsidyy') : '#') }}" class="learn-more-link">
                        Learn More <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Card 04 -->
                <div class="why-card">
                    <div class="why-card-top">
                        <div class="why-icon">
                            <i class="fa-solid fa-handshake"></i>
                        </div>
                        <span class="watermark-number">04</span>
                    </div>
                    <h3>Strategic Partnerships</h3>
                    <p>
                        Connecting verified investors, developers, hotel brands and hospitality professionals through one confidential and premium ecosystem.
                    </p>
                    <a href="{{ Route::has('frontend.property.index') ? route('frontend.property.index') : (Route::has('property.index') ? route('property.index') : '#') }}" class="learn-more-link">
                        Learn More <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
         SECTION 4: OUR PREMIUM SERVICES (DARK LUXURY SECTION)
    ========================================================= -->
    <section class="services-section" id="premiumServices">
        <div class="container">
            <div class="section-heading-center">
                <span class="services-badge-dark">OUR PREMIUM SERVICES</span>
                <h2>Complete <span>Hospitality Solutions</span></h2>
                <div class="center-gold-line"></div>
                <p>
                    From hospitality investments to hotel management, government subsidies, strategic partnerships and luxury asset advisory.
                </p>
            </div>

            <div class="services-grid-container">
                <!-- Service 1 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fa-solid fa-hotel"></i>
                    </div>
                    <h3>Hotel Investment</h3>
                    <p>
                        Luxury hotels, boutique resorts, hospitality projects and verified investment opportunities across India.
                    </p>
                    <a href="{{ Route::has('frontend.property.index') ? route('frontend.property.index') : (Route::has('property.index') ? route('property.index') : '#') }}" class="service-explore-link">
                        Explore <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Service 2 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <h3>Financial Advisory</h3>
                    <p>
                        Feasibility reports, valuation assessments, ROI financial modeling and Chartered Accountancy consultancy.
                    </p>
                    <a href="{{ Route::has('frontend.property.index') ? route('frontend.property.index') : (Route::has('property.index') ? route('property.index') : '#') }}" class="service-explore-link">
                        Explore <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Service 3 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fa-solid fa-landmark"></i>
                    </div>
                    <h3>Tourism Policy</h3>
                    <p>
                        Government subsidy calculation, statutory approvals, registrations and state tourism incentive schemes.
                    </p>
                    <a href="{{ Route::has('frontend.subsidyy') ? route('frontend.subsidyy') : (Route::has('subsidyy') ? route('subsidyy') : '#') }}" class="service-explore-link">
                        Explore <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Service 4 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fa-solid fa-handshake"></i>
                    </div>
                    <h3>Brand Partnerships</h3>
                    <p>
                        Domestic & international hotel brands, leasing, franchise negotiations and operator management contracts.
                    </p>
                    <a href="{{ Route::has('frontend.brand.index') ? route('frontend.brand.index') : (Route::has('brand.index') ? route('brand.index') : '#') }}" class="service-explore-link">
                        Explore <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Service 5 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                    <h3>Land Advisory</h3>
                    <p>
                        Premium tourism land parcels, commercial land acquisition, master planning and project feasibility.
                    </p>
                    <a href="{{ Route::has('frontend.property.index') ? route('frontend.property.index') : (Route::has('property.index') ? route('property.index') : '#') }}" class="service-explore-link">
                        Explore <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Service 6 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h3>Strategic Network</h3>
                    <p>
                        Institutional investors, hotel owners, CA consultants, seasoned operators and master developers.
                    </p>
                    <a href="{{ Route::has('frontend.jobs.index') ? route('frontend.jobs.index') : (Route::has('jobs.index') ? route('jobs.index') : '#') }}" class="service-explore-link">
                        Explore <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

</div>

@endsection
