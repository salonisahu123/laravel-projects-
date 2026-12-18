@extends('frontend.layouts.app')

@section('title', 'Job Seeker Login | INSIGHT by HARSH')

@push('css')
<link rel="preconnect"
      href="https://fonts.googleapis.com">

<link rel="preconnect"
      href="https://fonts.gstatic.com"
      crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600;700;800&display=swap"
      rel="stylesheet">

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet"
      href="{{ asset('frontend/css/login.css') }}?v={{ time() }}">
@endpush

@section('content')

<div class="social-strip">

    <a href="javascript:void(0)">
        <i class="fa-brands fa-instagram"></i>
    </a>

    <a href="javascript:void(0)">
        <i class="fa-solid fa-envelope"></i>
    </a>

    <a href="javascript:void(0)">
        <i class="fa-brands fa-linkedin-in"></i>
    </a>

    <a href="javascript:void(0)">
        <i class="fa-solid fa-phone"></i>
    </a>

</div>

<main class="login-page">

    <section class="login-left">

        <div class="pill-wrap">

            <span class="pill">
                Hotel Jobs
            </span>

            <span class="pill">
                Career Opportunities
            </span>

            <span class="pill">
                Recruiter Connect
            </span>

        </div>

        <div class="left-content">

            <h1 class="hero-title">

                Welcome back to your

                <span class="gold">
                    hospitality career
                </span>

                <span class="last">
                    desk.
                </span>

            </h1>

            <p class="hero-subtitle">
                Sign in to explore hotel jobs, apply to suitable openings,
                and track your applications from one professional dashboard.
            </p>

            <div class="small-line"></div>

        </div>

        <div class="footer-text">
            Hotels · Resorts · Restaurants
        </div>

    </section>

    <section class="login-right">

        <div class="login-box">

            <h2 class="login-title">
                Sign in
            </h2>

            <p class="login-subtitle">
                Continue with Google to apply for jobs.
            </p>

            @if(session('error'))

                <div class="alert alert-error">
                    {{ session('error') }}
                </div>

            @endif

            @if(session('success'))

                <div class="alert alert-success">
                    {{ session('success') }}
                </div>

            @endif

            <a href="{{ route('job-seeker.google.redirect') }}"
               class="google-btn">

                <svg viewBox="0 0 48 48">

                    <path fill="#EA4335"
                          d="M24 9.5c3.54 0 6.72 1.22 9.22 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>

                    <path fill="#4285F4"
                          d="M46.5 24.5c0-1.64-.15-3.22-.42-4.75H24v8.98h12.62c-.54 2.9-2.18 5.36-4.66 7.01l7.19 5.58C43.35 37.45 46.5 31.73 46.5 24.5z"/>

                    <path fill="#FBBC05"
                          d="M10.54 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.93 16.48 0 20.12 0 24s.93 7.52 2.56 10.78l7.98-6.19z"/>

                    <path fill="#34A853"
                          d="M24 48c6.47 0 11.9-2.13 15.87-5.79l-7.19-5.58c-2 1.35-4.56 2.14-8.68 2.14-6.26 0-11.57-4.22-13.46-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>

                </svg>

                Continue with Google

            </a>

            <p class="google-note">

                New here?

                <strong>
                    Continue with Google
                </strong>

                will automatically create your job seeker account.

            </p>

            <div class="privacy-note">

                <i class="fa-solid fa-shield-halved"></i>

                We use your Google account only for secure login
                and job application access.

            </div>

        </div>

    </section>

</main>

<div class="chat-help">

    <div class="chat-label">
        💡 How can we help you?
    </div>

    <div class="chat-circle">
        <i class="fa-solid fa-message"></i>
    </div>

</div>

@endsection