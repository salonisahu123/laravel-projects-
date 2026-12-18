@extends('admin.layouts.app')

@section('title', 'Change Password')

<style>
.text-danger {
    font-size: 12px;
    font-weight: 500;
}
</style>

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Change Password',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['name' => 'Change Password']
    ]
])

<div class="content-wrapper d-flex align-items-center auth px-0">
    <div class="row w-100 mx-0">
        <div class="col-lg-4 mx-auto">

            <div class="auth-form-light text-start py-5 px-4 px-sm-5">

                <form method="POST" action="{{ route('admin.change.password.check') }}">
                    @csrf

                    {{-- Current Password --}}
                    <div class="form-group mb-3">
                        <label>Current Password</label>
                        <input type="password"
                               name="current_password"
                               class="form-control form-control-lg"
                               placeholder="Enter current password">

                               @error('current_password')
    <small class="text-danger d-block mt-1">
        {{ $message }}
    </small>
@enderror

                        
                    </div>

                    {{-- New Password --}}
                    <div class="form-group mb-3">
                        <label>New Password</label>
                        <input type="password"
                               name="password"
                               class="form-control form-control-lg"
                               placeholder="Enter new password">

                               @error('password')
    <small class="text-danger d-block mt-1">
        {{ $message }}
    </small>
@enderror

                        
                    </div>

                    {{-- Confirm Password --}}
                    <div class="form-group mb-3">
                        <label>Confirm Password</label>
                        <input type="password"
                               name="password_confirmation"
                               class="form-control form-control-lg"
                               placeholder="Confirm new password">
                    </div>

                    <div class="d-grid mt-3">
                        <button type="submit"
                                class="btn text-white"
                                style="background:#53a92c;">
                            Update Password
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

@endsection