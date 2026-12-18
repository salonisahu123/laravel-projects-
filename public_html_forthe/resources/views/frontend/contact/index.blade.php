@extends('frontend.layouts.app')

@section('title', 'Contact Us | INSIGHT by HARSH - Hospitality Investment Advisory')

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

.contact-page-wrapper {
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
   2. HERO ROOT & LUXURY CONTACT BANNER (NO TABS)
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
    url("https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=1600&q=80")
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
   3. SECTION 2: SHOWCASE & DIRECT ADVISORY CHANNELS
========================================================= */
.vendor-showcase {
  padding: 65px 0;
  background: #f7f5ef;
  position: relative;
  overflow: hidden;
}

.vendor-showcase::before {
  content: "";
  position: absolute;
  width: 450px;
  height: 450px;
  border-radius: 50%;
  background: rgba(15, 92, 62, 0.05);
  top: -150px;
  right: -150px;
  pointer-events: none;
}

.vendor-showcase-box {
  display: grid;
  grid-template-columns: 480px 1fr;
  align-items: center;
  gap: 55px;
}

.vendor-showcase-image {
  position: relative;
  height: 480px;
  border-radius: 28px;
  overflow: hidden;
  box-shadow: 0 25px 60px rgba(6, 35, 25, 0.12);
  border: 1.5px solid rgba(212, 175, 55, 0.25);
}

.vendor-showcase-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.7s ease;
}

.vendor-showcase-image:hover img {
  transform: scale(1.05);
}

.vendor-image-overlay {
  position: absolute;
  inset: 0;
  display: flex;
  flex-direction: column;
  justify-content: flex-end;
  padding: 32px;
  background: linear-gradient(to top, rgba(6, 25, 18, 0.88), rgba(6, 25, 18, 0.25), transparent);
}

.vendor-image-overlay span {
  display: inline-block;
  width: max-content;
  padding: 6px 14px;
  border-radius: 30px;
  background: rgba(212, 175, 55, 0.2);
  border: 1px solid rgba(212, 175, 55, 0.45);
  color: #f4d36b;
  font-family: var(--font-body);
  font-size: 11px;
  letter-spacing: 1px;
  font-weight: 700;
  text-transform: uppercase;
  margin-bottom: 12px;
}

.vendor-image-overlay h3 {
  color: #ffffff !important;
  font-family: var(--font-heading) !important;
  font-size: 26px !important;
  line-height: 1.25;
  margin: 0;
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

.vendor-showcase-content h2 {
  font-family: var(--font-heading) !important;
  font-size: clamp(1.85rem, 2.8vw, 2.45rem) !important;
  line-height: 1.2 !important;
  color: #062017 !important;
  margin: 0 0 12px 0;
  font-weight: 700 !important;
  letter-spacing: -0.015em;
}

.vendor-showcase-content h2 span {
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

.vendor-showcase-content p.lead-text {
  font-family: var(--font-body) !important;
  font-size: 14.5px !important;
  line-height: 1.7 !important;
  color: var(--ink-soft) !important;
  margin-bottom: 24px;
}

.vendor-list-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 12px;
  margin-bottom: 28px;
}

.vendor-list-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 14px 16px;
  border-radius: var(--radius-md);
  background: #ffffff;
  border: 1px solid rgba(6, 35, 25, 0.08);
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
  transition: var(--transition);
  font-family: var(--font-body) !important;
  font-weight: 600 !important;
  font-size: 13px !important;
  color: #062017 !important;
}

.vendor-list-item:hover {
  transform: translateY(-3px);
  background: #0b4d3b;
  color: #ffffff !important;
  border-color: #0b4d3b;
}

.vendor-list-item:hover i {
  background: #d4af37;
  color: #062017;
}

.vendor-list-item i {
  width: 28px;
  height: 28px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #d4af37;
  color: #062017;
  font-size: 12px;
  flex-shrink: 0;
  transition: var(--transition);
}

.contact-action-row {
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
}

