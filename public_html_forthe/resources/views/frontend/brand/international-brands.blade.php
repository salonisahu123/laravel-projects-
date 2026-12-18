@extends('frontend.layouts.app')

@section('title', 'International Hotel Brands Comparison - Global Operator Matrix | For The Hotelier')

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
    url("https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=2200&q=80") center center/cover no-repeat;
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
   4. EXECUTIVE KPI STATS CARDS
========================================================= */
.comparison-stats-section {
  padding: 40px 0 20px;
  background: #f8f5ee;
}

.kpi-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
}

.kpi-card {
  background: #ffffff;
  border-radius: var(--radius-md);
  padding: 22px 20px;
  border: 1px solid var(--border-light);
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
  display: flex;
  align-items: flex-start;
  gap: 16px;
  transition: var(--transition);
  position: relative;
  overflow: hidden;
}

.kpi-card::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 4px;
  height: 100%;
  background: var(--forest);
  opacity: 0;
  transition: var(--transition);
}

.kpi-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 16px 36px rgba(0, 0, 0, 0.08);
  border-color: var(--gold-border);
}

.kpi-card:hover::before {
  opacity: 1;
}

.kpi-icon {
  width: 48px;
  height: 48px;
  border-radius: 12px;
  background: var(--forest-pale);
  color: var(--forest);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  flex-shrink: 0;
  transition: var(--transition);
}

.kpi-card:hover .kpi-icon {
  background: var(--forest);
  color: var(--gold-light);
}

.kpi-data h3 {
  font-family: var(--font-heading);
  font-size: 1.65rem;
  font-weight: 700;
  color: var(--forest-dark);
  margin: 0 0 4px;
  line-height: 1.1;
}

.kpi-data p {
  font-family: var(--font-body);
  font-size: 12.5px;
  color: var(--ink-soft);
  margin: 0;
  line-height: 1.45;
}

/* =========================================================
   5. INTERNATIONAL BRAND COMPARISON MATRIX SECTION
========================================================= */
.international-brand-section {
  background: #f8f5ee;
  padding: 30px 0 90px;
  position: relative;
  overflow: hidden;
}

.international-brand-section::before {
  content: "";
  position: absolute;
  width: 520px;
  height: 520px;
  left: -220px;
  top: -120px;
  border-radius: 50%;
  background: rgba(23, 61, 41, 0.03);
  pointer-events: none;
}

.international-brand-section::after {
  content: "";
  position: absolute;
  width: 430px;
  height: 430px;
  right: -180px;
  bottom: 0px;
  border-radius: 50%;
  background: rgba(201, 170, 110, 0.05);
  pointer-events: none;
}

/* Section Header */
.comparison-header {
  margin-bottom: 35px;
  position: relative;
  z-index: 2;
}

.comparison-header .section-tag {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: 11.5px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 2.5px;
  color: var(--gold-dark);
  margin-bottom: 12px;
  background: rgba(212, 175, 55, 0.12);
  padding: 5px 14px;
  border-radius: 20px;
  border: 1px solid var(--gold-border);
}

.comparison-header h2 {
  font-family: var(--font-heading);
  font-size: clamp(2rem, 3.2vw, 2.75rem);
  font-weight: 600;
  color: var(--forest-dark);
  line-height: 1.2;
  margin: 0 0 14px;
  position: relative;
}

.comparison-header p {
  max-width: 930px;
  color: var(--ink-soft);
  font-size: 16px;
  line-height: 1.7;
  margin: 0;
}

/* Filter & Search Bar Toolbar */
.matrix-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  margin-bottom: 24px;
  flex-wrap: wrap;
  background: #ffffff;
  padding: 16px 20px;
  border-radius: var(--radius-md);
  border: 1px solid var(--border-light);
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.04);
}

.filter-pills-group {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
}

