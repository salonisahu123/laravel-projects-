@extends('frontend.layouts.app')

@section('title', 'Property Registration')

@push('css')

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.css">
<link rel="stylesheet"
      href="{{ asset('frontend/css/registration.css') }}?v={{ time() }}">
      
<style>
    .property-register-page {
        min-height: 100vh;
        background: #f8f5ee;
    }

    .property-register-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.45fr) minmax(680px, 1fr);
        min-height: 100vh;
    }

    /* Left panel */
    .property-register-info {
        padding: 58px 70px;
        border-right: 1px solid #ddd5c7;
        background:
            radial-gradient(
                circle at top left,
                rgba(197, 147, 42, 0.10),
                transparent 34%
            ),
            #f4efe5;
    }

    .property-brand {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 26px;
    }

    .property-brand-icon {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 12px;
        background: #103f35;
        color: #fff;
        font-size: 22px;
    }

    .property-brand-name {
        color: #103f35;
        font-size: 21px;
        font-weight: 800;
        letter-spacing: .7px;
    }

    .property-info-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 48px;
    }

    .property-info-tab {
        padding: 14px 22px;
        /* border: 1px solid #ddd3c3;
        border-radius: 10px; */
        background: #eee8dc;
        color: #173f38;
        font-size: 14px;
        font-weight: 600;
    }

    .property-hero-title {
        max-width: 760px;
        margin: 0 0 34px;
        color: #103f35;
        font-family: Georgia, "Times New Roman", serif;
        font-size: 64px;
        font-weight: 500;
        line-height: 1.05;
    }

    .property-hero-title span {
        color: #c9962e;
    }

    .property-hero-copy {
        max-width: 760px;
        margin: 0 0 45px;
        color: #354e63;
        font-size: 19px;
        line-height: 1.75;
    }

    .property-benefit-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .property-benefit-card {
        padding: 22px;
        border: 1px solid #ded4c4;
        border-radius: 13px;
        background: rgba(255, 255, 255, .64);
    }

    .property-benefit-icon {
        margin-bottom: 14px;
        color: #c89429;
        font-size: 24px;
    }

    .property-benefit-card h4 {
        margin: 0 0 7px;
        color: #103f35;
        font-size: 16px;
        font-weight: 700;
    }

    .property-benefit-card p {
        margin: 0;
        color: #65738a;
        font-size: 13px;
        line-height: 1.55;
    }

    /* Right form */
    .property-register-form-side {
        padding: 38px 28px;
        background: #fbfaf7;
    }

    .property-register-card {
        width: 100%;
        max-width: 760px;
        margin: 0 auto;
        padding: 34px 30px;
        border: 1px solid #ddd4c5;
        border-radius: 18px;
        background: #fffdfa;
        box-shadow: 0 18px 40px rgba(29, 52, 44, .08);
    }

    .property-register-badge {
        width: max-content;
        margin: 0 auto 14px;
        padding: 9px 17px;
        /* border: 1px solid #decfad;
        border-radius: 10px; */
        /* background: #f3ede0; */
        color: #103f35;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .property-register-heading {
        margin: 0 0 7px;
        color: #103f35;
        text-align: center;
        font-family: Georgia, "Times New Roman", serif;
        font-size: 44px;
        font-weight: 500;
    }

    .property-register-subtitle {
        margin: 0 0 24px;
        color: #53657d;
        text-align: center;
        font-size: 15px;
        line-height: 1.5;
    }

    .property-success {
        padding: 13px 15px;
        margin-bottom: 18px;
        border: 1px solid #b5dcc3;
        border-radius: 10px;
        background: #edf8f1;
        color: #17633a;
        font-size: 13px;
    }

    .property-register-form {
        width: 100%;
        text-align: left !important;
    }

    .property-register-section-title {
        margin: 23px 0 15px;
        padding-bottom: 9px;
        border-bottom: 1px solid #e7dfd2;
        color: #103f35;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1.8px;
        text-align: left !important;
        text-transform: uppercase;
    }

    /* Fixed two fields in one row */
    .property-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        width: 100%;
    }

    .property-form-full {
        grid-column: 1 / -1;
    }

    .property-register-form .form-group {
        min-width: 0;
        margin: 0;
        text-align: left !important;
    }

    .property-register-form .form-label {
        display: block;
        width: 100%;
        margin: 0 0 7px;
        color: #103f35;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.8px;
        text-align: left !important;
        text-transform: uppercase;
    }

    .property-register-form .input-wrap {
        position: relative;
        width: 100%;
        text-align: left;
    }

    .property-register-form .input-icon {
        position: absolute;
        top: 50%;
        left: 16px;
        z-index: 2;
        transform: translateY(-50%);
        color: #bd8c29;
        font-size: 15px;
        pointer-events: none;
    }

    .property-register-form .textarea-icon {
        top: 18px;
        transform: none;
    }

    .property-register-form .form-control,
    .property-register-form .form-select {
        display: block;
        width: 100%;
        min-width: 0;
        min-height: 54px;
        padding: 12px 14px 12px 47px;
        border: 1px solid #dfd3c1;
        border-radius: 11px;
        background: #fffaf1;
        color: #243c36;
        font-size: 14px;
        text-align: left;
        box-shadow: none;
    }

    .property-register-form textarea.form-control {
        min-height: 105px;
        padding-top: 15px;
        resize: vertical;
    }

    .property-register-form .form-control:focus,
    .property-register-form .form-select:focus {
        border-color: #1b594d;
        outline: none;
        box-shadow: 0 0 0 3px rgba(27, 89, 77, .10);
    }

    .property-register-form .form-control::placeholder {
        color: #999894;
    }

    .property-register-form .text-danger {
        display: block;
        margin-top: 5px;
        font-size: 12px;
        text-align: left;
    }

    .property-register-btn {
        width: 100%;
        min-height: 56px;
        margin-top: 20px;
        border: 0;
        border-radius: 11px;
        background: #103f35;
        color: #fff;
        font-size: 16px;
        font-weight: 800;
        transition: .2s ease;
    }

    .property-register-btn:hover {
        background: #0b322b;
        color: #fff;
        transform: translateY(-1px);
    }

    .property-register-note {
        margin: 16px 0 0;
        color: #74736f;
        text-align: center;
        font-size: 12px;
        line-height: 1.6;
    }

    @media (max-width: 1250px) {
        .property-register-layout {
            grid-template-columns: 1fr;
        }

        .property-register-info {
            padding: 45px 30px;
            border-right: 0;
        }

        .property-hero-title {
            font-size: 52px;
        }

        .property-register-form-side {
            padding: 35px 20px;
        }
    }

    @media (max-width: 767px) {
        .property-register-info {
            padding: 30px 18px;
        }

        .property-hero-title {
            font-size: 39px;
        }

        .property-hero-copy {
            font-size: 16px;
        }

        .property-benefit-grid {
            grid-template-columns: 1fr;
        }

        .property-register-form-side {
            padding: 22px 12px;
        }

        .property-register-card {
            padding: 27px 18px;
        }

        .property-register-heading {
            font-size: 36px;
        }

        .property-form-grid {
            grid-template-columns: 1fr;
        }

        .property-form-full {
            grid-column: auto;
        }
    }
    
    .property-password-input {
    padding-right: 48px !important;
}

