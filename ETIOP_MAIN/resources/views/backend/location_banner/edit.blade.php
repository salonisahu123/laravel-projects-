@extends('layouts.master')
@section('title') Edit Location Banner @endsection

@section('content')
@component('components.breadcrumb')
@slot('li_1') Banner @endslot
@slot('title') Edit Location Banner @endslot
@endcomponent

<div class="row justify-content-center">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4 class="card-title mb-0 flex-grow-1">Edit Location Banner</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('location-banner.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="banner_name" class="form-label">Banner Name</label>
                        <input type="text" name="banner_name" id="banner_name" class="form-control" 
                               value="{{ old('banner_name', $banner->banner_name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="banner_doc" class="form-label">Banner Image</label>
                        <input type="file" name="banner_doc" id="banner_doc" class="form-control" onchange="previewImage(event)">

                        <div class="mt-2">
                            <strong>Current / Preview:</strong><br>
                            <img id="imagePreview" 
                                 src="{{ $banner->banner_doc ? asset($banner->banner_doc) : '#' }}" 
                                 alt="Image Preview" 
                                 style="width: 100px; display: {{ $banner->banner_doc ? 'block' : 'none' }};">
                        </div>
                    </div>

                    <!--<div class="mb-3">-->
                    <!--    <label for="location" class="form-label">Select Location</label>-->
                        <!--<select name="location" id="location" class="form-control" required>-->
                        <!--    <option value="">--Select City--</option>-->
                        <!--    @foreach($locations as $city)-->
                        <!--        <option value="{{ $city }}" {{ $banner->location === $city ? 'selected' : '' }}>-->
                        <!--            {{ ucfirst($city) }}-->
                        <!--        </option>-->
                        <!--    @endforeach-->
                        <!--</select>-->
                    <!--</div>-->
                    
                    <div class="mb-3">
    <label for="location" class="form-label">Location</label>
    <input
        type="text"
        name="location"
        id="location"
        class="form-control"
        value="{{ old('location', strtolower($banner->location)) }}"
        placeholder="Enter location"
        required
        oninput="this.value = this.value.toLowerCase();"
    >
</div>

                    <button type="submit" class="btn btn-success">Update Banner</button>
                    <a href="{{ route('location-banner.index') }}" class="btn btn-secondary">Back</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<link href="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.css')}}" rel="stylesheet" />
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>

<script>
// Preview image before upload
function previewImage(event) {
    const file = event.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function() {
        const preview = document.getElementById('imagePreview');
        preview.src = reader.result;
        preview.style.display = 'block';
    };
    reader.readAsDataURL(file);
}

// Optional: show SweetAlert after success
document.addEventListener('DOMContentLoaded', function () {
    @if(session('success'))
    Swal.fire({
        title: 'Success!',
        text: '{{ session('success') }}',
        icon: 'success',
        confirmButtonText: 'OK'
    });
    @endif
});
</script>
@endsection
