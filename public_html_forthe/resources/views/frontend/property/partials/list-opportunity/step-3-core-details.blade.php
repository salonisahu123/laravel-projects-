<div class="listing-step-three"
     id="listingStepThree"
     style="{{ $errors->hasAny([
            'state_id',
            'district_id',
            'city',
            'deal_model',
            'keys_or_land_area',
            'property_theme_id',
            'indicative_deal_band',
            'confidentiality_level',
            'public_teaser'
        ]) ? 'display:block;' : 'display:none;' }}">

    <div class="core-wrapper">

        <!-- Header -->
        <div class="core-header">

            <h2>Core details</h2>

            <p>
                Just the essentials to create a safe teaser —
                full details next. Listing as

                <strong id="listingTypeName">
                    {{ old('property_title', 'Hospitality Opportunity') }}
                </strong>.
            </p>

        </div>

        <div class="core-grid">
            
            <!-- Property Title -->
<div class="core-field">

    <label for="property_title">
        Property Title
    </label>

    <input type="text"
           name="property_title"
           id="property_title"
           value="{{ old('property_title') }}"
           placeholder="Enter Property Title"
           maxlength="200">

    @error('property_title')
        <small class="text-danger">
            {{ $message }}
        </small>
    @enderror

    <small class="text-danger step-validation-error"></small>

</div>

<!-- Property Image -->
<div class="core-field optional">

    <label for="image">
        Property Image
        <small>(optional)</small>
    </label>

    <input type="file"
           name="image"
           id="image"
           accept=".jpg,.jpeg,.png,.webp">

    @php
        $propertyImgSrc = !empty($propertyListing?->image) ? asset(ltrim($propertyListing->image, '/')) : '';
    @endphp

    <div class="image-preview-wrapper mt-2" id="imagePreviewWrapper" style="{{ !empty($propertyImgSrc) ? '' : 'display:none;' }}">
        <label class="d-block text-muted small mb-1" style="font-size: 11px; font-weight: 600; color: #666;">Image Preview:</label>
        <img id="imagePreviewImg"
             src="{{ $propertyImgSrc }}"
             alt="Property Image Preview"
             style="max-width: 140px; max-height: 110px; object-fit: cover; border-radius: 10px; border: 2px solid #17362f; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
    </div>

    @error('image')
        <small class="text-danger">
            {{ $message }}
        </small>
    @enderror

</div>

            <!-- State -->
            <div class="core-field">

    <label for="state_id">
        State
    </label>

    <select name="state_id"
            id="state_id"
            class="{{ $propertyRegistration?->state_id ? 'locked-field' : '' }}"
            {{ $propertyRegistration?->state_id ? 'data-locked=true' : '' }}>

        <option value="">
            Select State
        </option>

        @foreach($states as $state)

            <option value="{{ $state->id }}"
                {{ (string) old(
                    'state_id',
                    $propertyRegistration?->state_id
                ) === (string) $state->id ? 'selected' : '' }}>

                {{ $state->name }}

            </option>

        @endforeach

    </select>

    @error('state_id')
        <small class="text-danger">
            {{ $message }}
        </small>
    @enderror

    <small class="text-danger step-validation-error"></small>

</div>

            <!-- District -->
<div class="core-field">

    <label for="district_id">
        District
    </label>

    <select name="district_id"
            id="district_id"
            class="{{ $propertyRegistration?->district_id
                ? 'locked-field'
                : '' }}"
            data-old-value="{{ old(
                'district_id',
                $propertyRegistration?->district_id
            ) }}"
            {{ $propertyRegistration?->district_id
                ? 'data-locked=true'
                : '' }}>

        <option value="">
            Select District
        </option>

        @foreach($districts as $district)

            <option value="{{ $district->id }}"
                {{ (string) old(
                    'district_id',
                    $propertyRegistration?->district_id
                ) === (string) $district->id
                    ? 'selected'
                    : '' }}>

                {{ $district->name }}

            </option>

        @endforeach

    </select>

    @error('district_id')
        <small class="text-danger">
            {{ $message }}
        </small>
    @enderror

    <small class="text-danger step-validation-error"></small>

</div>

<!-- City -->
<div class="core-field">

    <label for="city">
        City
    </label>

    <input type="text"
           name="city"
           id="city"
           value="{{ old(
               'city',
               $propertyRegistration?->city
           ) }}"
           placeholder="Enter City"
           maxlength="150"
           {{ $propertyRegistration?->city
               ? 'readonly'
               : '' }}>

    @error('city')
        <small class="text-danger">
            {{ $message }}
        </small>
    @enderror

    <small class="text-danger step-validation-error"></small>

