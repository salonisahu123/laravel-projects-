@extends('layouts.app')

@section('title', 'Student Clubs | SR Group of Institutions')
@section('meta_description', 'Explore the 29 student clubs at SRGI, covering technology, sports, arts, culture, service, and professional interests.')
@section('meta_keywords', 'SRGI Student Clubs, Student Activities, Clubs at SRGI, Campus Life')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/clubs.css') }}?v={{ filemtime(public_path('css/clubs.css')) }}">
@endpush

@section('content')
<main class="srgi-clubs-page">
    <section class="srgi-clubs-hero" aria-labelledby="srgi-clubs-title">
        <div class="srgi-clubs-hero__inner">
            <div class="srgi-clubs-hero__content">
                <p class="srgi-clubs-eyebrow"><i class="fa-solid fa-sparkles" aria-hidden="true"></i> Welcome to SRGI</p>
                <h1 id="srgi-clubs-title">Student Clubs</h1>
                <p class="srgi-clubs-hero__description">
                    Find your community, explore what inspires you, and make your campus life memorable.
                </p>
            </div>
            <div class="srgi-clubs-hero__stat" aria-label="{{ count($clubs) }} student clubs">
                <span class="srgi-clubs-hero__stat-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></span>
                <span><strong>{{ count($clubs) }}</strong><small>Student clubs</small></span>
            </div>
        </div>
    </section>

    <section class="srgi-clubs-directory" aria-labelledby="srgi-clubs-directory-title">
        <header class="srgi-clubs-directory__header">
            <div>
                <span class="srgi-clubs-section-label">Choose your community</span>
                <h2 id="srgi-clubs-directory-title">Explore the clubs</h2>
                <p>From technology and sports to arts and community service, find a place to grow your interests.</p>
            </div>
            <span class="srgi-clubs-directory__count">{{ count($clubs) }} communities</span>
        </header>

        <div class="srgi-clubs-grid">
            @foreach ($clubs as $club)
                <article class="srgi-club-card">
                    <div class="srgi-club-card__visual">
                        <span class="srgi-club-card__category">{{ $club->category }}</span>
                        <img
                            src="{{ asset($club->logo_path) }}"
                            alt="{{ $club->name }} logo"
                            width="108"
                            height="108"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                    <div class="srgi-club-card__details">
                        <h2>{{ $club->name }}</h2>
                        <a href="{{ route('page.clubs.show', ['slug' => $club->slug]) }}">
                            <span>Explore club</span>
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</main>
@endsection
