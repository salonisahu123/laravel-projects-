@extends('frontend.layouts.app')

@section('title', 'AP Tourism Policy 2025 Benefit Calculator & Advisory')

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
  --bg-page: #f5f7f5;
  --card-bg: #ffffff;
  --border-light: #e2e8e4;
  --radius-sm: 8px;
  --radius-md: 12px;
  --radius-lg: 16px;
  --transition: all 0.25s cubic-bezier(0.25, 0.8, 0.25, 1);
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
  width: min(1360px, 94%);
  margin: 0 auto;
  position: relative;
  box-sizing: border-box;
}

/* =========================================================
   HERO ROOT & FULL-BLEED BACKGROUND TO HEADER
========================================================= */
.policy-hero-root {
  position: relative;
  width: 100%;
  max-width: 100%;
  padding-top: 82px;
  background: #061912;
  overflow: hidden;
  isolation: isolate;
  border-bottom: 1px solid rgba(212, 175, 55, 0.2);
}

.hero-bg {
  position: absolute;
  inset: 0;
  background: linear-gradient(
      105deg,
      rgba(5, 26, 19, 0.95) 0%,
      rgba(7, 45, 33, 0.88) 42%,
      rgba(8, 55, 40, 0.65) 70%,
      rgba(10, 62, 46, 0.30) 100%
    ),
    url("https://img.magnific.com/free-photo/luxury-villa-with-pool-sunset-view_23-2151974409.jpg?semt=ais_hybrid&w=1200&q=80")
      center center/cover no-repeat;
  z-index: -3;
}

.hero-glow-1 {
  position: absolute;
  width: 280px;
  height: 280px;
  left: -60px;
  top: 0%;
  background: #008755;
  filter: blur(100px);
  opacity: 0.22;
  border-radius: 50%;
  pointer-events: none;
  z-index: -2;
}

.hero-glow-2 {
  position: absolute;
  width: 240px;
  height: 240px;
  right: -40px;
  bottom: 0%;
  background: #d4a737;
  filter: blur(100px);
  opacity: 0.2;
  border-radius: 50%;
  pointer-events: none;
  z-index: -2;
}

/* =========================================================
   2. PERMANENT STICKY SECONDARY NAV (BELOW SITE HEADER)
========================================================= */
.sec-nav-wrap {
  position: sticky;
  top: 20px;
  margin-bottom: 20px;
  z-index: 990;
  background: rgba(6, 28, 20, 0.94);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border-bottom: 1.5px solid rgba(212, 175, 55, 0.35);
  box-shadow: 0 4px 18px rgba(0, 0, 0, 0.35);
  padding: 7px 0;
  width: 100%;
}

.sec-nav {
  display: flex;
  gap: 7px;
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
  padding: 6px 15px;
  border-radius: 25px;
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
  gap: 6px;
  flex-shrink: 0;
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
  box-shadow: 0 3px 12px rgba(212, 175, 55, 0.4);
}

/* =========================================================
   3. HERO CONTENT (BALANCED, COMPACT & LUXURY)
========================================================= */
.policy-hero-content {
  padding: 22px 0 28px 0;
  width: 100%;
}

.policy-hero-wrapper {
  display: grid;
  grid-template-columns: 1.3fr 0.7fr;
  gap: 28px;
  align-items: center;
}

.policy-tags {
  display: flex;
  gap: 7px;
  flex-wrap: wrap;
  margin-bottom: 10px;
}

.policy-tags span {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 4px 11px;
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(212, 175, 55, 0.35);
  border-radius: 20px;
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 700;
  color: #f7e4b2;
  text-transform: uppercase;
  letter-spacing: 0.04em;
}

.policy-tags span i {
  color: var(--gold);
}

/* Compact & Balanced Hero Title */
.policy-left h1 {
  font-family: var(--font-heading);
  font-size: clamp(1.85rem, 3.2vw, 2.65rem);
  line-height: 1.15;
  font-weight: 700;
  color: #ffffff;
  margin: 0 0 8px 0;
  letter-spacing: -0.015em;
}

.policy-left h1 span {
  color: var(--gold-light);
  font-style: italic;
  display: inline;
}

.hero-gold-line {
  width: 140px;
  height: 2.5px;
  border-radius: 10px;
  margin: 0 0 12px 0;
  background: linear-gradient(90deg, #c99637, #f7de97, transparent);
}

.policy-left p {
  font-family: var(--font-body);
  font-size: 0.95rem; /* 15px */
  line-height: 1.65;
  color: rgba(255, 255, 255, 0.88);
  margin-bottom: 16px;
  max-width: 620px;
}

.policy-buttons {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
  margin-bottom: 16px;
}

.btn-policy {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 9px 18px;
  background: linear-gradient(135deg, #d4a64b, #f5d787);
  color: #121f18;
  font-family: var(--font-body);
  font-size: 13px;
  font-weight: 700;
  border-radius: 8px;
  transition: var(--transition);
  box-shadow: 0 4px 14px rgba(212, 166, 75, 0.35);
  cursor: pointer;
  border: none;
}

.btn-policy:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(212, 166, 75, 0.5);
  color: #061912;
}

.btn-policy-outline {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 8px 15px;
  background: rgba(255, 255, 255, 0.06);
  border: 1px solid rgba(255, 255, 255, 0.2);
  color: #ffffff;
  font-family: var(--font-body);
  font-size: 12.5px;
  font-weight: 600;
  border-radius: 8px;
  backdrop-filter: blur(8px);
  transition: var(--transition);
  cursor: pointer;
}

.btn-policy-outline:hover {
  background: rgba(255, 255, 255, 0.12);
  border-color: var(--gold);
  color: var(--gold-light);
  transform: translateY(-2px);
}

.policy-features {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 10px;
}

.policy-features .feature {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 8px 12px;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 8px;
  backdrop-filter: blur(8px);
}

.policy-features .feature i {
  font-size: 15px;
  color: var(--gold);
}

.policy-features .feature h4 {
  margin: 0 0 2px 0;
  font-family: var(--font-body);
  font-size: 12px;
  font-weight: 700;
  color: #ffffff;
}

.policy-features .feature span {
  font-family: var(--font-body);
  font-size: 10.5px;
  color: rgba(255, 255, 255, 0.75);
}

/* Right Visual Banner */
.policy-right {
  position: relative;
}

.policy-image-wrap {
  position: relative;
  border-radius: var(--radius-md);
  overflow: hidden;
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
  border: 1.5px solid rgba(212, 175, 55, 0.35);
  height: 200px;
}

.policy-image-wrap img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  transition: transform 0.6s ease;
}

.policy-image-wrap:hover img {
  transform: scale(1.04);
}

.float-card {
  position: absolute;
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 6px 12px;
  background: rgba(6, 25, 18, 0.88);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(212, 175, 55, 0.4);
  border-radius: 8px;
  color: #ffffff;
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.4);
}

.float-card.one {
  top: 12px;
  left: 12px;
}

.float-card.two {
  bottom: 12px;
  right: 12px;
}

.float-card .icon {
  width: 28px;
  height: 28px;
  border-radius: 6px;
  background: rgba(212, 175, 55, 0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  color: var(--gold-light);
}

.float-card h3 {
  margin: 0;
  font-family: var(--font-body);
  font-size: 11.5px;
  font-weight: 700;
}

.float-card p {
  margin: 0;
  font-family: var(--font-body);
  font-size: 10px;
  color: var(--gold-light);
}

/* =========================================================
   4. CONTENT SECTIONS
========================================================= */
#tabContentArea {
  width: 100%;
  max-width: 100%;
  box-sizing: border-box;
}

.main-section {
  padding: 28px 0 45px;
  width: 100%;
  max-width: 100%;
  box-sizing: border-box;
}

.section-head-wrap {
  margin-bottom: 18px;
}

.section-heading {
  font-family: var(--font-heading);
  font-size: clamp(1.65rem, 2.4vw, 2.15rem);
  font-weight: 700;
  color: var(--forest);
  margin: 0 0 4px 0;
  display: flex;
  align-items: center;
  gap: 8px;
  letter-spacing: -0.01em;
}

.section-lede {
  font-family: var(--font-body);
  font-size: 13.5px;
  color: var(--ink-soft);
  margin: 0;
  line-height: 1.6;
}

.grid-2 {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 16px;
  width: 100%;
  box-sizing: border-box;
}

.grid-3 {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 14px;
  width: 100%;
  box-sizing: border-box;
}

.premium-card {
  background: var(--card-bg);
  border: 1px solid var(--border-light);
  border-radius: var(--radius-md);
  padding: 18px 20px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
  position: relative;
  box-sizing: border-box;
}

.premium-card.hoverable {
  transition: var(--transition);
}

.premium-card.hoverable:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(11, 77, 59, 0.08);
  border-color: #c4d7cd;
}

.premium-card h3 {
  font-family: var(--font-heading);
  font-size: 1.35rem;
  font-weight: 700;
  color: var(--forest);
  margin: 0 0 8px 0;
  display: flex;
  align-items: center;
  gap: 6px;
  letter-spacing: -0.01em;
}

.premium-card h3 i {
  color: var(--gold-dark);
  font-size: 16px;
}

.info-list {
  list-style: none;
  padding: 0;
  margin: 0;
}

.info-list li {
  position: relative;
  padding-left: 18px;
  margin-bottom: 8px;
  font-family: var(--font-body);
  font-size: 13px;
  color: var(--ink-soft);
  line-height: 1.55;
}

.info-list li::before {
  content: "✦";
  position: absolute;
  left: 0;
  color: var(--gold);
  font-size: 11px;
}

.disclaimer-card {
  background: var(--gold-pale);
  border: 1px solid var(--gold-border);
  border-radius: var(--radius-md);
  padding: 14px 18px;
  margin-top: 18px;
  font-family: var(--font-body);
  font-size: 12.5px;
  color: var(--gold-dark);
  line-height: 1.55;
  box-sizing: border-box;
}

/* =========================================================
/* =========================================================
   OVERVIEW & POLICY HIGHLIGHTS (PDF-STYLE DOCUMENT SYSTEM)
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
  font-size: 38px;
  font-weight: 700;
  color: #fff7dd;
  margin: 0 0 10px;
  line-height: 1.15;
  letter-spacing: 0.2px;
}

.pdf-hero-subtitle {
  font-size: 15px;
  line-height: 1.6;
  color: #b7c9b5;
  max-width: 680px;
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

/* 01: 5 STEPS GRID */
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
  box-shadow: var(--shadow-sm);
  transition: var(--transition);
  display: flex;
  flex-direction: column;
}

.pdf-step-card:hover {
  transform: translateY(-2px);
  border-color: var(--gold);
  box-shadow: var(--shadow-md);
}

.pdf-step-circle {
  width: 28px;
  height: 28px;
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

/* Card 5 - Full Width Dark Green */
.pdf-step-card-wide {
  background: linear-gradient(135deg, #07261a 0%, #0d3826 100%);
  border: 1px solid rgba(212, 175, 55, 0.3);
  border-radius: 12px;
  padding: 22px 26px;
  margin-top: 18px;
  box-shadow: var(--shadow-md);
  transition: var(--transition);
}

.pdf-step-card-wide:hover {
  border-color: var(--gold);
}

.pdf-step-circle-gold {
  width: 28px;
  height: 28px;
  border-radius: 50%;
  background: #d7c98d;
  color: #07261a;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 13px;
  font-weight: 700;
  margin-bottom: 12px;
}

.pdf-step-card-wide .pdf-step-name {
  color: #ffffff;
}

.pdf-step-card-wide .pdf-step-desc {
  color: #c4d7c2;
}

/* 02: WHO IT IS FOR GRID */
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
  box-shadow: var(--shadow-sm);
  display: flex;
  align-items: flex-start;
  gap: 16px;
  transition: var(--transition);
}

.pdf-audience-card:hover {
  transform: translateY(-2px);
  border-color: var(--gold);
  box-shadow: var(--shadow-md);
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

.pdf-audience-card.full-span {
  grid-column: span 2;
}

/* 03: 3 RULES SYSTEM */
.pdf-rule-card {
  background: #ffffff;
  border: 1.5px solid var(--border-light);
  border-radius: 14px;
  padding: 24px 26px;
  box-shadow: var(--shadow-sm);
  margin-bottom: 20px;
}

.pdf-rule-header {
  font-size: 16.5px;
  font-weight: 700;
  color: var(--ink);
  margin: 0 0 16px;
}

/* Rule 1 Comparison Boxes */
.pdf-compare-boxes {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
}

.pdf-box-good {
  background: #edf7f1;
  border: 1.5px solid #c2e2cf;
  border-radius: 10px;
  padding: 16px 20px;
}

.pdf-box-tag-good {
  color: #12845a;
  font-size: 12px;
  font-weight: 700;
  margin-bottom: 4px;
}

.pdf-box-val-good {
  font-size: 15px;
  font-weight: 700;
  color: #0b4d3b;
}

.pdf-box-bad {
  background: #fdf3f2;
  border: 1.5px solid #f6cfcc;
  border-radius: 10px;
  padding: 16px 20px;
}

.pdf-box-tag-bad {
  color: #c0392b;
  font-size: 12px;
  font-weight: 700;
  margin-bottom: 4px;
}

.pdf-box-val-bad {
  font-size: 15px;
  font-weight: 700;
  color: #8c261b;
}

/* Rule 2 Split Box */
.pdf-split-route-box {
  border: 1.5px solid var(--border-light);
  border-radius: 10px;
  padding: 18px 24px;
  display: flex;
  align-items: center;
  justify-content: space-around;
  background: #fafcfb;
}

.pdf-split-item {
  font-size: 15px;
  font-weight: 700;
  color: var(--ink);
  flex: 1;
  text-align: center;
}

.pdf-or-pill {
  background: #ffffff;
  border: 1.5px solid #cfded5;
  border-radius: 999px;
  padding: 4px 14px;
  font-size: 11px;
  font-weight: 800;
  color: var(--ink-soft);
  letter-spacing: 1px;
}

.pdf-rule-subnote {
  font-size: 12.5px;
  color: var(--ink-faint);
  margin-top: 10px;
}

/* Rule 3 Timeline Bar */
.pdf-timeline-bar {
  display: grid;
  grid-template-columns: 1fr 1.35fr 1fr;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
}

.pdf-timeline-segment {
  padding: 16px 20px;
}

.pdf-timeline-segment.start,
.pdf-timeline-segment.end {
  background: #083321;
  color: #ffffff;
}

.pdf-timeline-segment.window {
  background: #d4a737;
  color: #062319;
}

.pdf-segment-tag {
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 1.2px;
  text-transform: uppercase;
  margin-bottom: 4px;
  opacity: 0.85;
}

.pdf-timeline-segment.window .pdf-segment-tag {
  color: #062319;
  opacity: 0.95;
}

.pdf-segment-text {
  font-size: 13.5px;
  font-weight: 700;
  line-height: 1.3;
}

/* 04: WHY EXPERT REVIEW (DARK GREEN CONTAINER) */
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
  font-size: 13px;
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
  transform: translateY(-2px);
  box-shadow: 0 4px 14px rgba(18, 132, 90, 0.3);
}

/* Responsive Rules */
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
    font-size: 28px;
  }
  .pdf-steps-grid {
    grid-template-columns: 1fr;
  }
  .pdf-audience-grid {
    grid-template-columns: 1fr;
  }
  .pdf-audience-card.full-span {
    grid-column: span 1;
  }
  .pdf-compare-boxes {
    grid-template-columns: 1fr;
  }
  .pdf-timeline-bar {
    grid-template-columns: 1fr;
  }
  .pdf-split-route-box {
    flex-direction: column;
    gap: 12px;
  }
  .pdf-expert-container {
    padding: 26px 20px;
  }
}

/* =========================================================
   SUCCESS STORIES SECTION (MATCHING WIREFRAME / PDF STYLE)
========================================================= */
.pdf-success-stories {
  margin-top: 55px;
  padding-top: 36px;
  border-top: 1px solid #dce8e1;
}

.pdf-stories-header {
  margin-bottom: 24px;
}

.pdf-stories-title {
  font-family: var(--font-heading);
  font-size: 32px;
  font-weight: 700;
  color: var(--ink);
  margin: 0 0 6px;
  letter-spacing: 0.2px;
}

.pdf-stories-subtitle {
  font-size: 14px;
  color: var(--ink-soft);
  margin: 0;
}

.pdf-stories-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 22px;
}

.pdf-story-card {
  background: #ffffff;
  border: 1.5px solid var(--border-light);
  border-radius: 14px;
  overflow: hidden;
  box-shadow: var(--shadow-sm);
  display: flex;
  flex-direction: column;
  transition: var(--transition);
}

.pdf-story-card:hover {
  transform: translateY(-4px);
  border-color: var(--gold);
  box-shadow: 0 12px 28px rgba(6, 35, 25, 0.08);
}

.pdf-story-img-wrap {
  width: 100%;
  height: 185px;
  background: #e2ede6;
  position: relative;
  overflow: hidden;
}

.pdf-story-img-wrap img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.4s ease;
}

.pdf-story-card:hover .pdf-story-img-wrap img {
  transform: scale(1.04);
}

.pdf-story-body {
  padding: 20px 22px 22px;
  display: flex;
  flex-direction: column;
  flex: 1;
}

.pdf-story-name {
  font-family: var(--font-heading);
  font-size: 20px;
  font-weight: 700;
  color: var(--forest);
  margin: 0 0 4px;
  line-height: 1.25;
}

.pdf-story-meta {
  font-size: 12px;
  font-weight: 600;
  color: var(--ink-faint);
  margin: 0 0 16px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.pdf-story-metrics {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 10px;
  margin-bottom: 16px;
}

.pdf-metric-pill {
  background: #f4f8f5;
  border: 1px solid #dce8e1;
  border-radius: 8px;
  padding: 10px 12px;
  text-align: center;
}

.pdf-metric-val {
  font-size: 17px;
  font-weight: 800;
  color: var(--forest);
  line-height: 1.1;
  margin-bottom: 3px;
  font-family: 'Plus Jakarta Sans', sans-serif;
}

.pdf-metric-label {
  font-size: 10.5px;
  font-weight: 600;
  color: var(--ink-soft);
  text-transform: uppercase;
  letter-spacing: 0.4px;
}

.pdf-story-quote {
  font-size: 12.5px;
  line-height: 1.55;
  color: #3f4e46;
  font-style: italic;
  margin: 0;
  padding-top: 14px;
  border-top: 1px dashed #e2ede6;
  flex: 1;
}

.pdf-story-author {
  font-size: 11px;
  font-weight: 700;
  color: var(--forest);
  font-style: normal;
  display: block;
  margin-top: 6px;
}

/* Bottom "Check before you file" card */
.pdf-check-card {
  background: #ffffff;
  border: 1.5px solid var(--border-light);
  border-radius: 14px;
  padding: 22px 28px;
  margin-top: 26px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 20px;
  box-shadow: var(--shadow-sm);
}

.pdf-check-left h4 {
  font-family: var(--font-heading);
  font-size: 22px;
  font-weight: 700;
  color: var(--forest);
  margin: 0 0 4px;
}

.pdf-check-left p {
  font-size: 13.5px;
  color: var(--ink-soft);
  margin: 0;
}

.pdf-check-btn {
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
  border: none;
  cursor: pointer;
}

.pdf-check-btn:hover {
  background: #12845a;
  transform: translateY(-2px);
  box-shadow: 0 4px 14px rgba(18, 132, 90, 0.3);
}

@media (max-width: 991px) {
  .pdf-stories-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 680px) {
  .pdf-stories-grid {
    grid-template-columns: 1fr;
  }
  .pdf-check-card {
    flex-direction: column;
    align-items: flex-start;
  }
  .pdf-check-btn {
    width: 100%;
    justify-content: center;
  }
}

/* =========================================================
   5. CALCULATOR (ORGANIZED 4-FIELDS LAYOUT)
========================================================= */
.calc-grid {
  display: grid;
  grid-template-columns: 460px 1fr;
  gap: 20px;
  align-items: start;
  width: 100%;
  box-sizing: border-box;
}

.field {
  display: flex;
  flex-direction: column;
  gap: 4px;
  margin-bottom: 12px;
}

.field label {
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 700;
  color: #55625a;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  display: flex;
  align-items: center;
  gap: 4px;
}

.info-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 13px;
  height: 13px;
  border-radius: 50%;
  border: 1px solid #bba373;
  color: #97732a;
  font-size: 8.5px;
  font-weight: 700;
  cursor: help;
}

.field .subtext {
  font-family: var(--font-body);
  font-size: 10.5px;
  color: var(--ink-faint);
}

.form-control, .field input, .field select {
  width: 100%;
  padding: 9px 12px;
  font-family: var(--font-body);
  font-size: 13.5px;
  border: 1px solid #d8e2dc;
  border-radius: 8px;
  background: #fbfdfc;
  color: var(--ink);
  transition: var(--transition);
  box-sizing: border-box;
}

.field input:focus, .field select:focus {
  outline: none;
  border-color: var(--forest);
  background: #ffffff;
  box-shadow: 0 0 0 3px rgba(11, 77, 59, 0.12);
}

.route-toggle {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 5px;
  background: #edf3ef;
  padding: 3px;
  border-radius: 8px;
  width: 100%;
  box-sizing: border-box;
}

.route-btn {
  padding: 7px 4px;
  text-align: center;
  font-family: var(--font-body);
  font-size: 11.5px;
  font-weight: 700;
  border-radius: 6px;
  color: var(--ink-soft);
  cursor: pointer;
  transition: var(--transition);
}

.route-btn.active {
  background: var(--forest);
  color: #ffffff;
}

.route-note {
  font-family: var(--font-body);
  font-size: 11.5px;
  color: var(--gold-dark);
  background: var(--gold-pale);
  padding: 7px 10px;
  border-radius: 6px;
  margin-top: 6px;
  border: 1px solid var(--gold-border);
  box-sizing: border-box;
  line-height: 1.45;
}

.category-preview {
  margin-top: 6px;
  padding: 7px 10px;
  background: var(--forest-soft);
  border: 1px solid #d3e5dc;
  border-radius: 6px;
  font-family: var(--font-body);
  font-size: 11.5px;
  color: var(--forest-dark);
  box-sizing: border-box;
  line-height: 1.45;
}

.checkbox-row {
  display: flex;
  align-items: flex-start;
  gap: 8px;
  margin-bottom: 8px;
  font-family: var(--font-body);
  font-size: 12px;
  color: var(--ink-soft);
  line-height: 1.45;
}

.checkbox-row input {
  margin-top: 2px;
  accent-color: var(--forest);
}

.btn-primary {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 100%;
  padding: 12px 18px;
  background: var(--forest);
  color: #ffffff;
  font-family: var(--font-body);
  font-size: 14px;
  font-weight: 700;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: var(--transition);
  box-shadow: 0 4px 12px rgba(11, 77, 59, 0.2);
  box-sizing: border-box;
}

.btn-primary:hover {
  background: var(--forest-dark);
  transform: translateY(-1px);
}

/* Right Sticky Report */
.report-sticky {
  position: sticky;
  top: 130px;
}

.report-placeholder {
  text-align: center;
  padding: 35px 20px;
  color: var(--ink-faint);
}

.report-placeholder .ph-icon {
  font-size: 40px;
  color: #adc5b9;
  margin-bottom: 10px;
}

