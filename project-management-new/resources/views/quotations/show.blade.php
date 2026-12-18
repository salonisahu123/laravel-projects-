@extends('layouts.app')

@section('title')
    Quotation Details
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/testing.css') }}">
@endsection

@section('content')


@php
$permission = DB::table('permissions')->where('role_id',Auth::user()->role_id)->first();
@endphp

<!--<div class="profile-foreground position-relative mx-n4 mt-n4">-->
<!--    <div class="profile-wid-bg">-->
        <!-- <img src="{{ URL::asset('build/images/profile-bg.jpg') }}" class="profile-wid-img" /> -->
<!--    </div>-->
<!--</div>-->

<div class="pt-4 mb-4 pb-lg-4 profile-wrapper">
    <div class="row g-4">

        <div class="col">
            <div class="p-2">
                <h3 class="text-dark mb-1">
                    {{ $quotation->client_name }}
                </h3>

                <p class="text-dark text-opacity-75">
                    {{ ucfirst($quotation->type) }} Quotation
                </p>

                <div class="hstack text-dark-50 gap-3">
                    <div>
                        <i class="ri-phone-line me-1"></i>
                        {{ $quotation->phone }}
                    </div>

                    <div>
                        <i class="ri-map-pin-line me-1"></i>
                        {{ $quotation->location ?? 'Not Set' }}
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<div class="row">
    <div class="col-lg-12">

        <div class="card">
            <div class="card-body">

                <h5 class="card-title mb-3">Quotation Details</h5>

                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <th>Client Name:</th>
                            <td>{{ $quotation->client_name }}</td>
                        </tr>

                        <tr>
                            <th>Phone:</th>
                            <td>{{ $quotation->phone }}</td>
                        </tr>

                        <tr>
                            <th>Location:</th>
                            <td>{{ $quotation->location ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Type:</th>
                            <td>{{ ucfirst($quotation->type) }}</td>
                        </tr>

                        <tr>
                            <th>Quotation Value:</th>
                            <td>{{ $quotation->quotation_value }}</td>
                        </tr>

                        <tr>
                            <th>GST (18%):</th>
                            <td>{{ $quotation->gst_amount }}</td>
                        </tr>

                        <tr>
                            <th>Total Amount:</th>
                            <td><b>{{ $quotation->total_amount }}</b></td>
                        </tr>

                        <tr>
                            <th>File:</th>
                            <td>
                                @if($quotation->quotation_file)
                                    <a href="{{ asset('uploads/quotations/'.$quotation->quotation_file) }}" target="_blank">
                                        View File
                                    </a>
                                @else
                                    No File
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <th>Created At:</th>
                            <td>{{ $quotation->created_at->format('d M Y') }}</td>
                        </tr>
                    </tbody>
                </table>

            </div>
        </div>

        <div class="text-end mt-3">
            <a href="{{ route('quotations.index') }}" class="btn btn-secondary">
                Back
            </a>

            @if(Auth::user()->is_admin == 1 || $permission->quotation_edit == 2)
                <a href="{{ route('quotations.edit', $quotation->id) }}" class="btn btn-success">
                    Edit
                </a>
            @endif
        </div>

    </div>
</div>

@endsection
@section('script')
<script src="{{ asset('assets/js/testing.js') }}"></script>
@endsection