@extends('frontend.layouts.app')

@section('title', 'Commercial Clauses & Red Flags in Hotel Agreements | For The Hotelier')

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
    url("https://images.unsplash.com/photo-1450133064473-71024230f91b?auto=format&fit=crop&w=2200&q=80") center center/cover no-repeat;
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
   4. SECTION HEADER STYLING
========================================================= */
.clauses-section {
  padding: 50px 0 90px;
  background: #f8f5ee;
  position: relative;
  overflow: hidden;
}

.section-header-block {
  text-align: center;
  margin-bottom: 45px;
  position: relative;
  z-index: 2;
}

.section-header-tag {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 6px 18px;
  border-radius: 50px;
  background: rgba(18, 84, 66, 0.12);
  color: var(--forest);
  border: 1px solid rgba(18, 84, 66, 0.25);
  font-size: 12px;
  font-weight: 800;
  letter-spacing: 2px;
  text-transform: uppercase;
}

.section-header-block h2 {
  font-family: var(--font-heading);
  font-size: clamp(2rem, 3.4vw, 2.85rem);
  line-height: 1.2;
  color: var(--forest-dark);
  margin: 18px 0 14px;
  font-weight: 700;
}

.section-header-block p {
  max-width: 960px;
  margin: 0 auto;
  color: var(--ink-soft);
  line-height: 1.75;
  font-size: 16px;
}

/* =========================================================
   5. GOLDEN OWNER PRINCIPLE CALLOUT BOX
========================================================= */
.principle-banner {
  background: linear-gradient(135deg, #092a1f 0%, #061912 100%);
  border: 1.5px solid rgba(212, 175, 55, 0.4);
  border-radius: var(--radius-lg);
  padding: 36px 42px;
  color: #ffffff;
  position: relative;
  overflow: hidden;
  margin-bottom: 60px;
  box-shadow: 0 20px 50px rgba(6, 25, 18, 0.25);
}

.principle-banner::before {
  content: "";
  position: absolute;
  top: -80px;
  right: -80px;
  width: 260px;
  height: 260px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(212, 175, 55, 0.2), transparent 70%);
  pointer-events: none;
}

.principle-content {
  position: relative;
  z-index: 2;
  display: flex;
  gap: 26px;
  align-items: flex-start;
}

.principle-icon {
  width: 56px;
  height: 56px;
  border-radius: 14px;
  background: linear-gradient(135deg, #d4af37, #8f6d2b);
  color: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
  flex-shrink: 0;
  box-shadow: 0 8px 24px rgba(212, 175, 55, 0.35);
}

.principle-text h4 {
  font-family: var(--font-heading);
  font-size: 1.6rem;
  color: var(--gold-light);
  margin: 0 0 10px;
  font-weight: 700;
  letter-spacing: 0.5px;
}

.principle-text p {
  font-family: var(--font-body);
  font-size: 15px;
  color: rgba(255, 255, 255, 0.92);
  line-height: 1.75;
  margin: 0;
}

/* =========================================================
   6. 26 COMMERCIAL CLAUSES CHECKLIST GRID
========================================================= */
.clauses-category-nav {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  margin-bottom: 30px;
  flex-wrap: wrap;
  background: #ffffff;
  padding: 16px 20px;
  border-radius: var(--radius-md);
  border: 1px solid var(--border-light);
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.04);
}

.clause-filter-pills {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
}

.clause-pill {
  padding: 7px 16px;
  border-radius: 30px;
  font-size: 12.5px;
  font-weight: 600;
  border: 1px solid var(--border-light);
  background: #fdfbf7;
  color: var(--ink-soft);
  cursor: pointer;
  transition: var(--transition);
  display: inline-flex;
  align-items: center;
  gap: 6px;
}

.clause-pill:hover {
  border-color: var(--gold);
  color: var(--forest);
  background: #ffffff;
}

.clause-pill.active {
  background: var(--forest);
  color: #ffffff;
  border-color: var(--forest);
  box-shadow: 0 4px 12px rgba(11, 61, 46, 0.25);
}

.clause-search-wrap {
  position: relative;
  min-width: 280px;
}

.clause-search-wrap i {
  position: absolute;
  left: 14px;
  top: 50%;
  transform: translateY(-50%);
  color: var(--ink-faint);
  font-size: 13px;
  pointer-events: none;
}

.clause-search-input {
  width: 100%;
  padding: 9px 14px 9px 36px;
  border-radius: 30px;
  border: 1px solid var(--border-light);
  font-family: var(--font-body);
  font-size: 13px;
  background: #fdfbf7;
  color: var(--ink);
  transition: var(--transition);
  outline: none;
}

.clause-search-input:focus {
  border-color: var(--forest);
  background: #ffffff;
  box-shadow: 0 0 0 3px rgba(11, 61, 46, 0.12);
}

.clauses-card-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
  margin-bottom: 70px;
}

.clause-item-card {
  background: #ffffff;
  border-radius: var(--radius-md);
  padding: 22px 24px;
  border: 1px solid var(--border-light);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.03);
  transition: var(--transition);
  display: flex;
  gap: 16px;
  align-items: flex-start;
  position: relative;
  overflow: hidden;
}

.clause-item-card::before {
  content: "";
  position: absolute;
  left: 0;
  top: 0;
  width: 4px;
  height: 100%;
  background: var(--forest);
  opacity: 0;
  transition: var(--transition);
}

.clause-item-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 16px 36px rgba(0, 0, 0, 0.08);
  border-color: var(--gold-border);
}

.clause-item-card:hover::before {
  opacity: 1;
}

.clause-num {
  width: 32px;
  height: 32px;
  border-radius: 8px;
  background: var(--forest-pale);
  color: var(--forest);
  font-family: var(--font-heading);
  font-weight: 700;
  font-size: 15px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.clause-content h4 {
  margin: 0 0 6px;
  font-family: var(--font-heading);
  font-size: 1.25rem;
  color: var(--forest-dark);
  font-weight: 700;
  line-height: 1.25;
}

.clause-content p {
  margin: 0;
  font-family: var(--font-body);
  font-size: 13px;
  color: var(--ink-soft);
  line-height: 1.55;
}

/* =========================================================
   7. 10 RED FLAGS & CASE STUDIES SECTION
========================================================= */
.red-flags-section {
  padding: 60px 0;
  background: #ffffff;
  border-top: 1px solid var(--border-light);
  border-bottom: 1px solid var(--border-light);
}

.red-flags-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 26px;
  margin-top: 40px;
}

