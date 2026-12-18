<!-- =========================================================
     LIST NEW OPPORTUNITY - LUXURY MULTI-STEP WIZARD
========================================================= -->

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600;1,700&family=Playfair+Display:ital,wght@0,600;0,700;0,800;0,900;1,600;1,700;1,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
/* =========================================================
   LUXURY DESIGN TOKENS & RESET (FOR THE HOTELIER)
========================================================= */
:root {
    --font-heading: 'Playfair Display', 'Cormorant Garamond', Georgia, serif;
    --font-body: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    --color-primary-dark: #062319;
    --color-btn-dark: #0c261e;
    --color-btn-dark-hover: #133a2e;
    --color-gold: #c59b27;
    --color-gold-hover: #b88d1d;
    --color-gold-soft: #fbf7ee;
    --color-gold-light: #f4d67b;
    --color-card-border: #ede8dc;
    --color-card-active-border: #c59b27;
    --color-text-main: #1e293b;
    --color-text-muted: #64748b;
    --color-text-sub: #8a8880;
    --color-bg-page: #fbf9f4;
    --color-bg-card: #ffffff;
}

#list-opportunity {
    font-family: var(--font-body);
    color: var(--color-text-main);
    background: transparent;
    padding: 10px 0 40px;
    -webkit-font-smoothing: antialiased;
}

/* WIDER & COMPACT CONTAINER TO AVOID EXCESSIVE SCROLLING */
.opportunity-wizard-container {
    width: 100%;
    max-width: 1340px;
    margin: 0 auto;
    background: var(--color-bg-card);
    border: 1px solid #ede8dc;
    border-radius: 22px;
    box-shadow: 0 10px 36px rgba(6, 35, 25, 0.04), 0 1px 3px rgba(0, 0, 0, 0.02);
    overflow: hidden;
    padding: 14px 14px;
    position: relative;
    box-sizing: border-box;
}

@media (max-width: 991px) {
    .opportunity-wizard-container {
        padding: 28px 24px;
        border-radius: 18px;
    }
}

@media (max-width: 768px) {
    .opportunity-wizard-container {
        padding: 22px 16px;
        border-radius: 16px;
    }
}

/* =========================================================
   TOP PROGRESS STEPPER (MINIMAL & LUXURIOUS)
========================================================= */
.wizard-progress-bar-wrap {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-bottom: 1px solid #f2ede1;
    position: relative;
}

.progress-track {
    display: flex;
    align-items: center;
    width: 100%;
    gap: 8px;
}

.progress-step-pill {
    flex: 1;
    height: 4px;
    background: #e9e4d6;
    border-radius: 99px;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
}

.progress-step-pill.is-active {
    background: var(--color-gold);
    box-shadow: 0 0 8px rgba(197, 155, 39, 0.4);
}

.progress-step-pill.is-completed {
    background: var(--color-primary-dark);
}