/* =========================================================
   4. SECTION 3: PREMIUM DIRECT INQUIRY & EQUAL-HEIGHT GRID
========================================================= */
.vendor-premium-section {
  position: relative;
  padding: 65px 0;
  overflow: hidden;
  background: linear-gradient(135deg, #06241a 0%, #0b3d2e 55%, #114f39 100%);
}

.vendor-premium-shape {
  position: absolute;
  border-radius: 50%;
  pointer-events: none;
}

.shape-one {
  width: 550px;
  height: 550px;
  right: -180px;
  top: -180px;
  background: radial-gradient(circle, rgba(212, 175, 55, 0.18), transparent 70%);
}

.shape-two {
  width: 450px;
  height: 450px;
  left: -150px;
  bottom: -150px;
  background: radial-gradient(circle, rgba(255, 255, 255, 0.04), transparent 70%);
}

/* Equal Height 2-Column Grid (Image Left & Form Right) */
.vendor-premium-wrapper {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 32px;
  align-items: stretch;
  position: relative;
  z-index: 5;
}

.vendor-left-side {
  display: flex;
  flex-direction: column;
}

.vendor-image-box {
  position: relative;
  height: 100%;
  min-height: 520px;
  overflow: hidden;
  border-radius: var(--radius-lg);
  box-shadow: 0 25px 60px rgba(0, 0, 0, 0.35);
  border: 1.5px solid rgba(212, 175, 55, 0.25);
}

.vendor-image-box img {
  width: 100%;
  height: 100%;
  display: block;
  object-fit: cover;
  transition: transform 1s ease;
}

.vendor-image-box:hover img {
  transform: scale(1.04);
}

.vendor-image-content {
  position: absolute;
  left: 24px;
  right: 24px;
  bottom: 24px;
  z-index: 5;
  background: rgba(6, 25, 18, 0.88);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  padding: 22px;
  border-radius: 18px;
  border: 1px solid rgba(212, 175, 55, 0.35);
}

.vendor-tag {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 5px 14px;
  border-radius: 50px;
  background: rgba(255, 255, 255, 0.12);
  border: 1px solid rgba(212, 175, 55, 0.35);
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 700;
  color: #f4d46e;
  text-transform: uppercase;
  letter-spacing: 1px;
  margin-bottom: 10px;
}

.vendor-tag i {
  color: #d4af37;
}

.vendor-image-content h2 {
  font-family: var(--font-heading) !important;
  font-size: 24px !important;
  font-weight: 700 !important;
  line-height: 1.2;
  color: #ffffff !important;
  margin: 0 0 6px;
}

.vendor-image-content h2 span {
  color: #d4af37;
  font-style: italic;
  display: block;
}

.vendor-image-content p {
  font-family: var(--font-body) !important;
  font-size: 12.5px !important;
  line-height: 1.6;
  color: rgba(255, 255, 255, 0.85) !important;
  margin: 0;
}

/* Right Form Styling (Equal Height with Left Box) */
.vendor-right-side {
  display: flex;
  flex-direction: column;
}

.vendor-registration-form {
  height: 100%;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  padding: 26px 28px;
  border-radius: var(--radius-lg);
  background: rgba(255, 255, 255, 0.06);
  border: 1px solid rgba(255, 255, 255, 0.12);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
}

.form-header-area {
  margin-bottom: 14px;
}

.vendor-small-heading {
  display: inline-block;
  font-family: var(--font-body);
  font-size: 11px;
  letter-spacing: 2px;
  font-weight: 800;
  color: #d4af37;
  text-transform: uppercase;
  margin-bottom: 6px;
}

.vendor-right-side h2.form-title {
  font-family: var(--font-heading) !important;
  font-size: clamp(1.65rem, 2.4vw, 2.15rem) !important;
  line-height: 1.2 !important;
  font-weight: 700 !important;
  color: #ffffff !important;
  margin: 0 0 6px;
}

.vendor-right-side h2.form-title span {
  background: linear-gradient(90deg, #ffffff, #f6df8b, #d4af37);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  font-style: italic;
  display: inline;
}

.vendor-description-compact {
  font-family: var(--font-body) !important;
  font-size: 13px !important;
  line-height: 1.5 !important;
  color: rgba(255, 255, 255, 0.80) !important;
  margin: 0 0 14px;
}

.vendor-form-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 12px;
}

.vendor-form-group {
  display: flex;
  flex-direction: column;
}

.vendor-full-width {
  grid-column: 1 / -1;
}

.vendor-form-group label {
  color: #f2d37b;
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.8px;
  margin-bottom: 4px;
}

.vendor-form-group input,
.vendor-form-group select,
.vendor-form-group textarea {
  width: 100%;
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.15);
  border-radius: var(--radius-sm);
  color: #ffffff;
  font-family: var(--font-body) !important;
  font-size: 12.5px !important;
  transition: var(--transition);
  outline: none;
  padding: 0 12px;
}

