<style>
    .fa { color: #fff; }

    #sidebarnav .sidebar-link.active,
    #sidebarnav .sidebar-link.active i,
    #sidebarnav .sidebar-link.active .hide-menu {
        color: #fff !important;
    }

    #sidebarnav .sidebar-link:hover {
        border-left: 3px solid #e7211c;
        color: #e7211c !important;
    }

    .section-title {
        font-weight: 600;
        font-size: 18px;
        margin-bottom: 18px;
    }

    .form-box {
        background: #ffffff;
        border: 1px solid #e9ecef;
        padding: 20px;
        border-radius: 10px;
    }

    .form-control,
    .form-select {
        height: 45px;
        width: 100%;
        border-radius: 4px !important;
        border: 1px solid #c9cdd2;
        font-size: 14px;
    }

    .is-invalid {
        border-color: #dc3545 !important;
    }

    #bannerPreview {
        display: none;
        margin-top: 10px;
        width: 100%;
        max-height: 160px;
        object-fit: contain;
        border: 1px solid #ddd;
        border-radius: 6px;
    }
</style>

<body>

<div id="main-wrapper" data-theme="light" data-layout="vertical">
    <x-header />
    <x-sidebar />

    <div class="page-wrapper">
        <div class="container-fluid">

            <div class="card">
                <div class="card-body">

@php
use App\Helpers\PermissionHelper;
$user = Auth::user();

$canViewAll = PermissionHelper::check('banner_view_all') || strtolower($user->is_admin) === 'admin';
$canViewBank = PermissionHelper::check('banner_view_bank') || strtolower($user->role_id) === 'admin';
$canViewOwn  = PermissionHelper::check('banner_view_own');

$canadd    = PermissionHelper::check('banner_add')    || strtolower($user->is_admin) === 'admin' || strtolower($user->role_id) === 'admin';
$candedit  = PermissionHelper::check('banner_edit')   || strtolower($user->is_admin) === 'admin' || strtolower($user->role_id) === 'admin';
$candelete = PermissionHelper::check('banner_delete') || strtolower($user->is_admin) === 'admin' || strtolower($user->role_id) === 'admin';

$canview = $canViewAll || $canViewBank || $canViewOwn;
@endphp

<h4 class="card-title mb-4">Blood Bank Banner</h4>

<div class="row">

{{-- ================= LEFT FORM ================= --}}
@if($canadd)
<div class="col-md-5">

<h5 class="section-title">
    {{ isset($bannerToEdit) ? 'Edit Banner' : 'Create Banner' }}
</h5>

<div class="form-box">

<form action="{{ isset($bannerToEdit)
        ? route('blood-bank-banners.update', $bannerToEdit->id)
        : route('blood-bank-banners.store') }}"
      method="POST" enctype="multipart/form-data">

@csrf
@if(isset($bannerToEdit))
    @method('PUT')
@endif

{{-- BLOOD BANK --}}
<label class="fw-bold mb-1">Blood Bank</label>
<select name="user_id"
        class="form-select mb-1 @error('user_id') is-invalid @enderror">
    <option value="">Select Blood Bank</option>
    @foreach($bloodBanks as $bb)
        <option value="{{ $bb->id }}"
            {{ old('user_id', optional($bannerToEdit)->user_id) == $bb->id ? 'selected' : '' }}>
            {{ $bb->blood_bank_name ?? $bb->name }}
        </option>
    @endforeach
</select>
@error('user_id')
    <small class="text-danger">{{ $message }}</small>
@enderror

{{-- BANNER IMAGE --}}
<label class="fw-bold mt-3 mb-1">Banner Image</label>
<input type="file"
       name="image"
       class="form-control mb-1 @error('image') is-invalid @enderror"
       {{ isset($bannerToEdit) ? '' : 'required' }}
       accept="image/*"
       onchange="previewBanner(event)">

@error('image')
    <small class="text-danger d-block">{{ $message }}</small>
@enderror

<small class="text-muted">
    Image size must be exactly <strong>1463 × 367 pixels</strong>
</small>

{{-- PREVIEW --}}
<img id="bannerPreview"
     src="{{ isset($bannerToEdit) ? asset($bannerToEdit->image_path) : '' }}"
     @if(isset($bannerToEdit)) style="display:block;" @endif>

<div class="mt-4">
    <button type="submit" class="btn btn-primary">
        {{ isset($bannerToEdit) ? 'Update Banner' : 'Save Banner' }}
    </button>

    @if(isset($bannerToEdit))
        <a href="{{ route('blood-bank-banners.index') }}"
           class="btn btn-secondary ms-2">
            Cancel
        </a>
    @endif
</div>

</form>
</div>
</div>
@endif

{{-- ================= RIGHT TABLE ================= --}}
@if($canview)
<div class="col-md-7">

<h5 class="section-title">Existing Banners</h5>

<table class="table table-bordered table-hover" id="bannerTable">
<thead>
<tr>
    <th>#</th>
    <th>Blood Bank</th>
    <th>Banner</th>
    @if($candedit || $candelete)
        <th>Action</th>
    @endif
</tr>
</thead>

<tbody>
@forelse($banners as $i => $banner)
<tr>
    <td>{{ $i+1 }}</td>
    <td>{{ optional($banner->user)->blood_bank_name ?? 'N/A' }}</td>
    <td>
        <img src="{{ asset($banner->image_path) }}"
             style="height:55px;border-radius:6px;">
    </td>
    @if($candedit || $candelete)
    <td>
        @if($candedit)
        <a href="{{ route('blood-bank-banners.edit',$banner->id) }}"
           class="btn btn-sm btn-primary">
            <i class="fa fa-edit"></i>
        </a>
        @endif

        @if($candelete)
        <form action="{{ route('blood-bank-banners.destroy',$banner->id) }}"
              method="POST"
              class="d-inline delete-form">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-danger">
                <i class="fa fa-trash"></i>
            </button>
        </form>
        @endif
    </td>
    @endif
</tr>
@empty
<tr>
    <td colspan="4" class="text-center text-muted">
        No banners found
    </td>
</tr>
@endforelse
</tbody>
</table>

</div>
@endif

</div>
</div>
</div>

<x-footer />
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function previewBanner(event) {
    const preview = document.getElementById('bannerPreview');
    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.style.display = "block";
}

$(document).ready(function () {
    $('#bannerTable').DataTable({
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
        ordering: true,
        searching: true
    });
});

document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        Swal.fire({
            title: "Are you sure?",
            text: "This banner will be permanently deleted!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, delete it"
        }).then(result => {
            if (result.isConfirmed) form.submit();
        });
    });
});
</script>

</body>
