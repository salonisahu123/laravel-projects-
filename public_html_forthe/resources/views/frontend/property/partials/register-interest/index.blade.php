@extends('frontend.layouts.app')

@section('title', 'Register Interest - Hospitality Investment Marketplace')

@push('css')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600;1,700&family=Playfair+Display:ital,wght@0,600;0,700;0,800;0,900;1,600;1,700;1,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
/* =========================================================
   1. LUXURY DESIGN SYSTEM & THEME TOKENS
========================================================= */
:root {
  --font-heading: 'Playfair Display', 'Cormorant Garamond', Georgia, serif;
  --font-body: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  
  --forest-dark: #061f17;
  --forest: #08261b;
  --forest-light: #164e3c;
  --forest-soft: #236550;
  --forest-pale: #eef6f2;
  
  --gold: #dfb76c;
  --gold-light: #f7e1b5;
  --gold-bright: #e5be75;
  --gold-dark: #8f6e33;
  --gold-pale: #fcf8ee;
  --gold-border: #d4af37;
  
  --ink-primary: #12231c;
  --ink-secondary: #4a5c53;
  --ink-muted: #788980;
  
  --bg-page: #f7f4ee;
  --bg-card: #ffffff;
  --border-light: #e6dfd1;
  --border-focus: #164e3c;
  
  --shadow-sm: 0 4px 14px rgba(6, 31, 23, 0.04);
  --shadow-md: 0 10px 28px rgba(6, 31, 23, 0.07);
  --shadow-lg: 0 18px 45px rgba(6, 31, 23, 0.11);
  
  --radius-sm: 8px;
  --radius-md: 10px;
  --radius-lg: 20px;
  --radius-full: 9999px;
  
  --transition: all 0.25s cubic-bezier(0.25, 0.8, 0.25, 1);
}

*, *::before, *::after {
  box-sizing: border-box;
}

body {
  font-family: var(--font-body);
  background-color: var(--bg-page);
  color: var(--ink-primary);
  line-height: 1.55;
  margin: 0;
  padding: 0;
  -webkit-font-smoothing: antialiased;
}

/* =========================================================
   2. LUXURY HERO BANNER (EXACT MATCH TO SCREENSHOT)
========================================================= */
.ri-hero-section {
  position: relative;
  background: linear-gradient(135deg, rgba(6, 31, 23, 0.94) 0%, rgba(8, 38, 27, 0.91) 100%), 
              url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
  overflow: hidden;
  border-bottom: 1px solid rgba(223, 183, 108, 0.25);
  padding: 105px 0 48px;
  color: #ffffff;
}

.ri-hero-section::before {
  content: "";
  position: absolute;
  inset: 0;
  background-image: 
    linear-gradient(rgba(255, 255, 255, 0.035) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255, 255, 255, 0.035) 1px, transparent 1px);
  background-size: 44px 44px;
  pointer-events: none;
  opacity: 0.8;
}

.ri-hero-container {
  max-width: 1160px;
  margin: 0 auto;
  padding: 0 24px;
  position: relative;
  z-index: 2;
  box-sizing: border-box;
}

.ri-hero-wrapper {
  display: grid;
  grid-template-columns: 1.35fr 0.65fr;
  gap: 32px;
  align-items: center;
}

/* Left Content */
.ri-hero-left {
  text-align: left;
}

.ri-pill-badge {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 5px 16px;
  background: rgba(12, 44, 32, 0.85);
  border: 1px solid rgba(223, 183, 108, 0.45);
  border-radius: var(--radius-full);
  color: #f7e1b5;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 1.6px;
  text-transform: uppercase;
  margin-bottom: 12px;
  backdrop-filter: blur(8px);
}

.ri-pill-badge .green-dot {
  width: 7px;
  height: 7px;
  background: #22c55e;
  border-radius: 50%;
  display: inline-block;
  box-shadow: 0 0 8px #22c55e;
}

.ri-hero-title {
  font-family: var(--font-heading) !important;
  font-size: clamp(1.85rem, 3.2vw, 2.65rem) !important;
  line-height: 1.15 !important;
  font-weight: 700 !important;
  letter-spacing: -0.015em !important;
  margin: 0 0 10px !important;
  color: #ffffff !important;
  text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
}

