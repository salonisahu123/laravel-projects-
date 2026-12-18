@php
    $selectedAssetListingTypeId = old(
        'asset_listing_type_id',
        $selectedAssetListingTypeId ?? ''
    );
@endphp

<!-- =========================================================
     SELL AN ASSET - STEP 1 (LISTING TYPE)
     Pixel-Perfect Luxury Design Matching Live Platform
     Ultra-Clean, High-Legibility & Compact Layout
========================================================= -->

<!-- Google Fonts & Font Awesome 6 -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600;1,700&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

<style>
/* =========================================================
   1. COLOR PALETTE & DESIGN SYSTEM TOKENS
========================================================= */
:root {
    --brand-green-dark: #08261b;
    --brand-green: #15362f;
    --brand-green-light: #1f4e44;
    --brand-green-soft: #286155;
    
    --brand-gold: #c58a2b;
    --brand-gold-bright: #dfb76c;
    --brand-gold-light: #f4e8d2;
    --brand-gold-border: #d8bc84;
    
    --brand-text-dark: #17362f;
    --brand-text-muted: #6b7570;
    --brand-text-light: #8e9691;
    
    --brand-bg: #f8f5ee;
    --brand-card-bg: #ffffff;
    --brand-border: #e2dac9;
    --brand-border-light: #eae3d5;
    
    --brand-radius-sm: 8px;
    --brand-radius-md: 14px;
    --brand-radius-lg: 22px;
    --brand-radius-full: 999px;
    
    --brand-shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.04);
    --brand-shadow-md: 0 10px 30px rgba(23, 54, 47, 0.07);
    
    --brand-transition: all 0.22s ease-in-out;
}

*, *::before, *::after {
    box-sizing: border-box;
}

/* =========================================================
   2. MAIN SECTION & CLEARANCE (NO HEADER OVERLAPPING)
========================================================= */
.sell-step {
    width: 100%;
    /* Extra top padding prevents fixed navbar collision */
    padding: 36px 0 40px;
    background: var(--brand-bg);
    min-height: 100vh;
    position: relative;
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: var(--brand-text-dark);
}

.sell-container {
    width: min(980px, 94%);
    margin: 0 auto;
    position: relative;
    z-index: 2;
}

/* =========================================================
   3. PAGE HEADER
========================================================= */
.sell-header {
    text-align: center;
    margin-bottom: 24px;
}

.sell-header h1 {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 32px;
    font-weight: 800;
    color: var(--brand-text-dark);
    margin: 0 0 6px;
    letter-spacing: -0.4px;
}

.sell-header p {
    margin: 0 auto;
    color: var(--brand-text-muted);
    font-size: 14px;
    line-height: 1.5;
    max-width: 620px;
    font-weight: 500;
}

/* =========================================================
   4. PROGRESS TRACKER (PIXEL MATCH TO SCREENSHOT)
========================================================= */
.progress-wrapper {
    margin-bottom: 26px;
    padding: 0 10px;
    position: relative;
}

