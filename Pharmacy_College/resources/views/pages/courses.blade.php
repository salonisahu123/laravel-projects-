@extends('layouts.app')

@section('title', 'Programmes Offered | SR Group of Institutions (College of Pharmacy), Jhansi')
@section('meta_description', 'Explore PCI Approved D.Pharm, B.Pharm, and M.Pharm (Pharmaceutics) courses at SR Group of Institutions (College of Pharmacy), Jhansi affiliated to AKTU & BTE UP.')
@section('meta_keywords', 'Pharmacy courses Jhansi, D.Pharm, B.Pharm, M.Pharm Pharmaceutics, PCI Approved Pharmacy College, AKTU BTE Pharmacy')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/courses-cse.css') }}?v={{ filemtime(public_path('css/courses-cse.css')) }}">
@endpush

@section('content')
  <section class="page-view active" id="page-courses">
    <!-- 1. Official CSE Style Page Banner -->
    <div class="page-banner">
      <div class="container">
        <div class="banner-breadcrumb">
          <a href="{{ url('/') }}">Home</a>
          <i class="fa-solid fa-chevron-right"></i>
          <a href="{{ route('page.academics') }}">Academics</a>
          <i class="fa-solid fa-chevron-right"></i>
          <span>Courses</span>
        </div>
        <span class="banner-subtitle">PHARMACEUTICAL SCIENCES &bull; PROGRAMMES</span>
        <h1 class="banner-title">Pharmacy Programmes Offered</h1>
        <div class="about-hero-tagline">
          <i class="fa-solid fa-award" style="color: var(--accent-yellow); margin-right: 8px;"></i>
          PCI Approved Diploma, Undergraduate &amp; Postgraduate Pharmacy Programmes
        </div>
      </div>
    </div>

    <div class="courses-page-section">
      <div class="container">

        <!-- 2. Top Overview & Apply Form Grid -->
        <div class="btech-overview-wrapper">

          <!-- Left Column: Pharmacy Programmes Overview Card -->
          <div class="btech-overview-card">
            <div>
              <span class="course-overview-pill">
                <i class="fa-solid fa-graduation-cap"></i> Academic Overview
              </span>
              <h2 class="btech-overview-title">College of Pharmacy Programmes</h2>
              <p class="btech-overview-desc">
                SR Group of Institutions (College of Pharmacy), Jhansi offers PCI-approved programmes designed to build a strong foundation in pharmaceutical sciences, drug formulation, pharmacology, and clinical healthcare applications. The curriculum includes:
              </p>

              <ul class="btech-curriculum-list">
                <li><i class="fa-solid fa-layer-group"></i> Core pharmaceutical science &amp; formulation subjects</li>
                <li><i class="fa-solid fa-flask-vial"></i> Specialized Pharmaceutics, Pharmacology, Chemistry &amp; Pharmacognosy tracks</li>
                <li><i class="fa-solid fa-microscope"></i> Hands-on laboratory &amp; Machine Room practical sessions</li>
                <li><i class="fa-solid fa-hospital-user"></i> Clinical hospital &amp; pharmaceutical plant training</li>
                <li><i class="fa-solid fa-diagram-project"></i> Final-year research project, GPAT &amp; career mentorship</li>
              </ul>

              <p class="btech-overview-desc" style="margin-bottom: 0;">
                The programmes prepare competent, ethical pharmacists capable of excelling in patient care, pharmaceutical R&amp;D, manufacturing quality control, and regulatory organizations.
              </p>
            </div>

            <!-- Highlight Key Metrics Strip -->
            <div class="btech-overview-pills">
              <div class="btech-overview-pill">
                <i class="fa-regular fa-clock"></i>
                <span>D.Pharm (2 Yrs) &bull; B.Pharm (4 Yrs)</span>
              </div>
              <div class="btech-overview-pill">
                <i class="fa-solid fa-certificate"></i>
                <span>PCI, AKTU &amp; BTE Approved</span>
              </div>
              <div class="btech-overview-pill">
                <i class="fa-solid fa-user-graduate"></i>
                <span>M.Pharm (Pharmaceutics) &bull; 2 Yrs</span>
              </div>
              <div class="btech-overview-pill">
                <i class="fa-solid fa-briefcase"></i>
                <span>95% Placement Support</span>
              </div>
            </div>
          </div>

          <!-- Right Column: Navy-Blue Apply Now Card -->
          <div class="btech-apply-card" id="btech-apply-card">
            <div class="btech-apply-header">
              <span class="btech-apply-badge">
                <i class="fa-solid fa-paper-plane"></i> Admissions 2026-27
              </span>
              <h3>Apply Now</h3>
              <p class="btech-apply-subtitle">Fill your details below for counselling &amp; admission assistance</p>
            </div>

            @if(session('success'))
              <div class="course-apply-alert">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
              </div>
            @endif

            <form id="btech-apply-form" action="{{ route('enquiries.store') }}" method="POST">
              @csrf
              <div class="btech-form-group">
                <input type="text" name="student_name" class="btech-form-input" placeholder="Enter Name *" required autocomplete="name">
              </div>

              <div class="btech-form-group">
                <input type="email" name="email" class="btech-form-input" placeholder="Enter Email Address *" required autocomplete="email">
              </div>

              <div class="btech-form-group">
                <div class="btech-phone-row">
                  <select class="btech-country-code" aria-label="Country Code">
                    <option value="+91">+91</option>
                  </select>
                  <input type="tel" name="phone" class="btech-form-input" placeholder="Enter Mobile Number *" required pattern="[0-9]{10}" maxlength="10" autocomplete="tel">
                </div>
              </div>

              <div class="btech-form-group">
                <select id="course-state-select" class="btech-form-select" required>
                  <option value="">Select State *</option>
                  <option value="Uttar Pradesh" selected>Uttar Pradesh</option>
                  <option value="Madhya Pradesh">Madhya Pradesh</option>
                  <option value="Delhi-NCR">Delhi-NCR</option>
                  <option value="Bihar">Bihar</option>
                  <option value="Rajasthan">Rajasthan</option>
                  <option value="Other">Other</option>
                </select>
              </div>

              <div class="btech-form-group">
                <select id="course-city-select" class="btech-form-select" required>
                  <option value="">Select City *</option>
                  <option value="Jhansi" selected>Jhansi</option>
                  <option value="Gwalior">Gwalior</option>
                  <option value="Kanpur">Kanpur</option>
                  <option value="Lucknow">Lucknow</option>
                  <option value="Lalitpur">Lalitpur</option>
                  <option value="Orai">Orai</option>
                  <option value="Other">Other</option>
                </select>
              </div>

              <input type="hidden" name="stream" id="course-apply-stream" value="Uttar Pradesh, Jhansi (Courses Page)">

              <div class="btech-form-group">
                <select name="course_name" id="btech-course-select" class="btech-form-select" required>
                  <option value="">Select Pharmacy Programme *</option>
                  @foreach($courses ?? [] as $optCourse)
                    <option value="{{ $optCourse->short_name ?: $optCourse->name }}" data-anchor="course-{{ \Illuminate\Support\Str::slug($optCourse->short_name ?: $optCourse->code) }}">
                      {{ $optCourse->name }} ({{ $optCourse->short_name }}) - {{ $optCourse->duration_years }} {{ $optCourse->duration_years == 1 ? 'Yr' : 'Yrs' }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="btech-form-group">
                <div class="btech-captcha-row">
                  <span class="btech-captcha-badge" id="courses-captcha-badge" onclick="refreshCoursesCaptcha()" title="Click to refresh captcha">
                    <span id="courses-captcha-code">7a4f19</span>
                    <i class="fa-solid fa-arrows-rotate" style="font-size: 0.85rem; color: #0d47a1;"></i>
                  </span>
                  <input type="text" id="courses-captcha-input" class="btech-form-input" placeholder="Enter Captcha *" required autocomplete="off">
                </div>
              </div>

              <div class="btech-consent">
                <input type="checkbox" id="btech-consent-check" required checked>
                <label for="btech-consent-check">
                  I authorise SR Group of Institutions (College of Pharmacy), Jhansi &amp; its representatives to contact me via Call, SMS, Email, or WhatsApp.
                </label>
              </div>

              <button type="submit" class="btech-submit-btn">
                <i class="fa-solid fa-paper-plane"></i> Apply Now
              </button>
            </form>
          </div>

        </div>

        <!-- 3. Section: Our Programs -->
        <div class="our-program-container">
          <h2 class="our-program-heading">Our Programs</h2>

          <!-- Quick Programme Jump Bar -->
          @if(($courses ?? collect())->isNotEmpty())
            <div class="course-jump-nav">
              <span style="font-weight: 700; color: var(--primary-dark); font-size: 0.88rem; display: flex; align-items: center; gap: 6px; padding-right: 6px;">
                <i class="fa-solid fa-filter" style="color: var(--primary-blue);"></i> Jump to Programme:
              </span>
              @foreach($courses as $cNavIdx => $cNav)
                @php
                  $navSlug = \Illuminate\Support\Str::slug($cNav->short_name ?: $cNav->code);
                @endphp
                <a href="#course-{{ $navSlug }}" class="course-jump-link {{ $cNavIdx === 0 ? 'active' : '' }}">
                  <i class="fa-solid fa-chevron-right" style="font-size: 0.7rem; color: var(--accent-red);"></i>
                  {{ $cNav->name }} ({{ $cNav->short_name }})
                </a>
              @endforeach
            </div>
          @endif

          <!-- Detailed Program Cards (DB Driven) -->
          @forelse($courses ?? [] as $course)
            @php
              $anchorSlug = \Illuminate\Support\Str::slug($course->short_name ?: $course->code);
              $courseValue = $course->short_name ?: $course->name;
              $levelText = stripos($courseValue . ' ' . $course->name, 'diploma') !== false
                  ? 'Diploma'
                  : (stripos($courseValue . ' ' . $course->name, 'master') !== false || stripos($courseValue, 'm.') !== false ? 'PG' : 'UG');
              $durationLabel = $course->duration_years . ' ' . ($course->duration_years == 1 ? 'Year' : 'Years') . ' (' . $course->total_semesters . ' ' . ($course->total_semesters == 1 ? 'Semester' : 'Semesters') . ')';
            @endphp
            <div class="program-card-block" id="course-{{ $anchorSlug }}">
              <div id="{{ $anchorSlug }}"></div>
              <div class="program-banner-header">
                <h3 class="program-title-text">
                  <i class="fa-solid fa-graduation-cap" style="color: var(--accent-yellow);"></i>
                  {{ $course->name }} ({{ $course->short_name }})
                </h3>
                <div class="program-badge-pills">
                  <span class="program-badge-pill seats"><i class="fa-solid fa-chair"></i> {{ $course->intake_capacity }} Seats</span>
                  <span class="program-badge-pill duration"><i class="fa-regular fa-clock"></i> {{ $durationLabel }}</span>
                  <span class="program-badge-pill level"><i class="fa-solid fa-award"></i> {{ $levelText }}</span>
                </div>
              </div>

              <div class="program-details-body">
                <div class="program-details-grid">
                  <div class="program-info-col">
                    <div class="program-info-row">
                      <span class="program-label"><i class="fa-solid fa-hashtag"></i> Program Code:</span>
                      <span class="program-val">{{ $course->code }}</span>
                    </div>
                    <div class="program-info-row">
                      <span class="program-label"><i class="fa-solid fa-award"></i> Credential Type:</span>
                      <span class="program-val">{{ $levelText }}</span>
                    </div>
                    <div class="program-info-row">
                      <span class="program-label"><i class="fa-solid fa-building-columns"></i> Institution:</span>
                      <span class="program-val">College of Pharmacy (SRGI Jhansi)</span>
                    </div>
                    <div class="program-info-row">
                      <span class="program-label"><i class="fa-solid fa-calendar-check"></i> Program Type:</span>
                      <span class="program-val">Full Time Regular</span>
                    </div>
                    <div class="program-info-row">
                      <span class="program-label"><i class="fa-regular fa-hourglass-half"></i> Program Length:</span>
                      <span class="program-val">{{ $durationLabel }}</span>
                    </div>
                  </div>

                  <div class="program-info-col">
                    <div class="program-info-row">
                      <span class="program-label"><i class="fa-solid fa-location-dot"></i> Location:</span>
                      <span class="program-val">SRGI Campus, Jhansi (U.P.)</span>
                    </div>
                    <div class="program-info-row">
                      <span class="program-label"><i class="fa-solid fa-envelope"></i> Email:</span>
                      <span class="program-val"><a href="mailto:srgi.directorph@gmail.com">srgi.directorph@gmail.com</a></span>
                    </div>
                    <div class="program-info-row">
                      <span class="program-label"><i class="fa-solid fa-chair"></i> Intake Seats:</span>
                      <span class="program-val" style="color: var(--primary-blue); font-weight: 700;">{{ $course->intake_capacity }} Seats</span>
                    </div>
                    <div class="program-info-row">
                      <span class="program-label"><i class="fa-solid fa-certificate"></i> Approval &amp; Affiliation:</span>
                      <span class="program-val">{{ $course->approval_body }} | {{ $course->affiliation }}</span>
                    </div>
                    <div class="program-info-row">
                      <span class="program-label"><i class="fa-solid fa-id-card-clip"></i> Requirements:</span>
                      <span class="program-val">{{ $course->eligibility ?: '10+2 with Physics, Chemistry & Biology / Mathematics' }}</span>
                    </div>
                  </div>
                </div>

                <div class="program-specializations-row">
                  <span class="program-label">
                    <i class="fa-solid fa-book-bookmark"></i> Curriculum Highlights ({{ $course->subjects->count() }} Active Subjects):
                  </span>
                  @if($course->subjects->isNotEmpty())
                    <div class="program-subject-chips">
                      @foreach($course->subjects->take(8) as $sub)
                        <span class="program-subject-chip">
                          <code>{{ $sub->subject_code }}</code> {{ $sub->subject_name }} (Sem {{ $sub->semester_no }})
                        </span>
                      @endforeach
                    </div>
                  @else
                    <span class="program-specialization-text">
                      PCI-prescribed curriculum covering Pharmaceutical Sciences, Practical Labs, and Industry/Hospital Training.
                    </span>
                  @endif
                </div>

                <div class="program-card-actions">
                  <div style="font-size: 0.88rem; color: #64748b; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-circle-check" style="color: #16a34a;"></i>
                    <span>Admissions Open for Academic Session 2026-27</span>
                  </div>
                  <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ route('page.departments') }}" class="btn btn-primary" style="padding: 9px 18px; font-weight: 700; font-size: 0.85rem;">
                      Explore Departments
                    </a>
                    <a href="#btech-apply-card" class="program-apply-cta" onclick="selectCourseProgram(@js($courseValue))">
                      <i class="fa-solid fa-paper-plane"></i> Apply for this Programme
                    </a>
                  </div>
                </div>
              </div>
            </div>
          @empty
            <div class="program-card-block" id="course-dpharm">
              <div class="program-details-body">
                <h3>No active courses found</h3>
                <p>Courses added in the Admin Portal will appear here automatically.</p>
              </div>
            </div>
          @endforelse
        </div>

      </div>
    </div>
  </section>
