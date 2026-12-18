@extends('layouts.master')

@section('title')
    Bulk Employee Import
@endsection

@section('content')

<div class="helpdesk-header">
    <div class="breadcrumb-section">
        <span>Employees</span>
        <i class="ri-arrow-right-s-line"></i>
        <span>Bulk Updates</span>
        <i class="ri-arrow-right-s-line"></i>
        <span>Employee Import</span>
    </div>

    <div class="header-content">
        <div class="header-left">
            <h4>Bulk Employee Import</h4>
            <p class="text-muted">
                Download the template, fill in the employee details, and upload to create multiple employees at once.
            </p>
    </div>
</div>

<div class="row">
    <div class="col-lg-7">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible alert-label-icon label-arrow fade show" role="alert">
                <i class="ri-check-double-line label-icon"></i><strong>Success</strong> - {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible alert-label-icon label-arrow fade show" role="alert">
                <i class="ri-error-warning-line label-icon"></i><strong>Error</strong> - {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card mb-3">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title mb-1 fw-bold">1. Download Blank Template</h6>
                    <p class="text-muted fs-13 mb-0">Download a blank excel template to prepare upload file.</p>
                </div>
                <a href="{{ route('bulk-upload.download-template') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="ri-download-line align-bottom me-1"></i> Download
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h6 class="card-title mb-1 fw-bold">2. Upload Completed Template</h6>
                <p class="text-muted fs-13 mb-3">Upload excel template filled with employee records.</p>
                
                <form action="{{ route('bulk-upload.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <input type="file" class="form-control" name="file" accept=".xlsx, .xls, .csv" required>
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="send_mobile_login" name="send_mobile_login" checked>
                        <label class="form-check-label" for="send_mobile_login">
                            Send Mobile Login Details <i class="ri-information-line text-muted ms-1"></i>
                        </label>
                    </div>
                    
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="send_web_login" name="send_web_login" checked>
                        <label class="form-check-label" for="send_web_login">
                            Send Web Login Details <i class="ri-information-line text-muted ms-1"></i>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-danger">
                        <i class="ri-upload-cloud-2-line align-bottom me-1"></i> Upload
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header border-bottom-0 pb-0">
                <h6 class="card-title mb-1 fw-bold">Master Values</h6>
                <p class="text-muted fs-13 mb-2">Use these values in excel template to specify employee location, department etc.</p>
                
                <div class="form-check border p-2 rounded mb-2 bg-light">
                    <input class="form-check-input ms-1" type="checkbox" id="create_master" name="create_master" checked>
                    <label class="form-check-label ms-1 fw-medium" for="create_master">
                        Create non-existing masters <i class="ri-information-fill text-danger ms-1" title="Will create new masters if not found"></i>
                    </label>
                </div>
            </div>
            
            <div class="card-body pt-2" style="max-height: 600px; overflow-y: auto;">
                <!-- Business Units -->
                <div class="mb-3">
                    <label class="text-muted fs-12 text-uppercase fw-semibold mb-1">Business Units</label>
                    <div class="border rounded px-2 py-1">
                        @forelse($businessUnits as $index => $item)
                            <div class="py-1 border-bottom last-border-0 fs-13">
                                {{ $item->name ?? $item->business_unit_name ?? 'N/A' }}
                                @if($index === 0) <span class="badge bg-success-subtle text-success ms-1">Default</span> @endif
                            </div>
                        @empty
                            <div class="text-muted fs-13 py-1">No Business Units found.</div>
                        @endforelse
                    </div>
                </div>

                <!-- Locations -->
                <div class="mb-3">
                    <label class="text-muted fs-12 text-uppercase fw-semibold mb-1">Locations</label>
                    <div class="border rounded px-2 py-1">
                        @forelse($locations as $index => $item)
                            <div class="py-1 border-bottom last-border-0 fs-13">
                                {{ $item->name ?? $item->location_name ?? 'N/A' }}
                                @if($index === 0) <span class="badge bg-success-subtle text-success ms-1">Default</span> @endif
                            </div>
                        @empty
                            <div class="text-muted fs-13 py-1">No Locations found.</div>
                        @endforelse
                    </div>
                </div>

                <!-- Cost Centers -->
                <div class="mb-3">
                    <label class="text-muted fs-12 text-uppercase fw-semibold mb-1">Cost Centers</label>
                    <div class="border rounded px-2 py-1">
                        @forelse($costCenters as $index => $item)
                            <div class="py-1 border-bottom last-border-0 fs-13">
                                {{ $item->name ?? $item->cost_center_name ?? 'N/A' }}
                            </div>
                        @empty
                            <div class="text-muted fs-13 py-1">No Cost Centers found.</div>
                        @endforelse
                    </div>
                </div>

                <!-- Departments -->
                <div class="mb-3">
                    <label class="text-muted fs-12 text-uppercase fw-semibold mb-1">Departments</label>
                    <div class="border rounded px-2 py-1">
                        @forelse($departments as $index => $item)
                            <div class="py-1 border-bottom last-border-0 fs-13">
                                {{ $item->name ?? $item->department_name ?? 'N/A' }}
                                @if($index === 0) <span class="badge bg-success-subtle text-success ms-1">Default</span> @endif
                            </div>
                        @empty
                            <div class="text-muted fs-13 py-1">No Departments found.</div>
                        @endforelse
                    </div>
                </div>

                <!-- Designations -->
                <div class="mb-3">
                    <label class="text-muted fs-12 text-uppercase fw-semibold mb-1">Designations</label>
                    <div class="border rounded px-2 py-1">
                        @forelse($designations as $index => $item)
                            <div class="py-1 border-bottom last-border-0 fs-13">
                                {{ $item->name ?? $item->designation_name ?? 'N/A' }}
                            </div>
                        @empty
                            <div class="text-muted fs-13 py-1">No Designations found.</div>
                        @endforelse
                    </div>
                </div>

                <!-- Shift Policies -->
                <div class="mb-3">
                    <label class="text-muted fs-12 text-uppercase fw-semibold mb-1">Shift Policies</label>
                    <div class="border rounded px-2 py-1">
                        @forelse($shiftPolicies as $index => $item)
                            <div class="py-1 border-bottom last-border-0 fs-13">
                                {{ $item->name ?? $item->policy_name ?? 'N/A' }}
                                @if($item->is_default || $index === 0) <span class="badge bg-success-subtle text-success ms-1">Default</span> @endif
                            </div>
                        @empty
                            <div class="text-muted fs-13 py-1">No Shift Policies found.</div>
                        @endforelse
                    </div>
                </div>

                <!-- Week Off Policies -->
                <div class="mb-0">
                    <label class="text-muted fs-12 text-uppercase fw-semibold mb-1">Week Off Policies</label>
                    <div class="border rounded px-2 py-1">
                        @forelse($weekOffPolicies as $index => $item)
                            <div class="py-1 border-bottom last-border-0 fs-13">
                                {{ $item->name ?? $item->policy_name ?? 'N/A' }}
                                @if($item->is_default || $index === 0) <span class="badge bg-success-subtle text-success ms-1">Default</span> @endif
                            </div>
                        @empty
                            <div class="text-muted fs-13 py-1">No Week Off Policies found.</div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
.last-border-0:last-child {
    border-bottom: 0 !important;
}
</style>

@endsection
