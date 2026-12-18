@extends('layouts.app')
@section('title') Lead Opportunities @endsection

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/lead.css') }}">
@endsection

@section('content')
@component('components.breadcrumb')
@slot('li_1') Leads @endslot
@slot('title') Lead Opportunities @endslot
@endcomponent
@php

$permission = DB::table('permissions')->where('role_id',Auth::user()->role_id)->first();
@endphp
<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <!--<div class="card-header d-flex justify-content-between align-items-center">-->
            <!--    <h5 class="card-title mb-0">Lead Opportunities</h5>-->
            <!--    <a href="" class="btn btn-primary">Add Converted Lead</a>-->
            <!--</div>-->

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped dt-responsive nowrap align-middle" id="conversion-table" style="width:100%">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Lead Name</th>
                                <th>Phone no</th>
                                <th>Converted By</th>
                                <th>Status</th>
                                <th>Converted Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                       
                        @if(Auth::user()->is_admin == 'ADM' || $permission->all_opportunity_view == 2 || $permission->opportunity_show == 2)
                        <tbody>
                            @foreach($conversions as $index => $conversion)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $conversion->lead->name ?? 'N/A' }}</td>
                                <td>{{ $conversion->lead->phone	 ?? 'N/A' }}</td>
                                <td>{{ $conversion->user->name ?? 'N/A' }}</td>
                                <td>
                                    @php
                                    $status = strtolower($conversion->status);
                                    $badgeClass = match($status) {
                                    'won' => 'success',
                                    'pending' => 'warning',
                                    'lost' => 'danger',
                                    default => 'secondary'
                                    };
                                    @endphp
                                    <span class="badge bg-{{ $badgeClass }}">{{ ucfirst($status) }}</span>
                                </td>

                                <td>{{ \Carbon\Carbon::parse($conversion->created_at)->format('d-m-Y, h:i A') }}</td>

                                <td>
                                    <a href="{{ route('lead_quotations.show', $conversion->id) }}" class="btn btn-sm btn-info" title="View">
                                        <i class="ri-eye-line"></i>
                                    </a>

                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        @endif
                    </table>
                </div> <!-- end table responsive -->
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('assets/js/lead.js') }}"></script>
@endsection