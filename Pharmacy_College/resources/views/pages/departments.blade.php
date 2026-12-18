@extends('layouts.app')

@section('title', 'Departments & Laboratories | SR Group of Institutions (College of Pharmacy), Jhansi')
@section('meta_description', 'Explore Academic Departments, PCI-Compliant Pharmacy Laboratories, Campus Facilities, and Instrumentation at SR Group of Institutions (College of Pharmacy), Jhansi.')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/departments-cse.css') }}?v={{ filemtime(public_path('css/departments-cse.css')) }}">
@endpush

@section('content')
  @php
    $themeVariants = ['cse', 'ee', 'me', 'ce'];
    $deptIcons = ['fa-flask-vial', 'fa-atom', 'fa-heart-pulse', 'fa-leaf', 'fa-notes-medical'];
    $deptImages = [
      asset('assets/Home page/campus_cop.webp'),
      asset('assets/Home page/campus_srcops.webp'),
      asset('assets/courses3.jpg'),
      asset('assets/Home page/campus_srcps.webp'),
      asset('assets/Home page/campus_library.webp'),
    ];
    $deptStories = [
      'PHC' => [
        'badge' => 'Formulation Division',
        'tag' => 'Pharmaceutics & Machine Room Labs',
        'p1' => 'The Department of Pharmaceutics focuses on dosage form design, industrial pharmacy, biopharmaceutics, pharmacokinetics, and novel drug delivery systems at SR Group of Institutions (College of Pharmacy), Jhansi.',
        'p2' => 'Equipped with modern tablet compression machines, dissolution apparatus, stability chambers, and sterile dispensing rooms, students gain real-world pharmaceutical manufacturing expertise.',
        'labs' => ['Pharmaceutics Laboratory', 'Industrial Pharmacy Machine Room', 'Novel Drug Delivery & Biopharmaceutics Lab'],
      ],
      'PCH' => [
        'badge' => 'Analytical Division',
        'tag' => 'Chemistry & Analytical Instrumentation',
        'p1' => 'The Department of Pharmaceutical Chemistry & Analysis imparts strong expertise in organic chemistry, medicinal chemistry, drug synthesis, and modern pharmaceutical quality control.',
        'p2' => 'Students perform titrimetric, chromatographic, and spectrophotometric assays inside PCI-compliant chemistry and central instrumentation laboratories.',
        'labs' => ['Pharmaceutical Chemistry Laboratory', 'Pharmaceutical Analysis Laboratory', 'Instrumentation Laboratory'],
      ],
      'PCL' => [
        'badge' => 'Clinical Division',
        'tag' => 'Pharmacology & Physiology Labs',
        'p1' => 'The Department of Pharmacology develops deep clinical knowledge of drug mechanisms, pharmacotherapeutics, toxicology, pathophysiology, and human anatomy & physiology.',
        'p2' => 'Hands-on simulation models, clinical case studies, and bioassay instrumentation train graduates for clinical research organizations and hospital pharmacy practice.',
        'labs' => ['Pharmacology Laboratory', 'Human Anatomy and Physiology Lab', 'Clinical Screening & Simulation Lab'],
      ],
      'PCG' => [
        'badge' => 'Natural Products',
        'tag' => 'Herbal Extraction & Biotech Labs',
        'p1' => 'The Department of Pharmacognosy & Biotechnology explores medicinal plant standardization, phytochemistry, herbal drug technology, and pharmaceutical biotechnology.',
        'p2' => 'Supported by the campus Medicinal Herbal Garden and Soxhlet extraction units, students study natural therapeutic compounds and biotechnological applications.',
        'labs' => ['Pharmacognosy Laboratory', 'Biochemistry/Biotechnology Lab', 'Medicinal Herbal Garden Unit'],
      ],
      'PHP' => [
        'badge' => 'Healthcare Practice',
        'tag' => 'Pharmacy Practice & Computer Labs',
        'p1' => 'The Department of Pharmacy Practice bridges clinical care, hospital dispensing, patient counselling, pharmacovigilance, and pharmaceutical computer applications.',
        'p2' => 'Students train in prescription audit, clinical documentation, community health awareness, and pharma informatics software.',
        'labs' => ['Computer Laboratory', 'Clinical Counselling & Hospital Practice Unit', 'Community Pharmacy Outreach Cell'],
      ],
    ];
  @endphp

  <section class="page-view active" id="page-departments">
    <!-- 1. Official CSE Style Dynamic Banner -->
    <div class="page-banner" id="departments-banner">
      <div class="container">
        <div class="banner-breadcrumb" id="bannerBreadcrumb">
          <a href="{{ url('/') }}">Home</a>
          <i class="fa-solid fa-chevron-right"></i>
          <a href="{{ route('page.academics') }}">Academics</a>
          <i class="fa-solid fa-chevron-right"></i>
          <span id="bannerCrumbText">Departments</span>
        </div>
        <span class="banner-subtitle" id="bannerSubtitle">PHARMACEUTICAL SCIENCES &bull; ACADEMIC DIVISIONS</span>
        <h1 class="banner-title" id="bannerTitle">Pharmacy Departments &amp; Laboratories</h1>
        <div class="about-hero-tagline" id="bannerTagline">
          <i class="fa-solid fa-building-columns" id="bannerIcon" style="color: var(--accent-yellow); margin-right: 8px;"></i>
          <span id="bannerTaglineText">{{ ($departments ?? collect())->count() }} Academic Departments &amp; {{ ($labs ?? collect())->count() }} PCI-Compliant Laboratories Delivering Pharmaceutical Mastery</span>
        </div>
      </div>
    </div>

    <div class="departments-page-wrapper" id="departments-content">
      <div class="container">

        <!-- 2. Quick Navigation Dept Filter Pills -->
        <div class="dept-nav-pills" id="departments">
          <a href="{{ route('page.departments') }}" class="dept-nav-pill all active" data-dept="all">
            <i class="fa-solid fa-layer-group"></i> All Departments ({{ ($departments ?? collect())->count() }})
          </a>
          @foreach($departments ?? [] as $dIdx => $dept)
            @php
              $variant = $themeVariants[$dIdx % count($themeVariants)];
              $deptSlug = \Illuminate\Support\Str::slug($dept->dept_name);
              $icon = $deptIcons[$dIdx % count($deptIcons)];
            @endphp
            <a href="#{{ $deptSlug }}" class="dept-nav-pill {{ $variant }}" data-dept="{{ $deptSlug }}">
              <i class="fa-solid {{ $icon }}"></i> {{ $dept->dept_name }}
            </a>
          @endforeach
        </div>

        <!-- 3. Department Cards (CSE Colored Top-Border Multi-Column Cards) -->
        @forelse($departments ?? [] as $dIdx => $dept)
          @php
            $variant = $themeVariants[$dIdx % count($themeVariants)];
            $deptSlug = \Illuminate\Support\Str::slug($dept->dept_name);
            $icon = $deptIcons[$dIdx % count($deptIcons)];
            $photo = $deptImages[$dIdx % count($deptImages)];
            $story = $deptStories[strtoupper((string) $dept->dept_code)] ?? null;
          @endphp
          <div id="{{ $deptSlug }}" class="dept-card-wrapper {{ $variant }}" data-dept-card="{{ $deptSlug }}">
            <div class="dept-card-header">
              <div class="dept-card-title-group">
                <div class="dept-icon-circle"><i class="fa-solid {{ $icon }}"></i></div>
                <h3>{{ $loop->iteration }}. DEPARTMENT OF {{ \Illuminate\Support\Str::upper($dept->dept_name) }}</h3>
              </div>
              <span class="dept-badge-pill">
                <i class="fa-solid fa-star"></i> {{ $dept->dept_code }} &bull; {{ $dept->employees_count ?? 0 }} Faculty
              </span>
            </div>

            <div class="dept-card-body">
              <div class="dept-story-grid">
                <div class="dept-story-text">
                  @if($story)
                    <p>{{ $story['p1'] }}</p>
                    <p>{{ $story['p2'] }}</p>
                  @else
                    <p>
                      The <strong>Department of {{ $dept->dept_name }}</strong> at SR Group of Institutions (College of Pharmacy), Jhansi delivers specialized theoretical instruction and hands-on practical training in accordance with Pharmacy Council of India (PCI) standards.
                    </p>
                    <p>
                      Operating from <strong>{{ $dept->location?->name ?? 'SRGI Pharmacy Academic Block' }}</strong>, the department supports UG, Diploma, and Research initiatives with experienced faculty mentorship.
                    </p>
                  @endif
                </div>

                <div class="dept-img-box">
                  <img src="{{ $photo }}" alt="{{ $dept->dept_name }} at SRGI College of Pharmacy" loading="lazy">
                  <span class="dept-img-tag">
                    <i class="fa-solid fa-flask"></i> {{ $story['tag'] ?? ($dept->location?->name ?? 'SRGI Pharmacy Labs') }}
                  </span>
                </div>
              </div>

              <div class="dept-sub-grid">
                <div class="dept-sub-col">
                  <h4><i class="fa-solid fa-flask"></i> Specialized Department Laboratories:</h4>
                  <ul class="dept-sub-list">
                    @foreach(($story['labs'] ?? ['Department Practical Laboratory', 'Research & Instrumentation Unit']) as $labName)
                      <li><i class="fa-solid fa-circle-check"></i> <span>{{ $labName }}</span></li>
                    @endforeach
                    @if($dept->location)
                      <li><i class="fa-solid fa-location-dot"></i> <span>Location: <strong>{{ $dept->location->name }}</strong> ({{ $dept->location->code }})</span></li>
                    @endif
                  </ul>
                </div>

                <div class="dept-sub-col">
                  <h4><i class="fa-solid fa-layer-group"></i> Academic &amp; Faculty Details:</h4>
                  <ul class="dept-sub-list">
                    <li><i class="fa-solid fa-hashtag"></i> <span>Department Code: <strong>{{ $dept->dept_code }}</strong></span></li>
                    <li><i class="fa-solid fa-users"></i> <span>Active Faculty Members: <strong>{{ $dept->employees_count ?? 0 }}</strong></span></li>
                    <li><i class="fa-solid fa-graduation-cap"></i> <span>Programmes Supported: D.Pharm, B.Pharm &amp; M.Pharm</span></li>
                    <li><i class="fa-solid fa-certificate"></i> <span>Compliance: PCI, AKTU Lucknow &amp; BTE UP</span></li>
                  </ul>
                  <div style="margin-top: 16px; display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ route('page.faculty') }}" class="btn btn-primary" style="padding: 8px 18px; font-size: 0.84rem; font-weight: 700;">
                      Meet Department Faculty &rarr;
                    </a>
                    <a href="{{ route('page.courses') }}" class="btn btn-gold" style="padding: 8px 18px; font-size: 0.84rem; font-weight: 700;">
                      View Programmes
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        @empty
          <div class="dept-card-wrapper cse">
            <div class="dept-card-body">
              <h3>No departments configured yet</h3>
              <p>Departments created in Admin Portal will appear here.</p>
            </div>
          </div>
        @endforelse

        <!-- Quick Switcher Bar for single department view -->
        <div id="deptQuickSwitcher" class="dept-switch-notice" style="display: none;">
          <p><i class="fa-solid fa-circle-info" style="color: #0b2545; margin-right: 6px;"></i> You are viewing a filtered department profile. Want to see all pharmacy departments?</p>
          <button type="button" class="btn" id="viewAllDeptsBtn" style="padding: 7px 18px; font-size: 0.84rem; background: #0b2545; color: #ffffff; font-weight: 700; border-radius: 20px; border: none; cursor: pointer;">
            <i class="fa-solid fa-layer-group"></i> View All {{ ($departments ?? collect())->count() }} Departments
          </button>
        </div>

        <!-- 4. PCI-Compliant Laboratories -->
        <div class="dept-infra-block" id="labs">
          <div class="dept-section-head">
            <h2><i class="fa-solid fa-flask-vial" style="color: #d4a307; margin-right: 8px;"></i> PCI-Compliant Laboratories</h2>
            <span class="dept-section-count">{{ ($labs ?? collect())->count() }} Active Laboratories</span>
          </div>

          <div class="dept-grid-3col">
            @forelse($labs ?? [] as $lab)
              <div class="dept-mini-card">
                <div class="dept-mini-meta">
                  <span class="dept-mini-code">{{ $lab->code }}</span>
                  @if($lab->capacity)
                    <span class="dept-mini-pill"><i class="fa-solid fa-users"></i> Cap: {{ $lab->capacity }}</span>
                  @endif
                </div>
                <h4>{{ $lab->name }}</h4>
                <p>Equipped for practical pharmaceutical instruction, quality testing, and research.</p>
              </div>
            @empty
              <div class="dept-mini-card">
                <p>Laboratories added in Admin Portal will appear here automatically.</p>
              </div>
            @endforelse
          </div>
        </div>

        <!-- 5. Campus Blocks, Library & Facilities -->
        <div class="dept-infra-block" id="facilities">
          <div class="dept-section-head">
            <h2><i class="fa-solid fa-building-columns" style="color: #0d47a1; margin-right: 8px;"></i> Campus Blocks, Library &amp; Facilities</h2>
            <span class="dept-section-count">{{ ($facilities ?? collect())->count() }} Campus Facilities</span>
          </div>

          <div class="dept-grid-3col">
            @forelse($facilities ?? [] as $fac)
              <div class="dept-mini-card">
                <div class="dept-mini-meta">
                  <span class="dept-mini-code">{{ $fac->code }}</span>
                  <span class="dept-mini-pill">{{ ucwords(str_replace('_', ' ', $fac->location_type)) }}</span>
                </div>
                <h4>{{ $fac->name }}</h4>
                @if($fac->capacity)
                  <p><i class="fa-solid fa-users" style="color: #d4a307; margin-right: 5px;"></i> Capacity: {{ $fac->capacity }} Persons</p>
                @endif
              </div>
            @empty
              <div class="dept-mini-card">
                <p>Campus blocks, libraries, and classrooms added in Admin Portal will appear here.</p>
              </div>
            @endforelse
          </div>
        </div>

        <!-- 6. Laboratory Equipment & Instruments -->
        <div class="dept-infra-block" id="lab-equipment">
          <div class="dept-section-head">
            <h2><i class="fa-solid fa-microscope" style="color: #16a34a; margin-right: 8px;"></i> Laboratory Equipment &amp; Instruments</h2>
            <span class="dept-section-count">{{ ($labItems ?? collect())->count() }} Inventory Instruments</span>
          </div>

          <div class="dept-grid-3col">
            @forelse($labItems ?? [] as $item)
              <div class="dept-mini-card">
                <div class="dept-mini-meta">
                  <span class="dept-mini-code">{{ $item->item_code }}</span>
                  <span class="dept-mini-pill">{{ ucfirst($item->category) }}</span>
                </div>
                <h4>{{ $item->name }}</h4>
                <p><i class="fa-solid fa-location-dot" style="color: #0d47a1; margin-right: 5px;"></i> {{ $item->location?->name ?? 'Pharmacy Laboratory' }}</p>
              </div>
            @empty
              <div class="dept-mini-card">
                <p>Equipment &amp; instruments added in Lab Inventory will appear here.</p>
              </div>
            @endforelse
          </div>
        </div>

      </div>
    </div>
  </section>
