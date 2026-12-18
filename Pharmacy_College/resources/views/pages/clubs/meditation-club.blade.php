@extends('layouts.app')

@section('title', 'Meditation Club | CSE Jhansi')
@section('meta_description', 'Meditation Club - SR Group of Institutions (College of Pharmacy), Jhansi. Approved by AICTE, affiliated to AKTU and BTE, Lucknow.')
@section('meta_keywords', 'CSE Jhansi, Meditation Club, Student Clubs, SRGI, AKTU College Jhansi, Engineering Clubs')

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
        <span class="breadcrumb-current">Meditation Club</span>
      </nav>

      <!-- Badges -->
      <div class="club-badge-row">
        <span class="club-sac-badge"><i class="fa-solid fa-users-gear"></i> Student Activity Center (SAC)</span>
        <span class="club-category-badge"><i class="fa-solid fa-layer-group"></i> Technical & Research</span>
      </div>

      <!-- Main Heading -->
      <h1 class="club-banner-heading">Meditation Club</h1>

      <!-- Descriptive Tagline -->
      <p class="club-banner-desc">
        The Meditation club aims to enhance student well-being through activities like guided body scans, mindful walking, guided visualizations, and breath work to reduce stress and improve focus. Popular sessions include, this sensory exercise 5-4-3-2-1 groundings, mindful eating, gratitude journaling, an...
      </p>
    </div>

    <!-- Right Side: Official Emblem Box -->
    <div class="club-banner-right">
      <div class="club-emblem-card">
        <div class="club-emblem-inner">
          <img src="/assets/clubs/meditation-club.jpg" alt="Meditation Club Emblem" class="club-emblem-graphic">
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
        <h2 class="club-sec-heading">About Meditation Club</h2>
        <div class="club-heading-divider"></div>
        <p class="club-overview-p">
          The Meditation club aims to enhance student well-being through activities like guided body scans, mindful walking, guided visualizations, and breath work to reduce stress and improve focus. Popular sessions include, this sensory exercise 5-4-3-2-1 groundings, mindful eating, gratitude journaling, and this guided group meditation group meditations. These sessions, along with yoga and creative arts, provide a supportive space for mental relaxation and resilience.
        </p>
        <p class="club-overview-p">
          Through student-led initiatives, workshops, hackathons, practice drills, and inter-collegiate events, Meditation Club provides an exceptional platform for students to master new competencies, collaborate on impactful projects, and build lifelong professional networks.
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
        Explore the structured framework and dynamic activities conducted under Meditation Club.
      </p>
    </div>

    <!-- 3-Column Responsive Pillars Grid -->
    <div class="club-pillars-grid">
      
        <!-- Pillar Card 1 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-graduation-cap"></i></div>
            <h4 class="club-pillar-title">Core Meditation Practices</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Body Scan Meditation: Participants lie down and systematically bring awareness to different body parts to release tension, often guided by a facilitator.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Guided Visualization/Imagery: Using the imagination to create a relaxing, safe "mental location" (e.g., a beach) to clear mental clutter, as described in this Calm blog post and this Positive Psychology article.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Loving-Kindness Meditation: Focused on fostering positive emotions and self-compassion, according to this Calm blog post.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Focused Breathing: A foundational practice involving quiet, deep, and slow breathing, focusing on the sensation of air entering and leaving the body.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 2 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-lightbulb"></i></div>
            <h4 class="club-pillar-title">Mindful & Sensory Activities</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>5-4-3-2-1 Grounding Technique: A sensory activity identifying 5 things you see, 4 you can touch, 3 you hear, 2 you smell, and 1 you taste to stay present.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Mindful Eating (Raisin Exercise): Slowing down the experience of eating a small item (like a raisin) to fully experience its texture, smell, and taste.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Mindful Nature Walks: Walking slowly and focusing on the environment to connect with the present moment.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 3 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-trophy"></i></div>
            <h4 class="club-pillar-title">Creative and Social Activities</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Mindfulness Journaling: Reflecting on gratitude or emotional states through writing.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Mindfulness Coloring: Utilizing coloring books to practice focus and creativity.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>"Thought Bath Mat" Game: A fun activity using a rug to visualize stepping out of negative thoughts, as described in this Breathworks article.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Object Storytelling: Exploring a natural object (like a leaf or stone) with all senses and sharing its significance.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 4 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-users"></i></div>
            <h4 class="club-pillar-title">Outcomes of Club Participation</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Reduced Stress/Anxiety: Helps manage the pressures of academic life.</span></li>
          </ul>
        </div>
    </div>
  </div>
</section>

  <!-- ==========================================================================
       CANONICAL 6-COLUMN FOOTER
       ========================================================================== -->
@endsection
