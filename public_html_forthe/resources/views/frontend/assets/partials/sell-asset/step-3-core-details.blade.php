@php
    $selectedCategoryId = old('asset_category_id', '');

    $selectedSubcategoryId = old(
        'asset_subcategory_id',
        ''
    );

    $selectedAssetTypeId = old(
        'asset_type_id',
        ''
    );

    $selectedLabelIds = collect(
        old('label_ids', [])
    )->map(fn ($id) => (string) $id);

    $selectedStateId = old(
        'state_id',
        $assetRegistration?->state_id ?? ''
    );

    $selectedDistrictId = old(
        'district_id',
        $assetRegistration?->district_id ?? ''
    );

    $selectedCity = old(
        'city',
        $assetRegistration?->city ?? ''
    );

    $creatorIsSuperAdmin = auth()->check() && auth()->user()->roles()
        ->where('roles.status', true)
        ->where('roles.slug', 'super-admin')
        ->exists();

    $lockLocation = !$creatorIsSuperAdmin;
@endphp

<section class="sell-step"
         id="step3"
         style="{{ $errors->hasAny([
            'asset_subcategory_id',
            'asset_type_id',
            'label_ids',
            'asset_title',
            'image',
            'brand',
            'model',
            'year_purchased',
            'asset_level',
            'condition',
            'quantity_available',
            'state_id',
            'district_id',
            'city',
            'price',
            'price_tag',
            'sale_unit_type',
            'under_amc',
            'warranty_available'
         ]) ? 'display:block;' : 'display:none;' }}">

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
                <div class="progress-fill progress-step3"></div>
            </div>

            <div class="progress-steps">
                <span class="completed"></span>
                <span class="completed"></span>
                <span class="active"></span>
                <span></span>
            </div>

        </div>

        <div class="sell-card">

            <div class="card-header">

                <h2>Core asset details</h2>

                <p>
                    Just enough to create a listing — full spec next.
                </p>

            </div>

            <div class="asset-form-grid">

                {{-- Subcategory --}}
                <div class="form-group">

                    <label>
                        Subcategory
                        <span class="required">*</span>
                    </label>

                    <select name="asset_subcategory_id"
                            id="asset_subcategory_id"
                            data-old-value="{{ $selectedSubcategoryId }}">

                        <option value="">
                            Select Subcategory
                        </option>

                        @foreach($assetSubcategories as $subcategory)

                            <option
                                value="{{ $subcategory->id }}"
                                data-category-id="{{ $subcategory->asset_category_id }}"
                                {{ (string) $selectedSubcategoryId ===
                                   (string) $subcategory->id
                                    ? 'selected'
                                    : '' }}>

                                {{ $subcategory->name }}

                            </option>

                        @endforeach

                    </select>

                    @error('asset_subcategory_id')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-error"></small>

                </div>

                {{-- Asset Type --}}
                <div class="form-group">

                    <label>
                        Asset Type
                        <span class="required">*</span>
                    </label>

                    <select name="asset_type_id"
                            id="asset_type_id">

                        <option value="">
                            Select Asset Type
                        </option>

                        @foreach($assetTypes as $assetType)

                            <option value="{{ $assetType->id }}"
                                {{ (string) $selectedAssetTypeId ===
                                   (string) $assetType->id
                                    ? 'selected'
                                    : '' }}>

                                {{ $assetType->name }}

                            </option>

                        @endforeach

                    </select>

                    @error('asset_type_id')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-error"></small>

                </div>

                {{-- Asset Name --}}
                <div class="form-group">

                    <label>
                        Asset Name
                        <span class="required">*</span>
                    </label>

                    <input type="text"
                           name="asset_title"
                           id="asset_title"
                           value="{{ old('asset_title') }}"
                           placeholder="Commercial Kitchen Line"
                           maxlength="200">

                    @error('asset_title')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-error"></small>

                </div>

                {{-- Asset Image --}}
                <div class="form-group optional">

                    <label>
                        Asset Image
                        <small>(optional)</small>
                    </label>

                    <input type="file"
                           name="image"
                           id="image"
                           accept=".jpg,.jpeg,.png,.webp">

                    @php
                        $assetImgSrc = !empty($assetListing->image) ? asset(ltrim($assetListing->image, '/')) : '';
                    @endphp

                    <div class="image-preview-wrapper mt-2" id="imagePreviewWrapper" style="{{ !empty($assetImgSrc) ? '' : 'display:none;' }}">
                        <label class="d-block text-muted small mb-1" style="font-size: 11px; font-weight: 600; color: #666;">Image Preview:</label>
                        <img id="imagePreviewImg"
                             src="{{ $assetImgSrc }}"
                             alt="Asset Image Preview"
                             style="max-width: 140px; max-height: 110px; object-fit: cover; border-radius: 10px; border: 2px solid #17362f; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                    </div>

                    @error('image')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                </div>

                {{-- Asset Label --}}
                <div class="form-group optional">

                    <label>
                        Asset Label
                        <small>(optional)</small>
                    </label>

                    <select name="label_ids[]"
                            id="asset_label_id">

                        <option value="">
                            Select Asset Label
                        </option>

                        @foreach($assetLabels as $label)

                            <option value="{{ $label->id }}"
                                {{ $selectedLabelIds->contains(
                                    (string) $label->id
                                ) ? 'selected' : '' }}>

                                {{ $label->name }}

                            </option>

                        @endforeach

                    </select>

                    @error('label_ids')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                </div>

                {{-- Brand --}}
                <div class="form-group">

                    <label>
                        Brand
                        <span class="required">*</span>
                    </label>

                    <input type="text"
                           name="brand"
                           id="brand"
                           value="{{ old('brand') }}"
                           placeholder="Hobart"
                           maxlength="150">

                    @error('brand')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-error"></small>

                </div>

                {{-- Model --}}
                <div class="form-group">

                    <label>
                        Model
                        <span class="required">*</span>
                    </label>

                    <input type="text"
                           name="model"
                           id="model"
                           value="{{ old('model') }}"
                           placeholder="Model Number"
                           maxlength="150">

                    @error('model')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-error"></small>

                </div>

                {{-- Purchase Year --}}
                <div class="form-group">

                    <label>
                        Year Purchased
                        <span class="required">*</span>
                    </label>

                    <input type="number"
                           name="year_purchased"
                           id="year_purchased"
                           value="{{ old('year_purchased') }}"
                           placeholder="2020"
                           min="1900"
                           max="{{ now()->year }}">

                    @error('year_purchased')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-error"></small>

                </div>

                {{-- Level --}}
                <div class="form-group">

                    <label>
                        Level
                        <span class="required">*</span>
                    </label>

                    <select name="asset_level"
                            id="asset_level">

                        <option value="">
                            Select Level
                        </option>

                        @foreach([
                            'Luxury',
                            'Upper Upscale',
                            'Upscale',
                            'Upper Midscale',
                            'Midscale',
                            'Economy',
                            'Premium',
                            'Commercial',
                            'Industrial',
                            'Other'
                        ] as $level)

                            <option value="{{ $level }}"
                                {{ old('asset_level') === $level
                                    ? 'selected'
                                    : '' }}>

                                {{ $level }}

                            </option>

                        @endforeach

                    </select>

                    @error('asset_level')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-error"></small>

                </div>

                {{-- Condition --}}
                <div class="form-group">

                    <label>
                        Condition
                        <span class="required">*</span>
                    </label>

                    <select name="condition"
                            id="condition">

                        <option value="">
                            Select Condition
                        </option>

                        @foreach([
                            'New',
                            'Excellent',
                            'Good',
                            'Average',
                            'Needs Repair'
                        ] as $condition)

                            <option value="{{ $condition }}"
                                {{ old('condition') === $condition
                                    ? 'selected'
                                    : '' }}>

                                {{ $condition }}

                            </option>

                        @endforeach

                    </select>

                    @error('condition')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-error"></small>

                </div>

                {{-- Quantity --}}
                <div class="form-group">

                    <label>
                        Quantity Available
                        <span class="required">*</span>
                    </label>

                    <input type="text"
                           name="quantity_available"
                           id="quantity_available"
                           value="{{ old('quantity_available') }}"
                           placeholder="120 Units"
                           maxlength="150">

                    @error('quantity_available')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-error"></small>

                </div>

                {{-- State --}}
                <div class="form-group">

                    <label>
                        State
                        <span class="required">*</span>
                    </label>

                    <select name="state_id"
                            id="state_id"
                            class="{{ $lockLocation
                                ? 'locked-field'
                                : '' }}"
                            tabindex="{{ $lockLocation ? '-1' : '0' }}"
                            aria-readonly="{{ $lockLocation
                                ? 'true'
                                : 'false' }}">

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

                    @error('state_id')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-error"></small>

                </div>

                {{-- District --}}
                <div class="form-group">

                    <label>
                        District
                        <span class="required">*</span>
                    </label>

                    <select name="district_id"
                            id="district_id"
                            class="{{ $lockLocation
                                ? 'locked-field'
                                : '' }}"
                            data-old-value="{{ $selectedDistrictId }}"
                            tabindex="{{ $lockLocation ? '-1' : '0' }}"
                            aria-readonly="{{ $lockLocation
                                ? 'true'
                                : 'false' }}">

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

                    @error('district_id')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-error"></small>

                </div>

                {{-- City --}}
                <div class="form-group">

                    <label>
                        City
                        <span class="required">*</span>
                    </label>

                    <input type="text"
                           name="city"
                           id="city"
                           value="{{ $selectedCity }}"
                           placeholder="Bhopal"
                           maxlength="150"
                           {{ $lockLocation ? 'readonly' : '' }}>

                    @error('city')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-error"></small>

                </div>

                {{-- Pincode --}}
                <div class="form-group optional">
                    <label>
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

                {{-- Price Range --}}
                <div class="form-group">

                    <label>
                        Price Range
                        <span class="required">*</span>
                    </label>

                    <select name="price" id="price">
                        <option value="">Select Price Range</option>
                        <option value="under_2" {{ old('price') === 'under_2' ? 'selected' : '' }}>&lt; ₹2 L</option>
                        <option value="2_10" {{ old('price') === '2_10' ? 'selected' : '' }}>₹2-10 L</option>
                        <option value="10_25" {{ old('price') === '10_25' ? 'selected' : '' }}>₹10-25 L</option>
                        <option value="25_plus" {{ old('price') === '25_plus' ? 'selected' : '' }}>₹25 L +</option>
                        <option value="on_request" {{ old('price') === 'on_request' ? 'selected' : '' }}>On request</option>
                    </select>

                    @error('price')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-error"></small>

                </div>

                {{-- Price Type --}}
                <div class="form-group">

                    <label>
                        Price Type
                        <span class="required">*</span>
                    </label>

                    <select name="price_tag"
                            id="price_tag">

                        <option value="">
                            Select Price Type
                        </option>

                        @foreach([
                            'Fixed',
                            'Negotiable',
                            'On Request',
                            'Per Unit',
                            'Bulk Price'
                        ] as $priceTag)

                            <option value="{{ $priceTag }}"
                                {{ old('price_tag') === $priceTag
                                    ? 'selected'
                                    : '' }}>

                                {{ $priceTag }}

                            </option>

                        @endforeach

                    </select>

                    @error('price_tag')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-error"></small>

                </div>
                
                {{-- Sale Unit Type --}}
