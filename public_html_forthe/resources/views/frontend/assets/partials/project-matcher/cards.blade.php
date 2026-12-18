<div class="opportunities-grid" id="assetOpportunityResults">
    @include('frontend.assets.partials.asset-list', [
        'assetListings' => $assetListings
    ])
</div>

@include('frontend.assets.partials.enquiry-modal')