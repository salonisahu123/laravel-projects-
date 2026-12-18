@extends('frontend.layouts.app')

@section('title', 'Expert Review & Hotel Brand Advisory - CA Harsh Kabra | For The Hotelier')

@section('content')

<!-- Google Fonts & Font Awesome Icons -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,600;1,700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

<style>
/* =========================================================
   1. UNIFIED LUXURY TYPOGRAPHY & DESIGN SYSTEM
========================================================= */
:root {
  --font-heading: 'Cormorant Garamond', Georgia, serif;
  --font-body: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;

  --forest-dark: #061e14;
  --forest: #0b3d2e;
  --forest-light: #155e46;
  --forest-pale: #eaf3ec;
  --forest-soft: #f2f7f4;
  --gold-dark: #8a5b12;
  --gold: #d4af37;
  --gold-light: #f5d88a;
  --gold-pale: #fcf6ea;
  --gold-border: #e8d7ae;
  --ink: #14281f;
  --ink-soft: #4a5c53;
  --ink-faint: #7a8c83;
  --bg-page: #faf8f3;
  --card-bg: #ffffff;
  --border-light: #e6dfd1;
  --radius-sm: 8px;
  --radius-md: 14px;
  --radius-lg: 24px;
  --shadow-luxury: 0 20px 50px rgba(6, 30, 20, 0.08);
  --transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
}

*, *::before, *::after {
  box-sizing: border-box;
}

html {
  overflow-x: hidden !important;
  scrollbar-gutter: stable;
  max-width: 100%;
}

body {
  font-family: var(--font-body);
  background-color: var(--bg-page);
  color: var(--ink);
  overflow-x: hidden !important;
  max-width: 100vw;
  line-height: 1.6;
  margin: 0;
  padding: 0;
  -webkit-font-smoothing: antialiased;
}

a {
  text-decoration: none;
  color: inherit;
}

.container {
  width: min(1380px, 92%);
  margin: 0 auto;
  position: relative;
  box-sizing: border-box;
}

/* =========================================================
   2. HERO ROOT: FULL-BLEED LUXURY BANNER (EXTENDING BEHIND HEADER)
========================================================= */
.brand-hero-root {
  position: relative;
  width: 100%;
  max-width: 100%;
  padding-top: 82px; /* Header clearance offset */
  background: #061912;
  overflow: hidden;
  isolation: isolate;
  border-bottom: 1px solid rgba(212, 175, 55, 0.25);
}

.brand-hero-bg {
  position: absolute;
  inset: 0;
  background: 
    radial-gradient(circle at 15% 20%, rgba(33, 72, 45, 0.6) 0%, transparent 45%),
    radial-gradient(circle at 85% 80%, rgba(61, 67, 22, 0.45) 0%, transparent 40%),
    linear-gradient(125deg, rgba(6, 24, 18, 0.96) 0%, rgba(10, 42, 30, 0.90) 55%, rgba(6, 22, 15, 0.97) 100%),
    url("https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=2200&q=80") center center/cover no-repeat;
  z-index: -3;
  animation: heroZoom 25s ease-in-out infinite alternate;
}

@keyframes heroZoom {
  from { transform: scale(1); }
  to { transform: scale(1.06); }
}

.brand-hero-bg::before {
  content: "";
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(255, 255, 255, 0.028) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255, 255, 255, 0.028) 1px, transparent 1px);
  background-size: 60px 60px;
  pointer-events: none;
}

.hero-glow-1 {
  position: absolute;
  width: 380px;
  height: 380px;
  left: -120px;
  top: 10%;
  background: #155e46;
  filter: blur(120px);
  opacity: 0.28;
  border-radius: 50%;
  pointer-events: none;
  z-index: -2;
}

.hero-glow-2 {
  position: absolute;
  width: 320px;
  height: 320px;
  right: -80px;
  bottom: 0%;
  background: #d4af37;
  filter: blur(120px);
  opacity: 0.22;
  border-radius: 50%;
  pointer-events: none;
  z-index: -2;
}

/* Hero Content Area */
.brand-hero-content {
  padding: 30px 0 38px 0;
  width: 100%;
}

.brand-hero-wrapper {
  display: grid;
  grid-template-columns: 1.15fr 0.85fr;
  gap: 40px;
  align-items: center;
}

/* Left Hero Typography */
.brand-hero-left {
  display: flex;
  flex-direction: column;
  gap: 16px;
  z-index: 2;
}

