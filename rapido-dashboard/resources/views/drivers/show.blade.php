@extends('layouts.app')

@section('title', 'Driver Details')
@section('page-title', 'Captain Profile: ' . $driver->name)

@section('content')
<div class="container-fluid px-0">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <a href="{{ route('drivers.index') }}" class="text-decoration-none text-muted small d-inline-flex align-items-center gap-1 mb-2">
                <i class="fa-solid fa-arrow-left"></i> Back to Drivers
            </a>
            <h4 class="fw-bold mb-1">Driver Profile & Vehicle Specs</h4>
            <p class="text-muted small mb-0">Etiop Rapido Captain #{{ $driver->id }}</p>
        </div>
        <div class="d-flex gap-2">
            <form action="{{ route('drivers.toggle-status', $driver) }}" method="POST" class="d-inline">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-outline-dark">
                    @if($driver->status === 'active')
                        <i class="fa-solid fa-ban text-danger me-1"></i> Deactivate Captain
                    @else
                        <i class="fa-solid fa-check text-success me-1"></i> Activate Captain
                    @endif
                </button>
            </form>
            <a href="{{ route('drivers.edit', $driver) }}" class="btn btn-rapido">
                <i class="fa-solid fa-pen-to-square me-1"></i> Edit Driver
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Profile Card -->
        <div class="col-lg-4">
            <div class="card-custom p-4 text-center">
                @include('drivers.partials.avatar', [
                    'driver' => $driver,
                    'size' => 84,
                    'fontSize' => '1.85rem',
                    'fallbackToSelfie' => true,
                    'wrapperClass' => 'mx-auto mb-3 shadow-sm',
                ])
                <h4 class="fw-bold text-dark mb-1">{{ $driver->name }}</h4>
                <p class="text-muted small mb-2">{{ $driver->email }}</p>

                <div class="d-flex justify-content-center align-items-center gap-2 mb-3">
                    @if($driver->status === 'active')
                        <span class="badge-active"><span class="badge-dot"></span> Active Captain</span>
                    @else
                        <span class="badge-inactive"><span class="badge-dot"></span> Inactive / Offline</span>
                    @endif
                    <span class="badge bg-warning-subtle text-dark border"><i class="fa-solid fa-star text-warning"></i> {{ number_format($driver->rating, 2) }}</span>
                </div>

                <div class="mb-3">
                    @if($driver->verification_status === 'verified')
                        <span class="badge bg-success text-white py-1 px-3 rounded-pill"><i class="fa-solid fa-certificate me-1"></i> Documents Verified</span>
                    @elseif($driver->verification_status === 'under_review')
                        <span class="badge bg-info text-white py-1 px-3 rounded-pill"><i class="fa-solid fa-spinner fa-spin me-1"></i> Under Review ({{ $driver->kyc_step ?? 0 }}/4)</span>
                    @elseif($driver->verification_status === 'pending')
                        <span class="badge bg-warning text-dark py-1 px-3 rounded-pill"><i class="fa-solid fa-clock me-1"></i> Verification Pending</span>
                    @else
                        <span class="badge bg-danger text-white py-1 px-3 rounded-pill"><i class="fa-solid fa-ban me-1"></i> Documents Rejected</span>
                    @endif
                </div>

                <!-- 1-Click Verification Action Form for Operations Staff -->
                <div class="p-3 bg-light rounded-3 border mb-3 text-start">
                    <span class="text-muted small fw-bold text-uppercase d-block mb-2">Admin KYC Decision</span>
                    <div class="d-flex gap-2">
                        <form action="{{ route('drivers.update-verification', $driver) }}" method="POST" class="flex-fill">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="verification_status" value="verified">
                            <button type="submit" class="btn btn-sm btn-success w-100 fw-bold" {{ $driver->verification_status === 'verified' ? 'disabled' : '' }}>
                                <i class="fa-solid fa-check me-1"></i> Approve KYC
                            </button>
                        </form>
                        <form action="{{ route('drivers.update-verification', $driver) }}" method="POST" class="flex-fill">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="verification_status" value="rejected">
                            <button type="submit" class="btn btn-sm btn-outline-danger w-100 fw-bold" {{ $driver->verification_status === 'rejected' ? 'disabled' : '' }}>
                                <i class="fa-solid fa-xmark me-1"></i> Reject
                            </button>
                        </form>
                    </div>
                </div>

                <div class="border-top pt-3 text-start small">
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Contact Phone:</span>
                        <span class="fw-bold text-dark">{{ $driver->phone }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">License Number:</span>
                        <span class="fw-bold font-monospace text-dark">{{ $driver->license_number }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Registered Date:</span>
                        <span class="fw-bold text-dark">{{ $driver->created_at ? $driver->created_at->format('M d, Y') : '—' }}</span>
                    </div>
                    <div class="py-2">
                        <span class="text-muted d-block mb-1">Base / Subcity Address:</span>
                        <span class="fw-semibold text-dark">{{ $driver->address ?? 'Addis Ababa, Ethiopia' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vehicle Details & Stats -->
        <div class="col-lg-8">
            <div class="card-custom p-4 mb-4">
                <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-truck-front text-danger me-2"></i>Assigned Vehicle Information</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="text-muted small d-block">Vehicle Type</span>
                            <h5 class="fw-bold text-dark mt-1 mb-0">
                                @if($driver->vehicle_type == 'Bike') <i class="fa-solid fa-motorcycle text-danger me-1"></i> Rapido Bike
                                @elseif($driver->vehicle_type == 'Auto') <i class="fa-solid fa-truck-pickup text-info me-1"></i> Bajaj / Auto
                                @elseif($driver->vehicle_type == 'Taxi') <i class="fa-solid fa-taxi text-success me-1"></i> City Taxi
                                @else <i class="fa-solid fa-car text-primary me-1"></i> Private Car
                                @endif
                            </h5>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="text-muted small d-block">Vehicle Model</span>
                            <h5 class="fw-bold text-dark mt-1 mb-0">{{ $driver->vehicle_model ?? 'Standard Make' }}</h5>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="text-muted small d-block">Registration Plate Number</span>
                            <h4 class="fw-bold font-monospace text-dark mt-1 mb-0">{{ $driver->vehicle_number }}</h4>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="text-muted small d-block">Passenger Rating</span>
                            <h4 class="fw-bold text-warning mt-1 mb-0">
                                <i class="fa-solid fa-star"></i> {{ number_format($driver->rating, 2) }} <span class="small text-muted fs-6 fw-normal">/ 5.0</span>
                            </h4>
                        </div>
                    </div>
                </div>

                @if($driver->vehicles && $driver->vehicles->count() > 0)
                    <!-- Screen 16 Registered Fleet Vehicles Table -->
                    <div class="mt-4 pt-3 border-top">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small fw-bold text-uppercase"><i class="fa-solid fa-layer-group text-danger me-1"></i> Registered Fleet Vehicles (Max 2 Allowed)</span>
                            <span class="badge bg-light text-dark border">{{ $driver->vehicles->count() }}/2 Registered</span>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Vehicle Type</th>
                                        <th>Make / Model</th>
                                        <th>Plate Number</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($driver->vehicles as $v)
                                        <tr>
                                            <td>
                                                <span class="fw-semibold">
                                                    @if($v->category == 'Bike') <i class="fa-solid fa-motorcycle text-danger me-1"></i>
                                                    @elseif($v->category == 'Auto') <i class="fa-solid fa-truck-pickup text-info me-1"></i>
                                                    @elseif($v->category == 'Taxi') <i class="fa-solid fa-taxi text-success me-1"></i>
                                                    @else <i class="fa-solid fa-car text-primary me-1"></i>
                                                    @endif
                                                    {{ $v->category }}
                                                </span>
                                            </td>
                                            <td>{{ $v->model }}</td>
                                            <td><span class="font-monospace fw-bold">{{ $v->plate_number }}</span></td>
                                            <td>
                                                @if($v->is_active)
                                                    <span class="badge bg-success text-white px-2 py-1"><i class="fa-solid fa-circle-check me-1"></i> Active Duty</span>
                                                @else
                                                    <span class="badge bg-secondary-subtle text-secondary px-2 py-1">Secondary (Standby)</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Mobile KYC Uploaded Documents -->
            <div class="card-custom p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-id-card-clip text-danger me-2"></i>Mobile Captain KYC Documents</h5>
                        <small class="text-muted">Review or upload mandatory onboarding credentials</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-light text-dark border fw-bold px-3 py-1">Progress: {{ $driver->kyc_step ?? 0 }}/4 Uploaded</span>
                        <a href="{{ route('drivers.edit', $driver) }}" class="btn btn-sm btn-outline-danger py-1 px-2 fw-semibold">
                            <i class="fa-solid fa-cloud-arrow-up me-1"></i> Upload / Replace Docs
                        </a>
                    </div>
                </div>
                <div class="row g-3">
                    <!-- Aadhar Card -->
                    <div class="col-md-3 col-6">
                        <div class="p-3 bg-light rounded-3 text-center border h-100">
                            <i class="fa-solid fa-address-card fs-3 {{ $driver->aadhar_card ? 'text-success' : 'text-muted' }} mb-2"></i>
                            <div class="fw-bold small text-dark">Aadhar Card</div>
                            @if($driver->aadhar_card)
                                <a href="{{ route('drivers.document', [$driver, 'aadhar']) }}" class="btn btn-sm btn-outline-success mt-2 py-0 px-2 small js-doc-preview" data-doc-title="Aadhar Card" data-doc-ext="{{ pathinfo($driver->aadhar_card, PATHINFO_EXTENSION) }}">
                                    <i class="fa-regular fa-eye me-1"></i> View
                                </a>
                            @else
                                <span class="badge bg-secondary-subtle text-muted mt-2 small">Not Uploaded</span>
                            @endif
                        </div>
                    </div>

                    <!-- Driving License -->
                    <div class="col-md-3 col-6">
                        <div class="p-3 bg-light rounded-3 text-center border h-100">
                            <i class="fa-solid fa-id-badge fs-3 {{ ($driver->driving_license || $driver->license_document) ? 'text-success' : 'text-muted' }} mb-2"></i>
                            <div class="fw-bold small text-dark">Driving License</div>
                            @if($driver->driving_license || $driver->license_document)
                                <a href="{{ route('drivers.document', [$driver, 'license']) }}" class="btn btn-sm btn-outline-success mt-2 py-0 px-2 small js-doc-preview" data-doc-title="Driving License" data-doc-ext="{{ pathinfo($driver->driving_license ?? $driver->license_document, PATHINFO_EXTENSION) }}">
                                    <i class="fa-regular fa-eye me-1"></i> View
                                </a>
                            @else
                                <span class="badge bg-secondary-subtle text-muted mt-2 small">Not Uploaded</span>
                            @endif
                        </div>
                    </div>

                    <!-- Vehicle RC -->
                    <div class="col-md-3 col-6">
                        <div class="p-3 bg-light rounded-3 text-center border h-100">
                            <i class="fa-solid fa-car-side fs-3 {{ ($driver->vehicle_rc || $driver->vehicle_document) ? 'text-success' : 'text-muted' }} mb-2"></i>
                            <div class="fw-bold small text-dark">Vehicle RC</div>
                            @if($driver->vehicle_rc || $driver->vehicle_document)
                                <a href="{{ route('drivers.document', [$driver, 'rc']) }}" class="btn btn-sm btn-outline-success mt-2 py-0 px-2 small js-doc-preview" data-doc-title="Vehicle RC" data-doc-ext="{{ pathinfo($driver->vehicle_rc ?? $driver->vehicle_document, PATHINFO_EXTENSION) }}">
                                    <i class="fa-regular fa-eye me-1"></i> View
                                </a>
                            @else
                                <span class="badge bg-secondary-subtle text-muted mt-2 small">Not Uploaded</span>
                            @endif
                        </div>
                    </div>

                    <!-- Driver Selfie -->
                    <div class="col-md-3 col-6">
                        <div class="p-3 bg-light rounded-3 text-center border h-100">
                            <i class="fa-solid fa-camera fs-3 {{ $driver->driver_selfie ? 'text-success' : 'text-muted' }} mb-2"></i>
                            <div class="fw-bold small text-dark">Captain Selfie</div>
                            @if($driver->driver_selfie)
                                <a href="{{ route('drivers.document', [$driver, 'selfie']) }}" class="btn btn-sm btn-outline-success mt-2 py-0 px-2 small js-doc-preview" data-doc-title="Captain Selfie" data-doc-ext="{{ pathinfo($driver->driver_selfie, PATHINFO_EXTENSION) }}">
                                    <i class="fa-regular fa-eye me-1"></i> View
                                </a>
                            @else
                                <span class="badge bg-secondary-subtle text-muted mt-2 small">Not Uploaded</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ride Statistics -->
            <div class="card-custom p-4">
                <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-route text-primary me-2"></i>Captain Performance Summary</h5>
                <div class="row g-3 mb-4">
                    <div class="col-sm-4">
                        <div class="p-3 bg-light rounded-3 text-center border">
                            <span class="text-muted small">Total Rides</span>
                            <h4 class="fw-bold text-dark mt-1 mb-0">148</h4>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 bg-light rounded-3 text-center border">
                            <span class="text-muted small">Acceptance Rate</span>
                            <h4 class="fw-bold text-success mt-1 mb-0">96.4%</h4>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 bg-light rounded-3 text-center border">
                            <span class="text-muted small">Cancellation Rate</span>
                            <h4 class="fw-bold text-danger mt-1 mb-0">1.8%</h4>
                        </div>
                    </div>
                </div>

                <div class="p-3 bg-light rounded-3 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-semibold text-dark">Remove this Captain</div>
                        <div class="text-muted small">Permanently delete driver records, vehicle association and licenses.</div>
                    </div>
                    <form action="{{ route('drivers.destroy', $driver) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this driver?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="fa-regular fa-trash-can me-1"></i> Delete Captain
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@include('drivers.partials.document-preview-modal')
@endsection

