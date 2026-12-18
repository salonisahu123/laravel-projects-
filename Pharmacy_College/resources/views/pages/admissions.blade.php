@extends('layouts.app')

@section('title', 'Admissions 2026-2027 | SR Group of Institutions (College of Pharmacy), Jhansi')
@section('meta_description', 'Apply online for PCI Approved Pharmacy Programmes (D.Pharm, B.Pharm & M.Pharm) at SR Group of Institutions (College of Pharmacy), Jhansi.')
@section('meta_keywords', 'SRGI Pharmacy Admissions 2026, B.Pharm Admission Jhansi, D.Pharm Admission Jhansi, M.Pharm Pharmaceutics, PCI Approved')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/admissions-cse.css') }}?v={{ filemtime(public_path('css/admissions-cse.css')) }}">
@endpush

@section('content')
  <section class="page-view active" id="page-admissions">

    <!-- 1. Official CSE Style Hero Banner -->
    <div class="page-banner">
      <div class="container">
        <div class="banner-breadcrumb">
          <a href="{{ url('/') }}">Home</a>
          <i class="fa-solid fa-chevron-right"></i>
          <span>Admissions</span>
        </div>
        <span class="banner-subtitle">EMPOWERING FUTURE PHARMACISTS &amp; HEALTHCARE LEADERS</span>
        <h1 class="banner-title">Admissions 2026-2027</h1>
        <div class="about-hero-tagline">
          <i class="fa-solid fa-lightbulb" style="color: var(--accent-yellow); margin-right: 8px;"></i>
          Shape Your Future with Excellence in Pharmaceutical Education
        </div>
      </div>
    </div>

    <div class="admissions-page-wrapper">
      <div class="container">

        <!-- Quick Navigation Jump Bar -->
        <div class="admissions-nav-bar">
          <a href="#overview" class="admissions-nav-pill"><i class="fa-solid fa-compass"></i> Overview</a>
          <a href="#programmes" class="admissions-nav-pill"><i class="fa-solid fa-layer-group"></i> Seat Matrix</a>
          <a href="#programme-details" class="admissions-nav-pill"><i class="fa-solid fa-pills"></i> Pharmacy Programmes</a>
          <a href="#submit-enquiry" class="admissions-nav-pill"><i class="fa-solid fa-paper-plane"></i> Online Enquiry</a>
          <a href="#process" class="admissions-nav-pill"><i class="fa-solid fa-list-ol"></i> Admission Steps</a>
          <a href="#documents" class="admissions-nav-pill"><i class="fa-solid fa-file-circle-check"></i> Required Documents</a>
          <a href="#scholarships" class="admissions-nav-pill"><i class="fa-solid fa-hand-holding-dollar"></i> Scholarships</a>
          <a href="#why-choose" class="admissions-nav-pill"><i class="fa-solid fa-star"></i> Why Choose SRGI</a>
          <a href="#placement-support" class="admissions-nav-pill"><i class="fa-solid fa-briefcase"></i> Placements &amp; Careers</a>
          <a href="#enquiry-office" class="admissions-nav-pill"><i class="fa-solid fa-headset"></i> Helpdesk</a>
        </div>

        <!-- 2. Introduction & Helpline (2-Column Grid) -->
        <div class="admissions-hero-grid" id="overview">
          <div class="admissions-welcome-card">
            <div>
              <span class="adm-section-badge">
                <i class="fa-solid fa-graduation-cap"></i> Welcome to SRGI College of Pharmacy
              </span>
              <h2 class="admissions-welcome-title">Admissions at SR Group of Institutions (College of Pharmacy), Jhansi</h2>

              <div class="admissions-badges-strip">
                <span class="admissions-badge-item"><i class="fa-solid fa-award"></i> PCI Approved</span>
                <span class="admissions-badge-item"><i class="fa-solid fa-building-columns"></i> AKTU Affiliated</span>
                <span class="admissions-badge-item"><i class="fa-solid fa-certificate"></i> BTE Recognised</span>
                <span class="admissions-badge-item"><i class="fa-solid fa-shield-halved"></i> 100% Transparent Process</span>
              </div>

              <p class="admissions-welcome-text">
                Welcome to SR Group of Institutions (College of Pharmacy), Jhansi, where academic excellence meets pharmaceutical innovation, laboratory research, and healthcare training. We are dedicated to nurturing competent pharmacists equipped with scientific rigor, practical skills, ethical values, and clinical leadership.
              </p>
              <p class="admissions-welcome-text" style="margin-bottom: 0;">
                The admission process is transparent, student-friendly, and conducted in accordance with the guidelines of the <strong>Pharmacy Council of India (PCI), New Delhi</strong>, <strong>Dr. A.P.J. Abdul Kalam Technical University (AKTU), Lucknow</strong>, and the <strong>Board of Technical Education (BTE), Uttar Pradesh</strong>, wherever applicable.
              </p>
            </div>

            <div style="margin-top: 24px; display: flex; gap: 12px; flex-wrap: wrap;">
              <a href="#submit-enquiry" class="btn btn-primary" style="background: var(--accent-red); border-color: var(--accent-red); padding: 10px 24px; font-weight: 700;">
                <i class="fa-solid fa-paper-plane"></i> Apply Online Now
              </a>
              <a href="#process" class="btn" style="background: var(--primary-blue); color: #ffffff; padding: 10px 24px; font-weight: 700;">
                <i class="fa-solid fa-arrow-down"></i> Admission Process
              </a>
              <a href="#documents" class="btn" style="background: #f1f5f9; color: var(--primary-dark); padding: 10px 20px; font-weight: 700; border: 1px solid #cbd5e1;">
                <i class="fa-solid fa-file-lines"></i> Required Documents
              </a>
            </div>
          </div>

          <!-- Right: Direct Admission Helpline Box -->
          <div class="admissions-helpline-card">
            <div class="admissions-helpline-header">
              <h3><i class="fa-solid fa-headset" style="color: var(--accent-yellow);"></i> Admission Helpline 2026-27</h3>
              <p>Connect directly with our dedicated pharmacy admission cell for programme counseling, eligibility assessment, and fee guidance:</p>
            </div>

            <div>
              <div class="admissions-helpline-block">
                <div class="admissions-helpline-lbl"><i class="fa-solid fa-phone-volume"></i> Admission Helpline:</div>
                <div class="admissions-helpline-num"><a href="tel:+919889032645" style="color: #ffffff; text-decoration: none;">+91 9889032645</a></div>
              </div>

              <div class="admissions-helpline-block" style="background: rgba(229, 57, 53, 0.22); border-color: rgba(229, 57, 53, 0.4);">
                <div class="admissions-helpline-lbl" style="color: #ffffff;"><i class="fa-brands fa-whatsapp"></i> Direct WhatsApp Support:</div>
                <div class="admissions-helpline-num" style="font-size: 1.12rem; color: #ffeb3b;">
                  <a href="https://wa.me/919889032645" target="_blank" style="color: #ffeb3b; text-decoration: none;">+91 9889032645</a>
                </div>
              </div>

              <div class="admissions-helpline-block">
                <div class="admissions-helpline-lbl"><i class="fa-solid fa-envelope"></i> Official Pharmacy Email:</div>
                <div style="font-size: 0.96rem; font-weight: 700; color: #ffffff;">
                  <a href="mailto:srgi.directorph@gmail.com" style="color: #ffffff; text-decoration: none;">srgi.directorph@gmail.com</a>
                </div>
              </div>
            </div>

            <button type="button" class="btn btn-primary" onclick="openEnquiryModal()"
              style="width: 100%; margin-top: 14px; background: var(--accent-yellow); color: var(--primary-dark); border: none; font-weight: 800; padding: 12px 18px; text-transform: uppercase; letter-spacing: 0.5px;">
              <i class="fa-solid fa-paper-plane"></i> Enquire Now for 2026-27
            </button>
          </div>
        </div>

        <!-- 3. Programmes Offered (Live Approved Seat Matrix Table) -->
        <div id="programmes" style="margin-bottom: 50px;">
          <div style="text-align: center; margin-bottom: 28px;">
            <span class="adm-section-badge"><i class="fa-solid fa-layer-group"></i> Seat Matrix ({{ ($courses ?? collect())->count() }} Programmes)</span>
            <h2 style="font-size: 1.85rem; color: var(--primary-dark); margin: 4px 0 8px; font-weight: 800;">Available Programmes &amp; Approved Intake</h2>
            <p style="color: #475569; max-width: 820px; margin: 0 auto;">
              At SR Group of Institutions (College of Pharmacy), Jhansi, we offer PCI-approved pharmacy programmes combining academic foundation with modern practical training.
            </p>
          </div>

          <div class="admissions-table-card">
            <div style="overflow-x: auto;">
              <table class="admissions-table">
                <thead>
                  <tr>
                    <th style="width: 80px; text-align: center;">S.No.</th>
                    <th>Programme Name</th>
                    <th style="text-align: center; width: 150px;">Code</th>
                    <th style="text-align: center; width: 180px;">Duration</th>
                    <th style="text-align: center; width: 170px;">Approved Intake</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($courses ?? [] as $cIdx => $course)
                    <tr>
                      <td style="text-align: center; font-weight: 800; color: var(--primary-blue);">{{ str_pad((string) ($cIdx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                      <td style="font-weight: 700; color: var(--primary-dark);">
                        <i class="fa-solid fa-pills" style="color: var(--accent-red); margin-right: 8px;"></i>
                        {{ $course->name }} ({{ $course->short_name }})
                      </td>
                      <td style="text-align: center; font-weight: 700; color: #334155;">{{ $course->code }}</td>
                      <td style="text-align: center; font-weight: 600; color: #475569;">
                        {{ $course->duration_years }} {{ $course->duration_years == 1 ? 'Year' : 'Years' }} ({{ $course->total_semesters }} Sem)
                      </td>
                      <td style="text-align: center;">
                        <span class="seat-badge"><i class="fa-solid fa-users"></i> {{ $course->intake_capacity }} Seats</span>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="5" style="text-align: center; padding: 24px; color: #64748b;">
                        No active programmes configured yet.
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- 4. Programme Details Cards (Live DB Driven) -->
        <div id="programme-details" style="margin-bottom: 50px;">
          <div style="text-align: center; margin-bottom: 30px;">
            <span class="adm-section-badge"><i class="fa-solid fa-book-open"></i> Course Details</span>
            <h2 style="font-size: 1.85rem; color: var(--primary-dark); margin: 4px 0 6px; font-weight: 800;">Programme Eligibility &amp; Scope</h2>
            <p style="font-weight: 700; color: var(--primary-blue); font-size: 1rem; margin: 0;">PCI Approved &amp; Affiliated to AKTU / BTE UP</p>
          </div>

          <div class="admissions-programs-grid">
            @php
              $cardVariants = ['var-blue', 'var-red', 'var-green', 'var-purple'];
            @endphp
            @forelse($courses ?? [] as $pIdx => $course)
              <div class="admissions-prog-card {{ $cardVariants[$pIdx % count($cardVariants)] }}">
                <div class="admissions-prog-header">
                  <h4 class="admissions-prog-title">&bull; {{ $course->name }} ({{ $course->short_name }})</h4>
                  <span class="seat-badge">{{ $course->intake_capacity }} Seats</span>
                </div>
                <div class="admissions-prog-meta">
                  <span><i class="fa-regular fa-clock"></i> Duration: {{ $course->duration_years }} {{ $course->duration_years == 1 ? 'Year' : 'Years' }} ({{ $course->total_semesters }} Semesters)</span>
                  <span>&bull;</span>
                  <span>{{ $course->approval_body }}</span>
                </div>
                <p class="admissions-prog-desc">
                  <strong>Affiliation:</strong> {{ $course->affiliation }}.
                  @if($course->eligibility)
                    <strong>Eligibility:</strong> {{ $course->eligibility }}.
                  @else
                    Designed to build pharmaceutical formulation competence, laboratory mastery, and clinical patient-care skills.
                  @endif
                </p>
                <div class="admissions-career-box">
                  <div class="admissions-career-lbl"><i class="fa-solid fa-briefcase" style="color: var(--accent-red);"></i> Career Opportunities:</div>
                  <p class="admissions-career-txt">
                    Pharmaceutical Production, Quality Control &amp; Assurance, Hospital &amp; Clinical Pharmacy, Pharmacovigilance, R&amp;D Labs, Drug Inspector &amp; Entrepreneurship.
                  </p>
                </div>
              </div>
            @empty
              <div class="admissions-prog-card var-blue">
                <p>Programmes added in the Admin Portal will appear here automatically.</p>
              </div>
            @endforelse
          </div>
        </div>

        <!-- 5. Submit Admission Enquiry Inline Application Form (Live ERP Sync) -->
        <div class="admissions-enquiry-wrapper" id="submit-enquiry">
          <div style="display: flex; flex-direction: column; justify-content: space-between; background: linear-gradient(135deg, #0b2545 0%, #153e70 100%); color: #ffffff; border-radius: 12px; padding: 28px;">
            <div>
              <span style="display: inline-block; background: rgba(255, 213, 79, 0.2); border: 1px solid #ffd54f; color: #ffd54f; padding: 4px 12px; border-radius: 20px; font-size: 0.74rem; font-weight: 800; text-transform: uppercase; margin-bottom: 14px;">
                <i class="fa-solid fa-bolt"></i> Direct ERP Sync
              </span>
              <h3 style="color: #ffffff; font-size: 1.5rem; font-weight: 800; margin: 0 0 12px;">Online Admission Application</h3>
              <p style="color: rgba(255,255,255,0.88); font-size: 0.92rem; line-height: 1.65; margin-bottom: 20px;">
                Submit your academic details here and our Admission Counseling Cell will contact you for eligibility guidance, fee structure, and scholarship assistance.
              </p>

              <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px; font-size: 0.88rem; color: #e2e8f0;">
                <li><i class="fa-solid fa-circle-check" style="color: #ffd54f; margin-right: 8px;"></i> Instant Registration in SRGI Admission Portal</li>
                <li><i class="fa-solid fa-circle-check" style="color: #ffd54f; margin-right: 8px;"></i> Free 1-on-1 Pharmacy Career Counselling</li>
                <li><i class="fa-solid fa-circle-check" style="color: #ffd54f; margin-right: 8px;"></i> UP Scholarship &amp; Documentation Guidance</li>
              </ul>
            </div>

            <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid rgba(255,255,255,0.15); font-size: 0.88rem; color: #cbd5e1;">
              <div><strong style="color: #ffd54f;">Helpline:</strong> +91 9889032645</div>
              <div><strong style="color: #ffd54f;">Email:</strong> srgi.directorph@gmail.com</div>
            </div>
          </div>

          <div>
            <h3 style="font-size: 1.45rem; font-weight: 800; color: var(--primary-dark); margin: 0 0 6px;">
              Submit Admission Enquiry
            </h3>
            <p style="font-size: 0.9rem; color: #64748b; margin-bottom: 18px; text-align: left;">
              Your enquiry goes straight to our Admission Cell &amp; ERP Portal for priority counseling.
            </p>

            @if(session('success'))
              <div style="background: #dcfce7; color: #166534; padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; font-weight: 600;">
                {{ session('success') }}
              </div>
            @endif

            <form id="admissions-inline-form" action="{{ route('enquiries.store') }}" method="POST">
              @csrf
              <div style="margin-bottom: 13px;">
                <label style="display:block;font-weight:700;font-size:0.85rem;color:#0b2545;margin-bottom:5px;">Student Full Name *</label>
                <input type="text" name="student_name" required placeholder="Enter Full Name" class="admissions-form-control">
              </div>

              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 13px;">
                <div>
                  <label style="display:block;font-weight:700;font-size:0.85rem;color:#0b2545;margin-bottom:5px;">Mobile Number *</label>
                  <input type="tel" name="phone" required pattern="[0-9]{10}" placeholder="10-Digit Mobile Number" class="admissions-form-control">
                </div>
                <div>
                  <label style="display:block;font-weight:700;font-size:0.85rem;color:#0b2545;margin-bottom:5px;">Email Address *</label>
                  <input type="email" name="email" required placeholder="student@example.com" class="admissions-form-control">
                </div>
              </div>

              <div style="margin-bottom: 13px;">
                <label style="display:block;font-weight:700;font-size:0.85rem;color:#0b2545;margin-bottom:5px;">Programme Applying For *</label>
                <select name="course_name" required class="admissions-form-control">
                  <option value="">Select Course</option>
                  @foreach($courses ?? [] as $course)
                    <option value="{{ $course->short_name }}">{{ $course->name }} ({{ $course->short_name }}) - {{ $course->duration_years }} Years</option>
                  @endforeach
                </select>
              </div>

              <div style="margin-bottom: 18px;">
                <label style="display:block;font-weight:700;font-size:0.85rem;color:#0b2545;margin-bottom:5px;">Academic Stream / Remarks</label>
                <input type="text" name="stream" placeholder="e.g., PCB / PCM • City" class="admissions-form-control">
              </div>

              <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-weight: 700; background: linear-gradient(135deg, #f0bb0b, #d97706); border-color: #d97706; text-transform: uppercase; letter-spacing: 0.4px;">
                <i class="fa-solid fa-paper-plane"></i> Submit Application Enquiry
              </button>
            </form>
            <div id="admissions-inline-msg" style="margin-top: 12px; display: none; font-weight: 600; padding: 10px 12px; border-radius: 8px;"></div>
          </div>
        </div>

        <!-- 6. Admission Process (6 Step-by-Step Workflow Cards) -->
        <div id="process" style="margin-bottom: 50px;">
          <div style="text-align: center; margin-bottom: 30px;">
            <span class="adm-section-badge"><i class="fa-solid fa-list-ol"></i> Step-by-Step Workflow</span>
            <h2 style="font-size: 1.85rem; color: var(--primary-dark); margin: 4px 0 8px; font-weight: 800;">Admission Process</h2>
            <p style="color: #475569; max-width: 750px; margin: 0 auto;">A transparent, student-centric 6-step roadmap for securing your pharmacy seat at SRGI Jhansi.</p>
          </div>

          <div class="admissions-steps-grid">
            <div class="admissions-step-card">
              <div class="admissions-step-badge">01</div>
              <h4 class="admissions-step-title"><i class="fa-solid fa-laptop" style="color: var(--primary-blue); margin-right: 6px;"></i> Registration</h4>
              <p class="admissions-step-desc">Submit an online admission enquiry or contact the Pharmacy Admission Cell (+91 9889032645) for counselling.</p>
            </div>

            <div class="admissions-step-card">
              <div class="admissions-step-badge" style="background: linear-gradient(135deg, #f0bb0b, #d97706);">02</div>
              <h4 class="admissions-step-title"><i class="fa-solid fa-comments" style="color: var(--accent-red); margin-right: 6px;"></i> Admission Counselling</h4>
              <p class="admissions-step-desc">Receive guidance regarding D.Pharm, B.Pharm &amp; M.Pharm eligibility, career scope, scholarships, and fee structure.</p>
            </div>

            <div class="admissions-step-card">
              <div class="admissions-step-badge" style="background: linear-gradient(135deg, #059669, #047857);">03</div>
              <h4 class="admissions-step-title"><i class="fa-solid fa-file-circle-check" style="color: #059669; margin-right: 6px;"></i> Document Verification</h4>
              <p class="admissions-step-desc">Submit required academic marksheets (PCB/PCM / B.Pharm) and identity documents for verification.</p>
            </div>

            <div class="admissions-step-card">
              <div class="admissions-step-badge" style="background: linear-gradient(135deg, #7c3aed, #6d28d9);">04</div>
              <h4 class="admissions-step-title"><i class="fa-solid fa-clipboard-check" style="color: #7c3aed; margin-right: 6px;"></i> Eligibility Confirmation</h4>
              <p class="admissions-step-desc">The Admission Committee verifies academic eligibility strictly as per PCI, AKTU, and BTE UP norms.</p>
            </div>

            <div class="admissions-step-card">
              <div class="admissions-step-badge" style="background: linear-gradient(135deg, #ea580c, #c2410c);">05</div>
              <h4 class="admissions-step-title"><i class="fa-solid fa-credit-card" style="color: #ea580c; margin-right: 6px;"></i> Fee Submission</h4>
              <p class="admissions-step-desc">Complete admission formalities by depositing the prescribed academic fee at the college accounts desk.</p>
            </div>

            <div class="admissions-step-card">
              <div class="admissions-step-badge" style="background: linear-gradient(135deg, #0284c7, #0369a1);">06</div>
              <h4 class="admissions-step-title"><i class="fa-solid fa-circle-check" style="color: #0284c7; margin-right: 6px;"></i> Admission Confirmation</h4>
              <p class="admissions-step-desc">Upon verification and fee submission, admission is confirmed and students receive joining instructions.</p>
            </div>
          </div>
        </div>

        <!-- 7. Documents Required & Scholarship Support -->
        <div class="about-dual-grid" id="documents" style="margin-bottom: 50px;">
          <div class="about-feature-card heritage" style="border-radius: 14px; border: 1px solid #e2e8f0; box-shadow: 0 4px 16px rgba(0,0,0,0.05); padding: 26px;">
            <div class="about-card-icon-header">
              <div class="icon-circle"><i class="fa-solid fa-file-circle-check"></i></div>
              <h3>Documents Required</h3>
            </div>
            <p style="font-weight: 600; margin-bottom: 14px; color: var(--primary-dark);">Applicants should keep the following documents ready at the time of admission:</p>
            <ul style="list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 10px;">
              <li style="display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--primary-blue);"></i> Class X Marksheet &amp; Certificate</li>
              <li style="display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--primary-blue);"></i> Class XII Marksheet (PCB / PCM)</li>
              <li style="display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--primary-blue);"></i> Transfer Certificate (TC)</li>
              <li style="display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--primary-blue);"></i> Character Certificate</li>
              <li style="display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--primary-blue);"></i> Migration Certificate</li>
              <li style="display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--primary-blue);"></i> Aadhaar Card</li>
              <li style="display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--primary-blue);"></i> Passport Size Photographs</li>
              <li style="display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--primary-blue);"></i> Category Certificate (if applicable)</li>
              <li style="display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--primary-blue);"></i> Income Certificate (For Scholarship)</li>
              <li style="display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--primary-blue);"></i> Entrance Exam / GPAT Rank Card</li>
            </ul>
          </div>

          <div class="about-feature-card campus" id="scholarships" style="border-radius: 14px; border: 1px solid #e2e8f0; box-shadow: 0 4px 16px rgba(0,0,0,0.05); padding: 26px;">
            <div class="about-card-icon-header">
              <div class="icon-circle"><i class="fa-solid fa-hand-holding-dollar"></i></div>
              <h3>Scholarship Support</h3>
            </div>
            <p style="font-size: 0.92rem; line-height: 1.75; color: #475569;">
              Eligible students may avail scholarships offered by the Government of Uttar Pradesh and other applicable central/state scholarship schemes. The Admission Cell provides complete assistance for registration and documentation.
            </p>
            <div style="margin-top: 22px; background: rgba(46,125,50,0.07); border: 1px solid rgba(46,125,50,0.18); padding: 18px; border-radius: 10px;">
              <div style="font-weight: 700; color: var(--secondary-green); margin-bottom: 6px;"><i class="fa-solid fa-circle-info"></i> Scholarship Helpdesk:</div>
              <p style="margin: 0; font-size: 0.88rem; color: #2e7d32; line-height: 1.6;">
                Dedicated counselors are available at the SRGI Admission Office to guide pharmacy students through UP Scholarship portal registration, income verification, and GPAT/merit assistance.
              </p>
            </div>
          </div>
        </div>

        <!-- 8. Why Choose SRGI Pharmacy (12 Points Grid) -->
        <div id="why-choose" style="margin-bottom: 50px;">
          <div style="text-align: center; margin-bottom: 30px;">
            <span class="adm-section-badge"><i class="fa-solid fa-star"></i> Core Advantages</span>
            <h2 style="font-size: 1.85rem; color: var(--primary-dark); margin: 4px 0 0; font-weight: 800;">Why Choose SRGI College of Pharmacy, Jhansi?</h2>
          </div>

          <div class="about-why-grid">
            <div class="about-why-item"><div class="about-why-num"><i class="fa-solid fa-check"></i></div><div class="about-why-text">PCI Approved Pharmacy Programmes</div></div>
            <div class="about-why-item"><div class="about-why-num"><i class="fa-solid fa-check"></i></div><div class="about-why-text">Affiliated with AKTU Lucknow &amp; BTE UP</div></div>
            <div class="about-why-item"><div class="about-why-num"><i class="fa-solid fa-check"></i></div><div class="about-why-text">Highly Qualified &amp; Experienced Pharmacy Faculty</div></div>
            <div class="about-why-item"><div class="about-why-num"><i class="fa-solid fa-check"></i></div><div class="about-why-text">10+ Advanced PCI-Compliant Laboratories</div></div>
            <div class="about-why-item"><div class="about-why-num"><i class="fa-solid fa-check"></i></div><div class="about-why-text">Modern Machine Room &amp; Analytical Lab</div></div>
            <div class="about-why-item"><div class="about-why-num"><i class="fa-solid fa-check"></i></div><div class="about-why-text">Digital Library &amp; Pharmacopoeia Resources</div></div>
            <div class="about-why-item"><div class="about-why-num"><i class="fa-solid fa-check"></i></div><div class="about-why-text">Research, Patents &amp; Herbal Garden Facility</div></div>
            <div class="about-why-item"><div class="about-why-num"><i class="fa-solid fa-check"></i></div><div class="about-why-text">Industrial Visits &amp; Hospital Training</div></div>
            <div class="about-why-item"><div class="about-why-num"><i class="fa-solid fa-check"></i></div><div class="about-why-text">GPAT &amp; Competitive Exam Mentorship</div></div>
            <div class="about-why-item"><div class="about-why-num"><i class="fa-solid fa-check"></i></div><div class="about-why-text">Dedicated 1-on-1 Student Mentoring System</div></div>
            <div class="about-why-item"><div class="about-why-num"><i class="fa-solid fa-check"></i></div><div class="about-why-text">Strong Pharma Placement Assistance (95%)</div></div>
            <div class="about-why-item"><div class="about-why-num"><i class="fa-solid fa-check"></i></div><div class="about-why-text">Safe, Green &amp; Ragging-Free Campus</div></div>
          </div>
        </div>

        <!-- 9. Placement Support & Career Opportunities -->
        <div class="about-dual-grid" id="placement-support" style="margin-bottom: 50px;">
          <div class="about-feature-card heritage" style="border-radius: 14px; border: 1px solid #e2e8f0; box-shadow: 0 4px 16px rgba(0,0,0,0.05); padding: 26px;">
            <div class="about-card-icon-header">
              <div class="icon-circle"><i class="fa-solid fa-briefcase"></i></div>
              <h3>Training &amp; Placement Support</h3>
            </div>
            <p style="margin-bottom: 16px; color: #475569; font-size: 0.92rem;">The Training and Placement Cell actively prepares pharmacy students for healthcare &amp; corporate careers through:</p>
            <ul style="list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 10px;">
              <li style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--primary-blue);"></i> Hospital &amp; Plant Training</li>
              <li style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--primary-blue);"></i> Pharmaceutical Internships</li>
              <li style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--primary-blue);"></i> Campus Recruitment Drives</li>
              <li style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--primary-blue);"></i> Soft Skills &amp; Communication</li>
              <li style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--primary-blue);"></i> Personality Development</li>
              <li style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--primary-blue);"></i> Resume Building Workshops</li>
              <li style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--primary-blue);"></i> Aptitude &amp; Technical Prep</li>
              <li style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--primary-blue);"></i> Mock Interviews</li>
              <li style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--primary-blue);"></i> GPAT Career Counselling</li>
            </ul>
          </div>

          <div class="about-feature-card campus" id="career-opps" style="border-radius: 14px; border: 1px solid #e2e8f0; box-shadow: 0 4px 16px rgba(0,0,0,0.05); padding: 26px;">
            <div class="about-card-icon-header">
              <div class="icon-circle"><i class="fa-solid fa-rocket"></i></div>
              <h3>Career Opportunities</h3>
            </div>
            <p style="margin-bottom: 16px; color: #475569; font-size: 0.92rem;">Pharmacy graduates from SR Group of Institutions, Jhansi build rewarding careers across:</p>
            <ul style="list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 10px;">
              <li style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--secondary-green);"></i> Pharmaceutical Industries</li>
              <li style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--secondary-green);"></i> Formulation &amp; R&amp;D Labs</li>
              <li style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--secondary-green);"></i> Quality Assurance &amp; QC</li>
              <li style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--secondary-green);"></i> Regulatory Affairs &amp; CDSCO</li>
              <li style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--secondary-green);"></i> Hospital &amp; Clinical Pharmacy</li>
              <li style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--secondary-green);"></i> Pharmacovigilance</li>
              <li style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--secondary-green);"></i> Higher Studies (M.Pharm / PhD)</li>
              <li style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; color: #374151;"><i class="fa-solid fa-circle-check" style="color: var(--secondary-green);"></i> Retail &amp; Pharma Entrepreneurship</li>
            </ul>
          </div>
        </div>

        <!-- 10. Admission Enquiry Office Dark Navy Banner -->
        <div id="enquiry-office" style="margin-bottom: 50px; background: linear-gradient(135deg, #091a3e 0%, #0d47a1 100%); border-radius: 14px; padding: 30px;">
          <h3 style="font-size: 1.5rem; color: var(--accent-yellow); margin: 0 0 10px;"><i class="fa-solid fa-building-user"></i> Admission Office &amp; Contact</h3>
          <p style="margin-bottom: 18px; color: #cbd5e1; font-size: 0.94rem;">Our Admission Team is always available to assist students and parents regarding pharmacy admissions, eligibility, fee structure, scholarships, hostel facilities, and placements.</p>
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px;">
            <div style="background: rgba(255,255,255,0.1); padding: 16px 18px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.12);">
              <div style="font-size: 0.78rem; color: var(--accent-yellow); font-weight: 700; text-transform: uppercase;"><i class="fa-solid fa-location-dot"></i> Campus Location:</div>
              <div style="font-size: 0.92rem; font-weight: 600; color: #ffffff; margin-top: 4px;">NH-75, Gwalior Road, Jhansi (U.P.) - 284419</div>
            </div>
            <div style="background: rgba(255,255,255,0.1); padding: 16px 18px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.12);">
              <div style="font-size: 0.78rem; color: var(--accent-yellow); font-weight: 700; text-transform: uppercase;"><i class="fa-solid fa-phone"></i> Admission Helpline:</div>
              <div style="font-size: 0.92rem; font-weight: 600; color: #ffffff; margin-top: 4px;">+91 9889032645</div>
            </div>
            <div style="background: rgba(255,255,255,0.1); padding: 16px 18px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.12);">
              <div style="font-size: 0.78rem; color: var(--accent-yellow); font-weight: 700; text-transform: uppercase;"><i class="fa-solid fa-envelope"></i> Official Email:</div>
              <div style="font-size: 0.92rem; font-weight: 600; color: #ffffff; margin-top: 4px;">srgi.directorph@gmail.com</div>
            </div>
            <div style="background: rgba(255,255,255,0.1); padding: 16px 18px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.12);">
              <div style="font-size: 0.78rem; color: var(--accent-yellow); font-weight: 700; text-transform: uppercase;"><i class="fa-solid fa-clock"></i> Office Hours:</div>
              <div style="font-size: 0.92rem; font-weight: 600; color: #ffffff; margin-top: 4px;">Monday to Saturday | 9:00 AM – 5:00 PM</div>
            </div>
          </div>
        </div>

        <!-- 11. Final Call to Action Vision Card -->
        <div id="future-vision" class="about-vision-card" style="border-radius: 14px; margin-bottom: 0;">
          <h3>Take the First Step Towards a Rewarding Pharmacy Career</h3>
          <p>
            Join SR Group of Institutions (College of Pharmacy), Jhansi and become part of an institution dedicated to pharmaceutical excellence, research, and healthcare leadership. With experienced faculty, PCI-compliant laboratories, and strong industry placement partnerships, we empower students to succeed globally.
          </p>
          <div class="about-vision-actions">
            <button type="button" class="btn btn-primary" onclick="openEnquiryModal()" style="background: linear-gradient(135deg, #f0bb0b, #d97706); border-color: #d97706; padding: 12px 26px; font-weight: 700;">
              <i class="fa-solid fa-paper-plane"></i> Apply Online Now
            </button>
            <a href="{{ route('page.contact') }}" class="btn btn-gold" style="padding: 12px 26px; font-weight: 700;">
              <i class="fa-solid fa-headset"></i> Contact Admission Cell
            </a>
          </div>
        </div>

      </div>
    </div>
  </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('admissions-inline-form');
  const msg = document.getElementById('admissions-inline-msg');
  if (!form || !msg) return;

  form.addEventListener('submit', async function (e) {
    e.preventDefault();
    const res = await fetch(form.action, {
      method: 'POST',
      headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
      body: new FormData(form),
    });
    const data = await res.json();
    msg.style.display = 'block';
    if (res.ok && data.success) {
      msg.style.background = '#dcfce7';
      msg.style.color = '#15803d';
      msg.textContent = data.message || 'Admission enquiry submitted successfully!';
      form.reset();
    } else {
      msg.style.background = '#fee2e2';
      msg.style.color = '#b91c1c';
      msg.textContent = data.message || 'Please check form fields and try again.';
    }
  });
});
</script>
@endpush
