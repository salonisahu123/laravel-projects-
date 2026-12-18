<!-- =========================================================
     LOOKING TO BUY - ULTRA-COMPACT LUXURY HEADER
     Path: resources/views/frontend/assets/partials/looking-to-buy/header.blade.php
     (Zero-Scroll Compact Height ~45px)
========================================================= -->

<style>
/* =========================================================
   COMPACT HEADER STYLING (ZERO EXCESSIVE SCROLL)
========================================================= */
.ri-header {
    width: 100%;
    margin-bottom: 8px;
    position: relative;
    font-family: 'Plus Jakarta Sans', sans-serif;
}

/* Single-Row Tag & Title */
.ri-header-top-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 2px;
}

.ri-mini-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: #8f6e33;
    background: rgba(223, 183, 108, 0.12);
    border: 1px solid rgba(223, 183, 108, 0.4);
    padding: 2px 8px;
    border-radius: 9999px;
}

.ri-mini-badge::before {
    content: "";
    width: 5px;
    height: 5px;
    background: #dfb76c;
    border-radius: 50%;
    box-shadow: 0 0 5px rgba(223, 183, 108, 0.8);
}

.ri-title-line {
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, #dfb76c 0%, rgba(223, 183, 108, 0.1) 100%);
}

.ri-header-title-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 2px;
}

.ri-header h1 {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 20px;
    font-weight: 800;
    color: #08261b;
    margin: 0;
    letter-spacing: -0.3px;
    line-height: 1.15;
}

.gold-accent {
    background: linear-gradient(135deg, #c58a2b 0%, #dfb76c 60%, #9f6c18 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-style: italic;
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-weight: 700;
    padding-left: 2px;
}

.ri-header p {
    margin: 0;
    color: #5c6c64;
    font-size: 11.5px;
    line-height: 1.35;
    font-weight: 500;
    max-width: 720px;
}

@media (max-width: 768px) {
    .ri-header {
        margin-bottom: 6px;
    }
    .ri-header h1 {
        font-size: 18px;
    }
    .ri-header p {
        font-size: 11px;
    }
}
</style>

<div class="ri-header">

    {{-- Compact Title & Badge Row --}}
    <div class="ri-header-title-row">
        <h1>Looking to <span class="gold-accent">Buy</span></h1>
        <span class="ri-mini-badge">Acquisition Mandate</span>
        <div class="ri-title-line"></div>
    </div>

    {{-- Compact Single-Line Subtitle --}}
    <p>
        Tell us what you need. We'll match live assets and alert you confidentially when something fits.
    </p>

</div>
