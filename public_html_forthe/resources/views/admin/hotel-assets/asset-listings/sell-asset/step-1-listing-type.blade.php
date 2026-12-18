@php
    $selectedAssetListingTypeId = old(
        'asset_listing_type_id',
        $assetListing->asset_listing_type_id ?? ''
    );
@endphp

<section class="sell-step active"
         id="step1"
         style="{{ $errors->has('asset_listing_type_id')
            ? 'display:block;'
            : '' }}">

    <div class="sell-container">

        <div class="sell-header">

            <div class="step-badge">
                STEP 1 OF 4
            </div>

            <h1>
                {{ isset($assetListing)
                    ? 'Edit Asset Listing'
                    : 'Add Asset Listing' }}
            </h1>

            <p>
                Select the type of asset listing you want to manage.
            </p>

        </div>

        <div class="progress-wrapper">

            <div class="progress-line">
                <div class="progress-fill"></div>
            </div>

            <div class="progress-steps">
                <span class="active"></span>
                <span></span>
                <span></span>
                <span></span>
            </div>

        </div>

        <div class="sell-card">

            <div class="card-header">

                <h2>What are you listing?</h2>

                <p>
                    Pick the closest listing type.
                </p>

            </div>

            <div class="listing-grid">

                @forelse($assetListingTypes as $listingType)

                    @php
                        $isSelected =
                            (string) $selectedAssetListingTypeId ===
                            (string) $listingType->id;
                    @endphp

                    <div class="listing-card
                                {{ $isSelected ? 'active' : '' }}
                                {{ $loop->last && $loop->count % 2 !== 0
                                    ? 'full-width'
                                    : '' }}"
                         data-listing-type-id="{{ $listingType->id }}"
                         data-value="{{ $listingType->slug }}">

                        <div class="listing-icon">

                            <i class="{{ $listingType->icon
                                ?: 'fa-solid fa-box-open' }}"></i>

                        </div>

                        <div class="listing-text">

                            <h3>
                                {{ $listingType->name }}
                            </h3>

                            <small>
                                {{ $listingType->description
                                    ?: 'Hospitality asset opportunity.' }}
                            </small>

                        </div>

                        <div class="listing-check">
                            <i class="fa-solid fa-check"></i>
                        </div>

                    </div>

                @empty

                    <div class="listing-empty full-width">
                        No active asset listing types available.
                    </div>

                @endforelse

            </div>

            <input type="hidden"
                   name="asset_listing_type_id"
                   id="selectedAssetListingTypeId"
                   value="{{ $selectedAssetListingTypeId }}">

            @error('asset_listing_type_id')

                <small class="text-danger d-block mt-3">
                    {{ $message }}
                </small>

            @enderror

            <small class="text-danger step-one-validation-error"></small>

            <div class="card-footer">

                <div class="footer-left">

                    <strong>Step 1</strong>

                    <span>
                        Select one listing type to continue.
                    </span>

                </div>

                <button type="button"
                        id="continueBtn"
                        class="continue-btn"
                        {{ !$selectedAssetListingTypeId
                            ? 'disabled'
                            : '' }}>

                    Continue

                    <i class="fa-solid fa-arrow-right"></i>

                </button>

            </div>

        </div>

    </div>

</section>