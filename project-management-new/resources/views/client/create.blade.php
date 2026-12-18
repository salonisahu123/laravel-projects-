@extends('layouts.app')
@section('title') Add Client @endsection

@section('content')

@component('components.breadcrumb')
    @slot('li_1') Client @endslot
    @slot('title') Add Client @endslot
@endcomponent

@php
$permission = DB::table('permissions')
    ->where('role_id', Auth::user()->role_id)
    ->first();
@endphp

<div class="row">
    <div class="col-xl-12">
        <div class="card">

            <div class="card-header">
                <h4 class="card-title mb-0">Add Client</h4>
            </div>

            <div class="card-body">

                {{-- 🔥 PERMISSION CHECK --}}
                @if(Auth::user()->is_admin == 'ADM' || ($permission && $permission->client_add == 2))

                    <form action="{{ route('clients.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">

                            <!-- NAME -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}" placeholder="Enter name">
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <!-- EMAIL -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}" placeholder="Enter email">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                        </div>

                        <div class="row">

                            <!-- MOBILE -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile No <span class="text-danger">*</span></label>
                                <input type="text" name="mobile_no"
                                    class="form-control @error('mobile_no') is-invalid @enderror"
                                    value="{{ old('mobile_no') }}" placeholder="Enter mobile number">
                                @error('mobile_no') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <!-- ADDRESS -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Address</label>
                                <input type="text" name="address"
                                    class="form-control @error('address') is-invalid @enderror"
                                    value="{{ old('address') }}" placeholder="Enter Address">
                                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Bio</label>
                                <textarea name="bio"
                                    class="form-control @error('bio') is-invalid @enderror"
                                    placeholder="Enter client bio (optional)"
                                    rows="3">{{ old('bio') }}</textarea>

                                @error('bio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">

                            <!-- IMAGE -->
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Image</label>
                                <input type="file" name="image" class="form-control" id="imageInput">

                                <div class="mt-2">
                                    <img id="imagePreview"
                                         src=""
                                         style="display:none; width:100px; height:100px; object-fit:cover; border-radius:8px; border:1px solid #ddd;">
                                </div>
                            </div>

                            <!-- PASSWORD -->
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Password <span class="text-danger">*</span></label>

                                <div class="input-group">
                                    <input type="password" name="password" id="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Enter password">

                                    <span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
                                        <i class="ri-eye-line" id="toggleIcon"></i>
                                    </span>
                                </div>

                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <!-- ROLE -->
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Role</label>
                                <input type="text" class="form-control" value="Client (Auto Assigned)" readonly>
                            </div>

                        </div>

                        <!-- CLIENT & EMPLOYEE DOCUMENTS -->
                        <div class="card border rounded-3 p-3 mb-3 bg-light">
                            <h6 class="fw-bold text-dark mb-1">
                                <i class="ri-file-upload-line text-primary me-1"></i> Client &amp; Employee Documents (Optional)
                            </h6>
                            <p class="text-muted small mb-3">Upload agreements, contracts, employee/staff verification docs, KYC, GST, or project onboarding files.</p>
                            
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <label class="form-label small fw-semibold text-dark">Document Title</label>
                                    <input type="text" name="document_title" class="form-control form-control-sm" placeholder="e.g. Employee ID Proof, Service Agreement">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label small fw-semibold text-dark">Document Type / Category</label>
                                    <select name="document_type" class="form-select form-select-sm">
                                        <option value="employee_doc">👤 Employee / Staff Document</option>
                                        <option value="agreement">📄 Service Agreement</option>
                                        <option value="contract">📜 Contract / SOW</option>
                                        <option value="kyc">🪪 KYC / ID Proof</option>
                                        <option value="gst">🏢 GST / Company Registration</option>
                                        <option value="proposal">💼 Proposal / Quotation</option>
                                        <option value="general" selected>📁 General Attachment</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label small fw-semibold text-dark">Upload File(s)</label>
                                    <input type="file" name="documents[]" multiple class="form-control form-control-sm" accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg,.zip">
                                    <small class="text-muted" style="font-size:11px;">PDF, Word, Excel, Images, Zip up to 25MB each (multiple allowed)</small>
                                </div>
                                <div class="col-md-12 mt-1">
                                    <label class="form-label small fw-semibold text-dark">Document Notes (Optional)</label>
                                    <input type="text" name="document_notes" class="form-control form-control-sm" placeholder="Brief note about the document(s)...">
                                </div>
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">Add Client</button>
                            <a href="{{ route('clients.index') }}" class="btn btn-secondary">Back</a>
                        </div>

                    </form>

                @else

                    {{-- ❌ NO PERMISSION MESSAGE --}}
                    <div class="alert alert-danger text-center">
                        You do not have permission to add client.
                    </div>

                @endif

            </div>
        </div>
    </div>
</div>

@endsection

@section('script')

<script>
// PASSWORD TOGGLE
function togglePassword(){
    let input = document.getElementById('password');
    let icon = document.getElementById('toggleIcon');

    if(input.type === 'password'){
        input.type = 'text';
        icon.classList.remove('ri-eye-line', 'fa-eye');
        icon.classList.add('ri-eye-off-line', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('ri-eye-off-line', 'fa-eye-slash');
        icon.classList.add('ri-eye-line', 'fa-eye');
    }
}

// IMAGE PREVIEW
document.getElementById('imageInput').addEventListener('change', function(e){
    let file = e.target.files[0];

    if(file){
        let reader = new FileReader();

        reader.onload = function(e){
            let img = document.getElementById('imagePreview');
            img.src = e.target.result;
            img.style.display = 'block';
        }

        reader.readAsDataURL(file);
    }
});
</script>

@endsection