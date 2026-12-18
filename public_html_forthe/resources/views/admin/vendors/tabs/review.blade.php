@php
    $review = $vendor->vendorReview;
@endphp

<div class="ib-tab-section">

    <div class="ib-tab-section-header mb-4">
        <div>
            <span class="ib-card-kicker">Step 3</span>
            <h5 class="mb-1">Review & Approval</h5>
            <p class="text-muted mb-0">
                Verify checklist status and update admin review decision.
            </p>
        </div>

        @php
            $reviewStatus = $review?->review_status ?? 'draft';

            $reviewClass = match ($reviewStatus) {
                'approved' => 'bg-success',
                'rejected' => 'bg-danger',
                'under_review' => 'bg-info',
                'submitted' => 'bg-primary',
                default => 'bg-secondary',
            };
        @endphp

        <span class="badge {{ $reviewClass }} px-3 py-2">
            {{ ucwords(str_replace('_', ' ', $reviewStatus)) }}
        </span>
    </div>

    <div class="row">

        <div class="col-md-6 mb-4">
            <div class="ib-check-box">
                <div>
                    <span>Category Selected</span>
                    <strong>Vendor category selected in profile step</strong>
                </div>

                @if($review?->category_selected)
                    <span class="badge bg-success px-3 py-2">Yes</span>
                @else
                    <span class="badge bg-warning text-dark px-3 py-2">No</span>
                @endif
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="ib-check-box">
                <div>
                    <span>Excel Form Attached</span>
                    <strong>Completed Excel / CSV uploaded</strong>
                </div>

                @if($review?->excel_form_attached)
                    <span class="badge bg-success px-3 py-2">Yes</span>
                @else
                    <span class="badge bg-warning text-dark px-3 py-2">No</span>
                @endif
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="ib-check-box">
                <div>
                    <span>Portfolio PDF Attached</span>
                    <strong>Portfolio document uploaded</strong>
                </div>

                @if($review?->portfolio_pdf_attached)
                    <span class="badge bg-success px-3 py-2">Yes</span>
                @else
                    <span class="badge bg-warning text-dark px-3 py-2">No</span>
                @endif
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="ib-check-box">
                <div>
                    <span>References Added</span>
                    <strong>Three client references provided</strong>
                </div>

                @if($review?->references_added)
                    <span class="badge bg-success px-3 py-2">Yes</span>
                @else
                    <span class="badge bg-warning text-dark px-3 py-2">No</span>
                @endif
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="ib-check-box">
                <div>
                    <span>Ethics Declaration</span>
                    <strong>Vendor accepted declaration</strong>
                </div>

                @if($review?->ethics_declaration)
                    <span class="badge bg-success px-3 py-2">Accepted</span>
                @else
                    <span class="badge bg-warning text-dark px-3 py-2">Not Accepted</span>
                @endif
            </div>
        </div>  

       <div class="col-md-6 mb-4">
        <div class="ib-readonly-field">
            <label>Submitted At</label>
    
            <input type="text"
                   class="form-control"
                   value="{{ $review?->submitted_at ? $review->submitted_at->format('d M Y') : 'N/A' }}"
                   readonly>
        </div>
    </div>

    </div>

</div>