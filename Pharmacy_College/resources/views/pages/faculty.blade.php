@extends('layouts.app')

@section('title', 'Faculty & Staff Directory | SR Group of Institutions (College of Pharmacy), Jhansi')
@section('meta_description', 'Meet the accomplished faculty members, mentors, and laboratory staff at SR Group of Institutions (College of Pharmacy), Jhansi.')
@section('meta_keywords', 'SRGI Pharmacy Faculty, Pharmacy Professors Jhansi, PCI Approved Faculty, College of Pharmacy Jhansi')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/faculty-cse.css') }}?v={{ filemtime(public_path('css/faculty-cse.css')) }}">
@endpush

@section('content')
  <!-- 1. Official CSE Style Page Banner -->
  <section class="page-view active" id="page-faculty">
    <div class="page-banner">
      <div class="container">
        <div class="banner-breadcrumb">
          <a href="{{ url('/') }}">Home</a>
          <i class="fa-solid fa-chevron-right"></i>
          <a href="{{ route('page.academics') }}">Academics</a>
          <i class="fa-solid fa-chevron-right"></i>
          <span>Faculty &amp; Staff</span>
        </div>
        <span class="banner-subtitle">ACADEMIC EXCELLENCE &amp; MENTORSHIP</span>
        <h1 class="banner-title">Faculty &amp; Staff Directory</h1>
        <div class="about-hero-tagline">
          <i class="fa-solid fa-chalkboard-user" style="color: var(--accent-yellow); margin-right: 8px;"></i>
          Experienced Educators, Pharmaceutical Mentors &amp; Technical Experts
        </div>
      </div>
    </div>

    <!-- 2. Faculty Directory Main Section -->
    <div class="faculty-directory-section">
      <div class="container">

        <!-- Search & Department Pill Filters -->
        <div class="faculty-search-filter-wrapper">
          <div class="faculty-search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="faculty-search-input" class="faculty-search-input" placeholder="Search faculty by name, designation, department, or qualification...">
          </div>

          <div class="faculty-filter-bar">
            <button class="faculty-filter-btn active" data-filter="all">
              All Members <span class="faculty-count-badge">{{ count($facultyPayload ?? []) }}</span>
            </button>
            <button class="faculty-filter-btn" data-filter="leadership">
              Leadership <span class="faculty-count-badge">0</span>
            </button>
            <button class="faculty-filter-btn" data-filter="pharmaceutics">
              Pharmaceutics <span class="faculty-count-badge">0</span>
            </button>
            <button class="faculty-filter-btn" data-filter="pharmacology">
              Pharmacology <span class="faculty-count-badge">0</span>
            </button>
            <button class="faculty-filter-btn" data-filter="pharmacognosy">
              Pharmacognosy <span class="faculty-count-badge">0</span>
            </button>
            <button class="faculty-filter-btn" data-filter="chemistry">
              Pharmaceutical Chemistry <span class="faculty-count-badge">0</span>
            </button>
            @if(!empty($staffPayload))
              <button class="faculty-filter-btn" data-filter="staff">
                Technical Staff <span class="faculty-count-badge">{{ count($staffPayload) }}</span>
              </button>
            @endif
          </div>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; flex-wrap: wrap; gap: 10px;">
          <h2 style="font-size: 1.22rem; font-weight: 800; color: #0b2545; margin: 0;">
            Teaching Faculty Directory
          </h2>
          <span id="faculty-displayed-count" style="font-size: 0.84rem; font-weight: 700; color: #475569;">
            Showing {{ count($facultyPayload ?? []) }} Faculty Members
          </span>
        </div>

        <!-- 4-Column CSE Gold-Bordered Faculty Cards Grid (SSR + JS Hydrated) -->
        <div class="faculty-grid" id="faculty-grid">
          @php
            $badgeColors = [
              'leadership' => '#0b2545',
              'pharmaceutics' => '#1d4ed8',
              'pharmacology' => '#d97706',
              'pharmacognosy' => '#059669',
              'chemistry' => '#0f766e',
            ];
          @endphp
          @foreach(collect($facultyPayload ?? []) as $item)
            @php
              $cat = strtolower((string) ($item['category'] ?? 'faculty'));
              $badgeColor = $badgeColors[$cat] ?? '#1d4ed8';
              $deptLabel = $item['department'] ?: ($item['specialization'] ?? 'Department of Pharmacy');
            @endphp
            <div class="faculty-card" data-id="{{ $item['id'] }}" data-category="{{ $item['category'] }}">
              <div class="faculty-card-img-box">
                @if(!empty($item['photo']))
                  <img src="{{ asset($item['photo']) }}" alt="{{ $item['name'] }}" loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                  <div class="faculty-placeholder-avatar" style="display: none; background: linear-gradient(145deg, #0b2545 0%, {{ $badgeColor }} 100%);">
                    <div class="f-avatar-circle">{{ $item['initials'] ?? 'FM' }}</div>
                    <div class="f-avatar-dept-tag">{{ $deptLabel }}</div>
                  </div>
                @else
                  <div class="faculty-placeholder-avatar" style="display: flex; background: linear-gradient(145deg, #0b2545 0%, {{ $badgeColor }} 100%);">
                    <div class="f-avatar-circle">{{ $item['initials'] ?? 'FM' }}</div>
                    <div class="f-avatar-dept-tag">{{ $deptLabel }}</div>
                  </div>
                @endif
                <span class="faculty-role-badge {{ $cat === 'leadership' ? 'leadership' : '' }}" style="background: {{ $badgeColor }};" title="{{ $item['position'] }}">
                  {{ $item['position'] }}
                </span>
              </div>

              <div class="faculty-card-body">
                <h3 class="faculty-card-name">{{ $item['name'] }}</h3>
                <div class="faculty-card-sub">{{ $item['qualification'] ?: $deptLabel }} &bull; {{ $item['experience'] }}</div>
                <div class="faculty-card-btn-group">
                  <button type="button" class="faculty-card-btn" onclick="openFacultyQuickModal({{ $item['id'] }})">
                    <span>View Profile</span>
                    <i class="fa-solid fa-arrow-right"></i>
                  </button>
                  <a href="/faculty-detail?id={{ $item['id'] }}" class="faculty-card-btn-outline" title="Full Bio Dossier">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                  </a>
                </div>
              </div>
            </div>
          @endforeach
        </div>

        @if (! empty($staffPayload))
          <div id="support-staff-section">
            <div class="support-staff-head">
              <h2 style="font-size: 1.22rem; font-weight: 800; color: #0b2545; margin: 0;">
                Laboratory &amp; Technical Support Staff
              </h2>
              <span style="font-size: 0.84rem; font-weight: 700; color: #475569;">
                {{ count($staffPayload) }} Team Members
              </span>
            </div>

            <div class="faculty-grid" id="support-staff-grid">
              @foreach ($staffPayload as $item)
                <article class="faculty-card" data-category="staff">
                  <div class="faculty-card-img-box">
                    @if (! empty($item['photo']))
                      <img src="{{ asset($item['photo']) }}" alt="{{ $item['name'] }}" loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                      <div class="faculty-placeholder-avatar" style="display: none; background: linear-gradient(145deg, #0b2545 0%, #475569 100%);">
                        <div class="f-avatar-circle">{{ $item['initials'] ?? 'ST' }}</div>
                        <div class="f-avatar-dept-tag">{{ $item['department'] }}</div>
                      </div>
                    @else
                      <div class="faculty-placeholder-avatar" style="display: flex; background: linear-gradient(145deg, #0b2545 0%, #475569 100%);">
                        <div class="f-avatar-circle">{{ $item['initials'] ?? 'ST' }}</div>
                        <div class="f-avatar-dept-tag">{{ $item['department'] }}</div>
                      </div>
                    @endif
                    <span class="faculty-role-badge" style="background: #475569;" title="{{ $item['position'] }}">
                      {{ $item['position'] }}
                    </span>
                  </div>
                  <div class="faculty-card-body">
                    <h3 class="faculty-card-name">{{ $item['name'] }}</h3>
                    <div class="faculty-card-sub">{{ $item['department'] }} &bull; {{ $item['experience'] }}</div>
                    <div class="faculty-card-btn-group">
                      <span class="faculty-card-btn" style="cursor: default;">
                        <span>{{ $item['staffType'] ?? 'Technical Staff' }}</span>
                        <i class="fa-solid fa-check"></i>
                      </span>
                    </div>
                  </div>
                </article>
              @endforeach
            </div>
          </div>
        @endif

        <!-- Bottom Advisory Box in Royal Navy -->
        <div class="faculty-cta-banner">
          <div style="max-width: 720px;">
            <h3 style="font-size: 1.3rem; font-weight: 800; color: #ffffff; margin: 0 0 8px;">
              Want to collaborate with our Faculty on Pharmaceutical Research?
            </h3>
            <p style="color: rgba(255, 255, 255, 0.88); font-size: 0.94rem; margin: 0; line-height: 1.55;">
              Our professors and research guides welcome interdisciplinary academic partnerships, industry formulation consulting, and guest lecture invitations at SRGI College of Pharmacy, Jhansi.
            </p>
          </div>
          <a href="{{ route('page.contact') }}" class="btn" style="background: linear-gradient(135deg, #f0bb0b, #d97706); color: #ffffff; padding: 12px 26px; border-radius: 8px; font-weight: 700; white-space: nowrap; text-decoration: none;">
            <i class="fa-solid fa-envelope"></i> Contact Department
          </a>
        </div>

      </div>
    </div>
  </section>

  <!-- INTERACTIVE FACULTY PROFILE MODAL -->
  <div class="faculty-modal-backdrop" id="faculty-profile-modal">
    <div class="faculty-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="fmodal-name">
      <aside class="faculty-modal-profile">
        <img id="fmodal-photo" src="{{ asset('assets/Home page/director_vivek_tomar.png') }}" alt="Faculty portrait" class="faculty-modal-img">
      </aside>

      <section class="faculty-modal-content">
        <header class="faculty-modal-header">
          <div>
            <h3 id="fmodal-name">Faculty Name</h3>
            <div id="fmodal-desig">Designation</div>
            <div class="faculty-modal-department">
              <i class="fa-solid fa-building-columns"></i>
              <span id="fmodal-dept">Department of Pharmacy</span>
            </div>
          </div>
          <button type="button" class="faculty-modal-close-btn" aria-label="Close Profile">&times;</button>
        </header>

        <div class="faculty-modal-body">
          <div class="faculty-modal-stats">
            <div class="faculty-modal-stat">
              <div>Experience</div>
              <strong id="fmodal-exp">10 Years</strong>
            </div>
            <div class="faculty-modal-stat">
              <div>Publications</div>
              <strong id="fmodal-publications">10+</strong>
            </div>
            <div class="faculty-modal-stat">
              <div>Patents / Guides</div>
              <strong id="fmodal-patents">1+</strong>
            </div>
          </div>

          <div class="faculty-detail-section">
            <h4><i class="fa-solid fa-graduation-cap"></i> Academic Credentials</h4>
            <table class="faculty-specs-table">
              <tr>
                <th>Highest Qualification</th>
                <td id="fmodal-qual">M. Pharm., PhD</td>
              </tr>
              <tr>
                <th>Specialization</th>
                <td id="fmodal-spec">Pharmaceutics</td>
              </tr>
              <tr>
                <th>Affiliation &amp; Approvals</th>
                <td>Approved by PCI, New Delhi &amp; Affiliated to AKTU / BTE UP</td>
              </tr>
            </table>
          </div>

          <div class="faculty-detail-section">
            <h4><i class="fa-solid fa-circle-info"></i> Academic Biography</h4>
            <p id="fmodal-bio" class="faculty-modal-bio">
              Faculty biography and research contributions...
            </p>
          </div>

          <div class="faculty-detail-section">
            <h4><i class="fa-solid fa-microscope"></i> Key Research Areas</h4>
            <div id="fmodal-research" class="faculty-modal-research"></div>
          </div>

          <div class="faculty-detail-section">
            <h4><i class="fa-solid fa-book-open"></i> Key Subjects Mentored</h4>
            <ul id="fmodal-subjects" class="faculty-modal-subjects"></ul>
          </div>

          <div class="faculty-modal-actions">
            <button type="button" class="btn btn-secondary" onclick="closeFacultyQuickModal()">Close</button>
            <a id="fmodal-detail-link" href="/faculty-detail?id=1" class="btn btn-primary">
              <i class="fa-solid fa-file-lines"></i> Open Full Dossier Page
            </a>
          </div>
        </div>
      </section>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  window.DB_FACULTY_DATA = @json($facultyPayload ?? []);
</script>
<script src="{{ asset('js/faculty.js') }}?v={{ filemtime(public_path('js/faculty.js')) }}"></script>
@endpush
