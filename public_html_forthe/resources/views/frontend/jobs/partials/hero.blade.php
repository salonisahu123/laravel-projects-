<!-- =========================================================
     HOSPITALITY HERO BANNER
     (Exact Requested Typography & Luxury Design)
========================================================= -->

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
/* =========================================================
   HOSPITALITY HERO BANNER STYLES
========================================================= */
:root {
  --font-heading: 'Cormorant Garamond', 'Playfair Display', Georgia, serif;
  --font-body: 'Plus Jakarta Sans', 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif;
  
  --forest-dark: #041c14;
  --forest: #072d21;
  --forest-mid: #0b4d3b;
  --gold: #d4af37;
  --gold-light: #f4d67b;
  --gold-bright: #e5be75;
}

.hospitality-hero {
  position: relative;
  width: 100%;
  background: #041c14;
  overflow: hidden;
  isolation: isolate;
  border-bottom: 1px solid rgba(212, 175, 55, 0.22);
  font-family: var(--font-body);
}

/* Background gradient & ambient lighting */
.hospitality-hero::before {
  content: "";
  position: absolute;
  inset: 0;
  background: 
    linear-gradient(
      105deg,
      rgba(4, 26, 19, 0.96) 0%,
      rgba(6, 38, 28, 0.90) 45%,
      rgba(8, 48, 35, 0.78) 75%,
      rgba(4, 24, 17, 0.92) 100%
    ),
    url("https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=1920&q=80") center center/cover no-repeat;
  z-index: 0;
  pointer-events: none;
}

.hospitality-hero-glow {
  position: absolute;
  top: -60px;
  right: 15%;
  width: 420px;
  height: 260px;
  background: radial-gradient(circle, rgba(18, 132, 90, 0.25) 0%, transparent 70%);
  filter: blur(60px);
  z-index: 0;
  pointer-events: none;
}

.hospitality-hero-glow-2 {
  position: absolute;
  bottom: -40px;
  left: 8%;
  width: 350px;
  height: 350px;
  background: radial-gradient(circle, rgba(212, 175, 55, 0.18) 0%, transparent 70%);
  filter: blur(55px);
  z-index: 0;
  pointer-events: none;
}

/* Container matching Header */
.main-container.hero-content {
  width: min(1380px, 94%);
  max-width: 1400px;
  margin: 0 auto;
  position: relative;
  z-index: 2;
  padding: 34px 0 44px;
  box-sizing: border-box;
}

.hero-heading {
  display: flex;
  flex-direction: column;
  max-width: 820px;
}

/* Top Pill Badge */
.hero-label {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  align-self: flex-start;
  padding: 5.5px 16px;
  background: rgba(6, 42, 28, 0.88);
  border: 1px solid rgba(46, 204, 113, 0.45);
  border-radius: 999px;
  font-family: var(--font-body) !important;
  font-size: 11px !important;
  font-weight: 700 !important;
  color: #7fe6ad !important;
  text-transform: uppercase !important;
  letter-spacing: 0.08em !important;
  margin-bottom: 14px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
}

.hero-label-dot {
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: #2ecc71;
  box-shadow: 0 0 8px #2ecc71;
  display: inline-block;
  flex-shrink: 0;
}

/* EXACT HEADING TYPOGRAPHY AS REQUESTED */
.hero-content h1 {
  font-family: var(--font-heading) !important;
  font-size: clamp(1.85rem, 3.2vw, 2.65rem) !important;
  line-height: 1.15 !important;
  font-weight: 700 !important;
  letter-spacing: -0.015em !important;
  color: #ffffff !important;
  margin-bottom: 12px !important;
}

.hero-content h1 span {
  color: var(--gold-light) !important;
  font-style: italic !important;
  font-weight: 700 !important;
  display: inline;
}

