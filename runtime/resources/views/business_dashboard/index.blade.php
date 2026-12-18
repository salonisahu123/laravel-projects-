@extends('layouts.business_master')

@section('title', 'My Businesses')

@section('css')
<style>
    .page-title {
        font-size: 20px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 4px;
    }
    
    .page-subtitle {
        font-size: 14px;
        color: #6b7280;
        margin-bottom: 24px;
    }
    
    .business-card {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        padding: 24px;
        margin-bottom: 20px;
        border: 1px solid #f3f4f6;
    }
    
    .b-title {
        font-size: 16px;
        font-weight: 700;
        text-transform: uppercase;
        color: #111827;
        margin-bottom: 16px;
    }
    
    .b-link {
        font-size: 13px;
        color: #6b7280;
        text-decoration: none;
    }
    
    .b-link i {
        color: #3b82f6;
        margin-right: 4px;
    }
    
    .info-label {
        font-size: 12px;
        color: #6b7280;
        margin-bottom: 4px;
    }
    
    .info-value {
        font-size: 14px;
        font-weight: 600;
        color: #111827;
    }
    
    .btn-open {
        background: #3b82f6;
        color: #fff;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        margin-top: 16px;
    }
    
    .btn-open:hover {
        background: #2563eb;
        color: #fff;
    }

    .btn-action {
        background: #f3f4f6;
        color: #374151;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        margin-top: 16px;
        margin-left: 8px;
    }
    
    .btn-action:hover {
        background: #e5e7eb;
        color: #111827;
    }

    .btn-action.delete {
        color: #ef4444;
    }
    
    .btn-action.delete:hover {
        background: #fee2e2;
        color: #dc2626;
    }

    .qr-btn {
        background: #e0f2fe;
        color: #0284c7 !important;
    }
    
    .qr-btn:hover {
        background: #bae6fd;
        color: #0369a1 !important;
    }
    
    @media print {
        body * {
            visibility: hidden;
        }
        .modal-content * {
            visibility: visible;
        }
        .modal-content {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            border: none !important;
            box-shadow: none !important;
        }
        .modal-header, .modal-footer, .text-muted {
            display: none !important;
        }
    }
</style>
@endsection

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h1 class="page-title d-flex align-items-center gap-2 mb-1">
            <i class="ri-building-4-line text-primary"></i> My Businesses
            <span class="badge bg-primary fs-14 px-3 py-1 rounded-pill">{{ $businesses->count() }} Total</span>
        </h1>
        <p class="page-subtitle mb-0">View, search, and manage all your <strong>{{ $businesses->count() }}</strong> business units across Somya Group.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('business.add') }}" class="btn btn-primary d-flex align-items-center gap-1">
            <i class="ri-add-line"></i> Add New Business
        </a>
    </div>
</div>

{{-- KPI Summary Bar --}}
@php
    $totalShowrooms = $businesses->filter(function($b) { return stripos($b->business_name, 'SHOWROOM') !== false; })->count();
    $totalWorkshops = $businesses->filter(function($b) { return stripos($b->business_name, 'WORKSHOP') !== false; })->count();
    $uniqueLocations = $businesses->pluck('city')->unique()->count();
@endphp

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm p-3 rounded-3" style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fs-12 fw-semibold text-uppercase">Total Businesses</div>
                    <div class="fs-24 fw-bold text-primary">{{ $businesses->count() }}</div>
                </div>
                <div class="rounded-circle bg-white p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 44px; height: 44px;">
                    <i class="ri-building-line fs-22 text-primary"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm p-3 rounded-3" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fs-12 fw-semibold text-uppercase">Showrooms</div>
                    <div class="fs-24 fw-bold text-success">{{ $totalShowrooms }}</div>
                </div>
                <div class="rounded-circle bg-white p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 44px; height: 44px;">
                    <i class="ri-store-2-line fs-22 text-success"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm p-3 rounded-3" style="background: linear-gradient(135deg, #fefce8 0%, #fef9c3 100%);">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fs-12 fw-semibold text-uppercase">Workshops</div>
                    <div class="fs-24 fw-bold text-warning">{{ $totalWorkshops }}</div>
                </div>
                <div class="rounded-circle bg-white p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 44px; height: 44px;">
                    <i class="ri-tools-line fs-22 text-warning"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm p-3 rounded-3" style="background: linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%);">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fs-12 fw-semibold text-uppercase">Locations / Cities</div>
                    <div class="fs-24 fw-bold" style="color: #7c3aed;">{{ $uniqueLocations }}</div>
                </div>
                <div class="rounded-circle bg-white p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 44px; height: 44px;">
                    <i class="ri-map-pin-line fs-22" style="color: #7c3aed;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Search Filter Input --}}
