@extends('layouts.master')

@section('title')
    Employee Address
@endsection

@section('content')

<!-- Simple Title Header -->
<div class="d-flex flex-column mb-4">
    <div class="text-muted fs-12 mb-2">
        <a href="#" class="text-muted text-decoration-none">Bulk Updates</a> <span class="mx-1">/</span> Employee Address
    </div>
    <h5 class="fw-bold mb-1 text-dark" style="font-size: 16px;">Employee Address</h5>
    <p class="text-muted fs-13 mb-0">Add or update employee address(es) in bulk using excel import.</p>
</div>

<div class="row">
    <div class="col-lg-10 col-xl-8">
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible alert-label-icon label-arrow fade show" role="alert">
                <i class="ri-check-double-line label-icon"></i><strong>Success</strong> - {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible alert-label-icon label-arrow fade show" role="alert">
                <i class="ri-alert-line label-icon"></i><strong>Warning</strong> - {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible alert-label-icon label-arrow fade show" role="alert">
                <i class="ri-error-warning-line label-icon"></i><strong>Error</strong> - {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('import_errors') && is_array(session('import_errors')))
            <div class="card border-danger">
                <div class="card-header bg-danger-subtle text-danger">
                    <h6 class="card-title mb-0"><i class="ri-error-warning-line me-1"></i> Import Errors</h6>
                </div>
                <div class="card-body">
                    <ul class="text-danger mb-0 fs-13">
                        @foreach(session('import_errors') as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Card 1: Download Template -->
        <div class="card border border-light-subtle shadow-none rounded-3 mb-3">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-1 text-dark" style="font-size: 14px;">1. Download Template</h6>
                    <p class="text-info-emphasis fs-13 mb-3" style="color: #495057;">Download blank template for employee address import.</p>
                    <a href="{{ route('bulk-upload-address.download-template') }}" class="btn btn-secondary text-white btn-sm px-4 py-2" style="background-color: #7987a1; border-color: #7987a1; border-radius: 4px;">
                        <i class="ri-download-2-line align-middle me-1"></i> Download
                    </a>
                </div>
                <div>
                    <i class="ri-download-2-line" style="font-size: 2.2rem; color: #879ab0; font-weight: 300;"></i>
                </div>
            </div>
        </div>

        <!-- Card 2: Upload Completed Template -->
        <div class="card border border-light-subtle shadow-none rounded-3 mb-4">
            <div class="card-body p-4 d-flex justify-content-between align-items-start">
                <div class="w-100">
                    <h6 class="fw-bold mb-1 text-dark" style="font-size: 14px;">2. Upload Completed Template</h6>
                    <p class="text-info-emphasis fs-13 mb-3" style="color: #495057;">Upload excel template filled with employee address records.</p>
                    
                    <form action="{{ route('bulk-upload-address.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3" style="max-width: 500px;">
                            <input type="file" class="form-control" name="file" accept=".xlsx, .xls, .csv" required style="border-radius: 4px;">
                        </div>
                        <button type="submit" class="btn btn-danger btn-sm px-4 py-2" style="background-color: #d25359; border-color: #d25359; border-radius: 4px;">
                            <i class="ri-upload-2-line align-middle me-1"></i> Upload
                        </button>
                    </form>
                </div>
                <div class="mt-2">
                    <i class="ri-upload-2-line" style="font-size: 2.2rem; color: #8c2e42; font-weight: 300;"></i>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