.hero-badge-pill {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(212, 175, 55, 0.14);
  border: 1px solid rgba(212, 175, 55, 0.35);
  padding: 6px 16px;
  border-radius: 30px;
  color: var(--gold-light);
  font-family: var(--font-body);
  font-size: 11.5px;
  font-weight: 700;
  letter-spacing: 1.2px;
  text-transform: uppercase;
  width: fit-content;
  backdrop-filter: blur(10px);
}

.hero-badge-pill i {
  color: var(--gold);
  font-size: 12px;
}

.brand-hero-left h1 {
  font-family: var(--font-heading);
  font-size: clamp(1.85rem, 3.2vw, 2.65rem);
  font-weight: 700;
  color: #ffffff;
  line-height: 1.2;
  margin: 0;
  letter-spacing: -0.01em;
}

.brand-hero-left h1 span.gold-gradient-text {
  background: linear-gradient(135deg, #ffffff 30%, #f6dc97 70%, #d4af37 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  display: inline;
}

.hero-gold-line {
  width: 80px;
  height: 3px;
  background: linear-gradient(90deg, #d4af37, rgba(212, 175, 55, 0.15));
  border-radius: 2px;
  margin-top: -4px;
}

.brand-hero-left p {
  color: rgba(255, 255, 255, 0.88);
  font-family: var(--font-body);
  font-size: 0.95rem;
  line-height: 1.65;
  margin: 0;
  max-width: 620px;
}

/* Hero Action Buttons */
.hero-action-buttons {
  display: flex;
  align-items: center;
  gap: 14px;
  margin-top: 6px;
  flex-wrap: wrap;
}

.btn-hero-primary,
.btn-hero-outline {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  padding: 12px 24px;
  border-radius: 50px;
  font-family: var(--font-body);
  font-size: 13.5px;
  font-weight: 700;
  text-decoration: none;
  box-sizing: border-box;
  line-height: 1;
  cursor: pointer;
  transition: var(--transition);
  white-space: nowrap;
}

.btn-hero-primary {
  background: linear-gradient(135deg, #f6dc97 0%, #ddb04d 45%, #c98b28 100%);
  color: #122319 !important;
  border: 1.5px solid transparent;
  box-shadow: 0 8px 22px rgba(201, 139, 40, 0.38);
  overflow: hidden;
}

.btn-hero-primary i {
  transition: transform 0.25s ease;
}

.btn-hero-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 28px rgba(201, 139, 40, 0.52);
  color: #061912 !important;
}

.btn-hero-primary:hover i {
  transform: translateX(4px);
}

.btn-hero-outline {
  background: rgba(255, 255, 255, 0.08);
  border: 1.5px solid rgba(255, 255, 255, 0.28);
  color: #ffffff !important;
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
}

.btn-hero-outline i {
  color: var(--gold-light);
  transition: var(--transition);
}

.btn-hero-outline:hover {
  background: #ffffff;
  border-color: #ffffff;
  color: #061912 !important;
  transform: translateY(-2px);
  box-shadow: 0 8px 22px rgba(0, 0, 0, 0.25);
}

.btn-hero-outline:hover i {
  color: #061912;
}

/* 3 Key Feature Boxes */
.hero-features-row {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 12px;
  max-width: 640px;
}

.feature-mini-card {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 14px;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 12px;
  backdrop-filter: blur(10px);
  transition: var(--transition);
}

.feature-mini-card:hover {
  background: rgba(255, 255, 255, 0.09);
  transform: translateY(-2px);
  border-color: rgba(212, 175, 55, 0.35);
}

.feature-mini-card .feat-icon {
  width: 34px;
  height: 34px;
  border-radius: 8px;
  background: linear-gradient(135deg, #d4af37, #8f6d2b);
  color: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 14px;
  flex-shrink: 0;
}

.feature-mini-card h5 {
  color: #ffffff;
  font-family: var(--font-body);
  font-size: 12.5px;
  font-weight: 700;
  margin: 0 0 2px 0;
}

.feature-mini-card p {
  color: rgba(255, 255, 255, 0.72);
  font-family: var(--font-body);
  font-size: 11px;
  margin: 0;
  line-height: 1.3;
}

/* Right Hero Media */
.brand-hero-right {
  position: relative;
  display: flex;
  justify-content: center;
  align-items: center;
}

.hero-image-frame {
  position: relative;
  width: 100%;
  max-width: 460px;
  height: 320px;
  border-radius: 20px;
  overflow: hidden;
  border: 2px solid rgba(212, 175, 55, 0.35);
  box-shadow: 0 25px 60px rgba(0, 0, 0, 0.5);
}

.hero-image-frame img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 1.2s cubic-bezier(0.25, 0.8, 0.25, 1);
}

.hero-image-frame:hover img {
  transform: scale(1.05);
}

.hero-image-frame::after {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(to top, rgba(6, 24, 18, 0.7) 0%, transparent 60%);
  pointer-events: none;
}

.floating-stat-badge {
  position: absolute;
  padding: 12px 16px;
  background: rgba(11, 61, 46, 0.88);
  border: 1px solid rgba(212, 175, 55, 0.45);
  border-radius: 14px;
  backdrop-filter: blur(14px);
  display: flex;
  align-items: center;
  gap: 12px;
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
  z-index: 4;
}

.floating-stat-badge.pos-top-left {
  top: 14px;
  left: -20px;
}

.floating-stat-badge.pos-bottom-right {
  bottom: 14px;
  right: -20px;
}

.floating-stat-badge .badge-icon {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background: linear-gradient(135deg, #d4af37, #8f6d2b);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #ffffff;
  font-size: 15px;
}

.floating-stat-badge h4 {
  color: #ffffff;
  font-size: 14px;
  font-weight: 800;
  margin: 0;
  font-family: var(--font-heading);
}

.floating-stat-badge p {
  color: var(--gold-light);
  font-family: var(--font-body);
  font-size: 10.5px;
  font-weight: 700;
  margin: 0;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

/* =========================================================
   3. STICKY BRAND NAVIGATION TABS (BELOW HERO BANNER)
========================================================= */
.brand-nav-wrap {
  position: sticky;
  top: 80px;
  z-index: 990;
  background: rgba(6, 28, 20, 0.98);
  backdrop-filter: blur(14px);
  -webkit-backdrop-filter: blur(14px);
  border-top: 1px solid rgba(212, 175, 55, 0.25);
  border-bottom: 1.5px solid rgba(212, 175, 55, 0.35);
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.35);
  padding: 10px 0;
  width: 100%;
}

.brand-nav {
  display: flex;
  gap: 8px;
  overflow-x: auto;
  padding: 2px 0;
  scrollbar-width: none;
  align-items: center;
  scroll-behavior: smooth;
}

.brand-nav::-webkit-scrollbar {
  display: none;
}

.brand-nav-item {
  padding: 8px 18px;
  border-radius: 30px;
  font-family: var(--font-body);
  font-size: 12.5px;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.85);
  text-decoration: none;
  white-space: nowrap;
  display: inline-flex;
  align-items: center;
  gap: 7px;
  transition: var(--transition);
  border: 1px solid transparent;
}

.brand-nav-item i {
  font-size: 13px;
  color: var(--gold-light);
  transition: var(--transition);
}

.brand-nav-item:hover {
  background: rgba(212, 175, 55, 0.16);
  border-color: rgba(212, 175, 55, 0.35);
  color: #ffffff;
}

.brand-nav-item.active {
  background: linear-gradient(135deg, #d4af37, #b88d22);
  color: #061912;
  font-weight: 700;
  border-color: #d4af37;
  box-shadow: 0 4px 14px rgba(212, 175, 55, 0.35);
}

.brand-nav-item.active i {
  color: #061912;
}

/* =========================================================
   4. EXPERT REVIEW SECTION
========================================================= */
.expert-review-section {
  position: relative;
  padding: 60px 0 90px;
  background: #f8f5ef;
  overflow: hidden;
}

.expert-review-section::before {
  content: "";
  position: absolute;
  top: -180px;
  right: -180px;
  width: 480px;
  height: 480px;
  border-radius: 50%;
  background: rgba(15, 79, 60, 0.04);
  pointer-events: none;
}

.expert-review-section::after {
  content: "";
  position: absolute;
  left: -150px;
  bottom: -150px;
  width: 420px;
  height: 420px;
  border-radius: 50%;
  background: rgba(193, 152, 52, 0.06);
  pointer-events: none;
}

/* Section Header */
.expert-header {
  max-width: 920px;
  margin: 0 auto 50px;
  text-align: center;
  position: relative;
  z-index: 2;
}

.expert-tag {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 6px 18px;
  border-radius: 40px;
  background: rgba(15, 79, 60, 0.12);
  color: var(--forest);
  border: 1px solid rgba(15, 79, 60, 0.25);
  font-size: 12px;
  font-weight: 800;
  letter-spacing: 2px;
  text-transform: uppercase;
}

.expert-header h2 {
  font-family: var(--font-heading);
  margin: 18px 0 14px;
  font-size: clamp(2rem, 3.4vw, 2.85rem);
  line-height: 1.2;
  color: var(--forest-dark);
  font-weight: 700;
}

.expert-header h2 span {
  color: var(--gold-dark);
}

.expert-header p {
  max-width: 880px;
  margin: auto;
  font-size: 16px;
  color: var(--ink-soft);
  line-height: 1.75;
}

/* 3 Core Services Grid */
.expert-services {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 28px;
  margin-bottom: 60px;
}

.expert-card {
  position: relative;
  background: #ffffff;
  padding: 34px 30px;
  border-radius: var(--radius-md);
  border: 1px solid var(--border-light);
  box-shadow: 0 12px 35px rgba(0, 0, 0, 0.04);
  transition: var(--transition);
  overflow: hidden;
  display: flex;
  flex-direction: column;
}

.expert-card::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 5px;
  background: linear-gradient(90deg, var(--forest), var(--gold));
  transition: var(--transition);
}

.expert-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 22px 55px rgba(0, 0, 0, 0.1);
  border-color: var(--gold-border);
}

.expert-icon {
  width: 64px;
  height: 64px;
  border-radius: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, var(--forest), var(--forest-light));
  color: #ffffff;
  font-size: 24px;
  margin-bottom: 20px;
  box-shadow: 0 8px 20px rgba(11, 61, 46, 0.2);
  transition: var(--transition);
}

