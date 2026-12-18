@php
    $isEdit = isset($assetListing) && $assetListing;
@endphp

<form id="sellAssetForm"
      method="POST"
      enctype="multipart/form-data"
      action="{{ $isEdit
          ? route(
              'hotel-assets.asset-listings.update',
              $assetListing->id
          )
          : route(
              'hotel-assets.asset-listings.store'
          ) }}">

    @csrf

    @if($isEdit)
        @method('PUT')
    @endif

    @include('admin.hotel-assets.asset-listings.sell-asset.step-1-listing-type')
    @include('admin.hotel-assets.asset-listings.sell-asset.step-2-category')
    @include('admin.hotel-assets.asset-listings.sell-asset.step-3-core-details')
    @include('admin.hotel-assets.asset-listings.sell-asset.step-4-contact-details')

</form>

@include('admin.hotel-assets.asset-listings.sell-asset.scripts')