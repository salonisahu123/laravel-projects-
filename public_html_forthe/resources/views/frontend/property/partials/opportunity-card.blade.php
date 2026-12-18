@php
    /*
    |--------------------------------------------------------------------------
    | Property image
    |--------------------------------------------------------------------------
    */

    $propertyImage = !empty($propertyListing->image)
        ? asset(ltrim($propertyListing->image, '/'))
        : null;

    /*
    |--------------------------------------------------------------------------
    | Main listing information
    |--------------------------------------------------------------------------
    */

    $propertyTitle = $propertyListing->property_title
        ?: 'Hospitality Opportunity';

    $categoryName = $propertyListing->category?->name;

    $themeName = $propertyListing->theme?->name;

    $dealModel = $propertyListing->deal_model;

    $dealBand = $propertyListing->indicative_deal_band;

    /*
    |--------------------------------------------------------------------------
    | Keys / Land Area
    |--------------------------------------------------------------------------
    | Example:
    | 24 Key, 34 Key
    | will become:
    | ['24 Key', '34 Key']
    |--------------------------------------------------------------------------
    */

    $propertyKeys = collect(
        preg_split(
            '/\s*,\s*/',
            (string) $propertyListing->keys_or_land_area,
            -1,
            PREG_SPLIT_NO_EMPTY
        )
    )
        ->map(fn ($value) => trim($value))
        ->filter();

    /*
    |--------------------------------------------------------------------------
    | Property label / score
    |--------------------------------------------------------------------------
    */

    $scoreLabel = $propertyListing->labels->first();

    $scoreNumber = null;
    $scoreStatus = null;

    if ($scoreLabel) {
        $scoreParts = preg_split(
            '/\s+/',
            trim($scoreLabel->name),
            2
        );

        $scoreNumber = $scoreParts[0] ?? null;
        $scoreStatus = $scoreParts[1] ?? null;
    }

    /*
    |--------------------------------------------------------------------------
    | Location
    |--------------------------------------------------------------------------
    */

    $cityName = $propertyListing->city;

    $districtName = $propertyListing->district?->name;

    $stateName = $propertyListing->stateRelation?->name;

    /*
    |--------------------------------------------------------------------------
    | Card description
    |--------------------------------------------------------------------------
    */

    $description = trim(
        strip_tags(
            $propertyListing->public_teaser
                ?? $propertyListing->listing_notes
                ?? ''
        )
    );

    /*
    |--------------------------------------------------------------------------
    | Access information
    |--------------------------------------------------------------------------
    */

    $accessIcon = 'fa-solid fa-lock-open';
    $accessText = 'Public preview available';
    $buttonText = 'View Details';

    if (
        $propertyListing->is_nda_required ||
        $propertyListing->access_type === 'nda_required'
    ) {
        $accessIcon = 'fa-solid fa-lock';

        $accessText = 'NDA required for complete investment details';

        $buttonText = 'Request Access';

    } elseif (
        $propertyListing->access_type === 'advisor_approval'
    ) {
        $accessIcon = 'fa-solid fa-user-shield';

        $accessText = 'Advisor-screened access only';

        $buttonText = 'Request Access';

    } elseif (!$propertyListing->public_preview_allowed) {
        $accessIcon = 'fa-solid fa-lock';

        $accessText = 'Access available after approval';

        $buttonText = 'Request Access';
    }

    $isOffMarket = (
        $propertyListing->confidentiality_level === 'Off-market' ||
        strtolower($propertyListing->confidentiality_level ?? '') === 'off-market'
    );
@endphp