/* Gold Accent Line */
.hero-gold-line {
  width: 140px;
  height: 2.5px;
  border-radius: 10px;
  margin: 0 0 14px 0;
  background: linear-gradient(90deg, #c99637, #f7de97, transparent);
}

/* Subtitle Paragraph */
.hero-heading p {
  font-family: var(--font-body) !important;
  font-size: 14px !important;
  line-height: 1.65 !important;
  font-weight: 400 !important;
  color: rgba(255, 255, 255, 0.88) !important;
  margin: 0 0 24px 0 !important;
  max-width: 680px !important;
}

/* Premium Search Box */
.premium-search-box {
  display: flex;
  align-items: center;
  background: rgba(255, 255, 255, 0.08);
  border: 1.5px solid rgba(212, 175, 55, 0.45);
  border-radius: 12px;
  padding: 6px 8px 6px 18px;
  backdrop-filter: blur(14px);
  -webkit-backdrop-filter: blur(14px);
  box-shadow: 0 12px 36px rgba(0, 0, 0, 0.35);
  max-width: 640px;
  width: 100%;
  transition: all 0.25s ease;
  box-sizing: border-box;
}

.premium-search-box:focus-within {
  border-color: #f4d67b;
  background: rgba(255, 255, 255, 0.12);
  box-shadow: 0 16px 40px rgba(212, 175, 55, 0.25);
}

.search-input {
  display: flex;
  align-items: center;
  gap: 12px;
  flex: 1;
}

.search-input i {
  color: #f4d67b;
  font-size: 16px;
}

.search-input input {
  width: 100%;
  background: transparent;
  border: none;
  outline: none;
  font-family: var(--font-body);
  font-size: 14px;
  font-weight: 500;
  color: #ffffff;
}

.search-input input::placeholder {
  color: rgba(255, 255, 255, 0.65);
}

.search-button {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 11px 24px;
  background: linear-gradient(135deg, #d4a64b, #f5d787);
  color: #061912;
  font-family: var(--font-body);
  font-size: 13.5px;
  font-weight: 700;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.25s ease;
  white-space: nowrap;
  box-shadow: 0 4px 14px rgba(212, 166, 75, 0.35);
}

.search-button:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(212, 166, 75, 0.5);
  color: #041c14;
}

/* Secondary Navigation Tabs Bar */
.sec-nav-wrap {
  background: rgba(4, 24, 17, 0.94);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border-bottom: 1px solid rgba(212, 175, 55, 0.35);
  box-shadow: 0 4px 18px rgba(0, 0, 0, 0.35);
  padding: 8px 0;
  width: 100%;
  position: relative;
  z-index: 10;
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
  padding: 6px 16px;
  border-radius: 25px;
  font-family: var(--font-body) !important;
  font-size: 12.5px !important;
  font-weight: 600 !important;
  color: rgba(255, 255, 255, 0.9);
  cursor: pointer;
  white-space: nowrap;
  transition: all 0.25s ease;
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.15);
  display: inline-flex;
  align-items: center;
  gap: 6px;
  flex-shrink: 0;
  text-decoration: none;
}

.sec-nav-item:hover {
  background: rgba(212, 175, 55, 0.22);
  color: #f4d67b;
  border-color: rgba(212, 175, 55, 0.45);
}

.sec-nav-item.active {
  background: linear-gradient(135deg, #d4af37, #f4d67b) !important;
  color: #061912 !important;
  font-weight: 700 !important;
  border-color: #d4af37 !important;
  box-shadow: 0 3px 12px rgba(212, 175, 55, 0.4);
}

.sec-nav-item.active i {
  color: #061912 !important;
}

@media (max-width: 768px) {
  .main-container.hero-content {
    padding: 28px 0 36px;
  }
  .premium-search-box {
    flex-direction: column;
    padding: 12px;
    gap: 10px;
  }
  .search-button {
    width: 100%;
    justify-content: center;
  }
}
</style>

<section class="hospitality-hero">
    <div class="hospitality-hero-glow"></div>
    <div class="hospitality-hero-glow-2"></div>

    {{-- Bottom Bar --}}
    @if(view()->exists('frontend.jobs.partials.bottom-bar'))
        @include('frontend.jobs.partials.bottom-bar')
    @endif

    <div class="main-container hero-content">

        <div class="hero-heading">

            <h1>
                Find Your Next
                <span>Hospitality Career</span>
            </h1>

            <div class="hero-gold-line"></div>

            <p>
                Connect with leading hotels, luxury resorts, restaurants and
                hospitality groups. Browse verified jobs across hotel
                operations, front office, kitchen, housekeeping, food &amp;
                beverage, sales, finance and management.
            </p>

        </div>

        <form method="GET"
              action="{{ route('frontend.job.marketplace') ?? '#' }}"
              class="premium-search-box">

            <div class="search-input">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input type="search"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search Hotel Manager, Chef, Front Office, Mumbai..."
                       aria-label="Search Jobs">

            </div>

            <button type="submit"
                    class="search-button">

                <i class="fa-solid fa-briefcase"></i>

                Find Jobs

            </button>

        </form>

    </div>

</section>
