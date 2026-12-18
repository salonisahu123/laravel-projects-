@extends('admin.layouts.app')

@section('title', 'My Profile')

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'My Profile',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['name' => 'My Profile']
    ]
])

<div class="content-wrapper px-0">
    <div class="row">
        <div class="col-lg-6 mx-auto">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <form method="POST"
                        action="{{ route('admin.profile.update') }}">

                        @csrf

                        <div class="form-group mb-3">
                            <label class="mb-2 fw-semibold">Name</label>

                            <input type="text"
                                name="name"
                                value="{{ old('name', $user->name) }}"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Enter name">

                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="mb-2 fw-semibold">Email Address</label>

                            <input type="email"
                                name="email"
                                value="{{ old('email', $user->email) }}"
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="Enter email">

                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="mb-2 fw-semibold">Mobile Number</label>

                            <input type="text"
                                name="mobile"
                                value="{{ old('mobile', $user->mobile) }}"
                                class="form-control @error('mobile') is-invalid @enderror"
                                placeholder="Enter mobile number">

                            @error('mobile')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label class="mb-2 fw-semibold">
                                Password
                                <small class="text-muted">(Optional)</small>
                            </label>

                            <div class="position-relative">

                                <input type="password"
                                    name="password"
                                    id="password"
                                    value="{{ old('password') }}"
                                    class="form-control pe-5 @error('password') is-invalid @enderror"
                                    placeholder="Enter new password">

                                <span onclick="togglePassword('password', this)"
                                    style="position:absolute; right:15px; top:50%; transform:translateY(-50%); cursor:pointer;">
                                    <i class="fa fa-eye"></i>
                                </span>

                            </div>

                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="d-grid">
                            <button type="submit"
                                class="btn text-white"
                                style="background:#53a92c;">
                                Update Profile
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
<script>
    function togglePassword(fieldId, element) {
        let input = document.getElementById(fieldId);
        let icon = element.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>