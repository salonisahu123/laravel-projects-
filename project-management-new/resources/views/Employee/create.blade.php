@extends('layouts.app')

@section('title') Add Employee @endsection

@section('content')

@component('components.breadcrumb')
@slot('li_1') Employees @endslot
@slot('title') Add Employee @endslot
@endcomponent

<div class="row">
    <div class="col-xl-12">
        <div class="card">

            <div class="card-header">
                <h4 class="card-title mb-0">Add Employee</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">

                        <!-- NAME -->
                        <div class="col-md-6 mb-3">
                            <label>Name *</label>
                            <input type="text" name="name" placeholder="Enter name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}">

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- EMAIL -->
                        <div class="col-md-6 mb-3">
                            <label>Email *</label>
                            <input type="email" name="email" placeholder="Enter email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}">

                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="row">

                        <!-- MOBILE -->
                        <div class="col-md-6 mb-3">
                            <label>Mobile *</label>
                            <input type="text" name="mobile_no" placeholder="Enter mobile number"
                                class="form-control @error('mobile_no') is-invalid @enderror"
                                value="{{ old('mobile_no') }}">

                            @error('mobile_no')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- ROLE -->
                        <div class="col-md-6 mb-3">
                            <label>Role *</label>

                            <select name="role_id"
                                class="form-control @error('role_id') is-invalid @enderror">

                                <option value="">-- Select Role --</option>

                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}"
                                        {{ old('role_id') == $role->id ? 'selected' : '' }}>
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

                        <!-- DEPARTMENT (NEW) -->
                        <div class="col-md-6 mb-3">
                            <label>Department *</label>

                            <select name="department_id"
                                class="form-control @error('department_id') is-invalid @enderror">

                                <option value="">-- Select Department --</option>

                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}"
                                        {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                        {{ $dept->dept_name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('department_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- JOINING DATE (NEW) -->
                        <div class="col-md-6 mb-3">
                            <label>Joining Date *</label>

                            <input type="date" name="joining_date"
                                class="form-control @error('joining_date') is-invalid @enderror"
                                value="{{ old('joining_date') }}">

                            @error('joining_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="row">

                        <!-- IMAGE -->
                        <div class="col-md-6 mb-3">
                            <label>Image</label>
                            <input type="file" name="image" class="form-control" id="imageInput">

                            <img id="imagePreview"
                                style="display:none; max-width:120px; margin-top:10px;" />
                        </div>

                        <!-- PASSWORD -->
                        <div class="col-md-6 mb-3">
                            <label>Password *</label>

                            <div class="input-group">
                                <input type="password" name="password" id="password" placeholder="Enter password"
                                    class="form-control @error('password') is-invalid @enderror">

                                <span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
                                    👁
                                </span>
                            </div>

                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="row">


                    <!-- ADDRESS -->
<div class="col-md-6 mb-3">
    <label>Address</label>

    <textarea name="address" rows="2"
        class="form-control @error('address') is-invalid @enderror"
        placeholder="Enter address">{{ old('address') }}</textarea>

    @error('address')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<!-- BIO -->
<div class="col-md-6 mb-3">
    <label>Bio</label>

    <textarea name="bio" rows="2"
        class="form-control @error('bio') is-invalid @enderror"
        placeholder="Write short bio">{{ old('bio') }}</textarea>

    @error('bio')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            Add Employee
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
function togglePassword() {
    let input = document.getElementById('password');
    input.type = input.type === 'password' ? 'text' : 'password';
}

// image preview
document.getElementById('imageInput').addEventListener('change', function(e){
    let reader = new FileReader();
    reader.onload = function(){
        let img = document.getElementById('imagePreview');
        img.src = reader.result;
        img.style.display = 'block';
    }
    reader.readAsDataURL(e.target.files[0]);
});
</script>

@endsection