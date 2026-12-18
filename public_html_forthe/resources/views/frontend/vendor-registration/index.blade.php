
@extends('frontend.layouts.app')

@section('title', 'Vendor Registration')

@section('content')

    @include('frontend.vendor-registration.partials.hero')

    @include('frontend.vendor-registration.partials.early-benefits')

    @include('frontend.vendor-registration.partials.profile-strength')

    @include('frontend.vendor-registration.partials.category-section')

    @include('frontend.vendor-registration.partials.workbook')

    @include('frontend.vendor-registration.partials.form')
    
    @include('frontend.vendor-registration.partials.stage')
    
     @include('frontend.vendor-registration.partials.workcare-about')
          @include('frontend.vendor-registration.partials.faq')
          
           @include('frontend.vendor-registration.partials.bottomfooter')
        

@endsection

