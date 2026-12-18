@extends('layouts.app')

@section('title', 'Awards & Recognition | SR Group of Institutions (College of Pharmacy), Jhansi')
@section('meta_description', 'Institutional, student, and faculty achievements at SR Group of Institutions (College of Pharmacy), Jhansi. PCI Approval, AKTU & BTE UP Ranks, GPAT Qualifiers, and Pharmaceutical Research Awards.')
@section('meta_keywords', 'SRGI Pharmacy Achievements, GPAT Qualifiers Jhansi, AKTU Pharmacy Rank Holders, PCI Approved Pharmacy College, National Pharmacy Week Awards')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/achievements-cse.css') }}?v={{ filemtime(public_path('css/achievements-cse.css')) }}">
@endpush

@section('content')
  @php
    $achSettings = $siteSettings ?? [];
    $achItems = ($cmsBlocks['achievement'] ?? collect());
    $achPillsRaw = trim((string) ($achSettings['achievements_feature_pills'] ?? 'PCI Approved, AKTU & BTE UP Affiliated, GPAT & Merit Rankers, 95% Placement Record, 10+ Specialized Pharma Labs'));
    $achPills = array_values(array_filter(array_map('trim', explode(',', $achPillsRaw))));
    $achBadgeGradients = [
        'card-blue' => 'linear-gradient(135deg, #0d47a1, #1565c0)',
        'card-green' => 'linear-gradient(135deg, #1b5e20, #2e7d32)',
        'card-orange' => 'linear-gradient(135deg, #d97706, #f0bb0b)',
        'card-purple' => 'linear-gradient(135deg, #5b21b6, #7c3aed)',
        'card-royal' => 'linear-gradient(135deg, #0b2545, #163974)',
        'card-teal' => 'linear-gradient(135deg, #00695c, #00897b)',
    ];
    $cmsRecruiters = ($recruiters ?? collect());
  @endphp
  <!-- ==========================================================================
       PAGE BANNER (Navy Theme with Breadcrumb - CSE SRMIST Design)
       ========================================================================== -->
  <section class="page-view active" id="page-achievements">
    <div class="page-banner">
      <div class="container">
        <div class="banner-breadcrumb">
          <a href="{{ route('home') }}">Home</a>
          <i class="fa-solid fa-chevron-right"></i>
          <a href="{{ route('page.about') }}">About Us</a>
          <i class="fa-solid fa-chevron-right"></i>
          <span>Awards &amp; Recognition</span>
        </div>
        <span class="banner-subtitle">{{ $achSettings['achievements_banner_subtitle'] ?? 'INSTITUTIONAL DISTINCTIONS & HONORS' }}</span>
        <h1 class="banner-title">{{ $achSettings['achievements_banner_title'] ?? 'Awards & Recognition' }}</h1>
        <div class="about-hero-tagline">
          <i class="fa-solid fa-trophy" style="color: var(--accent-yellow); margin-right: 8px;"></i>
          {{ $achSettings['achievements_banner_tagline'] ?? 'Celebrating Academic Excellence, GPAT Qualifiers, Student Laurels & Pharmaceutical Research Milestones' }}
        </div>
      </div>
    </div>

    <!-- ==========================================================================
         AWARDS & RECOGNITION CONTENT (SRMIST Layout & Style)
         ========================================================================== -->
    <div class="container srm-awards-wrapper">

      <!-- Top Featured Milestone Banner (SRMIST Lead Institutional Box) -->
      <div class="srm-award-feature-banner">
        <div class="srm-award-feature-badge">
          <i class="fa-solid fa-award"></i> {{ $achSettings['achievements_feature_badge'] ?? 'Premier Pharmacy Institution of Bundelkhand' }}
        </div>
        <h2>{{ $achSettings['achievements_feature_title'] ?? 'SR Group of Institutions (College of Pharmacy), Jhansi' }}</h2>
        <p class="srm-award-feature-lead">
          {{ $achSettings['achievements_feature_lead'] ?? ('Approved by the Pharmacy Council of India (PCI), New Delhi, affiliated to Dr. A.P.J. Abdul Kalam Technical University (AKTU), Lucknow (College Code: 114) and the Board of Technical Education (BTE), UP, and backed by a 25+ year legacy of pharmaceutical education excellence, advanced laboratories, GPAT & university rankers, and a consistent ' . ($achSettings['placement_rate'] ?? '95%') . ' placement record.') }}
        </p>
        <div class="srm-award-feature-tags">
          @foreach($achPills as $idx => $pill)
            @php
              $pillIcons = ['fa-solid fa-shield-halved', 'fa-solid fa-graduation-cap', 'fa-solid fa-medal', 'fa-solid fa-briefcase', 'fa-solid fa-flask-vial'];
              $pillIcon = $pillIcons[$idx % count($pillIcons)];
            @endphp
            <span class="srm-feat-pill"><i class="{{ $pillIcon }}"></i> {{ $pill }}</span>
          @endforeach
        </div>
      </div>

      <!-- Key Prestige Metrics Row -->
      <div class="srm-prestige-grid">
        <div class="srm-prestige-card">
          <i class="fa-solid fa-crown srm-prestige-icon"></i>
          <span class="srm-prestige-val">PCI</span>
          <span class="srm-prestige-lbl">Approved Pharmacy Institute</span>
        </div>
        <div class="srm-prestige-card">
          <i class="fa-solid fa-chart-line srm-prestige-icon"></i>
          <span class="srm-prestige-val">{{ $achSettings['placement_rate'] ?? '95%' }}</span>
          <span class="srm-prestige-lbl">Placement Track Record</span>
        </div>
        <div class="srm-prestige-card">
          <i class="fa-solid fa-trophy srm-prestige-icon"></i>
          <span class="srm-prestige-val">{{ $achSettings['placement_highest_pkg'] ?? '₹12.5 LPA' }}</span>
          <span class="srm-prestige-lbl">Highest Corporate Package</span>
        </div>
        <div class="srm-prestige-card">
          <i class="fa-solid fa-book-open srm-prestige-icon"></i>
          <span class="srm-prestige-val">{{ $labsCount ?? 10 }}+</span>
          <span class="srm-prestige-lbl">Advanced Pharma Labs</span>
        </div>
        <div class="srm-prestige-card">
          <i class="fa-solid fa-building-columns srm-prestige-icon"></i>
          <span class="srm-prestige-val">{{ $achSettings['placement_partners_count'] ?? '50+ Partners' }}</span>
          <span class="srm-prestige-lbl">Top Pharma Recruiters</span>
        </div>
      </div>

      <!-- Category Filter Tabs -->
      <div class="srm-filter-bar">
        <button type="button" class="srm-filter-btn active" data-filter="all"><i class="fa-solid fa-layer-group"></i> All Accolades</button>
        <button type="button" class="srm-filter-btn" data-filter="institute"><i class="fa-solid fa-building-columns"></i> Institutional &amp; Approvals</button>
        <button type="button" class="srm-filter-btn" data-filter="student"><i class="fa-solid fa-graduation-cap"></i> Student &amp; GPAT Laurels</button>
        <button type="button" class="srm-filter-btn" data-filter="faculty"><i class="fa-solid fa-chalkboard-user"></i> Faculty &amp; Research</button>
        <button type="button" class="srm-filter-btn" data-filter="placement"><i class="fa-solid fa-briefcase"></i> Placement Milestones</button>
      </div>

      <!-- Awards & Recognition 3-Column Grid (Dynamic from Website CMS -> Achievements & Awards) -->
      <div class="srm-awards-grid" id="srmAwardsGrid">
        @forelse($achItems as $ach)
          @php
            $achCat = $ach->group_key ?: 'institute';
            $achBadgeBg = $achBadgeGradients[$ach->color_variant ?? 'card-royal'] ?? 'linear-gradient(135deg, #0b2545, #163974)';
            $achTextColor = ($ach->color_variant === 'card-orange') ? 'color: #0b2545;' : '';
          @endphp
          <div class="srm-award-card" data-cat="{{ $achCat }}">
            <span class="srm-award-card-year">{{ $ach->badge ?: '2026' }}</span>
            <div class="srm-award-img-wrap">
              @if(! empty($ach->image_url))
                <img src="{{ str_starts_with($ach->image_url, 'http') || str_starts_with($ach->image_url, '/') ? $ach->image_url : asset($ach->image_url) }}" alt="{{ $ach->title }}">
              @else
                <div class="srm-award-icon-badge" style="background: {{ $achBadgeBg }}; {{ $achTextColor }}">
                  <i class="{{ $ach->icon ?: 'fa-solid fa-award' }}"></i>
                </div>
              @endif
            </div>
            <h3 class="srm-award-title">{{ $ach->title }}</h3>
            <div class="srm-award-divider"></div>
            <p class="srm-award-body">{{ $ach->description }}</p>
            <div class="srm-award-footer">
              <span class="srm-award-cat-tag"><i class="{{ $ach->icon ?: 'fa-solid fa-award' }}"></i> {{ $ach->group_label ?: ucfirst($achCat) }}</span>
              <span class="srm-award-conferred">{{ $ach->action_label ?: 'SRGI Jhansi' }}</span>
            </div>
          </div>
        @empty
          <div class="srm-award-card" data-cat="institute">
            <span class="srm-award-card-year">2026</span>
            <div class="srm-award-img-wrap">
              <div class="srm-award-icon-badge"><i class="fa-solid fa-ranking-star"></i></div>
            </div>
            <h3 class="srm-award-title">Premier Pharmacy College of Bundelkhand Region</h3>
            <div class="srm-award-divider"></div>
            <p class="srm-award-body">Recognized across Uttar Pradesh and Bundelkhand for delivering outcome-based pharmaceutical education and PCI-compliant laboratories.</p>
            <div class="srm-award-footer">
              <span class="srm-award-cat-tag"><i class="fa-solid fa-landmark"></i> Institutional</span>
              <span class="srm-award-conferred">SRGI Excellence 2026</span>
            </div>
          </div>
        @endforelse
      </div>

      <!-- SRMIST-Style Corporate Recruiter Showcase (Synced from CMS Placement & Recruiters) -->
      <div class="srm-recruiters-section">
        <h3><i class="fa-solid fa-handshake" style="color: var(--color-accent-hover, #d4a307); margin-right: 8px;"></i> Leading Industry Recruiters &amp; Career Partners</h3>
        <p>Our pharmacy graduates are recruited by premier pharmaceutical, clinical research, and healthcare organizations:</p>
        <div class="srm-recruiters-grid">
          @forelse($cmsRecruiters as $rec)
            <div class="srm-recruiter-box" title="{{ $rec->company_name }}">
              @if(! empty($rec->logo_url))
                <img src="{{ str_starts_with($rec->logo_url, 'http') || str_starts_with($rec->logo_url, '/') ? $rec->logo_url : asset($rec->logo_url) }}" alt="{{ $rec->company_name }}">
              @else
                <span style="font-weight: 800; color: var(--primary-dark, #0b2545); font-size: 0.92rem; text-align: center;">{{ $rec->company_name }}</span>
              @endif
            </div>
          @empty
            <div class="srm-recruiter-box"><img src="{{ asset('assets/comapanylogo1.png') }}" alt="Recruiter Partner 1"></div>
            <div class="srm-recruiter-box"><img src="{{ asset('assets/companylogo2.png') }}" alt="Recruiter Partner 2"></div>
            <div class="srm-recruiter-box"><img src="{{ asset('assets/companylogo3.png') }}" alt="Recruiter Partner 3"></div>
            <div class="srm-recruiter-box"><img src="{{ asset('assets/companylogo4.png') }}" alt="Recruiter Partner 4"></div>
            <div class="srm-recruiter-box"><img src="{{ asset('assets/companylogo7.png') }}" alt="Recruiter Partner 5"></div>
            <div class="srm-recruiter-box"><img src="{{ asset('assets/companylogo8.png') }}" alt="Recruiter Partner 6"></div>
          @endforelse
        </div>
      </div>

      <!-- Call to Action Banner -->
      <div class="srm-cta-banner">
        <div>
          <h3>{{ $achSettings['achievements_cta_heading'] ?? 'Have an Achievement or Research Honor to Share?' }}</h3>
          <p>{{ $achSettings['achievements_cta_description'] ?? 'Students and faculty members can submit awards, GPAT ranks, patents, and contest laurels for institutional showcase.' }}</p>
        </div>
        <a href="{{ url($achSettings['achievements_cta_btn_url'] ?? '/contact') }}" class="srm-cta-btn">
          <i class="fa-solid fa-paper-plane"></i> {{ $achSettings['achievements_cta_btn_label'] ?? 'Submit Achievement' }}
        </a>
      </div>

    </div>
  </section>
@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const filterBtns = document.querySelectorAll('.srm-filter-btn');
      const cards = document.querySelectorAll('.srm-award-card');

      filterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          filterBtns.forEach(function (b) { b.classList.remove('active'); });
          this.classList.add('active');

          const filter = this.getAttribute('data-filter');

          cards.forEach(function (card) {
            const cat = card.getAttribute('data-cat');
            if (filter === 'all' || cat === filter) {
              card.style.display = 'flex';
            } else {
              card.style.display = 'none';
            }
          });
        });
      });
    });
  </script>
@endpush
