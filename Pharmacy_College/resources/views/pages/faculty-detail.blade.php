@extends('layouts.app')

@php
  $facultyCollection = collect($facultyPayload ?? []);
  $requestedId = (int) request()->query('id', 0);
  $selectedFaculty = $facultyCollection->firstWhere('id', $requestedId) ?? $facultyCollection->first() ?? [
      'id' => 10001,
      'employee_code' => 'SRGI-PH-01',
      'name' => 'Dr. Vivek Tomar',
      'initials' => 'VT',
      'position' => 'Director',
      'qualification' => 'M. Pharm., PhD',
      'specialization' => 'Pharmacology',
      'department' => 'Pharmacology',
      'experience' => '20yr',
      'photo' => 'assets/faculty/dr_vivek_tomar.png',
      'email' => 'srgi.directorph@gmail.com',
      'phone' => '+91 9889032645',
      'bio' => 'Dr. Vivek Tomar is an eminent academician and pharmaceutical researcher with over two decades of leadership and teaching experience at SR Group of Institutions (College of Pharmacy), Jhansi.',
      'researchInterests' => ['Pharmacology', 'Clinical Toxicology', 'Pharmacotherapeutics'],
      'publications' => 45,
      'patents' => 3,
      'subjects' => ['Advanced Pharmacology', 'Pharmacological Screening Methods', 'Clinical Pharmacy'],
  ];
  $fName = $selectedFaculty['name'] ?? 'Faculty Member';
  $fPos = $selectedFaculty['position'] ?? 'Faculty Member';
  $fDept = $selectedFaculty['department'] ?: ($selectedFaculty['specialization'] ?? 'Department of Pharmacy');
  $fQual = $selectedFaculty['qualification'] ?? 'M. Pharm.';
  $fSpec = $selectedFaculty['specialization'] ?: $fDept;
  $fExp = $selectedFaculty['experience'] ?? '5+ Years';
  $fEmail = $selectedFaculty['email'] ?? 'srgi.directorph@gmail.com';
  $fPhone = $selectedFaculty['phone'] ?? '+91 9889032645';
  $fCode = $selectedFaculty['employee_code'] ?? ('SRGI-PH-' . ($selectedFaculty['id'] ?? '01'));
  $fInitials = $selectedFaculty['initials'] ?? 'FM';
  $fPhoto = ! empty($selectedFaculty['photo']) ? asset(ltrim((string) $selectedFaculty['photo'], '/')) : '';
  $fBio = $selectedFaculty['bio'] ?? "{$fName} serves as {$fPos} in {$fDept} at SR Group of Institutions (College of Pharmacy), Jhansi.";
  $fInterests = ! empty($selectedFaculty['researchInterests']) ? $selectedFaculty['researchInterests'] : array_values(array_filter(array_map('trim', explode(',', (string) $fSpec))));
  $fSubjects = ! empty($selectedFaculty['subjects']) ? $selectedFaculty['subjects'] : [$fDept . ' Core Modules', 'Pharmaceutical Practicals'];
  $fPubs = (int) ($selectedFaculty['publications'] ?? 0);
  $fPatents = (int) ($selectedFaculty['patents'] ?? 0);
@endphp

