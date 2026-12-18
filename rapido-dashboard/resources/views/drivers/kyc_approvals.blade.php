@extends('layouts.app')

@section('title', 'KYC Approvals')
@section('page-title', 'Captain KYC Approvals & Document Verification')

@section('content')
<div class="container-fluid px-0">
    <!-- Header with Action Button -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="page-header-icon bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                <x-icon name="kyc" size="20" />
            </div>
            <div>
                <h4 class="fw-bold mb-1">Captain KYC Approvals Desk</h4>
                <p class="text-muted small mb-0">Review mandatory documents, verify captain credentials, and approve mobile app duty access.</p>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('drivers.index') }}" class="btn btn-outline-dark shadow-sm fw-semibold">
                <x-icon name="drivers" size="16" /> All Drivers Fleet
            </a>
            <a href="{{ route('drivers.create') }}" class="btn btn-rapido shadow-sm">
                <x-icon name="plus" size="16" /> Onboard New Captain
            </a>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="card-custom p-3 mb-4">
        <form method="GET" action="{{ route('drivers.kyc-approvals') }}" class="row g-2 align-items-center">
            <div class="col-md-9 col-sm-12">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><x-icon name="search" size="15" class="text-muted" /></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search pending captains by name, phone, plate # or license..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3 col-sm-12 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100 fw-semibold">
                    <x-icon name="filter" size="15" /> Search Pending
                </button>
                @if(request('search'))
                    <a href="{{ route('drivers.kyc-approvals') }}" class="btn btn-light border" title="Reset Search"><x-icon name="rotate-ccw" size="15" /></a>
                @endif
            </div>
        </form>
    </div>

    <!-- Pending KYC Approvals Table Card -->
    <div class="card-custom overflow-hidden">
        <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light">
            <span class="fw-bold text-dark small text-uppercase d-inline-flex align-items-center gap-2">
                <x-icon name="clock" size="15" class="text-warning" /> Captains Awaiting Document Verification ({{ $drivers->total() }})
            </span>
            <span class="badge bg-warning text-dark px-3 py-1 fw-bold rounded-pill">
                Action Required
            </span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase text-secondary">
                    <tr>
                        <th class="ps-4">Captain / Driver</th>
                        <th>Vehicle & Plate</th>
                        <th>License Number</th>
                        <th>4 Mandatory Docs Status</th>
                        <th>KYC Progress</th>
                        <th>Review Decision</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse($drivers as $driver)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-2">
                                    @include('drivers.partials.avatar', [
                                        'driver' => $driver,
                                        'size' => 38,
                                        'fontSize' => '0.85rem',
                                        'bg' => '#fef3c7',
                                        'color' => '#d97706',
                                        'fallbackToSelfie' => true,
                                    ])
                                    <div>
                                        <a href="{{ route('drivers.show', $driver) }}" class="fw-bold text-dark text-decoration-none">
                                            {{ $driver->name }}
                                        </a>
                                        <div class="text-muted small">{{ $driver->phone }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border me-1">{{ $driver->vehicle_type }}</span>
                                <span class="font-monospace small text-muted">{{ $driver->vehicle_number }}</span>
                            </td>
                            <td>
                                <span class="font-monospace fw-semibold">{{ $driver->license_number }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <!-- Aadhar -->
                                    <span class="badge {{ $driver->aadhar_card ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-muted' }}" title="Aadhar Card">
                                        <i class="fa-solid fa-address-card"></i> Aadhar
                                    </span>
                                    <!-- License -->
                                    <span class="badge {{ ($driver->driving_license || $driver->license_document) ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-muted' }}" title="Driving License">
                                        <i class="fa-solid fa-id-badge"></i> License
                                    </span>
                                    <!-- RC -->
                                    <span class="badge {{ ($driver->vehicle_rc || $driver->vehicle_document) ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-muted' }}" title="Vehicle RC">
                                        <i class="fa-solid fa-car-side"></i> RC
                                    </span>
                                    <!-- Selfie -->
                                    <span class="badge {{ $driver->driver_selfie ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-muted' }}" title="Live Selfie">
                                        <i class="fa-solid fa-camera"></i> Selfie
                                    </span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1 fw-bold">
                                    {{ $driver->kyc_step ?? 0 }}/4 Docs
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <form action="{{ route('drivers.update-verification', $driver) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="verification_status" value="verified">
                                        <button type="submit" class="btn btn-sm btn-success py-1 px-2 fw-bold" title="1-Click Approve KYC">
                                            <i class="fa-solid fa-check"></i> Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('drivers.update-verification', $driver) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="verification_status" value="rejected">
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2" title="Reject Documents">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('drivers.show', $driver) }}" class="btn btn-sm btn-light border py-1 px-2" title="Review Full Profile & Documents">
                                    <i class="fa-regular fa-eye text-primary me-1"></i> Review
                                </a>
                                <a href="{{ route('drivers.edit', $driver) }}" class="btn btn-sm btn-light border py-1 px-2 text-danger" title="Upload / Edit Docs">
                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted mb-2">
                                    <i class="fa-solid fa-circle-check fs-1 text-success"></i>
                                </div>
                                <h6 class="fw-bold text-dark">No Pending KYC Approvals!</h6>
                                <p class="text-muted small mb-0">All captain documents are up to date and approved.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($drivers->hasPages())
            <div class="p-3 border-top d-flex justify-content-between align-items-center">
                <span class="small text-muted">Showing {{ $drivers->firstItem() }} to {{ $drivers->lastItem() }} of {{ $drivers->total() }} pending captains</span>
                {{ $drivers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