.property-password-toggle {
    position: absolute;
    top: 50%;
    right: 15px;
    z-index: 3;
    transform: translateY(-50%);
    padding: 4px;
    border: 0;
    background: transparent;
    color: #bd8c29;
    cursor: pointer;
}
</style>
@endpush

@section('content')

<section class="property-register-page">

    <div class="property-register-layout">

        <div class="property-register-info">

            

            <div class="property-info-tabs">

                <div class="property-info-tab">
                    
                </div>

                <div class="property-info-tab">
                </div>

                <div class="property-info-tab">
                </div>

            </div>

            <h1 class="property-hero-title">
                Turn your hotel
                <span>property opportunity</span>
                into the right deal.
            </h1>

            <p class="property-hero-copy">
                Register as a property owner, buyer, broker, consultant,
                operator, developer or investor and connect with suitable
                hospitality opportunities through one advisory-led platform.
            </p>

            <div class="property-benefit-grid">

                <div class="property-benefit-card">

                    <div class="property-benefit-icon">
                        <i class="fa-solid fa-building"></i>
                    </div>

                    <h4>List Property</h4>

                    <p>
                        Submit hotel, resort, land, lease and development opportunities.
                    </p>

                </div>

                <div class="property-benefit-card">

                    <div class="property-benefit-icon">
                        <i class="fa-solid fa-magnifying-glass-location"></i>
                    </div>

                    <h4>Find Opportunities</h4>

                    <p>
                        Share your acquisition, lease, operating or investment requirement.
                    </p>

                </div>

                <div class="property-benefit-card">

                    <div class="property-benefit-icon">
                        <i class="fa-solid fa-handshake"></i>
                    </div>

                    <h4>Advisor Support</h4>

                    <p>
                        Get fit-based introductions and transaction coordination.
                    </p>

                </div>

            </div>

        </div>

        <div class="property-register-form-side">

            <div class="property-register-card">

                <div class="property-register-badge">
                   
                </div>

                <h2 class="property-register-heading">
                    Register
                </h2>

                <p class="property-register-subtitle">
                    Submit your hospitality property or investment requirement.
                </p>

                <form method="POST"
                      action="{{ route('frontend.property.registration.store') }}"
                      class="property-register-form"
                      novalidate>

                    @csrf

                    <div class="property-register-section-title">
                        Contact Information
                    </div>

                    <div class="property-form-grid">

                        <div class="form-group">

                            <label class="form-label">
                                Full Name
                            </label>

                            <div class="input-wrap">

                                <i class="fa-solid fa-user input-icon"></i>

                                <input type="text"
                                       name="name"
                                       value="{{ old('name') }}"
                                       class="form-control @error('name') is-invalid @enderror"
                                       placeholder="Enter your full name">

                            </div>

                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label class="form-label">
                                Company / Organisation
                            </label>

                            <div class="input-wrap">

                                <i class="fa-solid fa-building input-icon"></i>

                                <input type="text"
                                       name="company_name"
                                       value="{{ old('company_name') }}"
                                       class="form-control @error('company_name') is-invalid @enderror"
                                       placeholder="Enter company name">

                            </div>

                            @error('company_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label class="form-label">
                                Email
                            </label>

                            <div class="input-wrap">

                                <i class="fa-solid fa-envelope input-icon"></i>

                                <input type="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror"
                                       placeholder="Email address">

                            </div>

                            @error('email')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label class="form-label">
                                Mobile Number <span class="text-danger">*</span>
                            </label>

                            <div class="input-wrap mobile-input-wrap">

                                <input type="tel"
                                       name="mobile"
                                       id="propertyMobileInput"
                                       value="{{ old('mobile') }}"
                                       class="form-control @error('mobile') is-invalid @enderror"
                                       placeholder="Mobile number">

                            </div>

                            <small class="text-danger"
                                   id="propertyMobileValidationError"
                                   style="display:none; margin-top:5px; font-weight:600;"></small>

                            @error('mobile')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                        </div>
                        
                        <div class="form-group">

    <label class="form-label">
        Password
    </label>

    <div class="input-wrap">

        <i class="fa-solid fa-lock input-icon"></i>

        <input type="password"
               name="password"
               id="property_password"
               class="form-control property-password-input @error('password') is-invalid @enderror"
               placeholder="Enter password">

        <button type="button"
                class="property-password-toggle"
                data-target="property_password">

            <i class="fa-solid fa-eye"></i>

        </button>

    </div>

    @error('password')
        <span class="text-danger">{{ $message }}</span>
    @enderror

</div>

<div class="form-group">

    <label class="form-label">
        Confirm Password
    </label>

    <div class="input-wrap">

        <i class="fa-solid fa-lock input-icon"></i>

        <input type="password"
               name="password_confirmation"
               id="property_password_confirmation"
               class="form-control property-password-input"
               placeholder="Confirm password">

        <button type="button"
                class="property-password-toggle"
                data-target="property_password_confirmation">

            <i class="fa-solid fa-eye"></i>

        </button>

    </div>

</div>

                    </div>

                    <div class="property-register-section-title">
                        Property Details
                    </div>

                    <div class="property-form-grid">

                        <div class="form-group">

                            <label class="form-label">
                                Registering As
                            </label>

                            <div class="input-wrap">

                                <i class="fa-solid fa-user-tag input-icon"></i>

                                <select name="registration_type"
                                        class="form-select @error('registration_type') is-invalid @enderror">

                                    <option value="">
                                        Select Registration Type
                                    </option>

                                    @foreach([
                                        'property_owner' => 'Property Owner',
                                        'property_buyer' => 'Property Buyer',
                                        'property_broker' => 'Property Broker',
                                        'property_consultant' => 'Property Consultant',
                                        'hotel_operator' => 'Hotel Operator',
                                        'hotel_developer' => 'Hotel Developer',
                                        'investor' => 'Investor',
                                    ] as $value => $label)

                                        <option value="{{ $value }}"
                                            {{ old('registration_type') === $value
                                                ? 'selected'
                                                : '' }}>

                                            {{ $label }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                            @error('registration_type')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label class="form-label">
                                Property Category
                            </label>

                            <div class="input-wrap">

                                <i class="fa-solid fa-layer-group input-icon"></i>

                                <select name="property_category_id"
                                        class="form-select @error('property_category_id') is-invalid @enderror">

                                    <option value="">
                                        Select Property Category
                                    </option>

                                    @foreach($propertyCategories as $propertyCategory)

                                        <option value="{{ $propertyCategory->id }}"
                                            {{ old('property_category_id') == $propertyCategory->id
                                                ? 'selected'
                                                : '' }}>

                                            {{ $propertyCategory->name }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                            @error('property_category_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label class="form-label">
                                Property / Project Name
                            </label>

                            <div class="input-wrap">

                                <i class="fa-solid fa-hotel input-icon"></i>

                                <input type="text"
                                       name="property_name"
                                       value="{{ old('property_name') }}"
                                       class="form-control @error('property_name') is-invalid @enderror"
                                       placeholder="Example: Riverside Eco Resort">

                            </div>

                            @error('property_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label class="form-label">
                                City / Locality
                            </label>

                            <div class="input-wrap">

                                <i class="fa-solid fa-city input-icon"></i>

                                <input type="text"
                                       name="city"
                                       value="{{ old('city') }}"
                                       class="form-control @error('city') is-invalid @enderror"
                                       placeholder="Example: Indore">

                            </div>

                            @error('city')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                        </div>

                    </div>

                    <div class="property-register-section-title">
                        Property Location
                    </div>

                    <div class="property-form-grid">

                        <div class="form-group">

                            <label class="form-label">
                                State
                            </label>

                            <div class="input-wrap">

                                <i class="fa-solid fa-map input-icon"></i>

                                <select name="state_id"
                                        id="property_state_id"
                                        class="form-select @error('state_id') is-invalid @enderror">

                                    <option value="">
                                        Select State
                                    </option>

                                    @foreach($states as $state)

                                        <option value="{{ $state->id }}"
                                            {{ old('state_id') == $state->id
                                                ? 'selected'
                                                : '' }}>

                                            {{ $state->name }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                            @error('state_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label class="form-label">
                                District
                            </label>

                            <div class="input-wrap">

                                <i class="fa-solid fa-location-dot input-icon"></i>

                                <select name="district_id"
                                        id="property_district_id"
                                        data-selected="{{ old('district_id') }}"
                                        class="form-select @error('district_id') is-invalid @enderror">

                                    <option value="">
                                        Select District
                                    </option>

                                    @foreach($districts as $district)

                                        <option value="{{ $district->id }}"
                                            {{ old('district_id') == $district->id
                                                ? 'selected'
                                                : '' }}>

                                            {{ $district->name }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                            @error('district_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                        </div>

                    </div>

                    <div class="property-register-section-title">
                        Requirement
                    </div>

                    <div class="property-form-grid">

                        <div class="form-group property-form-full">

                            <label class="form-label">
                                Message
                            </label>

                            <div class="input-wrap">

                                <i class="fa-solid fa-message input-icon textarea-icon"></i>

                                <textarea name="message"
                                          class="form-control @error('message') is-invalid @enderror"
                                          placeholder="Share your property details or requirement...">{{ old('message') }}</textarea>

                            </div>

                            @error('message')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                        </div>

                    </div>

                    <button type="submit"
                            class="property-register-btn">

                        Submit Registration
                        <i class="fa-solid fa-arrow-right ms-2"></i>

                    </button>

                    <p class="property-register-note">
                        By submitting this form, you agree to be contacted by
                        the Insight by Harsh advisory team.
                    </p>

                </form>

            </div>

        </div>

    </div>

</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const stateSelect =
        document.getElementById('property_state_id');

    const districtSelect =
        document.getElementById('property_district_id');

    const districtRoute = @json(
        route('frontend.property.registration.districts', [
            'state' => '__STATE_ID__'
        ])
    );

    async function loadDistricts(
        stateId,
        selectedDistrictId = ''
    ) {
        districtSelect.innerHTML =
            '<option value="">Loading districts...</option>';

        districtSelect.disabled = true;

        if (!stateId) {
            districtSelect.innerHTML =
                '<option value="">Select District</option>';

            districtSelect.disabled = false;
            return;
        }

        try {
            const response = await fetch(
                districtRoute.replace('__STATE_ID__', stateId),
                {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }
            );

            if (!response.ok) {
                throw new Error('Unable to load districts.');
            }

            const result = await response.json();

            districtSelect.innerHTML =
                '<option value="">Select District</option>';

            if (
                result.status === true &&
                Array.isArray(result.districts)
            ) {
                result.districts.forEach(function (district) {
                    const option =
                        document.createElement('option');

                    option.value = district.id;
                    option.textContent = district.name;

                    if (
                        String(district.id) ===
                        String(selectedDistrictId)
                    ) {
                        option.selected = true;
                    }

                    districtSelect.appendChild(option);
                });
            }
        } catch (error) {
            districtSelect.innerHTML =
                '<option value="">Unable to load districts</option>';

            console.error(error);
        } finally {
            districtSelect.disabled = false;
        }
    }

    stateSelect.addEventListener('change', function () {
        loadDistricts(this.value);
    });

    const selectedDistrictId =
        districtSelect.dataset.selected;

    if (
        stateSelect.value &&
        selectedDistrictId &&
        districtSelect.options.length <= 1
    ) {
        loadDistricts(
            stateSelect.value,
            selectedDistrictId
        );
    }
});

//////////////////////////////
document.querySelectorAll('.property-password-toggle')
    .forEach(function (button) {

        button.addEventListener('click', function () {

            const input =
                document.getElementById(this.dataset.target);

            const icon = this.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }

        });

    });
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const mobileInput = document.getElementById('propertyMobileInput');
    const mobileErr = document.getElementById('propertyMobileValidationError');
    const form = document.querySelector('.property-register-form');

    if (!mobileInput) return;

    const iti = window.intlTelInput(mobileInput, {
        initialCountry: "in",
        separateDialCode: true,
        preferredCountries: ["in", "us", "ae", "gb", "ca", "au"],
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"
    });

    function validateMobileNumber(isSubmitEvent = false) {
        const rawValue = mobileInput.value.trim();
        const digitsOnly = rawValue.replace(/\D/g, '');

        if (!rawValue) {
            mobileInput.classList.remove('is-invalid');
            if (mobileErr) {
                mobileErr.style.display = 'none';
            }
            return true;
        }

        const countryData = iti ? iti.getSelectedCountryData() : null;
        const countryName = countryData ? countryData.name : 'selected country';

        if (iti && window.intlTelInputUtils) {
            const isValid = iti.isValidNumber();
            if (!isValid) {
                const errorCode = iti.getValidationError();
                let msg = `Please enter a valid mobile number for ${countryName}.`;
                if (errorCode === 1) {
                    msg = `Mobile number is too short for ${countryName}.`;
                } else if (errorCode === 2) {
                    msg = `Mobile number is too long for ${countryName}.`;
                }
                mobileInput.classList.add('is-invalid');
                if (mobileErr) {
                    mobileErr.style.display = 'block';
                    mobileErr.textContent = msg;
                }
                return false;
            }
        } else {
            if (digitsOnly.length < 7 || digitsOnly.length > 15) {
                mobileInput.classList.add('is-invalid');
                if (mobileErr) {
                    mobileErr.style.display = 'block';
                    mobileErr.textContent = 'Please enter a valid mobile number.';
                }
                return false;
            }
        }

        mobileInput.classList.remove('is-invalid');
        if (mobileErr) {
            mobileErr.style.display = 'none';
        }
        return true;
    }

    mobileInput.addEventListener('blur', function() {
        if (mobileInput.value.trim()) {
            validateMobileNumber(false);
        } else {
            mobileInput.classList.remove('is-invalid');
            if (mobileErr) {
                mobileErr.style.display = 'none';
            }
        }
    });

    mobileInput.addEventListener('input', function () {
        if (mobileInput.value.trim()) {
            validateMobileNumber(false);
        } else {
            mobileInput.classList.remove('is-invalid');
            if (mobileErr) {
                mobileErr.style.display = 'none';
            }
        }
    });

    mobileInput.addEventListener('countrychange', function () {
        if (mobileInput.value.trim()) {
            validateMobileNumber(false);
        }
    });

    if (form) {
        form.addEventListener('submit', function (e) {
            const rawValue = mobileInput.value.trim();
            if (rawValue) {
                const isValid = validateMobileNumber(true);
                if (!isValid) {
                    e.preventDefault();
                    e.stopPropagation();
                    mobileInput.focus();
                    mobileInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return false;
                }
                const fullNumber = iti ? iti.getNumber() : mobileInput.value;
                mobileInput.value = fullNumber;
            }
        });
    }

    /* Auto-clear field error messages when user types or selects a value */
    document.querySelectorAll('.property-register-form input, .property-register-form select, .property-register-form textarea').forEach(function(element) {
        const handleValueChange = function() {
            const formGroup = element.closest('.form-group');
            if (!formGroup) return;

            if (element.value && element.value.trim() !== '') {
                element.classList.remove('is-invalid');
                const errorSpans = formGroup.querySelectorAll('.text-danger');
                errorSpans.forEach(function(span) {
                    if (!span.closest('.form-label')) {
                        span.style.display = 'none';
                    }
                });
            }
        };

        element.addEventListener('input', handleValueChange);
        element.addEventListener('change', handleValueChange);
        element.addEventListener('keyup', handleValueChange);
    });
});
</script>
@endpush