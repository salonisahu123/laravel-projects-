@extends('layouts.app')

@section('title', 'Edit Driver')
@section('page-title', 'Edit Captain: ' . $driver->name)

@section('content')
<div class="container-fluid px-0">
    <div class="mb-4">
        <a href="{{ route('drivers.kyc-approvals') }}" class="text-decoration-none text-muted small d-inline-flex align-items-center gap-1 mb-2">
            <i class="fa-solid fa-arrow-left"></i> Back to KYC Approvals
        </a>
        <h4 class="fw-bold mb-1">Edit Driver Profile</h4>
        <p class="text-muted small mb-0">Update information and vehicle assignment for <strong>{{ $driver->name }}</strong>.</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card-custom p-4">
                <form action="{{ route('drivers.update', $driver) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <h6 class="fw-bold text-dark mb-3"><i class="fa-regular fa-user text-danger me-2"></i>Personal Details</h6>

                    <!-- Driver Profile Photo Upload & Live Preview -->
                    @php
                        $currentAvatarUrl = $driver->profileImageUrl(false);
                    @endphp
                    <div class="p-3 bg-light rounded-3 border mb-4 d-flex flex-wrap align-items-center gap-3">
                        <div class="position-relative flex-shrink-0" style="width: 72px; height: 72px; border-radius: 50%; overflow: hidden; background: #fee2e2; color: #dc2626; border: 2px solid #fecaca;">
                            <img id="editAvatarPreview"
                                 src="{{ $currentAvatarUrl ?? '' }}"
                                 alt="{{ $driver->name }}"
                                 style="width: 100%; height: 100%; object-fit: cover; display: {{ $currentAvatarUrl ? 'block' : 'none' }};"
                                 onerror="this.style.display='none'; var ph=document.getElementById('editAvatarPlaceholder'); if(ph) ph.style.display='flex';">
                            <div id="editAvatarPlaceholder" class="fw-bold fs-4" style="width: 100%; height: 100%; display: {{ $currentAvatarUrl ? 'none' : 'flex' }}; align-items: center; justify-content: center;">
                                {{ strtoupper(substr($driver->name, 0, 1)) }}
                            </div>
                        </div>
                        <div class="flex-grow-1" style="min-width: 220px;">
                            <label for="avatar" class="form-label fw-bold small text-dark mb-1">Driver Profile Photo</label>
                            <input type="file" class="form-control form-control-sm @error('avatar') is-invalid @enderror" id="avatar" name="avatar" accept="image/jpeg,image/png,image/webp">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-1">
                                <small class="text-muted" style="font-size: 0.74rem;">JPG, PNG or WEBP (Max 5MB).</small>
                                @if($currentAvatarUrl)
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input" type="checkbox" id="remove_avatar" name="remove_avatar" value="1">
                                        <label class="form-check-label small text-danger fw-semibold" for="remove_avatar" style="font-size: 0.75rem;">Remove current photo</label>
                                    </div>
                                @endif
                            </div>
                            @error('avatar')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold small">Full Legal Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $driver->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold small">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $driver->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-semibold small">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $driver->phone) }}" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="license_number" class="form-label fw-semibold small">Driving License Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('license_number') is-invalid @enderror" id="license_number" name="license_number" value="{{ old('license_number', $driver->license_number) }}" required>
                            @error('license_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label fw-semibold small">Residential Address / City Subcity</label>
                            <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address', $driver->address) }}">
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
                                <option value="Bike" {{ old('vehicle_type', $driver->vehicle_type) === 'Bike' ? 'selected' : '' }}>Rapido Bike</option>
                                <option value="Auto" {{ old('vehicle_type', $driver->vehicle_type) === 'Auto' ? 'selected' : '' }}>Bajaj / Auto</option>
                                <option value="Car" {{ old('vehicle_type', $driver->vehicle_type) === 'Car' ? 'selected' : '' }}>Private Car</option>
                                <option value="Taxi" {{ old('vehicle_type', $driver->vehicle_type) === 'Taxi' ? 'selected' : '' }}>City Taxi</option>
                            </select>
                            @error('vehicle_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="vehicle_model" class="form-label fw-semibold small">Vehicle Model & Make</label>
                            <input type="text" class="form-control @error('vehicle_model') is-invalid @enderror" id="vehicle_model" name="vehicle_model" value="{{ old('vehicle_model', $driver->vehicle_model) }}">
                            @error('vehicle_model')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="vehicle_number" class="form-label fw-semibold small">Plate / Registration # <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('vehicle_number') is-invalid @enderror" id="vehicle_number" name="vehicle_number" value="{{ old('vehicle_number', $driver->vehicle_number) }}" required>
                            @error('vehicle_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="status" class="form-label fw-semibold small">Fleet Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="active" {{ old('status', $driver->status) === 'active' ? 'selected' : '' }}>Active (Available for booking)</option>
                                <option value="inactive" {{ old('status', $driver->status) === 'inactive' ? 'selected' : '' }}>Inactive (Suspended / On Leave)</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="verification_status" class="form-label fw-semibold small">Document Verification <span class="text-danger">*</span></label>
                            <select class="form-select @error('verification_status') is-invalid @enderror" id="verification_status" name="verification_status" required>
                                <option value="verified" {{ old('verification_status', $driver->verification_status) === 'verified' ? 'selected' : '' }}>Verified (Approved)</option>
                                <option value="pending" {{ old('verification_status', $driver->verification_status) === 'pending' ? 'selected' : '' }}>Pending Review</option>
                                <option value="rejected" {{ old('verification_status', $driver->verification_status) === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="rating" class="form-label fw-semibold small">Rating (1.00 - 5.00)</label>
                            <input type="number" step="0.01" min="1" max="5" class="form-control @error('rating') is-invalid @enderror" id="rating" name="rating" value="{{ old('rating', $driver->rating) }}">
                            @error('rating')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- 4 Mandatory Mobile KYC Documents Section -->
                        <div class="col-12 mt-4 pt-3 border-top">
                            <h6 class="fw-bold text-dark mb-1">
                                <i class="fa-solid fa-id-card-clip text-danger me-2"></i>Mobile Captain KYC Documents (4/4 Mandatory)
                            </h6>
                            <p class="text-muted small mb-3">Upload or replace mandatory documents required for captain mobile duty verification.</p>
                        </div>

                        <!-- 1. Aadhar Card -->
                        <div class="col-md-6 mb-3">
                            <label for="aadhar_card" class="form-label fw-semibold small">
                                <i class="fa-solid fa-address-card text-primary me-1"></i> 1. Aadhar Card / National ID
                            </label>
                            <input type="file" class="form-control @error('aadhar_card') is-invalid @enderror" id="aadhar_card" name="aadhar_card" accept="image/*,.pdf">
                            @if($driver->aadhar_card)
                                <div class="text-success small mt-1 d-flex align-items-center gap-1">
                                    <i class="fa-solid fa-circle-check"></i> Already uploaded
                                    <a href="{{ route('drivers.document', [$driver, 'aadhar']) }}" class="ms-2 text-decoration-none small fw-semibold js-doc-preview" data-doc-title="1. Aadhar Card / National ID" data-doc-ext="{{ pathinfo($driver->aadhar_card, PATHINFO_EXTENSION) }}">View File</a>
                                </div>
                            @else
                                <div class="text-muted small mt-1">Not uploaded yet</div>
                            @endif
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
                            @if($driver->driving_license || $driver->license_document)
                                <div class="text-success small mt-1 d-flex align-items-center gap-1">
                                    <i class="fa-solid fa-circle-check"></i> Already uploaded
                                    <a href="{{ route('drivers.document', [$driver, 'license']) }}" class="ms-2 text-decoration-none small fw-semibold js-doc-preview" data-doc-title="2. Driving License Document" data-doc-ext="{{ pathinfo($driver->driving_license ?? $driver->license_document, PATHINFO_EXTENSION) }}">View File</a>
                                </div>
                            @else
                                <div class="text-muted small mt-1">Not uploaded yet</div>
                            @endif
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
                            @if($driver->vehicle_rc || $driver->vehicle_document)
                                <div class="text-success small mt-1 d-flex align-items-center gap-1">
                                    <i class="fa-solid fa-circle-check"></i> Already uploaded
                                    <a href="{{ route('drivers.document', [$driver, 'rc']) }}" class="ms-2 text-decoration-none small fw-semibold js-doc-preview" data-doc-title="3. Vehicle RC / Bolo Registration" data-doc-ext="{{ pathinfo($driver->vehicle_rc ?? $driver->vehicle_document, PATHINFO_EXTENSION) }}">View File</a>
                                </div>
                            @else
                                <div class="text-muted small mt-1">Not uploaded yet</div>
                            @endif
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
                            @if($driver->driver_selfie)
                                <div class="text-success small mt-1 d-flex align-items-center gap-1">
                                    <i class="fa-solid fa-circle-check"></i> Already uploaded
                                    <a href="{{ route('drivers.document', [$driver, 'selfie']) }}" class="ms-2 text-decoration-none small fw-semibold js-doc-preview" data-doc-title="4. Captain Live Selfie Photo" data-doc-ext="{{ pathinfo($driver->driver_selfie, PATHINFO_EXTENSION) }}">View Photo</a>
                                </div>
                            @else
                                <div class="text-muted small mt-1">Not uploaded yet</div>
                            @endif
                            @error('driver_selfie')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                        <a href="{{ route('drivers.kyc-approvals') }}" class="btn btn-light border">Cancel</a>
                        <button type="submit" class="btn btn-rapido">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Update & Return to KYC Approvals
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4 mt-3 mt-lg-0">
            <div class="card-custom p-4 text-center">
                @include('drivers.partials.avatar', [
                    'driver' => $driver,
                    'size' => 76,
                    'fontSize' => '1.75rem',
                    'fallbackToSelfie' => true,
                    'wrapperClass' => 'mx-auto mb-3 shadow-sm',
                ])
                <h5 class="fw-bold text-dark mb-1">{{ $driver->name }}</h5>
                <p class="text-muted small mb-2">{{ $driver->email }}</p>

                <div class="d-flex justify-content-center align-items-center gap-2 mb-3">
                    @if($driver->status === 'active')
                        <span class="badge-active"><span class="badge-dot"></span> Active</span>
                    @else
                        <span class="badge-inactive"><span class="badge-dot"></span> Inactive</span>
                    @endif
                    <span class="badge bg-warning-subtle text-dark border"><i class="fa-solid fa-star text-warning"></i> {{ number_format($driver->rating, 2) }}</span>
                </div>

                <div class="text-start border-top pt-3 small text-muted">
                    <div class="d-flex justify-content-between py-1">
                        <span>Vehicle:</span>
                        <span class="fw-bold text-dark">{{ $driver->vehicle_type }} ({{ $driver->vehicle_model ?? 'Standard' }})</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span>Plate #:</span>
                        <span class="fw-bold font-monospace text-dark">{{ $driver->vehicle_number }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span>License #:</span>
                        <span class="fw-bold font-monospace text-dark">{{ $driver->license_number }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span>Registered On:</span>
                        <span class="fw-bold text-dark">{{ $driver->created_at ? $driver->created_at->format('M d, Y') : '—' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('drivers.partials.document-preview-modal')
@endsection

@section('scripts')
<script>
    document.getElementById('avatar')?.addEventListener('change', function (e) {
        const file = e.target.files?.[0];
        const preview = document.getElementById('editAvatarPreview');
        const placeholder = document.getElementById('editAvatarPlaceholder');
        const removeBox = document.getElementById('remove_avatar');
        if (!file || !preview || !placeholder) return;
        if (removeBox) removeBox.checked = false;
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

