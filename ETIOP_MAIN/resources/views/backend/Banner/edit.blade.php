@extends('layouts.master')
@section('title') banner @endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1') Banner @endslot
@slot('title') Edit Banner @endslot
@endcomponent

<div class="row">
    <!-- Edit Banner Section -->
    <div class="col-xl-6" style="flex: 1;">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Edit Banner</h4>
            </div><!-- end card header -->
            
            <div class="card-body">
                <div class="live-preview">
                    <form action="{{ route('banner.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') <!-- Specify the PUT method for updating -->
                        
                        <div class="form-group">
                            <label for="banner_name">Banner Name</label>
                            <input type="text" name="banner_name" id="banner_name" class="form-control" value="{{ old('banner_name', $banner->banner_name) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="banner_doc">Banner Image</label>
                            <input type="file" name="banner_doc" id="banner_doc" class="form-control" onchange="previewImage(event)">
                        </div>

                        <div class="form-group mt-2">
                            <!-- Show existing image if available -->
                            <img id="imagePreview" src="{{ asset($banner->banner_doc) }}" alt="Image Preview" style="width: 200px; {{ $banner->banner_doc ? '' : 'display:none;' }}">
                        </div>

                        <button type="submit" class="btn btn-primary mt-3">Update Banner</button>
                    </form>
                </div>
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div><!-- end col -->
</div><!-- end row -->
@endsection

@section('script')
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<link href="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.css')}}" rel="stylesheet" type="text/css" />
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Success alert after store, update, or delete
        @if(session('success'))
            Swal.fire({
                title: 'Success!',
                text: '{{ session('success') }}',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        @endif

        // Add event listener to all delete buttons
        document.querySelectorAll('.sa-warning').forEach(button => {
            button.addEventListener('click', function (event) {
                event.preventDefault(); // Prevent the default form submission

                const form = this.closest('form'); // Get the closest form element
                const roleId = this.getAttribute('data-id'); // Get the role ID if necessary

                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, delete it!",
                    cancelButtonText: "No, cancel!",
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        // If the user clicks "Yes", submit the form
                        form.submit(); 
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        // If the user clicks "No", show a cancellation message
                        Swal.fire(
                            "Cancelled",
                            "Your item is safe :)",
                            "error"
                        );
                    }
                });
            });
        });
    });

    // Function to preview the uploaded image
    function previewImage(event) {
        const file = event.target.files[0];
        const reader = new FileReader();
        
        reader.onload = function() {
            const preview = document.getElementById('imagePreview');
            preview.src = reader.result;
            preview.style.display = 'block'; // Display the image preview
        };
        
        if (file) {
            reader.readAsDataURL(file); // Read the file as a Data URL (base64 encoded)
        }
    }
</script>
@endsection
