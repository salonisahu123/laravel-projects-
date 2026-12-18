@php
    $document = $vendor->vendorDocument;
@endphp

<div class="ib-tab-section">

    <div class="ib-tab-section-header mb-4">
        <div>
            <span class="ib-card-kicker">Step 2</span>
            <h5 class="mb-1">Documents & References</h5>
            <p class="text-muted mb-0">
                Uploaded Excel form, portfolio PDF, website links and client references.
            </p>
        </div>

        @if($document?->documents_completed)
            <span class="badge bg-success px-3 py-2">Completed</span>
        @else
            <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
        @endif
    </div>

    <div class="row">

        <div class="col-md-6 mb-4">
            <div class="ib-document-box">
                <div class="ib-document-icon excel">
                    <i class="fa-solid fa-file-excel"></i>
                </div>

                <div class="ib-document-content">
                    <label>Excel Form</label>

                    @if($document?->excel_form_file)
                        <a href="{{ asset($document->excel_form_file) }}"
                           target="_blank"
                           class="btn btn-sm btn-success">
                            <i class="fa fa-download"></i>
                            View Excel File
                        </a>
                    @else
                        <span class="badge bg-warning text-dark px-3 py-2">
                            Not Uploaded
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="ib-document-box">
                <div class="ib-document-icon pdf">
                    <i class="fa-solid fa-file-pdf"></i>
                </div>

                <div class="ib-document-content">
                    <label>Portfolio PDF</label>

                    @if($document?->portfolio_pdf_file)
                        <a href="{{ asset($document->portfolio_pdf_file) }}"
                           target="_blank"
                           class="btn btn-sm btn-danger">
                            <i class="fa fa-file-pdf"></i>
                            View Portfolio PDF
                        </a>
                    @else
                        <span class="badge bg-warning text-dark px-3 py-2">
                            Not Uploaded
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="ib-readonly-field">
                <label>Website URL</label>

                @if($document?->website_url)
                    <a href="{{ $document->website_url }}"
                       target="_blank"
                       class="ib-link-field">
                        {{ $document->website_url }}
                    </a>
                @else
                    <input type="text"
                           class="form-control"
                           value="N/A"
                           readonly>
                @endif
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="ib-readonly-field">
                <label>LinkedIn URL</label>

                @if($document?->linkedin_url)
                    <a href="{{ $document->linkedin_url }}"
                       target="_blank"
                       class="ib-link-field">
                        {{ $document->linkedin_url }}
                    </a>
                @else
                    <input type="text"
                           class="form-control"
                           value="N/A"
                           readonly>
                @endif
            </div>
        </div>

        <div class="col-md-12 mb-4">
            <div class="ib-readonly-field">
                <label>Reference 1</label>
                <textarea class="form-control" rows="2" readonly>{{ $document?->reference_one ?? 'N/A' }}</textarea>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="ib-readonly-field">
                <label>Reference 2</label>
                <textarea class="form-control" rows="2" readonly>{{ $document?->reference_two ?? 'N/A' }}</textarea>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="ib-readonly-field">
                <label>Reference 3</label>
                <textarea class="form-control" rows="2" readonly>{{ $document?->reference_three ?? 'N/A' }}</textarea>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="ib-status-box">
                <span>Documents Status</span>

                @if($document?->documents_completed)
                    <strong class="text-success">Completed</strong>
                @else
                    <strong class="text-warning">Pending</strong>
                @endif
            </div>
        </div>

      <div class="col-md-6 mb-4">
        <div class="ib-status-box">
            <span>Uploaded At</span>
    
            <strong>
                {{ $document?->created_at ? $document->created_at->format('d M Y') : 'N/A' }}
            </strong>
        </div>
    </div>

    </div>

</div>