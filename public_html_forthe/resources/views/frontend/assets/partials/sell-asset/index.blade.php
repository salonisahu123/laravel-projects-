<form
    id="sellAssetForm"
    method="POST"
    enctype="multipart/form-data"
    action="{{ route('frontend.asset-listings.store') }}">

    @csrf

    @include(
        'frontend.assets.partials.sell-asset.step-1-listing-type'
    )

    @include(
        'frontend.assets.partials.sell-asset.step-2-category'
    )

    @include(
        'frontend.assets.partials.sell-asset.step-3-core-details'
    )

    @include(
        'frontend.assets.partials.sell-asset.step-4-contact-details'
    )

</form>

@if(auth()->check() && !$isAssetRoleEligible)

    <form action="{{ route('logout') }}"
          method="POST"
          id="assetSwitchAccountForm"
          style="display:none;">

        @csrf

        <input type="hidden"
               name="redirect"
               value="{{ route('frontend.asset.marketplace') }}">

    </form>

@endif

@include(
    'frontend.assets.partials.sell-asset.scripts'
)