.report-box {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.kpi-row {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 10px;
}

.kpi-card {
  background: var(--forest-pale);
  border: 1px solid #d3e7dc;
  border-radius: 10px;
  padding: 12px 14px;
  box-sizing: border-box;
}

.kpi-card.gold {
  background: var(--gold-pale);
  border-color: var(--gold-border);
}

.kpi-card label {
  font-family: var(--font-body);
  font-size: 10px;
  font-weight: 700;
  color: var(--ink-faint);
  text-transform: uppercase;
  letter-spacing: 0.04em;
}

.kpi-card .val {
  font-family: var(--font-heading);
  font-size: 1.65rem;
  font-weight: 700;
  color: var(--forest);
  line-height: 1.1;
  margin-top: 3px;
}

.kpi-card.gold .val {
  color: var(--gold-dark);
}

/* =========================================================
   6. TABLES & ACCORDIONS
========================================================= */
.table-wrap {
  overflow-x: auto;
  border: 1px solid var(--border-light);
  border-radius: var(--radius-sm);
  background: #ffffff;
  margin-bottom: 16px;
  width: 100%;
  box-sizing: border-box;
}

table {
  width: 100%;
  border-collapse: collapse;
  font-family: var(--font-body);
  font-size: 13px;
}

thead th {
  background: #f4f8f5;
  color: var(--forest-dark);
  font-weight: 700;
  font-size: 11px;
  text-transform: uppercase;
  letter-spacing: 0.03em;
  padding: 9px 12px;
  text-align: left;
  border-bottom: 2px solid var(--border-light);
  white-space: nowrap;
}

tbody td {
  padding: 9px 12px;
  border-bottom: 1px solid #edf1ee;
  color: var(--ink);
}

tbody tr:hover {
  background: #fbfdfc;
}

.table-title {
  font-family: var(--font-heading);
  font-size: 1.35rem;
  font-weight: 700;
  color: var(--forest);
  margin: 16px 0 4px 0;
  letter-spacing: -0.01em;
}

.table-sub {
  font-family: var(--font-body);
  font-size: 11.5px;
  color: var(--ink-faint);
  margin-bottom: 8px;
}

.accordion-item {
  border: 1px solid var(--border-light);
  border-radius: 8px;
  margin-bottom: 8px;
  background: #ffffff;
  overflow: hidden;
  width: 100%;
  box-sizing: border-box;
}

.accordion-header {
  padding: 11px 15px;
  font-family: var(--font-body);
  font-size: 13.5px;
  font-weight: 700;
  color: var(--ink);
  cursor: pointer;
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: #ffffff;
  box-sizing: border-box;
}

.accordion-header:hover {
  color: var(--forest);
}

.accordion-header i {
  color: var(--gold);
  transition: transform 0.25s ease;
}

.accordion-item.active .accordion-header i {
  transform: rotate(180deg);
}

.accordion-body {
  display: none;
  padding: 0 15px 12px;
  font-family: var(--font-body);
  font-size: 13px;
  color: var(--ink-soft);
  line-height: 1.6;
  border-top: 1px solid #f1f5f2;
  padding-top: 10px;
  box-sizing: border-box;
}

.accordion-item.active .accordion-body {
  display: block;
}

/* =========================================================
   7. EXPERT REVIEW SECTION
========================================================= */
.expert-value .num {
  font-family: var(--font-heading);
  font-size: 1.85rem;
  font-weight: 700;
  color: var(--gold);
  line-height: 1;
  margin-bottom: 4px;
}

.ca-card {
  margin-top: 18px;
  background: linear-gradient(135deg, #07261c, #0b4d3b);
  border: 1px solid var(--gold);
  border-radius: var(--radius-md);
  padding: 22px 26px;
  color: #ffffff;
  box-shadow: 0 8px 24px rgba(11, 77, 59, 0.15);
  box-sizing: border-box;
}

.ca-card h3 {
  font-family: var(--font-heading);
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--gold-light);
  margin: 0 0 4px 0;
  letter-spacing: -0.01em;
}

.ca-card .ca-sub {
  font-family: var(--font-body);
  font-size: 12.5px;
  color: #e3ebd6;
  font-weight: 600;
  margin-bottom: 10px;
}

.ca-card p {
  font-family: var(--font-body);
  color: rgba(255, 255, 255, 0.88);
  font-size: 13.5px;
  max-width: 650px;
  line-height: 1.6;
}

.ca-actions {
  display: flex;
  gap: 10px;
  margin: 14px 0 10px;
  flex-wrap: wrap;
}

.ca-actions a {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 7px 16px;
  background: rgba(255, 255, 255, 0.1);
  border: 1px solid rgba(212, 175, 55, 0.4);
  border-radius: 20px;
  color: #ffffff;
  font-family: var(--font-body);
  font-size: 12px;
  font-weight: 700;
  transition: var(--transition);
}

.ca-actions a:hover {
  background: var(--gold);
  color: #061912;
  border-color: var(--gold);
}

.ca-footnote {
  font-family: var(--font-body);
  font-size: 11px;
  color: rgba(255, 255, 255, 0.65);
}

/* =========================================================
   RESPONSIVE
========================================================= */
@media (max-width: 1024px) {
  .policy-hero-root {
    padding-top: 80px;
  }
  .sec-nav-wrap {
    top: 75px;
  }
  .policy-hero-wrapper {
    grid-template-columns: 1fr;
    text-align: center;
  }
  .policy-tags, .policy-buttons, .hero-gold-line, .policy-features {
    justify-content: center;
    margin-left: auto;
    margin-right: auto;
  }
  .policy-left p {
    margin-left: auto;
    margin-right: auto;
  }
  .policy-features {
    grid-template-columns: 1fr;
  }
  .calc-grid {
    grid-template-columns: 1fr;
  }
  .grid-2, .grid-3 {
    grid-template-columns: 1fr;
  }
  .report-sticky {
    position: static;
  }
  .float-card.one { left: 10px; top: 10px; }
  .float-card.two { right: 10px; bottom: 10px; }
}

@media (max-width: 768px) {
  .policy-hero-root {
    padding-top: 82px;
  }
  .sec-nav-wrap {
    top: 80px;
  }
  .policy-left h1 {
    font-size: 1.75rem !important;
  }
  .policy-left p {
    font-size: 0.9rem !important;
  }
}
</style>

<!-- =========================================================
     HERO ROOT: FULL-BLEED BANNER EXTENDING ALL THE WAY TO HEADER
========================================================= -->
<div class="policy-hero-root">
  <div class="hero-bg"></div>
  <div class="hero-glow-1"></div>
  <div class="hero-glow-2"></div>

  <!-- =========================================================
       1. PERMANENT SECONDARY NAV (STICKY UNDER SITE HEADER)
  ========================================================= -->
  <div class="sec-nav-wrap">
    <div class="container">
      <div class="sec-nav" id="secNav">
        <div class="sec-nav-item active" data-section="overview"><i class="fa-solid fa-compass"></i> Overview</div>
        <div class="sec-nav-item" data-section="calculator"><i class="fa-solid fa-calculator"></i> Policy Calculator</div>
        <div class="sec-nav-item" data-section="apt"><i class="fa-solid fa-landmark"></i> APT Policy 2025</div>
        <div class="sec-nav-item" data-section="tables"><i class="fa-solid fa-table-cells"></i> Policy Tables</div>
        <div class="sec-nav-item" data-section="eligibility"><i class="fa-solid fa-circle-check"></i> Eligibility</div>
        <div class="sec-nav-item" data-section="documents"><i class="fa-solid fa-folder-open"></i> Documents</div>
        <div class="sec-nav-item" data-section="mistakes"><i class="fa-solid fa-triangle-exclamation"></i> Mistakes &amp; FAQ</div>
        <div class="sec-nav-item" data-section="expert"><i class="fa-solid fa-user-tie"></i> Expert Review</div>
      </div>
    </div>
  </div>

  <!-- =========================================================
       2. HERO BANNER CONTENT (BALANCED, ATTRACTIVE & LUXURY)
  ========================================================= -->
  <section class="policy-hero-content" id="policyHeroBanner">
    <div class="container">
      <div class="policy-hero-wrapper">
        
        <!-- Left Content -->
        <div class="policy-left">
          <div class="policy-tags">
            <span><i class="fa-solid fa-money-bill-wave"></i> Capital Subsidy (15%–20%)</span>
            <span><i class="fa-solid fa-route"></i> IPA Route</span>
            <span><i class="fa-solid fa-circle-check"></i> Statutory Eligibility</span>
          </div>

          <h1>
            Estimate Your
            <span>AP Tourism Policy 2025</span>
            Benefit Before Filing.
          </h1>

          <div class="hero-gold-line"></div>

          <p>
            Calculate eligible capex, subsidy limits, IPA route incentives, employment quota and required statutory documents under <strong>AP Tourism Policy 2025.</strong>
          </p>


          <!-- Trust Features -->
          <div class="policy-features">
            <div class="feature">
              <i class="fa-solid fa-shield-halved"></i>
              <div>
                <h4>Government Guidance</h4>
                <span>Research Based</span>
              </div>
            </div>
            <div class="feature">
              <i class="fa-solid fa-chart-column"></i>
              <div>
                <h4>Capex Audit</h4>
                <span>Eligibility Checked</span>
              </div>
            </div>
            <div class="feature">
              <i class="fa-solid fa-file-signature"></i>
              <div>
                <h4>Document Checklist</h4>
                <span>Pre-Filing Verification</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Visual Banner Card -->
        <div class="policy-right">
          <div class="policy-image-wrap">
            <img src="https://img.magnific.com/free-photo/luxury-villa-with-pool-sunset-view_23-2151974409.jpg?semt=ais_hybrid&w=740&q=80" alt="AP Tourism Resort">
            
            <div class="float-card one">
              <div class="icon"><i class="fa-solid fa-coins"></i></div>
              <div>
                <h3>Capital Subsidy</h3>
                <p>15%–20% Direct Sanction</p>
              </div>
            </div>

            <div class="float-card two">
              <div class="icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
              <div>
                <h3>365-Day Window</h3>
                <p>Post Commercial Bill</p>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

</div> <!-- End .policy-hero-root -->

<!-- =========================================================
     3. TABBED CONTENT CONTAINER
========================================================= -->
<main id="tabContentArea">

<!-- ===================== 1. OVERVIEW ===================== -->
<section id="sec-overview" class="main-section">
  <div class="container">
    <div class="pdf-overview-container">

      <!-- =========================================================
           TOP HERO HEADER (DARK GREEN CARD WITH 4 JUMP PILLS)
      ========================================================= -->
      <div class="pdf-hero-header">
        <span class="pdf-hero-badge">
          <i class="fa-solid fa-landmark"></i> AP Tourism Policy 2025
        </span>
        <h1 class="pdf-hero-title">Overview &amp; Policy Highlights</h1>
        <p class="pdf-hero-subtitle">
          Understand how the AP Tourism Policy 2025 supports investors, property developers, and hospitality operators.
        </p>

        <!-- 4 Quick Jump Navigation Pills -->
        <div class="pdf-jump-pills">
          <a href="#part-helps-with" class="pdf-jump-pill">1 · What it helps with</a>
          <a href="#part-who-for" class="pdf-jump-pill">2 · Who it is for</a>
          <a href="#part-benefit-works" class="pdf-jump-pill">3 · How the benefit works</a>
          <a href="#part-expert-review" class="pdf-jump-pill">4 · Why expert review</a>
        </div>
      </div>

      <!-- =========================================================
           01 · WHAT THIS PLATFORM HELPS WITH
      ========================================================= -->
      <div class="pdf-section-block" id="part-helps-with">
        <span class="pdf-section-tag">01 · WHAT THIS PLATFORM HELPS WITH</span>
        <h2 class="pdf-section-title">From estimate to a clean filing, in five steps</h2>

        <!-- 4 Step Cards Grid -->
        <div class="pdf-steps-grid">
          <!-- Step 1 -->
          <div class="pdf-step-card">
            <div class="pdf-step-circle">1</div>
            <h3 class="pdf-step-name">Estimate</h3>
            <p class="pdf-step-desc">Estimate your likely capital subsidy or IPA benefit before you file.</p>
          </div>

          <!-- Step 2 -->
          <div class="pdf-step-card">
            <div class="pdf-step-circle">2</div>
            <h3 class="pdf-step-name">Compare</h3>
            <p class="pdf-step-desc">Compare the Capital Subsidy route and the IPA route side by side.</p>
          </div>

          <!-- Step 3 -->
          <div class="pdf-step-card">
            <div class="pdf-step-circle">3</div>
            <h3 class="pdf-step-name">Prepare</h3>
            <p class="pdf-step-desc">Use checklists for statutory documents, conditions and category mapping.</p>
          </div>

          <!-- Step 4 -->
          <div class="pdf-step-card">
            <div class="pdf-step-circle">4</div>
            <h3 class="pdf-step-name">Catch errors</h3>
            <p class="pdf-step-desc">Flag common errors that lead to application rejection or delay.</p>
          </div>
        </div>

        <!-- Step 5: Wide Dark Green Card -->
        <div class="pdf-step-card-wide">
          <div class="pdf-step-circle-gold">5</div>
          <h3 class="pdf-step-name">Expert review</h3>
          <p class="pdf-step-desc">Request a manual pre-filing expert CA review.</p>
        </div>
      </div>

      <!-- =========================================================
           02 · WHO IT IS FOR
      ========================================================= -->
      <div class="pdf-section-block" id="part-who-for">
        <span class="pdf-section-tag">02 · WHO IT IS FOR</span>
        <h2 class="pdf-section-title">Built for the people who file, certify and advise</h2>

        <div class="pdf-audience-grid">
          <!-- Card 1 -->
          <div class="pdf-audience-card">
            <div class="pdf-audience-icon">
              <i class="fa-solid fa-hotel"></i>
            </div>
            <div class="pdf-audience-info">
              <h4>Hotel and resort owners</h4>
              <p>Planning to file under the AP Tourism Policy.</p>
            </div>
          </div>

          <!-- Card 2 -->
          <div class="pdf-audience-card">
            <div class="pdf-audience-icon">
              <i class="fa-solid fa-landmark-dome"></i>
            </div>
            <div class="pdf-audience-info">
              <h4>Heritage property developers</h4>
              <p>Restoring proprietorship or leased sites.</p>
            </div>
          </div>

          <!-- Card 3 -->
          <div class="pdf-audience-card">
            <div class="pdf-audience-icon">
              <i class="fa-solid fa-tree"></i>
            </div>
            <div class="pdf-audience-info">
              <h4>Wildlife and nature resort developers</h4>
              <p>Projects near eco-tourism zones.</p>
            </div>
          </div>

          <!-- Card 4 -->
          <div class="pdf-audience-card">
            <div class="pdf-audience-icon">
              <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>
            <div class="pdf-audience-info">
              <h4>Chartered Accountants</h4>
              <p>Preparing eligible-capex certification.</p>
            </div>
          </div>

          <!-- Card 5 (Full Span) -->
          <div class="pdf-audience-card full-span">
            <div class="pdf-audience-icon">
              <i class="fa-solid fa-users-gear"></i>
            </div>
            <div class="pdf-audience-info">
              <h4>Hospitality consultants and project teams</h4>
              <p>Project management teams guiding the filing.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- =========================================================
           03 · HOW THE BENEFIT SHOULD BE UNDERSTOOD
      ========================================================= -->
      <div class="pdf-section-block" id="part-benefit-works">
        <span class="pdf-section-tag">03 · HOW THE BENEFIT SHOULD BE UNDERSTOOD</span>
        <h2 class="pdf-section-title">Three rules that decide what you actually receive</h2>

        <!-- Rule 1 -->
        <div class="pdf-rule-card">
          <h3 class="pdf-rule-header">Rule 1 · Only eligible capex qualifies</h3>
          <div class="pdf-compare-boxes">
            <!-- Box 1: Counts toward benefit -->
            <div class="pdf-box-good">
              <div class="pdf-box-tag-good">✓ Counts toward the benefit</div>
              <div class="pdf-box-val-good">Eligible capex</div>
            </div>
            <!-- Box 2: Excluded -->
            <div class="pdf-box-bad">
              <div class="pdf-box-tag-bad">✕ Excluded, barred from the claim</div>
              <div class="pdf-box-val-bad">Land cost · Soft costs · General FF&amp;E</div>
            </div>
          </div>
        </div>

        <!-- Rule 2 -->
        <div class="pdf-rule-card">
          <h3 class="pdf-rule-header">Rule 2 · Pick one route, not both</h3>
          <div class="pdf-split-route-box">
            <div class="pdf-split-item">Capital Subsidy route</div>
            <div class="pdf-or-pill">OR</div>
            <div class="pdf-split-item">IPA route</div>
          </div>
          <div class="pdf-rule-subnote">The two routes cannot be combined simultaneously.</div>
        </div>

        <!-- Rule 3 -->
        <div class="pdf-rule-card">
          <h3 class="pdf-rule-header">Rule 3 · A 365-day application window</h3>
          <div class="pdf-timeline-bar">
            <div class="pdf-timeline-segment start">
              <div class="pdf-segment-tag">START</div>
              <div class="pdf-segment-text">Commercial billing begins</div>
            </div>
            <div class="pdf-timeline-segment window">
              <div class="pdf-segment-tag">WINDOW</div>
              <div class="pdf-segment-text">Mandatory 365-day application window</div>
            </div>
            <div class="pdf-timeline-segment end">
              <div class="pdf-segment-tag">END</div>
              <div class="pdf-segment-text">File within the window</div>
            </div>
          </div>
        </div>
      </div>

      <!-- =========================================================
           04 · WHY EXPERT REVIEW IS RECOMMENDED
      ========================================================= -->
      <div class="pdf-section-block" id="part-expert-review">
        <div class="pdf-expert-container">
          <span class="pdf-section-tag">04 · WHY EXPERT REVIEW IS RECOMMENDED</span>
          <h2 class="pdf-section-title">One small mistake can cost you months</h2>

          <!-- Risk Stats Grid -->
          <div class="pdf-risk-grid">
            <!-- Stat 1 -->
            <div class="pdf-risk-card">
              <div class="pdf-risk-stat">12–18</div>
              <div class="pdf-risk-subtitle">months of possible delay</div>
              <p class="pdf-risk-desc">A single filing discrepancy can delay disbursement.</p>
            </div>

            <!-- Stat 2 -->
            <div class="pdf-risk-card">
              <div class="pdf-risk-stat">70%</div>
              <div class="pdf-risk-subtitle">AP-resident employment, minimum</div>
              <p class="pdf-risk-desc">The quota is strictly verified from domicile proof.</p>
            </div>

            <!-- Stat 3 -->
            <div class="pdf-risk-card">
              <div class="pdf-risk-stat">2.01–2.12</div>
              <div class="pdf-risk-subtitle">Disallowed cost heads</div>
              <p class="pdf-risk-desc">The CA certificate must explicitly carve these out.</p>
            </div>

            <!-- Stat 4 (Full Span) -->
            <div class="pdf-risk-card full-span">
              <div class="pdf-risk-stat">Locked</div>
              <div class="pdf-risk-subtitle">Category or clause mapping</div>
              <p class="pdf-risk-desc">Mis-mapping cannot easily be amended after filing.</p>
            </div>
          </div>

          <!-- Bottom CTA Box Inside Expert Review Container -->
          <div class="pdf-cta-box">
            <div class="pdf-cta-left">
              <h4>Want a second pair of eyes before you file?</h4>
              <p>Request a manual pre-filing expert CA review.</p>
            </div>
            <button type="button" class="pdf-cta-btn" onclick="switchSection('expert')">
              Request expert review <i class="fa-solid fa-arrow-right"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Legal Advisory Disclaimer -->
      <div class="disclaimer-card" style="margin-top: 36px;">
        <b><i class="fa-solid fa-circle-exclamation"></i> Advisory Disclaimer:</b> This platform provides an indicative, educational estimate based on published AP Tourism Policy 2025 guidelines. It is not an official government portal. Final category confirmation, eligibility validation, and subsidy sanction rest solely with the Andhra Pradesh Tourism Department and its state-level empowered committee.
      </div>

    </div>
  </div>
</section>

<!-- ===================== 2. CALCULATOR ===================== -->
<section id="sec-calculator" class="main-section" style="display:none;">
  <div class="container">
    <div class="section-head-wrap">
      <h2 class="section-heading">Policy Benefit Calculator</h2>
      <p class="section-lede">Enter your project specifications to generate an instant, itemized eligibility and subsidy estimation report.</p>
    </div>

    <div class="calc-grid">
      <!-- LEFT: INPUT FORM (4 Fields / Organized Layout) -->
      <div class="premium-card">
        <div class="field">
          <label>Policy Route</label>
          <div class="route-toggle" id="routeToggle">
            <div class="route-btn active" data-route="capital">Capital Subsidy</div>
            <div class="route-btn" data-route="ipa">IPA Route</div>
            <div class="route-btn" data-route="compare">Compare Both</div>
          </div>
          <div class="route-note" id="routeNote">
            Capital Subsidy applies as a direct 15%–20% percentage on eligible investment (capped by category ceiling).
          </div>
        </div>

        <div class="field">
          <label>Project Category</label>
          <select id="projectKey" class="form-control">
            <optgroup label="Standard Hotels &amp; Resorts">
              <option value="standardHotel">New Standard Hotel (Min ₹1 Cr, 10 Rooms)</option>
              <option value="miniResort">Mini Resort (Min ₹1.5 Cr, 8 Cottages/Rooms)</option>
              <option value="deluxeHotel" selected>Deluxe / 3-Star+ Hotel (Min ₹5 Cr, 25 Rooms)</option>
            </optgroup>
            <optgroup label="Heritage Hotels">
              <option value="heritageProprietorship">Heritage — Proprietorship</option>
              <option value="heritageLeased">Heritage — Tourism Dept Lease</option>
            </optgroup>
            <optgroup label="Wellness &amp; Expansion">
              <option value="wellness">Wellness / Ayurveda / Yoga Resort</option>
              <option value="expansion">Expansion of Existing Hotel (Min +30% Rooms)</option>
            </optgroup>
            <optgroup label="Wildlife &amp; Eco Resorts">
              <option value="wildlifeA">Cat A Wildlife Zone (Buffer/Notified)</option>
              <option value="wildlifeB">Cat B Wildlife Zone</option>
              <option value="wildlifeC">Cat C (Other Forest / Safari Gate)</option>
            </optgroup>
            <optgroup label="IPA Route — Large Scale">
              <option value="large">Large Scale (₹10 Cr+ to ₹50 Cr)</option>
              <option value="mega">Mega Scale (₹50 Cr+ to ₹100 Cr)</option>
              <option value="ultraMega">Ultra-Mega Project (₹100 Cr+)</option>
            </optgroup>
          </select>
          <div class="category-preview" id="catPreview">
            <strong>Category Details:</strong> 15% Subsidy (Max ₹1.5 Cr ceiling), Min 25 AC Rooms required.
          </div>
        </div>

        <!-- 4 Fields Layout Grid -->
        <div class="grid-2">
          <div class="field">
            <label>Eligible Investment (₹ Cr) <span class="info-icon" title="Excludes land, soft costs, pre-ops and vehicles">&#9432;</span></label>
            <input type="number" id="eligibleCapex" min="0" step="0.05" placeholder="e.g. 6.5" value="6.5">
            <div class="subtext">Excl. land, FF&amp;E &amp; pre-ops</div>
          </div>
          <div class="field">
            <label>AC Lettable Rooms <span class="info-icon" title="Guest rooms only">&#9432;</span></label>
            <input type="number" id="acRooms" min="0" step="1" placeholder="e.g. 30" value="30">
            <div class="subtext">Air-conditioned guest keys</div>
          </div>
        </div>

        <div class="grid-2">
          <div class="field">
            <label>Total Staff Count</label>
            <input type="number" id="totalEmployees" min="0" step="1" placeholder="e.g. 35" value="35">
          </div>
          <div class="field">
            <label>AP Resident Staff</label>
            <input type="number" id="apEmployees" min="0" step="1" placeholder="e.g. 28" value="28">
            <div class="subtext" id="empRatioText">80% AP Residents (Quota: Min 70%)</div>
          </div>
        </div>

        <div class="grid-2">
          <div class="field">
            <label>SC/ST 100% Owned?</label>
            <select id="scstOwner" class="form-control">
              <option value="no" selected>No</option>
              <option value="yes">Yes (+5% Additional Subsidy)</option>
            </select>
          </div>
          <div class="field">
            <label>Remote / Durgam Zone?</label>
            <select id="remoteArea" class="form-control">
              <option value="no" selected>No</option>
              <option value="yes">Yes (+5% Additional Subsidy)</option>
            </select>
          </div>
        </div>

        <div class="checkbox-row">
          <input type="checkbox" id="withinTimeline" checked>
          <label for="withinTimeline">Application filed within 365 days of first commercial billing (Clause 6.18)</label>
        </div>

        <div class="checkbox-row">
          <input type="checkbox" id="operate3Yr" checked>
          <label for="operate3Yr">Commitment to operate asset for minimum 3 years post-subsidy</label>
        </div>

        <button type="button" class="btn-primary" id="calcBtn" onclick="calculateSubsidy()">
          Generate Policy Benefit Report <i class="fa-solid fa-arrow-right" style="margin-left:6px;"></i>
        </button>
      </div>

      <!-- RIGHT: STICKY REPORT PANEL -->
      <div class="premium-card report-sticky" id="reportPanel">
        <div class="report-placeholder" id="reportPlaceholder">
          <div class="ph-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
          <h3 style="font-size:18px;color:var(--forest);margin:0 0 4px;">Your Report Will Appear Here</h3>
          <p style="max-width:320px;margin:0;font-size:12px;">Fill in the project details on the left and click <b>“Generate Policy Benefit Report”</b> to view estimated capital subsidy and quota verification.</p>
        </div>

        <div class="report-box" id="reportOutput" style="display:none;">
          <!-- Dynamically populated by JS -->
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===================== 3. APT POLICY 2025 CLAUSES ===================== -->
<section id="sec-apt" class="main-section" style="display:none;">
  <div class="container">
    <div class="pdf-overview-container">

      <!-- =========================================================
           TOP HERO HEADER (DARK GREEN CARD WITH 5 JUMP PILLS)
      ========================================================= -->
      <div class="pdf-hero-header">
        <span class="pdf-hero-badge">
          <i class="fa-solid fa-scale-balanced"></i> Statutory Legal Reference · AP Tourism Policy 2025
        </span>
        <h1 class="pdf-hero-title">AP Tourism Policy 2025 — Key Clauses</h1>
        <p class="pdf-hero-subtitle">
          Plain-language walkthrough of official clauses governing subsidies, capex carve-outs, local quotas, and filing deadlines.
        </p>

        <!-- 5 Quick Jump Navigation Pills -->
        <div class="pdf-jump-pills">
          <a href="#apt-slabs" class="pdf-jump-pill">1 · Subsidy Slabs (Cl. 4.1)</a>
          <a href="#apt-timelines" class="pdf-jump-pill">2 · 365-Day Window (Cl. 6.18)</a>
          <a href="#apt-quota" class="pdf-jump-pill">3 · Local Quota (Cl. 7.4)</a>
          <a href="#apt-disallowed" class="pdf-jump-pill">4 · Disallowed Heads (Cl. 2.01)</a>
          <a href="#apt-success" class="pdf-jump-pill" style="border-color:#d7c98d;color:#fff7dd;"><i class="fa-solid fa-trophy" style="color:#d7c98d;"></i> 5 · Success Stories</a>
        </div>
      </div>

      <!-- =========================================================
           01 · FINANCIAL INCENTIVES & SUBSIDY SLABS (50% REDUCED COPY)
      ========================================================= -->
      <div class="pdf-section-block" id="apt-slabs">
        <span class="pdf-section-tag">01 · FINANCIAL INCENTIVES &amp; SUBSIDY SLABS</span>
        <h2 class="pdf-section-title">Core clauses governing direct capital subsidies</h2>

        <!-- 4 Step Cards Grid -->
        <div class="pdf-steps-grid">
          <!-- Card 1 -->
          <div class="pdf-step-card">
            <div class="pdf-step-circle">4.1</div>
            <h3 class="pdf-step-name">Direct Capital Subsidy</h3>
            <p class="pdf-step-desc">15% to 20% direct subsidy on eligible fixed capex (excluding land cost).</p>
          </div>

          <!-- Card 2 -->
          <div class="pdf-step-card">
            <div class="pdf-step-circle">4.3</div>
            <h3 class="pdf-step-name">Category Caps</h3>
            <p class="pdf-step-desc">Max limits: ₹50L (Standard), ₹1.5 Cr (Deluxe), up to ₹2.0 Cr (Heritage).</p>
          </div>

          <!-- Card 3 -->
          <div class="pdf-step-card">
            <div class="pdf-step-circle">5.2</div>
            <h3 class="pdf-step-name">+5% Boosters</h3>
            <p class="pdf-step-desc">+5% for SC/ST/Women owners, and +5% for remote / durgam tribal zones.</p>
          </div>

          <!-- Card 4 -->
          <div class="pdf-step-card">
            <div class="pdf-step-circle">10.3</div>
            <h3 class="pdf-step-name">Tranche Releases</h3>
            <p class="pdf-step-desc">40% upon opening → 30% Year 1 audit → 30% Year 2 audit.</p>
          </div>
        </div>

        <!-- Card 5: Wide Dark Green Card -->
        <div class="pdf-step-card-wide">
          <div class="pdf-step-circle-gold">5.1</div>
          <h3 class="pdf-step-name">Clause 5.1 · Route Exclusivity</h3>
          <p class="pdf-step-desc">Select either Capital Subsidy or the Mega IPA route before filing. Combining both incentive mechanisms for the same property is prohibited.</p>
        </div>
      </div>

      <!-- =========================================================
           02 · CRITICAL STATUTORY TIMELINES (50% REDUCED COPY)
      ========================================================= -->
      <div class="pdf-section-block" id="apt-timelines">
        <span class="pdf-section-tag">02 · CRITICAL STATUTORY TIMELINES</span>
        <h2 class="pdf-section-title">Non-negotiable deadlines deciding approval or forfeiture</h2>

        <!-- Rule Card 1: 365-Day Window -->
        <div class="pdf-rule-card">
          <h3 class="pdf-rule-header">Clause 6.18 · Mandatory 365-Day Application Window</h3>
          <p style="font-size:13px;color:var(--ink-soft);margin:0 0 14px;line-height:1.45;">
            Register on the single-window portal within 365 days of issuing your first commercial guest bill.
          </p>

          <div class="pdf-timeline-bar">
            <div class="pdf-timeline-segment start">
              <div class="pdf-segment-tag">DAY 0 · START</div>
              <div class="pdf-segment-text">Commercial billing begins</div>
            </div>
            <div class="pdf-timeline-segment window">
              <div class="pdf-segment-tag">DAY 1–365 · MANDATORY WINDOW</div>
              <div class="pdf-segment-text">File DPR &amp; CA certification</div>
            </div>
            <div class="pdf-timeline-segment end">
              <div class="pdf-segment-tag">DAY 366+ · FORFEITURE</div>
              <div class="pdf-segment-text">Automatic disqualification</div>
            </div>
          </div>
          <div class="pdf-rule-subnote" style="color:#c0392b;font-weight:600;margin-top:10px;">
            <i class="fa-solid fa-triangle-exclamation"></i> Zero condonation or grace period is granted for applications filed past Day 365.
          </div>
        </div>

        <!-- Rule Card 2: 3-Year Operational Lock-In -->
        <div class="pdf-rule-card">
          <h3 class="pdf-rule-header">Clause 8.2 · Minimum 3-Year Operational Lock-In</h3>
          <div class="pdf-split-route-box">
            <div class="pdf-split-item" style="text-align:left;flex:2;">
              <strong>3-Year Operation Mandate</strong>
              <div style="font-size:12px;color:var(--ink-soft);font-weight:normal;margin-top:3px;">
                Must commercially operate the property for minimum 3 years post final subsidy release.
              </div>
            </div>
            <div class="pdf-or-pill" style="background:#edf7f1;color:#0b4d3b;border-color:#c2e2cf;">
              MANDATORY
            </div>
            <div class="pdf-split-item" style="text-align:right;flex:2;">
              <strong>Clawback Clause</strong>
              <div style="font-size:12px;color:#c0392b;font-weight:normal;margin-top:3px;">
                Premature closure triggers recovery under Revenue Recovery Act with interest.
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- =========================================================
           03 · ELIGIBILITY CRITERIA & LOCAL WORKFORCE (50% REDUCED COPY)
      ========================================================= -->
      <div class="pdf-section-block" id="apt-quota">
        <span class="pdf-section-tag">03 · ELIGIBILITY CRITERIA &amp; LOCAL WORKFORCE</span>
        <h2 class="pdf-section-title">Statutory conditions required for departmental sanction</h2>

        <div class="pdf-audience-grid">
          <!-- Card 1: 70% Employment Quota -->
          <div class="pdf-audience-card">
            <div class="pdf-audience-icon" style="color:#d7a737;">
              <i class="fa-solid fa-id-card-clip"></i>
            </div>
            <div class="pdf-audience-info">
              <h4>Clause 7.4 — 70% AP Staff Quota</h4>
              <p>Minimum 70% of operational staff must hold verified AP domicile / Aadhaar proof.</p>
            </div>
          </div>

          <!-- Card 2: Minimum AC Keys -->
          <div class="pdf-audience-card">
            <div class="pdf-audience-icon">
              <i class="fa-solid fa-key"></i>
            </div>
            <div class="pdf-audience-info">
              <h4>Clause 3.2 — Min Room Keys</h4>
              <p>Standard: 10 Keys (₹1 Cr capex) | Deluxe: 25 Keys (₹5 Cr) | Mini Resort: 8 Cottages.</p>
            </div>
          </div>

          <!-- Card 3: Clear Title & NA Conversion -->
          <div class="pdf-audience-card">
            <div class="pdf-audience-icon">
              <i class="fa-solid fa-file-shield"></i>
            </div>
            <div class="pdf-audience-info">
              <h4>Clause 3.5 — Converted NA Land</h4>
              <p>Freehold or long lease, valid Non-Agricultural conversion order, and sanctioned building plans.</p>
            </div>
          </div>

          <!-- Card 4: Statutory NOCs -->
          <div class="pdf-audience-card">
            <div class="pdf-audience-icon">
              <i class="fa-solid fa-fire-extinguisher"></i>
            </div>
            <div class="pdf-audience-info">
              <h4>Clause 9.1 — Fire &amp; APPCB NOCs</h4>
              <p>Mandatory Fire Safety NOC and Consent to Operate (CTO) from Pollution Control Board.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- =========================================================
           04 · DISALLOWED COST HEADS & CA SCRUTINY (50% REDUCED COPY)
      ========================================================= -->
      <div class="pdf-section-block" id="apt-disallowed">
        <div class="pdf-expert-container">
          <span class="pdf-section-tag">04 · EXCLUDED EXPENDITURES &amp; CA SCRUTINY</span>
          <h2 class="pdf-section-title">Clause 2.01–2.12 — Disallowed Cost Heads</h2>

          <!-- Risk Stats Grid -->
          <div class="pdf-risk-grid">
            <!-- Stat 1 -->
            <div class="pdf-risk-card">
              <div class="pdf-risk-stat" style="font-size:26px;">Cl. 2.01</div>
              <div class="pdf-risk-subtitle">Land &amp; Stamp Duty Barred</div>
              <p class="pdf-risk-desc">Land purchase, lease premiums, and stamp duty are strictly non-eligible.</p>
            </div>

            <!-- Stat 2 -->
            <div class="pdf-risk-card">
              <div class="pdf-risk-stat" style="font-size:26px;">Cl. 2.03</div>
              <div class="pdf-risk-subtitle">Pre-Ops &amp; Soft Costs Excluded</div>
              <p class="pdf-risk-desc">Consulting fees, promoter overheads, pre-launch marketing, and IDC are barred.</p>
            </div>

            <!-- Stat 3 -->
            <div class="pdf-risk-card">
              <div class="pdf-risk-stat" style="font-size:26px;">Cl. 2.06</div>
              <div class="pdf-risk-subtitle">Loose FF&amp;E &amp; Consumables</div>
              <p class="pdf-risk-desc">Cutlery, linen, groceries, and loose furnishings must be carved out by the CA.</p>
            </div>

            <!-- Stat 4 (Full Span) -->
            <div class="pdf-risk-card full-span">
              <div class="pdf-risk-stat" style="font-size:26px;">Cl. 2.09 &amp; 2.12</div>
              <div class="pdf-risk-subtitle">Vehicles &amp; Working Capital Excluded</div>
              <p class="pdf-risk-desc">Transport vehicles, fuel, and liquid working capital buffers cannot be claimed under fixed capex.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- =========================================================
           05 · SUCCESS STORIES (MATCHING WIREFRAME / PDF STYLE)
      ========================================================= -->
      <div class="pdf-success-stories" id="apt-success">
        <div class="pdf-stories-header">
          <span class="pdf-section-tag"><i class="fa-solid fa-trophy" style="color:var(--gold-dark);margin-right:4px;"></i> POLICY WINS</span>
          <h2 class="pdf-stories-title">Success stories</h2>
          <p class="pdf-stories-subtitle">
            Real-world hospitality projects that navigated AP Tourism Policy 2025 and unlocked departmental sanctions without delay.
          </p>
        </div>

        <!-- 3 Success Cards Grid -->
        <div class="pdf-stories-grid">

          <!-- Story 1 -->
          <div class="pdf-story-card">
            <div class="pdf-story-img-wrap">
              <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=700&q=80" alt="Bay Breeze Eco-Resort & Wellness">
            </div>
            <div class="pdf-story-body">
              <h3 class="pdf-story-name">Bay Breeze Eco-Resort &amp; Wellness</h3>
              <div class="pdf-story-meta">Visakhapatnam &middot; Deluxe Eco Resort</div>

              <div class="pdf-story-metrics">
                <div class="pdf-metric-pill">
                  <div class="pdf-metric-val">₹ 1.50 Cr</div>
                  <div class="pdf-metric-label">Subsidy sanctioned</div>
                </div>
                <div class="pdf-metric-pill">
                  <div class="pdf-metric-val">5 mo</div>
                  <div class="pdf-metric-label">To disbursement</div>
                </div>
              </div>

              <p class="pdf-story-quote">
                &ldquo;Our capex schedule had zero queries at the district level. CA pre-vetting cleared our audit in the first screening.&rdquo;
                <span class="pdf-story-author">&mdash; S. K. Raju, Managing Director</span>
              </p>
            </div>
          </div>

          <!-- Story 2 -->
          <div class="pdf-story-card">
            <div class="pdf-story-img-wrap">
              <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=700&q=80" alt="The Amaravati Heritage Haveli">
            </div>
            <div class="pdf-story-body">
              <h3 class="pdf-story-name">The Amaravati Heritage Haveli</h3>
              <div class="pdf-story-meta">Guntur &middot; Heritage Restoration</div>

              <div class="pdf-story-metrics">
                <div class="pdf-metric-pill">
                  <div class="pdf-metric-val">₹ 2.00 Cr</div>
                  <div class="pdf-metric-label">Subsidy sanctioned</div>
                </div>
                <div class="pdf-metric-pill">
                  <div class="pdf-metric-val">6 mo</div>
                  <div class="pdf-metric-label">To disbursement</div>
                </div>
              </div>

              <p class="pdf-story-quote">
                &ldquo;Claiming 20% heritage capex subsidy under proprietorship was completely seamless with structured document mapping.&rdquo;
                <span class="pdf-story-author">&mdash; M. V. Naidu, Co-founder</span>
              </p>
            </div>
          </div>

          <!-- Story 3 -->
          <div class="pdf-story-card">
            <div class="pdf-story-img-wrap">
              <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=700&q=80" alt="Araku Valley Wilderness Camp">
            </div>
            <div class="pdf-story-body">
              <h3 class="pdf-story-name">Araku Valley Wilderness Camp</h3>
              <div class="pdf-story-meta">Alluri Sitharama Raju &middot; Cat A Wildlife Resort</div>

              <div class="pdf-story-metrics">
                <div class="pdf-metric-pill">
                  <div class="pdf-metric-val">₹ 75 Lakh</div>
                  <div class="pdf-metric-label">Subsidy sanctioned</div>
                </div>
                <div class="pdf-metric-pill">
                  <div class="pdf-metric-val">4 mo</div>
                  <div class="pdf-metric-label">To disbursement</div>
                </div>
              </div>

              <p class="pdf-story-quote">
                &ldquo;Met the 70% AP domicile staffing mandate effortlessly with certified local tribal hiring schedules.&rdquo;
                <span class="pdf-story-author">&mdash; P. Srinivas, Promoter</span>
              </p>
            </div>
          </div>

        </div>

        <!-- Check Before You File (Matching Wireframe in Screenshot) -->
        <div class="pdf-check-card">
          <div class="pdf-check-left">
            <h4>Check before you file</h4>
            <p>Request a pre-filing expert CA review.</p>
          </div>
          <button type="button" class="pdf-check-btn" onclick="switchSection('expert')">
            Request expert review <i class="fa-solid fa-arrow-right"></i>
          </button>
        </div>

      </div>

      <!-- Legal Advisory Disclaimer -->
      <div class="disclaimer-card" style="margin-top: 36px;">
        <b><i class="fa-solid fa-circle-exclamation"></i> Statutory Advisory Note:</b> The clause summaries provided above are for educational guidance based on published Andhra Pradesh Tourism Policy 2025 gazette notifications. In case of legal ambiguity, the official text and interpretations issued by the Department of Tourism, Government of Andhra Pradesh shall prevail.
      </div>

    </div>
  </div>
</section>

<!-- ===================== 4. POLICY TABLES ===================== -->
<section id="sec-tables" class="main-section" style="display:none;">
  <div class="container">
    <div class="section-head-wrap">
      <h2 class="section-heading">Official Policy Tables</h2>
      <p class="section-lede">Reference slabs and category parameters under AP Tourism Policy 2025.</p>
    </div>

    <h3 class="table-title">Table A — Category Matrix &amp; Capital Subsidy Slabs</h3>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Project Category</th>
            <th>Min Investment</th>
            <th>Min Rooms</th>
            <th>Base Subsidy %</th>
            <th>Max Cap (₹ Cr)</th>
            <th>Disbursement Tranches</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>New Standard Hotel</strong></td>
            <td>₹1.00 Cr</td>
            <td>10 Rooms</td>
            <td>15%</td>
            <td>₹0.50 Cr</td>
            <td>3 Slabs (40% / 30% / 30%)</td>
          </tr>
          <tr>
            <td><strong>Mini Resort</strong></td>
            <td>₹1.50 Cr</td>
            <td>8 Keys</td>
            <td>15%</td>
            <td>₹0.75 Cr</td>
            <td>3 Slabs (40% / 30% / 30%)</td>
          </tr>
          <tr>
            <td><strong>Deluxe / 3-Star+ Hotel</strong></td>
            <td>₹5.00 Cr</td>
            <td>25 Rooms</td>
            <td>15%</td>
            <td>₹1.50 Cr</td>
            <td>3 Slabs (40% / 30% / 30%)</td>
          </tr>
          <tr>
            <td><strong>Heritage Hotel</strong></td>
            <td>₹2.00 Cr</td>
            <td>6 Rooms</td>
            <td>20%</td>
            <td>₹2.00 Cr</td>
            <td>3 Slabs (40% / 30% / 30%)</td>
          </tr>
          <tr>
            <td><strong>Wildlife &amp; Eco Resort</strong></td>
            <td>₹3.00 Cr</td>
            <td>10 Cottages</td>
            <td>20%</td>
            <td>₹2.50 Cr</td>
            <td>3 Slabs (40% / 30% / 30%)</td>
          </tr>
          <tr>
            <td><strong>Large / Mega Project (IPA Route)</strong></td>
            <td>₹10.00 Cr+</td>
            <td>50+ Rooms</td>
            <td>IPA Route</td>
            <td>Custom Slabs</td>
            <td>Milestone Linked</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- ===================== 5. ELIGIBILITY ===================== -->
<section id="sec-eligibility" class="main-section" style="display:none;">
  <div class="container">
    <div class="pdf-overview-container">

      <!-- =========================================================
           TOP HERO HEADER (DARK GREEN CARD WITH 4 JUMP PILLS)
      ========================================================= -->
      <div class="pdf-hero-header">
        <span class="pdf-hero-badge">
          <i class="fa-solid fa-clipboard-check"></i> Statutory Eligibility · AP Tourism Policy 2025
        </span>
        <h1 class="pdf-hero-title">Eligibility Parameters</h1>
        <p class="pdf-hero-subtitle">
          Key compliance checkpoints and statutory criteria that determine whether your hospitality asset qualifies for capital subsidy sanction and phased disbursement.
        </p>

        <!-- 4 Quick Jump Navigation Pills -->
        <div class="pdf-jump-pills">
          <a href="#elig-land" class="pdf-jump-pill">1 · Land &amp; Title</a>
          <a href="#elig-thresholds" class="pdf-jump-pill">2 · Key Thresholds</a>
          <a href="#elig-workforce" class="pdf-jump-pill">3 · Local Quota</a>
          <a href="#elig-audit" class="pdf-jump-pill">4 · Statutory NOCs &amp; Audit</a>
        </div>
      </div>

      <!-- =========================================================
           01 · REAL ESTATE & PLANNING CLEARANCES
      ========================================================= -->
      <div class="pdf-section-block" id="elig-land">
        <span class="pdf-section-tag">01 · REAL ESTATE &amp; PLANNING CLEARANCES</span>
        <h2 class="pdf-section-title">Land title, zoning and structural completion prerequisites</h2>

        <!-- 4 Step Cards Grid -->
        <div class="pdf-steps-grid">
          <!-- Card 1 -->
          <div class="pdf-step-card">
            <div class="pdf-step-circle">1</div>
            <h3 class="pdf-step-name">Clear Land Title</h3>
            <p class="pdf-step-desc">Freehold registered sale deed or 30+ years lease with official Non-Agricultural (NA) conversion order.</p>
          </div>

          <!-- Card 2 -->
          <div class="pdf-step-card">
            <div class="pdf-step-circle">2</div>
            <h3 class="pdf-step-name">DTCP Plans &amp; OC</h3>
            <p class="pdf-step-desc">Approved architectural layout from DTCP/local municipality and valid Occupancy Certificate (OC).</p>
          </div>

          <!-- Card 3 -->
          <div class="pdf-step-card">
            <div class="pdf-step-circle">3</div>
            <h3 class="pdf-step-name">Tourism Zoning</h3>
            <p class="pdf-step-desc">Compliance with master plans, eco-sensitive zone (ESZ) buffers, and coastal CRZ clearances where applicable.</p>
          </div>

          <!-- Card 4 -->
          <div class="pdf-step-card">
            <div class="pdf-step-circle">4</div>
            <h3 class="pdf-step-name">Right of Way (RoW)</h3>
            <p class="pdf-step-desc">Certified Right-of-Way documentation with minimum prescribed public road width for fire and guest transit.</p>
          </div>
        </div>

        <!-- Wide Card 5 -->
        <div class="pdf-step-card-wide">
          <div class="pdf-step-circle-gold">★</div>
          <h3 class="pdf-step-name">Special Category Real Estate Guidelines</h3>
          <p class="pdf-step-desc">Projects built on Andhra Pradesh Tourism Department leasehold land, notified tribal corridor land, or heritage restoration sites must hold specific registered tripartite lease deeds to qualify for the 20% capital slab.</p>
        </div>
      </div>

      <!-- =========================================================
           02 · CATEGORY INVENTORY & CAPEX THRESHOLDS
      ========================================================= -->
      <div class="pdf-section-block" id="elig-thresholds">
        <span class="pdf-section-tag">02 · CATEGORY INVENTORY &amp; CAPEX THRESHOLDS</span>
        <h2 class="pdf-section-title">Minimum room keys and eligible investment benchmarks</h2>

        <div class="pdf-audience-grid">
          <!-- Card 1: Standard Hotel -->
          <div class="pdf-audience-card">
            <div class="pdf-audience-icon">
              <i class="fa-solid fa-hotel"></i>
            </div>
            <div class="pdf-audience-info">
              <h4>New Standard Hotel</h4>
              <p>Min 10 AC Keys · Min ₹1.00 Cr eligible capex · 15% Subsidy (Max ₹50 Lakh ceiling).</p>
            </div>
          </div>

          <!-- Card 2: Deluxe Hotel -->
          <div class="pdf-audience-card">
            <div class="pdf-audience-icon">
              <i class="fa-solid fa-star"></i>
            </div>
            <div class="pdf-audience-info">
              <h4>Deluxe / 3-Star+ Hotel</h4>
              <p>Min 25 AC Keys · Min ₹5.00 Cr eligible capex · 15% Subsidy (Max ₹1.50 Cr ceiling).</p>
            </div>
          </div>

          <!-- Card 3: Mini Resort -->
          <div class="pdf-audience-card">
            <div class="pdf-audience-icon">
              <i class="fa-solid fa-tree"></i>
            </div>
            <div class="pdf-audience-info">
              <h4>Mini Resort / Eco Camp</h4>
              <p>Min 8 Keys/Cottages · Min ₹1.50 Cr eligible capex · 15% Subsidy (Max ₹75 Lakh ceiling).</p>
            </div>
          </div>

          <!-- Card 4: Heritage Hotel -->
          <div class="pdf-audience-card">
            <div class="pdf-audience-icon">
              <i class="fa-solid fa-landmark-dome"></i>
            </div>
            <div class="pdf-audience-info">
              <h4>Heritage Hotel Property</h4>
              <p>Min 6 Keys · Min ₹1.50 Cr–₹2.00 Cr capex · 20% Subsidy (Max ₹2.00 Cr ceiling).</p>
            </div>
          </div>
        </div>
      </div>

      <!-- =========================================================
           03 · WORKFORCE & STATUTORY MANDATES
      ========================================================= -->
      <div class="pdf-section-block" id="elig-workforce">
        <span class="pdf-section-tag">03 · WORKFORCE &amp; STATUTORY MANDATES</span>
        <h2 class="pdf-section-title">Non-negotiable operational quotas and timelines</h2>

        <!-- Rule Card 1: 70% Local Staff -->
        <div class="pdf-rule-card">
          <h3 class="pdf-rule-header">Clause 7.4 · Minimum 70% AP Domicile Employment Quota</h3>
          <p style="font-size:13px;color:var(--ink-soft);margin:0 0 14px;line-height:1.45;">
            At least 70% of permanent and operational staff must hold verified Andhra Pradesh domicile, strictly audited during physical inspection.
          </p>

          <div class="pdf-split-route-box">
            <div class="pdf-split-item" style="text-align:left;flex:2;">
              <strong style="color:var(--forest);">Audit Verification Schedule</strong>
              <div style="font-size:12px;color:var(--ink-soft);font-weight:normal;margin-top:3px;">
                Verified through employee Aadhaar, voter identity cards, and local residential certificates submitted with payroll registers.
              </div>
            </div>
            <div class="pdf-or-pill" style="background:#edf7f1;color:#0b4d3b;border-color:#c2e2cf;">
              MIN 70%
            </div>
            <div class="pdf-split-item" style="text-align:right;flex:2;">
              <strong style="color:#c0392b;">Penalty on Shortfall</strong>
              <div style="font-size:12px;color:#c0392b;font-weight:normal;margin-top:3px;">
                Failure to maintain the 70% local employment quota halts the second and third disbursement tranches.
              </div>
            </div>
          </div>
        </div>

        <!-- Rule Card 2: 365-Day Window -->
        <div class="pdf-rule-card">
          <h3 class="pdf-rule-header">Clause 6.18 · 365-Day Registration Timeline</h3>
          <div class="pdf-timeline-bar">
            <div class="pdf-timeline-segment start">
              <div class="pdf-segment-tag">DAY 0 · FIRST BILL</div>
              <div class="pdf-segment-text">Commercial operations begin</div>
            </div>
            <div class="pdf-timeline-segment window">
              <div class="pdf-segment-tag">DAY 1–365 · MANDATORY WINDOW</div>
              <div class="pdf-segment-text">File DPR &amp; complete statutory filings</div>
            </div>
            <div class="pdf-timeline-segment end">
              <div class="pdf-segment-tag">DAY 366+ · BARRED</div>
              <div class="pdf-segment-text">Statutory forfeiture of rights</div>
            </div>
          </div>
        </div>
      </div>

      <!-- =========================================================
           04 · MANDATORY NOCS & STATUTORY CA SCRUTINY
      ========================================================= -->
      <div class="pdf-section-block" id="elig-audit">
        <div class="pdf-expert-container">
          <span class="pdf-section-tag">04 · MANDATORY NOCS &amp; STATUTORY CA SCRUTINY</span>
          <h2 class="pdf-section-title">Departmental inspection checklist before subsidy disbursement</h2>

          <!-- Risk Stats Grid -->
          <div class="pdf-risk-grid">
            <!-- Stat 1 -->
            <div class="pdf-risk-card">
              <div class="pdf-risk-stat" style="font-size:26px;"><i class="fa-solid fa-fire-extinguisher"></i></div>
              <div class="pdf-risk-subtitle">Fire Safety NOC</div>
              <p class="pdf-risk-desc">Provisional and final building occupancy fire department clearance certificates.</p>
            </div>

            <!-- Stat 2 -->
            <div class="pdf-risk-card">
              <div class="pdf-risk-stat" style="font-size:26px;"><i class="fa-solid fa-water"></i></div>
              <div class="pdf-risk-subtitle">APPCB Consent to Operate (CTO)</div>
              <p class="pdf-risk-desc">Valid air and water pollution clearances along with functional STP/ETP validation.</p>
            </div>

            <!-- Stat 3 -->
            <div class="pdf-risk-card">
              <div class="pdf-risk-stat" style="font-size:26px;"><i class="fa-solid fa-calculator"></i></div>
              <div class="pdf-risk-subtitle">Audited CA Capex Certificate</div>
              <p class="pdf-risk-desc">Certified itemized capex schedule explicitly carving out land, soft costs, and loose FF&amp;E.</p>
            </div>

            <!-- Stat 4 (Full Span) -->
            <div class="pdf-risk-card full-span">
              <div class="pdf-risk-stat" style="font-size:26px;"><i class="fa-solid fa-file-invoice-dollar"></i></div>
              <div class="pdf-risk-subtitle">Commercial Proof &amp; Municipal Trade Licenses</div>
              <p class="pdf-risk-desc">First commercial guest billing invoice, GST return filings, local municipality trade license, and valid FSSAI food safety licenses.</p>
            </div>
          </div>

          <!-- Bottom CTA Box Inside Expert Review Container -->
          <div class="pdf-cta-box">
            <div class="pdf-cta-left">
              <h4>Check your property's eligibility before filing</h4>
              <p>Our empanelled hospitality CAs conduct a pre-filing compliance audit to identify gaps.</p>
            </div>
            <button type="button" class="pdf-cta-btn" onclick="switchSection('expert')">
              Request Pre-Filing Eligibility Audit <i class="fa-solid fa-arrow-right"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Legal Advisory Disclaimer -->
      <div class="disclaimer-card" style="margin-top: 36px;">
        <b><i class="fa-solid fa-circle-exclamation"></i> Statutory Advisory Note:</b> Eligibility parameters are subject to physical verification by the District Level Scrutiny Committee and state-level approval bodies under the Andhra Pradesh Tourism Policy 2025.
      </div>

    </div>
  </div>
</section>

<!-- ===================== 6. DOCUMENTS CHECKLIST ===================== -->
<section id="sec-documents" class="main-section" style="display:none;">
  <div class="container">
    <div class="section-head-wrap">
      <h2 class="section-heading">Statutory Documents Checklist</h2>
      <p class="section-lede">Keep certified copies ready across these core folders before submission.</p>
    </div>

    <div class="grid-2">
      <div class="premium-card">
        <h3><i class="fa-solid fa-folder-open"></i> A. Legal &amp; Land Ownership</h3>
        <ul class="info-list">
          <li>Registered Title Deed / Lease Agreement (&gt;30 yrs).</li>
          <li>NA (Non-Agricultural) Land Conversion Order.</li>
          <li>Encumbrance Certificate (EC) for 30 years.</li>
        </ul>
      </div>

      <div class="premium-card">
        <h3><i class="fa-solid fa-folder-open"></i> B. Technical &amp; Operational</h3>
        <ul class="info-list">
          <li>DTCP / Municipal Sanctioned Architectural Layout.</li>
          <li>Occupancy Certificate (OC) / Building Completion.</li>
          <li>First Commercial Guest Bill / Invoice copy.</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- ===================== 7. MISTAKES & FAQ ===================== -->
<section id="sec-mistakes" class="main-section" style="display:none;">
  <div class="container">
    <div class="section-head-wrap">
      <h2 class="section-heading">Avoidable Rejection Errors &amp; FAQs</h2>
      <p class="section-lede">The most common pitfalls observed during scrutiny and answers to frequent investor questions.</p>
    </div>

    <div class="accordion-item active">
      <div class="accordion-header">
        <span>1. Missing the strict 365-Day filing timeline post-opening</span>
        <i class="fa-solid fa-chevron-down"></i>
      </div>
      <div class="accordion-body">
        Applications submitted after 365 days from the first commercial bill date are barred from capital subsidy sanction under Clause 6.18. Always prepare documentation during construction.
      </div>
    </div>

    <div class="accordion-item">
      <div class="accordion-header">
        <span>2. Including disallowed land or loose supply costs in CA certificate</span>
        <i class="fa-solid fa-chevron-down"></i>
      </div>
      <div class="accordion-body">
        Land purchase, stamp duty, operating inventories, and personal vehicles are excluded. Mixing them leads to query notices and downward audit revisions.
      </div>
    </div>

    <div class="accordion-item">
      <div class="accordion-header">
        <span>3. What is the difference between Capital Subsidy and IPA Route?</span>
        <i class="fa-solid fa-chevron-down"></i>
      </div>
      <div class="accordion-body">
        Capital subsidy provides direct upfront capital reimbursement (15–20%), while the IPA (Investment Promotion Assistance) route is designed for large-scale investments offering customized tax subventions and multi-year incentives.
      </div>
    </div>
  </div>
</section>

<!-- ===================== 8. EXPERT REVIEW ===================== -->
<section id="sec-expert" class="main-section" style="display:none;">
  <div class="container">
    <div class="section-head-wrap">
      <h2 class="section-heading">Pre-Filing Expert CA Review</h2>
      <p class="section-lede">Eliminate rejection risks, verify eligible capex, and ensure error-free filing before departmental submission.</p>
    </div>

    <div class="grid-3">
      <div class="premium-card hoverable expert-value">
        <div class="num">01</div>
        <h3>Category &amp; Route Audit</h3>
        <p style="font-size:12.5px;color:var(--ink-soft);margin:0;">
          Validates that your property is classified under the optimal clause for maximum financial advantage.
        </p>
      </div>

      <div class="premium-card hoverable expert-value">
        <div class="num">02</div>
        <h3>Capex Carve-Out Verification</h3>
        <p style="font-size:12.5px;color:var(--ink-soft);margin:0;">
          Scrutinizes contractor invoices to ensure non-eligible expenditures are properly partitioned.
        </p>
      </div>

      <div class="premium-card hoverable expert-value">
        <div class="num">03</div>
        <h3>Statutory Compliance Check</h3>
        <p style="font-size:12.5px;color:var(--ink-soft);margin:0;">
          Reviews AP resident employee ratios, fire NOC, pollution clearances, and date tracking.
        </p>
      </div>
    </div>

    <!-- CA Profile Banner -->
    <div class="ca-card">
      <h3>CA Harsh Kabra &amp; Advisory Team</h3>
      <div class="ca-sub">Chartered Accountant · AIR 45 · Hospitality Sector Specialist</div>
      <p>
        Hands-on experience reviewing and preparing AP Tourism Policy applications across capital subsidy and IPA routes, guiding hotel, resort, and heritage property owners across Andhra Pradesh.
      </p>
      <div class="ca-actions">
        <a href="https://linkedin.com" target="_blank" rel="noopener"><i class="fa-brands fa-linkedin"></i> LinkedIn Profile</a>
        <a href="https://instagram.com" target="_blank" rel="noopener"><i class="fa-brands fa-instagram"></i> Instagram</a>
        <a href="mailto:advisory@example.com"><i class="fa-solid fa-envelope"></i> Request Consultation</a>
      </div>
      <div class="ca-footnote">
        * Advisory service is designed for independent audit and verification prior to departmental submission. Final sanction rests with the State Tourism Empowered Committee.
      </div>
    </div>
  </div>
</section>

</main>

<!-- Tooltip Container -->
<div class="tooltip-box" id="tooltipBox"></div>

<!-- =========================================================
     INTERACTIVE JAVASCRIPT ENGINE
========================================================= -->
<script>
(function() {
  'use strict';

  // Section Navigation Switcher (NO WINDOW HORIZONTAL SHIFT)
  window.switchSection = function(sectionId) {
    var sections = ['overview', 'calculator', 'apt', 'tables', 'eligibility', 'documents', 'mistakes', 'expert'];
    sections.forEach(function(s) {
      var el = document.getElementById('sec-' + s);
      if (el) el.style.display = (s === sectionId) ? 'block' : 'none';
    });

    var secNav = document.getElementById('secNav');
    var navItems = document.querySelectorAll('.sec-nav-item');
    navItems.forEach(function(item) {
      if (item.getAttribute('data-section') === sectionId) {
        item.classList.add('active');
        if (secNav) {
          var targetScroll = item.offsetLeft - (secNav.clientWidth / 2) + (item.clientWidth / 2);
          secNav.scrollTo({ left: targetScroll, behavior: 'smooth' });
        }
      } else {
        item.classList.remove('active');
      }
    });

    // Ensure the browser viewport stays strictly at left: 0 (no horizontal shift)
    if (window.scrollX !== 0) {
      window.scrollTo({ left: 0 });
    }
  };

  // Attach nav item clicks
  document.querySelectorAll('.sec-nav-item').forEach(function(item) {
    item.addEventListener('click', function() {
      var sec = this.getAttribute('data-section');
      switchSection(sec);
    });
  });

  // =========================================================
  // OVERVIEW PDF JUMP PILLS SMOOTH SCROLL LOGIC
  // =========================================================
  document.querySelectorAll('.pdf-jump-pill').forEach(function(pill) {
    pill.addEventListener('click', function(e) {
      e.preventDefault();
      var targetId = this.getAttribute('href');
      var targetEl = document.querySelector(targetId);
      if (targetEl) {
        targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  // Accordion Logic
  document.querySelectorAll('.accordion-header').forEach(function(hdr) {
    hdr.addEventListener('click', function() {
      var item = this.parentElement;
      var wasActive = item.classList.contains('active');
      document.querySelectorAll('.accordion-item').forEach(function(it) { it.classList.remove('active'); });
      if (!wasActive) item.classList.add('active');
    });
  });

  // Route Toggle Logic
  var currentRoute = 'capital';
  document.querySelectorAll('#routeToggle .route-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
      document.querySelectorAll('#routeToggle .route-btn').forEach(function(b) { b.classList.remove('active'); });
      this.classList.add('active');
      currentRoute = this.getAttribute('data-route');
      var note = document.getElementById('routeNote');
      if (currentRoute === 'capital') {
        note.innerHTML = 'Capital Subsidy applies as a direct 15%–20% percentage on eligible investment (capped by category ceiling).';
      } else if (currentRoute === 'ipa') {
        note.innerHTML = 'IPA Route is suited for Large (₹10 Cr+) & Mega projects offering tailored SGST reimbursement and multi-year incentives.';
      } else {
        note.innerHTML = 'Comparing both routes side-by-side to highlight maximum net financial realization.';
      }
    });
  });

  // Category change preview
  var catData = {
    standardHotel: { pct: 0.15, maxCap: 0.50, minInv: 1.0, minRooms: 10, label: 'Standard Hotel' },
    miniResort: { pct: 0.15, maxCap: 0.75, minInv: 1.5, minRooms: 8, label: 'Mini Resort' },
    deluxeHotel: { pct: 0.15, maxCap: 1.50, minInv: 5.0, minRooms: 25, label: 'Deluxe / 3-Star+ Hotel' },
    heritageProprietorship: { pct: 0.20, maxCap: 2.00, minInv: 2.0, minRooms: 6, label: 'Heritage (Proprietorship)' },
    heritageLeased: { pct: 0.20, maxCap: 1.50, minInv: 1.5, minRooms: 6, label: 'Heritage (Leased)' },
    wellness: { pct: 0.15, maxCap: 1.00, minInv: 2.5, minRooms: 15, label: 'Wellness / Ayurveda Resort' },
    expansion: { pct: 0.15, maxCap: 1.00, minInv: 2.0, minRooms: 15, label: 'Expansion Project' },
    wildlifeA: { pct: 0.20, maxCap: 2.50, minInv: 3.0, minRooms: 10, label: 'Wildlife Cat A' },
    wildlifeB: { pct: 0.18, maxCap: 2.00, minInv: 2.5, minRooms: 10, label: 'Wildlife Cat B' },
    wildlifeC: { pct: 0.15, maxCap: 1.50, minInv: 2.0, minRooms: 10, label: 'Wildlife Cat C' },
    large: { pct: 0.15, maxCap: 5.00, minInv: 10.0, minRooms: 50, label: 'Large Scale Project' },
    mega: { pct: 0.18, maxCap: 12.00, minInv: 50.0, minRooms: 100, label: 'Mega Scale Project' },
    ultraMega: { pct: 0.20, maxCap: 25.00, minInv: 100.0, minRooms: 200, label: 'Ultra-Mega Project' }
  };

  document.getElementById('projectKey').addEventListener('change', function() {
    var key = this.value;
    var info = catData[key] || catData.deluxeHotel;
    document.getElementById('catPreview').innerHTML =
      '<strong>' + info.label + ':</strong> ' + (info.pct * 100) + '% Subsidy (Max ₹' + info.maxCap + ' Cr ceiling), Min ' + info.minRooms + ' Rooms, Min ₹' + info.minInv + ' Cr capex.';
  });

  // Calculate Subsidy Function
  window.calculateSubsidy = function() {
    var key = document.getElementById('projectKey').value;
    var info = catData[key] || catData.deluxeHotel;
    var capex = parseFloat(document.getElementById('eligibleCapex').value) || 0;
    var rooms = parseInt(document.getElementById('acRooms').value) || 0;
    var totalEmp = parseInt(document.getElementById('totalEmployees').value) || 0;
    var apEmp = parseInt(document.getElementById('apEmployees').value) || 0;
    var isScSt = document.getElementById('scstOwner').value === 'yes';
    var isRemote = document.getElementById('remoteArea').value === 'yes';
    var withinTime = document.getElementById('withinTimeline').checked;

    var empPct = totalEmp > 0 ? (apEmp / totalEmp) * 100 : 0;
    var empRatioText = document.getElementById('empRatioText');
    if (empRatioText) {
      empRatioText.innerHTML = empPct.toFixed(1) + '% AP Residents (Quota: Min 70%)';
    }

    var effectivePct = info.pct + (isScSt ? 0.05 : 0) + (isRemote ? 0.05 : 0);
    var calculatedAmount = capex * effectivePct;
    var finalAmount = Math.min(calculatedAmount, info.maxCap);

    var isEligible = capex >= info.minInv && rooms >= info.minRooms && empPct >= 70 && withinTime;

    var html =
      '<div class="kpi-row">' +
        '<div class="kpi-card gold">' +
          '<label>Estimated Subsidy</label>' +
          '<div class="val">₹' + finalAmount.toFixed(2) + ' Cr</div>' +
        '</div>' +
        '<div class="kpi-card">' +
          '<label>Sanction Slabs</label>' +
          '<div class="val">' + (effectivePct * 100).toFixed(0) + '%</div>' +
        '</div>' +
      '</div>' +
      '<div style="background:#f6faf7;border:1px solid #d8ebd0;border-radius:10px;padding:12px 14px;font-size:12.5px;">' +
        '<div style="font-weight:700;color:var(--forest);margin-bottom:5px;">Eligibility Status: ' +
          (isEligible ? '<span style="color:#1b8b4a;">✓ Qualified</span>' : '<span style="color:#d9534f;">⚠ Attention Required</span>') +
        '</div>' +
        '<ul style="margin:0;padding-left:16px;line-height:1.5;">' +
          '<li>Eligible Capex: ₹' + capex.toFixed(2) + ' Cr (Min: ₹' + info.minInv + ' Cr)</li>' +
          '<li>Room Keys: ' + rooms + ' Keys (Min: ' + info.minRooms + ' Keys)</li>' +
          '<li>AP Resident Staff: ' + empPct.toFixed(1) + '% (Min: 70%) ' + (empPct >= 70 ? '✓' : '✗ Shortfall') + '</li>' +
          '<li>Category Max Cap Ceiling: ₹' + info.maxCap.toFixed(2) + ' Cr</li>' +
        '</ul>' +
      '</div>' +
      '<div style="font-size:11.5px;color:var(--ink-soft);">' +
        '<strong>Disbursement:</strong> 40% (Commercial opening), 30% (Year 1 audit), 30% (Year 2 audit).' +
      '</div>' +
      '<button type="button" class="btn-primary" style="background:#07261c;margin-top:4px;padding:8px 14px;font-size:12.5px;" onclick="switchSection(\'expert\')">' +
        'Request Pre-Filing CA Review →' +
      '</button>';

    document.getElementById('reportPlaceholder').style.display = 'none';
    var out = document.getElementById('reportOutput');
    out.innerHTML = html;
    out.style.display = 'flex';
  };

  // Auto trigger calculation on load
  setTimeout(calculateSubsidy, 300);

})();
</script>

@endsection
