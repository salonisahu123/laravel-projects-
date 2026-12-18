<!-- =========================================================
     LOOKING TO BUY - STEP 1 (WHAT ARE YOU LOOKING FOR?)
     Path: resources/views/frontend/assets/partials/looking-to-buy/step1.blade.php
     (Ultra-Attractive Executive Luxury Design & Zero Scroll)
========================================================= -->

<style>
/* =========================================================
   STEP 1 LUXURY STYLING & COMPACT GRID
========================================================= */
.step {
    display: none;
}

.step.active {
    display: block;
    animation: stepFadeIn 0.22s ease forwards;
}

@keyframes stepFadeIn {
    from { opacity: 0; transform: translateY(4px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Step Header */
.step-header {
    margin-bottom: 12px;
    padding-bottom: 6px;
    border-bottom: 1px solid #f0ebe0;
}

.step-header h2 {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 19px;
    font-weight: 800;
    color: #08261b;
    margin: 0 0 2px;
    letter-spacing: -0.2px;
    line-height: 1.2;
}

.step-header p {
    margin: 0;
    color: #63736b;
    font-size: 11.5px;
    font-weight: 500;
}

/* Grid Layout */
.ri-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px 14px;
    margin-bottom: 12px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group.full-width {
    grid-column: span 2;
}

/* Labels */
.form-group label {
    font-size: 9.5px;
    font-weight: 800;
    letter-spacing: 0.9px;
    text-transform: uppercase;
    color: #08261b;
    margin-bottom: 4px;
    display: flex;
    align-items: center;
    gap: 4px;
}

.req-star {
    color: #dc2626;
    font-size: 11px;
}

.opt-span {
    color: #8c9b93;
    font-weight: 600;
    font-size: 9px;
    text-transform: none;
    letter-spacing: 0;
}

/* Inputs */
.form-group input[type="text"],
.form-group select,
.form-control {
    width: 100%;
    height: 38px;
    border-radius: 7px;
    border: 1.2px solid #ded5c4;
    background: #faf8f5;
    padding: 0 12px;
    font-size: 12px;
    font-weight: 500;
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: #08261b;
    outline: none;
    transition: all 0.2s ease;
}

.form-group input[type="text"]:focus,
.form-group select:focus {
    border-color: #15362f;
    background-color: #ffffff;
    box-shadow: 0 0 0 2.5px rgba(8, 38, 27, 0.08);
}

.form-group input::placeholder {
    color: #9da8a2;
    font-size: 11.5px;
}

/* Select2 Luxury Theming */
.select2-container {
    width: 100% !important;
}

.select2-container--default .select2-selection--multiple,
.select2-container--default .select2-selection--single {
    min-height: 38px !important;
    border-radius: 7px !important;
    border: 1.2px solid #ded5c4 !important;
    background: #faf8f5 !important;
    padding: 2px 8px !important;
    display: flex !important;
    align-items: center !important;
    transition: all 0.2s ease !important;
}

.select2-container--default.select2-container--focus .select2-selection--multiple,
.select2-container--default.select2-container--focus .select2-selection--single {
    border-color: #15362f !important;
    background-color: #ffffff !important;
    box-shadow: 0 0 0 2.5px rgba(8, 38, 27, 0.08) !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #08261b !important;
    border: 1px solid #dfb76c !important;
    color: #ffffff !important;
    border-radius: 9999px !important;
    padding: 1px 8px !important;
    font-size: 10.5px !important;
    font-weight: 600 !important;
    margin: 2px 3px 2px 0 !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
    color: #dfb76c !important;
    margin-right: 4px !important;
}

.select2-dropdown {
    border: 1px solid #ded5c4 !important;
    border-radius: 7px !important;
    box-shadow: 0 8px 20px rgba(8, 38, 27, 0.12) !important;
    background-color: #ffffff !important;
}

.select2-results__option--highlighted[aria-selected] {
    background-color: #08261b !important;
    color: #dfb76c !important;
}

/* Error Text */
.error-text,
.text-danger {
    color: #dc2626;
    font-size: 10.5px;
    font-weight: 600;
    margin-top: 2px;
    display: block;
}

/* Step Footer */
.step-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 10px;
    border-top: 1px solid #f0ebe0;
    margin-top: 10px;
}

.step-count {
    font-size: 11px;
    font-weight: 600;
    color: #63736b;
    letter-spacing: 0.3px;
    text-transform: uppercase;
}

.step-count strong {
    color: #08261b;
    font-weight: 800;
}

/* Continue Button */
.continue-btn,
.next-btn {
    height: 36px;
    padding: 0 22px;
    border-radius: 9999px;
    border: none;
    background: linear-gradient(135deg, #08261b 0%, #15362f 100%);
    color: #ffffff;
    font-size: 11.5px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    box-shadow: 0 2px 8px rgba(8, 38, 27, 0.18);
    font-family: inherit;
    text-decoration: none;
}

.continue-btn i,
.next-btn i {
    font-size: 10px;
    color: #dfb76c;
    transition: transform 0.2s ease;
}

.continue-btn:hover,
.next-btn:hover {
    background: linear-gradient(135deg, #051911 0%, #08261b 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(8, 38, 27, 0.25);
}

.continue-btn:hover i,
.continue-btn:hover .btn-arrow {
    transform: translateX(3px);
}

@media (max-width: 768px) {
    .ri-grid {
        grid-template-columns: 1fr;
        gap: 8px;
    }
    .form-group.full-width {
        grid-column: span 1;
    }
    .step-footer {
        flex-direction: column-reverse;
        gap: 8px;
        align-items: stretch;
    }
    .continue-btn {
        width: 100%;
        justify-content: center;
    }
    .step-count {
        text-align: center;
    }
}
</style>

<div class="step active" id="step1">

    {{-- Step Header --}}
    <div class="step-header">
        <h2>What are you looking for?</h2>
        <p>Pick the families you need — you can refine later.</p>
    </div>

    {{-- Form Grid --}}
    <div class="ri-grid">

        <!-- Category families needed -->
        <div class="form-group full-width">
            <label>Category families needed <span class="req-star">*</span></label>
            <select name="category_family[]" id="category_family" class="select2-multi" multiple="multiple" data-placeholder="Select options">
                @if(isset($categoryFamilies) && count($categoryFamilies) > 0)
                    @foreach($categoryFamilies as $family)
                        <option value="{{ $family->id }}">{{ $family->title ?? $family->name }}</option>
                    @endforeach
                @else
                    <option value="furniture">Furniture, Fixtures &amp; FF&amp;E</option>
                    <option value="kitchen">Commercial Kitchen &amp; Culinary Equipment</option>
                    <option value="laundry">Commercial Laundry &amp; Housekeeping</option>
                    <option value="hvac_mep">HVAC, Generators &amp; MEP Systems</option>
                    <option value="wellness">Spa, Gym &amp; Wellness Equipment</option>
                    <option value="banquet">Banquet &amp; Event Infrastructure</option>
                    <option value="whole_package">Turnkey Package / Complete Hotel Lot</option>
                @endif
            </select>
            <span class="text-danger error-text error-category_family"></span>
        </div>

        <!-- Specific Item -->
        <div class="form-group">
            <label>Specific item <span class="opt-span">(optional)</span></label>
            <input
                type="text"
                name="specific_item"
                id="specific_item"
                placeholder="e.g. DG set 250 kVA, Combi Oven"
                value="{{ old('specific_item') }}">
            <span class="text-danger error-text error-specific_item"></span>
        </div>

        <!-- Preferred Condition -->
        <div class="form-group">
            <label>Preferred condition <span class="req-star">*</span></label>
            <select name="condition[]" id="condition" class="select2-multi" multiple="multiple" data-placeholder="Select options">
                @if(isset($conditions) && count($conditions) > 0)
                    @foreach($conditions as $cond)
                        <option value="{{ $cond->id }}">{{ $cond->title ?? $cond->name }}</option>
                    @endforeach
                @else
                    <option value="any">Any (Fair to New)</option>
                    <option value="new">Brand New / Unused</option>
                    <option value="excellent">Excellent / Prime Condition</option>
                    <option value="good">Good (Ready for Deployment)</option>
                @endif
            </select>
            <span class="text-danger error-text error-condition"></span>
        </div>

    </div>

    {{-- Step Footer & Navigation --}}
    <div class="step-footer">
        <span class="step-count">Step <strong>1</strong> of 3</span>
        <button
            type="button"
            class="continue-btn next-btn"
            data-next="step2"
            onclick="if(typeof goToStep === 'function') { goToStep(2); }">
            <span>Continue</span>
            <i class="fa-solid fa-arrow-right btn-arrow"></i>
        </button>
    </div>

</div>
