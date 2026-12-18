<article class="opportunity-card asset-opportunity-card">

    {{-- Image header --}}
    <div
        class="card-top asset-card-cover"
        @if($assetListing->display_image)
            style="
                background-image:
                    linear-gradient(
                        rgba(8, 53, 44, 0.74),
                        rgba(8, 53, 44, 0.88)
                    ),
                    url('{{ $assetListing->display_image }}');
            "
        @endif
    >

        <div class="top-content">

            @if($assetListing->category?->name)
                <span class="category">
                    {{ $assetListing->category->name }}
                </span>
            @endif

            <div class="asset-placeholder-icon">
                <i class="{{ $assetListing->fallback_icon }}"></i>
            </div>

        </div>

        @if($assetListing->score_number || $assetListing->score_status)
            <div class="score-box">
                @if($assetListing->score_number)
                    <span class="score-number">
                        {{ $assetListing->score_number }}
                    </span>
                @endif

                @if($assetListing->score_status)
                    <span class="score-status">
                        {{ $assetListing->score_status }}
                    </span>
                @endif
            </div>
        @endif

    </div>

    <div class="card-body">

        {{-- Subcategory --}}
        @if($assetListing->subcategory?->name)
            <span class="asset-type-label">
                {{ $assetListing->subcategory->name }}
            </span>
        @endif

        {{-- Asset title --}}
        <h3 class="asset-card-title">
            {{ $assetListing->asset_title }}
        </h3>

        {{-- Brand, model, level and year --}}
        @if($assetListing->specification_text)
            <p class="asset-specification">
                {{ $assetListing->specification_text }}
            </p>
        @endif

        {{-- Condition, asset type and verification --}}
        @if(
            $assetListing->condition ||
            $assetListing->assetType?->name ||
            $assetListing->is_document_verified ||
            $assetListing->is_inspection_verified
        )
            <div class="verification-row asset-badge-row">
                @if($assetListing->condition)
                    <span class="badge badge-condition">
                        <i class="fa-solid fa-circle-check"></i>
                        {{ $assetListing->condition }}
                    </span>
                @endif

                @if($assetListing->assetType?->name)
                    <span class="badge badge-neutral">
                        {{ $assetListing->assetType->name }}
                    </span>
                @endif

                @if($assetListing->is_document_verified)
                    <span class="badge badge-verified">
                        <i class="fa-solid fa-circle-check"></i>
                        Docs Verified
                    </span>
                @endif

                @if($assetListing->is_inspection_verified)
                    <span class="badge badge-verified">
                        <i class="fa-solid fa-circle-check"></i>
                        Inspection Verified
                    </span>
                @endif
            </div>
        @endif

        {{-- Inspection, transport, AMC and warranty --}}
        @if(
            $assetListing->is_inspection_available ||
            $assetListing->is_transport_available ||
            $assetListing->under_amc ||
            $assetListing->warranty_available
        )
            <div class="feature-row asset-badge-row">
                @if($assetListing->is_inspection_available)
                    <span class="badge badge-neutral">
                        Inspection
                    </span>
                @endif

                @if($assetListing->is_transport_available)
                    <span class="badge badge-neutral">
                        Transport
                    </span>
                @endif

                @if($assetListing->under_amc)
                    <span class="badge badge-neutral">
                        AMC
                    </span>
                @endif

                @if($assetListing->warranty_available)
                    <span class="badge badge-neutral">
                        Warranty
                    </span>
                @endif
            </div>
        @endif

        {{-- Quantity and location --}}
        @if($assetListing->quantity_text || $assetListing->formatted_location)
            <div class="feature-row asset-information-row">
                @if($assetListing->quantity_text)
                    <span class="badge badge-neutral">
                        Qty: {{ $assetListing->quantity_text }}
                    </span>
                @endif

                @if($assetListing->formatted_location)
                    <span class="badge badge-neutral">
                        <i class="fa-solid fa-location-dot"></i>
                        {{ $assetListing->formatted_location }}
                    </span>
                @endif
            </div>
        @endif

        <div class="asset-card-spacer"></div>

        {{-- Price --}}
        <div class="asset-price-line">
            <strong class="price-main-text">{{ $assetListing->price_main_text }}</strong>@if($assetListing->sub_price_text) <span class="price-sub-text">· {{ $assetListing->sub_price_text }}</span>@endif
        </div>

        <div class="card-divider"></div>

        <div class="card-footer asset-card-footer">
            <span class="asset-sale-label">
                {{ $assetListing->sale_label }}
            </span>

            <a href="javascript:void(0);"
               class="card-button enquireBtn"
               data-id="{{ $assetListing->id }}"
               data-title="{{ $assetListing->asset_title }}">
                <span>Enquire / Inspect</span>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

    </div>

</article>
