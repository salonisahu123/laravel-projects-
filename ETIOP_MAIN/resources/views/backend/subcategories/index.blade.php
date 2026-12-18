@extends('layouts.master')
@section('title') Subcategories @endsection
@section('content')

@component('components.breadcrumb')
    @slot('li_1') Subcategory @endslot
    @slot('title') Subcategories Management @endslot
@endcomponent

<style>
/* Modern Subcategories Styling */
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
    font-size: 12px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.subcat-thumb-box {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    overflow: hidden;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 1px 3px rgba(0,0,0,0.06);
    transition: transform 0.2s ease;
}
.subcat-thumb-box:hover {
    transform: scale(1.08);
    box-shadow: 0 4px 10px rgba(0,0,0,0.12);
}
.subcat-thumb-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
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
.btn-action-icon {
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.2s ease;
}
</style>

<!-- TOP BANNER -->
<div class="row mb-3 pb-1">
    <div class="col-12">
        <div class="d-flex align-items-lg-center flex-lg-row flex-column justify-content-between gap-3">
            <div class="flex-grow-1">
                <h4 class="fs-18 mb-1 fw-bold text-dark">
                    Subcategory Directory
                </h4>
                <p class="text-muted mb-0 fs-13">
                    Configure specialized service subcategories, listing icons, and parent classifications.
                </p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge px-3 py-2 fs-12 rounded-3" style="background: rgba(133, 20, 37, 0.08); color: #851425; font-weight: 600;">
                    <i class="ri-node-tree me-1"></i> {{ count($subcategories) }} Total Subcategories
                </span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Subcategory List Table Section -->
    <div class="col-xl-7 col-lg-7 col-12">
        <div class="card etiop-card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="avatar-xs me-2">
                        <span class="avatar-title rounded-circle text-white fs-14" style="background: #851425;">
                            <i class="ri-node-tree"></i>
                        </span>
                    </div>
                    <h5 class="card-title mb-0 fw-bold text-dark fs-15">All Subcategories</h5>
                </div>
                <span class="badge bg-light text-secondary border px-2 py-1 fs-11 rounded-pill">
                    Live Catalog
                </span>
            </div>

            <div class="card-body p-3">
                <div class="table-responsive">
                    @if((isset($permissions)) && (($permissions['subcategory_viewown'] == 2) || 
                        ($permissions['subcategory_viewall'] == 2) || ($permissions['subcategory_edit'] == 2) || ($permissions['subcategory_delete'] == 2)))
                    <table id="fixed-header" class="table align-middle table-hover mb-0" style="width:100%">
                        <thead class="table-light text-muted fs-11 text-uppercase" style="letter-spacing: 0.05em;">
                            <tr>
                                <th scope="col" class="ps-3 py-3" style="width: 50px;">S.No</th>
                                <th scope="col" class="py-3" style="width: 60px;">Icon</th>
                                <th scope="col" class="py-3">Name</th>
                                <th scope="col" class="py-3">Category</th>
                                <th scope="col" class="py-3">Created</th>
                                @if((isset($permissions)) && (($permissions['subcategory_edit'] == 2) || ($permissions['subcategory_delete'] == 2)))
                                <th scope="col" class="py-3 pe-3 text-end" style="width: 90px;">Actions</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="fs-13">
                            @foreach($subcategories as $key => $subcategory)
                            <tr>
                                <td class="ps-3 fw-semibold text-muted">{{ $key + 1 }}</td>
                                <td>
                                    <a href="{{ asset($subcategory->subcategory_image) }}" target="_blank" class="subcat-thumb-box" title="View Icon">
                                        @if($subcategory->subcategory_image)
                                            <img src="{{ asset($subcategory->subcategory_image) }}" alt="{{ $subcategory->subcategory_name }}">
                                        @else
                                            <i class="ri-image-line text-muted fs-18"></i>
                                        @endif
                                    </a>
                                </td>
                                <td>
                                    <span class="fw-semibold text-dark">{{ $subcategory->subcategory_name }}</span>
                                </td>
                                <td>
                                    @php
                                        $catName = $subcategory->category->category_name ?? 'Unassigned';
                                        $catLower = strtolower($catName);
                                    @endphp
                                    @if(str_contains($catLower, 'public'))
                                        <span class="etiop-category-badge bg-info-subtle text-info border border-info-subtle">
                                            <i class="ri-community-line"></i> {{ $catName }}
                                        </span>
                                    @elseif(str_contains($catLower, 'private'))
                                        <span class="etiop-category-badge bg-warning-subtle text-warning border border-warning-subtle">
                                            <i class="ri-lock-line"></i> {{ $catName }}
                                        </span>
                                    @elseif(str_contains($catLower, 'gov'))
                                        <span class="etiop-category-badge bg-success-subtle text-success border border-success-subtle">
                                            <i class="ri-government-line"></i> {{ $catName }}
                                        </span>
                                    @else
                                        <span class="etiop-category-badge" style="background: rgba(133, 20, 37, 0.08); color: #851425; border: 1px solid rgba(133, 20, 37, 0.15);">
                                            <i class="ri-price-tag-3-line"></i> {{ $catName }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-muted fs-12">
                                    <i class="ri-calendar-event-line me-1 text-secondary"></i>
                                    {{ $subcategory->created_at ? $subcategory->created_at->format('M d, Y') : '-' }}
                                </td>
                                @if((isset($permissions)) && (($permissions['subcategory_edit'] == 2) || ($permissions['subcategory_delete'] == 2)))
                                <td class="pe-3 text-end">
                                    <div class="d-inline-flex gap-1">
                                        @if((isset($permissions)) && ($permissions['subcategory_edit'] == 2))
                                        <a href="{{ route('subcategories.edit', $subcategory->id) }}" class="btn-action-icon bg-warning-subtle text-warning border border-warning-subtle" title="Edit Subcategory">
                                            <i class="ri-pencil-line"></i>
                                        </a>
                                        @endif
                                        @if((isset($permissions)) && ($permissions['subcategory_delete'] == 2))
                                        <form action="{{ route('subcategories.destroy', $subcategory->id) }}" method="POST" class="d-inline" id="delete-form-{{ $subcategory->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action-icon bg-danger-subtle text-danger border border-danger-subtle sa-warning" data-id="{{ $subcategory->id }}" title="Delete Subcategory">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if((isset($permissions)) && (($permissions['subcategory_add'] == 2)))
    <!-- Add Subcategory Form Section -->
    <div class="col-xl-5 col-lg-5 col-12">
        <div class="card etiop-card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="avatar-xs me-2">
                        <span class="avatar-title rounded-circle text-white fs-14" style="background: #851425;">
                            <i class="ri-add-circle-line"></i>
                        </span>
                    </div>
                    <h5 class="card-title mb-0 fw-bold text-dark fs-15">Add New Subcategory</h5>
                </div>
                <span class="badge px-2 py-1 text-white rounded-pill" style="background: #851425; font-size: 11px;">
                    Quick Create
                </span>
            </div>
            
            <div class="card-body p-4">
                <form action="{{ route('subcategories.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Parent Category -->
                    <div class="mb-3">
                        <label for="category_id" class="form-label fw-semibold text-dark fs-13">
                            Parent Category <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted">
                                <i class="ri-folder-2-line"></i>
                            </span>
                            <select name="category_id" id="category_id" class="form-select border-start-0 ps-0" required>
                                <option value="">-- Choose Category --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Subcategory Name -->
                    <div class="mb-3">
                        <label for="subcategory_name" class="form-label fw-semibold text-dark fs-13">
                            Subcategory Name <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted">
                                <i class="ri-node-tree"></i>
                            </span>
                            <input type="text" class="form-control border-start-0 ps-0" id="subcategory_name" name="subcategory_name" 
                                   placeholder="e.g. Electrician, Taxi Stand, Clinic" required>
                        </div>
                    </div>

                    <!-- Subcategory Image -->
                    <div class="mb-3">
                        <label for="subcategory_image" class="form-label fw-semibold text-dark fs-13">
                            Subcategory Icon / Image <span class="text-danger">*</span>
                        </label>
                        <input type="file" class="form-control" id="subcategory_image" name="subcategory_image" 
                               accept="image/*" required onchange="previewImage(event)">
                        <span class="text-muted fs-11 mt-1 d-block">Recommended format: Square PNG, JPG or WEBP (1:1 ratio)</span>
                    </div>

                    <!-- Live Image Preview Card -->
                    <div class="mb-4" id="previewContainer" style="display: none;">
                        <label class="form-label text-muted fs-12 mb-1">Image Preview</label>
                        <div class="p-2 rounded-3 bg-light border d-inline-flex align-items-center gap-3">
                            <img id="imagePreview" src="#" alt="Preview" class="rounded-2 border" style="width: 55px; height: 55px; object-fit: cover;">
                            <div>
                                <span class="fw-semibold text-dark fs-12 d-block" id="previewName">Selected Image</span>
                                <span class="text-muted fs-11">Ready to upload</span>
                            </div>
                        </div>
                    </div>

                    <div class="text-end pt-2">
                        <button type="submit" class="btn text-white px-4 py-2 rounded-3 shadow-sm d-inline-flex align-items-center" 
                                style="background: #851425; font-weight: 500; border: none;">
                            <i class="ri-check-line me-1 fs-16"></i> Save Subcategory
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
            searchPlaceholder: "Search subcategories...",
            lengthMenu: "Show _MENU_ entries"
        }
    });

    // ✅ SweetAlert success popup after store/update/delete
    @if(session('success'))
    Swal.fire({
        title: 'Success!',
        text: '{{ session('success') }}',
        icon: 'success',
        confirmButtonColor: '#851425',
        confirmButtonText: 'OK'
    });
    @endif

    // ✅ SweetAlert delete confirmation
    document.querySelectorAll('.sa-warning').forEach(button => {
        button.addEventListener('click', function (event) {
            event.preventDefault();
            const form = this.closest('form');

            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this subcategory deletion!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: '#851425',
                cancelButtonColor: '#7987a1',
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});

// ✅ Preview image before upload
function previewImage(event) {
    const file = event.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function() {
        const preview = document.getElementById('imagePreview');
        const container = document.getElementById('previewContainer');
        const nameLabel = document.getElementById('previewName');
        preview.src = reader.result;
        nameLabel.textContent = file.name;
        container.style.display = 'block';
    };
    reader.readAsDataURL(file);
}
</script>
@endsection
