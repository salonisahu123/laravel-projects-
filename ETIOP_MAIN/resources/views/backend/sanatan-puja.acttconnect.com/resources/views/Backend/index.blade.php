@extends('layouts.master')
@section('title') @lang('translation.subcategory') @endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1') Subcategory @endslot
@slot('title') Subcategory Settings @endslot
@endcomponent

<div class="row" style="display: flex; justify-content: space-between; gap: 20px;">
    <!-- Subcategory Section -->
    <div class="col-xl-6" style="flex: 1;">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Subcategory</h4>
            </div><!-- end card header -->

            <div class="card-body">
                <div class="live-preview">
                    <div class="table-responsive">
                        <table id="fixed-header" class="table table-bordered dt-responsive nowrap table-striped align-middle"
                            style="width:100%">
                            <thead>
                                <tr>
                                    <th scope="col">S.no</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Category</th>
                                    <th scope="col">Created</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($subcategories as $key => $subcategory)
                                    <tr>
                                        <th scope="row">{{ $key + 1 }}</th>
                                        <td>{{ $subcategory->subcategory_name }}</td>
                                        <td>{{ $subcategory->category->category_name }}</td>
                                        <td>{{ $subcategory->created_at->format('F j, Y') }}</td>
                                        <td>
                                            <a href="{{ asset($subcategory->subcategory_image) }}" target="_blank">
                                                <img src="{{ asset($subcategory->subcategory_image) }}" alt="Subcategory Image" width="50">
                                            </a>
                                        </td>
                                        <td>
                                            <a href="{{ route('subcategories.edit', $subcategory->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                            <form action="{{ route('subcategories.destroy', $subcategory->id) }}" method="POST" style="display:inline;" id="delete-form-{{ $subcategory->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm sa-warning" data-id="{{ $subcategory->id }}">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div><!-- end col -->

    <!-- Add Subcategory Section -->
    <div class="col-xl-6" style="flex: 1;">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Add Subcategory</h4>
            </div><!-- end card header -->
            
            <div class="card-body">
                <div class="live-preview">
                    <form action="{{ route('subcategories.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="category_id">Category</label>
                            <select name="category_id" id="category_id" class="form-control" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="subcategory_name">Subcategory Name</label>
                            <input type="text" name="subcategory_name" id="subcategory_name" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="subcategory_image">Subcategory Image</label>
                            <input type="file" name="subcategory_image" id="subcategory_image" class="form-control" required onchange="previewImage(event)">
                        </div>

                        <div class="form-group mt-2">
                            <img id="imagePreview" src="#" alt="Image Preview" style="display:none; width: 100px;">
                        </div>

                        <button type="submit" class="btn btn-primary mt-3">Save Subcategory</button>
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
        @if(session('success'))
            Swal.fire({
                title: 'Success!',
                text: '{{ session('success') }}',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        @endif

        document.querySelectorAll('.sa-warning').forEach(button => {
            button.addEventListener('click', function (event) {
                event.preventDefault();
                const form = this.closest('form');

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
                        form.submit(); 
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        Swal.fire("Cancelled", "Your item is safe :)", "error");
                    }
                });
            });
        });
    });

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
