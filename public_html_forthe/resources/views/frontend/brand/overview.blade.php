@extends('frontend.layouts.app')

@section('title', 'Hotel Brand Intelligence Platform - Brand Comparison & Advisory')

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

/* Left Hero Elements */
.hero-badge-pill {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 5px 14px;
  background: rgba(20, 74, 48, 0.85);
  border: 1px solid rgba(212, 175, 55, 0.4);
  border-radius: 20px;
  color: #f7e4b2;
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 1px;
  text-transform: uppercase;
  margin-bottom: 12px;
  backdrop-filter: blur(10px);
}

.badge-pulse-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: #57d96f;
  box-shadow: 0 0 10px #57d96f;
}

/* Compact & Balanced Hero Title */
.brand-hero-left h1 {
  font-family: var(--font-heading);
  font-size: clamp(1.85rem, 3.2vw, 2.65rem);
  line-height: 1.15;
  font-weight: 700;
  color: #ffffff;
  margin: 0 0 10px 0;
  letter-spacing: -0.015em;
}

.brand-hero-left h1 span {
  color: var(--gold-light);
  font-style: italic;
}

.hero-gold-line {
  width: 120px;
  height: 3px;
  border-radius: 10px;
  margin: 0 0 14px 0;
  background: linear-gradient(90deg, #c99637, #f7de97, transparent);
}

.brand-hero-left p {
  font-family: var(--font-body);
  font-size: 0.95rem; /* 15px */
  line-height: 1.65;
  color: rgba(255, 255, 255, 0.88);
  margin-bottom: 22px;
  max-width: 640px;
}

/* Equalized Action Buttons */
.hero-action-buttons {
  display: flex;
  align-items: center;
  gap: 14px;
  flex-wrap: wrap;
  margin-bottom: 24px;
}

.btn-hero-primary,
.btn-hero-outline {
  position: relative;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  height: 48px;
  min-width: 210px;
  padding: 0 24px;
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
  font-size: 12px;
  font-weight: 700;
  margin: 0 0 2px 0;
}

.feature-mini-card p {
  color: rgba(255, 255, 255, 0.72);
  font-family: var(--font-body);
  font-size: 10.5px;
  margin: 0;
  line-height: 1.25;
}

/* Right Side Image Showcase */
.brand-hero-right {
  position: relative;
  display: flex;
  justify-content: center;
}

.hero-main-card {
  width: 100%;
  max-width: 440px;
  background: rgba(11, 61, 46, 0.88);
  border-radius: 22px;
  padding: 28px 26px;
  border: 1px solid rgba(212, 175, 55, 0.4);
  box-shadow: 0 25px 60px rgba(0, 0, 0, 0.45);
  backdrop-filter: blur(14px);
  -webkit-backdrop-filter: blur(14px);
  position: relative;
  overflow: hidden;
  transition: var(--transition);
}

.hero-main-card:hover {
  transform: translateY(-4px);
  border-color: rgba(212, 175, 55, 0.6);
  box-shadow: 0 30px 70px rgba(0, 0, 0, 0.55);
}

.hero-main-card::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 4px;
  background: linear-gradient(90deg, #0b3d2e, #157658, #d4af37);
}

.card-badge {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 5px 14px;
  border-radius: 30px;
  background: rgba(212, 175, 55, 0.2);
  border: 1px solid rgba(212, 175, 55, 0.5);
  color: var(--gold-light);
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.6px;
  margin-bottom: 14px;
}

.card-badge i {
  color: var(--gold);
}

.hero-main-card h3 {
  font-family: var(--font-heading);
  font-size: 1.55rem;
  color: #ffffff;
  margin: 0 0 8px;
  font-weight: 700;
  letter-spacing: -0.01em;
}

.hero-main-card p {
  color: rgba(255, 255, 255, 0.82);
  font-family: var(--font-body);
  font-size: 13px;
  line-height: 1.55;
  margin: 0 0 20px;
}

/* Progress Bars */
.progress-list {
  display: flex;
  flex-direction: column;
  gap: 14px;
}

.progress-item span {
  display: flex;
  justify-content: space-between;
  font-family: var(--font-body);
  font-size: 12px;
  font-weight: 700;
  color: #ffffff;
  margin-bottom: 5px;
}

.progress-item span strong {
  color: var(--gold-light);
}

.progress {
  width: 100%;
  height: 6px;
  background: rgba(255, 255, 255, 0.12);
  border-radius: 30px;
  overflow: hidden;
}

.fill {
  height: 100%;
  border-radius: 30px;
  background: linear-gradient(90deg, #d4af37, #f6dc97);
}

.fill-90 { width: 90%; }
.fill-82 { width: 82%; }
.fill-75 { width: 75%; }

/* Floating Stats Cards */
.floating-card {
  position: absolute;
  display: flex;
  align-items: center;
  gap: 12px;
  background: rgba(6, 28, 20, 0.95);
  border-radius: 14px;
  padding: 10px 14px;
  border: 1px solid rgba(212, 175, 55, 0.45);
  box-shadow: 0 16px 36px rgba(0, 0, 0, 0.4);
  backdrop-filter: blur(10px);
  animation: floatCard 5s ease-in-out infinite;
  transition: var(--transition);
  z-index: 4;
}

.floating-card i {
  width: 38px;
  height: 38px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #d4af37, #8f6d2b);
  color: #ffffff;
  font-size: 15px;
  flex-shrink: 0;
}

.floating-card strong {
  display: block;
  color: #ffffff;
  font-family: var(--font-heading);
  font-size: 1.25rem;
  font-weight: 700;
  line-height: 1.1;
}

.floating-card span {
  display: block;
  font-family: var(--font-body);
  color: var(--gold-light);
  font-size: 10.5px;
  font-weight: 600;
  margin-top: 2px;
}

.floating-left {
  left: -25px;
  bottom: 15px;
}

.floating-right {
  right: -20px;
  top: 15px;
}

@keyframes floatCard {
  0% { transform: translateY(0); }
  50% { transform: translateY(-8px); }
  100% { transform: translateY(0); }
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
  font-weight: 700;
  color: rgba(255, 255, 255, 0.88);
  cursor: pointer;
  white-space: nowrap;
  transition: var(--transition);
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.15);
  display: inline-flex;
  align-items: center;
  gap: 7px;
  flex-shrink: 0;
  text-decoration: none;
}

.brand-nav-item i {
  font-size: 12px;
  color: var(--gold);
  transition: var(--transition);
}

.brand-nav-item:hover {
  background: rgba(212, 175, 55, 0.22);
  color: var(--gold-light);
  border-color: rgba(212, 175, 55, 0.45);
}

.brand-nav-item.active {
  background: linear-gradient(135deg, #d4af37, #f4d67b);
  color: #061912 !important;
  border-color: var(--gold);
  box-shadow: 0 3px 14px rgba(212, 175, 55, 0.45);
}

.brand-nav-item.active i {
  color: #061912;
}

/* =========================================================
   4. BRAND OVERVIEW 2x2 DECISION CARDS
========================================================= */
.brand-overview-section {
  padding: 60px 0 75px;
  background: linear-gradient(180deg, #faf8f3 0%, #f4f0e6 100%);
  position: relative;
}

.brand-overview-section .container {
  max-width: 1240px;
  margin: auto;
  padding: 0 30px;
}

/* Section Heading */
.overview-heading-center {
  text-align: center;
  max-width: 860px;
  margin: 0 auto 45px;
}

.overview-tag {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: #ffffff;
  border: 1px solid #ebd9c0;
  border-radius: 30px;
  font-family: var(--font-body);
  font-size: 11.5px;
  font-weight: 700;
  color: var(--forest);
  padding: 6px 18px;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.04);
  margin-bottom: 12px;
  text-transform: uppercase;
  letter-spacing: 0.8px;
}

.overview-tag i {
  color: var(--gold-dark);
}

.overview-heading-center h2 {
  font-family: var(--font-heading);
  font-size: clamp(1.85rem, 2.8vw, 2.5rem);
  line-height: 1.18;
  color: #123326;
  margin: 0 0 10px;
  font-weight: 700;
  letter-spacing: -0.01em;
}

.overview-heading-center h2 span {
  color: var(--gold-dark);
}

.overview-heading-center p {
  font-family: var(--font-body);
  font-size: 14.5px;
  color: var(--ink-soft);
  line-height: 1.65;
  margin: 0;
}

/* 2-Column Grid */
.overview-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 26px;
  margin-bottom: 30px;
}

.overview-card {
  background: linear-gradient(155deg, #102e24 0%, #153b2f 100%);
  border: 1px solid rgba(199, 154, 46, 0.22);
  border-radius: 20px;
  padding: 32px 30px;
  transition: all 0.35s ease;
  position: relative;
  overflow: hidden;
  box-shadow: 0 16px 40px rgba(7, 24, 19, 0.25);
  display: flex;
  flex-direction: column;
}

.overview-card::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 0;
  height: 4px;
  background: linear-gradient(90deg, #c4973f, #e5c06b);
  transition: width 0.4s ease;
}

.overview-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 22px 55px rgba(7, 24, 19, 0.4);
  border-color: rgba(199, 154, 46, 0.5);
}

.overview-card:hover::before {
  width: 100%;
}

.overview-card-icon {
  width: 44px;
  height: 44px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #d4af37 0%, #b88618 100%);
  color: #0d281f;
  font-size: 18px;
  margin-bottom: 20px;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
  flex-shrink: 0;
}

.overview-card.alert-card .overview-card-icon {
  background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
  color: #ffffff;
  box-shadow: 0 6px 18px rgba(220, 38, 38, 0.35);
}

.overview-card h3 {
  margin: 0 0 20px;
  font-size: 1.35rem;
  font-weight: 700;
  color: #ffffff;
  font-family: var(--font-heading);
  letter-spacing: -0.01em;
  transition: var(--transition);
}

.overview-card:hover h3 {
  color: #e5c06b;
}

.overview-card ul {
  margin: 0;
  padding: 0;
  list-style: none;
}

.overview-card ul li {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  margin-bottom: 16px;
  color: #d1ded8;
  font-family: var(--font-body);
  font-size: 13.5px;
  line-height: 1.6;
  transition: var(--transition);
}

.overview-card ul li strong {
  color: #ffffff;
  font-weight: 600;
}

.overview-card ul li:last-child {
  margin-bottom: 0;
}

.overview-card ul li i {
  color: #d4af37;
  font-size: 13.5px;
  margin-top: 4px;
  flex-shrink: 0;
  transition: var(--transition);
}

.overview-card ul li:hover {
  color: #ffffff;
  transform: translateX(4px);
}

.overview-card ul li:hover i {
  color: #f1cf7c;
}

/* Alert Card for 'When A Brand May Not Help' */
.overview-card.alert-card {
  border-color: rgba(239, 68, 68, 0.32);
}

.overview-card.alert-card::before {
  background: linear-gradient(90deg, #ef4444, #f87171);
}

.overview-card.alert-card:hover {
  border-color: rgba(239, 68, 68, 0.6);
  box-shadow: 0 22px 55px rgba(220, 38, 38, 0.15);
}

.overview-card.alert-card ul li i {
  color: #f87171;
}

.overview-card.alert-card ul li:hover i {
  color: #ef4444;
}

/* Educational Disclaimer Note */
.overview-note {
  background: var(--gold-pale);
  border: 1px solid var(--gold-border);
  border-radius: 12px;
  padding: 22px 26px;
  text-align: center;
  box-shadow: 0 6px 18px rgba(138, 91, 18, 0.06);
}

.overview-note p {
  margin: 0;
  color: #7A5A15;
  font-family: var(--font-body);
  font-size: 13px;
  line-height: 1.7;
}

.overview-note strong {
  color: var(--forest);
  font-weight: 700;
}

/* =========================================================
   5. RESPONSIVE OPTIMIZATIONS
========================================================= */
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
  .floating-card.floating-left { left: 5px; }
  .floating-card.floating-right { right: 5px; }
  .overview-grid {
    grid-template-columns: 1fr;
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
  .overview-heading-center h2 {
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
  .hero-main-card {
    padding: 22px 18px;
  }
  .floating-card {
    position: relative;
    left: auto;
    right: auto;
    top: auto;
    bottom: auto;
    width: 100%;
    margin-top: 14px;
    animation: none;
  }
  .overview-card {
    padding: 22px 20px;
  }
  .overview-note {
    padding: 18px;
  }
}

/* =========================================================
   EXECUTIVE PDF DOCUMENT STYLING SYSTEM (BRAND OVERVIEW)
========================================================= */
.pdf-overview-container {
  width: 100%;
  max-width: 1160px;
  margin: 0 auto;
}

/* 1. TOP HERO HEADER CARD (DARK GREEN) */
.pdf-hero-header {
  background: linear-gradient(135deg, #062319 0%, #0c3826 100%);
  border: 1px solid rgba(212, 175, 55, 0.28);
  border-radius: 16px;
  padding: 38px 42px;
  color: #ffffff;
  position: relative;
  overflow: hidden;
  box-shadow: 0 12px 30px rgba(6, 35, 25, 0.12);
}

.pdf-hero-badge {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: 11.5px;
  font-weight: 600;
  color: #d7c98d;
  background: rgba(212, 175, 55, 0.12);
  border: 1px solid rgba(212, 175, 55, 0.35);
  padding: 4px 14px;
  border-radius: 999px;
  margin-bottom: 14px;
}

.pdf-hero-title {
  font-family: var(--font-heading);
  font-size: 36px;
  font-weight: 700;
  color: #fff7dd;
  margin: 0 0 10px;
  line-height: 1.18;
  letter-spacing: 0.2px;
}

.pdf-hero-subtitle {
  font-size: 14.5px;
  line-height: 1.6;
  color: #b7c9b5;
  max-width: 720px;
  margin: 0 0 24px;
}

.pdf-jump-pills {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}

.pdf-jump-pill {
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.18);
  color: #e4efe7;
  padding: 8px 18px;
  border-radius: 999px;
  font-size: 13px;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.2s ease;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 6px;
}

.pdf-jump-pill:hover {
  background: rgba(212, 175, 55, 0.22);
  border-color: #d7c98d;
  color: #ffffff;
  transform: translateY(-1px);
}

/* SECTION HEADERS (01, 02, 03, 04) */
.pdf-section-block {
  margin-top: 48px;
  scroll-margin-top: 90px;
}

.pdf-section-tag {
  font-size: 11.5px;
  font-weight: 700;
  letter-spacing: 2px;
  color: var(--gold-dark);
  text-transform: uppercase;
  margin-bottom: 6px;
  display: block;
}

.pdf-section-title {
  font-family: var(--font-heading);
  font-size: 30px;
  font-weight: 700;
  color: var(--ink);
  margin: 0 0 22px;
  line-height: 1.25;
}

/* 01: 4 STEPS GRID */
.pdf-steps-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 18px;
}

.pdf-step-card {
  background: #ffffff;
  border: 1.5px solid var(--border-light);
  border-radius: 12px;
  padding: 22px 20px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
  transition: var(--transition);
  display: flex;
  flex-direction: column;
}

.pdf-step-card:hover {
  transform: translateY(-2px);
  border-color: var(--gold);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
}

.pdf-step-circle {
  width: 30px;
  height: 30px;
  border-radius: 50%;
  background: var(--forest);
  color: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 13px;
  font-weight: 700;
  margin-bottom: 16px;
}

.pdf-step-name {
  font-size: 16px;
  font-weight: 700;
  color: var(--ink);
  margin: 0 0 8px;
}

.pdf-step-desc {
  font-size: 13px;
  line-height: 1.55;
  color: var(--ink-soft);
  margin: 0;
}

/* 02: HIGHLIGHT / AUDIENCE GRID */
.pdf-audience-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 16px;
}

.pdf-audience-card {
  background: #ffffff;
  border: 1.5px solid var(--border-light);
  border-radius: 12px;
  padding: 20px 22px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
  display: flex;
  align-items: flex-start;
  gap: 16px;
  transition: var(--transition);
}

.pdf-audience-card:hover {
  transform: translateY(-2px);
  border-color: var(--gold);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
}

.pdf-audience-icon {
  font-size: 24px;
  color: var(--forest);
  width: 32px;
  flex-shrink: 0;
  margin-top: 2px;
}

.pdf-audience-info h4 {
  font-size: 15.5px;
  font-weight: 700;
  color: var(--ink);
  margin: 0 0 4px;
}

.pdf-audience-info p {
  font-size: 13px;
  color: var(--ink-soft);
  margin: 0;
  line-height: 1.45;
}

/* 03: COMPARISON BOXES (GREEN VS RED) */
.pdf-compare-boxes {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
}

.pdf-box-good {
  background: #edf7f1;
  border: 1.5px solid #c2e2cf;
  border-radius: 12px;
  padding: 22px 24px;
}

.pdf-box-tag-good {
  color: #12845a;
  font-size: 12.5px;
  font-weight: 800;
  letter-spacing: 0.5px;
  margin-bottom: 14px;
  text-transform: uppercase;
  display: flex;
  align-items: center;
  gap: 6px;
}

.pdf-box-bad {
  background: #fdf3f2;
  border: 1.5px solid #f6cfcc;
  border-radius: 12px;
  padding: 22px 24px;
}

.pdf-box-tag-bad {
  color: #c0392b;
  font-size: 12.5px;
  font-weight: 800;
  letter-spacing: 0.5px;
  margin-bottom: 14px;
  text-transform: uppercase;
  display: flex;
  align-items: center;
  gap: 6px;
}

.pdf-compare-item {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  padding: 10px 0;
  border-bottom: 1px solid rgba(0, 0, 0, 0.06);
}

.pdf-compare-item:last-child {
  border-bottom: none;
  padding-bottom: 0;
}

.pdf-compare-item-icon {
  font-size: 14px;
  margin-top: 3px;
  flex-shrink: 0;
}

.pdf-box-good .pdf-compare-item-icon {
  color: #12845a;
}

.pdf-box-bad .pdf-compare-item-icon {
  color: #c0392b;
}

.pdf-compare-item-content h5 {
  font-size: 14px;
  font-weight: 700;
  margin: 0 0 3px;
}

.pdf-box-good .pdf-compare-item-content h5 {
  color: #0b4d3b;
}

.pdf-box-bad .pdf-compare-item-content h5 {
  color: #8c261b;
}

.pdf-compare-item-content p {
  font-size: 12.5px;
  line-height: 1.45;
  color: var(--ink-soft);
  margin: 0;
}

/* 04: DARK GREEN EXPERT CONTAINER & RISK CARDS */
.pdf-expert-container {
  background: linear-gradient(135deg, #072b1e 0%, #0d3826 100%);
  border: 1px solid rgba(212, 175, 55, 0.28);
  border-radius: 16px;
  padding: 38px 40px;
  color: #ffffff;
  box-shadow: 0 14px 34px rgba(6, 35, 25, 0.16);
}

.pdf-expert-container .pdf-section-tag {
  color: #d7c98d;
}

.pdf-expert-container .pdf-section-title {
  color: #fff7dd;
  margin-bottom: 24px;
}

.pdf-risk-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
}

.pdf-risk-card {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.12);
  border-radius: 12px;
  padding: 22px 20px;
  display: flex;
  flex-direction: column;
}

