

<style>
/* =========================================================
   STEP 3 LUXURY STYLING & COMPACT GRID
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
.form-group input[type="email"],
.form-group input[type="tel"],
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

.form-group input:focus,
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

/* Submit Button */
.continue-btn,
.submit-btn {
    height: 36px;
    padding: 0 24px;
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
    box-shadow: 0 2px 8px rgba(8, 38, 27, 0.22);
    font-family: inherit;
    text-decoration: none;
}

.submit-btn i {
    font-size: 10px;
    color: #dfb76c;
    transition: transform 0.2s ease;
}

.submit-btn:hover {
    background: linear-gradient(135deg, #051911 0%, #08261b 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(8, 38, 27, 0.28);
}

.submit-btn:hover i {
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
    .submit-btn {
        width: 100%;
        justify-content: center;
    }
    .step-count {
        text-align: center;
    }
}
</style>

<div class="step" id="step3">

    {{-- Step Header --}}
    <div class="step-header">
        <h2>Budget, timeline &amp; alerts</h2>
        <p>So we screen and notify you well.</p>
    </div>

    {{-- Form Grid --}}
    <div class="ri-grid">

        <!-- Budget range -->
        <div class="form-group">
            <label>Budget range <span class="req-star">*</span></label>
            <select name="budget" id="budget">
                <option value="">Select Budget Range</option>
                @if(isset($budgetRanges) && count($budgetRanges) > 0)
                    @foreach($budgetRanges as $bRange)
                        <option value="{{ $bRange->id }}">{{ $bRange->title ?? $bRange->name }}</option>
                    @endforeach
                @else
                    <option value="under_5">&lt; ₹5 Lakhs</option>
                    <option value="5_20">₹5 - 20 Lakhs</option>
                    <option value="20_50">₹20 - 50 Lakhs</option>
                    <option value="50_100">₹50 Lakhs - 1 Crore</option>
                    <option value="100_plus">₹1 Crore +</option>
                @endif
            </select>
            <span class="text-danger error-text error-budget"></span>
        </div>

        <!-- Timeline -->
        <div class="form-group">
            <label>Timeline <span class="req-star">*</span></label>
            <select name="timeline" id="timeline">
                <option value="">Select Timeline</option>
                @if(isset($timelines) && count($timelines) > 0)
                    @foreach($timelines as $tLine)
                        <option value="{{ $tLine->id }}">{{ $tLine->title ?? $tLine->name }}</option>
                    @endforeach
                @else
                    <option value="immediate">Immediate (Within 15 days)</option>
                    <option value="1_month">Within 1 Month</option>
                    <option value="3_months">1 to 3 Months</option>
                    <option value="evaluating">Evaluating for upcoming project</option>
                @endif
            </select>
            <span class="text-danger error-text error-timeline"></span>
        </div>

        <!-- Transport needed? -->
        <div class="form-group">
            <label>Transport needed? <span class="opt-span">(optional)</span></label>
            <select name="transport" id="transport">
                <option value="Yes">Yes</option>
                <option value="No" selected>No</option>
            </select>
            <span class="text-danger error-text error-transport"></span>
        </div>

        <!-- Email me matches? -->
        <div class="form-group">
            <label>Email me matches? <span class="opt-span">(optional)</span></label>
            <select name="alert" id="alert">
                <option value="Yes — set buyer alert" selected>Yes — set buyer alert</option>
                <option value="No">No</option>
            </select>
            <span class="text-danger error-text error-alert"></span>
        </div>

        <!-- Your name -->
        <div class="form-group">
            <label>Your name <span class="req-star">*</span></label>
            <input
                type="text"
                name="name"
                id="name"
                placeholder="Enter your name"
                value="{{ old('name', auth()->user()->name ?? '') }}">
            <span class="text-danger error-text error-name"></span>
        </div>

        <!-- Mobile / WhatsApp -->
        <div class="form-group">
            <label>Mobile / WhatsApp <span class="req-star">*</span></label>
            <input
                type="text"
                name="mobile"
                id="mobile"
                placeholder="10-digit mobile number"
                maxlength="10"
                value="{{ old('mobile', auth()->user()->phone ?? '') }}">
            <span class="text-danger error-text error-mobile"></span>
        </div>

        <!-- Email -->
        <div class="form-group full-width">
            <label>Email <span class="req-star">*</span></label>
            <input
                type="email"
                name="email"
                id="email"
                placeholder="example@email.com"
                value="{{ old('email', auth()->user()->email ?? '') }}">
            <span class="text-danger error-text error-email"></span>
        </div>

    </div>

    {{-- Step Footer & Navigation --}}
    <div class="step-footer">
        <button
            type="button"
            class="prev-btn"
            data-prev="step2"
            onclick="if(typeof goToStep === 'function') { goToStep(2); }">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Back</span>
        </button>

        <span class="step-count">Step <strong>3</strong> of 3</span>

        <button
            type="submit"
            class="continue-btn submit-btn"
            id="submitLookingToBuyBtn">
            <span>Set up matching</span>
            <i class="fa-solid fa-arrow-right"></i>
        </button>
    </div>

</div>
