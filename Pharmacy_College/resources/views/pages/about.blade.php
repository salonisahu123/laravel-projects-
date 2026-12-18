@extends('layouts.app')

@section('title', 'About Us | SR Group of Institutions (College of Pharmacy), Jhansi')
@section('meta_description', 'About SR Group of Institutions (College of Pharmacy), Jhansi. Approved by PCI, affiliated to AKTU and BTE Lucknow. Excellence in pharmaceutical education, research, and healthcare.')
@section('meta_keywords', 'About SRGI Pharmacy Jhansi, College of Pharmacy Jhansi, PCI Approved Pharmacy College, B.Pharm D.Pharm M.Pharm Jhansi')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/about-cse.css') }}?v={{ filemtime(public_path('css/about-cse.css')) }}">
@endpush

@section('content')
  <section class="page-view active" id="page-about">
    <!-- 1. Official Page Banner -->
    <div class="page-banner">
      <div class="container">
        <div class="banner-breadcrumb">
          <a href="{{ url('/') }}">Home</a> <i class="fa-solid fa-chevron-right"></i> <span>About Us</span>
        </div>
        <span class="banner-subtitle">INSTITUTIONAL PROFILE</span>
        <h1 class="banner-title">About Us</h1>
        <div class="about-hero-tagline">
          <i class="fa-solid fa-lightbulb" style="color: var(--accent-yellow); margin-right: 8px;"></i>
          Empowering Future Pharmacists &nbsp;|&nbsp; Inspiring Healthcare Innovation
        </div>
      </div>
    </div>

    <!-- Main Content Wrapper -->
    <div class="about-page-wrapper">
      <div class="container">

        <!-- 2. Top Overview: Balanced Narrative & Right-Side Building Image -->
        <div class="about-overview-section" id="profile">
          <div class="about-narrative-col">
            <span class="about-section-pill">
              <i class="fa-solid fa-flask"></i> Institutional Overview
            </span>
            <h2 class="about-overview-heading">{{ $siteSettings['about_heading'] ?? 'About SRGI College of Pharmacy' }}</h2>

            <p class="about-lead-p">
              {{ $siteSettings['about_para_1'] ?? 'The College of Pharmacy at SR Group of Institutions, Jhansi is dedicated to developing competent pharmacy professionals through quality education, practical training, ethical values, and research-driven learning.' }}
            </p>

            <!-- Sleek Callout Box for PCI, AKTU & BTE Affiliation -->
            <div class="about-callout-box">
              <div class="callout-icon-box">
                <i class="fa-solid fa-award"></i>
              </div>
              <div class="callout-text-box">
                <h4 class="callout-title">Statutory Recognitions &amp; Affiliations</h4>
                <p class="callout-desc">
                  Approved by the <strong>Pharmacy Council of India (PCI), New Delhi</strong>, and affiliated to <strong>Dr. A.P.J. Abdul Kalam Technical University (AKTU), Lucknow</strong> &amp; <strong>Board of Technical Education (BTE), UP</strong>.
                  @if(!empty($siteSettings['about_para_2']))
                    {{ $siteSettings['about_para_2'] }}
                  @endif
                </p>
              </div>
            </div>

            @if(!empty($siteSettings['about_para_3']))
              <p class="about-body-p">{{ $siteSettings['about_para_3'] }}</p>
            @endif

            <!-- 2-Column Checklist -->
            <div class="about-checklist-grid">
              @foreach(array_filter(array_map('trim', explode(',', $siteSettings['about_pills'] ?? 'PCI Approved, 13+ Advanced Labs, 95% Placement Record'))) as $pill)
                <div class="about-checklist-item">
                  <i class="fa-solid fa-circle-check checklist-icon"></i>
                  <span>{{ $pill }}</span>
                </div>
              @endforeach
              <div class="about-checklist-item">
                <i class="fa-solid fa-circle-check checklist-icon"></i>
                <span>AKTU &amp; BTE UP Affiliated Programmes</span>
              </div>
            </div>
          </div>

          <div class="about-image-col">
            <div class="about-image-card">
              <img src="{{ asset('assets/srgi_campus_building.jpg') }}"
                   alt="SR Group of Institutions Campus Building Jhansi"
                   class="about-featured-img"
                   loading="eager">
            </div>
          </div>
        </div>

        <!-- 3. Key Highlights / Stats Strip -->
        <div class="about-stats-strip">
          <div class="stat-strip-box">
            <div class="stat-icon-circle"><i class="fa-solid fa-timeline"></i></div>
            <div class="stat-details">
              <div class="stat-number">{{ preg_replace('/[^0-9]/', '', $siteSettings['about_years'] ?? '18') ?: '18' }}<span class="stat-accent">+</span></div>
              <div class="stat-label">Years of Quality Education</div>
            </div>
          </div>

          <div class="stat-strip-box">
            <div class="stat-icon-circle"><i class="fa-solid fa-flask-vial"></i></div>
            <div class="stat-details">
              <div class="stat-number">{{ ($stats['labs'] ?? 0) ?: 10 }}<span class="stat-accent">+</span></div>
              <div class="stat-label">Advanced Laboratories</div>
            </div>
          </div>

          <div class="stat-strip-box">
            <div class="stat-icon-circle"><i class="fa-solid fa-users"></i></div>
            <div class="stat-details">
              <div class="stat-number">{{ ($stats['students'] ?? 0) ?: 1100 }}<span class="stat-accent">+</span></div>
              <div class="stat-label">Pharmacy Students &amp; Alumni</div>
            </div>
          </div>

          <div class="stat-strip-box">
            <div class="stat-icon-circle"><i class="fa-solid fa-handshake"></i></div>
            <div class="stat-details">
              <div class="stat-number">{{ preg_replace('/[^0-9]/', '', $siteSettings['placement_rate'] ?? '95') ?: '95' }}<span class="stat-accent">%</span></div>
              <div class="stat-label">Placement Support</div>
            </div>
          </div>
        </div>

        <!-- 4. Heritage & Campus Section (2-Column Equal-Height Cards) -->
        <div class="about-dual-cards-grid" id="heritage">
          <div class="about-dual-card">
            <div class="dual-card-header">
              <div class="dual-icon-box"><i class="fa-solid fa-landmark"></i></div>
              <div class="dual-title-box">
                <span class="dual-card-subtitle">FOUNDATIONAL LEGACY</span>
                <h3 class="dual-card-title">Our Heritage of Excellence</h3>
              </div>
            </div>
            <div class="dual-card-body">
              <p>
                Since its inception, <strong>SR Group of Institutions</strong> has been dedicated to delivering transformative education that empowers students with scientific knowledge, clinical competence, and ethical integrity. Carrying forward this legacy, the College of Pharmacy has established itself as a trusted centre for pharmaceutical education in Bundelkhand.
              </p>
              <p>
                Our academic programmes continuously raise educational benchmarks, nurturing a culture of laboratory research and preparing D.Pharm, B.Pharm, and M.Pharm graduates for leading roles across pharmaceutical manufacturing, R&amp;D, hospital pharmacy, and regulatory organizations.
              </p>
            </div>
          </div>

          <div class="about-dual-card" id="campus">
            <div class="dual-card-header">
              <div class="dual-icon-box"><i class="fa-solid fa-tree"></i></div>
              <div class="dual-title-box">
                <span class="dual-card-subtitle">INSPIRING ENVIRONMENT</span>
                <h3 class="dual-card-title">Our World-Class Campus</h3>
              </div>
            </div>
            <div class="dual-card-body">
              <p>
                Located within the green, eco-friendly 80-acre campus of SR Group of Institutions along NH-75 Gwalior Road, Jhansi, the College of Pharmacy offers an intellectually stimulating atmosphere where academic excellence and holistic development go hand-in-hand.
              </p>
              <p>
                The campus is equipped with PCI-compliant specialized laboratories, smart ICT classrooms, a central digital pharmacy library, medicinal herbal garden, residential hostels, and sports facilities ensuring a supportive and enriching student journey.
              </p>
            </div>
          </div>
        </div>

        <!-- 5. Leadership Messages (CMS Driven) -->
        <div class="about-leadership-section" id="leadership">
          <div class="about-section-header-center">
            <span class="about-section-tag">LEADERSHIP VISION</span>
            <h2 class="about-section-title">Messages From Leadership</h2>
            <div class="about-section-title-bar"></div>
          </div>

          @php
            $chairmanMsg = trim((string) ($siteSettings['chairman_message'] ?? ''));
            $useDefaultChairman = $chairmanMsg === '' || str_starts_with($chairmanMsg, 'It gives me immense pleasure to welcome you to SR Group of Institutions');
          @endphp
          <div class="leadership-card-row">
            <div class="leadership-photo-col">
              <div class="leadership-photo-wrapper">
                <img src="{{ asset('assets/Home page/chairmannewpic.webp') }}" alt="{{ $siteSettings['chairman_name'] ?? 'Shri Surendra Rai' }} - Chairman SRGI" style="object-position: top center;">
              </div>
              <div class="leadership-name">{{ $siteSettings['chairman_name'] ?? 'Shri Surendra Rai' }}</div>
              <div class="leadership-role">{{ $siteSettings['chairman_role'] ?? 'Chairman' }}</div>
              <div class="leadership-inst">SR Group of Institutions (College of Pharmacy), Jhansi</div>
            </div>
            <div class="leadership-content-col">
              <div class="leadership-title-tag">Chairman's Message</div>
              <div class="leadership-text">
                @if($useDefaultChairman)
                  <p>{{ $chairmanMsg !== '' ? $chairmanMsg : 'It gives me immense pleasure to welcome you to SR Group of Institutions (College of Pharmacy), Jhansi, an institution committed to excellence in pharmaceutical education, research, and professional development. Our vision is to create a learning environment where knowledge, innovation, discipline, and ethical values come together to shape competent healthcare professionals.' }}</p>
                  <p>The pharmacy profession plays a vital role in improving the quality of healthcare and enhancing the well-being of society. With rapid advancements in pharmaceutical sciences and healthcare technologies, it is essential to prepare students who possess strong academic foundations, practical skills, scientific temperament, and a sense of social responsibility.</p>
                  <p>At our institution, we emphasize quality teaching, modern laboratory facilities, research-driven learning, industry interaction, and holistic personality development. We strive to provide our students with opportunities that encourage innovation, critical thinking, leadership, and lifelong learning, enabling them to excel in their chosen careers.</p>
                  <p>Education is not merely the acquisition of knowledge; it is the development of character, confidence, and the ability to make meaningful contributions to society. Our dedicated faculty members and supportive academic environment ensure that every student receives the guidance and encouragement needed to realize their full potential.</p>
                  <p>I warmly invite students and parents to become a part of SR Group of Institutions (College of Pharmacy), Jhansi and experience an educational journey that inspires excellence, integrity, and professional success. Together, let us build a healthier future through quality pharmacy education and innovation.</p>
                  <p>I wish all our students a bright, successful, and rewarding future.</p>
                @else
                  @foreach(preg_split("/\r\n|\n|\r/", $chairmanMsg) as $para)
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

          @php
            $directorMsg = trim((string) ($siteSettings['director_message'] ?? ''));
            $useDefaultDirector = $directorMsg === '' || str_starts_with($directorMsg, 'It gives me immense pleasure to welcome you to SR Group of Institutions');
          @endphp
          <div class="leadership-card-row">
            <div class="leadership-photo-col">
              <div class="leadership-photo-wrapper">
                <img src="{{ asset('assets/Home page/director_vivek_tomar.png') }}" alt="{{ $siteSettings['director_name'] ?? 'Dr. Vivek Tomar' }} - Director SRGI College of Pharmacy" style="object-position: top center;">
              </div>
              <div class="leadership-name">{{ $siteSettings['director_name'] ?? 'Dr. Vivek Tomar' }}</div>
              <div class="leadership-role">{{ $siteSettings['director_role'] ?? 'Director' }}</div>
              <div class="leadership-inst">SR Group of Institutions (College of Pharmacy), Jhansi</div>
            </div>
            <div class="leadership-content-col">
              <div class="leadership-title-tag">Director's Message</div>
              <div class="leadership-text">
                @if($useDefaultDirector)
                  <p>{{ $directorMsg !== '' ? $directorMsg : 'It gives me immense pleasure to welcome you to SR Group of Institutions (College of Pharmacy), Jhansi, an institution dedicated to academic excellence, innovation, and professional development in pharmaceutical education. Our mission is to create an inspiring learning environment where students acquire the knowledge, practical skills, and ethical values required to become competent healthcare professionals.' }}</p>
                  <p>In today's rapidly advancing healthcare landscape, pharmacists play a pivotal role in ensuring safe and effective patient care. At our institution, we are committed to providing a balanced education that integrates strong academic foundations with hands-on laboratory training, research exposure, industry interaction, and community engagement. This approach enables our students to develop the confidence and expertise needed to meet the evolving challenges of the pharmaceutical profession.</p>
                  <p>Our experienced faculty members, modern laboratories, digital learning resources, and student-centric teaching practices create an environment that encourages curiosity, innovation, and lifelong learning. We firmly believe that education extends beyond textbooks, and therefore we actively promote seminars, workshops, industrial visits, research activities, skill development programmes, and professional training to enhance the overall growth of our students.</p>
                  <p>At SR Group of Institutions (College of Pharmacy), Jhansi, we strive to nurture individuals who are academically accomplished, ethically responsible, and socially committed. Our focus is not only on academic success but also on developing leadership qualities, critical thinking, teamwork, and a spirit of service to society.</p>
                  <p>I warmly invite aspiring students to become a part of our institution and embark on a journey of learning, innovation, and professional excellence. Together, let us contribute to the advancement of pharmaceutical sciences and build a healthier future for our nation.</p>
                  <p>I wish all our students a successful academic journey and a bright professional future.</p>
                @else
                  @foreach(preg_split("/\r\n|\n|\r/", $directorMsg) as $para)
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
          </div>
        </div>

        <!-- 6. World-Class Infrastructure Section (3-Column Photo Cards) -->
        <div class="about-infra-section" id="infrastructure">
          <div class="about-section-header-center">
            <span class="about-section-tag">CAMPUS AMENITIES</span>
            <h2 class="about-section-title">World-Class Infrastructure &amp; Facilities</h2>
            <div class="about-section-title-bar"></div>
            <p class="about-section-subtitle-text">
              Modern pharmaceutical learning facilities designed to deliver hands-on formulation, analytical, and clinical training.
            </p>
          </div>

          <div class="about-infra-3col-grid">
            <div class="about-facility-card">
              <div class="facility-img-wrap">
                <img src="{{ asset('assets/Home page/campus_cop.webp') }}" alt="Advanced Pharmacy Laboratories at SRGI Jhansi" class="facility-img" loading="lazy">
                <span class="facility-badge"><i class="fa-solid fa-flask-vial"></i> Pharmacy Labs</span>
              </div>
              <div class="facility-card-body">
                <h4 class="facility-title">Advanced Pharmaceutical Labs</h4>
                <p class="facility-desc">
                  PCI-compliant laboratories across Pharmaceutics, Pharmacology, Pharmaceutical Chemistry, Pharmacognosy, and Machine Room with modern instrumentation.
                </p>
              </div>
            </div>

            <div class="about-facility-card">
              <div class="facility-img-wrap">
                <img src="{{ asset('assets/Home page/campus_smart_class.webp') }}" alt="Smart Digital Classrooms at SRGI Pharmacy" class="facility-img" loading="lazy">
                <span class="facility-badge"><i class="fa-solid fa-chalkboard-user"></i> Smart Learning</span>
              </div>
              <div class="facility-card-body">
                <h4 class="facility-title">Smart Digital Classrooms</h4>
                <p class="facility-desc">
                  ICT-enabled lecture halls equipped with interactive audio-visual teaching aids that promote outcome-based pharmaceutical education and collaborative learning.
                </p>
              </div>
            </div>

            <div class="about-facility-card">
              <div class="facility-img-wrap">
                <img src="{{ asset('assets/Home page/campus_library.webp') }}" alt="Central Library & Digital Knowledge Centre at SRGI" class="facility-img" loading="lazy">
                <span class="facility-badge"><i class="fa-solid fa-book-open-reader"></i> Knowledge Centre</span>
              </div>
              <div class="facility-card-body">
                <h4 class="facility-title">Central Library &amp; Digital Centre</h4>
                <p class="facility-desc">
                  Comprehensive pharmacy volumes, national and international peer-reviewed pharmaceutical journals, reference pharmacopoeias, and e-library resources.
                </p>
              </div>
            </div>

            <div class="about-facility-card">
              <div class="facility-img-wrap">
                <img src="{{ asset('assets/courses3.jpg') }}" alt="Research & Analytical Instrumentation at SRGI Pharmacy" class="facility-img" loading="lazy">
                <span class="facility-badge"><i class="fa-solid fa-microscope"></i> R&amp;D Centre</span>
              </div>
              <div class="facility-card-body">
                <h4 class="facility-title">Research &amp; Innovation Centre</h4>
                <p class="facility-desc">
                  Dedicated formulation and herbal drug research space encouraging faculty-student publications, patents, GPAT preparation, and scientific projects.
                </p>
              </div>
            </div>

            <div class="about-facility-card">
              <div class="facility-img-wrap">
                <img src="{{ asset('assets/Home page/pillar_visit.webp') }}" alt="Industry & Hospital Exposure at SRGI Pharmacy" class="facility-img" loading="lazy">
                <span class="facility-badge"><i class="fa-solid fa-industry"></i> Industry Connect</span>
              </div>
              <div class="facility-card-body">
                <h4 class="facility-title">Industry &amp; Hospital Exposure</h4>
                <p class="facility-desc">
                  Regular industrial plant visits, clinical hospital internships, guest seminars from pharma leaders, and regulatory compliance orientation.
                </p>
              </div>
            </div>

            <div class="about-facility-card">
              <div class="facility-img-wrap">
                <img src="{{ asset('assets/Home page/campus_students.jpg') }}" alt="Student Mentorship & Placement Support at SRGI" class="facility-img" loading="lazy">
                <span class="facility-badge"><i class="fa-solid fa-user-gear"></i> Student Support</span>
              </div>
              <div class="facility-card-body">
                <h4 class="facility-title">Student Mentorship &amp; Support</h4>
                <p class="facility-desc">
                  One-on-one faculty mentoring, GPAT &amp; NIPER competitive exam guidance, soft-skills workshops, and dedicated campus placement assistance.
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- 7. Educational Philosophy Quote Banner -->
        <div class="about-philosophy-box" id="philosophy">
          <div class="philosophy-quote-mark">
            <i class="fa-solid fa-quote-left"></i>
          </div>
          <div class="philosophy-content">
            <span class="philosophy-tag">OUR PEDAGOGICAL VISION</span>
            <h3 class="philosophy-heading">Our Educational Philosophy</h3>
            <p class="philosophy-lead">
              "At SRGI College of Pharmacy, Jhansi, we believe that pharmaceutical education is a lifelong commitment to scientific discovery, healthcare quality, and compassionate service to humanity."
            </p>
            <p class="philosophy-sub">
              We empower future pharmacists to think critically, innovate responsibly, and uphold the highest standards of professional ethics in patient care, drug formulation, and healthcare research.
            </p>
          </div>
        </div>

        <!-- 8. Student Life & Community Section -->
        <div class="about-studentlife-wrapper" id="student-life">
          <div class="studentlife-content-col">
            <div class="studentlife-heading-box">
              <div class="studentlife-icon-wrap">
                <i class="fa-solid fa-users"></i>
              </div>
              <div>
                <span class="studentlife-tag">HOLISTIC CAMPUS EXPERIENCE</span>
                <h3 class="studentlife-title">Vibrant Student Life &amp; Activities</h3>
              </div>
            </div>
            <p class="studentlife-desc">
              Campus life at SRGI College of Pharmacy extends beyond classrooms through technical clubs, health outreach drives, athletic meets, and annual cultural celebrations:
            </p>

            <div class="studentlife-pills-grid">
              <div class="studentlife-pill"><i class="fa-solid fa-microphone-lines"></i><span>National Pharmacy Week</span></div>
              <div class="studentlife-pill"><i class="fa-solid fa-hospital"></i><span>Hospital &amp; Plant Visits</span></div>
              <div class="studentlife-pill"><i class="fa-solid fa-trophy"></i><span>Pharma Quizzes &amp; Seminars</span></div>
              <div class="studentlife-pill"><i class="fa-solid fa-hand-holding-heart"></i><span>Community Health Camps</span></div>
              <div class="studentlife-pill"><i class="fa-solid fa-volleyball"></i><span>Sports &amp; Athletic Meets</span></div>
              <div class="studentlife-pill"><i class="fa-solid fa-users-gear"></i><span>Student Clubs &amp; Societies</span></div>
              <div class="studentlife-pill"><i class="fa-solid fa-seedling"></i><span>Medicinal Herbal Garden</span></div>
              <div class="studentlife-pill"><i class="fa-solid fa-graduation-cap"></i><span>GPAT &amp; Career Mentorship</span></div>
            </div>
          </div>

          <div class="studentlife-showcase-col">
            <div class="studentlife-showcase-card">
              <img src="{{ asset('assets/Home page/campus_students.jpg') }}" alt="Vibrant Student Community at SRGI College of Pharmacy" class="studentlife-showcase-img" loading="lazy">
              <div class="studentlife-showcase-overlay">
                <span class="showcase-pill-badge">
                  <i class="fa-solid fa-sparkles"></i> Vibrant Student Life
                </span>
                <h4 class="showcase-card-title">Empowering Healthcare Leaders</h4>
                <p class="showcase-card-desc">
                  Cultivating clinical confidence, teamwork, and leadership through workshops, cultural fests, and student clubs.
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- 9. Why Choose SRGI (CMS Driven Numbered Grid) -->
        <div class="about-why-section" id="why-choose">
          <div class="about-section-header-center">
            <span class="about-section-tag">INSTITUTIONAL STRENGTHS</span>
            <h2 class="about-section-title">{{ $siteSettings['why_choose_heading'] ?? 'Why Choose SRGI College of Pharmacy?' }}</h2>
            <div class="about-section-title-bar"></div>
            <p class="about-section-subtitle-text">
              Key pillars that make SR Group of Institutions (College of Pharmacy), Jhansi a preferred destination for pharmacy aspirants.
            </p>
          </div>

          <div class="about-why-grid-12">
            @forelse($cmsBlocks['why_choose'] ?? [] as $wIdx => $wCard)
              <div class="why-card-item">
                <div class="why-card-number">{{ str_pad((string) ($wIdx + 1), 2, '0', STR_PAD_LEFT) }}</div>
                <div class="why-card-content">
                  <h4 class="why-card-title">{{ $wCard->title }}</h4>
                  @if($wCard->description)
                    <p class="why-card-text">{{ $wCard->description }}</p>
                  @endif
                </div>
              </div>
            @empty
              <div class="why-card-item">
                <div class="why-card-number">01</div>
                <div class="why-card-content">
                  <h4 class="why-card-title">Academic Excellence</h4>
                  <p class="why-card-text">Outcome-based education with experienced faculty members and student-centered learning approaches.</p>
                </div>
              </div>
            @endforelse
          </div>
        </div>

        <!-- 10. Vision & Future CTA Card -->
        <div class="about-cta-vision-box" id="future-vision">
          <div class="cta-vision-inner">
            <span class="cta-vision-badge">
              <i class="fa-solid fa-compass"></i> FUTURE-READY VISION
            </span>
            <h3 class="cta-vision-heading">Shaping the Future of Pharmaceutical Healthcare</h3>
            <p class="cta-vision-body">
              At SR Group of Institutions (College of Pharmacy), Jhansi, our mission is to nurture competent pharmacy professionals equipped with clinical insight, scientific rigor, and ethical commitment. Begin your academic journey in pharmacy with us today.
            </p>
            <div class="cta-vision-buttons">
              <a href="{{ route('page.admissions') }}" class="btn-cta-crimson">
                <i class="fa-solid fa-paper-plane"></i> Apply For Admission 2026-27
              </a>
              <a href="{{ route('page.contact') }}" class="btn-cta-outline">
                <i class="fa-solid fa-headset"></i> Contact Admission Cell
              </a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
@endsection
