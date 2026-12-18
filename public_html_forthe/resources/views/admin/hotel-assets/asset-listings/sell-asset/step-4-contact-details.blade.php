@php
    $assetDetail = $assetListing->detail ?? null;

    $selectedInspectionAllowed = old(
        'inspection_allowed',
        $assetDetail->inspection_allowed ?? ''
    );

    $selectedPhotosAvailable = old(
        'photos_available',
        isset($assetDetail)
            ? (string) (int) $assetDetail->photos_available
            : ''
    );

    $selectedVideoAvailable = old(
        'video_available',
        isset($assetDetail)
            ? (string) (int) $assetDetail->video_available
            : ''
    );

    $selectedPackingAvailable = old(
        'packing_available',
        isset($assetDetail)
            ? (string) (int) $assetDetail->packing_available
            : ''
    );

    $selectedTransportSupport = old(
        'transport_support',
        $assetDetail->transport_support ?? ''
    );

    $selectedImmediateAvailability = old(
        'immediate_availability',
        isset($assetDetail)
            ? (string) (int) $assetDetail->immediate_availability
            : ''
    );

    $selectedReasonForSale = old(
        'reason_for_sale',
        $assetDetail->reason_for_sale ?? ''
    );

    $isEdit = isset($assetListing) && $assetListing->exists;

    $creatorIsSuperAdmin = false;
    if ($isEdit) {
        $creator = $assetListing->user ?? \App\Models\User::find($assetListing->auth_id ?? 0);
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
    $assetDetail?->contact_name
        ?? $assetRegistration?->name
        ?? auth()->user()?->name
        ?? ''
    );
    
    $contactCompany = old(
        'contact_company',
        $assetDetail?->contact_company
            ?? $assetRegistration?->company_name
            ?? ''
    );
    
    $contactMobile = old(
        'contact_mobile',
        $assetDetail?->contact_mobile
            ?? $assetRegistration?->mobile
            ?? ''
    );
    
    $contactEmail = old(
        'contact_email',
        $assetDetail?->contact_email
            ?? $assetRegistration?->email
            ?? auth()->user()?->email
            ?? ''
    );

    $isContactReadOnly = !$creatorIsSuperAdmin;
    $isCompanyReadOnly = !$creatorIsSuperAdmin;
    $isMobileReadOnly  = !$creatorIsSuperAdmin;
    $isEmailReadOnly   = !$creatorIsSuperAdmin;
@endphp

