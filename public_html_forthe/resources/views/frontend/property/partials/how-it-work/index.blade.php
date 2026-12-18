@extends('frontend.layouts.app')

@section('title', 'How It Works - Hospitality Investment Marketplace')

@push('css')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600;1,700&family=Playfair+Display:ital,wght@0,600;0,700;0,800;0,900;1,600;1,700;1,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

<style>
/* =========================================================
   1. GLOBAL LUXURY THEME TOKENS & UNIFIED TYPOGRAPHY
========================================================= */
:root {
  --font-heading: 'Playfair Display', 'Cormorant Garamond', Georgia, serif;
  --font-body: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  
  --forest-dark: #061f17;
  --forest: #08261b;
  --forest-light: #164e3c;
  --forest-soft: #236550;
  --forest-pale: #eef6f2;
  
  --gold: #dfb76c;
  --gold-light: #f7e1b5;
  --gold-bright: #e5be75;
  --gold-dark: #8f6e33;
  --gold-pale: #fcf8ee;
  --gold-border: #d4af37;
  
  --ink-primary: #12231c;
  --ink-secondary: #4a5c53;
  --ink-muted: #788980;
  
  --bg-page: #f7f4ee;
  --bg-card: #ffffff;
  --border-light: #e8e2d4;
  
  --shadow-sm: 0 4px 14px rgba(6, 31, 23, 0.04);
  --shadow-md: 0 8px 24px rgba(6, 31, 23, 0.07);
  --shadow-lg: 0 16px 40px rgba(6, 31, 23, 0.11);
  
  --radius-sm: 8px;
  --radius-md: 12px;
  --radius-lg: 20px;
  --radius-full: 9999px;
  
  --transition: all 0.25s cubic-bezier(0.25, 0.8, 0.25, 1);
}

*, *::before, *::after {
  box-sizing: border-box;
}

body {
  font-family: var(--font-body);
  background-color: var(--bg-page);
  color: var(--ink-primary);
  line-height: 1.55;
  margin: 0;
  padding: 0;
  -webkit-font-smoothing: antialiased;
}

.container {
  width: 100%;
  max-width: 1160px;
  margin: 0 auto;
  padding: 0 24px;
  position: relative;
  box-sizing: border-box;
}

/* Unified Section Header Utility */
.section-header-wrap {
  margin-bottom: 22px;
  text-align: left;
}

.section-tag {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: 11px;
  font-weight: 800;
  letter-spacing: 2px;
  text-transform: uppercase;
  color: var(--gold-dark);
  margin-bottom: 6px;
}

.section-tag::before {
  content: "";
  width: 18px;
  height: 2px;
  background: var(--gold);
}

.section-main-title {
  font-family: var(--font-heading) !important;
  font-size: clamp(1.85rem, 3.2vw, 2.65rem) !important;
  line-height: 1.15 !important;
  font-weight: 700 !important;
  color: var(--forest-dark) !important;
  margin: 0 0 6px !important;
  letter-spacing: -0.015em !important;
}

.section-subtitle {
  font-family: var(--font-body) !important;
  font-size: 14.5px !important;
  line-height: 1.55 !important;
  color: var(--ink-secondary) !important;
  max-width: 720px;
  margin: 0 !important;
}

/* =========================================================
   2. LUXURY HERO BANNER (EXACT MATCH TO SCREENSHOT)
========================================================= */
.ht-hero-section {
  position: relative;
  background: linear-gradient(135deg, rgba(6, 31, 23, 0.94) 0%, rgba(8, 38, 27, 0.91) 100%), 
              url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
  overflow: hidden;
  border-bottom: 1px solid rgba(223, 183, 108, 0.25);
  padding: 105px 0 48px;
  color: #ffffff;
}

.ht-hero-section::before {
  content: "";
  position: absolute;
  inset: 0;
  background-image: 
    linear-gradient(rgba(255, 255, 255, 0.035) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255, 255, 255, 0.035) 1px, transparent 1px);
  background-size: 44px 44px;
  pointer-events: none;
  opacity: 0.8;
}

.ht-hero-container {
  max-width: 1160px;
  margin: 0 auto;
  padding: 0 24px;
  position: relative;
  z-index: 2;
  box-sizing: border-box;
}

.ht-hero-wrapper {
  display: grid;
  grid-template-columns: 1.35fr 0.65fr;
  gap: 32px;
  align-items: center;
}

/* Left Hero Content */
.ht-hero-left {
  text-align: left;
}

