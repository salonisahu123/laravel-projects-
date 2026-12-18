@extends('frontend.layouts.app')

@section('title', 'Brand Fit Calculator - Calculate Your Hotel Brand Fit Score')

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
   4. BRAND FIT CALCULATOR SECTION & LAYOUT
========================================================= */
.brand-fit-section {
  padding: 55px 0 80px;
  background: linear-gradient(180deg, #faf8f3 0%, #f4f0e6 100%);
  position: relative;
  overflow: hidden;
}

.brand-fit-section::before {
  content: "";
  position: absolute;
  width: 520px;
  height: 520px;
  border-radius: 50%;
  background: rgba(11, 77, 59, 0.04);
  top: -120px;
  right: -140px;
  pointer-events: none;
}

.brand-fit-section::after {
  content: "";
  position: absolute;
  width: 420px;
  height: 420px;
  border-radius: 50%;
  background: rgba(212, 175, 55, 0.06);
  bottom: -100px;
  left: -120px;
  pointer-events: none;
}

.brand-fit-section .container {
  position: relative;
  z-index: 2;
}

/* Section Header */
.brand-fit-header {
  text-align: center;
  max-width: 860px;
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

.brand-fit-header h2 {
  font-family: var(--font-heading);
  font-size: clamp(1.85rem, 2.8vw, 2.5rem);
  line-height: 1.18;
  color: #123326;
  margin: 0 0 12px;
  font-weight: 700;
  letter-spacing: -0.01em;
}

.brand-fit-header h2 span {
  color: var(--gold-dark);
}

.brand-fit-header p {
  font-family: var(--font-body);
  font-size: 14.5px;
  color: var(--ink-soft);
  line-height: 1.65;
  margin: 0;
}

/* 2-Column Grid (Form + Sticky Sidebar) */
.brand-fit-grid {
  display: grid;
  grid-template-columns: 1.15fr 0.85fr;
  gap: 36px;
  align-items: start;
}

/* Form Column & Cards */
.brand-form-column {
  display: flex;
  flex-direction: column;
  gap: 24px;
}

.fit-card {
  background: #ffffff;
  border-radius: 20px;
  padding: 30px 28px;
  border: 1px solid #ebd9c0;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
  transition: var(--transition);
  position: relative;
  overflow: hidden;
}

.fit-card:hover {
  box-shadow: 0 16px 45px rgba(11, 61, 46, 0.1);
  border-color: rgba(212, 175, 55, 0.4);
}

.fit-card::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 4px;
  height: 100%;
  background: linear-gradient(180deg, var(--forest), var(--gold));
}

.fit-card-header {
  display: flex;
  gap: 16px;
  align-items: center;
  margin-bottom: 22px;
}

.fit-icon {
  width: 52px;
  height: 52px;
  border-radius: 14px;
  background: linear-gradient(135deg, #0b3d2e, #157658);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #ffffff;
  font-size: 20px;
  flex-shrink: 0;
  box-shadow: 0 8px 20px rgba(11, 77, 59, 0.2);
}

.fit-card-header h3 {
  margin: 0 0 4px;
  font-family: var(--font-heading);
  font-size: 1.45rem;
  color: #123326;
  font-weight: 700;
  line-height: 1.2;
}

.fit-card-header p {
  margin: 0;
  font-family: var(--font-body);
  color: #7a8c83;
  font-size: 13px;
  line-height: 1.4;
}

/* Form Fields */
.fit-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
}

.fit-form-group {
  margin-bottom: 18px;
}

.fit-form-group:last-child {
  margin-bottom: 0;
}

.fit-form-group label {
  display: block;
  margin-bottom: 8px;
  font-family: var(--font-body);
  font-size: 11.5px;
  letter-spacing: 0.8px;
  text-transform: uppercase;
  color: var(--gold-dark);
  font-weight: 700;
}

.fit-form-group input,
.fit-form-group select {
  width: 100%;
  height: 48px;
  border: 1.5px solid #e0d8ca;
  border-radius: 12px;
  background: #ffffff;
  padding: 0 16px;
  font-family: var(--font-body);
  font-size: 14px;
  color: var(--ink);
  transition: var(--transition);
  outline: none;
  font-weight: 500;
}

.fit-form-group input:focus,
.fit-form-group select:focus {
  border-color: var(--forest);
  box-shadow: 0 0 0 4px rgba(11, 77, 59, 0.08);
}

/* =========================================================
   5. RIGHT SIDEBAR SCORE CARD & LIVE METRICS
========================================================= */
.brand-score-column {
  position: sticky;
  top: 155px; /* Sits right below sticky nav */
  align-self: start;
}

.score-card {
  position: relative;
  overflow: hidden;
  background: #ffffff;
  border-radius: 22px;
  padding: 34px 28px;
  border: 1px solid #ebd9c0;
  box-shadow: 0 20px 60px rgba(11, 77, 59, 0.1);
}

.score-card::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 5px;
  background: linear-gradient(90deg, #0b3d2e, #157658, #d4af37);
}

.score-top {
  text-align: center;
  margin-bottom: 18px;
}

.score-top span {
  display: inline-block;
  padding: 5px 14px;
  border-radius: 30px;
  background: #eaf3ec;
  color: #0b3d2e;
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 1px;
  text-transform: uppercase;
}

.score-top h3 {
  margin: 10px 0 0;
  font-family: var(--font-heading);
  font-size: 1.65rem;
  color: #123326;
  font-weight: 700;
}

/* Live Animated SVG Score Ring */
.score-circle {
  position: relative;
  width: 160px;
  height: 160px;
  margin: 20px auto;
}

.score-circle svg {
  transform: rotate(-90deg);
  display: block;
}

.bg-circle {
  fill: none;
  stroke: #eeebe3;
  stroke-width: 9;
}

.progress-circle {
  fill: none;
  stroke: #0b3d2e;
  stroke-width: 9;
  stroke-linecap: round;
  stroke-dasharray: 452; /* 2 * PI * 72 */
  stroke-dashoffset: 80;
  transition: stroke-dashoffset 1s cubic-bezier(0.25, 0.8, 0.25, 1);
}

.score-number {
  position: absolute;
  inset: 0;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
}

.score-number h2 {
  margin: 0;
  font-family: var(--font-heading);
  font-size: 52px;
  line-height: 1;
  color: #0b3d2e;
  font-weight: 700;
}

.score-number span {
  font-family: var(--font-body);
  margin-top: 4px;
  color: #7a8c83;
  font-size: 14px;
  font-weight: 600;
}

#fitLevel {
  margin: 8px 0;
  text-align: center;
  font-family: var(--font-heading);
  font-size: 1.45rem;
  color: #123326;
  font-weight: 700;
}

