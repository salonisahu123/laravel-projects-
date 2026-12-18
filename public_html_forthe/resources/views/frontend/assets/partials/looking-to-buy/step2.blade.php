<!-- =========================================================
     LOOKING TO BUY - STEP 2 (YOUR PROJECT)
     Path: resources/views/frontend/assets/partials/looking-to-buy/step2.blade.php
     (Ultra-Attractive Executive Luxury Design & Zero Scroll)
========================================================= -->

<style>
/* =========================================================
   STEP 2 LUXURY STYLING & COMPACT GRID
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

/* Inputs & Dropdowns */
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

.form-group select {
    cursor: pointer;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2308261b' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 11px;
    padding-right: 32px;
    appearance: none;
    -webkit-appearance: none;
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
    gap: 10px;
}

.step-footer-actions {
    display: flex;
    align-items: center;
    gap: 8px;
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

/* Back Button */
.prev-btn,
.btn-ri-back {
    height: 36px;
    padding: 0 18px;
    border-radius: 9999px;
    border: 1px solid #d4cdbd;
    background: #ffffff;
    color: #4a4437;
    font-size: 11.5px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
    font-family: inherit;
}

.prev-btn:hover,
.btn-ri-back:hover {
    background: #f4eee3;
    border-color: #08261b;
    color: #08261b;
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
    .prev-btn,
    .continue-btn {
        width: 100%;
        justify-content: center;
    }
    .step-count {
        text-align: center;
    }
}
</style>

<div class="step" id="step2">

    {{-- Step Header --}}
    <div class="step-header">
        <h2>Your Project</h2>
        <p>This powers smart matching — we'll surface only relevant assets.</p>
    </div>

    {{-- Form Grid --}}
    <div class="ri-grid">

        <!-- Project Type -->
        <div class="form-group">
            <label>Project type <span class="req-star">*</span></label>
            <select name="project_type" id="project_type">
                <option value="">Select Project Type</option>
                @if(isset($projectTypes) && count($projectTypes) > 0)
                    @foreach($projectTypes as $pType)
                        <option value="{{ $pType->id }}">{{ $pType->title ?? $pType->name }}</option>
                    @endforeach
                @else
                    <option value="hotel">Boutique / Heritage Hotel</option>
                    <option value="resort">Luxury Resort / Retreat</option>
                    <option value="restaurant">Restaurant / Fine Dining / Cafe</option>
                    <option value="banquet">Banquet &amp; Convention Center</option>
                    <option value="other">Other Commercial Property</option>
                @endif
            </select>
            <span class="text-danger error-text error-project_type"></span>
        </div>

        <!-- Size (keys) -->
        <div class="form-group">
            <label>Size (keys) <span class="req-star">*</span></label>
            <select name="keys" id="keys">
                <option value="">Select Size Range</option>
                @if(isset($keysRanges) && count($keysRanges) > 0)
                    @foreach($keysRanges as $kRange)
                        <option value="{{ $kRange->id }}">{{ $kRange->title ?? $kRange->name }}</option>
                    @endforeach
                @else
                    <option value="under_25">&lt; 25 Keys</option>
                    <option value="25_50">25 - 50 Keys</option>
                    <option value="50_100">50 - 100 Keys</option>
                    <option value="100_plus">100+ Keys</option>
                @endif
            </select>
            <span class="text-danger error-text error-keys"></span>
        </div>

        <!-- State -->
        <div class="form-group">
            <label>State <span class="req-star">*</span></label>
            <select name="state_id" id="ltb_state_id">
                <option value="">Select State</option>
                @if(isset($states) && count($states) > 0)
                    @foreach($states as $state)
                        <option value="{{ $state->id }}">{{ $state->name }}</option>
                    @endforeach
                @else
                    <option value="1">Madhya Pradesh</option>
                    <option value="2">Maharashtra</option>
                    <option value="3">Rajasthan</option>
                    <option value="4">Goa</option>
                    <option value="5">Delhi NCR</option>
                @endif
            </select>
            <span class="text-danger error-text error-state_id"></span>
        </div>

        <!-- District -->
        <div class="form-group">
            <label>District <span class="req-star">*</span></label>
            <select name="district_id" id="ltb_district_id">
                <option value="">Select District</option>
            </select>
            <span class="text-danger error-text error-district_id"></span>
        </div>

        <!-- City -->
        <div class="form-group full-width">
            <label>City <span class="opt-span">(optional)</span></label>
            <input
                type="text"
                name="city"
                id="city"
                placeholder="Enter City (e.g. Indore, Bhopal, Ujjain)"
                value="{{ old('city') }}">
            <span class="text-danger error-text error-city"></span>
        </div>

    </div>

    {{-- Step Footer & Navigation --}}
    <div class="step-footer">
        <button
            type="button"
            class="prev-btn"
            data-prev="step1"
            onclick="if(typeof goToStep === 'function') { goToStep(1); }">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Back</span>
        </button>

        <span class="step-count">Step <strong>2</strong> of 3</span>

        <button
            type="button"
            class="continue-btn next-btn"
            data-next="step3"
            onclick="if(typeof goToStep === 'function') { goToStep(3); }">
            <span>Continue</span>
            <i class="fa-solid fa-arrow-right btn-arrow"></i>
        </button>
    </div>

</div>