@endsection

@push('scripts')
  <script>
    function selectCourseProgram(courseVal) {
      var select = document.getElementById('btech-course-select');
      if (select) {
        select.value = courseVal;
      }
    }

    function refreshCoursesCaptcha() {
      var codeEl = document.getElementById('courses-captcha-code');
      if (codeEl) {
        codeEl.textContent = Math.random().toString(16).substring(2, 8);
      }
    }

    (function () {
      var form = document.getElementById('btech-apply-form');
      if (!form) return;

      var stateSel = document.getElementById('course-state-select');
      var citySel = document.getElementById('course-city-select');
      var streamInput = document.getElementById('course-apply-stream');

      function syncStreamLocation() {
        if (streamInput && stateSel && citySel) {
          streamInput.value = (citySel.value || 'Jhansi') + ', ' + (stateSel.value || 'Uttar Pradesh') + ' (Courses Page)';
        }
      }

      if (stateSel) stateSel.addEventListener('change', syncStreamLocation);
      if (citySel) citySel.addEventListener('change', syncStreamLocation);

      form.addEventListener('submit', function (e) {
        syncStreamLocation();
        var expected = (document.getElementById('courses-captcha-code')?.textContent || '').trim();
        var entered = (document.getElementById('courses-captcha-input')?.value || '').trim();
        if (entered.toLowerCase() !== expected.toLowerCase()) {
          e.preventDefault();
          alert('Please enter the matching captcha code shown on screen.');
          refreshCoursesCaptcha();
        }
      });
    })();
  </script>
@endpush
