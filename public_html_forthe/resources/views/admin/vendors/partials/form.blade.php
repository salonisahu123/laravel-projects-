@php
    $isEdit = isset($vendor);

    $vendorDocument = $isEdit
        ? $vendor->vendorDocument
        : null;

    $vendorReview = $isEdit
        ? $vendor->vendorReview
        : null;

    $formAction = $isEdit
        ? route('vendors.update', $vendor)
        : route('vendors.store');

    $hasExcelFile = !empty($vendorDocument?->excel_form_file);
    $hasPortfolioFile = !empty($vendorDocument?->portfolio_pdf_file);

    $hasReferences =
        !empty($vendorDocument?->reference_one)
        && !empty($vendorDocument?->reference_two)
        && !empty($vendorDocument?->reference_three);

    $hasEthics = (bool) ($vendorReview?->ethics_declaration ?? false);
@endphp

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.css">

<style>
    .vendor-password-wrap {
        position: relative;
        width: 100%;
    }

    .vendor-password-input {
        width: 100%;
        padding-right: 46px !important;
    }

    .vendor-password-toggle {
        position: absolute;
        top: 50%;
        right: 14px;
        z-index: 2;
        transform: translateY(-50%);
        padding: 4px;
        border: 0;
        background: transparent;
        color: #bd8c29;
        cursor: pointer;
    }

    .vendor-password-toggle:focus {
        outline: none;
    }

    .vendor-existing-file {
        display: block;
        margin-top: 7px;
        font-size: 12px;
    }

    .vendor-existing-file a {
        color: #0c513f;
        font-weight: 600;
        text-decoration: none;
    }

    .vendor-existing-file a:hover {
        text-decoration: underline;
    }
</style>