<section class="sell-step"
         id="step4"
         style="{{ $errors->hasAny([
            'inspection_allowed',
            'photos_available',
            'video_available',
            'packing_available',
            'transport_support',
            'immediate_availability',
            'reason_for_sale',
            'ideal_buyer',
            'contact_name',
            'contact_company',
            'contact_mobile',
            'contact_email',
            'seller_notes'
         ]) ? 'display:block;' : 'display:none;' }}">

    <div class="sell-container">

        <div class="sell-header">

            <div class="step-badge">
                STEP 4 OF 4
            </div>

            <h1>
                {{ isset($assetListing)
                    ? 'Edit Asset Listing'
                    : 'Add Asset Listing' }}
            </h1>

            <p>
                Add inspection, logistics and seller contact details.
            </p>

        </div>

        <div class="progress-wrapper">

            <div class="progress-line">
                <div class="progress-fill progress-step4"></div>
            </div>

            <div class="progress-steps">
                <span class="completed"></span>
                <span class="completed"></span>
                <span class="completed"></span>
                <span class="active"></span>
            </div>

        </div>

        <div class="sell-card">

            <div class="card-header">

                <h2>
                    Inspection, logistics &amp; contact
                </h2>

                <p>
                    Enter buyer-facing availability and seller information.
                </p>

            </div>

            <div class="asset-form-grid">

                {{-- Inspection --}}
                <div class="form-group">

                    <label>
                        Inspection allowed?
                        <span class="required">*</span>
                    </label>

                    <select name="inspection_allowed"
                            id="inspection_allowed">

                        <option value="">
                            Select
                        </option>

                        @foreach([
                            'Yes — On Site',
                            'Yes — By Appointment',
                            'Virtual Only',
                            'No'
                        ] as $inspection)

                            <option value="{{ $inspection }}"
                                {{ $selectedInspectionAllowed === $inspection
                                    ? 'selected'
                                    : '' }}>

                                {{ $inspection }}

                            </option>

                        @endforeach

                    </select>

                    @error('inspection_allowed')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-four-error"></small>

                </div>

                {{-- Photos --}}
                <div class="form-group">

                    <label>
                        Photos available?
                        <span class="required">*</span>
                    </label>

                    <select name="photos_available"
                            id="photos_available">

                        <option value="">
                            Select
                        </option>

                        <option value="1"
                            {{ $selectedPhotosAvailable === '1'
                                ? 'selected'
                                : '' }}>
                            Yes
                        </option>

                        <option value="0"
                            {{ $selectedPhotosAvailable === '0'
                                ? 'selected'
                                : '' }}>
                            No
                        </option>

                    </select>

                    @error('photos_available')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-four-error"></small>

                </div>

                {{-- Video --}}
                <div class="form-group">

                    <label>
                        Video available?
                        <span class="required">*</span>
                    </label>

                    <select name="video_available"
                            id="video_available">

                        <option value="">
                            Select
                        </option>

                        <option value="1"
                            {{ $selectedVideoAvailable === '1'
                                ? 'selected'
                                : '' }}>
                            Yes
                        </option>

                        <option value="0"
                            {{ $selectedVideoAvailable === '0'
                                ? 'selected'
                                : '' }}>
                            No
                        </option>

                    </select>

                    @error('video_available')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-four-error"></small>

                </div>

                {{-- Packing --}}
                <div class="form-group">

                    <label>
                        Packing available?
                        <span class="required">*</span>
                    </label>

                    <select name="packing_available"
                            id="packing_available">

                        <option value="">
                            Select
                        </option>

                        <option value="1"
                            {{ $selectedPackingAvailable === '1'
                                ? 'selected'
                                : '' }}>
                            Yes
                        </option>

                        <option value="0"
                            {{ $selectedPackingAvailable === '0'
                                ? 'selected'
                                : '' }}>
                            No
                        </option>

                    </select>

                    @error('packing_available')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-four-error"></small>

                </div>

                {{-- Transport --}}
                <div class="form-group">

                    <label>
                        Transport support?
                        <span class="required">*</span>
                    </label>

                    <select name="transport_support"
                            id="transport_support">

                        <option value="">
                            Select
                        </option>

                        @foreach([
                            'Can Arrange',
                            'Buyer Arranges',
                            'Shared Support',
                            'No'
                        ] as $transport)

                            <option value="{{ $transport }}"
                                {{ $selectedTransportSupport === $transport
                                    ? 'selected'
                                    : '' }}>

                                {{ $transport }}

                            </option>

                        @endforeach

                    </select>

                    @error('transport_support')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-four-error"></small>

                </div>

                {{-- Immediate Availability --}}
                <div class="form-group">

                    <label>
                        Immediate availability?
                        <span class="required">*</span>
                    </label>

                    <select name="immediate_availability"
                            id="immediate_availability">

                        <option value="">
                            Select
                        </option>

                        <option value="1"
                            {{ $selectedImmediateAvailability === '1'
                                ? 'selected'
                                : '' }}>
                            Yes
                        </option>

                        <option value="0"
                            {{ $selectedImmediateAvailability === '0'
                                ? 'selected'
                                : '' }}>
                            No
                        </option>

                    </select>

                    @error('immediate_availability')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-four-error"></small>

                </div>

                {{-- Reason for Sale --}}
                <div class="form-group">

                    <label>
                        Reason for sale
                        <span class="required">*</span>
                    </label>

                    <select name="reason_for_sale"
                            id="reason_for_sale">

                        <option value="">
                            Select Reason
                        </option>

                        @foreach([
                            'Renovation',
                            'Upgrade',
                            'Hotel Closure',
                            'Excess Inventory',
                            'Relocation',
                            'Distressed Asset',
                            'Other'
                        ] as $reason)

                            <option value="{{ $reason }}"
                                {{ $selectedReasonForSale === $reason
                                    ? 'selected'
                                    : '' }}>

                                {{ $reason }}

                            </option>

                        @endforeach

                    </select>

                    @error('reason_for_sale')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-four-error"></small>

                </div>

                {{-- Ideal Buyer --}}
                <div class="form-group optional">

                    <label>
                        Ideal buyer
                        <small>(optional)</small>
                    </label>

                    <input type="text"
                           name="ideal_buyer"
                           id="ideal_buyer"
                           value="{{ old(
                               'ideal_buyer',
                               $assetDetail->ideal_buyer ?? ''
                           ) }}"
                           placeholder="e.g. new mid-size resort"
                           maxlength="255">

                    @error('ideal_buyer')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                </div>

                {{-- Contact Name --}}
                <div class="form-group">

                    <label>
                        Contact name
                        <span class="required">*</span>
                    </label>

                    <input type="text"
                       name="contact_name"
                       id="contact_name"
                       value="{{ $contactName }}"
                       maxlength="150"
                       {{ $isContactReadOnly ? 'readonly' : '' }}>

                    @error('contact_name')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-four-error"></small>

                </div>

                {{-- Company --}}
                <div class="form-group optional">

                    <label>
                        Company / Entity
                        <small>(optional)</small>
                    </label>

                    <input type="text"
                           name="contact_company"
                           id="contact_company"
                           value="{{ $contactCompany }}"
                           maxlength="200"
                           {{ $isCompanyReadOnly ? 'readonly' : '' }}>

                    @error('contact_company')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                </div>

                {{-- Mobile --}}
                <div class="form-group">

                    <label>
                        Mobile / WhatsApp
                        <span class="required">*</span>
                    </label>

                    <input type="text"
                       name="contact_mobile"
                       id="contact_mobile"
                       value="{{ $contactMobile }}"
                       maxlength="20"
                       {{ $isMobileReadOnly ? 'readonly' : '' }}>
                    @error('contact_mobile')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-four-error"></small>

                </div>

                {{-- Email --}}
                <div class="form-group">

                    <label>
                        Email
                        <span class="required">*</span>
                    </label>

                    <input type="email"
                       name="contact_email"
                       id="contact_email"
                       value="{{ $contactEmail }}"
                       maxlength="200"
                       {{ $isEmailReadOnly ? 'readonly' : '' }}>

                    @error('contact_email')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-four-error"></small>

                </div>

                {{-- Seller Notes --}}
                <div class="form-group full-width optional">

                    <label>
                        Seller notes
                        <small>(optional)</small>
                    </label>

                    <textarea name="seller_notes"
                              id="seller_notes"
                              rows="5"
                              maxlength="3000"
                              placeholder="Add any extra information for buyers...">{{ old(
                                  'seller_notes',
                                  $assetDetail->seller_notes ?? ''
                              ) }}</textarea>

                    @error('seller_notes')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                </div>

            </div>

            <div class="card-footer">

                <button type="button"
                        class="back-btn"
                        id="backStep3">

                    <i class="fa-solid fa-arrow-left"></i>
                    Back

                </button>

                <button type="submit"
                        class="continue-btn"
                        id="submitListing">

                    {{ isset($assetListing)
                        ? 'Update Listing'
                        : 'Save Listing' }}

                    <i class="fa-solid fa-arrow-right"></i>

                </button>

            </div>

        </div>

    </div>

</section>