.expert-card:hover .expert-icon {
  background: linear-gradient(135deg, var(--gold-dark), var(--gold));
  color: #061912;
}

.expert-card h3 {
  margin: 0 0 12px;
  font-family: var(--font-heading);
  font-size: 1.45rem;
  color: var(--forest-dark);
  font-weight: 700;
}

.expert-card p {
  margin: 0;
  color: var(--ink-soft);
  font-size: 13.5px;
  line-height: 1.65;
}

/* =========================================================
   5. PRINCIPAL PROFILE & STATS CONTACT CARD
========================================================= */
.expert-contact-card {
  position: relative;
  max-width: 1040px;
  margin: 0 auto 60px;
  padding: 50px 48px;
  background: #ffffff;
  border-radius: var(--radius-lg);
  border: 1px solid var(--border-light);
  box-shadow: 0 25px 65px rgba(0, 0, 0, 0.07);
  text-align: center;
  overflow: hidden;
}

.expert-contact-card::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 6px;
  background: linear-gradient(90deg, var(--forest), var(--gold), var(--forest));
}

.contact-tag {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 6px 18px;
  border-radius: 40px;
  background: rgba(15, 79, 60, 0.1);
  color: var(--forest);
  border: 1px solid rgba(15, 79, 60, 0.2);
  font-size: 11.5px;
  font-weight: 800;
  letter-spacing: 2px;
  text-transform: uppercase;
}