.ht-hero-tags {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
  margin-bottom: 12px;
}

.ht-hero-tags span {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 4.5px 14px;
  background: rgba(12, 44, 32, 0.85);
  border: 1px solid rgba(223, 183, 108, 0.45);
  border-radius: var(--radius-full);
  color: #f7e1b5;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 1.4px;
  text-transform: uppercase;
  backdrop-filter: blur(8px);
}

.ht-hero-tags span i {
  color: var(--gold);
}

.ht-hero-title {
  font-family: var(--font-heading) !important;
  font-size: clamp(1.85rem, 3.2vw, 2.65rem) !important;
  line-height: 1.15 !important;
  font-weight: 700 !important;
  letter-spacing: -0.015em !important;
  margin: 0 0 10px !important;
  color: #ffffff !important;
  text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
}

.ht-hero-title span {
  background: linear-gradient(135deg, #f7e1b5 0%, #dfb76c 60%, #c5a365 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  font-style: italic;
  display: inline;
}

.hero-gold-line {
  width: 140px;
  height: 2.5px;
  border-radius: 10px;
  margin: 0 0 14px 0;
  background: linear-gradient(90deg, #dfb76c, #f7de97, transparent);
}

.ht-hero-desc {
  font-family: var(--font-body);
  font-size: 14.5px;
  line-height: 1.6;
  color: rgba(255, 255, 255, 0.88);
  max-width: 660px;
  margin: 0 0 18px;
  font-weight: 400;
}

.ht-hero-buttons {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
  margin-bottom: 20px;
}

.btn-hero-primary {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 10px 22px;
  background: linear-gradient(135deg, #c5a365 0%, #dfb76c 100%);
  color: #061912 !important;
  font-family: var(--font-body);
  font-size: 13.5px;
  font-weight: 800;
  border-radius: 8px;
  transition: var(--transition);
  box-shadow: 0 4px 16px rgba(223, 183, 108, 0.4);
  cursor: pointer;
  border: none;
  text-decoration: none;
}

.btn-hero-primary:hover {
  transform: translateY(-2px);
  background: linear-gradient(135deg, #dfb76c 0%, #f7e1b5 100%);
  box-shadow: 0 8px 22px rgba(223, 183, 108, 0.55);
}

.btn-hero-outline {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 9.5px 18px;
  background: rgba(255, 255, 255, 0.07);
  border: 1.2px solid rgba(223, 183, 108, 0.45);
  color: #ffffff !important;
  font-family: var(--font-body);
  font-size: 13px;
  font-weight: 700;
  border-radius: 8px;
  transition: var(--transition);
  backdrop-filter: blur(6px);
  text-decoration: none;
}

.btn-hero-outline:hover {
  background: rgba(255, 255, 255, 0.16);
  border-color: #dfb76c;
  transform: translateY(-2px);
}

/* Feature Trust Bar (Screenshot Match) */
.ht-trust-features {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 12px;
  padding-top: 14px;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.trust-feature-item {
  display: flex;
  align-items: center;
  gap: 10px;
  background: rgba(255, 255, 255, 0.04);
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 10px;
  padding: 8px 12px;
}

.trust-feature-item i {
  color: var(--gold);
  font-size: 15px;
  flex-shrink: 0;
}

.trust-feature-item h5 {
  font-family: var(--font-body);
  font-size: 12px;
  font-weight: 700;
  color: #ffffff;
  margin: 0;
}

.trust-feature-item span {
  font-size: 11px;
  color: rgba(255, 255, 255, 0.65);
}

/* Right Hero Visual Card */
.ht-hero-right {
  display: flex;
  justify-content: flex-end;
}

.ht-hero-image-wrap {
  position: relative;
  border-radius: 18px;
  border: 1.5px solid rgba(223, 183, 108, 0.35);
  overflow: hidden;
  box-shadow: 0 16px 40px rgba(0, 0, 0, 0.35);
  background: #08261b;
  max-width: 360px;
  width: 100%;
}

.ht-hero-image-wrap img {
  width: 100%;
  height: 200px;
  object-fit: cover;
  display: block;
  transition: transform 0.4s ease;
}

.ht-hero-image-wrap:hover img {
  transform: scale(1.04);
}

.ht-float-card {
  position: absolute;
  display: flex;
  align-items: center;
  gap: 9px;
  padding: 6px 12px;
  background: rgba(6, 31, 23, 0.88);
  border: 1px solid rgba(223, 183, 108, 0.45);
  border-radius: 10px;
  backdrop-filter: blur(8px);
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
  z-index: 2;
}

.ht-float-card.top {
  top: 12px;
  left: 12px;
}

.ht-float-card.bottom {
  bottom: 12px;
  right: 12px;
}

.ht-float-card .icon {
  width: 26px;
  height: 26px;
  border-radius: 6px;
  background: rgba(223, 183, 108, 0.2);
  color: #dfb76c;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  flex-shrink: 0;
}

.ht-float-card .text-sub {
  display: block;
  font-size: 9.5px;
  font-weight: 600;
  color: #7dd3fc;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  line-height: 1.2;
}

.ht-float-card .text-title {
  font-family: var(--font-heading);
  font-size: 11.5px;
  font-weight: 700;
  color: #f7e1b5;
  margin: 0;
  line-height: 1.2;
}

/* =========================================================
   3. SECTION 01: POSITIONING (COMPACT 3-CARD MATRIX)
========================================================= */
.ht-positioning-section {
  padding: 34px 0 24px;
  background: var(--bg-page);
}

.positioning-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 18px;
}

.pos-card {
  background: #ffffff;
  border: 1px solid var(--border-light);
  border-radius: var(--radius-md);
  padding: 22px 20px;
  box-shadow: var(--shadow-sm);
  transition: var(--transition);
  position: relative;
  overflow: hidden;
}

.pos-card::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, #08261b 0%, #dfb76c 100%);
  opacity: 0.85;
}

.pos-card:hover {
  transform: translateY(-3px);
  box-shadow: var(--shadow-md);
  border-color: #dfb76c;
}

.pos-icon-wrap {
  width: 40px;
  height: 40px;
  border-radius: 10px;
  background: #fbf8f2;
  border: 1px solid #ded6c5;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--forest-dark);
  font-size: 15px;
  margin-bottom: 12px;
}

.pos-icon-wrap i {
  color: var(--gold-dark);
}

.pos-card h3 {
  font-family: var(--font-heading);
  font-size: 18px;
  font-weight: 700;
  color: var(--forest-dark);
  margin: 0 0 6px;
  letter-spacing: -0.01em;
}

.pos-card p {
  font-family: var(--font-body);
  font-size: 13px;
  line-height: 1.55;
  color: var(--ink-secondary);
  margin: 0;
}

/* =========================================================
   4. SECTION 02: CURATION & SCREENING (4-STEP HORIZONTAL GRID)
========================================================= */
.ht-screening-section {
  padding: 24px 0 24px;
  background: var(--bg-page);
}

.screening-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  position: relative;
}

.screen-step-card {
  background: #ffffff;
  border: 1px solid var(--border-light);
  border-radius: var(--radius-md);
  padding: 20px 18px;
  box-shadow: var(--shadow-sm);
  transition: var(--transition);
  display: flex;
  flex-direction: column;
  position: relative;
}

.screen-step-card:hover {
  transform: translateY(-3px);
  box-shadow: var(--shadow-md);
  border-color: var(--forest-dark);
}

.step-badge-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 12px;
}

.step-num-circle {
  width: 30px;
  height: 30px;
  border-radius: 50%;
  background: #08261b;
  color: #dfb76c;
  font-size: 12.5px;
  font-weight: 800;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 3px 10px rgba(6, 31, 23, 0.2);
}

.step-icon-subtle {
  font-size: 15px;
  color: var(--gold-dark);
}

.screen-step-card h4 {
  font-family: var(--font-heading);
  font-size: 17px;
  font-weight: 700;
  color: var(--forest-dark);
  margin: 0 0 6px;
  letter-spacing: -0.01em;
}

.screen-step-card p {
  font-family: var(--font-body);
  font-size: 12.5px;
  line-height: 1.5;
  color: var(--ink-secondary);
  margin: 0;
}

/* =========================================================
   5. SECTION 03: CONFIDENTIALITY TIERS (5-CARD COMPACT GRID)
========================================================= */
.ht-confidentiality-section {
  padding: 24px 0 24px;
  background: var(--bg-page);
}

.confidentiality-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
}

