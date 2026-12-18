<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Change Password</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

</head>

<body>

<div class="login-container">
  <div class="login-box">

   <img src="{{ asset('assets/images/icons/icon.jpeg') }}" alt="Company Logo" class="auth-logo">


    <h2>Change Password</h2>
    <p class="subtitle">Update your password securely</p>
    
    @if(session('success'))
  <div class="success">
    {{ session('success') }}
  </div>
@endif

   <form method="POST" action="{{ route('password.reset.submit') }}">
    @csrf

    <!-- Email -->
    <div class="input-group">
        <i class="ri-mail-line"></i>
        <input type="email" name="email" placeholder="Email *">
        <span class="error">@error('email') {{ $message }} @enderror</span>
    </div>

    <!-- New Password -->
    <div class="input-group">
        <i class="ri-lock-line"></i>
        <input type="password" name="new_password" placeholder="New Password *">
        <span class="error">@error('new_password') {{ $message }} @enderror</span>
    </div>

    <!-- Confirm Password -->
    <div class="input-group">
        <i class="ri-lock-line"></i>
        <input type="password" name="new_password_confirmation" placeholder="Confirm Password *">
    </div>

    <button type="submit" class="login-btn">Reset Password</button>
    </form>

<div class="back-to-login">
  <a href="{{ route('login') }}">← Back to Login</a>
</div>

</div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
</body>
</html>