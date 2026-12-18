@extends('layouts.app')

@section('title', 'Dispatch New Parcel')
@section('page-title', 'Create Parcel Consignment')

@section('content')
<div class="container-fluid px-0">
    <div class="mb-4">
        <a href="{{ route('parcels.index') }}" class="text-decoration-none text-muted small d-inline-flex align-items-center gap-1 mb-2">
            <i class="fa-solid fa-arrow-left"></i> Back to Parcel Deliveries
        </a>
        <h4 class="fw-bold mb-1">Dispatch / Book Parcel Consignment</h4>
        <p class="text-muted small mb-0">Manually book a door-to-door courier dispatch for a sender and assign an available captain.</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card-custom p-4">
                <form action="{{ route('parcels.store') }}" method="POST">
                    @csrf

                    <!-- Sender & Receiver Information -->
                    <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-users text-danger me-2"></i>Sender & Recipient Parties</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="sender_name" class="form-label fw-semibold small">Sender Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('sender_name') is-invalid @enderror" id="sender_name" name="sender_name" value="{{ old('sender_name') }}" placeholder="e.g. Abebe Bikila" required>
                            @error('sender_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="sender_phone" class="form-label fw-semibold small">Sender Phone <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('sender_phone') is-invalid @enderror" id="sender_phone" name="sender_phone" value="{{ old('sender_phone') }}" placeholder="e.g. +251 91 234 5678" required>
                            @error('sender_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="receiver_name" class="form-label fw-semibold small">Recipient Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('receiver_name') is-invalid @enderror" id="receiver_name" name="receiver_name" value="{{ old('receiver_name') }}" placeholder="e.g. Tigist Assefa" required>
                            @error('receiver_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="receiver_phone" class="form-label fw-semibold small">Recipient Phone <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('receiver_phone') is-invalid @enderror" id="receiver_phone" name="receiver_phone" value="{{ old('receiver_phone') }}" placeholder="e.g. +251 91 888 1234" required>
                            @error('receiver_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label for="user_id" class="form-label fw-semibold small">Linked User Account (Optional)</label>
                            <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id">
                                <option value="">-- Guest / Walk-in Booking --</option>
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
                    </div>

                    <!-- Pickup & Dropoff Route -->
                    <h6 class="fw-bold text-dark mb-3 pt-3 border-top"><i class="fa-solid fa-route text-danger me-2"></i>Pickup & Dropoff Locations</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="pickup_address" class="form-label fw-semibold small">Pickup Address <span class="text-danger">*</span></label>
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
                                <input type="text" class="form-control @error('dropoff_address') is-invalid @enderror" id="dropoff_address" name="dropoff_address" value="{{ old('dropoff_address') }}" placeholder="e.g. Piazza Post Office, Addis Ababa" required>
                            </div>
                            @error('dropoff_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Package Specifications -->
                    <h6 class="fw-bold text-dark mb-3 pt-3 border-top"><i class="fa-solid fa-box text-danger me-2"></i>Package Specifications</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label for="package_category" class="form-label fw-semibold small">Package Category <span class="text-danger">*</span></label>
                            <select class="form-select @error('package_category') is-invalid @enderror" id="package_category" name="package_category" required>
                                <option value="Documents & Books" {{ old('package_category') === 'Documents & Books' ? 'selected' : '' }}>Documents & Books</option>
                                <option value="Electronics & Gadgets" {{ old('package_category') === 'Electronics & Gadgets' ? 'selected' : '' }}>Electronics & Gadgets</option>
                                <option value="Clothes & Personal Items" {{ old('package_category') === 'Clothes & Personal Items' ? 'selected' : '' }}>Clothes & Personal Items</option>
                                <option value="Packaged Food Items" {{ old('package_category') === 'Packaged Food Items' ? 'selected' : '' }}>Packaged Food Items</option>
                                <option value="Heavy Goods & Boxes" {{ old('package_category') === 'Heavy Goods & Boxes' ? 'selected' : '' }}>Heavy Goods & Boxes</option>
                            </select>
                            @error('package_category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="vehicle_type" class="form-label fw-semibold small">Transit Vehicle <span class="text-danger">*</span></label>
                            <select class="form-select @error('vehicle_type') is-invalid @enderror" id="vehicle_type" name="vehicle_type" required>
                                <option value="Bike" {{ old('vehicle_type') === 'Bike' ? 'selected' : '' }}>Bike Courier (Fastest)</option>
                                <option value="Scooter" {{ old('vehicle_type') === 'Scooter' ? 'selected' : '' }}>Scooter Delivery</option>
                                <option value="Auto" {{ old('vehicle_type') === 'Auto' ? 'selected' : '' }}>Auto / Cargo (Heavy Load)</option>
                            </select>
                            @error('vehicle_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="weight_kg" class="form-label fw-semibold small">Weight (kg) <span class="text-danger">*</span></label>
                            <input type="number" step="0.1" min="0.1" max="200" class="form-control @error('weight_kg') is-invalid @enderror" id="weight_kg" name="weight_kg" value="{{ old('weight_kg', 1.0) }}" required>
                            @error('weight_kg')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="package_notes" class="form-label fw-semibold small">Special Delivery Notes</label>
                            <textarea class="form-control @error('package_notes') is-invalid @enderror" id="package_notes" name="package_notes" rows="2" placeholder="e.g. Fragile package, call recipient before arriving">{{ old('package_notes') }}</textarea>
                            @error('package_notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="insurance_opted" name="insurance_opted" value="1" {{ old('insurance_opted') ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold small" for="insurance_opted">
                                    Include Transit Insurance Coverage (Up to 10,000 ETB)
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Captain, Pricing & Status -->
                    <h6 class="fw-bold text-dark mb-3 pt-3 border-top"><i class="fa-solid fa-receipt text-danger me-2"></i>Captain, Fare & Status</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="driver_id" class="form-label fw-semibold small">Assign Captain / Courier</label>
                            <select class="form-select @error('driver_id') is-invalid @enderror" id="driver_id" name="driver_id">
                                <option value="">-- Awaiting Captain / Auto-Dispatch --</option>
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

                        <div class="col-md-6">
                            <label for="price_quote" class="form-label fw-semibold small">Delivery Fare Quote (ETB) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" step="0.5" min="1" class="form-control @error('price_quote') is-invalid @enderror" id="price_quote" name="price_quote" value="{{ old('price_quote', 50.0) }}" required>
                                <span class="input-group-text">ETB</span>
                            </div>
                            @error('price_quote')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="payment_mode" class="form-label fw-semibold small">Payment Mode <span class="text-danger">*</span></label>
                            <select class="form-select @error('payment_mode') is-invalid @enderror" id="payment_mode" name="payment_mode" required>
                                <option value="Cash" {{ old('payment_mode') === 'Cash' ? 'selected' : '' }}>Cash on Pickup/Delivery</option>
                                <option value="Telebirr" {{ old('payment_mode') === 'Telebirr' ? 'selected' : '' }}>Telebirr</option>
                                <option value="CBE Birr" {{ old('payment_mode') === 'CBE Birr' ? 'selected' : '' }}>CBE Birr</option>
                                <option value="Wallet" {{ old('payment_mode') === 'Wallet' ? 'selected' : '' }}>User Wallet</option>
                            </select>
                            @error('payment_mode')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="payment_status" class="form-label fw-semibold small">Payment Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('payment_status') is-invalid @enderror" id="payment_status" name="payment_status" required>
                                <option value="pending" {{ old('payment_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ old('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                            </select>
                            @error('payment_status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="status" class="form-label fw-semibold small">Initial Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="order_created" {{ old('status') === 'order_created' ? 'selected' : '' }}>Order Created</option>
                                <option value="in_transit" {{ old('status') === 'in_transit' ? 'selected' : '' }}>In Transit</option>
                                <option value="delivered" {{ old('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <a href="{{ route('parcels.index') }}" class="btn btn-light border">Cancel</a>
                        <button type="submit" class="btn btn-rapido">
                            <i class="fa-solid fa-paper-plane me-1"></i> Dispatch Consignment
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Help Info Sidebar -->
        <div class="col-lg-4">
            <div class="card-custom p-4 mb-4">
                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-shield-halved text-primary me-2"></i>Automated Dual-OTP Security</h6>
                <p class="small text-muted mb-2">
                    Upon dispatch, Etiop Rapido system automatically generates two independent 4-digit security OTPs:
                </p>
                <ul class="small text-muted ps-3 mb-0">
                    <li><strong>Pickup OTP:</strong> Sent to sender. Verified by captain upon receiving the package.</li>
                    <li><strong>Delivery OTP:</strong> Sent to recipient. Verified before safe doorstep handover.</li>
                </ul>
            </div>

            <div class="card-custom p-4">
                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-coins text-warning me-2"></i>Vehicle Pricing Rules</h6>
                <div class="small">
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">Bike (Up to 15 kg)</span>
                        <strong>35 ETB base + 8 ETB/km</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">Scooter (Up to 15 kg)</span>
                        <strong>40 ETB base + 9 ETB/km</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">Auto Cargo (Up to 100 kg)</span>
                        <strong>120 ETB base + 16 ETB/km</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
