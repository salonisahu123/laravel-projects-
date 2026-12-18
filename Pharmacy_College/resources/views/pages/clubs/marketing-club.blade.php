@extends('layouts.app')

@section('title', 'Marketing Club | CSE Jhansi')
@section('meta_description', 'Marketing Club - SR Group of Institutions (College of Pharmacy), Jhansi. Approved by AICTE, affiliated to AKTU and BTE, Lucknow.')
@section('meta_keywords', 'CSE Jhansi, Marketing Club, Student Clubs, SRGI, AKTU College Jhansi, Engineering Clubs')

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
        <span class="breadcrumb-current">Marketing Club</span>
      </nav>

      <!-- Badges -->
      <div class="club-badge-row">
        <span class="club-sac-badge"><i class="fa-solid fa-users-gear"></i> Student Activity Center (SAC)</span>
        <span class="club-category-badge"><i class="fa-solid fa-layer-group"></i> Leadership & Business</span>
      </div>

      <!-- Main Heading -->
      <h1 class="club-banner-heading">Marketing Club</h1>

      <!-- Descriptive Tagline -->
      <p class="club-banner-desc">
        Marketing club of the institute aims to organize practical, hands-on activities that bridge the gap between theoretical marketing concepts and real-world application. Key activities include marketing simulations, brand/logo quiz competitions, Ad-Mad shows, case study challenges, and guest lectures f...
      </p>
    </div>

    <!-- Right Side: Official Emblem Box -->
    <div class="club-banner-right">
      <div class="club-emblem-card">
        <div class="club-emblem-inner">
          <img src="/assets/clubs/marketing-club.png" alt="Marketing Club Emblem" class="club-emblem-graphic">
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
        <h2 class="club-sec-heading">About Marketing Club</h2>
        <div class="club-heading-divider"></div>
        <p class="club-overview-p">
          Marketing club of the institute aims to organize practical, hands-on activities that bridge the gap between theoretical marketing concepts and real-world application. Key activities include marketing simulations, brand/logo quiz competitions, Ad-Mad shows, case study challenges, and guest lectures from industry professionals, aimed at developing skills in strategy, creativity, and consumer research.
        </p>
        <p class="club-overview-p">
          Through student-led initiatives, workshops, hackathons, practice drills, and inter-collegiate events, Marketing Club provides an exceptional platform for students to master new competencies, collaborate on impactful projects, and build lifelong professional networks.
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
        Explore the structured framework and dynamic activities conducted under Marketing Club.
      </p>
    </div>

    <!-- 3-Column Responsive Pillars Grid -->
    <div class="club-pillars-grid">
      
        <!-- Pillar Card 1 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-graduation-cap"></i></div>
            <h4 class="club-pillar-title">Creative and Advertising Activities</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Ad-Mad Shows: Teams create and perform humorous or innovative advertisements for given products.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Poster/Brand Design: Competitions to create new logos, packaging, or marketing materials.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>"Product Twist": A creative activity where participants combine two unlikely products and develop a marketing strategy for the new, absurd item.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 2 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-lightbulb"></i></div>
            <h4 class="club-pillar-title">Strategy and Simulation Games</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Marketing Simulations: Digital or table-top games that simulate market dynamics, price changes, and competition.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Business Plan Contests: Developing comprehensive marketing plans and strategies for new or failing brands.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Case Challenges: Analyzing real-world company marketing cases to provide solutions.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Brand & Logo Quizzes: Testing knowledge of marketing trends, advertisements, and brand history.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 3 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-trophy"></i></div>
            <h4 class="club-pillar-title">Real-World Marketing Exposure</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Campus Bazaar/Live Sales: Students set up, market, and manage their own small stalls, gaining hands-on experience in selling.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Consumer Research Studies: Designing and running surveys to understand consumer behavior and preferences.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Guest Lectures and Webinars: Hosting marketing professionals, CMOS, and industry experts for talks.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Marketing Journals/Newsletters: Creating, editing, and publishing marketing insights and articles, such as a "Monthly Marketing Newsletter".</span></li>
          </ul>
        </div>

        <!-- Pillar Card 4 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-users"></i></div>
            <h4 class="club-pillar-title">Networking and Professional Growth</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Workshops & Seminars: Sessions on modern marketing topics like digital marketing, social media marketing, and data analytics.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Industry Visits: Touring marketing agencies or brand offices.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Role-Playing Activities: Role-playing scenarios, such as product launches or press conferences, to build communication skills.</span></li>
          </ul>
        </div>
    </div>
  </div>
</section>

  <!-- ==========================================================================
       CANONICAL 6-COLUMN FOOTER
       ========================================================================== -->
@endsection
