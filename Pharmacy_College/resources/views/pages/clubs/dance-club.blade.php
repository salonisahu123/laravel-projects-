@extends('layouts.app')

@section('title', 'Dance Club | CSE Jhansi')
@section('meta_description', 'Dance Club - SR Group of Institutions (College of Pharmacy), Jhansi. Approved by AICTE, affiliated to AKTU and BTE, Lucknow.')
@section('meta_keywords', 'CSE Jhansi, Dance Club, Student Clubs, SRGI, AKTU College Jhansi, Engineering Clubs')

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
        <span class="breadcrumb-current">Dance Club</span>
      </nav>

      <!-- Badges -->
      <div class="club-badge-row">
        <span class="club-sac-badge"><i class="fa-solid fa-users-gear"></i> Student Activity Center (SAC)</span>
        <span class="club-category-badge"><i class="fa-solid fa-layer-group"></i> Culture & Arts</span>
      </div>

      <!-- Main Heading -->
      <h1 class="club-banner-heading">Dance Club</h1>

      <!-- Descriptive Tagline -->
      <p class="club-banner-desc">
        Dance Club activities foster creativity, teamwork, and skill development through varied sessions, including dance battles, themed parties, and technique workshops in styles like hip hop or jazz. Activities include structured warm-ups, choreography creation, and fun, interactive games such as freeze ...
      </p>
    </div>

    <!-- Right Side: Official Emblem Box -->
    <div class="club-banner-right">
      <div class="club-emblem-card">
        <div class="club-emblem-inner">
          <img src="/assets/clubs/dance-club.jpg" alt="Dance Club Emblem" class="club-emblem-graphic">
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
        <h2 class="club-sec-heading">About Dance Club</h2>
        <div class="club-heading-divider"></div>
        <p class="club-overview-p">
          Dance Club activities foster creativity, teamwork, and skill development through varied sessions, including dance battles, themed parties, and technique workshops in styles like hip hop or jazz. Activities include structured warm-ups, choreography creation, and fun, interactive games such as freeze dance and musical chairs to improve musicality and expression.
        </p>
        <p class="club-overview-p">
          Through student-led initiatives, workshops, hackathons, practice drills, and inter-collegiate events, Dance Club provides an exceptional platform for students to master new competencies, collaborate on impactful projects, and build lifelong professional networks.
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
            <div class="club-meta-value">Culture & Arts</div>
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
        Explore the structured framework and dynamic activities conducted under Dance Club.
      </p>
    </div>

    <!-- 3-Column Responsive Pillars Grid -->
    <div class="club-pillars-grid">
      
        <!-- Pillar Card 1 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-graduation-cap"></i></div>
            <h4 class="club-pillar-title">Fun & Interactive Games</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Freeze Dance / Musical Statues: Dancing to music and stopping instantly when it pauses to practice control.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Dance Battles / Showcase: Splitting into teams or pairs for friendly, energetic competitions.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Pass the Move: A memory-building game where each person adds a new dance step to a sequence.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Emoji Dance: Dancing while expressing specific emotions (e.g., happy, tired, confident).</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Limbo Dance-Off: Testing flexibility, rhythm, and body agility.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 2 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-lightbulb"></i></div>
            <h4 class="club-pillar-title">Skill Building & Education</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Choreography Workshops: Learning or creating routines in various styles, including jazz, ballet, or hip-hop.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Musicality Training: Exercises focusing on tempo changes, acting out lyrics, and dancing through different decades.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Technique & Conditioning: Structured stretching and strengthening to improve form and flexibility.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Improvisation Sessions: Developing confidence and personal style through expressive free dancing.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 3 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-trophy"></i></div>
            <h4 class="club-pillar-title">Social & Specialized Events</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Glow Stick / Blacklight Party: A themed party wearing glow-in-the-dark paint or accessories.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Dance Scavenger Hunt: Searching for dance-themed items and performing moves at each location.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Team-Building Activities: Trust-building exercises for members to create a supportive, close-knit community.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>DIY Instrument Workshop: Making DIY rhythm instruments to accompany dance moves and beats.</span></li>
          </ul>
        </div>
    </div>
  </div>
</section>

  <!-- ==========================================================================
       CANONICAL 6-COLUMN FOOTER
       ========================================================================== -->
@endsection
