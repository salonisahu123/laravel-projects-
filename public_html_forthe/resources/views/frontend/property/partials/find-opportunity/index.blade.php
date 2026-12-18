<!-- ==========================================
     FIND OPPORTUNITIES - UNIFIED & STREAMLINED FILTER SYSTEM (OPTION A)
     Exact Luxury Typography & Direct Dropdowns
========================================== -->

<style>
/* ==========================================================
   OPPORTUNITY FILTER SECTION (LUXURY EMERALD & GOLD THEME)
========================================================== */
.opportunity-filter-section {
    padding: 24px 0 32px;
    background: var(--bg-page, #f5f7f5);
    position: relative;
    font-family: var(--font-body, 'Plus Jakarta Sans', sans-serif);
}

.opportunity-filter-section::before {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at top right, rgba(212, 175, 55, 0.08), transparent 45%);
    pointer-events: none;
}

.opportunity-filter-section .main-container {
    width: min(1360px, 94%);
    margin: 0 auto;
    position: relative;
    box-sizing: border-box;
}

/* Header */
.filter-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 24px;
    margin-bottom: 20px;
    padding-bottom: 14px;
    border-bottom: 1px solid rgba(212, 175, 55, 0.22);
}

.filter-heading h2 {
    font-size: clamp(24px, 2.6vw, 34px);
    font-family: var(--font-heading, 'Cormorant Garamond', 'Playfair Display', Georgia, serif);
    color: var(--forest-dark, #062319);
    margin: 0 0 6px;
    font-weight: 700;
    letter-spacing: -0.015em;
    line-height: 1.15;
}

.filter-heading p {
    max-width: 740px;
    color: var(--ink-secondary, #4a5c53);
    line-height: 1.55;
    font-size: 14px;
    font-family: var(--font-body, 'Plus Jakarta Sans', sans-serif);
    margin: 0;
}

.filter-header-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 16px;
    background: #ffffff;
    border: 1px solid #dfd8cb;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 700;
    color: #062319;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    white-space: nowrap;
}

.filter-header-badge i {
    color: var(--gold, #d4af37);
}

/* ==========================================================
   PRIMARY FILTER CARD CONTAINER
========================================================== */
.opportunity-filter-card {
    background: #ffffff;
    border: 1.5px solid #e5dfd3;
    border-radius: 20px;
    padding: 24px 28px;
    box-shadow: 0 8px 28px rgba(6, 35, 25, 0.05);
    font-family: var(--font-body, 'Plus Jakarta Sans', sans-serif);
    transition: all 0.25s ease;
    position: relative;
}

/* ==========================================================
   INTENT PRESET PILLS BAR (TOP OF CARD)
========================================================== */
.card-intent-bar {
    display: flex;
    align-items: center;
    gap: 8px;
    overflow-x: auto;
    padding-bottom: 14px;
    margin-bottom: 18px;
    border-bottom: 1px solid #ebe4d8;
    scrollbar-width: none;
}

.card-intent-bar::-webkit-scrollbar {
    display: none;
}

.card-intent-label {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: var(--gold-dark, #8a5b12);
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-right: 4px;
}

.card-intent-pill {
    padding: 6px 14px;
    border-radius: 999px;
    border: 1.5px solid #ded6c8;
    background: #fbf9f5;
    color: #17362f;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    user-select: none;
}

.card-intent-pill i {
    font-size: 11px;
    color: var(--gold-dark, #8a5b12);
    transition: all 0.2s ease;
}

.card-intent-pill:hover {
    border-color: #062319;
    background: #f4ede0;
    color: #062319;
    transform: translateY(-1px);
}

.card-intent-pill.active {
    background: #062319;
    color: #ffffff;
    border-color: #062319;
    box-shadow: 0 3px 12px rgba(6, 35, 25, 0.25);
}

.card-intent-pill.active i {
    color: var(--gold-light, #f4d67b);
}

/* ==========================================================
   UNIFIED KEYWORD SEARCH BAR
========================================================= */
.filter-search-box {
    position: relative;
    margin-bottom: 16px;
}

.filter-search-box .search-icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #798780;
    font-size: 15px;
    pointer-events: none;
    transition: color 0.2s ease;
}

.filter-search-box input {
    width: 100%;
    height: 48px;
    padding: 0 46px 0 44px;
    background: #fbf9f5;
    border: 1.5px solid #ded6c8;
    border-radius: 12px;
    font-size: 14px;
    color: #062319;
    font-family: var(--font-body, 'Plus Jakarta Sans', sans-serif);
    transition: all 0.2s ease;
    outline: none;
    box-sizing: border-box;
}

.filter-search-box input:focus {
    border-color: #062319;
    background: #ffffff;
    box-shadow: 0 0 0 3px rgba(6, 35, 25, 0.09);
}

.filter-search-box input:focus ~ .search-icon {
    color: #062319;
}

.filter-search-box .clear-search-btn {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    background: transparent;
    border: none;
    color: #8b9991;
    font-size: 14px;
    cursor: pointer;
    padding: 4px;
    display: none;
}

.filter-search-box .clear-search-btn:hover {
    color: #062319;
}

/* ==========================================================
   DIRECT COMPACT SELECT GRIDS (ROW 1 & ROW 2)
========================================================== */
.filter-grid-primary {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 12px;
}

.filter-grid-secondary {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 8px;
}

.filter-field {
    display: flex;
    flex-direction: column;
}

.filter-field label {
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: var(--gold-dark, #8a5b12);
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 4px;
}

.filter-field label i {
    font-size: 10px;
    color: #8a5b12;
}

.filter-field select {
    width: 100%;
    height: 44px;
    border: 1.5px solid #ded6c8;
    border-radius: 10px;
    background: #ffffff;
    padding: 0 12px;
    padding-right: 32px;
    font-size: 13px;
    color: var(--ink, #19221d);
    font-weight: 500;
    font-family: var(--font-body, 'Plus Jakarta Sans', sans-serif);
    outline: none;
    transition: all 0.2s ease;
    appearance: none;
    -webkit-appearance: none;
    cursor: pointer;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%230b4d3b' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 13px 13px;
    box-sizing: border-box;
}

.filter-field select:hover {
    border-color: #062319;
}

.filter-field select:focus {
    border-color: #062319;
    box-shadow: 0 0 0 3px rgba(6, 35, 25, 0.08);
}

/* ==========================================================
   CARD FOOTER & ACTIONS
========================================================== */
.filter-footer {
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid #ebe4d8;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
}

.filter-result {
    font-size: 13.5px;
    color: #5c5547;
    display: flex;
    align-items: center;
    gap: 8px;
}

.filter-result strong {
    color: #062319;
    font-size: 26px;
    font-weight: 700;
    font-family: var(--font-heading, 'Cormorant Garamond', Georgia, serif);
    line-height: 1;
}

.filter-buttons {
    display: flex;
    align-items: center;
    gap: 10px;
}

.reset-filter {
    height: 40px;
    padding: 0 20px;
    border-radius: 999px;
    border: 1.5px solid #ded6c8;
    background: #ffffff;
    color: #4a5c53;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    transition: all 0.25s ease;
    cursor: pointer;
}

.reset-filter:hover {
    background: #f7f3ec;
    border-color: #062319;
    color: #062319;
}

.apply-filter-btn {
    height: 40px;
    padding: 0 26px;
    border: none;
    border-radius: 999px;
    background: #062319;
    color: #ffffff;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.25s ease;
    box-shadow: 0 4px 14px rgba(6, 35, 25, 0.22);
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.apply-filter-btn:hover {
    background: #0d3829;
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(6, 35, 25, 0.3);
}

.apply-filter-btn i {
    font-size: 12px;
}

/* ==========================================================
   RESPONSIVE ADAPTATIONS
========================================================== */
@media (max-width: 1200px) {
    .filter-grid-primary {
        grid-template-columns: repeat(3, 1fr);
    }
    .filter-grid-secondary {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 991px) {
    .filter-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
    .filter-grid-primary {
        grid-template-columns: repeat(2, 1fr);
    }
    .filter-grid-secondary {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 767px) {
    .opportunity-filter-card {
        padding: 18px 16px;
        border-radius: 16px;
    }
    .filter-grid-primary,
    .filter-grid-secondary {
        grid-template-columns: 1fr;
    }
    .filter-footer {
        flex-direction: column;
        align-items: flex-start;
        gap: 14px;
    }
    .filter-buttons {
        width: 100%;
    }
    .reset-filter,
    .apply-filter-btn {
        flex: 1;
        justify-content: center;
    }
}
</style>

<section class="opportunity-filter-section" id="find-opportunities">
    <div class="main-container">

        <!-- Filter Header -->
        <div class="filter-header">
            <div class="filter-heading">
                <h2>Find Opportunities</h2>
                <p>
                    Curated, institutional-grade hospitality opportunities across India.
                    Filter quickly by investment intent or tailor your search below.
                </p>
            </div>

            <div class="filter-action">
                <div class="filter-header-badge">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Verified Deal Mandates Only</span>
                </div>
            </div>
        </div>

        <!-- Filter Form -->
        <form id="propertyFilterForm" method="GET" action="{{ Route::has('frontend.property.marketplace') ? route('frontend.property.marketplace') : (Route::has('frontend.property.index') ? route('frontend.property.index') : '#') }}">
            <div class="opportunity-filter-card">

                <!-- 1. Quick Intent Presets Bar -->
                <div class="card-intent-bar">
                    <span class="card-intent-label"><i class="fa-solid fa-bolt"></i> Quick Filters:</span>
                    <button type="button" class="card-intent-pill active" data-preset="all">
                        <i class="fa-solid fa-layer-group"></i> All Deals
                    </button>
                    <button type="button" class="card-intent-pill" data-preset="verified">
                        <i class="fa-solid fa-circle-check"></i> Insight Verified
                    </button>
                    <button type="button" class="card-intent-pill" data-preset="offmarket">
                        <i class="fa-solid fa-user-secret"></i> Off-Market Mandates
                    </button>
                    <button type="button" class="card-intent-pill" data-preset="resorts">
                        <i class="fa-solid fa-umbrella-beach"></i> Resorts &amp; Leisure
                    </button>
                    <button type="button" class="card-intent-pill" data-preset="heritage">
                        <i class="fa-solid fa-landmark"></i> Heritage Assets
                    </button>
                    <button type="button" class="card-intent-pill" data-preset="lease">
                        <i class="fa-solid fa-file-contract"></i> Lease / Revenue Share
                    </button>
                </div>

                <!-- 2. Unified Keyword Search Bar -->
                <div class="filter-search-box">
                    <i class="fa-solid fa-magnifying-glass search-icon"></i>
                    <input type="text" name="search" id="propertySearchInput" placeholder="Search by hotel name, city, location or keyword..." value="{{ request('search') }}" autocomplete="off">
                    <button type="button" class="clear-search-btn" id="clearSearchInputBtn" title="Clear search"><i class="fa-solid fa-xmark"></i></button>
                </div>

                <!-- 3. Primary 5-Select Row -->
                <div class="filter-grid-primary">

                    <!-- STATE -->
                    <div class="filter-field">
                        <label><i class="fa-solid fa-location-dot"></i> STATE</label>
                        <select name="state_id" id="propertyStateFilter">
                            <option value="">All States</option>
                            @foreach($states ?? [] as $state)
                                <option value="{{ $state->id }}" {{ request('state_id') == $state->id ? 'selected' : '' }}>
                                    {{ $state->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- DISTRICT -->
                    <div class="filter-field">
                        <label><i class="fa-solid fa-map-pin"></i> DISTRICT</label>
                        <select name="district_id" id="propertyDistrictFilter">
                            <option value="">All Districts</option>
                        </select>
                    </div>

                    <!-- PROPERTY CATEGORY -->
                    <div class="filter-field">
                        <label><i class="fa-solid fa-hotel"></i> CATEGORY</label>
                        <select name="property_category_id" id="propertyCategoryFilter">
                            <option value="">All Categories</option>
                            @foreach($propertyCategories ?? [] as $category)
                                <option value="{{ $category->id }}" {{ request('property_category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- DEAL MODEL -->
                    <div class="filter-field">
                        <label><i class="fa-solid fa-handshake"></i> DEAL MODEL</label>
                        <select name="deal_model" id="propertyDealModelFilter">
                            <option value="">All Models</option>
                            @foreach($propertyDealModels ?? [] as $dealModel)
                                <option value="{{ $dealModel->name }}" {{ request('deal_model') == $dealModel->name ? 'selected' : '' }}>
                                    {{ $dealModel->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- BUDGET / INVESTMENT -->
                    <div class="filter-field">
                        <label><i class="fa-solid fa-coins"></i> BUDGET BAND</label>
                        <select name="budget" id="propertyBudgetFilter">
                            <option value="">Any Budget</option>
                            <option value="< ₹2 Cr" {{ request('budget') == '< ₹2 Cr' ? 'selected' : '' }}>&lt; ₹2 Cr</option>
                            <option value="₹2-5 Cr" {{ request('budget') == '₹2-5 Cr' ? 'selected' : '' }}>₹2-5 Cr</option>
                            <option value="₹5-10 Cr" {{ request('budget') == '₹5-10 Cr' ? 'selected' : '' }}>₹5-10 Cr</option>
                            <option value="₹10-25 Cr" {{ request('budget') == '₹10-25 Cr' ? 'selected' : '' }}>₹10-25 Cr</option>
                            <option value="₹25-50 Cr" {{ request('budget') == '₹25-50 Cr' ? 'selected' : '' }}>₹25-50 Cr</option>
                            <option value="₹50 Cr +" {{ request('budget') == '₹50 Cr +' ? 'selected' : '' }}>₹50 Cr +</option>
                            <option value="On Request" {{ request('budget') == 'On Request' ? 'selected' : '' }}>On Request</option>
                        </select>
                    </div>

                </div>

                <!-- 4. Secondary 4-Select Row (All Direct Dropdowns) -->
                <div class="filter-grid-secondary">
                    
                    <!-- 1. Keys / Land Area Scale -->
                    <div class="filter-field">
                        <label><i class="fa-solid fa-key"></i> KEYS / SCALE</label>
                        <select name="size" id="propertySizeFilter">
                            <option value="">Any Size</option>
                            <option value="up_to_20" {{ request('size') == 'up_to_20' ? 'selected' : '' }}>Up to 20 keys</option>
                            <option value="21_50" {{ request('size') == '21_50' ? 'selected' : '' }}>21-50 keys</option>
                            <option value="51_100" {{ request('size') == '51_100' ? 'selected' : '' }}>51-100 keys</option>
                            <option value="100_plus" {{ request('size') == '100_plus' ? 'selected' : '' }}>100+ keys</option>
                            <option value="land_asset" {{ request('size') == 'land_asset' ? 'selected' : '' }}>Land / Asset</option>
                        </select>
                    </div>

                    <!-- 2. THEME DROPDOWN -->
                    <div class="filter-field">
                        <label><i class="fa-solid fa-masks-theater"></i> THEME</label>
                        <select name="theme" id="propertyThemeFilter">
                            <option value="">All Themes</option>
                            @foreach($propertyThemes ?? [] as $theme)
                                <option value="{{ $theme->name }}" {{ request('theme') == $theme->name ? 'selected' : '' }}>
                                    {{ $theme->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 3. VERIFICATION DROPDOWN -->
                    <div class="filter-field">
                        <label><i class="fa-solid fa-circle-check"></i> VERIFICATION</label>
                        <select name="verification" id="propertyVerificationFilter">
                            <option value="">Any Verification</option>
                            <option value="Owner+" {{ request('verification') == 'Owner+' ? 'selected' : '' }}>Owner+</option>
                            <option value="Documents+" {{ request('verification') == 'Documents+' ? 'selected' : '' }}>Documents+</option>
                            <option value="Insight Verified" {{ request('verification') == 'Insight Verified' ? 'selected' : '' }}>Insight Verified</option>
                        </select>
                    </div>

                    <!-- 4. CONFIDENTIALITY DROPDOWN -->
                    <div class="filter-field">
                        <label><i class="fa-solid fa-user-secret"></i> CONFIDENTIALITY</label>
                        <select name="confidentiality" id="propertyConfidentialityFilter">
                            <option value="">All Confidentiality</option>
                            <option value="Public" {{ request('confidentiality') == 'Public' ? 'selected' : '' }}>Public</option>
                            <option value="Off-market" {{ request('confidentiality') == 'Off-market' ? 'selected' : '' }}>Off-market</option>
                        </select>
                    </div>

                </div>

                <!-- 5. Card Footer: Counter & Filter Actions -->
                <div class="filter-footer">
                    <div class="filter-result">
                        <strong id="filterResultCount">
                            {{ isset($propertyListings) && method_exists($propertyListings, 'total') ? $propertyListings->total() : (isset($propertyListings) && is_countable($propertyListings) ? count($propertyListings) : 0) }}
                        </strong>
                        <span>opportunities matching criteria</span>
                    </div>

                    <div class="filter-buttons">
                        <button type="button" class="reset-filter" id="resetOpportunityFilters">
                            <i class="fa-solid fa-rotate-left"></i> Reset filters
                        </button>
                        <button class="apply-filter-btn" type="submit" id="applyOpportunityFiltersBtn">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <span>Search Opportunities</span>
                        </button>
                    </div>
                </div>

            </div>
        </form>

    </div>
</section>

<!-- ==========================================================
     FILTER AJAX & DYNAMIC SCRIPT
========================================================== -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("propertyFilterForm");
    if (!form) return;

    const stateSelect = document.getElementById("propertyStateFilter");
    const districtSelect = document.getElementById("propertyDistrictFilter");
    const themeSelect = document.getElementById("propertyThemeFilter");
    const verificationSelect = document.getElementById("propertyVerificationFilter");
    const confidentialitySelect = document.getElementById("propertyConfidentialityFilter");
    const sizeSelect = document.getElementById("propertySizeFilter");
    const searchInput = document.getElementById("propertySearchInput");
    const clearSearchBtn = document.getElementById("clearSearchInputBtn");
    const resetBtn = document.getElementById("resetOpportunityFilters");
    const applyBtn = document.getElementById("applyOpportunityFiltersBtn");

    // Clear Search Input Button Visibility
    function updateClearBtn() {
        if (clearSearchBtn) {
            clearSearchBtn.style.display = searchInput && searchInput.value.trim() ? "block" : "none";
        }
    }
    if (searchInput) {
        searchInput.addEventListener("input", updateClearBtn);
        updateClearBtn();
    }
    if (clearSearchBtn) {
        clearSearchBtn.addEventListener("click", function() {
            if (searchInput) {
                searchInput.value = "";
                updateClearBtn();
                triggerFilter();
            }
        });
    }

    // State -> District Cascading Dropdown
    if (stateSelect && districtSelect) {
        stateSelect.addEventListener("change", function () {
            const stateId = this.value;
            districtSelect.innerHTML = '<option value="">Loading...</option>';

            if (!stateId) {
                districtSelect.innerHTML = '<option value="">All Districts</option>';
                triggerFilter();
                return;
            }

            fetch(`/properties/districts/${stateId}`, {
                headers: {
                    "Accept": "application/json",
                    "X-Requested-With": "XMLHttpRequest"
                }
            })
            .then(response => response.json())
            .then(data => {
                districtSelect.innerHTML = '<option value="">All Districts</option>';
                if (data.districts && Array.isArray(data.districts)) {
                    data.districts.forEach(district => {
                        districtSelect.insertAdjacentHTML(
                            "beforeend",
                            `<option value="${district.id}">${district.name}</option>`
                        );
                    });
                }
                triggerFilter();
            })
            .catch(() => {
                districtSelect.innerHTML = '<option value="">All Districts</option>';
                triggerFilter();
            });
        });
    }

    // Auto-trigger filter on select dropdown changes
    form.querySelectorAll("select").forEach(sel => {
        if (sel !== stateSelect) {
            sel.addEventListener("change", function() {
                triggerFilter();
            });
        }
    });

    // Quick Intent Pills in Card
    document.querySelectorAll(".card-intent-pill").forEach(pill => {
        pill.addEventListener("click", function() {
            const preset = this.dataset.preset;
            document.querySelectorAll(".card-intent-pill").forEach(p => p.classList.remove("active"));
            this.classList.add("active");

            // Also sync sticky top nav
            document.querySelectorAll(".quick-intent-btn").forEach(btn => btn.classList.remove("active"));

            if (preset === "all") {
                resetFormFilters(false);
                triggerFilter();
            } else if (preset === "verified") {
                if (verificationSelect) verificationSelect.value = "Insight Verified";
                triggerFilter();
            } else if (preset === "offmarket") {
                if (confidentialitySelect) confidentialitySelect.value = "Off-market";
                triggerFilter();
            } else if (preset === "resorts") {
                if (themeSelect) themeSelect.value = "Resort";
                triggerFilter();
            } else if (preset === "heritage") {
                if (themeSelect) themeSelect.value = "Heritage";
                triggerFilter();
            } else if (preset === "lease") {
                const dealSelect = document.getElementById("propertyDealModelFilter");
                if (dealSelect) {
                    for (let opt of dealSelect.options) {
                        if (opt.value.toLowerCase().includes("lease")) {
                            dealSelect.value = opt.value;
                            break;
                        }
                    }
                }
                triggerFilter();
            }
        });
    });

    // Reset Filters Function
    function resetFormFilters(triggerAjax = true) {
        form.reset();
        form.querySelectorAll("select").forEach(sel => sel.value = "");
        form.querySelectorAll('input[type="hidden"]').forEach(input => input.value = "");

        if (districtSelect) {
            districtSelect.innerHTML = '<option value="">All Districts</option>';
            districtSelect.value = "";
        }

        updateClearBtn();

        // Reset intent pills
        document.querySelectorAll(".card-intent-pill").forEach(p => p.classList.remove("active"));
        document.querySelector('.card-intent-pill[data-preset="all"]')?.classList.add("active");

        document.querySelectorAll(".quick-intent-btn").forEach(b => b.classList.remove("active"));
        document.querySelector('.quick-intent-btn[data-filter-type="all"]')?.classList.add("active");

        if (triggerAjax) {
            triggerFilter();
        }
    }

    if (resetBtn) {
        resetBtn.addEventListener("click", function(e) {
            e.preventDefault();
            resetFormFilters(true);
        });
    }

    // Submit handler
    form.addEventListener("submit", function (e) {
        e.preventDefault();
        triggerFilter();
    });

    function triggerFilter() {
        const formData = new FormData(form);
        const params = new URLSearchParams();

        for (const [key, value] of formData.entries()) {
            if (value && value.trim() !== "" && value !== "All" && value !== "Any") {
                params.append(key, value.trim());
            }
        }

        const url = form.action + (params.toString() ? "?" + params.toString() : "");
        loadFilteredProperties(url);
    }

    function loadFilteredProperties(url) {
        if (applyBtn) {
            applyBtn.disabled = true;
            applyBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Searching...</span>';
        }

        fetch(url, {
            headers: {
                "Accept": "application/json",
                "X-Requested-With": "XMLHttpRequest"
            }
        })
        .then(response => response.json())
        .then(data => {
            const resultsContainer = document.getElementById("propertyOpportunityResults");
            const resultCount = document.getElementById("filterResultCount");
            const topResultCount = document.querySelector(".results-count strong");
            const paginationContainer = document.getElementById("propertyPagination");

            if (resultsContainer && data.html) {
                resultsContainer.innerHTML = data.html;
            }

            if (resultCount && data.count !== undefined) {
                resultCount.textContent = data.count;
            }

            if (topResultCount && data.count !== undefined) {
                topResultCount.textContent = data.count + " " + (data.count === 1 ? "opportunity" : "opportunities");
            }

            if (paginationContainer) {
                paginationContainer.innerHTML = data.pagination || "";
            }
        })
        .catch(error => {
            console.error("Property filter fetch error:", error);
        })
        .finally(() => {
            if (applyBtn) {
                applyBtn.disabled = false;
                applyBtn.innerHTML = '<i class="fa-solid fa-magnifying-glass"></i> <span>Search Opportunities</span>';
            }
        });
    }
});
</script>
