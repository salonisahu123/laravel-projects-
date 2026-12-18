@extends('layouts.app')

@section('title', 'Parcel Deliveries')
@section('page-title', 'Parcel Deliveries & Courier Logistics')

@section('content')
<div class="container-fluid px-0">
    <!-- Header with Action Buttons -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="page-header-icon bg-info-subtle text-info-emphasis border border-info-subtle">
                <x-icon name="parcels" size="20" />
            </div>
            <div>
                <h4 class="fw-bold mb-1">Parcel Deliveries &amp; Consignments</h4>
                <p class="text-muted small mb-0">Manage on-demand courier dispatches, track door-to-door deliveries, verify Dual-OTP security, and audit logistics revenue.</p>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('parcels.export', request()->query()) }}" class="btn btn-outline-success shadow-sm fw-semibold">
                <x-icon name="download" size="16" /> Export to CSV
            </a>
            <a href="{{ route('parcels.create') }}" class="btn btn-rapido shadow-sm">
                <x-icon name="plus" size="16" /> New Parcel Consignment
            </a>
        </div>
    </div>

    <!-- Quick Metrics Row -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-sm-6">
            <div class="card-custom p-3 h-100 border-start border-4 border-info">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Total Consignments</span>
                        <h4 class="fw-bold text-dark mt-1 mb-0">{{ $counts['total'] ?? 0 }}</h4>
                    </div>
                    <div class="avatar-circle" style="background: #e0f2fe; color: #0284c7; border-radius: 12px;">
                        <x-icon name="parcels" size="19" />
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="card-custom p-3 h-100 border-start border-4 border-primary">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">In Transit / Delivering</span>
                        <h4 class="fw-bold text-primary mt-1 mb-0">{{ $counts['in_transit'] ?? 0 }}</h4>
                    </div>
                    <div class="avatar-circle" style="background: #e0e7ff; color: #4f46e5; border-radius: 12px;">
                        <x-icon name="truck" size="19" />
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="card-custom p-3 h-100 border-start border-4 border-success">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Delivered Packages</span>
                        <h4 class="fw-bold text-success mt-1 mb-0">{{ $counts['delivered'] ?? 0 }}</h4>
                    </div>
                    <div class="avatar-circle" style="background: #dcfce7; color: #16a34a; border-radius: 12px;">
                        <x-icon name="check-circle" size="19" />
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="card-custom p-3 h-100 border-start border-4 border-danger">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Settled Revenue</span>
                        <h4 class="fw-bold text-dark mt-1 mb-0">{{ number_format($counts['total_revenue'] ?? 0, 2) }} <small class="fs-6 text-danger fw-bold">ETB</small></h4>
                    </div>
                    <div class="avatar-circle" style="background: #fee2e2; color: #dc2626; border-radius: 12px;">
                        <x-icon name="wallet" size="19" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="card-custom p-3 mb-4">
        <form method="GET" action="{{ route('parcels.index') }}" class="row g-2 align-items-center">
            <div class="col-md-4 col-sm-12">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><x-icon name="search" size="15" class="text-muted" /></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search by consignment #, sender, receiver, captain..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-2 col-sm-6">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="order_created" {{ request('status') === 'order_created' ? 'selected' : '' }}>Order Created</option>
                    <option value="in_transit" {{ request('status') === 'in_transit' ? 'selected' : '' }}>In Transit</option>
                    <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <select name="vehicle_type" class="form-select">
                    <option value="">All Vehicles</option>
                    <option value="Bike" {{ request('vehicle_type') === 'Bike' ? 'selected' : '' }}>Bike</option>
                    <option value="Scooter" {{ request('vehicle_type') === 'Scooter' ? 'selected' : '' }}>Scooter</option>
                    <option value="Auto" {{ request('vehicle_type') === 'Auto' ? 'selected' : '' }}>Auto / Cargo</option>
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <select name="payment_mode" class="form-select">
                    <option value="">All Payments</option>
                    <option value="Cash" {{ request('payment_mode') === 'Cash' ? 'selected' : '' }}>Cash</option>
                    <option value="Wallet" {{ request('payment_mode') === 'Wallet' ? 'selected' : '' }}>Wallet</option>
                    <option value="Telebirr" {{ request('payment_mode') === 'Telebirr' ? 'selected' : '' }}>Telebirr</option>
                    <option value="CBE Birr" {{ request('payment_mode') === 'CBE Birr' ? 'selected' : '' }}>CBE Birr</option>
                </select>
            </div>
            <div class="col-md-2 col-sm-6 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100 fw-semibold">Filter</button>
                @if(request()->hasAny(['search', 'status', 'vehicle_type', 'payment_mode']))
                    <a href="{{ route('parcels.index') }}" class="btn btn-light border" title="Clear Filters"><i class="fa-solid fa-xmark"></i></a>
                @endif
            </div>
        </form>
    </div>

    <!-- Parcels Table Card -->
    <div class="card-custom overflow-hidden mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase text-secondary">
                    <tr>
                        <th class="ps-4">Consignment #</th>
                        <th>Sender & Receiver</th>
                        <th>Captain / Courier</th>
                        <th>Pickup & Drop Route</th>
                        <th>Category & Weight</th>
                        <th>Security OTP</th>
                        <th>Fare</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse($parcels as $parcel)
                        <tr>
                            <td class="ps-4">
                                <a href="{{ route('parcels.show', $parcel) }}" class="badge bg-light text-dark font-monospace fw-bold border px-2 py-1 text-decoration-none">
                                    {{ $parcel->consignment_code }}
                                </a>
                                <div class="text-muted small mt-1">{{ $parcel->created_at ? $parcel->created_at->format('M d, H:i') : '' }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark"><i class="fa-solid fa-paper-plane text-muted me-1 small"></i>{{ $parcel->sender_name }}</div>
                                <div class="text-muted small">{{ $parcel->sender_phone }}</div>
                                <div class="fw-semibold text-dark mt-1"><i class="fa-solid fa-location-dot text-danger me-1 small"></i>{{ $parcel->receiver_name }}</div>
                                <div class="text-muted small">{{ $parcel->receiver_phone }}</div>
                            </td>
                            <td>
                                @if($parcel->driver)
                                    <div class="fw-semibold text-dark">{{ $parcel->driver->name }}</div>
                                    <div class="text-muted small">{{ $parcel->vehicle_type }} • {{ $parcel->driver->vehicle_number }}</div>
                                    <div class="text-muted small"><i class="fa-solid fa-phone small me-1"></i>{{ $parcel->driver->phone }}</div>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis">Awaiting Captain</span>
                                @endif
                            </td>
                            <td style="max-width: 240px;">
                                <div class="text-truncate" title="{{ $parcel->pickup_address }}">
                                    <i class="fa-solid fa-circle text-success small me-1"></i>{{ $parcel->pickup_address }}
                                </div>
                                <div class="text-truncate text-muted small mt-1" title="{{ $parcel->dropoff_address }}">
                                    <i class="fa-solid fa-location-dot text-danger small me-1"></i>{{ $parcel->dropoff_address }}
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $parcel->package_category }}</span>
                                <div class="text-muted small mt-1">{{ $parcel->weight_kg }} kg</div>
                                @if($parcel->insurance_opted)
                                    <span class="badge bg-success-subtle text-success py-0 px-1 mt-1" style="font-size: 0.68rem;">Insured</span>
                                @endif
                            </td>
                            <td>
                                <div class="small">
                                    <span class="text-muted">Pickup:</span> <strong class="font-monospace text-primary">{{ $parcel->pickup_otp }}</strong>
                                </div>
                                <div class="small">
                                    <span class="text-muted">Delivery:</span> <strong class="font-monospace text-success">{{ $parcel->delivery_otp }}</strong>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ number_format($parcel->price_quote, 2) }} ETB</div>
                                <div class="small">
                                    <span class="badge bg-light text-dark border">{{ $parcel->payment_mode }}</span>
                                    @if($parcel->payment_status === 'paid')
                                        <span class="badge bg-success-subtle text-success py-0 px-1">Paid</span>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning-emphasis py-0 px-1">Unpaid</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($parcel->status === 'delivered')
                                    <span class="badge-active"><span class="badge-dot"></span> Delivered</span>
                                @elseif($parcel->status === 'in_transit')
                                    <span class="badge bg-primary text-white py-1 px-2 rounded-pill">In Transit</span>
                                @elseif($parcel->status === 'order_created')
                                    <span class="badge bg-warning text-dark py-1 px-2 rounded-pill">Order Created</span>
                                @else
                                    <span class="badge-inactive"><span class="badge-dot"></span> Cancelled</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('parcels.show', $parcel) }}" class="btn btn-sm btn-light border py-1 px-2" title="View Consignment Details">
                                        <i class="fa-regular fa-eye text-muted"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-box-open fs-1 text-muted mb-3 d-block opacity-50"></i>
                                <h5>No Parcel Consignments Found</h5>
                                <p class="small mb-0">No parcel bookings match your search query or filters.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($parcels->hasPages())
            <div class="p-3 border-top d-flex justify-content-between align-items-center">
                <div class="small text-muted">
                    Showing {{ $parcels->firstItem() }} to {{ $parcels->lastItem() }} of {{ $parcels->total() }} parcels
                </div>
                <div>
                    {{ $parcels->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