.expert-contact-card h2 {
  font-family: var(--font-heading);
  margin: 18px 0 10px;
  font-size: clamp(2rem, 3.2vw, 2.65rem);
  color: var(--forest-dark);
  font-weight: 700;
}

.contact-subtitle {
  max-width: 780px;
  margin: 0 auto 35px;
  color: var(--ink-soft);
  font-size: 15px;
  line-height: 1.7;
  font-weight: 500;
}

.contact-subtitle strong {
  color: var(--forest-dark);
}

/* Stats 3-Col */
.contact-stats {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
  margin-bottom: 35px;
}

.contact-stat {
  background: #fdfbf7;
  border: 1px solid var(--border-light);
  border-radius: 16px;
  padding: 22px 18px;
  transition: var(--transition);
}

.contact-stat:hover {
  transform: translateY(-4px);
  box-shadow: 0 14px 35px rgba(0, 0, 0, 0.06);
  border-color: var(--gold-border);
}

.contact-stat strong {
  display: block;
  font-family: var(--font-heading);
  font-size: 2.6rem;
  color: var(--forest);
  font-weight: 700;
  line-height: 1;
  margin-bottom: 6px;
}

.contact-stat span {
  font-family: var(--font-body);
  color: var(--ink-soft);
  font-size: 13.5px;
  font-weight: 600;
}

/* Channel Action Buttons */
.contact-buttons {
  display: flex;
  justify-content: center;
  gap: 14px;
  flex-wrap: wrap;
  margin-bottom: 35px;
}

.contact-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  min-width: 190px;
  height: 52px;
  padding: 0 24px;
  background: linear-gradient(135deg, var(--forest), var(--forest-light));
  color: #ffffff !important;
  text-decoration: none;
  border-radius: 50px;
  font-family: var(--font-body);
  font-size: 14px;
  font-weight: 700;
  transition: var(--transition);
  box-shadow: 0 8px 22px rgba(11, 61, 46, 0.2);
}

.contact-btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 14px 30px rgba(11, 61, 46, 0.32);
  color: #ffffff !important;
}

