@extends('admin.layouts.app')

@section('title', 'View Property Interest Lead')

@push('css')
<style>
    .property-interest-view-card {
        border: 1px solid #e7dfd2;
        border-radius: 15px;
        overflow: hidden;
        background: #ffffff;
    }

    .property-interest-view-card > .card-header {
        padding: 20px 25px;
        border-bottom: 1px solid #e9e2d7;
        background: #fffdf9;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .property-interest-view-card > .card-header h4 {
        margin: 0 0 4px;
        color: #173f38;
        font-size: 20px;
        font-weight: 700;
    }

    .property-interest-view-card > .card-header p {
        margin: 0;
        color: #777168;
        font-size: 13px;
    }

    .property-interest-view-card > .card-body {
        padding: 25px;
    }

    .view-section-card {
        padding: 22px 25px;
        margin-bottom: 24px;
        border: 1px solid #e6dfd4;
        border-radius: 14px;
        background: #fffefa;
    }

    .view-section-card:last-child {
        margin-bottom: 0;
    }

    .view-section-heading {
        padding-bottom: 12px;
        margin-bottom: 20px;
        border-bottom: 1px solid #ebe4da;
    }

    .view-section-heading h5 {
        margin: 0 0 4px;
        color: #173f38;
        font-size: 17px;
        font-weight: 700;
    }

    .view-section-heading p {
        margin: 0;
        color: #7a746b;
        font-size: 13px;
    }

    .detail-item-label {
        display: block;
        margin-bottom: 6px;
        color: #817b72;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .detail-item-value {
        color: #173f38;
        font-size: 14.5px;
        font-weight: 600;
        line-height: 1.5;
        word-break: break-word;
    }

    .pill-tag-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 14px;
        background: #1d5740;
        color: #ffffff;
        font-size: 12px;
        font-weight: 500;
        margin: 2px 4px 2px 0;
    }

    .status-badge-custom {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 16px;
        background: #edf4ef;
        color: #174a40;
        font-size: 12px;
        font-weight: 700;
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">

    <!-- Top Action Bar -->
    <div class="d-flex align-items-center justify-content-between mb-3">
        <a href="{{ route('property-interests.index') }}" class="btn btn-sm btn-secondary" style="border-radius:8px;">
            <i class="fas fa-arrow-left me-1"></i> Back to Listing
        </a>

        <form action="{{ route('property-interests.destroy', $propertyInterest->id) }}" method="POST" id="deleteShowForm" class="d-inline delete-form">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger" style="border-radius:8px;">
                <i class="fas fa-trash me-1"></i> Delete Lead
            </button>
        </form>
    </div>

    <!-- Main View Card -->
    <div class="card property-interest-view-card shadow-sm">
        <div class="card-header">
            <div>
                <h4><i class="fas fa-user-circle me-2" style="color:#173f38;"></i> {{ $propertyInterest->name }}</h4>
                <p>Submitted on {{ $propertyInterest->created_at ? $propertyInterest->created_at->format('d M Y, h:i A') : 'N/A' }}</p>
            </div>
            <div>
                <span class="status-badge-custom">Role: {{ $propertyInterest->role_type_name }}</span>
            </div>
        </div>

        <div class="card-body">

            <!-- SECTION 1: WHO YOU ARE -->
            <div class="view-section-card">
                <div class="view-section-heading">
                    <h5><i class="fas fa-id-card me-2" style="color:#173f38;"></i> Step 1: Personal &amp; Contact Details</h5>
                    <p>Basic contact information submitted by the user.</p>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <span class="detail-item-label">Full Name</span>
                        <div class="detail-item-value">{{ $propertyInterest->name }}</div>
                    </div>

                    <div class="col-md-4">
                        <span class="detail-item-label">Company Name</span>
                        <div class="detail-item-value">{{ $propertyInterest->company_name ?: 'N/A' }}</div>
                    </div>

                    <div class="col-md-4">
                        <span class="detail-item-label">Role / Type</span>
                        <div class="detail-item-value"><span class="badge bg-success">{{ $propertyInterest->role_type_name }}</span></div>
                    </div>

                    <div class="col-md-4">
                        <span class="detail-item-label">Mobile Number</span>
                        <div class="detail-item-value"><a href="tel:{{ $propertyInterest->mobile }}" class="text-decoration-none" style="color:#173f38;"><i class="fas fa-phone me-1"></i> {{ $propertyInterest->mobile }}</a></div>
                    </div>

                    <div class="col-md-4">
                        <span class="detail-item-label">Email Address</span>
                        <div class="detail-item-value"><a href="mailto:{{ $propertyInterest->email }}" class="text-decoration-none" style="color:#173f38;"><i class="fas fa-envelope me-1"></i> {{ $propertyInterest->email }}</a></div>
                    </div>
                </div>
            </div>


            <!-- SECTION 2: WHAT YOU'RE LOOKING FOR -->
            <div class="view-section-card">
                <div class="view-section-heading">
                    <h5><i class="fas fa-sliders-h me-2" style="color:#173f38;"></i> Step 2: Property &amp; Deal Preferences</h5>
                    <p>Requirements and location preferences.</p>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <span class="detail-item-label">Looking For</span>
                        <div class="detail-item-value">
                            @foreach(explode(',', $propertyInterest->looking_for_titles) as $tag)
                                <span class="pill-tag-badge">{{ trim($tag) }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-md-6">
                        <span class="detail-item-label">Opportunity Cluster</span>
                        <div class="detail-item-value">
                            @foreach(explode(',', $propertyInterest->opportunity_cluster_titles) as $tag)
                                <span class="pill-tag-badge">{{ trim($tag) }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-md-4">
                        <span class="detail-item-label">Preferred State</span>
                        <div class="detail-item-value">{{ $propertyInterest->preferredState ? $propertyInterest->preferredState->name : 'N/A' }}</div>
                    </div>

                    <div class="col-md-4">
                        <span class="detail-item-label">Preferred District</span>
                        <div class="detail-item-value">{{ $propertyInterest->preferredDistrict ? $propertyInterest->preferredDistrict->name : 'N/A' }}</div>
                    </div>

                    <div class="col-md-4">
                        <span class="detail-item-label">City</span>
                        <div class="detail-item-value">{{ $propertyInterest->city ?: 'N/A' }}</div>
                    </div>

                    <div class="col-md-4">
                        <span class="detail-item-label">Hotel Type</span>
                        <div class="detail-item-value">
                            @if($propertyInterest->hotel_type)
                                @foreach(explode(',', $propertyInterest->hotel_type_titles) as $tag)
                                    <span class="badge bg-light text-dark border me-1">{{ trim($tag) }}</span>
                                @endforeach
                            @else
                                N/A
                            @endif
                        </div>
                    </div>

                    <div class="col-md-4">
                        <span class="detail-item-label">Keys Range</span>
                        <div class="detail-item-value">
                            @if($propertyInterest->keys_range)
                                @foreach(explode(',', $propertyInterest->keys_range_titles) as $tag)
                                    <span class="badge bg-light text-dark border me-1">{{ trim($tag) }}</span>
                                @endforeach
                            @else
                                N/A
                            @endif
                        </div>
                    </div>

                    <div class="col-md-4">
                        <span class="detail-item-label">Budget Range</span>
                        <div class="detail-item-value">
                            @if($propertyInterest->budget_range)
                                @foreach(explode(',', $propertyInterest->budget_range_titles) as $tag)
                                    <span class="badge bg-light text-dark border me-1">{{ trim($tag) }}</span>
                                @endforeach
                            @else
                                N/A
                            @endif
                        </div>
                    </div>
                </div>
            </div>


            <!-- SECTION 3: READINESS -->
            <div class="view-section-card">
                <div class="view-section-heading">
                    <h5><i class="fas fa-check-double me-2" style="color:#173f38;"></i> Step 3: Readiness &amp; Additional Information</h5>
                    <p>Timeline, funding readiness, and evaluation notes.</p>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <span class="detail-item-label">Hospitality Experience</span>
                        <div class="detail-item-value">{{ $propertyInterest->hospitality_experience_title }}</div>
                    </div>

                    <div class="col-md-4">
                        <span class="detail-item-label">Hotels Owned / Operated</span>
                        <div class="detail-item-value">{{ $propertyInterest->hotels_owned ?: 'N/A' }}</div>
                    </div>

                    <div class="col-md-4">
                        <span class="detail-item-label">Timeline</span>
                        <div class="detail-item-value">{{ $propertyInterest->timeline_title }}</div>
                    </div>

                    <div class="col-md-4">
                        <span class="detail-item-label">Funding Status</span>
                        <div class="detail-item-value">{{ $propertyInterest->funding_status_title }}</div>
                    </div>

                    <div class="col-md-4">
                        <span class="detail-item-label">NDA Willingness</span>
                        <div class="detail-item-value">{{ $propertyInterest->nda_willingness ?: 'N/A' }}</div>
                    </div>

                    <div class="col-md-4">
                        <span class="detail-item-label">Advisor Support Needed?</span>
                        <div class="detail-item-value">{{ $propertyInterest->advisor_support ?: 'N/A' }}</div>
                    </div>

                    <div class="col-md-6">
                        <span class="detail-item-label">Seriousness Level</span>
                        <div class="detail-item-value"><span class="badge bg-primary">{{ $propertyInterest->seriousness_level_title }}</span></div>
                    </div>

                    <div class="col-12 mt-3">
                        <span class="detail-item-label">Notes &amp; Specific Requirements</span>
                        <div class="p-3 bg-light rounded border detail-item-value" style="font-weight:400; font-size:14px;">
                            {{ $propertyInterest->notes ?: 'No additional notes provided.' }}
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
$(document).ready(function() {
});
</script>
@endpush