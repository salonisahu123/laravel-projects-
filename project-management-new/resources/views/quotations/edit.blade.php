@extends('layouts.app')

@section('title') Edit Quotation @endsection
@section('css')
<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
<link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" rel="stylesheet" />
<link href="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Quotations @endslot
    @slot('title') Edit Quotation @endslot
@endcomponent
<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Edit Quotation</h4>
            </div>

            <div class="card-body">
                <form action="{{ route('quotations.update', $quotation->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Client Name *</label>
                            <input type="text" name="client_name"
                                   class="form-control @error('client_name') is-invalid @enderror"
                                   value="{{ old('client_name', $quotation->client_name) }}">
                            @error('client_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Phone *</label>
                            <input type="text" name="phone"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   value="{{ old('phone', $quotation->phone) }}">
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Location</label>
                            <input type="text" name="location"
                                   class="form-control"
                                   value="{{ old('location', $quotation->location) }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Type *</label>
                            <select name="type" class="form-control">
                                <option value="service" {{ $quotation->type == 'service' ? 'selected' : '' }}>Service</option>
                                <option value="product" {{ $quotation->type == 'product' ? 'selected' : '' }}>Product</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Quotation Value *</label>
                            <input type="number" step="0.01" name="quotation_value" id="quotation_value"
                                   class="form-control"
                                   value="{{ old('quotation_value', $quotation->quotation_value) }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>GST (18%)</label>
                            <input type="number" step="0.01" name="gst_amount" id="gst_amount"
                                   class="form-control"
                                   value="{{ old('gst_amount', $quotation->gst_amount) }}" readonly>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Total Amount</label>
                            <input type="number" step="0.01" name="total_amount" id="total_amount"
                                   class="form-control"
                                   value="{{ old('total_amount', $quotation->total_amount) }}" readonly>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Upload Quotation</label>
                            <input type="file" name="quotation_file" class="form-control">

                            @if($quotation->quotation_file)
                                <a href="{{ asset('uploads/quotations/'.$quotation->quotation_file) }}" target="_blank">
                                    View File
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="text-end">
                        <button class="btn btn-primary">Update</button>
                        <a href="{{ route('quotations.index') }}" class="btn btn-secondary">Back</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    function calculateGST() {
        let value = parseFloat(document.getElementById('quotation_value').value) || 0;
        let gst = value * 0.18;
        let total = value + gst;

        document.getElementById('gst_amount').value = gst.toFixed(2);
        document.getElementById('total_amount').value = total.toFixed(2);
    }

    document.getElementById('quotation_value').addEventListener('input', calculateGST);

    // Initial calculation (for edit)
    calculateGST();
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>

  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
   <script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('ri-eye-line', 'fa-eye');
            toggleIcon.classList.add('ri-eye-off-line', 'fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('ri-eye-off-line', 'fa-eye-slash');
            toggleIcon.classList.add('ri-eye-line', 'fa-eye');
        }
    }
</script>
<script>
    $(document).ready(function() {
        $('select.select2').select2({
            placeholder: "-- Select Role --",
            allowClear: true,
            width: '100%'
        });
    });
</script>

<script>
    document.getElementById('imageInput').addEventListener('change', function(event) {
        const [file] = this.files;
        if (file) {
            const preview = document.getElementById('previewImage');
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'inline-block';
            preview.onload = function() {
                URL.revokeObjectURL(preview.src); // memory cleanup
            }
        }
    });
</script>

@endsection