<section class="submit-profile-section">
    <div class="submit-wrap">

        <h2>
            {{ $isEdit ? 'Update Vendor Profile' : 'Create Vendor Profile' }}
        </h2>

        <p class="submit-desc">
            Complete the profile, documents and review details.
        </p>

        <div class="profile-form-box">

            <div class="step-lines">
                <div class="step-line active" data-step="0">
                    1. Profile
                </div>

                <div class="step-line" data-step="1">
                    2. Documents
                </div>

                <div class="step-line" data-step="2">
                    3. Review
                </div>
            </div>

            <form id="vendorProfileForm"
                  action="{{ $formAction }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                @if($isEdit)
                    @method('PUT')
                @endif

                <div id="formSuccessMsg"
                     class="form-success-msg"
                     style="display:none;">
                </div>

                <!--<div id="formErrorMsg"-->
                <!--     class="form-error-msg"-->
                <!--     style="display:none;">-->
                <!--</div>-->

                {{-- STEP 1: PROFILE --}}
                <div class="form-step active">
                    <div class="form-grid">

                        <div class="form-group">
                            <label>
                                Category Applied For *
                            </label>

                            <select name="category_id"
                                    class="@error('category_id') is-invalid @enderror">

                                <option value="">Select...</option>

                                @foreach($vendorCategories as $category)
                                    <option value="{{ $category->id }}"
                                        {{
                                            old(
                                                'category_id',
                                                $vendor->category_id ?? ''
                                            ) == $category->id
                                                ? 'selected'
                                                : ''
                                        }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>

                            <small class="text-danger error-category_id">
                                @error('category_id')
                                    {{ $message }}
                                @enderror
                            </small>
                        </div>

                        <div class="form-group">
                            <label>
                                Company / Firm Name *
                            </label>

                            <input type="text"
                                   name="company_name"
                                   value="{{ old(
                                       'company_name',
                                       $vendor->company_name ?? ''
                                   ) }}"
                                   class="@error('company_name') is-invalid @enderror">

                            <small class="text-danger error-company_name">
                                @error('company_name')
                                    {{ $message }}
                                @enderror
                            </small>
                        </div>

                        <div class="form-group">
                            <label>
                                Contact Person Name *
                            </label>

                            <input type="text"
                                   name="contact_person"
                                   value="{{ old('contact_person', $vendor->contact_person ?? '') }}"
                                   placeholder="Enter contact person name"
                                   class="@error('contact_person') is-invalid @enderror">

                            <small class="text-danger error-contact_person">
                                @error('contact_person')
                                    {{ $message }}
                                @enderror
                            </small>
                        </div>

                        <div class="form-group">
                            <label>
                                Email Address *
                            </label>

                            <input type="email"
                                   name="email"
                                   value="{{ old(
                                       'email',
                                       $vendor->user?->email ?? ''
                                   ) }}"
                                   placeholder="Enter email address"
                                   class="@error('email') is-invalid @enderror">

                            <small class="text-danger error-email">
                                @error('email')
                                    {{ $message }}
                                @enderror
                            </small>
                        </div>

                        <div class="form-group">
                            <label>
                                Mobile Number *
                            </label>
                            
                            <input type="tel"
                                   id="vendorMobileInput"
                                   class="@error('mobile_number') is-invalid @enderror"
                                   value="{{ old('mobile_number', $vendor->mobile_number ?? '') }}"
                                   placeholder="Enter mobile number">
                                   
                            <input type="hidden" name="country_code" id="vendorCountryCode" value="{{ old('country_code', $vendor->country_code ?? '+91') }}">
                            <input type="hidden" name="mobile_number" id="vendorMobileHidden" value="{{ old('mobile_number', $vendor->mobile_number ?? '') }}">

                            <small class="text-danger error-mobile_number error-country_code">
                                @error('mobile_number') {{ $message }} <br> @enderror
                                @error('country_code') {{ $message }} @enderror
                            </small>
                        </div>

                        <div class="form-group">
                            <label>
                                Password
                                @if(!$isEdit)
                                    *
                                @else
                                    <small>
                                        (Leave blank to keep current password)
                                    </small>
                                @endif
                            </label>

                            <div class="vendor-password-wrap">
                                <input type="password"
                                       name="password"
                                       id="vendor_password"
                                       placeholder="{{ $isEdit
                                           ? 'Enter only to change password'
                                           : 'Enter password' }}"
                                       class="vendor-password-input @error('password') is-invalid @enderror"
                                       {{ $isEdit ? '' : 'required' }}>

                                <button type="button"
                                        class="vendor-password-toggle"
                                        data-target="vendor_password">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>

                            <small class="text-danger error-password">
                                @error('password')
                                    {{ $message }}
                                @enderror
                            </small>
                        </div>

                        <div class="form-group">
                            <label>
                                Confirm Password
                                @if(!$isEdit)
                                    *
                                @endif
                            </label>

                            <div class="vendor-password-wrap">
                                <input type="password"
                                       name="password_confirmation"
                                       id="vendor_password_confirmation"
                                       placeholder="Confirm password"
                                       class="vendor-password-input"
                                       {{ $isEdit ? '' : 'required' }}>

                                <button type="button"
                                        class="vendor-password-toggle"
                                        data-target="vendor_password_confirmation">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>

                            <small class="text-danger error-password_confirmation">
                            </small>
                        </div>

                        <div class="form-group">
                            <label>
                                Base State *
                            </label>

                            <select name="state_id" id="state_id"
                                    class="@error('state_id') is-invalid @enderror">

                                <option value="">Select...</option>

                                @foreach($states as $state)
                                    <option value="{{ $state->id }}"
                                        {{
                                            old(
                                                'state_id',
                                                $vendor->state_id ?? ''
                                            ) == $state->id
                                                ? 'selected'
                                                : ''
                                        }}>
                                        {{ $state->name }}
                                    </option>
                                @endforeach
                            </select>

                            <small class="text-danger error-state_id">
                                @error('state_id')
                                    {{ $message }}
                                @enderror
                            </small>
                        </div>

                        <div class="form-group">
                            <label>
                                Base District *
                            </label>

                            <select name="district_id" id="district_id"
                                    class="@error('district_id') is-invalid @enderror">
                                <option value="">Select district...</option>
                                @if(isset($districts))
                                    @foreach($districts as $district)
                                        <option value="{{ $district->id }}" {{ old('district_id', $vendor->district_id ?? '') == $district->id ? 'selected' : '' }}>
                                            {{ $district->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>

                            <small class="text-danger error-district_id">
                                @error('district_id')
                                    {{ $message }}
                                @enderror
                            </small>
                        </div>

                        <div class="form-group">
                            <label>
                                City
                            </label>

                            <input type="text"
                                   name="city"
                                   value="{{ old('city', $vendor->city ?? '') }}"
                                   placeholder="Enter city"
                                   class="@error('city') is-invalid @enderror">

                            <small class="text-danger error-city">
                                @error('city')
                                    {{ $message }}
                                @enderror
                            </small>
                        </div>

                        <div class="form-group">
                            <label>
                                Service Geography *
                            </label>

                            <select name="service_geography_id"
                                    class="@error('service_geography_id') is-invalid @enderror">

                                <option value="">Select...</option>

                                @foreach($serviceGeographies as $geography)
                                    <option value="{{ $geography->id }}"
                                        {{
                                            old(
                                                'service_geography_id',
                                                $vendor->service_geography_id ?? ''
                                            ) == $geography->id
                                                ? 'selected'
                                                : ''
                                        }}>
                                        {{ $geography->name }}
                                    </option>
                                @endforeach
                            </select>

                            <small class="text-danger error-service_geography_id">
                                @error('service_geography_id')
                                    {{ $message }}
                                @enderror
                            </small>
                        </div>

                        <div class="form-group">
                            <label>
                                Hospitality Experience *
                            </label>

                            <select name="hospitality_experience_id"
                                    class="@error('hospitality_experience_id') is-invalid @enderror">

                                <option value="">Select...</option>

                                @foreach($hospitalityExperiences as $experience)
                                    <option value="{{ $experience->id }}"
                                        {{
                                            old(
                                                'hospitality_experience_id',
                                                $vendor->hospitality_experience_id ?? ''
                                            ) == $experience->id
                                                ? 'selected'
                                                : ''
                                        }}>
                                        {{ $experience->name }}
                                    </option>
                                @endforeach
                            </select>

                            <small class="text-danger error-hospitality_experience_id">
                                @error('hospitality_experience_id')
                                    {{ $message }}
                                @enderror
                            </small>
                        </div>

                        <div class="form-group">
                            <label>
                                Hotel Category Worked On
                            </label>

                            <select name="hotel_category_id"
                                    class="@error('hotel_category_id') is-invalid @enderror">

                                <option value="">Select...</option>

                                @foreach($hotelCategories as $hotelCategory)
                                    <option value="{{ $hotelCategory->id }}"
                                        {{
                                            old(
                                                'hotel_category_id',
                                                $vendor->hotel_category_id ?? ''
                                            ) == $hotelCategory->id
                                                ? 'selected'
                                                : ''
                                        }}>
                                        {{ $hotelCategory->name }}
                                    </option>
                                @endforeach
                            </select>

                            <small class="text-danger error-hotel_category_id">
                                @error('hotel_category_id')
                                    {{ $message }}
                                @enderror
                            </small>
                        </div>

                        <div class="form-group">
                            <label>
                                Typical Project Size
                            </label>

                            <select name="project_size_id"
                                    class="@error('project_size_id') is-invalid @enderror">

                                <option value="">Select...</option>

                                @foreach($projectSizes as $projectSize)
                                    <option value="{{ $projectSize->id }}"
                                        {{
                                            old(
                                                'project_size_id',
                                                $vendor->project_size_id ?? ''
                                            ) == $projectSize->id
                                                ? 'selected'
                                                : ''
                                        }}>
                                        {{ $projectSize->name }}
                                    </option>
                                @endforeach
                            </select>

                            <small class="text-danger error-project_size_id">
                                @error('project_size_id')
                                    {{ $message }}
                                @enderror
                            </small>
                        </div>

                        <div class="form-group">
                            <label>
                                Luxury Level
                            </label>

                            <select name="luxury_level_id"
                                    class="@error('luxury_level_id') is-invalid @enderror">

                                <option value="">Select...</option>

                                @foreach($luxuryLevels as $luxuryLevel)
                                    <option value="{{ $luxuryLevel->id }}"
                                        {{
                                            old(
                                                'luxury_level_id',
                                                $vendor->luxury_level_id ?? ''
                                            ) == $luxuryLevel->id
                                                ? 'selected'
                                                : ''
                                        }}>
                                        {{ $luxuryLevel->name }}
                                    </option>
                                @endforeach
                            </select>

                            <small class="text-danger error-luxury_level_id">
                                @error('luxury_level_id')
                                    {{ $message }}
                                @enderror
                            </small>
                        </div>

                        <div class="form-group" style="grid-column: 1 / -1;">
                            <label>
                                PROFILE IMAGE
                            </label>

                            <div class="d-flex flex-column gap-3">
                                <div class="vendor-profile-img-wrap w-100">
                                    <i class="fa fa-camera vendor-profile-img-icon"></i>
                                    <input type="file"
                                           name="profile_image"
                                           id="profile_image"
                                           accept="image/png, image/jpeg, image/jpg"
                                           class="vendor-profile-img-input @error('profile_image') is-invalid @enderror"
                                           onchange="previewVendorProfileImage(event)">
                                </div>
                                @php
                                    $hasUserImgPreview = $isEdit && !empty($vendor->user->profile_image) && file_exists(public_path($vendor->user->profile_image));
                                @endphp
                                <div id="profile_image_preview_container" style="{{ !$hasUserImgPreview ? 'display: none;' : '' }}">
                                    <img id="profile_image_preview" src="{{ $hasUserImgPreview ? asset($vendor->user->profile_image) : '#' }}" alt="Profile Image" class="vendor-profile-img-preview">
                                </div>
                            </div>

                            <small class="text-danger error-profile_image">
                                @error('profile_image')
                                    {{ $message }}
                                @enderror
                            </small>
                        </div>

                    </div>
                </div>

                {{-- STEP 2: DOCUMENTS --}}
                <div class="form-step">
                    <div class="form-grid document-grid">

                        <div class="form-group">
                            <label>
                                Completed Excel Form
                                @if(!$hasExcelFile)
                                    *
                                @endif
                            </label>

                            <label class="upload-box">
                                <input type="file"
                                       name="excel_form_file"
                                       accept=".xlsx,.xls,.csv"
                                       class="@error('excel_form_file') is-invalid @enderror">

                                <span>↑ Click to upload</span>
                            </label>

                            @if($hasExcelFile)
                                <small class="vendor-existing-file">
                                    Current:
                                    <a href="{{ asset($vendorDocument->excel_form_file) }}"
                                       target="_blank">
                                        View Excel File
                                    </a>
                                </small>
                            @endif

                            <small class="text-danger error-excel_form_file">
                                @error('excel_form_file')
                                    {{ $message }}
                                @enderror
                            </small>
                        </div>

                        <div class="form-group">
                            <label>
                                Portfolio PDF
                                @if(!$hasPortfolioFile)
                                    *
                                @endif
                            </label>

                            <label class="upload-box">
                                <input type="file"
                                       name="portfolio_pdf_file"
                                       accept=".pdf"
                                       class="@error('portfolio_pdf_file') is-invalid @enderror">

                                <span>↑ Click to upload</span>
                            </label>

                            @if($hasPortfolioFile)
                                <small class="vendor-existing-file">
                                    Current:
                                    <a href="{{ asset($vendorDocument->portfolio_pdf_file) }}"
                                       target="_blank">
                                        View Portfolio PDF
                                    </a>
                                </small>
                            @endif

                            <small class="text-danger error-portfolio_pdf_file">
                                @error('portfolio_pdf_file')
                                    {{ $message }}
                                @enderror
                            </small>
                        </div>

                        <div class="form-group">
                            <label>
                                Website
                            </label>

                            <input type="url"
                                   name="website_url"
                                   value="{{ old(
                                       'website_url',
                                       $vendorDocument?->website_url ?? ''
                                   ) }}"
                                   placeholder="https://"
                                   class="@error('website_url') is-invalid @enderror">

                            <small class="text-danger error-website_url">
                                @error('website_url')
                                    {{ $message }}
                                @enderror
                            </small>
                        </div>

                        <div class="form-group">
                            <label>
                                LinkedIn
                            </label>

                            <input type="url"
                                   name="linkedin_url"
                                   value="{{ old(
                                       'linkedin_url',
                                       $vendorDocument?->linkedin_url ?? ''
                                   ) }}"
                                   placeholder="https://linkedin.com/..."
                                   class="@error('linkedin_url') is-invalid @enderror">

                            <small class="text-danger error-linkedin_url">
                                @error('linkedin_url')
                                    {{ $message }}
                                @enderror
                            </small>
                        </div>

                        <div class="form-group full-field">
                            <label>
                                Three Client References *
                            </label>

                            <input type="text"
                                   name="reference_one"
                                   value="{{ old(
                                       'reference_one',
                                       $vendorDocument?->reference_one ?? ''
                                   ) }}"
                                   placeholder="Reference 1 — name · project · phone/email"
                                   class="@error('reference_one') is-invalid @enderror">

                            <small class="text-danger error-reference_one">
                                @error('reference_one')
                                    {{ $message }}
                                @enderror
                            </small>

                            <input type="text"
                                   name="reference_two"
                                   value="{{ old(
                                       'reference_two',
                                       $vendorDocument?->reference_two ?? ''
                                   ) }}"
                                   placeholder="Reference 2 — name · project · phone/email"
                                   class="@error('reference_two') is-invalid @enderror">

                            <small class="text-danger error-reference_two">
                                @error('reference_two')
                                    {{ $message }}
                                @enderror
                            </small>

                            <input type="text"
                                   name="reference_three"
                                   value="{{ old(
                                       'reference_three',
                                       $vendorDocument?->reference_three ?? ''
                                   ) }}"
                                   placeholder="Reference 3 — name · project · phone/email"
                                   class="@error('reference_three') is-invalid @enderror">

                            <small class="text-danger error-reference_three">
                                @error('reference_three')
                                    {{ $message }}
                                @enderror
                            </small>
                        </div>

                    </div>
                </div>

                {{-- STEP 3: REVIEW --}}
                <div class="form-step">
                    <div class="review-step">

                        <h4>
                            Submission Checklist
                        </h4>

                        <div class="checklist-box">
                            <div class="check-row">
                                <span>Category selected</span>
                                <b id="checkCategory">Missing</b>
                            </div>

                            <div class="check-row">
                                <span>Excel form attached</span>
                                <b id="checkExcel">Missing</b>
                            </div>

                            <div class="check-row">
                                <span>Portfolio PDF attached</span>
                                <b id="checkPortfolio">Missing</b>
                            </div>

                            <div class="check-row">
                                <span>3 references added</span>
                                <b id="checkReferences">Missing</b>
                            </div>

                            <div class="check-row">
                                <span>Ethics declaration</span>
                                <b id="checkEthics">Missing</b>
                            </div>
                        </div>

                        <label class="confirm-box">
                            <input type="checkbox"
                                   name="ethics_declaration"
                                   value="1"
                                   class="@error('ethics_declaration') is-invalid @enderror"
                                   {{
                                       old(
                                           'ethics_declaration',
                                           $hasEthics
                                       )
                                           ? 'checked'
                                           : ''
                                   }}>

                            <span>
                                I confirm the information is true, projects are genuine,
                                references may be verified, and no false claims have been made.
                            </span>
                        </label>

                        <small class="text-danger error-ethics_declaration">
                            @error('ethics_declaration')
                                {{ $message }}
                            @enderror
                        </small>

                        <p class="complete-note">
                            Review the information before saving.
                        </p>

                    </div>
                </div>

                <div class="form-actions">
                    <button type="button"
                            class="prev-btn"
                            id="prevBtn">
                        BACK
                    </button>

                    <button type="button"
                            class="next-btn"
                            id="nextBtn">
                        CONTINUE →
                    </button>

                    <button type="submit"
                            class="submit-btn"
                            id="submitBtn">
                        {{ $isEdit ? 'UPDATE VENDOR' : 'CREATE VENDOR' }}
                    </button>
                </div>

            </form>
        </div>
    </div>
