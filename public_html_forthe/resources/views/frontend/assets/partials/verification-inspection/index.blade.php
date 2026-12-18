@extends('frontend.layouts.app')

@section('title','Verification & Inspection')

@push('css')
<link rel="stylesheet" href="{{ asset('frontend/css/assets.css') }}?v={{ time() }}">
@endpush

@section('content')

@include('frontend.assets.partials.navigation')

@include('frontend.assets.partials.verification-inspection.css')

<section class="verification-page">

    <div class="verification-container">

        @include('frontend.assets.partials.verification-inspection.hero')

        @include('frontend.assets.partials.verification-inspection.levels')

        @include('frontend.assets.partials.verification-inspection.questions')

    </div>

</section>

@include('frontend.assets.partials.verification-inspection.script')

@endsection