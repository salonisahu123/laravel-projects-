@extends('layouts.app')

@section('title', 'Event Management Club | CSE Jhansi')
@section('meta_description', 'Event Management Club - SR Group of Institutions (College of Pharmacy), Jhansi. Approved by AICTE, affiliated to AKTU and BTE, Lucknow.')
@section('meta_keywords', 'CSE Jhansi, Event Management Club, Student Clubs, SRGI, AKTU College Jhansi, Engineering Clubs')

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
        <span class="breadcrumb-current">Event Management Club</span>
      </nav>

      <!-- Badges -->
      <div class="club-badge-row">
        <span class="club-sac-badge"><i class="fa-solid fa-users-gear"></i> Student Activity Center (SAC)</span>
        <span class="club-category-badge"><i class="fa-solid fa-layer-group"></i> Leadership & Business</span>
      </div>

      <!-- Main Heading -->
      <h1 class="club-banner-heading">Event Management Club</h1>

      <!-- Descriptive Tagline -->
      <p class="club-banner-desc">
        The Event Management Club at SRGI is the powerhouse behind the institution's vibrant cultural, academic, and social fabric. It empowers students to master end-to-end event planning, stage production, budget allocation, vendor relations, and live crowd logistics while creating world-class memories fo...
      </p>
    </div>

    <!-- Right Side: Official Emblem Box -->
    <div class="club-banner-right">
      <div class="club-emblem-card">
        <div class="club-emblem-inner">
          <img src="/assets/clubs/event-management-club.png" alt="Event Management Club Emblem" class="club-emblem-graphic">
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
        <h2 class="club-sec-heading">About Event Management Club</h2>
        <div class="club-heading-divider"></div>
        <p class="club-overview-p">
          The Event Management Club at SRGI is the powerhouse behind the institution's vibrant cultural, academic, and social fabric. It empowers students to master end-to-end event planning, stage production, budget allocation, vendor relations, and live crowd logistics while creating world-class memories for the entire campus.
        </p>
        <p class="club-overview-p">
          Through student-led initiatives, workshops, hackathons, practice drills, and inter-collegiate events, Event Management Club provides an exceptional platform for students to master new competencies, collaborate on impactful projects, and build lifelong professional networks.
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
        Explore the structured framework and dynamic activities conducted under Event Management Club.
      </p>
    </div>

    <!-- 3-Column Responsive Pillars Grid -->
    <div class="club-pillars-grid">
      
        <!-- Pillar Card 1 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-graduation-cap"></i></div>
            <h4 class="club-pillar-title">Professional & Educational</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Workshops & Seminars: Practical masterclasses on event budgeting, vendor negotiation, crisis control, time management, and networking skills.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Guest Speaker Series: Inviting industry leaders, celebrity event planners, alumni managers, and local heroes to share insights.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Venue Site Visits: Guided behind-the-scenes tours of convention centers, 5-star hotels, stadiums, and concert halls to learn venue management.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>TEDx & Thought Summits: Organizing independently licensed TEDx conferences, panel discussions, and symposiums.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 2 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-lightbulb"></i></div>
            <h4 class="club-pillar-title">Social & Entertainment</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Themed Parties & Costume Balls: Cosplay galas, retro masquerades, Halloween fests, Bollywood nights, and annual formal balls.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Cultural & Art Festivals: Multi-cultural fests, street food carnivals, open-air art exhibitions, musical jam sessions, and folk celebrations.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Game Nights & Competitions: High-energy trivia nights, meme-making contests, talent shows, and campus-wide treasure hunts.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Adventure & Sports Events: Outdoor camping expeditions, obstacle challenges, sports tournaments, and paintball face-offs.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 3 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-trophy"></i></div>
            <h4 class="club-pillar-title">Fundraising & Social Impact</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Charity Gala Events: Charity fashion shows, talent nights, cultural concerts, and campus pet shows to raise community funds.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Community Service Projects: Organizing campus blood donation drives, NGO collaboration drives, and cleanliness campaigns.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Charity Auctions & Flea Markets: Silent auctions, donated artwork sales, and second-hand book fairs for philanthropic causes.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Awareness Campaigns: Public health, mental wellness, and sustainability flash mobs and awareness stalls.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 4 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-users"></i></div>
            <h4 class="club-pillar-title">Skill-Building & Teamwork</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Peer Skill Swaps: Interactive sessions where members cross-train each other in graphic design, stage lighting, sound mixing, or PR marketing hacks.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Secret Buddy Network: Pairing junior and senior club members to encourage mentorship, team bonding, and professional networking.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Team Challenges: High-stakes scavenger hunts, escape room simulations, and timed crisis-management drill games.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Public Speaking & Emceeing: Stage presence training, anchoring clinics, voice modulation, and audience engagement workshops.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 5 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-rocket"></i></div>
            <h4 class="club-pillar-title">Virtual & Hybrid Formats</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Virtual Talent Shows: Live-streamed music, dance, and stand-up comedy showcases connecting students across campuses and cities.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Online Skill Masterclasses: Utilizing platforms like Zoom, Teams, and YouTube Live for expert webinars and digital production masterclasses.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Virtual Networking Mixers: Using interactive breakout rooms, icebreaker games, and speed-networking rounds to foster connections.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Hybrid Event Production: Synchronizing physical stage cameras, virtual audience chats, and live voting polls simultaneously.</span></li>
          </ul>
        </div>

        <!-- Pillar Card 6 -->
        <div class="club-pillar-item-card">
          <div class="club-pillar-header">
            <div class="club-pillar-icon"><i class="fa-solid fa-star"></i></div>
            <h4 class="club-pillar-title">Mega Festivals & Galas</h4>
          </div>
          <ul class="club-pillar-bullet-list">
            <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Annual Cultural Fest: Multi-day flagship extravaganza featuring celebrity singer nights, DJ wars, fashion runway shows, and rock battles.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Annual Excellence & Award Galas: High-profile felicitations, black-tie ceremonies, student leadership awards, and convocation protocol.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Sponsorship & Corporate Expo: Pitching to multinational corporate sponsors, organizing brand stalls, and managing brand activation zones.</span></li>
                <li><span class="club-bullet-dot"><i class="fa-solid fa-check"></i></span><span>Post-Event Audits & Analytics: Footfall analytics, budget reconciliations, stakeholder feedback surveys, and documentary report generation.</span></li>
          </ul>
        </div>
    </div>
  </div>
</section>

  <!-- ==========================================================================
       CANONICAL 6-COLUMN FOOTER
       ========================================================================== -->
@endsection
