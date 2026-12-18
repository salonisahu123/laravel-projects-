<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    {{-- Base CSS --}}
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/typicons/typicons.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/css/vendor.bundle.base.css') }}">

    {{-- Theme CSS --}}
    <link rel="stylesheet" href="{{ asset('admin/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/css/custom.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/css/login.css') }}">


    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700;800&family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    {{-- Icons --}}
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    {{-- Favicon --}}
    <link rel="shortcut icon" href="{{ asset('admin/assets/images/favicon.ico') }}" />

    @stack('styles')
</head>

<body>

    <div class="container-scroller">

        <div class="container-fluid page-body-wrapper full-page-wrapper p-0">

            @yield('content')

        </div>

    </div>

    {{-- Base JS --}}
    <script src="{{ asset('admin/assets/vendors/js/vendor.bundle.base.js') }}"></script>

    {{-- Theme JS --}}
    <script src="{{ asset('admin/assets/js/off-canvas.js') }}"></script>
    <script src="{{ asset('admin/assets/js/hoverable-collapse.js') }}"></script>
    <script src="{{ asset('admin/assets/js/template.js') }}"></script>
    <script src="{{ asset('admin/assets/js/settings.js') }}"></script>
    <script src="{{ asset('admin/assets/js/todolist.js') }}"></script>

    {{-- SweetAlert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: @json(session('success')),
                confirmButtonColor: '#1a3d26'
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: @json(session('error')),
                confirmButtonColor: '#1a3d26'
            });
        </script>
    @endif

    <script>
    function togglePassword() {

        let password = document.getElementById("password");
        let eyeIcon = document.getElementById("eyeIcon");

        if (password.type === "password") {

            password.type = "text";
            eyeIcon.classList.remove("typcn-eye-outline");
            eyeIcon.classList.add("typcn-eye");

        } else {

            password.type = "password";
            eyeIcon.classList.remove("typcn-eye");
            eyeIcon.classList.add("typcn-eye-outline");
        }
    }
    </script>

    @stack('scripts')

</body>
</html>