.pdf-risk-stat {
  font-family: var(--font-heading);
  font-size: 38px;
  font-weight: 700;
  color: #d7c98d;
  line-height: 1;
  margin-bottom: 8px;
}

.pdf-risk-subtitle {
  font-size: 13.5px;
  font-weight: 700;
  color: #ffffff;
  margin-bottom: 6px;
}

.pdf-risk-desc {
  font-size: 12px;
  line-height: 1.5;
  color: #b7c9b5;
  margin: 0;
}

.pdf-risk-card.full-span {
  grid-column: span 3;
  margin-top: 4px;
}

/* Bottom CTA inside expert review */
.pdf-cta-box {
  background: #ffffff;
  border-radius: 12px;
  padding: 20px 26px;
  margin-top: 24px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 20px;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
}

.pdf-cta-left h4 {
  font-size: 16.5px;
  font-weight: 700;
  color: #0b4d3b;
  margin: 0 0 3px;
}

.pdf-cta-left p {
  font-size: 13px;
  color: var(--ink-soft);
  margin: 0;
}

.pdf-cta-btn {
  background: #082d1f;
  color: #ffffff;
  padding: 11px 24px;
  border-radius: 999px;
  text-decoration: none;
  font-size: 13px;
  font-weight: 700;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  transition: all 0.2s ease;
  white-space: nowrap;
}

