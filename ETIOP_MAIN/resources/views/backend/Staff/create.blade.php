@extends('layouts.master')

@section('title')
    @lang('translation.form-layouts')
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Forms
        @endslot
        @slot('title')
            Add Staff
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Staff details</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="live-preview">
                   
                        <form action="{{ route('staff.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden"name="is_admin" value="staff">
                            <div class="row g-3">
                                <div class="col-lg-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="firstnamefloatingInput" name="name" placeholder="Enter your firstname" value="{{ old('name') }}" >
                                        <label for="firstnamefloatingInput">First Name</label>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="lastnamefloatingInput" name="last_name" placeholder="Enter your Lastname" value="{{ old('last_name') }}">
                                        <label for="lastnamefloatingInput">Last Name</label>
                                        @error('last_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="form-floating">
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="emailfloatingInput" name="email" placeholder="Enter your email" value="{{ old('email') }}" >
                                        <label for="emailfloatingInput">Email Address</label>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('mobile_number') is-invalid @enderror" id="cityfloatingInput" name="mobile_number" placeholder="Enter your mobile number" value="{{ old('mobile_number') }}">
                                        <label for="cityfloatingInput">Mobile Number</label>
                                        @error('mobile_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="form-floating">
                                        <input type="date" class="form-control @error('date_of_joining') is-invalid @enderror" id="dateOfJoiningInput" name="date_of_joining" placeholder="Date of joining" value="{{ old('date_of_joining') }}">
                                        <label for="dateOfJoiningInput">Date of Joining</label>
                                        @error('date_of_joining')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="form-floating">
                                        <select class="form-select @error('gender') is-invalid @enderror" id="genderSelect" name="gender" >
                                            <option value="">Choose...</option>
                                            <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                            <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                            <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        <label for="genderSelect">Gender</label>
                                        @error('gender')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="form-floating">
                                        <input type="date" class="form-control @error('dob') is-invalid @enderror" id="dobInput" name="dob" placeholder="Date of birth" value="{{ old('dob') }}">
                                        <label for="dobInput">Date of Birth</label>
                                        @error('dob')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="form-floating">
                                        <select class="form-select @error('role_id') is-invalid @enderror" id="roleSelect" name="role_id" >
                                            <option value="">Choose...</option>
                                            @foreach($roles as $role)
                                                <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ $role->role_name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="roleSelect">Roles</label>
                                        @error('role_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('address') is-invalid @enderror" id="addressInput" name="address" placeholder="Address" value="{{ old('address') }}">
                                        <label for="addressInput">Address</label>
                                        @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-floating">
                                        <input type="file" class="form-control @error('avatar') is-invalid @enderror" id="profileImageInput" name="avatar" placeholder="Profile Image" onchange="previewProfileImage(event)">
                                    </div>
                                    <div class="mt-2">
                                        <img id="profileImagePreview" src="#" alt="Profile Image" class="img-thumbnail d-none" style="width: 100px; height: 100px;">
                                        @error('avatar')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('addhar') is-invalid @enderror" id="aadharInput" name="addhar" placeholder="Aadhar Card Number" value="{{ old('addhar') }}">
                                        <label for="aadharInput">Aadhar Card Number</label>
                                        @error('addhar')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-4">
    <div class="form-floating position-relative">
        <input type="password" class="form-control @error('password') is-invalid @enderror" id="passwordInput" name="password" placeholder="Enter your password" >
        <label for="passwordInput">Password</label>
        <button type="button" class="btn btn-outline-secondary position-absolute end-0 top-50 translate-middle-y" id="togglePassword" style="right: 10px;">
            <i class="fa fa-eye" id="eyeIcon"></i>
        </button>
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="col-lg-4">
    <div class="form-floating position-relative">
        <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="confirmPasswordInput" name="password_confirmation" placeholder="Confirm password" >
        <label for="confirmPasswordInput">Confirm Password</label>
        <button type="button" class="btn btn-outline-secondary position-absolute end-0 top-50 translate-middle-y" id="toggleConfirmPassword" style="right: 10px;">
            <i class="fa fa-eye" id="eyeIcon"></i>
        </button>
        @error('password_confirmation')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<!-- Include FontAwesome CDN in your head tag for the eye icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<script>
    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function () {
        var passwordInput = document.getElementById('passwordInput');
        var eyeIcon = document.getElementById('eyeIcon');
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    });

    document.getElementById('toggleConfirmPassword').addEventListener('click', function () {
        var confirmPasswordInput = document.getElementById('confirmPasswordInput');
        var eyeIconConfirm = document.getElementById('eyeIcon');
        if (confirmPasswordInput.type === 'password') {
            confirmPasswordInput.type = 'text';
            eyeIconConfirm.classList.remove('fa-eye');
            eyeIconConfirm.classList.add('fa-eye-slash');
        } else {
            confirmPasswordInput.type = 'password';
            eyeIconConfirm.classList.remove('fa-eye-slash');
            eyeIconConfirm.classList.add('fa-eye');
        }
    });
</script>



                                <div class="col-lg-12">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="showPasswordToggle" onclick="togglePasswordVisibility()">
                                        <label class="form-check-label" for="showPasswordToggle">Show Password</label>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="text-end">
                                        <button type="button" class="btn btn-secondary" onclick="window.location.href='{{ route('staff.index') }}'">Back</button>
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>

    <script>
      function previewProfileImage(event) {
    var reader = new FileReader();
    reader.onload = function() {
        var output = document.getElementById('profileImagePreview');
        output.src = reader.result;
        output.classList.remove('d-none');
    };
    reader.readAsDataURL(event.target.files[0]);
}

function togglePasswordVisibility() {
    var passwordField = document.getElementById('passwordInput');
    var confirmPasswordField = document.getElementById('confirmPasswordInput');
    var type = passwordField.type === 'password' ? 'text' : 'password';
    passwordField.type = type;
    confirmPasswordField.type = type;
}

    </script>
@endsection
