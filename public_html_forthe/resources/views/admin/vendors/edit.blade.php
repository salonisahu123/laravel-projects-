@extends('admin.layouts.app')

@section('title', 'Edit Vendor')

@push('css')
<link rel="stylesheet"
      href="{{ asset('admin/assets/css/vendor-create.css?v=4') }}">
@endpush

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Edit Vendor',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Vendors', 'url' => route('vendors.index')],
        ['name' => $vendor->company_name ?? 'Edit Vendor']
    ]
])

<div class="vendor-admin-page">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h4 class="mb-1">
                Edit Vendor
            </h4>

            <p class="text-muted mb-0">
                Update vendor profile, documents and account details.
            </p>
        </div>

        <div class="d-flex gap-2">

            <a href="{{ route('vendors.show', $vendor) }}"
               class="btn btn-light border">
                <i class="fa-regular fa-eye me-1"></i>
                View
            </a>

            <a href="{{ route('vendors.index') }}"
               class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left me-1"></i>
                Back
            </a>

        </div>

    </div>

    @include('admin.vendors.partials.form', [
        'vendor' => $vendor
    ])

</div>

@endsection