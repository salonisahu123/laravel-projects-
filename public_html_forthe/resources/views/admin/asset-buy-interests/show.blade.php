@extends('admin.layouts.app')

@section('title', 'View Looking To Buy Request')

@push('css')
<link rel="stylesheet" href="{{ asset('admin/assets/css/asset-buy-interests.css') }}?v={{ time() }}">
@endpush

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'View Looking To Buy Request',
    'breadcrumb' => [
        [
            'name' => 'Dashboard',
            'url' => route('dashboard')
        ],
        [
            'name' => 'Looking To Buy',
            'url' => route('asset-buy-interests.index')
        ],
        [
            'name' => 'View Request'
        ]
    ]
])

<div class="content-wrapper">

    <!-- Top Action Bar -->
    <div class="d-flex align-items-center justify-content-between mb-3">
        <a href="{{ route('asset-buy-interests.index') }}" class="btn btn-sm btn-secondary" style="border-radius:8px;">
            <i class="fas fa-arrow-left me-1"></i> Back to Listing
        </a>

        <form action="{{ route('asset-buy-interests.destroy', $assetBuyInterest->id) }}" method="POST" id="deleteShowForm">
            @csrf
            @method('DELETE')
            <button type="button" class="btn btn-sm btn-danger" id="btnDeleteShowRequest" style="border-radius:8px;">
                <i class="fas fa-trash me-1"></i> Delete Request
            </button>
        </form>
    </div>

    <!-- Main View Card -->
    <div class="card buy-interest-view-card shadow-sm">
        <div class="card-header">
            <div>
                <h4><i class="fas fa-shopping-bag me-2" style="color:#173f38;"></i> {{ $assetBuyInterest->name }}</h4>
                <p>Submitted on {{ $assetBuyInterest->created_at ? $assetBuyInterest->created_at->format('d M Y, h:i A') : 'N/A' }}</p>
            </div>
            <div>
                <span class="status-badge-custom">Looking To Buy</span>
            </div>
        </div>

        <div class="card-body">

            <!-- STEP 1: WHAT YOU NEED -->
            <div class="view-section-card">
                <div class="view-section-heading">
                    <h5><i class="fas fa-list me-2" style="color:#173f38;"></i> Step 1: What You Need</h5>
                    <p>Category families and item preferences.</p>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <span class="detail-item-label">Category Families Needed</span>
                        <div class="detail-item-value">
                            @if(count($categoryFamilyNames) > 0)
                                @foreach($categoryFamilyNames as $catName)
                                    <span class="pill-tag-badge">{{ $catName }}</span>
                                @endforeach
                            @else
                                Any
                            @endif
                        </div>
                    </div>

                    <div class="col-md-3">
                        <span class="detail-item-label">Specific Item</span>
                        <div class="detail-item-value">{{ $assetBuyInterest->specific_item ?: 'N/A' }}</div>
                    </div>

                    <div class="col-md-3">
                        <span class="detail-item-label">Preferred Condition</span>
                        <div class="detail-item-value">
                            @if(count($conditionNames) > 0)
                                @foreach($conditionNames as $cName)
                                    <span class="badge bg-light text-dark border me-1">{{ $cName }}</span>
                                @endforeach
                            @else
                                Any
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- STEP 2: YOUR PROJECT -->
            <div class="view-section-card">
                <div class="view-section-heading">
                    <h5><i class="fas fa-building me-2" style="color:#173f38;"></i> Step 2: Your Project</h5>
                    <p>Project specifications and geographical location.</p>
                </div>

                <div class="row g-3">
                    <div class="col-md-3">
                        <span class="detail-item-label">Project Type</span>
                        <div class="detail-item-value">{{ $projectType ?: 'N/A' }}</div>
                    </div>

                    <div class="col-md-3">
                        <span class="detail-item-label">Size (Keys)</span>
                        <div class="detail-item-value">{{ $keysRange ?: 'N/A' }}</div>
                    </div>

                    <div class="col-md-3">
                        <span class="detail-item-label">State</span>
                        <div class="detail-item-value">{{ $assetBuyInterest->state?->name ?? 'N/A' }}</div>
                    </div>

                    <div class="col-md-3">
                        <span class="detail-item-label">District &amp; City</span>
                        <div class="detail-item-value">
                            {{ $assetBuyInterest->district?->name ?? 'N/A' }}
                            @if($assetBuyInterest->city)
                                ({{ $assetBuyInterest->city }})
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- STEP 3: BUDGET & PREFERENCES -->
            <div class="view-section-card">
                <div class="view-section-heading">
                    <h5><i class="fas fa-coins me-2" style="color:#173f38;"></i> Step 3: Budget &amp; Readiness Preferences</h5>
                    <p>Investment budget range, timeline, transport and match alert settings.</p>
                </div>

                <div class="row g-3">
                    <div class="col-md-3">
                        <span class="detail-item-label">Budget Range</span>
                        <div class="detail-item-value">{{ $budgetRange ?: 'N/A' }}</div>
                    </div>

                    <div class="col-md-3">
                        <span class="detail-item-label">Timeline</span>
                        <div class="detail-item-value">{{ $timeline ?: 'N/A' }}</div>
                    </div>

                    <div class="col-md-3">
                        <span class="detail-item-label">Transport Needed?</span>
                        <div class="detail-item-value">
                            <span class="badge bg-light text-dark border px-2 py-1">{{ $assetBuyInterest->transport ?: 'No' }}</span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <span class="detail-item-label">Email Match Alerts</span>
                        <div class="detail-item-value">
                            <span class="badge bg-light text-dark border px-2 py-1">{{ $assetBuyInterest->alert ?: 'No' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STEP 4: CONTACT INFORMATION -->
            <div class="view-section-card">
                <div class="view-section-heading">
                    <h5><i class="fas fa-id-card me-2" style="color:#173f38;"></i> Contact Details</h5>
                    <p>Registrant name, phone number and email address.</p>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <span class="detail-item-label">Contact Name</span>
                        <div class="detail-item-value">{{ $assetBuyInterest->name }}</div>
                    </div>

                    <div class="col-md-4">
                        <span class="detail-item-label">Mobile / WhatsApp</span>
                        <div class="detail-item-value">
                            <a href="tel:{{ $assetBuyInterest->mobile }}" class="text-decoration-none" style="color:#173f38;">
                                <i class="fas fa-phone me-1"></i> {{ $assetBuyInterest->mobile }}
                            </a>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <span class="detail-item-label">Email Address</span>
                        <div class="detail-item-value">
                            <a href="mailto:{{ $assetBuyInterest->email }}" class="text-decoration-none" style="color:#173f38;">
                                <i class="fas fa-envelope me-1"></i> {{ $assetBuyInterest->email }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $(document).on('click', '#btnDeleteShowRequest', function (e) {
        e.preventDefault();
        var form = $('#deleteShowForm');

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Are you sure?',
                text: 'You will not be able to recover this Looking to Buy request!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#123d30',
                cancelButtonColor: '#dc3545',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        } else {
            if (confirm('Are you sure you want to delete this Looking to Buy request?')) {
                form.submit();
            }
        }
    });
});
</script>
@endpush