/* =========================================================
   STEP ANIMATION & WRAPPER
========================================================= */
.wizard-step {
    animation: wizardFadeIn 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes wizardFadeIn {
    from {
        opacity: 0;
        transform: translateY(6px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* =========================================================
   STEP HEADER TYPOGRAPHY (EXACT MATCH TO HERO HEADING)
========================================================= */
.step-header {
    margin-bottom: 24px;
    text-align: left;
}

.step-main-title {
    font-family: var(--font-heading) !important;
    font-size: clamp(1.85rem, 3.2vw, 2.65rem) !important;
    line-height: 1.15 !important;
    font-weight: 700 !important;
    letter-spacing: -0.015em !important;
    color: var(--color-primary-dark) !important;
    margin: 0 0 10px 0 !important;
}

.step-main-subtitle {
    font-family: var(--font-body) !important;
    font-size: 14.5px !important;
    font-weight: 450 !important;
    color: var(--color-text-muted) !important;
    line-height: 1.5 !important;
    margin: 0 !important;
}

@media (max-width: 768px) {
    .step-header {
        margin-bottom: 18px;
    }
    .step-main-title {
        font-size: clamp(1.5rem, 5vw, 2.05rem) !important;
        line-height: 1.2 !important;
        letter-spacing: -0.015em !important;
    }
    .step-main-subtitle {
        font-size: 13.5px !important;
    }
}

/* =========================================================
   CARDS GRID (WIDE 2-COLUMNS & COMPACT HEIGHT)
========================================================= */
.opportunity-type-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px 18px;
    margin-bottom: 26px;
}

@media (max-width: 768px) {
    .opportunity-type-grid {
        grid-template-columns: 1fr;
        gap: 10px;
        margin-bottom: 22px;
    }
}

.opt-card {
    background: #ffffff;
    border: 1.5px solid var(--color-card-border);
    border-radius: 14px;
    padding: 15px 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    user-select: none;
    position: relative;
    box-sizing: border-box;
}

.opt-card:hover {
    border-color: #d8c38c;
    background: #fdfbf7;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(6, 35, 25, 0.04);
}

.opt-card.is-active {
    border-color: var(--color-card-active-border) !important;
    background: #fffdf9 !important;
    box-shadow: 0 0 0 1px var(--color-gold), 0 6px 20px rgba(197, 155, 39, 0.12) !important;
}

.opt-card-icon {
    width: 44px;
    height: 44px;
    border-radius: 11px;
    background: #f2eee3;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #38342c;
    flex-shrink: 0;
    transition: all 0.2s ease;
}

.opt-card.is-active .opt-card-icon {
    background: #eedfad;
    color: #0c261e;
}

.opt-card-text {
    flex: 1;
    min-width: 0;
}

.opt-card-title {
    font-family: var(--font-heading) !important;
    font-size: 18.5px !important;
    font-weight: 700 !important;
    color: var(--color-primary-dark) !important;
    line-height: 1.25;
    margin: 0 0 2px 0 !important;
    letter-spacing: -0.01em;
}

.opt-card-subtitle {
    font-family: var(--font-body) !important;
    font-size: 12.5px !important;
    font-weight: 500 !important;
    color: var(--color-text-sub) !important;
    margin: 0 !important;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* =========================================================
   DEAL CHIPS & SELECTORS
========================================================= */
.deal-type-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
    margin-top: 8px;
    margin-bottom: 22px;
}

.deal-chip {
    font-family: var(--font-body);
    font-size: 13px;
    font-weight: 600;
    padding: 8px 18px;
    border-radius: 20px;
    border: 1.5px solid #e2e8f0;
    background: #ffffff;
    color: #475569;
    cursor: pointer;
    transition: all 0.2s ease;
}

.deal-chip:hover {
    border-color: #cbd5e1;
    background: #f8fafc;
    color: #0f172a;
}

.deal-chip.is-active {
    border-color: var(--color-gold) !important;
    background: #fffdf7 !important;
    color: #0c261e !important;
    font-weight: 700 !important;
    box-shadow: 0 0 0 1px var(--color-gold);
}

/* =========================================================
   FORM GRID & LUXURY INPUTS (COMPACT & CLEAN)
========================================================= */
.form-fields-grid {
    display: grid;
    grid-template-columns: repeat(12, 1fr);
    gap: 16px 18px;
    margin-bottom: 24px;
}

.form-col-12 { grid-column: span 12; }
.form-col-8 { grid-column: span 8; }
.form-col-6 { grid-column: span 6; }
.form-col-4 { grid-column: span 4; }

@media (max-width: 991px) {
    .form-col-4 { grid-column: span 6; }
}

@media (max-width: 768px) {
    .form-col-8, .form-col-6, .form-col-4 { grid-column: span 12; }
    .form-fields-grid {
        gap: 14px;
        margin-bottom: 20px;
    }
}

.luxury-form-group {
    display: flex;
    flex-direction: column;
}

.luxury-form-label {
    font-family: var(--font-body) !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    color: #334155 !important;
    margin-bottom: 6px !important;
    text-align: left !important;
    letter-spacing: 0.02px;
}

.luxury-form-label .req {
    color: #e11d48;
    margin-left: 2px;
}

.luxury-input, .luxury-select, .luxury-textarea {
    font-family: var(--font-body) !important;
    font-size: 13.5px !important;
    font-weight: 450 !important;
    color: #1e293b !important;
    background-color: #ffffff !important;
    border: 1.5px solid #dcdfe4 !important;
    border-radius: 9px !important;
    padding: 8px 14px !important;
    width: 100% !important;
    box-sizing: border-box !important;
    transition: all 0.2s ease !important;
}

.luxury-input, .luxury-select {
    height: 44px !important;
}

.luxury-input:focus, .luxury-select:focus, .luxury-textarea:focus {
    border-color: var(--color-gold) !important;
    box-shadow: 0 0 0 3px rgba(197, 155, 39, 0.15) !important;
    outline: none !important;
    background-color: #fffdfc !important;
}

.luxury-textarea {
    resize: vertical;
    min-height: 72px;
    line-height: 1.45;
}

/* Upload Box */
.luxury-upload-box {
    border: 1.8px dashed #cbd5e1;
    background: #fbfbf9;
    border-radius: 12px;
    padding: 16px 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.luxury-upload-box:hover {
    border-color: var(--color-gold);
    background: #fbf8f0;
}

.hidden-file-input { display: none; }

.upload-icon-wrap {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: #eee8d8;
    color: #0c261e;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.upload-title {
    font-family: var(--font-body);
    font-size: 13.5px;
    font-weight: 600;
    color: #1e293b;
    margin: 0 0 2px 0;
}

.upload-hint {
    font-family: var(--font-body);
    font-size: 12px;
    color: #94a3b8;
    margin: 0;
}

/* Checkbox Cards */
.checkbox-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 12px 16px;
    transition: background 0.2s ease;
}

.checkbox-card:hover {
    background: #f1f5f9;
}

.luxury-checkbox-label {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    cursor: pointer;
    user-select: none;
    margin: 0;
}

.luxury-checkbox {
    display: none;
}

.custom-check-box {
    width: 18px;
    height: 18px;
    border-radius: 5px;
    border: 1.5px solid #cbd5e1;
    background: #ffffff;
    display: inline-block;
    flex-shrink: 0;
    margin-top: 1px;
    position: relative;
    transition: all 0.2s ease;
}

.luxury-checkbox:checked + .custom-check-box {
    background: #0c261e;
    border-color: #0c261e;
}

.luxury-checkbox:checked + .custom-check-box::after {
    content: "";
    position: absolute;
    left: 5px;
    top: 2px;
    width: 5px;
    height: 9px;
    border: solid #ffffff;
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
}

.checkbox-text {
    font-family: var(--font-body);
    font-size: 12.5px;
    color: #475569;
    line-height: 1.45;
}

.checkbox-text strong {
    color: #0f172a;
}

/* =========================================================
   WIZARD FOOTER & ACTION BUTTONS (CLEAN & SLEEK)
========================================================= */
.wizard-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: 22px;
    border-top: 1px solid #f2ede1;
    margin-top: 8px;
}

.wizard-step-indicator {
    display: flex;
    align-items: center;
    gap: 8px;
    font-family: var(--font-body);
    font-size: 13.5px;
}

.step-num-text {
    font-weight: 700;
    color: #0c261e;
}

.step-sep {
    color: #cbd5e1;
    font-size: 14px;
}

.step-name-text {
    font-weight: 500;
    color: #64748b;
}

.wizard-nav-btns {
    display: flex;
    align-items: center;
    gap: 12px;
}

.btn-wizard-back {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-family: var(--font-body);
    font-size: 13.5px;
    font-weight: 600;
    color: #475569;
    background: #ffffff;
    border: 1.5px solid #d8dce2;
    border-radius: 28px;
    padding: 9px 20px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-wizard-back:hover {
    background: #f8fafc;
    color: #0f172a;
    border-color: #cbd5e1;
}

.btn-wizard-next, .btn-wizard-submit {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    font-family: var(--font-body);
    font-size: 14px;
    font-weight: 600;
    color: #ffffff;
    background: var(--color-btn-dark);
    border: none;
    border-radius: 28px;
    padding: 10px 24px;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 4px 14px rgba(12, 38, 30, 0.22);
}

.btn-wizard-next:hover, .btn-wizard-submit:hover {
    background: var(--color-btn-dark-hover);
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(12, 38, 30, 0.32);
}

.btn-wizard-submit {
    background: linear-gradient(135deg, #0c261e 0%, #1e4a3c 100%);
}
</style>

<section class="tab-content" id="list-opportunity">
    <div class="opportunity-wizard-container">
        
        <!-- Step Progress Bar Indicator -->
        <div class="wizard-progress-bar-wrap" id="wizardProgressBar">
            <div class="progress-track">
                <div class="progress-step-pill is-active" id="pillStep1"></div>
                <div class="progress-step-pill" id="pillStep2"></div>
                <div class="progress-step-pill" id="pillStep3"></div>
                <div class="progress-step-pill" id="pillStep4"></div>
            </div>
        </div>

        <form id="propertyListingForm"
              method="POST"
              enctype="multipart/form-data"
              action="{{ Route::has('frontend.property-listings.store') ? route('frontend.property-listings.store') : (Route::has('frontend.property.store') ? route('frontend.property.store') : '#') }}">

            @csrf

            @include('frontend.property.partials.list-opportunity.step-1-type')
            @include('frontend.property.partials.list-opportunity.step-2-role')
            @include('frontend.property.partials.list-opportunity.step-3-core-details')     
            @include('frontend.property.partials.list-opportunity.step-4-contact-permissions')

        </form>
        
        <form id="switchAccountLogoutForm"
              action="{{ Route::has('logout') ? route('logout') : '#' }}"
              method="POST"
              style="display:none;">

            @csrf

            <input type="hidden"
                   name="redirect"
                   value="{{ Route::has('frontend.property.marketplace') ? route('frontend.property.marketplace') : '#' }}">

        </form>
    </div>
</section>

<!-- Wizard JavaScript Controller -->
<script>
function selectPropertyType(el, val) {
    document.querySelectorAll('#wizardStep1 .opt-card').forEach(card => card.classList.remove('is-active'));
    el.classList.add('is-active');
    const input = document.getElementById('selectedPropertyType');
    if (input) input.value = val;
}

function selectUserRole(el, val) {
    document.querySelectorAll('#wizardStep2 .opt-card').forEach(card => card.classList.remove('is-active'));
    el.classList.add('is-active');
    const input = document.getElementById('selectedUserRole');
    if (input) input.value = val;
}

function selectDealType(el, val) {
    document.querySelectorAll('#wizardStep3 .deal-chip').forEach(chip => chip.classList.remove('is-active'));
    el.classList.add('is-active');
    const input = document.getElementById('selectedDealType');
    if (input) input.value = val;
}

function handleFileSelected(input) {
    const label = document.getElementById('fileChosenLabel');
    if (input.files && input.files[0]) {
        label.innerText = 'Selected: ' + input.files[0].name;
    } else {
        label.innerText = 'Click to upload Teaser Deck or Photographs';
    }
}

function updateProgressBar(stepNumber) {
    for (let i = 1; i <= 4; i++) {
        const pill = document.getElementById('pillStep' + i);
        if (pill) {
            pill.classList.remove('is-active', 'is-completed');
            if (i < stepNumber) {
                pill.classList.add('is-completed');
            } else if (i === stepNumber) {
                pill.classList.add('is-active');
            }
        }
    }
}

function goToWizardStep(stepNumber) {
    // Validate current step before advancing
    if (stepNumber > 1) {
        const currentActiveStep = document.querySelector('.wizard-step:not([style*="display: none"])');
        if (currentActiveStep) {
            const requiredFields = currentActiveStep.querySelectorAll('input[required], select[required]');
            let isValid = true;
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.reportValidity ? field.reportValidity() : field.focus();
                    isValid = false;
                }
            });
            if (!isValid) return;
        }
    }

    // Hide all steps and show current
    for (let i = 1; i <= 4; i++) {
        const stepEl = document.getElementById('wizardStep' + i);
        if (stepEl) {
            stepEl.style.display = (i === stepNumber) ? 'block' : 'none';
        }
    }

    // Update top progress pills
    updateProgressBar(stepNumber);

    // Scroll smoothly to top of container if needed
    const container = document.querySelector('.opportunity-wizard-container');
    if (container) {
        const rect = container.getBoundingClientRect();
        if (rect.top < 0 || rect.bottom > window.innerHeight) {
            container.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }
}
</script>
