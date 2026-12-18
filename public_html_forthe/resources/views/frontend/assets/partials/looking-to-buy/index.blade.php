@extends('frontend.layouts.app')

@section('title', 'Looking To Buy — Hospitality Asset Exchange')

@push('css')
<link rel="stylesheet" href="{{ asset('frontend/css/assets.css') }}?v={{ time() }}">
<link rel="stylesheet" href="{{ asset('frontend/css/register-interest.css') }}?v={{ time() }}">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
@endpush

@section('content')

{{-- Luxury Hero Banner & Sticky Pill Navigation --}}
@include('frontend.assets.partials.navigation')

{{-- Custom Looking to Buy Typography & Style Tokens (Matching subsidyy.blade.php) --}}
@include('frontend.assets.partials.looking-to-buy.css')

<section class="register-interest-page">

<div class="container">

    {{-- Page Header (Exact Screenshot 2 Hierarchy) --}}
    @include('frontend.assets.partials.looking-to-buy.header')

    {{-- Progress Lines (3 Steps) --}}
    <div class="ri-progress">
        <div class="progress-line active" id="prog-line-1"></div>
        <div class="progress-line" id="prog-line-2"></div>
        <div class="progress-line" id="prog-line-3"></div>
    </div>

    {{-- Form Card --}}
    <div class="ri-card">

        <form id="lookingToBuyForm" action="{{ Route::has('looking-to-buy.store') ? route('looking-to-buy.store') : (Route::has('frontend.asset.looking-to-buy.store') ? route('frontend.asset.looking-to-buy.store') : '#') }}" method="POST" novalidate>
            @csrf

            @include('frontend.assets.partials.looking-to-buy.step1')

            @include('frontend.assets.partials.looking-to-buy.step2')

            @include('frontend.assets.partials.looking-to-buy.step3')

        </form>

    </div>

</div>

</section>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
@include('frontend.assets.partials.looking-to-buy.script')
@endpush

@endsection
