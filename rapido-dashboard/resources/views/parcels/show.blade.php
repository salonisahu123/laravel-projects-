@extends('layouts.app')

@section('title', 'Parcel ' . $parcel->consignment_code)
@section('page-title', 'Consignment Details: ' . $parcel->consignment_code)

@section('content')
<style>
    /* Modern Stepper Styles */
    .stepper-container {
        display: flex;
        justify-content: space-between;
        position: relative;
        padding: 1.5rem 0 1rem;
    }
    .stepper-container::before {
        content: '';
        position: absolute;
        top: calc(1.5rem + 20px);
        left: 5%;
        right: 5%;
        height: 4px;
        background: #e2e8f0;
        z-index: 1;
    }
    .stepper-progress {
        position: absolute;
        top: calc(1.5rem + 20px);
        left: 5%;
        height: 4px;
        background: var(--rapido-red);
        z-index: 2;
        transition: width 0.4s ease;
    }
    .stepper-item {
        position: relative;
        z-index: 3;
        flex: 1;
        text-align: center;
    }
    .stepper-circle {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #ffffff;
        border: 3px solid #cbd5e1;
        color: #94a3b8;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        font-size: 1rem;
        font-weight: 700;
        transition: all 0.3s ease;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }
    .stepper-item.completed .stepper-circle {
        background: #16a34a;
        border-color: #16a34a;
        color: #ffffff;
    }
    .stepper-item.active .stepper-circle {
        background: var(--rapido-red);
        border-color: var(--rapido-red);
        color: #ffffff;
        box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.2);
    }
    .stepper-item.cancelled .stepper-circle {
        background: #dc2626;
        border-color: #dc2626;
        color: #ffffff;
    }
    .stepper-title {
        font-size: 0.9rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 2px;
    }
    .stepper-sub {
        font-size: 0.74rem;
        color: #64748b;
    }
    .otp-card {
        background: linear-gradient(145deg, #f8fafc, #ffffff);
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1.25rem 1rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .otp-card.pickup {
        border-top: 4px solid #0284c7;
    }
    .otp-card.delivery {
        border-top: 4px solid #16a34a;
    }
    .otp-digits {
        font-size: 2rem;
        font-weight: 800;
        letter-spacing: 4px;
        margin: 6px 0;
        font-family: monospace;
    }
</style>

<div class="container-fluid px-0">
    <!-- Top Action & Breadcrumb Bar -->
    <div class="mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <a href="{{ route('parcels.index') }}" class="text-decoration-none text-muted small d-inline-flex align-items-center gap-2 mb-2 fw-semibold">
                <x-icon name="arrow-left" size="14" /> Back to Parcel Deliveries
            </a>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h4 class="fw-bold mb-0">Consignment #{{ $parcel->consignment_code }}</h4>
                @if($parcel->status === 'delivered')
                    <span class="badge-active px-3 py-1 fs-6"><span class="badge-dot"></span> Delivered</span>
                @elseif($parcel->status === 'in_transit')
                    <span class="badge bg-primary text-white px-3 py-1 fs-6"><i class="fa-solid fa-truck-fast me-1"></i>In Transit</span>
                @elseif($parcel->status === 'order_created')
                    <span class="badge bg-warning text-dark px-3 py-1 fs-6"><i class="fa-regular fa-clock me-1"></i>Order Created</span>
                @else
                    <span class="badge-inactive px-3 py-1 fs-6"><span class="badge-dot"></span> Cancelled</span>
                @endif
            </div>
            <p class="text-muted small mb-0 mt-1">Booked on {{ $parcel->created_at ? $parcel->created_at->format('M d, Y \a\t h:i A') : '—' }}</p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-rapido shadow-sm" data-bs-toggle="modal" data-bs-target="#updateStatusModal">
                <x-icon name="edit" size="15" /> Update Status
            </button>
            <form action="{{ route('parcels.destroy', $parcel) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this parcel consignment record?');" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger shadow-sm" title="Delete Consignment">
                    <x-icon name="trash" size="15" />
                </button>
            </form>
        </div>
    </div>

    <!-- Stepper Progress Tracker -->
    @php
        $statusKey = $parcel->status;
        $isCancelled = $statusKey === 'cancelled';
        
        $steps = [
            1 => [
                'title' => 'Order Created',
                'sub' => $parcel->created_at ? $parcel->created_at->format('h:i A') : 'Confirmed',
                'icon' => 'fa-clipboard-check',
                'completed' => true,
                'active' => $statusKey === 'order_created',
            ],
            2 => [
                'title' => 'Captain Assigned',
                'sub' => $parcel->driver ? $parcel->driver->name : 'Pending Dispatch',
                'icon' => 'fa-user-check',
                'completed' => (bool)$parcel->driver_id,
                'active' => $statusKey === 'order_created' && $parcel->driver_id,
            ],
            3 => [
                'title' => 'In Transit',
                'sub' => $parcel->picked_up_at ? $parcel->picked_up_at->format('h:i A') : 'Out for Pickup',
                'icon' => 'fa-truck-fast',
                'completed' => in_array($statusKey, ['in_transit', 'delivered']),
                'active' => $statusKey === 'in_transit',
            ],
            4 => [
                'title' => $isCancelled ? 'Cancelled' : 'Delivered',
                'sub' => $isCancelled 
                    ? ($parcel->cancelled_at ? $parcel->cancelled_at->format('h:i A') : 'Terminated')
                    : ($parcel->delivered_at ? $parcel->delivered_at->format('h:i A') : 'Doorstep Handover'),
                'icon' => $isCancelled ? 'fa-xmark' : 'fa-flag-checkered',
                'completed' => $statusKey === 'delivered',
                'active' => false,
            ],
        ];

        $progressWidth = match($statusKey) {
            'order_created' => $parcel->driver_id ? '33%' : '0%',
            'in_transit' => '66%',
            'delivered', 'cancelled' => '90%',
            default => '0%',
        };
    @endphp

    <div class="card-custom p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="fw-bold text-dark mb-0">
                <i class="fa-solid fa-timeline text-danger me-2"></i>Consignment Progress Tracker
            </h6>
            <span class="badge bg-light text-secondary border font-monospace px-2 py-1">
                Share Token: {{ substr($parcel->share_token ?? 'ETP-SECURE', 0, 10) }}...
            </span>
        </div>

        <div class="stepper-container">
            <div class="stepper-progress" style="width: {{ $progressWidth }}; {{ $statusKey === 'delivered' ? 'background: #16a34a;' : '' }}"></div>
            
            @foreach($steps as $num => $step)
                <div class="stepper-item {{ $isCancelled && $num === 4 ? 'cancelled' : ($step['active'] ? 'active' : ($step['completed'] ? 'completed' : '')) }}">
                    <div class="stepper-circle">
                        @if($step['completed'] && !$step['active'] && !$isCancelled)
                            <i class="fa-solid fa-check"></i>
                        @else
                            <i class="fa-solid {{ $step['icon'] }}"></i>
                        @endif
                    </div>
                    <div class="stepper-title">{{ $step['title'] }}</div>
                    <div class="stepper-sub">{{ $step['sub'] }}</div>
                </div>
            @endforeach
        </div>

        @if($isCancelled && $parcel->cancellation_reason)
            <div class="alert alert-danger mt-3 mb-0 small d-flex align-items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation fs-5"></i>
                <div>
                    <strong>Cancellation Reason:</strong> {{ $parcel->cancellation_reason }}
                </div>
            </div>
        @endif
    </div>

    <!-- 2 Column Details Layout -->
    <div class="row g-4">
        <!-- Left Column: Route, Parties, Package -->
        <div class="col-lg-8">
            <!-- Route & Addresses -->
            <div class="card-custom p-4 mb-4">
                <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-route text-danger me-2"></i>Pickup & Dropoff Route</h5>
                
                <div class="p-4 bg-light rounded-3 border mb-4">
                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="mt-1">
                            <i class="fa-solid fa-circle text-success fs-5"></i>
                        </div>
                        <div class="flex-grow-1">
                            <span class="text-muted small text-uppercase fw-semibold">Pickup Location</span>
                            <h5 class="fw-bold text-dark mb-1">{{ $parcel->pickup_address }}</h5>
                            @if($parcel->pickup_lat && $parcel->pickup_lng)
                                <span class="badge bg-white text-muted border font-monospace mt-1">
                                    <i class="fa-solid fa-location-crosshairs text-success me-1"></i>{{ $parcel->pickup_lat }}, {{ $parcel->pickup_lng }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="border-start border-2 border-dashed ms-2 my-1 ps-4 text-muted small py-2">
                        <span class="badge bg-danger-subtle text-danger fw-semibold px-2 py-1">
                            <i class="fa-solid fa-motorcycle me-1"></i>{{ $parcel->vehicle_type }} Direct Courier
                        </span>
                        <span class="text-muted ms-2">Door-to-door verified transit</span>
                    </div>

                    <div class="d-flex align-items-start gap-3 mt-4">
                        <div class="mt-1">
                            <i class="fa-solid fa-location-dot text-danger fs-5"></i>
                        </div>
                        <div class="flex-grow-1">
                            <span class="text-muted small text-uppercase fw-semibold">Dropoff Destination</span>
                            <h5 class="fw-bold text-dark mb-1">{{ $parcel->dropoff_address }}</h5>
                            @if($parcel->dropoff_lat && $parcel->dropoff_lng)
                                <span class="badge bg-white text-muted border font-monospace mt-1">
                                    <i class="fa-solid fa-location-crosshairs text-danger me-1"></i>{{ $parcel->dropoff_lat }}, {{ $parcel->dropoff_lng }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sender and Receiver Contact Grid -->
                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-users text-danger me-2"></i>Sender & Recipient Parties</h6>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3 bg-light rounded-3 border h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small text-uppercase fw-bold">Sender (Origin)</span>
                                <span class="badge bg-info-subtle text-info"><i class="fa-solid fa-paper-plane me-1"></i>Sender</span>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">{{ $parcel->sender_name }}</h6>
                            <a href="tel:{{ $parcel->sender_phone }}" class="text-decoration-none fw-semibold text-primary small">
                                <i class="fa-solid fa-phone me-1"></i>{{ $parcel->sender_phone }}
                            </a>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 bg-light rounded-3 border h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small text-uppercase fw-bold">Recipient (Destination)</span>
                                <span class="badge bg-success-subtle text-success"><i class="fa-solid fa-user-check me-1"></i>Recipient</span>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">{{ $parcel->receiver_name }}</h6>
                            <a href="tel:{{ $parcel->receiver_phone }}" class="text-decoration-none fw-semibold text-success small">
                                <i class="fa-solid fa-phone me-1"></i>{{ $parcel->receiver_phone }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Package Specifications -->
            <div class="card-custom p-4 mb-4">
                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-box text-danger me-2"></i>Package Specifications & Instructions</h6>
                <div class="row g-3 mb-3">
                    <div class="col-sm-3 col-6">
                        <div class="p-3 bg-light rounded-3 text-center border">
                            <span class="text-muted small d-block">Category</span>
                            <strong class="text-dark">{{ $parcel->package_category }}</strong>
                        </div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="p-3 bg-light rounded-3 text-center border">
                            <span class="text-muted small d-block">Weight</span>
                            <strong class="text-dark">{{ $parcel->weight_kg }} kg</strong>
                        </div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="p-3 bg-light rounded-3 text-center border">
                            <span class="text-muted small d-block">Transit Insurance</span>
                            @if($parcel->insurance_opted)
                                <span class="badge bg-success text-white py-1 px-2 mt-1">Opted (10k ETB)</span>
                            @else
                                <span class="badge bg-light text-muted border py-1 px-2 mt-1">Not Opted</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="p-3 bg-light rounded-3 text-center border">
                            <span class="text-muted small d-block">Vehicle Type</span>
                            <strong class="text-dark">{{ $parcel->vehicle_type }}</strong>
                        </div>
                    </div>
                </div>

                @if($parcel->package_notes)
                    <div class="p-3 bg-warning-subtle text-warning-emphasis rounded-3 border border-warning-subtle small">
                        <strong><i class="fa-solid fa-note-sticky me-1"></i>Package Notes:</strong> {{ $parcel->package_notes }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Column: Dual-OTP, Captain, Payment, Quick Update -->
        <div class="col-lg-4">
            <!-- Dual OTP Security Card -->
            <div class="card-custom p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-dark mb-0">
                        <i class="fa-solid fa-shield-halved text-danger me-2"></i>Dual-OTP Security
                    </h6>
                    <span class="badge bg-success-subtle text-success py-1 px-2">Verified</span>
                </div>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="otp-card pickup">
                            <span class="text-muted small fw-semibold text-uppercase d-block">Pickup OTP</span>
                            <div class="otp-digits text-primary">{{ $parcel->pickup_otp }}</div>
                            <small class="text-muted">Sender &rarr; Captain</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="otp-card delivery">
                            <span class="text-muted small fw-semibold text-uppercase d-block">Delivery OTP</span>
                            <div class="otp-digits text-success">{{ $parcel->delivery_otp }}</div>
                            <small class="text-muted">Recipient &rarr; Captain</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Assigned Captain Card -->
            <div class="card-custom p-4 mb-4">
                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-id-card text-danger me-2"></i>Assigned Captain</h6>
                @if($parcel->driver)
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-circle" style="width: 48px; height: 48px; font-size: 1.1rem; background: #fee2e2; color: #dc2626;">
                            {{ strtoupper(substr($parcel->driver->name, 0, 1)) }}
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0">{{ $parcel->driver->name }}</h6>
                            <div class="text-muted small"><i class="fa-solid fa-phone me-1 small"></i>{{ $parcel->driver->phone }}</div>
                            <div class="text-muted small">{{ $parcel->driver->vehicle_model }} ({{ $parcel->driver->vehicle_number }})</div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-3 text-muted">
                        <i class="fa-solid fa-user-slash fs-3 opacity-50 mb-2"></i>
                        <p class="small mb-2">No captain assigned yet.</p>
                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#updateStatusModal">
                            <i class="fa-solid fa-user-plus me-1"></i> Assign Captain
                        </button>
                    </div>
                @endif
            </div>

            <!-- Payment & Fare Breakdown -->
            <div class="card-custom p-4 mb-4">
                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-receipt text-danger me-2"></i>Payment & Financials</h6>
                <div class="d-flex justify-content-between py-2 border-bottom small">
                    <span class="text-muted">Consignment Quote</span>
                    <span class="fw-bold text-dark">{{ number_format($parcel->price_quote, 2) }} ETB</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom small">
                    <span class="text-muted">Payment Mode</span>
                    <span class="badge bg-light text-dark border">{{ $parcel->payment_mode }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom small">
                    <span class="text-muted">Settlement Status</span>
                    @if($parcel->payment_status === 'paid')
                        <span class="badge bg-success-subtle text-success py-1 px-2">PAID</span>
                    @else
                        <span class="badge bg-warning-subtle text-warning-emphasis py-1 px-2">PENDING</span>
                    @endif
                </div>
                <div class="d-flex justify-content-between pt-3 fs-5 fw-bold text-dark">
                    <span>Total Fare</span>
                    <span class="text-danger">{{ number_format($parcel->price_quote, 2) }} ETB</span>
                </div>
            </div>

            <!-- Quick Status Form (Inline Card) -->
            <div class="card-custom p-4">
                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-sliders text-danger me-2"></i>Update Status & Captain</h6>
                <form action="{{ route('parcels.update-status', $parcel) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Consignment Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="order_created" {{ $parcel->status === 'order_created' ? 'selected' : '' }}>Order Created</option>
                            <option value="in_transit" {{ $parcel->status === 'in_transit' ? 'selected' : '' }}>In Transit</option>
                            <option value="delivered" {{ $parcel->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ $parcel->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Assign Captain</label>
                        <select name="driver_id" class="form-select form-select-sm">
                            <option value="">-- No Captain Assigned --</option>
                            @foreach(\App\Models\Driver::where('status', 'active')->get() as $driver)
                                <option value="{{ $driver->id }}" {{ $parcel->driver_id == $driver->id ? 'selected' : '' }}>
                                    {{ $driver->name }} ({{ $driver->vehicle_type }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-rapido w-100 btn-sm">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Update Parcel Status -->
<div class="modal fade" id="updateStatusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('parcels.update-status', $parcel) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold">Update Consignment Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Consignment Status</label>
                        <select name="status" class="form-select" required>
                            <option value="order_created" {{ $parcel->status === 'order_created' ? 'selected' : '' }}>Order Created (Awaiting Captain)</option>
                            <option value="in_transit" {{ $parcel->status === 'in_transit' ? 'selected' : '' }}>In Transit (Package Picked Up)</option>
                            <option value="delivered" {{ $parcel->status === 'delivered' ? 'selected' : '' }}>Delivered (Recipient Received)</option>
                            <option value="cancelled" {{ $parcel->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Assign Captain / Courier</label>
                        <select name="driver_id" class="form-select">
                            <option value="">-- No Captain Assigned --</option>
                            @foreach(\App\Models\Driver::where('status', 'active')->get() as $driver)
                                <option value="{{ $driver->id }}" {{ $parcel->driver_id == $driver->id ? 'selected' : '' }}>
                                    {{ $driver->name }} ({{ $driver->vehicle_type }} • {{ $driver->vehicle_number }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-semibold small">Cancellation Reason (if cancelling)</label>
                        <input type="text" name="cancellation_reason" class="form-control" placeholder="E.g. Recipient address not reachable" value="{{ $parcel->cancellation_reason }}">
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-rapido">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