.contact-btn.gold-btn {
  background: linear-gradient(135deg, #f6dc97 0%, #ddb04d 45%, #c98b28 100%);
  color: #122319 !important;
  box-shadow: 0 8px 22px rgba(201, 139, 40, 0.3);
}

.contact-btn.gold-btn:hover {
  color: #061912 !important;
  box-shadow: 0 14px 30px rgba(201, 139, 40, 0.45);
}

.contact-btn.outline-btn {
  background: #ffffff;
  border: 1.5px solid var(--border-light);
  color: var(--forest-dark) !important;
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.03);
}

.contact-btn.outline-btn:hover {
  border-color: var(--forest);
  background: #fafcfb;
  color: var(--forest) !important;
}

/* Notice Box */
.expert-note {
  display: flex;
  align-items: flex-start;
  gap: 14px;
  padding: 18px 22px;
  background: #fdfbf7;
  border: 1px solid #e7dcc7;
  border-left: 5px solid var(--gold);
  border-radius: 12px;
  text-align: left;
}

.expert-note i {
  color: var(--gold-dark);
  font-size: 20px;
  margin-top: 2px;
  flex-shrink: 0;
}

.expert-note p {
  margin: 0;
  color: var(--ink-soft);
  font-size: 13px;
  line-height: 1.65;
}

/* =========================================================
   6. DELIVERABLES & CONSULTATION SCOPE GRID
========================================================= */
.scope-section {
  padding: 60px 0;
  background: #ffffff;
  border-top: 1px solid var(--border-light);
  border-bottom: 1px solid var(--border-light);
}

.scope-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 22px;
}

.scope-card {
  background: #fdfbf7;
  border-radius: var(--radius-md);
  padding: 24px 20px;
  border: 1px solid var(--border-light);
  transition: var(--transition);
}

.scope-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 14px 35px rgba(0, 0, 0, 0.06);
  border-color: var(--gold-border);
}

.scope-num {
  font-family: var(--font-heading);
  font-size: 1.8rem;
  font-weight: 700;
  color: var(--gold-dark);
  margin-bottom: 8px;
  line-height: 1;
}

.scope-card h4 {
  font-family: var(--font-heading);
  font-size: 1.25rem;
  color: var(--forest-dark);
  margin: 0 0 8px;
  font-weight: 700;
}

.scope-card p {
  font-size: 12.8px;
  color: var(--ink-soft);
  line-height: 1.55;
  margin: 0;
}

/* =========================================================
   7. ADVISORY CTA BANNER
========================================================= */
.advisory-cta-section {
  padding: 70px 0;
  background: radial-gradient(circle at 10% 20%, rgba(21, 94, 70, 0.95), rgba(6, 30, 20, 0.98)),
              url("https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=2000&q=80") center/cover;
  position: relative;
  overflow: hidden;
  color: #ffffff;
  border-top: 1px solid rgba(212, 175, 55, 0.3);
}

.cta-box {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 40px;
  flex-wrap: wrap;
}

.cta-content {
  max-width: 720px;
}

.cta-tag {
  display: inline-block;
  text-transform: uppercase;
  letter-spacing: 2px;
  font-size: 11px;
  font-weight: 700;
  color: var(--gold-light);
  margin-bottom: 10px;
}

.cta-content h3 {
  font-family: var(--font-heading);
  font-size: clamp(1.8rem, 2.8vw, 2.35rem);
  font-weight: 600;
  margin: 0 0 12px;
  line-height: 1.2;
  color: #ffffff;
}

.cta-content p {
  font-size: 14.5px;
  color: rgba(255, 255, 255, 0.82);
  margin: 0;
  line-height: 1.6;
}

.cta-buttons {
  display: flex;
  align-items: center;
  gap: 14px;
  flex-wrap: wrap;
}

/* =========================================================
   8. RESPONSIVE OPTIMIZATIONS
========================================================= */
@media (max-width: 1200px) {
  .scope-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 1100px) {
  .brand-hero-wrapper {
    grid-template-columns: 1fr;
    text-align: center;
  }
  .hero-badge-pill, .hero-gold-line, .hero-action-buttons, .hero-features-row {
    justify-content: center;
    margin-left: auto;
    margin-right: auto;
  }
  .brand-hero-left p {
    margin-left: auto;
    margin-right: auto;
  }
  .floating-stat-badge.pos-top-left { left: 10px; }
  .floating-stat-badge.pos-bottom-right { right: 10px; }
}

@media (max-width: 991px) {
  .expert-services {
    grid-template-columns: 1fr;
  }
  .contact-stats {
    grid-template-columns: 1fr;
  }
  .expert-contact-card {
    padding: 36px 26px;
  }
}

