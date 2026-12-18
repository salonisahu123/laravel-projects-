@extends('frontend.layouts.app')

@section('title', 'Hospitality Assets Marketplace — Curated Inventory')

@push('css')
<!-- Google Fonts & Font Awesome Icons -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

<style>
/* =========================================================
   1. UNIFIED LUXURY TYPOGRAPHY & DESIGN SYSTEM TOKENS
   (Exact Match to subsidyy.blade.php)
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
  --gold-dark: #8a5b12;
  --gold: #d4af37;
  --gold-light: #f4d67b;
  --gold-bright: #e5be75;
  --gold-pale: #fcf6ea;
  --gold-border: #e8d7ae;
  --ink: #19221d;
  --ink-soft: #4a5750;
  --ink-faint: #798780;
  --bg-page: #f5f7f5;
  --card-bg: #ffffff;
  --border-light: #e2e8e4;
  --radius-sm: 8px;
  --radius-md: 12px;
  --radius-lg: 16px;
  --radius-full: 999px;
  --transition: all 0.25s cubic-bezier(0.25, 0.8, 0.25, 1);
}

*, *::before, *::after {
  box-sizing: border-box;
}

body {
  font-family: var(--font-body);
  background-color: var(--bg-page);
  color: var(--ink);
  margin: 0;
  padding: 0;
  -webkit-font-smoothing: antialiased;
}

/* Common Header-Matching Container */
.main-container,
.adi-container,
.asset-filter-container {
  width: min(1380px, 94%);
  margin: 0 auto;
  position: relative;
  box-sizing: border-box;
}

/* =========================================================
   2. LUXURY HERO BANNER (EXACT SUBSIDY SCREENSHOT MATCH)
========================================================= */
.adi-hero-root {
  position: relative;
  width: 100%;
  padding-top: 85px;
  background: #061912;
  overflow: hidden;
  isolation: isolate;
  border-bottom: 1px solid rgba(212, 175, 55, 0.25);
}

.adi-hero-bg {
  position: absolute;
  inset: 0;
  background: linear-gradient(
      105deg,
      rgba(5, 26, 19, 0.96) 0%,
      rgba(7, 45, 33, 0.88) 42%,
      rgba(8, 55, 40, 0.65) 70%,
      rgba(10, 62, 46, 0.35) 100%
    ),
    url("https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1920&q=80")
      center center/cover no-repeat;
  z-index: -3;
}

.adi-hero-glow-1 {
  position: absolute;
  width: 320px;
  height: 320px;
  left: -80px;
  top: 0%;
  background: #008755;
  filter: blur(120px);
  opacity: 0.25;
  border-radius: 50%;
  pointer-events: none;
  z-index: -2;
}

.adi-hero-glow-2 {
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

/* Permanent Sticky Secondary Nav */
.sec-nav-wrap {
  margin-bottom: 22px;
  background: rgba(6, 28, 20, 0.94);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border-bottom: 1px solid rgba(212, 175, 55, 0.35);
  box-shadow: 0 4px 18px rgba(0, 0, 0, 0.35);
  padding: 8px 0;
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
}

.sec-nav::-webkit-scrollbar {
  display: none;
}

.sec-nav-item {
  padding: 6px 16px;
  border-radius: 25px;
  font-family: var(--font-body);
  font-size: 12.5px;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.9);
  cursor: pointer;
  white-space: nowrap;
  transition: var(--transition);
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.15);
  display: inline-flex;
  align-items: center;
  gap: 6px;
  flex-shrink: 0;
  text-decoration: none;
}

.sec-nav-item:hover {
  background: rgba(212, 175, 55, 0.22);
  color: var(--gold-light);
  border-color: rgba(212, 175, 55, 0.45);
}