.conf-level-card {
  background: #ffffff;
  border: 1px solid var(--border-light);
  border-radius: var(--radius-md);
  padding: 20px 18px;
  box-shadow: var(--shadow-sm);
  transition: var(--transition);
  position: relative;
}

.conf-level-card:hover {
  transform: translateY(-3px);
  box-shadow: var(--shadow-md);
  border-color: #dfb76c;
}

.level-tag-pill {
  display: inline-block;
  font-size: 10px;
  font-weight: 800;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  color: var(--gold-dark);
  margin-bottom: 6px;
}

.level-card-header {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 8px;
}

.level-icon-circle {
  width: 32px;
  height: 32px;
  border-radius: 8px;
  background: #fbf8f2;
  border: 1px solid #ded6c5;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--forest-dark);
  font-size: 13px;
  flex-shrink: 0;
}

.conf-level-card h3 {
  font-family: var(--font-heading);
  font-size: 17px;
  font-weight: 700;
  color: var(--forest-dark);
  margin: 0;
  letter-spacing: -0.01em;
}

.conf-level-card p {
  font-family: var(--font-body);
  font-size: 12.5px;
  line-height: 1.5;
  color: var(--ink-secondary);
  margin: 0;
}

/* Private Mandate Card - Highlighted Luxury Emerald */
.conf-level-card.private-mandate-card {
  grid-column: span 2;
  background: linear-gradient(135deg, #051610 0%, #0d2e23 50%, #164e3c 100%);
  border: 1.5px solid rgba(223, 183, 108, 0.4);
  color: #ffffff;
  box-shadow: 0 10px 28px rgba(6, 31, 23, 0.22);
}

.conf-level-card.private-mandate-card .level-tag-pill {
  color: #dfb76c;
}

.conf-level-card.private-mandate-card .level-icon-circle {
  background: rgba(223, 183, 108, 0.15);
  border-color: rgba(223, 183, 108, 0.35);
  color: #dfb76c;
}

.conf-level-card.private-mandate-card h3 {
  color: #ffffff;
}

.conf-level-card.private-mandate-card p {
  color: #c7d8d0;
}

/* =========================================================
   6. SECTION 04: VERIFICATION TIERS (3x2 COMPACT GRID)
========================================================= */
.ht-verification-section {
  padding: 24px 0 28px;
  background: var(--bg-page);
}

.verification-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
}

