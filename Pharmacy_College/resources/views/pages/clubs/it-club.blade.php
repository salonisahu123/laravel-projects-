@extends('layouts.app')

@section('title', 'IT Club | CSE Jhansi')
@section('meta_description', 'IT Club - SR Group of Institutions (College of Pharmacy), Jhansi. Approved by AICTE, affiliated to AKTU and BTE, Lucknow.')
@section('meta_keywords', 'CSE Jhansi, IT Club, Student Clubs, SRGI, AKTU College Jhansi, Engineering Clubs')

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
        <span class="breadcrumb-current">IT Club</span>
      </nav>

      <!-- Badges -->
      <div class="club-badge-row">
        <span class="club-sac-badge"><i class="fa-solid fa-users-gear"></i> Student Activity Center (SAC)</span>
        <span class="club-category-badge"><i class="fa-solid fa-layer-group"></i> Technical & Research</span>
      </div>

      <!-- Main Heading -->
      <h1 class="club-banner-heading">IT Club</h1>

      <!-- Descriptive Tagline -->
      <p class="club-banner-desc">
        IT Club activities enhance technical skills, foster innovation, and provide robust industry exposure through hands-on workshops, coding competitions, hackathons, and seminars on cutting-edge technologies like AI and cybersecurity. The club bridges the academic-industry divide through industrial visi...
      </p>
    </div>

    <!-- Right Side: Official Emblem Box -->
    <div class="club-banner-right">
      <div class="club-emblem-card">
        <div class="club-emblem-inner">
          <img src="/assets/clubs/it-club.jpg" alt="IT Club Emblem" class="club-emblem-graphic">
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
        <h2 class="club-sec-heading">About IT Club</h2>
        <div class="club-heading-divider"></div>
        <p class="club-overview-p">
          IT Club activities enhance technical skills, foster innovation, and provide robust industry exposure through hands-on workshops, coding competitions, hackathons, and seminars on cutting-edge technologies like AI and cybersecurity. The club bridges the academic-industry divide through industrial visits, technical masterclasses, open-source development, and community digital literacy drives.
        </p>
        <p class="club-overview-p">
          Through student-led initiatives, workshops, hackathons, practice drills, and inter-collegiate events, IT Club provides an exceptional platform for students to master new competencies, collaborate on impactful projects, and build lifelong professional networks.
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
        Explore the structured framework and dynamic activities conducted under IT Club.
      </p>
    </div>

    <!-- 3-Column Responsive Pillars Grid -->
    <div class="club-pillars-grid">
      
        <!-- Pillar Card 1 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-graduation-cap"></i></div>
            <h4 class="club-pillar-title">Coding & Competitions</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Hackathons (24-48h Challenges): Rapid sprint hackathons building functional software MVPs for real-world problem statements.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Blind Coding & Debugging Contests: Writing code with monitors off and timed bug-hunting challenges in C++, Java, and Python.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Competitive Programming (DSA): Algorithm problem solving on LeetCode and Codeforces covering dynamic programming and graphs.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>IT Treasure Hunts & Tech Quizzes: Cryptographic clues, terminal scavenger hunts, and fast-paced tech trivia showdowns.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 2 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-lightbulb"></i></div>
            <h4 class="club-pillar-title">Workshops & Skill Building</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Web & App Development: Hands-on training in React, Next.js, Node.js, Flutter, TailwindCSS, and REST APIs.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Cybersecurity & Ethical Hacking: Penetration testing, Capture The Flag (CTF) arenas, OWASP Top 10, and network security.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>AI, Machine Learning & Robotics: Neural networks, OpenCV computer vision, NLP chatbots, and embedded robotics projects.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Cloud & DevOps Tools: Mastering Linux command line, Git/GitHub, Docker containers, CI/CD, and AWS Cloud services.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 3 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-trophy"></i></div>
            <h4 class="club-pillar-title">Industry & Career Exposure</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Tech Talks & Architect Seminars: Fireside masterclasses led by principal software engineers and CTOs.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Industrial Visits to IT Parks: Educational field trips to leading MNC tech campuses and software development hubs.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Mock Technical Interviews: System design simulations, FAANG-style whiteboarding, and algorithmic coding practice.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Resume & Portfolio Clinics: Optimizing GitHub profiles, building live portfolio sites, and LinkedIn branding.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 4 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-users"></i></div>
            <h4 class="club-pillar-title">Tech Fests & Open Source</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Annual Tech Fest & Project Expo: Flagship festival featuring software expos, robot races, and tech displays.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Open-Source Contribution Drives: Mentoring students through Git pull requests, repositories, and Hacktoberfest.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Research Paper Presentations: Presenting papers on quantum computing, blockchain, and edge intelligence.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Tech Meme & UI/UX Contests: Creative contests celebrating programmer memes, tech design, and UI challenges.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 5 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-rocket"></i></div>
            <h4 class="club-pillar-title">Social & Community Outreach</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>School Digital Literacy Drives: Conducting computing, internet navigation, and introductory coding at local schools.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Cyber Safety Campaigns: Educating students and citizens about phishing, password hygiene, and 2FA protection.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>E-Waste Collection & Recycling: Campus drives to responsibly collect obsolete hardware and electronics for recycling.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>NGO Tech Support: Building free websites, donation portals, and databases for local non-profit organizations.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 6 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-star"></i></div>
            <h4 class="club-pillar-title">Real-World Project Labs</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Campus Utility Development: Building campus navigation apps, event registration systems, and digital portals.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Agile Sprints & Scrum Teams: Working in structured teams with sprint planning, stand-ups, and code reviews.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Full-Lifecycle Cloud Deployment: Deploying web and mobile apps to live cloud infrastructure with CI/CD and SSL.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Peer Code Review Circles: Refining code readability, automated testing, modular architecture, and documentation.</span></li>
          </ul>
        </div>
    </div>
  </div>
</section>

  <!-- ==========================================================================
       CANONICAL 6-COLUMN FOOTER
       ========================================================================== -->
@endsection
