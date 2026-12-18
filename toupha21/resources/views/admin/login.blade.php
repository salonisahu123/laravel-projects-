<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Portal Login | Taupha Boutique</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/lucide@latest/dist/umd/lucide.js"></script>
  <style>
    :root {
      --primary-red: #E30613;
      --charcoal: #1E293B;
      --accent-gold: #D4AC0D;
    }
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
      background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
      color: #334155;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .login-card {
      background: #FFFFFF;
      width: 100%;
      max-width: 440px;
      border-radius: 16px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.25);
      padding: 40px 35px;
      position: relative;
      overflow: hidden;
    }
    .login-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 5px;
      background: linear-gradient(90deg, var(--primary-red) 0%, var(--accent-gold) 100%);
    }
    .brand-header {
      text-align: center;
      margin-bottom: 28px;
    }
    .brand-header img {
      height: 48px;
      margin-bottom: 12px;
    }
    .brand-title {
      font-size: 20px;
      font-weight: 700;
      color: var(--charcoal);
    }
    .brand-subtitle {
      font-size: 13px;
      color: #64748B;
      margin-top: 4px;
    }
    .form-group {
      margin-bottom: 18px;
    }
    .form-group label {
      display: block;
      font-size: 12.5px;
      font-weight: 600;
      color: #334155;
      margin-bottom: 6px;
    }
    .input-wrapper {
      position: relative;
      display: flex;
      align-items: center;
    }
    .input-wrapper i {
      position: absolute;
      left: 14px;
      color: #94A3B8;
      width: 16px;
      height: 16px;
    }
    .form-control {
      width: 100%;
      padding: 12px 14px 12px 42px;
      border: 1px solid #CBD5E1;
      border-radius: 8px;
      font-size: 14px;
      outline: none;
      transition: all 0.2s;
    }
    .form-control:focus {
      border-color: var(--primary-red);
      box-shadow: 0 0 0 3px rgba(227, 6, 19, 0.12);
    }
    .btn-login {
      width: 100%;
      background: var(--primary-red);
      color: #FFFFFF;
      padding: 13px;
      border: none;
      border-radius: 8px;
      font-size: 14.5px;
      font-weight: 700;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      box-shadow: 0 4px 14px rgba(227, 6, 19, 0.3);
      transition: all 0.2s;
      margin-top: 10px;
    }
    .btn-login:hover {
      background: #C50510;
      transform: translateY(-1px);
    }
    .alert-error {
      background: #FEF2F2;
      color: #991B1B;
      border: 1px solid #FECACA;
      padding: 10px 14px;
      border-radius: 8px;
      font-size: 13px;
      margin-bottom: 18px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .demo-credentials-box {
      margin-top: 24px;
      background: #F8FAFC;
      border: 1px dashed #CBD5E1;
      border-radius: 8px;
      padding: 12px 14px;
      font-size: 12px;
      color: #475569;
    }
    .demo-credentials-box strong {
      color: #1E293B;
      display: block;
      margin-bottom: 4px;
    }
    .demo-credentials-box code {
      background: #E2E8F0;
      padding: 2px 6px;
      border-radius: 4px;
      color: #0F172A;
      font-family: monospace;
      font-size: 11.5px;
    }
  </style>
</head>
<body>

  <div class="login-card">
    <div class="brand-header">
      <img src="{{ asset('logo.svg') }}" alt="Taupha Logo">
      <h1 class="brand-title">Admin Leads Portal</h1>
      <p class="brand-subtitle">Login to manage customer inquiries and quotes</p>
    </div>

    @if ($errors->any())
      <div class="alert-error">
        <i data-lucide="alert-circle" style="width: 16px; height: 16px;"></i>
        {{ $errors->first() }}
      </div>
    @endif

    @if (session('info'))
      <div style="background: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 18px;">
        {{ session('info') }}
      </div>
    @endif

    <form action="{{ route('admin.login.submit') }}" method="POST">
      @csrf
      
      <div class="form-group">
        <label for="email">Admin Email Address</label>
        <div class="input-wrapper">
          <i data-lucide="mail"></i>
          <input type="email" id="email" name="email" class="form-control" required placeholder="admin@taupha.com" value="{{ old('email', 'admin@taupha.com') }}">
        </div>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <div class="input-wrapper">
          <i data-lucide="lock"></i>
          <input type="password" id="password" name="password" class="form-control" required placeholder="Enter password" value="admin123">
        </div>
      </div>

      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; font-size: 13px;">
        <label style="display: flex; align-items: center; gap: 6px; cursor: pointer; color: #64748B;">
          <input type="checkbox" name="remember" checked style="accent-color: var(--primary-red);"> Remember me
        </label>
        <a href="{{ url('/') }}" style="color: #64748B; text-decoration: none;">&larr; Back to store</a>
      </div>

      <button type="submit" class="btn-login">
        <i data-lucide="log-in" style="width: 16px; height: 16px;"></i> Sign In to Dashboard
      </button>

      <div class="demo-credentials-box">
        <strong>Default Admin Login:</strong>
        <div>Email: <code>admin@taupha.com</code></div>
        <div style="margin-top: 3px;">Password: <code>admin123</code></div>
      </div>
    </form>
  </div>

  <script>
    if (window.lucide) {
      lucide.createIcons();
    }
  </script>
</body>
</html>