.sec-nav-item.active {
  background: linear-gradient(135deg, #d4af37, #f4d67b);
  color: #061912;
  font-weight: 700;
  border-color: var(--gold);
  box-shadow: 0 3px 12px rgba(212, 175, 55, 0.4);
}

/* Hero Content Area */
.policy-hero-content {
  padding: 10px 0 42px 0;
  width: 100%;
}

.policy-hero-wrapper {
  display: grid;
  grid-template-columns: 1.28fr 0.72fr;
  gap: 36px;
  align-items: center;
}

.policy-tags {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
  margin-bottom: 12px;
}

.policy-tags span {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 4px 12px;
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
  font-size: 10px;
}

/* Elegant Luxury Heading (Exact Cormorant Garamond Serif as Subsidy) */
.policy-left h1 {
  font-family: var(--font-heading) !important;
  font-size: clamp(2.1rem, 3.4vw, 3.1rem) !important;
  line-height: 1.16 !important;
  font-weight: 600 !important;
  color: #ffffff !important;
  margin: 0 0 10px 0 !important;
  letter-spacing: -0.01em !important;
}

.policy-left h1 span {
  color: var(--gold-light);
  font-style: italic;
  font-weight: 600;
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
  font-family: var(--font-body);
  font-size: 14.5px;
  line-height: 1.65;
  font-weight: 400;
  color: rgba(255, 255, 255, 0.88);
  margin-bottom: 20px;
  max-width: 660px;
}

/* Action Buttons */
.policy-buttons {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
  margin-bottom: 22px;
}

.btn-policy {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 10px 22px;
  background: linear-gradient(135deg, #d4a64b, #f5d787);
  color: #121f18;
  font-family: var(--font-body);
  font-size: 13.5px;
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
  color: #061912;
}

.btn-policy-outline {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 9.5px 18px;
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.25);
  color: #ffffff;
  font-family: var(--font-body);
  font-size: 13px;
  font-weight: 600;
  border-radius: 8px;
  backdrop-filter: blur(8px);
  transition: var(--transition);
  cursor: pointer;
  text-decoration: none;
}

.btn-policy-outline:hover {
  background: rgba(255, 255, 255, 0.16);
  border-color: var(--gold);
  color: var(--gold-light);
  transform: translateY(-2px);
}

/* 3 Features Bar at Bottom */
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
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 8px;
  backdrop-filter: blur(8px);
}

.policy-features .feature i {
  color: var(--gold);
  font-size: 16px;
}

.policy-features .feature h4 {
  color: #ffffff;
  font-size: 12.5px;
  font-weight: 700;
  margin: 0;
  line-height: 1.2;
}

.policy-features .feature span {
  color: #a4b8af;
  font-size: 11px;
  font-weight: 500;
}

/* Right Card Visual */
.policy-right {
  position: relative;
}

.policy-image-wrap {
  position: relative;
  border-radius: var(--radius-lg);
  overflow: hidden;
  border: 1.5px solid rgba(212, 175, 55, 0.35);
  box-shadow: 0 16px 40px rgba(0, 0, 0, 0.35);
  background: #0b261e;
}

.policy-image-wrap img {
  width: 100%;
  height: 290px;
  object-fit: cover;
  display: block;
}

.float-card {
  position: absolute;
  background: rgba(6, 35, 25, 0.88);
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px);
  border: 1px solid rgba(212, 175, 55, 0.35);
  padding: 9px 14px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  gap: 10px;
  box-shadow: 0 8px 22px rgba(0, 0, 0, 0.35);
  z-index: 2;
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
  background: rgba(212, 175, 55, 0.2);
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--gold-light);
  font-size: 13px;
}

.float-card h3 {
  margin: 0;
  color: #ffffff;
  font-family: var(--font-body);
  font-size: 12px;
  font-weight: 700;
}

.float-card p {
  margin: 0;
  font-family: var(--font-body);
  font-size: 10.5px;
  color: var(--gold-light);
}

/* =========================================================
   3. ASSET FILTER SECTION (MATCHING FULL HEADER WIDTH)
========================================================= */
.asset-filter-section {
  width: 100%;
  padding: 28px 0 20px;
  background: transparent;
  position: relative;
  overflow: hidden;
}

/* Section Header */
.asset-filter-head-wrap {
  margin-bottom: 14px;
}

.asset-filter-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  gap: 16px;
  flex-wrap: wrap;
}

.asset-filter-tag {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 800;
  letter-spacing: 1.8px;
  text-transform: uppercase;
  color: var(--gold-dark);
  margin-bottom: 3px;
}

.asset-filter-tag::before {
  content: "";
  width: 16px;
  height: 2px;
  background: var(--gold);
  display: inline-block;
}

.asset-filter-heading {
  font-family: var(--font-heading) !important;
  font-size: clamp(2rem, 3.2vw, 2.75rem) !important;
  line-height: 1.18 !important;
  font-weight: 600 !important;
  color: var(--forest) !important;
  margin: 0 0 4px 0 !important;
  display: flex;
  align-items: center;
  gap: 8px;
  letter-spacing: -0.01em !important;
}

