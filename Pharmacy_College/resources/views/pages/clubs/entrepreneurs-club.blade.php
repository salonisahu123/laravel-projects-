@extends('layouts.app')

@section('title', 'Entrepreneurs Club | CSE Jhansi')
@section('meta_description', 'Entrepreneurs Club - SR Group of Institutions (College of Pharmacy), Jhansi. Approved by AICTE, affiliated to AKTU and BTE, Lucknow.')
@section('meta_keywords', 'CSE Jhansi, Entrepreneurs Club, Student Clubs, SRGI, AKTU College Jhansi, Engineering Clubs')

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
        <span class="breadcrumb-current">Entrepreneurs Club</span>
      </nav>

      <!-- Badges -->
      <div class="club-badge-row">
        <span class="club-sac-badge"><i class="fa-solid fa-users-gear"></i> Student Activity Center (SAC)</span>
        <span class="club-category-badge"><i class="fa-solid fa-layer-group"></i> Leadership & Business</span>
      </div>

      <!-- Main Heading -->
      <h1 class="club-banner-heading">Entrepreneurs Club</h1>

      <!-- Descriptive Tagline -->
      <p class="club-banner-desc">
        The Entrepreneurs Club (E-Cell) at SRGI serves as a high-octane launchpad for aspiring student founders and business innovators. It empowers students to transform disruptive ideas into viable, scalable, and market-ready startups through rigorous mentorship, incubation support, and investor connectiv...
      </p>
    </div>

    <!-- Right Side: Official Emblem Box -->
    <div class="club-banner-right">
      <div class="club-emblem-card">
        <div class="club-emblem-inner">
          <img src="/assets/clubs/entrepreneurs-club.png" alt="Entrepreneurs Club Emblem" class="club-emblem-graphic">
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
        <h2 class="club-sec-heading">About Entrepreneurs Club</h2>
        <div class="club-heading-divider"></div>
        <p class="club-overview-p">
          The Entrepreneurs Club (E-Cell) at SRGI serves as a high-octane launchpad for aspiring student founders and business innovators. It empowers students to transform disruptive ideas into viable, scalable, and market-ready startups through rigorous mentorship, incubation support, and investor connectivity.
        </p>
        <p class="club-overview-p">
          Through student-led initiatives, workshops, hackathons, practice drills, and inter-collegiate events, Entrepreneurs Club provides an exceptional platform for students to master new competencies, collaborate on impactful projects, and build lifelong professional networks.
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
            <div class="club-meta-value">Leadership & Business</div>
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
        Explore the structured framework and dynamic activities conducted under Entrepreneurs Club.
      </p>
    </div>

    <!-- 3-Column Responsive Pillars Grid -->
    <div class="club-pillars-grid">
      
        <!-- Pillar Card 1 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-graduation-cap"></i></div>
            <h4 class="club-pillar-title">Ideation & Prototyping</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Design Thinking & Ideation Labs: Identifying market pain points, conducting user surveys, and rapid problem-solution fit mapping.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Business Model Canvas (BMC): Formulating value propositions, revenue channels, cost structures, and key customer segments.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>MVP & Product Prototyping: Building minimum viable products, digital mockups, landing pages, and pilot test frameworks.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>IPR & Legal Clinics: Guidance on patents, trademark protection, company incorporation, and co-founder equity structuring.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 2 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-lightbulb"></i></div>
            <h4 class="club-pillar-title">Pitches, Grants & Funding</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Campus Pitch Tank / Shark Tank: High-stakes pitching rounds in front of seasoned angel investors, venture capitalists, and CXOs.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Seed Grants & Government Schemes: Mentorship for applying to Startup India, MSME incubation schemes, and student innovation funds.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Elevator Pitch Sprints: 60-second lightning pitch exercises to master concise storytelling and investor persuasion.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Valuation & Term Sheet Labs: Understanding startup equity dilution, cap tables, pre-seed/seed rounds, and due diligence.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 3 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-trophy"></i></div>
            <h4 class="club-pillar-title">Bootcamps & Live Markets</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Founder Talks & AMA Sessions: Interactive fireside chats and case studies with successful startup founders and alumni entrepreneurs.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Campus Market Days & Flea Stalls: Live pop-up trade fairs where student teams market and sell real products to test consumer demand.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>48-Hour Startup Hackathons: Weekend venture marathons taking an initial idea to a functional prototype and investor-ready deck.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>E-Summit & Startup Expo: Annual flagship entrepreneurship summit featuring panel discussions, expo booths, and networking mixers.</span></li>
          </ul>
        </div>
    </div>
  </div>
</section>

  <!-- ==========================================================================
       CANONICAL 6-COLUMN FOOTER
       ========================================================================== -->
@endsection
