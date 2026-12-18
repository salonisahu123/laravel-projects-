<!-- =========================================================
     LUXURY COMPACT PACKAGE DEALS SECTION
     Hospitality Asset Marketplace Whole-Set Opportunities
     Ultra-Compact Height & Zero Excessive Scrolling
========================================================= -->

<!-- Google Fonts & Font Awesome 6 -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600;1,700&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

<style>
/* =========================================================
   1. LUXURY THEME TOKENS & ULTRA-COMPACT BASE
========================================================= */
:root {
    --pkg-forest-dark: #061f17;
    --pkg-forest: #08261b;
    --pkg-forest-light: #123a34;
    --pkg-forest-soft: #1d4f47;
    --pkg-forest-pale: #eef7f3;
    
    --pkg-gold: #dfb76c;
    --pkg-gold-light: #f7e1b5;
    --pkg-gold-bright: #e5be75;
    --pkg-gold-dark: #8f6e33;
    --pkg-gold-pale: #fcf8ee;
    --pkg-gold-border: #d8bc84;
    
    --pkg-ink-primary: #12231c;
    --pkg-ink-secondary: #4a5c53;
    --pkg-ink-muted: #6e746f;
    
    --pkg-bg-page: #f7f3ea;
    --pkg-bg-card: #ffffff;
    --pkg-border: #e2dac9;
    --pkg-border-light: #ece5d6;
    
    --pkg-shadow-sm: 0 4px 12px rgba(6, 31, 23, 0.04);
    --pkg-shadow-md: 0 8px 24px rgba(6, 31, 23, 0.08);
    --pkg-shadow-lg: 0 16px 36px rgba(6, 31, 23, 0.16);
    
    --pkg-radius-sm: 8px;
    --pkg-radius-md: 12px;
    --pkg-radius-lg: 18px;
    --pkg-radius-full: 999px;
    
    --pkg-transition: all 0.25s cubic-bezier(0.25, 0.8, 0.25, 1);
}

*, *::before, *::after {
    box-sizing: border-box;
}

/* =========================================================
   2. SECTION WRAPPER (COMPACT LUXURY BACKGROUND)
========================================================= */
.package-deals-section {
    position: relative;
    padding: 18px 0 24px;
    overflow: hidden;
    background: 
        radial-gradient(circle at top left, rgba(223, 183, 108, 0.12), transparent 35%),
        radial-gradient(circle at bottom right, rgba(223, 183, 108, 0.10), transparent 35%),
        linear-gradient(90deg, #f9f6ef 0%, #f4efe4 18%, #fbf8f1 40%, #f6f1e7 60%, #fbf8f1 82%, #f7f3ea 100%);
}

.package-deals-section::before {
    content: "";
    position: absolute;
    inset: 0;
    background: 
        linear-gradient(rgba(255, 255, 255, 0.35), rgba(255, 255, 255, 0.35)),
        repeating-linear-gradient(
            -45deg,
            transparent 0px,
            transparent 8px,
            rgba(0, 0, 0, 0.015) 8px,
            rgba(0, 0, 0, 0.015) 9px
        );
    pointer-events: none;
}

.package-deals-section .main-container {
    width: min(1380px, 94%);
    margin: 0 auto;
    position: relative;
    z-index: 2;
}

/* =========================================================
   3. UNIFIED SECTION HEADER (EXACT 26PX HIERARCHY)
========================================================= */
.package-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 16px;
    margin-bottom: 16px;
    animation: packageFadeDown 0.5s ease;
}

.package-header-left {
    max-width: 680px;
}

.package-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.8px;
    text-transform: uppercase;
    color: var(--pkg-gold-dark);
    margin-bottom: 3px;
}

.package-label::before {
    content: "";
    width: 16px;
    height: 2px;
    background: #dfb76c;
}

.package-header h2 {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 26px;
    font-weight: 800;
    line-height: 1.2;
    color: var(--pkg-forest-dark);
    margin: 0 0 3px;
    letter-spacing: -0.3px;
}

.package-header p {
    margin: 0;
    color: var(--pkg-ink-secondary);
    font-size: 13.5px;
    line-height: 1.45;
    font-weight: 500;
    max-width: 650px;
}

.package-header-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 16px;
    background: #ffffff;
    border: 1px solid var(--pkg-border);
    border-radius: var(--pkg-radius-full);
    font-size: 12px;
    font-weight: 700;
    color: var(--pkg-forest-dark);
    box-shadow: var(--pkg-shadow-sm);
    white-space: nowrap;
}

.package-header-badge i {
    color: var(--pkg-gold-dark);
    font-size: 11px;
}

/* =========================================================
   4. PACKAGE GRID & CARDS (COMPACT LUXURY DESIGN)
========================================================= */
.package-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    align-items: stretch;
}

