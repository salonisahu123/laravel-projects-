@extends('layouts.app')

@section('title', 'Research & Development (R&D) Cell | SR Group of Institutions (College of Pharmacy), Jhansi')
@section('meta_description', 'Research, Publications, Patents, Centres of Excellence, and Pharmaceutical Innovation at SR Group of Institutions (College of Pharmacy), Jhansi.')
@section('meta_keywords', 'Pharmacy Research Jhansi, Pharmaceutical Patents, Publications, SRGI Pharmacy R&D, NDDS Research, Pharmacology Research')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/research-cse.css') }}?v={{ filemtime(public_path('css/research-cse.css')) }}">
@endpush

@section('content')
  <!-- ==========================================================================
       PAGE BANNER (Navy & Gold Theme - CSE Respark UI)
       ========================================================================== -->
  <section class="page-view active" id="page-research">
    <div class="page-banner">
      <div class="container">
        <div class="banner-breadcrumb">
          <a href="{{ route('home') }}">Home</a>
          <i class="fa-solid fa-chevron-right"></i>
          <span>Research &amp; Innovation (R&amp;D)</span>
        </div>
        <span class="banner-subtitle">ACADEMIC &amp; PHARMACEUTICAL INNOVATION ECOSYSTEM</span>
        <h1 class="banner-title">Research &amp; Development (R&amp;D) Cell</h1>
        <div class="about-hero-tagline">
          <i class="fa-solid fa-atom" style="color: var(--accent-yellow); margin-right: 8px;"></i>
          Fostering Pharmaceutical Research, Drug Discovery, Industry Collaboration &amp; Intellectual Property
        </div>
      </div>
    </div>

    <!-- ==========================================================================
         RESPARK (IITM RESEARCH PARK) STYLE R&D MAIN CONTAINER
         ========================================================================== -->
    <div class="container respark-wrapper">

      <!-- Top Respark Hero Intro Banner -->
      <div class="respark-hero-banner">
        <div class="respark-badge">
          <i class="fa-solid fa-flask-vial"></i> Premier Pharmacy R&amp;D Hub of Bundelkhand
        </div>
        <h2 class="respark-headline">
          Bringing Inquiring Minds Together to Lead Pharmaceutical R&amp;D
        </h2>
        <p class="respark-lead">
          <strong>One Campus. Infinite Possibilities.</strong> SR Group of Institutions (College of Pharmacy), Jhansi bridges collegiate pharmaceutical research, student formulation innovation, and healthcare industry partnerships through PCI-compliant analytical laboratories, high-impact publications, and active hospital/pharma linkages.
        </p>
        <div class="respark-pills-row">
          <a href="#rd-collaborations" class="respark-pill-item"><i class="fa-solid fa-handshake"></i> R&amp;D Collaborations</a>
          <a href="#centres-of-excellence" class="respark-pill-item"><i class="fa-solid fa-microscope"></i> Centres of Excellence</a>
          <a href="#startups-incubation" class="respark-pill-item"><i class="fa-solid fa-rocket"></i> Startups &amp; Incubation</a>
          <a href="#ecosystem-enablers" class="respark-pill-item"><i class="fa-solid fa-shield-halved"></i> Ecosystem Enablers &amp; IPR</a>
          <a href="#ipr-patents" class="respark-pill-item"><i class="fa-solid fa-file-contract"></i> Patents &amp; Publications</a>
        </div>
      </div>

      <!-- Respark High-Impact Metrics / Counters Grid -->
      <div class="respark-counters-grid">
        <div class="respark-counter-card">
          <i class="fa-solid fa-flask-vial"></i>
          <span class="respark-counter-number">10+</span>
          <span class="respark-counter-label">PCI-Compliant Pharma Labs</span>
        </div>
        <div class="respark-counter-card">
          <i class="fa-solid fa-book-journal-whills"></i>
          <span class="respark-counter-number">25+</span>
          <span class="respark-counter-label">Scopus &amp; UGC-CARE Papers</span>
        </div>
        <div class="respark-counter-card">
          <i class="fa-solid fa-handshake-angle"></i>
          <span class="respark-counter-number">15+</span>
          <span class="respark-counter-label">Pharma &amp; Hospital MoUs</span>
        </div>
        <div class="respark-counter-card">
          <i class="fa-solid fa-certificate"></i>
          <span class="respark-counter-number">10+</span>
          <span class="respark-counter-label">Patents &amp; Formulations Filed</span>
        </div>
        <div class="respark-counter-card">
          <i class="fa-solid fa-microscope"></i>
          <span class="respark-counter-number">100+</span>
          <span class="respark-counter-label">Analytical Instruments</span>
        </div>
      </div>

      <!-- Section Title: The 4 Core Pillars of R&D -->
      <div class="respark-section-title">
        <span>The Innovation Engine</span>
        <h2>Four Pillars of Our Research Ecosystem</h2>
        <p>Engineered to empower B.Pharm &amp; M.Pharm researchers, faculty scientists, and healthcare partners to pioneer pharmaceutical breakthroughs.</p>
      </div>

      <!-- 4 Core Pillars Grid (Respark Signature 4 Pillars) -->
      <div class="respark-pillars-grid">

        <!-- Pillar 1: R&D Collaborations -->
        <div class="respark-pillar-card" id="rd-collaborations">
          <div class="respark-pillar-img-box">
            <img src="{{ asset('assets/smartclass.jpg') }}" alt="R&amp;D Collaborations">
            <div class="respark-pillar-badge">
              <i class="fa-solid fa-handshake"></i> Industry-Academia Link
            </div>
          </div>
          <div class="respark-pillar-body">
            <h3>R&amp;D Collaborations</h3>
            <p>
              Driving pharmaceutical industry-academia partnerships with SRGI College of Pharmacy for formulation development, analytical testing consultancy, and clinical pharmacy research.
            </p>
            <ul class="respark-pillar-points">
              <li><i class="fa-solid fa-circle-check"></i> Pharma sponsored research &amp; analytical testing projects</li>
              <li><i class="fa-solid fa-circle-check"></i> Joint faculty-industry drug formulation studies</li>
              <li><i class="fa-solid fa-circle-check"></i> Student internships in GMP plants &amp; teaching hospitals</li>
              <li><i class="fa-solid fa-circle-check"></i> Bilateral Memorandums of Understanding (MoUs)</li>
            </ul>
            <a href="{{ route('page.contact') }}" class="respark-pillar-link">
              Explore Pharma Partnerships <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </div>

        <!-- Pillar 2: Centres of Excellence (CoE) -->
        <div class="respark-pillar-card" id="centres-of-excellence">
          <div class="respark-pillar-img-box">
            <img src="{{ asset('assets/pharmacy_lab_modern.jpg') }}" alt="Centres of Excellence">
            <div class="respark-pillar-badge">
              <i class="fa-solid fa-microscope"></i> Specialized Laboratories
            </div>
          </div>
          <div class="respark-pillar-body">
            <h3>Centres of Excellence (CoE)</h3>
            <p>
              Specialized domain-driven pharmaceutical laboratories advancing research across Novel Drug Delivery Systems (NDDS), Pre-Clinical Pharmacology, Medicinal Chemistry, and Herbal Standardization.
            </p>
            <ul class="respark-pillar-points">
              <li><i class="fa-solid fa-circle-check"></i> Pharmaceutics &amp; Novel Drug Delivery (NDDS) Lab</li>
              <li><i class="fa-solid fa-circle-check"></i> Pharmacology &amp; Pharmacovigilance Testing Center</li>
              <li><i class="fa-solid fa-circle-check"></i> Central Instrumentation Lab (HPLC, UV-Vis, FTIR)</li>
              <li><i class="fa-solid fa-circle-check"></i> Phytochemistry &amp; Herbal Drug Authentication Unit</li>
            </ul>
            <a href="#coe-details" class="respark-pillar-link">
              Discover Specialized Labs <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </div>

        <!-- Pillar 3: Startups & Incubation -->
        <div class="respark-pillar-card" id="startups-incubation">
          <div class="respark-pillar-img-box">
            <img src="{{ asset('assets/syudent.jpg') }}" alt="Startups &amp; Incubation">
            <div class="respark-pillar-badge">
              <i class="fa-solid fa-rocket"></i> Venture Launchpad
            </div>
          </div>
          <div class="respark-pillar-body">
            <h3>Startups &amp; Incubation</h3>
            <p>
              Incubating student healthcare innovations, herbal cosmeceuticals, and nutraceutical concepts into validated prototypes, regulatory-ready products, and pharma ventures.
            </p>
            <ul class="respark-pillar-points">
              <li><i class="fa-solid fa-circle-check"></i> Formulation prototyping &amp; stability testing lab access</li>
              <li><i class="fa-solid fa-circle-check"></i> Pre-incubation guidance for herbal &amp; OTC healthcare startups</li>
              <li><i class="fa-solid fa-circle-check"></i> Regulatory affairs, FSSAI &amp; CDSCO compliance mentoring</li>
              <li><i class="fa-solid fa-circle-check"></i> Entrepreneurship pitching &amp; industry mentor connects</li>
            </ul>
            <a href="{{ route('page.contact') }}" class="respark-pillar-link">
              Connect With Incubation Cell <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </div>

        <!-- Pillar 4: Ecosystem Enablers & IPR -->
        <div class="respark-pillar-card" id="ecosystem-enablers">
          <div class="respark-pillar-img-box">
            <img src="{{ asset('assets/library.jpg') }}" alt="Ecosystem Enablers">
            <div class="respark-pillar-badge">
              <i class="fa-solid fa-shield-halved"></i> IPR &amp; Tech Transfer
            </div>
          </div>
          <div class="respark-pillar-body">
            <h3>Ecosystem Enablers &amp; IPR</h3>
            <p>
              Providing the scientific literature, ethics framework, and intellectual property support required to convert pharmaceutical discoveries into protected patents and publications.
            </p>
            <ul class="respark-pillar-points">
              <li><i class="fa-solid fa-circle-check"></i> Dedicated Intellectual Property Rights (IPR) facilitation</li>
              <li><i class="fa-solid fa-circle-check"></i> Patent prior-art search &amp; drafting assistance</li>
              <li><i class="fa-solid fa-circle-check"></i> Plagiarism screening and peer-review publication support</li>
              <li><i class="fa-solid fa-circle-check"></i> Digital Pharmacy Library &amp; e-journal database access</li>
            </ul>
            <a href="#ipr-patents" class="respark-pillar-link">
              Consult IPR &amp; Patents Desk <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </div>

      </div>

      <!-- Section Title: Centres of Excellence (CoE) Detailed Showcase -->
      <div class="respark-section-title" id="coe-details">
        <span>Cutting-Edge Infrastructure</span>
        <h2>Centres of Excellence (CoE)</h2>
        <p>Explore our PCI-compliant pharmaceutical research laboratories equipped with modern instrumentation, formulation machinery, and analytical apparatus.</p>
      </div>

      <!-- 6 CoE Domain Cards -->
      <div class="respark-coe-grid">

        <div class="respark-coe-card">
          <div class="respark-coe-icon"><i class="fa-solid fa-pills"></i></div>
          <h4>Novel Drug Delivery Systems (NDDS)</h4>
          <p>Focused on sustained-release tablets, nanoparticles, transdermal patches, mucoadhesive gels, and bioavailability enhancement research.</p>
        </div>

        <div class="respark-coe-card">
          <div class="respark-coe-icon"><i class="fa-solid fa-heart-pulse"></i></div>
          <h4>Pharmacology &amp; Toxicology Lab</h4>
          <p>Equipped for pre-clinical pharmacological screening, drug interaction studies, bioassay evaluation, and clinical pharmacovigilance training.</p>
        </div>

        <div class="respark-coe-card">
          <div class="respark-coe-icon"><i class="fa-solid fa-microscope"></i></div>
          <h4>Central Instrumentation Facility</h4>
          <p>Analytical testing suite featuring HPLC, UV-Visible Spectrophotometer, Dissolution Apparatus, Karl Fischer Titrator, and Stability Chambers.</p>
        </div>

        <div class="respark-coe-card">
          <div class="respark-coe-icon"><i class="fa-solid fa-atom"></i></div>
          <h4>Medicinal &amp; Organic Chemistry</h4>
          <p>Dedicated to lead molecule synthesis, structure-activity relationship (SAR) profiling, green synthesis pathways, and API impurity testing.</p>
        </div>

        <div class="respark-coe-card">
          <div class="respark-coe-icon"><i class="fa-solid fa-leaf"></i></div>
          <h4>Phytochemistry &amp; Herbal Research</h4>
          <p>Standardization of medicinal plant extracts, Soxhlet extraction, TLC profiling, and herbal cosmeceutical formulation development.</p>
        </div>

        <div class="respark-coe-card">
          <div class="respark-coe-icon"><i class="fa-solid fa-flask-vial"></i></div>
          <h4>Machine Room &amp; Pilot Scale Lab</h4>
          <p>Hands-on dosage form production with rotary tablet punching machines, capsule fillers, coating pans, ampoule sealers, and homogenizers.</p>
        </div>

      </div>

      <!-- IPR, Patents & Publications Section -->
      <div class="respark-ipr-row" id="ipr-patents">

        <!-- Left: IPR & Patent Filing Workflow -->
        <div class="respark-ipr-box">
          <h3><i class="fa-solid fa-file-contract"></i> Institutional Patent &amp; IPR Cell</h3>
          <p>
            The R&amp;D Cell provides structured regulatory, procedural, and institutional support to help faculty scientists and pharmacy students protect their novel formulations and processes:
          </p>
          <div class="respark-steps-list">
            <div class="respark-step-item">
              <span class="respark-step-num">1</span>
              <div class="respark-step-content">
                <strong>Invention Disclosure &amp; Novelty Review</strong>
                <span>Initial evaluation of the formulation, process, or device concept with global pharmaceutical patent prior-art searches.</span>
              </div>
            </div>
            <div class="respark-step-item">
              <span class="respark-step-num">2</span>
              <div class="respark-step-content">
                <strong>Formulation &amp; Analytical Validation</strong>
                <span>Lab-scale preparation, stability testing, and characterization in college CoE laboratories with faculty mentor validation.</span>
              </div>
            </div>
            <div class="respark-step-item">
              <span class="respark-step-num">3</span>
              <div class="respark-step-content">
                <strong>Drafting &amp; Official Patent Filing</strong>
                <span>Preparation of provisional and complete patent specifications with claims and submission to the Indian Patent Office (IPO).</span>
              </div>
            </div>
            <div class="respark-step-item">
              <span class="respark-step-num">4</span>
              <div class="respark-step-content">
                <strong>Commercialization &amp; Tech Transfer</strong>
                <span>Connecting patented pharmaceutical innovations with industry partners for licensing, scale-up, and clinical deployment.</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Right: Research Publications & Academic Output -->
        <div class="respark-ipr-box">
          <h3><i class="fa-solid fa-book-open"></i> Publications &amp; Research Output</h3>
          <p>
            Our faculty and M.Pharm / B.Pharm scholars actively contribute to peer-reviewed pharmaceutical journals indexed across recognized scientific databases:
          </p>
          <div class="respark-steps-list">
            <div class="respark-step-item">
              <span class="respark-step-num"><i class="fa-solid fa-check"></i></span>
              <div class="respark-step-content">
                <strong>Scopus, PubMed &amp; UGC-CARE Journals</strong>
                <span>Peer-reviewed papers published across Pharmaceutics, Pharmacology, Pharmaceutical Analysis, and Phytochemistry.</span>
              </div>
            </div>
            <div class="respark-step-item">
              <span class="respark-step-num"><i class="fa-solid fa-check"></i></span>
              <div class="respark-step-content">
                <strong>National Conferences &amp; IPC Symposia</strong>
                <span>Active scientific poster and oral paper presentations at Indian Pharmaceutical Congress (IPC), APTI, and national seminars.</span>
              </div>
            </div>
            <div class="respark-step-item">
              <span class="respark-step-num"><i class="fa-solid fa-check"></i></span>
              <div class="respark-step-content">
                <strong>Faculty Development Programmes (FDPs)</strong>
                <span>Regular AICTE, PCI, and AKTU workshops upgrading faculty research methodology, cGMP, and modern instrument skills.</span>
              </div>
            </div>
            <div class="respark-step-item">
              <span class="respark-step-num"><i class="fa-solid fa-check"></i></span>
              <div class="respark-step-content">
                <strong>B.Pharm &amp; M.Pharm Research Dissertations</strong>
                <span>Structured final-year practice school and postgraduate dissertations solving real therapeutic and formulation challenges.</span>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- Respark Bottom CTA Box -->
      <div class="respark-cta-box">
        <div class="respark-cta-content">
          <h3>Ready to Innovate? We're Built to Back You.</h3>
          <p>
            Whether you are a pharmaceutical partner looking for R&amp;D collaboration, a researcher aiming to file a patent, or a student innovator with a formulation idea, our R&amp;D Cell is ready to collaborate.
          </p>
        </div>
        <div class="respark-cta-buttons">
          <a href="{{ route('page.contact') }}" class="respark-cta-primary">
            <i class="fa-solid fa-paper-plane"></i> Submit Research Proposal
          </a>
          <a href="{{ route('page.faculty') }}" class="respark-cta-outline">
            <i class="fa-solid fa-users"></i> Research Faculty
          </a>
        </div>
      </div>

    </div>
  </section>
@endsection
