@extends('layouts.app')

@section('title', 'Media Club | CSE Jhansi')
@section('meta_description', 'Media Club - SR Group of Institutions (College of Pharmacy), Jhansi. Approved by AICTE, affiliated to AKTU and BTE, Lucknow.')
@section('meta_keywords', 'CSE Jhansi, Media Club, Student Clubs, SRGI, AKTU College Jhansi, Engineering Clubs')

@section('content')
<section class="club-hero-banner">
  <div class="container club-banner-container">
    <div class="club-banner-left">
      <!-- Breadcrumb -->
      <nav class="club-breadcrumb" aria-label="breadcrumb">
        <a href="/"><i class="fa-solid fa-house"></i> Home</a>
        <i class="fa-solid fa-chevron-right breadcrumb-sep"></i>
        <a href="/clubs">Student Clubs</a>
        <i class="fa-solid fa-chevron-right breadcrumb-sep"></i>
        <span class="breadcrumb-current">Media Club</span>
      </nav>

      <!-- Badges -->
      <div class="club-badge-row">
        <span class="club-sac-badge"><i class="fa-solid fa-users-gear"></i> Student Activity Center (SAC)</span>
        <span class="club-category-badge"><i class="fa-solid fa-layer-group"></i> Social & Media</span>
      </div>

      <!-- Main Heading -->
      <h1 class="club-banner-heading">Media Club</h1>

      <!-- Descriptive Tagline -->
      <p class="club-banner-desc">
        The Institutional Media Club aims to foster creative and technical skills through hands-on activities like photography workshops, short film production, journalism, podcasting, and social media management. They promote campus culture by organizing film screenings, media fests, and managing digital c...
      </p>
    </div>

    <!-- Right Side: Official Emblem Box -->
    <div class="club-banner-right">
      <div class="club-emblem-card">
        <div class="club-emblem-inner">
          <img src="/assets/clubs/media-club.png" alt="Media Club Emblem" class="club-emblem-graphic">
        </div>
        <div class="club-emblem-footer">
          <span class="club-official-tag"><i class="fa-solid fa-certificate"></i> Official CSE Club</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==========================================================================
     2. CLUB OVERVIEW & MISSION SECTION
     ========================================================================== -->
<section class="club-overview-section">
  <div class="container">
    <div class="club-overview-grid">
      <!-- Left: Story & Narrative -->
      <div class="club-overview-text-card">
        <span class="club-sec-tag"><i class="fa-solid fa-bullseye"></i> Vision &amp; Objectives</span>
        <h2 class="club-sec-heading">About Media Club</h2>
        <div class="club-heading-divider"></div>
        <p class="club-overview-p">
          The Institutional Media Club aims to foster creative and technical skills through hands-on activities like photography workshops, short film production, journalism, podcasting, and social media management. They promote campus culture by organizing film screenings, media fests, and managing digital content. Members gain practical experience in editing, reporting, and advertising.
        </p>
        <p class="club-overview-p">
          Through student-led initiatives, workshops, hackathons, practice drills, and inter-collegiate events, Media Club provides an exceptional platform for students to master new competencies, collaborate on impactful projects, and build lifelong professional networks.
        </p>
      </div>

      <!-- Right: Interactive Focus Highlight Card -->
      <div class="club-highlight-card">
        <div>
          <span class="club-highlight-badge"><i class="fa-solid fa-bolt"></i> Activity Highlights</span>
          <h3 class="club-highlight-title">Empowering Future Achievers</h3>
          <p class="club-highlight-desc">
            Active hands-on participation, mentorship by faculty advisors, and regular student-driven events designed to foster practical expertise and collaborative excellence.
          </p>
        </div>
        <div class="club-highlight-meta">
          <div>
            <div class="club-meta-label">Domain Area</div>
            <div class="club-meta-value">Social & Media</div>
          </div>
          <div>
            <div class="club-meta-label">Affiliation</div>
            <div class="club-meta-value">SAC • CSE Jhansi</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==========================================================================
     3. KEY PILLARS & CORE ACTIVITIES SECTION
     ========================================================================== -->
<section class="club-activities-section">
  <div class="container">
    <div class="club-section-header-center">
      <span class="club-sec-tag"><i class="fa-solid fa-cubes"></i> Core Activities</span>
      <h2 class="club-sec-heading">Key Pillars &amp; Initiatives</h2>
      <div class="club-heading-divider"></div>
      <p style="color: #64748b; font-size: 1.05rem; margin-top: 10px;">
        Explore the structured framework and dynamic activities conducted under Media Club.
      </p>
    </div>

    <!-- 3-Column Responsive Pillars Grid -->
    <div class="club-pillars-grid">
      
        <!-- Pillar Card 1 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-graduation-cap"></i></div>
            <h4 class="club-pillar-title">Content Creation & Production</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Short Film Making: Producing original short films and documentaries.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Photography & Videography: Organizing workshops, photo walks, exhibitions, and covering campus events.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Podcasting & Radio: Creating audio content, radio jingles, and managing web radio.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Journalism & Editorial: Publishing campus newsletters, magazines, and running digital news portals.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Digital Marketing/Content Creation: Creating content for college social media pages.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 2 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-lightbulb"></i></div>
            <h4 class="club-pillar-title">Workshops & Skill Development</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Technical Training: Workshops on video editing, graphic design, and audio mixing.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Media Literacy: Conducting sessions on fact-checking, spotting fake news, and film appreciation.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Anchoring & Journalism: Training in news reporting, scripting, and RJing.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 3 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-trophy"></i></div>
            <h4 class="club-pillar-title">Events & Competitions</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Media Fests: Organizing annual inter-collegiate media festivals featuring competitions in advertising, reporting, and photography.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Film Screenings: Hosting screenings of notable films and documentaries followed by discussions.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Field Trips: Organizing industry visits to media houses, studios, and production sets.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 4 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-users"></i></div>
            <h4 class="club-pillar-title">Publicity & Coverage</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Event Promotion: Designing posters, brochures, and promotional videos for college events.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Social Media Campaigns: Managing campaigns to highlight student achievements.</span></li>
          </ul>
        </div>
    </div>
  </div>
</section>

  <!-- ==========================================================================
       CANONICAL 6-COLUMN FOOTER
       ========================================================================== -->
@endsection
