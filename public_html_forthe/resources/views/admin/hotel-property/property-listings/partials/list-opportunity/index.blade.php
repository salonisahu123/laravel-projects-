@php
    $isEdit = isset($propertyListing) && $propertyListing->exists;
@endphp

<section class="tab-content active"
         id="list-opportunity">

    <form id="propertyListingForm"
          method="POST"
          enctype="multipart/form-data"
          action="{{ $isEdit
              ? route(
                    'hotel-property.property-listings.update',
                    $propertyListing
                )
              : route(
                    'hotel-property.property-listings.store'
                ) }}">

        @csrf

        @if($isEdit)
            @method('PUT')
        @endif

        @include(
            'admin.hotel-property.property-listings.partials.list-opportunity.step-1-type'
        )

        @include(
            'admin.hotel-property.property-listings.partials.list-opportunity.step-2-role'
        )

        @include(
            'admin.hotel-property.property-listings.partials.list-opportunity.step-3-core-details'
        )

        @include(
            'admin.hotel-property.property-listings.partials.list-opportunity.step-4-contact-permissions'
        )

    </form>

</section>