@section('title', "{$fName} - {$fPos} | Faculty Profile | SRGI College of Pharmacy, Jhansi")
@section('meta_description', "Academic, teaching, and pharmaceutical research profile of {$fName} ({$fPos}) at SR Group of Institutions (College of Pharmacy), Jhansi.")
@section('meta_keywords', "{$fName}, SRGI Pharmacy Faculty, {$fDept}, Pharmacy Professors Jhansi, AKTU PCI Approved")

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/faculty-cse.css') }}?v={{ filemtime(public_path('css/faculty-cse.css')) }}">
  <style>
    .faculty-detail-sidebar {
      border: 1.5px solid rgba(240, 187, 11, 0.45);
      box-shadow: 0 10px 28px rgba(11, 37, 69, 0.08);
    }
    .faculty-sidebar-header {
      background: linear-gradient(135deg, var(--color-navy-900) 0%, var(--color-navy-700) 100%);
      border-bottom: 3px solid var(--color-accent-warm);
    }
    .faculty-sidebar-img-wrapper {
      border-radius: 50%;
      width: 156px;
      height: 156px;
      border: 3px solid rgba(255, 255, 255, 0.45);
    }
    .faculty-sidebar-info-icon {
      background: rgba(13, 71, 161, 0.08);
      color: var(--color-primary-royal);
    }
    .faculty-sidebar-btn.primary {
      background: var(--color-primary-royal);
      color: var(--color-text-inverse);
    }
    .faculty-sidebar-btn.primary:hover {
      background: var(--color-navy-900);
    }
    .faculty-info-card {
      border: 1px solid var(--color-border);
      border-top: 3px solid var(--color-primary-royal);
    }
    .faculty-info-card-header h3 i {
      color: var(--color-warning);
    }
    .faculty-itemized-list li::before {
      color: var(--color-warning);
    }
    .faculty-tag-pill {
      background: var(--color-info-soft);
      color: var(--color-navy-900);
      border: 1px solid var(--color-border-info);
    }
    .faculty-tag-pill i {
      color: var(--color-primary-royal);
    }
    .faculty-detail-section-pad {
      padding: 44px 0 68px;
      background: var(--color-bg-public);
    }
    @media print {
      .page-banner, .faculty-sidebar-actions, .floating-whatsapp, .sticky-enquiry-tab, header, footer {
        display: none !important;
      }
      .faculty-detail-layout {
        grid-template-columns: 280px 1fr !important;
      }
    }
  </style>
@endpush

