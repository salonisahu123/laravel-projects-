@extends('layouts.app')

@section('title', 'Drivers Management')
@section('page-title', 'Drivers & Fleet Management')

@section('content')
<div class="container-fluid px-0">
    <!-- Header with Action Button -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="page-header-icon bg-danger-subtle text-danger border border-danger-subtle">
                <x-icon name="drivers" size="20" />
            </div>
            <div>
                <h4 class="fw-bold mb-1">Captains &amp; Drivers Fleet</h4>
                <p class="text-muted small mb-0">Onboard drivers, manage vehicle assignments, verify licenses, and monitor fleet status.</p>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('drivers.export') }}" class="btn btn-outline-success shadow-sm fw-semibold">
                <x-icon name="download" size="16" /> Export to CSV
            </a>
            <a href="{{ route('drivers.create') }}" class="btn btn-rapido shadow-sm">
                <x-icon name="plus" size="16" /> Add New Driver
            </a>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="card-custom p-3 mb-4">
        <form method="GET" action="{{ route('drivers.index') }}" class="row g-2 align-items-center">
            <div class="col-md-3 col-sm-12">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><x-icon name="search" size="15" class="text-muted" /></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search by name, phone, plate # or license..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <select name="vehicle_type" class="form-select">
                    <option value="">All Vehicles</option>
                    <option value="Bike" {{ request('vehicle_type') === 'Bike' ? 'selected' : '' }}>Rapido Bike</option>
                    <option value="Auto" {{ request('vehicle_type') === 'Auto' ? 'selected' : '' }}>Bajaj / Auto</option>
                    <option value="Car" {{ request('vehicle_type') === 'Car' ? 'selected' : '' }}>Private Car</option>
                    <option value="Taxi" {{ request('vehicle_type') === 'Taxi' ? 'selected' : '' }}>City Taxi</option>
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active Only</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive Only</option>
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <select name="verification_status" class="form-select">
                    <option value="">All Documents</option>
                    <option value="verified" {{ request('verification_status') === 'verified' ? 'selected' : '' }}>Verified</option>
                    <option value="pending" {{ request('verification_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="rejected" {{ request('verification_status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="col-md-2 col-sm-12 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100 fw-semibold">Filter</button>
                @if(request()->hasAny(['search', 'vehicle_type', 'status', 'verification_status']))
                    <a href="{{ route('drivers.index') }}" class="btn btn-light border" title="Reset Filters"><x-icon name="rotate-ccw" size="15" /></a>
                @endif
            </div>
        </form>
    </div>

    <!-- Drivers Table Card -->
    <div class="card-custom overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase text-secondary">
                    <tr>
                        <th class="ps-4">Captain / Driver</th>
                        <th>Vehicle Details</th>
                        <th>Plate Number</th>
                        <th>License #</th>
                        <th>Rating</th>
                        <th>Fleet Status</th>
                        <th>Documents</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse ($drivers as $driver)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    @include('drivers.partials.avatar', [
                                        'driver' => $driver,
                                        'size' => 40,
                                        'fontSize' => '0.9rem',
                                        'fallbackToSelfie' => true,
                                    ])
                                    <div>
                                        <div class="fw-bold text-dark">{{ $driver->name }}</div>
                                        <div class="text-muted small">
                                            <i class="fa-solid fa-phone me-1 small"></i>{{ $driver->phone }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <span class="badge bg-light text-dark border">
                                        @if($driver->vehicle_type == 'Bike') <i class="fa-solid fa-motorcycle text-danger me-1"></i>
                                        @elseif($driver->vehicle_type == 'Auto') <i class="fa-solid fa-truck-pickup text-info me-1"></i>
                                        @elseif($driver->vehicle_type == 'Taxi') <i class="fa-solid fa-taxi text-success me-1"></i>
                                        @else <i class="fa-solid fa-car text-primary me-1"></i>
                                        @endif
                                        {{ $driver->vehicle_type }}
                                    </span>
                                    <div class="text-muted small mt-1">{{ $driver->vehicle_model ?? 'Standard' }}</div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-dark-subtle text-dark-emphasis font-monospace fw-bold px-2 py-1">
                                    {{ $driver->vehicle_number }}
                                </span>
                            </td>
                            <td>
                                <span class="font-monospace small text-muted">{{ $driver->license_number }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-1">
                                    <i class="fa-solid fa-star text-warning"></i>
                                    <span class="fw-bold text-dark">{{ number_format($driver->rating, 2) }}</span>
                                </div>
                            </td>
                            <td>
                                <form action="{{ route('drivers.toggle-status', $driver) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="border-0 bg-transparent p-0" title="Click to toggle status">
                                        @if($driver->status === 'active')
                                            <span class="badge-active" role="button"><span class="badge-dot"></span> Active</span>
                                        @else
                                            <span class="badge-inactive" role="button"><span class="badge-dot"></span> Inactive</span>
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm p-0 border-0 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        @if($driver->verification_status === 'verified')
                                            <span class="badge bg-success-subtle text-success border"><i class="fa-solid fa-circle-check me-1"></i>Verified</span>
                                        @elseif($driver->verification_status === 'pending')
                                            <span class="badge bg-warning-subtle text-warning-emphasis border"><i class="fa-solid fa-clock me-1"></i>Pending</span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger border"><i class="fa-solid fa-ban me-1"></i>Rejected</span>
                                        @endif
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm small">
                                        <li>
                                            <form action="{{ route('drivers.update-verification', $driver) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="verification_status" value="verified">
                                                <button type="submit" class="dropdown-item text-success py-1"><i class="fa-solid fa-check me-2"></i>Mark Verified</button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route('drivers.update-verification', $driver) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="verification_status" value="pending">
                                                <button type="submit" class="dropdown-item text-warning py-1"><i class="fa-solid fa-clock me-2"></i>Mark Pending</button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route('drivers.update-verification', $driver) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="verification_status" value="rejected">
                                                <button type="submit" class="dropdown-item text-danger py-1"><i class="fa-solid fa-ban me-2"></i>Mark Rejected</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('drivers.show', $driver) }}" class="btn btn-light border" title="View Details">
                                        <i class="fa-regular fa-eye text-muted"></i>
                                    </a>
                                    <a href="{{ route('drivers.edit', $driver) }}" class="btn btn-light border text-danger" title="Edit Driver">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('drivers.destroy', $driver) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete driver {{ $driver->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-light border text-danger" title="Delete Driver">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-id-badge fs-2 mb-2 d-block text-secondary"></i>
                                No drivers found matching your filter criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($drivers->hasPages())
            <div class="p-3 border-top d-flex justify-content-end">
                {{ $drivers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
