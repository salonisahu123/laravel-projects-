<div class="ib-tab-section">

    <div class="ib-tab-section-header mb-4">
        <div>
            <span class="ib-card-kicker">Step 1</span>
            <h5 class="mb-1">Profile Details</h5>
            <p class="text-muted mb-0">
                Vendor profile information submitted during registration.
            </p>
        </div>

        @if($vendor->profile_completed)
            <span class="badge bg-success px-3 py-2">Completed</span>
        @else
            <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
        @endif
    </div>

    <div class="row">

        <div class="col-md-6 mb-4">
            <div class="ib-readonly-field">
                <label>Company / Firm Name</label>
                <input type="text"
                       class="form-control"
                       value="{{ $vendor->company_name ?? 'N/A' }}"
                       readonly>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="ib-readonly-field">
                <label>Category Applied For</label>
                <input type="text"
                       class="form-control"
                       value="{{ $vendor->category?->name ?? 'N/A' }}"
                       readonly>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="ib-readonly-field">
                <label>Base State</label>
                <input type="text"
                       class="form-control"
                       value="{{ $vendor->state?->name ?? 'N/A' }}"
                       readonly>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="ib-readonly-field">
                <label>Service Geography</label>
                <input type="text"
                       class="form-control"
                       value="{{ $vendor->serviceGeography?->name ?? 'N/A' }}"
                       readonly>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="ib-readonly-field">
                <label>Hospitality Experience</label>
                <input type="text"
                       class="form-control"
                       value="{{ $vendor->hospitalityExperience?->name ?? 'N/A' }}"
                       readonly>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="ib-readonly-field">
                <label>Hotel Category Worked On</label>
                <input type="text"
                       class="form-control"
                       value="{{ $vendor->hotelCategory?->name ?? 'N/A' }}"
                       readonly>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="ib-readonly-field">
                <label>Typical Project Size</label>
                <input type="text"
                       class="form-control"
                       value="{{ $vendor->projectSize?->name ?? 'N/A' }}"
                       readonly>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="ib-readonly-field">
                <label>Luxury Level</label>
                <input type="text"
                       class="form-control"
                       value="{{ $vendor->luxuryLevel?->name ?? 'N/A' }}"
                       readonly>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="ib-status-box">
                <span>Profile Completion</span>

                @if($vendor->profile_completed)
                    <strong class="text-success">Completed</strong>
                @else
                    <strong class="text-warning">Pending</strong>
                @endif
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="ib-status-box">
                <span>Status</span>

                @if($vendor->status)
                    <strong class="text-success">Active</strong>
                @else
                    <strong class="text-danger">Inactive</strong>
                @endif
            </div>
        </div>

       <div class="col-md-6 mb-4">
        <div class="ib-readonly-field">
            <label>Created At</label>
            <input type="text"
                   class="form-control"
                   value="{{ $vendor->created_at ? $vendor->created_at->format('d M Y') : 'N/A' }}"
                   readonly>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="ib-readonly-field">
            <label>Updated At</label>
            <input type="text"
                   class="form-control"
                   value="{{ $vendor->updated_at ? $vendor->updated_at->format('d M Y') : 'N/A' }}"
                   readonly>
        </div>
    </div>

    </div>

</div>