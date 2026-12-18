@extends('admin.layouts.app')

@section('title', 'Client Details')

@push('css')
<link rel="stylesheet" href="{{ asset('admin/assets/css/client.css') }}">
@endpush

@php use App\Helpers\PermissionHelper; @endphp

@if(
    PermissionHelper::hasPermission('Client Management', 'view_all') ||
    PermissionHelper::hasPermission('Client Management', 'view_own')
)

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Client Details',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['name' => 'Clients', 'url' => route('admin.clients.index')],
        ['name' => 'Details']
    ]
])

<div class="content-wrapper">

    {{-- HEADER --}}
    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center">

            <div>
                <h4 class="mb-1">{{ $client->name }}</h4>
                <small class="text-muted">
                    {{ $client->company->name ?? '-' }}
                </small>
            </div>

            <a href="{{ route('admin.clients.index') }}" class="btn btn-dark">
                ← Back
            </a>

        </div>
    </div>

    {{-- TABS --}}
    <div class="card">
        <div class="card-body">

<ul class="nav nav-tabs" id="clientTabs">

    <li class="nav-item">
        <a class="nav-link active" data-toggle="tab" href="#overview">
            Overview
        </a>
    </li>

    @if(
    PermissionHelper::hasPermission('Projects', 'view_all') ||
    PermissionHelper::hasPermission('Projects', 'view_own')
    )
    <li class="nav-item">
        <a class="nav-link" data-toggle="tab" href="#projects">
            Projects
        </a>
    </li>
    @endif

    @if(
    PermissionHelper::hasPermission('Document Management', 'view_all') ||
    PermissionHelper::hasPermission('Document Management', 'view_own')
    )
    <li class="nav-item">
        <a class="nav-link" data-toggle="tab" href="#documents">
            Documents
        </a>
    </li>
    @endif

    <!--<li class="nav-item">-->
    <!--    <a class="nav-link" data-toggle="tab" href="#messages">-->
    <!--        Messages-->
    <!--    </a>-->
    <!--</li>-->

    <!--<li class="nav-item">-->
    <!--    <a class="nav-link" data-toggle="tab" href="#activity">-->
    <!--        Activity-->
    <!--    </a>-->
    <!--</li>-->

</ul>

            <div class="tab-content mt-3">

                @include('admin.clients.partials.overview')
                @include('admin.clients.partials.projects')
                @include('admin.clients.partials.documents')
                @include('admin.clients.partials.messages')
                <!--@include('admin.clients.partials.activity')-->

            </div>

        </div>
    </div>

</div>

@endsection

@endif

@push('scripts')
<script>
$(document).ready(function () {
    $('#clientTabs a').on('click', function (e) {
        e.preventDefault();
        $(this).tab('show');
    });
});
</script>
@endpush