.filter-pill {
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

.filter-pill:hover {
  border-color: var(--gold);
  color: var(--forest);
  background: #ffffff;
}

.filter-pill.active {
  background: var(--forest);
  color: #ffffff;
  border-color: var(--forest);
  box-shadow: 0 4px 12px rgba(11, 61, 46, 0.25);
}

.search-box-wrap {
  position: relative;
  min-width: 260px;
}

.search-box-wrap i {
  position: absolute;
  left: 14px;
  top: 50%;
  transform: translateY(-50%);
  color: var(--ink-faint);
  font-size: 13px;
  pointer-events: none;
}

.search-input {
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

.search-input:focus {
  border-color: var(--forest);
  background: #ffffff;
  box-shadow: 0 0 0 3px rgba(11, 61, 46, 0.12);
}

/* Legend Info Bar */
.matrix-legend {
  display: flex;
  align-items: center;
  gap: 16px;
  margin-bottom: 14px;
  font-size: 12px;
  color: var(--ink-soft);
  flex-wrap: wrap;
}

.matrix-legend-title {
  font-weight: 700;
  color: var(--forest);
}

.legend-item {
  display: inline-flex;
  align-items: center;
  gap: 6px;
}

.legend-dot {
  width: 10px;
  height: 10px;
  border-radius: 50%;
}

.legend-dot.high { background: #0f6848; }
.legend-dot.medium { background: #d4af37; }
.legend-dot.low { background: #8a9992; }

/* Table Outer Wrapper */
.comparison-table-wrapper {
  background: #ffffff;
  border-radius: 16px;
  overflow-x: auto;
  overflow-y: hidden;
  border: 1px solid var(--border-light);
  box-shadow: 0 15px 45px rgba(0, 0, 0, 0.06);
  position: relative;
  scroll-behavior: smooth;
  -webkit-overflow-scrolling: touch;
}

.comparison-table-wrapper::after {
  content: "";
  position: absolute;
  right: 0;
  top: 0;
  width: 35px;
  height: 100%;
  pointer-events: none;
  background: linear-gradient(to left, rgba(248, 245, 238, 0.8), transparent);
}

/* Table Design */
.comparison-table {
  width: 100%;
  min-width: 1750px;
  border-collapse: separate;
  border-spacing: 0;
  table-layout: fixed;
  font-family: var(--font-body);
}

/* Table Header */
.comparison-table thead th {
  background: #123826;
  color: #ffffff;
  padding: 16px 12px;
  font-size: 12.5px;
  font-weight: 700;
  text-align: center;
  border-right: 1px solid rgba(255, 255, 255, 0.12);
  border-bottom: 2px solid var(--gold);
  position: sticky;
  top: 0;
  z-index: 10;
  white-space: nowrap;
  letter-spacing: 0.3px;
  text-transform: uppercase;
}

.comparison-table thead th:first-child {
  width: 190px;
  text-align: left;
  padding-left: 20px;
  position: sticky;
  left: 0;
  z-index: 15;
  background: #0f3020;
}

.comparison-table thead th:nth-child(2) {
  width: 300px;
  text-align: left;
  padding-left: 14px;
}

.comparison-table thead th:nth-child(3) {
  width: 260px;
  text-align: left;
  padding-left: 14px;
}

.comparison-table thead th:nth-child(4),
.comparison-table thead th:nth-child(5),
.comparison-table thead th:nth-child(6),
.comparison-table thead th:nth-child(7),
.comparison-table thead th:nth-child(8),
.comparison-table thead th:nth-child(9),
.comparison-table thead th:nth-child(10),
.comparison-table thead th:nth-child(11),
.comparison-table thead th:nth-child(12) {
  width: 105px;
}

.comparison-table thead th:nth-child(13) {
  width: 140px;
}

.comparison-table thead th:last-child {
  width: 65px;
  border-right: none;
}

/* Table Body */
.comparison-table tbody tr.main-row {
  transition: background-color 0.25s ease;
  background: #ffffff;
}

.comparison-table tbody tr.main-row:nth-child(4n+3) {
  background: #faf7f1;
}

.comparison-table tbody tr.main-row:hover {
  background: #edf7ef !important;
}

.comparison-table td {
  padding: 18px 12px;
  font-size: 13.5px;
  color: #4a4136;
  border-bottom: 1px solid #ece4d7;
  border-right: 1px solid #f1ece4;
  vertical-align: middle;
  text-align: center;
  line-height: 1.5;
}

/* Sticky First Column */
.comparison-table td:first-child {
  position: sticky;
  left: 0;
  z-index: 8;
  background: inherit;
  text-align: left;
  padding-left: 20px;
  font-weight: 700;
  color: var(--forest-dark);
  border-right: 2px solid #e0d6c5;
}

.comparison-table tbody tr.main-row:hover td:first-child {
  background: #e4f2e7 !important;
}

/* Brand Group Branding Pill */
.brand-group-cell {
  display: flex;
  align-items: center;
  gap: 10px;
}

.brand-monogram {
  width: 32px;
  height: 32px;
  border-radius: 8px;
  background: linear-gradient(135deg, var(--forest), var(--forest-light));
  color: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: var(--font-heading);
  font-size: 14px;
  font-weight: 700;
  flex-shrink: 0;
  border: 1px solid rgba(212, 175, 55, 0.4);
}

.brand-group-name {
  font-size: 14px;
  font-weight: 700;
  color: var(--forest-dark);
  line-height: 1.25;
}

/* Sub-Brands & Positioning Cells */
.comparison-table td:nth-child(2) {
  text-align: left;
  padding-left: 14px;
  color: var(--forest);
  font-weight: 600;
  font-size: 12.8px;
  line-height: 1.6;
}

.sub-brands-list {
  display: flex;
  flex-wrap: wrap;
  gap: 4px;
}

.sub-brand-tag {
  display: inline-block;
  background: rgba(11, 61, 46, 0.07);
  color: var(--forest);
  border: 1px solid rgba(11, 61, 46, 0.14);
  padding: 2px 7px;
  border-radius: 4px;
  font-size: 11.5px;
  font-weight: 600;
  white-space: nowrap;
}

.comparison-table td:nth-child(3) {
  text-align: left;
  padding-left: 14px;
  font-size: 12.5px;
  color: var(--ink-soft);
  line-height: 1.55;
}

/* Badges for Level Values */
.tbl-badge {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 4px;
  padding: 4px 10px;
  border-radius: 6px;
  font-size: 12px;
  font-weight: 700;
  white-space: nowrap;
  letter-spacing: 0.2px;
  min-width: 68px;
}

.tbl-badge.high {
  background: rgba(18, 132, 90, 0.12);
  color: #0f6848;
  border: 1px solid rgba(18, 132, 90, 0.28);
}

.tbl-badge.medium {
  background: rgba(212, 175, 55, 0.14);
  color: #8a5b12;
  border: 1px solid rgba(212, 175, 55, 0.35);
}

.tbl-badge.low {
  background: rgba(120, 135, 128, 0.12);
  color: #526058;
  border: 1px solid rgba(120, 135, 128, 0.22);
}

.tbl-badge.low-medium {
  background: rgba(212, 140, 55, 0.12);
  color: #9c5c16;
  border: 1px solid rgba(212, 140, 55, 0.28);
}

/* Reference Column */
.ref-badge {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 4px 8px;
  border-radius: 6px;
  font-size: 11.5px;
  font-weight: 600;
  color: var(--ink-soft);
  background: #f4ede2;
  border: 1px solid #ded3c1;
  white-space: nowrap;
}

.ref-badge i {
  color: var(--gold-dark);
  font-size: 11px;
}

/* Plus Expand Button */
.expand-btn {
  width: 32px;
  height: 32px;
  border: none;
  border-radius: 50%;
  background: var(--forest);
  color: #ffffff;
  font-size: 16px;
  cursor: pointer;
  transition: var(--transition);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 4px 10px rgba(11, 61, 46, 0.2);
}

.expand-btn:hover {
  background: var(--gold-dark);
  color: #ffffff;
  transform: scale(1.1);
}

.expand-btn.expanded {
  background: var(--gold-dark);
  transform: rotate(45deg);
}

/* Expandable Details Drawer Row */
.drawer-row {
  display: none;
  background: #fbf9f4 !important;
}

.drawer-row.active {
  display: table-row;
}

.drawer-cell {
  padding: 24px 30px !important;
  text-align: left !important;
  border-bottom: 2px solid var(--gold-border) !important;
  background: #fdfbf7 !important;
}

.drawer-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
}

.drawer-card {
  background: #ffffff;
  border-radius: var(--radius-sm);
  padding: 16px 18px;
  border: 1px solid var(--border-light);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
}

.drawer-card h5 {
  font-family: var(--font-heading);
  font-size: 1.15rem;
  font-weight: 700;
  color: var(--forest-dark);
  margin: 0 0 10px;
  display: flex;
  align-items: center;
  gap: 8px;
}

.drawer-card h5 i {
  color: var(--gold-dark);
  font-size: 14px;
}

.drawer-card p {
  font-size: 12.5px;
  color: var(--ink-soft);
  margin: 0;
  line-height: 1.6;
}

.drawer-card ul {
  margin: 0;
  padding-left: 18px;
  font-size: 12.5px;
  color: var(--ink-soft);
}

.drawer-card ul li {
  margin-bottom: 5px;
}

/* Custom Table Scrollbar */
.comparison-table-wrapper::-webkit-scrollbar {
  height: 9px;
}

.comparison-table-wrapper::-webkit-scrollbar-track {
  background: #ece3d6;
  border-radius: 50px;
}

.comparison-table-wrapper::-webkit-scrollbar-thumb {
  background: var(--forest);
  border-radius: 50px;
}

.comparison-table-wrapper::-webkit-scrollbar-thumb:hover {
  background: var(--forest-light);
}

/* =========================================================
   6. BOTTOM LEGAL & ADVISORY NOTE
========================================================= */
.comparison-note {
  margin-top: 26px;
  background: #efe7d7;
  border: 1px solid #dfd2bc;
  border-left: 6px solid var(--forest);
  border-radius: 10px;
  padding: 18px 24px;
  color: #6a6258;
  font-size: 14px;
  line-height: 1.75;
  display: flex;
  align-items: flex-start;
  gap: 14px;
}

.comparison-note i {
  color: var(--forest);
  font-size: 20px;
  margin-top: 2px;
  flex-shrink: 0;
}

.comparison-note strong {
  color: var(--forest);
  font-weight: 700;
}

/* =========================================================
   7. TAKEAWAYS & ADVISORY HIGHLIGHTS
========================================================= */
.insights-section {
  padding: 60px 0;
  background: #ffffff;
  border-top: 1px solid var(--border-light);
  border-bottom: 1px solid var(--border-light);
}

.insights-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 28px;
}

.insight-card {
  background: #fdfbf7;
  border-radius: var(--radius-md);
  padding: 30px 26px;
  border: 1px solid var(--border-light);
  transition: var(--transition);
  position: relative;
  overflow: hidden;
}

.insight-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 16px 40px rgba(0, 0, 0, 0.07);
  border-color: var(--gold-border);
}

.insight-header {
  display: flex;
  align-items: center;
  gap: 14px;
  margin-bottom: 16px;
}

.insight-icon {
  width: 44px;
  height: 44px;
  border-radius: 12px;
  background: var(--forest-pale);
  color: var(--forest);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  flex-shrink: 0;
}

.insight-card:hover .insight-icon {
  background: var(--forest);
  color: var(--gold-light);
}

.insight-header h4 {
  font-family: var(--font-heading);
  font-size: 1.4rem;
  font-weight: 700;
  color: var(--forest-dark);
  margin: 0;
  line-height: 1.2;
}

.insight-card p {
  font-size: 13.5px;
  color: var(--ink-soft);
  line-height: 1.65;
  margin: 0;
}

/* =========================================================
   8. ADVISORY CTA BANNER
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
   9. RESPONSIVE OPTIMIZATIONS
========================================================= */
@media (max-width: 1200px) {
  .kpi-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  .insights-grid {
    grid-template-columns: 1fr;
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
  .comparison-header h2 {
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
  .kpi-grid {
    grid-template-columns: 1fr;
  }
  .matrix-toolbar {
    flex-direction: column;
    align-items: stretch;
  }
  .search-box-wrap {
    min-width: 100%;
  }
  .drawer-grid {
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
            <i class="fa-solid fa-globe"></i> GLOBAL HOTEL CHAINS • OWNER FIT MATRIX
          </div>

          <h1>
            International Brand <span class="gold-gradient-text">Comparison &amp; Advisory</span>
          </h1>

          <div class="hero-gold-line"></div>

          <p>
            Objective, institutional comparison across the world's leading hotel conglomerates — Marriott, Hilton, Hyatt, Accor, IHG, Radisson, Wyndham, Minor &amp; Best Western. Benchmark global loyalty engines, direct booking power, PIP standards, and central fee loads before committing your asset.
          </p>

          <div class="hero-action-buttons">
            <a href="#comparisonTable" class="btn-hero-primary">
              <i class="fa-solid fa-table-list"></i> Explore Global Matrix
            </a>
            <a href="{{ Route::has('brand.brand-fit-score') ? route('brand.brand-fit-score') : '#brand-fit-score' }}" class="btn-hero-outline">
              <i class="fa-solid fa-bullseye"></i> Calculate Brand Fit
            </a>
          </div>

          <!-- 3 Mini Feature Cards -->
          <div class="hero-features-row">
            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-users-viewfinder"></i></div>
              <div>
                <h5>Loyalty Engines</h5>
                <p>200M+ global members</p>
              </div>
            </div>

            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-percent"></i></div>
              <div>
                <h5>Fee Overheads</h5>
                <p>Base, royalty &amp; system</p>
              </div>
            </div>

            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
              <div>
                <h5>Brand PIP Cycles</h5>
                <p>Technical CAPEX specs</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Side Image Showcase -->
        <div class="brand-hero-right">
          <div class="hero-image-frame">
            <img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=900&q=80" alt="International Hotel Brands Comparison">
            
            <div class="floating-stat-badge pos-top-left">
              <div class="badge-icon"><i class="fa-solid fa-earth-americas"></i></div>
              <div>
                <h4>9 Global Giants</h4>
                <p>World's Largest Operators</p>
              </div>
            </div>

            <div class="floating-stat-badge pos-bottom-right">
              <div class="badge-icon"><i class="fa-solid fa-scale-balanced"></i></div>
              <div>
                <h4>100% Owner Focus</h4>
                <p>Commercial Transparency</p>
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
      <a href="{{ Route::has('brand.international-brands') ? route('brand.international-brands') : '#international-brands' }}" class="brand-nav-item active">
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
     3. EXECUTIVE KPI METRICS
========================================================= -->
<section class="comparison-stats-section">
  <div class="container">
    <div class="kpi-grid">
      
      <div class="kpi-card">
        <div class="kpi-icon"><i class="fa-solid fa-earth-globe"></i></div>
        <div class="kpi-data">
          <h3>9 Conglomerates</h3>
          <p>Global hospitality powerhouses spanning 120+ international markets.</p>
        </div>
      </div>

      <div class="kpi-card">
        <div class="kpi-icon"><i class="fa-solid fa-tags"></i></div>
        <div class="kpi-data">
          <h3>100+ Brands</h3>
          <p>From Ultra-Luxury Icons to Focused-Service &amp; Extended Stay Flags.</p>
        </div>
      </div>

      <div class="kpi-card">
        <div class="kpi-icon"><i class="fa-solid fa-id-card-clip"></i></div>
        <div class="kpi-data">
          <h3>200M+ Loyalty Pool</h3>
          <p>Direct inbound international traveler demand and corporate contracts.</p>
        </div>
      </div>

      <div class="kpi-card">
        <div class="kpi-icon"><i class="fa-solid fa-calculator"></i></div>
        <div class="kpi-data">
          <h3>Total Cost of Brand</h3>
          <p>Evaluating royalty, reservation fees &amp; PIP capital requirements.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- =========================================================
     4. INTERNATIONAL BRAND COMPARISON TABLE SECTION
========================================================= -->
<section class="international-brand-section" id="comparisonTable">
  <div class="container">

    <!-- Header -->
    <div class="comparison-header">
      <span class="section-tag">
        <i class="fa-solid fa-globe"></i> GLOBAL OPERATOR &amp; FRANCHISOR MATRIX
      </span>
      <h2>International Brand Comparison</h2>
      <p>
        International Brand Groups — Owner Fit Comparison. Each group brings extensive worldwide distribution, multi-tiered loyalty ecosystems and rigorous brand standards, balanced against stringent technical PIP guidelines, system fee structures and operational covenants.
      </p>
    </div>

    <!-- Toolbar: Filters & Live Search -->
    <div class="matrix-toolbar">
      <div class="filter-pills-group" id="filterGroup">
        <button class="filter-pill active" data-filter="all">
          <i class="fa-solid fa-border-all"></i> All Groups (9)
        </button>
        <button class="filter-pill" data-filter="big5">
          <i class="fa-solid fa-crown"></i> Global Big 5 Powerhouses
        </button>
        <button class="filter-pill" data-filter="midscale">
          <i class="fa-solid fa-briefcase"></i> Midscale &amp; Franchise Specialists
        </button>
        <button class="filter-pill" data-filter="lifestyle">
          <i class="fa-solid fa-umbrella-beach"></i> Experiential &amp; Resort Focus
        </button>
      </div>

      <div class="search-box-wrap">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="brandSearchInput" class="search-input" placeholder="Search brand group or sub-brand...">
      </div>
    </div>

    <!-- Legend -->
    <div class="matrix-legend">
      <span class="matrix-legend-title"><i class="fa-solid fa-circle-question"></i> Rating Scale:</span>
      <span class="legend-item"><span class="legend-dot high"></span> <strong>High</strong>: Dominant global presence / High appetite</span>
      <span class="legend-item"><span class="legend-dot medium"></span> <strong>Medium</strong>: Balanced standard / Moderate flexibility</span>
      <span class="legend-item"><span class="legend-dot low"></span> <strong>Low</strong>: Selective deployment / High entry bar</span>
      <span style="margin-left: auto; color: var(--gold-dark); font-weight: 600;"><i class="fa-solid fa-circle-plus"></i> Click (+) on any row for deep-dive details</span>
    </div>

    <!-- Table Wrapper -->
    <div class="comparison-table-wrapper">
      <table class="comparison-table" id="brandTable">
        <thead>
          <tr>
            <th>Brand Group</th>
            <th>Major Brands</th>
            <th>Market Positioning</th>
            <th>Distribution</th>
            <th>Loyalty</th>
            <th>Flexibility</th>
            <th>Standards</th>
            <th>CAPEX</th>
            <th>Management</th>
            <th>Franchise</th>
            <th>Luxury</th>
            <th>Midscale</th>
            <th>Reference</th>
            <th>Details</th>
          </tr>
        </thead>
        <tbody>

          <!-- 1. Marriott International -->
          <tr class="main-row" data-category="big5" data-search="marriott international ritz-carlton st regis jw marriott w luxury collection westin sheraton le meridien autograph tribute renaissance courtyard four points ac aloft moxy fairfield">
            <td>
              <div class="brand-group-cell">
                <div class="brand-monogram">MI</div>
                <div class="brand-group-name">Marriott International<br><small style="font-size: 11px; color: var(--ink-faint); font-weight: 500;">(NASDAQ: MAR)</small></div>
              </div>
            </td>
            <td>
              <div class="sub-brands-list">
                <span class="sub-brand-tag">Ritz-Carlton</span>
                <span class="sub-brand-tag">St. Regis</span>
                <span class="sub-brand-tag">JW Marriott</span>
                <span class="sub-brand-tag">W</span>
                <span class="sub-brand-tag">Luxury Collection</span>
                <span class="sub-brand-tag">Marriott</span>
                <span class="sub-brand-tag">Westin</span>
                <span class="sub-brand-tag">Sheraton</span>
                <span class="sub-brand-tag">Le Méridien</span>
                <span class="sub-brand-tag">Autograph Collection</span>
                <span class="sub-brand-tag">Tribute</span>
                <span class="sub-brand-tag">Renaissance</span>
                <span class="sub-brand-tag">Courtyard</span>
                <span class="sub-brand-tag">Four Points</span>
                <span class="sub-brand-tag">AC Hotels</span>
                <span class="sub-brand-tag">Aloft</span>
                <span class="sub-brand-tag">Moxy</span>
                <span class="sub-brand-tag">Fairfield</span>
              </div>
            </td>
            <td>Luxury to select-service across 30+ distinctive global brands</td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge low">Low</span></td>
            <td><span class="ref-badge"><i class="fa-solid fa-building"></i> Official source</span></td>
            <td>
              <button class="expand-btn" title="View brand breakdown" data-target="drawer-marriott">+</button>
            </td>
          </tr>
          <!-- Drawer 1: Marriott -->
          <tr class="drawer-row" id="drawer-marriott">
            <td colspan="14" class="drawer-cell">
              <div class="drawer-grid">
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-gem"></i> Portfolio &amp; Reach</h5>
                  <p><strong>Flagship Brands:</strong> Ritz-Carlton, St. Regis, JW Marriott, Marriott, Westin, Sheraton.</p>
                  <p><strong>Loyalty Powerhouse:</strong> Marriott Bonvoy with 200M+ global members generating ~50%+ direct channel room nights.</p>
                </div>
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-thumbs-up"></i> Owner Advantages</h5>
                  <ul>
                    <li>Highest global corporate direct account penetration and RFP billing.</li>
                    <li>Unrivaled international luxury wedding and leisure traveler pull.</li>
                    <li>Comprehensive brand ladder allowing precise segmentation fit.</li>
                  </ul>
                </div>
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-triangle-exclamation"></i> Owner Watchouts</h5>
                  <ul>
                    <li>High Total Cost of Brand (Base + Incentive + Central Marketing + Bonvoy + Tech fees).</li>
                    <li>Rigorous Property Improvement Plans (PIP) with mandatory vendor sourcing.</li>
                    <li>Territorial exclusivity radius is tightly defined in dense urban markets.</li>
                  </ul>
                </div>
              </div>
            </td>
          </tr>

          <!-- 2. Hilton -->
          <tr class="main-row" data-category="big5" data-search="hilton waldorf astoria lxr conrad hilton curio collection tapestry doubletree hilton garden inn hampton embassy suites tru spark motto">
            <td>
              <div class="brand-group-cell">
                <div class="brand-monogram">HL</div>
                <div class="brand-group-name">Hilton<br><small style="font-size: 11px; color: var(--ink-faint); font-weight: 500;">(NYSE: HLT)</small></div>
              </div>
            </td>
            <td>
              <div class="sub-brands-list">
                <span class="sub-brand-tag">Waldorf Astoria</span>
                <span class="sub-brand-tag">LXR</span>
                <span class="sub-brand-tag">Conrad</span>
                <span class="sub-brand-tag">Hilton</span>
                <span class="sub-brand-tag">Curio Collection</span>
                <span class="sub-brand-tag">Tapestry</span>
                <span class="sub-brand-tag">DoubleTree</span>
                <span class="sub-brand-tag">Hilton Garden Inn</span>
                <span class="sub-brand-tag">Hampton</span>
                <span class="sub-brand-tag">Embassy Suites</span>
                <span class="sub-brand-tag">Tru</span>
                <span class="sub-brand-tag">Spark</span>
                <span class="sub-brand-tag">Motto</span>
              </div>
            </td>
            <td>Luxury to premium economy + high-growth conversion collection brands</td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge low">Low</span></td>
            <td><span class="ref-badge"><i class="fa-solid fa-building"></i> Official source</span></td>
            <td>
              <button class="expand-btn" title="View brand breakdown" data-target="drawer-hilton">+</button>
            </td>
          </tr>
          <!-- Drawer 2: Hilton -->
          <tr class="drawer-row" id="drawer-hilton">
            <td colspan="14" class="drawer-cell">
              <div class="drawer-grid">
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-gem"></i> Portfolio &amp; Reach</h5>
                  <p><strong>Flagship Brands:</strong> Waldorf Astoria, Conrad, Hilton, DoubleTree by Hilton.</p>
                  <p><strong>Loyalty Engine:</strong> Hilton Honors with 180M+ members and industry-leading app engagement.</p>
                </div>
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-thumbs-up"></i> Owner Advantages</h5>
                  <ul>
                    <li>DoubleTree &amp; Hilton Garden Inn are proven commercial revenue drivers.</li>
                    <li>Curio &amp; Tapestry offer independent hotel conversions with soft brand flexibility.</li>
                    <li>Strong commercial support and global sales offices in 120+ countries.</li>
                  </ul>
                </div>
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-triangle-exclamation"></i> Owner Watchouts</h5>
                  <ul>
                    <li>Selective franchise appetite in emerging Asian markets (often requires pre-approved HMA).</li>
                    <li>Strict digital key, IT infrastructure, and guest room spec conformity.</li>
                    <li>Liquidated damages clauses apply on premature contract exit.</li>
                  </ul>
                </div>
              </div>
            </td>
          </tr>

          <!-- 3. Hyatt -->
          <tr class="main-row" data-category="big5" data-search="hyatt hotels corporation park hyatt grand hyatt hyatt regency centric alila andaz thompson jdv unbound destination miraval hyatt place hyatt house">
            <td>
              <div class="brand-group-cell">
                <div class="brand-monogram">HY</div>
                <div class="brand-group-name">Hyatt<br><small style="font-size: 11px; color: var(--ink-faint); font-weight: 500;">(NYSE: H)</small></div>
              </div>
            </td>
            <td>
              <div class="sub-brands-list">
                <span class="sub-brand-tag">Park Hyatt</span>
                <span class="sub-brand-tag">Grand Hyatt</span>
                <span class="sub-brand-tag">Hyatt Regency</span>
                <span class="sub-brand-tag">Hyatt Centric</span>
                <span class="sub-brand-tag">Alila</span>
                <span class="sub-brand-tag">Andaz</span>
                <span class="sub-brand-tag">Thompson</span>
                <span class="sub-brand-tag">JdV</span>
                <span class="sub-brand-tag">Unbound Collection</span>
                <span class="sub-brand-tag">Destination</span>
                <span class="sub-brand-tag">Miraval</span>
                <span class="sub-brand-tag">Hyatt Place</span>
                <span class="sub-brand-tag">Hyatt House</span>
              </div>
            </td>
            <td>Luxury, design lifestyle, grand convention &amp; upscale select-service</td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="ref-badge"><i class="fa-solid fa-building"></i> Official source</span></td>
            <td>
              <button class="expand-btn" title="View brand breakdown" data-target="drawer-hyatt">+</button>
            </td>
          </tr>
          <!-- Drawer 3: Hyatt -->
          <tr class="drawer-row" id="drawer-hyatt">
            <td colspan="14" class="drawer-cell">
              <div class="drawer-grid">
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-gem"></i> Portfolio &amp; Reach</h5>
                  <p><strong>Flagship Brands:</strong> Park Hyatt, Grand Hyatt, Alila, Andaz, Hyatt Regency.</p>
                  <p><strong>Loyalty Engine:</strong> World of Hyatt with the highest member spend per room night among global chains.</p>
                </div>
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-thumbs-up"></i> Owner Advantages</h5>
                  <ul>
                    <li>Superior F&amp;B and banqueting revenue per available square foot.</li>
                    <li>Alila &amp; Andaz deliver world-class experiential and lifestyle resort ADRs.</li>
                    <li>Highly collaborative senior leadership relationship with hotel owners.</li>
                  </ul>
                </div>
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-triangle-exclamation"></i> Owner Watchouts</h5>
                  <ul>
                    <li>High capital expenditure requirements for Grand Hyatt convention public spaces.</li>
                    <li>Smaller total hotel network than Marriott, meaning less presence in tertiary towns.</li>
                    <li>Strict design review panel and international interior consultant approvals.</li>
                  </ul>
                </div>
              </div>
            </td>
          </tr>

          <!-- 4. Accor -->
          <tr class="main-row" data-category="big5" data-search="accor raffles fairmont sofitel mgallery pullman swissotel movenpick novotel mercure ibis ibis styles tribe ennismore sbe delano mondrian">
            <td>
              <div class="brand-group-cell">
                <div class="brand-monogram">AC</div>
                <div class="brand-group-name">Accor<br><small style="font-size: 11px; color: var(--ink-faint); font-weight: 500;">(Euronext: AC)</small></div>
              </div>
            </td>
            <td>
              <div class="sub-brands-list">
                <span class="sub-brand-tag">Raffles</span>
                <span class="sub-brand-tag">Fairmont</span>
                <span class="sub-brand-tag">Sofitel</span>
                <span class="sub-brand-tag">MGallery</span>
                <span class="sub-brand-tag">Pullman</span>
                <span class="sub-brand-tag">Swissôtel</span>
                <span class="sub-brand-tag">Mövenpick</span>
                <span class="sub-brand-tag">Novotel</span>
                <span class="sub-brand-tag">Mercure</span>
                <span class="sub-brand-tag">ibis</span>
                <span class="sub-brand-tag">ibis Styles</span>
                <span class="sub-brand-tag">TRIBE</span>
                <span class="sub-brand-tag">Ennismore</span>
              </div>
            </td>
            <td>Luxury heritage to economy + world's largest lifestyle hotel platform (Ennismore)</td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="ref-badge"><i class="fa-solid fa-building"></i> Official source</span></td>
            <td>
              <button class="expand-btn" title="View brand breakdown" data-target="drawer-accor">+</button>
            </td>
          </tr>
          <!-- Drawer 4: Accor -->
          <tr class="drawer-row" id="drawer-accor">
            <td colspan="14" class="drawer-cell">
              <div class="drawer-grid">
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-gem"></i> Portfolio &amp; Reach</h5>
                  <p><strong>Flagship Brands:</strong> Raffles, Fairmont, Sofitel, Novotel, ibis.</p>
                  <p><strong>Lifestyle Leader:</strong> Ennismore joint venture (Mondrian, SLS, Hyde, Delano, Mama Shelter, 25hours).</p>
                </div>
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-thumbs-up"></i> Owner Advantages</h5>
                  <ul>
                    <li>Dominant European, Middle Eastern, and Asia-Pacific traveler catchment.</li>
                    <li>Novotel &amp; ibis are legendary cashflow engines with predictable GOP margins.</li>
                    <li>ALL (Accor Live Limitless) loyalty network with diverse lifestyle partnerships.</li>
                  </ul>
                </div>
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-triangle-exclamation"></i> Owner Watchouts</h5>
                  <ul>
                    <li>Two distinct operating divisions: Luxury &amp; Lifestyle vs Premium, Midscale &amp; Economy.</li>
                    <li>North American outbound distribution is comparatively smaller than Marriott/Hilton.</li>
                    <li>Ennismore lifestyle brands carry higher creative F&amp;B operational intensity.</li>
                  </ul>
                </div>
              </div>
            </td>
          </tr>

          <!-- 5. IHG Hotels & Resorts -->
          <tr class="main-row" data-category="big5" data-search="ihg hotels resorts intercontinental six senses regent vignette kimpton hotel indigo voco crowne plaza holiday inn express garner staybridge suites">
            <td>
              <div class="brand-group-cell">
                <div class="brand-monogram">IHG</div>
                <div class="brand-group-name">IHG Hotels &amp; Resorts<br><small style="font-size: 11px; color: var(--ink-faint); font-weight: 500;">(LSE / NYSE: IHG)</small></div>
              </div>
            </td>
            <td>
              <div class="sub-brands-list">
                <span class="sub-brand-tag">Six Senses</span>
                <span class="sub-brand-tag">Regent</span>
                <span class="sub-brand-tag">InterContinental</span>
                <span class="sub-brand-tag">Vignette Collection</span>
                <span class="sub-brand-tag">Kimpton</span>
                <span class="sub-brand-tag">Hotel Indigo</span>
                <span class="sub-brand-tag">voco</span>
                <span class="sub-brand-tag">Crowne Plaza</span>
                <span class="sub-brand-tag">Holiday Inn</span>
                <span class="sub-brand-tag">Holiday Inn Express</span>
                <span class="sub-brand-tag">Garner</span>
                <span class="sub-brand-tag">Staybridge</span>
              </div>
            </td>
            <td>Luxury wellness to economy conversion + proven midscale powerhouse</td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="ref-badge"><i class="fa-solid fa-building"></i> Official source</span></td>
            <td>
              <button class="expand-btn" title="View brand breakdown" data-target="drawer-ihg">+</button>
            </td>
          </tr>
          <!-- Drawer 5: IHG -->
          <tr class="drawer-row" id="drawer-ihg">
            <td colspan="14" class="drawer-cell">
              <div class="drawer-grid">
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-gem"></i> Portfolio &amp; Reach</h5>
                  <p><strong>Flagship Brands:</strong> Six Senses, Regent, InterContinental, Holiday Inn, voco.</p>
                  <p><strong>Loyalty Engine:</strong> IHG One Rewards with 130M+ members and strong global direct share.</p>
                </div>
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-thumbs-up"></i> Owner Advantages</h5>
                  <ul>
                    <li>Holiday Inn &amp; Holiday Inn Express are the world's most recognized hotel flags.</li>
                    <li>voco &amp; Vignette Collection offer fast, cost-efficient conversion pathways.</li>
                    <li>Six Senses is the global benchmark for ultra-luxury sustainability and wellness.</li>
                  </ul>
                </div>
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-triangle-exclamation"></i> Owner Watchouts</h5>
                  <ul>
                    <li>Crowne Plaza positioning in some regions requires modernization PIP capex.</li>
                    <li>Six Senses has very strict site density and organic building material requirements.</li>
                    <li>Franchise QA audits are conducted strictly on semi-annual schedules.</li>
                  </ul>
                </div>
              </div>
            </td>
          </tr>

          <!-- 6. Radisson Hotel Group -->
          <tr class="main-row" data-category="midscale" data-search="radisson hotel group radisson collection blu red individuals park plaza park inn country inn suites jin jiang">
            <td>
              <div class="brand-group-cell">
                <div class="brand-monogram">RH</div>
                <div class="brand-group-name">Radisson Hotel Group<br><small style="font-size: 11px; color: var(--ink-faint); font-weight: 500;">(Jin Jiang Owned)</small></div>
              </div>
            </td>
            <td>
              <div class="sub-brands-list">
                <span class="sub-brand-tag">Radisson Collection</span>
                <span class="sub-brand-tag">Radisson Blu</span>
                <span class="sub-brand-tag">Radisson</span>
                <span class="sub-brand-tag">Radisson RED</span>
                <span class="sub-brand-tag">Radisson Individuals</span>
                <span class="sub-brand-tag">Park Plaza</span>
                <span class="sub-brand-tag">Park Inn</span>
                <span class="sub-brand-tag">Country Inn &amp; Suites</span>
              </div>
            </td>
            <td>Upper-upscale to midscale + design lifestyle &amp; independent collection</td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge low">Low</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="ref-badge"><i class="fa-solid fa-building"></i> Official source</span></td>
            <td>
              <button class="expand-btn" title="View brand breakdown" data-target="drawer-radisson">+</button>
            </td>
          </tr>
          <!-- Drawer 6: Radisson -->
          <tr class="drawer-row" id="drawer-radisson">
            <td colspan="14" class="drawer-cell">
              <div class="drawer-grid">
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-gem"></i> Portfolio &amp; Reach</h5>
                  <p><strong>Flagship Brands:</strong> Radisson Blu, Radisson Collection, Radisson RED, Park Inn.</p>
                  <p><strong>Market Strength:</strong> Strongest international brand footprint in India &amp; EMEA secondary cities.</p>
                </div>
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-thumbs-up"></i> Owner Advantages</h5>
                  <ul>
                    <li>Deep market penetration in Tier 1, 2, and 3 regional business centers.</li>
                    <li>Radisson Individuals offers agile soft-brand affiliation for operating hotels.</li>
                    <li>High domestic corporate and banquet wedding billing capture in emerging hubs.</li>
                  </ul>
                </div>
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-triangle-exclamation"></i> Owner Watchouts</h5>
                  <ul>
                    <li>Americas operations separate from EMEA/APAC (Americas acquired by Choice Hotels).</li>
                    <li>Radisson Rewards loyalty share is lower than Marriott Bonvoy or Hilton Honors.</li>
                    <li>Multiple sub-brands (Radisson vs Radisson Blu vs RED) require clear micro-market zoning.</li>
                  </ul>
                </div>
              </div>
            </td>
          </tr>

          <!-- 7. Wyndham Hotels & Resorts -->
          <tr class="main-row" data-category="midscale" data-search="wyndham hotels resorts wyndham grand ramada howard johnson days inn super 8 la quinta registry trademark tryp microtel">
            <td>
              <div class="brand-group-cell">
                <div class="brand-monogram">WY</div>
                <div class="brand-group-name">Wyndham Hotels<br><small style="font-size: 11px; color: var(--ink-faint); font-weight: 500;">(NYSE: WH)</small></div>
              </div>
            </td>
            <td>
              <div class="sub-brands-list">
                <span class="sub-brand-tag">Wyndham Grand</span>
                <span class="sub-brand-tag">Wyndham</span>
                <span class="sub-brand-tag">Ramada</span>
                <span class="sub-brand-tag">Howard Johnson</span>
                <span class="sub-brand-tag">Days Inn</span>
                <span class="sub-brand-tag">Super 8</span>
                <span class="sub-brand-tag">La Quinta</span>
                <span class="sub-brand-tag">Registry Collection</span>
                <span class="sub-brand-tag">Trademark</span>
                <span class="sub-brand-tag">TRYP</span>
                <span class="sub-brand-tag">Microtel</span>
              </div>
            </td>
            <td>Upscale to economy focused service + the world's largest hotel franchisor</td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge low">Low</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge low">Low</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="ref-badge"><i class="fa-solid fa-building"></i> Official source</span></td>
            <td>
              <button class="expand-btn" title="View brand breakdown" data-target="drawer-wyndham">+</button>
            </td>
          </tr>
          <!-- Drawer 7: Wyndham -->
          <tr class="drawer-row" id="drawer-wyndham">
            <td colspan="14" class="drawer-cell">
              <div class="drawer-grid">
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-gem"></i> Portfolio &amp; Reach</h5>
                  <p><strong>Flagship Brands:</strong> Ramada by Wyndham, Wyndham Grand, Trademark Collection.</p>
                  <p><strong>Scale:</strong> World's largest pure-play franchisor with ~9,100 hotels globally.</p>
                </div>
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-thumbs-up"></i> Owner Advantages</h5>
                  <ul>
                    <li>100% franchise-friendly model with high operational autonomy for owners.</li>
                    <li>Ramada is exceptionally well recognized in secondary and highway markets.</li>
                    <li>Low entry fee barriers and modular conversion standards.</li>
                  </ul>
                </div>
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-triangle-exclamation"></i> Owner Watchouts</h5>
                  <ul>
                    <li>Limited brand power for top-tier urban luxury assets.</li>
                    <li>Heavy reliance on owner's own localized sales &amp; marketing execution.</li>
                    <li>Wyndham Rewards loyalty pool in Asia is still scaling up.</li>
                  </ul>
                </div>
              </div>
            </td>
          </tr>

          <!-- 8. Minor Hotels -->
          <tr class="main-row" data-category="lifestyle" data-search="minor hotels anantara avani nh collection nh hotels tivoli oaks elewana bangkok thailand">
            <td>
              <div class="brand-group-cell">
                <div class="brand-monogram">MN</div>
                <div class="brand-group-name">Minor Hotels<br><small style="font-size: 11px; color: var(--ink-faint); font-weight: 500;">(SET: MINT)</small></div>
              </div>
            </td>
            <td>
              <div class="sub-brands-list">
                <span class="sub-brand-tag">Anantara</span>
                <span class="sub-brand-tag">Avani</span>
                <span class="sub-brand-tag">NH Collection</span>
                <span class="sub-brand-tag">NH Hotels</span>
                <span class="sub-brand-tag">Tivoli</span>
                <span class="sub-brand-tag">Oaks</span>
                <span class="sub-brand-tag">Elewana</span>
              </div>
            </td>
            <td>Luxury experiential resorts, urban lifestyle &amp; European upper-upscale</td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge low">Low</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="ref-badge"><i class="fa-solid fa-chart-line"></i> Industry benchmark</span></td>
            <td>
              <button class="expand-btn" title="View brand breakdown" data-target="drawer-minor">+</button>
            </td>
          </tr>
          <!-- Drawer 8: Minor -->
          <tr class="drawer-row" id="drawer-minor">
            <td colspan="14" class="drawer-cell">
              <div class="drawer-grid">
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-gem"></i> Portfolio &amp; Reach</h5>
                  <p><strong>Flagship Brands:</strong> Anantara Hotels, Resorts &amp; Spas, Avani, NH Collection.</p>
                  <p><strong>Global Alliance:</strong> Major shareholder and founder member of Global Hotel Alliance (GHA DISCOVERY).</p>
                </div>
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-thumbs-up"></i> Owner Advantages</h5>
                  <ul>
                    <li>Exceptional luxury resort ADRs and signature indigenous spa/wellness concepts.</li>
                    <li>NH Collection provides outstanding design &amp; F&amp;B for urban business hotels.</li>
                    <li>Owner-operator heritage means commercial terms reflect owner perspective.</li>
                  </ul>
                </div>
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-triangle-exclamation"></i> Owner Watchouts</h5>
                  <ul>
                    <li>Anantara brand requires scenic beachfront, wilderness, or historic heritage sites.</li>
                    <li>Very selective franchise deployment (prefers direct management partnerships).</li>
                    <li>Smaller domestic corporate RFP sales force compared to mega-chains.</li>
                  </ul>
                </div>
              </div>
            </td>
          </tr>

          <!-- 9. Best Western Hotels & Resorts -->
          <tr class="main-row" data-category="midscale" data-search="best western hotels resorts bwh hotel group plus premier bw signature collection surestay worldhotels">
            <td>
              <div class="brand-group-cell">
                <div class="brand-monogram">BW</div>
                <div class="brand-group-name">Best Western<br><small style="font-size: 11px; color: var(--ink-faint); font-weight: 500;">(BWH Hotel Group)</small></div>
              </div>
            </td>
            <td>
              <div class="sub-brands-list">
                <span class="sub-brand-tag">Best Western</span>
                <span class="sub-brand-tag">Best Western Plus</span>
                <span class="sub-brand-tag">Best Western Premier</span>
                <span class="sub-brand-tag">BW Signature Collection</span>
                <span class="sub-brand-tag">BW Premier Collection</span>
                <span class="sub-brand-tag">SureStay</span>
                <span class="sub-brand-tag">WorldHotels</span>
              </div>
            </td>
            <td>Midscale to upper-upscale + luxury soft brand collection (WorldHotels)</td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge low">Low</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge medium">Medium</span></td>
            <td><span class="tbl-badge low">Low</span></td>
            <td><span class="tbl-badge high"><i class="fa-solid fa-circle-check"></i> High</span></td>
            <td><span class="ref-badge"><i class="fa-solid fa-building"></i> Official source</span></td>
            <td>
              <button class="expand-btn" title="View brand breakdown" data-target="drawer-bestwestern">+</button>
            </td>
          </tr>
          <!-- Drawer 9: Best Western -->
          <tr class="drawer-row" id="drawer-bestwestern">
            <td colspan="14" class="drawer-cell">
              <div class="drawer-grid">
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-gem"></i> Portfolio &amp; Reach</h5>
                  <p><strong>Flagship Brands:</strong> Best Western Premier, WorldHotels Luxury/Elite/Crafted Collection.</p>
                  <p><strong>Membership Model:</strong> BWH Hotel Group with 4,300+ properties worldwide.</p>
                </div>
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-thumbs-up"></i> Owner Advantages</h5>
                  <ul>
                    <li>WorldHotels provides luxury soft-branding with full independent operational freedom.</li>
                    <li>Competitive fee structure based on membership/royalty rather than heavy management takes.</li>
                    <li>Ideal for established independent hotels seeking global GDS and corporate booking access.</li>
                  </ul>
                </div>
                <div class="drawer-card">
                  <h5><i class="fa-solid fa-triangle-exclamation"></i> Owner Watchouts</h5>
                  <ul>
                    <li>Core Best Western brand carries economy/midscale perception in certain markets.</li>
                    <li>Requires owner-led on-property leadership and local revenue management.</li>
                    <li>Strict annual quality assurance scorecards must be maintained.</li>
                  </ul>
                </div>
              </div>
            </td>
          </tr>

        </tbody>
      </table>
    </div>

    <!-- Bottom Advisory Disclaimer Note -->
    <div class="comparison-note">
      <i class="fa-solid fa-circle-info"></i>
      <div>
        <strong>Global Affiliation &amp; Governance Notice:</strong>
        Brand families, loyalty statistics, standards intensity, and CAPEX metrics are compiled from official corporate disclosures, active franchise disclosure documents (FDD), and institutional market observations. Actual contract terms (base management fees, incentive fees, system assessment charges, reservation fees, PIP capital outlays, and key money contributions) are highly negotiated based on asset size, market feasibility, and developer credit profile. Always conduct an independent Brand Fit Audit and specialized HMA contract review before executing binding Term Sheets or Letters of Intent (LOI).
      </div>
    </div>

  </div>
</section>

<!-- =========================================================
     5. STRATEGIC INSIGHTS & TAKEAWAYS SECTION
========================================================= -->
<section class="insights-section">
  <div class="container">
    
    <div style="text-align: center; max-width: 800px; margin: 0 auto 40px;">
      <span style="font-size: 11px; font-weight: 800; color: var(--gold-dark); text-transform: uppercase; letter-spacing: 2px;">GLOBAL ADVISORY FRAMEWORK</span>
      <h3 style="font-family: var(--font-heading); font-size: 2.2rem; color: var(--forest-dark); margin: 8px 0 0;">Navigating International Brand Affiliations</h3>
    </div>

    <div class="insights-grid">
      
      <div class="insight-card">
        <div class="insight-header">
          <div class="insight-icon"><i class="fa-solid fa-gem"></i></div>
          <h4>The Mega-Loyalty Powerhouses</h4>
        </div>
        <p>
          <strong>Marriott (Bonvoy), Hilton (Honors) &amp; Hyatt (World of Hyatt)</strong> deliver direct access to 400M+ collective high-spending travelers. They drive exceptional RevPAR premiums for urban luxury and gateway resorts, though they require significant PIP capital and strict brand manual compliance.
        </p>
      </div>

      <div class="insight-card">
        <div class="insight-header">
          <div class="insight-icon"><i class="fa-solid fa-martini-glass-citrus"></i></div>
          <h4>The Lifestyle &amp; Experiential Giants</h4>
        </div>
        <p>
          <strong>Accor (Ennismore / Raffles), IHG (Six Senses / Kimpton) &amp; Minor (Anantara)</strong> lead the world in high-margin lifestyle F&amp;B, design storytelling, and regenerative wellness tourism. Ideal for differentiated leisure resorts commanding premium foreign inbound ADRs.
        </p>
      </div>

      <div class="insight-card">
        <div class="insight-header">
          <div class="insight-icon"><i class="fa-solid fa-diagram-project"></i></div>
          <h4>The Scale &amp; Franchise Leaders</h4>
        </div>
        <p>
          <strong>Wyndham, Radisson &amp; BWH Hotel Group</strong> provide agile franchise agreements, lower fee overheads, and flexible conversion guidelines for secondary, tertiary, and transit locations where owner operational control is paramount.
        </p>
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
        <span class="cta-tag"><i class="fa-solid fa-handshake-angle"></i> GLOBAL CONTRACT ADVISORY</span>
        <h3>Evaluating International Brand Affiliation for Your Hotel Asset?</h3>
        <p>
          Our senior hotel asset managers benchmark your micro-market, simulate 10-year P&amp;L outcomes across domestic vs international brands, and represent you during brand term sheet negotiations to safeguard your equity.
        </p>
      </div>
      <div class="cta-buttons">
        <a href="{{ Route::has('brand.brand-fit-score') ? route('brand.brand-fit-score') : '#brand-fit-score' }}" class="btn-hero-primary">
          <i class="fa-solid fa-bullseye"></i> Run Brand Fit Score
        </a>
        <a href="{{ Route::has('brand.expert-review') ? route('brand.expert-review') : '#expert-review' }}" class="btn-hero-outline">
          <i class="fa-solid fa-headset"></i> Book Expert Consultation
        </a>
      </div>
    </div>
  </div>
</section>

<!-- =========================================================
     7. JAVASCRIPT: AUTO-SCROLL NAV, TABLE SEARCH, FILTER & DRAWERS
========================================================= -->
<script>
(function() {
  'use strict';

  // 1. Auto-scroll the active tab into center view on load
  var activeTab = document.querySelector('.brand-nav-item.active');
  var brandNav = document.getElementById('brandNav');
  if (activeTab && brandNav) {
    var targetScroll = activeTab.offsetLeft - (brandNav.clientWidth / 2) + (activeTab.clientWidth / 2);
    brandNav.scrollTo({ left: targetScroll, behavior: 'smooth' });
  }

  // 2. Expandable Row Drawers
  var expandButtons = document.querySelectorAll('.expand-btn');
  expandButtons.forEach(function(btn) {
    btn.addEventListener('click', function(e) {
      e.stopPropagation();
      var targetId = this.getAttribute('data-target');
      var targetDrawer = document.getElementById(targetId);
      
      if (targetDrawer) {
        var isOpen = targetDrawer.classList.contains('active');
        
        // Close all other open drawers first
        document.querySelectorAll('.drawer-row').forEach(function(row) {
          row.classList.remove('active');
        });
        document.querySelectorAll('.expand-btn').forEach(function(b) {
          b.classList.remove('expanded');
          b.textContent = '+';
        });

        // Toggle current drawer
        if (!isOpen) {
          targetDrawer.classList.add('active');
          this.classList.add('expanded');
          this.textContent = '×';
        }
      }
    });
  });

  // 3. Category Filter Pills
  var filterPills = document.querySelectorAll('.filter-pill');
  var mainRows = document.querySelectorAll('#brandTable tbody tr.main-row');
  var searchInput = document.getElementById('brandSearchInput');

  filterPills.forEach(function(pill) {
    pill.addEventListener('click', function() {
      filterPills.forEach(function(p) { p.classList.remove('active'); });
      this.classList.add('active');
      applyFilters();
    });
  });

  // 4. Live Search
  if (searchInput) {
    searchInput.addEventListener('input', function() {
      applyFilters();
    });
  }

  function applyFilters() {
    var activeFilter = document.querySelector('.filter-pill.active').getAttribute('data-filter');
    var query = searchInput ? searchInput.value.toLowerCase().trim() : '';

    mainRows.forEach(function(row) {
      var category = row.getAttribute('data-category');
      var searchData = row.getAttribute('data-search') || '';
      var rowText = row.textContent.toLowerCase();

      var matchesFilter = (activeFilter === 'all') || (category === activeFilter);
      var matchesSearch = (query === '') || searchData.includes(query) || rowText.includes(query);

      var drawerId = row.querySelector('.expand-btn') ? row.querySelector('.expand-btn').getAttribute('data-target') : null;
      var drawerRow = drawerId ? document.getElementById(drawerId) : null;

      if (matchesFilter && matchesSearch) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
        if (drawerRow) {
          drawerRow.classList.remove('active');
          var btn = row.querySelector('.expand-btn');
          if (btn) {
            btn.classList.remove('expanded');
            btn.textContent = '+';
          }
        }
      }
    });
  }

})();
</script>

@endsection
