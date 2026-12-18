<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Insight by Harsh | Hospitality Investment Advisory')</title>

    <meta name="description" content="India's Most Trusted Hospitality Intelligence Platform. We simplify hospitality investments, MP Tourism Policy 2025/2026 benefits, and project feasibility.">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Inter:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Main Stylesheet --}}
    <!--<link rel="stylesheet" href="{{ asset('frontend/css/vendor-registration.css') }}">-->
    <link rel="stylesheet"
      href="{{ asset('frontend/css/vendor-registration.css') }}?v={{ filemtime(public_path('frontend/css/vendor-registration.css')) }}">
    
    {{-- Toaster Css --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    @stack('css')
</head>

<body>

    {{-- Header --}}
    @include('frontend.partials.header')

    {{-- Page Content --}}
    <main class="main-content" id="home">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('frontend.partials.footer')

    {{-- Lottie CDN --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>

    {{-- Main JS --}}
    <!--<script src="{{ asset('frontend/js/vendor-registration.js') }}"></script>-->
    
    {{-- Toaster JS --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    
    @if(session('success'))
    <script>
        toastr.success(@json(session('success')));
    </script>
    @endif

    @stack('scripts')

    {{-- Live Image Preview Script --}}
    <script>
    document.addEventListener("change", function (e) {
        const input = e.target;
        if (input && input.type === "file" && (input.name === "image" || input.id === "image")) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (evt) {
                    const container = input.closest(".form-group, .core-field") || input.parentNode;
                    let previewImg = container.querySelector("#imagePreviewImg") || container.querySelector("img");
                    let previewWrapper = container.querySelector("#imagePreviewWrapper") || container.querySelector(".image-preview-wrapper");

                    if (!previewWrapper) {
                        previewWrapper = document.createElement("div");
                        previewWrapper.className = "image-preview-wrapper mt-2";
                        previewWrapper.id = "imagePreviewWrapper";
                        previewWrapper.innerHTML = `
                            <label class="d-block text-muted small mb-1" style="font-size: 11px; font-weight: 600; color: #666;">Image Preview:</label>
                            <img id="imagePreviewImg" src="${evt.target.result}" alt="Image Preview" style="max-width: 140px; max-height: 110px; object-fit: cover; border-radius: 10px; border: 2px solid #17362f; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                        `;
                        input.after(previewWrapper);
                    } else {
                        if (previewImg) {
                            previewImg.src = evt.target.result;
                        }
                        previewWrapper.style.display = "block";
                    }
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    });
    </script>

</body>
</html>