@extends('layouts.app')

@section('title', 'Add New Driver')
@section('page-title', 'Register Captain / Driver')

@section('content')
<div class="container-fluid px-0">
    <div class="mb-4">
        <a href="{{ route('drivers.index') }}" class="text-decoration-none text-muted small d-inline-flex align-items-center gap-1 mb-2">
            <i class="fa-solid fa-arrow-left"></i> Back to Drivers
        </a>
        <h4 class="fw-bold mb-1">Onboard New Driver</h4>
        <p class="text-muted small mb-0">Register a new captain to the Etiop Rapido fleet network.</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card-custom p-4">
                <form action="{{ route('drivers.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <h6 class="fw-bold text-dark mb-3"><i class="fa-regular fa-user text-danger me-2"></i>Personal Details</h6>

                    <!-- Driver Profile Photo Upload with Live Preview -->
                    <div class="p-3 bg-light rounded-3 border mb-4 d-flex flex-wrap align-items-center gap-3">
                        <div class="position-relative flex-shrink-0" style="width: 68px; height: 68px; border-radius: 50%; overflow: hidden; background: #fee2e2; color: #dc2626; border: 2px solid #fecaca;">
                            <img id="createAvatarPreview" src="" alt="Preview" style="width: 100%; height: 100%; object-fit: cover; display: none;">
                            <div id="createAvatarPlaceholder" class="fw-bold fs-4" style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
                                <x-icon name="camera" size="24" />
                            </div>
                        </div>
                        <div class="flex-grow-1" style="min-width: 220px;">
                            <label for="avatar" class="form-label fw-bold small text-dark mb-1">Driver Profile Photo (Optional)</label>
                            <input type="file" class="form-control form-control-sm @error('avatar') is-invalid @enderror" id="avatar" name="avatar" accept="image/jpeg,image/png,image/webp">
                            <small class="text-muted d-block mt-1" style="font-size: 0.74rem;">JPG, PNG or WEBP (Max 5MB). Shown on fleet list, dispatch cards &amp; captain app.</small>
                            @error('avatar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold small">Full Legal Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="e.g. Dawit Kebede" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold small">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="dawit@example.com" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-semibold small">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+251 92 111 2233" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="license_number" class="form-label fw-semibold small">Driving License Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('license_number') is-invalid @enderror" id="license_number" name="license_number" value="{{ old('license_number') }}" placeholder="DL-ET-98214" required>
                            @error('license_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label fw-semibold small">Residential Address / City Subcity</label>
                            <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address') }}" placeholder="e.g. Bole Subcity, Woreda 03, Addis Ababa">
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark mb-3 pt-3 border-top"><i class="fa-solid fa-car text-danger me-2"></i>Vehicle & Status</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label for="vehicle_type" class="form-label fw-semibold small">Vehicle Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('vehicle_type') is-invalid @enderror" id="vehicle_type" name="vehicle_type" required>
                                <option value="Bike" {{ old('vehicle_type', 'Bike') === 'Bike' ? 'selected' : '' }}>Rapido Bike</option>
                                <option value="Auto" {{ old('vehicle_type') === 'Auto' ? 'selected' : '' }}>Bajaj / Auto</option>
                                <option value="Car" {{ old('vehicle_type') === 'Car' ? 'selected' : '' }}>Private Car</option>
                                <option value="Taxi" {{ old('vehicle_type') === 'Taxi' ? 'selected' : '' }}>City Taxi</option>
                            </select>
                            @error('vehicle_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="vehicle_model" class="form-label fw-semibold small">Vehicle Model & Make</label>
                            <input type="text" class="form-control @error('vehicle_model') is-invalid @enderror" id="vehicle_model" name="vehicle_model" value="{{ old('vehicle_model') }}" placeholder="e.g. TVS Apache RTR 160">
                            @error('vehicle_model')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="vehicle_number" class="form-label fw-semibold small">Plate / Registration # <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('vehicle_number') is-invalid @enderror" id="vehicle_number" name="vehicle_number" value="{{ old('vehicle_number') }}" placeholder="ET-AA-2-10492" required>
                            @error('vehicle_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="status" class="form-label fw-semibold small">Fleet Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active (Available for booking)</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive (Suspended / On Leave)</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="verification_status" class="form-label fw-semibold small">Document Verification <span class="text-danger">*</span></label>
                            <select class="form-select @error('verification_status') is-invalid @enderror" id="verification_status" name="verification_status" required>
                                <option value="verified" {{ old('verification_status', 'verified') === 'verified' ? 'selected' : '' }}>Verified (Approved)</option>
                                <option value="pending" {{ old('verification_status') === 'pending' ? 'selected' : '' }}>Pending Review</option>
                                <option value="rejected" {{ old('verification_status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="rating" class="form-label fw-semibold small">Initial Rating</label>
                            <input type="number" step="0.01" min="1" max="5" class="form-control @error('rating') is-invalid @enderror" id="rating" name="rating" value="{{ old('rating', '5.00') }}">
                            @error('rating')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- 4 Mandatory Mobile KYC Documents Section -->
                        <div class="col-12 mt-4 pt-3 border-top">
                            <h6 class="fw-bold text-dark mb-1">
                                <i class="fa-solid fa-id-card-clip text-danger me-2"></i>Mobile Captain KYC Documents (4/4 Mandatory)
                            </h6>
                            <p class="text-muted small mb-3">Upload captain mandatory documents required for duty verification.</p>
                        </div>

                        <!-- 1. Aadhar Card -->
                        <div class="col-md-6 mb-3">
                            <label for="aadhar_card" class="form-label fw-semibold small">
                                <i class="fa-solid fa-address-card text-primary me-1"></i> 1. Aadhar Card / National ID
                            </label>
                            <input type="file" class="form-control @error('aadhar_card') is-invalid @enderror" id="aadhar_card" name="aadhar_card" accept="image/*,.pdf">
                            @error('aadhar_card')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- 2. Driving License -->
                        <div class="col-md-6 mb-3">
                            <label for="driving_license" class="form-label fw-semibold small">
                                <i class="fa-solid fa-id-badge text-success me-1"></i> 2. Driving License Document
                            </label>
                            <input type="file" class="form-control @error('driving_license') is-invalid @enderror" id="driving_license" name="driving_license" accept="image/*,.pdf">
                            @error('driving_license')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- 3. Vehicle RC -->
                        <div class="col-md-6 mb-3">
                            <label for="vehicle_rc" class="form-label fw-semibold small">
                                <i class="fa-solid fa-car-side text-info me-1"></i> 3. Vehicle RC / Bolo Registration
                            </label>
                            <input type="file" class="form-control @error('vehicle_rc') is-invalid @enderror" id="vehicle_rc" name="vehicle_rc" accept="image/*,.pdf">
                            @error('vehicle_rc')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- 4. Captain Live Selfie -->
                        <div class="col-md-6 mb-3">
                            <label for="driver_selfie" class="form-label fw-semibold small d-flex justify-content-between align-items-center">
                                <span><i class="fa-solid fa-camera text-danger me-1"></i> 4. Captain Live Selfie Photo</span>
                                <span class="badge bg-danger-subtle text-danger py-0 px-2 fw-normal" style="font-size: 0.72rem;">Live Front Camera</span>
                            </label>
                            <input type="file" class="form-control @error('driver_selfie') is-invalid @enderror" id="driver_selfie" name="driver_selfie" accept="image/*" capture="user">
                            <small class="text-muted d-block" style="font-size: 0.75rem;">(Mobile devices par click karte hi direct front camera open hoga)</small>
                            @error('driver_selfie')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('drivers.index') }}" class="btn btn-light border">Cancel</a>
                        <button type="submit" class="btn btn-rapido">
                            <i class="fa-solid fa-check me-1"></i> Register Driver
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4 mt-3 mt-lg-0">
            <div class="card-custom p-4 bg-light">
                <h6 class="fw-bold mb-2"><i class="fa-solid fa-id-card-clip text-warning me-2"></i>Driver Verification</h6>
                <p class="text-muted small mb-2">Before marking a driver as active, ensure the following requirements are fulfilled:</p>
                <ul class="small text-muted ps-3 mb-3">
                    <li>Valid Ethiopian Driving License</li>
                    <li>Valid Roadworthiness Certificate</li>
                    <li>Verified phone number and identity check</li>
                    <li>Vehicle registration plate matches document</li>
                </ul>
                <div class="alert alert-info small mb-0">
                    <i class="fa-solid fa-info-circle me-1"></i> Active drivers can be dispatched immediately to nearby customer ride requests.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('avatar')?.addEventListener('change', function (e) {
        const file = e.target.files?.[0];
        const preview = document.getElementById('createAvatarPreview');
        const placeholder = document.getElementById('createAvatarPlaceholder');
        if (!file || !preview || !placeholder) return;
        const reader = new FileReader();
        reader.onload = function (ev) {
            preview.src = ev.target?.result || '';
            preview.style.display = 'block';
            placeholder.style.display = 'none';
        };
        reader.readAsDataURL(file);
    });
</script>
@endsection

