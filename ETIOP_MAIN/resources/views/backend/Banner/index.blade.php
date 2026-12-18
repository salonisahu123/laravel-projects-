@extends('layouts.master')
@section('title') banner @endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1') Banner @endslot
@slot('title') Banner Settings @endslot
@endcomponent

<div class="row" style="display: flex; justify-content: space-between; gap: 20px;">
    <!-- Banner Section -->
    <div class="col-xl-6" style="flex: 1;">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Banner</h4>
            </div><!-- end card header -->

            <div class="card-body">
                <div class="live-preview">
                    <div class="table-responsive">
                @if((isset($permissions)) && (($permissions['banner_viewown'] == 2) || 
                ($permissions['banner_viewall'] == 2) || ($permissions['banner_edit'] == 2) || ($permissions['banner_delete'] == 2) 
                ))
                        <table id="fixed-header" class="table table-bordered dt-responsive nowrap table-striped align-middle"
                    style="width:100%">
                            <thead>
                                <tr>
                                    <th scope="col">S.no</th>
                                    <th scope="col">Title</th>
                                    <th scope="col">Created</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                             @if((isset($permissions)) && ( ($permissions['banner_viewown'] == 2) || 
                ($permissions['banner_viewall'] == 2)  ))

                            <tbody>
                                @foreach($banners as $key => $banner)
                                    <tr>
                                        <th scope="row">{{ $key + 1 }}</th>
                                        <td>{{ $banner->banner_name }}</td>
                                        <td>{{ $banner->created_at->format('F j, Y') }}</td>
                                        <td>
                                            
                                            <!-- Image with a link to open in a new tab -->
                                            <a href="{{ asset($banner->banner_doc) }}" target="_blank">
                                                <img src="{{ asset($banner->banner_doc) }}" alt="Banner Image" width="50">
                                            </a>
                                        </td>
                                        <td>
                                             @if((isset($permissions)) && ( ($permissions['banner_edit'] == 2) ))
                                            <a href="{{ route('banner.edit', $banner->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                            @endif
                                             @if((isset($permissions)) && ( ($permissions['banner_delete'] == 2) ))
                                            <form action="{{ route('banner.destroy', $banner->id) }}" method="POST" style="display:inline;" id="delete-form-{{ $banner->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm sa-warning" data-id="{{ $banner->id }}">Delete</button>
                                            </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @endif
                        </table>
                        @endif
                    </div>
                </div>
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div><!-- end col -->
 @if((isset($permissions)) && ( ($permissions['banner_add'] == 2) ))
    <!-- Add Banner Section -->
    <div class="col-xl-6" style="flex: 1;">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Add Banner</h4>
            </div><!-- end card header -->
            
            <div class="card-body">
                <div class="live-preview">
                    <form action="{{ route('banner.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="banner_name">Banner Name</label>
                            <input type="text" name="banner_name" id="banner_name" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="banner_doc">Banner Image</label>
                            <input type="file" name="banner_doc" id="banner_doc" class="form-control" required onchange="previewImage(event)">
                        </div>

                        <div class="form-group mt-2">
                            <img id="imagePreview" src="#" alt="Image Preview" style="display:none; width: 100px;">
                        </div>

                        <button type="submit" class="btn btn-primary mt-3">Save Banner</button>
                    </form>
                </div>
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div><!-- end col -->
    @endif
</div><!-- end row -->
@endsection

@section('script')
<!-- DataTables CSS & JS -->
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- SweetAlert and other scripts -->
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<link href="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.css')}}" rel="stylesheet" type="text/css" />
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // ✅ Initialize DataTable
        $('#fixed-header').DataTable({
            responsive: true,
            pageLength: 5,
            lengthMenu: [5, 10, 25, 50],
            order: [[0, 'asc']], // Sort by S.no by default
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search banners..."
            }
        });

        // ✅ Success alert after store/update/delete
        @if(session('success'))
            Swal.fire({
                title: 'Success!',
                text: '{{ session('success') }}',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        @endif

        // ✅ SweetAlert delete confirmation
        document.querySelectorAll('.sa-warning').forEach(button => {
            button.addEventListener('click', function (event) {
                event.preventDefault();
                this.blur(); 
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

    // ✅ Preview the uploaded image
    function previewImage(event) {
        const file = event.target.files[0];
        const reader = new FileReader();
        reader.onload = function() {
            const preview = document.getElementById('imagePreview');
            preview.src = reader.result;
            preview.style.display = 'block';
        };
        if (file) reader.readAsDataURL(file);
    }
</script>


@endsection