.pdf-cta-btn:hover {
  background: #12845a;
  color: #ffffff;
  transform: translateY(-2px);
  box-shadow: 0 4px 14px rgba(18, 132, 90, 0.3);
}

.disclaimer-card {
  background: #fbf9f4;
  border: 1px solid #e8dec8;
  border-left: 4px solid var(--gold);
  border-radius: 10px;
  padding: 18px 22px;
  font-size: 12.5px;
  line-height: 1.6;
  color: var(--ink-soft);
}

/* PDF Document Responsive Rules */
@media (max-width: 991px) {
  .pdf-steps-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  .pdf-risk-grid {
    grid-template-columns: 1fr;
  }
  .pdf-risk-card.full-span {
    grid-column: span 1;
  }
  .pdf-cta-box {
    flex-direction: column;
    align-items: flex-start;
  }
  .pdf-cta-btn {
    width: 100%;
    justify-content: center;
  }
}

@media (max-width: 680px) {
  .pdf-hero-header {
    padding: 26px 20px;
  }
  .pdf-hero-title {
    font-size: 26px;
  }
  .pdf-steps-grid {
    grid-template-columns: 1fr;
  }
  .pdf-audience-grid {
    grid-template-columns: 1fr;
  }
  .pdf-compare-boxes {
    grid-template-columns: 1fr;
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

  <!-- HERO BANNER CONTENT -->
  <section class="brand-hero-content" id="brandHeroBanner">
    <div class="container">
      <div class="brand-hero-wrapper">
        
        <!-- Left Content -->
        <div class="brand-hero-left">
          <div class="hero-badge-pill">
            <span class="badge-pulse-dot"></span>
            Hotel Brand Intelligence Platform
          </div>

          <h1>
            Find the <span>Perfect Hotel Brand</span> For Your Next Project
          </h1>

          <div class="hero-gold-line"></div>

          <p>
            Compare franchise opportunities, management contracts, independent hotels, soft brands and international hotel companies through one premium decision platform built exclusively for hotel owners, developers and investors.
          </p>

          <!-- Equal Sized Action Buttons -->
          <div class="hero-action-buttons">
            <a href="{{ Route::has('brand.operating-models') ? route('brand.operating-models') : '#operating-models' }}" class="btn-hero-primary">
              Compare Brands <i class="fa-solid fa-arrow-right"></i>
            </a>
            <a href="{{ Route::has('brand.brand-fit-score') ? route('brand.brand-fit-score') : '#brand-fit-score' }}" class="btn-hero-outline">
              <i class="fa-solid fa-calculator"></i> Brand Fit Score
            </a>
          </div>

          <!-- 3 Key Features -->
          <div class="hero-features-row">
            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-hotel"></i></div>
              <div>
                <h5>200+ Brands</h5>
                <p>Database indexed</p>
              </div>
            </div>

            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-scale-balanced"></i></div>
              <div>
                <h5>100% Owner First</h5>
                <p>Zero brand bias</p>
              </div>
            </div>

            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
              <div>
                <h5>Investment Ready</h5>
                <p>Advisory reports</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Side Interactive Showcase -->
        <div class="brand-hero-right">
          <div class="hero-main-card">
            <div class="card-badge">
              <i class="fa-solid fa-crown"></i>
              Premium Decision
            </div>

            <h3>Brand Comparison</h3>
            <p>
              Compare ownership, franchise, management contract and independent hotel models.
            </p>

            <div class="progress-list">
              <div class="progress-item">
                <span><span>Independent</span> <strong>90%</strong></span>
                <div class="progress">
                  <div class="fill fill-90"></div>
                </div>
              </div>

              <div class="progress-item">
                <span><span>Franchise</span> <strong>75%</strong></span>
                <div class="progress">
                  <div class="fill fill-75"></div>
                </div>
              </div>

              <div class="progress-item">
                <span><span>Management</span> <strong>82%</strong></span>
                <div class="progress">
                  <div class="fill fill-82"></div>
                </div>
              </div>
            </div>
          </div>

          <!-- Floating Stat Badges -->
          <div class="floating-card floating-left">
            <i class="fa-solid fa-building"></i>
            <div>
              <strong>150+</strong>
              <span>Brands Compared</span>
            </div>
          </div>

          <div class="floating-card floating-right">
            <i class="fa-solid fa-chart-line"></i>
            <div>
              <strong>95%</strong>
              <span>Decision Accuracy</span>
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
      <a href="{{ Route::has('brand.overview') ? route('brand.overview') : (Route::has('brand') ? route('brand') : '#overview') }}" class="brand-nav-item active">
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
      <a href="{{ Route::has('brand.expert-review') ? route('brand.expert-review') : '#expert-review' }}" class="brand-nav-item">
        <i class="fa-solid fa-user-check"></i> Expert Review
      </a>
    </div>
  </div>
</div>

<!-- =========================================================
     3. BRAND OVERVIEW EXECUTIVE PDF DOCUMENT SYSTEM
========================================================= -->
<section class="brand-overview-section" style="padding: 40px 0 70px;">
  <div class="container">
    <div class="pdf-overview-container">

      <!-- =========================================================
           TOP HERO HEADER (DARK GREEN CARD WITH 4 JUMP PILLS)
      ========================================================= -->
      <div class="pdf-hero-header">
        <span class="pdf-hero-badge">
          <i class="fa-solid fa-crown"></i> Hotel Brand Advisory Framework
        </span>
        <h1 class="pdf-hero-title">Owner-First Brand Advisory &amp; Decision Framework</h1>
        <p class="pdf-hero-subtitle">
          Evaluate franchise agreements, hotel management contracts (HMC), independent models, soft brands, and international chains with institutional clarity before signing any LOI.
        </p>

        <!-- 4 Quick Jump Navigation Pills -->
        <div class="pdf-jump-pills">
          <a href="#brand-scope" class="pdf-jump-pill">1 · Advisory Scope</a>
          <a href="#brand-stakes" class="pdf-jump-pill">2 · The Financial Stakes</a>
          <a href="#brand-matrix" class="pdf-jump-pill">3 · Brand Fit Matrix</a>
          <a href="#brand-review" class="pdf-jump-pill">4 · Pre-LOI Review</a>
        </div>
      </div>

      <!-- =========================================================
           01 · CORE ADVISORY DECISIONS
      ========================================================= -->
      <div class="pdf-section-block" id="brand-scope">
        <span class="pdf-section-tag">01 · CORE ADVISORY DECISIONS</span>
        <h2 class="pdf-section-title">Four Pillars That Determine Long-Term Owner Value</h2>

        <!-- 4 Step Cards Grid -->
        <div class="pdf-steps-grid">
          <!-- Step 1 -->
          <div class="pdf-step-card">
            <div class="pdf-step-circle">1</div>
            <h3 class="pdf-step-name">Operating Model</h3>
            <p class="pdf-step-desc">Evaluate Franchise vs Hotel Management Contract (HMC), Lease, or Revenue Share models based on owner risk appetite.</p>
          </div>

          <!-- Step 2 -->
          <div class="pdf-step-card">
            <div class="pdf-step-circle">2</div>
            <h3 class="pdf-step-name">Comp-Set Fit</h3>
            <p class="pdf-step-desc">Align property with International Luxury, Indian Heritage, or Boutique Soft Brand suited to local micro-market demand.</p>
          </div>

          <!-- Step 3 -->
          <div class="pdf-step-card">
            <div class="pdf-step-circle">3</div>
            <h3 class="pdf-step-name">Contract Shield</h3>
            <p class="pdf-step-desc">Safeguard territorial radius exclusivity, performance termination covenants, and mandatory PIP capex limits.</p>
          </div>

          <!-- Step 4 -->
          <div class="pdf-step-card">
            <div class="pdf-step-circle">4</div>
            <h3 class="pdf-step-name">Governance Rights</h3>
            <p class="pdf-step-desc">Retain critical owner oversight across key staff hiring, procurement, bank accounts, and annual budget approvals.</p>
          </div>
        </div>
      </div>

      <!-- =========================================================
           02 · THE FINANCIAL & COMMERCIAL STAKES
      ========================================================= -->
      <div class="pdf-section-block" id="brand-stakes">
        <span class="pdf-section-tag">02 · THE FINANCIAL &amp; COMMERCIAL STAKES</span>
        <h2 class="pdf-section-title">Key Metrics &amp; Risks Before Entering a Brand Lock-In</h2>

        <div class="pdf-audience-grid">
          <!-- Card 1 -->
          <div class="pdf-audience-card">
            <div class="pdf-audience-icon">
              <i class="fa-solid fa-calendar-check"></i>
            </div>
            <div class="pdf-audience-info">
              <h4>10 to 25 Years Commitment</h4>
              <p>Management agreements lock your asset for decades with severe liquidated exit penalties.</p>
            </div>
          </div>

          <!-- Card 2 -->
          <div class="pdf-audience-card">
            <div class="pdf-audience-icon">
              <i class="fa-solid fa-percent"></i>
            </div>
            <div class="pdf-audience-info">
              <h4>8% to 14% Gross Revenue Fees</h4>
              <p>Base, incentive, marketing, CRS, and loyalty fees take a direct share of top-line cashflow.</p>
            </div>
          </div>

          <!-- Card 3 -->
          <div class="pdf-audience-card">
            <div class="pdf-audience-icon">
              <i class="fa-solid fa-network-wired"></i>
            </div>
            <div class="pdf-audience-info">
              <h4>CRS &amp; Global Corporate RFPs</h4>
              <p>Access to global loyalty distribution networks, GDS systems, and corporate travel contracts.</p>
            </div>
          </div>

          <!-- Card 4 -->
          <div class="pdf-audience-card">
            <div class="pdf-audience-icon">
              <i class="fa-solid fa-vault"></i>
            </div>
            <div class="pdf-audience-info">
              <h4>Asset Liquidity &amp; Exit Multiples</h4>
              <p>Brand covenants dictate unencumbered debt refinancing, asset valuation, and buyer transfer rights.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- =========================================================
           03 · STRATEGIC ALIGNMENT MATRIX (GREEN VS RED BOXES)
      ========================================================= -->
      <div class="pdf-section-block" id="brand-matrix">
        <span class="pdf-section-tag">03 · STRATEGIC ALIGNMENT MATRIX</span>
        <h2 class="pdf-section-title">When Brand Affiliation Accelerates Value vs When To Stay Independent</h2>

        <div class="pdf-compare-boxes">
          <!-- Good Box (Green) -->
          <div class="pdf-box-good">
            <div class="pdf-box-tag-good">
              <i class="fa-solid fa-circle-check"></i> When A Brand Strongly Accelerates ROI
            </div>

            <div class="pdf-compare-item">
              <i class="fa-solid fa-check pdf-compare-item-icon"></i>
              <div class="pdf-compare-item-content">
                <h5>Corporate &amp; Inbound Hubs</h5>
                <p>Gateway metro assets reliant on business travelers and international loyalty redemption.</p>
              </div>
            </div>

            <div class="pdf-compare-item">
              <i class="fa-solid fa-check pdf-compare-item-icon"></i>
              <div class="pdf-compare-item-content">
                <h5>Institutional &amp; Debt Mandate</h5>
                <p>Banking partners, NBFCs, and PE equity funds mandating an established tier-1 operator.</p>
              </div>
            </div>

            <div class="pdf-compare-item">
              <i class="fa-solid fa-check pdf-compare-item-icon"></i>
              <div class="pdf-compare-item-content">
                <h5>Turnkey Systems &amp; SOPs</h5>
                <p>First-time hospitality developers seeking institutional training, central procurement, and revenue tech.</p>
              </div>
            </div>

            <div class="pdf-compare-item">
              <i class="fa-solid fa-check pdf-compare-item-icon"></i>
              <div class="pdf-compare-item-content">
                <h5>Dense Comp-Set Markets</h5>
                <p>High-supply corridors where brand recognition delivers immediate booking conversion over local rivals.</p>
              </div>
            </div>
          </div>

          <!-- Bad Box (Red / Alert) -->
          <div class="pdf-box-bad">
            <div class="pdf-box-tag-bad">
              <i class="fa-solid fa-triangle-exclamation"></i> When To Stay Independent Or Choose Soft Brand
            </div>

            <div class="pdf-compare-item">
              <i class="fa-solid fa-xmark pdf-compare-item-icon"></i>
              <div class="pdf-compare-item-content">
                <h5>Banquet &amp; Wedding Driven</h5>
                <p>Local social event and wedding assets powered by promoter goodwill, not global CRS distribution.</p>
              </div>
            </div>

            <div class="pdf-compare-item">
              <i class="fa-solid fa-xmark pdf-compare-item-icon"></i>
              <div class="pdf-compare-item-content">
                <h5>Sub-40 Key Boutique Assets</h5>
                <p>Experiential eco-resorts, wellness retreats, and heritage villas where rigid brand standardization erodes charm.</p>
              </div>
            </div>

            <div class="pdf-compare-item">
              <i class="fa-solid fa-xmark pdf-compare-item-icon"></i>
              <div class="pdf-compare-item-content">
                <h5>Fee vs ADR Disconnect</h5>
                <p>Micro-destinations where strong standalone positioning yields top ADR without incurring 10%+ ongoing fees.</p>
              </div>
            </div>

            <div class="pdf-compare-item">
              <i class="fa-solid fa-xmark pdf-compare-item-icon"></i>
              <div class="pdf-compare-item-content">
                <h5>Governance Control Retention</h5>
                <p>Owners who want direct daily authority over hiring, purchasing, vendor contracts, and marketing spend.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- =========================================================
           04 · PRE-LOI INDEPENDENT AUDIT (DARK GREEN CONTAINER)
      ========================================================= -->
      <div class="pdf-section-block" id="brand-review">
        <div class="pdf-expert-container">
          <span class="pdf-section-tag">04 · PRE-LOI INDEPENDENT AUDIT</span>
          <h2 class="pdf-section-title">Independent Pre-Signature Contract Audit &amp; Advisory</h2>

          <!-- Risk Stats Grid -->
          <div class="pdf-risk-grid">
            <!-- Stat 1 -->
            <div class="pdf-risk-card">
              <div class="pdf-risk-stat">15–25</div>
              <div class="pdf-risk-subtitle">Years locked in</div>
              <p class="pdf-risk-desc">HMC contracts lock operations with restrictive termination conditions.</p>
            </div>

            <!-- Stat 2 -->
            <div class="pdf-risk-card">
              <div class="pdf-risk-stat">8–14%</div>
              <div class="pdf-risk-subtitle">Cumulative brand fees</div>
              <p class="pdf-risk-desc">Base, incentive, marketing, CRS and loyalty fees paid directly from revenue.</p>
            </div>

            <!-- Stat 3 -->
            <div class="pdf-risk-card">
              <div class="pdf-risk-stat">100%</div>
              <div class="pdf-risk-subtitle">Owner capex burden</div>
              <p class="pdf-risk-desc">Brands mandate periodic PIP renovations funded entirely by the property owner.</p>
            </div>

            <!-- Stat 4 (Full Span) -->
            <div class="pdf-risk-card full-span">
              <div class="pdf-risk-stat">Zero</div>
              <div class="pdf-risk-subtitle">Commercial bias</div>
              <p class="pdf-risk-desc">Our advisory is 100% owner-first. We represent your balance sheet, not brand development sales quotas.</p>
            </div>
          </div>

          <!-- Bottom CTA Box Inside Expert Review Container -->
          <div class="pdf-cta-box">
            <div class="pdf-cta-left">
              <h4>Review Your Draft LOI or Brand Proposal</h4>
              <p>Get an independent review of proposed fees, territorial radius exclusivity, and performance exit clauses.</p>
            </div>
            <a href="{{ Route::has('brand.expert-review') ? route('brand.expert-review') : '#expert-review' }}" class="pdf-cta-btn">
              Book Pre-LOI Review <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- Legal Advisory Disclaimer -->
      <div class="disclaimer-card" style="margin-top: 36px;">
        <strong><i class="fa-solid fa-circle-exclamation"></i> Research &amp; Advisory Confidence:</strong> Brand families, positioning tiers, and standards are referenced from official brand manuals and public industry disclosures. Commercial terms such as base fees, incentive fees, capex uplift, minimum keys, lock-ins, and performance tests are project-specific and require direct confirmation from the brand. This guidance is educational and should not replace professional legal, commercial, or financial advisory.
      </div>

    </div>
  </div>
</section>

<!-- =========================================================
     5. AUTO-SCROLL NAVIGATION JAVASCRIPT
========================================================= -->
<script>
(function() {
  'use strict';
  // Auto-scroll the active tab into center view on load
  var activeTab = document.querySelector('.brand-nav-item.active');
  var brandNav = document.getElementById('brandNav');
  if (activeTab && brandNav) {
    var targetScroll = activeTab.offsetLeft - (brandNav.clientWidth / 2) + (activeTab.clientWidth / 2);
    brandNav.scrollTo({ left: targetScroll, behavior: 'smooth' });
  }
})();
</script>

@endsection
