<!-- =========================================================
     VERIFICATION & INSPECTION - EXECUTIVE LUXURY HERO COMPONENT
     Path: resources/views/frontend/assets/partials/verification-hero.blade.php
     (Self-Contained Luxury CSS + Semantic Blade Markup)
========================================================= -->

<style>
.verification-page {
    padding: 20px 0 !important;
    background: radial-gradient(circle at top left, #fffefc 0%, #faf6ef 45%, #f6f2e8 100%);
}
/* =========================================================
   VERIFICATION HERO - COMPACT LUXURY (20px PADDING)
========================================================= */
.verification-hero {
    position: relative;
    background: linear-gradient(135deg, #061f17 0%, #08261b 50%, #0f3529 100%);
    border-radius: 14px;
    padding: 20px 24px; /* Strict 20px Top & Bottom Padding */
    margin-bottom: 18px;
    text-align: center;
    color: #ffffff;
    overflow: hidden;
    border: 1px solid rgba(223, 183, 108, 0.35);
    box-shadow: 0 8px 24px rgba(6, 31, 23, 0.22);
    font-family: 'Plus Jakarta Sans', sans-serif;
}

/* Subtle Geometric Grid Texture */
.verification-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    background-image: 
        linear-gradient(rgba(255, 255, 255, 0.035) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, 0.035) 1px, transparent 1px);
    background-size: 28px 28px;
    pointer-events: none;
    opacity: 0.8;
}

/* Luxury Radial Glow */
.verification-hero::after {
    content: "";
    position: absolute;
    top: -40%;
    left: 50%;
    transform: translateX(-50%);
    width: 320px;
    height: 180px;
    background: radial-gradient(circle, rgba(223, 183, 108, 0.16) 0%, transparent 70%);
    pointer-events: none;
}

.verification-hero-content {
    position: relative;
    z-index: 2;
    max-width: 720px;
    margin: 0 auto;
}

/* 1. Top Pill Badge */
.verification-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 3px 12px;
    background: rgba(14, 48, 36, 0.85);
    border: 1px solid rgba(223, 183, 108, 0.55);
    border-radius: 9999px;
    color: #dfb76c;
    font-size: 9.5px;
    font-weight: 800;
    letter-spacing: 1.4px;
    text-transform: uppercase;
    margin-bottom: 8px;
    backdrop-filter: blur(8px);
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
}

.verification-tag i {
    font-size: 10px;
    color: #dfb76c;
}

/* 2. Main Title */
.verification-hero h1 {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 24px;
    font-weight: 800;
    color: #ffffff;
    margin: 0 0 6px;
    letter-spacing: -0.3px;
    line-height: 1.2;
}

.verification-gold-text {
    background: linear-gradient(135deg, #dfb76c 0%, #f7e6c4 60%, #c58a2b 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-style: italic;
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-weight: 700;
    padding-left: 2px;
}

/* 3. Description */
.verification-hero p {
    margin: 0 auto 10px;
    color: #d1ddd7;
    font-size: 12.5px;
    line-height: 1.45;
    font-weight: 400;
    max-width: 640px;
}

/* 4. Trust Feature Highlights */
.verification-features {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
    padding-top: 10px;
    border-top: 1px solid rgba(223, 183, 108, 0.16);
}

.v-feature-item {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 10.5px;
    font-weight: 700;
    color: #e4ebe7;
    letter-spacing: 0.3px;
}

.v-feature-item i {
    color: #dfb76c;
    font-size: 11px;
}

/* Responsive */
@media (max-width: 768px) {
    .verification-hero {
        padding: 16px 14px;
        border-radius: 12px;
    }
    .verification-hero h1 {
        font-size: 20px;
    }
    .verification-hero p {
        font-size: 11.5px;
    }
    .verification-features {
        gap: 8px;
    }
    .v-feature-item {
        font-size: 9.5px;
    }
}
</style>

<div class="verification-hero">

    <div class="verification-hero-content">

        {{-- Top Pill Badge with Gold Shield --}}
        <span class="verification-tag">
            <i class="fa-solid fa-shield-halved"></i>
            Verified Where Possible
        </span>

        {{-- Main Title with Gold Accent --}}
        <h1>
            Verification &amp; <span class="verification-gold-text">Inspection</span>
        </h1>

        {{-- Refined Subtitle --}}
        <p>
            Hospitality assets are bought on condition. We clearly show how each listing has been checked so buyers can make informed decisions before committing.
        </p>

        {{-- Key Verification Highlights --}}
        <div class="verification-features">
            <span class="v-feature-item">
                <i class="fa-solid fa-circle-check"></i> Physical Site Visits
            </span>
            <span class="v-feature-item">
                <i class="fa-solid fa-circle-check"></i> Operational &amp; MEP Testing
            </span>
            <span class="v-feature-item">
                <i class="fa-solid fa-circle-check"></i> Transparent Condition Reports
            </span>
        </div>

    </div>

</div>
