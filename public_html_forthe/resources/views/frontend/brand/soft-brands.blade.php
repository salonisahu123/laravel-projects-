@extends('frontend.layouts.app')

@section('title', 'Soft Brands & Collection Brands Advisory | For The Hotelier')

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
    url("https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=2200&q=80") center center/cover no-repeat;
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
   4. SOFT BRAND EXPLAINER & 4-CORE PILLARS
========================================================= */
.soft-brand-section {
  padding: 50px 0 90px;
  background: #f8f5ee;
  position: relative;
  overflow: hidden;
}

.soft-brand-section::before {
  content: "";
  position: absolute;
  top: -180px;
  right: -180px;
  width: 480px;
  height: 480px;
  border-radius: 50%;
  background: rgba(18, 84, 66, 0.04);
  pointer-events: none;
}

.soft-brand-section::after {
  content: "";
  position: absolute;
  bottom: -160px;
  left: -160px;
  width: 420px;
  height: 420px;
  border-radius: 50%;
  background: rgba(201, 161, 74, 0.05);
  pointer-events: none;
}

/* Section Header */
.soft-header {
  text-align: center;
  margin-bottom: 50px;
  position: relative;
  z-index: 2;
}

.soft-tag {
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

.soft-header h2 {
  font-family: var(--font-heading);
  font-size: clamp(2rem, 3.4vw, 2.85rem);
  line-height: 1.2;
  color: var(--forest-dark);
  margin: 18px 0 14px;
  font-weight: 700;
}

.soft-header p {
  max-width: 960px;
  margin: 0 auto;
  color: var(--ink-soft);
  line-height: 1.75;
  font-size: 16px;
}

/* =========================================================
   4. STRUCTURED STRATEGIC FRAMEWORK (4-PILLARS)
========================================================= */
.soft-framework-wrap {
  margin-bottom: 55px;
}

/* Framework View Selector Tabs */
.soft-framework-nav {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  margin-bottom: 30px;
  flex-wrap: wrap;
}

.framework-nav-pill {
  padding: 8px 20px;
  border-radius: 30px;
  font-family: var(--font-body);
  font-size: 13px;
  font-weight: 700;
  color: #3b4e45;
  background: #ffffff;
  border: 1.5px solid #ebd9c0;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  transition: all 0.25s ease;
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.03);
}

.framework-nav-pill i {
  color: var(--gold-dark);
  font-size: 12px;
  transition: color 0.25s ease;
}

.framework-nav-pill:hover {
  border-color: var(--gold);
  color: #0b3d2e;
  transform: translateY(-2px);
  box-shadow: 0 6px 18px rgba(11, 77, 59, 0.08);
}

.framework-nav-pill.active {
  background: #0b3d2e;
  border-color: #0b3d2e;
  color: #ffffff;
  box-shadow: 0 6px 20px rgba(11, 61, 46, 0.25);
}

.framework-nav-pill.active i {
  color: #f4d67b;
}

/* 2x2 Structured Luxury Grid */
.soft-info-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 24px;
}

.soft-pillar-card {
  background: #ffffff;
  border-radius: 18px;
  padding: 28px 26px;
  border: 1.5px solid #ebd9c0;
  box-shadow: 0 12px 35px rgba(11, 77, 59, 0.05);
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  display: flex;
  flex-direction: column;
  position: relative;
  overflow: hidden;
}

.soft-pillar-card::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 4px;
  background: linear-gradient(90deg, #d4af37, #0b3d2e);
}

.soft-pillar-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 20px 45px rgba(11, 77, 59, 0.12);
  border-color: #d4af37;
}

/* Card Header */
.pillar-card-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 16px;
}

.pillar-badge-group {
  display: flex;
  align-items: center;
  gap: 8px;
}

.pillar-number {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 28px;
  height: 28px;
  border-radius: 50%;
  background: #0b3d2e;
  color: #f4d67b;
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 800;
  letter-spacing: 0.5px;
}

.pillar-badge-tag {
  font-size: 11px;
  font-weight: 800;
  letter-spacing: 1px;
  text-transform: uppercase;
  color: var(--forest);
  background: rgba(18, 84, 66, 0.08);
  padding: 4px 12px;
  border-radius: 20px;
  border: 1px solid rgba(18, 84, 66, 0.15);
}

.pillar-icon-box {
  width: 44px;
  height: 44px;
  border-radius: 12px;
  background: #faf8f3;
  border: 1px solid #ebd9c0;
  color: var(--gold-dark);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  transition: all 0.3s ease;
}

.soft-pillar-card:hover .pillar-icon-box {
  background: #0b3d2e;
  color: #f4d67b;
  border-color: #0b3d2e;
}

.soft-pillar-card h3 {
  color: #123326;
  font-family: var(--font-heading);
  font-size: 1.45rem;
  margin: 0 0 10px;
  font-weight: 700;
  line-height: 1.25;
}

/* Highlight Insight Box */
.pillar-insight-box {
  background: #faf8f3;
  border-left: 3px solid var(--gold);
  padding: 12px 16px;
  border-radius: 0 10px 10px 0;
  font-size: 13.5px;
  color: #2c4238;
  line-height: 1.55;
  margin-bottom: 20px;
  font-weight: 500;
}

/* Two-column Structured Checklist inside Card 1 */
.pillar-compare-split {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
  margin-bottom: 18px;
}

.compare-sub-box {
  background: #ffffff;
  border: 1px solid #ebd9c0;
  border-radius: 12px;
  padding: 12px 14px;
}

.compare-sub-title {
  font-size: 11px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.8px;
  margin-bottom: 8px;
  display: flex;
  align-items: center;
  gap: 6px;
}

.compare-sub-title.retain {
  color: #0b3d2e;
}

.compare-sub-title.gain {
  color: #a07828;
}

.compare-list {
  list-style: none;
  padding: 0;
  margin: 0;
}

.compare-list li {
  font-size: 12px;
  color: #3f554c;
  line-height: 1.45;
  margin-bottom: 5px;
  display: flex;
  align-items: flex-start;
  gap: 6px;
}

.compare-list li i {
  font-size: 10px;
  margin-top: 3px;
  flex-shrink: 0;
}

.compare-list li i.fa-check { color: #167a5b; }
.compare-list li i.fa-bolt { color: #d4af37; }

/* Micro pills list for examples & types */
.pillar-chips-wrap {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
  margin-bottom: 18px;
}

.pillar-chip {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 4px 10px;
  border-radius: 16px;
  background: #f4efe6;
  border: 1px solid #dfd3c3;
  font-size: 11.5px;
  font-weight: 600;
  color: #2c4238;
}

.pillar-chip i {
  font-size: 10px;
  color: var(--gold-dark);
}

/* Checklist items for qualification & diligence */
.pillar-checklist {
  list-style: none;
  padding: 0;
  margin: 0 0 18px;
}

.pillar-checklist li {
  font-size: 12.5px;
  color: #3b4e45;
  line-height: 1.5;
  margin-bottom: 10px;
  display: flex;
  align-items: flex-start;
  gap: 10px;
}

.pillar-checklist li strong {
  color: #123326;
}

.check-icon-circle {
  width: 20px;
  height: 20px;
  border-radius: 50%;
  background: rgba(18, 84, 66, 0.1);
  color: #0b3d2e;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 10px;
  flex-shrink: 0;
  margin-top: 2px;
}

.check-icon-circle.warn {
  background: rgba(180, 83, 9, 0.12);
  color: #b45309;
}

/* Footer Tag */
.pillar-card-footer {
  margin-top: auto;
  padding-top: 14px;
  border-top: 1px solid #ebd9c0;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
}

.pillar-footer-stat {
  font-size: 12px;
  font-weight: 700;
  color: #0b3d2e;
  display: flex;
  align-items: center;
  gap: 6px;
}

.pillar-footer-stat i {
  color: var(--gold-dark);
}

/* =========================================================
   5. INTERACTIVE TOOLBAR & SEARCH BAR
========================================================= */
.matrix-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  margin-bottom: 35px;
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
  min-width: 280px;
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

/* =========================================================
   6. CATEGORY SUB-HEADINGS
========================================================= */
.soft-subheading {
  display: flex;
  align-items: center;
  gap: 16px;
  margin: 50px 0 28px;
}

.soft-subheading-pill {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 10px 24px;
  background: linear-gradient(135deg, var(--forest-dark), var(--forest));
  color: #ffffff;
  border-radius: 50px;
  font-size: 13px;
  font-weight: 700;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  box-shadow: 0 8px 20px rgba(11, 61, 46, 0.2);
  border: 1px solid rgba(212, 175, 55, 0.35);
}

.soft-subheading-pill i {
  color: var(--gold-light);
}

.soft-subheading-line {
  flex: 1;
  height: 1px;
  background: linear-gradient(90deg, var(--gold-border), transparent);
}

/* =========================================================
   7. SOFT BRAND CARDS GRID
========================================================= */
.soft-card-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 28px;
}

.soft-brand-card {
  position: relative;
  background: #ffffff;
  border-radius: var(--radius-md);
  overflow: hidden;
  border: 1px solid var(--border-light);
  box-shadow: 0 12px 35px rgba(0, 0, 0, 0.05);
  transition: var(--transition);
  display: flex;
  flex-direction: column;
}

.soft-brand-card::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 5px;
  height: 100%;
  background: linear-gradient(180deg, var(--forest), var(--gold));
  transition: var(--transition);
}

