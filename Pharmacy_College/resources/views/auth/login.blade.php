<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PIMR Bhopal — Department of Pharmacy ERP Login</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/pharmacy_logo.png') }}">
  <link rel="stylesheet" href="{{ asset('css/design-tokens.css') }}?v={{ filemtime(public_path('css/design-tokens.css')) }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/industry-icons.css') }}?v={{ filemtime(public_path('css/industry-icons.css')) }}">
  <script defer src="{{ asset('vendor/lucide/lucide.min.js') }}?v={{ filemtime(public_path('vendor/lucide/lucide.min.js')) }}"></script>
  <script defer src="{{ asset('js/industry-icons.js') }}?v={{ filemtime(public_path('js/industry-icons.js')) }}"></script>
  <style>
    * { box-sizing: border-box; font-family: var(--font-sans); }
    body {
      margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;
      background: linear-gradient(135deg, var(--color-primary-dark) 0%, var(--color-primary) 100%);
      padding: var(--space-5); color: var(--color-text-body); font-size: var(--fs-body);
    }
    .login-card {
      width: 100%; max-width: 430px; background: var(--color-bg-surface); border-radius: var(--radius-lg); overflow: hidden;
      box-shadow: var(--shadow-xl); border-top: 4px solid var(--color-accent);
    }
    .login-head {
      background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-dark) 100%);
      color: var(--color-text-inverse); padding: 26px var(--space-6); text-align: center; border-bottom: 2px solid var(--color-accent);
    }
    .login-head img { height: 56px; background: var(--color-bg-surface); padding: var(--space-1); border-radius: var(--radius-sm); margin-bottom: 10px; }
    .login-head h2 { margin: 0; font-size: var(--fs-h3); font-weight: var(--fw-bold); font-family: var(--font-heading); color: var(--color-text-inverse); }
    .login-head p { margin: 5px 0 0; font-size: var(--fs-body-sm); color: var(--color-accent); font-weight: var(--fw-semibold); }
    .login-body { padding: 28px 26px; }
    .form-group { margin-bottom: var(--space-4); }
    label { display: block; font-size: var(--fs-body-sm); font-weight: var(--fw-semibold); color: var(--color-text-body); margin-bottom: 6px; }
    input[type="email"], input[type="password"] {
      width: 100%; padding: 11px 13px; border: 1px solid var(--color-border-strong); border-radius: var(--radius-sm);
      font-size: var(--fs-body); color: var(--color-text-primary); transition: border-color var(--transition-fast), box-shadow var(--transition-fast);
    }
    input:focus { outline: none; border-color: var(--color-primary); box-shadow: var(--focus-ring); }
    .btn-submit {
      width: 100%; padding: 12px; border: none; border-radius: var(--radius-sm); background: var(--color-primary);
      color: var(--color-text-inverse); font-weight: var(--fw-bold); font-size: var(--fs-body); cursor: pointer;
      transition: background var(--transition-fast), transform var(--transition-fast);
    }
    .btn-submit:hover { background: var(--color-primary-dark); }
    .error-box {
      background: var(--color-danger-tint); border: 1px solid var(--color-danger-border); color: var(--color-danger-text);
      padding: 10px var(--space-3); border-radius: var(--radius-sm); font-size: var(--fs-body-sm); margin-bottom: var(--space-4);
    }
    .demo-note {
      margin-top: var(--space-4); padding: 10px var(--space-3); background: var(--color-primary-light); border: 1px dashed var(--color-primary);
      border-radius: var(--radius-sm); font-size: var(--fs-caption); color: var(--color-primary-dark); line-height: var(--lh-normal);
    }
    .back-link { display: block; text-align: center; margin-top: 14px; font-size: var(--fs-body-sm); color: var(--color-primary); font-weight: var(--fw-semibold); text-decoration: none; transition: color var(--transition-fast); }
    .back-link:hover { color: var(--color-primary-dark); text-decoration: underline; }
  </style>
</head>
<body>
  <div class="login-card">
    <div class="login-head">
      <img src="{{ asset('assets/pharmacy_logo.png') }}" alt="PIMR Pharmacy Logo">
      <h2>PIMR Bhopal — Department of Pharmacy</h2>
      <p>PCI Approved &bull; RGPV Bhopal Affiliated &bull; ERP Portal</p>
    </div>
    <div class="login-body">
      @if ($errors->any())
        <div class="error-box">{{ $errors->first() }}</div>
      @endif

      <form action="{{ route('login.submit') }}" method="POST">
        @csrf
        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" value="{{ old('email', 'admin@pimrbhopal.ac.in') }}" required autofocus>
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" value="password" required>
        </div>
        <div class="form-group" style="display:flex; align-items:center; gap:8px;">
          <input type="checkbox" id="remember" name="remember">
          <label for="remember" style="margin:0; font-weight:500;">Remember me</label>
        </div>
        <button type="submit" class="btn-submit"><i class="fa-solid fa-right-to-bracket"></i> Sign In to Pharmacy Dashboard</button>
      </form>

      <div class="demo-note">
        <strong>Principal / Admin:</strong> <code>admin@pimrbhopal.ac.in</code><br>
        <strong>Password:</strong> <code>password</code>
      </div>

      <a href="{{ route('home') }}" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to Public Website</a>
    </div>
  </div>
</body>
</html>
