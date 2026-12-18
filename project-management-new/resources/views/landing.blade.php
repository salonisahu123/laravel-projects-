<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ACT T CONNECT — Enterprise Project Management &amp; Client Operations Suite</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- CSS Icons & Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1e3a8a;
            --primary-deep: #0b1329;
            --accent-green: #10b981;
            --accent-purple: #8b5cf6;
            --dark: #090e1a;
            --light-bg: #f8fafc;
            --border-color: #e2e8f0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #334155;
            background-color: #ffffff;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        /* Navbar */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border-color);
            transition: all 0.3s ease;
            padding: 12px 0;
            z-index: 1050;
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 20px;
            color: var(--primary-dark);
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: -0.3px;
        }
        .navbar-brand img {
            height: 36px;
            width: auto;
            border-radius: 6px;
        }
        .nav-link {
            font-weight: 600;
            font-size: 14px;
            color: #475569 !important;
            padding: 8px 14px !important;
            transition: color 0.2s ease;
        }
        .nav-link:hover {
            color: var(--primary) !important;
        }

        /* Hero */
        .hero-section {
            background: radial-gradient(circle at 85% 20%, rgba(37, 99, 235, 0.2) 0%, transparent 50%),
                        radial-gradient(circle at 15% 80%, rgba(139, 92, 246, 0.15) 0%, transparent 45%),
                        linear-gradient(135deg, #090e1a 0%, #0f172a 50%, #1e3a8a 100%);
            color: #ffffff;
            padding: 130px 0 90px;
            position: relative;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #f1f5f9;
        }
        .hero-title {
            font-size: 46px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 18px;
            letter-spacing: -0.8px;
        }
        .hero-title span.text-highlight {
            background: linear-gradient(135deg, #60a5fa 0%, #c084fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-subtitle {
            font-size: 17px;
            opacity: 0.9;
            line-height: 1.6;
            margin-bottom: 30px;
            max-width: 580px;
            color: #cbd5e1;
        }
        .btn-hero-primary {
            background: #ffffff;
            color: var(--primary-dark);
            font-weight: 700;
            padding: 12px 24px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            transition: all 0.25s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
        }
        .btn-hero-primary:hover {
            background: #f1f5f9;
            transform: translateY(-2px);
            color: var(--primary-dark);
        }
        .btn-hero-outline {
            border: 1.5px solid rgba(255, 255, 255, 0.35);
            color: #ffffff;
            font-weight: 600;
            padding: 12px 22px;
            border-radius: 10px;
            transition: all 0.25s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
            background: rgba(255, 255, 255, 0.05);
        }
        .btn-hero-outline:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: #ffffff;
            color: #ffffff;
            transform: translateY(-2px);
        }

        /* Hero Preview Card */
        .hero-preview-card {
            background: rgba(17, 24, 39, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 18px;
            padding: 22px;
            backdrop-filter: blur(14px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
        }
        .preview-tile {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            padding: 12px 14px;
        }

        /* Stats Ribbon */
        .stats-ribbon {
            background: #ffffff;
            border-bottom: 1px solid var(--border-color);
            padding: 24px 0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }
        .stat-item {
            text-align: center;
            padding: 8px;
        }
        .stat-number {
            font-size: 28px;
            font-weight: 800;
            color: var(--primary-dark);
            line-height: 1;
            margin-bottom: 4px;
            letter-spacing: -0.5px;
        }
        .stat-label {
            font-size: 12.5px;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Section Headers */
        .section-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--primary);
            background: #eff6ff;
            border: 1px solid #dbeafe;
            padding: 4px 12px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 12px;
        }
        .section-heading {
            font-size: 32px;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 12px;
            letter-spacing: -0.5px;
            line-height: 1.25;
        }
        .section-desc {
            font-size: 15.5px;
            color: #64748b;
            line-height: 1.55;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Feature Cards */
        .feature-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 26px 22px;
            transition: all 0.25s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.06);
            border-color: #cbd5e1;
        }
        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 18px;
            flex-shrink: 0;
        }
        .icon-blue { background: #eff6ff; color: #2563eb; }
        .icon-amber { background: #fef3c7; color: #d97706; }
        .icon-green { background: #dcfce7; color: #059669; }
        .icon-purple { background: #f3e8ff; color: #7c3aed; }
        .icon-indigo { background: #e0e7ff; color: #4338ca; }
        .icon-rose { background: #ffe4e6; color: #e11d48; }

        .feature-bullet {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #475569;
            margin-bottom: 6px;
        }
        .feature-bullet i {
            color: var(--accent-green);
            font-size: 15px;
            flex-shrink: 0;
        }

        /* Deep Dive Spotlight */
        .spotlight-section {
            padding: 80px 0;
            background: #ffffff;
            border-bottom: 1px solid var(--border-color);
        }
        .spotlight-card {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 26px;
        }

        /* Support / Ticket Section */
        .support-section {
            background: var(--light-bg);
            padding: 80px 0;
            border-top: 1px solid var(--border-color);
        }
        .support-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 18px;
            padding: 32px;
            box-shadow: 0 8px 30px rgba(15, 23, 42, 0.04);
        }
        .form-label {
            font-weight: 600;
            font-size: 13px;
            color: #334155;
            margin-bottom: 5px;
        }
        .form-control, .form-select {
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 14px;
            transition: all 0.2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        .btn-submit-ticket {
            background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
            color: #ffffff;
            font-weight: 700;
            font-size: 15px;
            padding: 12px 24px;
            border-radius: 8px;
            border: none;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.25);
            transition: all 0.25s;
            width: 100%;
        }
        .btn-submit-ticket:hover {
            background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 100%);
            transform: translateY(-2px);
            color: #ffffff;
        }

        .tracking-card {
            background: #ffffff;
            border: 1.5px dashed #cbd5e1;
            border-radius: 16px;
            padding: 24px;
        }

        /* Footer */
        .footer-custom {
            background: #090e1a;
            color: #cbd5e1;
            padding: 60px 0 30px;
            border-top: 1px solid #1e293b;
        }
        .footer-brand {
            font-size: 21px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .footer-brand img {
            height: 34px;
            width: auto;
            border-radius: 6px;
        }
        .footer-heading {
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 16px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }
        .footer-link {
            color: #94a3b8;
            text-decoration: none;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13.5px;
        }
        .footer-link:hover {
            color: #60a5fa;
            transform: translateX(3px);
        }
        .footer-bottom {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            color: #94a3b8;
            font-size: 13px;
        }

        @media (max-width: 991px) {
            .hero-title { font-size: 34px; }
            .section-heading { font-size: 26px; }
            .hero-section { padding: 100px 0 60px; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('assets/images/icons/main-logo.jpeg') }}" alt="ACT T CONNECT" onerror="this.src='{{ asset('assets/images/icons/icon.jpeg') }}'">
                <span>ACT T CONNECT</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="#solutions">Modules</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#workspaces">Workspaces</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#collaboration">Client Chat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-primary fw-bold" href="#raise-ticket">
                            <i class="ri-customer-service-2-line me-1"></i> Support Desk
                        </a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm px-3 py-2 fw-bold rounded-pill">
                                <i class="ri-dashboard-line me-1"></i> Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm px-3 py-2 fw-bold rounded-pill">
                                <i class="ri-user-line me-1"></i> Portal Login
                            </a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero-section">
        <div class="container position-relative">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div class="hero-badge">
                        <i class="ri-sparkling-fill text-warning"></i>
                        <span>Enterprise Operations &amp; Client Platform</span>
                    </div>
                    <h1 class="hero-title">
                        All-in-One Suite for <span class="text-highlight">Projects, Teams</span> &amp; Client Delivery
                    </h1>
                    <p class="hero-subtitle">
                        Streamline project execution, deliverables, real-time client collaboration, timesheets, and technical helpdesk in one centralized workspace.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-hero-primary">
                                <i class="ri-dashboard-3-fill fs-5"></i>
                                <span>Go to Dashboard</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn-hero-primary">
                                <i class="ri-login-box-line fs-5"></i>
                                <span>Sign In to Portal</span>
                            </a>
                        @endauth
                        <a href="#workspaces" class="btn-hero-outline">
                            <i class="ri-layout-masonry-line"></i>
                            <span>Explore Features</span>
                        </a>
                        <a href="#raise-ticket" class="btn-hero-outline" style="border-color: rgba(251, 191, 36, 0.6); color: #fef08a;">
                            <i class="ri-customer-service-2-line"></i>
                            <span>Submit Ticket</span>
                        </a>
                    </div>
                </div>

                <!-- Right Hero Visual Card -->
                <div class="col-lg-5">
                    <div class="hero-preview-card">
                        <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom border-white border-opacity-10">
                            <div class="d-flex align-items-center gap-2">
                                <span class="rounded-circle bg-success" style="width:9px; height:9px; display:inline-block;"></span>
                                <small class="text-white fw-bold" style="letter-spacing:0.5px;">SYSTEM STATUS: ONLINE</small>
                            </div>
                            <span class="badge bg-primary text-white" style="font-size:11px;">v2.5 Live</span>
                        </div>

                        <div class="d-flex flex-column gap-2 mb-3">
                            <div class="preview-tile d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 p-2 bg-primary bg-opacity-25 text-primary fs-5">
                                        <i class="ri-folders-line"></i>
                                    </div>
                                    <div>
                                        <div class="text-white fw-semibold small">Project Workspaces</div>
                                        <div class="text-white-50" style="font-size:11px;">Milestones &amp; Deliverables</div>
                                    </div>
                                </div>
                                <span class="badge bg-success bg-opacity-25 text-success" style="font-size:10.5px;">Active</span>
                            </div>

                            <div class="preview-tile d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 p-2 bg-success bg-opacity-25 text-success fs-5">
                                        <i class="ri-chat-3-line"></i>
                                    </div>
                                    <div>
                                        <div class="text-white fw-semibold small">Client Chat Channel</div>
                                        <div class="text-white-50" style="font-size:11px;">Protected Real-Time Hub</div>
                                    </div>
                                </div>
                                <span class="badge bg-info bg-opacity-25 text-info" style="font-size:10.5px;">Encrypted</span>
                            </div>

                            <div class="preview-tile d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 p-2 bg-warning bg-opacity-25 text-warning fs-5">
                                        <i class="ri-task-line"></i>
                                    </div>
                                    <div>
                                        <div class="text-white fw-semibold small">Tasks &amp; Timesheets</div>
                                        <div class="text-white-50" style="font-size:11px;">Live Sprints &amp; Hours Log</div>
                                    </div>
                                </div>
                                <span class="badge bg-warning bg-opacity-25 text-warning" style="font-size:10.5px;">Tracked</span>
                            </div>

                            <div class="preview-tile d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 p-2 bg-info bg-opacity-25 text-info fs-5">
                                        <i class="ri-customer-service-2-line"></i>
                                    </div>
                                    <div>
                                        <div class="text-white fw-semibold small">Technical Helpdesk</div>
                                        <div class="text-white-50" style="font-size:11px;">Fast SLA Resolution</div>
                                    </div>
                                </div>
                                <span class="badge bg-light text-dark" style="font-size:10.5px;">24/7 Desk</span>
                            </div>
                        </div>

                        <div class="pt-2 border-top border-white border-opacity-10 d-flex justify-content-between align-items-center text-white-50" style="font-size:11.5px;">
                            <span><i class="ri-shield-check-line text-success me-1"></i> Multi-Tenant Isolated</span>
                            <span><i class="ri-time-line text-warning me-1"></i> &lt; 30 Min Response SLA</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STATS RIBBON -->
    <section class="stats-ribbon">
        <div class="container">
            <div class="row g-3 align-items-center">
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">360°</div>
                        <div class="stat-label">Project Operations</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">100%</div>
                        <div class="stat-label">SLA Commitment</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">&lt; 30 min</div>
                        <div class="stat-label">Avg. Response Time</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">Encrypted</div>
                        <div class="stat-label">Client Collaboration</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CORE MODULES -->
    <section id="solutions" class="py-5 bg-white">
        <div class="container py-4">
            <div class="text-center mx-auto mb-5" style="max-width: 650px;">
                <span class="section-tag"><i class="ri-apps-2-line"></i> Platform Modules</span>
                <h2 class="section-heading">Everything Your Business Needs in One Platform</h2>
                <p class="section-desc">Unified workspace replacing disconnected tools with a cohesive operational suite for teams, managers, and clients.</p>
            </div>

            <div class="row g-4">
                <!-- 1. Project Workspaces -->
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon icon-blue">
                            <i class="ri-projector-line"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Project Workspaces</h5>
                        <p class="text-muted small mb-3">Milestone tracking, deliverables grid, and tech roadmaps designed for structured project execution.</p>
                        <div class="mt-auto pt-2 border-top">
                            <div class="feature-bullet"><i class="ri-check-line"></i><span>Milestone &amp; Deliverables Grid</span></div>
                            <div class="feature-bullet"><i class="ri-check-line"></i><span>Code &amp; Git Repository Sync</span></div>
                            <div class="feature-bullet"><i class="ri-check-line"></i><span>Encrypted Project Credentials</span></div>
                        </div>
                    </div>
                </div>

                <!-- 2. Client Chat Hub -->
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon icon-green">
                            <i class="ri-chat-3-line"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Real-Time Client Chat</h5>
                        <p class="text-muted small mb-3">Direct collaboration channel connecting clients with dedicated project leads with in-app data security.</p>
                        <div class="mt-auto pt-2 border-top">
                            <div class="feature-bullet"><i class="ri-check-line"></i><span>Protected Client-Team Channel</span></div>
                            <div class="feature-bullet"><i class="ri-check-line"></i><span>In-App Asset &amp; File Sharing</span></div>
                            <div class="feature-bullet"><i class="ri-check-line"></i><span>Live Read Receipts (✓✓)</span></div>
                        </div>
                    </div>
                </div>

                <!-- 3. Tasks & Timesheets -->
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon icon-amber">
                            <i class="ri-task-line"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Agile Tasks &amp; Timesheets</h5>
                        <p class="text-muted small mb-3">Kanban sprint boards, daily hours logging, and work progress tracking for transparent delivery.</p>
                        <div class="mt-auto pt-2 border-top">
                            <div class="feature-bullet"><i class="ri-check-line"></i><span>Sprint Boards &amp; Task Prioritization</span></div>
                            <div class="feature-bullet"><i class="ri-check-line"></i><span>Daily Employee Timesheet Logs</span></div>
                            <div class="feature-bullet"><i class="ri-check-line"></i><span>Manager Approvals &amp; Audits</span></div>
                        </div>
                    </div>
                </div>

                <!-- 4. CRM & Quotations -->
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon icon-indigo">
                            <i class="ri-user-star-line"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">CRM, Leads &amp; Quotations</h5>
                        <p class="text-muted small mb-3">Track prospects across pipeline stages and generate professional GST-compliant PDF quotations.</p>
                        <div class="mt-auto pt-2 border-top">
                            <div class="feature-bullet"><i class="ri-check-line"></i><span>Lead Pipeline &amp; Conversion</span></div>
                            <div class="feature-bullet"><i class="ri-check-line"></i><span>Auto GST Calculation &amp; PDF Export</span></div>
                            <div class="feature-bullet"><i class="ri-check-line"></i><span>Client Accounts History</span></div>
                        </div>
                    </div>
                </div>

                <!-- 5. QA Testing & Releases -->
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon icon-rose">
                            <i class="ri-shield-check-line"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">QA Testing &amp; Sign-Offs</h5>
                        <p class="text-muted small mb-3">Structured test case management, bug logging, and client milestone approvals.</p>
                        <div class="mt-auto pt-2 border-top">
                            <div class="feature-bullet"><i class="ri-check-line"></i><span>Test Suites &amp; Execution Runs</span></div>
                            <div class="feature-bullet"><i class="ri-check-line"></i><span>Bug Tracking &amp; Resolution</span></div>
                            <div class="feature-bullet"><i class="ri-check-line"></i><span>Client Milestone Sign-Off</span></div>
                        </div>
                    </div>
                </div>

                <!-- 6. Helpdesk & Support -->
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon icon-purple">
                            <i class="ri-customer-service-2-line"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">24/7 Technical Support Desk</h5>
                        <p class="text-muted small mb-3">Zero-login public ticket submission, automated SLA tracking, and email resolution updates.</p>
                        <div class="mt-auto pt-2 border-top">
                            <div class="feature-bullet"><i class="ri-check-line"></i><span>Public Support Ticket Logging</span></div>
                            <div class="feature-bullet"><i class="ri-check-line"></i><span>Live Ticket Status Lookup</span></div>
                            <div class="feature-bullet"><i class="ri-check-line"></i><span>Automated Email Notifications</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- DEEP DIVE: WORKSPACE SHOWCASE -->
    <section id="workspaces" class="spotlight-section bg-light">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="section-tag"><i class="ri-folder-shared-line"></i> Project Hub</span>
                    <h2 class="section-heading">Structured Workspaces for Transparent Delivery</h2>
                    <p class="text-muted mb-4">Give teams and clients a clear view of milestone progress, deliverables, and technical assets in real time.</p>

                    <div class="d-flex flex-column gap-3 mb-4">
                        <div class="d-flex align-items-start gap-3 p-3 bg-white rounded-3 shadow-sm border">
                            <div class="p-2 bg-primary bg-opacity-10 text-primary rounded-2 fs-5">
                                <i class="ri-checkbox-circle-line"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Deliverables &amp; Milestones</h6>
                                <p class="text-muted small mb-0">Track completed deliverables, review files, and request revisions with zero confusion.</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3 p-3 bg-white rounded-3 shadow-sm border">
                            <div class="p-2 bg-success bg-opacity-10 text-success rounded-2 fs-5">
                                <i class="ri-git-branch-line"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Modules &amp; Code Repositories</h6>
                                <p class="text-muted small mb-0">Monitor sprint progress, dev modules, and linked Git commit logs in one screen.</p>
                            </div>
                        </div>
                    </div>

                    @auth
                        <a href="{{ route('projects.index') }}" class="btn btn-primary fw-bold px-4 py-2 rounded-pill">
                            <i class="ri-arrow-right-line me-1"></i> View Projects
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary fw-bold px-4 py-2 rounded-pill">
                            <i class="ri-login-circle-line me-1"></i> Login to Workspaces
                        </a>
                    @endauth
                </div>

                <div class="col-lg-6">
                    <div class="spotlight-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-primary px-3 py-1 rounded-pill">Active Project</span>
                                <span class="text-muted small">Live Overview</span>
                            </div>
                            <span class="badge bg-success-subtle text-success border border-success-subtle">Sprint 3</span>
                        </div>

                        <div class="bg-white rounded-3 p-3 shadow-sm mb-3 border">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="fw-bold text-dark"><i class="ri-macbook-line text-primary me-1"></i> Enterprise Web Application</div>
                                <span class="badge bg-success">On Schedule</span>
                            </div>
                            <div class="progress mb-2" style="height: 6px;">
                                <div class="progress-bar bg-primary" style="width: 82%;"></div>
                            </div>
                            <div class="d-flex justify-content-between small text-muted">
                                <span>Milestones: <strong>8 / 10 Completed</strong></span>
                                <span>Health: <strong>Optimal</strong></span>
                            </div>
                        </div>

                        <div class="bg-white rounded-3 p-3 shadow-sm border">
                            <div class="fw-bold text-dark mb-2 small"><i class="ri-check-double-line text-success me-1"></i> Recent Milestone Deliverables</div>
                            <div class="d-flex flex-column gap-2 small">
                                <div class="d-flex justify-content-between align-items-center p-2 rounded bg-light">
                                    <span>API Gateway &amp; Auth Module</span>
                                    <span class="badge bg-success">Approved</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center p-2 rounded bg-light">
                                    <span>Admin Analytics Dashboard</span>
                                    <span class="badge bg-primary">In Review</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center p-2 rounded bg-light">
                                    <span>Staging QA Deployment</span>
                                    <span class="badge bg-warning text-dark">Queued</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- DEEP DIVE: COLLABORATION CHAT -->
    <section id="collaboration" class="spotlight-section">
        <div class="container">
            <div class="row align-items-center g-5 flex-lg-row-reverse">
                <div class="col-lg-6">
                    <span class="section-tag" style="background:#dcfce7; color:#059669; border-color:#bbf7d0;">
                        <i class="ri-chat-voice-line"></i> Real-Time Channel
                    </span>
                    <h2 class="section-heading">Protected Communication for Clients &amp; Teams</h2>
                    <p class="text-muted mb-4">Eliminate scattered messaging apps. Keep instructions, files, and updates recorded directly within the project workspace.</p>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded-3 border h-100">
                                <div class="text-primary fs-4 mb-2"><i class="ri-user-shared-line"></i></div>
                                <h6 class="fw-bold text-dark mb-1">Dedicated Project Room</h6>
                                <p class="text-muted small mb-0">Private channel between client and assigned engineering team.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded-3 border h-100">
                                <div class="text-success fs-4 mb-2"><i class="ri-shield-keyhole-line"></i></div>
                                <h6 class="fw-bold text-dark mb-1">Protected Environment</h6>
                                <p class="text-muted small mb-0">In-app document preview with protected file access.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded-3 border h-100">
                                <div class="text-info fs-4 mb-2"><i class="ri-share-forward-line"></i></div>
                                <h6 class="fw-bold text-dark mb-1">Team Sync</h6>
                                <p class="text-muted small mb-0">Forward client action items to sprint tasks in 1 click.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded-3 border h-100">
                                <div class="text-warning fs-4 mb-2"><i class="ri-check-double-line"></i></div>
                                <h6 class="fw-bold text-dark mb-1">Read Confirmations</h6>
                                <p class="text-muted small mb-0">Verified double ticks (✓✓) for prompt communication.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chat Mockup (No Employee Names) -->
                <div class="col-lg-6">
                    <div class="p-4 rounded-4 shadow-lg border" style="background:#f1f5f9; background-image: radial-gradient(rgba(11, 20, 26, 0.05) 1px, transparent 1px); background-size: 20px 20px;">
                        
                        <!-- Chat Header -->
                        <div class="p-3 rounded-3 text-white mb-3 shadow-sm d-flex justify-content-between align-items-center" style="background:#1e3a8a;">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-white text-primary fw-bold d-flex align-items-center justify-content-center" style="width:34px; height:34px;">
                                    <i class="ri-team-line"></i>
                                </div>
                                <div>
                                    <div class="fw-bold small">Enterprise Project Channel</div>
                                    <div style="font-size:11px; opacity:0.85;">Client Workspace • Protected Channel</div>
                                </div>
                            </div>
                            <span class="badge bg-warning text-dark" style="font-size:10px;">Protected</span>
                        </div>

                        <!-- Chat Bubbles -->
                        <div class="d-flex flex-column gap-3 mb-3">
                            <div class="text-center">
                                <span class="badge bg-white text-muted shadow-sm px-3 py-1 rounded-pill" style="font-size:11px;">Sprint Status</span>
                            </div>

                            <!-- Client Message -->
                            <div class="d-flex flex-column align-items-start" style="max-width: 82%;">
                                <div class="bg-white p-3 rounded-3 shadow-sm border-start border-3 border-primary" style="border-top-left-radius: 2px;">
                                    <div class="small fw-bold text-primary mb-1">
                                        Client Partner <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size:9px;">Client</span>
                                    </div>
                                    <div class="small text-dark">Hi Team, please verify the payment gateway integration on the staging server.</div>
                                    <div class="text-end text-muted mt-1" style="font-size:10px;">11:30 AM</div>
                                </div>
                            </div>

                            <!-- Staff Response (Generic Role Label - No Employee Names) -->
                            <div class="d-flex flex-column align-items-end ms-auto" style="max-width: 82%;">
                                <div class="p-3 rounded-3 shadow-sm" style="background:#d9fdd3; border-top-right-radius: 2px;">
                                    <div class="small fw-bold text-success mb-1">
                                        Project Lead <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:9px;">Tech Lead</span>
                                    </div>
                                    <div class="small text-dark">Webhook verification complete! All test transactions passed successfully.</div>
                                    <div class="text-end text-muted mt-1 d-flex justify-content-end align-items-center gap-1" style="font-size:10px;">
                                        <span>11:32 AM</span>
                                        <i class="ri-check-double-line text-info" style="font-size:13px;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Composer Mockup -->
                        <div class="bg-white p-2 rounded-pill shadow-sm d-flex align-items-center gap-2 border">
                            <span class="rounded-circle p-2 text-secondary"><i class="ri-attachment-2"></i></span>
                            <span class="small text-muted flex-grow-1">Type message in secure channel...</span>
                            <span class="rounded-circle bg-primary text-white p-2 d-flex align-items-center justify-content-center" style="width:34px; height:34px;"><i class="ri-send-plane-2-fill"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SUPPORT TICKET & HELPDESK SECTION -->
    <section id="raise-ticket" class="support-section">
        <div class="container">
            <div class="row g-5">
                
                <!-- Left: Ticket Form -->
                <div class="col-lg-8">
                    <div class="support-card">
                        <div class="mb-4">
                            <span class="section-tag"><i class="ri-customer-service-fill me-1"></i> Support Desk</span>
                            <h3 class="section-heading mb-2">Submit a Technical Support Ticket</h3>
                            <p class="text-muted">Need technical resolution, bug assistance, or project support? Submit your request below. Our team responds within our SLA commitment.</p>
                        </div>

                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="ri-checkbox-circle-fill me-2 fs-5 align-middle"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if(isset($errors) && $errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form id="publicTicketForm" action="{{ route('public.ticket.submit') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row g-3">
                                <!-- Client Name -->
                                <div class="col-md-6">
                                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="ri-user-line"></i></span>
                                        <input type="text" name="client_name" class="form-control" placeholder="e.g. John Doe" value="{{ old('client_name') }}" required>
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="col-md-6">
                                    <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="ri-mail-line"></i></span>
                                        <input type="email" name="email" class="form-control" placeholder="name@company.com" value="{{ old('email') }}" required>
                                    </div>
                                    <small class="text-muted" style="font-size: 11px;">Confirmation and progress updates will be sent to this email.</small>
                                </div>

                                <!-- Phone -->
                                <div class="col-md-6">
                                    <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="ri-phone-line"></i></span>
                                        <input type="text" name="mobile_no" class="form-control" placeholder="e.g. +91 98765 43210" value="{{ old('mobile_no') }}" required>
                                    </div>
                                </div>

                                <!-- Project Name / Reference -->
                                <div class="col-md-6">
                                    <label class="form-label">Project Name / Reference <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="ri-folder-line"></i></span>
                                        <input type="text" name="project_name" class="form-control" placeholder="e.g. Enterprise App" value="{{ old('project_name') }}" autocomplete="off" required>
                                    </div>
                                </div>

                                <!-- Priority -->
                                <div class="col-md-6">
                                    <label class="form-label">Priority Level <span class="text-danger">*</span></label>
                                    <select name="priority" class="form-select" required>
                                        <option value="average" {{ old('priority') == 'average' ? 'selected' : '' }}>Normal / Standard</option>
                                        <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High (Urgent)</option>
                                        <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low (Minor Inquiry)</option>
                                    </select>
                                </div>

                                <!-- Subject -->
                                <div class="col-md-6">
                                    <label class="form-label">Subject / Issue Summary <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="ri-edit-line"></i></span>
                                        <input type="text" name="subject" class="form-control" placeholder="e.g. Webhook Sync Issue" value="{{ old('subject') }}" required>
                                    </div>
                                </div>

                                <!-- Description -->
                                <div class="col-12">
                                    <label class="form-label">Description <span class="text-danger">*</span></label>
                                    <textarea name="description" rows="4" class="form-control" placeholder="Describe your query or error details..." required>{{ old('description') }}</textarea>
                                </div>

                                <!-- File Attachment -->
                                <div class="col-12">
                                    <label class="form-label">Attachment (Optional)</label>
                                    <input type="file" name="file" class="form-control" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.zip">
                                    <small class="text-muted" style="font-size: 11px;">Formats: JPG, PNG, PDF, DOC, ZIP (Max 10MB).</small>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-12 mt-4">
                                    <button type="submit" id="submitBtn" class="btn-submit-ticket">
                                        <i class="ri-send-plane-fill me-2"></i> Submit Ticket
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Right: Track Existing Ticket & Info -->
                <div class="col-lg-4" id="track-ticket">
                    <!-- Track Ticket Box -->
                    <div class="tracking-card mb-4">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="ri-compass-3-line text-primary fs-4"></i>
                            <h5 class="fw-bold text-dark mb-0">Track Existing Ticket</h5>
                        </div>
                        <p class="text-muted small mb-3">Check the real-time status of your previously submitted ticket.</p>

                        @error('search_error')
                            <div class="alert alert-danger py-2 small mb-3">
                                {{ $message }}
                            </div>
                        @enderror

                        <form action="{{ route('public.ticket.search') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Ticket ID <span class="text-danger">*</span></label>
                                <input type="text" name="ticket_id" class="form-control" placeholder="e.g. TKT-20261104-XXXX" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Registered Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" placeholder="name@company.com" required>
                            </div>
                            <button type="submit" class="btn btn-outline-primary w-100 fw-bold py-2">
                                <i class="ri-search-line me-1"></i> Check Status
                            </button>
                        </form>
                    </div>

                    <!-- Portal Sign In Card -->
                    <div class="card border-0 shadow-sm p-4 rounded-4 mb-4 text-white" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="ri-user-star-fill text-warning fs-4"></i>
                            <h5 class="fw-bold mb-0">Client or Employee?</h5>
                        </div>
                        <p class="small text-white-50 mb-3">Sign in to view your projects, deliverables, sprints, and chats.</p>
                        <a href="{{ route('login') }}" class="btn btn-light fw-bold text-primary w-100 py-2">
                            <i class="ri-login-box-line me-1"></i> Access Portal
                        </a>
                    </div>

                    <!-- Direct Contact Card -->
                    <div class="card border-0 shadow-sm p-4 rounded-4" style="background: #ffffff;">
                        <h6 class="fw-bold text-dark mb-3"><i class="ri-mail-check-line text-primary me-2"></i>Direct Support Contact</h6>
                        
                        <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3 mb-2">
                            <i class="ri-mail-volume-line text-primary fs-4"></i>
                            <div>
                                <small class="text-muted d-block" style="font-size:11px;">Official Support Email</small>
                                <a href="mailto:tech@acttconnect.com" class="fw-bold text-dark text-decoration-none small">tech@acttconnect.com</a>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3">
                            <i class="ri-time-line text-warning fs-4"></i>
                            <div>
                                <small class="text-muted d-block" style="font-size:11px;">Desk Hours</small>
                                <span class="fw-bold text-dark small">Mon - Sat (10:00 AM - 5:00 PM IST)</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer-custom">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-lg-5 col-md-6">
                    <div class="footer-brand">
                        <img src="{{ asset('assets/images/icons/main-logo.jpeg') }}" alt="ACT T CONNECT" onerror="this.src='{{ asset('assets/images/icons/icon.jpeg') }}'">
                        <span>ACT T CONNECT</span>
                    </div>
                    <p style="color: #94a3b8; font-size: 13.5px; line-height: 1.6; max-width: 400px;">
                        Enterprise project management, client operations, and technical support suite for high-performance organizations.
                    </p>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="footer-heading">Solutions</h6>
                    <ul class="list-unstyled mb-0" style="font-size: 13.5px;">
                        <li class="mb-2"><a href="#workspaces" class="footer-link"><i class="ri-arrow-right-s-line"></i> Project Workspaces</a></li>
                        <li class="mb-2"><a href="#collaboration" class="footer-link"><i class="ri-arrow-right-s-line"></i> Client Chat Channel</a></li>
                        <li class="mb-2"><a href="#solutions" class="footer-link"><i class="ri-arrow-right-s-line"></i> Tasks &amp; Timesheets</a></li>
                        <li class="mb-2"><a href="#raise-ticket" class="footer-link"><i class="ri-arrow-right-s-line"></i> Support Helpdesk</a></li>
                        <li class="mb-0"><a href="{{ route('login') }}" class="footer-link"><i class="ri-arrow-right-s-line"></i> Portal Login</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-12">
                    <h6 class="footer-heading">Support Desk</h6>
                    <p style="color: #94a3b8; font-size: 13.5px; margin-bottom: 12px;">For inquiries and support escalations:</p>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="ri-mail-line text-primary"></i>
                        <a href="mailto:tech@acttconnect.com" style="color: #ffffff; text-decoration: none; font-size: 13.5px;">tech@acttconnect.com</a>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="ri-time-line text-warning"></i>
                        <span style="color: #cbd5e1; font-size: 13.5px;">Mon - Sat (10:00 AM - 5:00 PM IST)</span>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright -->
            <div class="footer-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    &copy; {{ date('Y') }} <strong style="color: #ffffff;">ACT T CONNECT</strong>. All rights reserved.
                </div>
                <div style="color: #64748b; font-size: 12.5px;">
                    Enterprise Project Management &amp; Client Suite
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
