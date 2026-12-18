@extends('frontend.layouts.app')

@section('title', 'Hotel Brand Advisory - Independent vs Brand Decision')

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
  --bg-page: #f8f6f1;
  --card-bg: #ffffff;
  --border-light: #e6dfd1;
  --radius-sm: 8px;
  --radius-md: 14px;
  --radius-lg: 24px;
  --shadow-luxury: 0 20px 50px rgba(6, 30, 20, 0.08);
  --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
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
   2. HERO ROOT & FULL-BLEED LUXURY BANNER
========================================================= */
.brand-hero-root {
  position: relative;
  width: 100%;
  max-width: 100%;
  padding-top: 82px;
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
    url("https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=2200&q=80") center center/cover no-repeat;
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

.hero-image-frame {
  position: relative;
  width: 100%;
  max-width: 480px;
  border-radius: 18px;
  overflow: hidden;
  box-shadow: 0 25px 60px rgba(0, 0, 0, 0.45);
  border: 1px solid rgba(212, 175, 55, 0.3);
}

.hero-image-frame img {
  width: 100%;
  height: 320px;
  object-fit: cover;
  display: block;
  transition: transform 0.8s ease;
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
   4. HOTEL BRAND DECISION SECTION & LUXURY CARDS
========================================================= */
.brand-decision-section {
  position: relative;
  overflow: hidden;
  padding: 50px 0 70px;
  background: linear-gradient(180deg, #fffdfa 0%, #f7f3eb 50%, #fcfbf7 100%);
}

.brand-decision-section::before {
  content: "";
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(0, 0, 0, 0.02) 1px, transparent 1px),
    linear-gradient(90deg, rgba(0, 0, 0, 0.02) 1px, transparent 1px);
  background-size: 60px 60px;
  pointer-events: none;
}

.decision-head-center {
  text-align: center;
  max-width: 860px;
  margin: 0 auto 40px;
}

.decision-badge {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 6px 18px;
  background: #ffffff;
  border: 1px solid #ebd9c0;
  border-radius: 30px;
  font-family: var(--font-body);
  font-size: 12px;
  font-weight: 700;
  color: var(--forest);
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.04);
  margin-bottom: 12px;
  text-transform: uppercase;
  letter-spacing: 0.8px;
}

.decision-badge i {
  color: var(--gold-dark);
}

.decision-head-center h2 {
  font-family: var(--font-heading);
  font-size: clamp(1.75rem, 2.6vw, 2.35rem);
  line-height: 1.18;
  color: #123326;
  margin: 0 0 10px;
  font-weight: 700;
  letter-spacing: -0.01em;
}

.decision-head-center h2 span {
  color: var(--gold-dark);
  position: relative;
}

.decision-head-center p {
  font-family: var(--font-body);
  font-size: 14px;
  color: var(--ink-soft);
  line-height: 1.65;
  margin: 0;
}

/* =========================================================
   4. HOTEL BRAND DECISION SECTION: PATHWAY, STAKES & COMPASS
========================================================= */
.decision-executive-row {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 28px;
  margin-bottom: 45px;
}

/* --- Left: Advisory Pathway Card --- */
.advisory-pathway-card {
  position: relative;
  overflow: hidden;
  padding: 34px 32px;
  border-radius: 22px;
  background: linear-gradient(145deg, #0b3d2e 0%, #07261d 100%);
  box-shadow: 0 16px 40px rgba(7, 54, 41, 0.14);
  border: 1px solid rgba(212, 175, 55, 0.28);
  transition: var(--transition);
}

.advisory-pathway-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 22px 50px rgba(0, 0, 0, 0.22);
  border-color: rgba(212, 175, 55, 0.55);
}

.box-badge-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 14px;
}

.box-label-pill {
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.8px;
  padding: 4px 12px;
  border-radius: 20px;
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.15);
  color: #f4d67b;
  display: inline-flex;
  align-items: center;
  gap: 6px;
}

