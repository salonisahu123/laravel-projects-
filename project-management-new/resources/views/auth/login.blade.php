<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

  <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">


</head>

<body>

  <div class="login-container">
    <div class="login-box">

        <img src="{{ asset('assets/images/icons/icon.jpeg') }}" alt="Company Logo" class="auth-logo">



      <h2>Welcome Back</h2>
      <p class="subtitle">Sign in to continue</p>

      @if(session('warning'))
        <div class="alert alert-warning p-2 mb-3 rounded" style="background:#fffbeb; border:1px solid #fde68a; color:#92400e; font-size:12px; text-align:left; display:flex; align-items:center; gap:8px; line-height:1.4;">
          <i class="ri-alert-line" style="font-size:17px; color:#d97706; flex-shrink:0;"></i>
          <span>{{ session('warning') }}</span>
        </div>
      @endif

      <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <div class="input-group">
          <i class="ri-mail-line"></i>
          <input type="text" name="email" placeholder="Email address" value="{{ old('email') }}">
          <span class="error">@error('email') {{ $message }} @enderror</span>
        </div>

        <div class="input-group">
          <i class="ri-lock-line"></i>
          <input type="password" name="password" placeholder="Password">
          <span class="error">@error('password') {{ $message }} @enderror</span>
        </div>

        <div class="options">
          <label class="remember">
            <input type="checkbox" name="remember" value="1" checked> Keep me logged in
          </label>

          <a href="{{ route('password.form') }}" class="forgot">Forgot password?</a>
        </div>

        <button type="submit" class="login-btn">Login</button>
      </form>

    </div>
  </div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
  toastr.options = {
    "closeButton": true,        
    "progressBar": true,        
    "positionClass": "toast-top-right",
    "timeOut": "3000",          
    "extendedTimeOut": "1000",
    "showDuration": "300",
    "hideDuration": "1000",
    "showMethod": "fadeIn",
    "hideMethod": "fadeOut"
};

@if(session('success'))
    toastr.success("{{ session('success') }}");
@endif

@if(session('warning'))
    toastr.warning("{{ session('warning') }}");
@endif

@if($errors->any())
    @foreach ($errors->all() as $error)
        toastr.error("{{ $error }}");
    @endforeach
@endif

</script>

</body>

</html>