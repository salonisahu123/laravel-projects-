@extends('frontend.layouts.app')

@section('title', 'Project Viability Calculator')

@section('content')

<!-- Google Fonts (Better & Professional Typography) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
/*==================================================
        UNIFIED TYPOGRAPHY & DESIGN SYSTEM
==================================================*/
:root {
  --font-heading: 'Cormorant Garamond', Georgia, serif;
  --font-body: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  
  --forest: #0b4d3b;
  --forest-dark: #073629;
  --forest-light: #12845a;
  --forest-pale: #eaf3ec;
  --gold: #d4af37;
  --gold-light: #f4d67b;
  --gold-text: #8a5b12;
  --gold-muted: #ede7d9;
  --risk-low: #3f8f5b;
  --risk-med: #d69a2d;
  --risk-high: #c0483a;
  --ink: #1f2623;
  --ink-soft: #4b564f;
  --ink-faint: #7c877f;
  --bg-light: #f6f7f5;
  --white: #ffffff;
  
  --transition-smooth: all .4s cubic-bezier(.25,.8,.25,1);
  --transition-fast: all .2s ease-in-out;
}

body {
  font-family: var(--font-body);
  background: #07140e;
  color: #fff;
  overflow-x: hidden;
  -webkit-font-smoothing: antialiased;
}

a {
  text-decoration: none;
  color: inherit;
}

img {
  max-width: 100%;
  display: block;
}

.container {
  width: min(1400px, 92%);
  margin: auto;
  position: relative;
  z-index: 10;
  padding-top: 0px;
}

/* ---------- HERO ---------- */
.hero {
  position: relative;
  width: 100%;
  min-height: 85vh;
  display: flex;
  align-items: center;
  overflow: hidden;
  isolation: isolate;
  padding: 60px 0 60px;
  padding-top: 150px;
  margin-top: -50px;
}

.hero-bg {
  position: absolute;
  inset: 0;
  background: linear-gradient(
    90deg,
    rgba(5, 33, 24, 0.95) 0%,
    rgba(7, 53, 38, 0.88) 35%,
    rgba(8, 57, 42, 0.65) 60%,
    rgba(10, 62, 46, 0.25) 100%
  ), url("https://img.magnific.com/free-photo/luxury-villa-with-pool-sunset-view_23-2151974409.jpg?semt=ais_hybrid&w=740&q=80") center center/cover no-repeat;
  transform: scale(1.05);
  z-index: -3;
  animation: bgZoom 18s linear infinite alternate;
}

@keyframes bgZoom {
  from { transform: scale(1); }
  to { transform: scale(1.08); }
}

.hero-overlay {
  position: absolute;
  inset: 0;
  background: radial-gradient(circle at left top, rgba(212, 175, 55, 0.15), transparent 45%);
  z-index: -2;
}

.hero::after {
  content: '';
  position: absolute;
  left: 0;
  top: 0;
  width: 45%;
  height: 100%;
  background: radial-gradient(circle at left, rgba(20, 110, 70, 0.25), transparent 75%);
  z-index: -1;
}

.blur {
  position: absolute;
  border-radius: 50%;
  filter: blur(120px);
  pointer-events: none;
}

.blur-one {
  width: 340px;
  height: 340px;
  left: -120px;
  bottom: -100px;
  background: #007a4d;
  opacity: .35;
}

.blur-two {
  width: 260px;
  height: 260px;
  right: -80px;
  top: 20px;
  background: #d6a84c;
  opacity: .15;
}

/* ---------- HERO 2-COLUMN LUXURY LAYOUT ---------- */
.hero .container {
  display: block;
  position: relative;
  z-index: 2;
}

.hero-grid-wrapper {
  display: grid;
  grid-template-columns: 1.15fr 0.85fr;
  align-items: center;
  gap: 48px;
}

.hero-left {
  max-width: 680px;
}

.hero-badge-pill {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 6px 16px;
  border-radius: 50px;
  background: rgba(212, 175, 55, 0.12);
  border: 1px solid rgba(212, 175, 55, 0.35);
  color: #f5d88a;
  font-family: var(--font-body);
  font-size: 11.5px;
  font-weight: 700;
  letter-spacing: 0.8px;
  text-transform: uppercase;
  margin-bottom: 16px;
}

.badge-pulse-dot {
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: #22c55e;
  box-shadow: 0 0 10px #22c55e;
  animation: pulseDot 2s infinite;
}

@keyframes pulseDot {
  0%, 100% { opacity: 1; transform: scale(1); }
  50% { opacity: 0.4; transform: scale(0.85); }
}

.hero-left h1 {
  font-family: var(--font-heading);
  font-size: clamp(2rem, 3.4vw, 2.9rem);
  line-height: 1.15;
  font-weight: 700;
  letter-spacing: -0.015em;
  color: #fff;
  margin: 0 0 14px 0;
}

.hero-left h1 span {
  display: block;
  margin-top: 4px;
  color: #d8ae54;
  font-style: italic;
}