.box-label-pill.gold-pill {
  color: #f4d67b;
  border-color: rgba(212, 175, 55, 0.4);
  background: rgba(212, 175, 55, 0.14);
}

.box-step-count {
  font-family: var(--font-body);
  font-size: 11.5px;
  font-weight: 600;
  color: rgba(237, 248, 242, 0.7);
}

.box-title {
  font-size: 1.45rem;
  font-family: var(--font-heading);
  font-weight: 700;
  color: #ffffff;
  margin: 0 0 6px;
  line-height: 1.25;
}

.box-desc {
  font-family: var(--font-body);
  font-size: 13px;
  color: rgba(237, 248, 242, 0.75);
  margin: 0 0 22px;
  line-height: 1.5;
}

/* Pathway Steps Flow with Vertical Connector */
.pathway-steps {
  position: relative;
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.pathway-steps::before {
  content: "";
  position: absolute;
  top: 18px;
  bottom: 24px;
  left: 17px;
  width: 2px;
  background: linear-gradient(180deg, #d4af37 0%, rgba(212, 175, 55, 0.25) 100%);
  z-index: 1;
}

.pathway-step {
  display: flex;
  align-items: flex-start;
  gap: 15px;
  position: relative;
  z-index: 2;
}

.step-num-node {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background: linear-gradient(135deg, #d4af37, #f4d67b);
  color: #061912;
  font-family: var(--font-heading);
  font-weight: 800;
  font-size: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.3);
  border: 2px solid #0b3d2e;
}

.step-content {
  flex: 1;
  background: rgba(255, 255, 255, 0.04);
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 14px;
  padding: 12px 16px;
  transition: var(--transition);
}

.step-content:hover {
  background: rgba(255, 255, 255, 0.07);
  border-color: rgba(212, 175, 55, 0.35);
  transform: translateX(4px);
}

.step-tag {
  display: inline-block;
  font-size: 10px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.6px;
  color: #f4d67b;
  margin-bottom: 2px;
}

.step-content h4 {
  font-size: 13.5px;
  font-weight: 700;
  color: #ffffff;
  margin: 0 0 3px;
}

.step-content p {
  font-size: 12px;
  color: rgba(237, 248, 242, 0.82);
  line-height: 1.48;
  margin: 0;
}

/* --- Right: Financial Stakes Card --- */
.financial-stakes-card {
  position: relative;
  overflow: hidden;
  padding: 34px 32px;
  border-radius: 22px;
  background: linear-gradient(145deg, #092c21 0%, #061d16 100%);
  box-shadow: 0 16px 40px rgba(7, 54, 41, 0.14);
  border: 1px solid rgba(212, 175, 55, 0.28);
  transition: var(--transition);
}

.financial-stakes-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 22px 50px rgba(0, 0, 0, 0.22);
  border-color: rgba(212, 175, 55, 0.55);
}

.stakes-metrics-list {
  display: flex;
  flex-direction: column;
  gap: 13px;
}

.stake-metric-box {
  display: flex;
  align-items: center;
  gap: 18px;
  background: rgba(255, 255, 255, 0.04);
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 14px;
  padding: 14px 18px;
  transition: var(--transition);
}

.stake-metric-box:hover {
  background: rgba(255, 255, 255, 0.08);
  border-color: rgba(212, 175, 55, 0.35);
  transform: translateX(4px);
}

.stake-stat {
  min-width: 95px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding-right: 14px;
  border-right: 1px solid rgba(255, 255, 255, 0.1);
  text-align: center;
}

.stat-number {
  font-family: var(--font-heading);
  font-size: 23px;
  font-weight: 800;
  color: #f4d67b;
  line-height: 1;
  margin-bottom: 3px;
}

.stat-unit {
  font-size: 9.5px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  color: rgba(237, 248, 242, 0.7);
}

.stake-detail {
  flex: 1;
}

.stake-detail h4 {
  font-size: 13.5px;
  font-weight: 700;
  color: #ffffff;
  margin: 0 0 3px;
}

.stake-detail p {
  font-size: 12px;
  color: rgba(237, 248, 242, 0.82);
  line-height: 1.48;
  margin: 0;
}

/* =========================================================
   BOTTOM MODULE: DECISION COMPASS (COMPARATIVE MATRIX)
========================================================= */
.decision-compass-wrap {
  background: #ffffff;
  border: 1px solid #ebd9c0;
  border-radius: 24px;
  padding: 38px 34px;
  box-shadow: 0 16px 40px rgba(0, 0, 0, 0.05);
  margin-top: 20px;
}

.compass-header {
  text-align: center;
  max-width: 760px;
  margin: 0 auto 32px;
}

.compass-badge {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 5px 15px;
  border-radius: 20px;
  background: rgba(11, 61, 46, 0.08);
  color: #0b3d2e;
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.7px;
  margin-bottom: 10px;
}

.compass-badge i {
  color: var(--gold-dark);
}

.compass-header h3 {
  font-family: var(--font-heading);
  font-size: clamp(1.6rem, 2.3vw, 2.1rem);
  font-weight: 700;
  color: #123326;
  margin: 0 0 8px;
  letter-spacing: -0.01em;
}

.compass-header p {
  font-family: var(--font-body);
  font-size: 13.5px;
  color: #5a6b62;
  margin: 0;
  line-height: 1.55;
}

/* Split Grid with Central VS badge */
.compass-split-grid {
  position: relative;
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 32px;
  align-items: stretch;
}

.compass-vs-badge {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 44px;
  height: 44px;
  border-radius: 50%;
  background: linear-gradient(135deg, #d4af37, #f4d67b);
  color: #061912;
  font-family: var(--font-heading);
  font-weight: 800;
  font-size: 13px;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
  border: 3px solid #ffffff;
  z-index: 10;
}

.compass-col {
  border-radius: 20px;
  padding: 30px 28px;
  display: flex;
  flex-direction: column;
  transition: var(--transition);
}

.compass-col:hover {
  transform: translateY(-4px);
  box-shadow: 0 20px 45px rgba(0, 0, 0, 0.16);
}

.compass-col.brand-col {
  background: linear-gradient(145deg, #0b3d2e 0%, #072b20 100%);
  border: 1px solid rgba(212, 175, 55, 0.35);
}

.compass-col.independent-col {
  background: linear-gradient(145deg, #1b2822 0%, #121c17 100%);
  border: 1px solid rgba(212, 175, 55, 0.35);
}

.compass-col-header {
  display: flex;
  gap: 14px;
  align-items: flex-start;
  margin-bottom: 22px;
  padding-bottom: 16px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.compass-icon-badge {
  width: 48px;
  height: 48px;
  border-radius: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  flex-shrink: 0;
  box-shadow: 0 8px 18px rgba(0, 0, 0, 0.2);
}

.compass-icon-badge.brand-icon {
  background: linear-gradient(135deg, #d4af37, #f4d67b);
  color: #061912;
}

.compass-icon-badge.indep-icon {
  background: linear-gradient(135deg, #e6c564, #c99e32);
  color: #061912;
}

.compass-tag {
  font-size: 10.5px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.6px;
  color: #f4d67b;
  display: block;
}

.compass-tag.indep-tag {
  color: #e6c564;
}

.compass-header-text h4 {
  font-family: var(--font-heading);
  font-size: 1.35rem;
  font-weight: 700;
  color: #ffffff;
  margin: 3px 0 4px;
  line-height: 1.25;
}

.compass-header-text p {
  font-size: 12px;
  color: rgba(237, 248, 242, 0.72);
  margin: 0;
  line-height: 1.45;
}

.compass-criteria-list {
  display: flex;
  flex-direction: column;
  gap: 14px;
  margin-bottom: 22px;
  flex: 1;
}

.compass-criterion {
  display: flex;
  gap: 12px;
  align-items: flex-start;
}

.crit-check {
  width: 22px;
  height: 22px;
  border-radius: 50%;
  background: rgba(212, 175, 55, 0.2);
  color: #f4d67b;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 10px;
  flex-shrink: 0;
  margin-top: 2px;
}

.crit-check.indep-check {
  background: rgba(230, 197, 100, 0.2);
  color: #e6c564;
}

.crit-info h5 {
  font-size: 13px;
  font-weight: 700;
  color: #ffffff;
  margin: 0 0 3px;
}

.crit-info p {
  font-size: 12px;
  color: rgba(237, 248, 242, 0.82);
  line-height: 1.45;
  margin: 0;
}

.compass-footer-takeaway {
  margin-top: auto;
  padding: 12px 14px;
  border-radius: 12px;
  display: flex;
  gap: 10px;
  align-items: center;
  font-size: 12px;
  line-height: 1.45;
}

.brand-takeaway {
  background: rgba(212, 175, 55, 0.12);
  border: 1px solid rgba(212, 175, 55, 0.28);
  color: #f4d67b;
}

.indep-takeaway {
  background: rgba(255, 255, 255, 0.07);
  border: 1px solid rgba(255, 255, 255, 0.14);
  color: #e6c564;
}

/* =========================================================
   5. ANIMATED STATS SECTION
========================================================= */
.brand-stats-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
  margin-top: 20px;
}

.stat-box-card {
  position: relative;
  overflow: hidden;
  background: #ffffff;
  border-radius: 18px;
  padding: 28px 20px;
  text-align: center;
  border: 1px solid #ebd9c0;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
  transition: var(--transition);
}

.stat-box-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 18px 45px rgba(0, 0, 0, 0.1);
  border-color: #d4af37;
}

.stat-box-card .stat-icon {
  width: 54px;
  height: 54px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 14px;
  border-radius: 14px;
  background: linear-gradient(135deg, #0b3d2e, #157658);
  font-size: 22px;
  color: #ffffff;
  box-shadow: 0 10px 22px rgba(11, 77, 59, 0.2);
}

.stat-box-card h3 {
  font-size: clamp(1.85rem, 2.5vw, 2.3rem);
  font-family: var(--font-heading);
  font-weight: 700;
  color: #0b3d2e;
  margin: 0 0 4px;
  line-height: 1.1;
}

.stat-box-card p {
  font-family: var(--font-body);
  font-size: 13px;
  font-weight: 600;
  color: #5a6b62;
  margin: 0;
  line-height: 1.4;
}

/* =========================================================
   6. RESPONSIVE STYLING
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
  .floating-stat-badge.pos-top-left { left: 10px; }
  .floating-stat-badge.pos-bottom-right { right: 10px; }
  .brand-stats-grid {
    grid-template-columns: repeat(2, 1fr);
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
  .decision-head-center h2 {
    font-size: 1.65rem !important;
  }
  .decision-executive-row {
    grid-template-columns: 1fr;
    gap: 20px;
  }
  .compass-split-grid {
    grid-template-columns: 1fr;
    gap: 24px;
  }
  .compass-vs-badge {
    position: static;
    transform: none;
    margin: -6px auto;
  }
  .decision-compass-wrap {
    padding: 24px 16px;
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
  .brand-stats-grid {
    grid-template-columns: 1fr;
  }
}
</style>

<!-- =========================================================
     1. HERO ROOT: FULL-BLEED BANNER EXTENDING ALL THE WAY TO HEADER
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
            Research • Strategy • Brand Advisory
          </div>

          <h1>
            Should you operate <span>independently</span> or take a brand?
          </h1>

          <div class="hero-gold-line"></div>

          <p>
            A research-grade advisory built for hotel owners, developers, and investors evaluating franchise, management contracts, leases, revenue shares, or independent operation before signing any long-term agreement.
          </p>

          <!-- Equal Sized Action Buttons -->
          <div class="hero-action-buttons">
            <a href="{{ Route::has('brand.operating-models') ? route('brand.operating-models') : '#operating-models' }}" class="btn-hero-primary">
              View Operating Models <i class="fa-solid fa-arrow-right"></i>
            </a>
            <a href="{{ Route::has('brand.brand-fit-score') ? route('brand.brand-fit-score') : '#brand-fit-score' }}" class="btn-hero-outline">
              <i class="fa-solid fa-calculator"></i> Calculate Brand Fit
            </a>
          </div>

          <!-- 3 Key Features -->
          <div class="hero-features-row">
            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-chart-line"></i></div>
              <div>
                <h5>Research Backed</h5>
                <p>Verified insights</p>
              </div>
            </div>

            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-user-shield"></i></div>
              <div>
                <h5>Owner First</h5>
                <p>Zero brand bias</p>
              </div>
            </div>

            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-sack-dollar"></i></div>
              <div>
                <h5>Maximise ROI</h5>
                <p>Higher profitability</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Side Image Showcase -->
        <div class="brand-hero-right">
          <div class="hero-image-frame">
            <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=900&q=80" alt="Luxury Hotel Advisory">
            
            <div class="floating-stat-badge pos-top-left">
              <div class="badge-icon"><i class="fa-solid fa-hotel"></i></div>
              <div>
                <h4>500+ Keys</h4>
                <p>Evaluated</p>
              </div>
            </div>

            <div class="floating-stat-badge pos-bottom-right">
              <div class="badge-icon"><i class="fa-solid fa-scale-balanced"></i></div>
              <div>
                <h4>100% Owner First</h4>
                <p>Unbiased Guidance</p>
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
      <a href="{{ Route::has('brand.overview') ? route('brand.overview') : '#overview' }}" class="brand-nav-item {{ request()->routeIs('brand.overview') ? 'active' : (!request()->routeIs('brand.*') ? 'active' : '') }}">
        <i class="fa-solid fa-compass"></i> Overview
      </a>
      <a href="{{ Route::has('brand.operating-models') ? route('brand.operating-models') : '#operating-models' }}" class="brand-nav-item {{ request()->routeIs('brand.operating-models') ? 'active' : '' }}">
        <i class="fa-solid fa-diagram-project"></i> Operating Models
      </a>
      <a href="{{ Route::has('brand.who-controls-what') ? route('brand.who-controls-what') : '#who-controls-what' }}" class="brand-nav-item {{ request()->routeIs('brand.who-controls-what') ? 'active' : '' }}">
        <i class="fa-solid fa-sliders"></i> Who Controls What
      </a>
      <a href="{{ Route::has('brand.indian-brands') ? route('brand.indian-brands') : '#indian-brands' }}" class="brand-nav-item {{ request()->routeIs('brand.indian-brands') ? 'active' : '' }}">
        <i class="fa-solid fa-flag"></i> Indian Brands
      </a>
      <a href="{{ Route::has('brand.international-brands') ? route('brand.international-brands') : '#international-brands' }}" class="brand-nav-item {{ request()->routeIs('brand.international-brands') ? 'active' : '' }}">
        <i class="fa-solid fa-globe"></i> International Brands
      </a>
      <a href="{{ Route::has('brand.soft-brands') ? route('brand.soft-brands') : '#soft-brands' }}" class="brand-nav-item {{ request()->routeIs('brand.soft-brands') ? 'active' : '' }}">
        <i class="fa-solid fa-feather"></i> Soft Brands
      </a>
      <a href="{{ Route::has('brand.brand-fit-score') ? route('brand.brand-fit-score') : '#brand-fit-score' }}" class="brand-nav-item {{ request()->routeIs('brand.brand-fit-score') ? 'active' : '' }}">
        <i class="fa-solid fa-bullseye"></i> Brand Fit Score
      </a>
      <a href="{{ Route::has('brand.clauses-red-flags') ? route('brand.clauses-red-flags') : '#clauses-red-flags' }}" class="brand-nav-item {{ request()->routeIs('brand.clauses-red-flags') ? 'active' : '' }}">
        <i class="fa-solid fa-triangle-exclamation"></i> Clauses &amp; Red Flags
      </a>
      <a href="{{ Route::has('brand.expert-review') ? route('brand.expert-review') : '#expert-review' }}" class="brand-nav-item {{ request()->routeIs('brand.expert-review') ? 'active' : '' }}">
        <i class="fa-solid fa-user-check"></i> Expert Review
      </a>
    </div>
  </div>
</div>

<!-- =========================================================
     3. HOTEL BRAND DECISION SECTION
========================================================= -->
<section id="brandDecisionSection" class="brand-decision-section">
  <div class="container">

    <!-- Section Heading -->
    <div class="decision-head-center">
      <span class="decision-badge">
        <i class="fa-solid fa-crown"></i> Hotel Brand Advisory
      </span>
      <h2>Make the Right <span>Brand Decision</span> Before You Sign</h2>
      <p>Independent • Franchise • Management Contract • Soft Brand • Lease / Revenue Share</p>
    </div>

    <!-- PART 1: THE EVALUATION ROADMAP & THE FINANCIAL STAKES (Asymmetric 2-Column Row) -->
    <div class="decision-executive-row">
      
      <!-- Left: The Advisory Pathway (Process / Roadmap) -->
      <div class="advisory-pathway-card">
        <div class="box-badge-row">
          <span class="box-label-pill"><i class="fa-solid fa-compass"></i> Strategic Scope</span>
          <span class="box-step-count">3-Gate Evaluation</span>
        </div>
        <h3 class="box-title">How We Evaluate Your Asset</h3>
        <p class="box-desc">Every hotel property requires a tailored ownership framework before entering brand negotiations.</p>

        <div class="pathway-steps">
          <div class="pathway-step">
            <div class="step-num-node">01</div>
            <div class="step-content">
              <span class="step-tag">Operating Model Fit</span>
              <h4>Contract Structure Selection</h4>
              <p>Benchmarking Franchise vs. Hotel Management Contract (HMC) vs. Commercial Lease vs. Revenue Share against owner capital &amp; risk appetite.</p>
            </div>
          </div>

          <div class="pathway-step">
            <div class="step-num-node">02</div>
            <div class="step-content">
              <span class="step-tag">Micro-Market Positioning</span>
              <h4>Comp-Set &amp; Tier Validation</h4>
              <p>Auditing local competitor rates and feeder market demand to select between Indian Heritage, International Luxury, or Boutique Soft Brands.</p>
            </div>
          </div>

          <div class="pathway-step">
            <div class="step-num-node">03</div>
            <div class="step-content">
              <span class="step-tag">Owner Protection</span>
              <h4>Commercial &amp; Legal Safeguards</h4>
              <p>Negotiating strict performance termination thresholds, territorial radius exclusivity, and Brand Standards Manual (BSM) capex caps.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Right: The Financial & Risk Stakes (Metrics & Risk Callouts) -->
      <div class="financial-stakes-card">
        <div class="box-badge-row">
          <span class="box-label-pill gold-pill"><i class="fa-solid fa-chart-line"></i> The Financial Stakes</span>
          <span class="box-step-count">Balance Sheet Impact</span>
        </div>
        <h3 class="box-title">Why Your Decision Matters</h3>
        <p class="box-desc">Signing a hotel agreement commits your balance sheet across multiple market cycles.</p>

        <div class="stakes-metrics-list">
          
          <div class="stake-metric-box">
            <div class="stake-stat">
              <span class="stat-number">15–25</span>
              <span class="stat-unit">Years Lock-in</span>
            </div>
            <div class="stake-detail">
              <h4>Long-Term Legal Exposure</h4>
              <p>Management contracts often outlive ownership horizons. Without strict performance exit rights, owners remain locked into underperforming brands.</p>
            </div>
          </div>

          <div class="stake-metric-box">
            <div class="stake-stat">
              <span class="stat-number">+30%</span>
              <span class="stat-unit">Capex Delta</span>
            </div>
            <div class="stake-detail">
              <h4>Brand Standards vs. ADR Uplift</h4>
              <p>Rigid MEP, acoustic, and room fit-out specifications inflate per-key project capex by 20–35%. We verify whether projected ADR can justify the investment.</p>
            </div>
          </div>

          <div class="stake-metric-box">
            <div class="stake-stat">
              <span class="stat-number">8–14%</span>
              <span class="stat-unit">Top-Line Drag</span>
            </div>
            <div class="stake-detail">
              <h4>Cumulative Fee Erosion on NOI</h4>
              <p>Base management, incentive, marketing, tech, and loyalty program fees compress owner Net Operating Income unless offset by genuine room rate premiums.</p>
            </div>
          </div>

        </div>
      </div>

    </div>

    <!-- PART 2: THE DECISION COMPASS (Comparative Split Matrix: When To Brand vs When To Stay Independent) -->
    <div class="decision-compass-wrap">
      
      <div class="compass-header">
        <div class="compass-badge"><i class="fa-solid fa-scale-balanced"></i> Strategic Fit Matrix</div>
        <h3>The Decision Compass: Brand Affiliation vs. Independent Operation</h3>
        <p>A direct, objective comparison to determine whether your property requires a global brand engine or thrives independently.</p>
      </div>

      <div class="compass-split-grid">
        
        <!-- Left: Affiliate With Brand -->
        <div class="compass-col brand-col">
          <div class="compass-col-header">
            <div class="compass-icon-badge brand-icon">
              <i class="fa-solid fa-globe"></i>
            </div>
            <div class="compass-header-text">
              <span class="compass-tag">Global Distribution &amp; Scale</span>
              <h4>When A Brand Delivers Real Value</h4>
              <p>Ideal for institutional assets targeting international &amp; corporate demand</p>
            </div>
          </div>

          <div class="compass-criteria-list">
            <div class="compass-criterion">
              <div class="crit-check"><i class="fa-solid fa-check"></i></div>
              <div class="crit-info">
                <h5>High Inbound Corporate &amp; Airline RFP Demand</h5>
                <p>Gateway airport, metro CBD, and major business corridor locations where transient business travelers book exclusively through GDS &amp; corporate tie-ups.</p>
              </div>
            </div>

            <div class="compass-criterion">
              <div class="crit-check"><i class="fa-solid fa-check"></i></div>
              <div class="crit-info">
                <h5>Large Inventory (60+ Keys) Requiring Central SOPs</h5>
                <p>Properties that require standardized revenue management algorithms, central reservation conversion, and systematic global loyalty redemption.</p>
              </div>
            </div>

            <div class="compass-criterion">
              <div class="crit-check"><i class="fa-solid fa-check"></i></div>
              <div class="crit-info">
                <h5>Debt Covenants &amp; Structured Hospitality Financing</h5>
                <p>Projects where commercial banks, NBFCs, or private equity partners mandate an internationally rated brand operator for debt syndication.</p>
              </div>
            </div>
          </div>

          <div class="compass-footer-takeaway brand-takeaway">
            <i class="fa-solid fa-bullseye"></i>
            <span><strong>Target Outcome:</strong> Higher room volume, institutional exit valuation &amp; international trust.</span>
          </div>
        </div>

        <!-- VS Divider Badge -->
        <div class="compass-vs-badge">
          <span>VS</span>
        </div>

        <!-- Right: Stay Independent -->
        <div class="compass-col independent-col">
          <div class="compass-col-header">
            <div class="compass-icon-badge indep-icon">
              <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div class="compass-header-text">
              <span class="compass-tag indep-tag">Autonomy &amp; Margin Control</span>
              <h4>When Independence Wins</h4>
              <p>Ideal for boutique, experiential &amp; high-margin banquet properties</p>
            </div>
          </div>

          <div class="compass-criteria-list">
            <div class="compass-criterion">
              <div class="crit-check indep-check"><i class="fa-solid fa-check"></i></div>
              <div class="crit-info">
                <h5>Boutique, Heritage &amp; Eco-Resorts (&lt;40 Keys)</h5>
                <p>Properties built on distinct storytelling and high-touch personalized host hospitality, where OTAs and direct digital channels drive 85%+ bookings.</p>
              </div>
            </div>

            <div class="compass-criterion">
              <div class="crit-check indep-check"><i class="fa-solid fa-check"></i></div>
              <div class="crit-info">
                <h5>Large Banqueting &amp; Destination Wedding Venues</h5>
                <p>Assets where food &amp; beverage and social event revenues far exceed room revenues, driven entirely by localized promoter networks and community goodwill.</p>
              </div>
            </div>

            <div class="compass-criterion">
              <div class="crit-check indep-check"><i class="fa-solid fa-check"></i></div>
              <div class="crit-info">
                <h5>Maximum Net Operating Income (NOI) Retention</h5>
                <p>Owners who avoid the 8–14% cumulative brand royalty, marketing, and tech fee deduction, keeping all operational profits directly on the balance sheet.</p>
              </div>
            </div>
          </div>

          <div class="compass-footer-takeaway indep-takeaway">
            <i class="fa-solid fa-crown"></i>
            <span><strong>Target Outcome:</strong> Total operational control, agility, and maximum bottom-line profit retention.</span>
          </div>
        </div>

      </div>
    </div>

    <!-- =========================================================
         4. STATS SECTION WITH ANIMATED COUNTERS
    ========================================================= -->
    <div class="brand-stats-grid">
      <div class="stat-box-card">
        <div class="stat-icon"><i class="fa-solid fa-hotel"></i></div>
        <h3><span class="stat-counter" data-target="500">0</span>+</h3>
        <p>Projects Evaluated</p>
      </div>

      <div class="stat-box-card">
        <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
        <h3><span class="stat-counter" data-target="25">0</span>+</h3>
        <p>Years Experience</p>
      </div>

      <div class="stat-box-card">
        <div class="stat-icon"><i class="fa-solid fa-medal"></i></div>
        <h3><span class="stat-counter" data-target="98">0</span>%</h3>
        <p>Research Driven</p>
      </div>

      <div class="stat-box-card">
        <div class="stat-icon"><i class="fa-solid fa-shield-halved"></i></div>
        <h3><span class="stat-counter" data-target="100">0</span>%</h3>
        <p>Owner-First Advisory</p>
      </div>
    </div>

  </div>
</section>

<!-- =========================================================
     5. COUNTER & NAVIGATION INTERACTION JAVASCRIPT
========================================================= -->
<script>
(function() {
  'use strict';

  // Smooth Counter Animation on Scroll
  var counters = document.querySelectorAll('.stat-counter');
  if ('IntersectionObserver' in window) {
    var observer = new IntersectionObserver(function(entries, obs) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          var counter = entry.target;
          var target = parseInt(counter.getAttribute('data-target'), 10) || 0;
          var current = 0;
          var step = Math.max(1, Math.ceil(target / 60));
          var duration = 1200;
          var intervalTime = duration / (target / step);

          var timer = setInterval(function() {
            current += step;
            if (current >= target) {
              counter.innerText = target;
              clearInterval(timer);
            } else {
              counter.innerText = current;
            }
          }, Math.max(16, intervalTime));

          obs.unobserve(counter);
        }
      });
    }, { threshold: 0.3 });

    counters.forEach(function(c) {
      observer.observe(c);
    });
  } else {
    // Fallback if IntersectionObserver unsupported
    counters.forEach(function(c) {
      c.innerText = c.getAttribute('data-target');
    });
  }

  // Auto-scroll the active tab into view on page load
  var activeTab = document.querySelector('.brand-nav-item.active');
  var brandNav = document.getElementById('brandNav');
  if (activeTab && brandNav) {
    var targetScroll = activeTab.offsetLeft - (brandNav.clientWidth / 2) + (activeTab.clientWidth / 2);
    brandNav.scrollTo({ left: targetScroll, behavior: 'smooth' });
  }

})();
</script>

@endsection