</section>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('vendorProfileForm');

    if (!form) {
        return;
    }

    const steps = form.querySelectorAll('.form-step');
    const stepLines = document.querySelectorAll('.step-line');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const submitBtn = document.getElementById('submitBtn');
    const errorBox = document.getElementById('formErrorMsg');

    const isEdit = @json($isEdit);
    const existingExcel = @json($hasExcelFile);
    const existingPortfolio = @json($hasPortfolioFile);

    let currentStep = 0;

    function clearClientErrors() {
        form.querySelectorAll('.text-danger').forEach(function (element) {
            if (!element.dataset.serverError) {
                element.innerHTML = '';
            }
        });

        form.querySelectorAll('.is-invalid').forEach(function (element) {
            element.classList.remove('is-invalid');
        });
        
        const mobileInputEl = document.getElementById('vendorMobileInput');
        if (mobileInputEl) {
            mobileInputEl.classList.remove('is-invalid');
        }

        if (errorBox) {
            errorBox.style.display = 'none';
            errorBox.innerHTML = '';
        }
    }

    function showError(fieldName, message) {
        const input = form.querySelector(
            '[name="' + fieldName + '"]'
        );

        const errorElement = form.querySelector(
            '.error-' + fieldName
        );

        if (input) {
            input.classList.add('is-invalid');
        }

        if (errorElement) {
            errorElement.innerHTML = message;
        }
    }

    function showMainError(message) {
        if (typeof toastr !== 'undefined') {
            toastr.error(message, 'Error', {
                closeButton: true,
                progressBar: true,
                timeOut: 3500,
                positionClass: 'toast-top-right'
            });

            return;
        }

        if (errorBox) {
            errorBox.innerHTML = message;
            errorBox.style.display = 'block';
        }
    }

    function showStep(stepIndex) {
        steps.forEach(function (step, index) {
            step.classList.toggle(
                'active',
                index === stepIndex
            );
        });

        stepLines.forEach(function (line, index) {
            line.classList.toggle(
                'active',
                index <= stepIndex
            );
        });

        prevBtn.style.display =
            stepIndex === 0
                ? 'none'
                : 'inline-block';

        nextBtn.style.display =
            stepIndex === steps.length - 1
                ? 'none'
                : 'inline-block';

        submitBtn.style.display =
            stepIndex === steps.length - 1
                ? 'inline-block'
                : 'none';

        if (stepIndex === 2) {
            updateReviewChecklist();
        }
    }

    function validateProfileStep() {
        clearClientErrors();

        let isValid = true;

        const category = form.querySelector(
            '[name="category_id"]'
        );

        const company = form.querySelector(
            '[name="company_name"]'
        );

        const contactPerson = form.querySelector(
            '[name="contact_person"]'
        );

        const email = form.querySelector(
            '[name="email"]'
        );

        const password = form.querySelector(
            '[name="password"]'
        );

        const passwordConfirmation = form.querySelector(
            '[name="password_confirmation"]'
        );

        const state = form.querySelector(
            '[name="state_id"]'
        );

        const district = form.querySelector(
            '[name="district_id"]'
        );

        const serviceGeography = form.querySelector(
            '[name="service_geography_id"]'
        );

        const hospitalityExperience = form.querySelector(
            '[name="hospitality_experience_id"]'
        );

        if (!category.value) {
            showError(
                'category_id',
                'Please select category.'
            );

            isValid = false;
        }

        if (!company.value.trim()) {
            showError(
                'company_name',
                'Please enter company / firm name.'
            );

            isValid = false;
        }

        if (!contactPerson.value.trim()) {
            showError(
                'contact_person',
                'Please enter contact person name.'
            );

            isValid = false;
        }

        const mobileInputEl = document.getElementById('vendorMobileInput');
        if (mobileInputEl) {
            if (!mobileInputEl.value.trim()) {
                mobileInputEl.classList.add('is-invalid');
                const errorElement = form.querySelector('.error-mobile_number');
                if (errorElement) {
                    errorElement.innerHTML = 'Please enter mobile number.';
                }
                isValid = false;
            } else {
                const itiInstance = window.intlTelInputGlobals.getInstance(mobileInputEl);
                if (itiInstance && !itiInstance.isValidNumber()) {
                    mobileInputEl.classList.add('is-invalid');
                    const errorElement = form.querySelector('.error-mobile_number');
                    if (errorElement) {
                        errorElement.innerHTML = 'Please enter a valid mobile number for the selected country.';
                    }
                    isValid = false;
                }
            }
        }

        if (!email.value.trim()) {
            showError(
                'email',
                'Please enter email address.'
            );

            isValid = false;
        }

        if (!isEdit && !password.value) {
            showError(
                'password',
                'Please enter password.'
            );

            isValid = false;
        }

        if (password.value && password.value.length < 8) {
            showError(
                'password',
                'Password must be at least 8 characters.'
            );

            isValid = false;
        }

        if (password.value !== passwordConfirmation.value) {
            showError(
                'password_confirmation',
                'Password confirmation does not match.'
            );

            isValid = false;
        }

        if (!state.value) {
            showError(
                'state_id',
                'Please select base state.'
            );

            isValid = false;
        }

        if (!district.value) {
            showError(
                'district_id',
                'Please select base district.'
            );

            isValid = false;
        }

        if (!serviceGeography.value) {
            showError(
                'service_geography_id',
                'Please select service geography.'
            );

            isValid = false;
        }

        if (!hospitalityExperience.value) {
            showError(
                'hospitality_experience_id',
                'Please select hospitality experience.'
            );

            isValid = false;
        }

        return isValid;
    }

    function validateDocumentsStep() {
        clearClientErrors();

        let isValid = true;

        const excel = form.querySelector(
            '[name="excel_form_file"]'
        );

        const portfolio = form.querySelector(
            '[name="portfolio_pdf_file"]'
        );

        const referenceOne = form.querySelector(
            '[name="reference_one"]'
        );

        const referenceTwo = form.querySelector(
            '[name="reference_two"]'
        );

        const referenceThree = form.querySelector(
            '[name="reference_three"]'
        );

        if (!existingExcel && !excel.files.length) {
            showError(
                'excel_form_file',
                'Please upload completed Excel form.'
            );

            isValid = false;
        }

        if (!existingPortfolio && !portfolio.files.length) {
            showError(
                'portfolio_pdf_file',
                'Please upload portfolio PDF.'
            );

            isValid = false;
        }

        if (!referenceOne.value.trim()) {
            showError(
                'reference_one',
                'Please enter reference 1.'
            );

            isValid = false;
        }

        if (!referenceTwo.value.trim()) {
            showError(
                'reference_two',
                'Please enter reference 2.'
            );

            isValid = false;
        }

        if (!referenceThree.value.trim()) {
            showError(
                'reference_three',
                'Please enter reference 3.'
            );

            isValid = false;
        }

        return isValid;
    }

    function validateReviewStep() {
        clearClientErrors();

        const ethics = form.querySelector(
            '[name="ethics_declaration"]'
        );

        if (!ethics.checked) {
            showError(
                'ethics_declaration',
                'Please accept the ethics declaration.'
            );

            return false;
        }

        return true;
    }

    function setChecklistStatus(elementId, completed) {
        const element = document.getElementById(elementId);

        if (!element) {
            return;
        }

        element.innerHTML =
            completed
                ? 'Complete'
                : 'Missing';

        element.classList.toggle(
            'completed',
            completed
        );

        element.classList.toggle(
            'missing',
            !completed
        );
    }

    function updateReviewChecklist() {
        const categorySelected =
            form.querySelector('[name="category_id"]').value !== '';

        const excelAttached =
            existingExcel
            || form.querySelector(
                '[name="excel_form_file"]'
            ).files.length > 0;

        const portfolioAttached =
            existingPortfolio
            || form.querySelector(
                '[name="portfolio_pdf_file"]'
            ).files.length > 0;

        const referencesAdded =
            form.querySelector(
                '[name="reference_one"]'
            ).value.trim() !== ''
            && form.querySelector(
                '[name="reference_two"]'
            ).value.trim() !== ''
            && form.querySelector(
                '[name="reference_three"]'
            ).value.trim() !== '';

        const ethicsAccepted =
            form.querySelector(
                '[name="ethics_declaration"]'
            ).checked;

        setChecklistStatus(
            'checkCategory',
            categorySelected
        );

        setChecklistStatus(
            'checkExcel',
            excelAttached
        );

        setChecklistStatus(
            'checkPortfolio',
            portfolioAttached
        );

        setChecklistStatus(
            'checkReferences',
            referencesAdded
        );

        setChecklistStatus(
            'checkEthics',
            ethicsAccepted
        );
    }

    nextBtn.addEventListener('click', function () {
        let valid = false;

        if (currentStep === 0) {
            valid = validateProfileStep();
        }

        if (currentStep === 1) {
            valid = validateDocumentsStep();
        }

        if (!valid) {
            return;
        }

        if (currentStep < steps.length - 1) {
            currentStep++;

            showStep(currentStep);

            window.scrollTo({
                top: form.offsetTop - 120,
                behavior: 'smooth'
            });
        }
    });

    prevBtn.addEventListener('click', function () {
        if (currentStep > 0) {
            currentStep--;
            showStep(currentStep);
        }
    });

    stepLines.forEach(function (line, index) {
        line.style.cursor = 'pointer';
        line.addEventListener('click', function () {
            currentStep = index;
            showStep(currentStep);
        });
    });

    form.addEventListener('submit', function (event) {
        if (currentStep !== 2) {
            event.preventDefault();
            return;
        }

        if (!validateReviewStep()) {
            event.preventDefault();
            return;
        }

        setTimeout(function () {
            submitBtn.disabled = true;
            submitBtn.innerHTML = isEdit
                ? 'UPDATING...'
                : 'CREATING...';
        }, 10);
    });

    form.addEventListener('change', function () {
        updateReviewChecklist();
    });

    form.addEventListener('keyup', function () {
        updateReviewChecklist();
    });

    document.querySelectorAll('.vendor-password-toggle')
        .forEach(function (button) {
            button.addEventListener('click', function () {
                const input = document.getElementById(
                    this.dataset.target
                );

                const icon = this.querySelector('i');

                if (!input) {
                    return;
                }

                if (input.type === 'password') {
                    input.type = 'text';

                    if (icon) {
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    }
                } else {
                    input.type = 'password';

                    if (icon) {
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                }
            });
        });

    showStep(0);
});