.package-card {
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    text-decoration: none;
    min-height: 210px;
    padding: 22px 24px;
    border-radius: var(--pkg-radius-lg);
    overflow: hidden;
    background: linear-gradient(145deg, #0b2f23 0%, #061f17 100%);
    box-shadow: 0 8px 24px rgba(6, 31, 23, 0.14), inset 0 1px rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(223, 183, 108, 0.15);
    border-top: 3px solid transparent;
    transition: var(--pkg-transition);
    isolation: isolate;
}

/* Subtle Architectural Grid Lines Overlay */
.package-card::before {
    content: "";
    position: absolute;
    inset: 0;
    background: repeating-linear-gradient(
        -55deg,
        rgba(255, 255, 255, 0.015) 0px,
        rgba(255, 255, 255, 0.015) 2px,
        transparent 2px,
        transparent 11px
    );
    opacity: 0.6;
    pointer-events: none;
    z-index: 0;
    transition: var(--pkg-transition);
}

/* Top Right Soft Glow Circle */
.package-card::after {
    content: "";
    position: absolute;
    width: 160px;
    height: 160px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(223, 183, 108, 0.10), transparent 70%);
    right: -40px;
    top: -40px;
    z-index: 0;
    pointer-events: none;
}

/* Card Elements Z-Index */
.package-card .package-icon,
.package-card h3,
.package-card p,
.package-card span {
    position: relative;
    z-index: 2;
}

/* Card Icon */
.package-icon {
    width: 44px;
    height: 44px;
    border-radius: var(--pkg-radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(180deg, rgba(223, 183, 108, 0.20), rgba(223, 183, 108, 0.08));
    border: 1px solid rgba(223, 183, 108, 0.3);
    margin-bottom: 14px;
    transition: var(--pkg-transition);
    box-shadow: inset 0 1px rgba(255, 255, 255, 0.1), 0 6px 14px rgba(0, 0, 0, 0.2);
}

.package-icon i {
    font-size: 18px;
    color: var(--pkg-gold);
    transition: var(--pkg-transition);
}

/* Card Title */
.package-card h3 {
    font-family: 'Playfair Display', Georgia, serif;
    color: #ffffff;
    font-size: 19px;
    font-weight: 700;
    line-height: 1.3;
    margin: 0 0 8px;
    letter-spacing: -0.2px;
    transition: var(--pkg-transition);
}

.package-card h3::after {
    content: "";
    display: block;
    width: 32px;
    height: 2px;
    margin-top: 10px;
    background: linear-gradient(90deg, #dfb76c, transparent);
}

/* Card Paragraph */
.package-card p {
    color: #c5d4cd;
    font-size: 12.5px;
    line-height: 1.55;
    margin: 0 0 14px;
    flex: 1;
    font-weight: 400;
}

/* Bottom CTA / Tag */
.package-card span {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--pkg-gold);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    transition: var(--pkg-transition);
    position: relative;
    padding-left: 14px;
    width: max-content;
}

.package-card span::before {
    content: "";
    position: absolute;
    left: 0;
    top: 50%;
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--pkg-gold);
    transform: translateY(-50%);
}

.package-card span i {
    font-size: 11px;
    transition: transform 0.25s ease;
}

/* =========================================================
   5. LUXURY HOVER EFFECTS
========================================================= */
.package-card:hover {
    transform: translateY(-5px);
    border-color: rgba(223, 183, 108, 0.4);
    border-top-color: var(--pkg-gold);
    box-shadow: 0 16px 36px rgba(6, 31, 23, 0.28), 0 0 25px rgba(223, 183, 108, 0.12);
}

.package-card:hover::before {
    opacity: 0.85;
}

.package-card:hover .package-icon {
    background: var(--pkg-gold);
    transform: rotate(-6deg) scale(1.08);
    box-shadow: 0 8px 20px rgba(223, 183, 108, 0.35);
}

.package-card:hover .package-icon i {
    color: #061f17;
}

.package-card:hover h3 {
    color: #f7e1b5;
}

.package-card:hover span {
    color: #ffe4b1;
    letter-spacing: 1.4px;
}

.package-card:hover span i {
    transform: translateX(5px);
}

