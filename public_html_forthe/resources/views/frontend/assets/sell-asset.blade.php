@extends('frontend.layouts.app')

@section('title', 'Sell Asset - Hospitality Asset Exchange')

@push('css')
<link rel="stylesheet" href="{{ asset('frontend/css/assets.css') }}?v={{ time() }}">
<link rel="stylesheet" href="{{ asset('frontend/css/asset-listing-steps.css') }}?v={{ time() }}">
@endpush

@section('content')

@include('frontend.assets.partials.navigation')

<div class="main-container py-4">
    @include('frontend.assets.partials.sell-asset.index')
</div>

@endsection