.red-flag-card {
  background: #fdfbf7;
  border-radius: var(--radius-md);
  padding: 28px 30px;
  border: 1px solid var(--border-light);
  border-left: 5px solid #d92d20;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
  transition: var(--transition);
  display: flex;
  flex-direction: column;
}

.red-flag-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 18px 45px rgba(217, 45, 32, 0.08);
  border-color: #fca5a5;
  border-left-color: #d92d20;
}

.red-flag-top {
  display: flex;
  align-items: flex-start;
  gap: 14px;
  margin-bottom: 14px;
}

.red-flag-icon {
  width: 38px;
  height: 38px;
  border-radius: 10px;
  background: #fee4e2;
  color: #d92d20;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  flex-shrink: 0;
}

.red-flag-top h3 {
  margin: 0;
  font-family: var(--font-heading);
  font-size: 1.35rem;
  font-weight: 700;
  color: #7a1d1d;
  line-height: 1.3;
}

.red-flag-lesson {
  font-size: 13.5px;
  color: var(--ink-soft);
  line-height: 1.65;
  margin: 0 0 16px;
}

.red-flag-lesson strong {
  color: var(--forest-dark);
}

/* Accordion Example Trigger */
.example-toggle-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 6px 14px;
  border-radius: 20px;
  background: #f4ede2;
  border: 1px solid #e2d2ba;
  color: var(--gold-dark);
  font-family: var(--font-body);
  font-size: 12px;
  font-weight: 700;
  cursor: pointer;
  transition: var(--transition);
  width: fit-content;
  margin-top: auto;
}

.example-toggle-btn:hover {
  background: var(--gold);
  color: #ffffff;
  border-color: var(--gold);
}

.example-toggle-btn i {
  transition: transform 0.3s ease;
}

.example-toggle-btn.active i {
  transform: rotate(180deg);
}

/* Accordion Drawer */
.example-drawer {
  display: none;
  margin-top: 14px;
  padding: 14px 16px;
  background: #ffffff;
  border-radius: 10px;
  border: 1px solid #e8dfd3;
  font-size: 12.8px;
  color: #554b3f;
  line-height: 1.6;
}

.example-drawer.active {
  display: block;
  animation: fadeIn 0.35s ease;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-6px); }
  to { opacity: 1; transform: translateY(0); }
}

.example-drawer strong {
  color: var(--forest);
}

/* =========================================================
   8. 19 DOCUMENTS TO PREPARE CHECKLIST
========================================================= */
.docs-section {
  padding: 70px 0;
  background: #f8f5ee;
}

.docs-progress-card {
  background: #ffffff;
  border-radius: var(--radius-md);
  padding: 24px 30px;
  margin-bottom: 30px;
  border: 1px solid var(--border-light);
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 30px;
  flex-wrap: wrap;
}

.docs-progress-info h4 {
  font-family: var(--font-heading);
  font-size: 1.45rem;
  color: var(--forest-dark);
  margin: 0 0 6px;
}

.docs-progress-info p {
  font-size: 13.5px;
  color: var(--ink-soft);
  margin: 0;
}

.progress-bar-wrap {
  flex: 1;
  min-width: 240px;
  height: 10px;
  background: #ece7dc;
  border-radius: 20px;
  overflow: hidden;
}

.progress-bar-fill {
  width: 0%;
  height: 100%;
  background: linear-gradient(90deg, var(--forest), var(--gold));
  border-radius: 20px;
  transition: width 0.4s ease;
}

.docs-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
}

.doc-check-item {
  background: #ffffff;
  border-radius: 12px;
  padding: 16px 18px;
  border: 1px solid var(--border-light);
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.02);
  display: flex;
  align-items: flex-start;
  gap: 12px;
  cursor: pointer;
  transition: var(--transition);
  user-select: none;
}

.doc-check-item:hover {
  border-color: var(--forest);
  background: #fafcfb;
  transform: translateY(-2px);
}

.doc-check-item.checked {
  background: #edf7f0;
  border-color: #85d2a6;
}

.doc-checkbox {
  width: 20px;
  height: 20px;
  border-radius: 6px;
  border: 2px solid #b8c4bd;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  color: #ffffff;
  margin-top: 2px;
  flex-shrink: 0;
  transition: var(--transition);
}

.doc-check-item.checked .doc-checkbox {
  background: var(--forest);
  border-color: var(--forest);
}

.doc-label {
  font-size: 13.2px;
  font-weight: 600;
  color: var(--ink);
  line-height: 1.45;
}

.doc-check-item.checked .doc-label {
  color: var(--forest-dark);
}

