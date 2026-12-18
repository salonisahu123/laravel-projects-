@extends('layouts.master')
@section('title') Location Banner @endsection

@section('content')
@component('components.breadcrumb')
@slot('li_1') Banner @endslot
@slot('title') Location Banner Settings @endslot
@endcomponent

<div class="row" style="display: flex; justify-content: space-between; gap: 20px;">
    <!-- Table Section -->
    <div class="col-xl-6" style="flex: 1;">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4 class="card-title mb-0 flex-grow-1">Location Banners</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                        <thead>
                            <tr>
                                <th>S.no</th>
                                <th>Title</th>
                                <th>Location</th>
                                <th>Image</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($banners as $key => $banner)
                            <tr>
                                <th>{{ $key + 1 }}</th>
                                <td>{{ $banner->banner_name }}</td>
                                <td>{{ ucfirst($banner->location) }}</td>
                                <td>
                                    <a href="{{ asset($banner->banner_doc) }}" target="_blank">
                                        <img src="{{ asset($banner->banner_doc) }}" alt="Banner Image" width="50">
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ route('location-banner.edit', $banner->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('location-banner.destroy', $banner->id) }}" method="POST" style="display:inline;" id="delete-form-{{ $banner->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm sa-warning" data-id="{{ $banner->id }}">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                            @if($banners->isEmpty())
                                <tr><td colspan="5" class="text-center">No Location Banners Added</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Banner Form Section -->
    <div class="col-xl-6" style="flex: 1;">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4 class="card-title mb-0 flex-grow-1">Add Location Banner</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('location-banner.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="banner_name" class="form-label">Banner Name</label>
                        <input type="text" name="banner_name" id="banner_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="banner_doc" class="form-label">Banner Image</label>
                        <input type="file" name="banner_doc" id="banner_doc" class="form-control" required onchange="previewImage(event)">
                    </div>

                    <!--<div class="mb-3">-->
                        <!--<label for="location" class="form-label">Select Location</label>-->
                        <!--<select name="location" id="location" class="form-control" required>-->
                        <!--    <option value="">--Select City--</option>-->
                            @php
                                $locations = \App\Models\Shop::select('city')->distinct()->get()->pluck('city')->map(fn($c) => strtolower($c));
                            @endphp
                            @foreach($locations as $city)
                        <!--        <option value="{{ $city }}">{{ ucfirst($city) }}</option>-->
                            @endforeach
                        <!--</select>-->
                    <!--</div>-->
                    <div class="mb-3">
    <label for="location" class="form-label">Location</label>
    <input
        type="text"
        name="location"
        id="location"
        class="form-control"
        placeholder="Enter location"
        required
        oninput="this.value = this.value.toLowerCase();"
    >
</div>

                    <div class="mb-3">
                        <img id="imagePreview" src="#" alt="Image Preview" style="display:none; width: 100px;">
                    </div>

                    <button type="submit" class="btn btn-primary">Save Location Banner</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<!-- ✅ DataTables CSS & JS -->
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- ✅ SweetAlert & App Scripts -->
<link href="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.css')}}" rel="stylesheet" />
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // ✅ Initialize DataTable
    $('table').DataTable({
        responsive: true,
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
        order: [[0, 'asc']],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search banners..."
        }
    });

    // ✅ Success alert after actions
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

// ✅ Image preview before upload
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
</script>
@endsection

