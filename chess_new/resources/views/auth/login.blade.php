<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Veerangna Chess Academy - Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    * {
      font-family: 'Poppins', sans-serif;
    }
    body {
      background: radial-gradient(circle at 20% 20%, #0f2027, #203a43, #2c5364);
      min-height: 100vh;
      overflow: hidden;
      display: flex;
      justify-content: center;
      align-items: center;
      color: #fff;
    }

    /* Animated background pattern */
    .chessboard-bg {
      position: fixed;
      inset: 0;
      z-index: 0;
      background-image: linear-gradient(90deg, rgba(255,255,255,0.06) 1px, transparent 1px),
                        linear-gradient(rgba(255,255,255,0.06) 1px, transparent 1px);
      background-size: 60px 60px;
      animation: moveBg 8s linear infinite;
      opacity: 0.15;
    }
    @keyframes moveBg {
      from {background-position: 0 0, 0 0;}
      to {background-position: 60px 60px, 60px 60px;}
    }

    .login-box {
      position: relative;
      z-index: 1;
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255,255,255,0.2);
      border-radius: 20px;
      padding: 50px 40px;
      box-shadow: 0 0 25px rgba(0,0,0,0.4);
      max-width: 420px;
      width: 100%;
      backdrop-filter: blur(12px);
      overflow: hidden;
    }

    .login-box::before {
      content: '';
      position: absolute;
      top: -50%; left: -50%;
      width: 200%; height: 200%;
      background: conic-gradient(from 0deg, #f5c06a, transparent 30%, #f5c06a 60%, transparent 100%);
      animation: rotate 8s linear infinite;
      opacity: 0.25;
      z-index: -1;
    }

    @keyframes rotate {
      to { transform: rotate(360deg); }
    }

    .chess-logo {
      text-align: center;
      font-size: 64px;
      color: #f5c06a;
      margin-bottom: 15px;
      animation: bounce 2s ease-in-out infinite;
    }

    @keyframes bounce {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }

    .login-box h2 {
      text-align: center;
      margin-bottom: 25px;
      font-weight: 700;
      color: #f5c06a;
    }

    .form-control {
      background-color: rgba(255,255,255,0.15);
      border: 1px solid rgba(255,255,255,0.3);
      color: #fff;
    }

    .form-control::placeholder {
      color: rgba(255,255,255,0.6);
    }

    .form-control:focus {
      background-color: rgba(255,255,255,0.25);
      border-color: #f5c06a;
      box-shadow: 0 0 10px rgba(245,192,106,0.3);
    }

    .btn-login {
      background: linear-gradient(90deg, #f5c06a, #ffdd8f);
      border: none;
      color: #1f2937;
      font-weight: 600;
      transition: all 0.3s;
    }

    .btn-login:hover {
      transform: scale(1.05);
      box-shadow: 0 0 15px rgba(245,192,106,0.5);
    }

    .link-text {
      color: #f5c06a;
      text-decoration: none;
    }

    .link-text:hover {
      text-decoration: underline;
    }

    .footer-text {
      font-size: 0.9rem;
      text-align: center;
      margin-top: 10px;
      color: rgba(255,255,255,0.8);
    }
    .btn-center {
display: flex;
justify-content: center;
}

.custom-alert {
  background: rgba(255, 77, 77, 0.12);
  border: 1px solid rgba(255, 77, 77, 0.4);
  color: #ffd6d6;
  padding: 12px 16px;
  border-radius: 12px;
  margin-bottom: 20px;
  backdrop-filter: blur(8px);
  box-shadow: 0 0 15px rgba(255, 77, 77, 0.15);
  animation: fadeSlide 0.4s ease;
  font-size: 14px;
}

.custom-alert.success {
  background: rgba(72, 255, 128, 0.12);
  border: 1px solid rgba(72, 255, 128, 0.35);
  color: #d8ffe5;
  box-shadow: 0 0 15px rgba(72, 255, 128, 0.15);
}

.custom-alert ul {
  margin: 0;
  padding-left: 18px;
}

.custom-alert li {
  margin-bottom: 4px;
}

@keyframes fadeSlide {
  from {
    opacity: 0;
    transform: translateY(-12px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
  </style>
</head>
<body>
  <div class="chessboard-bg"></div>

  <div class="login-box">
    <div class="chess-logo">♛</div>
    <h2>Veerangna Chess Academy </h2>
   {{-- Session Error --}}
@if(session('error'))
    <div class="custom-alert">
        ⚠ {{ session('error') }}
    </div>
@endif

{{-- Validation Errors --}}
@if ($errors->any())
    <div class="custom-alert">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
    <form method="POST" action="{{ route('login.submit') }}" id="">
      @csrf
      <div class="mb-3">
        <label for="username" class="form-label">Username </label>
        <input type="text" id="email" name="email" class="form-control" placeholder="Enter your email" required>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required>
      </div>
      <div class="text-center">
        <button type="submit" class="btn btn-login w-50 py-2">Login</button>
      </div>
    </form>
    
  </div>
</body>
</html>