</div>

            <!-- Deal Model -->
            <div class="core-field">

                <label for="deal_model">
                    Deal model
                </label>

                <select name="deal_model"
                        id="deal_model">

                    <option value="">
                        Select Deal Model
                    </option>

                    @forelse($propertyDealModels as $dealModel)

                        <option value="{{ $dealModel->name }}"
                            {{ old('deal_model') === $dealModel->name ? 'selected' : '' }}>

                            {{ $dealModel->name }}

                        </option>

                    @empty

                        <option value="" disabled>
                            No active deal model available
                        </option>

                    @endforelse

                </select>

                @error('deal_model')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

                <small class="text-danger step-validation-error"></small>

            </div>

            <!-- Keys / Land Area -->
            <div class="core-field">

                <label for="keys_or_land_area">
                    Keys / Land Area
                </label>

                <input type="text"
                       name="keys_or_land_area"
                       id="keys_or_land_area"
                       value="{{ old('keys_or_land_area') }}"
                       placeholder="e.g. 24 Keys / 6 Acres"
                       maxlength="150">

                @error('keys_or_land_area')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

                <small class="text-danger step-validation-error"></small>

            </div>

            <!-- Tourism Theme -->
            <div class="core-field optional">

                <label for="property_theme_id">
                    Tourism Theme
                    <small>(optional)</small>
                </label>

                <select name="property_theme_id"
                        id="property_theme_id">

                    <option value="">
                        Select Tourism Theme
                    </option>

                    @forelse(($propertyThemes ?? collect()) as $propertyTheme)

                        <option value="{{ $propertyTheme->id }}"
                            {{ (string) old('property_theme_id') === (string) $propertyTheme->id ? 'selected' : '' }}>

                            {{ $propertyTheme->name }}

                        </option>

                    @empty

                        <option value="" disabled>
                            No active tourism theme available
                        </option>

                    @endforelse

                </select>

                @error('property_theme_id')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

            </div>

            <!-- Indicative Deal Band -->
            <div class="core-field optional">

                <label for="indicative_deal_band">
                    Indicative Deal Band
                    <small>(optional)</small>
                </label>

                <select name="indicative_deal_band"
                        id="indicative_deal_band">


    <option value="">
        Any budget
    </option>

    <option value="On Request"
        {{ old('budget', request('budget')) === 'On Request' ? 'selected' : '' }}>
        On Request
    </option>

    <option value="< ₹2 Cr"
        {{ old('budget', request('budget')) === '< ₹2 Cr' ? 'selected' : '' }}>
        &lt; ₹2 Cr
    </option>

    <option value="₹2-5 Cr"
        {{ old('budget', request('budget')) === '₹2-5 Cr' ? 'selected' : '' }}>
        ₹2-5 Cr
    </option>

    <option value="₹5-10 Cr"
        {{ old('budget', request('budget')) === '₹5-10 Cr' ? 'selected' : '' }}>
        ₹5-10 Cr
    </option>

    <option value="₹10-25 Cr"
        {{ old('budget', request('budget')) === '₹10-25 Cr' ? 'selected' : '' }}>
        ₹10-25 Cr
    </option>

    <option value="₹25-50 Cr"
        {{ old('budget', request('budget')) === '₹25-50 Cr' ? 'selected' : '' }}>
        ₹25-50 Cr
    </option>

    <option value="₹50 Cr +"
        {{ old('budget', request('budget')) === '₹50 Cr +' ? 'selected' : '' }}>
        ₹50 Cr +
    </option>


                </select>

                @error('indicative_deal_band')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

            </div>



            <!-- Pincode -->
            <div class="core-field optional">
                <label for="pincode">
                    Pincode
                    <small>(optional)</small>
                </label>
                <input type="text"
                       name="pincode"
                       id="pincode"
                       value="{{ old('pincode') }}"
                       placeholder="e.g. 452001"
                       maxlength="10">
                @error('pincode')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            
            <!-- Property Label -->
<div class="core-field">

    <label for="property_label_id">
        Property Label
    </label>

    <select
        name="property_label_id"
        id="property_label_id">

        <option value="">
            Select Property Label
        </option>

        @foreach($propertyLabels as $label)
            <option
                value="{{ $label->id }}"
                {{ old('property_label_id') == $label->id ? 'selected' : '' }}>
                {{ $label->name }}
            </option>
        @endforeach

    </select>

    @error('property_label_id')
        <small class="text-danger">
            {{ $message }}
        </small>
    @enderror

    <small class="text-danger step-validation-error"></small>

</div>

            <!-- Confidentiality -->
            <div class="core-field">

                <label for="confidentiality_level">
                    Confidentiality Level
                </label>

                <select name="confidentiality_level"
                        id="confidentiality_level">

                    <option value="">
                        Select Confidentiality Level
                    </option>

                    <option value="L1 — Public"
                        {{ old('confidentiality_level') === 'L1 — Public' ? 'selected' : '' }}>
                        L1 — Public
                    </option>

                    <option value="L2 — Verified Buyer"
                        {{ old('confidentiality_level') === 'L2 — Verified Buyer' ? 'selected' : '' }}>
                        L2 — Verified Buyer
                    </option>

                    <option value="L3 — NDA Required"
                        {{ old('confidentiality_level') === 'L3 — NDA Required' ? 'selected' : '' }}>
                        L3 — NDA Required
                    </option>

                    <option value="Off-market"
                        {{ old('confidentiality_level') === 'Off-market' ? 'selected' : '' }}>
                        Off-market
                    </option>

                </select>

                @error('confidentiality_level')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

                <small class="text-danger step-validation-error"></small>

            </div>

            <!-- Public Teaser -->
            <div class="core-field full-width">

                <label for="public_teaser">
                    Public Teaser Line
                </label>

                <input type="text"
                       name="public_teaser"
                       id="public_teaser"
                       value="{{ old('public_teaser') }}"
                       placeholder="One line a buyer sees — no name or exact location"
                       maxlength="500">

                @error('public_teaser')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

                <small class="text-danger step-validation-error"></small>

            </div>

        </div>

        <!-- Footer -->
        <div class="core-footer">

            <button type="button"
                    id="coreBackBtn"
                    class="core-back">

                <i class="fa-solid fa-arrow-left"></i>
                Back

            </button>

            <button type="button"
                    id="coreNextBtn"
                    class="core-next">

                Continue

                <i class="fa-solid fa-arrow-right"></i>

            </button>

        </div>

    </div>

</div>