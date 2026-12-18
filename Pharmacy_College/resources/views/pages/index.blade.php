@extends('layouts.app')

@section('title', 'SR Group of Institutions (College of Pharmacy), Jhansi | Approved by PCI, Affiliated to AKTU & BTE')
@section('meta_description', 'Official website of SR Group of Institutions (College of Pharmacy), Jhansi. Approved by PCI, affiliated to AKTU and BTE, Lucknow. Offering D.Pharm, B.Pharm, and M.Pharm in Pharmaceutics.')
@section('meta_keywords', 'SRGI Pharmacy, College of Pharmacy Jhansi, SR Group of Institutions Pharmacy, Jhansi, D.Pharm Jhansi, M.Pharm Jhansi, PCI Approved Pharmacy College, AKTU Pharmacy College Jhansi')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/home-cse.css') }}?v={{ filemtime(public_path('css/home-cse.css')) }}">
@endpush

@section('content')
<main class="home-cse-page">
  @php
    $homeSlidePhotos = [
      '/assets/Home%20page/banner_1.png',
      '/assets/Home%20page/banner_3.png',
      '/assets/Home%20page/campus_students.jpg',
    ];
    $coursePhotos = [
      '/assets/Home%20page/course_ug.webp',
      '/assets/Home%20page/course_tech.webp',
    ];
    $labPhotos = [
      '/assets/Home%20page/campus_smart_class.webp',
      '/assets/Home%20page/campus_cop.webp',
      '/assets/Home%20page/campus_srcops.webp',
      '/assets/Home%20page/campus_srcps.webp',
      '/assets/Home%20page/campus_library.webp',
      '/assets/Home%20page/campus_cse.webp',
    ];
    $campusLifePhotos = [
      '/assets/Home%20page/campus_gym.webp',
      '/assets/Home%20page/newsimg2.jpg',
      '/assets/Home%20page/campus_cop.webp',
      '/assets/Home%20page/campus_students.jpg',
      '/assets/Home%20page/event_yoga.jpeg',
      '/assets/Home%20page/campus_srcops.webp',
      '/assets/Home%20page/campus_library.webp',
      '/assets/Home%20page/campus_smart_class.webp',
    ];
  @endphp

  <!-- ==========================================================================
       1. HERO SLIDER BANNER SECTION (CSE UI Design + Pharmacy Content + Local Assets)
       ========================================================================== -->
  <div class="hero-slider">
    @forelse($heroBanners ?? [] as $slideIdx => $slide)
      @php
        $rawSlideImg = $slide->image_url;
        $isPlaceholderHero = empty($rawSlideImg) || in_array($rawSlideImg, [
          '/assets/pharmacy_campus_building.jpg',
          '/assets/pharmacy_lab_modern.jpg',
          '/assets/pharmacy_students_hero.jpg',
        ], true);
        $resolvedSlideImg = $isPlaceholderHero
          ? $homeSlidePhotos[$slideIdx % count($homeSlidePhotos)]
          : str_replace(' ', '%20', $rawSlideImg);
      @endphp
      <div class="slide {{ $slideIdx === 0 ? 'active' : '' }}" style="background-image: url('{{ $resolvedSlideImg }}');">
        <div class="slide-content">
          <p class="slide-subtitle">{{ $slide->subtitle }}</p>
          <h2 class="slide-title">{{ $slide->title }}</h2>
          @if($slide->description)
            <p class="slide-desc">{{ $slide->description }}</p>
          @endif
          @if($slide->features)
            <div class="slider-features">
              @foreach(array_filter(array_map('trim', explode(',', $slide->features))) as $feat)
                <div class="slider-feature-item"><i class="fa-solid fa-circle-check" style="color: var(--accent-yellow); margin-right: 5px;"></i> {{ $feat }}</div>
              @endforeach
            </div>
          @endif
          <div class="slide-actions" style="flex-wrap: wrap; gap: 10px;">
            @if($slide->primary_btn_label)
              <a class="btn btn-primary" href="{{ $slide->primary_btn_url ?: '/admissions' }}">{{ $slide->primary_btn_label }}</a>
            @endif
            <a class="btn btn-secondary" href="{{ route('page.downloads') }}">Download Brochure</a>
            @if($slide->secondary_btn_label)
              <a class="btn btn-outline" href="{{ $slide->secondary_btn_url ?: '/life-at-srgi' }}">{{ $slide->secondary_btn_label }}</a>
            @endif
            <a class="btn btn-outline" href="{{ route('page.contact') }}">Contact Admission</a>
          </div>
        </div>
      </div>
    @empty
      <div class="slide active" style="background-image: url('/assets/Home%20page/banner_1.png');">
        <div class="slide-content">
          <p class="slide-subtitle">Welcome to SRGI College of Pharmacy</p>
          <h2 class="slide-title">Shaping Future Pharmacists<br>Through Excellence in Education,<br>Research and Innovation</h2>
          <p class="slide-desc">SR Group of Institutions (College of Pharmacy), Jhansi is committed to delivering quality pharmaceutical education, advanced research, industry-oriented training, and holistic student development. We prepare competent healthcare professionals equipped to meet the evolving needs of the pharmaceutical and healthcare sectors.</p>
          <div class="slider-features">
            <div class="slider-feature-item"><i class="fa-solid fa-circle-check" style="color: var(--accent-yellow); margin-right: 5px;"></i> PCI Approved</div>
            <div class="slider-feature-item"><i class="fa-solid fa-circle-check" style="color: var(--accent-yellow); margin-right: 5px;"></i> 13+ Modern Labs</div>
            <div class="slider-feature-item"><i class="fa-solid fa-circle-check" style="color: var(--accent-yellow); margin-right: 5px;"></i> Experienced Faculty</div>
            <div class="slider-feature-item"><i class="fa-solid fa-circle-check" style="color: var(--accent-yellow); margin-right: 5px;"></i> 95%+ Placement Support</div>
            <div class="slider-feature-item"><i class="fa-solid fa-circle-check" style="color: var(--accent-yellow); margin-right: 5px;"></i> Hospital &amp; Plant Training</div>
          </div>
          <div class="slide-actions" style="flex-wrap: wrap; gap: 10px;">
            <a class="btn btn-primary" href="{{ route('page.admissions') }}">Apply Now</a>
            <a class="btn btn-secondary" href="{{ route('page.downloads') }}">Download Brochure</a>
            <a class="btn btn-outline" href="{{ route('page.life') }}">Explore Campus</a>
            <a class="btn btn-outline" href="{{ route('page.contact') }}">Contact Admission</a>
          </div>
        </div>
      </div>
    @endforelse

    <!-- Dot indicators -->
    <div class="slider-dots"></div>
  </div>

  <!-- ==========================================================================
       2. SCROLLING ANNOUNCEMENT NOTICE TICKER (CSE UI)
       ========================================================================== -->
  <div class="srgi-notice-wrapper">
    <div class="srgi-notice-container">
      <div class="srgi-notice-box">
        <div class="srgi-notice-tag">
          <i class="fa-solid fa-bullhorn"></i>
          <span>NOTICE</span>
        </div>
        <div class="srgi-notice-track">
          <div class="srgi-notice-content" id="ticker-content">
            @forelse($publicNotices ?? [] as $tickerNotice)
              <a href="{{ route('page.downloads') }}" class="srgi-notice-item ticker-item">
                <i class="fa-solid fa-circle-check"></i>
                <span class="srgi-notice-title">
                  {{ $tickerNotice->title }}
                  @if($tickerNotice->event_date)
                    ({{ \Carbon\Carbon::parse($tickerNotice->event_date)->format('d M Y') }})
                  @endif
                </span>
                <span class="srgi-new-pill">{{ strtoupper($tickerNotice->event_type ?? 'NEW') }}</span>
              </a>
            @empty
              <a href="{{ route('page.admissions') }}" class="srgi-notice-item ticker-item">
                <i class="fa-solid fa-circle-check"></i>
                <span class="srgi-notice-title">Admissions Open 2026-27 for D.Pharm, B.Pharm &amp; M.Pharm (Pharmaceutics). Approved by PCI &amp; Affiliated to AKTU.</span>
                <span class="srgi-new-pill">NEW</span>
              </a>
              <a href="{{ route('page.about') }}" class="srgi-notice-item ticker-item">
                <i class="fa-solid fa-circle-check"></i>
                <span class="srgi-notice-title">PCI Approval &amp; AKTU Affiliation inspection completed successfully for Academic Year 2026-27.</span>
                <span class="srgi-new-pill">VERIFIED</span>
              </a>
              <a href="{{ route('page.placement') }}" class="srgi-notice-item ticker-item">
                <i class="fa-solid fa-circle-check"></i>
                <span class="srgi-notice-title">Campus Placement Drive: Over 95% students placed across Sun Pharma, Cipla, Dr. Reddy's &amp; Lupin with packages up to ₹12.5 LPA.</span>
              </a>
            @endforelse
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ==========================================================================
       3. OUR STRENGTH IN NUMBERS SECTION (8 Counters - CSE UI + Pharmacy Data)
       ========================================================================== -->
  <section class="strength-numbers-section" id="strength-numbers">
    <div class="strength-numbers-container">
      <div class="strength-grid">
        <div class="strength-card">
          <div class="strength-icon"><i class="fa-solid fa-award"></i></div>
          <div class="strength-number-box">
            <span class="strength-number stat-number" data-target="18" data-suffix="+">18+</span>
          </div>
          <h4 class="strength-label">Years of Excellence</h4>
        </div>

        <div class="strength-card">
          <div class="strength-icon"><i class="fa-solid fa-user-graduate"></i></div>
          <div class="strength-number-box">
            <span class="strength-number stat-number" data-target="800" data-suffix="+">800+</span>
          </div>
          <h4 class="strength-label">Alumni</h4>
        </div>

        <div class="strength-card">
          <div class="strength-icon"><i class="fa-solid fa-users"></i></div>
          <div class="strength-number-box">
            <span class="strength-number stat-number" data-target="{{ ($stats['students'] ?? 0) ?: 1100 }}" data-suffix="+">{{ ($stats['students'] ?? 0) ?: 1100 }}+</span>
          </div>
          <h4 class="strength-label">Students</h4>
        </div>

        <div class="strength-card">
          <div class="strength-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
          <div class="strength-number-box">
            <span class="strength-number stat-number" data-target="{{ ($stats['faculty'] ?? 0) ?: 36 }}" data-suffix="+">{{ ($stats['faculty'] ?? 0) ?: 36 }}+</span>
          </div>
          <h4 class="strength-label">Faculty Members</h4>
        </div>

        <div class="strength-card">
          <div class="strength-icon"><i class="fa-solid fa-flask-vial"></i></div>
          <div class="strength-number-box">
            <span class="strength-number stat-number" data-target="{{ ($stats['labs'] ?? 0) ?: 13 }}" data-suffix="+">{{ ($stats['labs'] ?? 0) ?: 13 }}+</span>
          </div>
          <h4 class="strength-label">Laboratories</h4>
        </div>

        <div class="strength-card">
          <div class="strength-icon"><i class="fa-solid fa-book-open-reader"></i></div>
          <div class="strength-number-box">
            <span class="strength-number stat-number" data-target="{{ ($stats['books'] ?? 0) ?: 30 }}" data-suffix="+">{{ ($stats['books'] ?? 0) ?: 30 }}+</span>
          </div>
          <h4 class="strength-label">Research Publications &amp; Titles</h4>
        </div>

        <div class="strength-card">
          <div class="strength-icon"><i class="fa-solid fa-certificate"></i></div>
          <div class="strength-number-box">
            <span class="strength-number stat-number" data-target="20" data-suffix="+">20+</span>
          </div>
          <h4 class="strength-label">Patents</h4>
        </div>

        <div class="strength-card">
          <div class="strength-icon"><i class="fa-solid fa-handshake"></i></div>
          <div class="strength-number-box">
            <span class="strength-number stat-number" data-target="10" data-suffix="+">10+</span>
          </div>
          <h4 class="strength-label">Industry Collaborations</h4>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       4. ABOUT US SECTION (.bg-hero CSE UI + Pharmacy Content + srgi3.png)
       ========================================================================== -->
  <div class="bg-hero" style="background: url('/assets/Home%20page/srgi3.png') center/cover no-repeat;">
    <div class="bg-wrap">
      <div class="bg-text">
        <h2 class="bg-title">{{ $siteSettings['about_heading'] ?? 'About SRGI College of Pharmacy' }}</h2>
        <p class="bg-para">
          {{ $siteSettings['about_para_1'] ?? 'The College of Pharmacy at SR Group of Institutions, Jhansi is dedicated to developing competent pharmacy professionals through quality education, practical training, ethical values, and research-driven learning. The institution provides a dynamic academic environment supported by experienced faculty, modern laboratories, digital learning resources, and strong industry interaction.' }}
        </p>
        <p class="bg-para">
          {{ $siteSettings['about_para_2'] ?? 'Our academic programs are carefully designed to build scientific knowledge, professional skills, critical thinking, and leadership qualities among students. Equal emphasis is placed on classroom teaching, laboratory practice, research activities, industrial exposure, and community healthcare services.' }}
        </p>
        <p class="bg-para">
          {{ $siteSettings['about_para_3'] ?? 'With a strong commitment to innovation and continuous improvement, the college strives to produce pharmacists who can contribute effectively to patient care, pharmaceutical industries, research organizations, regulatory bodies, and higher education.' }}
        </p>
        <div class="bg-script-tagline">Learn to change the world</div>
      </div>
    </div>
  </div>

  <!-- ==========================================================================
       5. NEWS & EVENTS SECTION (CSE UI + Pharmacy Events + Live DB Notices)
       ========================================================================== -->
  <section class="news-events-section" id="news-events">
    <div class="news-events-container">
      <div class="news-events-grid">
        <!-- Left Column: News Slider -->
        <div class="news-column">
          <div class="news-events-header">
            <h2>News</h2>
            <div class="nav-arrows">
              <button class="nav-arrow-btn news-prev" aria-label="Previous News"><i class="fa-solid fa-chevron-left"></i></button>
              <button class="nav-arrow-btn news-next" aria-label="Next News"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
          </div>

          <div class="news-slider-container">
            <div class="news-slides-wrapper">
              <div class="news-slide video-item active" data-video-src="https://www.youtube.com/embed/4UvvcVd9g8E" style="background-image: url('/assets/Home%20page/event_yoga.jpeg'); cursor: pointer;" title="Click to Watch Campus Video">
                <div class="news-video-pill"><i class="fa-solid fa-circle-play" style="color: #ffd700; font-size: 16px;"></i> Watch Video</div>
              </div>
              <div class="news-slide video-item" data-video-src="https://www.youtube.com/embed/4UvvcVd9g8E" style="background-image: url('/assets/Home%20page/newsimg2.jpg'); cursor: pointer;" title="Click to Watch Campus Video">
                <div class="news-video-pill"><i class="fa-solid fa-circle-play" style="color: #ffd700; font-size: 16px;"></i> Watch Video</div>
              </div>
              <div class="news-slide video-item" data-video-src="https://www.youtube.com/embed/4UvvcVd9g8E" style="background-image: url('/assets/Home%20page/newsimg1.jpg'); cursor: pointer;" title="Click to Watch Campus Video">
                <div class="news-video-pill"><i class="fa-solid fa-circle-play" style="color: #ffd700; font-size: 16px;"></i> Watch Video</div>
              </div>
              <div class="news-slide video-item" data-video-src="https://www.youtube.com/embed/4UvvcVd9g8E" style="background-image: url('/assets/Home%20page/campus_students.jpg'); cursor: pointer;" title="Click to Watch Campus Video">
                <div class="news-video-pill"><i class="fa-solid fa-circle-play" style="color: #ffd700; font-size: 16px;"></i> Watch Video</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column: Events Vertical Slider (Live DB Notices + Pharmacy Events) -->
        <div class="events-column">
          <div class="news-events-header">
            <h2>Events</h2>
            <div class="nav-arrows">
              <button class="nav-arrow-btn events-up" aria-label="Scroll Events Up"><i class="fa-solid fa-chevron-up"></i></button>
              <button class="nav-arrow-btn events-down" aria-label="Scroll Events Down"><i class="fa-solid fa-chevron-down"></i></button>
            </div>
          </div>

          <div class="events-vertical-container">
            <div class="events-vertical-wrapper" id="events-scroller">
              @php
                $eventThumbs = [
                  '/assets/Home%20page/event_yoga.jpeg',
                  '/assets/Home%20page/newsimg2.jpg',
                  '/assets/Home%20page/newsimg1.jpg',
                  '/assets/Home%20page/campus_students.jpg',
                ];
                $fallbackPharmacyEvents = [
                  ['title' => 'International Yoga Sangam 2026 Celebrated at SRGI Campus', 'desc' => 'Faculty members, staff, and pharmacy students united for the Yoga Sangam session promoting mental wellness and healthy living.'],
                  ['title' => 'National Pharmacy Week & Clinical Formulation Workshop', 'desc' => 'Hands-on formulation workshops, poster presentations, and pharmaceutical seminars by industry experts.'],
                  ['title' => 'Panache 2026: Annual Cultural Fest & Star Night Celebrations', 'desc' => 'Celebrations, music, fashion runway, and celebrity star night performances at SR Group of Institutions, Jhansi.'],
                  ['title' => 'IIRF 2026 Ranking Felicitations: SRGI Ranked 6th in Uttar Pradesh', 'desc' => 'SRGI ranked 6th in Uttar Pradesh State, 12th in North Zone and 76th at National level by Indian Institutional Ranking Framework.'],
                ];
                $liveEvents = ($publicNotices ?? collect())->take(6);
                $fallbackStart = $liveEvents->count();
              @endphp
              @foreach($liveEvents as $evIdx => $noticeEvent)
                <div class="event-row-card video-item" data-video-src="https://www.youtube.com/embed/4UvvcVd9g8E" style="cursor: pointer;" title="{{ $noticeEvent->title }}">
                  <div class="event-thumb" style="background-image: url('{{ $eventThumbs[$evIdx % count($eventThumbs)] }}'); position: relative;">
                    <div class="event-thumb-play">
                      <i class="fa-solid fa-play" style="color: #fff; font-size: 14px;"></i>
                    </div>
                  </div>
                  <div class="event-info">
                    <h3>{{ $noticeEvent->title }}</h3>
                    <p>{{ $noticeEvent->description ? \Illuminate\Support\Str::limit($noticeEvent->description, 110) : 'Department of Pharmacy Notice Board, Admission Notification & Academic Schedule Update.' }}</p>
                  </div>
                </div>
              @endforeach
              @if($fallbackStart < 4)
                @foreach(array_slice($fallbackPharmacyEvents, 0, 4 - $fallbackStart) as $fEvIdx => $fEv)
                  <div class="event-row-card video-item" data-video-src="https://www.youtube.com/embed/4UvvcVd9g8E" style="cursor: pointer;" title="{{ $fEv['title'] }}">
                    <div class="event-thumb" style="background-image: url('{{ $eventThumbs[($fallbackStart + $fEvIdx) % count($eventThumbs)] }}'); position: relative;">
                      <div class="event-thumb-play">
                        <i class="fa-solid fa-play" style="color: #fff; font-size: 14px;"></i>
                      </div>
                    </div>
                    <div class="event-info">
                      <h3>{{ $fEv['title'] }}</h3>
                      <p>{{ $fEv['desc'] }}</p>
                    </div>
                  </div>
                @endforeach
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       6 & 7. CHAIRMAN'S & DIRECTOR'S MESSAGE CARDS (Matched to /about UI)
       ========================================================================== -->
  <section class="home-leadership-section" id="leadership-messages">
    <div class="home-leadership-container">

      @php
        $homeChairmanMsg = trim((string) ($siteSettings['chairman_message'] ?? ''));
        $homeUseDefaultChairman = $homeChairmanMsg === '' || str_starts_with($homeChairmanMsg, 'It gives me immense pleasure to welcome you to SR Group of Institutions');
        $homeDirectorMsg = trim((string) ($siteSettings['director_message'] ?? ''));
        $homeUseDefaultDirector = $homeDirectorMsg === '' || str_starts_with($homeDirectorMsg, 'It gives me immense pleasure to welcome you to SR Group of Institutions');
      @endphp

      <!-- Chairman's Message Card -->
      <div class="leadership-card-row" id="chairman-message">
        <div class="leadership-photo-col">
          <div class="leadership-photo-wrapper">
            <img src="/assets/Home%20page/chairmannewpic.webp" alt="{{ $siteSettings['chairman_name'] ?? 'Shri Surendra Rai' }} - Chairman SRGI" style="object-position: top center;">
          </div>
          <div class="leadership-name">{{ $siteSettings['chairman_name'] ?? 'Shri Surendra Rai' }}</div>
          <div class="leadership-role">{{ $siteSettings['chairman_role'] ?? 'Chairman' }}</div>
          <div class="leadership-inst">SR Group of Institutions (College of Pharmacy), Jhansi</div>
        </div>
        <div class="leadership-content-col">
          <div class="leadership-title-tag">Chairman's Message</div>
          <div class="leadership-text">
            @if($homeUseDefaultChairman)
              <p>{{ $homeChairmanMsg !== '' ? $homeChairmanMsg : 'It gives me immense pleasure to welcome you to SR Group of Institutions (College of Pharmacy), Jhansi, an institution committed to excellence in pharmaceutical education, research, and professional development. Our vision is to create a learning environment where knowledge, innovation, discipline, and ethical values come together to shape competent healthcare professionals.' }}</p>
              <p>The pharmacy profession plays a vital role in improving the quality of healthcare and enhancing the well-being of society. With rapid advancements in pharmaceutical sciences and healthcare technologies, it is essential to prepare students who possess strong academic foundations, practical skills, scientific temperament, and a sense of social responsibility.</p>
              <p>At our institution, we emphasize quality teaching, modern laboratory facilities, research-driven learning, industry interaction, and holistic personality development. We strive to provide our students with opportunities that encourage innovation, critical thinking, leadership, and lifelong learning, enabling them to excel in their chosen careers.</p>
              <p>Education is not merely the acquisition of knowledge; it is the development of character, confidence, and the ability to make meaningful contributions to society. Our dedicated faculty members and supportive academic environment ensure that every student receives the guidance and encouragement needed to realize their full potential.</p>
              <p>I warmly invite students and parents to become a part of SR Group of Institutions (College of Pharmacy), Jhansi and experience an educational journey that inspires excellence, integrity, and professional success. Together, let us build a healthier future through quality pharmacy education and innovation.</p>
              <p>I wish all our students a bright, successful, and rewarding future.</p>
            @else
              @foreach(preg_split("/\r\n|\n|\r/", $homeChairmanMsg) as $para)
                @if(trim($para) !== '')
                  <p>{{ trim($para) }}</p>
                @endif
              @endforeach
            @endif
          </div>
          <div class="leadership-sign-off">
            <div class="wishes">With Best Wishes,</div>
            <div class="sign-name">{{ $siteSettings['chairman_name'] ?? 'Shri Surendra Rai' }}</div>
            <div class="sign-title">{{ $siteSettings['chairman_role'] ?? 'Chairman' }}, SR Group of Institutions (College of Pharmacy), Jhansi</div>
          </div>
        </div>
      </div>

      <!-- Director's Message Card (Details Left, Photo Right) -->
      <div class="leadership-card-row leadership-card-row--reverse" id="director-message">
        <div class="leadership-content-col">
          <div class="leadership-title-tag">Director's Message</div>
          <div class="leadership-text">
            @if($homeUseDefaultDirector)
              <p>{{ $homeDirectorMsg !== '' ? $homeDirectorMsg : 'It gives me immense pleasure to welcome you to SR Group of Institutions (College of Pharmacy), Jhansi, an institution dedicated to academic excellence, innovation, and professional development in pharmaceutical education. Our mission is to create an inspiring learning environment where students acquire the knowledge, practical skills, and ethical values required to become competent healthcare professionals.' }}</p>
              <p>In today's rapidly advancing healthcare landscape, pharmacists play a pivotal role in ensuring safe and effective patient care. At our institution, we are committed to providing a balanced education that integrates strong academic foundations with hands-on laboratory training, research exposure, industry interaction, and community engagement. This approach enables our students to develop the confidence and expertise needed to meet the evolving challenges of the pharmaceutical profession.</p>
              <p>Our experienced faculty members, modern laboratories, digital learning resources, and student-centric teaching practices create an environment that encourages curiosity, innovation, and lifelong learning. We firmly believe that education extends beyond textbooks, and therefore we actively promote seminars, workshops, industrial visits, research activities, skill development programmes, and professional training to enhance the overall growth of our students.</p>
              <p>At SR Group of Institutions (College of Pharmacy), Jhansi, we strive to nurture individuals who are academically accomplished, ethically responsible, and socially committed. Our focus is not only on academic success but also on developing leadership qualities, critical thinking, teamwork, and a spirit of service to society.</p>
              <p>I warmly invite aspiring students to become a part of our institution and embark on a journey of learning, innovation, and professional excellence. Together, let us contribute to the advancement of pharmaceutical sciences and build a healthier future for our nation.</p>
              <p>I wish all our students a successful academic journey and a bright professional future.</p>
            @else
              @foreach(preg_split("/\r\n|\n|\r/", $homeDirectorMsg) as $para)
                @if(trim($para) !== '')
                  <p>{{ trim($para) }}</p>
                @endif
              @endforeach
            @endif
          </div>
          <div class="leadership-sign-off">
            <div class="wishes">With Best Wishes,</div>
            <div class="sign-name">{{ $siteSettings['director_name'] ?? 'Dr. Vivek Tomar' }}</div>
            <div class="sign-title">{{ $siteSettings['director_role'] ?? 'Director' }}, SR Group of Institutions (College of Pharmacy), Jhansi</div>
          </div>
        </div>
        <div class="leadership-photo-col">
          <div class="leadership-photo-wrapper">
            <img src="/assets/Home%20page/director_vivek_tomar.png" alt="{{ $siteSettings['director_name'] ?? 'Dr. Vivek Tomar' }} - Director SRGI College of Pharmacy" style="object-position: top center;">
          </div>
          <div class="leadership-name">{{ $siteSettings['director_name'] ?? 'Dr. Vivek Tomar' }}</div>
          <div class="leadership-role">{{ $siteSettings['director_role'] ?? 'Director' }}</div>
          <div class="leadership-inst">SR Group of Institutions (College of Pharmacy), Jhansi</div>
        </div>
      </div>

    </div>
  </section>

  <!-- ==========================================================================
       8. WHY CHOOSE SRGI SECTION (CSE Dark Gradient UI + Pharmacy 6 Cards)
       ========================================================================== -->
  <div class="why-choose-section" id="why-choose-us">
    <div class="why-choose-container">
      <div class="section-header">
        <h2>{{ $siteSettings['why_choose_heading'] ?? 'Why Choose SRGI College of Pharmacy?' }}</h2>
        <p class="why-lead-desc">Empowering future pharmacists through research-driven learning, state-of-the-art laboratories, expert faculty mentorship, and industry-oriented pharmaceutical training.</p>
      </div>

      <div class="why-ref-grid">
        @forelse($cmsBlocks['why_choose'] ?? [] as $wCard)
          <div class="why-ref-card {{ $wCard->color_variant ?: 'card-blue' }}">
            <div class="why-ref-icon">
              <i class="{{ $wCard->icon ?: 'fa-solid fa-star' }}"></i>
            </div>
            <h3 class="why-ref-title">{{ $wCard->title }}</h3>
            @if($wCard->description)
              <p class="why-ref-desc">{{ $wCard->description }}</p>
            @endif
          </div>
        @empty
          <div class="why-ref-card card-blue">
            <div class="why-ref-icon"><i class="fa-solid fa-mortar-pestle"></i></div>
            <h3 class="why-ref-title">Academic Excellence</h3>
            <p class="why-ref-desc">Outcome-based education with experienced faculty members and student-centered learning approaches.</p>
          </div>
        @endforelse
      </div>
    </div>
  </div>

  <!-- ==========================================================================
       9. COURSES OFFERED SECTION (CSE UI + Home Assets + Live DB Courses)
       ========================================================================== -->
  <div class="courses-offered-section" id="courses-offered">
    <div class="courses-offered-container">
      <div class="section-header">
        <h2>Our Courses Offered</h2>
        <p>Explore our PCI-approved and university-affiliated D.Pharm, B.Pharm, and M.Pharm programs designed for pharmaceutical excellence.</p>
      </div>

      <div class="courses-card-grid">
        @forelse($courses ?? [] as $cIdx => $course)
          @php
            $courseAnchor = \Illuminate\Support\Str::slug($course->short_name ?: $course->code);
            $cImg = $coursePhotos[$cIdx % count($coursePhotos)];
          @endphp
          <div class="course-program-card">
            <div class="course-card-image">
              <img src="{{ $cImg }}" alt="{{ $course->name }}">
            </div>

            <div class="course-card-body">
              <h3>{{ $course->name }} ({{ $course->short_name }})</h3>
              <p class="course-duration">
                Duration: {{ $course->duration_years }} {{ $course->duration_years == 1 ? 'Year' : 'Years' }}
                @if($course->intake_capacity)
                  | Seats: {{ $course->intake_capacity }} Seats
                @endif
              </p>

              <div class="course-card-buttons">
                <a class="btn-know-more" href="{{ route('page.courses') }}#{{ $courseAnchor }}">Know More</a>
                <a class="btn-apply-now" href="{{ route('page.admissions') }}">Apply Now</a>
              </div>
            </div>
          </div>
        @empty
          <div class="course-program-card">
            <div class="course-card-image">
              <img src="/assets/Home%20page/course_ug.webp" alt="Diploma in Pharmacy (D.Pharm)">
            </div>
            <div class="course-card-body">
              <h3>Diploma in Pharmacy (D.Pharm)</h3>
              <p class="course-duration">Duration: 2 Years</p>
              <div class="course-card-buttons">
                <a class="btn-know-more" href="{{ route('page.courses') }}#dpharm">Know More</a>
                <a class="btn-apply-now" href="{{ route('page.admissions') }}">Apply Now</a>
              </div>
            </div>
          </div>
          <div class="course-program-card">
            <div class="course-card-image">
              <img src="/assets/Home%20page/course_tech.webp" alt="Bachelor of Pharmacy (B.Pharm)">
            </div>
            <div class="course-card-body">
              <h3>Bachelor of Pharmacy (B.Pharm)</h3>
              <p class="course-duration">Duration: 4 Years</p>
              <div class="course-card-buttons">
                <a class="btn-know-more" href="{{ route('page.courses') }}#bpharm">Know More</a>
                <a class="btn-apply-now" href="{{ route('page.admissions') }}">Apply Now</a>
              </div>
            </div>
          </div>
          <div class="course-program-card">
            <div class="course-card-image">
              <img src="/assets/Home%20page/course_ug.webp" alt="Master of Pharmacy (M.Pharm)">
            </div>
            <div class="course-card-body">
              <h3>Master of Pharmacy (M.Pharm)</h3>
              <p class="course-duration">Pharmaceutics • 2 Years</p>
              <div class="course-card-buttons">
                <a class="btn-know-more" href="{{ route('page.courses') }}#mpharm">Know More</a>
                <a class="btn-apply-now" href="{{ route('page.admissions') }}">Apply Now</a>
              </div>
            </div>
          </div>
        @endforelse
      </div>
    </div>
  </div>

  <!-- ==========================================================================
       10. APPROVALS & AFFILIATIONS SECTION (CMS Driven)
       ========================================================================== -->
  <section class="approvals-section">
    <div class="approvals-container">
      <div class="section-header">
        <h2>{{ $siteSettings['approvals_heading'] ?? 'Approvals & Affiliations' }}</h2>
      </div>
      <div class="approvals-strip">
        @forelse($cmsBlocks['approval'] ?? [] as $appCard)
          <div class="approval-card">
            <div class="approval-logo-box">
              @if($appCard->image_url)
                <img src="{{ $appCard->image_url }}" alt="{{ $appCard->title }}">
              @else
                <i class="{{ $appCard->icon ?: 'fa-solid fa-certificate' }}" style="font-size: 2rem; color: var(--primary-blue);"></i>
              @endif
            </div>
            <div class="approval-details">
              <h3>{{ $appCard->title }}</h3>
              @if($appCard->badge)
                <small style="display: block; color: var(--text-muted); margin-top: 4px; font-weight: 600;">{{ $appCard->badge }}</small>
              @endif
            </div>
          </div>
        @empty
          <div class="approval-card">
            <div class="approval-logo-box"><img src="/assets/pci.png" alt="Pharmacy Council of India (PCI)"></div>
            <div class="approval-details"><h3>Pharmacy Council of India (PCI)</h3></div>
          </div>
          <div class="approval-card">
            <div class="approval-logo-box"><img src="/assets/aktu.png" alt="AKTU"></div>
            <div class="approval-details"><h3>Dr. A.P.J. Abdul Kalam Technical University (AKTU)</h3></div>
          </div>
          <div class="approval-card">
            <div class="approval-logo-box"><img src="/assets/pci.png" alt="BTE UP"></div>
            <div class="approval-details"><h3>Uttar Pradesh Board of Technical Education</h3></div>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       11. TRAINING & PLACEMENT SECTION (CSE Glassmorphic + Photo Pillars + Pharma Data)
       ========================================================================== -->
  <section class="placement-section" id="placement-section">
    <div class="placement-container">
      <div class="section-header">
        <h2>Training &amp; Placement</h2>
        <p>Empowering students with structured clinical &amp; pharmaceutical training, high-impact industrial visits, and campus recruitment drives across leading healthcare enterprises.</p>
      </div>

      <!-- 4 Glassmorphic Key Placement Metric Cards (CSE UI) -->
      <div class="placement-metrics-banner">
        <div class="placement-metric-card card-emerald">
          <div class="placement-metric-icon emerald-icon"><i class="fa-solid fa-chart-pie"></i></div>
          <span class="placement-metric-val">{{ $siteSettings['placement_rate'] ?? '95%' }}</span>
          <span class="placement-metric-lbl">{{ $siteSettings['placement_rate_label'] ?? 'Placement Rate' }}</span>
          <div class="placement-metric-pill pill-emerald"><i class="fa-solid fa-arrow-trend-up"></i> Consistent Record</div>
        </div>

        <div class="placement-metric-card card-gold">
          <div class="placement-metric-icon gold-icon"><i class="fa-solid fa-trophy"></i></div>
          <span class="placement-metric-val">{{ $siteSettings['placement_highest_pkg'] ?? '₹12.5 LPA' }}</span>
          <span class="placement-metric-lbl">Highest Package</span>
          <div class="placement-metric-pill pill-gold"><i class="fa-solid fa-star"></i> National Dream Offer</div>
        </div>

        <div class="placement-metric-card card-cyan">
          <div class="placement-metric-icon cyan-icon"><i class="fa-solid fa-industry"></i></div>
          <span class="placement-metric-val">{{ $siteSettings['placement_training_title'] ?? 'Industry' }}</span>
          <span class="placement-metric-lbl">{{ $siteSettings['placement_training_subtitle'] ?? 'Industrial Visits & Plant Training' }}</span>
          <div class="placement-metric-pill pill-cyan"><i class="fa-solid fa-flask"></i> GMP &amp; Hospital Exposure</div>
        </div>

        <div class="placement-metric-card card-purple">
          <div class="placement-metric-icon purple-icon"><i class="fa-solid fa-handshake"></i></div>
          <span class="placement-metric-val">{{ $siteSettings['placement_skills_title'] ?? 'Skills' }}</span>
          <span class="placement-metric-lbl">{{ $siteSettings['placement_skills_subtitle'] ?? 'Soft Skill Development' }}</span>
          <div class="placement-metric-pill pill-purple"><i class="fa-solid fa-building-circle-check"></i> Career Readiness</div>
        </div>
      </div>

      <!-- Recruiter Logos Box -->
      <div class="placement-recruiters-box">
        <div class="recruiters-box-header">
          <h3>Our Top Pharmaceutical &amp; Healthcare Recruiters</h3>
          <p>Through active industry partnerships, our pharmacy graduates secure rewarding careers across top national and global pharmaceutical companies.</p>
        </div>

        <div class="recruiters-grid-clean">
          @forelse($recruiters ?? [] as $rec)
            @php
              $logoSrc = $rec->logo_url
                ? (\Illuminate\Support\Str::startsWith($rec->logo_url, ['http://', 'https://', 'data:', '/']) ? $rec->logo_url : '/' . $rec->logo_url)
                : null;
            @endphp
            <div class="recruiter-badge-item" title="{{ $rec->company_name }}">
              @if($logoSrc)
                <div class="recruiter-visual-slot">
                  <img src="{{ $logoSrc }}" alt="{{ $rec->company_name }}" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                  <strong class="recruiter-name-txt" style="display:none;">{{ $rec->company_name }}</strong>
                </div>
              @else
                <strong class="recruiter-name-txt">{{ $rec->company_name }}</strong>
                @if($rec->package_info)
                  <span class="recruiter-pkg-pill">{{ $rec->package_info }}</span>
                @endif
              @endif
            </div>
          @empty
            <div class="recruiter-badge-item"><strong class="recruiter-name-txt">Sun Pharma</strong></div>
            <div class="recruiter-badge-item"><strong class="recruiter-name-txt">Cipla Ltd.</strong></div>
          @endforelse
        </div>

        <div class="recruiters-strip-marquee">
          <div class="recruiters-strip-track">
            @foreach(($recruiters ?? collect()) as $rec)
              <span class="marquee-brand-item"><i class="fa-solid fa-circle-check"></i> {{ $rec->company_name }}</span>
            @endforeach
            @foreach(($recruiters ?? collect()) as $rec)
              <span class="marquee-brand-item"><i class="fa-solid fa-circle-check"></i> {{ $rec->company_name }}</span>
            @endforeach
          </div>
        </div>
      </div>

      <!-- 6 Dedicated Placement Training Photo Pillars (CSE UI + Pharmacy Pillars + Home Assets) -->
      <div style="text-align: center; margin-bottom: 26px;">
        <h3 style="font-size: 1.85rem; font-weight: 800; color: #ffffff; letter-spacing: -0.4px;">Comprehensive Placement Training Ecosystem</h3>
      </div>

      <div class="placement-pillars-clean-grid">
        <div class="pillar-clean-card">
          <div class="pillar-img-box"><img src="/assets/Home%20page/pillar_bootcamp.webp" alt="Training Programs" loading="lazy"></div>
          <div class="pillar-content-box"><h3>Training Programs</h3></div>
        </div>
        <div class="pillar-clean-card">
          <div class="pillar-img-box"><img src="/assets/Home%20page/pillar_visit.webp" alt="Industrial Visits" loading="lazy"></div>
          <div class="pillar-content-box"><h3>Industrial Visits</h3></div>
        </div>
        <div class="pillar-clean-card">
          <div class="pillar-img-box"><img src="/assets/Home%20page/pillar_softskills.webp" alt="Soft Skill Development" loading="lazy"></div>
          <div class="pillar-content-box"><h3>Soft Skill Development</h3></div>
        </div>
        <div class="pillar-clean-card">
          <div class="pillar-img-box"><img src="/assets/Home%20page/pillar_aptitude.webp" alt="Aptitude Training" loading="lazy"></div>
          <div class="pillar-content-box"><h3>Aptitude Training</h3></div>
        </div>
        <div class="pillar-clean-card">
          <div class="pillar-img-box"><img src="/assets/Home%20page/pillar_panels.webp" alt="Interview Preparation" loading="lazy"></div>
          <div class="pillar-content-box"><h3>Interview Preparation</h3></div>
        </div>
        <div class="pillar-clean-card">
          <div class="pillar-img-box"><img src="/assets/Home%20page/pillar_placement.webp" alt="Hospital Training" loading="lazy"></div>
          <div class="pillar-content-box"><h3>Hospital Training</h3></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       12. ADVANCED LABORATORIES SECTION (CSE 4-Col UI + Home Photos + Live DB Labs)
       ========================================================================== -->
  <section class="home-labs-section" id="laboratories-section">
    <div class="home-labs-container">
      <div class="section-header">
        <h2>{{ ($labs ?? collect())->count() > 0 ? $labs->count() . ' ' : '10 ' }}Advanced Laboratories</h2>
        <p>Fostering hands-on pharmaceutical expertise through PCI-compliant laboratories, analytical instrumentation facilities, and machine room infrastructure.</p>
      </div>

      <div class="labs-grid">
        @forelse($labs ?? [] as $lIdx => $lab)
          <div class="lab-card">
            <div class="lab-card-image-box">
              <img src="{{ $labPhotos[$lIdx % count($labPhotos)] }}" alt="{{ $lab->name }}">
            </div>

            <div class="lab-card-content">
              <span class="lab-tag">{{ $lab->code }}{{ $lab->capacity ? ' • Cap: ' . $lab->capacity : '' }}</span>
              <h3>{{ $lab->name }}</h3>

              <div class="lab-card-footer">
                <a href="{{ route('page.departments') }}#labs" class="lab-explore-btn">
                  View Infrastructure <i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>
        @empty
          @foreach([
            'Pharmaceutics Laboratory',
            'Pharmacology Laboratory',
            'Pharmaceutical Chemistry Laboratory',
            'Pharmacognosy Laboratory',
            'Pharmaceutical Analysis Laboratory',
            'Human Anatomy and Physiology',
            'Biochemistry/Biotechnology',
            'Machine Room',
            'Instrumentation Laboratory',
            'Computer Laboratory',
          ] as $fLabIdx => $fLabName)
            <div class="lab-card">
              <div class="lab-card-image-box">
                <img src="{{ $labPhotos[$fLabIdx % count($labPhotos)] }}" alt="{{ $fLabName }}">
              </div>
              <div class="lab-card-content">
                <span class="lab-tag">PCI Compliant Lab</span>
                <h3>{{ $fLabName }}</h3>
                <div class="lab-card-footer">
                  <a href="{{ route('page.departments') }}#labs" class="lab-explore-btn">View Infrastructure <i class="fa-solid fa-arrow-right"></i></a>
                </div>
              </div>
            </div>
          @endforeach
        @endforelse
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       13. RESEARCH & INNOVATION SECTION (CSE UI + CMS Driven)
       ========================================================================== -->
  @php
    $researchTabs = ($cmsBlocks['research_item'] ?? collect())->groupBy(function ($item) {
        return $item->group_key ?: \Illuminate\Support\Str::slug($item->group_label ?: 'overview');
    });
  @endphp
  <section class="home-research-section" id="research-section">
    <div class="home-research-container">
      <div class="research-text-block">
        <h2 class="research-hero-title">
          {{ $siteSettings['research_heading'] ?? 'Research & Innovation' }}
        </h2>

        <p class="research-hero-desc">
          {{ $siteSettings['research_description'] ?? 'Research forms an integral part of academic excellence at SRGI (College of Pharmacy). Students and faculty actively participate in multidisciplinary research, publications, conferences, patents, and innovation-driven projects. The institution promotes scientific inquiry through well-equipped laboratories, collaborative research, and industry engagement, creating an environment where ideas are transformed into practical healthcare solutions.' }}
        </p>

        <a class="btn btn-primary" href="{{ $siteSettings['research_btn_url'] ?? '/research' }}" style="background-color: var(--accent-red); color: var(--text-light);">
          {{ $siteSettings['research_btn_label'] ?? 'View Research' }}
        </a>
      </div>

      <div class="research-widget">
        <div class="research-tabs-header">
          @forelse($researchTabs as $tabSlug => $tabItems)
            @php $tabTitle = $tabItems->first()->group_label ?: 'Research'; @endphp
            <button class="r-tab-btn {{ $loop->first ? 'active' : '' }}" data-tab="research-{{ $tabSlug }}">
              {{ $tabTitle }}
            </button>
          @empty
            <button class="r-tab-btn active" data-tab="research-overview">View Research</button>
          @endforelse
        </div>

        <div class="research-tab-content">
          @forelse($researchTabs as $tabSlug => $tabItems)
            <div class="r-panel {{ $loop->first ? 'active' : '' }}" id="research-{{ $tabSlug }}">
              <div class="panel-items-list">
                @foreach($tabItems as $rItem)
                  <div class="research-item">
                    @if($rItem->badge)
                      <div class="ri-meta"><span class="ri-agency">{{ $rItem->badge }}</span></div>
                    @endif
                    <div class="ri-title">{{ $rItem->title }}</div>
                    @if($rItem->description)
                      <div class="ri-desc">{{ $rItem->description }}</div>
                    @endif
                  </div>
                @endforeach
              </div>
            </div>
          @empty
            <div class="r-panel active" id="research-overview">
              <div class="panel-items-list">
                <div class="research-item">
                  <div class="ri-meta"><span class="ri-agency">Research &amp; Innovation</span></div>
                  <div class="ri-title">Multidisciplinary Research</div>
                  <div class="ri-desc">Students and faculty actively participate in multidisciplinary research and innovation-driven projects.</div>
                </div>
              </div>
            </div>
          @endforelse
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       14. DISTINGUISHED FACULTY SECTION (CSE UI + Live DB Faculty)
       ========================================================================== -->
  <section class="distinguished-faculty-section" id="distinguished-faculty">
    <div class="distinguished-faculty-container">
      <div class="section-header">
        <h2>Distinguished Faculty</h2>
        <p>Meet our eminent professors, visionary researchers, and academic leaders dedicated to mentoring future-ready pharmacy professionals.</p>
      </div>

      <div class="distinguished-faculty-grid">
        @forelse(($faculty ?? collect())->take(4) as $emp)
          @php
            $empParts = preg_split('/\s+/', trim((string) $emp->name)) ?: [];
            $empInitials = '';
            foreach (array_slice($empParts, 0, 2) as $p) {
                $empInitials .= \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($p, 0, 1));
            }
            $deptShort = $emp->department?->dept_name ?? $emp->specialization ?? 'Pharmacy';
          @endphp
          <a href="{{ route('page.faculty.detail', ['id' => 10000 + $emp->id]) }}" class="faculty-card" title="View {{ $emp->name }}'s Profile">
            <div class="faculty-card-img-box">
              @if($emp->photo)
                <img src="/{{ ltrim($emp->photo, '/') }}" alt="{{ $emp->name }}">
              @else
                <div class="faculty-card-placeholder-avatar" style="display: flex; background: linear-gradient(145deg, #0b2545 0%, #1d4ed8 100%);">
                  <div class="f-avatar-circle">{{ $empInitials ?: 'FM' }}</div>
                  <div class="f-avatar-dept-tag">{{ \Illuminate\Support\Str::limit($deptShort, 16) }}</div>
                </div>
              @endif
              <span class="faculty-role-badge leadership" style="background: #1d4ed8;">{{ \Illuminate\Support\Str::limit($deptShort, 18) }}</span>
            </div>
            <div class="faculty-card-body">
              <h3 class="faculty-card-name">{{ $emp->name }}</h3>
              <p style="font-size:0.86rem;color:#475569;margin:0 0 12px 0;font-weight:600;">{{ $emp->designation }}{{ $emp->qualification ? ' • ' . $emp->qualification : '' }}</p>
              <div class="faculty-card-btn">
                <span>View Profile</span>
                <i class="fa-solid fa-arrow-right"></i>
              </div>
            </div>
          </a>
        @empty
          <a href="{{ route('page.faculty') }}" class="faculty-card">
            <div class="faculty-card-img-box">
              <img src="/assets/Home%20page/director_vivek_tomar.png" alt="Department Faculty">
              <span class="faculty-role-badge leadership">Pharmacy</span>
            </div>
            <div class="faculty-card-body">
              <h3 class="faculty-card-name">Department Faculty</h3>
              <div class="faculty-card-btn"><span>View Profile</span><i class="fa-solid fa-arrow-right"></i></div>
            </div>
          </a>
        @endforelse
      </div>

      <div class="distinguished-faculty-cta">
        <a href="{{ route('page.faculty') }}" class="btn btn-primary faculty-directory-btn">
          <i class="fa-solid fa-users"></i> Explore All Faculty &amp; Staff Directory <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       15. CAMPUS LIFE SECTION (CSE Visual Grid UI + CMS Driven + Home Photos)
       ========================================================================== -->
  <section class="campus-life-section" id="campus-facilities">
    <div class="campus-life-container">
      <div class="section-header">
        <h2>{{ $siteSettings['campus_life_heading'] ?? 'Campus Life' }}</h2>
        <p>Experience a vibrant campus environment rich with sports, cultural activities, Pharmacy Week, NSS, health camps, and industrial visits.</p>
      </div>

      @php
        $campusCardPhotos = [
          '/assets/Home%20page/campus_gym.webp',
          '/assets/Home%20page/pillar_bootcamp.webp',
          '/assets/Home%20page/campus_cop.webp',
          '/assets/Home%20page/campus_students.jpg',
          '/assets/Home%20page/event_yoga.jpeg',
          '/assets/Home%20page/pillar_visit.webp',
          '/assets/Home%20page/campus_smart_class.webp',
          '/assets/Home%20page/campus_library.webp',
        ];
      @endphp
      <div class="campus-life-grid life-grid-container">
        @forelse($cmsBlocks['campus_life'] ?? [] as $cIdx => $cCard)
          <a href="{{ $cCard->action_url ?: '/life-at-srgi' }}" class="campus-card life-grid-box" style="text-decoration: none;">
            <div class="campus-card-img-container">
              <img src="{{ $cCard->image_url ?: $campusCardPhotos[$cIdx % count($campusCardPhotos)] }}" alt="{{ $cCard->title }}" class="life-srgi-image" loading="lazy">
            </div>
            <div class="life-caption campus-card-info">
              <h3>{{ $cCard->title }}</h3>
            </div>
          </a>
        @empty
          <div class="campus-card life-grid-box">
            <div class="campus-card-img-container"><img src="/assets/Home%20page/campus_gym.webp" alt="Sports" class="life-srgi-image" loading="lazy"></div>
            <div class="life-caption campus-card-info"><h3>Sports</h3></div>
          </div>
          <div class="campus-card life-grid-box">
            <div class="campus-card-img-container"><img src="/assets/Home%20page/campus_library.webp" alt="Digital Library" class="life-srgi-image" loading="lazy"></div>
            <div class="life-caption campus-card-info"><h3>Cultural Activities</h3></div>
          </div>
        @endforelse
      </div>

      <div class="campus-life-cta" style="display: flex; justify-content: center; margin-top: 30px;">
        <a href="{{ route('page.life') }}" class="btn btn-primary campus-life-btn" style="padding: 12px 34px; font-weight: 700; border-radius: 30px; display: inline-flex; align-items: center; gap: 10px; background: #0d47a1; color: #ffffff; text-decoration: none;">
          View More <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       16. OUR CAMPUS SECTION (CSE Video + Campus Photos Wrapper)
       ========================================================================== -->
  <div class="video-image-wrapper">
    <h2 class="section-heading">Our Campus</h2>

    <div class="video-block">
      <iframe src="https://www.youtube.com/embed/4UvvcVd9g8E"
        title="SRGI Campus Tour"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        allowfullscreen>
      </iframe>
    </div>

    <div class="image-grid-block">
      <div class="image-row">
        <div class="image-card">
          <img src="/assets/Home%20page/campus_cop.webp" alt="SRGI (COP)" loading="lazy">
          <div class="campus-title">SRGI (COP)</div>
        </div>
        <div class="image-card">
          <img src="/assets/Home%20page/campus_cse.webp" alt="SRGI (CSE)" loading="lazy">
          <div class="campus-title purple">SRGI (CSE)</div>
        </div>
        <div class="image-card">
          <img src="/assets/Home%20page/campus_srcops.webp" alt="SRGI (SRCOPS)" loading="lazy">
          <div class="campus-title purple">SRGI (SRCOPS)</div>
        </div>
      </div>

      <div class="image-row">
        <div class="image-card">
          <img src="/assets/Home%20page/campus_srcps.webp" alt="SRGI (SRCPS)" loading="lazy">
          <div class="campus-title">SRGI (SRCPS)</div>
        </div>
        <div class="image-card">
          <img src="/assets/Home%20page/campus_polytechnic.webp" alt="SRGI Polytechnic" loading="lazy">
          <div class="campus-title purple">SRGI Polytechnic</div>
        </div>
      </div>
    </div>
  </div>

  <!-- ==========================================================================
       17. STUDENT TESTIMONIALS SECTION (CSE 3-Card Carousel + Live DB Testimonials)
       ========================================================================== -->
  <section class="testimonials-section" id="student-testimonials">
    <div class="testimonials-container">
      <div class="section-header">
        <h2>Student Testimonials</h2>
      </div>

      <div class="testi-carousel-wrapper">
        <button class="testi-slider-btn testi-slider-prev" id="testiPrevBtn" aria-label="Previous Testimonials" title="Previous">
          <i class="fa-solid fa-chevron-left"></i>
        </button>

        <div class="testi-carousel-viewport" id="testiViewport">
          <div class="testi-carousel-track" id="testiTrack">
            @forelse($testimonials ?? [] as $testi)
              <div class="testi-slide">
                <div class="testimonial-card">
                  <div class="testimonial-avatar-wrapper">
                    <img src="/assets/Home%20page/campus_students.jpg" alt="{{ $testi->student_name }}" class="testimonial-avatar" loading="lazy">
                  </div>
                  <h3 class="student-name">{{ $testi->student_name }}</h3>
                  <div class="student-course">{{ $testi->program_batch }}</div>
                  <div class="testimonial-body">
                    <p class="testimonial-quote">{{ $testi->quote }}</p>
                  </div>
                </div>
              </div>
            @empty
              <div class="testi-slide">
                <div class="testimonial-card">
                  <div class="testimonial-avatar-wrapper">
                    <img src="/assets/Home%20page/campus_students.jpg" alt="Pharmacy Alumni" class="testimonial-avatar" loading="lazy">
                  </div>
                  <h3 class="student-name">Pharmacy Alumni</h3>
                  <div class="student-course">SRGI College of Pharmacy, Jhansi</div>
                  <div class="testimonial-body">
                    <p class="testimonial-quote">Supportive faculty and well-equipped pharmacy laboratories helped build my pharmaceutical career.</p>
                  </div>
                </div>
              </div>
            @endforelse
          </div>
        </div>

        <button class="testi-slider-btn testi-slider-next" id="testiNextBtn" aria-label="Next Testimonials" title="Next">
          <i class="fa-solid fa-chevron-right"></i>
        </button>
      </div>

      <div class="testi-carousel-dots" id="testiDots"></div>
    </div>
  </section>

  <!-- ==========================================================================
       18. OUR GALLERY SECTION (Dynamic via Website CMS -> Our Gallery)
       ========================================================================== -->
  @php
    $galleryAll = ($cmsBlocks['gallery'] ?? collect());
    $galleryPhotos = $galleryAll->filter(fn ($item) => ($item->group_key ?: 'photo') !== 'video')->values();
    $galleryVideos = $galleryAll->filter(fn ($item) => $item->group_key === 'video')->values();
  @endphp
  <section class="gallery-section" id="gallery-section">
    <div class="gallery-container">
      <div class="section-header">
        <h2>{{ $siteSettings['gallery_heading'] ?? 'Our Gallery' }}</h2>
        <p>{{ $siteSettings['gallery_description'] ?? 'A visual journey through our pharmacy campus, academic achievements, labs, annual fests, and vibrant student life at SRGI Jhansi.' }}</p>

        <div class="gallery-tabs-wrapper">
          <button class="gallery-tab-btn active" data-gallery-tab="photo-gallery"><i class="fa-solid fa-camera"></i> Photo Gallery</button>
          <button class="gallery-tab-btn" data-gallery-tab="video-gallery"><i class="fa-solid fa-video"></i> Video Gallery</button>
        </div>
      </div>

      <div class="gallery-tab-content active" id="photo-gallery">
        <div class="gallery-masonry-grid">
          @forelse($galleryPhotos as $photo)
            @php
              $photoSrc = $photo->image_url ?: '/assets/Home%20page/campus_cop.webp';
            @endphp
            <div class="gallery-item">
              <div class="gallery-img-box"><img src="{{ $photoSrc }}" alt="{{ $photo->title }}" loading="lazy"></div>
              <div class="gallery-caption"><h4>{{ $photo->title }}</h4></div>
            </div>
          @empty
            <div class="gallery-item">
              <div class="gallery-img-box"><img src="/assets/Home%20page/campus_cop.webp" alt="College of Pharmacy Infrastructure" loading="lazy"></div>
              <div class="gallery-caption"><h4>College of Pharmacy Infrastructure</h4></div>
            </div>
          @endforelse
        </div>
      </div>

      <div class="gallery-tab-content" id="video-gallery">
        <div class="gallery-masonry-grid">
          @forelse($galleryVideos as $video)
            @php
              $thumbSrc = $video->image_url ?: '/assets/Home%20page/campus_cop.webp';
              $videoSrc = $video->action_url ?: 'https://www.youtube.com/embed/4UvvcVd9g8E';
            @endphp
            <div class="gallery-item video-item" data-video-src="{{ $videoSrc }}">
              <div class="gallery-img-box">
                <img src="{{ $thumbSrc }}" alt="{{ $video->title }}" loading="lazy">
                <div class="video-play-overlay"><div class="play-btn-circle"><i class="fa-solid fa-play"></i></div></div>
              </div>
              <div class="gallery-caption"><h4>{{ $video->title }}</h4></div>
            </div>
          @empty
            <div class="gallery-item video-item" data-video-src="https://www.youtube.com/embed/4UvvcVd9g8E">
              <div class="gallery-img-box">
                <img src="/assets/Home%20page/campus_cop.webp" alt="SRGI Jhansi Campus Tour Walkthrough" loading="lazy">
                <div class="video-play-overlay"><div class="play-btn-circle"><i class="fa-solid fa-play"></i></div></div>
              </div>
              <div class="gallery-caption"><h4>SRGI Jhansi Campus Tour Walkthrough</h4></div>
            </div>
          @endforelse
        </div>
      </div>

      <div class="gallery-view-more-cta" style="display: flex; justify-content: center; margin-top: 30px;">
        <a href="{{ url($siteSettings['gallery_btn_url'] ?? '/life-at-srgi') }}" class="btn btn-primary gallery-view-more-btn" style="padding: 12px 34px; font-weight: 700; border-radius: 30px; display: inline-flex; align-items: center; gap: 10px; background: #0d47a1; color: #ffffff; text-decoration: none;">
          {{ $siteSettings['gallery_btn_label'] ?? 'View More' }} <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
    </div>
  </section>

  <!-- Video Player Lightbox Modal -->
  <div class="video-modal" id="gallery-video-modal">
    <div class="video-modal-overlay"></div>
    <div class="video-modal-content">
      <button class="video-modal-close" aria-label="Close Video">&times;</button>
      <div class="video-modal-iframe-container">
        <iframe id="gallery-video-iframe" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
      </div>
    </div>
  </div>
</main>
@endsection