<article class="opportunity-card property-opportunity-card">

    <div class="card-top property-card-cover"
         @if($propertyImage)
             style="
                background-image:
                    linear-gradient(
                        rgba(7, 48, 40, 0.78),
                        rgba(7, 48, 40, 0.86)
                    ),
                    url('{{ $propertyImage }}');
             "
         @endif>

        <div class="top-content">

          @if($dealModel || $themeName)

            <span class="category">
        
                @if($dealModel)
                    {{ $dealModel }}
                @endif
        
                @if($dealModel && $themeName)
                    ·
                @endif
        
                @if($themeName)
                    {{ $themeName }}
                @endif
        
            </span>
        
        @endif

            @if($categoryName)

                <span class="property-top-category">

                    <i class="fa-solid fa-building"></i>

                    {{ $categoryName }}

                </span>

            @endif

            <h3 class="card-title">
                {{ $propertyTitle }}
            </h3>

            @if($cityName || $districtName || $stateName)

                <div class="location">

                    <i class="fa-solid fa-location-dot"></i>

                    <span>

                       @if($cityName)
                            {{ $cityName }}
                        @endif
                        
                        @if($cityName && $districtName)
                            ·
                        @endif
                        
                        @if($districtName)
                            {{ $districtName }}
                        @endif
                        
                        @if(($cityName || $districtName) && $stateName)
                            ·
                        @endif
                        
                        @if($stateName)
                            {{ $stateName }}
                        @endif

                    </span>

                </div>

            @endif

        </div>

        @if($scoreNumber || $scoreStatus)

            <div class="score-box">

                @if($scoreNumber)

                    <span class="score-number">
                        {{ $scoreNumber }}
                    </span>

                @endif

                @if($scoreStatus)

                    <span class="score-status">
                        {{ $scoreStatus }}
                    </span>

                @endif

            </div>

        @endif

    </div>

    <div class="card-body">

        {{-- Verification badges --}}
        @if(
            $propertyListing->is_document_verified ||
            $propertyListing->is_owner_verified ||
            $propertyListing->is_insight_verified ||
            $propertyListing->is_nda_required ||
            $isOffMarket
        )

            <div class="verification-row">

                @if($propertyListing->is_document_verified)

                    <span class="badge badge-verified">

                        <i class="fa-regular fa-file-lines"></i>

                        Documents Verified

                    </span>

                @endif

                @if($propertyListing->is_owner_verified)

                    <span class="badge badge-gold">

                        <i class="fa-regular fa-user"></i>

                        Owner Verified

                    </span>

                @endif

                @if($propertyListing->is_insight_verified)

                    <span class="badge badge-verified">

                        <i class="fa-regular fa-circle-check"></i>

                        Insight Verified

                    </span>

                @endif

                @if($propertyListing->is_nda_required)

                    <span class="badge badge-gold">

                        <i class="fa-solid fa-lock"></i>

                        NDA Required

                    </span>

                @endif

                @if($isOffMarket)

                    <span class="badge badge-offmarket">

                        <i class="fa-solid fa-eye-slash"></i>

                        Off-Market

                    </span>

                @endif

            </div>

        @endif

        {{-- Dynamic property information --}}
        @if(
            $propertyKeys->isNotEmpty() ||
            $dealBand
        )
        
            <div class="feature-row">
        
                @foreach($propertyKeys as $propertyKey)
        
                    <span class="badge badge-neutral">
                        {{ $propertyKey }}
                    </span>
        
                @endforeach
        
                @if($dealBand)
        
                    <span class="badge badge-neutral">
                        {{ $dealBand }}
                    </span>
        
                @endif
        
            </div>
        
        @endif

        <p class="description">

            @if($description)

               {{ \Illuminate\Support\Str::limit($description, 95) }}

            @else

                Hospitality investment opportunity available for
                verified buyers, investors and operators.

            @endif

        </p>

        <div class="access-info">

            <i class="{{ $accessIcon }}"></i>

            <span>
                {{ $accessText }}
            </span>

        </div>

        <div class="card-divider"></div>

        <div class="card-footer">

            <span class="decision-score">
                Owner Decision Score
            </span>

<a href="javascript:void(0);"
   class="card-button open-request-modal"
   data-id="{{ $propertyListing->id }}"
   data-title="{{ $propertyTitle }}">

    {{ $buttonText }}

    <i class="fa-solid fa-arrow-right"></i>

</a>

        </div>

    </div>

</article>

