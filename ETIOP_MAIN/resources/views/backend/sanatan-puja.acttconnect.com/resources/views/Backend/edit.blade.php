@extends('layouts.master')
@section('title') Edit Subcategory @endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1') Subcategory @endslot
@slot('title') Edit Subcategory @endslot
@endcomponent

<div class="row">
    <div class="col-xl-6 offset-xl-3">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Edit Subcategory</h4>
            </div><!-- end card header -->

            <div class="card-body">
                <form action="{{ route('subcategories.update', $subcategory->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="category_id">Category</label>
                        <select name="category_id" id="category_id" class="form-control" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $subcategory->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="subcategory_name">Subcategory Name</label>
                        <input type="text" name="subcategory_name" id="subcategory_name" class="form-control" value="{{ $subcategory->subcategory_name }}" required>
                    </div>

                    <div class="form-group">
                        <label for="subcategory_image">Subcategory Image</label>
                        <input type="file" name="subcategory_image" id="subcategory_image" class="form-control" onchange="previewImage(event)">
                        <small class="text-muted">Leave blank to keep the current image.</small>
                    </div>

                    <div class="form-group mt-2">
                        <img id="imagePreview" src="{{ asset($subcategory->subcategory_image) }}" alt="Current Image" style="width: 100px;">
                    </div>

                    <button type="submit" class="btn btn-primary mt-3">Update Subcategory</button>
                    <a href="{{ route('subcategories.index') }}" class="btn btn-secondary mt-3">Cancel</a>
                </form>
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div><!-- end col -->
</div><!-- end row -->

@endsection

@section('script')
<script>
    function previewImage(event) {
        const file = event.target.files[0];
        const reader = new FileReader();
        
        reader.onload = function() {
            const preview = document.getElementById('imagePreview');
            preview.src = reader.result;
            preview.style.display = 'block';
        };
        
        if (file) {
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection
