@extends('layouts.app')
@section('title') Add Quotation @endsection

@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Quotations @endslot
    @slot('title') Add Quotation @endslot
@endcomponent

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Add Quotation</h4>
            </div>

            <div class="card-body">
                <form action="{{ route('quotations.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Client Name *</label>
                            <input type="text" name="client_name" class="form-control" value="{{ old('client_name') }}">
                            @error('client_name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Phone *</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                            @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Location</label>
                            <input type="text" name="location" class="form-control" value="{{ old('location') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Type *</label>
                            <select name="type" id="type" class="form-select">
                                <option value="">Select type</option>
                                <option value="service">Service</option>
                                <option value="product">Product</option>
                            </select>
                            @error('type') <small class="text-danger">{{ $message }}</small> @enderror

                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Quotation Value *</label>
                            <input type="number" step="0.01" name="quotation_value" id="quotation_value" class="form-control">
                            @error('quotation_value') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>GST (18%)</label>
                            <input type="text" id="gst" class="form-control" readonly>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Total Amount</label>
                            <input type="text" id="total" class="form-control" readonly>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Upload Quotation</label>
                            <input type="file" name="quotation_file" class="form-control">
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">Save Quotation</button>
                        <a href="{{ route('quotations.index') }}" class="btn btn-secondary">Back</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){

    $('#quotation_value').on('input', function() {
        let value = parseFloat($(this).val()) || 0;
        let gst = (value * 18) / 100;
        let total = value + gst;

        $('#gst').val(gst.toFixed(2));
        $('#total').val(total.toFixed(2));
    });

});
</script>
@endsection