@extends('admin.layouts.app')

@section('title', 'Add Client')

@php
use App\Helpers\PermissionHelper;
@endphp

@section('content')

@include('admin.partials.breadcrumb', [
'title' => 'Add Client',
'breadcrumb' => [
['name' => 'Dashboard', 'url' => route('admin.dashboard')],
['name' => 'Clients', 'url' => route('admin.clients.index')],
['name' => 'Add Client']
]
])

@if(PermissionHelper::hasPermission('Client Management', 'add'))

<div class="content-wrapper">

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <form action="{{ route('admin.clients.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">

                    {{-- ================= USER INFO ================= --}}

                    <div class="col-12 mb-2">
                        <h5 class="text-dark">Client Login Details</h5>
                        <hr>
                    </div>

                    {{-- NAME --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter full name" value="{{ old('name') }}">
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- EMAIL --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter email" value="{{ old('email') }}">
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- MOBILE --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Mobile</label>
                        <input type="text" name="mobile" class="form-control" placeholder="Enter mobile" value="{{ old('mobile') }}">
                        @error('mobile') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- PASSWORD --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Password</label>

                        <div class="input-group">
                            <input type="password"
                                name="password"
                                id="password"
                                class="form-control"
                                placeholder="Enter Password">

                            <span class="input-group-text"
                                onclick="togglePassword('password', this)"
                                style="cursor:pointer;">
                                <i class="fa fa-eye"></i>
                            </span>
                        </div>

                        @error('password')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- CONFIRM PASSWORD --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Confirm Password</label>

                        <div class="input-group">
                            <input type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                class="form-control"
                                placeholder="Confirm Password">

                            <span class="input-group-text"
                                onclick="togglePassword('password_confirmation', this)"
                                style="cursor:pointer;">
                                <i class="fa fa-eye"></i>
                            </span>
                        </div>

                        @error('password_confirmation')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- STATUS --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Status</label>
                        <select name="is_active" class="form-control">
                            <option value="1" {{ old('is_active','1') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    {{-- CLIENT IMAGE --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Client Image</label>

                        <input type="file" name="image" class="form-control" id="imageInput" accept="image/*">

                        @error('image')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror

                        {{-- IMAGE PREVIEW --}}
                        <img id="imagePreview"
                            src=""
                            style="display:none; width:80px; height:80px; margin-top:10px; border-radius:10px; object-fit:cover; border:1px solid #ddd;">
                    </div>

                    {{-- ================= COMPANY INFO ================= --}}

                    <div class="col-12 mt-3 mb-2">
                        <h5 class="text-dark">Company Details</h5>
                        <hr>
                    </div>

                    {{-- COMPANY NAME --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Company Name</label>
                        <input type="text" name="company_name" class="form-control" placeholder="Enter company name" value="{{ old('company_name') }}">
                        @error('company_name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- CIN --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">CIN</label>
                        <input type="text" name="cin" class="form-control" placeholder="Company CIN" value="{{ old('cin') }}">
                        @error('cin')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- GSTIN --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">GSTIN</label>
                        <input type="text" name="gstin" class="form-control" placeholder="GST Number" value="{{ old('gstin') }}">
                        @error('gstin')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- CONTACT EMAIL --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Contact Email</label>
                        <input type="email" name="contact_email" class="form-control" placeholder="Enter your email" value="{{ old('contact_email') }}">
                        @error('contact_email')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    {{-- STATE --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">State</label>
                        <input type="text" name="state" class="form-control" value="{{ old('state','Madhya Pradesh') }}">
                        @error('state')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- DISTRICT --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">District</label>
                        <input type="text" name="district" class="form-control" placeholder="Enter district" value="{{ old('district') }}">
                        @error('district')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- INDUSTRY TYPE --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Industry Type</label>
                        <input type="text" name="industry_type" class="form-control" placeholder="Mining, Pharma, etc" value="{{ old('industry_type') }}">
                        @error('industry_type')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- CONTACT PERSON --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Contact Person</label>
                        <input type="text" name="contact_person" class="form-control" placeholder="Enter contact person name" value="{{ old('contact_person') }}">
                        @error('contact_person')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- CONTACT MOBILE --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Contact Mobile</label>
                        <input type="text" name="contact_mobile" class="form-control" placeholder="Enter 10-digit mobile number" value="{{ old('contact_mobile') }}">
                        @error('contact_mobile')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- ADDRESS --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Address</label>
                        <textarea name="address" class="form-control" rows="2"></textarea>
                        @error('address')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                {{-- BUTTONS --}}
                <div class="text-end mt-3">

                    <a href="{{ route('admin.clients.index') }}" class="btn btn-light border">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-dark">
                        Save Client
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@else

<div class="content-wrapper">
    <div class="alert alert-danger">
        <h5 class="mb-1">
            <i class="fa fa-ban"></i> Access Denied
        </h5>
        You do not have permission to add client.
    </div>
</div>

@endif

@endsection

@push('scripts')
<script>

function togglePassword(fieldId, el) {
    let input = document.getElementById(fieldId);
    let icon = el.querySelector('i');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

    document.getElementById('imageInput').addEventListener('change', function(e) {

        let file = e.target.files[0];

        if (file) {

            let reader = new FileReader();

            reader.onload = function(event) {
                let preview = document.getElementById('imagePreview');
                preview.src = event.target.result;
                preview.style.display = 'block';
            }

            reader.readAsDataURL(file);
        }
    });
</script>
@endpush