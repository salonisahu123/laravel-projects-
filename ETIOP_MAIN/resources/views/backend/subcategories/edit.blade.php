@extends('layouts.master')
@section('title') Edit Subcategory @endsection
@section('content')

@component('components.breadcrumb')
    @slot('li_1') Subcategory @endslot
    @slot('title') Edit Subcategory @endslot
@endcomponent

<style>
.etiop-card {
    background: #ffffff;
    border: 1px solid #edf2f7;
    border-radius: 14px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
    overflow: hidden;
}
.etiop-card .card-header {
    background: #ffffff;
    border-bottom: 1px solid #f1f5f9;
    padding: 16px 20px;
}
</style>

<div class="row">
    <div class="col-xl-6 col-lg-8 mx-auto">
        <div class="card etiop-card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="avatar-xs me-2">
                        <span class="avatar-title rounded-circle text-white fs-14" style="background: #851425;">
                            <i class="ri-pencil-line"></i>
                        </span>
                    </div>
                    <h5 class="card-title mb-0 fw-bold text-dark fs-15">Edit Subcategory</h5>
                </div>
                <a href="{{ route('subcategories.index') }}" class="btn btn-sm btn-light border px-2 py-1 fs-12">
                    <i class="ri-arrow-left-line me-1"></i> Back to List
                </a>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('subcategories.update', $subcategory->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Category -->
                    <div class="mb-3">
                        <label for="category_id" class="form-label fw-semibold text-dark fs-13">Parent Category <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted">
                                <i class="ri-folder-2-line"></i>
                            </span>
                            <select name="category_id" id="category_id" class="form-select border-start-0 ps-0" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $subcategory->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->category_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Subcategory Name -->
                    <div class="mb-3">
                        <label for="subcategory_name" class="form-label fw-semibold text-dark fs-13">Subcategory Name <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted">
                                <i class="ri-node-tree"></i>
                            </span>
                            <input type="text" name="subcategory_name" id="subcategory_name" class="form-control border-start-0 ps-0" value="{{ $subcategory->subcategory_name }}" required>
                        </div>
                    </div>

                    <!-- Image Upload -->
                    <div class="mb-3">
                        <label for="subcategory_image" class="form-label fw-semibold text-dark fs-13">Update Icon / Image</label>
                        <input type="file" name="subcategory_image" id="subcategory_image" class="form-control" accept="image/*" onchange="previewImage(event)">
                        <span class="text-muted fs-11 mt-1 d-block">Leave blank to retain current image. Recommended: 1:1 square.</span>
                    </div>

                    <!-- Current / New Preview -->
                    <div class="mb-4">
                        <label class="form-label text-muted fs-12 mb-1">Image Preview</label>
                        <div class="p-2 rounded-3 bg-light border d-inline-flex align-items-center gap-3">
                            <img id="imagePreview" src="{{ asset($subcategory->subcategory_image) }}" alt="Preview" class="rounded-2 border" style="width: 55px; height: 55px; object-fit: cover;">
                            <div>
                                <span class="fw-semibold text-dark fs-12 d-block">Active Icon</span>
                                <span class="text-muted fs-11">Current or newly selected file</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between pt-2">
                        <a href="{{ route('subcategories.index') }}" class="btn btn-light border px-3 py-2 rounded-3">
                            Cancel
                        </a>
                        <button type="submit" class="btn text-white px-4 py-2 rounded-3 shadow-sm d-inline-flex align-items-center" 
                                style="background: #851425; font-weight: 500; border: none;">
                            <i class="ri-check-line me-1 fs-16"></i> Update Subcategory
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
function previewImage(event) {
    const file = event.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function() {
        const preview = document.getElementById('imagePreview');
        preview.src = reader.result;
    };
    reader.readAsDataURL(file);
}
</script>
@endsection
