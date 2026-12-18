@extends('frontend.layouts.app')

@section('title', 'Who Controls What? - Hotel Owner vs Operator Matrix')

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
html, body {
  overflow-x: clip !important;
}

.brand-nav-wrap {
  position: -webkit-sticky;
  position: sticky;
  top: 76px;
  z-index: 9990;
  background: rgba(6, 28, 20, 0.98);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  border-top: 1px solid rgba(212, 175, 55, 0.25);
  border-bottom: 1.5px solid rgba(212, 175, 55, 0.35);
  box-shadow: 0 6px 26px rgba(0, 0, 0, 0.45);
  padding: 10px 0;
  width: 100%;
  transition: top 0.2s ease, box-shadow 0.2s ease;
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
   4. CONTROL MATRIX SECTION & FIXED FILTER TABS
========================================================= */
.control-matrix-section {
  padding: 60px 0 80px;
  background: linear-gradient(180deg, #faf8f3 0%, #f4f0e6 100%);
  position: relative;
  overflow: clip;
  scroll-margin-top: 145px;
}

/* Sticky Filter Tabs Bar directly on top of matrix table */
.matrix-filter-bar {
  position: -webkit-sticky;
  position: sticky;
  top: 130px;
  z-index: 9980;
  background: rgba(255, 255, 255, 0.98);
  backdrop-filter: blur(14px);
  -webkit-backdrop-filter: blur(14px);
  padding: 12px 18px;
  border-radius: 16px;
  border: 1.5px solid #ebd9c0;
  box-shadow: 0 10px 30px rgba(11, 77, 59, 0.08);
  margin-bottom: 24px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
  flex-wrap: wrap;
  transition: top 0.2s ease, box-shadow 0.2s ease;
}

.matrix-filter-pills {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
  align-items: center;
}

.matrix-tab-btn {
  padding: 7px 16px;
  border-radius: 24px;
  border: 1px solid #dfd3c3;
  background: #fbf9f4;
  font-family: var(--font-body);
  font-size: 12.5px;
  font-weight: 600;
  color: #3b4e45;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 7px;
  transition: all 0.2s ease;
}

.matrix-tab-btn i {
  color: var(--gold-dark);
  font-size: 11px;
}

.matrix-tab-btn .tab-count {
  display: inline-block;
  padding: 2px 7px;
  border-radius: 12px;
  background: rgba(0, 0, 0, 0.06);
  font-size: 10.5px;
  font-weight: 700;
  color: #55685f;
  transition: all 0.2s ease;
}

.matrix-tab-btn:hover {
  background: #ffffff;
  border-color: var(--gold);
  color: #0b3d2e;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(11, 77, 59, 0.08);
}

.matrix-tab-btn.active {
  background: #0b3d2e;
  border-color: #0b3d2e;
  color: #ffffff;
  box-shadow: 0 4px 14px rgba(11, 61, 46, 0.25);
}

.matrix-tab-btn.active i {
  color: #f4d67b;
}

.matrix-tab-btn.active .tab-count {
  background: rgba(255, 255, 255, 0.2);
  color: #ffffff;
}

.matrix-search-wrap {
  position: relative;
  display: flex;
  align-items: center;
  min-width: 260px;
  flex-shrink: 0;
}

.matrix-search-wrap .search-icon {
  position: absolute;
  left: 12px;
  font-size: 12px;
  color: #8c9e94;
  pointer-events: none;
}

.matrix-search-input {
  width: 100%;
  padding: 7px 32px 7px 32px;
  border-radius: 20px;
  border: 1px solid #dfd3c3;
  background: #fbf9f4;
  font-family: var(--font-body);
  font-size: 12.5px;
  color: #123326;
  outline: none;
  transition: all 0.2s ease;
}

.matrix-search-input:focus {
  background: #ffffff;
  border-color: var(--gold-dark);
  box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.15);
}

.matrix-clear-btn {
  position: absolute;
  right: 10px;
  background: none;
  border: none;
  color: #8c9e94;
  cursor: pointer;
  padding: 4px;
  font-size: 11px;
}

.matrix-clear-btn:hover {
  color: #123326;
}

.matrix-empty-state {
  display: none;
  text-align: center;
  padding: 40px 20px;
  color: #63776d;
}

.matrix-empty-state i {
  font-size: 32px;
  color: var(--gold-dark);
  margin-bottom: 12px;
}

.control-matrix-section::before {
  content: "";
  position: absolute;
  top: -180px;
  left: -140px;
  width: 480px;
  height: 480px;
  border-radius: 50%;
  background: rgba(11, 77, 59, 0.04);
  pointer-events: none;
}

.control-matrix-section::after {
  content: "";
  position: absolute;
  right: -160px;
  bottom: -160px;
  width: 440px;
  height: 440px;
  border-radius: 50%;
  background: rgba(212, 175, 55, 0.06);
  pointer-events: none;
}

.control-matrix-section .container {
  max-width: 1340px;
  margin: auto;
  padding: 0 25px;
  position: relative;
  z-index: 2;
}

/* Section Header */
.control-header {
  text-align: center;
  max-width: 880px;
  margin: 0 auto 45px;
}

.section-tag {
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

.section-tag i {
  color: var(--gold-dark);
}

.control-header h2 {
  font-family: var(--font-heading);
  font-size: clamp(1.85rem, 2.8vw, 2.5rem);
  line-height: 1.18;
  color: #123326;
  margin: 0 0 12px;
  font-weight: 700;
  letter-spacing: -0.01em;
}

.control-header h2 span {
  color: var(--gold-dark);
}

.control-header p {
  font-family: var(--font-body);
  font-size: 14.5px;
  color: var(--ink-soft);
  line-height: 1.65;
  margin: 0;
}

/* Table Wrapper */
.control-table-wrapper {
  background: #ffffff;
  border-radius: 18px;
  overflow-x: auto;
  overflow-y: hidden;
  box-shadow: 0 16px 45px rgba(11, 77, 59, 0.08);
  border: 1px solid #ebd9c0;
  position: relative;
}

/* Table */
.control-table {
  width: 100%;
  min-width: 1180px;
  border-collapse: collapse;
  table-layout: fixed;
  font-family: var(--font-body);
}

.control-table th {
  background: #0b3d2e;
  color: #ffffff;
  font-size: 13.5px;
  font-weight: 700;
  padding: 18px 14px;
  text-align: center;
  border-right: 1px solid rgba(255, 255, 255, 0.12);
  white-space: nowrap;
  letter-spacing: 0.3px;
}

.control-table th:first-child {
  width: 240px;
  text-align: left;
  padding-left: 24px;
  background: #072e22;
}

.control-table th:last-child {
  border-right: none;
}

/* Body Cells */
.control-table td {
  padding: 16px 14px;
  text-align: center;
  font-size: 13.5px;
  color: #3b4e45;
  border-bottom: 1px solid #ece4d7;
  border-right: 1px solid #f2ede4;
  transition: var(--transition);
  line-height: 1.5;
  font-weight: 500;
}

.control-table td:first-child {
  text-align: left;
  padding-left: 24px;
  font-weight: 700;
  color: #123326;
  background: #fbfaf6;
  border-right: 1.5px solid #e8dfd1;
}

.control-table td:last-child {
  border-right: none;
}

/* Zebra Striping */
.control-table tbody tr:nth-child(odd) {
  background: #ffffff;
}

.control-table tbody tr:nth-child(even) {
  background: #faf7f0;
}

.control-table tbody tr:hover {
  background: #eef7f1;
}

.control-table tbody tr:hover td {
  color: #0b3d2e;
}

.control-table tbody tr:hover td:first-child {
  color: var(--forest);
  background: #eaf4ed;
}

/* Status Badges inside table */
.tbl-badge {
  display: inline-block;
  padding: 3px 10px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 700;
}

.tbl-badge.owner { background: #eaf3ec; color: #0b4d3b; }
.tbl-badge.operator { background: #fcf1eb; color: #b91c1c; }
.tbl-badge.brand { background: #fdf6e6; color: #8a5b12; }
.tbl-badge.neutral { background: #f0f3f6; color: #3b5066; }

/* Disclaimer Note */
.control-note {
  margin-top: 28px;
  background: var(--gold-pale);
  border: 1px solid var(--gold-border);
  border-radius: 12px;
  padding: 20px 26px;
  color: #735a17;
  font-family: var(--font-body);
  font-size: 13px;
  line-height: 1.7;
  display: flex;
  gap: 14px;
  align-items: flex-start;
  box-shadow: 0 6px 18px rgba(138, 91, 18, 0.05);
}

.control-note i {
  font-size: 22px;
  color: var(--gold-dark);
  margin-top: 2px;
  flex-shrink: 0;
}

.control-note strong {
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
  .floating-stat-badge.pos-top-left { left: 10px; }
  .floating-stat-badge.pos-bottom-right { right: 10px; }
}

@media (max-width: 768px) {
  .brand-hero-root {
    padding-top: 82px;
  }
  .brand-nav-wrap {
    top: 76px;
  }
  .matrix-filter-bar {
    top: 130px;
    padding: 10px 12px;
    gap: 10px;
  }
  .matrix-filter-pills {
    overflow-x: auto;
    flex-wrap: nowrap;
    width: 100%;
    padding-bottom: 4px;
    scrollbar-width: none;
  }
  .matrix-filter-pills::-webkit-scrollbar {
    display: none;
  }
  .matrix-search-wrap {
    width: 100%;
    min-width: 100%;
  }
  .brand-hero-left h1 {
    font-size: 1.75rem !important;
  }
  .brand-hero-left p {
    font-size: 0.9rem !important;
  }
  .control-header h2 {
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
  .control-matrix-section {
    padding: 45px 0 60px;
  }
  .control-table th, .control-table td {
    padding: 12px 10px;
    font-size: 12.5px;
  }
  .control-table th:first-child, .control-table td:first-child {
    padding-left: 14px;
    width: 180px;
  }
  .control-note {
    padding: 16px;
    flex-direction: column;
    gap: 8px;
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
            Contract Governance • Rights &amp; Authority
          </div>

          <h1>
            Who Controls What? <span>Owner vs Operator Matrix</span>
          </h1>

          <div class="hero-gold-line"></div>

          <p>
            Understand exactly what operational control the owner retains vs what authority is ceded under franchise, hotel management contracts (HMC), leases, white-label operators, and soft brands before signing.
          </p>

          <!-- Equal Sized Action Buttons -->
          <div class="hero-action-buttons">
            <a href="#control-matrix" class="btn-hero-primary">
              View Control Matrix <i class="fa-solid fa-arrow-down"></i>
            </a>
            <a href="{{ Route::has('brand.brand-fit-score') ? route('brand.brand-fit-score') : '#brand-fit-score' }}" class="btn-hero-outline">
              <i class="fa-solid fa-calculator"></i> Calculate Brand Fit
            </a>
          </div>

          <!-- 3 Key Features -->
          <div class="hero-features-row">
            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-sliders"></i></div>
              <div>
                <h5>18 Decision Areas</h5>
                <p>Complete benchmark</p>
              </div>
            </div>

            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-user-gear"></i></div>
              <div>
                <h5>Hiring &amp; GM Rights</h5>
                <p>Operational limits</p>
              </div>
            </div>

            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-sack-dollar"></i></div>
              <div>
                <h5>P&amp;L &amp; Capex</h5>
                <p>Financial boundaries</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Side Image Showcase -->
        <div class="brand-hero-right">
          <div class="hero-image-frame">
            <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=900&q=80" alt="Hotel Contract Governance">
            
            <div class="floating-stat-badge pos-top-left">
              <div class="badge-icon"><i class="fa-solid fa-scale-balanced"></i></div>
              <div>
                <h4>6 Operating Models</h4>
                <p>Side-by-Side Comparison</p>
              </div>
            </div>

            <div class="floating-stat-badge pos-bottom-right">
              <div class="badge-icon"><i class="fa-solid fa-shield-halved"></i></div>
              <div>
                <h4>100% Owner First</h4>
                <p>Unbiased Clarity</p>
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
      <a href="{{ Route::has('brand.who-controls-what') ? route('brand.who-controls-what') : '#who-controls-what' }}" class="brand-nav-item active">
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
     3. CONTROL MATRIX TABLE SECTION
========================================================= -->
<section class="control-matrix-section" id="control-matrix">
  <div class="container">

    <!-- Section Heading -->
    <div class="control-header">
      <span class="section-tag">
        <i class="fa-solid fa-scale-balanced"></i>
        Owner vs Operator Governance
      </span>
      <h2>Who Controls What in a <span>Hotel Contract?</span></h2>
      <p>
        Understand exactly what decision rights the owner retains vs what is ceded to the chain or operator across 18 critical areas. A mandatory pre-signing reference for investors.
      </p>
    </div>

    <!-- Sticky Control Matrix Filter Tabs (Fixed on top of this section) -->
    <div class="matrix-filter-bar" id="matrixFilterBar">
      <div class="matrix-filter-pills" id="matrixFilterPills">
        <button type="button" class="matrix-tab-btn active" data-filter="all">
          <i class="fa-solid fa-list-check"></i> All Areas <span class="tab-count">18</span>
        </button>
        <button type="button" class="matrix-tab-btn" data-filter="governance">
          <i class="fa-solid fa-scale-balanced"></i> Governance &amp; Legal <span class="tab-count">3</span>
        </button>
        <button type="button" class="matrix-tab-btn" data-filter="operations">
          <i class="fa-solid fa-users-gear"></i> Operations &amp; GM <span class="tab-count">4</span>
        </button>
        <button type="button" class="matrix-tab-btn" data-filter="commercial">
          <i class="fa-solid fa-chart-line"></i> Sales, OTA &amp; Revenue <span class="tab-count">5</span>
        </button>
        <button type="button" class="matrix-tab-btn" data-filter="standards">
          <i class="fa-solid fa-utensils"></i> F&amp;B, SOPs &amp; Audits <span class="tab-count">4</span>
        </button>
        <button type="button" class="matrix-tab-btn" data-filter="financial">
          <i class="fa-solid fa-sack-dollar"></i> Budget &amp; CAPEX <span class="tab-count">2</span>
        </button>
      </div>

      <div class="matrix-search-wrap">
        <i class="fa-solid fa-magnifying-glass search-icon"></i>
        <input type="text" id="matrixSearchInput" class="matrix-search-input" placeholder="Search decision area (e.g. GM, OTA, CAPEX)...">
        <button type="button" id="matrixClearSearch" class="matrix-clear-btn" style="display:none;" title="Clear search">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
    </div>

    <!-- Responsive Matrix Table Wrapper -->
    <div class="control-table-wrapper">
      <table class="control-table" id="controlTable">
        <thead>
          <tr>
            <th>Decision Area</th>
            <th>Independent</th>
            <th>Franchise</th>
            <th>Management (HMC)</th>
            <th>Lease</th>
            <th>White-Label</th>
            <th>Soft Brand</th>
          </tr>
        </thead>
        <tbody>
          <tr data-category="governance">
            <td>Asset Real Estate Ownership</td>
            <td><span class="tbl-badge owner">Owner</span></td>
            <td><span class="tbl-badge owner">Owner</span></td>
            <td><span class="tbl-badge owner">Owner</span></td>
            <td><span class="tbl-badge owner">Owner</span></td>
            <td><span class="tbl-badge owner">Owner</span></td>
            <td><span class="tbl-badge owner">Owner</span></td>
          </tr>

          <tr data-category="operations">
            <td>Daily Hotel Operations</td>
            <td><span class="tbl-badge owner">Owner</span></td>
            <td><span class="tbl-badge owner">Owner</span></td>
            <td><span class="tbl-badge operator">Operator</span></td>
            <td><span class="tbl-badge operator">Operator</span></td>
            <td><span class="tbl-badge operator">Operator</span></td>
            <td><span class="tbl-badge operator">Operator / Owner</span></td>
          </tr>

          <tr data-category="operations">
            <td>Staff Hiring &amp; Payroll</td>
            <td><span class="tbl-badge owner">Owner</span></td>
            <td><span class="tbl-badge owner">Owner (Brand SOPs)</span></td>
            <td><span class="tbl-badge operator">Operator (Owner Payroll)</span></td>
            <td><span class="tbl-badge operator">Operator (Lessee Payroll)</span></td>
            <td><span class="tbl-badge operator">Operator (Owner Payroll)</span></td>
            <td><span class="tbl-badge neutral">Operator (Within BSM)</span></td>
          </tr>

          <tr data-category="operations">
            <td>General Manager (GM) Appointment</td>
            <td><span class="tbl-badge owner">Owner</span></td>
            <td><span class="tbl-badge owner">Owner (Brand Interview)</span></td>
            <td><span class="tbl-badge operator">Operator (Owner Consent)</span></td>
            <td><span class="tbl-badge operator">Operator Sole Discretion</span></td>
            <td><span class="tbl-badge neutral">Operator (Owner Veto)</span></td>
            <td><span class="tbl-badge neutral">Operator (Owner Consent)</span></td>
          </tr>

          <tr data-category="commercial">
            <td>Room Pricing &amp; Yield Strategy</td>
            <td><span class="tbl-badge owner">Owner 100%</span></td>
            <td><span class="tbl-badge owner">Owner (Brand Parity)</span></td>
            <td><span class="tbl-badge operator">Operator Revenue Team</span></td>
            <td><span class="tbl-badge operator">Operator Sole Discretion</span></td>
            <td><span class="tbl-badge neutral">Operator (Owner Targets)</span></td>
            <td><span class="tbl-badge neutral">Operator (Brand Bounds)</span></td>
          </tr>

          <tr data-category="commercial">
            <td>Sales, Corporate RFPs &amp; GDS</td>
            <td><span class="tbl-badge owner">Owner Local Sales</span></td>
            <td><span class="tbl-badge brand">Brand GDS &amp; CRS Engine</span></td>
            <td><span class="tbl-badge brand">Brand Global Sales + Operator</span></td>
            <td><span class="tbl-badge operator">Operator Network</span></td>
            <td><span class="tbl-badge operator">Operator Sales Cluster</span></td>
            <td><span class="tbl-badge brand">Brand Global GDS + Operator</span></td>
          </tr>

          <tr data-category="commercial">
            <td>OTA Account Management</td>
            <td><span class="tbl-badge owner">Owner Run</span></td>
            <td><span class="tbl-badge brand">Brand Rate Parity Mandates</span></td>
            <td><span class="tbl-badge operator">Operator Managed</span></td>
            <td><span class="tbl-badge operator">Operator Managed</span></td>
            <td><span class="tbl-badge operator">Operator Managed</span></td>
            <td><span class="tbl-badge operator">Operator Managed</span></td>
          </tr>

          <tr data-category="commercial">
            <td>Website &amp; Loyalty Program</td>
            <td><span class="tbl-badge neutral">Direct Owner Website</span></td>
            <td><span class="tbl-badge brand">Brand Global Loyalty Pool</span></td>
            <td><span class="tbl-badge brand">Brand Global Loyalty Pool</span></td>
            <td><span class="tbl-badge operator">Operator Group Loyalty</span></td>
            <td><span class="tbl-badge neutral">Standalone Owner Brand</span></td>
            <td><span class="tbl-badge brand">Global Chain Loyalty Tier</span></td>
          </tr>

          <tr data-category="standards">
            <td>F&amp;B &amp; Restaurant Operations</td>
            <td><span class="tbl-badge owner">Owner Custom Menus</span></td>
            <td><span class="tbl-badge owner">Owner (Brand Minimum Specs)</span></td>
            <td><span class="tbl-badge operator">Operator Culinary Team</span></td>
            <td><span class="tbl-badge operator">Operator Culinary Team</span></td>
            <td><span class="tbl-badge operator">Operator Culinary Team</span></td>
            <td><span class="tbl-badge neutral">Operator (Flexible Specs)</span></td>
          </tr>

          <tr data-category="commercial">
            <td>Banquet &amp; Social Event Pricing</td>
            <td><span class="tbl-badge owner">Owner 100% Control</span></td>
            <td><span class="tbl-badge owner">Owner 100% Control</span></td>
            <td><span class="tbl-badge operator">Operator (Owner Oversight)</span></td>
            <td><span class="tbl-badge operator">Operator Managed</span></td>
            <td><span class="tbl-badge neutral">Operator (Owner Input)</span></td>
            <td><span class="tbl-badge neutral">Operator Managed</span></td>
          </tr>

          <tr data-category="standards">
            <td>Procurement &amp; Supply Chain</td>
            <td><span class="tbl-badge owner">Owner Direct Sourcing</span></td>
            <td><span class="tbl-badge brand">Mandatory Brand Vendors</span></td>
            <td><span class="tbl-badge brand">Brand Approved Sourcing</span></td>
            <td><span class="tbl-badge operator">Operator Direct</span></td>
            <td><span class="tbl-badge neutral">Owner / Operator Flexible</span></td>
            <td><span class="tbl-badge neutral">Brand Approved (Flexible)</span></td>
          </tr>

          <tr data-category="standards">
            <td>SOPs &amp; Service Training</td>
            <td><span class="tbl-badge owner">Owner Developed</span></td>
            <td><span class="tbl-badge brand">Strict Brand Manuals (BSM)</span></td>
            <td><span class="tbl-badge brand">Institutional Chain SOPs</span></td>
            <td><span class="tbl-badge operator">Operator SOPs</span></td>
            <td><span class="tbl-badge operator">Third-Party Operator SOPs</span></td>
            <td><span class="tbl-badge brand">Brand Core Service SOPs</span></td>
          </tr>

          <tr data-category="standards">
            <td>Guest Quality Audits (GSS)</td>
            <td><span class="tbl-badge neutral">OTA Reviews &amp; Self-Audit</span></td>
            <td><span class="tbl-badge brand">Quarterly Mystery Audits</span></td>
            <td><span class="tbl-badge brand">Brand Quality Index Audits</span></td>
            <td><span class="tbl-badge operator">Operator Internal Quality</span></td>
            <td><span class="tbl-badge operator">Operator Agreed SLAs</span></td>
            <td><span class="tbl-badge brand">Brand Quality Standards</span></td>
          </tr>

          <tr data-category="financial">
            <td>Annual Budget Approval</td>
            <td><span class="tbl-badge owner">Owner Formulated</span></td>
            <td><span class="tbl-badge owner">Owner Discretion</span></td>
            <td><span class="tbl-badge owner">Owner Approves Operator Plan</span></td>
            <td><span class="tbl-badge operator">Lessee Discretion</span></td>
            <td><span class="tbl-badge owner">Owner Annual Approval</span></td>
            <td><span class="tbl-badge owner">Owner Annual Approval</span></td>
          </tr>

          <tr data-category="governance">
            <td>P&amp;L Financial Risk</td>
            <td><span class="tbl-badge owner">Owner Carries 100% Risk</span></td>
            <td><span class="tbl-badge owner">Owner Carries 100% Risk</span></td>
            <td><span class="tbl-badge owner">Owner (Operator takes Base+Incentive)</span></td>
            <td><span class="tbl-badge operator">Operator (Owner takes Fixed Rent)</span></td>
            <td><span class="tbl-badge owner">Owner (Operator takes Fee)</span></td>
            <td><span class="tbl-badge owner">Owner Carries 100% Risk</span></td>
          </tr>

          <tr data-category="operations">
            <td>Day-to-Day Maintenance</td>
            <td><span class="tbl-badge owner">Owner Responsibility</span></td>
            <td><span class="tbl-badge owner">Owner Responsibility</span></td>
            <td><span class="tbl-badge neutral">Operator Runs / Owner Pays</span></td>
            <td><span class="tbl-badge operator">Defined in Lease Agreement</span></td>
            <td><span class="tbl-badge neutral">Operator Runs / Owner Pays</span></td>
            <td><span class="tbl-badge neutral">Operator Runs / Owner Pays</span></td>
          </tr>

          <tr data-category="financial">
            <td>Renovation &amp; CAPEX Cycles</td>
            <td><span class="tbl-badge owner">Owner Discretion</span></td>
            <td><span class="tbl-badge brand">Brand PIP Cycle (5-7 Yrs)</span></td>
            <td><span class="tbl-badge brand">Brand Mandated FF&amp;E Reserve</span></td>
            <td><span class="tbl-badge operator">Defined Contract Boundaries</span></td>
            <td><span class="tbl-badge owner">Owner Discretion</span></td>
            <td><span class="tbl-badge brand">Brand PIP Cycle (Flexible)</span></td>
          </tr>

          <tr data-category="governance">
            <td>Exit Flexibility &amp; Termination</td>
            <td><span class="tbl-badge owner">High (Instant Freedom)</span></td>
            <td><span class="tbl-badge neutral">Medium (Liquidated Damages)</span></td>
            <td><span class="tbl-badge operator">Low (Performance Tests apply)</span></td>
            <td><span class="tbl-badge operator">Low (Lock-in Covenants apply)</span></td>
            <td><span class="tbl-badge neutral">Medium (30-90 Day Notice)</span></td>
            <td><span class="tbl-badge neutral">Medium (Standard Brand Terms)</span></td>
          </tr>

          <tr id="matrixNoResults" style="display: none;">
            <td colspan="7" style="text-align: center; padding: 45px 20px; color: #63776d; background: #ffffff;">
              <i class="fa-solid fa-magnifying-glass" style="font-size: 26px; color: var(--gold-dark); margin-bottom: 10px; display: block;"></i>
              <strong style="font-size: 15px; color: #123326; display: block; margin-bottom: 4px;">No matching decision areas found</strong>
              <span style="font-size: 13px;">Try typing a different keyword or reset to "All Areas".</span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Bottom Advisory Disclaimer Note -->
    <div class="control-note">
      <i class="fa-solid fa-circle-info"></i>
      <div>
        <strong>Legal &amp; Governance Notice:</strong>
        Actual control allocations, approval thresholds, GM appointment vetos, procurement exemptions, and performance cure periods depend on bilateral negotiation, brand tier, and final legal drafting. This matrix serves as an institutional comparative baseline and should always be validated through specialist hospitality contract legal review before signing binding Term Sheets or Management Agreements.
      </div>
    </div>

  </div>
</section>

<!-- =========================================================
     4. STICKY NAV SYNC & INTERACTIVE FILTER JAVASCRIPT
========================================================= -->
<script>
(function() {
  'use strict';

  // 1. Auto-scroll the active tab into center view on load
  const activeTab = document.querySelector('.brand-nav-item.active');
  const brandNav = document.getElementById('brandNav');
  if (activeTab && brandNav) {
    const targetScroll = activeTab.offsetLeft - (brandNav.clientWidth / 2) + (activeTab.clientWidth / 2);
    brandNav.scrollTo({ left: targetScroll, behavior: 'smooth' });
  }

  // 2. Synchronized sticky positions for Brand Nav and Section Filter Bar
  const header = document.querySelector('.ih-header') || document.querySelector('#ihHeader');
  const brandNavWrap = document.querySelector('.brand-nav-wrap');
  const matrixFilterBar = document.getElementById('matrixFilterBar');

  function syncStickyOffsets() {
    const headerHeight = header ? header.getBoundingClientRect().height : 76;
    if (brandNavWrap) {
      brandNavWrap.style.top = headerHeight + 'px';
    }
    if (matrixFilterBar && brandNavWrap) {
      const navWrapHeight = brandNavWrap.getBoundingClientRect().height || 52;
      matrixFilterBar.style.top = (headerHeight + navWrapHeight) + 'px';
    }
  }

  window.addEventListener('scroll', syncStickyOffsets, { passive: true });
  window.addEventListener('resize', syncStickyOffsets);
  syncStickyOffsets();

  // 3. Category Tab Filtering & Live Search Logic
  const filterBtns = document.querySelectorAll('.matrix-tab-btn');
  const searchInput = document.getElementById('matrixSearchInput');
  const clearSearchBtn = document.getElementById('matrixClearSearch');
  const tableRows = document.querySelectorAll('#controlTable tbody tr:not(#matrixNoResults)');
  const noResultsRow = document.getElementById('matrixNoResults');

  let currentCategory = 'all';
  let currentSearchQuery = '';

  function applyFilters() {
    let visibleCount = 0;
    const q = currentSearchQuery.toLowerCase().trim();

    tableRows.forEach(row => {
      const rowCategory = row.getAttribute('data-category');
      const rowText = row.innerText.toLowerCase();

      const matchesCategory = (currentCategory === 'all' || rowCategory === currentCategory);
      const matchesSearch = (q === '' || rowText.includes(q));

      if (matchesCategory && matchesSearch) {
        row.style.display = '';
        visibleCount++;
      } else {
        row.style.display = 'none';
      }
    });

    if (noResultsRow) {
      noResultsRow.style.display = (visibleCount === 0) ? '' : 'none';
    }

    if (clearSearchBtn) {
      clearSearchBtn.style.display = (q.length > 0) ? 'inline-flex' : 'none';
    }
  }

  // Category Tab Click
  filterBtns.forEach(btn => {
    btn.addEventListener('click', function() {
      filterBtns.forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      currentCategory = this.getAttribute('data-filter') || 'all';
      applyFilters();
    });
  });

  // Search Input
  if (searchInput) {
    searchInput.addEventListener('input', function() {
      currentSearchQuery = this.value;
      applyFilters();
    });
  }

  // Clear Search
  if (clearSearchBtn) {
    clearSearchBtn.addEventListener('click', function() {
      if (searchInput) {
        searchInput.value = '';
        currentSearchQuery = '';
        searchInput.focus();
      }
      applyFilters();
    });
  }

})();
</script>

@endsection
