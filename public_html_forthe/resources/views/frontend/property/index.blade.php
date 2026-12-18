@extends('frontend.layouts.app')

@section('title', 'Hospitality Investment Marketplace — Verified Hotels, Land & Development Assets')

@push('css')
    <link rel="stylesheet" href="{{ asset('frontend/css/property.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/property-list-opportunity.css') }}">
@endpush

@section('content')

<!-- Google Fonts & Font Awesome 6 -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,600;1,700&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600;1,700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

<style>
/* =========================================================
   1. UNIFIED LUXURY TYPOGRAPHY & DESIGN SYSTEM (EXACT SCREENSHOT MATCH)
========================================================= */
:root {
  --font-heading: 'Cormorant Garamond', Georgia, serif;
  --font-display: 'Playfair Display', Georgia, serif;
  --font-body: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;

  --forest-dark: #062319;
  --forest: #0b4d3b;
  --forest-light: #12845a;
  --forest-pale: #eaf3ec;
  --forest-soft: #f2f7f4;
  --forest-surface: #f2f7f4;
  
  --gold-dark: #8a5b12;
  --gold: #d4af37;
  --gold-light: #f4d67b;
  --gold-bright: #e5be75;
  --gold-pale: #fcf6ea;
  --gold-border: #e8d7ae;
  
  --ink: #19221d;
  --ink-primary: #19221d;
  --ink-secondary: #4a5750;
  --ink-soft: #4a5750;
  --ink-muted: #798780;
  --ink-faint: #798780;
  
  --bg-page: #f5f7f5;
  --bg-card: #ffffff;
  --card-bg: #ffffff;
  --border-light: #e2e8e4;
  --border-subtle: #eee9dd;
  
  --shadow-xs: 0 2px 6px rgba(6, 31, 23, 0.04);
  --shadow-sm: 0 4px 14px rgba(6, 31, 23, 0.05);
  --shadow-md: 0 10px 28px rgba(6, 31, 23, 0.08);
  --shadow-lg: 0 18px 44px rgba(6, 31, 23, 0.12);
  --shadow-gold: 0 10px 30px rgba(223, 183, 108, 0.22);
  
  --radius-xs: 6px;
  --radius-sm: 8px;
  --radius-md: 12px;
  --radius-lg: 16px;
  --radius-xl: 28px;
  --radius-full: 9999px;
  
  --transition: all 0.25s cubic-bezier(0.25, 0.8, 0.25, 1);
}

*, *::before, *::after {
  box-sizing: border-box;
}

html {
  overflow-x: hidden !important;
  scrollbar-gutter: stable;
  max-width: 100%;
  scroll-behavior: smooth;
}

body {
  font-family: var(--font-body);
  background-color: var(--bg-page);
  color: var(--ink);
  overflow-x: hidden !important;
  max-width: 100vw;
  line-height: 1.55;
  margin: 0;
  padding: 0;
  -webkit-font-smoothing: antialiased;
}

.opportunity-filter-section {
  padding: 24px 0 !important;
  background: #f7f2e8;
  position: relative;
}

.main-container, .container {
  width: min(1360px, 94%);
  margin: 0 auto;
  position: relative;
  box-sizing: border-box;
}

/* Offset Alignment for Smooth Scrolling */
.tab-content,
#find-opportunities,
#list-opportunity,
#listingStepTwo,
#listingStepThree,
#listingStepFour,
.opportunities-section {
  scroll-margin-top: 85px;
}

