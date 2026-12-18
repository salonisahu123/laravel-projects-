@extends('layouts.app')

@section('title', 'Change Password')

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Change Password @endslot
    @slot('title') Change Password @endslot
@endcomponent

<div class="change-password-page">

    <div class="cp-card">

        <div class="cp-header">
            <h2>Change Password</h2>
            <p>Update your account password securely</p>
        </div>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <div class="form-group">
                <label>Current Password <span>*</span></label>
                <input type="password" name="current_password" placeholder="Enter current password">
                @error('current_password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>New Password <span>*</span></label>
                <input type="password" name="new_password" placeholder="Enter new password">
                @error('new_password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Confirm Password <span>*</span></label>
                <input type="password" name="new_password_confirmation" placeholder="Confirm new password">
            </div>

            <button type="submit" class="btn-update">Update Password</button>

        </form>

    </div>

</div>

@endsection