.progress-track {
    position: relative;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* Gray connecting bar */
.progress-track::before {
    content: "";
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 2px;
    background: #ded7c8;
    transform: translateY(-50%);
    z-index: 1;
}

/* Active gold/green progress fill */
.progress-track-fill {
    position: absolute;
    top: 50%;
    left: 0;
    width: 12%;
    height: 3px;
    background: var(--brand-green);
    transform: translateY(-50%);
    z-index: 2;
    transition: width 0.3s ease;
}

.step-node {
    position: relative;
    z-index: 3;
    display: flex;
    flex-direction: column;
    align-items: center;
    background: var(--brand-bg);
    padding: 0 10px;
}

.step-circle {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #ffffff;
    border: 2px solid #ded7c8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 800;
    color: var(--brand-text-light);
    margin-bottom: 4px;
    transition: var(--brand-transition);
}

.step-node.active .step-circle {
    background: var(--brand-green);
    border-color: var(--brand-green);
    color: #ffffff;
    box-shadow: 0 0 0 3px rgba(21, 54, 47, 0.18);
}

.step-node.completed .step-circle {
    background: var(--brand-green);
    border-color: var(--brand-green);
    color: #ffffff;
}

.step-label {
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: var(--brand-text-light);
    white-space: nowrap;
}

.step-node.active .step-label {
    color: var(--brand-text-dark);
    font-weight: 800;
}

/* =========================================================
   5. MAIN SELL CARD CONTAINER (MATCHING SCREENSHOT)
========================================================= */
.sell-card {
    background: var(--brand-card-bg);
    border: 1px solid var(--brand-border);
    border-radius: var(--brand-radius-lg);
    padding: 26px 30px 22px;
    box-shadow: var(--brand-shadow-md);
    position: relative;
}

.card-header {
    text-align: center;
    margin-bottom: 22px;
    padding-bottom: 14px;
    border-bottom: 1px solid var(--brand-border-light);
}

.card-header h2 {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 22px;
    font-weight: 800;
    color: var(--brand-text-dark);
    margin: 0 0 4px;
    letter-spacing: -0.2px;
}

.card-header p {
    margin: 0;
    color: var(--brand-text-muted);
    font-size: 13.5px;
    font-weight: 500;
}

/* =========================================================
   6. LISTING TYPE GRID (2 COLUMNS MATCHING SCREENSHOT)
========================================================= */
.listing-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 18px;
}

.listing-card {
    position: relative;
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 18px;
    background: #ffffff;
    border: 1.5px solid var(--brand-border);
    border-radius: var(--brand-radius-md);
    cursor: pointer;
    transition: var(--brand-transition);
    user-select: none;
}

.listing-card.full-width {
    grid-column: 1 / -1;
}

.listing-card:hover {
    border-color: #b5a995;
    background: #fdfbf7;
    transform: translateY(-1px);
    box-shadow: var(--brand-shadow-sm);
}

/* Active Selected State */
.listing-card.active {
    border-color: var(--brand-green) !important;
    background: #f7faf8 !important;
    box-shadow: 0 4px 14px rgba(21, 54, 47, 0.12) !important;
}

/* Left Icon Container */
.listing-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: #f6f2e9;
    border: 1px solid #eae3d5;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: var(--brand-transition);
}

.listing-icon i {
    font-size: 18px;
    color: var(--brand-green);
    transition: var(--brand-transition);
}

.listing-card.active .listing-icon {
    background: var(--brand-green);
    border-color: var(--brand-green);
}

.listing-card.active .listing-icon i {
    color: #ffffff;
}

/* Middle Text */
.listing-text {
    flex: 1;
    min-width: 0;
}

.listing-text h3 {
    margin: 0 0 2px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 14.5px;
    font-weight: 700;
    color: var(--brand-text-dark);
}

.listing-text small {
    display: block;
    font-size: 12px;
    color: var(--brand-text-muted);
    line-height: 1.4;
}

/* Right Radio Selector Circle */
.listing-check {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    border: 1.5px solid #d5cebf;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-left: auto;
    transition: var(--brand-transition);
}

.listing-card.active .listing-check {
    border-color: var(--brand-green);
    background: #ffffff;
}

.listing-card.active .listing-check::after {
    content: "";
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: var(--brand-green);
}

.listing-check i {
    display: none;
}

/* =========================================================
   7. FOOTER & CONTINUE ACTION BUTTON
========================================================= */
.card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 16px;
    border-top: 1px solid var(--brand-border-light);
    gap: 16px;
    margin-top: 6px;
}

