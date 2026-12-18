<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Page</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-inter overflow-hidden">

  <section class="flex justify-center relative min-h-screen">
    <!-- Background Image -->
    <img src="https://pagedone.io/asset/uploads/1702362010.png" 
         alt="gradient background image" 
         class="w-full h-full object-cover fixed inset-0">

    <!-- Form Container -->
    <div class="mx-auto w-full max-w-md sm:max-w-lg px-4 sm:px-6 lg:px-8 absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
      <!-- Logo -->
<img src="{{ asset('assets/images/login-logo.png') }}" 
     alt="pagedone logo" 
     class="mx-auto sm:mb-11 mb-6 object-cover w-100 sm:w-72">


      <!-- Card -->
      <div class="rounded-2xl bg-white shadow-xl w-full">
       <form action="{{ route('login') }}" method="POST" class="sm:p-11 p-6 mx-auto">
    @csrf
    <!-- Heading -->
    <div class="mb-8 sm:mb-11">
        <h1 class="text-gray-900 text-center font-manrope text-2xl sm:text-3xl font-bold leading-tight mb-2">
            JeevanSetu
        </h1>
        <p class="text-gray-500 text-center text-sm sm:text-base font-medium leading-6">
            Blood Bank Management Software
        </p>
    </div>

    <!-- Username (or Email) -->
    <input type="email" 
           name="email"
           class="w-full h-12 text-gray-900 placeholder:text-gray-400 text-base sm:text-lg font-normal leading-7 rounded-full border-gray-300 border shadow-sm focus:outline-none px-4 mb-6" 
           placeholder="Email" 
           required 
           value="{{ old('email') }}">

    @error('email')
        <span class="text-red-500 text-sm">{{ $message }}</span>
    @enderror

    <!-- Password -->
    <div class="relative w-full mb-6">
        <input type="password" 
               name="password"
               id="password"
               class="w-full h-12 text-gray-900 placeholder:text-gray-400 text-base sm:text-lg font-normal leading-7 rounded-full border-gray-300 border shadow-sm focus:outline-none px-4 pr-12" 
               placeholder="Password"
               required>

        <!-- Eye Icon -->
        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-4 flex items-center text-gray-500 hover:text-gray-700 focus:outline-none">
            <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
            <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.956 9.956 0 012.093-3.293M6.343 6.343A9.969 9.969 0 0112 5c4.477 0 8.268 2.943 9.542 7a9.956 9.956 0 01-1.285 2.419M9.88 9.88a3 3 0 104.24 4.24" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18" />
            </svg>
        </button>
    </div>

    @error('password')
        <span class="text-red-500 text-sm">{{ $message }}</span>
    @enderror

    <!-- Login Button -->
    <button type="submit" 
            class="w-full h-12 text-white text-center text-base font-semibold leading-6 rounded-full hover:bg-indigo-800 transition-all duration-700 bg-indigo-600 shadow-sm mb-8 sm:mb-11">
        Login
    </button>
</form>
      </div>
    </div>
  </section>
<script>
  function togglePassword() {
    const passwordInput = document.getElementById("password");
    const eyeOpen = document.getElementById("eyeOpen");
    const eyeClosed = document.getElementById("eyeClosed");

    if (passwordInput.type === "password") {
      passwordInput.type = "text";
      eyeOpen.classList.add("hidden");
      eyeClosed.classList.remove("hidden");
    } else {
      passwordInput.type = "password";
      eyeOpen.classList.remove("hidden");
      eyeClosed.classList.add("hidden");
    }
  }
</script>
</body>
</html>
