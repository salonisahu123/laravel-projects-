@extends('frontend.layouts.app')

@section('title', 'Asset Registration')

@push('css')

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.css">
<link rel="stylesheet"
      href="{{ asset('frontend/css/registration.css') }}?v={{ time() }}">
      
<style>
    .mobile-input-wrap .iti {
        width: 100%;
        display: block;
    }
    .mobile-input-wrap .iti__flag-container {
        z-index: 5;
    }
    .mobile-input-wrap input#assetMobileInput {
        padding-left: 95px !important;
    }
    .iti__country-list {
        z-index: 1050 !important;
        color: #17362f !important;
        font-family: inherit;
        font-size: 14px;
        border-radius: 8px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.18);
    }
    .asset-register-page {
        min-height: 100vh;
        background: #f8f5ee;
    }

    .asset-register-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.45fr) minmax(680px, 1fr);
        min-height: 100vh;
    }

    /* Left panel */
    .asset-register-info {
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

    .asset-info-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 48px;
    }

    .asset-info-tab {
        padding: 14px 22px;
        background: #eee8dc;
        color: #173f38;
        font-size: 14px;
        font-weight: 600;
    }

    .asset-hero-title {
        max-width: 760px;
        margin: 0 0 34px;
        color: #103f35;
        font-family: Georgia, "Times New Roman", serif;
        font-size: 64px;
        font-weight: 500;
        line-height: 1.05;
    }

    .asset-hero-title span {
        color: #c9962e;
    }

    .asset-hero-copy {
        max-width: 760px;
        margin: 0 0 45px;
        color: #354e63;
        font-size: 19px;
        line-height: 1.75;
    }

    .asset-benefit-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .asset-benefit-card {
        padding: 22px;
        border: 1px solid #ded4c4;
        border-radius: 13px;
        background: rgba(255, 255, 255, .64);
    }

    .asset-benefit-icon {
        margin-bottom: 14px;
        color: #c89429;
        font-size: 24px;
    }

    .asset-benefit-card h4 {
        margin: 0 0 7px;
        color: #103f35;
        font-size: 16px;
        font-weight: 700;
    }

    .asset-benefit-card p {
        margin: 0;
        color: #65738a;
        font-size: 13px;
        line-height: 1.55;
    }

    /* Right form */
    .asset-register-form-side {
        padding: 38px 28px;
        background: #fbfaf7;
    }

    .asset-register-card {
        width: 100%;
        max-width: 760px;
        margin: 0 auto;
        padding: 34px 30px;
        border: 1px solid #ddd4c5;
        border-radius: 18px;
        background: #fffdfa;
        box-shadow: 0 18px 40px rgba(29, 52, 44, .08);
    }

      .asset-register-badge {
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

    .asset-register-heading {
        margin: 0 0 7px;
        color: #103f35;
        text-align: center;
        font-family: Georgia, "Times New Roman", serif;
        font-size: 44px;
        font-weight: 500;
    }

    .asset-register-subtitle {
        margin: 0 0 24px;
        color: #53657d;
        text-align: center;
        font-size: 15px;
        line-height: 1.5;
    }

    .asset-success {
        padding: 13px 15px;
        margin-bottom: 18px;
        border: 1px solid #b5dcc3;
        border-radius: 10px;
        background: #edf8f1;
        color: #17633a;
        font-size: 13px;
    }

    .asset-register-form {
        width: 100%;
        text-align: left !important;
    }

    .asset-register-section-title {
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

    .asset-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        width: 100%;
    }

    .asset-form-full {
        grid-column: 1 / -1;
    }

    .asset-register-form .form-group {
        min-width: 0;
        margin: 0;
        text-align: left !important;
    }

    .asset-register-form .form-label {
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

    .asset-register-form .input-wrap {
        position: relative;
        width: 100%;
        text-align: left;
    }

    .asset-register-form .input-icon {
        position: absolute;
        top: 50%;
        left: 16px;
        z-index: 2;
        transform: translateY(-50%);
        color: #17362f;
        font-size: 15px;
        pointer-events: none;
    }

    .asset-register-form .textarea-icon {
        top: 18px;
        transform: none;
    }

    .asset-register-form .form-control,
    .asset-register-form .form-select {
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

    .asset-register-form textarea.form-control {
        min-height: 105px;
        padding-top: 15px;
        resize: vertical;
    }

    .asset-register-form .form-control:focus,
    .asset-register-form .form-select:focus {
        border-color: #1b594d;
        outline: none;
        box-shadow: 0 0 0 3px rgba(27, 89, 77, .10);
    }

    .asset-register-form .form-control::placeholder {
        color: #999894;
    }

    .asset-register-form .text-danger {
        display: block;
        margin-top: 5px;
        font-size: 12px;
        text-align: left;
    }

    .asset-register-btn {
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

    .asset-register-btn:hover {
        background: #0b322b;
        color: #fff;
        transform: translateY(-1px);
    }

    .asset-register-note {
        margin: 16px 0 0;
        color: #74736f;
        text-align: center;
        font-size: 12px;
        line-height: 1.6;
    }

    @media (max-width: 1250px) {
        .asset-register-layout {
            grid-template-columns: 1fr;
        }

        .asset-register-info {
            padding: 45px 30px;
            border-right: 0;
        }

        .asset-hero-title {
            font-size: 52px;
        }

        .asset-register-form-side {
            padding: 35px 20px;
        }
    }

    @media (max-width: 767px) {
        .asset-register-info {
            padding: 30px 18px;
        }

        .asset-hero-title {
            font-size: 39px;
        }

        .asset-hero-copy {
            font-size: 16px;
        }

        .asset-benefit-grid {
            grid-template-columns: 1fr;
        }

        .asset-register-form-side {
            padding: 22px 12px;
        }

        .asset-register-card {
            padding: 27px 18px;
        }

        .asset-register-heading {
            font-size: 36px;
        }

        .asset-form-grid {
            grid-template-columns: 1fr;
        }

        .asset-form-full {
            grid-column: auto;
        }
    }
    
    .asset-password-input {
    padding-right: 48px !important;
}

.asset-password-toggle {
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

.asset-password-toggle:focus {
    outline: none;
}
</style>
@endpush

@section('content')

<section class="asset-register-page">

    <div class="asset-register-layout">

        <div class="asset-register-info">

            <div class="asset-info-tabs">

                <div class="asset-info-tab"></div>

                <div class="asset-info-tab"></div>

                <div class="asset-info-tab"></div>

            </div>

            <h1 class="asset-hero-title">
                Buy, sell and source
                <span>hospitality assets</span>
                smarter.
            </h1>

            <p class="asset-hero-copy">
                Register as an asset seller, buyer, dealer, consultant,
                hotel owner or operator and connect with suitable hospitality
                furniture, equipment and liquidation opportunities.
            </p>

            <div class="asset-benefit-grid">

                <div class="asset-benefit-card">

                    <div class="asset-benefit-icon">
                        <i class="fa-solid fa-box-open"></i>
                    </div>

                    <h4>List Assets</h4>

                    <p>
                        Submit hotel furniture, machinery, equipment and bulk lots.
                    </p>

                </div>

                <div class="asset-benefit-card">

                    <div class="asset-benefit-icon">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>

                    <h4>Find Assets</h4>

                    <p>
                        Share your purchase or sourcing requirement for hotel assets.
                    </p>

                </div>

                <div class="asset-benefit-card">

                    <div class="asset-benefit-icon">
                        <i class="fa-solid fa-handshake"></i>
                    </div>

                    <h4>Advisor Support</h4>

                    <p>
                        Get inspection, transport and transaction coordination.
                    </p>

                </div>

            </div>

        </div>

        <div class="asset-register-form-side">

            <div class="asset-register-card">

             <div class="asset-register-badge">
                   
                </div>

                <h2 class="asset-register-heading">
                    Register
                </h2>

                <p class="asset-register-subtitle">
                    Submit your hospitality asset sale or purchase requirement.
                </p>

                <form method="POST"
                      action="{{ route('frontend.asset.registration.store') }}"
                      class="asset-register-form"
                      novalidate>

                    @csrf

                    <div class="asset-register-section-title">
                        Contact Information
                    </div>

                    <div class="asset-form-grid">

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
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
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
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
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
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label class="form-label">
                                Mobile Number <span class="text-danger">*</span>
                            </label>

                            <div class="input-wrap mobile-input-wrap">

                                <input type="tel"
                                       name="mobile"
                                       id="assetMobileInput"
                                       value="{{ old('mobile') }}"
                                       class="form-control @error('mobile') is-invalid @enderror"
                                       placeholder="Mobile number">

                            </div>

                            <small class="text-danger"
                                   id="mobileValidationError"
                                   style="display:none; margin-top:5px; font-weight:600;"></small>

                            @error('mobile')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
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
               id="asset_password"
               class="form-control asset-password-input @error('password') is-invalid @enderror"
               placeholder="Enter password">

        <button type="button"
                class="asset-password-toggle"
                data-target="asset_password">

            <i class="fa-solid fa-eye"></i>

        </button>

    </div>

    @error('password')
        <span class="text-danger">
            {{ $message }}
        </span>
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
               id="asset_password_confirmation"
               class="form-control asset-password-input"
               placeholder="Confirm password">

        <button type="button"
                class="asset-password-toggle"
                data-target="asset_password_confirmation">

            <i class="fa-solid fa-eye"></i>

        </button>

    </div>

</div>

                    </div>

                    <div class="asset-register-section-title">
                        Registration Details
                    </div>

                    <div class="asset-form-grid">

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
                                        'asset_seller' => 'Asset Seller',
                                        'asset_buyer' => 'Asset Buyer',
                                        'asset_dealer' => 'Asset Dealer',
                                        'asset_consultant' => 'Asset Consultant',
                                        'hotel_owner' => 'Hotel Owner',
                                        'hotel_operator' => 'Hotel Operator',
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
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label class="form-label">
                                Asset Type
                            </label>

                            <div class="input-wrap">

                                <i class="fa-solid fa-box input-icon"></i>

                                <select name="asset_type_id"
                                        class="form-select @error('asset_type_id') is-invalid @enderror">

                                    <option value="">
                                        Select Asset Type
                                    </option>

                                    @foreach($assetTypes as $assetType)

                                        <option value="{{ $assetType->id }}"
                                            {{ old('asset_type_id') == $assetType->id
                                                ? 'selected'
                                                : '' }}>

                                            {{ $assetType->name }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                            @error('asset_type_id')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                    </div>

                    <div class="asset-register-section-title">
                        Asset Details
                    </div>

                    <div class="asset-form-grid">

                        <div class="form-group">

                            <label class="form-label">
                                Asset Category
                            </label>

                            <div class="input-wrap">

                                <i class="fa-solid fa-layer-group input-icon"></i>

                                <select name="asset_category_id"
                                        id="asset_category_id"
                                        class="form-select @error('asset_category_id') is-invalid @enderror">

                                    <option value="">
                                        Select Asset Category
                                    </option>

                                    @foreach($assetCategories as $category)

                                        <option value="{{ $category->id }}"
                                            {{ old('asset_category_id') == $category->id
                                                ? 'selected'
                                                : '' }}>

                                            {{ $category->name }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                            @error('asset_category_id')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label class="form-label">
                                Asset Subcategory
                            </label>

                            <div class="input-wrap">

                                <i class="fa-solid fa-list input-icon"></i>

                                <select name="asset_subcategory_id"
                                        id="asset_subcategory_id"
                                        class="form-select @error('asset_subcategory_id') is-invalid @enderror">

                                    <option value="">
                                        Select Asset Subcategory
                                    </option>

                                    @foreach($assetSubcategories as $subcategory)

                                        <option value="{{ $subcategory->id }}"
                                                data-category-id="{{ $subcategory->asset_category_id }}"
                                            {{ old('asset_subcategory_id') == $subcategory->id
                                                ? 'selected'
                                                : '' }}>

                                            {{ $subcategory->name }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                            @error('asset_subcategory_id')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label class="form-label">
                                Asset Name
                            </label>

                            <div class="input-wrap">

                                <i class="fa-solid fa-cube input-icon"></i>

                                <input type="text"
                                       name="asset_name"
                                       value="{{ old('asset_name') }}"
                                       class="form-control @error('asset_name') is-invalid @enderror"
                                       placeholder="Asset or requirement name">

                            </div>

                            @error('asset_name')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label class="form-label">
                                Quantity / Requirement
                            </label>

                            <div class="input-wrap">

                                <i class="fa-solid fa-boxes-stacked input-icon"></i>

                                <input type="text"
                                       name="quantity_requirement"
                                       value="{{ old('quantity_requirement') }}"
                                       class="form-control @error('quantity_requirement') is-invalid @enderror"
                                       placeholder="Example: 20 units">

                            </div>

                            @error('quantity_requirement')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                    </div>

                    <div class="asset-register-section-title">
                        Asset Location
                    </div>

                    <div class="asset-form-grid">

                        <div class="form-group">

                            <label class="form-label">
                                State
                            </label>

                            <div class="input-wrap">

                                <i class="fa-solid fa-map input-icon"></i>

                                <select name="state_id"
                                        id="asset_state_id"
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
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label class="form-label">
                                District
                            </label>

                            <div class="input-wrap">

                                <i class="fa-solid fa-location-dot input-icon"></i>

                                <select name="district_id"
                                        id="asset_district_id"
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
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <div class="form-group asset-form-full">

                            <label class="form-label">
                                City
                            </label>

                            <div class="input-wrap">

                                <i class="fa-solid fa-city input-icon"></i>

                                <input type="text"
                                       name="city"
                                       value="{{ old('city') }}"
                                       class="form-control @error('city') is-invalid @enderror"
                                       placeholder="Enter city">

                            </div>

                            @error('city')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                    </div>

                    <div class="asset-register-section-title">
                        Requirement
                    </div>

                    <div class="asset-form-grid">

                        <div class="form-group asset-form-full">

                            <label class="form-label">
                                Message
                            </label>

                            <div class="input-wrap">

                                <i class="fa-solid fa-message input-icon textarea-icon"></i>

                                <textarea name="message"
                                          class="form-control @error('message') is-invalid @enderror"
                                          placeholder="Share asset details or requirement...">{{ old('message') }}</textarea>

                            </div>

                            @error('message')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                    </div>

                    <button type="submit"
                            class="asset-register-btn">

                        Submit Registration
                        <i class="fa-solid fa-arrow-right ms-2"></i>

                    </button>

                    <p class="asset-register-note">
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
    /*
    |--------------------------------------------------------------------------
    | Category → Subcategory
    |--------------------------------------------------------------------------
    */

    const categorySelect =
        document.getElementById('asset_category_id');

    const subcategorySelect =
        document.getElementById('asset_subcategory_id');

    const subcategoryOptions = Array.from(
        subcategorySelect.querySelectorAll(
            'option[data-category-id]'
        )
    );

    function filterSubcategories() {
        const categoryId = categorySelect.value;
        const selectedValue = subcategorySelect.value;

        subcategoryOptions.forEach(function (option) {
            const matchesCategory =
                option.dataset.categoryId === categoryId;

            option.hidden = !matchesCategory;
            option.disabled = !matchesCategory;
        });

        const selectedOption =
            subcategorySelect.querySelector(
                'option[value="' + selectedValue + '"]'
            );

        if (
            selectedOption &&
            selectedOption.dataset.categoryId !== categoryId
        ) {
            subcategorySelect.value = '';
        }
    }

    categorySelect.addEventListener('change', function () {
        subcategorySelect.value = '';
        filterSubcategories();
    });

    filterSubcategories();

    /*
    |--------------------------------------------------------------------------
    | State → District
    |--------------------------------------------------------------------------
    */

    const stateSelect =
        document.getElementById('asset_state_id');

    const districtSelect =
        document.getElementById('asset_district_id');

    const districtRoute = @json(
        route('frontend.asset.registration.districts', [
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
                districtRoute.replace(
                    '__STATE_ID__',
                    stateId
                ),
                {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }
            );

            if (!response.ok) {
                throw new Error(
                    'Unable to load districts.'
                );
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

/*
|--------------------------------------------------------------------------
| Password show / hide
|--------------------------------------------------------------------------
*/

document.querySelectorAll('.asset-password-toggle')
    .forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(
                this.dataset.target
            );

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
    const mobileInput = document.getElementById('assetMobileInput');
    const mobileErr = document.getElementById('mobileValidationError');
    const form = document.querySelector('.asset-register-form');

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
    document.querySelectorAll('.asset-register-form input, .asset-register-form select, .asset-register-form textarea').forEach(function(element) {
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