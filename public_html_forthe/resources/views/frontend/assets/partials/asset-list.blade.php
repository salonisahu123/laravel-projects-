@if($assetListings->count() > 0)

    @foreach($assetListings as $assetListing)

        @include(
            'frontend.assets.partials.asset-card',
            [
                'assetListing' => $assetListing
            ]
        )

    @endforeach

@else

    <div class="asset-empty-state">
        No assets found.
    </div>

@endif