@media (max-width: 768px) {
  .brand-hero-root {
    padding-top: 82px;
  }
  .brand-nav-wrap {
    top: 80px;
  }
  .brand-hero-left h1 {
    font-size: 1.75rem !important;
  }
  .brand-hero-left p {
    font-size: 0.9rem !important;
  }
  .expert-header h2 {
    font-size: 1.65rem !important;
  }
  .hero-features-row {
    grid-template-columns: 1fr;
  }
  .hero-action-buttons {
    flex-direction: column;
    width: 100%;
    gap: 10px;
  }
  .btn-hero-primary,
  .btn-hero-outline {
    width: 100%;
    min-width: 100%;
  }
  .contact-buttons {
    flex-direction: column;
    width: 100%;
  }
  .contact-btn {
    width: 100%;
  }
  .scope-grid {
    grid-template-columns: 1fr;
  }
  .cta-box {
    flex-direction: column;
    text-align: center;
  }
  .cta-buttons {
    justify-content: center;
    width: 100%;
  }
}
</style>

<!-- =========================================================
     1. HERO ROOT: FULL-BLEED BANNER EXTENDING ALL THE WAY BEHIND HEADER
========================================================= -->
<div class="brand-hero-root">
  <div class="brand-hero-bg"></div>
  <div class="hero-glow-1"></div>
  <div class="hero-glow-2"></div>

  <section class="brand-hero-content">
    <div class="container">
      <div class="brand-hero-wrapper">
        
        <!-- Left Hero Content -->
        <div class="brand-hero-left">
          <div class="hero-badge-pill">
            <i class="fa-solid fa-user-check"></i> INDEPENDENT HOSPITALITY ADVISORY
          </div>

          <h1>
            Review My Brand / <span class="gold-gradient-text">Operator Tie-up</span>
          </h1>

          <div class="hero-gold-line"></div>

          <p>
            Before signing any LOI, franchise agreement, hotel management contract (HMA), lease, or revenue-share agreement, get an independent expert review to evaluate fee stacks, control rights, commercial liabilities, and long-term equity impact.
          </p>

          <div class="hero-action-buttons">
            <a href="#expertProfile" class="btn-hero-primary">
              <i class="fa-solid fa-calendar-check"></i> Book Consultation
            </a>
            <a href="{{ Route::has('brand.clauses-red-flags') ? route('brand.clauses-red-flags') : '#clauses-red-flags' }}" class="btn-hero-outline">
              <i class="fa-solid fa-triangle-exclamation"></i> Check Red Flags
            </a>
          </div>

          <!-- 3 Mini Feature Cards -->
          <div class="hero-features-row">
            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-shield-halved"></i></div>
              <div>
                <h5>Fit Validation</h5>
                <p>Objective alignment</p>
              </div>
            </div>

            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-file-signature"></i></div>
              <div>
                <h5>Terms Audit</h5>
                <p>Total fee stacks</p>
              </div>
            </div>

            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-handshake"></i></div>
              <div>
                <h5>Negotiation</h5>
                <p>Protect owner rights</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Side Image Showcase -->
        <div class="brand-hero-right">
          <div class="hero-image-frame">
            <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=900&q=80" alt="Hospitality Asset Advisory">
            
            <div class="floating-stat-badge pos-top-left">
              <div class="badge-icon"><i class="fa-solid fa-briefcase"></i></div>
              <div>
                <h4>500+ Projects</h4>
                <p>Hospitality Audits</p>
              </div>
            </div>

            <div class="floating-stat-badge pos-bottom-right">
              <div class="badge-icon"><i class="fa-solid fa-scale-balanced"></i></div>
              <div>
                <h4>100% Unbiased</h4>
                <p>Pure Owner Defense</p>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

</div> <!-- End .brand-hero-root -->

<!-- =========================================================
     2. STICKY BRAND NAVIGATION TABS (LOCATED JUST BELOW HERO BANNER)
