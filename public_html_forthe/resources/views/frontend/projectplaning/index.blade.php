@extends('frontend.layouts.app')

@section('title', 'Vendor Registration & Hospitality Project Experts')

@section('content')

<!-- Google Fonts & Font Awesome Icons -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

<style>
/* =========================================================
   1. UNIFIED LUXURY TYPOGRAPHY & DESIGN SYSTEM
========================================================= */
:root {
  --font-heading: 'Cormorant Garamond', Georgia, serif;
  --font-body: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;

  --forest-dark: #062319;
  --forest: #0b4d3b;
  --forest-light: #12845a;
  --forest-pale: #eaf3ec;
  --forest-soft: #f2f7f4;
  --gold-dark: #8a5b12;
  --gold: #d4af37;
  --gold-light: #f4d67b;
  --gold-pale: #fcf6ea;
  --gold-border: #e8d7ae;
  --ink: #19221d;
  --ink-soft: #4a5750;
  --ink-faint: #798780;
  --bg-page: #f6f8f7;
  --card-bg: #ffffff;
  --border-light: #e2e8e4;
  --radius-sm: 8px;
  --radius-md: 14px;
  --radius-lg: 20px;
  --transition: all 0.28s cubic-bezier(0.25, 0.8, 0.25, 1);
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
  line-height: 1.55;
  margin: 0;
  padding: 0;
  -webkit-font-smoothing: antialiased;
}

a {
  text-decoration: none;
  color: inherit;
}

.container {
  width: min(1380px, 94%);
  margin: 0 auto;
  position: relative;
  box-sizing: border-box;
}

/* =========================================================
   HERO ROOT & FULL-BLEED LUXURY BANNER
========================================================= */
.expert-hero-root {
  position: relative;
  width: 100%;
  max-width: 100%;
  padding-top: 82px;
  background: #061912;
  overflow: hidden;
  isolation: isolate;
  border-bottom: 1px solid rgba(212, 175, 55, 0.25);
}

.hero-bg {
  position: absolute;
  inset: 0;
  background: linear-gradient(
      105deg,
      rgba(5, 26, 19, 0.95) 0%,
      rgba(6, 38, 28, 0.88) 42%,
      rgba(8, 55, 40, 0.62) 70%,
      rgba(10, 62, 46, 0.25) 100%
    ),
    url("https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=2200&q=80")
      center center/cover no-repeat;
  z-index: -3;
  animation: heroZoom 25s ease-in-out infinite alternate;
}

@keyframes heroZoom {
  from { transform: scale(1); }
  to { transform: scale(1.06); }
}

.hero-glow-1 {
  position: absolute;
  width: 320px;
  height: 320px;
  left: -80px;
  top: 0%;
  background: #008755;
  filter: blur(110px);
  opacity: 0.25;
  border-radius: 50%;
  pointer-events: none;
  z-index: -2;
}

.hero-glow-2 {
  position: absolute;
  width: 280px;
  height: 280px;
  right: -50px;
  bottom: 0%;
  background: #d4a737;
  filter: blur(110px);
  opacity: 0.22;
  border-radius: 50%;
  pointer-events: none;
  z-index: -2;
}

/* =========================================================
   2. STICKY STAGE TIMELINE TABS (BELOW SITE HEADER)
========================================================= */
.sec-nav-wrap {
  position: sticky;
  top: 80px;
  z-index: 990;
  background: rgba(6, 28, 20, 0.95);
  backdrop-filter: blur(14px);
  -webkit-backdrop-filter: blur(14px);
  border-bottom: 1.5px solid rgba(212, 175, 55, 0.35);
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.35);
  padding: 8px 0;
  width: 100%;
}

.sec-nav {
  display: flex;
  gap: 8px;
  overflow-x: auto;
  padding: 2px 0;
  scrollbar-width: none;
  align-items: center;
  scroll-behavior: smooth;
}

.sec-nav::-webkit-scrollbar {
  display: none;
}

.sec-nav-item {
  padding: 7px 16px;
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
}

.sec-nav-item i {
  font-size: 12px;
  color: var(--gold);
  transition: var(--transition);
}

.sec-nav-item:hover {
  background: rgba(212, 175, 55, 0.22);
  color: var(--gold-light);
  border-color: rgba(212, 175, 55, 0.45);
}