/* Keyframe Animations */
@keyframes fadeUp {
  from {
    opacity: 0;
    transform: translateY(10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* =========================================================
   HERO ROOT & FULL-BLEED BACKGROUND (EXACT SCREENSHOT MATCH)
========================================================= */
.policy-hero-root {
  position: relative;
  width: 100%;
  max-width: 100%;
  padding-top: 82px;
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
    url("https://img.magnific.com/free-photo/luxury-villa-with-pool-sunset-view_23-2151974409.jpg?semt=ais_hybrid&w=1200&q=80")
      center center/cover no-repeat;
  z-index: -3;
}

.hero-glow-1 {
  position: absolute;
  width: 280px;
  height: 280px;
  left: -60px;
  top: 0%;
  background: #008755;
  filter: blur(100px);
  opacity: 0.22;
  border-radius: 50%;
  pointer-events: none;
  z-index: -2;
}

.hero-glow-2 {
  position: absolute;
  width: 240px;
  height: 240px;
  right: -40px;
  bottom: 0%;
  background: #d4a737;
  filter: blur(100px);
  opacity: 0.2;
  border-radius: 50%;
  pointer-events: none;
  z-index: -2;
}

/* =========================================================
   PERMANENT STICKY SECONDARY NAV (EXACT SCREENSHOT MATCH)
========================================================= */
/* =========================================================
   PERMANENT STICKY SECONDARY NAV - UNIFIED INTENT & FILTER BAR
========================================================= */
.sec-nav-wrap {
  position: sticky;
  top: 0;
  z-index: 990;
  background: rgba(6, 28, 20, 0.96);
  backdrop-filter: blur(14px);
  -webkit-backdrop-filter: blur(14px);
  border-bottom: 1.5px solid rgba(212, 175, 55, 0.35);
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
  padding: 8px 0;
  width: 100%;
  transition: all 0.3s ease;
}

.sec-nav-bar-flex {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  width: 100%;
}

.sec-nav {
  display: flex;
  gap: 8px;
  overflow-x: auto;
  padding: 2px 0;
  scrollbar-width: none;
  align-items: center;
  scroll-behavior: smooth;
  flex: 1;
}

.sec-nav::-webkit-scrollbar {
  display: none;
}

.sec-nav-label {
  font-size: 11px;
  font-weight: 800;
  letter-spacing: 1.2px;
  text-transform: uppercase;
  color: var(--gold-light);
  white-space: nowrap;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  margin-right: 2px;
}

.sec-nav-item, .quick-intent-btn, .hospitality-tab {
  padding: 6px 14px;
  border-radius: 25px;
  font-family: var(--font-body);
  font-size: 12.5px;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.88);
  cursor: pointer;
  white-space: nowrap;
  transition: var(--transition);
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.16);
  display: inline-flex;
  align-items: center;
  gap: 6px;
  flex-shrink: 0;
  text-decoration: none;
  box-shadow: none;
}

.sec-nav-item i, .quick-intent-btn i, .hospitality-tab i {
  font-size: 12px;
  color: var(--gold-light);
  transition: var(--transition);
}

.sec-nav-item:hover, .quick-intent-btn:hover, .hospitality-tab:hover {
  background: rgba(212, 175, 55, 0.22);
  color: #ffffff;
  border-color: rgba(212, 175, 55, 0.5);
  transform: translateY(-1px);
}

.sec-nav-item.active, .quick-intent-btn.active, .hospitality-tab.active {
  background: linear-gradient(135deg, #d4af37, #f4d67b) !important;
  color: #061912 !important;
  border-color: var(--gold) !important;
  font-weight: 700;
  box-shadow: 0 3px 12px rgba(212, 175, 55, 0.4) !important;
}

.sec-nav-item.active i, .quick-intent-btn.active i, .hospitality-tab.active i {
  color: #061912 !important;
}

.sec-nav-actions {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-shrink: 0;
}

.sec-nav-action-btn {
  padding: 6px 16px;
  border-radius: 25px;
  font-family: var(--font-body);
  font-size: 12.5px;
  font-weight: 700;
  color: #061912 !important;
  background: linear-gradient(135deg, #dfb76c, #f7e1b5);
  border: 1px solid rgba(255, 255, 255, 0.4);
  cursor: pointer;
  white-space: nowrap;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  box-shadow: 0 2px 10px rgba(223, 183, 108, 0.35);
  transition: var(--transition);
  text-decoration: none;
}

.sec-nav-action-btn:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 14px rgba(223, 183, 108, 0.5);
  color: #061912 !important;
}

.sec-nav-action-btn i {
  color: #061912 !important;
}

.sec-nav-link-subtle {
  font-size: 12px;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.8);
  text-decoration: none;
  white-space: nowrap;
  padding: 6px 12px;
  border-radius: 20px;
  transition: var(--transition);
  display: inline-flex;
  align-items: center;
  gap: 5px;
}

.sec-nav-link-subtle:hover {
  color: var(--gold-light);
  background: rgba(255, 255, 255, 0.08);
}

/* =========================================================
   HERO CONTENT (EXACT SCREENSHOT MATCH)
========================================================= */
.policy-hero-content {
  padding: 22px 0 28px 0;
  width: 100%;
}

.policy-hero-wrapper {
  display: grid;
  grid-template-columns: 1.3fr 0.7fr;
  gap: 28px;
  align-items: center;
}

.policy-tags {
  display: flex;
  gap: 7px;
  flex-wrap: wrap;
  margin-bottom: 10px;
}

.policy-tags span {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 4px 11px;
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

/* Headline with Serif & Italic Gold Span */
.policy-left h1 {
  font-family: var(--font-heading);
  font-size: clamp(1.85rem, 3.2vw, 2.65rem);
  line-height: 1.15;
  font-weight: 700;
  color: #ffffff;
  margin: 0 0 8px 0;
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
  margin: 0 0 12px 0;
  background: linear-gradient(90deg, #c99637, #f7de97, transparent);
}

.policy-left p {
  font-family: var(--font-body);
  font-size: 0.95rem; /* 15px */
  line-height: 1.65;
  color: rgba(255, 255, 255, 0.88);
  margin-bottom: 16px;
  max-width: 620px;
}

.policy-buttons {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
  margin-bottom: 16px;
}

.btn-policy {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 9px 18px;
  background: linear-gradient(135deg, #d4a64b, #f5d787);
  color: #121f18 !important;
  font-family: var(--font-body);
  font-size: 13px;
  font-weight: 700;
  border-radius: 8px;
  transition: var(--transition);
  box-shadow: 0 4px 14px rgba(212, 166, 75, 0.35);
  cursor: pointer;
  border: none;
  text-decoration: none;
}

.btn-policy:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(212, 166, 75, 0.5);
  color: #061912 !important;
}

.btn-policy-outline {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 8px 15px;
  background: rgba(255, 255, 255, 0.06);
  border: 1px solid rgba(255, 255, 255, 0.2);
  color: #ffffff !important;
  font-family: var(--font-body);
  font-size: 12.5px;
  font-weight: 600;
  border-radius: 8px;
  backdrop-filter: blur(8px);
  transition: var(--transition);
  cursor: pointer;
  text-decoration: none;
}

.btn-policy-outline:hover {
  background: rgba(255, 255, 255, 0.12);
  border-color: var(--gold);
  color: var(--gold-light) !important;
  transform: translateY(-2px);
}

.policy-features {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 10px;
}

.policy-features .feature {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 8px 12px;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 8px;
  backdrop-filter: blur(8px);
}

.policy-features .feature i {
  font-size: 15px;
  color: var(--gold);
}

.policy-features .feature h4 {
  margin: 0 0 2px 0;
  font-family: var(--font-body);
  font-size: 12px;
  font-weight: 700;
  color: #ffffff;
}

.policy-features .feature span {
  font-family: var(--font-body);
  font-size: 10.5px;
  color: rgba(255, 255, 255, 0.75);
}

/* Right Visual Banner */
.policy-right {
  position: relative;
}

.policy-image-wrap {
  position: relative;
  border-radius: var(--radius-md);
  overflow: hidden;
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
  border: 1.5px solid rgba(212, 175, 55, 0.35);
  height: 200px;
}

.policy-image-wrap img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  transition: transform 0.6s ease;
}

.policy-image-wrap:hover img {
  transform: scale(1.04);
}

.float-card {
  position: absolute;
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 6px 12px;
  background: rgba(6, 25, 18, 0.88);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(212, 175, 55, 0.4);
  border-radius: 8px;
  color: #ffffff;
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.4);
}

.float-card.one {
  top: 12px;
  left: 12px;
}

.float-card.two {
  bottom: 12px;
  right: 12px;
}

.float-card .icon {
  width: 28px;
  height: 28px;
  border-radius: 6px;
  background: rgba(212, 175, 55, 0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  color: var(--gold-light);
}

.float-card h3 {
  margin: 0;
  font-family: var(--font-body);
  font-size: 11.5px;
  font-weight: 700;
}

.float-card p {
  margin: 0;
  font-family: var(--font-body);
  font-size: 10px;
  color: var(--gold-light);
}

/* =========================================================
   5. CURATED OPPORTUNITIES SECTION
========================================================= */
.opportunities-section {
  padding: 24px 0 28px;
  background: var(--bg-page);
  position: relative;
}

.section-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  gap: 20px;
  margin-bottom: 20px;
  padding-bottom: 12px;
  border-bottom: 1px solid rgba(223, 183, 108, 0.2);
}

.section-label {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: 11px;
  font-weight: 800;
  letter-spacing: 1.8px;
  text-transform: uppercase;
  color: var(--gold-dark);
  margin-bottom: 4px;
}

.section-label::before {
  content: "";
  width: 18px;
  height: 2px;
  background: #dfb76c;
  border-radius: 2px;
}

.section-heading h2 {
  font-size: 28px;
  font-family: 'Playfair Display', Georgia, serif;
  color: var(--forest-dark);
  margin: 0 0 5px;
  font-weight: 800;
  letter-spacing: -0.3px;
}

.section-heading p {
  max-width: 680px;
  color: var(--ink-secondary);
  line-height: 1.5;
  font-size: 14px;
  margin: 0;
}

.results-count {
  font-size: 13px;
  color: var(--ink-secondary);
  background: #ffffff;
  padding: 7px 18px;
  border-radius: var(--radius-full);
  border: 1.5px solid var(--border-light);
  box-shadow: var(--shadow-xs);
  white-space: nowrap;
  display: inline-flex;
  align-items: center;
  gap: 6px;
}

.results-count strong {
  color: var(--forest-dark);
  font-size: 16px;
  font-weight: 800;
  font-family: 'Playfair Display', Georgia, serif;
}

.opportunities-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 20px;
  margin-bottom: 24px;
}

