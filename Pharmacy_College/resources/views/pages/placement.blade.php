@extends('layouts.app')

@section('title', 'Training & Placement Cell | SR Group of Institutions (College of Pharmacy), Jhansi')
@section('meta_description', 'Training and Placement records, top pharmaceutical recruiters, hospital internships at SR Group of Institutions (College of Pharmacy), Jhansi.')
@section('meta_keywords', 'Pharmacy Placements Jhansi, SRGI Pharmacy Placement, Sun Pharma, Cipla, Dr Reddys, Pfizer, Top Pharmacy Colleges Placement')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/placement-cse.css') }}?v={{ filemtime(public_path('css/placement-cse.css')) }}">
@endpush

@section('content')
  <section class="page-view active" id="page-placement">

    <!-- 1. Official CSE Style Page Banner -->
    <div class="page-banner">
      <div class="container">
        <div class="banner-breadcrumb">
          <a href="{{ url('/') }}">Home</a>
          <i class="fa-solid fa-chevron-right"></i>
          <span>Placement</span>
        </div>
        <span class="banner-subtitle">TRAINING AND PLACEMENT</span>
        <h1 class="banner-title">Training &amp; Placement</h1>
        <div class="about-hero-tagline">
          <i class="fa-solid fa-graduation-cap" style="color: var(--accent-yellow); margin-right: 8px;"></i>
          Empowering Pharmacy Careers, Building Healthcare Professionals
        </div>
      </div>
    </div>

    <div class="placement-page-wrapper">
      <div class="container">

        <!-- CMS Driven Placement Highlight Metrics -->
        <div class="placement-stats-strip">
          <div class="placement-stat-tile">
            <div class="placement-stat-val">{{ $siteSettings['placement_rate'] ?? '95%' }}</div>
            <div class="placement-stat-lbl">{{ $siteSettings['placement_rate_label'] ?? 'Placement' }}</div>
          </div>

          <div class="placement-stat-tile accent-red">
            <div class="placement-stat-val">{{ $siteSettings['placement_highest_pkg'] ?? '₹12.5 LPA' }}</div>
            <div class="placement-stat-lbl">Highest Package</div>
          </div>

          <div class="placement-stat-tile accent-green">
            <div class="placement-stat-val">{{ $siteSettings['placement_partners_count'] ?? '50+ Partners' }}</div>
            <div class="placement-stat-lbl">Pharmaceutical Recruiters</div>
          </div>
        </div>

        <!-- 2. Training & Placement Cell Introduction + Helpdesk -->
        <div class="placement-intro-grid">
          <div class="placement-welcome-card">
            <span class="placement-section-pill"><i class="fa-solid fa-briefcase"></i> Training &amp; Placement Cell</span>
            <h2 style="font-size: 1.6rem; color: var(--primary-dark); margin: 0 0 14px; font-weight: 800;">Training &amp; Placement Cell</h2>
            <p style="font-size: 0.95rem; line-height: 1.75; color: #334155; margin-bottom: 14px;">
              The Training &amp; Placement Cell of SR Group of Institutions (College of Pharmacy), Jhansi is committed to preparing pharmacy students for rewarding careers across pharmaceutical manufacturing, quality control, clinical pharmacy, pharmacovigilance, R&amp;D, and healthcare organizations.
            </p>
            <p style="font-size: 0.94rem; line-height: 1.75; color: #475569; margin: 0;">
              Through dedicated <strong>Training Programs</strong>, <strong>Industrial Visits</strong>, <strong>Soft Skill Development</strong>, <strong>Aptitude Training</strong>, <strong>Interview Preparation</strong>, and <strong>Hospital Training</strong>, students build strong clinical competence and corporate readiness.
            </p>
          </div>

          <div class="placement-helpdesk-card">
            <div>
              <h3 style="margin: 0 0 10px; color: var(--primary-dark); font-size: 1.3rem; font-weight: 800;">
                <i class="fa-solid fa-id-badge" style="color: var(--accent-red); margin-right: 6px;"></i> Placement Helpdesk
              </h3>
              <p style="font-size: 0.9rem; color: #475569; margin-bottom: 16px; line-height: 1.55;">
                Dedicated support for pharma campus recruitment drives, hospital internships, and industry partnerships:
              </p>

              <div style="background: rgba(13,71,161,0.06); padding: 14px; border-radius: 8px; margin-bottom: 12px; border-left: 3px solid var(--primary-blue);">
                <div style="font-size: 0.78rem; color: #64748b; font-weight: 700; text-transform: uppercase;">Direct Contact Helpline:</div>
                <div style="font-size: 1.15rem; font-weight: 800; color: var(--primary-blue); margin-top: 2px;">
                  <a href="tel:+919889032645" style="color: var(--primary-blue); text-decoration: none;">+91 9889032645</a>
                </div>
              </div>

              <div style="background: rgba(240,187,11,0.1); padding: 14px; border-radius: 8px; border-left: 3px solid var(--color-accent, #f0bb0b);">
                <div style="font-size: 0.78rem; color: #64748b; font-weight: 700; text-transform: uppercase;">Email Contact:</div>
                <div style="font-size: 1rem; font-weight: 700; color: var(--accent-red); margin-top: 2px;">
                  <a href="mailto:srgi.directorph@gmail.com" style="color: var(--accent-red); text-decoration: none;">srgi.directorph@gmail.com</a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- 3. Core Training & Placement Pillars (6 Reference Pharmacy Pillars + Career Support) -->
        <div id="focus-areas" style="margin-bottom: 50px;">
          <div style="text-align: center; margin-bottom: 28px;">
            <span class="placement-section-pill"><i class="fa-solid fa-crosshairs"></i> Core Focus</span>
            <h2 style="font-size: 1.85rem; color: var(--primary-dark); margin: 4px 0 8px; font-weight: 800;">Training &amp; Placement Focus Areas</h2>
            <p style="color: #475569; max-width: 800px; margin: 0 auto;">Key training pillars dedicated to nurturing skilled, industry-ready pharmacy professionals:</p>
          </div>

          <div class="placement-focus-grid">
            <div class="placement-focus-card">
              <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
                <i class="fa-solid fa-chalkboard-user" style="color: #0d47a1; font-size: 1.25rem;"></i>
                <h3 style="font-size: 1.08rem; margin: 0; color: var(--primary-dark); font-weight: 800;">Training Programs</h3>
              </div>
              <p style="margin: 0; font-size: 0.89rem; color: #475569; line-height: 1.6;">Structured technical workshops covering GMP formulation, pharmaceutical QA/QC, and regulatory workflows.</p>
            </div>

            <div class="placement-focus-card" style="border-left-color: #2e7d32;">
              <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
                <i class="fa-solid fa-industry" style="color: #2e7d32; font-size: 1.25rem;"></i>
                <h3 style="font-size: 1.08rem; margin: 0; color: var(--primary-dark); font-weight: 800;">Industrial Visits</h3>
              </div>
              <p style="margin: 0; font-size: 0.89rem; color: #475569; line-height: 1.6;">Direct exposure to pharmaceutical manufacturing plants, tablet packaging lines, and analytical testing labs.</p>
            </div>

            <div class="placement-focus-card" style="border-left-color: #f0bb0b;">
              <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
                <i class="fa-solid fa-comments" style="color: #d4a307; font-size: 1.25rem;"></i>
                <h3 style="font-size: 1.08rem; margin: 0; color: var(--primary-dark); font-weight: 800;">Soft Skill Development</h3>
              </div>
              <p style="margin: 0; font-size: 0.89rem; color: #475569; line-height: 1.6;">Communication skills, presentation fluency, workplace ethics, and collaborative team leadership grooming.</p>
            </div>

            <div class="placement-focus-card" style="border-left-color: #7c3aed;">
              <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
                <i class="fa-solid fa-brain" style="color: #7c3aed; font-size: 1.25rem;"></i>
                <h3 style="font-size: 1.08rem; margin: 0; color: var(--primary-dark); font-weight: 800;">Aptitude Training</h3>
              </div>
              <p style="margin: 0; font-size: 0.89rem; color: #475569; line-height: 1.6;">Quantitative aptitude, logical reasoning, and GPAT / pharmaceutical screening exam readiness modules.</p>
            </div>

            <div class="placement-focus-card" style="border-left-color: #ea580c;">
              <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
                <i class="fa-solid fa-user-tie" style="color: #ea580c; font-size: 1.25rem;"></i>
                <h3 style="font-size: 1.08rem; margin: 0; color: var(--primary-dark); font-weight: 800;">Interview Preparation</h3>
              </div>
              <p style="margin: 0; font-size: 0.89rem; color: #475569; line-height: 1.6;">CV structuring, mock technical interviews, HR rounds, and domain feedback with pharma mentors.</p>
            </div>

            <div class="placement-focus-card" style="border-left-color: #0284c7;">
              <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
                <i class="fa-solid fa-hospital" style="color: #0284c7; font-size: 1.25rem;"></i>
                <h3 style="font-size: 1.08rem; margin: 0; color: var(--primary-dark); font-weight: 800;">Hospital Training</h3>
              </div>
              <p style="margin: 0; font-size: 0.89rem; color: #475569; line-height: 1.6;">Supervised clinical &amp; hospital pharmacy training covering prescription dispensing, patient counselling, and ward care.</p>
            </div>
          </div>
        </div>

        <!-- 4. Pharmacy Career Opportunities -->
        <div class="placement-career-section" id="career-opportunities">
          <div style="margin-bottom: 24px;">
            <span class="placement-section-pill"><i class="fa-solid fa-chart-line"></i> Career Pathways</span>
            <h2 style="font-size: 1.8rem; color: var(--primary-dark); margin: 4px 0 6px; font-weight: 800;">Career Opportunities</h2>
            <p style="color: #475569; margin: 0;">Our pharmacy graduates build thriving careers across major healthcare and pharmaceutical sectors:</p>
          </div>

          <div class="placement-career-grid">
            <div class="placement-career-card">
              <i class="fa-solid fa-industry" style="color: var(--primary-blue); font-size: 1.35rem;"></i>
              <span>Pharmaceutical Manufacturing</span>
            </div>
            <div class="placement-career-card" style="border-left-color: #2e7d32;">
              <i class="fa-solid fa-shield-halved" style="color: #2e7d32; font-size: 1.35rem;"></i>
              <span>Quality Assurance &amp; Quality Control</span>
            </div>
            <div class="placement-career-card" style="border-left-color: #f0bb0b;">
              <i class="fa-solid fa-flask-vial" style="color: #d4a307; font-size: 1.35rem;"></i>
              <span>Research &amp; Development (R&amp;D)</span>
            </div>
            <div class="placement-career-card" style="border-left-color: #8e24aa;">
              <i class="fa-solid fa-scale-balanced" style="color: #8e24aa; font-size: 1.35rem;"></i>
              <span>Regulatory Affairs &amp; Drug Control</span>
            </div>
            <div class="placement-career-card" style="border-left-color: #d4a307;">
              <i class="fa-solid fa-hospital-user" style="color: #b45309; font-size: 1.35rem;"></i>
              <span>Hospital &amp; Clinical Pharmacy</span>
            </div>
            <div class="placement-career-card" style="border-left-color: #0284c7;">
              <i class="fa-solid fa-book-bookmark" style="color: #0284c7; font-size: 1.35rem;"></i>
              <span>Higher Education &amp; Research</span>
            </div>
          </div>
        </div>

        <!-- 5. Our Corporate & Pharma Recruiters (Live DB + CMS Driven) -->
        <div class="placement-recruiters-panel" id="recruiters">
          <span class="placement-section-pill"><i class="fa-solid fa-building-flag"></i> Industry Partners</span>
          <h2 style="margin: 4px 0 8px; color: var(--primary-dark); font-weight: 800; font-size: 1.75rem;">
            Our Corporate &amp; Pharma Recruiters ({{ ($recruiters ?? collect())->count() }})
          </h2>
          <p style="color: #475569; margin: 0 auto 24px; max-width: 720px;">
            Leading national and multinational pharmaceutical companies recruiting talent from SRGI College of Pharmacy, Jhansi.
          </p>

          <div class="placement-recruiters-grid">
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
              <div style="padding: 20px; color: #64748b; grid-column: 1 / -1;">No recruiters configured yet.</div>
            @endforelse
          </div>
        </div>

        <!-- 6. Placement Support & Contact Placement Cell Navy Box -->
        <div id="placement-support" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 32px; box-shadow: 0 4px 16px rgba(10, 37, 64, 0.05);">
          <h3 style="font-size: 1.55rem; color: var(--primary-blue); margin: 0 0 12px; font-weight: 800;">
            <i class="fa-solid fa-handshake" style="color: var(--accent-red); margin-right: 8px;"></i> Placement Support
          </h3>
          <p style="color: #334155; line-height: 1.75; margin-bottom: 24px; font-size: 0.95rem;">
            The Placement Cell maintains active industry partnerships with pharmaceutical companies, clinical research organizations, hospitals, and healthcare enterprises to facilitate internships, plant training, and campus placements. Students receive dedicated career mentorship from orientation through final job placement.
          </p>

          <div style="background: linear-gradient(135deg, #0b2545 0%, #0d47a1 100%); color: #ffffff; padding: 28px; border-radius: 12px; border-left: 5px solid #f0bb0b;">
            <h4 style="color: var(--accent-yellow); font-size: 1.35rem; margin: 0 0 8px; font-weight: 800;">
              <i class="fa-solid fa-building-columns"></i> Contact Placement Cell
            </h4>
            <p style="font-size: 0.96rem; margin-bottom: 18px; color: rgba(255,255,255,0.9);">SR Group of Institutions (College of Pharmacy), Jhansi</p>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
              <div style="background: rgba(255,255,255,0.1); padding: 14px 18px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.12);">
                <span style="font-size: 0.78rem; color: #ffd54f; font-weight: 700; text-transform: uppercase; display: block;">Email Contact:</span>
                <span style="font-weight: 700; font-size: 0.95rem;">srgi.directorph@gmail.com</span>
              </div>
              <div style="background: rgba(255,255,255,0.1); padding: 14px 18px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.12);">
                <span style="font-size: 0.78rem; color: #ffd54f; font-weight: 700; text-transform: uppercase; display: block;">Helpline Numbers:</span>
                <span style="font-weight: 700; font-size: 0.95rem;">+91 9889032645</span>
              </div>
              <div style="background: rgba(255,255,255,0.1); padding: 14px 18px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.12);">
                <span style="font-size: 0.78rem; color: #ffd54f; font-weight: 700; text-transform: uppercase; display: block;">Office Hours:</span>
                <span style="font-weight: 700; font-size: 0.95rem;">Monday to Saturday | 9:00 AM – 5:00 PM</span>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
@endsection