#fitSummary {
  text-align: center;
  font-family: var(--font-body);
  color: var(--ink-soft);
  font-size: 13.5px;
  line-height: 1.6;
  margin: 0 0 20px;
}

/* Match Bar */
.match-bar {
  width: 100%;
  height: 8px;
  background: #eeebe3;
  border-radius: 20px;
  overflow: hidden;
  margin-bottom: 16px;
}

.match-fill {
  width: 84%;
  height: 100%;
  background: linear-gradient(90deg, #0b3d2e, #157658, #d4af37);
  border-radius: 20px;
  transition: width 0.8s ease;
}

.score-status {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 8px;
  width: 100%;
  padding: 10px 14px;
  border-radius: 10px;
  background: #eaf3ec;
  color: #0b3d2e;
  font-family: var(--font-body);
  font-size: 12.5px;
  font-weight: 700;
  text-align: center;
}

/* Top Recommendations List */
.recommended-brands {
  margin-top: 26px;
}

.recommended-title {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 14px;
}

.recommended-title h4 {
  margin: 0;
  font-family: var(--font-heading);
  font-size: 1.25rem;
  color: #123326;
  font-weight: 700;
}

.recommended-title span {
  color: var(--gold-dark);
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 1px;
  text-transform: uppercase;
}

.brand-match-card {
  position: relative;
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 14px 16px;
  margin-bottom: 12px;
  background: #faf9f6;
  border: 1px solid #ebd9c0;
  border-radius: 14px;
  transition: var(--transition);
  overflow: hidden;
}

.brand-match-card:last-child {
  margin-bottom: 0;
}

.brand-match-card::before {
  content: "";
  position: absolute;
  left: 0;
  top: 0;
  width: 4px;
  height: 100%;
  background: linear-gradient(180deg, #0b3d2e, #d4af37);
}

.brand-match-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 10px 25px rgba(11, 77, 59, 0.08);
  border-color: var(--gold);
}

.brand-logo {
  width: 44px;
  height: 44px;
  border-radius: 10px;
  background: linear-gradient(135deg, #0b3d2e, #157658);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #ffffff;
  font-size: 17px;
  flex-shrink: 0;
}

.brand-info {
  flex: 1;
}

.brand-info h5 {
  margin: 0 0 3px;
  font-family: var(--font-body);
  font-size: 13.5px;
  color: #123326;
  font-weight: 700;
}

.brand-info p {
  margin: 0;
  font-family: var(--font-body);
  font-size: 11.5px;
  color: #5a6b62;
  line-height: 1.4;
}

.brand-percent {
  min-width: 50px;
  height: 50px;
  border-radius: 50%;
  background: #eaf3ec;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #0b3d2e;
  font-family: var(--font-heading);
  font-size: 1.15rem;
  font-weight: 700;
  flex-shrink: 0;
}

/* AI Insight Box */
.fit-insight {
  margin-top: 22px;
  padding: 16px 18px;
  border-radius: 12px;
  background: #fdfcf9;
  border: 1px solid #ebd9c0;
}

.fit-insight h5 {
  margin: 0 0 8px;
  color: #123326;
  font-family: var(--font-body);
  font-size: 13px;
  font-weight: 700;
  display: flex;
  align-items: center;
  gap: 8px;
}

.fit-insight h5 i {
  color: var(--gold-dark);
}

.fit-insight p {
  margin: 0;
  color: var(--ink-soft);
  line-height: 1.55;
  font-family: var(--font-body);
  font-size: 12.5px;
}

/* Score Actions Buttons */
.score-actions {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
  margin-top: 24px;
}

.score-btn {
  height: 46px;
  border: none;
  border-radius: 12px;
  font-family: var(--font-body);
  font-size: 13px;
  font-weight: 700;
  cursor: pointer;
  transition: var(--transition);
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 8px;
  text-decoration: none;
  box-sizing: border-box;
}

.score-btn.primary {
  background: linear-gradient(135deg, #0b3d2e, #157658);
  color: #ffffff !important;
  box-shadow: 0 8px 20px rgba(11, 77, 59, 0.2);
}

.score-btn.primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 26px rgba(11, 77, 59, 0.3);
}

.score-btn.secondary {
  background: #ffffff;
  border: 1.5px solid #d8c8ae;
  color: #123326 !important;
}

.score-btn.secondary:hover {
  background: #faf8f4;
  border-color: #0b3d2e;
  transform: translateY(-2px);
}

/* =========================================================
   6. RESPONSIVE OPTIMIZATIONS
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
  .brand-fit-grid {
    grid-template-columns: 1fr;
    gap: 30px;
  }
  .brand-score-column {
    position: relative;
    top: 0;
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
  .brand-fit-header h2 {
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
  .fit-row {
    grid-template-columns: 1fr;
  }
  .fit-card {
    padding: 22px 18px;
  }
  .score-card {
    padding: 24px 18px;
  }
  .score-actions {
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
            Advisory Engine • Weighted Multi-Factor Fit
          </div>

          <h1>
            Calculate Your Hotel <span>Brand Fit Score</span>
          </h1>

          <div class="hero-gold-line"></div>

          <p>
            A research-grade algorithmic evaluator matching your room inventory, micro-market positioning, CAPEX capability, and owner operating profile against 50+ national and global hotel brands.
          </p>

          <!-- Equal Sized Action Buttons -->
          <div class="hero-action-buttons">
            <a href="#fit-calculator" class="btn-hero-primary">
              Start Assessment <i class="fa-solid fa-arrow-down"></i>
            </a>
            <a href="{{ Route::has('brand.operating-models') ? route('brand.operating-models') : '#operating-models' }}" class="btn-hero-outline">
              <i class="fa-solid fa-diagram-project"></i> View Operating Models
            </a>
          </div>

          <!-- 3 Key Features -->
          <div class="hero-features-row">
            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-calculator"></i></div>
              <div>
                <h5>Algorithmic Logic</h5>
                <p>Multi-factor rating</p>
              </div>
            </div>

            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-user-shield"></i></div>
              <div>
                <h5>100% Unbiased</h5>
                <p>Zero brand bias</p>
              </div>
            </div>

            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-bolt"></i></div>
              <div>
                <h5>Instant Insights</h5>
                <p>Actionable matches</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Side Image Showcase -->
        <div class="brand-hero-right">
          <div class="hero-image-frame">
            <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=900&q=80" alt="Brand Fit Calculator">
            
            <div class="floating-stat-badge pos-top-left">
              <div class="badge-icon"><i class="fa-solid fa-bullseye"></i></div>
              <div>
                <h4>95%+ Match</h4>
                <p>Decision Accuracy</p>
              </div>
            </div>

            <div class="floating-stat-badge pos-bottom-right">
              <div class="badge-icon"><i class="fa-solid fa-hotel"></i></div>
              <div>
                <h4>50+ Brands</h4>
                <p>Benchmark Database</p>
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
      <a href="{{ Route::has('brand.brand-fit-score') ? route('brand.brand-fit-score') : '#brand-fit-score' }}" class="brand-nav-item active">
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
     3. BRAND FIT CALCULATOR & LIVE SCORECARD SECTION
========================================================= -->
<section class="brand-fit-section" id="fit-calculator">
  <div class="container">

    <!-- Section Header -->
    <div class="brand-fit-header">
      <span class="section-tag">
        <i class="fa-solid fa-sliders"></i>
        Personalised Assessment Engine
      </span>
      <h2>Calculate Your <span>Optimal Brand Fit</span></h2>
      <p>
        Select your project parameters below. The advisory algorithm dynamically evaluates brand compatibility, recommended operating structures, and comp-set alignment in real time.
      </p>
    </div>

    <!-- Main Grid (Form on Left, Live Scorecard on Right) -->
    <div class="brand-fit-grid">

      <!-- =====================================================
           LEFT: INPUT ASSESSMENT FORM
      ===================================================== -->
      <div class="brand-form-column">

        <!-- Card 1: Project & Location -->
        <div class="fit-card">
          <div class="fit-card-header">
            <div class="fit-icon">
              <i class="fa-solid fa-hotel"></i>
            </div>
            <div>
              <h3>1. Project &amp; Micro-Market Location</h3>
              <p>Physical asset specifications and geographical demand tier.</p>
            </div>
          </div>

          <div class="fit-form-group">
            <label for="projectType">Project Positioning Type</label>
            <select id="projectType" class="calc-trigger">
              <option value="city" selected>City / Commercial Business Hotel</option>
              <option value="luxury">Luxury Heritage Palace / Signature Asset</option>
              <option value="resort">Experiential Leisure / Hill / Beach Resort</option>
              <option value="boutique">Boutique Lifestyle Property</option>
              <option value="wildlife">Wildlife Sanctuary / Eco Jungle Lodge</option>
              <option value="transit">Airport / Highway / Transit Hotel</option>
            </select>
          </div>

          <div class="fit-row">
            <div class="fit-form-group">
              <label for="locationTier">Location Tier</label>
              <select id="locationTier" class="calc-trigger">
                <option value="tier1">Tier 1 Metro (Gateway City)</option>
                <option value="tier2" selected>Tier 2 Commercial Hub</option>
                <option value="leisure">Primary Leisure Destination</option>
                <option value="tier3">Tier 3 / Regional District</option>
                <option value="remote">Emerging / Offbeat Destination</option>
              </select>
            </div>

            <div class="fit-form-group">
              <label for="roomKeys">Room Inventory (Keys)</label>
              <input type="number" id="roomKeys" class="calc-trigger" value="65" min="15" max="1000" step="1">
            </div>
          </div>

          <div class="fit-form-group">
            <label for="qualityTier">Target Star Tier / Product Segment</label>
            <select id="qualityTier" class="calc-trigger">
              <option value="luxury">Upper Upscale &amp; 5-Star Luxury</option>
              <option value="upscale" selected>Upscale 4-Star Segment</option>
              <option value="midscale">Upper Midscale / Select Service</option>
              <option value="economy">Economy / Budget Friendly</option>
            </select>
          </div>
        </div>

        <!-- Card 2: Owner Profile & Operations -->
        <div class="fit-card">
          <div class="fit-card-header">
            <div class="fit-icon">
              <i class="fa-solid fa-user-tie"></i>
            </div>
            <div>
              <h3>2. Owner Profile &amp; Operational Capability</h3>
              <p>Hospitality background, staffing control, and F&amp;B dynamics.</p>
            </div>
          </div>

          <div class="fit-form-group">
            <label for="ownerExperience">Owner Hospitality Background</label>
            <select id="ownerExperience" class="calc-trigger">
              <option value="first_time">First-Time Hotel Investor (Seeking SOPs)</option>
              <option value="experienced" selected>Experienced Hospitality Operator</option>
              <option value="real_estate">Real Estate Developer / Passive Owner</option>
              <option value="institutional">Institutional Fund / Asset Manager</option>
            </select>
          </div>

          <div class="fit-row">
            <div class="fit-form-group">
              <label for="mgmtPreference">Operating Preference</label>
              <select id="mgmtPreference" class="calc-trigger">
                <option value="franchise" selected>Franchise (Owner Operates)</option>
                <option value="hmc">Management Contract (Operator GM)</option>
                <option value="lease">Fixed Lease / Passive Income</option>
                <option value="revshare">Revenue Share Partnership</option>
                <option value="independent">100% Independent Self-Run</option>
              </select>
            </div>

            <div class="fit-form-group">
              <label for="banquetShare">Banquet / F&amp;B Revenue Share</label>
              <select id="banquetShare" class="calc-trigger">
                <option value="rooms_focused">Rooms Driven (&gt;75% Rooms)</option>
                <option value="balanced" selected>Balanced Rooms &amp; F&amp;B (40-60%)</option>
                <option value="wedding_heavy">High Wedding &amp; Banquets (&gt;60%)</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Card 3: Commercial & Financial Objectives -->
        <div class="fit-card">
          <div class="fit-card-header">
            <div class="fit-icon">
              <i class="fa-solid fa-sack-dollar"></i>
            </div>
            <div>
              <h3>3. Financial Objectives &amp; Brand Capex Budget</h3>
              <p>ROI targets, brand standards tolerance, and debt underwriting.</p>
            </div>
          </div>

          <div class="fit-form-group">
            <label for="primaryObjective">Primary Strategic Goal</label>
            <select id="primaryObjective" class="calc-trigger">
              <option value="revpar" selected>Maximize ADR &amp; Corporate RevPAR</option>
              <option value="stable_occupancy">High Year-Round Occupancy</option>
              <option value="long_equity">Long-Term Real Estate Asset Valuation</option>
              <option value="low_capex">Low Pre-Opening Capex &amp; Zero Fees</option>
            </select>
          </div>

          <div class="fit-row">
            <div class="fit-form-group">
              <label for="capexTolerance">Brand Standards Capex Tolerance</label>
              <select id="capexTolerance" class="calc-trigger">
                <option value="high">High (Full International BSM Standards)</option>
                <option value="medium" selected>Moderate (Flexible Regional PIPs)</option>
                <option value="low">Minimal (Strict Civil Budget Discipline)</option>
              </select>
            </div>

            <div class="fit-form-group">
              <label for="debtRequired">Bank / Institutional Debt Mandate</label>
              <select id="debtRequired" class="calc-trigger">
                <option value="yes">Yes (Lender prefers branded hotel)</option>
                <option value="no" selected>No (Self-funded / Equity based)</option>
              </select>
            </div>
          </div>
        </div>

      </div>

      <!-- =====================================================
           RIGHT: STICKY DYNAMIC LIVE SCORECARD & RECOMMENDATIONS
      ===================================================== -->
      <aside class="brand-score-column">
        <div class="score-card">
          
          <!-- Score Top Pill -->
          <div class="score-top">
            <span>Algorithmic Assessment</span>
            <h3>Brand Fit Score</h3>
          </div>

          <!-- Live SVG Score Ring -->
          <div class="score-circle">
            <svg width="160" height="160">
              <circle class="bg-circle" cx="80" cy="80" r="72"></circle>
              <circle id="progressCircle" class="progress-circle" cx="80" cy="80" r="72"></circle>
            </svg>
            <div class="score-number">
              <h2 id="fitScore">84</h2>
              <span>/100</span>
            </div>
          </div>

          <!-- Dynamic Assessment Result -->
          <h4 id="fitLevel">Strong Brand Match</h4>
          <p id="fitSummary">
            Your hotel aligns strongly with upscale international franchise and soft brand collections. A brand tie-up will maximize corporate RevPAR and cross-distribution.
          </p>

          <!-- Match Bar -->
          <div class="match-bar">
            <div id="matchFill" class="match-fill" style="width: 84%;"></div>
          </div>

          <!-- Status Badge -->
          <div id="scoreStatus" class="score-status">
            <i class="fa-solid fa-circle-check"></i> Recommended for Franchise / Soft Brand
          </div>

          <!-- Top Recommendations List -->
          <div class="recommended-brands">
            <div class="recommended-title">
              <h4>Top Brand Matches</h4>
              <span>COMPATIBILITY</span>
            </div>

            <!-- Match Card 1 -->
            <div class="brand-match-card" id="matchCard1">
              <div class="brand-logo" id="matchLogo1">
                <i class="fa-solid fa-crown"></i>
              </div>
              <div class="brand-info">
                <h5 id="matchName1">Marriott Autograph Collection</h5>
                <p id="matchDesc1">Luxury soft brand with exceptional international loyalty reach.</p>
              </div>
              <div class="brand-percent" id="matchPct1">92%</div>
            </div>

            <!-- Match Card 2 -->
            <div class="brand-match-card" id="matchCard2">
              <div class="brand-logo" id="matchLogo2">
                <i class="fa-solid fa-hotel"></i>
              </div>
              <div class="brand-info">
                <h5 id="matchName2">Hilton Curio Collection</h5>
                <p id="matchDesc2">Strong distribution, global loyalty, and premium ADR positioning.</p>
              </div>
              <div class="brand-percent" id="matchPct2">88%</div>
            </div>

            <!-- Match Card 3 -->
            <div class="brand-match-card" id="matchCard3">
              <div class="brand-logo" id="matchLogo3">
                <i class="fa-solid fa-gem"></i>
              </div>
              <div class="brand-info">
                <h5 id="matchName3">IHCL SeleQtions / Vivanta</h5>
                <p id="matchDesc3">Leading Indian upscale network with powerful domestic goodwill.</p>
              </div>
              <div class="brand-percent" id="matchPct3">85%</div>
            </div>
          </div>

          <!-- Advisory Insight Box -->
          <div class="fit-insight">
            <h5><i class="fa-solid fa-lightbulb"></i> Advisory Insight</h5>
            <p id="insightText">
              Based on your keys and Tier 2 location, an Indian upper-midscale or International Soft Brand will deliver 18–24% higher Net ADR without sacrificing owner operating autonomy.
            </p>
          </div>

          <!-- Action Buttons -->
          <div class="score-actions">
            <a href="{{ Route::has('brand.operating-models') ? route('brand.operating-models') : '#operating-models' }}" class="score-btn primary">
              <i class="fa-solid fa-diagram-project"></i> Compare Models
            </a>
            <a href="{{ Route::has('brand.clauses-red-flags') ? route('brand.clauses-red-flags') : '#clauses-red-flags' }}" class="score-btn secondary">
              <i class="fa-solid fa-triangle-exclamation"></i> Check Red Flags
            </a>
          </div>

        </div>
      </aside>

    </div>

  </div>
</section>

<!-- =========================================================
     4. INTERACTIVE DYNAMIC BRAND FIT JAVASCRIPT
========================================================= -->
<script>
(function() {
  'use strict';

  // SVG progress circle reference (circumference = 2 * PI * 72 = 452.39)
  var CIRCUMFERENCE = 452.39;
  var progressCircle = document.getElementById('progressCircle');
  var fitScoreEl = document.getElementById('fitScore');
  var fitLevelEl = document.getElementById('fitLevel');
  var fitSummaryEl = document.getElementById('fitSummary');
  var matchFillEl = document.getElementById('matchFill');
  var scoreStatusEl = document.getElementById('scoreStatus');
  var insightTextEl = document.getElementById('insightText');

  // Match cards elements
  var matchName1 = document.getElementById('matchName1');
  var matchDesc1 = document.getElementById('matchDesc1');
  var matchPct1 = document.getElementById('matchPct1');
  var matchLogo1 = document.getElementById('matchLogo1');

  var matchName2 = document.getElementById('matchName2');
  var matchDesc2 = document.getElementById('matchDesc2');
  var matchPct2 = document.getElementById('matchPct2');
  var matchLogo2 = document.getElementById('matchLogo2');

  var matchName3 = document.getElementById('matchName3');
  var matchDesc3 = document.getElementById('matchDesc3');
  var matchPct3 = document.getElementById('matchPct3');
  var matchLogo3 = document.getElementById('matchLogo3');

  function calculateBrandFit() {
    var projectType = document.getElementById('projectType').value;
    var locationTier = document.getElementById('locationTier').value;
    var roomKeys = parseInt(document.getElementById('roomKeys').value, 10) || 50;
    var qualityTier = document.getElementById('qualityTier').value;
    var ownerExperience = document.getElementById('ownerExperience').value;
    var mgmtPreference = document.getElementById('mgmtPreference').value;
    var banquetShare = document.getElementById('banquetShare').value;
    var primaryObjective = document.getElementById('primaryObjective').value;
    var capexTolerance = document.getElementById('capexTolerance').value;
    var debtRequired = document.getElementById('debtRequired').value;

    var score = 50;

    // Keys evaluation
    if (roomKeys >= 80) score += 18;
    else if (roomKeys >= 45) score += 12;
    else if (roomKeys >= 30) score += 4;
    else score -= 12; // Small inventory favors boutique/independent

    // Location evaluation
    if (locationTier === 'tier1') score += 14;
    else if (locationTier === 'tier2') score += 10;
    else if (locationTier === 'leisure') score += 8;
    else if (locationTier === 'tier3') score -= 2;
    else score -= 8;

    // Quality evaluation
    if (qualityTier === 'luxury') score += 14;
    else if (qualityTier === 'upscale') score += 10;
    else if (qualityTier === 'midscale') score += 6;
    else score -= 4;

    // Owner background
    if (ownerExperience === 'first_time') score += 10; // First timers benefit heavily from brand SOPs
    else if (ownerExperience === 'real_estate') score += 8;
    else if (ownerExperience === 'institutional') score += 12;
    else score += 2;

    // Management preference
    if (mgmtPreference === 'hmc') score += 12;
    else if (mgmtPreference === 'franchise') score += 8;
    else if (mgmtPreference === 'independent') score -= 20;

    // Banquet vs rooms
    if (banquetShare === 'wedding_heavy') score -= 12; // Heavy banquet wedding hotels thrive better on local network
    else if (banquetShare === 'rooms_focused') score += 8;

    // Strategic goals & Debt
    if (primaryObjective === 'revpar') score += 8;
    else if (primaryObjective === 'low_capex') score -= 14;

    if (debtRequired === 'yes') score += 10;

    // Clamp score
    score = Math.max(22, Math.min(96, Math.round(score)));

    // Update Circle & Numbers
    fitScoreEl.innerText = score;
    var offset = CIRCUMFERENCE - (score / 100 * CIRCUMFERENCE);
    if (progressCircle) {
      progressCircle.style.strokeDashoffset = offset;
    }
    if (matchFillEl) {
      matchFillEl.style.width = score + '%';
    }

    // Dynamic Logic Classification
    if (score >= 82) {
      fitLevelEl.innerText = "Strong Brand Fit";
      fitSummaryEl.innerText = "Your hotel profile aligns strongly with upscale global chains and soft brand collections. A brand tie-up will maximize corporate RevPAR, GDS reach, and long-term asset valuation.";
      scoreStatusEl.innerHTML = '<i class="fa-solid fa-circle-check"></i> Highly Recommended for National / Global Brand';
      scoreStatusEl.style.background = '#eaf3ec';
      scoreStatusEl.style.color = '#0b3d2e';

      if (projectType === 'luxury' || projectType === 'boutique' || qualityTier === 'luxury') {
        matchName1.innerText = "Marriott Autograph / Tribute";
        matchDesc1.innerText = "Luxury soft brand with global Bonvoy loyalty distribution.";
        matchPct1.innerText = "94%";

        matchName2.innerText = "IHCL SeleQtions / Vivanta";
        matchDesc2.innerText = "Leading Indian luxury portfolio with strong corporate goodwill.";
        matchPct2.innerText = "90%";

        matchName3.innerText = "Hilton Curio Collection";
        matchDesc3.innerText = "Boutique character retention with international GDS reach.";
        matchPct3.innerText = "87%";
      } else {
        matchName1.innerText = "Fairfield by Marriott / Courtyard";
        matchDesc1.innerText = "Dominant corporate mid-market & upscale business brand.";
        matchPct1.innerText = "93%";

        matchName2.innerText = "Holiday Inn Express (IHG)";
        matchDesc2.innerText = "High-efficiency rooms-driven select-service franchise.";
        matchPct2.innerText = "89%";

        matchName3.innerText = "Lemon Tree Premier";
        matchDesc3.innerText = "Strong pan-Indian corporate rate agreements and sales.";
        matchPct3.innerText = "86%";
      }

      insightTextEl.innerText = "Your room inventory (" + roomKeys + " keys) and market tier justify brand fees. Recommended structure: Franchise if you have operational oversight, or Management Contract (HMC) for turnkey delivery.";

    } else if (score >= 60) {
      fitLevelEl.innerText = "Moderate / Regional Brand Fit";
      fitSummaryEl.innerText = "A selective Indian brand franchise, hybrid operator, or White-Label management agreement will provide optimal ROI without excessive international brand fee overheads.";
      scoreStatusEl.innerHTML = '<i class="fa-solid fa-scale-balanced"></i> Recommended for Indian Chain or Hybrid Franchise';
      scoreStatusEl.style.background = '#fcf6ea';
      scoreStatusEl.style.color = '#8a5b12';

      matchName1.innerText = "Sarovar Premiere / Portico";
      matchDesc1.innerText = "Agile domestic operator with balanced fees & local sales.";
      matchPct1.innerText = "86%";

      matchName2.innerText = "Fortune Hotels (ITC Member)";
      matchDesc2.innerText = "Trusted Indian commercial brand with strong banquet pull.";
      matchPct2.innerText = "82%";

      matchName3.innerText = "ProMiller / White Label Operator";
      matchDesc3.innerText = "Professional third-party operations under your own private brand.";
      matchPct3.innerText = "79%";

      insightTextEl.innerText = "In this tier, prioritize territorial exclusivity clauses and ensure cumulative brand fees (franchise + marketing + loyalty) remain below 8.5% of gross revenue.";

    } else {
      fitLevelEl.innerText = "Independent Operation Favored";
      fitSummaryEl.innerText = "Your property will achieve higher Net EBITDA as an independent boutique hotel or experiential destination. Avoid long-term brand lock-ins and high pre-opening standards CAPEX.";
      scoreStatusEl.innerHTML = '<i class="fa-solid fa-crown"></i> Recommended for Independent / Consultant Support';
      scoreStatusEl.style.background = '#fdf0ed';
      scoreStatusEl.style.color = '#b91c1c';

      matchName1.innerText = "Independent Boutique Self-Run";
      matchDesc1.innerText = "Zero brand franchise fees, full operational & pricing control.";
      matchPct1.innerText = "92%";

      matchName2.innerText = "Specialized Revenue Consultant";
      matchDesc2.innerText = "Targeted digital OTA marketing and dynamic pricing audits.";
      matchPct2.innerText = "88%";

      matchName3.innerText = "SLH / Preferred Distribution";
      matchDesc3.innerText = "Global GDS affiliation without brand standards interference.";
      matchPct3.innerText = "81%";

      insightTextEl.innerText = "Because your property has fewer keys (" + roomKeys + ") or a heavy local banquet focus, standard chain fees would erode owner profit. Build your own brand equity.";
    }
  }

  // Bind change and input listeners to all triggers
  var triggers = document.querySelectorAll('.calc-trigger');
  triggers.forEach(function(el) {
    el.addEventListener('change', calculateBrandFit);
    el.addEventListener('input', calculateBrandFit);
  });

  // Initial Calculation on Page Load
  calculateBrandFit();

  // Auto-scroll active tab into view
  var activeTab = document.querySelector('.brand-nav-item.active');
  var brandNav = document.getElementById('brandNav');
  if (activeTab && brandNav) {
    var targetScroll = activeTab.offsetLeft - (brandNav.clientWidth / 2) + (activeTab.clientWidth / 2);
    brandNav.scrollTo({ left: targetScroll, behavior: 'smooth' });
  }

})();
</script>

@endsection
