@extends('layouts.app')

@section('title', 'Ride Details')
@section('page-title', 'Trip Details: ' . $ride->ride_code)

@section('content')
<div class="container-fluid px-0">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <a href="{{ route('rides.index') }}" class="text-decoration-none text-muted small d-inline-flex align-items-center gap-1 mb-2">
                <i class="fa-solid fa-arrow-left"></i> Back to Rides
            </a>
            <h4 class="fw-bold mb-1">Trip #{{ $ride->ride_code }}</h4>
            <p class="text-muted small mb-0">Booked on {{ $ride->created_at ? $ride->created_at->format('M d, Y \a\t h:i A') : '—' }}</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            @if($ride->status === 'completed')
                <span class="badge-active px-3 py-2 fs-6"><span class="badge-dot"></span> Completed</span>
            @elseif($ride->status === 'in_progress')
                <span class="badge bg-primary text-white px-3 py-2 fs-6"><i class="fa-solid fa-route me-1"></i>In Progress</span>
            @elseif($ride->status === 'accepted')
                <span class="badge bg-info text-white px-3 py-2 fs-6"><i class="fa-solid fa-check me-1"></i>Accepted</span>
            @elseif($ride->status === 'pending')
                <span class="badge bg-warning text-dark px-3 py-2 fs-6"><i class="fa-regular fa-clock me-1"></i>Pending</span>
            @else
                <span class="badge-inactive px-3 py-2 fs-6"><span class="badge-dot"></span> Cancelled</span>
            @endif
        </div>
    </div>

    <div class="row g-4">
        <!-- Route & Fare Summary -->
        <div class="col-lg-8">
            <div class="card-custom p-4 mb-4">
                <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-route text-danger me-2"></i>Trip Itinerary & Route</h5>
                
                <div class="p-4 bg-light rounded-3 border mb-4">
                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="mt-1">
                            <i class="fa-solid fa-circle text-success fs-5"></i>
                        </div>
                        <div>
                            <span class="text-muted small text-uppercase fw-semibold">Pickup Location</span>
                            <h5 class="fw-bold text-dark mb-0">{{ $ride->pickup_address }}</h5>
                        </div>
                    </div>

                    <div class="border-start border-2 border-dashed ms-2 my-1 ps-4 text-muted small py-1">
                        <i class="fa-solid fa-arrow-down-long text-danger me-1"></i> Distance: <strong>{{ number_format($ride->distance_km, 1) }} km</strong>
                    </div>

                    <div class="d-flex align-items-start gap-3 mt-4">
                        <div class="mt-1">
                            <i class="fa-solid fa-location-dot text-danger fs-5"></i>
                        </div>
                        <div>
                            <span class="text-muted small text-uppercase fw-semibold">Dropoff Destination</span>
                            <h5 class="fw-bold text-dark mb-0">{{ $ride->dropoff_address }}</h5>
                        </div>
                    </div>
                </div>

                <!-- Fare & Settlement Details -->
                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-receipt text-danger me-2"></i>Payment & Financial Breakdown</h6>
                <div class="row g-3">
                    <div class="col-sm-4">
                        <div class="p-3 bg-light rounded-3 text-center border">
                            <span class="text-muted small d-block">Total Fare</span>
                            <h4 class="fw-bold text-danger mt-1 mb-0">{{ number_format($ride->fare_amount, 2) }} ETB</h4>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 bg-light rounded-3 text-center border">
                            <span class="text-muted small d-block">Payment Method</span>
                            <h5 class="fw-bold text-dark mt-1 mb-0">{{ $ride->payment_method }}</h5>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 bg-light rounded-3 text-center border">
                            <span class="text-muted small d-block">Settlement Status</span>
                            <h5 class="fw-bold mt-1 mb-0 {{ $ride->payment_status === 'paid' ? 'text-success' : 'text-warning' }}">
                                {{ ucfirst($ride->payment_status) }}
                            </h5>
                        </div>
                    </div>
                </div>

                @if($ride->cancellation_reason)
                    <div class="alert alert-danger mt-3 mb-0 small">
                        <strong>Cancellation Reason:</strong> {{ $ride->cancellation_reason }}
                    </div>
                @endif
            </div>

            <!-- Update Status Card -->
            <div class="card-custom p-4">
                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-sliders text-danger me-2"></i>Update Booking Status</h6>
                <form action="{{ route('rides.update-status', $ride) }}" method="POST" class="row g-3 align-items-end">
                    @csrf
                    @method('PATCH')
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Change Status</label>
                        <select name="status" class="form-select" id="status-select" onchange="document.getElementById('reason-box').style.display = (this.value === 'cancelled' ? 'block' : 'none');">
                            <option value="pending" {{ $ride->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="accepted" {{ $ride->status === 'accepted' ? 'selected' : '' }}>Accepted</option>
                            <option value="in_progress" {{ $ride->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="completed" {{ $ride->status === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $ride->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-5" id="reason-box" style="display: {{ $ride->status === 'cancelled' ? 'block' : 'none' }};">
                        <label class="form-label small fw-semibold">Cancellation Reason</label>
                        <input type="text" name="cancellation_reason" class="form-control" value="{{ $ride->cancellation_reason }}" placeholder="Reason for cancellation">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-rapido w-100">Update</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Passenger & Driver Cards -->
        <div class="col-lg-4">
            <!-- Passenger Card -->
            <div class="card-custom p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted small fw-semibold text-uppercase">Passenger</span>
                    <a href="{{ route('users.show', $ride->user) }}" class="small text-danger text-decoration-none">View Profile</a>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-circle" style="background: #fee2e2; color: #dc2626;">
                        {{ strtoupper(substr($ride->user->name ?? 'U', 0, 1)) }}
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0">{{ $ride->user->name ?? 'Unknown User' }}</h6>
                        <div class="text-muted small">{{ $ride->user->phone ?? 'No phone' }}</div>
                        <div class="text-muted small">{{ $ride->user->email ?? 'No email' }}</div>
                    </div>
                </div>
            </div>

            <!-- Driver Card -->
            <div class="card-custom p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted small fw-semibold text-uppercase">Captain / Vehicle</span>
                    @if($ride->driver)
                        <a href="{{ route('drivers.show', $ride->driver) }}" class="small text-danger text-decoration-none">View Details</a>
                    @endif
                </div>

                @if($ride->driver)
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="avatar-circle" style="background: #fee2e2; color: #dc2626;">
                            {{ strtoupper(substr($ride->driver->name, 0, 1)) }}
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0">{{ $ride->driver->name }}</h6>
                            <div class="text-muted small">{{ $ride->driver->phone }}</div>
                            <span class="badge bg-warning-subtle text-dark border"><i class="fa-solid fa-star text-warning"></i> {{ number_format($ride->driver->rating, 2) }}</span>
                        </div>
                    </div>

                    <div class="p-3 bg-light rounded-3 border small">
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-muted">Vehicle Type:</span>
                            <span class="fw-bold text-dark">{{ $ride->vehicle_type }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-muted">Vehicle Model:</span>
                            <span class="fw-semibold text-dark">{{ $ride->driver->vehicle_model ?? 'Standard' }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-muted">Plate Number:</span>
                            <span class="fw-bold font-monospace text-dark">{{ $ride->driver->vehicle_number }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-muted">License:</span>
                            <span class="fw-bold font-monospace text-dark">{{ $ride->driver->license_number }}</span>
                        </div>
                    </div>
                @else
                    <div class="p-4 bg-light rounded-3 text-center border">
                        <i class="fa-solid fa-spinner fa-spin text-warning fs-3 mb-2"></i>
                        <h6 class="fw-bold text-dark mb-1">Searching for nearby Captain</h6>
                        <p class="text-muted small mb-0">No driver has been assigned to this trip yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