.asset-filter-lede {
  font-family: var(--font-body) !important;
  font-size: 14px !important;
  font-weight: 400 !important;
  color: var(--ink-soft) !important;
  margin: 0 !important;
  line-height: 1.6 !important;
  max-width: 720px;
}

.asset-top-counter {
  font-family: var(--font-body);
  font-size: 13px;
  color: var(--ink-soft);
  background: #ffffff;
  padding: 6px 18px;
  border-radius: var(--radius-full);
  border: 1px solid var(--border-light);
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
  display: inline-flex;
  align-items: center;
  gap: 4px;
  white-space: nowrap;
}

.asset-top-counter strong {
  font-family: var(--font-heading);
  font-size: 18px;
  font-weight: 700;
  color: var(--forest);
  margin-right: 2px;
}

/* =========================================================
   4. FILTER BOX (PREMIUM CARD WITH GOLD ACCENT LINE)
========================================================= */
.asset-filter-box {
  background: var(--card-bg);
  border: 1px solid var(--border-light);
  border-radius: var(--radius-md);
  padding: 18px 22px 14px;
  box-shadow: 0 4px 18px rgba(6, 35, 25, 0.05);
  position: relative;
  overflow: hidden;
  box-sizing: border-box;
}

.asset-filter-box::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, #062319 0%, #d4af37 50%, #062319 100%);
}

/* Dropdowns Row */
.asset-dropdowns-row {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 12px;
  margin-bottom: 10px;
}

