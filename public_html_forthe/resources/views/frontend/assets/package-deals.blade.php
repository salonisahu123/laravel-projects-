@extends('frontend.layouts.app')

@section('title', 'Package Deals - Hospitality Asset Exchange')

@push('css')
<link rel="stylesheet" href="{{ asset('frontend/css/assets.css') }}?v={{ time() }}">
@endpush

@section('content')

@include('frontend.assets.partials.navigation')

<div class="main-container py-4">
    @include('frontend.assets.partials.package-deals')
</div>

@endsection