<div class="mb-4">
    <div class="position-relative">
        <input type="text" id="businessFilterInput" class="form-control form-control-lg ps-5 shadow-sm" placeholder="Quick Search across all {{ $businesses->count() }} businesses by name, branch, city...">
        <i class="ri-search-line position-absolute top-50 start-0 translate-middle-y ms-3 fs-18 text-muted"></i>
    </div>
</div>

@if($businesses->count())
    @foreach($businesses as $business)
    <div class="business-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center gap-2">
                <h2 class="b-title m-0">{{ $business->business_name }}</h2>
                @if($business->id == (Auth::user()->active_business_id ?? session('active_business_id')))
                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fs-12"><i class="ri-checkbox-circle-fill me-1"></i> Active</span>
                @endif
            </div>
            <a href="#" class="b-link"><i class="ri-links-line"></i> https://{{ strtolower(preg_replace('/[^a-zA-Z0-9]+/', '', $business->business_name)) }}.somya.acttconnect.com</a>
        </div>
        
        <div class="row mb-3">
            <div class="col-md-4">
                <div class="d-flex align-items-center">
                    <div style="width: 40px; height: 40px; background: #f3f4f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                        <i class="ri-bubble-chart-fill text-danger fs-20"></i>
                    </div>
                    <div>
                        <div class="info-label">Product</div>
                        <div class="info-value">SOMYA HRMS</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-label">Status</div>
                <div class="info-value text-success">{{ ucfirst($business->status) }}</div>
            </div>
            <div class="col-md-4">
                <div class="info-label">Location</div>
                <div class="info-value">{{ $business->city ?? 'N/A' }}, {{ $business->state ?? 'N/A' }}</div>
            </div>
        </div>
        
        <div>
            @if($business->id == (Auth::user()->active_business_id ?? session('active_business_id')))
            <a href="{{ route('root') }}" class="btn-open" style="background: #16a34a;"><i class="ri-dashboard-line align-middle me-1"></i> Go to Dashboard</a>
            @else
            <a href="{{ route('business.show', $business->id) }}" class="btn-open"><i class="ri-arrow-left-right-line align-middle me-1"></i> Switch & Open</a>
            @endif
            <a href="javascript:void(0)" class="btn-action qr-btn text-primary" data-bs-toggle="modal" data-bs-target="#qrModal{{ $business->id }}"><i class="ri-qr-code-line align-middle me-1"></i> View QR</a>
            <a href="{{ route('business.edit', $business->id) }}" class="btn-action"><i class="ri-pencil-line align-middle me-1"></i> Edit</a>
            <a href="javascript:void(0)" class="btn-action delete delete-business" data-url="{{ route('business.delete', $business->id) }}"><i class="ri-delete-bin-line align-middle me-1"></i> Delete</a>
        </div>
    </div>

    <!-- QR Code Modal -->
    <div class="modal fade" id="qrModal{{ $business->id }}" tabindex="-1" aria-labelledby="qrModalLabel{{ $business->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title text-white" id="qrModalLabel{{ $business->id }}"><i class="ri-building-4-line me-1"></i> {{ $business->business_name }} - Office QR Code</h5>
                    <button type               = "button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center p-4">
                    <p class="text-muted mb-4">Print this QR Code and paste it at the office. Employees can scan this from their mobile app to mark their attendance.</p>
                    
                    @php
                        $qrData = json_encode(['business_code' => $business->business_code]);
                    @endphp
                    
                    <div class="p-3 bg-light rounded d-inline-block border mb-3">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data={{ urlencode($qrData) }}&margin=2" alt="Company QR Code" class="img-fluid" style="width: 250px; height: 250px;">
                    </div>
                    
                    <h4 class="mt-2 text-dark font-weight-bold">{{ $business->business_code }}</h4>
                </div>
                <div class="modal-footer justify-content-center border-top-0">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary px-4" onclick="window.print()"><i class="ri-printer-line me-1"></i> Print</button>
                </div>
            </div>
        </div>
    </div>
    @endforeach
@else
    <div class="business-card text-center py-5">
        <h5 class="mb-3">No Business Found</h5>
        <p class="text-muted mb-4">Click "Add New Business" from the sidebar to create your first business.</p>
        <a href="{{ route('business.add') }}" class="btn-open">Add Business</a>
    </div>
@endif

@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function(){
    $('#businessFilterInput').on('keyup', function() {
        let value = $(this).val().toLowerCase();
        $('.business-card').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });

    $('.delete-business').click(function(){
        let deleteUrl = $(this).data('url');
        Swal.fire({
            title: 'Delete Business?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = deleteUrl;
            }
        });
    });
});
</script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Success',
    text: '{{ session("success") }}',
    timer: 2500,
    showConfirmButton: false
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Error',
    text: '{{ session("error") }}'
});
</script>
@endif
@endsection