.sec-nav-item.active {
  background: linear-gradient(135deg, #d4af37, #f4d67b);
  color: #061912;
  border-color: var(--gold);
  box-shadow: 0 3px 14px rgba(212, 175, 55, 0.45);
}

.sec-nav-item.active i {
  color: #061912;
}

/* =========================================================
   3. HERO CONTENT (BALANCED, COMPACT & LUXURY)
========================================================= */
.expert-hero-content {
  padding: 24px 0 28px 0;
  width: 100%;
}

.expert-hero-wrapper {
  display: grid;
  grid-template-columns: 1.3fr 0.7fr;
  gap: 28px;
  align-items: center;
}

.hero-badge-pill {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 4px 12px;
  background: rgba(20, 74, 48, 0.85);
  border: 1px solid rgba(212, 175, 55, 0.4);
  border-radius: 20px;
  color: #f7e4b2;
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.8px;
  text-transform: uppercase;
  margin-bottom: 8px;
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
.hero-left h1 {
  font-family: var(--font-heading);
  font-size: clamp(1.85rem, 3.2vw, 2.65rem);
  line-height: 1.15;
  font-weight: 700;
  color: #ffffff;
  margin: 0 0 8px 0;
  letter-spacing: -0.015em;
}

.hero-left h1 span {
  color: var(--gold-light);
  font-style: italic;
  display: inline;
}

.hero-gold-line {
  width: 130px;
  height: 3px;
  border-radius: 10px;
  margin: 0 0 12px 0;
  background: linear-gradient(90deg, #c99637, #f7de97, transparent);
}

.hero-left p {
  font-family: var(--font-body);
  font-size: 0.95rem; /* 15px */
  line-height: 1.65;
  color: rgba(255, 255, 255, 0.88);
  margin-bottom: 18px;
  max-width: 620px;
}

.hero-action-buttons {
  display: flex;
  align-items: center;
  gap: 14px;
  flex-wrap: wrap;
  margin-bottom: 20px;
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

/* Trust Stats Strip */
.hero-trust-strip {
  display: flex;
  align-items: center;
  gap: 16px;
  flex-wrap: wrap;
}

.trust-item {
  display: flex;
  align-items: center;
  gap: 8px;
}

.trust-item .num {
  font-family: var(--font-heading);
  font-size: 1.65rem;
  font-weight: 700;
  color: var(--gold-light);
  line-height: 1;
}

.trust-item .label {
  font-family: var(--font-body);
  font-size: 11px;
  color: rgba(255, 255, 255, 0.75);
  line-height: 1.25;
}

.trust-sep {
  width: 1px;
  height: 24px;
  background: rgba(255, 255, 255, 0.18);
}

/* Right Visual Banner */
.hero-right {
  position: relative;
}

.hero-image-wrap {
  position: relative;
  border-radius: var(--radius-md);
  overflow: hidden;
  box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
  border: 1.5px solid rgba(212, 175, 55, 0.35);
  height: 200px;
}

.hero-image-wrap img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  transition: transform 0.6s ease;
}

.hero-image-wrap:hover img {
  transform: scale(1.04);
}

.float-stat-badge {
  position: absolute;
  display: flex;
  align-items: center;
  gap: 7px;
  padding: 6px 12px;
  background: rgba(6, 25, 18, 0.9);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(212, 175, 55, 0.4);
  border-radius: 8px;
  color: #ffffff;
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.4);
}

.float-stat-badge.one {
  top: 10px;
  left: 10px;
}

.float-stat-badge.two {
  bottom: 10px;
  right: 10px;
}

.float-stat-badge .icon {
  width: 26px;
  height: 26px;
  border-radius: 6px;
  background: rgba(212, 175, 55, 0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 11px;
  color: var(--gold-light);
}

.float-stat-badge h4 {
  margin: 0;
  font-family: var(--font-body);
  font-size: 11.5px;
  font-weight: 700;
}

.float-stat-badge p {
  margin: 0;
  font-family: var(--font-body);
  font-size: 10px;
  color: var(--gold-light);
}

/* =========================================================
   4. EXPERT STAGES CONTENT AREA
========================================================= */
.expert-main-section {
  padding: 30px 0 50px;
}

.section-head-center {
  text-align: center;
  margin-bottom: 24px;
}

.section-badge-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: #eef7ef;
  color: var(--forest);
  padding: 5px 16px;
  border-radius: 30px;
  font-family: var(--font-body);
  font-size: 11.5px;
  font-weight: 700;
  letter-spacing: 0.8px;
  text-transform: uppercase;
  margin-bottom: 8px;
}

.section-head-center h2 {
  font-family: var(--font-heading);
  font-size: clamp(1.65rem, 2.4vw, 2.15rem);
  font-weight: 700;
  margin: 4px 0 6px;
  color: #1a2a22;
  letter-spacing: -0.01em;
}

.section-head-center h2 span {
  color: var(--forest);
}

.section-head-center p {
  max-width: 720px;
  margin: 0 auto;
  font-family: var(--font-body);
  color: var(--ink-soft);
  line-height: 1.6;
  font-size: 13.5px;
}

/* Panels */
.stage-panel {
  display: none;
  animation: fadeUp 0.35s ease forwards;
}

.stage-panel.active {
  display: block;
}

@keyframes fadeUp {
  from {
    opacity: 0;
    transform: translateY(16px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* =========================================================
   5. EXPERT ACCORDION CARDS
========================================================= */
.expert-card {
  background: #ffffff;
  border-radius: var(--radius-md);
  border: 1px solid var(--border-light);
  overflow: hidden;
  margin-bottom: 14px;
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
  transition: var(--transition);
}

.expert-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(11, 77, 59, 0.08);
  border-color: #c4d7cd;
}

.expert-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 18px 22px;
  cursor: pointer;
  background: #ffffff;
  transition: background 0.2s ease;
}

.expert-header:hover {
  background: #fafdfb;
}

.expert-header h3 {
  font-family: var(--font-heading);
  font-size: 1.35rem;
  color: #1b2631;
  margin: 0 0 3px;
  font-weight: 700;
  letter-spacing: -0.01em;
}

.expert-header p {
  font-family: var(--font-body);
  color: #64748b;
  font-size: 13px;
  margin: 0;
  line-height: 1.5;
}

.plus-btn {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  display: flex;
  justify-content: center;
  align-items: center;
  background: var(--forest);
  color: #ffffff;
  font-size: 22px;
  flex-shrink: 0;
  transition: transform 0.3s ease;
}

.expert-card.active .plus-btn {
  transform: rotate(180deg);
  background: var(--forest-dark);
}

.expert-content {
  max-height: 0;
  overflow: hidden;
  transition: max-height 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
}

.expert-content-inner {
  padding: 0 22px 22px;
  border-top: 1px solid #f1f5f2;
  padding-top: 16px;
}

/* 4-Box Grid inside Expert Card */
.expert-info-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 12px;
  margin-bottom: 16px;
}

.expert-info-box {
  background: #f8faf9;
  border: 1px solid #e5ece8;
  border-radius: 10px;
  padding: 14px 16px;
}

.expert-label {
  display: block;
  font-family: var(--font-body);
  font-size: 10.5px;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  font-weight: 800;
  color: var(--gold-dark);
  margin-bottom: 5px;
}

.expert-info-box p {
  margin: 0;
  font-family: var(--font-body);
  line-height: 1.55;
  color: var(--ink);
  font-size: 13px;
}

/* Bullet Checklist inside cards (like Before Land) */
.expert-checklist {
  margin: 0 0 16px;
  padding: 0;
  list-style: none;
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 8px;
}

.expert-checklist li {
  position: relative;
  padding: 9px 12px 9px 36px;
  background: #f8faf9;
  border: 1px solid #e5ece8;
  border-radius: 8px;
  font-family: var(--font-body);
  font-size: 13px;
  color: var(--ink);
  font-weight: 600;
}

.expert-checklist li::before {
  content: "✓";
  position: absolute;
  left: 12px;
  top: 9px;
  width: 18px;
  height: 18px;
  border-radius: 50%;
  background: var(--forest);
  color: #ffffff;
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 11px;
  font-weight: 800;
}

.expert-cta-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  padding: 10px 22px;
  background: var(--forest);
  color: #ffffff;
  border-radius: 8px;
  text-decoration: none;
  font-family: var(--font-body);
  font-weight: 700;
  font-size: 13px;
  transition: var(--transition);
}

.expert-cta-btn:hover {
  background: var(--forest-dark);
  transform: translateY(-1px);
  color: #ffffff;
}

/* How Introductions Work Note Box */
.expert-note {
  margin-top: 24px;
  padding: 18px 22px;
  background: var(--gold-pale);
  border: 1px solid var(--gold-border);
  border-radius: var(--radius-md);
}

.expert-note h4 {
  margin: 0 0 8px;
  font-family: var(--font-heading);
  font-size: 1.25rem;
  color: var(--gold-dark);
  font-weight: 700;
  display: flex;
  align-items: center;
  gap: 6px;
}

.expert-note p {
  font-family: var(--font-body);
  color: var(--ink-soft);
  line-height: 1.6;
  font-size: 12.5px;
  margin: 0;
}

/* =========================================================
   6. VENDORS DIRECTORY (PANEL 9)
========================================================= */
#vendors-list {
  max-width: 1440px;
  margin: 0 auto;
}

.vl-filter-bar {
  display: flex;
  justify-content: center;
  align-items: center;
  margin: 0 auto 30px;
  width: 100%;
  max-width: 580px;
}

.vl-search-box {
  width: 100%;
  display: flex;
  align-items: center;
  background: #ffffff;
  border: 1.5px solid #dce4dc;
  border-radius: 50px;
  padding: 6px 20px;
  gap: 10px;
  box-shadow: 0 4px 18px rgba(16, 63, 53, 0.06);
  transition: var(--transition);
}

.vl-search-box:focus-within {
  border-color: var(--forest);
  box-shadow: 0 6px 22px rgba(16, 63, 53, 0.12);
}

.vl-search-box i {
  color: var(--forest);
  font-size: 14px;
}

.vl-search-box input {
  border: none;
  outline: none;
  flex: 1;
  padding: 8px 0;
  font-family: var(--font-body);
  font-size: 13.5px;
  background: transparent;
  color: var(--ink);
  font-weight: 500;
}

.vl-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
  gap: 22px;
}

.vl-luxury-card {
  background: #fbf9f4;
  border-radius: 20px;
  border: 1px solid #ebd9c0;
  box-shadow: 0 8px 24px rgba(29, 52, 44, 0.06);
  overflow: hidden;
  display: flex;
  flex-direction: column;
  transition: var(--transition);
}

.vl-luxury-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 16px 36px rgba(16, 63, 53, 0.12);
  border-color: #d8c3a3;
}