.footer-left {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.footer-left strong {
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    color: var(--brand-gold);
}

.footer-left span {
    font-size: 13px;
    color: var(--brand-text-muted);
    font-weight: 500;
}

.continue-btn {
    height: 42px;
    padding: 0 28px;
    border-radius: var(--brand-radius-full);
    border: none;
    background: var(--brand-green);
    color: #ffffff;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    transition: var(--brand-transition);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-family: inherit;
    box-shadow: 0 4px 14px rgba(21, 54, 47, 0.22);
}

.continue-btn i {
    font-size: 12px;
    transition: transform 0.2s ease;
}

.continue-btn:hover:not(:disabled) {
    background: #0d2822;
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(21, 54, 47, 0.32);
}

.continue-btn:hover:not(:disabled) i {
    transform: translateX(3px);
}

.continue-btn:disabled {
    opacity: 0.45;
    cursor: not-allowed;
    box-shadow: none;
    transform: none;
}

/* Validation error text */
.text-danger {
    color: #dc2626;
    font-size: 12px;
    font-weight: 600;
    margin-top: 6px;
    display: block;
}

/* =========================================================
   8. ROLE INELIGIBLE WARNING BOX (CLEAN LUXURY THEME)
========================================================= */
.role-ineligible-box {
    background: #faf8f5;
    border: 1px solid var(--brand-border);
    border-radius: var(--brand-radius-md);
    padding: 22px;
    text-align: center;
    margin-top: 18px;
}

.role-ineligible-box h4 {
    color: var(--brand-text-dark);
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 17px;
    font-weight: 700;
    margin: 0 0 6px;
}

.role-ineligible-box p {
    color: var(--brand-text-muted);
    font-size: 13px;
    margin: 0 0 16px;
}

.role-ineligible-actions {
    display: flex;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
}

.role-btn-primary {
    background: var(--brand-green);
    color: #ffffff;
    padding: 10px 22px;
    border-radius: var(--brand-radius-full);
    text-decoration: none;
    font-weight: 700;
    font-size: 13px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: var(--brand-transition);
    border: none;
}

.role-btn-primary:hover {
    background: #0c2520;
    color: #ffffff;
    transform: translateY(-1px);
}

.role-btn-secondary {
    background: #eae3d5;
    color: var(--brand-text-dark);
    border: 1px solid var(--brand-border);
    padding: 10px 22px;
    border-radius: var(--brand-radius-full);
    cursor: pointer;
    font-weight: 700;
    font-size: 13px;
    transition: var(--brand-transition);
}

.role-btn-secondary:hover {
    background: #ded5c4;
}

/* =========================================================
   9. RESPONSIVENESS
========================================================= */
@media (max-width: 768px) {
    .sell-step {
        padding: 24px 0 32px;
    }
    .sell-card {
        padding: 18px 16px;
    }
    .listing-grid {
        grid-template-columns: 1fr;
        gap: 10px;
    }
    .card-footer {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
    .continue-btn {
        width: 100%;
    }
    .step-label {
        font-size: 9px;
    }
}
</style>

<!-- =========================================================
     SELL AN ASSET - STEP 1 COMPONENT
========================================================= -->
<section class="sell-step active"
         id="step1"
         style="{{ $errors->has('asset_listing_type_id') ? 'display:block;' : '' }}">

    <div class="sell-container">

        <!-- Page Header (Clean & Centered) -->
        <div class="sell-header">
            <h1>Sell an Asset</h1>
            <p>
                A short, guided form first — full asset detail later.
                From a single piece of equipment to an entire hotel.
            </p>
        </div>

        <!-- 4-Step Progress Tracker Matching Screenshot -->
        <div class="progress-wrapper">
            <div class="progress-track">
                <div class="progress-track-fill"></div>

                <!-- Step 01: Active -->
                <div class="step-node active">
                    <div class="step-circle">01</div>
                    <span class="step-label">Listing Type</span>
                </div>

                <!-- Step 02: Pending -->
                <div class="step-node">
                    <div class="step-circle">02</div>
                    <span class="step-label">Details</span>
                </div>

                <!-- Step 03: Pending -->
                <div class="step-node">
                    <div class="step-circle">03</div>
                    <span class="step-label">Valuation</span>
                </div>

                <!-- Step 04: Pending -->
                <div class="step-node">
                    <div class="step-circle">04</div>
                    <span class="step-label">Contact</span>
                </div>
            </div>
        </div>

        <!-- Sell Card Container -->
        <div class="sell-card">

            <!-- Card Heading -->
            <div class="card-header">
                <h2>What are you listing?</h2>
                <p>Pick the closest listing type.</p>
            </div>

            <!-- Listing Types 2-Column Grid Matching Live Options -->
            <div class="listing-grid">

                @if(isset($assetListingTypes) && count($assetListingTypes) > 0)
                    @foreach($assetListingTypes as $listingType)
                        @php
                            $isSelected = (string) $selectedAssetListingTypeId === (string) $listingType->id;
                        @endphp

                        <div class="listing-card {{ $isSelected ? 'active' : '' }} {{ $loop->last && $loop->count % 2 !== 0 ? 'full-width' : '' }}"
                             data-listing-type-id="{{ $listingType->id }}"
                             data-value="{{ $listingType->slug ?? '' }}"
                             role="button"
                             tabindex="0">

                            <div class="listing-icon">
                                <i class="{{ $listingType->icon ?: 'fa-solid fa-box-open' }}"></i>
                            </div>

                            <div class="listing-text">
                                <h3>{{ $listingType->name }}</h3>
                                <small>{{ $listingType->description ?: 'Hospitality asset opportunity.' }}</small>
                            </div>

                            <div class="listing-check"></div>

                        </div>
                    @endforeach
                @else
                    <!-- Fallback Exact 7 Cards matching Live Screenshot -->
                    <!-- 1. Asset for Sale -->
                    <div class="listing-card {{ $selectedAssetListingTypeId == '1' ? 'active' : '' }}" data-listing-type-id="1" data-value="asset-for-sale">
                        <div class="listing-icon"><i class="fa-solid fa-hotel"></i></div>
                        <div class="listing-text">
                            <h3>Asset for Sale</h3>
                            <small>Sell furniture, equipment or hospitality assets.</small>
                        </div>
                        <div class="listing-check"></div>
                    </div>

                    <!-- 2. Asset for Lease -->
                    <div class="listing-card {{ $selectedAssetListingTypeId == '2' ? 'active' : '' }}" data-listing-type-id="2" data-value="asset-for-lease">
                        <div class="listing-icon"><i class="fa-solid fa-key"></i></div>
                        <div class="listing-text">
                            <h3>Asset for Lease</h3>
                            <small>Lease hotel assets or hospitality equipment.</small>
                        </div>
                        <div class="listing-check"></div>
                    </div>

                    <!-- 3. Bulk Liquidation -->
                    <div class="listing-card {{ $selectedAssetListingTypeId == '3' ? 'active' : '' }}" data-listing-type-id="3" data-value="bulk-liquidation">
                        <div class="listing-icon"><i class="fa-solid fa-boxes-stacked"></i></div>
                        <div class="listing-text">
                            <h3>Bulk Liquidation</h3>
                            <small>Sell complete inventories in one listing.</small>
                        </div>
                        <div class="listing-check"></div>
                    </div>

                    <!-- 4. Entire Property Asset Sale -->
                    <div class="listing-card {{ $selectedAssetListingTypeId == '4' ? 'active' : '' }}" data-listing-type-id="4" data-value="entire-property-asset-sale">
                        <div class="listing-icon"><i class="fa-solid fa-building-columns"></i></div>
                        <div class="listing-text">
                            <h3>Entire Property Asset Sale</h3>
                            <small>Sell a complete hotel or hospitality property.</small>
                        </div>
                        <div class="listing-check"></div>
                    </div>

                    <!-- 5. Surplus Inventory Sale -->
                    <div class="listing-card {{ $selectedAssetListingTypeId == '5' ? 'active' : '' }}" data-listing-type-id="5" data-value="surplus-inventory-sale">
                        <div class="listing-icon"><i class="fa-solid fa-dolly"></i></div>
                        <div class="listing-text">
                            <h3>Surplus Inventory Sale</h3>
                            <small>List unused hotel inventory for sale.</small>
                        </div>
                        <div class="listing-check"></div>
                    </div>

                    <!-- 6. Looking to Lease -->
                    <div class="listing-card {{ $selectedAssetListingTypeId == '6' ? 'active' : '' }}" data-listing-type-id="6" data-value="looking-to-lease">
                        <div class="listing-icon"><i class="fa-solid fa-handshake"></i></div>
                        <div class="listing-text">
                            <h3>Looking to Lease</h3>
                            <small>Looking for tenants or operators.</small>
                        </div>
                        <div class="listing-check"></div>
                    </div>

                    <!-- 7. Other (Full Width) -->
                    <div class="listing-card full-width {{ $selectedAssetListingTypeId == '7' ? 'active' : '' }}" data-listing-type-id="7" data-value="other">
                        <div class="listing-icon"><i class="fa-solid fa-ellipsis"></i></div>
                        <div class="listing-text">
                            <h3>Other</h3>
                            <small>Something else not listed above.</small>
                        </div>
                        <div class="listing-check"></div>
                    </div>
                @endif

            </div>

            <!-- Hidden Selected ID Input -->
            <input type="hidden"
                   name="asset_listing_type_id"
                   id="selectedAssetListingTypeId"
                   value="{{ $selectedAssetListingTypeId }}">

            @error('asset_listing_type_id')
                <small class="text-danger d-block mt-2">
                    {{ $message }}
                </small>
            @enderror

            <small class="text-danger step-one-validation-error"></small>

            <!-- Card Footer with Step 1 Notice & Continue Button -->
            <div class="card-footer">
                <div class="footer-left">
                    <strong>Step 1</strong>
                    <span>Select one listing type to continue.</span>
                </div>

                <button type="button"
                        id="continueBtn"
                        class="continue-btn"
                        {{ !$selectedAssetListingTypeId ? 'disabled' : '' }}>
                    <span>Continue</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>

            <!-- Ineligible Role Warning Notice -->
            <div id="assetAccountWarning"
                 class="role-ineligible-box"
                 style="display:none;">

                <h4>Your current account is not registered as an Asset Seller / Buyer.</h4>

                <p>
                    Please complete Asset Registration or switch to an eligible account to sell assets on the platform.
                </p>

                <div class="role-ineligible-actions">
                    <a href="{{ route('frontend.asset.registration') }}"
                       class="role-btn-primary">
                        Complete Asset Registration
                    </a>

                    <button type="button"
                            class="role-btn-secondary"
                            onclick="document.getElementById('assetSwitchAccountForm')?.submit();">
                        Switch Account
                    </button>
                </div>
            </div>

        </div>

    </div>

</section>

<!-- =========================================================
     STEP 1 JAVASCRIPT LOGIC
========================================================= -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const hiddenInput = document.getElementById("selectedAssetListingTypeId");
    const continueBtn = document.getElementById("continueBtn");
    const errorMsg = document.querySelector(".step-one-validation-error");
    const cards = document.querySelectorAll(".listing-card[data-listing-type-id]");

    function selectCard(card) {
        if (!card) return;

        cards.forEach(c => c.classList.remove("active"));
        card.classList.add("active");

        const id = card.getAttribute("data-listing-type-id");
        if (hiddenInput) {
            hiddenInput.value = id;
        }

        if (continueBtn) {
            continueBtn.disabled = false;
        }

        if (errorMsg) {
            errorMsg.textContent = "";
        }
    }

    cards.forEach(card => {
        card.addEventListener("click", function () {
            selectCard(this);
        });

        card.addEventListener("keydown", function (e) {
            if (e.key === "Enter" || e.key === " ") {
                e.preventDefault();
                selectCard(this);
            }
        });
    });
});
</script>
