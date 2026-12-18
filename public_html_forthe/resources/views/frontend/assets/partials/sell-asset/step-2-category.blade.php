@php
    $selectedAssetCategoryId = old(
        'asset_category_id',
        ''
    );
@endphp

<section class="sell-step"
         id="step2"
         style="{{ $errors->has('asset_category_id')
            ? 'display:block;'
            : 'display:none;' }}">

    <div class="sell-container">

        <div class="sell-header">

            <h1>Sell an Asset</h1>

            <p>
                A short, guided form first — full asset detail later.
                From a single piece of equipment to an entire hotel.
            </p>

        </div>

        <div class="progress-wrapper">

            <div class="progress-line">
                <div class="progress-fill progress-step2"></div>
            </div>

            <div class="progress-steps">
                <span class="completed"></span>
                <span class="active"></span>
                <span></span>
                <span></span>
            </div>

        </div>

        <div class="sell-card">

            <div class="card-header">

                <h2>Asset category</h2>

                <p>
                    Choose the family, then we'll capture the specifics.
                </p>

            </div>

            <div class="listing-grid">

                @forelse($assetCategories as $category)

                    @php
                        $isSelected =
                            (string) $selectedAssetCategoryId ===
                            (string) $category->id;
                    @endphp

                    <div class="listing-card category-card
                                {{ $isSelected ? 'active' : '' }}"
                         data-category-id="{{ $category->id }}"
                         data-category-slug="{{ $category->slug }}">

                        <div class="listing-icon">
                            <i class="fa-solid fa-boxes-stacked"></i>
                        </div>

                        <div class="listing-text">

                            <h3>
                                {{ $category->name }}
                            </h3>

                            <small>
                                {{ $category->subcategories_count }}
                                {{ $category->subcategories_count === 1
                                    ? 'category'
                                    : 'categories' }}
                            </small>

                        </div>

                        <div class="listing-check">
                            <i class="fa-solid fa-check"></i>
                        </div>

                    </div>

                @empty

                    <div class="listing-empty full-width">
                        No active asset categories available.
                    </div>

                @endforelse

            </div>

            <input type="hidden"
                   name="asset_category_id"
                   id="selectedAssetCategoryId"
                   value="{{ $selectedAssetCategoryId }}">

            @error('asset_category_id')

                <small class="text-danger d-block mt-3">
                    {{ $message }}
                </small>

            @enderror

            <small class="text-danger step-two-validation-error"></small>

            <div class="card-footer">

                <button type="button"
                        class="back-btn"
                        id="backStep1">

                    <i class="fa-solid fa-arrow-left"></i>
                    Back

                </button>

                <button type="button"
                        class="continue-btn"
                        id="continueStep2"
                        {{ $selectedAssetCategoryId
                            ? ''
                            : 'disabled' }}>

                    Continue

                    <i class="fa-solid fa-arrow-right"></i>

                </button>

            </div>

        </div>

    </div>

</section>