/* =========================================================
   9. ADVISORY CTA BANNER
========================================================= */
.advisory-cta-section {
  padding: 70px 0;
  background: radial-gradient(circle at 10% 20%, rgba(21, 94, 70, 0.95), rgba(6, 30, 20, 0.98)),
              url("https://images.unsplash.com/photo-1450133064473-71024230f91b?auto=format&fit=crop&w=2000&q=80") center/cover;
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
   10. RESPONSIVE OPTIMIZATIONS
========================================================= */
@media (max-width: 1200px) {
  .clauses-card-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  .docs-grid {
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
  .red-flags-grid {
    grid-template-columns: 1fr;
  }
  .principle-content {
    flex-direction: column;
    gap: 16px;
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
  .section-header-block h2 {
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
  .clauses-card-grid,
  .docs-grid {
    grid-template-columns: 1fr;
  }
  .clauses-category-nav {
    flex-direction: column;
    align-items: stretch;
  }
  .clause-search-wrap {
    min-width: 100%;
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
            <i class="fa-solid fa-triangle-exclamation"></i> CONTRACT DUE DILIGENCE &amp; RISK AUDIT
          </div>

          <h1>
            Commercial Clauses &amp; <span class="gold-gradient-text">Red Flags Review</span>
          </h1>

          <div class="hero-gold-line"></div>

          <p>
            An institutional checklist of essential clauses to audit in any hotel brand or operator agreement (HMA / Franchise / Lease), the 10 critical red flags to avoid before signing binding term sheets, and the complete 19-point dossier to prepare before approaching brands.
          </p>

          <div class="hero-action-buttons">
            <a href="#clausesChecklist" class="btn-hero-primary">
              <i class="fa-solid fa-list-check"></i> 26 Essential Clauses
            </a>
            <a href="#redFlags" class="btn-hero-outline">
              <i class="fa-solid fa-shield-halved"></i> 10 Critical Red Flags
            </a>
          </div>

          <!-- 3 Mini Feature Cards -->
          <div class="hero-features-row">
            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-file-contract"></i></div>
              <div>
                <h5>26 Contract Clauses</h5>
                <p>Fee &amp; control safeguards</p>
              </div>
            </div>

            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
              <div>
                <h5>10 Red Flags</h5>
                <p>Pitfalls &amp; case lessons</p>
              </div>
            </div>

            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-folder-open"></i></div>
              <div>
                <h5>19 Document Dossier</h5>
                <p>Brand pitching toolkit</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Side Image Showcase -->
        <div class="brand-hero-right">
          <div class="hero-image-frame">
            <img src="https://images.unsplash.com/photo-1450133064473-71024230f91b?auto=format&fit=crop&w=900&q=80" alt="Hotel Contract Legal Review">
            
            <div class="floating-stat-badge pos-top-left">
              <div class="badge-icon"><i class="fa-solid fa-scale-balanced"></i></div>
              <div>
                <h4>Zero Lock-in Traps</h4>
                <p>Exit Protection</p>
              </div>
            </div>

            <div class="floating-stat-badge pos-bottom-right">
              <div class="badge-icon"><i class="fa-solid fa-shield-halved"></i></div>
              <div>
                <h4>100% Owner First</h4>
                <p>Unbiased Due Diligence</p>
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
      <a href="{{ Route::has('brand.clauses-red-flags') ? route('brand.clauses-red-flags') : '#clauses-red-flags' }}" class="brand-nav-item active">
        <i class="fa-solid fa-triangle-exclamation"></i> Clauses &amp; Red Flags
      </a>
      <a href="{{ Route::has('brand.expert-review') ? route('brand.expert-review') : '#expert-review' }}" class="brand-nav-item">
        <i class="fa-solid fa-user-check"></i> Expert Review
      </a>
    </div>
  </div>
</div>

<!-- =========================================================
     3. GOLDEN OWNER PRINCIPLE CALLOUT BANNER
========================================================= -->
<section class="clauses-section" style="padding-bottom: 20px;">
  <div class="container">
    
    <div class="principle-banner">
      <div class="principle-content">
        <div class="principle-icon">
          <i class="fa-solid fa-compass-drafting"></i>
        </div>
        <div class="principle-text">
          <h4>The Cardinal Owner Principle</h4>
          <p>
            "A brand can support performance, but it cannot fix a weak micro-location, inappropriate room sizing, poor structural design, runaway pre-opening CAPEX, weak demand, or substandard daily operations. <strong>Validate your project fundamentals and financial viability first.</strong> Then choose the right brand or operating model tailored specifically to those fundamentals."
          </p>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- =========================================================
     4. 26 COMMERCIAL CLAUSES CHECKLIST SECTION
========================================================= -->
<section class="clauses-section" id="clausesChecklist" style="padding-top: 0;">
  <div class="container">

    <div class="section-header-block">
      <span class="section-header-tag">
        <i class="fa-solid fa-file-signature"></i> PRE-SIGNING LEGAL CHECKLIST
      </span>
      <h2>Commercial Clauses to Audit Before Signing</h2>
      <p>
        Every binding Letter of Intent (LOI), Memorandum of Understanding (MOU), Hotel Management Agreement (HMA), or Franchise Agreement contains critical covenants that govern control, cashflows, and liability for decades.
      </p>
    </div>

    <!-- Category Toolbar & Search -->
    <div class="clauses-category-nav">
      <div class="clause-filter-pills" id="clauseFilterGroup">
        <button class="clause-pill active" data-filter="all">
          <i class="fa-solid fa-border-all"></i> All Clauses (26)
        </button>
        <button class="clause-pill" data-filter="commercial">
          <i class="fa-solid fa-coins"></i> Brand Fee Stack (8)
        </button>
        <button class="clause-pill" data-filter="governance">
          <i class="fa-solid fa-gavel"></i> Governance &amp; Control (7)
        </button>
        <button class="clause-pill" data-filter="operations">
          <i class="fa-solid fa-screwdriver-wrench"></i> Operations &amp; PIP (6)
        </button>
        <button class="clause-pill" data-filter="exit">
          <i class="fa-solid fa-door-open"></i> Exit &amp; Termination (5)
        </button>
      </div>

      <div class="clause-search-wrap">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="clauseSearchInput" class="clause-search-input" placeholder="Search clause by keyword...">
      </div>
    </div>

    <!-- 26 Clauses Grid -->
    <div class="clauses-card-grid" id="clausesGrid">

      <!-- 1 -->
      <div class="clause-item-card" data-category="governance" data-search="agreement type franchise management lease revenue share">
        <div class="clause-num">01</div>
        <div class="clause-content">
          <h4>Agreement Type</h4>
          <p>Franchise vs Management (HMA) vs Lease vs Revenue-Share — commercial risk, staffing liability, and operating obligations differ fundamentally.</p>
        </div>
      </div>

      <!-- 2 -->
      <div class="clause-item-card" data-category="exit" data-search="term length total commitment duration years">
        <div class="clause-num">02</div>
        <div class="clause-content">
          <h4>Term Length</h4>
          <p>Total committed tenure of the agreement (typically 10–15 years for franchise, 15–25+ years for international management contracts).</p>
        </div>
      </div>

      <!-- 3 -->
      <div class="clause-item-card" data-category="exit" data-search="lock-in lock in minimum period exit restriction">
        <div class="clause-num">03</div>
        <div class="clause-content">
          <h4>Lock-in Period</h4>
          <p>Minimum statutory period during which the owner cannot exit or terminate without triggering severe liquidated damage penalties.</p>
        </div>
      </div>

      <!-- 4 -->
      <div class="clause-item-card" data-category="exit" data-search="termination rights exit with cause without cause material breach">
        <div class="clause-num">04</div>
        <div class="clause-content">
          <h4>Termination Rights</h4>
          <p>Both parties' explicit rights to terminate with cause (material default, insolvency, loss of license) and without cause upon notice.</p>
        </div>
      </div>

      <!-- 5 -->
      <div class="clause-item-card" data-category="governance" data-search="performance test revpar index gop target cure period underperformance">
        <div class="clause-num">05</div>
        <div class="clause-content">
          <h4>Performance Test</h4>
          <p>Dual-hurdle test (e.g. 85% RevPAR Index vs Comp-Set AND 85% of Budgeted GOP). Defines owner cure rights and exit without penalty if unmet.</p>
        </div>
      </div>

      <!-- 6 -->
      <div class="clause-item-card" data-category="governance" data-search="area protection territory territorial radius non compete exclusivity">
        <div class="clause-num">06</div>
        <div class="clause-content">
          <h4>Area Protection (Exclusivity)</h4>
          <p>Geographical radius within which the brand group cannot license, open, or manage a competing hotel under the same (or sister) brand flag.</p>
        </div>
      </div>

      <!-- 7 -->
      <div class="clause-item-card" data-category="commercial" data-search="brand fees royalty license fee gross revenue">
        <div class="clause-num">07</div>
        <div class="clause-content">
          <h4>Brand Royalty / License Fees</h4>
          <p>Ongoing royalty fee percentage charged on total Gross Rooms Revenue (or Gross Total Revenue) for using the brand trademark and flag.</p>
        </div>
      </div>

      <!-- 8 -->
      <div class="clause-item-card" data-category="commercial" data-search="marketing fees brand marketing fund bmf national marketing">
        <div class="clause-num">08</div>
        <div class="clause-content">
          <h4>Brand Marketing Fund (BMF)</h4>
          <p>Mandatory contribution (typically 1.5%–3.0% of rooms revenue) toward global and national digital campaigns, PR, and brand advertising.</p>
        </div>
      </div>

      <!-- 9 -->
      <div class="clause-item-card" data-category="commercial" data-search="reservation fees crs central reservation system gds booking charges">
        <div class="clause-num">09</div>
        <div class="clause-content">
          <h4>Central Reservation Fees (CRS)</h4>
          <p>Charges levied on reservations processed through the brand engine, toll-free call centers, global GDS, and channel manager integrations.</p>
        </div>
      </div>

      <!-- 10 -->
      <div class="clause-item-card" data-category="commercial" data-search="loyalty program costs member points redemption bonvoy honors">
        <div class="clause-num">10</div>
        <div class="clause-content">
          <h4>Loyalty Program Assessments</h4>
          <p>Cost of loyalty point accruals, qualifying stay assessments, and billing formulas applied when loyalty members stay and redeem rooms.</p>
        </div>
      </div>

      <!-- 11 -->
      <div class="clause-item-card" data-category="commercial" data-search="technology fees pms property management system it digital key">
        <div class="clause-num">11</div>
        <div class="clause-content">
          <h4>Technology &amp; Software Fees</h4>
          <p>Ongoing recurring software charges for brand PMS (e.g. Opera Cloud), revenue management algorithms, digital key apps, and network security.</p>
        </div>
      </div>

      <!-- 12 -->
      <div class="clause-item-card" data-category="commercial" data-search="technical services fee tsa pre opening design review mep">
        <div class="clause-num">12</div>
        <div class="clause-content">
          <h4>Technical Services Fee (TSA)</h4>
          <p>Pre-opening fixed fees charged by the brand for architectural floorplan audits, MEP engineering reviews, and interior brand design sign-offs.</p>
        </div>
      </div>

      <!-- 13 -->
      <div class="clause-item-card" data-category="operations" data-search="pre opening support cost task force team critical path">
        <div class="clause-num">13</div>
        <div class="clause-content">
          <h4>Pre-Opening Support Budget</h4>
          <p>Direct costs of the brand task force, mock room audits, staff recruitment, opening countdown timeline, and corporate pre-opening shadowing.</p>
        </div>
      </div>

      <!-- 14 -->
      <div class="clause-item-card" data-category="commercial" data-search="base management fee fixed operator fee gross revenue">
        <div class="clause-num">14</div>
        <div class="clause-content">
          <h4>Base Management Fee</h4>
          <p>Fixed percentage (typically 2.0%–4.0% of Total Gross Revenue) paid monthly to the operator under a Hotel Management Agreement (HMA).</p>
        </div>
      </div>

      <!-- 15 -->
      <div class="clause-item-card" data-category="commercial" data-search="incentive management fee agop adjusted gop variable bonus">
        <div class="clause-num">15</div>
        <div class="clause-content">
          <h4>Incentive Management Fee</h4>
          <p>Performance-linked fee (typically 6.0%–10.0% of Gross Operating Profit or Adjusted GOP) incentivizing bottom-line operating profitability.</p>
        </div>
      </div>

      <!-- 16 -->
      <div class="clause-item-card" data-category="operations" data-search="reimbursable expenses operator pass through corporate travel audit">
        <div class="clause-num">16</div>
        <div class="clause-content">
          <h4>Operator Reimbursable Expenses</h4>
          <p>Pass-through corporate expenses billed by the operator (regional VP visits, legal defense, corporate HR training, and quality assurance audits).</p>
        </div>
      </div>

      <!-- 17 -->
      <div class="clause-item-card" data-category="operations" data-search="mandatory vendor procurement approved supplier lists ffe ose">
        <div class="clause-num">17</div>
        <div class="clause-content">
          <h4>Mandatory Vendor Procurement</h4>
          <p>Strict obligations requiring the owner to purchase linen, amenities, operating equipment (OS&amp;E), and IT exclusively from brand-approved suppliers.</p>
        </div>
      </div>

      <!-- 18 -->
      <div class="clause-item-card" data-category="operations" data-search="brand standards obligations manuals capex f&b service standards">
        <div class="clause-num">18</div>
        <div class="clause-content">
          <h4>Brand Standard Manual (BSM)</h4>
          <p>Binding operational, architectural, F&amp;B concept, staff uniform, and customer service delivery benchmarks subject to mystery audits.</p>
        </div>
      </div>

      <!-- 19 -->
      <div class="clause-item-card" data-category="operations" data-search="renovation pip obligations property improvement plan reserve">
        <div class="clause-num">19</div>
        <div class="clause-content">
          <h4>PIP &amp; FF&amp;E Reserve Mandate</h4>
          <p>Mandatory deposit of 3%–5% of gross revenue into an escrow FF&amp;E reserve account plus binding 5–7 year periodic renovation PIP cycles.</p>
        </div>
      </div>

      <!-- 20 -->
      <div class="clause-item-card" data-category="governance" data-search="budget approval rights annual operating budget capex approval">
        <div class="clause-num">20</div>
        <div class="clause-content">
          <h4>Annual Budget Approval Rights</h4>
          <p>Owner's statutory authority to review, approve, and demand revisions on the operator's annual operating, marketing, and capital expenditure budgets.</p>
        </div>
      </div>

      <!-- 21 -->
      <div class="clause-item-card" data-category="governance" data-search="gm appointment control general manager selection removal veto">
        <div class="clause-num">21</div>
        <div class="clause-content">
          <h4>GM Appointment &amp; Removal</h4>
          <p>Owner's right to interview, approve, or veto candidate General Managers and Financial Controllers (FC), and demand replacement for cause.</p>
        </div>
      </div>

      <!-- 22 -->
      <div class="clause-item-card" data-category="governance" data-search="bank account cash control signatories revenue deposit escrow">
        <div class="clause-num">22</div>
        <div class="clause-content">
          <h4>Bank Account &amp; Cashflow Control</h4>
          <p>Governance of operating bank accounts, owner dual-signatory mandates, debt service escrow priority, and distribution of monthly surplus cashflow.</p>
        </div>
      </div>

      <!-- 23 -->
      <div class="clause-item-card" data-category="governance" data-search="reporting rights financial operational audit books of account">
        <div class="clause-num">23</div>
        <div class="clause-content">
          <h4>Financial Reporting &amp; Audit Rights</h4>
          <p>Owner's right to receive monthly P&amp;L reports, daily flash statistics, and conduct independent third-party forensic audits on hotel books of account.</p>
        </div>
      </div>

      <!-- 24 -->
      <div class="clause-item-card" data-category="governance" data-search="dispute resolution arbitration jurisdiction governing law">
        <div class="clause-num">24</div>
        <div class="clause-content">
          <h4>Dispute Resolution &amp; Jurisdiction</h4>
          <p>Governing legal jurisdiction, seat of arbitration (e.g. DIAC, SIAC, or Indian Arbitration Act), and selection of specialized hospitality arbitrators.</p>
        </div>
      </div>

      <!-- 25 -->
      <div class="clause-item-card" data-category="exit" data-search="exit cost liquidated damages termination penalty formulas">
        <div class="clause-num">25</div>
        <div class="clause-content">
          <h4>Exit Cost &amp; Liquidated Damages</h4>
          <p>Financial formula for early termination damages (e.g. 2–3 years of average past brand fees) and conditions under which liquidated damages are waived.</p>
        </div>
      </div>

      <!-- 26 -->
      <div class="clause-item-card" data-category="exit" data-search="transfer sale restrictions right of first refusal rofr asset assignment">
        <div class="clause-num">26</div>
        <div class="clause-content">
          <h4>Transfer &amp; Asset Sale Restrictions</h4>
          <p>Restrictions on owner selling the property, Right of First Refusal (ROFR) held by the operator, and assignment covenants to prospective buyers.</p>
        </div>
      </div>

    </div>

  </div>
</section>

<!-- =========================================================
     5. 10 RED FLAGS & MISTAKES TO AVOID
========================================================= -->
<section class="red-flags-section" id="redFlags">
  <div class="container">

    <div class="section-header-block">
      <span class="section-header-tag" style="background: rgba(217, 45, 32, 0.1); color: #d92d20; border-color: rgba(217, 45, 32, 0.25);">
        <i class="fa-solid fa-triangle-exclamation"></i> CRITICAL WARNINGS
      </span>
      <h2>10 Red Flags &amp; Mistakes in Brand Selection</h2>
      <p>
        Common negotiation oversights, operational traps, and misaligned commercial assumptions that compromise hotel owner profitability and equity value.
      </p>
    </div>

    <div class="red-flags-grid">

      <!-- Red Flag 1 -->
      <div class="red-flag-card">
        <div class="red-flag-top">
          <div class="red-flag-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
          <h3>1. Brand Selected Purely on Name Recognition Without Market Fit</h3>
        </div>
        <div class="red-flag-lesson">
          <strong>Owner Lesson:</strong> Do not choose a flag simply because friends or consumers recognize the brand name. Conduct an objective micro-market demand audit to verify whether local catchment demand justifies the high brand standards and fee stack.
        </div>
        <button class="example-toggle-btn" data-target="ex1">
          <i class="fa-solid fa-chevron-down"></i> View Case Example
        </button>
        <div class="example-drawer" id="ex1">
          <strong>Case Study:</strong> An owner signed a luxury 5-star brand in an industrial Tier 3 town. The brand required a 120-item daily breakfast buffet and luxury staffing ratios, while 80% of local corporate guests had room-rate reimbursement caps of ₹3,500/night. The asset suffered negative EBITDA for 4 years until de-flagging.
        </div>
      </div>

      <!-- Red Flag 2 -->
      <div class="red-flag-card">
        <div class="red-flag-top">
          <div class="red-flag-icon"><i class="fa-solid fa-file-signature"></i></div>
          <h3>2. Signing an LOI Before Commercial Terms Are Independently Audited</h3>
        </div>
        <div class="red-flag-lesson">
          <strong>Owner Lesson:</strong> Even a "non-binding" Letter of Intent (LOI) creates severe psychological momentum and exclusivity lock-ins. Never sign an LOI without negotiating key commercial parameters (territory radius, fee caps, PIP scope, and budget veto rights) upfront.
        </div>
        <button class="example-toggle-btn" data-target="ex2">
          <i class="fa-solid fa-chevron-down"></i> View Case Example
        </button>
        <div class="example-drawer" id="ex2">
          <strong>Case Study:</strong> Developer signed an LOI with a 1-page commercial summary. During definitive HMA drafting 6 months later, the brand revealed a mandatory ₹8 Cr pre-opening central technology and FF&amp;E package. Backing out cost the owner ₹40 Lakhs in forfeit deposits and 8 months of lost time.
        </div>
      </div>

      <!-- Red Flag 3 -->
      <div class="red-flag-card">
        <div class="red-flag-top">
          <div class="red-flag-icon"><i class="fa-solid fa-people-arrows"></i></div>
          <h3>3. Ambiguity Over Who Actually Operates: Brand vs Owner vs Operator</h3>
        </div>
        <div class="red-flag-lesson">
          <strong>Owner Lesson:</strong> Franchise and Managed contracts are structurally opposite. Under a franchise, the brand provides only the name, reservation engine, and standards audit — the owner MUST hire their own GM, sales force, and management team.
        </div>
        <button class="example-toggle-btn" data-target="ex3">
          <i class="fa-solid fa-chevron-down"></i> View Case Example
        </button>
        <div class="example-drawer" id="ex3">
          <strong>Case Study:</strong> A first-time hotelier signed a global franchise thinking the chain would send an operating team. Three weeks before opening, the brand sent a quality auditor rather than a GM. The owner had to scramble and hire a White-Label operator at emergency retainers.
        </div>
      </div>

      <!-- Red Flag 4 -->
      <div class="red-flag-card">
        <div class="red-flag-top">
          <div class="red-flag-icon"><i class="fa-solid fa-calculator"></i></div>
          <h3>4. Focusing on Headline Fees While Ignoring System &amp; Reimbursable Costs</h3>
        </div>
        <div class="red-flag-lesson">
          <strong>Owner Lesson:</strong> The base fee (e.g. 3%) is only a fraction of the Total Cost of Brand. You must model royalty + BMF + reservation fees + loyalty redemption points + PMS technology charges + training + corporate reimbursable staff travel.
        </div>
        <button class="example-toggle-btn" data-target="ex4">
          <i class="fa-solid fa-chevron-down"></i> View Case Example
        </button>
        <div class="example-drawer" id="ex4">
          <strong>Case Study:</strong> An agreement quoted a 3% Base Management Fee. However, after adding 2% BMF, 2.5% CRS, 4.5% Loyalty Redemption assessments, and ₹18 Lakhs/year in corporate VP travel pass-throughs, total brand deductions reached 11.8% of Gross Revenue.
        </div>
      </div>

      <!-- Red Flag 5 -->
      <div class="red-flag-card">
        <div class="red-flag-top">
          <div class="red-flag-icon"><i class="fa-solid fa-coins"></i></div>
          <h3>5. Brand Standards &amp; PIP Inflate Capex Beyond Project Feasibility</h3>
        </div>
        <div class="red-flag-lesson">
          <strong>Owner Lesson:</strong> Rigid brand technical specifications and periodic Property Improvement Plans (PIPs) can derail your debt-service coverage ratio (DSCR). Ensure brand manuals are customized for regional feasibility before ground-breaking.
        </div>
        <button class="example-toggle-btn" data-target="ex5">
          <i class="fa-solid fa-chevron-down"></i> View Case Example
        </button>
        <div class="example-drawer" id="ex5">
          <strong>Case Study:</strong> Brand mandated imported double-layer acoustic double-glazed curtain walls and imported German elevator systems for an 80-key project. Capex escalated from ₹42 Lakhs/key to ₹68 Lakhs/key, making debt servicing impossible at prevailing market room rates.
        </div>
      </div>

      <!-- Red Flag 6 -->
      <div class="red-flag-card">
        <div class="red-flag-top">
          <div class="red-flag-icon"><i class="fa-solid fa-chart-line"></i></div>
          <h3>6. No Objective Performance Test or Operator Accountability Cure</h3>
        </div>
        <div class="red-flag-lesson">
          <strong>Owner Lesson:</strong> An HMA without an enforceable dual-hurdle Performance Test leaves the owner completely trapped if the operator mismanages the asset, inflates departmental expenses, or fails to deliver budgeted GOP.
        </div>
        <button class="example-toggle-btn" data-target="ex6">
          <i class="fa-solid fa-chevron-down"></i> View Case Example
        </button>
        <div class="example-drawer" id="ex6">
          <strong>Case Study:</strong> An operator delivered only 55% of budgeted GOP for 3 consecutive years while still taking their monthly Base Management Fee from top-line revenue. Because the contract lacked a dual RevPAR Index / GOP performance test, the owner could not terminate without paying ₹4.5 Cr in penalty fees.
        </div>
      </div>

      <!-- Red Flag 7 -->
      <div class="red-flag-card">
        <div class="red-flag-top">
          <div class="red-flag-icon"><i class="fa-solid fa-lock"></i></div>
          <h3>7. Multi-Decade Lock-in With No Realistic Exit or Sale Flexibility</h3>
        </div>
        <div class="red-flag-lesson">
          <strong>Owner Lesson:</strong> A 20–30 year management agreement with punitive liquidated damages (e.g. 5x annual fees) encumbers the underlying real estate asset and drastically diminishes hotel valuation during asset sales or refinancing.
        </div>
        <button class="example-toggle-btn" data-target="ex7">
          <i class="fa-solid fa-chevron-down"></i> View Case Example
        </button>
        <div class="example-drawer" id="ex7">
          <strong>Case Study:</strong> An owner sought to sell their 120-room hotel to a sovereign fund for ₹140 Cr. The buyer insisted on vacant possession to re-brand. Terminating the remaining 18 years of the HMA required an exit penalty of ₹18 Cr, collapsing the acquisition deal.
        </div>
      </div>

      <!-- Red Flag 8 -->
      <div class="red-flag-card">
        <div class="red-flag-top">
          <div class="red-flag-icon"><i class="fa-solid fa-truck-ramp-box"></i></div>
          <h3>8. Mandatory Vendor Mandates That Inflate Operating Cost Without Added Value</h3>
        </div>
        <div class="red-flag-lesson">
          <strong>Owner Lesson:</strong> Review brand-approved supplier lists carefully. Ensure the contract includes an "Equivalency Clause" allowing the owner to procure locally manufactured OS&amp;E and consumables provided they meet verified technical benchmarks.
        </div>
        <button class="example-toggle-btn" data-target="ex8">
          <i class="fa-solid fa-chevron-down"></i> View Case Example
        </button>
        <div class="example-drawer" id="ex8">
          <strong>Case Study:</strong> Mandatory brand-vendor required importing guest room amenities from Singapore at ₹185 per kit, compared to certified local ISO-standard luxury Ayurvedic formulations available for ₹48 per kit. The difference cost the hotel ₹18 Lakhs annually.
        </div>
      </div>

      <!-- Red Flag 9 -->
      <div class="red-flag-card">
        <div class="red-flag-top">
          <div class="red-flag-icon"><i class="fa-solid fa-earth-americas"></i></div>
          <h3>9. Brand Does Not Understand Local Culture, Micro-Market &amp; Wedding Dynamics</h3>
        </div>
        <div class="red-flag-lesson">
          <strong>Owner Lesson:</strong> A brand might be iconic in London or New York, but fail completely in regional India if its F&amp;B manuals prohibit outside specialized Maharaj wedding catering, multi-day lawn celebrations, or local social banquet customs.
        </div>
        <button class="example-toggle-btn" data-target="ex9">
          <i class="fa-solid fa-chevron-down"></i> View Case Example
        </button>
        <div class="example-drawer" id="ex9">
          <strong>Case Study:</strong> An upscale international chain enforced strict corporate banquet menus and refused outside bridal decor teams. The property lost 22 major auspicious wedding bookings in year one, wiping out 60% of projected annual F&amp;B gross revenue.
        </div>
      </div>

      <!-- Red Flag 10 -->
      <div class="red-flag-card">
        <div class="red-flag-top">
          <div class="red-flag-icon"><i class="fa-solid fa-hand-holding-dollar"></i></div>
          <h3>10. Assuming the Brand Guarantees Occupancy, ADR, or Loan Servicing</h3>
        </div>
        <div class="red-flag-lesson">
          <strong>Owner Lesson:</strong> A brand flag provides distribution channels, loyalty connectivity, and operational credibility — but it NEVER guarantees occupancy, room rate, debt servicing, or equity returns. The owner bears 100% of underlying commercial risk.
        </div>
        <button class="example-toggle-btn" data-target="ex10">
          <i class="fa-solid fa-chevron-down"></i> View Case Example
        </button>
        <div class="example-drawer" id="ex10">
          <strong>Case Study:</strong> A developer built 180 rooms relying solely on a brand's optimistic marketing pitch deck in a market experiencing severe oversupply. When citywide occupancy dropped to 42%, the brand still collected its monthly top-line fee while the owner defaulted on construction debt.
        </div>
      </div>

    </div>

  </div>
</section>

<!-- =========================================================
     6. 19 DOCUMENTS TO PREPARE BEFORE APPROACHING BRANDS
========================================================= -->
<section class="docs-section" id="docsPreparation">
  <div class="container">

    <div class="section-header-block">
      <span class="section-header-tag">
        <i class="fa-solid fa-folder-open"></i> PITCHING &amp; RFP DOSSIER
      </span>
      <h2>19 Documents to Prepare Before Approaching Brands</h2>
      <p>
        Presenting a fully prepared institutional project dossier commands serious brand interest, shortens Letter of Intent (LOI) turnaround time, and maximizes owner negotiation leverage.
      </p>
    </div>

    <!-- Live Progress Counter Card -->
    <div class="docs-progress-card">
      <div class="docs-progress-info">
        <h4 id="progressCount">Dossier Readiness: 0 of 19 Items Prepared (0%)</h4>
        <p>Click each item as you compile your project pitching kit to track due diligence readiness.</p>
      </div>
      <div class="progress-bar-wrap">
        <div id="docsBarFill" class="progress-bar-fill"></div>
      </div>
    </div>

    <!-- 19 Document Checklist Grid -->
    <div class="docs-grid" id="docsGrid">

      <div class="doc-check-item" data-id="1">
        <div class="doc-checkbox"><i class="fa-solid fa-check"></i></div>
        <div class="doc-label">1. Project Executive Concept Note (1-page overview)</div>
      </div>

      <div class="doc-check-item" data-id="2">
        <div class="doc-checkbox"><i class="fa-solid fa-check"></i></div>
        <div class="doc-label">2. Location Note with Aerial Maps &amp; Demand Drivers</div>
      </div>

      <div class="doc-check-item" data-id="3">
        <div class="doc-checkbox"><i class="fa-solid fa-check"></i></div>
        <div class="doc-label">3. Land Title Deed &amp; Clear Encumbrance Summary</div>
      </div>

      <div class="doc-check-item" data-id="4">
        <div class="doc-checkbox"><i class="fa-solid fa-check"></i></div>
        <div class="doc-label">4. Architectural Site Plan &amp; Master Layout CADs</div>
      </div>

      <div class="doc-check-item" data-id="5">
        <div class="doc-checkbox"><i class="fa-solid fa-check"></i></div>
        <div class="doc-label">5. Proposed Room Inventory Breakdown &amp; Key Mix</div>
      </div>

      <div class="doc-check-item" data-id="6">
        <div class="doc-checkbox"><i class="fa-solid fa-check"></i></div>
        <div class="doc-label">6. Built-Up Area (BUA) &amp; FAR / FSI Schedule</div>
      </div>

      <div class="doc-check-item" data-id="7">
        <div class="doc-checkbox"><i class="fa-solid fa-check"></i></div>
        <div class="doc-label">7. Public Facilities Schedule (F&amp;B, Spa, Gym, Pool)</div>
      </div>

      <div class="doc-check-item" data-id="8">
        <div class="doc-checkbox"><i class="fa-solid fa-check"></i></div>
        <div class="doc-label">8. Banquet Hall &amp; Outdoor Lawn Capacity Data</div>
      </div>

      <div class="doc-check-item" data-id="9">
        <div class="doc-checkbox"><i class="fa-solid fa-check"></i></div>
        <div class="doc-label">9. Restaurant &amp; Specialty Bar Concept Brief</div>
      </div>

      <div class="doc-check-item" data-id="10">
        <div class="doc-checkbox"><i class="fa-solid fa-check"></i></div>
        <div class="doc-label">10. Micro-Market Corporate &amp; Leisure Demand Note</div>
      </div>

      <div class="doc-check-item" data-id="11">
        <div class="doc-checkbox"><i class="fa-solid fa-check"></i></div>
        <div class="doc-label">11. Competitive Comp-Set Benchmarking (ADR &amp; Occ)</div>
      </div>

      <div class="doc-check-item" data-id="12">
        <div class="doc-checkbox"><i class="fa-solid fa-check"></i></div>
        <div class="doc-label">12. 10-Year Viability Snapshot (Revenue, GOP, EBITDA)</div>
      </div>

      <div class="doc-check-item" data-id="13">
        <div class="doc-checkbox"><i class="fa-solid fa-check"></i></div>
        <div class="doc-label">13. Pre-Opening Capex Budget Breakdown (Ex-Land)</div>
      </div>

      <div class="doc-check-item" data-id="14">
        <div class="doc-checkbox"><i class="fa-solid fa-check"></i></div>
        <div class="doc-label">14. Project Construction &amp; Fit-Out Timeline</div>
      </div>

      <div class="doc-check-item" data-id="15">
        <div class="doc-checkbox"><i class="fa-solid fa-check"></i></div>
        <div class="doc-label">15. Statutory Approvals Status (T&amp;CP, MOEF, Fire NOC)</div>
      </div>

      <div class="doc-check-item" data-id="16">
        <div class="doc-checkbox"><i class="fa-solid fa-check"></i></div>
        <div class="doc-label">16. Government Tourism Policy Subsidy Eligibility</div>
      </div>

      <div class="doc-check-item" data-id="17">
        <div class="doc-checkbox"><i class="fa-solid fa-check"></i></div>
        <div class="doc-label">17. Developer / Owner Background &amp; Corporate Profile</div>
      </div>

      <div class="doc-check-item" data-id="18">
        <div class="doc-checkbox"><i class="fa-solid fa-check"></i></div>
        <div class="doc-label">18. Financing Structure (Promoter Equity &amp; Bank Debt)</div>
      </div>

      <div class="doc-check-item" data-id="19">
        <div class="doc-checkbox"><i class="fa-solid fa-check"></i></div>
        <div class="doc-label">19. Preferred Operating Model (Franchise / HMA / Lease)</div>
      </div>

    </div>

  </div>
</section>

<!-- =========================================================
     7. ADVISORY CTA BANNER
========================================================= -->
<section class="advisory-cta-section">
  <div class="container">
    <div class="cta-box">
      <div class="cta-content">
        <span class="cta-tag"><i class="fa-solid fa-handshake-angle"></i> SPECIALIZED CONTRACT NEGOTIATION</span>
        <h3>Ready to Audit an LOI or Negotiate a Brand Term Sheet?</h3>
        <p>
          Our senior hotel asset managers benchmark proposed fee stacks against prevailing market rates, draft custom Performance Tests, and protect your long-term equity during bilateral brand negotiations.
        </p>
      </div>
      <div class="cta-buttons">
        <a href="{{ Route::has('brand.expert-review') ? route('brand.expert-review') : '#expert-review' }}" class="btn-hero-primary">
          <i class="fa-solid fa-file-signature"></i> Book Contract Audit
        </a>
        <a href="{{ Route::has('brand.brand-fit-score') ? route('brand.brand-fit-score') : '#brand-fit-score' }}" class="btn-hero-outline">
          <i class="fa-solid fa-bullseye"></i> Run Brand Fit Score
        </a>
      </div>
    </div>
  </div>
</section>

<!-- =========================================================
     8. JAVASCRIPT: AUTO-SCROLL NAV, SEARCH, FILTERS & CHECKLIST
========================================================= -->
<script>
(function() {
  'use strict';

  // 1. Auto-scroll active navigation tab into center view
  var activeTab = document.querySelector('.brand-nav-item.active');
  var brandNav = document.getElementById('brandNav');
  if (activeTab && brandNav) {
    var targetScroll = activeTab.offsetLeft - (brandNav.clientWidth / 2) + (activeTab.clientWidth / 2);
    brandNav.scrollTo({ left: targetScroll, behavior: 'smooth' });
  }

  // 2. Clause Category Filtering & Search
  var clausePills = document.querySelectorAll('.clause-pill');
  var clauseCards = document.querySelectorAll('.clause-item-card');
  var clauseSearchInput = document.getElementById('clauseSearchInput');

  clausePills.forEach(function(pill) {
    pill.addEventListener('click', function() {
      clausePills.forEach(function(p) { p.classList.remove('active'); });
      this.classList.add('active');
      applyClauseFilters();
    });
  });

  if (clauseSearchInput) {
    clauseSearchInput.addEventListener('input', applyClauseFilters);
  }

  function applyClauseFilters() {
    var activeFilter = document.querySelector('.clause-pill.active').getAttribute('data-filter');
    var query = clauseSearchInput ? clauseSearchInput.value.toLowerCase().trim() : '';

    clauseCards.forEach(function(card) {
      var category = card.getAttribute('data-category');
      var searchData = card.getAttribute('data-search') || '';
      var cardText = card.textContent.toLowerCase();

      var matchesFilter = (activeFilter === 'all') || (category === activeFilter);
      var matchesSearch = (query === '') || searchData.includes(query) || cardText.includes(query);

      card.style.display = (matchesFilter && matchesSearch) ? '' : 'none';
    });
  }

  // 3. Red Flags Case Study Accordions
  var exampleToggles = document.querySelectorAll('.example-toggle-btn');
  exampleToggles.forEach(function(btn) {
    btn.addEventListener('click', function(e) {
      e.stopPropagation();
      var targetId = this.getAttribute('data-target');
      var targetDrawer = document.getElementById(targetId);
      
      if (targetDrawer) {
        var isOpen = targetDrawer.classList.contains('active');
        if (isOpen) {
          targetDrawer.classList.remove('active');
          this.classList.remove('active');
          this.innerHTML = '<i class="fa-solid fa-chevron-down"></i> View Case Example';
        } else {
          targetDrawer.classList.add('active');
          this.classList.add('active');
          this.innerHTML = '<i class="fa-solid fa-chevron-up"></i> Hide Case Example';
        }
      }
    });
  });

  // 4. Interactive 19-Document Due Diligence Checklist Counter
  var docItems = document.querySelectorAll('.doc-check-item');
  var progressCountEl = document.getElementById('progressCount');
  var docsBarFillEl = document.getElementById('docsBarFill');

  docItems.forEach(function(item) {
    item.addEventListener('click', function() {
      this.classList.toggle('checked');
      updateDocProgress();
    });
  });

  function updateDocProgress() {
    var checkedItems = document.querySelectorAll('.doc-check-item.checked').length;
    var totalItems = docItems.length;
    var percent = Math.round((checkedItems / totalItems) * 100);

    if (progressCountEl) {
      progressCountEl.innerText = "Dossier Readiness: " + checkedItems + " of " + totalItems + " Items Prepared (" + percent + "%)";
    }
    if (docsBarFillEl) {
      docsBarFillEl.style.width = percent + "%";
    }
  }

})();
</script>

@endsection