@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const deptCards = document.querySelectorAll('[data-dept-card]');
      const navPills = document.querySelectorAll('.dept-nav-pill');
      const switcherNotice = document.getElementById('deptQuickSwitcher');
      const viewAllBtn = document.getElementById('viewAllDeptsBtn');

      function switchDepartment(targetDept) {
        let matched = false;
        deptCards.forEach(card => {
          if (card.getAttribute('data-dept-card') === targetDept) {
            matched = true;
          }
        });
        if (targetDept !== 'all' && !matched) {
          targetDept = 'all';
        }

        navPills.forEach(pill => {
          pill.classList.toggle('active', pill.getAttribute('data-dept') === targetDept);
        });

        deptCards.forEach(card => {
          const cardDept = card.getAttribute('data-dept-card');
          card.style.display = (targetDept === 'all' || cardDept === targetDept) ? 'block' : 'none';
        });

        if (switcherNotice) {
          switcherNotice.style.display = targetDept === 'all' ? 'none' : 'flex';
        }
      }

      navPills.forEach(pill => {
        pill.addEventListener('click', function (e) {
          e.preventDefault();
          const target = this.getAttribute('data-dept') || 'all';
          switchDepartment(target);
        });
      });

      if (viewAllBtn) {
        viewAllBtn.addEventListener('click', function () {
          switchDepartment('all');
        });
      }

      if (window.location.hash) {
        const hashSlug = window.location.hash.replace('#', '').toLowerCase();
        if (hashSlug && !['labs', 'facilities', 'lab-equipment', 'departments'].includes(hashSlug)) {
          switchDepartment(hashSlug);
        }
      }
    });
  </script>
@endpush