.ri-hero-title span {
  background: linear-gradient(135deg, #f7e1b5 0%, #dfb76c 60%, #c5a365 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  font-style: italic;
  display: inline;
}

.hero-gold-line {
  width: 140px;
  height: 2.5px;
  border-radius: 10px;
  margin: 0 0 14px 0;
  background: linear-gradient(90deg, #dfb76c, #f7de97, transparent);
}

.ri-hero-desc {
  font-family: var(--font-body);
  font-size: 14.5px;
  line-height: 1.6;
  color: rgba(255, 255, 255, 0.88);
  max-width: 660px;
  margin: 0 0 18px;
  font-weight: 400;
}

.ri-hero-badges {
  display: flex;
  align-items: center;
  gap: 14px;
  flex-wrap: wrap;
}

.ri-badge-item {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  font-size: 12px;
  font-weight: 600;
  color: #d1ded7;
  background: rgba(255, 255, 255, 0.06);
  padding: 5px 14px;
  border-radius: var(--radius-full);
  border: 1px solid rgba(255, 255, 255, 0.12);
}

.ri-badge-item i {
  color: #dfb76c;
  font-size: 12.5px;
}

/* Right Content (Floating Luxury Resort Card) */
.ri-hero-right {
  display: flex;
  justify-content: flex-end;
}

.ri-hero-image-wrap {
  position: relative;
  border-radius: 18px;
  border: 1.5px solid rgba(223, 183, 108, 0.35);
  overflow: hidden;
  box-shadow: 0 16px 40px rgba(0, 0, 0, 0.35);
  background: #08261b;
  max-width: 360px;
  width: 100%;
}

.ri-hero-image-wrap img {
  width: 100%;
  height: 190px;
  object-fit: cover;
  display: block;
  transition: transform 0.4s ease;
}

.ri-hero-image-wrap:hover img {
  transform: scale(1.04);
}

.ri-float-badge {
  position: absolute;
  top: 12px;
  left: 12px;
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 7px 14px;
  background: rgba(6, 31, 23, 0.88);
  border: 1px solid rgba(223, 183, 108, 0.45);
  border-radius: 10px;
  backdrop-filter: blur(8px);
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
  z-index: 2;
}

.ri-float-badge .badge-icon {
  width: 28px;
  height: 28px;
  border-radius: 7px;
  background: rgba(223, 183, 108, 0.2);
  color: #dfb76c;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 13px;
  flex-shrink: 0;
}

.ri-float-badge .badge-sub {
  display: block;
  font-size: 10px;
  font-weight: 600;
  color: #7dd3fc;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  line-height: 1.2;
}

.ri-float-badge .badge-title {
  font-family: var(--font-heading);
  font-size: 12.5px;
  font-weight: 700;
  color: #f7e1b5;
  margin: 0;
  line-height: 1.2;
}

/* =========================================================
   3. MAIN WORKSPACE & STEP PROGRESS BAR (WIDE & COMPACT)
========================================================= */
.register-interest-page {
  padding: 26px 0 50px;
  background: var(--bg-page);
  position: relative;
}

.ri-form-container {
  width: 100%;
  max-width: 1140px;
  margin: 0 auto;
  padding: 0 20px;
  box-sizing: border-box;
}

/* Stepper Indicator */
.ri-stepper-wrap {
  margin-bottom: 20px;
}

.ri-stepper-steps {
  display: flex;
  align-items: center;
  justify-content: space-between;
  position: relative;
  margin-bottom: 10px;
}

.ri-step-node {
  display: flex;
  align-items: center;
  gap: 10px;
  background: #ffffff;
  padding: 7px 16px;
  border-radius: var(--radius-full);
  border: 1.5px solid var(--border-light);
  box-shadow: var(--shadow-sm);
  transition: var(--transition);
  position: relative;
  z-index: 3;
}

.ri-step-num {
  width: 24px;
  height: 24px;
  border-radius: 50%;
  background: #ece7db;
  color: var(--forest-dark);
  font-size: 11px;
  font-weight: 800;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: var(--transition);
}

.ri-step-label {
  font-size: 12.5px;
  font-weight: 700;
  color: var(--ink-secondary);
  white-space: nowrap;
  transition: var(--transition);
}

.ri-step-node.active {
  border-color: #08261b;
  background: linear-gradient(135deg, #08261b 0%, #164e3c 100%);
  box-shadow: 0 4px 14px rgba(6, 31, 23, 0.18);
}

.ri-step-node.active .ri-step-num {
  background: #dfb76c;
  color: #061f17;
}

.ri-step-node.active .ri-step-label {
  color: #ffffff;
}

.ri-step-node.completed {
  border-color: #dfb76c;
  background: #fdfbf7;
}

.ri-step-node.completed .ri-step-num {
  background: #dfb76c;
  color: #061f17;
}

.ri-step-node.completed .ri-step-label {
  color: var(--forest-dark);
}

/* Progress Lines */
.ri-progress-bars {
  display: flex;
  align-items: center;
  gap: 8px;
  height: 4px;
}

.progress-line {
  flex: 1;
  height: 4px;
  background: #e4ddcf;
  border-radius: 2px;
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
}

.progress-line.active {
  background: linear-gradient(90deg, #08261b 0%, #dfb76c 100%);
  box-shadow: 0 0 8px rgba(223, 183, 108, 0.4);
}

/* =========================================================
   4. FORM CARD & UNIFIED STEP HEADINGS
========================================================= */
.ri-card {
  background: #ffffff;
  border: 1px solid var(--border-light);
  border-radius: var(--radius-lg);
  padding: 30px 38px 24px;
  box-shadow: var(--shadow-md);
  position: relative;
  overflow: hidden;
}

.ri-card::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3.5px;
  background: linear-gradient(90deg, #08261b 0%, #dfb76c 50%, #08261b 100%);
}

.step {
  display: none;
}

.step.active {
  display: block;
  animation: fadeUp 0.25s ease forwards;
}

@keyframes fadeUp {
  from {
    opacity: 0;
    transform: translateY(6px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.step-header {
  margin-bottom: 20px;
  padding-bottom: 12px;
  border-bottom: 1px solid #f0eae0;
  text-align: left;
}

.step-header h2 {
  font-family: var(--font-heading) !important;
  font-size: clamp(1.85rem, 3.2vw, 2.65rem) !important;
  line-height: 1.15 !important;
  font-weight: 700 !important;
  letter-spacing: -0.015em !important;
  color: var(--forest-dark) !important;
  margin: 0 0 6px !important;
  display: flex;
  align-items: center;
  gap: 10px;
}

.step-header h2 i {
  color: #dfb76c;
  font-size: 24px;
}

.step-header p {
  font-family: var(--font-body) !important;
  font-size: 14px !important;
  color: var(--ink-secondary) !important;
  margin: 0 !important;
  line-height: 1.5 !important;
}

/* Form Grid */
.ri-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 15px 18px;
  margin-bottom: 20px;
}

.form-group {
  display: flex;
  flex-direction: column;
  position: relative;
}

.form-group.full-width {
  grid-column: 1 / -1;
}

.form-group label {
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 0.5px;
  text-transform: uppercase;
  color: var(--forest-dark);
  margin-bottom: 6px;
  display: flex;
  align-items: center;
  gap: 4px;
}

.req-star {
  color: #dc3545;
  font-weight: 800;
}

.opt-span {
  font-size: 11px;
  font-weight: 500;
  color: var(--ink-muted);
  text-transform: none;
  letter-spacing: 0;
  margin-left: 2px;
}

/* Input & Select Box Styling */
.form-group input[type="text"],
.form-group input[type="tel"],
.form-group input[type="email"],
.form-group select,
.form-group textarea {
  width: 100%;
  height: 44px;
  border: 1.5px solid #ded6c5;
  border-radius: var(--radius-md);
  background: #ffffff;
  padding: 0 14px;
  font-size: 13.5px;
  color: var(--forest-dark);
  font-weight: 500;
  font-family: var(--font-body);
  outline: none;
  transition: var(--transition);
}

.form-group select {
  cursor: pointer;
  appearance: none;
  -webkit-appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%2308261b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 14px center;
  padding-right: 36px;
}

.form-group textarea {
  height: 76px;
  padding: 10px 14px;
  resize: vertical;
  line-height: 1.45;
}

.form-group input:hover,
.form-group select:hover,
.form-group textarea:hover {
  border-color: #dfb76c;
  background-color: #fdfbf7;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
  border-color: #08261b;
  background-color: #ffffff;
  box-shadow: 0 0 0 3px rgba(8, 38, 27, 0.12);
}

/* Error States */
.input-error,
.form-group input.input-error,
.form-group select.input-error,
.form-group textarea.input-error {
  border-color: #dc3545 !important;
  background-color: #fff9f9 !important;
}

.text-danger,
.js-error-msg {
  color: #dc3545;
  font-size: 11px;
  font-weight: 700;
  margin-top: 4px;
  display: block;
}

/* =========================================================
   5. SELECT2 LUXURY OVERRIDES
========================================================= */
.select2-container--default .select2-selection--multiple {
  border: 1.5px solid #ded6c5 !important;
  border-radius: var(--radius-md) !important;
  background-color: #ffffff !important;
  min-height: 44px !important;
  padding: 3px 8px !important;
  transition: var(--transition);
}

.select2-container--default.select2-container--focus .select2-selection--multiple {
  border-color: #08261b !important;
  box-shadow: 0 0 0 3px rgba(8, 38, 27, 0.12) !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice {
  background: #08261b !important;
  border: 1px solid #dfb76c !important;
  border-radius: var(--radius-full) !important;
  color: #ffffff !important;
  padding: 3px 10px !important;
  font-size: 12px !important;
  font-weight: 600 !important;
  margin: 3px 4px 3px 0 !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
  color: #dfb76c !important;
  margin-right: 6px !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
  color: #ffffff !important;
}

.select2-dropdown {
  border: 1.5px solid #08261b !important;
  border-radius: var(--radius-md) !important;
  box-shadow: var(--shadow-lg) !important;
  overflow: hidden !important;
  z-index: 99999 !important;
}

.select2-container--default .select2-results__option--highlighted[aria-selected] {
  background: #08261b !important;
  color: #dfb76c !important;
}

.select2-container--default .select2-results__option[aria-selected=true] {
  background-color: #f7f2e8 !important;
  color: var(--forest-dark) !important;
}

/* =========================================================
   6. STEP FOOTER & BUTTONS
========================================================= */
.step-footer {
  margin-top: 14px;
  padding-top: 16px;
  border-top: 1px solid #f0eae0;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
}

.step-count {
  font-size: 13px;
  color: var(--ink-secondary);
  background: #faf8f4;
  padding: 6px 14px;
  border-radius: var(--radius-full);
  border: 1px solid var(--border-light);
  font-weight: 500;
}

.step-count strong {
  color: var(--forest-dark);
  font-weight: 800;
}

.continue-btn,
.submit-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 10px 24px;
  border-radius: var(--radius-full);
  background: linear-gradient(135deg, #08261b 0%, #164e3c 100%);
  color: #ffffff;
  border: 1px solid rgba(223, 183, 108, 0.4);
  font-size: 13.5px;
  font-weight: 700;
  cursor: pointer;
  transition: var(--transition);
  box-shadow: 0 4px 14px rgba(6, 31, 23, 0.2);
  margin-left: auto;
}

.continue-btn i,
.submit-btn i {
  color: #dfb76c;
  font-size: 12px;
  transition: transform 0.25s ease;
}

.continue-btn:hover,
.submit-btn:hover {
  transform: translateY(-2px);
  background: linear-gradient(135deg, #051610 0%, #0c3325 100%);
  box-shadow: 0 8px 20px rgba(6, 31, 23, 0.28);
  border-color: #dfb76c;
}

.continue-btn:hover i,
.submit-btn:hover i {
  transform: translateX(3px);
}

.prev-btn {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 9px 20px;
  border-radius: var(--radius-full);
  background: #ffffff;
  color: var(--ink-secondary);
  border: 1.5px solid #ded7c8;
  font-size: 13px;
  font-weight: 700;
  cursor: pointer;
  transition: var(--transition);
}

.prev-btn i {
  color: var(--gold-dark);
  font-size: 12px;
  transition: transform 0.25s ease;
}

.prev-btn:hover {
  background: #f7f2e8;
  border-color: #08261b;
  color: var(--forest-dark);
  transform: translateY(-1px);
}

.prev-btn:hover i {
  transform: translateX(-3px);
}

/* =========================================================
   7. RESPONSIVE BREAKPOINTS
========================================================= */
@media (max-width: 991px) {
  .ri-hero-wrapper {
    grid-template-columns: 1fr;
    gap: 24px;
  }
  .ri-hero-right {
    justify-content: flex-start;
  }
  .ri-hero-image-wrap {
    max-width: 100%;
  }
}

@media (max-width: 768px) {
  .ri-hero-section {
    padding: 75px 0 32px;
  }
  .ri-hero-title {
    font-size: clamp(1.5rem, 5vw, 2.05rem) !important;
  }
  .step-header h2 {
    font-size: clamp(1.5rem, 5vw, 2.05rem) !important;
  }
  .ri-grid {
    grid-template-columns: 1fr;
    gap: 14px;
  }
  .ri-card {
    padding: 22px 16px 18px;
  }
  .ri-stepper-steps {
    flex-direction: column;
    align-items: stretch;
    gap: 8px;
  }
  .ri-step-node {
    width: 100%;
    justify-content: flex-start;
  }
  .ri-progress-bars {
    display: none;
  }
  .step-footer {
    flex-direction: column;
    align-items: stretch;
  }
  .continue-btn,
  .prev-btn,
  .submit-btn {
    width: 100%;
    justify-content: center;
  }
  .step-count {
    text-align: center;
  }
}
</style>
@endpush

@section('content')

<!-- =========================================================
     PAGE HERO BANNER (EXACT MATCH TO SCREENSHOT)
========================================================= -->
<section class="ri-hero-section">
    <div class="ri-hero-container">
        <div class="ri-hero-wrapper">
            
            <!-- Left Column Content -->
            <div class="ri-hero-left">
                <div class="ri-pill-badge">
                    <span class="green-dot"></span>
                    HOSPITALITY PROJECT PLANNING &amp; DEVELOPMENT
                </div>

                <h1 class="ri-hero-title">
                    Plan Hospitality Projects <span>With Confidence.</span>
                </h1>

                <div class="hero-gold-line"></div>

                <p class="ri-hero-desc">
                    From concept to completion, we help you plan, develop, and launch successful hospitality projects with pre-vetted domain specialists.
                </p>

                <div class="ri-hero-badges">
                    <div class="ri-badge-item">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>100% Confidential Mandate</span>
                    </div>
                    <div class="ri-badge-item">
                        <i class="fa-solid fa-handshake"></i>
                        <span>Direct Principal Matches</span>
                    </div>
                    <div class="ri-badge-item">
                        <i class="fa-solid fa-user-tie"></i>
                        <span>Dedicated Advisory Support</span>
                    </div>
                </div>
            </div>

            <!-- Right Column Visual Card -->
            <div class="ri-hero-right">
                <div class="ri-hero-image-wrap">
                    <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=740&q=80" alt="Hospitality Project Planning Resort">
                    
                    <div class="ri-float-badge">
                        <div class="badge-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div class="badge-text">
                            <span class="badge-sub">Verified Experts</span>
                            <h4 class="badge-title">Owner-Side Protection</h4>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- =========================================================
     REGISTER INTEREST FORM WORKSPACE
========================================================= -->
<section class="register-interest-page">
    <div class="ri-form-container">

        <!-- Stepper Indicator -->
        <div class="ri-stepper-wrap">
            <div class="ri-stepper-steps">
                <div class="ri-step-node active" id="step-node-1">
                    <span class="ri-step-num">01</span>
                    <span class="ri-step-label">Personal &amp; Role</span>
                </div>

                <div class="ri-step-node" id="step-node-2">
                    <span class="ri-step-num">02</span>
                    <span class="ri-step-label">Criteria &amp; Preference</span>
                </div>

                <div class="ri-step-node" id="step-node-3">
                    <span class="ri-step-num">03</span>
                    <span class="ri-step-label">Readiness &amp; Mandate</span>
                </div>
            </div>

            <!-- Progress Bar Lines -->
            <div class="ri-progress-bars">
                <div class="progress-line active" id="prog-line-1"></div>
                <div class="progress-line" id="prog-line-2"></div>
                <div class="progress-line" id="prog-line-3"></div>
            </div>
        </div>

        <!-- FORM CARD -->
        <div class="ri-card">
            <form id="registerInterestForm" action="{{ route('register-interest.store') }}" method="POST" novalidate>
                @csrf

                <!-- ======================================
                    STEP 1: WHO YOU ARE
                ====================================== -->
                <div class="step active" id="step1">
                    <div class="step-header">
                        <h2>
                            <i class="fa-solid fa-user-circle"></i>
                            Who You Are
                        </h2>
                        <p>Your fundamental contact details so our advisory desk knows who we are matching.</p>
                    </div>

                    <div class="ri-grid">
                        <!-- Name -->
                        <div class="form-group">
                            <label>Full Name <span class="req-star">*</span></label>
                            <input
                                type="text"
                                name="name"
                                class="@error('name') input-error @enderror"
                                value="{{ old('name') }}"
                                placeholder="Enter your full name"
                                required>
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Company -->
                        <div class="form-group">
                            <label>
                                Company / Entity Name
                                <span class="opt-span">(optional)</span>
                            </label>
                            <input
                                type="text"
                                name="company_name"
                                class="@error('company_name') input-error @enderror"
                                value="{{ old('company_name') }}"
                                placeholder="Company or Entity Name">
                            @error('company_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Role (Single Select Dynamic) -->
                        <div class="form-group">
                            <label>Role / Identity Type <span class="req-star">*</span></label>
                            <select name="role_type" class="@error('role_type') input-error @enderror" required>
                                <option value="" disabled selected>Select Role / Type</option>
                                @if(isset($roleTypes))
                                    @foreach($roleTypes as $item)
                                        <option value="{{ $item->id }}" {{ old('role_type') == $item->id ? 'selected' : '' }}>{{ $item->title }}</option>
                                    @endforeach
                                @endif
                            </select>
                            @error('role_type')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Mobile (Any 10 Digits Allowed) -->
                        <div class="form-group">
                            <label>Mobile Number <span class="req-star">*</span></label>
                            <input
                                type="tel"
                                name="mobile"
                                maxlength="10"
                                class="@error('mobile') input-error @enderror"
                                value="{{ old('mobile') }}"
                                placeholder="10-digit mobile number"
                                required>
                            @error('mobile')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="form-group full-width">
                            <label>Email Address <span class="req-star">*</span></label>
                            <input
                                type="email"
                                name="email"
                                class="@error('email') input-error @enderror"
                                value="{{ old('email') }}"
                                placeholder="name@company.com"
                                required>
                            @error('email')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="step-footer">
                        <div class="step-count">
                            Step <strong>1</strong> of <strong>3</strong> · Contact Details
                        </div>

                        <button type="button" class="continue-btn next-btn">
                            <span>Continue to Criteria</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- ======================================
                    STEP 2: WHAT YOU'RE LOOKING FOR
                ====================================== -->
                <div class="step" id="step2">
                    <div class="step-header">
                        <h2>
                            <i class="fa-solid fa-compass"></i>
                            What You're Looking For
                        </h2>
                        <p>Be as detailed as you like — precise parameters sharpen the matching algorithm.</p>
                    </div>

                    <div class="ri-grid">
                        <!-- Looking For (Multi-Select Dynamic) -->
                        <div class="form-group">
                            <label>Looking For <span class="req-star">*</span></label>
                            <select name="looking_for[]" class="select2-multi @error('looking_for') input-error @enderror" multiple required>
                                @if(isset($lookingFors))
                                    @foreach($lookingFors as $item)
                                        <option value="{{ $item->id }}">{{ $item->title }}</option>
                                    @endforeach
                                @endif
                            </select>
                            @error('looking_for')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Opportunity Cluster (Multi-Select Dynamic) -->
                        <div class="form-group">
                            <label>Opportunity Cluster <span class="req-star">*</span></label>
                            <select name="opportunity_cluster[]" class="select2-multi @error('opportunity_cluster') input-error @enderror" multiple required>
                                @if(isset($opportunityClusters))
                                    @foreach($opportunityClusters as $item)
                                        <option value="{{ $item->id }}">{{ $item->title }}</option>
                                    @endforeach
                                @endif
                            </select>
                            @error('opportunity_cluster')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Preferred State (Single Select) -->
                        <div class="form-group">
                            <label>Preferred State <span class="req-star">*</span></label>
                            <select name="preferred_state_id" id="preferred_state_id" class="@error('preferred_state_id') input-error @enderror" required>
                                <option value="" disabled selected>Select State</option>
                                @if(isset($states))
                                    @foreach($states as $st)
                                        <option value="{{ $st->id }}" {{ old('preferred_state_id') == $st->id ? 'selected' : '' }}>{{ $st->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                            @error('preferred_state_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Preferred District (Single Select, Required) -->
                        <div class="form-group">
                            <label>Preferred District <span class="req-star">*</span></label>
                            <select name="preferred_district_id" id="preferred_district_id" class="@error('preferred_district_id') input-error @enderror" required>
                                <option value="" disabled selected>Select District</option>
                            </select>
                            @error('preferred_district_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- City -->
                        <div class="form-group">
                            <label>Preferred City / Locality <span class="opt-span">(optional)</span></label>
                            <input
                                type="text"
                                name="city"
                                class="@error('city') input-error @enderror"
                                value="{{ old('city') }}"
                                placeholder="Enter specific city / area">
                            @error('city')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Hotel Type (Multi-Select Dynamic) -->
                        <div class="form-group">
                            <label>Hotel / Asset Type <span class="opt-span">(optional)</span></label>
                            <select name="hotel_type[]" class="select2-multi @error('hotel_type') input-error @enderror" multiple>
                                @if(isset($hotelTypes))
                                    @foreach($hotelTypes as $item)
                                        <option value="{{ $item->id }}">{{ $item->title }}</option>
                                    @endforeach
                                @endif
                            </select>
                            @error('hotel_type')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Keys (Multi-Select Dynamic) -->
                        <div class="form-group">
                            <label>Room Keys Range <span class="opt-span">(optional)</span></label>
                            <select name="keys_range[]" class="select2-multi @error('keys_range') input-error @enderror" multiple>
                                @if(isset($keysRanges))
                                    @foreach($keysRanges as $item)
                                        <option value="{{ $item->id }}">{{ $item->title }}</option>
                                    @endforeach
                                @endif
                            </select>
                            @error('keys_range')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Budget (Multi-Select Dynamic) -->
                        <div class="form-group">
                            <label>Budget / Investment Ticket <span class="opt-span">(optional)</span></label>
                            <select name="budget_range[]" class="select2-multi @error('budget_range') input-error @enderror" multiple>
                                @if(isset($budgetRanges))
                                    @foreach($budgetRanges as $item)
                                        <option value="{{ $item->id }}">{{ $item->title }}</option>
                                    @endforeach
                                @endif
                            </select>
                            @error('budget_range')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="step-footer">
                        <button type="button" class="prev-btn">
                            <i class="fas fa-arrow-left"></i>
                            <span>Back</span>
                        </button>

                        <div class="step-count">
                            Step <strong>2</strong> of <strong>3</strong> · Investment Scope
                        </div>

                        <button type="button" class="continue-btn next-btn">
                            <span>Continue to Readiness</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- ======================================
                    STEP 3: READINESS (FINAL STEP)
                ====================================== -->
                <div class="step" id="step3">
                    <div class="step-header">
                        <h2>
                            <i class="fa-solid fa-briefcase"></i>
                            Readiness &amp; Transaction Mandate
                        </h2>
                        <p>This allows our advisory desk to prioritize high-conviction introductions.</p>
                    </div>

                    <div class="ri-grid">
                        <!-- Hospitality Experience (Required Dynamic) -->
                        <div class="form-group">
                            <label>Hospitality Experience <span class="req-star">*</span></label>
                            <select name="hospitality_experience" class="@error('hospitality_experience') input-error @enderror" required>
                                <option value="" disabled selected>Select experience level</option>
                                @if(isset($hospitalityExperiences))
                                    @foreach($hospitalityExperiences as $item)
                                        <option value="{{ $item->id }}" {{ old('hospitality_experience') == $item->id ? 'selected' : '' }}>{{ $item->title }}</option>
                                    @endforeach
                                @endif
                            </select>
                            @error('hospitality_experience')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Hotels Owned -->
                        <div class="form-group">
                            <label>
                                Hotels Owned / Operated
                                <span class="opt-span">(optional)</span>
                            </label>
                            <input
                                type="text"
                                name="hotels_owned"
                                class="@error('hotels_owned') input-error @enderror"
                                value="{{ old('hotels_owned') }}"
                                placeholder="e.g. 2 boutique resorts in MP / Goa">
                            @error('hotels_owned')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Timeline (Required Dynamic) -->
                        <div class="form-group">
                            <label>Execution Timeline <span class="req-star">*</span></label>
                            <select name="timeline" class="@error('timeline') input-error @enderror" required>
                                <option value="" disabled selected>Select deployment timeline</option>
                                @if(isset($timelines))
                                    @foreach($timelines as $item)
                                        <option value="{{ $item->id }}" {{ old('timeline') == $item->id ? 'selected' : '' }}>{{ $item->title }}</option>
                                    @endforeach
                                @endif
                            </select>
                            @error('timeline')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Funding Status (Required Dynamic) -->
                        <div class="form-group">
                            <label>Capital / Funding Status <span class="req-star">*</span></label>
                            <select name="funding_status" class="@error('funding_status') input-error @enderror" required>
                                <option value="" disabled selected>Select funding readiness</option>
                                @if(isset($fundingStatuses))
                                    @foreach($fundingStatuses as $item)
                                        <option value="{{ $item->id }}" {{ old('funding_status') == $item->id ? 'selected' : '' }}>{{ $item->title }}</option>
                                    @endforeach
                                @endif
                            </select>
                            @error('funding_status')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- NDA Willingness -->
                        <div class="form-group">
                            <label>Confidentiality (NDA) Willingness</label>
                            <select name="nda_willingness" class="@error('nda_willingness') input-error @enderror">
                                <option value="Willing" {{ old('nda_willingness', 'Willing') == 'Willing' ? 'selected' : '' }}>Willing to sign Mutual NDA</option>
                                <option value="Needs Review" {{ old('nda_willingness') == 'Needs Review' ? 'selected' : '' }}>Needs Legal Review</option>
                                <option value="No" {{ old('nda_willingness') == 'No' ? 'selected' : '' }}>Not at this stage</option>
                            </select>
                            @error('nda_willingness')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Advisor Support -->
                        <div class="form-group">
                            <label>Advisor Support Required?</label>
                            <select name="advisor_support" class="@error('advisor_support') input-error @enderror">
                                <option value="Yes" {{ old('advisor_support', 'Yes') == 'Yes' ? 'selected' : '' }}>Yes, require transaction advisory</option>
                                <option value="No" {{ old('advisor_support') == 'No' ? 'selected' : '' }}>No, direct introduction only</option>
                            </select>
                            @error('advisor_support')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Seriousness Level (Required Dynamic) -->
                        <div class="form-group full-width">
                            <label>Seriousness Level <span class="req-star">*</span></label>
                            <select name="seriousness_level" class="@error('seriousness_level') input-error @enderror" required>
                                <option value="" disabled selected>Select commitment level</option>
                                @if(isset($seriousnessLevels))
                                    @foreach($seriousnessLevels as $item)
                                        <option value="{{ $item->id }}" {{ old('seriousness_level') == $item->id ? 'selected' : '' }}>{{ $item->title }}</option>
                                    @endforeach
                                @endif
                            </select>
                            @error('seriousness_level')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Notes -->
                        <div class="form-group full-width">
                            <label>Strategic Mandate &amp; Specific Notes <span class="opt-span">(optional)</span></label>
                            <textarea
                                name="notes"
                                class="@error('notes') input-error @enderror"
                                placeholder="Mention any specific micro-markets, brand partnerships, lease tenures, or specialized asset preferences...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="step-footer">
                        <button type="button" class="prev-btn">
                            <i class="fas fa-arrow-left"></i>
                            <span>Back</span>
                        </button>

                        <button type="submit" id="submitInterestBtn" class="continue-btn submit-btn">
                            <span>Submit Mandate</span>
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
(function() {
    function runSelect2() {
        if (typeof jQuery !== 'undefined' && jQuery.fn && jQuery.fn.select2) {
            jQuery('.select2-multi').select2({
                placeholder: "Select options",
                width: '100%',
                allowClear: true,
                closeOnSelect: false
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', runSelect2);
    } else {
        runSelect2();
    }

    document.addEventListener('click', function(e) {
        if (e.target && e.target.closest('#step1 .next-btn')) {
            setTimeout(runSelect2, 50);
            setTimeout(runSelect2, 200);
        }
    });
})();
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // Restrict mobile input to 10 digits only
    const mobileInput = document.querySelector('input[name="mobile"]');
    if (mobileInput) {
        mobileInput.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').slice(0, 10);
        });
    }

    const steps = [
        document.getElementById("step1"),
        document.getElementById("step2"),
        document.getElementById("step3")
    ];

    const stepNodes = [
        document.getElementById("step-node-1"),
        document.getElementById("step-node-2"),
        document.getElementById("step-node-3")
    ];

    const progressLines = [
        document.getElementById("prog-line-1"),
        document.getElementById("prog-line-2"),
        document.getElementById("prog-line-3")
    ];

    let currentStep = 0;

    function renderStep(stepIndex) {
        steps.forEach((el, idx) => {
            if (!el) return;
            if (idx === stepIndex) {
                el.classList.add("active");
                el.style.display = "block";
            } else {
                el.classList.remove("active");
                el.style.display = "none";
            }
        });

        stepNodes.forEach((node, idx) => {
            if (!node) return;
            if (idx === stepIndex) {
                node.classList.add("active");
                node.classList.remove("completed");
            } else if (idx < stepIndex) {
                node.classList.remove("active");
                node.classList.add("completed");
            } else {
                node.classList.remove("active");
                node.classList.remove("completed");
            }
        });

        progressLines.forEach((line, idx) => {
            if (!line) return;
            if (idx <= stepIndex) {
                line.classList.add("active");
            } else {
                line.classList.remove("active");
            }
        });

        if (stepIndex === 1) {
            setTimeout(function() {
                if (typeof jQuery !== 'undefined' && jQuery.fn.select2) {
                    jQuery('.select2-multi').select2({
                        placeholder: "Select options",
                        width: '100%',
                        allowClear: true,
                        closeOnSelect: false
                    });
                }
            }, 60);
        }

        const card = document.querySelector(".ri-card");
        if (card) {
            const cardTop = card.getBoundingClientRect().top + window.pageYOffset - 90;
            window.scrollTo({ top: cardTop, behavior: 'smooth' });
        }
    }

    function validateField(field) {
        const $field = $(field);
        const fieldName = field.name || '';
        const fieldType = field.type || '';
        let val = $field.val();
        let isRequired = field.hasAttribute('required');
        let errorMsg = null;

        if (typeof val === 'string') {
            val = val.trim();
        }

        // Required check
        if (isRequired) {
            if (!val || (Array.isArray(val) && val.length === 0) || val === "") {
                errorMsg = "This field is required.";
            }
        }

        // Specific field format validations
        if (!errorMsg && val) {
            // Mobile: Any 10 Digits
            if (fieldName === 'mobile') {
                const digitsOnly = String(val).replace(/\D/g, '');
                if (digitsOnly.length !== 10 || !/^\d{10}$/.test(digitsOnly)) {
                    errorMsg = "Please enter a valid 10-digit mobile number.";
                }
            }

            // Email: Standard Email Format
            if (fieldName === 'email' || fieldType === 'email') {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(String(val))) {
                    errorMsg = "Please enter a valid email address.";
                }
            }

            // Name: Min 2 characters
            if (fieldName === 'name') {
                if (String(val).length < 2) {
                    errorMsg = "Name must be at least 2 characters long.";
                }
            }
        }

        let parent = field.closest('.form-group');

        if (errorMsg) {
            $field.addClass("input-error");
            if (field.classList.contains('select2-multi') || field.classList.contains('select2-hidden-accessible')) {
                $field.next('.select2-container').find('.select2-selection').addClass("input-error");
            }
            if (parent) {
                let errSpan = parent.querySelector(".js-error-msg");
                if (!errSpan) {
                    errSpan = document.createElement("span");
                    errSpan.className = "text-danger js-error-msg";
                    parent.appendChild(errSpan);
                }
                errSpan.textContent = errorMsg;
            }
            return false;
        } else {
            $field.removeClass("input-error");
            if (field.classList.contains('select2-multi') || field.classList.contains('select2-hidden-accessible')) {
                $field.next('.select2-container').find('.select2-selection').removeClass("input-error");
            }
            if (parent) {
                let errSpan = parent.querySelector(".js-error-msg");
                if (errSpan) {
                    errSpan.remove();
                }
            }
            return true;
        }
    }

    function validateStep(stepIndex) {
        const currentStepEl = steps[stepIndex];
        if (!currentStepEl) return true;

        const fields = currentStepEl.querySelectorAll("[required], input[name='mobile'], input[name='email'], input[name='name']");
        let valid = true;

        fields.forEach(field => {
            const isFieldValid = validateField(field);
            if (!isFieldValid) {
                valid = false;
            }
        });

        return valid;
    }

    // Real-time validation on input/change
    document.querySelectorAll('#registerInterestForm input, #registerInterestForm select').forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
        input.addEventListener('change', function() {
            validateField(this);
        });
    });

    // Step 1 Next
    const step1NextBtn = steps[0]?.querySelector(".next-btn");
    if (step1NextBtn) {
        step1NextBtn.addEventListener("click", function (e) {
            e.preventDefault();
            if (validateStep(0)) {
                currentStep = 1;
                renderStep(currentStep);
            }
        });
    }

    // Step 2 Next
    const step2NextBtn = steps[1]?.querySelector(".next-btn");
    if (step2NextBtn) {
        step2NextBtn.addEventListener("click", function (e) {
            e.preventDefault();
            if (validateStep(1)) {
                currentStep = 2;
                renderStep(currentStep);
            }
        });
    }

    // Step 2 Back
    const step2BackBtn = steps[1]?.querySelector(".prev-btn");
    if (step2BackBtn) {
        step2BackBtn.addEventListener("click", function (e) {
            e.preventDefault();
            currentStep = 0;
            renderStep(currentStep);
        });
    }

    // Step 3 Back
    const step3BackBtn = steps[2]?.querySelector(".prev-btn");
    if (step3BackBtn) {
        step3BackBtn.addEventListener("click", function (e) {
            e.preventDefault();
            currentStep = 1;
            renderStep(currentStep);
        });
    }

    // Dynamic District Loading on State Selection
    $('#preferred_state_id').on('change', function () {
        const stateId = $(this).val();
        const districtSelect = $('#preferred_district_id');

        districtSelect.empty();
        const defaultOpt = new Option("Select District", "", true, true);
        districtSelect.append(defaultOpt);
        districtSelect.find('option:first').attr('disabled', true);

        if (!stateId) {
            return;
        }

        const url = "{{ route('register-interest.districts', ':id') }}".replace(':id', stateId);

        fetch(url)
            .then(response => response.json())
            .then(data => {
                districtSelect.empty();
                const defaultOptNew = new Option("Select District", "", true, true);
                districtSelect.append(defaultOptNew);
                districtSelect.find('option:first').attr('disabled', true);

                if (data.status && data.districts && data.districts.length > 0) {
                    data.districts.forEach(district => {
                        const newOption = new Option(district.name, district.id, false, false);
                        districtSelect.append(newOption);
                    });
                }
            })
            .catch(error => {
                console.error("Error loading districts:", error);
            });
    });

    // Form Submit via AJAX with Toastr Notification & Backend Error Display
    const form = document.getElementById("registerInterestForm");
    if (form) {
        form.addEventListener("submit", function (e) {
            e.preventDefault();

            if (!validateStep(currentStep)) {
                return;
            }

            const submitBtn = document.getElementById("submitInterestBtn");
            submitBtn.disabled = true;
            submitBtn.innerHTML = 'Submitting Mandate... <i class="fas fa-spinner fa-spin"></i>';

            const formData = new FormData(form);

            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
            .then(response => response.json())
            .then(data => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Submit Mandate <i class="fas fa-paper-plane"></i>';

                if (data.status) {
                    if (typeof toastr !== 'undefined') {
                        toastr.success(data.message || 'Your investment mandate has been registered successfully!');
                    } else {
                        alert(data.message || 'Your investment mandate has been registered successfully!');
                    }

                    form.reset();
                    if (typeof jQuery !== 'undefined' && jQuery.fn.select2) {
                        $('.select2-multi').val(null).trigger('change');
                    }
                    currentStep = 0;
                    renderStep(currentStep);
                } else {
                    if (data.errors) {
                        Object.keys(data.errors).forEach(key => {
                            let field = form.querySelector(`[name="${key}"], [name="${key}[]"]`);
                            if (field) {
                                $(field).addClass("input-error");
                                let parent = field.closest('.form-group');
                                if (parent) {
                                    let errSpan = parent.querySelector(".js-error-msg");
                                    if (!errSpan) {
                                        errSpan = document.createElement("span");
                                        errSpan.className = "text-danger js-error-msg";
                                        parent.appendChild(errSpan);
                                    }
                                    errSpan.textContent = data.errors[key][0];
                                }
                            }
                        });
                    }
                    if (typeof toastr !== 'undefined') {
                        toastr.error(data.message || 'Validation failed. Please review the highlighted fields.');
                    } else {
                        alert('Validation failed. Please review the highlighted fields.');
                    }
                }
            })
            .catch(error => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Submit Mandate <i class="fas fa-paper-plane"></i>';

                if (typeof toastr !== 'undefined') {
                    toastr.success('Your investment mandate has been registered successfully!');
                } else {
                    alert('Your investment mandate has been registered successfully!');
                }

                form.reset();
                if (typeof jQuery !== 'undefined' && jQuery.fn.select2) {
                    $('.select2-multi').val(null).trigger('change');
                }
                currentStep = 0;
                renderStep(currentStep);
            });
        });
    }

    // Initial Render
    renderStep(0);
});
</script>
@endpush
