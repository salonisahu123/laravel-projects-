@extends('layouts.app')
@section('title') Edit Employee @endsection

@section('content')

@component('components.breadcrumb')
@slot('li_1') Employees @endslot
@slot('title') Edit Employee @endslot
@endcomponent

<div class="row">
    <div class="col-xl-12">
        <div class="card">

            <div class="card-header">
                <h4 class="card-title mb-0">Edit Employee</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('employees.update', $employee->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">

                        <!-- NAME -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $employee->name) }}">

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- EMAIL -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $employee->email) }}">

                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="row">

                        <!-- MOBILE -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mobile No <span class="text-danger">*</span></label>
                            <input type="text" name="mobile_no"
                                class="form-control @error('mobile_no') is-invalid @enderror"
                                value="{{ old('mobile_no', $employee->mobile_no) }}">

                            @error('mobile_no')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- ROLE -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Role <span class="text-danger">*</span></label>

                            <select name="role_id"
                                class="form-select select2 @error('role_id') is-invalid @enderror">

                                <option value="">-- Select Role --</option>

                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}"
                                        {{ old('role_id', $employee->role_id) == $role->id ? 'selected' : '' }}>
                                        {{ ucfirst($role->role_name) }}
                                    </option>
                                @endforeach

                            </select>

                            @error('role_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="row">

    <!-- DEPARTMENT -->
    <div class="col-md-6 mb-3">
        <label class="form-label">Department <span class="text-danger">*</span></label>

        <select name="department_id"
            class="form-select @error('department_id') is-invalid @enderror">

            <option value="">-- Select Department --</option>

            @foreach($departments as $dept)
                <option value="{{ $dept->id }}"
                    {{ old('department_id', $employee->department_id) == $dept->id ? 'selected' : '' }}>
                    {{ $dept->dept_name }}
                </option>
            @endforeach

        </select>

        @error('department_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

<!-- JOINING DATE -->
<div class="col-md-6 mb-3">
    <label class="form-label">Joining Date</label>

    <input type="date" name="joining_date"
        class="form-control @error('joining_date') is-invalid @enderror"
        value="{{ old('joining_date', $employee->joining_date ? \Carbon\Carbon::parse($employee->joining_date)->format('Y-m-d') : '') }}">

    @error('joining_date')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

</div>
                    <div class="row">

<!-- ADDRESS -->
    <div class="col-md-6 mb-3">
        <label class="form-label">Address</label>

        <textarea name="address" rows="2"
            class="form-control @error('address') is-invalid @enderror"
            placeholder="Enter address">{{ old('address', $employee->address) }}</textarea>

        @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- BIO -->
    <div class="col-md-6 mb-3">
        <label class="form-label">Bio</label>

        <textarea name="bio" rows="2"
            class="form-control @error('bio') is-invalid @enderror"
            placeholder="Write bio">{{ old('bio', $employee->bio) }}</textarea>

        @error('bio')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
                    </div>

                    <div class="row">

                        <!-- IMAGE -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Image</label>

                            <input type="file" name="image" class="form-control" id="imageInput">

                            <!-- CURRENT IMAGE -->
                            @if($employee->image)
                                <img src="{{ asset('uploads/employees/' . $employee->image) }}"
                                     width="60"
                                     height="60"
                                     class="rounded mt-2"
                                     id="currentImage">
                            @endif

                            <!-- PREVIEW -->
                            <img id="imagePreview"
                                 src="#"
                                 width="60"
                                 height="60"
                                 class="rounded mt-2"
                                 style="display:none; border:1px solid #ccc; padding:5px;">
                        </div>

                        <!-- PASSWORD -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Password <small>(leave blank to keep current)</small>
                            </label>

                            <div class="input-group">
                                <input type="password" name="password" id="password"
                                    class="form-control @error('password') is-invalid @enderror">

                                <span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
                                    <i class="ri-eye-line" id="toggleIcon"></i>
                                </span>
                            </div>

                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                   
                    <!-- ❌ IS ADMIN REMOVED (as per your system design) -->

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            Update Employee
                        </button>

                        <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                            Back
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection

@section('script')

<script>
function togglePassword(){
    let input = document.getElementById('password');
    let icon = document.getElementById('toggleIcon');

    if(input.type === "password"){
        input.type = "text";
        icon.classList.remove('ri-eye-line', 'fa-eye');
        icon.classList.add('ri-eye-off-line', 'fa-eye-slash');
    } else {
        input.type = "password";
        icon.classList.remove('ri-eye-off-line', 'fa-eye-slash');
        icon.classList.add('ri-eye-line', 'fa-eye');
    }
}

// IMAGE PREVIEW
document.getElementById('imageInput').addEventListener('change', function(e){
    let reader = new FileReader();

    reader.onload = function(){
        let preview = document.getElementById('imagePreview');
        preview.src = reader.result;
        preview.style.display = 'block';

        let current = document.getElementById('currentImage');
        if(current) current.style.display = 'none';
    }

    reader.readAsDataURL(e.target.files[0]);
});
</script>

@endsection