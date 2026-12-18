@extends('layouts.master')
@section('title') Categories @endsection
@section('content')

@component('components.breadcrumb')
    @slot('li_1') Categories @endslot
    @slot('title') Categories Management @endslot
@endcomponent

<style>
/* Modern Categories Styling */
.etiop-card {
    background: #ffffff;
    border: 1px solid #edf2f7;
    border-radius: 14px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
    overflow: hidden;
    transition: all 0.25s ease;
}
.etiop-card .card-header {
    background: #ffffff;
    border-bottom: 1px solid #f1f5f9;
    padding: 16px 20px;
}
.etiop-category-badge {
    font-size: 13px;
    font-weight: 600;
    padding: 5px 12px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
/* DataTables Custom Styling for ETIOP Theme */
.dataTables_wrapper .dataTables_filter input {
    border: 1px solid #e2e8f0 !important;
    border-radius: 8px !important;
    padding: 6px 14px !important;
    font-size: 13px !important;
    outline: none !important;
}
.dataTables_wrapper .dataTables_filter input:focus {
    border-color: #851425 !important;
    box-shadow: 0 0 0 3px rgba(133, 20, 37, 0.1) !important;
}
.dataTables_wrapper .dataTables_length select {
    border: 1px solid #e2e8f0 !important;
    border-radius: 8px !important;
    padding: 5px 10px !important;
    font-size: 13px !important;
}
.page-item.active .page-link {
    background-color: #851425 !important;
    border-color: #851425 !important;
    color: #ffffff !important;
}
.page-link {
    color: #495057 !important;
    border-radius: 6px !important;
    margin: 0 2px !important;
    font-size: 13px !important;
}
.page-link:hover {
    background-color: rgba(133, 20, 37, 0.08) !important;
    color: #851425 !important;
}
</style>

<!-- TOP BANNER -->
<div class="row mb-3 pb-1">
    <div class="col-12">
        <div class="d-flex align-items-lg-center flex-lg-row flex-column justify-content-between gap-3">
            <div class="flex-grow-1">
                <h4 class="fs-18 mb-1 fw-bold text-dark">
                    Business Categories
                </h4>
                <p class="text-muted mb-0 fs-13">
                    Classify shops and commercial listings into Public, Private, Government, or custom sectors.
                </p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge px-3 py-2 fs-12 rounded-3" style="background: rgba(133, 20, 37, 0.08); color: #851425; font-weight: 600;">
                    <i class="ri-folder-shared-line me-1"></i> {{ count($categories) }} Total Categories
                </span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Categories List Table Section -->
    <div class="col-xl-7 col-lg-7 col-12">
        <div class="card etiop-card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="avatar-xs me-2">
                        <span class="avatar-title rounded-circle text-white fs-14" style="background: #851425;">
                            <i class="ri-apps-2-line"></i>
                        </span>
                    </div>
                    <h5 class="card-title mb-0 fw-bold text-dark fs-15">Existing Categories</h5>
                </div>
                <span class="badge bg-light text-secondary border px-2 py-1 fs-11 rounded-pill">
                    Live Directory
                </span>
            </div>

            <div class="card-body p-3">
                <div class="table-responsive">
                    @if((isset($permissions)) && (($permissions['category_viewown'] == 2) || 
                        ($permissions['category_viewall'] == 2) || ($permissions['category_edit'] == 2) || ($permissions['category_delete'] == 2)))
                    <table id="fixed-header" class="table align-middle table-hover mb-0" style="width:100%">
                        <thead class="table-light text-muted fs-11 text-uppercase" style="letter-spacing: 0.05em;">
                            <tr>
                                <th scope="col" class="ps-3 py-3" style="width: 60px;">S.No</th>
                                <th scope="col" class="py-3">Category Name</th>
                                <th scope="col" class="py-3 pe-3 text-end">Date Created</th>
                            </tr>
                        </thead>
                        @if((isset($permissions)) && (($permissions['category_viewown'] == 2) || ($permissions['category_viewall'] == 2)))
                        <tbody class="fs-13">
                            @foreach($categories as $key => $category)
                            <tr>
                                <td class="ps-3 fw-semibold text-muted">{{ $key + 1 }}</td>
                                <td>
                                    @php
                                        $catLower = strtolower($category->category_name);
                                    @endphp
                                    @if(str_contains($catLower, 'public'))
                                        <span class="etiop-category-badge bg-info-subtle text-info border border-info-subtle">
                                            <i class="ri-community-line"></i> {{ $category->category_name }}
                                        </span>
                                    @elseif(str_contains($catLower, 'private'))
                                        <span class="etiop-category-badge bg-warning-subtle text-warning border border-warning-subtle">
                                            <i class="ri-lock-line"></i> {{ $category->category_name }}
                                        </span>
                                    @elseif(str_contains($catLower, 'gov'))
                                        <span class="etiop-category-badge bg-success-subtle text-success border border-success-subtle">
                                            <i class="ri-government-line"></i> {{ $category->category_name }}
                                        </span>
                                    @else
                                        <span class="etiop-category-badge" style="background: rgba(133, 20, 37, 0.08); color: #851425; border: 1px solid rgba(133, 20, 37, 0.15);">
                                            <i class="ri-price-tag-3-line"></i> {{ $category->category_name }}
                                        </span>
                                    @endif
                                </td>
                                <td class="pe-3 text-end text-muted fs-12">
                                    <i class="ri-calendar-event-line me-1 text-secondary"></i>
                                    {{ $category->created_at ? $category->created_at->format('M d, Y') : '-' }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        @endif
                    </table>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if((isset($permissions)) && (($permissions['category_add'] == 2)))
    <!-- Add Category Form Section -->
    <div class="col-xl-5 col-lg-5 col-12">
        <div class="card etiop-card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="avatar-xs me-2">
                        <span class="avatar-title rounded-circle text-white fs-14" style="background: #851425;">
                            <i class="ri-add-circle-line"></i>
                        </span>
                    </div>
                    <h5 class="card-title mb-0 fw-bold text-dark fs-15">Add New Category</h5>
                </div>
                <span class="badge px-2 py-1 text-white rounded-pill" style="background: #851425; font-size: 11px;">
                    Quick Create
                </span>
            </div>
            
            <div class="card-body p-4">
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="category_name" class="form-label fw-semibold text-dark fs-13">
                            Category Name <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted">
                                <i class="ri-price-tag-3-line"></i>
                            </span>
                            <input type="text" class="form-control border-start-0 ps-0" id="category_name" name="category_name" 
                                   placeholder="e.g. Healthcare, Retail, Technology" required autofocus>
                        </div>
                    </div>

                    <div class="p-3 mb-4 rounded-3" style="background: #f8fafc; border: 1px solid #edf2f7;">
                        <div class="d-flex align-items-start">
                            <i class="ri-information-line fs-18 me-2" style="color: #851425;"></i>
                            <p class="text-muted fs-12 mb-0">
                                Categories define high-level listing types. Pricing tiers (Free vs Paid) and registration rules can be linked dynamically in Pricing Settings.
                            </p>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn text-white px-4 py-2 rounded-3 shadow-sm d-inline-flex align-items-center" 
                                style="background: #851425; font-weight: 500; border: none;">
                            <i class="ri-check-line me-1 fs-16"></i> Save Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@section('script')
<!-- ✅ DataTables CSS & JS -->
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- ✅ SweetAlert & App JS -->
<link href="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.css')}}" rel="stylesheet" type="text/css" />
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // ✅ Initialize DataTable with clean custom styling
    $('#fixed-header').DataTable({
        responsive: true,
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
        order: [[0, 'asc']],
        language: {
            search: "",
            searchPlaceholder: "Search categories...",
            lengthMenu: "Show _MENU_ entries"
        }
    });

    // ✅ Success alert after actions
    @if(session('success'))
    Swal.fire({
        title: 'Success!',
        text: '{{ session('success') }}',
        icon: 'success',
        confirmButtonColor: '#851425',
        confirmButtonText: 'OK'
    });
    @endif
});
</script>
@endsection
