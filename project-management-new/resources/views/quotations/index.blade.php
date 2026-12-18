@extends('layouts.app')
@section('title') Quotation Data @endsection
@section('content')
 @component('components.breadcrumb')
    @slot('li_1') Quotation @endslot
    @slot('title') Quotation Data @endslot
@endcomponent


@php
$permission = DB::table('permissions')->where('role_id',Auth::user()->role_id)->first();
@endphp

<div class="row">
    <div class="col-xl-12">
        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Quotation Table</h5>

                @if(Auth::user()->is_admin == 1 || Auth::user()->role_id == 1 || $permission->quotation_add == 2)
                    <a href="{{ route('quotations.create') }}" class="btn btn-primary">Add Quotation</a>
                @endif
            </div>

            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered dt-responsive nowrap table-striped align-middle"
                           id="quotation-table" style="width:100%">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Action</th>
                                <th>Client Name</th>
                                <th>Phone</th>
                                <th>Location</th>
                                <th>Type</th>
                                <th>Value</th>
                                <th>GST</th>
                                <th>Total</th>
                                <th>File</th>
                            </tr>
                        </thead>

                        <tbody>
                        @foreach($quotations as $index => $quotation)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <!-- View -->
                                    <a href="{{ route('quotations.show', $quotation->id) }}"
                                       class="btn btn-sm btn-info">
                                        <i class="ri-eye-line"></i>
                                    </a>

                                    <!-- Edit -->
                                    @if(Auth::user()->is_admin == 1 || $permission->quotation_edit == 2)
                                    <a href="{{ route('quotations.edit', $quotation->id) }}"
                                       class="btn btn-sm btn-warning">
                                        <i class="ri-pencil-line"></i>
                                    </a>
                                    @endif

                                    <!-- Delete -->
                                    @if(Auth::user()->is_admin == 1 || $permission->quotation_delete == 2)
                                    <form id="delete-form-{{ $quotation->id }}"
                                          action="{{ route('quotations.destroy', $quotation->id) }}"
                                          method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')

                                        <button type="button"
                                                class="btn btn-sm btn-danger sa-warning"
                                                data-id="{{ $quotation->id }}">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </form>
                                    @endif
                                </td>

                                <td>{{ $quotation->client_name }}</td>
                                <td>{{ $quotation->phone }}</td>
                                <td>{{ $quotation->location ?? '-' }}</td>
                                <td>{{ ucfirst($quotation->type) }}</td>
                                <td>{{ $quotation->quotation_value }}</td>
                                <td>{{ $quotation->gst_amount }}</td>
                                <td>{{ $quotation->total_amount }}</td>

                               <td>
                                @if($quotation->quotation_file)
                                    <a href="{{ asset('uploads/quotations/'.$quotation->quotation_file) }}"
                                    target="_blank"
                                    class="btn btn-sm btn-success">
                                    View
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            </tr>
                        @endforeach
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection
@section('script')
<script src="{{ asset('assets/js/quotation.js') }}"></script>
@endsection