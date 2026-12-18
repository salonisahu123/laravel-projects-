@extends('layouts.app')

@section('title', 'Ride Bookings')
@section('page-title', 'Ride Bookings & Trip History')

@section('content')
<div class="container-fluid px-0">
    <!-- Header with Action Buttons -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="page-header-icon bg-danger-subtle text-danger border border-danger-subtle">
                <x-icon name="rides" size="20" />
            </div>
            <div>
                <h4 class="fw-bold mb-1">Ride Bookings &amp; Trips</h4>
                <p class="text-muted small mb-0">Track real-time trips, dispatch rides, verify fares in Ethiopian Birr (ETB), and review trip history.</p>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('rides.export') }}" class="btn btn-outline-success shadow-sm fw-semibold">
                <x-icon name="download" size="16" /> Export to CSV
            </a>
            <a href="{{ route('rides.create') }}" class="btn btn-rapido shadow-sm">
                <x-icon name="plus" size="16" /> New Ride Booking
            </a>
        </div>
    </div>

    <!-- Quick Metrics Row -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-sm-6">
            <div class="card-custom p-3 h-100 border-start border-4 border-danger">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Total Completed Revenue</span>
                        <h4 class="fw-bold text-dark mt-1 mb-0">{{ number_format($counts['total_revenue'] ?? 0, 2) }} <small class="fs-6 text-danger fw-bold">ETB</small></h4>
                    </div>
                    <div class="avatar-circle" style="background: #fee2e2; color: #dc2626; border-radius: 12px;">
                        <x-icon name="wallet" size="19" />
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="card-custom p-3 h-100 border-start border-4 border-success">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Completed Rides</span>
                        <h4 class="fw-bold text-success mt-1 mb-0">{{ $counts['completed'] ?? 0 }}</h4>
                    </div>
                    <div class="avatar-circle" style="background: #dcfce7; color: #16a34a; border-radius: 12px;">
                        <x-icon name="check-circle" size="19" />
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="card-custom p-3 h-100 border-start border-4 border-primary">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">In Progress / Active</span>
                        <h4 class="fw-bold text-primary mt-1 mb-0">{{ $counts['in_progress'] ?? 0 }}</h4>
                    </div>
                    <div class="avatar-circle" style="background: #e0f2fe; color: #0284c7; border-radius: 12px;">
                        <x-icon name="car" size="19" />
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="card-custom p-3 h-100 border-start border-4 border-warning">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Pending Dispatch</span>
                        <h4 class="fw-bold text-warning-emphasis mt-1 mb-0">{{ $counts['pending'] ?? 0 }}</h4>
                    </div>
                    <div class="avatar-circle" style="background: #fef3c7; color: #b45309; border-radius: 12px;">
                        <x-icon name="clock" size="19" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="card-custom p-3 mb-4">
        <form method="GET" action="{{ route('rides.index') }}" class="row g-2 align-items-center">
            <div class="col-md-4 col-sm-12">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><x-icon name="search" size="15" class="text-muted" /></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search by ride #, customer, driver, or location..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-2 col-sm-6">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Accepted</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <select name="vehicle_type" class="form-select">
                    <option value="">All Vehicles</option>
                    <option value="Bike" {{ request('vehicle_type') === 'Bike' ? 'selected' : '' }}>Rapido Bike</option>
                    <option value="Auto" {{ request('vehicle_type') === 'Auto' ? 'selected' : '' }}>Bajaj / Auto</option>
                    <option value="Car" {{ request('vehicle_type') === 'Car' ? 'selected' : '' }}>Private Car</option>
                    <option value="Taxi" {{ request('vehicle_type') === 'Taxi' ? 'selected' : '' }}>City Taxi</option>
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <select name="payment_method" class="form-select">
                    <option value="">All Payments</option>
                    <option value="Telebirr" {{ request('payment_method') === 'Telebirr' ? 'selected' : '' }}>Telebirr</option>
                    <option value="CBE Birr" {{ request('payment_method') === 'CBE Birr' ? 'selected' : '' }}>CBE Birr</option>
                    <option value="Cash" {{ request('payment_method') === 'Cash' ? 'selected' : '' }}>Cash</option>
                </select>
            </div>
            <div class="col-md-2 col-sm-6 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100 fw-semibold">Filter</button>
                @if(request()->hasAny(['search', 'status', 'vehicle_type', 'payment_method']))
                    <a href="{{ route('rides.index') }}" class="btn btn-light border" title="Reset Filters"><i class="fa-solid fa-rotate-left"></i></a>
                @endif
            </div>
        </form>
    </div>

    <!-- Rides Table Card -->
    <div class="card-custom overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase text-secondary">
                    <tr>
                        <th class="ps-4">Trip Code</th>
                        <th>Passenger</th>
                        <th>Captain / Vehicle</th>
                        <th>Trip Route</th>
                        <th>Distance & Fare</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse ($rides as $ride)
                        <tr>
                            <td class="ps-4">
                                <span class="badge bg-light text-dark font-monospace fw-bold border px-2 py-1">
                                    {{ $ride->ride_code }}
                                </span>
                                <div class="text-muted small mt-1" style="font-size: 0.72rem;">
                                    {{ $ride->created_at ? $ride->created_at->format('M d, h:i A') : '—' }}
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $ride->user->name ?? 'Unknown User' }}</div>
                                <div class="text-muted small"><i class="fa-solid fa-phone me-1 small"></i>{{ $ride->user->phone ?? '—' }}</div>
                            </td>
                            <td>
                                @if($ride->driver)
                                    <div class="fw-semibold text-dark">{{ $ride->driver->name }}</div>
                                    <div class="text-muted small">
                                        <span class="badge bg-light text-dark border py-0 px-1">
                                            @if($ride->vehicle_type == 'Bike') <i class="fa-solid fa-motorcycle text-danger me-1"></i>
                                            @elseif($ride->vehicle_type == 'Auto') <i class="fa-solid fa-truck-pickup text-info me-1"></i>
                                            @elseif($ride->vehicle_type == 'Taxi') <i class="fa-solid fa-taxi text-success me-1"></i>
                                            @else <i class="fa-solid fa-car text-primary me-1"></i>
                                            @endif
                                            {{ $ride->driver->vehicle_number }}
                                        </span>
                                    </div>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis"><i class="fa-solid fa-spinner fa-spin me-1"></i>Searching...</span>
                                @endif
                            </td>
                            <td style="max-width: 240px;">
                                <div class="d-flex align-items-center gap-1 text-truncate">
                                    <i class="fa-solid fa-circle text-success" style="font-size: 0.55rem;"></i>
                                    <span class="text-dark fw-medium text-truncate" title="{{ $ride->pickup_address }}">{{ $ride->pickup_address }}</span>
                                </div>
                                <div class="d-flex align-items-center gap-1 text-truncate mt-1">
                                    <i class="fa-solid fa-location-dot text-danger" style="font-size: 0.65rem;"></i>
                                    <span class="text-muted text-truncate" title="{{ $ride->dropoff_address }}">{{ $ride->dropoff_address }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ number_format($ride->fare_amount, 2) }} ETB</div>
                                <div class="text-muted small">{{ number_format($ride->distance_km, 1) }} km</div>
                            </td>
                            <td>
                                <div>
                                    @if($ride->payment_method === 'Telebirr')
                                        <span class="badge bg-primary-subtle text-primary border"><i class="fa-solid fa-mobile-screen me-1"></i>Telebirr</span>
                                    @elseif($ride->payment_method === 'CBE Birr')
                                        <span class="badge bg-purple-subtle text-dark border" style="background: #f3e8ff;"><i class="fa-solid fa-building-columns me-1"></i>CBE Birr</span>
                                    @else
                                        <span class="badge bg-success-subtle text-success border"><i class="fa-solid fa-money-bill me-1"></i>Cash</span>
                                    @endif
                                </div>
                                <span class="badge {{ $ride->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }} mt-1 py-0 px-2" style="font-size: 0.68rem;">
                                    {{ ucfirst($ride->payment_status) }}
                                </span>
                            </td>
                            <td>
                                @if($ride->status === 'completed')
                                    <span class="badge-active"><span class="badge-dot"></span> Completed</span>
                                @elseif($ride->status === 'in_progress')
                                    <span class="badge bg-primary-subtle text-primary border rounded-pill px-2 py-1"><i class="fa-solid fa-route me-1"></i>In Progress</span>
                                @elseif($ride->status === 'accepted')
                                    <span class="badge bg-info-subtle text-info border rounded-pill px-2 py-1"><i class="fa-solid fa-check me-1"></i>Accepted</span>
                                @elseif($ride->status === 'pending')
                                    <span class="badge bg-warning-subtle text-warning-emphasis border rounded-pill px-2 py-1"><i class="fa-regular fa-clock me-1"></i>Pending</span>
                                @else
                                    <span class="badge-inactive"><span class="badge-dot"></span> Cancelled</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('rides.show', $ride) }}" class="btn btn-light border" title="View Details">
                                        <i class="fa-regular fa-eye text-muted"></i>
                                    </a>
                                    @if($ride->status !== 'completed' && $ride->status !== 'cancelled')
                                        <button type="button" class="btn btn-light border text-success" title="Mark Completed" onclick="if(confirm('Mark ride #{{ $ride->ride_code }} as completed?')) document.getElementById('complete-form-{{ $ride->id }}').submit();">
                                            <i class="fa-solid fa-circle-check"></i>
                                        </button>
                                        <form id="complete-form-{{ $ride->id }}" action="{{ route('rides.update-status', $ride) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="completed">
                                        </form>
                                    @endif
                                    <form action="{{ route('rides.destroy', $ride) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete ride record {{ $ride->ride_code }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-light border text-danger" title="Delete">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-route fs-2 mb-2 d-block text-secondary"></i>
                                No ride bookings found matching your search.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($rides->hasPages())
            <div class="p-3 border-top d-flex justify-content-end">
                {{ $rides->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