.soft-brand-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 22px 55px rgba(0, 0, 0, 0.1);
  border-color: var(--gold-border);
}

.soft-brand-card:hover::before {
  width: 8px;
}

/* Card Header */
.brand-head {
  padding: 26px 28px 20px;
}

.brand-head-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 12px;
}

.parent-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 4px 10px;
  border-radius: 6px;
  font-size: 11.5px;
  font-weight: 700;
  background: var(--forest-pale);
  color: var(--forest);
  border: 1px solid rgba(18, 132, 90, 0.25);
  text-transform: uppercase;
}

.brand-head h3 {
  color: var(--forest-dark);
  font-family: var(--font-heading);
  font-size: 1.65rem;
  font-weight: 700;
  margin: 0 0 12px;
  line-height: 1.2;
}

.brand-desc-item {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  margin-bottom: 8px;
  font-size: 13.5px;
  color: var(--ink-soft);
  line-height: 1.55;
}

.brand-desc-item i {
  margin-top: 3px;
  font-size: 12px;
  flex-shrink: 0;
}

.brand-desc-item.best-for i {
  color: var(--forest);
}

.brand-desc-item.why-consider i {
  color: var(--gold-dark);
}

.brand-desc-item strong {
  color: var(--ink);
  font-weight: 700;
}

/* Card Divider */
.brand-divider {
  width: 100%;
  height: 1px;
  background: #f0ebe2;
}

/* Section Title inside Card */
.brand-section-title {
  padding: 18px 28px 8px;
  color: var(--forest);
  font-size: 11.5px;
  font-weight: 800;
  letter-spacing: 1.2px;
  text-transform: uppercase;
  display: flex;
  align-items: center;
  gap: 7px;
}

.brand-section-title.red {
  color: #b42318;
}

/* Lists */
.brand-list,
.brand-warning {
  list-style: none;
  margin: 0;
  padding: 0 28px 20px;
}

.brand-list li,
.brand-warning li {
  position: relative;
  padding-left: 28px;
  margin-bottom: 10px;
  line-height: 1.6;
  font-size: 13px;
  color: var(--ink-soft);
}

.brand-list li::before {
  content: "✓";
  position: absolute;
  left: 0;
  top: 1px;
  width: 18px;
  height: 18px;
  border-radius: 50%;
  background: var(--forest);
  color: #ffffff;
  font-size: 11px;
  font-weight: 800;
  display: flex;
  align-items: center;
  justify-content: center;
}

.brand-warning li::before {
  content: "!";
  position: absolute;
  left: 0;
  top: 1px;
  width: 18px;
  height: 18px;
  border-radius: 50%;
  background: #d92d20;
  color: #ffffff;
  font-size: 11px;
  font-weight: 800;
  display: flex;
  align-items: center;
  justify-content: center;
}

.brand-list li:last-child,
.brand-warning li:last-child {
  margin-bottom: 0;
}

/* =========================================================
   8. COMPARISON FRAMEWORK TABLE (HARD VS SOFT VS INDEPENDENT)
========================================================= */
.framework-section {
  padding: 60px 0;
  background: #ffffff;
  border-top: 1px solid var(--border-light);
  border-bottom: 1px solid var(--border-light);
}

.framework-table-wrapper {
  background: #ffffff;
  border-radius: 14px;
  overflow-x: auto;
  border: 1px solid var(--border-light);
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
}

.framework-table {
  width: 100%;
  min-width: 860px;
  border-collapse: collapse;
  font-size: 13.5px;
}

.framework-table th {
  background: var(--forest-dark);
  color: #ffffff;
  padding: 16px 18px;
  font-weight: 700;
  text-align: left;
  border-bottom: 2px solid var(--gold);
}

.framework-table td {
  padding: 16px 18px;
  border-bottom: 1px solid #ece4d7;
  color: var(--ink);
  line-height: 1.5;
}

.framework-table tbody tr:nth-child(even) {
  background: #faf7f1;
}

.framework-table tbody tr:hover {
  background: #edf7ef;
}

/* =========================================================
   9. OWNER GUIDANCE & DISCLAIMER BOX
========================================================= */
.soft-disclaimer {
  margin-top: 50px;
  background: #ffffff;
  border-left: 6px solid var(--gold);
  border-radius: var(--radius-md);
  padding: 30px 32px;
  display: flex;
  gap: 24px;
  align-items: flex-start;
  box-shadow: 0 15px 45px rgba(0, 0, 0, 0.06);
  border: 1px solid var(--border-light);
  border-left-width: 6px;
  border-left-color: var(--gold);
}

.disclaimer-icon {
  width: 52px;
  height: 52px;
  min-width: 52px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--gold), var(--gold-dark));
  color: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
  font-weight: 800;
  flex-shrink: 0;
  box-shadow: 0 8px 20px rgba(212, 175, 55, 0.3);
}

.disclaimer-content h4 {
  margin: 0 0 10px;
  color: var(--forest-dark);
  font-family: var(--font-heading);
  font-size: 1.5rem;
  font-weight: 700;
}

.disclaimer-content p {
  margin: 0 0 10px;
  color: var(--ink-soft);
  line-height: 1.65;
  font-size: 14px;
}

.disclaimer-content p:last-child {
  margin-bottom: 0;
}

.disclaimer-content strong {
  color: var(--forest);
}