document.addEventListener('DOMContentLoaded', function() {
    const stateSelect = document.getElementById('state_id');
    const districtSelect = document.getElementById('district_id');

    if (stateSelect && districtSelect) {
        stateSelect.addEventListener('change', function() {
            const stateId = this.value;
            
            districtSelect.innerHTML = '<option value="">Loading...</option>';
            
            if (!stateId) {
                districtSelect.innerHTML = '<option value="">Select district...</option>';
                return;
            }

            fetch(`/property-registration/districts/${stateId}`)
                .then(response => response.json())
                .then(data => {
                    let options = '<option value="">Select district...</option>';
                    if (data.status === true && data.districts) {
                        data.districts.forEach(district => {
                            options += `<option value="${district.id}">${district.name}</option>`;
                        });
                    }
                    districtSelect.innerHTML = options;
                })
                .catch(error => {
                    console.error('Error fetching districts:', error);
                    districtSelect.innerHTML = '<option value="">Select district...</option>';
                });
        });
    }

    // intl-tel-input setup
    const mobileInput = document.getElementById('vendorMobileInput');
    const countryCodeHidden = document.getElementById('vendorCountryCode');
    const mobileHidden = document.getElementById('vendorMobileHidden');

    if (mobileInput) {
        const iti = window.intlTelInput(mobileInput, {
            initialCountry: "in",
            separateDialCode: true,
            preferredCountries: ["in", "us", "ae", "gb", "ca", "au"],
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"
        });

        // Set initial country based on old value if available
        const currentCode = countryCodeHidden.value;
        if (currentCode) {
            const countryData = window.intlTelInputGlobals.getCountryData();
            const matchedCountry = countryData.find(c => '+' + c.dialCode === currentCode);
            if (matchedCountry) {
                iti.setCountry(matchedCountry.iso2);
            }
        }

        form.addEventListener('submit', function () {
            if (iti && window.intlTelInputUtils) {
                const dialCode = '+' + iti.getSelectedCountryData().dialCode;
                let number = mobileInput.value.replace(/[^0-9]/g, '');
                
                countryCodeHidden.value = dialCode;
                mobileHidden.value = number;
            }
        });
    }

});

// Profile Image Preview
window.previewVendorProfileImage = function(event) {
    var reader = new FileReader();
    reader.onload = function(){
        var output = document.getElementById('profile_image_preview');
        if (output) {
            output.src = reader.result;
            document.getElementById('profile_image_preview_container').style.display = 'block';
        }
    };
    if(event.target.files[0]) {
        reader.readAsDataURL(event.target.files[0]);
    }
};
</script>
@endpush