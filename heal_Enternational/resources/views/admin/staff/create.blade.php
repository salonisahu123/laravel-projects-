@extends('admin.layouts.app')

@section('title', 'Add Staff')

@php
    use App\Helpers\PermissionHelper;
@endphp

@section('content')

@include('admin.partials.breadcrumb', [
'title' => 'Add Staff',
'breadcrumb' => [
['name' => 'Dashboard', 'url' => route('admin.dashboard')],
['name' => 'Staff', 'url' => route('admin.staff.index')],
['name' => 'Add Staff']
]
])

        @if(PermissionHelper::hasPermission('Staff Management', 'add'))


<div class="content-wrapper">

    <div class="card shadow-sm border-0">

        <div class="card-body">


            <form action="{{ route('admin.staff.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">

                    {{-- NAME --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter name" value="{{ old('name') }}">
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- EMAIL --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter email" value="{{ old('email') }}">
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- MOBILE --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Mobile</label>
                        <input type="text" name="mobile" class="form-control" placeholder="Enter mobile" value="{{ old('mobile') }}">
                        @error('mobile') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- ROLE --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Select Role</label>

                        <select name="role_id" class="form-control">
                            <option value="">Select Role</option>

                            @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                {{ $role->role }}
                            </option>
                            @endforeach

                        </select>

                        @error('role_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- PASSWORD --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Password</label>

                        <div class="input-group">
                            <input type="password" name="password" id="password" class="form-control" placeholder="Enter password">

                            <span class="input-group-text" onclick="togglePassword('password', this)" style="cursor:pointer;">
                                <i class="fa fa-eye"></i>
                            </span>
                        </div>

                        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- CONFIRM PASSWORD --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Confirm Password</label>

                        <div class="input-group">
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Confirm password">

                            <span class="input-group-text" onclick="togglePassword('password_confirmation', this)" style="cursor:pointer;">
                                <i class="fa fa-eye"></i>
                            </span>
                        </div>
                    </div>

                      {{-- IMAGE UPLOAD --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Profile Image</label>

                        <input type="file" name="image" class="form-control" id="imageInput">

                        @error('image') <small class="text-danger">{{ $message }}</small> @enderror

                        {{-- IMAGE PREVIEW --}}
                        <img id="imagePreview"
                             src=""
                             style="display:none; width:80px; height:80px; margin-top:10px; border-radius:10px; object-fit:cover;">
                    </div>

                    {{-- STATUS --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Status</label>

                        <select name="is_active" class="form-control">
                        <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                    </div>

                </div>

                {{-- BUTTONS --}}
                <div class="text-end">

                    <a href="{{ route('admin.staff.index') }}" class="btn btn-light border">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-dark">
                        Save Staff
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@else
<div class="content-wrapper">
    <div class="alert alert-danger">
        <h5 class="mb-1">
            <i class="fa fa-ban"></i> Access Denied
        </h5>
        You do not have permission to add staff.
    </div>
</div>

@endif

@endsection

@push('scripts')

<script>
// PASSWORD TOGGLE
function togglePassword(fieldId, el) {

    let input = document.getElementById(fieldId);
    let icon = el.querySelector("i");

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}

// IMAGE PREVIEW
document.getElementById('imageInput').addEventListener('change', function (e) {

    let reader = new FileReader();

    reader.onload = function (e) {
        let preview = document.getElementById('imagePreview');
        preview.src = e.target.result;
        preview.style.display = 'block';
    }

    reader.readAsDataURL(this.files[0]);
});
</script>

@endpush