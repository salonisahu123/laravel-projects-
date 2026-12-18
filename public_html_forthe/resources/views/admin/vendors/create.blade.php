@extends('admin.layouts.app')

@section('title', 'Create Vendor')

@push('css')
<link rel="stylesheet"
      href="{{ asset('admin/assets/css/vendor-create.css?v=4') }}">
@endpush

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Create Vendor',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Vendors', 'url' => route('vendors.index')],
        ['name' => 'Create Vendor']
    ]
])

<div class="vendor-admin-page">
    @include('admin.vendors.partials.form')
</div>

@endsection