.property-pagination {
  display: flex;
  justify-content: center;
  margin-top: 20px;
}

/* =========================================================
   6. PREMIUM ADVISOR CTA SECTION
========================================================= */
.advisor-cta-section {
  position: relative;
  padding: 12px 0 44px;
  background: var(--bg-page);
  overflow: hidden;
}

.advisor-blur {
  position: absolute;
  border-radius: 50%;
  filter: blur(65px);
  pointer-events: none;
  z-index: 0;
}

.advisor-blur-1 {
  width: 320px;
  height: 320px;
  top: 10%;
  left: -60px;
  background: radial-gradient(circle, rgba(22, 78, 60, 0.25) 0%, transparent 70%);
}

.advisor-blur-2 {
  width: 340px;
  height: 340px;
  bottom: 5%;
  right: -50px;
  background: radial-gradient(circle, rgba(223, 183, 108, 0.2) 0%, transparent 70%);
}

.advisor-circle {
  position: absolute;
  border-radius: 50%;
  border: 1px solid rgba(223, 183, 108, 0.12);
  pointer-events: none;
}

.circle-1 { width: 220px; height: 220px; top: -30px; right: 6%; }
.circle-2 { width: 380px; height: 380px; top: -90px; right: -2%; }
.circle-3 { width: 180px; height: 180px; bottom: -30px; left: 6%; }
.circle-4 { width: 340px; height: 340px; bottom: -90px; left: -2%; }