/* =========================================================
   6. ANIMATIONS
========================================================= */
@keyframes packageFadeDown {
    from {
        opacity: 0;
        transform: translateY(-15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes packageFadeUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.package-card {
    animation: packageFadeUp 0.45s ease both;
}

.package-card:nth-child(1) { animation-delay: 0.05s; }
.package-card:nth-child(2) { animation-delay: 0.10s; }
.package-card:nth-child(3) { animation-delay: 0.15s; }
.package-card:nth-child(4) { animation-delay: 0.20s; }
.package-card:nth-child(5) { animation-delay: 0.25s; }
.package-card:nth-child(6) { animation-delay: 0.30s; }

/* =========================================================
   7. RESPONSIVE BREAKPOINTS
========================================================= */
@media (max-width: 1100px) {
    .package-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }
}

@media (max-width: 768px) {
    .package-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    .package-header h2 {
        font-size: 24px;
    }
    .package-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }
    .package-card {
        padding: 18px 20px;
        min-height: auto;
    }
}

@media (max-width: 480px) {
    .package-card h3 {
        font-size: 18px;
    }
    .package-card p {
        font-size: 12px;
    }
}
</style>

<!-- =========================================================
     PACKAGE DEALS SECTION HTML MARKUP
========================================================= -->
<section class="package-deals-section" id="packageDealsSection">
    <div class="main-container">

        <!-- Unified Header (Exact Same Style as Marketplace) -->
        <div class="package-header">
            <div class="package-header-left">
                <span class="package-label">
                    Complete Business Packages
                </span>

                <h2>
                    Package Deals
                </h2>

                <p>
                    Whole-set opportunities — entire FF&E, restaurant, banquet, kitchen and resort lots. Cost-effective turnkey fitouts handled advisor-led with inspection support.
                </p>
            </div>

            <div class="package-header-badge">
                <i class="fa-solid fa-boxes-stacked"></i>
                <span>6 Turnkey Lots</span>
            </div>
        </div>

        <!-- 6 Package Deal Cards -->
        <div class="package-grid">

            <!-- Card 1: Hotel FF&E -->
            <a href="javascript:void(0)" class="package-card" data-package="hotel-ffe">
                <div class="package-icon">
                    <i class="fa-solid fa-bed"></i>
                </div>
                <h3>Entire Hotel FF&amp;E Package</h3>
                <p>All furniture, fixtures &amp; equipment from a hotel — fit out a new property in one unified move.</p>
                <span>
                    Whole-Set Opportunity
                    <i class="fa-solid fa-arrow-right-long"></i>
                </span>
            </a>

            <!-- Card 2: Restaurant Package -->
            <a href="javascript:void(0)" class="package-card" data-package="restaurant">
                <div class="package-icon">
                    <i class="fa-solid fa-utensils"></i>
                </div>
                <h3>Entire Restaurant Package</h3>
                <p>Commercial kitchen, F&amp;B dining furniture, crockery and service equipment as a complete set.</p>
                <span>
                    Whole-Set Opportunity
                    <i class="fa-solid fa-arrow-right-long"></i>
                </span>
            </a>

            <!-- Card 3: Banquet Package -->
            <a href="javascript:void(0)" class="package-card" data-package="banquet">
                <div class="package-icon">
                    <i class="fa-solid fa-champagne-glasses"></i>
                </div>
                <h3>Entire Banquet Package</h3>
                <p>Banquet furniture, modular staging, acoustic lighting and heavy banquet service inventory at scale.</p>
                <span>
                    Whole-Set Opportunity
                    <i class="fa-solid fa-arrow-right-long"></i>
                </span>
            </a>

            <!-- Card 4: Kitchen Package -->
            <a href="javascript:void(0)" class="package-card" data-package="kitchen">
                <div class="package-icon">
                    <i class="fa-solid fa-kitchen-set"></i>
                </div>
                <h3>Entire Kitchen Package</h3>
                <p>Heavy commercial cooking, deep refrigeration, prep counters and exhaust systems ready to relocate.</p>
                <span>
                    Whole-Set Opportunity
                    <i class="fa-solid fa-arrow-right-long"></i>
                </span>
            </a>

            <!-- Card 5: Resort Liquidation -->
            <a href="javascript:void(0)" class="package-card" data-package="resort-liquidation">
                <div class="package-icon">
                    <i class="fa-solid fa-hotel"></i>
                </div>
                <h3>Entire Resort Liquidation</h3>
                <p>Whole resort assets — FF&amp;E, MEP systems, wellness, poolside &amp; outdoor furniture under one mandate.</p>
                <span>
                    Whole-Set Opportunity
                    <i class="fa-solid fa-arrow-right-long"></i>
                </span>
            </a>

            <!-- Card 6: Equipment Warehouse -->
            <a href="javascript:void(0)" class="package-card" data-package="warehouse">
                <div class="package-icon">
                    <i class="fa-solid fa-warehouse"></i>
                </div>
                <h3>Hotel Equipment Warehouse</h3>
                <p>Multiple hotel inventory lots available together including guestroom furniture and operating assets.</p>
                <span>
                    Whole-Set Opportunity
                    <i class="fa-solid fa-arrow-right-long"></i>
                </span>
            </a>

        </div>

    </div>
</section>

<!-- =========================================================
     JAVASCRIPT LOGIC
========================================================= -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".package-card").forEach(function (card) {
        card.addEventListener("click", function (e) {
            const href = this.getAttribute("href");
            if (href && href !== "javascript:void(0)" && href !== "#" && href !== "") {
                window.location.href = href;
            }
        });
    });
});
</script>