.asset-field-group {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.asset-field-group label {
  font-family: var(--font-body);
  font-size: 10.5px;
  font-weight: 700;
  color: #55625a;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  display: flex;
  align-items: center;
  gap: 4px;
  margin: 0;
}

.asset-field-group label i {
  color: var(--gold-dark);
  font-size: 10px;
}

.asset-field-group select {
  width: 100%;
  height: 42px;
  padding: 0 32px 0 12px;
  font-family: var(--font-body);
  font-size: 13.5px;
  font-weight: 500;
  border: 1.5px solid #d8e2dc;
  border-radius: 8px;
  background: #fbfdfc;
  color: var(--ink);
  transition: var(--transition);
  cursor: pointer;
  outline: none;
  appearance: none;
  -webkit-appearance: none;
  -moz-appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23062319' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 12px center;
  background-size: 12px 12px;
  box-sizing: border-box;
}

.asset-field-group select:hover {
  border-color: var(--gold-border);
  background-color: #ffffff;
}

.asset-field-group select:focus {
  border-color: var(--forest);
  background-color: #ffffff;
  box-shadow: 0 0 0 3px rgba(11, 77, 59, 0.12);
}

.asset-field-group option {
  font-size: 13.5px;
  background: #ffffff;
  color: #1a1a1a;
  font-family: var(--font-body);
}

/* Chip Filter Rows (Category, Condition, Show) */
.asset-chip-row {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 7px 0;
  border-top: 1px solid #edf2ee;
}

.asset-chip-row.first {
  padding-top: 8px;
}

.asset-chip-row.last {
  padding-bottom: 8px;
}

.asset-chip-row-title {
  min-width: 105px;
  font-family: var(--font-body);
  font-size: 10px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: #55625a;
  display: flex;
  align-items: center;
  gap: 4px;
  flex-shrink: 0;
}

.asset-chip-row-title i {
  color: var(--gold-dark);
  font-size: 9.5px;
}

.asset-chips-wrap {
  display: flex;
  flex-wrap: wrap;
  gap: 5px;
  flex: 1;
  align-items: center;
}

/* Chips */
.asset-filter-chip {
  padding: 5px 13px;
  border-radius: var(--radius-full);
  border: 1px solid #d8e2dc;
  background: #fbfdfc;
  color: var(--ink-soft);
  font-family: var(--font-body);
  font-size: 11.5px;
  font-weight: 600;
  cursor: pointer;
  transition: var(--transition);
  white-space: nowrap;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 4px;
  user-select: none;
}

.asset-filter-chip i {
  color: var(--gold-dark);
  font-size: 10px;
  transition: var(--transition);
}

.asset-filter-chip:hover {
  background: #ffffff;
  border-color: var(--gold-border);
  color: var(--forest-dark);
  transform: translateY(-1px);
}

/* Active Chip (Exact Luxury Deep Emerald Matching Subsidy) */
.asset-filter-chip.active,
.asset-filter-chip.active:hover,
.asset-filter-chip.active:focus,
button.asset-filter-chip.active,
button.asset-filter-chip.active:hover,
button.asset-filter-chip.active:focus {
  background: linear-gradient(135deg, #062319 0%, #0b4d3b 100%) !important;
  color: #ffffff !important;
  border-color: #062319 !important;
  box-shadow: 0 3px 8px rgba(6, 35, 25, 0.25) !important;
  transform: none !important;
}

.asset-filter-chip.active i {
  color: var(--gold-light) !important;
}

/* Filter Footer */
.asset-filter-footer-bar {
  margin-top: 6px;
  padding-top: 8px;
  border-top: 1px solid #edf2ee;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
}

.asset-footer-count {
  font-family: var(--font-body);
  font-size: 12.5px;
  color: var(--ink-soft);
  display: flex;
  align-items: center;
  gap: 5px;
}

.asset-footer-count strong {
  font-family: var(--font-heading);
  font-size: 17px;
  font-weight: 700;
  color: var(--forest);
}

.asset-btn-actions {
  display: flex;
  align-items: center;
  gap: 8px;
}

.asset-btn-reset {
  padding: 7px 16px;
  border-radius: var(--radius-full);
  border: 1px solid #d5cebe;
  background: #ffffff;
  color: var(--ink-soft);
  font-family: var(--font-body);
  font-size: 12px;
  font-weight: 700;
  cursor: pointer;
  transition: var(--transition);
  display: inline-flex;
  align-items: center;
  gap: 5px;
}

.asset-btn-reset:hover {
  background: #f4eee3;
  border-color: var(--forest-dark);
  color: var(--forest-dark);
}

.asset-btn-reset:hover i {
  transform: rotate(-180deg);
}

.asset-btn-apply {
  padding: 7px 20px;
  border-radius: var(--radius-full);
  border: none;
  background: linear-gradient(135deg, #062319 0%, #0b4d3b 100%);
  color: #ffffff;
  font-family: var(--font-body);
  font-size: 12.5px;
  font-weight: 700;
  cursor: pointer;
  transition: var(--transition);
  display: inline-flex;
  align-items: center;
  gap: 5px;
  box-shadow: 0 4px 12px rgba(6, 35, 25, 0.20);
}

.asset-btn-apply i {
  color: var(--gold);
}

.asset-btn-apply:hover {
  background: linear-gradient(135deg, #041811 0%, #062319 100%);
  transform: translateY(-1px);
  box-shadow: 0 5px 16px rgba(6, 35, 25, 0.30);
}

/* =========================================================
   RESPONSIVE BREAKPOINTS
========================================================= */
@media (max-width: 1024px) {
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
  .asset-dropdowns-row {
    grid-template-columns: repeat(2, 1fr);
    gap: 8px;
  }
}

@media (max-width: 768px) {
  .adi-hero-root {
    padding-top: 75px;
  }
  .asset-chip-row {
    flex-direction: column;
    align-items: flex-start;
    gap: 5px;
  }
  .asset-chip-row-title {
    min-width: 100%;
  }
  .asset-filter-footer-bar {
    flex-direction: column;
    align-items: flex-start;
  }
  .asset-btn-actions {
    width: 100%;
  }
  .asset-btn-reset, .asset-btn-apply {
    flex: 1;
    justify-content: center;
  }
}

@media (max-width: 576px) {
  .asset-dropdowns-row {
    grid-template-columns: 1fr;
  }
  .asset-filter-box {
    padding: 12px 14px 10px;
  }
  .asset-filter-chip {
    font-size: 11px;
    padding: 4px 10px;
  }
}
</style>
@endpush

@section('content')

<!-- =========================================================
     1. HERO ROOT: FULL-BLEED LUXURY BANNER (EXACT SCREENSHOT MATCH)
========================================================= -->
<div class="adi-hero-root">
  <div class="adi-hero-bg"></div>
  <div class="adi-hero-glow-1"></div>
  <div class="adi-hero-glow-2"></div>

  <!-- 1. Secondary Navigation Tabs (Requested Links) -->
  <div class="sec-nav-wrap">
    <div class="adi-container">
      <div class="sec-nav">
        <a href="https://forthehotelier.com/browse-assets" class="sec-nav-item active">
          <i class="fa-solid fa-hotel"></i> Browse Assets
        </a>
        <a href="https://forthehotelier.com/package-deals" class="sec-nav-item">
          <i class="fa-solid fa-boxes-stacked"></i> Package Deals
        </a>
        <a href="https://forthehotelier.com/sell-asset" class="sec-nav-item">
          <i class="fa-solid fa-tag"></i> Sell Asset
        </a>
        <a href="https://forthehotelier.com/looking-to-buy" class="sec-nav-item">
          <i class="fa-solid fa-magnifying-glass-dollar"></i> Looking To Buy
        </a>
        <a href="https://forthehotelier.com/verification-inspection" class="sec-nav-item">
          <i class="fa-solid fa-shield-halved"></i> Verification
        </a>
      </div>
    </div>
  </div>

  <!-- 2. Hero Content (Wide Layout matching Header) -->
  <section class="policy-hero-content">
    <div class="adi-container">
      <div class="policy-hero-wrapper">
        
        <!-- Left Content -->
        <div class="policy-left">
          <div class="policy-tags">
            <span><i class="fa-solid fa-shield-halved"></i> 100% Confidential</span>
            <span><i class="fa-solid fa-building-circle-check"></i> Institutional Due Diligence</span>
            <span><i class="fa-solid fa-handshake"></i> Direct Owner Fits</span>
          </div>

          <h1>
            Discover Verified <span>Hospitality Assets</span> Across India.
          </h1>

          <div class="hero-gold-line"></div>

          <p>
            Browse verified boutique hotels, premium resorts, commercial land parcels, management contracts, and institutional lease opportunities filtered for discerning hoteliers and investors.
          </p>

          <div class="policy-buttons">
            <a href="#browseAssetsSection" class="btn-policy">
              Browse Assets <i class="fa-solid fa-magnifying-glass"></i>
            </a>
            <a href="{{ Route::has('list-new-opportunity') ? route('list-new-opportunity') : '#list-opportunity' }}" class="btn-policy-outline">
              List an Opportunity <i class="fa-solid fa-plus"></i>
            </a>
            <a href="{{ Route::has('register-interest') ? route('register-interest') : '#register-interest' }}" class="btn-policy-outline">
              Register Interest <i class="fa-solid fa-user-check"></i>
            </a>
          </div>

          <!-- 3 Trust Features Bar -->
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
            <img src="https://img.magnific.com/free-photo/luxury-villa-with-pool-sunset-view_23-2151974409.jpg?semt=ais_hybrid&w=740&q=80" alt="Hospitality Luxury Asset">
            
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

</div>

<!-- =========================================================
     2. ASSET FILTER COMPONENT (WIDE CONTAINER MATCHING HEADER)
========================================================= -->
<section class="asset-filter-section" id="browseAssetsSection">
  <div class="asset-filter-container">

    <!-- Unified Section Header -->
    <div class="asset-filter-head-wrap">
      <div class="asset-filter-header">
        <div>
          <div class="asset-filter-tag">CURATED HOSPITALITY INVENTORY</div>
          <h2 class="asset-filter-heading">
            Browse Hospitality Assets
          </h2>
          <p class="asset-filter-lede">
            Hospitality-grade assets, filtered the way a hotelier thinks — category family, condition, location, verification and inspectability.
          </p>
        </div>

        <div class="asset-top-counter">
          Showing <strong id="assetCountTop">{{ isset($assetListings) && method_exists($assetListings, 'total') ? $assetListings->total() : 0 }}</strong> {{ isset($assetListings) && method_exists($assetListings, 'total') ? \Illuminate\Support\Str::plural('asset', $assetListings->total()) : 'assets' }}
        </div>
      </div>
    </div>

    <!-- Filter Form Container -->
    <form id="assetFilterForm" method="GET" action="{{ Route::has('frontend.asset.marketplace') ? route('frontend.asset.marketplace') : (Route::has('frontend.assets.index') ? route('frontend.assets.index') : '#') }}">
      <div class="asset-filter-box">
        <!-- Hidden Inputs for Chips State -->
        <input type="hidden" name="asset_category_id" id="assetCategoryFilter" value="">
        <input type="hidden" name="condition" id="assetConditionFilter" value="">
        <input type="hidden" name="show_filter" id="assetShowFilter" value="">

        <!-- Row 1: Dropdown Selects -->
        <div class="asset-dropdowns-row">
          
          <!-- State Select -->
          <div class="asset-field-group">
            <label for="assetState"><i class="fa-solid fa-map-location-dot"></i> STATE</label>
            <select id="assetState" name="state_id">
              <option value="">All States</option>
              @if(isset($states))
                @foreach($states as $state)
                  <option value="{{ $state->id }}" {{ request('state_id') == $state->id ? 'selected' : '' }}>
                    {{ $state->name }}
                  </option>
                @endforeach
              @endif
            </select>
          </div>

          <!-- District Select -->
          <div class="asset-field-group">
            <label for="assetDistrict"><i class="fa-solid fa-location-crosshairs"></i> DISTRICT</label>
            <select id="assetDistrict" name="district_id">
              <option value="">All districts</option>
            </select>
          </div>

          <!-- Price Range Select -->
          <div class="asset-field-group">
            <label for="assetPrice"><i class="fa-solid fa-indian-rupee-sign"></i> PRICE RANGE</label>
            <select id="assetPrice" name="price_range">
              <option value="" {{ request('price_range') == '' ? 'selected' : '' }}>Any Price</option>
              <option value="under_2" {{ request('price_range') == 'under_2' ? 'selected' : '' }}>&lt; ₹2 Lakhs</option>
              <option value="2_10" {{ request('price_range') == '2_10' ? 'selected' : '' }}>₹2 - 10 Lakhs</option>
              <option value="10_25" {{ request('price_range') == '10_25' ? 'selected' : '' }}>₹10 - 25 Lakhs</option>
              <option value="25_plus" {{ request('price_range') == '25_plus' ? 'selected' : '' }}>₹25 Lakhs +</option>
              <option value="on_request" {{ request('price_range') == 'on_request' ? 'selected' : '' }}>On Request</option>
            </select>
          </div>

          <!-- Asset Age Select -->
          <div class="asset-field-group">
            <label for="assetAge"><i class="fa-solid fa-clock-rotate-left"></i> ASSET AGE</label>
            <select id="assetAge" name="asset_age">
              <option value="" {{ request('asset_age') == '' ? 'selected' : '' }}>Any Age</option>
              <option value="under_2" {{ request('asset_age') == 'under_2' ? 'selected' : '' }}>&lt; 2 yrs</option>
              <option value="2_5" {{ request('asset_age') == '2_5' ? 'selected' : '' }}>2 - 5 yrs</option>
              <option value="5_8" {{ request('asset_age') == '5_8' ? 'selected' : '' }}>5 - 8 yrs</option>
              <option value="8_plus" {{ request('asset_age') == '8_plus' ? 'selected' : '' }}>8 yrs +</option>
            </select>
          </div>

        </div>

        <!-- Row 2: Category Chips -->
        <div class="asset-chip-row first">
          <span class="asset-chip-row-title"><i class="fa-solid fa-boxes-stacked"></i> CATEGORY</span>
          <div class="asset-chips-wrap">
            <button type="button" class="asset-filter-chip active" data-filter="category" data-value="">
              <i class="fa-solid fa-table-cells-large"></i> All
            </button>
            @if(isset($assetCategories))
              @foreach($assetCategories as $category)
                <button type="button" class="asset-filter-chip" data-filter="category" data-value="{{ $category->id }}">
                  {{ $category->name }}
                </button>
              @endforeach
            @endif
          </div>
        </div>

        <!-- Row 3: Condition Chips -->
        <div class="asset-chip-row">
          <span class="asset-chip-row-title"><i class="fa-solid fa-award"></i> CONDITION</span>
          <div class="asset-chips-wrap">
            <button type="button" class="asset-filter-chip active" data-filter="condition" data-value="">
              Any
            </button>
            <button type="button" class="asset-filter-chip" data-filter="condition" data-value="New">
              <i class="fa-solid fa-sparkles"></i> New
            </button>
            <button type="button" class="asset-filter-chip" data-filter="condition" data-value="Excellent">
              <i class="fa-solid fa-star"></i> Excellent
            </button>
            <button type="button" class="asset-filter-chip" data-filter="condition" data-value="Good">
              <i class="fa-solid fa-thumbs-up"></i> Good
            </button>
            <button type="button" class="asset-filter-chip" data-filter="condition" data-value="Fair">
              Fair
            </button>
            <button type="button" class="asset-filter-chip" data-filter="condition" data-value="Needs Repair">
              <i class="fa-solid fa-wrench"></i> Needs Repair
            </button>
          </div>
        </div>

        <!-- Row 4: Show Filter Chips -->
        <div class="asset-chip-row last">
          <span class="asset-chip-row-title"><i class="fa-solid fa-filter"></i> SHOW</span>
          <div class="asset-chips-wrap">
            <button type="button" class="asset-filter-chip" data-filter="verified" data-value="1">
              <i class="fa-solid fa-circle-check"></i> Verified only
            </button>
            <button type="button" class="asset-filter-chip" data-filter="inspection" data-value="1">
              <i class="fa-solid fa-clipboard-check"></i> Inspection available
            </button>
            <button type="button" class="asset-filter-chip" data-filter="bulk" data-value="1">
              <i class="fa-solid fa-box-open"></i> Bulk / packages
            </button>
          </div>
        </div>

        <!-- Filter Footer Row -->
        <div class="asset-filter-footer-bar">
          <div class="asset-footer-count">
            <i class="fa-solid fa-chart-simple" style="color: var(--gold-dark);"></i>
            <span><strong id="assetCount">{{ isset($assetListings) && method_exists($assetListings, 'total') ? $assetListings->total() : 0 }}</strong> assets shown</span>
          </div>

          <div class="asset-btn-actions">
            <button type="button" class="asset-btn-reset" id="resetAssetFilters">
              <i class="fa-solid fa-rotate-left"></i> <span>Reset</span>
            </button>
            <button type="submit" class="asset-btn-apply" id="applyAssetFilters">
              <i class="fa-solid fa-filter"></i> <span>Apply Filters</span>
            </button>
          </div>
        </div>

      </div>
    </form>

  </div>
</section>

@endsection

@push('scripts')
<!-- =========================================================
     ASSET FILTER JAVASCRIPT LOGIC (100% WORKING AJAX)
========================================================= -->
<script>
document.addEventListener("DOMContentLoaded", function () {

  const form = document.getElementById("assetFilterForm");
  if (!form) return;

  const stateSelect = document.getElementById("assetState");
  const districtSelect = document.getElementById("assetDistrict");

  const categoryInput = document.getElementById("assetCategoryFilter");
  const conditionInput = document.getElementById("assetConditionFilter");
  const showFilterInput = document.getElementById("assetShowFilter");
  const applyBtn = document.getElementById("applyAssetFilters");
  const resetBtn = document.getElementById("resetAssetFilters");
  const assetCount = document.getElementById("assetCount");
  const assetCountTop = document.getElementById("assetCountTop");

  const districtUrl = "{{ Route::has('frontend.asset.registration.districts') ? route('frontend.asset.registration.districts', ['state' => '__STATE__']) : '/assets/districts/__STATE__' }}";

  /* 1. STATE -> DISTRICT DYNAMIC AJAX */
  function loadDistricts(stateId) {
    if (!districtSelect) return;

    districtSelect.innerHTML = '<option value="">Loading...</option>';

    if (!stateId) {
      districtSelect.innerHTML = '<option value="">All districts</option>';
      return;
    }

    fetch(
      districtUrl.replace('__STATE__', encodeURIComponent(stateId)),
      {
        headers: {
          "Accept": "application/json",
          "X-Requested-With": "XMLHttpRequest"
        }
      }
    )
    .then(response => response.json())
    .then(data => {
      districtSelect.innerHTML = '<option value="">All districts</option>';
      const districts = Array.isArray(data) ? data : (data.districts || []);

      districts.forEach(district => {
        districtSelect.insertAdjacentHTML(
          "beforeend",
          `<option value="${district.id}">${district.name}</option>`
        );
      });
    })
    .catch(() => {
      districtSelect.innerHTML = '<option value="">All districts</option>';
    });
  }

  if (stateSelect) {
    stateSelect.addEventListener("change", function () {
      loadDistricts(this.value);
    });
  }

  /* 2. CATEGORY CHIP TOGGLE */
  document.querySelectorAll('.asset-filter-chip[data-filter="category"]').forEach(chip => {
    chip.addEventListener("click", function () {
      document.querySelectorAll('.asset-filter-chip[data-filter="category"]').forEach(item => {
        item.classList.remove("active");
      });

      this.classList.add("active");
      if (categoryInput) {
        categoryInput.value = this.dataset.value || "";
      }
    });
  });

  /* 3. CONDITION CHIP TOGGLE */
  document.querySelectorAll('.asset-filter-chip[data-filter="condition"]').forEach(chip => {
    chip.addEventListener("click", function () {
      document.querySelectorAll('.asset-filter-chip[data-filter="condition"]').forEach(item => {
        item.classList.remove("active");
      });

      this.classList.add("active");
      if (conditionInput) {
        conditionInput.value = this.dataset.value || "";
      }
    });
  });

  /* 4. SHOW FILTERS TOGGLE */
  document.querySelectorAll(
    '.asset-filter-chip[data-filter="verified"], ' +
    '.asset-filter-chip[data-filter="inspection"], ' +
    '.asset-filter-chip[data-filter="bulk"]'
  ).forEach(chip => {
    chip.addEventListener("click", function (e) {
      e.preventDefault();
      const wasActive = this.classList.contains("active");

      document.querySelectorAll(
        '.asset-filter-chip[data-filter="verified"], ' +
        '.asset-filter-chip[data-filter="inspection"], ' +
        '.asset-filter-chip[data-filter="bulk"]'
      ).forEach(item => {
        item.classList.remove("active");
      });

      if (showFilterInput) {
        showFilterInput.value = "";
      }

      if (!wasActive) {
        this.classList.add("active");
        if (showFilterInput) {
          showFilterInput.value = this.dataset.filter;
        }
      }
    });
  });

  /* 5. AJAX LOADER HANDLER */
  function loadFilteredAssets(url) {
    if (!applyBtn) return;

    applyBtn.disabled = true;
    applyBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Searching...</span>';

    fetch(url, {
      headers: {
        "Accept": "application/json",
        "X-Requested-With": "XMLHttpRequest",
        "X-Asset-Filter": "1"
      }
    })
    .then(response => response.json())
    .then(data => {
      const resultsContainer = document.getElementById("assetOpportunityResults");
      const paginationContainer = document.getElementById("assetPagination");
      const topResultCount = document.querySelector(".opportunities-section .results-count strong");

      if (resultsContainer && data.html !== undefined) {
        resultsContainer.innerHTML = data.html;
      }

      if (assetCount && data.count !== undefined) {
        assetCount.textContent = data.count;
      }

      if (assetCountTop && data.count !== undefined) {
        assetCountTop.textContent = data.count;
      }

      if (topResultCount && data.count !== undefined) {
        topResultCount.textContent = data.count;
      }

      if (paginationContainer) {
        paginationContainer.innerHTML = data.pagination || "";
      }
    })
    .catch(error => {
      console.error("Asset filter AJAX error:", error);
    })
    .finally(() => {
      applyBtn.disabled = false;
      applyBtn.innerHTML = '<i class="fa-solid fa-filter"></i> <span>Apply Filters</span>';
    });
  }

  /* 6. FORM SUBMISSION */
  form.addEventListener("submit", function (e) {
    e.preventDefault();

    const activeShowChip = document.querySelector(
      '.asset-filter-chip[data-filter="verified"].active, ' +
      '.asset-filter-chip[data-filter="inspection"].active, ' +
      '.asset-filter-chip[data-filter="bulk"].active'
    );

    if (showFilterInput) {
      showFilterInput.value = activeShowChip ? (activeShowChip.dataset.filter || "") : "";
    }

    const params = new URLSearchParams(new FormData(form));
    loadFilteredAssets(form.action + "?" + params.toString());
  });

  /* 7. RESET FILTERS */
  if (resetBtn) {
    resetBtn.addEventListener("click", function () {
      form.reset();

      if (categoryInput) categoryInput.value = "";
      if (conditionInput) conditionInput.value = "";
      if (showFilterInput) showFilterInput.value = "";
      
      document.querySelectorAll(".asset-filter-chip").forEach(chip => {
        chip.classList.remove("active");
      });

      const allCategory = document.querySelector('.asset-filter-chip[data-filter="category"][data-value=""]');
      const anyCondition = document.querySelector('.asset-filter-chip[data-filter="condition"][data-value=""]');

      if (allCategory) allCategory.classList.add("active");
      if (anyCondition) anyCondition.classList.add("active");

      if (stateSelect) stateSelect.value = "";
      if (districtSelect) districtSelect.innerHTML = '<option value="">All districts</option>';

      loadFilteredAssets(form.action);
    });
  }

  /* 8. PAGINATION CLICK INTERCEPT */
  document.addEventListener("click", function (e) {
    const link = e.target.closest("#assetPagination a");
    if (!link) return;

    e.preventDefault();
    loadFilteredAssets(link.href);
  });

});
</script>
@endpush
