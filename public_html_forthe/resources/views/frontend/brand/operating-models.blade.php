@extends('frontend.layouts.app')

@section('title', 'Hotel Operating Models - 10 Ways to Operate a Hotel')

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
   4. APPLE-GRADE OPERATING MODEL SECTION & COMPARATOR
========================================================= */
.operating-model-section {
  padding: 60px 0 90px;
  background: #fbfbfd;
  position: relative;
}

.operating-model-section .container {
  max-width: 1360px;
  margin: auto;
  padding: 0 24px;
}

/* Section Header - Apple Clean Minimalist */
.section-heading {
  text-align: center;
  max-width: 860px;
  margin: 0 auto 40px;
}

.section-tag {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: #ffffff;
  border: 1px solid #d2d2d7;
  border-radius: 30px;
  font-family: var(--font-body);
  font-size: 11.5px;
  font-weight: 700;
  color: #123326;
  padding: 5px 16px;
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
  margin-bottom: 12px;
  text-transform: uppercase;
  letter-spacing: 0.8px;
}

.section-tag i {
  color: var(--gold-dark);
}

.section-heading h2 {
  font-family: var(--font-heading);
  font-size: clamp(2rem, 3vw, 2.75rem);
  line-height: 1.15;
  color: #111111;
  margin: 0 0 12px;
  font-weight: 700;
  letter-spacing: -0.02em;
}

.section-heading h2 span {
  color: var(--gold-dark);
}

.section-heading p {
  font-family: var(--font-body);
  font-size: 15px;
  color: #6e6e73;
  line-height: 1.6;
  margin: 0;
}

/* Apple Toolbar: View Switcher & Filters */
.apple-toolbar-wrapper {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 16px;
  margin-bottom: 35px;
  flex-wrap: wrap;
}

/* Segmented Control Switcher */
.apple-view-toggle {
  display: inline-flex;
  background: #ebebed;
  padding: 4px;
  border-radius: 30px;
  box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.06);
}

.apple-toggle-btn {
  border: none;
  background: transparent;
  padding: 8px 20px;
  border-radius: 24px;
  font-family: var(--font-body);
  font-size: 13px;
  font-weight: 600;
  color: #6e6e73;
  cursor: pointer;
  transition: all 0.25s ease;
  display: inline-flex;
  align-items: center;
  gap: 8px;
}

