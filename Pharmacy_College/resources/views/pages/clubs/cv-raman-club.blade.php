@extends('layouts.app')

@section('title', 'CV Raman Club | CSE Jhansi')
@section('meta_description', 'CV Raman Club - SR Group of Institutions (College of Pharmacy), Jhansi. Approved by AICTE, affiliated to AKTU and BTE, Lucknow.')
@section('meta_keywords', 'CSE Jhansi, CV Raman Club, Student Clubs, SRGI, AKTU College Jhansi, Engineering Clubs')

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
        <span class="breadcrumb-current">CV Raman Club</span>
      </nav>

      <!-- Badges -->
      <div class="club-badge-row">
        <span class="club-sac-badge"><i class="fa-solid fa-users-gear"></i> Student Activity Center (SAC)</span>
        <span class="club-category-badge"><i class="fa-solid fa-layer-group"></i> Technical & Research</span>
      </div>

      <!-- Main Heading -->
      <h1 class="club-banner-heading">CV Raman Club</h1>

      <!-- Descriptive Tagline -->
      <p class="club-banner-desc">
        CV Raman Club activities focus on promoting scientific temper, empirical investigation, and innovation among young researchers through hands-on activities, real-world experiments, and technical events. Named in reverence to Bharat Ratna Sir C.V. Raman (Nobel Laureate in Physics), the club inspires s...
      </p>
    </div>

    <!-- Right Side: Official Emblem Box -->
    <div class="club-banner-right">
      <div class="club-emblem-card">
        <div class="club-emblem-inner">
          <img src="/assets/clubs/cv-raman-club.png" alt="CV Raman Club Emblem" class="club-emblem-graphic">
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
        <h2 class="club-sec-heading">About CV Raman Club</h2>
        <div class="club-heading-divider"></div>
        <p class="club-overview-p">
          CV Raman Club activities focus on promoting scientific temper, empirical investigation, and innovation among young researchers through hands-on activities, real-world experiments, and technical events. Named in reverence to Bharat Ratna Sir C.V. Raman (Nobel Laureate in Physics), the club inspires students to explore the wonders of physics, applied chemistry, rocketry, and modern STEM innovation beyond classroom boundaries.
        </p>
        <p class="club-overview-p">
          Through student-led initiatives, workshops, hackathons, practice drills, and inter-collegiate events, CV Raman Club provides an exceptional platform for students to master new competencies, collaborate on impactful projects, and build lifelong professional networks.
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
            <div class="club-meta-value">Technical & Research</div>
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
        Explore the structured framework and dynamic activities conducted under CV Raman Club.
      </p>
    </div>

    <!-- 3-Column Responsive Pillars Grid -->
    <div class="club-pillars-grid">
      
        <!-- Pillar Card 1 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-graduation-cap"></i></div>
            <h4 class="club-pillar-title">Scientific Demonstrations</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Density Principles: Demonstrating buoyancy, fluid dynamics, and the floating lemon experiment.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Electric Circuits: Hands-on wiring of series/parallel circuits, electromagnets, and Ohm's law setups.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Magic-Themed Science: Engaging chemical reactions, color transitions, and optical illusions.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 2 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-lightbulb"></i></div>
            <h4 class="club-pillar-title">Workshops & Rocketry</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Water Bottle Rockets: Aerodynamics, pressurized propulsion modeling, and launch altitude challenges.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Robotics & Automation: Sensor integration, microcontroller programming, and line-follower robots.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Space Exploration: Seminars on satellite orbital mechanics, planetary science, and stargazing sessions.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 3 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-trophy"></i></div>
            <h4 class="club-pillar-title">National Science Day</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Feb 28th Celebrations: Commemorating the discovery of the Raman Effect with keynotes and tributes.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Research Seminars: Paper presentations on emerging physics, biotechnology, and nano-materials.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Inter-College Quiz: Fast-paced multi-tier quiz tournaments on landmark scientific discoveries.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 4 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-users"></i></div>
            <h4 class="club-pillar-title">Exhibitions & Contests</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Working Project Fairs: Showcasing functional working models of renewable energy and automation.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Poster Presentations: Visual research infographics and innovative scientific hypotheses.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Tech Olympiads: Problem-solving science hackathons and innovation hack-days.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 5 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-rocket"></i></div>
            <h4 class="club-pillar-title">Outreach & Eco-Care</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Water & Sanitation Drives: Awareness campaigns promoting testing clean water and public hygiene.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Organic Farming Initiatives: Student-led soil chemistry analysis, compost making, and organic patches.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Rural Science Workshops: Demonstration camps introducing fundamental science to local schools.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 6 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-star"></i></div>
            <h4 class="club-pillar-title">Technical Excursions</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Science Centers & Planetariums: Experiential tours exploring astronomical telescopes and exhibits.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Industrial Site Visits: Touring manufacturing plants, power grids, and testing laboratories.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Research Lab Tours: Observing sophisticated analytical spectrometry and research equipment.</span></li>
          </ul>
        </div>
    </div>
  </div>
</section>

  <!-- ==========================================================================
       CANONICAL 6-COLUMN FOOTER
       ========================================================================== -->
@endsection