<div class="form-group">

    <label>
        Sale Unit Type
        <span class="required">*</span>
    </label>

    <select name="sale_unit_type"
            id="sale_unit_type">

        <option value="">
            Select Sale Unit Type
        </option>

        @foreach([
            'Per Unit',
            'Full Set',
            'Whole Lot',
            'Bulk Lot',
            'Package'
        ] as $saleUnitType)

            <option value="{{ $saleUnitType }}"
                {{ old('sale_unit_type') === $saleUnitType
                    ? 'selected'
                    : '' }}>

                {{ $saleUnitType }}

            </option>

        @endforeach

    </select>

    @error('sale_unit_type')
        <small class="text-danger">
            {{ $message }}
        </small>
    @enderror

    <small class="text-danger asset-step-error"></small>

</div>

                {{-- AMC --}}
                <div class="form-group">

                    <label>
                        Under AMC?
                        <span class="required">*</span>
                    </label>

                    <select name="under_amc"
                            id="under_amc">

                        <option value="">
                            Select
                        </option>

                        <option value="1"
                            {{ old('under_amc') === '1'
                                ? 'selected'
                                : '' }}>
                            Yes
                        </option>

                        <option value="0"
                            {{ old('under_amc') === '0'
                                ? 'selected'
                                : '' }}>
                            No
                        </option>

                    </select>

                    @error('under_amc')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-error"></small>

                </div>

                {{-- Warranty --}}
                <div class="form-group">

                    <label>
                        Warranty Available?
                        <span class="required">*</span>
                    </label>

                    <select name="warranty_available"
                            id="warranty_available">

                        <option value="">
                            Select
                        </option>

                        <option value="1"
                            {{ old('warranty_available') === '1'
                                ? 'selected'
                                : '' }}>
                            Yes
                        </option>

                        <option value="0"
                            {{ old('warranty_available') === '0'
                                ? 'selected'
                                : '' }}>
                            No
                        </option>

                    </select>

                    @error('warranty_available')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="text-danger asset-step-error"></small>

                </div>

            </div>

            <div class="card-footer">

                <button type="button"
                        class="back-btn"
                        id="backStep2">

                    <i class="fa-solid fa-arrow-left"></i>
                    Back

                </button>

                <button type="button"
                        class="continue-btn"
                        id="continueStep3">

                    Continue

                    <i class="fa-solid fa-arrow-right"></i>

                </button>

            </div>

        </div>

    </div>

</section>