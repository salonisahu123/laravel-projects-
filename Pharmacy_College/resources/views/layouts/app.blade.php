<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'SR Group of Institutions (College of Pharmacy), Jhansi | Approved by PCI, Affiliated to AKTU & BTE')</title>

  <meta name="description" content="@yield('meta_description', 'Official website of SR Group of Institutions (College of Pharmacy), Jhansi. Approved by PCI, affiliated to AKTU and BTE, Lucknow. Offering D.Pharm, B.Pharm, and M.Pharm in Pharmaceutics.')">
  <meta name="keywords" content="@yield('meta_keywords', 'SRGI Pharmacy, College of Pharmacy Jhansi, D.Pharm Jhansi, B.Pharm Jhansi, M.Pharm Jhansi, PCI Approved Pharmacy College')">

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- Stylesheets & Favicon -->
  <link rel="icon" type="image/png" href="{{ asset('assets/pharmacy_logo.png') }}">
  <link rel="stylesheet" href="{{ asset('css/design-tokens.css') }}?v={{ filemtime(public_path('css/design-tokens.css')) }}">
  <link rel="stylesheet" href="{{ asset('style.css') }}?v={{ filemtime(public_path('style.css')) }}">
  @stack('styles')
  <link rel="stylesheet" href="{{ asset('css/typography-unified.css') }}?v={{ filemtime(public_path('css/typography-unified.css')) }}">
  <link rel="stylesheet" href="{{ asset('css/industry-icons.css') }}?v={{ filemtime(public_path('css/industry-icons.css')) }}">
</head>

<body>
  @include('partials.header')
  @include('partials.enquiry-modal')

  @yield('content')

  @include('partials.footer')

  <script src="{{ asset('app.js') }}"></script>
  <script defer src="{{ asset('vendor/lucide/lucide.min.js') }}?v={{ filemtime(public_path('vendor/lucide/lucide.min.js')) }}"></script>
  <script defer src="{{ asset('js/industry-icons.js') }}?v={{ filemtime(public_path('js/industry-icons.js')) }}"></script>
  @stack('scripts')
</body>

</html>