/* =========================================================
   10. ADVISORY CTA BANNER
========================================================= */
.advisory-cta-section {
  padding: 70px 0;
  background: radial-gradient(circle at 10% 20%, rgba(21, 94, 70, 0.95), rgba(6, 30, 20, 0.98)),
              url("https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=2000&q=80") center/cover;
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
   11. RESPONSIVE OPTIMIZATIONS
========================================================= */
@media (max-width: 1200px) {
  .soft-info-grid {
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
  .soft-card-grid {
    grid-template-columns: 1fr;
  }
  .soft-info-grid {
    grid-template-columns: 1fr;
  }
  .soft-disclaimer {
    flex-direction: column;
    gap: 16px;
  }
}

@media (max-width: 768px) {
  .brand-hero-root {
    padding-top: 82px;
  }
  .brand-nav-wrap {
    top: 76px;
  }
  .pillar-compare-split {
    grid-template-columns: 1fr;
  }
  .brand-hero-left h1 {
    font-size: 1.75rem !important;
  }
  .brand-hero-left p {
    font-size: 0.9rem !important;
  }
  .soft-header h2 {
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
  .matrix-toolbar {
    flex-direction: column;
    align-items: stretch;
  }
  .search-box-wrap {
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
            <i class="fa-solid fa-feather"></i> SOFT BRANDS &amp; COLLECTION BRANDS
          </div>

          <h1>
            Soft Brands &amp; <span class="gold-gradient-text">Collections Advisory</span>
          </h1>

          <div class="hero-gold-line"></div>

          <p>
            Preserve your hotel's unique independent name, distinctive architectural character, and local soul while plugging into global distribution engines, 200M+ loyalty pools, and corporate sales networks without rigid full-brand standard constraints.
          </p>

          <div class="hero-action-buttons">
            <a href="#collectionsGrid" class="btn-hero-primary">
              <i class="fa-solid fa-layer-group"></i> Explore Collections
            </a>
            <a href="{{ Route::has('brand.brand-fit-score') ? route('brand.brand-fit-score') : '#brand-fit-score' }}" class="btn-hero-outline">
              <i class="fa-solid fa-bullseye"></i> Calculate Brand Fit
            </a>
          </div>

          <!-- 3 Mini Feature Cards -->
          <div class="hero-features-row">
            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-signature"></i></div>
              <div>
                <h5>Own Identity</h5>
                <p>Retain property name</p>
              </div>
            </div>

            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-network-wired"></i></div>
              <div>
                <h5>Loyalty Engine</h5>
                <p>Bonvoy, Honors, ALL</p>
              </div>
            </div>

            <div class="feature-mini-card">
              <div class="feat-icon"><i class="fa-solid fa-sliders"></i></div>
              <div>
                <h5>Flexible Standards</h5>
                <p>Custom F&amp;B and design</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Side Image Showcase -->
        <div class="brand-hero-right">
          <div class="hero-image-frame">
            <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=900&q=80" alt="Boutique & Soft Brand Hotel Advisory">
            
            <div class="floating-stat-badge pos-top-left">
              <div class="badge-icon"><i class="fa-solid fa-hotel"></i></div>
              <div>
                <h4>20+ Collections</h4>
                <p>Domestic &amp; Global Leaders</p>
              </div>
            </div>

            <div class="floating-stat-badge pos-bottom-right">
              <div class="badge-icon"><i class="fa-solid fa-shield-halved"></i></div>
              <div>
                <h4>100% Identity</h4>
                <p>Preserve Asset Value</p>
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
      <a href="{{ Route::has('brand.soft-brands') ? route('brand.soft-brands') : '#soft-brands' }}" class="brand-nav-item active">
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
     3. SOFT BRAND EXPLAINER & 4-CORE PILLARS
========================================================= -->
<section class="soft-brand-section" id="collectionsGrid">
  <div class="container">

    <!-- Header -->
    <div class="soft-header">
      <span class="soft-tag">
        <i class="fa-solid fa-wand-magic-sparkles"></i> STRATEGIC COLLECTION FRAMEWORK
      </span>
      <h2>Soft Brands &amp; Collection Brands — When They Make Sense</h2>
      <p>
        Soft brands and collection brands allow a hotel to keep its individual identity, design soul, and local positioning while accessing major chain distribution, loyalty programs, global sales engines, and brand standards. Ideal for boutique, heritage, experiential, resort, and unique city assets.
      </p>
    </div>

    <!-- 4 Top Structured Strategic Framework Cards -->
    <div class="soft-framework-wrap">

      <!-- Interactive Pillar Selector Pills -->
      <div class="soft-framework-nav" id="frameworkNav">
        <button type="button" class="framework-nav-pill active" data-pillar="all">
          <i class="fa-solid fa-layer-group"></i> All 4 Strategic Pillars
        </button>
        <button type="button" class="framework-nav-pill" data-pillar="p1">
          <i class="fa-solid fa-shapes"></i> 01 • What They Are
        </button>
        <button type="button" class="framework-nav-pill" data-pillar="p2">
          <i class="fa-solid fa-bullseye"></i> 02 • When They Make Sense
        </button>
        <button type="button" class="framework-nav-pill" data-pillar="p3">
          <i class="fa-solid fa-chart-pie"></i> 03 • Commercial Upside
        </button>
        <button type="button" class="framework-nav-pill" data-pillar="p4">
          <i class="fa-solid fa-shield-halved"></i> 04 • Owner Diligence &amp; Traps
        </button>
      </div>

      <div class="soft-info-grid" id="frameworkGrid">

        <!-- Pillar 01: Concept & Anatomy -->
        <div class="soft-pillar-card" data-pillar-card="p1">
          <div class="pillar-card-top">
            <div class="pillar-badge-group">
              <span class="pillar-number">01</span>
              <span class="pillar-badge-tag">Architecture &amp; Identity</span>
            </div>
            <div class="pillar-icon-box">
              <i class="fa-solid fa-shapes"></i>
            </div>
          </div>

          <h3>What Soft Brands Are</h3>

          <div class="pillar-insight-box">
            Keep <strong>100% of your property's sovereign name, architectural soul &amp; heritage legacy</strong> while plugging directly into a multi-billion dollar chain distribution engine.
          </div>

          <div class="pillar-compare-split">
            <div class="compare-sub-box">
              <div class="compare-sub-title retain">
                <i class="fa-solid fa-shield"></i> What You Retain
              </div>
              <ul class="compare-list">
                <li><i class="fa-solid fa-check"></i> Sovereign Property Name &amp; Logo</li>
                <li><i class="fa-solid fa-check"></i> Bespoke F&amp;B Menus &amp; Design</li>
                <li><i class="fa-solid fa-check"></i> Operational Day-to-Day Freedom</li>
              </ul>
            </div>

            <div class="compare-sub-box">
              <div class="compare-sub-title gain">
                <i class="fa-solid fa-bolt"></i> What You Gain
              </div>
              <ul class="compare-list">
                <li><i class="fa-solid fa-bolt"></i> Global GDS, CRS &amp; OTA Connect</li>
                <li><i class="fa-solid fa-bolt"></i> 100M+ Global Loyalty Members</li>
                <li><i class="fa-solid fa-bolt"></i> Corporate Negotiated Rate Access</li>
              </ul>
            </div>
          </div>

          <div class="pillar-chips-wrap">
            <span class="pillar-chip"><i class="fa-solid fa-hotel"></i> IHCL SeleQtions</span>
            <span class="pillar-chip"><i class="fa-solid fa-hotel"></i> Marriott Autograph</span>
            <span class="pillar-chip"><i class="fa-solid fa-hotel"></i> Curio by Hilton</span>
            <span class="pillar-chip"><i class="fa-solid fa-hotel"></i> Hyatt Unbound</span>
          </div>

          <div class="pillar-card-footer">
            <div class="pillar-footer-stat">
              <i class="fa-solid fa-award"></i> Identity Retention: <strong>100%</strong>
            </div>
            <span style="font-size: 11.5px; color: #72847c; font-weight: 600;">No Standardization Mandate</span>
          </div>
        </div>

        <!-- Pillar 02: Strategic Fit & Asset Typologies -->
        <div class="soft-pillar-card" data-pillar-card="p2">
          <div class="pillar-card-top">
            <div class="pillar-badge-group">
              <span class="pillar-number">02</span>
              <span class="pillar-badge-tag">Strategic Fit</span>
            </div>
            <div class="pillar-icon-box">
              <i class="fa-solid fa-bullseye"></i>
            </div>
          </div>

          <h3>When They Make Sense</h3>

          <div class="pillar-insight-box">
            Best when <strong>rigid franchise brand manuals would destroy your property's authentic character</strong>, but independent sales channels cannot fill off-peak inventory or corporate demand.
          </div>

          <ul class="pillar-checklist">
            <li>
              <span class="check-icon-circle"><i class="fa-solid fa-check"></i></span>
              <div>
                <strong>Heritage Palaces, Forts &amp; Havelis:</strong> Irregular room configurations and historic courtyards that cannot conform to cookie-cutter chain specs.
              </div>
            </li>
            <li>
              <span class="check-icon-circle"><i class="fa-solid fa-check"></i></span>
              <div>
                <strong>Experiential &amp; Wildlife Retreats:</strong> Luxury jungle lodges, tea plantations, and beach sanctuaries where the unique setting commands high ADRs.
              </div>
            </li>
            <li>
              <span class="check-icon-circle"><i class="fa-solid fa-check"></i></span>
              <div>
                <strong>High-ADR Boutique City Landmarks:</strong> Historic or iconic downtown hotels seeking direct booking muscle without losing local pedigree.
              </div>
            </li>
          </ul>

          <div class="pillar-card-footer">
            <div class="pillar-footer-stat">
              <i class="fa-solid fa-triangle-exclamation" style="color: #b45309;"></i> <strong>Skip If:</strong> Generic new-build box
            </div>
            <span style="font-size: 11.5px; color: #72847c; font-weight: 600;">Hard Brands perform better</span>
          </div>
        </div>

        <!-- Pillar 03: Commercial Upside & ROI -->
        <div class="soft-pillar-card" data-pillar-card="p3">
          <div class="pillar-card-top">
            <div class="pillar-badge-group">
              <span class="pillar-number">03</span>
              <span class="pillar-badge-tag">Commercial Upside</span>
            </div>
            <div class="pillar-icon-box">
              <i class="fa-solid fa-chart-pie"></i>
            </div>
          </div>

          <h3>Why Unique Hotels Fit</h3>

          <div class="pillar-insight-box">
            Boutique hotels command <strong>high emotional brand equity</strong>. Soft brands solve the two biggest weaknesses of independent hotels: <strong>OTA margin leakage &amp; lack of loyalty reach</strong>.
          </div>

          <ul class="pillar-checklist">
            <li>
              <span class="check-icon-circle"><i class="fa-solid fa-arrow-trend-up"></i></span>
              <div>
                <strong>30%–45% Direct Web &amp; App Bookings:</strong> Shifts high-margin inventory away from expensive OTAs (18%–25% commission) to brand direct channels.
              </div>
            </li>
            <li>
              <span class="check-icon-circle"><i class="fa-solid fa-users"></i></span>
              <div>
                <strong>100M+ Global High-Spending Members:</strong> Immediate access to Bonvoy, Taj InnerCircle, Hilton Honors travelers burning and earning premium points.
              </div>
            </li>
            <li>
              <span class="check-icon-circle"><i class="fa-solid fa-briefcase"></i></span>
              <div>
                <strong>Fortune 500 Consular &amp; Corporate RFPs:</strong> Automatic listing on global travel management systems (Amex GBT, BCD Travel) without hiring a global sales team.
              </div>
            </li>
          </ul>

          <div class="pillar-card-footer">
            <div class="pillar-footer-stat">
              <i class="fa-solid fa-coins"></i> ADR Premium: <strong>+15% to +25%</strong>
            </div>
            <span style="font-size: 11.5px; color: #72847c; font-weight: 600;">Over unbranded peers</span>
          </div>
        </div>

        <!-- Pillar 04: Due Diligence & Owner Traps -->
        <div class="soft-pillar-card" data-pillar-card="p4">
          <div class="pillar-card-top">
            <div class="pillar-badge-group">
              <span class="pillar-number">04</span>
              <span class="pillar-badge-tag" style="color: #b45309; background: rgba(180, 83, 9, 0.08); border-color: rgba(180, 83, 9, 0.2);">Risk &amp; Diligence</span>
            </div>
            <div class="pillar-icon-box">
              <i class="fa-solid fa-shield-halved"></i>
            </div>
          </div>

          <h3>What Owners Must Check</h3>

          <div class="pillar-insight-box" style="border-left-color: #b45309;">
            Soft brands are <strong>not free distribution</strong>. Chains charge substantial fee stacks and enforce strict quality audits. Audit all covenants before signing Term Sheets.
          </div>

          <ul class="pillar-checklist">
            <li>
              <span class="check-icon-circle warn"><i class="fa-solid fa-magnifying-glass"></i></span>
              <div>
                <strong>Selective Curation Audits:</strong> Entry is invitation-based and committee-vetted. Historical TripAdvisor scores (4.5+) and fire-life-safety codes are strictly scrutinized.
              </div>
            </li>
            <li>
              <span class="check-icon-circle warn"><i class="fa-solid fa-receipt"></i></span>
              <div>
                <strong>Total Fee Stack (8%–14% Effective Take):</strong> Royalty (3%–5%) + Marketing &amp; Tech (2%–3.5%) + Loyalty Assessment (3%–5% on member nights) + Reservation fees.
              </div>
            </li>
            <li>
              <span class="check-icon-circle warn"><i class="fa-solid fa-map-location-dot"></i></span>
              <div>
                <strong>Territory Exclusivity Radius:</strong> Ensure the chain cannot sign another collection property within your immediate competitive micro-market (e.g. 5–15 km).
              </div>
            </li>
            <li>
              <span class="check-icon-circle warn"><i class="fa-solid fa-file-contract"></i></span>
              <div>
                <strong>PIP Capex &amp; Liquidated Damages:</strong> Verify capital uplift obligations and negotiate performance exit thresholds with minimal termination penalties.
              </div>
            </li>
          </ul>

          <div class="pillar-card-footer">
            <div class="pillar-footer-stat" style="color: #b45309;">
              <i class="fa-solid fa-handshake"></i> Pre-Signing Checklist
            </div>
            <span style="font-size: 11.5px; color: #b45309; font-weight: 700;">Negotiate Fee Caps</span>
          </div>
        </div>

      </div>
    </div>

    <!-- Toolbar: Category Filters & Live Search -->
    <div class="matrix-toolbar">
      <div class="filter-pills-group" id="filterGroup">
        <button class="filter-pill active" data-filter="all">
          <i class="fa-solid fa-border-all"></i> All Collections (21)
        </button>
        <button class="filter-pill" data-filter="indian">
          <i class="fa-solid fa-flag"></i> Indian / Regional (6)
        </button>
        <button class="filter-pill" data-filter="luxury">
          <i class="fa-solid fa-crown"></i> Global Luxury Collections (7)
        </button>
        <button class="filter-pill" data-filter="upscale">
          <i class="fa-solid fa-briefcase"></i> Upscale &amp; Boutique (8)
        </button>
      </div>

      <div class="search-box-wrap">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="softSearchInput" class="search-input" placeholder="Search collection or parent brand...">
      </div>
    </div>

    <!-- =========================================================
         SECTION A: INDIAN & REGIONAL SOFT BRANDS
    ========================================================= -->
    <div class="soft-subheading" data-group-header="indian">
      <div class="soft-subheading-pill">
        <i class="fa-solid fa-flag"></i> Indian / India-Focused Soft &amp; Collection Brands
      </div>
      <div class="soft-subheading-line"></div>
    </div>

    <div class="soft-card-grid" id="indianGrid">

      <!-- 1. IHCL SeleQtions -->
      <div class="soft-brand-card" data-category="indian" data-search="ihcl seleqtions taj distinctive luxury boutique tata">
        <div class="brand-head">
          <div class="brand-head-top">
            <span class="parent-badge"><i class="fa-solid fa-hotel"></i> IHCL / Tata Group</span>
          </div>
          <h3>IHCL SeleQtions</h3>
          <div class="brand-desc-item best-for">
            <i class="fa-solid fa-bullseye"></i>
            <div><strong>Best for:</strong> Distinctive hotels with their own identity wanting Taj distribution and trusted corporate backing.</div>
          </div>
          <div class="brand-desc-item why-consider">
            <i class="fa-solid fa-sparkles"></i>
            <div><strong>Why consider:</strong> Strong domestic demand and named recognition without full standardized Taj physical rigidity.</div>
          </div>
        </div>
        <div class="brand-divider"></div>
        <div class="brand-section-title"><i class="fa-solid fa-circle-check"></i> What to Check</div>
        <ul class="brand-list">
          <li>Acceptance criteria and curation committee review process.</li>
          <li>Standards expected vs full Taj institutional manuals.</li>
          <li>Capex uplift and FF&amp;E modernization expectations.</li>
          <li>Tata NeuPass &amp; InnerCircle distribution contribution.</li>
        </ul>
        <div class="brand-section-title red"><i class="fa-solid fa-triangle-exclamation"></i> Red Flags &amp; Watchouts</div>
        <ul class="brand-warning">
          <li>Assuming SeleQtions means lower quality standards (it maintains high luxury SLAs).</li>
          <li>Skipping mandatory preliminary site visit and technical audit by IHCL project team.</li>
        </ul>
      </div>

      <!-- 2. amã Stays & Trails -->
      <div class="soft-brand-card" data-category="indian" data-search="ama stays trails ihcl bungalows plantation heritage homes homestays">
        <div class="brand-head">
          <div class="brand-head-top">
            <span class="parent-badge"><i class="fa-solid fa-hotel"></i> IHCL / Tata Group</span>
          </div>
          <h3>amã Stays &amp; Trails</h3>
          <div class="brand-desc-item best-for">
            <i class="fa-solid fa-bullseye"></i>
            <div><strong>Best for:</strong> Bungalows, plantation estates, heritage villas, and experiential micro-properties (3–15 keys).</div>
          </div>
          <div class="brand-desc-item why-consider">
            <i class="fa-solid fa-sparkles"></i>
            <div><strong>Why consider:</strong> Allows boutique scale while benefiting from Taj digital distribution, concierge curation, and premium rates.</div>
          </div>
        </div>
        <div class="brand-divider"></div>
        <div class="brand-section-title"><i class="fa-solid fa-circle-check"></i> What to Check</div>
        <ul class="brand-list">
          <li>Minimum property scale, bedroom configurations, and private amenities.</li>
          <li>Curation criteria covering location story and heritage authenticity.</li>
          <li>Distribution mechanics, housekeeping SLAs, and revenue-sharing splits.</li>
          <li>Operating standards and on-site host training protocols.</li>
        </ul>
        <div class="brand-section-title red"><i class="fa-solid fa-triangle-exclamation"></i> Red Flags &amp; Watchouts</div>
        <ul class="brand-warning">
          <li>Attempting to force a generic urban commercial hotel into amã villa positioning.</li>
          <li>Underestimating specialized operational cost structures for remote micro-estates.</li>
        </ul>
      </div>

      <!-- 3. ITC Mementos -->
      <div class="soft-brand-card" data-category="indian" data-search="itc mementos luxury experiential destination resorts palaces">
        <div class="brand-head">
          <div class="brand-head-top">
            <span class="parent-badge"><i class="fa-solid fa-hotel"></i> ITC Hotels</span>
          </div>
          <h3>ITC Mementos</h3>
          <div class="brand-desc-item best-for">
            <i class="fa-solid fa-bullseye"></i>
            <div><strong>Best for:</strong> Premium experiential, sprawling destination resorts, and luxury collection hotels with strong sense of place.</div>
          </div>
          <div class="brand-desc-item why-consider">
            <i class="fa-solid fa-sparkles"></i>
            <div><strong>Why consider:</strong> Brand allows differentiated identity within ITC's luxury hospitality framework and wedding demand engine.</div>
          </div>
        </div>
        <div class="brand-divider"></div>
        <div class="brand-section-title"><i class="fa-solid fa-circle-check"></i> What to Check</div>
        <ul class="brand-list">
          <li>Acceptance criteria regarding land parcels, public realm, and banquet scale.</li>
          <li>Capex obligations for luxury finishes and landscape grandeur.</li>
          <li>Brand operating standards and signature culinary concepts.</li>
          <li>Club ITC loyalty contribution and direct reservation share.</li>
        </ul>
        <div class="brand-section-title red"><i class="fa-solid fa-triangle-exclamation"></i> Red Flags &amp; Watchouts</div>
        <ul class="brand-warning">
          <li>Underestimating ITC quality benchmarks and culinary audit requirements.</li>
        </ul>
      </div>

      <!-- 4. ITC Storii -->
      <div class="soft-brand-card" data-category="indian" data-search="itc storii boutique heritage story experiential storytelling">
        <div class="brand-head">
          <div class="brand-head-top">
            <span class="parent-badge"><i class="fa-solid fa-hotel"></i> ITC Hotels</span>
          </div>
          <h3>ITC Storii</h3>
          <div class="brand-desc-item best-for">
            <i class="fa-solid fa-bullseye"></i>
            <div><strong>Best for:</strong> Boutique hotels (15–50 rooms) in heritage, wilderness, and experiential leisure destinations.</div>
          </div>
          <div class="brand-desc-item why-consider">
            <i class="fa-solid fa-sparkles"></i>
            <div><strong>Why consider:</strong> Purpose-built for story-led properties seeking national distribution without losing their intimate identity.</div>
          </div>
        </div>
        <div class="brand-divider"></div>
        <div class="brand-section-title"><i class="fa-solid fa-circle-check"></i> What to Check</div>
        <ul class="brand-list">
          <li>Property architectural narrative and fit with Storii storytelling pillars.</li>
          <li>Brand approval process and experiential program design.</li>
          <li>Marketing, PR, and digital distribution contribution.</li>
        </ul>
        <div class="brand-section-title red"><i class="fa-solid fa-triangle-exclamation"></i> Red Flags &amp; Watchouts</div>
        <ul class="brand-warning">
          <li>Generic or non-differentiated commercial assets usually will not fit.</li>
        </ul>
      </div>

      <!-- 5. WelcomHeritage -->
      <div class="soft-brand-card" data-category="indian" data-search="welcomheritage itc jodhpur heritage palaces forts havelis estates">
        <div class="brand-head">
          <div class="brand-head-top">
            <span class="parent-badge"><i class="fa-solid fa-hotel"></i> ITC &amp; Jodhpur Royals</span>
          </div>
          <h3>WelcomHeritage</h3>
          <div class="brand-desc-item best-for">
            <i class="fa-solid fa-bullseye"></i>
            <div><strong>Best for:</strong> Genuine heritage properties including historic palaces, royal forts, grand havelis, and colonial plantation estates.</div>
          </div>
          <div class="brand-desc-item why-consider">
            <i class="fa-solid fa-sparkles"></i>
            <div><strong>Why consider:</strong> India's pioneer heritage collection with deep conservation expertise, restoration support, and heritage tourism pull.</div>
          </div>
        </div>
        <div class="brand-divider"></div>
        <div class="brand-section-title"><i class="fa-solid fa-circle-check"></i> What to Check</div>
        <ul class="brand-list">
          <li>Heritage authentication and historical provenance documentation.</li>
          <li>Restoration standards versus modern guest comfort MEP infrastructure.</li>
          <li>Inbound international heritage traveler marketing reach.</li>
        </ul>
        <div class="brand-section-title red"><i class="fa-solid fa-triangle-exclamation"></i> Red Flags &amp; Watchouts</div>
        <ul class="brand-warning">
          <li>Modern contemporary new builds generally will not qualify under heritage guidelines.</li>
        </ul>
      </div>

      <!-- 6. CGH Earth-style Experiential -->
      <div class="soft-brand-card" data-category="indian" data-search="cgh earth experiential eco luxury wellness responsible tourism sustainability">
        <div class="brand-head">
          <div class="brand-head-top">
            <span class="parent-badge"><i class="fa-solid fa-hotel"></i> CGH Earth Group</span>
          </div>
          <h3>CGH Earth-style Experiential</h3>
          <div class="brand-desc-item best-for">
            <i class="fa-solid fa-bullseye"></i>
            <div><strong>Best for:</strong> Authentic experiential, responsible tourism, eco-sanctuaries, Ayurveda wellness, and wildlife conservation retreats.</div>
          </div>
          <div class="brand-desc-item why-consider">
            <i class="fa-solid fa-sparkles"></i>
            <div><strong>Why consider:</strong> Unmatched credibility among high-spending European and international travelers seeking regenerative tourism.</div>
          </div>
        </div>
        <div class="brand-divider"></div>
        <div class="brand-section-title"><i class="fa-solid fa-circle-check"></i> What to Check</div>
        <ul class="brand-list">
          <li>Zero single-use plastic, local sourcing, and sustainable architectural requirements.</li>
          <li>Operating philosophy alignment (no loud commercial banquet DJ culture).</li>
          <li>Inbound direct European wellness distribution reach.</li>
        </ul>
        <div class="brand-section-title red"><i class="fa-solid fa-triangle-exclamation"></i> Red Flags &amp; Watchouts</div>
        <ul class="brand-warning">
          <li>Conventional volume-driven operators cannot adapt to this strict operating philosophy.</li>
        </ul>
      </div>

    </div>

    <!-- =========================================================
         SECTION B: INTERNATIONAL SOFT BRANDS
    ========================================================= -->
    <div class="soft-subheading" data-group-header="international">
      <div class="soft-subheading-pill">
        <i class="fa-solid fa-globe"></i> International Soft &amp; Collection Brands
      </div>
      <div class="soft-subheading-line"></div>
    </div>

    <div class="soft-card-grid" id="intlGrid">

      <!-- 7. Marriott Autograph Collection -->
      <div class="soft-brand-card" data-category="luxury" data-search="marriott autograph collection luxury independent boutique bonvoy">
        <div class="brand-head">
          <div class="brand-head-top">
            <span class="parent-badge"><i class="fa-solid fa-globe"></i> Marriott International</span>
          </div>
          <h3>Marriott Autograph Collection</h3>
          <div class="brand-desc-item best-for">
            <i class="fa-solid fa-bullseye"></i>
            <div><strong>Best for:</strong> Upper-upscale to luxury independent hotels with bold design, rich backstory, and strong sense of place.</div>
          </div>
          <div class="brand-desc-item why-consider">
            <i class="fa-solid fa-sparkles"></i>
            <div><strong>Why consider:</strong> The global benchmark soft brand delivering massive Marriott Bonvoy (200M+ members) booking volumes.</div>
          </div>
        </div>
        <div class="brand-divider"></div>
        <div class="brand-section-title"><i class="fa-solid fa-circle-check"></i> What to Check</div>
        <ul class="brand-list">
          <li>Acceptance criteria (requires approval by Marriott Global Design board).</li>
          <li>Property Improvement Plan (PIP) capex and MEP technical standards.</li>
          <li>Bonvoy system contribution and total fee overhead stack.</li>
          <li>Territorial exclusivity radius covenants.</li>
        </ul>
        <div class="brand-section-title red"><i class="fa-solid fa-triangle-exclamation"></i> Red Flags &amp; Watchouts</div>
        <ul class="brand-warning">
          <li>Generic or cookie-cutter hotels are virtually never accepted.</li>
        </ul>
      </div>

      <!-- 8. Marriott Tribute Portfolio -->
      <div class="soft-brand-card" data-category="upscale" data-search="marriott tribute portfolio boutique upscale bonvoy vibrant">
        <div class="brand-head">
          <div class="brand-head-top">
            <span class="parent-badge"><i class="fa-solid fa-globe"></i> Marriott International</span>
          </div>
          <h3>Marriott Tribute Portfolio</h3>
          <div class="brand-desc-item best-for">
            <i class="fa-solid fa-bullseye"></i>
            <div><strong>Best for:</strong> Characterful upscale independent boutique hotels with vibrant social spaces and community spirit.</div>
          </div>
          <div class="brand-desc-item why-consider">
            <i class="fa-solid fa-sparkles"></i>
            <div><strong>Why consider:</strong> More accessible entry threshold than Autograph Collection while retaining full independent brand personality.</div>
          </div>
        </div>
        <div class="brand-divider"></div>
        <div class="brand-section-title"><i class="fa-solid fa-circle-check"></i> What to Check</div>
        <ul class="brand-list">
          <li>Acceptance criteria and room footprint guidelines.</li>
          <li>Brand design standards vs current hotel interior specs.</li>
          <li>Bonvoy channel direct booking access and reservation fees.</li>
        </ul>
        <div class="brand-section-title red"><i class="fa-solid fa-triangle-exclamation"></i> Red Flags &amp; Watchouts</div>
        <ul class="brand-warning">
          <li>Don't assume easier entry criteria means low quality assurance standards.</li>
        </ul>
      </div>

      <!-- 9. The Luxury Collection (Marriott) -->
      <div class="soft-brand-card" data-category="luxury" data-search="the luxury collection marriott ultra luxury palaces landmark iconic bonvoy">
        <div class="brand-head">
          <div class="brand-head-top">
            <span class="parent-badge"><i class="fa-solid fa-globe"></i> Marriott International</span>
          </div>
          <h3>The Luxury Collection</h3>
          <div class="brand-desc-item best-for">
            <i class="fa-solid fa-bullseye"></i>
            <div><strong>Best for:</strong> World-renowned hotels with authentic luxury heritage, iconic architecture, and celebrated destination character.</div>
          </div>
          <div class="brand-desc-item why-consider">
            <i class="fa-solid fa-sparkles"></i>
            <div><strong>Why consider:</strong> Marriott's most prestigious soft luxury collection with sovereign international ADR command.</div>
          </div>
        </div>
        <div class="brand-divider"></div>
        <div class="brand-section-title"><i class="fa-solid fa-circle-check"></i> What to Check</div>
        <ul class="brand-list">
          <li>Ultra-luxury global benchmarking and mystery audit scorecards.</li>
          <li>Heritage, cultural, and destination storytelling documentation.</li>
          <li>Bespoke luxury service standards (butler service, concierge certification).</li>
        </ul>
        <div class="brand-section-title red"><i class="fa-solid fa-triangle-exclamation"></i> Red Flags &amp; Watchouts</div>
        <ul class="brand-warning">
          <li>Pretender luxury assets without genuine pedigree will not pass global screening.</li>
        </ul>
      </div>

      <!-- 10. Hilton Curio Collection -->
      <div class="soft-brand-card" data-category="luxury" data-search="hilton curio collection luxury upscale honors independent">
        <div class="brand-head">
          <div class="brand-head-top">
            <span class="parent-badge"><i class="fa-solid fa-globe"></i> Hilton Worldwide</span>
          </div>
          <h3>Hilton Curio Collection</h3>
          <div class="brand-desc-item best-for">
            <i class="fa-solid fa-bullseye"></i>
            <div><strong>Best for:</strong> Upscale to luxury independent hotels seeking Hilton's global commercial engine and Honors loyalty power.</div>
          </div>
          <div class="brand-desc-item why-consider">
            <i class="fa-solid fa-sparkles"></i>
            <div><strong>Why consider:</strong> Keeps 100% of hotel name and identity while unlocking Hilton Honors (180M+ members) corporate reservations.</div>
          </div>
        </div>
        <div class="brand-divider"></div>
        <div class="brand-section-title"><i class="fa-solid fa-circle-check"></i> What to Check</div>
        <ul class="brand-list">
          <li>Acceptance criteria and property uniqueness audit.</li>
          <li>PIP requirements including Hilton Digital Key and IT network specs.</li>
          <li>Hilton Honors contribution and GDS booking fees.</li>
          <li>Territorial radius exclusivity terms.</li>
        </ul>
        <div class="brand-section-title red"><i class="fa-solid fa-triangle-exclamation"></i> Red Flags &amp; Watchouts</div>
        <ul class="brand-warning">
          <li>Generic upscale business hotels without authentic design hooks rarely qualify.</li>
        </ul>
      </div>

      <!-- 11. Hilton Tapestry Collection -->
      <div class="soft-brand-card" data-category="upscale" data-search="hilton tapestry collection upscale boutique honors flexible">
        <div class="brand-head">
          <div class="brand-head-top">
            <span class="parent-badge"><i class="fa-solid fa-globe"></i> Hilton Worldwide</span>
          </div>
          <h3>Hilton Tapestry Collection</h3>
          <div class="brand-desc-item best-for">
            <i class="fa-solid fa-bullseye"></i>
            <div><strong>Best for:</strong> Vibrant upscale independent hotels seeking a flexible and cost-effective entry into the Hilton ecosystem.</div>
          </div>
          <div class="brand-desc-item why-consider">
            <i class="fa-solid fa-sparkles"></i>
            <div><strong>Why consider:</strong> Pragmatic conversion pathway for operating properties with strong localized reputation.</div>
          </div>
        </div>
        <div class="brand-divider"></div>
        <div class="brand-section-title"><i class="fa-solid fa-circle-check"></i> What to Check</div>
        <ul class="brand-list">
          <li>Brand standards vs existing physical hotel fixtures.</li>
          <li>Fee structure and system marketing allocations.</li>
          <li>Hilton distribution channel delivery in the hotel's geographic market.</li>
        </ul>
        <div class="brand-section-title red"><i class="fa-solid fa-triangle-exclamation"></i> Red Flags &amp; Watchouts</div>
        <ul class="brand-warning">
          <li>Acceptance remains selective even with flexible positioning.</li>
        </ul>
      </div>

      <!-- 12. Hilton LXR -->
      <div class="soft-brand-card" data-category="luxury" data-search="hilton lxr hotels resorts ultra luxury iconic bespoke honors">
        <div class="brand-head">
          <div class="brand-head-top">
            <span class="parent-badge"><i class="fa-solid fa-globe"></i> Hilton Worldwide</span>
          </div>
          <h3>Hilton LXR Hotels &amp; Resorts</h3>
          <div class="brand-desc-item best-for">
            <i class="fa-solid fa-bullseye"></i>
            <div><strong>Best for:</strong> Singular luxury landmark hotels with exceptional pedigree, destination exclusivity, or legendary history.</div>
          </div>
          <div class="brand-desc-item why-consider">
            <i class="fa-solid fa-sparkles"></i>
            <div><strong>Why consider:</strong> Hilton's ultra-luxury soft brand tier offering bespoke commercial agreements and elite global recognition.</div>
          </div>
        </div>
        <div class="brand-divider"></div>
        <div class="brand-section-title"><i class="fa-solid fa-circle-check"></i> What to Check</div>
        <ul class="brand-list">
          <li>Luxury benchmark scorecards and bespoke amenity partnerships.</li>
          <li>Staffing standards, high staff-to-guest ratios, and Forbes 5-Star protocols.</li>
          <li>Brand approval timeline and executive board sign-off.</li>
        </ul>
        <div class="brand-section-title red"><i class="fa-solid fa-triangle-exclamation"></i> Red Flags &amp; Watchouts</div>
        <ul class="brand-warning">
          <li>Acceptance is ultra-selective and strictly invitation-driven.</li>
        </ul>
      </div>

      <!-- 13. Hyatt Unbound Collection -->
      <div class="soft-brand-card" data-category="luxury" data-search="hyatt unbound collection upper upscale luxury world of hyatt">
        <div class="brand-head">
          <div class="brand-head-top">
            <span class="parent-badge"><i class="fa-solid fa-globe"></i> Hyatt Hotels</span>
          </div>
          <h3>Hyatt Unbound Collection</h3>
          <div class="brand-desc-item best-for">
            <i class="fa-solid fa-bullseye"></i>
            <div><strong>Best for:</strong> Upper-upscale and luxury independent hotels with authentic historic narrative and destination magnetism.</div>
          </div>
          <div class="brand-desc-item why-consider">
            <i class="fa-solid fa-sparkles"></i>
            <div><strong>Why consider:</strong> Unlocks World of Hyatt (highest spending loyalty demographic globally) while safeguarding individual identity.</div>
          </div>
        </div>
        <div class="brand-divider"></div>
        <div class="brand-section-title"><i class="fa-solid fa-circle-check"></i> What to Check</div>
        <ul class="brand-list">
          <li>Acceptance criteria and cultural story validation.</li>
          <li>World of Hyatt member night capture expectations.</li>
          <li>Standards expectations and bespoke culinary programming.</li>
        </ul>
        <div class="brand-section-title red"><i class="fa-solid fa-triangle-exclamation"></i> Red Flags &amp; Watchouts</div>
        <ul class="brand-warning">
          <li>Generic upscale hotels rarely meet Unbound's strict curation bar.</li>
        </ul>
      </div>

      <!-- 14. JdV by Hyatt -->
      <div class="soft-brand-card" data-category="upscale" data-search="jdv by hyatt joie de vivre boutique lifestyle community vibrant">
        <div class="brand-head">
          <div class="brand-head-top">
            <span class="parent-badge"><i class="fa-solid fa-globe"></i> Hyatt Hotels</span>
          </div>
          <h3>JdV by Hyatt</h3>
          <div class="brand-desc-item best-for">
            <i class="fa-solid fa-bullseye"></i>
            <div><strong>Best for:</strong> Playful boutique lifestyle hotels deeply rooted in local neighborhood art, food, and music culture.</div>
          </div>
          <div class="brand-desc-item why-consider">
            <i class="fa-solid fa-sparkles"></i>
            <div><strong>Why consider:</strong> Accessible lifestyle collection brand tailored for energetic urban hotels catering to modern travelers.</div>
          </div>
        </div>
        <div class="brand-divider"></div>
        <div class="brand-section-title"><i class="fa-solid fa-circle-check"></i> What to Check</div>
        <ul class="brand-list">
          <li>Lifestyle positioning alignment with millennial and Gen-Z demographics.</li>
          <li>Brand operational standards and social F&amp;B guidelines.</li>
          <li>World of Hyatt integration and distribution support.</li>
        </ul>
        <div class="brand-section-title red"><i class="fa-solid fa-triangle-exclamation"></i> Red Flags &amp; Watchouts</div>
        <ul class="brand-warning">
          <li>Being lifestyle-focused does not eliminate Hyatt's strict guest safety &amp; brand audits.</li>
        </ul>
      </div>

      <!-- 15. Destination by Hyatt -->
      <div class="soft-brand-card" data-category="upscale" data-search="destination by hyatt resort leisure golf ski experiential">
        <div class="brand-head">
          <div class="brand-head-top">
            <span class="parent-badge"><i class="fa-solid fa-globe"></i> Hyatt Hotels</span>
          </div>
          <h3>Destination by Hyatt</h3>
          <div class="brand-desc-item best-for">
            <i class="fa-solid fa-bullseye"></i>
            <div><strong>Best for:</strong> Resort, leisure, golf, ski, and nature retreats with profound connection to their geographical setting.</div>
          </div>
          <div class="brand-desc-item why-consider">
            <i class="fa-solid fa-sparkles"></i>
            <div><strong>Why consider:</strong> Hyatt's specialized resort collection designed specifically for experiential vacation properties.</div>
          </div>
        </div>
        <div class="brand-divider"></div>
        <div class="brand-section-title"><i class="fa-solid fa-circle-check"></i> What to Check</div>
        <ul class="brand-list">
          <li>Resort physical attributes, recreation facilities, and wellness amenities.</li>
          <li>Seasonal revenue distribution and resort operating models.</li>
          <li>World of Hyatt leisure redemption contribution.</li>
        </ul>
        <div class="brand-section-title red"><i class="fa-solid fa-triangle-exclamation"></i> Red Flags &amp; Watchouts</div>
        <ul class="brand-warning">
          <li>Standard urban city center hotels do not qualify for this collection.</li>
        </ul>
      </div>

      <!-- 16. Accor MGallery -->
      <div class="soft-brand-card" data-category="upscale" data-search="accor mgallery boutique storytelling architecture all loyalty">
        <div class="brand-head">
          <div class="brand-head-top">
            <span class="parent-badge"><i class="fa-solid fa-globe"></i> Accor</span>
          </div>
          <h3>Accor MGallery</h3>
          <div class="brand-desc-item best-for">
            <i class="fa-solid fa-bullseye"></i>
            <div><strong>Best for:</strong> Boutique hotels (50–150 rooms) with memorable historical architecture, art, and literary storytelling.</div>
          </div>
          <div class="brand-desc-item why-consider">
            <i class="fa-solid fa-sparkles"></i>
            <div><strong>Why consider:</strong> One of Europe and APAC's most established boutique collections with strong ALL (Accor Live Limitless) loyalty capture.</div>
          </div>
        </div>
        <div class="brand-divider"></div>
        <div class="brand-section-title"><i class="fa-solid fa-circle-check"></i> What to Check</div>
        <ul class="brand-list">
          <li>Story authentication by MGallery curation team.</li>
          <li>ALL loyalty network direct booking contribution.</li>
          <li>Design standards and signature MGallery sensory rituals.</li>
        </ul>
        <div class="brand-section-title red"><i class="fa-solid fa-triangle-exclamation"></i> Red Flags &amp; Watchouts</div>
        <ul class="brand-warning">
          <li>The property's architectural narrative must be authentic, not fabricated.</li>
        </ul>
      </div>

      <!-- 17. IHG Vignette Collection -->
      <div class="soft-brand-card" data-category="luxury" data-search="ihg vignette collection luxury independent one rewards conversions">
        <div class="brand-head">
          <div class="brand-head-top">
            <span class="parent-badge"><i class="fa-solid fa-globe"></i> IHG Hotels &amp; Resorts</span>
          </div>
          <h3>IHG Vignette Collection</h3>
          <div class="brand-desc-item best-for">
            <i class="fa-solid fa-bullseye"></i>
            <div><strong>Best for:</strong> Upper-upscale and luxury independent hotels looking for international distribution while retaining individuality.</div>
          </div>
          <div class="brand-desc-item why-consider">
            <i class="fa-solid fa-sparkles"></i>
            <div><strong>Why consider:</strong> IHG's fast-expanding luxury collection offering IHG One Rewards (130M+ members) and global commercial support.</div>
          </div>
        </div>
        <div class="brand-divider"></div>
        <div class="brand-section-title"><i class="fa-solid fa-circle-check"></i> What to Check</div>
        <ul class="brand-list">
          <li>Acceptance criteria and property signature ritual commitment.</li>
          <li>IHG One Rewards corporate and luxury travel advisor (IHG Luxury &amp; Lifestyle) bookings.</li>
          <li>Conversion PIP timeline and technical specifications.</li>
        </ul>
        <div class="brand-section-title red"><i class="fa-solid fa-triangle-exclamation"></i> Red Flags &amp; Watchouts</div>
        <ul class="brand-warning">
          <li>Acceptance criteria continue to evolve rapidly as the collection scales globally.</li>
        </ul>
      </div>

      <!-- 18. Radisson Individuals -->
      <div class="soft-brand-card" data-category="upscale" data-search="radisson individuals upscale independent flexible conversion">
        <div class="brand-head">
          <div class="brand-head-top">
            <span class="parent-badge"><i class="fa-solid fa-globe"></i> Radisson Hotel Group</span>
          </div>
          <h3>Radisson Individuals</h3>
          <div class="brand-desc-item best-for">
            <i class="fa-solid fa-bullseye"></i>
            <div><strong>Best for:</strong> Four-star and above independent hotels seeking Radisson distribution while keeping their established local identity.</div>
          </div>
          <div class="brand-desc-item why-consider">
            <i class="fa-solid fa-sparkles"></i>
            <div><strong>Why consider:</strong> Highly accessible international collection brand with low conversion friction and rapid onboarding timeline.</div>
          </div>
        </div>
        <div class="brand-divider"></div>
        <div class="brand-section-title"><i class="fa-solid fa-circle-check"></i> What to Check</div>
        <ul class="brand-list">
          <li>Brand standards and fire, life &amp; safety (FLS) compliance.</li>
          <li>Radisson Rewards direct channel contribution in your target micro-market.</li>
          <li>Commercial fee structure and franchise / management terms.</li>
        </ul>
        <div class="brand-section-title red"><i class="fa-solid fa-triangle-exclamation"></i> Red Flags &amp; Watchouts</div>
        <ul class="brand-warning">
          <li>Accessible positioning does not mean substandard guest review thresholds are tolerated.</li>
        </ul>
      </div>

      <!-- 19. Wyndham Trademark Collection -->
      <div class="soft-brand-card" data-category="upscale" data-search="wyndham trademark collection midscale upscale franchised independent">
        <div class="brand-head">
          <div class="brand-head-top">
            <span class="parent-badge"><i class="fa-solid fa-globe"></i> Wyndham Hotels &amp; Resorts</span>
          </div>
          <h3>Wyndham Trademark Collection</h3>
          <div class="brand-desc-item best-for">
            <i class="fa-solid fa-bullseye"></i>
            <div><strong>Best for:</strong> Midscale and upscale independent hotels wanting Wyndham's global franchise and distribution network.</div>
          </div>
          <div class="brand-desc-item why-consider">
            <i class="fa-solid fa-sparkles"></i>
            <div><strong>Why consider:</strong> Accessible international collection with broad global reservation coverage and low fee barrier.</div>
          </div>
        </div>
        <div class="brand-divider"></div>
        <div class="brand-section-title"><i class="fa-solid fa-circle-check"></i> What to Check</div>
        <ul class="brand-list">
          <li>Brand standards and minimum room count criteria.</li>
          <li>Fee structure and franchise royalty / tech fee allocations.</li>
          <li>Wyndham Rewards distribution contribution in your market.</li>
        </ul>
        <div class="brand-section-title red"><i class="fa-solid fa-triangle-exclamation"></i> Red Flags &amp; Watchouts</div>
        <ul class="brand-warning">
          <li>Verify actual distribution uplift in your specific market before signing.</li>
        </ul>
      </div>

      <!-- 20. BW Signature Collection -->
      <div class="soft-brand-card" data-category="upscale" data-search="bw signature collection best western upscale bwh hotel group">
        <div class="brand-head">
          <div class="brand-head-top">
            <span class="parent-badge"><i class="fa-solid fa-globe"></i> BWH Hotel Group</span>
          </div>
          <h3>BW Signature Collection</h3>
          <div class="brand-desc-item best-for">
            <i class="fa-solid fa-bullseye"></i>
            <div><strong>Best for:</strong> Upscale independent hotels seeking Best Western distribution while maintaining their own unique identity.</div>
          </div>
          <div class="brand-desc-item why-consider">
            <i class="fa-solid fa-sparkles"></i>
            <div><strong>Why consider:</strong> Membership-style collection with recognized international reservation systems and competitive fees.</div>
          </div>
        </div>
        <div class="brand-divider"></div>
        <div class="brand-section-title"><i class="fa-solid fa-circle-check"></i> What to Check</div>
        <ul class="brand-list">
          <li>Brand expectations and quality assurance scorecards.</li>
          <li>Membership terms versus conventional long-term management lock-ins.</li>
          <li>Distribution support and corporate account linkages.</li>
        </ul>
        <div class="brand-section-title red"><i class="fa-solid fa-triangle-exclamation"></i> Red Flags &amp; Watchouts</div>
        <ul class="brand-warning">
          <li>Confirm distribution performance within your specific micro-market.</li>
        </ul>
      </div>

      <!-- 21. WorldHotels Collection -->
      <div class="soft-brand-card" data-category="luxury" data-search="worldhotels collection luxury crafted elite distinctive bwh independent">
        <div class="brand-head">
          <div class="brand-head-top">
            <span class="parent-badge"><i class="fa-solid fa-globe"></i> BWH Hotel Group</span>
          </div>
          <h3>WorldHotels Collection</h3>
          <div class="brand-desc-item best-for">
            <i class="fa-solid fa-bullseye"></i>
            <div><strong>Best for:</strong> Upscale to luxury independent hotels seeking international soft-brand positioning without losing operational autonomy.</div>
          </div>
          <div class="brand-desc-item why-consider">
            <i class="fa-solid fa-sparkles"></i>
            <div><strong>Why consider:</strong> Established global collection with four distinct tiers (Luxury, Elite, Crafted, Distinctive) offering global GDS &amp; loyalty integration.</div>
          </div>
        </div>
        <div class="brand-divider"></div>
        <div class="brand-section-title"><i class="fa-solid fa-circle-check"></i> What to Check</div>
        <ul class="brand-list">
          <li>Acceptance criteria for Luxury vs Elite tiers.</li>
          <li>Distribution reach and corporate GDS corporate RFP performance.</li>
          <li>Loyalty programme integration and commercial fee schedule.</li>
        </ul>
        <div class="brand-section-title red"><i class="fa-solid fa-triangle-exclamation"></i> Red Flags &amp; Watchouts</div>
        <ul class="brand-warning">
          <li>Distribution strength varies significantly across different geographies.</li>
          <li>Always verify verified performance data in your asset segment before signing.</li>
        </ul>
      </div>

    </div>

    <!-- =========================================================
         SECTION C: STRATEGIC COMPARISON FRAMEWORK
    ========================================================= -->
    <div class="soft-subheading">
      <div class="soft-subheading-pill">
        <i class="fa-solid fa-scale-balanced"></i> Strategic Comparison: Hard Brand vs Soft Brand vs Independent
      </div>
      <div class="soft-subheading-line"></div>
    </div>

    <div class="framework-table-wrapper">
      <table class="framework-table">
        <thead>
          <tr>
            <th>Evaluation Dimension</th>
            <th>Traditional Hard Brand (e.g. Marriott, Taj)</th>
            <th>Soft / Collection Brand (e.g. Autograph, SeleQtions)</th>
            <th>Pure Independent Hotel</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>Name on Building</strong></td>
            <td>Chain Brand Name (e.g. "Courtyard by Marriott")</td>
            <td>Individual Hotel Name + "by [Collection]"</td>
            <td>100% Unique Hotel Name Only</td>
          </tr>
          <tr>
            <td><strong>Interior &amp; Architectural Design</strong></td>
            <td>Strict Brand Manual Standards &amp; Prototype Specs</td>
            <td>Bespoke Design, Local Materials &amp; Curated Theme</td>
            <td>100% Owner &amp; Architect Discretion</td>
          </tr>
          <tr>
            <td><strong>F&amp;B Concept &amp; Menus</strong></td>
            <td>Standardized Brand Concepts &amp; Approved Menus</td>
            <td>Custom Local Culinary Identity &amp; Signature Bars</td>
            <td>100% Custom Concepts</td>
          </tr>
          <tr>
            <td><strong>Global Loyalty &amp; GDS Reach</strong></td>
            <td>100% Direct Chain Loyalty Engine &amp; Global RFPs</td>
            <td>100% Direct Chain Loyalty Engine &amp; Global RFPs</td>
            <td>Zero Parent Loyalty (Dependent on OTAs / Direct)</td>
          </tr>
          <tr>
            <td><strong>Brand PIP &amp; Standards CAPEX</strong></td>
            <td>High (Strict 5-7 year replacement cycles)</td>
            <td>Moderate (Focused on Safety &amp; Core Standards)</td>
            <td>Discretionary (Owner controls capex timing)</td>
          </tr>
          <tr>
            <td><strong>Exit &amp; Conversion Flexibility</strong></td>
            <td>Low (Heavy Liquidated Damages / Long Term)</td>
            <td>Moderate (Subject to Contract Termination Covenants)</td>
            <td>Instant Freedom (No franchise/brand encumbrance)</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- =========================================================
         SECTION D: OWNER GUIDANCE & DISCLAIMER BOX
    ========================================================= -->
    <div class="soft-disclaimer">
      <div class="disclaimer-icon">
        <i class="fa-solid fa-shield-halved"></i>
      </div>
      <div class="disclaimer-content">
        <h4>Important Owner Guidance on Collection Affiliations</h4>
        <p>
          Acceptance into a soft brand or collection brand is <strong>never guaranteed or automatic</strong>. Every parent hospitality group applies its own curation committee review, Property Improvement Plan (PIP) technical audit, life safety requirements, commercial fee stack, and territorial exclusion boundaries.
        </p>
        <p>
          Before executing binding letters of intent or deploying capital, obtain written commercial term sheets directly from the brand, complete comprehensive architectural due diligence, and seek specialized independent hospitality advisory and legal contract review.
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
        <span class="cta-tag"><i class="fa-solid fa-handshake-angle"></i> INDEPENDENT BRAND ADVISORY</span>
        <h3>Considering a Soft Brand Affiliation for Your Hotel Asset?</h3>
        <p>
          Our senior hotel asset managers benchmark your property's architectural distinctiveness, evaluate net fee realizations across major collections (Marriott vs Hilton vs Hyatt vs IHCL), and negotiate commercial term sheets on your behalf.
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
     7. JAVASCRIPT: AUTO-SCROLL NAV, SEARCH & CATEGORY FILTERS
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

  // 2. Synchronized sticky positions for Brand Nav
  var header = document.querySelector('.ih-header') || document.querySelector('#ihHeader');
  var brandNavWrap = document.querySelector('.brand-nav-wrap');
  function syncStickyNav() {
    var headerHeight = header ? header.getBoundingClientRect().height : 76;
    if (brandNavWrap) {
      brandNavWrap.style.top = headerHeight + 'px';
    }
  }
  window.addEventListener('scroll', syncStickyNav, { passive: true });
  window.addEventListener('resize', syncStickyNav);
  syncStickyNav();

  // 3. Framework 4-Pillar View Tabs
  var frameworkPills = document.querySelectorAll('.framework-nav-pill');
  var pillarCards = document.querySelectorAll('.soft-pillar-card');

  frameworkPills.forEach(function(pill) {
    pill.addEventListener('click', function() {
      frameworkPills.forEach(function(p) { p.classList.remove('active'); });
      this.classList.add('active');
      var selected = this.getAttribute('data-pillar');

      pillarCards.forEach(function(card) {
        var cardId = card.getAttribute('data-pillar-card');
        if (selected === 'all' || cardId === selected) {
          card.style.display = '';
        } else {
          card.style.display = 'none';
        }
      });
    });
  });

  // 4. Collection Filter Pills & Live Search
  var filterPills = document.querySelectorAll('.filter-pill');
  var cards = document.querySelectorAll('.soft-brand-card');
  var searchInput = document.getElementById('softSearchInput');
  var groupHeaders = document.querySelectorAll('[data-group-header]');

  filterPills.forEach(function(pill) {
    pill.addEventListener('click', function() {
      filterPills.forEach(function(p) { p.classList.remove('active'); });
      this.classList.add('active');
      applyFilters();
    });
  });

  if (searchInput) {
    searchInput.addEventListener('input', function() {
      applyFilters();
    });
  }

  function applyFilters() {
    var activeFilter = document.querySelector('.filter-pill.active').getAttribute('data-filter');
    var query = searchInput ? searchInput.value.toLowerCase().trim() : '';

    var visibleIndian = 0;
    var visibleIntl = 0;

    cards.forEach(function(card) {
      var category = card.getAttribute('data-category');
      var searchData = card.getAttribute('data-search') || '';
      var cardText = card.textContent.toLowerCase();

      var matchesFilter = (activeFilter === 'all') || 
                          (activeFilter === 'indian' && category === 'indian') ||
                          (activeFilter === 'luxury' && category === 'luxury') ||
                          (activeFilter === 'upscale' && category === 'upscale');

      var matchesSearch = (query === '') || searchData.includes(query) || cardText.includes(query);

      if (matchesFilter && matchesSearch) {
        card.style.display = '';
        if (category === 'indian') visibleIndian++;
        else visibleIntl++;
      } else {
        card.style.display = 'none';
      }
    });

    // Toggle Group Subheadings based on visibility
    groupHeaders.forEach(function(header) {
      var group = header.getAttribute('data-group-header');
      if (group === 'indian') {
        header.style.display = (visibleIndian > 0) ? '' : 'none';
      } else if (group === 'international') {
        header.style.display = (visibleIntl > 0) ? '' : 'none';
      }
    });
  }

})();
</script>

@endsection
