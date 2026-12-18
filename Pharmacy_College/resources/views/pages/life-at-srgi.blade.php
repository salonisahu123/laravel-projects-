@extends('layouts.app')

@section('title', 'Life at SRGI | SR Group of Institutions')
@section('meta_description', 'Experience campus life at SRGI through Panache, student facilities, and everyday campus moments.')
@section('meta_keywords', 'Life at SRGI, Panache, SRGI Campus, Hostel, Cafeteria, Library')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/life-at-srgi.css') }}?v={{ filemtime(public_path('css/life-at-srgi.css')) }}">
@endpush

@section('content')
@php
    $lifeSettings = $siteSettings ?? [];
    $cmsLifePhotos = ($cmsBlocks['life_gallery'] ?? collect());
    $defaultGalleryPhotos = [
        ['src' => asset('assets/efe at SRGI/Photo Gallery.jpg'), 'caption' => 'Photo Gallery'],
        ['src' => asset('assets/efe at SRGI/Lab.jpg'), 'caption' => 'Lab'],
        ['src' => asset('assets/efe at SRGI/694fde4c2fce3.jpg'), 'caption' => 'Photo Gallery'],
        ['src' => asset('assets/efe at SRGI/694fddf4ef6dd.jpg'), 'caption' => 'Photo Gallery'],
        ['src' => asset('assets/efe at SRGI/694fdde312cb0.jpg'), 'caption' => 'Photo Gallery'],
        ['src' => asset('assets/efe at SRGI/694fdf4a412b2.jpg'), 'caption' => 'Gym'],
        ['src' => asset('assets/efe at SRGI/694fcf7e0ef62.jpg'), 'caption' => 'Library'],
        ['src' => asset('assets/efe at SRGI/694fd6ee4983f.jpg'), 'caption' => 'Common Room'],
        ['src' => asset('assets/efe at SRGI/692008c47d6dd.jpg'), 'caption' => 'Cafeteria'],
        ['src' => asset('assets/efe at SRGI/694fdc63979b9.jpg'), 'caption' => 'Students'],
        ['src' => asset('assets/efe at SRGI/694fd2fca2202.jpeg'), 'caption' => 'Hostel'],
        ['src' => asset('assets/efe at SRGI/694fdf29b36a6.jpeg'), 'caption' => 'Transport'],
        ['src' => asset('assets/efe at SRGI/694fda668c5e0.jpg'), 'caption' => 'Smart Class'],
        ['src' => asset('assets/efe at SRGI/694fd5dbb009d.jpg'), 'caption' => 'Program'],
    ];
    $galleryPhotos = $cmsLifePhotos->isNotEmpty()
        ? $cmsLifePhotos->map(function ($item): array {
            $raw = trim((string) ($item->image_url ?? ''));
            $src = str_starts_with($raw, 'http')
                ? $raw
                : asset($raw !== '' ? ltrim($raw, '/') : 'assets/efe at SRGI/Photo Gallery.jpg');

            return [
                'src' => $src,
                'caption' => $item->title ?: 'Campus Moment',
            ];
        })->values()->all()
        : $defaultGalleryPhotos;
@endphp