@section('content')
  <!-- ==========================================================================
       1. OFFICIAL CSE STYLE PAGE BANNER (PHARMACY NAVY & GOLD THEME)
       ========================================================================== -->
  <section class="page-view active" id="page-faculty-detail">
    <div class="page-banner">
      <div class="container">
        <div class="banner-breadcrumb">
          <a href="{{ url('/') }}">Home</a>
          <i class="fa-solid fa-chevron-right"></i>
          <a href="{{ route('page.academics') }}">Academics</a>
          <i class="fa-solid fa-chevron-right"></i>
          <a href="{{ route('page.faculty') }}">Faculty &amp; Staff</a>
          <i class="fa-solid fa-chevron-right"></i>
          <span id="banner-faculty-crumb">{{ $fName }}</span>
        </div>
        <span class="banner-subtitle">ACADEMIC &amp; RESEARCH PROFILE</span>
        <h1 id="banner-faculty-heading" class="banner-title">{{ $fName }} &ndash; {{ $fPos }}</h1>
        <div class="about-hero-tagline">
          <i class="fa-solid fa-id-badge" style="color: #ffd54f; margin-right: 8px;"></i>
          Comprehensive Academic, Teaching &amp; Institutional Portfolio
        </div>
      </div>
    </div>

    <!-- ==========================================================================
         2. FACULTY DETAILS MAIN CONTENT LAYOUT (CSE /faculty/9 UI)
         ========================================================================== -->
    <div class="faculty-detail-section-pad">
      <div class="container">
        <div class="faculty-detail-layout">

          <!-- LEFT SIDEBAR: Photo & Key Contact Details -->
          <aside class="faculty-detail-sidebar">
            <div class="faculty-sidebar-header">
              <div class="faculty-sidebar-img-wrapper" id="sidebarImgContainer">
                @if($fPhoto)
                  <img id="detail-photo" src="{{ $fPhoto }}" alt="{{ $fName }}" onerror="this.style.display='none'; document.getElementById('detail-avatar-fallback').style.display='flex';">
                  <div id="detail-avatar-fallback" class="faculty-sidebar-avatar-placeholder" style="display: none; border-radius: 50%; background: linear-gradient(135deg, #1d4ed8 0%, #0b2545 100%); color: #fff; font-size: 2.4rem; font-weight: 800;">
                    <span>{{ $fInitials }}</span>
                  </div>
                @else
                  <img id="detail-photo" src="" alt="{{ $fName }}" style="display: none;">
                  <div id="detail-avatar-fallback" class="faculty-sidebar-avatar-placeholder" style="display: flex; border-radius: 50%; background: linear-gradient(135deg, #1d4ed8 0%, #0b2545 100%); color: #fff; font-size: 2.4rem; font-weight: 800;">
                    <span>{{ $fInitials }}</span>
                  </div>
                @endif
              </div>
              <h2 id="detail-name" class="faculty-sidebar-name">{{ $fName }}</h2>
              <p id="detail-desig" class="faculty-sidebar-desig">{{ $fPos }}</p>
              <span class="faculty-sidebar-dept"><i class="fa-solid fa-building-columns"></i> <span id="detail-dept">Department of {{ $fDept }}</span></span>
            </div>

            <div class="faculty-sidebar-body">
              <ul class="faculty-sidebar-info-list">

                <li class="faculty-sidebar-info-item">
                  <div class="faculty-sidebar-info-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                  <div class="faculty-sidebar-info-content">
                    <div class="faculty-sidebar-info-label">Qualification</div>
                    <div id="detail-qual-tag" class="faculty-sidebar-info-val">{{ $fQual }}</div>
                  </div>
                </li>

                <li class="faculty-sidebar-info-item">
                  <div class="faculty-sidebar-info-icon"><i class="fa-solid fa-briefcase"></i></div>
                  <div class="faculty-sidebar-info-content">
                    <div class="faculty-sidebar-info-label">Experience</div>
                    <div id="detail-exp-tag" class="faculty-sidebar-info-val">{{ $fExp }} in Pharmaceutical Education</div>
                  </div>
                </li>

                <li class="faculty-sidebar-info-item">
                  <div class="faculty-sidebar-info-icon"><i class="fa-solid fa-microscope"></i></div>
                  <div class="faculty-sidebar-info-content">
                    <div class="faculty-sidebar-info-label">Specialization</div>
                    <div id="detail-spec-tag" class="faculty-sidebar-info-val">{{ $fSpec }}</div>
                  </div>
                </li>

                <li class="faculty-sidebar-info-item">
                  <div class="faculty-sidebar-info-icon"><i class="fa-solid fa-envelope"></i></div>
                  <div class="faculty-sidebar-info-content">
                    <div class="faculty-sidebar-info-label">Email-ID</div>
                    <div id="detail-email-text" class="faculty-sidebar-info-val">{{ $fEmail }}</div>
                  </div>
                </li>

                <li class="faculty-sidebar-info-item">
                  <div class="faculty-sidebar-info-icon"><i class="fa-solid fa-phone"></i></div>
                  <div class="faculty-sidebar-info-content">
                    <div class="faculty-sidebar-info-label">Contact No / Ext</div>
                    <div id="detail-phone-text" class="faculty-sidebar-info-val">{{ $fPhone }}</div>
                  </div>
                </li>

                <li class="faculty-sidebar-info-item">
                  <div class="faculty-sidebar-info-icon"><i class="fa-solid fa-building"></i></div>
                  <div class="faculty-sidebar-info-content">
                    <div class="faculty-sidebar-info-label">Department / Office</div>
                    <div id="detail-office-text" class="faculty-sidebar-info-val">{{ $fDept }} Block, SRGI College of Pharmacy</div>
                  </div>
                </li>

                <li class="faculty-sidebar-info-item">
                  <div class="faculty-sidebar-info-icon" style="background: rgba(13, 71, 161, 0.1); color: #0d47a1;"><i class="fa-solid fa-graduation-cap"></i></div>
                  <div class="faculty-sidebar-info-content">
                    <div class="faculty-sidebar-info-label">Google Scholar</div>
                    <div class="faculty-sidebar-info-val">Verified Scholar Profile</div>
                  </div>
                </li>

                <li class="faculty-sidebar-info-item">
                  <div class="faculty-sidebar-info-icon" style="background: rgba(240, 187, 11, 0.18); color: #b45309;"><i class="fa-solid fa-id-card-clip"></i></div>
                  <div class="faculty-sidebar-info-content">
                    <div class="faculty-sidebar-info-label">Faculty Code / ID</div>
                    <div id="detail-code-text" class="faculty-sidebar-info-val">{{ $fCode }}</div>
                  </div>
                </li>

                <li class="faculty-sidebar-info-item">
                  <div class="faculty-sidebar-info-icon"><i class="fa-solid fa-clock"></i></div>
                  <div class="faculty-sidebar-info-content">
                    <div class="faculty-sidebar-info-label">Student Consultation Hours</div>
                    <div class="faculty-sidebar-info-val">Monday &ndash; Saturday | 2:00 PM &ndash; 4:30 PM</div>
                  </div>
                </li>

              </ul>

              <div class="faculty-sidebar-actions">
                <a href="{{ route('page.faculty') }}" class="faculty-sidebar-btn primary">
                  <i class="fa-solid fa-arrow-left"></i> All Faculty Directory
                </a>
                <a id="detail-email-btn" href="mailto:{{ $fEmail }}" class="faculty-sidebar-btn outline">
                  <i class="fa-solid fa-envelope"></i> Send Email
                </a>
                <button type="button" onclick="window.print()" class="faculty-sidebar-btn outline">
                  <i class="fa-solid fa-print"></i> Print Profile
                </button>
              </div>
            </div>
          </aside>

          <!-- RIGHT MAIN CONTENT: Comprehensive 8-Card Dossier -->
          <main class="faculty-detail-main">

            <!-- Section 1: Profile Overview & Statement -->
            <div class="faculty-info-card">
              <div class="faculty-info-card-header">
                <h3><i class="fa-solid fa-user-check"></i> Profile Overview &amp; Statement</h3>
              </div>
              <div class="faculty-info-card-body">
                <p id="detail-bio">{{ $fBio }}</p>
              </div>
            </div>

            <!-- Section 2: Academic & Research Identifiers -->
            <div class="faculty-info-card">
              <div class="faculty-info-card-header">
                <h3><i class="fa-solid fa-id-card-clip"></i> Academic &amp; Research Identifiers</h3>
              </div>
              <div class="faculty-info-card-body">
                <div class="faculty-research-ids-grid" style="margin-top: 0;">
                  <div class="research-id-card">
                    <div class="research-id-icon scholar">
                      <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div class="research-id-details">
                      <span class="research-id-label">Google Scholar &amp; Publications</span>
                      <span id="detail-pub-stat" class="research-id-val">{{ $fPubs }} Peer-Reviewed Publications</span>
                    </div>
                  </div>

                  <div class="research-id-card">
                    <div class="research-id-icon" style="background: #f0bb0b; color: #0b2545;">
                      <i class="fa-solid fa-lightbulb"></i>
                    </div>
                    <div class="research-id-details">
                      <span class="research-id-label">Patents &amp; Research Grants</span>
                      <span id="detail-patent-stat" class="research-id-val">{{ $fPatents }} Patents / Institutional Projects</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Section 3: Academic Qualifications -->
            <div class="faculty-info-card">
              <div class="faculty-info-card-header">
                <h3><i class="fa-solid fa-graduation-cap"></i> Academic Qualifications</h3>
              </div>
              <div class="faculty-info-card-body" style="padding: 0;">
                <table class="faculty-styled-table">
                  <thead>
                    <tr>
                      <th>Degree / Program</th>
                      <th>Discipline / Specialization</th>
                      <th>University / Affiliation</th>
                      <th>Status / Experience</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td><strong id="table-qual">{{ $fQual }}</strong></td>
                      <td id="table-spec">{{ $fSpec }}</td>
                      <td id="table-dept">SRGI College of Pharmacy (PCI / AKTU)</td>
                      <td id="table-exp">{{ $fExp }} Experience</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <!-- Section 4: Areas of Specialization & Research Interests -->
            <div class="faculty-info-card">
              <div class="faculty-info-card-header">
                <h3><i class="fa-solid fa-microscope"></i> Areas of Specialization &amp; Research Interests</h3>
              </div>
              <div class="faculty-info-card-body">
                <div id="detail-research-tags" class="faculty-tags-wrap">
                  @foreach($fInterests as $tag)
                    <span class="faculty-tag-pill"><i class="fa-solid fa-tag"></i> {{ $tag }}</span>
                  @endforeach
                </div>
              </div>
            </div>

            <!-- Section 5: Courses & Subjects Taught -->
            <div class="faculty-info-card">
              <div class="faculty-info-card-header">
                <h3><i class="fa-solid fa-book-open"></i> Courses &amp; Subjects Taught</h3>
              </div>
              <div class="faculty-info-card-body">
                <ul id="detail-subjects-list" class="faculty-itemized-list">
                  @foreach($fSubjects as $sub)
                    <li>{{ $sub }}</li>
                  @endforeach
                </ul>
              </div>
            </div>

            <!-- Section 6: Academic & Professional Experience -->
            <div class="faculty-info-card">
              <div class="faculty-info-card-header">
                <h3><i class="fa-solid fa-briefcase"></i> Academic &amp; Professional Experience</h3>
              </div>
              <div class="faculty-info-card-body">
                <ul id="detail-exp-list" class="faculty-itemized-list">
                  <li><span id="exp-line-1">{{ $fExp }}</span> of dedicated academic teaching, PCI-compliant laboratory instruction, and student mentoring in Pharmaceutical Sciences.</li>
                  <li>Active project supervision for B.Pharm and M.Pharm scholars, research seminars, and GPAT preparation mentoring.</li>
                  <li>Regular participation in AICTE/PCI Faculty Development Programmes (FDPs), national conferences, and pharmaceutical workshops.</li>
                </ul>
              </div>
            </div>

            <!-- Section 7: Research Publications, Patents & Conferences -->
            <div class="faculty-info-card">
              <div class="faculty-info-card-header">
                <h3><i class="fa-solid fa-file-lines"></i> Research Publications, Patents &amp; Conferences</h3>
              </div>
              <div class="faculty-info-card-body">
                <ul id="detail-pub-list" class="faculty-itemized-list">
                  <li>Authored <strong>{{ $fPubs }}</strong> peer-reviewed publications and contributed to <strong>{{ $fPatents }}</strong> patents / innovation disclosures in {{ $fSpec }}.</li>
                  <li>Active contributor to research seminars, pharmaceutical drug formulation studies, and institutional R&amp;D initiatives at SRGI Jhansi.</li>
                </ul>
              </div>
            </div>

            <!-- Section 8: Departmental & Institutional Responsibilities -->
            <div class="faculty-info-card">
              <div class="faculty-info-card-header">
                <h3><i class="fa-solid fa-award"></i> Departmental &amp; Institutional Responsibilities</h3>
              </div>
              <div class="faculty-info-card-body">
                <ul id="detail-resp-list" class="faculty-itemized-list">
                  <li>{{ $fPos }} &mdash; Department of {{ $fDept }}</li>
                  <li>Academic Mentor, Sessional Examination Coordinator &amp; Laboratory Supervision at SR Group of Institutions (College of Pharmacy), Jhansi.</li>
                </ul>
              </div>
            </div>

          </main>

        </div>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