.hero-gold-line {
  width: 120px;
  height: 3px;
  border-radius: 10px;
  margin: 0 0 16px 0;
  background: linear-gradient(90deg, #c99637, #f7de97, transparent);
}

.hero-left p {
  font-family: var(--font-body);
  font-size: 0.95rem;
  line-height: 1.65;
  color: rgba(255, 255, 255, 0.88);
  margin-bottom: 20px;
  max-width: 620px;
}

/* Quick Interactive Metric Chips */
.hero-chips-wrap {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-bottom: 24px;
}

.hero-chip-pill {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 6px 13px;
  border-radius: 20px;
  background: rgba(255, 255, 255, 0.06);
  border: 1px solid rgba(255, 255, 255, 0.12);
  color: rgba(255, 255, 255, 0.92);
  font-size: 12px;
  font-family: var(--font-body);
  font-weight: 500;
  backdrop-filter: blur(10px);
}

.hero-chip-pill i {
  color: #d8ae54;
  font-size: 11px;
}

/* Hero Action CTA Buttons */
.hero-action-buttons {
  display: flex;
  align-items: center;
  gap: 14px;
  flex-wrap: wrap;
  margin-bottom: 26px;
}

.btn-hero-primary {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  height: 48px;
  min-width: 195px;
  padding: 0 24px;
  border-radius: 50px;
  font-family: var(--font-body);
  font-size: 13.5px;
  font-weight: 700;
  border: 1.5px solid transparent;
  background: linear-gradient(135deg, #f6dc97 0%, #ddb04d 45%, #c98b28 100%);
  color: #122319 !important;
  box-shadow: 0 8px 22px rgba(201, 139, 40, 0.38);
  cursor: pointer;
  transition: var(--transition-smooth);
}

.btn-hero-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 28px rgba(201, 139, 40, 0.52);
  color: #061912 !important;
}

.btn-hero-outline {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  height: 48px;
  min-width: 195px;
  padding: 0 24px;
  border-radius: 50px;
  font-family: var(--font-body);
  font-size: 13.5px;
  font-weight: 600;
  background: rgba(255, 255, 255, 0.08);
  border: 1.5px solid rgba(255, 255, 255, 0.25);
  color: #ffffff !important;
  backdrop-filter: blur(12px);
  cursor: pointer;
  transition: var(--transition-smooth);
}

.btn-hero-outline i {
  color: #d8ae54;
}

.btn-hero-outline:hover {
  background: #ffffff;
  border-color: #ffffff;
  color: #061912 !important;
}

.btn-hero-outline:hover i {
  color: #061912 !important;
}

/* 3 Mini Feature Cards */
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
  transition: var(--transition-smooth);
  cursor: pointer;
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
.hero-right {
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
  height: 340px;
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
  background: linear-gradient(to top, rgba(6, 24, 18, 0.75) 0%, transparent 60%);
  pointer-events: none;
}

.floating-stat-badge {
  position: absolute;
  padding: 10px 15px;
  background: rgba(11, 61, 46, 0.88);
  border: 1px solid rgba(212, 175, 55, 0.45);
  border-radius: 14px;
  backdrop-filter: blur(14px);
  display: flex;
  align-items: center;
  gap: 11px;
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
  z-index: 4;
}

.floating-stat-badge.pos-top-left {
  top: 14px;
  left: -15px;
}

.floating-stat-badge.pos-bottom-right {
  bottom: 14px;
  right: -15px;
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
  font-size: 13.5px;
  font-weight: 800;
  margin: 0;
  font-family: var(--font-heading);
}

.floating-stat-badge p {
  color: #f5d88a;
  font-family: var(--font-body);
  font-size: 10.5px;
  font-weight: 700;
  margin: 0;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

/* ---------- ALERT BANNER ---------- */
.bannerAlert {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  background: #fbf3e1;
  border: 1px solid #e3c07d;
  color: #8a5b12;
  border-radius: 12px;
  padding: 14px 18px;
  font-family: var(--font-body);
  font-size: 13.5px;
  line-height: 1.55;
  margin: 30px 0 10px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
}

.bannerAlert__icon {
  font-size: 17px;
  line-height: 1;
  color: #b8892f;
  margin-top: 2px;
}

/* ---------- CALCULATOR GRID ---------- */
.calculator-section {
  padding: 30px 0 80px;
  background-color: var(--bg-light);
  color: var(--ink);
  font-family: var(--font-body);
}

.gridCalc {
  display: grid;
  grid-template-columns: 460px 1fr;
  gap: 28px;
  margin-top: 25px;
  align-items: start;
}

/* ---------- LEFT PANEL (INPUTS) ---------- */
.inputsCol {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.card {
  background: var(--white);
  border: 1px solid #e9dfd0;
  border-radius: 20px;
  padding: 24px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
}

.card__head {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 18px;
}

.card__step {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 28px;
  height: 28px;
  border-radius: 50%;
  background: var(--forest);
  color: var(--white);
  font-family: var(--font-body);
  font-size: 12.5px;
  font-weight: 700;
  flex-shrink: 0;
}

.card__head h3 {
  font-size: 1.35rem;
  font-family: var(--font-heading);
  font-weight: 700;
  color: var(--forest);
  margin: 0;
  letter-spacing: -0.01em;
}

/* --- Project Grid Types --- */
.project-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 10px;
}

.project-card {
  position: relative;
  display: flex;
  align-items: flex-start;
  gap: 10px;
  padding: 12px;
  background: #fff;
  border: 1px solid #e9dfd0;
  border-radius: 12px;
  cursor: pointer;
  transition: var(--transition-fast);
  overflow: hidden;
}

.project-card::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, #ffffff, #fbf8f2);
  opacity: 0;
  transition: .35s;
}

.project-card:hover {
  transform: translateY(-3px);
  border-color: var(--forest);
  box-shadow: 0 10px 25px rgba(0,0,0,.06);
}

.project-card:hover::before {
  opacity: 1;
}

.project-card.active {
  background: linear-gradient(135deg, #eefcf5, #ffffff);
  border: 2px solid var(--forest);
  box-shadow: 0 10px 25px rgba(15,122,91,.12);
}

.project-card.active::after {
  content: '';
  position: absolute;
  left: 0;
  top: 0;
  bottom: 0;
  width: 4px;
  background: var(--forest);
}

.selected-check {
  position: absolute;
  top: 8px;
  right: 8px;
  width: 18px;
  height: 18px;
  border-radius: 50%;
  background: var(--forest);
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 8.5px;
  box-shadow: 0 4px 10px rgba(15,122,91,.3);
  z-index: 5;
}

.card-icon {
  width: 38px;
  height: 38px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 16px;
  flex-shrink: 0;
  position: relative;
  z-index: 2;
}

.green   { background: #e8fff1; color: #1f9d5a; }
.purple  { background: #f3eeff; color: #7652ff; }
.blue    { background: #edf5ff; color: #2f6bff; }
.orange  { background: #fff4e8; color: #ff8b17; }
.red     { background: #ffecec; color: #ef4444; }
.gold    { background: #fff8df; color: #c99700; }
.brown   { background: #fff2e7; color: #b86a2d; }
.pink    { background: #ffeaf5; color: #e0448a; }

.card-content {
  position: relative;
  z-index: 2;
}

.card-content h4 {
  margin: 0 0 3px;
  color: #23313f !important;
  font-family: var(--font-body);
  font-size: 13px;
  font-weight: 700;
  line-height: 1.3;
}

.card-content p {
  margin: 0;
  font-family: var(--font-body);
  font-size: 11px;
  line-height: 1.35;
  color: #6d6d6d;
}

/* Selected Type Preview Block */
.typeSummaryBox {
  margin-top: 14px;
  padding: 14px;
  background: #fbf8f2;
  border: 1px solid #e9dfd0;
  border-radius: 12px;
}

.typeSummaryBox__title {
  display: flex;
  align-items: center;
  gap: 8px;
  font-family: var(--font-heading);
  font-size: 1.25rem;
  font-weight: 700;
  color: var(--forest);
  margin-bottom: 4px;
}

.typeSummaryBox__tagline {
  font-family: var(--font-body);
  font-size: 12.5px;
  color: var(--ink-soft);
  margin-bottom: 10px;
}

.typeSummaryBox__badges {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
}

.typeSummaryBox__badge {
  display: inline-block;
  font-family: var(--font-body);
  font-size: 10.5px;
  font-weight: 700;
  padding: 3px 10px;
  border-radius: 30px;
  text-transform: uppercase;
  letter-spacing: .02em;
}

.typeSummaryBox__badge.subsidy {
  background: #eaf3ec;
  color: var(--forest);
  border: 1px solid rgba(11,77,59,0.15);
}

.typeSummaryBox__badge.complexity {
  background: #fbf3e1;
  color: #8a5b12;
  border: 1px solid #e3c07d;
}

/* --- Form Fields --- */
.formRow {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 14px;
  margin-bottom: 14px;
}

.formRow--single {
  grid-template-columns: 1fr;
}

.formGroup {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.formGroup label {
  font-family: var(--font-body);
  font-size: 11.5px;
  font-weight: 700;
  color: #5c6760;
  text-transform: uppercase;
  letter-spacing: .05em;
  display: flex;
  align-items: center;
  gap: 5px;
}

.info-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 14px;
  height: 14px;
  border-radius: 50%;
  border: 1.2px solid #bba373;
  color: #97732a;
  font-size: 9.5px;
  font-weight: 700;
  cursor: help;
  line-height: 1;
}

.formGroup .hint {
  font-size: 10.5px;
  color: var(--ink-faint);
  font-weight: 400;
  text-transform: none;
}

.formControl {
  font-family: var(--font-body);
  border: 1px solid #dfe4e0;
  border-radius: 8px;
  padding: 10px 12px;
  font-size: 13.5px;
  background: #fcfbf9;
  color: var(--ink);
  transition: var(--transition-fast);
  width: 100%;
}

.formControl:hover {
  border-color: var(--forest-light);
}

.formControl:focus {
  outline: none;
  background: #ffffff;
  border-color: var(--forest);
  box-shadow: 0 0 0 3px rgba(11, 77, 59, 0.12);
}

select.formControl {
  appearance: none;
  background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%234b564f' stroke-width='2'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
  background-repeat: no-repeat;
  background-position: right 10px center;
  background-size: 15px;
  padding-right: 32px;
}

/* --- Revenue Scenario Toggle --- */
.scenarioToggle {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 8px;
  margin-bottom: 14px;
}

.scenarioBtn {
  border: 1px solid #dfe4e0;
  border-radius: 8px;
  padding: 9px 6px;
  text-align: center;
  font-family: var(--font-body);
  font-size: 12.5px;
  font-weight: 600;
  color: var(--ink-soft);
  transition: var(--transition-fast);
  background: var(--white);
  cursor: pointer;
}

.scenarioBtn:hover {
  border-color: var(--forest-light);
}

.scenarioBtn.isActive {
  background: var(--forest);
  color: var(--white);
  border-color: var(--forest);
}

.btnGenerate {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  background: var(--forest);
  color: var(--white);
  border-radius: 12px;
  padding: 14px 24px;
  font-family: var(--font-body);
  font-size: 15px;
  font-weight: 700;
  border: none;
  cursor: pointer;
  transition: var(--transition-fast);
  box-shadow: 0 6px 15px rgba(11,77,59,0.15);
  margin-top: 10px;
}

.btnGenerate:hover {
  background: var(--forest-dark);
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(11,77,59,0.25);
}

/* --- Bottom Nav Link --- */
.bottom-link-wrap {
  text-align: center;
  margin-top: 12px;
}

.bottom-link-wrap a {
  font-family: var(--font-body);
  font-size: 13px;
  font-weight: 600;
  color: var(--forest);
  transition: var(--transition-fast);
  display: inline-flex;
  align-items: center;
  gap: 6px;
}

.bottom-link-wrap a:hover {
  color: var(--forest-light);
  text-decoration: underline;
}

/* ---------- RIGHT PANEL (RESULTS) ---------- */
.resultsCol {
  min-height: 500px;
  position: sticky;
  top: 100px;
}

.emptyState {
  background: var(--white);
  border: 2px dashed #dfe4e0;
  border-radius: 20px;
  padding: 70px 35px;
  text-align: center;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 12px;
}

.emptyState__icon {
  font-size: 44px;
  margin-bottom: 4px;
}

.emptyState h3 {
  font-family: var(--font-heading);
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--forest);
  margin: 0;
}

.emptyState p {
  font-family: var(--font-body);
  font-size: 13.5px;
  line-height: 1.6;
  max-width: 360px;
  color: var(--ink-soft);
  margin: 0;
}

.resultsDashboard {
  display: none;
  flex-direction: column;
  gap: 20px;
}

.resultsDashboard.isVisible {
  display: flex;
}

/* KPI Cards Grid */
.kpiGrid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 14px;
}

.kpiCard {
  background: var(--white);
  border: 1px solid #e9dfd0;
  border-radius: 16px;
  padding: 18px 20px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.02);
}

.kpiCard__label {
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 700;
  color: var(--ink-faint);
  text-transform: uppercase;
  letter-spacing: .04em;
  margin-bottom: 4px;
}

.kpiCard__value {
  font-family: var(--font-heading);
  font-size: clamp(1.75rem, 2.2vw, 2.1rem);
  font-weight: 700;
  color: var(--forest);
  line-height: 1.1;
}

.kpiCard__sub {
  font-family: var(--font-body);
  font-size: 11.5px;
  color: var(--ink-soft);
  margin-top: 4px;
}

/* Sub Navigation Tabs */
.subNav {
  display: flex;
  gap: 6px;
  flex-wrap: wrap;
  background: var(--white);
  border: 1px solid #e9dfd0;
  border-radius: 14px;
  padding: 6px;
}

.subNav__btn {
  flex: 1 1 auto;
  padding: 9px 13px;
  border-radius: 10px;
  font-family: var(--font-body);
  font-size: 13px;
  font-weight: 600;
  color: var(--ink-soft);
  transition: var(--transition-fast);
  white-space: nowrap;
  text-align: center;
  cursor: pointer;
  border: none;
  background: none;
}

.subNav__btn:hover {
  background: var(--forest-pale);
  color: var(--forest);
}

.subNav__btn.isActive {
  background: var(--forest);
  color: var(--white);
}

/* Output Card Block */
.outputCard {
  background: var(--white);
  border: 1px solid #e9dfd0;
  border-radius: 20px;
  padding: 26px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.03);
}

.outputCard h4 {
  font-family: var(--font-heading);
  font-size: 1.4rem;
  font-weight: 700;
  color: var(--forest);
  margin: 0 0 4px 0;
}

.outputCard .sectionIntro {
  font-family: var(--font-body);
  font-size: 13px;
  line-height: 1.6;
  color: var(--ink-soft);
  margin-bottom: 18px;
}

.fade {
  animation: fadeIn 0.25s ease-in-out;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(6px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Data Tables */
.dataTable {
  width: 100%;
  border-collapse: collapse;
  font-family: var(--font-body);
  font-size: 13px;
  margin-bottom: 10px;
}

.dataTable th {
  text-align: left;
  font-size: 11px;
  text-transform: uppercase;
  letter-spacing: .03em;
  color: var(--ink-faint);
  font-weight: 700;
  padding: 10px 12px;
  border-bottom: 2px solid #dfe4e0;
}

.dataTable td {
  padding: 10px 12px;
  border-bottom: 1px solid #edf0ee;
  color: var(--ink);
}

.dataTable tr:last-child td {
  border-bottom: none;
}

.dataTable tr:hover td {
  background: var(--forest-pale);
}

.dataTable tr.isStabRow td {
  background: var(--forest-pale);
  font-weight: 700;
  color: var(--forest);
}

/* Labels & Tags */
.tag {
  display: inline-block;
  padding: 3px 9px;
  border-radius: 20px;
  font-family: var(--font-body);
  font-size: 10.5px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .02em;
}

.tag--variable { background: #fbeaea; color: #a83a3a; }
.tag--semi { background: var(--gold-muted); color: var(--gold-text); }
.tag--fixed { background: var(--forest-pale); color: var(--forest); }
.riskTip { font-size: 11.5px; color: var(--ink-faint); line-height: 1.4; }

/* Progress Charts */
.scenarioChart {
  display: flex;
  flex-direction: column;
  gap: 12px;
  margin: 18px 0 10px;
}

.scenarioBarRow {
  display: flex;
  align-items: center;
  gap: 12px;
}

.scenarioBarRow__label {
  width: 95px;
  font-family: var(--font-body);
  font-size: 12.5px;
  font-weight: 600;
  color: var(--ink-soft);
  flex-shrink: 0;
}

.scenarioBarRow__track {
  flex: 1;
  background: #edf0ee;
  border-radius: 8px;
  overflow: hidden;
  height: 36px;
  position: relative;
}

.scenarioBarRow__fill {
  height: 100%;
  background: linear-gradient(90deg, var(--forest-light), var(--forest));
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 12px;
  color: var(--white);
  font-family: var(--font-body);
  font-size: 12px;
  font-weight: 700;
  white-space: nowrap;
  transition: width 0.5s ease;
  min-width: 60px;
}

.scenarioBarRow__margin {
  font-weight: 500;
  opacity: .95;
  margin-left: 10px;
}

/* KPI Sub-grids inside Tab */
.miniKpi {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
  gap: 10px;
  margin-bottom: 20px;
}

.miniKpi__item {
  background: var(--bg-light);
  border: 1px solid #edf0ee;
  border-radius: 8px;
  padding: 10px 12px;
}

.miniKpi__label {
  font-family: var(--font-body);
  font-size: 10.5px;
  color: var(--ink-faint);
  font-weight: 700;
  text-transform: uppercase;
  margin-bottom: 3px;
}

.miniKpi__value {
  font-family: var(--font-heading);
  font-size: 1.35rem;
  font-weight: 700;
  color: var(--forest);
}

/* Risk tab gauge and flags */
.riskLayout {
  display: grid;
  grid-template-columns: 150px 1fr;
  gap: 20px;
  align-items: start;
}

.riskGaugeWrap {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
}

.riskGaugeWrap .riskScoreNum {
  font-family: var(--font-heading);
  font-size: 1.85rem;
  font-weight: 700;
  color: var(--forest);
}

.riskGaugeWrap .riskBand {
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .03em;
  padding: 3px 10px;
  border-radius: 20px;
}

.riskFlags {
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 8px;
  margin-bottom: 16px;
  padding: 0;
}

.riskFlags li {
  display: flex;
  gap: 10px;
  align-items: flex-start;
  font-family: var(--font-body);
  font-size: 13px;
  line-height: 1.5;
  padding: 9px 12px;
  background: var(--bg-light);
  border-radius: 8px;
  border: 1px solid #edf0ee;
}

.riskFlags li .flagDot {
  width: 7px;
  height: 7px;
  border-radius: 50%;
  margin-top: 6px;
  flex-shrink: 0;
}

.advisoryBox {
  background: var(--forest-pale);
  border: 1px solid #edf0ee;
  border-radius: 8px;
  padding: 14px;
  font-family: var(--font-body);
  font-size: 13px;
  color: var(--forest-light);
  line-height: 1.6;
}

.advisoryBox strong {
  color: var(--forest);
}

/* Subsidy card */
.subsidyCard {
  background: #fbf3e1;
  border: 1px solid #e3c07d;
  border-radius: 12px;
  padding: 18px;
  margin-bottom: 16px;
}

.subsidyCard h5 {
  font-family: var(--font-heading);
  font-size: 1.3rem;
  color: #8a5b12;
  margin: 0 0 6px 0;
  font-weight: 700;
}

.subsidyCard .subsidyAmount {
  font-size: 1.65rem;
  font-weight: 700;
  color: #8a5b12;
  font-family: var(--font-heading);
  margin: 6px 0;
}

.subsidyNotes {
  display: flex;
  flex-direction: column;
  gap: 8px;
  margin: 12px 0 16px;
  padding: 0;
  list-style: none;
}

.subsidyNotes li {
  font-family: var(--font-body);
  font-size: 13px;
  line-height: 1.55;
  color: var(--ink-soft);
  padding-left: 18px;
  position: relative;
}

.subsidyNotes li::before {
  content: '•';
  position: absolute;
  left: 0;
  color: var(--gold);
  font-weight: 700;
  font-size: 16px;
  line-height: 1;
}

/* Warning block inside result cards */
.overrun-warning {
  margin-top: 14px;
  padding: 11px 14px;
  background: #fdf5f5;
  border: 1px solid #d09090;
  border-radius: 8px;
  font-family: var(--font-body);
  font-size: 12.5px;
  line-height: 1.5;
  color: #721a1a;
}

.overrun-warning strong {
  color: #721a1a;
}

/* ---------- RESPONSIVE ---------- */
@media (max-width: 1200px) {
  .hero-grid-wrapper {
    grid-template-columns: 1fr;
    gap: 40px;
    text-align: left;
  }
  .hero-right {
    justify-content: flex-start;
  }
  .floating-stat-badge.pos-top-left {
    left: 10px;
    top: 10px;
  }
  .floating-stat-badge.pos-bottom-right {
    right: 10px;
    bottom: 10px;
  }
  .gridCalc { grid-template-columns: 1fr !important; }
  .resultsCol { position: static; }
}

@media (max-width: 768px) {
  .hero {
    padding-top: 130px;
    padding-bottom: 40px;
    min-height: auto;
  }
  .hero-left h1 { font-size: 1.85rem !important; }
  .hero-left p { font-size: 0.9rem !important; }
  .hero-features-row { grid-template-columns: 1fr; }
  .hero-action-buttons {
    flex-direction: column;
    align-items: stretch;
  }
  .btn-hero-primary,
  .btn-hero-outline {
    width: 100%;
    min-width: 0;
  }
  .project-grid { grid-template-columns: 1fr; }
  .kpiGrid { grid-template-columns: 1fr; }
  .riskLayout { grid-template-columns: 1fr; justify-items: center; text-align: center; }
  .riskFlags li { text-align: left; }
}
</style>

<!--=====================================
        HERO SECTION
======================================-->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-overlay"></div>
  <span class="blur blur-one"></span>
  <span class="blur blur-two"></span>

  <div class="container">
    <div class="hero-grid-wrapper">

      <!-- Left Column: Content & Controls -->
      <div class="hero-left">
        <div class="hero-badge-pill">
          <span class="badge-pulse-dot"></span>
          Hospitality Feasibility Engine • 10+ Property Classes
        </div>

        <h1>
          Project Viability &amp; <span>Financial Feasibility</span>
        </h1>

        <div class="hero-gold-line"></div>

        <p>
          Simulate project development CAPEX, operational cash flows, and investor returns in real time before committing capital.
        </p>

        <!-- Metric Badges (Concise visual highlights instead of presentation text) -->
        <div class="hero-chips-wrap">
          <span class="hero-chip-pill"><i class="fa-solid fa-hotel"></i> 10+ Asset Classes</span>
          <span class="hero-chip-pill"><i class="fa-solid fa-coins"></i> CAPEX Estimation</span>
          <span class="hero-chip-pill"><i class="fa-solid fa-chart-line"></i> Revenue &amp; EBITDA</span>
          <span class="hero-chip-pill"><i class="fa-solid fa-scale-balanced"></i> DSCR &amp; Debt Risk</span>
          <span class="hero-chip-pill"><i class="fa-solid fa-percent"></i> ROI &amp; Payback</span>
        </div>

        <!-- Action Buttons -->
        <div class="hero-action-buttons">
          <button type="button" class="btn-hero-primary" onclick="document.getElementById('calculator-section').scrollIntoView({behavior:'smooth'})">
            Launch Calculator <i class="fa-solid fa-arrow-down"></i>
          </button>
          <button type="button" class="btn-hero-outline" onclick="document.getElementById('step1Card').scrollIntoView({behavior:'smooth'})">
            <i class="fa-solid fa-sliders"></i> Select Property Type
          </button>
        </div>

        <!-- 3 Feature Mini Cards -->
        <div class="hero-features-row">
          <div class="feature-mini-card" onclick="document.getElementById('calculator-section').scrollIntoView({behavior:'smooth'})">
            <div class="feat-icon"><i class="fa-solid fa-hotel"></i></div>
            <div>
              <h5>10+ Property Models</h5>
              <p>Resort, Boutique &amp; City</p>
            </div>
          </div>
          <div class="feature-mini-card" onclick="document.getElementById('calculator-section').scrollIntoView({behavior:'smooth'})">
            <div class="feat-icon"><i class="fa-solid fa-chart-pie"></i></div>
            <div>
              <h5>Dynamic Cash Flows</h5>
              <p>EBITDA, DSCR &amp; Subsidies</p>
            </div>
          </div>
          <div class="feature-mini-card" onclick="document.getElementById('calculator-section').scrollIntoView({behavior:'smooth'})">
            <div class="feat-icon"><i class="fa-solid fa-shield-halved"></i></div>
            <div>
              <h5>Investor Protection</h5>
              <p>Sensitivity &amp; Risk Flags</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Column: Visual Luxury Showcase with Dynamic Badges -->
      <div class="hero-right">
        <div class="hero-image-frame">
          <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=900&q=80" alt="Hospitality Investment Viability Calculator">
          
          <div class="floating-stat-badge pos-top-left">
            <div class="badge-icon"><i class="fa-solid fa-calculator"></i></div>
            <div>
              <h4>Instant Modeling</h4>
              <p>Real-Time Feasibility</p>
            </div>
          </div>

          <div class="floating-stat-badge pos-bottom-right">
            <div class="badge-icon"><i class="fa-solid fa-shield-halved"></i></div>
            <div>
              <h4>100% Unbiased</h4>
              <p>Owner-First Advisory</p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!--=====================================
        CALCULATOR SECTION
======================================-->
<div class="calculator-section" id="calculator-section">
  <div class="container">
    
    <div class="bannerAlert">
      <span class="bannerAlert__icon">&#9888;</span>
      <span><strong>Note:</strong> Land cost is excluded from all estimates. This tool covers project development cost, revenue, expenses, breakeven, ROI, and subsidy potential. Land value depends on location, title, zoning, conversion, frontage, and market conditions — assess separately.</span>
    </div>

    <main class="gridCalc" id="gridCalc">
      <!-- ============ LEFT COLUMN: INPUTS ============ -->
      <div class="inputsCol">

        <!-- STEP 1: Project Type -->
        <div class="card" id="step1Card">
          <div class="card__head"><span class="card__step">1</span><h3>Select Project Type</h3></div>
          
          <div class="project-grid" id="projectGrid">
            <!-- Rendered Dynamically by JavaScript -->
          </div>

          <div class="typeSummaryBox" id="typeSummaryBox">
            <div class="typeSummaryBox__title" id="typeSummaryTitle"></div>
            <div class="typeSummaryBox__tagline" id="typeSummaryTagline"></div>
            <div class="typeSummaryBox__badges" id="typeSummaryBadges"></div>
          </div>
        </div>

        <!-- STEP 2: Location & Quality -->
        <div class="card" id="step2Card">
          <div class="card__head"><span class="card__step">2</span><h3>Location &amp; Quality</h3></div>
          <div class="formRow">
            <div class="formGroup">
              <label for="stateSelect">State</label>
              <select class="formControl" id="stateSelect"></select>
            </div>
            <div class="formGroup">
              <label for="locationSelect">Location Type</label>
              <select class="formControl" id="locationSelect"></select>
            </div>
          </div>
          <div class="formRow">
            <div class="formGroup">
              <label for="qualitySelect">Quality Level</label>
              <select class="formControl" id="qualitySelect"></select>
            </div>
            <div class="formGroup">
              <label for="stageSelect">Project Stage</label>
              <select class="formControl" id="stageSelect"></select>
            </div>
          </div>
          <div class="formRow formRow--single">
            <div class="formGroup">
              <label for="cityInput">District / City <span class="hint">(optional)</span></label>
              <input type="text" class="formControl" id="cityInput" placeholder="e.g. Bhopal">
            </div>
          </div>
        </div>

        <!-- STEP 3: Asset Configuration (4 fields with Parking) -->
        <div class="card" id="step3Card">
          <div class="card__head"><span class="card__step">3</span><h3>Asset Configuration</h3></div>
          <div id="step3Fields"></div>
        </div>

        <!-- STEP 4: Revenue Scenario -->
        <div class="card" id="step4Card">
          <div class="card__head"><span class="card__step">4</span><h3>Revenue Scenario</h3></div>
          <div class="scenarioToggle" id="scenarioToggle"></div>
          <div id="step4Fields"></div>
        </div>

        <!-- STEP 5: Debt Financing -->
        <div class="card" id="step5Card">
          <div class="card__head"><span class="card__step">5</span><h3>Debt Financing</h3></div>
          <div class="formRow">
            <div class="formGroup" id="loanGroup">
              <label for="loanPctInput">Bank Loan %</label>
              <input type="number" class="formControl" id="loanPctInput" min="0" max="100" value="0">
            </div>
            <div class="formGroup">
              <label for="interestInput">Interest Rate %</label>
              <input type="number" class="formControl" id="interestInput" value="10" step="0.1">
            </div>
          </div>
          <div class="formRow formRow--single">
            <div class="formGroup">
              <label for="tenureInput">Loan Tenure (yrs)</label>
              <input type="number" class="formControl" id="tenureInput" value="12">
            </div>
          </div>
        </div>

        <button class="btnGenerate" id="generateBtn">Generate Viability Result →</button>
        
        <div class="bottom-link-wrap">
          <a href="#" id="checkPolicyLink">
            After viewing viability → Check Policy Benefit →
          </a>
        </div>
      </div>

      <!-- ============ RIGHT COLUMN: RESULTS ============ -->
      <div class="resultsCol">
        <div class="emptyState" id="emptyState">
          <div class="emptyState__icon">📊</div>
          <h3>Your Project Viability Result</h3>
          <p>Complete the project details and click Generate to see investment, revenue, expenses, breakeven, ROI, risk score, and recommendation.</p>
        </div>

        <div class="resultsDashboard" id="resultsDashboard">
          <div class="kpiGrid" id="kpiGrid"></div>
          <div class="subNav" id="subNav"></div>
          <div class="outputCard fade" id="outputCard"></div>
        </div>
      </div>
    </main>

  </div>
</div>

<script>
(function () {
  'use strict';

  /* ============================================================
     1. STATIC ASM DATA
     ============================================================ */
  var ASM = {
    marriage_garden: {
      label: 'Marriage Garden / Event Property', tagline: 'Lawn-led property for weddings & social events', icon: '🌿', colorClass: 'green',
      lakhPerSqFt: { c: 14, b: 18, o: 23 }, roomLakh: { c: 12, b: 16, o: 22 },
      weddingDays: { c: 52, b: 74, o: 94 }, weddingRate: { c: 310000, b: 430000, o: 570000 },
      nonWeddingDays: { c: 30, b: 40, o: 50 }, nonWeddingRate: { c: 110000, b: 145000, o: 180000 },
      commissionPct: { c: 0.07, b: 0.09, o: 0.12 },
      roomOcc: { c: 0.30, b: 0.40, o: 0.50 }, roomADR: { c: 2500, b: 3200, o: 4200 },
      capexH: { civilPct: .30, mepPct: .10, interiorsPct: .08, ffePct: .07, osePct: .05, bohPct: .12, externalPct: .18, techPct: .02, feesPct: .08 },
      exp: { payrollPct: .12, rawMatPct: .18, utilsPct: .05, mktgPct: .04, otaPct: 0, repairsPct: .03, compliancePct: .02, miscPct: .03 },
      stab: 3, subsidyLvl: 'Low to Medium', complexityLvl: 'Medium'
    },
    banquet_hotel: {
      label: 'Banquet-Led Hotel', tagline: 'Hotel anchored by banquet and event revenue', icon: '🏛️', colorClass: 'purple',
      capexPK: { c: 4500000, b: 6000000, o: 8000000 },
      adr: { c: 3200, b: 4200, o: 5800 }, occ: { c: 0.55, b: 0.65, o: 0.72 },
      fnbSpend: { c: 650, b: 900, o: 1200 }, banquetPct: { c: .16, b: .20, o: .26 },
      capexH: { civilPct: .30, mepPct: .14, interiorsPct: .13, ffePct: .10, osePct: .06, bohPct: .10, externalPct: .08, techPct: .03, feesPct: .06 },
      exp: { payrollPct: .17, rawMatPct: .16, utilsPct: .055, mktgPct: .04, otaPct: .04, repairsPct: .025, compliancePct: .02, miscPct: .025 },
      stab: 3, subsidyLvl: 'Medium', complexityLvl: 'High'
    },
    city_business: {
      label: 'City Business Hotel', tagline: 'Urban hotel for corporate and transit demand', icon: '🏢', colorClass: 'blue',
      capexPK: { c: 5500000, b: 7500000, o: 10000000 },
      adr: { c: 4500, b: 6000, o: 8200 }, occ: { c: 0.60, b: 0.70, o: 0.78 },
      fnbSpend: { c: 750, b: 1000, o: 1350 }, banquetPct: { c: .10, b: .13, o: .17 },
      capexH: { civilPct: .30, mepPct: .16, interiorsPct: .15, ffePct: .12, osePct: .05, bohPct: .07, externalPct: .05, techPct: .04, feesPct: .06 },
      exp: { payrollPct: .18, rawMatPct: .13, utilsPct: .05, mktgPct: .05, otaPct: .08, repairsPct: .025, compliancePct: .02, miscPct: .025 },
      stab: 2, subsidyLvl: 'Low', complexityLvl: 'High'
    },
    budget_economy: {
      label: 'Budget / Economy Hotel', tagline: 'Value hotel for cost-conscious travellers', icon: '🏨', colorClass: 'orange',
      capexPK: { c: 2200000, b: 3000000, o: 4000000 },
      adr: { c: 1800, b: 2400, o: 3200 }, occ: { c: 0.55, b: 0.65, o: 0.75 },
      fnbSpend: { c: 280, b: 380, o: 500 }, banquetPct: { c: .05, b: .07, o: .09 },
      capexH: { civilPct: .38, mepPct: .13, interiorsPct: .10, ffePct: .08, osePct: .04, bohPct: .06, externalPct: .11, techPct: .03, feesPct: .07 },
      exp: { payrollPct: .12, rawMatPct: .10, utilsPct: .05, mktgPct: .03, otaPct: .06, repairsPct: .02, compliancePct: .015, miscPct: .02 },
      stab: 2, subsidyLvl: 'Medium', complexityLvl: 'Medium'
    },
    midscale: {
      label: 'Midscale Hotel', tagline: 'Mid-market hotel with balanced service', icon: '🏨', colorClass: 'red',
      capexPK: { c: 3500000, b: 4800000, o: 6500000 },
      adr: { c: 3000, b: 4000, o: 5500 }, occ: { c: 0.58, b: 0.68, o: 0.76 },
      fnbSpend: { c: 550, b: 750, o: 1000 }, banquetPct: { c: .10, b: .14, o: .18 },
      capexH: { civilPct: .32, mepPct: .15, interiorsPct: .14, ffePct: .12, osePct: .05, bohPct: .07, externalPct: .06, techPct: .03, feesPct: .06 },
      exp: { payrollPct: .16, rawMatPct: .14, utilsPct: .05, mktgPct: .04, otaPct: .07, repairsPct: .025, compliancePct: .02, miscPct: .025 },
      stab: 3, subsidyLvl: 'Medium', complexityLvl: 'High'
    },
    upscale: {
      label: 'Upscale / Upper Upscale Hotel', tagline: 'Premium hotel with full service and higher ADR', icon: '⭐', colorClass: 'gold',
      capexPK: { c: 7000000, b: 9500000, o: 13000000 },
      adr: { c: 6500, b: 9000, o: 13000 }, occ: { c: 0.60, b: 0.70, o: 0.78 },
      fnbSpend: { c: 1400, b: 1900, o: 2600 }, banquetPct: { c: .12, b: .16, o: .20 },
      capexH: { civilPct: .28, mepPct: .16, interiorsPct: .16, ffePct: .14, osePct: .06, bohPct: .07, externalPct: .05, techPct: .03, feesPct: .05 },
      exp: { payrollPct: .22, rawMatPct: .16, utilsPct: .055, mktgPct: .05, otaPct: .06, repairsPct: .03, compliancePct: .02, miscPct: .03 },
      stab: 3, subsidyLvl: 'High', complexityLvl: 'High'
    },
    luxury_resort: {
      label: 'Luxury Hotel / Destination Resort', tagline: 'Premium destination resort with curated experience', icon: '🌲', colorClass: 'green',
      capexPK: { c: 12000000, b: 17000000, o: 24000000 },
      adr: { c: 12000, b: 18000, o: 26000 }, occ: { c: 0.50, b: 0.60, o: 0.68 },
      fnbSpend: { c: 2500, b: 3400, o: 4800 }, banquetPct: { c: .08, b: .11, o: .14 },
      capexH: { civilPct: .26, mepPct: .14, interiorsPct: .18, ffePct: .16, osePct: .08, bohPct: .06, externalPct: .05, techPct: .03, feesPct: .04 },
      exp: { payrollPct: .28, rawMatPct: .18, utilsPct: .06, mktgPct: .06, otaPct: .04, repairsPct: .035, compliancePct: .025, miscPct: .03 },
      stab: 4, subsidyLvl: 'High', complexityLvl: 'Very High'
    },
    wildlife_resort: {
      label: 'Wildlife / Nature Resort', tagline: 'Forest or nature-adjacent experiential stay', icon: '🐅', colorClass: 'brown',
      capexPK: { c: 9000000, b: 13000000, o: 18000000 },
      adr: { c: 9000, b: 13000, o: 18000 }, occ: { c: 0.42, b: 0.52, o: 0.60 },
      mealPlanPct: { c: .35, b: .40, o: .45 }, safariRate: { c: 1800, b: 2800, o: 4000 },
      capexH: { civilPct: .30, mepPct: .13, interiorsPct: .12, ffePct: .11, osePct: .06, bohPct: .07, externalPct: .12, techPct: .02, feesPct: .07 },
      exp: { payrollPct: .26, rawMatPct: .17, utilsPct: .05, mktgPct: .05, otaPct: .03, repairsPct: .04, compliancePct: .025, miscPct: .03 },
      stab: 4, subsidyLvl: 'Very High', complexityLvl: 'Very High'
    },
    highway_motel: {
      label: 'Highway Motel / Wayside Amenity', tagline: 'Roadside property serving transit demand', icon: '🛣️', colorClass: 'blue',
      capexPK: { c: 1800000, b: 2500000, o: 3400000 },
      adr: { c: 1500, b: 2000, o: 2700 }, occ: { c: 0.60, b: 0.70, o: 0.78 },
      foodSpend: { c: 360, b: 560, o: 760 }, ancillaryPct: { c: .08, b: .10, o: .12 },
      capexH: { civilPct: .40, mepPct: .12, interiorsPct: .09, ffePct: .08, osePct: .04, bohPct: .05, externalPct: .12, techPct: .03, feesPct: .07 },
      exp: { payrollPct: .10, rawMatPct: .11, utilsPct: .045, mktgPct: .025, otaPct: .03, repairsPct: .025, compliancePct: .015, miscPct: .02 },
      stab: 2, subsidyLvl: 'Very High', complexityLvl: 'Medium'
    },
    boutique_heritage: {
      label: 'Boutique / Heritage / Experiential Stay', tagline: 'Character-led boutique or heritage property', icon: '🏯', colorClass: 'pink',
      capexPK: { c: 8000000, b: 11000000, o: 15500000 },
      adr: { c: 7500, b: 10500, o: 15000 }, occ: { c: 0.48, b: 0.58, o: 0.66 },
      fnbSpend: { c: 1600, b: 2200, o: 3000 }, banquetPct: { c: .06, b: .09, o: .12 },
      capexH: { civilPct: .30, mepPct: .12, interiorsPct: .20, ffePct: .12, osePct: .05, bohPct: .06, externalPct: .06, techPct: .02, feesPct: .07 },
      exp: { payrollPct: .24, rawMatPct: .17, utilsPct: .055, mktgPct: .055, otaPct: .05, repairsPct: .045, compliancePct: .025, miscPct: .03 },
      stab: 4, subsidyLvl: 'Very High', complexityLvl: 'Very High'
    }
  };

  var PROJECT_TYPE_ORDER = ['marriage_garden','banquet_hotel','city_business','budget_economy','midscale','upscale','luxury_resort','wildlife_resort','highway_motel','boutique_heritage'];

  var SUBSIDY = {
    marriage_garden: { scheme: 'Rural & Semi-Urban Tourism Infrastructure Scheme', capitalSubsidyPct: 0.15, interestSubvention: '5% for 5 years', notes: ['Applicable for projects in notified rural/semi-urban zones', 'Minimum lawn area of 10,000 sq ft typically required', 'Subject to state tourism department empanelment'] },
    banquet_hotel: { scheme: 'State MICE & Banquet Infrastructure Incentive', capitalSubsidyPct: 0.10, interestSubvention: '4% for 5 years', notes: ['Available for banquet capacity above 300 pax', 'Requires minimum 3-star equivalent classification'] },
    city_business: { scheme: 'Urban Business Tourism Promotion Policy', capitalSubsidyPct: 0.08, interestSubvention: '3% for 5 years', notes: ['Applicable in designated business districts', 'Employment-linked incentive slabs may apply'] },
    budget_economy: { scheme: 'Budget Accommodation Development Scheme', capitalSubsidyPct: 0.12, interestSubvention: '5% for 5 years', notes: ['Targeted at sub-₹3,000 ADR segment', 'Priority for Tier 2/3 locations'] },
    midscale: { scheme: 'State Tourism Policy — Star Category Incentive', capitalSubsidyPct: 0.10, interestSubvention: '5% for 7 years', notes: ['Requires minimum 20 rooms', 'Star classification application needed within 2 years of opening'] },
    upscale: { scheme: 'Premium Hospitality Investment Incentive', capitalSubsidyPct: 0.07, interestSubvention: '3% for 5 years', notes: ['Applicable for 4-star and above classification', 'Higher slabs for FDI-backed projects'] },
    luxury_resort: { scheme: 'Destination & Luxury Resort Promotion Scheme', capitalSubsidyPct: 0.10, interestSubvention: '4% for 7 years', notes: ['Applicable in notified tourism circuits', 'Environmental clearance mandatory before disbursal'] },
    wildlife_resort: { scheme: 'Eco & Wildlife Tourism Circuit Development Scheme', capitalSubsidyPct: 0.20, interestSubvention: '5% for 7 years', notes: ['Applicable within buffer zone of notified reserves', 'Requires forest department NOC', 'Priority given to low-impact construction'] },
    highway_motel: { scheme: 'Wayside Amenities & Highway Tourism Scheme', capitalSubsidyPct: 0.25, interestSubvention: '5% for 5 years', notes: ['Applicable on notified national/state highway stretches', 'Minimum land frontage requirement applies', 'Fast-track approval track available'] },
    boutique_heritage: { scheme: 'Heritage & Experiential Stays Restoration Incentive', capitalSubsidyPct: 0.18, interestSubvention: '4% for 7 years', notes: ['Applicable for structures 50+ years old or heritage-listed', 'Requires heritage conservation architect sign-off', 'Additional grants available for restoration materials'] }
  };

  var STATES = ['Madhya Pradesh','Maharashtra','Gujarat','Rajasthan','Uttar Pradesh','Karnataka','Tamil Nadu','Kerala','Telangana','Andhra Pradesh','West Bengal','Punjab','Haryana','Delhi (NCT)','Goa','Himachal Pradesh','Uttarakhand','Bihar','Odisha','Chhattisgarh','Jharkhand','Other'];

  var LOCATION_TYPES = [
    { value: 'metro', label: 'Metro' }, { value: 'tier1', label: 'Tier 1 City' }, { value: 'tier2', label: 'Tier 2 City' },
    { value: 'tier3', label: 'Tier 3 City / Town' }, { value: 'highway', label: 'Highway Location' },
    { value: 'wildlife', label: 'Wildlife / Nature Zone' }, { value: 'pilgrimage', label: 'Pilgrimage Destination' },
    { value: 'wedding_dest', label: 'Wedding Destination' }, { value: 'industrial', label: 'Industrial Hub' }
  ];

  var QUALITY_LEVELS = [
    { value: 'basic', label: 'Basic / Economy' }, { value: 'standard', label: 'Standard' },
    { value: 'premium', label: 'Premium' }, { value: 'luxury', label: 'Luxury' }
  ];

  var STAGES = [
    { value: 'new', label: 'New Development' }, { value: 'expansion', label: 'Expansion' }, { value: 'renovation', label: 'Renovation' }
  ];

  var CAPEX_HEAD_META = [
    { key: 'civilPct', label: 'Civil Construction & Structure', tip: 'Most underestimated. Obtain soil test before budgeting.' },
    { key: 'mepPct', label: 'MEP — Electrical, Plumbing, HVAC, Fire, STP/WTP', tip: 'Second most underestimated. Rises with height and quality.' },
    { key: 'interiorsPct', label: 'Interiors, Finishes & Décor', tip: '₹800–₹4,000/sq ft depending on quality level.' },
    { key: 'ffePct', label: 'Furniture, Fixtures & Equipment (FF&E)', tip: 'Usually excluded from subsidy eligible costs.' },
    { key: 'osePct', label: 'Operating Supplies & Equipment (OS&E)', tip: 'Often forgotten — plan as opening inventory.' },
    { key: 'bohPct', label: 'Kitchen, Laundry & Back-of-House', tip: 'Poor kitchen flow is the top F&B underperformance cause.' },
    { key: 'externalPct', label: 'External Development — Parking, Landscaping', tip: 'Parking shortfall is a top booking deterrent.' },
    { key: 'techPct', label: 'Technology — PMS, POS, CCTV, Wi-Fi, Booking', tip: 'Technology shortcuts create long-term inefficiencies.' },
    { key: 'feesPct', label: 'Professional Fees, Approvals & Pre-opening', tip: 'Pre-opening timeline typically underestimated by 3-6 months.' }
  ];

  var EXP_TIPS = {
    payroll: 'Benchmark staffing ratios against comparable properties to avoid overstaffing.',
    rawMat: 'Negotiate vendor contracts to protect F&B margins as volumes scale.',
    utils: 'Explore solar / energy-efficiency retrofits to reduce long-term utility spend.',
    mktg: 'Track cost-per-booking by channel; shift spend toward direct bookings.',
    ota: 'Build direct-booking incentives (loyalty, rate parity) to reduce OTA dependency.',
    repairs: 'Plan preventive maintenance schedules to avoid costly reactive repairs.',
    compliance: 'Renew licenses proactively — lapses can trigger closure or penalty risk.',
    security: 'Right-size security staffing to the asset footprint and location risk profile.',
    misc: 'Monitor admin overhead against budget monthly to control creep.',
    reserve: 'Maintain the reserve fully — it funds FF&E replacement cycles every 5–7 years.'
  };

  /* ============================================================
     2. APPLICATION STATE
     ============================================================ */
  var state = {
    projectType: 'midscale',
    scenario: 'b',
    stateName: 'Madhya Pradesh',
    locationType: 'tier2',
    quality: 'standard',
    stage: 'new',
    city: '',
    rooms: 40,
    bua: '',
    banquetCap: '',
    lawnArea: '',
    covBanquet: '',
    maxGuests: '',
    parking: 'medium',
    rainBackup: 'yes',
    weddingDaysOverride: null,
    weddingRateOverride: null,
    adrOverride: null,
    occOverride: null,
    loanPct: 0,
    interestRate: 10,
    tenure: 12,
    activeResultTab: 'inv',
    results: null,
    hasGenerated: false
  };

  /* ============================================================
     3. FORMATTERS & HELPERS
     ============================================================ */
  function fmtCurrency(n) {
    if (n === null || n === undefined || isNaN(n)) return '—';
    var sign = n < 0 ? '-' : '';
    n = Math.abs(n);
    if (n >= 1e7) return sign + '₹' + (n / 1e7).toFixed(2) + ' Cr';
    if (n >= 1e5) return sign + '₹' + (n / 1e5).toFixed(2) + ' L';
    return sign + '₹' + Math.round(n).toLocaleString('en-IN');
  }
  function fmtNum(n) { return Math.round(n).toLocaleString('en-IN'); }
  function fmtPct(x, digits) { if (x === null || x === undefined || isNaN(x)) return '—'; return (x * 100).toFixed(digits === undefined ? 1 : digits) + '%'; }
  function clamp(n, min, max) { return Math.max(min, Math.min(max, n)); }
  function isGardenType(t) { return t === 'marriage_garden'; }

  /* ============================================================
     4. RENDER TYPE GRID
     ============================================================ */
  function renderTypeGrid() {
    var grid = document.getElementById('projectGrid');
    grid.innerHTML = '';
    
    PROJECT_TYPE_ORDER.forEach(function (key) {
      var cfg = ASM[key];
      var isAct = state.projectType === key;
      var card = document.createElement('div');
      card.className = 'project-card' + (isAct ? ' active' : '');
      card.setAttribute('data-type', key);
      
      var inner = '';
      if(isAct) {
        inner += '<span class="selected-check"><i class="fa-solid fa-check"></i></span>';
      }
      inner += '<div class="card-icon ' + cfg.colorClass + '"><i class="' + getIconClass(key) + '"></i></div>';
      inner += '<div class="card-content">';
      inner += '<h4>' + cfg.label + '</h4>';
      inner += '<p>' + cfg.tagline + '</p>';
      inner += '</div>';
      
      card.innerHTML = inner;
      card.addEventListener('click', function () { selectProjectType(key); });
      grid.appendChild(card);
    });
    updateTypeSummary();
  }

  function getIconClass(key) {
    var mapping = {
      marriage_garden: 'fa-solid fa-seedling',
      banquet_hotel: 'fa-solid fa-building-columns',
      city_business: 'fa-solid fa-building',
      budget_economy: 'fa-solid fa-hotel',
      midscale: 'fa-solid fa-hotel',
      upscale: 'fa-solid fa-star',
      luxury_resort: 'fa-solid fa-tree',
      wildlife_resort: 'fa-solid fa-tree',
      highway_motel: 'fa-solid fa-road',
      boutique_heritage: 'fa-solid fa-landmark'
    };
    return mapping[key] || 'fa-solid fa-hotel';
  }

  function updateTypeSummary() {
    var cfg = ASM[state.projectType];
    document.getElementById('typeSummaryTitle').innerHTML = cfg.icon + ' ' + cfg.label;
    document.getElementById('typeSummaryTagline').innerHTML = cfg.tagline;
    document.getElementById('typeSummaryBadges').innerHTML = 
      '<span class="typeSummaryBox__badge subsidy">Subsidy: ' + cfg.subsidyLvl + '</span>' +
      '<span class="typeSummaryBox__badge complexity">Complexity: ' + cfg.complexityLvl + '</span>';
  }

  function selectProjectType(key) {
    state.projectType = key;
    if (isGardenType(key)) {
      state.rooms = 0;
      state.lawnArea = '';
      state.covBanquet = '';
      state.maxGuests = '';
      state.parking = 'medium';
      state.rainBackup = 'yes';
    } else {
      state.rooms = 40;
      state.bua = '';
      state.banquetCap = '';
      state.parking = 'medium';
      state.lawnArea = '';
      state.covBanquet = '';
      state.maxGuests = '';
    }
    state.weddingDaysOverride = null;
    state.weddingRateOverride = null;
    state.adrOverride = null;
    state.occOverride = null;

    renderTypeGrid();
    renderStep3();
    renderStep4();
    recalcIfActive();
  }

  /* ============================================================
     5. RENDER FORM STEPS
     ============================================================ */
  function renderStep2() {
    var stateSelect = document.getElementById('stateSelect');
    stateSelect.innerHTML = STATES.map(function (s) { return '<option value="' + s + '"' + (s === state.stateName ? ' selected' : '') + '>' + s + '</option>'; }).join('');

    var locSelect = document.getElementById('locationSelect');
    locSelect.innerHTML = LOCATION_TYPES.map(function (l) { return '<option value="' + l.value + '"' + (l.value === state.locationType ? ' selected' : '') + '>' + l.label + '</option>'; }).join('');

    var qualSelect = document.getElementById('qualitySelect');
    qualSelect.innerHTML = QUALITY_LEVELS.map(function (q) { return '<option value="' + q.value + '"' + (q.value === state.quality ? ' selected' : '') + '>' + q.label + '</option>'; }).join('');

    var stageSelect = document.getElementById('stageSelect');
    stageSelect.innerHTML = STAGES.map(function (s) { return '<option value="' + s.value + '"' + (s.value === state.stage ? ' selected' : '') + '>' + s.label + '</option>'; }).join('');

    stateSelect.addEventListener('change', function (e) { state.stateName = e.target.value; recalcIfActive(); });
    locSelect.addEventListener('change', function (e) { state.locationType = e.target.value; recalcIfActive(); });
    qualSelect.addEventListener('change', function (e) { state.quality = e.target.value; recalcIfActive(); });
    stageSelect.addEventListener('change', function (e) { state.stage = e.target.value; recalcIfActive(); });

    var cityInput = document.getElementById('cityInput');
    cityInput.value = state.city;
    cityInput.addEventListener('input', function (e) { state.city = e.target.value; });
  }

  function renderStep3() {
    var container = document.getElementById('step3Fields');
    if (isGardenType(state.projectType)) {
      container.innerHTML =
        '<div class="formRow">' +
          '<div class="formGroup"><label for="lawnAreaInput">LAWN AREA (SQ FT) <span class="info-icon" title="Total open lawn space">&#9432;</span></label><input type="number" class="formControl" id="lawnAreaInput" placeholder="e.g. 20000" value="' + state.lawnArea + '"></div>' +
          '<div class="formGroup"><label for="covBanquetInput">COVERED BANQUET (SQ FT) <span class="info-icon" title="Covered hall/mandap area">&#9432;</span></label><input type="number" class="formControl" id="covBanquetInput" placeholder="e.g. 8000" value="' + state.covBanquet + '"></div>' +
        '</div>' +
        '<div class="formRow">' +
          '<div class="formGroup"><label for="maxGuestsInput">MAX GUEST CAPACITY (PAX)</label><input type="number" class="formControl" id="maxGuestsInput" placeholder="e.g. 800" value="' + state.maxGuests + '"></div>' +
          '<div class="formGroup" id="roomsGroup"><label for="gardenRoomsInput">ROOMS / KEYS (0 IF NONE)</label><input type="number" class="formControl" id="gardenRoomsInput" placeholder="0" value="' + state.rooms + '"></div>' +
        '</div>' +
        '<div class="formRow">' +
          '<div class="formGroup"><label for="parkingSelect">PARKING</label>' +
            '<select class="formControl" id="parkingSelect">' +
              '<option value="low"' + (state.parking === 'low' ? ' selected' : '') + '>Low — &lt;50 cars</option>' +
              '<option value="medium"' + (state.parking === 'medium' ? ' selected' : '') + '>Medium — 50–150 cars</option>' +
              '<option value="high"' + (state.parking === 'high' ? ' selected' : '') + '>High — 150+ cars</option>' +
            '</select>' +
          '</div>' +
          '<div class="formGroup"><label for="rainBackupSelect">RAIN BACKUP?</label>' +
            '<select class="formControl" id="rainBackupSelect">' +
              '<option value="yes"' + (state.rainBackup === 'yes' ? ' selected' : '') + '>Yes (Fully covered)</option>' +
              '<option value="partial"' + (state.rainBackup === 'partial' ? ' selected' : '') + '>Partial</option>' +
              '<option value="no"' + (state.rainBackup === 'no' ? ' selected' : '') + '>No (Fully outdoor)</option>' +
            '</select>' +
          '</div>' +
        '</div>';

      document.getElementById('lawnAreaInput').addEventListener('input', function (e) { state.lawnArea = e.target.value; recalcIfActive(); });
      document.getElementById('covBanquetInput').addEventListener('input', function (e) { state.covBanquet = e.target.value; recalcIfActive(); });
      document.getElementById('maxGuestsInput').addEventListener('input', function (e) { state.maxGuests = e.target.value; recalcIfActive(); });
      document.getElementById('gardenRoomsInput').addEventListener('input', function (e) { state.rooms = e.target.value; recalcIfActive(); });
      document.getElementById('parkingSelect').addEventListener('change', function (e) { state.parking = e.target.value; recalcIfActive(); });
      document.getElementById('rainBackupSelect').addEventListener('change', function (e) { state.rainBackup = e.target.value; recalcIfActive(); });
    } else {
      container.innerHTML =
        '<div class="formRow">' +
          '<div class="formGroup" id="roomsGroup">' +
            '<label for="hotelRoomsInput">ROOMS / KEYS <span class="info-icon" title="Total number of guest rooms or keys">&#9432;</span></label>' +
            '<input type="number" class="formControl" id="hotelRoomsInput" value="' + state.rooms + '" placeholder="40">' +
          '</div>' +
          '<div class="formGroup">' +
            '<label for="buaInput">BUILT-UP AREA (SQ FT) <span class="info-icon" title="Total constructed area in sq ft">&#9432;</span></label>' +
            '<input type="number" class="formControl" id="buaInput" placeholder="e.g. 18000" value="' + (state.bua || '') + '">' +
          '</div>' +
        '</div>' +
        '<div class="formRow">' +
          '<div class="formGroup">' +
            '<label for="banquetCapInput">BANQUET CAPACITY (PAX)</label>' +
            '<input type="number" class="formControl" id="banquetCapInput" placeholder="e.g. 200" value="' + (state.banquetCap || '') + '">' +
          '</div>' +
          '<div class="formGroup">' +
            '<label for="hotelParkingSelect">PARKING</label>' +
            '<select class="formControl" id="hotelParkingSelect">' +
              '<option value="low"' + (state.parking === 'low' ? ' selected' : '') + '>Low — &lt;20 cars</option>' +
              '<option value="medium"' + (state.parking === 'medium' ? ' selected' : '') + '>Medium — 20–60 cars</option>' +
              '<option value="high"' + (state.parking === 'high' ? ' selected' : '') + '>High — 60+ cars</option>' +
            '</select>' +
          '</div>' +
        '</div>';

      document.getElementById('hotelRoomsInput').addEventListener('input', function (e) { state.rooms = e.target.value; recalcIfActive(); });
      document.getElementById('buaInput').addEventListener('input', function (e) { state.bua = e.target.value; recalcIfActive(); });
      document.getElementById('banquetCapInput').addEventListener('input', function (e) { state.banquetCap = e.target.value; recalcIfActive(); });
      document.getElementById('hotelParkingSelect').addEventListener('change', function (e) { state.parking = e.target.value; recalcIfActive(); });
    }
  }

  function renderScenarioToggle() {
    var toggle = document.getElementById('scenarioToggle');
    var scenarios = [
      { key: 'c', label: 'Conservative' },
      { key: 'b', label: 'Base Case' },
      { key: 'o', label: 'Optimistic' }
    ];
    toggle.innerHTML = scenarios.map(function (s) {
      return '<button type="button" class="scenarioBtn' + (state.scenario === s.key ? ' isActive' : '') + '" data-sc="' + s.key + '">' + s.label + '</button>';
    }).join('');
    
    toggle.querySelectorAll('.scenarioBtn').forEach(function (btn) {
      btn.addEventListener('click', function () {
        state.scenario = btn.getAttribute('data-sc');
        state.weddingDaysOverride = null;
        state.weddingRateOverride = null;
        state.adrOverride = null;
        state.occOverride = null;
        renderScenarioToggle();
        renderStep4Fields();
        recalcIfActive();
      });
    });
  }

  function renderStep4Fields() {
    var container = document.getElementById('step4Fields');
    var cfg = ASM[state.projectType];
    var sc = state.scenario;

    if (isGardenType(state.projectType)) {
      var wd = state.weddingDaysOverride !== null ? state.weddingDaysOverride : cfg.weddingDays[sc];
      var wr = state.weddingRateOverride !== null ? state.weddingRateOverride : cfg.weddingRate[sc];
      container.innerHTML =
        '<div class="formRow">' +
          '<div class="formGroup"><label for="weddingDaysInput">Wedding Events / Year</label><input type="number" class="formControl" id="weddingDaysInput" value="' + wd + '"></div>' +
          '<div class="formGroup"><label for="weddingRateInput">Avg Net Revenue / Wedding (₹)</label><input type="number" class="formControl" id="weddingRateInput" value="' + wr + '"></div>' +
        '</div>';
      document.getElementById('weddingDaysInput').addEventListener('input', function (e) { state.weddingDaysOverride = Number(e.target.value); recalcIfActive(); });
      document.getElementById('weddingRateInput').addEventListener('input', function (e) { state.weddingRateOverride = Number(e.target.value); recalcIfActive(); });
    } else {
      var adr = state.adrOverride !== null ? state.adrOverride : cfg.adr[sc];
      var occPct = state.occOverride !== null ? state.occOverride : Math.round(cfg.occ[sc] * 100);
      container.innerHTML =
        '<div class="formRow">' +
          '<div class="formGroup"><label for="adrInput">Target ADR (₹)</label><input type="number" class="formControl" id="adrInput" value="' + adr + '"></div>' +
          '<div class="formGroup"><label for="occInput">Target Occupancy %</label><input type="number" class="formControl" id="occInput" value="' + occPct + '" min="0" max="100"></div>' +
        '</div>';
      document.getElementById('adrInput').addEventListener('input', function (e) { state.adrOverride = Number(e.target.value); recalcIfActive(); });
      document.getElementById('occInput').addEventListener('input', function (e) { state.occOverride = Number(e.target.value); recalcIfActive(); });
    }
  }

  function renderStep4() {
    renderScenarioToggle();
    renderStep4Fields();
  }

  function renderStep5() {
    var loanInput = document.getElementById('loanPctInput');
    var interestInput = document.getElementById('interestInput');
    var tenureInput = document.getElementById('tenureInput');
    loanInput.value = state.loanPct;
    interestInput.value = state.interestRate;
    tenureInput.value = state.tenure;

    loanInput.addEventListener('input', function (e) { state.loanPct = clamp(Number(e.target.value) || 0, 0, 100); recalcIfActive(); });
    interestInput.addEventListener('input', function (e) { state.interestRate = Number(e.target.value) || 0; recalcIfActive(); });
    tenureInput.addEventListener('input', function (e) { state.tenure = Number(e.target.value) || 0; recalcIfActive(); });
  }

  /* ============================================================
     6. CALCULATION ENGINE
     ============================================================ */
  function computeScenarioRevenue(type, sc, inputs) {
    var cfg = ASM[type];
    var rooms = inputs.rooms;

    if (isGardenType(type)) {
      var wd = inputs.weddingDaysOverride !== null && sc === inputs.activeScenario ? inputs.weddingDaysOverride : cfg.weddingDays[sc];
      var wr = inputs.weddingRateOverride !== null && sc === inputs.activeScenario ? inputs.weddingRateOverride : cfg.weddingRate[sc];
      var weddingRev = wd * wr;
      var nwDays = cfg.nonWeddingDays[sc];
      var nwRate = cfg.nonWeddingRate[sc];
      var nonWeddingRev = nwDays * nwRate;
      var vendorComm = (weddingRev + nonWeddingRev) * cfg.commissionPct[sc];
      var roomRev = rooms > 0 ? rooms * cfg.roomOcc[sc] * cfg.roomADR[sc] * 365 : 0;
      var total = weddingRev + nonWeddingRev + vendorComm + roomRev;
      return { total: total, weddingRev: weddingRev, nonWeddingRev: nonWeddingRev, vendorComm: vendorComm, roomRev: roomRev, weddingDays: wd, nonWeddingDays: nwDays };
    }

    if (type === 'wildlife_resort') {
      var adrW = inputs.adrOverride !== null && sc === inputs.activeScenario ? inputs.adrOverride : cfg.adr[sc];
      var occW = inputs.occOverride !== null && sc === inputs.activeScenario ? inputs.occOverride / 100 : cfg.occ[sc];
      var roomRevW = rooms * occW * adrW * 365;
      var mealRev = roomRevW * cfg.mealPlanPct[sc];
      var safariRev = rooms * occW * 365 * cfg.safariRate[sc];
      return { total: roomRevW + mealRev + safariRev, roomRev: roomRevW, mealRev: mealRev, safariRev: safariRev, adr: adrW, occ: occW };
    }

    if (type === 'highway_motel') {
      var adrH = inputs.adrOverride !== null && sc === inputs.activeScenario ? inputs.adrOverride : cfg.adr[sc];
      var occH = inputs.occOverride !== null && sc === inputs.activeScenario ? inputs.occOverride / 100 : cfg.occ[sc];
      var roomRevH = rooms * occH * adrH * 365;
      var restRev = rooms * 365 * cfg.foodSpend[sc];
      var ancillary = (roomRevH + restRev) * cfg.ancillaryPct[sc];
      return { total: roomRevH + restRev + ancillary, roomRev: roomRevH, restRev: restRev, ancillary: ancillary, adr: adrH, occ: occH };
    }

    var adrS = inputs.adrOverride !== null && sc === inputs.activeScenario ? inputs.adrOverride : cfg.adr[sc];
    var occS = inputs.occOverride !== null && sc === inputs.activeScenario ? inputs.occOverride / 100 : cfg.occ[sc];
    var roomRevS = rooms * occS * adrS * 365;
    var fnbRev = rooms * occS * 365 * cfg.fnbSpend[sc];
    var banquetRev = (roomRevS + fnbRev) * cfg.banquetPct[sc];
    var ancillaryRev = (roomRevS + fnbRev) * 0.05;
    return { total: roomRevS + fnbRev + banquetRev + ancillaryRev, roomRev: roomRevS, fnbRev: fnbRev, banquetRev: banquetRev, ancillaryRev: ancillaryRev, adr: adrS, occ: occS };
  }

  function computeOpex(type, sc, totalRevenue) {
    var cfg = ASM[type];
    var payroll = totalRevenue * cfg.exp.payrollPct;
    var rawMat = totalRevenue * cfg.exp.rawMatPct;
    var utils = totalRevenue * cfg.exp.utilsPct;
    var mktg = totalRevenue * cfg.exp.mktgPct;
    var ota = totalRevenue * cfg.exp.otaPct;
    var repairs = totalRevenue * cfg.exp.repairsPct;
    var compliance = totalRevenue * cfg.exp.compliancePct;
    var security = totalRevenue * 0.02;
    var misc = totalRevenue * cfg.exp.miscPct;
    var reserve = totalRevenue * 0.03;
    var total = payroll + rawMat + utils + mktg + ota + repairs + compliance + security + misc + reserve;
    return { payroll: payroll, rawMat: rawMat, utils: utils, mktg: mktg, ota: ota, repairs: repairs, compliance: compliance, security: security, misc: misc, reserve: reserve, total: total };
  }

  function runCalc() {
    var type = state.projectType;
    var cfg = ASM[type];
    var sc = state.scenario;
    var garden = isGardenType(type);
    var rooms = Number(state.rooms) || 0;

    /* ---- 1 & 2. CAPEX ---- */
    var baseCost;
    var capexBreakdown = {};
    if (garden) {
      var covA = Number(state.covBanquet) || 0;
      var lawnA = Number(state.lawnArea) || 0;
      var effArea = covA || (lawnA * 0.28) || 5000;
      var sqftCost = cfg.lakhPerSqFt[sc];
      var roomCost = cfg.roomLakh[sc];
      baseCost = (effArea * sqftCost * 1000) + (rooms * roomCost * 100000);
    } else {
      var costPerKey = cfg.capexPK[sc];
      baseCost = rooms * costPerKey;
    }
    var totalCapex = baseCost * 1.08;

    CAPEX_HEAD_META.forEach(function (head) {
      capexBreakdown[head.key] = baseCost * cfg.capexH[head.key];
    });
    var contingency = baseCost * 0.08;

    /* ---- 3. REVENUE ---- */
    var revInputs = {
      rooms: rooms, activeScenario: sc,
      weddingDaysOverride: state.weddingDaysOverride, weddingRateOverride: state.weddingRateOverride,
      adrOverride: state.adrOverride, occOverride: state.occOverride
    };
    var revenueDetail = computeScenarioRevenue(type, sc, revInputs);
    var totalRevenue = revenueDetail.total;

    /* ---- Scenario comparison ---- */
    var scenarioCompare = {};
    ['c', 'b', 'o'].forEach(function (s) {
      var detail = computeScenarioRevenue(type, s, revInputs);
      var opex = computeOpex(type, s, detail.total);
      var ebitda = detail.total - opex.total;
      scenarioCompare[s] = { revenue: detail.total, ebitda: ebitda, margin: detail.total > 0 ? ebitda / detail.total : 0 };
    });

    /* ---- 4. OPEX & EBITDA ---- */
    var opex = computeOpex(type, sc, totalRevenue);
    var ebitda = totalRevenue - opex.total;
    var ebitdaMargin = totalRevenue > 0 ? ebitda / totalRevenue : 0;

    /* ---- 5. DEBT SERVICE ---- */
    var debtAmount = totalCapex * (state.loanPct / 100);
    var i = state.interestRate / 100;
    var n = state.tenure;
    var annualEMI = 0;
    if (debtAmount > 0 && n > 0) {
      if (i > 0) {
        annualEMI = (debtAmount * i * Math.pow(1 + i, n)) / (Math.pow(1 + i, n) - 1);
      } else {
        annualEMI = debtAmount / n;
      }
    }
    var netCashFlow = ebitda - annualEMI;
    var dscr = annualEMI > 0 ? ebitda / annualEMI : null;
    var equityRequired = totalCapex - debtAmount;

    /* ---- 6. BREAKEVEN ---- */
    var FC = opex.compliance + opex.security + opex.misc + opex.reserve;
    var VC = opex.rawMat + opex.ota;
    var SVC = opex.payroll + opex.utils + opex.mktg + opex.repairs;
    var cM = totalRevenue > 0 ? 1 - (VC + 0.5 * SVC) / totalRevenue : 0;
    var beRev = cM > 0 ? (FC + 0.5 * SVC) / cM : 0;
    var beOcc = null, beEv = null, totalEventDays = null;
    if (garden) {
      totalEventDays = revenueDetail.weddingDays + revenueDetail.nonWeddingDays;
      beEv = totalRevenue > 0 ? totalEventDays * (beRev / totalRevenue) : 0;
    } else {
      var targetOcc = revenueDetail.occ;
      beOcc = totalRevenue > 0 ? targetOcc * (beRev / totalRevenue) : 0;
    }

    /* ---- 7. ROI & PAYBACK ---- */
    var roiPct = totalCapex > 0 ? (ebitda / totalCapex) * 100 : 0;
    var payback = ebitda > 0 ? totalCapex / ebitda : Infinity;

    /* ---- 8. 5-YEAR PROJECTIONS ---- */
    var revFactors = [0.55, 0.75, 1.0, 1.08, 1.14];
    var expFactors = [0.92, 0.95, 1.0, 1.01, 1.02];
    var projections = [];
    for (var y = 0; y < 5; y++) {
      var revY = totalRevenue * revFactors[y];
      var expY = opex.total * expFactors[y];
      var ebitdaY = revY - expY;
      projections.push({ year: y + 1, revenue: revY, expenses: expY, ebitda: ebitdaY, margin: revY > 0 ? ebitdaY / revY : 0 });
    }

    /* ---- 9. RISK SCORE ---- */
    var risk = 0;
    var flags = [];
    if (roiPct < 8) { risk += 18; flags.push('ROI is below 8% — return may not justify the capital risk.'); }
    else if (roiPct >= 8 && roiPct <= 12) { risk += 8; flags.push('ROI is in the 8–12% band — moderate but not strong returns.'); }
    if (payback > 12) { risk += 15; flags.push('Payback period exceeds 12 years — long capital lock-in.'); }
    if (ebitdaMargin < 0.20) { risk += 15; flags.push('EBITDA margin is below 20% — thin operating profitability.'); }
    if (!garden && revenueDetail.occ < 0.50) { risk += 10; flags.push('Target occupancy is below 50% — demand risk is elevated.'); }
    if (garden && revenueDetail.weddingDays < 60) { risk += 10; flags.push('Wedding days are below 60/year — event pipeline may be thin.'); }
    if (state.loanPct > 65) { risk += 12; flags.push('Debt funding exceeds 65% of capex — high leverage increases financial risk.'); }
    if (state.parking === 'low') { risk += 10; flags.push('Low parking capacity may constrain event/guest volume.'); }
    if (garden && state.rainBackup === 'no') { risk += 15; flags.push('No rain backup — fully outdoor venues carry seasonal cancellation risk.'); }
    if (!garden && type !== 'highway_motel' && rooms < 15) { risk += 8; flags.push('Room count is below 15 — limited scale may hurt unit economics.'); }
    if (cfg.stab >= 4) { risk += 6; flags.push('Stabilisation typically takes 4+ years for this property type.'); }
    risk = clamp(risk, 0, 100);

    var advisory;
    var riskBand;
    if (risk < 30) { riskBand = 'low'; advisory = 'The project profile shows <strong>low overall risk</strong>. Core return metrics and demand assumptions appear healthy — proceed to detailed design and site due diligence.'; }
    else if (risk <= 60) { riskBand = 'moderate'; advisory = 'The project profile shows <strong>moderate risk</strong>. Consider revisiting the flagged assumptions below, stress-testing ADR/occupancy, and re-checking financing terms before committing capital.'; }
    else { riskBand = 'high'; advisory = 'The project profile shows <strong>elevated risk</strong>. Multiple red flags were triggered — we recommend reworking the scenario assumptions, reducing leverage, or reconsidering scale/location before proceeding.'; }

    if (flags.length === 0) flags.push('No major red flags triggered at current assumptions.');

    return {
      type: type, scenario: sc, garden: garden, rooms: rooms,
      baseCost: baseCost, totalCapex: totalCapex, capexBreakdown: capexBreakdown, contingency: contingency,
      revenueDetail: revenueDetail, totalRevenue: totalRevenue, scenarioCompare: scenarioCompare,
      opex: opex, ebitda: ebitda, ebitdaMargin: ebitdaMargin,
      debtAmount: debtAmount, annualEMI: annualEMI, netCashFlow: netCashFlow, dscr: dscr, equityRequired: equityRequired,
      FC: FC, VC: VC, SVC: SVC, cM: cM, beRev: beRev, beOcc: beOcc, beEv: beEv, totalEventDays: totalEventDays,
      roiPct: roiPct, payback: payback,
      projections: projections,
      risk: risk, flags: flags, advisory: advisory, riskBand: riskBand
    };
  }

  /* ============================================================
     7. RENDER RESULTS DASHBOARD
     ============================================================ */
  function validateInputs() {
    var valid = true;
    var roomsGroup = document.getElementById('roomsGroup');
    if (roomsGroup) roomsGroup.classList.remove('hasError');
    
    if (!isGardenType(state.projectType)) {
      var rooms = Number(state.rooms);
      if (!rooms || rooms <= 0) {
        if (roomsGroup) roomsGroup.classList.add('hasError');
        valid = false;
      }
    }
    return valid;
  }

  function generateResults() {
    if (!validateInputs()) {
      alert('Please enter a valid number of rooms / keys.');
      return;
    }
    state.results = runCalc();
    state.hasGenerated = true;
    document.getElementById('emptyState').style.display = 'none';
    document.getElementById('resultsDashboard').classList.add('isVisible');
    renderKPIGrid();
    renderSubNav();
    renderActiveTab();
    
    document.getElementById('resultsDashboard').scrollIntoView({behavior:'smooth', block:'start'});
  }

  function recalcIfActive() {
    if (!state.hasGenerated) return;
    if (!isGardenType(state.projectType)) {
      var rooms = Number(state.rooms);
      if (!rooms || rooms <= 0) return;
    }
    state.results = runCalc();
    renderKPIGrid();
    renderActiveTab();
  }

  function renderKPIGrid() {
    var r = state.results;
    var grid = document.getElementById('kpiGrid');
    var scenarioNames = { c: 'Conservative', b: 'Base Case', o: 'Optimistic' };
    grid.innerHTML =
      '<div class="kpiCard"><div class="kpiCard__label">INVESTMENT (EX-LAND)</div><div class="kpiCard__value">' + fmtCurrency(r.totalCapex) + '</div><div class="kpiCard__sub">Development cost</div></div>' +
      '<div class="kpiCard"><div class="kpiCard__label">ANNUAL REVENUE</div><div class="kpiCard__value">' + fmtCurrency(r.totalRevenue) + '</div><div class="kpiCard__sub">' + scenarioNames[r.scenario] + ' - Yr 2</div></div>' +
      '<div class="kpiCard"><div class="kpiCard__label">EBITDA</div><div class="kpiCard__value">' + fmtCurrency(r.ebitda) + '</div><div class="kpiCard__sub">Margin: ' + fmtPct(r.ebitdaMargin, 0) + '</div></div>' +
      '<div class="kpiCard"><div class="kpiCard__label">PAYBACK PERIOD</div><div class="kpiCard__value">' + (isFinite(r.payback) ? r.payback.toFixed(1) + ' yrs' : '—') + '</div><div class="kpiCard__sub">ROI: ' + r.roiPct.toFixed(1) + '% p.a.</div></div>';
  }

  var RESULT_TABS = [
    { key: 'inv', label: 'Investment' }, { key: 'rev', label: 'Revenue' }, { key: 'exp', label: 'Expenses' },
    { key: 'via', label: 'Viability' }, { key: 'sub', label: 'Subsidy' }, { key: 'risk', label: 'Risk & Advice' }
  ];

  function renderSubNav() {
    var nav = document.getElementById('subNav');
    nav.innerHTML = RESULT_TABS.map(function (t) {
      return '<button type="button" class="subNav__btn' + (state.activeResultTab === t.key ? ' isActive' : '') + '" data-tab="' + t.key + '">' + t.label + '</button>';
    }).join('');
    
    nav.querySelectorAll('.subNav__btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
        state.activeResultTab = btn.getAttribute('data-tab');
        renderSubNav();
        renderActiveTab();
      });
    });
  }

  function renderActiveTab() {
    var out = document.getElementById('outputCard');
    out.classList.remove('fade');
    void out.offsetWidth;
    out.classList.add('fade');

    switch (state.activeResultTab) {
      case 'inv': out.innerHTML = renderInvestmentTab(); break;
      case 'rev': out.innerHTML = renderRevenueTab(); break;
      case 'exp': out.innerHTML = renderExpensesTab(); break;
      case 'via': out.innerHTML = renderViabilityTab(); break;
      case 'sub': out.innerHTML = renderSubsidyTab(); break;
      case 'risk': out.innerHTML = renderRiskTab(); break;
    }
  }

  /* ---- INVESTMENT TAB ---- */
  function renderInvestmentTab() {
    var r = state.results;
    var rows = CAPEX_HEAD_META.map(function (head) {
      return '<tr><td>' + head.label + '</td><td>' + fmtPct(ASM[state.projectType].capexH[head.key], 0) + '</td><td>' + fmtCurrency(r.capexBreakdown[head.key]) + '</td><td class="riskTip">' + head.tip + '</td></tr>';
    }).join('');
    rows += '<tr><td>Contingency & Escalation (8%)</td><td>8%</td><td>' + fmtCurrency(r.contingency) + '</td><td class="riskTip">Never remove contingency to show a lower DPR cost.</td></tr>';

    return (
      '<h4>Investment Breakdown</h4>' +
      '<p class="sectionIntro">Capital development cost split by cost head (excluding land).</p>' +
      '<div class="miniKpi">' +
        '<div class="miniKpi__item"><div class="miniKpi__label">Base Cost</div><div class="miniKpi__value">' + fmtCurrency(r.baseCost) + '</div></div>' +
        '<div class="miniKpi__item"><div class="miniKpi__label">Contingency</div><div class="miniKpi__value">' + fmtCurrency(r.contingency) + '</div></div>' +
        '<div class="miniKpi__item"><div class="miniKpi__label">Debt Capital</div><div class="miniKpi__value">' + fmtCurrency(r.debtAmount) + '</div></div>' +
        '<div class="miniKpi__item"><div class="miniKpi__label">Equity Needed</div><div class="miniKpi__value">' + fmtCurrency(r.equityRequired) + '</div></div>' +
      '</div>' +
      '<table class="dataTable">' +
        '<thead><tr><th>Cost Head</th><th>% Share</th><th>Estimated Cost</th><th>Planning Tip</th></tr></thead>' +
        '<tbody>' + rows + '</tbody>' +
      '</table>' +
      '<div class="overrun-warning">' +
        '<strong>Highest risk areas:</strong> MEP (head 2) and Interiors (head 3) are the two most commonly underestimated. Get 3 contractor quotes before finalising your budget.' +
      '</div>'
    );
  }

  /* ---- REVENUE TAB ---- */
  function renderRevenueTab() {
    var r = state.results;
    var d = r.revenueDetail;
    var lineItems = '';

    if (r.garden) {
      lineItems =
        '<tr><td>Wedding Revenue</td><td>' + d.weddingDays + ' days @ ' + fmtCurrency(ASM[state.projectType].weddingRate[r.scenario]) + '/day</td><td>' + fmtCurrency(d.weddingRev) + '</td></tr>' +
        '<tr><td>Non-Wedding Event Revenue</td><td>' + d.nonWeddingDays + ' days @ ' + fmtCurrency(ASM[state.projectType].nonWeddingRate[r.scenario]) + '/day</td><td>' + fmtCurrency(d.nonWeddingRev) + '</td></tr>' +
        '<tr><td>Vendor Commissions</td><td>' + fmtPct(ASM[state.projectType].commissionPct[r.scenario], 0) + ' of sales</td><td>' + fmtCurrency(d.vendorComm) + '</td></tr>' +
        '<tr><td>Room Revenue</td><td>' + r.rooms + ' rooms @ ' + fmtCurrency(ASM[state.projectType].roomADR[r.scenario]) + ' ADR</td><td>' + fmtCurrency(d.roomRev) + '</td></tr>';
    } else if (r.type === 'wildlife_resort') {
      lineItems =
        '<tr><td>Room Revenue</td><td>ADR ' + fmtCurrency(d.adr) + ' · Occ ' + fmtPct(d.occ, 0) + '</td><td>' + fmtCurrency(d.roomRev) + '</td></tr>' +
        '<tr><td>Meal Plan Revenue</td><td>' + fmtPct(ASM[state.projectType].mealPlanPct[r.scenario], 0) + ' of room revenue</td><td>' + fmtCurrency(d.mealRev) + '</td></tr>' +
        '<tr><td>Safari Revenue</td><td>₹' + ASM[state.projectType].safariRate[r.scenario] + ' / room day</td><td>' + fmtCurrency(d.safariRev) + '</td></tr>';
    } else if (r.type === 'highway_motel') {
      lineItems =
        '<tr><td>Room Revenue</td><td>ADR ' + fmtCurrency(d.adr) + ' · Occ ' + fmtPct(d.occ, 0) + '</td><td>' + fmtCurrency(d.roomRev) + '</td></tr>' +
        '<tr><td>Restaurant Revenue</td><td>₹' + ASM[state.projectType].foodSpend[r.scenario] + ' F&B spend / key / day</td><td>' + fmtCurrency(d.restRev) + '</td></tr>' +
        '<tr><td>Parking &amp; Ancillary</td><td>' + fmtPct(ASM[state.projectType].ancillaryPct[r.scenario], 0) + ' of primary sales</td><td>' + fmtCurrency(d.ancillary) + '</td></tr>';
    } else {
      lineItems =
        '<tr><td>Room Revenue</td><td>ADR ' + fmtCurrency(d.adr) + ' · Occ ' + fmtPct(d.occ, 0) + '</td><td>' + fmtCurrency(d.roomRev) + '</td></tr>' +
        '<tr><td>F&amp;B Outlet Revenue</td><td>₹' + ASM[state.projectType].fnbSpend[r.scenario] + ' spend / key / day</td><td>' + fmtCurrency(d.fnbRev) + '</td></tr>' +
        '<tr><td>Banquet Revenue</td><td>' + fmtPct(ASM[state.projectType].banquetPct[r.scenario], 0) + ' of total room + F&B</td><td>' + fmtCurrency(d.banquetRev) + '</td></tr>' +
        '<tr><td>Ancillary Revenue</td><td>5% of primary revenue</td><td>' + fmtCurrency(d.ancillaryRev) + '</td></tr>';
    }

    var sc = r.scenarioCompare;
    var maxRev = Math.max(sc.c.revenue, sc.b.revenue, sc.o.revenue) || 1;
    var scenarioNames = { c: 'Conservative', b: 'Base Case', o: 'Optimistic' };
    var barsHtml = ['c', 'b', 'o'].map(function (s) {
      var widthPct = clamp((sc[s].revenue / maxRev) * 100, 12, 100);
      return (
        '<div class="scenarioBarRow">' +
          '<div class="scenarioBarRow__label">' + scenarioNames[s] + '</div>' +
          '<div class="scenarioBarRow__track">' +
            '<div class="scenarioBarRow__fill" style="width:' + widthPct + '%">' +
              '<span>' + fmtCurrency(sc[s].revenue) + '</span>' +
              '<span class="scenarioBarRow__margin">' + fmtPct(sc[s].margin, 0) + ' GOP</span>' +
            '</div>' +
          '</div>' +
        '</div>'
      );
    }).join('');

    return (
      '<h4>Revenue Model Projections</h4>' +
      '<p class="sectionIntro">Annual revenue streams for the <strong>' + scenarioNames[r.scenario] + '</strong> scenario, plus a 3-scenario comparison.</p>' +
      '<table class="dataTable">' +
        '<thead><tr><th>Revenue Stream</th><th>Calculation Basis</th><th>Annual Value</th></tr></thead>' +
        '<tbody>' + lineItems + '<tr style="font-weight:700; background: var(--forest-pale);"><td>Total Revenue</td><td></td><td>' + fmtCurrency(r.totalRevenue) + '</td></tr></tbody>' +
      '</table>' +
      '<h4 style="margin-top:22px;font-size:15px;color:var(--forest);">Scenario Comparison</h4>' +
      '<div class="scenarioChart">' + barsHtml + '</div>'
    );
  }

  /* ---- EXPENSES TAB ---- */
  function renderExpensesTab() {
    var r = state.results;
    var o = r.opex;
    var cfg = ASM[state.projectType];
    var items = [
      { label: 'Payroll & Employee Cost', value: o.payroll, tag: 'semi', share: cfg.exp.payrollPct, tip: EXP_TIPS.payroll },
      { label: 'F&B Raw Materials', value: o.rawMat, tag: 'variable', share: cfg.exp.rawMatPct, tip: EXP_TIPS.rawMat },
      { label: 'Utilities & Power', value: o.utils, tag: 'semi', share: cfg.exp.utilsPct, tip: EXP_TIPS.utils },
      { label: 'Marketing & Sales', value: o.mktg, tag: 'semi', share: cfg.exp.mktgPct, tip: EXP_TIPS.mktg },
      { label: 'OTA Commissions', value: o.ota, tag: 'variable', share: cfg.exp.otaPct, tip: EXP_TIPS.ota },
      { label: 'Repairs & Maintenance', value: o.repairs, tag: 'semi', share: cfg.exp.repairsPct, tip: EXP_TIPS.repairs },
      { label: 'Compliance & Licensing', value: o.compliance, tag: 'fixed', share: cfg.exp.compliancePct, tip: EXP_TIPS.compliance },
      { label: 'Security & Safety', value: o.security, tag: 'fixed', share: 0.02, tip: EXP_TIPS.security },
      { label: 'General Admin / Misc', value: o.misc, tag: 'fixed', share: cfg.exp.miscPct, tip: EXP_TIPS.misc },
      { label: 'Replacement Reserve (FF&E)', value: o.reserve, tag: 'fixed', share: 0.03, tip: EXP_TIPS.reserve }
    ];
    var tagLabel = { variable: 'Variable', semi: 'Semi-Variable', fixed: 'Fixed' };
    var rows = items.map(function (it) {
      return '<tr><td>' + it.label + '</td><td><span class="tag tag--' + it.tag + '">' + tagLabel[it.tag] + '</span></td><td>' + fmtPct(it.share, 1) + '</td><td>' + fmtCurrency(it.value) + '</td><td class="riskTip">' + it.tip + '</td></tr>';
    }).join('');

    return (
      '<h4>Operating Expenses (OPEX)</h4>' +
      '<p class="sectionIntro">Expenses computed as a percentage of total annual revenue.</p>' +
      '<div class="miniKpi">' +
        '<div class="miniKpi__item"><div class="miniKpi__label">Total OPEX</div><div class="miniKpi__value">' + fmtCurrency(o.total) + '</div></div>' +
        '<div class="miniKpi__item"><div class="miniKpi__label">EBITDA (GOP)</div><div class="miniKpi__value">' + fmtCurrency(r.ebitda) + '</div></div>' +
        '<div class="miniKpi__item"><div class="miniKpi__label">EBITDA Margin</div><div class="miniKpi__value">' + fmtPct(r.ebitdaMargin, 1) + '</div></div>' +
        '<div class="miniKpi__item"><div class="miniKpi__label">Net Cash Flow</div><div class="miniKpi__value">' + fmtCurrency(r.netCashFlow) + '</div></div>' +
      '</div>' +
      '<table class="dataTable">' +
        '<thead><tr><th>Expense Head</th><th>Type</th><th>% Share</th><th>Annual Cost</th><th>Control Tip</th></tr></thead>' +
        '<tbody>' + rows + '</tbody>' +
      '</table>' +
      '<h4 style="margin-top:22px;font-size:15px;color:var(--forest);">Debt &amp; Equity Financing</h4>' +
      '<div class="miniKpi" style="margin-top:10px;">' +
        '<div class="miniKpi__item"><div class="miniKpi__label">Bank Loan Amount</div><div class="miniKpi__value">' + fmtCurrency(r.debtAmount) + '</div></div>' +
        '<div class="miniKpi__item"><div class="miniKpi__label">Annual EMI</div><div class="miniKpi__value">' + fmtCurrency(r.annualEMI) + '</div></div>' +
        '<div class="miniKpi__item"><div class="miniKpi__label">Debt Service Coverage (DSCR)</div><div class="miniKpi__value">' + (r.dscr !== null ? r.dscr.toFixed(2) + '×' : 'No Debt') + '</div></div>' +
      '</div>'
    );
  }

  /* ---- VIABILITY TAB ---- */
  function renderViabilityTab() {
    var r = state.results;
    var beLine = r.garden
      ? '<div class="miniKpi__item"><div class="miniKpi__label">Breakeven Event Days</div><div class="miniKpi__value">' + r.beEv.toFixed(0) + ' / ' + r.totalEventDays + ' days</div></div>'
      : '<div class="miniKpi__item"><div class="miniKpi__label">Breakeven Occupancy</div><div class="miniKpi__value">' + fmtPct(r.beOcc, 1) + '</div></div>';

    var stab = ASM[r.type].stab;
    var rows = r.projections.map(function (p) {
      var isStab = p.year === stab;
      return '<tr class="' + (isStab ? 'isStabRow' : '') + '"><td>Year ' + p.year + (isStab ? ' ★ (Stabilised)' : '') + '</td><td>' + fmtCurrency(p.revenue) + '</td><td>' + fmtCurrency(p.expenses) + '</td><td>' + fmtCurrency(p.ebitda) + '</td><td>' + fmtPct(p.margin, 1) + '</td></tr>';
    }).join('');

    return (
      '<h4>Breakeven &amp; 5-Year Financial Outlook</h4>' +
      '<p class="sectionIntro">Operating contribution margin, breakeven revenue, and a 5-year outlook. <span style="color:var(--forest-light);">★ marks the stabilisation year.</span></p>' +
      '<div class="miniKpi">' +
        '<div class="miniKpi__item"><div class="miniKpi__label">Contribution Margin</div><div class="miniKpi__value">' + fmtPct(r.cM, 1) + '</div></div>' +
        '<div class="miniKpi__item"><div class="miniKpi__label">Breakeven Revenue</div><div class="miniKpi__value">' + fmtCurrency(r.beRev) + '</div></div>' +
        beLine +
        '<div class="miniKpi__item"><div class="miniKpi__label">Annual ROI</div><div class="miniKpi__value">' + r.roiPct.toFixed(1) + '%</div></div>' +
      '</div>' +
      '<table class="dataTable">' +
        '<thead><tr><th>Year</th><th>Revenue</th><th>Operating Expenses</th><th>EBITDA (GOP)</th><th>EBITDA Margin</th></tr></thead>' +
        '<tbody>' + rows + '</tbody>' +
      '</table>'
    );
  }

  /* ---- SUBSIDY TAB ---- */
  function renderSubsidyTab() {
    var r = state.results;
    var sub = SUBSIDY[r.type];
    var subsidyAmount = r.totalCapex * sub.capitalSubsidyPct;
    var notes = sub.notes.map(function (n) { return '<li>' + n + '</li>'; }).join('');

    return (
      '<h4>Incentive &amp; Subsidy Assessment</h4>' +
      '<p class="sectionIntro">Indicative policy eligibility details based on the selected project type. Final eligibility is subject to tourism department verification.</p>' +
      '<div class="subsidyCard">' +
        '<h5>' + sub.scheme + '</h5>' +
        '<div>Estimated Capital Subsidy (' + fmtPct(sub.capitalSubsidyPct, 0) + ' of capex)</div>' +
        '<div class="subsidyAmount">' + fmtCurrency(subsidyAmount) + '</div>' +
        '<div>Interest Subvention: <strong>' + sub.interestSubvention + '</strong></div>' +
      '</div>' +
      '<h4 style="font-size:14px;margin-bottom:8px;color:var(--forest);">Statutory Compliance Guidelines</h4>' +
      '<ul class="subsidyNotes">' + notes + '</ul>' +
      '<button type="button" class="btnGenerate" style="margin-top:4px;" id="checkPolicyBtn">Check Policy Benefit →</button>'
    );
  }

  /* ---- RISK TAB ---- */
  function riskGaugeSVG(risk) {
    var circumference = 2 * Math.PI * 32;
    var offset = circumference * (1 - risk / 100);
    var color = risk < 30 ? 'var(--risk-low)' : risk <= 60 ? 'var(--risk-med)' : 'var(--risk-high)';
    return (
      '<svg width="80" height="80" viewBox="0 0 80 80">' +
        '<circle cx="40" cy="40" r="32" fill="none" stroke="#edf0ee" stroke-width="8"></circle>' +
        '<circle cx="40" cy="40" r="32" fill="none" stroke="' + color + '" stroke-width="8" ' +
          'stroke-dasharray="' + circumference.toFixed(2) + '" stroke-dashoffset="' + offset.toFixed(2) + '" ' +
          'stroke-linecap="round" transform="rotate(-90 40 40)"></circle>' +
      '</svg>'
    );
  }

  function renderRiskTab() {
    var r = state.results;
    var bandColor = r.riskBand === 'low' ? 'var(--risk-low)' : r.riskBand === 'moderate' ? 'var(--risk-med)' : 'var(--risk-high)';
    var bandBg = r.riskBand === 'low' ? '#e7f4ec' : r.riskBand === 'moderate' ? '#fbf3e1' : '#fbeaea';
    var flagsHtml = r.flags.map(function (f) {
      return '<li><span class="flagDot" style="background:' + bandColor + '"></span><span>' + f + '</span></li>';
    }).join('');

    return (
      '<h4>Risk Rating &amp; Advisory Summary</h4>' +
      '<p class="sectionIntro">A 100-point composite risk score based on return, debt coverage, occupancy, and property specifics.</p>' +
      '<div class="riskLayout">' +
        '<div class="riskGaugeWrap">' +
          '<div style="position:relative;">' + riskGaugeSVG(r.risk) +
            '<div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;">' +
              '<span class="riskScoreNum">' + r.risk + '</span>' +
            '</div>' +
          '</div>' +
          '<span class="riskBand" style="background:' + bandBg + ';color:' + bandColor + '">' + r.riskBand + ' risk</span>' +
        '</div>' +
        '<div>' +
          '<ul class="riskFlags">' + flagsHtml + '</ul>' +
          '<div class="advisoryBox">' + r.advisory + '</div>' +
        '</div>' +
      '</div>'
    );
  }

  /* ============================================================
     8. INITIALIZATION
     ============================================================ */
  function init() {
    renderTypeGrid();
    renderStep2();
    renderStep3();
    renderStep4();
    renderStep5();

    document.getElementById('generateBtn').addEventListener('click', generateResults);
    
    // Bottom routing links
    document.getElementById('checkPolicyLink').addEventListener('click', function (e) {
      e.preventDefault();
      alert('Routing to the Subsidy & Policy calculator...');
    });
    
    document.body.addEventListener('click', function(e) {
      if(e.target && e.target.id === 'checkPolicyBtn') {
        alert('Routing to the Subsidy & Policy calculator...');
      }
    });
  }

  document.addEventListener('DOMContentLoaded', init);
})();
</script>

@endsection
