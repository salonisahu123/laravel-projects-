@if($propertyListings->count() > 0)

    @foreach($propertyListings as $propertyListing)

        @include(
            'frontend.property.partials.opportunity-card',
            [
                'propertyListing' => $propertyListing
            ]
        )

    @endforeach

@else

    <div class="no-opportunities">
        No opportunities found.
    </div>

@endif