.advisor-card {
  position: relative;
  background: linear-gradient(135deg, #051610 0%, #0d2e23 50%, #164e3c 100%);
  border: 1.5px solid rgba(223, 183, 108, 0.38);
  border-radius: var(--radius-lg);
  padding: 36px 44px 30px;
  color: #ffffff;
  text-align: center;
  box-shadow: 0 16px 44px rgba(6, 31, 23, 0.28);
  overflow: hidden;
  z-index: 1;
}

.advisor-pattern {
  position: absolute;
  inset: 0;
  background-image: 
    radial-gradient(rgba(226, 200, 139, 0.08) 1px, transparent 1px),
    linear-gradient(rgba(255, 255, 255, 0.015) 1px, transparent 1px);
  background-size: 26px 26px;
  pointer-events: none;
  opacity: 0.85;
}

.advisor-top {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 10px;
  position: relative;
  z-index: 2;
}

.advisor-line {
  width: 26px;
  height: 2px;
  background: linear-gradient(90deg, transparent, #dfb76c);
}

.advisor-top span:last-child {
  background: linear-gradient(90deg, #dfb76c, transparent);
}

.advisor-small-title {
  font-size: 11px;
  font-weight: 800;
  letter-spacing: 2.2px;
  text-transform: uppercase;
  color: #dfb76c;
}

.advisor-title {
  font-family: 'Playfair Display', Georgia, serif;
  font-size: 34px;
  line-height: 1.22;
  font-weight: 800;
  color: #ffffff;
  margin: 0 auto 10px;
  max-width: 780px;
  position: relative;
  z-index: 2;
  letter-spacing: -0.3px;
}

.advisor-title span {
  background: linear-gradient(135deg, #f7e1b5 0%, #dfb76c 60%, #c5a365 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  font-style: italic;
  display: inline;
}

.advisor-description {
  font-size: 14px;
  line-height: 1.65;
  color: #c7d8d0;
  max-width: 720px;
  margin: 0 auto 24px;
  position: relative;
  z-index: 2;
}

.advisor-actions {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 14px;
  margin-bottom: 26px;
  position: relative;
  z-index: 2;
}

.advisor-btn {
  display: inline-flex;
  align-items: center;
  gap: 9px;
  padding: 13px 28px;
  border-radius: var(--radius-full);
  font-size: 13.5px;
  font-weight: 800;
  letter-spacing: 0.3px;
  text-decoration: none;
  transition: var(--transition);
  cursor: pointer;
  white-space: nowrap;
}

.advisor-btn-primary {
  background: linear-gradient(135deg, #c5a365 0%, #dfb76c 100%);
  color: #051610;
  border: 1px solid rgba(255, 255, 255, 0.4);
  box-shadow: 0 8px 22px rgba(223, 183, 108, 0.38);
}

.advisor-btn-primary:hover {
  transform: translateY(-2px);
  background: linear-gradient(135deg, #dfb76c 0%, #f7e1b5 100%);
  box-shadow: 0 12px 28px rgba(223, 183, 108, 0.52);
  color: #051610;
}

.advisor-btn-primary i {
  transition: transform 0.3s ease;
  font-size: 13px;
}

.advisor-btn-primary:hover i {
  transform: translateX(4px);
}

.advisor-btn-outline {
  background: rgba(255, 255, 255, 0.08);
  color: #ffffff;
  border: 1.5px solid rgba(223, 183, 108, 0.45);
  backdrop-filter: blur(8px);
}

.advisor-btn-outline:hover {
  background: rgba(255, 255, 255, 0.16);
  border-color: #dfb76c;
  color: #ffffff;
  transform: translateY(-2px);
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2);
}

.advisor-btn-outline i {
  color: #dfb76c;
  font-size: 13px;
}

.advisor-footer {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 30px;
  padding-top: 20px;
  border-top: 1px solid rgba(255, 255, 255, 0.12);
  position: relative;
  z-index: 2;
  flex-wrap: wrap;
}

.advisor-badge {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: 12.5px;
  font-weight: 600;
  color: #d1ded7;
}

.advisor-badge i {
  color: #dfb76c;
  font-size: 13px;
}

/* =========================================================
   7. RESPONSIVE BREAKPOINTS
========================================================= */
@media (max-width: 1024px) {
  .policy-hero-root {
    padding-top: 80px;
  }
  .sec-nav-wrap {
    top: 0;
  }
  .policy-hero-wrapper {
    grid-template-columns: 1fr;
    text-align: center;
  }
  .policy-tags, .policy-buttons, .hero-gold-line, .policy-features {
    justify-content: center;
    margin-left: auto;
    margin-right: auto;
  }
  .policy-left p {
    margin-left: auto;
    margin-right: auto;
  }
  .policy-features {
    grid-template-columns: 1fr;
  }
  .float-card.one { left: 10px; top: 10px; }
  .float-card.two { right: 10px; bottom: 10px; }
  .opportunities-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
  }
  .advisor-card {
    padding: 28px 22px 24px;
  }
  .advisor-title {
    font-size: 26px;
  }
  .advisor-actions {
    flex-direction: column;
    width: 100%;
    gap: 12px;
  }
  .advisor-btn {
    width: 100%;
    justify-content: center;
  }
}

@media (max-width: 767px) {
  .main-container, .container {
    width: 100%;
    padding: 0 16px;
  }
  .policy-hero-root {
    padding-top: 82px;
  }
  .sec-nav-wrap {
    top: 0;
  }
  .policy-left h1 {
    font-size: 1.75rem !important;
  }
  .policy-left p {
    font-size: 0.9rem !important;
  }
  .opportunities-grid {
    grid-template-columns: 1fr;
  }
  .section-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
  }
  .advisor-title {
    font-size: 22px;
  }
  .advisor-footer {
    gap: 16px;
  }
}
</style>

<!-- =========================================================
     HERO ROOT: FULL-BLEED LUXURY BANNER (EXACT SCREENSHOT MATCH)
========================================================= -->
<div class="policy-hero-root">
  <div class="hero-bg"></div>
  <div class="hero-glow-1"></div>
  <div class="hero-glow-2"></div>

  <!-- =========================================================
       1. PERMANENT SECONDARY NAV (STICKY UNDER SITE HEADER)
  ========================================================= -->
  <div class="sec-nav-wrap" id="hospitalityTabsSection">
    <div class="main-container">
      <div class="sec-nav-bar-flex">
        <div class="sec-nav" id="secNav">
          <span class="sec-nav-label"><i class="fa-solid fa-sliders"></i> Filter Deals:</span>
          
          <button type="button" class="sec-nav-item quick-intent-btn active" data-filter-type="all" onclick="applyPresetFilter('all')">
            <i class="fa-solid fa-layer-group"></i> All Opportunities
          </button>
          
          <button type="button" class="sec-nav-item quick-intent-btn" data-filter-type="verification" data-filter-val="Insight Verified" onclick="applyPresetFilter('verification', 'Insight Verified')">
            <i class="fa-solid fa-circle-check"></i> Verified Deals
          </button>
          
          <button type="button" class="sec-nav-item quick-intent-btn" data-filter-type="confidentiality" data-filter-val="Off-market" onclick="applyPresetFilter('confidentiality', 'Off-market')">
            <i class="fa-solid fa-user-secret"></i> Off-Market Mandates
          </button>
          
          <button type="button" class="sec-nav-item quick-intent-btn" data-filter-type="theme" data-filter-val="Resort" onclick="applyPresetFilter('theme', 'Resort')">
            <i class="fa-solid fa-umbrella-beach"></i> Resorts &amp; Leisure
          </button>
          
          <button type="button" class="sec-nav-item quick-intent-btn" data-filter-type="theme" data-filter-val="Heritage" onclick="applyPresetFilter('theme', 'Heritage')">
            <i class="fa-solid fa-landmark"></i> Heritage Assets
          </button>
        </div>

        <div class="sec-nav-actions">
          <button type="button" class="sec-nav-action-btn hospitality-tab" data-tab="list-opportunity">
            <i class="fa-solid fa-plus-circle"></i> List an Opportunity
          </button>
          <a href="{{ Route::has('register-interest') ? route('register-interest') : '#register-interest' }}" class="sec-nav-link-subtle">
            <i class="fa-solid fa-envelope-open-text"></i> Register Interest
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- =========================================================
       2. HERO BANNER CONTENT (BALANCED, ATTRACTIVE & LUXURY)
  ========================================================= -->
  <section class="policy-hero-content" id="policyHeroBanner">
    <div class="main-container">
      <div class="policy-hero-wrapper">
        
        <!-- Left Content -->
        <div class="policy-left">
          <div class="policy-tags">
            <span><i class="fa-solid fa-shield-halved"></i> 100% Confidential</span>
            <span><i class="fa-solid fa-building-circle-check"></i> Institutional Due Diligence</span>
            <span><i class="fa-solid fa-handshake"></i> Direct Owner Fits</span>
          </div>

          <h1>
            Discover Premium
            <span>Hospitality Investment</span>
            Opportunities Before Market.
          </h1>

          <div class="hero-gold-line"></div>

          <p>
            Browse verified hotels, resorts, commercial land parcels, lease opportunities, management contracts and investment-ready hospitality assets across India.
          </p>

          <div class="policy-buttons">
            <button type="button" class="btn-policy" onclick="document.querySelector('.hospitality-tab[data-tab=\'find-opportunities\']')?.click()">
              Explore Opportunities <i class="fa-solid fa-magnifying-glass"></i>
            </button>
            <button type="button" class="btn-policy-outline" onclick="document.querySelector('.hospitality-tab[data-tab=\'list-opportunity\']')?.click()">
              List an Opportunity <i class="fa-solid fa-plus"></i>
            </button>
            <a href="{{ Route::has('register-interest') ? route('register-interest') : '#register-interest' }}" class="btn-policy-outline">
              Register Interest <i class="fa-solid fa-user-check"></i>
            </a>
          </div>

          <!-- Trust Features Bar -->
          <div class="policy-features">
            <div class="feature">
              <i class="fa-solid fa-shield-halved"></i>
              <div>
                <h4>Verified Listings</h4>
                <span>Due Diligence Checked</span>
              </div>
            </div>
            <div class="feature">
              <i class="fa-solid fa-chart-column"></i>
              <div>
                <h4>Capex &amp; Valuation</h4>
                <span>Financial Analysis</span>
              </div>
            </div>
            <div class="feature">
              <i class="fa-solid fa-file-signature"></i>
              <div>
                <h4>Direct Dealmaking</h4>
                <span>Owner &amp; Investor Match</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Visual Banner Card -->
        <div class="policy-right">
          <div class="policy-image-wrap">
            <img src="https://img.magnific.com/free-photo/luxury-villa-with-pool-sunset-view_23-2151974409.jpg?semt=ais_hybrid&w=740&q=80" alt="Luxury Hospitality Resort">
            
            <div class="float-card one">
              <div class="icon"><i class="fa-solid fa-coins"></i></div>
              <div>
                <h3>Verified Assets</h3>
                <p>Institutional Due Diligence</p>
              </div>
            </div>

            <div class="float-card two">
              <div class="icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
              <div>
                <h3>Confidential Desk</h3>
                <p>Direct Off-Market Mandates</p>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

</div> <!-- End .policy-hero-root -->

<!-- ========================================= -->
<!-- TAB CONTENT AREA -->
<!-- ========================================= -->
<main class="hospitality-tab-wrapper">

    <!-- ================================= -->
    <!-- FIND OPPORTUNITIES -->
    <!-- ================================= -->
    @includeIf('frontend.property.partials.find-opportunity.index')

    <!-- ================================= -->
    <!-- LIST AN OPPORTUNITY -->
    <!-- ================================= -->
    @includeIf('frontend.property.partials.list-opportunity.index')

    <!-- ================================= -->
    <!-- REGISTER INTEREST -->
    <!-- ================================= -->
    <section class="tab-content" id="register-interest">
    </section>

    <!-- ================================= -->
    <!-- HOW IT WORKS -->
    <!-- ================================= -->
    <section class="tab-content" id="how-it-works">
    </section>

    <!-- ================================= -->
    <!-- CURATED OPPORTUNITIES GRID -->
    <!-- ================================= -->
    <section class="opportunities-section" id="curatedOpportunitiesSection">
        <div class="main-container">
            <div class="section-header">
                <div class="section-heading">
                    <span class="section-label">
                        Curated Opportunities
                    </span>

                    <h2>
                        Exclusive Hotel Investment Opportunities
                    </h2>

                    <p>
                        Explore carefully evaluated hospitality assets,
                        development opportunities and confidential off-market
                        hotel deals.
                    </p>
                </div>

                <div class="results-count">
                    Showing
                    <strong>
                        {{ isset($propertyListings) && method_exists($propertyListings, 'total') ? $propertyListings->total() : (isset($propertyListings) && is_countable($propertyListings) ? count($propertyListings) : '') }}
                    </strong>
                    {{ isset($propertyListings) && method_exists($propertyListings, 'total') ? \Illuminate\Support\Str::plural('opportunity', $propertyListings->total()) : 'opportunities' }}
                </div>
            </div>

            <div class="opportunities-grid" id="propertyOpportunityResults">
                @includeIf('frontend.property.partials.opportunity-list', ['propertyListings' => $propertyListings ?? null])
            </div>
            
            @includeIf('frontend.property.partials.request-access-modal')
            
            <div id="propertyPagination">
                @if(isset($propertyListings) && method_exists($propertyListings, 'hasPages') && $propertyListings->hasPages())
                    <div class="property-pagination">
                        {{ $propertyListings->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- ========================================== PREMIUM ADVISOR CTA SECTION ========================================== -->
    <section class="advisor-cta-section">
        <!-- Decorative Elements -->
        <div class="advisor-blur advisor-blur-1"></div>
        <div class="advisor-blur advisor-blur-2"></div>

        <div class="advisor-circle circle-1"></div>
        <div class="advisor-circle circle-2"></div>
        <div class="advisor-circle circle-3"></div>
        <div class="advisor-circle circle-4"></div>

        <div class="main-container">
            <div class="advisor-card">

                <!-- Gold Pattern -->
                <div class="advisor-pattern"></div>

                <!-- Top Label -->
                <div class="advisor-top">
                    <span class="advisor-line"></span>

                    <span class="advisor-small-title">
                        ADVISOR-BACKED • END TO END
                    </span>

                    <span class="advisor-line"></span>
                </div>

                <!-- Main Heading -->
                <h2 class="advisor-title">
                    Introductions made
                    <span>on fit</span>
                    — not on clicks.
                </h2>

                <!-- Description -->
                <p class="advisor-description">
                    Advisor-backed introductions with financial,
                    documentation and transaction understanding—
                    ensuring every hospitality opportunity becomes
                    a meaningful conversation with the right buyer,
                    investor or strategic operating partner.
                </p>

                <!-- CTA Buttons -->
                <div class="advisor-actions">
                    <a href="javascript:void(0)" onclick="document.querySelector('.hospitality-tab[data-tab=\'find-opportunities\']')?.click()" class="advisor-btn advisor-btn-primary">
                        <span>Explore Opportunities</span>
                        <i class="fa-solid fa-compass"></i>
                    </a>

                    <a href="javascript:void(0)" onclick="document.querySelector('.hospitality-tab[data-tab=\'list-opportunity\']')?.click()" class="advisor-btn advisor-btn-outline">
                        <span>List an Opportunity</span>
                        <i class="fa-solid fa-plus"></i>
                    </a>
                </div>

                <!-- Bottom Trust -->
                <div class="advisor-footer">
                    <div class="advisor-badge">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>Verified Process</span>
                    </div>

                    <div class="advisor-badge">
                        <i class="fa-solid fa-lock"></i>
                        <span>Confidential Discussions</span>
                    </div>

                    <div class="advisor-badge">
                        <i class="fa-solid fa-users"></i>
                        <span>Trusted Advisors</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================== JAVASCRIPTS ========================================== -->
    <script>
        // Preset Filter Integration across Navigation Bar & Filter Drawer
        window.applyPresetFilter = function(type, val) {
            // 1. Ensure find-opportunities tab is active
            const findTab = document.querySelector('.hospitality-tab[data-tab="find-opportunities"]');
            if (findTab && !findTab.classList.contains("active")) {
                findTab.click();
            }

            // 2. Update active status on top quick intent buttons
            document.querySelectorAll(".quick-intent-btn").forEach(btn => {
                btn.classList.remove("active");
                if (type === "all" && btn.dataset.filterType === "all") {
                    btn.classList.add("active");
                } else if (btn.dataset.filterType === type && btn.dataset.filterVal === val) {
                    btn.classList.add("active");
                }
            });

            // 3. Locate the opportunity filter form
            const form = document.querySelector(".opportunity-filter-card")?.closest("form");
            if (!form) return;

            if (type === "all") {
                const resetBtn = document.getElementById("resetOpportunityFilters");
                if (resetBtn) {
                    resetBtn.click();
                } else {
                    form.reset();
                    form.querySelectorAll('input[type="hidden"]').forEach(input => input.value = "");
                    form.dispatchEvent(new Event("submit", { cancelable: true }));
                }
                return;
            }

            // Set hidden field according to type
            // Set select values
            if (type === "verification") {
                const sel = form.querySelector('select[name="verification"]');
                if (sel) sel.value = val;
            } else if (type === "confidentiality") {
                const sel = form.querySelector('select[name="confidentiality"]');
                if (sel) sel.value = val;
            } else if (type === "theme") {
                const sel = form.querySelector('select[name="theme"]');
                if (sel) sel.value = val;
            }


            // Submit form to trigger AJAX update
            form.dispatchEvent(new Event("submit", { cancelable: true }));

            // Smooth scroll to curated opportunities
            const targetEl = document.getElementById("curatedOpportunitiesSection");
            if (targetEl) {
                targetEl.scrollIntoView({ behavior: "smooth", block: "start" });
            }
        };

        document.addEventListener("DOMContentLoaded", function () {
            const tabs = document.querySelectorAll(".hospitality-tab[data-tab]");
            const contents = document.querySelectorAll(".tab-content");
            const curatedSection = document.getElementById("curatedOpportunitiesSection");

            tabs.forEach(tab => {
                tab.addEventListener("click", function () {
                    const target = this.getAttribute("data-tab");
                    if (!target) return;

                    /* Remove Active Class */
                    tabs.forEach(btn => btn.classList.remove("active"));
                    contents.forEach(content => {
                        content.classList.remove("active");
                    });

                    /* Active Tab */
                    this.classList.add("active");

                    /* Active Content */
                    const activeContent = document.getElementById(target);
                    if (activeContent) {
                        activeContent.classList.add("active");

                        /* Smooth Scroll cleanly below sticky tabs */
                        const tabsNav = document.getElementById("hospitalityTabsSection");
                        if (tabsNav) {
                            const targetTop = tabsNav.getBoundingClientRect().top + window.pageYOffset - 10;
                            window.scrollTo({
                                top: targetTop,
                                behavior: "smooth"
                            });
                        } else {
                            activeContent.scrollIntoView({
                                behavior: "smooth",
                                block: "start"
                            });
                        }
                    }

                    /* Manage Curated Opportunities Section Visibility */
                    if (curatedSection) {
                        curatedSection.style.display = (target === "find-opportunities") ? "block" : "none";
                    }
                });
            });
        });

        /*================================================== LIST OPPORTUNITY - STEP 1 ==================================================*/
        document.addEventListener("DOMContentLoaded", function () {
            const cards = document.querySelectorAll(".listing-card");
            const nextBtn = document.getElementById("listingNextBtn");
            const grid = document.querySelector(".listing-grid");
            const header = document.querySelector(".listing-header");
            const footer = document.querySelector(".listing-footer");
            const stepTwo = document.getElementById("listingStepTwo");
            let selectedType = "";

            if (!nextBtn) return;

            nextBtn.disabled = true;
            nextBtn.classList.add("disabled");

            cards.forEach(function (card) {
                card.addEventListener("click", function () {
                    cards.forEach(item => item.classList.remove("active"));
                    this.classList.add("active");

                    selectedType = this.dataset.value;
                    const catInput = document.getElementById("selectedPropertyCategoryId");
                    if (catInput) {
                        catInput.value = this.dataset.categoryId;
                    }

                    nextBtn.disabled = false;
                    nextBtn.classList.remove("disabled");
                });
            });

            nextBtn.addEventListener("click", function () {
                if (!selectedType) {
                    alert("Please select an option.");
                    return;
                }

                @if(!auth()->check())
                    sessionStorage.setItem("propertyListingReturn", "1");
                    window.location.href = "{{ Route::has('login') ? (Route::has('frontend.property.marketplace') ? route('login', ['redirect' => route('frontend.property.marketplace')]) : route('login')) : '#' }}";
                    return;
                @endif

                if (header) header.style.display = "none";
                if (grid) grid.style.display = "none";
                if (footer) footer.style.display = "none";
                if (stepTwo) {
                    stepTwo.style.display = "block";
                    stepTwo.style.animation = "fadeUp .35s ease";
                    stepTwo.setAttribute("data-selected", selectedType);
                }
                document.getElementById("list-opportunity")?.scrollIntoView({
                    behavior: "smooth",
                    block: "start"
                });
            });
        });

        /*========================================================= STEP 2 - ROLE SELECTION =========================================================*/
        document.addEventListener("DOMContentLoaded", function () {
            const roleBackBtn = document.getElementById("roleBackBtn");
            const roleNextBtn = document.getElementById("roleNextBtn");
            const listingHeader = document.querySelector(".listing-header");
            const listingGrid = document.querySelector(".listing-grid");
            const listingFooter = document.querySelector(".listing-footer");
            const listingStepTwo = document.getElementById("listingStepTwo");
            let selectedRole = document.getElementById("selectedListingRole")?.value || "";

            const roleIneligibleGoBackBtn = document.getElementById("roleIneligibleGoBackBtn") || document.querySelector(".role-go-back-btn");
            if (roleIneligibleGoBackBtn) {
                roleIneligibleGoBackBtn.addEventListener("click", function (e) {
                    e.preventDefault();
                    if (listingStepTwo) listingStepTwo.style.display = "none";
                    if (listingHeader) listingHeader.style.display = "block";
                    if (listingGrid) listingGrid.style.display = "grid";
                    if (listingFooter) listingFooter.style.display = "flex";

                    document.getElementById("list-opportunity")?.scrollIntoView({
                        behavior: "smooth",
                        block: "start"
                    });
                });
            }

            if (!roleBackBtn || !roleNextBtn) return;

            if (selectedRole !== "") {
                roleNextBtn.disabled = false;
                roleNextBtn.classList.remove("disabled");
            }

            roleBackBtn.addEventListener("click", function () {
                if (listingStepTwo) listingStepTwo.style.display = "none";
                if (listingHeader) listingHeader.style.display = "block";
                if (listingGrid) listingGrid.style.display = "grid";
                if (listingFooter) listingFooter.style.display = "flex";
                document.getElementById("list-opportunity")?.scrollIntoView({
                    behavior: "smooth",
                    block: "start"
                });
            });

            roleNextBtn.addEventListener("click", function () {
                if (!selectedRole) {
                    alert("Please select your role.");
                    return;
                }

                sessionStorage.setItem("listingRole", selectedRole);
                if (listingStepTwo) {
                    sessionStorage.setItem("listingType", listingStepTwo.getAttribute("data-selected"));
                    listingStepTwo.style.display = "none";
                }

                const stepThree = document.getElementById("listingStepThree");
                if (stepThree) {
                    stepThree.style.display = "block";
                    stepThree.style.animation = "fadeUp .35s ease";
                    stepThree.scrollIntoView({
                        behavior: "smooth",
                        block: "start"
                    });
                }
            });
        });

        /*========================================================= STEP 3 : CORE DETAILS =========================================================*/
        document.addEventListener("DOMContentLoaded", function () {
            const stepTwo = document.getElementById("listingStepTwo");
            const stepThree = document.getElementById("listingStepThree");
            const coreBackBtn = document.getElementById("coreBackBtn");
            const coreNextBtn = document.getElementById("coreNextBtn");
            const listingTitle = document.getElementById("listingTypeName");

            const listingNames = {
                "hotel-sale": "Hotel / Resort for Sale",
                "hotel-lease": "Hotel / Resort for Lease",
                "land": "Land for Hospitality Development",
                "operator": "Seeking Operator / Brand",
                "investor": "Seeking Investor / Partner",
                "jv": "JV / Collaboration",
                "asset-sale": "Hospitality Asset for Sale",
                "asset-lease": "Hospitality Asset for Lease",
                "liquidation": "Entire Hotel / Resort Liquidation",
                "other": "Other Hospitality Opportunity"
            };

            const selectedType = sessionStorage.getItem("listingType");
            if (selectedType && listingNames[selectedType] && listingTitle) {
                listingTitle.innerHTML = listingNames[selectedType];
            }

            if (coreBackBtn) {
                coreBackBtn.addEventListener("click", function () {
                    if (stepThree) stepThree.style.display = "none";
                    if (stepTwo) {
                        stepTwo.style.display = "block";
                        stepTwo.style.animation = "fadeUp .35s ease";
                    }
                    document.getElementById("list-opportunity")?.scrollIntoView({
                        behavior: "smooth",
                        block: "start"
                    });
                });
            }

            if (coreNextBtn) {
                coreNextBtn.addEventListener("click", function () {
                    if (!stepThree) return;
                    const requiredFields = stepThree.querySelectorAll(".core-field:not(.optional) input, .core-field:not(.optional) select");
                    let valid = true;

                    requiredFields.forEach(function (field) {
                        const fieldWrapper = field.closest(".core-field");
                        if (!fieldWrapper || fieldWrapper.classList.contains("optional")) return;

                        const errorElement = fieldWrapper.querySelector(".step-validation-error");
                        if (field.value.trim() === "") {
                            field.style.borderColor = "#dc3545";
                            const label = fieldWrapper.querySelector("label");
                            const fieldName = label ? label.textContent.replace("(optional)", "").trim() : "This field";
                            if (errorElement) errorElement.textContent = fieldName + " is required.";
                            valid = false;
                        } else {
                            field.style.borderColor = "#d8cfbf";
                            if (errorElement) errorElement.textContent = "";
                        }
                    });

                    if (!valid) return;

                    stepThree.style.display = "none";
                    const stepFour = document.getElementById("listingStepFour");
                    if (stepFour) {
                        stepFour.style.display = "block";
                        stepFour.style.animation = "fadeUp .35s ease";
                        stepFour.scrollIntoView({
                            behavior: "smooth",
                            block: "start"
                        });
                    }
                });
            }
        });

        /*========================================================= STEP 4 : CONTACT & PERMISSIONS =========================================================*/
        document.addEventListener("DOMContentLoaded", function () {
            const stepThree = document.getElementById("listingStepThree");
            const stepFour = document.getElementById("listingStepFour");
            const contactBackBtn = document.getElementById("contactBackBtn");
            const contactForm = document.getElementById("propertyListingForm");

            if (!stepFour || !contactForm) return;

            if (contactBackBtn) {
                contactBackBtn.addEventListener("click", function () {
                    stepFour.style.display = "none";
                    if (stepThree) {
                        stepThree.style.display = "block";
                        stepThree.style.animation = "fadeUp .35s ease";
                    }
                    document.getElementById("list-opportunity")?.scrollIntoView({
                        behavior: "smooth",
                        block: "start"
                    });
                });
            }

            contactForm.addEventListener("submit", function (e) {
                let valid = true;
                const requiredFields = stepFour.querySelectorAll(".contact-field:not(.optional) input, .contact-field:not(.optional) select, .contact-field:not(.optional) textarea");

                requiredFields.forEach(function (field) {
                    const fieldWrapper = field.closest(".contact-field");
                    const errorElement = fieldWrapper?.querySelector(".step-four-validation-error");
                    const label = fieldWrapper?.querySelector("label");
                    const fieldName = label ? label.textContent.replace("(optional)", "").trim() : "This field";

                    if (field.value.trim() === "") {
                        field.style.borderColor = "#dc3545";
                        if (errorElement) errorElement.textContent = fieldName + " is required.";
                        valid = false;
                    } else {
                        field.style.borderColor = "#d8cfbf";
                        if (errorElement) errorElement.textContent = "";
                    }
                });

                if (!valid) {
                    e.preventDefault();
                    return;
                }

                const submitBtn = document.getElementById("submitListingBtn");
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Submitting...';
                }
            });
        });

        /*========================================================= POST-AUTH RETURN HANDLER =========================================================*/
        @if(auth()->check())
            document.addEventListener("DOMContentLoaded", function () {
                if (sessionStorage.getItem("propertyListingReturn") !== "1") return;

                sessionStorage.removeItem("propertyListingReturn");
                const listTab = document.querySelector('.hospitality-tab[data-tab="list-opportunity"]');
                if (listTab) listTab.click();
            });
        @endif
    </script>

</main>

@endsection
