@extends('frontend.layouts.app')

@section('title', 'Hospitality Project Matcher & Capex Procurement')

@push('css')
<link rel="stylesheet" href="{{ asset('frontend/css/assets.css') }}?v={{ time() }}">
@endpush

@section('content')

{{-- Luxury Hero Banner & Sticky Secondary Navigation Bar (Exact Match to Screenshot 1) --}}
@include('frontend.assets.partials.navigation')

{{-- Project Matcher Luxury Stylesheet & Variables (Exact Match to subsidyy.blade.php) --}}
@include('frontend.assets.partials.project-matcher.css')

<section class="matcher-page">

    <div class="matcher-container">

        {{-- Page Header (Exact Match to Screenshot 2) --}}
        @include('frontend.assets.partials.project-matcher.hero')

        {{-- Dropdown Filters Bar --}}
        @include('frontend.assets.partials.project-matcher.filter')

        {{-- Domain & Status Chips Bar --}}
        @include('frontend.assets.partials.project-matcher.chips')

        {{-- Matched Opportunity Cards --}}
        @include('frontend.assets.partials.project-matcher.cards')

    </div>

</section>

{{-- Interactive Filter Scripts --}}
@include('frontend.assets.partials.project-matcher.script')

@endsection