.vl-card-hero {
  position: relative;
  height: 140px;
  background: #0d3b2f;
  background-image: repeating-linear-gradient(135deg, rgba(255, 255, 255, 0.035) 0, rgba(255, 255, 255, 0.035) 1px, transparent 0, transparent 11px);
  padding: 16px 20px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.vl-hero-top {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
}

.vl-hero-tag {
  color: #cb9e57;
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 800;
  letter-spacing: 1.5px;
  text-transform: uppercase;
}

.vl-hero-center-icon {
  display: flex;
  justify-content: center;
  align-items: center;
}

.vl-hero-center-icon svg {
  width: 48px;
  height: 36px;
  stroke: #d4b26f;
  fill: none;
  stroke-width: 2.2;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.vl-card-body {
  padding: 20px 22px 18px;
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  background: #fbf9f4;
}

.vl-sub-category {
  font-family: var(--font-body);
  font-size: 10.5px;
  font-weight: 800;
  letter-spacing: 1.2px;
  color: #b37a34;
  text-transform: uppercase;
  margin-bottom: 6px;
}

.vl-title {
  font-family: var(--font-heading);
  font-size: 1.35rem;
  font-weight: 700;
  color: #142e25;
  line-height: 1.2;
  margin-bottom: 4px;
  letter-spacing: -0.01em;
}

.vl-desc-line {
  font-family: var(--font-body);
  font-size: 13px;
  color: #5d6c64;
  font-weight: 400;
  margin-bottom: 14px;
}

.vl-pills-row {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
  margin-bottom: 16px;
}

.vl-pill {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 4px 10px;
  border-radius: 20px;
  font-family: var(--font-body);
  font-size: 11.5px;
  font-weight: 600;
}

.vl-pill.excellent-dark {
  background: #1c5f4b;
  color: #ffffff;
  font-weight: 700;
}

.vl-pill.docs-mint {
  background: #e2ede8;
  color: #175442;
  font-weight: 600;
}

.vl-pill.tan {
  background: #ede4d6;
  color: #2d3832;
  font-weight: 600;
}

.vl-price-row {
  font-family: var(--font-body);
  font-size: 13px;
  color: #4b5851;
  margin-bottom: 12px;
}

.vl-price-row strong {
  font-size: 14px;
  font-weight: 800;
  color: #132b23;
}

.vl-divider {
  border-top: 1px solid #e7ddcf;
  margin-bottom: 12px;
}

.vl-card-footer {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
}

.vl-footer-category {
  font-family: var(--font-body);
  font-size: 12.5px;
  font-weight: 600;
  color: #5d6c64;
}

.vl-enquire-btn {
  border: 1.5px solid #132b23;
  background: transparent;
  color: #132b23;
  padding: 7px 18px;
  border-radius: 24px;
  font-family: var(--font-body);
  font-weight: 700;
  font-size: 12.5px;
  cursor: pointer;
  transition: all 0.2s ease;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  white-space: nowrap;
}

.vl-enquire-btn:hover {
  background: #132b23;
  color: #ffffff;
}

.vl-no-vendors {
  text-align: center;
  padding: 50px 20px;
  font-family: var(--font-body);
  color: #94a3b8;
}

.vl-no-vendors i {
  font-size: 44px;
  margin-bottom: 10px;
  color: #cbd5e1;
}

/* =========================================================
   7. LUXURY VENDOR DETAILS MODAL
========================================================= */
.vl-modal-backdrop {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(8, 26, 20, 0.75);
  backdrop-filter: blur(8px);
  z-index: 99999;
  align-items: center;
  justify-content: center;
  padding: 20px;
  overflow-y: auto;
}

.vl-modal-backdrop.is-active {
  display: flex;
  animation: vlFadeIn 0.25s ease;
}

@keyframes vlFadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

.vl-modal-card {
  background: #fffdfa;
  width: 100%;
  max-width: 650px;
  border-radius: 20px;
  border: 1px solid #ebd9c0;
  box-shadow: 0 25px 60px rgba(0, 0, 0, 0.35);
  overflow: hidden;
  position: relative;
  animation: vlSlideUp 0.3s ease;
  max-height: 90vh;
  display: flex;
  flex-direction: column;
}

@keyframes vlSlideUp {
  from { transform: translateY(20px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}

.vl-modal-header {
  background: linear-gradient(135deg, #103f35 0%, #082620 100%);
  padding: 20px 24px;
  color: #ffffff;
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  border-bottom: 2.5px solid var(--gold);
}

.vl-modal-header h3 {
  font-family: var(--font-heading);
  font-size: 1.5rem;
  font-weight: 700;
  color: #ffffff;
  margin: 0 0 2px;
  line-height: 1.2;
}

.vl-modal-header .vl-modal-sub {
  color: var(--gold-light);
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 1.2px;
  text-transform: uppercase;
}

.vl-modal-close-btn {
  background: rgba(255, 255, 255, 0.12);
  border: none;
  color: #ffffff;
  width: 34px;
  height: 34px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  cursor: pointer;
  transition: all 0.2s ease;
  flex-shrink: 0;
}

.vl-modal-close-btn:hover {
  background: rgba(255, 255, 255, 0.25);
  transform: rotate(90deg);
}

.vl-modal-body {
  padding: 22px 24px;
  overflow-y: auto;
  color: #1a2a22;
}

.vl-detail-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 12px;
  margin-bottom: 18px;
}

.vl-detail-item {
  background: #f8f5ee;
  border: 1px solid #ebd9c0;
  border-radius: 10px;
  padding: 10px 14px;
}

.vl-detail-item .label {
  font-family: var(--font-body);
  font-size: 10px;
  font-weight: 800;
  letter-spacing: 0.8px;
  text-transform: uppercase;
  color: #8a6a3b;
  margin-bottom: 3px;
  display: block;
}

.vl-detail-item .value {
  font-family: var(--font-body);
  font-size: 13.5px;
  font-weight: 700;
  color: #103f35;
  line-height: 1.3;
}

.vl-modal-section-title {
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 800;
  letter-spacing: 1.2px;
  text-transform: uppercase;
  color: #103f35;
  margin: 16px 0 10px;
  padding-bottom: 5px;
  border-bottom: 1px solid #e7dfd2;
}

.vl-ref-box {
  background: #fbf9f4;
  border: 1px solid #e7ddcf;
  border-radius: 8px;
  padding: 10px 14px;
  margin-bottom: 8px;
  font-family: var(--font-body);
  font-size: 12.5px;
  color: #3f4e46;
  display: flex;
  align-items: flex-start;
  gap: 8px;
}

.vl-ref-box i {
  color: #103f35;
  margin-top: 3px;
}

.vl-modal-footer {
  padding: 16px 24px;
  background: #f4f0e6;
  border-top: 1px solid #ebd9c0;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
}

.vl-btn-connect {
  background: #103f35;
  color: #ffffff;
  font-family: var(--font-body);
  font-weight: 700;
  font-size: 13px;
  letter-spacing: 0.4px;
  padding: 10px 24px;
  border-radius: 30px;
  border: none;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  text-decoration: none;
  transition: all 0.2s ease;
}

.vl-btn-connect:hover {
  background: #082620;
  color: #ffffff;
  box-shadow: 0 4px 14px rgba(16, 63, 53, 0.3);
}

/* =========================================================
   RESPONSIVE STYLING
========================================================= */
@media (max-width: 1024px) {
  .expert-hero-root {
    padding-top: 80px;
  }
  .sec-nav-wrap {
    top: 75px;
  }
  .expert-hero-wrapper {
    grid-template-columns: 1fr;
    text-align: center;
  }
  .hero-badge-pill, .hero-gold-line, .hero-action-buttons, .hero-trust-strip {
    justify-content: center;
    margin-left: auto;
    margin-right: auto;
  }
  .hero-left p {
    margin-left: auto;
    margin-right: auto;
  }
  .expert-info-grid {
    grid-template-columns: 1fr;
  }
  .expert-checklist {
    grid-template-columns: 1fr;
  }
  .vl-grid {
    grid-template-columns: 1fr;
  }
  .float-stat-badge.one { left: 10px; top: 10px; }
  .float-stat-badge.two { right: 10px; bottom: 10px; }
}

@media (max-width: 768px) {
  .expert-hero-root {
    padding-top: 82px;
  }
  .sec-nav-wrap {
    top: 80px;
  }
  .hero-left h1 {
    font-size: 1.75rem !important;
  }
  .hero-left p {
    font-size: 0.9rem !important;
  }
  .vl-detail-grid {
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
}
</style>

<!-- =========================================================
     1. HERO ROOT: FULL-BLEED BANNER EXTENDING ALL THE WAY TO HEADER
========================================================= -->
<div class="expert-hero-root">
  <div class="hero-bg"></div>
  <div class="hero-glow-1"></div>
  <div class="hero-glow-2"></div>

  <!-- HERO BANNER CONTENT (BALANCED, ATTRACTIVE & LUXURY) -->
  <section class="expert-hero-content" id="expertHeroBanner">
    <div class="container">
      <div class="expert-hero-wrapper">
        
        <!-- Left Content -->
        <div class="hero-left">
          <div class="hero-badge-pill">
            <span class="badge-pulse-dot"></span>
            Hospitality Project Planning &amp; Development
          </div>

          <h1>
            Plan Hospitality Projects
            <br>
            With <span>Confidence.</span>
          </h1>

          <div class="hero-gold-line"></div>

          <p>
            From concept to completion, we help you plan, develop, and launch successful hospitality projects with pre-vetted domain specialists.
          </p>

          <div class="hero-action-buttons">
            <a href="#expertStagesSection" class="btn-hero-primary" onclick="switchExpertStage('beforeland')">
              Start Your Project <i class="fa-solid fa-arrow-right"></i>
            </a>
            <a href="#vendors-list" class="btn-hero-outline" onclick="switchExpertStage('vendors-list')">
              <i class="fa-solid fa-store"></i> Browse Vendors List
            </a>
          </div>

          <!-- Trust Counters -->
          <div class="hero-trust-strip">
            <div class="trust-item">
              <span class="num">500+</span>
              <span class="label">Projects<br>Advised</span>
            </div>
            <div class="trust-sep"></div>
            <div class="trust-item">
              <span class="num">100%</span>
              <span class="label">Pre-Vetted<br>Experts</span>
            </div>
            <div class="trust-sep"></div>
            <div class="trust-item">
              <span class="num">8 Stages</span>
              <span class="label">End-to-End<br>Execution</span>
            </div>
          </div>
        </div>

        <!-- Right Visual Banner Card -->
        <div class="hero-right">
          <div class="hero-image-wrap">
            <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80" alt="Hospitality Project Advisory">
            
            <div class="float-stat-badge one">
              <div class="icon"><i class="fa-solid fa-shield-halved"></i></div>
              <div>
                <h4>Verified Experts</h4>
                <p>Owner-Side Protection</p>
              </div>
            </div>

            <div class="float-stat-badge two">
              <div class="icon"><i class="fa-solid fa-award"></i></div>
              <div>
                <h4>Zero Commissions</h4>
                <p>Curated Introductions</p>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

</div> <!-- End .expert-hero-root -->

<!-- =========================================================
     2. STICKY STAGE TIMELINE TABS (LOCATED JUST BELOW HERO BANNER)
========================================================= -->
<div class="sec-nav-wrap">
  <div class="container">
    <div class="sec-nav" id="secNav">
      <div class="sec-nav-item active" data-tab="beforeland"><i class="fa-solid fa-map-location-dot"></i> Before Land</div>
      <div class="sec-nav-item" data-tab="feasibility"><i class="fa-solid fa-chart-line"></i> Feasibility</div>
      <div class="sec-nav-item" data-tab="design"><i class="fa-solid fa-compass-drafting"></i> Design</div>
      <div class="sec-nav-item" data-tab="approvals"><i class="fa-solid fa-stamp"></i> Approvals</div>
      <div class="sec-nav-item" data-tab="construction"><i class="fa-solid fa-trowel-bricks"></i> Construction</div>
      <div class="sec-nav-item" data-tab="procurement"><i class="fa-solid fa-boxes-packing"></i> Procurement</div>
      <div class="sec-nav-item" data-tab="preopening"><i class="fa-solid fa-door-open"></i> Pre Opening</div>
      <div class="sec-nav-item" data-tab="operations"><i class="fa-solid fa-chart-pie"></i> Operations (100 Days)</div>
      <div class="sec-nav-item" data-tab="vendors-list"><i class="fa-solid fa-address-book"></i> Vendors Directory</div>
    </div>
  </div>
</div>

<!-- =========================================================
     3. STAGES & PANELS CONTENT CONTAINER
========================================================= -->
<section id="expertStagesSection" class="expert-main-section">
  <div class="container">

    <!-- Section Intro Heading -->
    <div class="section-head-center">
      <span class="section-badge-pill">
        <i class="fa-solid fa-user-tie"></i> Hospitality Project Specialists
      </span>
      <h2>Connect With The <span>Right Specialists</span></h2>
      <p>
        Find the right specialist for each stage of your hotel project. Select your project milestone above to discover vetted consultants who can guide you forward.
      </p>
    </div>

    <!-- ================================================= -->
    <!-- STAGE 1: BEFORE LAND -->
    <!-- ================================================= -->
    <div class="stage-panel active" id="beforeland">
      
      <!-- Card 1 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>Land Due Diligence Expert</h3>
            <p>Verify title, zoning, ESZ regulations, and legal restrictions before capital commitment.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <ul class="expert-checklist">
              <li>Land Title Verification</li>
              <li>Road Access &amp; ROW Check</li>
              <li>Tourism Zone Review</li>
              <li>Government Restrictions</li>
              <li>Ownership Validation</li>
              <li>Land Conversion (NA Order)</li>
              <li>ESZ &amp; Forest Boundary Check</li>
              <li>30-Yr Revenue Record Check</li>
            </ul>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>Legal Advisor</h3>
            <p>Property documentation, title searches, ATS agreements, and statutory legal opinion.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <ul class="expert-checklist">
              <li>Agreement Drafting (MOU/ATS)</li>
              <li>Legal Title Search Report</li>
              <li>Risk &amp; Encumbrance Assessment</li>
              <li>Litigation Due Diligence</li>
              <li>Sale Deed &amp; Lease Review</li>
              <li>Stamp Duty &amp; Registration Advice</li>
            </ul>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>Hotel Project Consultant</h3>
            <p>Evaluate the hospitality micro-market opportunity and guest demand before purchasing land.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <ul class="expert-checklist">
              <li>Hotel Concept Definition</li>
              <li>Micro-Market Demand Study</li>
              <li>ADR &amp; RevPAR Analysis</li>
              <li>Occupancy Forecasting</li>
              <li>10-Year Revenue Projections</li>
              <li>Capital Allocation Strategy</li>
            </ul>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <!-- How Introductions Work Note -->
      <div class="expert-note">
        <h4><i class="fa-solid fa-circle-info"></i> How Introductions Work</h4>
        <p>
          For The Hotelier curates independent, conflict-free introductions based on verified hospitality track records and project readiness. When you request an introduction, our advisory team reviews your milestone requirements and connects you directly with the right specialist. Final engagement decisions always rest on your independent review of scope, quotations, and contracts.
        </p>
      </div>
    </div>

    <!-- ================================================= -->
    <!-- STAGE 2: FEASIBILITY -->
    <!-- ================================================= -->
    <div class="stage-panel" id="feasibility">
      
      <!-- Card 1 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>Feasibility Consultant</h3>
            <p>Land looks viable; test the numbers rigorously with financial modeling and IRR analysis.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <div class="expert-info-grid">
              <div class="expert-info-box">
                <span class="expert-label">Key Deliverables</span>
                <p>Comprehensive Feasibility Study with clear <strong>Proceed / Pivot / Stop</strong> recommendation and 10-yr cash flows.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Questions To Ask</span>
                <p>Will you conduct on-ground primary comp-set research, or rely strictly on secondary desk research?</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Red Flags to Watch For</span>
                <p>Financial models built to justify pre-conceived optimism rather than to stress-test real risks.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">When To Hire</span>
                <p>Engage once land title is verified and broad room inventory scale is conceptualized.</p>
              </div>
            </div>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>Market Research Consultant</h3>
            <p>Ground-truth guest demand, seasonality cycles, and ADR/Occupancy benchmarking from real comps.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <div class="expert-info-grid">
              <div class="expert-info-box">
                <span class="expert-label">Key Deliverables</span>
                <p>Catchment Demand Study + Competitive Set Mapping with ADR &amp; RevPAR distribution.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Questions To Ask</span>
                <p>Can you share anonymized sample reports for similar hospitality projects delivered in the past 24 months?</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Red Flags to Watch For</span>
                <p>Uses unverified broker estimates rather than audited STR/PMS comp-set data.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">When To Hire</span>
                <p>Hire after land boundaries are confirmed to evaluate optimal room mix and F&amp;B positioning.</p>
              </div>
            </div>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>QS / Cost Consultant (Capex Budgeting)</h3>
            <p>Realistic civil, MEP, and interior capex range to plug into the financial feasibility model.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <div class="expert-info-grid">
              <div class="expert-info-box">
                <span class="expert-label">Key Deliverables</span>
                <p>Itemized Indicative Capex Estimate by cost head (Civil, MEP, Interiors, Kitchen, FF&amp;E).</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Questions To Ask</span>
                <p>What are your per-key capex benchmarks across 3-star, 4-star, and luxury boutique resorts?</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Red Flags to Watch For</span>
                <p>Applies generic commercial building sq.ft rates to hospitality projects.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">When To Hire</span>
                <p>Hire once the feasibility direction is clear and project scope is ready to be budgeted.</p>
              </div>
            </div>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <div class="expert-note">
        <h4><i class="fa-solid fa-circle-info"></i> How Introductions Work</h4>
        <p>
          For The Hotelier curates independent, conflict-free introductions based on verified hospitality track records and project readiness. When you request an introduction, our advisory team reviews your milestone requirements and connects you directly with the right specialist. Final engagement decisions always rest on your independent review of scope, quotations, and contracts.
        </p>
      </div>
    </div>

    <!-- ================================================= -->
    <!-- STAGE 3: DESIGN -->
    <!-- ================================================= -->
    <div class="stage-panel" id="design">
      
      <!-- Card 1 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>Hospitality Architect</h3>
            <p>Feasibility is approved; translate concepts into operationally sound master plans and GFC drawings.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <div class="expert-info-grid">
              <div class="expert-info-box">
                <span class="expert-label">Key Deliverables</span>
                <p>Concept Master Plan → Schematic Layouts → Sanction Drawings → Good For Construction (GFC) Sets.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Questions To Ask</span>
                <p>Can we visit two completed, operational hospitality properties delivered by your team?</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Red Flags to Watch For</span>
                <p>Portfolio consists entirely of residential apartments and commercial towers without hotel BOH experience.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">When To Hire</span>
                <p>Engage once project vision, room keys, and capex budget are firmly locked.</p>
              </div>
            </div>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>Hospitality Interior Designer</h3>
            <p>Guest room acoustics, public lobby aesthetics, and detailed FF&amp;E (Furniture, Fixtures &amp; Equipment) specifications.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <div class="expert-info-grid">
              <div class="expert-info-box">
                <span class="expert-label">Key Deliverables</span>
                <p>Mock-up Room Specifications + FF&amp;E (Furniture, Fixtures &amp; Equipment) Schedule + Millwork / Lighting Details.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Questions To Ask</span>
                <p>Is this a pure fee-only advisory engagement, or do you receive commissions or referral fees from suppliers and contractors?</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Red Flags to Watch For</span>
                <p>Approves finishes based solely on 3D renders without building a physical on-site mock-up room.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">When To Hire</span>
                <p>Hire after architectural concept approval and room sizing layouts are finalized.</p>
              </div>
            </div>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>MEP (Mechanical, Electrical, Plumbing) Consultant</h3>
            <p>Size HVAC, electrical loads, plumbing, STP/WTP, and firefighting for peak hospitality occupancy.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <div class="expert-info-grid">
              <div class="expert-info-box">
                <span class="expert-label">Key Deliverables</span>
                <p>MEP Services Integration Drawings + Connected Load Calculations + Plant Room Layouts.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Questions To Ask</span>
                <p>How do you size acoustic isolation for chillers, generators, and pump rooms near guest rooms?</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Red Flags to Watch For</span>
                <p>Treats MEP as a generic civil add-on without understanding hotel kitchen and banquet peak demands.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">When To Hire</span>
                <p>Engage alongside the architect once spatial floor plans are frozen.</p>
              </div>
            </div>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>Commercial Kitchen Consultant</h3>
            <p>Design commercial kitchens, exhaust hoods, walk-in cold rooms, and heavy equipment layouts.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <div class="expert-info-grid">
              <div class="expert-info-box">
                <span class="expert-label">Key Deliverables</span>
                <p>Kitchen Flow Layout + Exhaust &amp; Fresh Air Calculation + Exhaust Hood &amp; Equipment Schedule.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Questions To Ask</span>
                <p>Are you 100% OEM-neutral with no vendor commission partnerships?</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Red Flags to Watch For</span>
                <p>Consultant is affiliated with a single equipment brand or fabricator.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">When To Hire</span>
                <p>Hire before kitchen service ducting and drainage lines are cast in structural slabs.</p>
              </div>
            </div>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <div class="expert-note">
        <h4><i class="fa-solid fa-circle-info"></i> How Introductions Work</h4>
        <p>
          For The Hotelier curates independent, conflict-free introductions based on verified hospitality track records and project readiness. When you request an introduction, our advisory team reviews your milestone requirements and connects you directly with the right specialist. Final engagement decisions always rest on your independent review of scope, quotations, and contracts.
        </p>
      </div>
    </div>

    <!-- ================================================= -->
    <!-- STAGE 4: APPROVALS -->
    <!-- ================================================= -->
    <div class="stage-panel" id="approvals">
      
      <!-- Card 1 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>Approval &amp; Licensing Consultant</h3>
            <p>Map and sequence every statutory clearance, DTCP sanction, and municipal permit across departments.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <div class="expert-info-grid">
              <div class="expert-info-box">
                <span class="expert-label">Key Deliverables</span>
                <p>State-Specific Statutory Approval Matrix + Time-Sequenced Application Tracker.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Questions To Ask</span>
                <p>Which hospitality building plans have you successfully cleared in this specific municipal zone recently?</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Red Flags to Watch For</span>
                <p>Provides no written timeline commitments or stage-wise statutory document tracker.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">When To Hire</span>
                <p>Engage before submitting any formal architectural drawing sets to statutory authorities.</p>
              </div>
            </div>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>Fire Safety Consultant</h3>
            <p>Provisional Fire NOC, hydrant/sprinkler layouts, smoke evacuation, and NBC compliance.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <div class="expert-info-grid">
              <div class="expert-info-box">
                <span class="expert-label">Key Deliverables</span>
                <p>Fire NOC Sanction Drawings + Hydraulic Calculations + Evacuation Signage Plan.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Questions To Ask</span>
                <p>Are you empanelled with the State Fire and Rescue Services department?</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Red Flags to Watch For</span>
                <p>Treats fire NOC as paperwork post-construction rather than coordinating egress staircases in architectural design.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">When To Hire</span>
                <p>Hire before finalizing architectural stairwell widths, setback corridors, and refuge areas.</p>
              </div>
            </div>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>Pollution &amp; Environment Clearance (EC) Consultant</h3>
            <p>Consent to Establish (CTE), Consent to Operate (CTO), STP parameters, and Eco-Sensitive Zone clearance.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <div class="expert-info-grid">
              <div class="expert-info-box">
                <span class="expert-label">Key Deliverables</span>
                <p>CTE/CTO Compliance File + STP Design Validation + Environment Management Plan (EMP).</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Questions To Ask</span>
                <p>Do you have experience securing ESZ/SEIAA clearances for resorts located near sanctuary buffers?</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Red Flags to Watch For</span>
                <p>Underestimates State Pollution Control Board and Environmental Appraisal Committee timelines.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">When To Hire</span>
                <p>Engage early if built-up area exceeds 20,000 sq.m or property is located near coastal/forest zones.</p>
              </div>
            </div>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <div class="expert-note">
        <h4><i class="fa-solid fa-circle-info"></i> How Introductions Work</h4>
        <p>
          For The Hotelier curates independent, conflict-free introductions based on verified hospitality track records and project readiness. When you request an introduction, our advisory team reviews your milestone requirements and connects you directly with the right specialist. Final engagement decisions always rest on your independent review of scope, quotations, and contracts.
        </p>
      </div>
    </div>

    <!-- ================================================= -->
    <!-- STAGE 5: CONSTRUCTION -->
    <!-- ================================================= -->
    <div class="stage-panel" id="construction">
      
      <!-- Card 1 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>Project Management Consultant (PMC / Owner Representative)</h3>
            <p>GFC drawings are ready; manage contractor execution, milestone verification, cost control, and quality audits.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <div class="expert-info-grid">
              <div class="expert-info-box">
                <span class="expert-label">Key Deliverables</span>
                <p>Master Construction Schedule (Primavera/MS Project) + Weekly Progress Reports (WPR) + Snag Lists.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Questions To Ask</span>
                <p>Are you completely independent of the civil and MEP contractors on site?</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Red Flags to Watch For</span>
                <p>Acts merely as an administrative mailbox without on-site quality testing and independent milestone checks.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">When To Hire</span>
                <p>Engage before awarding contractor tenders to supervise contractor mobilization.</p>
              </div>
            </div>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>QS / Cost Consultant (Tendering &amp; Billing)</h3>
            <p>Tight, itemized BOQs to prevent contractor claim disputes and verify running account bills.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <div class="expert-info-grid">
              <div class="expert-info-box">
                <span class="expert-label">Key Deliverables</span>
                <p>Tender BOQ + Rate Analysis + Monthly Contractor Bill Verification Certificates.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Questions To Ask</span>
                <p>How do you verify on-site material rebar weight, cement batches, and wastage tolerances?</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Red Flags to Watch For</span>
                <p>Leaves ambiguous "as per design" lump-sum items in contractor tender documents.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">When To Hire</span>
                <p>Hire alongside the architect during GFC drawing preparation.</p>
              </div>
            </div>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>General Contractor (Civil, Structural &amp; Finishes)</h3>
            <p>Execute structural RCC framing, masonry, waterproofing, flooring, and finishing to hospitality tolerances.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <div class="expert-info-grid">
              <div class="expert-info-box">
                <span class="expert-label">Key Deliverables</span>
                <p>Signed Contract + Defect Liability Period (DLP) Terms + Bank Guarantee / Retention Clauses.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Questions To Ask</span>
                <p>Who is the assigned Resident Site Engineer, and what are their past hotel construction credentials?</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Red Flags to Watch For</span>
                <p>Submits an artificially low bid intending to extract profit via high extra-item variation claims.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">When To Hire</span>
                <p>Hire only after a comprehensive, frozen BOQ and architectural GFC set are completed.</p>
              </div>
            </div>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <div class="expert-note">
        <h4><i class="fa-solid fa-circle-info"></i> How Introductions Work</h4>
        <p>
          For The Hotelier curates independent, conflict-free introductions based on verified hospitality track records and project readiness. When you request an introduction, our advisory team reviews your milestone requirements and connects you directly with the right specialist. Final engagement decisions always rest on your independent review of scope, quotations, and contracts.
        </p>
      </div>
    </div>

    <!-- ================================================= -->
    <!-- STAGE 6: PROCUREMENT -->
    <!-- ================================================= -->
    <div class="stage-panel" id="procurement">
      
      <!-- Card 1 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>Hospitality Procurement Consultant</h3>
            <p>Vendor shortlisting, physical mock-up sampling, factory inspections, PO management, and delivery staging.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <div class="expert-info-grid">
              <div class="expert-info-box">
                <span class="expert-label">Key Deliverables</span>
                <p>Procurement Schedule + Approved Material Sample Board + Vendor Comparison Matrix.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Questions To Ask</span>
                <p>Do you operate as an owner-paid fee consultant without accepting supplier commissions or referral markups?</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Red Flags to Watch For</span>
                <p>Pushes specific preferred suppliers without transparent competitive quote evaluations.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">When To Hire</span>
                <p>Engage roughly 6–9 months prior to targeted commercial opening.</p>
              </div>
            </div>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>FF&amp;E Specialist (Furniture, Fixtures &amp; Equipment)</h3>
            <p>Supply contract-grade case goods, upholstery fabrics, mattresses, lighting fixtures, and custom millwork.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <div class="expert-info-grid">
              <div class="expert-info-box">
                <span class="expert-label">Key Deliverables</span>
                <p>Physical Material Swatches + Commercial Wear Warranty + Fire-Retardant Fabric Test Certificates.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Questions To Ask</span>
                <p>Do you guarantee commercial hotel-grade rub counts (Martindale test &gt;30,000 cycles)?</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Red Flags to Watch For</span>
                <p>Offers residential furniture prone to early wear and tear under commercial hotel cleaning.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">When To Hire</span>
                <p>Order after physical mock-up room inspection and dimensions are verified on site.</p>
              </div>
            </div>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>OS&amp;E Specialist (Operating Supplies &amp; Equipment)</h3>
            <p>Bed &amp; bath linen, crockery, cutlery, glassware, housekeeping equipment, and staff uniforms at correct par levels.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <div class="expert-info-grid">
              <div class="expert-info-box">
                <span class="expert-label">Key Deliverables</span>
                <p>Par-Stock Supply Schedule (3.0 Par Linen, 2.5 Par Chinaware) + Factory 50-Wash Test Reports.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Questions To Ask</span>
                <p>What is the exact yarn GSM, thread count, and chip-resistance warranty for dining chinaware?</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Red Flags to Watch For</span>
                <p>Quotes for inadequate inventory par levels to show an artificially low budget.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">When To Hire</span>
                <p>Order 90–120 days before targeted soft opening to allow production and laundry testing.</p>
              </div>
            </div>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <div class="expert-note">
        <h4><i class="fa-solid fa-circle-info"></i> How Introductions Work</h4>
        <p>
          For The Hotelier curates independent, conflict-free introductions based on verified hospitality track records and project readiness. When you request an introduction, our advisory team reviews your milestone requirements and connects you directly with the right specialist. Final engagement decisions always rest on your independent review of scope, quotations, and contracts.
        </p>
      </div>
    </div>

    <!-- ================================================= -->
    <!-- STAGE 7: PRE OPENING -->
    <!-- ================================================= -->
    <div class="stage-panel" id="preopening">
      
      <!-- Card 1 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>Pre-Opening Consultant &amp; GM Advisory</h3>
            <p>120-day pre-opening critical path, department SOPs, staff recruitment, trial runs, and soft launch sequencing.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <div class="expert-info-grid">
              <div class="expert-info-box">
                <span class="expert-label">Key Deliverables</span>
                <p>120-Day Pre-Opening Critical Path + Departmental Standard Operating Procedures (SOPs).</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Questions To Ask</span>
                <p>Will your advisory team be physically present on site during mock service drills and soft opening?</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Red Flags to Watch For</span>
                <p>Brought on board just 30 days before opening with no time for thorough staff training.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">When To Hire</span>
                <p>Engage 120–180 days prior to target opening to establish operating infrastructure.</p>
              </div>
            </div>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>Revenue Management &amp; Distribution Specialist</h3>
            <p>Dynamic rate grid, season tiering, OTA contracting, PMS/Channel Manager integration, and rate parity setup.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <div class="expert-info-grid">
              <div class="expert-info-box">
                <span class="expert-label">Key Deliverables</span>
                <p>Annual Rate Strategy + Comp-Set Rate Positioning Grid + Distribution Channel Mapping.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Questions To Ask</span>
                <p>What specific PMS, channel manager, and rate-shopper tech stacks do you deploy?</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Red Flags to Watch For</span>
                <p>Sets static flat room rates without real-time local event and competitor demand tracking.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">When To Hire</span>
                <p>Hire 90–120 days before opening so listings are indexed on OTAs with advance booking windows.</p>
              </div>
            </div>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>Digital Marketing &amp; OTA Launch Specialist</h3>
            <p>High-conversion hotel website, booking engine setup, Google My Business, professional photoshoot, and OTA onboarding.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <div class="expert-info-grid">
              <div class="expert-info-box">
                <span class="expert-label">Key Deliverables</span>
                <p>Digital Marketing Roadmap + OTA Content Score Audit + Direct Booking Engine Funnel.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Questions To Ask</span>
                <p>How do you balance OTA volume while building direct brand booking channels to minimize commission drain?</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Red Flags to Watch For</span>
                <p>Renders low-quality mobile websites that lack instant payment gateway and live inventory sync.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">When To Hire</span>
                <p>Engage 90 days before launch to schedule architectural photography and launch campaigns.</p>
              </div>
            </div>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <div class="expert-note">
        <h4><i class="fa-solid fa-circle-info"></i> How Introductions Work</h4>
        <p>
          For The Hotelier curates independent, conflict-free introductions based on verified hospitality track records and project readiness. When you request an introduction, our advisory team reviews your milestone requirements and connects you directly with the right specialist. Final engagement decisions always rest on your independent review of scope, quotations, and contracts.
        </p>
      </div>
    </div>

    <!-- ================================================= -->
    <!-- STAGE 8: OPERATIONS (100 DAYS) -->
    <!-- ================================================= -->
    <div class="stage-panel" id="operations">
      
      <!-- Card 1 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>100-Day Operations Auditor</h3>
            <p>Property is open and stabilizing; conduct an objective operational review, cost leak audit, and corrective service plan.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <div class="expert-info-grid">
              <div class="expert-info-box">
                <span class="expert-label">Key Deliverables</span>
                <p>100-Day Comprehensive Operational Audit + Departmental Cost Leak &amp; Service Correction Plan.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Questions To Ask</span>
                <p>Will your audit include mystery dining/stay assessments and kitchen food cost yield tests?</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Red Flags to Watch For</span>
                <p>Auditor merely checks cosmetic boxes without examining departmental payroll efficiency and utility costs.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">When To Hire</span>
                <p>Schedule within 60–90 days after commercial opening to catch operational flaws early.</p>
              </div>
            </div>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="expert-card">
        <div class="expert-header">
          <div>
            <h3>Corporate &amp; MICE Sales Consultant</h3>
            <p>Build corporate tie-ups, travel agent contracts, banquet wedding leads, and weekday occupancy channels.</p>
          </div>
          <span class="plus-btn">+</span>
        </div>
        <div class="expert-content">
          <div class="expert-content-inner">
            <div class="expert-info-grid">
              <div class="expert-info-box">
                <span class="expert-label">Key Deliverables</span>
                <p>B2B Corporate Sales Strategy + Banquet Event Pricing Kits + CRM Pipeline Setup.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Questions To Ask</span>
                <p>Do you have active relationships with regional corporate travel managers and wedding planners?</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">Red Flags to Watch For</span>
                <p>Relies strictly on reactive walk-in guest demand rather than structured outbound sales calls.</p>
              </div>
              <div class="expert-info-box">
                <span class="expert-label">When To Hire</span>
                <p>Hire at commercial launch to accelerate banquet and corporate account conversions.</p>
              </div>
            </div>
            <a href="#" class="expert-cta-btn">Request an Introduction →</a>
          </div>
        </div>
      </div>

      <div class="expert-note">
        <h4><i class="fa-solid fa-circle-info"></i> How Introductions Work</h4>
        <p>
          For The Hotelier curates independent, conflict-free introductions based on verified hospitality track records and project readiness. When you request an introduction, our advisory team reviews your milestone requirements and connects you directly with the right specialist. Final engagement decisions always rest on your independent review of scope, quotations, and contracts.
        </p>
      </div>
    </div>

    <!-- ================================================= -->
    <!-- STAGE 9: VENDORS DIRECTORY (PANEL 9) -->
    <!-- ================================================= -->
    <div class="stage-panel" id="vendors-list">
      
      <!-- Search Filter Bar -->
      <div class="vl-filter-bar">
        <div class="vl-search-box">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" id="vlSearchInput" placeholder="Search by vendor name, company, category, state...">
        </div>
      </div>

      <!-- Vendor Cards Grid -->
      @if(isset($allVendors) && $allVendors->count() > 0)
        <div class="vl-grid">
          @foreach($allVendors as $user)
            @php
              $isGoogle = ($user->login_type === 'google');
              $detail = $user->vendorDetail;
              $doc = $user->vendorDocument;

              if ($isGoogle) {
                $displayName = $user->name;
                $companyName = $user->name;
                $categoryName = 'Hospitality Vendor';
                $email = $user->email;
                $tagLabel = 'GOOGLE VERIFIED';
                $subLabel = 'REGISTERED VENDOR';
                $descLine = 'Google Verified Vendor · Registered Partner';
                $joinedDate = $user->created_at ? $user->created_at->format('d M Y') : '—';
                $joinedMonth = $user->created_at ? $user->created_at->format('M Y') : '2026';

                $modalData = [
                  'is_google' => true,
                  'company_name' => $displayName,
                  'contact_person' => $displayName,
                  'category' => 'Google Verified Vendor',
                  'email' => $email,
                  'login_type' => 'Google Authentication',
                  'registration_type' => 'Vendor Partner',
                  'joined_date' => $joinedDate,
                  'account_status' => 'Active / Verified User',
                ];
              } else {
                $displayName = $user->name;
                $companyName = $detail->company_name ?? $user->name;
                $categoryName = $detail->category->name ?? 'Hospitality Consultant';
                $stateName = $detail->state->name ?? '';
                $serviceGeo = $detail->serviceGeography->name ?? '';
                $experience = $detail->hospitalityExperience->name ?? '';
                $hotelCat = $detail->hotelCategory->name ?? '';
                $projectSize = $detail->projectSize->name ?? '';
                $luxuryLevel = $detail->luxuryLevel->name ?? '';
                $email = $user->email;
                $tagLabel = strtoupper($categoryName);
                $subLabel = strtoupper($categoryName);
                $descLine = ($hotelCat ?: 'Hospitality Grade') . ' · ' . ($luxuryLevel ?: 'Full Service') . ' · ' . ($serviceGeo ?: 'Pan India');

                $website = $doc->website_url ?? '';
                $linkedin = $doc->linkedin_url ?? '';
                $ref1 = $doc->reference_one ?? '';
                $ref2 = $doc->reference_two ?? '';
                $ref3 = $doc->reference_three ?? '';

                $modalData = [
                  'is_google' => false,
                  'company_name' => $companyName,
                  'contact_person' => $displayName,
                  'category' => $categoryName,
                  'email' => $email,
                  'state' => $stateName ?: 'All India',
                  'service_geo' => $serviceGeo ?: 'Regional',
                  'experience' => $experience ?: 'Hospitality Specialist',
                  'hotel_category' => $hotelCat ?: 'Resort / Hotel',
                  'project_size' => $projectSize ?: 'Custom Scale',
                  'luxury_level' => $luxuryLevel ?: 'Full Service / Luxury',
                  'website' => $website,
                  'linkedin' => $linkedin,
                  'ref1' => $ref1,
                  'ref2' => $ref2,
                  'ref3' => $ref3,
                ];
              }
            @endphp
            <div class="vl-luxury-card" data-vendor-name="{{ strtolower($user->name . ' ' . $companyName . ' ' . $categoryName . ' ' . ($isGoogle ? 'google' : ($stateName ?? ''))) }}">
              
              <!-- Card Hero Header -->
              <div class="vl-card-hero">
                <div class="vl-hero-top">
                  <div class="vl-hero-tag">{{ $tagLabel }}</div>
                </div>
                <div class="vl-hero-center-icon">
                  <svg viewBox="0 0 64 48">
                    <path d="M12 36V22c0-3.3 2.7-6 6-6h28c3.3 0 6 2.7 6 6v14M8 36h48M12 36v6M52 36v6M20 22v-3c0-1.7 1.3-3 3-3h18c1.7 0 3 1.3 3 3v3" />
                  </svg>
                </div>
              </div>

              <!-- Card Body -->
              <div class="vl-card-body">
                <div>
                  <div class="vl-sub-category">{{ $subLabel }}</div>
                  <div class="vl-title">{{ $companyName }}</div>
                  <div class="vl-desc-line">{{ $descLine }}</div>

                  <!-- Pills Row -->
                  <div class="vl-pills-row">
                    @if($isGoogle)
                      <span class="vl-pill excellent-dark"><i class="fa-brands fa-google"></i> Google Verified</span>
                      <span class="vl-pill docs-mint"><i class="fa-regular fa-circle-check"></i> Registered Account</span>
                      <span class="vl-pill tan">Joined {{ $joinedMonth }}</span>
                    @else
                      <span class="vl-pill excellent-dark">Excellent</span>
                      <span class="vl-pill docs-mint"><i class="fa-regular fa-circle-check"></i> Docs Verified</span>
                      @if($experience)
                        <span class="vl-pill tan">{{ $experience }}</span>
                      @endif
                      @if($projectSize)
                        <span class="vl-pill tan">{{ $projectSize }}</span>
                      @endif
                      @if($stateName)
                        <span class="vl-pill tan">{{ $stateName }}</span>
                      @endif
                    @endif
                  </div>

                  <div class="vl-price-row">
                    @if($isGoogle)
                      <strong>Direct Connect</strong> · Verified Google User
                    @else
                      <strong>On request</strong> · {{ $serviceGeo ?: 'All India' }} · Direct
                    @endif
                  </div>
                </div>

                <div>
                  <div class="vl-divider"></div>
                  <div class="vl-card-footer">
                    <div class="vl-footer-category">
                      {{ $categoryName }}
                    </div>
                    <button type="button" class="vl-enquire-btn" onclick='openVendorModal(@json($modalData))'>
                      View Details <i class="fa-solid fa-arrow-right"></i>
                    </button>
                  </div>
                </div>
              </div>

            </div>
          @endforeach
        </div>
      @else
        <div class="vl-no-vendors">
          <i class="fa-solid fa-store-slash"></i>
          <p>No vendors registered yet in this category. Check back soon.</p>
        </div>
      @endif

    </div>

  </div>
</section>

<!-- =========================================================
     5. LUXURY VENDOR DETAILS MODAL POPUP
========================================================= -->
<div id="vendorDetailsModal" class="vl-modal-backdrop" onclick="closeVendorModal(event)">
  <div class="vl-modal-card" onclick="event.stopPropagation()">
    <div class="vl-modal-header">
      <div>
        <div class="vl-modal-sub" id="vmCategory">CATEGORY</div>
        <h3 id="vmCompanyName">Company Name</h3>
      </div>
      <button type="button" class="vl-modal-close-btn" onclick="closeVendorModal()">&times;</button>
    </div>

    <div class="vl-modal-body">
      <!-- Full Details Grid -->
      <div id="vmFullGrid" class="vl-detail-grid">
        <div class="vl-detail-item">
          <span class="label"><i class="fa-solid fa-user me-1"></i> Contact Person</span>
          <span class="value" id="vmContactPerson">—</span>
        </div>
        <div class="vl-detail-item">
          <span class="label"><i class="fa-solid fa-location-dot me-1"></i> State / Base</span>
          <span class="value" id="vmState">—</span>
        </div>
        <div class="vl-detail-item">
          <span class="label"><i class="fa-solid fa-globe me-1"></i> Service Geography</span>
          <span class="value" id="vmServiceGeo">—</span>
        </div>
        <div class="vl-detail-item">
          <span class="label"><i class="fa-solid fa-hotel me-1"></i> Hotel Category</span>
          <span class="value" id="vmHotelCategory">—</span>
        </div>
        <div class="vl-detail-item">
          <span class="label"><i class="fa-solid fa-briefcase me-1"></i> Experience</span>
          <span class="value" id="vmExperience">—</span>
        </div>
        <div class="vl-detail-item">
          <span class="label"><i class="fa-solid fa-chart-pie me-1"></i> Project Size Scope</span>
          <span class="value" id="vmProjectSize">—</span>
        </div>
        <div class="vl-detail-item">
          <span class="label"><i class="fa-solid fa-gem me-1"></i> Luxury Level</span>
          <span class="value" id="vmLuxuryLevel">—</span>
        </div>
        <div class="vl-detail-item">
          <span class="label"><i class="fa-solid fa-envelope me-1"></i> Verified Email</span>
          <span class="value" id="vmEmail">—</span>
        </div>
      </div>

      <!-- Google Login Specific Details -->
      <div id="vmGoogleGrid" class="vl-detail-grid" style="display:none;">
        <div class="vl-detail-item">
          <span class="label"><i class="fa-solid fa-user me-1"></i> Registered Name</span>
          <span class="value" id="vmgName">—</span>
        </div>
        <div class="vl-detail-item">
          <span class="label"><i class="fa-solid fa-envelope me-1"></i> Verified Email</span>
          <span class="value" id="vmgEmail">—</span>
        </div>
        <div class="vl-detail-item">
          <span class="label"><i class="fa-brands fa-google me-1"></i> Auth Method</span>
          <span class="value" id="vmgLoginType">Google Sign-In</span>
        </div>
        <div class="vl-detail-item">
          <span class="label"><i class="fa-solid fa-id-badge me-1"></i> Registration Type</span>
          <span class="value" id="vmgRegType">Vendor Partner</span>
        </div>
        <div class="vl-detail-item">
          <span class="label"><i class="fa-solid fa-calendar-check me-1"></i> Registered On</span>
          <span class="value" id="vmgJoined">—</span>
        </div>
        <div class="vl-detail-item">
          <span class="label"><i class="fa-solid fa-shield-check me-1"></i> Account Status</span>
          <span class="value" id="vmgStatus">Active / Verified User</span>
        </div>
      </div>

      <!-- Links Section -->
      <div id="vmLinksSection" style="display:none;">
        <div class="vl-modal-section-title"><i class="fa-solid fa-link me-1"></i> Verified Portfolios &amp; Links</div>
        <div class="d-flex flex-wrap gap-2 mb-3">
          <a id="vmWebsiteLink" href="#" target="_blank" class="vl-pill tan" style="text-decoration:none; display:none;">
            <i class="fa-solid fa-globe"></i> Official Website
          </a>
          <a id="vmLinkedinLink" href="#" target="_blank" class="vl-pill tan" style="text-decoration:none; display:none;">
            <i class="fa-brands fa-linkedin"></i> LinkedIn Profile
          </a>
        </div>
      </div>

      <!-- References Section -->
      <div id="vmRefSection" style="display:none;">
        <div class="vl-modal-section-title"><i class="fa-solid fa-star me-1"></i> Verified Project References</div>
        <div id="vmRefList"></div>
      </div>
    </div>

    <div class="vl-modal-footer">
      <div style="font-size:12px; color:#5d6c64; font-family:var(--font-body);">
        <i class="fa-solid fa-shield-halved text-success me-1"></i> Verified by For The Hotelier
      </div>
      <a id="vmEmailBtn" href="#" class="vl-btn-connect">
        <i class="fa-solid fa-paper-plane"></i> Connect With Vendor
      </a>
    </div>
  </div>
</div>

<!-- =========================================================
     6. INTERACTIVE JAVASCRIPT ENGINE
========================================================= -->
<script>
(function() {
  'use strict';

  // Stage Switcher Function
  window.switchExpertStage = function(stageId) {
    // Switch panels
    var panels = document.querySelectorAll('.stage-panel');
    panels.forEach(function(panel) {
      if (panel.id === stageId) {
        panel.classList.add('active');
      } else {
        panel.classList.remove('active');
      }
    });

    // Switch tab buttons
    var secNav = document.getElementById('secNav');
    var navItems = document.querySelectorAll('.sec-nav-item');
    navItems.forEach(function(item) {
      if (item.getAttribute('data-tab') === stageId) {
        item.classList.add('active');
        if (secNav) {
          var targetScroll = item.offsetLeft - (secNav.clientWidth / 2) + (item.clientWidth / 2);
          secNav.scrollTo({ left: targetScroll, behavior: 'smooth' });
        }
      } else {
        item.classList.remove('active');
      }
    });

    // Reset accordion states in new panel to default collapsed
    var activePanel = document.getElementById(stageId);
    if (activePanel) {
      activePanel.querySelectorAll('.expert-card').forEach(function(card) {
        card.classList.remove('active');
        var body = card.querySelector('.expert-content');
        if (body) body.style.maxHeight = null;
        var plus = card.querySelector('.plus-btn');
        if (plus) plus.innerHTML = "+";
      });
    }

    // Ensure zero window horizontal shift
    if (window.scrollX !== 0) {
      window.scrollTo({ left: 0 });
    }
  };

  // Nav Item Click Listeners
  document.querySelectorAll('.sec-nav-item').forEach(function(item) {
    item.addEventListener('click', function() {
      var tabKey = this.getAttribute('data-tab');
      switchExpertStage(tabKey);
    });
  });

  // Accordion Expand/Collapse Logic (Smooth toggle: Click to open, Click again to close)
  document.addEventListener('click', function(e) {
    var header = e.target.closest('.expert-header');
    if (!header) return;

    var card = header.parentElement;
    var panel = card.closest('.stage-panel');
    if (!panel) return;

    var isCurrentlyActive = card.classList.contains('active');

    // Collapse all sibling cards in the same panel
    panel.querySelectorAll('.expert-card').forEach(function(item) {
      item.classList.remove('active');
      var body = item.querySelector('.expert-content');
      if (body) body.style.maxHeight = null;
      var plus = item.querySelector('.plus-btn');
      if (plus) plus.innerHTML = "+";
    });

    // If it was not active, open it now; if it was active, it stays collapsed
    if (!isCurrentlyActive) {
      card.classList.add('active');
      var currentBody = card.querySelector('.expert-content');
      var currentPlus = card.querySelector('.plus-btn');
      if (currentBody) currentBody.style.maxHeight = currentBody.scrollHeight + "px";
      if (currentPlus) currentPlus.innerHTML = "&times;";
    }
  });

  // Live Search for Vendors Directory
  var vlSearch = document.getElementById('vlSearchInput');
  if (vlSearch) {
    vlSearch.addEventListener('input', function() {
      var query = this.value.toLowerCase().trim();
      document.querySelectorAll('.vl-luxury-card').forEach(function(card) {
        var name = card.getAttribute('data-vendor-name') || '';
        card.style.display = name.includes(query) ? '' : 'none';
      });
    });
  }

  // Modal Open Function
  window.openVendorModal = function(data) {
    document.getElementById('vmCategory').innerText = data.category || 'HOSPITALITY VENDOR';
    document.getElementById('vmCompanyName').innerText = data.company_name || 'Vendor Profile';

    var fullGrid = document.getElementById('vmFullGrid');
    var googleGrid = document.getElementById('vmGoogleGrid');
    var linksSection = document.getElementById('vmLinksSection');
    var refSection = document.getElementById('vmRefSection');

    if (data.is_google) {
      fullGrid.style.display = 'none';
      googleGrid.style.display = 'grid';
      linksSection.style.display = 'none';
      refSection.style.display = 'none';

      document.getElementById('vmgName').innerText = data.contact_person || '—';
      document.getElementById('vmgEmail').innerText = data.email || '—';
      document.getElementById('vmgLoginType').innerText = data.login_type || 'Google Sign-In';
      document.getElementById('vmgRegType').innerText = data.registration_type || 'Vendor Partner';
      document.getElementById('vmgJoined').innerText = data.joined_date || '—';
      document.getElementById('vmgStatus').innerText = data.account_status || 'Active / Verified User';
    } else {
      googleGrid.style.display = 'none';
      fullGrid.style.display = 'grid';

      document.getElementById('vmContactPerson').innerText = data.contact_person || '—';
      document.getElementById('vmState').innerText = data.state || 'All India';
      document.getElementById('vmServiceGeo').innerText = data.service_geo || 'Regional';
      document.getElementById('vmHotelCategory').innerText = data.hotel_category || 'Resort / Hotel';
      document.getElementById('vmExperience').innerText = data.experience || 'Hospitality Specialist';
      document.getElementById('vmProjectSize').innerText = data.project_size || 'Custom Scale';
      document.getElementById('vmLuxuryLevel').innerText = data.luxury_level || 'Full Service / Luxury';
      document.getElementById('vmEmail').innerText = data.email || 'Verified On File';

      var websiteLink = document.getElementById('vmWebsiteLink');
      var linkedinLink = document.getElementById('vmLinkedinLink');
      var hasLinks = false;

      if (data.website) {
        websiteLink.href = data.website;
        websiteLink.style.display = 'inline-flex';
        hasLinks = true;
      } else {
        websiteLink.style.display = 'none';
      }

      if (data.linkedin) {
        linkedinLink.href = data.linkedin;
        linkedinLink.style.display = 'inline-flex';
        hasLinks = true;
      } else {
        linkedinLink.style.display = 'none';
      }
      linksSection.style.display = hasLinks ? 'block' : 'none';

      var refList = document.getElementById('vmRefList');
      refList.innerHTML = '';
      var hasRefs = false;
      [data.ref1, data.ref2, data.ref3].forEach(function(ref) {
        if (ref && ref.trim()) {
          hasRefs = true;
          var box = document.createElement('div');
          box.className = 'vl-ref-box';
          box.innerHTML = '<i class="fa-solid fa-circle-check text-success"></i><span>' + ref + '</span>';
          refList.appendChild(box);
        }
      });
      refSection.style.display = hasRefs ? 'block' : 'none';
    }

    var emailBtn = document.getElementById('vmEmailBtn');
    if (data.email) {
      emailBtn.href = 'mailto:' + data.email + '?subject=' + encodeURIComponent('Enquiry via For The Hotelier - ' + data.company_name);
    } else {
      emailBtn.href = '#';
    }

    document.getElementById('vendorDetailsModal').classList.add('is-active');
    document.body.style.overflow = 'hidden';
  };

  // Modal Close Function
  window.closeVendorModal = function(event) {
    if (event && event.target && event.target !== document.getElementById('vendorDetailsModal') && !event.target.classList.contains('vl-modal-close-btn')) {
      return;
    }
    document.getElementById('vendorDetailsModal').classList.remove('is-active');
    document.body.style.overflow = '';
  };

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      closeVendorModal();
    }
  });

  // Ensure all cards start closed on initial page load
  document.querySelectorAll('.expert-card').forEach(function(card) {
    card.classList.remove('active');
    var content = card.querySelector('.expert-content');
    if (content) content.style.maxHeight = null;
    var plus = card.querySelector('.plus-btn');
    if (plus) plus.innerHTML = "+";
  });

})();
</script>

@endsection
