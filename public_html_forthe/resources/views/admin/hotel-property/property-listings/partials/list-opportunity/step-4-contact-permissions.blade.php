@php
    $isEdit = isset($propertyListing) && $propertyListing->exists;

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

    $contactName = old(
        'contact_name',
        $propertyListing->contact_name
            ?? $propertyRegistration?->name
            ?? auth()->user()?->name
            ?? ''
    );

    $companyName = old(
        'company_name',
        $propertyListing->company_name
            ?? $propertyRegistration?->company_name
            ?? ''
    );

    $mobile = old(
        'mobile',
        $propertyListing->mobile
            ?? $propertyRegistration?->mobile
            ?? ''
    );

    $email = old(
        'email',
        $propertyListing->email
            ?? $propertyRegistration?->email
            ?? auth()->user()?->email
            ?? ''
    );

    $isContactReadOnly = !$creatorIsSuperAdmin;
    $isCompanyReadOnly = !$creatorIsSuperAdmin;
    $isMobileReadOnly  = !$creatorIsSuperAdmin;
    $isEmailReadOnly   = !$creatorIsSuperAdmin;
@endphp

<div class="listing-step-four"
     id="listingStepFour"
     style="{{ $errors->hasAny([
        'contact_name',
        'company_name',
        'mobile',
        'whatsapp',
        'email',
        'owner_involved',
        'broker_involved',
        'documents_available',
        'financials_available',
        'is_nda_required',
        'public_preview_allowed',
        'allow_direct_contact',
        'advisor_support_required',
        'listing_notes'
     ]) ? 'display:block;' : 'display:none;' }}">

    <div class="contact-wrapper">

        <!-- Header -->
        <div class="contact-header">

            <h2>
                Contact &amp; Permissions
            </h2>

            <p>
                Used only by the advisory team for verification
                and listing access.
            </p>

        </div>

        <div class="contact-grid">

            <!-- Contact Name -->
            <div class="contact-field">

                <label for="contact_name">
                    Contact Name
                </label>

                <input type="text"
                       name="contact_name"
                       id="contact_name"
                       value="{{ $contactName }}"
                       placeholder="Enter Contact Name"
                       {{ $isContactReadOnly ? 'readonly' : '' }}>

                @error('contact_name')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

                <small class="text-danger step-four-validation-error"></small>

            </div>

            <!-- Company Name -->
            <div class="contact-field optional">

                <label for="company_name">
                    Company / Entity
                    <small>(optional)</small>
                </label>

                <input type="text"
                       name="company_name"
                       id="company_name"
                       value="{{ $companyName }}"
                       placeholder="Enter Company Name"
                       {{ $isCompanyReadOnly ? 'readonly' : '' }}>

                @error('company_name')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

            </div>

            <!-- Mobile -->
            <div class="contact-field">

                <label for="mobile">
                    Mobile
                </label>

                <input type="tel"
                       name="mobile"
                       id="mobile"
                       value="{{ $mobile }}"
                       placeholder="Enter Mobile Number"
                       {{ $isMobileReadOnly ? 'readonly' : '' }}>

                @error('mobile')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

                <small class="text-danger step-four-validation-error"></small>

            </div>

            <!-- WhatsApp -->
            <div class="contact-field optional">

                <label for="whatsapp">
                    WhatsApp
                    <small>(optional)</small>
                </label>

                <input type="tel"
                       name="whatsapp"
                       id="whatsapp"
                       value="{{ old(
                           'whatsapp',
                           $propertyListing->whatsapp ?? ''
                       ) }}"
                       placeholder="+91 XXXXX XXXXX"
                       maxlength="25">

                @error('whatsapp')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

            </div>

            <!-- Email -->
            <div class="contact-field full-width">

                <label for="email">
                    Email
                </label>

                <input type="email"
                       name="email"
                       id="email"
                       value="{{ $email }}"
                       placeholder="Enter Email Address"
                       {{ $isEmailReadOnly ? 'readonly' : '' }}>

                @error('email')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

                <small class="text-danger step-four-validation-error"></small>

            </div>

            <!-- Owner Involved -->
            <div class="contact-field">

                <label for="owner_involved">
                    Is the owner directly involved?
                </label>

                <select name="owner_involved"
                        id="owner_involved">

                    <option value="">
                        Select
                    </option>

                    <option value="self"
                        {{ old(
                            'owner_involved',
                            $propertyListing->owner_involved ?? ''
                        ) === 'self' ? 'selected' : '' }}>

                        Yes — I am the owner

                    </option>

                    <option value="owner_involved"
                        {{ old(
                            'owner_involved',
                            $propertyListing->owner_involved ?? ''
                        ) === 'owner_involved' ? 'selected' : '' }}>

                        Owner is involved

                    </option>

                    <option value="no"
                        {{ old(
                            'owner_involved',
                            $propertyListing->owner_involved ?? ''
                        ) === 'no' ? 'selected' : '' }}>

                        No

                    </option>

                </select>

                @error('owner_involved')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

                <small class="text-danger step-four-validation-error"></small>

            </div>

            <!-- Broker Involved -->
            <div class="contact-field">

                <label for="broker_involved">
                    Broker / Consultant involved?
                </label>

                <select name="broker_involved"
                        id="broker_involved">

                    <option value="">
                        Select
                    </option>

                    <option value="1"
                        {{ (string) old(
                            'broker_involved',
                            $isEdit
                                ? (int) $propertyListing->broker_involved
                                : ''
                        ) === '1' ? 'selected' : '' }}>

                        Yes

                    </option>

                    <option value="0"
                        {{ (string) old(
                            'broker_involved',
                            $isEdit
                                ? (int) $propertyListing->broker_involved
                                : ''
                        ) === '0' ? 'selected' : '' }}>

                        No

                    </option>

                </select>

                @error('broker_involved')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

                <small class="text-danger step-four-validation-error"></small>

            </div>

            <!-- Documents Available -->
            <div class="contact-field">

                <label for="documents_available">
                    Documents available?
                </label>

                <select name="documents_available"
                        id="documents_available">

                    <option value="">
                        Select
                    </option>

                    @foreach([
                        'yes' => 'Yes',
                        'partial' => 'Partial',
                        'not_yet' => 'Not yet'
                    ] as $value => $label)

                        <option value="{{ $value }}"
                            {{ old(
                                'documents_available',
                                $propertyListing->documents_available ?? ''
                            ) === $value ? 'selected' : '' }}>

                            {{ $label }}

                        </option>

                    @endforeach

                </select>

                @error('documents_available')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

                <small class="text-danger step-four-validation-error"></small>

            </div>

            <!-- Financials Available -->
            <div class="contact-field">

                <label for="financials_available">
                    Financials available?
                </label>

                <select name="financials_available"
                        id="financials_available">

                    <option value="">
                        Select
                    </option>

                    @foreach([
                        'yes' => 'Yes',
                        'partial' => 'Partial',
                        'not_yet' => 'Not yet'
                    ] as $value => $label)

                        <option value="{{ $value }}"
                            {{ old(
                                'financials_available',
                                $propertyListing->financials_available ?? ''
                            ) === $value ? 'selected' : '' }}>

                            {{ $label }}

                        </option>

                    @endforeach

                </select>

                @error('financials_available')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

                <small class="text-danger step-four-validation-error"></small>

            </div>

            <!-- NDA -->
            <div class="contact-field">

                <label for="is_nda_required">
                    NDA required before details?
                </label>

                <select name="is_nda_required"
                        id="is_nda_required">

                    <option value="">
                        Select
                    </option>

                    <option value="1"
                        {{ (string) old(
                            'is_nda_required',
                            $isEdit
                                ? (int) $propertyListing->is_nda_required
                                : ''
                        ) === '1' ? 'selected' : '' }}>

                        Yes

                    </option>

                    <option value="0"
                        {{ (string) old(
                            'is_nda_required',
                            $isEdit
                                ? (int) $propertyListing->is_nda_required
                                : ''
                        ) === '0' ? 'selected' : '' }}>

                        No

                    </option>

                </select>

                @error('is_nda_required')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

                <small class="text-danger step-four-validation-error"></small>

            </div>

            <!-- Public Preview -->
            <div class="contact-field">

                <label for="public_preview_allowed">
                    Permission to show public preview?
                </label>

                <select name="public_preview_allowed"
                        id="public_preview_allowed">

                    <option value="">
                        Select
                    </option>

                    <option value="1"
                        {{ (string) old(
                            'public_preview_allowed',
                            $isEdit
                                ? (int) $propertyListing->public_preview_allowed
                                : ''
                        ) === '1' ? 'selected' : '' }}>

                        Yes

                    </option>

                    <option value="0"
                        {{ (string) old(
                            'public_preview_allowed',
                            $isEdit
                                ? (int) $propertyListing->public_preview_allowed
                                : ''
                        ) === '0' ? 'selected' : '' }}>

                        No

                    </option>

                </select>

                @error('public_preview_allowed')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

                <small class="text-danger step-four-validation-error"></small>

            </div>

            <!-- Direct Contact -->
            <div class="contact-field">

                <label for="allow_direct_contact">
                    Allow direct contact?
                </label>

                <select name="allow_direct_contact"
                        id="allow_direct_contact">

                    <option value="">
                        Select
                    </option>

                    <option value="0"
                        {{ (string) old(
                            'allow_direct_contact',
                            $isEdit
                                ? (int) $propertyListing->allow_direct_contact
                                : ''
                        ) === '0' ? 'selected' : '' }}>

                        Via advisory only

                    </option>

                    <option value="1"
                        {{ (string) old(
                            'allow_direct_contact',
                            $isEdit
                                ? (int) $propertyListing->allow_direct_contact
                                : ''
                        ) === '1' ? 'selected' : '' }}>

                        Buyer can contact

                    </option>

                </select>

                @error('allow_direct_contact')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

                <small class="text-danger step-four-validation-error"></small>

            </div>

            <!-- Advisor Support -->
            <div class="contact-field">

                <label for="advisor_support_required">
                    Advisor support required?
                </label>

                <select name="advisor_support_required"
                        id="advisor_support_required">

                    <option value="yes"
                        {{ old(
                            'advisor_support_required',
                            $propertyListing->advisor_support_required
                                ?? 'yes'
                        ) === 'yes' ? 'selected' : '' }}>

                        Yes, please

                    </option>

                    <option value="maybe_later"
                        {{ old(
                            'advisor_support_required',
                            $propertyListing->advisor_support_required ?? ''
                        ) === 'maybe_later' ? 'selected' : '' }}>

                        Maybe later

                    </option>

                    <option value="no"
                        {{ old(
                            'advisor_support_required',
                            $propertyListing->advisor_support_required ?? ''
                        ) === 'no' ? 'selected' : '' }}>

                        No

                    </option>

                </select>

                @error('advisor_support_required')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

                <small class="text-danger step-four-validation-error"></small>

            </div>

            <!-- Document Verified -->
            <div class="contact-field">
                <label for="is_document_verified">
                    Document Verified?
                </label>
                <select name="is_document_verified" id="is_document_verified">
                    <option value="0" {{ old('is_document_verified', $propertyListing->is_document_verified ?? 0) ? '' : 'selected' }}>
                        No
                    </option>
                    <option value="1" {{ old('is_document_verified', $propertyListing->is_document_verified ?? 0) ? 'selected' : '' }}>
                        Yes
                    </option>
                </select>
                @error('is_document_verified')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Owner Verified -->
            <div class="contact-field">
                <label for="is_owner_verified">
                    Owner Verified?
                </label>
                <select name="is_owner_verified" id="is_owner_verified">
                    <option value="0" {{ old('is_owner_verified', $propertyListing->is_owner_verified ?? 0) ? '' : 'selected' }}>
                        No
                    </option>
                    <option value="1" {{ old('is_owner_verified', $propertyListing->is_owner_verified ?? 0) ? 'selected' : '' }}>
                        Yes
                    </option>
                </select>
                @error('is_owner_verified')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Insight Verified -->
            <div class="contact-field">
                <label for="is_insight_verified">
                    Insight Verified?
                </label>
                <select name="is_insight_verified" id="is_insight_verified">
                    <option value="0" {{ old('is_insight_verified', $propertyListing->is_insight_verified ?? 0) ? '' : 'selected' }}>
                        No
                    </option>
                    <option value="1" {{ old('is_insight_verified', $propertyListing->is_insight_verified ?? 0) ? 'selected' : '' }}>
                        Yes
                    </option>
                </select>
                @error('is_insight_verified')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Notes -->
            <div class="contact-field full-width optional">

                <label for="listing_notes">
                    Listing Notes
                    <small>(optional)</small>
                </label>

                <textarea name="listing_notes"
                          id="listing_notes"
                          rows="4"
                          maxlength="3000"
                          placeholder="Anything we should know">{{ old(
                              'listing_notes',
                              $propertyListing->listing_notes ?? ''
                          ) }}</textarea>

                @error('listing_notes')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror

            </div>

        </div>

        <!-- Footer -->
        <div class="contact-footer">

            <button type="button"
                    id="contactBackBtn"
                    class="contact-back">

                <i class="fa-solid fa-arrow-left"></i>
                Back

            </button>

            <button type="submit"
                    id="submitListingBtn"
                    class="submit-listing-btn">

                {{ $isEdit
                    ? 'Update Listing'
                    : 'Submit Listing' }}

                <i class="fa-solid fa-arrow-right"></i>

            </button>

        </div>

    </div>

</div>