<script>
  window.DB_FACULTY_DATA = @json($facultyPayload ?? []);
  const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, character => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#039;'
  })[character]);

  document.addEventListener('DOMContentLoaded', async () => {
    let facultyList = Array.isArray(window.DB_FACULTY_DATA) ? window.DB_FACULTY_DATA : [];
    if (facultyList.length === 0) {
      try {
        const res = await fetch('/api/public/faculty');
        if (res.ok) facultyList = await res.json();
      } catch (e) {
        console.warn('Direct fetch failed:', e);
      }
    }

    const params = new URLSearchParams(window.location.search);
    const id = parseInt(params.get('id'), 10);
    if (!id) return;

    const f = facultyList.find(item => item.id === id);
    if (!f) return;

    const deptName = f.department || f.specialization || 'Pharmacy';
    document.title = `${f.name} - ${f.position} | Faculty Profile | SRGI College of Pharmacy`;

    const crumb = document.getElementById('banner-faculty-crumb');
    const heading = document.getElementById('banner-faculty-heading');
    if (crumb) crumb.textContent = f.name;
    if (heading) heading.textContent = `${f.name} \u2013 ${f.position}`;

    const photoEl = document.getElementById('detail-photo');
    const fallbackEl = document.getElementById('detail-avatar-fallback');
    if (f.photo && photoEl) {
      photoEl.src = '/' + String(f.photo).replace(/^\//, '');
      photoEl.style.display = 'block';
      if (fallbackEl) fallbackEl.style.display = 'none';
    } else if (fallbackEl) {
      if (photoEl) photoEl.style.display = 'none';
      fallbackEl.innerHTML = `<span>${escapeHtml(f.initials || 'FM')}</span>`;
      fallbackEl.style.display = 'flex';
    }

    document.getElementById('detail-name').textContent = f.name;
    document.getElementById('detail-desig').textContent = f.position;
    document.getElementById('detail-dept').textContent = `Department of ${deptName}`;
    document.getElementById('detail-qual-tag').textContent = f.qualification;
    document.getElementById('detail-exp-tag').textContent = `${f.experience} in Pharmaceutical Education`;
    document.getElementById('detail-spec-tag').textContent = f.specialization || deptName;
    document.getElementById('detail-email-text').textContent = f.email || 'srgi.directorph@gmail.com';
    document.getElementById('detail-phone-text').textContent = f.phone || '+91 9889032645';
    document.getElementById('detail-office-text').textContent = `${deptName} Block, SRGI College of Pharmacy`;
    document.getElementById('detail-code-text').textContent = f.employee_code || `SRGI-PH-${f.id}`;
    document.getElementById('detail-email-btn').href = `mailto:${f.email || 'srgi.directorph@gmail.com'}`;

    document.getElementById('detail-bio').textContent = f.bio;
    const pubs = f.publications !== undefined ? f.publications : 0;
    const patents = f.patents !== undefined ? f.patents : 0;
    document.getElementById('detail-pub-stat').textContent = `${pubs} Peer-Reviewed Publications`;
    document.getElementById('detail-patent-stat').textContent = `${patents} Patents / Institutional Projects`;

    document.getElementById('table-qual').textContent = f.qualification;
    document.getElementById('table-spec').textContent = f.specialization || deptName;
    document.getElementById('table-exp').textContent = `${f.experience} Experience`;

    const tagsContainer = document.getElementById('detail-research-tags');
    if (tagsContainer && Array.isArray(f.researchInterests)) {
      tagsContainer.innerHTML = f.researchInterests.map(tag => `
        <span class="faculty-tag-pill"><i class="fa-solid fa-tag"></i> ${escapeHtml(tag)}</span>
      `).join('');
    }

    const subjectsList = document.getElementById('detail-subjects-list');
    if (subjectsList && Array.isArray(f.subjects)) {
      subjectsList.innerHTML = f.subjects.map(sub => `<li>${escapeHtml(sub)}</li>`).join('');
    }

    const expLine = document.getElementById('exp-line-1');
    if (expLine) expLine.textContent = f.experience;

    const pubList = document.getElementById('detail-pub-list');
    if (pubList) {
      pubList.innerHTML = `
        <li>Authored <strong>${escapeHtml(pubs)}</strong> peer-reviewed publications and contributed to <strong>${escapeHtml(patents)}</strong> patents / innovation disclosures in ${escapeHtml(f.specialization || deptName)}.</li>
        <li>Active contributor to research seminars, pharmaceutical drug formulation studies, and institutional R&amp;D initiatives at SRGI Jhansi.</li>
      `;
    }

    const respList = document.getElementById('detail-resp-list');
    if (respList) {
      respList.innerHTML = `
        <li>${escapeHtml(f.position)} &mdash; Department of ${escapeHtml(deptName)}</li>
        <li>Academic Mentor, Sessional Examination Coordinator &amp; Laboratory Supervision at SR Group of Institutions (College of Pharmacy), Jhansi.</li>
      `;
    }
  });
</script>
@endpush
