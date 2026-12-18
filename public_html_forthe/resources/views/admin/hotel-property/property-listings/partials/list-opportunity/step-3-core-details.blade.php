@php
    $isEdit = isset($propertyListing) && $propertyListing->exists;

    $selectedLabelId = old(
        'property_label_id',
        $isEdit
            ? $propertyListing->labels->first()?->id
            : ''
    );

    $selectedStateId = old(
        'state_id',
        $propertyListing->state_id
            ?? $propertyRegistration?->state_id
            ?? ''
    );

    $selectedDistrictId = old(
        'district_id',
        $propertyListing->district_id
            ?? $propertyRegistration?->district_id
            ?? ''
    );

    $selectedCity = old(
        'city',
        $propertyListing->city
            ?? $propertyRegistration?->city
            ?? ''
    );

    $creatorIsSuperAdmin = false;
    if ($isEdit) {
        $creator = $propertyListing->user ?? \App\Models\User::find($propertyListing->auth_id ?? 0);
        if ($creator) {
            $creatorIsSuperAdmin = $creator->roles()
                ->where('roles.status', true)
                ->where('roles.slug', 'super-admin')
                ->exists();
        }
    } else {
        $creatorIsSuperAdmin = auth()->check() && auth()->user()->roles()
            ->where('roles.status', true)
            ->where('roles.slug', 'super-admin')
            ->exists();
    }

    $lockLocation = !$creatorIsSuperAdmin;
@endphp

<div class="listing-step-three"
     id="listingStepThree"
     style="{{ $errors->hasAny([
            'property_title',
            'image',
            'state_id',
            'district_id',
            'city',
            'deal_model',
            'keys_or_land_area',
            'property_theme_id',
            'indicative_deal_band',
            'property_label_id',
            'confidentiality_level',
            'public_teaser'
        ]) ? 'display:block;' : 'display:none;' }}">

    <div class="core-wrapper">

        <div class="core-header">

            <h2>
                Core details
            </h2>

            <p>
                Add the essential property information for the listing.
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
                       value="{{ old(
                           'property_title',
                           $propertyListing->property_title ?? ''
                       ) }}"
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
                    $adminPropImgSrc = (!empty($isEdit) && !empty($propertyListing?->image)) ? asset(ltrim($propertyListing->image, '/')) : '';
                @endphp

                <div class="image-preview-wrapper mt-2" id="imagePreviewWrapper" style="{{ !empty($adminPropImgSrc) ? '' : 'display:none;' }}">
                    <label class="d-block text-muted small mb-1" style="font-size: 11px; font-weight: 600; color: #666;">Current / New Image Preview:</label>
                    <img id="imagePreviewImg"
                         src="{{ $adminPropImgSrc }}"
                         alt="Property Image Preview"
                         style="max-width: 140px; max-height: 110px; object-fit: cover; border-radius: 10px; border: 2px solid #17362f; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                    @if(!empty($adminPropImgSrc))
                        <small class="text-muted d-block mt-1">Leave blank to keep the current image.</small>
                    @endif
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

                <select name="{{ $lockLocation ? 'state_id_disabled' : 'state_id' }}"
                        id="state_id"
                        class="{{ $lockLocation ? 'locked-field' : '' }}"
                        {{ $lockLocation ? 'disabled' : '' }}
                        tabindex="{{ $lockLocation ? '-1' : '0' }}"
                        aria-readonly="{{ $lockLocation ? 'true' : 'false' }}">

                    <option value="">
                        Select State
                    </option>

                    @foreach($states as $state)

                        <option value="{{ $state->id }}"
                            {{ (string) $selectedStateId ===
                               (string) $state->id
                                ? 'selected'
                                : '' }}>

                            {{ $state->name }}

                        </option>

                    @endforeach

                </select>

                @if($lockLocation)
                    <input type="hidden" name="state_id" value="{{ $selectedStateId }}">
                @endif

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

                <select name="{{ $lockLocation ? 'district_id_disabled' : 'district_id' }}"
                        id="district_id"
                        class="{{ $lockLocation ? 'locked-field' : '' }}"
                        data-old-value="{{ $selectedDistrictId }}"
                        {{ $lockLocation ? 'disabled' : '' }}
                        tabindex="{{ $lockLocation ? '-1' : '0' }}"
                        aria-readonly="{{ $lockLocation ? 'true' : 'false' }}">

                    <option value="">
                        Select District
                    </option>

                    @foreach($districts as $district)

                        <option value="{{ $district->id }}"
                            {{ (string) $selectedDistrictId ===
                               (string) $district->id
                                ? 'selected'
                                : '' }}>

                            {{ $district->name }}

                        </option>

                    @endforeach

                </select>

                @if($lockLocation)
                    <input type="hidden" name="district_id" value="{{ $selectedDistrictId }}">
                @endif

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
       value="{{ $selectedCity }}"
       placeholder="Enter City"
       maxlength="150"
       {{ $lockLocation ? 'readonly' : '' }}>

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
                    Deal Model
                </label>

                <select name="deal_model"
                        id="deal_model">

                    <option value="">
                        Select Deal Model
                    </option>

                    @forelse($propertyDealModels as $dealModel)

                        <option value="{{ $dealModel->name }}"
                            {{ old(
                                'deal_model',
                                $propertyListing->deal_model ?? ''
                            ) === $dealModel->name
                                ? 'selected'
                                : '' }}>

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
                       value="{{ old(
                           'keys_or_land_area',
                           $propertyListing->keys_or_land_area ?? ''
                       ) }}"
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

                    @forelse($propertyThemes as $propertyTheme)

                        <option value="{{ $propertyTheme->id }}"
                            {{ (string) old(
                                'property_theme_id',
                                $propertyListing->property_theme_id ?? ''
                            ) === (string) $propertyTheme->id
                                ? 'selected'
                                : '' }}>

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
                        Select Deal Band
                    </option>
                    
                    @foreach([
                        'On Request',
                        '< ₹2 Cr',
                        '₹2-5 Cr',
                        '₹5-10 Cr',
                        '₹10-25 Cr',
                        '₹25-50 Cr',
                        '₹50 Cr +'
                    ] as $dealBand)
                    
                        <option value="{{ $dealBand }}"
                            {{ old(
                                'indicative_deal_band',
                                $propertyListing->indicative_deal_band ?? ''
                            ) === $dealBand
                                ? 'selected'
                                : '' }}>
                    
                            {{ $dealBand }}
                    
                        </option>
                    
                    @endforeach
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
                       value="{{ old('pincode', $propertyListing->pincode ?? '') }}"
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

                <select name="property_label_id"
                        id="property_label_id">

                    <option value="">
                        Select Property Label
                    </option>

                    @foreach($propertyLabels as $label)

                        <option value="{{ $label->id }}"
                            {{ (string) $selectedLabelId ===
                               (string) $label->id
                                ? 'selected'
                                : '' }}>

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

                    @foreach([
                        'L1 — Public',
                        'L2 — Verified Buyer',
                        'L3 — NDA Required',
                        'Off-market'
                    ] as $level)

                        <option value="{{ $level }}"
                            {{ old(
                                'confidentiality_level',
                                $propertyListing->confidentiality_level ?? ''
                            ) === $level
                                ? 'selected'
                                : '' }}>

                            {{ $level }}

                        </option>

                    @endforeach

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
                       value="{{ old(
                           'public_teaser',
                           $propertyListing->public_teaser ?? ''
                       ) }}"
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