<main class="life-at-srgi-page">
    <section class="srgi-hero" style="--hero-bg: url('{{ asset('assets/efe at SRGI/694fd2fca2202.jpeg') }}');">
        <div class="srgi-hero__container">
            <nav class="srgi-breadcrumb" aria-label="Breadcrumb">
                <a href="/">Home</a>
                <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                <span>Life at SRGI</span>
            </nav>

            <span class="srgi-hero__eyebrow">{{ $lifeSettings['life_hero_eyebrow'] ?? 'Experience Learning Beyond Classrooms' }}</span>
            <h1 class="srgi-hero__title">{{ $lifeSettings['life_hero_title'] ?? 'Life at SRGI' }}</h1>
        </div>
    </section>

    <section class="srgi-campus-life" id="campus-life">
        <div class="srgi-container">
            <header class="srgi-section-heading">
                <span class="srgi-section-label">{{ $lifeSettings['life_section_label'] ?? 'Campus Life at SRGI' }}</span>
                <h2 class="srgi-section-title">{{ $lifeSettings['life_section_title'] ?? 'A Journey Beyond Classrooms' }}</h2>
                <p class="srgi-section-description">
                    {{ $lifeSettings['life_section_description'] ?? 'At SRGI, student life is a vibrant fusion of academic rigor, cultural richness and personal growth. From exciting festivals to focused library hours, every corner of the campus creates an experience that is enriching, dynamic and memorable.' }}
                </p>
            </header>

            <article class="srgi-panache">
                <div class="srgi-panache__content">
                    <div class="srgi-feature-heading">
                        <span class="srgi-feature-icon" aria-hidden="true">
                            <i class="fa-solid fa-star"></i>
                        </span>
                        <div>
                            <p>Flagship Annual Celebration</p>
                            <h2>{{ $lifeSettings['life_panache_title'] ?? 'PANACHE – Techno-Cultural & Management Fest' }}</h2>
                        </div>
                    </div>

                    <p class="srgi-panache__intro">
                        {{ $lifeSettings['life_panache_intro'] ?? 'Every spring, the SRGI campus comes alive with Panache—our flagship annual fest celebrating talent, creativity and innovation. With a legacy spanning over 18 years, Panache is the heartbeat of campus life, attracting participation from institutions across the region.' }}
                    </p>

                    <div class="srgi-event-grid">
                        <div class="srgi-event-box">
                            <h3><i class="fa-solid fa-masks-theater" aria-hidden="true"></i> Cultural Highlights</h3>
                            <ul class="srgi-list">
                                <li>Tanz n Twist – Dance Competition</li>
                                <li>Sur Sangram – Singing Contest</li>
                                <li>Persona – Personality Showcase</li>
                            </ul>
                        </div>

                        <div class="srgi-event-box">
                            <h3><i class="fa-solid fa-microchip" aria-hidden="true"></i> Tech &amp; Management</h3>
                            <ul class="srgi-list">
                                <li>Robotics and Technical Challenges</li>
                                <li>Business Quiz</li>
                                <li>Vyapaar Mantra</li>
                                <li>Machinist – Real-world Problem-solving</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <aside class="srgi-panache__side">
                    <div class="srgi-highlight-card">
                        <span class="srgi-highlight-card__icon" aria-hidden="true">
                            <i class="fa-solid fa-music"></i>
                        </span>
                        <h3>Unforgettable Star Nights</h3>
                        <p>
                            Live performances by celebrated artists fill the campus with energy and create memories
                            that students cherish for a lifetime.
                        </p>
                        <p class="srgi-highlight-card__quote">
                            Panache is more than a festival—it is a celebration of passion, leadership and lifelong friendships.
                        </p>
                    </div>
                </aside>
            </article>

            <div class="srgi-facility-grid">
                <article class="srgi-facility-card srgi-facility-card--blue">
                    <div class="srgi-card-head">
                        <span class="srgi-card-icon" aria-hidden="true"><i class="fa-solid fa-building-user"></i></span>
                        <div>
                            <h3 class="srgi-card-title">Hostel &amp; Dining</h3>
                            <p class="srgi-card-subtitle">Comfortable Living, Holistic Well-being</p>
                        </div>
                    </div>
                    <p class="srgi-card-text">
                        Separate and secure hostel facilities for boys and girls provide a welcoming environment that feels like home.
                    </p>
                    <h4 class="srgi-mini-title">Accommodation</h4>
                    <ul class="srgi-list">
                        <li>Spacious double and triple occupancy rooms</li>
                        <li>AC and air-cooled accommodation options</li>
                        <li>Bed, study table and wardrobe included</li>
                    </ul>
                    <h4 class="srgi-mini-title">Dining &amp; Facilities</h4>
                    <ul class="srgi-list">
                        <li>Nutritious, professionally curated mess menu</li>
                        <li>24×7 Wi-Fi and power backup</li>
                        <li>On-call medical assistance and first-aid</li>
                        <li>Laundry, modern gym and health club</li>
                        <li>Indoor and outdoor recreation facilities</li>
                    </ul>
                </article>

                <article class="srgi-facility-card srgi-facility-card--orange">
                    <div class="srgi-card-head">
                        <span class="srgi-card-icon" aria-hidden="true"><i class="fa-solid fa-mug-hot"></i></span>
                        <div>
                            <h3 class="srgi-card-title">Cafeteria</h3>
                            <p class="srgi-card-subtitle">The Pulse of Student Social Life</p>
                        </div>
                    </div>
                    <p class="srgi-card-text">
                        More than a dining space, the SRGI cafeteria is where ideas brew over coffee and friendships blossom over shared meals.
                    </p>
                    <ul class="srgi-list">
                        <li>Wide variety of hygienic and delicious food</li>
                        <li>Comfortable ambience for group study and hangouts</li>
                        <li>Frequently refreshed, student-favourite menu</li>
                    </ul>
                    <p class="srgi-card-note">
                        The perfect place to relax, recharge and reconnect during a busy campus day.
                    </p>
                </article>

                <article class="srgi-facility-card srgi-facility-card--green">
                    <div class="srgi-card-head">
                        <span class="srgi-card-icon" aria-hidden="true"><i class="fa-solid fa-book-open-reader"></i></span>
                        <div>
                            <h3 class="srgi-card-title">Central Library</h3>
                            <p class="srgi-card-subtitle">A Gateway to Knowledge</p>
                        </div>
                    </div>
                    <p class="srgi-card-text">
                        The Central Library is a hub of learning, offering an extensive collection of academic and reference material across disciplines.
                    </p>
                    <ul class="srgi-list">
                        <li>50,000+ books, journals and periodicals</li>
                        <li>Digital library with e-books and databases</li>
                        <li>Quiet reading zones and group study spaces</li>
                        <li>Supportive staff for research guidance</li>
                    </ul>
                    <p class="srgi-card-note">
                        From research to self-study, the library supports every learner's academic journey.
                    </p>
                </article>
            </div>

            <div class="srgi-facility-grid srgi-facility-grid--two">
                <article class="srgi-facility-card srgi-facility-card--purple">
                    <div class="srgi-card-head">
                        <span class="srgi-card-icon" aria-hidden="true"><i class="fa-solid fa-flask"></i></span>
                        <div>
                            <h3 class="srgi-card-title">Advanced Laboratories</h3>
                            <p class="srgi-card-subtitle">Bridging Theory and Application</p>
                        </div>
                    </div>
                    <p class="srgi-card-text">
                        SRGI's cutting-edge laboratories allow students to transform concepts into practical skills through experimentation and hands-on learning.
                    </p>
                    <h4 class="srgi-mini-title">Specialized Labs</h4>
                    <div class="srgi-chip-list">
                        <span class="srgi-chip">Computer Science</span>
                        <span class="srgi-chip">Mechanical Engineering</span>
                        <span class="srgi-chip">Civil Engineering</span>
                        <span class="srgi-chip">Electrical Engineering</span>
                        <span class="srgi-chip">Pharmacy</span>
                        <span class="srgi-chip">Agriculture</span>
                    </div>
                    <ul class="srgi-list">
                        <li>Modern tools and industry-relevant software</li>
                        <li>Regular workshops and practical sessions</li>
                        <li>Expert supervision focused on safety and skill development</li>
                    </ul>
                    <p class="srgi-card-note">
                        SRGI laboratories empower students to experiment, innovate and transform ideas into reality.
                    </p>
                </article>

                <article class="srgi-facility-card srgi-facility-card--teal">
                    <div class="srgi-card-head">
                        <span class="srgi-card-icon" aria-hidden="true"><i class="fa-solid fa-compass"></i></span>
                        <div>
                            <h3 class="srgi-card-title">Additional Campus Facilities</h3>
                            <p class="srgi-card-subtitle">Supporting Every Step of Your Journey</p>
                        </div>
                    </div>
                    <p class="srgi-card-text">
                        Thoughtfully planned facilities make everyday campus life more convenient, connected and productive.
                    </p>
                    <ul class="srgi-list srgi-list--icons">
                        <li><i class="fa-solid fa-indian-rupee-sign" aria-hidden="true"></i> 24×7 ATM for smooth on-campus banking</li>
                        <li><i class="fa-solid fa-bus" aria-hidden="true"></i> Transport services covering Jhansi and nearby areas</li>
                        <li><i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i> Modern seminar halls for lectures, workshops and training</li>
                        <li><i class="fa-solid fa-shield-heart" aria-hidden="true"></i> Safe, student-friendly and well-managed campus environment</li>
                    </ul>
                    <p class="srgi-card-note">
                        At SRGI, campus life is not only about education—it is about personal and professional evolution.
                    </p>
                </article>
            </div>

            <div class="srgi-cta">
                <div class="srgi-cta__content">
                    <span class="srgi-cta__label">{{ $lifeSettings['life_cta_label'] ?? 'Learn • Explore • Grow' }}</span>
                    <h2>{{ $lifeSettings['life_cta_title'] ?? 'SRGI – A Campus Where Futures Take Shape' }}</h2>
                    <p>
                        {{ $lifeSettings['life_cta_description'] ?? 'Every experience at SRGI is designed to empower students academically, socially and professionally for a bright, confident and fulfilling future.' }}
                    </p>
                </div>
                <span class="srgi-cta__icon" aria-hidden="true"><i class="fa-solid fa-graduation-cap"></i></span>
            </div>
        </div>
    </section>

    <section class="srgi-gallery-section" aria-labelledby="srgi-gallery-title">
        <div class="srgi-container">
            <div class="srgi-gallery-heading">
                <div class="srgi-gallery-heading__content">
                    <span class="srgi-section-label">{{ $lifeSettings['life_gallery_label'] ?? 'Campus Moments' }}</span>
                    <h2 class="srgi-section-title" id="srgi-gallery-title">{{ $lifeSettings['life_gallery_title'] ?? 'Explore Life at SRGI' }}</h2>
                    <p class="srgi-section-description">
                        {{ $lifeSettings['life_gallery_description'] ?? 'A glimpse into the events, facilities, activities and everyday experiences that make our campus vibrant.' }}
                    </p>
                </div>
                <div class="srgi-gallery-count">
                    <i class="fa-regular fa-images" aria-hidden="true"></i>
                    {{ count($galleryPhotos) }} Photos
                </div>
            </div>

            <div class="srgi-gallery-grid" id="srgiGallery">
                @foreach ($galleryPhotos as $index => $photo)
                    <button
                        type="button"
                        class="srgi-gallery-item"
                        data-gallery-index="{{ $index }}"
                        data-image="{{ $photo['src'] }}"
                        data-caption="{{ $photo['caption'] }}"
                        aria-label="View {{ $photo['caption'] }} image"
                    >
                        <img
                            src="{{ $photo['src'] }}"
                            alt="{{ $photo['caption'] }}"
                            loading="lazy"
                            decoding="async"
                        >
                        <span class="srgi-gallery-item__meta">
                            <span class="srgi-gallery-item__title">{{ $photo['caption'] }}</span>
                            <span class="srgi-gallery-item__view" aria-hidden="true">
                                <i class="fa-solid fa-expand"></i>
                            </span>
                        </span>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    <div class="srgi-lightbox" id="srgiLightbox" role="dialog" aria-modal="true" aria-label="Campus image preview" aria-hidden="true">
        <div class="srgi-lightbox__dialog">
            <div class="srgi-lightbox__image-wrap">
                <img class="srgi-lightbox__image" id="srgiLightboxImage" src="" alt="">
                <button type="button" class="srgi-lightbox__close" id="srgiLightboxClose" aria-label="Close image preview">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
                <button type="button" class="srgi-lightbox__nav srgi-lightbox__prev" id="srgiLightboxPrev" aria-label="Previous image">
                    <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                </button>
                <button type="button" class="srgi-lightbox__nav srgi-lightbox__next" id="srgiLightboxNext" aria-label="Next image">
                    <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                </button>
            </div>
            <div class="srgi-lightbox__caption" id="srgiLightboxCaption"></div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const page = document.querySelector('.life-at-srgi-page');
        const galleryItems = Array.from(page.querySelectorAll('.srgi-gallery-item'));
        const lightbox = page.querySelector('#srgiLightbox');
        const lightboxImage = page.querySelector('#srgiLightboxImage');
        const lightboxCaption = page.querySelector('#srgiLightboxCaption');
        const closeButton = page.querySelector('#srgiLightboxClose');
        const prevButton = page.querySelector('#srgiLightboxPrev');
        const nextButton = page.querySelector('#srgiLightboxNext');

        let currentIndex = 0;
        let lastFocusedElement = null;

        function updateLightbox(index) {
            currentIndex = (index + galleryItems.length) % galleryItems.length;
            const selectedItem = galleryItems[currentIndex];
            const caption = selectedItem.dataset.caption || 'Life at SRGI';

            lightboxImage.src = selectedItem.dataset.image;
            lightboxImage.alt = caption;
            lightboxCaption.textContent = `${caption} • ${currentIndex + 1} / ${galleryItems.length}`;
        }

        function openLightbox(index) {
            lastFocusedElement = document.activeElement;
            updateLightbox(index);
            lightbox.classList.add('is-open');
            lightbox.setAttribute('aria-hidden', 'false');
            document.body.classList.add('srgi-modal-open');
            closeButton.focus();
        }

        function closeLightbox() {
            lightbox.classList.remove('is-open');
            lightbox.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('srgi-modal-open');
            lightboxImage.src = '';

            if (lastFocusedElement) {
                lastFocusedElement.focus();
            }
        }

        galleryItems.forEach(function (item, index) {
            item.addEventListener('click', function () {
                openLightbox(index);
            });
        });

        closeButton.addEventListener('click', closeLightbox);
        prevButton.addEventListener('click', function () {
            updateLightbox(currentIndex - 1);
        });
        nextButton.addEventListener('click', function () {
            updateLightbox(currentIndex + 1);
        });

        lightbox.addEventListener('click', function (event) {
            if (event.target === lightbox) {
                closeLightbox();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (!lightbox.classList.contains('is-open')) {
                return;
            }

            if (event.key === 'Escape') {
                closeLightbox();
            } else if (event.key === 'ArrowLeft') {
                updateLightbox(currentIndex - 1);
            } else if (event.key === 'ArrowRight') {
                updateLightbox(currentIndex + 1);
            }
        });
    });
</script>
@endpush
