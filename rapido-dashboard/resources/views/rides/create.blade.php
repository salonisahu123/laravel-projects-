@extends('layouts.app')

@section('title', 'Dispatch New Ride')
@section('page-title', 'Create Ride Booking')

@section('content')
<div class="container-fluid px-0">
    <div class="mb-4">
        <a href="{{ route('rides.index') }}" class="text-decoration-none text-muted small d-inline-flex align-items-center gap-1 mb-2">
            <i class="fa-solid fa-arrow-left"></i> Back to Rides
        </a>
        <h4 class="fw-bold mb-1">Dispatch / Book Ride</h4>
        <p class="text-muted small mb-0">Manually book a trip for a customer and assign an available driver.</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card-custom p-4">
                <form action="{{ route('rides.store') }}" method="POST">
                    @csrf

                    <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-user-group text-danger me-2"></i>Passenger & Captain Selection</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="user_id" class="form-label fw-semibold small">Passenger / Customer <span class="text-danger">*</span></label>
                            <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id" required>
                                <option value="">-- Select Registered Passenger --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->phone ?? $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="driver_id" class="form-label fw-semibold small">Assign Captain / Driver</label>
                            <select class="form-select @error('driver_id') is-invalid @enderror" id="driver_id" name="driver_id">
                                <option value="">-- Auto-Dispatch / Unassigned --</option>
                                @foreach($drivers as $driver)
                                    <option value="{{ $driver->id }}" {{ old('driver_id') == $driver->id ? 'selected' : '' }}>
                                        {{ $driver->name }} - {{ $driver->vehicle_type }} ({{ $driver->vehicle_number }})
                                    </option>
                                @endforeach
                            </select>
                            @error('driver_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark mb-3 pt-3 border-top"><i class="fa-solid fa-map-location-dot text-danger me-2"></i>Trip Route</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="pickup_address" class="form-label fw-semibold small">Pickup Location <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-circle text-success small"></i></span>
                                <input type="text" class="form-control @error('pickup_address') is-invalid @enderror" id="pickup_address" name="pickup_address" value="{{ old('pickup_address') }}" placeholder="e.g. Bole Medhanialem, Addis Ababa" required>
                            </div>
                            @error('pickup_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="dropoff_address" class="form-label fw-semibold small">Dropoff Destination <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-location-dot text-danger small"></i></span>
                                <input type="text" class="form-control @error('dropoff_address') is-invalid @enderror" id="dropoff_address" name="dropoff_address" value="{{ old('dropoff_address') }}" placeholder="e.g. Mexico Square, Kirkos" required>
                            </div>
                            @error('dropoff_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark mb-3 pt-3 border-top"><i class="fa-solid fa-receipt text-danger me-2"></i>Fare & Payment Details</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label for="vehicle_type" class="form-label fw-semibold small">Vehicle Service <span class="text-danger">*</span></label>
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

                        <div class="col-md-3">
                            <label for="distance_km" class="form-label fw-semibold small">Distance (KM) <span class="text-danger">*</span></label>
                            <input type="number" step="0.1" min="0.1" class="form-control @error('distance_km') is-invalid @enderror" id="distance_km" name="distance_km" value="{{ old('distance_km', '5.0') }}" required>
                            @error('distance_km')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="fare_amount" class="form-label fw-semibold small">Fare (ETB) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="1" class="form-control @error('fare_amount') is-invalid @enderror" id="fare_amount" name="fare_amount" value="{{ old('fare_amount', '150.00') }}" required>
                            @error('fare_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="status" class="form-label fw-semibold small">Ride Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="accepted" {{ old('status') === 'accepted' ? 'selected' : '' }}>Accepted</option>
                                <option value="in_progress" {{ old('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ old('status', 'completed') === 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="payment_method" class="form-label fw-semibold small">Payment Gateway <span class="text-danger">*</span></label>
                            <select class="form-select @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method" required>
                                <option value="Telebirr" {{ old('payment_method', 'Telebirr') === 'Telebirr' ? 'selected' : '' }}>Telebirr (Ethio Telecom)</option>
                                <option value="CBE Birr" {{ old('payment_method') === 'CBE Birr' ? 'selected' : '' }}>Commercial Bank of Ethiopia (CBE Birr)</option>
                                <option value="Cash" {{ old('payment_method') === 'Cash' ? 'selected' : '' }}>Direct Cash Payment</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="payment_status" class="form-label fw-semibold small">Payment Settlement <span class="text-danger">*</span></label>
                            <select class="form-select @error('payment_status') is-invalid @enderror" id="payment_status" name="payment_status" required>
                                <option value="paid" {{ old('payment_status', 'paid') === 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="pending" {{ old('payment_status') === 'pending' ? 'selected' : '' }}>Pending Settlement</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('rides.index') }}" class="btn btn-light border">Cancel</a>
                        <button type="submit" class="btn btn-rapido">
                            <i class="fa-solid fa-paper-plane me-1"></i> Dispatch Ride
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4 mt-3 mt-lg-0">
            <div class="card-custom p-4 bg-light">
                <h6 class="fw-bold mb-2 text-dark"><i class="fa-solid fa-circle-info text-danger me-2"></i>Fare Calculation Guide</h6>
                <p class="text-muted small mb-2">Standard base fares in Addis Ababa:</p>
                <ul class="text-muted small ps-3 mb-3">
                    <li><strong>Rapido Bike:</strong> 50 ETB Base + 20 ETB / KM</li>
                    <li><strong>Bajaj / Auto:</strong> 70 ETB Base + 30 ETB / KM</li>
                    <li><strong>Private Car:</strong> 120 ETB Base + 60 ETB / KM</li>
                    <li><strong>City Taxi:</strong> 150 ETB Base + 50 ETB / KM</li>
                </ul>
                <div class="alert alert-danger mb-0 small">
                    <i class="fa-solid fa-shield-halved me-1"></i> Driver will receive a push notification instantly upon assignment.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

