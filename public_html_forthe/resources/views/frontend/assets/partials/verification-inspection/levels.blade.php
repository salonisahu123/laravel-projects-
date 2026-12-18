<!-- =========================================================
     VERIFICATION LEVELS - BESPOKE EXECUTIVE LUXURY 4-TIER
     Path: resources/views/frontend/assets/partials/verification-levels.blade.php
     (Ultra-Clear High Contrast Premium Typography & Icons)
========================================================= -->

<!-- Google Fonts Import for Guaranteed Luxury Rendering -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600;1,700&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

<style>
/* =========================================================
   HIGH CONTRAST EXECUTIVE LUXURY TYPOGRAPHY & CARDS
========================================================= */
.verification-levels {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin: 20px 0 28px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    -webkit-font-smoothing: antialiased;
}

/* Base Level Card */
.verification-level {
    position: relative;
    background: #ffffff;
    border: 1.5px solid #dcd3c1;
    border-radius: 14px;
    padding: 20px 16px 18px;
    box-shadow: 0 4px 16px rgba(8, 38, 27, 0.05);
    transition: all 0.28s cubic-bezier(0.2, 0.8, 0.2, 1);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

/* Card Top Gold Accent Line */
.verification-level::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3.5px;
    background: #ded6c5;
    transition: all 0.28s ease;
}

.verification-level:hover {
    transform: translateY(-4px);
    border-color: #08261b;
    box-shadow: 0 10px 28px rgba(8, 38, 27, 0.12);
}

.verification-level:hover::before {
    background: linear-gradient(90deg, #c58a2b 0%, #dfb76c 100%);
}

/* Icon Box */
.level-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: #f5f0e4;
    color: #08261b;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    margin-bottom: 14px;
    transition: all 0.28s ease;
    border: 1.5px solid #e2d7c5;
}

.verification-level:hover .level-icon {
    background: #08261b;
    color: #dfb76c;
    border-color: #08261b;
    transform: scale(1.05);
}

/* Level Content */
.level-content {
    flex: 1;
    display: flex;
    flex-direction: column;
}

/* High Contrast Level Badge */
.level-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: #8c6a28;
    margin-bottom: 4px;
}

.level-badge::before {
    content: "";
    width: 6px;
    height: 6px;
    background: #dfb76c;
    border-radius: 50%;
    display: inline-block;
}

/* High Contrast Title */
.level-content h3 {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 18px;
    font-weight: 800;
    color: #041a12;
    margin: 0 0 8px;
    line-height: 1.25;
    letter-spacing: -0.3px;
}

/* High Contrast Description */
.level-content p {
    margin: 0;
    color: #2c3e35;
    font-size: 12.5px;
    line-height: 1.55;
    font-weight: 500;
}

.level-content p strong {
    color: #041a12;
    font-weight: 700;
}

/* =========================================================
   ACTIVE / HIGHEST TIER CARD (LEVEL 3 - ROYAL EMERALD & GOLD)
========================================================= */
.verification-level.active {
    background: linear-gradient(145deg, #051a13 0%, #08261b 60%, #0f3529 100%);
    border: 1.5px solid #dfb76c;
    box-shadow: 0 10px 30px rgba(6, 31, 23, 0.28);
}

.verification-level.active::before {
    background: linear-gradient(90deg, #dfb76c 0%, #f7e6c4 50%, #c58a2b 100%);
}

.verification-level.active .level-icon {
    background: rgba(223, 183, 108, 0.15);
    color: #dfb76c;
    border-color: rgba(223, 183, 108, 0.5);
}

.verification-level.active .level-badge {
    color: #dfb76c;
    font-weight: 800;
}

.verification-level.active .level-badge::before {
    background: #dfb76c;
    box-shadow: 0 0 6px rgba(223, 183, 108, 0.9);
}

.verification-level.active h3 {
    color: #ffffff;
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 18px;
}

.verification-level.active p {
    color: #e2ede7;
    font-weight: 450;
}

.verification-level.active p strong {
    color: #ffffff;
    font-weight: 700;
}

.verification-level.active:hover {
    box-shadow: 0 14px 36px rgba(8, 38, 27, 0.38);
    border-color: #f7d68d;
}

/* Responsive */
@media (max-width: 992px) {
    .verification-levels {
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }
}

@media (max-width: 576px) {
    .verification-levels {
        grid-template-columns: 1fr;
        gap: 12px;
    }
    .verification-level {
        padding: 16px 14px;
    }
}
</style>

<div class="verification-levels">

    <!-- LEVEL 0: LISTED -->
    <div class="verification-level">
        <div class="level-icon">
            <i class="fa-solid fa-clipboard-list"></i>
        </div>
        <div class="level-content">
            <span class="level-badge">LEVEL 0</span>
            <h3>Listed</h3>
            <p>
                <strong>Seller's declaration.</strong> Specifications and condition are indicative until verified by our audit team.
            </p>
        </div>
    </div>

    <!-- LEVEL 1: PHOTOS VERIFIED -->
    <div class="verification-level">
        <div class="level-icon">
            <i class="fa-solid fa-camera-retro"></i>
        </div>
        <div class="level-content">
            <span class="level-badge">LEVEL 1</span>
            <h3>Photos Verified</h3>
            <p>
                <strong>Visual audit complete.</strong> Live geotagged photos and walk-through videos verified against listing specs.
            </p>
        </div>
    </div>

    <!-- LEVEL 2: DOCS VERIFIED -->
    <div class="verification-level">
        <div class="level-icon">
            <i class="fa-solid fa-file-shield"></i>
        </div>
        <div class="level-content">
            <span class="level-badge">LEVEL 2</span>
            <h3>Docs Verified</h3>
            <p>
                <strong>Paperwork checked.</strong> Original invoices, AMC logs, ownership records and warranty certificates verified.
            </p>
        </div>
    </div>

    <!-- LEVEL 3: INSPECTION VERIFIED (PREMIUM TIER) -->
    <div class="verification-level active">
        <div class="level-icon">
            <i class="fa-solid fa-shield-halved"></i>
        </div>
        <div class="level-content">
            <span class="level-badge">LEVEL 3 &bull; HIGHEST TRUST</span>
            <h3>Inspection Verified</h3>
            <p>
                <strong>100% Onsite Inspected.</strong> Physically inspected and tested on-ground by our approved hotel engineering team.
            </p>
        </div>
    </div>

</div>