.vendor-form-group input,
.vendor-form-group select {
  height: 38px;
}

.vendor-form-group textarea {
  height: 70px;
  resize: none;
  padding: 8px 12px;
}

.vendor-form-group input::placeholder,
.vendor-form-group textarea::placeholder {
  color: rgba(255, 255, 255, 0.5);
  font-size: 12px;
}

.vendor-form-group select {
  cursor: pointer;
}

.vendor-form-group option {
  background-color: #062319;
  color: #ffffff;
}

.vendor-form-group input:focus,
.vendor-form-group textarea:focus,
.vendor-form-group select:focus {
  border-color: #d4af37;
  background: rgba(255, 255, 255, 0.12);
  box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
}

.vendor-button-group {
  margin-top: 14px;
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
}

.vendor-submit-btn {
  height: 42px;
  padding: 0 24px;
  border: none;
  border-radius: var(--radius-full);
  background: linear-gradient(135deg, #d4af37, #f8e6a4);
  color: #08251b;
  font-family: var(--font-body);
  font-size: 12.5px;
  font-weight: 700;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  cursor: pointer;
  transition: var(--transition);
  box-shadow: 0 4px 14px rgba(212, 175, 55, 0.35);
}

.vendor-submit-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(212, 175, 55, 0.5);
}

.vendor-contact-btn {
  height: 42px;
  padding: 0 20px;
  border-radius: var(--radius-full);
  border: 1px solid rgba(255, 255, 255, 0.3);
  color: #ffffff;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-family: var(--font-body);
  font-size: 12.5px;
  font-weight: 600;
  transition: var(--transition);
  background: rgba(255, 255, 255, 0.06);
}

.vendor-contact-btn:hover {
  background: rgba(255, 255, 255, 0.15);
  border-color: #d4af37;
  color: #f4d36b;
  transform: translateY(-2px);
}

/* 6 Stakeholder Horizontal Cards Below the Form/Image Grid */
.bottom-stakeholder-cards-wrap {
  margin-top: 30px;
  position: relative;
  z-index: 5;
}

.vendor-service-grid-horizontal {
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  gap: 14px;
}

.vendor-service-card {
  position: relative;
  overflow: hidden;
  padding: 16px 10px;
  text-align: center;
  border-radius: var(--radius-md);
  background: rgba(255, 255, 255, 0.06);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  border: 1px solid rgba(255, 255, 255, 0.10);
  transition: var(--transition);
}

.vendor-service-card:hover {
  transform: translateY(-4px);
  border-color: #d4af37;
  background: rgba(212, 175, 55, 0.16);
  box-shadow: 0 10px 24px rgba(0, 0, 0, 0.3);
}

.vendor-service-icon {
  width: 40px;
  height: 40px;
  margin: 0 auto 8px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #d4af37, #f5df93);
  color: #0b3528;
  font-size: 16px;
  transition: var(--transition);
}

.vendor-service-card:hover .vendor-service-icon {
  transform: scale(1.1);
  background: #ffffff;
  color: #0b3528;
}

.vendor-service-card h4 {
  color: #ffffff !important;
  font-family: var(--font-body) !important;
  font-size: 12.5px !important;
  font-weight: 700 !important;
  margin: 0 0 4px;
}

.vendor-service-card p {
  color: rgba(255, 255, 255, 0.75) !important;
  font-family: var(--font-body) !important;
  font-size: 10.5px !important;
  line-height: 1.35 !important;
  margin: 0;
}