========================================================= -->
<div class="brand-nav-wrap">
  <div class="container">
    <div class="brand-nav" id="brandNav">
      <a href="{{ Route::has('brand.overview') ? route('brand.overview') : (Route::has('brand') ? route('brand') : '#overview') }}" class="brand-nav-item">
        <i class="fa-solid fa-compass"></i> Overview
      </a>
      <a href="{{ Route::has('brand.operating-models') ? route('brand.operating-models') : '#operating-models' }}" class="brand-nav-item">
        <i class="fa-solid fa-diagram-project"></i> Operating Models
      </a>
      <a href="{{ Route::has('brand.who-controls-what') ? route('brand.who-controls-what') : '#who-controls-what' }}" class="brand-nav-item">
        <i class="fa-solid fa-sliders"></i> Who Controls What
      </a>
      <a href="{{ Route::has('brand.indian-brands') ? route('brand.indian-brands') : '#indian-brands' }}" class="brand-nav-item">
        <i class="fa-solid fa-flag"></i> Indian Brands
      </a>
      <a href="{{ Route::has('brand.international-brands') ? route('brand.international-brands') : '#international-brands' }}" class="brand-nav-item">
        <i class="fa-solid fa-globe"></i> International Brands
      </a>
      <a href="{{ Route::has('brand.soft-brands') ? route('brand.soft-brands') : '#soft-brands' }}" class="brand-nav-item">
        <i class="fa-solid fa-feather"></i> Soft Brands
      </a>
      <a href="{{ Route::has('brand.brand-fit-score') ? route('brand.brand-fit-score') : '#brand-fit-score' }}" class="brand-nav-item">
        <i class="fa-solid fa-bullseye"></i> Brand Fit Score
      </a>
      <a href="{{ Route::has('brand.clauses-red-flags') ? route('brand.clauses-red-flags') : '#clauses-red-flags' }}" class="brand-nav-item">
        <i class="fa-solid fa-triangle-exclamation"></i> Clauses &amp; Red Flags
      </a>
      <a href="{{ Route::has('brand.expert-review') ? route('brand.expert-review') : '#expert-review' }}" class="brand-nav-item active">
        <i class="fa-solid fa-user-check"></i> Expert Review
      </a>
    </div>
  </div>
</div>

<!-- =========================================================
     3. 3-CORE ADVISORY SERVICES SECTION
========================================================= -->
<section class="expert-review-section">
  <div class="container">

    <!-- Header -->
    <div class="expert-header">
      <span class="expert-tag">
        <i class="fa-solid fa-user-tie"></i> PROFESSIONAL ADVISORY
      </span>
      <h2>Specialized <span>Hotel Owner Advisory</span></h2>
      <p>
        Signing a hotel management or franchise agreement commits your real estate asset for 15–25 years. We represent hotel owners to validate strategic fit, model total fee loads, and negotiate protective contractual boundaries.
      </p>
    </div>

    <!-- 3 Core Service Cards -->
    <div class="expert-services">

      <!-- Card 1 -->
      <div class="expert-card">
        <div class="expert-icon">
          <i class="fa-solid fa-shield-halved"></i>
        </div>
        <h3>Brand Fit Validation</h3>
        <p>
          Validate whether the selected brand flag truly matches your micro-market location, banquet dynamics, capex budget, and long-term asset valuation strategy before committing capital.
        </p>
      </div>

      <!-- Card 2 -->
      <div class="expert-card">
        <div class="expert-icon">
          <i class="fa-solid fa-file-signature"></i>
        </div>
        <h3>Commercial Terms Review</h3>
        <p>
          Comprehensive line-by-line audit of base fees, incentive structures, BMF, CRS, loyalty redemption assessments, pre-opening budgets, PIP capex obligations, and exit conditions.
        </p>
      </div>

      <!-- Card 3 -->
      <div class="expert-card">
        <div class="expert-icon">
          <i class="fa-solid fa-handshake"></i>
        </div>
        <h3>Negotiation Support</h3>
        <p>
          Senior advisory assistance during bilateral LOI and HMA negotiations to secure territorial exclusivity, GM appointment veto rights, annual budget approvals, and realistic performance tests.
        </p>
      </div>

    </div>

    <!-- =========================================================
         4. PRINCIPAL ADVISOR PROFILE CARD
    ========================================================= -->
    <div class="expert-contact-card" id="expertProfile">

      <span class="contact-tag">
        <i class="fa-solid fa-award"></i> LEAD ADVISORY PRINCIPAL
      </span>

      <h2>CA Harsh Kabra</h2>

      <p class="contact-subtitle">
        <strong>Chartered Accountant • All India Rank 45 • Active Hospitality Operator • Hotel Investment &amp; Brand Advisory</strong>
      </p>

      <!-- Stats Grid -->
      <div class="contact-stats">
        <div class="contact-stat">
          <strong>25+</strong>
          <span>Years Hospitality &amp; Finance</span>
        </div>

        <div class="contact-stat">
          <strong>500+</strong>
          <span>Hotel Projects Reviewed</span>
        </div>

        <div class="contact-stat">
          <strong>100%</strong>
          <span>Unbiased Owner Representation</span>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="contact-buttons">
        <a href="https://wa.me/919425000000?text=Hello%20CA%20Harsh%20Kabra,%20I%20would%20like%20to%20request%20an%20expert%20brand%20review%20for%20my%20hotel%20project." target="_blank" rel="noopener noreferrer" class="contact-btn gold-btn">
          <i class="fa-brands fa-whatsapp"></i> WhatsApp Consultation
        </a>

        <a href="https://www.linkedin.com" target="_blank" rel="noopener noreferrer" class="contact-btn">
          <i class="fa-brands fa-linkedin-in"></i> LinkedIn Profile
        </a>

        <a href="https://www.instagram.com" target="_blank" rel="noopener noreferrer" class="contact-btn outline-btn">
          <i class="fa-brands fa-instagram"></i> Instagram
        </a>

        <a href="#" class="contact-btn outline-btn">
          <i class="fa-solid fa-hotel"></i> Pandav Hotels Portfolio
        </a>
      </div>

      <!-- Notice Box -->
      <div class="expert-note">
        <i class="fa-solid fa-circle-info"></i>
        <p>
          All consultations and contract reviews are intended for commercial advisory, financial feasibility planning, and hospitality investment risk mitigation. Final brand approvals and commercial agreements remain subject to each brand operator's internal review committees.
        </p>
      </div>

    </div>

  </div>
