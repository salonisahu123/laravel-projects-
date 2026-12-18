@extends('layouts.app')

@section('title', 'Sustainable Agriculture Club | CSE Jhansi')
@section('meta_description', 'Sustainable Agriculture Club - SR Group of Institutions (College of Pharmacy), Jhansi. Approved by AICTE, affiliated to AKTU and BTE, Lucknow.')
@section('meta_keywords', 'CSE Jhansi, Sustainable Agriculture Club, Student Clubs, SRGI, AKTU College Jhansi, Engineering Clubs')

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
        <span class="breadcrumb-current">Sustainable Agriculture Club</span>
      </nav>

      <!-- Badges -->
      <div class="club-badge-row">
        <span class="club-sac-badge"><i class="fa-solid fa-users-gear"></i> Student Activity Center (SAC)</span>
        <span class="club-category-badge"><i class="fa-solid fa-layer-group"></i> Social & Media</span>
      </div>

      <!-- Main Heading -->
      <h1 class="club-banner-heading">Sustainable Agriculture Club</h1>

      <!-- Descriptive Tagline -->
      <p class="club-banner-desc">
        The Sustainable Agriculture Club at SRGI is dedicated to promoting eco-friendly farming methods, precision agriculture, organic crop cultivation, and sustainable natural resource management. The club empowers students with hands-on field experience, agro-technology exposure, soil health conservation...
      </p>
    </div>

    <!-- Right Side: Official Emblem Box -->
    <div class="club-banner-right">
      <div class="club-emblem-card">
        <div class="club-emblem-inner">
          <img src="/assets/clubs/sustainable-agriculture-club.jpg" alt="Sustainable Agriculture Club Emblem" class="club-emblem-graphic">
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
        <h2 class="club-sec-heading">About Sustainable Agriculture Club</h2>
        <div class="club-heading-divider"></div>
        <p class="club-overview-p">
          The Sustainable Agriculture Club at SRGI is dedicated to promoting eco-friendly farming methods, precision agriculture, organic crop cultivation, and sustainable natural resource management. The club empowers students with hands-on field experience, agro-technology exposure, soil health conservation, and community farming initiatives to advance climate-resilient agriculture.
        </p>
        <p class="club-overview-p">
          Through student-led initiatives, workshops, hackathons, practice drills, and inter-collegiate events, Sustainable Agriculture Club provides an exceptional platform for students to master new competencies, collaborate on impactful projects, and build lifelong professional networks.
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
        Explore the structured framework and dynamic activities conducted under Sustainable Agriculture Club.
      </p>
    </div>

    <!-- 3-Column Responsive Pillars Grid -->
    <div class="club-pillars-grid">
      
        <!-- Pillar Card 1 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-graduation-cap"></i></div>
            <h4 class="club-pillar-title">Organic Farming & Composting</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Training in organic farming methods, vermicomposting, bio-fertilizers, and zero-budget natural farming practices.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 2 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-lightbulb"></i></div>
            <h4 class="club-pillar-title">Hydroponics & Precision Agritech</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Hands-on workshops on soilless hydroponics, drip irrigation systems, IoT sensors, and smart greenhouse management.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 3 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-trophy"></i></div>
            <h4 class="club-pillar-title">Soil Health & Water Conservation</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Soil testing camps, watershed management, rainwater harvesting techniques, and crop rotation strategies.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 4 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-users"></i></div>
            <h4 class="club-pillar-title">Botanical Garden & Nursery</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Maintaining campus botanical gardens, medicinal plant nurseries, seed banks, and urban terrace farming models.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 5 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-rocket"></i></div>
            <h4 class="club-pillar-title">Farmers Outreach & Workshops</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Organizing awareness workshops for local farmers on sustainable crop yields, biological pest control, and agro-forestry.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 6 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-star"></i></div>
            <h4 class="club-pillar-title">Agri-Innovation & Research</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Student-led research in climate-resilient crop varieties, post-harvest processing, and sustainable supply chain models.</span></li>
          </ul>
        </div>
    </div>
  </div>
</section>

  <!-- ==========================================================================
       CANONICAL 6-COLUMN FOOTER
       ========================================================================== -->
@endsection