/* =========================================================
   5. RESPONSIVE MEDIA QUERIES
========================================================= */
@media (max-width: 1200px) {
  .vendor-service-grid-horizontal {
    grid-template-columns: repeat(3, 1fr);
  }
}

@media (max-width: 991px) {
  .policy-hero-wrapper,
  .vendor-showcase-box,
  .vendor-premium-wrapper {
    grid-template-columns: 1fr;
    gap: 35px;
  }
  
  .policy-hero-wrapper {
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
  
  .vendor-image-box {
    min-height: 380px;
    height: 380px;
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
  
  .vendor-list-grid {
    grid-template-columns: 1fr;
  }
  
  .vendor-form-grid {
    grid-template-columns: 1fr;
  }
  
  .vendor-service-grid-horizontal {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .vendor-button-group {
    flex-direction: column;
  }
  
  .vendor-submit-btn,
  .vendor-contact-btn {
    width: 100%;
  }
}

@media (max-width: 480px) {
  .vendor-service-grid-horizontal {
    grid-template-columns: 1fr;
  }
}
</style>

<div class="contact-page-wrapper">

    <!-- =========================================================
         SECTION 1: HERO ROOT & LUXURY CONTACT BANNER (NO TABS)
    ========================================================= -->
    <section class="policy-hero-root" id="contactHero">
        <div class="hero-bg"></div>
        <div class="hero-glow-1"></div>
        <div class="hero-glow-2"></div>

        <div class="policy-hero-content">
            <div class="container">
                <div class="policy-hero-wrapper">
                    <!-- Hero Left Column -->
                    <div class="policy-left">
                        <div class="policy-tags">
                            <span><i class="fa-solid fa-headset"></i> Direct Hospitality Advisory Desk</span>
                            <span><i class="fa-solid fa-shield-halved"></i> Confidential & NDA Protected</span>
                            <span><i class="fa-solid fa-scale-balanced"></i> CA-Backed Strategy</span>
                        </div>

                        <h1>
                            Connect With Our <span>Hospitality</span><br>
                            Investment <span>Advisory Team.</span>
                        </h1>

                        <div class="hero-gold-line"></div>

                        <p>
                            Get in touch for institutional hotel acquisitions, feasibility studies, state tourism policy subsidies, brand franchise partnerships, or formal asset valuation consultancy.
                        </p>

                        <div class="policy-buttons">
                            <a href="#inquiryForm" class="btn-policy">
                                <i class="fa-solid fa-paper-plane"></i> Send Direct Inquiry
                            </a>
                            <a href="tel:+919876543210" class="btn-policy-outline">
                                <i class="fa-solid fa-phone"></i> Call Direct Desk
                            </a>
                        </div>

                        <div class="policy-features">
                            <div class="feature">
                                <i class="fa-solid fa-lock"></i>
                                <div>
                                    <h4>100% Confidential</h4>
                                    <span>NDA Protected Inquiries</span>
                                </div>
                            </div>
                            <div class="feature">
                                <i class="fa-solid fa-calculator"></i>
                                <div>
                                    <h4>CA Verification</h4>
                                    <span>Financial & Statutory Audit</span>
                                </div>
                            </div>
                            <div class="feature">
                                <i class="fa-solid fa-map-location-dot"></i>
                                <div>
                                    <h4>Pan-India Reach</h4>
                                    <span>Hotels, Resorts & Tourism Land</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hero Right Column (Luxury Visual with Floating Badges) -->
                    <div class="policy-right">
                        <div class="policy-image-wrap">
                            <img src="https://images.unsplash.com/photo-1582719508461-905c673771fd?w=900&q=80" alt="Hospitality Advisory Consultation">
                            <div class="float-card one">
                                <div class="icon">
                                    <i class="fa-solid fa-building-user"></i>
                                </div>
                                <div>
                                    <h3>Advisory Desk</h3>
                                    <p>Mon - Sat (9 AM - 7 PM)</p>
                                </div>
                            </div>
                            <div class="float-card two">
                                <div class="icon">
                                    <i class="fa-solid fa-envelope-circle-check"></i>
                                </div>
                                <div>
                                    <h3>Verified Response</h3>
                                    <p>Within 24 Business Hours</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
         SECTION 2: SHOWCASE & DIRECT CONSULTATION CHANNELS
    ========================================================= -->
    <section class="vendor-showcase" id="consultationScope">
        <div class="container">
            <div class="vendor-showcase-box">
                <!-- Left Visual Image -->
                <div class="vendor-showcase-image">
                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=900&q=80" alt="Direct Advisory Office">
                    <div class="vendor-image-overlay">
                        <span>Trusted by Hospitality Leaders</span>
                        <h3>Private Advisory Solutions</h3>
                    </div>
                </div>

                <!-- Right Content -->
                <div class="vendor-showcase-content">
                    <span class="section-badge-tag">INDIA'S DEDICATED HOSPITALITY DESK</span>
                    <h2>
                        Specialized <span>Advisory Practice</span>
                    </h2>
                    <div class="about-gold-line"></div>
                    <p class="lead-text">
                        Whether you are looking to acquire a verified resort, structure a luxury brand management contract, claim AP/state tourism policy subsidies, or liquidate a commercial asset, our team provides confidential end-to-end guidance.
                    </p>

                    <div class="vendor-list-grid">
                        <div class="vendor-list-item">
                            <i class="fa-solid fa-hotel"></i> Hotel Acquisitions & Sales
                        </div>
                        <div class="vendor-list-item">
                            <i class="fa-solid fa-landmark"></i> Tourism Subsidy & Approvals
                        </div>
                        <div class="vendor-list-item">
                            <i class="fa-solid fa-handshake"></i> Brand Tie-ups & Operator Deals
                        </div>
                        <div class="vendor-list-item">
                            <i class="fa-solid fa-chart-pie"></i> Feasibility & Valuation Reports
                        </div>
                        <div class="vendor-list-item">
                            <i class="fa-solid fa-map-location"></i> Tourism Land Due Diligence
                        </div>
                        <div class="vendor-list-item">
                            <i class="fa-solid fa-shield-halved"></i> Institutional CA Consultancy
                        </div>
                    </div>

                    <div class="contact-action-row">
                        <a href="#inquiryForm" class="btn-policy">
                            <i class="fa-solid fa-calendar-check"></i> Book Consultation
                        </a>
                        <a href="{{ Route::has('frontend.property.index') ? route('frontend.property.index') : (Route::has('property.index') ? route('property.index') : '#') }}" class="btn-policy-outline" style="color: #0b4d3b !important; border-color: rgba(11, 77, 59, 0.3);">
                            <i class="fa-solid fa-compass"></i> Explore Assets
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
         SECTION 3: BALANCED INQUIRY FORM & 6 STAKEHOLDER CARDS
    ========================================================= -->
    <section class="vendor-premium-section" id="inquiryForm">
        <div class="vendor-premium-shape shape-one"></div>
        <div class="vendor-premium-shape shape-two"></div>

        <div class="container">
            <!-- 2-Column Equal Height Row: Left Image & Right Form -->
            <div class="vendor-premium-wrapper">
                <!-- Left Column: Image Box -->
                <div class="vendor-left-side">
                    <div class="vendor-image-box">
                        <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=900&q=80" alt="Hospitality Consultation Desk">
                        <div class="vendor-image-content">
                            <span class="vendor-tag">
                                <i class="fa-solid fa-award"></i> Executive Advisory Hub
                            </span>
                            <h2>
                                Strategic Hospitality <span>Consultation Desk</span>
                            </h2>
                            <p>
                                Direct communication channel for institutional investors, hotel owners, architects, and master developers across India.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Form Box (Equal Height) -->
                <div class="vendor-right-side">
                    <form class="vendor-registration-form" method="POST" action="#">
                        @csrf
                        <div class="form-header-area">
                            <span class="vendor-small-heading">Direct Inquiry Form</span>
                            <h2 class="form-title">
                                Request an <span>Executive Consultation</span>
                            </h2>
                            <p class="vendor-description-compact">
                                Submit your inquiry below. All communications are confidential and protected by NDA.
                            </p>
                        </div>

                        <div class="vendor-form-grid">
                            <div class="vendor-form-group">
                                <label>Full Name</label>
                                <input type="text" name="name" placeholder="e.g. Harsh Singhania" required>
                            </div>

                            <div class="vendor-form-group">
                                <label>Organization / Role</label>
                                <input type="text" name="organization" placeholder="e.g. Hotel Owner / Director">
                            </div>

                            <div class="vendor-form-group">
                                <label>Email Address</label>
                                <input type="email" name="email" placeholder="name@company.com" required>
                            </div>

                            <div class="vendor-form-group">
                                <label>Phone / WhatsApp</label>
                                <input type="tel" name="phone" placeholder="+91 98765 XXXXX" required>
                            </div>

                            <div class="vendor-form-group">
                                <label>Advisory Interest</label>
                                <select name="interest" required>
                                    <option value="">Select Interest</option>
                                    <option value="hotel_buy">Hospitality Asset Acquisition / Buy</option>
                                    <option value="hotel_sell">List / Sell Hospitality Asset</option>
                                    <option value="tourism_subsidy">AP / State Tourism Policy Subsidy</option>
                                    <option value="brand_tieup">Hotel Brand Tie-up & Franchise</option>
                                    <option value="valuation">Valuation & Feasibility Report</option>
                                    <option value="vendor_partner">Vendor / Supplier Partnership</option>
                                    <option value="general">General Advisory Query</option>
                                </select>
                            </div>

                            <div class="vendor-form-group">
                                <label>Project State</label>
                                <select name="state">
                                    <option value="">Select State</option>
                                    <option value="Andhra Pradesh">Andhra Pradesh</option>
                                    <option value="Madhya Pradesh">Madhya Pradesh</option>
                                    <option value="Maharashtra">Maharashtra</option>
                                    <option value="Goa">Goa</option>
                                    <option value="Rajasthan">Rajasthan</option>
                                    <option value="Gujarat">Gujarat</option>
                                    <option value="Karnataka">Karnataka</option>
                                    <option value="Delhi NCR">Delhi NCR</option>
                                    <option value="Other">Other Region</option>
                                </select>
                            </div>

                            <div class="vendor-form-group vendor-full-width">
                                <label>Message / Project Scope</label>
                                <textarea name="message" rows="2" placeholder="Briefly outline your project scope, capex, or specific requirements..." required></textarea>
                            </div>
                        </div>

                        <div class="vendor-button-group">
                            <button type="submit" class="vendor-submit-btn">
                                Submit Inquiry <i class="fa-solid fa-arrow-right"></i>
                            </button>
                            <a href="tel:+919876543210" class="vendor-contact-btn">
                                <i class="fa-solid fa-phone" style="margin-right: 6px;"></i> Call Desk
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Full-Width Horizontal 6 Stakeholder Cards Below Form & Image -->
            <div class="bottom-stakeholder-cards-wrap">
                <div class="vendor-service-grid-horizontal">
                    <div class="vendor-service-card">
                        <div class="vendor-service-icon">
                            <i class="fa-solid fa-hotel"></i>
                        </div>
                        <h4>Hotel Owners</h4>
                        <p>Sale, lease & management</p>
                    </div>

                    <div class="vendor-service-card">
                        <div class="vendor-service-icon">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        <h4>Investors</h4>
                        <p>Institutional ROI advisory</p>
                    </div>

                    <div class="vendor-service-card">
                        <div class="vendor-service-icon">
                            <i class="fa-solid fa-building"></i>
                        </div>
                        <h4>Developers</h4>
                        <p>Project planning & capex</p>
                    </div>

                    <div class="vendor-service-card">
                        <div class="vendor-service-icon">
                            <i class="fa-solid fa-landmark"></i>
                        </div>
                        <h4>Tourism Subsidies</h4>
                        <p>15%–20% state schemes</p>
                    </div>

                    <div class="vendor-service-card">
                        <div class="vendor-service-icon">
                            <i class="fa-solid fa-handshake"></i>
                        </div>
                        <h4>Brand Operators</h4>
                        <p>Franchise & management</p>
                    </div>

                    <div class="vendor-service-card">
                        <div class="vendor-service-icon">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                        <h4>CA Consultants</h4>
                        <p>Due diligence & valuation</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

@endsection