</section>

<!-- =========================================================
     5. DELIVERABLES & CONSULTATION SCOPE GRID
========================================================= -->
<section class="scope-section">
  <div class="container">
    
    <div style="text-align: center; max-width: 820px; margin: 0 auto 40px;">
      <span style="font-size: 11px; font-weight: 800; color: var(--gold-dark); text-transform: uppercase; letter-spacing: 2px;">AUDIT DELIVERABLES</span>
      <h3 style="font-family: var(--font-heading); font-size: 2.2rem; color: var(--forest-dark); margin: 8px 0 0;">What You Receive in an Expert Review</h3>
    </div>

    <div class="scope-grid">
      
      <div class="scope-card">
        <div class="scope-num">01</div>
        <h4>10-Point Contract Audit</h4>
        <p>Thorough line-by-line review of your LOI or draft HMA highlighting ambiguous clauses, hidden fee stacks, and restrictive covenants.</p>
      </div>

      <div class="scope-card">
        <div class="scope-num">02</div>
        <h4>10-Year Fee Pro-Forma</h4>
        <p>Dynamic spreadsheet modeling total cost of brand (Base + Incentive + BMF + CRS + Loyalty + Reimbursables) against projected departmental GOP.</p>
      </div>

      <div class="scope-card">
        <div class="scope-num">03</div>
        <h4>Performance Test Draft</h4>
        <p>Custom legal drafting of dual RevPAR Index and GOP hurdles with clear cure periods, liquidated damages waivers, and exit rights.</p>
      </div>

      <div class="scope-card">
        <div class="scope-num">04</div>
        <h4>Territory Exclusivity Map</h4>
        <p>Defined geographic boundary protection covenants preventing the brand group from placing competing flags within your primary demand catchment.</p>
      </div>

    </div>

  </div>
</section>

<!-- =========================================================
     6. ADVISORY CTA BANNER
========================================================= -->
<section class="advisory-cta-section">
  <div class="container">
    <div class="cta-box">
      <div class="cta-content">
        <span class="cta-tag"><i class="fa-solid fa-handshake-angle"></i> SAFEGUARD YOUR HOTEL ASSET</span>
        <h3>Ready to Review Your Brand Term Sheet?</h3>
        <p>
          Protect your capital, operational control, and long-term equity. Schedule a confidential consultation with CA Harsh Kabra before signing binding documents.
        </p>
      </div>
      <div class="cta-buttons">
        <a href="https://wa.me/919425000000?text=Hello%20CA%20Harsh%20Kabra,%20I%20would%20like%20to%20request%20an%20expert%20brand%20review%20for%20my%20hotel%20project." target="_blank" rel="noopener noreferrer" class="btn-hero-primary">
          <i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp
        </a>
        <a href="{{ Route::has('brand.brand-fit-score') ? route('brand.brand-fit-score') : '#brand-fit-score' }}" class="btn-hero-outline">
          <i class="fa-solid fa-bullseye"></i> Calculate Brand Fit
        </a>
      </div>
    </div>
  </div>
</section>

<!-- =========================================================
     7. JAVASCRIPT: AUTO-SCROLL NAVIGATION
========================================================= -->
<script>
(function() {
  'use strict';

  // Auto-scroll active navigation tab into center view
  var activeTab = document.querySelector('.brand-nav-item.active');
  var brandNav = document.getElementById('brandNav');
  if (activeTab && brandNav) {
    var targetScroll = activeTab.offsetLeft - (brandNav.clientWidth / 2) + (activeTab.clientWidth / 2);
    brandNav.scrollTo({ left: targetScroll, behavior: 'smooth' });
  }

})();
</script>

@endsection