.apple-toggle-btn.active {
  background: #ffffff;
  color: #111111;
  font-weight: 700;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.apple-toggle-btn i {
  font-size: 12px;
}

/* Category Filter Pills */
.apple-filter-pills {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
  align-items: center;
}

.apple-filter-pill {
  padding: 7px 16px;
  border-radius: 20px;
  font-family: var(--font-body);
  font-size: 12px;
  font-weight: 600;
  background: #ffffff;
  border: 1px solid #d2d2d7;
  color: #424245;
  cursor: pointer;
  transition: all 0.2s ease;
}

.apple-filter-pill:hover {
  border-color: #123326;
  color: #123326;
}

.apple-filter-pill.active {
  background: #123326;
  color: #ffffff;
  border-color: #123326;
  box-shadow: 0 4px 12px rgba(18, 51, 38, 0.15);
}

/* =========================================================
   APPLE COMPARATOR MATRIX TABLE
========================================================= */
.apple-comparator-root {
  display: block;
}

.apple-matrix-card {
  background: #ffffff;
  border-radius: 24px;
  border: 1px solid #e5e5ea;
  box-shadow: 0 12px 40px rgba(0, 0, 0, 0.04);
  overflow: hidden;
  margin-bottom: 45px;
}

.apple-table-wrap {
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
}

.apple-matrix-table {
  width: 100%;
  border-collapse: collapse;
  min-width: 980px;
  text-align: left;
}

/* Table Header Row (Model Selectors) */
.matrix-header-cell {
  padding: 28px 24px 24px;
  vertical-align: top;
  border-bottom: 2px solid #e5e5ea;
}

.matrix-header-cell.label-col {
  width: 22%;
  background: #fbfbfd;
  border-right: 1px solid #f0f0f2;
}

.matrix-header-cell.label-col .header-prompt {
  font-size: 11px;
  text-transform: uppercase;
  font-weight: 700;
  color: #86868b;
  letter-spacing: 0.6px;
  margin-bottom: 4px;
  display: block;
}

.matrix-header-cell.label-col h3 {
  font-family: var(--font-heading);
  font-size: 1.45rem;
  color: #111111;
  margin: 0;
  font-weight: 700;
}

.matrix-header-cell.model-col {
  width: 26%;
  border-left: 1px solid #f0f0f2;
  background: #ffffff;
}

/* Apple Dropdown Selector */
.apple-select-wrap {
  margin-bottom: 16px;
}

.apple-select {
  width: 100%;
  padding: 10px 14px;
  border-radius: 12px;
  border: 1.5px solid #d2d2d7;
  background: #fbfbfd;
  font-family: var(--font-body);
  font-size: 13.5px;
  font-weight: 700;
  color: #123326;
  cursor: pointer;
  outline: none;
  transition: all 0.2s ease;
  appearance: none;
  background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2386868b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
  background-repeat: no-repeat;
  background-position: right 14px center;
  background-size: 14px;
  padding-right: 36px;
}

.apple-select:focus,
.apple-select:hover {
  border-color: #0b3d2e;
  background-color: #ffffff;
  box-shadow: 0 4px 14px rgba(11, 61, 46, 0.08);
}

.col-model-badge {
  display: inline-block;
  font-size: 10.5px;
  font-weight: 700;
  text-transform: uppercase;
  padding: 3px 10px;
  border-radius: 20px;
  letter-spacing: 0.5px;
  margin-bottom: 8px;
}

.col-model-badge.rec { background: rgba(22, 163, 74, 0.12); color: #15803d; }
.col-model-badge.pop { background: rgba(212, 175, 55, 0.18); color: #8a5b12; }
.col-model-badge.prem { background: rgba(147, 51, 234, 0.12); color: #7e22ce; }
.col-model-badge.fix { background: rgba(11, 61, 46, 0.12); color: #0b3d2e; }

.col-model-tagline {
  font-size: 12.5px;
  color: #6e6e73;
  line-height: 1.45;
  margin: 0;
}

/* Category Section Header Row */
.matrix-group-row td {
  background: #f5f5f7;
  padding: 12px 24px;
  font-family: var(--font-body);
  font-size: 11.5px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.8px;
  color: #123326;
  border-top: 1px solid #e5e5ea;
  border-bottom: 1px solid #e5e5ea;
}

.matrix-group-row td i {
  color: var(--gold-dark);
  margin-right: 6px;
}

/* Spec Rows */
.matrix-spec-row {
  border-bottom: 1px solid #f0f0f2;
}

.matrix-spec-row:last-child {
  border-bottom: none;
}

.matrix-spec-row:hover {
  background: #fafafc;
}

.matrix-spec-cell {
  padding: 16px 24px;
  vertical-align: top;
  font-family: var(--font-body);
  font-size: 13px;
  line-height: 1.5;
  color: #333336;
}

.matrix-spec-cell.label-cell {
  background: #fbfbfd;
  font-weight: 700;
  color: #111111;
  border-right: 1px solid #f0f0f2;
}

.matrix-spec-cell.label-cell .spec-subtext {
  display: block;
  font-size: 11px;
  font-weight: 400;
  color: #86868b;
  margin-top: 2px;
}

.matrix-spec-cell.data-cell {
  border-left: 1px solid #f0f0f2;
}

/* Spec Pills */
.spec-pill {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 3px 10px;
  border-radius: 20px;
  font-size: 11.5px;
  font-weight: 700;
}

.spec-pill.green { background: rgba(22, 163, 74, 0.12); color: #15803d; }
.spec-pill.orange { background: rgba(217, 119, 6, 0.12); color: #b45309; }
.spec-pill.red { background: rgba(220, 38, 38, 0.12); color: #dc2626; }
.spec-pill.neutral { background: #f0f0f2; color: #424245; }

/* =========================================================
   APPLE GRID VIEW (ALL 10 MODELS)
========================================================= */
.apple-grid-root {
  display: none; /* Toggled via JS */
}

.apple-grid-root.active {
  display: block;
}

.apple-cards-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 26px;
}

.apple-model-card {
  background: #ffffff;
  border-radius: 20px;
  border: 1px solid #e5e5ea;
  padding: 30px 28px;
  box-shadow: 0 6px 24px rgba(0, 0, 0, 0.03);
  transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
  display: flex;
  flex-direction: column;
  position: relative;
}

.apple-model-card:hover {
  transform: translateY(-5px);
  border-color: #d4af37;
  box-shadow: 0 18px 45px rgba(11, 61, 46, 0.09);
}

.card-top-meta {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 12px;
}

.card-cat-label {
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  color: #86868b;
  letter-spacing: 0.6px;
}

.apple-badge {
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.apple-badge.rec { background: rgba(22, 163, 74, 0.12); color: #15803d; }
.apple-badge.pop { background: rgba(212, 175, 55, 0.18); color: #8a5b12; }
.apple-badge.prem { background: rgba(147, 51, 234, 0.12); color: #7e22ce; }
.apple-badge.fix { background: rgba(11, 61, 46, 0.12); color: #0b3d2e; }
.apple-badge.rev { background: rgba(2, 132, 199, 0.12); color: #0284c7; }

.apple-model-card h3 {
  font-family: var(--font-heading);
  font-size: 1.45rem;
  color: #111111;
  margin: 0 0 10px;
  font-weight: 700;
  line-height: 1.25;
}

.apple-best-for {
  background: #fbfbfd;
  border-left: 3px solid #0b3d2e;
  padding: 10px 14px;
  border-radius: 8px;
  font-size: 12.5px;
  color: #424245;
  line-height: 1.5;
  margin-bottom: 16px;
}

.apple-best-for strong {
  color: #111111;
}

/* 3-Pill Quick Spec Bar */
.apple-specs-bar {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 8px;
  background: #f5f5f7;
  border-radius: 12px;
  padding: 10px 12px;
  margin-bottom: 18px;
}

.spec-bar-item {
  text-align: center;
}

.spec-bar-item span {
  display: block;
  font-size: 10px;
  font-weight: 700;
  text-transform: uppercase;
  color: #86868b;
  margin-bottom: 2px;
}

.spec-bar-item strong {
  font-size: 12.5px;
  color: #111111;
}

.spec-bar-item strong.green { color: #15803d; }
.spec-bar-item strong.orange { color: #b45309; }
.spec-bar-item strong.red { color: #dc2626; }

/* Real world benchmark chips */
.apple-benchmarks {
  margin-bottom: 16px;
}

.bench-title {
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  color: #86868b;
  margin-bottom: 6px;
  letter-spacing: 0.5px;
}

.bench-chips {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
}

.bench-chip {
  background: #fbfbfd;
  border: 1px solid #e5e5ea;
  border-radius: 6px;
  padding: 4px 8px;
  font-size: 11.5px;
  color: #333336;
}

/* Advantages & Watchouts in Card */
.apple-card-bullets {
  display: flex;
  flex-direction: column;
  gap: 8px;
  margin-bottom: 20px;
  flex: 1;
}

.bullet-item {
  display: flex;
  align-items: flex-start;
  gap: 8px;
  font-size: 12.5px;
  color: #424245;
  line-height: 1.45;
}

.bullet-item i.check { color: #15803d; margin-top: 3px; font-size: 12px; }
.bullet-item i.warn { color: #b45309; margin-top: 3px; font-size: 12px; }

/* Card Compare CTA */
.apple-card-cta {
  margin-top: auto;
  padding-top: 14px;
  border-top: 1px solid #f0f0f2;
}

.btn-compare-action {
  width: 100%;
  padding: 9px 14px;
  background: #f5f5f7;
  border: 1px solid #d2d2d7;
  border-radius: 10px;
  color: #123326;
  font-family: var(--font-body);
  font-size: 12.5px;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.2s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

.btn-compare-action:hover {
  background: #123326;
  color: #ffffff;
  border-color: #123326;
}

/* Bottom Disclaimer Note */
.operating-note {
  margin-top: 45px;
  background: #ffffff;
  border: 1px solid #e5e5ea;
  border-radius: 16px;
  padding: 22px 26px;
  display: flex;
  gap: 16px;
  align-items: flex-start;
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
}

.operating-note i {
  font-size: 22px;
  color: var(--gold-dark);
  margin-top: 2px;
  flex-shrink: 0;
}

.operating-note p {
  margin: 0;
  color: #6e6e73;
  font-family: var(--font-body);
  font-size: 12.5px;
  line-height: 1.65;
}

.operating-note strong {
  color: #111111;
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
  .floating-stat-badge.pos-top-left { left: 10px; }
  .floating-stat-badge.pos-bottom-right { right: 10px; }
  .operating-grid,
  .apple-cards-grid {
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
  .section-heading h2 {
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
  .apple-toolbar-wrapper {
    flex-direction: column;
    align-items: stretch;
  }
  .apple-view-toggle {
    width: 100%;
    justify-content: center;
  }
  .apple-toggle-btn {
    flex: 1;
    justify-content: center;
  }
  .apple-filter-pills {
    justify-content: center;
  }
  .apple-model-card {
    padding: 22px 18px;
  }
  .operating-note {
    flex-direction: column;
    gap: 10px;
    padding: 18px;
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
            Operating Model Advisory • 10 Frameworks
          </div>

          <h1>
            Hotel Operating Models &amp; <span>Commercial Structures</span>
          </h1>

          <div class="hero-gold-line"></div>

          <p>
            Evaluate independent self-operation, franchise agreements, hotel management contracts (HMC), leases, revenue shares, soft brand collections, and third-party white-label operators before committing your capital.
          </p>

          <!-- Equal Sized Action Buttons -->
          <div class="hero-action-buttons">
            <a href="#operating-grid" class="btn-hero-primary">
              Explore 10 Models <i class="fa-solid fa-arrow-down"></i>
            </a>
            <a href="{{ Route::has('brand.brand-fit-score') ? route('brand.brand-fit-score') : '#brand-fit-score' }}" class="btn-hero-outline">
              <i class="fa-solid fa-calculator"></i> Calculate Brand Fit
            </a>
          </div>

          <!-- 3 Key Features -->
          <div class="hero-features-row">
            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-scale-balanced"></i></div>
              <div>
                <h5>Owner Control</h5>
                <p>Rights &amp; Approval</p>
              </div>
            </div>

            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-hand-holding-dollar"></i></div>
              <div>
                <h5>EBITDA Impact</h5>
                <p>Fee Transparency</p>
              </div>
            </div>

            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-shield-halved"></i></div>
              <div>
                <h5>Exit Flexibility</h5>
                <p>Lock-in Protections</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Side Image Showcase -->
        <div class="brand-hero-right">
          <div class="hero-image-frame">
            <img src="https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=900&q=80" alt="Hotel Operating Models">
            
            <div class="floating-stat-badge pos-top-left">
              <div class="badge-icon"><i class="fa-solid fa-diagram-project"></i></div>
              <div>
                <h4>10 Models</h4>
                <p>Side-by-Side Analysis</p>
              </div>
            </div>

            <div class="floating-stat-badge pos-bottom-right">
              <div class="badge-icon"><i class="fa-solid fa-user-shield"></i></div>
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
      <a href="{{ Route::has('brand.overview') ? route('brand.overview') : (Route::has('brand') ? route('brand') : '#overview') }}" class="brand-nav-item">
        <i class="fa-solid fa-compass"></i> Overview
      </a>
      <a href="{{ Route::has('brand.operating-models') ? route('brand.operating-models') : '#operating-models' }}" class="brand-nav-item active">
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
     3. 10 OPERATING MODELS - APPLE-GRADE COMPARATOR & SHOWCASE
========================================================= -->
<section class="operating-model-section" id="operating-grid">
  <div class="container">

    <!-- Section Heading -->
    <div class="section-heading">
      <span class="section-tag">
        <i class="fa-solid fa-layer-group"></i>
        Operating Model Architecture
      </span>
      <h2>10 Ways to <span>Operate a Hotel</span></h2>
      <p>
        Compare owner control, financial commitment, brand distribution, and risk profile side-by-side. Conducted like Apple compares its product lineup.
      </p>
    </div>

    <!-- Apple-Style Toolbar: View Switcher & Filters -->
    <div class="apple-toolbar-wrapper">
      
      <!-- Apple Segmented Control View Switcher -->
      <div class="apple-view-toggle">
        <button type="button" class="apple-toggle-btn active" id="btnToggleCompare" onclick="setOperatingView('compare')">
          <i class="fa-solid fa-table-columns"></i> Compare Models
        </button>
        <button type="button" class="apple-toggle-btn" id="btnToggleGrid" onclick="setOperatingView('grid')">
          <i class="fa-solid fa-grip"></i> Browse All 10 Models
        </button>
      </div>

      <!-- Category Filter Pills -->
      <div class="apple-filter-pills" id="categoryFilterPills">
        <button type="button" class="apple-filter-pill active" data-category="all" onclick="filterModelsByCategory('all')">
          All Models (10)
        </button>
        <button type="button" class="apple-filter-pill" data-category="independent" onclick="filterModelsByCategory('independent')">
          Independent (3)
        </button>
        <button type="button" class="apple-filter-pill" data-category="brand" onclick="filterModelsByCategory('brand')">
          Brand Affiliation (4)
        </button>
        <button type="button" class="apple-filter-pill" data-category="lease" onclick="filterModelsByCategory('lease')">
          Lease &amp; Revenue (2)
        </button>
        <button type="button" class="apple-filter-pill" data-category="distribution" onclick="filterModelsByCategory('distribution')">
          Distribution (1)
        </button>
      </div>

    </div>

    <!-- =========================================================
         VIEW 1: APPLE-STYLE SIDE-BY-SIDE MATRIX COMPARATOR
    ========================================================= -->
    <div class="apple-comparator-root" id="appleCompareMatrix">
      <div class="apple-matrix-card">
        <div class="apple-table-wrap">
          <table class="apple-matrix-table">
            <thead>
              <tr class="matrix-header-row">
                <th class="matrix-header-cell label-col">
                  <span class="header-prompt">Side-by-Side</span>
                  <h3>Compare Specs</h3>
                  <p style="font-size: 12px; color: #86868b; margin: 6px 0 0; line-height: 1.45;">
                    Select any models below to benchmark commercial trade-offs.
                  </p>
                </th>

                <!-- Col 1 Selector -->
                <th class="matrix-header-cell model-col">
                  <div class="apple-select-wrap">
                    <select id="modelSelect1" class="apple-select" onchange="updateComparatorColumn(1, this.value)">
                      <!-- Populated via JS -->
                    </select>
                  </div>
                  <div id="colMeta1"></div>
                </th>

                <!-- Col 2 Selector -->
                <th class="matrix-header-cell model-col">
                  <div class="apple-select-wrap">
                    <select id="modelSelect2" class="apple-select" onchange="updateComparatorColumn(2, this.value)">
                      <!-- Populated via JS -->
                    </select>
                  </div>
                  <div id="colMeta2"></div>
                </th>

                <!-- Col 3 Selector -->
                <th class="matrix-header-cell model-col">
                  <div class="apple-select-wrap">
                    <select id="modelSelect3" class="apple-select" onchange="updateComparatorColumn(3, this.value)">
                      <!-- Populated via JS -->
                    </select>
                  </div>
                  <div id="colMeta3"></div>
                </th>
              </tr>
            </thead>
            <tbody id="matrixTableBody">
              <!-- Dynamically populated spec rows via JS -->
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- =========================================================
         VIEW 2: APPLE CARDS GRID VIEW (ALL 10 MODELS)
    ========================================================= -->
    <div class="apple-grid-root" id="appleBrowseGrid">
      <div class="apple-cards-grid" id="appleCardsContainer">
        <!-- Rendered dynamically via JS with filter categories -->
      </div>
    </div>

    <!-- Bottom Disclaimer Note -->
    <div class="operating-note">
      <i class="fa-solid fa-circle-info"></i>
      <p>
        <strong>Research &amp; Commercial Advisory Notice:</strong>
        Operating model frameworks and benchmark terms shown above are referenced from hospitality industry standards. Actual commercial terms (base fees, incentive fees, minimum guarantees, lock-in periods, PIP cycles, and performance termination tests) are project-specific and subject to direct negotiation.
      </p>
    </div>

  </div>
</section>

<!-- =========================================================
     JAVASCRIPT: APPLE COMPARATOR ENGINE & MODEL DATASET
========================================================= -->
<script>
(function() {
  'use strict';

  // 10 Operating Models Master Dataset
  var modelsData = [
    {
      id: 1,
      num: "01",
      name: "Independent Self-Operation",
      badge: "Recommended",
      badgeClass: "rec",
      category: "independent",
      tagline: "Total owner sovereignty with direct guest relationships and zero corporate fees.",
      bestFor: "Strong local market, owner with hospitality experience, properties where brand distribution value is limited.",
      control: "100% Full",
      controlClass: "green",
      cost: "Zero Brand Fees",
      costClass: "green",
      lockin: "Nil (Permanent Freedom)",
      lockinClass: "green",
      authority: "100% Owner Autonomy across pricing, staffing, and civil design",
      gmAppointment: "Directly hired & managed by property owner",
      brandEquity: "100% Owner Owned private asset equity",
      feeStructure: "Zero royalties, zero marketing fees, zero PIP fees",
      lockinPeriod: "None (Owner retains 100% asset liquidity)",
      capex: "Owner Discretion — No mandatory brand standard fit-outs",
      pipRequirement: "None — Refurbishment when owner decides",
      distribution: "Local sales, direct website & OTAs (18–25% commission)",
      idealKeys: "Under 40 keys, boutique retreats & heritage assets",
      benchmarks: ["Pandav Hotels", "Family Palaces", "Jungle Lodges", "Boutique Villas"],
      advantage: "Full operational and pricing flexibility without corporate bureaucracy.",
      watchout: "High reliance on OTA commissions; owner must build sales & staffing pipelines."
    },
    {
      id: 2,
      num: "02",
      name: "Independent with Consultant Support",
      badge: "Expert Guided",
      badgeClass: "prem",
      category: "independent",
      tagline: "Owner retains 100% equity while deploying specialized pre-opening & revenue retainers.",
      bestFor: "Owners wanting full asset control but lacking specialized revenue management or pre-opening expertise.",
      control: "High (Owner Led)",
      controlClass: "green",
      cost: "Low (Retainer Basis)",
      costClass: "green",
      lockin: "Flexible (1–2 Years)",
      lockinClass: "green",
      authority: "Owner retains final approval on all operational & commercial decisions",
      gmAppointment: "Owner hires GM with advisory screening & recruitment support",
      brandEquity: "100% Owner Owned private asset equity",
      feeStructure: "Fixed monthly retainer or project-based advisory milestone fees",
      lockinPeriod: "12 to 24 month renewable consulting agreements",
      capex: "Owner Discretion — Targeted advisory recommendations only",
      pipRequirement: "None — Advisory quality audits without mandates",
      distribution: "Independent booking engine, channel manager & corporate tie-ups",
      idealKeys: "30 to 80 keys seeking institutional operational SOPs",
      benchmarks: ["HVS", "Horwath HTL", "Hotelivate Advisors", "Revenue Consultancies"],
      advantage: "Targeted expertise where gaps exist without 15-year encumbering covenants.",
      watchout: "Consultant advises only; execution accountability remains with the on-ground GM."
    },
    {
      id: 3,
      num: "03",
      name: "Franchise / Brand Standards",
      badge: "Popular Model",
      badgeClass: "pop",
      category: "brand",
      tagline: "Harness global CRS distribution & loyalty engines while managing daily operations.",
      bestFor: "Brand-conscious business markets, select-service & mid-market hotels with active owner management.",
      control: "Medium (Owner Operates)",
      controlClass: "orange",
      cost: "6–10% Rooms Rev",
      costClass: "orange",
      lockin: "10–15 Years",
      lockinClass: "orange",
      authority: "Owner manages daily operations subject to Brand Standards Manual (BSM)",
      gmAppointment: "Owner hires GM, subject to brand interview & qualification approval",
      brandEquity: "Licensee to international/national trademark",
      feeStructure: "Royalty (3–5%) + Marketing & Loyalty Assessment (3–5% Rooms Rev)",
      lockinPeriod: "10 to 15 years with liquidated damage clauses",
      capex: "Strict BSM Compliance — Mandatory civil, MEP & FF&E specifications",
      pipRequirement: "Mandatory Product Improvement Plan (PIP) audits every 5–7 years",
      distribution: "Global GDS, Central Reservation System (CRS) & Brand Loyalty Programs",
      idealKeys: "60 to 150 keys in tier-1/tier-2 business & gateway hubs",
      benchmarks: ["Holiday Inn Express", "Fairfield by Marriott", "Hampton by Hilton", "Ramada"],
      advantage: "Instant international consumer trust and global corporate RFP booking volume.",
      watchout: "Rigid brand capex mandates and recurring franchise fee deductions."
    },
    {
      id: 4,
      num: "04",
      name: "Management Contract (HMC)",
      badge: "Premium Hotels",
      badgeClass: "prem",
      category: "brand",
      tagline: "Turnkey institutional operations by global hospitality chains for marquee assets.",
      bestFor: "Upscale, upper-upscale & 5-star luxury properties where owner prefers institutional operators.",
      control: "Low–Medium (Chain Managed)",
      controlClass: "orange",
      cost: "Base + Incentive Fees",
      costClass: "orange",
      lockin: "15–25 Years",
      lockinClass: "red",
      authority: "Operator exercises broad operational control within approved annual budgets",
      gmAppointment: "Operator appoints GM and key department heads",
      brandEquity: "Operated under global marquee chain brand",
      feeStructure: "Base Fee (2–4% Total Rev) + Incentive Fee (6–10% Gross Operating Profit)",
      lockinPeriod: "15 to 25 operating years with strict termination tests",
      capex: "High Luxury Specifications — Full adherence to international standards",
      pipRequirement: "Mandatory FF&E Reserve fund (3–5% of revenue) & periodic upgrades",
      distribution: "Global luxury consortia, airline contracts, GDS & worldwide loyalty members",
      idealKeys: "100+ keys in gateway cities, major conventions & luxury leisure hubs",
      benchmarks: ["Taj / Vivanta", "Marriott / Westin", "Grand Hyatt", "Novotel / Pullman"],
      advantage: "World-class institutional operational execution, F&B excellence, and high ADR yield.",
      watchout: "Owner relinquishes operational control; high centralized system overhead fees."
    },
    {
      id: 5,
      num: "05",
      name: "Lease Model",
      badge: "Fixed Income",
      badgeClass: "fix",
      category: "lease",
      tagline: "Passive institutional rental yields with zero operational, labor, or market occupancy risk.",
      bestFor: "Real estate developers and passive investors seeking guaranteed predictable returns.",
      control: "Low (Operator Tenant)",
      controlClass: "red",
      cost: "Predictable Rent",
      costClass: "green",
      lockin: "10–20 Years",
      lockinClass: "red",
      authority: "Tenant operator holds full operational authority under commercial lease deed",
      gmAppointment: "Tenant operator appoints and manages all hotel personnel",
      brandEquity: "Asset leased to operator brand",
      feeStructure: "Guaranteed monthly rent paid to property owner (with periodic escalations)",
      lockinPeriod: "10 to 20 years commercial lease with lock-in covenants",
      capex: "Base Core & Shell provided by owner; fit-out per lease agreement terms",
      pipRequirement: "Handled by tenant operator under lease maintenance covenants",
      distribution: "Tenant operator's proprietary reservation & corporate network",
      idealKeys: "50 to 120 keys in high-density corporate commercial corridors",
      benchmarks: ["Lemon Tree Leased", "Ginger Corporate Leased", "Institutional City Hotels"],
      advantage: "Guaranteed monthly cash flow; zero exposure to hospitality market volatility.",
      watchout: "Risk tied directly to tenant solvency; owner misses out on peak market ADR upside."
    },
    {
      id: 6,
      num: "06",
      name: "Revenue Share Model",
      badge: "Performance Based",
      badgeClass: "rev",
      category: "lease",
      tagline: "Direct commercial alignment where operator shares top-line revenue risk and upside.",
      bestFor: "Owners seeking market upside participation while operator manages distribution & operations.",
      control: "Low–Medium (Operator Run)",
      controlClass: "orange",
      cost: "20–35% Gross Rev",
      costClass: "orange",
      lockin: "5–10 Years",
      lockinClass: "orange",
      authority: "Operator manages hotel operations within defined operational parameters",
      gmAppointment: "Operator recruits and oversees the on-site leadership team",
      brandEquity: "Operated under operator's regional or national brand umbrella",
      feeStructure: "Agreed percentage of Total Gross Revenue (or Minimum Guarantee + Rev Share)",
      lockinPeriod: "5 to 10 operating years with performance milestones",
      capex: "Pre-agreed civil & furniture inventory standards audited prior to launch",
      pipRequirement: "Periodic routine maintenance funded from operational cash flow",
      distribution: "Operator central sales engine, OTA optimization & corporate clusters",
      idealKeys: "40 to 90 keys in corporate suburbs and leisure destinations",
      benchmarks: ["Treebo / FabHotels Premium", "Minimum Guarantee Operators", "Regional Resort Chains"],
      advantage: "Aligned incentives: operator only maximizes earnings when total hotel revenue grows.",
      watchout: "Gross revenue definition must be audited strictly to prevent unauthorized discounting."
    },
    {
      id: 7,
      num: "07",
      name: "Hybrid / Managed Franchise",
      badge: "Flexible Model",
      badgeClass: "prem",
      category: "brand",
      tagline: "Marries global brand franchise visibility with agile third-party specialized management.",
      bestFor: "Brownfield conversion hotels wanting brand booking power backed by third-party staffing.",
      control: "Medium (Owner Oversight)",
      controlClass: "orange",
      cost: "Dual Fee Layer",
      costClass: "orange",
      lockin: "5–10 Years",
      lockinClass: "orange",
      authority: "Owner exercises strategic board governance; third-party operator executes",
      gmAppointment: "Third-party operator appoints GM subject to owner & brand consent",
      brandEquity: "Franchise brand flag with independent asset management",
      feeStructure: "Franchise fee to brand (4–6%) + Management fee to operator (3–5%)",
      lockinPeriod: "5 to 10 years with synchronized brand & management agreements",
      capex: "Compliance with brand franchise standards managed by operator",
      pipRequirement: "Managed through coordinated capital budget cycles",
      distribution: "Global brand GDS/CRS distribution coupled with regional sales pushes",
      idealKeys: "50 to 120 keys in conversion markets and regional commercial centers",
      benchmarks: ["Third-Party HMC + Brand Flag", "Cluster GM Programs", "Managed Franchise Packages"],
      advantage: "Significantly more agile and cost-effective than full luxury chain management contracts.",
      watchout: "Dual fee structure requires disciplined coordination to maintain profit margins."
    },
    {
      id: 8,
      num: "08",
      name: "Soft Brand / Collection",
      badge: "Boutique Choice",
      badgeClass: "pop",
      category: "brand",
      tagline: "Preserve standalone architectural identity while unlocking global chain loyalty members.",
      bestFor: "Character-rich boutique hotels, heritage palaces, luxury experiential resorts wishing to retain unique identity.",
      control: "Medium–High (Design Autonomy)",
      controlClass: "green",
      cost: "Standard Franchise",
      costClass: "orange",
      lockin: "10–15 Years",
      lockinClass: "orange",
      authority: "Owner maintains distinct property design, F&B concept, and operational culture",
      gmAppointment: "Owner appoints GM, meeting brand luxury qualification benchmarks",
      brandEquity: "Independent hotel name retained (e.g. 'Hotel Heritage, a Curio Collection hotel')",
      feeStructure: "Standard international brand franchise & marketing fee percentages",
      lockinPeriod: "10 to 15 years franchise commitment",
      capex: "Design-led audit — Flexible physical standards respecting architectural heritage",
      pipRequirement: "Focus on guest satisfaction scores (GSS) and brand quality audits",
      distribution: "Direct access to Marriott Bonvoy, Hilton Honors, or World of Hyatt guest loyalty pools",
      idealKeys: "35 to 100 distinctive boutique keys with high ADR potential",
      benchmarks: ["Autograph Collection", "Curio by Hilton", "The Unbound Collection", "Radisson Individuals"],
      advantage: "Preserves property independence and local soul while unlocking millions of loyalty members.",
      watchout: "High entry barrier for distinctive design; commercial fees equal standard franchise."
    },
    {
      id: 9,
      num: "09",
      name: "White Label / Third-Party Operator",
      badge: "India Focus",
      badgeClass: "fix",
      category: "independent",
      tagline: "Professional institutional operations executing entirely under the owner's private brand name.",
      bestFor: "Indian hotel owners wanting professional institutional operations under their own private brand name.",
      control: "Medium–High (Owner Private Brand)",
      controlClass: "green",
      cost: "3–6% Revenue",
      costClass: "green",
      lockin: "3–7 Years",
      lockinClass: "green",
      authority: "Owner owns the trademark and brand concept; operator provides back-of-house SOPs",
      gmAppointment: "Operator recruits GM with mandatory owner interview and approval",
      brandEquity: "100% Owner Owned private brand equity accumulation",
      feeStructure: "3–6% of Total Revenue (with optional incentive fee on GOP targets)",
      lockinPeriod: "3 to 7 operating years with flexible termination exit terms",
      capex: "Owner Discretion — Pragmatic, localized procurement without overseas mandates",
      pipRequirement: "Customized asset maintenance plans aligned with owner budget",
      distribution: "Independent GDS connection, OTA management & pan-India corporate sales representation",
      idealKeys: "40 to 110 keys across Indian state capitals & leisure clusters",
      benchmarks: ["ProMiller Management", "Beacon Sky", "Independent Indian HMCs"],
      advantage: "Owner builds long-term private brand enterprise equity without paying overseas royalty checks.",
      watchout: "Operator track records vary widely; transparent bank account protocols are essential."
    },
    {
      id: 10,
      num: "10",
      name: "Marketing & Distribution Affiliation",
      badge: "Distribution Only",
      badgeClass: "rec",
      category: "distribution",
      tagline: "Global luxury consortia & GDS reach with 100% management sovereignty.",
      bestFor: "Established independent luxury hotels seeking global luxury consortia visibility without operational interference.",
      control: "100% Full (Zero Interference)",
      controlClass: "green",
      cost: "Annual Dues + Booking Fee",
      costClass: "green",
      lockin: "1–3 Years",
      lockinClass: "green",
      authority: "100% Owner Sovereignty — Affiliation provides distribution representation only",
      gmAppointment: "100% Owner Discretion without external approvals",
      brandEquity: "100% Independent Standalone Luxury Property",
      feeStructure: "Annual membership fee + transaction fee per confirmed luxury booking",
      lockinPeriod: "1 to 3 years with clean annual renewal or exit options",
      capex: "Zero mandatory civil standards — Property must already meet luxury standards",
      pipRequirement: "Rigorous annual mystery guest quality inspections (minimum 85%+ score)",
      distribution: "Global luxury travel networks: Virtuoso, Amex Fine Hotels & Resorts, Signature",
      idealKeys: "20 to 80 ultra-luxury keys with strong standalone reputation",
      benchmarks: ["Leading Hotels (LHW)", "Preferred Hotels", "Small Luxury Hotels (SLH)", "Relais & Châteaux"],
      advantage: "Access to the world's most lucrative luxury travel agents with zero operating interference.",
      watchout: "No day-to-day operational support or recruitment provided; high mystery guest inspection bar."
    }
  ];

  // Global state
  var currentSelectedIds = [1, 3, 4]; // Default: Model 1, Model 3, Model 4

  // Populate Selectors
  function initSelectors() {
    for (var col = 1; col <= 3; col++) {
      var select = document.getElementById('modelSelect' + col);
      if (!select) continue;
      select.innerHTML = '';
      modelsData.forEach(function(m) {
        var opt = document.createElement('option');
        opt.value = m.id;
        opt.textContent = m.num + '. ' + m.name;
        if (m.id === currentSelectedIds[col - 1]) {
          opt.selected = true;
        }
        select.appendChild(opt);
      });
    }
  }

  // Render Comparator Column Meta
  function renderColMeta(col, model) {
    var metaEl = document.getElementById('colMeta' + col);
    if (!metaEl) return;
    metaEl.innerHTML = 
      '<span class="col-model-badge ' + model.badgeClass + '">' + model.badge + '</span>' +
      '<p class="col-model-tagline">' + model.tagline + '</p>';
  }

  // Render Comparator Table Rows
  function renderComparatorMatrix() {
    var m1 = modelsData.find(function(m) { return m.id === currentSelectedIds[0]; }) || modelsData[0];
    var m2 = modelsData.find(function(m) { return m.id === currentSelectedIds[1]; }) || modelsData[2];
    var m3 = modelsData.find(function(m) { return m.id === currentSelectedIds[2]; }) || modelsData[3];

    renderColMeta(1, m1);
    renderColMeta(2, m2);
    renderColMeta(3, m3);

    var rows = [
      // GROUP 1: GOVERNANCE & CONTROL
      { isGroup: true, title: '<i class="fa-solid fa-sliders"></i> 1. Ownership & Operational Governance' },
      { label: 'Operational Control', sub: 'Day-to-day decision authority', getVal: function(m) { 
        return '<span class="spec-pill ' + m.controlClass + '">' + m.control + '</span><div style="margin-top:6px; font-size:12px; color:#6e6e73;">' + m.authority + '</div>'; 
      }},
      { label: 'GM & Staff Appointment', sub: 'Recruitment & payroll governance', getVal: function(m) { return m.gmAppointment; }},
      { label: 'Brand & Asset Equity', sub: 'Long-term enterprise value', getVal: function(m) { return m.brandEquity; }},

      // GROUP 2: FINANCIAL STRUCTURE & COMMITMENT
      { isGroup: true, title: '<i class="fa-solid fa-coins"></i> 2. Commercials, Fees & Balance Sheet Impact' },
      { label: 'Fee Structure & Drag', sub: 'Recurring deductions on revenue', getVal: function(m) { 
        return '<span class="spec-pill ' + m.costClass + '">' + m.cost + '</span><div style="margin-top:6px; font-size:12px; color:#6e6e73;">' + m.feeStructure + '</div>'; 
      }},
      { label: 'Contract Lock-in Horizon', sub: 'Operational commitment duration', getVal: function(m) { 
        return '<span class="spec-pill ' + m.lockinClass + '">' + m.lockin + '</span><div style="margin-top:6px; font-size:12px; color:#6e6e73;">' + m.lockinPeriod + '</div>'; 
      }},
      { label: 'Pre-Opening CAPEX & BSM', sub: 'Fit-out standard compliance', getVal: function(m) { return m.capex; }},
      { label: 'Product Improvement (PIP)', sub: 'Mandatory refurbishment cycle', getVal: function(m) { return m.pipRequirement; }},

      // GROUP 3: DISTRIBUTION & FIT
      { isGroup: true, title: '<i class="fa-solid fa-chart-pie"></i> 3. Distribution, Feeder Engines & Archetype Fit' },
      { label: 'Distribution & Loyalty Reach', sub: 'Guest acquisition channel', getVal: function(m) { return m.distribution; }},
      { label: 'Ideal Room Inventory', sub: 'Scale threshold for viability', getVal: function(m) { return m.idealKeys; }},
      { label: 'Real-World Benchmarks', sub: 'Market examples', getVal: function(m) { 
        return m.benchmarks.map(function(b) { return '<span class="bench-chip" style="margin:2px 3px 2px 0; display:inline-block;">' + b + '</span>'; }).join(''); 
      }},
      { label: 'Primary Strategic Advantage', sub: 'Key rationale to select', getVal: function(m) { 
        return '<div style="color:#15803d; font-weight:600;"><i class="fa-solid fa-circle-check" style="margin-right:5px;"></i> ' + m.advantage + '</div>'; 
      }},
      { label: 'Critical Watch-Out', sub: 'Core commercial risk', getVal: function(m) { 
        return '<div style="color:#b45309; font-weight:600;"><i class="fa-solid fa-triangle-exclamation" style="margin-right:5px;"></i> ' + m.watchout + '</div>'; 
      }}
    ];

    var tbody = document.getElementById('matrixTableBody');
    if (!tbody) return;

    var html = '';
    rows.forEach(function(row) {
      if (row.isGroup) {
        html += '<tr class="matrix-group-row"><td colspan="4">' + row.title + '</td></tr>';
      } else {
        html += '<tr class="matrix-spec-row">' +
          '<td class="matrix-spec-cell label-cell">' +
            row.label +
            (row.sub ? '<span class="spec-subtext">' + row.sub + '</span>' : '') +
          '</td>' +
          '<td class="matrix-spec-cell data-cell">' + row.getVal(m1) + '</td>' +
          '<td class="matrix-spec-cell data-cell">' + row.getVal(m2) + '</td>' +
          '<td class="matrix-spec-cell data-cell">' + row.getVal(m3) + '</td>' +
        '</tr>';
      }
    });

    tbody.innerHTML = html;
  }

  // Update a single column in Comparator
  window.updateComparatorColumn = function(colNum, modelId) {
    currentSelectedIds[colNum - 1] = parseInt(modelId, 10);
    renderComparatorMatrix();
  };

  // Render All 10 Cards in Apple Grid
  function renderAppleCards(filteredList) {
    var container = document.getElementById('appleCardsContainer');
    if (!container) return;

    var list = filteredList || modelsData;
    var html = '';

    list.forEach(function(m) {
      var chipsHtml = m.benchmarks.map(function(b) {
        return '<span class="bench-chip">' + b + '</span>';
      }).join('');

      html += 
        '<div class="apple-model-card" data-category="' + m.category + '">' +
          '<div class="card-top-meta">' +
            '<span class="card-cat-label">' + m.num + ' • ' + m.category + '</span>' +
            '<span class="apple-badge ' + m.badgeClass + '">' + m.badge + '</span>' +
          '</div>' +
          '<h3>' + m.name + '</h3>' +
          '<div class="apple-best-for">' +
            '<strong>Best For:</strong> ' + m.bestFor +
          '</div>' +
          '<div class="apple-specs-bar">' +
            '<div class="spec-bar-item">' +
              '<span>Control</span>' +
              '<strong class="' + m.controlClass + '">' + m.control + '</strong>' +
            '</div>' +
            '<div class="spec-bar-item">' +
              '<span>Fee Drag</span>' +
              '<strong class="' + m.costClass + '">' + m.cost + '</strong>' +
            '</div>' +
            '<div class="spec-bar-item">' +
              '<span>Lock-in</span>' +
              '<strong>' + m.lockin + '</strong>' +
            '</div>' +
          '</div>' +
          '<div class="apple-benchmarks">' +
            '<div class="bench-title">Benchmarks &amp; Formats</div>' +
            '<div class="bench-chips">' + chipsHtml + '</div>' +
          '</div>' +
          '<div class="apple-card-bullets">' +
            '<div class="bullet-item"><i class="fa-solid fa-circle-check check"></i> <span>' + m.advantage + '</span></div>' +
            '<div class="bullet-item"><i class="fa-solid fa-triangle-exclamation warn"></i> <span>' + m.watchout + '</span></div>' +
          '</div>' +
          '<div class="apple-card-cta">' +
            '<button type="button" class="btn-compare-action" onclick="compareThisModel(' + m.id + ')">' +
              '<i class="fa-solid fa-table-columns"></i> Benchmark in Compare Matrix →' +
            '</button>' +
          '</div>' +
        '</div>';
    });

    container.innerHTML = html;
  }

  // Apple View Switcher: 'compare' vs 'grid'
  window.setOperatingView = function(viewMode) {
    var compareRoot = document.getElementById('appleCompareMatrix');
    var gridRoot = document.getElementById('appleBrowseGrid');
    var btnCompare = document.getElementById('btnToggleCompare');
    var btnGrid = document.getElementById('btnToggleGrid');

    if (viewMode === 'compare') {
      if (compareRoot) compareRoot.style.display = 'block';
      if (gridRoot) gridRoot.classList.remove('active');
      if (btnCompare) btnCompare.classList.add('active');
      if (btnGrid) btnGrid.classList.remove('active');
    } else {
      if (compareRoot) compareRoot.style.display = 'none';
      if (gridRoot) gridRoot.classList.add('active');
      if (btnCompare) btnCompare.classList.remove('active');
      if (btnGrid) btnGrid.classList.add('active');
    }
  };

  // Filter Category Pills
  window.filterModelsByCategory = function(category) {
    var pills = document.querySelectorAll('.apple-filter-pill');
    pills.forEach(function(pill) {
      if (pill.getAttribute('data-category') === category) {
        pill.classList.add('active');
      } else {
        pill.classList.remove('active');
      }
    });

    var filtered = modelsData;
    if (category !== 'all') {
      filtered = modelsData.filter(function(m) {
        return m.category === category;
      });
    }

    renderAppleCards(filtered);

    // If in compare view, prompt user to grid view or auto-load first models of that category
    var gridRoot = document.getElementById('appleBrowseGrid');
    if (gridRoot && !gridRoot.classList.contains('active')) {
      // Auto-set the first selector to the first matching model
      if (filtered.length > 0) {
        currentSelectedIds[0] = filtered[0].id;
        var sel1 = document.getElementById('modelSelect1');
        if (sel1) sel1.value = filtered[0].id;
        renderComparatorMatrix();
      }
    }
  };

  // Quick Action to Compare a specific model
  window.compareThisModel = function(modelId) {
    currentSelectedIds[0] = modelId;
    var sel1 = document.getElementById('modelSelect1');
    if (sel1) sel1.value = modelId;
    renderComparatorMatrix();
    setOperatingView('compare');
    var matrixEl = document.getElementById('appleCompareMatrix');
    if (matrixEl) {
      matrixEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  };

  // Initialize on load
  initSelectors();
  renderComparatorMatrix();
  renderAppleCards();

})();
</script>


<!-- =========================================================
     6. AUTO-SCROLL NAVIGATION JAVASCRIPT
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
