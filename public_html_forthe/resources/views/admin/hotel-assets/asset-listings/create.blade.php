@extends('admin.layouts.app')

@section('title', 'Add Asset Listing')

@section('content')

    @include('admin.partials.breadcrumb', [
        'title' => 'Add Asset Listing',
        'breadcrumb' => [
            [
                'name' => 'Dashboard',
                'url' => route('dashboard')
            ],
            [
                'name' => 'Asset Listings',
                'url' => route(
                    'hotel-assets.asset-listings.index'
                )
            ],
            [
                'name' => 'Add Asset Listing'
            ]
        ]
    ])

    <link rel="stylesheet"
          href="{{ asset('frontend/css/asset-listing-steps.css') }}?v={{ time() }}">

    <div class="container-fluid">

        @include(
            'admin.hotel-assets.asset-listings.sell-asset.index'
        )

    </div>

@endsection