.verify-tier-card {
  background: #ffffff;
  border: 1px solid var(--border-light);
  border-radius: var(--radius-md);
  padding: 18px;
  box-shadow: var(--shadow-sm);
  transition: var(--transition);
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.verify-tier-card:hover {
  transform: translateY(-3px);
  box-shadow: var(--shadow-md);
  border-color: #dfb76c;
}

.tier-top-wrap {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  margin-bottom: 8px;
}

.tier-label {
  font-size: 10px;
  font-weight: 800;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  color: var(--gold-dark);
}

.tier-badge {
  padding: 3px 9px;
  border-radius: var(--radius-full);
  font-size: 10.5px;
  font-weight: 700;
  white-space: nowrap;
}

.tier-badge.pending { background: #fdf5e6; color: #a56a00; border: 1px solid #f2dfba; }
.tier-badge.success { background: #eaf8ef; color: #167746; border: 1px solid #c2ebd1; }
.tier-badge.advisor { background: #eaf4ff; color: #0b63ce; border: 1px solid #c6e0ff; }
.tier-badge.gold { background: #fdf3de; color: #8f6e33; border: 1px solid #ebd4a5; }

.verify-tier-card h3 {
  font-family: var(--font-heading);
  font-size: 16.5px;
  font-weight: 700;
  color: var(--forest-dark);
  margin: 0 0 4px;
  letter-spacing: -0.01em;
}

.verify-tier-card p {
  font-family: var(--font-body);
  font-size: 12px;
  line-height: 1.5;
  color: var(--ink-secondary);
  margin: 0;
}

/* Tier 5 Insight Verified Highlight */
.verify-tier-card.featured-tier {
  background: linear-gradient(135deg, #051610 0%, #0d2e23 60%, #164e3c 100%);
  border: 1.5px solid rgba(223, 183, 108, 0.45);
  box-shadow: 0 10px 28px rgba(6, 31, 23, 0.22);
}

.verify-tier-card.featured-tier .tier-label {
  color: #dfb76c;
}

.verify-tier-card.featured-tier .tier-badge {
  background: linear-gradient(135deg, #c5a365 0%, #dfb76c 100%);
  color: #051610;
  border: none;
  font-weight: 800;
}

.verify-tier-card.featured-tier h3 {
  color: #ffffff;
}

.verify-tier-card.featured-tier p {
  color: #c7d8d0;
}

/* =========================================================
   7. BOTTOM ADVISOR CTA SECTION (COMPACT & LUXURY)
========================================================= */
.how-bottom-section {
  padding: 10px 0 45px;
  background: var(--bg-page);
  overflow: hidden;
}

.advisor-bottom-box {
  position: relative;
  background: linear-gradient(135deg, #051610 0%, #0d2e23 50%, #164e3c 100%);
  border: 1.5px solid rgba(223, 183, 108, 0.35);
  border-radius: var(--radius-lg);
  padding: 30px 38px 24px;
  color: #ffffff;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 28px;
  box-shadow: 0 14px 40px rgba(6, 31, 23, 0.25);
  overflow: hidden;
}

.advisor-bottom-box::before {
  content: "";
  position: absolute;
  inset: 0;
  background-image: 
    radial-gradient(rgba(226, 200, 139, 0.08) 1px, transparent 1px),
    linear-gradient(rgba(255, 255, 255, 0.015) 1px, transparent 1px);
  background-size: 24px 24px;
  pointer-events: none;
  opacity: 0.8;
}

.bottom-content-left {
  position: relative;
  z-index: 2;
}

.bottom-mini-tag {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: 10.5px;
  font-weight: 800;
  letter-spacing: 2px;
  text-transform: uppercase;
  color: #dfb76c;
  margin-bottom: 6px;
}

.advisor-bottom-box h2 {
  font-family: var(--font-heading);
  font-size: 26px;
  line-height: 1.2;
  font-weight: 700;
  color: #ffffff;
  margin: 0 0 6px;
  letter-spacing: -0.015em;
}

.advisor-bottom-box p {
  font-family: var(--font-body);
  font-size: 13.5px;
  line-height: 1.55;
  color: #c7d8d0;
  max-width: 580px;
  margin: 0;
}

.bottom-actions-right {
  display: flex;
  align-items: center;
  gap: 12px;
  position: relative;
  z-index: 2;
  flex-shrink: 0;
}

.btn-cta-primary {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 11px 24px;
  border-radius: var(--radius-full);
  background: linear-gradient(135deg, #c5a365 0%, #dfb76c 100%);
  color: #051610;
  border: 1px solid rgba(255, 255, 255, 0.4);
  font-size: 13px;
  font-weight: 800;
  text-decoration: none;
  transition: var(--transition);
  box-shadow: 0 6px 18px rgba(223, 183, 108, 0.35);
  white-space: nowrap;
}

.btn-cta-primary:hover {
  transform: translateY(-2px);
  background: linear-gradient(135deg, #dfb76c 0%, #f7e1b5 100%);
  box-shadow: 0 10px 22px rgba(223, 183, 108, 0.5);
  color: #051610;
}

.btn-cta-outline {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 11px 22px;
  border-radius: var(--radius-full);
  background: rgba(255, 255, 255, 0.08);
  color: #ffffff;
  border: 1.5px solid rgba(223, 183, 108, 0.45);
  font-size: 13px;
  font-weight: 800;
  text-decoration: none;
  transition: var(--transition);
  backdrop-filter: blur(6px);
  white-space: nowrap;
}

.btn-cta-outline:hover {
  background: rgba(255, 255, 255, 0.16);
  border-color: #dfb76c;
  transform: translateY(-2px);
  color: #ffffff;
}

/* =========================================================
   8. RESPONSIVE BREAKPOINTS
========================================================= */
@media (max-width: 991px) {
  .ht-hero-wrapper {
    grid-template-columns: 1fr;
    gap: 24px;
  }
  .ht-hero-right {
    justify-content: flex-start;
  }
  .ht-hero-image-wrap {
    max-width: 100%;
  }
  .ht-trust-features {
    grid-template-columns: 1fr;
  }
  .positioning-grid,
  .screening-grid,
  .confidentiality-grid,
  .verification-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  .conf-level-card.private-mandate-card {
    grid-column: span 2;
  }
  .advisor-bottom-box {
    flex-direction: column;
    align-items: flex-start;
    padding: 28px 24px;
  }
  .bottom-actions-right {
    width: 100%;
    flex-direction: column;
    gap: 10px;
  }
  .btn-cta-primary,
  .btn-cta-outline {
    width: 100%;
    justify-content: center;
  }
}

@media (max-width: 768px) {
  .ht-hero-section {
    padding: 75px 0 32px;
  }
  .ht-hero-title {
    font-size: clamp(1.5rem, 5vw, 2.05rem) !important;
  }
  .section-main-title {
    font-size: clamp(1.5rem, 5vw, 2.05rem) !important;
  }
}

@media (max-width: 600px) {
  .positioning-grid,
  .screening-grid,
  .confidentiality-grid,
  .verification-grid {
    grid-template-columns: 1fr;
  }
  .conf-level-card.private-mandate-card {
    grid-column: span 1;
  }
}
</style>
@endpush

@section('content')

<!-- =========================================================
     PAGE HERO BANNER (EXACT MATCH TO SCREENSHOT)
========================================================= -->
<section class="ht-hero-section">
    <div class="ht-hero-container">
        <div class="ht-hero-wrapper">
            
            <!-- Left Hero Content -->
            <div class="ht-hero-left">
                <div class="ht-hero-tags">
                    <span><i class="fa-solid fa-gem"></i> High Signal &amp; Curated</span>
                    <span><i class="fa-solid fa-lock"></i> 5-Tier Confidentiality</span>
                    <span><i class="fa-solid fa-shield-halved"></i> Institutional Due Diligence</span>
                </div>

                <h1 class="ht-hero-title">
                    How The Marketplace <span>Protects Your Transaction.</span>
                </h1>

                <div class="hero-gold-line"></div>

                <p class="ht-hero-desc">
                    One transparent blueprint explaining how the exchange protects your transaction: why it is not an open listing portal, how opportunities are screened, and what each verification &amp; confidentiality tier guarantees.
                </p>

                <div class="ht-hero-buttons">
                    <a href="{{ Route::has('frontend.property.marketplace') ? route('frontend.property.marketplace') : '#curatedOpportunitiesSection' }}" class="btn-hero-primary">
                        <span>Explore Opportunities</span>
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </a>
                    <a href="{{ Route::has('frontend.property.list-opportunity') ? route('frontend.property.list-opportunity') : '#list-opportunity' }}" class="btn-hero-outline">
                        <span>List an Opportunity</span>
                        <i class="fa-solid fa-plus"></i>
                    </a>
                    <a href="{{ Route::has('register-interest') ? route('register-interest') : '#register-interest' }}" class="btn-hero-outline">
                        <span>Register Mandate</span>
                        <i class="fa-solid fa-user-check"></i>
                    </a>
                </div>

                <!-- Feature Trust Bar (Screenshot Match) -->
                <div class="ht-trust-features">
                    <div class="trust-feature-item">
                        <i class="fa-solid fa-shield-halved"></i>
                        <div>
                            <h5>Government Guidance</h5>
                            <span>Research Based</span>
                        </div>
                    </div>
                    <div class="trust-feature-item">
                        <i class="fa-solid fa-chart-line"></i>
                        <div>
                            <h5>Capex &amp; Audit</h5>
                            <span>Eligibility Checked</span>
                        </div>
                    </div>
                    <div class="trust-feature-item">
                        <i class="fa-solid fa-file-shield"></i>
                        <div>
                            <h5>Document Checklist</h5>
                            <span>Pre-Filing Verification</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Hero Visual Card (Screenshot Match) -->
            <div class="ht-hero-right">
                <div class="ht-hero-image-wrap">
                    <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=740&q=80" alt="Hospitality Resort Investment">
                    
                    <div class="ht-float-card top">
                        <div class="icon">
                            <i class="fa-solid fa-coins"></i>
                        </div>
                        <div>
                            <span class="text-sub">Verified Assets</span>
                            <h4 class="text-title">15%–20% Direct Sanction</h4>
                        </div>
                    </div>

                    <div class="ht-float-card bottom">
                        <div class="icon">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                        <div>
                            <span class="text-sub">365-Day Window</span>
                            <h4 class="text-title">Post Commercial Bill</h4>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- =========================================================
     01 · POSITIONING: WHY THIS IS NOT A LISTING PORTAL
========================================================= -->
<section class="ht-positioning-section">
    <div class="container">
        <div class="section-header-wrap">
            <div class="section-tag">01 · POSITIONING</div>
            <h2 class="section-main-title">Why This Is Not A Listing Portal</h2>
            <p class="section-subtitle">Classified portals reward volume. We reward signal and verified fit.</p>
        </div>

        <div class="positioning-grid">
            <div class="pos-card">
                <div class="pos-icon-wrap">
                    <i class="fa-solid fa-filter"></i>
                </div>
                <h3>Signal Over Volume</h3>
                <p>Every hospitality asset undergoes rigorous screening prior to display. We prioritize verified transaction readiness over bloated listings.</p>
            </div>

            <div class="pos-card">
                <div class="pos-icon-wrap">
                    <i class="fa-solid fa-handshake-angle"></i>
                </div>
                <h3>Introductions on Fit</h3>
                <p>Introductions occur strictly when strategic alignment, financial capability, and operational intent match — not on random clicks.</p>
            </div>

            <div class="pos-card">
                <div class="pos-icon-wrap">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
                <h3>Confidentiality First</h3>
                <p>Sensitive commercial metrics, identities, and financial documentation are released only under screened, signed NDA protocols.</p>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     02 · CURATION: HOW OPPORTUNITIES ARE SCREENED
========================================================= -->
<section class="ht-screening-section">
    <div class="container">
        <div class="section-header-wrap">
            <div class="section-tag">02 · CURATION PROCESS</div>
            <h2 class="section-main-title">How Opportunities Are Screened</h2>
            <p class="section-subtitle">A structured four-step protocol ensuring high conviction for buyers, sellers, and operators.</p>
        </div>

        <div class="screening-grid">
            <!-- Step 1 -->
            <div class="screen-step-card">
                <div class="step-badge-top">
                    <div class="step-num-circle">1</div>
                    <i class="fa-solid fa-paper-plane step-icon-subtle"></i>
                </div>
                <h4>Request Access</h4>
                <p>Tap Request Access on any opportunity to submit your mandate, investment capacity, and timeline.</p>
            </div>

            <!-- Step 2 -->
            <div class="screen-step-card">
                <div class="step-badge-top">
                    <div class="step-num-circle">2</div>
                    <i class="fa-solid fa-user-check step-icon-subtle"></i>
                </div>
                <h4>Advisory Screening</h4>
                <p>Our desk verifies strategic fit, capital readiness, and operational track record before approving next steps.</p>
            </div>

            <!-- Step 3 -->
            <div class="screen-step-card">
                <div class="step-badge-top">
                    <div class="step-num-circle">3</div>
                    <i class="fa-solid fa-file-contract step-icon-subtle"></i>
                </div>
                <h4>Mutual NDA</h4>
                <p>Confidential data room access, exact locations, and audited financials are unlocked only post bilateral NDA.</p>
            </div>

            <!-- Step 4 -->
            <div class="screen-step-card">
                <div class="step-badge-top">
                    <div class="step-num-circle">4</div>
                    <i class="fa-solid fa-handshake step-icon-subtle"></i>
                </div>
                <h4>Curated Intro</h4>
                <p>Direct, advisor-supported introduction to decision-makers with comprehensive background documentation.</p>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     03 · CONFIDENTIALITY LEVELS
========================================================= -->
<section class="ht-confidentiality-section">
    <div class="container">
        <div class="section-header-wrap">
            <div class="section-tag">03 · CONFIDENTIALITY FRAMEWORK</div>
            <h2 class="section-main-title">Tiered Confidentiality Levels</h2>
            <p class="section-subtitle">Sensitive operational metrics and identities are shielded under multi-layered access permissions.</p>
        </div>

        <div class="confidentiality-grid">
            <!-- Level 1 -->
            <div class="conf-level-card">
                <div class="level-tag-pill">LEVEL 1</div>
                <div class="level-card-header">
                    <div class="level-icon-circle">
                        <i class="fa-solid fa-lock-open"></i>
                    </div>
                    <h3>Public Preview</h3>
                </div>
                <p>Asset type, broad region, segment, ticket band, deal model, and verification tier visible to all.</p>
            </div>

            <!-- Level 2 -->
            <div class="conf-level-card">
                <div class="level-tag-pill">LEVEL 2</div>
                <div class="level-card-header">
                    <div class="level-icon-circle">
                        <i class="fa-solid fa-id-card"></i>
                    </div>
                    <h3>Limited Details</h3>
                </div>
                <p>Operating profile and keys visible to registered users. Identity and exact location remain protected.</p>
            </div>

            <!-- Level 3 -->
            <div class="conf-level-card">
                <div class="level-tag-pill">LEVEL 3</div>
                <div class="level-card-header">
                    <div class="level-icon-circle">
                        <i class="fa-solid fa-file-signature"></i>
                    </div>
                    <h3>NDA Required</h3>
                </div>
                <p>Exact location, property photos, and financial summaries released only upon signed bilateral NDA.</p>
            </div>

            <!-- Level 4 -->
            <div class="conf-level-card">
                <div class="level-tag-pill">LEVEL 4</div>
                <div class="level-card-header">
                    <div class="level-icon-circle">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <h3>Advisor Screened</h3>
                </div>
                <p>Complete data room access granted only after advisory verification of funding capacity and fit.</p>
            </div>

            <!-- Level 5 (Featured Private Mandate) -->
            <div class="conf-level-card private-mandate-card">
                <div class="level-tag-pill">LEVEL 5 · EXCLUSIVE</div>
                <div class="level-card-header">
                    <div class="level-icon-circle">
                        <i class="fa-solid fa-crown"></i>
                    </div>
                    <h3>Private Mandate</h3>
                </div>
                <p>Strictly off-market transaction. The opportunity never appears in public search and is presented exclusively via private advisory matching.</p>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     04 · VERIFICATION TIERS
========================================================= -->
<section class="ht-verification-section">
    <div class="container">
        <div class="section-header-wrap">
            <div class="section-tag">04 · DUE DILIGENCE &amp; VERIFICATION</div>
            <h2 class="section-main-title">Opportunity Verification Levels</h2>
            <p class="section-subtitle">Clear confidence indicators detailing the depth of validation completed prior to access.</p>
        </div>

        <div class="verification-grid">
            <!-- Tier 0 -->
            <div class="verify-tier-card">
                <div class="tier-top-wrap">
                    <span class="tier-label">TIER 0</span>
                    <span class="tier-badge pending">Submitted</span>
                </div>
                <h3>Listed</h3>
                <p>Submitted directly by owner or broker. Pending initial document verification.</p>
            </div>

            <!-- Tier 1 -->
            <div class="verify-tier-card">
                <div class="tier-top-wrap">
                    <span class="tier-label">TIER 1</span>
                    <span class="tier-badge success">Verified</span>
                </div>
                <h3>Documentation Checked</h3>
                <p>Key title deeds, municipal approvals, and primary project documentation reviewed.</p>
            </div>

            <!-- Tier 2 -->
            <div class="verify-tier-card">
                <div class="tier-top-wrap">
                    <span class="tier-label">TIER 2</span>
                    <span class="tier-badge success">Reviewed</span>
                </div>
                <h3>Business Review</h3>
                <p>Operating statements, RevPAR metrics, P&amp;L overviews, and hospitality profile vetted.</p>
            </div>

            <!-- Tier 3 -->
            <div class="verify-tier-card">
                <div class="tier-top-wrap">
                    <span class="tier-label">TIER 3</span>
                    <span class="tier-badge advisor">Approved</span>
                </div>
                <h3>Advisor Validated</h3>
                <p>In-depth discussion completed with our advisory desk regarding deal feasibility.</p>
            </div>

            <!-- Tier 4 -->
            <div class="verify-tier-card">
                <div class="tier-top-wrap">
                    <span class="tier-label">TIER 4</span>
                    <span class="tier-badge gold">Site Inspected</span>
                </div>
                <h3>Site Validation</h3>
                <p>Physical site inspection or verified technical survey completed by trusted associates.</p>
            </div>

            <!-- Tier 5 -->
            <div class="verify-tier-card featured-tier">
                <div class="tier-top-wrap">
                    <span class="tier-label">TIER 5 · HIGHEST CONFIDENCE</span>
                    <span class="tier-badge gold"><i class="fa-solid fa-award"></i> Insight Verified</span>
                </div>
                <h3>Insight Verified</h3>
                <p>Highest level of institutional confidence. Comprehensive legal, financial, and physical validation completed.</p>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     BOTTOM ADVISOR CTA SECTION
========================================================= -->
<section class="how-bottom-section">
    <div class="container">
        <div class="advisor-bottom-box">
            <div class="bottom-content-left">
                <div class="bottom-mini-tag">
                    <i class="fa-solid fa-shield-halved"></i>
                    TRUSTED HOSPITALITY INTRODUCTIONS
                </div>
                <h2>Ready to Explore Opportunities?</h2>
                <p>Every introduction is made on verified fit, financial readiness, and strict confidentiality — not on clicks.</p>
            </div>

            <div class="bottom-actions-right">
                <a href="{{ route('frontend.property.marketplace') ?? '#' }}" class="btn-cta-primary">
                    <span>Explore Opportunities</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

                <a href="{{ route('register-interest') ?? '#' }}" class="btn-cta-outline">
                    <span>Register Mandate</span>
                    <i class="fa-solid fa-user-check"></i>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
