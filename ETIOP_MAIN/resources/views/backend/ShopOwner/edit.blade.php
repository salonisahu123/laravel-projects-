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
            Edit Business Owner
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Edit Business Owner Details</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="live-preview">
                    <input type="hidden"name="is_admin" value="shopowner">
                        <form action="{{ route('staff.update', $staff->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT') <!-- This line is essential to update the staff record -->

                            <div class="row g-3">
                                <div class="col-lg-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="firstnamefloatingInput" name="name" placeholder="Enter your firstname" value="{{ old('name', $staff->name) }}">
                                        <label for="firstnamefloatingInput">First Name</label>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="lastnamefloatingInput" name="last_name" placeholder="Enter your Lastname" value="{{ old('last_name', $staff->last_name) }}">
                                        <label for="lastnamefloatingInput">Last Name</label>
                                        @error('last_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="form-floating">
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="emailfloatingInput" name="email" placeholder="Enter your email" value="{{ old('email', $staff->email) }}">
                                        <label for="emailfloatingInput">Email Address</label>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('mobile_number') is-invalid @enderror" id="cityfloatingInput" name="mobile_number" placeholder="Enter your mobile number" value="{{ old('mobile_number', $staff->mobile_number) }}">
                                        <label for="cityfloatingInput">Mobile Number</label>
                                        @error('mobile_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
<input type="hidden" name="date_of_joining" value="2024-12-01" >
                                <!-- <div class="col-lg-4">
                                    <div class="form-floating">
                                        <input type="date" class="form-control @error('date_of_joining') is-invalid @enderror" id="dateOfJoiningInput" name="date_of_joining" placeholder="Date of joining" value="{{ old('date_of_joining', $staff->date_of_joining) }}">
                                        <label for="dateOfJoiningInput">Date of Joining</label>
                                        @error('date_of_joining')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div> -->

                                <div class="col-lg-4">
                                    <div class="form-floating">
                                        <select class="form-select @error('gender') is-invalid @enderror" id="genderSelect" name="gender">
                                            <option value="">Choose...</option>
                                            <option value="Male" {{ old('gender', $staff->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                            <option value="Female" {{ old('gender', $staff->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                            <option value="Other" {{ old('gender', $staff->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        <label for="genderSelect">Gender</label>
                                        @error('gender')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="form-floating">
                                        <input type="date" class="form-control @error('dob') is-invalid @enderror" id="dobInput" name="dob" placeholder="Date of birth" value="{{ old('dob', $staff->dob) }}">
                                        <label for="dobInput">Date of Birth</label>
                                        @error('dob')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="form-floating">
                                        <select class="form-select @error('role_id') is-invalid @enderror" id="roleSelect" name="role_id">
                                            <option value="">Choose...</option>
                                            @foreach($roles as $role)
                                                <option value="{{ $role->id }}" {{ old('role_id', $staff->role_id) == $role->id ? 'selected' : '' }}>{{ $role->role_name }}</option>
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
                                        <input type="text" class="form-control @error('address') is-invalid @enderror" id="addressInput" name="address" placeholder="Address" value="{{ old('address', $staff->address) }}">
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
                                        <img id="profileImagePreview" src="{{ asset($staff->avatar) }}" alt="Profile Image" class="img-thumbnail {{ $staff->avatar ? '' : 'd-none' }}" style="width: 100px; height: 100px;">
                                        @error('avatar')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('addhar') is-invalid @enderror" id="aadharInput" name="addhar" placeholder="Aadhar Card Number" value="{{ old('addhar', $staff->addhar) }}">
                                        <label for="aadharInput">Aadhar Card Number</label>
                                        @error('addhar')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="form-floating">
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="passwordInput" name="password" placeholder="Enter your password">
                                        <label for="passwordInput">Password</label>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="form-floating">
                                        <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="confirmPasswordInput" name="password_confirmation" placeholder="Confirm password">
                                        <label for="confirmPasswordInput">Confirm Password</label>
                                        @error('password_confirmation')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="showPasswordToggle" onclick="togglePasswordVisibility()">
                                        <label class="form-check-label" for="showPasswordToggle">Show Password</label>
                                    </div>
                                </div>
                            </div><!-- end row -->

                            <div class="mt-3 text-end">
                                <button type="submit" class="btn btn-primary">Update Business Owner</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script>
        function previewProfileImage(event) {
            const output = document.getElementById('profileImagePreview');
            output.src = URL.createObjectURL(event.target.files[0]);
            output.classList.remove('d-none');
        }

        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('passwordInput');
            const confirmPasswordInput = document.getElementById('confirmPasswordInput');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                confirmPasswordInput.type = 'text';
            } else {
                passwordInput.type = 'password';
                confirmPasswordInput.type = 'password';
            }
        }
    </script>
@endsection
